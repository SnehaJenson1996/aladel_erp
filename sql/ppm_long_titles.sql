-- Run only if SHOW COLUMNS shows report_title is NOT already TEXT.
-- equipment_name is deliberately left alone: where it is already TEXT it must not be narrowed.
ALTER TABLE `ppm_equipment_master` MODIFY `report_title` TEXT NOT NULL;
