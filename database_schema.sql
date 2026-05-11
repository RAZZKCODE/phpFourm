-- ===============================================
-- Database: e-idea
-- Forum Application Database Schema
-- ===============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS `e-idea`;
USE `e-idea`;

-- ===============================================
-- Table 1: users
-- ===============================================
CREATE TABLE IF NOT EXISTS `users` (
  `sno` INT NOT NULL AUTO_INCREMENT,
  `user_email` VARCHAR(100) NOT NULL UNIQUE,
  `user_pass` VARCHAR(255) NOT NULL,
  `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`sno`),
  INDEX `idx_user_email` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- Table 2: e-idea (Categories)
-- ===============================================
CREATE TABLE IF NOT EXISTS `e-idea` (
  `card_id` INT NOT NULL AUTO_INCREMENT,
  `card_title` VARCHAR(255) NOT NULL,
  `card_description` LONGTEXT NOT NULL,
  `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`card_id`),
  INDEX `idx_card_id` (`card_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- Table 3: threads (Questions/Posts)
-- ===============================================
CREATE TABLE IF NOT EXISTS `threads` (
  `thread_id` INT NOT NULL AUTO_INCREMENT,
  `thread_title` VARCHAR(500) NOT NULL,
  `thread_description` LONGTEXT NOT NULL,
  `thread_cat_id` INT NOT NULL,
  `thread_user_id` INT NOT NULL,
  `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`thread_id`),
  FOREIGN KEY (`thread_cat_id`) REFERENCES `e-idea`(`card_id`) ON DELETE CASCADE,
  FOREIGN KEY (`thread_user_id`) REFERENCES `users`(`sno`) ON DELETE CASCADE,
  INDEX `idx_thread_cat_id` (`thread_cat_id`),
  INDEX `idx_thread_user_id` (`thread_user_id`),
  INDEX `idx_thread_id` (`thread_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- Table 4: replies (Answers/Comments)
-- ===============================================
CREATE TABLE IF NOT EXISTS `replies` (
  `reply_id` INT NOT NULL AUTO_INCREMENT,
  `reply_user_id` INT NOT NULL,
  `reply_content` LONGTEXT NOT NULL,
  `thread_id` INT NOT NULL,
  `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`reply_id`),
  FOREIGN KEY (`reply_user_id`) REFERENCES `users`(`sno`) ON DELETE CASCADE,
  FOREIGN KEY (`thread_id`) REFERENCES `threads`(`thread_id`) ON DELETE CASCADE,
  INDEX `idx_reply_user_id` (`reply_user_id`),
  INDEX `idx_reply_thread_id` (`thread_id`),
  INDEX `idx_reply_id` (`reply_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- Sample Data (Optional)
-- ===============================================

-- Insert sample categories
INSERT INTO `e-idea` (`card_title`, `card_description`) VALUES
('Web Development', 'Discuss web development topics including HTML, CSS, JavaScript, PHP, and more'),
('Mobile Development', 'Questions and discussions about Android, iOS, and cross-platform mobile app development'),
('Database Design', 'Topics related to database design, SQL, NoSQL, and database optimization'),
('UI/UX Design', 'Discussions about user interface and user experience design principles and tools'),
('DevOps & Deployment', 'Topics about deployment, Docker, CI/CD pipelines, and server management');

-- ===============================================
-- Indexes for Performance Optimization
-- ===============================================
-- Indexes are already created with the tables above
-- Additional indexes can be added if needed for specific queries

-- ===============================================
-- Constraints Summary
-- ===============================================
-- - users.sno: Primary Key
-- - e-idea.card_id: Primary Key
-- - threads.thread_id: Primary Key with Foreign Keys to e-idea and users
-- - replies.reply_id: Primary Key with Foreign Keys to users and threads
-- - Foreign Keys have ON DELETE CASCADE for data integrity
-- ===============================================
