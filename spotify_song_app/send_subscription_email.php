
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Purpose: Send subscription confirmation emails
// after successful simulated Premium payments.

use PHPMailer\PHPMailer\PHPMailer;

// ==========================================
// SEND SUBSCRIPTION CONFIRMATION EMAIL
// ==========================================

function sendSubscriptionEmail(
    string $email,
    string $username,
    string $plan,
    string $amount,
    int $transactionId,
    string $confirmationDate
): bool {

    // Verify that the recipient email is valid.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        error_log('Invalid subscription email address.');

        return false;
    }

    // ==========================================
    // LOAD PHPMAILER
    // ==========================================

    $autoloadFile = __DIR__ . '/vendor/autoload.php';

    // Verify that PHPMailer has been installed.
    if (!is_file($autoloadFile)) {

        error_log(
            'PHPMailer is not installed. '
            . 'Run composer require phpmailer/phpmailer.'
        );

        return false;
    }

    require_once $autoloadFile;

    // ==========================================
    // RETRIEVE EMAIL CONFIGURATION
    // ==========================================

    // Email credentials are stored in environment
    // variables instead of being committed to GitHub.

    $smtpHost = getenv('SMTP_HOST') ?: 'smtp.gmail.com';

    $smtpPort = (int) (getenv('SMTP_PORT') ?: 587);

    $smtpUsername = getenv('SMTP_USERNAME') ?: '';

    $smtpPassword = getenv('SMTP_PASSWORD') ?: '';

    $senderEmail = getenv('SMTP_FROM_EMAIL')
        ?: $smtpUsername;

    $senderName = 'Spotify Student Project';

    // Verify that email credentials are configured.
    if (
        empty($smtpUsername)
        || empty($smtpPassword)
        || empty($senderEmail)
    ) {

        error_log(
            'SMTP email credentials are not configured.'
        );

        return false;
    }

    try {

        // Create a new PHPMailer instance.
        $mail = new PHPMailer(true);

        // ==========================================
        // CONFIGURE SMTP EMAIL DELIVERY
        // ==========================================

        $mail->isSMTP();

        $mail->Host = $smtpHost;

        $mail->SMTPAuth = true;

        $mail->Username = $smtpUsername;

        $mail->Password = $smtpPassword;

        // Use encrypted SMTP connections.
        $mail->SMTPSecure = $smtpPort === 465
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = $smtpPort;

        // Set the connection timeout.
        $mail->Timeout = 15;

        // Disable SMTP debugging.
        $mail->SMTPDebug = 0;

        // Support special characters.
        $mail->CharSet = 'UTF-8';

        // ==========================================
        // CONFIGURE SENDER AND RECIPIENT
        // ==========================================

        // Email address used to send the confirmation.
        $mail->setFrom(
            $senderEmail,
            $senderName
        );

        // Send to the user's registered account email.
        $mail->addAddress(
            $email,
            $username
        );

        // ==========================================
        // PREPARE SAFE EMAIL CONTENT
        // ==========================================

        $safeUsername = htmlspecialchars(
            $username,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $safeEmail = htmlspecialchars(
            $email,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $safePlan = htmlspecialchars(
            $plan,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $safeDate = htmlspecialchars(
            $confirmationDate,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $formattedAmount = number_format(
            (float) $amount,
            2
        );

        // ==========================================
        // EMAIL SUBJECT
        // ==========================================

        $mail->isHTML(true);

        $mail->Subject =
            'Spotify Student Project - Premium Confirmation';

        // ==========================================
        // HTML EMAIL DESIGN
        // ==========================================

        $mail->Body = <<<HTML

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Subscription Confirmation</title>
</head>

<body style="
    margin:0;
    padding:25px;
    background-color:#121212;
    font-family:Arial,sans-serif;
    color:#ffffff;
">

    <div style="
        max-width:600px;
        margin:0 auto;
        background-color:#181818;
        border-radius:15px;
        overflow:hidden;
        border:1px solid #333333;
    ">

        <!-- Email header. -->
        <div style="
            background-color:#1ed760;
            color:#000000;
            padding:25px;
            text-align:center;
        ">

            <h1 style="margin:0;">
                Spotify
            </h1>

            <p style="margin:8px 0 0;">
                CPS 5740 Student Project
            </p>

        </div>

        <!-- Main email content. -->
        <div style="padding:30px;">

            <div style="text-align:center;">

                <div style="
                    font-size:50px;
                    color:#1ed760;
                ">
                    &#10004;
                </div>

                <h1 style="color:#1ed760;">
                    Payment Successful!
                </h1>

                <h2>
                    Welcome to Spotify Premium
                </h2>

            </div>

            <p>
                Hello {$safeUsername},
            </p>

            <p style="line-height:1.7;">

                Your simulated payment was successful.

                Your account has been upgraded to
                Spotify Premium.

            </p>

            <!-- Subscription details. -->
            <div style="
                background-color:#242424;
                padding:20px;
                border-radius:10px;
                margin:25px 0;
            ">

                <h2 style="
                    color:#1ed760;
                    margin-top:0;
                ">
                    Subscription Details
                </h2>

                <table style="
                    width:100%;
                    border-collapse:collapse;
                    color:#ffffff;
                    font-size:14px;
                ">

                    <tr>
                        <td style="padding:12px 0;">
                            Username
                        </td>

                        <td style="text-align:right;">
                            {$safeUsername}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Email
                        </td>

                        <td style="text-align:right;">
                            {$safeEmail}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Subscription
                        </td>

                        <td style="
                            text-align:right;
                            color:#1ed760;
                        ">
                            {$safePlan}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Transaction ID
                        </td>

                        <td style="text-align:right;">
                            #{$transactionId}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Payment Date
                        </td>

                        <td style="text-align:right;">
                            {$safeDate}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Payment Method
                        </td>

                        <td style="text-align:right;">
                            Credit/Debit Card (Demo)
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Payment Status
                        </td>

                        <td style="
                            text-align:right;
                            color:#1ed760;
                        ">
                            Completed
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Simulated Payment
                        </td>

                        <td style="text-align:right;">
                            &#36;{$formattedAmount}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 0;">
                            Actual Amount Charged
                        </td>

                        <td style="
                            text-align:right;
                            color:#1ed760;
                            font-weight:bold;
                        ">
                            &#36;0.00
                        </td>
                    </tr>

                </table>

            </div>

            <!-- Premium membership confirmation. -->
            <div style="
                background-color:#20382a;
                border:1px solid #1ed760;
                border-radius:10px;
                padding:20px;
                margin-bottom:25px;
                text-align:center;
            ">

                <h2 style="
                    color:#1ed760;
                    margin-top:0;
                ">
                    Premium Membership Activated
                </h2>

                <p>
                    Your Premium membership is now active.
                </p>

                <p>
                    You can manage your membership at any
                    time using the Subscription tab.
                </p>

            </div>

            <!-- Educational payment disclosure. -->
            <div style="
                background-color:#242424;
                border-radius:8px;
                padding:15px;
                font-size:13px;
                color:#b3b3b3;
                line-height:1.7;
            ">

                <strong>
                    Important: Educational Demonstration
                </strong>

                <p>

                    This email was generated by a student
                    database project.

                    No real money was charged.

                    No recurring billing was activated.

                    No credit card information was stored.

                    This project is not affiliated with
                    the official Spotify service.

                </p>

            </div>

            <p style="margin-top:25px;">
                Thank you for using our music database!
            </p>

            <p>
                Spotify Student Project Team
            </p>

        </div>

        <!-- Email footer. -->
        <div style="
            background-color:#101010;
            padding:20px;
            text-align:center;
            color:#888888;
            font-size:12px;
        ">

            <p>
                Kean University
            </p>

            <p>
                CPS 5740 - Database Management Systems
            </p>

            <p>
                Subscription System Developed by Travis Matos
            </p>

        </div>

    </div>

</body>

</html>

HTML;

        // ==========================================
        // PLAIN TEXT EMAIL VERSION
        // ==========================================

        // Used when the recipient's email application
        // does not support HTML messages.

        $mail->AltBody =

            "Spotify Student Project\n\n"

            . "Payment Successful!\n\n"

            . "Hello {$username},\n\n"

            . "Your simulated Premium payment was successful.\n\n"

            . "Subscription Details:\n"

            . "Username: {$username}\n"

            . "Email: {$email}\n"

            . "Subscription: {$plan}\n"

            . "Transaction ID: #{$transactionId}\n"

            . "Payment Date: {$confirmationDate}\n"

            . "Payment Method: Credit/Debit Card (Demo)\n"

            . "Payment Status: Completed\n"

            . "Simulated Payment: \$" . $formattedAmount . "\n"

            . "Actual Amount Charged: \$0.00\n\n"

            . "Your Premium membership is now active.\n\n"

            . "No real money was charged.\n"

            . "No recurring billing was activated.\n"

            . "No credit card information was stored.\n\n"

            . "Educational demonstration only.\n"

            . "Not affiliated with the official Spotify service.\n\n"

            . "Kean University\n"

            . "CPS 5740 Database Project\n"

            . "Developed by Travis Matos";

        // ==========================================
        // SEND THE CONFIRMATION EMAIL
        // ==========================================

        $mail->send();

        // Return success to process_subscription.php.
        return true;

    } catch (Throwable $exception) {

        // Record email errors without exposing
        // SMTP credentials to website users.

        error_log(
            'Subscription email delivery failed.'
        );

        // Email failure does not cancel the subscription.
        return false;
    }
}
