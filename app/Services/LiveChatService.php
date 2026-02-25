<?php

namespace App\Services;

use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Models\EscalationTrigger;
use App\Models\AgentAvailability;
use App\Models\Chatbot;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Event;

class LiveChatService
{
    /**
     * Check if a chatbot conversation should be escalated
     */
    public function shouldEscalate($message, $chatbotResponse, $context = [])
{
    $escalationReasons = [];

    // 1. Check for explicit human agent requests
    $humanRequestPhrases = [
        'talk to human', 'speak to agent', 'human agent', 'live chat',
        'connect with human', 'transfer me', 'speak to person',
        'talk to someone', 'human help', 'real person', 'agent please',
        'customer service', 'human support', 'live support'
    ];

    foreach ($humanRequestPhrases as $phrase) {
        if (stripos($message, $phrase) !== false) {
            $escalationReasons[] = "User explicitly requested human assistance";
            break;
        }
    }

    // 2. Check if chatbot response indicates it's connecting to human
    $connectingPhrases = [
        'connecting you with', 'connect you with a human',
        'human agent now', 'representative will be with you'
    ];

    foreach ($connectingPhrases as $phrase) {
        if (stripos($chatbotResponse, $phrase) !== false) {
            $escalationReasons[] = "AI initiated human connection";
            break;
        }
    }

    // 3. Check for escalation triggers
    $triggers = EscalationTrigger::checkForTriggers($message, $context);
    if (!empty($triggers)) {
        foreach ($triggers as $trigger) {
            $escalationReasons[] = "Trigger: {$trigger->description}";
        }
    }

    // 4. Check for negative sentiment
    if ($this->detectNegativeSentiment($message)) {
        $escalationReasons[] = "Negative sentiment detected";
    }

    // 5. Check for frustration phrases
    $frustrationPhrases = [
        'not helpful', 'frustrated', 'angry', 'disappointed', 
        'useless', 'can\'t help', 'doesn\'t work', 'broken'
    ];

    foreach ($frustrationPhrases as $phrase) {
        if (stripos($message, $phrase) !== false) {
            $escalationReasons[] = "User expressed frustration";
            break;
        }
    }

    // 6. Check conversation length
    if (isset($context['conversation_history']) && count($context['conversation_history']) > 10) {
        $escalationReasons[] = "Extended conversation without resolution";
    }

    return [
        'should_escalate' => !empty($escalationReasons),
        'reasons' => $escalationReasons,
        'priority' => $this->determinePriority($escalationReasons, $context)
    ];
}

