<!-- resources/views/admin/livechat/index.blade.php -->
@extends('layouts.app1')

@section('title', 'Live Chat Management')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Live Chat Management</h1>
                    <p class="text-gray-600">Manage live chat sessions and agent availability</p>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Agent Status Toggle -->
                    <div class="flex items-center space-x-2">
                        <label class="text-sm font-medium text-gray-700">Status:</label>
                        <select id="agent-status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="offline" {{ !$agentAvailability || $agentAvailability->status === 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="online" {{ $agentAvailability && $agentAvailability->status === 'online' ? 'selected' : '' }}>Online</option>
                            <option value="away" {{ $agentAvailability && $agentAvailability->status === 'away' ? 'selected' : '' }}>Away</option>
                            <option value="busy" {{ $agentAvailability && $agentAvailability->status === 'busy' ? 'selected' : '' }}>Busy</option>
                        </select>
                    </div>
                    <div class="text-sm text-gray-600">
                        Current Chats: <span id="current-chats">{{ $agentAvailability ? $agentAvailability->current_chats : 0 }}</span>/{{ $agentAvailability ? $agentAvailability->max_concurrent_chats : 3 }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Dashboard -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-comments text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Sessions Today</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_sessions_today'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Resolved Today</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['resolved_today'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Avg Wait Time</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['average_wait_time'] / 60, 1) }}m</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-users text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Agents Online</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['agents_online'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-full">
                        <i class="fas fa-list text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Queue Size</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['queue_size'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Sessions Section -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">My Active Sessions</h2>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $activeSessions->count() }} Active
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div id="active-sessions" class="space-y-4">
                    @forelse($activeSessions as $session)
                        <div class="border border-gray-200 rounded-lg p-4 session-item hover:bg-gray-50 transition-colors" data-session-id="{{ $session->sessionID }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium">{{ substr($session->user->username, 0, 2) }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 text-sm user-name">{{ $session->user->username }}</p>
                                        <p class="text-sm text-gray-600 user-email">{{ $session->user->userEmail }}</p>
                                        @if($session->latestMessage)
                                            <p class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($session->latestMessage->message, 50) }}</p>
                                        @endif
                                        <p class="text-xs text-gray-400">Started: {{ $session->escalated_at->format('H:i') }}</p>
                                        @if($session->escalation_reason)
                                            <p class="text-xs text-orange-600 mt-1">Reason: {{ $session->escalation_reason }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $session->priority === 'high' ? 'bg-red-100 text-red-800' : ($session->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                        {{ ucfirst($session->priority) }}
                                    </span>
                                    <button onclick="openChat('{{ $session->sessionID }}')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                        <i class="fas fa-comments mr-1"></i> Chat
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <i class="fas fa-comments text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-600">No active sessions</p>
                            <p class="text-sm text-gray-500">New sessions will appear here when assigned</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Waiting Queue Section -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Waiting Queue</h2>
                    <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $waitingQueue->count() }} Waiting
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div id="waiting-queue" class="space-y-4">
                    @forelse($waitingQueue as $session)
                        <div class="border border-gray-200 rounded-lg p-4 waiting-item hover:bg-gray-50 transition-colors" data-session-id="{{ $session->sessionID }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium">{{ substr($session->user->username, 0, 2) }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 text-sm user-name">{{ $session->user->username }}</p>
                                        <p class="text-sm text-gray-600 user-email">{{ $session->user->userEmail }}</p>
                                        <p class="text-sm text-gray-600">Waiting: {{ $session->formatted_waiting_time }}</p>
                                        @if($session->escalation_reason)
                                            <p class="text-xs text-orange-600 mt-1">Reason: {{ $session->escalation_reason }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $session->priority === 'high' ? 'bg-red-100 text-red-800' : ($session->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                        {{ ucfirst($session->priority) }}
                                    </span>
                                    @if($agentAvailability && $agentAvailability->isAvailable())
                                        <button onclick="assignSession('{{ $session->sessionID }}')" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                            <i class="fas fa-user-plus mr-1"></i> Assign
                                        </button>
                                    @else
                                        <button disabled class="bg-gray-400 text-white px-3 py-1 rounded text-sm cursor-not-allowed">
                                            Unavailable
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <i class="fas fa-list text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-600">No users waiting</p>
                            <p class="text-sm text-gray-500">Users will appear here when they request live chat</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FIXED: Complete Chat Modal Structure -->
<div id="chat-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-4xl h-5/6 flex flex-col shadow-2xl">
        <!-- Chat Header -->
        <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-t-lg">
            <div class="flex items-center justify-between">
                <!-- User Info Section -->
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold">Chat with <span id="chat-user-name">User</span></h3>
                        <p class="text-blue-200 text-sm" id="chat-user-email"></p>
                    </div>
                </div>
                
                <!-- Action Buttons Section -->
                <div class="flex items-center space-x-3">
                    <!-- Connection Status -->
                    <div id="connection-status" class="flex items-center space-x-1 bg-white bg-opacity-10 rounded-full px-3 py-1">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-xs font-medium">Connected</span>
                    </div>
                    
                    <!-- End Chat Button - FIXED positioning -->
                    <button 
                        onclick="adminEndChat()" 
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center space-x-2" 
                        title="End chat session (Ctrl+Shift+E)"
                        id="admin-end-chat-btn"
                    >
                        <i class="fas fa-sign-out-alt text-sm"></i>
                        <span>End Chat</span>
                    </button>
                    
                    <!-- Close Modal Button -->
                    <button 
                        onclick="closeChat()" 
                        class="text-white hover:text-gray-200 p-2 rounded-full hover:bg-white hover:bg-opacity-20 transition-colors" 
                        title="Close chat window"
                    >
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Session Info Bar -->
            <div id="session-info" class="mt-3 pt-3 border-t border-white border-opacity-20">
                <div class="flex items-center justify-between text-sm opacity-90">
                    <div class="flex items-center space-x-6">
                        <span class="flex items-center space-x-2">
                            <i class="fas fa-hashtag text-xs"></i>
                            <span>Session: <span id="session-id" class="font-mono text-blue-100">Loading...</span></span>
                        </span>
                        <span class="flex items-center space-x-2">
                            <i class="fas fa-clock text-xs"></i>
                            <span>Duration: <span id="session-duration">--:--</span></span>
                        </span>
                    </div>
                    <div class="flex items-center space-x-2 text-xs">
                        <kbd class="px-2 py-1 bg-white bg-opacity-20 rounded text-xs">Ctrl+Shift+E</kbd>
                        <span>End Chat</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Messages Container -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
            <div class="flex justify-center">
                <div class="bg-white rounded-lg px-4 py-3 text-sm text-gray-600 shadow-sm border">
                    <div class="flex items-center space-x-2">
                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                        <span>Loading messages...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div id="typing-indicator" class="hidden px-4 py-2 bg-gray-50">
            <div class="flex items-center space-x-2 text-sm text-gray-500">
                <div class="flex space-x-1">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                </div>
                <span>User is typing...</span>
            </div>
        </div>

        <!-- Chat Input Section -->
        <div class="p-4 border-t border-gray-200 bg-white">
            <!-- Session Status Bar -->
            <div id="chat-status-bar" class="hidden mb-3 p-3 rounded-lg text-sm border">
                <!-- Dynamic content for session status -->
            </div>
            
            <!-- Message Input Form -->
            <form id="admin-chat-form" class="flex space-x-3">
                <div class="flex-1 relative">
                    <input 
                        type="text" 
                        id="admin-message-input" 
                        placeholder="Type your message..." 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-16 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                        maxlength="2000"
                    >
                    <div class="absolute right-3 top-3 text-xs text-gray-400">
                        <span id="char-count">0</span>/2000
                    </div>
                </div>
                <button 
                    type="submit" 
                    id="send-message-btn"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-all duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 font-medium"
                >
                    <span>Send</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
            
            <!-- Quick Reply Buttons -->
            <div class="mt-3 flex flex-wrap gap-2">
                <button class="quick-reply-btn bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm transition-colors border border-gray-200" data-message="Hello! How can I help you today?">
                    👋 Greeting
                </button>
                <button class="quick-reply-btn bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm transition-colors border border-gray-200" data-message="Can you please provide more details about your issue?">
                    ❓ More Details
                </button>
                <button class="quick-reply-btn bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm transition-colors border border-gray-200" data-message="I'm checking this for you right now. Please wait a moment.">
                    ⏳ Checking
                </button>
                <button class="quick-reply-btn bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm transition-colors border border-gray-200" data-message="Thank you for your patience. Is there anything else I can help you with?">
                    ✅ Follow Up
                </button>
                <button class="quick-reply-btn bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-3 py-1 rounded-full text-sm transition-colors border border-yellow-200" data-message="I'm going to escalate this to a specialist who can better assist you.">
                    ⬆️ Escalate
                </button>
                <button class="quick-reply-btn bg-green-100 hover:bg-green-200 text-green-700 px-3 py-1 rounded-full text-sm transition-colors border border-green-200" data-message="Your issue has been resolved. Is there anything else I can help you with today?">
                    ✨ Resolved
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="hidden fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-40">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3 shadow-xl">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700 font-medium">Processing...</span>
    </div>
</div>

<style>
/* Enhanced scrollbar styling */
#chat-messages::-webkit-scrollbar {
    width: 8px;
}

#chat-messages::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

#chat-messages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

#chat-messages::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Enhanced chat modal styling */
#chat-modal .bg-gradient-to-r {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

/* End chat button styling - FIXED */
#admin-end-chat-btn {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    box-shadow: 0 2px 4px rgba(220, 38, 38, 0.2);
    border: none;
    position: relative;
    z-index: 10;
}

#admin-end-chat-btn:hover {
    background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
    box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3);
}

