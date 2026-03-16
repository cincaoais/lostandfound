@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'My Claims - Secure Lost & Found')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-2">My Claims</h1>
            <p class="text-gray-600 dark:text-gray-300">Track the status of your item claim requests</p>
        </div>

        @if($claims->count() > 0)
            <!-- Claims List -->
            <div class="space-y-6">
                @foreach($claims as $claim)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 overflow-hidden">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                <!-- Claim Info -->
                                <div class="flex-1">
                                    <div class="flex items-start space-x-4">
                                        <!-- Item Image -->
                                        <div class="flex-shrink-0">
                                            @if($claim->item->imageUrl)
                                                <img src="{{ $claim->item->imageUrl }}" 
                                                     alt="{{ $claim->item->description }}" 
                                                     class="h-20 w-20 rounded-lg object-cover">
                                            @else
                                                <div class="h-20 w-20 rounded-lg bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400 dark:text-gray-500 text-2xl"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Claim Details -->
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-1">
                                                {{ $claim->item->description }}
                                            </h3>
                                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                                {{ ucfirst($claim->item->category) }} • Found at {{ $claim->item->location }}
                                            </p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                                                <strong>Claim ID:</strong> #{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }} • 
                                                <strong>Submitted:</strong> {{ $claim->created_at->format('M d, Y g:i A') }}
                                            </p>
                                            
                                            <!-- Claim Message Preview -->
                                            <div class="bg-gray-50 dark:bg-gray-900 rounded-md p-3 mb-3">
                                                <p class="text-sm text-gray-700 dark:text-gray-200">
                                                    <strong>Your claim:</strong> 
                                                    {{ Str::limit($claim->claim_message, 150) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status and Actions -->
                                <div class="mt-4 lg:mt-0 lg:ml-6 flex flex-col items-end space-y-3">
                                    <!-- Status Badge -->
                                    <span class="px-4 py-2 text-sm font-semibold rounded-full 
                                        {{ $claim->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $claim->status === 'approved' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $claim->status === 'verified' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $claim->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                        <i class="fas fa-{{ $claim->status === 'pending' ? 'clock' : ($claim->status === 'approved' ? 'check' : ($claim->status === 'verified' ? 'check-double' : 'times')) }} mr-1"></i>
                                        {{ ucfirst($claim->status_text) }}
                                    </span>

                                    <!-- Action Buttons -->
                                    <div class="flex space-x-2">
                                        <a href="{{ route('claims.status', $claim->id) }}" 
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                                            <i class="fas fa-eye mr-1"></i>View Details
                                        </a>
                                        
                                        @if($claim->status === 'approved' && $claim->verification_code)
                                            <button onclick="showQRCode('{{ $claim->verification_code }}')" 
                                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                                                <i class="fas fa-qrcode mr-1"></i>QR Code
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Status Information -->
                            @if($claim->status === 'pending')
                                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                                    <p class="text-sm text-yellow-800">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Your claim is being reviewed by our administrators. You'll receive an email update within 24-48 hours.
                                    </p>
                                </div>
                            @elseif($claim->status === 'approved')
                                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                                    <p class="text-sm text-blue-800">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        Great! Your claim has been approved. Use the QR code above to collect your item from the lost & found office.
                                        @if($claim->expires_at)
                                            <br><strong>QR Code expires:</strong> {{ $claim->expires_at->format('M d, Y g:i A') }}
                                        @endif
                                    </p>
                                </div>
                            @elseif($claim->status === 'verified')
                                <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-md">
                                    <p class="text-sm text-green-800">
                                        <i class="fas fa-check-double mr-2"></i>
                                        Perfect! You have successfully collected your item. Thank you for using our Lost & Found system!
                                        @if($claim->verified_at)
                                            <br><strong>Collected on:</strong> {{ $claim->verified_at->format('M d, Y g:i A') }}
                                        @endif
                                    </p>
                                </div>
                            @elseif($claim->status === 'rejected')
                                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
                                    <p class="text-sm text-red-800">
                                        <i class="fas fa-times-circle mr-2"></i>
                                        Unfortunately, your claim was not approved. 
                                        @if($claim->rejection_reason)
                                            <br><strong>Reason:</strong> {{ $claim->rejection_reason }}
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $claims->links() }}
            </div>
        @else
            <!-- No Claims -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-12 text-center">
                <div class="text-gray-400 dark:text-gray-500 mb-4">
                    <i class="fas fa-hand-paper text-6xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No Claims Yet</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">
                    You haven't submitted any item claims. Browse our found items to see if your lost belongings have been turned in.
                </p>
                <a href="{{ route('items.found') }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i>Browse Found Items
                </a>
            </div>
        @endif

        <!-- Back to Browse -->
        <div class="mt-8 text-center">
            <a href="{{ route('items.found') }}" 
               class="text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-gray-100 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>Back to Found Items
            </a>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div id="qrModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/30 max-w-md w-full">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Collection QR Code</h3>
                <button onclick="closeQRModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <div class="p-6 text-center">
            <div id="qrCodeContainer" class="mb-4">
                <!-- QR code will be generated here -->
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                Show this QR code to the lost & found administrator to collect your item.
            </p>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Remember to bring a valid ID for verification.
                </p>
            </div>
            <button onclick="closeQRModal()" 
                    class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                Close
            </button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode/1.5.3/qrcode.min.js"></script>
<script>
function showQRCode(verificationCode) {
    const qrContainer = document.getElementById('qrCodeContainer');
    qrContainer.innerHTML = ''; // Clear previous QR code
    
    // Generate QR code
    const verificationUrl = `{{ url('/admin/claim-verification') }}/${verificationCode}`;
    
    try {
        QRCode.toCanvas(qrContainer, verificationUrl, {
            width: 200,
            height: 200,
            margin: 2,
            color: {
                dark: '#000000',
                light: '#FFFFFF'
            }
        }, function (error) {
            if (error) {
                console.error('QR Code generation failed:', error);
                qrContainer.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-red-600 text-sm">Failed to generate QR code. Please try again.</p>
                    </div>
                `;
            }
        });
    } catch (error) {
        console.error('QR Code library error:', error);
        qrContainer.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="text-red-600 text-sm">QR code generation not available. Please contact administrator.</p>
            </div>
        `;
    }
    
    document.getElementById('qrModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeQRModal() {
    document.getElementById('qrModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.addEventListener('click', (e) => {
    if (e.target.id === 'qrModal') closeQRModal();
});

// Close modal with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeQRModal();
});
</script>

@endsection