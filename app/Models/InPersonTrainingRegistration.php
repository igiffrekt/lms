<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * InPersonTrainingRegistration Model
 *
 * Tracks user registrations for in-person training events (FEL-12, FEL-13).
 *
 * @property int $id
 * @property int $training_id
 * @property int $user_id
 * @property string $status
 * @property \Carbon\Carbon $registered_at
 * @property \Carbon\Carbon|null $completed_at
 * @property int|null $completed_by
 * @property string|null $notes
 */
class InPersonTrainingRegistration extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'training_id',
        'user_id',
        'status',
        'registered_at',
        'completed_at',
        'completed_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'registered_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the training this registration is for.
     */
    public function training()
    {
        return $this->belongsTo(InPersonTraining::class, 'training_id');
    }

    /**
     * Get the user who registered.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who marked completion.
     */
    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
