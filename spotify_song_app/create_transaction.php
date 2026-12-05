
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Function: Demo Membership Transaction
// SQL Operations: INSERT and UPDATE
//
// Payment processing is handled by process_subscription.php.
// No real payments are processed.

// Import database connection, session management,
// and subscription helper functions.
require_once __DIR__ . '/db.php';

// Prevent caching of account information.
header('Cache-Control: no-store');

// ==========================================
// REQUIRE USER SIGN-IN
// ==========================================

// Users must sign in before managing subscriptions.
requireUserSignIn();

// ==========================================
// REDIRECT TO SUBSCRIPTION SYSTEM
// ==========================================

// The new subscription system handles:
//
// 1. Free and Premium membership options.
// 2. Simulated payment information.
// 3. Payment form validation.
// 4. Transaction security tokens.
// 5. INSERT into the Transaction table.
// 6. INSERT into the UserTransaction table.
// 7. UPDATE of the user's Subscription_Status.
// 8. Payment confirmation emails.
// 9. Subscription confirmation receipts.
//
// Keeping payment processing in one location
// prevents duplicate transactions and avoids
// bypassing the new checkout process.

// Redirect to the subscription management page.
header('Location: subscription.php', true, 303);

// Stop executing this file.
exit;
