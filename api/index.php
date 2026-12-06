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

    // Helper to read env across $_ENV, $_SERVER, and getenv()
    $getEnv = function (string $key): ?string {
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if (!is_string($val)) {
            return null;
        }
        $val = trim($val, "\"' \t\r\n");
        return $val !== '' ? $val : null;
    };

    $setEnv = function (string $key, string $val): void {
        $_ENV[$key] = $val;
        $_SERVER[$key] = $val;
        putenv("{$key}={$val}");
    };

    // Map Vercel/Neon connection URLs or PG* env vars -> individual Laravel DB_* env vars (PostgreSQL)
    $databaseUrl = $getEnv('DATABASE_URL')
        ?? $getEnv('POSTGRES_URL')
        ?? $getEnv('POSTGRES_URL_NON_POOLING')
        ?? $getEnv('DATABASE_URL_UNPOOLED')
        ?? $getEnv('DB_URL');

    if ($databaseUrl !== null) {
        $parts = parse_url($databaseUrl);

        $setEnv('DB_CONNECTION', 'pgsql');
        $setEnv('DB_HOST', $parts['host'] ?? '127.0.0.1');
        $setEnv('DB_PORT', (string) ($parts['port'] ?? 5432));
        $setEnv('DB_DATABASE', ltrim($parts['path'] ?? '/neondb', '/'));
        $setEnv('DB_USERNAME', isset($parts['user']) ? urldecode($parts['user']) : '');
        $setEnv('DB_PASSWORD', isset($parts['pass']) ? urldecode($parts['pass']) : '');
        $setEnv('DB_SSLMODE', 'require');

        // Neon requires endpoint ID for libpq without SNI — pass via server_options
        $pgHost = $parts['host'] ?? '';
        if (str_contains($pgHost, '.neon.tech')) {
            $firstLabel = explode('.', $pgHost)[0];
            $endpointId = preg_replace('/-pooler$/', '', $firstLabel);
            $setEnv('NEON_ENDPOINT_ID', $endpointId);
            $setEnv('PGOPTIONS', "endpoint={$endpointId}");
        }
    } elseif ($getEnv('PGHOST') !== null || $getEnv('POSTGRES_HOST') !== null) {
        $pgHost = $getEnv('PGHOST') ?? $getEnv('POSTGRES_HOST');
        $setEnv('DB_CONNECTION', 'pgsql');
        $setEnv('DB_HOST', $pgHost);
        $setEnv('DB_PORT', $getEnv('PGPORT') ?? '5432');
        $setEnv('DB_DATABASE', $getEnv('PGDATABASE') ?? $getEnv('POSTGRES_DATABASE') ?? 'neondb');
        $setEnv('DB_USERNAME', $getEnv('PGUSER') ?? $getEnv('POSTGRES_USER') ?? '');
        $setEnv('DB_PASSWORD', $getEnv('PGPASSWORD') ?? $getEnv('POSTGRES_PASSWORD') ?? '');
        $setEnv('DB_SSLMODE', 'require');

        if (str_contains($pgHost, '.neon.tech')) {
            $firstLabel = explode('.', $pgHost)[0];
            $endpointId = preg_replace('/-pooler$/', '', $firstLabel);
            $setEnv('NEON_ENDPOINT_ID', $endpointId);
            $setEnv('PGOPTIONS', "endpoint={$endpointId}");
        }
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
    $dbHost = $_ENV['DB_HOST'] ?? $_SERVER['DB_HOST'] ?? getenv('DB_HOST') ?: '';
    $migratedFlag = '/tmp/.migrated_v3';
    if ($dbConn === 'pgsql' && $dbHost !== '' && $dbHost !== '127.0.0.1' && !file_exists($migratedFlag)) {
        try {
            $app->make(ConsoleKernel::class)->bootstrap();
            $db = \Illuminate\Support\Facades\DB::connection('pgsql');
            // Prevent concurrent cold starts from racing on migrations
            $db->statement('SELECT pg_advisory_lock(987654321)');
            try {
                $needsSeed = !Schema::hasTable('users');
                // Selalu jalankan migrate untuk pending migrations (termasuk migration baru)
                Artisan::call('migrate', ['--force' => true]);
                if ($needsSeed) {
                    Artisan::call('db:seed', ['--force' => true]);
                }
                @touch($migratedFlag);
            } finally {
                $db->statement('SELECT pg_advisory_unlock(987654321)');
            }
        } catch (\Throwable $e) {
            error_log('AUTO_MIGRATE_ERR: ' . $e->getMessage());
        }
    }
}

$app->handleRequest(Request::capture());
