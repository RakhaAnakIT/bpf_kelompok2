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
        $middleware->alias([
            'role' => \App\Http\Middleware\CekRole::class,
        ]);

        // Guest yang membuka halaman admin diarahkan ke login admin, selain itu ke login pengguna
        $middleware->redirectGuestsTo(function ($request) {
            return $request->is('admin*') ? route('admin.login') : route('login');
        });

        // User yang sudah login lalu membuka halaman Masuk/Daftar: admin ke panel, lainnya ke Beranda
        $middleware->redirectUsersTo(function ($request) {
            return $request->user()->role == 'admin' ? route('admin.dashboard') : '/';
        });

        // Cek akun diblokir di setiap halaman
        $middleware->web(append: [
            \App\Http\Middleware\PastikanAkunAktif::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
