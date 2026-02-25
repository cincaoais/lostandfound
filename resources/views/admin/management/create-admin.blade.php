@extends('layouts.app1')

@section('title', 'Create New Admin Account')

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
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Create New Admin Account</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Add a new administrator to the system</p>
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

        <!-- Create Admin Form -->
        <div class="rounded-lg shadow-sm border overflow-hidden" style="background-color: var(--bg-secondary); border-color: var(--border-color);">
            <form method="POST" action="{{ route('admin.management.admin.store') }}">
                @csrf
                
                <!-- Basic Information Section -->
                <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Admin Information</h3>
                    <p class="mt-1 text-sm" style="color: var(--text-secondary);">Fill in the details for the new admin account</p>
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
                                   value="{{ old('adminName') }}"
                                   required
                                   placeholder="Enter full name"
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
                                   value="{{ old('adminEmail') }}"
                                   required
                                   placeholder="admin@example.com"
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('adminEmail') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('adminEmail')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs" style="color: var(--text-secondary);">This will be used for login</p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="adminPhoneNumber" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Phone Number <span style="color: #dc2626;">*</span>
                            </label>
                            <input type="tel" 
                                   id="adminPhoneNumber" 
                                   name="adminPhoneNumber" 
                                   value="{{ old('adminPhoneNumber') }}"
                                   required
                                   placeholder="+60123456789"
                                   class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('adminPhoneNumber') border-red-500 @enderror"
                                   style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                            @error('adminPhoneNumber')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div>
                            <label for="role" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Admin Role <span style="color: #dc2626;">*</span>
                            </label>
                            <select id="role" 
                                    name="role" 
                                    required
                                    class="form-input w-full px-3 py-2 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('role') border-red-500 @enderror"
                                    style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                                <option value="">Select Role</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs" style="color: var(--text-secondary);">Choose the appropriate access level</p>
                        </div>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="px-6 py-4 border-t" style="border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Security Settings</h3>
                    <p class="mt-1 text-sm" style="color: var(--text-secondary);">Set up login credentials for the new admin</p>
                </div>

                <div class="px-6 py-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Password <span style="color: #dc2626;">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password" 
                                       name="password"
                                       required
                                       placeholder="Enter secure password"
                                       class="form-input w-full px-3 py-2 pr-10 border rounded-md transition-colors focus:outline-none focus:ring-2 @error('password') border-red-500 @enderror"
                                       style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                                <button type="button" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center"
                                        onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="password-eye" style="color: var(--text-secondary);"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-sm" style="color: #dc2626;">{{ $message }}</p>
                            @enderror
                            <div class="mt-1">
                                <div id="password-strength" class="text-xs" style="color: var(--text-secondary);">
                                    Minimum 8 characters required
                                </div>
                                <div class="mt-1 w-full rounded-full h-1" style="background-color: var(--border-color);">
                                    <div id="password-strength-bar" class="h-1 rounded-full transition-all duration-300" style="width: 0%; background-color: #dc2626;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                Confirm Password <span style="color: #dc2626;">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation"
                                       required
                                       placeholder="Repeat password"
                                       class="form-input w-full px-3 py-2 pr-10 border rounded-md transition-colors focus:outline-none focus:ring-2"
                                       style="border-color: var(--border-color); background-color: var(--bg-secondary); color: var(--text-primary); --tw-ring-color: var(--admin-primary);">
                                <button type="button" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center"
                                        onclick="togglePassword('password_confirmation')">
                                    <i class="fas fa-eye" id="password_confirmation-eye" style="color: var(--text-secondary);"></i>
                                </button>
                            </div>
                            <div id="password-match" class="mt-1 text-xs"></div>
                        </div>
                    </div>
                </div>

                <!-- Permissions Preview -->
                <div class="px-6 py-4 border-t" style="border-color: var(--border-color);">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Role Permissions Preview</h3>
                    <div id="role-permissions" class="mt-3 text-sm" style="color: var(--text-secondary);">
                        <p>Select a role to see permissions</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 border-t" style="border-color: var(--border-color); background-color: var(--bg-primary);">
                    <div class="flex justify-between items-center">
                        <div class="text-sm" style="color: var(--text-secondary);">
                            <i class="fas fa-shield-alt mr-1"></i>
                            The new admin will receive login credentials via email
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
                                <i class="fas fa-user-plus mr-2"></i>
                                Create Admin Account
                            </button>
                        </div>
                    </div>
                </div>
            </form>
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

