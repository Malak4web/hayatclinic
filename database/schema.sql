-- ============================================================================
-- Hayat Dental Clinics (عيادات حياة لطب الأسنان)
-- Pure MySQL 8.0+ Database Schema (InnoDB, utf8mb4_unicode_ci)
-- You can either run `php artisan migrate --seed` OR import this file directly.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `hayat_clinic`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `hayat_clinic`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'clinic_manager', 'reception') NOT NULL DEFAULT 'clinic_manager',
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_tokens` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `token_hash` VARCHAR(64) NOT NULL UNIQUE,
  `device_name` VARCHAR(255) NULL,
  `last_used_at` TIMESTAMP NULL,
  `expires_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `fk_admin_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `branches` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `name_ar` VARCHAR(255) NOT NULL,
  `name_en` VARCHAR(255) NOT NULL,
  `address_ar` VARCHAR(255) NOT NULL,
  `address_en` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `whatsapp` VARCHAR(30) NOT NULL,
  `working_hours_ar` VARCHAR(255) NOT NULL,
  `working_hours_en` VARCHAR(255) NOT NULL,
  `map_url` VARCHAR(255) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `doctors` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `name_ar` VARCHAR(255) NOT NULL,
  `name_en` VARCHAR(255) NOT NULL,
  `title_ar` VARCHAR(255) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `specialty_ar` VARCHAR(255) NOT NULL,
  `specialty_en` VARCHAR(255) NOT NULL,
  `bio_ar` TEXT NOT NULL,
  `bio_en` TEXT NOT NULL,
  `credentials` VARCHAR(255) NULL,
  `experience_years` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `avatar_url` VARCHAR(255) NULL,
  `primary_branch_id` BIGINT UNSIGNED NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `fk_doctors_branch` FOREIGN KEY (`primary_branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `services` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `category` VARCHAR(50) NOT NULL DEFAULT 'cosmetic',
  `name_ar` VARCHAR(255) NOT NULL,
  `name_en` VARCHAR(255) NOT NULL,
  `short_desc_ar` VARCHAR(500) NOT NULL,
  `short_desc_en` VARCHAR(500) NOT NULL,
  `full_desc_ar` TEXT NOT NULL,
  `full_desc_en` TEXT NOT NULL,
  `duration_ar` VARCHAR(100) NOT NULL,
  `duration_en` VARCHAR(100) NOT NULL,
  `visits_ar` VARCHAR(100) NOT NULL,
  `visits_en` VARCHAR(100) NOT NULL,
  `starting_price_egp` INT UNSIGNED NULL,
  `image_url` VARCHAR(255) NULL,
  `steps_ar` JSON NULL,
  `steps_en` JSON NULL,
  `faqs_ar` JSON NULL,
  `faqs_en` JSON NULL,
  `lead_doctor_id` BIGINT UNSIGNED NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `fk_services_doctor` FOREIGN KEY (`lead_doctor_id`) REFERENCES `doctors`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `packages` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `badge_ar` VARCHAR(255) NULL,
  `badge_en` VARCHAR(255) NULL,
  `name_ar` VARCHAR(255) NOT NULL,
  `name_en` VARCHAR(255) NOT NULL,
  `subtitle_ar` VARCHAR(255) NOT NULL,
  `subtitle_en` VARCHAR(255) NOT NULL,
  `price_label_ar` VARCHAR(255) NOT NULL,
  `price_label_en` VARCHAR(255) NOT NULL,
  `starting_price_egp` INT UNSIGNED NULL,
  `features_ar` JSON NOT NULL,
  `features_en` JSON NOT NULL,
  `is_popular` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `before_after_cases` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `service_id` BIGINT UNSIGNED NULL,
  `doctor_id` BIGINT UNSIGNED NULL,
  `category` VARCHAR(50) NOT NULL,
  `title_ar` VARCHAR(255) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `summary_ar` VARCHAR(500) NOT NULL,
  `summary_en` VARCHAR(500) NOT NULL,
  `duration_ar` VARCHAR(80) NOT NULL,
  `duration_en` VARCHAR(80) NOT NULL,
  `before_image_url` VARCHAR(255) NOT NULL,
  `after_image_url` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `fk_cases_service` FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cases_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `patient_name` VARCHAR(255) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `source` VARCHAR(50) NOT NULL DEFAULT 'Google',
  `branch_name_ar` VARCHAR(255) NULL,
  `branch_name_en` VARCHAR(255) NULL,
  `comment_ar` TEXT NOT NULL,
  `comment_en` TEXT NOT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `appointments` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `booking_code` VARCHAR(24) NOT NULL UNIQUE,
  `branch_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NULL,
  `doctor_id` BIGINT UNSIGNED NULL,
  `patient_name` VARCHAR(255) NOT NULL,
  `patient_phone` VARCHAR(30) NOT NULL,
  `patient_email` VARCHAR(255) NULL,
  `appointment_date` DATE NOT NULL,
  `time_slot` VARCHAR(20) NOT NULL,
  `notes` TEXT NULL,
  `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `admin_notes` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  INDEX `idx_branch_date_slot` (`branch_id`, `appointment_date`, `time_slot`),
  CONSTRAINT `fk_appointments_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_appointments_service` FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_appointments_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `online_consultations` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `reference_code` VARCHAR(24) NOT NULL UNIQUE,
  `branch_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NULL,
  `patient_name` VARCHAR(255) NOT NULL,
  `patient_phone` VARCHAR(30) NOT NULL,
  `concern_type` VARCHAR(100) NOT NULL,
  `patient_notes` TEXT NULL,
  `xray_image_path` VARCHAR(255) NULL,
  `status` ENUM('new', 'under_review', 'plan_ready', 'booked') NOT NULL DEFAULT 'new',
  `doctor_plan_notes` TEXT NULL,
  `estimated_cost_range` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `fk_consultations_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_consultations_service` FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
