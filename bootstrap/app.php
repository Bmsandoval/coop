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
        if (env('APP_ENV', 'production') !== 'local') {
            $middleware->trustProxies(at: '*');
        }

        $middleware->redirectGuestsTo('/app/login');

        // Bearer-token API clients (CLI, desktop, remote MCP) do not carry CSRF tokens.
        $middleware->validateCsrfTokens(except: ['api/v1/*']);

        // Preserve empty strings in sync payloads (NOT-NULL columns may use '').
        $middleware->convertEmptyStringsToNull(except: [
            fn ($request) => $request->is('api/v1/*'),
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            'manager' => \App\Http\Middleware\EnsureUserIsManagerOrAdmin::class,
            'auth.cognito' => \App\Http\Middleware\AuthenticateCognito::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
