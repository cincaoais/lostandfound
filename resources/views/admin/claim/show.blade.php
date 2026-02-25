@extends('layouts.app1')

@section('title', 'Claim Details - Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.verification') }}" 
               class="inline-flex items-center text-gray-600 hover:text-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Claim Verification
            </a>
        </div>

        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Claim Request #{{ str_pad($Claim->id, 6, '0', STR_PAD_LEFT) }}</h1>
                    <p class="text-gray-600 mt-1">Submitted {{ $Claim->created_at->diffForHumans() }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                        bg-{{ $Claim->status_color }}-100 text-{{ $Claim->status_color }}-800">
                        <span class="w-2 h-2 mr-2 bg-{{ $Claim->status_color }}-400 rounded-full"></span>
                        {{ $Claim->status_text }}
                    </span>
                    @if($Claim->verification_code)
                    <p class="text-sm text-gray-500 mt-1">Code: {{ $Claim->verification_code }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Item Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Item Information</h2>
                
                <!-- Item Image -->
                @if($Claim->item->imageUrl)
                <div class="mb-4">
                    <img src="{{ $Claim->item->imageUrl }}" 
                         alt="{{ $Claim->item->description }}" 
                         class="w-full h-48 object-cover rounded-lg">
                </div>
                @endif

                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Item Type</label>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                            {{ $Claim->item->itemType === 'found' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($Claim->item->itemType) }} Item
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <p class="text-gray-900">{{ $Claim->item->description }}</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Category</label>
                            <p class="text-gray-900">{{ $Claim->item->category }}</p>
                        </div>
                        @if($Claim->item->color)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Color</label>
                            <p class="text-gray-900">{{ $Claim->item->color }}</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($Claim->item->size)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Size</label>
                        <p class="text-gray-900">{{ $Claim->item->size }}</p>
                    </div>
                    @endif
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Location</label>
                        <p class="text-gray-900">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i>
                            {{ $Claim->item->location }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date {{ $Claim->item->itemType === 'lost' ? 'Lost' : 'Found' }}</label>
                        <p class="text-gray-900">{{ $Claim->item->date->format('F d, Y') }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Posted By</label>
                        <p class="text-gray-900">{{ $Claim->item->user->userName ?? 'Unknown' }}</p>
                        @if($Claim->item->user)
                        <p class="text-sm text-gray-500">{{ $Claim->item->user->userEmail }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Claim Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Claim Information</h2>
                
                <div class="space-y-4">
                    <!-- Claimer Info -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-medium text-gray-800 mb-3">Claimer Details</h3>
                        <div class="space-y-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name</label>
                                <p class="text-gray-900">{{ $Claim->claimer->userName }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="text-gray-900">{{ $Claim->claimer->userEmail }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Claim Message -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Claim Message</label>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-gray-900">{{ $Claim->claim_message }}</p>
                        </div>
                    </div>

                    <!-- Evidence Description -->
                    @if($Claim->evidence_description)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Evidence Description</label>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-gray-900">{{ $Claim->evidence_description }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Evidence Images -->
                    @if($Claim->evidence_images)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Evidence Images</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach(json_decode($Claim->evidence_images) as $image)
                            <img src="{{ $image }}" alt="Evidence" 
                                 class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity"
                                 onclick="openImageModal('{{ $image }}')">
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Admin Notes -->
                    @if($Claim->admin_notes)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                        <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                            <p class="text-blue-900">{{ $Claim->admin_notes }}</p>
                            @if($Claim->approvedBy)