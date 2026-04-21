<?php
// config/db.php — PostgreSQL Database Connection
// Uses PDO (PHP Data Objects) for safe, prepared statements.
// Update the values below to match your PostgreSQL setup.

define('DB_HOST', 'localhost');
define('DB_PORT', '54321');
define('DB_NAME', 'expense_tracker2');
define('DB_USER', 'postgres');       // Change to your PostgreSQL username
define('DB_PASS', 'eal123');  // Change to your PostgreSQL password

/**
 * Returns a PDO connection to the PostgreSQL database.
 * Throws an exception if the connection fails.
 */
function getConnection(): PDO {
    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s',
        DB_HOST, DB_PORT, DB_NAME
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // In production, log this error rather than displaying it
        die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
    }
}
