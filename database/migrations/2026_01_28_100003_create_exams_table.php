<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create exams table
 *
 * Standalone exam configuration and scheduling.
 * Separate from lesson-based quizzes.
 *
 * VIZ-01: Scheduled exams with start/end times
 * VIZ-02: Exam types (regular, retake, practice)
 * VIZ-03: Exam status states
 * VIZ-09/10: Randomization options
 * VIZ-11: Duration limit
 * VIZ-14: Solution display timing
 * VIZ-19: Pass percentage criteria
 * VIZ-22: Practice exam requirement
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['regular', 'retake', 'practice'])->default('regular'); // VIZ-02
            $table->enum('status', ['inactive', 'open', 'closed', 'deleted'])->default('inactive'); // VIZ-03
            $table->dateTime('starts_at')->nullable(); // VIZ-01: Scheduled start
            $table->dateTime('ends_at')->nullable(); // VIZ-01: Scheduled end
            $table->integer('duration_minutes'); // VIZ-11: Time limit
            $table->integer('num_questions'); // How many questions to pull
            $table->integer('pass_percentage'); // VIZ-19: Pass threshold (0-100)
            $table->integer('pass_percentage_beginner')->nullable(); // VIZ-19: Beginner threshold
            $table->integer('total_points')->default(0); // Calculated total points
            $table->enum('show_solutions', ['immediately', 'after_close', 'never'])->default('after_close'); // VIZ-14
            $table->boolean('randomize_questions')->default(true); // VIZ-09
            $table->boolean('randomize_answers')->default(true); // VIZ-10
            $table->integer('max_attempts')->default(1); // How many tries allowed
            $table->foreignId('target_user_group_id')->nullable()->constrained('user_groups')->onDelete('set null');
            $table->foreignId('target_tier_id')->nullable()->constrained('tiers')->onDelete('set null'); // FEL-10
            $table->integer('credit_points')->default(0); // Points awarded on pass
            $table->boolean('is_practice_required')->default(false); // VIZ-22: Monthly practice
            $table->text('question_criteria')->nullable(); // JSON: category_ids, difficulty filters
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('type');
            $table->index(['starts_at', 'ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exams');
    }
};
