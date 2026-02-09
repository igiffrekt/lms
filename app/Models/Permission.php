<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';

    protected $fillable = [
        'admin_id',
        'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    public $timestamps = true;

    /**
     * Get the admin user associated with this permission
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
