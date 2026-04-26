-- ================================================================
--  RWANDA NATIONAL SPORTS PLATFORM (RNSP)
--  Database Schema — Full System
--  DB: rnsp_db
--  Tables: 28
-- ================================================================

CREATE DATABASE IF NOT EXISTS `rnsp_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `rnsp_db`;

-- ── 1. SETTINGS ──────────────────────────────────────────────────
CREATE TABLE `settings` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `skey`       VARCHAR(100) NOT NULL UNIQUE,
  `sval`       TEXT,
  `label`      VARCHAR(200),
  `grp`        VARCHAR(80) DEFAULT 'general'
) ENGINE=InnoDB;

INSERT INTO `settings` (`skey`,`sval`,`label`,`grp`) VALUES
('site_name',       'Rwanda National Sports Platform', 'Site Name',       'branding'),
('site_tagline',    'One Nation. Every Sport.',         'Tagline',         'branding'),
('site_initials',   'RNSP',                             'Logo Initials',   'branding'),
('hero_title',      'One Nation.\nEvery Sport.',        'Hero Title',      'homepage'),
('hero_subtitle',   'The official home of Rwandan sport — explore leagues, follow your team, watch live matches across every discipline.','Hero Subtitle','homepage'),
('hero_bg',         '',                                 'Hero BG Image',   'homepage'),
('contact_email',   'info@rnsp.rw',                     'Contact Email',   'contact'),
('contact_phone',   '+250 788 000 000',                 'Phone',           'contact'),
('contact_address', 'Kigali Sports Complex, Rwanda',    'Address',         'contact'),
('social_facebook', '', 'Facebook',  'social'),
('social_twitter',  '', 'Twitter',   'social'),
('social_instagram','', 'Instagram', 'social'),
('social_youtube',  '', 'YouTube',   'social'),
('footer_about',    'The official digital platform for all national sports competitions in Rwanda.','Footer About','footer');

-- ── 2. USERS (all roles in one table) ────────────────────────────
CREATE TABLE `users` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `username`     VARCHAR(80)  NOT NULL UNIQUE,
  `password`     VARCHAR(255) NOT NULL,
  `full_name`    VARCHAR(200) NOT NULL,
  `email`        VARCHAR(200) UNIQUE,
  `phone`        VARCHAR(50),
  `role`         ENUM('superadmin','league_admin','team_manager','public') DEFAULT 'public',
  `active`       TINYINT(1) DEFAULT 1,
  `verified`     TINYINT(1) DEFAULT 0,
  `avatar`       VARCHAR(300),
  `last_login`   DATETIME,
  `login_token`  VARCHAR(255),
  `reset_token`  VARCHAR(255),
  `reset_expiry` DATETIME,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- superadmin: admin / Manager@123
INSERT INTO `users` (`username`,`password`,`full_name`,`email`,`role`,`active`,`verified`)
VALUES ('admin', SHA2('Manager@123',256), 'RNSP Super Administrator', 'admin@rnsp.rw', 'superadmin', 1, 1);

-- ── 3. SPORTS ────────────────────────────────────────────────────
CREATE TABLE `sports` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(150) NOT NULL UNIQUE,
  `slug`        VARCHAR(170),
  `icon`        VARCHAR(10) DEFAULT '🏅',
  `description` TEXT,
  `cover_image` VARCHAR(300),
  `category`    ENUM('field','court','track','water','combat','racket','other') DEFAULT 'other',
  `active`      TINYINT(1) DEFAULT 1,
  `sort_order`  INT DEFAULT 0,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `sports` (`name`,`slug`,`icon`,`category`,`sort_order`) VALUES
('Football',      'football',      '⚽','field',  1),
('Basketball',    'basketball',    '🏀','court',  2),
('Volleyball',    'volleyball',    '🏐','court',  3),
('Rugby',         'rugby',         '🏉','field',  4),
('Handball',      'handball',      '🤾','court',  5),
('Tennis',        'tennis',        '🎾','racket', 6),
('Table Tennis',  'table-tennis',  '🏓','racket', 7),
('Athletics',     'athletics',     '🏃','track',  8),
('Cycling',       'cycling',       '🚴','track',  9),
('Rally',         'rally',         '🏎️','other',  10),
('Swimming',      'swimming',      '🏊','water',  11),
('Boxing',        'boxing',        '🥊','combat', 12),
('Taekwondo',     'taekwondo',     '🥋','combat', 13),
('Judo',          'judo',          '🥋','combat', 14),
('Cricket',       'cricket',       '🏏','field',  15);

-- ── 4. FEDERATIONS ───────────────────────────────────────────────
CREATE TABLE `federations` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(200) NOT NULL,
  `abbreviation`VARCHAR(20),
  `sport_id`    INT,
  `logo`        VARCHAR(300),
  `description` TEXT,
  `website`     VARCHAR(300),
  `email`       VARCHAR(200),
  `phone`       VARCHAR(50),
  `active`      TINYINT(1) DEFAULT 1,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`sport_id`) REFERENCES `sports`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO `federations` (`name`,`abbreviation`,`sport_id`) VALUES
('Rwanda Football Association',          'FERWAFA', 1),
('Rwanda Basketball Federation',         'FERWABA', 2),
('Rwanda Volleyball Federation',         'FRVB',    3),
('Rwanda Rugby Federation',              'RRF',     4),
('Rwanda Handball Federation',           'RHF',     5),
('Rwanda Tennis Federation',             'RTF',     6),
('Rwanda Athletics Federation',          'RAF',     8),
('Rwanda Cycling Federation',            'FERWACY', 9);

-- ── 5. LEAGUES ───────────────────────────────────────────────────
CREATE TABLE `leagues` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `name`          VARCHAR(200) NOT NULL,
  `slug`          VARCHAR(220),
  `sport_id`      INT NOT NULL,
  `federation_id` INT,
  `season`        VARCHAR(50) DEFAULT '2025/2026',
  `gender`        ENUM('male','female','mixed','disabled') DEFAULT 'male',
  `age_category`  ENUM('senior','u20','u17','u15','u13','junior','veteran','all') DEFAULT 'senior',
  `level`         ENUM('national','regional','district','school') DEFAULT 'national',
  `description`   TEXT,
  `logo`          VARCHAR(300),
  `status`        ENUM('upcoming','active','completed','suspended') DEFAULT 'upcoming',
  `start_date`    DATE,
  `end_date`      DATE,
  `max_teams`     INT DEFAULT 16,
  `format`        ENUM('league','knockout','group+knockout','round_robin') DEFAULT 'league',
  `admin_user_id` INT,
  `active`        TINYINT(1) DEFAULT 1,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`sport_id`)      REFERENCES `sports`(`id`)      ON DELETE CASCADE,
  FOREIGN KEY (`federation_id`) REFERENCES `federations`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`admin_user_id`) REFERENCES `users`(`id`)       ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO `leagues` (`name`,`slug`,`sport_id`,`federation_id`,`season`,`gender`,`level`,`status`,`format`) VALUES
('Rwanda Premier League',         'rwanda-premier-league',       1,1,'2025/2026','male',   'national','active',  'league'),
('Rwanda Women Football League',  'rwanda-women-football-league', 1,1,'2025/2026','female', 'national','active',  'league'),
('Basketball League Men',         'basketball-league-men',        2,2,'2025/2026','male',   'national','active',  'league'),
('Basketball League Women',       'basketball-league-women',      2,2,'2025/2026','female', 'national','active',  'league'),
('Volleyball Men National',       'volleyball-men-national',      3,3,'2025/2026','male',   'national','active',  'league'),
('Volleyball Women National',     'volleyball-women-national',    3,3,'2025/2026','female', 'national','active',  'league');

-- ── 6. LEAGUE ADMINS assignment ──────────────────────────────────
CREATE TABLE `league_admins` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `league_id` INT NOT NULL,
  `user_id`   INT NOT NULL,
  `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_la` (`league_id`,`user_id`),
  FOREIGN KEY (`league_id`) REFERENCES `leagues`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 7. TEAMS ─────────────────────────────────────────────────────
CREATE TABLE `teams` (
  `id`              INT AUTO_INCREMENT PRIMARY KEY,
  `name`            VARCHAR(200) NOT NULL,
  `short_name`      VARCHAR(10),
  `slug`            VARCHAR(220),
  `sport_id`        INT,
  `home_venue`      VARCHAR(300),
  `city`            VARCHAR(150),
  `province`        VARCHAR(100),
  `logo`            VARCHAR(300),
  `jersey_home`     VARCHAR(20) DEFAULT '#FF0000',
  `jersey_away`     VARCHAR(20) DEFAULT '#FFFFFF',
  `founded_year`    YEAR,
  `description`     TEXT,
  `website`         VARCHAR(300),
  `email`           VARCHAR(200),
  `phone`           VARCHAR(50),
  `manager_user_id` INT,
  `status`          ENUM('pending','verified','suspended','rejected') DEFAULT 'pending',
  `verified_at`     DATETIME,
  `verified_by`     INT,
  `active`          TINYINT(1) DEFAULT 1,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`sport_id`)        REFERENCES `sports`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`manager_user_id`) REFERENCES `users`(`id`)  ON DELETE SET NULL,
  FOREIGN KEY (`verified_by`)     REFERENCES `users`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── 8. LEAGUE TEAMS (which teams play in which league) ───────────
CREATE TABLE `league_teams` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `league_id`  INT NOT NULL,
  `team_id`    INT NOT NULL,
  `joined_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_lt` (`league_id`,`team_id`),
  FOREIGN KEY (`league_id`) REFERENCES `leagues`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`team_id`)   REFERENCES `teams`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 9. PLAYERS ───────────────────────────────────────────────────
CREATE TABLE `players` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `team_id`      INT NOT NULL,
  `full_name`    VARCHAR(200) NOT NULL,
  `photo`        VARCHAR(300),
  `date_of_birth`DATE,
  `nationality`  VARCHAR(100) DEFAULT 'Rwandan',
  `position`     VARCHAR(100),
  `jersey_number`TINYINT UNSIGNED,
  `skill_level`  ENUM('beginner','intermediate','advanced','professional','elite') DEFAULT 'intermediate',
  `gender`       ENUM('male','female','other') DEFAULT 'male',
  `height_cm`    SMALLINT,
  `weight_kg`    SMALLINT,
  `bio`          TEXT,
  `status`       ENUM('pending','verified','suspended','rejected','inactive') DEFAULT 'pending',
  `verified_at`  DATETIME,
  `verified_by`  INT,
  `active`       TINYINT(1) DEFAULT 1,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`team_id`)     REFERENCES `teams`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`verified_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── 10. PLAYER DOCUMENTS (encrypted references) ──────────────────
