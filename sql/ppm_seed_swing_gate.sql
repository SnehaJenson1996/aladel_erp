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
