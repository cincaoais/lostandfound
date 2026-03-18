<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="page-wrapper">
    <!-- Left Branding Panel -->
    <div class="branding-panel">
        <div class="branding-overlay"></div>
        <div class="branding-content">
            <div class="brand-logo">
                <div class="logo-circle">
                    <i class="fas fa-search-location"></i>
                </div>
            </div>
            <h1 class="brand-title">Lost & Found</h1>
            <p class="brand-tagline">Join our community and help reunite people with their belongings</p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-user-plus"></i></div>
                    <div class="feature-text">
                        <strong>Quick Setup</strong>
                        <span>Create your account in minutes</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-bullhorn"></i></div>
                    <div class="feature-text">
                        <strong>Post & Report</strong>
                        <span>Report lost items or list found ones</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-trophy"></i></div>
                    <div class="feature-text">
                        <strong>Earn Points</strong>
                        <span>Get rewarded for helping others</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="feature-text">
                        <strong>Secure & Private</strong>
                        <span>Your data is protected at all times</span>
                    </div>
                </div>
            </div>

            <div class="brand-stats">
                <div class="stat">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <span>Growing Community</span>
                </div>
                <div class="stat">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <span>Verified Claims</span>
                </div>
            </div>

            <div class="brand-decoration">
                <div class="deco-circle deco-1"></div>
                <div class="deco-circle deco-2"></div>
                <div class="deco-circle deco-3"></div>
            </div>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="form-panel">
        <div class="form-scroll-area">
            <div class="form-container">
                <!-- Mobile Logo -->
                <div class="mobile-logo">
                    <div class="mobile-logo-icon"><i class="fas fa-search-location"></i></div>
                    <span>Lost & Found</span>
                </div>

                <div class="form-header">
                    <h2>Create your account</h2>
                    <p>Fill in your details to get started</p>
                </div>

                <!-- Error Summary -->
                @if ($errors->any())
                    <div class="alert alert-error">
                        <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="alert-body">
                            <strong>Please review your information</strong>
                            <p>{{ $errors->count() == 1 ? 'There is 1 error' : 'There are ' . $errors->count() . ' errors' }} in your form.</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.form') }}" class="auth-form">
                    @csrf

                    <!-- Section: Personal Info -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-user-circle"></i>
                            <span>Personal Information</span>
                        </div>

                        <div class="fields-grid">
                            <!-- Username -->
                            <div class="form-field full-width">
                                <label for="username">Username</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-user"></i></span>
                                    <input id="username" type="text"
                                           class="input @error('username') input-error @enderror"
                                           name="username" value="{{ old('username') }}"
                                           required autocomplete="username" autofocus
                                           maxlength="50" placeholder="Choose a username">
                                </div>
                                @error('username')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="form-field full-width">
                                <label for="userEmail">Email Address</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-envelope"></i></span>
                                    <input id="userEmail" type="email"
                                           class="input @error('userEmail') input-error @enderror"
                                           name="userEmail" value="{{ old('userEmail') }}"
                                           required autocomplete="email" maxlength="50"
                                           placeholder="you@example.com">
                                </div>
                                @error('userEmail')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="form-field full-width">
                                <label for="userPhoneNumber">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-phone"></i></span>
                                    <input id="userPhoneNumber" type="tel"
                                           class="input @error('userPhoneNumber') input-error @enderror"
                                           name="userPhoneNumber" value="{{ old('userPhoneNumber') }}"
                                           required pattern="^01[0-9]{8,9}$" maxlength="11"
                                           placeholder="01XXXXXXXXX">
                                </div>
                                @error('userPhoneNumber')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                                <span class="field-hint">Must start with 01 and be 10-11 digits</span>
                            </div>

                            <!-- Gender & DOB side by side on desktop -->
                            <div class="form-field">
                                <label for="userGender">Gender</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-venus-mars"></i></span>
                                    <select id="userGender"
                                            class="input @error('userGender') input-error @enderror"
                                            name="userGender" required>
                                        <option value="">Select</option>
                                        <option value="Male" {{ old('userGender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('userGender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ old('userGender') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                @error('userGender')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="userDateOfBirth">Date of Birth</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-calendar"></i></span>
                                    <input id="userDateOfBirth" type="date"
                                           class="input @error('userDateOfBirth') input-error @enderror"
                                           name="userDateOfBirth" value="{{ old('userDateOfBirth') }}"
                                           min="1900-01-01"
                                           max="{{ (\Carbon\Carbon::now()->year - 17) . '-12-31' }}"
                                           required>
                                </div>
                                @error('userDateOfBirth')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Password -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-lock"></i>
                            <span>Account Security</span>
                        </div>

                        <div class="fields-grid">
                            <div class="form-field">
                                <label for="userPassword">Password</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-lock"></i></span>
                                    <input id="userPassword" type="password"
                                           class="input @error('userPassword') input-error @enderror"
                                           name="userPassword" required autocomplete="new-password"
                                           placeholder="Create a password">
                                    <button type="button" class="input-suffix toggle-pw" data-target="userPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('userPassword')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label for="userPassword_confirmation">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-lock"></i></span>
                                    <input id="userPassword_confirmation" type="password"
                                           class="input"
                                           name="userPassword_confirmation" required autocomplete="new-password"
                                           placeholder="Re-enter password">
                                    <button type="button" class="input-suffix toggle-pw" data-target="userPassword_confirmation">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Security Questions -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-shield-alt"></i>
                            <span>Security Questions</span>
                        </div>
                        <p class="section-desc">Used to verify your identity if you forget your password</p>

                        <div class="fields-grid">
                            <div class="form-field full-width">
                                <label for="securityQuestion1">Security Question 1</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-question-circle"></i></span>
                                    <select id="securityQuestion1"
                                            class="input @error('securityQuestion1') input-error @enderror"
                                            name="securityQuestion1" required>
                                        <option value="">Select a question</option>
                                        <option value="What was the name of your first pet?" {{ old('securityQuestion1') == 'What was the name of your first pet?' ? 'selected' : '' }}>What was the name of your first pet?</option>
                                        <option value="What is your mother's maiden name?" {{ old('securityQuestion1') == "What is your mother's maiden name?" ? 'selected' : '' }}>What is your mother's maiden name?</option>
                                        <option value="What city were you born in?" {{ old('securityQuestion1') == 'What city were you born in?' ? 'selected' : '' }}>What city were you born in?</option>
                                        <option value="What was your first car?" {{ old('securityQuestion1') == 'What was your first car?' ? 'selected' : '' }}>What was your first car?</option>
                                    </select>
                                </div>
                                @error('securityQuestion1')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-field full-width">
                                <label for="securityAnswer1">Answer 1</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-key"></i></span>
                                    <input id="securityAnswer1" type="text"
                                           class="input @error('securityAnswer1') input-error @enderror"
                                           name="securityAnswer1" value="{{ old('securityAnswer1') }}"
                                           required placeholder="Your answer">
                                </div>
                                @error('securityAnswer1')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-field full-width">
                                <label for="securityQuestion2">Security Question 2</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-question-circle"></i></span>
                                    <select id="securityQuestion2"
                                            class="input @error('securityQuestion2') input-error @enderror"
                                            name="securityQuestion2" required>
                                        <option value="">Select a question</option>
                                        <option value="What was the name of your elementary school?" {{ old('securityQuestion2') == 'What was the name of your elementary school?' ? 'selected' : '' }}>What was the name of your elementary school?</option>
                                        <option value="What is your favorite color?" {{ old('securityQuestion2') == 'What is your favorite color?' ? 'selected' : '' }}>What is your favorite color?</option>
                                        <option value="What is your favorite food?" {{ old('securityQuestion2') == 'What is your favorite food?' ? 'selected' : '' }}>What is your favorite food?</option>
                                        <option value="What was your childhood nickname?" {{ old('securityQuestion2') == 'What was your childhood nickname?' ? 'selected' : '' }}>What was your childhood nickname?</option>
                                    </select>
                                </div>
                                @error('securityQuestion2')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-field full-width">
                                <label for="securityAnswer2">Answer 2</label>
                                <div class="input-group">
                                    <span class="input-prefix"><i class="fas fa-key"></i></span>
                                    <input id="securityAnswer2" type="text"
                                           class="input @error('securityAnswer2') input-error @enderror"
                                           name="securityAnswer2" value="{{ old('securityAnswer2') }}"
                                           required placeholder="Your answer">
                                </div>
                                @error('securityAnswer2')
                                    <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-primary" id="submitBtn">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>

                <div class="divider"><span>Already have an account?</span></div>

                <a href="{{ route('user.login') }}" class="btn-outline">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </a>

                <div class="back-link">
                    <a href="{{ url('/') }}"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ========== RESET & BASE ========== */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: #f8fafc;
    color: #1e293b;
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
}

/* ========== LAYOUT ========== */
.page-wrapper {
    display: flex;
    min-height: 100vh;
}

/* --- LEFT BRANDING --- */
.branding-panel {
    position: sticky;
    top: 0;
    height: 100vh;
    flex: 0 0 480px;
    background: linear-gradient(160deg, #0ea5e9 0%, #6366f1 50%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.branding-overlay {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 20% 80%, rgba(255,255,255,0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.06) 0%, transparent 50%);
}

.branding-content {
    position: relative;
    z-index: 2;
    padding: 3rem 2.5rem;
    color: white;
    text-align: center;
}

.brand-logo .logo-circle {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: rgba(255,255,255,0.15);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
}

.brand-title {
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin-bottom: 0.5rem;
}

.brand-tagline {
    font-size: 0.95rem;
    opacity: 0.85;
    font-weight: 300;
    margin-bottom: 2.5rem;
    max-width: 320px;
    margin-left: auto;
    margin-right: auto;
}

.feature-list {
    text-align: left;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 2rem;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    padding: 0.625rem 0.875rem;
    background: rgba(255,255,255,0.08);
    border-radius: 10px;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255,255,255,0.1);
    transition: background 0.2s;
}

.feature-item:hover {
    background: rgba(255,255,255,0.14);
}

.feature-icon {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.15);
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}

.feature-text strong {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
}

.feature-text span {
    font-size: 0.75rem;
    opacity: 0.75;
}

.brand-stats {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
}

.stat {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    opacity: 0.8;
}

.stat-icon {
    width: 28px;
    height: 28px;
    background: rgba(255,255,255,0.12);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
}

.brand-decoration {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
}

.deco-circle {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.08);
}

