<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Answer Security Questions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="security-container">
    <div class="security-background">
        <div class="verification-elements">
            <div class="verification-item item-1">
                <i class="fas fa-question-circle"></i>
            </div>
            <div class="verification-item item-2">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="verification-item item-3">
                <i class="fas fa-lock"></i>
            </div>
            <div class="verification-item item-4">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="security-card">
                    <div class="card-header-custom">
                        <div class="security-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="security-title">{{ __('Security Verification') }}</h3>
                        <p class="security-subtitle">Answer your security questions to proceed</p>
                    </div>

                    <div class="card-body-custom">
                        <!-- Email Info -->
                        <div class="email-info">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h6 class="info-title">Verifying Identity For:</h6>
                                <p class="info-email">{{ $email }}</p>
                            </div>
                        </div>

                        

                        @if(!session('reset_user_id'))
                            <div class="session-expired">
                                <div class="expired-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="expired-content">
                                    <h6 class="expired-title">Session Expired</h6>
                                    <p class="expired-message">Your session has expired. Please start the password reset process again.</p>
                                    <a href="{{ route('password.request') }}" class="btn-primary-custom">
                                        <i class="fas fa-redo"></i>
                                        Start Over
                                    </a>
                                </div>
                            </div>
                        @else
                            <form method="POST" action="{{ route('password.verify.security') }}" id="securityForm" class="security-form">
                                @csrf
                            
                                <!-- Security Question 1 -->
                                <div class="form-section">
                                    <h6 class="question-label">
                                        <i class="fas fa-question-circle"></i>
                                        {{ __('Security Question 1') }}
                                    </h6>
                                    <div class="question-display">
                                        {{ $securityQuestion1 }}
                                    </div>
                                    <div class="form-group-custom">
                                        <div class="input-wrapper">
                                            <div class="input-icon">
                                                <i class="fas fa-comment"></i>
                                            </div>
                                            <input id="security_answer_1" type="text" 
                                                   class="form-control-custom @error('security_answer_1') is-invalid @enderror" 
                                                   name="security_answer_1" 
                                                   required 
                                                   autocomplete="off"
                                                   placeholder="Enter your answer">
                                        </div>
                                        @error('security_answer_1')
                                            <div class="error-message">
                                                <i class="fas fa-exclamation-circle"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Security Question 2 -->
                                <div class="form-section">
                                    <h6 class="question-label">
                                        <i class="fas fa-question-circle"></i>
                                        {{ __('Security Question 2') }}
                                    </h6>
                                    <div class="question-display">
                                        {{ $securityQuestion2 }}
                                    </div>
                                    <div class="form-group-custom">
                                        <div class="input-wrapper">
                                            <div class="input-icon">
                                                <i class="fas fa-comment"></i>
                                            </div>
                                            <input id="security_answer_2" type="text" 
                                                   class="form-control-custom @error('security_answer_2') is-invalid @enderror" 
                                                   name="security_answer_2" 
                                                   required 
                                                   autocomplete="off"
                                                   placeholder="Enter your answer">
                                        </div>
                                        @error('security_answer_2')
                                            <div class="error-message">
                                                <i class="fas fa-exclamation-circle"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Security Note -->
                                <div class="security-note">
                                    <div class="note-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="note-content">
                                        <h6 class="note-title">Important:</h6>
                                        <p class="note-text">Answers are case-sensitive and must match exactly what you entered during registration.</p>
                                    </div>
                                </div>

                                <!-- Verify Button -->
                                <div class="form-group-custom">
                                    <button type="submit" class="btn-primary-custom">
                                        <span class="btn-text">
                                            <i class="fas fa-check-circle"></i>
                                            {{ __('Verify Answers') }}
                                        </span>
                                        <div class="btn-shine"></div>
                                    </button>
                                </div>

                                <!-- Navigation -->
                                <div class="navigation-section">
                                    <div class="nav-buttons">
                                        <a href="{{ route('password.cancel') }}" class="btn-secondary-custom">
                                            <i class="fas fa-times"></i>
                                            Cancel
                                        </a>
                                        <a href="{{ route('password.request') }}" class="btn-link-custom">
                                            <i class="fas fa-arrow-left"></i>
                                            Back
                                        </a>
                                    </div>
                                </div>
                            </form>
                        @endif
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

.security-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

/* Background with security theme */
.security-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #ffc107 0%, #ff8c00 50%, #ff6b6b 100%);
    z-index: -1;
}

