<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Chatbot;
use App\Models\LiveChatSession;
use App\Services\GeminiService;
use App\Services\LiveChatService;

class ChatbotController extends Controller
{
    protected $geminiService;
    protected $liveChatService;

    public function __construct(GeminiService $geminiService, LiveChatService $liveChatService)
    {
        $this->geminiService = $geminiService;
        $this->liveChatService = $liveChatService;
    }

    public function index()
    {
        return view('chatbot.index');
    }

     public function sendMessage(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first before using the AI chatbot.',
                'redirect_to_login' => true,
                'session_id' => $this->generateSessionId()
            ], 401);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'nullable|string|max:100',
            'is_quick_button' => 'nullable|boolean' // NEW: Detect quick button clicks
        ]);

        try {
            $userId = Auth::id();
            $sessionId = $request->session_id ?: $this->getOrCreateCurrentSession($userId);
            $userMessage = $request->message;
            $isQuickButton = $request->is_quick_button ?? false;

            // Check if already escalated
            $existingEscalation = LiveChatSession::where('chatbot_session_id', $sessionId)
                ->where('userID', $userId)
                ->whereIn('status', ['waiting', 'active'])
                ->first();

            if ($existingEscalation) {
                return response()->json([
                    'success' => false,
                    'error' => 'This conversation has been escalated to live chat.',
                    'escalated' => true,
                    'live_chat_session_id' => $existingEscalation->sessionID
                ]);
            }

            // Save user message
            $userChatRecord = Chatbot::create([
                'userID' => $userId,
                'message' => $userMessage,
                'timestamp' => now(),
                'sessionId' => $sessionId,
                'is_user_message' => true
            ]);

            // NEW: Check if this is a quick button click and provide predefined response
            if ($isQuickButton) {
                $aiResponse = $this->getQuickButtonResponse($userMessage);
            } else {
                // Get AI response for regular messages
                $context = $this->buildMessageContext($userId, $sessionId);
                $aiResponse = $this->geminiService->generateResponse($userMessage, $context);
            }

            // Check for frustration but DON'T auto-enable live chat
            $escalationCheck = $this->checkForUserFrustration($userMessage, $aiResponse, $context ?? []);

            // Save AI response
            $aiChatRecord = Chatbot::create([
                'userID' => $userId,
                'message' => $aiResponse,
                'timestamp' => now(),
                'sessionId' => $sessionId,
                'is_user_message' => false,
                'ai_response' => $aiResponse,
                'context_data' => json_encode($context ?? []),
                'escalation_suggested' => $escalationCheck['should_suggest'],
                'escalation_reason' => $escalationCheck['should_suggest'] ? implode(', ', $escalationCheck['reasons']) : null
            ]);

            $response = [
                'success' => true,
                'response' => $aiResponse,
                'session_id' => $sessionId,
                'timestamp' => now()->format('H:i'),
                'raw_timestamp' => now()->toISOString()
            ];

            // Only suggest escalation, don't auto-enable live chat
            if ($escalationCheck['should_suggest']) {
                Log::info('AI suggests escalation due to user frustration', [
                    'session_id' => $sessionId, 
                    'user_id' => $userId,
                    'reasons' => $escalationCheck['reasons']
                ]);
                
                $response['ai_suggests_escalation'] = true;
                $response['escalation_reason'] = implode(', ', $escalationCheck['reasons']);
                $response['escalation_message'] = $this->generateEscalationSuggestion($escalationCheck['reasons']);
            }

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('ChatbotController Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => $this->getUserFriendlyErrorMessage($e),
                'session_id' => $sessionId ?? $this->generateSessionId()
            ], 500);
        }
    }
    
    
    private function getQuickButtonResponse($buttonText)
{
    $buttonText = strtolower(trim($buttonText));
    
    switch ($buttonText) {
        case 'report lost item':
            return "**How to Report a Lost Item:**

1. **Access the Report Function:**
   - **Option 1:** Click the red \"Report Lost\" button in the header navigation
   - **Option 2:** Go to the Lost Items page and click the plus (+) button in the right corner

2. **Fill Up the Form in Details:**
   - **Item Category:** Select the appropriate category (Electronics, Personal Items, etc.)
   - **Item Description:** Be as detailed as possible (brand, model, distinguishing features)
   - **Color:** Select the primary color of your item
   - **Size:** Choose the appropriate size
   - **Location:** Where you lost the item (building, room, specific area)
   - **Date:** When you lost the item
   - **Upload Photo:** Optional but recommended - helps with identification

3. **Submit Your Report:**
   - Review all details carefully
   - Click the \"Submit\" button
   - You'll receive a confirmation

4. **After Submission:**
   - Your item will appear on the Lost Items page
   - You can **edit** your post if you need to update details
   - You can **delete** your post if you found the item elsewhere
   - Check the Found Items page regularly to see if someone found your item

**💡 Tip:** The more detailed your description, the better chance of getting your item back!

**Need help with anything specific about your lost item report?**";

        case 'report found item':
            return "**How to Report a Found Item:**

1. **Access the Report Function:**
   - **Option 1:** Click the green \"Report Found\" button in the header navigation
   - **Option 2:** Go to the Found Items page and click the plus (+) button in the right corner

2. **Fill Up the Form in Details:**
   - **Item Category:** Select what type of item you found
   - **Item Description:** Describe the item thoroughly (brand, model, unique features)
   - **Color:** Select the main color
   - **Size:** Choose appropriate size
   - **Location:** Exact location where you found it (building, room, area)
   - **Date:** When you found the item
   - **Upload Photo:** **REQUIRED** - Take a clear photo of the found item

3. **Submit Your Report:**
   - Review all information
   - Click \"Submit\" button
   - Keep the confirmation number

4. **After Submission:**
   - Your found item will appear on the Found Items page
   - You can **edit** your post to update details
   - You can **delete** your post if the item is claimed or no longer available
   - **Keep the item safe** until the owner claims it

5. **Earn Points:** 
   - You earn **15 points** when someone successfully claims the item you reported
   - Points can be used for rewards in the system

**💡 Important:** Keep the item in a safe place and don't use it. You're helping someone get their belongings back!

**Questions about your found item report?**";

        case 'claim process':
            return "**How to Claim Your Lost Item:**

1. **Find and Verify Your Item:**
   - Browse the Found Items page to locate your item
   - Click on the item to view full details
   - **Make sure the item belongs to you** before proceeding

2. **Start the Claim Process:**
   - Click the \"Claim\" button on the item details page
   - This will open the claim form

3. **Fill the Claim Form:**
   - **Claim Message:** Explain why this item is yours
   - **Evidence Description:** Describe your proof of ownership
   - **Upload Evidence Photos:** **REQUIRED** - Provide clear photos of:
     - Purchase receipt or warranty
     - Photos of you with the item
     - Serial numbers or unique identifiers
     - Any other relevant proof
   - Click \"Submit Claim\"

4. **Admin Review Process:**
   - Admin will compare the item details with your evidence
   - Admin will make a decision to **approve** or **reject** your claim
   - You'll be notified of the decision

5. **If Claim is Rejected:**
   - You'll receive notification that the claim was unsuccessful
   - You can submit a new claim with better evidence if needed

6. **If Claim is Approved:**
   - You'll receive a **unique QR code** sent to your email
   - **Bring this QR code to DSA office**
   - Our admin will scan the QR code to verify your identity

7. **Item Collection:**
   - Once the QR code is scanned successfully
   - You can collect your item immediately
   - Bring valid ID and the QR code

**⚠️ Important Notes:**
- Provide genuine evidence only - false claims are taken seriously
- Keep your QR code safe and don't share it with others
- Bring valid ID when collecting your item

**Need help with a specific claim?**";

        case 'search items':
            return "**How to Search for Your Items:**

1. **Choose the Right Page:**
   - **Lost Items Page:** If you want to see what others have lost
   - **Found Items Page:** If you're looking for your lost item that someone might have found

2. **Use the Search Bar:**
   - Located at the top of the page
   - **Search with keywords** like:
     - Item type (\"phone\", \"wallet\", \"keys\")
     - Brand names (\"iPhone\", \"Samsung\", \"Nike\")
     - Colors (\"black\", \"blue\", \"red\")
     - Locations (\"library\", \"cafeteria\", \"Block K\")

3. **Use Advanced Filters:**
   - **Filter panel** is located on the **left-hand side** of the page
   - Filter by:
     - **Category:** Electronics, Personal Items, Documents, etc.
     - **Size:** Small, Medium, Large, etc.
     - **Color:** All available colors
     - **Location:** Specific areas where items were found/lost

4. **View Special Items:**
   - **Show Claimed:** Check this checkbox to see items that have already been claimed by their owners
   - **Show Resolved:** Check this to see lost items that have been resolved (found and returned)
   - **Default view:** Only shows available items (unclaimed found items)

5. **Search Tips:**
   - Try different keyword combinations
   - Use broad terms first, then narrow down
   - Check both Lost and Found pages
   - Search regularly as new items are added daily
   - Save your search or bookmark the page for easy access

6. **Found a Match?**
   - Click on the item for full details
   - If it's your item, follow the claim process
   - If you're not sure, compare carefully with your memory

**💡 Pro Tips:**
- Items might be categorized differently than you expect
- Check the \"Show Claimed\" option to see if your item was already found
- New items are added regularly, so check back often!

**Still can't find your item? Let me help you with more search strategies!**";

        default:
            // If the button text doesn't match any predefined responses, 
            // fall back to AI generation
            return null;
    }
}


    /**
     * FIXED: More precise frustration/anger detection
     * Only suggest escalation when user shows clear frustration or anger
     */
    private function checkForUserFrustration($userMessage, $aiResponse, $context = [])
    {
        $frustrationReasons = [];
        $userMessage = strtolower($userMessage);
        
        // FIXED: Only very clear frustration indicators
        $strongFrustrationWords = [
            // Direct frustration expressions only
            'frustrated', 'angry', 'mad', 'furious', 'annoyed', 'irritated',
            'terrible', 'horrible', 'awful', 'worst', 'hate', 'stupid',
            'useless', 'waste of time', 'not working', 'broken', 'fed up',
            'give up', 'this sucks', 'this is ridiculous', 'i\'m done',
            'this is stupid', 'doesn\'t work', 'never works', 'always broken',
            'disappointed', 'unhelpful', 'not helpful'
        ];
        
        // FIXED: Only repetitive problem indicators (not normal questions)
        $complaintWords = [
            'still not working', 'tried everything', 'nothing works',
            'same problem again', 'keep getting error', 'always have problem',
            'again and again', 'repeatedly failing', 'over and over',
            'third time asking', 'asked multiple times', 'told you before'
        ];
        
        // Direct requests for human help
        $humanRequestWords = [
            'speak to human', 'talk to person', 'human agent', 'real person',
            'customer service', 'representative', 'someone else', 'supervisor',
            'manager', 'escalate', 'transfer me', 'human help', 'live chat',
            'talk to someone', 'need person', 'human support', 'staff member'
        ];
        
        // ADDED: Exclude normal question patterns (DON'T escalate for these)
        $normalQuestionPatterns = [
            'how to', 'how do i', 'how can i', 'what is', 'what are',
            'where is', 'where can', 'when is', 'when do', 'why is',
            'can you', 'could you', 'would you', 'please help',
            'i want to', 'i need to', 'i would like', 'recipe for',
            'how to make', 'how to cook', 'how to do', 'steps to',
            'guide to', 'tutorial', 'instruction', 'explain',
            'tell me about', 'what does', 'define'
        ];
        
        // ADDED: Check if this is just a normal question (should NOT escalate)
        $isNormalQuestion = false;
        foreach ($normalQuestionPatterns as $pattern) {
            if (strpos($userMessage, $pattern) !== false) {
                $isNormalQuestion = true;
                break;
            }
        }
        
        // CRITICAL: If it's a normal question, don't escalate unless there are strong frustration words
        if ($isNormalQuestion) {
            // Only escalate normal questions if user explicitly shows frustration
            $hasFrustration = false;
            foreach ($strongFrustrationWords as $word) {
                if (strpos($userMessage, $word) !== false) {
                    $hasFrustration = true;
                    $frustrationReasons[] = 'User expressing frustration with normal question';
                    break;
                }
            }
            
            // For normal questions, also check if user directly requests human help
            foreach ($humanRequestWords as $phrase) {
                if (strpos($userMessage, $phrase) !== false) {
                    $hasFrustration = true;
                    $frustrationReasons[] = 'User directly requested human assistance';
                    break;
                }
            }
            
            // Don't escalate normal questions unless there's clear frustration
            if (!$hasFrustration) {
                return [
                    'should_suggest' => false,
                    'reasons' => ['Normal question - no escalation needed'],
                    'priority' => 'none'
                ];
            }
        } else {
            // For non-question messages, check for frustration more thoroughly
            
            // Check for strong frustration
            foreach ($strongFrustrationWords as $word) {
                if (strpos($userMessage, $word) !== false) {
                    $frustrationReasons[] = 'User expressing frustration or anger';
                    break;
                }
            }
            
            // Check for complaint patterns
            foreach ($complaintWords as $phrase) {
                if (strpos($userMessage, $phrase) !== false) {
                    $frustrationReasons[] = 'User experiencing repeated issues';
                    break;
                }
            }
            
            // Check for direct human agent requests
            foreach ($humanRequestWords as $phrase) {
                if (strpos($userMessage, $phrase) !== false) {
                    $frustrationReasons[] = 'User directly requested human assistance';
                    break;
                }
            }
        }
        
        // ENHANCED: Check conversation history for escalating frustration (but be more careful)
        if (isset($context['conversation_history']) && count($context['conversation_history']) >= 6) {
            $userMessages = array_filter($context['conversation_history'], function($msg) {
                return $msg['role'] === 'user';
            });
            
            // Only check for repetition if user has asked many questions
            if (count($userMessages) >= 5) {
                $recentUserMessages = array_slice($userMessages, -4);
                $similarityCount = 0;
                
                foreach ($recentUserMessages as $msg) {
                    $similarity = 0;
                    similar_text(strtolower($msg['message']), $userMessage, $similarity);
                    // INCREASED threshold - need 80% similarity (was 60%)
                    if ($similarity > 80) {
                        $similarityCount++;
                    }
                }
                
                // INCREASED threshold - need 3+ similar messages (was 2+)
                if ($similarityCount >= 3) {
                    $frustrationReasons[] = 'User repeating very similar questions - showing possible frustration';
                }
            }
        }
        
        // FIXED: Only check AI inability if AI explicitly says it cannot help
        $aiCannotHelpIndicators = [
            'i cannot help', 'i\'m unable to help', 'i don\'t have access',
            'beyond my capabilities', 'i cannot provide this', 'not able to assist',
            'cannot assist with this', 'outside my abilities',
            'i don\'t know how', 'not sure how to help', 'unable to help'
        ];
        
        $aiCannotHelp = false;
        foreach ($aiCannotHelpIndicators as $indicator) {
            if (stripos($aiResponse, $indicator) !== false) {
                $aiCannotHelp = true;
                $frustrationReasons[] = 'AI explicitly cannot help with request';
                break;
            }
        }
        
        // FIXED: More conservative conversation length check
        if (isset($context['conversation_history'])) {
            $conversationLength = count($context['conversation_history']);
            
            // Only escalate for very long conversations (was 10, now 20)
            if ($conversationLength > 20) {
                $frustrationReasons[] = 'Very extended conversation - possible frustration';
            }
        }
        
        // CRITICAL: Only suggest escalation if we have clear indicators
        $shouldSuggest = !empty($frustrationReasons) && (
            // Direct frustration words
            in_array('User expressing frustration or anger', $frustrationReasons) ||
            // Direct human request
            in_array('User directly requested human assistance', $frustrationReasons) ||
            // AI explicitly cannot help
            $aiCannotHelp ||
            // Multiple complaints about same issue
            in_array('User experiencing repeated issues', $frustrationReasons)
        );
        
        return [
            'should_suggest' => $shouldSuggest,
            'reasons' => $frustrationReasons,
            'priority' => count($frustrationReasons) > 2 ? 'high' : 'medium',
            'is_normal_question' => $isNormalQuestion
        ];
    }

    /**
     * ADDED: Check if the user message is asking for general knowledge/help
     */
    private function isGeneralKnowledgeQuestion($message)
    {
        $knowledgePatterns = [
            'how to make', 'how to cook', 'recipe for', 'how to do',
            'what is', 'define', 'explain', 'tell me about',
            'how does', 'why does', 'when should', 'where can',
            'steps to', 'guide to', 'tutorial', 'instruction',
            'help me with', 'show me how', 'teach me'
        ];
        
        $message = strtolower($message);
        foreach ($knowledgePatterns as $pattern) {
            if (strpos($message, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * FIXED: Generate appropriate escalation suggestion message
     */
    private function generateEscalationSuggestion($reasons)
    {
        if (in_array('User expressing frustration or anger', $reasons)) {
            return 'I can see you\'re frustrated with this issue. Would you like me to connect you with one of our human agents who can provide more personalized assistance?';
        }
        
        if (in_array('User directly requested human assistance', $reasons)) {
            return 'I\'d be happy to connect you with a human agent right away. They can provide the personalized help you\'re looking for.';
        }
        
        if (in_array('User experiencing repeated issues', $reasons)) {
            return 'It seems like you\'ve been dealing with this issue for a while. Let me connect you with a human agent who can take a deeper look and provide better assistance.';
        }
        
        if (in_array('AI cannot adequately help with request', $reasons)) {
            return 'This request requires more specialized assistance than I can provide. Would you like me to connect you with a human agent who can help you better?';
        }
        
        // Default message
        return 'I think a human agent would be better suited to help you with this. Would you like me to connect you with one of our team members?';
    }

    /**
     * Handle escalation from chatbot to live chat - FIXED: Only when user explicitly agrees
     */
    public function escalateToLiveChat(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first.',
                'redirect_to_login' => true
            ], 401);
        }

        $request->validate([
            'session_id' => 'required|string',
            'reason' => 'nullable|string',
            'priority' => 'sometimes|in:low,medium,high,urgent'
        ]);

        try {
            $userId = Auth::id();
            $sessionId = $request->session_id;

            // Check if already escalated
            $existingEscalation = LiveChatSession::where('chatbot_session_id', $sessionId)
                ->where('userID', $userId)
                ->whereIn('status', ['waiting', 'active'])
                ->first();

            if ($existingEscalation) {
                return response()->json([
                    'success' => true,
                    'already_escalated' => true,
                    'live_chat_session_id' => $existingEscalation->sessionID,
                    'message' => 'You are already in the live chat queue.'
                ]);
            }

            // Determine escalation reasons
            $escalationReasons = [];
            if ($request->reason) {
                $escalationReasons[] = $request->reason;
            } else {
                $escalationReasons[] = 'User accepted escalation suggestion';
            }

            // Create live chat session
            $liveChatSession = $this->liveChatService->escalateFromChatbot(
                $userId,
                $sessionId,
                $escalationReasons,
                $request->priority ?? 'medium'
            );

            return response()->json([
                'success' => true,
                'escalated' => true,
                'live_chat_session_id' => $liveChatSession->sessionID,
                'queue_position' => $this->liveChatService->getQueuePosition($liveChatSession),
                'estimated_wait' => $this->liveChatService->getEstimatedWaitTime($liveChatSession),
                'message' => 'You have been connected to our live chat system. An agent will be with you shortly.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error escalating to live chat: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to escalate to live chat. Please try again or contact support directly.'
            ], 500);
        }
    }

    // FIXED: Chat history should only show chatbot conversations, not live chat
    public function getChatHistory(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first to view chat history.',
                'redirect_to_login' => true
            ], 401);
        }

        $sessionId = $request->get('session_id');
        $userId = Auth::id();

        if (!$sessionId) {
            $sessionId = $this->getOrCreateCurrentSession($userId);
        }

        try {
            // FIXED: Only get chatbot messages, exclude escalated sessions
            $messages = Chatbot::where('sessionId', $sessionId)
                ->where('userID', $userId)
                ->orderBy('timestamp', 'asc')
                ->get()
                ->map(function ($chat) {
                    return [
                        'id' => $chat->chatID,
                        'message' => $chat->message,
                        'is_user' => $chat->is_user_message,
                        'timestamp' => $chat->timestamp->format('H:i'),
                        'formatted_time' => $chat->timestamp->format('M j, Y H:i'),
                        'raw_timestamp' => $chat->timestamp->toISOString(),
                        'created_at' => $chat->timestamp,
                        'escalation_suggested' => $chat->escalation_suggested ?? false,
                        'escalation_reason' => $chat->escalation_reason
                    ];
                });

            // FIXED: Check if this session was escalated to live chat
            $escalatedSession = LiveChatSession::where('chatbot_session_id', $sessionId)
                ->where('userID', $userId)
                ->first();

            return response()->json([
                'success' => true,
                'messages' => $messages,
                'session_id' => $sessionId,
                'escalated' => $escalatedSession ? true : false,
                'live_chat_session_id' => $escalatedSession ? $escalatedSession->sessionID : null
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching chat history: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load chat history. Please refresh the page and try again.'
            ], 500);
        }
    }

    // Rest of your existing methods remain the same...
    private function getOrCreateCurrentSession($userId)
    {
        $today = now()->startOfDay();
        $latestSession = Chatbot::where('userID', $userId)
            ->where('timestamp', '>=', $today)
            ->where('escalated_to_live_chat', false)
            ->orderBy('timestamp', 'desc')
            ->first();

        if ($latestSession) {
            return $latestSession->sessionId;
        }

        return $this->generateSessionId();
    }

    public function getUserSessions()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first to view your chat sessions.',
                'redirect_to_login' => true
            ], 401);
        }

        $userId = Auth::id();

        try {
            // FIXED: Only get chatbot sessions, not live chat sessions
            $sessions = Chatbot::where('userID', $userId)
                ->select('sessionId')
                ->selectRaw('MAX(timestamp) as last_message')
                ->selectRaw('COUNT(*) as message_count')
                ->selectRaw('MIN(message) as first_message')
                ->selectRaw('MAX(escalated_to_live_chat) as was_escalated')
                ->groupBy('sessionId')
                ->orderBy('last_message', 'desc')
                ->limit(20)
                ->get()
                ->map(function ($session) {
                    $lastMessageTime = \Carbon\Carbon::parse($session->last_message);
                    return [
                        'session_id' => $session->sessionId,
                        'last_message' => $session->last_message,
                        'message_count' => $session->message_count,
                        'preview' => Str::limit($session->first_message, 50),
                        'formatted_date' => $lastMessageTime->format('M j, Y H:i'),
                        'days_ago' => $lastMessageTime->diffForHumans(),
                        'raw_timestamp' => $lastMessageTime->toISOString(),
                        'was_escalated' => $session->was_escalated
                    ];
                });

            return response()->json([
                'success' => true,
                'sessions' => $sessions
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching user sessions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load chat sessions. Please refresh the page and try again.'
            ], 500);
        }
    }

    public function newSession()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first before starting a new chat session.',
                'redirect_to_login' => true
            ], 401);
        }

        $sessionId = $this->generateSessionId();
        
        return response()->json([
            'success' => true,
            'session_id' => $sessionId
        ]);
    }

    public function loadSession(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first to load chat sessions.',
                'redirect_to_login' => true
            ], 401);
        }

        $request->validate([
            'session_id' => 'required|string'
        ]);

        $userId = Auth::id();
        $sessionId = $request->session_id;

        try {
            $sessionExists = Chatbot::where('sessionId', $sessionId)
                ->where('userID', $userId)
                ->exists();

            if (!$sessionExists) {
                return response()->json([
                    'success' => false,
                    'error' => 'Chat session not found.'
                ], 404);
            }

            // FIXED: Only load chatbot messages
            $messages = Chatbot::where('sessionId', $sessionId)
                ->where('userID', $userId)
                ->orderBy('timestamp', 'asc')
                ->get()
                ->map(function ($chat) {
                    return [
                        'id' => $chat->chatID,
                        'message' => $chat->message,
                        'is_user' => $chat->is_user_message,
                        'timestamp' => $chat->timestamp->format('H:i'),
                        'formatted_time' => $chat->timestamp->format('M j, Y H:i'),
                        'raw_timestamp' => $chat->timestamp->toISOString(),
                        'created_at' => $chat->timestamp,
                        'escalation_suggested' => $chat->escalation_suggested ?? false,
                        'escalation_reason' => $chat->escalation_reason
                    ];
                });

            $escalatedSession = LiveChatSession::where('chatbot_session_id', $sessionId)
                ->where('userID', $userId)
                ->first();

            return response()->json([
                'success' => true,
                'messages' => $messages,
                'session_id' => $sessionId,
                'escalated' => $escalatedSession ? true : false,
                'live_chat_session_id' => $escalatedSession ? $escalatedSession->sessionID : null
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading chat session: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load chat session. Please try again.'
            ], 500);
        }
    }

    private function getUserFriendlyErrorMessage(\Exception $e)
    {
        $message = $e->getMessage();
        
        if (strpos($message, 'API key') !== false) {
            return 'AI service configuration issue. Would you like to speak with a human agent instead?';
        }
        
        if (strpos($message, 'Connection') !== false || strpos($message, 'timeout') !== false) {
            return 'AI service is temporarily unavailable. Would you like me to connect you with a human agent?';
        }
        
        if (strpos($message, 'Rate limit') !== false || strpos($message, '429') !== false) {
            return 'AI service is busy. Would you like to speak with a human agent for immediate assistance?';
        }
        
        if (strpos($message, 'authentication') !== false || strpos($message, 'unauthorized') !== false) {
            return 'Please login first before using the AI chatbot.';
        }
        
        if (strpos($message, 'validation') !== false) {
            return 'Please check your message and try again.';
        }
        
        // FIXED: Make the default error more informative for debugging
        $baseMessage = 'AI assistant is temporarily unavailable. Would you like me to connect you with a human agent instead?';
        // Append the actual error in non-production environments for easier debugging
        $errorDetails = config('app.debug') ? ' (Error: ' . $e->getMessage() . ')' : '';
        return $baseMessage . $errorDetails;
    }

    private function generateSessionId()
    {
        return 'chat_' . Str::random(12) . '_' . time();
    }

    private function buildMessageContext($userId, $sessionId)
    {
        try {
            $context = [];

            $context['system_stats'] = $this->geminiService->getSystemStats();

            if ($userId) {
                $context['user_stats'] = $this->geminiService->getUserContext($userId);
            }

            $context['recent_items'] = $context['system_stats']['recent_items'] ?? [];

            $recentMessages = Chatbot::where('sessionId', $sessionId)
                ->where('userID', $userId)
                ->orderBy('timestamp', 'desc')
                ->limit(6)
                ->get()
                ->reverse()
                ->map(function ($chat) {
                    return [
                        'role' => $chat->is_user_message ? 'user' : 'assistant',
                        'message' => $chat->message
                    ];
                });

            if ($recentMessages->isNotEmpty()) {
                $context['conversation_history'] = $recentMessages->toArray();
            }

            $context['session_id'] = $sessionId;

            return $context;
        } catch (\Exception $e) {
            Log::error('Error building context: ' . $e->getMessage());
            return [];
        }
    }

    public function clearSession(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Please login first to clear chat sessions.',
                'redirect_to_login' => true
            ], 401);
        }

        $request->validate([
            'session_id' => 'required|string'
        ]);

        $userId = Auth::id();
        $sessionId = $request->session_id;

        try {
            $deletedCount = Chatbot::where('sessionId', $sessionId)
                ->where('userID', $userId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "Chat session cleared successfully. {$deletedCount} messages deleted.",
                'deleted_count' => $deletedCount
            ]);

        } catch (\Exception $e) {
            Log::error('Error clearing chat session: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to clear chat session. Please try again.'
            ], 500);
        }
    }
}