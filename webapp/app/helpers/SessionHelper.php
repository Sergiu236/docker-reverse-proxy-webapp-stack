<?php
declare(strict_types=1);

// Shared session helper — called before session_start so that
// all web-app replicas share the same session storage (Redis).
// Activated only when REDIS_HOST env var is set.

$redisHost = $_ENV['REDIS_HOST'] ?? getenv('REDIS_HOST') ?: null;

if ($redisHost) {
    $redisPort = (int) ($_ENV['REDIS_PORT'] ?? getenv('REDIS_PORT') ?: 6379);
    ini_set('session.save_handler', 'redis');
    ini_set('session.save_path',    "tcp://{$redisHost}:{$redisPort}");
}
