<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create exam_questions table
 *
 * Question bank for the standalone exam system.
 * Supports multiple question types, difficulty levels, and video content.
 *
 * VIZ-04: Video questions
 * VIZ-06: Difficulty scale (1-5)
 * VIZ-08: Public/private marking
 * VIZ-15: Explanation videos
 * VIZ-20: Points per question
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
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_category_id')->constrained('exam_categories')->onDelete('cascade');
            $table->text('title');
            $table->enum('type', ['mcq', 'true_false', 'fill_blanks'])->default('mcq');
            $table->json('options')->nullable();
            $table->json('correct_answer');
            $table->tinyInteger('difficulty')->default(1); // VIZ-06: 1-5 scale
            $table->string('video_url', 500)->nullable(); // VIZ-04: Video question URL
            $table->string('explanation_video_url', 500)->nullable(); // VIZ-15: Explanatory video
            $table->text('explanation_text')->nullable();
            $table->boolean('is_public')->default(false); // VIZ-08: Public/private
            $table->integer('points')->default(1); // VIZ-20: Points per question
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Indexes for filtering
            $table->index('exam_category_id');
            $table->index('difficulty');
            $table->index('is_public');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exam_questions');
    }
};
