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
