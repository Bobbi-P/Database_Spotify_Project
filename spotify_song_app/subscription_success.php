
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Purpose: Display subscription and simulated payment
// confirmation information to the signed-in user.

// Import database and subscription helper functions.
require_once __DIR__ . '/db.php';

// Require the user to be signed in.
requireUserSignIn();

// Prevent caching of private confirmation information.
header('Cache-Control: no-store');

// ==========================================
// RETRIEVE SUBSCRIPTION CONFIRMATION
// ==========================================

// Retrieve the confirmation created by
// process_subscription.php.
$result = $_SESSION['subscription_result'] ?? null;

// Redirect if no confirmation is available.
if (!is_array($result)) {

    header('Location: subscription.php');
    exit;
}

// Ensure the confirmation belongs to the signed-in user.
if (
    ($result['email'] ?? '') !==
    ($_SESSION['user_email'] ?? '')
) {

    unset($_SESSION['subscription_result']);

    header('Location: subscription.php');
    exit;
}

// Retrieve confirmation information.
$success = ($result['success'] ?? false) === true;

$changed = ($result['changed'] ?? false) === true;

$username = $result['username'] ?? 'User';

$email = $result['email'] ?? '';

$plan = $result['plan'] ?? null;

$amount = $result['amount'] ?? '0.00';

$transactionId = $result['transaction_id'] ?? null;

$emailSent = ($result['email_sent'] ?? false) === true;

$emailStatus = $result['email_status'] ?? 'Not sent';

$confirmationDate = $result['date'] ?? '';

$message = $result['message']
    ?? 'Subscription information is unavailable.';

// Determine the type of subscription confirmation.
$isPremium = $plan === SUBSCRIPTION_PREMIUM;

$isFree = $plan === SUBSCRIPTION_FREE;

// Determine whether a new demo payment was completed.
$paymentCompleted =
    $success
    && $changed
    && $isPremium
    && $transactionId !== null;

// Retrieve the latest membership from MySQL.
$currentSubscription = null;

try {

    $pdo = getDatabaseConnection();

    $currentSubscription = getCurrentSubscription($pdo);

} catch (PDOException $exception) {

    error_log($exception->getMessage());
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Spotify | Subscription Confirmation</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .confirmation-container {
            max-width: 850px;
            width: 100%;
            margin: 0 auto;
            padding: 30px;
            box-sizing: border-box;
        }

        .confirmation-card {
            background: #181818;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 35px;
            color: #fff;
            margin-bottom: 25px;
        }

        .confirmation-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .confirmation-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #1ed760;
            color: #000;
            font-size: 45px;
            font-weight: bold;
            margin: 0 auto 22px;
        }

        .confirmation-icon.failed {
            background: #e65b5b;
            color: #fff;
        }

        .confirmation-header h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .confirmation-header p {
            color: #b3b3b3;
            font-size: 15px;
            line-height: 1.6;
        }

        .confirmation-plan {
            background: #242424;
            border: 1px solid #444;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            margin-bottom: 25px;
        }

        .confirmation-plan.premium {
            border-color: #1ed760;
            background: #183326;
        }

        .confirmation-plan h2 {
            font-size: 30px;
            margin: 12px 0;
        }

        .confirmation-plan.premium h2 {
            color: #1ed760;
        }

        .confirmation-plan p {
            color: #b3b3b3;
            margin: 8px 0;
        }

        .confirmation-badge {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            background: #1ed760;
            color: #000;
            font-size: 12px;
            font-weight: bold;
        }

        .confirmation-details {
            background: #202020;
            border: 1px solid #383838;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .confirmation-details h2 {
            font-size: 21px;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .confirmation-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #383838;
            font-size: 14px;
        }

        .confirmation-row:last-child {
            border-bottom: none;
        }

        .confirmation-row span {
            color: #b3b3b3;
        }

        .confirmation-row strong {
            color: #fff;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .confirmation-row .success-text {
            color: #1ed760;
        }

        .confirmation-row .warning-text {
            color: #f0b85a;
        }

        .confirmation-email {
            background: #20382a;
            border: 1px solid #1ed760;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .confirmation-email h3 {
            color: #1ed760;
            margin-top: 0;
            margin-bottom: 8px;
        }

        .confirmation-email p {
            margin: 6px 0;
            color: #ddd;
            overflow-wrap: anywhere;
        }

        .confirmation-email.warning {
            background: #352c1c;
            border-color: #b88b42;
        }

        .confirmation-email.warning h3 {
            color: #f0b85a;
        }

        .confirmation-notice {
            background: #242424;
            border-radius: 8px;
            padding: 15px;
            color: #b3b3b3;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .confirmation-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .confirmation-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 25px;
            border-radius: 30px;
            background: #1ed760;
            color: #000;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
        }

        .confirmation-button:hover {
            background: #3be477;
        }

        .confirmation-button.secondary {
            background: transparent;
            color: #fff;
            border: 1px solid #777;
        }

        .confirmation-button.secondary:hover {
            border-color: #1ed760;
            color: #1ed760;
        }

        @media (max-width: 700px) {

            .confirmation-container {
                padding: 15px;
            }

            .confirmation-card {
                padding: 20px;
            }

            .confirmation-header h1 {
                font-size: 25px;
            }

            .confirmation-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .confirmation-row strong {
                text-align: left;
            }

            .confirmation-actions {
                flex-direction: column;
            }

        }

    </style>

