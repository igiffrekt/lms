<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateCourseRequirementsTable
 *
 * Kurzus-követelmények táblája: lehetővé teszi az adminisztrátornak,
 * hogy kurzusokat kötelezővé, opcionálissá vagy ajánlottá tegyen
 * meghatározott felhasználói csoportok számára, időkorlátos periódussal.
 *
 * TAN-05: Kötelező tartalom csoport számára
 * TAN-06: Időkorlátos kötelező periódus
 * TAN-07: Kötelező vs. opcionális megjelölés
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_requirements', function (Blueprint $table) {
            $table->id();

            // Kurzus kapcsolat (melyik kurzusra vonatkozik a követelmény)
            $table->foreignId('course_id')
                ->constrained('courses')
                ->onDelete('cascade');

            // Felhasználói csoport kapcsolat (null = minden csoportra érvényes)
            $table->foreignId('user_group_id')
                ->nullable()
                ->constrained('user_groups')
                ->onDelete('cascade');

            // Követelmény típusa: mandatory (kötelező), optional (opcionális), recommended (ajánlott)
            $table->enum('type', ['mandatory', 'optional', 'recommended'])
                ->default('mandatory');

            // Érvényességi időszak kezdete (null = azonnal érvényes)
            $table->dateTime('starts_at')->nullable();

            // Érvényességi időszak vége (null = nincs lejárat)
            $table->dateTime('ends_at')->nullable();

            // Admin megjegyzések a követelményről
            $table->text('description')->nullable();

            // Ki hozta létre (admin felhasználó)
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->timestamps();

            // Index a gyakori lekérdezésekhez
            $table->index(['course_id', 'user_group_id']);
            $table->index(['starts_at', 'ends_at']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_requirements');
    }
};
