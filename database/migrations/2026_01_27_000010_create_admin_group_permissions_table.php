<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create admin_group_permissions table (FEL-11)
 *
 * This table allows granting specific admin users permissions to manage
 * content for specific user groups only. For example, an admin could be
 * granted "edit" permission for the "Edző" group, allowing them to manage
 * only coach-related content.
 *
 * Permission levels:
 * - view: Can view content for this group
 * - edit: Can view and edit content for this group
 * - full: Full access (view, edit, delete) for this group
 *
 * Note: Super admins (role == 'admin') bypass this system and have full access.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_group_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_group_id')->constrained()->onDelete('cascade');
            $table->enum('permission_level', ['view', 'edit', 'full'])->default('view');
            $table->timestamps();

            // Ensure each user can only have one permission level per group
            $table->unique(['user_id', 'user_group_id']);

            // Index for fast permission lookups
            $table->index(['user_id', 'user_group_id', 'permission_level'], 'admin_perms_lookup_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_group_permissions');
    }
};
