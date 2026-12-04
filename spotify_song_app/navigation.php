<!-- Shared navigation menu used throughout the website. -->

<!-- Top navigation bar. -->
<header class="app-top">

    <!-- Spotify logo and homepage link. -->
    <a class="brand" href="index.php">
        ◉ Spotify
        <small>student project</small>
    </a>

    <!-- Home and search navigation. -->
    <nav>

        <!-- Return to the homepage. -->
        <a class="home-link" href="index.php" aria-label="Home">
            ⌂
        </a>

        <!-- Function 2.1: Search for songs. -->
        <a class="search-link" href="search_songs.php">
            ⌕ &nbsp; Search music
        </a>

    </nav>

    <!-- Account and library management buttons. -->
    <div style="display:flex; align-items:center; gap:12px;">

        <!-- Function 2.3: Create a new user account. -->
        <a class="green-button" href="create_user_account.php">
            Create Account
        </a>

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
        <a class="library-item" href="get_user_favorite_genres.php">
            ♥ &nbsp; Favorite genres
        </a>

        <!-- Add songs to a playlist. -->
        <a class="library-item" href="add_song_to_playlist.php">
            ＋ &nbsp; Add to playlist
        </a>

        <!-- Function 2.1: Search songs using SELECT. -->
        <a class="library-item" href="search_songs.php">
            ⌕ &nbsp; Search songs
        </a>

        <!-- Function 2.2: Record a song view using UPDATE. -->
        <a class="library-item" href="record_song_view.php">
            ▶ &nbsp; Record a play
        </a>

        <!-- Function 2.3: Register a user using INSERT. -->
        <a class="library-item" href="create_user_account.php">
            ＋ &nbsp; Create Account
        </a>

        <!-- Access the music management section. -->
        <a class="library-item" href="index.php#manage">
            ⚙ &nbsp; Manage music
        </a>

        <!-- Sidebar footer. -->
        <div class="library-bottom">
            <small>CPS 5740 · Educational demo</small>
        </div>

    </aside>

<!-- The app-layout div is closed by the page importing this file. -->