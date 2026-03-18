@extends('layouts.app')

@section('title', 'Found Items - Secure Lost & Found')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Hero Section with Search -->
    <div class="relative bg-gradient-to-r from-green-600 to-teal-600 text-white py-16">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative container mx-auto px-4">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold mb-4">Found Items</h1>
                <p class="text-xl opacity-90">Search for items that have been found and turned in</p>
            </div>
            
            <!-- Main Search Bar -->
            <div class="max-w-2xl mx-auto">
                <form method="GET" action="{{ route('items.found') }}" class="relative">
                    <div class="flex">
                        <input type="text" 
                               name="search" 
                               value="{{ $searchTerm }}"
                               placeholder="Search for found items (e.g., water bottle, phone, keys...)"
                               class="flex-1 px-6 py-4 text-gray-800 text-lg rounded-l-lg border-0 focus:outline-none focus:ring-4 focus:ring-white focus:ring-opacity-30"
                               id="searchInput">
                        <button type="submit" 
                                class="bg-white text-green-600 px-8 py-4 rounded-r-lg hover:bg-gray-100 transition-colors duration-200 font-semibold">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </div>
                    <!-- Hidden field to maintain item type -->
                    <input type="hidden" name="item_type" value="found">
                </form>
            </div>

            <!-- Bookmark Controls -->
            @auth
            <div class="max-w-2xl mx-auto mt-4 flex justify-center space-x-3">
                <button id="saveBookmarkBtn" 
                        class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-md hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                    <i class="fas fa-bookmark mr-2"></i>Save Search
                </button>
                
                @if($userBookmarks->count() > 0)
                <div class="relative">
                    <button id="bookmarksDropdownBtn" 
                            class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-md hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-history mr-2"></i>My Bookmarks ({{ $userBookmarks->count() }})
                    </button>
                    
                    <!-- Bookmarks Dropdown -->
                    <div id="bookmarksDropdown" class="hidden absolute top-full left-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-xl border dark:border-gray-700 z-50 max-h-96 overflow-y-auto">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Saved Searches</h3>
                        </div>
                        <div id="bookmarksList" class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($userBookmarks as $bookmark)
                            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 bookmark-item" data-bookmark-id="{{ $bookmark->id }}">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-800 dark:text-gray-100 truncate">{{ $bookmark->name }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $bookmark->created_at->diffForHumans() }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            @php
                                                $summary = [];
                                                if (!empty($bookmark->search_params['search'])) $summary[] = 'Search: ' . $bookmark->search_params['search'];
                                                if (!empty($bookmark->search_params['category']) && $bookmark->search_params['category'] !== 'all') $summary[] = 'Category: ' . ucfirst($bookmark->search_params['category']);
                                            @endphp
                                            {{ empty($summary) ? 'All found items' : implode(', ', $summary) }}
                                        </p>
                                    </div>
                                    <div class="flex space-x-2 ml-3">
                                        <a href="{{ $bookmark->url }}" 
                                           class="text-green-600 hover:text-green-800 transition-colors duration-200"
                                           title="Load bookmark">
                                            <i class="fas fa-external-link-alt text-sm"></i>
                                        </a>
                                        <button class="text-green-600 hover:text-green-800 transition-colors duration-200 delete-bookmark"
                                                data-bookmark-id="{{ $bookmark->id }}"
                                                title="Delete bookmark">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endauth
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <!-- Bookmark Restoration Notice -->
        @if($loadedBookmark)
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-bookmark text-blue-600 mr-3"></i>
                    <div>
                        <h4 class="font-medium text-blue-800">Bookmark Loaded: {{ $loadedBookmark->name }}</h4>
                        <p class="text-blue-600 text-sm">Search state restored from {{ $loadedBookmark->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-blue-400 hover:text-blue-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:w-1/4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/20 p-6 sticky top-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-6 flex items-center justify-between">
                        <span class="flex items-center">
                            <i class="fas fa-filter mr-2 text-green-600"></i>
                            Filters
                        </span>
                        @php
                            $activeFilters = collect(['category', 'size', 'color', 'date_from', 'date_to', 'location'])
                                ->filter(fn($f) => request($f) && request($f) !== 'all')->count();
                        @endphp
                        @if($activeFilters > 0)
                            <span class="bg-green-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $activeFilters }}</span>
                        @endif
                    </h3>
                    
                    <form method="GET" action="{{ route('items.found') }}" id="filterForm">
                        <input type="hidden" name="search" value="{{ $searchTerm }}">
                        <input type="hidden" name="item_type" value="found">
                        <!-- ADDED: Preserve show_claimed state in filters -->
                        <input type="hidden" name="show_claimed" value="{{ request('show_claimed', 'false') }}">
                        
                        <!-- Category Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Category</label>
                            <select name="category" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200" onchange="document.getElementById('filterForm').submit()">
                                <option value="all" {{ $category == 'all' || !$category ? 'selected' : '' }}>All Categories</option>
                                @foreach($filterOptions['categories'] as $cat)
                                    <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Size Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Size</label>
                            <select name="size" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200" onchange="document.getElementById('filterForm').submit()">
                                <option value="all" {{ $size == 'all' || !$size ? 'selected' : '' }}>All Sizes</option>
                                @foreach($filterOptions['sizes'] as $s)
                                    <option value="{{ $s }}" {{ $size == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Color Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Color</label>
                            <select name="color" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200" onchange="document.getElementById('filterForm').submit()">
                                <option value="all" {{ $color == 'all' || !$color ? 'selected' : '' }}>All Colors</option>
                                @foreach($filterOptions['colors'] as $c)
                                    <option value="{{ $c }}" {{ $color == $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date Filter -->
                        <!-- Date Filter - UPDATED to use date range -->
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Date Found</label>
    <div class="space-y-2">
        <!-- From Date -->
        <div>
            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">From Date</label>
            <input type="date"
                   name="date_from"
                   value="{{ request('date_from') }}"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200"
                   onchange="document.getElementById('filterForm').submit()">
        </div>
        
        <!-- To Date -->
        <div>
            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">To Date</label>
            <input type="date"
                   name="date_to"
                   value="{{ request('date_to') }}"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200"
                   onchange="document.getElementById('filterForm').submit()">
        </div>
    </div>
</div>

                        <!-- Location Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Location Found</label>
                            <select name="location" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200" onchange="document.getElementById('filterForm').submit()">
                                <option value="all" {{ $location == 'all' || !$location ? 'selected' : '' }}>All Locations</option>
                                @foreach($filterOptions['locations'] as $loc)
                                    <option value="{{ $loc }}" {{ $location == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Clear Filters Button -->
                        <div class="mt-6">
                            <a href="{{ route('items.found') }}" 
                               class="w-full bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-md transition-colors duration-200 text-center block">
                                <i class="fas fa-times mr-2"></i>Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Results Section -->
            <div class="lg:w-3/4">
                <!-- MODIFIED: Results Header with Toggle -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/20 p-6 mb-6">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Found Items</h2>
                            <p class="text-gray-600 dark:text-gray-300 mt-1">
                                {{ $items->total() }} {{ $items->total() == 1 ? 'item' : 'items' }} found
                                @if($searchTerm)
                                    for "<span class="font-semibold text-green-600">{{ $searchTerm }}</span>"
                                @endif
                            </p>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <!-- Sort Dropdown -->
                            <div class="flex items-center space-x-2">
                                <label class="text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap"><i class="fas fa-sort mr-1"></i>Sort:</label>
                                <select onchange="window.location.href=this.value" class="text-sm border border-gray-300 dark:border-gray-600 rounded-lg px-2 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 dark:text-gray-200">
                                    @php
                                        $currentParams = request()->except('sort', 'page');
                                        $sortOptions = [
                                            'newest' => 'Newest First',
                                            'oldest' => 'Oldest First',
                                            'date_desc' => 'Date Found (Latest)',
                                            'date_asc' => 'Date Found (Earliest)',
                                        ];
                                    @endphp
                                    @foreach($sortOptions as $value => $label)
                                        <option value="{{ route('items.found', array_merge($currentParams, ['sort' => $value])) }}" {{ $sort == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                Showing {{ $items->firstItem() }}-{{ $items->lastItem() }} of {{ $items->total() }}
                            </div>

                            <!-- ADDED: Show Claimed Items Toggle -->
                            <div class="flex items-center space-x-3 bg-gray-50 dark:bg-gray-700 p-3 rounded-lg border dark:border-gray-600">
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Show Claimed:</label>
                                <form method="GET" action="{{ route('items.found') }}" id="claimedToggleForm" class="inline">
    <!-- Preserve all current filters -->
    @if($searchTerm)<input type="hidden" name="search" value="{{ $searchTerm }}">@endif
    @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
    @if($size)<input type="hidden" name="size" value="{{ $size }}">@endif
    @if($color)<input type="hidden" name="color" value="{{ $color }}">@endif
    @if(request('date_from'))<input type="hidden" name="date_from" value="{{ request('date_from') }}">@endif
    @if(request('date_to'))<input type="hidden" name="date_to" value="{{ request('date_to') }}">@endif
    @if($location)<input type="hidden" name="location" value="{{ $location }}">@endif
    <input type="hidden" name="item_type" value="found">
    
    <label class="inline-flex items-center cursor-pointer">
        <input type="checkbox" 
               name="show_claimed" 
               value="true" 
               {{ request('show_claimed') === 'true' ? 'checked' : '' }}
               onchange="document.getElementById('claimedToggleForm').submit()"
               class="rounded border-gray-300 dark:border-gray-600 text-green-600 focus:ring-green-500 focus:ring-2">
        <span class="ml-2 text-sm text-gray-700 dark:text-gray-200">Show claimed items only</span>
    </label>
</form>
                            </div>
                        </div>
                    </div>

                    <!-- ADDED: Toggle Status Indicator -->
                    @if(request('show_claimed') === 'true')
<div class="mt-3 p-2 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-md">
    <p class="text-sm text-blue-700 dark:text-blue-300">
        <i class="fas fa-info-circle mr-1"></i>
        Showing only claimed items. Uncheck to see available found items.
    </p>
</div>
@else
<div class="mt-3 p-2 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-md">
    <p class="text-sm text-green-700 dark:text-green-300">
        <i class="fas fa-info-circle mr-1"></i>
        Showing only available found items. Check "Show Claimed" to see items that have been claimed by their owners.
    </p>
</div>
@endif
                </div>

                <!-- Recently Viewed Items -->
                <div id="recentlyViewedSection" class="hidden mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/20 p-4">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-3"><i class="fas fa-history mr-2 text-gray-400 dark:text-gray-500"></i>Recently Viewed</h3>
                        <div id="recentlyViewedItems" class="flex space-x-3 overflow-x-auto pb-2"></div>
                    </div>
                </div>
                <script>
                (function() {
                    const recent = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
                    if (recent.length === 0) return;
                    const section = document.getElementById('recentlyViewedSection');
                    const container = document.getElementById('recentlyViewedItems');
                    if (!section || !container) return;
                    section.classList.remove('hidden');
                    recent.slice(0, 6).forEach(item => {
                        const card = document.createElement('a');
                        card.href = item.url;
                        card.className = 'flex-shrink-0 w-40 bg-gray-50 rounded-lg p-3 hover:bg-blue-50 transition-colors border border-gray-100';
                        const typeColor = item.type === 'found' ? 'text-green-600' : 'text-red-600';
                        card.innerHTML = `
                            <p class="text-xs font-medium ${typeColor} mb-1">${item.type.charAt(0).toUpperCase() + item.type.slice(1)}</p>
                            <p class="text-sm text-gray-800 font-medium truncate">${item.description}</p>
                            <p class="text-xs text-gray-400 mt-1">${item.category}</p>
                        `;
                        container.appendChild(card);
                    });
                })();
                </script>

                <!-- Items Grid -->
                @if($items->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="itemsGrid">
                        @foreach($items as $item)
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/20 overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ $item->itemType === 'claimed' ? 'border-2 border-blue-200 dark:border-blue-700' : '' }}">
                                <!-- Item Image -->
                                <div class="h-48 bg-gray-200 dark:bg-gray-700 relative">
                                    @if($item->imageUrl)
                                        <img src="{{ $item->imageUrl }}" 
                                             alt="{{ $item->description }}" 
                                             class="w-full h-full object-cover {{ $item->itemType === 'claimed' ? 'opacity-80' : '' }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-gray-500">
                                            <div class="text-center">
                                                <i class="fas fa-image text-4xl mb-2"></i>
                                                <div class="text-xs">No image</div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <!-- MODIFIED: Item Type Badge with pending status support -->
                                    <div class="absolute top-3 left-3">
                                        @if($item->itemType === 'claimed')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 border border-blue-300 dark:border-blue-600">
                                                <i class="fas fa-handshake mr-1"></i>Claimed
                                            </span>
                                        @else
                                            @php
                                                // Check if there's a pending claim for this item
                                                $hasPendingClaim = \App\Models\Claim::where('item_id', $item->itemID)
                                                    ->where('status', 'pending')
                                                    ->exists();
                                            @endphp
                                            
                                            @if($hasPendingClaim)
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300 border border-orange-300 dark:border-orange-600">
                                                    <i class="fas fa-clock mr-1"></i>Pending Claim
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">
                                                    Found Item
                                                </span>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- YOUR ITEM BADGE -->
                                    @auth
                                        @if($item->userID == auth()->id())
                                        <div class="absolute top-3 right-3">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 border border-purple-200">
                                                <i class="fas fa-user mr-1"></i>Your Item
                                            </span>
                                        </div>
                                        @endif
                                    @endauth
                                </div>

                                <!-- Item Details -->
                                <div class="p-4">
                                    <div class="mb-2">
                                        <h3 class="font-semibold text-gray-800 dark:text-gray-100 text-lg truncate {{ $item->itemType === 'claimed' ? 'text-gray-600 dark:text-gray-300' : '' }}">{{ $item->description }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">Category: {{ ucfirst($item->category) }}</p>
                                    </div>
                                    
                                    <div class="space-y-1 text-sm text-gray-600 dark:text-gray-300 mb-4">
                                        @if($item->size)
                                            <p><i class="fas fa-ruler-combined w-4"></i> Size: {{ ucfirst($item->size) }}</p>
                                        @endif
                                        @if($item->color)
                                            <p><i class="fas fa-palette w-4"></i> Color: {{ ucfirst($item->color) }}</p>
                                        @endif
                                        <p><i class="fas fa-map-marker-alt w-4"></i> Found at: {{ $item->location }}</p>
                                        <p><i class="fas fa-calendar w-4"></i> Found on: {{ $item->date->format('M d, Y') }}</p>
                                        
                                        <!-- ENHANCED: Show claim info for different statuses -->
                                        <!-- ENHANCED: Show claim info for different statuses -->
                                        @if($item->itemType === 'claimed')
                                            @php
                                                $claim = \App\Models\Claim::where('item_id', $item->itemID)
                                                    ->whereIn('status', ['approved', 'verified'])
                                                    ->with('claimer')
                                                    ->first();
                                            @endphp
                                            @if($claim)
                                                <p class="text-blue-600 font-medium">
                                                    <i class="fas fa-handshake w-4"></i> 
                                                    Claimed by: {{ $claim->claimer->username ?? 'Someone' }}
                                                    @if($claim->verified_at)
                                                        <span class="block text-xs">Verified: {{ $claim->verified_at->format('M d, Y') }}</span>
                                                    @elseif($claim->approved_at)
                                                        <span class="block text-xs">Approved: {{ $claim->approved_at->format('M d, Y') }}</span>
                                                    @endif
                                                </p>
                                            @endif
                                        @else
                                            @php
                                                // Check for pending claim details
                                                $pendingClaim = \App\Models\Claim::where('item_id', $item->itemID)
                                                    ->where('status', 'pending')
                                                    ->with('claimer')
                                                    ->first();
                                                
                                                // NEW: Check for user's rejected claim
                                                $userRejectedClaim = null;
                                                if (auth()->check()) {
                                                    $userRejectedClaim = \App\Models\Claim::where('item_id', $item->itemID)
                                                        ->where('claimer_id', auth()->id())
                                                        ->where('status', 'rejected')
                                                        ->orderBy('created_at', 'desc')
                                                        ->first();
                                                }
                                            @endphp
                                            
                                            @if($pendingClaim)
                                                <p class="text-orange-600 font-medium">
                                                    <i class="fas fa-clock w-4"></i> 
                                                    Claim under review
                                                    <span class="block text-xs">Submitted {{ $pendingClaim->created_at->diffForHumans() }}</span>
                                                    @auth
                                                        @if($pendingClaim->claimer_id == auth()->id())
                                                            <span class="block text-xs text-orange-700">Your claim is pending</span>
                                                        @endif
                                                    @endauth
                                                </p>
                                            @elseif($userRejectedClaim)
                                                <!-- NEW: Show rejected claim status for current user -->
                                                <p class="text-red-600 font-medium">
                                                    <i class="fas fa-times-circle w-4"></i> 
                                                    Your claim was rejected
                                                    <span class="block text-xs">{{ $userRejectedClaim->created_at->diffForHumans() }}</span>
                                                    <span class="block text-xs text-green-600 mt-1">
                                                        <i class="fas fa-redo w-3"></i> You can claim again
                                                    </span>
                                                </p>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex justify-between items-center">
    <div class="text-xs text-gray-500 dark:text-gray-400">
        Posted by {{ $item->user->username ?? 'Anonymous' }} • {{ $item->created_at->diffForHumans() }}
    </div>
    
    <div class="flex space-x-2">
        @auth
            <!-- Authenticated users can view directly -->
            <a href="{{ route('items.show', $item->itemID) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                <i class="fas fa-eye mr-1"></i>View
            </a>
        @else
            <!-- Unauthenticated users get login prompt -->
            <button onclick="showLoginModal()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                <i class="fas fa-eye mr-1"></i>View
            </button>
        @endauth
        
        <!-- Show Edit button if user owns the item and it's not claimed/resolved -->
        @auth
            @if($item->userID == auth()->id() && !in_array($item->itemType, ['claimed', 'resolved']))
            <a href="{{ route('items.edit', $item->itemID) }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200"
               title="Edit your item">
                <i class="fas fa-edit"></i>
            </a>
            @endif
        @endauth
    </div>
</div>

                                    <!-- MODIFIED: Enhanced Owner Indicator -->
                                    @auth
                                        @if($item->userID == auth()->id())
                                        <div class="mt-3 p-2 {{ $item->itemType === 'claimed' ? 'bg-blue-50 border-blue-200' : 'bg-purple-50 border-purple-200' }} border rounded-md">
                                            <p class="text-xs {{ $item->itemType === 'claimed' ? 'text-blue-700' : 'text-purple-700' }} font-medium">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                @if($item->itemType === 'claimed')
                                                    Great! This item has been claimed by its rightful owner. Thank you for helping reunite them with their belongings!
                                                @else
                                                    This is your posted item. You can edit or delete it from the details page.
                                                @endif
                                            </p>
                                        </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $items->appends(request()->query())->links() }}
                    </div>
                @else
                    <!-- MODIFIED: No Results with claimed items context -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/20 p-12 text-center">
                        <div class="text-gray-400 dark:text-gray-500 mb-4">
                            <i class="fas fa-search text-6xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No found items found</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">
                            @if($searchTerm)
                                No found items match your search for "{{ $searchTerm }}". Try adjusting your search terms or filters.
                            @else
                                @if(request('show_claimed') === 'true')
                                    No found or claimed items match your current filters. Try adjusting your filter criteria.
                                @else
                                    No available found items match your current filters. Try adjusting your filter criteria or enable "Show Claimed" to see claimed items.
                                @endif
                            @endif
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center gap-3">
                            <a href="{{ route('items.found') }}" 
                               class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                                <i class="fas fa-refresh mr-2"></i>Clear All Filters
                            </a>
                            
                            @if(request('show_claimed') !== 'true')
                            <a href="{{ route('items.found', array_merge(request()->query(), ['show_claimed' => 'true'])) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                                <i class="fas fa-handshake mr-2"></i>Show Claimed Items
                            </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Floating Action Button for Creating Found Item -->
    @auth
    <div class="fixed bottom-6 right-6 z-40">
        <a href="{{ route('items.create', ['type' => 'found']) }}" 
           class="group bg-green-600 hover:bg-green-700 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 flex items-center justify-center">
            <i class="fas fa-plus text-xl"></i>
            <span class="absolute right-full mr-3 bg-gray-800 text-white px-3 py-1 rounded-md text-sm whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                Report Found Item
            </span>
        </a>
    </div>
    @else
    <div class="fixed bottom-6 right-6 z-40">
        <button onclick="showLoginPrompt('Report Found Item')" 
                class="group bg-gray-400 hover:bg-green-600 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 flex items-center justify-center">
            <i class="fas fa-plus text-xl"></i>
            <span class="absolute right-full mr-3 bg-gray-800 text-white px-3 py-1 rounded-md text-sm whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                Report Found Item
            </span>
        </button>
    </div>
    @endauth
</div>

<!-- Save Bookmark Modal -->
@auth
<div id="saveBookmarkModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Save Search Bookmark</h3>
            <button id="closeModalBtn" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="saveBookmarkForm">
            <div class="mb-4">
                <label for="bookmarkName" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Bookmark Name</label>
                <input type="text"
                       id="bookmarkName"
                       name="name"
                       placeholder="e.g., Blue wallets in Campus"
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-200"
                       required>
            </div>
            
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Current Search:</h4>
                <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded-md text-sm text-gray-600 dark:text-gray-300" id="currentSearchSummary">
                    <!-- Will be populated by JavaScript -->
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" 
                        id="cancelSaveBtn"
                        class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-gray-100 transition-colors duration-200">
                    Cancel
                </button>
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md transition-colors duration-200">
                    <i class="fas fa-bookmark mr-2"></i>Save Bookmark
                </button>
            </div>
        </form>
    </div>
</div>
@endauth


<!-- Login Required Modal -->
<div id="loginModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6 relative">
        <!-- Modal Icon -->
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                <i class="fas fa-sign-in-alt text-2xl text-blue-600"></i>
            </div>
        </div>
        
        <!-- Modal Content -->
        <div class="text-center">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">Login Required</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Please log in to access item details and contact information.</p>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3">
            <button onclick="window.location.href='{{ route('user.login') }}'" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors duration-200 font-medium">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </button>
            <button onclick="closeLoginModal()"
                    class="flex-1 bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-md transition-colors duration-200 font-medium">
                Cancel
            </button>
        </div>
        
        <!-- Sign Up Link -->
        <div class="text-center mt-4">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Don't have an account?
                <a href="{{ route('register.form') }}" class="text-blue-600 hover:text-blue-800 font-medium">Sign up</a>
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Found Items page with claimed toggle initializing...');
    
    let lastScrollPosition = 0;
    
    // Track scroll position
    function trackScrollPosition() {
        lastScrollPosition = window.scrollY;
    }
    
    // Throttled scroll tracking
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(trackScrollPosition, 100);
    });
    
    // Restore scroll position if coming from bookmark
    @if(isset($loadedBookmark) && $loadedBookmark && $loadedBookmark->scroll_position)
    setTimeout(function() {
        window.scrollTo(0, {{ $loadedBookmark->scroll_position }});
    }, 100);
    @endif

    @auth
    // Check if CSRF token exists
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('CSRF token not found!');
        return;
    }
    
    // Get current page type from URL
    function getCurrentPageType() {
        return 'found'; // This is the found items page
    }
    
    // MODIFIED: Generate current search summary including claimed items toggle
    function getCurrentSearchSummary() {
        const params = new URLSearchParams(window.location.search);
        const summary = [];
        
        // Add page type to summary
        summary.push('Page: Found Items');
        
        // Add claimed items status
        if (params.get('show_claimed') === 'true') {
            summary.push('Including: Claimed items');
        } else {
            summary.push('Showing: Available items only');
        }
        
        if (params.get('search')) summary.push(`Search: "${params.get('search')}"`);
        if (params.get('category') && params.get('category') !== 'all') summary.push(`Category: ${params.get('category')}`);
        if (params.get('size') && params.get('size') !== 'all') summary.push(`Size: ${params.get('size')}`);
        if (params.get('color') && params.get('color') !== 'all') summary.push(`Color: ${params.get('color')}`);
        if (params.get('location') && params.get('location') !== 'all') summary.push(`Location: ${params.get('location')}`);
        if (params.get('date')) summary.push(`Date: ${params.get('date')}`);
        
        return summary.length > 2 ? summary.join('<br>') : 'All found items (no filters applied)';
    }
    
    // Bookmark functionality
    const saveBookmarkBtn = document.getElementById('saveBookmarkBtn');
    const saveBookmarkModal = document.getElementById('saveBookmarkModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelSaveBtn = document.getElementById('cancelSaveBtn');
    const saveBookmarkForm = document.getElementById('saveBookmarkForm');
    const bookmarksDropdownBtn = document.getElementById('bookmarksDropdownBtn');
    const bookmarksDropdown = document.getElementById('bookmarksDropdown');
    
    // Show save bookmark modal
    if (saveBookmarkBtn) {
        saveBookmarkBtn.addEventListener('click', function() {
            console.log('Save bookmark button clicked');
            const summaryElement = document.getElementById('currentSearchSummary');
            if (summaryElement) {
                summaryElement.innerHTML = getCurrentSearchSummary();
            }
            saveBookmarkModal.classList.remove('hidden');
            const nameInput = document.getElementById('bookmarkName');
            if (nameInput) {
                nameInput.focus();
            }
        });
    }
    
    // Close modal functions
    function closeModal() {
        if (saveBookmarkModal) {
            saveBookmarkModal.classList.add('hidden');
            const nameInput = document.getElementById('bookmarkName');
            if (nameInput) {
                nameInput.value = '';
            }
        }
    }
    
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (cancelSaveBtn) cancelSaveBtn.addEventListener('click', closeModal);
    
    // Close modal on outside click
    if (saveBookmarkModal) {
        saveBookmarkModal.addEventListener('click', function(e) {
            if (e.target === saveBookmarkModal) {
                closeModal();
            }
        });
    }
    
    // Bookmarks dropdown toggle
    if (bookmarksDropdownBtn && bookmarksDropdown) {
        bookmarksDropdownBtn.addEventListener('click', function(e) {
            console.log('Bookmarks dropdown clicked');
            e.stopPropagation();
            bookmarksDropdown.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!bookmarksDropdown.contains(e.target) && !bookmarksDropdownBtn.contains(e.target)) {
                bookmarksDropdown.classList.add('hidden');
            }
        });
    }
    
    // Save bookmark form submission
    if (saveBookmarkForm) {
        saveBookmarkForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Save bookmark form submitted');
            
            const nameInput = document.getElementById('bookmarkName');
            if (!nameInput || !nameInput.value.trim()) {
                showNotification('Please enter a bookmark name', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('name', nameInput.value.trim());
            formData.append('scroll_position', lastScrollPosition);
            formData.append('page', new URLSearchParams(window.location.search).get('page') || 1);
            formData.append('item_type', 'found');
            
            // Add all current search parameters
            const params = new URLSearchParams(window.location.search);
            for (const [key, value] of params) {
                if (key !== 'page' && key !== 'bookmark_id' && key !== 'item_type') {
                    formData.append(key, value);
                }
            }
            
            // Show loading state
            const submitBtn = saveBookmarkForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
            submitBtn.disabled = true;
            
            const saveUrl = "{{ route('search.bookmark.save') }}";
            fetch(saveUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    showNotification('Bookmark saved successfully!', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showNotification(data.error || 'Failed to save bookmark', 'error');
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                showNotification('Failed to save bookmark', 'error');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    // Delete bookmark functionality
    document.addEventListener('click', function(e) {
        const deleteButton = e.target.closest('.delete-bookmark');
        
        if (deleteButton) {
            console.log('Delete button found and clicked');
            
            e.preventDefault();
            e.stopPropagation();
            
            const bookmarkId = deleteButton.getAttribute('data-bookmark-id');
            console.log('Bookmark ID:', bookmarkId);
            
            if (!bookmarkId) {
                console.error('No bookmark ID found on button');
                showNotification('Error: No bookmark ID found', 'error');
                return;
            }
            
            if (confirm('Are you sure you want to delete this bookmark?')) {
                deleteBookmarkRequest(bookmarkId);
            }
        }
    });
    
    // Delete request function
    function deleteBookmarkRequest(bookmarkId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        
        if (!csrfToken) {
            console.error('CSRF token not found in page');
            showNotification('Error: Security token missing', 'error');
            return;
        }
        
        console.log('Making delete request for bookmark:', bookmarkId);
        
        const deleteUrl = "{{ route('search.bookmark.delete', ':bookmarkId') }}".replace(':bookmarkId', bookmarkId);
        
        fetch(deleteUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            
            if (data.success) {
                const bookmarkItem = document.querySelector(`[data-bookmark-id="${bookmarkId}"]`)?.closest('.bookmark-item');
                
                if (bookmarkItem) {
                    bookmarkItem.style.transition = 'opacity 0.3s ease';
                    bookmarkItem.style.opacity = '0';
                    
                    setTimeout(() => {
                        bookmarkItem.remove();
                        
                        const remainingBookmarks = document.querySelectorAll('.bookmark-item');
                        console.log('Remaining bookmarks:', remainingBookmarks.length);
                        
                        if (remainingBookmarks.length === 0) {
                            setTimeout(() => {
                                console.log('No bookmarks remaining, reloading page');
                                location.reload();
                            }, 500);
                        }
                    }, 300);
                }
                
                showNotification('Bookmark deleted successfully!', 'success');
            } else {
                console.error('Server returned error:', data);
                showNotification(data.error || 'Failed to delete bookmark', 'error');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showNotification('Network error: Failed to delete bookmark', 'error');
        });
    }
    
    // Notification function
    function showNotification(message, type = 'info') {
        console.log('Showing notification:', message, type);
        
        const existingNotifications = document.querySelectorAll('.bookmark-notification');
        existingNotifications.forEach(n => n.remove());
        
        const notification = document.createElement('div');
        notification.className = `bookmark-notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 'bg-blue-500'
        } transform translate-x-full transition-transform duration-300`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }, 3000);
    }
    
    @endauth
});

// Show login prompt for guests
function showLoginPrompt(message) {
    if (confirm('You need to be logged in to ' + message.toLowerCase() + '. Would you like to login now?')) {
        window.location.href = '{{ route("user.login") }}';
    }
}


// Login Modal Functions - Add these to your existing <script> section

// Show login modal
function showLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.classList.remove('hidden');
        // Add animation
        setTimeout(() => {
            modal.querySelector('.bg-white').style.transform = 'scale(1)';
            modal.querySelector('.bg-white').style.opacity = '1';
        }, 10);
    }
}

// Close login modal
function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
        loginModal.addEventListener('click', function(e) {
            if (e.target === loginModal) {
                closeLoginModal();
            }
        });
    }
});

// Update the existing showLoginPrompt function to use the modal instead
function showLoginPrompt(message) {
    showLoginModal();
}

function clearDateRange() {
    const dateFromInput = document.querySelector('input[name="date_from"]');
    const dateToInput = document.querySelector('input[name="date_to"]');
    
    dateFromInput.value = '';
    dateToInput.value = '';
    
    // Submit the form
    document.getElementById('filterForm').submit();
}

// Validate date range - ensure from date is not after to date
document.addEventListener('DOMContentLoaded', function() {
    const dateFromInput = document.querySelector('input[name="date_from"]');
    const dateToInput = document.querySelector('input[name="date_to"]');
    
    if (dateFromInput && dateToInput) {
        function validateDateRange() {
            const fromDate = new Date(dateFromInput.value);
            const toDate = new Date(dateToInput.value);
            
            if (dateFromInput.value && dateToInput.value && fromDate > toDate) {
                // Show error message
                showNotification('From date cannot be after To date', 'error');
                
                // Reset the problematic input
                if (event.target === dateFromInput) {
                    dateFromInput.value = '';
                } else {
                    dateToInput.value = '';
                }
                
                return false;
            }
            return true;
        }
        
        dateFromInput.addEventListener('change', validateDateRange);
        dateToInput.addEventListener('change', validateDateRange);
    }
});
</script>

<style>
/* Floating Action Button Styles */
.fixed.bottom-6.right-6 a, .fixed.bottom-6.right-6 button {
    width: 60px;
    height: 60px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.fixed.bottom-6.right-6 a:hover, .fixed.bottom-6.right-6 button:hover {
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
}

/* Bookmark button animations */
.bookmark-btn {
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.bookmark-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Bookmark dropdown animations */
.bookmarks-dropdown {
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.2s ease;
}

.bookmarks-dropdown.show {
    opacity: 1;
    transform: translateY(0);
}

/* Bookmark item hover effects */
.bookmark-item {
    transition: all 0.2s ease;
    cursor: pointer;
}

.bookmark-item:hover {
    background-color: #f8fafc;
    transform: translateX(4px);
}

/* Modal animations */
.bookmark-modal {
    animation: modalFadeIn 0.3s ease;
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

/* Notification animations */
.notification {
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.notification.show {
    transform: translateX(0) !important;
}

/* Bookmark restoration notice */
.bookmark-notice {
    border-left: 4px solid #3b82f6;
    background: linear-gradient(90deg, #dbeafe 0%, #f0f9ff 100%);
}

/* Login Modal Styles - Add to your existing <style> section */

/* Login modal animations */
#loginModal .bg-white {
    transform: scale(0.95);
    opacity: 0;
    transition: all 0.3s ease;
}

#loginModal:not(.hidden) .bg-white {
    transform: scale(1);
    opacity: 1;
}

/* Modal backdrop animation */
#loginModal {
    animation: modalBackdropFadeIn 0.3s ease;
}

@keyframes modalBackdropFadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Button hover effects in modal */
#loginModal button {
    transition: all 0.2s ease;
}

#loginModal button:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
</style>
@endsection