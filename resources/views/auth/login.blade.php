<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Secure Lost & Found System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="login-container">
    <div class="login-background">
        <div class="floating-elements">
            <div class="floating-item item-1">
                <i class="fas fa-search"></i>
            </div>
            <div class="floating-item item-2">
                <i class="fas fa-eye"></i>
            </div>
            <div class="floating-item item-3">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="floating-item item-4">
                <i class="fas fa-lock"></i>
            </div>
            <div class="floating-item item-5">
                <i class="fas fa-key"></i>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center align-items-center login-row">
            <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <div class="login-card">
                    <div class="card-header-custom">
                        <div class="logo-section">
                            <div class="logo-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h2 class="logo-text">Lost & Found</h2>
                            <p class="logo-subtitle">Secure Lost and Found System</p>
                        </div>
                        <div class="welcome-section">
                            <h3 class="welcome-title">{{ __('Welcome Back') }}</h3>
                            <p class="welcome-subtitle">Sign in to access your secure account</p>
                        </div>
                    </div>
                    
                    <div class="card-body-custom">
                        {{-- ✅ FIXED: Only show lockout warning for actual lockouts, not just failed attempts --}}
                        @if ($errors->has('email') && str_contains($errors->first('email'), 'Too many failed login attempts'))
                            <div class="lockout-warning">
                                <div class="warning-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div class="warning-content">
                                    <h5 class="warning-title">Account Temporarily Secured</h5>
                                    <p class="warning-message">{{ $errors->first('email') }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- ✅ FIXED: Show regular error message for failed credentials --}}
                        @if ($errors->has('email') && !str_contains($errors->first('email'), 'Too many failed login attempts'))
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('user.login.submit') }}" class="login-form">
                            @csrf
                            
                            <!-- Email Field -->
                            <div class="form-group-custom">
                                <label for="email" class="form-label-custom">{{ __('Email Address') }}</label>
                                <div class="input-wrapper">
                                    <div class="input-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <input id="email" type="email" 
                                           class="form-control-custom @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="email" 
                                           autofocus
                                           placeholder="Enter your email address">
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="form-group-custom">
                                <label for="password" class="form-label-custom">{{ __('Password') }}</label>
                                <div class="input-wrapper">
                                    <div class="input-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <input id="password" type="password" 
                                           class="form-control-custom @error('password') is-invalid @enderror" 
                                           name="password" 
                                           required 
                                           autocomplete="current-password"
                                           placeholder="Enter your password">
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

                            <!-- Remember Me -->
                            <div class="form-group-custom">
                                <div class="custom-checkbox">
                                    <input class="checkbox-input" type="checkbox" name="remember" id="remember" 
                                           {{ old('remember') ? 'checked' : '' }}>
                                    <label class="checkbox-label" for="remember">
                                        <span class="checkbox-custom"></span>
                                        {{ __('Remember me for future visits') }}
                                    </label>
                                </div>
                            </div>

                            <!-- Login Button -->
                            <div class="form-group-custom">
                                {{-- ✅ FIXED: Only disable button when actually locked --}}
                                <button type="submit" class="btn-primary-custom" 
                                        @if($errors->has('email') && str_contains($errors->first('email'), 'Too many failed login attempts')) disabled @endif>
                                    <span class="btn-text">
                                        <i class="fas fa-sign-in-alt"></i>
                                        {{-- ✅ FIXED: Only show "Account Locked" when actually locked --}}
                                        @if($errors->has('email') && str_contains($errors->first('email'), 'Too many failed login attempts'))
                                            {{ __('Account Secured') }}
                                        @else
                                            {{ __('Sign In to Continue') }}
                                        @endif
                                    </span>
                                    <div class="btn-shine"></div>
                                </button>
                            </div>

                            <!-- Forgot Password Link -->
                            <div class="form-group-custom text-center">
                                <a class="forgot-password-link" href="{{ route('password.request') }}">
                                    <i class="fas fa-key"></i>
                                    {{ __('Forgot your password?') }}
                                </a>
                            </div>

                            <!-- Divider -->
                            <div class="divider">
                                <span class="divider-text">New to our community?</span>
                            </div>

                            <!-- Register Button -->
                            <div class="form-group-custom text-center">
                                <a href="{{ route('register.form') }}" class="btn-outline-custom">
                                    <i class="fas fa-user-plus"></i>
                                    {{ __('Create Your Account') }}
                                </a>
                            </div>
                            <div class="back-to-main">
                    <a href="{{ url('/') }}">
                        <i class="fas fa-arrow-left me-1"></i>
                        Back to Lost & Found
                    </a>
                </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Dev Mode Quick Login --}}
            @if(app()->environment('local'))
            <div class="dev-login-section">
                <div class="dev-header">
                    <i class="fas fa-code"></i> Dev Mode - Quick Login
                </div>
                <div class="dev-users">
                    <form method="POST" action="{{ route('dev.login') }}" id="devLoginForm">
                        @csrf
                        <input type="hidden" name="email" id="devEmail">
                    </form>
                    <div class="dev-user-grid">
                        <div class="dev-user" onclick="devLogin('john@example.com')">
                            <div class="dev-avatar" style="background: #667eea;">JD</div>
                            <span>John</span>
                        </div>
                        <div class="dev-user" onclick="devLogin('jane@example.com')">
                            <div class="dev-avatar" style="background: #e84393;">JS</div>
                            <span>Jane</span>
                        </div>
                        <div class="dev-user" onclick="devLogin('ahmad@example.com')">
                            <div class="dev-avatar" style="background: #00b894;">AR</div>
                            <span>Ahmad</span>
                        </div>
                        <div class="dev-user" onclick="devLogin('siti@example.com')">
                            <div class="dev-avatar" style="background: #fdcb6e;">SA</div>
                            <span>Siti</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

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

