/* SQL file for INFO I308 */

/* Drop tables if they exist. Add more DROP TABLE statements as you create more tables*/
DROP TABLE IF EXISTS p_song;
DROP TABLE IF EXISTS p_album;
DROP TABLE IF EXISTS p_member;
DROP TABLE IF EXISTS p_band;
DROP TABLE IF EXISTS p_artist;

/* Create all tables. Order matters due to foreign keys. */

CREATE TABLE p_artist (
id INT AUTO_INCREMENT,
fname VARCHAR(30) NOT NULL,
lname VARCHAR(30),
dob DATE,
instrument VARCHAR(40),
gender CHAR(1),
PRIMARY KEY (id)
) ENGINE = innodb;

CREATE TABLE p_band (
id INT AUTO_INCREMENT,
title VARCHAR(50) NOT NULL,
year_formed YEAR,
PRIMARY KEY (id)
) ENGINE = innodb;

CREATE TABLE p_member (
artist_id INT NOT NULL,
band_id INT NOT NULL,
joined_date  DATE,
leave_date DATE,
FOREIGN KEY (artist_id) REFERENCES p_artist(id),
FOREIGN KEY (band_id) REFERENCES p_band(id)
) ENGINE = innodb;

CREATE TABLE p_album (
id INT not null,
pub_year YEAR,
title VARCHAR(50),
publisher VARCHAR(50),
format CHAR(1),
band_id INT NOT NULL,
PRIMARY KEY (id),
FOREIGN KEY (band_id) REFERENCES p_band(id)
) ENGINE = innodb;

CREATE TABLE p_song (
album_id INT NOT NULL,
name VARCHAR(30) NOT NULL,
length TIME,
FOREIGN KEY (album_id) REFERENCES p_album(id)
) ENGINE = innodb;

/* Inserting data into tables. Order matters because of foreign keys. */

INSERT INTO p_artist (id, fname, lname, dob, instrument, gender) VALUES
(10, 'Glenn ', 'Frey ', '1948-11-06 ', 'piano', 'M' ),
(11, 'Don', 'Henley', '1947-07-22', 'guitar', 'M' ),
(12,  'Bernie ', 'Leadon', '1947-07-19', 'vocal', 'M' ),
(13, 'Randy', 'Meisner', '1946-03-08','Scottish bagpipes','M' ),
(14, 'Joe', 'Walsh', '1947-11-20','organ','M' ),
(15, 'Vince', 'Gill', '1957-4-12','guitar','M' ),
(16, 'Emili', 'Meake', '1988-09-18', 'vocal', 'f'),
(17, 'Jeni', 'Furness', '1985-12-28', 'drums', 'F'),
(18, 'Codi', 'Langston', '2002-03-05', 'guitar', 'T'),
(19, 'Kerrin', 'Woolfoot', '1987-07-14', 'triangle', 'f')
;

INSERT INTO p_band (id, title, year_formed) VALUES
(100, 'The Eagles', '1971'),
(101, 'The Human Resources', '2001'),
(102, 'Algorithmics', '2010'),
(103, 'Buzzbeans', '1995'),
(104, 'Glorious Divanoodles', '2019'),
(105, 'DethKlok', '2007'),
(106, 'Zumba Saints', '2015'),
(107, 'Photobombers', '2012'),
(108, 'Cowboy Bebop', '1998'),
(109, 'Dynamiques', '2008')
;

INSERT INTO p_member VALUES
(13, 100, '1971-09-01', '1977-09-15'),
(11, 100, '1971-09-01', NULL),
(12, 100, '1971-09-01', '1975-12-10'),
(10, 100, '1971-09-01', '1980-07-31'),
(10, 100, '1994-04-01', '2016-01-18'),
(14, 100, '1975-12-15', NULL),
(15, 100, '2017-07-15', NULL),
(17, 103, '2001-02-17', NULL),
(19, 106, '2015-09-04', NULL),
(16, 106, '2015-09-04', NULL),
(18, 104, '2019-05-21', NULL)
;

