-- Only needed if ppm_portal.sql was ALREADY imported before the "all fields editable / no limits" change.
-- (A fresh import of the updated ppm_portal.sql already contains all of this.)
ALTER TABLE `ppm_reports`
  MODIFY `report_no` VARCHAR(50) NOT NULL,
  MODIFY `tech_name` TEXT,
  MODIFY `customer_name` TEXT,
  ADD COLUMN `report_title` TEXT NULL AFTER `tech_name`,
  ADD COLUMN `header_customer` TEXT NULL AFTER `report_title`,
  ADD COLUMN `visit_label` TEXT NULL AFTER `header_customer`,
  ADD COLUMN `location_reference` TEXT NULL AFTER `visit_label`,
  ADD COLUMN `brand_model` TEXT NULL AFTER `location_reference`;

ALTER TABLE `ppm_report_answers`
  MODIFY `activity` TEXT NOT NULL,
  MODIFY `observation` TEXT,
  MODIFY `remarks` TEXT;

ALTER TABLE `ppm_checklist_items` MODIFY `activity` TEXT NOT NULL;
ALTER TABLE `ppm_equipment_master` MODIFY `report_title` TEXT NOT NULL;
