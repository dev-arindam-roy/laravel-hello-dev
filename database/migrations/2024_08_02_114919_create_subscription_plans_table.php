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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->comment('Subscription plan information');
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('hash_id', 150)->unique();
            $table->string('plan_number', 150)->unique();
            $table->string('plan_name', 150)->unique();
            $table->string('plan_description')->nullable();
            $table->text('plan_details')->nullable();
            $table->enum('plan_category', ['trial', 'one-time', 'recurring'])->index();
            $table->enum('category_type', ['days', 'monthly', 'yearly'])->index();
            $table->integer('duration');
            $table->decimal('amount', 8, 2);
            $table->tinyInteger('status')->index()->default(0)->comment('0=Inactive, 1=Active');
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
        Schema::dropIfExists('subscription_plans');
    }
};
