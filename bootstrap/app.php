<?php

use App\Http\Middleware\EnsureApprovedAccount;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureValidAccountSession;
use App\Http\Middleware\RequireCenterPermission;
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
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('user.dashboard'));
        $middleware->alias([
            'account.session' => EnsureValidAccountSession::class,
            'approved' => EnsureApprovedAccount::class,
            'role' => EnsureRole::class,
            'center.permission' => RequireCenterPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['answers', 'review_note', 'measurements', 'decision', 'reason', 'notes', 'actions', 'symptoms', 'volume_ml']);
    })->create();
