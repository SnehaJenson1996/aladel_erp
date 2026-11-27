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
