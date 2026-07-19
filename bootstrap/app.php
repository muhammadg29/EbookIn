<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        // Daftarkan routes/admin.php dan routes/webhook.php di sini
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->group(base_path('routes/webhook.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Daftarkan alias middleware
        $middleware->alias([
            'admin'               => \App\Http\Middleware\AdminOnly::class,
            'subscription.active' => \App\Http\Middleware\CheckSubscriptionActive::class,
        ]);

        // Exclude CSRF untuk webhook Midtrans
        $middleware->validateCsrfTokens(except: [
            'webhook/midtrans',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
