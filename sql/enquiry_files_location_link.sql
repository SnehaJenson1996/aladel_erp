-- CRM enquiry: map location link and file uploads. Run once.
ALTER TABLE `enquiry_master`
  ADD COLUMN `location_link` VARCHAR(1000) NULL DEFAULT NULL AFTER `project_location`;

ALTER TABLE `enquiry_attachments`
  MODIFY `attachment_id` INT(11) NOT NULL AUTO_INCREMENT,
  ADD KEY `enquiry_id` (`enquiry_id`);
