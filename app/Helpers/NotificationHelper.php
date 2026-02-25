<?php

namespace App\Helpers;

use App\Models\Notification;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class NotificationHelper
{
    /**
     * Create a notification for admins about new item postings
     */
    public static function createItemNotification($item, $user)
    {
        try {
            // Format the notification message
            $itemTypeDisplay = ucfirst($item->itemType);
            $colorInfo = $item->color ? " ({$item->color})" : '';
            $sizeInfo = $item->size ? " - {$item->size}" : '';
            
            $message = "New {$itemTypeDisplay} Item: {$item->category}{$colorInfo}{$sizeInfo} - {$item->description} at {$item->location} by {$user->userName}";
            
            // Create notification record for admin review (userID = null means admin notification)
            $notification = Notification::create([
                'userID' => null, // null means this is for admin/system
                'message' => $message,
                'timestamp' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            // Also log this as a system activity in audit logs
            AuditLogController::logSystemActivity(
                'Item Notification Created',
                "Notification created for new {$item->itemType} item (ID: {$item->itemID}) posted by user {$user->userName} ({$user->userEmail})"
            );

            Log::info("Notification created for new {$item->itemType} item", [
                'notification_id' => $notification->id,
                'item_id' => $item->itemID,
                'user_id' => $user->userID,
                'item_type' => $item->itemType,
                'category' => $item->category,
                'location' => $item->location
            ]);

            return $notification;

        } catch (\Exception $e) {
            Log::error('Error creating item notification: ' . $e->getMessage(), [
                'item_id' => $item->itemID ?? 'unknown',
                'user_id' => $user->userID ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Don't throw the exception to prevent disrupting the main item creation process
            return null;
        }
    }

    /**
     * Create a notification for users about item status changes
     */
    public static function createStatusChangeNotification($item, $oldStatus, $newStatus, $adminUser = null)
    {
        try {
            $adminInfo = $adminUser ? " by admin {$adminUser->adminName}" : '';
            $message = "Your {$item->itemType} item '{$item->description}' status changed from '{$oldStatus}' to '{$newStatus}'{$adminInfo}";
            
            // Create notification for the item owner
            $notification = Notification::create([
                'userID' => $item->userID,
                'message' => $message,
                'timestamp' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            // Log the notification creation
            AuditLogController::logSystemActivity(
                'Status Change Notification',
                "Status change notification sent to user {$item->userID} for item {$item->itemID}"
            );

            return $notification;

        } catch (\Exception $e) {
            Log::error('Error creating status change notification: ' . $e->getMessage(), [
                'item_id' => $item->itemID ?? 'unknown',
                'user_id' => $item->userID ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Create a notification for item claims
     */
    public static function createClaimNotification($item, $claimerUser, $message = '')
    {
        try {
            $notificationMessage = "Your {$item->itemType} item '{$item->description}' has been claimed by {$claimerUser->userName}";
            
            if ($message) {
                $notificationMessage .= ". Message: {$message}";
            }
            
            // Create notification for the item owner
            $notification = Notification::create([
                'userID' => $item->userID,
                'message' => $notificationMessage,
                'timestamp' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            // Also create notification for admins
            $adminNotification = Notification::create([
                'userID' => null, // Admin notification
                'message' => "Item Claimed: {$item->category} '{$item->description}' claimed by {$claimerUser->userName}",
                'timestamp' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            // Log the notification creation
            AuditLogController::logSystemActivity(
                'Item Claim Notification',
                "Claim notification sent for item {$item->itemID} to user {$item->userID} and admin"
            );

            return ['user_notification' => $notification, 'admin_notification' => $adminNotification];

        } catch (\Exception $e) {
            Log::error('Error creating claim notification: ' . $e->getMessage(), [
                'item_id' => $item->itemID ?? 'unknown',
                'owner_user_id' => $item->userID ?? 'unknown',
                'claimer_user_id' => $claimerUser->userID ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get notification count for a specific user or admin
     */
    public static function getNotificationCount($userID = null, $days = 30)
    {
        try {
            $query = Notification::where('timestamp', '>=', Carbon::now()->subDays($days));
            
            if ($userID === null) {
                // Admin notifications (userID is null)
                $query->whereNull('userID');
            } else {
                // User notifications
                $query->where('userID', $userID);
            }
            
            return $query->count();
            
        } catch (\Exception $e) {
            Log::error('Error getting notification count: ' . $e->getMessage(), [
                'user_id' => $userID,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Get recent notifications for a specific user or admin
     */
    public static function getRecentNotifications($userID = null, $limit = 10)
    {
        try {
            $query = Notification::orderBy('timestamp', 'desc')->limit($limit);
            
            if ($userID === null) {
                // Admin notifications (userID is null)
                $query->whereNull('userID');
            } else {
                // User notifications
                $query->where('userID', $userID);
            }
            
            return $query->get();
            
        } catch (\Exception $e) {
            Log::error('Error getting recent notifications: ' . $e->getMessage(), [
                'user_id' => $userID,
                'error' => $e->getMessage()
            ]);
            return collect();
        }
    }

    /**
     * Mark notifications as read (for future enhancement)
     */
    public static function markAsRead($notificationIds)
    {
        try {
            // This would require adding a 'read_at' column to notifications table
            // For now, we'll just log the action
            Log::info('Notifications marked as read', [
                'notification_ids' => $notificationIds,
                'timestamp' => Carbon::now()
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error marking notifications as read: ' . $e->getMessage(), [
                'notification_ids' => $notificationIds,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Clean up old notifications
     */
    public static function cleanupOldNotifications($days = 90)
    {
        try {
            $cutoffDate = Carbon::now()->subDays($days);
            $deletedCount = Notification::where('timestamp', '<', $cutoffDate)->delete();
            
            AuditLogController::logSystemActivity(
                'Notification Cleanup',
                "Deleted {$deletedCount} notifications older than {$days} days"
            );
            
            Log::info("Cleaned up {$deletedCount} old notifications", [
                'cutoff_date' => $cutoffDate,
                'deleted_count' => $deletedCount
            ]);
            
            return $deletedCount;
            
        } catch (\Exception $e) {
            Log::error('Error cleaning up old notifications: ' . $e->getMessage(), [
                'days' => $days,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Create a general system notification
     */
    public static function createSystemNotification($message, $userID = null)
    {
        try {
            $notification = Notification::create([
                'userID' => $userID,
                'message' => $message,
                'timestamp' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            AuditLogController::logSystemActivity(
                'System Notification Created',
                "System notification created: {$message}"
            );

            return $notification;

        } catch (\Exception $e) {
            Log::error('Error creating system notification: ' . $e->getMessage(), [
                'message' => $message,
                'user_id' => $userID,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}