-- Pastikan database & tabel ada, lalu kosongkan data RSVP.
-- Jalankan ini di phpMyAdmin (tab SQL).

CREATE DATABASE IF NOT EXISTS `undangan_ratih_yogi`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `undangan_ratih_yogi`;

CREATE TABLE IF NOT EXISTS `rsvp` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `status` enum('hadir','tidak','ragu') NOT NULL DEFAULT 'hadir',
  `message` varchar(300) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

TRUNCATE TABLE `rsvp`;
