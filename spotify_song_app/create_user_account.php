
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Function 2.3: Create User Account
// SQL Operation: INSERT
// Purpose: Register a new user and create their login account.

// Import the database connection, session management,
// security tokens, and HTML helper functions.
require_once __DIR__ . '/db.php';

// ==========================================
// CHECK USER SESSION
// ==========================================

// If the user is already signed in, return them
// to the homepage instead of creating another account.
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// ==========================================
// REGISTRATION SECURITY TOKEN
// ==========================================

// Create a security token to protect the registration
// form against cross-site request forgery (CSRF).
if (empty($_SESSION['registration_token'])) {
    $_SESSION['registration_token'] = bin2hex(random_bytes(32));
}

// ==========================================
// FORM HELPER FUNCTION
// ==========================================

// Safely retrieve text submitted through the registration form.
function formValue(string $name): string
{
    $value = $_POST[$name] ?? '';

    return is_string($value) ? trim($value) : '';
}

// ==========================================
// REGISTRATION FORM VARIABLES
// ==========================================

// Variables used to store the user's information.
$email = formValue('email');
$username = formValue('username');
$displayName = formValue('display_name');
$dateOfBirth = formValue('date_of_birth');
$gender = formValue('gender');

// Retrieve passwords without removing spaces.
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Variables used to display success or error messages.
$message = '';
$messageType = '';

// Track whether registration was successful.
$accountCreated = false;

// ==========================================
// PROCESS REGISTRATION FORM
// ==========================================

