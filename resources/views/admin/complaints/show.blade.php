<!-- This is returned as HTML for the modal -->
<div class="space-y-6">
    <!-- Complaint Header -->
    <div class="border-b border-gray-200 pb-4">
        <div class="flex items-center justify-between mb-2">
            <h4 class="text-lg font-semibold text-gray-900">Complaint #{{ $complaint->complaintID }}</h4>
            {!! $complaint->statusBadge !!}
        </div>
        <p class="text-sm text-gray-500">
            Submitted on {{ $complaint->dateSubmit->format('M d, Y \a\t H:i') }}
        </p>
    </div>

    <!-- User Information -->
    <div class="bg-gray-50 rounded-lg p-4">
        <h5 class="font-medium text-gray-900 mb-3">User Information</h5>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="text-sm text-gray-600">Name:</span>
                <span class="text-sm font-medium text-gray-900 ml-2">{{ $complaint->user->username }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-600">Email:</span>
                <span class="text-sm font-medium text-gray-900 ml-2">{{ $complaint->user->userEmail }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-600">User ID:</span>
                <span class="text-sm font-medium text-gray-900 ml-2">#{{ $complaint->user->userID }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-600">Join Date:</span>
                <span class="text-sm font-medium text-gray-900 ml-2">{{ $complaint->user->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Complaint Details -->
    <div>
        <h5 class="font-medium text-gray-900 mb-3">Complaint Details</h5>
        <div class="space-y-3">
            <div>
                <span class="text-sm font-medium text-gray-700">Subject:</span>
                <p class="text-gray-900 mt-1">{{ $complaint->subject }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-700">Description:</span>
                <p class="text-gray-900 mt-1 whitespace-pre-wrap">{{ $complaint->description }}</p>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div>
        <h5 class="font-medium text-gray-900 mb-3">Timeline</h5>
        <div class="space-y-3">
            <div class="flex items-start space-x-3">
                <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fas fa-plus text-blue-600 text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Complaint Submitted</p>
                    <p class="text-xs text-gray-500">{{ $complaint->dateSubmit->format('M d, Y H:i') }}</p>
                </div>
            </div>
            
            @if($complaint->status !== 'pending')
            <div class="flex items-start space-x-3">
                <div class="w-6 h-6 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fas fa-eye text-yellow-600 text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Status Updated</p>
                    <p class="text-xs text-gray-500">{{ $complaint->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
            @endif
            
            @if($complaint->resolved_at)
            <div class="flex items-start space-x-3">
                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fas fa-check text-green-600 text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">
                        {{ $complaint->status === 'resolved' ? 'Resolved' : 'Closed' }}
                    </p>
                    <p class="text-xs text-gray-500">{{ $complaint->resolved_at->format('M d, Y H:i') }}</p>
                    @if($complaint->resolvedBy)
                    <p class="text-xs text-gray-500">by {{ $complaint->resolvedBy->adminName }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Admin Response -->
    @if($complaint->admin_response)
    <div>
        <h5 class="font-medium text-gray-900 mb-3">Admin Response</h5>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-blue-900 whitespace-pre-wrap">{{ $complaint->admin_response }}</p>
            @if($complaint->resolvedBy)
            <p class="text-xs text-blue-600 mt-2">
                Response by {{ $complaint->resolvedBy->adminName }} on {{ $complaint->updated_at->format('M d, Y H:i') }}
            </p>
            @endif
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    @if($complaint->status !== 'closed')
    <div class="border-t border-gray-200 pt-4">
        <div class="flex space-x-3">
            <button onclick="closeViewModal(); updateStatus({{ $complaint->complaintID }}, '{{ $complaint->user->username }}', '{{ $complaint->subject }}')"
                    class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                Update Status
            </button>
            @if($complaint->status === 'pending')
            <button onclick="quickStatusUpdate({{ $complaint->complaintID }}, 'in_progress')"
                    class="flex-1 bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 transition-colors text-sm">
                Mark In Progress
            </button>
            @endif
            @if($complaint->status !== 'resolved')
            <button onclick="quickStatusUpdate({{ $complaint->complaintID }}, 'resolved')"
                    class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm">
                Mark Resolved
            </button>
            @endif
        </div>
    </div>
    @endif
</div>

