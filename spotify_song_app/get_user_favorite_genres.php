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

        $pdo = getDatabaseConnection();
        // Perform the database operation.
        $query = $pdo->prepare('SELECT g.GenreID, g.GenreName, g.Description FROM Favorites f JOIN Genre g ON f.GenreID = g.GenreID WHERE f.UserEmail = ? ORDER BY g.GenreName');
        $query->execute([$email]);
        $results = $query->fetchAll();
        $message = $results ? 'Favorite genres found.' : 'No favorite genres found.';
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
    <title>Get favorite genres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Get favorite genres</h1>
    <?php if ($message !== ''): ?>
        <p class="status <?= h($messageType) ?>"><?= h($message) ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="get_user_favorite_genres.php">
        <label for="user_email">Email address</label>
        <input id="user_email" name="user_email" type="email" required>
        <button type="submit">Get Favorite Genres</button>
    </form>
    <?php if ($results): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Genre</th><th>Description</th></tr></thead>
            <tbody>
            <?php foreach ($results as $genre): ?>
                <tr><td><?= h($genre['GenreID']) ?></td><td><?= h($genre['GenreName']) ?></td><td><?= h($genre['Description']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