CREATE TABLE `player_documents` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `player_id`      INT NOT NULL,
  `doc_type`       ENUM('birth_certificate','passport','national_id','medical','other') NOT NULL,
  `filename`       VARCHAR(300) NOT NULL,
  `original_name`  VARCHAR(300),
  `file_size`      INT,
  `mime_type`      VARCHAR(100),
  `encrypted`      TINYINT(1) DEFAULT 1,
  `status`         ENUM('pending','approved','rejected') DEFAULT 'pending',
  `reviewed_by`    INT,
  `review_note`    TEXT,
  `uploaded_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`player_id`)   REFERENCES `players`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`)   ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── 11. SEASONS ──────────────────────────────────────────────────
CREATE TABLE `seasons` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `start_date` DATE,
  `end_date`   DATE,
  `active`     TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

INSERT INTO `seasons` (`name`,`start_date`,`end_date`,`active`) VALUES ('2025/2026','2025-08-01','2026-07-31',1);

-- ── 12. COMPETITIONS (rounds/groups within a league) ─────────────
CREATE TABLE `competitions` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `league_id`   INT NOT NULL,
  `name`        VARCHAR(200) NOT NULL,
  `round_type`  ENUM('group','knockout','final','semi_final','quarter_final','regular') DEFAULT 'regular',
  `sort_order`  INT DEFAULT 0,
  FOREIGN KEY (`league_id`) REFERENCES `leagues`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 13. FIXTURES ─────────────────────────────────────────────────
