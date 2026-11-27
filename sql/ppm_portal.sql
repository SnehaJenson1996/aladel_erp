-- PPM Technician Portal: filled reports
-- Reports link to the PPM by (ppm_master_id + ppm_num), NOT amc_ppm_summary.id,
-- because editing a PPM schedule rebuilds the summary rows.
CREATE TABLE IF NOT EXISTS `ppm_reports` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `report_no` VARCHAR(50) NOT NULL,
  `ppm_master_id` INT(11) NOT NULL,
  `ppm_num` VARCHAR(50) NOT NULL,
  `quote_id` INT(11) NOT NULL,
  `equipment_type_id` INT(11) NOT NULL,
  `technician_id` INT(11) DEFAULT NULL,
  `tech_name` TEXT,
  `report_title` TEXT,
  `header_customer` TEXT,
  `visit_label` TEXT,
  `location_reference` TEXT,
  `brand_model` TEXT,
  `visit_date` DATE NOT NULL,
  `time_in` VARCHAR(10) DEFAULT NULL,
  `time_out` VARCHAR(10) DEFAULT NULL,
  `comments` TEXT,
  `customer_name` TEXT,
  `tech_sign` VARCHAR(255) DEFAULT NULL,
  `customer_sign` VARCHAR(255) DEFAULT NULL,
  `action_required` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(12) NOT NULL DEFAULT 'Draft',
  `submitted_on` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_report_no` (`report_no`),
  KEY `idx_visit` (`ppm_master_id`,`ppm_num`),
  KEY `idx_technician` (`technician_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `ppm_report_answers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `report_id` INT(11) NOT NULL,
  `checklist_item_id` INT(11) NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `activity` TEXT NOT NULL,   -- snapshot, so later checklist edits do not change old reports
  `result` VARCHAR(10) NOT NULL DEFAULT 'Checked',
  `observation` TEXT,
  `remarks` TEXT,
  PRIMARY KEY (`id`),
  KEY `idx_report` (`report_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Menu entry under AMC (menu_id 110)
INSERT INTO `menu_access` (`menu_id`,`menu_name`,`menu_url`,`menu_pid`,`menu_sid`,`indexid`,`active`)
VALUES (144,'PPM Visits','Ppm_portal/visits',144,110,23,1);
