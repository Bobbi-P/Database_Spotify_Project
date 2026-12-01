-- Sample data for David's pages (view playlist, add favorite genre, remove song).
-- Run this in phpMyAdmin AFTER setup.sql. It is safe to run more than once.
USE spotify_db;

-- Genres for the favorite genre dropdown
INSERT IGNORE INTO Genre (GenreName, Description, PopularityRank) VALUES
('Pop', 'Catchy mainstream music', 1),
('R&B', 'Rhythm and blues', 2),
('Hip Hop', 'Rap and beat driven music', 3),
('Rock', 'Guitar driven music', 4);

-- A third song so the playlist has enough tracks to remove one
INSERT INTO Song (Title, Duration, NumberOfViews, AlbumName)
SELECT 'Hello', '00:04:55', 1800, '25'
WHERE NOT EXISTS (SELECT 1 FROM Song WHERE Title = 'Hello');
INSERT IGNORE INTO OwnsSong (SongID, ArtistID)
SELECT s.SongID, a.ArtistID FROM Song s JOIN Artist a ON a.ArtistName = 'Adele'
WHERE s.Title = 'Hello';

-- A demo playlist, created by the demo user (User 1:N Playlist through CreatesPlaylist)
INSERT INTO Playlist (Title, Visibility, NumberOfSaves, Description)
SELECT 'Demo Mix', 'Public', 0, 'Playlist for the class demo'
WHERE NOT EXISTS (SELECT 1 FROM Playlist WHERE Title = 'Demo Mix');
INSERT IGNORE INTO CreatesPlaylist (PlaylistID, UserEmail)
SELECT PlaylistID, 'demo@spotify.local' FROM Playlist WHERE Title = 'Demo Mix';

-- Songs in the playlist (Playlist N:M Song through PlaylistSong)
INSERT IGNORE INTO PlaylistSong (PlaylistID, SongID, AddedDate, TrackOrder)
SELECT p.PlaylistID, s.SongID, CURRENT_DATE, 1 FROM Playlist p JOIN Song s ON s.Title = 'Anti-Hero' WHERE p.Title = 'Demo Mix';
INSERT IGNORE INTO PlaylistSong (PlaylistID, SongID, AddedDate, TrackOrder)
SELECT p.PlaylistID, s.SongID, CURRENT_DATE, 2 FROM Playlist p JOIN Song s ON s.Title = 'Blinding Lights' WHERE p.Title = 'Demo Mix';
INSERT IGNORE INTO PlaylistSong (PlaylistID, SongID, AddedDate, TrackOrder)
SELECT p.PlaylistID, s.SongID, CURRENT_DATE, 3 FROM Playlist p JOIN Song s ON s.Title = 'Hello' WHERE p.Title = 'Demo Mix';
