<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Reports extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    $this->load->model('Setup_model');
    $this->load->model('Reports_model');
        $this->load->model('Item_model');

    
    
  }


  ///////////////  RFQ Report ////////////////////
  function rfq_report()
  {
    $data['from'] = date('01-m-Y');
    $data['to'] = date('d-m-Y');
    $data['status'] = "";
    $data['title'] = "RFQ Report";
    $data['records'] = array();
    $data['supplier_id'] = "";
    $data['brand_id'] = "";
    $data['product_id'] = "";
    $data['user_list'] = $this->Setup_model->get_active_user_list();
    $data['supplier_records'] = $this->Setup_model->get_active_supplier_list();
      $data['item_details'] =$this->Item_model->get_active_item_list();

    $data['all_brands'] =$this->Item_model->get_all_brand_list();
    $data['main_content'] = 'Reports/Purchase/rfq_report.php';
    $this->load->view('includes/template.php', $data);
  }

    function get_rfq_report()
    {
        $data['from'] = $this->input->post('from_date');
        $data['to'] = $this->input->post('to_date');

        $data['title'] = "RFQ Report";

        $data['created_by'] = $this->input->post('created_by');
        $data['supplier_id'] = $this->input->post('supplier_id');
        $data['brand_id'] = $this->input->post('brand_id');
        $data['product_id'] = $this->input->post('product_id');

        // Dropdown data
        $data['user_list'] =
            $this->Setup_model->get_active_user_list();

        $data['supplier_records'] =
            $this->Setup_model->get_active_supplier_list();

        $data['item_details'] =$this->Item_model->get_active_item_list();

        $data['all_brands'] =$this->Item_model->get_all_brand_list();

        // Report records
        $data['records'] =
            $this->Reports_model->get_rfq_report_records();

        $data['main_content'] =
            'Reports/Purchase/rfq_report.php';

        $this->load->view(
            'includes/template.php',
            $data
        );
    }

    public function print_rfq_report()
    {
        $from_date  = $this->input->post('from_date');
        $to_date    = $this->input->post('to_date');
        $supplier_id = $this->input->post('supplier_id');
        $created_by  = $this->input->post('created_by');
        $brand_id    = $this->input->post('brand_id');
        $product_id  = $this->input->post('product_id');

        $data['from'] = $from_date;
        $data['to'] = $to_date;

        $data['supplier_id'] = $supplier_id;
        $data['created_by'] = $created_by;
        $data['brand_id'] = $brand_id;
        $data['product_id'] = $product_id;

        // Fetch filtered records
        $data['records'] =
            $this->Reports_model->get_rfq_report_records();

        $this->load->model('Company_model');

        $branch_id = 1; // replace with dynamic branch_id if available

        $branch = $this->Company_model->get_branch_by_id($branch_id);

        $data['headerPath'] =
            !empty($branch->branch_header)
                ? base_url(ltrim($branch->branch_header, '/'))
                : '';

        $this->load->view(
            'Reports/Purchase/Print/print_rfq_report',
            $data
        );
    }

  ///////////////  PO Report ////////////////////
  	function po_report()
  {
    $data['from'] = date('Y-m-01');
    $data['to'] = date('Y-m-d');
    $data['status'] = "";
    $data['title'] = "Purchase Order Report";
     $data['supplier_id'] = $this->input->post('supplier_id') ?? "";
    $data['brand_id'] = $this->input->post('brand_id') ?? ""; 
    $data['item_id'] = $this->input->post('item_id') ?? "";
    
	$data['records'] = array();
    $data['user_list'] = $this->Setup_model->get_active_user_list();
    $data['supplier_records'] = $this->Setup_model->get_active_supplier_list();
    $data['all_brands'] = $this->Item_model->get_all_brand_list();
    $data['items']   = $this->Item_model->get_active_item_list();

	$data['main_content'] = 'Reports/Purchase/po_report.php';
    $this->load->view('includes/template.php', $data);
  }
    function get_po_report()
    {
        $data['from'] = $this->input->post('from_date');
        $data['to'] = $this->input->post('to_date');
        $data['title'] = "Purchase Order Report";
        $data['brand_id'] = $this->input->post('brand_id');
        $data['created_by'] = $this->input->post('created_by');
        $data['supplier_id'] = $this->input->post('supplier_id');
        $data['item_id']     = $this->input->post('item_id'); 
        $data['po_status']   = $this->input->post('po_status');

        $data['all_brands'] = $this->Item_model->get_all_brand_list();  
        $data['supplier_records'] = $this->Setup_model->get_active_supplier_list();  
        $data['items']   = $this->Item_model->get_active_item_list();

        $data['records'] = $this->Reports_model->get_po_report_records();
        $data['main_content'] = 'Reports/Purchase/po_report.php';
        $this->load->view('includes/template.php', $data);
    }

    public function print_po_report() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $supplier_id = $this->input->get('supplier_id');
        $brand_id = $this->input->get('brand_id');

        $data['from'] = $from_date;
        $data['to'] = $to_date;
        $data['supplier_id'] = $supplier_id;
        $data['brand_id'] = $brand_id;

        // Fetch filtered records again
        $data['records'] = $this->Reports_model->get_po_report_records();

        $data['supplier_id'] = $supplier_id;

        $this->load->model('Company_model');

        $branch_id = 1; // replace with dynamic branch_id if available
        $branch = $this->Company_model->get_branch_by_id($branch_id);
        $data['headerPath'] = !empty($branch->branch_header) ? base_url(ltrim($branch->branch_header, '/')) : '';


        $this->load->view('Reports/Purchase/Print/print_po_report', $data);
        
    }

///////////////  GRN Report ////////////////////
public function grn_report()
{
    $data['from']             = date('Y-m-01');
    $data['to']               = date('Y-m-d');
    $data['status']           = "";
    $data['title']            = "Goods Received Note Report";
    $data['supplier_id']      = "";
    $data['brand_id']         = "";
    $data['item_id']          = "";
    $data['records']          = array();

    $data['user_list']        = $this->Setup_model->get_active_user_list();
    $data['supplier_records'] = $this->Setup_model->get_active_supplier_list();
    $data['all_brands']       = $this->Item_model->get_all_brand_list();
    $data['items']            = $this->Item_model->get_active_item_list();

    $data['main_content']     = 'Reports/Purchase/grn_report.php';
    $this->load->view('includes/template.php', $data);
}

public function get_grn_report()
{
    $data['from']             = $this->input->post('from_date');
    $data['to']               = $this->input->post('to_date');
    $data['title']            = "Goods Received Note Report";
    $data['created_by']       = $this->input->post('created_by');
    $data['supplier_id']      = $this->input->post('supplier_id');
    $data['brand_id']         = $this->input->post('brand_id');
    $data['item_id']          = $this->input->post('item_id');

    $data['user_list']        = $this->Setup_model->get_active_user_list();
    $data['supplier_records'] = $this->Setup_model->get_active_supplier_list();
    $data['all_brands']       = $this->Item_model->get_all_brand_list();
    $data['items']            = $this->Item_model->get_active_item_list();

    $data['records']          = $this->Reports_model->get_grn_report_records();
    $data['main_content']     = 'Reports/Purchase/grn_report.php';
    $this->load->view('includes/template.php', $data);
}

