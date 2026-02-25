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
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('claimer_id');
            $table->text('claim_message');
            $table->text('evidence_description')->nullable();
            $table->json('evidence_images')->nullable(); // Store multiple image paths
            $table->enum('status', ['pending', 'approved', 'rejected', 'verified', 'completed', 'expired'])
                  ->default('pending');
            
            // Admin approval fields
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Verification fields
            $table->string('verification_code')->nullable()->unique();
            $table->json('qr_code_data')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamp('expires_at')->nullable(); // QR code expiration
            
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('item_id')->references('itemID')->on('items')->onDelete('cascade');
            $table->foreign('claimer_id')->references('userID')->on('users')->onDelete('cascade');
            $table->foreign('approved_by')->references('adminID')->on('admins')->onDelete('set null');
            $table->foreign('verified_by')->references('adminID')->on('admins')->onDelete('set null');
            
            // Indexes for better performance
            $table->index(['status', 'created_at']);
            $table->index(['item_id', 'status']);
            $table->index(['claimer_id', 'status']);
            $table->index('verification_code');
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};