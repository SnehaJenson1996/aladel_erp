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
