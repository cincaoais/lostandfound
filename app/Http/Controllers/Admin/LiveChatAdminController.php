<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; // ADDED: Missing import
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Models\AgentAvailability;
use App\Models\Admin; // ADDED: Missing import
use App\Services\LiveChatService;
use Illuminate\Support\Str;

class LiveChatAdminController extends Controller
{
    protected $liveChatService;

    public function __construct(LiveChatService $liveChatService)
    {
        $this->liveChatService = $liveChatService;
    }

    /**
     * Live chat admin dashboard
     */
    public function index()
    {
        $adminId = auth('admin')->id();
        
        // FIXED: Auto-sync agent availability on dashboard load
        $agentAvailability = AgentAvailability::firstOrCreate(
            ['adminID' => $adminId],
            [
                'status' => 'offline',
                'current_chats' => 0,
                'max_concurrent_chats' => 3,
                'auto_assign' => true
            ]
        );
        
        // Sync current chats with actual database count (only non-resolved sessions)
        $actualActiveSessions = LiveChatSession::where('adminID', $adminId)
            ->where('status', 'active')
            ->whereNull('resolved_at')  // CRITICAL: Only non-resolved sessions
            ->count();
        
        if ($agentAvailability->current_chats !== $actualActiveSessions) {
            $agentAvailability->update([
                'current_chats' => $actualActiveSessions,
                'last_activity' => now()
            ]);
            
            Log::info('Auto-synced chat count on dashboard load', [
                'admin_id' => $adminId,
                'old_count' => $agentAvailability->current_chats,
                'new_count' => $actualActiveSessions
            ]);
        }
        
        // Get active sessions for this admin (only non-resolved)
        $activeSessions = LiveChatSession::where('adminID', $adminId)
            ->where('status', 'active')
            ->whereNull('resolved_at')
            ->with(['user', 'latestMessage'])
            ->orderBy('escalated_at', 'asc')
            ->get();

        // CRITICAL FIX: Get waiting queue with strict filtering
        $waitingQueue = LiveChatSession::where('status', 'waiting')
            ->whereNull('resolved_at')      // CRITICAL: Exclude resolved sessions
            ->whereNull('adminID')          // CRITICAL: Only unassigned sessions
            ->with(['user'])
            ->orderBy('priority', 'desc')
            ->orderBy('escalated_at', 'asc')
            ->get();

        // Calculate statistics with proper filtering
        $stats = [
            'total_sessions_today' => LiveChatSession::whereDate('escalated_at', today())->count(),
            'resolved_today' => LiveChatSession::whereDate('resolved_at', today())->count(),
            'average_wait_time' => LiveChatSession::whereDate('escalated_at', today())
                ->whereNotNull('agent_joined_at')
                ->avg('waiting_time_seconds') ?? 0,
            'agents_online' => AgentAvailability::where('status', 'online')->count(),
            'queue_size' => $waitingQueue->count()  // This will now be accurate
        ];

        Log::info('Dashboard loaded with filtered sessions', [
            'admin_id' => $adminId,
            'active_sessions' => $activeSessions->count(),
            'waiting_queue' => $waitingQueue->count(),
            'agent_chat_count' => $agentAvailability->current_chats,
            'waiting_session_ids' => $waitingQueue->pluck('sessionID')->toArray(),
            'resolved_sessions_excluded' => LiveChatSession::where('status', 'waiting')
                ->whereNotNull('resolved_at')->count()
        ]);

        return view('admin.livechat.index', compact(
            'agentAvailability',
            'activeSessions', 
            'waitingQueue',
            'stats'
        ));
    }

    /**
     * Update agent availability status
     */
    public function updateAvailability(Request $request)
    {
        $request->validate([
            'status' => 'required|in:online,away,busy,offline',
            'status_message' => 'nullable|string|max:255',
            'max_concurrent_chats' => 'nullable|integer|min:1|max:10'
        ]);

        $adminId = Auth::guard('admin')->id();
        
        try {
            $availability = AgentAvailability::updateOrCreate(
                ['adminID' => $adminId],
                [
                    'status' => $request->status,
                    'status_message' => $request->status_message,
                    'max_concurrent_chats' => $request->max_concurrent_chats ?? 3,
                    'last_activity' => now()
                ]
            );

            // If going offline, handle active sessions
            if ($request->status === 'offline' && $availability->current_chats > 0) {
                $this->handleAgentGoingOffline($adminId);
            }

            return response()->json([
                'success' => true,
                'status' => $availability->status,
                'message' => 'Availability updated successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error updating agent availability: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to update availability'
            ], 500);
        }
    }

