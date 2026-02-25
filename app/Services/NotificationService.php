<?php

namespace App\Services;

use App\Http\Controllers\Admin\AuditLogController;

class NotificationService
{
    public function sendBulkNotification($userIds, $message, $adminId)
    {
        // Send notifications logic here...
        
        // Log the bulk notification
        AuditLogController::logAdminActivity(
            $adminId,
            'Bulk Notification Sent',
            "Sent notification to " . count($userIds) . " users: {$message}"
        );
    }
}

