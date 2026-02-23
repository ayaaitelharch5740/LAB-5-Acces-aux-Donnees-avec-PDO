<?php
declare(strict_types=1);

namespace App\Database;

use PDO;
use PDOException;
use App\Log\Logger;

class DBConnection
{
    /** @var PDO|null */
    private static ?PDO $connection = null;

    /** @var Logger|null */
    private static ?Logger $log = null;

    /**
     * Initialize the logger
     */
    public static function init(Logger $logger): void
    {
        self::$log = $logger;
    }

    /**
     * Get PDO connection (singleton)
     */
    public static function get(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        // Load DB settings
        $settings = require __DIR__ . '/../../config/db.php';

        $dsn      = $settings['dsn'] ?? '';
        $username = $settings['user'] ?? '';
        $password = $settings['pass'] ?? '';
        $options  = $settings['options'] ?? [];

        try {
            self::$connection = new PDO($dsn, $username, $password, $options);

            // Force UTF-8 encoding
            self::$connection->exec('SET NAMES utf8mb4');

            return self::$connection;

        } catch (PDOException $exception) {

            // Log error if logger exists
            if (self::$log instanceof Logger) {
                self::$log->error(
                    'Database connection error',
                    [
                        'location' => __METHOD__,
                        'dsn'      => $dsn,
                        'message'  => $exception->getMessage()
                    ]
                );
            }

            throw $exception;
        }
    }
}