<?php

namespace App\Services;

use App\Models\Item;
use Carbon\Carbon;

class SimpleDuplicateBlocker
{
    // Configuration
    const EXACT_DUPLICATE_HOURS = 24;        
    const SIMILAR_DUPLICATE_HOURS = 72;       
    const RATE_LIMIT_HOURS = 1;               
    const SIMILARITY_THRESHOLD = 75;          // Lowered from 85 to 75 for better detection
    const DESCRIPTION_SIMILARITY_THRESHOLD = 80; // Lowered from 90 to 80
    const COMBINED_SIMILARITY_THRESHOLD = 70; // New: Combined field similarity
    
    /**
     * Enhanced duplicate detection with multiple comprehensive strategies
     */
    public function shouldBlockItem($userId, $itemData, $itemType)
    {
        // Strategy 1: Exact duplicates (same description + category + location)
        if ($this->hasExactDuplicate($userId, $itemData, $itemType)) {
            return [
                'blocked' => true,
                'reason' => 'You have already posted this exact item recently. Please check your previous posts.'
            ];
        }
        
        // Strategy 2: Core fields match (description + location + size + color)
        if ($this->hasCoreFieldsMatch($userId, $itemData, $itemType)) {
            return [
                'blocked' => true,
                'reason' => 'You have posted an item with the same description, location, size, and color recently. This appears to be a duplicate.'
            ];
        }
        
        // Strategy 3: High similarity in description + location
        if ($this->hasHighDescriptionLocationSimilarity($userId, $itemData, $itemType)) {
            return [
                'blocked' => true,
                'reason' => 'You have posted a very similar item at the same location recently. Please check your existing posts.'
            ];
        }
        
        // Strategy 4: Combined field similarity (comprehensive check)
        if ($this->hasCombinedFieldSimilarity($userId, $itemData, $itemType)) {
            return [
                'blocked' => true,
                'reason' => 'You have posted a similar item recently with matching details. Please edit your existing post instead.'
            ];
        }
        
        // Strategy 5: Rate limiting (same category only)
        if ($this->isPostingTooFrequently($userId, $itemType, $itemData['category'])) {
            return [
                'blocked' => true,
                'reason' => 'Please wait before posting another item in this category. You can only post one item per hour.'
            ];
        }
        
        return ['blocked' => false, 'reason' => ''];
    }
    
    /**
     * Strategy 1: Exact duplicates
     */
    private function hasExactDuplicate($userId, $itemData, $itemType)
    {
        $cutoffTime = Carbon::now()->subHours(self::EXACT_DUPLICATE_HOURS);
        
        return Item::where('userID', $userId)
            ->where('itemType', $itemType)
            ->where('created_at', '>=', $cutoffTime)
            ->where('description', $itemData['description'])
            ->where('category', $itemData['category'])
            ->where('location', $itemData['location'])
            ->exists();
    }
    
