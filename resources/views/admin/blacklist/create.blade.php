@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app1')

@section('title', 'Add to Blacklist - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Add User to Blacklist</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Restrict a user from submitting complaints</p>
                </div>
                
                <a href="{{ route('admin.blacklist.index') }}" 
                   class="inline-flex items-center px-4 py-2 rounded-lg transition-colors text-white hover:opacity-90"
                   style="background-color: var(--text-secondary);">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Blacklist
                </a>
            </div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="mb-6 rounded-lg p-4" style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3);">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-circle mr-2" style="color: #ef4444;"></i>
                    <h3 class="font-medium" style="color: #ef4444;">Please correct the following errors:</h3>
                </div>
                <ul class="list-disc list-inside text-sm" style="color: #dc2626;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-lg p-4" style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3);">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2" style="color: #ef4444;"></i>
                    <span style="color: #ef4444;">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- User Search Section -->
        <div class="rounded-lg shadow-sm p-6 mb-8" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
            <h2 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-search mr-2" style="color: var(--admin-primary);"></i>
                Select User to Blacklist
            </h2>
            
            <!-- User Search -->
            <div class="mb-6">
                <div class="flex gap-4">
                    <div class="flex-1">
                        <input type="text" id="userSearch" 
                               placeholder="Search by username or email..."
                               class="w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2"
                               style="border: 1px solid var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                    </div>
                    <button onclick="searchUsers()" 
                            class="px-6 py-2 rounded-lg transition-colors text-white hover:opacity-90"
                            style="background-color: var(--admin-primary);">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
                
                <!-- Search Results -->
                <div id="searchResults" class="mt-4 hidden">
                    <h4 class="font-medium mb-2" style="color: var(--text-primary);">Search Results:</h4>
                    <div id="usersList" class="space-y-2 max-h-48 overflow-y-auto">
                        <!-- Results will be populated here -->
                    </div>
                </div>
            </div>

            <!-- Pre-selected User (if coming from URL parameter) -->
            @if(isset($user) && $user)
            <div class="rounded-lg p-4" style="background-color: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3);">
                <h4 class="font-medium mb-2" style="color: var(--admin-primary);">Selected User:</h4>
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background-color: rgba(59, 130, 246, 0.2);">
                        <i class="fas fa-user" style="color: var(--admin-primary);"></i>
                    </div>
                    <div class="ml-4">
                        <div class="font-medium" style="color: var(--admin-primary);">{{ $user->username }}</div>
                        <div class="text-sm" style="color: var(--admin-primary);">{{ $user->userEmail }}</div>
                        <div class="text-xs" style="color: var(--admin-primary);">User ID: {{ $user->userID }}</div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Blacklist Form -->
        <div class="rounded-lg shadow-sm p-8" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
            <h2 class="text-xl font-semibold mb-6" style="color: var(--text-primary);">
                <i class="fas fa-ban mr-2" style="color: #ef4444;"></i>
                Blacklist Details
            </h2>

            <form action="{{ route('admin.blacklist.store') }}" method="POST" id="blacklistForm" class="space-y-6">
                @csrf
                
                <!-- Hidden User ID -->
                <input type="hidden" name="user_id" id="selectedUserId" value="{{ $user->userID ?? '' }}">
                
                <!-- Hidden input for evidence base64 data -->
                <input type="hidden" id="evidenceBase64" name="evidence_base64">
                
                <!-- Selected User Display -->
                <div id="selectedUserDisplay" class="{{ !isset($user) ? 'hidden' : '' }}">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Selected User</label>
                    <div class="p-4 rounded-lg" style="background-color: var(--bg-primary); border: 1px solid var(--border-color);">
                        <div id="selectedUserInfo">
                            @if(isset($user))
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: var(--bg-primary);">
                                    <i class="fas fa-user" style="color: var(--text-secondary);"></i>
                                </div>
                                <div class="ml-3">
                                    <div class="font-medium" style="color: var(--text-primary);">{{ $user->username }}</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">{{ $user->userEmail }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Blacklist Type -->
                <div>
                    <label for="blacklist_type" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                        <i class="fas fa-tags mr-1"></i>Blacklist Type
                    </label>
                    <select id="blacklist_type" name="blacklist_type" required 
                            class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                            style="border: 1px solid var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                        <option value="">Select blacklist type...</option>
                        <option value="complaint_abuse" {{ old('blacklist_type') == 'complaint_abuse' ? 'selected' : '' }}>
                            Complaint Abuse - Excessive or false complaints
                        </option>
                        <option value="false_claims" {{ old('blacklist_type') == 'false_claims' ? 'selected' : '' }}>
                            False Claims - Fraudulent ownership claims
                        </option>
                        <option value="harassment" {{ old('blacklist_type') == 'harassment' ? 'selected' : '' }}>
                            Harassment - Abusive behavior toward staff/users
                        </option>
                        <option value="fraud" {{ old('blacklist_type') == 'fraud' ? 'selected' : '' }}>
                            Fraud - Deliberate deception or scamming
                        </option>
                        <option value="system_abuse" {{ old('blacklist_type') == 'system_abuse' ? 'selected' : '' }}>
                            System Abuse - Technical exploitation or misuse
                        </option>
                    </select>
                </div>

                <!-- Reason -->
                <div>
                    <label for="reason" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                        <i class="fas fa-file-alt mr-1"></i>Detailed Reason
                    </label>
                    <textarea id="reason" name="reason" required rows="4" maxlength="1000"
                              class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                              style="border: 1px solid var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);"
                              placeholder="Provide a detailed explanation for why this user is being blacklisted. Include specific incidents, dates, and evidence if available.">{{ old('reason') }}</textarea>
                    <div class="mt-1 flex justify-between">
                        <div class="text-xs" style="color: var(--text-secondary);">Be specific and provide evidence where possible</div>
                        <div class="text-xs" style="color: var(--text-secondary);">
                            <span id="reasonCharCount">0</span>/1000
                        </div>
                    </div>
                </div>

                <!-- Duration Options -->
                <div>
                    <label class="block text-sm font-medium mb-3" style="color: var(--text-primary);">
                        <i class="fas fa-clock mr-1"></i>Duration
                    </label>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" id="permanent" name="duration_type" value="permanent" checked
                                   class="h-4 w-4 focus:ring-2"
                                   style="color: var(--admin-primary); --tw-ring-color: var(--admin-primary); border-color: var(--border-color);">
                            <label for="permanent" class="ml-3 text-sm" style="color: var(--text-primary);">
                                <span class="font-medium">Permanent</span> - No expiry date
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="temporary" name="duration_type" value="temporary"
                                   class="h-4 w-4 focus:ring-2"
                                   style="color: var(--admin-primary); --tw-ring-color: var(--admin-primary); border-color: var(--border-color);">
                            <label for="temporary" class="ml-3 text-sm" style="color: var(--text-primary);">
                                <span class="font-medium">Temporary</span> - Set an expiry date
                            </label>
                        </div>
                    </div>
                    
                    <!-- Expiry Date (shown when temporary is selected) -->
                    <div id="expiryDateSection" class="hidden mt-4">
                        <label for="expiry_date" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                            Expiry Date
                        </label>
                        <input type="date" id="expiry_date" name="expiry_date" 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               value="{{ old('expiry_date') }}"
                               class="w-full md:w-auto px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                               style="border: 1px solid var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                        
                        <!-- Quick Date Options -->
                        <div class="mt-2 flex flex-wrap gap-2">
                            <button type="button" onclick="setExpiryDate(30)" class="px-3 py-1 text-xs rounded transition-colors hover:opacity-80" style="background-color: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color);">
                                30 Days
                            </button>
                            <button type="button" onclick="setExpiryDate(90)" class="px-3 py-1 text-xs rounded transition-colors hover:opacity-80" style="background-color: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color);">
                                90 Days
                            </button>
                            <button type="button" onclick="setExpiryDate(180)" class="px-3 py-1 text-xs rounded transition-colors hover:opacity-80" style="background-color: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color);">
                                6 Months
                            </button>
                            <button type="button" onclick="setExpiryDate(365)" class="px-3 py-1 text-xs rounded transition-colors hover:opacity-80" style="background-color: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color);">
                                1 Year
                            </button>
                        </div>
                    </div>
                </div>

                <!-- EVIDENCE UPLOAD SECTION -->
                <div class="evidence-upload-container">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                        <i class="fas fa-camera mr-1" style="color: var(--admin-primary);"></i>
                        Evidence (Optional)
                    </label>
                    
                    <!-- Upload Area -->
                    <div class="evidence-upload-area" id="evidenceUploadArea" style="border: 2px dashed var(--border-color); border-radius: 8px; padding: 2rem; text-align: center; background-color: var(--bg-secondary); transition: all 0.3s ease; cursor: pointer; position: relative;">
                        <div class="upload-icon" style="width: 48px; height: 48px; margin: 0 auto 1rem; background-color: rgba(59, 130, 246, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--admin-primary); font-size: 1.5rem;">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text" style="color: var(--text-primary); font-weight: 500; margin-bottom: 0.5rem;">
                            Click to upload evidence image
                        </div>
                        <div class="upload-subtext" style="color: var(--text-secondary); font-size: 0.875rem;">
                            PNG, JPG, GIF up to 2MB
                        </div>
                        <input type="file" id="evidenceFile" name="evidence_file" accept="image/*" style="display: none;">
                    </div>
                    
                    <!-- Upload Progress -->
                    <div class="upload-progress" id="uploadProgress" style="width: 100%; height: 4px; background-color: #f1f5f9; border-radius: 2px; overflow: hidden; margin-top: 1rem; display: none;">
                        <div class="upload-progress-bar" id="uploadProgressBar" style="height: 100%; background-color: var(--admin-primary); transition: width 0.3s ease; width: 0%;"></div>
                    </div>
                    
                    <!-- Preview Container -->
                    <div class="preview-container" id="previewContainer" style="margin-top: 1rem; display: none;">
                        <img id="previewImage" class="preview-image" alt="Evidence preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 1rem;">
                        <div class="preview-info" id="previewInfo" style="background-color: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 6px; padding: 0.75rem; margin-bottom: 1rem;">
                            <div class="preview-filename" id="previewFilename" style="font-weight: 500; color: #059669; margin-bottom: 0.25rem;"></div>
                            <div class="preview-size" id="previewSize" style="font-size: 0.75rem; color: #047857;"></div>
                        </div>
                        <button type="button" class="remove-btn" id="removeBtn" style="background-color: #ef4444; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem; transition: opacity 0.2s;">
                            <i class="fas fa-trash mr-2"></i>Remove
                        </button>
                    </div>
                    
                    <!-- Error Message -->
                    <div class="error-message" id="errorMessage" style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 6px; padding: 0.75rem; margin-top: 1rem; color: #dc2626; font-size: 0.875rem; display: none;"></div>
                    
                    <div style="margin-top: 0.5rem; font-size: 0.75rem; color: var(--text-secondary);">
                        Upload screenshots, documents, or other visual evidence supporting the blacklist decision
                    </div>
                </div>

                <!-- Evidence URL (Alternative Option) -->
                <div>
                    <label for="evidence_url" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                        <i class="fas fa-link mr-1"></i>Or provide Evidence URL
                    </label>
                    <input type="url" id="evidence_url" name="evidence_url" 
                           value="{{ old('evidence_url') }}"
                           class="w-full px-3 py-2 rounded-md focus:outline-none focus:ring-2"
                           style="border: 1px solid var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);"
                           placeholder="https://example.com/evidence-document">
                    <div class="mt-1 text-xs" style="color: var(--text-secondary);">Link to external documentation or evidence</div>
                </div>

                <!-- Warning Box -->
                <div class="rounded-lg p-4" style="background-color: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3);">
                    <h4 class="font-medium mb-2" style="color: #d97706;">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Important Notice
                    </h4>
                    <ul class="text-sm space-y-1" style="color: #d97706;">
                        <li>• The user will be immediately unable to submit complaints</li>
                        <li>• They will see a blocked message with appeal instructions</li>
                        <li>• This action will be logged and audited</li>
                        <li>• Provide detailed reasons to support potential appeals</li>
                        <li>• Users can appeal the decision through the system</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6" style="border-top: 1px solid var(--border-color);">
                    <button type="button" onclick="resetForm()" 
                            class="flex-1 flex items-center justify-center px-6 py-3 rounded-md transition-colors hover:opacity-80"
                            style="border: 1px solid var(--border-color); color: var(--text-primary); background-color: var(--bg-secondary);">
                        <i class="fas fa-undo mr-2"></i>Reset Form
                    </button>
                    <button type="submit" 
                            class="flex-1 flex items-center justify-center px-6 py-3 rounded-md transition-colors font-medium text-white hover:opacity-90"
                            style="background-color: #ef4444;">
                        <i class="fas fa-ban mr-2"></i>Add to Blacklist
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Evidence Upload Styles */
.evidence-upload-area:hover {
    border-color: var(--admin-primary) !important;
    background-color: rgba(59, 130, 246, 0.05) !important;
}

