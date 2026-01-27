<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WatchDuration extends Model
{
    use HasFactory;

    protected $fillable = [
        'watched_student_id',
        'watched_course_id',
        'watched_lesson_id',
        'current_duration',
        'watched_counter',
        // Video verification tracking columns (TAN-04)
        'max_continuous_percentage',
        'last_continuous_start',
        'current_continuous_seconds',
        'interruption_count',
        'verified_completion',
        'verified_at',
        'last_position',
        'last_update_at',
    ];

    protected $casts = [
        'verified_completion' => 'boolean',
        'verified_at' => 'datetime',
        'last_update_at' => 'datetime',
        'max_continuous_percentage' => 'integer',
        'last_continuous_start' => 'integer',
        'current_continuous_seconds' => 'integer',
        'interruption_count' => 'integer',
        'last_position' => 'integer',
    ];

    /**
     * Check if this lesson watch has been verified
     */
    public function getIsVerifiedAttribute(): bool
    {
        return (bool) $this->verified_completion;
    }

    /**
     * Calculate current continuous percentage based on lesson duration
     *
     * @param int $lessonDurationSeconds Total lesson duration in seconds
     * @return int Current continuous percentage (0-100)
     */
    public function calculateContinuousPercentage(int $lessonDurationSeconds): int
    {
        if ($lessonDurationSeconds <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->current_continuous_seconds / $lessonDurationSeconds) * 100));
    }

    /**
     * Get the course this watch duration belongs to
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'watched_course_id');
    }

    /**
     * Get the lesson this watch duration belongs to
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'watched_lesson_id');
    }

    /**
     * Get the student (user) this watch duration belongs to
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'watched_student_id');
    }
}
