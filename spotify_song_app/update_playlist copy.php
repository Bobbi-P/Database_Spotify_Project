<?php
require_once __DIR__ . '/library_helpers.php';
$message = ''; $messageType=''; $playlists=[]; $songs=[]; $genres=[]; $favorites=[];
try {
    $pdo=getDatabaseConnection();
    if (!getCurrentUser($pdo)) throw new InvalidArgumentException('Account not found. Sign out and sign in again.');

    // Bobbi: UPDATE Playlist.
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        checkLibraryToken();
        $id=readId('playlist_id'); $title=validPlaylistTitle();
        $pdo->beginTransaction(); lockMyPlaylist($pdo,$id,$email);
        $q=$pdo->prepare('UPDATE Playlist SET Title=? WHERE PlaylistID=?');
        $q->execute([$title,$id]); $pdo->commit();
        $message='Playlist title updated.'; $messageType='success';
    }
    $playlists=myPlaylists($pdo,$email);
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
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Rename playlist</title><link rel="stylesheet" href="style.css"></head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow"><a class="back-link" href="index.php">← Song Library</a>
<h1>Rename playlist</h1><p class="intro">Choose a playlist from your library.</p>
<?php if ($message !== ''): ?><p role="status" class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
<p><a class="back-link" href="create_playlist.php">＋ Create a playlist</a></p><?php if ($playlists): ?><form class="form" method="post" action="update_playlist.php"><?php libraryToken(); ?><label for="playlist_id">Playlist</label><select id="playlist_id" name="playlist_id" required><option value="">Choose a playlist</option><?php showLibraryOptions($playlists,'PlaylistID','Title'); ?></select><label for="title">New playlist title</label><input id="title" name="title" maxlength="255" required><button type="submit">Save title</button></form><?php else: ?><p>Create a playlist first.</p><?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer></body></html>
