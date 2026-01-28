<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Support\Collection;

/**
 * ExamService
 *
 * Handles question selection logic for exams including random selection,
 * filtering by category/difficulty, and statistics calculation.
 */
class ExamService
{
    /**
     * Select random questions for an exam based on filters.
     *
     * @param array $filters [
     *   'category_ids' => array|null,     // Filter by categories
     *   'difficulty_min' => int|null,     // Min difficulty (1-5)
     *   'difficulty_max' => int|null,     // Max difficulty (1-5)
     *   'include_public_only' => bool,    // Only public questions
     *   'exclude_ids' => array,           // Exclude specific questions
     * ]
     * @param int $count Number of questions to select
     * @return Collection<ExamQuestion>
     */
    public function selectQuestionsForExam(array $filters, int $count): Collection
    {
        $query = ExamQuestion::query()
            ->where('is_active', true);

        // Category filter
        if (!empty($filters['category_ids'])) {
            $query->whereIn('exam_category_id', $filters['category_ids']);
        }

        // Difficulty range
        if (isset($filters['difficulty_min'])) {
            $query->where('difficulty', '>=', $filters['difficulty_min']);
        }
        if (isset($filters['difficulty_max'])) {
            $query->where('difficulty', '<=', $filters['difficulty_max']);
        }

        // Public only
        if (!empty($filters['include_public_only'])) {
            $query->where('is_public', true);
        }

        // Exclude specific questions
        if (!empty($filters['exclude_ids'])) {
            $query->whereNotIn('id', $filters['exclude_ids']);
        }

        // Random selection
        return $query->inRandomOrder()
            ->limit($count)
            ->get();
    }

    /**
     * Calculate total points for an exam based on selected questions.
     *
     * @param array $questionIds
     * @return int
     */
    public function calculateTotalPoints(array $questionIds): int
    {
        if (empty($questionIds)) {
            return 0;
        }

        return (int) ExamQuestion::whereIn('id', $questionIds)
            ->sum('points');
    }

    /**
     * Get question statistics by category for exam creation preview.
     *
     * @param array|null $categoryIds Optional filter by categories
     * @return Collection
     */
    public function getQuestionStatsByCategory(array $categoryIds = null): Collection
    {
        $query = ExamQuestion::query()
            ->where('is_active', true)
            ->selectRaw('exam_category_id, COUNT(*) as total, AVG(difficulty) as avg_difficulty')
            ->groupBy('exam_category_id')
            ->with('category');

        if ($categoryIds) {
            $query->whereIn('exam_category_id', $categoryIds);
        }

        return $query->get();
    }

    /**
     * Check if exam is currently open for taking.
     *
     * @param Exam $exam
     * @return bool
     */
    public function isExamOpen(Exam $exam): bool
    {
        if ($exam->status !== 'open') {
            return false;
        }

        $now = now();

        // Check start time
        if ($exam->starts_at && $now < $exam->starts_at) {
            return false;
        }

        // Check end time
        if ($exam->ends_at && $now > $exam->ends_at) {
            return false;
        }

        return true;
    }

    /**
     * Get available questions count for given filters.
     *
     * @param array $filters
     * @return int
     */
    public function getAvailableQuestionCount(array $filters): int
    {
        $query = ExamQuestion::query()
            ->where('is_active', true);

        if (!empty($filters['category_ids'])) {
            $query->whereIn('exam_category_id', $filters['category_ids']);
        }

        if (isset($filters['difficulty_min'])) {
            $query->where('difficulty', '>=', $filters['difficulty_min']);
        }

        if (isset($filters['difficulty_max'])) {
            $query->where('difficulty', '<=', $filters['difficulty_max']);
        }

        return $query->count();
    }

    /**
     * Get exam pass percentage for a specific user.
     * Returns beginner percentage if user is beginner.
     *
     * @param Exam $exam
     * @param bool $isBeginner
     * @return int
     */
    public function getPassPercentageForUser(Exam $exam, bool $isBeginner = false): int
    {
        if ($isBeginner && $exam->pass_percentage_beginner !== null) {
            return $exam->pass_percentage_beginner;
        }

        return $exam->pass_percentage;
    }

    /**
     * Calculate score percentage from points earned.
     *
     * @param int $earnedPoints
     * @param int $totalPoints
     * @return float
     */
    public function calculateScorePercentage(int $earnedPoints, int $totalPoints): float
    {
        if ($totalPoints === 0) {
            return 0.0;
        }

        return round(($earnedPoints / $totalPoints) * 100, 2);
    }

    /**
     * Check if a score percentage passes the exam.
     *
     * @param float $scorePercentage
     * @param Exam $exam
     * @param bool $isBeginner
     * @return bool
     */
    public function isPassing(float $scorePercentage, Exam $exam, bool $isBeginner = false): bool
    {
        $passPercentage = $this->getPassPercentageForUser($exam, $isBeginner);
        return $scorePercentage >= $passPercentage;
    }
}
