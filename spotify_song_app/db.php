
<?php
// Spotify Team Database Project
// Developer: Travis Matos
// Purpose: Manage database connections, user sessions,
// security tokens, subscriptions, and safe HTML output.

// ==========================================
// SUBSCRIPTION SETTINGS
// ==========================================

// Available subscription plans.
const SUBSCRIPTION_FREE = 'Free';
const SUBSCRIPTION_PREMIUM = 'Premium';

// Simulated monthly membership price.
// No real money will be charged.
const PREMIUM_PRICE = '9.99';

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
    if (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    ) {
        ini_set('session.cookie_secure', '1');
    }

    // Start the PHP session.
    session_start();
}

// ==========================================
// SIGN-OUT SECURITY TOKEN
// ==========================================

// Generate a random security token for signing out.
if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}

// ==========================================
// SUBSCRIPTION SECURITY TOKEN
// ==========================================

// Generate a security token for subscription requests.
// This protects membership changes and demo payments.
if (empty($_SESSION['subscription_token'])) {
    $_SESSION['subscription_token'] =
        bin2hex(random_bytes(32));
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
    // UTF-8 supports special characters.
    $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

    // Establish and return the database connection.
    return new PDO($dsn, $username, $password, [

        // Report database errors as exceptions.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        // Return records as associative arrays.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        // Use native prepared SQL statements.
        // Helps prevent SQL injection.
        PDO::ATTR_EMULATE_PREPARES => false,

    ]);
}

// ==========================================
// HTML SECURITY HELPER
// ==========================================

// Convert special characters into safe HTML.
// Helps prevent cross-site scripting (XSS).
function h(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// ==========================================
// CHECK USER SIGN-IN STATUS
// ==========================================

// Return true when the user has an active login session.
function isUserSignedIn(): bool
{
    return !empty($_SESSION['user_id']) &&
           !empty($_SESSION['user_email']) &&
           is_string($_SESSION['user_email']);
}

// ==========================================
// REQUIRE USER SIGN-IN
// ==========================================

// Protect pages that require a signed-in account.
// Redirect visitors to the sign-in page.
function requireUserSignIn(): void
{
    if (!isUserSignedIn()) {

        header('Location: sign_in.php');

        exit;
    }
}

// ==========================================
// RETRIEVE CURRENT USER INFORMATION
// ==========================================

// Retrieve the signed-in user's information
// directly from the User table.
//
// The email comes from the session instead of
// user-submitted form data.
function getCurrentUser(PDO $pdo): ?array
{
    // Check whether the user is signed in.
    if (!isUserSignedIn()) {
        return null;
    }

    // Prepare the SQL statement.
    $statement = $pdo->prepare(
        'SELECT
            Email,
            Username,
            DateOfBirth,
            Gender,
            RegistrationDate,
            Subscription_Status
         FROM `User`
         WHERE Email = :email
         LIMIT 1'
    );

    // Execute using the registered session email.
    $statement->execute([
        'email' => $_SESSION['user_email']
    ]);

    // Retrieve the account.
    $user = $statement->fetch();

    // Release the database cursor.
    $statement->closeCursor();

    // Return null if the account does not exist.
    return $user ?: null;
}

// ==========================================
// RETRIEVE CURRENT SUBSCRIPTION
// ==========================================

// Retrieve the current membership directly from
// MySQL to avoid displaying outdated session data.
function getCurrentSubscription(PDO $pdo): ?string
{
    // Retrieve the current account.
    $user = getCurrentUser($pdo);

    // Return null if no account is available.
    if (!$user) {
        return null;
    }

    // Retrieve the subscription status.
    $subscription = $user['Subscription_Status'];

    // Synchronize the session with the database.
    $_SESSION['subscription_status'] = $subscription;

    return $subscription;
}

// ==========================================
// CHECK PREMIUM MEMBERSHIP
// ==========================================

// Return true if the signed-in user has Premium.
function isPremiumUser(PDO $pdo): bool
{
    return getCurrentSubscription($pdo)
        === SUBSCRIPTION_PREMIUM;
}

// ==========================================
// VALIDATE SUBSCRIPTION SECURITY TOKEN
// ==========================================

// Validate subscription form requests.
// Protects against cross-site request forgery.
function validateSubscriptionToken($token): bool
{
    return is_string($token) &&
           !empty($_SESSION['subscription_token']) &&
           hash_equals(
               $_SESSION['subscription_token'],
               $token
           );
}

// ==========================================
// REFRESH SUBSCRIPTION SECURITY TOKEN
// ==========================================

// Generate a new token after a successful
// subscription change or simulated payment.
function refreshSubscriptionToken(): void
{
    $_SESSION['subscription_token'] =
        bin2hex(random_bytes(32));
}

// ==========================================
// END OF DATABASE CONFIGURATION
// ==========================================