CREATE TABLE `fixtures` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `league_id`     INT NOT NULL,
  `competition_id`INT,
  `home_team_id`  INT NOT NULL,
  `away_team_id`  INT NOT NULL,
  `matchday`      TINYINT DEFAULT 1,
  `venue`         VARCHAR(300),
  `match_date`    DATETIME,
  `status`        ENUM('scheduled','live','completed','postponed','cancelled') DEFAULT 'scheduled',
  `home_score`    TINYINT,
  `away_score`    TINYINT,
  `home_score_ht` TINYINT COMMENT 'Half time',
  `away_score_ht` TINYINT,
  `attendance`    INT,
  `referee`       VARCHAR(200),
  `match_notes`   TEXT,
  `stream_url`    VARCHAR(500) COMMENT 'Live video stream URL',
  `stream_active` TINYINT(1) DEFAULT 0,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`league_id`)      REFERENCES `leagues`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`competition_id`) REFERENCES `competitions`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`home_team_id`)   REFERENCES `teams`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`away_team_id`)   REFERENCES `teams`(`id`)    ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 14. MATCH EVENTS (goals, cards, subs, etc.) ──────────────────
CREATE TABLE `match_events` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `fixture_id`  INT NOT NULL,
  `player_id`   INT,
  `player2_id`  INT COMMENT 'For substitutions: player coming on',
  `team_id`     INT,
  `event_type`  ENUM('goal','own_goal','penalty','red_card','yellow_card','substitution','injury','var','kickoff','halftime','fulltime','extra_time') NOT NULL,
  `minute`      TINYINT,
  `extra_time`  TINYINT DEFAULT 0,
  `description` VARCHAR(300),
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`fixture_id`) REFERENCES `fixtures`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`player_id`)  REFERENCES `players`(`id`)    ON DELETE SET NULL,
  FOREIGN KEY (`player2_id`) REFERENCES `players`(`id`)    ON DELETE SET NULL,
  FOREIGN KEY (`team_id`)    REFERENCES `teams`(`id`)      ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── 15. LINEUPS ──────────────────────────────────────────────────
