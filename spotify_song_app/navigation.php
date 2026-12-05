
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer: Travis Matos
// Purpose: Display the shared navigation menu,
// manage account navigation, and display subscriptions.

// Import the database connection, session management,
// security tokens, and HTML helper functions.
require_once __DIR__ . '/db.php';

// Check whether the user is currently signed in.
$isSignedIn = isUserSignedIn();

// Initialize the current subscription.
$navigationSubscription = null;

// ==========================================
// RETRIEVE CURRENT SUBSCRIPTION
// ==========================================

// Retrieve the signed-in user's membership from MySQL.
// This ensures the displayed membership stays updated
// after upgrading to Premium or switching to Free.
if ($isSignedIn) {

    try {

        // Connect to the database.
        $navigationPdo = getDatabaseConnection();

        // Retrieve the current subscription.
        $navigationSubscription =
            getCurrentSubscription($navigationPdo);

    } catch (PDOException $exception) {

        // Record database errors in the server log.
        error_log($exception->getMessage());

        // Do not interrupt the navigation menu
        // if the subscription cannot be retrieved.
        $navigationSubscription = null;
    }
}

// Determine whether the Subscription page is active.
$navigationPage = basename($_SERVER['SCRIPT_NAME'] ?? '');

$subscriptionPageActive = in_array(
    $navigationPage,
    [
        'subscription.php',
        'subscription_payment.php',
        'subscription_success.php'
    ],
    true
);
?>

<!-- Shared navigation menu used throughout the website. -->

<!-- Subscription navigation styling. -->
<style>

    .nav-subscription {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border: 1px solid #727272;
        border-radius: 25px;
        color: #ffffff;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        white-space: nowrap;
        transition: 0.2s;
    }

    .nav-subscription:hover {
        border-color: #1ed760;
        color: #1ed760;
    }

    .nav-subscription.active {
        background: #1ed760;
        color: #000000;
        border-color: #1ed760;
    }

    .nav-membership {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
    }

    .nav-membership.free {
        background: #333333;
        color: #ffffff;
        border: 1px solid #555555;
    }

    .nav-membership.premium {
        background: #1ed760;
        color: #000000;
    }

    .subscription-library-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .subscription-library-item.active {
        background: #282828;
        color: #1ed760;
        border-radius: 8px;
    }

    .subscription-library-item:hover {
        color: #1ed760;
    }

</style>

<!-- Top navigation bar. -->
<header class="app-top">

    <!-- Spotify logo and homepage link. -->
    <a class="brand" href="index.php">
        ◉ Spotify
        <small>student project</small>
    </a>

    <!-- Home, search, and subscription navigation. -->
    <nav>

        <!-- Return to the homepage. -->
        <a class="home-link"
           href="index.php"
           aria-label="Home">
            ⌂
        </a>

        <!-- Function 2.1: Search for songs. -->
        <a class="search-link" href="search_songs.php">
            ⌕ &nbsp; Search music
        </a>

        <!-- ========================================== -->
        <!-- PERMANENT SUBSCRIPTION BUTTON -->
        <!-- ========================================== -->

        <!--
            This button is always visible.

            Free users can upgrade to Premium.
            Premium users can view or change their plan.
            Signed-out users will be redirected to Sign In.
        -->
        <a
            class="nav-subscription <?= $subscriptionPageActive ? 'active' : '' ?>"
            href="subscription.php"
            <?= $navigationPage === 'subscription.php' ? 'aria-current="page"' : '' ?>
        >
            ★ Subscription
        </a>

    </nav>

    <!-- Account and library management buttons. -->
    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">

        <!-- ========================================== -->
        <!-- USER AUTHENTICATION NAVIGATION -->
        <!-- ========================================== -->

        <!-- Check whether the user is signed in. -->
        <?php if ($isSignedIn): ?>

            <!-- Display the signed-in user's name. -->
            <span class="account">

                Welcome, <?= h(
                    $_SESSION['display_name']
                    ?? $_SESSION['username']
                    ?? 'User'
                ) ?>

            </span>

            <!-- ====================================== -->
            <!-- CURRENT MEMBERSHIP STATUS -->
            <!-- ====================================== -->

            <!-- Display Premium membership. -->
            <?php if (
                $navigationSubscription === SUBSCRIPTION_PREMIUM
            ): ?>

                <a
                    class="nav-membership premium"
                    href="subscription.php"
                    style="text-decoration:none;"
                >
                    ★ Premium
                </a>

            <!-- Display Free membership. -->
            <?php elseif (
                $navigationSubscription === SUBSCRIPTION_FREE
            ): ?>

                <a
                    class="nav-membership free"
                    href="subscription.php"
                    style="text-decoration:none;"
                >
                    Free Member
                </a>

            <?php endif; ?>

            <!--
                Sign-out form.
                POST is used because signing out changes
                the user's active session.
            -->
            <form
                method="post"
                action="sign_out.php"
                style="margin:0;"
            >

                <!-- Protect against unauthorized sign-out. -->
                <input
                    type="hidden"
                    name="logout_token"
                    value="<?= h($_SESSION['logout_token']) ?>"
                >

                <!-- Sign the current user out. -->
                <button
                    class="green-button"
                    type="submit"
                    style="cursor:pointer; border:none;"
                >
                    Sign Out
                </button>

            </form>

        <?php else: ?>

            <!-- Sign in using an existing account. -->
            <a class="account" href="sign_in.php">
                Sign In
            </a>

            <!-- Function 2.3: Create a new account. -->
            <a
                class="green-button"
                href="create_user_account.php"
            >
                Create Account
            </a>

        <?php endif; ?>

        <!-- Link to the database management section. -->
        <a class="account" href="index.php#manage">
            Manage library
        </a>

    </div>

