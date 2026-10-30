<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Trust all reverse proxies from Vercel/Cloudflare (HTTPS detection & real client IP)
        $middleware->trustProxies(at: '*');

        // ចុះឈ្មោះ Alias សម្រាប់ CheckRole Middleware
        $middleware->alias([
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (Throwable $e) {
            error_log('*** VERCEL_ERROR_START *** '.get_class($e).': '.$e->getMessage().' at '.$e->getFile().':'.$e->getLine().' *** VERCEL_ERROR_END ***');
        });
    })->create();
