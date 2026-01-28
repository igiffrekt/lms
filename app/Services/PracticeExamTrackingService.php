<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * PracticeExamTrackingService
 *
 * Tracks practice exam completions per month (VIZ-22).
 * Used for enforcing monthly practice requirements for referees.
 */
class PracticeExamTrackingService
{
    /**
     * Record a practice exam completion.
     * Practice completions are tracked via exam_attempts table.
     */
    public function recordPracticeCompletion(User $user, Exam $exam, ExamAttempt $attempt): void
    {
        // Practice completions are tracked via the exam_attempts table
        // No additional tracking needed - we query attempts when checking requirements
        // This method exists for extensibility (e.g., notifications, badges)
    }

    /**
     * Check if user has met monthly practice requirement (VIZ-22).
     *
     * @param User $user
     * @param int $year
     * @param int $month
     * @param int $requiredCount Minimum practice exams required
     * @return array [met: bool, completed: int, required: int]
     */
    public function checkMonthlyRequirement(User $user, int $year, int $month, int $requiredCount = 1): array
    {
        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $completed = ExamAttempt::where('user_id', $user->id)
            ->whereHas('exam', function ($q) {
                $q->where('type', 'practice')
                    ->where('is_practice_required', true);
            })
            ->whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$startOfMonth, $endOfMonth])
            ->count();

        return [
            'met' => $completed >= $requiredCount,
            'completed' => $completed,
            'required' => $requiredCount,
        ];
    }

    /**
     * Get practice exam statistics for a user.
     *
     * @param User $user
     * @param int $months Number of months to look back
     * @return array
     */
    public function getUserPracticeStats(User $user, int $months = 6): array
    {
        $stats = [];

        for ($i = 0; $i < $months; $i++) {
            $date = now()->subMonths($i);
            $year = $date->year;
            $month = $date->month;

            $requirement = $this->checkMonthlyRequirement($user, $year, $month);

            $stats[] = [
                'year' => $year,
                'month' => $month,
                'month_name' => $date->translatedFormat('Y. F'),
                'completed' => $requirement['completed'],
                'required' => $requirement['required'],
                'met' => $requirement['met'],
            ];
        }

        return $stats;
    }

    /**
     * Get users who haven't met practice requirement for current month.
     *
     * @return array
     */
    public function getUsersWithPendingRequirement(): array
    {
        $year = now()->year;
        $month = now()->month;

        // Get all users who should complete practice exams
        // (those in groups with practice-required exams)
        $users = User::whereHas('userGroup', function ($q) {
            $q->where('is_active', true);
        })->get();

        $pending = [];
        foreach ($users as $user) {
            $requirement = $this->checkMonthlyRequirement($user, $year, $month);
            if (!$requirement['met']) {
                $pending[] = [
                    'user' => $user,
                    'completed' => $requirement['completed'],
                    'required' => $requirement['required'],
                ];
            }
        }

        return $pending;
    }

    /**
     * Get practice completion summary for an exam.
     *
     * @param Exam $exam
     * @param int|null $year
     * @param int|null $month
     * @return array
     */
    public function getExamPracticeSummary(Exam $exam, ?int $year = null, ?int $month = null): array
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $attempts = ExamAttempt::where('exam_id', $exam->id)
            ->whereIn('status', ['completed', 'timed_out'])
            ->whereBetween('completed_at', [$startOfMonth, $endOfMonth])
            ->get();

        return [
            'exam_id' => $exam->id,
            'exam_title' => $exam->title,
            'year' => $year,
            'month' => $month,
            'total_attempts' => $attempts->count(),
            'unique_users' => $attempts->pluck('user_id')->unique()->count(),
            'passed' => $attempts->where('passed', true)->count(),
            'avg_score' => round($attempts->avg('score_percentage') ?? 0, 1),
        ];
    }
}
