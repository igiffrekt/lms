<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedInteger('credit_points')->default(0)->after('price');
            // Also add target_user_group_id for content targeting (prep for Phase 2)
            $table->foreignId('target_user_group_id')
                ->nullable()
                ->after('credit_points')
                ->constrained('user_groups')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['target_user_group_id']);
            $table->dropColumn(['credit_points', 'target_user_group_id']);
        });
    }
};
