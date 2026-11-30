<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// Hostinger paylaşımlı hosting düzeni: uygulama "vanspor_app/" içinde, web kökü kardeş "public_html/" dizininde.
if (! is_dir(dirname(__DIR__).'/public') && is_dir(dirname(__DIR__, 2).'/public_html')) {
    $app->usePublicPath(dirname(__DIR__, 2).'/public_html');
}

return $app;
