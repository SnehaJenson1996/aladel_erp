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
