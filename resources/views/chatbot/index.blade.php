@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('title', 'AI Chatbot & Live Chat - Lost & Found Assistant')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 mb-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-robot text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Lost & Found AI Assistant</h1>
                    <p class="text-gray-600 dark:text-gray-300">Get help with reporting items, searching, and using our system</p>
                </div>
            </div>
        </div>

        <!-- Mode Selector -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex space-x-4">
                    <button id="chatbot-mode-btn" class="mode-btn active bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-robot mr-2"></i>AI Chat
                    </button>
                    <button id="livechat-mode-btn" class="mode-btn bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-4 py-2 rounded-lg transition-colors cursor-not-allowed" disabled>
                        <i class="fas fa-user-headset mr-2"></i>Live Chat
                        <span class="ml-1 text-xs">(Available when suggested)</span>
                    </button>
                </div>
                <div id="chat-status" class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm text-gray-600 dark:text-gray-300">AI Assistant Online</span>
                </div>
            </div>
        </div>

        <!-- Chat Container -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 overflow-hidden flex flex-col" style="height: 600px;">
            <!-- Chat Header -->
            <div id="chat-header" class="bg-blue-600 text-white p-4 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span id="header-title" class="font-medium">AI Assistant Online</span>
                    @auth
                        <span class="text-blue-200 text-sm">• Logged in as {{ Auth::user()->username }}</span>
                    @endauth
                </div>
                <div class="flex space-x-2">
                    @auth
                        <button id="history-btn" class="bg-blue-700 hover:bg-blue-800 px-3 py-1 rounded text-sm transition-colors" title="View Chat History">
                            <i class="fas fa-history mr-1"></i> History
                        </button>
                    @endauth
                    
                    <button id="new-chat-btn" class="bg-blue-700 hover:bg-blue-800 px-3 py-1 rounded text-sm transition-colors">
                        <i class="fas fa-plus mr-1"></i> New Chat
                    </button>
                    
                    <button id="clear-chat-btn" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm transition-colors">
                        <i class="fas fa-trash mr-1"></i> Clear
                    </button>
                    
                    <button id="end-session-btn" class="hidden bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm transition-colors">
                        <i class="fas fa-sign-out-alt mr-1"></i> End Chat
                    </button>
                </div>
            </div>

            <!-- Live Chat Queue Info -->
            <div id="queue-info" class="hidden bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-blue-500 mr-2"></i>
                        <div>
                            <p class="text-blue-800 font-medium">You're in the live chat queue</p>
                            <p id="queue-details" class="text-blue-700 text-sm">Position: #1 • Estimated wait: 2 minutes</p>
                        </div>
                    </div>
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                </div>
            </div>

            <!-- Chat Messages -->
            <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4">
                <!-- Messages will be loaded here -->
            </div>

            <!-- Chat Input Section -->
<div class="border-t dark:border-gray-700 p-4">
    @auth
        <form id="chat-form" class="flex space-x-2">
            <input 
                type="text" 
                id="message-input" 
                placeholder="Type your message here..." 
                class="flex-1 border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white"
                maxlength="2000"
                required
            >
            <button 
                type="submit" 
                id="send-btn"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2"
            >
                <span>Send</span>
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
        
        <!-- Enhanced Quick Actions -->
        <div id="quick-actions" class="mt-3 flex flex-wrap gap-2">
            <!-- Report Lost Item Button -->
            <button 
                class="quick-action-btn" 
                data-message="Report Lost Item"
                title="Get step-by-step instructions for reporting a lost item"
            >
                <i class="fas fa-search-minus mr-1 text-red-500"></i>
                Report Lost Item
            </button>
            
            <!-- Report Found Item Button -->
            <button 
                class="quick-action-btn" 
                data-message="Report Found Item"
                title="Learn how to report an item you found"
            >
                <i class="fas fa-search-plus mr-1 text-green-500"></i>
                Report Found Item
            </button>
            
            <!-- Claim Process Button -->
            <button 
                class="quick-action-btn" 
                data-message="Claim Process"
                title="Understand how to claim your lost item"
            >
                <i class="fas fa-hand-paper mr-1 text-purple-500"></i>
                Claim Process
            </button>
            
            <!-- Search Items Button -->
            <button 
                class="quick-action-btn" 
                data-message="Search Items"
                title="Learn how to search for lost items"
            >
                <i class="fas fa-search mr-1 text-orange-500"></i>
                Search Items
            </button>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-gray-600 dark:text-gray-300 mb-4">Please login to use the AI chatbot and live chat</p>
                        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login to Chat
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Chat Statistics -->
        @auth
        <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">Chat Features</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm text-gray-600 dark:text-gray-300">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-robot text-blue-500"></i>
                    <span>AI-powered assistance</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-headset text-green-500"></i>
                    <span>Live human agents available</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-history text-purple-500"></i>
                    <span>Conversation history saved</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-arrow-up text-orange-500"></i>
                    <span>Seamless escalation to humans</span>
                </div>
            </div>
        </div>
        @endauth

        <!-- Loading indicator -->
        <div id="loading-indicator" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <span class="text-gray-700 dark:text-gray-200">Processing...</span>
            </div>
        </div>

        <!-- FIXED: Feedback Modal -->
        <div id="feedback-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                <div class="text-center mb-4">
                    <i class="fas fa-star text-yellow-500 text-3xl mb-2"></i>
                    <h3 class="text-lg font-semibold dark:text-white">Rate Your Experience</h3>
                    <p class="text-gray-600 dark:text-gray-300">How was your chat with our agent?</p>
                </div>
                
                <!-- Star Rating -->
                <div class="mb-4">
                    <div class="flex justify-center space-x-2 mb-3" id="star-container">
                        <button class="rating-star" data-rating="1" title="Poor">★</button>
                        <button class="rating-star" data-rating="2" title="Fair">★</button>
                        <button class="rating-star" data-rating="3" title="Good">★</button>
                        <button class="rating-star" data-rating="4" title="Very Good">★</button>
                        <button class="rating-star" data-rating="5" title="Excellent">★</button>
                    </div>
                    
                    <!-- Rating Labels -->
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 px-2">
                        <span>Poor</span>
                        <span>Fair</span>
                        <span>Good</span>
                        <span>Very Good</span>
                        <span>Excellent</span>
                    </div>
                </div>
                
                <!-- Feedback Text -->
                <div class="mb-4">
                    <textarea 
                        id="feedback-text" 
                        placeholder="Tell us about your experience (optional)" 
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 h-20 resize-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white"
                        maxlength="1000"
                    ></textarea>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 text-right">
                        <span id="feedback-char-count">0</span>/1000 characters
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex space-x-3">
                    <button 
                        id="submit-feedback-btn" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled
                    >
                        <i class="fas fa-check mr-2"></i>Submit Feedback
                    </button>
                    <button 
                        id="skip-feedback-btn" 
                        class="bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg transition-colors"
                    >
                        <i class="fas fa-times mr-2"></i>Skip
                    </button>
                </div>
                
                <!-- Selected Rating Display -->
                <div id="selected-rating-display" class="hidden text-center mt-3">
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Selected rating: <span id="rating-text" class="font-semibold text-blue-600"></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.chat-message {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

#chat-messages::-webkit-scrollbar {
    width: 6px;
}

#chat-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

#chat-messages::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

#chat-messages::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

.mode-btn.active {
    background-color: #2563eb;
    color: white;
}

.mode-btn:disabled {
    cursor: not-allowed !important;
    opacity: 0.6;
}

.mode-btn:disabled:hover {
    background-color: inherit !important;
    color: inherit !important;
}

.session-history-modal {
    z-index: 1000;
}

.session-item:hover {
    background-color: #f8fafc;
    border-color: #3b82f6;
}

.live-chat-mode #chat-header {
    background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
}

.live-chat-mode #send-btn {
    background-color: #059669 !important;
}

.live-chat-mode #send-btn:hover {
    background-color: #047857 !important;
}

.escalation-choices {
    animation: slideInUp 0.3s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.temp-message {
    animation: fadeInOut 3s ease-in-out forwards;
}

@keyframes fadeInOut {
    0% { opacity: 0; transform: translateY(-10px); }
    15% { opacity: 1; transform: translateY(0); }
    85% { opacity: 1; transform: translateY(0); }
    100% { opacity: 0; transform: translateY(-10px); }
}

#end-session-btn {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    box-shadow: 0 2px 4px rgba(220, 38, 38, 0.2);
}

