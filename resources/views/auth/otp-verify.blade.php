<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Identity</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div class="otp-container">
    <div class="otp-background">
        <div class="security-elements">
            <div class="security-item item-1">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="security-item item-2">
                <i class="fas fa-lock"></i>
            </div>
            <div class="security-item item-3">
                <i class="fas fa-key"></i>
            </div>
            <div class="security-item item-4">
                <i class="fas fa-home"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <div class="otp-card">
                    <div class="card-header-custom">
                        <div class="security-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="security-title">Security Verification</h3>
                        <p class="security-subtitle">Protecting your Lost & Found account</p>
                    </div>

                    <div class="card-body-custom">
                        <!-- Success Message -->
                        @if (session('message'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                {{ session('message') }}
                            </div>
                        @endif

                        <!-- Info Message -->
                        <div class="verification-info">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h6 class="info-title">Verification Code Sent</h6>
                                <p class="info-message">
                                    We've sent a 6-digit security code to: <strong>{{ $email }}</strong>
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('otp.verify.submit') }}" id="otpForm" class="otp-form">
                            @csrf
                            
                            <!-- OTP Code Field -->
                            <div class="form-group-custom">
                                <label for="otp_code" class="form-label-custom">Verification Code</label>
                                <div class="otp-input-wrapper">
                                    <div class="input-icon">
                                        <i class="fas fa-key"></i>
                                    </div>
                                    <input id="otp_code" type="text" 
                                           class="otp-input @error('otp_code') is-invalid @enderror" 
                                           name="otp_code" 
                                           required 
                                           maxlength="6"
                                           placeholder="000000"
                                           autocomplete="off">
                                    @error('otp_code')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle"></i>
                                            Invalid OTP code. Please try again.
                                        </div>
                                    @enderror
                                </div>
                                <small class="input-help">Enter the 6-digit code from your email</small>
                            </div>

                            <!-- Verify Button -->
                            <div class="form-group-custom">
                                <button type="submit" class="btn-primary-custom" id="verifyBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-check-circle"></i>
                                        Verify & Continue
                                    </span>
                                    <div class="btn-shine"></div>
                                </button>
                            </div>

                            <!-- Resend OTP -->
                            <div class="resend-section">
                                <p class="resend-text">Didn't receive the code?</p>
                                <button type="button" class="btn-outline-custom" id="resendBtn" onclick="resendOTP()">
                                    <i class="fas fa-redo"></i>
                                    Resend Code
                                </button>
                            </div>

                            <!-- Navigation -->
                            <div class="navigation-section">
                                <div class="nav-buttons">
                                    <a href="{{ route('otp.cancel') }}" class="btn-secondary-custom">
                                        <i class="fas fa-times"></i>
                                        Cancel
                                    </a>
                                    <a href="{{ route('user.login') }}" class="btn-link-custom">
                                        <i class="fas fa-arrow-left"></i>
                                        Back to Login
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Timer Display -->
                <div class="timer-display">
                    <i class="fas fa-clock"></i>
                    Code expires in: <span id="timer">10:00</span>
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

.otp-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Background with security theme */
.otp-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #4facfe 100%);
    z-index: -1;
}

.security-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.security-item {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 2rem;
    animation: securityFloat 25s infinite linear;
}

.security-item.item-1 {
    top: 15%;
    left: 10%;
    animation-delay: 0s;
}

.security-item.item-2 {
    top: 30%;
    right: 15%;
    animation-delay: -6s;
}

.security-item.item-3 {
    bottom: 20%;
    left: 20%;
    animation-delay: -12s;
}

.security-item.item-4 {
    bottom: 30%;
    right: 10%;
    animation-delay: -18s;
}

