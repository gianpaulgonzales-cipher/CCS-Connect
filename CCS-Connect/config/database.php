<?php
declare(strict_types=1);

/**
 * CCS Connect database connection.
 * Update these values if your XAMPP MySQL configuration is different.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'ccs_connect';
const DB_USER = 'root';
const DB_PASS = '';

final class Database
{
    private static ?PDO $connection = null;

    private function __construct() {}

    public static function connect(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$connection;
    }
}

function db(): PDO
{
    return Database::connect();
}
