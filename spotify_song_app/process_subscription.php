
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Purpose: Process subscription changes, approve simulated
// payments, record transactions, and update user memberships.

// Import database and subscription helper functions.
require_once __DIR__ . '/db.php';

// Require the user to be signed in.
requireUserSignIn();

// Prevent caching of subscription processing requests.
header('Cache-Control: no-store');

// ==========================================
// VALIDATE THE REQUEST
// ==========================================

// Only accept POST requests because this file
// modifies information in the database.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: subscription.php');
    exit;
}

// Retrieve the submitted security token.
$token = $_POST['subscription_token'] ?? '';

// Validate the subscription security token.
if (!validateSubscriptionToken($token)) {

    http_response_code(403);

    exit(
        'Invalid security token. Please return to '
        . 'the subscription page and try again.'
    );
}

// Retrieve the selected subscription plan.
$selectedPlan = $_POST['plan'] ?? '';

// Verify that the selected plan is supported.
if (
    !is_string($selectedPlan)
    || !in_array(
        $selectedPlan,
        [SUBSCRIPTION_FREE, SUBSCRIPTION_PREMIUM],
        true
    )
) {

    http_response_code(400);

    exit('Invalid subscription plan.');
}

// ==========================================
// VALIDATE SIMULATED PAYMENT
// ==========================================

// Premium requires confirmation from the demo checkout.
// Free does not require payment.
if ($selectedPlan === SUBSCRIPTION_PREMIUM) {

    $demoConfirmed = $_POST['demo_confirmed'] ?? '';

    if ($demoConfirmed !== '1') {

        header('Location: subscription_payment.php');
        exit;
    }
}

// Initialize processing variables.
$pdo = null;

$user = null;

$transactionId = null;

$amount = '0.00';

$emailSent = false;

$emailStatus = 'Not required';

$subscriptionChanged = false;

$message = '';

// Remove any previous subscription confirmation.
unset($_SESSION['subscription_result']);

// ==========================================
// CONNECT TO THE DATABASE
// ==========================================

try {

    // Establish the MySQL database connection.
    $pdo = getDatabaseConnection();

    // Retrieve the currently signed-in user's account.
    $user = getCurrentUser($pdo);

    // Verify that the account exists.
    if (!$user) {

        throw new RuntimeException(
            'Your account could not be found.'
        );
    }

    // Retrieve the user's registered email and username.
    $userEmail = $user['Email'];

    $username = $user['Username'];

    // ==========================================
    // START DATABASE TRANSACTION
    // ==========================================

    // All database changes must succeed together.
    // If an operation fails, the changes are rolled back.
    $pdo->beginTransaction();

    // Lock the user's record to prevent simultaneous
    // requests from creating duplicate Premium purchases.
    $lockStatement = $pdo->prepare(
        'SELECT Subscription_Status
         FROM `User`
         WHERE Email = :email
         FOR UPDATE'
    );

    $lockStatement->execute([
        'email' => $userEmail
    ]);

    $lockedUser = $lockStatement->fetch();

    $lockStatement->closeCursor();

    // Verify that the user still exists.
    if (!$lockedUser) {

        throw new RuntimeException(
            'The user account no longer exists.'
        );
    }

    // Retrieve the current membership from MySQL.
    $currentPlan = $lockedUser['Subscription_Status'];

    // ==========================================
    // PREVENT DUPLICATE SUBSCRIPTION PURCHASES
    // ==========================================

    if ($currentPlan === $selectedPlan) {

        // No database changes are necessary.
        $pdo->commit();

        // Synchronize the current session.
        $_SESSION['subscription_status'] = $currentPlan;

        // Refresh the subscription security token.
        refreshSubscriptionToken();

        // Save the confirmation information.
        $_SESSION['subscription_result'] = [

            'success' => true,

            'changed' => false,

            'username' => $username,

            'email' => $userEmail,

            'plan' => $currentPlan,

            'amount' => '0.00',

            'transaction_id' => null,

            'email_sent' => false,

            'email_status' => 'Not required',

            'date' => date('Y-m-d H:i:s'),

            'message' =>
                'You already have this subscription plan.'

        ];

        // Redirect without recording another payment.
        header(
            'Location: subscription_success.php',
            true,
            303
        );

        exit;
    }

    // ==========================================
    // PROCESS FREE SUBSCRIPTION
    // ==========================================

    if ($selectedPlan === SUBSCRIPTION_FREE) {

        // Update the user's membership to Free.
        $updateStatement = $pdo->prepare(
            'UPDATE `User`
             SET Subscription_Status = :subscription
             WHERE Email = :email'
        );

        $updateStatement->execute([

            'subscription' => SUBSCRIPTION_FREE,

            'email' => $userEmail

        ]);

        // Free subscriptions do not require transactions.
        $amount = '0.00';

        $transactionId = null;

        $subscriptionChanged = true;

        $message =
            'Your subscription has successfully '
            . 'been changed to Spotify Free.';

    }

    // ==========================================
    // PROCESS PREMIUM SUBSCRIPTION
    // ==========================================

    elseif ($selectedPlan === SUBSCRIPTION_PREMIUM) {

        // Retrieve the Premium price from db.php.
        // Never trust a price submitted by the browser.
        $amount = PREMIUM_PRICE;

        // This is a fictional payment method.
        $paymentMethod = 'Credit/Debit Card (Demo)';

        // All properly submitted demo payments are approved.
        $paymentStatus = 'Completed';

        // ======================================
        // INSERT THE SIMULATED TRANSACTION
        // ======================================

        $transactionStatement = $pdo->prepare(
            'INSERT INTO `Transaction`
                (
                    Amount,
                    Method,
                    Status,
                    TxnDate
                )
             VALUES
                (
                    :amount,
                    :method,
                    :status,
                    CURRENT_TIMESTAMP
                )'
        );

        $transactionStatement->execute([

            'amount' => $amount,

            'method' => $paymentMethod,

            'status' => $paymentStatus

        ]);

        // Retrieve the newly generated transaction ID.
        $transactionId = (int) $pdo->lastInsertId();

        // Verify that the transaction was created.
        if ($transactionId <= 0) {

            throw new RuntimeException(
                'Unable to create the simulated transaction.'
            );
        }

        // ======================================
        // CONNECT THE TRANSACTION TO THE USER
        // ======================================

        // UserTransaction connects the registered
        // user account to the simulated transaction.
        $userTransactionStatement = $pdo->prepare(
            'INSERT INTO UserTransaction
                (
                    TxnID,
                    UserEmail
                )
             VALUES
                (
                    :transaction_id,
                    :email
                )'
        );

        $userTransactionStatement->execute([

            'transaction_id' => $transactionId,

            'email' => $userEmail

        ]);

        // ======================================
        // UPDATE THE USER'S MEMBERSHIP
        // ======================================

        $updateStatement = $pdo->prepare(
            'UPDATE `User`
             SET Subscription_Status = :subscription
             WHERE Email = :email'
        );

        $updateStatement->execute([

            'subscription' => SUBSCRIPTION_PREMIUM,

            'email' => $userEmail

        ]);

        // Verify that the membership was updated.
        if ($updateStatement->rowCount() !== 1) {

            throw new RuntimeException(
                'Unable to update your subscription.'
            );
        }

        $subscriptionChanged = true;

        $message =
            'Your simulated payment was successful. '
            . 'Welcome to Spotify Premium!';

    }

    // ==========================================
    // COMMIT DATABASE CHANGES
    // ==========================================

    // Save the transaction and membership changes.
    $pdo->commit();

} catch (Throwable $exception) {

    // Undo incomplete database changes.
    if ($pdo instanceof PDO && $pdo->inTransaction()) {

        $pdo->rollBack();

    }

    // Record technical information in the server log.
    error_log(
        'Subscription processing error: '
        . $exception->getMessage()
    );

    // Refresh the security token.
    refreshSubscriptionToken();

    // Save a safe error message for the confirmation page.
    $_SESSION['subscription_result'] = [

        'success' => false,

        'changed' => false,

        'username' => $_SESSION['username'] ?? 'User',

        'email' => $_SESSION['user_email'] ?? '',

        'plan' => null,

        'amount' => '0.00',

        'transaction_id' => null,

        'email_sent' => false,

        'email_status' => 'Not sent',

        'date' => date('Y-m-d H:i:s'),

        'message' =>
            'Your subscription could not be updated. '
            . 'Please try again.'

    ];

    // Redirect to the confirmation page.
    header(
        'Location: subscription_success.php',
        true,
        303
    );

    exit;
}

