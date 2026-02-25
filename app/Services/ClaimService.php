<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Claim;
use App\Models\ItemLink;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ClaimService
{
    /**
     * Handle claim approval and check for item linking
     */
    public function approveClaim(Claim $claim)
    {
        return DB::transaction(function () use ($claim) {
            // 1. Approve the claim
            $claim->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth('admin')->id()
            ]);

            // 2. Mark found item as claimed
            $foundItem = $claim->item;
            $foundItem->update(['itemType' => 'claimed']);

            // 3. Check if claimer has a matching lost item
            $this->checkAndLinkMatchingItems($claim);

            return $claim;
        });
    }

    /**
     * Check for matching lost items and link if found
     */
    private function checkAndLinkMatchingItems(Claim $claim)
    {
        $foundItem = $claim->item;
        $claimer = $claim->claimer;

        // Find potential matching lost items by the same user
        $claimerLostItems = Item::where('userID', $claimer->userID)
            ->where('itemType', 'lost')
            ->where('category', $foundItem->category)
            ->get();

        foreach ($claimerLostItems as $lostItem) {
            if ($this->itemsMatch($lostItem, $foundItem)) {
                $this->linkItems($lostItem, $foundItem, $claim);
                break; // Link only the first matching item
            }
        }
    }

    /**
     * Check if two items are likely the same
     */
    private function itemsMatch(Item $lostItem, Item $foundItem): bool
    {
        $matchScore = 0;
        $totalChecks = 0;

        // Check category (must match)
        if ($lostItem->category !== $foundItem->category) {
            return false;
        }

        // Check color
        if ($lostItem->color && $foundItem->color) {
            $totalChecks++;
            if (strtolower($lostItem->color) === strtolower($foundItem->color)) {
                $matchScore++;
            }
        }

        // Check size
        if ($lostItem->size && $foundItem->size) {
            $totalChecks++;
            if (strtolower($lostItem->size) === strtolower($foundItem->size)) {
                $matchScore++;
            }
        }

        // Check location proximity (simplified)
        if ($lostItem->location && $foundItem->location) {
            $totalChecks++;
            if (stripos($lostItem->location, $foundItem->location) !== false || 
                stripos($foundItem->location, $lostItem->location) !== false) {
                $matchScore++;
            }
        }

        // Check date proximity (within 7 days)
        $daysDiff = abs($lostItem->date->diffInDays($foundItem->date));
        if ($daysDiff <= 7) {
            $totalChecks++;
            $matchScore++;
        }

        // Check description similarity (basic keyword matching)
        $lostKeywords = explode(' ', strtolower($lostItem->description));
        $foundKeywords = explode(' ', strtolower($foundItem->description));
        $commonKeywords = array_intersect($lostKeywords, $foundKeywords);
        
        if (count($commonKeywords) >= 1) { // At least 1 common word
            $totalChecks++;
            $matchScore++;
        }

        // Return true if 60% or more criteria match
        return $totalChecks > 0 && ($matchScore / $totalChecks) >= 0.6;
    }

    /**
     * Link lost and found items
     */
    private function linkItems(Item $lostItem, Item $foundItem, Claim $claim)
    {
        try {
            // Create item link
            ItemLink::create([
                'lost_item_id' => $lostItem->itemID,
                'found_item_id' => $foundItem->itemID,
                'linked_by' => auth('admin')->id(),
                'linking_reason' => "Auto-linked: User {$claim->claimer->username} claimed found item that matches their lost item report",
                'status' => 'confirmed'
            ]);

            // Update both items
            $lostItem->update([
                'itemType' => 'resolved',
                'linked_item_id' => $foundItem->itemID,
                'resolved_at' => now(),
                'resolution_notes' => 'Automatically resolved - matching found item was claimed by the same user'
            ]);

            $foundItem->update([
                'linked_item_id' => $lostItem->itemID
            ]);

            // Create notifications
            $this->createLinkingNotifications($lostItem, $foundItem, $claim);

            Log::info("Items linked successfully", [
                'lost_item_id' => $lostItem->itemID,
                'found_item_id' => $foundItem->itemID,
                'claim_id' => $claim->id,
                'user_id' => $claim->claimer->userID
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to link items: ' . $e->getMessage(), [
                'lost_item_id' => $lostItem->itemID,
                'found_item_id' => $foundItem->itemID,
                'claim_id' => $claim->id
            ]);
            throw $e;
        }
    }

    /**
     * Create notifications for item linking
     */
    private function createLinkingNotifications(Item $lostItem, Item $foundItem, Claim $claim)
    {
        $currentTimestamp = now();
        $claimer = $claim->claimer;

        // Notify the user that their items have been linked
        Notification::create([
            'userID' => $claimer->userID,
            'message' => "Great news! Your lost item '{$lostItem->description}' has been automatically matched with the found item you claimed. Both items have been marked as resolved.",
            'timestamp' => $currentTimestamp,
            'is_read' => false,
            'data' => json_encode([
                'type' => 'items_linked',
                'lost_item_id' => $lostItem->itemID,
                'found_item_id' => $foundItem->itemID,
                'claim_id' => $claim->id,
                'linked_at' => $currentTimestamp->toISOString()
            ])
        ]);

        // If someone else found the item, notify them too
        if ($foundItem->user && $foundItem->user->userID !== $claimer->userID) {
            Notification::create([
                'userID' => $foundItem->user->userID,
                'message' => "The item '{$foundItem->description}' you found has been successfully claimed by its original owner and both items have been linked. Thank you for helping!",
                'timestamp' => $currentTimestamp,
                'is_read' => false,
                'data' => json_encode([
                    'type' => 'found_item_claimed_and_linked',
                    'found_item_id' => $foundItem->itemID,
                    'lost_item_id' => $lostItem->itemID,
                    'claimer_name' => $claimer->username,
                    'linked_at' => $currentTimestamp->toISOString()
                ])
            ]);
        }
    }

    /**
     * Manual item linking by admin
     */
    public function manualLinkItems(Item $lostItem, Item $foundItem, string $reason, $adminId = null)
    {
        return DB::transaction(function () use ($lostItem, $foundItem, $reason, $adminId) {
            // Validate items can be linked
            if ($lostItem->itemType !== 'lost' || !in_array($foundItem->itemType, ['found', 'claimed'])) {
                throw new \Exception('Items cannot be linked due to their current status');
            }

            // Create link
            ItemLink::create([
                'lost_item_id' => $lostItem->itemID,
                'found_item_id' => $foundItem->itemID,
                'linked_by' => $adminId ?: auth('admin')->id(),
                'linking_reason' => $reason,
                'status' => 'confirmed'
            ]);

            // Update items
            $lostItem->update([
                'itemType' => 'resolved',
                'linked_item_id' => $foundItem->itemID,
                'resolved_at' => now(),
                'resolution_notes' => 'Manually linked by admin: ' . $reason
            ]);

            $foundItem->update([
                'linked_item_id' => $lostItem->itemID
            ]);

            return true;
        });
    }
}