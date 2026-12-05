
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Function 2.3: Create User Account
// SQL Operation: INSERT
// Purpose: Register new users, create their login account,
// and automatically assign a Free subscription.

// Import database connection, session management,
// subscription helpers, and HTML helper functions.
require_once __DIR__ . '/db.php';

// Prevent caching of the registration page.
header('Cache-Control: no-store');

// ==========================================
// CHECK USER SESSION
// ==========================================

// Redirect users who are already signed in.
if (isUserSignedIn()) {
    header('Location: index.php');
    exit;
}

// ==========================================
// REGISTRATION SECURITY TOKEN
// ==========================================

// Protect the registration form against CSRF.
if (empty($_SESSION['registration_token'])) {
    $_SESSION['registration_token'] =
        bin2hex(random_bytes(32));
}

// ==========================================
// FORM HELPER FUNCTION
// ==========================================

// Safely retrieve submitted text values.
function formValue(string $name): string
{
    $value = $_POST[$name] ?? '';

    return is_string($value) ? trim($value) : '';
}

// ==========================================
// REGISTRATION FORM VARIABLES
// ==========================================

$email = formValue('email');

$username = formValue('username');

$displayName = formValue('display_name');

$dateOfBirth = formValue('date_of_birth');

$gender = formValue('gender');

// Retrieve passwords without removing spaces.
$password = $_POST['password'] ?? '';

$confirmPassword = $_POST['confirm_password'] ?? '';

// Every newly registered user starts with Free.
$subscriptionStatus = SUBSCRIPTION_FREE;

// Variables used to display messages.
$message = '';

$messageType = '';

// Track successful account registration.
$accountCreated = false;

