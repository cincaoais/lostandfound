@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app1')

@section('title', 'Complaint Management - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('admin.components.breadcrumb', ['items' => [['label' => 'Complaints']]])

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Complaint Management</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">
                        @if(request('blacklist_status') == 'flagged')
                            Flagged Complaints - Suspicious Activity Detected
                        @else
                            Review and manage user complaints
                        @endif
                    </p>
                </div>
                
                <!-- Show Clear Flags button if viewing flagged complaints -->
                @if(request('blacklist_status') == 'flagged')
                <button onclick="clearFlags('flagged')" 
                        class="inline-flex items-center px-4 py-2 text-white rounded-lg transition-colors hover:opacity-90"
                        style="background-color: #ea580c;">
                    <i class="fas fa-eraser mr-2"></i>
                    Clear All Flags
                </button>
                @endif
            </div>
            
            <!-- Show special alert for flagged complaints -->
            @if(request('blacklist_status') == 'flagged')
            <div class="mt-4 rounded-lg p-4" style="background-color: #fefce8; border: 1px solid #fde047;">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3" style="color: #d97706;"></i>
                    <div>
                        <h3 class="font-medium" style="color: #92400e;">Viewing Flagged Complaints</h3>
                        <p class="text-sm" style="color: #a16207;">These complaints have been automatically flagged for suspicious activity patterns.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Status Filter Tabs -->
        <div class="rounded-lg shadow-sm border mb-6" style="background-color: var(--bg-secondary); border-color: var(--border-color);">
            <div class="border-b" style="border-color: var(--border-color);">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <a href="{{ route('admin.complaints.index') }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                              {{ request('status', 'all') == 'all' && !request('blacklist_status') ? 
                                 'text-white border-b-2' : 'border-transparent hover:border-gray-300' }}"
                       style="{{ request('status', 'all') == 'all' && !request('blacklist_status') ? 
                                'color: var(--admin-primary); border-color: var(--admin-primary);' : 
                                'color: var(--text-secondary);' }}">
                        All Complaints ({{ $allComplaintsCount }})
                    </a>
                    <a href="{{ route('admin.complaints.index', ['status' => 'pending']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                              {{ request('status') == 'pending' ? 
                                 'text-white border-b-2' : 'border-transparent hover:border-gray-300' }}"
                       style="{{ request('status') == 'pending' ? 
                                'color: #eab308; border-color: #eab308;' : 
                                'color: var(--text-secondary);' }}">
                        Pending ({{ $pendingComplaintsCount }})
                    </a>
                    <a href="{{ route('admin.complaints.index', ['status' => 'in_progress']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                              {{ request('status') == 'in_progress' ? 
                                 'text-white border-b-2' : 'border-transparent hover:border-gray-300' }}"
                       style="{{ request('status') == 'in_progress' ? 
                                'color: #3b82f6; border-color: #3b82f6;' : 
                                'color: var(--text-secondary);' }}">
                        In Progress ({{ $inProgressComplaintsCount }})
                    </a>
                    <a href="{{ route('admin.complaints.index', ['status' => 'resolved']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                              {{ request('status') == 'resolved' ? 
                                 'text-white border-b-2' : 'border-transparent hover:border-gray-300' }}"
                       style="{{ request('status') == 'resolved' ? 
                                'color: #10b981; border-color: #10b981;' : 
                                'color: var(--text-secondary);' }}">
                        Resolved ({{ $resolvedComplaintsCount }})
                    </a>
                    <a href="{{ route('admin.complaints.index', ['status' => 'closed']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                              {{ request('status') == 'closed' ? 
                                 'text-white border-b-2' : 'border-transparent hover:border-gray-300' }}"
                       style="{{ request('status') == 'closed' ? 
                                'color: #6b7280; border-color: #6b7280;' : 
                                'color: var(--text-secondary);' }}">
                        Closed ({{ $closedComplaintsCount }})
                    </a>
                    
                    <!-- Flagged Complaints Tab -->
                    @if(isset($flaggedComplaintsCount) && $flaggedComplaintsCount > 0)
                    <a href="{{ route('admin.complaints.index', ['blacklist_status' => 'flagged']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors
                              {{ request('blacklist_status') == 'flagged' ? 
                                 'text-white border-b-2' : 'border-transparent hover:border-gray-300' }}"
                       style="{{ request('blacklist_status') == 'flagged' ? 
                                'color: #ea580c; border-color: #ea580c;' : 
                                'color: var(--text-secondary);' }}">
                        <i class="fas fa-flag mr-1"></i>
                        Flagged ({{ $flaggedComplaintsCount }})
                    </a>
                    @endif
                </nav>
            </div>
        </div>

        <!-- Complaints List -->
        <div class="rounded-lg shadow-sm border" style="background-color: var(--bg-secondary); border-color: var(--border-color);">
            <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">
                    @if(request('blacklist_status') == 'flagged')
                        Flagged Complaints
                    @elseif(request('status') == 'pending')
                        Pending Complaints
                    @elseif(request('status') == 'in_progress')
                        In Progress Complaints
                    @elseif(request('status') == 'resolved')
                        Resolved Complaints
                    @elseif(request('status') == 'closed')
                        Closed Complaints
                    @else
                        All Complaints
                    @endif
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                @if($complaints->count() > 0)
                    <table class="min-w-full divide-y" style="divide-color: var(--border-color);">
                        <thead style="background-color: var(--bg-primary);">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Subject</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Date Submitted</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                                @if(request('blacklist_status') == 'flagged')
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Blacklist Status</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="complaint-table-body divide-y" style="background-color: var(--bg-secondary); divide-color: var(--border-color);">
                            @foreach($complaints as $complaint)
                            <tr class="complaint-row {{ request('blacklist_status') == 'flagged' ? 'border-l-4' : '' }}"
                                style="{{ request('blacklist_status') == 'flagged' ? 'border-left-color: #ea580c;' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: var(--text-primary);">
                                    #{{ $complaint->complaintID }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: var(--admin-primary); opacity: 0.1;">
                                            <i class="fas fa-user" style="color: var(--admin-primary);"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $complaint->user->username ?? 'Unknown' }}</div>
                                            <div class="text-sm" style="color: var(--text-secondary);">{{ $complaint->user->userEmail ?? 'No email' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $complaint->subject }}</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">{{ Str::limit($complaint->description, 60) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                    {{ $complaint->dateSubmit->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {!! $complaint->statusBadge !!}
                                </td>
                                @if(request('blacklist_status') == 'flagged')
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" 
                                          style="background-color: #fed7aa; color: #9a3412;">
                                        Flagged
                                    </span>
                                </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="viewComplaint({{ $complaint->complaintID }})"
                                                class="action-btn hover:opacity-75 transition-opacity"
                                                style="color: var(--admin-primary);">
                                            View
                                        </button>
                                        @if($complaint->status !== 'closed')
                                        <button onclick="updateStatus({{ $complaint->complaintID }}, '{{ $complaint->user->username ?? 'Unknown' }}', '{{ $complaint->subject }}')"
                                                class="action-btn hover:opacity-75 transition-opacity"
                                                style="color: #10b981;">
                                            Update
                                        </button>
                                        @endif
                                        
                                        @if(request('blacklist_status') == 'flagged')
                                        <button onclick="clearSingleFlag({{ $complaint->complaintID }})"
                                                class="action-btn hover:opacity-75 transition-opacity"
                                                style="color: #ea580c;">
                                            Clear Flag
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
                        {{ $complaints->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-6xl mb-4" style="color: var(--text-secondary); opacity: 0.3;"></i>
                        <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">
                            @if(request('blacklist_status') == 'flagged')
                                No Flagged Complaints Found
                            @else
                                No Complaints Found
                            @endif
                        </h3>
                        <p style="color: var(--text-secondary);">
                            @if(request('blacklist_status') == 'flagged')
                                No complaints have been flagged for suspicious activity.
                            @else
                                No complaints match the current filters.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- View Complaint Modal -->
<div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-2xl max-h-screen overflow-y-auto" style="background-color: var(--bg-secondary);">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold" style="color: var(--text-primary);">Complaint Details</h3>
                <button onclick="closeViewModal()" class="transition-colors" style="color: var(--text-secondary);" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="complaintDetails">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div id="updateModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-md" style="background-color: var(--bg-secondary);">
            <div class="text-center mb-6">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background-color: var(--admin-primary); opacity: 0.1;">
                    <i class="fas fa-edit text-2xl" style="color: var(--admin-primary);"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" style="color: var(--text-primary);">Update Complaint Status</h3>
                <p id="updateModalContent" style="color: var(--text-secondary);"></p>
            </div>

            <form id="updateForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Status</label>
                    <select name="status" id="statusSelect" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 transition-colors" 
                            style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="admin_response" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Admin Response</label>
                    <textarea id="admin_response" name="admin_response" rows="4"
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 transition-colors"
                              style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);"
                              placeholder="Add your response or notes about this complaint..."></textarea>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeUpdateModal()" 
                            class="flex-1 font-medium py-2 px-4 rounded-lg transition-colors border"
                            style="background-color: var(--bg-primary); color: var(--text-secondary); border-color: var(--border-color);"
                            onmouseover="this.style.backgroundColor='var(--border-color)'" 
                            onmouseout="this.style.backgroundColor='var(--bg-primary)'">
                        Cancel
                    </button>
                    <button type="submit" id="updateSubmitBtn"
                            class="flex-1 text-white font-medium py-2 px-4 rounded-lg transition-colors"
                            style="background-color: var(--admin-primary);"
                            onmouseover="this.style.opacity='0.9'" 
                            onmouseout="this.style.opacity='1'">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Custom styles for dynamic theming */
.complaint-row:hover {
    background-color: var(--bg-primary) !important;
}

.action-btn:hover {
    opacity: 0.75;
}

/* Dark mode specific overrides */
[data-theme="dark"] .complaint-table-body {
    background-color: var(--bg-secondary) !important;
}

[data-theme="dark"] .complaint-row:hover {
    background-color: var(--bg-primary) !important;
}

/* Focus states using CSS variables */
select:focus,
textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

[data-theme="dark"] select:focus,
[data-theme="dark"] textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

/* Modal styling */
#viewModal > div > div,
#updateModal > div > div {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

[data-theme="dark"] #viewModal > div > div,
[data-theme="dark"] #updateModal > div > div {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* Table row transitions */
.complaint-row {
    transition: background-color 0.2s ease;
}

/* Button hover effects */
button.action-btn {
    transition: opacity 0.2s ease;
    cursor: pointer;
}

/* Status badge styling - ensure they work with theme */
.complaint-table-body .inline-flex {
    transition: all 0.2s ease;
}
</style>

<script>
let currentComplaintId = null;

// Clear individual flag
function clearSingleFlag(complaintId) {
    if (confirm('Clear the flagged status for this complaint?')) {
        fetch(`/admin/complaints/${complaintId}/clear-flag`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Flag cleared successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('Error clearing flag', 'error');
            }
        })
        .catch(error => {
            showToast('Error clearing flag', 'error');
        });
    }
}

