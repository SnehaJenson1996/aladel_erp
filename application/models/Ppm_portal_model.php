<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ppm_portal_model extends CI_Model
{
    /** employee_id of the logged-in user, or null for office users (they see every visit) */
    public function current_employee_id()
    {
        $emp = $this->session->userdata('employee_id');   // set at login
        if (!empty($emp)) return (int)$emp;
        $row = $this->db->where('user_id', $this->session->userdata('user_id'))->get('users')->row();
        return ($row && !empty($row->employee_id)) ? (int)$row->employee_id : null;
    }

    public function employee_name($employee_id)
    {
        if (!$employee_id) return '';
        $r = $this->db->select('employee_name')->where('employee_id', $employee_id)->get('employee_master')->row();
        return $r ? $r->employee_name : '';
    }

    /** Path of the signature uploaded on the employee record, or null */
    public function employee_signature($employee_id)
    {
        if (!$employee_id) return null;
        $r = $this->db->select('signature_file')->where('employee_id', $employee_id)->get('employee_master')->row();
        if (!$r || empty($r->signature_file)) return null;
        $path = 'public/employee/' . $r->signature_file;
        return is_file(FCPATH . $path) ? $path : null;
    }

    private function visit_select()
    {
        return "
            SELECT ps.ppm_master_id, ps.ppm_num, ps.ppm_sch_date, ps.ppm_status, ps.ppm_finish_date,
                   ps.technician_id, em.employee_name AS technician_name,
                   pm.ppm_code, pm.quote_id, pm.location_link,
                   qm.project_name, qm.quotation_code, c.customer_name,
                   (SELECT COUNT(*) FROM ppm_reports r
                      WHERE r.ppm_master_id = ps.ppm_master_id AND r.ppm_num = ps.ppm_num
                        AND r.status = 'Submitted') AS submitted_count,
                   (SELECT COUNT(*) FROM ppm_reports r
                      WHERE r.ppm_master_id = ps.ppm_master_id AND r.ppm_num = ps.ppm_num
                        AND r.status = 'Draft') AS draft_count
            FROM amc_ppm_summary ps
            JOIN amc_ppm_master pm ON pm.ppm_id = ps.ppm_master_id
            LEFT JOIN amc_quotation_master qm ON qm.quote_id = pm.quote_id
            LEFT JOIN customer_master c ON c.customer_id = qm.customer_id
            LEFT JOIN employee_master em ON em.employee_id = ps.technician_id
            WHERE ps.ppm_sch_date IS NOT NULL AND ps.ppm_sch_date != '0000-00-00'
        ";
    }

    /** Visits for a technician (or all, when $employee_id is null). Finished ones only from the last 90 days. */
    public function get_visits($employee_id)
    {
        $sql = $this->visit_select();
        $args = array();
        if ($employee_id) { $sql .= " AND ps.technician_id = ?"; $args[] = $employee_id; }
        $sql .= " AND (ps.ppm_status != 'Finished' OR ps.ppm_sch_date >= ?)";
        $args[] = date('Y-m-d', strtotime('-90 days'));
        $sql .= " ORDER BY ps.ppm_sch_date ASC";
        return $this->db->query($sql, $args)->result();
    }

    public function get_visit($master_id, $ppm_num)
    {
        $sql = $this->visit_select() . " AND ps.ppm_master_id = ? AND ps.ppm_num = ? LIMIT 1";
        return $this->db->query($sql, array((int)$master_id, $ppm_num))->row();
    }

    /** AMC contracts (PPM schedules) that have at least one visit assigned to the employee */
    public function get_my_contracts($employee_id)
    {
        return $this->db->query("
            SELECT * FROM (
            SELECT pm.ppm_id, pm.ppm_code, qm.project_name, c.customer_name,
                   i.invoice_code AS contract_code,
                   COALESCE(i.amc_start_date, qm.amc_start_date) AS amc_start_date,
                   COALESCE(i.amc_end_date, qm.amc_end_date) AS amc_end_date,
                   MIN(CASE WHEN ps.ppm_status != 'Finished' AND ps.ppm_sch_date != '0000-00-00' THEN ps.ppm_sch_date END) AS next_visit
            FROM amc_ppm_summary ps
            JOIN amc_ppm_master pm ON pm.ppm_id = ps.ppm_master_id
            LEFT JOIN amc_quotation_master qm ON qm.quote_id = pm.quote_id
            LEFT JOIN customer_master c ON c.customer_id = qm.customer_id
            LEFT JOIN amc_invoice_master i ON i.invoice_id = (SELECT MAX(x.invoice_id) FROM amc_invoice_master x WHERE x.quote_id = pm.quote_id)
            WHERE ps.technician_id = ?
            GROUP BY pm.ppm_id
            ) t ORDER BY next_visit IS NULL, next_visit", array((int)$employee_id))->result();
    }

    /** Site surveys assigned to the employee: status 1 = pending, 2 = completed */
    public function get_my_surveys($employee_id, $status = 1)
    {
        return $this->db->query("
            SELECT s.survey_id, s.scheduled_date, e.enquiry_id, e.enquiry_code, e.project_name, e.project_location, c.customer_name
            FROM site_survey_master s
            JOIN enquiry_master e ON e.enquiry_id = s.enquiry_id
            LEFT JOIN customer_master c ON c.customer_id = e.enquiry_customer
            WHERE s.assigned_person_id = ? AND s.active = 1 AND s.survey_status = ?
            ORDER BY s.scheduled_date", array((int)$employee_id, (int)$status))->result();
    }

    /** Counts used for the notification badge */
    public function count_alerts($employee_id)
    {
        $out = array('overdue' => 0, 'due_soon' => 0);
        $today = date('Y-m-d'); $soon = date('Y-m-d', strtotime('+7 days'));   // same window as the dashboard
        foreach ($this->get_visits($employee_id) as $v) {
            if ($v->ppm_status === 'Finished') continue;
            if ($v->ppm_sch_date < $today) $out['overdue']++;
            elseif ($v->ppm_sch_date <= $soon) $out['due_soon']++;
        }
        return $out;
    }

    public function get_equipment_types()
    {
        return $this->db->where('status', 'Active')->order_by('equipment_name')->get('ppm_equipment_master')->result();
    }

    public function get_equipment($id)
    {
        return $this->db->where('id', (int)$id)->get('ppm_equipment_master')->row();
    }

    public function get_checklist($equipment_type_id)
    {
        return $this->db->where('equipment_id', $equipment_type_id)->where('status', 'Active')
            ->order_by('sort_order')->order_by('id')->get('ppm_checklist_items')->result();
    }

    public function get_report_by_id($id)
    {
        return $this->db->where('id', (int)$id)->get('ppm_reports')->row();
    }

    public function get_reports_for_visit($master_id, $ppm_num)
    {
        return $this->db->query("
            SELECT r.*, e.equipment_name
            FROM ppm_reports r
            LEFT JOIN ppm_equipment_master e ON e.id = r.equipment_type_id
            WHERE r.ppm_master_id = ? AND r.ppm_num = ?
            ORDER BY r.id", array((int)$master_id, $ppm_num))->result();
    }

    public function get_answers($report_id)
    {
        return $this->db->where('report_id', $report_id)->order_by('sort_order')->order_by('id')
            ->get('ppm_report_answers')->result();
    }

    /** DDMMYY-NNN, NNN restarts every day */
    public function next_report_no($date)
    {
        $prefix = date('dmy', strtotime($date)) . '-';
        $row = $this->db->query("SELECT MAX(CAST(SUBSTRING(report_no, 8) AS UNSIGNED)) AS n
                                 FROM ppm_reports WHERE report_no LIKE ?", array($prefix . '%'))->row();
        return $prefix . sprintf('%03d', ((int)($row->n ?? 0)) + 1);
    }

    /**
     * Save (or submit) a report. Every field is taken from the form (all editable, no length limits).
     * Submitted reports stay editable; saving them keeps the Submitted status.
     * A visit can have many reports (one per unit serviced). Returns array(ok, message, report_id).
     */
    public function save_report($submit, $employee_id)
    {
        $master    = (int)$this->input->post('ppm_master_id');
        $num       = (string)$this->input->post('ppm_num');
        $report_id = (int)$this->input->post('report_id');
        $equip_id  = (int)$this->input->post('equipment_type_id');

        $visit = $this->get_visit($master, $num);
        if (!$visit) return array(false, 'Visit not found.', 0);
        if ($visit->ppm_status === 'Finished') return array(false, 'This visit is completed and can no longer be edited.', $report_id);

        $report = null;
        if ($report_id) {
            $report = $this->get_report_by_id($report_id);
            if (!$report || (int)$report->ppm_master_id !== $master || $report->ppm_num !== $num)
                return array(false, 'Report not found.', 0);
            $equip_id = (int)$report->equipment_type_id;
        } elseif (!$this->get_equipment($equip_id)) {
            return array(false, 'Please select an equipment type.', 0);
        }
        $rid      = $report->id ?? 0;
        $was_done = $report && $report->status === 'Submitted';

        $visit_date = $this->input->post('visit_date') ?: date('Y-m-d');
        $tech_id    = $employee_id ?: $visit->technician_id;
        $tech_name  = trim($this->input->post('tech_name'));
        if ($tech_name === '') $tech_name = $this->employee_name($tech_id);

        // engineer signature comes from the employee record; an older drawn one is kept if there is none
        $tech_sign = $this->employee_signature($tech_id) ?: ($report->tech_sign ?? null);
        $cust_sign = $report->customer_sign ?? null;   // customer signs on the printed copy

        $time_in   = trim($this->input->post('time_in'));
        $time_out  = trim($this->input->post('time_out'));
        $cust_name = trim($this->input->post('customer_name'));
        $location  = trim($this->input->post('location_reference'));

        // report number: editable, must stay unique
        $report_no = trim($this->input->post('report_no'));
        if ($report_no === '') $report_no = $report->report_no ?? $this->next_report_no($visit_date);
        $dup = $this->db->where('report_no', $report_no)->where('id !=', (int)$rid)->count_all_results('ppm_reports');
        if ($dup) return array(false, 'Report number ' . $report_no . ' already exists. Please use a different number.', $rid);

        if ($submit) {
            if ($location === '') return array(false, 'Location reference is required to submit.', $rid);
            if ($time_in === '' || $time_out === '') return array(false, 'Time in and time out are required to submit.', $rid);
            if ($time_out <= $time_in) return array(false, 'Time Out must be later than Time In.', $rid);
        }

        // checklist rows come from the form (activity text itself is editable; extra rows allowed)
        $ids     = (array)$this->input->post('row_item_id');
        $acts    = (array)$this->input->post('activity');
        $results = (array)$this->input->post('result');
        $obs     = (array)$this->input->post('observation');
        $rem     = (array)$this->input->post('remarks');
        $allowed = array('', 'Checked', 'Unchecked', 'N/A');

        $action_required = 0;
        $rows = array();
        $order = 0;
        foreach ($acts as $k => $act) {
            $act = trim($act);
            if ($act === '') continue;
            $res = $results[$k] ?? '';
            if (!in_array($res, $allowed, true)) $res = '';
            $o = trim($obs[$k] ?? ''); $r = trim($rem[$k] ?? '');
            if ($res === 'Unchecked' || $o !== '') $action_required = 1;
            $rows[] = array('checklist_item_id' => (int)($ids[$k] ?? 0), 'sort_order' => ++$order,
                            'activity' => $act, 'result' => $res, 'observation' => $o, 'remarks' => $r);
        }

        $head = array(
            'report_no' => $report_no,
            'quote_id' => $visit->quote_id, 'equipment_type_id' => $equip_id,
            'technician_id' => $tech_id, 'tech_name' => $tech_name,
            'report_title'     => trim($this->input->post('report_title')),
            'header_customer'  => trim($this->input->post('header_customer')),
            'visit_label'      => trim($this->input->post('visit_label')),
            'location_reference' => $location,
            'brand_model'      => trim($this->input->post('brand_model')),
            'visit_date' => date('Y-m-d', strtotime($visit_date)),
            'time_in' => $time_in, 'time_out' => $time_out,
            'comments' => trim($this->input->post('comments')),
            'customer_name' => $cust_name,
            'tech_sign' => $tech_sign, 'customer_sign' => $cust_sign,
            'action_required' => $action_required,
            'status' => ($submit || $was_done) ? 'Submitted' : 'Draft',
            'submitted_on' => $submit && !$was_done ? date('Y-m-d H:i:s') : ($report->submitted_on ?? null),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $this->db->trans_start();
        if ($report) {
            $report_id = $report->id;
            $this->db->where('id', $report_id)->update('ppm_reports', $head);
            $this->db->where('report_id', $report_id)->delete('ppm_report_answers');
        } else {
            $head += array('ppm_master_id' => $master, 'ppm_num' => $num);
            $this->db->insert('ppm_reports', $head);
            $report_id = $this->db->insert_id();
        }
        foreach ($rows as $row) {
            // an activity typed on the visit is also added to this equipment's checklist master
            if (!$row['checklist_item_id']) $row['checklist_item_id'] = $this->add_to_checklist($equip_id, $row['activity']);
            $row['report_id'] = $report_id;
            $this->db->insert('ppm_report_answers', $row);
        }
        // a submitted report moves the visit on; 'Finished' is still set by Mark Visit Finished
        if ($head['status'] === 'Submitted') {
            $this->db->where(array('ppm_master_id' => $master, 'ppm_num' => $num))->where('ppm_status !=', 'Finished')
                ->update('amc_ppm_summary', array('ppm_status' => 'In Progress'));
        }
        $this->db->trans_complete();

        if (!$this->db->trans_status()) return array(false, 'Could not save the report.', 0);
        $msg = $was_done ? 'Changes saved successfully.' : ($submit ? 'Visit Checklist Submitted Successfully' : 'Draft saved successfully.');
        return array(true, $msg, $report_id);
    }

    /** Id of the checklist item with this text, creating it at the end of the list if it is new */
    private function add_to_checklist($equipment_type_id, $activity)
    {
        $have = $this->db->where('equipment_id', (int)$equipment_type_id)->where('activity', $activity)
            ->get('ppm_checklist_items')->row();
        if ($have) return (int)$have->id;   // never duplicated; one switched off in the master stays off
        $last = $this->db->select_max('sort_order')->where('equipment_id', (int)$equipment_type_id)
            ->get('ppm_checklist_items')->row();
        $this->db->insert('ppm_checklist_items', array('equipment_id' => (int)$equipment_type_id, 'activity' => $activity,
            'sort_order' => (int)($last->sort_order ?? 0) + 1, 'frequency' => 'Every Visit', 'status' => 'Active'));
        return (int)$this->db->insert_id();
    }

    /** Technician marks the whole visit finished (needs at least one submitted report) */
    public function finish_visit($master, $num)
    {
        $done = $this->db->where(array('ppm_master_id' => (int)$master, 'ppm_num' => $num, 'status' => 'Submitted'))
                         ->count_all_results('ppm_reports');
        if ($done < 1) return array(false, 'Submit at least one report before finishing the visit.');
        $last = $this->db->select_max('visit_date')->where(array('ppm_master_id' => (int)$master, 'ppm_num' => $num))
                         ->get('ppm_reports')->row();
        $this->db->where(array('ppm_master_id' => (int)$master, 'ppm_num' => $num))
            ->update('amc_ppm_summary', array(
                'ppm_status' => 'Finished',
                'ppm_finish_date' => $last->visit_date ?: date('Y-m-d'),
                'completed_date' => date('Y-m-d')
            ));
        return array(true, 'Visit marked as finished.');
    }
}