</head>

<body class="music-app subpage">

<!-- Import the shared navigation menu. -->
<?php require __DIR__ . '/navigation.php'; ?>

<main class="container confirmation-container">

    <!-- Return to subscription management. -->
    <a class="back-link" href="subscription.php">
        ← Back to subscriptions
    </a>

    <section class="confirmation-card">

        <!-- ====================================== -->
        <!-- CONFIRMATION HEADER                    -->
        <!-- ====================================== -->

        <div class="confirmation-header">

            <?php if ($success): ?>

                <div class="confirmation-icon">
                    ✓
                </div>

                <?php if ($paymentCompleted): ?>

                    <h1>Payment Successful!</h1>

                <?php elseif (!$changed): ?>

                    <h1>Subscription Already Active</h1>

                <?php else: ?>

                    <h1>Subscription Updated!</h1>

                <?php endif; ?>

            <?php else: ?>

                <div class="confirmation-icon failed">
                    !
                </div>

                <h1>Subscription Update Failed</h1>

            <?php endif; ?>

            <!-- Display the processing result. -->
            <p>
                <?= h($message) ?>
            </p>

        </div>

        <!-- ====================================== -->
        <!-- SUCCESSFUL SUBSCRIPTION INFORMATION    -->
        <!-- ====================================== -->

        <?php if ($success): ?>

            <div class="confirmation-plan <?= $isPremium ? 'premium' : '' ?>">

                <span class="confirmation-badge">
                    CONFIRMED PLAN
                </span>

                <?php if ($isPremium): ?>

                    <h2>★ Spotify Premium</h2>

                    <p>
                        $<?= h(PREMIUM_PRICE) ?> per month
                        · Simulated subscription
                    </p>

                <?php elseif ($isFree): ?>

                    <h2>Spotify Free</h2>

                    <p>
                        $0.00 per month
                    </p>

                <?php endif; ?>

                <?php if ($currentSubscription !== null): ?>

                    <p>
                        Current membership:
                        <?= h($currentSubscription) ?>
                    </p>

                <?php else: ?>

                    <p>
                        Current membership could not be verified.
                    </p>

                <?php endif; ?>

            </div>

            <!-- ================================== -->
            <!-- ACCOUNT AND TRANSACTION DETAILS    -->
            <!-- ================================== -->

            <div class="confirmation-details">

                <h2>Subscription Details</h2>

                <!-- Display the registered username. -->
                <div class="confirmation-row">

                    <span>Account username</span>

                    <strong>
                        <?= h($username) ?>
                    </strong>

                </div>

                <!-- Display the registered email. -->
                <div class="confirmation-row">

                    <span>Email address</span>

                    <strong>
                        <?= h($email) ?>
                    </strong>

                </div>

                <!-- Display the confirmed subscription. -->
                <div class="confirmation-row">

                    <span>Subscription plan</span>

                    <strong>
                        Spotify <?= h($plan) ?>
                    </strong>

                </div>

                <!-- Display the latest database membership. -->
                <div class="confirmation-row">

                    <span>Current membership</span>

                    <strong class="success-text">

                        <?= h(
                            $currentSubscription
                            ?? 'Unable to verify'
                        ) ?>

                    </strong>

                </div>

                <!-- Display the confirmation date. -->
                <div class="confirmation-row">

                    <span>Confirmation date</span>

                    <strong>
                        <?= h($confirmationDate) ?>
                    </strong>

                </div>

                <!-- Display transaction information
                     only for a new Premium payment. -->
                <?php if ($paymentCompleted): ?>

                    <div class="confirmation-row">

                        <span>Transaction ID</span>

                        <strong>

                            #<?= (int) $transactionId ?>

                        </strong>

                    </div>

                    <div class="confirmation-row">

                        <span>Payment method</span>

                        <strong>
                            Credit/Debit Card (Demo)
                        </strong>

                    </div>

                    <div class="confirmation-row">

                        <span>Payment status</span>

                        <strong class="success-text">
                            ✓ Completed
                        </strong>

                    </div>

                <?php endif; ?>

                <!-- Display the simulated payment amount. -->
                <div class="confirmation-row">

                    <span>Simulated payment</span>

                    <strong>

                        $<?= number_format(
                            (float) $amount,
                            2
                        ) ?>

                    </strong>

                </div>

                <!-- No actual money was charged. -->
                <div class="confirmation-row">

                    <span>Actual amount charged</span>

                    <strong class="success-text">
                        $0.00
                    </strong>

                </div>

                <!-- Display the email delivery status. -->
                <div class="confirmation-row">

                    <span>Confirmation email</span>

                    <strong class="<?= $emailSent ? 'success-text' : ($paymentCompleted ? 'warning-text' : '') ?>">

                        <?= h($emailStatus) ?>

                    </strong>

                </div>

            </div>

            <!-- ================================== -->
            <!-- EMAIL CONFIRMATION                 -->
            <!-- ================================== -->

            <?php if ($paymentCompleted): ?>

                <?php if ($emailSent): ?>

                    <div class="confirmation-email">

                        <h3>
                            ✓ Confirmation Email Sent
                        </h3>

                        <p>
                            Your subscription confirmation
                            was sent to:
                        </p>

                        <p>
                            <strong>
                                <?= h($email) ?>
                            </strong>
                        </p>

                        <p>
                            Check your inbox or spam folder
                            for your Premium confirmation.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="confirmation-email warning">

                        <h3>
                            Confirmation Email Not Sent
                        </h3>

                        <p>
                            Your Premium subscription and
                            simulated payment were successful.
                        </p>

                        <p>
                            However, the confirmation email
                            could not be sent to:
                        </p>

                        <p>
                            <strong>
                                <?= h($email) ?>
                            </strong>
                        </p>

                        <p>
                            Email status:
                            <?= h($emailStatus) ?>
                        </p>

                        <p>
                            Your membership remains active.
                            No additional payment is required.
                        </p>

                    </div>

                <?php endif; ?>

            <?php endif; ?>

            <!-- Display a message for Free membership. -->
            <?php if ($isFree): ?>

                <div class="confirmation-notice">

                    <strong>Spotify Free</strong>

                    <p>
                        You can continue using your music
                        library, searching for songs, and
                        managing your playlists.
                    </p>

                    <p>
                        You can upgrade to Premium at any time
                        using the Subscription tab.
                    </p>

                </div>

            <?php endif; ?>

            <!-- Educational payment disclosure. -->
            <div class="confirmation-notice">

                <strong>Educational Database Demonstration</strong>

                <p>
                    This subscription system was created for
                    the CPS 5740 Spotify Team Database Project.
                </p>

                <p>
                    All payments are simulated. No real money
                    was charged, no recurring billing was
                    activated, and no card numbers, expiration
                    dates, or CVV values were stored.
                </p>

            </div>

        <?php else: ?>

            <!-- ================================== -->
            <!-- UNSUCCESSFUL SUBSCRIPTION UPDATE   -->
            <!-- ================================== -->

            <div class="confirmation-details">

                <h2>Update Unsuccessful</h2>

                <p style="color:#b3b3b3; line-height:1.6;">

                    Your subscription request could not be
                    completed.

                    No real money was charged.

                    Please return to the subscription page
                    and try again.

                </p>

                <?php if ($currentSubscription !== null): ?>

                    <div class="confirmation-row">

                        <span>Current membership</span>

                        <strong>
                            <?= h($currentSubscription) ?>
                        </strong>

                    </div>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <!-- ====================================== -->
        <!-- CONFIRMATION NAVIGATION BUTTONS        -->
        <!-- ====================================== -->

        <div class="confirmation-actions">

            <?php if ($success): ?>

                <!-- Return to the main homepage. -->
                <a
                    class="confirmation-button"
                    href="index.php"
                >
                    Continue to Spotify
                </a>

                <!-- Manage the subscription at any time. -->
                <a
                    class="confirmation-button secondary"
                    href="subscription.php"
                >
                    Manage Subscription
                </a>

            <?php else: ?>

                <!-- Allow the user to try again. -->
                <a
                    class="confirmation-button"
                    href="subscription.php"
                >
                    Try Again
                </a>

                <a
                    class="confirmation-button secondary"
                    href="index.php"
                >
                    Return to Homepage
                </a>

            <?php endif; ?>

        </div>

    </section>

    <p style="color:#777; font-size:12px; text-align:center;">

        Developed by Travis Matos · CPS 5740

    </p>

</main>

<!-- Close the layout opened by navigation.php. -->
</div>

<!-- ========================================== -->
<!-- SPOTIFY PLAYER FOOTER                      -->
<!-- ========================================== -->

<footer class="player">

    <div class="player-track">

        <span class="mini-cover heart">
            ♫
        </span>

        <div>

            <strong>Music Library</strong>

            <small>
                Educational demo · No audio streaming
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
