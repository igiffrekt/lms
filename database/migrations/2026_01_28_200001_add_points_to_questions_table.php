<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add points column to questions table for per-question scoring
     */
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->integer('points')->default(1)->after('sort');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('points');
        });
    }
};
