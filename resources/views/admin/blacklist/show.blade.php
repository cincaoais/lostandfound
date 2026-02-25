@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app1')

@section('title', 'Blacklist Details - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Blacklist Entry Details</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">View and manage blacklist entry for {{ $blacklistEntry->user->username ?? 'Unknown User' }}</p>
                </div>
                
                <div class="flex space-x-3">
                    
                    
                    @if($blacklistEntry->status === 'active')
                    <button onclick="removeFromBlacklist()" 
                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-user-check mr-2"></i>
                        Remove from Blacklist
                    </button>
                    @endif
                    
                    <a href="{{ route('admin.blacklist.index') }}" 
                       class="inline-flex items-center px-4 py-2 rounded-lg hover:opacity-80 transition-colors"
                       style="background: var(--border-color); color: var(--text-primary);">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Blacklist Entry Details -->
                <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                        <i class="fas fa-ban text-red-600 mr-2"></i>
                        Blacklist Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Blacklist ID</label>
                            <p class="font-mono" style="color: var(--text-primary);">#{{ $blacklistEntry->blacklistID }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Status</label>
                            <div>{!! $blacklistEntry->statusBadge !!}</div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Type</label>
                            <div>{!! $blacklistEntry->typeBadge !!}</div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Created Date</label>
                            <p style="color: var(--text-primary);">{{ $blacklistEntry->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Created By</label>
                            <p style="color: var(--text-primary);">{{ $blacklistEntry->createdBy->adminName ?? 'System' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Expiry Date</label>
                            @if($blacklistEntry->expiry_date)
                                <p style="color: var(--text-primary);">{{ $blacklistEntry->expiry_date->format('M d, Y') }}</p>
                                @if($blacklistEntry->getDaysUntilExpiry() !== null)
                                    <p class="text-sm {{ $blacklistEntry->getDaysUntilExpiry() > 0 ? '' : 'text-red-600' }}" style="{{ $blacklistEntry->getDaysUntilExpiry() > 0 ? 'color: var(--admin-primary);' : '' }}">
                                        {{ $blacklistEntry->getDaysUntilExpiry() > 0 ? $blacklistEntry->getDaysUntilExpiry() . ' days remaining' : 'Expired' }}
                                    </p>
                                @endif
                            @else
                                <p class="text-red-600 font-medium">Permanent</p>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Reason -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Reason</label>
                        <div class="p-4 rounded-lg border" style="background: var(--bg-primary); border-color: var(--border-color);">
                            <p class="whitespace-pre-wrap" style="color: var(--text-primary);">{{ $blacklistEntry->reason }}</p>
                        </div>
                    </div>
                    
                    <!-- Evidence -->
                    @if($blacklistEntry->evidence_url)
                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Evidence</label>
                        <a href="{{ $blacklistEntry->evidence_url }}" target="_blank" 
                           class="inline-flex items-center hover:opacity-80" style="color: var(--admin-primary);">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            View Evidence
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Appeal Information -->
                @if($blacklistEntry->status === 'appealed' && $blacklistEntry->appeal_reason)
                <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                        <i class="fas fa-gavel text-purple-600 mr-2"></i>
                        Appeal Information
                    </h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Appeal Date</label>
                            <p style="color: var(--text-primary);">{{ $blacklistEntry->appeal_date->format('M d, Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">User's Appeal Reason</label>
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-blue-900 whitespace-pre-wrap">{{ $blacklistEntry->appeal_reason }}</p>
                            </div>
                        </div>
                        
                        
                    </div>
                </div>
                @endif

                <!-- User Complaint History -->
                <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                        <i class="fas fa-history mr-2" style="color: var(--admin-primary);"></i>
                        User Complaint History
                    </h2>
                    
                    @if($userComplaints->count() > 0)
                        <div class="space-y-4">
                            @foreach($userComplaints as $complaint)
                            <div class="border rounded-lg p-4 hover:bg-gray-50" style="border-color: var(--border-color);">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3 mb-2">
                                            <h4 class="font-medium" style="color: var(--text-primary);">{{ $complaint->subject }}</h4>
                                            {!! $complaint->statusBadge !!}
                                            {!! $complaint->blacklistStatusBadge !!}
                                        </div>
                                        <p class="text-sm mb-2" style="color: var(--text-secondary);">{{ Str::limit($complaint->description, 100) }}</p>
                                        <div class="text-xs" style="color: var(--text-secondary);">
                                            Submitted: {{ $complaint->dateSubmit->format('M d, Y H:i') }}
                                            @if($complaint->reason)
                                                • Category: {{ ucwords(str_replace('_', ' ', $complaint->reason)) }}
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.complaints.show', $complaint->complaintID) }}" 
                                       class="text-sm ml-4 hover:opacity-80" style="color: var(--admin-primary);">
                                        View Details
                                    </a>
                                </div>
                            </div>
                            @endforeach
                            
                            <!-- Pagination -->
                            <div class="mt-6">
                                {{ $userComplaints->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-4xl mb-4" style="color: var(--border-color);"></i>
                            <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No Complaints Found</h3>
                            <p style="color: var(--text-secondary);">This user has not submitted any complaints.</p>
                        </div>
                    @endif
                </div>

                <!-- Suspicious Activity Patterns -->
                @if(count($suspiciousPatterns) > 0)
                <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                        Detected Suspicious Patterns
                    </h2>
                    
                    <div class="space-y-3">
                        @foreach($suspiciousPatterns as $pattern)
                        <div class="flex items-center space-x-3 p-3 border rounded-lg {{ $pattern['severity'] === 'high' ? 'bg-red-50 border-red-200' : 'bg-yellow-50 border-yellow-200' }}">
                            <span class="px-2 py-1 text-xs rounded-full font-medium {{ $pattern['severity'] === 'high' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($pattern['severity']) }}
                            </span>
                            <span class="text-sm {{ $pattern['severity'] === 'high' ? 'text-red-700' : 'text-yellow-700' }}">
                                {{ $pattern['details'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- User Information -->
                <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-user mr-2" style="color: var(--admin-primary);"></i>
                        User Information
                    </h3>
                    
                    @if($blacklistEntry->user)
                    <div class="space-y-3">
                        <div class="text-center mb-4">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3" style="background: var(--bg-primary);">
                                <i class="fas fa-user text-2xl" style="color: var(--text-secondary);"></i>
                            </div>
                            <h4 class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->user->username }}</h4>
                            <p class="text-sm" style="color: var(--text-secondary);">{{ $blacklistEntry->user->userEmail }}</p>
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span style="color: var(--text-secondary);">User ID:</span>
                                <span class="font-medium" style="color: var(--text-primary);">#{{ $blacklistEntry->user->userID }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span style="color: var(--text-secondary);">Join Date:</span>
                                <span class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->user->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span style="color: var(--text-secondary);">Total Complaints:</span>
                                <span class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->user->complaints->count() }}</span>
                            </div>
                            @if($blacklistEntry->phone)
                            <div class="flex justify-between">
                                <span style="color: var(--text-secondary);">Phone:</span>
                                <span class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->phone }}</span>
                            </div>
                            @endif
                            @if($blacklistEntry->ip_address)
                            <div class="flex justify-between">
                                <span style="color: var(--text-secondary);">Last IP:</span>
                                <span class="font-medium font-mono text-xs" style="color: var(--text-primary);">{{ $blacklistEntry->ip_address }}</span>
                            </div>
                            @endif
                        </div>
                        
                        <div class="pt-3 border-t" style="border-color: var(--border-color);">
                            <a href="#" class="text-sm hover:opacity-80" style="color: var(--admin-primary);">
                                <i class="fas fa-external-link-alt mr-1"></i>
                                View Full Profile
                            </a>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-slash text-2xl mb-2" style="color: var(--border-color);"></i>
                        <p style="color: var(--text-secondary);">User information not available</p>
                    </div>
                    @endif
                </div>

               
                <!-- Timeline -->
                <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-timeline text-indigo-600 mr-2"></i>
                        Timeline
                    </h3>
                    
                    <div class="space-y-4">
                        <!-- Blacklist Created -->
                        <div class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-ban text-red-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium" style="color: var(--text-primary);">Added to Blacklist</p>
                                <p class="text-xs" style="color: var(--text-secondary);">{{ $blacklistEntry->created_at->format('M d, Y H:i') }}</p>
                                <p class="text-xs" style="color: var(--text-secondary);">by {{ $blacklistEntry->createdBy->adminName ?? 'System' }}</p>
                            </div>
                        </div>
                        
                        @if($blacklistEntry->status === 'appealed' && $blacklistEntry->appeal_date)
                        <!-- Appeal Submitted -->
                        <div class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-gavel text-purple-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium" style="color: var(--text-primary);">Appeal Submitted</p>
                                <p class="text-xs" style="color: var(--text-secondary);">{{ $blacklistEntry->appeal_date->format('M d, Y H:i') }}</p>
                                <p class="text-xs" style="color: var(--text-secondary);">by {{ $blacklistEntry->user->username ?? 'User' }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($blacklistEntry->status === 'inactive')
                        <!-- Removed from Blacklist -->
                        <div class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-check text-green-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium" style="color: var(--text-primary);">Removed from Blacklist</p>
                                <p class="text-xs" style="color: var(--text-secondary);">{{ $blacklistEntry->updated_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($blacklistEntry->expiry_date)
                        <!-- Expiry Information -->
                        <div class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-clock text-yellow-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium" style="color: var(--text-primary);">
                                    {{ $blacklistEntry->isExpired() ? 'Expired' : 'Will Expire' }}
                                </p>
                                <p class="text-xs" style="color: var(--text-secondary);">{{ $blacklistEntry->expiry_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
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

            <form id="appealForm">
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
                              style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary); focus:ring-color: var(--admin-primary);"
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

<script>
function removeFromBlacklist() {
    if (confirm('Are you sure you want to remove this user from the blacklist? They will be able to report items and submit complaints again.')) {
        fetch(`/admin/blacklist/{{ $blacklistEntry->blacklistID }}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => {
                    window.location.href = '{{ route("admin.blacklist.index") }}';
                }, 2000);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred.', 'error');
        });
    }
}

function handleAppeal() {
    document.getElementById('appealModal').classList.remove('hidden');
}

function closeAppealModal() {
    document.getElementById('appealModal').classList.add('hidden');
    document.getElementById('appealForm').reset();
}

function processAppeal(action) {
    // Set the radio button and submit
    document.querySelector(`input[name="action"][value="${action}"]`).checked = true;
    document.getElementById('appealForm').dispatchEvent(new Event('submit'));
}

document.getElementById('appealForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const action = formData.get('action');
    const adminNotes = formData.get('admin_notes');
    
    if (!action) {
        alert('Please select an action for the appeal.');
        return;
    }
    
    const submitBtn = document.getElementById('appealSubmitBtn');
    submitBtn.textContent = 'Processing...';
    submitBtn.disabled = true;
    
    fetch(`/admin/blacklist/{{ $blacklistEntry->blacklistID }}/appeal`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            action: action,
            admin_notes: adminNotes
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeAppealModal();
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while processing the appeal.', 'error');
    })
    .finally(() => {
        submitBtn.textContent = 'Process Appeal';
        submitBtn.disabled = false;
    });
});

function exportDetails() {
    // Create export data
    const exportData = {
        blacklist_id: '{{ $blacklistEntry->blacklistID }}',
        user: '{{ $blacklistEntry->user->username ?? "Unknown" }}',
        email: '{{ $blacklistEntry->email }}',
        type: '{{ $blacklistEntry->blacklist_type }}',
        status: '{{ $blacklistEntry->status }}',
        reason: '{{ addslashes($blacklistEntry->reason) }}',
        created_date: '{{ $blacklistEntry->created_at->format("Y-m-d H:i:s") }}',
        expiry_date: '{{ $blacklistEntry->expiry_date ? $blacklistEntry->expiry_date->format("Y-m-d") : "Permanent" }}',
        created_by: '{{ $blacklistEntry->createdBy->adminName ?? "System" }}'
    };
    
    // Create and download JSON file
    const dataStr = JSON.stringify(exportData, null, 2);
    const dataBlob = new Blob([dataStr], {type: 'application/json'});
    const url = URL.createObjectURL(dataBlob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `blacklist_entry_{{ $blacklistEntry->blacklistID }}_{{ date('Y-m-d') }}.json`;
    link.click();
    URL.revokeObjectURL(url);
    
    showToast('Blacklist details exported successfully', 'success');
}

function addNote() {
    const note = prompt('Add an admin note for this blacklist entry:');
    if (note && note.trim()) {
        showToast('Note functionality would be implemented here', 'info');
        // In a real implementation, you would save this note to the database
        // You could create a new route and method to handle admin notes
    }
}

function showToast(message, type) {
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : type === 'info' ? 'bg-blue-500' : 'bg-gray-500';
    const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'info' ? 'info-circle' : 'bell';
    
    toast.className = `fixed top-4 right-4 text-white px-6 py-3 rounded-lg shadow-lg z-50 ${bgColor}`;
    toast.innerHTML = `<i class="fas fa-${icon} mr-2"></i>${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 3000);
}

// Close modal when clicking outside
document.getElementById('appealModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAppealModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeAppealModal();
    }
});

// Auto-close any lingering toasts on page load
document.addEventListener('DOMContentLoaded', function() {
    // Remove any existing toasts after a delay
    setTimeout(() => {
        const existingToasts = document.querySelectorAll('.fixed.top-4.right-4');
        existingToasts.forEach(toast => {
            if (toast.classList.contains('bg-green-500') || toast.classList.contains('bg-red-500') || toast.classList.contains('bg-blue-500')) {
                toast.remove();
            }
        });
    }, 100);
});
</script>

@endsection