    /**
     * Create escalation from chatbot to live chat
     */
   public function escalateFromChatbot($userId, $chatbotSessionId, $escalationReasons, $priority = 'medium')
    {
        try {
            // Create live chat session
            $liveChatSession = LiveChatSession::create([
                'userID' => $userId,
                'chatbot_session_id' => $chatbotSessionId,
                'status' => 'waiting',
                'priority' => $priority,
                'escalation_reason' => is_array($escalationReasons) ? implode(', ', $escalationReasons) : $escalationReasons,
                'escalated_at' => now()
            ]);

            // Add initial system message
            LiveChatMessage::create([
                'sessionID' => $liveChatSession->sessionID,
                'sender_type' => 'system',
                'sender_id' => null,
                'message' => 'Your conversation has been escalated to a human agent. Please wait while we connect you...'
            ]);

            Log::info('Chatbot escalated to live chat', [
                'user_id' => $userId,
                'session_id' => $liveChatSession->sessionID,
                'priority' => $priority
            ]);

            return $liveChatSession;

        } catch (\Exception $e) {
            Log::error('Error escalating to live chat: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Attempt to assign an available agent
     */
   public function attemptAgentAssignment(LiveChatSession $session)
{
    $requiredSkills = $this->determineRequiredSkills($session->chatbot_context);
    $availableAgent = AgentAvailability::getNextAvailableAgent($requiredSkills);

    if ($availableAgent) {
        $session->update([
            'adminID' => $availableAgent->adminID,
            'status' => 'active',
            'agent_joined_at' => now(),
            'waiting_time_seconds' => $session->escalated_at ? 
                now()->diffInSeconds($session->escalated_at) : 0
        ]);

        $availableAgent->incrementCurrentChats();

        // Add ONLY ONE agent joined message
        $session->messages()->create([
            'sender_type' => 'system',
            'message' => 'Agent has joined the chat. How can I help you today?'
        ]);

        return true;
    }

    return false;
}

    /**
     * Send message in live chat
     */
    public function sendMessage(LiveChatSession $session, $senderType, $senderId, $message, $metadata = [])
    {
        $chatMessage = $session->messages()->create([
            'sender_type' => $senderType,
            'sender_id' => $senderId,
            'message' => $message,
            'metadata' => $metadata
        ]);

        // Update session activity
        $session->touch();

        // Broadcast message to relevant parties
        Event::dispatch('livechat.message_sent', [
            'session' => $session,
            'message' => $chatMessage
        ]);

        return $chatMessage;
    }

    /**
     * End live chat session
     */
    public function endSession(LiveChatSession $session, $feedback = null, $rating = null)
    {
        try {
            $session->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'chat_duration_seconds' => $session->agent_joined_at ? 
                    now()->diffInSeconds($session->agent_joined_at) : null,
                'user_feedback' => $feedback,
                'satisfaction_rating' => $rating
            ]);

            // Update agent availability
            if ($session->adminID) {
                $agentAvailability = AgentAvailability::where('adminID', $session->adminID)->first();
                if ($agentAvailability) {
                    $activeSessions = LiveChatSession::where('adminID', $session->adminID)
                        ->where('status', 'active')
                        ->count();
                    
                    $agentAvailability->update([
                        'current_chats' => $activeSessions,
                        'last_activity' => now()
                    ]);
                }
            }

            Log::info('Live chat session ended', [
                'session_id' => $session->sessionID,
                'rating' => $rating,
                'has_feedback' => !empty($feedback)
            ]);

        } catch (\Exception $e) {
            Log::error('Error ending session: ' . $e->getMessage());
            throw $e;
        }
    }


    /**
     * Get queue position for waiting user
     */
    public function getQueuePosition(LiveChatSession $session)
    {
        try {
            if ($session->status !== 'waiting') {
                return 0;
            }

            // Ensure escalated_at is not null
            if (!$session->escalated_at) {
                Log::warning('Session missing escalated_at timestamp', [
                    'session_id' => $session->sessionID
                ]);
                return 1; // Default to position 1
            }

            // Count sessions that are waiting and were created before this session
            $position = LiveChatSession::where('status', 'waiting')
                ->where('escalated_at', '<', $session->escalated_at)
                ->count();

            return max(1, $position + 1); // Ensure minimum position of 1

        } catch (\Exception $e) {
            Log::error('Error calculating queue position: ' . $e->getMessage(), [
                'session_id' => $session->sessionID ?? null
            ]);
            return 1; // Safe fallback
        }
    }

    /**
     * FIXED: Get estimated wait time with better fallbacks
     */
    public function getEstimatedWaitTime(LiveChatSession $session)
    {
        try {
            if ($session->status !== 'waiting') {
                return null;
            }

            // Get available agents with error handling
            $availableAgents = AgentAvailability::where('status', 'online')
                ->where('auto_assign', true)
                ->whereColumn('current_chats', '<', 'max_concurrent_chats')
                ->count();

            if ($availableAgents === 0) {
                return 'Waiting for available agent';
            }

            $queuePosition = $this->getQueuePosition($session);
            
            // Calculate estimated time (3-5 minutes per person ahead)
            $estimatedMinutes = max(1, ceil(($queuePosition - 1) * 4 / $availableAgents));
            
            if ($estimatedMinutes <= 1) {
                return 'Less than 1 minute';
            } elseif ($estimatedMinutes === 1) {
                return '1 minute';
            } else {
                return $estimatedMinutes . ' minute' . ($estimatedMinutes > 1 ? 's' : '');
            }

        } catch (\Exception $e) {
            Log::error('Error calculating wait time: ' . $e->getMessage(), [
                'session_id' => $session->sessionID ?? null
            ]);
            return 'Calculating...'; // Safe fallback
        }
    }

    /**
     * Private helper methods
     */
    private function detectNegativeSentiment($message)
    {
        $negativeWords = [
            'frustrated', 'angry', 'upset', 'disappointed', 'terrible',
            'awful', 'horrible', 'useless', 'stupid', 'hate', 'worst'
        ];

        foreach ($negativeWords as $word) {
            if (stripos($message, $word) !== false) {
                return true;
            }
        }

        return false;
    }

    private function chatbotCannotHelp($response)
    {
        $helplessResponses = [
            'cannot help', 'unable to assist', 'don\'t understand',
            'not sure', 'contact support', 'try again later'
        ];

        foreach ($helplessResponses as $phrase) {
            if (stripos($response, $phrase) !== false) {
                return true;
            }
        }

        return false;
    }

    private function determinePriority($reasons, $context = [])
    {
        // High priority conditions
        if (in_array('User requested human assistance', $reasons) ||
            (isset($context['conversation_length']) && $context['conversation_length'] > 15)) {
            return 'high';
        }

        // Medium priority conditions
        if (in_array('Negative sentiment detected', $reasons)) {
            return 'medium';
        }

        return 'low';
    }

    private function extractChatbotContext($sessionId, $userID)
    {
        $messages = Chatbot::where('sessionId', $sessionId)
                          ->where('userID', $userID)
                          ->orderBy('timestamp', 'desc')
                          ->limit(10)
                          ->get(['message', 'is_user_message', 'timestamp'])
                          ->reverse()
                          ->values();

        return [
            'session_id' => $sessionId,
            'conversation_history' => $messages->toArray(),
            'total_messages' => $messages->count(),
            'last_user_message' => $messages->where('is_user_message', true)->last()['message'] ?? null
        ];
    }

    private function determineRequiredSkills($context)
    {
        $skills = [];
        
        if (!$context || !isset($context['conversation_history'])) {
            return $skills;
        }

        $conversationText = collect($context['conversation_history'])
            ->pluck('message')
            ->implode(' ');

        // Determine skills based on conversation content
        if (stripos($conversationText, 'lost') !== false || 
            stripos($conversationText, 'found') !== false) {
            $skills[] = 'lost_and_found';
        }

        if (stripos($conversationText, 'claim') !== false) {
            $skills[] = 'claims_processing';
        }

        if (stripos($conversationText, 'technical') !== false ||
            stripos($conversationText, 'bug') !== false) {
            $skills[] = 'technical_support';
        }

        return $skills;
    }

    private function updateWaitingQueue(LiveChatSession $session)
    {
        // Add logic to notify user about wait time
        $estimatedWait = $this->getEstimatedWaitTime($session);
        $queuePosition = $this->getQueuePosition($session);

        $session->messages()->create([
            'sender_type' => 'system',
            'message' => "You are currently #{$queuePosition} in the queue. {$estimatedWait}"
        ]);
    }
}