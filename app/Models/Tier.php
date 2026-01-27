<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Tier Model
 *
 * Represents tier classification (keretbesorolás) for users.
 * Examples: NB I, NB II, NB I/B (FEL-08)
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $sort_order
 * @property bool $is_active
 */
class Tier extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the tier assignments for this tier.
     */
    public function tierAssignments()
    {
        return $this->hasMany(TierAssignment::class);
    }

    /**
     * Get the courses linked to this tier (FEL-10).
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'tier_courses')
                    ->withPivot('is_required')
                    ->withTimestamps();
    }

    /**
     * Scope a query to only include active tiers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
