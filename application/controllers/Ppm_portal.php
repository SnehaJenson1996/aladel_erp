<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Technician Portal - AMC PPM visits.
 * A user with an employee_id (technician) sees only visits assigned to them;
 * an office user without one sees every visit.
 */
class Ppm_portal extends CI_Controller
{
    private $emp_id;

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('is_logged_in') != true) {
            redirect('Login');
            die();
        }
        $this->load->model('Ppm_portal_model', 'ppm');
        $this->emp_id = $this->ppm->current_employee_id();
    }

    /** A technician may only open their own visits */
    private function visit_or_deny($master, $num)
    {
        $visit = $this->ppm->get_visit($master, $num);
        if (!$visit || ($this->emp_id && (int)$visit->technician_id !== (int)$this->emp_id)) {
            $data['title']        = 'Access Denied';
            $data['main_content'] = 'errors/access_control.php';
            $this->load->view('includes/template', $data);
            return null;
        }
        return $visit;
    }

    /** Technician dashboard: assigned PPM visits, AMC contracts and surveys */
    public function dashboard()
    {
        $emp = $this->emp_id;
        // without an employee link nothing is assigned: never fall back to showing everyone's work
        $data['title']        = 'My Dashboard';
        $data['linked']       = (bool)$emp;
        $data['tech_name']    = $emp ? $this->ppm->employee_name($emp) : '';
        $data['visits']       = $emp ? $this->ppm->get_visits($emp) : array();
        $data['contracts']    = $emp ? $this->ppm->get_my_contracts($emp) : array();
        $data['surveys']      = $emp ? $this->ppm->get_my_surveys($emp, 1) : array();
        $data['surveys_done'] = $emp ? count($this->ppm->get_my_surveys($emp, 2)) : 0;
        $data['dashboard']    = true;
        $data['main_content'] = 'ppm_portal/dashboard.php';
        $this->load->view('includes/template', $data);
    }

    public function visits()
    {
        $data['title']        = 'PPM Visits';
        $data['visits']       = $this->ppm->get_visits($this->emp_id);
        foreach ($data['visits'] as $v) {   // saved reports, for the Print buttons
            $v->reports = ($v->submitted_count || $v->draft_count)
                ? $this->ppm->get_reports_for_visit($v->ppm_master_id, $v->ppm_num) : array();
        }
        $data['is_technician'] = (bool)$this->emp_id;
        // set by the dashboard links, so the list groups the visits the same way the dashboard counts them
        $data['tab']  = (string)$this->input->get('tab');
        $data['days'] = min(60, max(1, (int)($this->input->get('days') ?: 7)));   // 7 matches the dashboard
        $data['main_content'] = 'ppm_portal/visits.php';
        $this->load->view('includes/template', $data);
    }

    public function visit($master = 0, $num = '')
    {
        $num   = urldecode($num);
        $visit = $this->visit_or_deny($master, $num);
        if (!$visit) return;

        // ?report=ID opens a saved report; ?equipment=ID starts a new one for that equipment type
        $report = null; $equipment = null; $rows = array();
        $report_id = (int)$this->input->get('report');
        if ($report_id) {
            $r = $this->ppm->get_report_by_id($report_id);
            if ($r && (int)$r->ppm_master_id === (int)$master && $r->ppm_num === $num) {
                $report    = $r;
                $equipment = $this->ppm->get_equipment($r->equipment_type_id);
                $rows      = $this->ppm->get_answers($r->id);
            }
        } elseif ((int)$this->input->get('equipment')) {
            $equipment = $this->ppm->get_equipment((int)$this->input->get('equipment'));
            if ($equipment) {
                foreach ($this->ppm->get_checklist($equipment->id) as $it) {
                    $rows[] = (object)array('checklist_item_id' => $it->id, 'sort_order' => $it->sort_order,
                        'activity' => $it->activity, 'frequency' => $it->frequency,
                        'result' => '', 'observation' => '', 'remarks' => '');
                }
            }
        }

        $data['title']        = 'PPM Visit ' . $visit->ppm_num;
        $data['visit']        = $visit;
        $data['equipment_types'] = $this->ppm->get_equipment_types();
        $data['equipment']    = $equipment;
        $data['report']       = $report;
        $data['rows']         = $rows;
        // number shown on the form; a saved report keeps its own number
        $data['report_no']    = $report ? $report->report_no : ($equipment ? $this->ppm->next_report_no(date('Y-m-d')) : '');
        $data['reports']      = $this->ppm->get_reports_for_visit($master, $num);
        $data['tech_name']    = $this->emp_id ? $this->ppm->employee_name($this->emp_id) : ($visit->technician_name ?: '');
        $sign_emp = ($report->technician_id ?? null) ?: ($this->emp_id ?: $visit->technician_id);
        $data['tech_sign']    = $this->ppm->employee_signature($sign_emp) ?: ($report->tech_sign ?? null);
        $data['main_content'] = 'ppm_portal/visit.php';
        $this->load->view('includes/template', $data);
    }

    public function save()
    {
        $master = (int)$this->input->post('ppm_master_id');
        $num    = (string)$this->input->post('ppm_num');
        if (!$this->visit_or_deny($master, $num)) return;

        $back = 'Ppm_portal/visit/' . $master . '/' . rawurlencode($num);

        // the same form arriving twice (double tap, resend) must not create a second report
        $token = (string)$this->input->post('form_token');
        $sent  = (array)$this->session->userdata('ppm_sent_forms');
        if ($token !== '' && isset($sent[$token])) {
            $this->session->set_flashdata('success', $sent[$token]['msg']);
            redirect($back . '?report=' . (int)$sent[$token]['rid']);
        }

        $submit = $this->input->post('action') === 'submit';
        list($ok, $msg, $rid) = $this->ppm->save_report($submit, $this->emp_id);
        if ($ok && $token !== '') {
            $sent[$token] = array('rid' => $rid, 'msg' => $msg);
            $this->session->set_userdata('ppm_sent_forms', array_slice($sent, -20, null, true));
        }

        $this->session->set_flashdata($ok ? 'success' : 'error', $msg);
        redirect($rid ? $back . '?report=' . (int)$rid : $back . '?equipment=' . (int)$this->input->post('equipment_type_id'));
    }

    public function finish()
    {
        $master = (int)$this->input->post('ppm_master_id');
        $num    = (string)$this->input->post('ppm_num');
        if (!$this->visit_or_deny($master, $num)) return;
        list($ok, $msg) = $this->ppm->finish_visit($master, $num);
        $this->session->set_flashdata($ok ? 'success' : 'error', $msg);
        redirect($ok ? 'Ppm_portal/visits' : 'Ppm_portal/visit/' . $master . '/' . rawurlencode($num));
    }

    /** Small JSON for the dashboard / menu badge */
    public function alert_counts()
    {
        header('Content-Type: application/json');
        echo json_encode($this->ppm->count_alerts($this->emp_id));
    }
}
