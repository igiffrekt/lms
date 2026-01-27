<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * UserGroup Model
 *
 * Represents one of the seven predefined user groups (FEL-01 to FEL-07).
 * Groups determine access levels and payment requirements.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property bool $is_free
 * @property bool $requires_payment
 * @property bool $is_active
 * @property int $sort_order
 */
class UserGroup extends Model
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
        'is_free',
        'requires_payment',
        'is_active',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_free' => 'boolean',
        'requires_payment' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the users in this group.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Scope a query to only include active user groups.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
