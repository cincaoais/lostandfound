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
        Schema::table('reward_claims', function (Blueprint $table) {
            // Add verification fields
            $table->string('verification_code', 6)->nullable()->after('status');
            $table->datetime('verification_expires_at')->nullable()->after('verification_code');
            $table->datetime('verified_at')->nullable()->after('verification_expires_at');
            
            // Update status enum to include new statuses
            $table->dropColumn('status');
        });
        
        // Add the status column back with updated enum values
        Schema::table('reward_claims', function (Blueprint $table) {
            $table->enum('status', ['pending_verification', 'approved', 'rejected', 'expired', 'pending'])
                  ->default('pending_verification')
                  ->after('claimDate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reward_claims', function (Blueprint $table) {
            // Remove verification fields
            $table->dropColumn(['verification_code', 'verification_expires_at', 'verified_at']);
            
            // Revert status enum to original values
            $table->dropColumn('status');
        });
        
        Schema::table('reward_claims', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('claimDate');
        });
    }
};