<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;

class ExamQuestionController extends Controller
{
    /**
     * Display a listing of questions with filtering.
     */
    public function index(Request $request)
    {
        $query = ExamQuestion::with('category');

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('exam_category_id', $request->category_id);
        }

        // Filter by difficulty
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        // Filter by public status
        if ($request->filled('is_public')) {
            $query->where('is_public', $request->is_public === 'yes' ? true : false);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $questions = $query->orderBy('created_at', 'desc')->paginate(20);
        $categories = ExamCategory::active()->orderBy('name')->get();

        return view('admin.exam_question.index', compact('questions', 'categories'));
    }

    /**
     * Show the form for creating a new question.
     */
    public function create()
    {
        $categories = ExamCategory::active()->orderBy('name')->get();

        return view('admin.exam_question.create', compact('categories'));
    }

    /**
     * Store a newly created question.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_category_id' => 'required|exists:exam_categories,id',
            'title' => 'required|max:5000',
            'type' => 'required|in:mcq,true_false,fill_blanks',
            'difficulty' => 'required|integer|between:1,5',
            'options' => 'required_if:type,mcq|nullable|array',
            'options.*' => 'required_if:type,mcq|string',
            'correct_answer' => 'required',
            'points' => 'nullable|integer|min:1',
            'video_url' => 'nullable|url|max:500',
            'explanation_video_url' => 'nullable|url|max:500',
            'explanation_text' => 'nullable|max:5000',
            'is_public' => 'nullable|boolean',
        ]);

        // Prepare options for MCQ
        $options = null;
        if ($request->type === 'mcq' && $request->has('options')) {
            $options = array_values(array_filter($request->options));
        }

        // Prepare correct answer based on type
        $correctAnswer = $this->prepareCorrectAnswer($request);

        ExamQuestion::create([
            'exam_category_id' => $request->exam_category_id,
            'title' => $request->title,
            'type' => $request->type,
            'options' => $options,
            'correct_answer' => $correctAnswer,
            'difficulty' => $request->difficulty,
            'points' => $request->points ?? 1,
            'video_url' => $request->video_url,
            'explanation_video_url' => $request->explanation_video_url,
            'explanation_text' => $request->explanation_text,
            'is_public' => $request->has('is_public'),
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.exam_questions.index')
            ->with('success', 'Kerdes sikeresen letrehozva.');
    }

    /**
     * Show the form for editing the specified question.
     */
    public function edit($id)
    {
        $question = ExamQuestion::findOrFail($id);
        $categories = ExamCategory::active()->orderBy('name')->get();

        // Count how many exams use this question
        $examUsageCount = Exam::whereJsonContains('questions', $id)->count();

        return view('admin.exam_question.edit', compact('question', 'categories', 'examUsageCount'));
    }

    /**
     * Update the specified question.
     */
    public function update(Request $request, $id)
    {
        $question = ExamQuestion::findOrFail($id);

        $validated = $request->validate([
            'exam_category_id' => 'required|exists:exam_categories,id',
            'title' => 'required|max:5000',
            'type' => 'required|in:mcq,true_false,fill_blanks',
            'difficulty' => 'required|integer|between:1,5',
            'options' => 'required_if:type,mcq|nullable|array',
            'options.*' => 'required_if:type,mcq|string',
            'correct_answer' => 'required',
            'points' => 'nullable|integer|min:1',
            'video_url' => 'nullable|url|max:500',
            'explanation_video_url' => 'nullable|url|max:500',
            'explanation_text' => 'nullable|max:5000',
            'is_public' => 'nullable|boolean',
        ]);

        // Prepare options for MCQ
        $options = null;
        if ($request->type === 'mcq' && $request->has('options')) {
            $options = array_values(array_filter($request->options));
        }

        // Prepare correct answer based on type
        $correctAnswer = $this->prepareCorrectAnswer($request);

        $question->update([
            'exam_category_id' => $request->exam_category_id,
            'title' => $request->title,
            'type' => $request->type,
            'options' => $options,
            'correct_answer' => $correctAnswer,
            'difficulty' => $request->difficulty,
            'points' => $request->points ?? 1,
            'video_url' => $request->video_url,
            'explanation_video_url' => $request->explanation_video_url,
            'explanation_text' => $request->explanation_text,
            'is_public' => $request->has('is_public'),
        ]);

        return redirect()->route('admin.exam_questions.index')
            ->with('success', 'Kerdes sikeresen frissitve.');
    }

    /**
     * Remove the specified question.
     */
    public function delete($id)
    {
        $question = ExamQuestion::findOrFail($id);

        // Check if question is used in any exam
        $examUsageCount = Exam::whereJsonContains('questions', $id)->count();

        if ($examUsageCount > 0) {
            return redirect()->route('admin.exam_questions.index')
                ->with('error', "A kerdes nem torolheto, mert {$examUsageCount} vizsgaban hasznaljak.");
        }

        $question->delete();

        return redirect()->route('admin.exam_questions.index')
            ->with('success', 'Kerdes sikeresen torolve.');
    }

    /**
     * Toggle the public status of the specified question.
     */
    public function toggle_status($id)
    {
        $question = ExamQuestion::findOrFail($id);

        $question->update([
            'is_public' => !$question->is_public,
        ]);

        $status = $question->is_public ? 'publikussa teve' : 'privaatta teve';

        return redirect()->route('admin.exam_questions.index')
            ->with('success', "Kerdes sikeresen {$status}.");
    }

    /**
     * Prepare the correct answer based on question type.
     */
    private function prepareCorrectAnswer(Request $request)
    {
        switch ($request->type) {
            case 'mcq':
                // For MCQ, correct_answer contains indices of correct options
                $answer = $request->correct_answer;
                if (is_array($answer)) {
                    return array_map('intval', $answer);
                }
                return [intval($answer)];

            case 'true_false':
                // For true/false, correct_answer is 'true' or 'false'
                return [$request->correct_answer];

            case 'fill_blanks':
                // For fill-in-the-blanks, correct_answer is the expected text(s)
                $answer = $request->correct_answer;
                if (is_array($answer)) {
                    return $answer;
                }
                return [$answer];

            default:
                return [$request->correct_answer];
        }
    }
}
