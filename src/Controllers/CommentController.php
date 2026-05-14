<?php

namespace PiamStudio\Light\Controllers;

use PiamStudio\Light\Core\Auth;
use PiamStudio\Light\Core\Database;
use PiamStudio\Light\Core\Validator;

class CommentController {
    private $db;
    private $validator;

    /**
     * Initializes the controller by establishing a database connection
     * via the Singleton instance and instantiating the input validator.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->validator = new Validator();
    }

    /**
     * Processes the creation of a new lightning snippet by verifying the active session,
     * validating JSON input against defined rules, and securely persisting the data
     * using the authenticated user's ID to ensure data integrity.
     * * @return void Outputs a JSON response with the new record ID (200) or error details (401/422).
     */
    public function store() {
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized. Please login first.']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        $rules = [
            'title'        => ['required', 'min:3'],
            'code_content' => ['required', 'min:10'],
        ];

        if (!$this->validator->validate($data, $rules)) {
            http_response_code(422);
            echo json_encode(['errors' => $this->validator->getErrors()]);
            return;
        }

        $currentUserId = Auth::user();

        $stmt = $this->db->prepare("INSERT INTO lightnings (user_id, title, code_content, language) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $currentUserId,
            trim($data['title']),
            $data['code_content'],
            $data['language'] ?? 'plaintext'
        ]);

        echo json_encode([
            'status' => 'success',
            'id' => $this->db->lastInsertId()
        ]);
    }
}
