<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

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

    // Map Vercel/Neon DATABASE_URL -> Laravel DB_URL (PostgreSQL)
    $databaseUrl = $_ENV['DATABASE_URL'] ?? $_SERVER['DATABASE_URL'] ?? getenv('DATABASE_URL');
    if (is_string($databaseUrl) && $databaseUrl !== '') {
        // Older libpq without SNI requires Neon endpoint ID in query options
        $pgHost = parse_url($databaseUrl, PHP_URL_HOST);
        if (is_string($pgHost) && str_contains($pgHost, '.neon.tech') && !str_contains($databaseUrl, 'options=')) {
            $firstLabel = explode('.', $pgHost)[0];
            $endpointId = preg_replace('/-pooler$/', '', $firstLabel);
            $sep = str_contains($databaseUrl, '?') ? '&' : '?';
            $databaseUrl .= $sep . 'options=' . rawurlencode('endpoint=' . $endpointId);
        }

        $_ENV['DB_CONNECTION'] = 'pgsql';
        $_SERVER['DB_CONNECTION'] = 'pgsql';
        putenv('DB_CONNECTION=pgsql');

        $_ENV['DB_URL'] = $databaseUrl;
        $_SERVER['DB_URL'] = $databaseUrl;
        putenv("DB_URL={$databaseUrl}");

        $_ENV['DB_SSLMODE'] = 'require';
        $_SERVER['DB_SSLMODE'] = 'require';
        putenv('DB_SSLMODE=require');
    } else {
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
}

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $app->useStoragePath('/tmp/storage');

    // Auto-run pending migrations & initial seed once per cold start when using Postgres
    $dbConn = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? '';
    $migratedFlag = '/tmp/.migrated_v2';
    if ($dbConn === 'pgsql' && !file_exists($migratedFlag)) {
        try {
            $app->make(ConsoleKernel::class)->bootstrap();
            $needsSeed = !Schema::hasTable('users');
            if ($needsSeed || !Schema::hasTable('uploaded_files')) {
                Artisan::call('migrate', ['--force' => true]);
                if ($needsSeed) {
                    Artisan::call('db:seed', ['--force' => true]);
                }
            }
            @touch($migratedFlag);
        } catch (\Throwable $e) {
            error_log('AUTO_MIGRATE_ERR: ' . $e->getMessage());
        }
    }
}

$app->handleRequest(Request::capture());
