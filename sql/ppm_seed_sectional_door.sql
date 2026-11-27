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
