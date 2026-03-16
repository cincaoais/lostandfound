<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    /**
     * Get current email testing settings.
     */
    public function getEmailSettings()
    {
        return response()->json([
            'mail_testing_mode' => (bool) SystemSetting::get('mail_testing_mode', false),
            'mail_testing_email' => SystemSetting::get('mail_testing_email', ''),
        ]);
    }

    /**
     * Update email testing settings.
     */
    public function updateEmailSettings(Request $request)
    {
        $request->validate([
            'mail_testing_mode' => 'required|boolean',
            'mail_testing_email' => 'nullable|email|max:255',
        ]);

        // If enabling testing mode, email is required
        if ($request->mail_testing_mode && empty($request->mail_testing_email)) {
            return response()->json([
                'success' => false,
                'message' => 'A test email address is required when enabling testing mode.',
            ], 422);
        }

        SystemSetting::set('mail_testing_mode', $request->mail_testing_mode ? '1' : '0');
        SystemSetting::set('mail_testing_email', $request->mail_testing_email ?? '');

        return response()->json([
            'success' => true,
            'message' => $request->mail_testing_mode
                ? "Email testing mode enabled. All emails will be sent to {$request->mail_testing_email}."
                : 'Email testing mode disabled. Emails will be sent to real recipients.',
        ]);
    }

    /**
     * Send a test email to verify the configuration.
     */
    public function sendTestEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw(
                "This is a test email from the Lost & Found System.\n\nIf you received this, your email configuration is working correctly.\n\nSent at: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($request) {
                    $message->to($request->email)
                            ->subject('Test Email - Lost & Found System');
                }
            );

            return response()->json([
                'success' => true,
                'message' => "Test email sent to {$request->email}.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage(),
            ], 500);
        }
    }
}