public function print_grn_report() {
  $data['from']        = $this->input->get('from_date');
    $data['to']          = $this->input->get('to_date');
    $data['supplier_id'] = $this->input->get('supplier_id');
    $data['brand_id']    = $this->input->get('brand_id');
    $data['model_id']    = $this->input->get('model_id');
  // Fetch filtered records again
  $data['records'] = $this->Reports_model->get_grn_report_records();


  $this->load->model('Company_model');

 $branch_id = 1; // replace with dynamic branch_id if available
    $branch = $this->Company_model->get_branch_by_id($branch_id);
    $data['headerPath'] = !empty($branch->branch_header) ? base_url(ltrim($branch->branch_header, '/')) : '';


  $this->load->view('Reports/Purchase/Print/print_grn_report', $data);
  
}

 public function enquiry_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/enquiry_report')) {

        $data['title'] = 'Access Denied';
        $data['main_content'] = 'errors/access_control.php';

    } else {

        $data['title'] = 'Enquiry Report';

        $this->load->model('Sales_model');

        $data['from_date']    = $_POST['from_date'] ?? date('Y-m-d');
        $data['to_date']      = $_POST['to_date'] ?? date('Y-m-d');
        $data['sales_person'] = $_POST['sales_person'] ?? '';
        $data['customer_id']  = $_POST['customer'] ?? '';
        $data['project_name'] = $_POST['project'] ?? '';

        $print = $_POST['print_option'] ?? 0;

        $data['all_users']     = $this->Setup_model->get_active_user_list();
        $data['all_customers'] = $this->Setup_model->get_all_customer_list();

        // Get all projects for Project dropdown
        $data['all_projects'] = $this->Reports_model->get_all_projects();

        // Get the logged-in user ID from session
        $data['logged_in_user_id'] = $this->session->userdata('user_id');

        // Define who can view all salespersons
        $data['admin_users'] = [1, 6, 9, 10, 11];

        $data['headerPath'] = '';

        if (isset($_POST['from_date'])) {
            $data['records'] = $this->Reports_model->get_enquiry_report();
        }

        if ($print == 0) {
            $data['main_content'] = 'Reports/Sales/enquiry_report.php';
        }
    }

    if ($print == 0)
        $this->load->view('includes/template', $data);
    else
        $this->load->view('Reports/Sales/print/enquiry_report.php', $data);
}

	///////////////////QUOTATION REPORT////////////////////
	public function quotation_report()
	{
		$user = $this->session->userdata('user_id');
		if (!has_view_access($user, 'Reports/quotation_report')) {
			$data['title'] = 'Access Denied';
			$data['main_content'] = 'errors/access_control.php';
		} else {
			$data['title'] = 'Quotation Report';
			$this->load->model('Sales_model');
			$this->load->model('Setup_model');
            			$this->load->model('Item_model');

			$data['logged_in_user_id'] = $this->session->userdata('user_id');
			$data['admin_users'] = [14, 15, 16, 17];

			$data['from_date'] = $_POST['from_date'] ?? date('Y-m-d');
			$data['to_date'] = $_POST['to_date'] ?? date('Y-m-d');
			$data['sales_person'] = $_POST['sales_person'] ?? '';
			$data['status'] = $_POST['status'] ?? '123';
			$data['customer_id'] = $_POST['customer'] ?? '';
$data['model_id'] = $_POST['item_model'] ?? '';
			$data['item_details'] = $this->Item_model->get_active_item_list();
			$data['brand_id'] = $_POST['item_brand'] ?? '';
			$data['all_brands'] = $this->Item_model->get_all_brand_list();
$data['project_name'] = $_POST['project'] ?? '';
        $data['all_projects'] = $this->Reports_model->get_all_projects_quotation();

			$data['all_users'] = $this->Setup_model->get_active_user_list();
			$data['all_customers'] = $this->Setup_model->get_all_customer_list();


			if (isset($_POST['from_date'])) {
				$data['records'] = $this->Reports_model->get_quotation_report();
			foreach($data['records'] as $row)
					{
						$row->items = $this->Reports_model->get_quotation_items($row->qtn_id,$data['brand_id'],$data['model_id']);
					}
                }

			$data['main_content'] = 'Reports/Sales/quotation_report.php';
		}
		$this->load->view('includes/template', $data);
	}

    public function get_quotation_items()
{
    $quotation_id = $this->input->post('quotation_id');
    $brand_id     = $this->input->post('item_brand');
    $model_id     = $this->input->post('item_model');
    $this->load->model('Reports_model');
    $data['items'] = $this->Reports_model
        ->get_quotation_items(
            $quotation_id,
            $brand_id,
            $model_id
        );


    $this->load->view(
        'Reports/Sales/quotation_item',
        $data
    );
}


	public function custom_quotation_report()
	{
		$user = $this->session->userdata('user_id');
		if (!has_view_access($user, 'Reports/custom_quotation_report')) {
			$data['title'] = 'Access Denied';
			$data['main_content'] = 'errors/access_control.php';
		} else {
			$data['title'] = 'Quotation Report';
			$this->load->model('Sales_model');
			$this->load->model('Setup_model');

			$data['quotation_id'] = $_POST['quotation_id'] ?? '';

			$data['approved_quotations'] = $this->Sales_model->get_approved_quotation_list();


			if (isset($_POST['quotation_id'])) {
				$data['records'] = $this->Reports_model->custom_quotation_report();
			}

			$data['main_content'] = 'Reports/Sales/custom_quotation_report.php';
		}
		$this->load->view('includes/template', $data);
	}

	///////////////////PI REPORT////////////////////
	
    public function pi_report()
    {
        $user = $this->session->userdata('user_id');

        if (!has_view_access($user, 'Reports/pi_report')) {

            $data['title'] = 'Access Denied';
            $data['main_content'] = 'errors/access_control.php';

        } else {

        

            $data['title'] = 'Sales Order Report';

            $this->load->model('Sales_model');
            $this->load->model('Setup_model');
            $this->load->model('Reports_model');
                    $this->load->model('Item_model');


            // =========================
            // FILTER VALUES
            // =========================

            $data['from_date'] =
                $this->input->post('from_date', true)
                ?? date('Y-m-d');

            $data['to_date'] =
                $this->input->post('to_date', true)
                ?? date('Y-m-d');

            $data['sales_person'] =
                $this->input->post('sales_person', true)
                ?? '';

            $data['status'] =
                $this->input->post('status', true)
                ?? '';

            $data['delivery_status'] =
                $this->input->post('delivery_status', true)
                ?? '';

            $data['quotation'] =
                $this->input->post('quotation', true)
                ?? '';

            $data['customer'] =
                $this->input->post('customer', true)
                ?? '';

            $data['project_name'] =
                $this->input->post('project', true)
                ?? '';

        

            $data['brand_id'] =
                $this->input->post('item_brand', true)
                ?? '';

            $data['model_id'] =
                $this->input->post('item_model', true)
                ?? '';

        


            // =========================
            // DROPDOWN DATA
            // =========================

            $data['all_users'] =
                $this->Setup_model->get_active_user_list();

            $data['all_customers'] =
                $this->Setup_model->get_all_customer_list();


            // Approved quotations
            $data['approved_quotations'] =
                $this->Sales_model->get_approved_quotation_list();


            // Brands
                    $data['all_brands'] = $this->Item_model->get_all_brand_list();


            // Items
            $data['item_details'] = $this->Item_model->get_active_item_list();



            // Projects
            $data['all_projects'] =
                $this->Reports_model->get_all_projects_quotation();


            // Sales Orders
            // $data['all_orders'] =
            //     $this->Reports_model->get_all_sales_orders();


            // =========================
            // GET REPORT
            // =========================

            if ($this->input->post('from_date')) {

                $filters = [

                    'from_date' =>
                        $data['from_date'],

                    'to_date' =>
                        $data['to_date'],

                    'sales_person' =>
                        $data['sales_person'],

                    'status' =>
                        $data['status'],

                    'delivery_status' =>
                        $data['delivery_status'],

                    'quotation' =>
                        $data['quotation'],

                    'customer' =>
                        $data['customer'],

                    'project' =>
                        $data['project_name'],

                

                    'item_brand' =>
                        $data['brand_id'],

                    'item_model' =>
                        $data['model_id']
                ];


                $data['records'] =
                    $this->Reports_model->pi_report($filters);
            }


            // =========================
            // VIEW
            // =========================

            $data['main_content'] =
                'Reports/Sales/pi_report.php';
        }

        $this->load->view(
            'includes/template',
            $data
        );
    }

	///////////////////INVOICE REPORT////////////////////
	public function invoice_report()
	{

		$user = $this->session->userdata('user_id');
		if (!has_view_access($user, 'Reports/invoice_report')) {
			$data['title'] = 'Access Denied';
			$data['main_content'] = 'errors/access_control.php';
		} else {
			$data['title'] = 'Invoice Report';
			$this->load->model('Item_model');
			$data['from_date'] = $_POST['from_date'] ?? date('Y-m-d');
			$data['to_date'] = $_POST['to_date'] ?? date('Y-m-d');

			$data['customer_id'] = $_POST['customer'] ?? '';
			$data['status'] = $_POST['status'] ?? '123';
			//echo $data['status'];exit;
			$data['all_customers'] = $this->Setup_model->get_all_customer_list();
			if (isset($_POST['from_date'])) {
				$data['records'] = $this->Sales_order_model->list_all_invoices();
			}

			$data['main_content'] = 'Reports/Sales/invoice_report.php';
		}
		$this->load->view('includes/template', $data);
	}

	public function custom_invoice_report()
    {
        $user = $this->session->userdata('user_id');

        // Access control
        if (!has_view_access($user, 'Reports/custom_invoice_report')) {

            $data['title'] = 'Access Denied';
            $data['main_content'] = 'errors/access_control.php';

            $this->load->view('includes/template', $data);
            return;
        }

        $data['title'] = 'Invoice Report';

        $this->load->model('Sales_order_model');
        $this->load->model('Setup_model');
        $this->load->model('Item_model');

        // =========================
        // FILTERS
        // =========================

        $data['from_date'] =
            $this->input->post('from_date', true) ?: date('Y-m-d');

        $data['to_date'] =
            $this->input->post('to_date', true) ?: date('Y-m-d');

        $data['sales_person'] =
            $this->input->post('sales_person', true) ?: '';

        $data['customer_id'] =
            $this->input->post('customer', true) ?: '';

        $data['brand_id'] =
            $this->input->post('item_brand', true) ?: '';

        $data['model_id'] =
            $this->input->post('item_model', true) ?: '';

        $data['status'] = $this->input->post('status', true)
            ?: $this->input->get('status', true)
            ?: '';

        // =========================
        // DROPDOWNS
        // =========================

        $data['all_users'] =
            $this->Setup_model->get_active_user_list();

        $data['all_customers'] =
            $this->Setup_model->get_all_customer_list();

        $data['item_details'] =
            $this->Item_model->get_active_item_list();

        $data['all_brands'] =
            $this->Item_model->get_all_brand_list();

        // =========================
        // RECORDS
        // =========================

        if ($this->input->post()) {

            $data['records'] =
                $this->Sales_order_model->get_filtered_invoices(
                    $data['from_date'],
                    $data['to_date'],
                    $data['customer_id'],
                    $data['sales_person'],
                    $data['brand_id'],
                    $data['model_id'],
                    $data['status']
                );

        } else {

            $data['records'] = [];

        }

        $data['main_content'] =
            'Reports/Sales/custom_invoice_report.php';

        $this->load->view(
            'includes/template',
            $data
        );
    }