// ==========================================
// PROCESS REGISTRATION FORM
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve the submitted security token.
    $token = formValue('registration_token');

    // Validate the optional date of birth.
    $birthDate = null;

    if (
        $dateOfBirth !== ''
        && preg_match(
            '/^\d{4}-\d{2}-\d{2}$/D',
            $dateOfBirth
        )
    ) {

        $birthDate = DateTime::createFromFormat(
            '!Y-m-d',
            $dateOfBirth
        );
    }

    // Supported gender options.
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

    // Validate the security token.
    if (
        !hash_equals(
            $_SESSION['registration_token'],
            $token
        )
    ) {

        $message =
            'Invalid form submission. Please try again.';

        $messageType = 'error';

    // Validate the email address.
    } elseif (

        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255

    ) {

        $message =
            'Please enter a valid email address.';

        $messageType = 'error';

    // Validate the username.
    } elseif (

        !preg_match(
            '/^[a-zA-Z0-9_]{3,50}$/D',
            $username
        )

    ) {

        $message =
            'Username must contain 3-50 letters, '
            . 'numbers, or underscores.';

        $messageType = 'error';

    // Validate the display name.
    } elseif (

        $displayName === ''
        || mb_strlen($displayName) > 100

    ) {

        $message =
            'Please enter a display name of up to '
            . '100 characters.';

        $messageType = 'error';

    // Validate the password.
    } elseif (

        !is_string($password)
        || strlen($password) < 8
        || strlen($password) > 72
        || str_contains($password, "\0")

    ) {

        $message =
            'Password must contain between 8 and '
            . '72 bytes and no null characters.';

        $messageType = 'error';

    // Verify that both passwords match.
    } elseif (

        !is_string($confirmPassword)
        || $password !== $confirmPassword

    ) {

        $message = 'Passwords do not match.';

        $messageType = 'error';

    // Validate the date of birth.
    } elseif (

        $dateOfBirth !== ''
        && (
            !$birthDate
            || $birthDate->format('Y-m-d') !== $dateOfBirth
            || $dateOfBirth < '1000-01-01'
            || $birthDate > new DateTime('today')
        )

    ) {

        $message =
            'Please enter a valid date of birth.';

        $messageType = 'error';

    // Validate the gender selection.
    } elseif (

        !in_array(
            $gender,
            $allowedGenders,
            true
        )

    ) {

        $message =
            'Please select a valid gender.';

        $messageType = 'error';

    } else {

        // Initialize the database connection.
        $pdo = null;

        try {

            // Connect to the MySQL database.
            $pdo = getDatabaseConnection();

            // ==========================================
            // CHECK FOR DUPLICATE ACCOUNTS
            // ==========================================

            // Check whether the email or username exists.
            $checkUser = $pdo->prepare(
                'SELECT Email
                 FROM `User`
                 WHERE Email = :email
                    OR Username = :username
                 LIMIT 1'
            );

            $checkUser->execute([

                'email' => $email,

                'username' => $username

            ]);

            $existingUser = $checkUser->fetch();

            $checkUser->closeCursor();

            // Check the Login table for duplicate usernames.
            $checkLogin = $pdo->prepare(
                'SELECT UID
                 FROM Login
                 WHERE LoginUserName = :username
                 LIMIT 1'
            );

            $checkLogin->execute([

                'username' => $username

            ]);

            $existingLogin = $checkLogin->fetch();

            $checkLogin->closeCursor();

            // Prevent duplicate accounts.
            if ($existingUser || $existingLogin) {

                $message =
                    'An account with that email or '
                    . 'username already exists.';

                $messageType = 'error';

            } else {

                // ==========================================
                // PASSWORD HASHING
                // ==========================================

                // Never store the original password.
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // ==========================================
                // START DATABASE TRANSACTION
                // ==========================================

                // All three INSERT operations must succeed.
                $pdo->beginTransaction();

                // ==========================================
                // STEP 1: INSERT INTO USER TABLE
                // ==========================================

                // Email is the primary key.
                // RegistrationDate uses the current date.
                // Subscription_Status automatically starts
                // as Free for every newly registered user.

                $userSql = 'INSERT INTO `User`
                            (
                                Email,
                                Username,
                                DateOfBirth,
                                Gender,
                                RegistrationDate,
                                Subscription_Status
                            )
                            VALUES
                            (
                                :email,
                                :username,
                                :date_of_birth,
                                :gender,
                                CURRENT_DATE,
                                :subscription_status
                            )';

                // Prepare the INSERT statement.
                $userStatement =
                    $pdo->prepare($userSql);

                // Execute using validated information.
                $userStatement->execute([

                    'email' => $email,

                    'username' => $username,

                    'date_of_birth' =>
                        $dateOfBirth ?: null,

                    'gender' =>
                        $gender ?: null,

                    'subscription_status' =>
                        SUBSCRIPTION_FREE

                ]);

                // ==========================================
                // STEP 2: INSERT INTO LOGIN TABLE
                // ==========================================

                // UID is automatically generated.
                // UserPassword stores the password hash.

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

                $loginStatement =
                    $pdo->prepare($loginSql);

                $loginStatement->execute([

                    'username' => $username,

                    'password' => $hashedPassword,

                    'display_name' => $displayName

                ]);

                // Retrieve the generated Login UID.
                $uid = (int) $pdo->lastInsertId();

                if ($uid <= 0) {

                    throw new RuntimeException(
                        'Unable to create the login account.'
                    );
                }

                // ==========================================
                // STEP 3: INSERT INTO REGISTERS TABLE
                // ==========================================

                // Registers connects the User and Login tables.
                //
                // UserEmail references User.Email.
                // UID references Login.UID.
                //
                // This creates a one-to-one relationship.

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

                $registerStatement =
                    $pdo->prepare($registerSql);

                $registerStatement->execute([

                    'email' => $email,

                    'uid' => $uid

                ]);

                // ==========================================
                // COMPLETE DATABASE TRANSACTION
                // ==========================================

                // Save all three database records.
                $pdo->commit();

                // Mark registration as successful.
                $accountCreated = true;

                // Display the successful registration message.
                $message =
                    "Account created successfully! "
                    . "Welcome, {$displayName}. "
                    . "Your Free subscription is now active.";

                $messageType = 'success';

                // ==========================================
                // CLEAR REGISTRATION FORM
                // ==========================================

                $email = '';

                $username = '';

                $displayName = '';

                $dateOfBirth = '';

                $gender = '';

                $password = '';

                $confirmPassword = '';

                // Refresh the registration security token.
                $_SESSION['registration_token'] =
                    bin2hex(random_bytes(32));

            }

        } catch (Throwable $exception) {

            // ==========================================
            // DATABASE ERROR HANDLING
            // ==========================================

            // Undo incomplete database changes.
            if (
                $pdo instanceof PDO
                && $pdo->inTransaction()
            ) {

                $pdo->rollBack();
            }

            // Check whether a duplicate record caused the error.
            if (

                $exception instanceof PDOException
                && (int) (
                    $exception->errorInfo[1] ?? 0
                ) === 1062

            ) {

                $message =
                    'That email or username is already registered.';

            } else {

                // Record the technical error in the server log.
                error_log(
                    'Registration error: '
                    . $exception->getMessage()
                );

                // Do not expose database details to users.
                $message =
                    'The account could not be created. '
                    . 'Please try again.';

            }

            $messageType = 'error';
        }
    }

    // Never retain submitted passwords unnecessarily.
    unset($password, $confirmPassword);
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

    <title>Create Account | Spotify</title>

    <!-- Import the team's existing stylesheet. -->
    <link rel="stylesheet" href="style.css">

    <style>

        .registration-membership {
            background: #181818;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 22px;
            margin: 22px 0;
            color: #fff;
        }

        .registration-membership h2 {
            margin-top: 0;
            font-size: 21px;
        }

        .registration-plan {
            background: #242424;
            border: 1px solid #1ed760;
            border-radius: 10px;
            padding: 20px;
            margin-top: 15px;
        }

        .registration-plan h3 {
            margin-top: 0;
            color: #1ed760;
        }

        .registration-price {
            font-size: 30px;
            font-weight: bold;
            margin: 12px 0;
        }

        .registration-plan p {
            color: #b3b3b3;
            font-size: 14px;
            line-height: 1.6;
        }

        .registration-badge {
            display: inline-block;
            background: #1ed760;
            color: #000;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .registration-features {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }

        .registration-features li {
            padding: 7px 0;
            color: #ddd;
            font-size: 14px;
        }

        .registration-check {
            color: #1ed760;
            font-weight: bold;
            margin-right: 8px;
        }

        .registration-upgrade {
            color: #b3b3b3;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 15px;
        }

        .registration-success {
            background: #183326;
            border: 1px solid #1ed760;
            border-radius: 12px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
            color: #fff;
        }

        .registration-success-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #1ed760;
            color: #000;
            font-size: 35px;
            font-weight: bold;
            margin: 0 auto 18px;
        }

        .registration-success h2 {
            color: #1ed760;
        }

        .registration-success p {
            color: #ddd;
            line-height: 1.6;
        }

        .registration-signin-button {
            display: inline-block;
            background: #1ed760;
            color: #000;
            border-radius: 30px;
            padding: 14px 25px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 15px;
        }

        .registration-signin-button:hover {
            background: #3be477;
        }

    </style>

