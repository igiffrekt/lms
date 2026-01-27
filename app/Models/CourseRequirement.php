<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * CourseRequirement Model
 *
 * Kurzus-követelmény: összeköti a kurzusokat felhasználói csoportokkal,
 * meghatározva, hogy egy kurzus kötelező, opcionális vagy ajánlott-e
 * egy adott csoport számára, opcionális időkorlátos periódussal.
 *
 * @property int $id
 * @property int $course_id
 * @property int|null $user_group_id
 * @property string $type
 * @property \Carbon\Carbon|null $starts_at
 * @property \Carbon\Carbon|null $ends_at
 * @property string|null $description
 * @property int|null $created_by
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class CourseRequirement extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'course_id',
        'user_group_id',
        'type',
        'starts_at',
        'ends_at',
        'description',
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
     * Get the course that this requirement belongs to.
     */
    public function course()
    {
        return $this->belongsTo(Course::class)->withDefault();
    }

    /**
     * Get the user group that this requirement belongs to.
     * Returns null if requirement applies to all groups.
     */
    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class)->withDefault();
    }

    /**
     * Get the admin user who created this requirement.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }

    /**
     * Scope: Filter to only active requirements.
     * Active means: current date is between starts_at and ends_at (if set).
     */
    public function scopeActive($query)
    {
        $now = Carbon::now();

        return $query->where(function ($q) use ($now) {
            // starts_at is null OR starts_at <= now
            $q->where(function ($q2) use ($now) {
                $q2->whereNull('starts_at')
                   ->orWhere('starts_at', '<=', $now);
            });
        })->where(function ($q) use ($now) {
            // ends_at is null OR ends_at >= now
            $q->whereNull('ends_at')
              ->orWhere('ends_at', '>=', $now);
        });
    }

    /**
     * Scope: Filter requirements for a specific user group.
     * Includes requirements where user_group_id is null (all groups).
     */
    public function scopeForUserGroup($query, $groupId)
    {
        return $query->where(function ($q) use ($groupId) {
            $q->whereNull('user_group_id')
              ->orWhere('user_group_id', $groupId);
        });
    }

    /**
     * Scope: Filter to only mandatory requirements.
     */
    public function scopeMandatory($query)
    {
        return $query->where('type', 'mandatory');
    }

    /**
     * Scope: Filter to only optional requirements.
     */
    public function scopeOptional($query)
    {
        return $query->where('type', 'optional');
    }

    /**
     * Scope: Filter to only recommended requirements.
     */
    public function scopeRecommended($query)
    {
        return $query->where('type', 'recommended');
    }

    /**
     * Accessor: Check if the requirement is currently active.
     *
     * @return bool
     */
    public function getIsActiveAttribute(): bool
    {
        $now = Carbon::now();

        // Check starts_at
        if ($this->starts_at && $this->starts_at > $now) {
            return false;
        }

        // Check ends_at
        if ($this->ends_at && $this->ends_at < $now) {
            return false;
        }

        return true;
    }

    /**
     * Accessor: Get the status for display.
     *
     * @return string
     */
    public function getStatusAttribute(): string
    {
        $now = Carbon::now();

        if ($this->starts_at && $this->starts_at > $now) {
            return 'future'; // Jövőben
        }

        if ($this->ends_at && $this->ends_at < $now) {
            return 'expired'; // Lejárt
        }

        return 'active'; // Aktív
    }

    /**
     * Accessor: Get the type label in Hungarian.
     *
     * @return string
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'mandatory' => 'Kötelező',
            'optional' => 'Opcionális',
            'recommended' => 'Ajánlott',
            default => $this->type,
        };
    }
}
