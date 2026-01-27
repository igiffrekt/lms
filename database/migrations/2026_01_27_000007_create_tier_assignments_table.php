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
        // First, create tiers reference table (FEL-08)
        Schema::create('tiers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50); // NB I, NB II, NB I/B, etc.
            $table->string('slug', 50)->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Then, tier assignments with history (FEL-09)
        Schema::create('tier_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('tier_id')->constrained()->onDelete('cascade');
            $table->date('assigned_at');
            $table->date('valid_until')->nullable(); // null = current assignment
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Index for quick lookup of current tier
            $table->index(['user_id', 'valid_until']);
        });

        // Tier-content relationship (FEL-10)
        Schema::create('tier_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tier_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->boolean('is_required')->default(false); // kötelező tananyag
            $table->timestamps();

            $table->unique(['tier_id', 'course_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tier_courses');
        Schema::dropIfExists('tier_assignments');
        Schema::dropIfExists('tiers');
    }
};
