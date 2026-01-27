<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * InPersonTraining Model
 *
 * Represents in-person training events (FEL-12, FEL-13).
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $location
 * @property \Carbon\Carbon $starts_at
 * @property \Carbon\Carbon $ends_at
 * @property int|null $max_participants
 * @property int $credit_points
 * @property int|null $target_user_group_id
 * @property string $status
 * @property int|null $created_by
 */
class InPersonTraining extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'location',
        'starts_at',
        'ends_at',
        'max_participants',
        'credit_points',
        'target_user_group_id',
        'status',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * Get the registrations for this training.
     */
    public function registrations()
    {
        return $this->hasMany(InPersonTrainingRegistration::class, 'training_id');
    }

    /**
     * Get the target user group for this training.
     */
    public function targetUserGroup()
    {
        return $this->belongsTo(UserGroup::class, 'target_user_group_id');
    }

    /**
     * Get the admin who created this training.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get available spots for this training.
     *
     * @return int|null - null if unlimited, int if limited
     */
    public function getAvailableSpotsAttribute()
    {
        if ($this->max_participants === null) {
            return null;
        }

        $registered = $this->registrations()
            ->whereIn('status', ['registered', 'attended', 'completed'])
            ->count();

        return max(0, $this->max_participants - $registered);
    }
}
