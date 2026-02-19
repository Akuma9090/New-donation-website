-- ==============================================
-- Database: donate_now
-- ==============================================
CREATE DATABASE IF NOT EXISTS donate_now;
USE donate_now;

-- ==============================================
-- Table structure for `users`
-- ==============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `user_type` ENUM('donor','requester','admin') NOT NULL DEFAULT 'donor',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin
INSERT INTO `users` (`name`, `email`, `password`, `user_type`)
VALUES ('Admin', 'admin@donatenow.com', MD5('admin123'), 'admin');

-- ==============================================
-- Table structure for `donations`
-- ==============================================
CREATE TABLE IF NOT EXISTS `donations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `donation_type` ENUM('money','items','volunteer') NOT NULL,
  `amount` DECIMAL(10,2) DEFAULT 0,
  `item_name` VARCHAR(255),
  `item_description` TEXT,
  `message` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================
-- Table structure for `site_settings`
-- ==============================================
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` VARCHAR(255) DEFAULT 'DonateNow',
  `contact_email` VARCHAR(255) DEFAULT 'contact@donatenow.org',
  `contact_phone` VARCHAR(50) DEFAULT '+1 234 567 890',
  `logo` VARCHAR(255) DEFAULT NULL,
  `donation_types` VARCHAR(255) DEFAULT 'money,items,volunteer',
  `theme_color` VARCHAR(20) DEFAULT '#009688',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO `site_settings` (`site_name`, `contact_email`, `contact_phone`, `donation_types`, `theme_color`)
VALUES ('DonateNow', 'contact@donatenow.org', '+1 234 567 890', 'money,items,volunteer', '#009688');
