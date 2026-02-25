<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Fix for Shared Hosting - Define Public Path Early
|--------------------------------------------------------------------------
|
| On shared hosting (cPanel), we need to tell Laravel where the public
| folder is located BEFORE any other code runs.
|
*/
if (!defined('LARAVEL_PUBLIC_PATH')) {
    define('LARAVEL_PUBLIC_PATH', __DIR__);
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
