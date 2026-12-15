<?php
require_once __DIR__ . '/library_helpers.php';
$message = ''; $messageType=''; $playlists=[]; $songs=[]; $genres=[]; $favorites=[];
try {
    $pdo=getDatabaseConnection();
    if (!getCurrentUser($pdo)) throw new InvalidArgumentException('Account not found. Sign out and sign in again.');

    // Bobbi: INSERT into PlaylistSong; ownership checked via CreatesPlaylist.
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        checkLibraryToken();
        $playlistId=readId('playlist_id'); $songId=readId('song_id');
        $pdo->beginTransaction();
        lockMyPlaylist($pdo,$playlistId,$email);
        $q=$pdo->prepare('SELECT SongID FROM Song WHERE SongID=?');
        $q->execute([$songId]);
        if (!$q->fetch()) throw new InvalidArgumentException('Song not found.');
        $q=$pdo->prepare('SELECT SongID FROM PlaylistSong WHERE PlaylistID=? AND SongID=?');
        $q->execute([$playlistId,$songId]);
        if ($q->fetch()) throw new InvalidArgumentException('This song is already in the playlist.');
        $q=$pdo->prepare('SELECT COALESCE(MAX(TrackOrder),0)+1 FROM PlaylistSong WHERE PlaylistID=?');
        $q->execute([$playlistId]);
        $order=$q->fetchColumn();
        $q=$pdo->prepare('INSERT INTO PlaylistSong (PlaylistID,SongID,AddedDate,TrackOrder) VALUES (?,?,CURRENT_DATE,?)');
        $q->execute([$playlistId,$songId,$order]);
        $pdo->commit();
        $message='Song added to your playlist.'; $messageType='success';
    }
    $playlists=myPlaylists($pdo,$email);
    $songs=$pdo->query('SELECT s.SongID,s.Title,a.ArtistName FROM Song s LEFT JOIN OwnsSong o ON o.SongID=s.SongID LEFT JOIN Artist a ON a.ArtistID=o.ArtistID ORDER BY s.Title,a.ArtistName,s.SongID')->fetchAll();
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
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Add song to playlist</title><link rel="stylesheet" href="style.css"></head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow"><a class="back-link" href="index.php">← Song Library</a>
<h1>Add song to playlist</h1><p class="intro">Choose a track and one of your playlists.</p>
<?php if ($message !== ''): ?><p role="status" class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
<p><a class="back-link" href="create_playlist.php">＋ Create a playlist</a></p><?php if (!$playlists): ?><p>You do not own a playlist yet. Create one first.</p><?php elseif (!$songs): ?><p>No songs found. Import the song seed file.</p><?php else: ?><form class="form" method="post" action="add_song_to_playlist.php"><?php libraryToken(); ?><label for="playlist_id">Playlist</label><select id="playlist_id" name="playlist_id" required><option value="">Choose a playlist</option><?php showLibraryOptions($playlists,'PlaylistID','Title'); ?></select><label for="song_id">Song</label><select id="song_id" name="song_id" required><option value="">Choose a song</option><?php foreach($songs as $song): ?><option value="<?= (int)$song['SongID'] ?>"><?= h($song['Title']) ?> — <?= h($song['ArtistName'] ?? 'Unknown artist') ?></option><?php endforeach; ?></select><button type="submit">Add Song</button></form><?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer></body></html>
