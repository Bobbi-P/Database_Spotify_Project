<?php
require_once __DIR__ . '/library_helpers.php';
$message = ''; $messageType=''; $playlists=[]; $songs=[]; $genres=[]; $favorites=[];
try {
    $pdo=getDatabaseConnection();
    if (!getCurrentUser($pdo)) throw new InvalidArgumentException('Account not found. Sign out and sign in again.');

    // David: DELETE only the PlaylistSong relationship.
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        checkLibraryToken();
        $raw=$_POST['track']??'';
        if (!is_string($raw) || !preg_match('/^([1-9][0-9]*):([1-9][0-9]*)$/D',$raw,$m)) throw new InvalidArgumentException('Choose a track.');
        $pid=(int)$m[1]; $sid=(int)$m[2];
        $pdo->beginTransaction(); lockMyPlaylist($pdo,$pid,$email);
        $q=$pdo->prepare('DELETE FROM PlaylistSong WHERE PlaylistID=? AND SongID=?');
        $q->execute([$pid,$sid]); $removed=$q->rowCount(); $pdo->commit();
        $message=$removed?'Song removed.':'Song no longer in this playlist.'; $messageType=$removed?'success':'error';
    }
    $q=$pdo->prepare('SELECT p.PlaylistID,p.Title AS PlaylistTitle,s.SongID,s.Title,a.ArtistName FROM CreatesPlaylist c JOIN Playlist p ON p.PlaylistID=c.PlaylistID JOIN PlaylistSong ps ON ps.PlaylistID=p.PlaylistID JOIN Song s ON s.SongID=ps.SongID LEFT JOIN OwnsSong o ON o.SongID=s.SongID LEFT JOIN Artist a ON a.ArtistID=o.ArtistID WHERE c.UserEmail=? ORDER BY p.Title,ps.TrackOrder');
    $q->execute([$email]); $songs=$q->fetchAll();
} catch (InvalidArgumentException $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    $message=$e->getMessage(); $messageType='error';
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    $message='Database operation failed. Check the database connection and schema.'; $messageType='error';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Remove song from playlist</title><link rel="stylesheet" href="style.css"></head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow"><a class="back-link" href="index.php">← Song Library</a>
<h1>Remove song from playlist</h1><p class="intro">Choose a track from one of your playlists. The original song stays in the catalog.</p>
<?php if ($message !== ''): ?><p role="status" class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
<?php if ($songs): ?><form class="form" method="post" action="remove_song_from_playlist.php"><?php libraryToken(); ?><label for="track">Playlist and track</label><select id="track" name="track" required><option value="">Choose a track</option><?php foreach($songs as $song): ?><option value="<?= (int)$song["PlaylistID"] ?>:<?= (int)$song["SongID"] ?>"><?= h($song["PlaylistTitle"]) ?> — <?= h($song["Title"]) ?> (<?= h($song["ArtistName"]??"Unknown artist") ?>)</option><?php endforeach; ?></select><button type="submit">Remove song</button></form><?php else: ?><p>No songs in your playlists. <a href="add_song_to_playlist.php">Add songs</a>.</p><?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer></body></html>
