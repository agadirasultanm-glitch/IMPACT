<?php

// Serverless Vercel entrypoint for Laravel
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    // Prevent Symfony Request from stripping '/api' prefix when SCRIPT_NAME is '/api/index.php'
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';

    $storageDirs = [
        '/tmp/storage/app/public',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
        '/tmp/views',
        '/tmp/cache',
        '/tmp/sessions',
    ];
    foreach ($storageDirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    // Sanitize APP_KEY in case env provider added quotes or whitespace
    $rawKey = $_ENV['APP_KEY'] ?? $_SERVER['APP_KEY'] ?? getenv('APP_KEY');
    if (is_string($rawKey) && $rawKey !== '') {
        $cleanKey = trim($rawKey, "\"' \t\r\n");
        $_ENV['APP_KEY'] = $cleanKey;
        $_SERVER['APP_KEY'] = $cleanKey;
        putenv("APP_KEY={$cleanKey}");
    }

    // Fallback SQLite ephemeral DB in /tmp when no external DB is configured
    $dbConn = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? 'sqlite';
    if ($dbConn === 'sqlite') {
        $tmpDb = '/tmp/database.sqlite';
        if (!file_exists($tmpDb)) {
            $seedDb = __DIR__ . '/seed.sqlite';
            if (!file_exists($seedDb)) {
                $seedDb = __DIR__ . '/../database/database.sqlite';
            }
            if (file_exists($seedDb)) {
                @copy($seedDb, $tmpDb);
            } else {
                @touch($tmpDb);
            }
        }
        $_ENV['DB_DATABASE'] = $tmpDb;
        $_SERVER['DB_DATABASE'] = $tmpDb;
        putenv("DB_DATABASE={$tmpDb}");
    }
}

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $app->useStoragePath('/tmp/storage');
}

$app->handleRequest(\Illuminate\Http\Request::capture());
