
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer 2: Travis Matos
// Purpose: Display the homepage, manage account navigation,
// subscriptions, and access the team's database functions.

require_once __DIR__ . '/db.php';

// Check whether the current user is signed in.
$isSignedIn = isUserSignedIn();

// Initialize the current subscription.
$currentSubscription = null;

// Arrays used to store database information.
$songs = [];
$playlists = [];
$genres = [];

// Store database error messages.
$error = '';

// ==========================================
// RETRIEVE DATABASE INFORMATION
// ==========================================

try {

    // Establish a connection to MySQL.
    $pdo = getDatabaseConnection();

    // Retrieve the signed-in user's current subscription.
    if ($isSignedIn) {
        $currentSubscription = getCurrentSubscription($pdo);
    }

    // Retrieve the 12 most popular songs.
    $songs = $pdo->query(
        'SELECT
            s.SongID,
            s.Title,
            s.AlbumName,
            s.Duration,
            s.NumberOfViews,
            a.ArtistName
        FROM Song s
        LEFT JOIN OwnsSong o
            ON o.SongID = s.SongID
        LEFT JOIN Artist a
            ON a.ArtistID = o.ArtistID
        ORDER BY s.NumberOfViews DESC, s.SongID
        LIMIT 12'
    )->fetchAll();

    // Retrieve playlists and their total number of songs.
    $playlistQuery = $pdo->prepare("SELECT p.PlaylistID,p.Title,COUNT(ps.SongID) AS SongCount FROM Playlist p LEFT JOIN CreatesPlaylist c ON c.PlaylistID=p.PlaylistID LEFT JOIN PlaylistSong ps ON ps.PlaylistID=p.PlaylistID WHERE p.Visibility='Public' OR c.UserEmail=? GROUP BY p.PlaylistID,p.Title ORDER BY p.PlaylistID LIMIT 12");
    $playlistQuery->execute([$isSignedIn ? $_SESSION['user_email'] : '']);
    $playlists=$playlistQuery->fetchAll();

    // Retrieve the first 12 music genres.
    $genres = $pdo->query(
        'SELECT GenreName
        FROM Genre
        ORDER BY GenreName
        LIMIT 12'
    )->fetchAll();

} catch (PDOException $e) {

    // Record technical errors without exposing them to users.
    error_log($e->getMessage());

    $error = 'Some library data could not be loaded. '
           . 'Check MySQL and your database setup.';
}

// ==========================================
// DATABASE MANAGEMENT FUNCTIONS
// ==========================================

$groups = [

    // Music catalog management.
    'Music catalog' => [

        // Developer 2 - Function 2.1.
        ['search_songs.php', 'Search songs', 'SELECT'],

        ['add_song.php', 'Add a song', 'INSERT'],

        // Developer 2 - Function 2.2.
        ['record_song_view.php', 'Record a play', 'UPDATE']

    ],

    // Playlist management.
    'Your playlists' => [

        ['view_playlist_songs.php', 'View a playlist', 'SELECT'],
        ['create_playlist.php', 'Create a playlist', 'INSERT'],

        ['add_song_to_playlist.php', 'Add songs to a playlist', 'INSERT'],

        ['update_playlist.php', 'Rename a playlist', 'UPDATE'],

        ['remove_song_from_playlist.php', 'Remove a song', 'DELETE']

    ],

    // Account and subscription management.
    'Your account' => [

        ['get_user_favorite_genres.php', 'Favorite genres', 'SELECT'],

        ['add_favorite_genre.php', 'Add a favorite genre', 'INSERT'],

        ['subscription.php', 'Manage Subscription', 'SELECT / UPDATE'],

        ['create_transaction.php', 'Demo membership', 'INSERT']

    ]

];

// Only display registration and sign-in options
// when the current user is not signed in.
if (!$isSignedIn) {

    array_unshift(
        $groups['Your account'],

        // Developer 2 - Function 2.3.
        ['create_user_account.php', 'Create Account', 'INSERT'],

        ['sign_in.php', 'Sign In', 'SELECT']
    );
}

