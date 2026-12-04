<?php

/**
 * Vercel serverless entry point for Laravel.
 *
 * This file is self-contained (it does not require public/index.php) so the
 * front controller is never served as a static file from the output directory.
 * The vercel-php runtime installs Composer dependencies during the build.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Request::capture());
