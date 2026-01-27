<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'outcomes',
        'requirements',
        'category_id',
        'user_id',
        'instructor_ids',
        'price',
        'credit_points',
        'min_watch_percentage',
        'target_user_group_id',
        'discount_flag',
        'discounted_price',
        'level',
        'language',
        'thumbnail',
        'preview_video',
        'meta_keywords',
        'meta_description',
        'is_paid',
        'is_top_course',
        'is_free_course',
        'status',
    ];




    public function category() {
        return $this->belongsTo(Category::class)->withDefault();
    }

    public function sections() {
        return $this->hasMany(Section::class);
    }

    public function lessons() {
        return $this->hasMany(Lesson::class);
    }

    public function enrollments() {
        return $this->hasMany(Enrollments::class);
    }

    public function wishlists() {
        $query = $this->hasMany(Wishlist::class);

        if(auth()->user()){
            $query->where('user_id', auth()->user()->id);
        }

        return $query;
    }

    public function creator() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function targetUserGroup()
    {
        return $this->belongsTo(UserGroup::class, 'target_user_group_id')->withDefault();
    }

    public function getCreditPointsDisplayAttribute()
    {
        return $this->credit_points > 0 ? $this->credit_points . ' pont' : '-';
    }

    /**
     * Get minimum watch percentage with human-readable suffix
     */
    public function getMinWatchPercentageDisplayAttribute(): string
    {
        $percentage = $this->min_watch_percentage ?? 80;
        return $percentage . '%';
    }

    /**
     * Get the effective minimum watch percentage (default to 80 if not set)
     */
    public function getEffectiveMinWatchPercentageAttribute(): int
    {
        return $this->min_watch_percentage ?? 80;
    }

    /**
     * Get the requirements for this course.
     */
    public function requirements()
    {
        return $this->hasMany(CourseRequirement::class);
    }

    /**
     * Get active mandatory requirements for a specific user group.
     *
     * @param int|null $userGroupId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getMandatoryForGroup($userGroupId)
    {
        return $this->requirements()
            ->active()
            ->mandatory()
            ->forUserGroup($userGroupId)
            ->get();
    }

    public function instructors($instructors_ids = array()) {
        if(!is_array($instructors_ids)){
            $instructors_ids = $instructors_ids ? json_decode($instructors_ids , true) : [];
        }elseif(is_array($instructors_ids) && count($instructors_ids) == 0){
            $instructors_ids = $this->instructor_ids ? json_decode($this->instructor_ids , true) : [];
        }else{
            $instructors_ids = array();
        }

        return User::whereIn('id', $instructors_ids)->get();
    }

    function total_second(){
        return $this->hasMany(Lesson::class)
        ->select('id')
        ->selectRaw('SUM(TIME_TO_SEC(duration)) as total_time')
        ->groupBy('id')
        ->first()->total_time;
    }

    function total_duration(){
        $total_seconds = $this->hasMany(Lesson::class)
        ->select('id')
        ->selectRaw('SUM(TIME_TO_SEC(duration)) as total_time')
        ->groupBy('id')
        ->first()->total_time;


        $hours = floor($total_seconds / 3600); // Calculate the number of hours
        $minutes = floor(($total_seconds / 60) % 60); // Calculate the number of minutes
        $total_seconds = $total_seconds % 60; // Calculate the remaining seconds

        $duration = sprintf("%02d:%02d:%02d", $hours, $minutes, $total_seconds);
        return $duration;
    }




}
