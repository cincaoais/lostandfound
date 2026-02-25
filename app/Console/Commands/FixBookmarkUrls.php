<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SearchBookmark;

class FixBookmarkUrls extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookmarks:fix-urls';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix bookmark URLs to use correct routes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to fix bookmark URLs...');
        
        $bookmarks = SearchBookmark::all();
        $fixedCount = 0;
        $errorCount = 0;
        
        foreach ($bookmarks as $bookmark) {
            try {
                // Decode search parameters
                $params = is_string($bookmark->search_params) 
                    ? json_decode($bookmark->search_params, true) 
                    : $bookmark->search_params;
                
                if (!$params) {
                    $params = [];
                }
                
                $itemType = $params['item_type'] ?? 'all';
                
                // Generate correct base URL
                if ($itemType === 'lost') {
                    $baseUrl = route('items.lost');
                } elseif ($itemType === 'found') {
                    $baseUrl = route('items.found');
                } else {
                    $baseUrl = route('search');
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
                
                $fixedCount++;
                $this->line("Fixed bookmark: {$bookmark->name} -> {$fullUrl}");
                
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("Error fixing bookmark {$bookmark->id}: " . $e->getMessage());
            }
        }
        
        $this->info("Bookmark URL fixing completed!");
        $this->info("Fixed: {$fixedCount} bookmarks");
        if ($errorCount > 0) {
            $this->warn("Errors: {$errorCount} bookmarks had errors");
        }
        
        return 0;
    }
}