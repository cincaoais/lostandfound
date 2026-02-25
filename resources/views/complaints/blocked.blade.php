@extends('layouts.app')

@section('title', 'Access Restricted - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-ban text-red-600 text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Access Restricted</h1>
            <p class="text-gray-600">Your account has been temporarily restricted from submitting complaints.</p>
        </div>

        <!-- Restriction Details -->
        @if(isset($blacklist_entry) && $blacklist_entry)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
            <div class="border-l-4 border-red-500 pl-4 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-2">Restriction Details</h2>
                <div class="space-y-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Restriction Type:</span>
                            <span class="font-medium text-gray-900 ml-2">
                                {{ ucwords(str_replace('_', ' ', $blacklist_entry->blacklist_type)) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-gray-600">Status:</span>
                            <span class="ml-2">{!! $blacklist_entry->statusBadge !!}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Restricted Since:</span>
                            <span class="font-medium text-gray-900 ml-2">
                                {{ $blacklist_entry->created_at->format('M d, Y') }}
                            </span>
                        </div>
                        @if($blacklist_entry->expiry_date)
                        <div>
                            <span class="text-gray-600">Expires On:</span>
                            <span class="font-medium text-gray-900 ml-2">
                                {{ $blacklist_entry->expiry_date->format('M d, Y') }}
                                @if($blacklist_entry->getDaysUntilExpiry() > 0)
                                    <span class="text-sm text-blue-600">({{ $blacklist_entry->getDaysUntilExpiry() }} days remaining)</span>
                                @endif
                            </span>
                        </div>
                        @else
                        <div>
                            <span class="text-gray-600">Duration:</span>
                            <span class="font-medium text-red-600 ml-2">Indefinite</span>
                        </div>
                        @endif
                    </div>
                    
                    @if($blacklist_entry->reason)
                    <div class="mt-4">
                        <span class="text-gray-600 block">Reason:</span>
                        <div class="mt-1 p-3 bg-gray-50 rounded-md">
                            <p class="text-gray-900">{{ $blacklist_entry->reason }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Appeal Process -->
        @if(isset($blacklist_entry) && $blacklist_entry && $blacklist_entry->status !== 'appealed')
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-gavel text-blue-600 mr-2"></i>
                Request an Appeal
            </h2>
            <p class="text-gray-600 mb-6">
                If you believe this restriction was applied in error, you can submit an appeal. 
                Please provide a detailed explanation of why you think the restriction should be lifted.
            </p>

            <form action="{{ route('complaints.submit-appeal') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="blacklist_id" value="{{ $blacklist_entry->blacklistID }}">
                
                <div>
                    <label for="appeal_reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Appeal Reason
                    </label>
                    <textarea id="appeal_reason" name="appeal_reason" required rows="6" maxlength="1000"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Please explain why you believe this restriction should be lifted. Include any relevant details that support your appeal.">{{ old('appeal_reason') }}</textarea>
                    <div class="mt-1 text-xs text-gray-500">Maximum 1000 characters</div>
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
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-blue-600 text-2xl"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900 mb-2">Appeal Under Review</h2>
                <p class="text-gray-600 mb-4">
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

        <!-- Alternative Contact -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-phone text-green-600 mr-2"></i>
                Alternative Contact Methods
            </h2>
            <p class="text-gray-600 mb-6">
                For urgent matters or if you need immediate assistance, you can contact us directly:
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-envelope text-blue-600 mr-3"></i>
                        <h3 class="font-medium text-gray-900">Email Support</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">For appeals and general inquiries</p>
                    <a href="mailto:support@university.edu" class="text-blue-600 hover:text-blue-800 font-medium">
                        support@university.edu
                    </a>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-phone text-green-600 mr-3"></i>
                        <h3 class="font-medium text-gray-900">Phone Support</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">For urgent matters only</p>
                    <a href="tel:+15551234567" class="text-green-600 hover:text-green-800 font-medium">
                        +1 (555) 123-4567
                    </a>
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ url('/') }}" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="fas fa-home mr-2"></i>
                    Return to Homepage
                </a>
            </div>
        </div>

        <!-- Information Notice -->
        <div class="mt-8 bg-gray-50 border border-gray-200 rounded-lg p-6">
            <h3 class="font-medium text-gray-900 mb-2">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>Important Information
            </h3>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>• You can still access other features of the Lost & Found system</li>
                <li>• This restriction only affects complaint submissions</li>
                <li>• All appeals are reviewed fairly and thoroughly</li>
                <li>• Temporary restrictions will be automatically lifted on the expiry date</li>
            </ul>
        </div>
    </div>
</div>

<script>
// Show character count for appeal reason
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
    const appealReason = document.getElementById('appeal_reason').value.trim();
    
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