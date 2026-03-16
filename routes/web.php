<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ClaimVerificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\OtpVerificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Activity;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Admin\BlacklistController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Admin\EscalationTriggerController;
use App\Http\Controllers\Admin\LiveChatAdminController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\Admin\LiveChatReportsController;
use App\Http\Controllers\Admin\AdminSettingsController;





Route::get('/', [App\Http\Controllers\HomepageController::class, 'index']);

// Dev Mode: Quick login (bypasses OTP) - only available in local environment
if (app()->environment('local')) {
    Route::post('/dev-login', function (Illuminate\Http\Request $request) {
        $user = \App\Models\User::where('userEmail', $request->email)->first();
        if ($user && $user->userStatus === 'Active') {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        return redirect('/login')->withErrors(['email' => 'Dev login failed.']);
    })->name('dev.login');
}

// UPDATED: ItemController routes for separate lost and found pages
Route::get('/items/lost', [ItemController::class, 'lostItems'])->name('items.lost');
Route::get('/items/found', [ItemController::class, 'foundItems'])->name('items.found');

// Item blacklist routes (for users)
Route::middleware(['auth'])->group(function () {
    // Blocked items page
    Route::get('/items/blocked', [ItemController::class, 'blocked'])->name('items.blocked');
    
    // Submit appeal for item restrictions
    Route::post('/items/appeal', [ItemController::class, 'submitAppeal'])->name('items.submit-appeal');
});

// Item submission routes (keep existing)
Route::middleware(['auth'])->group(function () {
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');

    // Item viewing routes
    Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');
    Route::get('/items/{id}/details', [ItemController::class, 'showDetails'])->name('items.details');
    
    // NEW: Item claim route
    Route::post('/items/{id}/claim', [ItemController::class, 'submitClaim'])->name('items.claim');
    
    // User claim status page
    Route::get('/my-claims/{id}', [ItemController::class, 'showClaimStatus'])->name('claims.status');
    Route::get('/my-claims', [ItemController::class, 'myClaims'])->name('claims.index');
    
     // User's items management
    Route::get('/my-items', [ItemController::class, 'myItems'])->name('items.my-items');
     // Add this new route for AJAX duplicate checking
    Route::post('/check-duplicate', [ItemController::class, 'checkDuplicateAjax'])->name('items.check-duplicate');
    
    // Edit and update routes (only for item owners)
    Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');
    
    // Delete route (only for item owners)
    Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');
    
    //notification management routes
    Route::post('/notifications/mark-as-read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/count', [NotificationController::class, 'getNotificationCount'])->name('notifications.count');
    Route::get('/notifications/{id}/redirect', [NotificationController::class, 'redirectToItem'])->name('notifications.redirect');
});
//Route::get('/rewards', [HomepageController::class, 'rewards'])->name('rewards');
//Route::get('/complaints', [HomepageController::class, 'complaints'])->name('complaints');
Route::get('/chatbot', [HomepageController::class, 'chatbot'])->name('chatbot');
// Admin notification system routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin notification management routes (you probably already have these)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/emergency', [NotificationController::class, 'showEmergencyForm'])->name('notifications.emergency');
    Route::post('/notifications/emergency', [NotificationController::class, 'sendEmergencyNotification'])->name('notifications.send-emergency');

    // New admin notification routes for the bell icon system
    Route::get('/notifications/count', [NotificationController::class, 'getAdminNotificationCount'])->name('notifications.count');
    Route::get('/notifications/{id}/view', [NotificationController::class, 'viewAdminNotification'])->name('notifications.view');
    Route::get('/notifications/summary', [NotificationController::class, 'getAdminNotificationSummary'])->name('notifications.summary');
    Route::post('/notifications/{id}/acknowledge', [NotificationController::class, 'acknowledgeAdminNotification'])->name('notifications.acknowledge');

    // Additional admin notification utility routes
    Route::get('/notifications/active-users', [NotificationController::class, 'getActiveUsersCount'])->name('notifications.active-users');
    Route::get('/notifications/recent-emergency', [NotificationController::class, 'getRecentEmergencyNotifications'])->name('notifications.recent-emergency');
});
//Auth::routes();
Auth::routes(['reset' => false]);

