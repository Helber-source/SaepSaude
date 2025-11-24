<?php

/**
 * Basic configuration file for the SPA backend.
 *
 * Update the constants below to match your local database credentials.
 */
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'saepsaude');
define('DB_USER', 'root');
define('DB_PASS', 'Helber123*');
define('DB_CHARSET', 'utf8mb4');

/**
 * Starts the session if it has not already been started.
 */
function ensure_session_started(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Returns an active PDO instance configured for the application.
 */
function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
}

/**
 * Helper to emit JSON responses and terminate the request.
 */
function json_response(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

