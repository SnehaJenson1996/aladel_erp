-- Only needed if ppm_unit_master.sql and the earlier ppm_portal.sql were ALREADY imported.
-- Removes the Unit Master: a visit can now hold many reports, one per unit serviced.
ALTER TABLE `ppm_reports`
  DROP INDEX `uq_visit_unit`,
  DROP COLUMN `unit_id`,
  ADD INDEX `idx_visit` (`ppm_master_id`,`ppm_num`);
DROP TABLE IF EXISTS `ppm_unit_register`;
DELETE FROM `menu_access` WHERE `menu_id` = 143;
