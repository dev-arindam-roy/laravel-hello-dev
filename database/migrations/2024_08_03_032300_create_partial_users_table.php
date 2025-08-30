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
        Schema::create('partial_users', function (Blueprint $table) {
            $table->comment('Partial users - incomplete signup');
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('first_name', 60);
            $table->string('last_name', 30);
            $table->string('email', 60)->unique()->nullable();
            $table->string('username', 60)->nullable();
            $table->string('phone_number', 15)->index()->nullable();
            $table->boolean('is_completed_signup')->index()->nullable()->comment('1=Completed');
            $table->enum('signup_step_completed', ['initial', 'primary', 'verified'])->index()->nullable();
            $table->tinyInteger('status')->index()->default(1)->comment('0=Inactive, 1=Active');
            $table->ipAddress('ip_address')->nullable();
            $table->string('device')->nullable();
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partial_users');
    }
};