@keyframes securityFloat {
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

/* Container adjustments for standalone */
.container {
    max-width: 100%;
    padding: 20px;
    width: 100%;
}

/* Card design */
.otp-card {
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

.otp-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
}

/* Header design */
.card-header-custom {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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

.form-label-custom {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

/* Alerts and messages */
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

.verification-info {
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
    font-size: 1rem;
}

.info-message {
    color: #1e40af;
    margin: 0;
    font-size: 0.9rem;
}

/* OTP Input */
.otp-input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #f093fb;
    z-index: 2;
    font-size: 1.1rem;
}

.otp-input {
    width: 100%;
    padding: 1.2rem 1rem 1.2rem 3rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1.4rem;
    background: #f9fafb;
    transition: all 0.3s ease;
    outline: none;
    text-align: center;
    letter-spacing: 0.5em;
    font-weight: 600;
}

.otp-input:focus {
    border-color: #f093fb;
    background: white;
    box-shadow: 0 0 0 4px rgba(240, 147, 251, 0.1);
}

.otp-input.is-invalid {
    border-color: #ef4444;
}

.input-help {
    color: #6b7280;
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: block;
    text-align: center;
}

.error-message {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Buttons */
.btn-primary-custom {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
    box-shadow: 0 15px 35px rgba(240, 147, 251, 0.3);
}

.btn-primary-custom:disabled {
    background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
    cursor: not-allowed;
    opacity: 0.7;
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

.btn-outline-custom {
    padding: 0.75rem 1.5rem;
    border: 2px solid #f093fb;
    border-radius: 8px;
    background: transparent;
    color: #f093fb;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-outline-custom:hover {
    background: #f093fb;
    color: white;
    transform: translateY(-1px);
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
    color: #f093fb;
    transform: translateY(-1px);
}

/* Sections */
.resend-section {
    text-align: center;
    margin-bottom: 1.5rem;
}

.resend-text {
    color: #6b7280;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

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

.timer-display {
    text-align: center;
    margin-top: 1rem;
    color: #6b7280;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

#timer {
    font-weight: 600;
    color: #f093fb;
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
    
    .security-title {
        font-size: 1.4rem;
    }
    
    .security-icon {
        font-size: 2.5rem;
    }
    
    .nav-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .nav-buttons .btn-secondary-custom,
    .nav-buttons .btn-link-custom {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 10px;
    }
    
    .otp-card {
        margin: 0.5rem;
        border-radius: 16px;
    }
    
    .card-header-custom {
        padding: 1.25rem;
    }
    
    .card-body-custom {
        padding: 1.25rem;
    }
    
    .verification-info {
        padding: 1rem;
        flex-direction: column;
        text-align: center;
    }
    
    .info-icon {
        font-size: 1.5rem;
    }
    
    .otp-input {
        font-size: 1.2rem;
        padding: 1rem;
        letter-spacing: 0.3em;
    }
}

/* Loading states */
.btn-primary-custom.loading {
    pointer-events: none;
}

.btn-primary-custom.loading .btn-text {
    opacity: 0.7;
}

.btn-outline-custom.loading {
    pointer-events: none;
    opacity: 0.7;
}

/* Timer states */
.timer-display.warning #timer {
    color: #f59e0b;
}

.timer-display.danger #timer {
    color: #ef4444;
    animation: pulse 1s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Verifying animation */
.btn-primary-custom.verifying {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    pointer-events: none;
}

.btn-primary-custom.verifying .btn-text i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp_code');
    const verifyBtn = document.getElementById('verifyBtn');
    const resendBtn = document.getElementById('resendBtn');
    const timerElement = document.getElementById('timer');
    const otpForm = document.getElementById('otpForm');

    if (otpInput) {
        // Auto-focus OTP input
        otpInput.focus();
        
        // Add input formatting for OTP
        otpInput.addEventListener('input', function(e) {
            // Only allow numbers
            let value = e.target.value.replace(/[^0-9]/g, '');
            
            // Limit to 6 digits
            if (value.length > 6) {
                value = value.substring(0, 6);
            }
            
            e.target.value = value;
            
            // Show verifying state when 6 digits are entered
            if (value.length === 6 && verifyBtn && !verifyBtn.disabled) {
                showVerifyingState();
                
                // Auto-submit after short delay
                setTimeout(() => {
                    otpForm.submit();
                }, 500);
            }
        });
        
        // Prevent paste of non-numeric content
        otpInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const numericPaste = paste.replace(/[^0-9]/g, '').substring(0, 6);
            this.value = numericPaste;
            
            // Show verifying state if 6 digits
            if (numericPaste.length === 6 && verifyBtn && !verifyBtn.disabled) {
                showVerifyingState();
                
                setTimeout(() => {
                    otpForm.submit();
                }, 500);
            }
        });
    }
    
    // Show verifying state
    function showVerifyingState() {
        if (verifyBtn) {
            verifyBtn.disabled = true;
            verifyBtn.classList.add('verifying');
            verifyBtn.innerHTML = '<span class="btn-text"><i class="fas fa-spinner fa-spin"></i>Verifying...</span>';
        }
    }
    
    // Countdown timer for OTP expiration
    if (timerElement) {
        let timeLeft = {{ $remaining_seconds ?? 600 }}; // 10 minutes in seconds
        
        const countdown = setInterval(function() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            timerElement.textContent = 
                String(minutes).padStart(2, '0') + ':' + 
                String(seconds).padStart(2, '0');
            
            // Change color when time is running low
            const timerDisplay = timerElement.closest('.timer-display');
            if (timeLeft <= 60) {
                timerDisplay.classList.add('danger');
                timerDisplay.classList.remove('warning');
            } else if (timeLeft <= 300) { // 5 minutes
                timerDisplay.classList.add('warning');
                timerDisplay.classList.remove('danger');
            }
            
            if (timeLeft <= 0) {
                clearInterval(countdown);
                timerElement.textContent = 'Expired';
                timerDisplay.classList.add('danger');
                
                // Disable form
                if (verifyBtn) {
                    verifyBtn.disabled = true;
                    verifyBtn.innerHTML = '<span class="btn-text"><i class="fas fa-times-circle"></i>Code Expired</span>';
                }
                if (otpInput) {
                    otpInput.disabled = true;
                }
                if (resendBtn) {
                    resendBtn.disabled = true;
                }
                
                // Show expired message
                const expiredAlert = document.createElement('div');
                expiredAlert.className = 'alert alert-danger mt-3';
                expiredAlert.innerHTML = '<i class="fas fa-exclamation-triangle"></i>Your verification code has expired. Please <a href="{{ route("user.login") }}">login again</a> to get a new code.';
                document.querySelector('.card-body-custom').appendChild(expiredAlert);
            }
            
            timeLeft--;
        }, 1000);
    }
    
    // Prevent multiple form submissions
    if (otpForm) {
        otpForm.addEventListener('submit', function(e) {
            // Prevent default if already verifying
            if (verifyBtn && verifyBtn.disabled) {
                e.preventDefault();
                return;
            }
            
            showVerifyingState();
        });
    }
});