public function print_custom_invoice_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/custom_invoice_report')) {
        echo "Access Denied";
        return;
    }

    $this->load->model('Sales_order_model');
    $this->load->model('Setup_model');
    $this->load->model('Company_model');

    // =========================
    // GET PARAMETERS FROM POST
    // =========================

    $from_date = $this->input->post('from_date')
        ?: date('Y-m-d');

    $to_date = $this->input->post('to_date')
        ?: date('Y-m-d');

    $sales_person = $this->input->post('sales_person') ?: '';

    $customer_id = $this->input->post('customer') ?: '';

    // Brand
    $brand_id = $this->input->post('item_brand') ?: '';

    // Item
    $model_id = $this->input->post('item_model') ?: '';

    // Opened invoice items
    $opened_items = $this->input->post('opened_items') ?: '';

    // =========================
    // OPENED INVOICE IDs
    // =========================

    $opened_invoice_ids = [];

    if (!empty($opened_items)) {

        $opened_invoice_ids = array_filter(
            array_map(
                'intval',
                explode(',', $opened_items)
            )
        );
    }

    $data['opened_invoice_ids'] = $opened_invoice_ids;

    // =========================
    // FETCH INVOICES
    // =========================

    $data['records'] =
        $this->Sales_order_model->get_filtered_invoices(
            $from_date,
            $to_date,
            $customer_id,
            $sales_person,
            $brand_id,
            $model_id
        );

    $data['from_date'] = $from_date;
    $data['to_date']   = $to_date;

    // =========================
    // BRANCH HEADER
    // =========================

    $branch_id = 1;

    $branch = $this->Company_model->get_branch_by_id($branch_id);

    $data['headerPath'] = !empty($branch->branch_header)
        ? base_url(ltrim($branch->branch_header, '/'))
        : '';

    // =========================
    // PRINT VIEW
    // =========================

    $this->load->view(
        'Reports/Sales/print/custom_invoice_report_print',
        $data
    );
}
public function export_custom_invoice_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/custom_invoice_report')) {
        echo "Access Denied";
        return;
    }

    $this->load->model('Sales_order_model');
    $this->load->model('Setup_model');

    // =========================
    // GET PARAMETERS FROM POST
    // =========================

    $from_date = $this->input->post('from_date')
        ?: date('Y-m-d');

    $to_date = $this->input->post('to_date')
        ?: date('Y-m-d');

    $sales_person = $this->input->post('sales_person')
        ?: '';

    $customer_id = $this->input->post('customer')
        ?: '';

    // Brand
    $brand_id = $this->input->post('item_brand')
        ?: '';

    // Item
    $model_id = $this->input->post('item_model')
        ?: '';

    // Process open/expanded invoice IDs
    $opened_items_raw = $this->input->post('opened_items') ?: '';
    $opened_invoice_ids = [];

    if (!empty($opened_items_raw)) {
        if (is_array($opened_items_raw)) {
            $opened_invoice_ids = array_map('intval', $opened_items_raw);
        } else {
            // Handle comma-separated string if sent via Ajax/Form input
            $opened_invoice_ids = array_map('intval', explode(',', $opened_items_raw));
        }
    }

    // =========================
    // FETCH FILTERED INVOICES
    // =========================

    $data['records'] =
        $this->Sales_order_model->get_filtered_invoices(
            $from_date,
            $to_date,
            $customer_id,
            $sales_person,
            $brand_id,
            $model_id
        );

    $data['from_date']          = $from_date;
    $data['to_date']            = $to_date;
    $data['opened_invoice_ids'] = $opened_invoice_ids; // <--- Pass array to view

    // =========================
    // EXCEL HEADERS
    // =========================

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=custom_invoice_report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // =========================
    // LOAD EXPORT VIEW
    // =========================

    $this->load->view(
        'Reports/Sales/export/export_custom_invoice_report',
        $data
    );
}

