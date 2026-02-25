<?php

// Create this file: app/Console/Commands/CleanupBlacklist.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BlacklistService;

class CleanupBlacklist extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'blacklist:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Clean up expired blacklist entries and run automated detection';

    protected $blacklistService;

    public function __construct(BlacklistService $blacklistService)
    {
        parent::__construct();
        $this->blacklistService = $blacklistService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting blacklist cleanup...');

        try {
            // Clean up expired entries
            $expiredCount = $this->blacklistService->cleanupExpiredEntries();
            $this->info("Cleaned up {$expiredCount} expired blacklist entries.");

            // Run automated detection
            $flaggedUsers = $this->blacklistService->autoFlagSuspiciousUsers();
            $this->info("Detected " . count($flaggedUsers) . " users with suspicious activity.");

            if (count($flaggedUsers) > 0) {
                $this->table(
                    ['User ID', 'Username', 'Email', 'Complaints', 'Patterns'],
                    array_map(function ($flagged) {
                        return [
                            $flagged['user']->userID,
                            $flagged['user']->username,
                            $flagged['user']->userEmail,
                            $flagged['complaint_count'],
                            count($flagged['patterns']) . ' pattern(s)'
                        ];
                    }, $flaggedUsers)
                );
            }

            // Get current statistics
            $stats = $this->blacklistService->getBlacklistStats();
            $this->info("\nCurrent Blacklist Statistics:");
            $this->info("- Active: {$stats['total_active']}");
            $this->info("- Inactive: {$stats['total_inactive']}");
            $this->info("- Pending Appeals: {$stats['pending_appeals']}");

            $this->info('Blacklist cleanup completed successfully.');

        } catch (\Exception $e) {
            $this->error('Error during blacklist cleanup: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}

// Register this command in app/Console/Kernel.php by adding to the $commands array:
// protected $commands = [
//     Commands\CleanupBlacklist::class,
// ];

// And schedule it in the schedule() method:
// protected function schedule(Schedule $schedule)
// {
//     $schedule->command('blacklist:cleanup')->daily();
// }