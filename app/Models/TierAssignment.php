<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TierAssignment Model
 *
 * Tracks tier assignments with full history (FEL-09).
 * When a user's tier changes, the previous assignment gets a valid_until date,
 * and a new assignment is created with valid_until = null (current tier).
 *
 * @property int $id
 * @property int $user_id
 * @property int $tier_id
 * @property string $assigned_at
 * @property string|null $valid_until
 * @property int|null $assigned_by
 * @property string|null $notes
 */
class TierAssignment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'tier_id',
        'assigned_at',
        'valid_until',
        'assigned_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'assigned_at' => 'date',
        'valid_until' => 'date',
    ];

    /**
     * Get the user this assignment belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tier for this assignment.
     */
    public function tier()
    {
        return $this->belongsTo(Tier::class);
    }

    /**
     * Get the admin who assigned this tier.
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Scope a query to only include current tier assignments.
     */
    public function scopeCurrent($query)
    {
        return $query->whereNull('valid_until');
    }
}
