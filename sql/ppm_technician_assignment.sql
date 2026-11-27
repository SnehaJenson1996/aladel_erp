-- Visit-level technician for each PPM schedule row (employee_master.employee_id)
ALTER TABLE `amc_ppm_summary`
  ADD COLUMN `technician_id` INT(11) NULL DEFAULT NULL AFTER `ppm_status`,
  ADD INDEX `idx_ppm_technician` (`technician_id`);

-- Optional one-time clean-up: convert typed technician names in the per-unit rows to employee ids.
-- Review the SELECT first; unmatched names stay as they are and show as "(old entry)" on the edit screen.
-- SELECT d.ppm_tech, e.employee_id, e.employee_name
--   FROM amc_ppm_details d JOIN employee_master e ON LOWER(TRIM(d.ppm_tech)) = LOWER(TRIM(e.employee_name));
-- UPDATE amc_ppm_details d JOIN employee_master e ON LOWER(TRIM(d.ppm_tech)) = LOWER(TRIM(e.employee_name))
--    SET d.ppm_tech = e.employee_id;
