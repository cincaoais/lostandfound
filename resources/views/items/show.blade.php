@extends('layouts.app')

@section('title', 'Item Details - Secure Lost & Found')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <x-breadcrumb :items="[
            ['label' => ucfirst($item->itemType) . ' Items', 'url' => $item->itemType === 'found' ? route('items.found') : route('items.lost')],
            ['label' => \Illuminate\Support\Str::limit($item->description, 40), 'url' => '']
        ]" />

        <!-- Item Details Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/50 overflow-hidden max-w-4xl mx-auto">
            <div class="md:flex">
                <!-- Item Image -->
                <div class="md:w-1/2">
                    <div class="h-96 bg-gray-200 dark:bg-gray-700 relative">
                        @if($item->imageUrl)
                            <img src="{{ $item->imageUrl }}"
                                 alt="{{ $item->description }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800">
                                <div class="text-center">
                                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-white dark:bg-gray-600 flex items-center justify-center shadow-inner">
                                        <i class="fas fa-camera text-3xl text-gray-300 dark:text-gray-500"></i>
                                    </div>
                                    <p class="text-sm font-medium text-gray-400 dark:text-gray-500">No photo uploaded</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Item Type Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="px-4 py-2 text-sm font-semibold rounded-full {{ $item->itemType === 'found' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' }}">
                                {{ ucfirst($item->itemType) }} Item
                            </span>
                        </div>

                        <!-- Own Item Badge or Claim Status Badge -->
                        @if(auth()->check() && isset($isOwnItem) && $isOwnItem)
                        <div class="absolute top-4 right-4">
                            <span class="px-4 py-2 text-sm font-semibold rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300">
                                <i class="fas fa-user mr-1"></i>
                                Your Item
                            </span>
                        </div>
                        @elseif($isItemClaimed || $existingClaim)
                        <div class="absolute top-4 right-4">
                            <span class="px-4 py-2 text-sm font-semibold rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                <i class="fas fa-check-circle mr-1"></i>
                                Claimed
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Item Information -->
                <div class="md:w-1/2 p-8">
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-2">{{ $item->description }}</h1>
                        <p class="text-lg text-gray-600 dark:text-gray-300">{{ ucfirst($item->category) }}</p>
                    </div>

                    <!-- Item Details -->
                    <div class="space-y-4 mb-8">
                        @if($item->size)
                        <div class="flex items-center">
                            <i class="fas fa-ruler-combined w-6 text-gray-500 dark:text-gray-400"></i>
                            <span class="text-gray-700 dark:text-gray-200 ml-3"><strong>Size:</strong> {{ ucfirst($item->size) }}</span>
                        </div>
                        @endif

                        @if($item->color)
                        <div class="flex items-center">
                            <i class="fas fa-palette w-6 text-gray-500 dark:text-gray-400"></i>
                            <span class="text-gray-700 dark:text-gray-200 ml-3"><strong>Color:</strong> {{ ucfirst($item->color) }}</span>
                        </div>
                        @endif

                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt w-6 text-gray-500 dark:text-gray-400"></i>
                            <span class="text-gray-700 dark:text-gray-200 ml-3"><strong>{{ $item->itemType === 'found' ? 'Found at' : 'Lost at' }}:</strong> {{ $item->location }}</span>
                        </div>

                        <div class="flex items-center">
                            <i class="fas fa-calendar w-6 text-gray-500 dark:text-gray-400"></i>
                            <span class="text-gray-700 dark:text-gray-200 ml-3"><strong>Date {{ $item->itemType }}:</strong> {{ $item->date->format('M d, Y') }}</span>
                        </div>

                        <div class="flex items-center">
                            <i class="fas fa-clock w-6 text-gray-500 dark:text-gray-400"></i>
                            <span class="text-gray-700 dark:text-gray-200 ml-3"><strong>Posted:</strong> {{ $item->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="flex items-center">
                            <i class="fas fa-user w-6 text-gray-500 dark:text-gray-400"></i>
                            <span class="text-gray-700 dark:text-gray-200 ml-3"><strong>Posted by:</strong> {{ $item->user->username ?? 'Anonymous' }}</span>
                        </div>
                    </div>

                    <!-- Share Buttons -->
                    <div class="flex items-center space-x-3 mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400"><i class="fas fa-share-alt mr-1"></i>Share:</span>
                        <button onclick="copyItemLink()" title="Copy link"
                                class="w-9 h-9 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 flex items-center justify-center text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-gray-100 transition-colors">
                            <i class="fas fa-link text-sm"></i>
                        </button>
                        <a href="https://wa.me/?text={{ urlencode(ucfirst($item->itemType) . ' item: ' . $item->description . ' at ' . $item->location . ' - ') }}{{ urlencode(url()->current()) }}"
                           target="_blank" title="Share on WhatsApp"
                           class="w-9 h-9 rounded-full bg-green-100 dark:bg-green-900/30 hover:bg-green-200 dark:hover:bg-green-900/50 flex items-center justify-center text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 transition-colors">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                        <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode(ucfirst($item->itemType) . ' item: ' . $item->description . ' at ' . $item->location) }}"
                           target="_blank" title="Share on Telegram"
                           class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/30 hover:bg-blue-200 dark:hover:bg-blue-900/50 flex items-center justify-center text-blue-500 dark:text-blue-400 hover:text-blue-600 dark:hover:text-blue-300 transition-colors">
                            <i class="fab fa-telegram-plane text-sm"></i>
                        </a>
                    </div>

                    <!-- Action Buttons -->