// Admin routes (guest - not logged in)
Route::prefix('admin')->name('admin.')->middleware('guest:admin')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
});

// Dev Mode: Quick admin login (bypasses password) - only available in local environment
if (app()->environment('local')) {
    Route::post('/admin/dev-login', function (Illuminate\Http\Request $request) {
        $admin = \App\Models\Admin::where('adminEmail', $request->email)->first();
        if ($admin) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();
            return redirect()->route('admin.homepage');
        }
        return redirect()->route('admin.login')->withErrors(['email' => 'Dev login failed.']);
    })->name('admin.dev.login');
}

// Admin routes (authenticated) - CORRECTED
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
    Route::get('/logout', [AdminLoginController::class, 'showLogoutForm'])->name('logout.form');
    Route::get('/homepage', [AdminLoginController::class, 'homepage'])->name('homepage');
    Route::get('/verification', [ClaimVerificationController::class, 'index'])->name('verification');
    // Dashboard AJAX endpoints
    Route::get('/dashboard/stats', [AdminLoginController::class, 'getDashboardStatsAjax'])->name('dashboard.stats');
    Route::get('/dashboard/activity', [AdminLoginController::class, 'getRecentActivityAjax'])->name('dashboard.activity');
    Route::get('/dashboard/notifications', [AdminLoginController::class, 'getRecentNotificationsAjax'])->name('dashboard.notifications');
    Route::get('/dashboard/audit-logs', [AdminLoginController::class, 'getRecentAuditLogsAjax'])->name('dashboard.audit-logs');
    
    
    // Blacklist management routes
