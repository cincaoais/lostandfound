@extends('layouts.app')

@section('title', 'Claim Status - Secure Lost & Found')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('claims.index') }}" 
               class="flex items-center text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-gray-100 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to My Claims
            </a>
        </div>

        <!-- Claim Status Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/30 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Claim Status</h1>
                        <p class="text-blue-100">Claim ID: #{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-4 py-2 text-sm font-semibold rounded-full bg-white
                              {{ $claim->status === 'pending' ? 'text-yellow-600' : '' }}
                              {{ $claim->status === 'approved' ? 'text-blue-600' : '' }}
                              {{ $claim->status === 'verified' ? 'text-green-600' : '' }}
                              {{ $claim->status === 'rejected' ? 'text-red-600' : '' }}">
                            {{ ucfirst($claim->status_text) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <!-- Item Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Item Details</h2>
                    <div class="flex items-start space-x-4 bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <!-- Item Image -->
                        <div class="flex-shrink-0">
                            @if($claim->item->imageUrl)
                            <img src="{{ $claim->item->imageUrl }}" 
                                 alt="{{ $claim->item->description }}" 
                                 class="h-32 w-32 rounded-lg object-cover">
                            @else
                            <div class="h-32 w-32 rounded-lg bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 dark:text-gray-500 text-3xl"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Item Details -->
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">{{ $claim->item->description }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm text-gray-600 dark:text-gray-300">
                                <div><strong>Category:</strong> {{ ucfirst($claim->item->category) }}</div>
                                @if($claim->item->size)
                                <div><strong>Size:</strong> {{ ucfirst($claim->item->size) }}</div>
                                @endif
                                @if($claim->item->color)
                                <div><strong>Color:</strong> {{ ucfirst($claim->item->color) }}</div>
                                @endif
                                <div><strong>Found at:</strong> {{ $claim->item->location }}</div>
                                <div><strong>Date found:</strong> {{ $claim->item->date->format('M d, Y') }}</div>
                                <div><strong>Posted by:</strong> {{ $claim->item->user->username ?? 'Anonymous' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Claim Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Your Claim Details</h2>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <div class="mb-4">
                            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Claim Description:</h4>
                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">{{ $claim->claim_message }}</p>
                        </div>

                        @if($claim->evidence_description)
                        <div class="mb-4">
                            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Evidence Description:</h4>
                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">{{ $claim->evidence_description }}</p>
                        </div>
                        @endif

                        @if($claim->evidence_images && is_array($claim->evidence_images) && count($claim->evidence_images) > 0)
                        <div class="mb-4">
                            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Evidence Images:</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($claim->evidence_images as $image)
                                <img src="{{ $image }}" alt="Evidence" class="h-20 w-20 rounded-lg object-cover cursor-pointer" onclick="openImageModal('{{ $image }}')">
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <div><strong>Submitted:</strong> {{ $claim->created_at->format('M d, Y g:i A') }}</div>
                            <div><strong>Last updated:</strong> {{ $claim->updated_at->format('M d, Y g:i A') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Status Timeline -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Status Timeline</h2>
                    <div class="space-y-4">
                        <!-- Submitted -->
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-white text-sm"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-gray-700 dark:text-gray-200">Claim Submitted</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $claim->created_at->format('M d, Y g:i A') }}</p>
                            </div>
                        </div>

                        <!-- Approved/Rejected -->
                        @if($claim->approved_at)
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 {{ $claim->status === 'rejected' ? 'bg-red-500' : 'bg-green-500' }} rounded-full flex items-center justify-center">
                                <i class="fas fa-{{ $claim->status === 'rejected' ? 'times' : 'check' }} text-white text-sm"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-gray-700 dark:text-gray-200">
                                    {{ $claim->status === 'rejected' ? 'Claim Rejected' : 'Claim Approved' }}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $claim->approved_at->format('M d, Y g:i A') }}</p>
                                @if($claim->approvedBy)
                                <p class="text-sm text-gray-500 dark:text-gray-400">by {{ $claim->approvedBy->adminName }}</p>
                                @endif
                                @if($claim->status === 'rejected' && $claim->rejection_reason)
                                <p class="text-sm text-red-600 mt-1">Reason: {{ $claim->rejection_reason }}</p>
                                @endif
                                @if($claim->admin_notes)
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Note: {{ $claim->admin_notes }}</p>
                                @endif
                            </div>
                        </div>
                        @else
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-clock text-white text-sm"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-gray-700 dark:text-gray-200">Under Review</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Waiting for admin approval</p>
                            </div>
                        </div>
                        @endif

                        <!-- Verified -->
                        @if($claim->verified_at)
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-double text-white text-sm"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-gray-700 dark:text-gray-200">Item Collected</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $claim->verified_at->format('M d, Y g:i A') }}</p>
                                @if($claim->verifiedBy)
                                <p class="text-sm text-gray-500 dark:text-gray-400">Verified by {{ $claim->verifiedBy->adminName }}</p>
                                @endif
                                @if($claim->verification_notes)
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Note: {{ $claim->verification_notes }}</p>
                                @endif
                            </div>
                        </div>
                        @elseif($claim->status === 'approved')
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-qrcode text-white text-sm"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-gray-700 dark:text-gray-200">Ready for Collection</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Use QR code below to collect your item</p>
                                @if($claim->expires_at)
                                <p class="text-sm text-orange-600">QR code expires: {{ $claim->expires_at->format('M d, Y g:i A') }}</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- QR Code Section -->
                @if($claim->status === 'approved' && $claim->verification_code)
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                    <h3 class="text-lg font-semibold text-green-800 mb-4">
                        <i class="fas fa-qrcode mr-2"></i>Collection QR Code
                    </h3>
                    <div id="qrCodeContainer" class="mb-4 flex justify-center">
                        <!-- QR code will be generated here -->
                    </div>
                    <p class="text-sm text-green-700 mb-2">
                        Show this QR code to the lost & found administrator to collect your item.
                    </p>
                    <p class="text-xs text-green-600">
                        <i class="fas fa-id-card mr-1"></i>
                        Remember to bring a valid ID for verification.
                    </p>
                </div>
                @endif

                <!-- Status-specific Messages -->
                @if($claim->status === 'pending')
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-yellow-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-yellow-800">Claim Under Review</h4>
                            <p class="text-yellow-700 text-sm mt-1">
                                Your claim is being reviewed by our administrators. You'll receive an email update within 24-48 hours.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($claim->status === 'verified')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-double text-green-600 mr-3"></i>
                        <div>
                            <h4 class="font-medium text-green-800">Item Successfully Collected!</h4>
                            <p class="text-green-700 text-sm mt-1">
                                Congratulations! You have successfully collected your item. Thank you for using our Lost & Found system!
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button onclick="closeImageModal()" 
                class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImage" src="" alt="Evidence" class="max-w-full max-h-full rounded-lg">
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode/1.5.3/qrcode.min.js"></script>
<script>
// Generate QR code if claim is approved
            @if ($claim -> status === 'approved' && $claim -> verification_code)
                    document.addEventListener('DOMContentLoaded', function() {
                    const qrContainer = document.getElementById('qrCodeContainer');
                    const verificationUrl = `{{ url('/admin/claim-verification') }}/{{ $claim->verification_code }}`;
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
                        <p class="text-red-600 text-sm">Failed to generate QR code. Please contact administrator.</p>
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
                    });
            @endif

// Image modal functions
                    function openImageModal(imageSrc) {
                    document.getElementById('modalImage').src = imageSrc;
                    document.getElementById('imageModal').classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                    }

            function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            }

// Close modal when clicking outside the image
            document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
            closeImageModal();
            }
            });
// Close modal with Escape key
            document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
            closeImageModal();
            }
            });
</script>

@endsection