<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Secure Lost & Found</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="25" cy="75" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="75" cy="25" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
        }

        .login-header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            opacity: 0.9;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }

        .admin-icon {
            font-size: 48px;
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.9);
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-group {
            position: relative;
        }

        .input-group-text {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border: 2px solid #e9ecef;
            border-right: none;
            color: #6c757d;
            border-radius: 12px 0 0 12px;
            padding: 12px 15px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 0 12px 12px 0;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            background: white;
        }

        .form-control.is-invalid {
            border-color: #e74c3c;
        }

        .password-toggle {
            background: none;
            border: none;
            color: #6c757d;
            padding: 12px 15px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #3498db;
        }

        .form-check {
            margin: 20px 0;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
        }

        .form-check-label {
            font-size: 14px;
            color: #5a6c7d;
            margin-left: 8px;
        }

        .login-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .login-btn:hover::before {
            left: 100%;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #2980b9, #21618c);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
        }

        .login-btn:disabled {
            background: #95a5a6;
            transform: none;
            box-shadow: none;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .alert-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .alert-success {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }

        .invalid-feedback {
            font-size: 12px;
            margin-top: 5px;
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

        @media (max-width: 576px) {
            .login-container {
                max-width: 100%;
                margin: 10px;
            }
            
            .login-header {
                padding: 25px 20px;
            }
            
            .login-body {
                padding: 25px 20px;
            }
            
            .admin-icon {
                font-size: 36px;
            }
            
            .login-header h1 {
                font-size: 20px;
            }
        }

        /* Loading animation */
        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Floating animation for icons */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        /* Dev Mode Quick Login */
        .dev-login-section {
            margin-top: 1.5rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 2px dashed #3498db;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .dev-header {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(44, 62, 80, 0.1));
            padding: 0.75rem 1rem;
            font-weight: 600;
            color: #3498db;
            font-size: 0.85rem;
            text-align: center;
            border-bottom: 1px solid rgba(52, 152, 219, 0.2);
        }

        .dev-users {
            padding: 1rem;
        }

        .dev-user-grid {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .dev-user {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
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
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .dev-user span {
            font-size: 0.8rem;
            color: #2c3e50;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <div class="admin-icon floating">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1><i class="fas fa-shield-alt me-2"></i>Admin Login</h1>
                <p>Secure Lost & Found System</p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <!-- Error Alert -->
                <div class="alert alert-danger alert-dismissible fade show d-none" role="alert" id="errorAlert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <span id="errorMessage"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <!-- Success Alert -->
                <div class="alert alert-success alert-dismissible fade show d-none" role="alert" id="successAlert">
                    <i class="fas fa-check-circle me-2"></i>
                    <span id="successMessage"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <form id="adminLoginForm" action="{{ route('admin.login.submit') }}" method="POST">
                    <!-- CSRF Token -->
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">Admin Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="Enter admin email"
                                   value="{{ old('email') }}"
                                   required 
                                   autocomplete="email" 
                                   autofocus>
                        </div>
                        <div class="invalid-feedback" id="emailError"></div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Enter password"
                                   required 
                                   autocomplete="current-password">
                            <button class="password-toggle" type="button" id="togglePassword">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="passwordError"></div>
                    </div>

                    <!-- Remember Me -->
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="remember" 
                               id="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Remember me for 30 days
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-btn" id="loginBtn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Login as Admin
                    </button>
                </form>

                <!-- Back to Main Site -->
                <div class="back-to-main">
                    <a href="{{ url('/') }}">
                        <i class="fas fa-arrow-left me-1"></i>
                        Back to Lost & Found
                    </a>
                </div>
            </div>
        </div>

        {{-- Dev Mode Quick Login --}}
        @if(app()->environment('local'))
        <div class="dev-login-section">
            <div class="dev-header">
                <i class="fas fa-code"></i> Dev Mode - Quick Admin Login
            </div>
            <div class="dev-users">
                <form method="POST" action="{{ route('admin.dev.login') }}" id="adminDevLoginForm">
                    @csrf
                    <input type="hidden" name="email" id="adminDevEmail">
                </form>
                <div class="dev-user-grid">
                    <div class="dev-user" onclick="adminDevLogin('admin@gmail.com')">
                        <div class="dev-avatar" style="background: linear-gradient(135deg, #2c3e50, #3498db);">
                            <i class="fas fa-user-shield" style="font-size: 18px;"></i>
                        </div>
                        <span>Super Admin</span>
                    </div>
                    <div class="dev-user" onclick="adminDevLogin('system@gmail.com')">
                        <div class="dev-avatar" style="background: linear-gradient(135deg, #8e44ad, #3498db);">
                            <i class="fas fa-cogs" style="font-size: 18px;"></i>
                        </div>
                        <span>System Admin</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const form = document.getElementById('adminLoginForm');
            const loginBtn = document.getElementById('loginBtn');

            // Password toggle functionality
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                if (type === 'password') {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                } else {
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                }
            });

            // Form submission handler
            form.addEventListener('submit', function(e) {
                // Clear previous errors
                clearErrors();
                
                // Basic validation
                const email = document.getElementById('email').value;
                const passwordValue = document.getElementById('password').value;
                
                let hasError = false;
                
                if (!email) {
                    showFieldError('email', 'Email is required');
                    hasError = true;
                }
                
                if (!passwordValue) {
                    showFieldError('password', 'Password is required');
                    hasError = true;
                }
                
                if (hasError) {
                    e.preventDefault();
                    return;
                }
                
                // Show loading state
                loginBtn.disabled = true;
                loginBtn.innerHTML = '<span class="spinner me-2"></span>Logging in...';
                
                // Re-enable button after 5 seconds (in case of server error)
                setTimeout(function() {
                    loginBtn.disabled = false;
                    loginBtn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>Login as Admin';
                }, 5000);
            });

            // Helper functions
            function showFieldError(fieldId, message) {
                const field = document.getElementById(fieldId);
                const errorDiv = document.getElementById(fieldId + 'Error');
                
                field.classList.add('is-invalid');
                errorDiv.textContent = message;
            }

            function clearErrors() {
                const fields = ['email', 'password'];
                fields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    const errorDiv = document.getElementById(fieldId + 'Error');
                    
                    field.classList.remove('is-invalid');
                    errorDiv.textContent = '';
                });
            }

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (!alert.classList.contains('d-none')) {
                    setTimeout(() => {
                        alert.classList.add('d-none');
                    }, 5000);
                }
            });
        });
    </script>

    @if(app()->environment('local'))
    <script>
        function adminDevLogin(email) {
            document.getElementById('adminDevEmail').value = email;
            document.getElementById('adminDevLoginForm').submit();
        }
    </script>
    @endif
</body>
</html>