Route::prefix('blacklist')->name('blacklist.')->group(function () {
    Route::get('/', [BlacklistController::class, 'index'])->name('index');
    Route::get('/create', [BlacklistController::class, 'create'])->name('create');
    Route::post('/store', [BlacklistController::class, 'store'])->name('store');
    Route::get('/{blacklist}', [BlacklistController::class, 'show'])->name('show');
    Route::delete('/{blacklist}', [BlacklistController::class, 'destroy'])->name('destroy');
    Route::post('/{blacklist}/appeal', [BlacklistController::class, 'handleAppeal'])->name('handle-appeal');
    Route::post('/bulk', [BlacklistController::class, 'bulkBlacklist'])->name('bulk');
    Route::get('/export/csv', [BlacklistController::class, 'export'])->name('export');
    Route::post('/run-detection', [BlacklistController::class, 'runDetection'])->name('run-detection');
    Route::post('/clear-flags', [BlacklistController::class, 'clearFlags'])->name('clear-flags');
    
    // Blacklist routes
    Route::get('/blacklist/{blacklistId}/appeal-data', [BlacklistController::class, 'getAppealData']);
    Route::post('/blacklist/{blacklistId}/appeal', [BlacklistController::class, 'handleAppeal']); // This should match your JS call
    // NEW: Add this route for appeal data
        Route::get('/{blacklist}/appeal-data', [BlacklistController::class, 'getAppealData'])->name('appeal-data');
        
        // Evidence route - MAKE SURE THIS IS CORRECT
    Route::get('/evidence/{filename}', function($filename) {
        $path = storage_path('app/public/blacklist-evidence/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'Evidence file not found');
        }
        
        $mimeType = mime_content_type($path);
        return response()->file($path, ['Content-Type' => $mimeType]);
    })->name('evidence');
});

    // Admin System Settings (Email Testing Mode)
    Route::get('/settings/email', [AdminSettingsController::class, 'getEmailSettings'])->name('settings.email');
    Route::post('/settings/email', [AdminSettingsController::class, 'updateEmailSettings'])->name('settings.email.update');
    Route::post('/settings/email/test', [AdminSettingsController::class, 'sendTestEmail'])->name('settings.email.test');

    // Real-time updates
    Route::get('/dashboard/updates', [AdminLoginController::class, 'getRealTimeUpdates'])->name('dashboard.updates');

    // Admin management AJAX
    Route::get('/management/admins', [AdminManagementController::class, 'getAdminsAjax'])->name('management.admins.ajax');
    //Route::post('/management/admin/status/{id}', [AdminManagementController::class, 'toggleAdminStatus'])->name('management.admin.toggle-status');

    // Quick action endpoints
    Route::post('/quick-actions/block-user', [AdminLoginController::class, 'quickBlockUser'])->name('quick-actions.block-user');
    Route::post('/quick-actions/send-notice', [NotificationController::class, 'quickSendNotice'])->name('quick-actions.send-notice');

    // Audit Log Management - NOW USING CORRECT AUTH
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('auditlogs');
    Route::get('/audit-logs/{id}', [AuditLogController::class, 'show'])->name('auditlogs.show');
    Route::get('/audit-logs/export/csv', [AuditLogController::class, 'export'])->name('auditlogs.export');
    Route::post('/audit-logs/cleanup', [AuditLogController::class, 'cleanup'])->name('auditlogs.cleanup');
    Route::post('/audit-logs/cleanup-ajax', [AuditLogController::class, 'cleanupAjax'])->name('auditlogs.cleanup.ajax');
    Route::post('/audit-logs/report', [AuditLogController::class, 'generateReport'])->name('auditlogs.report');

    // Admin Management Routes - NEW

    Route::get('/management', [AdminManagementController::class, 'index'])->name('management.index');
    Route::get('/management/user/{id}', [AdminManagementController::class, 'viewUser'])->name('management.view');
    Route::put('/management/update/{id}', [AdminManagementController::class, 'updateUser'])->name('management.update');
    Route::post('/management/ban/{id}', [AdminManagementController::class, 'banUser'])->name('management.ban');
    Route::post('/management/unban/{id}', [AdminManagementController::class, 'unbanUser'])->name('management.unban');
    Route::post('/management/toggle-status/{id}', [AdminManagementController::class, 'toggleUserStatus'])->name('management.toggle-status');
    Route::delete('/management/delete/{id}', [AdminManagementController::class, 'deleteUser'])->name('management.delete');
    Route::prefix('management/admin')->name('management.admin.')->group(function () {
        // Current admin profile management
        Route::get('/profile', [AdminManagementController::class, 'viewCurrentAdmin'])->name('profile');
        Route::get('/edit-current', [AdminManagementController::class, 'editCurrentAdmin'])->name('edit-current');
        Route::put('/update-current', [AdminManagementController::class, 'updateCurrentAdmin'])->name('update-current');

        // Admin creation
        Route::get('/create', [AdminManagementController::class, 'createAdmin'])->name('create');
        Route::post('/store', [AdminManagementController::class, 'storeAdmin'])->name('store');

        // View other admins (read-only)
        Route::get('/{id}', [AdminManagementController::class, 'viewAdmin'])->name('view');

        // Admin status management (for other admins)
        Route::post('/{id}/toggle-status', [AdminManagementController::class, 'toggleAdminStatus'])->name('toggle-status');
    });
// Notification Management Routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/realtime', [NotificationController::class, 'getRealTimeUpdates'])->name('realtime');
        Route::get('/emergency', [NotificationController::class, 'showEmergencyForm'])->name('emergency');
        //Route::post('/emergency/send', [NotificationController::class, 'sendEmergency'])->name('emergency.send');
        Route::get('/export', [NotificationController::class, 'export'])->name('export');
        Route::get('/{id}', [NotificationController::class, 'show'])->name('show');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [NotificationController::class, 'bulkDelete'])->name('bulk.delete');
        Route::post('/emergency', [NotificationController::class, 'sendEmergencyNotification'])
                ->name('send-emergency');

        Route::get('/active-users-count', [NotificationController::class, 'getActiveUsersCount'])
                ->name('active-users-count');

        Route::get('/recent-emergency', [NotificationController::class, 'getRecentEmergencyNotifications'])
                ->name('recent-emergency');
    });

    // Other admin routes'
    Route::post('/users/{id}/block', [AdminLoginController::class, 'blockUser'])->name('users.block');
    Route::post('/items/{id}/approve', [AdminLoginController::class, 'approveItem'])->name('items.approve');
    Route::post('/items/{id}/reject', [AdminLoginController::class, 'rejectItem'])->name('items.reject');
});

