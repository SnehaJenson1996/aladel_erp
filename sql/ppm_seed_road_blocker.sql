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
