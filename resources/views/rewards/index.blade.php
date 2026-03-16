@extends('layouts.app')

@section('title', 'Rewards - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-breadcrumb :items="[['label' => 'Rewards', 'url' => '']]" />

        <!-- Success Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 dark:bg-green-900/30 border border-green-400 text-green-700 dark:text-green-400 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('points_awarded'))
            <div class="mb-6 bg-blue-100 dark:bg-blue-900/30 border border-blue-400 text-blue-700 dark:text-blue-400 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('points_awarded') }}</span>
            </div>
        @endif

        <!-- Header Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 mb-8">
            <div class="px-6 py-8">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Rewards Center</h1>
                        <p class="text-gray-600 dark:text-gray-300">Earn points by helping others find their lost items!</p>
                    </div>
                    
                    <!-- User Points Display -->
                    <div class="mt-4 lg:mt-0 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg p-6 text-white min-w-[300px]">
                        <div class="text-center">
                            <div class="flex items-center justify-center mb-2">
                                <i class="fas fa-coins text-yellow-300 text-2xl mr-2"></i>
                                <h2 class="text-lg font-semibold">{{ $user->username }}</h2>
                            </div>
                            <div class="text-4xl font-bold mb-1" id="userPoints">{{ number_format($userPoints) }}</div>
                            <div class="text-sm opacity-90">Available Points</div>
                            <div class="mt-3 grid grid-cols-2 gap-4 text-center">
                                <div>
                                    <div class="text-xl font-semibold">{{ $user->rewardClaimCount }}</div>
                                    <div class="text-xs opacity-80">Items Claimed</div>
                                </div>
                                <div>
                                    <div class="text-xl font-semibold">{{ number_format($user->totalPointsSpent) }}</div>
                                    <div class="text-xs opacity-80">Points Spent</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Updated Points Earning Info -->
                <div class="mt-6 bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-2">How to Earn Points:</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-award text-green-600 text-sm"></i>
                            </div>
                            <div>
                                <div class="text-gray-700 dark:text-gray-200 font-medium">Report a found item that gets claimed: <strong class="text-green-600">15 points</strong></div>
                                <div class="text-sm text-gray-600 dark:text-gray-300 mt-1">You only earn points when someone successfully claims your found item and it's verified by an admin. This ensures genuine reunions!</div>
                            </div>
                        </div>
                        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 border-l-4 border-blue-400">
                            <div class="flex items-start space-x-2">
                                <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                                <div class="text-blue-700 dark:text-blue-400 text-sm">
                                    <strong>New Policy:</strong> Points are now only awarded when your found items are successfully reunited with their owners. This encourages quality posts and genuine help to the community.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Available Rewards -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Available Rewards</h2>
                        <p class="text-gray-600 dark:text-gray-300 text-sm mt-1">Redeem your points for amazing rewards</p>
                    </div>
                    
                    <div class="p-6">
                        @if($rewardItems->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($rewardItems as $item)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden hover:shadow-md dark:shadow-gray-900/20 transition-shadow">
                                    @if($item->imageUrl)
                                        <img src="{{ $item->imageUrl }}" alt="{{ $item->name }}" 
                                             class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                            <i class="fas fa-gift text-gray-400 dark:text-gray-500 text-4xl"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="p-4">
                                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">{{ $item->name }}</h3>
                                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">{{ $item->description }}</p>
                                        
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-coins text-yellow-500"></i>
                                                <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($item->pointcost) }} points</span>
                                            </div>
                                            
                                            @if($userPoints >= $item->pointcost)
                                                <button onclick="claimReward({{ $item->rewarditemID }}, '{{ $item->name }}', {{ $item->pointcost }})"
                                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                                    Claim
                                                </button>
                                            @else
                                                <button disabled
                                                        class="bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-4 py-2 rounded-md text-sm font-medium cursor-not-allowed">
                                                    Insufficient Points
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <i class="fas fa-gift text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Rewards Available</h3>
                                <p class="text-gray-600 dark:text-gray-300">Check back later for exciting rewards!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Claim History Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Claim History</h2>
                    </div>
                    
                    <div class="p-6">
                        @if($claimHistory->count() > 0)
                            <div class="space-y-4">
                                @foreach($claimHistory as $claim)
                                <div class="border-l-4 {{ $claim->statusColor }} pl-4 py-2">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900 dark:text-white">{{ $claim->rewardItem->name }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $claim->rewardItem->description }}</p>
                                            <div class="flex items-center space-x-3 mt-2">
                                                <span class="text-xs text-red-600 font-medium">
                                                    -{{ number_format($claim->rewardItem->pointcost) }} points
                                                </span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $claim->claimDate->format('M d, Y') }}
                                                </span>
                                            </div>
                                            <div class="mt-2">
                                                {!! $claim->statusBadge !!}
                                            </div>
                                            
                                            <!-- FIXED: Verification Actions -->
                                            @if($claim->status === 'pending_verification')
                                                <div class="mt-3 space-y-2">
                                                    @if($claim->verificationStatus === 'valid')
                                                        {{-- Code is valid and not locked --}}
                                                        <button onclick="showVerificationModal({{ $claim->claimId }}, '{{ $claim->rewardItem->name }}')"
                                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition-colors">
                                                            <i class="fas fa-key mr-1"></i>
                                                            Enter Verification Code
                                                        </button>
                                                        <div class="text-xs text-blue-600 dark:text-blue-400">
                                                            <i class="fas fa-clock mr-1"></i>
                                                            Expires in {{ $claim->formattedTimeRemaining }}
                                                        </div>
                                                        <button onclick="resendVerificationCode({{ $claim->claimId }})"
                                                                class="text-xs text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 underline">
                                                            Resend code
                                                        </button>
                                                        
                                                    @elseif($claim->verificationStatus === 'locked')
                                                        {{-- Verification is locked but not expired --}}
                                                        <div class="text-xs text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/20 p-2 rounded border border-orange-200 dark:border-orange-800">
                                                            <i class="fas fa-lock mr-1"></i>
                                                            <strong>🔒 Verification Locked</strong><br>
                                                            Too many incorrect attempts. 
                                                            @if($claim->lockoutTimeRemaining > 0)
                                                                Unlocks in {{ $claim->lockoutTimeRemaining }} minutes.
                                                            @else
                                                                <span class="text-green-600">You can try again now!</span>
                                                            @endif
                                                        </div>
                                                        @if($claim->lockoutTimeRemaining <= 0)
                                                            <button onclick="showVerificationModal({{ $claim->claimId }}, '{{ $claim->rewardItem->name }}')"
                                                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs font-medium transition-colors">
                                                                <i class="fas fa-key mr-1"></i>
                                                                Try Verification Again
                                                            </button>
                                                            <button onclick="resendVerificationCode({{ $claim->claimId }})"
                                                                    class="text-xs text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 underline">
                                                                Resend code
                                                            </button>
                                                        @endif
                                                        
                                                    @elseif($claim->verificationStatus === 'expired')
                                                        {{-- Verification code has expired --}}
                                                        <div class="text-xs text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 p-2 rounded border border-red-200 dark:border-red-800">
                                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                                            <strong>Verification expired.</strong> Points will be refunded automatically.
                                                        </div>
                                                        
                                                    @else
                                                        {{-- Fallback for any other status --}}
                                                        <div class="text-xs text-gray-600 dark:text-gray-300">
                                                            <i class="fas fa-info-circle mr-1"></i>
                                                            Status: {{ $claim->detailedStatus }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                            
                                            @if($claim->status === 'approved')
                                                <div class="mt-2 p-2 bg-green-50 dark:bg-green-900/20 rounded text-xs text-green-700 dark:text-green-400">
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                    <strong>Ready for collection at DSA!</strong><br>
                                                    Show your username: <strong>{{ $user->username }}</strong>
                                                </div>
                                            @endif
                                            
                                            @if($claim->status === 'rejected' && $claim->admin_notes)
                                            <div class="mt-2 p-2 bg-red-50 dark:bg-red-900/20 rounded text-xs text-red-700 dark:text-red-400">
                                                <strong>Admin Note:</strong> {{ $claim->admin_notes }}
                                            </div>
                                            @endif
                                        </div>
                                        
                                        @if($claim->status === 'pending_verification')
                                            <i class="fas fa-key text-blue-500 ml-2"></i>
                                        @elseif($claim->status === 'approved')
                                            <i class="fas fa-check-circle text-green-500 ml-2"></i>
                                        @elseif($claim->status === 'rejected')
                                            <i class="fas fa-times-circle text-red-500 ml-2"></i>
                                        @elseif($claim->status === 'expired')
                                            <i class="fas fa-clock text-gray-500 ml-2"></i>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Pagination -->
                            @if($claimHistory->hasPages())
                                <div class="mt-6">
                                    {{ $claimHistory->links() }}
                                </div>
                            @endif
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-history text-gray-300 dark:text-gray-600 text-4xl mb-3"></i>
                                <h3 class="font-medium text-gray-900 dark:text-white mb-1">No Claims Yet</h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm">Start earning points by posting found items!</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('items.create', ['type' => 'lost']) }}" 
                           class="w-full flex items-center justify-center space-x-2 bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-md transition-colors">
                            <i class="fas fa-search"></i>
                            <span>Report Lost Item</span>
                        </a>
                        <a href="{{ route('items.create', ['type' => 'found']) }}" 
                           class="w-full flex items-center justify-center space-x-2 bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-md transition-colors">
                            <i class="fas fa-box-open"></i>
                            <span>Report Found Item (Earn 15 pts when claimed)</span>
                        </a>
                        
                        <!-- Print Report Button -->
                        <button onclick="generateRewardReport()" 
                                class="w-full flex items-center justify-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-md transition-colors">
                            <i class="fas fa-file-pdf"></i>
                            <span>Print Reward Report (PDF)</span>
                        </button>
                        
                        <div class="text-xs text-gray-500 dark:text-gray-400 text-center mt-2">
                            Points are awarded only when your found items are successfully claimed by their rightful owners.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Claim Confirmation Modal -->
<div id="claimModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gift text-green-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Confirm Reward Claim</h3>
                <p class="text-gray-600 dark:text-gray-300">Are you sure you want to claim this reward?</p>
            </div>

            <div id="claimDetails" class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6">
                <!-- Populated by JavaScript -->
            </div>

            <div class="flex space-x-3">
                <button onclick="closeClaimModal()"
                        class="flex-1 bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 font-medium py-2 px-4 rounded-lg transition-colors">
                    Cancel
                </button>
                <button id="confirmClaimBtn" onclick="confirmClaim()" 
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Confirm Claim
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Verification Modal -->
<div id="verificationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-key text-blue-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Verify Your Claim</h3>
                <p id="verificationModalContent" class="text-gray-600 dark:text-gray-300"></p>
            </div>

            <form id="verificationForm">
                <div class="mb-4">
                    <label for="verificationCode" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        Enter 6-digit verification code:
                    </label>
                    <input type="text"
                           id="verificationCode"
                           name="verification_code"
                           maxlength="6"
                           placeholder="ABC123"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center text-lg font-mono tracking-widest uppercase"
                           style="letter-spacing: 0.5em;">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Check your email for the verification code</p>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeVerificationModal()"
                            class="flex-1 bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 font-medium py-2 px-4 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="verifyBtn"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                        Verify Claim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Success!</h3>
                <p id="successMessage" class="text-gray-600 dark:text-gray-300 mb-6"></p>
                <button onclick="closeSuccessModal()" 
                        class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                    Great!
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentRewardId = null;
let currentRewardName = '';
let currentRewardCost = 0;
let currentClaimId = null;

// Claim reward functions
function claimReward(rewardId, rewardName, rewardCost) {
    currentRewardId = rewardId;
    currentRewardName = rewardName;
    currentRewardCost = rewardCost;
    
    const currentPoints = parseInt(document.getElementById('userPoints').textContent.replace(/,/g, ''));
    const remainingPoints = currentPoints - rewardCost;
    
    document.getElementById('claimDetails').innerHTML = `
        <h4 class="font-semibold text-gray-900 mb-2">${rewardName}</h4>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Cost:</span>
                <span class="font-medium text-red-600">-${rewardCost.toLocaleString()} points</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Current Points:</span>
                <span class="font-medium">${currentPoints.toLocaleString()} points</span>
            </div>
            <div class="flex justify-between text-sm border-t pt-2">
                <span class="text-gray-600">Remaining Points:</span>
                <span class="font-medium text-green-600">${remainingPoints.toLocaleString()} points</span>
            </div>
        </div>
        <div class="mt-3 p-3 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-700">
                <i class="fas fa-info-circle mr-1"></i>
                After claiming, you'll receive a verification code via email to complete the process.
            </p>
        </div>
    `;
    
    document.getElementById('claimModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeClaimModal() {
    document.getElementById('claimModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentRewardId = null;
}

function confirmClaim() {
    if (!currentRewardId) return;
    
    const confirmBtn = document.getElementById('confirmClaimBtn');
    confirmBtn.textContent = 'Claiming...';
    confirmBtn.disabled = true;
    
    fetch(`/rewards/claim/${currentRewardId}`, {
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
            // Update points display
            document.getElementById('userPoints').textContent = data.remaining_points.toLocaleString();
            
            // Close claim modal
            closeClaimModal();
            
            // Show success message with email instruction
            document.getElementById('successMessage').innerHTML = `
                ${data.message}<br><br>
                <strong>📧 Check your email for the verification code</strong><br>
                <small class="text-gray-500">You have 24 hours to verify your claim</small>
            `;
            
            // Show success modal
            document.getElementById('successModal').classList.remove('hidden');
        } else {
            alert('Error: ' + data.message);
            confirmBtn.textContent = 'Confirm Claim';
            confirmBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while claiming the reward.');
        confirmBtn.textContent = 'Confirm Claim';
        confirmBtn.disabled = false;
    });
}

// Verification functions
function showVerificationModal(claimId, rewardName) {
    currentClaimId = claimId;
    document.getElementById('verificationModalContent').textContent = 
        `Enter the verification code sent to your email for: ${rewardName}`;
    document.getElementById('verificationModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Focus on the input field
    setTimeout(() => {
        document.getElementById('verificationCode').focus();
    }, 100);
}

function closeVerificationModal() {
    // Clear any running timers
    clearTimerContainer();
    
    document.getElementById('verificationModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentClaimId = null;
    document.getElementById('verificationForm').reset();
    
    // Clean up error messages
    clearVerificationError();
    
    // Re-enable form elements
    document.getElementById('verificationCode').disabled = false;
    document.getElementById('verifyBtn').disabled = false;
    document.getElementById('verifyBtn').textContent = 'Verify Claim';
}

// Enhanced verification form submission with attempt tracking
document.getElementById('verificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentClaimId) return;
    
    const formData = new FormData(e.target);
    const verificationCode = formData.get('verification_code');
    
    if (!verificationCode || verificationCode.length !== 6) {
        showVerificationError('Please enter a valid 6-character verification code');
        return;
    }
    
    const verifyBtn = document.getElementById('verifyBtn');
    const originalText = verifyBtn.textContent;
    verifyBtn.textContent = 'Verifying...';
    verifyBtn.disabled = true;
    
    // Clear previous error messages
    clearVerificationError();
    clearTimerContainer();
    
    fetch('/rewards/verify-claim', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            claim_id: currentClaimId,
            verification_code: verificationCode.toUpperCase()
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeVerificationModal();
            
            // Show success message with collection info
            document.getElementById('successMessage').innerHTML = `
                ${data.message}<br><br>
                <strong>🎉 Reward Ready for Collection!</strong><br>
                <strong>📍 Location:</strong> DSA Office<br>
                <strong>🆔 Bring:</strong> Your username and valid ID<br>
                <small class="text-gray-500">Collection hours: Monday - Friday, 9:00 AM - 5:00 PM</small>
            `;
            
            document.getElementById('successModal').classList.remove('hidden');
        } else {
            // Handle different types of errors
            if (data.is_locked) {
                showVerificationError(data.message, 'error', true);
                
                // Disable the form for locked accounts
                document.getElementById('verificationCode').disabled = true;
                verifyBtn.disabled = true;
                verifyBtn.textContent = 'Locked';
                
                // Show unlock timer if locked_until is provided
                if (data.lockout_remaining_minutes) {
                    showUnlockTimer(data.lockout_remaining_minutes);
                }
            } else {
                // Show attempt counter for wrong codes
                const attemptsInfo = data.attempts_remaining !== undefined 
                    ? ` (${data.attempts_remaining} attempts remaining)` 
                    : '';
                
                const errorType = data.attempts_remaining <= 2 ? 'warning' : 'info';
                showVerificationError(data.message + attemptsInfo, errorType);
                
                // Clear the input for retry
                document.getElementById('verificationCode').value = '';
                document.getElementById('verificationCode').focus();
            }
            
            if (!data.is_locked) {
                verifyBtn.textContent = originalText;
                verifyBtn.disabled = false;
            }
            
            // If points were refunded due to expiration, update display
            if (data.refunded_points) {
                const currentPoints = parseInt(document.getElementById('userPoints').textContent.replace(/,/g, ''));
                document.getElementById('userPoints').textContent = (currentPoints + data.refunded_points).toLocaleString();
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showVerificationError('An error occurred while verifying the claim. Please try again.');
        verifyBtn.textContent = originalText;
        verifyBtn.disabled = false;
    });
});

// Function to show verification errors with different styles
function showVerificationError(message, type = 'error', isPersistent = false) {
    const errorContainer = document.getElementById('verificationError') || createErrorContainer();
    
    let bgColor, textColor, iconClass;
    
    switch(type) {
        case 'error':
            bgColor = 'bg-red-50 border-red-200';
            textColor = 'text-red-700';
            iconClass = 'fa-exclamation-triangle';
            break;
        case 'warning':
            bgColor = 'bg-orange-50 border-orange-200';
            textColor = 'text-orange-700';
            iconClass = 'fa-exclamation-circle';
            break;
        case 'info':
            bgColor = 'bg-blue-50 border-blue-200';
            textColor = 'text-blue-700';
            iconClass = 'fa-info-circle';
            break;
        default:
            bgColor = 'bg-red-50 border-red-200';
            textColor = 'text-red-700';
            iconClass = 'fa-exclamation-triangle';
    }
    
    errorContainer.className = `mt-3 p-3 rounded-lg border ${bgColor} ${textColor}`;
    errorContainer.innerHTML = `
        <div class="flex items-start space-x-2">
            <i class="fas ${iconClass} mt-0.5"></i>
            <div class="flex-1 text-sm">${message}</div>
        </div>
    `;
    
    // Auto-hide non-persistent errors after 8 seconds
    if (!isPersistent) {
        setTimeout(() => {
            clearVerificationError();
        }, 8000);
    }
}

function clearVerificationError() {
    const errorContainer = document.getElementById('verificationError');
    if (errorContainer) {
        errorContainer.remove();
    }
}

function createErrorContainer() {
    const container = document.createElement('div');
    container.id = 'verificationError';
    
    // Insert after the verification code input
    const codeInput = document.getElementById('verificationCode');
    codeInput.parentNode.appendChild(container);
    
    return container;
}

function showUnlockTimer(initialMinutes) {
    const timerContainer = document.getElementById('unlockTimer') || createTimerContainer();
    
    let remainingSeconds = initialMinutes * 60;
    
    const updateTimer = () => {
        if (remainingSeconds <= 0) {
            // Unlock the form
            document.getElementById('verificationCode').disabled = false;
            document.getElementById('verifyBtn').disabled = false;
            document.getElementById('verifyBtn').textContent = 'Verify Claim';
            timerContainer.remove();
            clearVerificationError();
            showVerificationError('Verification unlocked! You can try again now.', 'info');
            return;
        }
        
        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;
        
        timerContainer.innerHTML = `
            <div class="text-center p-3 bg-orange-50 border border-orange-200 rounded-lg">
                <div class="text-orange-700 font-medium">🔒 Verification Locked</div>
                <div class="text-orange-600 text-sm">
                    Unlock in: ${minutes}:${seconds.toString().padStart(2, '0')}
                </div>
                <div class="text-xs text-orange-500 mt-1">
                    Too many incorrect attempts. Please wait or contact support.
                </div>
            </div>
        `;
        
        remainingSeconds--;
    };
    
    updateTimer();
    const timerInterval = setInterval(updateTimer, 1000);
    
    // Store interval for cleanup
    timerContainer.dataset.interval = timerInterval;
}

function createTimerContainer() {
    const container = document.createElement('div');
    container.id = 'unlockTimer';
    container.className = 'mt-3';
    
    // Insert after the verification error container or code input
    const errorContainer = document.getElementById('verificationError');
    if (errorContainer) {
        errorContainer.parentNode.insertBefore(container, errorContainer.nextSibling);
    } else {
        const codeInput = document.getElementById('verificationCode');
        codeInput.parentNode.appendChild(container);
    }
    
    return container;
}

function clearTimerContainer() {
    const timerContainer = document.getElementById('unlockTimer');
    if (timerContainer) {
        if (timerContainer.dataset.interval) {
            clearInterval(parseInt(timerContainer.dataset.interval));
        }
        timerContainer.remove();
    }
}

// Auto-format verification code input
document.getElementById('verificationCode').addEventListener('input', function(e) {
    // Convert to uppercase and limit to 6 characters
    e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 6);
});

// Resend verification code
function resendVerificationCode(claimId) {
    const button = event.target;
    const originalText = button.textContent;
    button.textContent = 'Sending...';
    button.disabled = true;
    
    fetch(`/rewards/resend-verification/${claimId}`, {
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
            alert(data.message);
        } else {
            alert('Error: ' + data.message);
        }
        
        button.textContent = originalText;
        button.disabled = false;
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while resending the verification code.');
        button.textContent = originalText;
        button.disabled = false;
    });
}

function closeSuccessModal() {
    document.getElementById('successModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    
    // Reload page to update claim history
    window.location.reload();
}

// Close modals when clicking outside
document.getElementById('claimModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeClaimModal();
    }
});

document.getElementById('verificationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeVerificationModal();
    }
});

