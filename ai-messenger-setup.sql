-- SQL script to create AI Messenger table
-- Run this in your MySQL database to set up the messenger logging system

CREATE TABLE IF NOT EXISTS `ai_messenger_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` VARCHAR(255) NOT NULL,
  `user_type` VARCHAR(50) NOT NULL COMMENT 'patient, doctor, guest',
  `message` LONGTEXT NOT NULL,
  `sender` VARCHAR(50) NOT NULL COMMENT 'user or ai',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- You can run this query in phpMyAdmin or MySQL command line:
-- mysql -u root -p myhmsdb < ai-messenger-setup.sql
