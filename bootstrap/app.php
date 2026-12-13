<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\LogSuspiciousInput::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Log 403 (possible IDOR/RBAC probe) tapos ituloy ang normal na response
        $exceptions->render(function (AuthorizationException|AccessDeniedHttpException $e, $request) {
            Log::channel('security')->warning('Access denied (possible IDOR/RBAC probe)', [
                'ip' => $request->ip(), 'user_id' => optional($request->user())->id, 'url' => $request->fullUrl(),
            ]);
            return null;
        });
    })->create();
