<?php

namespace PiamStudio\Light\Models;

use PiamStudio\Light\Core\Database;

/**
 * Repository class dedicated to managing user data persistence and
 * verifying account uniqueness within the database.
 */
class UserRepository {

    /** @var \PDO The active database connection instance. */
    private $db;

    /**
     * Initializes the repository by securing a connection to the database
     * through the centralized Database Singleton.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Performs a uniqueness check by searching for existing records that
     * match either the provided username or email address.
     * * @param string $username The display name to check.
     * @param string $email The email address to check.
     * @return bool True if a matching record exists, false otherwise.
     */
    public function exists(string $username, string $email): bool {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        return (bool) $stmt->fetch();
    }

    /**
     * Persists a new user record into the database after applying a
     * professional-grade BCRYPT hashing algorithm to the provided password.
     * * @param array $data Associative array containing 'username', 'email', and 'password'.
     * @return int The unique primary key ID of the newly created user.
     */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );

        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $stmt->execute([
            $data['username'],
            $data['email'],
            $hashedPassword
        ]);

        return (int) $this->db->lastInsertId();
    }
}
