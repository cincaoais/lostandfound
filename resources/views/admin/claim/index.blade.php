@extends('layouts.app1')

@section('title', 'Claim Verification - Admin Dashboard')

@section('content')
<div class="min-h-screen py-8" style="background: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('admin.components.breadcrumb', ['items' => [['label' => 'Claim Verification']]])

        <!-- Header -->
        <div class="rounded-lg shadow-md p-6 mb-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Claim Verification</h1>
                    <p class="mt-1" style="color: var(--text-secondary);">Manage and verify item claim requests</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_claims'] }}</div>
                        <div class="text-sm" style="color: var(--text-secondary);">Pending</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $stats['approved_claims'] }}</div>
                        <div class="text-sm" style="color: var(--text-secondary);">Approved</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $stats['verified_claims'] }}</div>
                        <div class="text-sm" style="color: var(--text-secondary);">Verified</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="p-6 rounded-lg shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Total Claims</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ $stats['total_claims'] }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-lg shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Pending Review</h3>
                        <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_claims'] }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-lg shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Completed</h3>
                        <p class="text-2xl font-bold text-green-600">{{ $stats['verified_claims'] }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-lg shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Rejected</h3>
                        <p class="text-2xl font-bold text-red-600">{{ $stats['rejected_claims'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="rounded-lg shadow-md p-6 mb-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <form method="GET" action="{{ route('admin.verification') }}" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-60">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Status</label>
                    <select name="status" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                    </select>
                </div>

                <div class="flex-1 min-w-60">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Item Type</label>
                    <select name="item_type" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);">
                        <option value="">All Types</option>
                        <option value="lost" {{ request('item_type') === 'lost' ? 'selected' : '' }}>Lost Items</option>
                        <option value="found" {{ request('item_type') === 'found' ? 'selected' : '' }}>Found Items</option>
                    </select>
                </div>

                <div class="flex-1 min-w-60">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);">
                </div>

                <div class="flex-1 min-w-60">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>

                <div class="flex items-end">
                    <a href="{{ route('admin.verification') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition-colors">
                        <i class="fas fa-refresh mr-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Claims Table -->
        <div class="rounded-lg shadow-md overflow-hidden" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Claim Requests</h2>
                <p class="text-sm mt-1" style="color: var(--text-secondary);">{{ $Claims->total() }} total claims found</p>
            </div>

            @if($Claims->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y" style="divide-color: var(--border-color);">
                    <thead style="background: var(--bg-primary);">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Claim ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Item Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Claimer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Submitted</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="background: var(--bg-secondary); divide-color: var(--border-color);">
                        @foreach($Claims as $claim)
                        <tr class="claim-row" data-claim-id="{{ $claim->id }}" 
                            @if($claim->verification_code) data-verification-code="{{ $claim->verification_code }}" @endif>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium" style="color: var(--text-primary);">#{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}</div>
                                @if($claim->verification_code)
                                <div class="text-xs" style="color: var(--text-secondary);">{{ $claim->verification_code }}</div>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($claim->item->imageUrl)
                                    <img class="h-12 w-12 rounded-md object-cover mr-3" src="{{ $claim->item->imageUrl }}" alt="Item">
                                    @else
                                    <div class="h-12 w-12 rounded-md flex items-center justify-center mr-3" style="background: var(--bg-primary);">
                                        <i class="fas fa-image" style="color: var(--text-secondary);"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $claim->item->description }}</div>
                                        <div class="text-sm" style="color: var(--text-secondary);">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                  {{ $claim->item->itemType === 'found' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($claim->item->itemType) }}
                                            </span>
                                            {{ $claim->item->category }} • {{ $claim->item->location }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $claim->claimer->userName }}</div>
                                <div class="text-sm" style="color: var(--text-secondary);">{{ $claim->claimer->userEmail }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                      bg-{{ $claim->status_color }}-100 text-{{ $claim->status_color }}-800">
                                    <span class="w-1.5 h-1.5 mr-1.5 bg-{{ $claim->status_color }}-400 rounded-full"></span>
                                    {{ $claim->status_text }}
                                </span>
                                @if($claim->expires_at && $claim->status === 'approved')
                                <div class="text-xs mt-1" style="color: var(--text-secondary);">
                                    Expires: {{ $claim->expires_at->format('M d, Y H:i') }}
                                </div>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                {{ $claim->created_at->format('M d, Y') }}
                                <div class="text-xs">{{ $claim->created_at->format('H:i') }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="viewClaimDetails({{ $claim->id }})" 
                                            class="text-blue-600 hover:text-blue-900 transition-colors">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    @if($claim->status === 'pending')
                                    <button onclick="approveClaim({{ $claim->id }})" 
                                            class="text-green-600 hover:text-green-900 transition-colors" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="rejectClaim({{ $claim->id }})" 
                                            class="text-red-600 hover:text-red-900 transition-colors" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    @elseif($claim->status === 'approved' && $claim->verification_code)
                                    <button onclick="showQRCode('{{ $claim->verification_code }}')" 
                                            class="text-purple-600 hover:text-purple-900 transition-colors" title="Show QR Code">
                                        <i class="fas fa-qrcode"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4" style="background: var(--bg-primary);">
                {{ $Claims->appends(request()->query())->links() }}
            </div>
            @else
            <!-- No Claims -->
            <div class="text-center py-12">
                <div class="mb-4" style="color: var(--text-secondary);">
                    <i class="fas fa-clipboard-list text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium mb-2" style="color: var(--text-secondary);">No claim requests found</h3>
                <p style="color: var(--text-secondary);">Claim requests will appear here when users submit them.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Claim Details Modal -->
<div id="claimDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto" style="background: var(--bg-secondary);">
        <div class="p-6 border-b" style="border-color: var(--border-color);">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Claim Details</h3>
                <button onclick="closeClaimModal()" style="color: var(--text-secondary);" class="hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div id="claimDetailsContent" class="p-6">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="rounded-lg shadow-xl max-w-md w-full" style="background: var(--bg-secondary);">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Approve Claim Request</h3>
            <form id="approveForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Admin Notes (Optional)</label>
                    <textarea name="admin_notes" rows="3" 
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                              style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);"
                              placeholder="Add any notes for approval..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeApproveModal()" 
                            class="px-4 py-2 hover:text-gray-800" style="color: var(--text-secondary);">Cancel</button>
                    <button type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md">
                        <i class="fas fa-check mr-2"></i>Approve & Send QR
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="rounded-lg shadow-xl max-w-md w-full" style="background: var(--bg-secondary);">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Reject Claim Request</h3>
            <form id="rejectForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Rejection Reason *</label>
                    <textarea name="rejection_reason" rows="3" required
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                              style="background: var(--bg-secondary); border-color: var(--border-color); color: var(--text-primary);"
                              placeholder="Please provide a reason for rejection..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()" 
                            class="px-4 py-2 hover:text-gray-800" style="color: var(--text-secondary);">Cancel</button>
                    <button type="submit" 
                            class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md">
                        <i class="fas fa-times mr-2"></i>Reject Claim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div id="qrCodeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="rounded-lg shadow-xl max-w-md w-full" style="background: var(--bg-secondary);">
        <div class="p-6 text-center">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Verification QR Code</h3>
            <div id="qrCodeContainer" class="mb-4">
                <!-- QR Code will be generated here -->
            </div>
            <p class="text-sm mb-4" style="color: var(--text-secondary);">Scan this QR code to verify item collection</p>
            <button onclick="closeQRModal()" 
                    class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md">
                Close
            </button>
        </div>
    </div>
</div>

<style>
    /* Theme-aware hover states */
    .claim-row:hover {
        background: var(--bg-primary) !important;
    }

    /* Dark mode status badges */
    [data-theme="dark"] .bg-green-100.text-green-800 {
        background: #22543d !important;
        color: #c6f6d5 !important;
    }

    [data-theme="dark"] .bg-red-100.text-red-800 {
        background: #742a2a !important;
        color: #fed7d7 !important;
    }

    [data-theme="dark"] .bg-yellow-100.text-yellow-800 {
        background: #744210 !important;
        color: #fed7c3 !important;
    }

    [data-theme="dark"] .bg-blue-100.text-blue-800 {
        background: #1e3a8a !important;
        color: #bfdbfe !important;
    }

    /* Dark mode stat card icons */
    [data-theme="dark"] .bg-blue-100 {
        background: #1e3a8a !important;
    }

    [data-theme="dark"] .bg-yellow-100 {
        background: #92400e !important;
    }

    [data-theme="dark"] .bg-green-100 {
        background: #14532d !important;
    }

    [data-theme="dark"] .bg-red-100 {
        background: #991b1b !important;
    }

    /* Enhanced transitions */
    * {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<!-- Replace the existing script section at the bottom of your blade file with this -->

<!-- Load QR Code library from a reliable CDN -->
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<!-- Fallback CDN -->
<script>
if (typeof qrcode === 'undefined') {
    document.write('<script src="https://unpkg.com/qrcode-generator@1.4.4/qrcode.js"><\/script>');
}
</script>

<script>
// Enhanced JavaScript functions with better error handling and QR code fallback

let currentClaimId = null;

// Get CSRF token helper
function getCSRFToken() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!token) {
        console.error('CSRF token not found in meta tag');
    }
    return token;
}

