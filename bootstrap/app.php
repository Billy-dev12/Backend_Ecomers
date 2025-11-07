<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ✅ TAMBAHKAN INI - CORS Middleware
        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);

        $middleware->alias([
            'check.role' => \App\Http\Middleware\CheckRole::class,
            'product.owner' => \App\Http\Middleware\CheckProductOwnership::class,
            'transaction.owner' => \App\Http\Middleware\CheckTransactionOwnership::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, $request) {
            // Untuk semua request (API dan Web) return JSON
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login terlebih dahulu untuk mengakses endpoint ini'
            ], 401);
        });
    })->create();