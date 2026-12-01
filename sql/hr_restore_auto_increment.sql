-- Restores AUTO_INCREMENT on HR primary keys that lost it (new rows were saved with ID 0).
-- Back up the database first. Run once. If a table already holds a row with ID 0, renumber it before running.
ALTER TABLE `employee_resignation`            MODIFY `resig_id`   INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `employee_resignation_documents`  MODIFY `doc_id`     INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `employee_leave`                  MODIFY `leave_id`   INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `employee_leave_documents`        MODIFY `doc_id`     INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `leave_approval`                  MODIFY `app_id`     INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `employee_document_details`       MODIFY `emp_docId`  INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `corporate_file`                  MODIFY `cop_id`     INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `employee_corporate_documents`    MODIFY `id`         INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `employee_monthly_salary_details` MODIFY `did`        INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `department_master`               MODIFY `dept_id`    INT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `designation_master`              MODIFY `id`         INT(11) NOT NULL AUTO_INCREMENT;
