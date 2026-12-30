<?php

/*
| Entry point for Vercel. A function can only write to /tmp, so Laravel's
| storage and generated files are pointed there before the app starts.
*/

$storage = '/tmp/storage';

foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'bootstrap'] as $directory) {
    if (! is_dir("{$storage}/{$directory}")) {
        mkdir("{$storage}/{$directory}", 0755, true);
    }
}

$settings = [
    'LARAVEL_STORAGE_PATH' => $storage,
    'VIEW_COMPILED_PATH' => "{$storage}/framework/views",
    'APP_CONFIG_CACHE' => "{$storage}/bootstrap/config.php",
    'APP_EVENTS_CACHE' => "{$storage}/bootstrap/events.php",
    'APP_PACKAGES_CACHE' => "{$storage}/bootstrap/packages.php",
    'APP_ROUTES_CACHE' => "{$storage}/bootstrap/routes.php",
    'APP_SERVICES_CACHE' => "{$storage}/bootstrap/services.php",
];

foreach ($settings as $key => $value) {
    $_ENV[$key] = $_SERVER[$key] = $value;
    putenv("{$key}={$value}");
}

// Production defaults. A variable set in the Vercel dashboard wins over these.
$defaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'LOG_CHANNEL' => 'stderr',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
];

foreach ($defaults as $key => $value) {
    if (getenv($key) === false) {
        $_ENV[$key] = $_SERVER[$key] = $value;
        putenv("{$key}={$value}");
    }
}

// Vercel serves the app from the root, not from /api/index.php.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';

require __DIR__.'/../public/index.php';
