-- ============================================================
-- AMASHURI KAGAME CUP (AKC3) — Complete Database with Sample Data
-- Database: akc_db
-- Import steps:
--   1. Open phpMyAdmin
--   2. Create database: akc_db  (collation: utf8mb4_unicode_ci)
--   3. Select akc_db, click Import, choose this file
-- Admin login: admin / manager123
-- ============================================================

CREATE DATABASE IF NOT EXISTS `akc_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `akc_db`;

-- ── SETTINGS ─────────────────────────────────────────────────
CREATE TABLE `settings` (
  `id`     int AUTO_INCREMENT PRIMARY KEY,
  `skey`   varchar(100) NOT NULL UNIQUE,
  `sval`   text,
  `stype`  enum('text','textarea','boolean') DEFAULT 'text',
  `sgroup` varchar(60) DEFAULT 'general',
  `slabel` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` VALUES
(1,'site_name','Amashuri Kagame Cup','text','general','Site Name'),
(2,'tagline','Rwanda National Interschool Sports Championship','text','general','Tagline'),
(3,'edition','2025 / 2026','text','general','Edition'),
(4,'hero_title','Amashuri Kagame Cup','textarea','homepage','Hero Title'),
(5,'hero_sub','Uniting Rwanda\'s Schools Through the Power of Sport','textarea','homepage','Hero Subtitle'),
(6,'about_text','The Amashuri Kagame Cup is Rwanda\'s premier interschool sports competition, bringing together secondary schools from all five provinces under the patronage of RSSF and MINEDUC.','textarea','homepage','About Text'),
(7,'reg_open','1','boolean','competition','Registration Open'),
(8,'reg_deadline','2026-05-31','text','competition','Registration Deadline'),
(9,'comp_start','2026-04-15','text','competition','Competition Start Date'),
(10,'contact_email','info@kagamecup.rw','text','contact','Contact Email'),
(11,'contact_phone','+250 788 000 000','text','contact','Contact Phone'),
(12,'contact_address','Kigali Sports Complex, Rwanda','textarea','contact','Address'),
(13,'facebook','https://facebook.com/kagamecup','text','social','Facebook URL'),
(14,'twitter','https://twitter.com/kagamecup','text','social','Twitter URL'),
(15,'footer_text','Amashuri Kagame Cup — Empowering Rwanda\'s Youth Through Sport','textarea','general','Footer Text');

