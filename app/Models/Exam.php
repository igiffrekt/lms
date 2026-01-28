<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Exam Model
 *
 * Represents a standalone exam with scheduling and configuration.
 * Separate from lesson-based quizzes.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string $type
 * @property string $status
 * @property \Carbon\Carbon|null $starts_at
 * @property \Carbon\Carbon|null $ends_at
 * @property int $duration_minutes
 * @property int $num_questions
 * @property int $pass_percentage
 * @property int|null $pass_percentage_beginner
 * @property int $total_points
 * @property string $show_solutions
 * @property bool $randomize_questions
 * @property bool $randomize_answers
 * @property int $max_attempts
 * @property int|null $target_user_group_id
 * @property int|null $target_tier_id
 * @property int $credit_points
 * @property bool $is_practice_required
 * @property string|null $question_criteria
 * @property int|null $created_by
 */
class Exam extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'type',
        'status',
        'starts_at',
        'ends_at',
        'duration_minutes',
        'num_questions',
        'pass_percentage',
        'pass_percentage_beginner',
        'total_points',
        'show_solutions',
        'randomize_questions',
        'randomize_answers',
        'max_attempts',
        'target_user_group_id',
        'target_tier_id',
        'course_id',
        'quiz_id',
        'credit_points',
        'is_practice_required',
        'notify_participants',
        'question_criteria',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'randomize_questions' => 'boolean',
        'randomize_answers' => 'boolean',
        'is_practice_required' => 'boolean',
        'notify_participants' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug from title if not provided
        static::creating(function ($exam) {
            if (empty($exam->slug)) {
                $exam->slug = Str::slug($exam->title);
            }
        });
    }

    /**
     * Get the attempts for this exam.
     */
    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    /**
     * Get the target user group.
     */
    public function targetUserGroup()
    {
        return $this->belongsTo(UserGroup::class, 'target_user_group_id');
    }

    /**
     * Get the target tier.
     */
    public function targetTier()
    {
        return $this->belongsTo(Tier::class, 'target_tier_id');
    }

    /**
     * Get the user who created this exam.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the course associated with this exam.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the quiz used as question source.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get the participants invited to this exam.
     */
    public function participants()
    {
        return $this->belongsToMany(User::class, 'exam_participants')
            ->withPivot(['status', 'notified_at'])
            ->withTimestamps();
    }

    /**
     * Get the exam participant records.
     */
    public function examParticipants()
    {
        return $this->hasMany(ExamParticipant::class);
    }

    /**
     * Scope a query to only include open exams.
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /**
     * Scope a query to exams that are scheduled for now.
     */
    public function scopeScheduledNow($query)
    {
        $now = now();
        return $query->where('starts_at', '<=', $now)
                     ->where(function ($q) use ($now) {
                         $q->whereNull('ends_at')
                           ->orWhere('ends_at', '>=', $now);
                     });
    }

    /**
     * Scope a query to only include practice exams.
     */
    public function scopePractice($query)
    {
        return $query->where('type', 'practice');
    }

    /**
     * Scope a query to only include regular and retake exams.
     */
    public function scopeRegular($query)
    {
        return $query->whereIn('type', ['regular', 'retake']);
    }

    /**
     * Check if exam is currently active (open and within schedule).
     *
     * @return bool
     */
    public function getIsActiveAttribute()
    {
        if ($this->status !== 'open') {
            return false;
        }

        $now = now();

        if ($this->starts_at && $this->starts_at > $now) {
            return false;
        }

        if ($this->ends_at && $this->ends_at < $now) {
            return false;
        }

        return true;
    }

    /**
     * Get time remaining until exam closes.
     *
     * @return string|null
     */
    public function getTimeRemainingAttribute()
    {
        if (!$this->ends_at) {
            return null;
        }

        return $this->ends_at->diffForHumans();
    }
}
