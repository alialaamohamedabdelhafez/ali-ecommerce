<?php
// ============================================================
// Database Connection – PDO Singleton
// ============================================================

require_once __DIR__ . '/config.php';

/**
 * Returns the shared PDO instance (singleton pattern).
 * All queries use prepared statements for security.
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Return JSON error for AJAX requests, die with message for normal pages
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                header('Content-Type: application/json');
                die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
            }
            die('<div style="padding:2rem;font-family:sans-serif;color:#e53e3e;">
                    <h2>Database Error</h2>
                    <p>Could not connect to the database. Please ensure MySQL is running and run <code>database/setup.sql</code>.</p>
                 </div>');
        }
    }
    return $pdo;
}
