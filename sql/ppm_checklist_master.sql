-- PPM Checklist Master (equipment type + checklist items)
CREATE TABLE IF NOT EXISTS `ppm_equipment_master` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `equipment_name` VARCHAR(150) NOT NULL,
  `report_title` TEXT NOT NULL,
  `status` VARCHAR(10) NOT NULL DEFAULT 'Active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_equipment_name` (`equipment_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `ppm_checklist_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `equipment_id` INT(11) NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `activity` TEXT NOT NULL,
  `frequency` VARCHAR(30) NOT NULL DEFAULT 'Every Visit',
  `status` VARCHAR(10) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`),
  KEY `idx_equipment` (`equipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Seed: Sliding Door
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
VALUES ('Sliding Door','Sliding Doors - PPM Check List','Active');
SET @eid = LAST_INSERT_ID();

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Door alignment and floor gap maintaining','Every Visit'),
(@eid,2,'Profile base tightening and cleaning','Every Visit'),
(@eid,3,'Belt tightening','Every Visit'),
(@eid,4,'Checking motor and gear box for noise','Every Visit'),
(@eid,5,'Aluminium profile checking and tightening','Annual'),
(@eid,6,'Motion and safety sensor cleaning and alignment','Every Visit'),
(@eid,7,'Checking safety sensor function','Every Visit'),
(@eid,8,'Floor guide cleaning and gap checking','Every Visit'),
(@eid,9,'All cable termination checking and tightening','Every Visit'),
(@eid,10,'Checking and rectifying any unnecessary sound','Every Visit'),
(@eid,11,'Checking and fixing front cover properly closed','Every Visit'),
(@eid,12,'Trolley roller cleaning and tightening','Every Visit'),
(@eid,13,'Full Functional Test','Every Visit');

-- Menu entry under AMC (menu_id 110)
INSERT INTO `menu_access` (`menu_id`,`menu_name`,`menu_url`,`menu_pid`,`menu_sid`,`indexid`,`active`)
VALUES (142,'PPM Checklist Master','AMC/ppm_checklist_list',142,110,21,1);