.login-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Background with Lost & Found theme */
.login-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    z-index: -1;
}

.floating-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.floating-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 2rem;
    animation: float 20s infinite linear;
}

.floating-item.item-1 {
    top: 10%;
    left: 15%;
    animation-delay: 0s;
}

.floating-item.item-2 {
    top: 20%;
    right: 20%;
    animation-delay: -4s;
}

.floating-item.item-3 {
    bottom: 25%;
    left: 10%;
    animation-delay: -8s;
}

.floating-item.item-4 {
    bottom: 15%;
    right: 15%;
    animation-delay: -12s;
}

.floating-item.item-5 {
    top: 50%;
    left: 5%;
    animation-delay: -16s;
}

@keyframes float {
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

/* Container adjustments for standalone */
.container {
    max-width: 100%;
    padding: 20px;
    width: 100%;
}

.login-row {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Card design */
.login-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    max-width: 420px;
    width: 100%;
    margin: 0 auto;
}

.login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header with Lost & Found branding */
.card-header-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-align: center;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
}

.logo-section {
    margin-bottom: 1rem;
}

.logo-icon {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    color: rgba(255, 255, 255, 0.9);
}

.logo-text {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.logo-subtitle {
    font-size: 0.85rem;
    opacity: 0.8;
    margin-bottom: 0;
    font-weight: 300;
}

.welcome-section {
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    padding-top: 1rem;
}

.welcome-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.welcome-subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
    margin: 0;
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
    color: #667eea;
    z-index: 2;
    transition: color 0.3s ease;
}

.form-control-custom {
    width: 100%;
    padding: 1rem 3.5rem 1rem 3rem; /* Adjusted padding for eye icon */
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    background: #f9fafb;
    transition: all 0.3s ease;
    outline: none;
}

.form-control-custom:focus {
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.form-control-custom:focus + .input-icon {
    color: #667eea;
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
    color: #667eea;
}

.password-toggle.active {
    color: #667eea;
}

.error-message {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Alerts */
.alert {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9rem;
}

.alert-danger {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border: 1px solid #f87171;
    color: #7f1d1d;
}

.lockout-warning {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border: 1px solid #f59e0b;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: gentleShake 0.5s ease-in-out;
}

@keyframes gentleShake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-3px); }
    75% { transform: translateX(3px); }
}

.warning-icon {
    font-size: 2rem;
    color: #d97706;
    flex-shrink: 0;
}

