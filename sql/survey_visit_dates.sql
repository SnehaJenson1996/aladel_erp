-- Technician portal: start / end date for Callout and Installation visits. Run once.
ALTER TABLE `site_survey_master`
  ADD COLUMN `visit_start_date` DATE NULL DEFAULT NULL AFTER `visit_type`,
  ADD COLUMN `visit_end_date` DATE NULL DEFAULT NULL AFTER `visit_start_date`;
