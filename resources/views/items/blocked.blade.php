@extends('layouts.app')

@section('title', 'Access Restricted - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-ban text-red-600 text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Item Actions Restricted</h1>
            <p class="text-gray-600 dark:text-gray-300">Your account has been temporarily restricted from reporting lost items, found items, and claiming items.</p>
        </div>

        <!-- Appeal Decision Notice (UPDATED) -->
        @if(isset($blacklist_entry) && $blacklist_entry && $blacklist_entry->admin_notes)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <div class="border-l-4 border-red-500 pl-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-gavel text-red-600 mr-2"></i>
                    Appeal Decision
                </h2>
                
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-times-circle text-red-600 mr-2"></i>
                        <span class="font-medium text-red-900">Appeal Reviewed</span>
                        <span class="ml-auto text-sm text-red-700">
                            {{ $blacklist_entry->updated_at->format('M d, Y H:i') }}
                        </span>
                    </div>
                    @if($blacklist_entry->status === 'active')
                    <p class="text-red-800 text-sm">
                        Your appeal has been reviewed. Please see the administrator's response below.
                    </p>
                    @else
                    <p class="text-green-800 text-sm">
                        Your appeal has been reviewed and processed.
                    </p>
                    @endif
                </div>

                <div class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-2">
                        <i class="fas fa-comment text-gray-600 mr-2"></i>
                        Administrator's Response:
                    </h4>
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md p-3">
                        <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ $blacklist_entry->admin_notes }}</p>
                    </div>
                </div>

                @if($blacklist_entry->expiry_date && $blacklist_entry->expiry_date > now())
                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-blue-800 text-sm">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Note:</strong> You may submit a new appeal after {{ $blacklist_entry->expiry_date->format('M d, Y') }} 
                        or contact support directly if you have additional information.
                    </p>
                </div>
                @else
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-yellow-800 text-sm">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>Note:</strong> This is a permanent restriction. Contact support directly if you have additional information.
                    </p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Restriction Details -->
        @if(isset($blacklist_entry) && $blacklist_entry)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <div class="border-l-4 border-red-500 pl-4 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Restriction Details</h2>
                <div class="space-y-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Restriction Type:</span>
                            <span class="font-medium text-gray-900 dark:text-white ml-2">
                                {{ ucwords(str_replace('_', ' ', $blacklist_entry->blacklist_type)) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Status:</span>
                            <span class="ml-2">{!! $blacklist_entry->statusBadge !!}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Restricted Since:</span>
                            <span class="font-medium text-gray-900 dark:text-white ml-2">
                                {{ $blacklist_entry->created_at->format('M d, Y') }}
                            </span>
                        </div>
                        @if($blacklist_entry->expiry_date)
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Expires On:</span>
                            <span class="font-medium text-gray-900 dark:text-white ml-2">
                                {{ $blacklist_entry->expiry_date->format('M d, Y') }}
                            </span>
                        </div>
                        @else
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Duration:</span>
                            <span class="font-medium text-red-600 ml-2">Indefinite</span>
                        </div>
                        @endif
                    </div>
                    
                    @if($blacklist_entry->reason)
                    <div class="mt-4">
                        <span class="text-gray-600 dark:text-gray-300 block">Reason:</span>
                        <div class="mt-1 p-3 bg-gray-50 dark:bg-gray-900 rounded-md">
                            <p class="text-gray-900 dark:text-white">{{ $blacklist_entry->reason }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- What's Restricted -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                <i class="fas fa-exclamation-circle text-orange-600 mr-2"></i>
                Restricted Actions
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-red-50 dark:bg-red-900/20">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-search text-red-600"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 dark:text-white mb-2">Report Lost Items</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Cannot create new lost item reports</p>
                </div>
                
                <div class="text-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-red-50 dark:bg-red-900/20">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-plus-circle text-red-600"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 dark:text-white mb-2">Report Found Items</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Cannot submit found item reports</p>
                </div>
                
                <div class="text-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-red-50 dark:bg-red-900/20">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hand-paper text-red-600"></i>
                    </div>
                    <h3 class="font-medium text-gray-900 dark:text-white mb-2">Claim Items</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Cannot claim ownership of items</p>
                </div>
            </div>
        </div>

        <!-- What You Can Still Do -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                What You Can Still Do
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-start">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <i class="fas fa-eye text-green-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 dark:text-white">Browse Items</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">View all lost and found items in the system</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <i class="fas fa-search text-green-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 dark:text-white">Search Items</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Use search and filters to find specific items</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <i class="fas fa-user text-green-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 dark:text-white">Profile Access</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Manage your account and view your history</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <i class="fas fa-comments text-green-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 dark:text-white">Contact Support</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Get help through our support channels</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appeal Process -->
        @if(isset($blacklist_entry) && $blacklist_entry && $blacklist_entry->status !== 'appealed' && !$blacklist_entry->admin_notes)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
                <i class="fas fa-gavel text-blue-600 mr-2"></i>
                Request an Appeal
            </h2>
            <p class="text-gray-600 dark:text-gray-300 mb-6">
                If you believe this restriction was applied in error, you can submit an appeal. 
                Please provide a detailed explanation of why you think the restriction should be lifted.
            </p>

            <form action="{{ route('items.submit-appeal') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="blacklist_id" value="{{ $blacklist_entry->blacklistID }}">
                
                <div>
                    <label for="appeal_reason" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        Appeal Reason
                    </label>
                    <textarea id="appeal_reason" name="appeal_reason" required rows="6" maxlength="1000"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
                              placeholder="Please explain why you believe this restriction should be lifted. Include any relevant details that support your appeal.">{{ old('appeal_reason') }}</textarea>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maximum 1000 characters</div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h4 class="font-medium text-yellow-900 mb-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Appeal Guidelines
                    </h4>
                    <ul class="text-sm text-yellow-800 space-y-1">
                        <li>• Be honest and provide specific details</li>
                        <li>• Appeals are reviewed within 3-5 business days</li>
                        <li>• Additional evidence can be sent to support@university.edu</li>
                        <li>• False or misleading appeals may result in extended restrictions</li>
                    </ul>
                </div>

                <button type="submit" 
                        class="w-full flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors font-medium">
                    <i class="fas fa-paper-plane mr-2"></i>Submit Appeal
                </button>
            </form>
        </div>
        @elseif(isset($blacklist_entry) && $blacklist_entry && $blacklist_entry->status === 'appealed')
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-blue-600 text-2xl"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Appeal Under Review</h2>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Your appeal has been submitted and is currently under review by our team.
                </p>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Submitted:</strong> {{ $blacklist_entry->appeal_date->format('M d, Y H:i') }}
                    </p>
                    @if($blacklist_entry->appeal_reason)
                    <div class="mt-3 text-left">
                        <p class="text-sm font-medium text-blue-900">Your Appeal:</p>
                        <p class="text-sm text-blue-800 mt-1 italic">{{ $blacklist_entry->appeal_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('items.lost') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                Browse Lost Items
            </a>
            <a href="{{ route('items.found') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-search mr-2"></i>
                Browse Found Items
            </a>
            <a href="{{ url('/') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-home mr-2"></i>
                Return Home
            </a>
        </div>

        <!-- Contact Information -->
        <div class="mt-8 text-center">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="font-medium text-gray-900 dark:text-white mb-2">Need Help?</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">For appeals and urgent matters, contact us directly:</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                        <span class="text-gray-700 dark:text-gray-200">support@university.edu</span>
                    </div>
                    <div class="flex items-center justify-center">
                        <i class="fas fa-phone text-green-600 mr-2"></i>
                        <span class="text-gray-700 dark:text-gray-200">+1 (555) 123-4567</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Character count for appeal reason
document.getElementById('appeal_reason')?.addEventListener('input', function() {
    const charCount = this.value.length;
    const maxChars = 1000;
    
    // Create or update character counter
    let counter = document.getElementById('appeal-char-count');
    if (!counter) {
        counter = document.createElement('div');
        counter.id = 'appeal-char-count';
        counter.className = 'mt-1 text-xs text-right';
        this.parentNode.appendChild(counter);
    }
    
    counter.textContent = `${charCount}/${maxChars}`;
    counter.className = `mt-1 text-xs text-right ${charCount > maxChars * 0.9 ? 'text-red-600' : 'text-gray-500'}`;
});

// Form validation
document.querySelector('form')?.addEventListener('submit', function(e) {
    const appealReason = document.getElementById('appeal_reason')?.value.trim();
    
    if (!appealReason) {
        e.preventDefault();
        alert('Please provide a reason for your appeal.');
        return;
    }
    
    if (appealReason.length > 1000) {
        e.preventDefault();
        alert('Appeal reason must be 1000 characters or less.');
        return;
    }
    
    if (appealReason.length < 50) {
        e.preventDefault();
        alert('Please provide a more detailed explanation (at least 50 characters).');
        return;
    }
});
</script>
@endsection