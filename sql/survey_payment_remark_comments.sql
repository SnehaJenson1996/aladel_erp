-- Technician portal: payment remark and comments. Run once, after survey_technician_status.sql.
ALTER TABLE `site_survey_master`
  ADD COLUMN `payment_remark` VARCHAR(500) NULL DEFAULT NULL AFTER `payment_status`,
  ADD COLUMN `technician_comments` TEXT NULL AFTER `payment_remark`;