    /**
     * Get agent's current availability
     */
    public function getAvailability()
    {
        $adminId = Auth::guard('admin')->id();
        
        $availability = AgentAvailability::where('adminID', $adminId)->first();
        
        if (!$availability) {
            // Create default availability
            $availability = AgentAvailability::create([
                'adminID' => $adminId,
                'status' => 'offline',
                'current_chats' => 0,
                'max_concurrent_chats' => 3
            ]);
        }
        
        return response()->json([
            'success' => true,
            'availability' => $availability
        ]);
    }

    /**
     * Get active and waiting sessions
     */
    public function getSessions(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        $type = $request->get('type', 'all');
        
        $query = LiveChatSession::with(['user', 'latestMessage']);
        
        switch ($type) {
            case 'active':
                // Only truly active sessions assigned to this admin
                $query->where('adminID', $adminId)
                      ->where('status', 'active')
                      ->whereNull('resolved_at');
                break;
                
            case 'waiting':
                // CRITICAL FIX: Only sessions that are actually waiting (not resolved/abandoned)
                $query->where('status', 'waiting')
                      ->whereNull('resolved_at')  // CRITICAL: Exclude resolved sessions
                      ->whereNull('adminID');     // CRITICAL: Only unassigned sessions
                break;
                
            case 'my_sessions':
                $query->where('adminID', $adminId)
                      ->whereIn('status', ['active', 'resolved']);
                break;
                
            default:
                $query->where(function($q) use ($adminId) {
                    $q->where(function($subQ) use ($adminId) {
                        // My active sessions (not resolved)
                        $subQ->where('adminID', $adminId)
                             ->where('status', 'active')
                             ->whereNull('resolved_at');
                    })->orWhere(function($subQ) {
                        // Truly waiting sessions (not resolved, not assigned)
                        $subQ->where('status', 'waiting')
                             ->whereNull('resolved_at')
                             ->whereNull('adminID');
                    });
                });
        }
        
        $sessions = $query->orderBy('priority', 'desc')
            ->orderBy('escalated_at', 'asc')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->sessionID,
                    'user_name' => $session->user->username,
                    'user_email' => $session->user->userEmail,
                    'status' => $session->status,
                    'priority' => $session->priority,
                    'escalation_reason' => $session->escalation_reason,
                    'waiting_time' => $session->formatted_waiting_time,
                    'last_message' => $session->latestMessage ? 
                        substr($session->latestMessage->message, 0, 50) . '...' : 'No messages',
                    'escalated_at' => $session->escalated_at ? 
                        $session->escalated_at->format('M j, H:i') : null,
                    'resolved_at' => $session->resolved_at // Add this for debugging
                ];
            });
        
        Log::info('Sessions retrieved for admin', [
            'admin_id' => $adminId,
            'type' => $type,
            'session_count' => $sessions->count(),
            'sessions' => $sessions->pluck('id', 'status')->toArray()
        ]);
        
        return response()->json([
            'success' => true,
            'sessions' => $sessions
        ]);
    }

    /**
     * Assign a waiting session to current agent
     */
   public function assignSession(Request $request, $sessionId)
{
    try {
        $session = LiveChatSession::find($sessionId);
        
        if (!$session || $session->status !== 'waiting') {
            return response()->json([
                'success' => false,
                'error' => 'Session not available for assignment'
            ], 404);
        }

        $adminId = auth('admin')->id();
        
        // Check if session is already assigned to someone else
        if ($session->adminID && $session->adminID !== $adminId) {
            return response()->json([
                'success' => false,
                'error' => 'Session already assigned to another agent'
            ], 409);
        }

        // Get or create agent availability
        $agentAvailability = AgentAvailability::firstOrCreate(
            ['adminID' => $adminId],
            [
                'status' => 'online',
                'current_chats' => 0,
                'max_concurrent_chats' => 3,
                'auto_assign' => true
            ]
        );

        // Check if agent can take more chats
        if ($agentAvailability->current_chats >= $agentAvailability->max_concurrent_chats) {
            return response()->json([
                'success' => false,
                'error' => 'Agent at maximum chat capacity'
            ], 403);
        }

        // FIXED: Use database transaction to ensure consistency
        DB::transaction(function () use ($session, $adminId, $agentAvailability, $sessionId) {
            // Assign the session
            $session->update([
                'adminID' => $adminId,
                'status' => 'active',
                'agent_joined_at' => now(),
                'waiting_time_seconds' => $session->escalated_at ? 
                    now()->diffInSeconds($session->escalated_at) : 0
            ]);

            // SAFELY increment current chats - only if not already counted
            $currentActiveSessions = LiveChatSession::where('adminID', $adminId)
                ->where('status', 'active')
                ->count();
            
            $agentAvailability->update([
                'current_chats' => $currentActiveSessions,
                'last_activity' => now()
            ]);

            // Add system message
            LiveChatMessage::create([
                'sessionID' => $sessionId,
                'sender_type' => 'system',
                'sender_id' => null,
                'message' => 'Agent has joined the chat. How can I help you today?'
            ]);
        });

        Log::info('Session assigned successfully', [
            'session_id' => $sessionId,
            'admin_id' => $adminId,
            'current_chats' => $agentAvailability->fresh()->current_chats
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Session assigned successfully'
        ]);

    } catch (\Exception $e) {
        Log::error('Error assigning session: ' . $e->getMessage(), [
            'session_id' => $sessionId,
            'admin_id' => auth('admin')->id()
        ]);
        
        return response()->json([
            'success' => false,
            'error' => 'Failed to assign session'
        ], 500);
    }
}

    /**
     * Chat interface for a specific session
     */
    public function chatInterface($sessionId)
    {
        $adminId = Auth::guard('admin')->id();
        
        $session = LiveChatSession::where('sessionID', $sessionId)
            ->where('adminID', $adminId)
            ->with(['user'])
            ->firstOrFail();
        
        return view('admin.livechat.chat', compact('session'));
    }

    /**
     * FIXED: Send message from agent with proper error handling
     */
    public function sendMessage(Request $request, $sessionId)
    {
        // FIXED: Force JSON response headers immediately
        header('Content-Type: application/json');
        
        try {
            Log::info('Admin attempting to send message', [
                'session_id' => $sessionId,
                'admin_id' => Auth::guard('admin')->id(),
                'message_preview' => substr($request->input('message', ''), 0, 50)
            ]);

            // Validate request
            $request->validate([
                'message' => 'required|string|max:2000'
            ]);

            $adminId = Auth::guard('admin')->id();
            $session = LiveChatSession::findOrFail($sessionId);
            
            // Verify admin owns this session
            if ($session->adminID !== $adminId) {
                Log::warning('Unauthorized access attempt', [
                    'session_id' => $sessionId,
                    'admin_id' => $adminId,
                    'session_admin_id' => $session->adminID
                ]);
                
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to chat session'
                ], 403);
            }

            // Check session status
            if (!in_array($session->status, ['waiting', 'active'])) {
                return response()->json([
                    'success' => false,
                    'error' => 'Chat session is no longer active'
                ], 400);
            }

            // FIXED: Use transaction for message creation
            DB::beginTransaction();

            try {
                // Create the message
                $message = LiveChatMessage::create([
                    'sessionID' => $session->sessionID,
                    'sender_type' => 'admin',
                    'sender_id' => $adminId,
                    'message' => $request->message,
                    'is_read' => false
                ]);

                // Update session activity
                $session->touch();

                // Commit the transaction
                DB::commit();

                Log::info('Admin message sent successfully', [
                    'session_id' => $sessionId,
                    'message_id' => $message->messageID,
                    'admin_id' => $adminId
                ]);

                // Small delay to ensure database write is complete
                usleep(100000); // 100ms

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
                DB::rollback();
                throw $e; // Re-throw to be caught by outer catch
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed for admin message', [
                'session_id' => $sessionId,
                'admin_id' => Auth::guard('admin')->id(),
                'errors' => $e->validator->errors()->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Session not found', [
                'session_id' => $sessionId,
                'admin_id' => Auth::guard('admin')->id()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Chat session not found'
            ], 404);

        } catch (\Exception $e) {
            Log::error('Error sending admin message', [
                'session_id' => $sessionId,
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to send message. Please try again. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * FIXED: Get messages for a session with better error handling
     */
    public function getMessages(Request $request, $sessionId)
    {
        // FIXED: Force JSON response headers
        header('Content-Type: application/json');
        
        try {
            Log::info('Getting messages for session: ' . $sessionId);
            
            // Find the session first
            $session = LiveChatSession::find($sessionId);
            
            if (!$session) {
                Log::error('Session not found: ' . $sessionId);
                return response()->json([
                    'success' => false,
                    'error' => 'Session not found'
                ], 404);
            }
            
            $adminId = Auth::guard('admin')->id();
            Log::info('Admin ID: ' . $adminId . ', Session admin ID: ' . $session->adminID);
            
            // Check if this admin can access this session (either assigned to them or it's waiting)
            if ($session->adminID !== $adminId && $session->status !== 'waiting') {
                Log::error('Admin does not have access to this session');
                return response()->json([
                    'success' => false,
                    'error' => 'You do not have access to this session'
                ], 403);
            }
            
            $lastMessageId = $request->get('last_message_id');
            
            // Get messages directly from LiveChatMessage model
            $query = LiveChatMessage::where('sessionID', $sessionId)
                ->orderBy('created_at', 'asc');
            
            if ($lastMessageId) {
                $query->where('messageID', '>', $lastMessageId);
            }
            
            $messages = $query->get()->map(function ($message) {
                return [
                    'id' => $message->messageID,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $this->getSenderName($message),
                    'message' => $message->message,
                    'timestamp' => $message->created_at->format('H:i'),
                    'created_at' => $message->created_at->toISOString()
                ];
            });
            
            Log::info('Found ' . $messages->count() . ' messages for session ' . $sessionId);
            
            // Mark user messages as read
            LiveChatMessage::where('sessionID', $sessionId)
                ->where('sender_type', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
            
            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting messages for session ' . $sessionId . ': ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load messages: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper method to get sender name
     */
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
                    $admin = Admin::find($message->sender_id);
                    return $admin ? $admin->adminName : 'Agent';
                }
                return 'Agent';
            case 'system':
                return 'System';
            default:
                return 'Unknown';
        }
    }

    /**
     * Close/resolve a session
     */
    public function closeSession(Request $request, $sessionId)
    {
        $request->validate([
            'resolution_note' => 'nullable|string|max:1000'
        ]);

        $adminId = Auth::guard('admin')->id();
        
        try {
            $session = LiveChatSession::where('sessionID', $sessionId)
                ->where('adminID', $adminId)
                ->firstOrFail();
            
            $this->liveChatService->endSession($session);
            
            // Add resolution note if provided
            if ($request->resolution_note) {
                $session->messages()->create([
                    'sender_type' => 'system',
                    'message' => 'Agent note: ' . $request->resolution_note
                ]);
            }
            
            // Update agent availability
            $availability = AgentAvailability::where('adminID', $adminId)->first();
            if ($availability) {
                $availability->decrementCurrentChats();
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Session closed successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error closing session: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to close session'
            ], 500);
        }
    }

    /**
     * Get real-time updates for admin dashboard
     */
    public function getRealTimeUpdates()
    {
        $adminId = Auth::guard('admin')->id();
        
        try {
            // CRITICAL: Get waiting sessions with strict filtering
            $newWaitingSessions = LiveChatSession::where('status', 'waiting')
                ->whereNull('resolved_at')      // CRITICAL: Exclude resolved sessions
                ->whereNull('adminID')          // CRITICAL: Only unassigned sessions
                ->with(['user'])
                ->orderBy('priority', 'desc')
                ->orderBy('escalated_at', 'asc')
                ->get()
                ->map(function ($session) {
                    return [
                        'id' => $session->sessionID,
                        'user_name' => $session->user->username,
                        'user_email' => $session->user->userEmail,
                        'priority' => $session->priority,
                        'waiting_time' => $session->formatted_waiting_time,
                        'escalation_reason' => $session->escalation_reason,
                        'escalated_at' => $session->escalated_at ? $session->escalated_at->format('H:i') : null,
                        'resolved_at' => $session->resolved_at, // For debugging
                        'status' => $session->status
                    ];
                });
            
            // Get agent's active sessions with unread messages (excluding resolved)
            $activeSessions = LiveChatSession::where('adminID', $adminId)
                ->where('status', 'active')
                ->whereNull('resolved_at')      // CRITICAL: Only non-resolved sessions
                ->with(['user', 'messages' => function($q) {
                    $q->where('sender_type', 'user')->where('is_read', false);
                }, 'latestMessage'])
                ->get()
                ->map(function ($session) {
                    return [
                        'id' => $session->sessionID,
                        'user_name' => $session->user->username,
                        'user_email' => $session->user->userEmail,
                        'priority' => $session->priority,
                        'unread_count' => $session->messages->count(),
                        'last_message' => $session->latestMessage ? 
                            substr($session->latestMessage->message, 0, 50) . '...' : 'No messages',
                        'escalation_reason' => $session->escalation_reason,
                        'escalated_at' => $session->escalated_at ? $session->escalated_at->format('H:i') : null
                    ];
                });
            
            // Get current statistics with strict filtering
            $stats = [
                'queue_size' => LiveChatSession::where('status', 'waiting')
                    ->whereNull('resolved_at')
                    ->whereNull('adminID')
                    ->count(),
                'agents_online' => AgentAvailability::where('status', 'online')->count(),
                'total_active' => LiveChatSession::where('status', 'active')
                    ->whereNull('resolved_at')
                    ->count(),
                'agent_active_sessions' => LiveChatSession::where('adminID', $adminId)
                    ->where('status', 'active')
                    ->whereNull('resolved_at')
                    ->count()
            ];
            
            // FIXED: Sync agent availability with actual session count
            $agentAvailability = AgentAvailability::where('adminID', $adminId)->first();
            if ($agentAvailability) {
                $actualActiveSessions = LiveChatSession::where('adminID', $adminId)
                    ->where('status', 'active')
                    ->whereNull('resolved_at')
                    ->count();
                
                if ($agentAvailability->current_chats !== $actualActiveSessions) {
                    $agentAvailability->update([
                        'current_chats' => $actualActiveSessions,
                        'last_activity' => now()
                    ]);
                    
                    Log::info('Auto-synced agent chat count during updates', [
                        'admin_id' => $adminId,
                        'old_count' => $agentAvailability->current_chats,
                        'new_count' => $actualActiveSessions
                    ]);
                }
            }
            
            // Log what sessions are being returned
            Log::info('Real-time updates generated', [
                'admin_id' => $adminId,
                'waiting_sessions_count' => $newWaitingSessions->count(),
                'waiting_session_ids' => $newWaitingSessions->pluck('id')->toArray(),
                'active_sessions_count' => $activeSessions->count(),
                'queue_size' => $stats['queue_size'],
                'resolved_sessions_in_waiting_status' => LiveChatSession::where('status', 'waiting')
                    ->whereNotNull('resolved_at')->count()
            ]);
            
            return response()->json([
                'success' => true,
                'waiting_sessions' => $newWaitingSessions,
                'active_sessions' => $activeSessions,
                'stats' => $stats,
                'timestamp' => now()->toISOString()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting real-time updates: ' . $e->getMessage(), [
                'admin_id' => $adminId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to get updates'
            ], 500);
        }
    }

    /**
     * Handle agent going offline
     */
    private function handleAgentGoingOffline($adminId)
    {
        // Transfer active sessions to other available agents or put them back in queue
        $activeSessions = LiveChatSession::where('adminID', $adminId)
            ->where('status', 'active')
            ->get();
        
        foreach ($activeSessions as $session) {
            // Try to find another available agent
            $availableAgent = AgentAvailability::available()
                ->where('adminID', '!=', $adminId)
                ->first();
            
            if ($availableAgent) {
                // Transfer to another agent
                $session->update(['adminID' => $availableAgent->adminID]);
                $availableAgent->incrementCurrentChats();
                
                // Notify user about transfer
                $session->messages()->create([
                    'sender_type' => 'system',
                    'message' => 'Your chat has been transferred to another agent who will continue assisting you.'
                ]);
            } else {
                // Put back in queue
                $session->update([
                    'adminID' => null,
                    'status' => 'waiting',
                    'escalated_at' => now()
                ]);
                
                // Notify user about queue
                $session->messages()->create([
                    'sender_type' => 'system',
                    'message' => 'Your agent is no longer available. You have been placed back in the queue and will be connected to the next available agent.'
                ]);
            }
        }
        
        // Reset agent's current chat count
        AgentAvailability::where('adminID', $adminId)->update(['current_chats' => 0]);
    }
}