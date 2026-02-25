<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\SearchBookmark;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller {

    /**
     * Display search results with filters
     */
    public function index(Request $request) {
        $query = Item::query();

        // Get filter parameters
        $searchTerm = $request->get('search');
        $itemType = $request->get('item_type');
        $category = $request->get('category');
        $size = $request->get('size');
        $color = $request->get('color');
        $date = $request->get('date');
        $location = $request->get('location');
        $bookmarkId = $request->get('bookmark_id');

        // Load bookmark if specified
        $loadedBookmark = null;
        if ($bookmarkId && Auth::check()) {
            $userId = Auth::user()->userID;
            $loadedBookmark = SearchBookmark::where('user_id', $userId)->find($bookmarkId);

            // ADDED: Log bookmark usage
            if ($loadedBookmark) {
                try {
                    AuditLogController::logUserActivity(
                            $userId,
                            'Search Bookmark Loaded',
                            "User " . Auth::user()->username . " loaded bookmark '{$loadedBookmark->name}' from IP: " . $request->ip()
                    );
                } catch (\Exception $e) {
                    Log::error('Failed to log bookmark load: ' . $e->getMessage());
                }
            }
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
        if ($itemType && $itemType !== 'all') {
            $query->where('itemType', $itemType);
        }

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($size && $size !== 'all') {
            $query->where('size', $size);
        }

        if ($color && $color !== 'all') {
            $query->where('color', $color);
        }

        if ($date) {
            $query->whereDate('date', $date);
        }

        if ($location && $location !== 'all') {
            $query->where('location', 'LIKE', "%{$location}%");
        }

        // Get results with user relationship
        $items = $query->with('user')->orderBy('created_at', 'desc')->paginate(12);

        // Get filter options for dropdowns
        $filterOptions = $this->getFilterOptions();

        // Get user's bookmarks
        $userBookmarks = [];
        if (Auth::check()) {
            $userId = Auth::user()->userID; // Use your custom primary key
            $userBookmarks = SearchBookmark::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get();
        }

        return view('homepage', compact(
                        'items',
                        'filterOptions',
                        'searchTerm',
                        'itemType',
                        'category',
                        'size',
                        'color',
                        'date',
                        'location',
                        'userBookmarks',
                        'loadedBookmark'
        ));
    }

    /**
     * Save current search state as bookmark
     */
    public function saveBookmark(Request $request) {
        if (!Auth::check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'scroll_position' => 'integer|min:0'
        ]);

        $userId = Auth::user()->userID;
        $user = Auth::user();

        // Check if user already has a bookmark with this name
        $existingBookmark = SearchBookmark::where('user_id', $userId)
                ->where('name', $request->name)
                ->first();

        if ($existingBookmark) {
            return response()->json(['error' => 'A bookmark with this name already exists'], 422);
        }

        // Limit user to 20 bookmarks
        $bookmarkCount = SearchBookmark::where('user_id', $userId)->count();
        if ($bookmarkCount >= 20) {
            return response()->json(['error' => 'Maximum bookmark limit reached (20)'], 422);
        }

        try {
            // Use the model's createFromRequest method
            $bookmark = SearchBookmark::createFromRequest($request, $userId, $request->name);

            return response()->json([
                        'success' => true,
                        'message' => 'Bookmark saved successfully',
                        'bookmark' => [
                            'id' => $bookmark->id,
                            'name' => $bookmark->name,
                            'url' => $bookmark->url, // This will use the getUrlAttribute method
                            'created_at' => $bookmark->created_at->diffForHumans()
                        ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Bookmark creation failed: ' . $e->getMessage(), [
                'user_id' => $userId,
                'bookmark_name' => $request->name,
                'request_data' => $request->all()
            ]);

            return response()->json([
                        'error' => 'Failed to save bookmark: ' . $e->getMessage()
                            ], 500);
        }
    }

    /**
     * Delete a bookmark - FIXED VERSION
     */
    public function deleteBookmark($bookmarkId) {
        // Get the request object
        $request = request();
        
        if (!Auth::check()) {
            // ADDED: Log unauthorized bookmark delete attempt
            try {
                AuditLogController::logSystemActivity(
                        'Unauthorized Bookmark Delete Attempt',
                        "Unauthorized attempt to delete bookmark ID: {$bookmarkId} from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log unauthorized bookmark delete attempt: ' . $e->getMessage());
            }

            return response()->json(['error' => 'Authentication required'], 401);
        }

        $userId = Auth::user()->userID; // Use your custom primary key
        $user = Auth::user();
        
        // Find the bookmark that belongs to the authenticated user
        $bookmarkModel = SearchBookmark::where('user_id', $userId)
                                      ->where('id', $bookmarkId)
                                      ->first();

        if (!$bookmarkModel) {
            // ADDED: Log attempt to delete non-existent bookmark
            try {
                AuditLogController::logUserActivity(
                        $userId,
                        'Bookmark Not Found for Deletion',
                        "User {$user->username} attempted to delete non-existent bookmark ID: {$bookmarkId} from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log bookmark not found for deletion: ' . $e->getMessage());
            }

            return response()->json(['error' => 'Bookmark not found'], 404);
        }

        try {
            $bookmarkName = $bookmarkModel->name; // Store name before deletion
            $searchSummary = $this->getBookmarkSummary($bookmarkModel->search_params ?? []);

            $bookmarkModel->delete();

            // ADDED: Log successful bookmark deletion
            try {
                AuditLogController::logUserActivity(
                        $userId,
                        'Search Bookmark Deleted',
                        "User {$user->username} deleted bookmark '{$bookmarkName}' (Search: {$searchSummary}) from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log bookmark deletion: ' . $e->getMessage());
            }

            return response()->json([
                        'success' => true,
                        'message' => 'Bookmark deleted successfully'
            ]);
        } catch (\Exception $e) {
            // ADDED: Log bookmark deletion failure
            try {
                AuditLogController::logUserActivity(
                        $userId,
                        'Bookmark Deletion Failed',
                        "User {$user->username} failed to delete bookmark '{$bookmarkModel->name}' - Error: {$e->getMessage()} from IP: " . $request->ip()
                );
            } catch (\Exception $logError) {
                Log::error('Failed to log bookmark deletion failure: ' . $logError->getMessage());
            }

            Log::error('Bookmark deletion failed: ' . $e->getMessage(), [
                'user_id' => $userId,
                'bookmark_id' => $bookmarkId
            ]);

            return response()->json(['error' => 'Failed to delete bookmark: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get user's bookmarks
     */
    public function getBookmarks() {
        if (!Auth::check()) {
            // ADDED: Log unauthorized bookmarks access attempt
            try {
                AuditLogController::logSystemActivity(
                        'Unauthorized Bookmarks Access Attempt',
                        "Unauthorized attempt to access bookmarks from IP: " . request()->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log unauthorized bookmarks access: ' . $e->getMessage());
            }

            return response()->json(['error' => 'Authentication required'], 401);
        }

        $userId = Auth::user()->userID; // Use your custom primary key
        $user = Auth::user();

        try {
            $bookmarks = SearchBookmark::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($bookmark) {
                return [
            'id' => $bookmark->id,
            'name' => $bookmark->name,
            'url' => $bookmark->url,
            'created_at' => $bookmark->created_at->diffForHumans(),
            'search_summary' => $this->getBookmarkSummary($bookmark->search_params ?? [])
                ];
            });

            return response()->json($bookmarks);
        } catch (\Exception $e) {
            // ADDED: Log bookmarks retrieval failure
            try {
                AuditLogController::logUserActivity(
                        $userId,
                        'Bookmarks Retrieval Failed',
                        "User {$user->username} failed to retrieve bookmarks - Error: {$e->getMessage()} from IP: " . request()->ip()
                );
            } catch (\Exception $logError) {
                Log::error('Failed to log bookmarks retrieval failure: ' . $logError->getMessage());
            }

            Log::error('Bookmarks retrieval failed: ' . $e->getMessage(), [
                'user_id' => $userId
            ]);

            return response()->json(['error' => 'Failed to retrieve bookmarks'], 500);
        }
    }

    /**
     * Get available filter options from database
     */
    private function getFilterOptions() {
        return [
            'categories' => Item::select('category')
                    ->distinct()
                    ->whereNotNull('category')
                    ->pluck('category')
                    ->sort()
                    ->values(),
            'sizes' => Item::select('size')
                    ->distinct()
                    ->whereNotNull('size')
                    ->pluck('size')
                    ->sort()
                    ->values(),
            'colors' => Item::select('color')
                    ->distinct()
                    ->whereNotNull('color')
                    ->pluck('color')
                    ->sort()
                    ->values(),
            'locations' => Item::select('location')
                    ->distinct()
                    ->whereNotNull('location')
                    ->pluck('location')
                    ->sort()
                    ->values()
        ];
    }

    /**
     * Generate a summary of bookmark search parameters
     */
    private function getBookmarkSummary($searchParams) {
        $summary = [];

        if (!empty($searchParams['search'])) {
            $summary[] = "Search: " . $searchParams['search'];
        }

        if (!empty($searchParams['item_type']) && $searchParams['item_type'] !== 'all') {
            $summary[] = "Type: " . ucfirst($searchParams['item_type']);
        }

        if (!empty($searchParams['category']) && $searchParams['category'] !== 'all') {
            $summary[] = "Category: " . ucfirst($searchParams['category']);
        }

        if (!empty($searchParams['location']) && $searchParams['location'] !== 'all') {
            $summary[] = "Location: " . $searchParams['location'];
        }

        return empty($summary) ? 'All items' : implode(', ', $summary);
    }

    // Keep your existing methods (suggest, advancedSearch, etc.)

    /**
     * AJAX search for autocomplete
     */
    public function suggest(Request $request) {
        $term = $request->get('term');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $suggestions = Item::where('description', 'LIKE', "%{$term}%")
                ->orWhere('category', 'LIKE', "%{$term}%")
                ->orWhere('color', 'LIKE', "%{$term}%")
                ->select('description', 'category', 'color')
                ->limit(10)
                ->get()
                ->flatMap(function ($item) {
                    return [$item->description, $item->category, $item->color];
                })
                ->unique()
                ->filter(function ($value) use ($term) {
                    return stripos($value, $term) !== false;
                })
                ->values()
                ->take(5);

        return response()->json($suggestions);
    }

    public function advancedSearch(Request $request) {
        $query = Item::query();

        // Advanced date range filtering
        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('date', [$request->date_from, $request->date_to]);
        }

        // Multiple category selection
        if ($request->has('categories') && is_array($request->categories)) {
            $query->whereIn('category', $request->categories);
        }

        // Search within specific fields
        if ($request->has('search_field') && $request->has('search_term')) {
            $field = $request->search_field;
            $term = $request->search_term;

            if (in_array($field, ['description', 'category', 'color', 'location'])) {
                $query->where($field, 'LIKE', "%{$term}%");
            }
        }

        $items = $query->with('user')->paginate(12);
        $filterOptions = $this->getFilterOptions();

        return view('search.advanced', compact('items', 'filterOptions'));
    }

    public function logSearch(Request $request) {
        if ($request->has('search') && !empty($request->search)) {
            // Log search term to database for analytics
            \DB::table('search_logs')->insert([
                'search_term' => $request->search,
                'user_id' => auth()->id(),
                'results_count' => $this->getSearchResultsCount($request->search),
                'created_at' => now(),
            ]);
        }
    }

    public function exportResults(Request $request) {
        $query = $this->buildSearchQuery($request);
        $items = $query->with('user')->get();

        return Excel::download(new ItemsExport($items), 'search_results.xlsx');
    }
}