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
        Schema::create('user_additional_informations', function (Blueprint $table) {
            $table->comment('User have single additional information');
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('facebook_profile_url')->nullable();
            $table->string('instagram_profile_url')->nullable();
            $table->string('linkedin_profile_url')->nullable();
            $table->string('github_profile_url')->nullable();
            $table->string('twitter_profile_url')->nullable();
            $table->string('skype_id', 150)->nullable();
            $table->string('telegram_id', 150)->nullable();
            $table->string('slack_id', 150)->nullable();
            $table->string('discord_id', 150)->nullable();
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
        Schema::dropIfExists('user_additional_informations');
    }
};
