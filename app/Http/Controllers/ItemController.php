<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\Item;
use App\Models\Claim;
use App\Models\Status;
use App\Models\SearchBookmark;
use App\Models\User;
use App\Services\BlacklistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use App\Services\SimpleDuplicateBlocker;

class ItemController extends Controller {
    
    protected $duplicateBlocker;
    protected $blacklistService;
    
    public function __construct(BlacklistService $blacklistService)
    {
        $this->duplicateBlocker = new SimpleDuplicateBlocker();
        $this->blacklistService = $blacklistService;
    }
    
    /**
     * Check if user is blacklisted for item operations
     */
    private function checkBlacklistForItems()
    {
        if (!Auth::check()) {
            return null;
        }

        $user = Auth::user();
        $blacklistEntry = $this->blacklistService->isBlacklistedForItems(
            $user->userID,
            $user->userEmail,
            $user->userPhone ?? null,
            request()->ip()
        );

        return $blacklistEntry;
    }
    
    /**
     * AJAX endpoint for real-time duplicate checking
     */
    public function checkDuplicateAjax(Request $request)
    {
        try {
            // Validate basic required fields
            $request->validate([
                'description' => 'required|string|min:10|max:100',
                'category' => 'required|string',
                'itemType' => 'required|in:lost,found'
            ]);
            
            $itemData = [
                'description' => $request->description,
                'category' => $request->category,
                'color' => $request->color,
                'size' => $request->size,
                'location' => $request->location,
            ];
            
            $duplicateCheck = $this->duplicateBlocker->shouldBlockItem(
                auth()->id(),
                $itemData,
                $request->itemType
            );
            
            return response()->json([
                'is_duplicate' => $duplicateCheck['blocked'],
                'message' => $duplicateCheck['reason']
            ]);
            
        } catch (\Exception $e) {
            // Log the error but don't block the user
            \Log::error('Duplicate check failed: ' . $e->getMessage());
            
            return response()->json([
                'is_duplicate' => false,
                'message' => ''
            ]);
        }
    }