public function delivery_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/delivery_report')) {

        $data['title'] = 'Access Denied';
        $data['main_content'] = 'errors/access_control.php';

    } else {

        $data['title'] = 'Delivery Note Report';

        $this->load->model('Item_model');

        // =========================
        // GET FILTER VALUES
        // =========================

        $from_date = $this->input->post('from_date', true) ?? date('Y-m-d');
        $to_date   = $this->input->post('to_date', true) ?? date('Y-m-d');

        $customer  = $this->input->post('customer', true) ?? '';
        $status    = $this->input->post('status', true) ?? '';

        $quotation = $this->input->post('quotation', true) ?? '';


        // =========================
        // SEND VALUES TO VIEW
        // =========================

        $data['from_date'] = $from_date;
        $data['to_date']   = $to_date;

        // Important: view uses $customer
        $data['customer'] = $customer;

        $data['status'] = $status;
        $data['quotation'] = $quotation;


        // =========================
        // DROPDOWN DATA
        // =========================

        $data['all_customers'] =
            $this->Setup_model->get_all_customer_list();

        $this->load->model('Sales_model');

        $data['approved_quotations'] =
            $this->Sales_model->get_approved_quotation_list();


        // =========================
        // REPORT RECORDS
        // =========================

        if ($this->input->post('from_date')) {

            $filters = array(
                'from_date' => $from_date,
                'to_date'   => $to_date,
                'customer'  => $customer,
                'status'    => $status,
                'quotation' => $quotation
            );

            $data['records'] =
                $this->Reports_model->delivery_report($filters);
        }


        // =========================
        // VIEW
        // =========================

        $data['main_content'] =
            'Reports/Sales/delivery_report.php';
    }

    $this->load->view(
        'includes/template',
        $data
    );
}


public function print_delivery_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/delivery_report')) {

        $data['title'] = 'Access Denied';
        $data['main_content'] = 'errors/access_control.php';

        $this->load->view('includes/template', $data);
        return;
    }

    $data['title'] = 'Delivery Note Report';

    $this->load->model('Reports_model');
    $this->load->model('Company_model');

    // =========================
    // POST FILTERS
    // =========================

    $filters = array(
        'from_date' => $this->input->post('from_date', true),
        'to_date'   => $this->input->post('to_date', true),
        'status'    => $this->input->post('status', true),
        'customer'  => $this->input->post('customer', true)
    );


    // =========================
    // GET RECORDS
    // =========================

    $data['records'] =
        $this->Reports_model->delivery_report($filters);


    // =========================
    // COMPANY / BRANCH HEADER
    // =========================

    $branch_id = 1; // change to dynamic branch if required

    $branch =
        $this->Company_model->get_branch_by_id($branch_id);

    $data['headerPath'] =
        !empty($branch->branch_header)
            ? base_url(ltrim($branch->branch_header, '/'))
            : '';


    // =========================
    // LOAD PRINT VIEW
    // =========================

    $this->load->view(
        'Reports/Sales/print/print_delivery_report.php',
        $data
    );
}


public function export_delivery_report()
{
    $this->load->model('Reports_model');

    // =========================
    // POST FILTERS
    // =========================

    $filters = array(
        'from_date' => $this->input->post('from_date', true),
        'to_date'   => $this->input->post('to_date', true),
        'status'    => $this->input->post('status', true),
        'customer'  => $this->input->post('customer', true)
    );


    // =========================
    // GET RECORDS
    // =========================

    $records = $this->Reports_model->delivery_report($filters);


    // =========================
    // EXCEL HEADERS
    // =========================

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Delivery_Note_Report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");


    

    // =========================
    // EXCEL TABLE
    // =========================

    echo '<table border="1">';

    echo '
<tr>
    <th colspan="6" style="font-size:16px;">
        Delivery Note Report
    </th>
</tr>
';


    echo '
    <tr>
        <th>Sl.No</th>
        <th>Delivery Note Code</th>
        <th>Date</th>
        <th>Customer</th>
        <th>Status</th>
        <th>Created By</th>
    </tr>';


    // =========================
    // DATA
    // =========================

    $i = 1;

    foreach ($records as $row) {

        echo "<tr>";

        echo "<td>" .
            $i++ .
            "</td>";

        echo "<td>" .
            htmlspecialchars(
                $row->delivery_code ?? ''
            ) .
            "</td>";

        echo "<td>" .
            (!empty($row->delivery_date)
                ? date(
                    'd-m-Y',
                    strtotime($row->delivery_date)
                )
                : '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars(
                $row->customer_name ?? ''
            ) .
            "</td>";

        echo "<td>" .
            (($row->invoice_status ?? 0) == 1
                ? 'Active'
                : 'Pending') .
            "</td>";

        echo "<td>" .
            htmlspecialchars(
                $row->created_by ?? ''
            ) .
            "</td>";

        echo "</tr>";
    }


    echo '</table>';

    exit;
}


