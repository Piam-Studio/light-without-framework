<?php

namespace PiamStudio\Light\Core;

/**
 * Centralized error and exception management service that ensures
 * consistent JSON error responses across the entire application.
 */
class ErrorHandler {

    /**
     * Catches all unhandled exceptions, logs the incident, and terminates
     * execution with a structured JSON payload and appropriate HTTP status code.
     * * @param \Throwable $exception The caught exception or error object.
     * @return void
     */
    public static function handleException(\Throwable $exception) {
        $code = $exception->getCode() ?: 500;

        error_log($exception->getMessage());

        http_response_code(is_numeric($code) && $code >= 400 && $code < 600 ? $code : 500);

        echo json_encode([
            'status' => 'error',
            'message' => $exception->getMessage(),
            'type' => (new \ReflectionClass($exception))->getShortName()
        ]);
        exit;
    }

    /**
     * Converts native PHP errors (warnings, notices, etc.) into ErrorExceptions
     * to allow them to be processed by the unified handleException logic.
     * * @param int $errno The level of the error raised.
     * @param string $errstr The error message.
     * @param string $errfile The filename that the error was raised in.
     * @param int $errline The line number the error was raised at.
     * @throws \ErrorException
     */
    public static function handleError($errno, $errstr, $errfile, $errline) {
        throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
}
