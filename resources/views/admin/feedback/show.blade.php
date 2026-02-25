@extends('layouts.app1')

@section('title', 'Feedback Details')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.feedback.index') }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Feedback Details</h1>
                        <p class="text-gray-600">Feedback ID: {{ $feedback->feedbackID }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Submitted on</p>
                    <p class="font-semibold">{{ $feedback->created_at->format('M j, Y g:i A') }}</p>
                    <p class="text-xs text-gray-400">{{ $feedback->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <!-- User Information -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-user text-blue-600 mr-2"></i>
                User Information
            </h3>
            
            @if($feedback->user)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                        @if($feedback->user->profile_picture)
                            <img src="{{ $feedback->user->profile_picture }}" 
                                 alt="Profile" 
                                 class="w-16 h-16 rounded-full object-cover">
                        @else
                            <i class="fas fa-user text-blue-600 text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-lg">{{ $feedback->user->username }}</p>
                        <p class="text-gray-600">{{ $feedback->user->userEmail }}</p>
                        <p class="text-sm text-gray-500">User ID: {{ $feedback->user->userID }}</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Phone:</span>
                        <span class="font-medium">{{ $feedback->user->userPhoneNumber ?? 'Not provided' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Gender:</span>
                        <span class="font-medium">{{ $feedback->user->userGender ?? 'Not specified' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Role:</span>
                        <span class="font-medium capitalize">{{ $feedback->user->role ?? 'User' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="font-medium capitalize">{{ $feedback->user->userStatus ?? 'Active' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Member Since:</span>
                        <span class="font-medium">{{ $feedback->user->created_at->format('M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Points:</span>
                        <span class="font-medium">{{ $feedback->user->points ?? 0 }}</span>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-8">
                <i class="fas fa-user-slash text-gray-400 text-3xl mb-2"></i>
                <p class="text-gray-500">User account has been deleted</p>
                <p class="text-sm text-gray-400">User ID: {{ $feedback->userID }}</p>
            </div>
            @endif
        </div>

        <!-- Feedback Content -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-comment text-green-600 mr-2"></i>
                Feedback Content
            </h3>
            
            <div class="bg-gray-50 rounded-lg p-6 border-l-4 border-green-500">
                <p class="text-gray-800 leading-relaxed text-lg">{{ $feedback->comment }}</p>
            </div>
            
            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                <div class="flex items-center">
                    <i class="fas fa-font text-blue-500 mr-2"></i>
                    <span>{{ strlen($feedback->comment) }} characters</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-clock text-orange-500 mr-2"></i>
                    <span>{{ $feedback->created_at->format('g:i A') }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-calendar text-purple-500 mr-2"></i>
                    <span>{{ $feedback->created_at->format('M j, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- User's Other Feedback -->
        @if($userOtherFeedback->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-history text-purple-600 mr-2"></i>
                User's Other Feedback ({{ $userOtherFeedback->count() }} recent)
            </h3>
            
            <div class="space-y-4">
                @foreach($userOtherFeedback as $otherFeedback)
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-sm text-gray-500">
                            {{ $otherFeedback->created_at->format('M j, Y g:i A') }}
                        </p>
                        <a href="{{ route('admin.feedback.show', $otherFeedback->feedbackID) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            View Details →
                        </a>
                    </div>
                    <p class="text-gray-700">
                        {{ strlen($otherFeedback->comment) > 150 ? substr($otherFeedback->comment, 0, 150) . '...' : $otherFeedback->comment }}
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        {{ strlen($otherFeedback->comment) }} characters • ID: {{ $otherFeedback->feedbackID }}
                    </p>
                </div>
                @endforeach
            </div>
            
            <div class="mt-4 text-center">
                <a href="{{ route('admin.feedback.index', ['search' => $feedback->user->userEmail ?? '']) }}" 
                   class="text-blue-600 hover:text-blue-800 text-sm">
                    View all feedback from this user →
                </a>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-center space-x-4">
            <a href="{{ route('admin.feedback.index') }}" 
               class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
            
            <button onclick="deleteFeedback({{ $feedback->feedbackID }})" 
                    class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors">
                <i class="fas fa-trash mr-2"></i>Delete Feedback
            </button>
        </div>
    </div>
</div>

<script>
    function deleteFeedback(feedbackId) {
        if (!confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
            return;
        }

        fetch(`/admin/feedback/${feedbackId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Feedback deleted successfully!');
                window.location.href = '{{ route("admin.feedback.index") }}';
            } else {
                alert(data.error || 'Failed to delete feedback');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to delete feedback. Please try again.');
        });
    }
</script>

@endsection