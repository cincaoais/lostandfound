<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the form to request a password reset.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Handle email submission and show security questions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('userEmail', $request->email)->first();

        if (!$user) {
            // Log failed password reset attempt - invalid email
            try {
                AuditLogController::logSystemActivity(
                    'Failed Password Reset - Invalid Email',
                    "Password reset attempted for non-existent email: {$request->email} from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log password reset failure: ' . $e->getMessage());
            }
            
            throw ValidationException::withMessages([
                'email' => ['No account found with this email address.'],
            ]);
        }

        if (!$user->hasVerifiedEmail()) {
            // Log failed password reset attempt - unverified email
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed Password Reset - Unverified Email',
                    "Password reset attempted for unverified email: {$user->userEmail} from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log password reset failure: ' . $e->getMessage());
            }
            
            throw ValidationException::withMessages([
                'email' => ['Please verify your email address first.'],
            ]);
        }

        // Log successful password reset initiation
        try {
            AuditLogController::logUserActivity(
                $user->userID,
                'Password Reset Initiated',
                "Password reset process initiated for user {$user->username} ({$user->userEmail}) from IP: " . $request->ip()
            );
            Log::info('Password reset initiated audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail]);
        } catch (\Exception $e) {
            Log::error('Failed to log password reset initiation: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        // Store user ID in session for security questions
        session(['reset_user_id' => $user->userID]);

        return view('auth.passwords.security-questions', [
            'email' => $user->userEmail,
            'securityQuestion1' => $user->securityQuestion1,
            'securityQuestion2' => $user->securityQuestion2,
        ]);
    }

    /**
     * Show security questions page (GET route for fallback)
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function showSecurityQuestions()
    {
        $userId = session('reset_user_id');
        if (!$userId) {
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Session expired. Please start over.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'User not found.']);
        }

        return view('auth.passwords.security-questions', [
            'email' => $user->userEmail,
            'securityQuestion1' => $user->securityQuestion1,
            'securityQuestion2' => $user->securityQuestion2,
        ]);
    }

    /**
     * Verify security questions and show reset form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function verifySecurityQuestions(Request $request)
    {
        $request->validate([
            'security_answer_1' => 'required|string',
            'security_answer_2' => 'required|string',
        ]);

        $userId = session('reset_user_id');
        if (!$userId) {
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Session expired. Please start over.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'User not found.']);
        }

        // Verify security answers
        if (!Hash::check($request->security_answer_1, $user->securityAnswer1) ||
            !Hash::check($request->security_answer_2, $user->securityAnswer2)) {
            
            // Log failed security question verification
            try {
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Failed Security Question Verification',
                    "User {$user->username} ({$user->userEmail}) failed security question verification during password reset from IP: " . $request->ip()
                );
                Log::info('Failed security question verification audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail]);
            } catch (\Exception $e) {
                Log::error('Failed to log security question verification failure: ' . $e->getMessage(), ['user_id' => $user->userID]);
            }
            
            // Return back to security questions page with error and user data
            return view('auth.passwords.security-questions', [
                'email' => $user->userEmail,
                'securityQuestion1' => $user->securityQuestion1,
                'securityQuestion2' => $user->securityQuestion2,
            ])->withErrors([
                'security_answer_1' => 'One or more security answers are incorrect. Please try again.',
            ]);
        }

        // Log successful security question verification
        try {
            AuditLogController::logUserActivity(
                $user->userID,
                'Security Questions Verified',
                "User {$user->username} ({$user->userEmail}) successfully verified security questions for password reset from IP: " . $request->ip()
            );
            Log::info('Security questions verified audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail]);
        } catch (\Exception $e) {
            Log::error('Failed to log security question verification: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        // Generate password reset token
        $token = bin2hex(random_bytes(32));
        session(['reset_token' => $token, 'reset_verified' => true]);

        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $user->userEmail,
        ]);
    }

    /**
     * Handle the password reset - THIS IS THE CRITICAL METHOD
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function reset(Request $request)
    {
        // DEBUG: Log the incoming request
        Log::info('Password reset request received', [
            'has_token' => $request->has('token'),
            'has_email' => $request->has('email'),
            'session_verified' => session('reset_verified'),
            'session_has_token' => session()->has('reset_token'),
            'session_has_user_id' => session()->has('reset_user_id'),
            'request_method' => $request->method(),
            'is_ajax' => $request->ajax(),
        ]);

        // Check if we have all required session data
        if (!session('reset_verified') || !session('reset_token') || !session('reset_user_id')) {
            Log::error('Password reset failed: Missing session data');
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expired. Please start the password reset process again.',
                    'redirect_url' => route('password.request')
                ], 400);
            }
            
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Session expired. Please start over.']);
        }

        // Verify token matches
        if (session('reset_token') !== $request->token) {
            Log::error('Password reset failed: Token mismatch');
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid security token. Please start over.',
                    'redirect_url' => route('password.request')
                ], 400);
            }
            
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Invalid reset token.']);
        }

        $userId = session('reset_user_id');
        $user = User::find($userId);

        if (!$user || $user->userEmail !== $request->email) {
            Log::error('Password reset failed: User validation failed');
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid user data. Please start over.',
                    'redirect_url' => route('password.request')
                ], 400);
            }
            
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Invalid reset request.']);
        }

        // Validate password fields
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function ($attribute, $value, $fail) use ($user) {
                    if (Hash::check($value, $user->userPassword)) {
                        $fail('The new password must be different from your current password.');
                    }
                },
            ],
        ], [
            'password.required' => 'The password field is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        // If validation fails
        if ($validator->fails()) {
            Log::info('Password reset validation failed', $validator->errors()->toArray());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Return to reset form with errors - PRESERVE SESSION DATA
            return view('auth.passwords.reset', [
                'token' => $request->token,
                'email' => $request->email,
            ])->withErrors($validator->errors());
        }

        try {
            // Update password
            $user->update([
                'userPassword' => Hash::make($request->password),
            ]);

            // Log successful password reset
            AuditLogController::logUserActivity(
                $user->userID,
                'Password Reset Completed',
                "User {$user->username} ({$user->userEmail}) successfully reset their password from IP: " . $request->ip()
            );
            
            Log::info('Password reset completed successfully', ['user_id' => $user->userID]);

            // Clear session data
            session()->forget(['reset_user_id', 'reset_token', 'reset_verified']);

            // Return success response for AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password has been reset successfully! You can now login with your new password.',
                    'redirect_url' => route('user.login')
                ]);
            }

            // For non-AJAX requests
            return redirect()->route('user.login')
                           ->with('success', 'Password has been reset successfully! You can now login with your new password.')
                           ->with('email', $user->userEmail);

        } catch (\Exception $e) {
            Log::error('Password reset failed with exception: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while resetting your password. Please try again.'
                ], 500);
            }
            
            return back()->withErrors(['password' => 'An error occurred. Please try again.']);
        }
    }

    /**
     * Cancel the password reset process.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel()
    {
        $userId = session('reset_user_id');
        
        if ($userId) {
            $user = User::find($userId);
            if ($user) {
                try {
                    AuditLogController::logUserActivity(
                        $user->userID,
                        'Password Reset Cancelled',
                        "User {$user->username} ({$user->userEmail}) cancelled password reset process from IP: " . request()->ip()
                    );
                } catch (\Exception $e) {
                    Log::error('Failed to log password reset cancellation: ' . $e->getMessage());
                }
            }
        }
        
        session()->forget(['reset_user_id', 'reset_token', 'reset_verified']);
        
        return redirect()->route('user.login')
                       ->with('info', 'Password reset cancelled.');
    }
}