public function print_enquiry_report()
{
    $user = $this->session->userdata('user_id');

    $data['title'] = 'Enquiry Report';

    $this->load->model('Sales_model');
    $this->load->model('Company_model');

   $data['from_date']    = $this->input->post('from_date', true) ?? date('Y-m-d');
$data['to_date']      = $this->input->post('to_date', true) ?? date('Y-m-d');
$data['sales_person'] = $this->input->post('sales_person', true) ?? '';
$data['customer_id']  = $this->input->post('customer', true) ?? '';
$data['project_name'] = $this->input->post('project', true) ?? '';
    // Get enquiry records
    $data['records'] = $this->Reports_model->print_enquiry_report();

    // Example: get default branch header
    $branch_id = 1;

    $branch = $this->Company_model->get_branch_by_id($branch_id);

    $data['headerPath'] = !empty($branch->branch_header)
        ? base_url(ltrim($branch->branch_header, '/'))
        : '';

    // Log for debugging
    log_message(
        'info',
        'Enquiry Report Data: ' . json_encode($data['records'])
    );

    log_message(
        'info',
        'Header Path: ' . $data['headerPath']
    );

    // Load view
    $this->load->view(
        'Reports/Sales/print/enquiry_report',
        $data
    );
}

	
public function print_quotation_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/quotation_report')) {
        $data['title'] = 'Access Denied';
        $data['main_content'] = 'errors/access_control.php';
        $this->load->view('includes/template', $data);
        return;
    }

    $this->load->model('Reports_model');
    $this->load->model('Setup_model');
    $this->load->model('Company_model');

    // =========================
    // FILTERS
    // =========================

    $filters = [
        'from_date'    => $this->input->post('from_date', true),
        'to_date'      => $this->input->post('to_date', true),
        'customer'     => $this->input->post('customer', true),
        'status'       => $this->input->post('status', true),
        'sales_person' => $this->input->post('sales_person', true),
        'project'      => $this->input->post('project', true),
        'item_brand'   => $this->input->post('item_brand', true),
        'item_model'   => $this->input->post('item_model', true)
    ];

    // =========================
    // EXPAND ALL
    // =========================

    $expand_all = $this->input->post('expand_all', true);

    $data['expand_all'] = ($expand_all == '1');

    // =========================
    // OPENED ITEMS
    // =========================

    $data['opened_items'] = [];

    // IMPORTANT: POST, NOT GET
    $opened_items = $this->input->post('opened_items', true);

    if (!empty($opened_items)) {

        $data['opened_items'] = array_filter(
            array_map('trim', explode(',', $opened_items))
        );
    }

    // =========================
    // BRAND / MODEL
    // =========================

    $brand = $filters['item_brand'];
    $model = $filters['item_model'];

    // =========================
    // GET QUOTATIONS
    // =========================

    $data['records'] =
        $this->Reports_model->get_print_quotation_report($filters);


    // =========================
    // LOAD ITEMS
    // =========================

    foreach ($data['records'] as $row) {

        /*
         * EXPAND ALL:
         * Load items for every quotation.
         */
        if ($data['expand_all']) {

            $row->items =
                $this->Reports_model->get_quotation_items(
                    $row->qtn_id,
                    $brand,
                    $model
                );

        }
        /*
         * NORMAL:
         * Load items only for manually opened quotations.
         */
        elseif (
            in_array(
                (string)$row->qtn_id,
                $data['opened_items']
            )
        ) {

            $row->items =
                $this->Reports_model->get_quotation_items(
                    $row->qtn_id,
                    $brand,
                    $model
                );

        }
        else {

            $row->items = [];

        }
    }


    // =========================
    // OTHER DATA
    // =========================

    $data['all_users'] =
        $this->Setup_model->get_active_user_list();

    $data['all_customers'] =
        $this->Setup_model->get_all_customer_list();


    // =========================
    // BRANCH HEADER
    // =========================

    $branch_id = 1;

    $branch =
        $this->Company_model->get_branch_by_id($branch_id);

    $data['headerPath'] =
        !empty($branch->branch_header)
            ? base_url(ltrim($branch->branch_header, '/'))
            : '';


    $data['title'] = 'Quotation Report';


    // =========================
    // PRINT VIEW
    // =========================

    $this->load->view(
        'Reports/Sales/print/quotation_report.php',
        $data
    );
}


	public function print_pi_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/pi_report')) {

        $data['title'] = 'Access Denied';
        $data['main_content'] = 'errors/access_control.php';

    } else {

        $data['title'] = 'Sales Order Report';

        // Load models
        $this->load->model('Sales_model');
        $this->load->model('Setup_model');
        $this->load->model('Reports_model');
        $this->load->model('Company_model');

        // =========================
        // POST FILTERS
        // =========================

        $data['from_date'] =
            $this->input->post('from_date', true) ?? date('Y-m-d');

        $data['to_date'] =
            $this->input->post('to_date', true) ?? date('Y-m-d');

        $data['sales_person'] =
            $this->input->post('sales_person', true) ?? '';

        $data['status'] =
            $this->input->post('status', true) ?? '';

        $data['delivery_status'] =
                $this->input->post('delivery_status', true)
                ?? '';

        $data['quotation'] =
            $this->input->post('quotation', true) ?? '';

        $data['customer'] =
            $this->input->post('customer', true) ?? '';

        $data['project'] =
            $this->input->post('project', true) ?? '';

        $data['item_brand'] =
            $this->input->post('item_brand', true) ?? '';

        $data['item_model'] =
            $this->input->post('item_model', true) ?? '';


        // =========================
        // DROPDOWN DATA
        // =========================

        $data['all_users'] =
            $this->Setup_model->get_active_user_list();

        $data['all_customers'] =
            $this->Setup_model->get_all_customer_list();


        // =========================
        // REPORT FILTERS
        // =========================

        $filters = [

            'from_date' =>
                $data['from_date'],

            'to_date' =>
                $data['to_date'],

            'sales_person' =>
                $data['sales_person'],

            'status' =>
                $data['status'],

                'delivery_status' =>
                $data['delivery_status'],
                

            'quotation' =>
                $data['quotation'],

            'customer' =>
                $data['customer'],

            'project' =>
                $data['project'],

            'item_brand' =>
                $data['item_brand'],

            'item_model' =>
                $data['item_model']
        ];


        // =========================
        // GET REPORT
        // =========================

        $data['records'] =
            $this->Reports_model->pi_report($filters);


        // =========================
        // COMPANY / BRANCH HEADER
        // =========================

        $branch_id = 1;

        $branch =
            $this->Company_model->get_branch_by_id($branch_id);

        $data['headerPath'] =
            !empty($branch->branch_header)
                ? base_url(ltrim($branch->branch_header, '/'))
                : '';


        // =========================
        // PRINT VIEW
        // =========================

        $this->load->view(
            'Reports/Sales/print/pi_report.php',
            $data
        );
    }
}

function stock_inventory_report()
  {
    $data['title'] = 'Inventory Report';
    $data['warehouse_id'] = 3;
    $data['item_id'] = 1;

    $this->load->model('Stock_model');
    $data['products'] = $this->Stock_model->get_stock_code_list();

    $this->load->model('Setup_model');
    $data['store_records'] = $this->Setup_model->get_warehouse_list();

    $data['records'] = $this->Stock_model->get_stock_inventory_report();

    $data['main_content'] = 'Reports/Stock/stock_inventory_report.php';
    $this->load->view('includes/template.php', $data);
  }

  function get_stock_inventory_report_old()
  {
    $data['title'] = 'Inventory Report';
    $data['warehouse_id'] = $this->input->post('warehouse_id');
    $data['item_id'] = $this->input->post('product_id');

    $this->load->model('Stock_model');
    $data['products'] = $this->Stock_model->get_stock_code_list();

    $this->load->model('Setup_model');
    $data['store_records'] = $this->Setup_model->get_warehouse_list();

    $data['records'] = $this->Stock_model->get_stock_inventory_report();

    $data['main_content'] = 'Reports/Stock/stock_inventory_report.php';
    $this->load->view('includes/template.php', $data);
  }

public function get_stock_inventory_report()
{
    $data['title'] = 'Stock Item Monthly Summary';

 $data['warehouse_id'] = $this->input->post('warehouse_id') 
                     ?? $this->input->get('warehouse_id') 
                     ?? '';

$data['product_id'] = $this->input->post('product_id') 
                   ?? $this->input->get('product_id') 
                   ?? '';

$data['from_date'] = $this->input->post('from_date') 
                  ?? $this->input->get('from_date') 
                  ?? '';

$data['to_date'] = $this->input->post('to_date') 
                ?? $this->input->get('to_date') 
                ?? '';

    $this->load->model('Stock_model');
    $this->load->model('Setup_model');

    $data['products'] = $this->Stock_model->get_stock_code_list();
    $data['store_records'] = $this->Setup_model->get_warehouse_list();
    $this->load->model('Company_model');

					$data['branch_list']    = $this->Company_model->get_all_branches();

$data['branch_id'] = $this->input->get('branch_id') ?? '';

    $data['records'] = [];

    if ($data['warehouse_id'] != '' && $data['from_date'] != '' && $data['to_date'] != '') {
       $data['records'] = $this->Stock_model->get_stock_monthly_summary(
    $data['warehouse_id'],
    $data['product_id'],
    $data['from_date'],
    $data['to_date'],
    $data['branch_id']
);
    }

    $data['main_content'] = 'Reports/Stock/stock_monthly_summary';
    $this->load->view('includes/template.php', $data);
}

