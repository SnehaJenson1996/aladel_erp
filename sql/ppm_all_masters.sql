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

-- Seed: Full Height Turnstile checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Full Height Turnstile','Full Height Turnstile - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Full Height Turnstile');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Full Height Turnstile');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Turnstile body, rotor arms and bars visual inspection (rust, damage)','Every Visit'),
(@eid,2,'Rotor / central shaft cleaning and lubrication','Every Visit'),
(@eid,3,'Bearings and moving parts checking and lubrication','Every Visit'),
(@eid,4,'Checking motor, brake and locking mechanism for noise','Every Visit'),
(@eid,5,'Base plate, anchor bolts and fasteners checking and tightening','Annual'),
(@eid,6,'Rotor rotation smoothness, alignment and gap checking','Every Visit'),
(@eid,7,'Card reader / access control reader cleaning and function checking','Every Visit'),
(@eid,8,'Passage sensors cleaning, alignment and function checking','Every Visit'),
(@eid,9,'Direction indicators (LED arrows / pictograms) checking','Every Visit'),
(@eid,10,'Emergency release function checking (free rotation on power failure / fire alarm signal)','Every Visit'),
(@eid,11,'Control board cleaning and all cable termination checking and tightening','Every Visit'),
(@eid,12,'Checking push button, remote control and access control integration','Every Visit'),
(@eid,13,'Full Functional Test','Every Visit');

-- Seed: Gate Barrier checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Gate Barrier','Gate Barriers - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Gate Barrier');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Gate Barrier');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Visual checking - Foundation tightening and cleaning','Every Visit'),
(@eid,2,'Arm setting and alignment - Visual','Every Visit'),
(@eid,3,'Spring setting','Every Visit'),
(@eid,4,'All ball bearing checking and lubrication','Every Visit'),
(@eid,5,'Checking all cables termination and tightening','Every Visit'),
(@eid,6,'Checking manual operation and testing','Every Visit'),
(@eid,7,'Motor current checking','Every Visit'),
(@eid,8,'All nut bolt tightening','Every Visit'),
(@eid,9,'Checking push button and remote control opening and closing','Every Visit'),
(@eid,10,'Checking all limit and safety sensor function','Every Visit'),
(@eid,11,'Checking magnetic loop wiring and controller setting','Every Visit'),
(@eid,12,'Full Functional Test','Every Visit');

-- Seed: Automatic Road Blocker checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Automatic Road Blocker','Automatic Road Blocker - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Automatic Road Blocker');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Automatic Road Blocker');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Visual inspection of blocker plate / body and surrounding structure','Every Visit'),
(@eid,2,'Foundation pit cleaning and drainage checking','Every Visit'),
(@eid,3,'Hydraulic oil level and leakage checking (hydraulic type)','Every Visit'),
(@eid,4,'Checking hoses, pipes and fittings for wear and leaks','Every Visit'),
(@eid,5,'Checking motor / hydraulic pump and gear box for noise','Every Visit'),
(@eid,6,'Hinges and moving parts cleaning and lubrication','Every Visit'),
(@eid,7,'Anchor bolts and fasteners checking and tightening','Annual'),
(@eid,8,'Safety loops and loop detector checking and sensitivity adjustment','Every Visit'),
(@eid,9,'Safety photocell / sensor cleaning, alignment and function checking','Every Visit'),
(@eid,10,'Warning lights, traffic lights and signage checking','Every Visit'),
(@eid,11,'Control panel cleaning and all cable termination checking and tightening','Every Visit'),
(@eid,12,'Checking remote control, push button and access control operation','Every Visit'),
(@eid,13,'Checking emergency operation (manual release / emergency lowering)','Every Visit'),
(@eid,14,'Full Functional Test','Every Visit');

-- Seed: Sectional Door checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Sectional Door','Sectional Door - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Sectional Door');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Sectional Door');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Door panels and sections visual inspection (dents, damage, alignment)','Every Visit'),
(@eid,2,'Panel hinges, brackets and fasteners checking and tightening','Annual'),
(@eid,3,'Rollers and bearings cleaning, lubrication and checking','Every Visit'),
(@eid,4,'Vertical and horizontal tracks alignment, cleaning and bracket tightening','Every Visit'),
(@eid,5,'Torsion springs checking and tension adjustment','Every Visit'),
(@eid,6,'Lifting cables and drums checking for wear and fraying','Every Visit'),
(@eid,7,'Spring break / cable break safety device checking','Every Visit'),
(@eid,8,'Bottom seal and weather seals checking','Every Visit'),
(@eid,9,'Checking operator motor and gear box for noise','Every Visit'),
(@eid,10,'Limit switch adjustment and safety edge / obstacle detection checking','Every Visit'),
(@eid,11,'Safety photocell cleaning, alignment and function checking','Every Visit'),
(@eid,12,'Control panel cleaning and all cable termination checking and tightening','Every Visit'),
(@eid,13,'Manual release / emergency operation checking','Every Visit'),
(@eid,14,'Full Functional Test','Every Visit');

