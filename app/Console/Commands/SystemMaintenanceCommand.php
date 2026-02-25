<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\AuditLogController;
use Illuminate\Console\Command;

class SystemMaintenanceCommand extends Command
{
    protected $signature = 'system:maintenance';
    protected $description = 'Run system maintenance tasks';

    public function handle()
    {
        // Perform maintenance tasks
        $expiredItems = Item::where('created_at', '<', now()->subDays(30))->count();
        
        if ($expiredItems > 0) {
            Item::where('created_at', '<', now()->subDays(30))->delete();
            
            // Log maintenance activity
            AuditLogController::logSystemActivity(
                'Auto Cleanup',
                "Automatically removed {$expiredItems} expired items older than 30 days"
            );
        }

        $this->info('System maintenance completed');
    }
}
