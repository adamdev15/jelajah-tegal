<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'role:superadmin'])
                ->prefix('superadmin')
                ->name('superadmin.')
                ->group(base_path('routes/superadmin.php'));
                
            \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'role:admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
                
            \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'role:mitra'])
                ->prefix('mitra')
                ->name('mitra.')
                ->group(base_path('routes/mitra.php'));
                
            \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'role:konsumen'])
                ->prefix('konsumen')
                ->name('konsumen.')
                ->group(base_path('routes/konsumen.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
