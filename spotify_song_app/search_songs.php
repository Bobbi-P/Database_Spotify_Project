<?php
// Developer: Travis Matos
// Function 2.1: Search Song
// Purpose: Search for songs by title and display their information.

// Import the database connection and helper functions.
require_once __DIR__ . '/db.php';

// Get the song title entered by the user.
// trim() removes unnecessary spaces.
// is_string() makes sure the input is text.
$input = $_POST['title'] ?? $_GET['title'] ?? '';
$title = is_string($input) ? trim($input) : '';
// Create an empty array to store the search results.
$songs = [];

// Create an empty variable to store error messages.
$errorMessage = '';

// Only search the database if the user entered a song title.
if ($title !== '') {

    try {

        // Establish a connection to the MySQL database.
        $pdo = getDatabaseConnection();

        // SELECT retrieves the information we want to display.
        // JOIN connects the Song, OwnsSong, and Artist tables.
        // WHERE LIKE searches for partial or complete song titles.
        // ORDER BY sorts the results alphabetically.

        $sql = 'SELECT
                    s.SongID,
                    s.Title,
                    s.Duration,
                    s.NumberOfViews,
                    a.ArtistName
                FROM Song AS s
                JOIN OwnsSong AS os
                    ON os.SongID = s.SongID
                JOIN Artist AS a
                    ON a.ArtistID = os.ArtistID
                WHERE s.Title LIKE :title
                ORDER BY s.Title ASC';

        // Prepare the SQL statement before executing it.
        // This helps prevent SQL injection attacks.
        $statement = $pdo->prepare($sql);

        // Execute the query using the title entered by the user.
        // The % symbols allow partial matches.
        // Example: "Blinding" can find "Blinding Lights".
        $statement->execute([
            'title' => '%' . $title . '%'
        ]);

        // Retrieve all matching songs from the database.
        // Store the results inside the songs array.
        $songs = $statement->fetchAll();

    } catch (PDOException $exception) {

        // Display a message if a database error occurs.
        // Prevent technical database errors from being shown to users.
        $errorMessage = 'The search could not be completed. Check the database connection and table names.';
    }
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
    <title>Search Songs | Spotify</title>

    <!-- Import the team's existing Spotify stylesheet. -->
    <link rel="stylesheet" href="style.css">

</head>

<body class="music-app subpage">

<!-- Import the shared navigation menu. -->
<?php require __DIR__ . '/navigation.php'; ?>

<!-- Main content of the search page. -->
<main class="container narrow">

    <!-- Link that returns the user to the homepage. -->
    <a class="back-link" href="index.php">
        ← Song Library
    </a>

    <!-- Page heading and description. -->
    <h1>Search Songs</h1>

    <p class="intro">
        Search for your favorite songs by entering
        part or all of the song title.
    </p>

    <!--
        Search form:
        GET sends the song title through the URL.
        The form submits to search_songs.php.
    -->
    <form class="form" method="post" action="search_songs.php">

        <!-- Label for the search input. -->
        <label for="title">Song Title</label>

        <!--
            Allows the user to enter a song title.
            maxlength limits the input to 255 characters.
            required prevents an empty form submission.
            h() safely displays the user's previous input.
        -->
        <input
            id="title"
            name="title"
            type="search"
            maxlength="255"
            value="<?= h($title) ?>"
            placeholder="Example: Blinding Lights"
            required
        >

        <!-- Submit the search form. -->
        <button type="submit">Search Songs</button>

        <!-- Reload the page and clear the search results. -->
        <a class="back-link" href="search_songs.php">
            Clear Search
        </a>

    </form>

    <!-- Check whether a database error occurred. -->
    <?php if ($errorMessage !== ''): ?>

        <!-- Display the database error message. -->
        <p class="status error">
            <?= h($errorMessage) ?>
        </p>

    <!-- Check whether the search returned zero songs. -->
    <?php elseif ($title !== '' && count($songs) === 0): ?>

        <!-- Inform the user that no matching songs were found. -->
        <p class="status">
            No songs found matching "<?= h($title) ?>".
            Please try another song title.
        </p>

    <!-- Check whether the search returned one or more songs. -->
    <?php elseif (count($songs) > 0): ?>

        <h2>Search Results</h2>

        <!-- Display the total number of matching songs. -->
        <p class="intro">
            Found <?= count($songs) ?> matching
            song(s) for "<?= h($title) ?>".
        </p>

        <!-- Container for the search results table. -->
        <div class="table-wrap">

            <table>

                <!-- Define the column headings. -->
                <thead>
                    <tr>
                        <th>Play</th>
                        <th>Song ID</th>
                        <th>Title</th>
                        <th>Artist</th>
                        <th>Duration</th>
                        <th>Number of Views</th>
                    </tr>
                </thead>

                <tbody>

                <!--
                    Loop through every song returned by the database.
                    Each song will be displayed in its own table row.
                -->
                <?php foreach ($songs as $song): ?>

                    <tr>

                        <!--
                            Play button:
                            Sends the selected SongID to record_song_view.php.
                            This connects Function 2.1 with Function 2.2.
                        -->
                        <td>
                            <a
                                class="green-button"
                                href="record_song_view.php?song_id=<?= (int) $song['SongID'] ?>"
                                aria-label="Record a song view"
                            >
                                ▶
                            </a>
                        </td>

                        <!-- Display the song's unique primary key. -->
                        <td>
                            <?= (int) $song['SongID'] ?>
                        </td>

                        <!-- Display the song title. -->
                        <td>
                            <?= h($song['Title']) ?>
                        </td>

                        <!-- Display the artist associated with the song. -->
                        <td>
                            <?= h($song['ArtistName']) ?>
                        </td>

                        <!-- Display the duration of the song. -->
                        <td>
                            <?= h($song['Duration']) ?>
                        </td>

                        <!--
                            Display the total number of song views.
                            number_format() adds commas to large numbers.
                            Example: 1000000 becomes 1,000,000.
                        -->
                        <td>
                            <?= number_format((int) $song['NumberOfViews']) ?>
                        </td>

                    </tr>

                <!-- End the loop after displaying all matching songs. -->
                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <!-- End the conditional search results section. -->
    <?php endif; ?>


</main>

<!-- Close the app layout opened by navigation.php. -->
</div>

<!-- Spotify-style footer and music player navigation. -->
<footer class="player">

    <!-- Display music library information. -->
    <div class="player-track">

        <span class="mini-cover heart">♫</span>

        <div>
            <strong>Music Library</strong>
            <small>Class demo · No audio streaming</small>
        </div>

    </div>

    <!-- Link to Function 2.2: Record a Song View. -->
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