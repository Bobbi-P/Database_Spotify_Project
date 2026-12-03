<?php
// David Arosemena, Developer 3. INSERT: add a row to the Favorites relationship table.
require_once __DIR__ . '/db.php';
$selectedEmail = trim($_POST['user_email'] ?? '');
$genreId = trim($_POST['genre_id'] ?? '');
$message = '';
$messageType = '';
$users = [];
$genres = [];
$favorites = [];

try {
    $pdo = getDatabaseConnection();
    $users = $pdo->query('SELECT Email, Username FROM `User` ORDER BY Username')->fetchAll();
    $genres = $pdo->query('SELECT GenreID, GenreName FROM Genre ORDER BY GenreName')->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!filter_var($selectedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Choose a valid account email.');
        }
        if (!ctype_digit($genreId) || (int) $genreId < 1) {
            throw new InvalidArgumentException('Choose a valid genre.');
        }

        try {
            // User N:M Genre. Both foreign keys live in Favorites, not in the entity tables.
            $statement = $pdo->prepare(
                'INSERT INTO Favorites (UserEmail, GenreID, FavoriteDate)
                 VALUES (:email, :genre_id, CURRENT_DATE)'
            );
            $statement->execute(['email' => $selectedEmail, 'genre_id' => (int) $genreId]);
            $message = 'Genre added to favorites.';
            $messageType = 'success';
        } catch (PDOException $exception) {
            $code = $exception->errorInfo[1] ?? null;
            if ($code === 1062) {
                throw new InvalidArgumentException('That genre is already in this user\'s favorites.');
            }
            if ($code === 1452) {
                throw new InvalidArgumentException('That user or genre does not exist.');
            }
            throw $exception;
        }
    }
} catch (InvalidArgumentException $exception) {
    $message = $exception->getMessage();
    $messageType = 'error';
} catch (PDOException $exception) {
    $message = 'The favorite could not be saved. Check the database connection and Favorites table.';
    $messageType = 'error';
}

// Show the user's favorites so the class can see the inserted row.
if (isset($pdo) && filter_var($selectedEmail, FILTER_VALIDATE_EMAIL)) {
    try {
        $list = $pdo->prepare(
            'SELECT g.GenreName, f.FavoriteDate
             FROM Favorites AS f
             JOIN Genre AS g ON g.GenreID = f.GenreID
             WHERE f.UserEmail = :email
             ORDER BY f.FavoriteDate DESC, g.GenreName'
        );
        $list->execute(['email' => $selectedEmail]);
        $favorites = $list->fetchAll();
    } catch (PDOException $exception) {
        $favorites = [];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add a Favorite Genre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Add a favorite genre</h1>
    <p class="intro">Save a genre to a user's favorites. This page demonstrates an <code>INSERT</code> into the <code>Favorites</code> relationship table.</p>
    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>

    <?php if (count($users) === 0 || count($genres) === 0): ?>
        <p class="status error">The User and Genre tables both need at least one row before a favorite can be added.</p>
    <?php else: ?>
    <form class="form" method="post" action="add_favorite_genre.php">
        <label for="user_email">Account</label>
        <select id="user_email" name="user_email" required>
            <option value="">Choose an account</option>
            <?php foreach ($users as $user): ?>
                <option value="<?= h($user['Email']) ?>" <?= $selectedEmail === $user['Email'] ? 'selected' : '' ?>><?= h($user['Username']) ?> — <?= h($user['Email']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="genre_id">Genre</label>
        <select id="genre_id" name="genre_id" required>
            <option value="">Choose a genre</option>
            <?php foreach ($genres as $genre): ?>
                <option value="<?= (int) $genre['GenreID'] ?>" <?= $genreId === (string) $genre['GenreID'] ? 'selected' : '' ?>><?= h($genre['GenreName']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Add favorite</button>
    </form>
    <?php endif; ?>

    <?php if (count($favorites) > 0): ?>
        <h2>Current favorites</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Genre</th><th>Date added</th></tr></thead>
            <tbody>
            <?php foreach ($favorites as $favorite): ?>
                <tr><td><?= h($favorite['GenreName']) ?></td><td><?= h($favorite['FavoriteDate']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