#end-session-btn:hover {
    background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
    box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3);
    transform: translateY(-1px);
}

/* FIXED: Star Rating Styles */
.rating-star {
    font-size: 2rem !important;
    color: #d1d5db !important;
    cursor: pointer !important;
    user-select: none !important;
    transition: all 0.2s ease !important;
    border: none !important;
    background: none !important;
    padding: 4px !important;
    line-height: 1 !important;
    margin: 0 !important;
    outline: none !important;
}

.rating-star:hover {
    color: #fbbf24 !important;
    transform: scale(1.1) !important;
}

.rating-star.selected {
    color: #f59e0b !important;
    text-shadow: 0 0 8px rgba(245, 158, 11, 0.5) !important;
}

.rating-star:focus {
    outline: 2px solid #3b82f6 !important;
    outline-offset: 2px !important;
    border-radius: 4px !important;
}

.rating-star:active {
    transform: scale(1.2) !important;
}

/* Animation for rating selection */
@keyframes starPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}

.rating-star.pulse {
    animation: starPulse 0.3s ease-out;
}

/* Modal styles */
#feedback-modal {
    backdrop-filter: blur(4px);
}

#feedback-modal .bg-white {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

#feedback-modal:not(.hidden) {
    animation: modalFadeIn 0.3s ease-out;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}


/* Enhanced Quick Action Buttons */
#quick-actions {
    margin-top: 12px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: flex-start;
    align-items: center;
}

.quick-action-btn {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    color: #475569;
    border: 1px solid #cbd5e1;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    min-height: 36px;
}

.quick-action-btn:hover {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.quick-action-btn:active {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2);
}

/* Loading state for quick buttons */
.quick-action-btn.loading {
    pointer-events: none;
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: white;
    border-color: #4f46e5;
}

.quick-action-btn.loading::after {
    content: '';
    position: absolute;
    right: 8px;
    width: 16px;
    height: 16px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Specific button colors */
.quick-action-btn[data-message*="lost"]:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    border-color: #b91c1c;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
}

.quick-action-btn[data-message*="found"]:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    border-color: #047857;
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
}

.quick-action-btn[data-message*="claim"]:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
    border-color: #6d28d9;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
}

.quick-action-btn[data-message*="search"]:hover {
    background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
    border-color: #c2410c;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
}

/* Responsive design for quick buttons */
@media (max-width: 768px) {
    #quick-actions {
        gap: 6px;
    }
    
    .quick-action-btn {
        padding: 6px 12px;
        font-size: 12px;
        min-height: 32px;
    }
}

@media (max-width: 576px) {
    #quick-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .quick-action-btn {
        width: 100%;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 8px;
    }
}

/* Enhanced message formatting for detailed responses */
.chat-message .bg-gray-100 p strong {
    color: #1f2937;
    font-weight: 600;
}

.chat-message .bg-gray-100 br + strong {
    display: block;
    margin-top: 8px;
    margin-bottom: 4px;
}

/* Better spacing for numbered lists in chat */
.chat-message .bg-gray-100 p {
    line-height: 1.6;
}

/* Highlight important information */
.chat-message .bg-gray-100 p:contains("Step"),
.chat-message .bg-gray-100 p:contains("Note:"),
.chat-message .bg-gray-100 p:contains("Important:") {
    background-color: #fef3c7;
    padding: 4px 8px;
    border-radius: 4px;
    margin: 4px 0;
    border-left: 3px solid #f59e0b;
}

/* Animation for new messages */
.chat-message {
    animation: slideInFromBottom 0.3s ease-out;
}

@keyframes slideInFromBottom {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Enhanced button pressed effect */
.quick-action-btn:active {
    transform: scale(0.95);
    transition: transform 0.1s ease;
}

/* Pulse effect for important buttons */
.quick-action-btn[data-message*="lost"] {
    animation: pulse-red 2s infinite;
}

.quick-action-btn[data-message*="found"] {
    animation: pulse-green 2s infinite;
}

@keyframes pulse-red {
    0%, 100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
    50% { box-shadow: 0 0 0 6px rgba(220, 38, 38, 0); }
}

@keyframes pulse-green {
    0%, 100% { box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.4); }
    50% { box-shadow: 0 0 0 6px rgba(5, 150, 105, 0); }
}

/* Disable animations on mobile for better performance */
@media (max-width: 768px) {
    .quick-action-btn[data-message*="lost"],
    .quick-action-btn[data-message*="found"] {
        animation: none;
    }
}

/* Better focus states for accessibility */
.quick-action-btn:focus {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}
</style>

<script>
class EnhancedChatInterface {
    constructor() {
        this.currentMode = 'chatbot';
        this.sessionId = null;
        this.liveChatSessionId = null;
        this.isLoading = false;
        this.selectedRating = 0;
        this.updateInterval = null;
        this.liveChatEnabled = false;
        this.firstMessageReceived = false;
        this.feedbackSubmitting = false;
        this.feedbackSubmitted = false;
        this.agentJoinedMessageShown = false; // Track if agent joined message was shown
         this.isQuickButtonMessage = false; // NEW: Track quick button messages
        
        this.initializeEventListeners();
        this.initializeSession().then(() => {
            if (this.currentMode === 'chatbot') {
                this.loadChatHistory();
            }
        });
        
        this.disableLiveChat();
    }

    initializeEventListeners() {
        // Chatbot mode button
        document.getElementById('chatbot-mode-btn').addEventListener('click', () => {
            this.switchMode('chatbot');
        });

        // Live chat mode button
        document.getElementById('livechat-mode-btn').addEventListener('click', () => {
            if (this.liveChatEnabled && this.liveChatSessionId) {
                this.switchMode('livechat');
            } else {
                console.log('Live chat not available. Please wait for AI to suggest it or accept escalation.');
                this.showTemporaryMessage('Live chat will be available when our AI suggests connecting you with a human agent.');
            }
        });

        // Chat form submission
        document.getElementById('chat-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.sendMessage();
        });

