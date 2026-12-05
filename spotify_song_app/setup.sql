
-- Spotify team project schema.
-- Entity tables contain their own attributes and primary keys only.
-- Foreign keys are placed in separate relationship tables.
-- Updated to support user subscription status.
-- Preserves existing users, songs, artists, and playlists.

CREATE DATABASE IF NOT EXISTS spotify_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE spotify_db;

-- =============================================
-- ENTITY TABLES
-- =============================================

-- User table stores registered account information.
CREATE TABLE IF NOT EXISTS `User` (
    Email VARCHAR(255) NOT NULL,
    Username VARCHAR(50) NOT NULL,
    DateOfBirth DATE,
    Gender VARCHAR(30),
    RegistrationDate DATE NOT NULL,
    Subscription_Status VARCHAR(20) NOT NULL DEFAULT 'Free',
    PRIMARY KEY (Email),
    UNIQUE KEY uq_user_username (Username)
) ENGINE=InnoDB;

-- =============================================
-- UPDATE EXISTING USER TABLE
-- =============================================

-- Check whether Subscription_Status already exists.
-- This allows existing databases to be updated
-- without deleting any registered accounts.

SET @subscription_status_column_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'User'
      AND COLUMN_NAME = 'Subscription_Status'
);

-- Add the column only if it does not already exist.
-- Existing users receive the default Free subscription.

SET @subscription_status_sql = IF(
    @subscription_status_column_exists = 0,
    'ALTER TABLE `User` ADD COLUMN `Subscription_Status` VARCHAR(20) NOT NULL DEFAULT ''Free''',
    'SELECT ''Subscription_Status already exists'' AS message'
);

-- Execute the database migration.
PREPARE subscription_status_stmt
FROM @subscription_status_sql;

EXECUTE subscription_status_stmt;

DEALLOCATE PREPARE subscription_status_stmt;

-- =============================================
-- LOGIN TABLE
-- =============================================

-- Stores login credentials and display names.
-- UserPassword stores a PHP-generated password hash.

CREATE TABLE IF NOT EXISTS Login (
    UID INT NOT NULL AUTO_INCREMENT,
    LoginUserName VARCHAR(50) NOT NULL,
    UserPassword VARCHAR(255) NOT NULL,
    DisplayName VARCHAR(100),
    PRIMARY KEY (UID),
    UNIQUE KEY uq_login_username (LoginUserName)
) ENGINE=InnoDB;

-- =============================================
-- PLAYLIST TABLE
-- =============================================

CREATE TABLE IF NOT EXISTS Playlist (
    PlaylistID INT NOT NULL AUTO_INCREMENT,
    Title VARCHAR(255) NOT NULL,
    Visibility VARCHAR(20) NOT NULL DEFAULT 'Public',
    NumberOfSaves BIGINT UNSIGNED NOT NULL DEFAULT 0,
    Description TEXT,
    PRIMARY KEY (PlaylistID)
) ENGINE=InnoDB;

-- =============================================
-- SONG TABLE
-- =============================================

-- Stores song information and the number of views.
-- The title index helps support song searches.

CREATE TABLE IF NOT EXISTS Song (
    SongID INT NOT NULL AUTO_INCREMENT,
    Title VARCHAR(255) NOT NULL,
    Duration TIME NOT NULL,
    NumberOfViews BIGINT UNSIGNED NOT NULL DEFAULT 0,
    AlbumName VARCHAR(255),
    PRIMARY KEY (SongID),
    INDEX idx_song_title (Title)
) ENGINE=InnoDB;

-- =============================================
-- ARTIST TABLE
-- =============================================

-- Supports browsing, adding, and updating artists.

CREATE TABLE IF NOT EXISTS Artist (
    ArtistID INT NOT NULL AUTO_INCREMENT,
    ArtistName VARCHAR(255) NOT NULL,
    Country VARCHAR(100),
    MonthlyListeners BIGINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (ArtistID),
    UNIQUE KEY uq_artist_name (ArtistName)
) ENGINE=InnoDB;

