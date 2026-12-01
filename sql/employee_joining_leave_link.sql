-- Links a "Resuming After Leave" joining record to the leave it closes. Run once.
ALTER TABLE `employee_joining` ADD COLUMN `leave_id` INT(11) NULL DEFAULT NULL AFTER `employee_id`;
