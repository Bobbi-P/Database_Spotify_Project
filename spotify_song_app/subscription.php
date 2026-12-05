
<?php
// Spotify Team Database Project
// Developer: Travis Matos
// Function: Subscription Management
// Purpose: Allow users to choose Free or Premium membership.

require_once __DIR__ . '/db.php';

// Require the user to sign in.
requireUserSignIn();

// Initialize page variables.
$user = null;
$currentSubscription = null;
$message = '';

try {

    // Connect to the MySQL database.
    $pdo = getDatabaseConnection();

    // Retrieve the signed-in user's information.
    $user = getCurrentUser($pdo);

    // Verify that the account exists.
    if (!$user) {
        throw new RuntimeException(
            'Your account could not be found.'
        );
    }

    // Retrieve the current subscription.
    $currentSubscription = $user['Subscription_Status'];

    // Synchronize the session with the database.
    $_SESSION['subscription_status'] = $currentSubscription;

} catch (PDOException $exception) {

    // Record database errors in the server log.
    error_log($exception->getMessage());

    $message = 'Unable to load your subscription. '
             . 'Check the database connection.';

} catch (RuntimeException $exception) {

    $message = $exception->getMessage();
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Subscriptions | Spotify</title>

    <link rel="stylesheet" href="style.css">

    <!-- Subscription page styling. -->
    <style>

        .subscription-container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .subscription-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .subscription-heading h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .subscription-heading p {
            color: #b3b3b3;
        }

        .subscription-account {
            background: #242424;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .subscription-account p {
            margin: 8px 0;
        }

        .membership-badge {
            display: inline-block;
            background: #1ed760;
            color: #000;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: bold;
        }

        .subscription-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .subscription-card {
            background: #242424;
            border: 1px solid #444;
            border-radius: 16px;
            padding: 30px;
            display: flex;
            flex-direction: column;
        }

        .subscription-card.premium {
            border: 2px solid #1ed760;
        }

        .subscription-card h2 {
            font-size: 26px;
            margin-bottom: 12px;
        }

        .subscription-card.premium h2 {
            color: #1ed760;
        }

        .subscription-price {
            font-size: 42px;
            font-weight: bold;
            margin: 15px 0 5px;
        }

        .subscription-period {
            color: #b3b3b3;
            margin-bottom: 20px;
        }

        .subscription-features {
            list-style: none;
            padding: 0;
            margin: 20px 0 30px;
            flex-grow: 1;
        }

        .subscription-features li {
            padding: 10px 0;
            border-bottom: 1px solid #383838;
        }

        .subscription-check {
            color: #1ed760;
            margin-right: 8px;
        }

        .subscription-button {
            display: block;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
            padding: 14px 20px;
            border-radius: 30px;
            background: #1ed760;
            color: #000;
            font-weight: bold;
            font-size: 15px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .subscription-button:hover {
            background: #3be477;
        }

        .subscription-button.free-button {
            background: #fff;
            color: #000;
        }

        .subscription-button.current-plan {
            background: #414141;
            color: #b3b3b3;
            cursor: default;
        }

        .subscription-notice {
            text-align: center;
            color: #b3b3b3;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 25px;
        }

        .subscription-card form {
            margin: 0;
        }

        @media (max-width: 700px) {

            .subscription-grid {
                grid-template-columns: 1fr;
            }

            .subscription-heading h1 {
                font-size: 28px;
            }
        }

    </style>

</head>

<body class="music-app subpage">

<!-- Load the existing Spotify navigation. -->
<?php require __DIR__ . '/navigation.php'; ?>

<main class="container subscription-container">

    <!-- Return to the Spotify homepage. -->
    <a class="back-link" href="index.php">
        ← Song Library
    </a>

    <!-- Subscription page heading. -->
    <div class="subscription-heading">

        <h1>Choose your subscription</h1>

        <p>
            Select the membership that works best for you.
        </p>

    </div>

    <!-- Display any account or database errors. -->
    <?php if ($message !== ''): ?>

        <p class="status error">
            <?= h($message) ?>
        </p>

    <?php endif; ?>

    <?php if ($user): ?>

        <!-- Display the signed-in user's account. -->
        <section class="subscription-account">

            <h2>Your Account</h2>

            <p>
                <strong>Username:</strong>
                <?= h($user['Username']) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= h($user['Email']) ?>
            </p>

            <p>

                <strong>Current subscription:</strong>

                <span class="membership-badge">
                    <?= h($currentSubscription) ?>
                </span>

            </p>

        </section>

        <!-- Display both available subscription plans. -->
        <div class="subscription-grid">

            <!-- ===================================== -->
            <!-- FREE SUBSCRIPTION                     -->
            <!-- ===================================== -->

            <section class="subscription-card">

                <h2>Spotify Free</h2>

                <div class="subscription-price">
                    $0.00
                </div>

                <p class="subscription-period">
                    Free membership
                </p>

                <!-- Free membership features. -->
                <ul class="subscription-features">

                    <li>
                        <span class="subscription-check">✓</span>
                        Browse the music library
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Search songs and artists
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Create and manage playlists
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Save favorite genres
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        No payment required
                    </li>

                </ul>

                <!-- Check whether Free is already active. -->
                <?php if (
                    $currentSubscription === SUBSCRIPTION_FREE
                ): ?>

                    <span class="subscription-button current-plan">
                        Current Plan
                    </span>

                <?php else: ?>

                    <!-- Submit a request to switch to Free. -->
                    <form
                        method="post"
                        action="process_subscription.php"
                    >

                        <!-- Protect the subscription request. -->
                        <input
                            type="hidden"
                            name="subscription_token"
                            value="<?= h($_SESSION['subscription_token']) ?>"
                        >

                        <!-- Specify the selected subscription. -->
                        <input
                            type="hidden"
                            name="plan"
                            value="Free"
                        >

                        <button
                            type="submit"
                            class="subscription-button free-button"
                            onclick="return confirm(
                                'Are you sure you want to switch to Free?'
                            );"
                        >
                            Switch to Free
                        </button>

                    </form>

                <?php endif; ?>

            </section>

            <!-- ===================================== -->
            <!-- PREMIUM SUBSCRIPTION                  -->
            <!-- ===================================== -->

            <section class="subscription-card premium">

                <h2>Spotify Premium</h2>

                <div class="subscription-price">
                    $<?= h(PREMIUM_PRICE) ?>
                </div>

                <p class="subscription-period">
                    Per month · Simulated membership
                </p>

                <!-- Premium demonstration features. -->
                <ul class="subscription-features">

                    <li>
                        <span class="subscription-check">✓</span>
                        Everything included in Free
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Premium membership status
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Simulated payment checkout
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Membership transaction record
                    </li>

                    <li>
                        <span class="subscription-check">✓</span>
                        Confirmation email when configured
                    </li>

                </ul>

                <!-- Check whether Premium is already active. -->
                <?php if (
                    $currentSubscription === SUBSCRIPTION_PREMIUM
                ): ?>

                    <span class="subscription-button current-plan">
                        Current Plan
                    </span>

                <?php else: ?>

                    <!-- Redirect to the simulated payment page. -->
                    <a
                        class="subscription-button"
                        href="subscription_payment.php"
                    >
                        Get Premium
                    </a>

                <?php endif; ?>

            </section>

        </div>

        <!-- Explain that payments are simulated. -->
        <div class="subscription-notice">

            <p>
                This website is a classroom database project.
                All membership payments are simulated.
            </p>

            <p>
                No real money will be charged.
                Never enter real credit or debit card information.
            </p>

        </div>

    <?php endif; ?>

</main>

</div>

<!-- Existing Spotify footer. -->
<footer class="player">

    <div class="player-track">

        <span class="mini-cover heart">♫</span>

        <div>

            <strong>Music library</strong>

            <small>
                Class demo · no audio streaming
            </small>

        </div>

    </div>

    <a
        class="play-control"
        href="record_song_view.php"
        aria-label="Record a play"
    >
        ▶
    </a>

    <a
        class="player-right"
        href="view_playlist_songs.php"
    >
        View playlists
    </a>

</footer>

</body>

</html>