/* Session info styling */
#session-info {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    padding: 12px;
}

/* Chat status bar styling */
#chat-status-bar.session-ended {
    background: linear-gradient(90deg, #fef2f2, #fee2e2);
    border-color: #fecaca;
    color: #dc2626;
}

#chat-status-bar.session-active {
    background: linear-gradient(90deg, #f0fdf4, #dcfce7);
    border-color: #bbf7d0;
    color: #166534;
}

/* Enhanced input styling */
#admin-message-input:disabled {
    background: linear-gradient(90deg, #f9fafb, #f3f4f6);
    color: #6b7280;
    cursor: not-allowed;
    border-color: #d1d5db;
}

/* Send button disabled state */
#send-message-btn:disabled {
    background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

/* Message animations */
.message-fade-in {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Notification styles */
.admin-notification {
    animation: slideInRight 0.3s ease-out;
    max-width: 400px;
    word-wrap: break-word;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Session item hover effects */
.session-item:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

.waiting-item:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

/* Quick reply button hover effects */
.quick-reply-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Connection status styling */
#connection-status {
    font-size: 12px;
    font-weight: 500;
}

/* Modal backdrop blur effect */
#chat-modal {
    backdrop-filter: blur(4px);
}
</style>

<script>
// Complete Admin Live Chat JavaScript
let currentChatSessionId = null;
let chatUpdateInterval = null;
let lastMessageId = null;
let sessionStartTime = null;
let durationInterval = null;

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    initializeAdminChat();
});