// ==========================================
// UPDATE SESSION INFORMATION
// ==========================================

// Synchronize the session with the updated database.
$_SESSION['subscription_status'] = $selectedPlan;

// Generate a new security token to prevent reuse.
refreshSubscriptionToken();

// Record the subscription confirmation date.
$confirmationDate = date('Y-m-d H:i:s');

// ==========================================
// SEND PREMIUM CONFIRMATION EMAIL
// ==========================================

// Email confirmation is only required when
// a new Premium subscription is purchased.
if (
    $selectedPlan === SUBSCRIPTION_PREMIUM
    && $subscriptionChanged
    && $transactionId !== null
) {

    $emailStatus = 'Not sent';

    try {

        // Locate the subscription email helper.
        $emailFile =
            __DIR__ . '/send_subscription_email.php';

        // Verify that the email helper exists.
        if (is_file($emailFile)) {

            require_once $emailFile;

            // Verify that the email function is available.
            if (
                function_exists(
                    'sendSubscriptionEmail'
                )
            ) {

                // Send confirmation to the registered email.
                $emailSent = sendSubscriptionEmail(

                    $userEmail,

                    $username,

                    $selectedPlan,

                    $amount,

                    $transactionId,

                    $confirmationDate

                );

                if ($emailSent) {

                    $emailStatus = 'Sent successfully';

                } else {

                    $emailStatus =
                        'Email delivery unsuccessful';

                }

            } else {

                $emailStatus =
                    'Email service not configured';

            }

        } else {

            $emailStatus =
                'Email service not configured';

        }

    } catch (Throwable $exception) {

        // Record email delivery errors.
        error_log(
            'Subscription email error: '
            . $exception->getMessage()
        );

        $emailSent = false;

        $emailStatus =
            'Email delivery unsuccessful';

    }

    // The subscription remains active even if
    // the confirmation email could not be sent.
}

// ==========================================
// SAVE SUBSCRIPTION CONFIRMATION
// ==========================================

// Store the confirmation information in the session.
// No fictional card numbers, expiration dates,
// or CVV values are stored or processed here.
$_SESSION['subscription_result'] = [

    'success' => true,

    'changed' => $subscriptionChanged,

    'username' => $username,

    'email' => $userEmail,

    'plan' => $selectedPlan,

    'amount' => $amount,

    'transaction_id' => $transactionId,

    'email_sent' => $emailSent,

    'email_status' => $emailStatus,

    'date' => $confirmationDate,

    'message' => $message

];

// Save the updated session before redirecting.
session_write_close();

// ==========================================
// REDIRECT TO CONFIRMATION PAGE
// ==========================================

// A 303 redirect prevents refreshing the confirmation
// page from submitting another payment request.
header(
    'Location: subscription_success.php',
    true,
    303
);

exit;
