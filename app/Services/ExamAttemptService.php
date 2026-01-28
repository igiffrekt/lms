<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * ExamAttemptService
 *
 * Manages the exam attempt lifecycle: start, save answers, check time, submit, grade.
 * Implements VIZ-09 (randomize questions), VIZ-10 (randomize answers), VIZ-11 (timer).
 */
class ExamAttemptService
{
    public function __construct(
        protected ExamService $examService
    ) {}

    /**
     * Check if user can start this exam.
     * Returns [canStart: bool, reason: string|null, attempt: ?ExamAttempt]
     */
    public function canUserStartExam(User $user, Exam $exam): array
    {
        // Check exam is open
        if (!$this->examService->isExamOpen($exam)) {
            return ['canStart' => false, 'reason' => 'A vizsga jelenleg nem elerheto.'];
        }

        // Check max attempts
        $attemptCount = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->whereIn('status', ['completed', 'timed_out'])
            ->count();

        if ($attemptCount >= $exam->max_attempts) {
            return ['canStart' => false, 'reason' => 'Elerted a maximalis probalkozasok szamat.'];
        }

        // Check if user has an in-progress attempt
        $inProgress = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if ($inProgress) {
            return ['canStart' => false, 'reason' => 'Van folyamatban levo vizsgad.', 'attempt' => $inProgress];
        }

        // Check user group targeting
        if ($exam->target_user_group_id && $user->user_group_id !== $exam->target_user_group_id) {
            return ['canStart' => false, 'reason' => 'Ez a vizsga nem elerheto a csoportodnak.'];
        }

        // Practice exams always available (VIZ-21)
        if ($exam->type === 'practice') {
            return ['canStart' => true, 'reason' => null];
        }

        return ['canStart' => true, 'reason' => null];
    }