function initializeAdminChat() {
    setupEventListeners();
    startRealTimeUpdates();
    console.log('Admin Live Chat initialized');
}

function setupEventListeners() {
    // Agent status change
    document.getElementById('agent-status').addEventListener('change', function() {
        updateAgentStatus(this.value);
    });

    // Chat form submission
    document.getElementById('admin-chat-form').addEventListener('submit', function(e) {
        e.preventDefault();
        sendAdminMessage();
    });

    // Quick reply buttons
    document.querySelectorAll('.quick-reply-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const message = this.getAttribute('data-message');
            document.getElementById('admin-message-input').value = message;
            sendAdminMessage();
        });
    });

    // Character count for message input
    document.getElementById('admin-message-input').addEventListener('input', function() {
        const charCount = this.value.length;
        document.getElementById('char-count').textContent = charCount;
        
        if (charCount > 1800) {
            document.getElementById('char-count').style.color = '#ef4444';
        } else {
            document.getElementById('char-count').style.color = '#9ca3af';
        }
    });

    // Enter key to send message
    document.getElementById('admin-message-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendAdminMessage();
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+Shift+E to end chat
        if (e.ctrlKey && e.shiftKey && e.key === 'E' && currentChatSessionId) {
            e.preventDefault();
            adminEndChat();
        }
        
        // Escape key to close modal
        if (e.key === 'Escape' && currentChatSessionId) {
            closeChat();
        }
    });
}

// FIXED: Admin end chat function
async function adminEndChat() {
    if (!currentChatSessionId) {
        console.log('No active chat session to end');
        return;
    }

    const confirmed = confirm(
        'Are you sure you want to end this chat session? The user will be notified and returned to the AI assistant.'
    );
    
    if (!confirmed) {
        return;
    }

    try {
        showLoading(true);
        
        const response = await fetch(`/admin/livechat/chat/${currentChatSessionId}/end-session`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                ended_by: 'admin',
                reason: 'Session ended by admin'
            })
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const data = await response.json();
        
        if (data.success) {
            // Add system message to chat
            const systemMessage = createMessageElement({
                id: Date.now(),
                sender_type: 'system',
                message: 'Chat session ended by admin. User has been notified.',
                timestamp: new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}),
                created_at: new Date().toISOString()
            });
            
            document.getElementById('chat-messages').appendChild(systemMessage);
            scrollToBottom();
            
            // Disable the chat input
            disableChatInput('Chat session has ended');
            
            // Show success notification
            showNotification('Chat session ended successfully. User has been notified.', 'success');
            
            // Update connection status
            updateConnectionStatus('ended');
            
            // Stop all timers
            if (durationInterval) {
                clearInterval(durationInterval);
                durationInterval = null;
            }
            
            if (chatUpdateInterval) {
                clearInterval(chatUpdateInterval);
                chatUpdateInterval = null;
            }
            
            // Close chat after 2 seconds
            setTimeout(() => {
                closeChat();
                
                // Reload page to refresh session lists
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            }, 2000);
            
        } else {
            throw new Error(data.error || 'Failed to end chat session');
        }
        
    } catch (error) {
        console.error('Error ending chat session:', error);
        showNotification('Failed to end chat session: ' + error.message, 'error');
    } finally {
        showLoading(false);
    }
}

