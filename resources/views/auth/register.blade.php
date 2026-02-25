<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Register</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="register-container">
    <div class="register-background">
        <div class="community-elements">
            <div class="community-item item-1">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="community-item item-2">
                <i class="fas fa-home"></i>
            </div>
            <div class="community-item item-3">
                <i class="fas fa-handshake"></i>
            </div>
            <div class="community-item item-4">
                <i class="fas fa-heart"></i>
            </div>
            <div class="community-item item-5">
                <i class="fas fa-shield-alt"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="register-card">
                    <div class="card-header-custom">
                        <div class="welcome-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h2 class="welcome-title">{{ __('Join Our Community') }}</h2>
                        <p class="welcome-subtitle">Create your Lost & Found account and find your home</p>
                    </div>

                    <div class="card-body-custom">
                        <!-- General Error Alert -->
                        @if ($errors->any())
                            <div class="general-error-alert">
                                <div class="error-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="error-content">
                                    <h6 class="error-title">Please Review Your Information</h6>
                                    <p class="error-text">
                                        {{ $errors->count() == 1 ? 'There is 1 error' : 'There are ' . $errors->count() . ' errors' }} 
                                        in your form. Please check the highlighted fields below.
                                    </p>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.form') }}" class="register-form">
                            @csrf
                            
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="fas fa-user-circle"></i>
                                    Personal Information
                                </h5>
                                
                                <!-- Username -->
                                <div class="mb-3">
                                    <label for="username" class="form-label-custom">{{ __('Username') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <input id="username" type="text" 
                                               class="form-control-custom @error('username') is-invalid @enderror" 
                                               name="username" 
                                               value="{{ old('username') }}" 
                                               required 
                                               autocomplete="username" 
                                               autofocus
                                               maxlength="50"
                                               placeholder="Choose a username">
                                    </div>
                                    @error('username')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="userEmail" class="form-label-custom">{{ __('Email Address') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <input id="userEmail" type="email" 
                                               class="form-control-custom @error('userEmail') is-invalid @enderror" 
                                               name="userEmail" 
                                               value="{{ old('userEmail') }}" 
                                               required 
                                               autocomplete="email"
                                               maxlength="50"
                                               placeholder="Enter your email">
                                    </div>
                                    @error('userEmail')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Phone Number -->
                                <div class="mb-3">
                                    <label for="userPhoneNumber" class="form-label-custom">{{ __('Phone Number') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <input id="userPhoneNumber" type="tel" 
                                               class="form-control-custom @error('userPhoneNumber') is-invalid @enderror" 
                                               name="userPhoneNumber" 
                                               value="{{ old('userPhoneNumber') }}" 
                                               required
                                               pattern="^01[0-9]{8,9}$"
                                               maxlength="11"
                                               placeholder="01XXXXXXXX">
                                    </div>
                                    @error('userPhoneNumber')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small class="input-help">Must start with 01 and be 10-11 digits</small>
                                </div>

                                <!-- Gender -->
                                <div class="mb-3">
                                    <label for="userGender" class="form-label-custom">{{ __('Gender') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-venus-mars"></i>
                                        </div>
                                        <select id="userGender" 
                                                class="form-control-custom @error('userGender') is-invalid @enderror" 
                                                name="userGender" 
                                                required>
                                            <option value="">Select Gender</option>
                                            <option value="Male" {{ old('userGender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('userGender') == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option value="Other" {{ old('userGender') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>
                                    @error('userGender')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Date of Birth -->
                                <div class="mb-3">
                                    <label for="userDateOfBirth" class="form-label-custom">{{ __('Date of Birth') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                        <input id="userDateOfBirth" type="date" 
                                               class="form-control-custom @error('userDateOfBirth') is-invalid @enderror" 
                                               name="userDateOfBirth" 
                                               value="{{ old('userDateOfBirth') }}" 
                                               min="1900-01-01"
                                               max="{{ (\Carbon\Carbon::now()->year - 17) . '-12-31' }}"
                                               required>
                                    </div>
                                    @error('userDateOfBirth')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="fas fa-lock"></i>
                                    Account Security
                                </h5>
                                
                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="userPassword" class="form-label-custom">{{ __('Password') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                        <input id="userPassword" type="password" 
                                               class="form-control-custom @error('userPassword') is-invalid @enderror" 
                                               name="userPassword" 
                                               required 
                                               autocomplete="new-password"
                                               placeholder="Create a password">
                                        <div class="password-toggle" onclick="togglePassword('userPassword')">
                                            <i class="fas fa-eye" id="userPassword-toggle-icon"></i>
                                        </div>
                                    </div>
                                    @error('userPassword')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-3">
                                    <label for="userPassword_confirmation" class="form-label-custom">{{ __('Confirm Password') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                        <input id="userPassword_confirmation" type="password" 
                                               class="form-control-custom" 
                                               name="userPassword_confirmation" 
                                               required 
                                               autocomplete="new-password"
                                               placeholder="Confirm your password">
                                        <div class="password-toggle" onclick="togglePassword('userPassword_confirmation')">
                                            <i class="fas fa-eye" id="userPassword_confirmation-toggle-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Questions -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="fas fa-shield-alt"></i>
                                    Security Questions
                                </h5>
                                <p class="section-description">Help us verify your identity if you forget your password</p>
                                
                                <!-- Security Question 1 -->
                                <div class="mb-3">
                                    <label for="securityQuestion1" class="form-label-custom">{{ __('Security Question 1') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-question-circle"></i>
                                        </div>
                                        <select id="securityQuestion1" 
                                                class="form-control-custom @error('securityQuestion1') is-invalid @enderror" 
                                                name="securityQuestion1" 
                                                required>
                                            <option value="">Select a question</option>
                                            <option value="What was the name of your first pet?" {{ old('securityQuestion1') == 'What was the name of your first pet?' ? 'selected' : '' }}>What was the name of your first pet?</option>
                                            <option value="What is your mother's maiden name?" {{ old('securityQuestion1') == "What is your mother's maiden name?" ? 'selected' : '' }}>What is your mother's maiden name?</option>
                                            <option value="What city were you born in?" {{ old('securityQuestion1') == 'What city were you born in?' ? 'selected' : '' }}>What city were you born in?</option>
                                            <option value="What was your first car?" {{ old('securityQuestion1') == 'What was your first car?' ? 'selected' : '' }}>What was your first car?</option>
                                        </select>
                                    </div>
                                    @error('securityQuestion1')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Security Answer 1 -->
                                <div class="mb-3">
                                    <label for="securityAnswer1" class="form-label-custom">{{ __('Answer 1') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <input id="securityAnswer1" type="text" 
                                               class="form-control-custom @error('securityAnswer1') is-invalid @enderror" 
                                               name="securityAnswer1" 
                                               value="{{ old('securityAnswer1') }}" 
                                               required
                                               placeholder="Your answer">
                                    </div>
                                    @error('securityAnswer1')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Security Question 2 -->
                                <div class="mb-3">
                                    <label for="securityQuestion2" class="form-label-custom">{{ __('Security Question 2') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-question-circle"></i>
                                        </div>
                                        <select id="securityQuestion2" 
                                                class="form-control-custom @error('securityQuestion2') is-invalid @enderror" 
                                                name="securityQuestion2" 
                                                required>
                                            <option value="">Select a question</option>
                                            <option value="What was the name of your elementary school?" {{ old('securityQuestion2') == 'What was the name of your elementary school?' ? 'selected' : '' }}>What was the name of your elementary school?</option>
                                            <option value="What is your favorite color?" {{ old('securityQuestion2') == 'What is your favorite color?' ? 'selected' : '' }}>What is your favorite color?</option>
                                            <option value="What is your favorite food?" {{ old('securityQuestion2') == 'What is your favorite food?' ? 'selected' : '' }}>What is your favorite food?</option>
                                            <option value="What was your childhood nickname?" {{ old('securityQuestion2') == 'What was your childhood nickname?' ? 'selected' : '' }}>What was your childhood nickname?</option>
                                        </select>
                                    </div>
                                    @error('securityQuestion2')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Security Answer 2 -->
                                <div class="mb-3">
                                    <label for="securityAnswer2" class="form-label-custom">{{ __('Answer 2') }}</label>
                                    <div class="input-wrapper">
                                        <div class="input-icon">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <input id="securityAnswer2" type="text" 
                                               class="form-control-custom @error('securityAnswer2') is-invalid @enderror" 
                                               name="securityAnswer2" 
                                               value="{{ old('securityAnswer2') }}" 
                                               required
                                               placeholder="Your answer">
                                    </div>
                                    @error('securityAnswer2')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group-custom">
                                <button type="submit" class="btn-primary-custom">
                                    <span class="btn-text">
                                        <i class="fas fa-user-plus"></i>
                                        {{ __('Create Your Account') }}
                                    </span>
                                    <div class="btn-shine"></div>
                                </button>
                            </div>

                            <!-- Login Link -->
                            <div class="form-group-custom text-center">
                                <div class="divider">
                                    <span class="divider-text">Already part of our community?</span>
                                </div>
                                <a href="{{ route('user.login') }}" class="btn-outline-custom">
                                    <i class="fas fa-sign-in-alt"></i>
                                    {{ __('Sign In to Your Account') }}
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

.register-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

/* Background with community theme */
.register-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 50%, #667eea 100%);
    z-index: -1;
}

.community-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.community-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 2rem;
    animation: communityFloat 30s infinite linear;
}

.community-item.item-1 {
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.community-item.item-2 {
    top: 25%;
    right: 15%;
    animation-delay: -6s;
}

.community-item.item-3 {
    bottom: 30%;
    left: 15%;
    animation-delay: -12s;
}

.community-item.item-4 {
    bottom: 15%;
    right: 10%;
    animation-delay: -18s;
}

.community-item.item-5 {
    top: 50%;
    left: 5%;
    animation-delay: -24s;
}

@keyframes communityFloat {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.1;
    }
    50% {
        transform: translateY(-50px) rotate(180deg);
        opacity: 0.3;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.1;
    }
}

/* Grid system for layout */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -15px;
}

.justify-content-center {
    justify-content: center;
}

.col-11 {
    flex: 0 0 91.66667%;
    max-width: 91.66667%;
    padding: 0 15px;
}

.col-sm-10 {
    flex: 0 0 83.33333%;
    max-width: 83.33333%;
}

.col-md-8 {
    flex: 0 0 66.66667%;
    max-width: 66.66667%;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
}

.col-lg-6 {
    flex: 0 0 50%;
    max-width: 50%;
}

.col-xl-5 {
    flex: 0 0 41.66667%;
    max-width: 41.66667%;
}

.mb-3 {
    margin-bottom: 1rem;
}

.text-center {
    text-align: center;
}

/* Card design */
.register-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    margin-top: 2rem;
    margin-bottom: 2rem;
    max-width: 520px;
    margin-left: auto;
    margin-right: auto;
}

.register-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header design */
.card-header-custom {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    text-align: center;
    padding: 1.5rem;
    position: relative;
}

.welcome-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    color: rgba(255, 255, 255, 0.9);
}

.welcome-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.welcome-subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
    margin: 0;
    font-weight: 300;
}

/* Body styles */
.card-body-custom {
    padding: 1.5rem;
}

/* General error alert */
.general-error-alert {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border: 1px solid #f87171;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.general-error-alert .error-icon {
    font-size: 1.5rem;
    color: #dc2626;
    flex-shrink: 0;
}

.general-error-alert .error-content {
    flex: 1;
}

.general-error-alert .error-title {
    color: #dc2626;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1rem;
}

.general-error-alert .error-text {
    color: #7f1d1d;
    margin: 0;
    font-size: 0.9rem;
}

.form-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(79, 172, 254, 0.05);
    border-radius: 12px;
    border: 1px solid rgba(79, 172, 254, 0.1);
}

.section-title {
    color: #4facfe;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-description {
    color: #6b7280;
    font-size: 0.9rem;
    margin-bottom: 1rem;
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
    color: #4facfe;
    z-index: 2;
    transition: color 0.3s ease;
}

.form-control-custom {
    width: 100%;
    padding: 1rem 1rem 1rem 3rem; /* Default padding */
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    background: #f9fafb;
    transition: all 0.3s ease;
    outline: none;
    appearance: none;
}

/* Special padding for password fields with eye icon */
.form-control-custom[type="password"] {
    padding: 1rem 3.5rem 1rem 3rem; /* Extra right padding for eye icon */
}

.form-control-custom:focus {
    border-color: #4facfe;
    background: white;
    box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.1);
}

.form-control-custom:focus + .input-icon {
    color: #4facfe;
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
    color: #4facfe;
}

.password-toggle.active {
    color: #4facfe;
}

.input-help {
    color: #6b7280;
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: block;
}

.error-message {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Select styling */
.form-control-custom[type="date"] {
    color: #374151;
}

.form-control-custom[type="date"]::-webkit-calendar-picker-indicator {
    color: #4facfe;
    cursor: pointer;
}

/* Primary button */
.btn-primary-custom {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
    box-shadow: 0 15px 35px rgba(79, 172, 254, 0.3);
}

.btn-primary-custom:active {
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

.btn-primary-custom:hover .btn-shine {
    left: 100%;
}

/* Outline button */
.btn-outline-custom {
    width: 100%;
    padding: 1rem;
    border: 2px solid #4facfe;
    border-radius: 12px;
    background: transparent;
    color: #4facfe;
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
    background: #4facfe;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(79, 172, 254, 0.2);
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

/* Responsive design */
@media (max-width: 768px) {
    .col-sm-10 {
        flex: 0 0 83.33333%;
        max-width: 83.33333%;
    }
    
    .col-md-8 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .col-lg-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .card-header-custom {
        padding: 1.5rem;
    }
    
    .card-body-custom {
        padding: 1.5rem;
    }
    
    .form-section {
        padding: 1rem;
    }
    
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .welcome-icon {
        font-size: 2.5rem;
    }
    
    .section-title {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .col-11 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .register-card {
        margin: 1rem;
        border-radius: 16px;
    }
    
    .card-header-custom {
        padding: 1.25rem;
    }
    
    .card-body-custom {
        padding: 1.25rem;
    }
    
    .form-section {
        padding: 0.75rem;
        margin-bottom: 1.5rem;
    }
    
    .form-control-custom {
        font-size: 0.9rem;
    }
    
    .section-title {
        font-size: 0.95rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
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

document.addEventListener('DOMContentLoaded', function() {
    // Password toggle accessibility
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

    // Phone number validation
    const phoneInput = document.getElementById('userPhoneNumber');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            // Remove any non-digit characters
            let value = e.target.value.replace(/\D/g, '');
            
            // Ensure it starts with 01
            if (value.length > 0 && !value.startsWith('01')) {
                value = '01' + value.substring(value.startsWith('0') ? 1 : 0);
            }
            
            // Limit to 11 digits
            if (value.length > 11) {
                value = value.substring(0, 11);
            }
            
            e.target.value = value;
        });
    }

    // Date of birth validation
    const dobInput = document.getElementById('userDateOfBirth');
    if (dobInput) {
        const today = new Date();
        const maxYear = today.getFullYear() - 17;
        const maxDate = maxYear + '-12-31';
        const minDate = '1900-01-01';
        
        dobInput.setAttribute('max', maxDate);
        dobInput.setAttribute('min', minDate);
    }

    // Form submission loading state
    const form = document.querySelector('.register-form');
    const submitBtn = document.querySelector('.btn-primary-custom');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="btn-text"><i class="fas fa-spinner fa-spin"></i>Creating Account...</span>';
        });
    }
});
</script>

</body>
</html>