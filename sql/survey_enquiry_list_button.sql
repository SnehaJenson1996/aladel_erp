-- "List" button on the Survey Enquiry screen opens the survey list with Edit (not the reports page)
UPDATE breadcrumb SET page_url = 'CRM/list_site_survey?view=list'
 WHERE page_name = 'CRM/list_site_survey' AND page_type = 'list';

INSERT INTO breadcrumb (page_name, page_url, page_type)
SELECT 'CRM/list_site_survey', 'CRM/list_site_survey?view=list', 'list' FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM breadcrumb WHERE page_name = 'CRM/list_site_survey' AND page_type = 'list');