// Helper functions for chat input management
function disableChatInput(message) {
    const input = document.getElementById('admin-message-input');
    const sendBtn = document.getElementById('send-message-btn');
    const quickReplyBtns = document.querySelectorAll('.quick-reply-btn');
    const statusBar = document.getElementById('chat-status-bar');
    
    if (input) {
        input.disabled = true;
        input.placeholder = message || 'Chat session ended';
        input.classList.add('bg-gray-100');
    }
    
    if (sendBtn) {
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-ban"></i><span class="ml-2">Ended</span>';
        sendBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        sendBtn.classList.add('bg-gray-500');
    }
    
    quickReplyBtns.forEach(btn => {
        btn.disabled = true;
        btn.classList.add('opacity-50', 'cursor-not-allowed');
    });

    // Show status bar
    if (statusBar) {
        statusBar.className = 'mb-3 p-3 rounded-lg text-sm border session-ended';
        statusBar.innerHTML = `
            <div class="flex items-center space-x-2">
                <i class="fas fa-times-circle"></i>
                <span class="font-medium">Session Ended</span>
                <span class="text-xs opacity-75">- ${message}</span>
            </div>
        `;
        statusBar.classList.remove('hidden');
    }
}

function enableChatInput() {
    const input = document.getElementById('admin-message-input');
    const sendBtn = document.getElementById('send-message-btn');
    const quickReplyBtns = document.querySelectorAll('.quick-reply-btn');
    const statusBar = document.getElementById('chat-status-bar');
    
    if (input) {
        input.disabled = false;
        input.placeholder = 'Type your message...';
        input.classList.remove('bg-gray-100');
    }
    
    if (sendBtn) {
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<span>Send</span><i class="fas fa-paper-plane ml-2"></i>';
        sendBtn.classList.remove('bg-gray-500');
        sendBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
    }
    
    quickReplyBtns.forEach(btn => {
        btn.disabled = false;
        btn.classList.remove('opacity-50', 'cursor-not-allowed');
    });

    // Hide status bar
    if (statusBar) {
        statusBar.classList.add('hidden');
    }
}

function updateConnectionStatus(status) {
    const connectionStatus = document.getElementById('connection-status');
    if (!connectionStatus) return;
    
    const statusDot = connectionStatus.querySelector('.w-2.h-2');
    const statusText = connectionStatus.querySelector('span');
    
    switch (status) {
        case 'ended':
            statusDot.className = 'w-2 h-2 bg-red-500 rounded-full';
            statusText.textContent = 'Session Ended';
            connectionStatus.className = 'flex items-center space-x-1 bg-red-500 bg-opacity-20 rounded-full px-3 py-1';
            break;
        case 'disconnected':
            statusDot.className = 'w-2 h-2 bg-yellow-500 rounded-full';
            statusText.textContent = 'Disconnected';
            connectionStatus.className = 'flex items-center space-x-1 bg-yellow-500 bg-opacity-20 rounded-full px-3 py-1';
            break;
        default:
            statusDot.className = 'w-2 h-2 bg-green-400 rounded-full animate-pulse';
            statusText.textContent = 'Connected';
            connectionStatus.className = 'flex items-center space-x-1 bg-white bg-opacity-10 rounded-full px-3 py-1';
    }
}

async function updateAgentStatus(status) {
    try {
        showLoading(true);
        
        const response = await fetch('/admin/livechat/availability', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        });

        const data = await response.json();
        
        if (data.success) {
            showNotification('Status updated successfully!', 'success');
            updateStatusIndicator(status);
            
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            throw new Error(data.error || 'Failed to update status');
        }
    } catch (error) {
        console.error('Error updating status:', error);
        showNotification('Failed to update status: ' + error.message, 'error');
        location.reload();
    } finally {
        showLoading(false);
    }
}

