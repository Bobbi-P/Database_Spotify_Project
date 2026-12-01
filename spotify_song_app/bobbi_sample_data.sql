-- Run after your existing setup.sql. Optional classroom demo data.
USE spotify_db;
START TRANSACTION;
INSERT IGNORE INTO Genre (GenreName, Description) VALUES ('Pop', 'Popular music'), ('Jazz', 'Improvisational music');
INSERT INTO Playlist (Title, Visibility, Description)
SELECT 'Bobbi Demo Playlist', 'Public', 'Classroom test playlist'
WHERE NOT EXISTS (SELECT 1 FROM Playlist p JOIN CreatesPlaylist c ON p.PlaylistID = c.PlaylistID WHERE p.Title = 'Bobbi Demo Playlist' AND c.UserEmail = 'demo@spotify.local');
SET @new_playlist = IF(ROW_COUNT() = 1, LAST_INSERT_ID(), NULL);
INSERT INTO CreatesPlaylist (PlaylistID, UserEmail)
SELECT @new_playlist, 'demo@spotify.local' WHERE @new_playlist IS NOT NULL;
INSERT IGNORE INTO Favorites (UserEmail, GenreID, FavoriteDate)
SELECT 'demo@spotify.local', GenreID, CURRENT_DATE FROM Genre WHERE GenreName IN ('Pop', 'Jazz');
COMMIT;
-- Look up actual IDs; they may differ on each server.
SELECT p.PlaylistID, p.Title FROM Playlist p JOIN CreatesPlaylist c ON p.PlaylistID = c.PlaylistID WHERE c.UserEmail = 'demo@spotify.local';
SELECT SongID, Title FROM Song;
