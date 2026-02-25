@extends('layouts.app1')

@section('title', 'Edit Your Profile')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center">
                <a href="{{ route('admin.management.index') }}" 
                   class="mr-4 transition-colors hover:opacity-75"
                   style="color: var(--text-secondary);">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Edit Your Profile</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Update your personal information and security settings</p>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="mb-6 border rounded-md px-4 py-3" style="background-color: #f0fdf4; border-color: #bbf7d0; color: #15803d;">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 border rounded-md px-4 py-3" style="background-color: #fef2f2; border-color: #fecaca; color: #dc2626;">
            <div class="flex items-center mb-2">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-medium">Please correct the following errors:</span>
            </div>
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Profile Form -->
        <div class="rounded-lg shadow-sm border overflow-hidden" style="background-color: var(--bg-secondary); border-color: var(--border-color);">
            <form method="POST" action="{{ route('admin.management.admin.update-current') }}">
                @csrf
                @method('PUT')
                
                <!-- Basic Information Section -->
                <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Basic Information</h3>
                    <p class="mt-1 text-sm" style="color: var(--text-secondary);">Update your basic profile information</p>
                </div>

                <div class="px-6 py-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Admin Name -->
                        <div>
                            <label for="adminName" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Full Name <span style="color: #dc2626;">*</span>
                            </label>
                            <input type="text" 
                                   id="adminName" 
                                   name="adminName" 
                                   value="{{ old('adminName', $admin->adminName) }}"
                                   required
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('adminName') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('adminName')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Admin Email -->
                        <div>
                            <label for="adminEmail" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Email Address <span style="color: #dc2626;">*</span>
                            </label>
                            <input type="email" 
                                   id="adminEmail" 
                                   name="adminEmail" 
                                   value="{{ old('adminEmail', $admin->adminEmail) }}"
                                   required
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('adminEmail') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('adminEmail')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="adminPhoneNumber" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Phone Number <span style="color: #dc2626;">*</span>
                            </label>
                            <input type="tel" 
                                   id="adminPhoneNumber" 
                                   name="adminPhoneNumber" 
                                   value="{{ old('adminPhoneNumber', $admin->adminPhoneNumber) }}"
                                   required
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('adminPhoneNumber') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('adminPhoneNumber')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role (Read-only) -->
                        <div>
                            <label for="role" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Role
                            </label>
                            <input type="text" 
                                   id="role" 
                                   value="{{ $admin->role ?? 'Admin' }}"
                                   readonly
                                   class="form-input w-full px-3 py-2 border rounded-md cursor-not-allowed"
                                   style="border-color: var(--border-color); background-color: var(--bg-primary); color: var(--text-secondary);">
                            <p class="mt-1 text-xs" style="color: var(--text-secondary);">Your role cannot be changed</p>
                        </div>
                    </div>
                </div>

                <!-- Password Change Section -->
                <div class="px-6 py-4 border-t" style="border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Change Password</h3>
                    <p class="mt-1 text-sm" style="color: var(--text-secondary);">Leave blank if you don't want to change your password</p>
                </div>

                <div class="px-6 py-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Current Password
                            </label>
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password"
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('current_password') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('current_password')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs" style="color: var(--text-secondary);">Required only if changing password</p>
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                New Password
                            </label>
                            <input type="password" 
                                   id="new_password" 
                                   name="new_password"
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('new_password') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('new_password')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs" style="color: var(--text-secondary);">Minimum 8 characters</p>
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Confirm New Password
                            </label>
                            <input type="password" 
                                   id="new_password_confirmation" 
                                   name="new_password_confirmation"
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            <p class="mt-1 text-xs" style="color: var(--text-secondary);">Repeat your new password</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 border-t" style="border-color: var(--border-color); background-color: var(--bg-primary);">
                    <div class="flex justify-between items-center">
                        <div class="text-sm" style="color: var(--text-secondary);">
                            <i class="fas fa-info-circle mr-1"></i>
                            All changes will be logged for security purposes
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.management.index') }}" 
                               class="px-4 py-2 rounded-md transition-colors border"
                               style="background-color: var(--bg-primary); color: var(--text-secondary); border-color: var(--border-color);"
                               onmouseover="this.style.backgroundColor='var(--border-color)'" 
                               onmouseout="this.style.backgroundColor='var(--bg-primary)'">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="text-white px-6 py-2 rounded-md transition-colors flex items-center"
                                    style="background-color: var(--admin-primary);"
                                    onmouseover="this.style.opacity='0.9'" 
                                    onmouseout="this.style.opacity='1'">
                                <i class="fas fa-save mr-2"></i>
                                Update Profile
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Account Information -->
        <div class="mt-6 border rounded-md p-4" style="background-color: #eff6ff; border-color: #bfdbfe;">
            <div class="flex items-start">
                <i class="fas fa-info-circle mr-3 mt-0.5" style="color: #3b82f6;"></i>
                <div>
                    <h4 class="text-sm font-medium mb-1" style="color: #1e40af;">Account Information</h4>
                    <ul class="text-sm space-y-1" style="color: #1d4ed8;">
                        <li><strong>Admin ID:</strong> {{ $admin->adminID }}</li>
                        <li><strong>Account Created:</strong> {{ $admin->created_at ? $admin->created_at->format('M d, Y H:i') : 'N/A' }}</li>
                        <li><strong>Last Updated:</strong> {{ $admin->updated_at ? $admin->updated_at->format('M d, Y H:i') : 'N/A' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Form input focus states using CSS variables */
.form-input:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

[data-theme="dark"] .form-input:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

/* Form styling improvements */
.form-input::placeholder {
    color: var(--text-secondary);
    opacity: 0.7;
}

[data-theme="dark"] .form-input::placeholder {
    opacity: 0.6;
}

/* Input error states */
.border-red-500 {
    border-color: #dc2626 !important;
}

/* Button hover effects */
button:hover, a:hover {
    transition: all 0.2s ease;
}

/* Read-only input styling */
.form-input[readonly] {
    opacity: 0.7;
}

/* Account information panel - theme adaptable */
[data-theme="dark"] .mt-6.border {
    background-color: #1e3a8a !important;
    border-color: #3b82f6 !important;
}

[data-theme="dark"] .mt-6.border .fas.fa-info-circle {
    color: #60a5fa !important;
}

[data-theme="dark"] .mt-6.border h4 {
    color: #dbeafe !important;
}

[data-theme="dark"] .mt-6.border ul {
    color: #bfdbfe !important;
}

/* Enhanced form styling */
.grid.gap-6 > div {
    transition: all 0.2s ease;
}

/* Focus within enhancement */
.grid.gap-6 > div:focus-within {
    transform: translateY(-1px);
}

/* Label styling */
label {
    transition: color 0.2s ease;
}

/* Required asterisk styling */
span[style*="color: #dc2626"] {
    font-weight: bold;
}

/* Help text styling */
p.text-xs {
    transition: color 0.2s ease;
}

/* Section headers */
h3.text-lg {
    position: relative;
}

h3.text-lg::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 30px;
    height: 2px;
    background-color: var(--admin-primary);
    border-radius: 1px;
}

/* Form section transitions */
.px-6.py-4,
.px-6.py-6 {
    transition: background-color 0.3s ease;
}

/* Enhanced error message styling */
p[style*="color: #dc2626"] {
    background-color: rgba(220, 38, 38, 0.1);
    border-left: 3px solid #dc2626;
    padding: 4px 8px;
    border-radius: 4px;
    margin-top: 4px;
}

[data-theme="dark"] p[style*="color: #dc2626"] {
    background-color: rgba(220, 38, 38, 0.2);
}
</style>

<script>
    // Add some client-side validation
    document.getElementById('new_password').addEventListener('input', function() {
        const newPassword = this.value;
        const currentPassword = document.getElementById('current_password');
        
        if (newPassword.length > 0) {
            currentPassword.setAttribute('required', 'required');
            const label = currentPassword.parentElement.querySelector('label');
            if (label && !label.innerHTML.includes('*')) {
                label.innerHTML = label.innerHTML.replace('Current Password', 'Current Password <span style="color: #dc2626;">*</span>');
            }
        } else {
            currentPassword.removeAttribute('required');
            const label = currentPassword.parentElement.querySelector('label');
            if (label) {
                label.innerHTML = 'Current Password';
            }
        }
    });

    // Password confirmation validation
    document.getElementById('new_password_confirmation').addEventListener('input', function() {
        const newPassword = document.getElementById('new_password').value;
        const confirmation = this.value;
        
        if (confirmation.length === 0) return;
        
        if (newPassword === confirmation) {
            this.style.borderColor = '#10b981';
        } else {
            this.style.borderColor = '#dc2626';
        }
    });

    // Enhanced form validation feedback
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.style.borderColor = '#dc2626';
            } else if (this.value.trim()) {
                this.style.borderColor = 'var(--border-color)';
            }
        });
        
        input.addEventListener('focus', function() {
            this.style.borderColor = 'var(--admin-primary)';
        });
    });

    // Form submission enhancement
    document.querySelector('form').addEventListener('submit', function() {
        const submitButton = this.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
        submitButton.disabled = true;
        
        // Re-enable button after 5 seconds to prevent permanent disable on error
        setTimeout(() => {
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        }, 5000);
    });
</script>
@endsection