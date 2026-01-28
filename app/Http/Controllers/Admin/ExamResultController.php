<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Services\ExamExportService;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * ExamResultController
 *
 * Admin controller for viewing and exporting exam results (VIZ-18).
 */
class ExamResultController extends Controller
{
    public function __construct(
        protected ExamExportService $exportService
    ) {}

    /**
     * Display exam results list with filters.
     */
    public function index(Request $request, $examId)
    {
        $exam = Exam::findOrFail($examId);

        $query = ExamAttempt::where('exam_id', $examId)
            ->with(['user.userGroup']);

        // Filters
        if ($request->filled('status')) {
            if ($request->status === 'completed') {
                $query->whereIn('status', ['completed', 'timed_out']);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('passed')) {
            $query->where('passed', $request->passed === 'yes');
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->where('started_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }

        if ($request->filled('date_to')) {
            $query->where('started_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        $attempts = $query->orderBy('completed_at', 'desc')->paginate(30);

        // Statistics
        $statsQuery = ExamAttempt::where('exam_id', $examId);
        $completedQuery = ExamAttempt::where('exam_id', $examId)->whereIn('status', ['completed', 'timed_out']);

        $stats = [
            'total' => (clone $completedQuery)->count(),
            'passed' => (clone $statsQuery)->where('passed', true)->count(),
            'failed' => (clone $completedQuery)->where('passed', false)->count(),
            'avg_score' => (clone $completedQuery)->avg('score_percentage'),
            'avg_time' => (clone $completedQuery)->avg('time_spent_seconds'),
        ];

        return view('admin.exam_result.index', [
            'exam' => $exam,
            'attempts' => $attempts,
            'stats' => $stats,
        ]);
    }

    /**
     * Export exam results to Excel (VIZ-18).
     */
    public function export(Request $request, $examId)
    {
        $exam = Exam::findOrFail($examId);

        $filters = [
            'status' => $request->get('status', 'completed'),
            'passed' => $request->has('passed') ? ($request->passed === 'yes') : null,
            'date_from' => $request->date_from ? Carbon::parse($request->date_from) : null,
            'date_to' => $request->date_to ? Carbon::parse($request->date_to) : null,
        ];

        try {
            $filePath = $this->exportService->exportResults($exam, $filters);

            return response()->download($filePath)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['export' => 'Export hiba: ' . $e->getMessage()]);
        }
    }

    /**
     * Show detailed view of a single attempt.
     */
    public function detail($examId, $attemptId)
    {
        $exam = Exam::findOrFail($examId);
        $attempt = ExamAttempt::where('id', $attemptId)
            ->where('exam_id', $examId)
            ->with(['user', 'comments'])
            ->firstOrFail();

        // Load questions with user answers
        $questionIds = $attempt->questions ?? [];
        $questions = ExamQuestion::whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $questionsData = [];
        foreach ($questionIds as $index => $qId) {
            $question = $questions->get($qId);
            if (!$question) continue;

            $questionsData[] = [
                'index' => $index + 1,
                'question' => $question,
                'user_answer' => $attempt->answers[$qId] ?? null,
                'is_correct' => $this->isCorrect($question, $attempt->answers[$qId] ?? null),
            ];
        }

        return view('admin.exam_result.detail', [
            'exam' => $exam,
            'attempt' => $attempt,
            'questionsData' => $questionsData,
        ]);
    }

    /**
     * Check if user answer is correct.
     */
    protected function isCorrect($question, $userAnswer): bool
    {
        if ($userAnswer === null) return false;

        $correct = $question->correct_answer;

        if ($question->type === 'mcq') {
            $userArr = is_array($userAnswer) ? $userAnswer : [$userAnswer];
            $correctArr = is_array($correct) ? $correct : [$correct];
            sort($userArr);
            sort($correctArr);
            return $userArr === $correctArr;
        }

        if ($question->type === 'true_false') {
            return strtolower((string)$userAnswer) === strtolower((string)$correct);
        }

        // fill_blanks
        $userArr = is_array($userAnswer) ? $userAnswer : [$userAnswer];
        $correctArr = is_array($correct) ? $correct : [$correct];
        if (count($userArr) !== count($correctArr)) return false;
        for ($i = 0; $i < count($correctArr); $i++) {
            if (strtolower(trim($userArr[$i] ?? '')) !== strtolower(trim($correctArr[$i]))) {
                return false;
            }
        }
        return true;
    }
}
