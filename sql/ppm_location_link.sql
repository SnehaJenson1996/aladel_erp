-- AMC PPM: map location link. Run once.
ALTER TABLE `amc_ppm_master`
  ADD COLUMN `location_link` VARCHAR(1000) NULL DEFAULT NULL AFTER `project_name`;
