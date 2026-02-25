<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Models\AgentAvailability;
use App\Services\LiveChatService;
use Illuminate\Support\Facades\DB;

class LiveChatController extends Controller
{
    protected $liveChatService;

    public function __construct(LiveChatService $liveChatService)
    {
        $this->liveChatService = $liveChatService;
    }

    public function escalateFromChatbot(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $request->validate([
            'chatbot_session_id' => 'required|string',
            'escalation_reasons' => 'required|array',
            'priority' => 'sometimes|in:low,medium,high,urgent'
        ]);

        try {
            $liveChatSession = $this->liveChatService->escalateFromChatbot(
                Auth::id(),
                $request->chatbot_session_id,
                $request->escalation_reasons,
                $request->priority ?? 'medium'
            );

            return response()->json([
                'success' => true,
                'session' => [
                    'id' => $liveChatSession->sessionID,
                    'status' => $liveChatSession->status,
                    'queue_position' => $this->liveChatService->getQueuePosition($liveChatSession),
                    'estimated_wait' => $this->liveChatService->getEstimatedWaitTime($liveChatSession)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error escalating to live chat: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to escalate to live chat. Please try again.'
            ], 500);
        }
    }

    public function getCurrentSession()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        try {
            $session = LiveChatSession::where('userID', Auth::id())
                ->whereIn('status', ['waiting', 'active'])
                ->with(['admin', 'latestMessage'])
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => true,
                    'session' => null
                ]);
            }

            // FIXED: Always calculate queue position and wait time properly
            $queuePosition = 1; // Default to position 1
            $estimatedWait = 'Calculating...'; // Default message

            if ($session->status === 'waiting') {
                // Count sessions that are waiting and were escalated before this session
                $queuePosition = LiveChatSession::where('status', 'waiting')
                    ->where('escalated_at', '<', $session->escalated_at)
                    ->count() + 1; // +1 because position starts from 1

                // Calculate estimated wait time
                $availableAgents = AgentAvailability::where('status', 'online')
                    ->where('auto_assign', true)
                    ->whereColumn('current_chats', '<', 'max_concurrent_chats')
                    ->count();

                if ($availableAgents > 0) {
                    $estimatedMinutes = max(1, ceil(($queuePosition - 1) * 4 / $availableAgents));
                    if ($estimatedMinutes <= 1) {
                        $estimatedWait = 'Less than 1 minute';
                    } else {
                        $estimatedWait = $estimatedMinutes . ' minute' . ($estimatedMinutes > 1 ? 's' : '');
                    }
                } else {
                    $estimatedWait = 'Waiting for available agent';
                }
            } else {
                // Session is active
                $queuePosition = 0;
                $estimatedWait = null;
            }

            // FIXED: Always return consistent data structure
            $sessionData = [
                'id' => $session->sessionID,
                'status' => $session->status,
                'agent_name' => $session->admin ? $session->admin->adminName : null,
                'queue_position' => $queuePosition,
                'estimated_wait' => $estimatedWait,
                'waiting_time' => $session->formatted_waiting_time,
                'created_at' => $session->escalated_at ? $session->escalated_at->format('H:i') : null
            ];

            Log::info('Session data prepared for user', [
                'user_id' => Auth::id(),
                'session_id' => $session->sessionID,
                'status' => $session->status,
                'queue_position' => $queuePosition,
                'estimated_wait' => $estimatedWait
            ]);

            return response()->json([
                'success' => true,
                'session' => $sessionData
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting current session: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to retrieve session information'
            ], 500);
        }
    }

     public function sendMessage(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $request->validate([
            'session_id' => 'required|exists:live_chat_sessions,sessionID',
            'message' => 'required|string|max:2000'
        ]);

        try {
            $session = LiveChatSession::findOrFail($request->session_id);

            if ($session->userID !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to chat session'
                ], 403);
            }

            if (!in_array($session->status, ['waiting', 'active'])) {
                return response()->json([
                    'success' => false,
                    'error' => 'Chat session is no longer active'
                ], 400);
            }

            $message = LiveChatMessage::create([
                'sessionID' => $session->sessionID,
                'sender_type' => 'user',
                'sender_id' => Auth::id(),
                'message' => $request->message,
                'is_read' => false
            ]);

            $session->touch();

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->messageID,
                    'sender_type' => $message->sender_type,
                    'message' => $message->message,
                    'timestamp' => $message->created_at->format('H:i'),
                    'created_at' => $message->created_at->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending live chat message: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to send message. Please try again.'
            ], 500);
        }
    }

    public function getChatHistory(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $request->validate([
            'session_id' => 'required|exists:live_chat_sessions,sessionID'
        ]);

        try {
            $session = LiveChatSession::findOrFail($request->session_id);

            if ($session->userID !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to chat session'
                ], 403);
            }

            $messages = LiveChatMessage::where('sessionID', $session->sessionID)
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($message) {
                    return [
                        'id' => $message->messageID,
                        'sender_type' => $message->sender_type,
                        'sender_name' => $this->getSenderName($message),
                        'message' => $message->message,
                        'timestamp' => $message->created_at->format('H:i'),
                        'created_at' => $message->created_at->toISOString(),
                        'is_read' => $message->is_read
                    ];
                });

            LiveChatMessage::where('sessionID', $session->sessionID)
                ->where('sender_type', '!=', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            Log::info('Loaded ' . $messages->count() . ' messages for live chat session ' . $session->sessionID);

            return response()->json([
                'success' => true,
                'messages' => $messages,
                'session' => [
                    'id' => $session->sessionID,
                    'status' => $session->status,
                    'agent_name' => $session->admin ? $session->admin->adminName : null
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting live chat history: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load chat history'
            ], 500);
        }
    }
    
    