    /**
     * Start a new exam attempt for the user.
     * VIZ-09: Randomizes question order if enabled.
     */
    public function startAttempt(User $user, Exam $exam): ExamAttempt
    {
        // Get question selection criteria
        $criteria = json_decode($exam->question_criteria, true) ?? [];

        // Select random questions
        $questions = $this->examService->selectQuestionsForExam([
            'category_ids' => $criteria['category_ids'] ?? null,
            'difficulty_min' => $criteria['difficulty_min'] ?? null,
            'difficulty_max' => $criteria['difficulty_max'] ?? null,
        ], $exam->num_questions);

        $questionIds = $questions->pluck('id')->toArray();

        // Randomize question order if enabled (VIZ-09)
        if ($exam->randomize_questions) {
            shuffle($questionIds);
        }

        // Create attempt
        return ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'started_at' => now(),
            'questions' => $questionIds,
            'answers' => [],
            'status' => 'in_progress',
        ]);
    }

    /**
     * Get or resume user's current attempt.
     */
    public function getCurrentAttempt(User $user, Exam $exam): ?ExamAttempt
    {
        return ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();
    }

    /**
     * Get question for display with randomized answers.
     * VIZ-10: Randomizes answer order using consistent seed.
     */
    public function getQuestionForDisplay(ExamAttempt $attempt, int $questionIndex): ?array
    {
        $questionIds = $attempt->questions;

        if (!isset($questionIds[$questionIndex])) {
            return null;
        }

        $question = ExamQuestion::find($questionIds[$questionIndex]);
        if (!$question) {
            return null;
        }

        $exam = $attempt->exam;
        $options = $question->options;

        // Randomize answer order if enabled (VIZ-10)
        if ($exam->randomize_answers && $question->type === 'mcq' && is_array($options)) {
            // Use attempt ID + question ID as seed for consistent randomization
            $seed = $attempt->id * 1000 + $question->id;
            mt_srand($seed);
            shuffle($options);
            mt_srand(); // Reset seed
        }

        return [
            'question' => $question,
            'options' => $options,
            'index' => $questionIndex,
            'total' => count($questionIds),
            'current_answer' => $attempt->answers[$question->id] ?? null,
        ];
    }

    /**
     * Save user's answer for a question.
     */
    public function saveAnswer(ExamAttempt $attempt, int $questionId, mixed $answer): void
    {
        $answers = $attempt->answers ?? [];
        $answers[$questionId] = $answer;
        $attempt->update(['answers' => $answers]);
    }

    /**
     * Calculate remaining time in seconds.
     * VIZ-11: Timer countdown support.
     */
    public function getRemainingTime(ExamAttempt $attempt): int
    {
        $exam = $attempt->exam;
        $startedAt = Carbon::parse($attempt->started_at);
        $deadline = $startedAt->copy()->addMinutes($exam->duration_minutes);
        $remaining = now()->diffInSeconds($deadline, false);

        return max(0, $remaining);
    }

    /**
     * Check if attempt has timed out.
     */
    public function hasTimedOut(ExamAttempt $attempt): bool
    {
        return $this->getRemainingTime($attempt) <= 0;
    }

    /**
     * Submit the exam attempt for grading.
     */
    public function submitAttempt(ExamAttempt $attempt): ExamAttempt
    {
        $exam = $attempt->exam;
        $answers = $attempt->answers ?? [];
        $questionIds = $attempt->questions;

        $correctCount = 0;
        $wrongCount = 0;
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questionIds as $qId) {
            $question = ExamQuestion::find($qId);
            if (!$question) continue;

            $totalPoints += $question->points;
            $userAnswer = $answers[$qId] ?? null;

            if ($this->isAnswerCorrect($question, $userAnswer)) {
                $correctCount++;
                $earnedPoints += $question->points;
            } else {
                $wrongCount++;
            }
        }

        // Calculate percentage
        $scorePercentage = $totalPoints > 0
            ? round(($earnedPoints / $totalPoints) * 100, 2)
            : 0;

        // Determine pass threshold (VIZ-19: beginner threshold support)
        $passThreshold = $this->examService->getPassPercentageForUser(
            $exam,
            $this->isUserBeginner($attempt->user)
        );
        $passed = $scorePercentage >= $passThreshold;

        // Determine status
        $status = $this->hasTimedOut($attempt) ? 'timed_out' : 'completed';

        // Calculate time spent
        $timeSpent = Carbon::parse($attempt->started_at)->diffInSeconds(now());

        $attempt->update([
            'completed_at' => now(),
            'time_spent_seconds' => $timeSpent,
            'correct_count' => $correctCount,
            'wrong_count' => $wrongCount,
            'score_percentage' => $scorePercentage,
            'passed' => $passed,
            'status' => $status,
        ]);

        return $attempt->fresh();
    }

    /**
     * Check if user's answer is correct.
     * Public for use in solutions view (VIZ-14).
     */
    public function isAnswerCorrect(ExamQuestion $question, mixed $userAnswer): bool
    {
        if ($userAnswer === null) {
            return false;
        }

        $correctAnswer = $question->correct_answer;

        switch ($question->type) {
            case 'mcq':
                // For MCQ, compare arrays (multiple correct answers possible)
                $userArr = is_array($userAnswer) ? $userAnswer : [$userAnswer];
                $correctArr = is_array($correctAnswer) ? $correctAnswer : [$correctAnswer];
                sort($userArr);
                sort($correctArr);
                return $userArr === $correctArr;

            case 'true_false':
                return strtolower((string)$userAnswer) === strtolower((string)$correctAnswer);

            case 'fill_blanks':
                // Compare each blank (case-insensitive)
                $userArr = is_array($userAnswer) ? $userAnswer : [$userAnswer];
                $correctArr = is_array($correctAnswer) ? $correctAnswer : [$correctAnswer];
                if (count($userArr) !== count($correctArr)) {
                    return false;
                }
                for ($i = 0; $i < count($correctArr); $i++) {
                    if (strtolower(trim($userArr[$i] ?? '')) !== strtolower(trim($correctArr[$i]))) {
                        return false;
                    }
                }
                return true;

            default:
                return false;
        }
    }

    /**
     * Check if user is considered a beginner (for pass threshold).
     * Currently checks if user has any completed exam attempts.
     */
    protected function isUserBeginner(User $user): bool
    {
        // User is beginner if they have no completed exam attempts
        return ExamAttempt::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count() === 0;
    }

    /**
     * Get all questions for an attempt (for progress dots).
     */
    public function getAttemptQuestionSummary(ExamAttempt $attempt): array
    {
        $questionIds = $attempt->questions;
        $answers = $attempt->answers ?? [];
        $summary = [];

        foreach ($questionIds as $index => $qId) {
            $summary[] = [
                'index' => $index,
                'question_id' => $qId,
                'answered' => isset($answers[$qId]) && $answers[$qId] !== null && $answers[$qId] !== '',
            ];
        }

        return $summary;
    }
}
