<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'section_id',
        'duration',
        'total_mark',
        'pass_mark',
        'drip_rule',
        'summary',
        'attempts',
        'sort',
    ];

    /**
     * Get the section that owns the quiz.
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the course through the section.
     */
    public function course()
    {
        return $this->hasOneThrough(Course::class, Section::class, 'id', 'id', 'section_id', 'course_id');
    }

    /**
     * Get the user (creator) of the quiz.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the questions for the quiz.
     */
    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('sort');
    }
}