// User routes
Route::get('/notifications/count', [NotificationController::class, 'getNotificationCount'])->name('notifications.count');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('user.login');
Route::post('/login', [LoginController::class, 'login'])->name('user.login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('user.logout');

// User Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// Email Verification Routes
Route::get('/email/verify/notice', [EmailVerificationController::class, 'notice'])->name('email.verify.notice');
Route::get('/email/verify/{token}', [EmailVerificationController::class, 'verify'])->name('email.verify');
Route::post('/email/verification/resend', [EmailVerificationController::class, 'resend'])->name('email.verification.resend');

// OTP Verification Routes

    Route::get('/otp/verify', [OtpVerificationController::class, 'showVerificationForm'])->name('otp.verify');
    Route::post('/otp/verify', [OtpVerificationController::class, 'verify'])->name('otp.verify.submit');
    Route::post('/otp/resend', [OtpVerificationController::class, 'resend'])->name('otp.resend');
    Route::get('/otp/cancel', [OtpVerificationController::class, 'cancel'])->name('otp.cancel');
    Route::get('/otp/status', [OtpVerificationController::class, 'checkStatus'])->name('otp.status');


// Protected user routes (require authentication)
Route::middleware('auth')->group(function () {
    // Add other protected routes here
    Route::get('/profile', function () {
        return view('profile'); // Create this view when needed
    })->name('profile');

    // User claim status page
    Route::get('/my-claims/{id}', [ItemController::class, 'showClaimStatus'])->name('claims.status');
    Route::get('/my-claims', [ItemController::class, 'myClaims'])->name('claims.index');
});

// Password Reset Routes
Route::get('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/check-email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'checkEmail'])->name('password.check.email');
Route::get('/password/security-questions', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showSecurityQuestions'])->name('password.security.questions');
Route::post('/password/verify-security', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'verifySecurityQuestions'])->name('password.verify.security');
Route::post('/password/update', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'reset'])->name('password.update');
Route::get('/password/cancel', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'cancel'])->name('password.cancel');

// Fallback GET routes (in case of redirects)
Route::get('/password/check-email', function () {
    return redirect()->route('password.request')->with('error', 'Please start the password reset process from the beginning.');
});
Route::get('/password/verify-security', function () {
    return redirect()->route('password.security.questions');
});

Route::middleware(['auth'])->group(function () {
    // Bookmark routes
    Route::post('/search/bookmark/save', [SearchController::class, 'saveBookmark'])->name('search.bookmark.save');
    Route::delete('/search/bookmark/{bookmarkId}', [SearchController::class, 'deleteBookmark'])->name('search.bookmark.delete');
    Route::get('/search/bookmarks', [SearchController::class, 'getBookmarks'])->name('search.bookmarks');
});

// Search routes
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');
Route::get('/search/advanced', [SearchController::class, 'advancedSearch'])->name('search.advanced');
Route::post('/search/log', [SearchController::class, 'logSearch'])->name('search.log');
Route::get('/search/export', [SearchController::class, 'exportResults'])->name('search.export');




// Alternative route if you want the search to be accessible from different URLs
Route::get('/items/search', [SearchController::class, 'index'])->name('items.search');
Route::get('/lost-items', [SearchController::class, 'index'])->defaults('item_type', 'lost')->name('lost-items');
Route::get('/found-items', [SearchController::class, 'index'])->defaults('item_type', 'found')->name('found-items');

