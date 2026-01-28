<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create exam_question_comments table
 *
 * User feedback system for exam questions.
 * Allows users to flag or comment on questions during exams.
 *
 * VIZ-16: User comments about questions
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
        Schema::create('exam_question_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_question_id')->constrained('exam_questions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('exam_attempt_id')->nullable()->constrained('exam_attempts')->onDelete('set null');
            $table->text('comment'); // VIZ-16: User's comment about question
            $table->text('admin_response')->nullable(); // Admin reply
            $table->enum('status', ['pending', 'reviewed', 'resolved'])->default('pending');
            $table->timestamps();

            // Indexes
            $table->index('exam_question_id');
            $table->index('user_id');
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
        Schema::dropIfExists('exam_question_comments');
    }
};
