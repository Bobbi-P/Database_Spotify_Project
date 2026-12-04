<?php
// Developer: Travis Matos
// Function 2.2: Record Song View
// SQL Operation: UPDATE
// Purpose: Increase the number of views for a selected song by one.

// Import the database connection and helper functions.
require_once __DIR__ . '/db.php';

// Retrieve the Song ID from the submitted form or URL.
// POST receives the Song ID when the user submits the form.
// GET receives the Song ID when coming from the search page.
$input = $_POST['song_id'] ?? $_GET['song_id'] ?? '';

// Make sure the input is a string before removing extra spaces.
$songId = is_string($input) ? trim($input) : '';

// Store success or error messages.
$message = '';

// Determines whether the message is a success or an error.
$messageType = '';

// Only update the database when the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate the Song ID.
    // ctype_digit() checks that the input contains only numbers.
    // The Song ID must also be greater than zero.
    if (!ctype_digit($songId) || (int) $songId < 1) {

        // Display an error if the Song ID is invalid.
        $message = 'Enter a positive numeric Song ID.';
        $messageType = 'error';

    } else {

        try {

            // Establish a connection to the MySQL database.
            $pdo = getDatabaseConnection();

            // UPDATE modifies an existing record in the Song table.
            // NumberOfViews + 1 increases the current view count by one.
            // WHERE ensures that only the selected song is updated.
            $sql = 'UPDATE Song
                    SET NumberOfViews = NumberOfViews + 1
                    WHERE SongID = :song_id';

            // Prepare the SQL statement to prevent SQL injection.
            $statement = $pdo->prepare($sql);

            // Execute the UPDATE statement using the selected Song ID.
            // Convert the Song ID into an integer.
            $statement->execute([
                'song_id' => (int) $songId
            ]);

            // rowCount() returns the number of affected database rows.
            // If one row was updated, the operation was successful.
            if ($statement->rowCount() === 1) {

                // Display a success message to the user.
                $message = "Play recorded for Song ID {$songId}. Search for the song to see its updated play count.";

                $messageType = 'success';

                // Clear the selected song after a successful update.
                $songId = '';

            } else {

                // Display an error if the Song ID does not exist.
                $message = 'No song was found with that Song ID.';
                $messageType = 'error';
            }

        } catch (PDOException $exception) {

            // Handle database connection or SQL errors.
            // Do not display sensitive technical database information.
            $message = 'The play could not be recorded. Check the database connection and Song table.';

            $messageType = 'error';
        }
    }
}

// Create an empty array to store available songs.
$choices = [];

try {

    // Retrieve all available songs for the dropdown menu.
    // SELECT retrieves the song ID, title, views, and artist name.
    // LEFT JOIN connects songs to their associated artists.
    // LEFT JOIN also allows songs without an artist to appear.
    // ORDER BY sorts the songs alphabetically by title.

    $sql = 'SELECT
                s.SongID,
                s.Title,
                s.NumberOfViews,
                a.ArtistName
            FROM Song AS s
            LEFT JOIN OwnsSong AS o
                ON o.SongID = s.SongID
            LEFT JOIN Artist AS a
                ON a.ArtistID = o.ArtistID
            ORDER BY s.Title ASC';

    // Execute the SELECT query and retrieve all available songs.
    $choices = getDatabaseConnection()
        ->query($sql)
        ->fetchAll();

} catch (PDOException $exception) {

    // Display an error if the song library cannot be loaded.
    $message = 'Could not load the song library.';
    $messageType = 'error';
}
?>

<!doctype html>
<html lang="en">

<head>

    <!-- Allow the website to display special characters. -->
    <meta charset="utf-8">

    <!-- Make the website responsive on different screen sizes. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Title displayed on the browser tab. -->
    <title>Record a Song Play | Spotify</title>

    <!-- Import the team's existing Spotify stylesheet. -->
    <link rel="stylesheet" href="style.css">

</head>

<body class="music-app subpage">

<!-- Import the shared navigation menu. -->
<?php require __DIR__ . '/navigation.php'; ?>

<!-- Main content of the Record Song View page. -->
<main class="container narrow">

    <!-- Return to the main Spotify song library. -->
    <a class="back-link" href="index.php">
        ← Song Library
    </a>

    <!-- Page heading. -->
    <h1>Record a Song Play</h1>

    <!-- Explain the purpose of this function. -->
    <p class="intro">
        Choose a song to record one simulated listen
        and increase its total number of views.
    </p>

    <!-- Check whether a success or error message exists. -->
    <?php if ($message !== ''): ?>

        <!--
            Display the message.
            messageType determines the CSS styling.
            h() safely displays the message in HTML.
        -->
        <p class="status <?= h($messageType) ?>">
            <?= h($message) ?>
        </p>

    <?php endif; ?>

    <!--
        Create a form for recording a song view.
        POST is used because this operation changes the database.
        The form submits to record_song_view.php.
    -->
    <form class="form" method="post" action="record_song_view.php">

        <!-- Label for the song selection dropdown. -->
        <label for="song_id">Choose a Song</label>

        <!--
            Dropdown menu containing all available songs.
            required makes the user select a song before submitting.
        -->
        <select id="song_id" name="song_id" required>

            <!-- Default dropdown option. -->
            <option value="">Choose a track</option>

            <!-- Loop through every song retrieved from the database. -->
            <?php foreach ($choices as $choice): ?>

                <!--
                    The option value contains the unique Song ID.

                    The selected condition automatically selects
                    a song when coming from the search page.

                    Display the song title, artist, and current views.
                -->
                <option
                    value="<?= (int) $choice['SongID'] ?>"
                    <?= $songId === (string) $choice['SongID']
                        ? 'selected'
                        : '' ?>
                >

                    <?= h($choice['Title']) ?>

                    —

                    <?= h($choice['ArtistName'] ?? 'Unknown artist') ?>

                    (<?= number_format((int) $choice['NumberOfViews']) ?> plays)

                </option>

            <!-- End the loop after displaying all available songs. -->
            <?php endforeach; ?>

        </select>

        <!--
            Submit the form.
            PHP will execute the UPDATE statement.
        -->
        <button type="submit">
            Record Play
        </button>

        <!-- Link back to Function 2.1 to check the updated views. -->
        <a class="back-link" href="search_songs.php">
            Search Songs
        </a>

    </form>

    <!-- Explain that the website does not stream actual music. -->
    <p class="small-note">
        This classroom demo records a listen without streaming audio.
    </p>

    <!-- Display the developer responsible for this function. -->
    <p class="intro">
        Function 2.2 — Developed by Travis Matos
    </p>

</main>

<!-- Close the app layout opened by navigation.php. -->
</div>

<!-- Spotify-style footer and music player navigation. -->
<footer class="player">

    <!-- Display music library information. -->
    <div class="player-track">

        <!-- Music icon. -->
        <span class="mini-cover heart">♫</span>

        <div>
            <strong>Music Library</strong>
            <small>Class demo · No audio streaming</small>
        </div>

    </div>

    <!-- Link to the Record Song View page. -->
    <a
        class="play-control"
        href="record_song_view.php"
        aria-label="Record a play"
    >
        ▶
    </a>

    <!-- Link to the playlist page. -->
    <a
        class="player-right"
        href="view_playlist_songs.php"
    >
        View Playlists
    </a>

</footer>

</body>

</html>