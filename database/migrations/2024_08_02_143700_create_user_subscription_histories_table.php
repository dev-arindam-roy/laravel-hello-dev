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
        Schema::create('user_subscription_histories', function (Blueprint $table) {
            $table->comment('User have multiple subscription plan logs');
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('subscription_plan_id');
            $table->foreign('subscription_plan_id')->references('id')->on('subscription_plans')->onDelete('cascade');
            $table->uuid('uuid')->unique();
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->enum('plan_category', ['trial', 'one-time', 'recurring'])->index();
            $table->enum('category_type', ['days', 'monthly', 'yearly'])->index();
            $table->integer('duration');
            $table->decimal('amount', 8, 2);
            $table->boolean('is_expired')->index()->nullable()->comment('1=Expired');
            $table->tinyInteger('status')->index()->default(1)->comment('0=Inactive, 1=Active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_subscription_histories');
    }
};
