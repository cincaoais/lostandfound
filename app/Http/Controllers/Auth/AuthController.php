<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\AuditLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            // Log successful login
            AuditLogController::logUserActivity(
                Auth::id(),
                'Login',
                'User logged in successfully from IP: ' . $request->ip()
            );

            return redirect()->intended('/dashboard');
        }

        // Log failed login attempt
        AuditLogController::logSystemActivity(
            'Failed Login Attempt',
            'Failed login attempt for email: ' . $request->email . ' from IP: ' . $request->ip()
        );

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        
        // Log logout before actually logging out
        AuditLogController::logUserActivity(
            $userId,
            'Logout',
            'User logged out from IP: ' . $request->ip()
        );

        Auth::logout();
        return redirect('/');
    }
}
