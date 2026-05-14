<?php

use App\Exceptions\DuplicateSubscriptionException;
use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\EventFullException;
use App\Exceptions\EventNotActiveException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (EventFullException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        });

        $exceptions->render(function (DuplicateSubscriptionException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        });

        $exceptions->render(function (EventNotActiveException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        });

        $exceptions->render(function (EventAlreadyStartedException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        });
    })->create();
