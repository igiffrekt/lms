<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ExamAttempt Model
 *
 * Represents a user's attempt at an exam.
 * Tracks questions shown, answers given, and final score.
 *
 * @property int $id
 * @property int $exam_id
 * @property int $user_id
 * @property \Carbon\Carbon $started_at
 * @property \Carbon\Carbon|null $completed_at
 * @property int|null $time_spent_seconds
 * @property array $questions
 * @property array|null $answers
 * @property int $correct_count
 * @property int $wrong_count
 * @property float|null $score_percentage
 * @property bool|null $passed
 * @property string $status
 */
class ExamAttempt extends Model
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
        'started_at',
        'completed_at',
        'time_spent_seconds',
        'questions',
        'answers',
        'correct_count',
        'wrong_count',
        'score_percentage',
        'passed',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'questions' => 'array',
        'answers' => 'array',
        'passed' => 'boolean',
        'score_percentage' => 'decimal:2',
    ];

    /**
     * Get the exam this attempt belongs to.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Get the user who made this attempt.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the comments made during this attempt.
     */
    public function comments()
    {
        return $this->hasMany(ExamQuestionComment::class, 'exam_attempt_id');
    }

    /**
     * Check if attempt is completed.
     *
     * @return bool
     */
    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if attempt is in progress.
     *
     * @return bool
     */
    public function getIsInProgressAttribute()
    {
        return $this->status === 'in_progress';
    }

    /**
     * Get formatted duration string.
     *
     * @return string
     */
    public function getDurationFormattedAttribute()
    {
        if (!$this->time_spent_seconds) {
            return '00:00:00';
        }

        $hours = floor($this->time_spent_seconds / 3600);
        $minutes = floor(($this->time_spent_seconds % 3600) / 60);
        $seconds = $this->time_spent_seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    /**
     * Get progress percentage (answered / total questions).
     *
     * @return float
     */
    public function getProgressPercentageAttribute()
    {
        if (empty($this->questions)) {
            return 0;
        }

        $totalQuestions = count($this->questions);
        $answeredQuestions = $this->answers ? count($this->answers) : 0;

        if ($totalQuestions === 0) {
            return 0;
        }

        return round(($answeredQuestions / $totalQuestions) * 100, 2);
    }
}
