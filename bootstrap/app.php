<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode;
use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // ✅ Buat group web secara manual
        $middleware->group('web', [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // ✅ Middleware global (opsional, tapi disarankan)
        $middleware->use([
            CheckForMaintenanceMode::class,
            ValidatePostSize::class,
            TrimStrings::class,
            ConvertEmptyStringsToNull::class,
             // 🔒 Tambahkan ForceHttps di sini

        ]);

        // ✅ Middleware custom alias
        $middleware->alias([
            'auth.session'  => \App\Http\Middleware\AuthSession::class,
            'guest.session' => \App\Http\Middleware\RedirectIfAuthSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // ✅ Tangani error agar aman di production
        $exceptions->report(function (Throwable $e) {
            // Bisa tambahkan logging khusus di sini
        });

        $exceptions->render(function (Throwable $e, $request) {
            if (app()->isProduction()) {
                return response()->view('errors.500', [], 500);
            }
        });
    })
    ->create();