async function assignSession(sessionId) {
    try {
        const assignBtn = document.querySelector(`[onclick="assignSession('${sessionId}')"]`);
        const originalHTML = assignBtn.innerHTML;
        
        assignBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Assigning...';
        assignBtn.disabled = true;
        
        const response = await fetch(`/admin/livechat/sessions/${sessionId}/assign`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const data = await response.json();
        
        if (data.success) {
            assignBtn.innerHTML = '<i class="fas fa-check mr-1"></i> Assigned!';
            assignBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
            assignBtn.classList.add('bg-green-500');
            
            showNotification('Session assigned successfully!', 'success');
            
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            throw new Error(data.error || 'Failed to assign session');
        }
    } catch (error) {
        console.error('Error assigning session:', error);
        showNotification('Failed to assign session: ' + error.message, 'error');
        
        const assignBtn = document.querySelector(`[onclick="assignSession('${sessionId}')"]`);
        if (assignBtn) {
            assignBtn.innerHTML = '<i class="fas fa-user-plus mr-1"></i> Assign';
            assignBtn.disabled = false;
        }
    }
}

function openChat(sessionId) {
    console.log('Opening chat for session:', sessionId);
    currentChatSessionId = sessionId;
    lastMessageId = null;
    sessionStartTime = new Date();
    
    // Extract user info from session item
    const sessionItem = document.querySelector(`[data-session-id="${sessionId}"]`);
    if (sessionItem) {
        const userName = sessionItem.querySelector('.user-name')?.textContent?.trim() || 'User';
        const userEmail = sessionItem.querySelector('.user-email')?.textContent?.trim() || '';
        
        document.getElementById('chat-user-name').textContent = userName;
        document.getElementById('chat-user-email').textContent = userEmail;
        
        // Update session info
        document.getElementById('session-id').textContent = sessionId.substring(0, 8) + '...';
    }
    
    // Show modal
    document.getElementById('chat-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Reset connection status
    updateConnectionStatus('connected');
    
    // Enable chat input
    enableChatInput();
    
    // Start duration timer
    startDurationTimer();
    
    // Reset chat state
    document.getElementById('chat-messages').innerHTML = `
        <div class="flex justify-center">
            <div class="bg-white rounded-lg px-4 py-3 text-sm text-gray-600 shadow-sm border">
                <div class="flex items-center space-x-2">
                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                    <span>Loading messages...</span>
                </div>
            </div>
        </div>
    `;
    
    // Load messages and start polling
    loadChatMessages();
    startChatPolling();
    
    // Focus on input
    setTimeout(() => {
        document.getElementById('admin-message-input').focus();
    }, 100);
}

function startDurationTimer() {
    if (durationInterval) {
        clearInterval(durationInterval);
    }
    
    durationInterval = setInterval(() => {
        if (sessionStartTime) {
            const now = new Date();
            const diff = now - sessionStartTime;
            const minutes = Math.floor(diff / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);
            document.getElementById('session-duration').textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
    }, 1000);
}

function closeChat() {
    // Check if there's an active session
    if (currentChatSessionId) {
        const input = document.getElementById('admin-message-input');
        if (input && !input.disabled) {
            const shouldClose = confirm(
                'You have an active chat session. Closing this window will not end the session for the user. Do you want to continue?'
            );
            
            if (!shouldClose) {
                return;
            }
        }
    }
    
    document.getElementById('chat-modal').classList.add('hidden');
    document.body.style.overflow = '';
    
    currentChatSessionId = null;
    lastMessageId = null;
    sessionStartTime = null;
    
    // Stop timers
    if (chatUpdateInterval) {
        clearInterval(chatUpdateInterval);
        chatUpdateInterval = null;
    }
    
    if (durationInterval) {
        clearInterval(durationInterval);
        durationInterval = null;
    }
}

async function loadChatMessages() {
    if (!currentChatSessionId) return;
    
    try {
        const response = await fetch(`/admin/livechat/chat/${currentChatSessionId}/messages`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const data = await response.json();
        
        if (data.success) {
            displayMessages(data.messages);
        } else {
            throw new Error(data.error || 'Failed to load messages');
        }
        
    } catch (error) {
        console.error('Error loading messages:', error);
        showErrorInChat('Failed to load messages: ' + error.message);
    }
}

function displayMessages(messages) {
    const container = document.getElementById('chat-messages');
    
    if (!messages || messages.length === 0) {
        container.innerHTML = `
            <div class="flex justify-center">
                <div class="bg-white rounded-lg px-4 py-3 text-sm text-gray-600 shadow-sm border">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-comment-dots"></i>
                        <span>No messages yet. Start the conversation!</span>
                    </div>
                </div>
            </div>
        `;
        return;
    }
    
    container.innerHTML = '';
    
    messages.forEach((message, index) => {
        const messageDiv = createMessageElement(message);
        container.appendChild(messageDiv);
        
        if (message.id) {
            lastMessageId = Math.max(lastMessageId || 0, message.id);
        }
    });
    
    scrollToBottom();
}

function createMessageElement(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message-fade-in flex ${message.sender_type === 'admin' ? 'justify-end' : 'justify-start'} mb-4`;
    
    let senderName, bgColor, textColor, avatarBg, avatarIcon, borderColor;
    
    switch (message.sender_type) {
        case 'admin':
            senderName = 'You';
            bgColor = 'bg-blue-600';
            textColor = 'text-white';
            avatarBg = 'bg-blue-600';
            avatarIcon = 'fa-user-tie';
            borderColor = '';
            break;
        case 'user':
            senderName = document.getElementById('chat-user-name').textContent || 'User';
            bgColor = 'bg-white';
            textColor = 'text-gray-800';
            avatarBg = 'bg-green-500';
            avatarIcon = 'fa-user';
            borderColor = 'border border-gray-200';
            break;
        case 'system':
            senderName = 'System';
            bgColor = 'bg-yellow-50';
            textColor = 'text-yellow-800';
            avatarBg = 'bg-yellow-500';
            avatarIcon = 'fa-info-circle';
            borderColor = 'border border-yellow-200';
            break;
        default:
            senderName = 'Unknown';
            bgColor = 'bg-gray-100';
            textColor = 'text-gray-800';
            avatarBg = 'bg-gray-400';
            avatarIcon = 'fa-question';
            borderColor = 'border border-gray-200';
    }
    
    const timestamp = message.timestamp || new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    
    messageDiv.innerHTML = `
        <div class="flex items-start space-x-3 max-w-xs lg:max-w-md">
            ${message.sender_type !== 'admin' ? `
                <div class="w-8 h-8 ${avatarBg} rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas ${avatarIcon} text-white text-xs"></i>
                </div>
            ` : ''}
            <div class="${bgColor} ${textColor} ${borderColor} px-4 py-3 rounded-lg shadow-sm">
                <div class="text-xs opacity-75 mb-1 font-medium">${senderName}</div>
                <p class="text-sm break-words leading-relaxed">${escapeHtml(message.message)}</p>
                <div class="text-xs mt-2 opacity-75">
                    ${timestamp}
                </div>
            </div>
            ${message.sender_type === 'admin' ? `
                <div class="w-8 h-8 ${avatarBg} rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas ${avatarIcon} text-white text-xs"></i>
                </div>
            ` : ''}
        </div>
    `;
    
    return messageDiv;
}

async function sendAdminMessage() {
    const input = document.getElementById('admin-message-input');
    const message = input.value.trim();
    
    if (!message || !currentChatSessionId) {
        if (!message) {
            input.focus();
        }
        return;
    }
    
    const sendBtn = document.getElementById('send-message-btn');
    const originalBtnHTML = sendBtn.innerHTML;
    
    try {
        // Clear input and show loading
        input.value = '';
        input.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        sendBtn.disabled = true;
        
        // Reset character count
        document.getElementById('char-count').textContent = '0';
        
        const response = await fetch(`/admin/livechat/chat/${currentChatSessionId}/send-message`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: message })
        });

        if (!response.ok) {
            let errorMessage = 'Server error occurred';
            try {
                const errorData = await response.json();
                errorMessage = errorData.error || errorMessage;
            } catch (e) {
                errorMessage = `HTTP ${response.status}: ${response.statusText}`;
            }
            throw new Error(errorMessage);
        }

        const data = await response.json();
        
        if (data.success) {
            // Add message immediately to chat
            const messageElement = createMessageElement({
                id: data.message.id,
                sender_type: 'admin',
                message: data.message.message,
                timestamp: data.message.timestamp,
                created_at: new Date().toISOString()
            });
            
            document.getElementById('chat-messages').appendChild(messageElement);
            scrollToBottom();
            
            // Update last message ID
            if (data.message.id) {
                lastMessageId = Math.max(lastMessageId || 0, data.message.id);
            }
            
        } else {
            throw new Error(data.error || 'Failed to send message');
        }
        
    } catch (error) {
        console.error('Error sending message:', error);
        showNotification('Failed to send message: ' + error.message, 'error');
        
        // Restore the message in input
        input.value = message;
        
    } finally {
        // Re-enable input and button
        input.disabled = false;
        sendBtn.disabled = false;
        sendBtn.innerHTML = originalBtnHTML;
        input.focus();
    }
}

function startChatPolling() {
    if (chatUpdateInterval) {
        clearInterval(chatUpdateInterval);
    }
    
    chatUpdateInterval = setInterval(async () => {
        if (currentChatSessionId) {
            await checkForNewMessages();
            // REMOVED: await checkSessionStatus(); - this was causing the 404 error
        }
    }, 2000);
}

async function checkForNewMessages() {
    if (!currentChatSessionId || !lastMessageId) return;
    
    try {
        const response = await fetch(`/admin/livechat/chat/${currentChatSessionId}/messages?after=${lastMessageId}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        if (response.ok) {
            const data = await response.json();
            
            if (data.success) {
                // Check if session was ended by user through message metadata
                if (data.session_ended || data.session_status === 'ended' || data.session_status === 'resolved') {
                    const systemMessage = createMessageElement({
                        id: Date.now(),
                        sender_type: 'system',
                        message: 'User has ended the chat session.',
                        timestamp: new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}),
                        created_at: new Date().toISOString()
                    });
                    
                    document.getElementById('chat-messages').appendChild(systemMessage);
                    scrollToBottom();
                    
                    disableChatInput('Chat session ended by user');
                    updateConnectionStatus('ended');
                    
                    showNotification('User has ended the chat session.', 'info');
                    
                    if (chatUpdateInterval) {
                        clearInterval(chatUpdateInterval);
                        chatUpdateInterval = null;
                    }
                    
                    return;
                }
                
                // Process new messages
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(message => {
                        if (message.id > lastMessageId && message.sender_type !== 'admin') {
                            const messageElement = createMessageElement(message);
                            document.getElementById('chat-messages').appendChild(messageElement);
                            
                            lastMessageId = Math.max(lastMessageId, message.id);
                            
                            if (message.sender_type === 'user') {
                                showNewMessageNotification();
                            }
                        }
                    });
                    
                    scrollToBottom();
                }
            }
        }
    } catch (error) {
        console.error('Error checking for new messages:', error);
        // Don't show error notifications for polling failures
        console.log('Will retry on next poll cycle...');
    }
}

