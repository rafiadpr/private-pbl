<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = getenv('PG_HOST') ?: 'localhost';
        $port = (int)(getenv('PG_PORT') ?: 5434);
        $db   = getenv('PG_DB') ?: 'pbl_lab_dt';
        $user = getenv('PG_USER') ?: 'postgres';
        $pass = getenv('PG_PASSWORD') ?: 'andre123';

        $dsn = "pgsql:host={$host};port={$port};dbname={$db};";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            self::$connection = new PDO($dsn, $user, $pass, $options);
        } catch (Throwable $e) {
            throw new RuntimeException('Failed to connect to PostgreSQL: ' . $e->getMessage());
        }

        return self::$connection;
    }
}