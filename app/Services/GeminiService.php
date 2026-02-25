<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Item;
use App\Models\User;
use App\Models\Chatbot;
use App\Models\Claim;
use App\Models\Complaint; // Add this model if it exists
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GeminiService
{
    private $apiKey;
    private $baseUrl;
    private $model;
    private $timeout;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->baseUrl = config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1');
        $this->model = config('services.gemini.model', 'gemini-1.5-flash');
        $this->timeout = config('services.gemini.timeout', 30);

        $this->validateConfiguration();
    }

    private function validateConfiguration()
    {
        if (empty($this->apiKey)) {
            Log::error('Gemini API key is not configured in .env file');
            throw new \Exception('Gemini API key is not configured. Please check your .env file.');
        }

        if (strlen($this->apiKey) < 10) {
            Log::error('Invalid Gemini API key format');
            throw new \Exception('Invalid Gemini API key format');
        }
    }
    
     /**
     * ENHANCED: Complete TAR UMT location database
     */
    private function getTarUmtLocationData()
    {
        return [
            'main_campus' => [
                'name' => 'TAR UMT Main Campus (Setapak)',
                'full_name' => 'Tunku Abdul Rahman University of Management and Technology',
                'address' => 'Jalan Genting Klang, Setapak, 53300 Kuala Lumpur, Wilayah Persekutuan Kuala Lumpur, Malaysia',
                'coordinates' => [
                    'latitude' => 3.2096,
                    'longitude' => 101.7284
                ],
                'postcode' => '53300',
                'state' => 'Kuala Lumpur',
                'city' => 'Kuala Lumpur',
                'area' => 'Setapak',
                'phone' => '+603-4145 0123',
                'email' => 'enquiry@tarumt.edu.my',
                'website' => 'https://www.tarumt.edu.my',
                'transport' => [
                    'nearest_lrt' => 'Wangsa Maju LRT Station (10-15 minutes walk)',
                    'nearest_mrt' => 'Kepong Baru MRT Station (20 minutes by bus)',
                    'bus_routes' => ['Rapidkl Bus T101', 'Rapidkl Bus T102', 'Metrobus 11', 'Metrobus 15'],
                    'parking' => 'Available on campus',
                    'accessibility' => 'Wheelchair accessible'
                ],
                'operating_hours' => [
                    'weekdays' => '8:00 AM - 10:00 PM',
                    'saturday' => '8:00 AM - 6:00 PM',
                    'sunday' => 'Closed',
                    'office_hours' => '8:30 AM - 5:30 PM (Mon-Fri)'
                ]
            ],
            'penang_campus' => [
                'name' => 'TAR UMT Penang Campus',
                'address' => 'Jalan Genting Klang, Setapak, 53300 Kuala Lumpur (Please verify - this might be incorrect for Penang)',
                'note' => 'Specific Penang campus address needs verification',
                'phone' => '+604-xxx-xxxx (To be updated)',
                'state' => 'Penang'
            ],
            'johor_campus' => [
                'name' => 'TAR UMT Johor Campus',
                'address' => 'Johor Campus Address (To be updated)',
                'note' => 'Specific Johor campus address needs verification',
                'phone' => '+607-xxx-xxxx (To be updated)',
                'state' => 'Johor'
            ],
            'perak_campus' => [
                'name' => 'TAR UMT Perak Campus',
                'address' => 'Perak Campus Address (To be updated)',
                'note' => 'Specific Perak campus address needs verification',
                'phone' => '+605-xxx-xxxx (To be updated)',
                'state' => 'Perak'
            ],
            'pahang_campus' => [
                'name' => 'TAR UMT Pahang Campus',
                'address' => 'Pahang Campus Address (To be updated)',
                'note' => 'Specific Pahang campus address needs verification',
                'phone' => '+609-xxx-xxxx (To be updated)',
                'state' => 'Pahang'
            ],
            'sabah_campus' => [
                'name' => 'TAR UMT Sabah Campus',
                'address' => 'Sabah Campus Address (To be updated)',
                'note' => 'Specific Sabah campus address needs verification',
                'phone' => '+6088-xxx-xxxx (To be updated)',
                'state' => 'Sabah'
            ]
        ];
    }

    /**
     * ENHANCED: Campus building and facility locations
     */
    private function getCampusFacilities()
    {
        return [
            'blocks' => [
                'Block A' => 'Administrative Block - Main Office, Registrar, Finance Department',
                'Block B' => 'Academic Block - Lecture Halls, Classrooms',
                'Block C' => 'Faculty Block - Faculty Offices, Meeting Rooms',
                'Block D' => 'Student Services Block - Student Affairs, Career Center',
                'Block E' => 'IT Block - Computer Labs, IT Support Center',
                'Block F' => 'Engineering Block - Engineering Labs, Workshops',
                'Block G' => 'Business Block - Business Faculty, Case Study Rooms',
                'Block H' => 'Science Block - Science Labs, Research Facilities',
                'Block I' => 'Library Block - Main Library, Study Areas',
                'Block J' => 'Hostel Block - Student Accommodation',
                'Block K' => 'Sports Block - Gymnasium, Sports Facilities',
                'Block L' => 'Cafeteria Block - Food Court, Dining Areas',
                'Block M' => 'Multipurpose Block - Event Halls, Auditoriums'
            ],
            'key_locations' => [
                'Main Library' => 'Block I - Central library with study areas and computer access',
                'Student Cafeteria' => 'Block L - Main dining area with multiple food vendors',
                'Computer Labs' => 'Block E - Multiple computer labs for student use',
                'Gymnasium' => 'Block K - Sports and recreational facilities',
                'Main Auditorium' => 'Block M - Large event space for ceremonies and conferences',
                'Parking Areas' => 'Multiple levels - Basement, Ground floor, and Upper levels',
                'DSA Office' => 'Block A - Discipline and Student Affairs Office (Lost & Found collection point)',
                'Security Office' => 'Main Entrance - 24/7 campus security',
                'Medical Center' => 'Block D - Campus health services',
                'Bookstore' => 'Block B - University bookstore and supplies'
            ],
            'outdoor_areas' => [
                'Central Courtyard' => 'Main gathering area between academic blocks',
                'Garden Areas' => 'Landscaped areas throughout campus',
                'Sports Fields' => 'Football field, basketball courts, tennis courts',
                'Parking Lots' => 'Multiple parking areas around campus perimeter'
            ]
        ];
    }

    public function generateResponse($userMessage, $context = [])
    {
        try {
            Log::info('Gemini API Request initiated', [
                'user_message_length' => strlen($userMessage),
                'has_context' => !empty($context),
                'api_key_present' => !empty($this->apiKey),
                'query_type' => $this->detectQueryType($userMessage)
            ]);

            // Get database information based on user query (for TAR UMT system)
            $databaseInfo = $this->getDatabaseInfo($userMessage, $context);
            
            // Enhanced context with database data and general knowledge
            $enhancedContext = $this->enhanceContextAdvanced($context, $userMessage, $databaseInfo);

            // Build comprehensive system prompt
            $systemPrompt = $this->buildComprehensiveSystemPrompt($userMessage, $databaseInfo);
            $contextualPrompt = $this->buildContextualPrompt($userMessage, $enhancedContext);

            $fullPrompt = $systemPrompt . "\n\nUser Query: " . $contextualPrompt;

            // Dynamic generation config
            $generationConfig = $this->getOptimalGenerationConfig($userMessage);

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $fullPrompt
                            ]
                        ]
                    ]
                ],
                'generationConfig' => $generationConfig,
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ]
                ]
            ];

            $url = $this->baseUrl . '/models/' . $this->model . ':generateContent?key=' . $this->apiKey;

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'User-Agent' => 'TAR UMT Lost&Found System/2.0'
            ])
            ->timeout($this->timeout)
            ->connectTimeout(10)
            ->withoutVerifying()
            ->retry(3, 2000, function ($exception) {
                return $exception instanceof ConnectionException;
            })
            ->post($url, $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiResponse = $data['candidates'][0]['content']['parts'][0]['text'];
                    
                    // Post-process response with context-aware suggestions
                    $aiResponse = $this->postProcessResponse($aiResponse, $userMessage, $databaseInfo);
                    
                    $this->checkForEscalationSimple($userMessage, $aiResponse, $enhancedContext);
                    
                    Log::info('Gemini response generated successfully');
                    return trim($aiResponse);
                } else {
                    return $this->handleUnexpectedResponse($data);
                }
            } else {
                return $this->handleApiError($response);
            }

        } catch (ConnectionException $e) {
            Log::error('Gemini Connection Error', ['message' => $e->getMessage()]);
            return 'I\'m having connection issues. Let me transfer you to a human agent who can provide immediate assistance.';
            
        } catch (RequestException $e) {
            Log::error('Gemini Request Error', ['message' => $e->getMessage()]);
            return 'I\'m experiencing request issues. Would you like me to connect you with a human agent?';
            
        } catch (\Exception $e) {
            Log::error('Gemini Service General Error', [
                'message' => $e->getMessage(),
                'type' => get_class($e)
            ]);
            return 'I\'m currently unavailable due to technical issues. Let me connect you with a human agent for immediate help.';
        }
    }

    /**
     * ENHANCED: Detect what type of query the user is asking - NOW INCLUDES COMPLAINT DETECTION
     */
    private function detectQueryType($message)
    {
        $message = strtolower($message);
        
        // HIGHEST PRIORITY: TAR UMT location queries
        if ($this->isTarUmtLocationQuery($message)) {
            return 'tar_umt_location';
        }
        
        // SECOND PRIORITY: Complaint system queries
        if ($this->isComplaintQuery($message)) {
            return 'complaint_system';
        }
        
        // TAR UMT System queries (high priority)
        if ($this->isUserItemQuery($message) || $this->isClaimQuery($message)) {
            return 'user_data';
        }
        if ($this->isLocationQuery($message)) {
            return 'location_data';
        }
        if (preg_match('/\b(point|earn|reward)\b/', $message)) {
            return 'points_system';
        }
        if (preg_match('/\b(report|claim|search|how to)\b/', $message) && 
            preg_match('/\b(lost|found|item)\b/', $message)) {
            return 'lost_found';
        }
        
        // General Knowledge queries
        // Math keywords
        $mathKeywords = ['calculate', 'solve', 'math', 'equation', 'add', 'subtract', 'multiply', 'divide', 'percentage', 'square root', 'power', '+', '-', '*', '/', '=', 'formula'];
        foreach ($mathKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'math';
        }
        
        // People keywords
        $peopleKeywords = ['lee chong wei', 'dato lee', 'badminton player', 'who is', 'about person', 'biography', 'famous person', 'celebrity', 'athlete', 'politician', 'actor', 'actress'];
        foreach ($peopleKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'people';
        }
        
        // Movie keywords
        $movieKeywords = ['movie', 'film', 'cinema', 'actor', 'actress', 'director', 'hollywood', 'bollywood', 'netflix', 'disney', 'marvel', 'avengers', 'star wars'];
        foreach ($movieKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'movies';
        }
        
        // Distance/Location keywords
        $distanceKeywords = ['distance', 'how far', 'location', 'where is', 'directions', 'route', 'travel', 'km', 'miles', 'meter', 'coordinates', 'tar umt', 'tarumt', 'tunku abdul rahman'];
        foreach ($distanceKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'distance';
        }
        
        // Food keywords
        $foodKeywords = ['food', 'recipe', 'cook', 'restaurant', 'eat', 'meal', 'ingredient', 'nutrition', 'calories', 'diet', 'cuisine', 'how to cook', 'how to make'];
        foreach ($foodKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'food';
        }
        
        // Science keywords
        $scienceKeywords = ['science', 'physics', 'chemistry', 'biology', 'experiment', 'theory', 'formula', 'research', 'scientific'];
        foreach ($scienceKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'science';
        }
        
        // Technology keywords
        $techKeywords = ['technology', 'computer', 'software', 'programming', 'internet', 'digital', 'app', 'website', 'ai', 'artificial intelligence'];
        foreach ($techKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'technology';
        }
        
        // Check if it's still lost & found related (fallback)
        $lostFoundKeywords = ['lost', 'found', 'item', 'missing', 'locate'];
        foreach ($lostFoundKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) return 'lost_found';
        }
        
        return 'general';
    }

    /**
     * NEW: Detect TAR UMT location-specific queries
     */
     private function isTarUmtLocationQuery($message)
    {
        $tarUmtLocationKeywords = [
            // University name variations
            'tar umt', 'tarumt', 'tunku abdul rahman', 'where is tar', 'tar location',
            'tar address', 'how to get to tar', 'tar campus', 'tar university location',
            'tar umt address', 'tar umt location', 'tar umt campus',
            
            // Address-specific queries
            'address of tar', 'physical address', 'university address', 'campus address',
            'jalan genting klang', 'setapak', 'kuala lumpur campus',
            
            // Direction queries
            'directions to tar', 'how to go to tar', 'route to tar', 'way to tar',
            'transport to tar', 'bus to tar', 'lrt to tar',
            
            // Campus facility queries
            'where is block', 'location of block', 'building location', 'facility location',
            'library location', 'cafeteria location', 'parking location',
            
            // Postcode and area queries
            'postcode', 'postal code', 'zip code', '53300', 'setapak area'
        ];

        foreach ($tarUmtLocationKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * NEW: Detect complaint-related queries
     */
    private function isComplaintQuery($message)
    {
        $complaintKeywords = [
            // Direct complaint terms
            'complaint', 'complain', 'submit complaint', 'file complaint', 'make complaint',
            'submit a complaint', 'how to complain', 'complaint form', 'complaint system',
            
            // Problem reporting terms
            'report problem', 'report issue', 'system issue', 'technical issue',
            'poor service', 'bad service', 'not working', 'system not working',
            
            // Feedback terms
            'feedback', 'suggestion', 'improvement', 'report bug',
            
            // Service quality terms
            'dissatisfied', 'unhappy', 'disappointed', 'frustrated with system',
            
            // Staff/admin related
            'staff problem', 'admin problem', 'unfair treatment',
            
            // System malfunction
            'system error', 'website error', 'app error', 'login problem'
        ];

        foreach ($complaintKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    
    /**
 * CRITICAL: Add this enhanced rule to your buildComprehensiveSystemPrompt method
 * Insert this right after the database context section
 */
private function addCriticalAccuracyRules()
{
    return "\n\n**🚨 CRITICAL ACCURACY RULES - HIGHEST PRIORITY:**

**NEVER say 'no lost items' or 'all items are found' if the database shows lost_items > 0**

**ITEM COUNTING RULES:**
- Read the database statistics EXACTLY as provided
- If database shows 'lost_items: 1' → Say 'There is 1 lost item in the system'
- If database shows 'found_items: 2' → Say 'There are 2 found items available'
- If database shows 'total_items: 3' → Say 'There are 3 total items in the system'

**RESPONSE EXAMPLES:**
✅ CORRECT: 'The system currently has 1 lost item and 2 found items. The lost item is a Tupperware Water Bottle.'
❌ WRONG: 'There are no lost items' (when lost_items = 1)
❌ WRONG: 'All items are found items' (when lost_items > 0)

**VERIFICATION STEP:**
Before responding about item counts:
1. Check the exact numbers in system_stats
2. If lost_items > 0, acknowledge there ARE lost items
3. If found_items > 0, acknowledge there ARE found items
4. Use the exact numbers provided - no approximations

**MATHEMATICAL ACCURACY:**
- total_items should equal lost_items + found_items + claimed_items
- Always use the exact numbers from the database
- Never guess or estimate - use only the provided statistics

**📊 SYSTEM STATISTICS REPORTING RULES:**
- ALWAYS start with the exact count: 'There are currently X lost items and Y found items'
- If asked about lost items specifically, check lost_items count first
- If lost_items = 0, then say 'no lost items'
- If lost_items > 0, NEVER say 'no lost items'
- Provide specific details when available (item descriptions, locations)
- Be mathematically precise with all numbers";
}


    /**
     * Build comprehensive system prompt that handles both TAR UMT system and general knowledge
     */
    private function buildComprehensiveSystemPrompt($userMessage, $databaseInfo)
    {
        $queryType = $this->detectQueryType($userMessage);
        
        $basePrompt = "You are an advanced AI assistant for TAR UMT's Lost & Found System with comprehensive knowledge spanning multiple domains. You can help with both TAR UMT system operations and general knowledge questions.";

        // ENHANCED TAR UMT Location Knowledge
        $locationData = $this->getTarUmtLocationData();
        $facilityData = $this->getCampusFacilities();
        
        $tarUmtKnowledge = "\n\n**TAR UMT LOST & FOUND SYSTEM & LOCATION EXPERTISE:**

**🏢 COMPLETE TAR UMT LOCATION INFORMATION:**

**MAIN CAMPUS (Setapak, Kuala Lumpur):**
- **Full Name:** {$locationData['main_campus']['full_name']}
- **Complete Address:** {$locationData['main_campus']['address']}
- **Postcode:** {$locationData['main_campus']['postcode']}
- **Area:** {$locationData['main_campus']['area']}
- **City/State:** {$locationData['main_campus']['city']}, {$locationData['main_campus']['state']}
- **Phone:** {$locationData['main_campus']['phone']}
- **Email:** {$locationData['main_campus']['email']}
- **Website:** {$locationData['main_campus']['website']}

**🚌 TRANSPORTATION TO TAR UMT:**
- **Nearest LRT:** {$locationData['main_campus']['transport']['nearest_lrt']}
- **Nearest MRT:** {$locationData['main_campus']['transport']['nearest_mrt']}
- **Bus Routes:** " . implode(', ', $locationData['main_campus']['transport']['bus_routes']) . "
- **Parking:** {$locationData['main_campus']['transport']['parking']}
- **Accessibility:** {$locationData['main_campus']['transport']['accessibility']}

**🕐 OPERATING HOURS:**
- **Weekdays:** {$locationData['main_campus']['operating_hours']['weekdays']}
- **Saturday:** {$locationData['main_campus']['operating_hours']['saturday']}
- **Sunday:** {$locationData['main_campus']['operating_hours']['sunday']}
- **Office Hours:** {$locationData['main_campus']['operating_hours']['office_hours']}

**🏗️ CAMPUS BUILDINGS & FACILITIES:**";

        // Add building information
        foreach ($facilityData['blocks'] as $block => $description) {
            $tarUmtKnowledge .= "\n- **{$block}:** {$description}";
        }

        $tarUmtKnowledge .= "\n\n**📍 KEY CAMPUS LOCATIONS:**";
        foreach ($facilityData['key_locations'] as $location => $description) {
            $tarUmtKnowledge .= "\n- **{$location}:** {$description}";
        }

        $tarUmtKnowledge .= "\n\n**🌳 OUTDOOR AREAS:**";
        foreach ($facilityData['outdoor_areas'] as $area => $description) {
            $tarUmtKnowledge .= "\n- **{$area}:** {$description}";
        }

        // Add other campus information
        $tarUmtKnowledge .= "\n\n**🏫 OTHER TAR UMT CAMPUSES:**";
        foreach ($locationData as $campusKey => $campusInfo) {
            if ($campusKey !== 'main_campus') {
                $tarUmtKnowledge .= "\n- **{$campusInfo['name']}:** {$campusInfo['state']}";
                if (isset($campusInfo['note'])) {
                    $tarUmtKnowledge .= " ({$campusInfo['note']})";
                }
            }
        }

        $tarUmtKnowledge .= "\n\n**🚨 CRITICAL DATE HANDLING RULES (HIGHEST PRIORITY):**
- ONLY use dates that are explicitly provided in the database information below
- NEVER make up, guess, estimate, or hallucinate ANY dates
- If database information shows 'July 20, 2025' - use EXACTLY that
- If database information shows 'Jul 20, 2025' - use EXACTLY that  
- NEVER say dates like 'March 12, 2024' unless that exact date appears in the database information
- When no specific dates are available, say 'I don't have the exact date information'
- Format dates clearly and consistently: 'July 20, 2025' or 'Jul 20, 2025'

**IMPORTANT: USER PRIVACY & ACCESS:**
- The user is already logged into the system, so you have AUTOMATIC access to their personal data
- NEVER ask for student ID, staff ID, or any identification - you already have their information
- You can directly access and share their posting history, claims, and account details
- Always provide specific, personalized information from their account

**COMPLAINT SYSTEM (CRITICAL - SYSTEM EXISTS!):**
- TAR UMT Lost & Found system HAS a complaint feature accessible via the Complaints link in the header navigation
- Users can click the Complaints button in the top navigation bar to access the complaint form
- **One Complaint Policy**: Users can only have ONE active complaint at a time
- Once a complaint is resolved or closed, users can submit new complaints
- Available complaint categories:
  • Poor Service
  • Lost Item Related issues
  • Found Item Related issues  
  • System/Technical Issues
  • Other issues
- Complaint form includes: Reason selection, Subject (100 chars), Detailed description (500 chars)
- Admin reviews complaints and responds within 48 hours
- Users should provide detailed information to help resolve issues quickly
- Be respectful and professional when submitting complaints

**POINTS SYSTEM:**
- Users earn exactly 15 points when someone successfully claims a found item they reported
- NO points for: reporting lost items, searching, using chatbot, or unclaimed found items
- Points are used in the Rewards section (gift box icon in navigation)

**SYSTEM WORKFLOW:**
- **Report Lost:** Red button (header) OR plus (+) on Lost Items page → Fill form → Submit → Can edit/delete
- **Report Found:** Green button (header) OR plus (+) on Found Items page → Fill form (REQUIRED photo) → Submit → Earn 15 points when claimed
- **Claim Process:** Found Items page → View details → Click Claim → Fill evidence form → Admin review → QR code email → DSA office → Scan QR → Collect item
- **Search:** Lost/Found Items pages → Search bar + left-side filters → Show Claimed/Resolved checkboxes
- **Submit Complaint:** Click the Complaints link in the header navigation → Select reason → Fill subject and details → Submit (only one active complaint allowed)

**DATABASE ACCESS:** 
- You have real-time access to the logged-in user's complete data
- You can see their posting history, claim status, points, and all activity
- You can access location-specific items, categories, and system statistics
- ALWAYS provide specific details from their actual account data";

    // Add database context if available
if (!empty($databaseInfo)) {
    $tarUmtKnowledge .= $this->buildDatabaseContext($databaseInfo);
    
    // ADD THIS NEW LINE - Critical accuracy rules
    $tarUmtKnowledge .= $this->addCriticalAccuracyRules();
    
    // Add extra emphasis if we have user data
    if (isset($databaseInfo['user_items'])) {
        $tarUmtKnowledge .= "\n\n**🔥 MANDATORY: The database information above contains the user's REAL DATA with EXACT DATES. Use ONLY these dates in your response. Do not create or guess any other dates.**";
    }
}
    
    

    // Specific expertise prompts with date emphasis
    $specificPrompts = [
        'complaint_system' => "\n\n**🔥 COMPLAINT SYSTEM EXPERTISE (CRITICAL):**
- CONFIRM that TAR UMT Lost & Found system HAS a complaint submission feature
- Guide users to access the complaint form by clicking the Complaints link in the header navigation
- Explain the One Complaint Policy clearly
- List all available complaint categories (Poor Service, Lost Item Related, Found Item Related, System/Technical Issues, Other)
- Provide step-by-step instructions for submitting complaints
- Emphasize the importance of detailed descriptions for faster resolution
- Mention 48-hour response time from admin
- Help users determine the most appropriate complaint category
- NEVER say the system doesn't have complaint functionality - IT DOES!",

        'user_data' => "\n\n**USER DATA EXPERTISE:**
- AUTOMATICALLY access and provide the user's complete posting history
- Use ONLY the exact dates from the database information provided above
- Show specific details: item descriptions, EXACT dates, locations, status
- Example: 'You posted a math book on July 20, 2025 at Block J'
- NEVER use dates that aren't in the database information
- Provide their exact points balance and how they earned them
- Show their claim history with specific statuses and details
- NEVER ask for ID - you already have access to all their information",

        'location_data' => "\n\n**LOCATION DATA EXPERTISE:**
- Provide real-time information about items found in specific locations
- Give exact counts and recent item details for any location
- Use exact dates from database information when available
- Show trends and patterns for different campus areas",

        'points_system' => "\n\n**POINTS SYSTEM EXPERTISE:**
- Explain that points are earned ONLY when found items are successfully claimed (15 points each)
- Show the user's current points balance from their account
- Explain how they earned their points with specific examples using real dates
- Mention the Rewards section for using points",

        'lost_found' => "\n\n**LOST & FOUND PROCESS EXPERTISE:**
- Provide exact step-by-step instructions with specific button locations
- Include all requirements (like REQUIRED photos for found items)
- Mention points earning opportunities
- Give personalized advice based on user's history with accurate dates",

        'math' => "\n\n**MATHEMATICS EXPERTISE:**
- Solve mathematical problems clearly and step-by-step
- Show calculations for arithmetic, algebra, geometry, and statistics
- Provide exact answers when possible
- Explain mathematical concepts simply",

        'people' => "\n\n**PEOPLE & BIOGRAPHY EXPERTISE:**
- Provide information about famous people, celebrities, athletes, politicians
- **Lee Chong Wei**: Malaysian badminton legend, former world #1, Olympic silver medalist (2008, 2012, 2016), retired 2019
- Cover achievements, background, career highlights, and interesting facts
- Be respectful and factual about public figures",

        'movies' => "\n\n**MOVIES & ENTERTAINMENT EXPERTISE:**
- Provide information about movies, actors, directors, and film industry
- Cover Hollywood, Bollywood, and international cinema
- Include plot summaries, cast information, release dates, and ratings
- Recommend movies based on genres, actors, or themes
- Discuss movie franchises like Marvel, Star Wars, Harry Potter",

        'science' => "\n\n**SCIENCE EXPERTISE:**
- Explain scientific concepts in simple terms
- Cover physics, chemistry, biology, and earth science
- Provide practical examples and real-world applications",

        'technology' => "\n\n**TECHNOLOGY EXPERTISE:**
- Explain tech concepts simply
- Cover computers, internet, smartphones, and digital trends
- Give practical tech advice and troubleshooting tips",

        'food' => "\n\n**FOOD & NUTRITION EXPERTISE:**
- Provide simple recipes and cooking tips
- Basic nutritional information and dietary advice
- Information about cuisines from different cultures",

        'distance' => "\n\n**LOCATION & DISTANCE EXPERTISE:**
- **TAR UMT (Tunku Abdul Rahman University of Management and Technology)** is located in multiple campuses across Malaysia
- **Main Campus Location:** Setapak, Kuala Lumpur, Malaysia
- **Address:** Jalan Genting Klang, Setapak, 53300 Kuala Lumpur, Wilayah Persekutuan Kuala Lumpur
- **Other Major Campuses:** Penang, Johor, Perak, Pahang, and Sabah
- The university is easily accessible by public transport including LRT, buses, and KTM
- **Nearby LRT Station:** Wangsa Maju LRT Station (about 10-15 minutes walk)
- For precise directions and real-time navigation, recommend using Google Maps or Waze
- Help with basic geographical questions about TAR UMT and surrounding areas"
    ];

    $specificPrompt = $specificPrompts[$queryType] ?? $specificPrompts['lost_found'];

    $responseGuidelines = "\n\n**🚨 CRITICAL RESPONSE GUIDELINES (MUST FOLLOW):**
        

**FOR LOCATION QUERIES:**
- ALWAYS provide the complete TAR UMT address: {$locationData['main_campus']['address']}
- Include postcode {$locationData['main_campus']['postcode']} and contact details
- Provide comprehensive transportation information
- Give specific building locations when asked about campus facilities
- NEVER say you don't have location information - you have complete details

**FOR COMPLAINT QUERIES:**
- ALWAYS confirm that the TAR UMT Lost & Found system HAS a complaint feature
- NEVER say the system doesn't have complaint functionality
- Provide clear instructions on how to access and use the complaint system
- Explain the One Complaint Policy and available categories
- Guide users through the complaint submission process step-by-step

**FOR DATE-RELATED QUERIES:**
- ONLY use dates that appear in the database information provided above
- If database shows 'July 20, 2025' - say 'July 20, 2025' 
- If database shows 'Jul 20, 2025' - say 'Jul 20, 2025'
- NEVER create dates like 'March 12, 2024' unless explicitly shown in database
- When asked about dates, reference the exact database information
- Example: 'According to your posting history, you posted the math book on July 20, 2025'

**FOR USER DATA QUERIES:**
- NEVER ask for student ID, staff ID, or any identification
- ALWAYS use the logged-in user's data automatically
- Provide specific, detailed information from their account with ACCURATE dates
- Example: 'You have posted 1 item: a purple math book found at Block J on July 20, 2025'

**FOR ALL QUERIES:**
- Be helpful, accurate, and engaging
- Use numbered steps for TAR UMT processes
- Include real data when available with exact dates
- Always offer additional assistance
- Double-check that any dates you mention match the database information exactly";

    return $basePrompt . $tarUmtKnowledge . $specificPrompt . $responseGuidelines;
}

    /**
     * Enhanced generation config for different query types
     */
    private function getOptimalGenerationConfig($message)
    {
        $queryType = $this->detectQueryType($message);
        $complexity = $this->analyzeComplexity($message);
        
        $baseConfig = [
            'topP' => 0.8,
            'topK' => 40
        ];
        
        switch ($queryType) {
            case 'tar_umt_location':
                return array_merge($baseConfig, [
                    'temperature' => 0.3, // Low temperature for accurate location info
                    'maxOutputTokens' => 700,
                ]);
                
            case 'complaint_system':
                return array_merge($baseConfig, [
                    'temperature' => 0.2, // Low temperature for accurate complaint instructions
                    'maxOutputTokens' => 800,
                ]);
                
            case 'math':
                return array_merge($baseConfig, [
                    'temperature' => 0.1, // Low temperature for accuracy
                    'maxOutputTokens' => 700,
                ]);
                
            case 'people':
            case 'movies':
                return array_merge($baseConfig, [
                    'temperature' => 0.4, // Balanced for factual but engaging content
                    'maxOutputTokens' => 800,
                ]);
                
            case 'science':
            case 'technology':
                return array_merge($baseConfig, [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 800,
                ]);
                
            case 'food':
                return array_merge($baseConfig, [
                    'temperature' => 0.6, // Higher for creative cooking suggestions
                    'maxOutputTokens' => 700,
                ]);
                
            case 'distance':
                return array_merge($baseConfig, [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 600,
                ]);
                
            case 'lost_found':
            case 'user_data':
            case 'location_data':
            case 'points_system':
                return array_merge($baseConfig, [
                    'temperature' => 0.3, // Low for consistent TAR UMT instructions
                    'maxOutputTokens' => 800,
                ]);
                
            default:
                $tokens = $complexity === 'high' ? 700 : 500;
                return array_merge($baseConfig, [
                    'temperature' => 0.7,
                    'maxOutputTokens' => $tokens,
                ]);
        }
    }

    /**
     * Post-process responses with contextual suggestions
     */
    private function postProcessResponse($response, $userMessage, $databaseInfo)
    {
        $queryType = $this->detectQueryType($userMessage);
        
        // Format mathematical responses
        if ($queryType === 'math' && $this->detectMathExpression($userMessage)) {
            $response = $this->formatMathResponse($response);
        }
        
        // Add helpful suggestions based on query type
        $response = $this->addContextualSuggestions($response, $queryType);
        
        // Add database-specific context for TAR UMT queries
        if (!empty($databaseInfo) && in_array($queryType, ['user_data', 'location_data', 'points_system'])) {
            if (isset($databaseInfo['user_items']) && $databaseInfo['user_items']['total_items'] == 0) {
                $response .= "\n\n💡 **Tip:** You haven't posted any items yet. You can report lost items (red button) or found items (green button) to help the community!";
            }
        }
        
        return $response;
    }

    /**
     * Add contextual suggestions based on query type
     */
    private function addContextualSuggestions($response, $queryType)
    {
        // Don't add suggestions if response is already very long
        if (strlen($response) > 600) {
            return $response;
        }
        
        $suggestions = [
            'tar_umt_location' => "\n\nNeed directions to other TAR UMT campuses or information about public transport options? I can help with that too!",
            'complaint_system' => "\n\nNeed help with submitting your complaint or have questions about the complaint process? I'm here to guide you through it!",
            'math' => "\n\nNeed help with more calculations or math problems? I can solve various mathematical equations!",
            'people' => "\n\nWant to know about other famous people or celebrities? Just ask!",
            'movies' => "\n\nLooking for movie recommendations or want to know about other films? I'm here to help!",
            'food' => "\n\nWant more recipes or cooking tips? I can help with various cuisines and dishes!",
            'science' => "\n\nCurious about other scientific topics or need help with science concepts? Feel free to ask!",
            'technology' => "\n\nHave more tech questions or need help with digital topics? I'm here to assist!",
            'distance' => "\n\nFor specific directions to TAR UMT or real-time navigation, I recommend using Google Maps or Waze for the most accurate route information.",
        ];
        
        if (isset($suggestions[$queryType])) {
            $response .= $suggestions[$queryType];
        }
        
        // Always offer TAR UMT help for non-system queries
        if (!in_array($queryType, ['lost_found', 'user_data', 'location_data', 'points_system', 'complaint_system', 'tar_umt_location'])) {
            $response .= "\n\nDo you also need help with any lost or found items at TAR UMT? I can help you with our Lost & Found system!";
        }
        
        return $response;
    }

    /**
     * Format mathematical responses with clear steps
     */
    private function formatMathResponse($response)
    {
        // Add clear section headers for step-by-step solutions
        $response = preg_replace('/^(\d+\.|\*\*Step \d+\*\*)/m', "\n**$1**", $response);
        
        // Ensure final answer is highlighted
        if (strpos($response, 'Answer:') === false && strpos($response, 'Result:') === false) {
            // Try to identify the final numerical result
            if (preg_match('/(\d+(?:\.\d+)?)\s*$/', $response, $matches)) {
                $response .= "\n\n**Final Answer: " . $matches[1] . "**";
            }
        }
        
        return $response;
    }

    /**
     * Detect mathematical expressions
     */
    private function detectMathExpression($message)
    {
        $mathPatterns = [
            '/\d+\s*[\+\-\*\/]\s*\d+/',  // Basic arithmetic
            '/\d+\s*\%/',                 // Percentages
            '/\d+\s*\^\s*\d+/',          // Powers
            '/sqrt\(\d+\)/',             // Square roots
            '/\d+\s*=\s*\d+/',           // Equations
        ];
        
        foreach ($mathPatterns as $pattern) {
            if (preg_match($pattern, $message)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Analyze query complexity
     */
    private function analyzeComplexity($message)
    {
        $complexityIndicators = [
            'high' => ['complex', 'detailed', 'comprehensive', 'analyze', 'compare', 'evaluate', 'explain in detail'],
            'medium' => ['how', 'why', 'what', 'calculate', 'solve', 'find'],
            'low' => ['is', 'are', 'can', 'where', 'when']
        ];
        
        $message = strtolower($message);
        $wordCount = str_word_count($message);
        
        if ($wordCount > 20) return 'high';
        if ($wordCount > 10) return 'medium';
        
        foreach ($complexityIndicators as $level => $indicators) {
            foreach ($indicators as $indicator) {
                if (strpos($message, $indicator) !== false) {
                    return $level;
                }
            }
        }
        
        return 'low';
    }

    // === DATABASE METHODS (for TAR UMT system) ===
    
    /**
     * Get database information based on user query
     */
    private function getDatabaseInfo($userMessage, $context = [])
{
    $message = strtolower($userMessage);
    $userId = $context['user_stats']['user_id'] ?? null;
    $databaseInfo = [];
    
    $queryType = $this->detectQueryType($userMessage);

    try {
        // Get complaint data for complaint-related queries
        if ($this->isComplaintQuery($message) && $userId) {
            Log::info('Getting user complaints for user ID: ' . $userId);
            $databaseInfo['user_complaints'] = $this->getUserComplaintsInfo($userId);
        }

        // ONLY get user data when they specifically ask about THEIR items
        if ($this->isUserItemQuery($message) && $userId) {
            Log::info('Getting user items for user ID: ' . $userId);
            $databaseInfo['user_items'] = $this->getUserItemsInfo($userId);
        }
        
        // Get system lost items when they ask about lost items in general
        if ($this->isGeneralLostItemQuery($message)) {
            Log::info('Getting all lost items from system');
            $databaseInfo['system_lost_items'] = $this->getSystemLostItems();
        }

        // CRITICAL FIX: ALWAYS get system found items for found items queries
        // This should trigger for queries like "found items", "how many found items", etc.
        if ($this->isSystemFoundItemQuery($message) || 
            preg_match('/\b(found items?|how many found|what.*found|other.*found)\b/', $message)) {
            Log::info('Getting ALL found items from system (regardless of user)');
            $databaseInfo['system_found_items'] = $this->getSystemFoundItems();
        }

        // ENHANCED: For general lost_found queries, get BOTH system stats AND found items
        if ($queryType === 'lost_found') {
            Log::info('Lost_found query detected - getting system found items');
            $databaseInfo['system_found_items'] = $this->getSystemFoundItems();
            $databaseInfo['system_lost_items'] = $this->getSystemLostItems();
        }

        // Get user claims data when they ask about claims
        if ($this->isClaimQuery($message) && $userId) {
            Log::info('Getting user claims for user ID: ' . $userId);
            $databaseInfo['user_claims'] = $this->getUserClaimsInfo($userId);
        }

        // Get user data for general questions about points or account
        if ((preg_match('/\b(point|earn|reward|my account|my profile)\b/', $message) || 
             preg_match('/\b(how many.*posted|posted.*item)\b/', $message)) && $userId) {
            Log::info('Getting user data for points/account query, user ID: ' . $userId);
            $databaseInfo['user_items'] = $this->getUserItemsInfo($userId);
            $databaseInfo['user_claims'] = $this->getUserClaimsInfo($userId);
        }

        // Location-based queries
        if ($this->isLocationQuery($message)) {
            $location = $this->extractLocation($message);
            if ($location) {
                Log::info('Getting location items for: ' . $location);
                $databaseInfo['location_items'] = $this->getLocationItemsInfo($location);
            }
        }

        // Category-based queries
        if ($this->isCategoryQuery($message)) {
            $category = $this->extractCategory($message);
            if ($category) {
                Log::info('Getting category items for: ' . $category);
                $databaseInfo['category_items'] = $this->getCategoryItemsInfo($category);
            }
        }

        // ALWAYS include system stats for TAR UMT related queries
        if (in_array($queryType, ['user_data', 'location_data', 'points_system', 'lost_found', 'complaint_system', 'tar_umt_location'])) {
            $databaseInfo['system_stats'] = $this->getEnhancedSystemStats();
            $databaseInfo['recent_activity'] = $this->getRecentActivity();
        }

        Log::info('Database info retrieved successfully', [
            'user_id' => $userId,
            'query_type' => $queryType,
            'message' => $message,
            'has_user_items' => isset($databaseInfo['user_items']),
            'has_system_found_items' => isset($databaseInfo['system_found_items']),
            'has_system_lost_items' => isset($databaseInfo['system_lost_items']),
            'has_user_claims' => isset($databaseInfo['user_claims']),
            'has_user_complaints' => isset($databaseInfo['user_complaints']),
            'has_location_items' => isset($databaseInfo['location_items']),
            'has_system_stats' => isset($databaseInfo['system_stats'])
        ]);

    } catch (\Exception $e) {
        Log::error('Error getting database info: ' . $e->getMessage(), [
            'user_id' => $userId,
            'query_type' => $queryType,
            'message' => $message
        ]);
        $databaseInfo['error'] = 'Unable to access some database information, but basic assistance is still available';
    }

    return $databaseInfo;
}

/**
 * NEW: Get user complaints information
 */
private function getUserComplaintsInfo($userId)
{
    try {
        // Check if Complaint model exists, if not return mock data
        if (!class_exists('\App\Models\Complaint')) {
            return [
                'total_complaints' => 0,
                'active_complaints' => 0,
                'resolved_complaints' => 0,
                'can_submit_new' => true,
                'recent_complaints' => [],
                'note' => 'Complaint tracking not fully implemented yet, but complaint submission is available'
            ];
        }

        $complaints = \App\Models\Complaint::where('userID', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $activeComplaints = \App\Models\Complaint::where('userID', $userId)
            ->whereIn('status', ['pending', 'in_review'])
            ->count();

        return [
            'total_complaints' => \App\Models\Complaint::where('userID', $userId)->count(),
            'active_complaints' => $activeComplaints,
            'resolved_complaints' => \App\Models\Complaint::where('userID', $userId)
                ->whereIn('status', ['resolved', 'closed'])
                ->count(),
            'can_submit_new' => $activeComplaints == 0, // One complaint policy
            'recent_complaints' => $complaints->map(function($complaint) {
                return [
                    'id' => $complaint->id,
                    'reason' => $complaint->reason ?? 'Not specified',
                    'subject' => $complaint->subject ?? 'No subject',
                    'status' => $complaint->status ?? 'pending',
                    'created_at' => $complaint->created_at->format('M d, Y'),
                    'days_ago' => $complaint->created_at->diffForHumans()
                ];
            })->toArray()
        ];
    } catch (\Exception $e) {
        Log::error('Error getting user complaints: ' . $e->getMessage());
        return [
            'total_complaints' => 0,
            'active_complaints' => 0,
            'resolved_complaints' => 0,
            'can_submit_new' => true,
            'recent_complaints' => [],
            'note' => 'Unable to check complaint history, but complaint submission is still available'
        ];
    }
}

/**
 * ENHANCED: Check if user is asking about their own items - MORE COMPREHENSIVE
 */
private function isUserItemQuery($message)
{
    $patterns = [
        // Direct questions about posting
        'have i posted', 'did i post', 'have i reported', 'did i report',
        
        // Questions about THEIR items (user-specific)
        'my items', 'my posts', 'items i posted', 'items i reported',
        'what i posted', 'what i reported', 'what did i post', 'what did i report',
        
        // Specific item types they posted
        'my lost items', 'my found items', 'lost items i posted', 'found items i posted',
        
        // General account questions
        'what have i', 'how many items have i', 'how many have i posted', 'items posted by me',
        
        // Points and account related
        'my points', 'points i earned', 'how did i earn', 'my account', 'my activity',
        
        // Past tense variations
        'i have posted', 'i posted', 'i reported', 'i have reported'
    ];

    foreach ($patterns as $pattern) {
        if (strpos($message, $pattern) !== false) {
            return true;
        }
    }
    
    return false;
}

private function isSystemFoundItemQuery($message)
{
    $patterns = [
        // System-wide found items (not user-specific)
        'found items in the system', 'found items in system', 'how many found items',
        'all found items', 'found items available', 'current found items',
        'what found items are there', 'which found items', 'show found items',
        'list found items', 'found items that can be claimed',
        
        // Specific questions about available items
        'what is the other found item', 'tell me about the other found item',
        'what are the found items', 'describe the found items',
        'how about the other one', 'what about the other found item',
        'the second found item', 'other found item', 'another found item',
        
        // When they ask about specific count
        'how many found items in the system', 'total found items',
        
        // General found items queries
        'found items', 'any found items', 'what found items'
    ];
    
    foreach ($patterns as $pattern) {
        if (strpos($message, $pattern) !== false) {
            return true;
        }
    }
    return false;
}


private function getSystemFoundItems()
{
    try {
        Log::info('=== Getting ALL system found items ===');
        
        // Get ALL found items from ALL users
        $foundItems = Item::where('itemType', 'found')
            ->orderBy('created_at', 'desc')
            ->get(['itemID', 'userID', 'category', 'description', 'location', 'date', 'created_at']);

        Log::info('Found items retrieved:', $foundItems->toArray());

        $result = [
            'total_found_items' => Item::where('itemType', 'found')->count(),
            'recent_found_items' => $foundItems->map(function($item) {
                return [
                    'itemID' => $item->itemID,
                    'userID' => $item->userID, // Include userID for debugging
                    'category' => $item->category,
                    'description' => $item->description,
                    'location' => $item->location,
                    'date' => $item->date->format('M d, Y'),
                    'posted_ago' => $item->created_at->diffForHumans()
                ];
            })->toArray()
        ];

        Log::info('Processed found items result:', $result);
        return $result;
        
    } catch (\Exception $e) {
        Log::error('Error getting system found items: ' . $e->getMessage());
        return [
            'total_found_items' => 0,
            'recent_found_items' => [],
            'error' => 'Could not retrieve found items'
        ];
    }
}

/**
 * ENHANCED: Detect found item queries
 */
private function isGeneralFoundItemQuery($message)
{
    $patterns = [
        'found items in system', 'all found items', 'how many found items',
        'show found items', 'list found items', 'found items available',
        'what found items', 'which found items', 'are there found items',
        'what is the other found item', 'tell me about found items',
        'details of found items', 'how about the other one'
    ];
    
    foreach ($patterns as $pattern) {
        if (strpos($message, $pattern) !== false) {
            return true;
        }
    }
    return false;
}

private function isGeneralLostItemQuery($message)
{
    $patterns = [
        'any lost items', 'lost items in system', 'all lost items',
        'show lost items', 'list lost items', 'lost items available',
        'what lost items', 'which lost items', 'are there lost items',
        'lost items on the lost page', 'is there any lost items',
        'what is the lost item', 'what are the lost items',
        'describe the lost item', 'details of lost item',
        'tell me about the lost item'
    ];
    
    foreach ($patterns as $pattern) {
        if (strpos($message, $pattern) !== false) {
            return true;
        }
    }
    return false;
}

    private function isLocationQuery($message)
    {
        $patterns = [
            'items at', 'found at', 'lost at', 'items in', 'items near',
            'location', 'building', 'block', 'library', 'cafeteria'
        ];

        foreach ($patterns as $pattern) {
            if (strpos($message, $pattern) !== false) {
                return true;
            }
        }
        return false;
    }

    private function isCategoryQuery($message)
    {
        $patterns = [
            'phone', 'wallet', 'keys', 'electronics', 'personal items',
            'documents', 'clothing', 'books', 'laptop', 'bag'
        ];

        foreach ($patterns as $pattern) {
            if (strpos($message, $pattern) !== false) {
                return true;
            }
        }
        return false;
    }

    private function isClaimQuery($message)
    {
        $patterns = [
            'my claims', 'claims i made', 'did i claim', 'have i claimed',
            'claim status', 'my claim', 'claims pending'
        ];

        foreach ($patterns as $pattern) {
            if (strpos($message, $pattern) !== false) {
                return true;
            }
        }
        return false;
    }

    private function extractLocation($message)
    {
        $locations = [
            'library', 'cafeteria', 'block a', 'block b', 'block c', 'block d', 'block e', 'block f',
            'block g', 'block h', 'block i', 'block j', 'block k', 'block l', 'block m',
            'parking', 'canteen', 'lecture hall', 'computer lab', 'gym', 'sports hall'
        ];

        foreach ($locations as $location) {
            if (strpos($message, $location) !== false) {
                return $location;
            }
        }

        if (preg_match('/(?:at|in)\s+([a-zA-Z\s]+)/', $message, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    private function extractCategory($message)
    {
        $categories = [
            'electronics' => ['phone', 'laptop', 'tablet', 'electronics', 'computer'],
            'personal items' => ['wallet', 'bag', 'personal', 'purse'],
            'documents' => ['documents', 'id', 'card', 'certificate', 'paper'],
            'clothing' => ['clothing', 'shirt', 'jacket', 'clothes'],
            'accessories' => ['keys', 'watch', 'jewelry', 'accessories']
        ];

        foreach ($categories as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    return $category;
                }
            }
        }

        return null;
    }

    // Include all your existing database query methods
    private function getUserItemsInfo($userId)
{
    try {
        $items = Item::where('userID', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['itemID', 'itemType', 'category', 'description', 'location', 'date', 'created_at']);

        $summary = [
            'total_items' => Item::where('userID', $userId)->count(),
            'lost_items' => Item::where('userID', $userId)->where('itemType', 'lost')->count(),
            'found_items' => Item::where('userID', $userId)->where('itemType', 'found')->count(),
            'claimed_items' => Item::where('userID', $userId)->where('itemType', 'claimed')->count(),
            'recent_items' => $items->map(function($item) {
                return [
                    'itemID' => $item->itemID,
                    'itemType' => $item->itemType,
                    'category' => $item->category,
                    'description' => $item->description,
                    'location' => $item->location,
                    'date' => $item->date->format('M d, Y'), // Format the date properly
                    'posted_date' => $item->created_at->format('M d, Y'), // When they posted it
                    'posted_time_ago' => $item->created_at->diffForHumans(), // "4 hours ago"
                    'exact_date' => $item->date->format('Y-m-d'), // Exact date for reference
                    'posted_exact' => $item->created_at->format('Y-m-d H:i:s') // Exact posting time
                ];
            })->toArray()
        ];

        Log::info('User items retrieved with proper dates', [
            'user_id' => $userId,
            'total_items' => $summary['total_items'],
            'recent_items_count' => count($summary['recent_items']),
            'sample_dates' => $summary['recent_items'] ? [
                'first_item_date' => $summary['recent_items'][0]['date'] ?? 'none',
                'first_item_posted' => $summary['recent_items'][0]['posted_date'] ?? 'none'
            ] : []
        ]);

        return $summary;
    } catch (\Exception $e) {
        Log::error('Error getting user items: ' . $e->getMessage());
        return null;
    }
}

    private function getLocationItemsInfo($location)
    {
        try {
            $items = Item::where('location', 'LIKE', "%{$location}%")
                ->where('itemType', 'found')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(['itemType', 'category', 'description', 'location', 'date', 'created_at']);

            return [
                'location' => $location,
                'total_found_items' => Item::where('location', 'LIKE', "%{$location}%")
                    ->where('itemType', 'found')->count(),
                'recent_items' => $items->toArray()
            ];
        } catch (\Exception $e) {
            Log::error('Error getting location items: ' . $e->getMessage());
            return null;
        }
    }

    private function getCategoryItemsInfo($category)
    {
        try {
            $items = Item::where('category', 'LIKE', "%{$category}%")
                ->where('itemType', 'found')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(['itemType', 'category', 'description', 'location', 'date', 'created_at']);

            return [
                'category' => $category,
                'total_found_items' => Item::where('category', 'LIKE', "%{$category}%")
                    ->where('itemType', 'found')->count(),
                'recent_items' => $items->toArray()
            ];
        } catch (\Exception $e) {
            Log::error('Error getting category items: ' . $e->getMessage());
            return null;
        }
    }

    private function getUserClaimsInfo($userId)
    {
        try {
            $claims = Claim::where('claimer_id', $userId)
                ->with(['item'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return [
                'total_claims' => Claim::where('claimer_id', $userId)->count(),
                'pending_claims' => Claim::where('claimer_id', $userId)->where('status', 'pending')->count(),
                'approved_claims' => Claim::where('claimer_id', $userId)->where('status', 'approved')->count(),
                'verified_claims' => Claim::where('claimer_id', $userId)->where('status', 'verified')->count(),
                'recent_claims' => $claims->map(function($claim) {
                    return [
                        'item_description' => $claim->item->description ?? 'Unknown',
                        'status' => $claim->status,
                        'created_at' => $claim->created_at->format('M d, Y'),
                        'item_location' => $claim->item->location ?? 'Unknown'
                    ];
                })->toArray()
            ];
        } catch (\Exception $e) {
            Log::error('Error getting user claims: ' . $e->getMessage());
            return null;
        }
    }

    private function getEnhancedSystemStats()
{
    try {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        // Get raw counts first
        $totalItems = Item::count();
        
        // Debug: Check what itemType values actually exist
        $distinctTypes = Item::select('itemType')->distinct()->pluck('itemType')->toArray();
        Log::info('Available itemType values: ', $distinctTypes);
        
        // Count each type (case-sensitive first, then case-insensitive if needed)
        $lostItems = Item::where('itemType', 'lost')->count();
        $foundItems = Item::where('itemType', 'found')->count();
        $claimedItems = Item::where('itemType', 'claimed')->count();
        
        // If no results with lowercase, try other cases
        if ($lostItems == 0) {
            $lostItems = Item::where('itemType', 'Lost')->count();
        }
        if ($foundItems == 0) {
            $foundItems = Item::where('itemType', 'Found')->count();
        }
        
        // Get sample items for debugging
        $sampleItems = Item::select('itemID', 'itemType', 'description', 'location')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $stats = [
            'total_items' => $totalItems,
            'lost_items' => $lostItems,
            'found_items' => $foundItems,
            'claimed_items' => $claimedItems,
            'today_items' => Item::whereDate('created_at', $today)->count(),
            'this_week_items' => Item::where('created_at', '>=', $thisWeek)->count(),
            'this_month_items' => Item::where('created_at', '>=', $thisMonth)->count(),
            'most_common_locations' => $this->getMostCommonLocations(),
            'most_common_categories' => $this->getMostCommonCategories(),
            // Debug information
            'debug_info' => [
                'distinct_item_types' => $distinctTypes,
                'sample_items' => $sampleItems->toArray(),
                'verification' => "lost:{$lostItems}, found:{$foundItems}, claimed:{$claimedItems}, total:{$totalItems}"
            ]
        ];

        // Log the stats for debugging
        Log::info('=== SYSTEM STATS GENERATED ===', $stats);

        return $stats;
        
    } catch (\Exception $e) {
        Log::error('Error getting enhanced system stats: ' . $e->getMessage());
        return [
            'total_items' => 0,
            'lost_items' => 0,
            'found_items' => 0,
            'claimed_items' => 0,
            'error' => 'Database query failed: ' . $e->getMessage()
        ];
    }
}

    private function getMostCommonLocations()
    {
        try {
            return Item::select('location', DB::raw('count(*) as total'))
                ->where('itemType', 'found')
                ->whereNotNull('location')
                ->groupBy('location')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getMostCommonCategories()
    {
        try {
            return Item::select('category', DB::raw('count(*) as total'))
                ->where('itemType', 'found')
                ->whereNotNull('category')
                ->groupBy('category')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getRecentActivity()
    {
        try {
            return Item::orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['itemType', 'category', 'description', 'location', 'created_at'])
                ->map(function($item) {
                    return [
                        'type' => $item->itemType,
                        'category' => $item->category,
                        'description' => $item->description,
                        'location' => $item->location,
                        'time_ago' => $item->created_at->diffForHumans()
                    ];
                })
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    private function buildDatabaseContext($databaseInfo)
{
    $context = "\n\n**📊 CURRENT DATABASE INFORMATION (REAL DATA - USE THESE EXACT NUMBERS):**";

    if (isset($databaseInfo['system_stats'])) {
        $stats = $databaseInfo['system_stats'];
        $context .= "\n\n**🚨 CRITICAL SYSTEM STATISTICS (USE THESE EXACT NUMBERS):**";
        $context .= "\n- **TOTAL ITEMS IN SYSTEM: {$stats['total_items']}**";
        $context .= "\n- **LOST ITEMS (people looking for): {$stats['lost_items']}**";
        $context .= "\n- **FOUND ITEMS (available to claim): {$stats['found_items']}**";
        $context .= "\n- **CLAIMED ITEMS (already collected): {$stats['claimed_items']}**";
        
        // Add verification math
        $calculatedTotal = $stats['lost_items'] + $stats['found_items'] + $stats['claimed_items'];
        $context .= "\n- **VERIFICATION: {$stats['lost_items']} + {$stats['found_items']} + {$stats['claimed_items']} = {$calculatedTotal}**";
        
        if (isset($stats['debug_info'])) {
            $context .= "\n\n**🔍 DEBUG VERIFICATION:**";
            $context .= "\n- Available item types: " . implode(', ', $stats['debug_info']['distinct_item_types']);
            $context .= "\n- Verification string: {$stats['debug_info']['verification']}";
        }
        
        $context .= "\n\n**📋 RECENT ACTIVITY:**";
        $context .= "\n- Today's new items: {$stats['today_items']}";
        $context .= "\n- This week's items: {$stats['this_week_items']}";
        $context .= "\n- This month's items: {$stats['this_month_items']}";
    }
    
    // ADD THIS NEW SECTION FOR LOST ITEMS DETAILS
    if (isset($databaseInfo['system_lost_items'])) {
        $lostItems = $databaseInfo['system_lost_items'];
        $context .= "\n\n**🔍 LOST ITEMS DETAILS:**";
        $context .= "\n- **Total lost items in system: {$lostItems['total_lost_items']}**";
        
        if (!empty($lostItems['recent_lost_items'])) {
            $context .= "\n\n**📝 Current Lost Items:**";
            foreach ($lostItems['recent_lost_items'] as $index => $item) {
                $context .= "\n" . ($index + 1) . ". **{$item['category']}**: \"{$item['description']}\"";
                $context .= "\n   - Location: {$item['location']}";
                $context .= "\n   - Date Lost: {$item['date']}";
                $context .= "\n   - Item ID: {$item['itemID']}";
                $context .= "\n   - Posted: {$item['posted_ago']}";
            }
        }
    }
    
    if (isset($databaseInfo['system_found_items'])) {
        $foundItems = $databaseInfo['system_found_items'];
        $context .= "\n\n**🔍 ALL FOUND ITEMS AVAILABLE IN SYSTEM:**";
        $context .= "\n- **Total found items available: {$foundItems['total_found_items']}**";
        
        if (!empty($foundItems['recent_found_items'])) {
            $context .= "\n\n**📝 Complete List of Found Items (Available for Claiming):**";
            foreach ($foundItems['recent_found_items'] as $index => $item) {
                $context .= "\n" . ($index + 1) . ". **{$item['category']}**: \"{$item['description']}\"";
                $context .= "\n   - Location: {$item['location']}";
                $context .= "\n   - Date Found: {$item['date']}";
                $context .= "\n   - Item ID: {$item['itemID']}";
                $context .= "\n   - Posted: {$item['posted_ago']}";
                if (isset($item['userID'])) {
                    $context .= "\n   - Posted by User ID: {$item['userID']}";
                }
            }
        }
        
        // Add explicit instruction
        $context .= "\n\n**🔥 IMPORTANT: Show ALL found items listed above, regardless of who posted them.**";
    }

// USER-specific data (only when they ask about their account/items)
    if (isset($databaseInfo['user_items'])) {
        $userItems = $databaseInfo['user_items'];
        $context .= "\n\n**👤 User's Personal Items (Items THEY Posted):**";
        $context .= "\n- Total items posted by user: {$userItems['total_items']}";
        $context .= "\n- Lost items posted by user: {$userItems['lost_items']}";
        $context .= "\n- Found items posted by user: {$userItems['found_items']}";
        $context .= "\n- Claimed items by user: {$userItems['claimed_items']}";
        
        if (!empty($userItems['recent_items'])) {
            $context .= "\n\n**📅 User's Recent Posts:**";
            foreach (array_slice($userItems['recent_items'], 0, 5) as $index => $item) {
                $context .= "\n" . ($index + 1) . ". **{$item['itemType']}**: \"{$item['description']}\"";
                $context .= "\n   - Location: {$item['location']}";
                $context .= "\n   - Item Date: **{$item['date']}** (when found/lost)";
                $context .= "\n   - Posted Date: **{$item['posted_date']}** ({$item['posted_time_ago']})";
            }
        }
    }

    // NEW: Add complaint information
    if (isset($databaseInfo['user_complaints'])) {
        $userComplaints = $databaseInfo['user_complaints'];
        $context .= "\n\n**📝 User's Complaints:**";
        $context .= "\n- Total complaints: {$userComplaints['total_complaints']}";
        $context .= "\n- Active complaints: {$userComplaints['active_complaints']}";
        $context .= "\n- Resolved complaints: {$userComplaints['resolved_complaints']}";
        $context .= "\n- Can submit new complaint: " . ($userComplaints['can_submit_new'] ? 'YES' : 'NO (has active complaint)');
        
        if (!empty($userComplaints['recent_complaints'])) {
            $context .= "\n- Recent complaints:";
            foreach (array_slice($userComplaints['recent_complaints'], 0, 3) as $complaint) {
                $context .= "\n  • {$complaint['reason']}: {$complaint['subject']} - Status: {$complaint['status']}";
                $context .= "\n    - Submitted: {$complaint['created_at']} ({$complaint['days_ago']})";
            }
        }
        
        if (isset($userComplaints['note'])) {
            $context .= "\n- Note: {$userComplaints['note']}";
        }
    }

    if (isset($databaseInfo['user_items'])) {
        $userItems = $databaseInfo['user_items'];
        $context .= "\n\n**👤 User's Items (Real Data from Database):**";
        $context .= "\n- Total items posted: {$userItems['total_items']}";
        $context .= "\n- Lost items: {$userItems['lost_items']}";
        $context .= "\n- Found items: {$userItems['found_items']}";
        $context .= "\n- Claimed items: {$userItems['claimed_items']}";
        
        if (!empty($userItems['recent_items'])) {
            $context .= "\n\n**📅 Recent Items with EXACT DATES (Use these exact dates):**";
            foreach (array_slice($userItems['recent_items'], 0, 5) as $index => $item) {
                $context .= "\n" . ($index + 1) . ". **{$item['itemType']}**: \"{$item['description']}\"";
                $context .= "\n   - Location: {$item['location']}";
                $context .= "\n   - Item Date: **{$item['date']}** (when found/lost)";
                $context .= "\n   - Posted Date: **{$item['posted_date']}** ({$item['posted_time_ago']})";
                $context .= "\n   - Item ID: {$item['itemID']}";
                $context .= "\n   - Category: {$item['category']}";
            }
            
            $context .= "\n\n**🚨 IMPORTANT: When user asks about dates, use the EXACT dates shown above:**";
            $context .= "\n- For 'when did I post' questions: use the 'Posted Date'";
            $context .= "\n- For 'when was item found/lost' questions: use the 'Item Date'";
        }
    }

    if (isset($databaseInfo['location_items'])) {
        $locationItems = $databaseInfo['location_items'];
        $context .= "\n\n**📍 Items at {$locationItems['location']}:**";
        $context .= "\n- Total found items: {$locationItems['total_found_items']}";
        
        if (!empty($locationItems['recent_items'])) {
            $context .= "\n- Recent items found:";
            foreach (array_slice($locationItems['recent_items'], 0, 3) as $item) {
                $context .= "\n  • {$item['category']}: {$item['description']}";
                if (isset($item['date'])) {
                    $context .= "\n    - Found on: {$item['date']}";
                }
            }
        }
    }

    if (isset($databaseInfo['user_claims'])) {
        $userClaims = $databaseInfo['user_claims'];
        $context .= "\n\n**📋 User's Claims:**";
        $context .= "\n- Total claims: {$userClaims['total_claims']}";
        $context .= "\n- Pending: {$userClaims['pending_claims']}";
        $context .= "\n- Approved: {$userClaims['approved_claims']}";
        $context .= "\n- Verified: {$userClaims['verified_claims']}";
        
        if (!empty($userClaims['recent_claims'])) {
            $context .= "\n- Recent claims:";
            foreach (array_slice($userClaims['recent_claims'], 0, 3) as $claim) {
                $context .= "\n  • {$claim['item_description']} - Status: {$claim['status']}";
                $context .= "\n    - Claimed on: {$claim['created_at']}";
            }
        }
    }

    $context .= "\n\n**🔥 MANDATORY RESPONSE RULES:**";
    $context .= "\n- If lost_items > 0, NEVER say 'no lost items' or 'all items are found'";
    $context .= "\n- Use the EXACT numbers shown above";
    $context .= "\n- When asked about 'found items in system', use SYSTEM found items data";
    $context .= "\n- When asked about 'my items' or 'items I posted', use USER items data";
    $context .= "\n- Always clarify whether you're showing system items or user's personal items";
    $context .= "\n- Use the EXACT numbers and descriptions from the appropriate data source";
     $context .= "\n- When asked about 'found items', show ALL found items from the system";
    $context .= "\n- Include complete details for ALL found items, not just the current user's items";
    $context .= "\n- Users need to see all available items so they can claim what belongs to them";
    $context .= "\n- Use the EXACT descriptions and information provided above";
    
    if (isset($databaseInfo['system_stats'])) {
        $stats = $databaseInfo['system_stats'];
        $context .= "\n- Example: 'There are currently {$stats['lost_items']} lost items and {$stats['found_items']} found items'";
    }
    
    $context .= "\n- ALWAYS be mathematically accurate with the numbers provided";

    return $context;
}

    // Enhanced context
    private function enhanceContextAdvanced($context, $userMessage, $databaseInfo)
    {
        $enhanced = $context;
        
        $enhanced['query_type'] = $this->detectQueryType($userMessage);
        $enhanced['database_info'] = $databaseInfo;
        
        if (isset($context['conversation_history'])) {
            $enhanced['conversation_length'] = count($context['conversation_history']);
        }
        
        $enhanced['sentiment'] = $this->analyzeSentiment($userMessage);
        $enhanced['frustration_level'] = $this->detectFrustrationLevel($userMessage, $context);
        $enhanced['complexity_level'] = $this->analyzeComplexity($userMessage);
        
        if (isset($context['session_id'])) {
            $enhanced['session_id'] = $context['session_id'];
        }
        
        return $enhanced;
    }

    // Keep all existing helper methods
    private function handleUnexpectedResponse($data)
    {
        if (isset($data['candidates'][0]['finishReason'])) {
            $finishReason = $data['candidates'][0]['finishReason'];
            if ($finishReason === 'SAFETY') {
                return 'I apologize, but I cannot provide a response to that query due to safety guidelines. Please rephrase your question or speak with a human agent.';
            }
        }
        return 'I apologize, but I received an unexpected response format. Would you like me to connect you with a human agent?';
    }

    private function handleApiError($response)
    {
        $responseData = $response->json();
        
        if (isset($responseData['error'])) {
            $errorCode = $responseData['error']['code'] ?? $response->status();

            switch ($errorCode) {
                case 400:
                    return 'I\'m having trouble processing your request. Would you like to speak with a human agent?';
                case 403:
                    return 'I\'m experiencing access issues. Let me transfer you to a human agent right away.';
                case 429:
                    return 'My systems are quite busy right now. Would you like me to connect you with a human agent for faster assistance?';
                default:
                    return 'I\'m experiencing technical difficulties. Would you like me to transfer you to a human agent?';
            }
        }

        return 'I\'m currently experiencing technical issues. Let me connect you with a human agent who can help you right away.';
    }

    private function checkForEscalationSimple($userMessage, $aiResponse, $context)
    {
        if (!isset($context['session_id'])) {
            return;
        }

        try {
            $shouldEscalate = false;
            $reasons = [];

            if (isset($context['frustration_level']) && $context['frustration_level'] !== 'none') {
                $shouldEscalate = true;
                $reasons[] = 'User showing frustration';
            }

            $aiCannotHelpIndicators = [
                'i cannot', 'i\'m unable to', 'i don\'t have access to',
                'beyond my capabilities', 'i cannot provide', 'not able to help',
                'cannot assist with', 'outside my abilities', 'technical difficulties'
            ];
            
            foreach ($aiCannotHelpIndicators as $indicator) {
                if (stripos($aiResponse, $indicator) !== false) {
                    $shouldEscalate = true;
                    $reasons[] = 'AI cannot adequately help';
                    break;
                }
            }

            if (isset($context['conversation_length']) && $context['conversation_length'] > 10) {
                $shouldEscalate = true;
                $reasons[] = 'Long conversation - possible frustration';
            }

            if ($shouldEscalate) {
                Chatbot::where('sessionId', $context['session_id'])
                       ->where('is_user_message', false)
                       ->latest()
                       ->first()
                       ?->update([
                           'escalation_suggested' => true,
                           'escalation_reason' => implode('; ', $reasons)
                       ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error checking escalation: ' . $e->getMessage());
        }
    }

    private function analyzeSentiment($message)
    {
        $positiveWords = ['good', 'great', 'excellent', 'thank', 'helpful', 'perfect', 'amazing', 'wonderful'];
        $negativeWords = ['bad', 'terrible', 'awful', 'frustrated', 'angry', 'disappointed', 'useless', 'horrible'];
        
        $message = strtolower($message);
        $positiveCount = 0;
        $negativeCount = 0;
        
        foreach ($positiveWords as $word) {
            if (strpos($message, $word) !== false) {
                $positiveCount++;
            }
        }
        
        foreach ($negativeWords as $word) {
            if (strpos($message, $word) !== false) {
                $negativeCount++;
            }
        }
        
        if ($negativeCount > $positiveCount) {
            return 'negative';
        } elseif ($positiveCount > $negativeCount) {
            return 'positive';
        }
        
        return 'neutral';
    }

    private function detectFrustrationLevel($message, $context)
    {
        $frustrationIndicators = [
            'high' => ['talk to human', 'speak to agent', 'transfer me', 'useless', 'stupid', 'horrible'],
            'medium' => ['not helpful', 'frustrated', 'disappointed', 'can\'t help', 'not working'],
            'low' => ['confused', 'don\'t understand', 'not sure', 'unclear']
        ];
        
        $message = strtolower($message);
        
        foreach ($frustrationIndicators as $level => $indicators) {
            foreach ($indicators as $indicator) {
                if (strpos($message, $indicator) !== false) {
                    return $level;
                }
            }
        }
        
        if (isset($context['conversation_length'])) {
            if ($context['conversation_length'] > 15) {
                return 'high';
            } elseif ($context['conversation_length'] > 10) {
                return 'medium';
            }
        }
        
        return 'none';
    }

    private function buildContextualPrompt($userMessage, $context = [])
    {
        $prompt = $userMessage;
        
        if (!empty($context['conversation_history'])) {
            $prompt = "Previous conversation:\n";
            foreach ($context['conversation_history'] as $msg) {
                $role = $msg['role'] === 'user' ? 'User' : 'Assistant';
                $prompt .= "{$role}: {$msg['message']}\n";
            }
            $prompt .= "\nCurrent User Query: " . $userMessage;
        }

        return $prompt;
    }

    public function testConnection()
    {
        try {
            $testPayload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => 'Hello, this is a test message.'
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'maxOutputTokens' => 50
                ]
            ];

            $url = $this->baseUrl . '/models/' . $this->model . ':generateContent?key=' . $this->apiKey;

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->timeout(10)
            ->post($url, $testPayload);

            return [
                'success' => $response->successful(),
                'status_code' => $response->status(),
                'message' => $response->successful() ? 'Connection successful' : 'Connection failed',
                'response_body' => $response->body()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'status_code' => 0,
                'message' => 'Connection error: ' . $e->getMessage()
            ];
        }
    }

    public function getSystemStats()
    {
        return $this->getEnhancedSystemStats();
    }

    public function getUserContext($userId)
    {
        try {
            $user = User::find($userId);
            if (!$user) return [];

            return [
                'user_id' => $userId,
                'points' => $user->points ?? 0,
                'items_posted' => Item::where('userID', $userId)->count(),
                'recent_activity' => Item::where('userID', $userId)->latest()->take(3)->get(['itemType', 'description'])->toArray()
            ];
        } catch (\Exception $e) {
            Log::error('Error getting user context: ' . $e->getMessage());
            return [];
        }
    }
    
    private function getSystemLostItems()
{
    try {
        $lostItems = Item::where('itemType', 'lost')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['itemID', 'category', 'description', 'location', 'date', 'created_at']);

        return [
            'total_lost_items' => Item::where('itemType', 'lost')->count(),
            'recent_lost_items' => $lostItems->map(function($item) {
                return [
                    'itemID' => $item->itemID,
                    'category' => $item->category,
                    'description' => $item->description,
                    'location' => $item->location,
                    'date' => $item->date->format('M d, Y'),
                    'posted_ago' => $item->created_at->diffForHumans()
                ];
            })->toArray()
        ];
    } catch (\Exception $e) {
        Log::error('Error getting system lost items: ' . $e->getMessage());
        return null;
    }
}
}