public function print_stock_monthly_summary()
{
   $warehouse_id = $this->input->get_post('warehouse_id');
$product_id   = $this->input->get_post('product_id');
$from_date    = $this->input->get_post('from_date');
$to_date      = $this->input->get_post('to_date');
$branch_id    = $this->input->get_post('branch_id');

    $this->load->model('Stock_model');
    $this->load->model('Company_model');

    $data['records'] = $this->Stock_model->get_stock_monthly_summary(
        $warehouse_id,
        $product_id,
        $from_date,
        $to_date,
        $branch_id
    );

    $data['warehouse_id'] = $warehouse_id;
    $data['product_id']   = $product_id;
    $data['from_date']    = $from_date;
    $data['to_date']      = $to_date;
    $data['branch_id']    = $branch_id;

    $branch = $this->Company_model->get_branch_by_id($branch_id);

    $data['headerPath'] = (!empty($branch) && !empty($branch->branch_header))
        ? base_url(ltrim($branch->branch_header, '/'))
        : '';

    $this->load->view('Reports/Stock/print_stock_monthly_summary', $data);
}
public function export_stock_report_monthly()
{
   $warehouse_id = $this->input->get_post('warehouse_id');
$product_id   = $this->input->get_post('product_id');
$from_date    = $this->input->get_post('from_date');
$to_date      = $this->input->get_post('to_date');
$branch_id    = $this->input->get_post('branch_id');
    $this->load->model('Stock_model');

    $data['records'] = $this->Stock_model->get_stock_monthly_summary(
        $warehouse_id,
        $product_id,
        $from_date,
        $to_date,
        $branch_id
    );

    $data['warehouse_id'] = $warehouse_id;
    $data['product_id']   = $product_id;
    $data['from_date']    = $from_date;
    $data['to_date']      = $to_date;
    $data['branch_id']    = $branch_id;

    // Excel headers
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=stock_report_monthly.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $this->load->view('Reports/Stock/export_stock_report_monthly', $data);
}

public function get_stock_monthly_details($warehouse_id,$product_id,$month,$year)
{
    $data['title'] = 'Stock Monthly Details';

    $data['warehouse_id'] = $warehouse_id;
    $data['product_id']   = $product_id;
    $data['month']        = $month;
    $data['year']         = $year;

    $data['from_date'] = $this->input->get('from_date');
    $data['to_date']   = $this->input->get('to_date');
    $data['branch_id'] = $this->input->get('branch_id');


    $this->load->model('Stock_model');


    $data['records'] = $this->Stock_model->get_stock_monthly_details(
        $warehouse_id,
        $product_id,
        $month,
        $year,
        $data['branch_id']
    );


    $data['main_content'] = 'Reports/Stock/stock_monthly_details';

    $this->load->view('includes/template.php', $data);
}
public function print_stock_monthly_details($warehouse_id,$product_id,$month,$year)
{
    $this->load->model('Stock_model');

    $data['warehouse_id'] = $warehouse_id;
    $data['product_id']   = $product_id;
    $data['month']        = $month;
    $data['year']         = $year;
     $data['branch_id'] = $this->input->get('branch_id');

   $data['records'] = $this->Stock_model->get_stock_monthly_details(
        $warehouse_id,
        $product_id,
        $month,
        $year,
        $data['branch_id']
    );


    $this->load->view(
        'Reports/Stock/print_stock_monthly_details',
        $data
    );
}

public function export_stock_monthly_details($warehouse_id,$product_id,$month,$year)
{
    $this->load->model('Stock_model');
    $branch_id = $this->input->get('branch_id');

    $data['records'] = $this->Stock_model->get_stock_monthly_details(
        $warehouse_id,
        $product_id,
        $month,
        $year,
         $branch_id
    );


    $this->load->view(
        'Reports/Stock/export_stock_monthly_details',
        $data
    );
}



public function export_pi_report()
{
    $this->load->model('Reports_model');

    // =========================
    // POST FILTERS
    // =========================

    $from_date =
        $this->input->post('from_date', true) ?? date('Y-m-d');

    $to_date =
        $this->input->post('to_date', true) ?? date('Y-m-d');

    $sales_person =
        $this->input->post('sales_person', true) ?? '';

    $status =
        $this->input->post('status', true) ?? '';

    $data['delivery_status'] =
        $this->input->post('delivery_status', true) ?? '';

    $quotation =
        $this->input->post('quotation', true) ?? '';

    $customer =
        $this->input->post('customer', true) ?? '';

    $project =
        $this->input->post('project', true) ?? '';

    $item_brand =
        $this->input->post('item_brand', true) ?? '';

    $item_model =
        $this->input->post('item_model', true) ?? '';


    // =========================
    // FILTERS
    // =========================

    $filters = [

        'from_date' =>
            $from_date,

        'to_date' =>
            $to_date,

        'sales_person' =>
            $sales_person,

        'status' =>
            $status,

        'delivery_status' =>
            $delivery_status,

        'quotation' =>
            $quotation,

        'customer' =>
            $customer,

        'project' =>
            $project,

        'item_brand' =>
            $item_brand,

        'item_model' =>
            $item_model
    ];


    // =========================
    // GET RECORDS
    // =========================

    $records =
        $this->Reports_model->pi_report($filters);


    // =========================
    // EXCEL HEADERS
    // =========================

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=PI_Report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");


    // =========================
    // EXCEL TABLE
    // =========================

    echo '<table border="1">';

    echo '
    <tr>
        <th>Sl No</th>
        <th>Order Code</th>
        <th>Date</th>
        <th>Quotation</th>
        <th>Customer</th>
        <th>Item</th>
        <th>Brand</th>
        <th>Quantity</th>
        <th>Unit Price</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Delivery Status</th>
        <th>Created By</th>
        <th>Last Updated By</th>
    </tr>';


    // =========================
    // DATA
    // =========================

    $i = 1;

    foreach ($records as $row) {

        echo "<tr>";

        echo "<td>" . $i++ . "</td>";

        echo "<td>" .
            htmlspecialchars($row->so_code ?? '') .
            "</td>";

        echo "<td>" .
            (!empty($row->so_date)
                ? date('d-m-Y', strtotime($row->so_date))
                : '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars(
                ($row->quotation_code ?? '') .
                '/Rev-' .
                ($row->quotation_revision ?? '')
            ) .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->customer_name ?? '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->item_name ?? '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->brand_name ?? '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->quantity ?? '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->unit_price ?? '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->amount ?? '') .
            "</td>";

        echo "<td>" .
            (($row->active ?? 0) == 1
                ? 'Active'
                : 'Cancelled') .
            "</td>";

        echo "<td>" .
            (($row->delivery_status ?? 0) == 1
                ? 'Pending'
                : 'Delivered') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->created ?? '') .
            "</td>";

        echo "<td>" .
            htmlspecialchars($row->last_updated ?? '') .
            "</td>";

        echo "</tr>";
    }


    echo '</table>';

    exit;
}
public function scrap_stock_report()
{

 $data['title'] = 'Scrap Report';
   $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    if (empty($from_date))
        $from_date = date('Y-m-01');

    if (empty($to_date))
        $to_date = date('Y-m-d');

    $data['from_date'] = $from_date;
    $data['to_date']   = $to_date;
    $data['records'] = $this->Reports_model->get_scrap_stock_report($from_date,$to_date);


      $data['main_content'] = 'Reports/Stock/scrap_report';

    $this->load->view('includes/template.php', $data);
}

public function print_scrap_stock_report()
{
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    $data['from_date'] = $from_date;
    $data['to_date']   = $to_date;

    $data['records'] = $this->Reports_model->get_scrap_stock_report($from_date, $to_date);

    $this->load->view('Reports/Stock/print_scrap_stock_report', $data);
}