// Public QR verification routes (no authentication required)
//Route::get('/admin/claim-verification/{verificationCode}', [QRVerificationController::class, 'show'])
//    ->name('admin.claim.verify');
//
//Route::post('/admin/claim-verification/{verificationCode}/verify', [QRVerificationController::class, 'verify'])
//    ->name('admin.claim.verify.submit');
// Claim Verification Routes (Admin Protected)
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {

    // Claim Verification Dashboard
    Route::get('/verification', [ClaimVerificationController::class, 'index'])->name('verification');

    // Individual claim details
    Route::get('/verification/claims/{id}', [ClaimVerificationController::class, 'show'])->name('verification.show');

    // Claim approval/rejection endpoints
    Route::post('/verification/claims/{id}/approve', [ClaimVerificationController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/claims/{id}/reject', [ClaimVerificationController::class, 'reject'])->name('verification.reject');

    // Verification statistics endpoint
    Route::get('/verification/stats', [ClaimVerificationController::class, 'getStats'])->name('verification.stats');

    // AJAX endpoints for claim verification
    Route::get('/verification/claims/{id}/details', [ClaimVerificationController::class, 'getClaimDetails'])
            ->name('verification.claim.details');

    Route::get('/verification/claims/{id}/qr', [ClaimVerificationController::class, 'getQRCode'])
            ->name('verification.claim.qr');
    // QR Verification Routes (for scanning)
    Route::get('/claim-verification/{verificationCode}', [QRVerificationController::class, 'show'])->name('admin.claim.verify');
    Route::post('/claim-verification/{verificationCode}/verify', [QRVerificationController::class, 'verify'])->name('admin.claim.verify.submit');
});

// QR Code Verification Routes (Public - accessed via QR scan)
Route::prefix('admin')->group(function () {
    // QR code verification page (shows verification form)
    Route::get('/claim-verification/{verificationCode}', [ClaimVerificationController::class, 'showVerification'])
            ->name('admin.claim.verify')
            ->where('verificationCode', '[A-Z0-9\-]+');

    // Process verification (admin login required)
    Route::post('/claim-verification/{verificationCode}/verify', [ClaimVerificationController::class, 'processVerification'])
            ->name('admin.claim.verify.process')
            ->where('verificationCode', '[A-Z0-9\-]+');
});

// API Routes for AJAX functionality
Route::prefix('api')->middleware(['auth:admin'])->group(function () {

    // Get real-time claim updates
    Route::get('/claims/updates', [ClaimVerificationController::class, 'getUpdates'])->name('api.claims.updates');

    // Bulk claim operations
    Route::post('/claims/bulk-approve', [ClaimVerificationController::class, 'bulkApprove'])->name('api.claims.bulk-approve');
    Route::post('/claims/bulk-reject', [ClaimVerificationController::class, 'bulkReject'])->name('api.claims.bulk-reject');

    // Export claims data
    Route::get('/claims/export', [ClaimVerificationController::class, 'export'])->name('api.claims.export');
});

// Reward System Routes
Route::middleware(['auth'])->group(function () {
    // User reward routes
    Route::get('/rewards', [RewardController::class, 'index'])->name('rewards');
    Route::post('/rewards/claim/{rewardItemId}', [RewardController::class, 'claimReward'])->name('rewards.claim');
    Route::get('/rewards/stats', [RewardController::class, 'getStats'])->name('rewards.stats');
    Route::post('/rewards/generate-report', [RewardController::class, 'generateReport'])->name('rewards.generateReport');
    Route::get('/rewards/preview-report', [RewardController::class, 'previewReport'])->name('rewards.previewReport');
    // NEW: Verification routes
    Route::post('/rewards/verify-claim', [RewardController::class, 'verifyRewardClaim'])->name('rewards.verify-claim');
    Route::post('/rewards/resend-verification/{claimId}', [RewardController::class, 'resendVerificationCode'])->name('rewards.resend-verification');
});

Route::get('/admin/rewards/claims/{claimId}/details', [RewardController::class, 'getClaimDetails'])->name('admin.rewards.claim-details');

// Admin reward management routes (add these to your admin routes group)
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/rewards', [RewardController::class, 'adminIndex'])->name('rewards.index');
    Route::post('/rewards', [RewardController::class, 'adminStore'])->name('rewards.store');
    Route::get('/rewards/{id}/edit', [RewardController::class, 'adminEdit'])->name('rewards.edit');
    Route::put('/rewards/{id}', [RewardController::class, 'adminUpdate'])->name('rewards.update');
    Route::delete('/rewards/{id}', [RewardController::class, 'adminDestroy'])->name('rewards.destroy');
    

    // Admin claim management routes
    Route::get('/rewards/claims', [RewardController::class, 'adminClaims'])->name('rewards.claims');
    Route::post('/rewards/claims/{claimId}/process', [RewardController::class, 'processClaimStatus'])->name('rewards.claims.process');

    // Admin analytics
    Route::get('/rewards/analytics', [RewardController::class, 'adminAnalytics'])->name('rewards.analytics');
});

