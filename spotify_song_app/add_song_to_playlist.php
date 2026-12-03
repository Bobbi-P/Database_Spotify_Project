<?php
require_once __DIR__ . '/db.php';
$message = '';
$messageType = '';
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Read and validate the form inputs.
        $email = filter_var(trim($_POST['user_email'] ?? ''), FILTER_VALIDATE_EMAIL);
        if (!$email) {
            throw new InvalidArgumentException('Enter a valid email address.');
        }
        $playlistId = filter_var($_POST['playlist_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$playlistId) {
            throw new InvalidArgumentException('Enter a positive playlist id.');
        }
        $songId = filter_var($_POST['song_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$songId) {
            throw new InvalidArgumentException('Enter a positive song id.');
        }

        $pdo = getDatabaseConnection();
        // Perform the database operation.
        $pdo->beginTransaction();
        // Lock the playlist while calculating the next track position.
        $check = $pdo->prepare('SELECT p.PlaylistID FROM Playlist p JOIN CreatesPlaylist c ON p.PlaylistID = c.PlaylistID WHERE p.PlaylistID = ? AND c.UserEmail = ? FOR UPDATE');
        $check->execute([$playlistId, $email]);
        if (!$check->fetch()) {
            throw new InvalidArgumentException('Playlist not found or access denied.');
        }
        $check = $pdo->prepare('SELECT SongID FROM Song WHERE SongID = ?');
        $check->execute([$songId]);
        if (!$check->fetch()) {
            throw new InvalidArgumentException('Song not found.');
        }
        $check = $pdo->prepare('SELECT SongID FROM PlaylistSong WHERE PlaylistID = ? AND SongID = ?');
        $check->execute([$playlistId, $songId]);
        if ($check->fetch()) {
            throw new InvalidArgumentException('Song is already in this playlist.');
        }
        $next = $pdo->prepare('SELECT COALESCE(MAX(TrackOrder), 0) + 1 FROM PlaylistSong WHERE PlaylistID = ?');
        $next->execute([$playlistId]);
        $trackOrder = $next->fetchColumn();
        $insert = $pdo->prepare('INSERT INTO PlaylistSong (PlaylistID, SongID, AddedDate, TrackOrder) VALUES (?, ?, CURRENT_DATE, ?)');
        $insert->execute([$playlistId, $songId, $trackOrder]);
        $pdo->commit();
        $message = 'Song added to playlist.';
        $messageType = 'success';
    } catch (InvalidArgumentException $exception) {
        if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
        $message = $exception->getMessage();
        $messageType = 'error';
    } catch (PDOException $exception) {
        if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
        $message = 'Database operation failed. Check the connection and table data.';
        $messageType = 'error';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add song to playlist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Add song to playlist</h1>
    <?php if ($message !== ''): ?>
        <p class="status <?= h($messageType) ?>"><?= h($message) ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="add_song_to_playlist.php">
        <label for="user_email">Email address</label>
        <input id="user_email" name="user_email" type="email" required>
        <label for="playlist_id">Playlist ID</label>
        <input id="playlist_id" name="playlist_id" type="number" min="1" required>
        <label for="song_id">Song ID</label>
        <input id="song_id" name="song_id" type="number" min="1" required>
        <button type="submit">Add Song</button>
    </form>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