document.getElementById('successModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeSuccessModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeClaimModal();
        closeVerificationModal();
        closeSuccessModal();
    }
});

// Report generation functions
function generateRewardReport() {
    const button = event.target.closest('button');
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Generating Preview...</span>';
    button.disabled = true;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/rewards/generate-report';
    form.target = '_blank';
    form.style.display = 'none';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    form.appendChild(csrfInput);
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'preview';
    form.appendChild(actionInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    setTimeout(() => {
        button.innerHTML = originalHTML;
        button.disabled = false;
        showDownloadModal();
    }, 1000);
}

function showDownloadModal() {
    const modalHTML = `
        <div id="downloadModal" class="fixed inset-0 bg-black bg-opacity-50 z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg p-6 w-full max-w-md">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-file-pdf text-blue-500 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Report Preview Generated!</h3>
                        <p class="text-gray-600 mb-6">Your reward report is now visible in the preview window. Would you like to download a copy?</p>
                        <div class="flex space-x-3">
                            <button onclick="closeDownloadModal()" 
                                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                No, Thanks
                            </button>
                            <button onclick="downloadReport()" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-download mr-2"></i>Download PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function downloadReport() {
    fetch('/rewards/generate-report', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            action: 'download'
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.blob();
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = 'Reward_Report_{{ $user->username }}_' + new Date().toISOString().split('T')[0] + '.pdf';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        closeDownloadModal();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error downloading report. Please try again.');
        closeDownloadModal();
    });
}

function closeDownloadModal() {
    const modal = document.getElementById('downloadModal');
    if (modal) {
        modal.remove();
    }
}
</script>

@endsection