.deco-1 { width: 300px; height: 300px; top: -100px; right: -80px; }
.deco-2 { width: 200px; height: 200px; bottom: -60px; left: -40px; }
.deco-3 { width: 150px; height: 150px; bottom: 20%; right: -30px; }

/* --- RIGHT FORM --- */
.form-panel {
    flex: 1;
    display: flex;
    background: #f8fafc;
}

.form-scroll-area {
    flex: 1;
    overflow-y: auto;
    padding: 2.5rem 2rem;
    display: flex;
    justify-content: center;
}

.form-container {
    width: 100%;
    max-width: 560px;
    padding-bottom: 2rem;
}

/* Mobile logo */
.mobile-logo {
    display: none;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 2rem;
    justify-content: center;
}

.mobile-logo-icon {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, #0ea5e9, #6366f1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.mobile-logo span {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
}

/* Form header */
.form-header {
    margin-bottom: 1.75rem;
}

.form-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.375rem;
}

.form-header p {
    font-size: 0.95rem;
    color: #64748b;
}

/* ========== ALERTS ========== */
.alert {
    border-radius: 12px;
    padding: 1rem 1.25rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.alert-icon {
    font-size: 1.25rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.alert-body strong {
    display: block;
    margin-bottom: 0.125rem;
}

.alert-body p { margin: 0; font-size: 0.85rem; opacity: 0.85; }

/* ========== FORM SECTIONS ========== */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.form-section {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.5rem;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
    font-weight: 600;
    color: #4f46e5;
    margin-bottom: 1.25rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #f1f5f9;
}

.section-desc {
    font-size: 0.85rem;
    color: #64748b;
    margin-top: -0.75rem;
    margin-bottom: 1.25rem;
}

/* Fields grid: 2 columns on desktop, 1 on mobile */
.fields-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-field.full-width {
    grid-column: 1 / -1;
}

.form-field label {
    display: block;
    font-size: 0.825rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.375rem;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-prefix {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 0.9rem;
    pointer-events: none;
    transition: color 0.2s;
}

.input {
    width: 100%;
    padding: 0.7rem 0.75rem 0.7rem 2.75rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.9rem;
    font-family: inherit;
    background: #fafbfc;
    color: #1e293b;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
    appearance: none;
}

.input::placeholder { color: #cbd5e1; }

.input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
    background: white;
}

.input-error { border-color: #f87171; }

.input-suffix {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: none;
    border: none;
    color: #94a3b8;
    font-size: 0.9rem;
    cursor: pointer;
    transition: color 0.2s;
}

.input-suffix:hover { color: #6366f1; }

.input-group:has(.input-suffix) .input {
    padding-right: 2.75rem;
}

select.input {
    cursor: pointer;
    padding-right: 1rem;
}

.field-error {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.375rem;
    font-size: 0.78rem;
    color: #ef4444;
}

.field-hint {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: #94a3b8;
}

/* ========== BUTTONS ========== */
.btn-primary {
    width: 100%;
    padding: 0.85rem 1.5rem;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 0.95rem;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.2s;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(79,70,229,0.35);
}

.btn-primary:active { transform: translateY(0); }

.btn-primary:disabled {
    background: #94a3b8;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.btn-outline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.8rem 1.5rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    background: white;
    color: #334155;
    font-size: 0.95rem;
    font-weight: 600;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-outline:hover {
    border-color: #6366f1;
    color: #6366f1;
    background: #f5f3ff;
}

/* ========== DIVIDER ========== */
.divider {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin: 1.5rem 0;
    color: #94a3b8;
    font-size: 0.85rem;
}

.divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

/* ========== BACK LINK ========== */
.back-link {
    text-align: center;
    margin-top: 1.5rem;
}

.back-link a {
    font-size: 0.85rem;
    color: #64748b;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    transition: color 0.2s;
}

.back-link a:hover { color: #6366f1; }

/* ========== DARK MODE ========== */
html.dark body,
body.dark-mode {
    background: #0f172a;
    color: #e2e8f0;
}

html.dark .form-panel,
body.dark-mode .form-panel {
    background: #0f172a;
}

html.dark .form-header h2,
body.dark-mode .form-header h2 {
    color: #f1f5f9;
}

html.dark .form-header p,
body.dark-mode .form-header p,
html.dark .section-desc,
body.dark-mode .section-desc {
    color: #94a3b8;
}

html.dark .form-section,
body.dark-mode .form-section {
    background: #1e293b;
    border-color: #334155;
}

html.dark .section-header,
body.dark-mode .section-header {
    color: #818cf8;
    border-bottom-color: #334155;
}

html.dark .form-field label,
body.dark-mode .form-field label {
    color: #cbd5e1;
}

html.dark .input,
html.dark .select,
html.dark select,
body.dark-mode .input,
body.dark-mode .select,
body.dark-mode select {
    background: #0f172a;
    border-color: #334155;
    color: #e2e8f0;
}

html.dark .input::placeholder,
body.dark-mode .input::placeholder {
    color: #64748b;
}

html.dark .input:focus,
html.dark select:focus,
body.dark-mode .input:focus,
body.dark-mode select:focus {
    border-color: #818cf8;
    box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
}

html.dark .input-prefix,
html.dark .input-suffix,
body.dark-mode .input-prefix,
body.dark-mode .input-suffix {
    color: #64748b;
}

html.dark .checkbox-wrap,
body.dark-mode .checkbox-wrap {
    color: #94a3b8;
}

html.dark .checkmark,
body.dark-mode .checkmark {
    border-color: #475569;
}

html.dark .btn-outline,
body.dark-mode .btn-outline {
    background: #1e293b;
    border-color: #334155;
    color: #cbd5e1;
}

html.dark .btn-outline:hover,
body.dark-mode .btn-outline:hover {
    border-color: #818cf8;
    color: #818cf8;
    background: #1e1b4b;
}

html.dark .divider,
body.dark-mode .divider {
    color: #64748b;
}

html.dark .divider::before,
html.dark .divider::after,
body.dark-mode .divider::before,
body.dark-mode .divider::after {
    background: #334155;
}

html.dark .back-link a,
body.dark-mode .back-link a {
    color: #94a3b8;
}

html.dark .back-link a:hover,
body.dark-mode .back-link a:hover {
    color: #818cf8;
}

html.dark .alert-error,
body.dark-mode .alert-error {
    background: #450a0a;
    border-color: #7f1d1d;
    color: #fca5a5;
}

html.dark .mobile-logo span,
body.dark-mode .mobile-logo span {
    color: #f1f5f9;
}

html.dark .field-error,
body.dark-mode .field-error {
    color: #fca5a5;
}

html.dark .form-scroll-area,
body.dark-mode .form-scroll-area {
    background: #0f172a;
}

/* OS-level dark mode fallback */
@media (prefers-color-scheme: dark) {
    body:not(.light-mode) { background: #0f172a; color: #e2e8f0; }
    body:not(.light-mode) .form-panel,
    body:not(.light-mode) .form-scroll-area { background: #0f172a; }
    body:not(.light-mode) .form-header h2 { color: #f1f5f9; }
    body:not(.light-mode) .form-header p,
    body:not(.light-mode) .section-desc { color: #94a3b8; }
    body:not(.light-mode) .form-section { background: #1e293b; border-color: #334155; }
    body:not(.light-mode) .section-header { color: #818cf8; border-bottom-color: #334155; }
    body:not(.light-mode) .form-field label { color: #cbd5e1; }
    body:not(.light-mode) .input,
    body:not(.light-mode) select { background: #0f172a; border-color: #334155; color: #e2e8f0; }
    body:not(.light-mode) .input::placeholder { color: #64748b; }
    body:not(.light-mode) .input:focus,
    body:not(.light-mode) select:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129,140,248,0.15); }
    body:not(.light-mode) .input-prefix,
    body:not(.light-mode) .input-suffix { color: #64748b; }
    body:not(.light-mode) .checkbox-wrap { color: #94a3b8; }
    body:not(.light-mode) .checkmark { border-color: #475569; }
    body:not(.light-mode) .btn-outline { background: #1e293b; border-color: #334155; color: #cbd5e1; }
    body:not(.light-mode) .divider { color: #64748b; }
    body:not(.light-mode) .divider::before,
    body:not(.light-mode) .divider::after { background: #334155; }
    body:not(.light-mode) .back-link a { color: #94a3b8; }
    body:not(.light-mode) .alert-error { background: #450a0a; border-color: #7f1d1d; color: #fca5a5; }
    body:not(.light-mode) .mobile-logo span { color: #f1f5f9; }
    body:not(.light-mode) .field-error { color: #fca5a5; }
}

/* ========== RESPONSIVE ========== */
@media (max-width: 1024px) {
    .branding-panel { flex: 0 0 360px; }
    .branding-content { padding: 2rem 1.75rem; }
    .brand-title { font-size: 1.75rem; }
    .brand-tagline { font-size: 0.85rem; }
}

@media (max-width: 768px) {
    .page-wrapper { flex-direction: column; }
    .branding-panel { display: none; }
    .mobile-logo { display: flex; }
    .form-scroll-area { padding: 1.5rem; }
    .form-container { max-width: 100%; }
    .form-header h2 { font-size: 1.5rem; }

    .fields-grid {
        grid-template-columns: 1fr;
    }

    .form-field.full-width {
        grid-column: 1;
    }
}

@media (max-width: 480px) {
    .form-scroll-area { padding: 1.25rem; }
    .form-section { padding: 1rem; }
    .form-header h2 { font-size: 1.35rem; }
}
</style>

<script>
// Dark mode detection — sync with main app's localStorage key
(function() {
    var theme = localStorage.getItem('theme');
    if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle
    document.querySelectorAll('.toggle-pw').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var target = document.getElementById(this.dataset.target);
            var icon = this.querySelector('i');
            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // Focus: color prefix icon
    document.querySelectorAll('.input').forEach(function(input) {
        input.addEventListener('focus', function() {
            var prefix = this.parentElement.querySelector('.input-prefix');
            if (prefix) prefix.style.color = '#6366f1';
        });
        input.addEventListener('blur', function() {
            var prefix = this.parentElement.querySelector('.input-prefix');
            if (prefix) prefix.style.color = '#94a3b8';
        });
    });

    // Phone number validation
    var phoneInput = document.getElementById('userPhoneNumber');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            var value = e.target.value.replace(/\D/g, '');
            if (value.length > 0 && !value.startsWith('01')) {
                value = '01' + value.substring(value.startsWith('0') ? 1 : 0);
            }
            if (value.length > 11) value = value.substring(0, 11);
            e.target.value = value;
        });
    }

    // DOB max date
    var dobInput = document.getElementById('userDateOfBirth');
    if (dobInput) {
        var maxYear = new Date().getFullYear() - 17;
        dobInput.setAttribute('max', maxYear + '-12-31');
        dobInput.setAttribute('min', '1900-01-01');
    }

    // Submit loading state
    var form = document.querySelector('.auth-form');
    var submitBtn = document.getElementById('submitBtn');
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
        });
    }
});
</script>

</body>
</html>