public function export_scrap_stock_report()
{
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    $data['records'] = $this->Reports_model->get_scrap_stock_report($from_date, $to_date);

    $this->load->view('Reports/Stock/export_scrap_stock_report', $data);
}

public function export_enquiry_report()
{
    
     $data['from_date']    = $this->input->post('from_date', true) ?? date('Y-m-d');
$data['to_date']      = $this->input->post('to_date', true) ?? date('Y-m-d');
$data['sales_person'] = $this->input->post('sales_person', true) ?? '';
$data['customer_id']  = $this->input->post('customer', true) ?? '';
$data['project_name'] = $this->input->post('project', true) ?? '';

    $data['records'] = $this->Reports_model->print_enquiry_report();

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="Enquiry_Report.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $this->load->view(
        'Reports/Sales/export/export_enquiry_report',
        $data
    );
}

public function export_quotation_report()
{
    $user = $this->session->userdata('user_id');

    if (!has_view_access($user, 'Reports/quotation_report')) {
        show_error('Access Denied', 403);
        return;
    }

    $this->load->model('Reports_model');

    $filters = [
        'from_date'    => $this->input->get('from_date', true),
        'to_date'      => $this->input->get('to_date', true),
        'customer'     => $this->input->get('customer', true),
        'status'       => $this->input->get('status', true),
        'sales_person' => $this->input->get('sales_person', true),
        'project'      => $this->input->get('project', true),
        'item_brand'   => $this->input->get('item_brand', true),
        'item_model'   => $this->input->get('item_model', true)
    ];

    $brand = $this->input->get('item_brand', true) ?? '';
    $model = $this->input->get('item_model', true) ?? '';

    // Get expanded quotations
    $opened_items = [];

    if (!empty($this->input->get('opened_items', true))) {
        $opened_items = explode(
            ',',
            $this->input->get('opened_items', true)
        );
    }

    // Get quotations
    $records = $this->Reports_model->get_print_quotation_report($filters);

    // Get items only for expanded quotations
    foreach ($records as $row) {

        if (in_array($row->qtn_id, $opened_items)) {

            $row->items = $this->Reports_model->get_quotation_items(
                $row->qtn_id,
                $brand,
                $model
            );

        } else {

            $row->items = [];

        }
    }

    // Excel filename
    $filename = 'Quotation_Report_' . date('Y-m-d_H-i-s') . '.xls';

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    $this->load->view(
        'Reports/Sales/export/quotation_report',
        [
            'records' => $records,
            'from_date' => $filters['from_date'],
            'to_date' => $filters['to_date']
        ]
    );
}

public function get_invoice_items()
{
    $invoice_id = $this->input->post('invoice_id');

    if (empty($invoice_id)) {
        echo json_encode([
            'error' => true,
            'message' => 'Invoice ID is required'
        ]);
        return;
    }

    $items = $this->Reports_model->get_invoice_items($invoice_id);

    echo json_encode([
        'error' => false,
        'items' => $items
    ]);
}

