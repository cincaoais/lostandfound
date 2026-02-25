<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RewardClaims;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CleanupExpiredClaims extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rewards:cleanup-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup expired reward claims and refund points to users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of expired reward claims...');
        
        // Find all expired verification claims
        $expiredClaims = RewardClaims::with(['user', 'rewardItem'])
            ->where('status', RewardClaims::STATUS_PENDING_VERIFICATION)
            ->where('verification_expires_at', '<=', Carbon::now())
            ->get();
        
        if ($expiredClaims->isEmpty()) {
            $this->info('No expired claims found.');
            return;
        }
        
        $this->info("Found {$expiredClaims->count()} expired claims to process...");
        
        $processedCount = 0;
        $errorCount = 0;
        
        foreach ($expiredClaims as $claim) {
            try {
                DB::beginTransaction();
                
                // Refund points to user
                $user = $claim->user;
                if ($user) {
                    $user->points += $claim->rewardItem->pointcost;
                    $user->save();
                    
                    $this->line("Refunded {$claim->rewardItem->pointcost} points to user {$user->username}");
                }
                
                // Mark claim as expired
                $claim->status = RewardClaims::STATUS_EXPIRED;
                $claim->verification_code = null; // Clear the code
                $claim->save();
                
                // Log the cleanup action
                Log::info('Expired reward claim cleaned up', [
                    'claim_id' => $claim->claimId,
                    'user_id' => $claim->userID,
                    'reward_item' => $claim->rewardItem->name,
                    'points_refunded' => $claim->rewardItem->pointcost,
                    'expired_at' => $claim->verification_expires_at
                ]);
                
                DB::commit();
                $processedCount++;
                
            } catch (\Exception $e) {
                DB::rollback();
                $errorCount++;
                
                $this->error("Error processing claim {$claim->claimId}: " . $e->getMessage());
                
                Log::error('Error cleaning up expired claim', [
                    'claim_id' => $claim->claimId,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        $this->info("Cleanup completed!");
        $this->info("Successfully processed: {$processedCount} claims");
        
        if ($errorCount > 0) {
            $this->warn("Errors encountered: {$errorCount} claims");
        }
        
        return Command::SUCCESS;
    }
}