<div class="space-y-4">
    @if($item->itemType === 'found')
        <!-- Found Item - Show Claim Button Logic -->
        @auth
            @if(isset($isOwnItem) && $isOwnItem)
                <!-- User's own item - DISABLE claim button and show edit/delete options -->
                <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-700 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-user text-purple-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-purple-800 dark:text-purple-300">This is your posted item</h4>
                            <p class="text-purple-600 dark:text-purple-400 text-sm">You can edit or delete this item, but you cannot claim it yourself.</p>
                        </div>
                    </div>
                </div>

                <!-- DISABLED Claim Button for Visual Consistency -->
                <button disabled
                        class="w-full bg-gray-400 text-gray-600 font-bold py-4 px-6 rounded-lg cursor-not-allowed text-lg opacity-50">
                    <i class="fas fa-ban mr-3"></i>
                    Cannot Claim Your Own Item
                </button>

                <!-- Edit/Delete Options for Owner -->
                @php
                    $hasClaims = \App\Models\Claim::where('item_id', $item->itemID)
                                                 ->whereIn('status', ['approved', 'verified', 'completed'])
                                                 ->exists();
                    $pendingClaims = \App\Models\Claim::where('item_id', $item->itemID)
                                                     ->where('status', 'pending')
                                                     ->count();
                @endphp

                @if(!$hasClaims)
                    <div class="flex flex-col sm:flex-row gap-3 mt-4">
                        <!-- Edit Button -->
                        <a href="{{ route('items.edit', $item->itemID) }}" 
                           class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 text-center">
                            <i class="fas fa-edit mr-2"></i>
                            Edit This Item
                        </a>
                        
                        <!-- Delete Button (only if no pending claims) -->
                        @if($pendingClaims == 0)
                            <button onclick="confirmDeleteItem()" 
                                    class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200">
                                <i class="fas fa-trash mr-2"></i>
                                Delete This Item
                            </button>
                        @else
                            <!-- Has pending claims - show warning -->
                            <div class="flex-1 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-yellow-800 dark:text-yellow-300">Cannot delete</h4>
                                        <p class="text-yellow-600 dark:text-yellow-400 text-sm">This item has {{ $pendingClaims }} pending claim(s).</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

            @elseif($existingClaim)
                <!-- Item already claimed by someone else -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-blue-800 dark:text-blue-300">This item has been claimed</h4>
                            <p class="text-blue-600 dark:text-blue-400 text-sm">This item is no longer available for claiming.</p>
                        </div>
                    </div>
                </div>

                <!-- DISABLED Claim Button -->
                <button disabled
                        class="w-full bg-gray-400 text-gray-600 font-bold py-4 px-6 rounded-lg cursor-not-allowed text-lg opacity-50">
                    <i class="fas fa-check-circle mr-3"></i>
                    Item Already Claimed
                </button>

            @elseif($pendingClaim)
                <!-- NEW: Someone else has a pending claim -->
                <div class="bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-700 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-orange-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-orange-800 dark:text-orange-300">Claim Under Review</h4>
                            <p class="text-orange-600 dark:text-orange-400 text-sm">
                                Another user has submitted a claim for this item and it's currently under admin review. 
                                You cannot submit a claim while another claim is pending.
                            </p>
                            @if($pendingClaim->created_at)
                                <p class="text-orange-500 dark:text-orange-400 text-xs mt-1">
                                    Claim submitted {{ $pendingClaim->created_at->diffForHumans() }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- DISABLED Claim Button for Pending Claims -->
                <button disabled
                        class="w-full bg-gray-400 text-gray-600 font-bold py-4 px-6 rounded-lg cursor-not-allowed text-lg opacity-50">
                    <i class="fas fa-clock mr-3"></i>
                    Claim Pending Review
                </button>

            @elseif($userClaim)
                <!-- User has already claimed this item -->
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-600 mr-3"></i>
                            <div>
                                <h4 class="font-medium text-yellow-800 dark:text-yellow-300">Your claim is {{ $userClaim->status }}</h4>
                                <p class="text-yellow-600 dark:text-yellow-400 text-sm">
                                    @if($userClaim->status === 'pending')
                                        Please wait for admin approval.
                                    @elseif($userClaim->status === 'approved')
                                        Your claim has been approved! Check your email for collection details.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('claims.status', $userClaim->id) }}" 
                           class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                            View Status
                        </a>
                    </div>
                </div>

                <!-- DISABLED Claim Button -->
                <button disabled
                        class="w-full bg-gray-400 text-gray-600 font-bold py-4 px-6 rounded-lg cursor-not-allowed text-lg opacity-50">
                    <i class="fas fa-clock mr-3"></i>
                    Claim {{ ucfirst($userClaim->status) }}
                </button>

            @elseif($userRejectedClaim)
                <!-- NEW: User's previous claim was rejected - allow re-claiming -->
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-times-circle text-red-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-red-800 dark:text-red-300">Your Previous Claim Was Rejected</h4>
                            <p class="text-red-600 dark:text-red-400 text-sm">
                                Your claim was rejected {{ $userRejectedClaim->created_at->diffForHumans() }}.
                                @if($userRejectedClaim->rejection_reason)
                                    <span class="block mt-1 font-medium">Reason: {{ $userRejectedClaim->rejection_reason }}</span>
                                @endif
                            </p>
                            <p class="text-red-500 dark:text-red-400 text-xs mt-2">
                                You can submit a new claim with additional evidence if you believe this item belongs to you.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ACTIVE Claim Button for Re-claiming -->
                <button onclick="openClaimModal()" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg transition-colors duration-200 text-lg transform hover:scale-105 transition-transform duration-200">
                    <i class="fas fa-redo mr-3"></i>
                    Submit New Claim
                </button>

            @else
                <!-- OTHER USERS - ACTIVE Claim Button (only if no pending claims exist) -->
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg p-4 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-hand-paper text-green-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-green-800 dark:text-green-300">Available to Claim</h4>
                            <p class="text-green-600 dark:text-green-400 text-sm">Think this item belongs to you? Submit a claim request below.</p>
                        </div>
                    </div>
                </div>

                <!-- ACTIVE Claim Button for Other Users -->
                <button onclick="openClaimModal()" 
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-lg transition-colors duration-200 text-lg transform hover:scale-105 transition-transform duration-200">
                    <i class="fas fa-hand-paper mr-3"></i>
                    Claim This Item
                </button>
            @endif
        @else
            <!-- Guest user -->
            <div class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                <div class="text-center">
                    <p class="text-gray-600 dark:text-gray-300 mb-4">You need to be logged in to claim this item.</p>
                    <a href="{{ route('user.login') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                        Login to Claim
                    </a>
                </div>
            </div>
        @endauth
    @endif
    
    <!-- LOST ITEM LOGIC remains the same -->
    @if($item->itemType === 'lost')
        @auth
            @if(isset($isOwnItem) && $isOwnItem)
                <!-- User's own lost item - show edit/delete options -->
                <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-700 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-user text-purple-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-purple-800 dark:text-purple-300">This is your posted lost item</h4>
                            <p class="text-purple-600 dark:text-purple-400 text-sm">You can edit or delete this lost item posting.</p>
                        </div>
                    </div>
                </div>

                <!-- Edit/Delete Options for Lost Item Owner -->
                <div class="flex flex-col sm:flex-row gap-3 mt-4">
                    <!-- Edit Button -->
                    <a href="{{ route('items.edit', $item->itemID) }}" 
                       class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 text-center">
                        <i class="fas fa-edit mr-2"></i>
                        Edit This Item
                    </a>
                    
                    <!-- Delete Button (lost items can always be deleted by owner) -->
                    <button onclick="confirmDeleteItem()" 
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200">
                        <i class="fas fa-trash mr-2"></i>
                        Delete This Item
                    </button>
                </div>

                <!-- Manage All Items Link -->
                <div class="mt-4">
                    <a href="{{ route('items.my-items') }}" 
                       class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-list mr-2"></i>
                        Manage All My Items
                    </a>
                </div>
            @else
                <!-- Other users viewing lost item -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-blue-800 dark:text-blue-300">Someone is looking for this item</h4>
                            <p class="text-blue-600 dark:text-blue-400 text-sm">If you have found this item, please report it as found.</p>
                        </div>
                    </div>
                    <div class="mt-4 flex space-x-3">
                        <a href="{{ route('items.create', ['type' => 'found']) }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-plus mr-2"></i>Report as Found
                        </a>
                    </div>
                </div>
            @endif
        @else
            <!-- Guest user for lost items -->
            <div class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                <div class="text-center">
                    <p class="text-gray-600 dark:text-gray-300 mb-4">You need to be logged in to interact with this lost item posting.</p>
                    <a href="{{ route('user.login') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                        Login
                    </a>
                </div>
            </div>
        @endauth
    @endif

    <!-- Back Button -->
    <button onclick="history.back()" 
            class="w-full bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200">
        <i class="fas fa-arrow-left mr-2"></i>
        Back
    </button>
