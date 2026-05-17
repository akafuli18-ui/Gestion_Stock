<?php
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    public function __construct()
    {
        if (self::$instance !== null) {
            $this->pdo = self::$instance->pdo;
            return;
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        self::$instance = $this;
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}