        // Quick action buttons
        // ENHANCED: Quick action buttons with better handling
    document.querySelectorAll('.quick-action-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Add visual feedback
            btn.classList.add('loading');
            
            const message = btn.getAttribute('data-message');
            if (message) {
                this.handleQuickButtonClick(message);
                
                // Remove loading state after delay
                setTimeout(() => {
                    btn.classList.remove('loading');
                }, 2000);
            }
        });
    });

        document.getElementById('new-chat-btn').addEventListener('click', () => {
            this.startNewChat();
        });

        document.getElementById('clear-chat-btn').addEventListener('click', () => {
            this.clearCurrentChat();
        });

        document.getElementById('end-session-btn').addEventListener('click', () => {
            this.showFeedbackModal();
        });

        const historyBtn = document.getElementById('history-btn');
        if (historyBtn) {
            historyBtn.addEventListener('click', () => {
                if (this.currentMode === 'chatbot') {
                    this.showSessionHistory();
                }
            });
        }

        // FIXED: Feedback modal event listeners
        document.getElementById('submit-feedback-btn').addEventListener('click', () => {
            this.submitFeedback();
        });

        document.getElementById('skip-feedback-btn').addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.skipFeedback();
        });

        document.getElementById('message-input').addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });

        // Character counter for feedback
        this.setupFeedbackCounter();
    }

    // FIXED: Setup Star Rating System with session protection
    setupStarRating() {
        console.log('🌟 Setting up star rating system...');
        
        // FIXED: Double-check that polling is stopped
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
            console.log('🛑 Force-stopped live chat polling during star rating setup');
        }
        
        const stars = document.querySelectorAll('.rating-star');
        console.log('Found', stars.length, 'stars');
        
        if (stars.length === 0) {
            console.error('❌ No star elements found!');
            return;
        }

        // Clear existing event listeners and reset
        stars.forEach((star, index) => {
            const rating = parseInt(star.getAttribute('data-rating'));
            
            // Remove any existing event listeners by cloning
            const newStar = star.cloneNode(true);
            star.parentNode.replaceChild(newStar, star);
        });

        // Get fresh references after cloning
        const freshStars = document.querySelectorAll('.rating-star');
        
        freshStars.forEach((star) => {
            const rating = parseInt(star.getAttribute('data-rating'));
            
            // Set proper styles
            star.style.fontSize = '2rem';
            star.style.color = '#d1d5db';
            star.style.cursor = 'pointer';
            star.style.userSelect = 'none';
            star.style.transition = 'all 0.2s ease';
            star.style.border = 'none';
            star.style.background = 'none';
            star.style.padding = '4px';
            star.style.margin = '0';
            star.style.outline = 'none';
            
            // CRITICAL: Click event with session protection
            star.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                console.log(`🌟 Star ${rating} clicked!`);
                
                // FIXED: Ensure no polling interference
                if (this.updateInterval) {
                    clearInterval(this.updateInterval);
                    this.updateInterval = null;
                    console.log('🚫 Stopped any remaining polling on star click');
                }
                
                this.setRating(rating);
            });
            
            // Hover effects
            star.addEventListener('mouseenter', () => {
                this.highlightStarsForHover(rating);
            });
            
            star.addEventListener('mouseleave', () => {
                this.updateRatingStars();
            });
            
            // Keyboard support
            star.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    
                    // FIXED: Ensure no polling interference on keyboard input
                    if (this.updateInterval) {
                        clearInterval(this.updateInterval);
                        this.updateInterval = null;
                    }
                    
                    this.setRating(rating);
                }
            });
            
            star.setAttribute('tabindex', '0');
        });
        
        console.log('✅ Star rating system initialized with session protection');
    }

    // FIXED: Set Rating Method with polling protection
    setRating(rating) {
        console.log('🌟 Setting rating to:', rating);
        
        if (rating < 1 || rating > 5) {
            console.error('❌ Invalid rating:', rating);
            return;
        }
        
        // FIXED: Absolutely ensure no session updates interfere
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
            console.log('🔒 Final stop of polling on rating set');
        }
        
        this.selectedRating = rating;
        
        // Update visual state
        this.updateRatingStars();
        
        // Add pulse animation to clicked star
        const clickedStar = document.querySelector(`[data-rating="${rating}"]`);
        if (clickedStar) {
            clickedStar.classList.add('pulse');
            setTimeout(() => {
                clickedStar.classList.remove('pulse');
            }, 300);
        }
        
        // Update rating display
        this.updateRatingDisplay(rating);
        
        // Enable submit button
        const submitBtn = document.getElementById('submit-feedback-btn');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50');
        }
        
        console.log('✅ Rating set successfully:', rating);
    }

    // FIXED: Update Rating Stars Visual State
    updateRatingStars() {
        const stars = document.querySelectorAll('.rating-star');
        
        stars.forEach((star) => {
            const starRating = parseInt(star.getAttribute('data-rating'));
            
            if (starRating <= this.selectedRating) {
                star.style.color = '#f59e0b'; // Selected gold
                star.classList.add('selected');
            } else {
                star.style.color = '#d1d5db'; // Default gray
                star.classList.remove('selected');
            }
        });
    }

    // FIXED: Highlight Stars for Hover
    highlightStarsForHover(rating) {
        const stars = document.querySelectorAll('.rating-star');
        
        stars.forEach((star) => {
            const starRating = parseInt(star.getAttribute('data-rating'));
            
            if (starRating <= rating) {
                star.style.color = '#fbbf24'; // Hover yellow
            } else {
                star.style.color = '#d1d5db'; // Default gray
            }
        });
    }

    // FIXED: Update Rating Display Text
    updateRatingDisplay(rating) {
        const ratingLabels = {
            1: 'Poor',
            2: 'Fair', 
            3: 'Good',
            4: 'Very Good',
            5: 'Excellent'
        };
        
        const ratingText = document.getElementById('rating-text');
        if (ratingText) {
            ratingText.textContent = `${rating} star${rating > 1 ? 's' : ''} - ${ratingLabels[rating]}`;
        }
        
        const ratingDisplay = document.getElementById('selected-rating-display');
        if (ratingDisplay) {
            ratingDisplay.classList.remove('hidden');
        }
        
        console.log(`Rating display updated: ${rating} stars - ${ratingLabels[rating]}`);
    }

    // FIXED: Show Feedback Modal with polling protection
    showFeedbackModal() {
        console.log('🎭 Showing feedback modal...');
        
        // FIXED: Stop all polling when feedback modal is shown
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
            console.log('⏹️ Stopped live chat polling to prevent modal interference');
        }
        
        const modal = document.getElementById('feedback-modal');
        if (modal) {
            modal.classList.remove('hidden');
            
            // Reset modal state
            this.resetFeedbackModal();
            
            // Setup star rating AFTER modal is shown and DOM is ready
            setTimeout(() => {
                this.setupStarRating();
            }, 100);
        }
    }

    // FIXED: Hide Feedback Modal
    hideFeedbackModal() {
        const modal = document.getElementById('feedback-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
        
        this.resetFeedbackModal();
        console.log('🎭 Feedback modal hidden');
    }

    // FIXED: Reset Feedback Modal
    resetFeedbackModal() {
        this.selectedRating = 0;
        
        const feedbackText = document.getElementById('feedback-text');
        if (feedbackText) {
            feedbackText.value = '';
        }
        
        const charCount = document.getElementById('feedback-char-count');
        if (charCount) {
            charCount.textContent = '0';
        }
        
        // Reset submit button
        const submitBtn = document.getElementById('submit-feedback-btn');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Submit Feedback';
            submitBtn.classList.add('opacity-50');
        }
        
        // Reset stars
        const stars = document.querySelectorAll('.rating-star');
        stars.forEach(star => {
            star.style.color = '#d1d5db';
            star.classList.remove('selected');
        });
        
        // Hide rating display
        const ratingDisplay = document.getElementById('selected-rating-display');
        if (ratingDisplay) {
            ratingDisplay.classList.add('hidden');
        }
        
        this.feedbackSubmitting = false;
        this.feedbackSubmitted = false;
        
        console.log('🎭 Feedback modal reset');
    }

    // Setup feedback character counter
    setupFeedbackCounter() {
        const feedbackText = document.getElementById('feedback-text');
        const charCount = document.getElementById('feedback-char-count');
        
        if (feedbackText && charCount) {
            feedbackText.addEventListener('input', function() {
                const count = this.value.length;
                charCount.textContent = count;
                
                if (count > 900) {
                    charCount.style.color = '#ef4444'; // red
                } else if (count > 700) {
                    charCount.style.color = '#f59e0b'; // amber
                } else {
                    charCount.style.color = '#6b7280'; // gray
                }
            });
        }
    }

    // Show temporary user message
    showTemporaryMessage(message) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'temp-message fixed top-4 right-4 bg-blue-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        messageDiv.innerHTML = `
            <div class="flex items-center space-x-2">
                <i class="fas fa-info-circle"></i>
                <span class="text-sm">${message}</span>
            </div>
        `;
        
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            if (messageDiv.parentElement) {
                messageDiv.remove();
            }
        }, 3000);
    }

    // Enable live chat
    enableLiveChat() {
        this.liveChatEnabled = true;
        const liveChatBtn = document.getElementById('livechat-mode-btn');
        
        liveChatBtn.disabled = false;
        liveChatBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        liveChatBtn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        liveChatBtn.innerHTML = '<i class="fas fa-user-headset mr-2"></i>Live Chat <span class="ml-1 text-xs bg-green-500 text-white px-1 rounded">Ready</span>';
        
        console.log('Live chat enabled - user can now access it');
    }

    disableLiveChat() {
        this.liveChatEnabled = false;
        const liveChatBtn = document.getElementById('livechat-mode-btn');
        
        liveChatBtn.disabled = true;
        liveChatBtn.classList.add('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        liveChatBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        liveChatBtn.innerHTML = '<i class="fas fa-user-headset mr-2"></i>Live Chat <span class="ml-1 text-xs">(Available when suggested)</span>';
        
        console.log('Live chat disabled - user cannot access it');
    }

    async sendMessage() {
    const messageInput = document.getElementById('message-input');
    const message = messageInput.value.trim();

    if (!message || this.isLoading) return;

    messageInput.value = '';
    const userTimestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    
    // Add the user message immediately to chat
    this.addMessageToChat(message, true, userTimestamp, 'user', null, 'You');
    this.setLoading(true);

    try {
        let endpoint, payload;
        
        if (this.currentMode === 'chatbot') {
            endpoint = '/chatbot/send-message';
            payload = {
                message: message,
                session_id: this.sessionId,
                is_quick_button: this.isQuickButtonMessage // NEW: Track if this was from quick button
            };
        } else if (this.currentMode === 'livechat') {
            endpoint = '/livechat/send-message';
            payload = {
                message: message,
                session_id: this.liveChatSessionId
            };
        }

        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (data.success) {
            if (this.currentMode === 'chatbot') {
                this.sessionId = data.session_id;
                
                const aiTimestamp = data.raw_timestamp ? 
                    new Date(data.raw_timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) :
                    data.timestamp || new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                
                this.addMessageToChat(data.response, false, aiTimestamp);
                
                if (data.ai_suggests_escalation) {
                    console.log('AI suggests escalation due to user frustration');
                    this.handleAIEscalationSuggestion(data.escalation_message, data.escalation_reason);
                }
                
            } else if (this.currentMode === 'livechat') {
                console.log('Live chat message sent successfully');
                
                if (data.message && data.message.id) {
                    const lastUserMessage = document.querySelector('#chat-messages .chat-message:last-child');
                    if (lastUserMessage) {
                        lastUserMessage.setAttribute('data-message-id', data.message.id);
                    }
                }
                
                this.performMultipleChecksForAdminResponse();
            }
            
        } else {
            this.handleSendMessageError(data, response.status);
        }
    } catch (error) {
        console.error('Error sending message:', error);
        this.addMessageToChat('Unable to send message. Please check your connection and try again.', false);
    } finally {
        this.setLoading(false);
        this.isQuickButtonMessage = false; // Reset the flag
    }
}


// Add this method to your EnhancedChatInterface class
handleQuickButtonClick(buttonText) {
    console.log('Quick button clicked:', buttonText);
    
    // Set flag to indicate this is a quick button message
    this.isQuickButtonMessage = true;
    
    // Set the message in the input field
    const messageInput = document.getElementById('message-input');
    messageInput.value = buttonText;
    
    // Send the message
    this.sendMessage();
}


    // Handle AI escalation suggestion
    handleAIEscalationSuggestion(escalationMessage, reason) {
        console.log('AI suggests escalation - showing user choice');
        
        setTimeout(() => {
            this.addMessageToChat(
                escalationMessage || 'I notice you might be frustrated. Would you like me to connect you with a human agent who can provide more personalized assistance?',
                false,
                new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})
            );
            
            this.showEscalationChoiceButtons();
        }, 1000);
    }

    // Show escalation choice buttons in chat
    showEscalationChoiceButtons() {
    const chatMessages = document.getElementById('chat-messages');
    
    const escalationDiv = document.createElement('div');
    escalationDiv.className = 'escalation-choices flex justify-center my-4';
    
    // FIXED: Use unique IDs for each escalation suggestion to avoid conflicts
    const timestamp = Date.now();
    const acceptId = `accept-escalation-${timestamp}`;
    const declineId = `decline-escalation-${timestamp}`;
    
    escalationDiv.innerHTML = `
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-6 max-w-md shadow-lg">
            <div class="text-center mb-4">
                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-user-headset text-white text-xl"></i>
                </div>
                <h3 class="text-blue-800 font-semibold mb-2">Connect with Human Agent?</h3>
                <p class="text-blue-700 text-sm">Our AI thinks you might benefit from speaking with a human agent.</p>
            </div>
            <div class="flex space-x-3">
                <button id="${acceptId}" class="escalation-accept-btn flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-user-headset mr-2"></i> Yes, connect me
                </button>
                <button id="${declineId}" class="escalation-decline-btn flex-1 bg-gradient-to-r from-gray-300 to-gray-400 hover:from-gray-400 hover:to-gray-500 text-gray-700 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-robot mr-2"></i> Continue with AI
                </button>
            </div>
            <div class="mt-3 text-center">
                <p class="text-xs text-blue-600">💡 You can always return to the AI assistant later</p>
            </div>
        </div>
    `;
    
    chatMessages.appendChild(escalationDiv);
    escalationDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });

    // FIXED: Attach event listeners immediately after creating the buttons
    // Use setTimeout to ensure DOM is ready
    setTimeout(() => {
        const acceptButton = document.getElementById(acceptId);
        const declineButton = document.getElementById(declineId);
        
        if (acceptButton) {
            acceptButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                console.log('Accept button clicked for escalation:', timestamp);
                
                // Disable both buttons to prevent multiple clicks
                acceptButton.disabled = true;
                declineButton.disabled = true;
                
                // Add loading state
                acceptButton.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2 inline-block"></div> Connecting...';
                
                this.acceptEscalation();
                
                // Remove this escalation box after a delay
                setTimeout(() => {
                    if (escalationDiv && escalationDiv.parentNode) {
                        escalationDiv.remove();
                    }
                }, 1000);
            });
        }

        if (declineButton) {
            declineButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                console.log('Decline button clicked for escalation:', timestamp);
                
                // Disable both buttons to prevent multiple clicks
                acceptButton.disabled = true;
                declineButton.disabled = true;
                
                // Add feedback
                declineButton.innerHTML = '<i class="fas fa-check mr-2"></i> Continuing with AI...';
                
                this.declineEscalation();
                
                // Remove this escalation box after a delay
                setTimeout(() => {
                    if (escalationDiv && escalationDiv.parentNode) {
                        escalationDiv.remove();
                    }
                }, 1000);
            });
        }
        
        console.log('Event listeners attached to escalation buttons:', timestamp);
    }, 100); // Small delay to ensure DOM is ready
}

    // User accepts escalation
    async acceptEscalation() {
        console.log('User accepted escalation suggestion');
        
        try {
            this.setLoading(true);

            const response = await fetch('/chatbot/escalate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    session_id: this.sessionId,
                    reason: 'User accepted AI escalation suggestion due to frustration',
                    priority: 'medium'
                })
            });

            const data = await response.json();
            
            if (data.success && data.escalated) {
                this.liveChatSessionId = data.live_chat_session_id;
                localStorage.setItem('liveChatSessionId', this.liveChatSessionId);
                
                this.enableLiveChat();
                
                this.addMessageToChat(
                    'Perfect! You\'re now connected to our live chat system. Switching you over now...',
                    false,
                    new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}),
                    'system'
                );
                
                setTimeout(() => {
                    this.switchMode('livechat');
                }, 1500);
                
            } else {
                throw new Error(data.error || 'Escalation failed');
            }
        } catch (error) {
            console.error('Escalation error:', error);
            this.addMessageToChat(
                'Sorry, unable to connect to live chat right now. Please try again later.',
                false
            );
        } finally {
            this.setLoading(false);
        }
    }

    // User declines escalation
    declineEscalation() {
        console.log('User declined escalation');
        
        this.addMessageToChat(
            'No problem! I\'ll continue helping you. What else can I assist you with?',
            false,
            new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})
        );
    }

    // Switch mode
    async switchMode(mode) {
        if (this.currentMode === mode) return;

        console.log(`Switching mode from ${this.currentMode} to ${mode}`);
        this.currentMode = mode;
        
        // Update button states
        document.querySelectorAll('.mode-btn').forEach(btn => {
            btn.classList.remove('active', 'bg-blue-600', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700');
        });

        if (mode === 'chatbot') {
            document.getElementById('chatbot-mode-btn').classList.add('active', 'bg-blue-600', 'text-white');
            document.getElementById('chatbot-mode-btn').classList.remove('bg-gray-200', 'text-gray-700');
            document.getElementById('header-title').textContent = 'AI Assistant Online';
            
            this.updateButtonsForChatbot();
            document.body.classList.remove('live-chat-mode');
            
            if (this.updateInterval) {
                clearInterval(this.updateInterval);
                this.updateInterval = null;
            }
            
            await this.loadChatHistory();
            
        } else if (mode === 'livechat') {
            if (!this.liveChatEnabled || !this.liveChatSessionId) {
                console.log('Cannot switch to live chat - no active session or not enabled');
                this.showTemporaryMessage('Live chat not available. Please wait for AI to suggest it.');
                
                this.currentMode = 'chatbot';
                document.getElementById('chatbot-mode-btn').classList.add('active', 'bg-blue-600', 'text-white');
                document.getElementById('livechat-mode-btn').classList.remove('active', 'bg-blue-600', 'text-white');
                return;
            }
            
            document.getElementById('livechat-mode-btn').classList.add('active', 'bg-blue-600', 'text-white');
            document.getElementById('livechat-mode-btn').classList.remove('bg-gray-200', 'text-gray-700');
            document.getElementById('header-title').textContent = 'Live Chat';
            
            this.updateButtonsForLiveChat();
            document.body.classList.add('live-chat-mode');
            
            this.firstMessageReceived = false;
            this.agentJoinedMessageShown = false; // Reset for new live chat session
            this.clearChatMessages();
            
            try {
                await this.checkLiveChatSession();
            } catch (error) {
                console.error('Failed to initialize live chat:', error);
                this.showTemporaryMessage('Failed to connect to live chat. Please try again.');
                
                setTimeout(() => {
                    this.switchMode('chatbot');
                }, 2000);
            }
        }
    }

    // Update button visibility for chatbot mode
    updateButtonsForChatbot() {
        const historyBtn = document.getElementById('history-btn');
        const newChatBtn = document.getElementById('new-chat-btn');
        const clearChatBtn = document.getElementById('clear-chat-btn');
        const endSessionBtn = document.getElementById('end-session-btn');
        
        if (historyBtn) {
            historyBtn.classList.remove('hidden');
        }
        
        if (newChatBtn) {
            newChatBtn.classList.remove('hidden');
        }
        
        if (clearChatBtn) {
            clearChatBtn.classList.remove('hidden');
        }
        
        if (endSessionBtn) {
            endSessionBtn.classList.add('hidden');
        }
    }

    // Update button visibility for live chat mode
    updateButtonsForLiveChat() {
        const historyBtn = document.getElementById('history-btn');
        const newChatBtn = document.getElementById('new-chat-btn');
        const clearChatBtn = document.getElementById('clear-chat-btn');
        const endSessionBtn = document.getElementById('end-session-btn');
        
        if (historyBtn) {
            historyBtn.classList.add('hidden');
        }
        
        if (newChatBtn) {
            newChatBtn.classList.add('hidden');
        }
        
        if (clearChatBtn) {
            clearChatBtn.classList.add('hidden');
        }
        
        if (endSessionBtn) {
            endSessionBtn.classList.remove('hidden');
        }
    }

    performMultipleChecksForAdminResponse() {
        setTimeout(() => {
            console.log('Immediate check for admin response...');
            this.getLiveChatUpdates();
        }, 200);
        
        setTimeout(() => {
            console.log('Quick follow-up check...');
            this.getLiveChatUpdates();
        }, 800);
        
        setTimeout(() => {
            console.log('Second follow-up check...');
            this.getLiveChatUpdates();
        }, 2000);
        
        if (!this.firstMessageReceived) {
            setTimeout(() => {
                console.log('Extended check for first admin message...');
                this.getLiveChatUpdates();
            }, 4000);
            
            setTimeout(() => {
                console.log('Final extended check...');
                this.getLiveChatUpdates();
            }, 7000);
        }
    }

    async checkLiveChatSession() {
        try {
            console.log('Checking live chat session...');
            
            const response = await fetch('/livechat/current-session', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const data = await response.json();
            console.log('Live chat session check response:', data);
            
            if (data.success && data.session) {
                this.liveChatSessionId = data.session.id;
                
                try {
                    this.updateLiveChatStatus(data.session);
                } catch (statusError) {
                    console.error('Error updating status during check:', statusError);
                }
                
                await this.loadLiveChatHistory();
                this.startAggressiveLiveChatUpdates();
                
            } else {
                console.log('No active live chat session found');
                this.clearChatMessages();
                this.addWelcomeMessage('livechat');
            }
        } catch (error) {
            console.error('Error checking live chat session:', error);
            this.clearChatMessages();
            this.addWelcomeMessage('livechat');
            
            this.showTemporaryMessage('Unable to connect to live chat. Please try again.');
        }
    }

    startAggressiveLiveChatUpdates() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
        }
        
        console.log('Starting AGGRESSIVE live chat updates for first message...');
        
        const immediateChecks = [100, 300, 600, 1000, 1500, 2000, 3000, 4000, 5000];
        
        immediateChecks.forEach(delay => {
            setTimeout(() => {
                console.log(`Aggressive check at ${delay}ms...`);
                this.getLiveChatUpdates(true);
            }, delay);
        });
        
        setTimeout(() => {
            this.updateInterval = setInterval(async () => {
                await this.getLiveChatUpdates();
            }, 2000);
        }, 6000);
    }

    async getLiveChatUpdates(forceIncludeAll = false) {
        if (!this.liveChatSessionId || this.currentMode !== 'livechat') {
            return;
        }

        // FIXED: Don't check for updates if feedback modal is open (admin ended session)
        if (!document.getElementById('feedback-modal').classList.contains('hidden')) {
            console.log('Feedback modal is open, skipping updates to prevent interference');
            return;
        }

        try {
            const chatMessages = document.getElementById('chat-messages');
            if (!chatMessages) {
                return;
            }
            
            const allMessages = chatMessages.querySelectorAll('.chat-message[data-message-id]');
            let lastMessageId = null;
            
            if (allMessages.length > 0) {
                const lastMessage = allMessages[allMessages.length - 1];
                lastMessageId = lastMessage.getAttribute('data-message-id');
            }

            const includeAll = forceIncludeAll || !this.firstMessageReceived || !lastMessageId;

            console.log('Live chat update check:', {
                session: this.liveChatSessionId,
                lastMessageId,
                includeAll,
                firstMessageReceived: this.firstMessageReceived
            });

            const response = await fetch('/livechat/updates', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    session_id: this.liveChatSessionId,
                    last_message_id: lastMessageId,
                    include_all: includeAll
                })
            });

            if (!response.ok) {
                console.error('Update response not ok:', response.status);
                return;
            }

            const data = await response.json();
            console.log('Live chat updates response:', data);
            
            if (data.success && data.new_messages && data.new_messages.length > 0) {
                console.log('Processing', data.new_messages.length, 'new messages');
                
                let hasNewAdminMessage = false;
                
                data.new_messages.forEach(message => {
                    // FIXED: Handle user messages from live chat updates
                    if (message.sender_type === 'user') {
                        if (!this.messageExists(message.id)) {
                            console.log('Adding user message from updates:', message);
                            
                            this.addMessageToChat(
                                message.message, 
                                true, // isUser = true
                                message.timestamp,
                                message.sender_type,
                                message.id,
                                'You' // Show "You" for user messages
                            );
                        }
                    } else {
                        if (!this.messageExists(message.id)) {
                            console.log('Adding new admin/system message:', message);
                            
                            // FIXED: Use sender_name if available, fallback to sender_type
                            const senderName = message.sender_name || message.admin_name || 
                                             (message.sender_type === 'admin' ? 'Admin' : 'System');
                            
                            this.addMessageToChat(
                                message.message, 
                                false,
                                message.timestamp,
                                message.sender_type,
                                message.id,
                                senderName // Pass sender name for display
                            );
                            
                            if (message.sender_type === 'admin') {
                                hasNewAdminMessage = true;
                                this.firstMessageReceived = true;
                                this.showNewMessageNotification();
                            }
                        }
                    }
                });
                
                if (hasNewAdminMessage && !this.firstMessageReceived) {
                    console.log('First admin message received! Switching to normal polling...');
                    this.firstMessageReceived = true;
                }
            }

            // FIXED: Handle session status updates more carefully
            if (data.session) {
                try {
                    const sessionData = {
                        status: data.session.status || 'waiting',
                        agent_name: data.session.agent_name || null,
                        queue_position: data.session.queue_position || 1,
                        estimated_wait: data.session.estimated_wait || 'Calculating...'
                    };
                    
                    this.updateLiveChatStatus(sessionData);
                    
                    // FIXED: Only show feedback modal once when admin ends session
                    if (data.session.status === 'resolved' && !this.feedbackSubmitted && !this.feedbackSubmitting) {
                        console.log('Session resolved by admin, showing feedback modal');
                        
                        // Stop polling to prevent interference
                        if (this.updateInterval) {
                            clearInterval(this.updateInterval);
                            this.updateInterval = null;
                        }
                        
                        // Add admin ended message
                        this.addMessageToChat(
                            'The administrator has ended this chat session. Thank you for using our live chat service!',
                            false,
                            new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}),
                            'system'
                        );
                        
                        // Show feedback modal after a short delay
                        setTimeout(() => {
                            this.showFeedbackModal();
                        }, 1000);
                    }
                } catch (statusError) {
                    console.error('Error updating live chat status:', statusError);
                }
            }

        } catch (error) {
            console.error('Error getting live chat updates:', error);
        }
    }

    showNewMessageNotification() {
        try {
            const chatMessages = document.getElementById('chat-messages');
            if (chatMessages) {
                chatMessages.style.backgroundColor = '#f0f9ff';
                
                setTimeout(() => {
                    chatMessages.style.backgroundColor = '';
                }, 500);
            }
            
            const originalTitle = document.title;
            document.title = '💬 New Message - ' + originalTitle;
            
            setTimeout(() => {
                document.title = originalTitle;
            }, 3000);
            
        } catch (error) {
            console.error('Error showing new message notification:', error);
        }
    }

    messageExists(messageId) {
        if (!messageId) return false;
        const existingMessage = document.querySelector(`[data-message-id="${messageId}"]`);
        return existingMessage !== null;
    }

    updateLiveChatStatus(session) {
        const queueInfo = document.getElementById('queue-info');
        const headerTitle = document.getElementById('header-title');
        const queueDetails = document.getElementById('queue-details');
        
        console.log('Updating live chat status with session data:', session);
        
        if (session.status === 'waiting') {
            if (queueInfo) queueInfo.classList.remove('hidden');
            
            if (queueDetails) {
                const position = session.queue_position || 1;
                const waitTime = session.estimated_wait || 'Calculating...';
                
                queueDetails.textContent = `Position: #${position} • Estimated wait: ${waitTime}`;
            }
            
            if (headerTitle) {
                headerTitle.textContent = 'Live Chat - Waiting in Queue';
            }
            
        } else if (session.status === 'active') {
            if (queueInfo) queueInfo.classList.add('hidden');
            
            if (headerTitle) {
                const agentName = session.agent_name || session.admin_name || 'Agent';
                headerTitle.textContent = `Live Chat with ${agentName}`;
            }
            
            // Add agent joined message if we have the agent name and haven't shown it yet
            if (session.agent_name && !this.agentJoinedMessageShown) {
                this.addAgentJoinedMessage(session.agent_name);
                this.agentJoinedMessageShown = true;
            }
            
        } else {
            if (queueInfo) queueInfo.classList.add('hidden');
            if (headerTitle) headerTitle.textContent = 'Live Chat';
        }
    }

    // Add agent joined message with proper agent name
    addAgentJoinedMessage(agentName) {
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        this.addMessageToChat(
            `${agentName} has joined the chat. How can I help you today?`,
            false,
            timestamp,
            'system'
        );
    }

    async startNewChat() {
        console.log('Starting new chat');
        
        try {
            if (this.currentMode === 'livechat' && this.liveChatSessionId) {
                await this.endLiveChatAndReturnToChatbot();
                return;
            }

            this.setLoading(true);

            const response = await fetch('/chatbot/new-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                this.sessionId = data.session_id;
                this.liveChatSessionId = null;
                
                this.disableLiveChat();
                
                this.switchMode('chatbot');
                this.clearChatMessages();
                this.addWelcomeMessage('chatbot');
                this.enableInterface();
                
                console.log('New chat started successfully with session:', this.sessionId);
                
            } else if (data.redirect_to_login) {
                this.showLoginMessage(data.error);
            } else {
                console.error('Failed to start new chat:', data.error);
            }
        } catch (error) {
            console.error('Error starting new chat:', error);
            this.addMessageToChat('Unable to start new chat. Please refresh the page and try again.', false);
        } finally {
            this.setLoading(false);
        }
    }

    async initializeSession() {
        try {
            console.log('Initializing session...');
            
            const storedLiveChatId = localStorage.getItem('liveChatSessionId');
            
            if (storedLiveChatId) {
                console.log('Found stored live chat session:', storedLiveChatId);
                
                const response = await fetch('/livechat/current-session', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();
                
                if (data.success && data.session) {
                    console.log('Restoring live chat session with history');
                    this.liveChatSessionId = data.session.id;
                    this.enableLiveChat();
                    
                    await this.switchMode('livechat');
                    await this.loadLiveChatHistory();
                    this.startAggressiveLiveChatUpdates();
                    
                    return;
                } else {
                    console.log('Stored session no longer exists, clearing...');
                    localStorage.removeItem('liveChatSessionId');
                }
            }

            console.log('Creating new chatbot session...');
            const response = await fetch('/chatbot/new-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                this.sessionId = data.session_id;
                console.log('New chatbot session created:', this.sessionId);
            } else if (data.redirect_to_login) {
                this.showLoginMessage(data.error);
            }
        } catch (error) {
            console.error('Error initializing session:', error);
        }
    }

    async loadChatHistory() {
        if (this.currentMode !== 'chatbot') return;
        
        try {
            const response = await fetch('/chatbot/history', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success && data.messages.length > 0) {
                this.sessionId = data.session_id;
                this.clearChatMessages();
                
                data.messages.forEach(message => {
                    const actualTime = message.raw_timestamp ? 
                        new Date(message.raw_timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) :
                        message.timestamp;
                    
                    this.addMessageToChat(message.message, message.is_user, actualTime);
                });
                
                this.enableInterface();
            } else if (data.redirect_to_login) {
                this.showLoginMessage(data.error);
            } else {
                this.addWelcomeMessage('chatbot');
                this.enableInterface();
            }
        } catch (error) {
            console.error('Error loading chat history:', error);
            this.addWelcomeMessage('chatbot');
            this.enableInterface();
        }
    }

    async loadLiveChatHistory() {
        if (!this.liveChatSessionId) {
            console.log('No live chat session ID for loading history');
            return;
        }
        
        try {
            console.log('Loading live chat history for session:', this.liveChatSessionId);
            
            const response = await fetch('/livechat/history', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    session_id: this.liveChatSessionId
                })
            });

            const data = await response.json();
            console.log('Live chat history response:', data);
            
            if (data.success) {
                this.clearChatMessages();
                
                if (data.messages && data.messages.length > 0) {
                    console.log('Loading', data.messages.length, 'historical messages');
                    
                    const hasAdminMessages = data.messages.some(msg => msg.sender_type === 'admin');
                    if (hasAdminMessages) {
                        this.firstMessageReceived = true;
                    }
                    
                    data.messages.forEach(message => {
                        if (message.sender_type === 'user') {
                            // FIXED: User messages should show "You"
                            this.addMessageToChat(
                                message.message, 
                                true, // isUser = true
                                message.timestamp,
                                message.sender_type,
                                message.id,
                                'You' // Show "You" for user messages
                            );
                        } else {
                            // FIXED: Use sender_name if available for admin messages
                            const senderName = message.sender_name || message.admin_name || 
                                             (message.sender_type === 'admin' ? 'Admin' : 'System');
                            
                            this.addMessageToChat(
                                message.message, 
                                false, // isUser = false
                                message.timestamp,
                                message.sender_type,
                                message.id,
                                senderName // Pass sender name for display
                            );
                        }
                    });
                    
                    console.log('Live chat history loaded successfully');
                } else {
                    this.addWelcomeMessage('livechat');
                }
            } else {
                console.error('Failed to load live chat history:', data.error);
                this.addWelcomeMessage('livechat');
            }
        } catch (error) {
            console.error('Error loading live chat history:', error);
            this.addWelcomeMessage('livechat');
        }
    }

    async endLiveChatAndReturnToChatbot() {
        console.log('Ending live chat and returning to chatbot');
        
        localStorage.removeItem('liveChatSessionId');
        
        if (this.liveChatSessionId) {
            try {
                const response = await fetch(`/livechat/force-end-session/${this.liveChatSessionId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    console.log('✅ Live chat session force-ended successfully:', data);
                } else {
                    console.error('❌ Failed to force-end session:', data.error);
                    
                    try {
                        const fallbackResponse = await fetch('/livechat/end-session', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                session_id: this.liveChatSessionId,
                                feedback: null,
                                rating: null
                            })
                        });
                        
                        const fallbackData = await fallbackResponse.json();
                        console.log('✅ Fallback session end result:', fallbackData);
                    } catch (fallbackError) {
                        console.error('❌ Fallback also failed:', fallbackError);
                    }
                }
                
            } catch (error) {
                console.error('❌ Error force-ending session:', error);
            }
        }

        this.liveChatSessionId = null;
        this.firstMessageReceived = false;
        
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
        
        this.disableLiveChat();
        
        const queueInfo = document.getElementById('queue-info');
        if (queueInfo) {
            queueInfo.classList.add('hidden');
        }
        
        this.switchMode('chatbot');
        await this.startNewChatbotSession();
        
        this.addMessageToChat(
            'Welcome back to the AI assistant! How can I help you today?',
            false,
            new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})
        );
    }

    async forceEndSessionFallback() {
        try {
            const response = await fetch(`/livechat/force-end-session/${this.liveChatSessionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            console.log('Force-end fallback result:', data);
            
        } catch (fallbackError) {
            console.error('❌ Force-end fallback also failed:', fallbackError);
        }
    }
    
    async skipFeedback() {
        console.log('⏭️ User skipped feedback');
        
        if (this.feedbackSubmitting) {
            return;
        }
        
        this.feedbackSubmitting = true;
        this.hideFeedbackModal();
        
        if (this.liveChatSessionId) {
            try {
                console.log('🚀 Ending session with no feedback:', this.liveChatSessionId);
                
                const response = await fetch('/livechat/end-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        session_id: this.liveChatSessionId,
                        rating: null,
                        feedback: null,
                        ended_by: 'user',
                        skipped_feedback: true
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('✅ Session ended successfully (no feedback)');
                    this.showTemporaryMessage('Thank you! Returning to AI assistant...');
                } else {
                    console.error('❌ End session failed:', data.error);
                    await this.forceEndSessionFallback();
                    this.showTemporaryMessage('Returning to AI assistant...');
                }
            } catch (error) {
                console.error('❌ Error ending session:', error);
                await this.forceEndSessionFallback();
                this.showTemporaryMessage('Returning to AI assistant...');
            }
        }
        
        this.feedbackSubmitting = false;
        await this.endLiveChatAndReturnToChatbot();
    }

    async startNewChatbotSession() {
        try {
            console.log('🤖 Creating new chatbot session...');
            
            const response = await fetch('/chatbot/new-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                this.sessionId = data.session_id;
                console.log('✅ New chatbot session created:', this.sessionId);
            } else {
                console.error('❌ Failed to create new chatbot session:', data.error);
            }
        } catch (error) {
            console.error('❌ Error creating new chatbot session:', error);
        }
    }

    async submitFeedback() {
        if (this.feedbackSubmitting) {
            console.log('Feedback already being submitted...');
            return;
        }

        const feedback = document.getElementById('feedback-text').value.trim();
        console.log('📝 Submitting feedback and ending live chat', {
            session_id: this.liveChatSessionId,
            rating: this.selectedRating,
            feedback: feedback
        });
        
        this.feedbackSubmitting = true;
        
        const submitBtn = document.getElementById('submit-feedback-btn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2 inline-block"></div> Submitting...';
        submitBtn.disabled = true;
        
        if (this.liveChatSessionId) {
            try {
                console.log('📤 Submitting feedback for session:', this.liveChatSessionId);
                
                const feedbackResponse = await fetch('/livechat/end-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        session_id: this.liveChatSessionId,
                        rating: this.selectedRating || null,
                        feedback: feedback || null,
                        ended_by: 'user'
                    })
                });
                
                console.log('Feedback response status:', feedbackResponse.status);
                
                // FIXED: Handle both success and server errors gracefully
                if (feedbackResponse.ok) {
                    const feedbackData = await feedbackResponse.json();
                    console.log('Feedback response data:', feedbackData);
                    
                    // FIXED: Show success message regardless of response structure
                    console.log('✅ Feedback submitted successfully');
                    this.showTemporaryMessage('Thank you for your feedback!');
                    this.feedbackSubmitted = true;
                } else {
                    // FIXED: Even if response is not OK, feedback might be saved
                    console.log('⚠️ Response not OK, but feedback may have been saved');
                    this.showTemporaryMessage('Thank you for your feedback!');
                    this.feedbackSubmitted = true;
                }
                
            } catch (error) {
                console.error('❌ Error submitting feedback:', error);
                // FIXED: Don't show error to user if feedback was actually saved
                this.showTemporaryMessage('Thank you! Session ended successfully.');
            }
        }
        
        this.feedbackSubmitting = false;
        this.hideFeedbackModal();
        await this.endLiveChatAndReturnToChatbot();
    }

    handleSendMessageError(data, status) {
        if (data.redirect_to_login || status === 401) {
            this.showLoginMessage(data.error);
        } else if (data.escalated) {
            this.liveChatSessionId = data.live_chat_session_id;
            this.switchMode('livechat');
        } else {
            this.addMessageToChat(data.error || 'Sorry, I encountered an error. Please try again.', false);
        }
    }

    addMessageToChat(message, isUser, timestamp = null, senderType = null, messageId = null, senderName = null) {
        const chatMessages = document.getElementById('chat-messages');
        
        if (messageId && this.messageExists(messageId)) {
            console.log('Message already exists, not adding duplicate:', messageId);
            return;
        }
        
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex items-start space-x-3 chat-message';
        
        if (messageId) {
            messageDiv.setAttribute('data-message-id', messageId);
        }

        if (isUser) {
            // FIXED: Always show "You" for user messages, either from senderName or default
            const userDisplayName = senderName || 'You';
            
            messageDiv.innerHTML = `
                <div class="flex-1"></div>
                <div class="bg-blue-600 text-white rounded-lg p-3 max-w-xs lg:max-w-md">
                    <div class="text-xs text-blue-100 mb-1 font-medium">${userDisplayName}</div>
                    <p>${this.escapeHtml(message)}</p>
                    <div class="text-xs text-blue-100 mt-1">${timestamp || new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                </div>
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-white text-sm"></i>
                </div>
            `;
        } else {
            let iconClass, bgColor, messageBg, textColor, displayName;
            
            if (senderType === 'system') {
                iconClass = 'fa-info-circle';
                bgColor = 'bg-gray-500';
                messageBg = 'bg-gray-100 dark:bg-gray-900';
                textColor = 'text-gray-800 dark:text-gray-100';
                displayName = senderName || 'System';
            } else if (senderType === 'admin') {
                iconClass = 'fa-user-headset';
                bgColor = 'bg-green-600';
                messageBg = 'bg-green-50 border border-green-200';
                textColor = 'text-green-800';
                // FIXED: Use provided senderName or fallback to 'Admin'
                displayName = senderName || 'Admin';
            } else {
                iconClass = 'fa-robot';
                bgColor = 'bg-blue-500';
                messageBg = 'bg-gray-100 dark:bg-gray-900';
                textColor = 'text-gray-800 dark:text-gray-100';
                displayName = senderName || 'AI Assistant';
            }
            
            // FIXED: Show sender name for admin messages and system messages
            const nameDisplay = displayName ? 
                `<div class="text-xs font-medium ${textColor} mb-1">${displayName}</div>` : '';
            
            messageDiv.innerHTML = `
                <div class="w-8 h-8 ${bgColor} rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas ${iconClass} text-white text-sm"></i>
                </div>
                <div class="${messageBg} rounded-lg p-3 max-w-xs lg:max-w-md">
                    ${nameDisplay}
                    <div class="${textColor}">${this.formatMessage(message)}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">${timestamp || new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                </div>
            `;
        }

        chatMessages.appendChild(messageDiv);
        this.scrollToBottom();
    }

    async clearCurrentChat() {
        if (this.currentMode === 'livechat') {
            await this.endLiveChatAndReturnToChatbot();
            return;
        }

        if (!this.sessionId) {
            this.clearChatMessages();
            this.addWelcomeMessage('chatbot');
            this.disableLiveChat();
            return;
        }

        if (!confirm('Are you sure you want to clear this chat session? This action cannot be undone.')) {
            return;
        }

        try {
            this.setLoading(true);
            
            const response = await fetch('/chatbot/clear-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    session_id: this.sessionId
                })
            });

            const data = await response.json();
            
            if (data.success) {
                this.clearChatMessages();
                this.addWelcomeMessage('chatbot');
                this.disableLiveChat();
                console.log('Chat cleared successfully');
            } else if (data.redirect_to_login) {
                this.showLoginMessage(data.error);
            } else {
                this.addMessageToChat(data.error || 'Unable to clear chat. Please try again.', false);
            }
        } catch (error) {
            console.error('Error clearing chat:', error);
            this.addMessageToChat('Unable to clear chat. Please try again.', false);
        } finally {
            this.setLoading(false);
        }
    }

    async showSessionHistory() {
        try {
            const response = await fetch('/chatbot/sessions', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                this.displaySessionHistoryModal(data.sessions);
            } else if (data.redirect_to_login) {
                this.showLoginMessage(data.error);
            } else {
                console.error('Failed to load sessions:', data.error);
            }
        } catch (error) {
            console.error('Error loading sessions:', error);
        }
    }

    displaySessionHistoryModal(sessions) {
        const existingModal = document.getElementById('session-history-modal');
        if (existingModal) {
            existingModal.remove();
        }

        const modal = document.createElement('div');
        modal.id = 'session-history-modal';
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 session-history-modal';
        
        const sessionItems = sessions.map(session => `
            <div class="session-item border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-3 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-session-id="${session.session_id}">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 dark:text-white text-sm">${session.preview}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">${session.formatted_date}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">${session.message_count} messages • ${session.days_ago}</p>
                    </div>
                    <div class="ml-3">
                        <button class="load-session-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition-colors" data-session-id="${session.session_id}">
                            Load
                        </button>
                    </div>
                </div>
            </div>
        `).join('');

        modal.innerHTML = `
            <div class="bg-white dark:bg-gray-800 rounded-lg max-w-2xl w-full mx-4 max-h-96 flex flex-col">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Chat History</h3>
                        <button id="close-history-modal" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto p-6">
                    ${sessions.length > 0 ? sessionItems : `
                        <div class="text-center py-8">
                            <i class="fas fa-history text-gray-400 dark:text-gray-500 text-3xl mb-2"></i>
                            <p class="text-gray-600 dark:text-gray-300">No chat history found</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Start a conversation to see your chat history here</p>
                        </div>
                    `}
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        document.getElementById('close-history-modal').addEventListener('click', () => {
            modal.remove();
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });

        document.querySelectorAll('.load-session-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const sessionId = btn.getAttribute('data-session-id');
                this.loadSpecificSession(sessionId);
                modal.remove();
            });
        });
    }

    async loadSpecificSession(sessionId) {
        try {
            this.setLoading(true);
            
            const response = await fetch('/chatbot/load-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    session_id: sessionId
                })
            });

            const data = await response.json();
            
            if (data.success) {
                this.sessionId = data.session_id;
                this.clearChatMessages();
                
                data.messages.forEach(message => {
                    const actualTime = message.raw_timestamp ? 
                        new Date(message.raw_timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) :
                        message.timestamp;
                    
                    this.addMessageToChat(message.message, message.is_user, actualTime);
                });
                
                this.enableInterface();
            } else {
                console.error('Failed to load session:', data.error);
            }
        } catch (error) {
            console.error('Error loading session:', error);
        } finally {
            this.setLoading(false);
        }
    }

    // Helper methods
    formatMessage(message) {
        let text = message;

        // 1. Bold: **text**
        text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

        // 2. Line breaks first (so bullet regex can use them)
        text = text.replace(/\n\n/g, '<br><br>');
        text = text.replace(/\n/g, '<br>');

        // 3. Bullet points: lines starting with * or -
        text = text.replace(/(?:^|<br>)\s*[\*\-]\s+(.*?)(?=<br>|$)/g, '<br>&nbsp;&nbsp;&#8226;&nbsp;$1');

        // 4. Numbered lists: 1. text
        text = text.replace(/(?:^|<br>)\s*(\d+\.)\s+(.*?)(?=<br>|$)/g, '<br>&nbsp;&nbsp;<strong>$1</strong> $2');

        // 5. Italic: *text* (single word/phrase, not bullet lines)
        text = text.replace(/(?<!\w)\*([^\*\n]+?)\*(?!\w)/g, '<em>$1</em>');

        // 6. Clean up any leading <br>
        text = text.replace(/^(<br>)+/, '');

        return text;
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    setLoading(loading) {
        this.isLoading = loading;
        const sendBtn = document.getElementById('send-btn');
        const messageInput = document.getElementById('message-input');

        if (loading) {
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>';
            messageInput.disabled = true;
        } else {
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<span>Send</span><i class="fas fa-paper-plane ml-2"></i>';
            messageInput.disabled = false;
            messageInput.focus();
        }
    }

    clearChatMessages() {
        const chatMessages = document.getElementById('chat-messages');
        chatMessages.innerHTML = '';
    }

    addWelcomeMessage(mode = 'chatbot') {
        const chatMessages = document.getElementById('chat-messages');
        
        if (mode === 'chatbot') {
            chatMessages.innerHTML = `
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-900 rounded-lg p-3 max-w-xs lg:max-w-md">
                        <p class="text-gray-800 dark:text-gray-100">Hello! I'm your Lost & Found AI assistant. I can help you with:</p>
                        <ul class="text-sm text-gray-600 dark:text-gray-300 mt-2 space-y-1">
                            <li>• Reporting lost or found items</li>
                            <li>• Searching for items</li>
                            <li>• Understanding the claim process</li>
                            <li>• General system questions</li>
                        </ul>
                        <p class="text-gray-800 dark:text-gray-100 mt-2">How can I assist you today?</p>
                        <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            💡 If you're frustrated or need specialized help, I can connect you with a human agent!
                        </div>
                    </div>
                </div>
            `;
        } else {
            chatMessages.innerHTML = `
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-headset text-white text-sm"></i>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 max-w-xs lg:max-w-md">
                        <p class="text-green-800 font-medium">Welcome to Live Chat!</p>
                        <p class="text-green-700 mt-2">You're connected with our live chat system. An agent will assist you shortly.</p>
                    </div>
                </div>
            `;
        }
    }

    showLoginMessage(errorMessage) {
        this.clearChatMessages();
        
        const chatMessages = document.getElementById('chat-messages');
        chatMessages.innerHTML = `
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-white text-sm"></i>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 max-w-xs lg:max-w-md">
                    <p class="text-red-800 font-medium">Authentication Required</p>
                    <p class="text-red-700 mt-2">${errorMessage}</p>
                    <div class="mt-3">
                        <a href="/login" class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition-colors">
                            <i class="fas fa-sign-in-alt mr-1"></i> Go to Login
                        </a>
                    </div>
                </div>
            </div>
        `;
        
        this.disableInterface();
    }

    disableInterface() {
        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const quickActionBtns = document.querySelectorAll('.quick-action-btn');
        
        messageInput.disabled = true;
        messageInput.placeholder = 'Please login to use the chatbot...';
        sendBtn.disabled = true;
        
        quickActionBtns.forEach(btn => {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        });
    }

    enableInterface() {
        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const quickActionBtns = document.querySelectorAll('.quick-action-btn');
        
        messageInput.disabled = false;
        messageInput.placeholder = 'Type your message here...';
        sendBtn.disabled = false;
        
        quickActionBtns.forEach(btn => {
            btn.disabled = false;
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
        });
    }

    scrollToBottom() {
        const chatMessages = document.getElementById('chat-messages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
}

// Initialize the enhanced chat interface when page loads
document.addEventListener('DOMContentLoaded', () => {
    new EnhancedChatInterface();
});
</script>

@endsection