</div>

<!-- Potential Matches Section -->
@if(isset($potentialMatches) && $potentialMatches->count() > 0)
<div class="max-w-4xl mx-auto mt-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/20 p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center">
            <i class="fas fa-magic text-purple-500 mr-2"></i>Potential Matches
            <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">({{ $potentialMatches->count() }} found)</span>
        </h3>
        <div class="space-y-3">
            @foreach($potentialMatches as $match)
            <a href="{{ route('items.show', $match->itemID) }}" class="flex items-center gap-4 border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-purple-300 dark:hover:border-purple-600 hover:shadow-md dark:hover:shadow-gray-900/20 transition-all group">
                <!-- Thumbnail -->
                <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700">
                    @if($match->imageUrl)
                        <img src="{{ $match->imageUrl }}" alt="{{ $match->description }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-image text-xl text-gray-300 dark:text-gray-500"></i>
                        </div>
                    @endif
                </div>
                <!-- Details -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $match->itemType === 'found' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' }}">
                            {{ ucfirst($match->itemType) }}
                        </span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $match->match_score >= 80 ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : ($match->match_score >= 60 ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300') }}">
                            {{ $match->match_score >= 80 ? 'High' : ($match->match_score >= 60 ? 'Medium' : 'Possible') }} Match
                        </span>
                    </div>
                    <p class="font-medium text-gray-800 dark:text-gray-100 text-sm truncate group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">{{ $match->description }}</p>
                    <div class="flex items-center gap-3 mt-1 text-xs text-gray-500 dark:text-gray-400">
                        <span><i class="fas fa-tag mr-1"></i>{{ $match->category }}@if($match->color) · {{ $match->color }}@endif</span>
                        <span><i class="fas fa-map-marker-alt mr-1"></i>{{ \Illuminate\Support\Str::limit($match->location, 30) }}</span>
                    </div>
                </div>
                <!-- Arrow -->
                <div class="flex-shrink-0 text-gray-300 dark:text-gray-600 group-hover:text-purple-500 dark:group-hover:text-purple-400 transition-colors">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Claim Modal -->
@auth
@if($item->itemType === 'found' && !$isItemClaimed && !$existingClaim && !$userClaim && !(isset($isOwnItem) && $isOwnItem))
<div id="claimModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/50 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Claim This Item</h3>
                <button onclick="closeClaimModal()" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Item Preview -->
            <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6">
                <h4 class="font-medium text-gray-800 dark:text-gray-100 mb-3">Item You're Claiming</h4>
                <div class="flex items-center space-x-3">
                    @if($item->imageUrl)
                        <img src="{{ $item->imageUrl }}" alt="{{ $item->description }}" class="h-16 w-16 rounded-lg object-cover">
                    @else
                        <div class="h-16 w-16 rounded-lg bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 dark:text-gray-500"></i>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h5 class="font-medium text-gray-900 dark:text-white">{{ $item->description }}</h5>
                        <p class="text-sm text-gray-600 dark:text-gray-300">{{ $item->category }} • {{ $item->location }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Found on {{ $item->date->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Claim Form -->
            <form id="claimForm" class="space-y-6">
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->itemID }}">
                
                <div>
                    <label for="claimMessage" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        Why do you believe this item belongs to you? *
                    </label>
                    <textarea 
                        id="claimMessage" 
                        name="claim_message" 
                        rows="4" 
                        required 
                        maxlength="500"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                        placeholder="Please provide specific details about how you lost this item, when, and any identifying features..."></textarea>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Be as specific as possible (max 500 characters)</p>
                </div>

                <div>
                    <label for="evidenceImages" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        Upload Evidence Images (Optional)
                    </label>
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-green-400 dark:hover:border-green-500 transition-colors">
                        <input type="file" id="evidenceImages" name="evidence_images[]" multiple accept="image/*" class="hidden" onchange="previewEvidenceImages(this)">
                        <div id="uploadArea" class="cursor-pointer" onclick="document.getElementById('evidenceImages').click()">
                            <div id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt text-gray-400 dark:text-gray-500 text-3xl mb-2"></i>
                                <p class="text-gray-600 dark:text-gray-300 mb-1">Click to upload evidence images</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm">PNG, JPG, GIF up to 2MB each (max 3 images)</p>
                            </div>
                            <div id="evidencePreview" class="hidden">
                                <div id="previewImages" class="grid grid-cols-3 gap-2 mb-2"></div>
                                <p class="text-gray-600 dark:text-gray-300 text-sm">Click to change images</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warning Notice -->
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">Important Notice</h3>
                            <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Claims are carefully reviewed by administrators</li>
                                    <li>False claims may result in account suspension</li>
                                    <li>You will receive email updates about your claim status</li>
                                    <li>If approved, you'll get a QR code for item collection</li>
                                    <li>You cannot claim items you posted yourself</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <button type="submit" id="submitClaimBtn"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Claim Request
                    </button>
                    
                    <button type="button" onclick="closeClaimModal()"
                           class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="claimSuccessModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/50 max-w-md w-full">
        <div class="p-6 text-center">
            <div class="mx-auto h-12 w-12 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-check text-green-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Claim Submitted Successfully!</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Your claim request has been submitted and is under review. You'll receive an email update within 24-48 hours.</p>
            <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                <p><strong>Claim ID:</strong> <span id="newClaimId"></span></p>
                <p><strong>Submitted:</strong> <span id="submitTime"></span></p>
            </div>
            <div class="flex space-x-3">
                <button onclick="closeSuccessModal()" 
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                    Continue Browsing
                </button>
                <button onclick="viewMyClaims()" 
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                    View My Claims
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal for Item Owner -->
<div id="deleteItemModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/50 max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="mx-auto h-12 w-12 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white text-center mb-2">Delete Your Item</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 text-center mb-6">
                Are you sure you want to delete "{{ $item->description }}"? This action cannot be undone.
            </p>
            <div class="flex space-x-3">
                <button onclick="closeDeleteItemModal()" 
                        class="flex-1 bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-100 px-4 py-2 rounded-md">
                    Cancel
                </button>
                <button onclick="deleteCurrentItem()" 
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                    Delete Item
                </button>
            </div>
        </div>
    </div>
</div>

@endif
@endauth

<script>
// Copy item link to clipboard
function copyItemLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showNotification('Link copied to clipboard!', 'success');
    }).catch(() => {
        // Fallback for older browsers
        const input = document.createElement('input');
        input.value = window.location.href;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        showNotification('Link copied to clipboard!', 'success');
    });
}

