-- ==============================================================================
-- Web Optimizer - Hostinger / cPanel / XAMPP MySQL Leads Schema
-- Instructions:
--   1. Create your MySQL Database in Hostinger hPanel (Databases -> Management)
--   2. Open phpMyAdmin -> select your newly created database on the left
--   3. Click "Import" -> upload this schema.sql file -> click "Go"
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `wo_leads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ref_id` VARCHAR(40) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(32) NOT NULL,
  `email` VARCHAR(160) NOT NULL DEFAULT 'Not provided',
  `service` VARCHAR(160) NOT NULL DEFAULT 'General Service Enquiry',
  `requirement` TEXT NULL,
  `source_url` VARCHAR(255) NOT NULL DEFAULT '',
  `client_ip` VARCHAR(64) NOT NULL DEFAULT '',
  `status` ENUM('New', 'Contacted', 'Proposal Sent', 'Negotiation', 'Won', 'Lost') NOT NULL DEFAULT 'New',
  `deal_value` VARCHAR(40) NOT NULL DEFAULT '',
  `notes` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_ref_id` (`ref_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_phone` (`phone`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `wo_admin_auth` (
  `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  `pin_hash` VARCHAR(255) NOT NULL,
  `admin_email` VARCHAR(160) NOT NULL DEFAULT 'weboptimizer.in@gmail.com',
  `otp_hash` VARCHAR(255) NULL DEFAULT NULL,
  `otp_expires_at` DATETIME NULL DEFAULT NULL,
  `otp_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `last_otp_sent_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