//async function checkSessionStatus() {
//    if (!currentChatSessionId) return;
//    
//    try {
//        const response = await fetch(`/admin/livechat/chat/${currentChatSessionId}/status`, {
//            method: 'GET',
//            headers: {
//                'Content-Type': 'application/json',
//                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
//                'Accept': 'application/json'
//            }
//        });
//
//        if (response.ok) {
//            const data = await response.json();
//            
//            if (data.success && data.session) {
//                if (data.session.status === 'ended' || data.session.status === 'resolved') {
//                    updateConnectionStatus('ended');
//                    
//                    const input = document.getElementById('admin-message-input');
//                    if (input && !input.disabled) {
//                        disableChatInput('Chat session ended');
//                        
//                        const systemMessage = createMessageElement({
//                            id: Date.now(),
//                            sender_type: 'system',
//                            message: 'Chat session has ended.',
//                            timestamp: new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}),
//                            created_at: new Date().toISOString()
//                        });
//                        
//                        document.getElementById('chat-messages').appendChild(systemMessage);
//                        scrollToBottom();
//                    }
//                    
//                    if (chatUpdateInterval) {
//                        clearInterval(chatUpdateInterval);
//                        chatUpdateInterval = null;
//                    }
//                }
//            }
//        }
//    } catch (error) {
//        console.error('Error checking session status:', error);
//    }
//}

