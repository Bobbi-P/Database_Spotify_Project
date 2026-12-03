<?php
require_once __DIR__ . '/db.php';
$title = trim($_POST['title'] ?? '');
$minutes = trim($_POST['minutes'] ?? '');
$seconds = trim($_POST['seconds'] ?? '');
$duration = '';
$album = trim($_POST['album'] ?? '');
$artistId = trim($_POST['artist_id'] ?? '');
$message = '';
$messageType = '';
$artists = [];

try {
    $pdo = getDatabaseConnection();
    $artists = $pdo->query('SELECT ArtistID, ArtistName FROM Artist ORDER BY ArtistName')->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($title === '' || mb_strlen($title) > 255) {
            throw new InvalidArgumentException('Enter a song title with 1 to 255 characters.');
        }
        if (!ctype_digit($minutes) || !ctype_digit($seconds) || (int)$minutes > 59 || (int)$seconds > 59 || ((int)$minutes + (int)$seconds === 0)) {
            throw new InvalidArgumentException('Enter a duration between 0:01 and 59:59.');
        }
        $duration = sprintf('00:%02d:%02d', (int)$minutes, (int)$seconds);
        if (mb_strlen($album) > 255) { throw new InvalidArgumentException('Album name is too long.'); }

        if (!ctype_digit($artistId) || (int) $artistId < 1) {
            throw new InvalidArgumentException('Choose a valid artist.');
        }

        // Song and its artist relationship are saved together. ArtistID is
        // stored in OwnsSong, not in the Song entity table.
        $pdo->beginTransaction();
        $statement = $pdo->prepare('INSERT INTO Song (Title, Duration, NumberOfViews, AlbumName) VALUES (:title, :duration, 0, :album)');
        $statement->execute(['title' => $title, 'duration' => $duration, 'album' => $album ?: null]);
        $newSongId = (int) $pdo->lastInsertId();

        $relationship = $pdo->prepare('INSERT INTO OwnsSong (ArtistID, SongID) VALUES (:artist_id, :song_id)');
        $relationship->execute(['artist_id' => (int) $artistId, 'song_id' => $newSongId]);
        $pdo->commit();
        $message = "Song added successfully. Its Song ID is {$newSongId}. Search for its title to confirm it appears.";
        $messageType = 'success';
        $title = '';
        $duration = '';
        $minutes = $seconds = $album = '';
        $artistId = '';
    }
} catch (InvalidArgumentException $exception) {
    $message = $exception->getMessage();
    $messageType = 'error';
} catch (PDOException $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $message = 'The song could not be added. Make sure the selected artist exists and the database is available.';
    $messageType = 'error';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add a Song</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Add a song</h1>
    <p class="intro">This page demonstrates an <code>INSERT</code> into the Song table. The artist must already exist in Artist.</p>
    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>

    <?php if (count($artists) === 0): ?>
        <p class="status error">There are no artists yet. Add at least one artist to the Artist table before adding a song.</p>
    <?php else: ?>
    <form class="form" method="post" action="add_song.php">
        <label for="title">Song title</label>
        <input id="title" name="title" type="text" maxlength="255" value="<?= h($title) ?>" required>

        <label for="album">Album (optional)</label><input id="album" name="album" maxlength="255" value="<?= h($album) ?>">
        <label for="minutes">Duration — minutes</label><input id="minutes" name="minutes" type="number" min="0" max="59" value="<?= h($minutes) ?>" required>
        <label for="seconds">Duration — seconds</label><input id="seconds" name="seconds" type="number" min="0" max="59" value="<?= h($seconds) ?>" required>

        <label for="artist_id">Artist</label>
        <select id="artist_id" name="artist_id" required>
            <option value="">Choose an artist</option>
            <?php foreach ($artists as $artist): ?>
                <option value="<?= (int) $artist['ArtistID'] ?>" <?= (string) $artistId === (string) $artist['ArtistID'] ? 'selected' : '' ?>><?= h($artist['ArtistName']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Add song</button>
    </form>
    <?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
