<?php
// David Arosemena, Developer 3. DELETE: remove a song from a playlist.
require_once __DIR__ . '/db.php';
$playlistId = trim($_POST['playlist_id'] ?? '');
$songId = trim($_POST['song_id'] ?? '');
$message = '';
$messageType = '';
$remaining = [];
$showRemaining = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ctype_digit($playlistId) || (int) $playlistId < 1 || !ctype_digit($songId) || (int) $songId < 1) {
        $message = 'Enter a positive numeric Playlist ID and Song ID.';
        $messageType = 'error';
    } else {
        try {
            $pdo = getDatabaseConnection();

            // Only the PlaylistSong row is deleted. The song stays in the Song table.
            $statement = $pdo->prepare(
                'DELETE FROM PlaylistSong WHERE PlaylistID = :playlist_id AND SongID = :song_id'
            );
            $statement->execute(['playlist_id' => (int) $playlistId, 'song_id' => (int) $songId]);

            if ($statement->rowCount() === 1) {
                $message = "Song ID {$songId} was removed from playlist {$playlistId}.";
                $messageType = 'success';
            } else {
                $message = 'That song is not in this playlist.';
                $messageType = 'error';
            }

            $list = $pdo->prepare(
                'SELECT s.SongID, s.Title, ps.TrackOrder
                 FROM PlaylistSong AS ps
                 JOIN Song AS s ON s.SongID = ps.SongID
                 WHERE ps.PlaylistID = :playlist_id
                 ORDER BY ps.TrackOrder'
            );
            $list->execute(['playlist_id' => (int) $playlistId]);
            $remaining = $list->fetchAll();
            $showRemaining = true;
        } catch (PDOException $exception) {
            $message = 'The song could not be removed. Check the database connection and PlaylistSong table.';
            $messageType = 'error';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Remove a Song from a Playlist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Remove a song from a playlist</h1>
    <p class="intro">This page demonstrates a <code>DELETE</code> on the <code>PlaylistSong</code> relationship table. The song itself stays in the Song table.</p>
    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>

    <form class="form" method="post" action="remove_song_from_playlist.php">
        <label for="playlist_id">Playlist ID</label>
        <input id="playlist_id" name="playlist_id" type="number" min="1" step="1" value="<?= h($playlistId) ?>" required>

        <label for="song_id">Song ID</label>
        <input id="song_id" name="song_id" type="number" min="1" step="1" value="<?= h($songId) ?>" required>
        <button type="submit">Remove song</button>
    </form>

    <?php if ($showRemaining): ?>
        <h2>Songs still in playlist <?= (int) $playlistId ?></h2>
        <?php if (count($remaining) === 0): ?>
            <p class="status">This playlist is now empty.</p>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Track</th><th>Song ID</th><th>Title</th></tr></thead>
                <tbody>
                <?php foreach ($remaining as $song): ?>
                    <tr><td><?= (int) $song['TrackOrder'] ?></td><td><?= (int) $song['SongID'] ?></td><td><?= h($song['Title']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    <?php endif; ?>
    <p class="small-note">Find Playlist and Song IDs on the View a playlist page. View the playlist again after removing a song to confirm it is gone.</p>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
