<?php
namespace App\Listeners;

use App\Http\Controllers\Admin\AuditLogController;
use App\Events\ItemStatusChanged;

class LogItemStatusChange
{
    public function handle(ItemStatusChanged $event)
    {
        AuditLogController::logItemStatusChange(
            $event->item->id,
            $event->oldStatusId,
            $event->newStatusId,
            $event->userId,
            $event->adminId,
            $event->comment
        );
    }
}