function startRealTimeUpdates() {
    setInterval(() => {
        if (!currentChatSessionId) {
            updateDashboardStats();
        }
    }, 30000);
}

async function updateDashboardStats() {
    try {
        const response = await fetch('/admin/livechat/admin-updates', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            const data = await response.json();
            
            if (data.success) {
                const queueSizeElement = document.querySelector('.text-2xl.font-semibold.text-gray-900');
                if (queueSizeElement && data.queue_size !== undefined) {
                    const currentQueueSize = parseInt(queueSizeElement.textContent);
                    if (data.queue_size !== currentQueueSize) {
                        queueSizeElement.textContent = data.queue_size;
                        
                        if (data.queue_size > currentQueueSize) {
                            showNotification(`New user joined the queue! Queue size: ${data.queue_size}`, 'info');
                        }
                    }
                }
            }
        }
    } catch (error) {
        console.error('Error updating dashboard stats:', error);
    }
}

// Utility functions
function showErrorInChat(errorMessage) {
    const container = document.getElementById('chat-messages');
    container.innerHTML = `
        <div class="flex justify-center">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center max-w-md">
                <i class="fas fa-exclamation-triangle text-red-500 mb-2 text-xl"></i>
                <p class="text-red-700 text-sm mb-3">${errorMessage}</p>
                <button onclick="loadChatMessages()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition-colors">
                    <i class="fas fa-redo mr-1"></i> Retry
                </button>
            </div>
        </div>
    `;
}

function scrollToBottom() {
    const container = document.getElementById('chat-messages');
    container.scrollTop = container.scrollHeight;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showLoading(show) {
    const overlay = document.getElementById('loading-overlay');
    if (show) {
        overlay.classList.remove('hidden');
    } else {
        overlay.classList.add('hidden');
    }
}

function updateStatusIndicator(status) {
    const statusSelect = document.getElementById('agent-status');
    statusSelect.value = status;
    
    statusSelect.style.borderColor = '#10b981';
    setTimeout(() => {
        statusSelect.style.borderColor = '';
    }, 2000);
}

function showNewMessageNotification() {
    const chatHeader = document.querySelector('#chat-modal .bg-gradient-to-r');
    if (chatHeader) {
        chatHeader.style.background = 'linear-gradient(135deg, #059669 0%, #047857 100%)';
        setTimeout(() => {
            chatHeader.style.background = 'linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%)';
        }, 500);
    }
    
    const originalTitle = document.title;
    document.title = '💬 New Message - ' + originalTitle;
    setTimeout(() => {
        document.title = originalTitle;
    }, 3000);
}

function showNotification(message, type = 'info') {
    document.querySelectorAll('.admin-notification').forEach(el => el.remove());
    
    const notification = document.createElement('div');
    notification.className = `admin-notification fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 
        type === 'error' ? 'bg-red-500 text-white' : 
        type === 'warning' ? 'bg-yellow-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    
    const icon = type === 'success' ? 'fa-check-circle' : 
                 type === 'error' ? 'fa-exclamation-circle' : 
                 type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle';
    
    notification.innerHTML = `
        <div class="flex items-center space-x-3 max-w-sm">
            <i class="fas ${icon} flex-shrink-0"></i>
            <span class="text-sm">${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200 flex-shrink-0">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    notification.style.transform = 'translateX(100%)';
    notification.style.transition = 'transform 0.3s ease-out';
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 10);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Handle page unload
window.addEventListener('beforeunload', function(e) {
    if (currentChatSessionId) {
        const input = document.getElementById('admin-message-input');
        if (input && !input.disabled) {
            e.preventDefault();
            e.returnValue = 'You have an active chat session. Are you sure you want to leave?';
            return e.returnValue;
        }
    }
    
    if (chatUpdateInterval) {
        clearInterval(chatUpdateInterval);
    }
    
    if (durationInterval) {
        clearInterval(durationInterval);
    }
});

//newww delete if having problem
// Auto-refresh configuration
const AUTO_REFRESH_INTERVAL = 10000; // 30 seconds (30000 milliseconds)
let autoRefreshTimer = null;
let pageRefreshEnabled = true;

// Initialize auto-refresh when page loads
document.addEventListener('DOMContentLoaded', function() {
    startAutoRefresh();
    console.log('Auto-refresh enabled: Every 10 seconds');
});

function startAutoRefresh() {
    // Clear any existing timer
    if (autoRefreshTimer) {
        clearInterval(autoRefreshTimer);
    }
    
    autoRefreshTimer = setInterval(() => {
        // Only refresh if no chat modal is open and page refresh is enabled
        if (pageRefreshEnabled && !currentChatSessionId && !document.getElementById('chat-modal').classList.contains('hidden') === false) {
            console.log('Auto-refreshing page...');
            
            // Show a subtle loading indicator
            showAutoRefreshIndicator();
            
            // Refresh the page after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else if (currentChatSessionId) {
            console.log('Auto-refresh skipped: Chat session active');
        }
    }, AUTO_REFRESH_INTERVAL);
}

function stopAutoRefresh() {
    if (autoRefreshTimer) {
        clearInterval(autoRefreshTimer);
        autoRefreshTimer = null;
        console.log('Auto-refresh stopped');
    }
}

function showAutoRefreshIndicator() {
    // Create a small loading indicator
    const indicator = document.createElement('div');
    indicator.id = 'auto-refresh-indicator';
    indicator.className = 'fixed top-4 right-4 bg-blue-500 text-white px-3 py-2 rounded-lg shadow-lg z-50 flex items-center space-x-2';
    indicator.innerHTML = `
        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
        <span class="text-sm">Auto-refreshing...</span>
    `;
    
    // Remove any existing indicator
    const existingIndicator = document.getElementById('auto-refresh-indicator');
    if (existingIndicator) {
        existingIndicator.remove();
    }
    
    document.body.appendChild(indicator);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (indicator.parentElement) {
            indicator.remove();
        }
    }, 3000);
}

