
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Function: User Sign Out
// Purpose: Securely sign the user out of their Spotify account.

// Import the shared session management and helper functions.
// The session is automatically started by db.php.
require_once __DIR__ . '/db.php';

// ==========================================
// VALIDATE THE SIGN-OUT REQUEST
// ==========================================

// Make sure the request uses POST.
// Verify that a security token was submitted.
// Check that the submitted token matches the session token.
//
// This protects against unauthorized sign-out requests.
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !is_string($_POST['logout_token'] ?? null) ||
    empty($_SESSION['logout_token']) ||
    !hash_equals(
        $_SESSION['logout_token'],
        $_POST['logout_token']
    )
) {

    // Return HTTP status code 403 for an invalid request.
    http_response_code(403);

    // Stop executing the file and display an error.
    exit('Invalid sign out request.');
}

// ==========================================
// CHECK USER AUTHENTICATION
// ==========================================

// If the user is already signed out,
// return them to the Spotify homepage.
if (empty($_SESSION['user_id'])) {

    header('Location: index.php', true, 303);

    exit;
}

// ==========================================
// REMOVE USER SESSION INFORMATION
// ==========================================

// Clear all information stored in the current session.
//
// This removes:
// - User ID
// - Email address
// - Username
// - Display name
// - Sign-in security token
// - Sign-out security token
// - Registration security token
//
// The actual user account remains permanently
// saved in the MySQL database.

$_SESSION = [];

// ==========================================
// REMOVE THE SESSION COOKIE
// ==========================================

// Check whether PHP uses cookies to manage sessions.
if (ini_get('session.use_cookies')) {

    // Retrieve the current session cookie settings.
    $params = session_get_cookie_params();

    // Expire the session cookie by setting its expiration
    // time to a date in the past.
    //
    // This removes the existing session cookie
    // from the user's browser.
    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?: 'Lax'
        ]
    );
}

// ==========================================
// DESTROY THE SESSION
// ==========================================

// Destroy the current PHP session.
// The user is no longer authenticated.
session_destroy();

// ==========================================
// PREVENT CACHING
// ==========================================

// Prevent the browser from caching the sign-out response.
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// ==========================================
// REDIRECT TO THE HOMEPAGE
// ==========================================

// Return the user to the Spotify homepage.
//
// HTTP 303 redirects the browser using GET,
// preventing the sign-out form from being resubmitted.
header('Location: index.php', true, 303);

// Stop executing the current PHP file.
exit;