.verification-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.verification-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 2rem;
    animation: verificationFloat 30s infinite linear;
}

.verification-item.item-1 {
    top: 15%;
    left: 10%;
    animation-delay: 0s;
}

.verification-item.item-2 {
    top: 25%;
    right: 15%;
    animation-delay: -7s;
}

.verification-item.item-3 {
    bottom: 20%;
    left: 15%;
    animation-delay: -14s;
}

.verification-item.item-4 {
    bottom: 30%;
    right: 10%;
    animation-delay: -21s;
}

@keyframes verificationFloat {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.1;
    }
    50% {
        transform: translateY(-40px) rotate(180deg);
        opacity: 0.3;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.1;
    }
}

/* Card design */
.security-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    max-width: 540px;
    margin: 2rem auto;
}

.security-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header design */
.card-header-custom {
    background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
    color: white;
    text-align: center;
    padding: 1.5rem;
    position: relative;
}

.security-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    color: rgba(255, 255, 255, 0.9);
}

.security-title {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.security-subtitle {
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

.form-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 193, 7, 0.05);
    border-radius: 12px;
    border: 1px solid rgba(255, 193, 7, 0.1);
}

.question-label {
    color: #ffc107;
    font-weight: 600;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
}

.question-display {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(255, 193, 7, 0.2);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    font-weight: 600;
    color: #374151;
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
    color: #ffc107;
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
    border-color: #ffc107;
    background: white;
    box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.1);
}

.form-control-custom:focus + .input-icon {
    color: #ffc107;
}

.form-control-custom.is-invalid {
    border-color: #ef4444;
}

.error-message {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Email info */
.email-info {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border: 1px solid #3b82f6;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.info-icon {
    font-size: 1.5rem;
    color: #2563eb;
    flex-shrink: 0;
}

.info-content {
    flex: 1;
}

.info-title {
    color: #2563eb;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.info-email {
    color: #1e40af;
    margin: 0;
    font-weight: 600;
    font-size: 0.95rem;
}

/* Debug info */
.debug-info {
    background: rgba(107, 114, 128, 0.1);
    border: 1px solid rgba(107, 114, 128, 0.2);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.debug-title {
    color: #374151;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
}

.debug-content p {
    margin: 0.25rem 0;
    font-size: 0.8rem;
    color: #6b7280;
}

/* Session expired */
.session-expired {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border: 1px solid #f87171;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
}

.expired-icon {
    font-size: 3rem;
    color: #dc2626;
    margin-bottom: 1rem;
}

.expired-title {
    color: #dc2626;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.expired-message {
    color: #7f1d1d;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

/* Security note */
.security-note {
    background: rgba(253, 230, 138, 0.2);
    border: 1px solid rgba(253, 230, 138, 0.4);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.note-icon {
    font-size: 1.5rem;
    color: #d97706;
    flex-shrink: 0;
    margin-top: 0.25rem;
}

.note-content {
    flex: 1;
}

.note-title {
    color: #d97706;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.note-text {
    color: #92400e;
    margin: 0;
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Buttons */
.btn-primary-custom {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(255, 193, 7, 0.3);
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

.btn-secondary-custom {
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

.btn-secondary-custom:hover {
    background: #6b7280;
    color: white;
    transform: translateY(-1px);
}

.btn-link-custom {
    color: #6b7280;
    text-decoration: none;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-link-custom:hover {
    color: #ffc107;
    transform: translateY(-1px);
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
    flex-wrap: wrap;
}

/* Responsive design */
@media (max-width: 768px) {
    .card-header-custom {
        padding: 1.25rem;
    }
    
    .card-body-custom {
        padding: 1.25rem;
    }
    
    .security-title {
        font-size: 1.3rem;
    }
    
    .security-icon {
        font-size: 2rem;
    }
    
    .form-section {
        padding: 1rem;
    }
    
    .email-info, .security-note {
        flex-direction: column;
        text-align: center;
    }
    
    .info-icon, .note-icon {
        margin-top: 0;
    }
    
    .nav-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-secondary-custom, .btn-link-custom {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .security-card {
        margin: 1rem;
        border-radius: 16px;
    }
    
    .card-header-custom {
        padding: 1rem;
    }
    
    .card-body-custom {
        padding: 1rem;
    }
    
    .form-section {
        padding: 0.75rem;
    }
    
    .form-control-custom {
        font-size: 16px; /* Prevents zoom on iOS */
    }
}
</style>

</body>
</html>