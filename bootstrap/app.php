<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

     $middleware->redirectGuestsTo(fn () => route('google.redirect'));

        // Middleware admin
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Pengecualian CSRF khusus webhook Midtrans
        $middleware->preventRequestForgery(
            except: [
                'midtrans/notification',
            ]
        );

    })
    ->withExceptions(function (Exceptions $exceptions) {
    // sementara, untuk mencari penyebab error 500
    $exceptions->report(function (\Throwable $e) {
        error_log('CEK_ERROR: ' . get_class($e) . ' | '
            . substr($e->getMessage(), 0, 600) . ' | '
            . $e->getFile() . ':' . $e->getLine());
    })->stop();
})->create();