</header>

<!-- Main application layout. -->
<div class="app-layout">

    <!-- Library sidebar. -->
    <aside class="library">

        <h2>Your Library</h2>

        <!-- View existing playlists. -->
        <a class="library-item" href="view_playlist_songs.php">
            ♫ &nbsp; Playlists
        </a>

        <!-- View favorite music genres. -->
        <a
            class="library-item"
            href="get_user_favorite_genres.php"
        >
            ♥ &nbsp; Favorite genres
        </a>

        <!-- Add songs to a playlist. -->
        <a
            class="library-item"
            href="add_song_to_playlist.php"
        >
            ＋ &nbsp; Add to playlist
        </a>

        <!-- Function 2.1: Search songs using SELECT. -->
        <a class="library-item" href="search_songs.php">
            ⌕ &nbsp; Search songs
        </a>

        <!-- Function 2.2: Record a song view using UPDATE. -->
        <a
            class="library-item"
            href="record_song_view.php"
        >
            ▶ &nbsp; Record a play
        </a>

        <!-- ========================================== -->
        <!-- SUBSCRIPTION SIDEBAR NAVIGATION -->
        <!-- ========================================== -->

        <!--
            Allow users to manage their subscription.

            This link remains available regardless of
            whether the current membership is Free or Premium.
        -->
        <a
            class="library-item subscription-library-item <?= $subscriptionPageActive ? 'active' : '' ?>"
            href="subscription.php"
            <?= $navigationPage === 'subscription.php' ? 'aria-current="page"' : '' ?>
        >

            <span>
                ★ &nbsp; Subscription
            </span>

            <!-- Show the user's current membership. -->
            <?php if (
                $navigationSubscription === SUBSCRIPTION_PREMIUM
            ): ?>

                <span class="nav-membership premium">
                    Premium
                </span>

            <?php elseif (
                $navigationSubscription === SUBSCRIPTION_FREE
            ): ?>

                <span class="nav-membership free">
                    Free
                </span>

            <?php endif; ?>

        </a>

        <!-- ========================================== -->
        <!-- ACCOUNT SIDEBAR NAVIGATION -->
        <!-- ========================================== -->

        <!-- Display account options for signed-out users. -->
        <?php if (!$isSignedIn): ?>

            <!-- Allow existing users to sign in. -->
            <a class="library-item" href="sign_in.php">
                ↪ &nbsp; Sign In
            </a>

            <!-- Function 2.3: Register a user using INSERT. -->
            <a
                class="library-item"
                href="create_user_account.php"
            >
                ＋ &nbsp; Create Account
            </a>

        <?php else: ?>

            <!-- Display the currently signed-in account. -->
            <div class="library-item">

                ♙ &nbsp; <?= h(
                    $_SESSION['username'] ?? 'User'
                ) ?>

            </div>

        <?php endif; ?>

        <!-- Access the music management section. -->
        <a class="library-item" href="index.php#manage">
            ⚙ &nbsp; Manage music
        </a>

        <!-- Sidebar footer. -->
        <div class="library-bottom">

            <small>
                CPS 5740 · Educational demo
            </small>

        </div>

    </aside>

<!-- The app-layout div is closed by the importing page. -->
