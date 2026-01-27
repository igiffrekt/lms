<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('license_type_id')->constrained()->onDelete('cascade');
            $table->date('valid_from');
            $table->date('valid_until');
            $table->integer('earned_credit_points')->default(0);
            $table->enum('status', ['active', 'expired', 'suspended'])->default('active');
            $table->timestamp('renewed_at')->nullable();
            $table->timestamps();

            // Prevent duplicate licenses for same user and license type
            $table->unique(['user_id', 'license_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_licenses');
    }
};
