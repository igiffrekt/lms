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
}
