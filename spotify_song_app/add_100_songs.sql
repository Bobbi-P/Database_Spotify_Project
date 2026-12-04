-- CPS 5740 | Travis Matos | 100 real song titles; approximate durations; simulated views.
-- First ten tracks follow Spotify Wrapped 2026 global top ten. Remaining tracks are a curated selection.
-- Single lead artist per track, matching existing schema. Run on existing spotify_db.
SET NAMES utf8mb4;
USE spotify_db;
START TRANSACTION;
INSERT INTO Artist (ArtistName) SELECT 'Djo' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Djo');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Djo');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='End of Beginning' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'End of Beginning', '00:02:39', 147900 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Dominic Fike' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Dominic Fike');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Dominic Fike');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Babydoll' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Babydoll', '00:01:38', 146521 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'sombr' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'sombr');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'sombr');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='back to friends' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'back to friends', '00:03:19', 145142 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Justin Bieber' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Justin Bieber');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Justin Bieber');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Beauty And A Beat' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Beauty And A Beat', '00:03:47', 143763 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'BTS' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'BTS');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'BTS');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Swim' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Swim', '00:03:00', 142384 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Olivia Dean' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Olivia Dean');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Olivia Dean');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Man I Need' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Man I Need', '00:03:04', 141005 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='The Fate of Ophelia' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'The Fate of Ophelia', '00:03:46', 139626 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='DtMF' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'DtMF', '00:03:57', 138247 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Michael Jackson' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Michael Jackson');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Michael Jackson');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Billie Jean' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Billie Jean', '00:04:54', 136868 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Goo Goo Dolls' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Goo Goo Dolls');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Goo Goo Dolls');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Iris' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Iris', '00:04:49', 135489 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ella Langley' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ella Langley');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ella Langley');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Choosin'' Texas' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Choosin'' Texas', '00:03:52', 134110 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Malcolm Todd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Malcolm Todd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Malcolm Todd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Earrings' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Earrings', '00:03:00', 132731 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Killers' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Killers');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Killers');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Mr. Brightside' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Mr. Brightside', '00:03:42', 131352 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'PinkPantheress' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'PinkPantheress');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'PinkPantheress');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Stateside' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Stateside', '00:02:48', 129973 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ella Langley' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ella Langley');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ella Langley');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Be Her' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Be Her', '00:03:00', 128594 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Olivia Dean' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Olivia Dean');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Olivia Dean');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='So Easy (To Fall In Love)' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'So Easy (To Fall In Love)', '00:02:49', 127215 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Starboy' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Starboy', '00:03:50', 125836 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Save Your Tears' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Save Your Tears', '00:03:35', 124457 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Die For You' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Die For You', '00:04:20', 123078 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='The Hills' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'The Hills', '00:04:02', 121699 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Can''t Feel My Face' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Can''t Feel My Face', '00:03:35', 120320 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Call Out My Name' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Call Out My Name', '00:03:48', 118941 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='After Hours' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'After Hours', '00:06:01', 117562 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='I Feel It Coming' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'I Feel It Coming', '00:04:29', 116183 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'The Weeknd' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'The Weeknd');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'The Weeknd');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='In Your Eyes' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'In Your Eyes', '00:03:57', 114804 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Cruel Summer' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Cruel Summer', '00:02:58', 113425 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Blank Space' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Blank Space', '00:03:51', 112046 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Shake It Off' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Shake It Off', '00:03:39', 110667 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Style' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Style', '00:03:51', 109288 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Love Story' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Love Story', '00:03:55', 107909 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Wildest Dreams' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Wildest Dreams', '00:03:40', 106530 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Cardigan' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Cardigan', '00:03:59', 105151 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Taylor Swift' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Taylor Swift');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Fortnight' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Fortnight', '00:03:48', 103772 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Tití Me Preguntó' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Tití Me Preguntó', '00:04:03', 102393 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Me Porto Bonito' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Me Porto Bonito', '00:02:58', 101014 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Ojitos Lindos' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Ojitos Lindos', '00:04:18', 99635 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Efecto' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Efecto', '00:03:33', 98256 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Moscow Mule' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Moscow Mule', '00:04:05', 96877 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bad Bunny' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bad Bunny');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Callaíta' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Callaíta', '00:04:10', 95498 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Drake' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Drake');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Drake');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='One Dance' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'One Dance', '00:02:54', 94119 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Drake' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Drake');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Drake');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='God''s Plan' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'God''s Plan', '00:03:19', 92740 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Drake' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Drake');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Drake');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Hotline Bling' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Hotline Bling', '00:04:27', 91361 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Drake' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Drake');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Drake');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Passionfruit' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Passionfruit', '00:04:59', 89982 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Drake' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Drake');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Drake');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Nice For What' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Nice For What', '00:03:30', 88603 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Drake' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Drake');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Drake');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='In My Feelings' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'In My Feelings', '00:03:37', 87224 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bruno Mars' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Locked Out of Heaven' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Locked Out of Heaven', '00:03:53', 85845 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bruno Mars' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Just the Way You Are' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Just the Way You Are', '00:03:40', 84466 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bruno Mars' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='When I Was Your Man' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'When I Was Your Man', '00:03:33', 83087 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bruno Mars' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='That''s What I Like' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'That''s What I Like', '00:03:26', 81708 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Bruno Mars' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Bruno Mars');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='24K Magic' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT '24K Magic', '00:03:46', 80329 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Lady Gaga' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Lady Gaga');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Lady Gaga');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Die With A Smile' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Die With A Smile', '00:04:11', 78950 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Lady Gaga' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Lady Gaga');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Lady Gaga');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Poker Face' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Poker Face', '00:03:57', 77571 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Lady Gaga' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Lady Gaga');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Lady Gaga');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Bad Romance' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Bad Romance', '00:04:54', 76192 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Billie Eilish' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='BIRDS OF A FEATHER' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'BIRDS OF A FEATHER', '00:03:30', 74813 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Billie Eilish' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='bad guy' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'bad guy', '00:03:14', 73434 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Billie Eilish' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='lovely' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'lovely', '00:03:20', 72055 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Billie Eilish' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Happier Than Ever' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Happier Than Ever', '00:04:58', 70676 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Billie Eilish' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Billie Eilish');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='ocean eyes' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'ocean eyes', '00:03:20', 69297 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Sabrina Carpenter' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Espresso' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Espresso', '00:02:55', 67918 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Sabrina Carpenter' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Please Please Please' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Please Please Please', '00:03:06', 66539 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Sabrina Carpenter' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Taste' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Taste', '00:02:37', 65160 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Sabrina Carpenter' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Sabrina Carpenter');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Feather' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Feather', '00:03:05', 63781 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Olivia Rodrigo' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='drivers license' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'drivers license', '00:04:02', 62402 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Olivia Rodrigo' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='good 4 u' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'good 4 u', '00:02:58', 61023 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Olivia Rodrigo' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='vampire' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'vampire', '00:03:39', 59644 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Olivia Rodrigo' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Olivia Rodrigo');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='deja vu' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'deja vu', '00:03:35', 58265 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ariana Grande' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='7 rings' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT '7 rings', '00:02:58', 56886 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ariana Grande' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='thank u, next' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'thank u, next', '00:03:27', 55507 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ariana Grande' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='positions' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'positions', '00:02:52', 54128 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ariana Grande' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ariana Grande');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='we can''t be friends (wait for your love)' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'we can''t be friends (wait for your love)', '00:03:48', 52749 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Adele' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Adele');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Adele');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Someone Like You' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Someone Like You', '00:04:45', 51370 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Adele' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Adele');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Adele');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Rolling in the Deep' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Rolling in the Deep', '00:03:48', 49991 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Adele' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Adele');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Adele');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Hello' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Hello', '00:04:55', 48612 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Adele' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Adele');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Adele');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Easy On Me' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Easy On Me', '00:03:44', 47233 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ed Sheeran' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Shape of You' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Shape of You', '00:03:53', 45854 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ed Sheeran' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Perfect' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Perfect', '00:04:23', 44475 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ed Sheeran' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Thinking Out Loud' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Thinking Out Loud', '00:04:41', 43096 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Ed Sheeran' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Ed Sheeran');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Photograph' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Photograph', '00:04:19', 41717 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Harry Styles' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Harry Styles');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Harry Styles');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='As It Was' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'As It Was', '00:02:47', 40338 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Harry Styles' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Harry Styles');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Harry Styles');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Watermelon Sugar' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Watermelon Sugar', '00:02:54', 38959 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Harry Styles' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Harry Styles');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Harry Styles');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Adore You' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Adore You', '00:03:27', 37580 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Dua Lipa' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Levitating' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Levitating', '00:03:23', 36201 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Dua Lipa' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Don''t Start Now' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Don''t Start Now', '00:03:03', 34822 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Dua Lipa' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Houdini' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Houdini', '00:03:05', 33443 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Dua Lipa' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Dua Lipa');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='New Rules' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'New Rules', '00:03:29', 32064 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Post Malone' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Post Malone');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Post Malone');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Circles' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Circles', '00:03:35', 30685 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Post Malone' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Post Malone');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Post Malone');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Sunflower' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Sunflower', '00:02:38', 29306 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Post Malone' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Post Malone');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Post Malone');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='rockstar' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'rockstar', '00:03:38', 27927 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Travis Scott' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Travis Scott');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Travis Scott');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='SICKO MODE' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'SICKO MODE', '00:05:12', 26548 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Travis Scott' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Travis Scott');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Travis Scott');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='goosebumps' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'goosebumps', '00:04:03', 25169 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Travis Scott' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Travis Scott');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Travis Scott');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='HIGHEST IN THE ROOM' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'HIGHEST IN THE ROOM', '00:02:55', 23790 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Coldplay' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Coldplay');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Coldplay');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Yellow' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Yellow', '00:04:26', 22411 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Coldplay' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Coldplay');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Coldplay');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Viva La Vida' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Viva La Vida', '00:04:02', 21032 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Coldplay' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Coldplay');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Coldplay');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='The Scientist' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'The Scientist', '00:05:09', 19653 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Coldplay' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Coldplay');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Coldplay');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Fix You' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Fix You', '00:04:55', 18274 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Imagine Dragons' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Imagine Dragons');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Imagine Dragons');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Believer' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Believer', '00:03:24', 16895 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Imagine Dragons' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Imagine Dragons');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Imagine Dragons');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Thunder' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Thunder', '00:03:07', 15516 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'SZA' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'SZA');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'SZA');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Kill Bill' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Kill Bill', '00:02:33', 14137 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'SZA' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'SZA');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'SZA');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Snooze' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Snooze', '00:03:21', 12758 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

