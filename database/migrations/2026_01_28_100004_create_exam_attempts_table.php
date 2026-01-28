<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create exam_attempts table
 *
 * Tracks user exam submissions, answers, and scores.
 * Supports multiple attempts per user when allowed by exam configuration.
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
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('started_at'); // When user started
            $table->dateTime('completed_at')->nullable(); // When user finished
            $table->integer('time_spent_seconds')->nullable(); // Actual time used
            $table->json('questions'); // Array of question IDs in order shown
            $table->json('answers')->nullable(); // User's answers keyed by question ID
            $table->integer('correct_count')->default(0);
            $table->integer('wrong_count')->default(0);
            $table->decimal('score_percentage', 5, 2)->nullable(); // Final score
            $table->boolean('passed')->nullable(); // Did user pass
            $table->enum('status', ['in_progress', 'completed', 'abandoned', 'timed_out'])->default('in_progress');
            $table->timestamps();

            // Unique constraint: allow multiple attempts with different start times
            $table->unique(['exam_id', 'user_id', 'started_at']);

            // Indexes
            $table->index(['exam_id', 'user_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exam_attempts');
    }
};
