<?php
// Danny Munoz - Artist Function 1 (SELECT)
require_once __DIR__ . '/db.php';

$search = trim($_GET['q'] ?? '');
$artists = [];
$error = '';

try {
    $pdo = getDatabaseConnection();
    $statement = $pdo->prepare(
        'SELECT a.ArtistID, a.ArtistName, a.Country, a.MonthlyListeners,
                COUNT(DISTINCT o.SongID) AS SongCount
         FROM Artist a
         LEFT JOIN OwnsSong o ON o.ArtistID = a.ArtistID
         WHERE (:search = \'\' OR a.ArtistName LIKE :artist_pattern OR a.Country LIKE :country_pattern)
         GROUP BY a.ArtistID, a.ArtistName, a.Country, a.MonthlyListeners
         ORDER BY a.ArtistName'
    );
    $statement->execute([
        'search' => $search,
        'artist_pattern' => '%' . $search . '%',
        'country_pattern' => '%' . $search . '%',
    ]);
    $artists = $statement->fetchAll();
} catch (PDOException $exception) {
    $error = 'Artists could not be loaded. Check the database connection and setup.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artists</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Artists</h1>
    <p class="intro">Browse artists and see how many songs are linked to each one.</p>

    <form class="form" method="get" action="list_artists.php">
        <label for="q">Search by artist or country</label>
        <input id="q" name="q" type="search" maxlength="100" value="<?= h($search) ?>">
        <button type="submit">Search</button>
    </form>

    <p><a class="green-button" href="add_artist.php">Add an artist</a></p>

    <?php if ($error !== ''): ?>
        <p class="status error"><?= h($error) ?></p>
    <?php elseif (!$artists): ?>
        <p class="empty">No artists match that search.</p>
    <?php else: ?>
        <div class="album-grid">
            <?php foreach ($artists as $artist): ?>
                <article class="album">
                    <div class="cover"><span>♫</span></div>
                    <strong><?= h($artist['ArtistName']) ?></strong>
                    <small><?= h($artist['Country'] ?: 'Country not listed') ?></small>
                    <small><?= number_format((int) $artist['SongCount']) ?> songs</small>
                    <a href="update_artist.php?artist_id=<?= (int) $artist['ArtistID'] ?>">Edit artist</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</div>
</body>
</html>