// Clear all flagged complaints
function clearFlags(action) {
    const message = action === 'flagged' ? 
        'Clear flagged status from all flagged complaints?' : 
        'Clear flagged status from resolved complaints?';
        
    if (confirm(message)) {
        fetch('/admin/blacklist/clear-flags', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ action: 'all' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => {
                    window.location.href = '{{ route("admin.complaints.index") }}';
                }, 1500);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Error clearing flags', 'error');
        });
    }
}

// View complaint function
function viewComplaint(complaintId) {
    // Show loading state
    document.getElementById('complaintDetails').innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-2xl" style="color: var(--text-secondary);"></i></div>';
    document.getElementById('viewModal').classList.remove('hidden');
    
    // Fetch complaint details
    fetch(`/admin/complaints/${complaintId}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('complaintDetails').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('complaintDetails').innerHTML = '<div class="text-center py-8" style="color: #dc2626;">Error loading complaint details.</div>';
        });
}

// Close view modal
function closeViewModal() {
    document.getElementById('viewModal').classList.add('hidden');
}

// Update status function
function updateStatus(complaintId, username, subject) {
    currentComplaintId = complaintId;
    document.getElementById('updateModalContent').textContent = `Update status for complaint from ${username}: "${subject}"`;
    document.getElementById('updateModal').classList.remove('hidden');
}

// Close update modal
function closeUpdateModal() {
    document.getElementById('updateModal').classList.add('hidden');
    currentComplaintId = null;
    document.getElementById('updateForm').reset();
}

// Update form submission
document.getElementById('updateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentComplaintId) return;
    
    const formData = new FormData(e.target);
    const status = formData.get('status');
    const adminResponse = formData.get('admin_response');
    
    const submitBtn = document.getElementById('updateSubmitBtn');
    submitBtn.textContent = 'Updating...';
    submitBtn.disabled = true;
    
    fetch(`/admin/complaints/${currentComplaintId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            status: status,
            admin_response: adminResponse
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Complaint status updated successfully!', 'success');
            closeUpdateModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while updating the complaint status.', 'error');
    })
    .finally(() => {
        submitBtn.textContent = 'Update Status';
        submitBtn.disabled = false;
    });
});

// Close modals when clicking outside
document.getElementById('viewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeViewModal();
    }
});

document.getElementById('updateModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeUpdateModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeViewModal();
        closeUpdateModal();
    }
});
</script>

@endsection