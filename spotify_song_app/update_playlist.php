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
        $newTitle = trim($_POST['new_title'] ?? '');
        if ($newTitle === '' || strlen($newTitle) > 255) {
            throw new InvalidArgumentException('Enter a title of 1–255 bytes.');
        }

        $pdo = getDatabaseConnection();
        // Perform the database operation.
        $pdo->beginTransaction();
        $check = $pdo->prepare('SELECT p.PlaylistID FROM Playlist p JOIN CreatesPlaylist c ON p.PlaylistID = c.PlaylistID WHERE p.PlaylistID = ? AND c.UserEmail = ? FOR UPDATE');
        $check->execute([$playlistId, $email]);
        if (!$check->fetch()) {
            throw new InvalidArgumentException('Playlist not found or access denied.');
        }
        $update = $pdo->prepare('UPDATE Playlist SET Title = ? WHERE PlaylistID = ?');
        $update->execute([$newTitle, $playlistId]);
        $pdo->commit();
        $message = 'Playlist title updated successfully.';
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
    <title>Update playlist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Update playlist</h1>
    <?php if ($message !== ''): ?>
        <p class="status <?= h($messageType) ?>"><?= h($message) ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="update_playlist.php">
        <label for="user_email">Email address</label>
        <input id="user_email" name="user_email" type="email" required>
        <label for="playlist_id">Playlist ID</label>
        <input id="playlist_id" name="playlist_id" type="number" min="1" required>
        <label for="new_title">New playlist title</label>
        <input id="new_title" name="new_title" type="text" maxlength="255" required>
        <button type="submit">Update Playlist</button>
    </form>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
