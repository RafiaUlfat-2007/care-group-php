-- =====================================================================
-- CARE Group — Incremental migration: Doctor Schedule Management
-- Run this ONLY if you already have an existing `care_db` database and
-- do NOT want to re-import the full care_db.sql from scratch.
-- It is safe to re-run (uses IF NOT EXISTS / checks before inserting).
-- =====================================================================

USE `care_db`;

-- 1. New table that powers the doctor "Create / Edit / Delete time slots"
--    feature and the patient "select an available time slot" booking flow.
CREATE TABLE IF NOT EXISTS `doctor_schedules` (
  `schedule_id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `doctor_id`               INT UNSIGNED NOT NULL,
  `day_of_week`             ENUM('Mon','Tue','Wed','Thu','Fri','Sat','Sun') NOT NULL,
  `start_time`              TIME NOT NULL,
  `end_time`                TIME NOT NULL,
  `slot_duration_minutes`   SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  `is_active`               TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`              DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`schedule_id`),
  KEY `idx_sched_doctor` (`doctor_id`),
  KEY `idx_sched_doctor_day` (`doctor_id`, `day_of_week`),
  CONSTRAINT `fk_sched_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`doctor_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Make sure the columns the new Doctor Profile page needs already
--    exist (no-ops if your `doctors` table already has them, which it
--    does if it came from the project's care_db.sql).
SET @col_exists := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'doctors' AND COLUMN_NAME = 'profile_photo'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE `doctors` ADD COLUMN `profile_photo` VARCHAR(255) DEFAULT NULL AFTER `bio`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3. Backfill one weekly schedule row per doctor from the legacy
--    `available_days` / `available_time` free-text fields, ONLY for
--    doctors that don't already have any rows in doctor_schedules.
--    (Safe to run multiple times — it skips doctors who already have rows.)
INSERT INTO `doctor_schedules` (`doctor_id`, `day_of_week`, `start_time`, `end_time`, `slot_duration_minutes`)
SELECT d.doctor_id, days.day_code,
       COALESCE(STR_TO_DATE(TRIM(SUBSTRING_INDEX(d.available_time, '-', 1)), '%H:%i'), '09:00:00'),
       COALESCE(STR_TO_DATE(TRIM(SUBSTRING_INDEX(d.available_time, '-', -1)), '%H:%i'), '17:00:00'),
       30
FROM `doctors` d
JOIN (
  SELECT 'Mon' AS day_code, 'Mon' AS day_label UNION ALL SELECT 'Tue','Tue' UNION ALL
  SELECT 'Wed','Wed' UNION ALL SELECT 'Thu','Thu' UNION ALL SELECT 'Fri','Fri' UNION ALL
  SELECT 'Sat','Sat' UNION ALL SELECT 'Sun','Sun'
) days ON FIND_IN_SET(days.day_label, REPLACE(d.available_days, ' ', '')) > 0
WHERE d.available_days IS NOT NULL AND d.available_days <> ''
  AND NOT EXISTS (SELECT 1 FROM doctor_schedules s WHERE s.doctor_id = d.doctor_id);

-- Done. Doctors with no legacy `available_days` value will simply start
-- with an empty schedule and can add their own slots from
-- doctor/availability.php.