// View claim details with improved error handling
async function viewClaimDetails(claimId) {
    try {
        const csrfToken = getCSRFToken();
        if (!csrfToken) {
            showNotification('Security token missing. Please refresh the page.', 'error');
            return;
        }

        const response = await fetch(`/admin/verification/claims/${claimId}/details`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        if (!response.ok) {
            let errorMessage = `HTTP ${response.status}: ${response.statusText}`;
            
            // Try to get more specific error message
            try {
                const errorData = await response.json();
                errorMessage = errorData.message || errorMessage;
            } catch (e) {
                // Use the default error message
            }
            
            throw new Error(errorMessage);
        }

        const data = await response.json();
        if (data.success) {
            document.getElementById('claimDetailsContent').innerHTML = generateClaimDetailsHTML(data.data);
            document.getElementById('claimDetailsModal').classList.remove('hidden');
        } else {
            showNotification(data.message || 'Failed to load claim details', 'error');
        }
    } catch (error) {
        console.error('Error loading claim details:', error);
        showNotification('Failed to load claim details: ' + error.message, 'error');
    }
}

// Show QR Code with improved error handling and fallback
async function showQRCode(verificationCode) {
    try {
        // Find the claim ID from the verification code
        const claimRow = document.querySelector(`[data-verification-code="${verificationCode}"]`);
        const claimId = claimRow ? claimRow.dataset.claimId : null;
        
        if (!claimId) {
            console.warn('Could not find claim ID, using direct URL generation');
            generateQRCodeDirect(verificationCode);
            return;
        }

        const csrfToken = getCSRFToken();
        if (!csrfToken) {
            console.warn('CSRF token missing, using direct URL generation');
            generateQRCodeDirect(verificationCode);
            return;
        }

        const response = await fetch(`/admin/verification/claims/${claimId}/qr`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        if (!response.ok) {
            console.warn(`QR API request failed (${response.status}), falling back to direct generation`);
            generateQRCodeDirect(verificationCode);
            return;
        }

        const data = await response.json();
        if (data.success) {
            generateQRCode(data.data.verification_url);
        } else {
            console.warn('QR API returned error:', data.message);
            showNotification(data.message || 'Failed to generate QR code', 'error');
            generateQRCodeDirect(verificationCode);
        }
    } catch (error) {
        console.error('Error in showQRCode:', error);
        showNotification('Error generating QR code, using fallback method', 'warning');
        generateQRCodeDirect(verificationCode);
    }
}

// Direct QR code generation fallback
function generateQRCodeDirect(verificationCode) {
    const verificationUrl = `${window.location.origin}/admin/claim-verification/${verificationCode}`;
    generateQRCode(verificationUrl);
}

// Enhanced QR code generation with multiple fallback methods
function generateQRCode(url) {
    const container = document.getElementById('qrCodeContainer');
    container.innerHTML = '<div class="flex items-center justify-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>';
    
    try {
        // Method 1: Try using qrcode-generator library
        if (typeof qrcode !== 'undefined') {
            generateQRWithQRCodeGenerator(url, container);
            return;
        }
        
        // Method 2: Try using QRCode library (if available)
        if (typeof QRCode !== 'undefined') {
            generateQRWithQRCodeJS(url, container);
            return;
        }
        
        // Method 3: Use external QR code service as fallback
        generateQRWithExternalService(url, container);
        
    } catch (error) {
        console.error('All QR generation methods failed:', error);
        showFallbackURL(url, container);
    }
}

// Method 1: Using qrcode-generator library
function generateQRWithQRCodeGenerator(url, container) {
    try {
        const qr = qrcode(0, 'M');
        qr.addData(url);
        qr.make();
        
        const moduleCount = qr.getModuleCount();
        const cellSize = 200 / moduleCount;
        
        const canvas = document.createElement('canvas');
        canvas.width = 200;
        canvas.height = 200;
        const ctx = canvas.getContext('2d');
        
        // Fill background
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, 200, 200);
        
        // Draw QR code
        ctx.fillStyle = '#000000';
        for (let row = 0; row < moduleCount; row++) {
            for (let col = 0; col < moduleCount; col++) {
                if (qr.isDark(row, col)) {
                    ctx.fillRect(col * cellSize, row * cellSize, cellSize, cellSize);
                }
            }
        }
        
        container.innerHTML = '';
        container.appendChild(canvas);
        addURLInfo(url, container);
        document.getElementById('qrCodeModal').classList.remove('hidden');
        
    } catch (error) {
        console.error('qrcode-generator method failed:', error);
        throw error;
    }
}

// Method 2: Using QRCode.js library
function generateQRWithQRCodeJS(url, container) {
    try {
        const canvas = document.createElement('canvas');
        QRCode.toCanvas(canvas, url, {
            width: 200,
            margin: 2,
            color: {
                dark: '#000000',
                light: '#FFFFFF'
            },
            errorCorrectionLevel: 'M'
        }, function (error) {
            if (error) {
                console.error('QRCode.js generation failed:', error);
                generateQRWithExternalService(url, container);
                return;
            }
            
            container.innerHTML = '';
            container.appendChild(canvas);
            addURLInfo(url, container);
            document.getElementById('qrCodeModal').classList.remove('hidden');
        });
        
    } catch (error) {
        console.error('QRCode.js method failed:', error);
        throw error;
    }
}

// Method 3: Using external QR code service
function generateQRWithExternalService(url, container) {
    try {
        const encodedUrl = encodeURIComponent(url);
        const qrImageUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodedUrl}`;
        
        const img = new Image();
        img.onload = function() {
            container.innerHTML = '';
            container.appendChild(img);
            addURLInfo(url, container);
            document.getElementById('qrCodeModal').classList.remove('hidden');
        };
        
        img.onerror = function() {
            console.error('External QR service failed');
            showFallbackURL(url, container);
        };
        
        img.src = qrImageUrl;
        img.style.width = '200px';
        img.style.height = '200px';
        
    } catch (error) {
        console.error('External service method failed:', error);
        throw error;
    }
}

// Fallback: Just show the URL
function showFallbackURL(url, container) {
    container.innerHTML = `
        <div class="text-center p-4">
            <div class="text-red-500 mb-2">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
            </div>
            <p class="text-sm mb-2" style="color: var(--text-secondary);">QR Code generation failed</p>
            <div class="p-2 rounded text-xs break-all" style="background: var(--bg-primary);">
                <strong>Verification URL:</strong><br>
                <a href="${url}" target="_blank" class="text-blue-600 hover:underline">${url}</a>
            </div>
        </div>
    `;
    document.getElementById('qrCodeModal').classList.remove('hidden');
    showNotification('QR code generation failed, but direct URL is available', 'warning');
}

// Helper function to add URL information below QR code
function addURLInfo(url, container) {
    const urlInfo = document.createElement('div');
    urlInfo.className = 'mt-2 text-xs break-all text-center';
    urlInfo.style.color = 'var(--text-secondary)';
    urlInfo.innerHTML = `<strong>Verification URL:</strong><br><a href="${url}" target="_blank" class="text-blue-600 hover:underline">${url}</a>`;
    container.appendChild(urlInfo);
}

// Modal functions
function closeClaimModal() {
    document.getElementById('claimDetailsModal').classList.add('hidden');
}

function closeQRModal() {
    document.getElementById('qrCodeModal').classList.add('hidden');
}

function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Approve claim function
function approveClaim(claimId) {
    currentClaimId = claimId;
    document.getElementById('approveModal').classList.remove('hidden');
}

// Reject claim function
function rejectClaim(claimId) {
    currentClaimId = claimId;
    document.getElementById('rejectModal').classList.remove('hidden');
}

// Handle approve form submission
document.getElementById('approveForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!currentClaimId) return;
    
    const formData = new FormData(this);
    const csrfToken = getCSRFToken();
    
    try {
        const response = await fetch(`/admin/verification/claims/${currentClaimId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            closeApproveModal();
            location.reload(); // Refresh the page
        } else {
            showNotification(data.message || 'Failed to approve claim', 'error');
        }
    } catch (error) {
        console.error('Error approving claim:', error);
        showNotification('Error approving claim: ' + error.message, 'error');
    }
});

