<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class QRVerificationController extends Controller
{
    public function show($verificationCode)
    {
        try {
            $claim = Claim::with(['item.user', 'claimer', 'approvedBy', 'verifiedBy'])
                    ->where('verification_code', $verificationCode)
                    ->firstOrFail();

            // Check if already verified
            if ($claim->status === 'verified') {
                return view('admin.claim.already-verified', compact('claim'));
            }

            // Check if expired
            if ($claim->expires_at && $claim->expires_at->isPast()) {
                return view('admin.claim.expired', compact('claim'));
            }

            // Show verification page
            return view('admin.claim.verify', compact('claim'));
            
        } catch (\Exception $e) {
            Log::error('QR verification error: ' . $e->getMessage(), [
                'verification_code' => $verificationCode
            ]);
            
            return redirect()->route('admin.verification')
                ->with('error', 'Invalid or expired verification code');
        }
    }

    public function verify(Request $request, $verificationCode)
    {
        try {
            $request->validate([
                'admin_username' => 'required|string',
                'admin_password' => 'required|string',
                'verification_notes' => 'nullable|string|max:1000'
            ]);

            // Verify admin credentials
            $credentials = [
                'adminName' => $request->admin_username,
                'password' => $request->admin_password
            ];

            if (!auth()->guard('admin')->attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid admin credentials'
                ], 401);
            }

            $admin = auth()->guard('admin')->user();
            
            $claim = Claim::where('verification_code', $verificationCode)->firstOrFail();

            // Check if already verified
            if ($claim->status === 'verified') {
                return response()->json([
                    'success' => false,
                    'message' => 'This claim has already been verified'
                ], 400);
            }

            // Check if expired
            if ($claim->expires_at && $claim->expires_at->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This verification code has expired'
                ], 400);
            }

            // Update claim to verified
            $claim->update([
                'status' => 'verified',
                'verified_at' => now(),
                'verified_by' => $admin->id,
                'verification_notes' => $request->verification_notes
            ]);

            // TODO: Send verification email to claimer
            // Mail::to($claim->claimer->userEmail)->send(new ClaimVerifiedMail($claim));

            return response()->json([
                'success' => true,
                'message' => 'Item collection verified successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('QR verification submit error: ' . $e->getMessage(), [
                'verification_code' => $verificationCode,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Verification failed: ' . $e->getMessage()
            ], 500);
        }
    }
}