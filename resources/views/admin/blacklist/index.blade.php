@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app1')

@section('title', 'Blacklist Management - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('admin.components.breadcrumb', ['items' => [['label' => 'Blacklist Management']]])

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Blacklist Management</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Manage blacklisted users and review appeals</p>
                </div>
                
                <div class="flex space-x-3">
                    
                    <a href="{{ route('admin.blacklist.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-ban mr-2"></i>
                        Add to Blacklist
                    </a>
                    <a href="{{ route('admin.blacklist.export') }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Export
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
            <div class="rounded-lg shadow p-6" style="background: var(--bg-secondary);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: var(--bg-primary);">
                        <i class="fas fa-list" style="color: var(--text-secondary);"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total</p>
                        <p class="text-2xl font-semibold" style="color: var(--text-primary);">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background: var(--bg-secondary);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100">
                        <i class="fas fa-ban text-red-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Active</p>
                        <p class="text-2xl font-semibold text-red-600">{{ $stats['active'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background: var(--bg-secondary);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: var(--bg-primary);">
                        <i class="fas fa-check" style="color: var(--text-secondary);"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Inactive</p>
                        <p class="text-2xl font-semibold" style="color: var(--text-secondary);">{{ $stats['inactive'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background: var(--bg-secondary);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: color-mix(in srgb, var(--admin-primary) 20%, transparent);">
                        <i class="fas fa-gavel" style="color: var(--admin-primary);"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Appeals</p>
                        <p class="text-2xl font-semibold" style="color: var(--admin-primary);">{{ $stats['appealed'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background: var(--bg-secondary);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Expired</p>
                        <p class="text-2xl font-semibold text-yellow-600">{{ $stats['expired'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flagged Users Alert -->
        @if(count($flaggedUsers) > 0)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                    <h3 class="font-medium text-yellow-900">Suspicious Activity Detected</h3>
                </div>
                <button onclick="showFlaggedUsers()" class="text-yellow-700 hover:text-yellow-900 font-medium text-sm">
                    View Details
                </button>
            </div>
            <p class="text-yellow-800">
                {{ count($flaggedUsers) }} user(s) have been flagged for suspicious complaint activity and may require review.
            </p>
        </div>
        @endif

        <!-- Filters -->
        <div class="rounded-lg shadow-sm border p-6 mb-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Status</label>
                    <select name="status" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2" style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);">
                        <option value="active" {{ $status == 'active' || $status == 'all' ? 'selected' : '' }}>Active Only</option>
                        <option value="appealed" {{ $status == 'appealed' ? 'selected' : '' }}>Under Appeal</option>
                        <option value="all_including_inactive" {{ $status == 'all_including_inactive' ? 'selected' : '' }}>All (Including Removed)</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Type</label>
                    <select name="type" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2" style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);">
                        <option value="all" {{ $type == 'all' ? 'selected' : '' }}>All Types</option>
                        <option value="complaint_abuse" {{ $type == 'complaint_abuse' ? 'selected' : '' }}>Complaint Abuse</option>
                        <option value="false_claims" {{ $type == 'false_claims' ? 'selected' : '' }}>False Claims</option>
                        <option value="harassment" {{ $type == 'harassment' ? 'selected' : '' }}>Harassment</option>
                        <option value="fraud" {{ $type == 'fraud' ? 'selected' : '' }}>Fraud</option>
                        <option value="system_abuse" {{ $type == 'system_abuse' ? 'selected' : '' }}>System Abuse</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Search</label>
                    <input type="text" name="search" value="{{ $search }}" 
                           placeholder="Username, email, or reason..."
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2" style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);">
                </div>
                
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 text-white px-4 py-2 rounded-md hover:opacity-90 transition-colors" style="background: var(--text-secondary);">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.blacklist.index') }}" 
                       class="px-4 py-2 rounded-md hover:opacity-80 transition-colors" style="background: var(--border-color); color: var(--text-primary);">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Blacklist Table -->
        <div class="rounded-lg shadow-sm border" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Blacklisted Users</h2>
            </div>
            
            <div class="overflow-x-auto">
                @if($blacklistEntries->count() > 0)
                    <table class="min-w-full divide-y" style="background: var(--bg-secondary); border-color: var(--border-color);">
                        <thead style="background: var(--bg-primary);">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Reason</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Expires</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="background: var(--bg-secondary); border-color: var(--border-color);">
                            @foreach($blacklistEntries as $entry)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-red-600"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $entry->user->username ?? 'Unknown' }}</div>
                                            <div class="text-sm" style="color: var(--text-secondary);">{{ $entry->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {!! $entry->typeBadge !!}
                                </td>
                                <td class="px-6 py-4 max-w-xs">
                                    <div class="text-sm truncate" style="color: var(--text-primary);" title="{{ $entry->reason }}">
                                        {{ Str::limit($entry->reason, 50) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {!! $entry->statusBadge !!}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                    {{ $entry->created_at->format('M d, Y') }}
                                    <div class="text-xs" style="color: var(--text-secondary);">{{ $entry->createdBy->adminName ?? 'System' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                    @if($entry->status === 'inactive')
                                        <span class="text-gray-500">N/A (Removed)</span>
                                    @elseif($entry->expiry_date)
                                        {{ $entry->expiry_date->format('M d, Y') }}
                                        @if($entry->getDaysUntilExpiry() !== null)
    <div class="text-xs {{ $entry->getDaysUntilExpiry() > 0 ? '' : 'text-red-500' }}" style="{{ $entry->getDaysUntilExpiry() > 0 ? 'color: var(--admin-primary);' : '' }}">
        {{ $entry->getDaysUntilExpiry() > 0 ? $entry->getDaysUntilExpiry() . ' days left' : 'Expired' }}
    </div>
@endif
                                    @else
                                        <span class="text-red-600">Permanent</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="viewBlacklistEntry({{ $entry->blacklistID }})"
                                                style="color: var(--admin-primary);" class="hover:opacity-80">
                                            View
                                        </button>
                                        @if($entry->status === 'appealed')
                                        <button onclick="handleAppealFromIndex({{ $entry->blacklistID }}, '{{ $entry->user->username ?? 'Unknown' }}')"
                                                class="text-purple-600 hover:text-purple-900">
                                            Review Appeal
                                        </button>
                                        @endif
                                        @if($entry->status === 'active')
                                        <button onclick="removeFromBlacklist({{ $entry->blacklistID }}, '{{ $entry->user->username ?? 'Unknown' }}')"
                                                class="text-green-600 hover:text-green-900">
                                            Remove
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t" style="border-color: var(--border-color);">
                        {{ $blacklistEntries->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-shield-alt text-6xl mb-4" style="color: var(--border-color);"></i>
                        <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No Blacklist Entries Found</h3>
                        <p style="color: var(--text-secondary);">No users match the current filters.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- View Blacklist Entry Modal -->
<div id="viewBlacklistModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-4xl max-h-screen overflow-y-auto" style="background: var(--bg-secondary);">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold" style="color: var(--text-primary);">Blacklist Entry Details</h3>
                <button onclick="closeViewBlacklistModal()" style="color: var(--text-secondary);" class="hover:opacity-80">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="blacklistDetails">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Appeal Processing Modal -->
<div id="appealModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-md" style="background: var(--bg-secondary);">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gavel text-purple-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" style="color: var(--text-primary);">Process Appeal</h3>
                <p style="color: var(--text-secondary);">Decide on the user's blacklist appeal</p>
            </div>

            <!-- Appeal Message Display (FIXED) -->
            <div id="appealMessageDisplay" class="mb-6 p-4 border-l-4 border-blue-500 bg-blue-50 hidden">
                <h4 class="font-medium text-blue-900 mb-2">User's Appeal Message:</h4>
                <p id="appealMessageText" class="text-blue-800 text-sm italic"></p>
            </div>

            <form id="appealForm">
                <input type="hidden" id="appealBlacklistId" value="">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Decision</label>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <input type="radio" id="approve" name="action" value="approve" class="mr-3">
                            <label for="approve" class="text-sm" style="color: var(--text-primary);">
                                <span class="font-medium text-green-600">Approve</span> - Remove from blacklist
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="reject" name="action" value="reject" class="mr-3">
                            <label for="reject" class="text-sm" style="color: var(--text-primary);">
                                <span class="font-medium text-red-600">Reject</span> - Keep blacklisted
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="admin_notes" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Admin Notes (Optional)</label>
                    <textarea id="admin_notes" name="admin_notes" rows="3"
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2"
                              style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary);"
                              placeholder="Add notes about your decision..."></textarea>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeAppealModal()" 
                            class="flex-1 font-medium py-2 px-4 rounded-lg transition-colors border hover:opacity-80"
                            style="background: var(--bg-primary); color: var(--text-primary); border-color: var(--border-color);">
                        Cancel
                    </button>
                    <button type="submit" id="appealSubmitBtn"
                            class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                        Process Appeal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Flagged Users Modal -->
<div id="flaggedUsersModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-6xl max-h-screen overflow-y-auto" style="background: var(--bg-secondary);">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold" style="color: var(--text-primary);">Flagged Users for Review</h3>
                <button onclick="closeFlaggedUsersModal()" style="color: var(--text-secondary);" class="hover:opacity-80">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="flaggedUsersContent">
                @if(count($flaggedUsers) > 0)
                <div class="space-y-4">
                    @foreach($flaggedUsers as $flaggedUser)
                    <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <input type="checkbox" name="flagged_users[]" value="{{ $flaggedUser['user']->userID }}" 
                                       class="mr-3 flagged-user-checkbox">
                                <div>
                                    <h4 class="font-medium" style="color: var(--text-primary);">{{ $flaggedUser['user']->username }}</h4>
                                    <p class="text-sm" style="color: var(--text-secondary);">{{ $flaggedUser['user']->userEmail }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-medium text-yellow-700">
                                {{ $flaggedUser['complaint_count'] }} complaints in 30 days
                            </span>
                        </div>
                        
                        <div class="space-y-2">
                            @foreach($flaggedUser['patterns'] as $pattern)
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs rounded-full {{ $pattern['severity'] === 'high' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($pattern['severity']) }}
                                </span>
                                <span class="text-sm" style="color: var(--text-primary);">{{ $pattern['details'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="border-t pt-4" style="border-color: var(--border-color);">
                        <form id="bulkBlacklistForm" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Blacklist Type</label>
                                    <select name="blacklist_type" required class="w-full px-3 py-2 border rounded-md" style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary);">
                                        <option value="">Select type...</option>
                                        <option value="complaint_abuse">Complaint Abuse</option>
                                        <option value="false_claims">False Claims</option>
                                        <option value="harassment">Harassment</option>
                                        <option value="fraud">Fraud</option>
                                        <option value="system_abuse">System Abuse</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Reason</label>
                                    <input type="text" name="reason" required maxlength="1000"
                                           placeholder="Reason for blacklisting..."
                                           class="w-full px-3 py-2 border rounded-md" style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary);">
                                </div>
                            </div>
                            
                            <div class="flex space-x-3">
                                <button type="button" onclick="selectAllFlagged()" 
                                        class="text-white px-4 py-2 rounded-md hover:opacity-90" style="background: var(--text-secondary);">
                                    Select All
                                </button>
                                <button type="submit" 
                                        class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                                    Blacklist Selected Users
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Image Modal for Full Size View -->
<div id="blacklistImageModal" class="fixed inset-0 bg-black bg-opacity-75 z-[60] hidden flex items-center justify-center p-4">
    <div class="relative max-w-screen-lg max-h-screen">
        <button onclick="closeBlacklistImageModal()" 
                class="absolute -top-10 right-0 text-white hover:text-gray-300 text-2xl">
            <i class="fas fa-times"></i>
        </button>
        <img id="blacklistModalImage" 
             src="" 
             alt="Evidence Image" 
             class="max-w-full max-h-full rounded-lg shadow-2xl"
             onerror="this.parentElement.innerHTML='<div class=\'text-white text-center\'><i class=\'fas fa-exclamation-triangle mr-2\'></i>Error loading image</div>'">
    </div>
</div>

<script>
// Add CSRF Token meta tag check
document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('meta[name="csrf-token"]')) {
        console.error('CSRF token not found. Please add it to your layout head section.');
    }
});

let currentBlacklistId = null;

// Fixed view function that returns clean modal content
function viewBlacklistEntry(blacklistId) {
    console.log('Viewing blacklist entry:', blacklistId);
    
    const detailsContainer = document.getElementById('blacklistDetails');
    const viewModal = document.getElementById('viewBlacklistModal');
    
    if (!detailsContainer || !viewModal) {
        console.error('Modal elements not found');
        showToast('Error: Modal elements not found', 'error');
        return;
    }
    
    detailsContainer.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-2xl" style="color: var(--border-color);"></i></div>';
    viewModal.classList.remove('hidden');
    
    fetch(`/admin/blacklist/${blacklistId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            detailsContainer.innerHTML = data.html;
            // Re-initialize any event listeners for dynamically loaded content if needed
        } else {
            detailsContainer.innerHTML = '<div class="text-center py-8 text-red-600">Error loading details.</div>';
            showToast('Error loading blacklist details', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        detailsContainer.innerHTML = '<div class="text-center py-8 text-red-600">Error loading details.</div>';
        showToast('Error loading blacklist details', 'error');
    });
}

function closeViewBlacklistModal() {
    document.getElementById('viewBlacklistModal').classList.add('hidden');
}

// FIXED: Handle appeal from index with better error handling
function handleAppealFromIndex(blacklistId, username) {
    console.log('Handling appeal for blacklist ID:', blacklistId, 'Username:', username); // Debug log
    
    // Fetch appeal data first
    fetch(`/admin/blacklist/${blacklistId}/appeal-data`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.appeal_reason) {
            openAppealModalWithMessage(blacklistId, data.appeal_reason, data.user.username || username);
        } else {
            // If no appeal message, still open modal
            openAppealModal(blacklistId, username);
        }
    })
    .catch(error => {
        console.error('Error fetching appeal data:', error);
        // Still open modal even if fetch fails
        openAppealModal(blacklistId, username);
    });
}

function openAppealModal(blacklistId, username = 'User') {
    console.log('Opening appeal modal for:', blacklistId, username); // Debug log
    
    document.getElementById('appealBlacklistId').value = blacklistId;
    document.getElementById('appealMessageDisplay').classList.add('hidden');
    
    // Update modal title
    const modalTitle = document.querySelector('#appealModal h3');
    if (modalTitle) {
        modalTitle.textContent = `Process Appeal - ${username}`;
    }
    
    document.getElementById('appealModal').classList.remove('hidden');
}

function openAppealModalWithMessage(blacklistId, appealMessage, username) {
    console.log('Opening appeal modal with message for:', blacklistId, username); // Debug log
    
    document.getElementById('appealBlacklistId').value = blacklistId;
    
    // Show and populate the appeal message
    const messageDisplay = document.getElementById('appealMessageDisplay');
    const messageText = document.getElementById('appealMessageText');
    
    if (messageDisplay && messageText) {
        messageText.textContent = appealMessage;
        messageDisplay.classList.remove('hidden');
    }
    
    // Update modal title to include username
    const modalTitle = document.querySelector('#appealModal h3');
    if (modalTitle) {
        modalTitle.textContent = `Process Appeal - ${username}`;
    }
    
    document.getElementById('appealModal').classList.remove('hidden');
}

function closeAppealModal() {
    document.getElementById('appealModal').classList.add('hidden');
    document.getElementById('appealForm').reset();
    
    // Hide appeal message display
    const messageDisplay = document.getElementById('appealMessageDisplay');
    if (messageDisplay) {
        messageDisplay.classList.add('hidden');
    }
    
    currentBlacklistId = null;
    
    // Reset modal title
    const modalTitle = document.querySelector('#appealModal h3');
    if (modalTitle) {
        modalTitle.textContent = 'Process Appeal';
    }
}

// Functions that work from within the view modal
function processAppealFromModal(action, blacklistId, appealMessage) {
    if (action === 'show') {
        // Close view modal and open appeal modal with message
        closeViewBlacklistModal();
        setTimeout(() => {
            openAppealModalWithMessage(blacklistId, appealMessage, 'User');
        }, 300);
        return;
    }
    
    if (confirm(`Are you sure you want to ${action} this appeal?`)) {
        const adminNotes = prompt('Add optional admin notes:');
        
        processAppeal(blacklistId, action, adminNotes || '');
    }
}

function removeFromBlacklistFromModal(blacklistId, username) {
    if (confirm(`Are you sure you want to remove ${username} from the blacklist?`)) {
        removeFromBlacklistAPI(blacklistId, () => {
            showToast('User removed from blacklist successfully!', 'success');
            // Refresh the modal content to show the updated status
            refreshModalContent(blacklistId);
        });
    }
}

function exportDetailsFromModal(blacklistId) {
    showToast('Export functionality coming soon', 'info');
}

// Regular remove function for table buttons
function removeFromBlacklist(blacklistId, username) {
    if (confirm(`Are you sure you want to remove ${username} from the blacklist?`)) {
        removeFromBlacklistAPI(blacklistId, () => {
            setTimeout(() => location.reload(), 1500);
        });
    }
}

// Helper function for API calls
function removeFromBlacklistAPI(blacklistId, successCallback) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showToast('CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    fetch(`/admin/blacklist/${blacklistId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            if (successCallback) successCallback();
        } else {
            showToast(data.message || 'An error occurred.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while removing from blacklist.', 'error');
    });
}

// Function to refresh modal content
function refreshModalContent(blacklistId) {
    document.getElementById('blacklistDetails').innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-2xl" style="color: var(--border-color);"></i><p class="mt-2">Refreshing...</p></div>';
    
    fetch(`/admin/blacklist/${blacklistId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            document.getElementById('blacklistDetails').innerHTML = data.html;
        } else {
            document.getElementById('blacklistDetails').innerHTML = '<div class="text-center py-8 text-red-600">Error loading updated details.</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('blacklistDetails').innerHTML = '<div class="text-center py-8 text-red-600">Error loading updated details.</div>';
    });
}

function processAppeal(blacklistId, action, adminNotes) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showToast('CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    fetch(`/admin/blacklist/${blacklistId}/appeal`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            action: action,
            admin_notes: adminNotes
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeViewBlacklistModal();
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast(data.message || 'An error occurred.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while processing the appeal.', 'error');
    });
}

// Appeal form submission with better error handling
document.getElementById('appealForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const action = formData.get('action');
    const adminNotes = formData.get('admin_notes');
    const blacklistId = document.getElementById('appealBlacklistId').value;
    
    if (!action) {
        showToast('Please select an action for the appeal.', 'error');
        return;
    }
    
    if (!blacklistId) {
        showToast('Invalid blacklist ID.', 'error');
        return;
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showToast('CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    const submitBtn = document.getElementById('appealSubmitBtn');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Processing...';
    submitBtn.disabled = true;
    
    fetch(`/admin/blacklist/${blacklistId}/appeal`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            action: action,
            admin_notes: adminNotes
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeAppealModal();
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast(data.message || 'An error occurred.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while processing the appeal.', 'error');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
});

// Flagged Users Functions
function showFlaggedUsers() {
    document.getElementById('flaggedUsersModal').classList.remove('hidden');
}

function closeFlaggedUsersModal() {
    document.getElementById('flaggedUsersModal').classList.add('hidden');
}

function selectAllFlagged() {
    const checkboxes = document.querySelectorAll('.flagged-user-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
}

// Run Detection Function
function runDetection() {
    showToast('Running detection...', 'info');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showToast('CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    fetch('/admin/blacklist/run-detection', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast(data.message || 'Detection failed.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while running detection.', 'error');
    });
}

// Bulk Blacklist Form
document.getElementById('bulkBlacklistForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const selectedUsers = Array.from(document.querySelectorAll('.flagged-user-checkbox:checked')).map(cb => cb.value);
    
    if (selectedUsers.length === 0) {
        showToast('Please select at least one user to blacklist.', 'error');
        return;
    }
    
    const formData = new FormData(e.target);
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    
    if (!csrfToken) {
        showToast('CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    fetch('/admin/blacklist/bulk-add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            user_ids: selectedUsers,
            blacklist_type: formData.get('blacklist_type'),
            reason: formData.get('reason')
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeFlaggedUsersModal();
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast(data.message || 'Bulk blacklist failed.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while processing bulk blacklist.', 'error');
    });
});

// Toast notification function
function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500'} text-white`;
    toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-2"></i>${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 3000);
}

// Close modals when clicking outside or pressing Escape
document.getElementById('viewBlacklistModal').addEventListener('click', function(e) {
    if (e.target === this) closeViewBlacklistModal();
});

document.getElementById('appealModal').addEventListener('click', function(e) {
    if (e.target === this) closeAppealModal();
});

document.getElementById('flaggedUsersModal').addEventListener('click', function(e) {
    if (e.target === this) closeFlaggedUsersModal();
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        // Close all modals
        closeViewBlacklistModal();
        closeAppealModal();
        closeFlaggedUsersModal();
        
    }
});



</script>

@endsection