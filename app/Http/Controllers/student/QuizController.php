<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuizSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class QuizController extends Controller
{
    public function quiz_submit(Request $request)
    {
        // Get the Quiz model to check attempts
        $quizModel = \App\Models\Quiz::find($request->quiz_id);
        $lesson = Lesson::where('lesson_src', $request->quiz_id)->where('lesson_type', 'quiz')->first();

        // Get retake/attempts value from Quiz model or Lesson, default to 3
        $retake = $quizModel->attempts ?? ($lesson->retake ?? null);
        $retake = ($retake && $retake > 0) ? $retake : 3;

        $submit = QuizSubmission::where('quiz_id', $request->quiz_id)->where('user_id', auth()->user()->id)->count();
        if ($submit >= $retake) {
            Session::flash('warning', get_phrase('Elfogytak a próbálkozásaid.'));
            return redirect()->back();
        }

        $inputs  = collect($request->all());
        $quiz_id = $inputs->pull('quiz_id');
        $inputs->forget(['_token', 'quiz_id']);

        $submits = $inputs->whereNotNull();
        foreach ($submits as $key => $submit) {
            if (is_string($submit) && ($submit != 'true' && $submit != 'false')) {
                $submits[$key] = array_column(json_decode($submit), 'value');
            }
        }

        // Get all questions for this quiz
        $all_questions = Question::where('quiz_id', $quiz_id)->get();
        $total_question_count = $all_questions->count();

        // Check if user answered at least some questions
        $answered_count = $submits->count();
        if ($answered_count == 0) {
            Session::flash('warning', get_phrase('Legalább egy kérdésre válaszolnod kell a vizsga beküldéséhez.'));
            return redirect()->back();
        }

        $question_ids      = $submits->keys();
        $submitted_answers = $submits->values();
        $questions         = Question::whereIn('id', $question_ids)->get();

        $right_answers = $wrong_answers = [];
        foreach ($questions as $key => $question) {

            $correct_answer = json_decode($question->answer, true);
            $submitted      = $submitted_answers[$key];

            // Handle null or invalid correct_answer
            if ($correct_answer === null) {
                // Try to use answer as plain text for comparison
                $correct_answer = $question->answer ? [$question->answer] : [];
            }

            // Ensure submitted is an array for comparison
            if (!is_array($submitted)) {
                $submitted = [$submitted];
            }

            // Ensure correct_answer is an array
            if (!is_array($correct_answer)) {
                $correct_answer = [$correct_answer];
            }

            $isCorrect = false;

            if ($question->type == 'mcq') {
                // MCQ: check if arrays match exactly
                $isCorrect = empty(array_diff($correct_answer, $submitted)) && empty(array_diff($submitted, $correct_answer));
            } elseif ($question->type == 'fill_blanks' || $question->type == 'short_answer') {
                // Fill blanks / Short answer: compare text values (case insensitive)
                if (count($correct_answer) === count($submitted)) {
                    $isCorrect = true;
                    for ($i = 0; $i < count($correct_answer); $i++) {
                        $correctVal = trim(strtolower($correct_answer[$i] ?? ''));
                        $submittedVal = trim(strtolower($submitted[$i] ?? ''));
                        if ($correctVal != $submittedVal) {
                            $isCorrect = false;
                            break;
                        }
                    }
                }
            } elseif ($question->type == 'true_false') {
                // True/False: compare boolean values
                $correctBool = is_array($correct_answer) ? ($correct_answer[0] ?? '') : $correct_answer;
                $submittedBool = is_array($submitted) ? ($submitted[0] ?? '') : $submitted;
                $isCorrect = strtolower(trim($correctBool)) == strtolower(trim($submittedBool));
            } else {
                // Unknown type: try simple text comparison
                $correctText = is_array($correct_answer) ? implode('', $correct_answer) : $correct_answer;
                $submittedText = is_array($submitted) ? implode('', $submitted) : $submitted;
                $isCorrect = strtolower(trim($correctText)) == strtolower(trim($submittedText));
            }

            $isCorrect ? $right_answers[] = $question->id : $wrong_answers[] = $question->id;
        }

        // Questions that were not answered count as wrong
        $unanswered_question_ids = $all_questions->pluck('id')->diff($question_ids)->toArray();
        $wrong_answers = array_merge($wrong_answers, $unanswered_question_ids);

        $data['quiz_id']        = $quiz_id;
        $data['user_id']        = auth()->user()->id;
        $data['correct_answer'] = $right_answers ? json_encode($right_answers) : null;
        $data['wrong_answer']   = $wrong_answers ? json_encode($wrong_answers) : null;
        $data['submits']        = $submits->count() > 0 ? json_encode($submits->toArray()) : null;

        QuizSubmission::insert($data);

        // Get the newly created submission ID
        $newSubmission = QuizSubmission::where('quiz_id', $quiz_id)
            ->where('user_id', auth()->user()->id)
            ->latest('id')
            ->first();

        // Store submission ID in session to auto-show results
        Session::flash('quiz_submitted', true);
        Session::flash('quiz_submission_id', $newSubmission->id);
        Session::flash('success', get_phrase('A válaszaid sikeresen elküldve.'));
        return redirect()->back();
    }

    public function load_result(Request $request)
    {
        // Get the actual Quiz model
        $quizModel = \App\Models\Quiz::find($request->quiz_id);

        // Find the Lesson that references this Quiz
        $lesson = Lesson::where('lesson_src', $request->quiz_id)
            ->where('lesson_type', 'quiz')
            ->first();

        // Fallback to finding by ID
        if (!$lesson) {
            $lesson = Lesson::where('id', $request->quiz_id)->first();
        }

        // Build quiz object with merged data
        $page_data['quiz'] = (object) [
            'id' => $lesson->id ?? $request->quiz_id,
            'quiz_model_id' => $quizModel->id ?? $request->quiz_id,
            'title' => $lesson->title ?? ($quizModel->title ?? 'Quiz'),
            'total_mark' => $quizModel->total_mark ?? ($lesson->total_mark ?? 0),
            'pass_mark' => $quizModel->pass_mark ?? ($lesson->pass_mark ?? 0),
        ];

        $page_data['questions'] = Question::where('quiz_id', $request->quiz_id)->get();
        $page_data['result']    = QuizSubmission::where('id', $request->submit_id)
            ->where('quiz_id', $request->quiz_id)
            ->where('user_id', auth()->user()->id)
            ->first();
        return view('course_player.quiz.result', $page_data);
    }

    public function load_questions(Request $request)
    {
        // Get the actual Quiz model from the quizzes table
        $quizModel = \App\Models\Quiz::find($request->quiz_id);

        // Find the Lesson that references this Quiz (via lesson_src)
        $lesson = Lesson::where('lesson_src', $request->quiz_id)
            ->where('lesson_type', 'quiz')
            ->first();

        // If no lesson found by lesson_src, try to find by ID as fallback
        if (!$lesson) {
            $lesson = Lesson::where('id', $request->quiz_id)->first();
        }

        // Build quiz object with data from Quiz model (preferred) or Lesson (fallback)
        $attempts = $quizModel->attempts ?? $lesson->retake ?? null;
        $attempts = ($attempts && $attempts > 0) ? $attempts : 3;

        $page_data['quiz'] = (object) [
            'id' => $lesson->id ?? $request->quiz_id,
            'quiz_model_id' => $quizModel->id ?? $request->quiz_id,
            'title' => $lesson->title ?? ($quizModel->title ?? 'Quiz'),
            'course_id' => $lesson->course_id ?? null,
            'retake' => $attempts,
        ];

        $page_data['questions'] = Question::where('quiz_id', $request->quiz_id)->get();
        $page_data['submits']   = QuizSubmission::where('quiz_id', $request->quiz_id)
            ->where('user_id', auth()->user()->id)
            ->get();
        $page_data['course_details'] = Course::where('id', $page_data['quiz']->course_id)->first();
        return view('course_player.quiz.questions', $page_data);
    }
}
