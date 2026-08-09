-- Website lottery (GTA-MP style) — same DB as playersdata

CREATE TABLE IF NOT EXISTS `web_lottery_rounds` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `status` ENUM('open','closed') NOT NULL DEFAULT 'open',
  `ticket_price_cents` INT NOT NULL DEFAULT 50,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  `drawn_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_lottery_tickets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `round_id` INT UNSIGNED NOT NULL,
  `ticket_num` TINYINT UNSIGNED NOT NULL,
  `owner_web_user_id` INT UNSIGNED NULL,
  `owner_player_name` VARCHAR(24) NULL,
  `bought_at` INT UNSIGNED NOT NULL DEFAULT 0,
  `prize_type` ENUM('none','xp','ugc') NOT NULL DEFAULT 'none',
  `prize_amount` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `round_ticket` (`round_id`, `ticket_num`),
  KEY `round_id` (`round_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