public function export_rfq_report()
{
    $data['from'] = $this->input->post('from_date');
    $data['to'] = $this->input->post('to_date');

    $data['supplier_id'] = $this->input->post('supplier_id');
    $data['created_by'] = $this->input->post('created_by');
    $data['brand_id'] = $this->input->post('brand_id');
    $data['product_id'] = $this->input->post('product_id');

    $data['records'] =
        $this->Reports_model->get_rfq_report_records();

    // Excel download headers
    $filename = 'RFQ_Report_' . date('Y-m-d') . '.xls';

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $this->load->view(
        'Reports/Purchase/Export/export_rfq_report',
        $data
    );
}

    public function export_po_report_excel()
    {
        // 1. Get Filter Parameters (Supports GET or POST)
        $from_date   = $this->input->get_post('from_date');
        $to_date     = $this->input->get_post('to_date');
        $supplier_id = $this->input->get_post('supplier_id');
        $brand_id    = $this->input->get_post('brand_id');
        $item_id     = $this->input->get_post('item_id');

        // 2. Set filter data for the model
        $data['from']        = $from_date;
        $data['to']          = $to_date;
        $data['supplier_id'] = $supplier_id;
        $data['brand_id']    = $brand_id;
        $data['item_id']     = $item_id;

        // Fetch filtered PO records
        $records = $this->Reports_model->get_po_report_records();

        $fileName = 'PO_Report_' . date('Ymd_His') . '.xls';

        // Set HTTP headers for Excel download
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Start HTML Table formatted for Excel rendering
        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head>';
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        echo '<style>
                th { background-color: #1ABB9C; color: #FFFFFF; font-weight: bold; border: 1px solid #CCCCCC; text-align: center; }
                td { border: 1px solid #CCCCCC; vertical-align: top; }
                .po-header { background-color: #EAEAEA; font-weight: bold; }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .num { mso-number-format:"\#\,\#\#0\.00"; }
            </style>';
        echo '</head>';
        echo '<body>';
        
        echo '<h3>Purchase Order Detailed Report</h3>';
        if (!empty($from_date) && !empty($to_date)) {
            echo '<p><b>Date Range:</b> ' . date('d-M-Y', strtotime($from_date)) . ' to ' . date('d-M-Y', strtotime($to_date)) . '</p>';
        }
        
        echo '<table border="1">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>Sr. No</th>';
        echo '<th>PO Code</th>';
        echo '<th>PO Date</th>';
        echo '<th>Supplier</th>';
        echo '<th>Grand Total</th>';
        echo '<th>PO Status</th>';
        echo '<th>Item Code</th>';
        echo '<th>Item Description</th>';
        echo '<th>Quantity</th>';
        echo '<th>Price</th>';
        echo '<th>Total</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        // if (!empty($records)) {
        //     $sr_no = 1;
        //     foreach ($records as $row) {
        //         $po_code    = $row->po_code ?? '';
        //         $po_date    = !empty($row->po_date) ? date('d-M-Y', strtotime($row->po_date)) : '';
        //         $supplier   = $row->supplier_name ?? '';
        //         $grand_total = number_format((float)($row->grand_total ?? 0), 2, '.', '');
        //         $po_status_text = ($row->grn_status == 1) ? 'Closed' : 'Pending';

        //         // Parse individual products/items in this PO
        //         $itemsList = !empty($row->item_details) ? explode(';;', $row->item_details) : array();

        //         if (!empty($itemsList)) {
        //             $item_count = count($itemsList);
        //             $first_item = true;

        //             foreach ($itemsList as $itemStr) {
        //                 $itemData = explode('||', $itemStr);

        //                 $item_code = $itemData[0] ?? '';
        //                 $item_desc = $itemData[1] ?? '';
        //                 $quantity  = (float)($itemData[2] ?? 0);
        //                 $price     = (float)($itemData[3] ?? 0);
        //                 $total     = (float)($itemData[4] ?? 0);

        //                 echo '<tr>';
        //                 // Show PO master details on every item line or first line
        //                 echo '<td class="text-center">' . $sr_no . '</td>';
        //                 echo '<td><b>' . $po_code . '</b></td>';
        //                 echo '<td class="text-center">' . $po_date . '</td>';
        //                 echo '<td>' . $supplier . '</td>';
        //                 echo '<td class="text-right num">' . $grand_total . '</td>';
        //                 echo '<td class="text-center">' . $po_status_text . '</td>';

        //                 // Product level details
        //             echo '<td>' . htmlspecialchars($item_code) . '</td>';
        //                 echo '<td>' . $item_desc . '</td>';
        //                 echo '<td class="text-center">' . $quantity . '</td>';
        //                 echo '<td class="text-right num">' . number_format($price, 2) . '</td>';
        //                 echo '<td class="text-right num">' . number_format($total, 2) . '</td>';
        //                 echo '</tr>';
        //             }
        //         } else {
        //             // PO without item details
        //             echo '<tr>';
        //             echo '<td class="text-center">' . $sr_no . '</td>';
        //             echo '<td><b>' . $po_code . '</b></td>';
        //             echo '<td class="text-center">' . $po_date . '</td>';
        //             echo '<td>' . $supplier . '</td>';
        //             echo '<td class="text-right num">' . $grand_total . '</td>';
        //             echo '<td class="text-center">' . $po_status_text . '</td>';
        //             echo '<td colspan="6" class="text-center">No Product Details</td>';
        //             echo '</tr>';
        //         }

        //         $sr_no++;
        //     }
        // } else {
        //     echo '<tr><td colspan="12" class="text-center">No Records Found</td></tr>';
        // }

        if (!empty($records)) {

        $sr_no = 1;

        foreach ($records as $row) {

            $po_code      = $row->po_code ?? '';
            $po_date      = !empty($row->po_date)
                            ? date('d-M-Y', strtotime($row->po_date))
                            : '';

            $supplier     = $row->supplier_name ?? '';

            $grand_total  = number_format(
                (float)($row->grand_total ?? 0),
                2,
                '.',
                ''
            );

            $po_status_text = ($row->grn_status == 1)
                            ? 'Closed'
                            : 'Pending';

            $item_codes = array();
            $item_descs = array();
            $quantities = array();
            $prices     = array();
            $totals     = array();

            if (!empty($row->item_details)) {

                $itemsList = explode(';;', $row->item_details);

                foreach ($itemsList as $itemStr) {

                    $itemData = explode('||', $itemStr);

                    $item_codes[] = $itemData[0] ?? '';
                    $item_descs[] = $itemData[1] ?? '';
                    $quantities[] = $itemData[2] ?? 0;
                    $prices[]     = number_format(
                        (float)($itemData[3] ?? 0),
                        2
                    );
                    $totals[]     = number_format(
                        (float)($itemData[4] ?? 0),
                        2
                    );
                }
            }

            echo '<tr>';

            // One row for one PO
            echo '<td class="text-center">' . $sr_no++ . '</td>';

            echo '<td><b>' . htmlspecialchars($po_code) . '</b></td>';

            echo '<td class="text-center">' . $po_date . '</td>';

            echo '<td>' . htmlspecialchars($supplier) . '</td>';

            echo '<td class="text-right num">' . $grand_total . '</td>';

            echo '<td class="text-center">' . $po_status_text . '</td>';


            // echo '<td>' . implode('<br>', $item_codes) . '</td>';
            // echo '<td>' . implode('<br>', $item_descs) . '</td>';
            // echo '<td class="text-center">' . implode('<br>', $quantities) . '</td>';
            // echo '<td class="text-right">' . implode('<br>', $prices) . '</td>';
            // echo '<td class="text-right">' . implode('<br>', $totals) . '</td>';

            // Build aligned item rows
            $item_code_html = '';
            $item_desc_html = '';
            $quantity_html  = '';
            $price_html     = '';
            $total_html     = '';

            $item_count = count($item_codes);

            for ($i = 0; $i < $item_count; $i++) {

                $item_code_html .= '<div class="item-line">'
                                . htmlspecialchars($item_codes[$i])
                                . '</div>';

                $item_desc_html .= '<div class="item-line">'
                                . strip_tags($item_descs[$i])
                                . '</div>';

                $quantity_html .= '<div class="item-line text-center">'
                                . htmlspecialchars($quantities[$i])
                                . '</div>';

                $price_html .= '<div class="item-line text-right">'
                            . $prices[$i]
                            . '</div>';

                $total_html .= '<div class="item-line text-right">'
                            . $totals[$i]
                            . '</div>';
            }

            echo '<td>' . $item_code_html . '</td>';
            echo '<td>' . $item_desc_html . '</td>';
            echo '<td>' . $quantity_html . '</td>';
            echo '<td>' . $price_html . '</td>';
            echo '<td>' . $total_html . '</td>';

            echo '</tr>';
        }

        } else {

            echo '<tr>
                    <td colspan="11" class="text-center">
                        No Records Found
                    </td>
                </tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</body>';
        echo '</html>';
        exit();
    }

public function export_grn_report_excel()
{
    $records = $this->Reports_model->get_grn_report_records();
    $fileName = 'GRN_Report_' . date('Ymd_His') . '.xls';

    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$fileName\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
    echo '<style>
            th { background-color: #2A3F54; color: #FFFFFF; font-weight: bold; border: 1px solid #CCCCCC; text-align: center; }
            td { border: 1px solid #CCCCCC; vertical-align: top; }
            .text-center { text-align: center; }
            .text-right { text-align: right; }
          </style></head><body>';
    
    echo '<h3>Goods Received Note (GRN) Report</h3>';
    echo '<table border="1"><thead><tr>';
    echo '<th>Sr. No</th><th>GRN Code</th><th>GRN Date</th><th>Supplier</th><th>Grand Total</th><th>Created By</th>';
    echo '<th>Item Code</th><th>Item Description</th><th>Rec Qty</th><th>Price</th><th>Total</th>';
    echo '</tr></thead><tbody>';

    if (!empty($records)) {
        $sr_no = 1;
        foreach ($records as $row) {
            $itemsList = !empty($row->item_details) ? explode(';;', $row->item_details) : array();
            if (!empty($itemsList)) {
                foreach ($itemsList as $itemStr) {
                    $itemData = explode('||', $itemStr);
                    echo '<tr>';
                    echo '<td class="text-center">' . $sr_no . '</td>';
                    echo '<td><b>' . ($row->grn_code ?? '') . '</b></td>';
                    echo '<td class="text-center">' . date('d-M-Y', strtotime($row->grn_date)) . '</td>';
                    echo '<td>' . ($row->supplier_name ?? '') . '</td>';
                    echo '<td class="text-right">' . number_format((float)($row->grand_total ?? 0), 2) . '</td>';
                    echo '<td>' . ($row->grn_created_by ?? '') . '</td>';
                    echo '<td>' . ($itemData[0] ?? '') . '</td>';
                    echo '<td>' . ($itemData[1] ?? '') . '</td>';
                    echo '<td class="text-center">' . ($itemData[3] ?? 0) . '</td>';
                    echo '<td class="text-right">' . number_format((float)($itemData[4] ?? 0), 2) . '</td>';
                    echo '<td class="text-right">' . number_format((float)($itemData[5] ?? 0), 2) . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr>';
                echo '<td class="text-center">' . $sr_no . '</td>';
                echo '<td><b>' . ($row->grn_code ?? '') . '</b></td>';
                echo '<td class="text-center">' . date('d-M-Y', strtotime($row->grn_date)) . '</td>';
                echo '<td>' . ($row->supplier_name ?? '') . '</td>';
                echo '<td class="text-right">' . number_format((float)($row->grand_total ?? 0), 2) . '</td>';
                echo '<td>' . ($row->grn_created_by ?? '') . '</td>';
                echo '<td colspan="7" class="text-center">No Items Found</td>';
                echo '</tr>';
            }
            $sr_no++;
        }
    } else {
        echo '<tr><td colspan="13" class="text-center">No Records Found</td></tr>';
    }

    echo '</tbody></table></body></html>';
    exit();
}

}
?>