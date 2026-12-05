
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Purpose: Display a simulated Premium subscription
// payment form for signed-in users.

// Import database and subscription helper functions.
require_once __DIR__ . '/db.php';

// Require the user to sign in before purchasing Premium.
requireUserSignIn();

// Prevent the browser from caching the checkout page.
header('Cache-Control: no-store');

// Initialize variables.
$user = null;
$error = '';

// ==========================================
// RETRIEVE USER ACCOUNT INFORMATION
// ==========================================

try {

    // Establish the database connection.
    $pdo = getDatabaseConnection();

    // Retrieve the currently signed-in user.
    $user = getCurrentUser($pdo);

    // Verify that the user exists.
    if (!$user) {

        throw new RuntimeException(
            'Your account could not be found.'
        );
    }

    // Prevent Premium members from purchasing twice.
    if ($user['Subscription_Status'] === SUBSCRIPTION_PREMIUM) {

        header('Location: subscription.php');
        exit;
    }

} catch (PDOException $exception) {

    // Record technical errors in the server log.
    error_log($exception->getMessage());

    $error = 'Unable to load your account information.';

} catch (RuntimeException $exception) {

    $error = $exception->getMessage();
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Spotify Premium | Payment</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .checkout-container {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
            padding: 30px;
            box-sizing: border-box;
        }

        .checkout-heading {
            margin-bottom: 25px;
        }

        .checkout-heading h1 {
            font-size: 34px;
            margin-bottom: 8px;
        }

        .checkout-heading p {
            color: #b3b3b3;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .checkout-card {
            background: #181818;
            border: 1px solid #333;
            border-radius: 14px;
            padding: 25px;
            color: #fff;
        }

        .checkout-card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 23px;
        }

        .checkout-card label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #fff;
        }

        .checkout-field {
            margin-bottom: 20px;
        }

        .checkout-card input,
        .checkout-card select {
            width: 100%;
            padding: 13px;
            background: #282828;
            border: 1px solid #555;
            border-radius: 7px;
            color: #fff;
            font-size: 15px;
            box-sizing: border-box;
        }

        .checkout-card input:focus,
        .checkout-card select:focus {
            outline: none;
            border-color: #1ed760;
        }

        .checkout-card input[readonly] {
            color: #b3b3b3;
        }

        .checkout-fields-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .demo-notice {
            background: #20382a;
            border: 1px solid #1ed760;
            border-radius: 8px;
            padding: 15px;
            color: #d1f5df;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .demo-notice strong {
            color: #1ed760;
        }

        .premium-label {
            display: inline-block;
            background: #1ed760;
            color: #000;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .checkout-price {
            font-size: 42px;
            font-weight: bold;
            color: #1ed760;
            margin: 15px 0 5px;
        }

        .checkout-period {
            color: #b3b3b3;
            font-size: 14px;
        }

        .checkout-divider {
            border: none;
            border-top: 1px solid #383838;
            margin: 22px 0;
        }

        .checkout-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 15px 0;
            font-size: 14px;
        }

        .checkout-total {
            font-size: 19px;
            font-weight: bold;
        }

        .checkout-features {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .checkout-features li {
            margin: 14px 0;
            font-size: 14px;
            color: #ddd;
        }

        .checkout-check {
            color: #1ed760;
            margin-right: 8px;
        }

        .checkout-button {
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 30px;
            background: #1ed760;
            color: #000;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 20px;
        }

        .checkout-button:hover {
            background: #3be477;
        }

        .checkout-button:disabled {
            background: #555;
            color: #aaa;
            cursor: not-allowed;
        }

        .demo-fill-button {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #777;
            border-radius: 25px;
            background: transparent;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .demo-fill-button:hover {
            border-color: #1ed760;
            color: #1ed760;
        }

        .checkout-cancel {
            display: block;
            text-align: center;
            color: #b3b3b3;
            text-decoration: none;
            margin-top: 18px;
            font-size: 14px;
        }

        .checkout-cancel:hover {
            color: #fff;
        }

        .checkout-error {
            background: #421f1f;
            border: 1px solid #e65b5b;
            color: #ffbaba;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .checkout-email-note {
            color: #b3b3b3;
            font-size: 12px;
            line-height: 1.5;
            margin-top: 7px;
        }

        @media (max-width: 850px) {

            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .checkout-container {
                padding: 15px;
            }

        }

    </style>

</head>

<body class="music-app subpage">

<!-- Import the shared website navigation. -->
<?php require __DIR__ . '/navigation.php'; ?>

<main class="container checkout-container">

    <!-- Return to the subscription selection page. -->
    <a class="back-link" href="subscription.php">
        ← Back to subscriptions
    </a>

    <!-- Checkout page heading. -->
    <div class="checkout-heading">

        <h1>Upgrade to Premium</h1>

        <p>
            Complete your simulated payment to activate
            your Spotify Premium membership.
        </p>

    </div>

    <!-- Display database or account errors. -->
    <?php if ($error): ?>

        <div class="checkout-error">
            <?= h($error) ?>
        </div>

    <?php elseif ($user): ?>

        <div class="checkout-grid">

            <!-- ====================================== -->
            <!-- PAYMENT INFORMATION                    -->
            <!-- ====================================== -->

            <section class="checkout-card">

                <h2>Payment information</h2>

                <!-- Clearly identify the simulated payment. -->
                <div class="demo-notice">

                    <strong>Educational Payment Demo</strong>

                    <br>

                    This is a fictional payment system for
                    the CPS 5740 database project.

                    No real money will be charged.

                    Use fictional card details only.
                    Card information is never sent to
                    the server or stored in the database.

                </div>

                <!-- Display the registered account username. -->
                <div class="checkout-field">

                    <label for="account_name">
                        Account username
                    </label>

                    <input
                        type="text"
                        id="account_name"
                        value="<?= h($user['Username']) ?>"
                        readonly
                    >

                </div>

                <!-- Display the registered account email. -->
                <div class="checkout-field">

                    <label for="account_email">
                        Confirmation email
                    </label>

                    <input
                        type="email"
                        id="account_email"
                        value="<?= h($user['Email']) ?>"
                        readonly
                    >

                    <p class="checkout-email-note">
                        Your payment confirmation will be
                        sent to this registered email address
                        when email delivery is configured.
                    </p>

                </div>

                <hr class="checkout-divider">

                <!-- Automatically populate fictional details. -->
                <button
                    type="button"
                    class="demo-fill-button"
                    id="fill_demo"
                >
                    Use Fictional Payment Details
                </button>

                <!-- Display client-side validation errors. -->
                <div
                    id="payment_error"
                    class="checkout-error"
                    role="alert"
                    hidden
                ></div>

                <!--
                    These fictional card fields are intentionally
                    outside the submitted form.

                    They have no name attributes and are never
                    transmitted to PHP or MySQL.
                -->

                <!-- Fictional 16-digit card number. -->
                <div class="checkout-field">

                    <label for="card_number">
                        Fictional card number
                    </label>

                    <input
                        type="text"
                        id="card_number"
                        placeholder="0000 0000 0000 0000"
                        inputmode="numeric"
                        maxlength="19"
                        autocomplete="off"
                    >

                </div>

                <div class="checkout-fields-row">

                    <!-- Fictional expiration month. -->
                    <div class="checkout-field">

                        <label for="expiration_month">
                            Month
                        </label>

                        <select id="expiration_month">

                            <option value="">MM</option>

                            <?php for ($month = 1; $month <= 12; $month++): ?>

                                <?php
                                $monthValue = sprintf(
                                    '%02d',
                                    $month
                                );
                                ?>

                                <option value="<?= h($monthValue) ?>">
                                    <?= h($monthValue) ?>
                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>

                    <!-- Fictional expiration year. -->
                    <div class="checkout-field">

                        <label for="expiration_year">
                            Year
                        </label>

                        <input
                            type="text"
                            id="expiration_year"
                            placeholder="YYYY"
                            inputmode="numeric"
                            maxlength="4"
                            autocomplete="off"
                        >

                    </div>

                    <!-- Fictional security code. -->
                    <div class="checkout-field">

                        <label for="card_cvv">
                            CVV
                        </label>

                        <input
                            type="text"
                            id="card_cvv"
                            placeholder="000"
                            inputmode="numeric"
                            maxlength="3"
                            autocomplete="off"
                        >

                    </div>

                </div>

                <!-- ====================================== -->
                <!-- SUBSCRIPTION PROCESSING FORM           -->
                <!-- ====================================== -->

                <!--
                    Only the security token, selected plan,
                    and simulated confirmation are submitted.

                    The fictional card details are not submitted.
                -->
                <form
                    id="payment_form"
                    method="post"
                    action="process_subscription.php"
                >

                    <!-- Protect against unauthorized requests. -->
                    <input
                        type="hidden"
                        name="subscription_token"
                        value="<?= h($_SESSION['subscription_token']) ?>"
                    >

                    <!-- Identify the selected membership. -->
                    <input
                        type="hidden"
                        name="plan"
                        value="Premium"
                    >

                    <!-- Confirm the simulated payment. -->
                    <input
                        type="hidden"
                        name="demo_confirmed"
                        id="demo_confirmed"
                        value="0"
                    >

                    <!-- Require acknowledgment of the demo. -->
                    <div style="display:flex; gap:10px; align-items:center;">

                        <input
                            type="checkbox"
                            id="demo_agreement"
                            required
                            style="width:auto;"
                        >

                        <label
                            for="demo_agreement"
                            style="margin:0; font-weight:normal;"
                        >
                            I understand this is a simulated
                            payment and no real money will
                            be charged.
                        </label>

                    </div>

                    <!-- Submit the simulated payment. -->
                    <button
                        type="submit"
                        class="checkout-button"
                        id="payment_button"
                        disabled
                    >
                        Complete Demo Payment —
                        $<?= h(PREMIUM_PRICE) ?>
                    </button>

                    <noscript>

                        <p class="checkout-error">
                            JavaScript is required for this
                            simulated payment form.
                        </p>

                    </noscript>

                </form>

                <!-- Cancel the payment. -->
                <a
                    class="checkout-cancel"
                    href="subscription.php"
                >
                    Cancel and return to subscriptions
                </a>

            </section>

            <!-- ====================================== -->
            <!-- SUBSCRIPTION ORDER SUMMARY             -->
            <!-- ====================================== -->

            <aside class="checkout-card">

                <span class="premium-label">
                    ★ PREMIUM
                </span>

                <h2>Spotify Premium</h2>

                <div class="checkout-price">
                    $<?= h(PREMIUM_PRICE) ?>
                </div>

                <div class="checkout-period">
                    Per month · Simulated membership
                </div>

                <hr class="checkout-divider">

                <!-- Premium demonstration features. -->
                <ul class="checkout-features">

                    <li>
                        <span class="checkout-check">✓</span>
                        Access your music library
                    </li>

                    <li>
                        <span class="checkout-check">✓</span>
                        Search songs and artists
                    </li>

                    <li>
                        <span class="checkout-check">✓</span>
                        Manage your playlists
                    </li>

                    <li>
                        <span class="checkout-check">✓</span>
                        Premium membership status
                    </li>

                    <li>
                        <span class="checkout-check">✓</span>
                        Simulated transaction history
                    </li>

                    <li>
                        <span class="checkout-check">✓</span>
                        Payment confirmation email
                    </li>

                    <li>
                        <span class="checkout-check">✓</span>
                        Switch back to Free at any time
                    </li>

                </ul>

                <hr class="checkout-divider">

                <h2>Order summary</h2>

                <div class="checkout-summary-row">

                    <span>Premium membership</span>

                    <span>
                        $<?= h(PREMIUM_PRICE) ?>
                    </span>

                </div>

                <div class="checkout-summary-row">

                    <span>Demo tax</span>

                    <span>$0.00</span>

                </div>

                <hr class="checkout-divider">

                <div class="checkout-summary-row checkout-total">

                    <span>Simulated total</span>

                    <span>
                        $<?= h(PREMIUM_PRICE) ?>
                    </span>

                </div>

                <div class="checkout-summary-row">

                    <span>Actual amount charged</span>

                    <strong style="color:#1ed760;">
                        $0.00
                    </strong>

                </div>

                <p class="checkout-email-note">
                    This subscription is for an educational
                    database demonstration. There are no real
                    charges or recurring payments.
                </p>

            </aside>

        </div>

    <?php endif; ?>

    <p style="color:#777; margin-top:25px; font-size:12px;">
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

<!-- ========================================== -->
<!-- SIMULATED PAYMENT VALIDATION               -->
<!-- ========================================== -->

<?php if ($user && !$error): ?>

<script>

    // Retrieve the fictional payment input fields.
    const cardNumber =
        document.getElementById('card_number');

    const expirationMonth =
        document.getElementById('expiration_month');

    const expirationYear =
        document.getElementById('expiration_year');

    const cardCVV =
        document.getElementById('card_cvv');

    const paymentForm =
        document.getElementById('payment_form');

    const paymentError =
        document.getElementById('payment_error');

    const paymentButton =
        document.getElementById('payment_button');

    const demoAgreement =
        document.getElementById('demo_agreement');

    const demoConfirmed =
        document.getElementById('demo_confirmed');

    // Enable payment after JavaScript has loaded.
    paymentButton.disabled = false;

    // ==========================================
    // FORMAT THE FICTIONAL CARD NUMBER
    // ==========================================

    cardNumber.addEventListener('input', function () {

        // Remove non-numeric characters.
        let digits = this.value.replace(/\D/g, '');

        // Limit the card number to 16 digits.
        digits = digits.substring(0, 16);

        // Separate digits into groups of four.
        this.value = digits.replace(
            /(.{4})/g,
            '$1 '
        ).trim();

    });

    // Allow only numbers in the expiration year.
    expirationYear.addEventListener('input', function () {

        this.value = this.value
            .replace(/\D/g, '')
            .substring(0, 4);

    });

    // Allow only three numbers in the fictional CVV.
    cardCVV.addEventListener('input', function () {

        this.value = this.value
            .replace(/\D/g, '')
            .substring(0, 3);

    });

    // ==========================================
    // AUTOMATICALLY FILL FICTIONAL DETAILS
    // ==========================================

    document.getElementById('fill_demo')
        .addEventListener('click', function () {

            // Intentionally fictional payment information.
            cardNumber.value = '0000 0000 0000 0000';

            expirationMonth.value = '12';

            expirationYear.value = '2030';

            cardCVV.value = '000';

            paymentError.hidden = true;

        });

    // Display a validation error.
    function showPaymentError(message) {

        paymentError.textContent = message;

        paymentError.hidden = false;

    }

    // ==========================================
    // VALIDATE THE SIMULATED PAYMENT
    // ==========================================

    paymentForm.addEventListener('submit', function (event) {

        paymentError.hidden = true;

        demoConfirmed.value = '0';

        // Remove spaces from the fictional card number.
        const number = cardNumber.value.replace(/\s/g, '');

        const month = expirationMonth.value;

        const year = expirationYear.value;

        const cvv = cardCVV.value;

        // Verify that the fictional number has 16 digits.
        if (!/^\d{16}$/.test(number)) {

            event.preventDefault();

            showPaymentError(
                'Please enter a fictional 16-digit card number.'
            );

            cardNumber.focus();

            return;
        }

        // Verify the expiration month format.
        if (!/^(0[1-9]|1[0-2])$/.test(month)) {

            event.preventDefault();

            showPaymentError(
                'Please select an expiration month.'
            );

            expirationMonth.focus();

            return;
        }

        // Verify that the fictional year contains four digits.
        if (!/^\d{4}$/.test(year)) {

            event.preventDefault();

            showPaymentError(
                'Please enter a four-digit expiration year.'
            );

            expirationYear.focus();

            return;
        }

        // Verify that the fictional CVV contains three digits.
        if (!/^\d{3}$/.test(cvv)) {

            event.preventDefault();

            showPaymentError(
                'Please enter a fictional three-digit CVV.'
            );

            cardCVV.focus();

            return;
        }

        // Verify that the user understands this is a demo.
        if (!demoAgreement.checked) {

            event.preventDefault();

            showPaymentError(
                'Please acknowledge the simulated payment.'
            );

            return;
        }

        // ==========================================
        // APPROVE THE SIMULATED PAYMENT
        // ==========================================

        // No real card verification is performed.
        // Any correctly formatted fictional details
        // are accepted for this educational project.

        demoConfirmed.value = '1';

        // Clear fictional card information before submission.
        cardNumber.value = '';

        expirationMonth.value = '';

        expirationYear.value = '';

        cardCVV.value = '';

        // Prevent repeated button clicks.
        paymentButton.disabled = true;

        paymentButton.textContent =
            'Processing Demo Payment...';

        // Submit only the plan, security token,
        // and simulated payment confirmation.

    });

</script>

<?php endif; ?>

</body>

</html>
