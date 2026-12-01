<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct() {
		parent::__construct();
        $this->load->model('Sales_model');
		
		// Prevent browser caching
		$this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		$this->output->set_header("Cache-Control: post-check=0, pre-check=0", false);
		$this->output->set_header("Pragma: no-cache");
	}

	public function index()
{
    $this->load->view('login/login.php'); 
}

   function validate_credentials()
    {
		$date = date('Y-m-d h:i:s');
		$today=date('Y-m-d');
		
        $username = trim((string) $this->input->post('user_login'));
        $password = (string) $this->input->post('user_password');

        // Report every missing field at once
        $errors = array();
        if ($username === '') {
            $errors['user_login'] = 'Username is required.';
        }
        if ($password === '') {
            $errors['user_password'] = 'Password is required.';
        }
        if ($errors) {
            $this->session->set_flashdata('login_errors', $errors);
            $this->session->set_flashdata('login_username', $username);
            redirect('/');
        }

        $this->load->model('Login_model');
        $query = $this->Login_model->validate();
        if($query) 
        {
            foreach($query as $key) 
            {
                $sess_id = $key->user_id.'-'.time();   
                $data = array(
                    'user_id' => $key->user_id,
                    'user_name' => $key->user_name,
                    'employee_id' => $key->employee_id,
                    'dashboard_id' => isset($key->dashboard_id) ? $key->dashboard_id : null,
                    'is_logged_in' => true,
                    'last_activity' => time(),
                );
                //echo "<pre>";print_r($data);exit;
                $this->session->sess_regenerate(); 
                $this->session->set_userdata($data); 
                //echo APPPATH . 'cache/sessions/';exit;
                redirect('Dashboard');
            }   
        }
        else 
        {
           $this->session->set_flashdata('login_error', 'Invalid credentials. Please check your username and password.');
           $this->session->set_flashdata('login_username', $username);
           redirect('/');
        }
    }
    // Called by the browser while the user is active, so long forms don't expire
    public function keepalive()
    {
        $this->output->set_status_header(204);
    }

    function logout() {
        $this->session->sess_destroy();
        $this->session->unset_userdata('logged_in');

        // Prevent back button from showing cached page
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        redirect('Welcome'); // Redirect to login page
    }

    public function dashboard()
    {
        $dashboard_id = $this->session->userdata('dashboard_id');
        $user_role = $this->session->userdata('role');

        if (!empty($dashboard_id)) {
            switch (strtolower($dashboard_id)) {
                case 'sales':
                    $this->sales_dashboard();
                    return; 

                case 'purchase':
                    $this->purchase_dashboard();//purchase_dashboard
                    return;

                case 'accounts':
                    $this->accounts_dashboard();
                    return;

                case 'management':
                    $this->management_dashboard();
                    return;

                case 'technician':
                    redirect('Ppm_portal/dashboard');
                    return;

                case 'complaints':
                    $this->complaints_dashboard();
                    return;
                   
                default:
                    $this->default_dashboard();
                    return;
            }
        }
        else{
            $this->default_dashboard();
        }
    }
    public function sales_dashboard()
    {
        $data['title'] = 'Dashboard';
        $firstDay = (new DateTime('first day of this month'))->format('Y-m-d');
        $lastDay = (new DateTime('last day of this month'))->format('Y-m-d');
        $data['dashboard_kpis'] = $this->Sales_model->get_dashboard_kpis($firstDay, $lastDay);
        $data['dashboard_chart'] = $this->Sales_model->get_dashboard_monthly_stats();

        $this->load->model('Project_model');
        $data['overdue_projects'] = $this->Project_model->get_overdue_projects();
        $data['overdue_count']    = count($data['overdue_projects']);
        $this->load->model('Amc_model');
        $data['amc_alerts'] = $this->Amc_model->get_amc_alert(7);
        $data['ppm_alerts'] = $this->Amc_model->get_ppm_scheduled_alerts(7);

		$data['main_content'] = 'dashboard/sales_dashboard.php';
        $data['dashboard'] = true;
		$this->load->view('includes/template',$data);
    }
    public function purchase_dashboard()
    {
        $data['title'] = 'Dashboard';
        $data['main_content'] = 'dashboard/purchase_dashboard.php';
        $data['dashboard'] = true;

        $firstDay = (new DateTime('first day of this month'))->format('Y-m-d');
        $lastDay  = (new DateTime('last day of this month'))->format('Y-m-d');

        $this->load->model('Purchase_Model');
        $this->load->model('Stock_model');

        // Status summary for doughnut chart
        $status_summary = $this->Purchase_Model->get_po_grn_status_summary();
        $data['status_summary'] = $status_summary;

        // Quote, PO, GRN summaries
        $summary = $this->Purchase_Model->get_quote_summary($firstDay, $lastDay);
        $data['quote_count'] = $summary['count'];
        $data['quote_total'] = $summary['total_value'];

        $po_summary = $this->Purchase_Model->get_po_summary($firstDay, $lastDay);
        $data['po_count'] = $po_summary['count'];
        $data['po_total'] = $po_summary['total_value'];

        $grn_summary = $this->Purchase_Model->get_grn_summary($firstDay, $lastDay);
        $data['grn_count'] = $grn_summary['count'];
        $data['grn_total'] = $grn_summary['total_value'];

        // Last 10 GRNs with supplier names
        $data['last_grns'] = $this->Purchase_Model->get_last_grn(10);
        $data['latest_stock'] = $this->Stock_model->get_latest_stock(10);
        $data['low_stock'] = $this->Stock_model->get_min_stock_with_available();

        $this->load->view('includes/template', $data);        
    }

    public function accounts_dashboard()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('Login');
        }

        $branch_id = $this->session->userdata('branch_id');
        $this->load->model('Accounts_model');

        // Always show data for the current month (no manual date input)
        $from_date = date('Y-m-01');
        $to_date   = date('Y-m-t');

        $data['title'] = "Accounts Dashboard";

        $data['dashboard_kpis'] = $this->Accounts_model->get_dashboard_kpis(
            $branch_id,
            $from_date,
            $to_date
        );

        $data['sales_chart'] = $this->Accounts_model->get_sales_purchase_chart($branch_id);

        $data['collection_chart'] = $this->Accounts_model->get_collection_payment_chart($branch_id);

        $data['customer_outstanding'] =
            $this->Accounts_model->get_customer_outstanding(10);

        $data['supplier_outstanding'] =
            $this->Accounts_model->get_supplier_outstanding(10);

        $data['recent_receipts'] =
            $this->Accounts_model->get_recent_receipts(10);

        $data['recent_payments'] =
            $this->Accounts_model->get_recent_payments(10);

        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/accounts_dashboard';
        $this->load->view('includes/template', $data);
    }

    public function management_dashboard()
    {
        $this->load->model('Sales_model');
        $this->load->model('Purchase_Model');
        $this->load->model('Accounts_model');
        $this->load->model('Project_model');
        $this->load->model('Amc_model');
        $this->load->model('Complaints_model');

        $firstDay = (new DateTime('first day of this month'))->format('Y-m-d');
        $lastDay = (new DateTime('last day of this month'))->format('Y-m-d');

        $sales = $this->Sales_model->get_dashboard_kpis($firstDay, $lastDay);
        $accounts = $this->Accounts_model->get_dashboard_kpis($firstDay, $lastDay);
        $purchase = $this->Purchase_Model->get_po_summary($firstDay, $lastDay);

        $data['sales_chart']      = $this->Accounts_model->get_sales_purchase_chart();
        $data['collection_chart'] = $this->Accounts_model->get_collection_payment_chart();

        $data['top_customers']    = $this->Accounts_model->get_customer_outstanding();
        $data['top_suppliers']    = $this->Accounts_model->get_supplier_outstanding();
        $data['receipts']         = $this->Accounts_model->get_recent_receipts();
        $data['payments']         = $this->Accounts_model->get_recent_payments();

        $data['total_sales']       = $accounts['total_sales'];
        $data['total_purchase']    = $accounts['total_purchase'];
        $data['collection']        = $accounts['collection'];
        $data['payment']           = $accounts['payment'];
        $data['receivable']        = $accounts['customer_outstanding'];
        $data['payable']           = $accounts['supplier_outstanding'];

        $data['enquiries']         = $sales['enquiries'];
        $data['quotations']        = $sales['quotations'];
        $data['invoices']          = $sales['invoices'];
        $data['invoice_value']     = $sales['invoice_value'];
        $data['recent_sales']      = $this->Sales_model->get_recent_sales(10);

        $data['po_count']          = $purchase['count'];
        $data['grn_count']         = $this->Purchase_Model->get_grn_summary($firstDay, $lastDay)['count'] ?? 0;
        $data['purchase_value']    = $purchase['total_value'];
        $data['recent_purchase']   = $this->Purchase_Model->get_recent_purchase(10);

        $data['project_progress']  = $this->Project_model->get_projects_with_progress();
        $data['amc_alerts']        = $this->Amc_model->get_amc_alert(7);
        $data['ppm_alerts']        = $this->Amc_model->get_ppm_scheduled_alerts(7);

        $data['complaints']        = $this->Complaints_model->get_recent_complaints();
        $data['complaints_kpis']   = $this->Complaints_model->get_dashboard_kpis();
        $data['complaints_chart']  = $this->Complaints_model->get_status_chart();
        // echo "<pre>";print_r($data);exit;

        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/management_dashboard';

        $this->load->view('includes/template',$data);
    }
    public function complaints_dashboard()
    {
        $this->load->model('Complaints_model');

        $data['kpi'] = $this->Complaints_model->get_dashboard_kpis();
        $data['status_chart'] = $this->Complaints_model->get_status_chart();
        $data['recent'] = $this->Complaints_model->get_recent_complaints();
        $this->load->model('Amc_model');
        $data['amc_alerts'] = $this->Amc_model->get_amc_alert(7);
        $data['ppm_alerts'] = $this->Amc_model->get_ppm_scheduled_alerts(7);

        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/complaints_dashboard';
        $data['title'] = 'Complaints Dashboard';

        $this->load->view('includes/template', $data);
    }
    public function default_dashboard()
	{
        $data['title'] = 'Dashboard';
        // First day of current month
        $firstDay = (new DateTime('first day of this month'))->format('Y-m-d');
        // Last day of current month
        $lastDay = (new DateTime('last day of this month'))->format('Y-m-d');
        //$data['enquiry_count'] = $this->Sales_model->get_enquiry_count($firstDay,$lastDay);
        //$data['quotation_count'] = $this->Sales_model->get_quotation_count($firstDay,$lastDay);
        //$data['aed_invoice_amount'] = $this->Sales_model->get_invoice_amount($firstDay,$lastDay,1);
        //$data['usd_invoice_amount'] = $this->Sales_model->get_invoice_amount($firstDay,$lastDay,2);

        $this->load->model('Project_model');
        $data['overdue_projects'] = $this->Project_model->get_overdue_projects();
        $data['overdue_count']    = count($data['overdue_projects']);
        $this->load->model('Amc_model');
        $data['amc_alerts'] = $this->Amc_model->get_amc_alert(7);
        $data['ppm_alerts'] = $this->Amc_model->get_ppm_scheduled_alerts(7);

		$data['main_content'] = 'dashboard.php';
        $data['dashboard'] = true;
		$this->load->view('includes/template',$data);
	}
}
