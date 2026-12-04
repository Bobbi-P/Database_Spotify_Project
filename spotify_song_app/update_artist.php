<?php
// Danny Munoz - Artist Function 3 (UPDATE)
require_once __DIR__ . '/db.php';

$artistId = $_POST['artist_id'] ?? $_GET['artist_id'] ?? '';
$artistName = trim($_POST['artist_name'] ?? '');
$country = trim($_POST['country'] ?? '');
$message = '';
$messageType = '';
$artists = [];
$selectedArtist = null;

try {
    $pdo = getDatabaseConnection();
    $artists = $pdo->query('SELECT ArtistID, ArtistName, Country FROM Artist ORDER BY ArtistName')->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $validId = filter_var($artistId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($validId === false) {
            throw new InvalidArgumentException('Choose a valid artist.');
        }
        if ($artistName === '' || mb_strlen($artistName) > 255) {
            throw new InvalidArgumentException('Enter an artist name with 1 to 255 characters.');
        }
        if (mb_strlen($country) > 100) {
            throw new InvalidArgumentException('Country must be 100 characters or fewer.');
        }

        $exists = $pdo->prepare('SELECT ArtistID FROM Artist WHERE ArtistID = :id');
        $exists->execute(['id' => $validId]);
        if (!$exists->fetch()) {
            throw new InvalidArgumentException('That artist was not found.');
        }

        $update = $pdo->prepare(
            'UPDATE Artist SET ArtistName = :name, Country = :country WHERE ArtistID = :id'
        );
        $update->execute([
            'name' => $artistName,
            'country' => $country !== '' ? $country : null,
            'id' => $validId,
        ]);
        $message = 'Artist details updated successfully.';
        $messageType = 'success';
    }

    if ($artistId !== '' && ctype_digit((string) $artistId)) {
        $find = $pdo->prepare('SELECT ArtistID, ArtistName, Country FROM Artist WHERE ArtistID = :id');
        $find->execute(['id' => (int) $artistId]);
        $selectedArtist = $find->fetch() ?: null;
    }

    if ($selectedArtist && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $artistName = $selectedArtist['ArtistName'];
        $country = $selectedArtist['Country'] ?? '';
    }
} catch (InvalidArgumentException $exception) {
    $message = $exception->getMessage();
    $messageType = 'error';
} catch (PDOException $exception) {
    $message = 'Artist details could not be saved. The name may already be in use, or the database may be unavailable.';
    $messageType = 'error';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update an Artist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . '/navigation.php'; ?>
<main class="container narrow">
    <a class="back-link" href="list_artists.php">← Artists</a>
    <h1>Update an artist</h1>
    <p class="intro">Choose an artist, then update the name or country.</p>

    <?php if ($message !== ''): ?>
        <p class="status <?= h($messageType) ?>"><?= h($message) ?></p>
    <?php endif; ?>

    <?php if (!$artists): ?>
        <p class="empty">There are no artists to update yet. <a href="add_artist.php">Add one first.</a></p>
    <?php else: ?>
        <form class="form" method="get" action="update_artist.php">
            <label for="choose_artist">Artist</label>
            <select id="choose_artist" name="artist_id" required>
                <option value="">Choose an artist</option>
                <?php foreach ($artists as $artist): ?>
                    <option value="<?= (int) $artist['ArtistID'] ?>" <?= (string) $artistId === (string) $artist['ArtistID'] ? 'selected' : '' ?>><?= h($artist['ArtistName']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Load artist</button>
        </form>

        <?php if ($selectedArtist || $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <form class="form" method="post" action="update_artist.php">
                <input type="hidden" name="artist_id" value="<?= h((string) $artistId) ?>">
                <label for="artist_name">Artist name</label>
                <input id="artist_name" name="artist_name" type="text" maxlength="255" value="<?= h($artistName) ?>" required>

                <label for="country">Country (optional)</label>
                <input id="country" name="country" type="text" maxlength="100" value="<?= h($country) ?>">

                <button type="submit">Save changes</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</main>
</div>
</body>
</html>
