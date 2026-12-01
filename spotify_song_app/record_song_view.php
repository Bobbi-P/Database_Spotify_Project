<?php
require_once __DIR__ . '/db.php';
$songId = trim($_POST['song_id'] ?? '');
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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Record a Song Play</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Record a play</h1>
    <p class="intro">Enter a Song ID to increase its NumberOfViews by one. This page demonstrates an <code>UPDATE</code>.</p>
    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
    <form class="form" method="post" action="record_song_view.php">
        <label for="song_id">Song ID</label>
        <input id="song_id" name="song_id" type="number" min="1" step="1" value="<?= h($songId) ?>" required>
        <button type="submit">Record play</button>
    </form>
    <p class="small-note">Find a Song ID on the search page. After recording a play, search for that song again to see the new count.</p>
</main>
</body>
</html>