// Resend OTP function
// Fixed Resend OTP function with proper CSRF handling
// REPLACE your resendOTP function with this debug version
// FINAL WORKING VERSION - Replace your resendOTP function with this
function resendOTP() {
    const resendBtn = document.getElementById('resendBtn');
    
    if (resendBtn) {
        resendBtn.disabled = true;
        resendBtn.classList.add('loading');
        resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Sending...';
        
        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Create a proper FormData object
        const formData = new FormData();
        formData.append('_token', token);
        
        // Send request using FormData (this should work better)
        fetch('{{ route("otp.resend") }}', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: formData  // Use FormData instead of URL-encoded string
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response ok:', response.ok);
            
            // Handle both success and error responses
            if (response.ok) {
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    return response.text().then(text => {
                        console.log('Non-JSON response:', text);
                        // Check if it's a redirect or HTML
                        if (text.includes('<!DOCTYPE') || text.includes('<html')) {
                            return { success: true, message: 'New verification code sent successfully!' };
                        }
                        return { success: true, message: text || 'New verification code sent successfully!' };
                    });
                }
            } else {
                // Handle error responses
                return response.text().then(text => {
                    console.log('Error response:', text);
                    let errorMessage = 'Failed to send code. Please try again.';
                    
                    // Try to parse JSON error
                    try {
                        const errorData = JSON.parse(text);
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) {
                        // If not JSON, check for common Laravel error patterns
                        if (text.includes('Session expired')) {
                            errorMessage = 'Session expired. Please refresh the page and try again.';
                        } else if (text.includes('CSRF')) {
                            errorMessage = 'Security token expired. Please refresh the page.';
                        }
                    }
                    
                    throw new Error(errorMessage);
                });
            }
        })
        .then(data => {
            console.log('Success data:', data);
            
            if (data.success !== false) {
                // Remove any existing alerts
                const existingAlerts = document.querySelectorAll('.alert');
                existingAlerts.forEach(alert => alert.remove());
                
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'alert alert-success mt-3';
                successAlert.innerHTML = `<i class="fas fa-check-circle"></i> ${data.message || 'New verification code sent successfully!'}`;
                document.querySelector('.card-body-custom').insertBefore(successAlert, document.querySelector('.otp-form'));
                
                // Clear and focus OTP input
                const otpInput = document.getElementById('otp_code');
                if (otpInput) {
                    otpInput.value = '';
                    otpInput.focus();
                }
                
                // Auto-remove success message after 5 seconds
                setTimeout(() => {
                    if (successAlert.parentNode) {
                        successAlert.remove();
                    }
                }, 5000);
                
            } else {
                throw new Error(data.message || 'Failed to send OTP');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Remove any existing alerts
            const existingAlerts = document.querySelectorAll('.alert');
            existingAlerts.forEach(alert => alert.remove());
            
            // Show error message
            const errorAlert = document.createElement('div');
            errorAlert.className = 'alert alert-danger mt-3';
            errorAlert.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${error.message || 'Failed to send code. Please try again.'}`;
            document.querySelector('.card-body-custom').insertBefore(errorAlert, document.querySelector('.otp-form'));
            
            // Auto-remove error message after 8 seconds
            setTimeout(() => {
                if (errorAlert.parentNode) {
                    errorAlert.remove();
                }
            }, 8000);
        })
        .finally(() => {
            // Reset button state
            resendBtn.disabled = false;
            resendBtn.classList.remove('loading');
            resendBtn.innerHTML = '<i class="fas fa-redo"></i>Resend Code';
        });
    }
}

// Helper function to update timer
function updateTimer(timeLeftSeconds) {
    const timerElement = document.getElementById('timer');
    if (!timerElement) return;
    
    let timeLeft = timeLeftSeconds;
    
    const countdown = setInterval(function() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        
        timerElement.textContent = 
            String(minutes).padStart(2, '0') + ':' + 
            String(seconds).padStart(2, '0');
        
        // Change color when time is running low
        const timerDisplay = timerElement.closest('.timer-display');
        if (timeLeft <= 60) {
            timerDisplay.classList.add('danger');
            timerDisplay.classList.remove('warning');
        } else if (timeLeft <= 300) { // 5 minutes
            timerDisplay.classList.add('warning');
            timerDisplay.classList.remove('danger');
        }
        
        if (timeLeft <= 0) {
            clearInterval(countdown);
            timerElement.textContent = 'Expired';
            // Handle expiry...
        }
        
        timeLeft--;
    }, 1000);
}
</script>

</body>
</html>