    /**
     * Display lost items page with search and filter functionality
     */
    public function lostItems(Request $request) {
    // Check if user wants to see resolved items
    $showResolved = $request->get('show_resolved', 'false') === 'true';
    
    if ($showResolved) {
        // Show only resolved items
        $query = Item::query()->where('itemType', 'resolved');
    } else {
        // Default: Only show 'lost' items, exclude 'resolved' items
        $query = Item::query()->where('itemType', 'lost');
    }

    // Get filter parameters
    $searchTerm = $request->get('search');
    $category = $request->get('category');
    $size = $request->get('size');
    $color = $request->get('color');
    // UPDATED: Get date range parameters instead of single date
    $dateFrom = $request->get('date_from');
    $dateTo = $request->get('date_to');
    $location = $request->get('location');
    $bookmarkId = $request->get('bookmark_id');

    // Load bookmark if specified
    $loadedBookmark = null;
    if ($bookmarkId && Auth::check()) {
        $userId = Auth::user()->userID;
        $loadedBookmark = SearchBookmark::where('user_id', $userId)->find($bookmarkId);
    }

    // Apply search term filter
    if ($searchTerm) {
        $query->where(function ($q) use ($searchTerm) {
            $q->where('description', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('category', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('color', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('location', 'LIKE', "%{$searchTerm}%");
        });
    }

    // Apply filters
    if ($category && $category !== 'all') {
        $query->where('category', $category);
    }

    if ($size && $size !== 'all') {
        $query->where('size', $size);
    }

    if ($color && $color !== 'all') {
        $query->where('color', $color);
    }

    // UPDATED: Apply date range filters instead of single date
    if ($dateFrom) {
        $query->whereDate('date', '>=', $dateFrom);
    }
    if ($dateTo) {
        $query->whereDate('date', '<=', $dateTo);
    }

    if ($location && $location !== 'all') {
        $query->where('location', 'LIKE', "%{$location}%");
    }

    // Sort options
    $sort = $request->get('sort', 'newest');
    switch ($sort) {
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        case 'date_desc':
            $query->orderBy('date', 'desc');
            break;
        case 'date_asc':
            $query->orderBy('date', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
            break;
    }

    // Get results with user relationship and linked item
    $items = $query->with(['user', 'linkedItem'])->paginate(12);

    // Get filter options based on what we're showing
    $filterItemTypes = $showResolved ? 'resolved' : 'lost';
    $filterOptions = $this->getFilterOptions($filterItemTypes);

    // Get user's bookmarks for lost items
    $userBookmarks = [];
    if (Auth::check()) {
        $userId = Auth::user()->userID;
        $userBookmarks = SearchBookmark::where('user_id', $userId)
                ->whereJsonContains('search_params->item_type', 'lost')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
    }

    // UPDATED: Pass date range parameters to view instead of single date
    return view('items.lost-items', compact(
                    'items',
                    'filterOptions',
                    'searchTerm',
                    'category',
                    'size',
                    'color',
                    'dateFrom',
                    'dateTo',
                    'location',
                    'userBookmarks',
                    'loadedBookmark',
                    'showResolved',
                    'sort'
    ));
}

    /**
     * Display found items page with search and filter functionality
     */
    public function foundItems(Request $request) {
    // Check if user wants to see claimed items
    $showClaimed = $request->get('show_claimed', 'false') === 'true';
    
    if ($showClaimed) {
        // Show ONLY claimed items when checkbox is checked
        $query = Item::query()->where('itemType', 'claimed');
    } else {
        // Default: Only show 'found' items, exclude 'claimed' items
        $query = Item::query()->where('itemType', 'found');
    }
    
    // Get filter parameters
    $searchTerm = $request->get('search');
    $category = $request->get('category');
    $size = $request->get('size');
    $color = $request->get('color');
    // UPDATED: Get date range parameters instead of single date
    $dateFrom = $request->get('date_from');
    $dateTo = $request->get('date_to');
    $location = $request->get('location');
    $bookmarkId = $request->get('bookmark_id');
    
    // Load bookmark if specified
    $loadedBookmark = null;
    if ($bookmarkId && Auth::check()) {
        $userId = Auth::user()->userID;
        $loadedBookmark = SearchBookmark::where('user_id', $userId)->find($bookmarkId);
    }
    
    // Apply search term filter
    if ($searchTerm) {
        $query->where(function ($q) use ($searchTerm) {
            $q->where('description', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('category', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('color', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('location', 'LIKE', "%{$searchTerm}%");
        });
    }
    
    // Apply filters
    if ($category && $category !== 'all') {
        $query->where('category', $category);
    }
    if ($size && $size !== 'all') {
        $query->where('size', $size);
    }
    if ($color && $color !== 'all') {
        $query->where('color', $color);
    }
    
    // UPDATED: Apply date range filters instead of single date
    if ($dateFrom) {
        $query->whereDate('date', '>=', $dateFrom);
    }
    if ($dateTo) {
        $query->whereDate('date', '<=', $dateTo);
    }
    
    if ($location && $location !== 'all') {
        $query->where('location', 'LIKE', "%{$location}%");
    }
    
    // Sort options
    $sort = $request->get('sort', 'newest');
    switch ($sort) {
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        case 'date_desc':
            $query->orderBy('date', 'desc');
            break;
        case 'date_asc':
            $query->orderBy('date', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
            break;
    }

    // Get results with user relationship
    $items = $query->with('user')->paginate(12);

    // Get filter options based on what we're showing
    $filterItemTypes = $showClaimed ? ['claimed'] : ['found'];
    $filterOptions = $this->getFilterOptions($filterItemTypes);

    // Get user's bookmarks for found items
    $userBookmarks = [];
    if (Auth::check()) {
        $userId = Auth::user()->userID;
        $userBookmarks = SearchBookmark::where('user_id', $userId)
                ->whereJsonContains('search_params->item_type', 'found')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
    }

    // UPDATED: Pass date range parameters to view instead of single date
    return view('items.found-items', compact(
                    'items',
                    'filterOptions',
                    'searchTerm',
                    'category',
                    'size',
                    'color',
                    'dateFrom',
                    'dateTo',
                    'location',
                    'userBookmarks',
                    'loadedBookmark',
                    'showClaimed',
                    'sort'
    ));
}

    /**
     * Show item submission form
     */
    public function create(Request $request) {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to report items.');
        }

        // NEW: Check if user is blacklisted for item operations
        $blacklistEntry = $this->checkBlacklistForItems();
        if ($blacklistEntry) {
            Log::warning("Blacklisted user attempted to access item creation form", [
                'user_id' => Auth::user()->userID,
                'email' => Auth::user()->userEmail,
                'blacklist_id' => $blacklistEntry->blacklistID,
                'blacklist_type' => $blacklistEntry->blacklist_type
            ]);

            return view('items.blocked', [
                'blacklist_entry' => $blacklistEntry,
                'action' => 'create'
            ]);
        }

        $itemType = $request->get('type', 'lost');
        return view('items.create', compact('itemType'));
    }

    /**
     * Store new item
     */
    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to report items.');
        }

        // NEW: Check if user is blacklisted for item operations
        $blacklistEntry = $this->checkBlacklistForItems();
        if ($blacklistEntry) {
            return redirect()->route('items.blocked')->with([
                'error' => 'You are restricted from reporting items.',
                'blacklist_entry' => $blacklistEntry
            ]);
        }

        $request->validate([
            'category' => 'required|string|max:20',
            'color' => 'nullable|string|max:30',
            'size' => 'nullable|string|max:30',
            'description' => 'required|string|max:100',
            'location' => 'required|string|max:50',
            'date' => 'required|date',
            'itemType' => 'required|in:lost,found',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // AUTOMATIC DUPLICATE CHECK - FINAL VALIDATION
        $itemData = [
            'description' => $request->description,
            'category' => $request->category,
            'color' => $request->color,
            'size' => $request->size,
            'location' => $request->location,
        ];
        
        $duplicateCheck = $this->duplicateBlocker->shouldBlockItem(
            auth()->id(),
            $itemData,
            $request->itemType
        );
        
        // If blocked, return error immediately
        if ($duplicateCheck['blocked']) {
            return back()
                ->withInput()
                ->withErrors(['duplicate' => $duplicateCheck['reason']]);
        }

        // If not blocked, proceed with normal item creation
        $item = new Item();
        $item->userID = auth()->id();
        $item->category = $request->category;
        $item->color = $request->color;
        $item->size = $request->size;
        $item->description = $request->description;
        $item->location = $request->location;
        $item->date = $request->date;
        $item->itemType = $request->itemType;

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageData = base64_encode(file_get_contents($file->getPathname()));
            $mimeType = $file->getMimeType();
            $item->imageUrl = 'data:' . $mimeType . ';base64,' . $imageData;
        }

        $item->save();

        // Log successful creation
        try {
            AuditLogController::logUserActivity(
                auth()->id(),
                'Item Created',
                "User created a new {$request->itemType} item: {$item->description}",
                null,
                $item->itemID
            );
        } catch (\Exception $e) {
            \Log::error('Failed to log item creation: ' . $e->getMessage());
        }

        // Create notifications (if you have this functionality)
        try {
            $this->createItemNotifications($item, auth()->user());
        } catch (\Exception $e) {
            \Log::error('Failed to create item notifications: ' . $e->getMessage());
        }

        // Auto-match: find potential matches and notify both parties
        try {
            $matchingService = new \App\Services\ItemMatchingService();
            $matches = $matchingService->findMatches($item);
            if ($matches->isNotEmpty()) {
                $matchingService->notifyMatches($item, $matches);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to run item matching: ' . $e->getMessage());
        }

        // Redirect with success
        if ($request->itemType === 'lost') {
            return redirect()->route('items.lost')->with('success', 'Lost item submitted successfully!');
        } else {
            return redirect()->route('items.found')->with('success', 'Found item submitted successfully!');
        }
    }

    /**
     * Process item claim submission - FIXED VERSION (Allow re-claiming after rejection)
     */
    public function submitClaim(Request $request, $id) {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to claim an item.'
            ], 401);
        }

        // Check if user is blacklisted for item operations
        $blacklistEntry = $this->checkBlacklistForItems();
        if ($blacklistEntry) {
            return response()->json([
                'success' => false,
                'message' => 'You are restricted from claiming items. Please check your account status.',
                'redirect' => route('items.blocked')
            ]);
        }

        $request->validate([
            'claim_message' => 'required|string|max:500',
            'evidence_description' => 'nullable|string|max:300',
            'evidence_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $item = Item::findOrFail($id);
            
            // Check if item is found type
            if ($item->itemType !== 'found') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only found items can be claimed.'
                ], 400);
            }
             
            // Prevent users from claiming their own posted items
            if ($item->userID == Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot claim an item that you posted yourself. If you need to edit or delete your posting, please contact the administrator.'
                ], 400);
            }

            // FIXED: Check if current user has any ACTIVE claims (exclude rejected claims)
            $userActiveClaim = Claim::where('item_id', $item->itemID)
                                  ->where('claimer_id', Auth::id())
                                  ->whereIn('status', ['pending', 'approved', 'verified', 'completed'])
                                  ->first();

            if ($userActiveClaim) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already have a ' . $userActiveClaim->status . ' claim for this item.'
                ], 400);
            }

            // FIXED: Check for OTHER users' active claims (exclude rejected claims)
            $otherActiveClaim = Claim::where('item_id', $item->itemID)
                                   ->where('claimer_id', '!=', Auth::id())
                                   ->whereIn('status', ['pending', 'approved', 'verified', 'completed'])
                                   ->first();

            if ($otherActiveClaim) {
                return response()->json([
                    'success' => false,
                    'message' => 'This item already has a ' . $otherActiveClaim->status . ' claim from another user. Please wait for the admin to process the existing claim.',
                    'claim_status' => $otherActiveClaim->status
                ], 400);
            }

            DB::beginTransaction();

            // OPTIONAL: Delete old rejected claims for this user (clean up)
            Claim::where('item_id', $item->itemID)
                 ->where('claimer_id', Auth::id())
                 ->where('status', 'rejected')
                 ->delete();

            // Handle evidence images
            $evidenceImages = [];
            if ($request->hasFile('evidence_images')) {
                foreach ($request->file('evidence_images') as $file) {
                    // Convert to base64 for storage
                    $imageData = base64_encode(file_get_contents($file->getPathname()));
                    $mimeType = $file->getMimeType();
                    $evidenceImages[] = 'data:' . $mimeType . ';base64,' . $imageData;
                }
            }

            // Create new claim
            $claim = Claim::create([
                'item_id' => $item->itemID,
                'claimer_id' => Auth::id(),
                'claim_message' => $request->claim_message,
                'evidence_description' => $request->evidence_description,
                'evidence_images' => json_encode($evidenceImages),
                'status' => 'pending'
            ]);

            // Log the claim submission
            AuditLogController::logUserActivity(
                Auth::id(),
                'Item Claim Submitted',
                "User submitted claim for item: {$item->description} (Claim ID: {$claim->id}). Previous rejected claims were cleared.",
                null,
                $item->itemID
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Your claim has been submitted successfully! Please wait for admin approval.',
                'claim_id' => $claim->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to submit claim: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit claim. Please try again.'
            ], 500);
        }
    }

    /**
     * Show the form for editing the item (only for item owner)
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }

        // Check if user is blacklisted for item operations
        $blacklistEntry = $this->checkBlacklistForItems();
        if ($blacklistEntry) {
            return view('items.blocked', [
                'blacklist_entry' => $blacklistEntry,
                'action' => 'edit'
            ]);
        }

        $item = Item::findOrFail($id);
        
        // Check if user is the owner of this item
        if ($item->userID != Auth::id()) {
            abort(403, 'Unauthorized access. You can only edit your own items.');
        }
        
        // CRITICAL: Block editing of resolved items
        if ($item->itemType === 'resolved') {
            return redirect()->back()->with('error', 'Cannot edit resolved items. The process has been completed and the item has been successfully returned to its owner.');
        }
        
        // Check if item has been claimed - prevent editing if claimed
        $existingClaim = Claim::where('item_id', $item->itemID)
                             ->whereIn('status', ['approved', 'verified', 'completed'])
                             ->first();
        
        if ($existingClaim) {
            return redirect()->back()->with('error', 'Cannot edit item that has been claimed.');
        }
        
        // Log edit access
        try {
            AuditLogController::logUserActivity(
                Auth::id(),
                'Item Edit Access',
                "User accessed edit form for their item: {$item->description} (ID: {$item->itemID})",
                null,
                $item->itemID
            );
        } catch (\Exception $e) {
            Log::error('Failed to log item edit access: ' . $e->getMessage());
        }
        
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified item (only for item owner) - COMPLETED WITH RESOLVED PROTECTION
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }

        // Check if user is blacklisted for item operations
        $blacklistEntry = $this->checkBlacklistForItems();
        if ($blacklistEntry) {
            return redirect()->route('items.blocked')->with([
                'error' => 'You are restricted from modifying items.',
                'blacklist_entry' => $blacklistEntry
            ]);
        }

        $item = Item::findOrFail($id);
        
        // Check if user is the owner of this item
        if ($item->userID != Auth::id()) {
            abort(403, 'Unauthorized access. You can only edit your own items.');
        }
        
        // CRITICAL: Block updating of resolved items
        if ($item->itemType === 'resolved') {
            return redirect()->back()->with('error', 'Cannot update resolved items. The process has been completed and the item has been successfully returned to its owner.');
        }
        
        // Check if item has been claimed - prevent editing if claimed
        $existingClaim = Claim::where('item_id', $item->itemID)
                             ->whereIn('status', ['approved', 'verified', 'completed'])
                             ->first();
        
        if ($existingClaim) {
            return redirect()->back()->with('error', 'Cannot edit item that has been claimed.');
        }
        
        $request->validate([
            'category' => 'required|string|max:20',
            'color' => 'nullable|string|max:30',
            'size' => 'nullable|string|max:30',
            'description' => 'required|string|max:100',
            'location' => 'required|string|max:50',
            'date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Store old values for logging
        $oldValues = [
            'category' => $item->category,
            'description' => $item->description,
            'location' => $item->location,
            'date' => $item->date,
            'color' => $item->color,
            'size' => $item->size,
        ];
        
        // Update item fields
        $item->category = $request->category;
        $item->color = $request->color;
        $item->size = $request->size;
        $item->description = $request->description;
        $item->location = $request->location;
        $item->date = $request->date;
        
        // Handle image upload if new image provided
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            // Convert image to base64 data URL
            $imageData = base64_encode(file_get_contents($file->getPathname()));
            $mimeType = $file->getMimeType();
            
            // Store as data URL in the existing imageUrl field
            $item->imageUrl = 'data:' . $mimeType . ';base64,' . $imageData;
        }
        
        $item->save();
        
        // Build change summary for logging
        $changes = [];
        foreach ($oldValues as $field => $oldValue) {
            if ($item->$field != $oldValue) {
                $changes[] = "{$field}: '{$oldValue}' → '{$item->$field}'";
            }
        }
        if ($request->hasFile('image')) {
            $changes[] = "Image updated";
        }
        
        // Log item update
        try {
            AuditLogController::logUserActivity(
                Auth::id(),
                'Item Updated',
                "User updated their {$item->itemType} item: {$item->description} (ID: {$item->itemID}). Changes: " . (empty($changes) ? "No changes" : implode(", ", $changes)),
                null,
                $item->itemID
            );
        } catch (\Exception $e) {
            Log::error('Failed to log item update: ' . $e->getMessage());
        }
        
        // Redirect based on item type with success message
        if ($item->itemType === 'lost') {
            return redirect()->route('items.lost')->with('success', 'Lost item updated successfully!');
        } elseif ($item->itemType === 'found') {
            return redirect()->route('items.found')->with('success', 'Found item updated successfully!');
        } else {
            // Fallback for any other item types
            return redirect()->route('items.my-items')->with('success', 'Item updated successfully!');
        }
    }

    /**
     * Remove the specified item (only for item owner) - COMPLETED WITH RESOLVED PROTECTION
     */
    public function destroy($id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to delete items.'
                ], 401);
            }

            // Check if user is blacklisted for item operations
            $blacklistEntry = $this->checkBlacklistForItems();
            if ($blacklistEntry) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are restricted from deleting items.',
                    'redirect' => route('items.blocked')
                ]);
            }

            $item = Item::findOrFail($id);
            
            // Check if user is the owner of this item
            if ($item->userID != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access. You can only delete your own items.'
                ], 403);
            }
            
            // CRITICAL: Block deletion of resolved items
            if ($item->itemType === 'resolved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete resolved items. The process has been completed and the item has been successfully returned to its owner. This maintains the integrity of our audit trail.'
                ], 400);
            }
            
            // Check if item has been claimed - prevent deletion if claimed
            $existingClaim = Claim::where('item_id', $item->itemID)
                                 ->whereIn('status', ['approved', 'verified', 'completed'])
                                 ->first();
            
            if ($existingClaim) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete item that has been claimed.'
                ], 400);
            }
            
            // Check if there are pending claims
            $pendingClaims = Claim::where('item_id', $item->itemID)
                                 ->where('status', 'pending')
                                 ->count();
            
            if ($pendingClaims > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete item with {$pendingClaims} pending claim(s). Please contact administrator or wait for claims to be processed."
                ], 400);
            }
            
            // Store item info for logging before deletion
            $itemInfo = [
                'id' => $item->itemID,
                'type' => $item->itemType,
                'description' => $item->description,
                'location' => $item->location,
                'category' => $item->category
            ];
            
            DB::beginTransaction();
            
            // Delete any rejected claims first (cleanup)
            $rejectedClaimsDeleted = Claim::where('item_id', $item->itemID)
                                         ->where('status', 'rejected')
                                         ->delete();
            
            // Delete the item
            $item->delete();
            
            // Log item deletion with additional details
            AuditLogController::logUserActivity(
                Auth::id(),
                'Item Deleted',
                "User deleted their {$itemInfo['type']} item: {$itemInfo['description']} at {$itemInfo['location']} (ID: {$itemInfo['id']})" . 
                ($rejectedClaimsDeleted > 0 ? ". Also cleaned up {$rejectedClaimsDeleted} rejected claim(s)." : ""),
                null,
                $itemInfo['id']
            );
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Item deleted successfully!' . 
                           ($rejectedClaimsDeleted > 0 ? " Also cleaned up {$rejectedClaimsDeleted} old rejected claim(s)." : ""),
                'item_type' => $itemInfo['type']
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found.'
            ], 404);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete item: ' . $e->getMessage(), [
                'item_id' => $id,
                'user_id' => Auth::id(),
                'error_trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete item. Please try again or contact support if the problem persists.'
            ], 500);
        }
    }

    /**
     * Show blocked page for blacklisted users
     */
    public function blocked()
    {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }

        $user = Auth::user();
        $blacklistEntry = $this->checkBlacklistForItems();

        return view('items.blocked', [
            'blacklist_entry' => $blacklistEntry
        ]);
    }

    /**
     * Submit appeal for item restrictions
     */
    public function submitAppeal(Request $request)
    {
        $request->validate([
            'blacklist_id' => 'required|exists:blacklist,blacklistID',
            'appeal_reason' => 'required|string|max:1000'
        ]);

        try {
            $this->blacklistService->processAppeal(
                $request->blacklist_id,
                $request->appeal_reason
            );

            return redirect()->back()->with('success', 'Your appeal has been submitted successfully. We will review it and contact you soon.');

        } catch (\Exception $e) {
            Log::error('Error submitting item restriction appeal: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while submitting your appeal. Please try again.');
        }
    }

    // === METHODS THAT DON'T NEED BLACKLIST CHECKS (VIEWING IS ALLOWED) ===

    /**
     * Show individual item details page
     */
    /**
     * Show individual item details page - UPDATED to handle rejected claims
     */
    public function show($id) {
        $item = Item::with(['user'])->findOrFail($id);
        
        // Check if item has been claimed (using your itemType enum)
        $isItemClaimed = ($item->itemType === 'claimed');
        
        // Initialize claim variables
        $userClaim = null;
        $existingClaim = null;
        $pendingClaim = null;
        $userRejectedClaim = null; // NEW: Track user's rejected claims
        $isOwnItem = false;
        
        if (auth()->check()) {
            $isOwnItem = ($item->userID == auth()->id());
            
            // UPDATED: Check if current user has any ACTIVE claim (exclude rejected)
            $userClaim = Claim::where('item_id', $item->itemID)
                              ->where('claimer_id', auth()->id())
                              ->whereIn('status', ['pending', 'approved', 'verified', 'completed'])
                              ->first();
            
            // NEW: Check if user has any rejected claims (for showing re-claim option)
            $userRejectedClaim = Claim::where('item_id', $item->itemID)
                                     ->where('claimer_id', auth()->id())
                                     ->where('status', 'rejected')
                                     ->orderBy('created_at', 'desc')
                                     ->first();
            
            // Check for any existing active claim (including pending)
            $existingClaim = Claim::where('item_id', $item->itemID)
                                 ->whereIn('status', ['approved', 'verified', 'completed'])
                                 ->first();
            
            // Check specifically for pending claims from other users
            $pendingClaim = Claim::where('item_id', $item->itemID)
                                ->where('status', 'pending')
                                ->where('claimer_id', '!=', auth()->id())
                                ->first();
        }

        // Log item view
        try {
            AuditLogController::logUserActivity(
                auth()->id(),
                'Item Viewed',
                "User viewed item: {$item->description} (ID: {$item->itemID})",
                null,
                $item->itemID
            );
        } catch (\Exception $e) {
            Log::error('Failed to log item view: ' . $e->getMessage());
        }
        
        // Find potential matches
        $potentialMatches = collect();
        try {
            $matchingService = new \App\Services\ItemMatchingService();
            $potentialMatches = $matchingService->findMatches($item);
        } catch (\Exception $e) {
            Log::error('Failed to find matches: ' . $e->getMessage());
        }

        return view('items.show', compact('item', 'userClaim', 'existingClaim', 'pendingClaim', 'userRejectedClaim', 'isItemClaimed', 'isOwnItem', 'potentialMatches'));
    }

    /**
     * Show item details in modal/popup format
     */
    public function showDetails($id) {
        $item = Item::with('user')->findOrFail($id);

        return response()->json([
                    'success' => true,
                    'item' => [
                        'id' => $item->itemID,
                        'category' => $item->category,
                        'description' => $item->description,
                        'color' => $item->color,
                        'size' => $item->size,
                        'location' => $item->location,
                        'date' => $item->date->format('M d, Y'),
                        'itemType' => $item->itemType,
                        'imageUrl' => $item->imageUrl,
                        'user' => [
                            'name' => $item->user->username ?? 'Anonymous',
                            'email' => $item->user->userEmail ?? ''
                        ],
                        'created_at' => $item->created_at->diffForHumans(),
                        'is_claimed' => $item->is_claimed,
                        'claim_status' => $item->claim_status
                    ]
        ]);
    }

    /**
     * Show user's claim status page
     */
    public function showClaimStatus($id) {
        $claim = Claim::with(['item', 'claimer', 'approvedBy', 'verifiedBy'])
                ->where('id', $id)
                ->where('claimer_id', auth()->id()) 
                ->firstOrFail();

        return view('auth.claim-status', compact('claim'));
    }

    /**
     * Show all user's claims
     */
    public function myClaims() {
        $claims = Claim::with(['item', 'approvedBy', 'verifiedBy'])
                ->where('claimer_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);

        return view('auth.my-claims', compact('claims'));
    }

    /**
     * Show user's own items (new method for managing personal posts)
     */
     public function myItems(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }
        
        $query = Item::where('userID', Auth::id());
        
        // Filter by item type if specified
        $itemType = $request->get('type', 'all');
        if ($itemType !== 'all') {
            $query->where('itemType', $itemType);
        }
        
        // Search filter
        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }
        
        $items = $query->orderBy('created_at', 'desc')->paginate(12);
        
        // Add claim status to each item
        $items->getCollection()->transform(function ($item) {
            $item->claim_count = Claim::where('item_id', $item->itemID)->count();
            $item->pending_claims = Claim::where('item_id', $item->itemID)->where('status', 'pending')->count();
            $item->has_approved_claim = Claim::where('item_id', $item->itemID)
                                            ->whereIn('status', ['approved', 'verified', 'completed'])
                                            ->exists();
            return $item;
        });
        
        return view('items.my-items', compact('items', 'itemType', 'search'));
    }

    // === HELPER METHODS ===

    /**
     * NEW: Create notification for admins when item is posted
     */
    private function createItemNotifications($item, $user) {
        try {
            $currentTimestamp = Carbon::now();

            // Format the notification message
            $itemTypeDisplay = ucfirst($item->itemType);
            $colorInfo = $item->color ? " ({$item->color})" : '';
            $sizeInfo = $item->size ? " - {$item->size}" : '';

            $message = "New {$itemTypeDisplay} Item: {$item->category}{$colorInfo}{$sizeInfo} - {$item->description} at {$item->location} by {$user->userName}";

            // Store additional data as JSON for click handling
            $notificationData = [
                'item_id' => $item->itemID,
                'item_type' => $item->itemType,
                'user_name' => $user->userName,
                'category' => $item->category,
                'location' => $item->location
            ];

            // Create notifications for ALL OTHER USERS (excluding the poster)
            $otherUsers = User::where('userStatus', 'active')
                    ->where('userID', '!=', $user->userID) // Exclude the user who posted
                    ->get();

            $userNotifications = [];
            foreach ($otherUsers as $otherUser) {
                $userNotifications[] = [
                    'userID' => $otherUser->userID,
                    'message' => $message,
                    'data' => json_encode($notificationData),
                    'timestamp' => $currentTimestamp,
                    'created_at' => $currentTimestamp,
                    'updated_at' => $currentTimestamp
                ];
            }

            // Bulk insert user notifications if there are any
            if (!empty($userNotifications)) {
                Notification::insert($userNotifications);
            }

            // Log the notification creation
            AuditLogController::logSystemActivity(
                    'Item Notifications Created',
                    "Notifications created for new {$item->itemType} item (ID: {$item->itemID}) posted by user {$user->userName} ({$user->userEmail}). Notified " . count($userNotifications) . " users."
            );

            Log::info("Notifications created for new {$item->itemType} item", [
                'item_id' => $item->itemID,
                'posted_by_user_id' => $user->userID,
                'item_type' => $item->itemType,
                'category' => $item->category,
                'location' => $item->location,
                'user_notifications' => count($userNotifications),
                'total_notifications' => count($userNotifications)
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating item notifications: ' . $e->getMessage(), [
                'item_id' => $item->itemID,
                'user_id' => $user->userID,
                'error' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get available filter options from database
     */
    private function getFilterOptions($itemTypes = null) {
        $query = Item::query();

        // Filter by item types if specified
        if ($itemTypes) {
            if (is_array($itemTypes)) {
                $query->whereIn('itemType', $itemTypes);
            } else {
                $query->where('itemType', $itemTypes);
            }
        }

        return [
            'categories' => $query->select('category')
                    ->distinct()
                    ->whereNotNull('category')
                    ->pluck('category')
                    ->sort()
                    ->values(),
            'sizes' => $query->select('size')
                    ->distinct()
                    ->whereNotNull('size')
                    ->pluck('size')
                    ->sort()
                    ->values(),
            'colors' => $query->select('color')
                    ->distinct()
                    ->whereNotNull('color')
                    ->pluck('color')
                    ->sort()
                    ->values(),
            'locations' => $query->select('location')
                    ->distinct()
                    ->whereNotNull('location')
                    ->pluck('location')
                    ->sort()
                    ->values()
        ];
    }

    public function updateItemStatus(Request $request, $id) {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
            'reason' => 'nullable|string|max:500'
        ]);

        $item = Item::findOrFail($id);
        $oldStatus = $item->status;
        $newStatus = Status::findOrFail($request->status_id);

        // Update item status
        $item->status_id = $request->status_id;
        $item->save();

        // Create new status entry for tracking
        try {
            Status::create([
                'name' => $newStatus->name,
                'description' => $request->reason ?: "Status changed to {$newStatus->name}",
                'color' => $newStatus->color,
                'status' => $newStatus->status,
                'userID' => Auth::id(),
                'itemId' => $item->itemID,
                'clientId' => $item->itemID,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create status change entry: ' . $e->getMessage());
        }

        // Log status change
        try {
            AuditLogController::logItemStatusChange(
                    $item->itemID,
                    $oldStatus ? $oldStatus->id : null,
                    $newStatus->id,
                    Auth::id(),
                    null,
                    "Item status changed from '" . ($oldStatus ? $oldStatus->name : 'Unknown') . "' to '{$newStatus->name}'" . ($request->reason ? ". Reason: {$request->reason}" : "")
            );
        } catch (\Exception $e) {
            Log::error('Failed to log status change: ' . $e->getMessage());
        }

        return response()->json([
                    'success' => true,
                    'message' => 'Item status updated successfully',
                    'new_status' => [
                        'id' => $newStatus->id,
                        'name' => $newStatus->name,
                        'color' => $newStatus->color
                    ]
        ]);
    }

    // Update the existing updateStatus method:
    public function updateStatus(Request $request, $id) {
        return $this->updateItemStatus($request, $id);
    }

    public function claim(Request $request, $id) {
        $item = Item::findOrFail($id);

        $item->update([
            'claimed_by' => Auth::id(),
            'claim_message' => $request->message,
            'status_id' => Status::where('name', 'Claimed')->first()->id
        ]);

        // Log item claim
        AuditLogController::logUserActivity(
                Auth::id(),
                'Item Claimed',
                "User claimed item: {$item->description}. Message: {$request->message}",
                $item->status_id,
                $item->id
        );

        return redirect()->back()->with('success', 'Item claimed successfully!');
    }

    public function getItemDisplayStatus($item) {
        // Check for any approved/verified claims
        $claim = Claim::where('item_id', $item->itemID)
                      ->whereIn('status', ['approved', 'verified', 'completed'])
                      ->first();
        
        if ($claim) {
            return [
                'is_claimed' => true,
                'status' => $claim->status,
                'status_text' => $this->getClaimStatusText($claim->status),
                'claim_id' => $claim->id
            ];
        }
        
        return [
            'is_claimed' => false,
            'status' => 'available',
            'status_text' => 'Available',
            'claim_id' => null
        ];
    }

    /**
     * Get user-friendly claim status text
     */
    private function getClaimStatusText($status) {
        return match($status) {
            'pending' => 'Claim Pending',
            'approved' => 'Claimed - Awaiting Collection',
            'verified' => 'Successfully Collected',
            'completed' => 'Completed',
            'rejected' => 'Available',
            default => 'Available'
        };
    }

    /**
     * Get notification count for admins
     */
    public static function getAdminNotificationCount() {
        try {
            return Notification::whereNull('userID')
                            ->where('timestamp', '>=', Carbon::now()->subDays(30))
                            ->count();
        } catch (\Exception $e) {
            Log::error('Failed to get admin notification count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get recent notifications for admins
     */
    public static function getRecentAdminNotifications($limit = 10) {
        try {
            return Notification::whereNull('userID')
                            ->orderBy('timestamp', 'desc')
                            ->limit($limit)
                            ->get();
        } catch (\Exception $e) {
            Log::error('Failed to get recent admin notifications: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Check if enhanced notification columns exist
     */
    private function checkEnhancedColumns() {
        try {
            $columns = \Schema::getColumnListing('notifications');
            return in_array('posted_by_user_id', $columns) &&
                    in_array('item_id', $columns) &&
                    in_array('notification_type', $columns) &&
                    in_array('is_read', $columns);
        } catch (\Exception $e) {
            Log::warning('Could not check notification table columns: ' . $e->getMessage());
            return false;
        }
    }
}