// Handle reject form submission
document.getElementById('rejectForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!currentClaimId) return;
    
    const formData = new FormData(this);
    const csrfToken = getCSRFToken();
    
    try {
        const response = await fetch(`/admin/verification/claims/${currentClaimId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            closeRejectModal();
            location.reload(); // Refresh the page
        } else {
            showNotification(data.message || 'Failed to reject claim', 'error');
        }
    } catch (error) {
        console.error('Error rejecting claim:', error);
        showNotification('Error rejecting claim: ' + error.message, 'error');
    }
});

// Enhanced notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white max-w-sm ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        type === 'warning' ? 'bg-yellow-500' :
        'bg-blue-500'
    } transform translate-x-full transition-transform duration-300`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'error' ? 'exclamation-circle' :
                 type === 'warning' ? 'exclamation-triangle' : 'info-circle';
    
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${icon} mr-2"></i>
            <span class="text-sm">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Slide in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Slide out and remove
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, type === 'error' ? 5000 : 3000); // Show errors longer
}

// Generate claim details HTML (you'll need to implement this based on your requirements)
function generateClaimDetailsHTML(claim) {
    // Helper function to format date
    const formatDate = (dateString) => {
        if (!dateString) return 'N/A';
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    };

    // Helper function to get status badge
    const getStatusBadge = (status, statusText, statusColor) => {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-${statusColor}-100 text-${statusColor}-800">
            <span class="w-1.5 h-1.5 mr-1.5 bg-${statusColor}-400 rounded-full"></span>
            ${statusText}
        </span>`;
    };

    // Parse evidence images safely
    let evidenceImages = [];
    if (claim.evidence_images) {
        try {
            const parsed = typeof claim.evidence_images === 'string' 
                ? JSON.parse(claim.evidence_images) 
                : claim.evidence_images;
            evidenceImages = Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            console.warn('Failed to parse evidence images:', e);
            evidenceImages = [];
        }
    }

    // Calculate evidence description length
    const evidenceDescLength = claim.evidence_description ? claim.evidence_description.length : 0;
    const maxDescLength = 500; // You can adjust this limit as needed

    return `
        <div class="max-h-[70vh] overflow-y-auto space-y-6">
            <!-- Header Section -->
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-4" style="background: var(--bg-primary);">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                            Claim #${String(claim.id).padStart(6, '0')}
                        </h3>
                        <p class="text-sm mt-1" style="color: var(--text-secondary);">
                            Submitted on ${formatDate(claim.created_at)}
                        </p>
                    </div>
                    <div class="text-right">
                        ${getStatusBadge(claim.status, claim.status_text, claim.status_color)}
                        ${claim.verification_code ? `<div class="text-xs mt-1" style="color: var(--text-secondary);">Code: ${claim.verification_code}</div>` : ''}
                    </div>
                </div>
            </div>

            <!-- Item Details Section -->
            <div>
                <h4 class="text-md font-semibold mb-3 flex items-center" style="color: var(--text-primary);">
                    <i class="fas fa-box mr-2 text-blue-600"></i>
                    Item Information
                </h4>
                <div class="border rounded-lg p-4" style="border-color: var(--border-color); background: var(--bg-secondary);">
                    <div class="flex items-start space-x-4">
                        <!-- Item Image -->
                        <div class="flex-shrink-0">
                            ${claim.item && claim.item.imageUrl ? `
                                <img src="${claim.item.imageUrl}" 
                                     alt="${claim.item.description || 'Item'}" 
                                     class="h-24 w-24 rounded-lg object-cover border cursor-pointer hover:opacity-80 transition-opacity"
                                     onclick="openImageModal('${claim.item.imageUrl}')"
                                     style="border-color: var(--border-color);">
                            ` : `
                                <div class="h-24 w-24 rounded-lg flex items-center justify-center border" 
                                     style="background: var(--bg-primary); border-color: var(--border-color);">
                                    <i class="fas fa-image text-2xl" style="color: var(--text-secondary);"></i>
                                </div>
                            `}
                        </div>
                        
                        <!-- Item Details -->
                        <div class="flex-1">
                            <h5 class="font-semibold mb-2" style="color: var(--text-primary);">
                                ${claim.item ? claim.item.description : 'N/A'}
                            </h5>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div><span class="font-medium" style="color: var(--text-primary);">Category:</span> 
                                    <span style="color: var(--text-secondary);">${claim.item ? (claim.item.category || 'N/A') : 'N/A'}</span>
                                </div>
                                <div><span class="font-medium" style="color: var(--text-primary);">Type:</span> 
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${claim.item && claim.item.itemType === 'found' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                        ${claim.item ? (claim.item.itemType ? claim.item.itemType.charAt(0).toUpperCase() + claim.item.itemType.slice(1) : 'N/A') : 'N/A'}
                                    </span>
                                </div>
                                ${claim.item && claim.item.color ? `
                                    <div><span class="font-medium" style="color: var(--text-primary);">Color:</span> 
                                        <span style="color: var(--text-secondary);">${claim.item.color}</span>
                                    </div>
                                ` : ''}
                                ${claim.item && claim.item.size ? `
                                    <div><span class="font-medium" style="color: var(--text-primary);">Size:</span> 
                                        <span style="color: var(--text-secondary);">${claim.item.size}</span>
                                    </div>
                                ` : ''}
                                <div><span class="font-medium" style="color: var(--text-primary);">Location Found:</span> 
                                    <span style="color: var(--text-secondary);">${claim.item ? (claim.item.location || 'N/A') : 'N/A'}</span>
                                </div>
                                <div><span class="font-medium" style="color: var(--text-primary);">Date Found:</span> 
                                    <span style="color: var(--text-secondary);">${claim.item ? formatDate(claim.item.date) : 'N/A'}</span>
                                </div>
                                <div><span class="font-medium" style="color: var(--text-primary);">Reported By:</span> 
                                    <span style="color: var(--text-secondary);">${claim.item && claim.item.user ? claim.item.user.username : 'Anonymous'}</span>
                                </div>
                                <div><span class="font-medium" style="color: var(--text-primary);">Posted:</span> 
                                    <span style="color: var(--text-secondary);">${claim.item ? formatDate(claim.item.created_at) : 'N/A'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Claimer Information -->
            <div>
                <h4 class="text-md font-semibold mb-3 flex items-center" style="color: var(--text-primary);">
                    <i class="fas fa-user mr-2 text-green-600"></i>
                    Claimer Information
                </h4>
                <div class="border rounded-lg p-4" style="border-color: var(--border-color); background: var(--bg-secondary);">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><span class="font-medium" style="color: var(--text-primary);">Name:</span> 
                            <span style="color: var(--text-secondary);">${claim.claimer ? claim.claimer.username : 'N/A'}</span>
                        </div>
                        <div><span class="font-medium" style="color: var(--text-primary);">Email:</span> 
                            <span style="color: var(--text-secondary);">${claim.claimer ? claim.claimer.userEmail : 'N/A'}</span>
                        </div>
                        <div><span class="font-medium" style="color: var(--text-primary);">User ID:</span> 
                            <span style="color: var(--text-secondary);">${claim.claimer ? claim.claimer.userID : 'N/A'}</span>
                        </div>
                        <div><span class="font-medium" style="color: var(--text-primary);">Member Since:</span> 
                            <span style="color: var(--text-secondary);">${claim.claimer ? formatDate(claim.claimer.created_at) : 'N/A'}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Claim Details Section -->
            <div>
                <h4 class="text-md font-semibold mb-3 flex items-center" style="color: var(--text-primary);">
                    <i class="fas fa-file-alt mr-2 text-purple-600"></i>
                    Claim Details & Evidence
                </h4>
                <div class="border rounded-lg p-4 space-y-4" style="border-color: var(--border-color); background: var(--bg-secondary);">
                    <!-- Claim Message/Reason -->
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                            Reason for Claiming:
                        </label>
                        <div class="p-3 rounded border text-sm leading-relaxed" style="background: var(--bg-primary); border-color: var(--border-color); color: var(--text-secondary);">
                            ${claim.claim_message || 'No reason provided'}
                        </div>
                    </div>

                    <!-- Evidence Description with Character Counter -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-medium" style="color: var(--text-primary);">
                                Evidence Description:
                            </label>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs px-2 py-1 rounded ${evidenceDescLength > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500'}">
                                    ${evidenceDescLength} / ${maxDescLength} characters
                                </span>
                                ${evidenceDescLength > 0 ? `
                                    <span class="text-xs px-2 py-1 rounded ${evidenceDescLength > maxDescLength ? 'bg-red-100 text-red-700' : evidenceDescLength > maxDescLength * 0.8 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700'}">
                                        ${evidenceDescLength > maxDescLength ? 'Too long' : evidenceDescLength > maxDescLength * 0.8 ? 'Almost full' : 'Good length'}
                                    </span>
                                ` : ''}
                            </div>
                        </div>
                        
                        
                        
                    </div>

                    <!-- Evidence Images -->
                    ${evidenceImages.length > 0 ? `
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">
                                    Evidence Images:
                                </label>
                                <span class="text-xs px-2 py-1 rounded ${evidenceImages.length > 0 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'}">
                                    ${evidenceImages.length} image${evidenceImages.length !== 1 ? 's' : ''} provided
                                </span>
                            </div>
                            <div class="grid grid-cols-3 md:grid-cols-4 gap-3">
                                ${evidenceImages.map((image, index) => `
                                    <div class="relative">
                                        <img src="${image}" 
                                             alt="Evidence ${index + 1}" 
                                             class="h-20 w-20 rounded object-cover border cursor-pointer hover:opacity-80 transition-opacity"
                                             onclick="openImageModal('${image}')"
                                             style="border-color: var(--border-color);">
                                        <div class="absolute -top-1 -right-1 w-5 h-5 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs">
                                            ${index + 1}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : `
                        <div class="text-center py-6 border-2 border-dashed rounded-lg" style="border-color: var(--border-color);">
                            <i class="fas fa-image text-3xl mb-2" style="color: var(--text-secondary);"></i>
                            <p class="text-sm font-medium" style="color: var(--text-primary);">No Evidence Images</p>
                            <p class="text-xs" style="color: var(--text-secondary);">Claimer did not provide any photographic evidence</p>
                        </div>
                    `}
                </div>
            </div>

            <!-- Timeline Section -->
            <div>
                <h4 class="text-md font-semibold mb-3 flex items-center" style="color: var(--text-primary);">
                    <i class="fas fa-history mr-2 text-orange-600"></i>
                    Timeline & Status
                </h4>
                <div class="border rounded-lg p-4" style="border-color: var(--border-color); background: var(--bg-secondary);">
                    <div class="space-y-3">
                        <!-- Submitted -->
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-paper-plane text-white text-xs"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium" style="color: var(--text-primary);">Claim Submitted</p>
                                <p class="text-xs" style="color: var(--text-secondary);">${formatDate(claim.created_at)}</p>
                            </div>
                        </div>

                        <!-- Approved/Rejected -->
                        ${claim.approved_at ? `
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-6 h-6 ${claim.status === 'rejected' ? 'bg-red-500' : 'bg-green-500'} rounded-full flex items-center justify-center">
                                    <i class="fas fa-${claim.status === 'rejected' ? 'times' : 'check'} text-white text-xs"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium" style="color: var(--text-primary);">
                                        ${claim.status === 'rejected' ? 'Claim Rejected' : 'Claim Approved'}
                                    </p>
                                    <p class="text-xs" style="color: var(--text-secondary);">${formatDate(claim.approved_at)}</p>
                                    ${claim.approvedBy ? `<p class="text-xs" style="color: var(--text-secondary);">by ${claim.approvedBy.adminName}</p>` : ''}
                                </div>
                            </div>
                        ` : ''}

                        <!-- Verified -->
                        ${claim.verified_at ? `
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-double text-white text-xs"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium" style="color: var(--text-primary);">Item Collected</p>
                                    <p class="text-xs" style="color: var(--text-secondary);">${formatDate(claim.verified_at)}</p>
                                    ${claim.verifiedBy ? `<p class="text-xs" style="color: var(--text-secondary);">by ${claim.verifiedBy.adminName}</p>` : ''}
                                </div>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>

            <!-- Admin Notes Section -->
            ${(claim.admin_notes || claim.rejection_reason || claim.verification_notes) ? `
                <div>
                    <h4 class="text-md font-semibold mb-3 flex items-center" style="color: var(--text-primary);">
                        <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                        Admin Notes
                    </h4>
                    <div class="border rounded-lg p-4 space-y-3" style="border-color: var(--border-color); background: var(--bg-secondary);">
                        ${claim.admin_notes ? `
                            <div>
                                <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Approval Notes:</label>
                                <p class="text-sm p-2 rounded" style="background: var(--bg-primary); color: var(--text-secondary);">${claim.admin_notes}</p>
                            </div>
                        ` : ''}
                        ${claim.rejection_reason ? `
                            <div>
                                <label class="block text-sm font-medium mb-1 text-red-600">Rejection Reason:</label>
                                <p class="text-sm p-2 rounded bg-red-50 text-red-700">${claim.rejection_reason}</p>
                            </div>
                        ` : ''}
                        ${claim.verification_notes ? `
                            <div>
                                <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Verification Notes:</label>
                                <p class="text-sm p-2 rounded" style="background: var(--bg-primary); color: var(--text-secondary);">${claim.verification_notes}</p>
                            </div>
                        ` : ''}
                    </div>
                </div>
            ` : ''}

            <!-- Expiration Notice -->
            ${claim.expires_at && claim.status === 'approved' ? `
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">QR Code Expiration</p>
                            <p class="text-xs text-yellow-600">Expires on ${formatDate(claim.expires_at)}</p>
                        </div>
                    </div>
                </div>
            ` : ''}
        </div>

        <!-- Action Buttons -->
        <div class="border-t pt-4 mt-6 flex justify-end space-x-3" style="border-color: var(--border-color);">
            ${claim.status === 'pending' ? `
                <button onclick="closeClaimModal(); approveClaim(${claim.id})" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm transition-colors">
                    <i class="fas fa-check mr-1"></i>Approve
                </button>
                <button onclick="closeClaimModal(); rejectClaim(${claim.id})" 
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition-colors">
                    <i class="fas fa-times mr-1"></i>Reject
                </button>
            ` : ''}
            ${claim.status === 'approved' && claim.verification_code ? `
                <button onclick="closeClaimModal(); showQRCode('${claim.verification_code}')" 
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded text-sm transition-colors">
                    <i class="fas fa-qrcode mr-1"></i>Show QR Code
                </button>
            ` : ''}
            <button onclick="closeClaimModal()" 
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm transition-colors">
                Close
            </button>
        </div>
    `;
}

// Ensure CSRF token is available
document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('meta[name="csrf-token"]')) {
        console.warn('CSRF token meta tag not found. Some features may not work.');
    }
});
</script>

@endsection