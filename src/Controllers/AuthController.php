<?php

namespace PiamStudio\Light\Controllers;

use PiamStudio\Light\Core\Auth;
use PiamStudio\Light\Core\Database;
use PiamStudio\Light\Core\Validator;
use PiamStudio\Light\Models\UserRepository;
use PiamStudio\Light\Core\Events\EventManager;

class AuthController {

    private $validator;
    private $userRepo;

    /**
     * Initializes the controller by injecting a new Validator instance
     * and the UserRepository for data access.
     */
    public function __construct(){
        $this->validator = new Validator();
        $this->userRepo = new UserRepository();
    }

    /**
     * Handles user authentication by verifying the provided email and password
     * against the hashed database records and establishing a session on success.
     * * @return void Outputs a JSON response with status 200 (Success) or 401 (Unauthorized).
     */
    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            Auth::login($user['id']);

            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful'
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid email or password']);
        }
    }

    /**
     * Processes new user registration by validating input data, checking for
     * existing duplicates, persisting the record, and triggering a registration event.
     * * @return void Outputs a JSON response with status 201 (Created), 409 (Conflict), or 422 (Unprocessable Content).
     */
    public function register() {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        $rules = [
            'username' => ['required', 'min:3'],
            'email'    => ['required'],
            'password' => ['required', 'min:8']
        ];

        if (!$this->validator->validate($data, $rules)) {
            http_response_code(422);
            echo json_encode(['errors' => $this->validator->getErrors()]);
            return;
        }

        if ($this->userRepo->exists($data['username'], $data['email'])) {
            http_response_code(409);
            echo json_encode(['error' => 'Username or Email already taken']);
            return;
        }

        $userId = $this->userRepo->create($data);

        if ($userId) {
            EventManager::trigger('user.registered', [
                'id' => $userId,
                'email' => $data['email'],
                'username' => $data['username']
            ]);

            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'message' => 'User registered successfully',
                'user_id' => $userId
            ]);
        }
    }
}
