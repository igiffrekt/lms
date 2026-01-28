<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\UserGroup;
use App\Services\ExamExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
     * Export individual attempt to PDF.
     */
    public function exportPdf($examId, $attemptId)
    {
        $exam = Exam::findOrFail($examId);
        $attempt = ExamAttempt::where('id', $attemptId)
            ->where('exam_id', $examId)
            ->with(['user.userGroup'])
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

        $pdf = Pdf::loadView('admin.exam_result.pdf', [
            'exam' => $exam,
            'attempt' => $attempt,
            'questionsData' => $questionsData,
        ]);

        $filename = 'vizsga_' . $exam->slug . '_' . ($attempt->user->name ?? 'user') . '_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Reports dashboard with charts and analytics.
     */
    public function reports(Request $request)
    {
        // Get filter parameters
        $examId = $request->get('exam_id');
        $dateFrom = $request->get('date_from') ? Carbon::parse($request->date_from)->startOfDay() : now()->subMonths(3)->startOfDay();
        $dateTo = $request->get('date_to') ? Carbon::parse($request->date_to)->endOfDay() : now()->endOfDay();
        $userGroupId = $request->get('user_group_id');

        // Get all exams for filter dropdown
        $exams = Exam::where('status', '!=', 'deleted')
            ->orderBy('title')
            ->get();

        // Get all user groups for filter dropdown
        $userGroups = UserGroup::orderBy('name')->get();

        // Base query for attempts
        $attemptsQuery = ExamAttempt::whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo]);

        if ($examId) {
            $attemptsQuery->where('exam_id', $examId);
        }

        if ($userGroupId) {
            $attemptsQuery->whereHas('user', function ($q) use ($userGroupId) {
                $q->where('user_group_id', $userGroupId);
            });
        }

        // Overall statistics
        $totalAttempts = (clone $attemptsQuery)->count();
        $passedAttempts = (clone $attemptsQuery)->where('passed', true)->count();
        $failedAttempts = $totalAttempts - $passedAttempts;
        $avgScore = (clone $attemptsQuery)->avg('score_percentage') ?? 0;
        $avgTime = (clone $attemptsQuery)->avg('time_spent_seconds') ?? 0;

        // Pass rate by exam (chart data)
        $passRateByExam = ExamAttempt::select(
                'exam_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN passed = 1 THEN 1 ELSE 0 END) as passed_count'),
                DB::raw('AVG(score_percentage) as avg_score')
            )
            ->whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo])
            ->when($examId, fn($q) => $q->where('exam_id', $examId))
            ->when($userGroupId, function ($q) use ($userGroupId) {
                $q->whereHas('user', fn($sub) => $sub->where('user_group_id', $userGroupId));
            })
            ->groupBy('exam_id')
            ->with('exam:id,title')
            ->get();

        // Daily attempts trend (chart data)
        $dailyTrend = ExamAttempt::select(
                DB::raw('DATE(completed_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN passed = 1 THEN 1 ELSE 0 END) as passed'),
                DB::raw('AVG(score_percentage) as avg_score')
            )
            ->whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo])
            ->when($examId, fn($q) => $q->where('exam_id', $examId))
            ->when($userGroupId, function ($q) use ($userGroupId) {
                $q->whereHas('user', fn($sub) => $sub->where('user_group_id', $userGroupId));
            })
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Score distribution (chart data)
        $scoreDistribution = ExamAttempt::select(
                DB::raw('FLOOR(score_percentage / 10) * 10 as score_range'),
                DB::raw('COUNT(*) as count')
            )
            ->whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo])
            ->when($examId, fn($q) => $q->where('exam_id', $examId))
            ->when($userGroupId, function ($q) use ($userGroupId) {
                $q->whereHas('user', fn($sub) => $sub->where('user_group_id', $userGroupId));
            })
            ->groupBy('score_range')
            ->orderBy('score_range')
            ->get();

        // Pass rate by user group
        $passRateByGroup = ExamAttempt::select(
                'users.user_group_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN exam_attempts.passed = 1 THEN 1 ELSE 0 END) as passed_count'),
                DB::raw('AVG(exam_attempts.score_percentage) as avg_score')
            )
            ->join('users', 'exam_attempts.user_id', '=', 'users.id')
            ->whereIn('exam_attempts.status', ['completed', 'timed_out'])
            ->whereBetween('exam_attempts.completed_at', [$dateFrom, $dateTo])
            ->when($examId, fn($q) => $q->where('exam_attempts.exam_id', $examId))
            ->when($userGroupId, fn($q) => $q->where('users.user_group_id', $userGroupId))
            ->groupBy('users.user_group_id')
            ->get()
            ->map(function ($item) {
                $item->group_name = UserGroup::find($item->user_group_id)?->name ?? 'Ismeretlen';
                return $item;
            });

        // Top performers
        $topPerformers = ExamAttempt::select(
                'user_id',
                DB::raw('COUNT(*) as exam_count'),
                DB::raw('AVG(score_percentage) as avg_score'),
                DB::raw('SUM(CASE WHEN passed = 1 THEN 1 ELSE 0 END) as passed_count')
            )
            ->whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo])
            ->when($examId, fn($q) => $q->where('exam_id', $examId))
            ->when($userGroupId, function ($q) use ($userGroupId) {
                $q->whereHas('user', fn($sub) => $sub->where('user_group_id', $userGroupId));
            })
            ->groupBy('user_id')
            ->having('exam_count', '>=', 1)
            ->orderByDesc('avg_score')
            ->limit(10)
            ->with('user:id,name,email')
            ->get();

        // Most difficult questions (lowest correct rate)
        $difficultQuestions = $this->getMostDifficultQuestions($examId, $dateFrom, $dateTo, 10);

        return view('admin.exam_result.reports', [
            'exams' => $exams,
            'userGroups' => $userGroups,
            'selectedExamId' => $examId,
            'selectedUserGroupId' => $userGroupId,
            'dateFrom' => $dateFrom->format('Y-m-d'),
            'dateTo' => $dateTo->format('Y-m-d'),
            'totalAttempts' => $totalAttempts,
            'passedAttempts' => $passedAttempts,
            'failedAttempts' => $failedAttempts,
            'avgScore' => round($avgScore, 1),
            'avgTime' => $avgTime,
            'passRateByExam' => $passRateByExam,
            'dailyTrend' => $dailyTrend,
            'scoreDistribution' => $scoreDistribution,
            'passRateByGroup' => $passRateByGroup,
            'topPerformers' => $topPerformers,
            'difficultQuestions' => $difficultQuestions,
        ]);
    }

    /**
     * Export reports to PDF.
     */
    public function exportReportsPdf(Request $request)
    {
        $dateFrom = $request->get('date_from') ? Carbon::parse($request->date_from)->startOfDay() : now()->subMonths(3)->startOfDay();
        $dateTo = $request->get('date_to') ? Carbon::parse($request->date_to)->endOfDay() : now()->endOfDay();
        $examId = $request->get('exam_id');

        $attemptsQuery = ExamAttempt::whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo]);

        if ($examId) {
            $attemptsQuery->where('exam_id', $examId);
        }

        $stats = [
            'total' => (clone $attemptsQuery)->count(),
            'passed' => (clone $attemptsQuery)->where('passed', true)->count(),
            'avgScore' => round((clone $attemptsQuery)->avg('score_percentage') ?? 0, 1),
        ];

        $exam = $examId ? Exam::find($examId) : null;

        $pdf = Pdf::loadView('admin.exam_result.reports_pdf', [
            'stats' => $stats,
            'exam' => $exam,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('vizsga_report_' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Get most difficult questions based on correct answer rate.
     */
    protected function getMostDifficultQuestions($examId, $dateFrom, $dateTo, $limit = 10): array
    {
        $attempts = ExamAttempt::whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$dateFrom, $dateTo])
            ->when($examId, fn($q) => $q->where('exam_id', $examId))
            ->get();

        $questionStats = [];

        foreach ($attempts as $attempt) {
            $questionIds = $attempt->questions ?? [];
            $answers = $attempt->answers ?? [];

            foreach ($questionIds as $qId) {
                if (!isset($questionStats[$qId])) {
                    $questionStats[$qId] = ['total' => 0, 'correct' => 0];
                }
                $questionStats[$qId]['total']++;

                $question = ExamQuestion::find($qId);
                if ($question && $this->isCorrect($question, $answers[$qId] ?? null)) {
                    $questionStats[$qId]['correct']++;
                }
            }
        }

        // Calculate success rate and sort
        $results = [];
        foreach ($questionStats as $qId => $stats) {
            if ($stats['total'] >= 5) { // Minimum 5 attempts
                $question = ExamQuestion::find($qId);
                if ($question) {
                    $results[] = [
                        'question' => $question,
                        'total' => $stats['total'],
                        'correct' => $stats['correct'],
                        'rate' => round(($stats['correct'] / $stats['total']) * 100, 1),
                    ];
                }
            }
        }

        usort($results, fn($a, $b) => $a['rate'] <=> $b['rate']);

        return array_slice($results, 0, $limit);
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
