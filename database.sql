-- ============================================================
-- OLSHCO Marketing Tracker — Database Setup for InfinityFree
-- ============================================================
-- INSTRUCTIONS:
-- 1. Login to InfinityFree → Control Panel → MySQL Databases
-- 2. Create a database (note the full name e.g. epiz_12345_olshco)
-- 3. Open phpMyAdmin
-- 4. Select your database → click Import → upload this file
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ── USERS TABLE ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`               INT(11)      NOT NULL AUTO_INCREMENT,
    `name`             VARCHAR(100) NOT NULL,
    `email`            VARCHAR(150) NOT NULL,
    `password`         VARCHAR(255) NOT NULL,
    `role`             ENUM('admin','user') DEFAULT 'user',
    `avatar_path`      VARCHAR(255) DEFAULT NULL,
    `preferences`      TEXT         DEFAULT NULL,
    `reset_token`      VARCHAR(100) DEFAULT NULL,
    `reset_expires`    DATETIME     DEFAULT NULL,
    `login_attempts`   INT(3)       DEFAULT 0,
    `locked_until`     DATETIME     DEFAULT NULL,
    `remember_token`   VARCHAR(100) DEFAULT NULL,
    `remember_expires` DATETIME     DEFAULT NULL,
    `created_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── SCHOOLS TABLE ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `schools` (
    `id`             INT(11)      NOT NULL AUTO_INCREMENT,
    `school_name`    VARCHAR(200) NOT NULL,
    `address`        VARCHAR(300) DEFAULT NULL,
    `contact_person` VARCHAR(100) DEFAULT NULL,
    `contact_number` VARCHAR(20)  DEFAULT NULL,
    `year`           INT(4)       DEFAULT 2024,
    `bsit`           INT(6)       DEFAULT 0,
    `bscrim`         INT(6)       DEFAULT 0,
    `bshm`           INT(6)       DEFAULT 0,
    `bseduc`         INT(6)       DEFAULT 0,
    `bsoad`          INT(6)       DEFAULT 0,
    `total`          INT(6)       DEFAULT 0,
    `status`         ENUM('active','inactive') DEFAULT 'active',
    `created_by`     INT(11)      DEFAULT NULL,
    `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ANNOUNCEMENTS TABLE ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `announcements` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `user_id`    INT(11)      NOT NULL,
    `title`      VARCHAR(200) NOT NULL,
    `content`    TEXT         NOT NULL,
    `priority`   ENUM('normal','high','urgent') DEFAULT 'normal',
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── NOTIFICATIONS TABLE ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `user_id`    INT(11)      NOT NULL,
    `type`       VARCHAR(50)  DEFAULT 'info',
    `title`      VARCHAR(200) NOT NULL,
    `message`    TEXT         NOT NULL,
    `is_read`    TINYINT(1)   DEFAULT 0,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ACTIVITY LOGS TABLE ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `user_id`    INT(11)      DEFAULT NULL,
    `user_name`  VARCHAR(100) DEFAULT NULL,
    `action`     VARCHAR(500) NOT NULL,
    `ip_address` VARCHAR(45)  DEFAULT NULL,
    `module`     VARCHAR(50)  DEFAULT 'general',
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── SCHOOL VISITS TABLE ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `school_visits` (
    `id`          INT(11)      NOT NULL AUTO_INCREMENT,
    `school_id`   INT(11)      NOT NULL,
    `user_id`     INT(11)      NOT NULL,
    `visit_date`  DATE         NOT NULL,
    `purpose`     VARCHAR(300) NOT NULL,
    `notes`       TEXT         DEFAULT NULL,
    `status`      ENUM('planned','completed','cancelled') DEFAULT 'planned',
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `school_id` (`school_id`),
    KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── FOREIGN KEYS ──────────────────────────────────────────
ALTER TABLE `announcements`
    ADD CONSTRAINT `fk_ann_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `notifications`
    ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `school_visits`
    ADD CONSTRAINT `fk_visit_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_visit_user`   FOREIGN KEY (`user_id`)   REFERENCES `users` (`id`) ON DELETE CASCADE;

-- ── DEFAULT ADMIN ACCOUNT ─────────────────────────────────
-- Default password: password
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin OLSHCO', 'admin@olshco.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Juan dela Cruz', 'user@olshco.edu',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- ── REAL ENROLLMENT DATA (Table 10) ───────────────────────
INSERT INTO `schools` (`school_name`, `address`, `contact_person`, `contact_number`, `year`, `bsit`, `bscrim`, `bshm`, `bseduc`, `bsoad`, `total`, `status`, `created_by`) VALUES
('Baloi High School',                    'Lanao del Norte',  '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('Bartolome Sangalang National HS',      'Tarlac',           '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('ELJ',                                  'Nueva Ecija',      '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('Cuyapo National High School',          'Cuyapo, NE',       '', '', 2024, 32,  22,  52,   0,  7, 113,   'active', 1),
('Doctor Ramon High School',             'Nueva Ecija',      '', '', 2024, 32,  43,  44,  60, 22, 201,   'active', 1),
('Exequiel R. Lina High School',         'Nueva Ecija',      '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('Galvan National High School',          'Nueva Ecija',      '', '', 2024, 35,  25,  26,  37,  5, 128,   'active', 1),
('Holy Family Academy',                  'Nueva Ecija',      '', '', 2024, 28,  13,  28,  53,  4, 126,   'active', 1),
('LCK',                                  'Nueva Ecija',      '', '', 2024,  7,  23,  29,  22,  7,  88,   'active', 1),
('Macatcatuit High School',              'Nueva Ecija',      '', '', 2024,  8,   4,   8,   4,  2,  26,   'active', 1),
('Manacsac High School',                 'Nueva Ecija',      '', '', 2024, 23,   6,   7,  10,  1,  47,   'active', 1),
('Nagpandayan High School',              'Nueva Ecija',      '', '', 2024, 10,  11,   9,   5,  2,  37,   'active', 1),
('Pacac High School',                    'Nueva Ecija',      '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('San Andres High School',               'San Andres, NE',   '', '', 2024,  7,   7,   8,  17,  4,  43,   'active', 1),
('Solomon',                              'Nueva Ecija',      '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('Solomon High School',                  'Nueva Ecija',      '', '', 2024, 12,   0,   5,   4,  2,  23,   'active', 1),
('Sto. Rosario High School',             'Nueva Ecija',      '', '', 2024,  2,  13,  12,  15,  1,  43,   'active', 1),
('Talugtog Annex',                       'Nueva Ecija',      '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('Talugtog National High School',        'Talugtog, NE',     '', '', 2024,  0,   0,   0,   0,  0,   0,   'active', 1),
('TRADE National High School',           'Nueva Ecija',      '', '', 2024,  5,  10,  11,  12,  2,  40,   'active', 1),
('Triala National High School',          'Nueva Ecija',      '', '', 2024, 21,   7,  26,  26,  4,  84,   'active', 1),
('OLSHCO',                               'Guimba, NE',       'Admin OLSHCO', '(044) 000-0000', 2024, 222, 184, 265, 265, 63, 999, 'active', 1);

-- ── WELCOME ANNOUNCEMENT ──────────────────────────────────
INSERT INTO `announcements` (`user_id`, `title`, `content`, `priority`) VALUES
(1, '🎓 Welcome to OLSHCO Marketing Tracker!', 'The Marketing Tracker System is now live. This system tracks student enrollment data from our partner high schools. Please keep all records updated regularly.', 'high'),
(1, '📊 SY 2024-2025 Enrollment Drive', 'The enrollment campaign is ongoing. Current target: 1,200 total students. Please coordinate with your assigned schools and update records after each visit.', 'normal'),
(1, '⚠️ Data Submission Reminder', 'All marketing staff must ensure school records are updated. Contact admin for any data corrections or school additions.', 'urgent');

-- ── SAMPLE NOTIFICATIONS ──────────────────────────────────
INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`) VALUES
(1, 'success', 'System Ready', 'OLSHCO Marketing Tracker is successfully deployed.'),
(2, 'info',    'Welcome!',     'Welcome to OLSHCO Marketing Tracker. Your account is now active.');
