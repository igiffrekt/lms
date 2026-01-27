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
        // Training events (FEL-12, FEL-13)
        Schema::create('in_person_trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('location', 200)->nullable();
            $table->datetime('starts_at');
            $table->datetime('ends_at');
            $table->unsignedInteger('max_participants')->nullable();
            $table->unsignedInteger('credit_points')->default(0);
            $table->foreignId('target_user_group_id')->nullable()->constrained('user_groups')->nullOnDelete();
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])->default('scheduled');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Registrations (FEL-12)
        Schema::create('in_person_training_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('in_person_trainings')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['registered', 'attended', 'completed', 'no_show', 'cancelled'])->default('registered');
            $table->datetime('registered_at');
            $table->datetime('completed_at')->nullable(); // FEL-13
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete(); // Admin who marked complete
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['training_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('in_person_training_registrations');
        Schema::dropIfExists('in_person_trainings');
    }
};
