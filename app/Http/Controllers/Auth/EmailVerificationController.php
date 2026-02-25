<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    /**
     * Show the email verification notice.
     *
     * @return \Illuminate\View\View
     */
    public function notice()
    {
        return view('auth.verify-email');
    }

    /**
     * Verify the user's email address.
     *
     * @param  string  $token
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verify($token)
    {
        $user = User::where('email_verification_token', $token)->first();
        
        if (!$user) {
            // Log failed verification attempt
            try {
                AuditLogController::logSystemActivity(
                    'Failed Email Verification',
                    "Invalid email verification token attempted from IP: " . request()->ip() . ". Token: " . substr($token, 0, 10) . "..."
                );
            } catch (\Exception $e) {
                Log::error('Failed to log email verification failure: ' . $e->getMessage());
            }
            
            return redirect()->route('user.login')
                           ->withErrors(['email' => 'Invalid verification token.']);
        }

        // 🔥 FIXED: Mark email as verified and activate user with consistent status
        $user->markEmailAsVerified();
        $user->update(['userStatus' => 'Active']); // Use 'Active' (capital A) consistently

        // Log successful email verification
        try {
            AuditLogController::logUserActivity(
                $user->userID,
                'Email Verified',
                "User {$user->username} ({$user->userEmail}) successfully verified their email address and account activated from IP: " . request()->ip()
            );
            Log::info('Email verification audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail, 'status' => $user->userStatus]);
        } catch (\Exception $e) {
            Log::error('Failed to log email verification: ' . $e->getMessage(), ['user_id' => $user->userID]);
        }

        return redirect()->route('user.login')
                       ->with('status', 'Email verified successfully! Your account is now active and you can login.');
    }

    /**
     * Resend email verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('userEmail', $request->email)
                   ->whereNull('email_verified_at')
                   ->first();

        if (!$user) {
            // Log failed resend attempt
            try {
                AuditLogController::logSystemActivity(
                    'Failed Email Resend',
                    "Email verification resend failed - no unverified account found for: {$request->email} from IP: " . $request->ip()
                );
            } catch (\Exception $e) {
                Log::error('Failed to log email resend failure: ' . $e->getMessage());
            }
            
            return back()->withErrors([
                'email' => 'No unverified account found with this email address.'
            ]);
        }

        try {
            $user->sendEmailVerification();
            
            // Log successful email resend
            AuditLogController::logUserActivity(
                $user->userID,
                'Email Verification Resent',
                "Email verification resent for user {$user->username} ({$user->userEmail}) from IP: " . $request->ip()
            );
            Log::info('Email verification resend audit logged', ['user_id' => $user->userID, 'email' => $user->userEmail]);
            
        } catch (\Exception $e) {
            Log::error('Failed to resend verification email or log audit: ' . $e->getMessage(), ['user_id' => $user->userID]);
            
            // Log the failure
            try {
                AuditLogController::logSystemActivity(
                    'Email Resend Error',
                    "Failed to resend email verification for user {$user->username} ({$user->userEmail}): " . $e->getMessage()
                );
            } catch (\Exception $auditException) {
                Log::error('Failed to log email resend error: ' . $auditException->getMessage());
            }
            
            return back()->withErrors([
                'email' => 'Failed to resend verification email. Please try again later.'
            ]);
        }

        return back()->with('status', 'Verification email has been resent!');
    }
}