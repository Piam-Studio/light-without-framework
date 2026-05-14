<?php

namespace PiamStudio\Light\Models;

use PDO;
use PiamStudio\Light\Core\Database;

/**
 * Repository class responsible for all database interactions related to comments,
 * abstracting SQL complexity from the domain logic.
 */
class CommentRepository {

    /** @var PDO The active database connection. */
    private $db;

    /**
     * Initializes the repository by acquiring the shared PDO connection
     * from the Database Singleton.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Retrieves all comments associated with a specific lightning snippet,
     * performing a join with the users table to include author information,
     * and hydrating the raw results into an array of Comment model objects.
     * * @param int $lightningId The unique ID of the lightning snippet.
     * @return Comment[] A collection of hydrated Comment model instances.
     */
    public function findAllByLightningId(int $lightningId): array {
        $query = "SELECT c.*, u.username 
                  FROM comments c 
                  JOIN users u ON c.user_id = u.id 
                  WHERE c.lightning_id = ? 
                  ORDER BY c.created_at ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$lightningId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => Comment::fromArray($row), $rows);
    }

    /**
     * Persists a new comment record into the database using prepared statements
     * to ensure type safety and protection against SQL injection.
     * * @param array $data Associative array containing 'lightning_id', 'user_id', 'parent_id', and 'content'.
     * @return int The primary key ID of the newly created comment.
     */
    public function save(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO comments (lightning_id, user_id, parent_id, content) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['lightning_id'],
            $data['user_id'],
            $data['parent_id'],
            $data['content']
        ]);
        return (int)$this->db->lastInsertId();
    }
}
