<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Notification;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ItemMatchingService
{
    /**
     * Find potential matches for a newly created item.
     * If the new item is 'found', search 'lost' items and vice versa.
     */
    public function findMatches(Item $newItem): Collection
    {
        $oppositeType = $newItem->itemType === 'found' ? 'lost' : 'found';

        $candidates = Item::where('itemType', $oppositeType)
            ->where('itemID', '!=', $newItem->itemID)
            ->where('userID', '!=', $newItem->userID)
            ->where('created_at', '>=', now()->subMonths(3))
            ->get();

        $matches = collect();

        foreach ($candidates as $candidate) {
            $score = $this->calculateMatchScore($newItem, $candidate);
            if ($score >= 50) {
                $candidate->match_score = $score;
                $matches->push($candidate);
            }
        }

        return $matches->sortByDesc('match_score')->take(5);
    }

    /**
     * Calculate a match score between two items (0-100).
     */
    private function calculateMatchScore(Item $itemA, Item $itemB): int
    {
        $score = 0;

        // Exact category match (+40)
        if ($itemA->category === $itemB->category) {
            $score += 40;
        }

        // Same color (+20)
        if ($itemA->color && $itemB->color && strtolower($itemA->color) === strtolower($itemB->color)) {
            $score += 20;
        }

        // Same size (+10)
        if ($itemA->size && $itemB->size && strtolower($itemA->size) === strtolower($itemB->size)) {
            $score += 10;
        }

        // Similar location (+15)
        if ($itemA->location && $itemB->location) {
            $locA = strtolower($itemA->location);
            $locB = strtolower($itemB->location);
            if ($locA === $locB) {
                $score += 15;
            } elseif (str_contains($locA, $locB) || str_contains($locB, $locA)) {
                $score += 10;
            }
        }

        // Date proximity within 14 days (+15)
        if ($itemA->date && $itemB->date) {
            $daysDiff = abs($itemA->date->diffInDays($itemB->date));
            if ($daysDiff <= 3) {
                $score += 15;
            } elseif ($daysDiff <= 7) {
                $score += 10;
            } elseif ($daysDiff <= 14) {
                $score += 5;
            }
        }

        return $score;
    }

    /**
     * Notify both parties when a match is found.
     */
    public function notifyMatches(Item $newItem, Collection $matches): void
    {
        foreach ($matches as $matchedItem) {
            $score = $matchedItem->match_score;
            $confidence = $score >= 80 ? 'High' : ($score >= 60 ? 'Medium' : 'Possible');

            // Notify the owner of the new item
            Notification::create([
                'userID' => $newItem->userID,
                'message' => "[{$confidence} Match] A {$matchedItem->itemType} item \"{$matchedItem->description}\" in {$matchedItem->location} may match your {$newItem->itemType} item.",
                'timestamp' => now(),
                'is_read' => false,
                'data' => json_encode([
                    'type' => 'item_match',
                    'matched_item_id' => $matchedItem->itemID,
                    'match_score' => $score,
                ])
            ]);

            // Notify the owner of the matched item
            Notification::create([
                'userID' => $matchedItem->userID,
                'message' => "[{$confidence} Match] A new {$newItem->itemType} item \"{$newItem->description}\" in {$newItem->location} may match your {$matchedItem->itemType} item.",
                'timestamp' => now(),
                'is_read' => false,
                'data' => json_encode([
                    'type' => 'item_match',
                    'matched_item_id' => $newItem->itemID,
                    'match_score' => $score,
                ])
            ]);
        }
    }
}