-- =============================================
-- GENRE TABLE
-- =============================================

CREATE TABLE IF NOT EXISTS Genre (
    GenreID INT NOT NULL AUTO_INCREMENT,
    GenreName VARCHAR(100) NOT NULL,
    Description TEXT,
    PopularityRank INT,
    PRIMARY KEY (GenreID),
    UNIQUE KEY uq_genre_name (GenreName)
) ENGINE=InnoDB;

-- =============================================
-- RELATIONSHIP TABLES
-- =============================================

-- Relationship tables contain the foreign keys
-- connecting the entity tables.

-- =============================================
-- REGISTERS: USER 1:1 LOGIN
-- =============================================

-- Each registered user is connected to one login.
-- Each login belongs to one registered user.

CREATE TABLE IF NOT EXISTS Registers (
    UserEmail VARCHAR(255) NOT NULL,
    UID INT NOT NULL,
    PRIMARY KEY (UserEmail),
    UNIQUE KEY uq_register_uid (UID),

    CONSTRAINT fk_register_user
        FOREIGN KEY (UserEmail)
        REFERENCES `User` (Email)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_register_login
        FOREIGN KEY (UID)
        REFERENCES Login (UID)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB;

-- =============================================
-- CREATES: USER 1:N PLAYLIST
-- =============================================

-- One user can create multiple playlists.
-- Each playlist has one creator.

CREATE TABLE IF NOT EXISTS CreatesPlaylist (
    PlaylistID INT NOT NULL,
    UserEmail VARCHAR(255) NOT NULL,
    PRIMARY KEY (PlaylistID),
    INDEX idx_creates_user (UserEmail),

    CONSTRAINT fk_creates_playlist
        FOREIGN KEY (PlaylistID)
        REFERENCES Playlist (PlaylistID)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_creates_user
        FOREIGN KEY (UserEmail)
        REFERENCES `User` (Email)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB;

-- =============================================
-- OWNSSONG: ARTIST 1:N SONG
-- =============================================

-- One artist can own multiple songs.
-- Each song is associated with one artist.

CREATE TABLE IF NOT EXISTS OwnsSong (
    SongID INT NOT NULL,
    ArtistID INT NOT NULL,
    PRIMARY KEY (SongID),
    INDEX idx_owns_artist (ArtistID),

    CONSTRAINT fk_owns_song
        FOREIGN KEY (SongID)
        REFERENCES Song (SongID)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_owns_artist
        FOREIGN KEY (ArtistID)
        REFERENCES Artist (ArtistID)
        ON UPDATE CASCADE
        ON DELETE RESTRICT

) ENGINE=InnoDB;

-- =============================================
-- PLAYLISTSONG: PLAYLIST N:M SONG
-- =============================================

-- A playlist can contain multiple songs.
-- A song can appear in multiple playlists.
-- AddedDate and TrackOrder describe the relationship.

CREATE TABLE IF NOT EXISTS PlaylistSong (
    PlaylistID INT NOT NULL,
    SongID INT NOT NULL,
    AddedDate DATE NOT NULL,
    TrackOrder INT NOT NULL,
    PRIMARY KEY (PlaylistID, SongID),

    CONSTRAINT fk_playlistsong_playlist
        FOREIGN KEY (PlaylistID)
        REFERENCES Playlist (PlaylistID)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_playlistsong_song
        FOREIGN KEY (SongID)
        REFERENCES Song (SongID)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB;

-- =============================================
-- FAVORITES: USER N:M GENRE
-- =============================================

-- Users can favorite multiple genres.
-- Genres can be favorited by multiple users.

CREATE TABLE IF NOT EXISTS Favorites (
    UserEmail VARCHAR(255) NOT NULL,
    GenreID INT NOT NULL,
    FavoriteDate DATE NOT NULL,
    PRIMARY KEY (UserEmail, GenreID),

    CONSTRAINT fk_favorites_user
        FOREIGN KEY (UserEmail)
        REFERENCES `User` (Email)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_favorites_genre
        FOREIGN KEY (GenreID)
        REFERENCES Genre (GenreID)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB;

-- =============================================
-- TRANSACTION ENTITY TABLE
-- =============================================

-- Stores membership and payment transactions.
-- The User-Transaction relationship is stored separately.

CREATE TABLE IF NOT EXISTS `Transaction` (
    TxnID INT NOT NULL AUTO_INCREMENT,
    Amount DECIMAL(10,2) NOT NULL,
    Method VARCHAR(40) NOT NULL,
    Status VARCHAR(20) NOT NULL DEFAULT 'Completed',
    TxnDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (TxnID)
) ENGINE=InnoDB;

-- =============================================
-- USERTRANSACTION: USER 1:N TRANSACTION
-- =============================================

-- One user can have multiple transactions.
-- Each transaction belongs to one user.

CREATE TABLE IF NOT EXISTS UserTransaction (
    TxnID INT NOT NULL,
    UserEmail VARCHAR(255) NOT NULL,
    PRIMARY KEY (TxnID),
    INDEX idx_usertransaction_email (UserEmail),

    CONSTRAINT fk_usertransaction_txn
        FOREIGN KEY (TxnID)
        REFERENCES `Transaction` (TxnID)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_usertransaction_user
        FOREIGN KEY (UserEmail)
        REFERENCES `User` (Email)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB;

-- =============================================
-- SAMPLE USER DATA
-- =============================================

-- Insert a sample user if the account does not exist.
-- New users receive a Free subscription by default.
-- Existing user accounts are not overwritten.

INSERT IGNORE INTO `User` (
    Email,
    Username,
    DateOfBirth,
    Gender,
    RegistrationDate,
    Subscription_Status
)
VALUES (
    'demo@spotify.local',
    'DemoUser',
    '2000-01-01',
    'Not specified',
    CURRENT_DATE,
    'Free'
);

-- =============================================
-- SAMPLE ARTIST DATA
-- =============================================

-- Insert sample artists so the PHP add-song
-- and artist management functions can be used.
-- Existing artists are not overwritten.

INSERT IGNORE INTO Artist (
    ArtistName,
    Country,
    MonthlyListeners
)
VALUES
    ('Taylor Swift', 'United States', 1000000),
    ('The Weeknd', 'Canada', 900000),
    ('Adele', 'United Kingdom', 800000);

-- =============================================
-- SAMPLE SONG 1: ANTI-HERO
-- =============================================

-- Insert the song only if it does not already exist.

INSERT INTO Song (
    Title,
    Duration,
    NumberOfViews,
    AlbumName
)
SELECT
    'Anti-Hero',
    '00:03:20',
    1200,
    'Midnights'
WHERE NOT EXISTS (
    SELECT 1
    FROM Song
    WHERE Title = 'Anti-Hero'
);

-- Connect Anti-Hero to Taylor Swift.

INSERT IGNORE INTO OwnsSong (
    SongID,
    ArtistID
)
SELECT
    s.SongID,
    a.ArtistID
FROM Song s
JOIN Artist a
    ON a.ArtistName = 'Taylor Swift'
WHERE s.Title = 'Anti-Hero';

-- =============================================
-- SAMPLE SONG 2: BLINDING LIGHTS
-- =============================================

-- Insert the song only if it does not already exist.

INSERT INTO Song (
    Title,
    Duration,
    NumberOfViews,
    AlbumName
)
SELECT
    'Blinding Lights',
    '00:03:20',
    2500,
    'After Hours'
WHERE NOT EXISTS (
    SELECT 1
    FROM Song
    WHERE Title = 'Blinding Lights'
);

-- Connect Blinding Lights to The Weeknd.

INSERT IGNORE INTO OwnsSong (
    SongID,
    ArtistID
)
SELECT
    s.SongID,
    a.ArtistID
FROM Song s
JOIN Artist a
    ON a.ArtistName = 'The Weeknd'
WHERE s.Title = 'Blinding Lights';

-- =============================================
-- END OF SPOTIFY DATABASE SETUP
-- =============================================
