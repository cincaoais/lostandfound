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
        Schema::create('reward_claims', function (Blueprint $table) {
            $table->id('claimId');
            $table->unsignedBigInteger('userID')->nullable();
            $table->unsignedBigInteger('rewardItemID')->nullable();
            $table->datetime('claimDate')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable(); // Admin who approved/rejected
            $table->datetime('processed_at')->nullable(); // When admin processed the claim
            $table->timestamps();

            // Foreign key references
            $table->foreign('userID')->references('userID')->on('users')->onDelete('set null');
            $table->foreign('rewardItemID')->references('rewarditemID')->on('reward_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reward_claims');
    }
};