// Only create an account when the registration form is submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve the submitted security token.
    $token = formValue('registration_token');

    // Validate the date of birth if one was provided.
    $birthDate = null;

    if ($dateOfBirth !== '' &&
        preg_match('/^\d{4}-\d{2}-\d{2}$/D', $dateOfBirth)) {

        $birthDate = DateTime::createFromFormat(
            '!Y-m-d',
            $dateOfBirth
        );
    }

    // Allowed gender options.
    $allowedGenders = [
        '',
        'Male',
        'Female',
        'Other',
        'Not specified'
    ];

    // ==========================================
    // VALIDATE USER INFORMATION
    // ==========================================

    // Check the security token.
    if (!hash_equals($_SESSION['registration_token'], $token)) {

        $message = 'Invalid form submission. Please try again.';
        $messageType = 'error';

    // Validate the user's email address.
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255
    ) {

        $message = 'Please enter a valid email address.';
        $messageType = 'error';

    // Make sure the username meets the database requirements.
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/D', $username)) {

        $message = 'Username must contain 3-50 letters, numbers, or underscores.';
        $messageType = 'error';

    // Validate the display name.
    } elseif ($displayName === '' || mb_strlen($displayName) > 100) {

        $message = 'Please enter a display name of up to 100 characters.';
        $messageType = 'error';

    // Validate the password.
    } elseif (
        !is_string($password)
        || strlen($password) < 8
        || strlen($password) > 72
        || str_contains($password, "\0")
    ) {

        $message = 'Password must contain between 8 and 72 bytes and no null characters.';
        $messageType = 'error';

    // Make sure both passwords match.
    } elseif (
        !is_string($confirmPassword)
        || $password !== $confirmPassword
    ) {

        $message = 'Passwords do not match.';
        $messageType = 'error';

    // Make sure the date of birth is valid and not in the future.
    } elseif (
        $dateOfBirth !== ''
        && (
            !$birthDate
            || $birthDate->format('Y-m-d') !== $dateOfBirth
            || $dateOfBirth < '1000-01-01'
            || $birthDate > new DateTime('today')
        )
    ) {

        $message = 'Please enter a valid date of birth.';
        $messageType = 'error';

    // Make sure the selected gender is valid.
    } elseif (!in_array($gender, $allowedGenders, true)) {

        $message = 'Please select a valid gender.';
        $messageType = 'error';

    } else {

        // Create a variable for the database connection.
        $pdo = null;

        try {

            // Establish a connection to the MySQL database.
            $pdo = getDatabaseConnection();

            // ==========================================
            // CHECK FOR DUPLICATE ACCOUNTS
            // ==========================================

            // Check whether the email or username already exists.
            // Prepared statements protect against SQL injection.
            $checkUser = $pdo->prepare(
                'SELECT Email
                 FROM `User`
                 WHERE Email = :email
                    OR Username = :username
                 LIMIT 1'
            );

            // Execute the duplicate account check.
            $checkUser->execute([
                'email' => $email,
                'username' => $username
            ]);

            // Check whether a matching user was found.
            $existingUser = $checkUser->fetch();

            // Close the statement before executing another query.
            $checkUser->closeCursor();

            // Check the Login table for an existing username.
            $checkLogin = $pdo->prepare(
                'SELECT UID
                 FROM Login
                 WHERE LoginUserName = :username
                 LIMIT 1'
            );

            $checkLogin->execute([
                'username' => $username
            ]);

            // Check whether a matching login was found.
            $existingLogin = $checkLogin->fetch();

            $checkLogin->closeCursor();

            // Prevent duplicate email addresses and usernames.
            if ($existingUser || $existingLogin) {

                $message = 'An account with that email or username already exists.';
                $messageType = 'error';

            } else {

                // ==========================================
                // PASSWORD HASHING
                // ==========================================

                // Hash the password before storing it.
                // Never store a user's original password.
                //
                // password_verify() in sign_in.php will compare
                // the entered password against this stored hash.
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // ==========================================
                // START DATABASE TRANSACTION
                // ==========================================

                // All three INSERT statements must succeed together.
                // If one fails, the transaction is rolled back.
                $pdo->beginTransaction();

                // -----------------------------------------
                // STEP 1: INSERT INTO THE USER TABLE
                // -----------------------------------------

                // Insert the user's personal information.
                // Email is the primary key of the User table.
                // CURRENT_DATE sets the registration date.
                $userSql = 'INSERT INTO `User`
                            (
                                Email,
                                Username,
                                DateOfBirth,
                                Gender,
                                RegistrationDate
                            )
                            VALUES
                            (
                                :email,
                                :username,
                                :date_of_birth,
                                :gender,
                                CURRENT_DATE
                            )';

                // Prepare the INSERT statement.
                $userStatement = $pdo->prepare($userSql);

                // Execute the statement using submitted information.
                // Optional fields are stored as NULL when empty.
                $userStatement->execute([
                    'email' => $email,
                    'username' => $username,
                    'date_of_birth' => $dateOfBirth ?: null,
                    'gender' => $gender ?: null
                ]);

                // -----------------------------------------
                // STEP 2: INSERT INTO THE LOGIN TABLE
                // -----------------------------------------

                // Insert the user's login credentials.
                // UID is automatically generated by MySQL.
                // UserPassword contains the hashed password.
                $loginSql = 'INSERT INTO Login
                             (
                                 LoginUserName,
                                 UserPassword,
                                 DisplayName
                             )
                             VALUES
                             (
                                 :username,
                                 :password,
                                 :display_name
                             )';

                // Prepare the Login INSERT statement.
                $loginStatement = $pdo->prepare($loginSql);

                // Execute the statement using the hashed password.
                $loginStatement->execute([
                    'username' => $username,
                    'password' => $hashedPassword,
                    'display_name' => $displayName
                ]);

                // Retrieve the automatically generated Login UID.
                // This ID connects the User and Login tables.
                $uid = (int) $pdo->lastInsertId();

                // -----------------------------------------
                // STEP 3: INSERT INTO THE REGISTERS TABLE
                // -----------------------------------------

                // Create the relationship between User and Login.
                // UserEmail references User.Email.
                // UID references Login.UID.
                //
                // This represents a one-to-one relationship.
                $registerSql = 'INSERT INTO Registers
                                (
                                    UserEmail,
                                    UID
                                )
                                VALUES
                                (
                                    :email,
                                    :uid
                                )';

                // Prepare the relationship INSERT statement.
                $registerStatement = $pdo->prepare($registerSql);

                // Connect the newly created user to their login account.
                $registerStatement->execute([
                    'email' => $email,
                    'uid' => $uid
                ]);

                // ==========================================
                // COMPLETE DATABASE TRANSACTION
                // ==========================================

                // Commit the transaction.
                // Permanently save all three database records.
                $pdo->commit();

                // Mark the account as successfully created.
                $accountCreated = true;

                // Display a success message.
                $message = "Account created successfully! Welcome, {$displayName}. You can now sign in.";

                $messageType = 'success';

                // Clear the form after successful registration.
                $email = '';
                $username = '';
                $displayName = '';
                $dateOfBirth = '';
                $gender = '';
                $password = '';
                $confirmPassword = '';

                // Generate a new security token.
                $_SESSION['registration_token'] =
                    bin2hex(random_bytes(32));
            }

        } catch (PDOException $exception) {

            // ==========================================
            // DATABASE ERROR HANDLING
            // ==========================================

            // If any INSERT fails, undo the entire transaction.
            // This prevents incomplete accounts from being created.
            if ($pdo !== null && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // Check whether a duplicate record caused the error.
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {

                $message = 'That email or username is already registered.';

            } else {

                // Record the error in the server's error log.
                error_log(
                    'Registration database error: '
                    . $exception->getMessage()
                );

                // Display a general error without exposing
                // sensitive database information.
                $message = 'The account could not be created. Please try again.';
            }

            $messageType = 'error';
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>

    <!-- Allow special characters to display correctly. -->
    <meta charset="utf-8">

    <!-- Make the website responsive. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Title displayed in the browser tab. -->
    <title>Create Account | Spotify</title>

    <!-- Import the existing Spotify stylesheet. -->
    <link rel="stylesheet" href="style.css">

</head>

<body class="music-app subpage">

<!-- Import the shared navigation menu. -->
<?php require __DIR__ . '/navigation.php'; ?>

<!-- Main content of the registration page. -->
<main class="container narrow">

    <!-- Return to the main Spotify homepage. -->
    <a class="back-link" href="index.php">
        ← Song Library
    </a>

    <!-- Registration page heading. -->
    <h1>Create Your Account</h1>

    <!-- Explain the purpose of the registration page. -->
    <p class="intro">
        Create an account to start building your music library.
    </p>

    <!-- Display a success or error message when available. -->
    <?php if ($message !== ''): ?>

        <p class="status <?= h($messageType) ?>">
            <?= h($message) ?>
        </p>

    <?php endif; ?>

    <!-- ========================================== -->
    <!-- SUCCESSFUL ACCOUNT REGISTRATION            -->
    <!-- ========================================== -->

    <!-- Display sign-in options after registration succeeds. -->
    <?php if ($accountCreated): ?>

        <div style="margin:24px 0;">

            <!-- Open the sign-in page. -->
            <a
                class="green-button"
                href="sign_in.php"
            >
                Sign In to Your Account
            </a>

        </div>

        <p class="intro">
            Your account has been saved successfully.
            Use your registered email address and password
            to sign in.
        </p>

    <?php else: ?>

        <!-- ========================================== -->
        <!-- REGISTRATION FORM                          -->
        <!-- ========================================== -->

        <!--
            Registration form.
            POST sends information without placing it in the URL.
            The form submits to create_user_account.php.
        -->
        <form
            class="form"
            method="post"
            action="create_user_account.php"
        >

            <!-- Hidden security token for form validation. -->
            <input
                type="hidden"
                name="registration_token"
                value="<?= h($_SESSION['registration_token']) ?>"
            >

            <!-- Email address: primary key of the User table. -->
            <label for="email">Email Address</label>

            <input
                id="email"
                name="email"
                type="email"
                maxlength="255"
                value="<?= h($email) ?>"
                placeholder="example@email.com"
                autocomplete="email"
                required
            >

            <!-- Username: must be unique. -->
            <label for="username">Username</label>

            <input
                id="username"
                name="username"
                type="text"
                minlength="3"
                maxlength="50"
                pattern="[a-zA-Z0-9_]{3,50}"
                value="<?= h($username) ?>"
                placeholder="Choose a username"
                autocomplete="username"
                required
            >

            <!-- Display name stored in the Login table. -->
            <label for="display_name">Display Name</label>

            <input
                id="display_name"
                name="display_name"
                type="text"
                maxlength="100"
                value="<?= h($displayName) ?>"
                placeholder="Enter your display name"
                autocomplete="nickname"
                required
            >

            <!-- Optional date of birth. -->
            <label for="date_of_birth">
                Date of Birth (Optional)
            </label>

            <input
                id="date_of_birth"
                name="date_of_birth"
                type="date"
                min="1000-01-01"
                max="<?= date('Y-m-d') ?>"
                value="<?= h($dateOfBirth) ?>"
                autocomplete="bday"
            >

            <!-- Optional gender selection. -->
            <label for="gender">Gender (Optional)</label>

            <select id="gender" name="gender">

                <option value="">Choose an option</option>

                <?php foreach (
                    ['Male', 'Female', 'Other', 'Not specified']
                    as $option
                ): ?>

                    <option
                        value="<?= h($option) ?>"
                        <?= $gender === $option ? 'selected' : '' ?>
                    >
                        <?= h($option) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <!-- Password input hides the characters being typed. -->
            <label for="password">Password</label>

            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                maxlength="72"
                placeholder="At least 8 characters"
                autocomplete="new-password"
                required
            >

            <!-- Confirm the password to prevent typing mistakes. -->
            <label for="confirm_password">Confirm Password</label>

            <input
                id="confirm_password"
                name="confirm_password"
                type="password"
                minlength="8"
                maxlength="72"
                placeholder="Re-enter your password"
                autocomplete="new-password"
                required
            >

            <!-- Submit the registration form. -->
            <button type="submit">
                Create Account
            </button>

        </form>

        <!-- ========================================== -->
        <!-- EXISTING ACCOUNT SIGN-IN LINK              -->
        <!-- ========================================== -->

        <!-- Allow existing users to open the sign-in page. -->
        <p class="intro">

            Already have an account?

            <a
                href="sign_in.php"
                style="color:#1ed760; font-weight:bold;"
            >
                Sign In
            </a>

        </p>

    <?php endif; ?>

    <!-- Explain how passwords are stored. -->
    <p class="small-note">
        Your password is securely hashed before being stored.
    </p>

    <!-- Display the developer responsible for this function. -->
    <p class="intro">
        Function 2.3 — Developed by Travis Matos
    </p>

</main>

<!-- Close the app layout opened by navigation.php. -->
</div>

<!-- Existing Spotify-style footer. -->
<footer class="player">

    <div class="player-track">

        <span class="mini-cover heart">♫</span>

        <div>
            <strong>Music Library</strong>
            <small>Class demo · No audio streaming</small>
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
