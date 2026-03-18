<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lost & Found System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            <p class="brand-tagline">Reuniting people with what matters most</p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="feature-text">
                        <strong>Report & Track</strong>
                        <span>Easily report lost or found items</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <div class="feature-text">
                        <strong>Smart Matching</strong>
                        <span>Get notified when matches are found</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-handshake"></i></div>
                    <div class="feature-text">
                        <strong>Secure Claims</strong>
                        <span>Verified process to reclaim items</span>
                    </div>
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
                <!-- Mobile Logo (only shows on small screens) -->
                <div class="mobile-logo">
                    <div class="mobile-logo-icon"><i class="fas fa-search-location"></i></div>
                    <span>Lost & Found</span>
                </div>

                <div class="form-header">
                    <h2>Welcome back</h2>
                    <p>Sign in to your account to continue</p>
                </div>

                {{-- Lockout Warning --}}
                @if ($errors->has('email') && str_contains($errors->first('email'), 'Too many failed login attempts'))
                    <div class="alert alert-lockout">
                        <div class="alert-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="alert-body">
                            <strong>Account Temporarily Secured</strong>
                            <p>{{ $errors->first('email') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Credential Error --}}
                @if ($errors->has('email') && !str_contains($errors->first('email'), 'Too many failed login attempts'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $errors->first('email') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.login.submit') }}" class="auth-form">
                    @csrf

                    <!-- Email -->
                    <div class="form-field">
                        <label for="email">Email Address</label>
                        <div class="input-group">
                            <span class="input-prefix"><i class="fas fa-envelope"></i></span>
                            <input id="email" type="email"
                                   class="input @error('email') input-error @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required autocomplete="email" autofocus
                                   placeholder="you@example.com">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-field">
                        <div class="label-row">
                            <label for="password">Password</label>
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-prefix"><i class="fas fa-lock"></i></span>
                            <input id="password" type="password"
                                   class="input @error('password') input-error @enderror"
                                   name="password"
                                   required autocomplete="current-password"
                                   placeholder="Enter your password">
                            <button type="button" class="input-suffix toggle-pw" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="form-field">
                        <label class="checkbox-wrap">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                            Remember me
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-primary"
                            @if($errors->has('email') && str_contains($errors->first('email'), 'Too many failed login attempts')) disabled @endif>
                        @if($errors->has('email') && str_contains($errors->first('email'), 'Too many failed login attempts'))
                            <i class="fas fa-lock"></i> Account Secured
                        @else
                            Sign In <i class="fas fa-arrow-right"></i>
                        @endif
                    </button>
                </form>

                <div class="divider"><span>New here?</span></div>

                <a href="{{ route('register.form') }}" class="btn-outline">
                    <i class="fas fa-user-plus"></i> Create an Account
                </a>

                <div class="back-link">
                    <a href="{{ url('/') }}"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
                </div>

                {{-- Dev Mode Quick Login --}}
                @if(app()->environment('local'))
                <div class="dev-section">
                    <div class="dev-label"><i class="fas fa-code"></i> Dev Mode &mdash; Quick Login</div>
                    <form method="POST" action="{{ route('dev.login') }}" id="devLoginForm">
                        @csrf
                        <input type="hidden" name="email" id="devEmail">
                    </form>
                    <div class="dev-grid">
                        <button type="button" class="dev-btn" onclick="devLogin('john@example.com')">
                            <span class="dev-avatar" style="background:#667eea;">JD</span>
                            <span>John</span>
                        </button>
                        <button type="button" class="dev-btn" onclick="devLogin('jane@example.com')">
                            <span class="dev-avatar" style="background:#e84393;">JS</span>
                            <span>Jane</span>
                        </button>
                        <button type="button" class="dev-btn" onclick="devLogin('ahmad@example.com')">
                            <span class="dev-avatar" style="background:#00b894;">AR</span>
                            <span>Ahmad</span>
                        </button>
                        <button type="button" class="dev-btn" onclick="devLogin('siti@example.com')">
                            <span class="dev-avatar" style="background:#fdcb6e;color:#333;">SA</span>
                            <span>Siti</span>
                        </button>
                    </div>
                </div>
                @endif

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

/* ========== LAYOUT: SPLIT SCREEN ========== */
.page-wrapper {
    display: flex;
    min-height: 100vh;
}

/* --- LEFT: BRANDING --- */
.branding-panel {
    position: relative;
    flex: 0 0 480px;
    background: linear-gradient(160deg, #4f46e5 0%, #7c3aed 40%, #a855f7 100%);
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
    font-size: 1rem;
    opacity: 0.85;
    font-weight: 300;
    margin-bottom: 3rem;
}

.feature-list {
    text-align: left;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 1rem;
    background: rgba(255,255,255,0.08);
    border-radius: 12px;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255,255,255,0.1);
    transition: background 0.2s;
}

.feature-item:hover {
    background: rgba(255,255,255,0.14);
}

.feature-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.15);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.feature-text strong {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
}

.feature-text span {
    font-size: 0.8rem;
    opacity: 0.75;
}

/* Decorative circles */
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

/* --- RIGHT: FORM --- */
.form-panel {
    flex: 1;
    display: flex;
    align-items: stretch;
    background: #f8fafc;
}

.form-scroll-area {
    flex: 1;
    overflow-y: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.form-container {
    width: 100%;
    max-width: 440px;
}

/* Mobile logo hidden on desktop */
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
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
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
    margin-bottom: 2rem;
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
    align-items: center;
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

.alert-lockout {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
}

.alert-lockout .alert-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
    color: #d97706;
}

.alert-lockout .alert-body strong {
    display: block;
    margin-bottom: 0.25rem;
}

.alert-lockout .alert-body p {
    margin: 0;
    font-size: 0.85rem;
}

/* ========== FORM FIELDS ========== */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.form-field label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.5rem;
}

