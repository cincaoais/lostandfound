<?php


namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;


class Kernel extends HttpKernel
{
protected $middleware = [
    // ... other middleware
    \App\Http\Middleware\AuditLogMiddleware::class,
];

// OR in specific middleware groups:
protected $middlewareGroups = [
    'web' => [
        // ... other middleware
        \App\Http\Middleware\AuditLogMiddleware::class,
    ],
];
protected $routeMiddleware = [
    // ... existing middleware
    'audit.log' => \App\Http\Middleware\AuditLogMiddleware::class,
];
}