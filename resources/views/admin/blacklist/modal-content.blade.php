{{-- resources/views/admin/blacklist/modal-content.blade.php --}}
{{-- This file contains ONLY the modal content, no headers or layout --}}

@if($blacklistEntry->status === 'inactive')
    {{-- Show removal confirmation for inactive entries --}}
    <div class="text-center py-12">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-green-600 text-3xl"></i>
        </div>
        <h3 class="text-2xl font-semibold text-green-600 mb-3">User Removed from Blacklist</h3>
        <p class="text-gray-600 mb-2">This user has been successfully removed from the blacklist.</p>
        <p class="text-sm text-gray-500 mb-6">They can now access the system normally.</p>
        
        {{-- Show removal details --}}
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-left max-w-md mx-auto">
            <h4 class="font-medium text-green-800 mb-2">Removal Details:</h4>
            <div class="space-y-1 text-sm text-green-700">
                <div class="flex justify-between">
                    <span>Original Entry ID:</span>
                    <span class="font-mono">#{{ $blacklistEntry->blacklistID }}</span>
                </div>
                <div class="flex justify-between">
                    <span>User:</span>
                    <span>{{ $blacklistEntry->user->username ?? 'Unknown' }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Original Type:</span>
                    <span class="capitalize">{{ str_replace('_', ' ', $blacklistEntry->blacklist_type ?? 'unknown') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Removed:</span>
                    <span>{{ $blacklistEntry->updated_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>
        
        <div class="space-x-3">
            <button onclick="closeViewBlacklistModal()" 
                    class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition-colors">
                <i class="fas fa-times mr-2"></i>Close
            </button>
            <button onclick="location.reload()" 
                    class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition-colors">
                <i class="fas fa-refresh mr-2"></i>Refresh Page
            </button>
        </div>
    </div>
@else
    {{-- Show normal blacklist details for active/appealed entries --}}
    <div class="space-y-6">
        <!-- Blacklist Entry Details -->
        <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-primary); border-color: var(--border-color);">
            <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                <i class="fas fa-ban text-red-600 mr-2"></i>
                Blacklist Information
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Blacklist ID</label>
                    <p class="font-mono" style="color: var(--text-primary);">#{{ $blacklistEntry->blacklistID }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Status</label>
                    <div>{!! $blacklistEntry->statusBadge !!}</div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Type</label>
                    <div>{!! $blacklistEntry->typeBadge !!}</div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Created Date</label>
                    <p style="color: var(--text-primary);">{{ $blacklistEntry->created_at->format('M d, Y H:i') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Created By</label>
                    <p style="color: var(--text-primary);">{{ $blacklistEntry->createdBy->adminName ?? 'System' }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Expiry Date</label>
                    @if($blacklistEntry->status === 'active' || $blacklistEntry->status === 'appealed')
                        @if($blacklistEntry->expiry_date)
                            <p style="color: var(--text-primary);">{{ $blacklistEntry->expiry_date->format('M d, Y') }}</p>
                            @php
                                $daysUntilExpiry = $blacklistEntry->getDaysUntilExpiry();
                            @endphp
                            @if($daysUntilExpiry !== null)
                                <p class="text-xs {{ $daysUntilExpiry > 0 ? 'text-blue-600' : 'text-red-600' }}">
                                    {{ $daysUntilExpiry > 0 ? $daysUntilExpiry . ' days remaining' : 'Expired' }}
                                </p>
                            @endif
                        @else
                            <p class="text-red-600 font-medium">Permanent</p>
                        @endif
                    @else
                        <p class="text-gray-500">N/A (Removed)</p>
                    @endif
                </div>
            </div>
            
            <!-- Reason -->
            <div class="mt-6">
                <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Reason</label>
                <div class="p-4 rounded-lg border" style="background: var(--bg-secondary); border-color: var(--border-color);">
                    <p class="whitespace-pre-wrap" style="color: var(--text-primary);">{{ $blacklistEntry->reason }}</p>
                </div>
            </div>

            <!-- Evidence Section -->
            @if($blacklistEntry->evidence_file_path || $blacklistEntry->evidence_url)
            <div class="mt-6">
                <label class="block text-sm font-medium mb-3" style="color: var(--text-primary);">
                    <i class="fas fa-file-image mr-1" style="color: var(--admin-primary);"></i>
                    Evidence
                </label>
                
                <div class="space-y-4">
                    {{-- Display Evidence Image --}}
                    @if($blacklistEntry->evidence_file_path)
                        @php
                            $extension = strtolower(pathinfo($blacklistEntry->evidence_file_path, PATHINFO_EXTENSION));
                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
                            $evidenceUrl = $isImage ? route('admin.blacklist.evidence', basename($blacklistEntry->evidence_file_path)) : null;
                        @endphp
                        
                        @if($isImage && $evidenceUrl)
                        <div class="evidence-image-container">
                            <div class="border rounded-lg p-4" style="background: var(--bg-secondary); border-color: var(--border-color);">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-medium" style="color: var(--text-primary);">
                                        <i class="fas fa-image mr-2 text-blue-600"></i>
                                        Evidence Image
                                    </h4>
                                </div>
                                
                                <div class="relative">
                                    <img src="{{ $evidenceUrl }}" 
                                         alt="Evidence Image" 
                                         class="max-w-full h-auto max-h-96 rounded-lg shadow-sm border"
                                         style="border-color: var(--border-color);"
                                         onerror="this.parentElement.innerHTML='<div class=\'text-center py-8 text-red-600\'><i class=\'fas fa-exclamation-triangle mr-2\'></i>Error loading image</div>'">
                                </div>
                                
                                <div class="mt-2 text-xs" style="color: var(--text-secondary);">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Uploaded: {{ $blacklistEntry->created_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="border rounded-lg p-4" style="background: var(--bg-secondary); border-color: var(--border-color);">
                            <h4 class="font-medium mb-2" style="color: var(--text-primary);">
                                <i class="fas fa-file mr-2 text-gray-600"></i>
                                Evidence File
                            </h4>
                            <p class="text-sm" style="color: var(--text-secondary);">
                                File: {{ basename($blacklistEntry->evidence_file_path) }}
                            </p>
                        </div>
                        @endif
                    @endif
                    
                    {{-- Display Evidence URL --}}
                    @if($blacklistEntry->evidence_url)
                    <div class="evidence-url-container">
                        <div class="border rounded-lg p-4" style="background: var(--bg-secondary); border-color: var(--border-color);">
                            <h4 class="font-medium mb-2" style="color: var(--text-primary);">
                                <i class="fas fa-link mr-2 text-green-600"></i>
                                Evidence URL
                            </h4>
                            <a href="{{ $blacklistEntry->evidence_url }}" 
                               target="_blank" 
                               class="inline-flex items-center text-blue-600 hover:text-blue-800 break-all">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                {{ $blacklistEntry->evidence_url }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        @if($blacklistEntry->status === 'appealed' && $blacklistEntry->appeal_reason)
        <!-- Appeal Information -->
        <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-primary); border-color: var(--border-color);">
            <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                <i class="fas fa-gavel text-purple-600 mr-2"></i>
                Appeal Information
            </h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-primary);">Appeal Date</label>
                    <p style="color: var(--text-primary);">{{ $blacklistEntry->appeal_date->format('M d, Y H:i') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">User's Appeal Reason</label>
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-blue-900 whitespace-pre-wrap">{{ $blacklistEntry->appeal_reason }}</p>
                    </div>
                </div>
                
                <!-- Appeal Actions -->
                <div class="flex space-x-3 pt-4 border-t" style="border-color: var(--border-color);">
                    <button onclick="processAppealFromModal('approve', {{ $blacklistEntry->blacklistID }}, '{{ addslashes($blacklistEntry->appeal_reason) }}')" 
                            class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-check mr-2"></i>Approve Appeal
                    </button>
                    <button onclick="processAppealFromModal('reject', {{ $blacklistEntry->blacklistID }}, '{{ addslashes($blacklistEntry->appeal_reason) }}')" 
                            class="flex-1 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>Reject Appeal
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- User Information -->
        @if($blacklistEntry->user)
        <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-primary); border-color: var(--border-color);">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-user mr-2" style="color: var(--admin-primary);"></i>
                User Information
            </h3>
            
            <div class="space-y-3">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3" style="background: var(--bg-secondary);">
                        <i class="fas fa-user text-2xl" style="color: var(--text-secondary);"></i>
                    </div>
                    <h4 class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->user->username }}</h4>
                    <p class="text-sm" style="color: var(--text-secondary);">{{ $blacklistEntry->user->userEmail }}</p>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span style="color: var(--text-secondary);">User ID:</span>
                        <span class="font-medium" style="color: var(--text-primary);">#{{ $blacklistEntry->user->userID }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span style="color: var(--text-secondary);">Join Date:</span>
                        <span class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span style="color: var(--text-secondary);">Total Complaints:</span>
                        <span class="font-medium" style="color: var(--text-primary);">{{ $blacklistEntry->user->complaints->count() ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Action Buttons for Active Entries -->
        @if($blacklistEntry->status === 'active')
        <div class="rounded-lg shadow-sm border p-6" style="background: var(--bg-primary); border-color: var(--border-color);">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-cogs mr-2" style="color: var(--admin-primary);"></i>
                Actions
            </h3>
            
            <div class="flex space-x-3">
                <button onclick="removeFromBlacklistFromModal({{ $blacklistEntry->blacklistID }}, '{{ $blacklistEntry->user->username ?? 'Unknown' }}')" 
                        class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                    <i class="fas fa-user-check mr-2"></i>Remove from Blacklist
                </button>
                <button onclick="exportDetailsFromModal({{ $blacklistEntry->blacklistID }})" 
                        class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-download mr-2"></i>Export Details
                </button>
            </div>
        </div>
        @endif
    </div>
@endif