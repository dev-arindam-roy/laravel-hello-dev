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
        Schema::create('users', function (Blueprint $table) {
            $table->comment('Master Users');
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('hash_id', 150)->unique();
            $table->string('salutation', 20)->nullable();
            $table->string('first_name', 60);
            $table->string('last_name', 30);
            $table->string('email', 60)->unique();
            $table->string('username', 60)->unique()->nullable();
            $table->string('phone_number', 20)->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_number_verified_at')->nullable();
            $table->string('password', 60)->index()->nullable();
            $table->tinyInteger('status')->index()->default(0)->comment('0=Inactive, 1=Active');
            $table->rememberToken();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