// Replace the existing endChatSession method in LiveChatController.php with this:


// Replace the endChatSession method in your LiveChatController.php with this:



public function endChatSession(Request $request, $sessionId)
    {
        try {
            // Validate the request
            $request->validate([
                'ended_by' => 'required|string',
                'reason' => 'nullable|string'
            ]);

            // Find the live chat session
            $session = LiveChatSession::find($sessionId);
            
            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Chat session not found'
                ], 404);
            }

            // Check authentication for both user and admin
            $isAuthorized = false;
            $currentUserId = null;
            $endedBy = 'unknown';
            
            if (auth('admin')->check()) {
                // Admin ending the session
                $isAuthorized = ($session->adminID === auth('admin')->id());
                $currentUserId = auth('admin')->id();
                $endedBy = 'admin';
            } elseif (auth()->check()) {
                // User ending the session
                $isAuthorized = ($session->userID === auth()->id());
                $currentUserId = auth()->id();
                $endedBy = 'user';
            }
            
            if (!$isAuthorized) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized to end this session'
                ], 403);
            }

            // FIXED: Always update to resolved status
            DB::beginTransaction();
            
            try {
                $updateData = [
                    'status' => 'resolved',
                    'resolved_at' => now(),
                    'chat_duration_seconds' => $session->agent_joined_at ? 
                        now()->diffInSeconds($session->agent_joined_at) : null
                ];

                $session->update($updateData);

                // Add a system message to notify about session end
                $endMessage = $endedBy === 'admin' ? 
                    'Chat session has been ended by the agent. You will be redirected to the AI assistant.' :
                    'Chat session has been ended by the user.';
                    
                LiveChatMessage::create([
                    'sessionID' => $sessionId,
                    'sender_type' => 'system',
                    'sender_id' => null,
                    'message' => $endMessage
                ]);

                // Update agent availability correctly
                if ($session->adminID) {
                    $agentAvailability = AgentAvailability::where('adminID', $session->adminID)->first();
                    if ($agentAvailability) {
                        // Count actual active sessions for this admin
                        $activeSessions = LiveChatSession::where('adminID', $session->adminID)
                            ->where('status', 'active')
                            ->where('sessionID', '!=', $sessionId) // Exclude current session being ended
                            ->whereNull('resolved_at')
                            ->count();
                        
                        $agentAvailability->update([
                            'current_chats' => $activeSessions,
                            'last_activity' => now()
                        ]);
                    }
                }

                DB::commit();

                // Log the action
                Log::info('Chat session ended', [
                    'session_id' => $sessionId,
                    'ended_by' => $endedBy,
                    'user_id' => $currentUserId,
                    'reason' => $request->reason,
                    'previous_status' => $session->getOriginal('status'),
                    'new_status' => 'resolved'
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Chat session ended successfully',
                    'session_id' => $sessionId
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Error ending chat session: ' . $e->getMessage(), [
                'session_id' => $sessionId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to end chat session: ' . $e->getMessage()
            ], 500);
        }
    }



    
    

    public function endSession(Request $request)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'error' => 'Authentication required'
        ], 401);
    }

    // FIXED: More flexible validation to handle optional feedback
    $request->validate([
        'session_id' => 'required|exists:live_chat_sessions,sessionID',
        'feedback' => 'nullable|string|max:1000',
        'rating' => 'nullable|numeric|min:1|max:5',
        'ended_by' => 'nullable|string',
        'skipped_feedback' => 'nullable|boolean'
    ]);

    try {
        $session = LiveChatSession::findOrFail($request->session_id);

        // CRITICAL: Verify user owns this session
        if ($session->userID !== Auth::id()) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized access to chat session'
            ], 403);
        }

        // CRITICAL: Check if session is already resolved
        if ($session->status === 'resolved') {
            Log::info('Session already resolved, returning success', [
                'session_id' => $session->sessionID,
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Chat session already ended',
                'session_info' => [
                    'id' => $session->sessionID,
                    'status' => 'resolved',
                    'was_already_ended' => true
                ]
            ]);
        }

        // ENHANCED: Log the feedback data being received
        Log::info('User ending live chat session with feedback', [
            'session_id' => $session->sessionID,
            'user_id' => Auth::id(),
            'current_status' => $session->status,
            'has_admin' => !is_null($session->adminID),
            'admin_id' => $session->adminID,
            'rating' => $request->rating,
            'feedback_length' => $request->feedback ? strlen($request->feedback) : 0,
            'skipped_feedback' => $request->skipped_feedback ?? false,
            'raw_feedback' => $request->feedback, // For debugging
            'raw_rating' => $request->rating // For debugging
        ]);

        // CRITICAL: Use database transaction to ensure consistency
        DB::beginTransaction();
        
        try {
            $originalStatus = $session->status;
            $originalAdminId = $session->adminID;
            $hadAdmin = !is_null($session->adminID);
            
            // FIXED: Prepare update data with proper feedback handling
            $updateData = [
                'status' => 'resolved',
                'resolved_at' => now()
            ];

            // CRITICAL: Always save feedback and rating, even if null
            if ($request->has('feedback')) {
                $updateData['user_feedback'] = $request->feedback;
                Log::info('Setting user_feedback to: ' . ($request->feedback ?? 'NULL'));
            }
            
            if ($request->has('rating')) {
                $updateData['satisfaction_rating'] = $request->rating;
                Log::info('Setting satisfaction_rating to: ' . ($request->rating ?? 'NULL'));
            }

            // Calculate timing based on session progression
            if ($session->agent_joined_at) {
                $updateData['chat_duration_seconds'] = now()->diffInSeconds($session->agent_joined_at);
                if (!$session->waiting_time_seconds) {
                    $updateData['waiting_time_seconds'] = $session->agent_joined_at->diffInSeconds($session->escalated_at ?? now());
                }
            } elseif ($session->escalated_at) {
                $updateData['waiting_time_seconds'] = now()->diffInSeconds($session->escalated_at);
                $updateData['chat_duration_seconds'] = 0;
            } else {
                $updateData['waiting_time_seconds'] = 0;
                $updateData['chat_duration_seconds'] = 0;
            }

            // CRITICAL: Log what we're about to update
            Log::info('About to update session with data:', [
                'session_id' => $session->sessionID,
                'update_data' => $updateData
            ]);

            // CRITICAL: Force update the session to resolved status
            $session->update($updateData);

            // VERIFICATION: Check if the update actually worked
            $session->refresh();
            Log::info('Session updated, verifying data:', [
                'session_id' => $session->sessionID,
                'new_status' => $session->status,
                'user_feedback' => $session->user_feedback,
                'satisfaction_rating' => $session->satisfaction_rating,
                'resolved_at' => $session->resolved_at
            ]);

            // Add appropriate system message
            $systemMessage = '';
            if ($request->skipped_feedback) {
                $systemMessage = 'User ended the chat session without providing feedback.';
            } elseif ($request->rating || $request->feedback) {
                $systemMessage = 'User ended the chat session and provided feedback. Thank you!';
            } else {
                $systemMessage = $hadAdmin ? 
                    'User has ended the chat session. Thank you for using our live chat service.' :
                    'User has left the waiting queue without being assigned to an agent.';
            }

            LiveChatMessage::create([
                'sessionID' => $session->sessionID,
                'sender_type' => 'system',
                'sender_id' => null,
                'message' => $systemMessage
            ]);

            // Update agent availability if there was an assigned agent
            if ($hadAdmin && $session->adminID) {
                $agentAvailability = AgentAvailability::where('adminID', $session->adminID)->first();
                if ($agentAvailability) {
                    $activeSessions = LiveChatSession::where('adminID', $session->adminID)
                        ->where('status', 'active')
                        ->where('sessionID', '!=', $session->sessionID)
                        ->whereNull('resolved_at')
                        ->count();
                    
                    $agentAvailability->update([
                        'current_chats' => $activeSessions,
                        'last_activity' => now()
                    ]);
                    
                    Log::info('Updated agent availability after user ended session', [
                        'admin_id' => $session->adminID,
                        'new_chat_count' => $activeSessions
                    ]);
                }
            }

            // CRITICAL: Commit the transaction
            DB::commit();

            Log::info('User successfully ended live chat session', [
                'session_id' => $session->sessionID,
                'user_id' => Auth::id(),
                'feedback_saved' => !empty($session->user_feedback),
                'rating_saved' => !empty($session->satisfaction_rating),
                'final_feedback' => $session->user_feedback,
                'final_rating' => $session->satisfaction_rating,
                'had_admin' => $hadAdmin,
                'admin_id' => $originalAdminId,
                'previous_status' => $originalStatus,
                'new_status' => 'resolved',
                'resolved_at' => now()->toISOString()
            ]);

            // Return success with feedback confirmation
            return response()->json([
                'success' => true,
                'message' => 'Chat session ended successfully',
                'session_info' => [
                    'id' => $session->sessionID,
                    'had_admin' => $hadAdmin,
                    'was_waiting' => $originalStatus === 'waiting',
                    'final_status' => 'resolved',
                    'feedback_saved' => !empty($session->user_feedback),
                    'rating_saved' => !empty($session->satisfaction_rating),
                    'waiting_time_seconds' => $updateData['waiting_time_seconds'],
                    'chat_duration_seconds' => $updateData['chat_duration_seconds'],
                    'resolved_at' => now()->toISOString()
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Transaction failed during session end:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }

    } catch (\Exception $e) {
        Log::error('Error ending live chat session: ' . $e->getMessage(), [
            'session_id' => $request->session_id,
            'user_id' => Auth::id(),
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'error' => 'Unable to end chat session: ' . $e->getMessage()
        ], 500);
    }
}

    // FIXED: Enhanced getUpdates method to handle first message better
    public function getUpdates(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $request->validate([
            'session_id' => 'required|exists:live_chat_sessions,sessionID',
            'last_message_id' => 'nullable|integer',
            'include_all' => 'nullable|boolean'
        ]);

        try {
            $session = LiveChatSession::findOrFail($request->session_id);

            if ($session->userID !== Auth::id()) {
                return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
            }

            $lastMessageId = $request->last_message_id;
            $includeAll = $request->include_all;

            // Get new messages
            $query = LiveChatMessage::where('sessionID', $session->sessionID)
                ->orderBy('created_at', 'asc');

            if ($includeAll && !$lastMessageId) {
                $query->where('created_at', '>=', now()->subMinutes(10))
                      ->where('sender_type', '!=', 'user');
            } elseif ($lastMessageId) {
                $query->where('messageID', '>', $lastMessageId);
            } else {
                $query->where('created_at', '>=', now()->subMinutes(5));
            }

            $newMessages = $query->get()->map(function ($message) {
                return [
                    'id' => $message->messageID,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $this->getSenderName($message),
                    'message' => $message->message,
                    'timestamp' => $message->created_at->format('H:i'),
                    'created_at' => $message->created_at->toISOString()
                ];
            });

            // Filter out user's own messages to prevent duplicates
            $newMessages = $newMessages->filter(function ($message) {
                return $message['sender_type'] !== 'user';
            });

            // Mark new admin/system messages as read
            if ($newMessages->isNotEmpty()) {
                LiveChatMessage::where('sessionID', $session->sessionID)
                    ->whereIn('messageID', $newMessages->pluck('id'))
                    ->where('sender_type', '!=', 'user')
                    ->update(['is_read' => true, 'read_at' => now()]);
            }

            // FIXED: Refresh session and recalculate queue info
            $session->refresh();
            
            // Recalculate queue position and wait time for waiting sessions
            $queuePosition = 0;
            $estimatedWait = null;

            if ($session->status === 'waiting') {
                $queuePosition = LiveChatSession::where('status', 'waiting')
                    ->where('escalated_at', '<', $session->escalated_at)
                    ->count() + 1;

                $availableAgents = AgentAvailability::where('status', 'online')
                    ->where('auto_assign', true)
                    ->whereColumn('current_chats', '<', 'max_concurrent_chats')
                    ->count();

                if ($availableAgents > 0) {
                    $estimatedMinutes = max(1, ceil(($queuePosition - 1) * 4 / $availableAgents));
                    if ($estimatedMinutes <= 1) {
                        $estimatedWait = 'Less than 1 minute';
                    } else {
                        $estimatedWait = $estimatedMinutes . ' minute' . ($estimatedMinutes > 1 ? 's' : '');
                    }
                } else {
                    $estimatedWait = 'Waiting for available agent';
                }
            }

            $sessionInfo = [
                'status' => $session->status,
                'agent_name' => $session->admin ? $session->admin->adminName : null,
                'queue_position' => $queuePosition,
                'estimated_wait' => $estimatedWait
            ];

            return response()->json([
                'success' => true,
                'new_messages' => $newMessages->values(),
                'session' => $sessionInfo
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting live chat updates: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to get updates'
            ], 500);
        }
    }

    // Helper method to get sender name
    private function getSenderName($message)
    {
        switch ($message->sender_type) {
            case 'user':
                if ($message->sender_id) {
                    $user = \App\Models\User::find($message->sender_id);
                    return $user ? $user->username : 'User';
                }
                return 'User';
            case 'admin':
                if ($message->sender_id) {
                    $admin = \App\Models\Admin::find($message->sender_id);
                    return $admin ? $admin->adminName : 'Agent';
                }
                return 'Agent';
            case 'system':
                return 'System';
            default:
                return 'Unknown';
        }
    }

    public function checkAvailability()
    {
        try {
            $availableAgents = AgentAvailability::available()->count();
            $queueSize = LiveChatSession::waiting()->count();

            return response()->json([
                'success' => true,
                'available' => $availableAgents > 0,
                'agents_online' => $availableAgents,
                'queue_size' => $queueSize,
                'estimated_wait' => $availableAgents > 0 ? 
                    'Less than ' . ceil(($queueSize / $availableAgents) * 5) . ' minutes' : 
                    'Currently unavailable'
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking live chat availability: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to check availability'
            ], 500);
        }
    }
    
    public function forceEndSession($sessionId)
{
    try {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'error' => 'Not authenticated'], 401);
        }
        
        $session = LiveChatSession::find($sessionId);
        
        if (!$session) {
            return response()->json(['success' => false, 'error' => 'Session not found'], 404);
        }
        
        if ($session->userID !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }
        
        if ($session->status === 'resolved') {
            return response()->json([
                'success' => true,
                'message' => 'Session already ended',
                'session_id' => $sessionId,
                'status' => 'resolved',
                'was_already_resolved' => true
            ]);
        }
        
        DB::beginTransaction();
        
        try {
            Log::info('Force-ending session', [
                'session_id' => $sessionId,
                'user_id' => Auth::id(),
                'current_status' => $session->status,
                'current_resolved_at' => $session->resolved_at,
                'has_admin' => !is_null($session->adminID)
            ]);

            // CRITICAL: Force update to resolved status
            $updateData = [
                'status' => 'resolved',
                'resolved_at' => now(),
                // Don't override existing feedback/rating if they exist
                'user_feedback' => $session->user_feedback ?? null,
                'satisfaction_rating' => $session->satisfaction_rating ?? null
            ];

            // Calculate timing if not already set
            if ($session->agent_joined_at) {
                $updateData['chat_duration_seconds'] = now()->diffInSeconds($session->agent_joined_at);
                if (!$session->waiting_time_seconds) {
                    $updateData['waiting_time_seconds'] = $session->agent_joined_at->diffInSeconds($session->escalated_at ?? now());
                }
            } elseif ($session->escalated_at) {
                $updateData['waiting_time_seconds'] = now()->diffInSeconds($session->escalated_at);
                $updateData['chat_duration_seconds'] = 0;
            }

            $session->update($updateData);

            LiveChatMessage::create([
                'sessionID' => $sessionId,
                'sender_type' => 'system',
                'sender_id' => null,
                'message' => 'User forcefully ended the chat session.'
            ]);

            if ($session->adminID) {
                $agentAvailability = AgentAvailability::where('adminID', $session->adminID)->first();
                if ($agentAvailability) {
                    $activeSessions = LiveChatSession::where('adminID', $session->adminID)
                        ->where('status', 'active')
                        ->where('sessionID', '!=', $sessionId)
                        ->whereNull('resolved_at')
                        ->count();
                    
                    $agentAvailability->update([
                        'current_chats' => $activeSessions,
                        'last_activity' => now()
                    ]);
                }
            }

            DB::commit();
            
            Log::info('Session force-ended successfully', [
                'session_id' => $sessionId,
                'user_id' => Auth::id(),
                'new_status' => 'resolved',
                'resolved_at' => now()->toISOString()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Session force-ended successfully',
                'session_id' => $sessionId,
                'status' => 'resolved',
                'resolved_at' => now()->toISOString()
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
        
    } catch (\Exception $e) {
        Log::error('Error force-ending session: ' . $e->getMessage(), [
            'session_id' => $sessionId,
            'user_id' => Auth::id() ?? 'unknown',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'error' => 'Failed to end session: ' . $e->getMessage()
        ], 500);
    }
}
}