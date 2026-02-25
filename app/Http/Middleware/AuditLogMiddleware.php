<?php
namespace App\Http\Middleware;

use App\Http\Controllers\Admin\AuditLogController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log certain user activities automatically
        if (Auth::check() && $request->isMethod('POST')) {
            $route = $request->route()->getName();
            $userAgent = $request->userAgent();
            $ip = $request->ip();

            // Log based on route patterns
            switch ($route) {
                case 'items.store':
                    // Already logged in controller
                    break;
                case 'profile.update':
                    AuditLogController::logUserActivity(
                        Auth::id(),
                        'Profile Updated',
                        "User updated their profile from {$userAgent}"
                    );
                    break;
                case 'password.update':
                    AuditLogController::logUserActivity(
                        Auth::id(),
                        'Password Changed',
                        "User changed their password from IP: {$ip}"
                    );
                    break;
            }
        }

        return $response;
    }
}