.label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.label-row label {
    margin-bottom: 0;
}

.forgot-link {
    font-size: 0.8rem;
    font-weight: 500;
    color: #6366f1;
    text-decoration: none;
    transition: color 0.2s;
}

.forgot-link:hover { color: #4338ca; }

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
    width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 0.95rem;
    pointer-events: none;
    transition: color 0.2s;
}

.input {
    width: 100%;
    padding: 0.8rem 0.8rem 0.8rem 3rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: inherit;
    background: white;
    color: #1e293b;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}

.input::placeholder { color: #cbd5e1; }

.input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
}

.input:focus ~ .input-prefix,
.input:focus + .input-prefix { color: #6366f1; }

.input-error { border-color: #f87171; }

.input-suffix {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: none;
    border: none;
    color: #94a3b8;
    font-size: 0.95rem;
    cursor: pointer;
    transition: color 0.2s;
}

.input-suffix:hover { color: #6366f1; }

/* Adjust input padding when suffix exists */
.input-group:has(.input-suffix) .input {
    padding-right: 3rem;
}

.field-error {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.375rem;
    font-size: 0.8rem;
    color: #ef4444;
}

/* ========== CHECKBOX ========== */
.checkbox-wrap {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 400;
    color: #475569;
    user-select: none;
}

.checkbox-wrap input { display: none; }

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #cbd5e1;
    border-radius: 6px;
    flex-shrink: 0;
    position: relative;
    transition: all 0.2s;
}

.checkmark::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 6px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
    opacity: 0;
    transition: opacity 0.15s;
}

.checkbox-wrap input:checked + .checkmark {
    background: #6366f1;
    border-color: #6366f1;
}

.checkbox-wrap input:checked + .checkmark::after { opacity: 1; }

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
    margin-top: 0.25rem;
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(79,70,229,0.35);
}

.btn-primary:active:not(:disabled) { transform: translateY(0); }

.btn-primary:disabled {
    background: #94a3b8;
    cursor: not-allowed;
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

/* ========== DEV MODE ========== */
.dev-section {
    margin-top: 2rem;
    border: 2px dashed #c7d2fe;
    border-radius: 12px;
    overflow: hidden;
    background: #f5f3ff;
}

.dev-label {
    padding: 0.625rem 1rem;
    background: #ede9fe;
    font-size: 0.8rem;
    font-weight: 600;
    color: #6366f1;
    text-align: center;
}

.dev-grid {
    display: flex;
    justify-content: center;
    gap: 1rem;
    padding: 1rem;
    flex-wrap: wrap;
}

.dev-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.375rem;
    background: none;
    border: none;
    cursor: pointer;
    transition: transform 0.15s;
    font-family: inherit;
}

.dev-btn:hover { transform: translateY(-2px); }

.dev-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.85rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    transition: box-shadow 0.15s;
}

.dev-btn:hover .dev-avatar {
    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
}

.dev-btn span:last-child {
    font-size: 0.75rem;
    color: #475569;
    font-weight: 500;
}

/* ========== DARK MODE ========== */
/* Detect from localStorage (matches main app) or OS preference */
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
body.dark-mode .form-header p {
    color: #94a3b8;
}

html.dark .form-field label,
body.dark-mode .form-field label {
    color: #cbd5e1;
}

html.dark .input,
body.dark-mode .input {
    background: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
}

html.dark .input::placeholder,
body.dark-mode .input::placeholder {
    color: #64748b;
}

