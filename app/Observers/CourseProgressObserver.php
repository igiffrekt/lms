<?php

namespace App\Observers;

use App\Models\Watch_history;
use App\Services\CreditPointService;
use App\Services\LicenseService;
use Illuminate\Support\Facades\Log;

class CourseProgressObserver
{
    protected CreditPointService $creditService;
    protected LicenseService $licenseService;

    public function __construct(CreditPointService $creditService, LicenseService $licenseService)
    {
        $this->creditService = $creditService;
        $this->licenseService = $licenseService;
    }

    /**
     * Handle course completion (LIC-05)
     * Triggered when Watch_history is updated with completed_date
     */
    public function updated(Watch_history $watchHistory)
    {
        // Check if course was just completed (completed_date was null, now has value)
        if ($this->isJustCompleted($watchHistory)) {
            $this->awardCreditForCourse($watchHistory->student_id, $watchHistory->course_id);
        }
    }

    /**
     * Check if course completion status just changed
     */
    protected function isJustCompleted(Watch_history $watchHistory): bool
    {
        // Check if completed_date just got set (was null, now has value)
        $wasNotComplete = $watchHistory->getOriginal('completed_date') === null;
        $isNowComplete = $watchHistory->completed_date !== null;

        return $wasNotComplete && $isNowComplete;
    }

    /**
     * Award credit points for course completion
     */
    protected function awardCreditForCourse(int $userId, int $courseId): void
    {
        $course = \App\Models\Course::find($courseId);

        if (!$course || $course->credit_points <= 0) {
            return; // No credit points configured for this course
        }

        // Get user's active licenses
        $licenses = $this->licenseService->getUserLicenses($userId)
            ->where('status', 'active');

        if ($licenses->isEmpty()) {
            Log::info("No active licenses for user", [
                'user_id' => $userId,
                'course_id' => $courseId,
            ]);
            return;
        }

        foreach ($licenses as $license) {
            // Check if already awarded for this course
            if ($this->creditService->alreadyAwarded($license, 'course_completion', $courseId)) {
                Log::info("Credit points already awarded for this course", [
                    'user_id' => $userId,
                    'license_id' => $license->id,
                    'course_id' => $courseId,
                ]);
                continue;
            }

            // Award credit points
            try {
                $this->creditService->awardPoints(
                    $license,
                    $course->credit_points,
                    'course_completion',
                    $courseId,
                    "Tanfolyam teljesítve: {$course->title}"
                );

                Log::info("Credit points awarded", [
                    'user_id' => $userId,
                    'license_id' => $license->id,
                    'course_id' => $courseId,
                    'course_title' => $course->title,
                    'points' => $course->credit_points,
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to award credit points", [
                    'error' => $e->getMessage(),
                    'user_id' => $userId,
                    'license_id' => $license->id,
                    'course_id' => $courseId,
                ]);
            }
        }
    }
}
