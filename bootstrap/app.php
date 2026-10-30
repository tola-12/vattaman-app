<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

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

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof ValidationException ||
                $e instanceof AuthenticationException ||
                $e instanceof AuthorizationException ||
                $e instanceof HttpExceptionInterface) {
                return null;
            }

            if ($request->has('debug') || env('APP_DEBUG') === true || env('APP_DEBUG') === 'true') {
                return response(
                    "<div style='font-family:sans-serif;padding:30px;background:#fff1f2;border:2px solid #e11d48;border-radius:12px;margin:20px;color:#881337'>"
                    ."<h2 style='margin-top:0'>⚠️ Application Error Details</h2>"
                    ."<p style='font-size:16px'><strong>Class:</strong> ".htmlspecialchars(get_class($e)).'</p>'
                    ."<p style='font-size:18px;color:#be123c'><strong>Message:</strong> ".htmlspecialchars($e->getMessage()).'</p>'
                    ."<p style='font-size:14px'><strong>File:</strong> ".htmlspecialchars($e->getFile()).' : line '.htmlspecialchars($e->getLine()).'</p>'
                    ."<pre style='background:#ffffff;padding:15px;border-radius:8px;overflow:auto;max-height:400px;font-size:13px;border:1px solid #fda4af'>".htmlspecialchars($e->getTraceAsString()).'</pre>'
                    .'</div>',
                    500
                );
            }
        });
    })->create();
