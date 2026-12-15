<?php
// Shared helpers for the personalized playlist and genre pages.
require_once __DIR__ . '/db.php';
requireUserSignIn();
header('Cache-Control: no-store');
if (empty($_SESSION['library_token'])) {
    $_SESSION['library_token'] = bin2hex(random_bytes(32));
}
$email = $_SESSION['user_email'];
function libraryToken(): void {
    echo '<input type="hidden" name="library_token" value="' . h($_SESSION['library_token']) . '">';
}
function checkLibraryToken(): void {
    $token = $_POST['library_token'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['library_token'], $token)) {
        throw new InvalidArgumentException('Invalid form submission. Refresh and try again.');
    }
}
function readId(string $key): int {
    $id = filter_input(INPUT_POST, $key, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if (!$id) throw new InvalidArgumentException('Choose a valid option.');
    return $id;
}
function myPlaylists(PDO $pdo, string $email): array {
    $q = $pdo->prepare('SELECT p.PlaylistID, p.Title FROM Playlist p JOIN CreatesPlaylist c ON c.PlaylistID=p.PlaylistID WHERE c.UserEmail=? ORDER BY p.Title,p.PlaylistID');
    $q->execute([$email]);
    return $q->fetchAll();
}
function lockMyPlaylist(PDO $pdo, int $id, string $email): void {
    $q = $pdo->prepare('SELECT p.PlaylistID FROM Playlist p JOIN CreatesPlaylist c ON c.PlaylistID=p.PlaylistID WHERE p.PlaylistID=? AND c.UserEmail=? FOR UPDATE');
    $q->execute([$id,$email]);
    if (!$q->fetch()) throw new InvalidArgumentException('Playlist not found in your library.');
}
function validPlaylistTitle(): string {
    $raw = $_POST['title'] ?? '';
    $title = is_string($raw) ? trim($raw) : '';
    if ($title === '' || mb_strlen($title)>255) throw new InvalidArgumentException('Enter a title of 1–255 characters.');
    return $title;
}
function myFavorites(PDO $pdo,string $email): array {
    $q=$pdo->prepare('SELECT g.GenreName,g.Description,f.FavoriteDate FROM Favorites f JOIN Genre g ON f.GenreID=g.GenreID WHERE f.UserEmail=? ORDER BY g.GenreName');
    $q->execute([$email]);
    return $q->fetchAll();
}
function showLibraryOptions(array $rows,string $key,string $label): void {
    foreach ($rows as $row) {
        echo '<option value="' . h((string)$row[$key]) . '">' . h($row[$label]) . '</option>';
    }
}
