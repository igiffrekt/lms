<?php

namespace App\Observers;

use App\Models\Watch_history;
use App\Models\Lesson;
use App\Services\CreditPointService;
use App\Services\LicenseService;
use App\Services\VideoWatchVerificationService;
use Illuminate\Support\Facades\Log;

class CourseProgressObserver
{
    protected CreditPointService $creditService;
    protected LicenseService $licenseService;
    protected VideoWatchVerificationService $verificationService;

    public function __construct(
        CreditPointService $creditService,
        LicenseService $licenseService,
        VideoWatchVerificationService $verificationService
    ) {
        $this->creditService = $creditService;
        $this->licenseService = $licenseService;
        $this->verificationService = $verificationService;
    }

    /**
     * Handle course completion (LIC-05 + TAN-04)
     * Triggered when Watch_history is updated with completed_date
     */
    public function updated(Watch_history $watchHistory)
    {
        // Check if course was just completed (completed_date was null, now has value)
        if ($this->isJustCompleted($watchHistory)) {
            // Auto-verify non-video lessons when course is completed (TAN-04)
            $this->autoVerifyNonVideoLessons($watchHistory->student_id, $watchHistory->course_id);

            // Only award credits if all video lessons are verified (TAN-04)
            if ($this->canAwardCredits($watchHistory->student_id, $watchHistory->course_id)) {
                $this->awardCreditForCourse($watchHistory->student_id, $watchHistory->course_id);
            } else {
                Log::info("Credit points deferred - video lessons not yet verified", [
                    'user_id' => $watchHistory->student_id,
                    'course_id' => $watchHistory->course_id,
                ]);
            }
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
     * Auto-verify all non-video lessons in a course (TAN-04)
     * Text, PDF, document lessons are auto-verified on course completion
     */
    protected function autoVerifyNonVideoLessons(int $userId, int $courseId): void
    {
        $lessons = Lesson::where('course_id', $courseId)->get();

        foreach ($lessons as $lesson) {
            if (!$this->verificationService->isVideoLesson($lesson->lesson_type)) {
                $this->verificationService->autoVerifyNonVideoLesson($userId, $courseId, $lesson->id);
            }
        }
    }

    /**
     * Check if credits can be awarded for course completion (TAN-04)
     * Returns true only if ALL lessons are verified
     */
    protected function canAwardCredits(int $userId, int $courseId): bool
    {
        // Check if course has any video lessons
        $videoLessons = Lesson::where('course_id', $courseId)
            ->whereIn('lesson_type', ['video', 'youtube', 'vimeo', 'google_drive', 'html5'])
            ->count();

        // If no video lessons, course can be awarded immediately (document-only course)
        if ($videoLessons === 0) {
            Log::info("Course has no video lessons - credit award allowed", [
                'user_id' => $userId,
                'course_id' => $courseId,
            ]);
            return true;
        }

        // Check if all video lessons are verified
        return $this->verificationService->areAllLessonsVerified($userId, $courseId);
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

            // Award credit points with detailed description (TAN-04)
            try {
                $description = "Kurzus: {$course->title}, Kreditpont: {$course->credit_points} (video ellenorzott)";

                $this->creditService->awardPoints(
                    $license,
                    $course->credit_points,
                    'course_completion',
                    $courseId,
                    $description
                );

                Log::info("Credit points awarded after video verification", [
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
