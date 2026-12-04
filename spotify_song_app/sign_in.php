
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Function: User Sign In
// SQL Operation: SELECT
// Purpose: Allow registered users to sign in
// using their email address and password.

// Import database connection, session management,
// security tokens, and HTML helper functions.
require_once __DIR__ . '/db.php';

// ==========================================
// CHECK EXISTING USER SESSION
// ==========================================

// The session is automatically started by db.php.

// If the user is already signed in,
// redirect them to the Spotify homepage.
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// ==========================================
// SIGN-IN SECURITY TOKEN
// ==========================================

// Generate a security token to protect the sign-in form
// against cross-site request forgery (CSRF).
if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] = bin2hex(random_bytes(32));
}

// ==========================================
// FORM VARIABLES
// ==========================================

// Store the email entered by the user.
$email = '';

// Store any error messages.
$message = '';

// ==========================================
// PROCESS SIGN-IN FORM
// ==========================================

// Only process the form when the user clicks Sign In.
// POST prevents credentials from appearing in the URL.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve the submitted email address.
    // trim() removes unnecessary spaces.
    // is_string() ensures the submitted value is text.
    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email']) : '';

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
        !is_string($token) ||
        !hash_equals($_SESSION['login_token'], $token)
    ) {

        // Reject an invalid form submission.
        $message = 'Invalid form submission. Please try again.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255 ||
        !is_string($password) ||
        $password === '' ||
        strlen($password) > 72 ||
        str_contains($password, "\0")
    ) {

        // Make sure the email and password are valid.
        $message = 'Please enter a valid email and password.';

    } else {

        try {

            // Establish a connection to the MySQL database.
            $pdo = getDatabaseConnection();

            // ==========================================
            // SQL SELECT OPERATION
            // ==========================================

            // SELECT retrieves the registered user's information.
            //
            // User table:
            // Contains the email address and username.
            //
            // Login table:
            // Contains the UID, password hash, and display name.
            //
            // Registers table:
            // Connects the User and Login tables.
            //
            // JOIN combines information from all three tables.
            // WHERE searches for the submitted email address.
            // LIMIT 1 returns a maximum of one matching account.

            $sql = 'SELECT
                        u.Email,
                        u.Username,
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
            // Prepared statements help prevent SQL injection.
            $statement = $pdo->prepare($sql);

            // Execute the SELECT statement using
            // the email address entered by the user.
            $statement->execute([
                'email' => $email
            ]);

            // Retrieve the matching account.
            // If no account exists, fetch() returns false.
            $user = $statement->fetch();

            // Close the completed database statement.
            $statement->closeCursor();

            // ==========================================
            // PASSWORD VERIFICATION
            // ==========================================

            // Check whether the account exists.
            //
            // password_verify() compares the entered password
            // with the password hash stored in the Login table.
            //
            // The original password is never stored as plain text.

            if (
                $user &&
                password_verify($password, $user['UserPassword'])
            ) {

                // ==========================================
                // SECURE SESSION INITIALIZATION
                // ==========================================

                // Generate a new session ID after successful login.
                // This helps prevent session fixation attacks.
                if (!session_regenerate_id(true)) {
                    throw new RuntimeException(
                        'Unable to regenerate session ID.'
                    );
                }

                // ==========================================
                // SAVE USER SESSION INFORMATION
                // ==========================================

                // Store the user's unique Login ID.
                $_SESSION['user_id'] = (int) $user['UID'];

                // Store the registered email address.
                $_SESSION['user_email'] = $user['Email'];

                // Store the registered username.
                $_SESSION['username'] = $user['Username'];

                // Store the display name.
                // Use the username if the display name is empty.
                $_SESSION['display_name'] =
                    $user['DisplayName'] ?: $user['Username'];

                // The homepage and navigation menu use these
                // session variables to display the user's name.

                // ==========================================
                // REFRESH SECURITY TOKENS
                // ==========================================

                // Generate a new security token for signing out.
                $_SESSION['logout_token'] =
                    bin2hex(random_bytes(32));

                // Remove security tokens from the previous session.
                unset(
                    $_SESSION['login_token'],
                    $_SESSION['registration_token']
                );

                // Clear the password variable.
                // Passwords should never be saved in the session.
                $password = '';

                // ==========================================
                // REDIRECT TO HOMEPAGE
                // ==========================================

                // Save the updated session information.
                session_write_close();

                // Redirect the user to the Spotify homepage.
                // HTTP 303 prevents the login form from being
                // submitted again during the redirect.
                header('Location: index.php', true, 303);

                // Stop executing the current PHP file.
                exit;

            } else {

                // Display a general error if the email
                // or password is incorrect.
                //
                // This avoids revealing whether a particular
                // email address is registered.
                $message = 'Incorrect email or password.';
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

            // Display a general error without exposing
            // sensitive database information.
            $message = 'Unable to sign in. Please try again.';

        } catch (RuntimeException $exception) {

            // Handle session initialization errors.
            error_log(
                'Sign-in session error: '
                . $exception->getMessage()
            );

            $message = 'Unable to start your session. Please try again.';
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>

    <!-- Allow special characters to display correctly. -->
    <meta charset="utf-8">

    <!-- Make the website responsive on different screen sizes. -->
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <!-- Display the page title in the browser tab. -->
    <title>Sign In | Spotify</title>

    <!-- Import the team's existing Spotify stylesheet. -->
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

    <!-- Main heading of the sign-in page. -->
    <h1>Sign In to Spotify</h1>

    <!-- Explain the purpose of the page. -->
    <p class="intro">
        Welcome back! Sign in to access your music account.
    </p>

    <!-- ========================================== -->
    <!-- DISPLAY ERROR MESSAGES                     -->
    <!-- ========================================== -->

    <!-- Check whether an error message exists. -->
    <?php if ($message !== ''): ?>

        <!-- Display the error message safely using h(). -->
        <p class="status error" role="alert">
            <?= h($message) ?>
        </p>

    <?php endif; ?>

    <!-- ========================================== -->
    <!-- USER SIGN-IN FORM                          -->
    <!-- ========================================== -->

    <!--
        POST sends the email and password in the request body.
        The form submits to sign_in.php.
    -->
    <form
        class="form"
        method="post"
        action="sign_in.php"
    >

        <!-- Hidden security token used to validate the form. -->
        <input
            type="hidden"
            name="login_token"
            value="<?= h($_SESSION['login_token']) ?>"
        >

        <!-- ========================================== -->
        <!-- EMAIL ADDRESS INPUT                        -->
        <!-- ========================================== -->

        <!-- Label for the email input field. -->
        <label for="email">Email Address</label>

        <!--
            Allow the user to enter their registered email.
            maxlength matches the User table's Email column.
            required prevents an empty submission.
        -->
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

        <!-- Label for the password input field. -->
        <label for="password">Password</label>

        <!--
            Allow the user to enter their registered password.
            type="password" hides the characters being typed.
            The password is verified against the stored hash.
        -->
        <input
            id="password"
            name="password"
            type="password"
            maxlength="72"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >

        <!-- Submit the form and verify the login credentials. -->
        <button type="submit">
            Sign In
        </button>

    </form>

    <!-- ========================================== -->
    <!-- CREATE ACCOUNT LINK                        -->
    <!-- ========================================== -->

    <!-- Allow new users to create an account. -->
    <p class="intro">

        Don't have an account?

        <a
            href="create_user_account.php"
            style="color:#1ed760; font-weight:bold;"
        >
            Create Account
        </a>

    </p>

    <!-- Explain how the user's password is protected. -->
    <p class="small-note">
        Your password is verified against a securely stored
        password hash.
    </p>

    <!-- Display the developer responsible for this function. -->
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

    <!-- Display music library information. -->
    <div class="player-track">

        <!-- Music icon. -->
        <span class="mini-cover heart">♫</span>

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
