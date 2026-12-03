<?php
require_once __DIR__ . '/db.php';
$songId = trim($_POST['song_id'] ?? $_GET['song_id'] ?? '');
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ctype_digit($songId) || (int) $songId < 1) {
        $message = 'Enter a positive numeric Song ID.';
        $messageType = 'error';
    } else {
        try {
            $pdo = getDatabaseConnection();
            $statement = $pdo->prepare('UPDATE Song SET NumberOfViews = NumberOfViews + 1 WHERE SongID = :song_id');
            $statement->execute(['song_id' => (int) $songId]);

            if ($statement->rowCount() === 1) {
                $message = "Play recorded for Song ID {$songId}. Search for the song to see its updated play count.";
                $messageType = 'success';
                $songId = '';
            } else {
                $message = 'No song was found with that Song ID.';
                $messageType = 'error';
            }
        } catch (PDOException $exception) {
            $message = 'The play could not be recorded. Check the database connection and Song table.';
            $messageType = 'error';
        }
    }
}
$choices = [];
try {
    $choices = getDatabaseConnection()->query('SELECT s.SongID, s.Title, s.NumberOfViews, a.ArtistName FROM Song s LEFT JOIN OwnsSong o ON o.SongID=s.SongID LEFT JOIN Artist a ON a.ArtistID=o.ArtistID ORDER BY s.Title')->fetchAll();
} catch (PDOException $exception) { $message = 'Could not load the song library.'; $messageType = 'error'; }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Record a Song Play</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Record a play</h1>
    <p class="intro">Choose a track to record one simulated listen.</p>
    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
    <form class="form" method="post" action="record_song_view.php">
        <label for="song_id">Choose a song</label>
        <select id="song_id" name="song_id" required><option value="">Choose a track</option>
        <?php foreach ($choices as $choice): ?><option value="<?= (int)$choice['SongID'] ?>" <?= $songId === (string)$choice['SongID'] ? 'selected' : '' ?>><?= h($choice['Title']) ?> — <?= h($choice['ArtistName'] ?? 'Unknown artist') ?> (<?= number_format((int)$choice['NumberOfViews']) ?> plays)</option><?php endforeach; ?></select>
        <button type="submit">Record play</button>
    </form>
    <p class="small-note">This classroom demo records a listen without streaming audio.</p>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
