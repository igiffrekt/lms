<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\CustomEmailVerificationNotification;
use App\Notifications\CustomResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail

{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'email_verified_at',
        'user_group_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomEmailVerificationNotification());
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    /**
     * Get the user group that the user belongs to.
     */
    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class)->withDefault();
    }

    /**
     * Get the user's licenses.
     */
    public function userLicenses()
    {
        return $this->hasMany(UserLicense::class);
    }

    /**
     * Get user's licenses with their status, ordered by validity.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLicensesWithStatusAttribute()
    {
        return $this->userLicenses()
            ->with('licenseType')
            ->orderBy('valid_until', 'desc')
            ->get();
    }

    /**
     * Get the total earned credits across all active licenses.
     *
     * @return int
     */
    public function getTotalEarnedCreditsAttribute()
    {
        return $this->userLicenses()
            ->where('status', 'active')
            ->sum('earned_credit_points');
    }

    /**
     * Get the admin group permissions for this user (FEL-11).
     */
    public function adminGroupPermissions()
    {
        return $this->hasMany(AdminGroupPermission::class);
    }

    /**
     * Check if admin has permission for a specific user group (FEL-11).
     *
     * This method checks if the user has the required permission level for a given user group.
     * Super admins (role == 'admin') automatically have full access to all groups.
     *
     * @param int $userGroupId The user group ID to check
     * @param string $level The required permission level ('view', 'edit', or 'full')
     * @return bool True if user has permission, false otherwise
     */
    public function hasGroupPermission(int $userGroupId, string $level = 'view'): bool
    {
        // Super admins (role == 'admin') have full access to all groups
        if ($this->role === 'admin') {
            return true;
        }

        $levels = ['view' => 1, 'edit' => 2, 'full' => 3];
        $permission = $this->adminGroupPermissions()
            ->where('user_group_id', $userGroupId)
            ->first();

        if (!$permission) {
            return false;
        }

        return ($levels[$permission->permission_level] ?? 0) >= ($levels[$level] ?? 0);
    }

    /**
     * Get all user groups this admin has access to (FEL-11).
     *
     * Super admins get all groups. Limited admins only get their assigned groups.
     *
     * @param string $minLevel Minimum permission level required ('view', 'edit', or 'full')
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAccessibleUserGroups(string $minLevel = 'view')
    {
        // Super admins have access to all groups
        if ($this->role === 'admin') {
            return UserGroup::all();
        }

        $levels = ['view' => 1, 'edit' => 2, 'full' => 3];
        $minLevelValue = $levels[$minLevel] ?? 1;

        $permittedGroupIds = $this->adminGroupPermissions()
            ->get()
            ->filter(function ($permission) use ($levels, $minLevelValue) {
                return ($levels[$permission->permission_level] ?? 0) >= $minLevelValue;
            })
            ->pluck('user_group_id');

        return UserGroup::whereIn('id', $permittedGroupIds)->get();
    }

    /**
     * Get all tier assignments for this user (FEL-09).
     */
    public function tierAssignments()
    {
        return $this->hasMany(TierAssignment::class);
    }

    /**
     * Get the current tier assignment for this user (FEL-08).
     */
    public function currentTier()
    {
        return $this->hasOne(TierAssignment::class)->whereNull('valid_until');
    }

    /**
     * Get tier assignment history (FEL-09).
     */
    public function tierHistory()
    {
        return $this->tierAssignments()->orderByDesc('assigned_at');
    }

    /**
     * Get in-person training registrations for this user (FEL-12).
     */
    public function inPersonTrainingRegistrations()
    {
        return $this->hasMany(InPersonTrainingRegistration::class);
    }
}
