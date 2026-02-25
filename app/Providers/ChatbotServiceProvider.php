<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\GeminiService;
use App\Services\LiveChatService;

class ChatbotServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        
        // Register GeminiService as singleton (no dependencies in constructor)
        $this->app->singleton(GeminiService::class, function ($app) {
            return new GeminiService();
        });

        // Register LiveChatService as singleton
        $this->app->singleton(LiveChatService::class, function ($app) {
            return new LiveChatService();
        });

        // Create aliases for backward compatibility
        $this->app->alias(GeminiService::class, 'chatbot.service');
        $this->app->alias(LiveChatService::class, 'livechat.service');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}