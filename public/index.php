<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ============================================================
// INSTALLER GUARD — runs BEFORE Laravel boots anything.
// If the app has not been installed yet (no installed.lock),
// we must:
//  1. Delete any stale bootstrap/cache/config.php so Laravel
//     re-reads config files instead of the old cached values.
//  2. Force SESSION_DRIVER and CACHE_STORE to "file" so the
//     /install wizard can load without a database connection.
//  3. Create required storage directories if they are missing
//     (common on fresh cPanel deployments).
// ============================================================
$_installedLock = __DIR__.'/../storage/installed.lock';
if (! file_exists($_installedLock)) {
    // 1. Bust stale config cache
    $_cachedConfig = __DIR__.'/../bootstrap/cache/config.php';
    if (file_exists($_cachedConfig)) {
        @unlink($_cachedConfig);
    }
    $__cachedRoutes = __DIR__.'/../bootstrap/cache/routes-v7.php';
    if (file_exists($__cachedRoutes)) {
        @unlink($__cachedRoutes);
    }

    // 2. Force file-based session & cache (no DB needed)
    $_ENV['SESSION_DRIVER']  = 'file';
    $_SERVER['SESSION_DRIVER'] = 'file';
    $_ENV['CACHE_STORE']     = 'file';
    $_SERVER['CACHE_STORE']  = 'file';

    // 3. Create required storage directories
    foreach ([
        __DIR__.'/../storage/framework/sessions',
        __DIR__.'/../storage/framework/cache/data',
        __DIR__.'/../storage/framework/views',
        __DIR__.'/../storage/logs',
        __DIR__.'/../storage/app/public',
    ] as $_dir) {
        if (! is_dir($_dir)) {
            @mkdir($_dir, 0775, true);
        }
    }
    unset($_dir, $_cachedConfig, $__cachedRoutes);
}
unset($_installedLock);

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
