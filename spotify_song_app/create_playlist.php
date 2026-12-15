<?php
require_once __DIR__ . '/library_helpers.php';
$message = ''; $messageType=''; $playlists=[]; $songs=[]; $genres=[]; $favorites=[];
try {
    $pdo=getDatabaseConnection();
    if (!getCurrentUser($pdo)) throw new InvalidArgumentException('Account not found. Sign out and sign in again.');

    // Insert the playlist entity and owner relationship atomically.
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        checkLibraryToken(); $title=validPlaylistTitle();
        $pdo->beginTransaction();
        $q=$pdo->prepare("INSERT INTO Playlist (Title,Visibility) VALUES (?,'Private')");
        $q->execute([$title]); $id=(int)$pdo->lastInsertId();
        $q=$pdo->prepare('INSERT INTO CreatesPlaylist (PlaylistID,UserEmail) VALUES (?,?)');
        $q->execute([$id,$email]); $pdo->commit();
        header('Location: add_song_to_playlist.php',true,303); exit;
    }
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
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create playlist</title><link rel="stylesheet" href="style.css"></head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow"><a class="back-link" href="index.php">← Song Library</a>
<h1>Create playlist</h1><p class="intro">Give your new playlist a name.</p>
<?php if ($message !== ''): ?><p role="status" class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
<form class="form" method="post" action="create_playlist.php"><?php libraryToken(); ?><label for="title">Playlist name</label><input id="title" name="title" maxlength="255" required><button type="submit">Create playlist</button></form>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer></body></html>
