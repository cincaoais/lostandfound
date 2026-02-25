<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\SearchBookmark;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix existing bookmark URLs
        $bookmarks = SearchBookmark::all();
        
        foreach ($bookmarks as $bookmark) {
            $params = is_string($bookmark->search_params) 
                ? json_decode($bookmark->search_params, true) 
                : $bookmark->search_params;
            
            if (!$params) {
                $params = [];
            }
            
            $itemType = $params['item_type'] ?? 'all';
            
            // Generate correct base URL
            if ($itemType === 'lost') {
                $baseUrl = url('/items/lost'); // Use direct URL since route() may not work in migration
            } elseif ($itemType === 'found') {
                $baseUrl = url('/items/found');
            } else {
                $baseUrl = url('/search');
            }
            
            // Build full URL with parameters
            $fullUrl = $baseUrl;
            if (!empty($params)) {
                $fullUrl .= '?' . http_build_query($params);
            }
            
            // Update the bookmark
            $bookmark->update([
                'url' => $fullUrl,
                'search_params' => json_encode($params)
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this migration
    }
};