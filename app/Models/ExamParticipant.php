<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ExamParticipant Model
 *
 * Represents the participation record linking users to exams.
 * Tracks invitation status and notification timestamps.
 *
 * @property int $id
 * @property int $exam_id
 * @property int $user_id
 * @property string $status
 * @property \Carbon\Carbon|null $notified_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class ExamParticipant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'exam_id',
        'user_id',
        'status',
        'notified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'notified_at' => 'datetime',
    ];

    /**
     * Get the exam this participation belongs to.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Get the user who is participating.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get invited participants.
     */
    public function scopeInvited($query)
    {
        return $query->where('status', 'invited');
    }

    /**
     * Scope to get confirmed participants.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope to get participants who haven't been notified yet.
     */
    public function scopeNotNotified($query)
    {
        return $query->whereNull('notified_at');
    }

    /**
     * Mark this participant as notified.
     */
    public function markAsNotified()
    {
        $this->update(['notified_at' => now()]);
    }
}
