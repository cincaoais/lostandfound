<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password</title>
    <!-- Add this to the <head> section of your reset.blade.php, right after the title tag -->
<meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 for success popup -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="reset-container">
    <div class="reset-background">
        <div class="success-elements">
            <div class="success-item item-1">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="success-item item-2">
                <i class="fas fa-lock"></i>
            </div>
            <div class="success-item item-3">
                <i class="fas fa-key"></i>
            </div>
            <div class="success-item item-4">
                <i class="fas fa-shield-alt"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <div class="reset-card">
                    <div class="card-header-custom">
                        <div class="success-icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <h3 class="success-title">{{ __('Set New Password') }}</h3>
                        <p class="success-subtitle">Create a strong, secure password</p>
                    </div>

                    <div class="card-body-custom">
                        <!-- Success Message -->
                        <div class="verification-success">
                            <div class="success-badge">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="success-content">
                                <h6 class="success-message-title">Identity Verified!</h6>
                                <p class="success-message-text">You can now set a new password for your Lost & Found account.</p>
                            </div>
                        </div>

                        <!-- Display validation errors if any -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <div class="error-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="error-content">
                                    <h6 class="error-title">Please correct the following errors:</h6>
                                    <ul class="error-list">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}" class="reset-form" id="resetPasswordForm">
                            @csrf
                            
                            <!-- Hidden Fields -->
                            <input type="hidden" name="token" value="{{ $token }}">
                            <input type="hidden" name="email" value="{{ $email }}">
                            
                            <!-- New Password -->
                            <div class="form-group-custom">
                                <label for="password" class="form-label-custom">{{ __('New Password') }}</label>
                                <div class="input-wrapper">
                                    <div class="input-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <input id="password" type="password" 
                                           class="form-control-custom @error('password') is-invalid @enderror" 
                                           name="password" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Enter new password"
                                           minlength="8">
                                    <div class="password-toggle" onclick="togglePassword('password')">
                                        <i class="fas fa-eye" id="password-toggle-icon"></i>
                                    </div>
                                    @error('password')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-group-custom">
                                <label for="password_confirmation" class="form-label-custom">{{ __('Confirm New Password') }}</label>
                                <div class="input-wrapper">
                                    <div class="input-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <input id="password_confirmation" type="password" 
                                           class="form-control-custom @error('password_confirmation') is-invalid @enderror" 
                                           name="password_confirmation" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Confirm new password"
                                           minlength="8">
                                    <div class="password-toggle" onclick="togglePassword('password_confirmation')">
                                        <i class="fas fa-eye" id="password_confirmation-toggle-icon"></i>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Match Indicator -->
                            <div class="password-match-indicator" id="passwordMatchIndicator" style="display: none;">
                                <div class="match-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="match-text">
                                    <span id="matchText">Passwords match!</span>
                                </div>
                            </div>

                            <!-- Password Requirements -->
                            <div class="password-requirements">
                                <div class="requirements-icon">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div class="requirements-content">
                                    <h6 class="requirements-title">Password Requirements:</h6>
                                    <ul class="requirements-list">
                                        <li class="requirement-item" id="length-req">
                                            <i class="fas fa-circle requirement-icon"></i>
                                            <span>At least 8 characters long</span>
                                        </li>
                                        <li class="requirement-item" id="match-req">
                                            <i class="fas fa-circle requirement-icon"></i>
                                            <span>Must be confirmed by retyping</span>
                                        </li>
                                        <li class="requirement-item" id="strength-req">
                                            <i class="fas fa-circle requirement-icon"></i>
                                            <span>Use a mix of letters, numbers, and symbols</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Reset Password Button -->
                            <div class="form-group-custom">
                                <button type="submit" class="btn-primary-custom" id="updatePasswordBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-save"></i>
                                        {{ __('Update Password') }}
                                    </span>
                                    <div class="btn-shine"></div>
                                </button>
                            </div>

                            <!-- Navigation -->
                            <div class="navigation-section">
                                <div class="divider">
                                    <span class="divider-text">Need to cancel?</span>
                                </div>
                                <a href="{{ route('password.cancel') }}" class="btn-outline-custom">
                                    <i class="fas fa-times"></i>
                                    Cancel Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Reset and base styles */
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.reset-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

/* Background with success theme */
.reset-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
    z-index: -1;
}

.success-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.success-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 2rem;
    animation: successFloat 25s infinite linear;
}

.success-item.item-1 {
    top: 15%;
    left: 10%;
    animation-delay: 0s;
}

.success-item.item-2 {
    top: 25%;
    right: 15%;
    animation-delay: -6s;
}

.success-item.item-3 {
    bottom: 20%;
    left: 20%;
    animation-delay: -12s;
}

.success-item.item-4 {
    bottom: 30%;
    right: 10%;
    animation-delay: -18s;
}

@keyframes successFloat {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.1;
    }
    50% {
        transform: translateY(-30px) rotate(180deg);
        opacity: 0.3;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.1;
    }
}

/* Card design */
.reset-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    max-width: 420px;
    margin: 2rem auto;
}

.reset-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header design */
.card-header-custom {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    text-align: center;
    padding: 1.5rem;
    position: relative;
}