html.dark .input:focus,
body.dark-mode .input:focus {
    border-color: #818cf8;
    box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
}

html.dark .input-prefix,
body.dark-mode .input-prefix {
    color: #64748b;
}

html.dark .input-suffix,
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

html.dark .forgot-link,
body.dark-mode .forgot-link {
    color: #818cf8;
}

html.dark .forgot-link:hover,
body.dark-mode .forgot-link:hover {
    color: #a5b4fc;
}

html.dark .alert-error,
body.dark-mode .alert-error {
    background: #450a0a;
    border-color: #7f1d1d;
    color: #fca5a5;
}

html.dark .alert-lockout,
body.dark-mode .alert-lockout {
    background: #451a03;
    border-color: #78350f;
    color: #fcd34d;
}

html.dark .dev-section,
body.dark-mode .dev-section {
    border-color: #3730a3;
    background: #1e1b4b;
}

html.dark .dev-label,
body.dark-mode .dev-label {
    background: #312e81;
    color: #a5b4fc;
}

html.dark .dev-btn span:last-child,
body.dark-mode .dev-btn span:last-child {
    color: #94a3b8;
}

html.dark .mobile-logo span,
body.dark-mode .mobile-logo span {
    color: #f1f5f9;
}

html.dark .field-error,
body.dark-mode .field-error {
    color: #fca5a5;
}

/* OS-level dark mode fallback */
@media (prefers-color-scheme: dark) {
    body:not(.light-mode) { background: #0f172a; color: #e2e8f0; }
    body:not(.light-mode) .form-panel { background: #0f172a; }
    body:not(.light-mode) .form-header h2 { color: #f1f5f9; }
    body:not(.light-mode) .form-header p { color: #94a3b8; }
    body:not(.light-mode) .form-field label { color: #cbd5e1; }
    body:not(.light-mode) .input { background: #1e293b; border-color: #334155; color: #e2e8f0; }
    body:not(.light-mode) .input::placeholder { color: #64748b; }
    body:not(.light-mode) .input:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129,140,248,0.15); }
    body:not(.light-mode) .input-prefix, body:not(.light-mode) .input-suffix { color: #64748b; }
    body:not(.light-mode) .checkbox-wrap { color: #94a3b8; }
    body:not(.light-mode) .checkmark { border-color: #475569; }
    body:not(.light-mode) .btn-outline { background: #1e293b; border-color: #334155; color: #cbd5e1; }
    body:not(.light-mode) .btn-outline:hover { border-color: #818cf8; color: #818cf8; background: #1e1b4b; }
    body:not(.light-mode) .divider { color: #64748b; }
    body:not(.light-mode) .divider::before, body:not(.light-mode) .divider::after { background: #334155; }
    body:not(.light-mode) .back-link a { color: #94a3b8; }
    body:not(.light-mode) .forgot-link { color: #818cf8; }
    body:not(.light-mode) .alert-error { background: #450a0a; border-color: #7f1d1d; color: #fca5a5; }
    body:not(.light-mode) .alert-lockout { background: #451a03; border-color: #78350f; color: #fcd34d; }
    body:not(.light-mode) .dev-section { border-color: #3730a3; background: #1e1b4b; }
    body:not(.light-mode) .dev-label { background: #312e81; color: #a5b4fc; }
    body:not(.light-mode) .dev-btn span:last-child { color: #94a3b8; }
    body:not(.light-mode) .mobile-logo span { color: #f1f5f9; }
    body:not(.light-mode) .field-error { color: #fca5a5; }
}

/* ========== RESPONSIVE ========== */

/* Tablet: narrower branding panel */
@media (max-width: 1024px) {
    .branding-panel { flex: 0 0 380px; }
    .branding-content { padding: 2.5rem 2rem; }
    .brand-title { font-size: 1.75rem; }
}

/* Mobile: single column */
@media (max-width: 768px) {
    .page-wrapper { flex-direction: column; }

    .branding-panel { display: none; }

    .mobile-logo { display: flex; }

    .form-panel { min-height: 100vh; }

    .form-scroll-area {
        padding: 1.5rem;
        align-items: flex-start;
        padding-top: 2rem;
    }

    .form-container { max-width: 100%; }

    .form-header h2 { font-size: 1.5rem; }
}

/* Small mobile */
@media (max-width: 480px) {
    .form-scroll-area { padding: 1.25rem; }

    .form-header h2 { font-size: 1.35rem; }

    .dev-grid { gap: 0.75rem; }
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

    // Focus visual: color the prefix icon on focus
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
});

function devLogin(email) {
    document.getElementById('devEmail').value = email;
    document.getElementById('devLoginForm').submit();
}
</script>

</body>
</html>
