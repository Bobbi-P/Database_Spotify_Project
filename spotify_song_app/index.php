
<?php
// Course: CPS 5740
// Spotify Team Database Project
// Developer 2: Travis Matos
// Purpose: Display the homepage, manage account navigation,
// and provide access to the team's database functions.

// Import database connection, session management,
// security tokens, and HTML helper functions.
require_once __DIR__ . '/db.php';

// Check whether the current user is signed in.
$isSignedIn = !empty($_SESSION['user_id']);

// Arrays used to store information from the database.
$songs = [];
$playlists = [];
$genres = [];

// Store database error messages.
$error = '';

// ==========================================
// RETRIEVE DATABASE INFORMATION
// ==========================================

try {

    // Establish a connection to the MySQL database.
    $pdo = getDatabaseConnection();

    // Retrieve the 12 most popular songs.
    // LEFT JOIN connects each song to its artist.
    // ORDER BY sorts songs from highest to lowest views.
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

    // Retrieve playlists from the database.
    // COUNT calculates the number of songs in each playlist.
    // GROUP BY organizes songs according to their playlist.
    $playlists = $pdo->query(
        'SELECT
            p.PlaylistID,
            p.Title,
            COUNT(ps.SongID) AS SongCount
        FROM Playlist p
        LEFT JOIN PlaylistSong ps
            ON ps.PlaylistID = p.PlaylistID
        GROUP BY p.PlaylistID, p.Title
        ORDER BY p.PlaylistID
        LIMIT 12'
    )->fetchAll();

    // Retrieve the first 12 music genres alphabetically.
    $genres = $pdo->query(
        'SELECT GenreName
        FROM Genre
        ORDER BY GenreName
        LIMIT 12'
    )->fetchAll();

} catch (PDOException $e) {

    // Display an error if the database cannot be accessed.
    // Do not expose sensitive database information.
    $error = 'Some library data could not be loaded. Check MySQL and your database setup.';
}

// ==========================================
// DATABASE MANAGEMENT FUNCTIONS
// ==========================================

// Organize the database functions into different categories.
// Each entry contains:
// 1. PHP filename.
// 2. Function name displayed on the website.
// 3. SQL operation used by the function.

$groups = [

    // Music catalog management.
    'Music catalog' => [

        // Developer 2 - Function 2.1: Search Song.
        ['search_songs.php', 'Search songs', 'SELECT'],

        // Existing team function.
        ['add_song.php', 'Add a song', 'INSERT'],

        // Developer 2 - Function 2.2: Record Song View.
        ['record_song_view.php', 'Record a play', 'UPDATE']

    ],

    // Playlist management.
    'Your playlists' => [

        ['view_playlist_songs.php', 'View a playlist', 'SELECT'],

        ['add_song_to_playlist.php', 'Add songs to a playlist', 'INSERT'],

        ['update_playlist.php', 'Rename a playlist', 'UPDATE'],

        ['remove_song_from_playlist.php', 'Remove a song', 'DELETE']

    ],

    // User account management.
    'Your account' => [

        // Existing team functions.
        ['get_user_favorite_genres.php', 'Favorite genres', 'SELECT'],

        ['add_favorite_genre.php', 'Add a favorite genre', 'INSERT'],

        ['create_transaction.php', 'Demo membership', 'INSERT']

    ]

];

// Only display registration and sign-in options
// when the current user is not signed in.
if (!$isSignedIn) {

    array_unshift(
        $groups['Your account'],

        // Developer 2 - Function 2.3: Create User Account.
        ['create_user_account.php', 'Create Account', 'INSERT'],

        // Developer 2 - Sign In function.
        ['sign_in.php', 'Sign In', 'SELECT']
    );
}

// Generate different colors for album and playlist covers.
// The modulo operator cycles through six available CSS colors.
function cover($i)
{
    return 'cover c' . ($i % 6);
}
?>

<!doctype html>
<html lang="en">

<head>

    <!-- Allow special characters to display correctly. -->
    <meta charset="utf-8">

    <!-- Make the website responsive on different screen sizes. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Title displayed in the browser tab. -->
    <title>Spotify • Student Project</title>

    <!-- Import the team's existing Spotify stylesheet. -->
    <link rel="stylesheet" href="style.css">

</head>

<body class="music-app">

<!-- ========================================= -->
<!-- TOP NAVIGATION BAR                        -->
<!-- ========================================= -->

