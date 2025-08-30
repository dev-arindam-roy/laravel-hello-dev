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
        Schema::create('user_account_business', function (Blueprint $table) {
            $table->comment('User have multiple businesses but 1 account with 1 business');
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('user_account_id');
            $table->foreign('user_account_id')->references('id')->on('user_accounts')->onDelete('cascade');
            $table->uuid('uuid')->unique();
            $table->string('hash_id', 150)->unique();
            $table->string('name', 150)->index()->nullable();
            $table->string('logo', 150)->nullable();
            $table->string('email', 60)->index()->nullable();
            $table->string('phone_number1', 20)->index()->nullable();
            $table->string('phone_number2', 20)->index()->nullable();
            $table->string('whatsapp_number', 20)->index()->nullable();
            $table->text('address')->nullable();
            $table->string('landmark', 150)->nullable();
            $table->string('building_name_no', 150)->nullable()->comment('House, Flat name or number');
            $table->string('street_name', 150)->nullable();
            $table->string('city', 150)->index()->nullable();
            $table->string('state', 150)->index()->nullable();
            $table->string('pincode', 15)->index()->nullable();
            $table->string('country_code', 15)->nullable();
            $table->text('full_address')->nullable();
            $table->text('geo_address')->nullable();
            $table->tinyInteger('status')->index()->default(0)->comment('0=Inactive, 1=Active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['user_id', 'user_account_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_account_business');
    }
};