// Generate different colors for album and playlist covers.
function cover($i)
{
    return 'cover c' . ($i % 6);
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Spotify • Student Project</title>

    <link rel="stylesheet" href="style.css">

    <!-- Subscription navigation styling. -->
    <style>

        .nav-subscription {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: 1px solid #1ed760;
            border-radius: 25px;
            color: #1ed760;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
            transition: 0.2s;
        }

        .nav-subscription:hover {
            background: #1ed760;
            color: #000;
        }

        .nav-membership {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-membership.free {
            background: #333;
            color: #fff;
            border: 1px solid #555;
        }

        .nav-membership.premium {
            background: #1ed760;
            color: #000;
        }

        .subscription-sidebar:hover {
            background: #282828;
            border-radius: 8px;
        }

        .subscription-sidebar strong {
            color: #1ed760;
        }

        .membership-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            background: #242424;
            border: 1px solid #383838;
            border-radius: 12px;
            padding: 20px;
            margin: 24px 0;
        }

        .membership-summary h2 {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .membership-summary p {
            margin: 5px 0;
            color: #b3b3b3;
        }

        .membership-summary.premium {
            border-color: #1ed760;
        }

        .membership-summary.premium h2 {
            color: #1ed760;
        }

        .homepage-account-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 700px) {

            .nav-subscription {
                padding: 8px 12px;
                font-size: 12px;
            }

            .membership-summary {
                align-items: flex-start;
                flex-direction: column;
            }

        }

    </style>

</head>

<body class="music-app">

<!-- ========================================= -->
<!-- TOP NAVIGATION BAR                        -->
<!-- ========================================= -->

<header class="app-top">

    <!-- Spotify logo and homepage link. -->
    <a class="brand" href="index.php">

        <svg
            width="36"
            height="36"
            viewBox="0 0 36 36"
            aria-hidden="true"
        >

            <circle
                cx="18"
                cy="18"
                r="17"
                fill="#1ed760"
            />

            <path
                d="M8 13 Q19 9 28 15 M10 19 Q19 15 26 20 M12 24 Q19 21 24 25"
                fill="none"
                stroke="#101010"
                stroke-width="2.6"
                stroke-linecap="round"
            />

        </svg>

        Spotify

        <small>student project</small>

    </a>

    <!-- Main navigation links. -->
    <nav>

        <!-- Homepage button. -->
        <a
            class="home-link"
            href="index.php"
            aria-label="Home"
        >
            ⌂
        </a>

        <!-- Developer 2 - Function 2.1: Search Song. -->
        <a
            class="search-link"
            href="search_songs.php"
        >
            ⌕ &nbsp; What do you want to play?
        </a>

        <!-- Permanent Subscription button. -->
        <a
            class="nav-subscription"
            href="subscription.php"
        >
            ★ Subscription
        </a>

    </nav>

    <!-- Account and library management buttons. -->
    <div class="homepage-account-buttons">

        <!-- ========================================= -->
        <!-- USER AUTHENTICATION                       -->
        <!-- ========================================= -->

        <?php if ($isSignedIn): ?>

            <!-- Display the signed-in user's name. -->
            <span class="account">

                Welcome, <?= h(
                    $_SESSION['display_name']
                    ?? $_SESSION['username']
                    ?? 'User'
                ) ?>

            </span>

            <!-- Display the user's current membership. -->
            <?php if (
                $currentSubscription === SUBSCRIPTION_PREMIUM
            ): ?>

                <a
                    class="nav-membership premium"
                    href="subscription.php"
                >
                    ★ Premium
                </a>

            <?php elseif (
                $currentSubscription === SUBSCRIPTION_FREE
            ): ?>

                <a
                    class="nav-membership free"
                    href="subscription.php"
                >
                    Free Member
                </a>

            <?php endif; ?>

            <!-- Sign-out form. -->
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
            <a
                class="account"
                href="sign_in.php"
            >
                Sign In
            </a>

            <!-- Developer 2 - Function 2.3. -->
            <a
                class="green-button"
                href="create_user_account.php"
            >
                Create Account
            </a>

        <?php endif; ?>

        <!-- Open database management. -->
        <a
            class="account"
            href="#manage"
        >
            Manage library
        </a>

    </div>

</header>

<!-- ========================================= -->
<!-- MAIN APPLICATION LAYOUT                   -->
<!-- ========================================= -->

<div class="app-layout">

    <!-- ===================================== -->
    <!-- LIBRARY SIDEBAR                       -->
    <!-- ===================================== -->

    <aside class="library">

        <!-- Sidebar heading. -->
        <div class="library-head">

            <h2>Your Library</h2>

            <a
                href="add_song_to_playlist.php"
                aria-label="Add songs to playlist"
            >
                ＋
            </a>

        </div>

        <!-- Library category buttons. -->
        <div class="pills">

            <a href="view_playlist_songs.php">
                Playlists
            </a>

            <a href="get_user_favorite_genres.php">
                Favorites
            </a>

        </div>

        <!-- Favorite genres shortcut. -->
        <a
            class="library-item"
            href="get_user_favorite_genres.php"
        >

            <span class="mini-cover heart">
                ♥
            </span>

            <span>

                <strong>Favorite genres</strong>

                <small>Your saved music tastes</small>

            </span>

        </a>

        <!-- Developer 2 - Function 2.1: Search Song. -->
        <a
            class="library-item"
            href="search_songs.php"
        >

            <span class="mini-cover heart">
                ⌕
            </span>

            <span>

                <strong>Search Songs</strong>

                <small>Find your favorite music</small>

            </span>

        </a>

        <!-- Developer 2 - Function 2.2: Record Song View. -->
        <a
            class="library-item"
            href="record_song_view.php"
        >

            <span class="mini-cover heart">
                ▶
            </span>

            <span>

                <strong>Record a Play</strong>

                <small>Increase a song's views</small>

            </span>

        </a>

        <!-- ===================================== -->
        <!-- SUBSCRIPTION SIDEBAR TAB              -->
        <!-- ===================================== -->

        <!--
            This tab remains visible for Free users,
            Premium users, and signed-out visitors.
        -->
        <a
            class="library-item subscription-sidebar"
            href="subscription.php"
        >

            <span class="mini-cover heart">
                ★
            </span>

            <span>

                <strong>Subscription</strong>

                <small>

                    <?php if ($currentSubscription !== null): ?>

                        <?= h($currentSubscription) ?> Membership

                    <?php else: ?>

                        View available plans

                    <?php endif; ?>

                </small>

            </span>

        </a>

        <!-- ===================================== -->
        <!-- ACCOUNT SIDEBAR NAVIGATION            -->
        <!-- ===================================== -->

        <?php if (!$isSignedIn): ?>

            <!-- Sign-in shortcut. -->
            <a
                class="library-item"
                href="sign_in.php"
            >

                <span class="mini-cover heart">
                    ↪
                </span>

                <span>

                    <strong>Sign In</strong>

                    <small>Access your account</small>

                </span>

            </a>

            <!-- Developer 2 - Function 2.3. -->
            <a
                class="library-item"
                href="create_user_account.php"
            >

                <span class="mini-cover heart">
                    ＋
                </span>

                <span>

                    <strong>Create Account</strong>

                    <small>Register a new user</small>

                </span>

            </a>

        <?php else: ?>

            <!-- Display the signed-in user's account. -->
            <div class="library-item">

                <span class="mini-cover heart">
                    ♙
                </span>

                <span>

                    <strong>
                        <?= h($_SESSION['username'] ?? 'User') ?>
                    </strong>

                    <small>

                        <?php if ($currentSubscription !== null): ?>

                            <?= h($currentSubscription) ?> Member

                        <?php else: ?>

                            Signed in

                        <?php endif; ?>

                    </small>

                </span>

            </div>

        <?php endif; ?>

        <!-- Display playlists in the sidebar. -->
        <?php foreach ($playlists as $i => $p): ?>

            <a
                class="library-item"
                href="view_playlist_songs.php?playlist_id=<?= (int) $p['PlaylistID'] ?>"
            >

                <span class="mini-cover <?= cover($i) ?>">
                    ♫
                </span>

                <span>

                    <strong>
                        <?= h($p['Title']) ?>
                    </strong>

                    <small>
                        Playlist · <?= (int) $p['SongCount'] ?> songs
                    </small>

                </span>

            </a>

        <?php endforeach; ?>

        <!-- Display a message if no playlists exist. -->
        <?php if (!$playlists): ?>

            <p class="empty">
                Your playlists will appear here when added
                to the database.
            </p>

        <?php endif; ?>

        <!-- Sidebar footer. -->
        <div class="library-bottom">

            <a href="#manage">
                ⚙ &nbsp; Manage database
            </a>

            <small>
                CPS 5740 · Educational demo
            </small>

        </div>

    </aside>

    <!-- ===================================== -->
    <!-- MAIN HOMEPAGE CONTENT                 -->
    <!-- ===================================== -->

    <main class="music-main">

        <!-- Main category navigation. -->
        <div class="pills main-pills">

            <a
                class="active"
                href="index.php"
            >
                All
            </a>

            <a href="search_songs.php">
                Music
            </a>

            <a href="view_playlist_songs.php">
                Playlists
            </a>

            <a href="subscription.php">
                Subscription
            </a>

        </div>

        <!-- Display database errors. -->
        <?php if ($error): ?>

            <p class="status error">
                <?= h($error) ?>
            </p>

        <?php endif; ?>

        <!-- ================================= -->
        <!-- HOMEPAGE FEATURE BANNER           -->
        <!-- ================================= -->

        <section class="feature">

            <div>

                <span class="eyebrow">
                    YOUR MUSIC COLLECTION
                </span>

                <?php if ($isSignedIn): ?>

                    <h1>

                        Welcome back,

                        <?= h(
                            $_SESSION['display_name']
                            ?? $_SESSION['username']
                            ?? 'User'
                        ) ?>!

                    </h1>

                    <p>
                        Explore your songs, discover artists,
                        and continue building your music library.
                    </p>

                <?php else: ?>

                    <h1>Music for every mood.</h1>

                    <p>
                        Explore your songs, discover artists
                        and build your library.
                    </p>

                <?php endif; ?>

                <!-- Main homepage action buttons. -->
                <div style="display:flex; gap:12px; flex-wrap:wrap;">

                    <!-- Search for music. -->
                    <a
                        class="green-button"
                        href="search_songs.php"
                    >
                        Explore Music
                    </a>

                    <!-- Permanent subscription management button. -->
                    <a
                        class="green-button"
                        href="subscription.php"
                    >

                        <?php if (
                            $currentSubscription === SUBSCRIPTION_PREMIUM
                        ): ?>

                            Manage Premium

                        <?php elseif (
                            $currentSubscription === SUBSCRIPTION_FREE
                        ): ?>

                            Upgrade to Premium

                        <?php else: ?>

                            View Subscriptions

                        <?php endif; ?>

                    </a>

                    <?php if (!$isSignedIn): ?>

                        <a
                            class="green-button"
                            href="sign_in.php"
                        >
                            Sign In
                        </a>

                        <a
                            class="green-button"
                            href="create_user_account.php"
                        >
                            Create Account
                        </a>

                    <?php else: ?>

                        <a
                            class="green-button"
                            href="view_playlist_songs.php"
                        >
                            View Playlists
                        </a>

                    <?php endif; ?>

                </div>

            </div>

            <!-- Decorative music artwork. -->
            <div
                class="record-art"
                aria-hidden="true"
            >
                ♫
            </div>

        </section>

        <!-- ================================= -->
        <!-- CURRENT SUBSCRIPTION SUMMARY      -->
        <!-- ================================= -->

        <?php if ($isSignedIn && $currentSubscription !== null): ?>

            <section class="membership-summary <?= $currentSubscription === SUBSCRIPTION_PREMIUM ? 'premium' : 'free' ?>">

                <div>

                    <span class="eyebrow">
                        YOUR MEMBERSHIP
                    </span>

                    <h2>

                        <?php if (
                            $currentSubscription === SUBSCRIPTION_PREMIUM
                        ): ?>

                            ★ Spotify Premium

                        <?php else: ?>

                            Spotify <?= h($currentSubscription) ?>

                        <?php endif; ?>

                    </h2>

                    <?php if (
                        $currentSubscription === SUBSCRIPTION_PREMIUM
                    ): ?>

                        <p>
                            $<?= h(PREMIUM_PRICE) ?> / month
                            · Simulated membership
                        </p>

                        <p>
                            Your Premium membership is active.
                        </p>

                    <?php else: ?>

                        <p>
                            $0.00 / month
                        </p>

                        <p>
                            Explore Premium or continue using Free.
                        </p>

                    <?php endif; ?>

                </div>

                <!-- Available regardless of membership type. -->
                <a
                    class="green-button"
                    href="subscription.php"
                >
                    Manage Subscription
                </a>

            </section>

        <?php endif; ?>

        <!-- ================================= -->
        <!-- POPULAR SONGS SECTION             -->
        <!-- ================================= -->

        <section>

            <div class="section-head">

                <h2>Popular in your library</h2>

                <a href="search_songs.php">
                    Show all
                </a>

            </div>

            <div class="album-grid">

                <!-- Loop through all popular songs. -->
                <?php foreach ($songs as $i => $s): ?>

                    <a
                        class="album"
                        href="search_songs.php?title=<?= rawurlencode($s['Title']) ?>"
                    >

                        <!-- Generate a colored album cover. -->
                        <div class="<?= cover($i) ?>">

                            <span>♫</span>

                            <small>
                                <?= h($s['AlbumName'] ?? 'Single') ?>
                            </small>

                        </div>

                        <!-- Display the song title. -->
                        <strong>
                            <?= h($s['Title']) ?>
                        </strong>

                        <!-- Display the artist name. -->
                        <small>
                            <?= h($s['ArtistName'] ?? 'Unknown artist') ?>
                        </small>

                        <!-- Display the current number of views. -->
                        <small>
                            <?= number_format((int) $s['NumberOfViews']) ?> plays
                        </small>

                    </a>

                <?php endforeach; ?>

            </div>

            <!-- Display a message if no songs exist. -->
            <?php if (!$songs): ?>

                <p class="empty">

                    No songs yet.

                    <a href="add_song.php">
                        Add a song
                    </a>

                    to get started.

                </p>

            <?php endif; ?>

        </section>

        <!-- ================================= -->
        <!-- PLAYLISTS SECTION                 -->
        <!-- ================================= -->

        <section>

            <div class="section-head">

                <h2>Your playlists</h2>

                <a href="view_playlist_songs.php">
                    View playlists
                </a>

            </div>

            <div class="album-grid">

                <!-- Display each playlist as a card. -->
                <?php foreach ($playlists as $i => $p): ?>

                    <a
                        class="album"
                        href="view_playlist_songs.php?playlist_id=<?= (int) $p['PlaylistID'] ?>"
                    >

                        <div class="<?= cover($i + 2) ?>">

                            <span>≋</span>

                            <small>PLAYLIST</small>

                        </div>

                        <!-- Display the playlist title. -->
                        <strong>
                            <?= h($p['Title']) ?>
                        </strong>

                        <!-- Display the total number of songs. -->
                        <small>
                            <?= (int) $p['SongCount'] ?> songs
                        </small>

                    </a>

                <?php endforeach; ?>

            </div>

            <?php if (!$playlists): ?>

                <p class="empty">
                    No playlists in the database yet.
                </p>

            <?php endif; ?>

        </section>

        <!-- ================================= -->
        <!-- MUSIC GENRES SECTION              -->
        <!-- ================================= -->

        <section>

            <div class="section-head">

                <h2>Browse genres</h2>

                <a href="get_user_favorite_genres.php">
                    Your favorites
                </a>

            </div>

            <div class="genre-grid">

                <!-- Loop through all available genres. -->
                <?php foreach ($genres as $i => $g): ?>

                    <a
                        class="genre <?= cover($i) ?>"
                        href="add_favorite_genre.php"
                    >

                        <?= h($g['GenreName']) ?>

                        <span>♫</span>

                    </a>

                <?php endforeach; ?>

            </div>

            <?php if (!$genres): ?>

                <p class="empty">
                    No genres found.
                    Import the optional genre seed file.
                </p>

            <?php endif; ?>

        </section>

        <!-- ================================= -->
        <!-- DATABASE MANAGEMENT SECTION       -->
        <!-- ================================= -->

        <section id="manage">

            <div class="section-head">

                <h2>Manage your music</h2>

                <small>
                    Class demonstration · SQL operations
                </small>

            </div>

            <!-- Display database management categories. -->
            <div class="manage-grid">

                <?php foreach ($groups as $name => $links): ?>

                    <div class="manage-panel">

                        <!-- Display the category name. -->
                        <h3>
                            <?= h($name) ?>
                        </h3>

                        <!-- Loop through each database function. -->
                        <?php foreach ($links as $link): ?>

                            <a href="<?= h($link[0]) ?>">

                                <span>
                                    <?= h($link[1]) ?>
                                </span>

                                <small>
                                    <?= h($link[2]) ?> →
                                </small>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </main>

</div>

<!-- ========================================= -->
<!-- SPOTIFY MUSIC PLAYER FOOTER               -->
<!-- ========================================= -->

<footer class="player">

    <!-- Display music library information. -->
    <div class="player-track">

        <span class="mini-cover heart">
            ♫
        </span>

        <div>

            <strong>Music Library</strong>

            <small>
                Database demo · No audio streaming
            </small>

        </div>

    </div>

    <!-- Developer 2 - Function 2.2: Record Song View. -->
    <div class="player-center">

        <a
            class="play-control"
            href="record_song_view.php"
            aria-label="Record a play"
        >
            ▶
        </a>

        <small>Record a play</small>

    </div>

    <!-- Open the playlist page. -->
    <a
        class="player-right"
        href="view_playlist_songs.php"
    >
        ≡ &nbsp; View playlist
    </a>

</footer>

</body>

</html>
