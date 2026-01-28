<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ExamQuestionComment Model
 *
 * Represents user feedback on exam questions.
 * Allows users to flag or comment on questions during/after exams.
 *
 * @property int $id
 * @property int $exam_question_id
 * @property int $user_id
 * @property int|null $exam_attempt_id
 * @property string $comment
 * @property string|null $admin_response
 * @property string $status
 */
class ExamQuestionComment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'exam_question_id',
        'user_id',
        'exam_attempt_id',
        'comment',
        'admin_response',
        'status',
    ];

    /**
     * Get the question this comment belongs to.
     */
    public function question()
    {
        return $this->belongsTo(ExamQuestion::class, 'exam_question_id');
    }

    /**
     * Get the user who made this comment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attempt during which this comment was made.
     */
    public function attempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    /**
     * Scope a query to only include pending comments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