// Public complaint routes (for users)
Route::middleware(['auth'])->group(function () {
    // ADD THIS LINE - Main complaints page route
    Route::get('/complaints', [ComplaintController::class, 'create'])->name('complaints');

    // User complaint routes
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/success', [ComplaintController::class, 'success'])->name('complaints.success');
    Route::get('/complaints/my-complaints', [ComplaintController::class, 'userComplaints'])->name('complaints.user.history');
    
    // NEW: Pending complaint page
    Route::get('/complaints/pending', [ComplaintController::class, 'pendingComplaint'])->name('complaints.pending');
    
    
    // Blacklist related complaint routes
Route::get('/complaints/blocked', [ComplaintController::class, 'blocked'])->name('complaints.blocked');
Route::post('/complaints/appeal', [ComplaintController::class, 'submitAppeal'])->name('complaints.submit-appeal');
});

// Admin complaint management routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/complaints', [ComplaintController::class, 'adminIndex'])->name('complaints.index');
    Route::get('/complaints/{complaintId}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaintId}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
    Route::post('/complaints/{complaintId}/clear-flag', [ComplaintController::class, 'clearFlag'])->name('complaints.clear-flag');
    //Route::get('/complaints/analytics', [ComplaintController::class, 'adminAnalytics'])->name('complaints.analytics');
});



// API route for user search (needed for blacklist create form)
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/users/search', function(Illuminate\Http\Request $request) {
        $term = $request->get('term');
        $users = \App\Models\User::where('username', 'like', "%{$term}%")
                    ->orWhere('userEmail', 'like', "%{$term}%")
                    ->limit(10)
                    ->get(['userID', 'username', 'userEmail']);
        
        return response()->json(['users' => $users]);
    })->name('admin.users.search');
});

// Replace your existing chatbot routes with these:
Route::get('/chatbot', [App\Http\Controllers\ChatbotController::class, 'index'])->name('chatbot');

Route::middleware(['auth'])->group(function () {
    Route::post('/chatbot/send-message', [App\Http\Controllers\ChatbotController::class, 'sendMessage'])->name('chatbot.send');
    Route::get('/chatbot/history', [App\Http\Controllers\ChatbotController::class, 'getChatHistory'])->name('chatbot.history');
    Route::post('/chatbot/new-session', [App\Http\Controllers\ChatbotController::class, 'newSession'])->name('chatbot.new-session');
    Route::get('/chatbot/sessions', [App\Http\Controllers\ChatbotController::class, 'getUserSessions'])->name('chatbot.sessions');
    Route::post('/chatbot/load-session', [App\Http\Controllers\ChatbotController::class, 'loadSession'])->name('chatbot.load-session');
    Route::post('/chatbot/clear-session', [App\Http\Controllers\ChatbotController::class, 'clearSession'])->name('chatbot.clear');
});




// Replace your entire profile management routes section with this:

