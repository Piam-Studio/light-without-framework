<?php

namespace PiamStudio\Light\Controllers;

use PiamStudio\Light\Core\Database;
use PiamStudio\Light\Core\Validator;
use PiamStudio\Light\Services\CommentService;
use PiamStudio\Light\Core\Auth;
use PiamStudio\Light\Models\LightningRepository;
use PiamStudio\Light\Models\CommentRepository;

class LightningController {
    private $db;
    private $validator;
    private $commentService;

    /**
     * Initializes the controller dependencies including the database connection,
     * the recursive comment service, and the input validation engine.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->commentService = new CommentService();
        $this->validator = new Validator();
    }

    /**
     * Retrieves all lightning entries from the database, ordered by creation date,
     * and returns them as a JSON-encoded array.
     * * @return void Outputs JSON content with status 200.
     */
    public function index() {
        $stmt = $this->db->query("SELECT * FROM lightnings ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * Fetches a specific lightning entry by ID, resolves its associated comments,
     * utilizes the CommentService to transform them into a hierarchical tree structure,
     * and returns the consolidated model as JSON.
     * * @param array $params Contains the 'id' of the lightning snippet.
     * @throws \Exception 404 error if the specified lightning entry does not exist.
     * @return void Outputs JSON-encoded model data.
     */
    public function show(array $params) {
        $lightningRepo = new LightningRepository();
        $commentRepo = new CommentRepository();

        $lightning = $lightningRepo->findById((int)$params['id']);
        if (!$lightning) {
            throw new \Exception("Lightning not found", 404);
        }

        $allComments = $commentRepo->findAllByLightningId($lightning->id);
        $lightning->comments = $this->commentService->buildTree($allComments);

        echo json_encode($lightning->toArray());
    }

    /**
     * Validates incoming JSON request data, extracts the authenticated user's
     * identity from the session, and persists a new lightning record to the database
     * with sanitized title and optional language parameters.
     * * @return void Outputs JSON status 201 (Success) or 422 (Validation Error).
     */
    public function store() {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $currentUserId = Auth::user();

        $rules = [
            'title'        => ['required', 'min:3'],
            'code_content' => ['required', 'min:10'],
        ];

        if (!$this->validator->validate($data, $rules)) {
            http_response_code(422);
            echo json_encode([
                'status' => 'validation_error',
                'errors' => $this->validator->getErrors()
            ]);
            return;
        }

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
