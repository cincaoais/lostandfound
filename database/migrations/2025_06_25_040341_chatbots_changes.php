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
        Schema::table('chatbots', function (Blueprint $table) {
            // Add new columns if they don't exist
            if (!Schema::hasColumn('chatbots', 'is_user_message')) {
                $table->boolean('is_user_message')->default(true)->after('message');
            }
            if (!Schema::hasColumn('chatbots', 'ai_response')) {
                $table->text('ai_response')->nullable()->after('is_user_message');
            }
            if (!Schema::hasColumn('chatbots', 'context_data')) {
                $table->json('context_data')->nullable()->after('ai_response');
            }
            
            // Modify existing columns if needed
            $table->text('message')->change(); // Change from varchar(100) to text
            
            $table->datetime('timestamp')->change(); // Change from date to datetime
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chatbots', function (Blueprint $table) {
            $table->dropColumn(['is_user_message', 'ai_response', 'context_data']);
            $table->string('message', 100)->change();
        });
    }
};