CREATE TABLE `lineups` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `fixture_id`  INT NOT NULL,
  `team_id`     INT NOT NULL,
  `player_id`   INT NOT NULL,
  `position`    VARCHAR(50),
  `jersey_no`   TINYINT,
  `is_starter`  TINYINT(1) DEFAULT 1,
  `is_captain`  TINYINT(1) DEFAULT 0,
  FOREIGN KEY (`fixture_id`) REFERENCES `fixtures`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`team_id`)    REFERENCES `teams`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`player_id`)  REFERENCES `players`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 16. STANDINGS ────────────────────────────────────────────────
CREATE TABLE `standings` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `league_id`   INT NOT NULL,
  `team_id`     INT NOT NULL,
  `played`      INT DEFAULT 0,
  `won`         INT DEFAULT 0,
  `drawn`       INT DEFAULT 0,
  `lost`        INT DEFAULT 0,
  `goals_for`   INT DEFAULT 0,
  `goals_against`INT DEFAULT 0,
  `goal_diff`   INT GENERATED ALWAYS AS (`goals_for` - `goals_against`) STORED,
  `points`      INT DEFAULT 0,
  `form`        VARCHAR(20) DEFAULT '',
  `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_stand` (`league_id`,`team_id`),
  FOREIGN KEY (`league_id`) REFERENCES `leagues`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`team_id`)   REFERENCES `teams`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 17. TOP SCORERS ──────────────────────────────────────────────