/* Password strength colors */
.strength-very-weak { background-color: #dc2626 !important; }
.strength-weak { background-color: #ea580c !important; }
.strength-medium { background-color: #eab308 !important; }
.strength-strong { background-color: #3b82f6 !important; }
.strength-very-strong { background-color: #10b981 !important; }

/* Hover effects for buttons */
button:hover, a:hover {
    transition: all 0.2s ease;
}

/* Icon hover states */
.fas:hover {
    transition: color 0.2s ease;
}

/* Input error states */
.border-red-500 {
    border-color: #dc2626 !important;
}

/* Form spacing and typography */
.form-input::placeholder {
    color: var(--text-secondary);
    opacity: 0.7;
}

[data-theme="dark"] .form-input::placeholder {
    opacity: 0.6;
}

/* Role permissions styling */
#role-permissions ul {
    list-style: none;
    padding-left: 0;
}

#role-permissions li {
    margin-bottom: 0.25rem;
    padding-left: 1rem;
}
</style>

<script>
    // Password visibility toggle
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const eye = document.getElementById(fieldId + '-eye');
        
        if (field.type === 'password') {
            field.type = 'text';
            eye.className = 'fas fa-eye-slash';
        } else {
            field.type = 'password';
            eye.className = 'fas fa-eye';
        }
    }

    // Password strength checker
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('password-strength-bar');
        const strengthText = document.getElementById('password-strength');
        
        let strength = 0;
        let strengthLabel = 'Very Weak';
        let strengthClass = 'strength-very-weak';
        
        // Check length
        if (password.length >= 8) strength += 20;
        if (password.length >= 12) strength += 10;
        
        // Check for lowercase
        if (/[a-z]/.test(password)) strength += 15;
        
        // Check for uppercase
        if (/[A-Z]/.test(password)) strength += 15;
        
        // Check for numbers
        if (/\d/.test(password)) strength += 15;
        
        // Check for special characters
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 25;
        
        if (strength < 30) {
            strengthLabel = 'Very Weak';
            strengthClass = 'strength-very-weak';
        } else if (strength < 50) {
            strengthLabel = 'Weak';
            strengthClass = 'strength-weak';
        } else if (strength < 70) {
            strengthLabel = 'Medium';
            strengthClass = 'strength-medium';
        } else if (strength < 90) {
            strengthLabel = 'Strong';
            strengthClass = 'strength-strong';
        } else {
            strengthLabel = 'Very Strong';
            strengthClass = 'strength-very-strong';
        }
        
        strengthBar.style.width = strength + '%';
        strengthBar.className = 'h-1 rounded-full transition-all duration-300 ' + strengthClass;
        strengthText.textContent = 'Password Strength: ' + strengthLabel;
    });

    // Password confirmation checker
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmation = this.value;
        const matchDiv = document.getElementById('password-match');
        
        if (confirmation.length === 0) {
            matchDiv.textContent = '';
            return;
        }
        
        if (password === confirmation) {
            matchDiv.textContent = '✓ Passwords match';
            matchDiv.style.color = '#10b981';
        } else {
            matchDiv.textContent = '✗ Passwords do not match';
            matchDiv.style.color = '#dc2626';
        }
    });

    // Role permissions preview
    document.getElementById('role').addEventListener('change', function() {
        const role = this.value;
        const permissionsDiv = document.getElementById('role-permissions');
        
        const permissions = {
            'Super Admin': [
                '✓ Full system access',
                '✓ Manage all users and admins',
                '✓ System configuration',
                '✓ Audit logs and reports',
                '✓ Emergency notifications',
                '✓ All claim verification features'
            ],
            'admin': [
                '✓ User management',
                '✓ Claim verification',
                '✓ Item management',
                '✓ Report generation',
                '✓ Notification management',
                '⨯ Cannot manage other admins'
            ],
            'Moderator': [
                '✓ Basic user support',
                '✓ Item review and approval',
                '✓ Basic claim processing',
                '⨯ Limited user management',
                '⨯ Cannot manage admins',
                '⨯ Limited system access'
            ]
        };
        
        if (permissions[role]) {
            permissionsDiv.innerHTML = '<ul class="space-y-1">' + 
                permissions[role].map(perm => `<li>${perm}</li>`).join('') + 
                '</ul>';
        } else {
            permissionsDiv.innerHTML = '<p>Select a role to see permissions</p>';
        }
    });
</script>
@endsection