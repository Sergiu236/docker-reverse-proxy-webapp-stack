<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $writeConnection = null;
    private static ?PDO $readConnection  = null;

    public static function getWrite(): PDO
    {
        if (self::$writeConnection === null) {
            self::$writeConnection = self::connect(
                $_ENV['DB_WRITE_HOST'] ?? 'db-master',
                $_ENV['DB_PORT']       ?? '3306',
                $_ENV['DB_NAME']       ?? 'appdb',
                $_ENV['DB_USER']       ?? 'appuser',
                $_ENV['DB_PASS']       ?? 'apppassword'
            );
        }
        return self::$writeConnection;
    }

    public static function getRead(): PDO
    {
        if (self::$readConnection === null) {
            self::$readConnection = self::connect(
                $_ENV['DB_READ_HOST'] ?? 'db-slave',
                $_ENV['DB_PORT']      ?? '3306',
                $_ENV['DB_NAME']      ?? 'appdb',
                $_ENV['DB_USER']      ?? 'appuser',
                $_ENV['DB_PASS']      ?? 'apppassword'
            );
        }
        return self::$readConnection;
    }

    private static function connect(string $host, string $port, string $db, string $user, string $pass): PDO
    {
        $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            error_log('DB connection failed: ' . $e->getMessage());
            http_response_code(500);
            die('Database connection error.');
        }
    }
}
