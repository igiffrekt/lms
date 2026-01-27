<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * UserLicense Model
 *
 * Represents a license assigned to a user with validity period and credit point tracking.
 *
 * @property int $id
 * @property int $user_id
 * @property int $license_type_id
 * @property string $valid_from
 * @property string $valid_until
 * @property int $earned_credit_points
 * @property string $status
 * @property string|null $renewed_at
 */
class UserLicense extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'license_type_id',
        'valid_from',
        'valid_until',
        'earned_credit_points',
        'status',
        'renewed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
        'renewed_at' => 'datetime',
    ];

    /**
     * Get the user that owns the license.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the license type for this user license.
     */
    public function licenseType()
    {
        return $this->belongsTo(LicenseType::class)->withDefault();
    }

    /**
     * Get the credit point transactions for this user license.
     */
    public function creditPointTransactions()
    {
        return $this->hasMany(CreditPointTransaction::class);
    }

    /**
     * Get the remaining credit points needed for renewal.
     *
     * @return int
     */
    public function getRemainingPointsAttribute()
    {
        return max(0, $this->licenseType->credit_points_required - $this->earned_credit_points);
    }

    /**
     * Check if the license is expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute()
    {
        return $this->valid_until < now();
    }

    /**
     * Get the progress percentage toward renewal credit requirement.
     *
     * @return float
     */
    public function getProgressPercentageAttribute()
    {
        if ($this->licenseType->credit_points_required == 0) {
            return 100;
        }

        return min(100, ($this->earned_credit_points / $this->licenseType->credit_points_required) * 100);
    }
}