.success-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    color: rgba(255, 255, 255, 0.9);
}

.success-title {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.success-subtitle {
    font-size: 0.85rem;
    opacity: 0.8;
    margin: 0;
    font-weight: 300;
}

/* Body styles */
.card-body-custom {
    padding: 1.5rem;
}

.form-group-custom {
    margin-bottom: 1.5rem;
}

.form-label-custom {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #10b981;
    z-index: 2;
    transition: color 0.3s ease;
}

.form-control-custom {
    width: 100%;
    padding: 1rem 3.5rem 1rem 3rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    background: #f9fafb;
    transition: all 0.3s ease;
    outline: none;
}

.form-control-custom:focus {
    border-color: #10b981;
    background: white;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}

.form-control-custom:focus + .input-icon {
    color: #10b981;
}

.form-control-custom.is-invalid {
    border-color: #ef4444;
}

/* Password toggle eye icon */
.password-toggle {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    cursor: pointer;
    z-index: 3;
    transition: color 0.3s ease;
    font-size: 1.1rem;
}

.password-toggle:hover {
    color: #10b981;
}

.password-toggle.active {
    color: #10b981;
}

.error-message {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Error Alert */
.alert-danger {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border: 1px solid #f87171;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.error-icon {
    font-size: 1.5rem;
    color: #dc2626;
    flex-shrink: 0;
    margin-top: 0.25rem;
}

.error-content {
    flex: 1;
}

.error-title {
    color: #dc2626;
    font-weight: 600;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.error-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.error-list li {
    color: #7f1d1d;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.error-list li:before {
    content: '•';
    color: #dc2626;
    font-weight: bold;
}

/* Password Match Indicator */
.password-match-indicator {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    border: 1px solid #4ade80;
    border-radius: 8px;
    padding: 0.75rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.password-match-indicator.no-match {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border-color: #f87171;
}

.match-icon {
    font-size: 1.2rem;
    color: #16a34a;
    flex-shrink: 0;
}

.password-match-indicator.no-match .match-icon {
    color: #dc2626;
}

.match-text {
    color: #166534;
    font-size: 0.85rem;
    font-weight: 500;
}

.password-match-indicator.no-match .match-text {
    color: #7f1d1d;
}

/* Verification success */
.verification-success {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    border: 1px solid #4ade80;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.success-badge {
    font-size: 2rem;
    color: #16a34a;
    flex-shrink: 0;
}

.success-content {
    flex: 1;
}

.success-message-title {
    color: #16a34a;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1rem;
}

.success-message-text {
    color: #166534;
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.4;
}

/* Password requirements */
.password-requirements {
    background: rgba(16, 185, 129, 0.05);
    border: 1px solid rgba(16, 185, 129, 0.1);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.requirements-icon {
    font-size: 1.5rem;
    color: #10b981;
    flex-shrink: 0;
    margin-top: 0.25rem;
}

.requirements-content {
    flex: 1;
}

.requirements-title {
    color: #10b981;
    font-weight: 600;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.requirements-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.requirement-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
    color: #047857;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.requirement-item:last-child {
    margin-bottom: 0;
}

.requirement-icon {
    color: #6b7280;
    font-size: 0.6rem;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.requirement-item.valid .requirement-icon {
    color: #10b981;
    transform: scale(1.2);
}

.requirement-item.valid .requirement-icon:before {
    content: '\f058';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
}

/* Primary button */
.btn-primary-custom {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(16, 185, 129, 0.3);
}

.btn-primary-custom:active {
    transform: translateY(0);
}

.btn-primary-custom:disabled {
    background: #9ca3af;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.btn-text {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-primary-custom:hover .btn-shine {
    left: 100%;
}

/* Outline button */
.btn-outline-custom {
    width: 100%;
    padding: 1rem;
    border: 2px solid #6b7280;
    border-radius: 12px;
    background: transparent;
    color: #6b7280;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-outline-custom:hover {
    background: #6b7280;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(107, 114, 128, 0.2);
}

/* Navigation */
.navigation-section {
    border-top: 1px solid #e5e7eb;
    padding-top: 1.5rem;
}

/* Divider */
.divider {
    position: relative;
    text-align: center;
    margin: 2rem 0;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(to right, transparent, #e5e7eb, transparent);
}

.divider-text {
    background: rgba(255, 255, 255, 0.95);
    padding: 0 1rem;
    color: #6b7280;
    font-size: 0.9rem;
    position: relative;
    z-index: 1;
}

/* Loading state */
.btn-primary-custom.loading {
    pointer-events: none;
    opacity: 0.7;
}

.btn-primary-custom.loading .btn-text {
    opacity: 0.5;
}

.btn-primary-custom.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Responsive design */
@media (max-width: 768px) {
    .card-header-custom {
        padding: 1.25rem;
    }
    
    .card-body-custom {
        padding: 1.25rem;
    }
    
    .success-title {
        font-size: 1.3rem;
    }
    
    .success-icon {
        font-size: 2rem;
    }
    
    .verification-success, .password-requirements, .alert-danger {
        flex-direction: column;
        text-align: center;
    }
    
    .success-badge, .requirements-icon, .error-icon {
        margin-top: 0;
    }
    
    .requirements-list {
        text-align: left;
    }
    
    .requirement-item {
        justify-content: flex-start;
    }
}

@media (max-width: 480px) {
    .reset-card {
        margin: 1rem;
        border-radius: 16px;
    }
    
    .card-header-custom {
        padding: 1rem;
    }
    
    .card-body-custom {
        padding: 1rem;
    }
    
    .form-control-custom {
        font-size: 16px;
    }
    
    .password-requirements {
        padding: 1rem;
    }
    
    .verification-success {
        padding: 1rem;
    }
}
</style>

<script>
function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const toggleIcon = document.getElementById(fieldId + '-toggle-icon');
    const toggleButton = toggleIcon.parentElement;
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
        toggleButton.classList.add('active');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
        toggleButton.classList.remove('active');
    }
}

// Password validation and form submission with AJAX
document.addEventListener('DOMContentLoaded', function() {
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('password_confirmation');
    const matchIndicator = document.getElementById('passwordMatchIndicator');
    const matchText = document.getElementById('matchText');
    const submitBtn = document.getElementById('updatePasswordBtn');
    const form = document.getElementById('resetPasswordForm');
    
    // Requirement elements
    const lengthReq = document.getElementById('length-req');
    const matchReq = document.getElementById('match-req');
    const strengthReq = document.getElementById('strength-req');
    
    function checkPasswordRequirements() {
        const password = passwordField.value;
        const confirmPassword = confirmPasswordField.value;
        
        // Check length requirement
        if (password.length >= 8) {
            lengthReq.classList.add('valid');
        } else {
            lengthReq.classList.remove('valid');
        }
        
        // Check strength requirement
        const hasLetter = /[a-zA-Z]/.test(password);
        const hasNumber = /\d/.test(password);
        const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
        
        if (hasLetter && (hasNumber || hasSpecial)) {
            strengthReq.classList.add('valid');
        } else {
            strengthReq.classList.remove('valid');
        }
        
        // Check match requirement
        if (password && confirmPassword) {
            if (password === confirmPassword) {
                matchReq.classList.add('valid');
                showMatchIndicator(true);
            } else {
                matchReq.classList.remove('valid');
                showMatchIndicator(false);
            }
        } else {
            matchReq.classList.remove('valid');
            hideMatchIndicator();
        }
        
        // Update submit button state
        updateSubmitButton();
    }
    
    function showMatchIndicator(isMatch) {
        matchIndicator.style.display = 'flex';
        if (isMatch) {
            matchIndicator.classList.remove('no-match');
            matchText.textContent = 'Passwords match!';
            matchIndicator.querySelector('.match-icon i').className = 'fas fa-check-circle';
        } else {
            matchIndicator.classList.add('no-match');
            matchText.textContent = 'Passwords do not match';
            matchIndicator.querySelector('.match-icon i').className = 'fas fa-times-circle';
        }
    }
    
    function hideMatchIndicator() {
        matchIndicator.style.display = 'none';
    }
    
    function updateSubmitButton() {
        const password = passwordField.value;
        const confirmPassword = confirmPasswordField.value;
        const isValid = password.length >= 8 && password === confirmPassword && password && confirmPassword;
        
        submitBtn.disabled = !isValid;
    }
    
    // Event listeners
    passwordField.addEventListener('input', checkPasswordRequirements);
    confirmPasswordField.addEventListener('input', checkPasswordRequirements);
    
    // AJAX Form submission with success popup
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const password = passwordField.value;
        const confirmPassword = confirmPasswordField.value;
        
        // Client-side validation
        if (password !== confirmPassword) {
            showMatchIndicator(false);
            confirmPasswordField.focus();
            return false;
        }
        
        if (password.length < 8) {
            passwordField.focus();
            return false;
        }
        
        // Show loading state
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        
        // Prepare form data
        const formData = new FormData(form);
        
        // Submit via fetch
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token')
            }
        })
        .then(response => response.json())
        .then(data => {
            // Remove loading state
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            
            if (data.success) {
                // Show success popup and redirect
                Swal.fire({
                    icon: 'success',
                    title: 'Password Reset Successful!',
                    text: data.message,
                    confirmButtonText: 'Go to Login',
                    confirmButtonColor: '#10b981',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showCloseButton: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = data.redirect_url;
                    }
                });
            } else {
                // Handle errors
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'An error occurred. Please try again.',
                    confirmButtonColor: '#ef4444'
                });
            }
        })
        .catch(error => {
            // Remove loading state
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            
            // For validation errors, submit normally to show errors on page
            form.submit();
        });
    });
    
    // Make toggle buttons accessible
    const toggleButtons = document.querySelectorAll('.password-toggle');
    
    toggleButtons.forEach(button => {
        button.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                button.click();
            }
        });
        
        button.setAttribute('tabindex', '0');
        button.setAttribute('role', 'button');
        button.setAttribute('aria-label', 'Toggle password visibility');
    });
    
    // Initial check
    checkPasswordRequirements();
});
</script>

</body>
</html>