CREATE TABLE `top_scorers` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `league_id` INT NOT NULL,
  `player_id` INT NOT NULL,
  `team_id`   INT NOT NULL,
  `goals`     INT DEFAULT 0,
  `assists`   INT DEFAULT 0,
  `updated_at`TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_ts` (`league_id`,`player_id`),
  FOREIGN KEY (`league_id`) REFERENCES `leagues`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`player_id`) REFERENCES `players`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`team_id`)   REFERENCES `teams`(`id`)    ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 18. NEWS / ANNOUNCEMENTS ─────────────────────────────────────
CREATE TABLE `news` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `sport_id`    INT,
  `league_id`   INT,
  `title`       VARCHAR(300) NOT NULL,
  `slug`        VARCHAR(320),
  `excerpt`     TEXT,
  `body`        LONGTEXT,
  `cover_image` VARCHAR(300),
  `author_id`   INT,
  `category`    ENUM('news','announcement','result','transfer','injury','other') DEFAULT 'news',
  `featured`    TINYINT(1) DEFAULT 0,
  `published`   TINYINT(1) DEFAULT 1,
  `views`       INT DEFAULT 0,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`sport_id`)  REFERENCES `sports`(`id`)  ON DELETE SET NULL,
  FOREIGN KEY (`league_id`) REFERENCES `leagues`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`)   ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO `news`(`title`,`slug`,`excerpt`,`body`,`category`,`featured`,`published`) VALUES
('Welcome to the Rwanda National Sports Platform','welcome-rnsp','The official launch of Rwanda\'s first unified national sports platform.','<p>We are proud to launch the Rwanda National Sports Platform — the official digital home for all national sports competitions. Follow your favourite teams, check live scores, and explore every sport in one place.</p>','announcement',1,1);

-- ── 19. TEAM REGISTRATION REQUESTS ──────────────────────────────
CREATE TABLE `team_registrations` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `team_id`     INT NOT NULL,
  `league_id`   INT NOT NULL,
  `status`      ENUM('pending','approved','rejected') DEFAULT 'pending',
  `submitted_at`TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` DATETIME,
  `reviewed_by` INT,
  `notes`       TEXT,
  FOREIGN KEY (`team_id`)     REFERENCES `teams`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`league_id`)   REFERENCES `leagues`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`)   ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── 20. VENUES ───────────────────────────────────────────────────
CREATE TABLE `venues` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `name`      VARCHAR(200) NOT NULL,
  `city`      VARCHAR(150),
  `province`  VARCHAR(100),
  `capacity`  INT,
  `surface`   VARCHAR(100),
  `image`     VARCHAR(300)
) ENGINE=InnoDB;

INSERT INTO `venues`(`name`,`city`,`province`,`capacity`,`surface`) VALUES
('Amahoro National Stadium',  'Kigali',   'Kigali',    45000, 'Grass'),
('Kigali Arena',              'Kigali',   'Kigali',    10000, 'Indoor'),
('Huye Stadium',              'Huye',     'Southern',   8000, 'Grass'),
('Rubavu Stadium',            'Rubavu',   'Western',    6000, 'Grass'),
('Nyamirambo Regional Stadium','Kigali',  'Kigali',     4000, 'Grass');

-- ── 21. TRANSFERS ────────────────────────────────────────────────
CREATE TABLE `transfers` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `player_id`    INT NOT NULL,
  `from_team_id` INT,
  `to_team_id`   INT NOT NULL,
  `transfer_date`DATE,
  `transfer_type`ENUM('permanent','loan','free','return_from_loan') DEFAULT 'permanent',
  `fee`          DECIMAL(12,2) DEFAULT 0,
  `notes`        TEXT,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`player_id`)    REFERENCES `players`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`from_team_id`) REFERENCES `teams`(`id`)   ON DELETE SET NULL,
  FOREIGN KEY (`to_team_id`)   REFERENCES `teams`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 22. CONTACTS ─────────────────────────────────────────────────
