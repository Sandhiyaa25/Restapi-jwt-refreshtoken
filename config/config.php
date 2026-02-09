<?php

/**
 * Configuration File
 * Loads environment variables from .env file
 */

class Config {
    private static $env = [];

    /**
     * Load environment variables from .env file
     */
    public static function load() {
        $envFile = __DIR__ . '/../.env';
        
        if (!file_exists($envFile)) {
            die('Error: .env file not found');
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Parse key=value pairs
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                self::$env[$key] = $value;
                
                // Also set as environment variable
                putenv("$key=$value");
            }
        }
    }

    /**
     * Get environment variable
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null) {
        return self::$env[$key] ?? $default;
    }
}