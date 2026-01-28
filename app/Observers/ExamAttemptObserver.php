<?php

namespace App\Observers;

use App\Models\ExamAttempt;
use App\Services\CreditPointService;
use App\Services\PracticeExamTrackingService;
use Illuminate\Support\Facades\Log;

/**
 * ExamAttemptObserver
 *
 * Observes exam attempt completion for:
 * - Credit point awards on passed exams
 * - Practice exam tracking (VIZ-22)
 */
class ExamAttemptObserver
{
    public function __construct(
        protected CreditPointService $creditService,
        protected PracticeExamTrackingService $practiceService
    ) {}

    /**
     * Handle the "updated" event - triggered when attempt is completed.
     */
    public function updated(ExamAttempt $attempt): void
    {
        // Only process if status changed to completed/timed_out
        if (!in_array($attempt->status, ['completed', 'timed_out'])) {
            return;
        }

        // Check if this is a status change (not just update)
        if (!$attempt->wasChanged('status')) {
            return;
        }

        $exam = $attempt->exam;
        $user = $attempt->user;

        // Track practice exam completion (VIZ-22)
        if ($exam->type === 'practice') {
            $this->practiceService->recordPracticeCompletion($user, $exam, $attempt);
            Log::info("ExamAttempt {$attempt->id}: Practice exam completion recorded for user {$user->id}");
        }

        // Award credit points if passed and exam has credit points
        if ($attempt->passed && $exam->credit_points > 0) {
            $this->awardCreditPoints($attempt);
        }
    }

    /**
     * Award credit points to user's active licenses.
     */
    protected function awardCreditPoints(ExamAttempt $attempt): void
    {
        $exam = $attempt->exam;
        $user = $attempt->user;

        // Get all active licenses for the user
        $licenses = $user->userLicenses()->where('status', 'active')->get();

        if ($licenses->isEmpty()) {
            Log::info("ExamAttempt {$attempt->id}: User {$user->id} has no active licenses, skipping credit award");
            return;
        }

        foreach ($licenses as $license) {
            // Check if already awarded for this exam
            if ($this->creditService->alreadyAwarded($license, 'exam_passed', $exam->id)) {
                Log::info("ExamAttempt {$attempt->id}: Credits already awarded to license {$license->id} for exam {$exam->id}");
                continue;
            }

            try {
                $this->creditService->awardPoints(
                    $license,
                    $exam->credit_points,
                    'exam_passed',
                    $exam->id,
                    "Vizsga teljesitve: {$exam->title}"
                );

                Log::info("ExamAttempt {$attempt->id}: Awarded {$exam->credit_points} credits to license {$license->id}");

            } catch (\Exception $e) {
                Log::error("ExamAttempt {$attempt->id}: Failed to award credits - " . $e->getMessage());
            }
        }
    }
}
