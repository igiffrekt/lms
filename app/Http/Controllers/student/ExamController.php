<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamParticipant;
use App\Models\ExamQuestion;
use App\Models\ExamQuestionComment;
use App\Services\ExamAttemptService;
use App\Services\ExamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Student ExamController
 *
 * Handles the student exam-taking flow:
 * - List available exams (scheduled + practice)
 * - Show exam start page with instructions
 * - Start/resume exam attempts
 * - Display questions with timer
 * - Save answers via AJAX
 * - Submit for grading
 * - Show results
 *
 * Implements: VIZ-11 (timer), VIZ-12 (progress), VIZ-17 (confirmation), VIZ-21 (practice exams)
 */
class ExamController extends Controller
{
    public function __construct(
        protected ExamAttemptService $attemptService,
        protected ExamService $examService
    ) {}

    /**
     * List available exams for the student.
     * VIZ-21: Practice exams always available.
     */
    public function index()
    {
        $user = auth()->user();

        // Get all open exams (regular + retake) within schedule
        $scheduledExams = Exam::where('status', 'open')
            ->whereIn('type', ['regular', 'retake'])
            ->where(function ($q) {
                $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->where(function ($q) use ($user) {
                $q->whereNull('target_user_group_id')
                    ->orWhere('target_user_group_id', $user->user_group_id);
            })
            // Filter by participants: show exam if no participants specified OR user is a participant
            ->where(function ($q) use ($user) {
                $q->whereDoesntHave('examParticipants')
                    ->orWhereHas('examParticipants', function ($subQ) use ($user) {
                        $subQ->where('user_id', $user->id);
                    });
            })
            ->orderBy('starts_at')
            ->get();

        // Get practice exams (VIZ-21 - always available)
        $practiceExams = Exam::where('status', 'open')
            ->where('type', 'practice')
            ->where(function ($q) use ($user) {
                $q->whereNull('target_user_group_id')
                    ->orWhere('target_user_group_id', $user->user_group_id);
            })
            // Filter by participants: show exam if no participants specified OR user is a participant
            ->where(function ($q) use ($user) {
                $q->whereDoesntHave('examParticipants')
                    ->orWhereHas('examParticipants', function ($subQ) use ($user) {
                        $subQ->where('user_id', $user->id);
                    });
            })
            ->orderBy('title')
            ->get();

        // Get user's attempt history
        $myAttempts = ExamAttempt::where('user_id', $user->id)
            ->with('exam')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('frontend.default.exam.index', [
            'scheduledExams' => $scheduledExams,
            'practiceExams' => $practiceExams,
            'myAttempts' => $myAttempts,
        ]);
    }

    /**
     * Show exam start page with instructions.
     */
    public function show($id)
    {
        $exam = Exam::findOrFail($id);
        $user = auth()->user();

        // Check if user can access this exam based on participants
        if (!$this->canAccessExam($exam, $user)) {
            Session::flash('error', get_phrase('Nincs jogosultságod ehhez a vizsgához.'));
            return redirect()->route('student.exam.index');
        }

        $canStart = $this->attemptService->canUserStartExam($user, $exam);

        // Check for existing in-progress attempt
        $currentAttempt = $this->attemptService->getCurrentAttempt($user, $exam);

        return view('frontend.default.exam.start', [
            'exam' => $exam,
            'canStart' => $canStart['canStart'],
            'reason' => $canStart['reason'] ?? null,
            'currentAttempt' => $currentAttempt,
            'attemptCount' => ExamAttempt::where('exam_id', $exam->id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['completed', 'timed_out'])
                ->count(),
        ]);
    }

    /**
     * Start a new exam attempt.
     */
    public function start(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        $user = auth()->user();

        // Check if user can access this exam based on participants
        if (!$this->canAccessExam($exam, $user)) {
            Session::flash('error', get_phrase('Nincs jogosultságod ehhez a vizsgához.'));
            return redirect()->route('student.exam.index');
        }

        $canStart = $this->attemptService->canUserStartExam($user, $exam);

        if (!$canStart['canStart']) {
            Session::flash('error', $canStart['reason']);
            return redirect()->route('student.exam.show', $id);
        }

        // Check for existing attempt
        $attempt = $this->attemptService->getCurrentAttempt($user, $exam);

        if (!$attempt) {
            $attempt = $this->attemptService->startAttempt($user, $exam);
        }

        return redirect()->route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id]);
    }

