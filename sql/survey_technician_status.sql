-- Technician portal: status of a survey enquiry. Run once.
ALTER TABLE `site_survey_master`
  ADD COLUMN `technician_status` VARCHAR(30) NULL DEFAULT NULL AFTER `visit_type`;