</head>

<body class="music-app subpage">

<!-- Import the shared navigation menu. -->
<?php require __DIR__ . '/navigation.php'; ?>

<!-- ========================================== -->
<!-- MAIN REGISTRATION PAGE                     -->
<!-- ========================================== -->

<main class="container narrow">

    <!-- Return to the homepage. -->
    <a class="back-link" href="index.php">

        ← Song Library

    </a>

    <!-- Main registration heading. -->
    <h1>Create Your Account</h1>

    <p class="intro">

        Create an account to start building your
        music library and enjoy Spotify Free.

    </p>

    <!-- ========================================== -->
    <!-- DISPLAY SUCCESS OR ERROR MESSAGES          -->
    <!-- ========================================== -->

    <?php if ($message !== ''): ?>

        <p
            class="status <?= h($messageType) ?>"
            role="<?= $messageType === 'error' ? 'alert' : 'status' ?>"
        >

            <?= h($message) ?>

        </p>

    <?php endif; ?>

    <!-- ========================================== -->
    <!-- SUCCESSFUL ACCOUNT REGISTRATION            -->
    <!-- ========================================== -->

    <?php if ($accountCreated): ?>

        <section class="registration-success">

            <div class="registration-success-icon">

                ✓

            </div>

            <h2>Account Created Successfully!</h2>

            <p>

                Your account has been saved to the database.

            </p>

            <span class="registration-badge">

                FREE MEMBERSHIP ACTIVE

            </span>

            <h3>Spotify Free</h3>

            <p class="registration-price">

                $0.00

            </p>

            <p>

                Your Free subscription has been
                automatically activated.

            </p>

            <p>

                Sign in using your registered email address
                and password to access your account.

            </p>

            <p>

                You can upgrade to Premium at any time
                using the Subscription tab.

            </p>

            <a
                class="registration-signin-button"
                href="sign_in.php"
            >

                Sign In to Your Account

            </a>

        </section>

    <?php else: ?>

        <!-- ========================================== -->
        <!-- REGISTRATION FORM                          -->
        <!-- ========================================== -->

        <form
            class="form"
            method="post"
            action="create_user_account.php"
        >

            <!-- Hidden registration security token. -->
            <input
                type="hidden"
                name="registration_token"
                value="<?= h($_SESSION['registration_token']) ?>"
            >

            <!-- ========================================== -->
            <!-- EMAIL ADDRESS                              -->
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
                placeholder="example@email.com"
                autocomplete="email"
                required
            >

            <small style="color:#b3b3b3;">

                Use an email address you can access to
                receive Premium confirmation emails.

            </small>

            <!-- ========================================== -->
            <!-- USERNAME                                   -->
            <!-- ========================================== -->

            <label for="username">

                Username

            </label>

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

            <!-- ========================================== -->
            <!-- DISPLAY NAME                               -->
            <!-- ========================================== -->

            <label for="display_name">

                Display Name

            </label>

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

            <!-- ========================================== -->
            <!-- DATE OF BIRTH                              -->
            <!-- ========================================== -->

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

            <!-- ========================================== -->
            <!-- GENDER                                     -->
            <!-- ========================================== -->

            <label for="gender">

                Gender (Optional)

            </label>

            <select id="gender" name="gender">

                <option value="">

                    Choose an option

                </option>

                <?php foreach (
                    [
                        'Male',
                        'Female',
                        'Other',
                        'Not specified'
                    ]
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

            <!-- ========================================== -->
            <!-- PASSWORD                                   -->
            <!-- ========================================== -->

            <label for="password">

                Password

            </label>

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

            <!-- ========================================== -->
            <!-- CONFIRM PASSWORD                           -->
            <!-- ========================================== -->

            <label for="confirm_password">

                Confirm Password

            </label>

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

            <!-- ========================================== -->
            <!-- DEFAULT SUBSCRIPTION INFORMATION           -->
            <!-- ========================================== -->

            <section class="registration-membership">

                <h2>Your Starting Subscription</h2>

                <div class="registration-plan">

                    <span class="registration-badge">

                        INCLUDED WITH YOUR ACCOUNT

                    </span>

                    <h3>Spotify Free</h3>

                    <div class="registration-price">

                        $0.00

                    </div>

                    <p>

                        No payment information required.

                    </p>

                    <ul class="registration-features">

                        <li>

                            <span class="registration-check">✓</span>

                            Browse the music library

                        </li>

                        <li>

                            <span class="registration-check">✓</span>

                            Search songs and artists

                        </li>

                        <li>

                            <span class="registration-check">✓</span>

                            Create and manage playlists

                        </li>

                        <li>

                            <span class="registration-check">✓</span>

                            Save favorite genres

                        </li>

                        <li>

                            <span class="registration-check">✓</span>

                            Manage your subscription

                        </li>

                    </ul>

                </div>

                <p class="registration-upgrade">

                    <strong style="color:#1ed760;">

                        Want Premium?

                    </strong>

                    Upgrade after signing in for a simulated
                    price of $<?= h(PREMIUM_PRICE) ?> per month.

                    All payments are educational demonstrations.
                    No real money will be charged.

                </p>

            </section>

            <!-- Submit the registration form. -->
            <button type="submit">

                Create Free Account

            </button>

        </form>

        <!-- ========================================== -->
        <!-- EXISTING ACCOUNT SIGN-IN LINK              -->
        <!-- ========================================== -->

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

    <!-- Password security information. -->
    <p class="small-note">

        Your password is securely hashed before
        being stored in the database.

    </p>

    <!-- Developer information. -->
    <p class="intro">

        Function 2.3 — Developed by Travis Matos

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
