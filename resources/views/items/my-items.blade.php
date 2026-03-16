@extends('layouts.app')

@section('title', 'My Items - Secure Lost & Found')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-2">My Items</h1>
            <p class="text-gray-600 dark:text-gray-300">Manage your posted lost and found items</p>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 mb-6">
            <form method="GET" action="{{ route('items.my-items') }}" class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Search your items..."
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:placeholder-gray-400">
                </div>
                
                <!-- Item Type Filter -->
                <div>
                    <select name="type" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                        <option value="all" {{ $itemType === 'all' ? 'selected' : '' }}>All Items</option>
                        <option value="lost" {{ $itemType === 'lost' ? 'selected' : '' }}>Lost Items</option>
                        <option value="found" {{ $itemType === 'found' ? 'selected' : '' }}>Found Items</option>
                        <option value="claimed" {{ $itemType === 'claimed' ? 'selected' : '' }}>Claimed Items</option>
                        <option value="resolved" {{ $itemType === 'resolved' ? 'selected' : '' }}>Resolved Items</option>
                    </select>
                </div>

                
                <!-- Search Button -->
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
                
                <!-- Clear Button -->
                <a href="{{ route('items.my-items') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors duration-200 text-center">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>
            </form>
        </div>

        <!-- Items List -->
        @if($items->count() > 0)
            <div class="space-y-6">
                @foreach($items as $item)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 overflow-hidden">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                <!-- Item Info -->
                                <div class="flex-1">
                                    <div class="flex items-start space-x-4">
                                        <!-- Item Image -->
                                        <div class="flex-shrink-0">
                                            @if($item->imageUrl)
                                                <img src="{{ $item->imageUrl }}" 
                                                     alt="{{ $item->description }}" 
                                                     class="h-20 w-20 rounded-lg object-cover">
                                            @else
                                                <div class="h-20 w-20 rounded-lg bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400 dark:text-gray-500 text-2xl"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Item Details -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                                    {{ $item->description }}
                                                </h3>
                                                
                                                <!-- Item Type Badge -->
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                                    {{ $item->itemType === 'lost' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $item->itemType === 'found' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $item->itemType === 'claimed' ? 'bg-purple-100 text-purple-800' : '' }}
                                                    {{ $item->itemType === 'resolved' ? 'bg-blue-100 text-blue-800' : '' }}">
                                                    @if($item->itemType === 'resolved')
                                                        <i class="fas fa-check-circle mr-1"></i>
                                                    @endif
                                                    {{ ucfirst($item->itemType) }}
                                                </span>
                                            </div>
                                            
                                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                                {{ ucfirst($item->category) }} • {{ $item->location }}
                                            </p>

                                            <div class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                                                <p><strong>Date {{ $item->itemType }}:</strong> {{ $item->date->format('M d, Y') }}</p>
                                                <p><strong>Posted:</strong> {{ $item->created_at->format('M d, Y g:i A') }}</p>
                                                
                                                @if($item->claim_count > 0)
                                                <p class="text-blue-600">
                                                    <strong>Claims:</strong> {{ $item->claim_count }} total
                                                    @if($item->pending_claims > 0)
                                                        ({{ $item->pending_claims }} pending)
                                                    @endif
                                                </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="mt-4 lg:mt-0 lg:ml-6 flex flex-col items-end space-y-3">
                                    <!-- Status Indicator -->
                                    @if($item->itemType === 'resolved')
                                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800">
                                            <i class="fas fa-check-double mr-1"></i>
                                            Resolved
                                        </span>
                                    @elseif($item->has_approved_claim)
                                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-purple-100 text-purple-800">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Claimed
                                        </span>
                                    @elseif($item->pending_claims > 0)
                                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i>
                                            Has Claims
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                            <i class="fas fa-eye mr-1"></i>
                                            Active
                                        </span>
                                    @endif

                                    <!-- Action Buttons -->
                                    <div class="flex space-x-2">
                                        <!-- View Details Button - Always available -->
                                        <a href="{{ route('items.show', $item->itemID) }}" 
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                                            <i class="fas fa-eye mr-1"></i>View
                                        </a>
                                        
                                        @if(!$item->has_approved_claim && $item->itemType !== 'resolved')
                                            <!-- Edit Button (only if not claimed AND not resolved) -->
                                            <a href="{{ route('items.edit', $item->itemID) }}" 
                                               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            
                                            <!-- Delete Button (only if not claimed, not resolved, and no pending claims) -->
                                            @if($item->pending_claims == 0)
                                                <button onclick="confirmDelete({{ $item->itemID }}, '{{ $item->description }}')" 
                                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                                                    <i class="fas fa-trash mr-1"></i>Delete
                                                </button>
                                            @endif
                                        @elseif($item->itemType === 'resolved')
                                            <!-- Show info message for resolved items -->
                                            <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-4 py-2 rounded-md text-sm font-medium">
                                                <i class="fas fa-lock mr-1"></i>Completed
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $items->appends(request()->query())->links() }}
            </div>
        @else
            <!-- No Items -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-12 text-center">
                <div class="text-gray-400 dark:text-gray-500 mb-4">
                    <i class="fas fa-box-open text-6xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No Items Found</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">
                    You haven't posted any items yet. Start by reporting a lost or found item.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('items.create', ['type' => 'lost']) }}" 
                       class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>Report Lost Item
                    </a>
                    <a href="{{ route('items.create', ['type' => 'found']) }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>Report Found Item
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(itemId, itemName) {
    if (confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`)) {
        deleteItem(itemId);
    }
}

async function deleteItem(itemId) {
    try {
        const response = await fetch(`/items/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert(data.message || 'Failed to delete item');
        }
    } catch (error) {
        console.error('Error deleting item:', error);
        alert('Failed to delete item. Please try again.');
    }
}
</script>
@endsection