CREATE TABLE `contacts` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(200) NOT NULL,
  `email`      VARCHAR(200),
  `phone`      VARCHAR(50),
  `subject`    VARCHAR(300),
  `message`    TEXT NOT NULL,
  `status`     ENUM('new','read','replied') DEFAULT 'new',
  `ip`         VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 23. PAGES (static editable content) ──────────────────────────
CREATE TABLE `pages` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `slug`       VARCHAR(100) NOT NULL UNIQUE,
  `title`      VARCHAR(200) NOT NULL,
  `content`    LONGTEXT,
  `meta_desc`  VARCHAR(320),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `pages`(`slug`,`title`,`content`,`meta_desc`) VALUES
('about',   'About RNSP',   '<p>The Rwanda National Sports Platform is the official digital home of Rwandan sport.</p>', 'About the Rwanda National Sports Platform.'),
('contact', 'Contact',      '<p>Get in touch with our team.</p>',  'Contact RNSP.'),
('privacy', 'Privacy Policy','<p>Your privacy matters to us.</p>', 'RNSP Privacy Policy.'),
('terms',   'Terms of Use', '<p>Terms and conditions of use.</p>', 'RNSP Terms of Use.');

-- ── 24. ACTIVITY LOG ─────────────────────────────────────────────
CREATE TABLE `activity_log` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT,
  `action`     VARCHAR(200) NOT NULL,
  `module`     VARCHAR(100),
  `detail`     VARCHAR(500),
  `ip`         VARCHAR(45),
  `user_agent` VARCHAR(300),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 25. NOTIFICATIONS ────────────────────────────────────────────
CREATE TABLE `notifications` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `title`      VARCHAR(200) NOT NULL,
  `message`    TEXT,
  `type`       ENUM('info','success','warning','error') DEFAULT 'info',
  `read_at`    DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 26. AKC3 SCHOOLS (Kagame Cup integration) ────────────────────
CREATE TABLE `akc_schools` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `name`         VARCHAR(200) NOT NULL,
  `short_name`   VARCHAR(30),
  `district`     VARCHAR(100),
  `province`     VARCHAR(100),
  `logo`         VARCHAR(300),
  `contact_name` VARCHAR(200),
  `contact_phone`VARCHAR(50),
  `contact_email`VARCHAR(200),
  `active`       TINYINT(1) DEFAULT 1,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 27. AKC3 FIXTURES ────────────────────────────────────────────
CREATE TABLE `akc_fixtures` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `sport`        VARCHAR(100) DEFAULT 'Football',
  `home_school_id` INT,
  `away_school_id` INT,
  `match_date`   DATETIME,
  `venue`        VARCHAR(300),
  `home_score`   TINYINT,
  `away_score`   TINYINT,
  `status`       ENUM('scheduled','completed','postponed') DEFAULT 'scheduled',
  `season`       VARCHAR(50) DEFAULT '2025',
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`home_school_id`) REFERENCES `akc_schools`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`away_school_id`) REFERENCES `akc_schools`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 28. LIVE MATCH STATE (polling cache) ─────────────────────────
CREATE TABLE `live_match_state` (
  `fixture_id`    INT PRIMARY KEY,
  `minute`        TINYINT DEFAULT 0,
  `home_score`    TINYINT DEFAULT 0,
  `away_score`    TINYINT DEFAULT 0,
  `status`        VARCHAR(30) DEFAULT 'live',
  `last_event`    VARCHAR(300),
  `updated_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`fixture_id`) REFERENCES `fixtures`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── INDEXES for performance ───────────────────────────────────────
CREATE INDEX idx_fix_league   ON fixtures(league_id);
CREATE INDEX idx_fix_date     ON fixtures(match_date);
CREATE INDEX idx_fix_status   ON fixtures(status);
CREATE INDEX idx_stand_league ON standings(league_id, points DESC);
CREATE INDEX idx_news_pub     ON news(published, created_at DESC);
CREATE INDEX idx_players_team ON players(team_id);
CREATE INDEX idx_events_fix   ON match_events(fixture_id, minute);
