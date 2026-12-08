-- ==============================================================================
-- Web Optimizer - MySQL / MariaDB Leads Database Schema
-- Import this file into phpMyAdmin / cPanel MySQL Databases / MySQL CLI
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `weboptimizer_leads`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `weboptimizer_leads`;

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