.evidence-upload-area.dragover {
    border-color: var(--admin-primary) !important;
    background-color: rgba(59, 130, 246, 0.1) !important;
}

.remove-btn:hover {
    opacity: 0.8;
}
</style>

<script>
// Evidence Upload Functionality
class EvidenceUploader {
    constructor() {
        this.maxFileSize = 2 * 1024 * 1024; // 2MB
        this.allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        this.currentFile = null;
        
        this.initializeElements();
        this.bindEvents();
    }
    
    initializeElements() {
        this.uploadArea = document.getElementById('evidenceUploadArea');
        this.fileInput = document.getElementById('evidenceFile');
        this.previewContainer = document.getElementById('previewContainer');
        this.previewImage = document.getElementById('previewImage');
        this.previewInfo = document.getElementById('previewInfo');
        this.previewFilename = document.getElementById('previewFilename');
        this.previewSize = document.getElementById('previewSize');
        this.removeBtn = document.getElementById('removeBtn');
        this.errorMessage = document.getElementById('errorMessage');
        this.uploadProgress = document.getElementById('uploadProgress');
        this.uploadProgressBar = document.getElementById('uploadProgressBar');
        this.base64Input = document.getElementById('evidenceBase64');
    }
    
    bindEvents() {
        // Click to upload
        this.uploadArea.addEventListener('click', () => {
            this.fileInput.click();
        });
        
        // File selection
        this.fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                this.handleFile(e.target.files[0]);
            }
        });
        
        // Drag and drop
        this.uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            this.uploadArea.classList.add('dragover');
        });
        
        this.uploadArea.addEventListener('dragleave', () => {
            this.uploadArea.classList.remove('dragover');
        });
        
        this.uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            this.uploadArea.classList.remove('dragover');
            
            if (e.dataTransfer.files.length > 0) {
                this.handleFile(e.dataTransfer.files[0]);
            }
        });
        
        // Remove button
        this.removeBtn.addEventListener('click', () => {
            this.removeFile();
        });
    }
    
    handleFile(file) {
        this.hideError();
        
        // Validate file type
        if (!this.allowedTypes.includes(file.type)) {
            this.showError('Please select a valid image file (PNG, JPG, or GIF)');
            return;
        }
        
        // Validate file size
        if (file.size > this.maxFileSize) {
            this.showError('File size must be less than 2MB');
            return;
        }
        
        this.currentFile = file;
        this.showProgress();
        this.processFile(file);
    }
    
    processFile(file) {
        const reader = new FileReader();
        
        reader.onload = (e) => {
            const base64Data = e.target.result;
            
            // Store base64 data
            this.base64Input.value = base64Data;
            
            // Show preview
            this.showPreview(file, base64Data);
            this.hideProgress();
        };
        
        reader.onerror = () => {
            this.showError('Error reading file. Please try again.');
            this.hideProgress();
        };
        
        // Simulate progress for better UX
        this.simulateProgress(() => {
            reader.readAsDataURL(file);
        });
    }
    
    showPreview(file, base64Data) {
        this.previewImage.src = base64Data;
        this.previewFilename.textContent = file.name;
        this.previewSize.textContent = this.formatFileSize(file.size);
        
        this.previewContainer.style.display = 'block';
        this.uploadArea.style.display = 'none';
    }
    
    removeFile() {
        this.currentFile = null;
        this.base64Input.value = '';
        this.fileInput.value = '';
        
        this.previewContainer.style.display = 'none';
        this.uploadArea.style.display = 'block';
        this.hideError();
    }
    
    showProgress() {
        this.uploadProgress.style.display = 'block';
        this.uploadProgressBar.style.width = '0%';
    }
    
    hideProgress() {
        this.uploadProgress.style.display = 'none';
    }
    
    simulateProgress(callback) {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 30;
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);
                setTimeout(callback, 200);
            }
            this.uploadProgressBar.style.width = progress + '%';
        }, 100);
    }
    
    showError(message) {
        this.errorMessage.textContent = message;
        this.errorMessage.style.display = 'block';
    }
    
    hideError() {
        this.errorMessage.style.display = 'none';
    }
    
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
}

