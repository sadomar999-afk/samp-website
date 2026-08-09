-- Web shop bridge tables (same database as playersdata)

CREATE TABLE IF NOT EXISTS `web_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(32) NOT NULL,
  `email` VARCHAR(128) NOT NULL DEFAULT '',
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_links` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `web_user_id` INT UNSIGNED NOT NULL,
  `player_name` VARCHAR(24) NOT NULL,
  `player_id` INT NOT NULL DEFAULT 0,
  `linked_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web_user` (`web_user_id`),
  UNIQUE KEY `player_name` (`player_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `web_user_id` INT UNSIGNED NOT NULL,
  `player_name` VARCHAR(24) NOT NULL,
  `order_type` VARCHAR(32) NOT NULL,
  `payload` VARCHAR(255) NOT NULL DEFAULT '',
  `ugc_cents` INT NOT NULL DEFAULT 0,
  `status` ENUM('pending','delivered','failed') NOT NULL DEFAULT 'pending',
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  `delivered_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