// Disable auto-refresh when chat modal is opened
function openChat(sessionId) {
    console.log('Opening chat for session:', sessionId);
    
    // Disable page refresh while chat is active
    pageRefreshEnabled = false;
    
    // Your existing openChat code here...
    currentChatSessionId = sessionId;
    lastMessageId = null;
    sessionStartTime = new Date();
    
    const sessionItem = document.querySelector(`[data-session-id="${sessionId}"]`);
    if (sessionItem) {
        const userName = sessionItem.querySelector('.user-name')?.textContent?.trim() || 'User';
        const userEmail = sessionItem.querySelector('.user-email')?.textContent?.trim() || '';
        
        document.getElementById('chat-user-name').textContent = userName;
        document.getElementById('chat-user-email').textContent = userEmail;
        document.getElementById('session-id').textContent = sessionId.substring(0, 8) + '...';
    }
    
    document.getElementById('chat-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    updateConnectionStatus('connected');
    enableChatInput();
    startDurationTimer();
    
    document.getElementById('chat-messages').innerHTML = `
        <div class="flex justify-center">
            <div class="bg-white rounded-lg px-4 py-3 text-sm text-gray-600 shadow-sm border">
                <div class="flex items-center space-x-2">
                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                    <span>Loading messages...</span>
                </div>
            </div>
        </div>
    `;
    
    loadChatMessages();
    startChatPolling();
    
    setTimeout(() => {
        document.getElementById('admin-message-input').focus();
    }, 100);
}

// Re-enable auto-refresh when chat modal is closed
function closeChat() {
    // Check if there's an active session
    if (currentChatSessionId) {
        const input = document.getElementById('admin-message-input');
        if (input && !input.disabled) {
            const shouldClose = confirm(
                'You have an active chat session. Closing this window will not end the session for the user. Do you want to continue?'
            );
            
            if (!shouldClose) {
                return;
            }
        }
    }
    
    document.getElementById('chat-modal').classList.add('hidden');
    document.body.style.overflow = '';
    
    currentChatSessionId = null;
    lastMessageId = null;
    sessionStartTime = null;
    
    // Re-enable page refresh
    pageRefreshEnabled = true;
    
    // Stop timers
    if (chatUpdateInterval) {
        clearInterval(chatUpdateInterval);
        chatUpdateInterval = null;
    }
    
    if (durationInterval) {
        clearInterval(durationInterval);
        durationInterval = null;
    }
    
    console.log('Chat closed - Auto-refresh re-enabled');
}

// Stop auto-refresh when page is about to unload
window.addEventListener('beforeunload', function(e) {
    stopAutoRefresh();
    
    if (currentChatSessionId) {
        const input = document.getElementById('admin-message-input');
        if (input && !input.disabled) {
            e.preventDefault();
            e.returnValue = 'You have an active chat session. Are you sure you want to leave?';
            return e.returnValue;
        }
    }
    
    if (chatUpdateInterval) {
        clearInterval(chatUpdateInterval);
    }
    
    if (durationInterval) {
        clearInterval(durationInterval);
    }
});
</script>

@endsection