    /**
     * Strategy 2: Core fields match (NEW)
     * Checks if description + location + size + color are the same or very similar
     */
    private function hasCoreFieldsMatch($userId, $itemData, $itemType)
    {
        $cutoffTime = Carbon::now()->subHours(self::SIMILAR_DUPLICATE_HOURS);
        
        $recentItems = Item::where('userID', $userId)
            ->where('itemType', $itemType)
            ->where('created_at', '>=', $cutoffTime)
            ->get(['description', 'location', 'size', 'color']);
        
        foreach ($recentItems as $existingItem) {
            $matches = 0;
            $totalFields = 0;
            
            // Check description similarity
            if (!empty($itemData['description']) && !empty($existingItem->description)) {
                similar_text(
                    strtolower(trim($itemData['description'])), 
                    strtolower(trim($existingItem->description)), 
                    $descPercent
                );
                if ($descPercent >= 85) $matches++;
                $totalFields++;
            }
            
            // Check location similarity
            if (!empty($itemData['location']) && !empty($existingItem->location)) {
                similar_text(
                    strtolower(trim($itemData['location'])), 
                    strtolower(trim($existingItem->location)), 
                    $locPercent
                );
                if ($locPercent >= 90) $matches++;
                $totalFields++;
            }
            
            // Check exact size match
            if (!empty($itemData['size']) && !empty($existingItem->size)) {
                if (strtolower(trim($itemData['size'])) === strtolower(trim($existingItem->size))) {
                    $matches++;
                }
                $totalFields++;
            }
            
            // Check exact color match
            if (!empty($itemData['color']) && !empty($existingItem->color)) {
                if (strtolower(trim($itemData['color'])) === strtolower(trim($existingItem->color))) {
                    $matches++;
                }
                $totalFields++;
            }
            
            // If 3 or more core fields match, it's likely a duplicate
            if ($matches >= 3 && $totalFields >= 3) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Strategy 3: High similarity in description + location (NEW)
     */
    private function hasHighDescriptionLocationSimilarity($userId, $itemData, $itemType)
    {
        $cutoffTime = Carbon::now()->subHours(self::SIMILAR_DUPLICATE_HOURS);
        
        $recentItems = Item::where('userID', $userId)
            ->where('itemType', $itemType)
            ->where('created_at', '>=', $cutoffTime)
            ->get(['description', 'location']);
        
        foreach ($recentItems as $existingItem) {
            $descSimilarity = 0;
            $locSimilarity = 0;
            
            // Check description similarity
            if (!empty($itemData['description']) && !empty($existingItem->description)) {
                similar_text(
                    strtolower(trim($itemData['description'])), 
                    strtolower(trim($existingItem->description)), 
                    $descSimilarity
                );
            }
            
            // Check location similarity
            if (!empty($itemData['location']) && !empty($existingItem->location)) {
                similar_text(
                    strtolower(trim($itemData['location'])), 
                    strtolower(trim($existingItem->location)), 
                    $locSimilarity
                );
            }
            
            // If both description and location are highly similar, it's a duplicate
            if ($descSimilarity >= 80 && $locSimilarity >= 85) {
                return true;
            }
            
            // Alternative: Very high description similarity at same location
            if ($descSimilarity >= 90 && $locSimilarity >= 70) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Strategy 4: Combined field similarity (ENHANCED)
     */
    private function hasCombinedFieldSimilarity($userId, $itemData, $itemType)
    {
        $cutoffTime = Carbon::now()->subHours(self::SIMILAR_DUPLICATE_HOURS);
        
        $recentItems = Item::where('userID', $userId)
            ->where('itemType', $itemType)
            ->where('created_at', '>=', $cutoffTime)
            ->get(['description', 'location', 'color', 'size']);
        
        foreach ($recentItems as $existingItem) {
            $overallSimilarity = $this->calculateEnhancedSimilarity($itemData, $existingItem);
            
            if ($overallSimilarity >= self::COMBINED_SIMILARITY_THRESHOLD) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Strategy 5: Rate limiting (unchanged)
     */
    private function isPostingTooFrequently($userId, $itemType, $category)
    {
        $cutoffTime = Carbon::now()->subHours(self::RATE_LIMIT_HOURS);
        
        return Item::where('userID', $userId)
            ->where('itemType', $itemType)
            ->where('category', $category)
            ->where('created_at', '>=', $cutoffTime)
            ->exists();
    }
    
    /**
     * Enhanced similarity calculation with stricter matching
     */
    private function calculateEnhancedSimilarity($newItem, $existingItem)
    {
        $similarities = [];
        $weights = [
            'description' => 0.5,  // Most important
            'location' => 0.3,     // Very important
            'color' => 0.1,        // Important for matching
            'size' => 0.1          // Important for matching
        ];
        
        foreach ($weights as $field => $weight) {
            $newValue = strtolower(trim($newItem[$field] ?? ''));
            $existingValue = strtolower(trim($existingItem->$field ?? ''));
            
            if (empty($newValue) || empty($existingValue)) {
                continue;
            }
            
            if ($field === 'color' || $field === 'size') {
                // For color and size, use exact matching (more strict)
                $similarity = ($newValue === $existingValue) ? 100 : 0;
            } else {
                // For description and location, use fuzzy matching
                similar_text($newValue, $existingValue, $similarity);
            }
            
            $similarities[$field] = [
                'similarity' => $similarity,
                'weight' => $weight
            ];
        }
        
        // Calculate weighted average
        $totalSimilarity = 0;
        $totalWeight = 0;
        
        foreach ($similarities as $data) {
            $totalSimilarity += $data['similarity'] * $data['weight'];
            $totalWeight += $data['weight'];
        }
        
        $overallSimilarity = $totalWeight > 0 ? $totalSimilarity / $totalWeight : 0;
        
        // Bonus points for exact matches in multiple fields
        $exactMatches = 0;
        foreach ($similarities as $data) {
            if ($data['similarity'] >= 95) {
                $exactMatches++;
            }
        }
        
        // If 2+ fields are nearly exact matches, boost the similarity score
        if ($exactMatches >= 2) {
            $overallSimilarity = min(100, $overallSimilarity + 15);
        }
        
        return $overallSimilarity;
    }
    
    /**
     * Debug method to see why an item was blocked
     */
    public function getDetailedBlockedReason($userId, $itemData, $itemType)
    {
        $reasons = [];
        
        if ($this->hasExactDuplicate($userId, $itemData, $itemType)) {
            $reasons[] = 'Exact duplicate (same description + category + location)';
        }
        
        if ($this->hasCoreFieldsMatch($userId, $itemData, $itemType)) {
            $reasons[] = 'Core fields match (description + location + size + color)';
        }
        
        if ($this->hasHighDescriptionLocationSimilarity($userId, $itemData, $itemType)) {
            $reasons[] = 'High description + location similarity';
        }
        
        if ($this->hasCombinedFieldSimilarity($userId, $itemData, $itemType)) {
            $reasons[] = 'Combined field similarity too high';
        }
        
        if ($this->isPostingTooFrequently($userId, $itemType, $itemData['category'])) {
            $reasons[] = 'Rate limit exceeded';
        }
        
        return $reasons;
    }
}