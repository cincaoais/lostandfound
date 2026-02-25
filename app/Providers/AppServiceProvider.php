<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;   
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use App\Models\Claim;


class AppServiceProvider extends ServiceProvider {

    /**
     * Register any application services.
     */
    public function register(): void {
        // Register BlacklistService
        $this->app->singleton(BlacklistService::class, function ($app) {
            return new BlacklistService();
        });
        
        
        $this->app->singleton(\App\Services\LiveChatService::class, function ($app) {
        return new \App\Services\LiveChatService();
    });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {
        DB::listen(function ($query) {
            Log::info('SQL Query: ' . $query->sql);
            Log::info('Bindings: ' . json_encode($query->bindings));
        });
        
        View::composer('layouts.app', function ($view) {
            $claims = collect(); // Empty collection by default
            
            // Only get claims if user is authenticated
            if (Auth::check()) {
                try {
                    // Adjust this query to match your actual Claim model and relationships
                    $claims = Claim::where('claimer_id', Auth::id())->get();
                    
                    // Alternative if you have a different relationship:
                    // $claims = Auth::user()->claims()->get();
                } catch (\Exception $e) {
                    // Log error and use empty collection
                    Log::error('Failed to load user claims: ' . $e->getMessage());
                    $claims = collect();
                }
            }
            
            $view->with('claims', $claims);
        });
        
     //    if (app()->environment('local')) {
      //  URL::forceScheme('https');
   // }
    }
}
