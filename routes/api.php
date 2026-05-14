<?php

/**
 * API Route Definitions and Event Subscribers.
 * This file serves as the central configuration for the application's URL schema,
 * access control layers (Middlewares), and global event-driven hooks.
 */

/** @var \PiamStudio\Light\Core\Router $router */

use PiamStudio\Light\Controllers\LightningController;
use PiamStudio\Light\Controllers\CommentController;
use PiamStudio\Light\Controllers\AuthController;
use PiamStudio\Light\Core\Middlewares\AuthMiddleware;
use PiamStudio\Light\Core\Events\EventManager;

/**
 * Public Authentication Routes
 * Handles user identity creation and session establishment.
 */
$router->add('POST', '/api/login', [AuthController::class, 'login']);
$router->add('POST', '/api/register', [AuthController::class, 'register']);

/**
 * Public Resource Routes
 * Provides read-only access to lightning snippets and their hierarchical data.
 */
$router->add('GET', '/api/lightnings', [LightningController::class, 'index']);
$router->add('GET', '/api/lightnings/{id}', [LightningController::class, 'show']);

/**
 * Protected Resource Routes
 * Restricts data mutation (creation of snippets and comments) to authenticated
 * users by enforcing the AuthMiddleware before controller execution.
 */
$router->add('POST', '/api/lightnings', [LightningController::class, 'store'], [AuthMiddleware::class]);
$router->add('POST', '/api/comments', [CommentController::class, 'store'], [AuthMiddleware::class]);

/**
 * Global Event Subscriptions
 * Registers asynchronous-style hooks that react to specific domain events,
 * allowing for decoupled logic such as logging, notifications, or auditing.
 */
EventManager::listen('user.registered', function($user) {
    error_log("EVENT: Ein neuer User hat sich registriert: " . $user['email']);
});

EventManager::listen('user.registered', function($user) {
    error_log("EVENT: Willkommens-Bonus für " . $user['username'] . " wurde vorgemerkt.");
});
