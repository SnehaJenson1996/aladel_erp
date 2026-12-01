<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
          if (!$this->session->userdata('is_logged_in')) {
            redirect('Login');
        }

        // Add your login/session validation here if required
        // if (!$this->session->userdata('is_logged_in')) {
        //     redirect('Login');
        // }

        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        // redirect('Dashboard/sales_dashboard');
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
                   
                case 'hr':
                    $this->hr_dashboard();
                    return;

                default:
                    redirect('Login/default_dashboard');
            }
        }
        else{
                redirect('Login/default_dashboard');
        }
    }

    public function sales_dashboard()
    {
        $data['page_title'] = 'Sales Dashboard';
        /* =========================
           KPI DATA
        ========================= */
        $firstDay = (new DateTime('first day of this month'))->format('Y-m-d');
        $lastDay = (new DateTime('last day of this month'))->format('Y-m-d');
        $data['dashboard_kpis'] = $this->Dashboard_model->get_dashboard_kpis($firstDay, $lastDay);

        $data['sales_today'] = $this->Dashboard_model->get_sales_today();

        $data['monthly_sales'] = $this->Dashboard_model->get_monthly_sales();
        
        $data['sales_process_overview'] = $this->Dashboard_model->get_sales_process_overview();

        $data['average_order_value'] =
            $this->Dashboard_model->get_average_order_value();

        $data['conversion_rate'] =
            $this->Dashboard_model->get_conversion_rate();

        $data['quotations_pending'] =
            $this->Dashboard_model->get_quotations_pending();

        $data['sales_orders_pending'] =
            $this->Dashboard_model->get_sales_orders_pending();

        $data['deliveries_pending'] =
            $this->Dashboard_model->get_deliveries_pending();

        $data['invoices_pending'] =
            $this->Dashboard_model->get_invoices_pending();


        /* =========================
           CHART DATA
        ========================= */

        $data['daily_sales'] =
            $this->Dashboard_model->get_daily_sales();
        $data['monthly_sales_chart'] =
            $this->Dashboard_model->get_monthly_sales_chart();

        $data['product_sales'] =
            $this->Dashboard_model->get_product_wise_sales();

        $data['brand_sales'] =
            $this->Dashboard_model->get_brand_wise_sales();

        $data['branch_sales'] =
            $this->Dashboard_model->get_branch_wise_sales();

        $data['customer_sales'] =
            $this->Dashboard_model->get_customer_wise_sales();

        $data['salesperson_performance'] =
            $this->Dashboard_model->get_salesperson_performance();

        $data['recent_sales_invoices'] =
            $this->Dashboard_model->get_recent_sales_invoices(10);            
        // echo "<pre>";print_r($data);echo "</pre>";exit;
		$data['main_content'] = 'dashboard/sales_dashboard.php';
        $data['dashboard'] = true;
		$this->load->view('includes/template',$data);
    }

    public function purchase_dashboard()
    {
        $data = [];

        // KPIs
        $data['kpis'] = $this->Dashboard_model->get_purchase_kpis();

        // Purchase workflow
        $data['purchase_process'] = $this->Dashboard_model->get_purchase_process_overview();

        // Charts
        $data['daily_purchase'] = $this->Dashboard_model->get_daily_purchase();

        $data['monthly_purchase'] = $this->Dashboard_model->get_monthly_purchase();

        $data['supplier_purchase'] = $this->Dashboard_model->get_supplier_wise_purchase();

        $data['product_purchase'] = $this->Dashboard_model->get_product_wise_purchase();

        $data['warehouse_stock'] = $this->Dashboard_model->get_warehouse_stock();

        // Inventory alerts
        $data['low_stock'] = $this->Dashboard_model->get_low_stock_items();

        $data['out_of_stock'] = $this->Dashboard_model->get_out_of_stock_items();

        // Recent transactions
        $data['recent_grns'] = $this->Dashboard_model->get_recent_grns();

        $data['pending_purchase_orders'] =
            $this->Dashboard_model->get_pending_purchase_orders();

        $data['title'] = 'Dashboard';
        $data['main_content'] = 'dashboard/purchase_dashboard.php';
        $data['dashboard'] = true;
        $this->load->view('includes/template', $data);        

    }
    
    public function accounts_dashboard()
    {
        $this->load->model('Dashboard_model');

        $data['page_title'] = 'Finance & Accounts Dashboard';

        // Main KPIs
        $data['finance_kpis'] =
            $this->Dashboard_model->get_finance_kpis();

        // Charts
        $data['cash_flow'] =
            $this->Dashboard_model->get_monthly_cash_flow();

        $data['income_expenses'] =
            $this->Dashboard_model->get_income_expense_chart();

        // Outstanding
        $data['top_customers'] =
            $this->Dashboard_model->get_top_customer_outstanding();

        $data['top_suppliers'] =
            $this->Dashboard_model->get_top_supplier_payables();

        // Recent transactions
        $data['recent_receipts'] =
            $this->Dashboard_model->get_recent_receipts();

        $data['recent_payments'] =
            $this->Dashboard_model->get_recent_payments();

        $data['recent_expenses'] =
            $this->Dashboard_model->get_recent_expenses();
        // echo "<pre>";print_r($data);echo "</pre>";exit;
        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/accounts_dashboard';
        $this->load->view('includes/template', $data);
    } 
    
    public function complaints_dashboard()
    {
        $this->load->model('Amc_model');

        $data['page_title'] = 'Complaints Dashboard';
        $data['kpi'] = $this->Dashboard_model->get_complaints_dashboard_kpis();
        $data['status_chart'] = $this->Dashboard_model->get_complaints_status_chart();
        $data['recent'] = $this->Dashboard_model->get_recent_complaints();

        $data['amc_alerts'] = $this->Amc_model->get_amc_alert(7);
        $data['ppm_alerts'] = $this->Amc_model->get_ppm_scheduled_alerts(7);

        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/complaints_dashboard';
        $this->load->view('includes/template', $data);
    }

    public function hr_dashboard()
    {
        $data['page_title'] = 'HR Dashboard';
        $this->load->model('Hr_model');
        $data['expiring_documents'] = $this->Hr_model->get_expiring_documents(30);
        $data['kpi'] = $this->Dashboard_model->get_hr_dashboard_kpis();
        $data['attendance_today'] = $this->Dashboard_model->get_hr_attendance_today();
        $data['pending_leave_requests'] = $this->Dashboard_model->get_hr_pending_leave_requests();
        $data['birthdays_today'] = $this->Dashboard_model->get_hr_birthdays_today();
        $data['probation_due'] = $this->Dashboard_model->get_hr_probation_due();
        // echo "<pre>";print_r($data);echo "</pre>";exit;
        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/hr_dashboard';
        $this->load->view('includes/template', $data);
    }

    public function management_dashboard()
    {
        $data['company_overview'] = [
            'total_revenue'        => $this->Dashboard_model->get_total_income(),//get_total_revenue(),
            'total_expenses'       => $this->Dashboard_model->get_total_expenses(),
            'net_profit'           => $this->Dashboard_model->get_profit(),
            'cash_balance'         => $this->Dashboard_model->get_cash_balance(),
            'receivables'          => $this->Dashboard_model->get_total_receivables(),
            'payables'             => $this->Dashboard_model->get_total_payables(),
            'sales_this_month'     => $this->Dashboard_model->get_monthly_sales(),
            'purchases_this_month' => $this->Dashboard_model->purchases_this_month()

        ];

        $data['kpi'] = [
            'today_sales'              => $this->Dashboard_model->get_sales_today(),
            // 'outstanding_invoices'     => $this->Dashboard_model->get_outstanding_invoice_count(),
            'low_stock_items'          => $this->Dashboard_model->get_low_stock_count(),
            'pending_sales_orders'     => $this->Dashboard_model->get_sales_orders_pending(),
            'pending_purchase_orders'  => count($this->Dashboard_model->get_pending_purchase_orders()),
            'employee_count'           => $this->Dashboard_model->get_hr_dashboard_kpis()['employees'] ?? 0
        ];

        $data['sales_trend']        = $this->Dashboard_model->get_management_sales_trend();
        $data['revenue_expense']    = $this->Dashboard_model->get_income_expense_chart();
        $data['cash_flow']          = $this->Dashboard_model->get_monthly_cash_flow();
        $data['top_customers']      = $this->Dashboard_model->get_top_customers(5);

        $data['low_stock']          = $this->Dashboard_model->get_low_stock_items(5);
        $data['recent_invoices']    = $this->Dashboard_model->get_recent_sales_invoices(5);

        $data['dashboard'] = true;
        $data['main_content'] = 'dashboard/management_dashboard';
        $this->load->view('includes/template', $data);
    }    
}