    /**
     * Display exam taking interface.
     * VIZ-11: Timer countdown, VIZ-12: Progress indicator.
     */
    public function take(Request $request, $id, $attempt)
    {
        $exam = Exam::findOrFail($id);
        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        // Check for timeout - auto-submit if time is up
        if ($this->attemptService->hasTimedOut($attemptModel)) {
            $attemptModel = $this->attemptService->submitAttempt($attemptModel);
            Session::flash('warning', get_phrase('Az ido lejart! A vizsga automatikusan beadva.'));
            return redirect()->route('student.exam.result', ['id' => $id, 'attempt' => $attemptModel->id]);
        }

        $questionIndex = (int)$request->get('q', 0);
        $questionData = $this->attemptService->getQuestionForDisplay($attemptModel, $questionIndex);

        if (!$questionData) {
            return redirect()->route('student.exam.take', ['id' => $id, 'attempt' => $attempt, 'q' => 0]);
        }

        // Get question summary for progress dots
        $questionSummary = $this->attemptService->getAttemptQuestionSummary($attemptModel);

        return view('frontend.default.exam.take', [
            'exam' => $exam,
            'attempt' => $attemptModel,
            'question' => $questionData['question'],
            'options' => $questionData['options'],
            'currentIndex' => $questionData['index'],
            'totalQuestions' => $questionData['total'],
            'currentAnswer' => $questionData['current_answer'],
            'remainingTime' => $this->attemptService->getRemainingTime($attemptModel),
            'questionSummary' => $questionSummary,
        ]);
    }

    /**
     * Save answer via AJAX.
     */
    public function saveAnswer(Request $request, $id, $attempt)
    {
        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $request->validate([
            'question_id' => 'required|integer',
            'answer' => 'nullable',
        ]);

        $this->attemptService->saveAnswer($attemptModel, $request->question_id, $request->answer);

        return response()->json(['success' => true]);
    }

    /**
     * Show submit confirmation (VIZ-17).
     */
    public function confirmSubmit($id, $attempt)
    {
        $exam = Exam::findOrFail($id);
        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        // Get question summary for detailed status
        $questionSummary = $this->attemptService->getAttemptQuestionSummary($attemptModel);
        $answeredCount = count(array_filter($questionSummary, fn($q) => $q['answered']));
        $totalQuestions = count($attemptModel->questions);

        return view('frontend.default.exam.confirm', [
            'exam' => $exam,
            'attempt' => $attemptModel,
            'answeredCount' => $answeredCount,
            'totalQuestions' => $totalQuestions,
            'unanswered' => $totalQuestions - $answeredCount,
            'questionSummary' => $questionSummary,
            'remainingTime' => $this->attemptService->getRemainingTime($attemptModel),
        ]);
    }

    /**
     * Submit exam for grading.
     */
    public function submit(Request $request, $id, $attempt)
    {
        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $attemptModel = $this->attemptService->submitAttempt($attemptModel);

        Session::flash('success', get_phrase('Vizsga beadva!'));
        return redirect()->route('student.exam.result', ['id' => $id, 'attempt' => $attemptModel->id]);
    }

    /**
     * Show exam result (VIZ-13 - immediate result).
     */
    public function result($id, $attempt)
    {
        $exam = Exam::findOrFail($id);
        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['completed', 'timed_out'])
            ->firstOrFail();

        // Check if solutions should be shown (VIZ-14)
        $showSolutions = $this->shouldShowSolutions($exam, $attemptModel);

