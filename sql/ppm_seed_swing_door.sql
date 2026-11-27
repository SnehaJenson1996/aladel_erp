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
