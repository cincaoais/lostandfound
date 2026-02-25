<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LoginAttempt;

class CleanupLoginAttempts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:cleanup-login-attempts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired login attempt records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Cleaning up expired login attempt records...');
        
        $deletedCount = LoginAttempt::cleanupExpiredRecords();
        
        $this->info("Cleaned up {$deletedCount} expired login attempt records.");
        
        return 0;
    }
}