.warning-content {
    flex: 1;
}

.warning-title {
    color: #d97706;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.warning-message {
    color: #92400e;
    margin: 0;
    font-size: 0.9rem;
}

/* Custom checkbox */
.custom-checkbox {
    position: relative;
    display: flex;
    align-items: center;
}

.checkbox-input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    color: #6b7280;
    font-size: 0.9rem;
}

.checkbox-custom {
    width: 20px;
    height: 20px;
    border: 2px solid #d1d5db;
    border-radius: 6px;
    margin-right: 0.75rem;
    position: relative;
    background: white;
    transition: all 0.3s ease;
}

.checkbox-custom::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 6px;
    width: 6px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.checkbox-input:checked + .checkbox-label .checkbox-custom {
    background: #667eea;
    border-color: #667eea;
}

.checkbox-input:checked + .checkbox-label .checkbox-custom::after {
    opacity: 1;
}

/* Primary button */
.btn-primary-custom {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

.btn-primary-custom:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
}

.btn-primary-custom:disabled {
    background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
    cursor: not-allowed;
    opacity: 0.7;
}

.btn-primary-custom:active:not(:disabled) {
    transform: translateY(0);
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

.btn-primary-custom:hover:not(:disabled) .btn-shine {
    left: 100%;
}

/* Links */
.forgot-password-link {
    color: #667eea;
    text-decoration: none;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.forgot-password-link:hover {
    color: #764ba2;
    transform: translateY(-1px);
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

/* Outline button */
.btn-outline-custom {
    width: 100%;
    padding: 1rem;
    border: 2px solid #667eea;
    border-radius: 12px;
    background: transparent;
    color: #667eea;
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
    background: #667eea;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
}

.back-to-main {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .back-to-main a {
            color: #6c757d;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .back-to-main a:hover {
            color: #3498db;
        }

/* Responsive design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .card-header-custom {
        padding: 1.5rem;
    }
    
    .card-body-custom {
        padding: 1.5rem;
    }
    
    .logo-text {
        font-size: 1.5rem;
    }
    
    .welcome-title {
        font-size: 1.3rem;
    }
    
    .logo-icon {
        font-size: 2.5rem;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 10px;
    }

    .login-card {
        margin: 0.5rem;
        border-radius: 16px;
    }

    .card-header-custom {
        padding: 1.25rem;
    }

    .card-body-custom {
        padding: 1.25rem;
    }

    .lockout-warning, .alert {
        padding: 1rem;
        flex-direction: column;
        text-align: center;
    }

    .warning-icon {
        font-size: 1.5rem;
    }
}

/* Dev Mode Quick Login */
.dev-login-section {
    max-width: 420px;
    margin: 1.5rem auto 0;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border: 2px dashed #667eea;
    border-radius: 16px;
    overflow: hidden;
}

.dev-header {
    background: linear-gradient(135deg, #667eea22, #764ba222);
    padding: 0.75rem 1rem;
    font-weight: 600;
    color: #667eea;
    font-size: 0.85rem;
    text-align: center;
    border-bottom: 1px solid #667eea33;
}

.dev-users {
    padding: 1rem;
}

.dev-user-grid {
    display: flex;
    justify-content: center;
    gap: 1.25rem;
    flex-wrap: wrap;
}

.dev-user {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.4rem;
    cursor: pointer;
    transition: transform 0.2s;
}

.dev-user:hover {
    transform: translateY(-3px);
}

.dev-user:hover .dev-avatar {
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
}

.dev-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.2s;
}

.dev-user span {
    font-size: 0.8rem;
    color: #374151;
    font-weight: 500;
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

// Optional: Add keyboard support for accessibility
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.password-toggle');
    
    toggleButtons.forEach(button => {
        button.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                button.click();
            }
        });
        
        // Make it focusable
        button.setAttribute('tabindex', '0');
        button.setAttribute('role', 'button');
        button.setAttribute('aria-label', 'Toggle password visibility');
    });
});
function devLogin(email) {
    document.getElementById('devEmail').value = email;
    document.getElementById('devLoginForm').submit();
}
</script>

</body>
</html>