// Initialize evidence uploader
let evidenceUploader;

// Character count for reason
document.getElementById('reason').addEventListener('input', function() {
    const charCount = this.value.length;
    document.getElementById('reasonCharCount').textContent = charCount;
    
    const charCountElement = document.getElementById('reasonCharCount');
    if (charCount > 900) {
        charCountElement.style.color = '#ef4444';
    } else {
        charCountElement.style.color = 'var(--text-secondary)';
    }
});

// Duration type toggle
document.querySelectorAll('input[name="duration_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const expirySection = document.getElementById('expiryDateSection');
        const expiryInput = document.getElementById('expiry_date');
        
        if (this.value === 'temporary') {
            expirySection.classList.remove('hidden');
            expiryInput.required = true;
        } else {
            expirySection.classList.add('hidden');
            expiryInput.required = false;
            expiryInput.value = '';
        }
    });
});

// Set expiry date helper function
function setExpiryDate(days) {
    const date = new Date();
    date.setDate(date.getDate() + days);
    const formattedDate = date.toISOString().split('T')[0];
    document.getElementById('expiry_date').value = formattedDate;
}

// User search functionality
function searchUsers() {
    const searchTerm = document.getElementById('userSearch').value.trim();
    if (searchTerm.length < 2) {
        alert('Please enter at least 2 characters to search');
        return;
    }

    // Show loading state
    const resultsDiv = document.getElementById('searchResults');
    const usersList = document.getElementById('usersList');
    
    resultsDiv.classList.remove('hidden');
    usersList.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin mr-2"></i>Searching...</div>';

    // Make AJAX request to search users
    fetch(`/admin/users/search?term=${encodeURIComponent(searchTerm)}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.users && data.users.length > 0) {
            usersList.innerHTML = data.users.map(user => `
                <div class="flex items-center justify-between p-3 rounded-lg hover:opacity-80 cursor-pointer transition-colors" 
                     style="border: 1px solid var(--border-color); background-color: var(--bg-secondary);"
                     onclick="selectUser(${user.userID}, '${user.username}', '${user.userEmail}')">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: var(--bg-primary);">
                            <i class="fas fa-user text-sm" style="color: var(--text-secondary);"></i>
                        </div>
                        <div class="ml-3">
                            <div class="font-medium" style="color: var(--text-primary);">${user.username}</div>
                            <div class="text-sm" style="color: var(--text-secondary);">${user.userEmail}</div>
                        </div>
                    </div>
                    <button type="button" class="text-sm hover:opacity-80" style="color: var(--admin-primary);">
                        Select
                    </button>
                </div>
            `).join('');
        } else {
            usersList.innerHTML = '<div class="text-center py-4" style="color: var(--text-secondary);">No users found matching your search.</div>';
        }
    })
    .catch(error => {
        console.error('Search error:', error);
        usersList.innerHTML = '<div class="text-center py-4" style="color: #ef4444;">Error searching users. Please try again.</div>';
    });
}

// Select user function
function selectUser(userId, username, email) {
    document.getElementById('selectedUserId').value = userId;
    document.getElementById('selectedUserDisplay').classList.remove('hidden');
    
    document.getElementById('selectedUserInfo').innerHTML = `
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: var(--bg-primary);">
                <i class="fas fa-user" style="color: var(--text-secondary);"></i>
            </div>
            <div class="ml-3">
                <div class="font-medium" style="color: var(--text-primary);">${username}</div>
                <div class="text-sm" style="color: var(--text-secondary);">${email}</div>
            </div>
        </div>
    `;
    
    // Hide search results
    document.getElementById('searchResults').classList.add('hidden');
    document.getElementById('userSearch').value = '';
}

// Form validation
document.getElementById('blacklistForm').addEventListener('submit', function(e) {
    const userId = document.getElementById('selectedUserId').value;
    const blacklistType = document.getElementById('blacklist_type').value;
    const reason = document.getElementById('reason').value.trim();
    
    if (!userId) {
        e.preventDefault();
        alert('Please select a user to blacklist.');
        return;
    }
    
    if (!blacklistType) {
        e.preventDefault();
        alert('Please select a blacklist type.');
        return;
    }
    
    if (!reason || reason.length < 20) {
        e.preventDefault();
        alert('Please provide a detailed reason (at least 20 characters).');
        return;
    }
    
    const durationType = document.querySelector('input[name="duration_type"]:checked').value;
    if (durationType === 'temporary') {
        const expiryDate = document.getElementById('expiry_date').value;
        if (!expiryDate) {
            e.preventDefault();
            alert('Please set an expiry date for temporary blacklist.');
            return;
        }
    }
    
    if (!confirm('Are you sure you want to add this user to the blacklist? This action will prevent them from submitting complaints.')) {
        e.preventDefault();
    }
});

// Reset form function
function resetForm() {
    if (confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
        document.getElementById('blacklistForm').reset();
        document.getElementById('selectedUserDisplay').classList.add('hidden');
        document.getElementById('expiryDateSection').classList.add('hidden');
        document.getElementById('searchResults').classList.add('hidden');
        document.getElementById('reasonCharCount').textContent = '0';
        
        // Reset evidence uploader
        if (evidenceUploader) {
            evidenceUploader.removeFile();
        }
    }
}

// Initialize everything when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Initialize character count
    const reason = document.getElementById('reason');
    if (reason.value) {
        document.getElementById('reasonCharCount').textContent = reason.value.length;
    }
    
    // Initialize evidence uploader
    evidenceUploader = new EvidenceUploader();
});

// Search on Enter key
document.getElementById('userSearch').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        searchUsers();
    }
});
</script>
@endsection