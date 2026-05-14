<?php

namespace PiamStudio\Light\Core;

use PDO;
use PDOException;

/**
 * Manages the database lifecycle using the Singleton pattern to ensure
 * only one active PDO connection exists throughout the application request.
 */
class Database {
    /** @var self|null Holds the unique instance of this class. */
    private static $instance = null;

    /** @var PDO The active database connection handle. */
    private $connection;

    /**
     * Private constructor that initializes a PDO connection using environment
     * variables and enforces strict error handling and consistent fetch modes.
     * * @throws PDOException If the connection attempt to the database fails.
     */
    private function __construct() {
        $host = getenv('DB_HOST');
        $db   = getenv('DB_NAME');
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASS');
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    /**
     * Provides global access to the single Database instance, instantiating
     * it on the first call (lazy loading).
     * * @return self The shared Database instance.
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Grants access to the established PDO connection object for executing SQL queries.
     * * @return PDO The active database connection.
     */
    public function getConnection() {
        return $this->connection;
    }
}