INSERT INTO Artist (ArtistName) SELECT 'Hozier' WHERE NOT EXISTS (SELECT 1 FROM Artist WHERE ArtistName = 'Hozier');
SET @artist_id = (SELECT ArtistID FROM Artist WHERE ArtistName = 'Hozier');
SET @song_id = (SELECT MIN(s.SongID) FROM Song s JOIN OwnsSong o ON o.SongID=s.SongID WHERE s.Title='Too Sweet' AND o.ArtistID=@artist_id);
INSERT INTO Song (Title, Duration, NumberOfViews) SELECT 'Too Sweet', '00:04:11', 11379 WHERE @song_id IS NULL;
SET @song_id = IF(@song_id IS NULL, LAST_INSERT_ID(), @song_id);
INSERT INTO OwnsSong (SongID, ArtistID) SELECT @song_id, @artist_id WHERE NOT EXISTS (SELECT 1 FROM OwnsSong WHERE SongID=@song_id);

COMMIT;
SELECT COUNT(*) AS TotalSongs FROM Song;
SELECT s.SongID, s.Title, a.ArtistName, s.Duration, s.NumberOfViews FROM Song s JOIN OwnsSong o ON s.SongID=o.SongID JOIN Artist a ON a.ArtistID=o.ArtistID ORDER BY s.Title;