/*Format is s for single album, d for double ablum */
INSERT INTO p_album (id, title, pub_year, publisher, format, band_id) VALUES
(1001,'One of These Nights','1975', 'Asylum', 's', 100),
(1002,'Hotel California','1976', 'Asylum', 's', 100),
(1003, 'The Long Run', '1979', 'Asylum', 's', 100),
(1004, 'Awaken', '1995', 'Thoughtbeat', 's', 103),
(1005, 'The Dethalbum', '2007', 'Crystal Mountain', 's', 105),
(1006, 'Corporate Hijinks', '2001', 'Thoughtbeat', 'd', 101),
(1007, 'Working for a Living', '2005', 'Thoughbeat', 's', 101),
(1008, 'Dance Dance Dance', '2016', 'Geffen', 's', 106),
(1009, 'Dethalbum 2', '2009', 'Crystal Mountain', 'd', 105),
(1010, 'Global Access', '2011', 'Thoughbeat', 's', 102),
(1011, 'Take a Picture', '2013', 'Columbia', 's', 107),
(1012, 'Sessions: Season 1', '1999', 'Shoten', 's', 108),
(1013, 'Sessions: Season 2', '2000', 'Shoten', 's', 108)
;

INSERT INTO p_song VALUES 
(1001,'One of These Nights','00:04:55' ),
(1001, 'Lyin Eyes', '00:04:14' ),
(1001,'Take It to the Limit','00:03:48' ),
(1002,'TLife in the Fast Lane','00:04:46' ),
(1002,'Hotel California','00:06:30' ),
(1002,'New Kid in Town','00:05:04' ),
(1003,'The Long Run','00:03:42' ),
(1003,'I Cant Tell You Why','00:04:56' ),
(1003,'In the City','00:03:46' ),
(1003,'Heartache Tonight','00:04:27' ),
(1003,'The Sad Cafe','00:05:35' ),
(1004, 'Coffee', '00:05:01'),
(1004, 'Dreaming of Java', '00:06:21'),
(1004, 'Roasted', '00:04:11'),
(1005, 'Thunderhorse', '00:02:45'),
(1005, 'Fansong', '00:02:53'),
(1005, 'Go Into the Water', '00:04:23'),
(1006, 'Temp Job', '00:03:39'),
(1006, 'Pushing Paper', '00:04:02'),
(1006, 'Take the Company Jet', '00:03:56'),
(1006, '9 to 5', '00:04:12'),
(1006, 'Overtime Blues', '00:05:22'),
(1006, 'Water Cooler Talk', '00:04:31'),
(1007, 'Bucking For a Promotion', '00:04:11'),
(1007, 'Bringing Home the Bacon', '00:03:47'),
(1007, 'Coffee Run', '00:02:51'),
(1008, 'Sweating to the Oldies', '00:04:29'),
(1008, 'Flagdance', '00:05:17'),
(1008, 'Kung Fu Dancing', '00:04:44'),
(1009, 'The Gears', '00:03:30'),
(1009, 'Dethsupport', '00:02:42'),
(1009, 'Comet Song', '00:03:48'),
(1009, 'Volcano', '00:04:18'),
(1009, 'Burn the Earth', '00:03:59'),
(1011, 'Selfie Obsession', '00:04:22'),
(1011, 'Upgrade Fever', '00:03:52'),
(1011, 'Get in My Pic', '00:04:38'),
(1010, 'Thoughtstorm', '00:07:02'),
(1010, 'Dynaboom', '00:06:34'),
(1010, 'Club Zoom', '00:06:11'),
(1012, 'Asteroid Blues', '00:03:49'),
(1012, 'Gateway Shuffle', '00:04:17'),
(1012, 'Ganymede Elegy', '00:04:09'),
(1012, 'Jamming With Edward', '00:04:23'),
(1013, 'Jupiter Jazz', '00:04:41'),
(1013, 'Cowboy Funk', '00:04:03'),
(1013, 'Brain Scratch', '00:04:26'),
(1013, 'Boogie Woogie Feng Shui', '00:03:55')
;

