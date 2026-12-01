-- Spotify team project schema.
-- Entity tables contain their own attributes and primary keys only.
-- Foreign keys are placed in separate relationship tables.
CREATE DATABASE IF NOT EXISTS spotify_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spotify_db;

-- ENTITIES (no foreign keys in these tables)
CREATE TABLE IF NOT EXISTS `User` (
    Email VARCHAR(255) NOT NULL,
    Username VARCHAR(50) NOT NULL,
    DateOfBirth DATE,
    Gender VARCHAR(30),
    RegistrationDate DATE NOT NULL,
    PRIMARY KEY (Email),
    UNIQUE KEY uq_user_username (Username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Login (
    UID INT NOT NULL AUTO_INCREMENT,
    LoginUserName VARCHAR(50) NOT NULL,
    UserPassword VARCHAR(255) NOT NULL,
    DisplayName VARCHAR(100),
    PRIMARY KEY (UID),
    UNIQUE KEY uq_login_username (LoginUserName)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Playlist (
    PlaylistID INT NOT NULL AUTO_INCREMENT,
    Title VARCHAR(255) NOT NULL,
    Visibility VARCHAR(20) NOT NULL DEFAULT 'Public',
    NumberOfSaves BIGINT UNSIGNED NOT NULL DEFAULT 0,
    Description TEXT,
    PRIMARY KEY (PlaylistID)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Song (
    SongID INT NOT NULL AUTO_INCREMENT,
    Title VARCHAR(255) NOT NULL,
    Duration TIME NOT NULL,
    NumberOfViews BIGINT UNSIGNED NOT NULL DEFAULT 0,
    AlbumName VARCHAR(255),
    PRIMARY KEY (SongID),
    INDEX idx_song_title (Title)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Artist (
    ArtistID INT NOT NULL AUTO_INCREMENT,
    ArtistName VARCHAR(255) NOT NULL,
    Country VARCHAR(100),
    MonthlyListeners BIGINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (ArtistID),
    UNIQUE KEY uq_artist_name (ArtistName)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Genre (
    GenreID INT NOT NULL AUTO_INCREMENT,
    GenreName VARCHAR(100) NOT NULL,
    Description TEXT,
    PopularityRank INT,
    PRIMARY KEY (GenreID),
    UNIQUE KEY uq_genre_name (GenreName)
) ENGINE=InnoDB;

-- RELATIONSHIPS (relationship tables hold the foreign keys)
-- Registers: User 1:1 Login
CREATE TABLE IF NOT EXISTS Registers (
    UserEmail VARCHAR(255) NOT NULL,
    UID INT NOT NULL,
    PRIMARY KEY (UserEmail),
    UNIQUE KEY uq_register_uid (UID),
    CONSTRAINT fk_register_user FOREIGN KEY (UserEmail) REFERENCES `User` (Email)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_register_login FOREIGN KEY (UID) REFERENCES Login (UID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Creates: User 1:N Playlist
CREATE TABLE IF NOT EXISTS CreatesPlaylist (
    PlaylistID INT NOT NULL,
    UserEmail VARCHAR(255) NOT NULL,
    PRIMARY KEY (PlaylistID),
    INDEX idx_creates_user (UserEmail),
    CONSTRAINT fk_creates_playlist FOREIGN KEY (PlaylistID) REFERENCES Playlist (PlaylistID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_creates_user FOREIGN KEY (UserEmail) REFERENCES `User` (Email)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- OwnsSong: Artist 1:N Song
CREATE TABLE IF NOT EXISTS OwnsSong (
    SongID INT NOT NULL,
    ArtistID INT NOT NULL,
    PRIMARY KEY (SongID),
    INDEX idx_owns_artist (ArtistID),
    CONSTRAINT fk_owns_song FOREIGN KEY (SongID) REFERENCES Song (SongID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_owns_artist FOREIGN KEY (ArtistID) REFERENCES Artist (ArtistID)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- PlaylistSong: Playlist N:M Song; relationship attributes are stored here
CREATE TABLE IF NOT EXISTS PlaylistSong (
    PlaylistID INT NOT NULL,
    SongID INT NOT NULL,
    AddedDate DATE NOT NULL,
    TrackOrder INT NOT NULL,
    PRIMARY KEY (PlaylistID, SongID),
    CONSTRAINT fk_playlistsong_playlist FOREIGN KEY (PlaylistID) REFERENCES Playlist (PlaylistID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_playlistsong_song FOREIGN KEY (SongID) REFERENCES Song (SongID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Favorites: User N:M Genre; FavoriteDate is a relationship attribute
CREATE TABLE IF NOT EXISTS Favorites (
    UserEmail VARCHAR(255) NOT NULL,
    GenreID INT NOT NULL,
    FavoriteDate DATE NOT NULL,
    PRIMARY KEY (UserEmail, GenreID),
    CONSTRAINT fk_favorites_user FOREIGN KEY (UserEmail) REFERENCES `User` (Email)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_favorites_genre FOREIGN KEY (GenreID) REFERENCES Genre (GenreID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Transaction is an entity; the User-Transaction relationship is stored separately.
CREATE TABLE IF NOT EXISTS `Transaction` (
    TxnID INT NOT NULL AUTO_INCREMENT,
    Amount DECIMAL(10,2) NOT NULL,
    Method VARCHAR(40) NOT NULL,
    Status VARCHAR(20) NOT NULL DEFAULT 'Completed',
    TxnDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (TxnID)
) ENGINE=InnoDB;

-- User 1:N Transaction relationship. Foreign keys stay in the relationship table.
CREATE TABLE IF NOT EXISTS UserTransaction (
    TxnID INT NOT NULL,
    UserEmail VARCHAR(255) NOT NULL,
    PRIMARY KEY (TxnID),
    INDEX idx_usertransaction_email (UserEmail),
    CONSTRAINT fk_usertransaction_txn FOREIGN KEY (TxnID) REFERENCES `Transaction` (TxnID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_usertransaction_user FOREIGN KEY (UserEmail) REFERENCES `User` (Email)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample artists so the PHP add-song form can be used immediately.
INSERT IGNORE INTO `User` (Email, Username, DateOfBirth, Gender, RegistrationDate) VALUES
('demo@spotify.local', 'DemoUser', '2000-01-01', 'Not specified', CURRENT_DATE);

INSERT IGNORE INTO Artist (ArtistName, Country, MonthlyListeners) VALUES
('Taylor Swift', 'United States', 1000000),
('The Weeknd', 'Canada', 900000),
('Adele', 'United Kingdom', 800000);

-- Sample songs and their Artist-Song relationship, inserted only if missing.
INSERT INTO Song (Title, Duration, NumberOfViews, AlbumName)
SELECT 'Anti-Hero', '00:03:20', 1200, 'Midnights'
WHERE NOT EXISTS (SELECT 1 FROM Song WHERE Title = 'Anti-Hero');
INSERT IGNORE INTO OwnsSong (SongID, ArtistID)
SELECT s.SongID, a.ArtistID FROM Song s JOIN Artist a ON a.ArtistName = 'Taylor Swift'
WHERE s.Title = 'Anti-Hero';

INSERT INTO Song (Title, Duration, NumberOfViews, AlbumName)
SELECT 'Blinding Lights', '00:03:20', 2500, 'After Hours'
WHERE NOT EXISTS (SELECT 1 FROM Song WHERE Title = 'Blinding Lights');
INSERT IGNORE INTO OwnsSong (SongID, ArtistID)
SELECT s.SongID, a.ArtistID FROM Song s JOIN Artist a ON a.ArtistName = 'The Weeknd'
WHERE s.Title = 'Blinding Lights';
