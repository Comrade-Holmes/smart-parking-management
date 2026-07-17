<?php
/**
 * Database Connection File
 * Smart Parking Slot Management System
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Database Configuration ----
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'smart_parking');

// Make mysqli throw exceptions on error so we can catch and handle them
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Friendly error page instead of exposing raw DB errors
    http_response_code(500);
    die("
        <div style='font-family:Arial, sans-serif; max-width:600px; margin:80px auto;
                    padding:25px; background:#fdecea; border:1px solid #f5c2c0;
                    border-radius:8px; color:#7a1f1a;'>
            <h2>&#9888; Database Connection Failed</h2>
            <p>The application could not connect to the database. Please make sure:</p>
            <ul>
                <li>MySQL server is running</li>
                <li>Database <b>smart_parking</b> exists (import <i>database/smart_parking.sql</i>)</li>
                <li>Credentials in <b>config/db.php</b> are correct</li>
            </ul>
            <p><small>Technical detail: " . htmlspecialchars($e->getMessage()) . "</small></p>
        </div>
    ");
}
?>