-- ── USERS ────────────────────────────────────────────────────
CREATE TABLE `users` (
  `id`         int AUTO_INCREMENT PRIMARY KEY,
  `username`   varchar(100) NOT NULL UNIQUE,
  `password`   varchar(255) NOT NULL,
  `full_name`  varchar(200) DEFAULT NULL,
  `email`      varchar(200) DEFAULT NULL,
  `role`       enum('superadmin','admin','editor') DEFAULT 'admin',
  `active`     tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- admin / manager123
INSERT INTO `users` VALUES
(1,'admin','$2y$10$EItbWvOBQ3.2C1/b66qGEep2UZud6eV8bCLCuvlsE04MYvJVlTh.O','System Administrator','admin@kagamecup.rw','superadmin',1,NULL,NOW());

-- ── PROVINCES ────────────────────────────────────────────────
CREATE TABLE `provinces` (
  `id`   int AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `provinces` VALUES
(1,'Kigali City'),(2,'Eastern Province'),(3,'Western Province'),
(4,'Northern Province'),(5,'Southern Province');

-- ── DISTRICTS ────────────────────────────────────────────────
CREATE TABLE `districts` (
  `id`          int AUTO_INCREMENT PRIMARY KEY,
  `province_id` int NOT NULL,
  `name`        varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `districts` VALUES
(1,1,'Gasabo'),(2,1,'Kicukiro'),(3,1,'Nyarugenge'),
(4,2,'Bugesera'),(5,2,'Gatsibo'),(6,2,'Kayonza'),(7,2,'Kirehe'),
(8,2,'Ngoma'),(9,2,'Nyagatare'),(10,2,'Rwamagana'),
(11,3,'Karongi'),(12,3,'Ngororero'),(13,3,'Nyabihu'),
(14,3,'Nyamasheke'),(15,3,'Rubavu'),(16,3,'Rutsiro'),(17,3,'Rusizi'),
(18,4,'Burera'),(19,4,'Gakenke'),(20,4,'Gicumbi'),
(21,4,'Musanze'),(22,4,'Rulindo'),
(23,5,'Gisagara'),(24,5,'Huye'),(25,5,'Kamonyi'),
(26,5,'Muhanga'),(27,5,'Nyamagabe'),(28,5,'Nyanza'),
(29,5,'Nyaruguru'),(30,5,'Ruhango');

-- ── SPORTS ───────────────────────────────────────────────────
CREATE TABLE `sports` (
  `id`          int AUTO_INCREMENT PRIMARY KEY,
  `name`        varchar(100) NOT NULL,
  `type`        enum('team','individual') DEFAULT 'team',
  `description` text,
  `active`      tinyint(1) DEFAULT 1,
  `sort_order`  int DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sports` VALUES
(1,'Football','team','Most popular sport in the competition.',1,1),
(2,'Basketball','team','Played on indoor and outdoor courts.',1,2),
(3,'Volleyball','team','Both indoor and beach volleyball.',1,3),
(4,'Handball','team','Fast-paced team sport.',1,4),
(5,'Athletics','individual','Track and field events.',1,5),
(6,'Table Tennis','individual','Fast indoor racket sport.',1,6),
(7,'Karate','individual','Martial arts competition.',1,7),
(8,'Rugby','team','15-a-side and 7s formats.',1,8);

-- ── SCHOOLS ──────────────────────────────────────────────────
CREATE TABLE `schools` (
  `id`           int AUTO_INCREMENT PRIMARY KEY,
  `name`         varchar(200) NOT NULL,
  `short_name`   varchar(50)  DEFAULT NULL,
  `code`         varchar(50)  DEFAULT NULL,
  `category`     enum('secondary','tvet','primary') DEFAULT 'secondary',
  `province_id`  int DEFAULT NULL,
  `district_id`  int DEFAULT NULL,
  `sector`       varchar(100) DEFAULT NULL,
  `address`      text,
  `head_teacher` varchar(200) DEFAULT NULL,
  `coordinator`  varchar(200) DEFAULT NULL,
  `coord_phone`  varchar(50)  DEFAULT NULL,
  `coord_email`  varchar(200) DEFAULT NULL,
  `phone`        varchar(50)  DEFAULT NULL,
  `email`        varchar(200) DEFAULT NULL,
  `logo`         varchar(300) DEFAULT NULL,
  `active`       tinyint(1)   DEFAULT 1,
  `created_at`   timestamp    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `schools` (id,name,short_name,code,category,province_id,district_id,head_teacher,coordinator,coord_phone,phone,email) VALUES
(1,'Groupe Scolaire Officiel de Butare','GS Butare','GSB001','secondary',5,24,'Dr. Jean Baptiste Nkusi','Emmanuel Habimana','+250 788 100 001','+250 252 530 100','info@gsbutare.rw'),
(2,'Lycée de Kigali','LK','LK002','secondary',1,3,'Mrs. Chantal Uwimana','Pierre Ndayisaba','+250 788 100 002','+250 252 575 100','info@lyceekigali.rw'),
(3,'Ecole Secondaire de Musanze','ES Musanze','ESM003','secondary',4,21,'Mr. Alexis Tuyishime','Grace Uwase','+250 788 100 003','+250 252 640 100','info@esmusanze.rw'),
(4,'Groupe Scolaire Apapec Rubavu','GS Rubavu','GSR004','secondary',3,15,'Mrs. Jacqueline Ingabire','Robert Kamanzi','+250 788 100 004','+250 252 561 100','info@gsrubavu.rw'),
(5,'Institut d\'Enseignement Supérieur de Ruhengeri','IES Ruhengeri','IES005','secondary',4,21,'Prof. Innocent Nzabonimpa','Alice Mukamana','+250 788 100 005','+250 252 646 100','info@iesruhengeri.rw'),
(6,'Collège Saint André de Kigali','CS André','CSA006','secondary',1,1,'Rev. Bernard Ntawukiliyayo','Sylvie Umurerwa','+250 788 100 006','+250 252 576 100','info@csandre.rw'),
(7,'Lycée Huye','LH','LH007','secondary',5,24,'Mr. Théogène Nkusi','Jean Paul Hakizimana','+250 788 100 007','+250 252 531 100','info@lyceehuye.rw'),
(8,'Groupe Scolaire Kacyiru','GS Kacyiru','GSK008','secondary',1,1,'Mrs. Rosine Nyirandutiye','Felix Ntakirutimana','+250 788 100 008','+250 252 502 100','info@gskacyiru.rw'),
(9,'Ecole Secondaire Nyagatare','ES Nyagatare','ESN009','secondary',2,9,'Mr. Damascène Gasana','Jacqueline Murekatete','+250 788 100 009','+250 252 668 100','info@esnyagatare.rw'),
(10,'Institut Ste Famille Kimisagara','ISF Kimi','ISF010','secondary',1,3,'Sr. Bernadette Nyiraminani','Claude Habimana','+250 788 100 010','+250 252 571 100','info@isfkimisagara.rw'),
(11,'Collège Secondaire Gisagara','CS Gisagara','CSG011','secondary',5,23,'Mr. Yves Ndayambaje','Marie Claire Uwera','+250 788 100 011','+250 252 540 100','info@csgisagara.rw'),
(12,'Lycée de Byumba','LB','LB012','secondary',4,20,'Mrs. Esperance Mukabagabo','Patrice Niyomugabo','+250 788 100 012','+250 252 640 100','info@lyceebyumba.rw'),
(13,'Groupe Scolaire Ruhango','GS Ruhango','GSRu013','secondary',5,30,'Mr. Athanase Nzamuramye','Diane Nyirahabimana','+250 788 100 013','+250 252 534 100','info@gsruhango.rw'),
(14,'Ecole Secondaire Kayonza','ES Kayonza','ESK014','secondary',2,6,'Mr. Faustin Murindangabo','Olive Umulisa','+250 788 100 014','+250 252 659 100','info@eskayonza.rw'),
(15,'Groupe Scolaire Kamonyi','GS Kamonyi','GSKm015','secondary',5,25,'Mrs. Solange Mukakarisa','Victor Nkurunziza','+250 788 100 015','+250 252 537 100','info@gskamonyi.rw'),
(16,'Lycée Notre Dame de Citeaux','ND Citeaux','NDC016','secondary',1,2,'Rev. Pascal Habineza','Jeanne Mukagasana','+250 788 100 016','+250 252 508 100','info@ndciteaux.rw');

-- ── TEAMS ────────────────────────────────────────────────────
CREATE TABLE `teams` (
  `id`           int AUTO_INCREMENT PRIMARY KEY,
  `school_id`    int NOT NULL,
  `sport_id`     int NOT NULL,
  `gender`       enum('male','female','mixed','inclusive') DEFAULT 'male',
  `age_category` enum('U13','U15','U17','U20','Open') DEFAULT 'U17',
  `level`        enum('cell','sector','district','province','national') DEFAULT 'national',
  `coach_name`   varchar(200) DEFAULT NULL,
  `coach_phone`  varchar(50)  DEFAULT NULL,
  `is_inclusive` tinyint(1)   DEFAULT 0,
  `active`       tinyint(1)   DEFAULT 1,
  `created_at`   timestamp    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `teams` (id,school_id,sport_id,gender,age_category,level,coach_name,coach_phone) VALUES
-- Football teams (sport 1)
(1,1,1,'male','U17','national','Coach Nkurunziza Eric','+250 788 201 001'),
(2,2,1,'male','U17','national','Coach Habimana Paul','+250 788 201 002'),
(3,3,1,'male','U17','national','Coach Tuyisenge Jean','+250 788 201 003'),
(4,4,1,'male','U17','national','Coach Uwimana Felix','+250 788 201 004'),
(5,5,1,'male','U17','national','Coach Mukasa Roger','+250 788 201 005'),
(6,6,1,'male','U17','national','Coach Ndayishimiye','+250 788 201 006'),
(7,7,1,'male','U17','national','Coach Nzeyimana','+250 788 201 007'),
(8,8,1,'male','U17','national','Coach Habimana','+250 788 201 008'),
-- Football female
(9,1,1,'female','U17','national','Coach Umurerwa Alice','+250 788 201 009'),
(10,2,1,'female','U17','national','Coach Mukamana Grace','+250 788 201 010'),
(11,9,1,'female','U17','national','Coach Nyiraneza Diane','+250 788 201 011'),
(12,10,1,'female','U17','national','Coach Uwase Marie','+250 788 201 012'),
-- Basketball teams (sport 2)
(13,1,2,'male','U17','national','Coach Bizimana Albert','+250 788 202 001'),
(14,2,2,'male','U17','national','Coach Rutayisire','+250 788 202 002'),
(15,6,2,'female','U17','national','Coach Mukamana Rose','+250 788 202 003'),
(16,8,2,'female','U17','national','Coach Nyandwi Claire','+250 788 202 004'),
-- Volleyball teams (sport 3)
(17,3,3,'male','U17','national','Coach Gasana Pierre','+250 788 203 001'),
(18,5,3,'male','U17','national','Coach Habimana Alex','+250 788 203 002'),
(19,7,3,'female','U17','national','Coach Uwineza','+250 788 203 003'),
(20,9,3,'female','U17','national','Coach Mukashyaka','+250 788 203 004'),
-- Athletics (sport 5)
(21,1,5,'male','Open','national','Coach Nkusi David','+250 788 205 001'),
(22,4,5,'female','Open','national','Coach Ingabire Sarah','+250 788 205 002'),
(23,11,5,'male','Open','national','Coach Ndayambaje','+250 788 205 003'),
(24,12,5,'female','Open','national','Coach Mukabagabo','+250 788 205 004');

-- ── PLAYERS ──────────────────────────────────────────────────
CREATE TABLE `players` (
  `id`              int AUTO_INCREMENT PRIMARY KEY,
  `team_id`         int NOT NULL,
  `school_id`       int NOT NULL,
  `full_name`       varchar(200) NOT NULL,
  `dob`             date NOT NULL,
  `gender`          enum('male','female') DEFAULT 'male',
  `age_category`    enum('U13','U15','U17','U20','Open') DEFAULT 'U17',
  `position`        varchar(100) DEFAULT NULL,
  `jersey`          int DEFAULT NULL,
  `id_number`       varchar(100) DEFAULT NULL,
  `id_type`         enum('national_id','birth_cert','passport') DEFAULT 'national_id',
  `doc_verified`    tinyint(1) DEFAULT 0,
  `has_disability`  tinyint(1) DEFAULT 0,
  `disability_type` varchar(200) DEFAULT NULL,
  `active`          tinyint(1) DEFAULT 1,
  `created_at`      timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `players` (team_id,school_id,full_name,dob,gender,age_category,position,jersey,id_type,doc_verified) VALUES
-- GS Butare Football (team 1)
(1,1,'Mugisha Kevin','2009-03-15','male','U17','Goalkeeper',1,'national_id',1),
(1,1,'Hakizimana Jean Paul','2009-07-22','male','U17','Defender',2,'national_id',1),
(1,1,'Niyonzima Eric','2010-01-10','male','U17','Defender',3,'national_id',1),
(1,1,'Uwimana Patrick','2009-11-05','male','U17','Midfielder',4,'national_id',1),
(1,1,'Bizimana Albert','2009-08-18','male','U17','Midfielder',5,'national_id',1),
(1,1,'Nkurunziza Felix','2010-02-28','male','U17','Forward',9,'national_id',1),
(1,1,'Habimana Samuel','2009-04-14','male','U17','Forward',10,'national_id',1),
(1,1,'Ntawuyirushintege','2010-03-30','male','U17','Midfielder',6,'national_id',1),
(1,1,'Iradukunda David','2009-09-12','male','U17','Defender',7,'national_id',1),
(1,1,'Nzabahimana Pierre','2010-05-08','male','U17','Midfielder',8,'national_id',1),
(1,1,'Uwase Innocent','2009-12-20','male','U17','Forward',11,'national_id',1),
-- Lycée de Kigali Football (team 2)
(2,2,'Ndizeye Claude','2009-06-10','male','U17','Goalkeeper',1,'national_id',1),
(2,2,'Habimana Moses','2009-10-25','male','U17','Defender',2,'national_id',1),
(2,2,'Nkusi Roger','2010-01-15','male','U17','Midfielder',6,'national_id',1),
(2,2,'Kayiranga Alain','2009-08-03','male','U17','Forward',9,'national_id',1),
(2,2,'Murenzi Thierry','2010-02-14','male','U17','Forward',10,'national_id',1),
(2,2,'Ntakirutimana','2009-07-08','male','U17','Midfielder',7,'national_id',1),
(2,2,'Uwimana Victor','2010-03-22','male','U17','Defender',4,'national_id',1),
(2,2,'Gasana Edouard','2009-11-17','male','U17','Midfielder',8,'national_id',1),
(2,2,'Habiyambere','2010-04-01','male','U17','Defender',3,'national_id',1),
(2,2,'Ndayisaba Patrick','2009-09-29','male','U17','Forward',11,'national_id',1),
(2,2,'Bizimana Henri','2010-05-16','male','U17','Midfielder',5,'national_id',1),
-- ES Musanze Football (team 3)
(3,3,'Tuyisenge Alexis','2009-04-20','male','U17','Goalkeeper',1,'national_id',1),
(3,3,'Nkurunziza Boris','2010-01-08','male','U17','Defender',2,'national_id',1),
(3,3,'Hakizimana Jules','2009-08-15','male','U17','Midfielder',6,'national_id',1),
(3,3,'Ndizeye Olivier','2010-02-28','male','U17','Forward',9,'national_id',1),
(3,3,'Mugiraneza','2009-07-04','male','U17','Forward',10,'national_id',1),
-- GS Butare Basketball (team 13)
(13,1,'Niyomugabo Jean','2009-05-12','male','U17','Point Guard',5,'national_id',1),
(13,1,'Habimana Alex','2009-11-03','male','U17','Shooting Guard',4,'national_id',1),
(13,1,'Uwimana Bruno','2010-01-22','male','U17','Center',0,'national_id',1),
(13,1,'Nkusi Emmanuel','2009-08-17','male','U17','Power Forward',11,'national_id',1),
(13,1,'Bizimana Oscar','2010-03-05','male','U17','Small Forward',8,'national_id',1),
-- Athletics players
(21,1,'Habarugira Clement','2007-06-18','male','Open','Sprint 100m',NULL,'national_id',1),
(21,1,'Nzabonimpa Faustin','2007-03-25','male','Open','Long Jump',NULL,'national_id',1),
(22,4,'Uwase Chantal','2007-09-14','female','Open','Sprint 200m',NULL,'national_id',1),
(22,4,'Ingabire Diane','2007-11-30','female','Open','High Jump',NULL,'national_id',1);

-- ── COMPETITIONS ─────────────────────────────────────────────
CREATE TABLE `competitions` (
  `id`           int AUTO_INCREMENT PRIMARY KEY,
  `name`         varchar(200) NOT NULL,
  `edition`      varchar(50)  DEFAULT NULL,
  `sport_id`     int DEFAULT NULL,
  `gender`       varchar(20)  DEFAULT 'mixed',
  `age_category` varchar(20)  DEFAULT 'Open',
  `level`        enum('cell','sector','district','province','national') DEFAULT 'national',
  `start_date`   date DEFAULT NULL,
  `end_date`     date DEFAULT NULL,
  `venue`        varchar(200) DEFAULT NULL,
  `status`       enum('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
  `description`  text,
  `created_at`   timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `competitions` VALUES
(1,'National Football Championship U17 Boys','2025/2026',1,'male','U17','national','2026-04-20','2026-05-10','Amahoro National Stadium, Kigali','ongoing','National championship for U17 male football teams',NOW()),
(2,'National Football Championship U17 Girls','2025/2026',1,'female','U17','national','2026-04-20','2026-05-10','Amahoro National Stadium, Kigali','ongoing','National championship for U17 female football teams',NOW()),
(3,'National Basketball Championship','2025/2026',2,'mixed','U17','national','2026-04-25','2026-05-08','Kigali Arena, Kigali','upcoming','Indoor basketball national championship',NOW()),
(4,'National Volleyball Championship','2025/2026',3,'mixed','U17','national','2026-04-22','2026-05-06','Kimihurura Sports Complex','upcoming','National volleyball for secondary schools',NOW()),
(5,'Athletics Championships','2025/2026',5,'mixed','Open','national','2026-05-01','2026-05-02','Amahoro Athletics Track','upcoming','Track and field events',NOW());

-- ── FIXTURES ─────────────────────────────────────────────────
CREATE TABLE `fixtures` (
  `id`            int AUTO_INCREMENT PRIMARY KEY,
  `competition_id`int DEFAULT NULL,
  `home_team_id`  int NOT NULL,
  `away_team_id`  int NOT NULL,
  `match_date`    datetime DEFAULT NULL,
  `venue`         varchar(200) DEFAULT NULL,
  `round`         varchar(100) DEFAULT NULL,
  `stage`         enum('group','round16','quarterfinal','semifinal','final','third_place') DEFAULT 'group',
  `status`        enum('scheduled','ongoing','completed','postponed','cancelled') DEFAULT 'scheduled',
  `notes`         text,
  `created_at`    timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Football U17 Boys fixtures (competition 1)
INSERT INTO `fixtures` (competition_id,home_team_id,away_team_id,match_date,venue,round,stage,status) VALUES
(1,1,2,'2026-04-20 09:00:00','Amahoro Stadium - Pitch A','Group Stage - MD1','group','completed'),
(1,3,4,'2026-04-20 11:00:00','Amahoro Stadium - Pitch B','Group Stage - MD1','group','completed'),
(1,5,6,'2026-04-20 14:00:00','Amahoro Stadium - Pitch A','Group Stage - MD1','group','completed'),
(1,7,8,'2026-04-20 16:00:00','Amahoro Stadium - Pitch B','Group Stage - MD1','group','completed'),
(1,2,3,'2026-04-22 09:00:00','Amahoro Stadium - Pitch A','Group Stage - MD2','group','completed'),
(1,1,4,'2026-04-22 11:00:00','Amahoro Stadium - Pitch B','Group Stage - MD2','group','completed'),
(1,5,7,'2026-04-23 09:00:00','Amahoro Stadium - Pitch A','Group Stage - MD3','group','completed'),
(1,6,8,'2026-04-23 11:00:00','Amahoro Stadium - Pitch B','Group Stage - MD3','group','completed'),
(1,1,3,'2026-04-25 14:00:00','Amahoro Stadium - Pitch A','Semifinal 1','semifinal','scheduled'),
(1,2,5,'2026-04-25 16:30:00','Amahoro Stadium - Pitch B','Semifinal 2','semifinal','scheduled'),
(1,1,2,'2026-04-28 15:00:00','Amahoro National Stadium','Final','final','scheduled'),
-- Football U17 Girls (competition 2)
(2,9,10,'2026-04-21 09:00:00','Nyamirambo Stadium','Group Stage - MD1','group','completed'),
(2,11,12,'2026-04-21 11:00:00','Nyamirambo Stadium','Group Stage - MD1','group','completed'),
(2,10,11,'2026-04-23 14:00:00','Nyamirambo Stadium','Group Stage - MD2','group','completed'),
(2,9,12,'2026-04-24 09:00:00','Nyamirambo Stadium','Semifinal','semifinal','scheduled'),
-- Basketball fixtures (competition 3)
(3,13,14,'2026-04-26 10:00:00','Kigali Arena','Semifinal 1','semifinal','scheduled'),
(3,15,16,'2026-04-26 13:00:00','Kigali Arena','Semifinal 2','semifinal','scheduled'),
(3,13,15,'2026-04-28 11:00:00','Kigali Arena','Final','final','scheduled'),
-- Volleyball fixtures (competition 4)
(4,17,18,'2026-04-27 09:00:00','Kimihurura Sports Complex','Semifinal Boys','semifinal','scheduled'),
(4,19,20,'2026-04-27 11:00:00','Kimihurura Sports Complex','Semifinal Girls','semifinal','scheduled');

-- ── RESULTS ──────────────────────────────────────────────────
CREATE TABLE `results` (
  `id`             int AUTO_INCREMENT PRIMARY KEY,
  `fixture_id`     int NOT NULL UNIQUE,
  `home_score`     int DEFAULT 0,
  `away_score`     int DEFAULT 0,
  `winner_team_id` int DEFAULT NULL,
  `is_draw`        tinyint(1) DEFAULT 0,
  `notes`          text,
  `entered_by`     int DEFAULT NULL,
  `entered_at`     timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Completed match results
INSERT INTO `results` (fixture_id,home_score,away_score,winner_team_id,is_draw,entered_by) VALUES
(1, 3, 1, 1, 0, 1),  -- GS Butare 3-1 Lycée Kigali
(2, 2, 2, NULL, 1, 1), -- ES Musanze 2-2 GS Rubavu (draw)
(3, 1, 0, 5, 0, 1),  -- IES Ruhengeri 1-0 CS André
(4, 2, 3, 8, 0, 1),  -- Lycée Huye 2-3 GS Kacyiru
(5, 0, 2, 3, 0, 1),  -- Lycée Kigali 0-2 ES Musanze
(6, 4, 1, 1, 0, 1),  -- GS Butare 4-1 GS Rubavu
(7, 3, 1, 5, 0, 1),  -- IES Ruhengeri 3-1 Lycée Huye
(8, 2, 0, 6, 0, 1),  -- CS André 2-0 GS Kacyiru
-- Girls results
(12, 2, 1, 9, 0, 1), -- GS Butare girls 2-1 Lycée Kigali girls
(13, 1, 3, 12, 0, 1); -- ES Nyagatare 1-3 ISF Kimi

-- ── STANDINGS ────────────────────────────────────────────────
CREATE TABLE `standings` (
  `id`             int AUTO_INCREMENT PRIMARY KEY,
  `competition_id` int NOT NULL,
  `team_id`        int NOT NULL,
  `played`         int DEFAULT 0,
  `won`            int DEFAULT 0,
  `drawn`          int DEFAULT 0,
  `lost`           int DEFAULT 0,
  `gf`             int DEFAULT 0,
  `ga`             int DEFAULT 0,
  `points`         int DEFAULT 0,
  `updated_at`     timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `ct` (`competition_id`,`team_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Football U17 Boys standings (competition 1)
INSERT INTO `standings` (competition_id,team_id,played,won,drawn,lost,gf,ga,points) VALUES
(1,1, 2, 2, 0, 0, 7, 2, 6),  -- GS Butare: W W
(1,3, 2, 1, 1, 0, 4, 3, 4),  -- ES Musanze: W D
(1,5, 2, 2, 0, 0, 4, 1, 6),  -- IES Ruhengeri: W W
(1,6, 2, 1, 0, 1, 2, 2, 3),  -- CS André: W L
(1,8, 2, 1, 0, 1, 3, 4, 3),  -- GS Kacyiru: W L
(1,4, 2, 0, 1, 1, 3, 5, 1),  -- GS Rubavu: D L
(1,2, 2, 0, 0, 2, 1, 7, 0),  -- Lycée Kigali: L L
(1,7, 2, 0, 0, 2, 2, 5, 0),  -- Lycée Huye: L L
-- Football Girls standings (competition 2)
(2,9,  1, 1, 0, 0, 2, 1, 3),
(2,12, 1, 1, 0, 0, 3, 1, 3),
(2,10, 1, 0, 0, 1, 1, 2, 0),
(2,11, 1, 0, 0, 1, 1, 3, 0);

-- ── ANNOUNCEMENTS ────────────────────────────────────────────
CREATE TABLE `announcements` (
  `id`         int AUTO_INCREMENT PRIMARY KEY,
  `title`      varchar(300) NOT NULL,
  `body`       text NOT NULL,
  `category`   enum('general','registration','competition','results','urgent') DEFAULT 'general',
  `published`  tinyint(1) DEFAULT 1,
  `pinned`     tinyint(1) DEFAULT 0,
  `author_id`  int DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `announcements` (title,body,category,published,pinned,author_id,created_at) VALUES
('Welcome to Amashuri Kagame Cup 2025/2026','Registration is now open for all secondary schools across Rwanda. Download the Registration Package from this website and submit it to your District Sports Officer before the deadline.','registration',1,1,1,DATE_SUB(NOW(),INTERVAL 30 DAY)),
('Football U17 Boys — Group Stage Complete','The group stage of the U17 Boys Football Championship has concluded. GS Butare and IES Ruhengeri top their respective groups with maximum points. Semifinal fixtures are now confirmed.','results',1,1,1,DATE_SUB(NOW(),INTERVAL 3 DAY)),
('GS Butare Defeats Lycée Kigali 3-1 in Opening Match','In a thrilling opening match, GS Butare secured a convincing 3-1 victory over Lycée Kigali in the Football U17 Boys competition. Kevin Mugisha kept a strong defensive line while the forwards showed excellent coordination.','results',1,0,1,DATE_SUB(NOW(),INTERVAL 5 DAY)),
('Semifinals Schedule Announced','The semifinal fixtures for Football U17 Boys are confirmed for April 25th at Amahoro Stadium. GS Butare faces ES Musanze in Semifinal 1, while IES Ruhengeri faces Lycée Kigali in Semifinal 2.','competition',1,0,1,DATE_SUB(NOW(),INTERVAL 1 DAY)),
('Basketball & Volleyball Registrations Still Open','Schools wishing to participate in Basketball and Volleyball championships must complete their team registration before April 22nd. All player documents must be submitted.','registration',1,0,1,NOW()),
('Registration Deadline Reminder','All schools must submit completed registration forms with player documents before May 31st, 2026. Late submissions will not be accepted. Contact your District Sports Officer for assistance.','urgent',1,0,1,DATE_SUB(NOW(),INTERVAL 10 DAY));

-- ── PAGES ────────────────────────────────────────────────────
CREATE TABLE `pages` (
  `id`         int AUTO_INCREMENT PRIMARY KEY,
  `slug`       varchar(100) NOT NULL UNIQUE,
  `title`      varchar(300) NOT NULL,
  `content`    longtext,
  `published`  tinyint(1) DEFAULT 1,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pages` VALUES
(1,'about','About Kagame Cup','<h2>About the Amashuri Kagame Cup</h2><p>The Amashuri Kagame Cup is Rwanda\'s premier interschool sports competition, bringing together secondary schools from all five provinces under the patronage of RSSF and MINEDUC.</p><h3>Our Mission</h3><p>To develop sporting talent, promote teamwork, discipline, and national pride among Rwanda\'s secondary school students.</p><h3>History</h3><p>The competition began as a district-level initiative and has grown into a national championship that attracts hundreds of schools and thousands of athletes each year.</p><h3>Organizers</h3><p>The competition is organized by the Rwanda Secondary Schools Sports Federation (RSSF) in partnership with the Ministry of Education (MINEDUC).</p>',1,NOW()),
(2,'regulations','Competition Regulations','<h2>Official Regulations — Amashuri Kagame Cup 2025/2026</h2><h3>1. Eligibility</h3><p>All registered secondary schools in Rwanda. Students must be currently enrolled and meet age requirements.</p><h3>2. Age Categories</h3><ul><li><strong>U13</strong> — born 2013 or later</li><li><strong>U15</strong> — born 2011–2013</li><li><strong>U17</strong> — born 2009–2011</li><li><strong>U20</strong> — born 2006–2009</li><li><strong>Open</strong> — all eligible students</li></ul><h3>3. Inclusivity</h3><p>Students with disabilities are encouraged to participate. Inclusive categories are available for all sports.</p><h3>4. Registration</h3><p>Schools must submit the official Registration Package with all player documents (ID card or birth certificate) before the stated deadline.</p><h3>5. Conduct</h3><p>All participants are expected to uphold the values of fair play, respect, and sportsmanship. Violations may result in disqualification.</p>',1,NOW());

-- ── IMPORT LOGS ──────────────────────────────────────────────
CREATE TABLE `import_logs` (
  `id`              int AUTO_INCREMENT PRIMARY KEY,
  `filename`        varchar(255) NOT NULL,
  `schools_created` int DEFAULT 0,
  `teams_created`   int DEFAULT 0,
  `players_created` int DEFAULT 0,
  `errors_count`    int DEFAULT 0,
  `error_detail`    text,
  `imported_by`     int DEFAULT NULL,
  `imported_at`     timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ACTIVITY LOG ─────────────────────────────────────────────
CREATE TABLE `activity_log` (
  `id`         int AUTO_INCREMENT PRIMARY KEY,
  `user_id`    int DEFAULT NULL,
  `action`     varchar(200) NOT NULL,
  `detail`     text,
  `ip`         varchar(50) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `activity_log` (user_id,action,detail,created_at) VALUES
(1,'Login','Admin logged in',DATE_SUB(NOW(),INTERVAL 1 DAY)),
(1,'Added School','Added GS Butare',DATE_SUB(NOW(),INTERVAL 7 DAY)),
(1,'Added Fixture','Football U17 Boys MD1',DATE_SUB(NOW(),INTERVAL 5 DAY)),
(1,'Entered Result','GS Butare 3-1 Lycée Kigali',DATE_SUB(NOW(),INTERVAL 3 DAY));

-- ── FOREIGN KEYS ─────────────────────────────────────────────
ALTER TABLE `districts`     ADD FOREIGN KEY (`province_id`)   REFERENCES `provinces`(`id`);
ALTER TABLE `teams`         ADD FOREIGN KEY (`school_id`)     REFERENCES `schools`(`id`);
ALTER TABLE `teams`         ADD FOREIGN KEY (`sport_id`)      REFERENCES `sports`(`id`);
ALTER TABLE `players`       ADD FOREIGN KEY (`team_id`)       REFERENCES `teams`(`id`);
ALTER TABLE `players`       ADD FOREIGN KEY (`school_id`)     REFERENCES `schools`(`id`);
ALTER TABLE `fixtures`      ADD FOREIGN KEY (`competition_id`)REFERENCES `competitions`(`id`);
ALTER TABLE `fixtures`      ADD FOREIGN KEY (`home_team_id`)  REFERENCES `teams`(`id`);
ALTER TABLE `fixtures`      ADD FOREIGN KEY (`away_team_id`)  REFERENCES `teams`(`id`);
ALTER TABLE `results`       ADD FOREIGN KEY (`fixture_id`)    REFERENCES `fixtures`(`id`);
ALTER TABLE `results`       ADD FOREIGN KEY (`winner_team_id`)REFERENCES `teams`(`id`);
ALTER TABLE `standings`     ADD FOREIGN KEY (`competition_id`)REFERENCES `competitions`(`id`);
ALTER TABLE `standings`     ADD FOREIGN KEY (`team_id`)       REFERENCES `teams`(`id`);
