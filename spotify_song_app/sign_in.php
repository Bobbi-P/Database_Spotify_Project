
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Function: User Sign In
// SQL Operation: SELECT
// Purpose: Allow registered users to sign in and
// retrieve their current Free or Premium subscription.

// Import database connection, session management,
// subscription functions, and HTML helper functions.
require_once __DIR__ . '/db.php';

// Prevent caching of the sign-in page.
header('Cache-Control: no-store');

// ==========================================
// CHECK EXISTING USER SESSION
// ==========================================

// The session is automatically started by db.php.

// Redirect users who are already signed in.
if (isUserSignedIn()) {

    header('Location: index.php');
    exit;
}

// ==========================================
// SIGN-IN SECURITY TOKEN
// ==========================================

// Generate a security token to protect the sign-in
// form against cross-site request forgery (CSRF).
if (empty($_SESSION['login_token'])) {

    $_SESSION['login_token'] =
        bin2hex(random_bytes(32));
}

// ==========================================
// FORM VARIABLES
// ==========================================

// Store the email entered by the user.
$email = '';

// Store error messages.
$message = '';

// ==========================================
// PROCESS SIGN-IN FORM
// ==========================================

// Only process submitted POST requests.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve the submitted email address.
    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';

    // Retrieve the password without removing spaces.
    $password = $_POST['password'] ?? '';

    // Retrieve the submitted security token.
    $token = $_POST['login_token'] ?? '';

    // ==========================================
    // VALIDATE SIGN-IN INFORMATION
    // ==========================================

    // Verify that the submitted security token
    // matches the token stored in the session.
    if (
        !is_string($token)
        || !hash_equals(
            $_SESSION['login_token'],
            $token
        )
    ) {

        $message =
            'Invalid form submission. Please try again.';

    } elseif (

        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255
        || !is_string($password)
        || $password === ''
        || strlen($password) > 72
        || str_contains($password, "\0")

    ) {

        $message =
            'Please enter a valid email and password.';

    } else {

        try {

            // Establish a connection to MySQL.
            $pdo = getDatabaseConnection();

            // ==========================================
            // SQL SELECT OPERATION
            // ==========================================

            // User table:
            // Contains the email, username, and subscription.
            //
            // Login table:
            // Contains the UID, password hash, and display name.
            //
            // Registers table:
            // Connects the User and Login tables.
            //
            // JOIN combines information from all three tables.

            $sql = 'SELECT

                        u.Email,
                        u.Username,
                        u.Subscription_Status,
                        l.UID,
                        l.UserPassword,
                        l.DisplayName

                    FROM `User` u

                    JOIN Registers r
                        ON u.Email = r.UserEmail

                    JOIN Login l
                        ON r.UID = l.UID

                    WHERE u.Email = :email

                    LIMIT 1';

            // Prepare the SQL statement.
            // Prepared statements prevent SQL injection
            // through the submitted email parameter.
            $statement = $pdo->prepare($sql);

            // Execute the SELECT statement.
            $statement->execute([

                'email' => $email

            ]);

            // Retrieve the matching account.
            $user = $statement->fetch();

            // Close the database statement.
            $statement->closeCursor();

            // ==========================================
            // PASSWORD VERIFICATION
            // ==========================================

            // Compare the entered password against
            // the password hash stored in MySQL.
            if (

                $user
                && password_verify(
                    $password,
                    $user['UserPassword']
                )

            ) {

                // ==========================================
                // RETRIEVE SUBSCRIPTION STATUS
                // ==========================================

                // Retrieve the user's current membership.
                $subscriptionStatus =
                    $user['Subscription_Status'];

                // Only recognize supported subscription plans.
                // Do not grant Premium access to unknown values.
                if (
                    !in_array(
                        $subscriptionStatus,
                        [
                            SUBSCRIPTION_FREE,
                            SUBSCRIPTION_PREMIUM
                        ],
                        true
                    )
                ) {

                    $subscriptionStatus =
                        SUBSCRIPTION_FREE;
                }

                // ==========================================
                // SECURE SESSION INITIALIZATION
                // ==========================================

                // Generate a new session ID after login.
                // This helps prevent session fixation attacks.
                if (!session_regenerate_id(true)) {

                    throw new RuntimeException(
                        'Unable to regenerate session ID.'
                    );
                }

                // Remove previous session information.
                $_SESSION = [];

                // ==========================================
                // SAVE USER SESSION INFORMATION
                // ==========================================

                // Store the user's unique Login ID.
                $_SESSION['user_id'] =
                    (int) $user['UID'];

                // Store the registered email address.
                $_SESSION['user_email'] =
                    $user['Email'];

                // Store the registered username.
                $_SESSION['username'] =
                    $user['Username'];

                // Store the display name.
                $_SESSION['display_name'] =
                    $user['DisplayName']
                    ?: $user['Username'];

                // Store the current subscription status.
                $_SESSION['subscription_status'] =
                    $subscriptionStatus;

                // The homepage and navigation menu use
                // these values to display the user's account
                // and current Free or Premium membership.

                // ==========================================
                // REFRESH SECURITY TOKENS
                // ==========================================

                // Generate a new sign-out security token.
                $_SESSION['logout_token'] =
                    bin2hex(random_bytes(32));

                // Generate a new subscription security token.
                refreshSubscriptionToken();

                // Generate a new transaction security token.
                $_SESSION['transaction_token'] =
                    bin2hex(random_bytes(32));

                // Remove any previous subscription receipt.
                unset($_SESSION['subscription_result']);

                // Clear the password variable.
                // Passwords must never be saved in sessions.
                $password = '';

                // ==========================================
                // REDIRECT TO HOMEPAGE
                // ==========================================

                // Save the updated session information.
                session_write_close();

                // Redirect to the homepage.
                // HTTP 303 prevents duplicate form submissions.
                header(
                    'Location: index.php',
                    true,
                    303
                );

                exit;

            } else {

                // Display a general authentication error.
                // This avoids revealing whether an email
                // address is registered.
                $message =
                    'Incorrect email or password.';

            }

        } catch (PDOException $exception) {

            // ==========================================
            // DATABASE ERROR HANDLING
            // ==========================================

            // Record the database error in the server log.
            error_log(
                'Sign-in database error: '
                . $exception->getMessage()
            );

            // Display a safe error message.
            $message =
                'Unable to sign in. Please try again.';

        } catch (RuntimeException $exception) {

            // Handle session initialization errors.
            error_log(
                'Sign-in session error: '
                . $exception->getMessage()
            );

            $message =
                'Unable to start your session. Please try again.';

        }
    }

    // Clear the submitted password after processing.
    unset($password);
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Sign In | Spotify</title>

    <!-- Import the team's existing stylesheet. -->
    <link rel="stylesheet" href="style.css">

