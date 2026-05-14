<?php

namespace PiamStudio\Light\Models;

use PDO;
use PiamStudio\Light\Core\Database;

/**
 * Repository class responsible for isolating the persistence logic of lightning snippets
 * and providing an interface for retrieving model instances from the database.
 */
class LightningRepository {

    /** @var PDO The active database connection instance. */
    private $db;

    /**
     * Initializes the repository by fetching the established PDO connection
     * from the central Database Singleton instance.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Locates a single lightning record by its unique identifier and returns
     * a hydrated Lightning model object or null if no record matches the ID.
     * * @param int $id The unique primary key of the lightning snippet.
     * @return Lightning|null A populated model instance or null on failure.
     */
    public function findById(int $id): ?Lightning {
        $stmt = $this->db->prepare("SELECT * FROM lightnings WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? Lightning::fromArray($data) : null;
    }
}
