<?php

namespace PiamStudio\Light\Core\Middlewares;

use PiamStudio\Light\Core\Auth;

/**
 * Security interceptor responsible for protecting routes by verifying
 * the user's authentication status before allowing the request to proceed.
 */
class AuthMiddleware {

    /**
     * Intercepts the incoming request to validate the existence of an active session;
     * if unauthenticated, it terminates execution with a 401 Unauthorized response
     * to prevent unauthorized access to the controller logic.
     * * @return void Terminates script execution on authentication failure.
     */
    public function handle() {
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Unauthorized: Please log in to access this resource.'
            ]);
            exit;
        }
    }
}