        return view('frontend.default.exam.result', [
            'exam' => $exam,
            'attempt' => $attemptModel,
            'showSolutions' => $showSolutions,
            'passed' => $attemptModel->passed,
        ]);
    }

    /**
     * Show detailed solutions with explanations (VIZ-14, VIZ-15).
     */
    public function solutions($id, $attempt)
    {
        $exam = Exam::findOrFail($id);
        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['completed', 'timed_out'])
            ->firstOrFail();

        // Check if solutions can be shown
        if (!$this->shouldShowSolutions($exam, $attemptModel)) {
            Session::flash('error', get_phrase('A megoldasok meg nem tekinthetok meg.'));
            return redirect()->route('student.exam.result', ['id' => $id, 'attempt' => $attempt]);
        }

        // Load questions with answers
        $questionIds = $attemptModel->questions;
        $questions = ExamQuestion::whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $questionsWithAnswers = [];
        foreach ($questionIds as $index => $qId) {
            $question = $questions->get($qId);
            if (!$question) continue;

            $userAnswer = $attemptModel->answers[$qId] ?? null;
            $isCorrect = $this->attemptService->isAnswerCorrect($question, $userAnswer);

            $questionsWithAnswers[] = [
                'index' => $index + 1,
                'question' => $question,
                'user_answer' => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect,
                'has_explanation_video' => !empty($question->explanation_video_url),
                'has_comment' => ExamQuestionComment::where('exam_question_id', $question->id)
                    ->where('exam_attempt_id', $attemptModel->id)
                    ->where('user_id', auth()->id())
                    ->exists(),
            ];
        }

        return view('frontend.default.exam.solutions', [
            'exam' => $exam,
            'attempt' => $attemptModel,
            'questionsWithAnswers' => $questionsWithAnswers,
        ]);
    }

    /**
     * Submit a comment on a question (VIZ-16).
     */
    public function submitComment(Request $request, $id, $attempt)
    {
        $request->validate([
            'question_id' => 'required|exists:exam_questions,id',
            'comment' => 'required|string|max:1000',
        ]);

        $attemptModel = ExamAttempt::where('id', $attempt)
            ->where('exam_id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Check if comment already exists
        $existing = ExamQuestionComment::where('exam_question_id', $request->question_id)
            ->where('exam_attempt_id', $attemptModel->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            $existing->update([
                'comment' => $request->comment,
                'status' => 'pending',
            ]);
        } else {
            ExamQuestionComment::create([
                'exam_question_id' => $request->question_id,
                'user_id' => auth()->id(),
                'exam_attempt_id' => $attemptModel->id,
                'comment' => $request->comment,
                'status' => 'pending',
            ]);
        }

        return response()->json(['success' => true, 'message' => get_phrase('Koszonjuk az eszrevetelt!')]);
    }

    /**
     * Determine if solutions should be shown based on exam config (VIZ-14).
     */
    protected function shouldShowSolutions(Exam $exam, ExamAttempt $attempt): bool
    {
        switch ($exam->show_solutions) {
            case 'immediately':
                return true;

            case 'after_close':
                // Show after exam closes (ends_at passed OR status is 'closed')
                if ($exam->status === 'closed') {
                    return true;
                }
                if ($exam->ends_at && now() > $exam->ends_at) {
                    return true;
                }
                return false;

            case 'never':
                return false;

            default:
                return false;
        }
    }

    /**
     * Check if user can access an exam based on participants list.
     *
     * If the exam has specific participants defined, the user must be in the list.
     * If no participants are defined, the exam is open to all (user group still applies).
     *
     * @param Exam $exam
     * @param \App\Models\User $user
     * @return bool
     */
    protected function canAccessExam(Exam $exam, $user): bool
    {
        // If no participants are specified, exam is open to all matching user groups
        if ($exam->examParticipants()->count() === 0) {
            return true;
        }

        // Check if user is in the participants list
        return $exam->examParticipants()->where('user_id', $user->id)->exists();
    }
}
