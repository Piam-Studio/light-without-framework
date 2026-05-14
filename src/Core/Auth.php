<?php

namespace PiamStudio\Light\Core;

/**
 * Static authentication manager that handles secure session lifecycle,
 * user identity persistence, and access verification.
 */
class Auth {

    /**
     * Initializes a secure session environment if none exists, enforcing
     * HttpOnly and SameSite attributes to mitigate XSS and CSRF risks.
     * * @return void
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_secure' => false,
                'cookie_samesite' => 'Lax',
            ]);
        }
    }

    /**
     * Authenticates a user by storing their unique identifier in the session
     * and regenerates the session ID to prevent Session Fixation attacks.
     * * @param int $userId The unique primary key of the authenticated user.
     * @return void
     */
    public static function login(int $userId) {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    /**
     * Evaluates whether a valid user identifier is present in the current
     * session state to determine if the requester is authenticated.
     * * @return bool True if the user is logged in, false otherwise.
     */
    public static function check(): bool {
        self::start();
        return isset($_SESSION['user_id']);
    }

    /**
     * Retrieves the authenticated user's unique identifier from the session storage.
     * * @return int|null The user ID if authenticated, or null if no session exists.
     */
    public static function user(): ?int {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Terminates the current authenticated session and clears all server-side
     * session data to perform a secure logout.
     * * @return void
     */
    public static function logout() {
        self::start();
        session_destroy();
    }
}
