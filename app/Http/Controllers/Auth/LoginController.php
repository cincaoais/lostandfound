<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\LoginAttempt;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use App\Observers\AuthObservable;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller {

use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct() {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm(): View {
        return view('auth.login');
    }

    public function username() {
        return 'userEmail';
    }

    protected function validateLogin(Request $request) {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
        ]);
    }

    protected function credentials(Request $request) {
        return [
            'userEmail' => $request->get('email'),
            'userPassword' => $request->get('password'),
        ];
    }

    protected function isLockedOut(Request $request) {
        $loginAttempt = LoginAttempt::getOrCreate(
            $request->get('email'),
            $request->ip()
        );

        return $loginAttempt->isLocked();
    }

    protected function sendLockoutResponse(Request $request) {
        $loginAttempt = LoginAttempt::getOrCreate(
            $request->get('email'),
            $request->ip()
        );

        $remainingTime = $loginAttempt->getRemainingLockTimeFormatted();
        $nextDuration = $loginAttempt->getNextLockoutDuration();

        $message = "Too many failed login attempts. Your account is locked for {$remainingTime}. ";
        $message .= "Further failed attempts will result in longer lockout periods (next: {$nextDuration} minutes).";

        throw ValidationException::withMessages([
            'email' => [$message],
        ]);
    }

    // ✅ FIXED: Updated to return the LoginAttempt object for better error messaging
    protected function recordFailedAttempt(Request $request) {
        $loginAttempt = LoginAttempt::getOrCreate(
            $request->get('email'),
            $request->ip()
        );

        // Record the failed attempt (this increments the count)
        $loginAttempt->recordFailedAttempt();
        
        // Refresh the model to get updated data
        $loginAttempt->refresh();

        // Log the failed attempt
        try {
            $lockInfo = '';
            if ($loginAttempt->isLocked()) {
                $lockInfo = " - Account locked for {$loginAttempt->getRemainingLockTimeFormatted()}";
            }

            AuditLogController::logSystemActivity(
                'Failed Login Attempt',
                "Failed login for email: {$request->get('email')} from IP: {$request->ip()}. " .
                "Attempt count: {$loginAttempt->attempt_count}{$lockInfo}"
            );
        } catch (\Exception $e) {
            Log::error('Failed to log login attempt: ' . $e->getMessage());
        }

        return $loginAttempt; // Return the updated LoginAttempt object
    }

    protected function clearLoginAttempts(Request $request) {
        $loginAttempt = LoginAttempt::getOrCreate(
            $request->get('email'),
            $request->ip()
        );

        $loginAttempt->resetAttempts();
    }

    protected function attemptLogin(Request $request) {
        // Find user by email
        $user = \App\Models\User::where('userEmail', $request->get('email'))->first();

        if (!$user) {
            try {
                AuditLogController::logSystemActivity(
                    'Failed User Login - User Not Found',
                    "Failed login attempt for non-existent email: {$request->get('email')} from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log user login failure (user not found): ' . $e->getMessage());
            }
            return false;
        }

        // Check user status
        if ($user->userStatus === 'suspended' || $user->userStatus === 'Suspended') {
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed User Login - Account Suspended',
                    "Suspended user {$user->username} ({$user->userEmail}) attempted login from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log suspended user login attempt: ' . $e->getMessage());
            }

            throw ValidationException::withMessages([
                'email' => ['Your account has been suspended. Please contact customer service for assistance.'],
            ]);
        }

        if ($user->userStatus === 'Inactive' || $user->userStatus === 'inactive') {
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed User Login - Account Inactive',
                    "Inactive user {$user->username} ({$user->userEmail}) attempted login before email verification from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log inactive user login attempt: ' . $e->getMessage());
            }

            throw ValidationException::withMessages([
                'email' => ['Your account is not activated. Please check your email and verify your account first.'],
            ]);
        }

        if ($user->userStatus !== 'Active' && $user->userStatus !== 'active') {
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed User Login - Invalid Status',
                    "User {$user->username} ({$user->userEmail}) with status '{$user->userStatus}' attempted login from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log invalid status user login attempt: ' . $e->getMessage());
            }
            return false;
        }
        
        if (!$user->hasVerifiedEmail()) {
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed User Login - Email Not Verified',
                    "User {$user->username} ({$user->userEmail}) attempted login with unverified email from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log user login failure (email not verified): ' . $e->getMessage());
            }

            throw ValidationException::withMessages([
                'email' => ['Your email address is not verified. Please check your email and verify your account.'],
            ]);
        }

        // Check password
        if (!Hash::check($request->get('password'), $user->userPassword)) {
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed User Login - Wrong Password',
                    "User {$user->username} ({$user->userEmail}) attempted login with incorrect password from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log user login failure (wrong password): ' . $e->getMessage());
            }
            return false;
        }

        // Successful login - clear attempts and proceed with OTP
        $this->clearLoginAttempts($request);

        try {
            AuditLogController::logUserActivity(
                $user->userID,
                'User OTP Requested',
                "OTP requested for user {$user->username} ({$user->userEmail}) login from IP: " . $request->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log user OTP request: ' . $e->getMessage());
        }

        $user->sendLoginOtp();
        session(['otp_user_id' => $user->userID, 'otp_remember' => $request->boolean('remember')]);

        return 'otp_required';
    }

    public function login(Request $request) {
        $this->validateLogin($request);

        // Check for lockout FIRST
        if ($this->isLockedOut($request)) {
            return $this->sendLockoutResponse($request);
        }

        $result = $this->attemptLogin($request);

        if ($result === 'otp_required') {
            return redirect()->route('otp.verify')
                            ->with('message', 'OTP has been sent to your email. Please enter the code to complete login.');
        }

        if ($result) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            if (class_exists('App\Observers\AuthObservable')) {
                AuthObservable::getInstance()->notifyLoginAttempt(
                    $request->get('email'),
                    true,
                    'web'
                );
            }

            return $this->sendLoginResponse($request);
        }

        // ✅ FIXED: Record failed attempt and get updated object
        $loginAttempt = $this->recordFailedAttempt($request);

        // Check if this failed attempt caused a lockout
        if ($loginAttempt->isLocked()) {
            return $this->sendLockoutResponse($request);
        }

        if (class_exists('App\Observers\AuthObservable')) {
            AuthObservable::getInstance()->notifyLoginAttempt(
                $request->get('email'),
                false,
                'web'
            );
        }

        // ✅ FIXED: Pass the updated loginAttempt to the response method
        return $this->sendFailedLoginResponse($request, $loginAttempt);
    }

    protected function sendLoginResponse(Request $request) {
        $request->session()->regenerate();

        if ($response = $this->authenticated($request, $this->guard()->user())) {
            return $response;
        }

        return $request->wantsJson() ? new JsonResponse([], 204) : redirect()->intended($this->redirectPath());
    }

    // ✅ FIXED: Accept the LoginAttempt object to use updated data
    protected function sendFailedLoginResponse(Request $request, LoginAttempt $loginAttempt = null) {
        // If no LoginAttempt passed, get the current one
        if (!$loginAttempt) {
            $loginAttempt = LoginAttempt::getOrCreate(
                $request->get('email'),
                $request->ip()
            );
        }

        $remainingAttempts = $loginAttempt->getRemainingAttempts();
        $nextLockDuration = $loginAttempt->getNextLockoutDuration();

        $message = trans('auth.failed');
        
        if ($remainingAttempts > 0) {
            $message .= " You have {$remainingAttempts} attempt" . ($remainingAttempts != 1 ? 's' : '') . " remaining.";
            $message .= " After " . LoginAttempt::ATTEMPTS_BEFORE_LOCKOUT . " failed attempts, your account will be locked for {$nextLockDuration} minutes.";
        }

        throw ValidationException::withMessages([
            'email' => [$message],
        ]);
    }

    protected function authenticated(Request $request, $user) {
        return null;
    }

    public function logout(Request $request) {
        $user = Auth::user();

        if ($user) {
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'User Logout',
                    "User {$user->username} ({$user->userEmail}) logged out from IP: " . $request->ip()
                );
                Log::info('User logout audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail]);
            } catch (\Exception $e) {
                Log::error('Failed to log user logout: ' . $e->getMessage(), ['user_id' => $user->userID ?? 'unknown']);
            }
        }

        if (class_exists('App\Observers\AuthObservable')) {
            AuthObservable::getInstance()->notifyLogout('web');
        }

        $this->guard()->logout();
        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson() ? new JsonResponse([], 204) : redirect('/');
    }

    protected function loggedOut(Request $request) {
        return null;
    }

    protected function guard() {
        return Auth::guard();
    }
}