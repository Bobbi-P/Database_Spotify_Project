<?php
require_once __DIR__ . '/db.php';
$title = trim($_POST['title'] ?? '');
$duration = trim($_POST['duration'] ?? '');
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
        if (!preg_match('/^\d{1,3}:[0-5]\d:[0-5]\d$/', $duration)) {
            throw new InvalidArgumentException('Enter the duration as hours:minutes:seconds, for example 00:03:45.');
        }
        if (!ctype_digit($artistId) || (int) $artistId < 1) {
            throw new InvalidArgumentException('Choose a valid artist.');
        }

        // Song and its artist relationship are saved together. ArtistID is
        // stored in OwnsSong, not in the Song entity table.
        $pdo->beginTransaction();
        $statement = $pdo->prepare('INSERT INTO Song (Title, Duration, NumberOfViews) VALUES (:title, :duration, 0)');
        $statement->execute(['title' => $title, 'duration' => $duration]);
        $newSongId = (int) $pdo->lastInsertId();

        $relationship = $pdo->prepare('INSERT INTO OwnsSong (ArtistID, SongID) VALUES (:artist_id, :song_id)');
        $relationship->execute(['artist_id' => (int) $artistId, 'song_id' => $newSongId]);
        $pdo->commit();
        $message = "Song added successfully. Its Song ID is {$newSongId}. Search for its title to confirm it appears.";
        $messageType = 'success';
        $title = '';
        $duration = '';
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
<body>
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

        <label for="duration">Duration (HH:MM:SS)</label>
        <input id="duration" name="duration" type="text" inputmode="numeric" pattern="\d{1,3}:[0-5]\d:[0-5]\d" placeholder="00:03:45" value="<?= h($duration) ?>" required>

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
</main>
</body>
</html>
