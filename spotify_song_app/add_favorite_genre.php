<?php
require_once __DIR__ . '/library_helpers.php';
$message = ''; $messageType=''; $playlists=[]; $songs=[]; $genres=[]; $favorites=[];
try {
    $pdo=getDatabaseConnection();
    if (!getCurrentUser($pdo)) throw new InvalidArgumentException('Account not found. Sign out and sign in again.');

    // David: INSERT into Favorites.
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        checkLibraryToken(); $id=readId('genre_id');
        try {
            $q=$pdo->prepare('INSERT INTO Favorites (UserEmail,GenreID,FavoriteDate) VALUES (?,?,CURRENT_DATE)');
            $q->execute([$email,$id]);
            $message='Genre saved.'; $messageType='success';
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1]??0)===1062) throw new InvalidArgumentException('Already in your favorites.');
            throw $e;
        }
    }
    $genres=$pdo->query('SELECT GenreID,GenreName FROM Genre ORDER BY GenreName')->fetchAll();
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
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Add favorite genre</title><link rel="stylesheet" href="style.css"></head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow"><a class="back-link" href="index.php">← Song Library</a>
<h1>Add favorite genre</h1><p class="intro">Save a genre to your own music preferences.</p>
<?php if ($message !== ''): ?><p role="status" class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>
<?php if ($genres): ?><form class="form" method="post" action="add_favorite_genre.php"><?php libraryToken(); ?><label for="genre_id">Genre</label><select id="genre_id" name="genre_id" required><option value="">Choose a genre</option><?php showLibraryOptions($genres,"GenreID","GenreName"); ?></select><button type="submit">Save favorite</button></form><?php else: ?><p>Import the genre seed file first.</p><?php endif; ?><?php if ($favorites): ?><div class="table-wrap"><table><thead><tr><th>Genre</th><th>Description</th><th>Date added</th></tr></thead><tbody><?php foreach($favorites as $g): ?><tr><td><?= h($g['GenreName']) ?></td><td><?= h($g['Description']) ?></td><td><?= h($g['FavoriteDate']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p>No favorite genres saved yet.</p><?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer></body></html>
