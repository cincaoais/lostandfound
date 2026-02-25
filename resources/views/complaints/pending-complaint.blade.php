@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('title', 'Pending Complaint - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-clock text-yellow-600 text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Complaint Under Review</h1>
            <p class="text-gray-600">You have a complaint that is currently being processed. Please wait for it to be resolved before submitting a new one.</p>
        </div>

        <!-- Current Complaint Details -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
            <div class="border-l-4 border-yellow-500 pl-4 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Your Current Complaint</h2>
                
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="text-gray-600 text-sm">Complaint ID:</span>
                            <div class="font-medium text-gray-900">#{{ $pending_complaint->complaintID }}</div>
                        </div>
                        <div>
                            <span class="text-gray-600 text-sm">Status:</span>
                            <div class="mt-1">{!! $pending_complaint->statusBadge !!}</div>
                        </div>
                        <div>
                            <span class="text-gray-600 text-sm">Submitted:</span>
                            <div class="font-medium text-gray-900">{{ $pending_complaint->dateSubmit->format('M d, Y H:i') }}</div>
                        </div>
                        <div>
                            <span class="text-gray-600 text-sm">Category:</span>
                            <div class="font-medium text-gray-900">{{ ucwords(str_replace('_', ' ', $pending_complaint->reason)) }}</div>
                        </div>
                    </div>
                    
                    <div>
                        <span class="text-gray-600 text-sm block mb-2">Subject:</span>
                        <div class="font-medium text-gray-900">{{ $pending_complaint->subject }}</div>
                    </div>
                    
                    <div>
                        <span class="text-gray-600 text-sm block mb-2">Description:</span>
                        <div class="p-3 bg-gray-50 rounded-md">
                            <p class="text-gray-900">{{ $pending_complaint->description }}</p>
                        </div>
                    </div>
                    
                    @if($pending_complaint->admin_response)
                    <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <h4 class="font-medium text-blue-900 mb-2">
                            <i class="fas fa-reply mr-2"></i>Admin Response
                        </h4>
                        <p class="text-blue-800">{{ $pending_complaint->admin_response }}</p>
                        @if($pending_complaint->resolved_at)
                        <p class="text-xs text-blue-600 mt-2">
                            Updated on {{ $pending_complaint->resolved_at->format('M d, Y H:i') }}
                        </p>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                What This Means
            </h2>
            
            <div class="space-y-4">
                @if($pending_complaint->status === 'pending')
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-clock text-yellow-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900">Awaiting Review</h3>
                        <p class="text-gray-600 text-sm mt-1">Your complaint is in our queue and will be reviewed by our team within 24 hours.</p>
                    </div>
                </div>
                @elseif($pending_complaint->status === 'in_progress')
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-cog text-blue-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900">Under Investigation</h3>
                        <p class="text-gray-600 text-sm mt-1">Our team is actively investigating your complaint and may contact you for additional information.</p>
                    </div>
                </div>
                @endif
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-6">
                    <h4 class="font-medium text-yellow-900 mb-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i>One Complaint Policy
                    </h4>
                    <p class="text-yellow-800 text-sm">
                        To ensure fair processing and prevent system abuse, users can only have one active complaint at a time. 
                        Once your current complaint is resolved or closed, you'll be able to submit new complaints.
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('complaints.user.history') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-history mr-2"></i>
                View All My Complaints
            </a>
            <a href="{{ url('/') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-home mr-2"></i>
                Return to Homepage
            </a>
        </div>

        <!-- Contact Information -->
        <div class="mt-8 text-center">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="font-medium text-gray-900 mb-2">Need Urgent Assistance?</h3>
                <p class="text-gray-600 mb-4">For urgent matters that cannot wait, contact us directly:</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                        <span class="text-gray-700">support@university.edu</span>
                    </div>
                    <div class="flex items-center justify-center">
                        <i class="fas fa-phone text-green-600 mr-2"></i>
                        <span class="text-gray-700">+1 (555) 123-4567</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Auto-refresh notice -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500">
                <i class="fas fa-sync-alt mr-1"></i>
                This page will automatically refresh every 30 seconds to show status updates
            </p>
        </div>
    </div>
</div>

<script>
// Auto-refresh every 30 seconds to check for status updates
setInterval(function() {
    location.reload();
}, 30000);

// Show last updated time
document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const timeString = now.toLocaleTimeString();
    
    // Create last updated indicator
    const indicator = document.createElement('div');
    indicator.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-3 py-1 rounded-lg text-xs';
    indicator.innerHTML = `<i class="fas fa-clock mr-1"></i>Last updated: ${timeString}`;
    document.body.appendChild(indicator);
    
    // Remove the indicator after 5 seconds
    setTimeout(() => {
        indicator.remove();
    }, 5000);
});
</script>
@endsection