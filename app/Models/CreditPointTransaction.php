<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CreditPointTransaction Model
 *
 * Represents a credit point transaction for auditing purposes.
 * Tracks points earned or deducted with source information.
 *
 * @property int $id
 * @property int $user_license_id
 * @property int $points
 * @property string $source_type
 * @property int|null $source_id
 * @property string|null $description
 * @property int|null $awarded_by
 * @property string $awarded_at
 */
class CreditPointTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_license_id',
        'points',
        'source_type',
        'source_id',
        'description',
        'awarded_by',
        'awarded_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'awarded_at' => 'datetime',
    ];

    /**
     * Get the user license that owns the transaction.
     */
    public function userLicense()
    {
        return $this->belongsTo(UserLicense::class);
    }

    /**
     * Get the user who awarded the credit points (for manual entries).
     */
    public function awardedBy()
    {
        return $this->belongsTo(User::class, 'awarded_by');
    }
}
