<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="password-container">
    <div class="password-background">
        <div class="recovery-elements">
            <div class="recovery-item item-1">
                <i class="fas fa-key"></i>
            </div>
            <div class="recovery-item item-2">
                <i class="fas fa-unlock-alt"></i>
            </div>
            <div class="recovery-item item-3">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="recovery-item item-4">
                <i class="fas fa-lock"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <div class="password-card">
                    <div class="card-header-custom">
                        <div class="reset-icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <h3 class="reset-title">{{ __('Password Recovery') }}</h3>
                        <p class="reset-subtitle">Secure access to your Lost & Found account</p>
                    </div>

                    <div class="card-body-custom">
                        <!-- Success Message -->
                        @if (session('status'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- Info Message -->
                        <div class="recovery-info">
                            <div class="info-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="info-content">
                                <h6 class="info-title">How Password Recovery Works</h6>
                                <div class="recovery-steps">
                                    <div class="step">
                                        <span class="step-number">1</span>
                                        <span class="step-text">Enter your email address</span>
                                    </div>
                                    <div class="step">
                                        <span class="step-number">2</span>
                                        <span class="step-text">Answer security questions</span>
                                    </div>
                                    <div class="step">
                                        <span class="step-number">3</span>
                                        <span class="step-text">Create a new password</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('password.check.email') }}" class="recovery-form">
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
                                @error('email')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <small class="input-help">We'll verify your identity using security questions</small>
                            </div>

                            <!-- Continue Button -->
                            <div class="form-group-custom">
                                <button type="submit" class="btn-primary-custom">
                                    <span class="btn-text">
                                        <i class="fas fa-arrow-right"></i>
                                        {{ __('Continue Recovery') }}
                                    </span>
                                    <div class="btn-shine"></div>
                                </button>
                            </div>

                            <!-- Back to Login -->
                            <div class="form-group-custom text-center">
                                <div class="divider">
                                    <span class="divider-text">Remember your password?</span>
                                </div>
                                <a href="{{ route('user.login') }}" class="btn-outline-custom">
                                    <i class="fas fa-arrow-left"></i>
                                    Back to Login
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

.password-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

/* Background with recovery theme */
.password-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    z-index: -1;
}

.recovery-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.recovery-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 2rem;
    animation: recoveryFloat 25s infinite linear;
}

.recovery-item.item-1 {
    top: 15%;
    left: 10%;
    animation-delay: 0s;
}

.recovery-item.item-2 {
    top: 25%;
    right: 15%;
    animation-delay: -6s;
}

.recovery-item.item-3 {
    bottom: 20%;
    left: 20%;
    animation-delay: -12s;
}

.recovery-item.item-4 {
    bottom: 30%;
    right: 10%;
    animation-delay: -18s;
}

@keyframes recoveryFloat {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.1;
    }
    50% {
        transform: translateY(-35px) rotate(180deg);
        opacity: 0.3;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.1;
    }
}

/* Card design */
.password-card {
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

.password-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header design */
.card-header-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-align: center;
    padding: 1.5rem;
    position: relative;
}

.reset-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    color: rgba(255, 255, 255, 0.9);
}

.reset-title {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.reset-subtitle {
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
    color: #667eea;
    z-index: 2;
    transition: color 0.3s ease;
}

.form-control-custom {
    width: 100%;
    padding: 1rem 1rem 1rem 3rem;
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

.alert-success {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    border: 1px solid #4ade80;
    color: #166534;
}

/* Recovery info */
.recovery-info {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border: 1px solid #3b82f6;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.info-icon {
    font-size: 1.5rem;
    color: #2563eb;
    flex-shrink: 0;
    margin-top: 0.25rem;
}

.info-content {
    flex: 1;
}

.info-title {
    color: #2563eb;
    font-weight: 600;
    margin-bottom: 0.75rem;
    font-size: 1rem;
}

.recovery-steps {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.step {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: #1e40af;
    font-size: 0.85rem;
}

.step-number {
    width: 1.5rem;
    height: 1.5rem;
    background: #2563eb;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.75rem;
    flex-shrink: 0;
}

.step-text {
    flex: 1;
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

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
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
    .card-header-custom {
        padding: 1.25rem;
    }
    
    .card-body-custom {
        padding: 1.25rem;
    }
    
    .reset-title {
        font-size: 1.3rem;
    }
    
    .reset-icon {
        font-size: 2rem;
    }
    
    .recovery-info {
        flex-direction: column;
        text-align: center;
    }
    
    .info-icon {
        margin-top: 0;
    }
    
    .recovery-steps {
        align-items: center;
    }
    
    .step {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .password-card {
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
        font-size: 16px; /* Prevents zoom on iOS */
    }
}
</style>

</body>
</html>