<?php
require_once __DIR__ . '/db.php';
$databaseReady = false;
$errorMessage = '';
try {
    getDatabaseConnection();
    $databaseReady = true;
} catch (PDOException $exception) {
    $errorMessage = 'Could not connect to the database. Check that MySQL is running and your DB settings are correct.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Spotify Song Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <header class="hero">
        <p class="eyebrow">CPS 5740 • Spotify database project</p>
        <h1>Song Library</h1>
        <p>Each team member's pages work with the shared Spotify database.</p>
    </header>

    <?php if ($databaseReady): ?>
        <p class="status success">Database connection is ready.</p>
    <?php else: ?>
        <p class="status error"><?= h($errorMessage) ?></p>
    <?php endif; ?>

    <section class="cards" aria-label="Spotify database functions">
        <a class="card" href="search_songs.php"><span class="card-number">01</span><h2>Search songs</h2><p>SELECT songs by title and view their artist, duration, and play count.</p><span class="card-action">Open search →</span></a>
        <a class="card" href="add_song.php"><span class="card-number">02</span><h2>Add a song</h2><p>INSERT a song into the Song table and connect it to an existing artist.</p><span class="card-action">Add song →</span></a>
        <a class="card" href="record_song_view.php"><span class="card-number">03</span><h2>Record a play</h2><p>UPDATE a song’s play count. Search again to see the changed value.</p><span class="card-action">Record play →</span></a>
        <a class="card" href="create_transaction.php"><span class="card-number">04</span><h2>Demo transaction</h2><p>Record a sample membership payment method and link it to a user account.</p><span class="card-action">Record transaction →</span></a>
        <a class="card" href="view_playlist_songs.php"><span class="card-number">05</span><h2>View a playlist</h2><p>SELECT the songs in a playlist through the PlaylistSong relationship table.</p><span class="card-action">View playlist →</span></a>
        <a class="card" href="add_favorite_genre.php"><span class="card-number">06</span><h2>Add a favorite genre</h2><p>INSERT a row into the Favorites relationship table for a user.</p><span class="card-action">Add favorite →</span></a>
        <a class="card" href="remove_song_from_playlist.php"><span class="card-number">07</span><h2>Remove a song</h2><p>DELETE a song from a playlist. The song stays in the Song table.</p><span class="card-action">Remove song →</span></a>
        <a class="card" href="add_song_to_playlist.php"><span class="card-number">08</span><h2>Add a song to a playlist</h2><p>INSERT an existing song into the PlaylistSong relationship table.</p><span class="card-action">Add to playlist →</span></a>
        <a class="card" href="get_user_favorite_genres.php"><span class="card-number">09</span><h2>Get favorite genres</h2><p>SELECT a user's favorite genres and their descriptions.</p><span class="card-action">View favorites →</span></a>
        <a class="card" href="update_playlist.php"><span class="card-number">10</span><h2>Update a playlist</h2><p>UPDATE the title of an existing playlist owned by the user.</p><span class="card-action">Update playlist →</span></a>
    </section>
    <p class="small-note">For the class demo: add a song, search for its title, record a play using its Song ID, then search again.</p>
</main>
</body>
</html>
