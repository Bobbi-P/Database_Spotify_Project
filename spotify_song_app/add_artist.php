<?php
// Danny Munoz - Artist Function 2 (INSERT)
require_once __DIR__ . '/db.php';

$artistName = trim($_POST['artist_name'] ?? '');
$country = trim($_POST['country'] ?? '');
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($artistName === '' || mb_strlen($artistName) > 255) {
            throw new InvalidArgumentException('Enter an artist name with 1 to 255 characters.');
        }
        if (mb_strlen($country) > 100) {
            throw new InvalidArgumentException('Country must be 100 characters or fewer.');
        }

        $pdo = getDatabaseConnection();
        $statement = $pdo->prepare(
            'INSERT INTO Artist (ArtistName, Country) VALUES (:name, :country)'
        );
        $statement->execute([
            'name' => $artistName,
            'country' => $country !== '' ? $country : null,
        ]);

        $newArtistId = (int) $pdo->lastInsertId();
        $message = "Artist added. Artist ID: {$newArtistId}.";
        $messageType = 'success';
        $artistName = '';
        $country = '';
    } catch (InvalidArgumentException $exception) {
        $message = $exception->getMessage();
        $messageType = 'error';
    } catch (PDOException $exception) {
        $message = 'Artist could not be added. That artist name may already exist, or the database may be unavailable.';
        $messageType = 'error';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add an Artist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow">
    <a class="back-link" href="list_artists.php">← Artists</a>
    <h1>Add an artist</h1>
    <p class="intro">Add an artist to the Artist table. Monthly listeners start at zero.</p>

    <?php if ($message !== ''): ?>
        <p class="status <?= h($messageType) ?>"><?= h($message) ?></p>
    <?php endif; ?>

    <form class="form" method="post" action="add_artist.php">
        <label for="artist_name">Artist name</label>
        <input id="artist_name" name="artist_name" type="text" maxlength="255" value="<?= h($artistName) ?>" required>

        <label for="country">Country (optional)</label>
        <input id="country" name="country" type="text" maxlength="100" value="<?= h($country) ?>">

        <button type="submit">Add artist</button>
    </form>
</main>
</div>
</body>
</html>
