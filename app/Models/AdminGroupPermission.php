<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * AdminGroupPermission Model
 *
 * Represents permission grants for admin users to manage specific user groups (FEL-11).
 * Allows fine-grained access control where certain admins can only manage content
 * for specific user groups (e.g., an "Edző coordinator" can only manage coach content).
 *
 * Permission levels:
 * - view: Can view content for this group
 * - edit: Can view and edit content for this group
 * - full: Full access (view, edit, delete) for this group
 *
 * @property int $id
 * @property int $user_id
 * @property int $user_group_id
 * @property string $permission_level
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class AdminGroupPermission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'user_group_id',
        'permission_level',
    ];

    /**
     * Get the user that has this permission.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user group this permission applies to.
     */
    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class);
    }

    /**
     * Check if this permission level allows the given action.
     *
     * @param string $requiredLevel 'view', 'edit', or 'full'
     * @return bool
     */
    public function allows(string $requiredLevel): bool
    {
        $levels = ['view' => 1, 'edit' => 2, 'full' => 3];

        return ($levels[$this->permission_level] ?? 0) >= ($levels[$requiredLevel] ?? 0);
    }
}
