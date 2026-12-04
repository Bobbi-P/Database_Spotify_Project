<?php
// Spotify Team Database Project
// Developer: Travis Matos
// Purpose: Manage database connections, user sessions,
// security tokens, and safe HTML output.

// ==========================================
// SESSION MANAGEMENT
// ==========================================

// Start a session if one is not already active.
// Sessions allow users to remain signed in while
// navigating between different website pages.
if (session_status() === PHP_SESSION_NONE) {

    // Reject uninitialized session IDs.
    ini_set('session.use_strict_mode', '1');

    // Use cookies instead of URL-based session IDs.
    ini_set('session.use_only_cookies', '1');

    // Prevent JavaScript from accessing the session cookie.
    ini_set('session.cookie_httponly', '1');

    // Help protect against cross-site request forgery.
    ini_set('session.cookie_samesite', 'Lax');

    // Require secure cookies when HTTPS is available.
    if (!empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }

    // Start the PHP session.
    session_start();
}

// ==========================================
// SIGN-OUT SECURITY TOKEN
// ==========================================

// Generate a random security token for signing out.
// The token is checked by sign_out.php to prevent
// unauthorized sign-out requests.
if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}

// ==========================================
// DATABASE CONNECTION
// ==========================================

// Connect to the MySQL database using PDO.
// Environment variables allow database settings
// to be changed without modifying the source code.
//
// Never commit a real database password to GitHub.
function getDatabaseConnection(): PDO
{
    // Database server address.
    $host = getenv('DB_HOST') ?: '127.0.0.1';

    // Name of the Spotify database.
    $database = getenv('DB_NAME') ?: 'spotify_db';

    // MySQL username.
    $username = getenv('DB_USER') ?: 'root';

    // MySQL password.
    // XAMPP commonly uses an empty password locally.
    $password = getenv('DB_PASS') ?: '';

    // Create the database connection string.
    // UTF-8 supports special characters, artist names,
    // song titles, and international text.
    $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

    // Establish and return the database connection.
    return new PDO($dsn, $username, $password, [

        // Report database errors as exceptions.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        // Return database records as associative arrays.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        // Use native prepared SQL statements.
        // Prepared statements help prevent SQL injection.
        PDO::ATTR_EMULATE_PREPARES => false,

    ]);
}

// ==========================================
// HTML SECURITY HELPER
// ==========================================

// Convert special characters into safe HTML.
//
// This helps prevent cross-site scripting (XSS)
// when displaying usernames, emails, song titles,
// artist names, and other database information.
function h(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
