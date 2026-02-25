@extends('layouts.app')

@section('title', 'My Complaints - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Complaints</h1>
                    <p class="text-gray-600 mt-2">Track the status of your submitted complaints</p>
                </div>
                
                <a href="{{ route('complaints.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Submit New Complaint
                </a>
            </div>
        </div>

        <!-- Complaints List -->
        @if($complaints->count() > 0)
            <div class="space-y-6">
                @foreach($complaints as $complaint)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 {{ $complaint->statusColor }}">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $complaint->subject }}</h3>
                                    {!! $complaint->statusBadge !!}
                                </div>
                                
                                <p class="text-gray-600 mb-4">{{ $complaint->description }}</p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Complaint ID:</span>
                                        <span class="font-medium text-gray-900 ml-1">#{{ $complaint->complaintID }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Submitted:</span>
                                        <span class="font-medium text-gray-900 ml-1">{{ $complaint->dateSubmit->format('M d, Y H:i') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Last Updated:</span>
                                        <span class="font-medium text-gray-900 ml-1">{{ $complaint->updated_at->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>

                                @if($complaint->admin_response)
                                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                    <h4 class="font-medium text-blue-900 mb-2">
                                        <i class="fas fa-reply mr-2"></i>Admin Response
                                    </h4>
                                    <p class="text-blue-800">{{ $complaint->admin_response }}</p>
                                    @if($complaint->resolved_at)
                                    <p class="text-xs text-blue-600 mt-2">
                                        Resolved on {{ $complaint->resolved_at->format('M d, Y H:i') }}
                                    </p>
                                    @endif
                                </div>
                                @endif
                            </div>
                            
                            <div class="ml-4 flex-shrink-0">
                                @if($complaint->status === 'pending')
                                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-clock text-yellow-600"></i>
                                    </div>
                                @elseif($complaint->status === 'in_progress')
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-cog fa-spin text-blue-600"></i>
                                    </div>
                                @elseif($complaint->status === 'resolved')
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-check-circle text-green-600"></i>
                                    </div>
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-archive text-gray-600"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($complaints->hasPages())
                <div class="mt-8">
                    {{ $complaints->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-inbox text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-xl font-medium text-gray-900 mb-2">No Complaints Submitted</h3>
                <p class="text-gray-600 mb-6">You haven't submitted any complaints yet.</p>
                <a href="{{ route('complaints.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Submit Your First Complaint
                </a>
            </div>
        @endif

        <!-- Status Legend -->
        <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="font-medium text-gray-900 mb-4">Status Guide</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                    <span class="text-sm text-gray-600">Awaiting review</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">In Progress</span>
                    <span class="text-sm text-gray-600">Being investigated</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Resolved</span>
                    <span class="text-sm text-gray-600">Issue resolved</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Closed</span>
                    <span class="text-sm text-gray-600">Case closed</span>
                </div>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="font-medium text-blue-900 mb-2">
                <i class="fas fa-question-circle mr-2"></i>Need Help?
            </h3>
            <p class="text-blue-800 mb-4">If you have questions about your complaint or need immediate assistance:</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex items-center">
                    <i class="fas fa-envelope text-blue-600 mr-2"></i>
                    <span class="text-blue-800">lostandfoundsystem040@gmail.com</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-phone text-blue-600 mr-2"></i>
                    <span class="text-blue-800">+1 (555) 123-4567</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection