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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->comment('User have single profile information');
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('profile_id', 150)->unique();
            $table->text('profile_biography')->nullable();
            $table->string('alternate_email', 60)->unique()->nullable();
            $table->string('alternate_phone_number', 20)->unique()->nullable();
            $table->string('whatsapp_number', 20)->unique()->nullable();
            $table->timestamp('alternate_email_verified_at')->nullable();
            $table->timestamp('alternate_phone_number_verified_at')->nullable();
            $table->timestamp('whatsapp_number_verified_at')->nullable();
            $table->string('profile_image', 150)->nullable();
            $table->string('cover_image', 150)->nullable();
            $table->enum('sex', ['male', 'female', 'others'])->index()->nullable();
            $table->date('dob')->nullable();
            $table->text('address')->nullable();
            $table->string('landmark', 150)->nullable();
            $table->string('house_name_no', 150)->nullable()->comment('House, Flat name or number');
            $table->string('street_name', 150)->nullable();
            $table->string('city', 150)->index()->nullable();
            $table->string('state', 150)->index()->nullable();
            $table->string('pincode', 15)->index()->nullable();
            $table->string('country_code', 15)->nullable();
            $table->text('full_address')->nullable();
            $table->text('geo_address')->nullable();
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
        Schema::dropIfExists('user_profiles');
    }
};
