<?php

// Serverless Vercel entrypoint for Laravel
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    // Fallback SQLite ephemeral DB in /tmp when no external DB is configured
    $dbConn = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? 'sqlite';
    if ($dbConn === 'sqlite') {
        $tmpDb = '/tmp/database.sqlite';
        if (!file_exists($tmpDb)) {
            $seedDb = __DIR__ . '/../database/database.sqlite';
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

require __DIR__ . '/../public/index.php';
