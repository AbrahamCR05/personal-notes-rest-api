<?php
// db/Database.php
class Database {
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $host   = getenv('DB_HOST')   ?: 'localhost';
            $dbname = getenv('DB_NAME')   ?: 'notes_api';
            $user   = getenv('DB_USER')   ?: 'root';
            $pass   = getenv('DB_PASS')   ?: '';
            $port   = getenv('DB_PORT')   ?: '3307';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$instance;
    }
}
