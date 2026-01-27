<?php

namespace App\Services;

use App\Models\UserLicense;
use App\Models\LicenseType;
use App\Models\User;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class LicenseService
{
    /**
     * Assign a license to a user
     *
     * @param int $userId
     * @param int $licenseTypeId
     * @param \DateTime|null $validFrom - defaults to today
     * @return UserLicense
     * @throws \Exception if user already has this license type
     */
    public function assignLicense(int $userId, int $licenseTypeId, ?\DateTime $validFrom = null): UserLicense
    {
        // Check if user already has this license type
        $existingLicense = UserLicense::where('user_id', $userId)
            ->where('license_type_id', $licenseTypeId)
            ->first();

        if ($existingLicense) {
            throw new \Exception('User already has this license type.');
        }

        // Get license type to calculate validity period
        $licenseType = LicenseType::findOrFail($licenseTypeId);

        // Set valid_from to today if not provided
        $validFromDate = $validFrom ? Carbon::instance($validFrom) : Carbon::today();

        // Calculate valid_until based on renewal_period_months
        $validUntilDate = $validFromDate->copy()->addMonths($licenseType->renewal_period_months);

        // Create the license
        $license = UserLicense::create([
            'user_id' => $userId,
            'license_type_id' => $licenseTypeId,
            'valid_from' => $validFromDate,
            'valid_until' => $validUntilDate,
            'earned_credit_points' => 0,
            'status' => 'active',
        ]);

        return $license->load('licenseType', 'user');
    }

    /**
     * Check if a user's license is valid (not expired)
     *
     * @param UserLicense $license
     * @return bool
     */
    public function isValid(UserLicense $license): bool
    {
        return $license->status === 'active' && $license->valid_until >= Carbon::today();
    }

    /**
     * Check if license credit requirements are met
     *
     * @param UserLicense $license
     * @return bool
     */
    public function creditRequirementsMet(UserLicense $license): bool
    {
        $license->load('licenseType');
        return $license->earned_credit_points >= $license->licenseType->credit_points_required;
    }

    /**
     * Renew a license for the next period (LIC-07)
     * Resets earned_credit_points to 0, extends valid_until
     *
     * @param UserLicense $license
     * @return UserLicense
     * @throws \Exception if credit requirements not met
     */
    public function renewLicense(UserLicense $license): UserLicense
    {
        if (!$this->creditRequirementsMet($license)) {
            throw new \Exception('Credit point requirements not met for renewal.');
        }

        $license->load('licenseType');

        // Extend validity from current valid_until (or today if already expired)
        $baseDate = $license->valid_until > Carbon::today()
            ? Carbon::parse($license->valid_until)
            : Carbon::today();

        $newValidUntil = $baseDate->addMonths($license->licenseType->renewal_period_months);

        // Update license
        $license->update([
            'valid_until' => $newValidUntil,
            'earned_credit_points' => 0,
            'renewed_at' => Carbon::now(),
            'status' => 'active',
        ]);

        return $license->fresh();
    }

    /**
     * Get all licenses for a user with status info
     *
     * @param int $userId
     * @return Collection
     */
    public function getUserLicenses(int $userId): Collection
    {
        $licenses = UserLicense::where('user_id', $userId)
            ->with('licenseType')
            ->orderBy('valid_until', 'desc')
            ->get();

        // Add computed status
        $licenses->each(function ($license) {
            $license->computed_status = $this->computeStatus($license);
        });

        return $licenses;
    }

    /**
     * Get licenses expiring within N days
     *
     * @param int $days
     * @return Collection
     */
    public function getExpiringLicenses(int $days = 30): Collection
    {
        $expiryDate = Carbon::today()->addDays($days);

        return UserLicense::where('status', 'active')
            ->where('valid_until', '<=', $expiryDate)
            ->where('valid_until', '>=', Carbon::today())
            ->with('licenseType', 'user')
            ->orderBy('valid_until', 'asc')
            ->get();
    }

    /**
     * Suspend a license
     *
     * @param UserLicense $license
     * @param string|null $reason
     * @return UserLicense
     */
    public function suspendLicense(UserLicense $license, ?string $reason = null): UserLicense
    {
        $license->update([
            'status' => 'suspended',
        ]);

        return $license->fresh();
    }

    /**
     * Compute status with expiry warning
     *
     * @param UserLicense $license
     * @return string
     */
    protected function computeStatus(UserLicense $license): string
    {
        if ($license->status === 'suspended') {
            return 'suspended';
        }

        if ($license->valid_until < Carbon::today()) {
            return 'expired';
        }

        $daysUntilExpiry = Carbon::today()->diffInDays($license->valid_until, false);

        if ($daysUntilExpiry <= 30) {
            return 'expiring_soon';
        }

        return 'valid';
    }
}
