<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Automatically support subdirectory deployments (e.g. /247marketing-main/) via root .htaccess
if (
    isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI']) &&
    str_ends_with($_SERVER['SCRIPT_NAME'], '/public/index.php')
) {
    $subBase = substr($_SERVER['SCRIPT_NAME'], 0, -strlen('/public/index.php'));
    if ($subBase !== '' && str_starts_with($_SERVER['REQUEST_URI'], $subBase) && ! str_starts_with($_SERVER['REQUEST_URI'], $subBase . '/public')) {
        $_SERVER['SCRIPT_NAME'] = $subBase . '/index.php';
        $_SERVER['PHP_SELF'] = $subBase . '/index.php';
    }
}

$app->handleRequest(Request::capture());
