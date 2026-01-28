<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add course-based question source fields to exams table
 *
 * Enables using quiz questions from courses as exam content source.
 * Also adds notification control for participants.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            // Course and quiz source for questions
            $table->unsignedBigInteger('course_id')->nullable()->after('target_tier_id');
            $table->unsignedBigInteger('quiz_id')->nullable()->after('course_id');

            // Notification control
            $table->boolean('notify_participants')->default(true)->after('is_practice_required');

            // Foreign key for course
            $table->foreign('course_id')->references('id')->on('courses')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropColumn(['course_id', 'quiz_id', 'notify_participants']);
        });
    }
};