-- Seed: Rolling Shutter checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Rolling Shutter','Shutter Doors - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Rolling Shutter');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Rolling Shutter');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Visual inspection for Shutter door closing','Every Visit'),
(@eid,2,'Roller Shutter gear motor checking and chain tightening','Every Visit'),
(@eid,3,'Safety chain emergency lock operation checking','Every Visit'),
(@eid,4,'Motor current checking','Every Visit'),
(@eid,5,'Side channel cleaning and lubrication','Every Visit'),
(@eid,6,'Center plate alignment to avoid stucking in side channel','Every Visit'),
(@eid,7,'Checking and rectifying any unnecessary sound','Every Visit'),
(@eid,8,'Control board servicing and all cables termination tightening','Every Visit'),
(@eid,9,'Checking safety sensor function','Every Visit'),
(@eid,10,'Checking the manual operation from up & down switch and from chain and remote operation','Every Visit'),
(@eid,11,'Full Functional Test','Every Visit');

-- Seed: Sliding Gate checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Sliding Gate','Sliding Gate - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Sliding Gate');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Sliding Gate');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Gate leaf alignment, sagging and gap checking','Every Visit'),
(@eid,2,'Gate track / rail cleaning and checking for debris and damage','Every Visit'),
(@eid,3,'Rollers and guide rollers cleaning, lubrication and tightening','Every Visit'),
(@eid,4,'Rack and pinion checking, lubrication and tightening','Every Visit'),
(@eid,5,'Checking motor and gear box for noise','Every Visit'),
(@eid,6,'Motor base, anchor bolts and fasteners checking and tightening','Annual'),
(@eid,7,'Gate frame, end stops and catcher post checking','Every Visit'),
(@eid,8,'Safety photocell cleaning, alignment and function checking','Every Visit'),
(@eid,9,'Limit switch adjustment and obstacle detection checking','Every Visit'),
(@eid,10,'Flashing light and warning signs checking','Every Visit'),
(@eid,11,'Control board cleaning and all cable termination checking and tightening','Every Visit'),
(@eid,12,'Checking remote control, push button and access control operation','Every Visit'),
(@eid,13,'Checking manual release / emergency operation and battery backup (if installed)','Every Visit'),
(@eid,14,'Full Functional Test','Every Visit');

-- Seed: Swing Door checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Swing Door','Swing Doors - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Swing Door');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Swing Door');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Door leaf alignment and gap checking','Every Visit'),
(@eid,2,'Hinges and pivots checking, lubrication and tightening','Every Visit'),
(@eid,3,'Operator mounting, arm and linkage checking and tightening','Every Visit'),
(@eid,4,'Checking motor and gear box for noise','Every Visit'),
(@eid,5,'Operator fixing screws and brackets checking and tightening','Annual'),
(@eid,6,'Opening / closing speed and hold-open time checking and adjustment','Every Visit'),
(@eid,7,'Motion sensor cleaning and alignment','Every Visit'),
(@eid,8,'Safety sensor cleaning, alignment and function checking','Every Visit'),
(@eid,9,'Checking push button, access control and wireless activation operation','Every Visit'),
(@eid,10,'All cable termination checking and tightening','Every Visit'),
(@eid,11,'Door lock / electric lock function checking (if installed)','Every Visit'),
(@eid,12,'Checking and rectifying any unnecessary sound','Every Visit'),
(@eid,13,'Checking and fixing front cover properly closed','Every Visit'),
(@eid,14,'Full Functional Test','Every Visit');

-- Seed: Swing Gate checklist (run after ppm_checklist_master.sql)
INSERT INTO `ppm_equipment_master` (`equipment_name`,`report_title`,`status`)
SELECT 'Swing Gate','Swing Gate - PPM Check List','Active' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `ppm_equipment_master` WHERE `equipment_name`='Swing Gate');

SET @eid = (SELECT `id` FROM `ppm_equipment_master` WHERE `equipment_name`='Swing Gate');

INSERT INTO `ppm_checklist_items` (`equipment_id`,`sort_order`,`activity`,`frequency`) VALUES
(@eid,1,'Gate leaf alignment, sagging and gap checking','Every Visit'),
(@eid,2,'Hinges, pivot points and moving parts cleaning and lubrication','Every Visit'),
(@eid,3,'Gate frame, pillars and posts checking and fixing','Every Visit'),
(@eid,4,'Operator arm / linkage and brackets checking and tightening','Every Visit'),
(@eid,5,'Checking motor and gear box / hydraulic unit for noise and leakage','Every Visit'),
(@eid,6,'Anchor bolts and fasteners checking and tightening','Annual'),
(@eid,7,'Safety photocell cleaning, alignment and function checking','Every Visit'),
(@eid,8,'Limit switch / end stop adjustment and obstacle detection checking','Every Visit'),
(@eid,9,'Safety loops and loop detector checking (if installed)','Every Visit'),
(@eid,10,'Flashing light and warning signs checking','Every Visit'),
(@eid,11,'Control board cleaning and all cable termination checking and tightening','Every Visit'),
(@eid,12,'Checking remote control, push button and access control operation','Every Visit'),
(@eid,13,'Checking manual release / emergency operation and battery backup (if installed)','Every Visit'),
(@eid,14,'Full Functional Test','Every Visit');