// Profile Management Routes (require authentication)
Route::middleware(['auth'])->group(function () {
    
    // Profile viewing and editing
    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [UserProfileController::class, 'updateProfile'])->name('profile.update');
    
    // Logout routes
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    Route::post('/user/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('user.logout');
    
    // Password management
    Route::post('/profile/change-password', [UserProfileController::class, 'changeUserPassword'])->name('profile.change-password');
    
    // Security questions management
    Route::post('/profile/security-questions', [UserProfileController::class, 'updateSecurityQuestions'])->name('profile.security-questions');
    
    // Feedback management
    Route::post('/profile/feedback', [UserProfileController::class, 'submitUserFeedback'])->name('profile.feedback');
    Route::get('/profile/feedback/history', [UserProfileController::class, 'getUserFeedbackHistory'])->name('profile.feedback.history');
    
    // FIXED: Feedback deletion route - parameter name matches controller
    Route::delete('/profile/feedback/{feedbackId}', [UserProfileController::class, 'deleteUserFeedback'])->name('profile.feedback.delete');
    
    // Profile picture management
    Route::post('/profile/upload-picture-base64', [UserProfileController::class, 'uploadProfilePictureBase64'])->name('profile.upload-picture-base64');
    Route::post('/profile/upload-picture-ajax', [UserProfileController::class, 'uploadProfilePictureAjax'])->name('profile.upload-picture-ajax');
    Route::delete('/profile/delete-picture', [UserProfileController::class, 'deleteProfilePicture'])->name('profile.delete-picture');
});

// Public profile viewing (optional - if you want public profiles)
Route::get('/user/{username}', function($username) {
    $user = App\Models\User::where('username', $username)->firstOrFail();
    $stats = [
        'total_items_posted' => App\Models\Item::where('userID', $user->userID)->count(),
        'items_found' => App\Models\Item::where('userID', $user->userID)->where('itemType', 'found')->count(),
        'member_since' => $user->created_at->format('M Y')
    ];
    return view('profile.public', compact('user', 'stats'));
})->name('profile.public');


// Add this temporary test route at the bottom of your web.php
Route::post('/test-upload', function() {
    return response()->json(['success' => true, 'message' => 'Route works!']);
});






//nnnnnn



// Add these routes to your existing web.php file

// ============ LIVE CHAT ROUTES (USER SIDE) ============
Route::middleware(['auth'])->group(function () {
    // Escalation from chatbot
    Route::post('/chatbot/escalate', [App\Http\Controllers\ChatbotController::class, 'escalateToLiveChat'])->name('chatbot.escalate');
    
    // Live chat functionality
    Route::get('/livechat/current-session', [App\Http\Controllers\LiveChatController::class, 'getCurrentSession'])->name('livechat.current-session');
    Route::post('/livechat/send-message', [App\Http\Controllers\LiveChatController::class, 'sendMessage'])->name('livechat.send-message');
    Route::post('/livechat/history', [App\Http\Controllers\LiveChatController::class, 'getChatHistory'])->name('livechat.history');
    Route::post('/livechat/end-session', [App\Http\Controllers\LiveChatController::class, 'endSession'])->name('livechat.end-session');
    Route::post('/livechat/updates', [App\Http\Controllers\LiveChatController::class, 'getUpdates'])->name('livechat.updates');
    Route::get('/livechat/availability', [App\Http\Controllers\LiveChatController::class, 'checkAvailability'])->name('livechat.availability');
    // CRITICAL: Force-end route using controller method instead of closure
    Route::post('/livechat/force-end-session/{sessionId}', [App\Http\Controllers\LiveChatController::class, 'forceEndSession'])->name('livechat.force-end');
});

