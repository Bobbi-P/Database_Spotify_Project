<?php
// David Arosemena, Developer 3. SELECT: list the songs in a playlist.
require_once __DIR__ . '/db.php';
$input = $_GET['playlist_id'] ?? '';
$playlistId = is_string($input) ? trim($input) : '';
$email = isUserSignedIn() ? $_SESSION['user_email'] : '';
$playlistTitle = '';
$songs = [];
$playlists = [];
$message = '';
$messageType = '';

try {
    $pdo = getDatabaseConnection();
    $q = $pdo->prepare("SELECT p.PlaylistID,p.Title FROM Playlist p LEFT JOIN CreatesPlaylist c ON c.PlaylistID=p.PlaylistID WHERE p.Visibility='Public' OR c.UserEmail=? ORDER BY p.Title");
    $q->execute([$email]); $playlists=$q->fetchAll();

    if ($playlistId !== '') {
        if (!ctype_digit($playlistId) || (int) $playlistId < 1) {
            throw new InvalidArgumentException('Choose a valid playlist.');
        }

        $check = $pdo->prepare("SELECT p.Title FROM Playlist p LEFT JOIN CreatesPlaylist c ON c.PlaylistID=p.PlaylistID WHERE p.PlaylistID=? AND (p.Visibility='Public' OR c.UserEmail=?)");
        $check->execute([(int)$playlistId,$email]);
        $playlist = $check->fetch();
        if (!$playlist) {
            throw new InvalidArgumentException('No playlist was found with that ID.');
        }
        $playlistTitle = $playlist['Title'];

        // Songs are linked to playlists through the PlaylistSong relationship table.
        $statement = $pdo->prepare(
            'SELECT s.SongID, s.Title, s.Duration, ps.TrackOrder, ps.AddedDate
             FROM PlaylistSong AS ps
             JOIN Song AS s ON s.SongID = ps.SongID
             WHERE ps.PlaylistID = :playlist_id
             ORDER BY ps.TrackOrder'
        );
        $statement->execute(['playlist_id' => (int) $playlistId]);
        $songs = $statement->fetchAll();

        if (count($songs) === 0) {
            $message = 'This playlist is empty.';
            $messageType = '';
        }
    }
} catch (InvalidArgumentException $exception) {
    $message = $exception->getMessage();
    $messageType = 'error';
} catch (PDOException $exception) {
    $message = 'The playlist could not be loaded. Check the database connection and table names.';
    $messageType = 'error';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Playlist Songs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>View a playlist</h1><p><a class="back-link" href="create_playlist.php">＋ Create a playlist</a></p>
    <p class="intro">Choose a playlist to see its songs in track order. This page demonstrates a <code>SELECT</code> that joins the <code>PlaylistSong</code> relationship table with Song.</p>

    <form class="form" method="get" action="view_playlist_songs.php">
        <label for="playlist_id">Playlist</label>
        <select id="playlist_id" name="playlist_id" required>
            <option value="">Choose a playlist</option>
            <?php foreach ($playlists as $option): ?>
                <option value="<?= (int) $option['PlaylistID'] ?>" <?= $playlistId === (string) $option['PlaylistID'] ? 'selected' : '' ?>><?= h($option['Title']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">View playlist</button>
    </form>

    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>

    <?php if (count($songs) > 0): ?>
        <h2><?= h($playlistTitle) ?></h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Track</th><th>Title</th><th>Duration</th><th>Added</th></tr></thead>
            <tbody>
            <?php foreach ($songs as $song): ?>
                <tr>
                    <td><?= (int) $song['TrackOrder'] ?></td>
                    
                    <td><?= h($song['Title']) ?></td>
                    <td><?= h($song['Duration']) ?></td>
                    <td><?= h($song['AddedDate']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
