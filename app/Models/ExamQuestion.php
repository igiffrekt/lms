<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ExamQuestion Model
 *
 * Represents a question in the exam question bank.
 * Supports multiple types, difficulty levels, and video content.
 *
 * @property int $id
 * @property int $exam_category_id
 * @property string $title
 * @property string $type
 * @property array|null $options
 * @property array $correct_answer
 * @property int $difficulty
 * @property string|null $video_url
 * @property string|null $explanation_video_url
 * @property string|null $explanation_text
 * @property bool $is_public
 * @property int $points
 * @property int $sort_order
 * @property bool $is_active
 * @property int|null $created_by
 */
class ExamQuestion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'exam_category_id',
        'title',
        'type',
        'options',
        'correct_answer',
        'difficulty',
        'video_url',
        'explanation_video_url',
        'explanation_text',
        'is_public',
        'points',
        'sort_order',
        'is_active',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'options' => 'array',
        'correct_answer' => 'array',
        'is_public' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the category this question belongs to.
     */
    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'exam_category_id');
    }

    /**
     * Get the user who created this question.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the comments for this question.
     */
    public function comments()
    {
        return $this->hasMany(ExamQuestionComment::class, 'exam_question_id');
    }

    /**
     * Scope a query to only include active questions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include public questions.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope a query to filter by difficulty level.
     */
    public function scopeByDifficulty($query, $level)
    {
        return $query->where('difficulty', $level);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('exam_category_id', $categoryId);
    }

    /**
     * Check if question has a video.
     *
     * @return bool
     */
    public function getHasVideoAttribute()
    {
        return !empty($this->video_url);
    }

    /**
     * Check if question has an explanation video.
     *
     * @return bool
     */
    public function getHasExplanationVideoAttribute()
    {
        return !empty($this->explanation_video_url);
    }
}
