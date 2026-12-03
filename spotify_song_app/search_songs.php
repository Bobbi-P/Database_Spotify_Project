<?php
require_once __DIR__ . '/db.php';
$title = trim($_GET['title'] ?? '');
$songs = [];
$errorMessage = '';

if ($title !== '') {
    try {
        $pdo = getDatabaseConnection();
        $sql = 'SELECT s.SongID, s.Title, s.Duration, s.NumberOfViews, a.ArtistName
                FROM Song AS s
                JOIN OwnsSong AS os ON os.SongID = s.SongID
                JOIN Artist AS a ON a.ArtistID = os.ArtistID
                WHERE s.Title LIKE :title
                ORDER BY s.Title';
        $statement = $pdo->prepare($sql);
        $statement->execute(['title' => '%' . $title . '%']);
        $songs = $statement->fetchAll();
    } catch (PDOException $exception) {
        $errorMessage = 'The search could not be completed. Check the database connection and table names.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Songs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Search songs</h1>
    <p class="intro">Enter part or all of a song title. This page demonstrates a prepared <code>SELECT</code> query.</p>
    <form class="form" method="get" action="search_songs.php">
        <label for="title">Song title</label>
        <input id="title" name="title" type="search" maxlength="255" value="<?= h($title) ?>" placeholder="Example: Yellow" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($errorMessage !== ''): ?>
        <p class="status error"><?= h($errorMessage) ?></p>
    <?php elseif ($title !== '' && count($songs) === 0): ?>
        <p class="status">No matching songs found.</p>
    <?php elseif (count($songs) > 0): ?>
        <h2>Results</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Play</th><th>Title</th><th>Artist</th><th>Duration</th><th>Plays</th></tr></thead>
            <tbody>
            <?php foreach ($songs as $song): ?>
                <tr>
                    <td><a class="green-button" href="record_song_view.php?song_id=<?= (int)$song['SongID'] ?>" aria-label="Record a listen">▶</a></td>
                    <td><?= h($song['Title']) ?></td>
                    <td><?= h($song['ArtistName']) ?></td>
                    <td><?= h($song['Duration']) ?></td>
                    <td><?= number_format((int) $song['NumberOfViews']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
