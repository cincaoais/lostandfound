<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LiveChatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Insert default escalation triggers
        DB::table('escalation_triggers')->insert([
            [
                'trigger_type' => 'keyword',
                'trigger_value' => 'talk to human',
                'priority' => 'high',
                'is_active' => true,
                'description' => 'User explicitly requests human assistance',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trigger_type' => 'keyword',
                'trigger_value' => 'speak to agent',
                'priority' => 'high',
                'is_active' => true,
                'description' => 'User wants to speak to an agent',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trigger_type' => 'keyword',
                'trigger_value' => 'frustrated',
                'priority' => 'medium',
                'is_active' => true,
                'description' => 'User expressing frustration',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trigger_type' => 'keyword',
                'trigger_value' => 'not helpful',
                'priority' => 'medium',
                'is_active' => true,
                'description' => 'User indicates AI is not helpful',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trigger_type' => 'keyword',
                'trigger_value' => 'useless',
                'priority' => 'high',
                'is_active' => true,
                'description' => 'Strong negative feedback',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trigger_type' => 'sentiment',
                'trigger_value' => 'negative',
                'priority' => 'medium',
                'is_active' => true,
                'description' => 'Negative sentiment detected',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trigger_type' => 'intent',
                'trigger_value' => 'complex_issue',
                'priority' => 'high',
                'is_active' => true,
                'description' => 'Complex technical issue detected',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // 2. Insert default live chat settings
        DB::table('live_chat_settings')->insert([
            [
                'key' => 'max_queue_wait_time',
                'value' => '1800', // 30 minutes in seconds
                'type' => 'integer',
                'description' => 'Maximum time a user should wait in queue before being notified',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'auto_escalation_threshold',
                'value' => '10',
                'type' => 'integer',
                'description' => 'Number of messages before suggesting escalation',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'agent_response_timeout',
                'value' => '300', // 5 minutes
                'type' => 'integer',
                'description' => 'Time in seconds before warning agent of inactive chat',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'business_hours',
                'value' => '{"monday":{"start":"09:00","end":"17:00"},"tuesday":{"start":"09:00","end":"17:00"},"wednesday":{"start":"09:00","end":"17:00"},"thursday":{"start":"09:00","end":"17:00"},"friday":{"start":"09:00","end":"17:00"},"saturday":{"start":"10:00","end":"15:00"},"sunday":{"start":"closed","end":"closed"}}',
                'type' => 'json',
                'description' => 'Business hours for live chat availability',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'welcome_message',
                'value' => 'Hello! You have been connected to our live chat system. An agent will be with you shortly.',
                'type' => 'string',
                'description' => 'Default welcome message for live chat',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'queue_position_updates',
                'value' => 'true',
                'type' => 'boolean',
                'description' => 'Send queue position updates to waiting users',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // 3. Set up agent availability for existing admins
        $existingAdmins = DB::table('admins')->get();
        
        foreach ($existingAdmins as $admin) {
            DB::table('agent_availability')->insert([
                'adminID' => $admin->adminID,
                'status' => 'offline',
                'current_chats' => 0,
                'max_concurrent_chats' => 3,
                'last_activity' => now(),
                'skills' => json_encode(['lost_and_found', 'general_support']),
                'auto_assign' => true,
                'status_message' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}