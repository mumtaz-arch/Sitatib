<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
|--------------------------------------------------------------------------
| Determine Public Path for Shared Hosting
|--------------------------------------------------------------------------
|
| On shared hosting (cPanel), the public folder is usually at a different
| location like /home/user/domain.com. We hardcode this for production.
|
*/
$basePath = dirname(__DIR__);

// Detect environment: production (shared hosting) vs local
// Production path: /home/jeni/sitatib.mumtazdev.my.id
// Local path: {basePath}/public
$productionPublicPath = '/home/jeni/sitatib.mumtazdev.my.id';

if (is_dir($productionPublicPath)) {
    // Production: shared hosting (domain specific)
    $publicPath = $productionPublicPath;
} elseif (is_dir($basePath . '/../public_html')) {
    // Production: shared hosting (standard public_html)
    $publicPath = realpath($basePath . '/../public_html');
} else {
    // Local development or default
    $publicPath = $basePath . '/public';
}

$app = Application::configure(basePath: $basePath)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

// Set the public path
$app->usePublicPath($publicPath);

return $app;

