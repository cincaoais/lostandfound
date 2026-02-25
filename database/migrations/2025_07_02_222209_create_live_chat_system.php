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
        // 1. Create live chat sessions table
        Schema::create('live_chat_sessions', function (Blueprint $table) {
            $table->id('sessionID');
            $table->unsignedBigInteger('userID');
            $table->unsignedBigInteger('adminID')->nullable(); // Assigned agent
            $table->string('chatbot_session_id')->nullable(); // Link to original chatbot session
            $table->enum('status', ['waiting', 'active', 'resolved', 'abandoned'])->default('waiting');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->text('escalation_reason')->nullable();
            $table->json('chatbot_context')->nullable(); // Store chatbot conversation context
            $table->timestamp('escalated_at')->nullable();
            $table->timestamp('agent_joined_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->integer('waiting_time_seconds')->default(0);
            $table->integer('chat_duration_seconds')->nullable();
            $table->decimal('satisfaction_rating', 2, 1)->nullable(); // 1.0 to 5.0
            $table->text('user_feedback')->nullable();
            $table->timestamps();

            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');
            $table->foreign('adminID')->references('adminID')->on('admins')->onDelete('set null');
            $table->index(['status', 'priority']);
            $table->index(['userID', 'status']);
            $table->index(['adminID', 'status']);
            $table->index('escalated_at');
        });

        // 2. Create live chat messages table
        Schema::create('live_chat_messages', function (Blueprint $table) {
            $table->id('messageID');
            $table->unsignedBigInteger('sessionID');
            $table->enum('sender_type', ['user', 'admin', 'system']); // system for auto messages
            $table->unsignedBigInteger('sender_id')->nullable(); // userID or adminID
            $table->text('message');
            $table->json('metadata')->nullable(); // file attachments, etc.
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->foreign('sessionID')->references('sessionID')->on('live_chat_sessions')->onDelete('cascade');
            $table->index(['sessionID', 'created_at']);
            $table->index(['sender_type', 'is_read']);
        });

        // 3. Create escalation triggers table
        Schema::create('escalation_triggers', function (Blueprint $table) {
            $table->id();
            $table->string('trigger_type'); // 'keyword', 'intent', 'sentiment', 'manual'
            $table->string('trigger_value'); // keyword, intent name, etc.
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->integer('trigger_count')->default(0); // How many times this trigger was activated
            $table->timestamps();

            $table->index(['trigger_type', 'is_active']);
        });

        // 4. Create agent availability table
        Schema::create('agent_availability', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('adminID');
            $table->enum('status', ['online', 'away', 'busy', 'offline'])->default('offline');
            $table->integer('current_chats')->default(0);
            $table->integer('max_concurrent_chats')->default(3);
            $table->timestamp('last_activity')->nullable();
            $table->json('skills')->nullable(); // Categories they can help with
            $table->boolean('auto_assign')->default(true); // Auto-assign new chats
            $table->text('status_message')->nullable(); // Custom status message
            $table->timestamps();

            $table->foreign('adminID')->references('adminID')->on('admins')->onDelete('cascade');
            $table->unique('adminID');
            $table->index(['status', 'auto_assign']);
        });

        // 5. Add escalation tracking to existing chatbots table
        if (Schema::hasTable('chatbots')) {
            Schema::table('chatbots', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbots', 'escalation_suggested')) {
                    $table->boolean('escalation_suggested')->default(false)->after('context_data');
                }
                if (!Schema::hasColumn('chatbots', 'escalation_reason')) {
                    $table->text('escalation_reason')->nullable()->after('escalation_suggested');
                }
                if (!Schema::hasColumn('chatbots', 'escalated_to_live_chat')) {
                    $table->boolean('escalated_to_live_chat')->default(false)->after('escalation_reason');
                }
            });
        }

        // 6. Create chat session tags table (optional - for categorization)
        Schema::create('live_chat_session_tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sessionID');
            $table->string('tag'); // 'technical', 'billing', 'lost_item', etc.
            $table->timestamps();

            $table->foreign('sessionID')->references('sessionID')->on('live_chat_sessions')->onDelete('cascade');
            $table->index(['sessionID', 'tag']);
        });

        // 7. Create live chat settings table
        Schema::create('live_chat_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->string('type')->default('string'); // string, integer, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop in reverse order to handle foreign key constraints
        Schema::dropIfExists('live_chat_settings');
        Schema::dropIfExists('live_chat_session_tags');
        
        // Remove columns from chatbots table
        if (Schema::hasTable('chatbots')) {
            Schema::table('chatbots', function (Blueprint $table) {
                $table->dropColumn(['escalation_suggested', 'escalation_reason', 'escalated_to_live_chat']);
            });
        }
        
        Schema::dropIfExists('agent_availability');
        Schema::dropIfExists('escalation_triggers');
        Schema::dropIfExists('live_chat_messages');
        Schema::dropIfExists('live_chat_sessions');
    }
};