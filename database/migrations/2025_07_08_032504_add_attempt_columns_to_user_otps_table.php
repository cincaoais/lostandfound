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
        Schema::table('user_otps', function (Blueprint $table) {
            $table->integer('attempt_count')->default(0)->after('is_used');
            $table->timestamp('locked_until')->nullable()->after('attempt_count');
            
            // Add indexes for performance
            $table->index(['user_id', 'purpose', 'locked_until']);
            $table->index(['locked_until']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_otps', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'purpose', 'locked_until']);
            $table->dropIndex(['locked_until']);
            $table->dropColumn(['attempt_count', 'locked_until']);
        });
    }
};