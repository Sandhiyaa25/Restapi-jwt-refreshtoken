<?php

/**
 * Database Connection Class
 * Handles PDO connection using environment variables
 */

class Database {
    private static $connection = null;

    /**
     * Get database connection
     * @return PDO
     */
    public static function connect() {
        if (self::$connection === null) {
            try {
                $host = Config::get('DB_HOST', 'localhost');
                $dbName = Config::get('DB_NAME', 'restapi_db');
                $user = Config::get('DB_USER', 'root');
                $pass = Config::get('DB_PASS', 'Mysql2025');

                $dsn = "mysql:host=$host;dbname=$dbName;charset=utf8mb4";
                
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];

                self::$connection = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                Response::error('Database connection failed: ' . $e->getMessage(), 500);
                exit;
            }
        }

        return self::$connection;
    }

    /**
     * Close database connection
     */
    public static function disconnect() {
        self::$connection = null;
    }
}