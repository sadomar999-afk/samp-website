-- Extra tables for GTA-MP style portal (run once)

CREATE TABLE IF NOT EXISTS `web_news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(160) NOT NULL,
  `body` TEXT NOT NULL,
  `author` VARCHAR(32) NOT NULL DEFAULT 'Admin',
  `category` VARCHAR(32) NOT NULL DEFAULT 'News',
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_shoutbox` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `web_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `username` VARCHAR(32) NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_forum_cats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `sort` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_forum_topics` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cat_id` INT UNSIGNED NOT NULL,
  `web_user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(32) NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` INT UNSIGNED NOT NULL DEFAULT 0,
  `replies` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `cat` (`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_forum_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `topic_id` INT UNSIGNED NOT NULL,
  `web_user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(32) NOT NULL,
  `body` TEXT NOT NULL,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `topic` (`topic_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_polls` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(200) NOT NULL,
  `options_json` TEXT NOT NULL,
  `votes_json` TEXT NOT NULL,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_media` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` ENUM('video','screenshot') NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `url` VARCHAR(255) NOT NULL DEFAULT '',
  `author` VARCHAR(32) NOT NULL DEFAULT '',
  `likes` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `web_blogs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `web_user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(32) NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `body` TEXT NOT NULL,
  `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `web_forum_cats` (`id`,`name`,`description`,`sort`) VALUES
(1,'General','General discussion about the community',1),
(2,'SA-MP Freeroam','Talk about the freeroam server',2),
(3,'Suggestions','Ideas and feedback',3),
(4,'Support','Help and bug reports',4),
(5,'Off-topic','Everything else',5);

INSERT INTO `web_news` (`title`,`body`,`author`,`category`,`created_at`)
SELECT 'Welcome to GTA-MP.CZ Freeroam','Our freeroam server and website are online. Link your account, visit the game shop, and join contests.','Admin','News',UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `web_news` LIMIT 1);

INSERT INTO `web_polls` (`question`,`options_json`,`votes_json`,`created_at`,`active`)
SELECT 'What should we improve next?','[\"Jobs\",\"Shop\",\"Events\",\"Map\"]','{\"0\":0,\"1\":0,\"2\":0,\"3\":0}',UNIX_TIMESTAMP(),1
WHERE NOT EXISTS (SELECT 1 FROM `web_polls` LIMIT 1);
