<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds video verification tracking columns for continuous watch monitoring (TAN-04)
     */
    public function up(): void
    {
        // Add verification columns to watch_durations table
        Schema::table('watch_durations', function (Blueprint $table) {
            // Highest percentage watched without interruption (0-100)
            $table->unsignedTinyInteger('max_continuous_percentage')->default(0)->after('watched_counter');

            // Timestamp in video seconds where current continuous segment started
            $table->unsignedInteger('last_continuous_start')->nullable()->after('max_continuous_percentage');

            // Length of current continuous segment in seconds
            $table->unsignedInteger('current_continuous_seconds')->default(0)->after('last_continuous_start');

            // Number of times user paused/seeked/left
            $table->unsignedInteger('interruption_count')->default(0)->after('current_continuous_seconds');

            // True when 80%+ continuous watch achieved
            $table->boolean('verified_completion')->default(false)->after('interruption_count');

            // When verification was achieved
            $table->timestamp('verified_at')->nullable()->after('verified_completion');

            // Last recorded position for gap detection
            $table->unsignedInteger('last_position')->nullable()->after('verified_at');

            // Timestamp of last progress update for pause detection
            $table->timestamp('last_update_at')->nullable()->after('last_position');
        });

        // Add min_watch_percentage to courses table for per-course threshold
        Schema::table('courses', function (Blueprint $table) {
            // Configurable threshold per course (default 80%, range 50-100)
            $table->unsignedTinyInteger('min_watch_percentage')->default(80)->after('credit_points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('watch_durations', function (Blueprint $table) {
            $table->dropColumn([
                'max_continuous_percentage',
                'last_continuous_start',
                'current_continuous_seconds',
                'interruption_count',
                'verified_completion',
                'verified_at',
                'last_position',
                'last_update_at',
            ]);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('min_watch_percentage');
        });
    }
};