// Claim modal functionality - ALWAYS AVAILABLE
function openClaimModal() {
    const modal = document.getElementById('claimModal');
    if (!modal) {
        console.error('Claim modal not found');
        alert('Claim form is not available. Please refresh the page.');
        return;
    }
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeClaimModal() {
    const modal = document.getElementById('claimModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Reset form if it exists
        const form = document.getElementById('claimForm');
        if (form) {
            form.reset();
            const uploadPlaceholder = document.getElementById('uploadPlaceholder');
            const evidencePreview = document.getElementById('evidencePreview');
            if (uploadPlaceholder) uploadPlaceholder.classList.remove('hidden');
            if (evidencePreview) evidencePreview.classList.add('hidden');
            const previewImages = document.getElementById('previewImages');
            if (previewImages) previewImages.innerHTML = '';
        }
    }
}

function closeSuccessModal() {
    const modal = document.getElementById('claimSuccessModal');
    if (modal) {
        modal.classList.add('hidden');
        // Reload page to show updated claim status
        window.location.reload();
    }
}

function viewMyClaims() {
    window.location.href = '{{ route("claims.index") }}';
}

// Preview evidence images
function previewEvidenceImages(input) {
    const files = input.files;
    const maxFiles = 3;
    
    if (files.length > maxFiles) {
        showNotification(`Maximum ${maxFiles} images allowed`, 'error');
        input.value = '';
        return;
    }
    
    const previewContainer = document.getElementById('previewImages');
    if (!previewContainer) return;
    
    previewContainer.innerHTML = '';
    
    if (files.length > 0) {
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const evidencePreview = document.getElementById('evidencePreview');
        if (uploadPlaceholder) uploadPlaceholder.classList.add('hidden');
        if (evidencePreview) evidencePreview.classList.remove('hidden');
        
        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgDiv = document.createElement('div');
                imgDiv.className = 'relative';
                imgDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Evidence ${index + 1}" class="w-full h-20 object-cover rounded-md">
                    <button type="button" onclick="removeEvidenceImage(${index})" 
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                previewContainer.appendChild(imgDiv);
            };
            reader.readAsDataURL(file);
        });
    } else {
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const evidencePreview = document.getElementById('evidencePreview');
        if (uploadPlaceholder) uploadPlaceholder.classList.remove('hidden');
        if (evidencePreview) evidencePreview.classList.add('hidden');
    }
}

