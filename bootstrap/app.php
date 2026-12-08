<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Tamu yang membuka halaman terkunci diarahkan ke halaman login yang sesuai.
        // Route login belum dibuat, jadi sementara jatuh ke beranda "/".
        $middleware->redirectGuestsTo(function (Request $request) {
            $routeLogin = $request->is('admin', 'admin/*') ? 'admin.login' : 'login';

            return Route::has($routeLogin) ? route($routeLogin) : url('/');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
