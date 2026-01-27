<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * LicenseType Model
 *
 * Represents a type of license that users can hold (e.g., Edzo, Jatekvezetok, Versenybirok)
 * Each license type defines credit point requirements and renewal periods.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $credit_points_required
 * @property int $renewal_period_months
 * @property bool $is_active
 * @property int $sort_order
 */
class LicenseType extends Model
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
        'credit_points_required',
        'renewal_period_months',
        'is_active',
        'sort_order',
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
     * Get the user licenses for this license type.
     */
    public function userLicenses()
    {
        return $this->hasMany(UserLicense::class);
    }

    /**
     * Scope a query to only include active license types.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