</head>

<body class="music-app subpage">

<!-- Import the shared navigation menu. -->
<?php require __DIR__ . '/navigation.php'; ?>

<!-- ========================================== -->
<!-- MAIN SIGN-IN PAGE                          -->
<!-- ========================================== -->

<main class="container narrow">

    <!-- Return to the Spotify homepage. -->
    <a class="back-link" href="index.php">
        ← Song Library
    </a>

    <!-- Main heading. -->
    <h1>Sign In to Spotify</h1>

    <p class="intro">

        Welcome back! Sign in to access your music
        account and manage your subscription.

    </p>

    <!-- ========================================== -->
    <!-- DISPLAY ERROR MESSAGES                     -->
    <!-- ========================================== -->

    <?php if ($message !== ''): ?>

        <p class="status error" role="alert">

            <?= h($message) ?>

        </p>

    <?php endif; ?>

    <!-- ========================================== -->
    <!-- USER SIGN-IN FORM                          -->
    <!-- ========================================== -->

    <form
        class="form"
        method="post"
        action="sign_in.php"
    >

        <!-- Hidden sign-in security token. -->
        <input
            type="hidden"
            name="login_token"
            value="<?= h($_SESSION['login_token']) ?>"
        >

        <!-- ========================================== -->
        <!-- EMAIL ADDRESS INPUT                        -->
        <!-- ========================================== -->

        <label for="email">
            Email Address
        </label>

        <input
            id="email"
            name="email"
            type="email"
            maxlength="255"
            value="<?= h($email) ?>"
            placeholder="Enter your email"
            autocomplete="username"
            required
        >

        <!-- ========================================== -->
        <!-- PASSWORD INPUT                             -->
        <!-- ========================================== -->

        <label for="password">
            Password
        </label>

        <input
            id="password"
            name="password"
            type="password"
            maxlength="72"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >

        <!-- Submit the sign-in form. -->
        <button type="submit">

            Sign In

        </button>

    </form>

    <!-- ========================================== -->
    <!-- CREATE ACCOUNT LINK                        -->
    <!-- ========================================== -->

    <p class="intro">

        Don't have an account?

        <a
            href="create_user_account.php"
            style="color:#1ed760; font-weight:bold;"
        >

            Create Account

        </a>

    </p>

    <!-- ========================================== -->
    <!-- SUBSCRIPTION INFORMATION                   -->
    <!-- ========================================== -->

    <section style="
        background:#181818;
        border:1px solid #333;
        border-radius:12px;
        padding:20px;
        margin-top:25px;
        color:#ffffff;
    ">

        <h2 style="
            font-size:20px;
            margin-top:0;
            margin-bottom:15px;
        ">

            Your Spotify Membership

        </h2>

        <div style="
            display:flex;
            flex-wrap:wrap;
            gap:15px;
        ">

            <!-- Free subscription information. -->
            <div style="
                flex:1;
                min-width:160px;
                background:#242424;
                border:1px solid #444;
                border-radius:10px;
                padding:18px;
            ">

                <h3 style="margin-top:0;">

                    Spotify Free

                </h3>

                <p style="
                    font-size:25px;
                    font-weight:bold;
                    margin:10px 0;
                ">

                    $0.00

                </p>

                <p style="
                    color:#b3b3b3;
                    font-size:13px;
                ">

                    Browse music, search songs,
                    and manage playlists.

                </p>

            </div>

            <!-- Premium subscription information. -->
            <div style="
                flex:1;
                min-width:160px;
                background:#183326;
                border:1px solid #1ed760;
                border-radius:10px;
                padding:18px;
            ">

                <h3 style="
                    color:#1ed760;
                    margin-top:0;
                ">

                    ★ Spotify Premium

                </h3>

                <p style="
                    font-size:25px;
                    font-weight:bold;
                    margin:10px 0;
                ">

                    $<?= h(PREMIUM_PRICE) ?>

                </p>

                <p style="
                    color:#b3b3b3;
                    font-size:13px;
                ">

                    Simulated Premium membership
                    with payment confirmation.

                </p>

            </div>

        </div>

        <p style="
            color:#b3b3b3;
            font-size:13px;
            line-height:1.6;
            margin-top:18px;
        ">

            Sign in to view your current subscription
            or upgrade your membership.

            All Premium payments are simulated.
            No real money is charged.

        </p>

    </section>

    <!-- Explain how passwords are protected. -->
    <p class="small-note">

        Your password is verified against a securely
        stored password hash.

    </p>

    <!-- Developer information. -->
    <p class="intro">

        User Sign In — Developed by Travis Matos

    </p>

</main>

<!-- Close the app layout opened by navigation.php. -->
</div>

<!-- ========================================== -->
<!-- SPOTIFY MUSIC PLAYER FOOTER                -->
<!-- ========================================== -->

<footer class="player">

    <div class="player-track">

        <span class="mini-cover heart">

            ♫

        </span>

        <div>

            <strong>Music Library</strong>

            <small>

                Class demo · No audio streaming

            </small>

        </div>

    </div>

    <!-- Link to Function 2.2: Record Song View. -->
    <a
        class="play-control"
        href="record_song_view.php"
        aria-label="Record a play"
    >

        ▶

    </a>

    <!-- Link to the playlist page. -->
    <a
        class="player-right"
        href="view_playlist_songs.php"
    >

        View Playlists

    </a>

</footer>

</body>

</html>
