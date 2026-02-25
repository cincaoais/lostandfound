<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="verify-container">
    <div class="verify-background">
        <div class="welcome-elements">
            <div class="welcome-item item-1">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="welcome-item item-2">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="welcome-item item-3">
                <i class="fas fa-home"></i>
            </div>
            <div class="welcome-item item-4">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <div class="verify-card">
                    <div class="card-header-custom">
                        <div class="success-icon">
                            <i class="fas fa-envelope-open"></i>
                        </div>
                        <h3 class="success-title">{{ __('Welcome to Lost & Found!') }}</h3>
                        <p class="success-subtitle">Just one more step to complete your journey</p>
                    </div>

                    <div class="card-body-custom">
                        <!-- Success Message -->
                        @if (session('status'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- Main Success Message -->
                        <div class="success-message">
                            <div class="message-icon">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="message-content">
                                <h5 class="message-title">Registration Successful!</h5>
                                <p class="message-text">
                                    Your account has been created successfully. We've sent a verification link to your email address to activate your account.
                                </p>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="instructions-card">
                            <h6 class="instructions-title">
                                <i class="fas fa-list-check"></i>
                                Complete Your Registration
                            </h6>
                            <div class="instructions-steps">
                                <div class="step">
                                    <div class="step-number">1</div>
                                    <div class="step-content">
                                        <h6>Check Your Email</h6>
                                        <p>Look for a verification email in your inbox</p>
                                    </div>
                                </div>
                                <div class="step">
                                    <div class="step-number">2</div>
                                    <div class="step-content">
                                        <h6>Click the Verification Link</h6>
                                        <p>Click the "Verify Email Address" button in the email</p>
                                    </div>
                                </div>
                                <div class="step">
                                    <div class="step-number">3</div>
                                    <div class="step-content">
                                        <h6>Start Your Journey</h6>
                                        <p>Return here to login and explore our community</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Troubleshooting -->
                        <div class="troubleshooting-card">
                            <div class="trouble-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <div class="trouble-content">
                                <h6 class="trouble-title">Having Issues?</h6>
                                <p class="trouble-text">
                                    Check your spam/junk folder or contact support if you continue to have problems receiving the verification email.
                                </p>
                            </div>
                        </div>

                        <!-- Navigation -->
                        <div class="navigation-section">
                            <div class="nav-buttons">
                                <a href="{{ route('user.login') }}" class="btn-primary-custom">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Back to Login
                                </a>
                                <a href="{{ url('/') }}" class="btn-outline-custom">
                                    <i class="fas fa-home"></i>
                                    Visit Homepage
                                </a>
                            </div>
                        </div>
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

.verify-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Background with welcome theme */
.verify-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 50%, #d299c2 100%);
    z-index: -1;
}

.welcome-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.welcome-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.15);
    font-size: 2rem;
    animation: welcomeFloat 20s infinite linear;
}

.welcome-item.item-1 {
    top: 15%;
    left: 10%;
    animation-delay: 0s;
}

.welcome-item.item-2 {
    top: 30%;
    right: 15%;
    animation-delay: -5s;
}

.welcome-item.item-3 {
    bottom: 20%;
    left: 15%;
    animation-delay: -10s;
}

.welcome-item.item-4 {
    bottom: 30%;
    right: 10%;
    animation-delay: -15s;
}

@keyframes welcomeFloat {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.15;
    }
    50% {
        transform: translateY(-25px) rotate(180deg);
        opacity: 0.3;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.15;
    }
}

/* Container adjustments for standalone */
.container {
    max-width: 100%;
    padding: 20px;
    width: 100%;
}

/* Card design */
.verify-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    max-width: 440px;
    width: 100%;
    margin: 0 auto;
}

.verify-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header design */
.card-header-custom {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: white;
    text-align: center;
    padding: 1.5rem;
    position: relative;
}

.success-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    color: rgba(255, 255, 255, 0.9);
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

.success-title {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.success-subtitle {
    font-size: 0.85rem;
    opacity: 0.9;
    margin: 0;
    font-weight: 300;
}

/* Body styles */
.card-body-custom {
    padding: 1.5rem;
}

/* Alert */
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

/* Success message */
.success-message {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border: 1px solid #0ea5e9;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.message-icon {
    font-size: 2rem;
    color: #0ea5e9;
    flex-shrink: 0;
}

.message-content {
    flex: 1;
}

.message-title {
    color: #0ea5e9;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.message-text {
    color: #0c4a6e;
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.5;
}

/* Instructions card */
.instructions-card {
    background: rgba(168, 237, 234, 0.1);
    border: 1px solid rgba(168, 237, 234, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.instructions-title {
    color: #0891b2;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.instructions-steps {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.step {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.step-number {
    width: 2rem;
    height: 2rem;
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.step-content {
    flex: 1;
}

.step-content h6 {
    color: #374151;
    font-weight: 600;
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.step-content p {
    color: #6b7280;
    margin: 0;
    font-size: 0.85rem;
}

/* Troubleshooting card */
.troubleshooting-card {
    background: rgba(253, 230, 138, 0.1);
    border: 1px solid rgba(253, 230, 138, 0.3);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.trouble-icon {
    font-size: 1.5rem;
    color: #d97706;
    flex-shrink: 0;
}

.trouble-content {
    flex: 1;
}

.trouble-title {
    color: #d97706;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.trouble-text {
    color: #92400e;
    margin: 0;
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Navigation */
.navigation-section {
    border-top: 1px solid #e5e7eb;
    padding-top: 1.5rem;
}

.nav-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn-primary-custom {
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(168, 237, 234, 0.3);
    color: white;
}

.btn-outline-custom {
    padding: 0.75rem 1.5rem;
    border: 2px solid #6b7280;
    border-radius: 8px;
    background: transparent;
    color: #6b7280;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-outline-custom:hover {
    background: #6b7280;
    color: white;
    transform: translateY(-2px);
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
    
    .success-title {
        font-size: 1.4rem;
    }
    
    .success-icon {
        font-size: 2.5rem;
    }
    
    .nav-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-primary-custom,
    .btn-outline-custom {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 10px;
    }
    
    .verify-card {
        margin: 0.5rem;
        border-radius: 16px;
    }
    
    .card-header-custom {
        padding: 1.25rem;
    }
    
    .card-body-custom {
        padding: 1.25rem;
    }
    
    .success-message {
        flex-direction: column;
        text-align: center;
    }
    
    .message-icon {
        font-size: 1.5rem;
    }
    
    .troubleshooting-card {
        flex-direction: column;
        text-align: center;
    }
    
    .trouble-icon {
        font-size: 1.5rem;
    }
}
</style>

</body>
</html>