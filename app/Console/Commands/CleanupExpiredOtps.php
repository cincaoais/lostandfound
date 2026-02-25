<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserOtp;

class CleanupExpiredOtps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:cleanup {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired OTP codes from the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting OTP cleanup...');

        try {
            // Get count of expired OTPs before deletion
            $expiredCount = UserOtp::where('expires_at', '<', now())->count();

            if ($expiredCount === 0) {
                $this->info('No expired OTP codes found.');
                return Command::SUCCESS;
            }

            // Show what will be deleted if not forced
            if (!$this->option('force')) {
                $this->warn("Found {$expiredCount} expired OTP codes to delete.");
                
                if (!$this->confirm('Do you want to proceed with cleanup?')) {
                    $this->info('Cleanup cancelled.');
                    return Command::SUCCESS;
                }
            }

            // Perform cleanup
            $deletedCount = UserOtp::cleanupExpired();

            $this->info("Successfully cleaned up {$deletedCount} expired OTP codes.");

            // Also clean up used OTPs older than 24 hours for security
            $oldUsedCount = UserOtp::where('is_used', true)
                                  ->where('updated_at', '<', now()->subDay())
                                  ->count();

            if ($oldUsedCount > 0) {
                $deletedUsed = UserOtp::where('is_used', true)
                                     ->where('updated_at', '<', now()->subDay())
                                     ->delete();
                
                $this->info("Also cleaned up {$deletedUsed} old used OTP codes.");
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Error during OTP cleanup: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}