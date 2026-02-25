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
            // Add verification attempt tracking fields
            $table->integer('verification_attempts')->default(0)->after('verification_code');
            $table->datetime('verification_locked_until')->nullable()->after('verification_attempts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reward_claims', function (Blueprint $table) {
            $table->dropColumn(['verification_attempts', 'verification_locked_until']);
        });
    }
};