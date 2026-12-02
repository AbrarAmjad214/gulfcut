<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Keep "/public" out of the URLs (subfolder hosting)
|--------------------------------------------------------------------------
| The app is served from a subfolder and Apache rewrites every request into
| /public (no dedicated document root). SCRIPT_NAME therefore ends up as
| "/<subfolder>/public/index.php", and Symfony derives the base URL from it,
| injecting "/public" into every generated link and breaking routing for the
| clean request path. Strip the "/public" segment so the base URL matches the
| real subfolder path: clean URLs, matching routes, correct assets.
*/
if (isset($_SERVER['SCRIPT_NAME']) && is_string($_SERVER['SCRIPT_NAME']) && str_ends_with($_SERVER['SCRIPT_NAME'], '/public/index.php')) {
    $stripped = substr($_SERVER['SCRIPT_NAME'], 0, -strlen('/public/index.php')).'/index.php';

    $_SERVER['SCRIPT_NAME'] = $stripped;

    if (isset($_SERVER['PHP_SELF'])) {
        $_SERVER['PHP_SELF'] = $stripped;
    }

    if (isset($_SERVER['ORIG_SCRIPT_NAME'])) {
        $_SERVER['ORIG_SCRIPT_NAME'] = $stripped;
    }
}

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
