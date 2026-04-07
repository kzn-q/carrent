-- ================================================================
-- CarRent Pro — Base de données complète
-- Compatible MySQL 5.7+ / MariaDB 10.3+
-- Importer via phpMyAdmin ou : mysql -u root carrent_pro < carrent_pro.sql
-- ================================================================

CREATE DATABASE IF NOT EXISTS `carrent_pro`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `carrent_pro`;

-- ── USERS ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(100)    NOT NULL,
  `email`             VARCHAR(191)    NOT NULL UNIQUE,
  `phone`             VARCHAR(20)     DEFAULT NULL,
  `avatar`            VARCHAR(255)    DEFAULT NULL,
  `email_verified_at` TIMESTAMP       DEFAULT NULL,
  `password`          VARCHAR(255)    NOT NULL,
  `role`              ENUM('admin','client') NOT NULL DEFAULT 'client',
  `is_active`         TINYINT(1)      NOT NULL DEFAULT 1,
  `remember_token`    VARCHAR(100)    DEFAULT NULL,
  `created_at`        TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── CARS ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `cars` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `marque`           VARCHAR(100)    NOT NULL,
  `modele`           VARCHAR(100)    NOT NULL,
  `immatriculation`  VARCHAR(20)     NOT NULL UNIQUE,
  `annee`            YEAR            NOT NULL,
  `couleur`          VARCHAR(50)     NOT NULL,
  `type`             ENUM('berline','suv','citadine','cabriolet','utilitaire','luxe','sport','monospace') NOT NULL,
  `carburant`        ENUM('essence','diesel','electrique','hybride','gpl') NOT NULL,
  `transmission`     ENUM('manuelle','automatique') NOT NULL,
  `places`           INT             NOT NULL DEFAULT 5,
  `prix_par_jour`    DECIMAL(10,2)   NOT NULL,
  `image_principale` VARCHAR(255)    DEFAULT NULL,
  `description`      TEXT            DEFAULT NULL,
  `climatisation`    TINYINT(1)      NOT NULL DEFAULT 1,
  `gps`              TINYINT(1)      NOT NULL DEFAULT 0,
  `bluetooth`        TINYINT(1)      NOT NULL DEFAULT 0,
  `kilometrage`      INT             NOT NULL DEFAULT 0,
  `statut`           ENUM('disponible','reservee','louee','maintenance','indisponible') NOT NULL DEFAULT 'disponible',
  `created_at`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── RESERVATIONS ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `reservations` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`          BIGINT UNSIGNED NOT NULL,
  `car_id`           BIGINT UNSIGNED NOT NULL,
  `date_debut`       DATE            NOT NULL,
  `date_fin`         DATE            NOT NULL,
  `lieu_depart`      VARCHAR(255)    DEFAULT NULL,
  `lieu_retour`      VARCHAR(255)    DEFAULT NULL,
  `remarques`        TEXT            DEFAULT NULL,
  `nombre_jours`     INT             NOT NULL,
  `prix_total`       DECIMAL(10,2)   NOT NULL,
  `statut`           ENUM('en_attente','confirmee','annulee','terminee') NOT NULL DEFAULT 'en_attente',
  `reference`        VARCHAR(60)     NOT NULL UNIQUE,
  `confirmed_at`     TIMESTAMP       DEFAULT NULL,
  `cancelled_at`     TIMESTAMP       DEFAULT NULL,
  `motif_annulation` TEXT            DEFAULT NULL,
  `created_at`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_car_id_foreign`  (`car_id`),
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users`  (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_car_id_foreign`  FOREIGN KEY (`car_id`)  REFERENCES `cars`   (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── CAR IMAGES ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `car_images` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `car_id`       BIGINT UNSIGNED NOT NULL,
  `image_path`   VARCHAR(255)    NOT NULL,
  `ordre`        INT             NOT NULL DEFAULT 0,
  `is_principale` TINYINT(1)     NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `car_images_car_id_foreign` (`car_id`),
  CONSTRAINT `car_images_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── NOTIFICATIONS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    BIGINT UNSIGNED NOT NULL,
  `titre`      VARCHAR(255)    NOT NULL,
  `message`    TEXT            NOT NULL,
  `type`       ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `icon`       VARCHAR(100)    DEFAULT NULL,
  `is_read`    TINYINT(1)      NOT NULL DEFAULT 0,
  `link`       VARCHAR(255)    DEFAULT NULL,
  `created_at` TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── MIGRATIONS TABLE ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `migrations` (
  `id`        INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255)    NOT NULL,
  `batch`     INT             NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
  ('2024_01_01_000001_create_users_table',        1),
  ('2024_01_01_000002_create_cars_table',         1),
  ('2024_01_01_000003_create_reservations_table', 1),
  ('2024_01_01_000004_create_car_images_table',   1),
  ('2024_01_01_000005_create_notifications_table',1);

-- ── DEMO DATA ─────────────────────────────────────────────────

-- Password for all users = "password" (bcrypt)
INSERT INTO `users` (`name`, `email`, `phone`, `password`, `role`, `is_active`) VALUES
('Admin CarRent',  'admin@carrentpro.com', '+212 6 00 00 00 01', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',  1),
('Youssef Benali', 'youssef@example.com',  '+212 6 11 22 33 44', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1),
('Fatima Zahra',   'fatima@example.com',   '+212 6 22 33 44 55', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1),
('Mehdi Alaoui',   'mehdi@example.com',    '+212 6 33 44 55 66', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1),
('Sara Tazi',      'sara@example.com',     '+212 6 44 55 66 77', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1),
('Karim Berrada',  'karim@example.com',    '+212 6 55 66 77 88', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1),
('Amina Idrissi',  'amina@example.com',    '+212 6 66 77 88 99', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1);

INSERT INTO `cars` (`marque`,`modele`,`immatriculation`,`annee`,`couleur`,`type`,`carburant`,`transmission`,`places`,`prix_par_jour`,`description`,`climatisation`,`gps`,`bluetooth`,`kilometrage`,`statut`) VALUES
('BMW',        'Série 3',    'AA-123-BB', 2023,'Noir',    'berline',   'essence',    'automatique',5, 350.00,'La BMW Série 3, symbole de l\'élégance et de la performance sportive.',                  1,1,1, 15000,'disponible'),
('Mercedes',   'Classe C',   'CC-456-DD', 2023,'Blanc',   'berline',   'hybride',    'automatique',5, 420.00,'La Mercedes Classe C hybride, l\'alliance parfaite du luxe et de l\'efficacité.',       1,1,1,  8000,'disponible'),
('Audi',       'Q5',         'EE-789-FF', 2022,'Gris',    'suv',       'diesel',     'automatique',5, 380.00,'L\'Audi Q5, le SUV premium par excellence.',                                          1,1,1, 22000,'disponible'),
('Range Rover','Evoque',     'GG-012-HH', 2023,'Rouge',   'suv',       'essence',    'automatique',5, 550.00,'Le Range Rover Evoque, l\'icône du luxe urbain.',                                     1,1,1,  5000,'disponible'),
('Porsche',    '911',        'II-345-JJ', 2022,'Argent',  'sport',     'essence',    'automatique',2, 800.00,'La Porsche 911, la sportive légendaire. PDK 8 vitesses, 450 ch.',                      1,1,1, 12000,'disponible'),
('Tesla',      'Model 3',    'KK-678-LL', 2023,'Blanc',   'berline',   'electrique', 'automatique',5, 290.00,'La Tesla Model 3, la révolution électrique. 500 km d\'autonomie.',                    1,1,1,  3000,'disponible'),
('Peugeot',    '3008',       'MM-901-NN', 2022,'Bleu',    'suv',       'diesel',     'automatique',5, 180.00,'Le Peugeot 3008, le SUV familial primé.',                                             1,1,1, 35000,'disponible'),
('Renault',    'Clio',       'OO-234-PP', 2023,'Rouge',   'citadine',  'essence',    'manuelle',   5,  95.00,'La Renault Clio 5, la citadine parfaite.',                                            1,0,1, 18000,'disponible'),
('Volkswagen', 'Golf',       'QQ-567-RR', 2022,'Noir',    'berline',   'diesel',     'manuelle',   5, 120.00,'La Volkswagen Golf, la référence des berlines compactes.',                             1,0,1, 45000,'disponible'),
('Toyota',     'RAV4',       'SS-890-TT', 2022,'Vert',    'suv',       'hybride',    'automatique',5, 220.00,'Le Toyota RAV4 hybride, fiabilité légendaire.',                                       1,1,1, 28000,'disponible'),
('Ford',       'Mustang',    'UU-123-VV', 2022,'Jaune',   'cabriolet', 'essence',    'automatique',4, 450.00,'La Ford Mustang Cabriolet, l\'icône américaine. V8 5.0L.',                             1,1,1,  9000,'disponible'),
('Dacia',      'Duster',     'WW-456-XX', 2023,'Orange',  'suv',       'diesel',     'manuelle',   5, 110.00,'Le Dacia Duster, le SUV accessible. Robuste et économique.',                          1,0,1, 12000,'disponible');

INSERT INTO `reservations` (`user_id`,`car_id`,`date_debut`,`date_fin`,`lieu_depart`,`lieu_retour`,`nombre_jours`,`prix_total`,`statut`,`reference`,`confirmed_at`) VALUES
(2,1, DATE_SUB(CURDATE(),INTERVAL 10 DAY), DATE_SUB(CURDATE(),INTERVAL 7 DAY),  'Agadir Aéroport',  'Agadir Aéroport',   3, 1050.00,'terminee',  'RES-DEMO0000001', NOW()),
(3,3, DATE_SUB(CURDATE(),INTERVAL 5 DAY),  DATE_SUB(CURDATE(),INTERVAL 2 DAY),  'Casablanca Centre','Casablanca Centre',  3, 1140.00,'terminee',  'RES-DEMO0000002', NOW()),
(4,6, CURDATE(),                           DATE_ADD(CURDATE(),INTERVAL 3 DAY),  'Rabat Aéroport',   'Rabat Agdal',        3,  870.00,'confirmee', 'RES-DEMO0000003', NOW()),
(5,2, DATE_ADD(CURDATE(),INTERVAL 2 DAY),  DATE_ADD(CURDATE(),INTERVAL 5 DAY),  'Marrakech',        'Marrakech',          3, 1260.00,'confirmee', 'RES-DEMO0000004', NOW()),
(6,8, DATE_ADD(CURDATE(),INTERVAL 7 DAY),  DATE_ADD(CURDATE(),INTERVAL 10 DAY), 'Fès Centre',       'Fès Centre',         3,  285.00,'en_attente','RES-DEMO0000005', NULL),
(7,4, DATE_ADD(CURDATE(),INTERVAL 14 DAY), DATE_ADD(CURDATE(),INTERVAL 18 DAY), 'Tanger Port',      'Tanger Port',        4, 2200.00,'en_attente','RES-DEMO0000006', NULL),
(2,9, DATE_SUB(CURDATE(),INTERVAL 20 DAY), DATE_SUB(CURDATE(),INTERVAL 16 DAY), 'Agadir',           'Agadir',             4,  480.00,'annulee',  'RES-DEMO0000007', NULL);

INSERT INTO `notifications` (`user_id`,`titre`,`message`,`type`,`icon`,`is_read`) VALUES
(1,'Nouvelle réservation',   '6 réservations en base de données. 2 en attente de confirmation.','info',   'bi-bell-fill',          0),
(2,'Bienvenue !',            'Bienvenue sur CarRent Pro. Découvrez notre flotte premium.',      'success','bi-stars',               1),
(4,'Réservation confirmée !','Votre Tesla Model 3 est confirmée pour votre séjour à Rabat.',  'success','bi-check-circle-fill',   0),
(5,'Réservation confirmée !','Votre Mercedes Classe C est prête pour Marrakech. Bon voyage !','success','bi-check-circle-fill',   0);
