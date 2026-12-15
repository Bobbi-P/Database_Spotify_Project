<?php
require_once __DIR__ . '/library_helpers.php';
$message = ''; $messageType=''; $playlists=[]; $songs=[]; $genres=[]; $favorites=[];
try {
    $pdo=getDatabaseConnection();
    if (!getCurrentUser($pdo)) throw new InvalidArgumentException('Account not found. Sign out and sign in again.');

    // Bobbi: SELECT favorite genres for the session user.
    $favorites=myFavorites($pdo,$email);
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
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Your favorite genres</title><link rel="stylesheet" href="style.css"></head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow"><a class="back-link" href="index.php">← Song Library</a>
<h1>Your favorite genres</h1><p class="intro">Genres saved to your signed-in account.</p>
<?php if ($message !== ''): ?><p role="status" class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
<p><a class="back-link" href="add_favorite_genre.php">＋ Add a favorite genre</a></p><?php if ($favorites): ?><div class="table-wrap"><table><thead><tr><th>Genre</th><th>Description</th><th>Date added</th></tr></thead><tbody><?php foreach($favorites as $g): ?><tr><td><?= h($g['GenreName']) ?></td><td><?= h($g['Description']) ?></td><td><?= h($g['FavoriteDate']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p>No favorite genres saved yet.</p><?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer></body></html>
