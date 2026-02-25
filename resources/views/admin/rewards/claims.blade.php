@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app1')

@section('title', 'Reward Claims Overview - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Reward Claims Overview</h1>
            <p class="mt-2" style="color: var(--text-secondary);">Monitor user reward claims and their verification status</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="rounded-lg p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background-color: rgba(37, 99, 235, 0.1);">
                        <i class="fas fa-clock" style="color: var(--admin-primary);"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Pending Verification</p>
                        <p class="text-2xl font-semibold" style="color: var(--text-primary);">{{ $pendingClaimsCount }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background-color: rgba(16, 185, 129, 0.1);">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Auto-Approved</p>
                        <p class="text-2xl font-semibold" style="color: var(--text-primary);">{{ $approvedClaimsCount }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background-color: rgba(239, 68, 68, 0.1);">
                        <i class="fas fa-times-circle text-red-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Rejected/Expired</p>
                        <p class="text-2xl font-semibold" style="color: var(--text-primary);">{{ $rejectedClaimsCount }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background-color: rgba(245, 158, 11, 0.1);">
                        <i class="fas fa-clipboard-list text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total Claims</p>
                        <p class="text-2xl font-semibold" style="color: var(--text-primary);">{{ $allClaimsCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Filter Tabs -->
        <div class="rounded-lg shadow-sm mb-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div style="border-bottom: 1px solid var(--border-color);">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <a href="{{ route('admin.rewards.claims') }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors hover:opacity-80 {{ request('status', 'all') == 'all' ? '' : '' }}"
                       style="border-color: {{ request('status', 'all') == 'all' ? 'var(--admin-primary)' : 'transparent' }}; color: {{ request('status', 'all') == 'all' ? 'var(--admin-primary)' : 'var(--text-secondary)' }};">
                        All Claims ({{ $allClaimsCount }})
                    </a>
                    <a href="{{ route('admin.rewards.claims', ['status' => 'pending_verification']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors hover:opacity-80"
                       style="border-color: {{ request('status') == 'pending_verification' ? '#3b82f6' : 'transparent' }}; color: {{ request('status') == 'pending_verification' ? '#3b82f6' : 'var(--text-secondary)' }};">
                        Pending Verification ({{ $pendingClaimsCount }})
                    </a>
                    <a href="{{ route('admin.rewards.claims', ['status' => 'approved']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors hover:opacity-80"
                       style="border-color: {{ request('status') == 'approved' ? '#10b981' : 'transparent' }}; color: {{ request('status') == 'approved' ? '#10b981' : 'var(--text-secondary)' }};">
                        Approved ({{ $approvedClaimsCount }})
                    </a>
                    <a href="{{ route('admin.rewards.claims', ['status' => 'rejected']) }}" 
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors hover:opacity-80"
                       style="border-color: {{ request('status') == 'rejected' ? '#ef4444' : 'transparent' }}; color: {{ request('status') == 'rejected' ? '#ef4444' : 'var(--text-secondary)' }};">
                        Rejected/Expired ({{ $rejectedClaimsCount }})
                    </a>
                </nav>
            </div>
        </div>

        <!-- Information Banner -->
        <div class="mb-6 p-4 rounded-lg" style="background-color: rgba(59, 130, 246, 0.1); border: 1px solid #93c5fd;">
            <div class="flex items-start space-x-3">
                <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                <div>
                    <h4 class="font-semibold text-blue-900">Automated Verification System</h4>
                    <p class="text-blue-800 text-sm mt-1">
                        Reward claims are now automatically processed through email verification. Users receive a verification code and can self-verify their claims. 
                        This reduces admin workload while maintaining security. Manual override is still available for exceptional cases.
                    </p>
                </div>
            </div>
        </div>

        <!-- Claims List -->
        <div class="rounded-lg shadow-sm" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">
                    @if(request('status') == 'pending_verification')
                        Claims Awaiting User Verification
                    @elseif(request('status') == 'approved')
                        Verified & Approved Claims
                    @elseif(request('status') == 'rejected')
                        Rejected & Expired Claims
                    @else
                        All Reward Claims
                    @endif
                </h2>
                @if(request('status') == 'pending_verification')
                    <p class="text-sm mt-1" style="color: var(--text-secondary);">These claims are waiting for users to enter their verification codes</p>
                @endif
            </div>
            
            <div class="overflow-x-auto">
                @if($claims->count() > 0)
                    <table class="min-w-full">
                        <thead style="background-color: var(--bg-primary);">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Reward Item</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Points</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Claim Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: var(--bg-secondary);">
                            @foreach($claims as $claim)
                            <tr class="hover:opacity-80 transition-colors" style="border-bottom: 1px solid var(--border-color);">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: rgba(37, 99, 235, 0.1);">
                                            <i class="fas fa-user" style="color: var(--admin-primary);"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $claim->user->username }}</div>
                                            <div class="text-sm" style="color: var(--text-secondary);">{{ $claim->user->userEmail }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $claim->rewardItem->name }}</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">{{ Str::limit($claim->rewardItem->description, 50) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color: rgba(245, 158, 11, 0.1); color: #d97706;">
                                        {{ number_format($claim->rewardItem->pointcost) }} pts
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                    {{ $claim->claimDate->format('M d, Y H:i') }}
                                    @if($claim->status === 'pending_verification' && $claim->verification_expires_at)
                                        <div class="text-xs {{ $claim->isVerificationValid ? 'text-orange-600' : 'text-red-600' }}">
                                            @if($claim->isVerificationValid)
                                                Expires: {{ $claim->verification_expires_at->format('M d, H:i') }}
                                            @else
                                                Expired: {{ $claim->verification_expires_at->format('M d, H:i') }}
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {!! $claim->statusBadge !!}
                                    @if($claim->verified_at)
                                        <div class="text-xs mt-1" style="color: var(--text-secondary);">
                                            Verified: {{ $claim->verified_at->format('M d, Y H:i') }}
                                        </div>
                                    @elseif($claim->processed_at)
                                        <div class="text-xs mt-1" style="color: var(--text-secondary);">
                                            Processed: {{ $claim->processed_at->format('M d, Y H:i') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($claim->status === 'pending_verification' || $claim->status === 'expired')
                                        <button onclick="showManualProcessModal({{ $claim->claimId }}, '{{ $claim->user->username }}', '{{ $claim->rewardItem->name }}', '{{ $claim->status }}')"
                                                class="mr-3 hover:opacity-80 transition-colors text-orange-600">
                                            Manual Override
                                        </button>
                                    @endif
                                    <button onclick="showDetailsModal({{ $claim->claimId }})"
                                            class="hover:opacity-80 transition-colors" style="color: var(--text-secondary);">
                                        Details
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="px-6 py-4" style="border-top: 1px solid var(--border-color);">
                        {{ $claims->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-clipboard-list text-6xl mb-4" style="color: var(--border-color);"></i>
                        <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No Claims Found</h3>
                        <p style="color: var(--text-secondary);">
                            @if(request('status') == 'pending_verification')
                                No claims are currently waiting for user verification.
                            @elseif(request('status') == 'approved')
                                No approved claims yet.
                            @elseif(request('status') == 'rejected')
                                No rejected/expired claims yet.
                            @else
                                No reward claims have been submitted yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Manual Process Modal (for emergency override) -->
<div id="manualProcessModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="rounded-lg p-6 w-full max-w-md" style="background-color: var(--bg-secondary);">
            <div class="text-center mb-6">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background-color: rgba(245, 158, 11, 0.1);">
                    <i class="fas fa-exclamation-triangle text-2xl text-orange-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" style="color: var(--text-primary);">Manual Override</h3>
                <p id="manualProcessModalContent" style="color: var(--text-secondary);"></p>
            </div>

            <form id="manualProcessForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Override Decision</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="status" value="approved" class="focus:ring-2" style="color: #10b981; --tw-ring-color: #10b981;">
                            <span class="ml-2 text-sm" style="color: var(--text-primary);">Force Approve (Override verification)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="status" value="rejected" class="focus:ring-2" style="color: #ef4444; --tw-ring-color: #ef4444;">
                            <span class="ml-2 text-sm" style="color: var(--text-primary);">Reject (Refund points)</span>
                        </label>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="admin_notes" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                        Admin Notes <span class="text-red-500">*</span>
                    </label>
                    <textarea id="admin_notes" name="admin_notes" rows="3" required
                              class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                              style="border: 1px solid var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);"
                              placeholder="Required: Explain why manual override is necessary..."></textarea>
                    <p class="text-xs mt-1 text-orange-600">Manual overrides require explanation for audit purposes</p>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeManualProcessModal()" 
                            class="flex-1 font-medium py-2 px-4 rounded-lg transition-colors"
                            style="background-color: var(--border-color); color: var(--text-primary);">
                        Cancel
                    </button>
                    <button type="submit" id="manualProcessSubmitBtn"
                            class="flex-1 font-medium py-2 px-4 rounded-lg transition-colors text-white hover:opacity-90"
                            style="background-color: #f59e0b;">
                        Override Claim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentClaimId = null;

function showManualProcessModal(claimId, username, rewardName, currentStatus) {
    currentClaimId = claimId;
    const statusText = currentStatus === 'expired' ? 'expired verification' : 'pending verification';
    document.getElementById('manualProcessModalContent').innerHTML = 
        `Manually override claim for <strong>${username}</strong>: ${rewardName}<br><small class="text-orange-600">Current status: ${statusText}</small>`;
    document.getElementById('manualProcessModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeManualProcessModal() {
    document.getElementById('manualProcessModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentClaimId = null;
    document.getElementById('manualProcessForm').reset();
}

function showDetailsModal(claimId) {
    // Show loading state
    const modalHTML = `
        <div id="detailsModal" class="fixed inset-0 bg-black bg-opacity-50 z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-900">Claim Details</h3>
                        <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <div id="detailsContent" class="text-center py-8">
                        <i class="fas fa-spinner fa-spin text-2xl text-blue-600 mb-2"></i>
                        <p>Loading claim details...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Fetch claim details
    fetch(`/admin/rewards/claims/${claimId}/details`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayClaimDetails(data.claim);
        } else {
            document.getElementById('detailsContent').innerHTML = `
                <div class="text-red-600">
                    <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                    <p>Error loading claim details: ${data.message}</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('detailsContent').innerHTML = `
            <div class="text-red-600">
                <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                <p>Error loading claim details. Please try again.</p>
            </div>
        `;
    });
}

function displayClaimDetails(claim) {
    const content = `
        <div class="space-y-6">
            <!-- User Information -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-3">👤 User Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                    <div><strong>Username:</strong> ${claim.user.username}</div>
                    <div><strong>Email:</strong> ${claim.user.userEmail}</div>
                    <div><strong>User ID:</strong> ${claim.user.userID}</div>
                    <div><strong>Current Points:</strong> ${claim.user.points || 0} points</div>
                </div>
            </div>

            <!-- Reward Information -->
            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-3">🎁 Reward Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                    <div><strong>Reward:</strong> ${claim.reward_item.name}</div>
                    <div><strong>Points Cost:</strong> ${claim.reward_item.pointcost} points</div>
                    <div><strong>Description:</strong> ${claim.reward_item.description}</div>
                </div>
            </div>

            <!-- Claim Information -->
            <div class="bg-yellow-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-3">📋 Claim Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                    <div><strong>Claim ID:</strong> #${claim.claimId}</div>
                    <div><strong>Status:</strong> <span class="capitalize">${claim.status.replace('_', ' ')}</span></div>
                    <div><strong>Claim Date:</strong> ${formatDateTime(claim.claimDate)}</div>
                    ${claim.verified_at ? `<div><strong>Verified At:</strong> ${formatDateTime(claim.verified_at)}</div>` : ''}
                    ${claim.processed_at ? `<div><strong>Processed At:</strong> ${formatDateTime(claim.processed_at)}</div>` : ''}
                </div>
            </div>

            <!-- Verification Information -->
            ${claim.status === 'pending_verification' || claim.verification_attempts > 0 ? `
            <div class="bg-orange-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-3">🔐 Verification Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                    <div><strong>Verification Attempts:</strong> ${claim.verification_attempts || 0}/5</div>
                    ${claim.verification_expires_at ? `<div><strong>Code Expires:</strong> ${formatDateTime(claim.verification_expires_at)}</div>` : ''}
                    ${claim.verification_locked_until ? `<div class="text-red-600"><strong>🔒 Locked Until:</strong> ${formatDateTime(claim.verification_locked_until)}</div>` : ''}
                    ${claim.verification_code ? `<div><strong>Current Code:</strong> <code class="bg-gray-200 px-2 py-1 rounded">${claim.verification_code}</code></div>` : ''}
                </div>
            </div>
            ` : ''}

            <!-- Admin Notes -->
            ${claim.admin_notes ? `
            <div class="bg-red-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-3">📝 Admin Notes</h4>
                <p class="text-sm">${claim.admin_notes}</p>
                ${claim.approved_by ? `<p class="text-xs text-gray-600 mt-2">By Admin ID: ${claim.approved_by}</p>` : ''}
            </div>
            ` : ''}

            <!-- Timeline -->
            <div class="bg-green-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-3">📅 Timeline</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Claim Submitted:</span>
                        <span>${formatDateTime(claim.claimDate)}</span>
                    </div>
                    ${claim.verified_at ? `
                    <div class="flex justify-between">
                        <span>User Verified:</span>
                        <span>${formatDateTime(claim.verified_at)}</span>
                    </div>
                    ` : ''}
                    ${claim.processed_at ? `
                    <div class="flex justify-between">
                        <span>Admin Processed:</span>
                        <span>${formatDateTime(claim.processed_at)}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex justify-end">
            <button onclick="closeDetailsModal()" 
                    class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                Close
            </button>
        </div>
    `;
    
    document.getElementById('detailsContent').innerHTML = content;
}

function formatDateTime(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
}

function closeDetailsModal() {
    const modal = document.getElementById('detailsModal');
    if (modal) {
        modal.remove();
    }
}

document.getElementById('manualProcessForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentClaimId) return;
    
    const formData = new FormData(e.target);
    const status = formData.get('status');
    const adminNotes = formData.get('admin_notes');
    
    if (!status) {
        alert('Please select approve or reject');
        return;
    }
    
    if (!adminNotes || adminNotes.trim().length < 10) {
        alert('Please provide a detailed explanation (minimum 10 characters) for the manual override');
        return;
    }
    
    const submitBtn = document.getElementById('manualProcessSubmitBtn');
    submitBtn.textContent = 'Processing...';
    submitBtn.disabled = true;
    
    fetch(`/admin/rewards/claims/${currentClaimId}/process`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            status: status,
            admin_notes: `[MANUAL OVERRIDE] ${adminNotes}`
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Claim processed successfully with manual override!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
            submitBtn.textContent = 'Override Claim';
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while processing the claim.');
        submitBtn.textContent = 'Override Claim';
        submitBtn.disabled = false;
    });
});

// Close modal when clicking outside
document.getElementById('manualProcessModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeManualProcessModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeManualProcessModal();
    }
});
</script>

@endsection