<header class="app-top">

    <!-- Spotify logo and homepage link. -->
    <a class="brand" href="index.php">

        <!-- SVG creates the Spotify-style logo. -->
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

        <!-- Return to the homepage. -->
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

    </nav>

    <!-- Account and library management buttons. -->
    <div style="display:flex; align-items:center; gap:12px;">

        <!-- ========================================= -->
        <!-- USER AUTHENTICATION                       -->
        <!-- ========================================= -->

        <!-- Check whether the user is currently signed in. -->
        <?php if ($isSignedIn): ?>

            <!-- Display the signed-in user's name. -->
            <!-- h() protects against unsafe HTML output. -->
            <span class="account">

                Welcome, <?= h(
                    $_SESSION['display_name']
                    ?? $_SESSION['username']
                    ?? 'User'
                ) ?>

            </span>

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

                <!--
                    Hidden security token.
                    Protects against unauthorized sign-out requests.
                -->
                <input
                    type="hidden"
                    name="logout_token"
                    value="<?= h($_SESSION['logout_token']) ?>"
                >

                <!-- Submit the sign-out request. -->
                <button
                    class="green-button"
                    type="submit"
                    style="cursor:pointer; border:none;"
                >
                    Sign Out
                </button>

            </form>

        <?php else: ?>

            <!-- Sign in using an existing registered account. -->
            <a
                class="account"
                href="sign_in.php"
            >
                Sign In
            </a>

            <!-- Developer 2 - Function 2.3: Create User Account. -->
            <a
                class="green-button"
                href="create_user_account.php"
            >
                Create Account
            </a>

        <?php endif; ?>

        <!-- Scroll to the database management section. -->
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

            <!-- Add songs to an existing playlist. -->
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
        <!-- ACCOUNT SIDEBAR NAVIGATION            -->
        <!-- ===================================== -->

        <!-- Display different options depending on login status. -->
        <?php if (!$isSignedIn): ?>

            <!-- Sign-in shortcut for existing users. -->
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

            <!-- Developer 2 - Function 2.3: Create User Account. -->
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

            <!-- Display the currently signed-in user's information. -->
            <div class="library-item">

                <span class="mini-cover heart">
                    ♙
                </span>

                <span>

                    <!-- Display the user's registered username. -->
                    <strong>
                        <?= h($_SESSION['username'] ?? 'User') ?>
                    </strong>

                    <!-- Display the user's account status. -->
                    <small>Signed in</small>

                </span>

            </div>

        <?php endif; ?>

        <!--
            Loop through the playlists retrieved from the database.
            Display each playlist in the library sidebar.
        -->
        <?php foreach ($playlists as $i => $p): ?>

            <a
                class="library-item"
                href="view_playlist_songs.php?playlist_id=<?= (int) $p['PlaylistID'] ?>"
            >

                <!-- Generate a colored playlist cover. -->
                <span class="mini-cover <?= cover($i) ?>">
                    ♫
                </span>

                <span>

                    <!-- Display the playlist title. -->
                    <strong>
                        <?= h($p['Title']) ?>
                    </strong>

                    <!-- Display the number of songs. -->
                    <small>
                        Playlist · <?= (int) $p['SongCount'] ?> songs
                    </small>

                </span>

            </a>

        <?php endforeach; ?>

        <!-- Display a message if no playlists exist. -->
        <?php if (!$playlists): ?>

            <p class="empty">
                Your playlists will appear here when added to the database.
            </p>

        <?php endif; ?>

        <!-- Bottom section of the library sidebar. -->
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

        </div>

        <!-- Display a database error if one occurred. -->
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

                <!-- Personalize the homepage for signed-in users. -->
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

                    <!-- Default homepage heading for visitors. -->
                    <h1>Music for every mood.</h1>

                    <p>
                        Explore your songs, discover artists
                        and build your library.
                    </p>

                <?php endif; ?>

                <!-- Main homepage action buttons. -->
                <div style="display:flex; gap:12px; flex-wrap:wrap;">

                    <!-- Function 2.1: Search Song. -->
                    <a
                        class="green-button"
                        href="search_songs.php"
                    >
                        Explore Music
                    </a>

                    <!-- Only display account buttons to signed-out users. -->
                    <?php if (!$isSignedIn): ?>

                        <!-- Sign in to an existing account. -->
                        <a
                            class="green-button"
                            href="sign_in.php"
                        >
                            Sign In
                        </a>

                        <!-- Function 2.3: Create User Account. -->
                        <a
                            class="green-button"
                            href="create_user_account.php"
                        >
                            Create Account
                        </a>

                    <?php else: ?>

                        <!-- Open the playlist page for signed-in users. -->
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
        <!-- POPULAR SONGS SECTION             -->
        <!-- ================================= -->

        <section>

            <div class="section-head">

                <h2>Popular in your library</h2>

                <!-- Open the song search page. -->
                <a href="search_songs.php">
                    Show all
                </a>

            </div>

            <div class="album-grid">

                <!-- Loop through all popular songs. -->
                <?php foreach ($songs as $i => $s): ?>

                    <!--
                        Clicking a song opens the search page.
                        rawurlencode safely places the song title in the URL.
                    -->
                    <a
                        class="album"
                        href="search_songs.php?title=<?= rawurlencode($s['Title']) ?>"
                    >

                        <!-- Generate a colored album cover. -->
                        <div class="<?= cover($i) ?>">

                            <span>♫</span>

                            <!-- Display the album name. -->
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

                        <!-- Generate a colored playlist cover. -->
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

            <!-- Display a message if no playlists exist. -->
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

                    <!--
                        Display each genre.
                        Clicking a genre opens the favorite genre page.
                    -->
                    <a
                        class="genre <?= cover($i) ?>"
                        href="add_favorite_genre.php"
                    >

                        <?= h($g['GenreName']) ?>

                        <span>♫</span>

                    </a>

                <?php endforeach; ?>

            </div>

            <!-- Display a message if no genres exist. -->
            <?php if (!$genres): ?>

                <p class="empty">
                    No genres found. Import the optional genre seed file.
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

            <!-- Display the database management categories. -->
            <div class="manage-grid">

                <!-- Loop through each category in the groups array. -->
                <?php foreach ($groups as $name => $links): ?>

                    <div class="manage-panel">

                        <!-- Display the category name. -->
                        <h3>
                            <?= h($name) ?>
                        </h3>

                        <!-- Loop through the functions in this category. -->
                        <?php foreach ($links as $link): ?>

                            <!-- Open the corresponding PHP function. -->
                            <a href="<?= h($link[0]) ?>">

                                <!-- Display the function name. -->
                                <span>
                                    <?= h($link[1]) ?>
                                </span>

                                <!-- Display its SQL operation. -->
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

        <!-- Open the page that records a simulated song play. -->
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