// ============ ADMIN LIVE CHAT ROUTES ============
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Live chat dashboard
    Route::get('/livechat', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'index'])->name('livechat.index');
    
    // Agent availability management
    Route::post('/livechat/availability', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'updateAvailability'])->name('livechat.update-availability');
    Route::get('/livechat/get-availability', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'getAvailability'])->name('livechat.get-availability');
    
    // Session management
    Route::get('/livechat/sessions', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'getSessions'])->name('livechat.sessions');
    Route::post('/livechat/sessions/{sessionId}/assign', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'assignSession'])->name('livechat.assign');
    Route::post('/livechat/sessions/{sessionId}/close', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'closeSession'])->name('livechat.close');
    
    // FIXED: Agent chat interface - these routes must match your JavaScript exactly
    Route::get('/livechat/chat/{sessionId}', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'chatInterface'])->name('livechat.chat');
    Route::post('/livechat/chat/{sessionId}/end-session', [App\Http\Controllers\LiveChatController::class, 'endChatSession'])->name('livechat.end-session');
    
    // IMPORTANT: These routes must match your JavaScript calls exactly
    // In your routes/web.php or routes file
Route::get('/admin/livechat/chat/{sessionId}/status', [LiveChatController::class, 'getSessionStatus']);
    Route::get('/livechat/chat/{sessionId}/messages', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'getMessages'])
        ->name('livechat.get-messages');
    Route::post('/livechat/chat/{sessionId}/send-message', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'sendMessage'])
        ->name('livechat.send-message'); // FIXED: Changed from 'send-admin-message' to 'send-message'
    
    
    
    // Real-time updates for admin
    Route::get('/livechat/admin-updates', [App\Http\Controllers\Admin\LiveChatAdminController::class, 'getRealTimeUpdates'])->name('livechat.admin-updates');
    
    // ============ ESCALATION TRIGGERS MANAGEMENT ============
    Route::prefix('escalation-triggers')->name('escalation.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\EscalationTriggerController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\Admin\EscalationTriggerController::class, 'store'])->name('store');
        Route::put('/{triggerId}', [App\Http\Controllers\Admin\EscalationTriggerController::class, 'update'])->name('update');
        Route::delete('/{triggerId}', [App\Http\Controllers\Admin\EscalationTriggerController::class, 'destroy'])->name('destroy');
        Route::post('/{triggerId}/toggle', [App\Http\Controllers\Admin\EscalationTriggerController::class, 'toggle'])->name('toggle');
    });
    
    // ============ LIVE CHAT REPORTS ============
    Route::prefix('livechat-reports')->name('livechat.reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\LiveChatReportsController::class, 'index'])->name('index');
        Route::get('/export', [App\Http\Controllers\Admin\LiveChatReportsController::class, 'export'])->name('export');
        Route::get('/analytics', [App\Http\Controllers\Admin\LiveChatReportsController::class, 'analytics'])->name('analytics');
    });
});

// ============ PUBLIC STATUS ENDPOINT ============
Route::get('/livechat/status', function() {
    try {
        $agentsOnline = App\Models\AgentAvailability::online()->count();
        $queueSize = App\Models\LiveChatSession::waiting()->count();
        
        return response()->json([
            'agents_online' => $agentsOnline,
            'queue_size' => $queueSize,
            'estimated_wait' => $agentsOnline > 0 ? 
                'Approximately ' . ceil(($queueSize / max($agentsOnline, 1)) * 5) . ' minutes' : 
                'Currently unavailable'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'agents_online' => 0,
            'queue_size' => 0,
            'estimated_wait' => 'Service unavailable'
        ]);
    }
})->name('livechat.public-status');



Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    
    
    // Simple Feedback Management Routes
    Route::prefix('feedback')->name('feedback.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'index'])->name('index');
        Route::get('/export', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'export'])->name('export'); // Move export before the parameterized route
        Route::get('/stats', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'getStats'])->name('stats');
        Route::get('/daily-stats', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'getDailyStats'])->name('daily-stats');
        Route::get('/{feedbackId}', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'show'])->name('show');
        Route::delete('/{feedbackId}', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'destroy'])->name('destroy');
        
        // AJAX endpoints
        Route::get('/api/stats', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'getStats'])->name('stats');
        Route::get('/api/daily-stats', [App\Http\Controllers\Admin\AdminFeedbackController::class, 'getDailyStats'])->name('daily-stats');
    });
});




































