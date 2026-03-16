@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('title', 'Submit Complaint - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-breadcrumb :items="[['label' => 'Submit a Complaint', 'url' => '']]" />

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Submit a Complaint</h1>
            <p class="text-gray-600 dark:text-gray-300">Please fill out the following form with your complaint. We will review your request and follow up with you as soon as possible.</p>
        </div>

        <!-- One Complaint Policy Notice -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-8">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400 mt-0.5"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">One Complaint Policy</h3>
                    <div class="mt-2 text-sm text-blue-700 dark:text-blue-400">
                        <p>You can only have one active complaint at a time. Once your complaint is resolved or closed, you'll be able to submit new complaints. This policy helps us provide better service and prevents system abuse.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Complaint Form -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            @if($errors->any())
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                        <h3 class="text-red-800 dark:text-red-300 font-medium">Please correct the following errors:</h3>
                    </div>
                    <ul class="list-disc list-inside text-red-700 dark:text-red-400 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                        <span class="text-red-800 dark:text-red-300">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-green-800 dark:text-green-300">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <form action="{{ route('complaints.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- User Information Display -->
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                    <h3 class="font-medium text-gray-900 dark:text-white mb-2">Your Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Name:</span>
                            <span class="font-medium text-gray-900 dark:text-white ml-2">{{ Auth::user()->username }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-300">Email:</span>
                            <span class="font-medium text-gray-900 dark:text-white ml-2">{{ Auth::user()->userEmail }}</span>
                        </div>
                    </div>
                </div>

                <!-- Reason for Complaint -->
                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-list-ul mr-1"></i>Reason for Complaint
                    </label>
                    <select id="reason" name="reason" required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Select a reason...</option>
                        <option value="service" {{ old('reason') == 'service' ? 'selected' : '' }}>Poor Service</option>
                        <option value="lost_item" {{ old('reason') == 'lost_item' ? 'selected' : '' }}>Lost Item Related</option>
                        <option value="found_item" {{ old('reason') == 'found_item' ? 'selected' : '' }}>Found Item Related</option>
                        <option value="system" {{ old('reason') == 'system' ? 'selected' : '' }}>System/Technical Issue</option>
                        <option value="other" {{ old('reason') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <!-- Subject -->
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-heading mr-1"></i>Subject
                    </label>
                    <input type="text" id="subject" name="subject" required maxlength="100"
                           value="{{ old('subject') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Brief summary of your complaint">
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maximum 100 characters</div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        <i class="fas fa-file-alt mr-1"></i>Please provide details
                    </label>
                    <textarea id="description" name="description" required rows="6" maxlength="500"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                              placeholder="Please describe your complaint in detail. Include any relevant information that might help us understand and resolve your issue.">{{ old('description') }}</textarea>
                    <div class="mt-1 flex justify-between">
                        <div class="text-xs text-gray-500 dark:text-gray-400">Maximum 500 characters</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            <span id="charCount">0</span>/500
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                    <h4 class="font-medium text-yellow-900 dark:text-yellow-300 mb-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Before You Submit
                    </h4>
                    <ul class="text-sm text-yellow-800 dark:text-yellow-300 space-y-1">
                        <li>• You can only submit one complaint at a time</li>
                        <li>• Wait for your current complaint to be resolved before submitting another</li>
                        <li>• Provide as much detail as possible to help us resolve your issue quickly</li>
                        <li>• We aim to respond to all complaints within 48 hours</li>
                        <li>• Be respectful and professional in your language</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button type="button" onclick="resetForm()"
                            class="flex-1 flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        <i class="fas fa-undo mr-2"></i>Reset
                    </button>
                    <button type="submit" 
                            class="flex-1 flex items-center justify-center px-6 py-3 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Complaint
                    </button>
                </div>
            </form>
        </div>

        <!-- Check Your Current Complaints -->
        <div class="mt-8 text-center">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="font-medium text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-history text-blue-600 mr-2"></i>
                    Check Your Complaint Status
                </h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">Want to check if you already have an active complaint or view your complaint history?</p>
                <a href="{{ route('complaints.user.history') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-list mr-2"></i>
                    View My Complaints
                </a>
            </div>
        </div>

        <!-- Additional Help -->
        <div class="mt-8 text-center">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="font-medium text-gray-900 dark:text-white mb-2">Need Immediate Assistance?</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">For urgent matters, you can also contact us directly:</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                        <span class="text-gray-700 dark:text-gray-200">lostandfoundsystem040@gmail.com</span>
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
// Character count for description
document.getElementById('description').addEventListener('input', function() {
    const charCount = this.value.length;
    document.getElementById('charCount').textContent = charCount;
    
    // Change color based on character count
    const charCountElement = document.getElementById('charCount');
    if (charCount > 450) {
        charCountElement.classList.add('text-red-600');
        charCountElement.classList.remove('text-gray-500');
    } else {
        charCountElement.classList.add('text-gray-500');
        charCountElement.classList.remove('text-red-600');
    }
});

// Reset form function
function resetForm() {
    if (confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
        // Get the form element
        const form = document.querySelector('form');
        
        // Reset the form using standard method
        form.reset();
        
        // Manually clear all input and textarea fields (this handles Laravel's old() values)
        const subject = document.getElementById('subject');
        const description = document.getElementById('description');
        const reason = document.getElementById('reason');
        
        // Clear values manually
        if (subject) subject.value = '';
        if (description) description.value = '';
        if (reason) reason.selectedIndex = 0; // Reset to first option
        
        // Reset character count
        const charCountElement = document.getElementById('charCount');
        if (charCountElement) {
            charCountElement.textContent = '0';
            charCountElement.classList.add('text-gray-500');
            charCountElement.classList.remove('text-red-600');
        }
        
        // Reset any validation styling
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.classList.remove('border-red-500', 'border-green-500');
            input.classList.add('border-gray-300');
        });
        
        // Focus on the first field
        if (reason) reason.focus();
        
        // Show success message
        const successMessage = document.createElement('div');
        successMessage.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transition-all duration-300';
        successMessage.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Form reset successfully!';
        document.body.appendChild(successMessage);
        
        // Remove success message after 3 seconds
        setTimeout(() => {
            successMessage.classList.add('transform', 'translate-x-full');
            setTimeout(() => {
                if (successMessage.parentNode) {
                    successMessage.remove();
                }
            }, 300);
        }, 3000);
    }
}

// Form validation with one-complaint check
document.querySelector('form').addEventListener('submit', function(e) {
    const subject = document.getElementById('subject').value.trim();
    const description = document.getElementById('description').value.trim();
    const reason = document.getElementById('reason').value;
    
    if (!subject || !description || !reason) {
        e.preventDefault();
        alert('Please fill in all required fields.');
        return;
    }
    
    if (subject.length > 100) {
        e.preventDefault();
        alert('Subject must be 100 characters or less.');
        return;
    }
    
    if (description.length > 500) {
        e.preventDefault();
        alert('Description must be 500 characters or less.');
        return;
    }
    
    if (description.length < 20) {
        e.preventDefault();
        alert('Please provide more details (at least 20 characters).');
        return;
    }
    
    // Show submission loading state
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
    submitBtn.disabled = true;
    
    // Re-enable button after 5 seconds (in case of errors)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Initialize character count on page load
document.addEventListener('DOMContentLoaded', function() {
    const description = document.getElementById('description');
    if (description.value) {
        document.getElementById('charCount').textContent = description.value.length;
    }
});

// Real-time validation feedback
document.getElementById('subject').addEventListener('input', function() {
    const length = this.value.length;
    if (length > 100) {
        this.classList.add('border-red-500');
        this.classList.remove('border-gray-300');
    } else {
        this.classList.add('border-gray-300');
        this.classList.remove('border-red-500');
    }
});

document.getElementById('description').addEventListener('input', function() {
    const length = this.value.length;
    if (length > 500) {
        this.classList.add('border-red-500');
        this.classList.remove('border-gray-300');
    } else if (length >= 20) {
        this.classList.add('border-green-500');
        this.classList.remove('border-gray-300', 'border-red-500');
    } else {
        this.classList.add('border-gray-300');
        this.classList.remove('border-red-500', 'border-green-500');
    }
});
</script>
@endsection