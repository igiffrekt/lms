<?php

namespace App\Services;

use App\Models\UserLicense;
use App\Models\CreditPointTransaction;
use App\Models\Course;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class CreditPointService
{
    protected LicenseService $licenseService;
    protected ?VideoWatchVerificationService $verificationService = null;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Set verification service (optional dependency for canAwardCourseCredits)
     */
    public function setVerificationService(VideoWatchVerificationService $verificationService): self
    {
        $this->verificationService = $verificationService;
        return $this;
    }

    /**
     * Award credit points to a user's license (LIC-05)
     *
     * @param UserLicense $license
     * @param int $points
     * @param string $sourceType - 'course_completion', 'exam_passed', 'manual_admin', 'external_recognition'
     * @param int|null $sourceId - related course/exam ID
     * @param string|null $description
     * @param int|null $awardedBy - admin user ID if manual
     * @return CreditPointTransaction
     */
    public function awardPoints(
        UserLicense $license,
        int $points,
        string $sourceType,
        ?int $sourceId = null,
        ?string $description = null,
        ?int $awardedBy = null
    ): CreditPointTransaction {
        // Create transaction record
        $transaction = CreditPointTransaction::create([
            'user_license_id' => $license->id,
            'points' => $points,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'description' => $description,
            'awarded_by' => $awardedBy,
            'awarded_at' => Carbon::now(),
        ]);

        // Update license earned points
        $license->increment('earned_credit_points', $points);
        $license->refresh();

        // Check if license can be auto-renewed
        if ($this->licenseService->creditRequirementsMet($license)) {
            // Auto-renew if requirements met and license is active
            if ($license->status === 'active') {
                try {
                    $this->licenseService->renewLicense($license);
                } catch (\Exception $e) {
                    // Log but don't fail the award - renewal can be done manually
                    \Log::info("Auto-renewal skipped for license {$license->id}: " . $e->getMessage());
                }
            }
        }

        return $transaction;
    }

    /**
     * Manually award points by admin (LIC-06)
     *
     * @param UserLicense $license
     * @param int $points
     * @param string $description - required for manual awards
     * @param int $adminId
     * @return CreditPointTransaction
     */
    public function manualAward(
        UserLicense $license,
        int $points,
        string $description,
        int $adminId
    ): CreditPointTransaction {
        return $this->awardPoints(
            $license,
            $points,
            'manual_admin',
            null,
            $description,
            $adminId
        );
    }

    /**
     * Get credit history for a license
     *
     * @param UserLicense $license
     * @return Collection
     */
    public function getHistory(UserLicense $license): Collection
    {
        return CreditPointTransaction::where('user_license_id', $license->id)
            ->with('awardedBy')
            ->orderBy('awarded_at', 'desc')
            ->get();
    }

    /**
     * Get remaining points needed for a license (LIC-08)
     *
     * @param UserLicense $license
     * @return int - 0 if requirement already met
     */
    public function getRemainingPoints(UserLicense $license): int
    {
        $license->load('licenseType');
        return max(0, $license->licenseType->credit_points_required - $license->earned_credit_points);
    }

    /**
     * Check if points were already awarded for a source (prevent duplicates)
     *
     * @param UserLicense $license
     * @param string $sourceType
     * @param int $sourceId
     * @return bool
     */
    public function alreadyAwarded(UserLicense $license, string $sourceType, int $sourceId): bool
    {
        return CreditPointTransaction::where('user_license_id', $license->id)
            ->where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->exists();
    }

    /**
     * Check if course credits can be awarded for a user's license (TAN-04)
     * Returns true only if all video lessons in the course are verified
     *
     * @param UserLicense $license
     * @param int $courseId
     * @return bool
     */
    public function canAwardCourseCredits(UserLicense $license, int $courseId): bool
    {
        // If already awarded, return false
        if ($this->alreadyAwarded($license, 'course_completion', $courseId)) {
            return false;
        }

        // If verification service not set, use app container
        $verificationService = $this->verificationService ?? app(VideoWatchVerificationService::class);

        // Check if all lessons are verified
        return $verificationService->areAllLessonsVerified($license->user_id, $courseId);
    }

    /**
     * Get course credit details for display (TAN-04)
     *
     * @param int $courseId
     * @return array
     */
    public function getCourseCreditsInfo(int $courseId): array
    {
        $course = Course::find($courseId);

        if (!$course) {
            return [
                'credit_points' => 0,
                'min_watch_percentage' => 80,
                'title' => '',
            ];
        }

        return [
            'credit_points' => $course->credit_points ?? 0,
            'min_watch_percentage' => $course->effective_min_watch_percentage,
            'title' => $course->title,
        ];
    }
}