// Remove evidence image
function removeEvidenceImage(index) {
    const input = document.getElementById('evidenceImages');
    if (!input) return;
    
    const dt = new DataTransfer();
    
    Array.from(input.files).forEach((file, i) => {
        if (i !== index) {
            dt.items.add(file);
        }
    });
    
    input.files = dt.files;
    previewEvidenceImages(input);
}

// Delete item functionality
function confirmDeleteItem() {
    console.log('Delete button clicked');
    if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
        deleteCurrentItem();
    }
}

function closeDeleteItemModal() {
    const modal = document.getElementById('deleteItemModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

async function deleteCurrentItem() {
    console.log('🚀 Starting delete process...');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showNotification('CSRF token missing', 'error');
        return;
    }
    
    try {
        const url = '/items/{{ $item->itemID }}';
        console.log('🌐 DELETE URL:', url);
        
        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        
        console.log('📊 Response status:', response.status);
        console.log('✅ Response ok:', response.ok);
        
        const responseText = await response.text();
        console.log('📄 Raw response (first 200 chars):', responseText.substring(0, 200));
        
        if (response.ok) {
            console.log('✅ Delete successful (response OK)');
            showNotification('Item deleted successfully!', 'success');
            setTimeout(() => {
                @if($item->itemType === 'lost')
                    window.location.href = '{{ route("items.lost") }}';
                @else
                    window.location.href = '{{ route("items.found") }}';
                @endif
            }, 1500);
            return;
        }
        
        try {
            const data = JSON.parse(responseText);
            showNotification(data.message || 'Failed to delete item', 'error');
        } catch (e) {
            showNotification('Failed to delete item', 'error');
        }
        
    } catch (error) {
        console.error('❌ Delete error:', error);
        showNotification('Network error occurred', 'error');
    }
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white ${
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
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Event listeners that only apply when elements exist
document.addEventListener('DOMContentLoaded', function() {
    // Submit claim form (only if form exists)
    const claimForm = document.getElementById('claimForm');
    if (claimForm) {
        claimForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitClaimBtn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
            
            try {
                const formData = new FormData(e.target);
                
                const response = await fetch('{{ route('items.claim', $item->itemID) }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    closeClaimModal();
                    document.getElementById('newClaimId').textContent = `#${String(data.claim_id).padStart(6, '0')}`;
                    document.getElementById('submitTime').textContent = new Date().toLocaleString();
                    document.getElementById('claimSuccessModal').classList.remove('hidden');
                } else {
                    showNotification(data.message || 'Failed to submit claim', 'error');
                }
            } catch (error) {
                console.error('Error submitting claim:', error);
                showNotification('Failed to submit claim. Please try again.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }
});

// Close modals when clicking outside
document.addEventListener('click', (e) => {
    if (e.target.id === 'claimModal') closeClaimModal();
    if (e.target.id === 'claimSuccessModal') closeSuccessModal();
    if (e.target.id === 'deleteItemModal') closeDeleteItemModal();
});

// Close modals with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeClaimModal();
        closeSuccessModal();
        closeDeleteItemModal();
    }
});

// Save to Recently Viewed (localStorage)
(function saveRecentlyViewed() {
    const item = {
        id: {{ $item->itemID }},
        description: @json($item->description),
        type: @json($item->itemType),
        category: @json($item->category),
        url: window.location.pathname,
        viewedAt: Date.now()
    };
    let recent = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
    recent = recent.filter(r => r.id !== item.id);
    recent.unshift(item);
    recent = recent.slice(0, 10);
    localStorage.setItem('recentlyViewed', JSON.stringify(recent));
})();
</script>

@endsection