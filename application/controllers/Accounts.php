<?php

date_default_timezone_set('Asia/Kolkata');
use Dompdf\Dompdf;
use Dompdf\Options;
class Accounts extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->is_logged_in();
    $this->load->helper('account_helper');
    $this->load->model('Setup_model');
    //$logo=$this->Setup_model->get_company_logo();
    $logo = 1;
    $this->load->vars(array('logo' => $logo));
  }

//   function is_logged_in()
//   {
//     $is_logged_in = $this->session->userdata('is_logged_in');
//     if (!isset($is_logged_in) || $is_logged_in != true) {
//       echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
//       die();
//     }
//   }

 function is_logged_in()
  {
    $is_logged_in = $this->session->userdata('is_logged_in');
    if (!isset($is_logged_in) || $is_logged_in != true) {
      redirect('Login');
      die();
    }
  }

  function get_account_balance()
  {
    $this->load->model('Accounts_model');
    $account_id     = $this->input->post('account_id');
    $vdate          = date('Y-m-d', strtotime($this->input->post('today')));
    $res            = $this->Accounts_model->get_account_balance($account_id, $vdate);
    echo $res;
  }

  //////////////////////////////// Account group starts ////////////////////////////////

  function view_account_group_form()
  {
    $data['title'] = 'Account Group';
    $this->load->model('Accounts_model');
    $data['parent_records'] = $this->Accounts_model->get_account_group_parent();
    $data['section_records'] = $this->Accounts_model->get_account_section();
    $data['main_content'] = 'Accounts/account_group_addition.php';
    $this->load->view('includes/template', $data);
  }

  function account_group_list()
  {
    $this->load->model('Accounts_model');
    $data['title']            = 'Account Group';
    $data['account_records']  = $this->Accounts_model->get_account_group_list();
    $data['main_content']     = 'Accounts/list_account_group_addition.php';
    $this->load->view('includes/template', $data);
  }

  function add_account_group_records()
  {
    $data['title'] = 'Account Group';
    $this->load->model('Accounts_model');
    $flag = $this->Accounts_model->add_account_group_addition();
    if ($flag == 0) {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('Accounts/account_group_list');
    } else {
      $this->session->set_flashdata('error', 'Account Name Already Exist');
      redirect('Accounts/account_group_list');
    }
  }

  function edit_account_group_form()
  {
    $data['title'] = 'Account Group';
    $this->load->model('Accounts_model');
    $data['parent_records'] = $this->Accounts_model->get_account_group_parent();
    $data['section_records'] = $this->Accounts_model->get_account_section();
    $data['acc_grp_records'] = $this->Accounts_model->get_account_group_list_by_id();
    $data['main_content'] = 'Accounts/edit_account_group_addition.php';
    $this->load->view('includes/template', $data);
  }

  function update_account_grp_records()
  {
    $data['title'] = 'Account Group';
    $this->load->model('Accounts_model');
    $insert_id = $this->Accounts_model->update_account_group();
    if ($insert_id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('Accounts/account_group_list');
    } else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('Accounts/account_group_list');
    }
  }

  function delete_group()
  {
    $data['title'] = 'Account Group';
    $id = $this->input->post('post_id');
    $this->load->model('Accounts_model');
    $res = $this->Accounts_model->delete_group_record($id);
    echo $res;
  }

  //////////////////////////////// Account group end ////////////////////////////////

  ///////////////////////////// General Ledger Account starts ////////////////////////////

  function view_general_ledger_account_form()
  {
    $data['title'] = 'General Ledger Account';
    $this->load->model('Accounts_model');
    $data['account_records']   = $this->Accounts_model->get_account_group();
    $data['customer_records'] = $this->Accounts_model->get_customer_record();
    $data['supplier_records'] = $this->Accounts_model->get_supplier_record();
    $this->load->model('Company_model');
$data['branch_list']    = $this->Company_model->get_all_branches();
    //echo $this->db->last_query();exit();
    $data['main_content'] = 'Accounts/general_ledger_account.php';
    $this->load->view('includes/template', $data);
  }

  function edit_general_ledger_account_form()
  {
    $this->load->model('Accounts_model');
    //	$data['opening_balance'] = $this->Accounts_model->get_opening_balance_by_id();
    $data['title']              = 'General Ledger Account';
    $data['account_records']    = $this->Accounts_model->get_account_group();
    $this->load->model('Company_model');
    $data['branch_list']    = $this->Company_model->get_all_branches();
    $data['gen_ledger_records'] = $this->Accounts_model->get_general_ledger_list_by_id();
    $data['main_content']       = 'Accounts/general_ledger_account_edit.php';
    $this->load->view('includes/template', $data);
  }

  function list_general_ledger_account_form()
  {
    $this->load->model('Accounts_model');
    $data['title']          = 'General Ledger Account';
    $data['ledger_records'] = $this->Accounts_model->get_general_ledger_list();
    $data['main_content']   = 'Accounts/general_ledger_account_list.php';
    $this->load->view('includes/template', $data);
  }

  public function add_general_ledger_records()
    {
        $data['title'] = 'General Ledger Account';
        $insert_id = $this->Accounts_model->add_general_leadger();
        if ($insert_id) {
            $this->session->set_flashdata('success', 'General Ledger Account successfully created.');
        } else {
            $this->session->set_flashdata('error', 'Failed to create account. Account name may already exist.');
        }
        redirect('Accounts/list_general_ledger_account_form');
    }
  function update_general_ledger_records()
  {
    $data['title'] = 'General Ledger Account';
    $this->load->model('Accounts_model');

    // Opening balances sit before the first year; once a year is closed they are part of closed figures
    $old = $this->db->select('opening_balance, opening_bal_type')
                    ->get_where('general_ledger', ['account_id' => (int) $this->input->post('account_id')])->row();
    if ($old && closed_year_exists()) {
        $new_bal  = round((float) ($this->input->post('opening_bal') ?: 0), 2);
        $new_type = (string) $this->input->post('dr_cr_type');
        $changed  = abs($new_bal - round((float) $old->opening_balance, 2)) >= 0.01
                 || ($new_bal != 0 && strcasecmp($new_type, (string) $old->opening_bal_type) !== 0);
        if ($changed) {
            $this->session->set_flashdata('error', 'The opening balance can not be changed because a financial year is closed. Re-open the closed year(s) first, or post a journal in the open year.');
            redirect('Accounts/list_general_ledger_account_form');
            return;
        }
    }

    $insert_id = $this->Accounts_model->update_general_ledger();
    if ($insert_id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('Accounts/list_general_ledger_account_form');
    } else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('Accounts/list_general_ledger_account_form');
    }
  }

  function delete_ledger_record()
  {
    $data['title'] = 'General Ledger Account';
    $id = (int) $this->input->post('account_id');
    $this->load->model('Accounts_model');

    // a ledger with postings can not be deleted: its vouchers would lose their account
    $used = $this->db->where('account_id', $id)->count_all_results('voucher_transaction');
    if ($used > 0) {
        echo json_encode('This ledger has ' . $used . ' voucher line(s) and can not be deleted.');
        return;
    }
    $gl = $this->db->select('opening_balance')->get_where('general_ledger', ['account_id' => $id])->row();
    if ($gl && abs((float) $gl->opening_balance) >= 0.01 && closed_year_exists()) {
        echo json_encode('This ledger has an opening balance that is part of a closed financial year and can not be deleted.');
        return;
    }

    $res = $this->Accounts_model->delete_ledger($id);
    echo $res;
  }
public function check_account_name_exist() 
{
    $ac_name = trim($this->input->post('ac_name'));

    if (!empty($ac_name)) {
        $this->db->where('TRIM(LOWER(account_name))', strtolower($ac_name));
        $this->db->where('isdeleteable !=', 'deleted'); 
        $query = $this->db->get('general_ledger');

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['exists' => $query->num_rows() > 0, 'count' => $query->num_rows()]));
    }

    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['exists' => false, 'count' => 0]));
}
public function ajax_get_account_group_id()
{
    $account_id = $this->input->post('account_id');
    
    $this->db->select('group_no');
    $this->db->where('account_id', $account_id);
    $row = $this->db->get('account_master')->row();

    $this->output
         ->set_content_type('application/json')
         ->set_output(json_encode(array(
             'group_no' => $row ? $row->group_no : ''
         )));
}
  public function ajax_get_ledger_group()
{
    // Capture post data safely
    $account_id = $this->input->post('account_id');
    $data['type'] = $this->input->post('type');

    $this->load->model('Accounts_model');

    // Only query database if an account/group ID is selected
    if (!empty($account_id)) {
        $records = $this->Accounts_model->get_general_ledger_by_group_id($account_id);
        $data['ledger_records'] = (!empty($records)) ? $records : array();
    } else {
        $data['ledger_records'] = array();
    }

    // Load your view snippet
    $this->load->view('ajax/select_account_ledger', $data);
}
  /////////////////////// contra_entry_add start  //////////////////////
  public function add_contra_entry()
{
    $data['title'] = "Add Contra Entry";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] = $this->Accounts_model->get_all_general_ledger_accounts();
    $data['credit_records']        = $this->Accounts_model->get_all_general_ledger_accounts();
    
    $this->load->model('Company_model');
    $data['branch_list'] = $this->Company_model->get_all_branches();
    
    $this->load->model('Users_model');
    $data['account_records']  = $this->Accounts_model->get_account_group();
    $data['customer_records'] = $this->Accounts_model->get_customer_record();
    $data['supplier_records'] = $this->Users_model->get_supplier_list();

    // --- Added Cost Centers & Currencies ---
    $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();
    
    $this->load->model('Currency_model');
    $data['currency_list'] = $this->Currency_model->get_all_currency_list();

    $data['main_content'] = 'Accounts/contra_entry_add.php';
    $this->load->view('includes/template', $data);
}
 public function add_contra_entry_details()
{
    $this->load->model('Accounts_model');
    $this->load->helper('account');

    $vdate     = $this->input->post('v_date');
    $branch_id = $this->input->post('branch_id');

    // 1. Financial Year Lock Check
    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/add_contra_entry');
        return;
    }

    // foreign currency: AED = FC x rate on every line, whatever the browser calculated
    $this->load->model('Voucher_post_model');
    if (($fx_err = $this->Voucher_post_model->normalise_fx_post()) !== '') {
        $this->session->set_flashdata('error', $fx_err);
        redirect('accounts/add_contra_entry');
        return;
    }

    // 2. Debit vs Credit Total Validation
    $dr_amounts = $this->input->post('dr_amount') ?: [];
    $cr_amounts = $this->input->post('cr_amount') ?: [];
    
    $total_dr = array_sum(array_map('floatval', $dr_amounts));
    $total_cr = array_sum(array_map('floatval', $cr_amounts));

    if (abs($total_dr - $total_cr) > 0.001 || $total_dr <= 0) {
        $this->session->set_flashdata('error', 'Total Debit and Credit amounts must match and be greater than zero.');
        redirect('accounts/add_contra_entry');
        return;
    }

    // 3. Prepare Payload
    $save_data = [
        'vdate'           => $vdate,
        'vtime'           => $this->input->post('vtime') ?: date('H:i:s'),
        'branch_id'       => $branch_id,
        'currency_id'     => $this->input->post('currency_id'),
        'exchange_rate'   => $this->input->post('exchange_rate') ?: 1,
        'narration'       => $this->input->post('narration'),
        'user_id'         => $this->session->userdata('user_id'),
        'debtors'         => $this->input->post('debtor') ?: [],
        'creditors'       => $this->input->post('creditor') ?: [],
        'dr_amounts'      => $dr_amounts,
        'cr_amounts'      => $cr_amounts,
        'dr_fc_amounts'   => $this->input->post('dr_fc_amount') ?: [],
        'cr_fc_amounts'   => $this->input->post('cr_fc_amount') ?: [],
        'dr_cost_centers' => $this->input->post('dr_cost_center') ?: [],
        'cr_cost_centers' => $this->input->post('cr_cost_center') ?: []
    ];

    // 4. Delegate DB Insertion to Model
    $AccountCode = $this->Accounts_model->save_contra_entry($save_data);

    if (!$AccountCode) {
        $this->session->set_flashdata('error', 'Failed to save voucher transaction.');
        redirect('accounts/add_contra_entry');
        return;
    }

    // Set success notification and redirect to the list page
    $this->session->set_flashdata('success', 'Contra Entry (' . $AccountCode . ') added successfully.');
    redirect('accounts/list_contra_entry');
}
public function edit_contra_entry()
{
    // Retrieve voucher code directly from URL parameter (?code=PVF/N/26/00002)
    $voucher_code = $this->input->get('code');

    if (empty($voucher_code)) {
        redirect('accounts/list_contra_entry');
        return;
    }

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
    $this->load->model('Currency_model');

    $data['title']        = "Edit Contra Entry";
    $data['voucher_code'] = $voucher_code;

    // Retrieve master voucher and split debit/credit rows
    $data['master_info']  = $this->Accounts_model->get_voucher_master($voucher_code);
    $data['dr_records']   = $this->Accounts_model->get_voucher_items($voucher_code, 'Dr');
    $data['cr_records']   = $this->Accounts_model->get_voucher_items($voucher_code, 'Cr');

    if (empty($data['master_info'])) {
        $this->session->set_flashdata('error', 'Voucher entry not found.');
        redirect('accounts/list_contra_entry');
        return;
    }

    // Reference data loading
    $data['sundry_detors_records'] = $this->Accounts_model->get_all_general_ledger_accounts();
    $data['credit_records']        = $this->Accounts_model->get_all_general_ledger_accounts();
    $data['branch_list']           = $this->Company_model->get_all_branches();
    $data['cost_centers']          = $this->Accounts_model->get_all_active_cs();
    $data['currency_list']          = $this->Currency_model->get_all_currency_list();

    $data['main_content'] = 'Accounts/contra_entry_edit.php';
    $this->load->view('includes/template', $data);
}

// Handle Form Update Submission
public function update_contra_entry_details()
{
    $this->load->model('Accounts_model');
    $this->load->helper('account');

    $voucher_code = $this->input->post('voucher_code');
    $vdate        = $this->input->post('v_date');
    $branch_id    = $this->input->post('branch_id');

    // 1. Financial Year Lock Check
    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id, $voucher_code)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('Accounts/edit_contra_entry/' . urlencode($voucher_code));
        return;
    }

    // foreign currency: AED = FC x rate on every line, whatever the browser calculated
    $this->load->model('Voucher_post_model');
    if (($fx_err = $this->Voucher_post_model->normalise_fx_post()) !== '') {
        $this->session->set_flashdata('error', $fx_err);
        redirect('Accounts/edit_contra_entry/' . urlencode($voucher_code));
        return;
    }

    // 2. Debit vs Credit Total Validation
    $dr_amounts = $this->input->post('dr_amount') ?: [];
    $cr_amounts = $this->input->post('cr_amount') ?: [];
    
    $total_dr = array_sum(array_map('floatval', $dr_amounts));
    $total_cr = array_sum(array_map('floatval', $cr_amounts));

    if (abs($total_dr - $total_cr) > 0.001 || $total_dr <= 0) {
        $this->session->set_flashdata('error', 'Total Debit and Credit amounts must match and be greater than zero.');
        redirect('Accounts/edit_contra_entry/' . urlencode($voucher_code));
        return;
    }

    // 3. Construct Payload
    $update_data = [
        'voucher_code'    => $voucher_code,
        'vdate'           => $vdate,
        'vtime'           => $this->input->post('vtime') ?: date('H:i:s'),
        'branch_id'       => $branch_id,
        'currency_id'     => $this->input->post('currency_id'),
        'exchange_rate'   => $this->input->post('exchange_rate') ?: 1,
        'narration'       => $this->input->post('narration'),
        'user_id'         => $this->session->userdata('user_id'),
        'debtors'         => $this->input->post('debtor') ?: [],
        'creditors'       => $this->input->post('creditor') ?: [],
        'dr_amounts'      => $dr_amounts,
        'cr_amounts'      => $cr_amounts,
        'dr_fc_amounts'   => $this->input->post('dr_fc_amount') ?: [],
        'cr_fc_amounts'   => $this->input->post('cr_fc_amount') ?: [],
        'dr_cost_centers' => $this->input->post('dr_cost_center') ?: [],
        'cr_cost_centers' => $this->input->post('cr_cost_center') ?: []
    ];

    // 4. Update Database
    $status = $this->Accounts_model->update_contra_entry($update_data);

    if (!$status) {
        $this->session->set_flashdata('error', 'Failed to update voucher transaction.');
        redirect('Accounts/edit_contra_entry/' . urlencode($voucher_code));
        return;
    }

    $this->session->set_flashdata('success', 'Contra Entry (' . $voucher_code . ') updated successfully.');
    redirect('Accounts/list_contra_entry');
}
  function list_contra_entry()
  { //in use
    $data['title'] = "Contra Entry List";
    if ($this->input->post('from')) {
      $data['from'] = $this->input->post('from');
      $data['to'] = $this->input->post('to');
    } else {
      $data['from'] = date('Y-m-d');
      $data['to'] = date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['records'] = $this->Accounts_model->get_contra_entry_records($data['from'], $data['to']);
    $data['main_content'] = 'Accounts/contra_entry_list.php';
    $this->load->view('includes/template', $data);
  }
  /////////////////////////////////////////////////////////

  /////////////////////// journal start  //////////////////////
  function journal()
  { //in use
    $data['title'] = "Add Journal Entry";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] = $this->Accounts_model->get_general_ledger_accounts('Expense', '');
    $data['credit_records'] = $this->Accounts_model->get_general_ledger_accounts('Liabilities', '');
   $this->load->model('Company_model');
   $data['branch_list']    = $this->Company_model->get_all_branches();
    $this->load->model('Users_model');
    $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();

    $data['account_records']   = $this->Accounts_model->get_account_group();
    $data['customer_records'] = $this->Accounts_model->get_customer_record();
     $data['supplier_records']  = $this->Users_model->get_supplier_list();
     $this->load->model('Currency_model');
    $data['currency_list']     = $this->Currency_model->get_all_currency_list();

   
    $data['main_content'] = 'Accounts/journal_add.php';
    $this->load->view('includes/template', $data);
  }

  function add_journal_details()
  { //in use
    $data['title'] = "Journal";
    $this->load->helper('account');
    $voucher_date = date('Y-m-d', strtotime($this->input->post('v_date')));
    $branch_id    = $this->input->post('branch_id');

    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/journal');
        return;
    }

    // foreign currency: AED = FC x rate on every line, whatever the browser calculated
    $this->load->model('Voucher_post_model');
    if (($fx_err = $this->Voucher_post_model->normalise_fx_post()) !== '') {
        $this->session->set_flashdata('error', $fx_err);
        redirect('accounts/journal');
        return;
    }
    $this->load->model('Accounts_model');
    $id = $this->Accounts_model->add_journal();
    if ($id != '')
      $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_journal_list');
  }

  function view_journal_list()
  { //in use
    $data['title'] = "Journal List";
    if ($this->input->post('from')) {
      $data['from'] = $this->input->post('from');
      $data['to'] = $this->input->post('to');
    } else {
      $data['from'] = date('Y-m-d');
      $data['to'] = date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['records'] = $this->Accounts_model->get_journal_records($data['from'], $data['to']);
    $data['main_content'] = 'Accounts/journal_list.php';
    $this->load->view('includes/template', $data);
  }

  // Controller: Accounts.php

 function edit_journal($voucher_code = '')
{
    // Decode voucher_code if passed with slashes (e.g., PVF-J-26-00001)
    $voucher_code = base64_decode(rawurldecode($voucher_code));

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
    $this->load->model('Users_model');
    $this->load->model('Currency_model');

    $data['title'] = "Edit Journal Entry";
    
    // Master data dropdowns
    $data['sundry_detors_records'] = $this->Accounts_model->get_general_ledger_accounts('Expense', '');
    $data['credit_records']        = $this->Accounts_model->get_general_ledger_accounts('Liabilities', '');
    $data['branch_list']           = $this->Company_model->get_all_branches();
    $data['cost_centers']          = $this->Accounts_model->get_all_active_cs();
    $data['account_records']       = $this->Accounts_model->get_account_group();
    $data['customer_records']      = $this->Accounts_model->get_customer_record();
    $data['supplier_records']      = $this->Users_model->get_supplier_list();
    $data['currency_list']         = $this->Currency_model->get_all_currency_list();

    // Fetch existing voucher entries
    $data['voucher_details'] = $this->Accounts_model->get_voucher_by_code($voucher_code);

    if (empty($data['voucher_details'])) {
        $this->session->set_flashdata('error', 'Journal Voucher not found.');
        redirect('accounts/view_journal_list');
        return;
    }

    $data['voucher_code']  = $voucher_code;
    $data['main_content']  = 'Accounts/journal_edit.php';
    $this->load->view('includes/template', $data);
}

public function update_journal()
{
    $this->load->model('Accounts_model');
    $this->load->helper('account');

    $voucher_code = $this->input->post('voucher_code');
    $vdate        = $this->input->post('v_date');
    $branch_id    = $this->input->post('branch_id');

    // 1. Guardrail: Check Financial Year Lock
    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id, $voucher_code)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/edit_journal/' . urlencode($voucher_code));
        return;
    }

    // foreign currency: AED = FC x rate on every line, whatever the browser calculated
    $this->load->model('Voucher_post_model');
    if (($fx_err = $this->Voucher_post_model->normalise_fx_post()) !== '') {
        $this->session->set_flashdata('error', $fx_err);
        redirect('accounts/edit_journal/' . urlencode($voucher_code));
        return;
    }

    // 2. Guardrail: Enforce Debit == Credit Server-Side
    $dr_amounts = $this->input->post('dr_amount') ?: [];
    $cr_amounts = $this->input->post('cr_amount') ?: [];

    $total_dr = array_sum(array_map('floatval', $dr_amounts));
    $total_cr = array_sum(array_map('floatval', $cr_amounts));

    if (abs($total_dr - $total_cr) > 0.001 || $total_dr <= 0) {
        $this->session->set_flashdata('error', 'Total Debit and Credit amounts must match and be greater than zero.');
        redirect('accounts/edit_journal/' . urlencode($voucher_code));
        return;
    }

    // 3. Process Update via Model
    $updated = $this->Accounts_model->update_journal_voucher($voucher_code);

    if ($updated) {
        $this->session->set_flashdata('success', 'Journal Voucher updated successfully.');
    } else {
        $this->session->set_flashdata('error', 'Failed to update Journal Voucher.');
    }

    redirect('accounts/view_journal_list');
}
  /////////////////////////////////////////////////////////


  /////////////////////////////////// Debit Note Start////////////////////////////////////////
  /* =====================================================================
   * Credit notes (customers) and debit notes (suppliers) - see Notes_model.
   * Both can be raised against a return, against the original invoice / GRN, or on their own.
   * ===================================================================== */

  private function _note_form($kind, $note_id = 0)
  {
    $this->load->model('Notes_model');
    $this->load->model('Company_model');
    $this->load->model('Currency_model');
    $this->load->model('Accounts_model');
    $this->load->model('Voucher_post_model');

    $note = null;
    if ($note_id > 0) {
      $note = $this->Notes_model->get_note($kind, $note_id);
      if (!$note) {
        $this->session->set_flashdata('error', ($kind === 'D' ? 'Debit' : 'Credit') . ' note not found.');
        redirect($kind === 'D' ? 'Accounts/view_debit_note_list' : 'Accounts/view_credit_note_list');
        return;
      }
    }
    $ret_col = $kind === 'D' ? 'purchase_return_id' : 'sales_return_id';

    $data['title']        = ($note ? 'Edit ' : '') . ($kind === 'D' ? 'Debit Note' : 'Credit Note');
    $data['kind']         = $kind;
    $data['note']         = $note;
    $data['returns']      = $this->Notes_model->get_open_returns($kind, $note ? (int) $note->$ret_col : 0);
    $data['documents']    = $this->Notes_model->get_documents($kind);
    $data['parties']      = $this->Notes_model->get_party_ledgers($kind);
    $data['accounts']     = $this->db->select('account_id, account_name')->order_by('account_name')->get('general_ledger')->result();
    $data['branch_list']  = $this->Company_model->get_all_branches();
    $data['currency_list']= $this->Currency_model->get_all_currency_list();
    $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();
    $data['base_currency_id'] = $this->Voucher_post_model->base_currency_id();
    $data['vat_rate']     = $this->Voucher_post_model->vat_rate(date('Y-m-d'));
    $data['main_content'] = 'Accounts/note_form';
    $this->load->view('includes/template', $data);
  }

  private function _note_save($kind)
  {
    $this->load->model('Notes_model');
    $note_id = (int) $this->input->post('note_id');
    $res = $this->Notes_model->save($kind, $this->input->post(), $note_id);
    $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['msg']);
    if ($res['ok']) {
      redirect($kind === 'D' ? 'Accounts/view_debit_note_list' : 'Accounts/view_credit_note_list');
    } elseif ($note_id > 0) {
      redirect(($kind === 'D' ? 'Accounts/edit_debit_note/' : 'Accounts/edit_credit_note/') . $note_id);
    } else {
      redirect($kind === 'D' ? 'Accounts/add_debit_note' : 'Accounts/credit_note');
    }
  }

  // AJAX: items + party + currency for a return or document. ?kind=C|D&return_id=&doc_id=&note_id=
  public function note_source()
  {
    $this->load->model('Notes_model');
    $kind      = $this->input->get('kind') === 'D' ? 'D' : 'C';
    $return_id = (int) $this->input->get('return_id');
    $doc_id    = (int) $this->input->get('doc_id');
    $note_id   = (int) $this->input->get('note_id');

    $src = ($return_id > 0 || $doc_id > 0) ? $this->Notes_model->get_source($kind, $return_id, $return_id > 0 ? 0 : $doc_id) : null;
    $items = $src ? $this->Notes_model->get_items($kind, $return_id, $return_id > 0 ? 0 : $src->doc_id, $note_id) : array();
    $this->output->set_content_type('application/json')->set_output(json_encode(array(
      'ok'     => (bool) $src || ($return_id <= 0 && $doc_id <= 0),
      'source' => $src,
      'items'  => $items,
    )));
  }

  /////////////////////////////////// Debit Note ////////////////////////////////////////
  function add_debit_note()           { $this->_note_form('D'); }
  function add_debit_note_details()   { $this->_note_save('D'); }
  function edit_debit_note($id = 0)   { $this->_note_form('D', (int) ($id ?: $this->input->get('id'))); }
  function update_debit_note()        { $this->_note_save('D'); }

  // kept for old links: items of a purchase return
  public function get_grn_return_items()
  {
    $this->load->model('Notes_model');
    $this->output->set_content_type('application/json')->set_output(json_encode(
      $this->Notes_model->get_items('D', (int) $this->input->post('grn_id'), 0)));
  }

  function view_debit_note_list()
  { //in use
    $data['title'] = "Debit Note";
    if ($this->input->post('from')) {
      $data['from'] = $this->input->post('from');
      $data['to'] = $this->input->post('to');
    } else {
      $data['from'] = date('Y-m-d');
      $data['to'] = date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['debit_note'] = $this->Accounts_model->get_debit_note_records($data['from'], $data['to']);
    $data['main_content'] = 'Accounts/debit_note_list';
    $this->load->view('includes/template', $data);
  }

  /////////////////////////////////// Credit Note ////////////////////////////////////////
  function credit_note()              { $this->_note_form('C'); }
  public function add_credit_note()   { $this->_note_save('C'); }
  public function edit_credit_note($credit_note_id = NULL) { $this->_note_form('C', (int) $credit_note_id); }
  function update_credit_note()       { $this->_note_save('C'); }

  function view_credit_note_list()
  { //in use
    $data['title'] = "Credit Note";
    if ($this->input->post('from')) {
      $data['from'] = $this->input->post('from');
      $data['to'] = $this->input->post('to');
    } else {
      $data['from'] = date('Y-m-d');
      $data['to'] = date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['credit_note'] = $this->Accounts_model->get_credit_note_records($data['from'], $data['to']);
    $data['main_content'] = 'Accounts/credit_note_list';
    $this->load->view('includes/template', $data);
  }

  public function add_receipt($draft_id = NULL)
{
    $data['title'] = "Receipt Entry";

    // Check if an existing draft is being loaded for editing
    if (!empty($draft_id)) {
        $draft = $this->db->get_where('receipt_drafts', [
            'draft_id' => $draft_id,
            'status'   => 'DRAFT'
        ])->row();

        if ($draft) {
            $data['draft']               = $draft;
            $data['debit_accounts']      = json_decode($draft->debit_accounts_json, true);
            $data['invoice_settlements'] = json_decode($draft->invoice_settlements_json, true);
        } else {
            $this->session->set_flashdata('error', 'Draft not found or already posted.');
            redirect('accounts/view_receipt_list');
            return;
        }
    }

    $data['ledger_id']   = $this->input->post('occupier_id');
    $data['opening_bal'] = '';

    $this->load->model('Sales_model');
    $data['records'] = $this->Sales_model->get_tax_invoice_list();

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
    $this->load->model('Users_model');
    $this->load->model('Currency_model');
    $this->load->model('Hr_model');

    $data['account_records']       = $this->Accounts_model->get_account_group();
    $data['customer_records']      = $this->Accounts_model->get_customer_record();
    $data['supplier_records']      = $this->Users_model->get_supplier_list();
    $data['sundry_detors_records'] = $this->Accounts_model->get_general_ledger_accounts('2', '4');
    $data['receipt_Creditors']     = $this->Accounts_model->get_general_ledger_accounts('1', '3');
    $data['currency_list']         = $this->Currency_model->get_all_currency_list();
    $data['employees']             = $this->Hr_model->get_employee_list();
    $data['branch_list']            = $this->Company_model->get_all_branches();
     $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();

    $data['main_content'] = 'Accounts/receipt_add.php';
    $this->load->view('includes/template', $data);
}
// 1. Save or Update Draft
public function save_receipt_draft() {
    $draft_id = $this->input->post('draft_id');
    
    // Package row debit items
    $creditors = $this->input->post('creditor');
    $cr_amounts = $this->input->post('cr_amount');
    $debit_entries = [];
    if(!empty($creditors)) {
        foreach($creditors as $idx => $acc_id) {
            $debit_entries[] = [
                'account_id' => $acc_id,
                'amount'     => $cr_amounts[$idx] ?? 0
            ];
        }
    }

    // Package invoice settlements
    $invoice_amounts = $this->input->post('dr_amount'); // array[invoice_id] = amount
    $invoice_settlements = [];
    if(!empty($invoice_amounts)) {
        foreach($invoice_amounts as $inv_id => $amt) {
            if($amt > 0) {
                $invoice_settlements[] = [
                    'invoice_id' => $inv_id,
                    'amount'     => $amt
                ];
            }
        }
    }

    $data = [
        'user_id'                  => $this->session->userdata('user_id'),
        'branch_id'                => $this->input->post('branch_id'),
        'debtor_account_id'        => $this->input->post('debtor'),
        'voucher_date'             => date('Y-m-d', strtotime($this->input->post('v_date'))),
        'currency_id'              => $this->input->post('currency_id'),
        'exchange_rate'            => $this->input->post('exchange_rate'),
        'transaction_type'         => $this->input->post('transaction_type'),
        'transaction_no'           => $this->input->post('transaction_no'),
        'instrument_date'          => date('Y-m-d', strtotime($this->input->post('instrument_bank_date'))),
        'narration'                 => $this->input->post('narration'),
        'debit_total'              => $this->input->post('debit_total'),
        'credit_total'             => $this->input->post('credit_total'),
        'debit_accounts_json'      => json_encode($debit_entries),
        'invoice_settlements_json' => json_encode($invoice_settlements),
        'status'                   => 'DRAFT'
    ];

    if (!empty($draft_id)) {
        $this->db->where('draft_id', $draft_id)->update('receipt_drafts', $data);
    } else {
        $this->db->insert('receipt_drafts', $data);
        $draft_id = $this->db->insert_id();
    }

    echo json_encode(['status' => 'success', 'draft_id' => $draft_id]);
}
public function edit_receipt($encoded_voucher_code = '') 
{
    $data['title'] = "Edit Receipt Voucher";

    // Decode URL-Safe Base64
    $base64_string = strtr($encoded_voucher_code, '-_', '+/');
    $voucher_code  = base64_decode($base64_string);

    if (empty($voucher_code)) {
        show_404();
    }

    // Fetch Master Header Details
    $master = $this->db->get_where('receipt_master', array('voucher_code' => $voucher_code))->row();

    if (!$master) {
        show_404();
    }

    // Fetch Credit Transactions (Settled Invoices)
    $credit_entries = $this->db->get_where('voucher_transaction', array(
        'voucher_code' => $voucher_code,
        'drcr_type'    => 'Cr'
    ))->result();

    // Fetch Debit Transactions (Cash/Bank Accounts Deposited To)
    $debit_entries = $this->db->get_where('voucher_transaction', array(
        'voucher_code' => $voucher_code,
        'drcr_type'    => 'Dr'
    ))->result();

    // Load Master Dropdown Data
    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
    $this->load->model('Users_model');
    $this->load->model('Currency_model');
    $this->load->model('Hr_model');

    $data['master']                = $master;
    $data['credit_entries']        = $credit_entries;
    $data['debit_entries']         = $debit_entries;
    $data['account_records']       = $this->Accounts_model->get_account_group();
    $data['customer_records']      = $this->Accounts_model->get_customer_record();
    $data['supplier_records']      = $this->Users_model->get_supplier_list();
    $data['sundry_detors_records'] = $this->Accounts_model->get_general_ledger_accounts('2', '4');
    $data['receipt_Creditors']     = $this->Accounts_model->get_general_ledger_accounts('1', '3');
    $data['currency_list']         = $this->Currency_model->get_all_currency_list();
    $data['employees']             = $this->Hr_model->get_employee_list();
    $data['branch_list']            = $this->Company_model->get_all_branches();

    $data['main_content'] = 'Accounts/receipt_edit.php';
    $this->load->view('includes/template', $data);
}
// 2. Process Voucher Update Action
public function update_receipt()
{
    $this->load->model('Accounts_model');
    $voucher_code = $this->input->post('voucher_code');

    if (empty($voucher_code)) {
        redirect('accounts/receipt_list');
    }

    // Financial year lock: the new date and the receipt's current date must both be in an open year
    if (($period_err = voucher_period_error($this->input->post('v_date'), $this->input->post('branch_id'), $voucher_code, 'R')) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/edit_receipt/' . strtr(base64_encode($voucher_code), '+/', '-_'));
        return;
    }

    // Wrap operations inside a Database Transaction
    $this->db->trans_start();

    // Read & Format Date Inputs
    $raw_v_date = $this->input->post('v_date');
    if (!empty($raw_v_date)) {
        $date = DateTime::createFromFormat('d-m-Y', $raw_v_date) 
             ?: DateTime::createFromFormat('Y-m-d', $raw_v_date) 
             ?: DateTime::createFromFormat('d/m/Y', $raw_v_date);
        $voucher_date = $date ? $date->format('Y-m-d') : date('Y-m-d');
    } else {
        $voucher_date = date('Y-m-d');
    }

    $vtime             = $this->input->post('vtime') ?: date('H:i:s');
    $voucher_datetime  = $voucher_date . ' ' . date('H:i:s', strtotime($vtime));
    $cust_id           = $this->input->post('customer_id');
    $debtor_account_id = $this->input->post('debtor'); 
    $narration         = $this->input->post('narration');
    $transaction_type  = $this->input->post('transaction_type');
    $transaction_no    = $this->input->post('transaction_no');
    $bank_name         = $this->input->post('bank_name');
    $instrument_date   = $this->input->post('instrument_bank_date');
    $user_id           = $this->session->userdata('user_id');
    $branch_id         = $this->input->post('branch_id');
    $prepared_by       = $this->input->post('employee_prepared');
    $approved_by       = $this->input->post('employee_approved');

    if (is_array($cust_id)) {
        $cust_id = reset($cust_id);
    }
    if (empty($cust_id) && !empty($debtor_account_id)) {
        $account_info = $this->db->select('customer_id')->get_where('general_ledger', ['account_id' => $debtor_account_id])->row();
        if ($account_info) { $cust_id = $account_info->customer_id; }
    }
    $cust_id = !empty($cust_id) ? $cust_id : NULL;

    $currency_id   = $this->input->post('currency_id');
    $exchange_rate = (float)$this->input->post('exchange_rate');
    if ($exchange_rate <= 0) { $exchange_rate = 1.0000; }

    // Read Array Inputs
    $debit_account_ids  = $this->input->post('creditor');
    $debit_cost_centers = $this->input->post('cr_cost_center');
    $cr_amounts         = $this->input->post('cr_amount');

    $invoiceIDs    = $this->input->post('invoiceID');
    $dr_amounts    = $this->input->post('dr_amount');
    $invoice_codes = $this->input->post('invoice_code');

    // Remove existing ledger transactions for this voucher code
    $this->db->where('voucher_code', $voucher_code);
    $this->db->delete('voucher_transaction');

    $total_receipt_fc   = 0;
    $total_receipt_base = 0;

    // A. Re-insert Credit Ledger Lines (Settled Invoices)
    if (!empty($invoiceIDs) && is_array($invoiceIDs)) {
        foreach ($invoiceIDs as $inv_id) {
            $fc_amount    = isset($dr_amounts[$inv_id]) ? (float)$dr_amounts[$inv_id] : 0;
            $inv_code_val = isset($invoice_codes[$inv_id]) ? $invoice_codes[$inv_id] : '';

            if ($fc_amount > 0) {
                $base_amount         = round($fc_amount * $exchange_rate, 2);   // AED to the fil
                $total_receipt_fc   += $fc_amount;
                $total_receipt_base += $base_amount;

                $this->db->insert('voucher_transaction', [
                    'voucher_code'    => $voucher_code,
                    'voucher_date'    => $voucher_datetime,
                    'voucher_type'    => 'R',
                    'customer_id'     => $cust_id,
                    'account_id'      => $debtor_account_id,
                    'trans_id'        => $inv_id,
                    'amount'          => $base_amount,
                    'fc_amount'       => $fc_amount,
                    'currency_id'     => $currency_id,
                    'exchange_rate'   => $exchange_rate,
                    'drcr_type'       => 'Cr',
                    'narration'       => $narration,
                    'trans_type'      => 'R',
                    'recordCreatedBy' => $user_id,
                    'branch_id'       => $branch_id
                ]);
            }
        }
    }

    // B. Re-insert Debit Ledger Lines (Cash/Bank Accounts)
    if (!empty($debit_account_ids) && is_array($debit_account_ids)) {
        foreach ($debit_account_ids as $key => $deb_acc_id) {
            $debit_fc        = isset($cr_amounts[$key]) ? (float)$cr_amounts[$key] : 0;
            $row_cost_center = !empty($debit_cost_centers[$key]) ? $debit_cost_centers[$key] : NULL;

            if ($debit_fc > 0 && !empty($deb_acc_id)) {
                $debit_base = round($debit_fc * $exchange_rate, 2);   // AED to the fil

                $this->db->insert('voucher_transaction', [
                    'voucher_code'    => $voucher_code,
                    'voucher_date'    => $voucher_datetime,
                    'voucher_type'    => 'R',
                    'customer_id'     => $cust_id,
                    'account_id'      => $deb_acc_id,
                    'cost_center_id'  => $row_cost_center,
                    'amount'          => $debit_base,
                    'fc_amount'       => $debit_fc,
                    'currency_id'     => $currency_id,
                    'exchange_rate'   => $exchange_rate,
                    'drcr_type'       => 'Dr',
                    'narration'       => $narration,
                    'trans_type'      => 'R',
                    'recordCreatedBy' => $user_id,
                    'branch_id'       => $branch_id
                ]);
            }
        }
    }

    // C. Update Receipt Master Record
    $primary_debit_account = is_array($debit_account_ids) ? reset($debit_account_ids) : $debit_account_ids;

    $header_data = [
        'voucher_date'         => $voucher_datetime,
        'customer_id'          => $cust_id,
        'amount'               => $total_receipt_base,
        'fc_amount'            => $total_receipt_fc,
        'currency_id'          => $currency_id,
        'exchange_rate'        => $exchange_rate,
        'credit_account_id'    => $primary_debit_account,
        'transaction_type'     => $transaction_type,
        'transaction_no'       => $transaction_no,
        'bank_name'            => $bank_name,
        'instrument_bank_date' => !empty($instrument_date) ? date('Y-m-d', strtotime($instrument_date)) : NULL,
        'narration'            => $narration,
        'employee_prepared'    => $prepared_by,
        'employee_approved'    => $approved_by,
        'branch_id'            => $branch_id
    ];

    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('receipt_master', $header_data);

    $this->load->model('Voucher_post_model');
    $this->Voucher_post_model->fix_rounding($voucher_code, 'R');

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        $this->session->set_flashdata('error', 'Failed to update receipt voucher.');
    } else {
        $this->session->set_flashdata('success', 'Receipt voucher updated successfully.');
    }

    redirect('accounts/get_receipt_list');
}

// 3. Simplified Direct Receipt Fetching (No Union / No Drafts)
public function get_receipt_list($from = null, $to = null)
{
    $from_date = !empty($from) ? date('Y-m-d', strtotime($from)) : date('Y-01-01');
    $to_date   = !empty($to)   ? date('Y-m-d', strtotime($to))   : date('Y-12-31');

    $sql = "
        SELECT 
            v.voucher_id,
            v.voucher_code,
            v.customer_id,
            COALESCE(c.customer_name, gl.account_name, 'N/A') AS customer_name,
            v.voucher_date,
            v.amount,
            v.narration,
            v.cancel
        FROM voucher_transaction v
        LEFT JOIN customer_master c ON c.customer_id = v.customer_id
        LEFT JOIN general_ledger gl ON gl.customer_id = v.customer_id
        WHERE v.voucher_type = 'R'
          AND DATE(v.voucher_date) BETWEEN ? AND ?
        GROUP BY v.voucher_code
        ORDER BY v.voucher_date DESC, v.voucher_id DESC
    ";

    $query = $this->db->query($sql, [$from_date, $to_date]);
    return $query->result();
}
// 2. Final Post (Commits to Ledger and updates Draft Status)
public function add_receipt_details()
{
    $this->load->helper('account');
    $this->load->library('form_validation');
    
    // 1. Validate Form Inputs
    $this->form_validation->set_rules('v_date', 'Voucher Date', 'required');
    $this->form_validation->set_rules('currency_id', 'Voucher Currency', 'required|numeric');
    $this->form_validation->set_rules('exchange_rate', 'Exchange Rate', 'required|greater_than[0]');
    $this->form_validation->set_rules('debtor', 'Customer Account', 'required');
    $this->form_validation->set_rules('branch_id', 'Branch', 'required');

    if ($this->form_validation->run() === FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('accounts/add_receipt');
        return;
    }

    $voucher_date = date('Y-m-d', strtotime($this->input->post('v_date')));
    $branch_id    = $this->input->post('branch_id');
    $draft_id     = $this->input->post('draft_id');

    // 2. Financial Year Lock Validation
    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/add_receipt');
        return;
    }

    // 3. Begin Transaction
    $this->db->trans_start();

    $this->load->model('Accounts_model');
    $voucher_code = $this->Accounts_model->add_new_receipt();
    if ($voucher_code) {
        $this->load->model('Voucher_post_model');
        $this->Voucher_post_model->fix_rounding($voucher_code, 'R');
    }

    // 4. Update Draft Status if this voucher originated from a draft
    if ($voucher_code && !empty($draft_id)) {
        $this->db->where('draft_id', $draft_id)
                 ->update('receipt_drafts', [
                     'status'     => 'POSTED',
                     'updated_at' => date('Y-m-d H:i:s')
                 ]);
    }

    $this->db->trans_complete();

    // 5. Final Response & Redirect
    if ($this->db->trans_status() === FALSE || !$voucher_code) {
        $this->session->set_flashdata('error', 'Failed to save receipt voucher. Transaction rolled back.');
        redirect('accounts/add_receipt');
    } else {
        $this->session->set_flashdata('success', 'Receipt Voucher (' . $voucher_code . ') Successfully Posted.');
        redirect('accounts/view_receipt_list');
    }
}
public function check_year_status()
{
    $this->load->helper('account');

    $voucher_date = $this->input->post('voucher_date');
    $branch_id    = $this->input->post('branch_id');

    if (empty($voucher_date)) {
        echo json_encode(['closed' => false]);
        return;
    }

    // Format date to Y-m-d for database comparison if sent as DD-MM-YYYY
    $formatted_date = date('Y-m-d', strtotime($voucher_date));
    $is_closed      = is_year_closed($voucher_date, $branch_id);   // raw date: is_year_closed parses d-m-Y / d/m/Y itself

    echo json_encode(['closed' => $is_closed]);
}

  // function view_receipt_list() // in use
  // {
  //   $data['title'] = "Receipt List";
  //   $data['header'] = $this->input->post('header');

  //   if ($this->uri->segment(3)) {
  //     $data['division_id'] = $this->uri->segment(3);
  //     $data['from'] = $this->uri->segment(4);
  //     $data['to'] = $this->uri->segment(5);
  //   } else if ($this->input->post('from')) {
  //     $data['from'] = $this->input->post('from');
  //     $data['to'] = $this->input->post('to');
  //   } else {
  //     $data['from'] = date('Y-m-d');
  //     $data['to'] = date('Y-m-d');
  //   }

  //   $this->load->model('Accounts_model');
  //   $data['receipt'] = $this->Accounts_model->get_receipt_list($data['from'], $data['to']);

  //   $data['main_content'] = 'Accounts/receipt_list.php';
  //   $this->load->view('includes/template', $data);
  // }
  public function view_receipt_list() // in use
{
    $data['title']  = "Receipt List";
    $data['header'] = $this->input->post('header');

    if ($this->uri->segment(3)) {
        $data['division_id'] = $this->uri->segment(3);
        $data['from']        = $this->uri->segment(4);
        $data['to']          = $this->uri->segment(5);
    } else if ($this->input->post('from')) {
        $data['from'] = $this->input->post('from');
        $data['to']   = $this->input->post('to');
    } else {
        $data['from'] = date('Y-m-d');
        $data['to']   = date('Y-m-d');
    }

    $this->load->model('Accounts_model');
    $data['receipt'] = $this->Accounts_model->get_receipt_list($data['from'], $data['to']);

    $data['main_content'] = 'Accounts/receipt_list.php';
    $this->load->view('includes/template', $data);
}
  

  function get_edit_pmc_receipt_data() // in use
  {
    $data['title'] = "Receipt Edit";
    $data['voucher_id'] = $this->input->post('voucher_id');
    $data['occupier'] = $this->input->post('occupier');
    $data['division_id'] = $this->uri->segment(4);
    $data['from'] = $this->uri->segment(5);
    $data['to'] = $this->uri->segment(6);
    $this->load->model('accounts/debit_note');
    $data['receipt_records'] = $this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records'] = $this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records'] = $this->Bags_master_model->get_user_details();

    $data['main_content'] = 'accounts/edit_receipt';
    $this->load->view('includes/template', $data);
  }

  function update_pmc_receipt_data()
  { // in use
    $data['title'] = "Receipt";
    $division_id = trim($this->input->post('division_id'));
    $from = trim($this->input->post('from'));
    $to = trim($this->input->post('to'));

    $this->load->model('accounts/debit_note');
    $id = $this->debit_note->update_receipt();
    if ($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
    } else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
    }
    redirect("accounts/view_receipt_list/" . $division_id . '/' . $from . '/' . $to);
  }



  function print_receipt()
{
    $voucher_code = $this->uri->segment(3) . '/' . $this->uri->segment(4) . '/' . $this->uri->segment(5) . '/' . $this->uri->segment(6);

    $this->load->model('Setup_model');
    $data['logo_details'] = $this->Setup_model->get_company_master_list();

    $this->load->model('Accounts_model');
    $data['header'] = $this->Accounts_model->get_receipt_header($voucher_code);
    $data['details'] = $this->Accounts_model->get_receipt_details($voucher_code);

    $this->load->model('Company_model');
    
    // FIX: Extract prepared_by and approved_by from $data['header'] instead of $data['details']
    $prepared_by_id = $data['header']->prepared_by ?? null;
    $approved_by_id = $data['header']->approved_by ?? null;

    $prepared_by_name = '';
    $approved_by_name = '';
    $prepared_signature = '';
    $approved_signature = '';

    if (!empty($prepared_by_id)) {
        $prepared_emp = $this->Company_model->get_employee_by_id($prepared_by_id);
        $prepared_by_name = $prepared_emp->employee_name ?? '';
        $prepared_signature = $prepared_emp->signature_file ?? '';
    }

    if (!empty($approved_by_id)) {
        $approved_emp = $this->Company_model->get_employee_by_id($approved_by_id);
        $approved_by_name = $approved_emp->employee_name ?? '';
        $approved_signature = $approved_emp->signature_file ?? '';
    }

    $branch_details = $this->Company_model->get_branch_by_id(1);
    $data['branch_header']    = $branch_details->branch_header;
    $data['branch_footer']    = $branch_details->branch_footer;
    $data['branch_stamp']     = $branch_details->branch_stamp;
    $data['headerPath']       = base_url(ltrim($data['branch_header'], '/'));
    $data['footerPath']       = base_url(ltrim($data['branch_footer'], '/'));
    $data['prepared_by_name'] = $prepared_by_name;
    $data['approved_by_name'] = $approved_by_name;
    $data['prepared_signature'] = $prepared_signature;
    $data['approved_signature'] = $approved_signature;

    if (!$data['header']) {
        show_error("Receipt not found!");
    }

    $this->load->view('Accounts/print/print_receipt', $data);
}



  ///////////////////////////////Payment Start////////////////////////////////////
  // function add_payment()
  // {
  //   // in use
  //   $data['title'] = "Payment Entry";

  //   $data['ledger_id'] = $this->input->post('occupier_id');
  //   $d1 = date('Y-m-d');
  //   $data['opening_bal'] = '';

  //   $this->load->model('Accounts_model');
  //   $data['records'] = $this->Accounts_model->get_Purchase_invoice_list();
  //   $data['account_records'] = $this->Accounts_model->get_account_group_list();

  //   $this->load->model('Accounts_model');
  //   $data['sundry_detors_records'] = $this->Accounts_model->get_all_general_ledger_accounts(); //all ledgers
  //   $data['receipt_Creditors'] = $this->Accounts_model->get_all_general_ledger_accounts(); //bank

  //   $data['main_content'] = 'Accounts/payment_add.php';
  //   $this->load->view('includes/template', $data);
  // }
  function add_payment()
  {
    // in use
    // $data['receipt_Creditors'] = $this->Accounts_model->get_general_ledger_accounts('1', '3'); //customer
    $this->load->model('Users_model');
    $this->load->model('Accounts_model');

    $data['title']                 = "Payment Entry";
    $data['ledger_id']             = $this->input->post('occupier_id');
    $d1                            = date('Y-m-d');
    $data['opening_bal']           = '';

     $data['account_records']   = $this->Accounts_model->get_account_group();
    $data['customer_records'] = $this->Accounts_model->get_customer_record();
    // $data['supplier_records'] = $this->Accounts_model->get_supplier_record();
    $data['supplier_records']             = $this->Users_model->get_supplier_list();
    $data['sundry_detors_records'] = $this->Accounts_model->get_general_ledger_accounts('2', '4');
    $data['sundry_detors_records'] = $this->Accounts_model->get_all_general_ledger_accounts();
    $data['receipt_Creditors']      = $this->Accounts_model->get_all_general_ledger_accounts();
   $this->load->model('Hr_model');
		$data['employees'] = $this->Hr_model->get_employee_list(); 
    $this->load->model('Company_model');
   
    $data['branch_list']    = $this->Company_model->get_all_branches();
     $this->load->model('Currency_model');
            $data['currency_list']      = $this->Currency_model->get_all_currency_list();
    
    $data['main_content']          = 'Accounts/payment_add.php';
    $this->load->view('includes/template', $data);
  }
  function add_payment_details()
  { // in use
    $data['title'] = "Payment Entry";
    $this->load->helper('account');
    $voucher_date = date('Y-m-d', strtotime($this->input->post('v_date')));
    $branch_id    = $this->input->post('branch_id');

    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/add_payment');
        return;
    }
    $this->load->model('Accounts_model');
    $id = $this->Accounts_model->add_new_payment_data();
    if ($id != '') {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_payment_list');
    }
  }

  function view_payment_list() // in use
  {
    $data['title'] = "Payment List";
    $data['header'] = $this->input->post('header');

    if ($this->uri->segment(3)) {
      $data['division_id'] = $this->uri->segment(3);
      $data['from'] = $this->uri->segment(4);
      $data['to'] = $this->uri->segment(5);
    } else if ($this->input->post('from')) {
      $data['from'] = $this->input->post('from');
      $data['to'] = $this->input->post('to');
    } else {
      $data['from'] = date('Y-m-d');
      $data['to'] = date('Y-m-d');
    }

    $this->load->model('Accounts_model');
    $data['receipt'] = $this->Accounts_model->get_payment_list($data['from'], $data['to']);

    $data['main_content'] = 'Accounts/payment_list.php';
    $this->load->view('includes/template', $data);
  }
public function edit_expense($encoded_voucher_code = '')
{
    // URL-safe base64 decode
    $voucher_code = base64_decode(strtr($encoded_voucher_code, '-_', '+/'));

    if (empty($voucher_code)) {
        $this->session->set_flashdata('error', 'Invalid Voucher Code.');
        redirect('accounts/view_payment_list');
        return;
    }

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
    $this->load->model('Currency_model');
    $this->load->model('Hr_model');

    // Fetch primary line
    $primary_line = $this->Accounts_model->get_primary_voucher_line($voucher_code);

    if (!$primary_line) {
        $this->session->set_flashdata('error', 'Voucher record not found.');
        redirect('accounts/view_payment_list');
        return;
    }

    // Attach group_no to primary line directly
    $primary_acc = $this->db->select('group_no')->where('account_id', $primary_line->account_id)->get('general_ledger')->row();
    $primary_line->group_no = $primary_acc ? $primary_acc->group_no : '';

    // Fetch allocation lines and attach group_no to each
    $allocation_lines = $this->Accounts_model->get_allocation_voucher_lines($voucher_code);
    foreach ($allocation_lines as $line) {
        $acc = $this->db->select('group_no')->where('account_id', $line->account_id)->get('general_ledger')->row();
        $line->group_no = $acc ? $acc->group_no : '';
    }

    $data['title']            = "Edit Expense/Payment Entry";
    $data['voucher_code']     = $voucher_code;
    $data['primary_line']     = $primary_line;
    $data['allocation_lines'] = $allocation_lines;

    $data['account_records']  = $this->Accounts_model->get_account_group_list();
    $data['cost_centers']     = $this->Accounts_model->get_all_active_cs();
    $data['branch_list']      = $this->Company_model->get_all_branches();
    $data['currency_list']    = $this->Currency_model->get_all_currency_list();
    $data['employees']        = $this->Hr_model->get_employee_list();

    $data['main_content']     = 'Accounts/expense_edit.php';
    $this->load->view('includes/template', $data);
}
public function update_expense_details()
{
    $data['title'] = "Update Payment Entry";
    $this->load->helper('account');

    $voucher_code = $this->input->post('voucher_code');
    $voucher_date = date('Y-m-d', strtotime($this->input->post('v_date')));
    $branch_id    = $this->input->post('branch_id');

    // Financial Year validation check
    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id, $voucher_code)) !== '') {
        $this->session->set_flashdata('error', $period_err);
        redirect('accounts/edit_expense/' . urlencode($voucher_code));
        return;
    }

    $this->load->model('Accounts_model');
    $success = $this->Accounts_model->update_expense_data($voucher_code);
    if ($success) {
        $this->load->model('Voucher_post_model');
        $this->Voucher_post_model->fix_rounding($voucher_code, 'P');
    }

    if ($success) {
        $this->session->set_flashdata('success', 'Voucher Updated Successfully.');
        redirect('accounts/view_payment_list');
        return;
    }

    $this->session->set_flashdata('error', 'Failed to update voucher transaction.');
    redirect('accounts/edit_expense/' . urlencode($voucher_code));
    return;
}
  function edit_payment() // in use
  {
    $data['title'] = "Payment Edit";
    $this->load->model('accounts/debit_note');
    $data['receipt_records'] = $this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records'] = $this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records'] = $this->Bags_master_model->get_user_details();

    $data['main_content'] = 'accounts/edit_receipt';
    $this->load->view('includes/template', $data);
  }

  function get_edit_payment_data() // in use
  {
    $data['title'] = "Payment edit";
    $data['voucher_id'] = $this->input->post('voucher_id');
    $data['occupier'] = $this->input->post('occupier');
    $data['division_id'] = $this->uri->segment(4);
    $data['from'] = $this->uri->segment(5);
    $data['to'] = $this->uri->segment(6);
    $this->load->model('accounts/debit_note');
    $data['receipt_records'] = $this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records'] = $this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records'] = $this->Bags_master_model->get_user_details();

    $data['main_content'] = 'accounts/edit_receipt';
    $this->load->view('includes/template', $data);
  }

  function update_payment_data()
  { // in use
    $data['title'] = "Payment ";
    $division_id = trim($this->input->post('division_id'));
    $from = trim($this->input->post('from'));
    $to = trim($this->input->post('to'));

    $this->load->model('accounts/debit_note');
    $id = $this->debit_note->update_receipt();
    if ($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
    } else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
    }
    redirect("accounts/view_receipt_list/" . $division_id . '/' . $from . '/' . $to);
  }

  function print_payment() // in use
  {
    $data['title'] = "Payment Print";
    $data['header'] = $this->input->post('header');
    $this->load->model('Setup_Model');
    $data['logo_details'] = $this->Setup_Model->get_company_master_list();

    $this->load->model('Accounts_model');
    $data['receipt'] = $this->Accounts_model->transport_receipt_records();
    $this->load->view('Accounts/print/print_receipt', $data);
  }
  function delete_trans_entry()
  {
    $voucher_code = $this->input->post('voucher_code');
    $this->load->model('Accounts_model');
    // TRUE -> 1 (what the list pages expect), otherwise the reason it was refused
    $res = $this->Accounts_model->delete_trans_entry($voucher_code);
    echo ($res === true) ? 1 : $res;
  }
  function view_account_transaction_details()
  {
    $data['title'] = "Transactions Details";
    $voucher_id = $this->uri->segment(3);

    $this->load->model('Accounts_model');
    $data['res'] = $this->Accounts_model->view_account_transaction_details($voucher_id);

    $data['main_content'] = 'Accounts/account_transaction_details.php';
    $this->load->view('includes/template', $data);
  }
 public function ajax_get_invoice_list()
{
    $account_id = (int)$this->input->post('account_id');

    $this->load->model('Accounts_model');

    $data['account_id'] = $account_id; // Pass account_id to the view
    $data['res'] = $this->Accounts_model->ajax_get_invoice_list($account_id);

    if (empty($data['res'])) {
        echo '';
        return;
    }

    $this->load->view('ajax/account_invoice_list', $data);
}
  //////////////////////////////////////////////////////////
  function get_outstanding_balance()
  {
    $account_id = $this->input->post('account_id');
    $from_date1 = date('Y-m-d', strtotime($this->input->post('from_date')));
    $this->load->helper('myopeningbalance');
    $balance = calculate_todays_opening_bal($from_date1, $account_id);
    echo $balance;
  }


  ///////////////// Individual ledger /////////////////
  function view_individual_ledger()
  {
    $data['title'] = "Report-Individual Ledger Details";
    // $data['from_date'] = date('01-01-Y');
    // $data['to_date'] = date('31-12-Y');
    $data['from_date'] = date("d-m-Y", strtotime(date("Y-m-01")));

    // $data['from_date'] = date('d-m-Y', strtotime('01-01-' . date('Y')));
    $data['to_date'] = date("d-m-Y", strtotime(date("Y-m-d")));
    //    

    $data['account_id'] = "";
    $data['branch_id']  = "";  

    $this->load->model('Accounts_model');
        $this->load->model('Company_model');

    $data['account_ledgers'] = $this->Accounts_model->get_all_general_ledger_accounts();
    $data['branch_list']    = $this->Company_model->get_all_branches();


    $data['ledger_transaction_records'] = "";
    // echo "<pre>"; print_r( $data); exit;
    $data['main_content'] = 'Reports/account/view_individual_ledger_details';
    $this->load->view('includes/template', $data);
  }
  public function search_individual_ledger_details()
{
    $this->load->model('Accounts_model');
     $this->load->model('Company_model');


    $data['title'] = "Report - Individual Ledger Details";

    $account_id = $this->input->post('account_id');
    $branch_id  = $this->input->post('branch_id');
    $from_date  = $this->input->post('from_date');
    $to_date    = $this->input->post('to_date');

    $data['account_id'] = $account_id;
    $data['branch_id']  = $branch_id;
    $data['from_date']  = $from_date;
    $data['to_date']    = $to_date;

    $data['account_ledgers'] =
        $this->Accounts_model->get_all_general_ledger_accounts();

    $data['branch_list']    = $this->Company_model->get_all_branches();

    $data['ledger_transaction_records'] =
        $this->Accounts_model->get_ledger_report($account_id, $from_date, $to_date, $branch_id);

    $data['main_content'] = 'Reports/account/view_individual_ledger_details';
    $this->load->view('includes/template', $data);
}
public function ajax_voucher_drilldown()
{
    $voucher_code = $this->input->post('voucher_code');

    // 1. Get primary record to fetch trans_id and voucher_type
    $this->db->select('trans_id, voucher_type');
    $this->db->from('voucher_transaction');
    $this->db->where('voucher_code', $voucher_code);
    $this->db->where('trans_id IS NOT NULL', NULL, FALSE);
    $this->db->limit(1);
    $txn = $this->db->get()->row();

    if (empty($txn)) {
        echo '<div class="alert alert-warning">No transaction reference found for this voucher.</div>';
        return;
    }

    $trans_id     = $txn->trans_id;
    $voucher_type = $txn->voucher_type;

    // 2. Route based on voucher type
    switch ($voucher_type) {

        // Sales Invoice
        case 'S':
            $invoice = $this->db->get_where('invoice_master', array('invoice_id' => $trans_id))->row_array();
            if ($invoice) {
                $invoice_id = $invoice['invoice_id'];
                $enquiry_id = !empty($invoice['enquiry_id']) ? $invoice['enquiry_id'] : 0;
                $print_url  = base_url('index.php/Document_controller/print_invoice/' . $invoice_id . '/' . $enquiry_id);
                echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            } else {
                echo '<div class="alert alert-danger">Invoice record not found.</div>';
            }
            break;

        // Goods Receipt Note (GRN)
        case 'G':
            $print_url = base_url('index.php/Purchase/print_grn/' . $trans_id . '/1');
            echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            break;

        // Receipt Voucher
        case 'R':
            $print_url = base_url('index.php/Accounts/print_receipt/' . $voucher_code);
            echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            break;

        // Payment / Expense Voucher
        case 'P':
            $print_url = base_url('index.php/Accounts/printpayment/' . $voucher_code);
            echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            break;
        case 'E':
            $print_url = base_url('index.php/Accounts/printpayment/' . $voucher_code);
            echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            break;

        // Journal Voucher
        case 'J':
            $encoded_code = rawurlencode(base64_encode($voucher_code));
            $print_url  = base_url('index.php/Accounts/print_voucher/'.str_replace('/','/',$encoded_code));
            echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            break;

        // Debit Note
        case 'D':
            $encoded_code = rawurlencode(base64_encode($voucher_code));
            $print_url = base_url('index.php/Accounts/print_voucher/' . str_replace('/','/',$encoded_code));
            echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            break;

        // Credit Note
        case 'C':
            // Query credit_note_master by voucher_code first, fallback to trans_id if needed
            $credit_note = $this->db->get_where('credit_note_master', array('voucher_code' => $voucher_code))->row();

            if (empty($credit_note) && !empty($trans_id)) {
                $credit_note = $this->db->get_where('credit_note_master', array('id' => $trans_id))->row();
            }

            if ($credit_note) {
                $credit_note_id = $credit_note->id;
                $print_url = base_url('index.php/Accounts/print_credit_note/' . $credit_note_id);
                echo '<iframe src="' . $print_url . '" style="width:100%; height:600px; border:none;"></iframe>';
            } else {
                echo '<div class="alert alert-danger">Credit Note record not found in master table.</div>';
            }
            break;

        default:
            echo '<div class="alert alert-info">Drilldown view is not configured for voucher type: ' . htmlspecialchars($voucher_type) . '</div>';
            break;
    }
}
public function get_voucher_details($voucher_code)
{
    $sql = "SELECT 
                vt.voucher_id,
                vt.voucher_code,
                vt.voucher_date,
                vt.amount,
                vt.drcr_type,
                vt.narration,
                gl.account_name
            FROM voucher_transaction vt
            JOIN general_ledger gl ON gl.account_id = vt.account_id
            WHERE vt.voucher_code = ? 
              AND vt.cancel = 0
            ORDER BY vt.drcr_type DESC, vt.voucher_id ASC";

    return $this->db->query($sql, array($voucher_code))->result();
}
  function print_individual_ledger_account_details()
{
    $data['title'] = "Report-Individual Ledger Details";

    $data['from_date'] = date('d-m-Y', strtotime($this->input->post('from_date')));
    $data['to_date']   = date('d-m-Y', strtotime($this->input->post('to_date')));
    $data['account_id']= $this->input->post('account_id');

     $data['branch_id'] = $this->input->post('branch_id');

    $this->load->model('Accounts_model');
    $data['account_ledgers'] = $this->Accounts_model->get_all_general_ledger_accounts();

    $data['ledger_transaction_records'] =
        $this->Accounts_model->get_ledger_report(
            $data['account_id'],
            $data['from_date'],
            $data['to_date'],
            $data['branch_id']
        );

    $this->load->view('Print/print_individual_ledger_account_details', $data);
}

  function export_individual_ledger_account_details()
  {
    $data['title'] = "Report-Individual Ledger Details";

    $data['from_date'] = date('d-m-Y', strtotime($this->input->post('from_date')));;
    $data['to_date'] = date('d-m-Y', strtotime($this->input->post('to_date')));
    $data['account_id'] = $this->input->post('account_id');
   $data['branch_id'] = $this->input->post('branch_id');


    // $this->load->model('Setup_model');
    // $data['comapny_records'] = $this->Setup_model->get_company_master_list();

    $this->load->model('Accounts_model');
    $data['account_ledgers'] = $this->Accounts_model->get_all_general_ledger_accounts();

$data['ledger_transaction_records'] =
        $this->Accounts_model->get_ledger_report(
            $data['account_id'],
            $data['from_date'],
            $data['to_date'],
            $data['branch_id']
        );

    $this->load->view('excel_reports/export_individual_ledger_account_details', $data);
  }
  function get_acc_details()
  {
    $this->load->model('Accounts_model');
    $data['acc_records'] = $this->Accounts_model->get_acc_details();
    $this->load->view('Ajax/get_acc_details', $data);
  }

  function update_transaction_details() // in use
  {
    $data['title'] = "Transactions Details";
    $voucher_id = $this->input->post('voucherid');
    $this->load->model('Accounts_model');
    $res = $this->Accounts_model->update_transaction_details();
    $this->session->set_flashdata($res === true ? 'success' : 'error', $res === true ? 'Voucher updated.' : $res);
    redirect("Accounts/view_account_transaction_details/" . (int) $voucher_id);
  }
  public function view_balance_sheet()
{
    $data['title'] = "Balance Sheet";

    $from = $this->input->post('from') ?: date('Y-01-01');
    $to   = $this->input->post('to')   ?: date('Y-m-d');
    $branch_id = $this->input->post('branch_id');

    $data['from'] = $from;
    $data['to']   = $to;
    $data['branch_id'] = $branch_id;

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
    $data['branch_list'] = $this->Company_model->get_all_branches();

    $bs_data = $this->Accounts_model->get_balance_sheet_report($from, $to, $branch_id);

    $data['assets']      = $bs_data['assets'];
    $data['liabilities'] = $bs_data['liabilities'];

    $data['main_content'] = 'Reports/account/balance_sheet_list';
    $this->load->view('includes/template', $data);
}
  function get_balance_sheet()
  {
    $data['title'] = "Report-Balance Sheet";

    $data['from'] = date('d-m-Y', strtotime($this->input->post('from') ?? ''));;
    $data['to'] = date('d-m-Y', strtotime($this->input->post('to') ?? ''));;

    $data['main_content'] = 'Reports/account/balance_sheet_list';
    $this->load->view('includes/template', $data);
  }
 // Example Controller / Model Aggregation
public function view_profit_and_loss() {
    $data['title'] = "Profit & Loss";
    $from = $this->input->post('from') ?? date('Y-m-01');
    $to = $this->input->post('to') ?? date('Y-m-t');
    $branch_id = $this->input->post('branch_id');

    $this->load->model('Accounts_model');

    // Fetch accounts dynamically
    $data['purchase_accounts'] = $this->Accounts_model->get_account_totals($from, $to, $branch_id, 13);
    $data['sales_accounts']    = $this->Accounts_model->get_account_totals($from, $to, $branch_id, 14);
    $data['direct_expense']    = $this->Accounts_model->get_account_totals($from, $to, $branch_id, 9);
    $data['direct_income']     = $this->Accounts_model->get_account_totals($from, $to, $branch_id, 10);
    $data['indirect_expense']  = $this->Accounts_model->get_account_totals($from, $to, $branch_id, 11);
    $data['indirect_income']   = $this->Accounts_model->get_account_totals($from, $to, $branch_id, 12);

    // Calculate totals for top summary
    $data['total_purchase']        = array_sum(array_column($data['purchase_accounts'], 'total'));
    $data['total_sales']           = array_sum(array_column($data['sales_accounts'], 'total'));
    $data['total_direct_expense']  = array_sum(array_column($data['direct_expense'], 'total'));
    $data['total_direct_income']   = array_sum(array_column($data['direct_income'], 'total'));
    $data['total_indirect_expense']= array_sum(array_column($data['indirect_expense'], 'total'));
    $data['total_indirect_income'] = array_sum(array_column($data['indirect_income'], 'total'));

    // COST OF SALES CALCULATION
    $data['cost_of_sales'] = $data['total_purchase'] + $data['total_direct_expense'];
$this->load->model('Company_model');
    $data['branch_list'] = $this->Company_model->get_all_branches();
    $data['from'] = $from;
    $data['to'] = $to;
    $data['branch_id'] = $branch_id;

    $data['main_content'] = 'Reports/account/view_profit_loss';
    $this->load->view('includes/template', $data);
}
  function get_profit_and_loss()
  {
    $data['title'] = "Report-Profit and Loss";

    $data['from'] = $this->input->post('from') ?? date("d-m-Y", strtotime(date("Y-m-01")));
    $data['to'] = $this->input->post('to') ?? date("d-m-Y", strtotime(date("Y-m-d")));
    //$data['to']   = $this->input->post('to')   ?? date("Y-m-d");

    $data['main_content'] = 'Reports/account/view_profit_loss.php';
    $this->load->view('includes/template', $data);
  }
  

  public function printpayment()
{
    $data['title'] = "Payment Print";

    $data['account_id']   = $this->uri->segment(7);
    $data['voucher_code'] = $this->uri->segment(3) . '/' . $this->uri->segment(4) . '/' . $this->uri->segment(5) . '/' . $this->uri->segment(6);

    $this->load->model('Setup_model');
    $this->load->model('Accounts_model');
    $this->load->model('Company_model');

    $data['logo_details'] = $this->Setup_model->get_company_master_list();

    // Fetch all voucher rows
    $all_voucher_rows = $this->Accounts_model->get_payment_record($data['voucher_code']);

    $header = null;
    $payment_details = [];
    $credit_details  = [];

    if (!empty($all_voucher_rows)) {
        foreach ($all_voucher_rows as $row) {
            if ($row->drcr_type === 'Cr') {
                if ($header === null) {
                    $header = $row;
                }
                $credit_details[] = $row;
            } else if ($row->drcr_type === 'Dr') {
                $payment_details[] = $row;
            }
        }
    }

    // Branch Details
    $branch_id = !empty($header->branch_id) ? $header->branch_id : 1;
    $branch_details = $this->Company_model->get_branch_by_id($branch_id);

    $data['branch_header'] = $branch_details->branch_header ?? '';
    $data['branch_footer'] = $branch_details->branch_footer ?? '';
    $data['branch_stamp']  = $branch_details->branch_stamp ?? '';

    $data['headerPath'] = base_url(ltrim($data['branch_header'], './'));
    $data['footerPath'] = base_url(ltrim($data['branch_footer'], './'));

    // Signatures
    $prepared_by_id = $header->prepared_by ?? null;
    $approved_by_id = $header->approved_by ?? null;

    $prepared_by_name   = '';
    $approved_by_name   = '';
    $prepared_signature = '';
    $approved_signature = '';

    if (!empty($prepared_by_id)) {
        $prepared_emp       = $this->Company_model->get_employee_by_id($prepared_by_id);
        $prepared_by_name   = $prepared_emp->employee_name ?? '';
        $prepared_signature = $prepared_emp->signature_file ?? '';
    }

    if (!empty($approved_by_id)) {
        $approved_emp       = $this->Company_model->get_employee_by_id($approved_by_id);
        $approved_by_name   = $approved_emp->employee_name ?? '';
        $approved_signature = $approved_emp->signature_file ?? '';
    }

    $data['prepared_by_name']   = $prepared_by_name;
    $data['approved_by_name']   = $approved_by_name;
    $data['prepared_signature'] = $prepared_signature;
    $data['approved_signature'] = $approved_signature;

    $data['header']          = $header;
    $data['payment_details'] = $payment_details;
    $data['credit_details']  = $credit_details;

    $this->load->view('Accounts/print/print_payment', $data);
}
  ///////////////////////////////////////////////////////////////////////////////////


  function outstanding_report()
  {
    log_message("debug", "out");
    $data['title'] = "Outstanding report";

    // Default: current month (1st → today), in the same format the date picker uses (DD-MMM-YYYY)
    $data['from'] = $this->input->post('from') ?: date("01-M-Y");
    $data['to'] = $this->input->post('to') ?: date("d-M-Y");
        $data['branch_id'] = $this->input->post('branch_id'); // ✅ ADD THIS

    $this->load->model('Company_model');
$data['branch_list']    = $this->Company_model->get_all_branches();

    $data['request_type'] = "";
    $data['records'] = "";

    $data['main_content'] = 'Reports/account/outstanding_report';
    $this->load->view('includes/template', $data);
  }

  public function search_outstanding_report()
  {
    $from_input = $this->input->post('from') ?: date("d-m-Y");
    $to_input   = $this->input->post('to')   ?: date("d-m-Y");

    $from_ts = strtotime(str_replace('/', '-', $from_input));
    $to_ts   = strtotime(str_replace('/', '-', $to_input));

    $from_date = $from_ts ? date("Y-m-d", $from_ts) : date("Y-m-d");
    $to_date   = $to_ts ? date("Y-m-d", $to_ts) : date("Y-m-d");
    $branch_id = $this->input->post('branch_id') ?? '';
$data['branch_id'] = $branch_id;

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');
$data['branch_list']    = $this->Company_model->get_all_branches();

    // ✅ FIXED THIS LINE
    $request_type = $this->input->post('request_type') ?? '';
    $ledger_id = $this->input->post('ledger_id') ?? '';
    log_message('debug', 'Selected Ledger ID: ' . $ledger_id);

       echo "<script>
        console.log('From Date:', '". $from_date ."');
        console.log('To Date:', '". $to_date ."');
        console.log('Request Type:', '". $request_type ."');
        console.log('Ledger ID:', '". $ledger_id ."');
        console.log('Branch ID:', '". $branch_id ."');
    </script>";

    if ($request_type && $ledger_id) {
      if ($request_type == 'Sundry Debtors') {
       $data['records'] = $this->Accounts_model->get_outstanding_report($from_date, $to_date, $ledger_id, $branch_id);
        $data['group_no'] = 30;
      } elseif ($request_type == 'Sundry Creditors') {
        $data['records'] = $this->Accounts_model->get_sundry_creditors_outstanding($from_date, $to_date, $ledger_id, $branch_id);
        $data['group_no'] = 29;
      } else {
        $data['records'] = [];
      }
    } elseif ($request_type) {
      if ($request_type == 'Sundry Debtors') {
        $data['records'] = $this->Accounts_model->get_outstanding_report($from_date, $to_date, null, $branch_id);
        $data['group_no'] = 30;
      } elseif ($request_type == 'Sundry Creditors') {
        $data['records'] = $this->Accounts_model->get_sundry_creditors_outstanding($from_date, $to_date,  $branch_id);
        $data['group_no'] = 29;
      } else {
        $data['records'] = [];
      }
    } else {
      $data['records'] = [];
    }

    $data['title'] = "Outstanding Report";
    $data['from'] = $from_input;
    $data['to'] = $to_input;
    $data['request_type'] = $request_type;
    $data['ledger_id'] = $ledger_id; // Optional: pass to view to retain selection
    if ($request_type == 'Sundry Debtors') {
      $data['ledgers'] = $this->Accounts_model->get_ledgers_by_group(30);
    } elseif ($request_type == 'Sundry Creditors') {
      $data['ledgers'] = $this->Accounts_model->get_ledgers_by_group(29);
    }
    $data['main_content'] = 'Reports/account/outstanding_report';
    $this->load->view('includes/template', $data);
  }


  public function search_outstanding_reportsssss()
  {
    $data['title'] = "Outstanding Report";

    // Get voucher date and format
    $voucher_date_raw = $this->input->post('voucher_date');
    $voucher_date = date('Y-m-d', strtotime($voucher_date_raw));
    $data['voucher_date'] = $voucher_date_raw;

    // Get request type (Debtors / Creditors)
    $request_type = $this->input->post('request_type');
    $data['request_type'] = $request_type;

    // Load model
    $this->load->model('Accounts_model');

    // Get report data
    $data['records'] = $this->Accounts_model->get_outstanding_report($voucher_date, $request_type);

    // Load view
    $data['main_content'] = 'Reports/account/outstanding_report';
    $this->load->view('includes/template', $data);
  }

  public function search_outstanding_report111()
  {
    $data['title'] = "Outstanding Report";

    // Get and format voucher date
    $voucher_date_raw = $this->input->post('voucher_date');
    $voucher_date = date('Y-m-d', strtotime($voucher_date_raw));
    $data['voucher_date'] = date('d-m-Y', strtotime($voucher_date));  // For display

    // Get request type (Sundry Debtors / Sundry Creditors)
    $request_type = $this->input->post('request_type');
    $data['request_type'] = $request_type;

    // Load models
    $this->load->model('Accounts_model');

    // Get report data
    $data['records'] = $this->Accounts_model->get_outstanding_report($voucher_date, $request_type);

    // You don't need party records unless you're using them in your view
    $data['party_records'] = [];

    // Load view
    $data['main_content'] = 'Reports/account/outstanding_report';
    $this->load->view('includes/template', $data);
  }


  function print_outstanding_report()
  {
    $data['title'] = "Outstanding reports";
    $from_date = ($ts = strtotime(str_replace(['/', '.'], '-', $this->input->post('from') ?: $this->input->get('from') ?: date('d-m-Y')))) ? date('Y-m-d', $ts) : date('Y-m-d');
    $to_date   = ($ts = strtotime(str_replace(['/', '.'], '-', $this->input->post('to')   ?: $this->input->get('to')   ?: date('d-m-Y')))) ? date('Y-m-d', $ts) : date('Y-m-d');
    $data['request_type']  = $this->input->post('request_type');
     $data['branch_id']  = $this->input->post('branch_id');




    // $this->load->model('Setup_model');
    // $data['comapny_records'] = $this->Setup_model->get_company_master_list();

    $this->load->model('Accounts_model');


    $request_type = $this->input->post('request_type') ?? '';
    $ledger_id = $this->input->post('ledger_id') ?? '';
        $branch_id    = $this->input->post('branch_id') ?? '';

    log_message('debug', 'Selected Ledger ID: ' . $ledger_id);

    if ($request_type && $ledger_id) {
      if ($request_type == 'Sundry Debtors') {
        $data['records'] = $this->Accounts_model->get_outstanding_report($from_date, $to_date, $ledger_id, $branch_id);
        $data['group_no'] = 30;
      } elseif ($request_type == 'Sundry Creditors') {
        $data['records'] = $this->Accounts_model->get_sundry_creditors_outstanding($from_date, $to_date, $ledger_id, $branch_id);
        $data['group_no'] = 29;
      } else {
        $data['records'] = [];
      }
    } elseif ($request_type) {
      if ($request_type == 'Sundry Debtors') {
        $data['records'] = $this->Accounts_model->get_outstanding_report($from_date, $to_date,null, $branch_id);
        $data['group_no'] = 30;
      } elseif ($request_type == 'Sundry Creditors') {
        $data['records'] = $this->Accounts_model->get_sundry_creditors_outstanding($from_date, $to_date, $branch_id);
        $data['group_no'] = 29;
      } else {
        $data['records'] = [];
      }
    } else {
      $data['records'] = [];
    }
    $this->load->view('Print/print_outstanding_report.php', $data);
  }


  



  function export_outstanding_report_details()
  {
    $data['title'] = "Outstanding report";
    // $data['voucher_date'] = date('d-m-Y', strtotime($this->input->post('voucher_date')));

    $from_date = ($ts = strtotime(str_replace(['/', '.'], '-', $this->input->post('from') ?: $this->input->get('from') ?: date('d-m-Y')))) ? date('Y-m-d', $ts) : date('Y-m-d');
    $to_date   = ($ts = strtotime(str_replace(['/', '.'], '-', $this->input->post('to')   ?: $this->input->get('to')   ?: date('d-m-Y')))) ? date('Y-m-d', $ts) : date('Y-m-d');
    $data['request_type']  = $this->input->post('request_type');
     $data['branch_id']  = $this->input->post('branch_id');


    // $this->load->model('Setup_model');
    // $data['comapny_records'] = $this->Setup_model->get_company_master_list();

    $request_type = $this->input->post('request_type') ?? '';
    $ledger_id = $this->input->post('ledger_id') ?? '';
        $branch_id    = $this->input->post('branch_id') ?? '';

    $this->load->model('Accounts_model');

    if ($request_type && $ledger_id) {
      if ($request_type == 'Sundry Debtors') {
        $data['records'] = $this->Accounts_model->get_outstanding_report($from_date, $to_date, $ledger_id, $branch_id);
        $data['group_no'] = 30;
      } elseif ($request_type == 'Sundry Creditors') {
        $data['records'] = $this->Accounts_model->get_sundry_creditors_outstanding($from_date, $to_date, $ledger_id, $branch_id);
        $data['group_no'] = 29;
      } else {
        $data['records'] = [];
      }
    } elseif ($request_type) {
      if ($request_type == 'Sundry Debtors') {
        $data['records'] = $this->Accounts_model->get_outstanding_report($from_date, $to_date,null, $branch_id);
        $data['group_no'] = 30;
      } elseif ($request_type == 'Sundry Creditors') {
        $data['records'] = $this->Accounts_model->get_sundry_creditors_outstanding($from_date, $to_date, $branch_id);
        $data['group_no'] = 29;
      } else {
        $data['records'] = [];
      }
    } else {
      $data['records'] = [];
    }

    $this->load->view('excel_reports/export_outstanding_report_details', $data);
  }



  function outstanding_report_by_individual_ledger()
  {

    $id = $this->uri->segment('3');
    $data['title'] = "Outstanding Report By Individual Ledger";

    $from_raw = $this->uri->segment(4);
    $to_raw   = $this->uri->segment(5);

    $from_obj = DateTime::createFromFormat('d-m-Y', $from_raw);
    $to_obj   = DateTime::createFromFormat('d-m-Y', $to_raw);

    $from_date = $from_obj ? $from_obj->format('Y-m-d') : date('Y-m-d');
    $to_date   = $to_obj ? $to_obj->format('Y-m-d') : date('Y-m-d');

    $this->load->model('Accounts_model');
    $data['records'] = $this->Accounts_model->get_outstanding_individual_ledger($id, $from_date, $to_date);
    $data['from_date'] = $from_date;
    $data['to_date'] = $to_date;
    $data['main_content'] = 'Reports/account/outstanding_report_individual_ledger';
    $this->load->view('includes/template', $data);
  }




  /////////////////////// add_bank_reconciliation start  //////////////////////


  function add_bank_reconciliation()
  {
    $data['title'] = 'Bank Reconciliation';
    $data['account_id'] = $this->input->post('account_id');

    $this->load->model('Accounts_model');
    $data['account_ledgers'] = $this->Accounts_model->get_all_general_ledger_accounts();

    $data['main_content'] = 'Accounts/bank_reconciliation_add.php';
    $this->load->view('includes/template.php', $data);
  }


  function view_bank_reconciliation()
  {

 
    $data['title'] = 'Bank Reconciliation';
    $this->load->model('Accounts_model');
    $flag = $this->Accounts_model->add_bank_reconciliation_details();
//      echo '<pre>';
// print_r($_POST);
// exit;
    if ($flag) {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('Accounts/list_bank_reconciliation');
    }
  }


  function list_bank_reconciliation()
  {
    $data['title'] = 'Bank Reconciliation List';

    $this->load->model('Accounts_model');
    $data['records'] = $this->Accounts_model->get_bank_reconciliation_list();

    $data['main_content'] = 'Accounts/bank_reconciliation_list.php';
    $this->load->view('includes/template.php', $data);
  }

  function edit_bank_reconciliation()
  {
    $data['title'] = "Bank Reconciliation Edit";
    $id = $this->uri->segment('3');

    $this->load->model('Accounts_model');
    $data['records'] = $this->Accounts_model->get_bank_reconciliation_by_id($id);

    // print_r($data['records']);
    $data['main_content'] = 'Accounts/bank_reconciliation_edit.php';
    $this->load->view('includes/template', $data);
  }

  function update_bank_reconciliation()
  {
    $data['title'] = "Bank Reconciliation Edit";
    $id = $this->input->post('reconciliation_id');
    $this->load->model('Accounts_model');
    $res = $this->Accounts_model->update_bank_reconciliation_data($id);
    if ($res) {
      $this->session->set_flashdata('success', 'Record Successfully Updated');
      redirect('Accounts/list_bank_reconciliation');
    }
  }
  /////////////////////////////////////////////////////////////////////////////////


  public function group_ledger($group_no, $from, $to)
  {
    $this->load->model('Accounts_model');

    $data['group_name'] = $this->Accounts_model->get_group_name($group_no);
    $data['entries'] = $this->Accounts_model->get_group_ledger_entries($group_no, $from, $to);
    $data['from'] = $from;
    $data['to'] = $to;

    $this->load->view('accounts/group_ledger_view', $data);
  }
  ////////////////

  public function drill_balance_sheetw()
  {
    $this->load->helper('form');
    $this->load->library('form_validation');
    $this->load->model('Accounts_model');

    // Default date values
    $from_date = $this->input->post('from_date')
      ? date('Y-m-d', strtotime($this->input->post('from_date')))
      : ($this->uri->segment(4) ? date('Y-m-d', strtotime($this->uri->segment(4))) : date('Y-m-01'));

    $to_date = $this->input->post('to_date')
      ? date('Y-m-d', strtotime($this->input->post('to_date')))
      : ($this->uri->segment(5) ? date('Y-m-d', strtotime($this->uri->segment(5))) : date('Y-m-d'));

    $group_no = $this->input->post('group_no')
      ? $this->input->post('group_no')
      : ($this->uri->segment(3) ? $this->uri->segment(3) : '');

    // Always load group list
    $data['groups'] = $this->db->select('group_no, group_name')
      ->from('account_group')
      ->order_by('group_name', 'ASC')
      ->get()
      ->result();


    $group_no = $this->input->post('group_no')
      ? $this->input->post('group_no')
      : $group_no;

    // Set form inputs for repopulating view
    $data['from_date'] = $from_date;
    $data['to_date'] = $to_date;
    $data['group_no'] = $group_no;
    $action = $this->input->post('action');

    // If group selected and form submitted, fetch data
    $data['balances'] = [];
    if (!empty($group_no)) {
      $data['balances'] = $this->Accounts_model->get_balance_sheet_data($from_date, $to_date, $group_no);
    }

    $data['title'] = 'Report - Balance Sheet';
    $data['main_content'] = 'Reports/account/balance_sheet_drill_view';


    $this->load->view('includes/template', $data);
  }
  // Separate print function
  public function balance_sheet_print()
  {
    $this->load->model('Setup_model');
    $this->load->model('Accounts_model');

    // Dates and group from POST (sent by print form)
    $from_date = date('Y-m-d', strtotime($this->input->post('from_date')));
    $to_date = date('Y-m-d', strtotime($this->input->post('to_date')));
    $group_no = $this->input->post('group_no');

    // Company info for header in print
    $data['company_records'] = $this->Setup_model->get_company_master_list();

    // Pass parameters to model
    $data['balances'] = $this->Accounts_model->get_balance_sheet_data($from_date, $to_date, $group_no);

    $data['from_date'] = $from_date;
    $data['to_date'] = $to_date;
    $data['group_no'] = $group_no;

    $data['title'] = "Print - Balance Sheet";
    $this->load->view('Print/print_balance_sheet_print', $data);  // Your print view file

    //  $this->load->view('Print/print_balance_sheet_print.php', $data);

  }
  public function balance_sheet_export()
  {
    $this->load->model('Accounts_model');

    $from_date = $this->input->post('from_date') ?? $this->input->get('from_date') ?? date('Y-m-01');
    $to_date = $this->input->post('to_date') ?? $this->input->get('to_date') ?? date('Y-m-d');
    $group_no = $this->input->post('group_no') ?? $this->input->get('group_no');

    //($from_date); exit;

    $balances = [];
    if (!empty($group_no)) {
      $balances = $this->Accounts_model->get_balance_sheet_data($from_date, $to_date, $group_no);
      //  print_r($balances);
    }

    // Export CSV (or you can do Excel with PhpSpreadsheet)
    $filename = "balance_sheet_{$group_no}_" . date('Ymd') . ".csv";

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    fputcsv($output, ['Group', 'Ledger', 'Opening Balance', 'Debit', 'Credit', 'Closing Balance']);

    $prev_group = '';
    foreach ($balances as $row) {
      if ($prev_group !== $row->group_name) {
        // Optional: write group name as a separate row or leave blank
        // fputcsv($output, [strtoupper($row->group_name)]);
        $prev_group = $row->group_name;
      }
      fputcsv($output, [
        '',
        $row->account_name,
        number_format($row->opening_balance, 2),
        number_format($row->debit, 2),
        number_format($row->credit, 2),
        number_format($row->closing_balance, 2)
      ]);
    }
    fclose($output);
    exit;
  }

  public function balance_sheet_bsg()
  {
    $this->load->helper('form');
    $this->load->model('Accounts_model');

    // Get POST or default dates
    $from_date = $this->input->post('from_date') ? date('Y-m-d', strtotime($this->input->post('from_date'))) : date('Y-m-01');
    $to_date = $this->input->post('to_date') ? date('Y-m-d', strtotime($this->input->post('to_date'))) : date('Y-m-d');
    $group_no = $this->input->post('group_no');

    // Fetch groups for dropdown
    $data['groups'] = $this->db->select('group_no, group_name')
      ->from('account_group')
      ->order_by('group_name', 'ASC')
      ->get()
      ->result();

    // Pass form data back to view
    $data['from_date'] = $from_date;
    $data['to_date'] = $to_date;
    $data['group_no'] = $group_no;

    // Get balance sheet data only if group selected
    $data['balances'] = [];
    if ($this->input->method() === 'post' && !empty($group_no)) {
      $data['balances'] = $this->Accounts_model->get_balance_sheet_data($from_date, $to_date, $group_no);
    }

    $data['title'] = "Report - Balance Sheet";
    $data['main_content'] = 'Reports/account/balance_sheet_drill_view';  // Your view file
    $this->load->view('includes/template', $data);
  }

  private function validate_date($date)
  {
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date);
  }
public function trial_balance($from = null, $to = null)
{
    $data['title'] = 'Trial Balance';
    
    // Support path segments (from_date/to_date), POST, or fallback to current year/date
    $from = $from ?? $this->input->post('from_date') ?? date('Y-01-01');
    $to   = $to   ?? $this->input->post('to_date')   ?? date('Y-m-d');
    
    // Convert DD-MM-YYYY format from JS redirect to YYYY-MM-DD for DB queries
    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $from)) {
        $from = date('Y-m-d', strtotime($from));
    }
    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $to)) {
        $to = date('Y-m-d', strtotime($to));
    }

    $branch_id = $this->input->post('branch_id');

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');

    $data['from_date']   = $from;
    $data['to_date']     = $to;
    $data['branch_id']   = $branch_id;
    $data['branch_list'] = $this->Company_model->get_all_branches() ?? [];

    $data['trial_data'] = $this->Accounts_model->get_tally_trial_balance($from, $to, $branch_id) ?? [];

    $data['main_content'] = 'Accounts/trial_balance_view';
    $this->load->view('includes/template', $data);
}

public function trial_balance_export()
{
    $from_date = $this->input->post('from_date') ?: date('Y-01-01');
    $to_date   = $this->input->post('to_date')   ?: date('Y-m-d');
    $branch_id = $this->input->get('branch_id')  ?? $this->input->post('branch_id');

    $this->load->model('Accounts_model');
    $trial_balance_data = $this->Accounts_model->get_tally_trial_balance($from_date, $to_date, $branch_id) ?? [];

    // Output headers for Excel download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Trial_Balance_" . date('Ymd') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Table Header matched to 7-column layout (Opening, Transactions, Closing)
    echo "<table border='1'>";
    echo "<tr><th colspan='7' style='font-size:16px; font-weight:bold;'>Trial Balance</th></tr>";
    echo "<tr><th colspan='7'>Period: " . date('d-M-Y', strtotime($from_date)) . " to " . date('d-M-Y', strtotime($to_date)) . "</th></tr>";
    echo "<tr style='background:#1a1a1a; color:#ffffff; text-align:center;'>";
    echo "<th rowspan='2' style='vertical-align:middle;'>Particulars</th>";
    echo "<th colspan='2'>Opening Balance</th>";
    echo "<th colspan='2'>Transactions</th>";
    echo "<th colspan='2'>Closing Balance</th>";
    echo "</tr>";
    echo "<tr style='background:#1a1a1a; color:#ffffff; text-align:center;'>";
    echo "<th>Debit</th><th>Credit</th>";
    echo "<th>Debit</th><th>Credit</th>";
    echo "<th>Debit</th><th>Credit</th>";
    echo "</tr>";

    if (!empty($trial_balance_data)) {
        // Group rows by group_name
        $grouped = [];
        foreach ($trial_balance_data as $row) {
            $g_name = !empty($row['group_name']) ? $row['group_name'] : 'General Accounts';
            $grouped[$g_name][] = $row;
        }

        $grand_op_dr = 0; $grand_op_cr = 0;
        $grand_tr_dr = 0; $grand_tr_cr = 0;
        $grand_cl_dr = 0; $grand_cl_cr = 0;

        foreach ($grouped as $group_name => $rows) {
            $grp_op_dr = 0; $grp_op_cr = 0;
            $grp_tr_dr = 0; $grp_tr_cr = 0;
            $grp_cl_dr = 0; $grp_cl_cr = 0;

            // Group Header
            echo "<tr style='background:#e2e3e5; font-weight:bold;'>";
            echo "<td colspan='7'>" . htmlspecialchars($group_name) . "</td>";
            echo "</tr>";

            foreach ($rows as $row) {
                $op    = (float)($row['opening_balance'] ?? 0);
                $op_dr = ($op > 0) ? $op : 0;
                $op_cr = ($op < 0) ? abs($op) : 0;

                $tr_dr = (float)($row['period_debit'] ?? 0);
                $tr_cr = (float)($row['period_credit'] ?? 0);

                $net_closing = $op + $tr_dr - $tr_cr;
                $cl_dr = ($net_closing > 0) ? $net_closing : 0;
                $cl_cr = ($net_closing < 0) ? abs($net_closing) : 0;

                $grp_op_dr += $op_dr; $grp_op_cr += $op_cr;
                $grp_tr_dr += $tr_dr; $grp_tr_cr += $tr_cr;
                $grp_cl_dr += $cl_dr; $grp_cl_cr += $cl_cr;

                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['account_name'] ?? '') . "</td>";
                echo "<td align='right'>" . ($op_dr ? number_format($op_dr, 2) : '-') . "</td>";
                echo "<td align='right'>" . ($op_cr ? number_format($op_cr, 2) : '-') . "</td>";
                echo "<td align='right'>" . ($tr_dr ? number_format($tr_dr, 2) : '-') . "</td>";
                echo "<td align='right'>" . ($tr_cr ? number_format($tr_cr, 2) : '-') . "</td>";
                echo "<td align='right'>" . ($cl_dr ? number_format($cl_dr, 2) : '-') . "</td>";
                echo "<td align='right'>" . ($cl_cr ? number_format($cl_cr, 2) : '-') . "</td>";
                echo "</tr>";
            }

            // Group Totals
            echo "<tr style='font-weight:bold; background:#f8f9fa;'>";
            echo "<td>Total for " . htmlspecialchars($group_name) . "</td>";
            echo "<td align='right'>" . number_format($grp_op_dr, 2) . "</td>";
            echo "<td align='right'>" . number_format($grp_op_cr, 2) . "</td>";
            echo "<td align='right'>" . number_format($grp_tr_dr, 2) . "</td>";
            echo "<td align='right'>" . number_format($grp_tr_cr, 2) . "</td>";
            echo "<td align='right'>" . number_format($grp_cl_dr, 2) . "</td>";
            echo "<td align='right'>" . number_format($grp_cl_cr, 2) . "</td>";
            echo "</tr>";

            $grand_op_dr += $grp_op_dr; $grand_op_cr += $grp_op_cr;
            $grand_tr_dr += $grp_tr_dr; $grand_tr_cr += $grp_tr_cr;
            $grand_cl_dr += $grp_cl_dr; $grand_cl_cr += $grp_cl_cr;
        }

        // Grand Total
        echo "<tr style='font-weight:bold; background:#343a40; color:#ffffff;'>";
        echo "<td>Grand Total</td>";
        echo "<td align='right'>" . number_format($grand_op_dr, 2) . "</td>";
        echo "<td align='right'>" . number_format($grand_op_cr, 2) . "</td>";
        echo "<td align='right'>" . number_format($grand_tr_dr, 2) . "</td>";
        echo "<td align='right'>" . number_format($grand_tr_cr, 2) . "</td>";
        echo "<td align='right'>" . number_format($grand_cl_dr, 2) . "</td>";
        echo "<td align='right'>" . number_format($grand_cl_cr, 2) . "</td>";
        echo "</tr>";
    } else {
        echo "<tr><td colspan='7' align='center'>No data available for export.</td></tr>";
    }

    echo "</table>";
    exit;
}

 public function trial_balance_print()
{
    $this->load->model('Accounts_model');
    $this->load->model('Setup_model');

    // Get dates
    $from_date = $this->input->get('from_date') ?? $this->input->post('from_date');
    $to_date   = $this->input->get('to_date') ?? $this->input->post('to_date');
    $branch_id = $this->input->get('branch_id') ?? $this->input->post('branch_id');

    // Default today
    if (empty($from_date)) {
        $from_date = date('Y-m-d');
    }

    if (empty($to_date)) {
        $to_date = date('Y-m-d');
    }

    // Validate dates
    $from = DateTime::createFromFormat('Y-m-d', $from_date);
    $to   = DateTime::createFromFormat('Y-m-d', $to_date);

    if (!$from || !$to) {
        show_error('Invalid date format');
    }

    // DB format
    $from_for_db = $from->format('Y-m-d');
    $to_for_db   = $to->format('Y-m-d');

    // Fetch report data with branch filter
    $data['accounts'] = $this->Accounts_model->get_account_trial_balance(
        $from_for_db,
        $to_for_db,
        $branch_id
    );

    $data['group_totals'] = $this->Accounts_model->get_group_totals(
        $from_for_db,
        $to_for_db,
        $branch_id
    );

    // Pass values to view
    $data['from_date'] = $from->format('d-m-Y');
    $data['to_date']   = $to->format('d-m-Y');
    $data['branch_id'] = $branch_id;

    // $data['company_records'] = $this->Setup_model->get_company_master_list();

    $this->load->view('Print/trial_balance_print_view', $data);
}
  function add_expense()
  {
    // in use
    $data['title'] = "Expense/payment Entry";

    $data['ledger_id'] = $this->input->post('occupier_id');
    $d1 = date('Y-m-d');
    $data['opening_bal'] = '';

    $this->load->model('Accounts_model');
    $data['account_records'] = $this->Accounts_model->get_account_group_list();

    $this->load->model('Accounts_model');
    $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();
    $this->load->model('Company_model');
    $data['branch_list'] = $this->Company_model->get_all_branches();
    $this->load->model('Currency_model');
    $data['currency_list']      = $this->Currency_model->get_all_currency_list();
    $this->load->model('Hr_model');
		$data['employees'] = $this->Hr_model->get_employee_list(); 

    $data['sundry_detors_records'] = $this->Accounts_model->get_all_general_ledger_accounts(); //all ledgers
    $data['receipt_Creditors'] = $this->Accounts_model->get_all_general_ledger_accounts(); //bank

    $data['main_content'] = 'Accounts/expense_add.php';
    $this->load->view('includes/template', $data);
  }

 function add_expense_details()
{
    $data['title'] = "Payment Entry";
    $this->load->helper('account');

    $voucher_date = date('Y-m-d', strtotime($this->input->post('v_date')));
    $branch_id    = $this->input->post('branch_id');

    if (($period_err = voucher_period_error($this->input->post('v_date'), $branch_id)) !== '') {
        $this->session->set_flashdata(
            'error',
            $period_err
        );
        redirect('accounts/add_expense');
        return;
    }

    $this->load->model('Accounts_model');

    $id = $this->Accounts_model->add_new_expense_data();
    if ($id) {
        $this->load->model('Voucher_post_model');
        $pv = $this->db->select('voucher_code, voucher_type')->get_where('voucher_transaction', ['voucher_id' => (int) $id])->row();
        if ($pv) $this->Voucher_post_model->fix_rounding($pv->voucher_code, $pv->voucher_type);
    }

    // Debug
    log_message('error', 'add_new_expense_data returned: ' . print_r($id, true));

    if ($id !== false && $id !== null && $id !== '') {
        $this->session->set_flashdata('success', 'Record Successfully Saved');
        redirect('accounts/view_payment_list');
        return;
    }

    // If save function returns false
    $this->session->set_flashdata('error', 'Expense was not saved.');
    redirect('accounts/add_expense');
    return;
}
  function tax_reports()
  { // in use
    $this->load->model('Accounts_model');
    $data['title'] = "VAT report";

    // Set default date range: first day of current month to today
    $data['from_date'] = date('Y-m-01'); // First day of current month
    $data['to_date']   = date('Y-m-d');  // Today's date

    $this->load->model('Company_model');
    $data['branch_list']  = $this->Company_model->get_all_branches();
    $data['main_content'] = 'Reports/account/tax_report';
    $this->load->view('includes/template', $data);
  }
 
  public function tax_report_details()
{
    $this->load->model('Accounts_model');
    $this->load->model('Sales_model');
    $this->load->model('Purchase_Model');

    list($from_date_db, $to_date_db) = $this->parse_date_range();
    $report_type = $this->input->post('report_type') ?: 'fta';

    if ($report_type == 'fta') {
        $data = $this->_vat201_data($from_date_db, $to_date_db, $this->input->post('branch_id'), $this->input->post('basis'));
        $this->load->view('Reports/account/vat_return_fta', $data);
        return;
    }

    if ($report_type == 'summary') {
        $data['sales_records']    = $this->Sales_model->get_tax_summary($from_date_db, $to_date_db);
        $data['purchase_summary'] = $this->Purchase_Model->get_purchase_vat_summary($from_date_db, $to_date_db);
        $data['voucher_summary']  = $this->Accounts_model->get_purchase_vat_summary($from_date_db, $to_date_db);
        $view_name                = 'Reports/account/tax_report_summary';
    } else {
        $data['sales_records']    = $this->Sales_model->get_tax_detailed($from_date_db, $to_date_db);
        $data['purchase_records'] = $this->Purchase_Model->get_purchase_vat_details($from_date_db, $to_date_db);
        $data['voucher_records']  = $this->Accounts_model->get_voucher_vat_details($from_date_db, $to_date_db);
        $view_name                = 'Reports/account/tax_report_detailed';
    }

    $data['from_date']   = $from_date_db;
    $data['to_date']     = $to_date_db;
    $data['report_type'] = $report_type;
    $data['title']       = "Tax Report";

    // Fix: Render only the view partial directly for AJAX requests
    if ($this->input->is_ajax_request()) {
        $this->load->view($view_name, $data);
    } else {
        $data['main_content'] = $view_name;
        $this->load->view('includes/template', $data);
    }
}

// UAE FTA VAT 201 figures; screen, print and Excel use the same data
private function _vat201_data($from, $to, $branch_id, $basis)
{
    $this->load->model('Vat_return_model');
    $data = $this->Vat_return_model->get_vat201($from, $to, (int) $branch_id, $basis === 'customer' ? 'customer' : 'branch');
    $data['title'] = 'VAT Return (FTA VAT 201)';
    return $data;
}

private function _vat_query_dates()
{
    $from = $this->input->get('from_date');
    $to   = $this->input->get('to_date');
    return array(
        $from ? date('Y-m-d', strtotime(str_replace('/', '-', $from))) : date('Y-m-01'),
        $to   ? date('Y-m-d', strtotime(str_replace('/', '-', $to)))   : date('Y-m-d'),
    );
}

// Print of the VAT 201 return on the branch letterhead
public function print_vat_return()
{
    list($from, $to) = $this->_vat_query_dates();
    $data = $this->_vat201_data($from, $to, $this->input->get('branch_id'), $this->input->get('basis'));
    $data['show_details'] = $this->input->get('details') === '1';
    $this->load->view('Print/print_vat_return_fta', $data);
}

private function parse_date_range()
{
    $from_input = $this->input->post('from') ?: $this->input->post('from_date');
    $to_input   = $this->input->post('to')   ?: $this->input->post('to_date');

    $from = $from_input ? date('Y-m-d', strtotime(str_replace('/', '-', $from_input))) : date('Y-m-01');
    $to   = $to_input   ? date('Y-m-d', strtotime(str_replace('/', '-', $to_input)))   : date('Y-m-d');

    return [$from, $to];
}

public function view_cash_flow()
{
    $from_date_input = $this->input->post('from_date');
    $to_date_input   = $this->input->post('to_date');
    $branch_id       = $this->input->post('branch_id');

    $from_date = $from_date_input
        ? DateTime::createFromFormat('d-m-Y', $from_date_input)->format('Y-m-d')
        : date('Y-m-01');

    $to_date = $to_date_input
        ? DateTime::createFromFormat('d-m-Y', $to_date_input)->format('Y-m-d')
        : date('Y-m-t');

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');

    $data['branch_list'] = $this->Company_model->get_all_branches();
    $data['branch_id'] = $branch_id;

    // ✅ PASS branch_id here
    $data['cashflow_summary'] =
        $this->Accounts_model->get_cashflow_summary($from_date, $to_date, $branch_id);

    $totals = ['inflows' => 0, 'outflows' => 0, 'net' => 0];
    foreach ($data['cashflow_summary'] as $row) {
        $totals['inflows'] += $row->cash_inflows;
        $totals['outflows'] += $row->cash_outflows;
        $totals['net'] += $row->net_cashflow;
    }

    $data['totals'] = $totals;
    $data['title'] = 'Cashflow Statement';

    $data['from_date'] = $from_date_input ?? date('d-m-Y', strtotime('first day of this month'));
    $data['to_date']   = $to_date_input ?? date('d-m-Y', strtotime('last day of this month'));

    $data['main_content'] = 'Reports/account/cashflow_report';
    $this->load->view('includes/template', $data);
}
public function drilldown_cash_flow()
{
    $account_id = $this->input->get('account_id');
    $from_input = $this->input->get('from');
    $to_input   = $this->input->get('to');
    $branch_id  = $this->input->get('branch_id');

    // Standardize date formats to Y-m-d for database querying
    $from = $from_input ? DateTime::createFromFormat('d-m-Y', $from_input)->format('Y-m-d') : date('Y-m-01');
    $to   = $to_input   ? DateTime::createFromFormat('d-m-Y', $to_input)->format('Y-m-d')   : date('Y-m-t');

    // Fetch transactions (reusing existing balance sheet drilldown logic or querying voucher_transaction)
    $this->load->model('Accounts_model');
    $data['transactions'] = $this->Accounts_model->get_ledger_transactions($account_id, $from, $to, $branch_id);

    // Return HTML table representation to display inside #drillContent
    $this->load->view('Reports/account/drilldown_modal_content', $data);
}

  public function print_cashflow_report()
  {
    $this->load->model('Accounts_model');
    $this->load->model('Setup_model');

    $company_records = $this->Setup_model->get_company_master_list();

    $from_date = $this->input->get('from_date') ?? date('d-m-Y', strtotime('first day of this month'));
    $to_date = $this->input->get('to_date') ?? date('d-m-Y', strtotime('last day of this month'));


    $from_date_db = DateTime::createFromFormat('d-m-Y', $from_date)->format('Y-m-d');
    $to_date_db = DateTime::createFromFormat('d-m-Y', $to_date)->format('Y-m-d');
$branch_id = $this->input->post('branch_id') ?? $this->input->get('branch_id');

    $cashflow_summary = $this->Accounts_model->get_cashflow_summary($from_date_db, $to_date_db, $branch_id);

    // Calculate totals
    $totals = ['inflows' => 0, 'outflows' => 0, 'net' => 0];
    foreach ($cashflow_summary as $row) {
      $totals['inflows'] += $row->cash_inflows;
      $totals['outflows'] += $row->cash_outflows;
      $totals['net'] += $row->net_cashflow;
    }

    // Prepare data array to pass to view
    $data = [
      'company_records' => $company_records,
      'cashflow_summary' => $cashflow_summary,
      'totals' => $totals,
      'from_date' => $from_date,
      'to_date' => $to_date,
      'title' => 'Cashflow Report - Print View'
    ];

    $this->load->view('Print/print_cashflow_report', $data);
  }


  function vat_report()
  { // in use
    $this->load->model('Accounts_model');
    $data['title'] = "VAT report";

    // Set default date range: first day of current month to today
    $data['from_date'] = date('Y-m-01'); // First day of current month
    $data['to_date']   = date('Y-m-d');  // Today's date

    $this->load->model('Company_model');
    $data['branch_list']  = $this->Company_model->get_all_branches();
    $data['main_content'] = 'Reports/account/tax_report';
    $this->load->view('includes/template', $data);
  }

  public function delete_account_group($id)
{
    $this->load->model('Accounts_model');

    $this->Accounts_model->delete_account_group($id);

    $this->session->set_flashdata('msg', 'Deleted successfully');
    redirect('Accounts/account_group_list');
}
public function drilldown_balance_sheet()
{
    $account_id = $this->input->get('account_id');
    $from_param = $this->input->get('from');
    $to_param   = $this->input->get('to');
    $branch_id  = $this->input->get('branch_id');

    // Convert date string safely using DateTime
    $from = !empty($from_param) ? date('Y-m-d', strtotime($from_param)) : date('Y-01-01');
    $to   = !empty($to_param)   ? date('Y-m-d', strtotime($to_param))   : date('Y-m-d');

    $this->db->select('vt.voucher_date, vt.voucher_code, vt.narration, vt.drcr_type, vt.amount');
    $this->db->from('voucher_transaction vt');
    $this->db->where('vt.account_id', $account_id);
    $this->db->where('vt.cancel', 0);
    
    // Exact date boundary matching (including end-of-day timestamps)
    $this->db->where('vt.voucher_date >=', $from . ' 00:00:00');
    $this->db->where('vt.voucher_date <=', $to . ' 23:59:59');

    // Optional branch filter if a specific branch was selected
    if (!empty($branch_id)) {
        $this->db->where('vt.branch_id', $branch_id);
    }

    $this->db->order_by('vt.voucher_date', 'ASC');
    $transactions = $this->db->get()->result();

    $html = '<table class="table table-bordered table-striped" style="font-size:12px;">';
    $html .= '<thead><tr><th>Date</th><th>Voucher No</th><th>Narration</th><th class="text-right">Debit</th><th class="text-right">Credit</th></tr></thead><tbody>';

    if (empty($transactions)) {
        $html .= '<tr><td colspan="5" class="text-center">No transactions found for this period.</td></tr>';
    } else {
        foreach ($transactions as $tx) {
            $dr = ($tx->drcr_type === 'Dr') ? number_format((float)$tx->amount, 2) : '-';
            $cr = ($tx->drcr_type === 'Cr') ? number_format((float)$tx->amount, 2) : '-';
            
            $html .= '<tr>';
            $html .= '<td>' . date('d-M-Y', strtotime($tx->voucher_date)) . '</td>';
            $html .= '<td>' . htmlspecialchars((string)$tx->voucher_code) . '</td>';
            $html .= '<td>' . htmlspecialchars((string)($tx->narration ?? '')) . '</td>';
            $html .= '<td class="text-right">' . $dr . '</td>';
            $html .= '<td class="text-right">' . $cr . '</td>';
            $html .= '</tr>';
        }
    }
    $html .= '</tbody></table>';

    echo $html;
}
 public function drilldown()
{
    $data['title'] = "";

    $account_id = $this->input->get('account_id');
    $from       = $this->input->get('from');
    $to         = $this->input->get('to');
$branch_id  = $this->input->get('branch_id');

$data['branch_id'] = $branch_id;
    // Safety defaults
    if(empty($from)) $from = date('Y-m-01');
    if(empty($to))   $to   = date('Y-m-d');

    $data['from'] = $from;
    $data['to']   = $to;

        $this->load->model('Accounts_model');


$data['ledgers'] = $this->Accounts_model->get_ledger_transactions($account_id, $from, $to, $branch_id);

    $data['main_content'] = 'Reports/account/drilldown';
    $this->load->view('includes/template', $data);
}

public function daily_transaction_report()
{
    $data['title'] = "Daily Transaction Report (Day Book)";

    $from_date_input = $this->input->post('from_date');
    $to_date_input   = $this->input->post('to_date');
    $branch_id       = $this->input->post('branch_id');

    if (!empty($from_date_input)) {
        $from_date = date('Y-m-d', strtotime($from_date_input));
    } else {
        $from_date = date('Y-m-01');
    }

    if (!empty($to_date_input)) {
        $to_date = date('Y-m-d', strtotime($to_date_input));
    } else {
        $to_date = date('Y-m-t');
    }

    $this->load->model('Accounts_model');
    $this->load->model('Company_model');

    $data['branch_list'] = $this->Company_model->get_all_branches();
    $data['branch_id']   = $branch_id;

    // ✅ pass branch_id
    $data['daybook_records'] =
        $this->Accounts_model->get_daybook($from_date, $to_date, $branch_id);

    // TOTALS
    $total_dr = 0;
    $total_cr = 0;

    if (!empty($data['daybook_records'])) {
        foreach ($data['daybook_records'] as $row) {

            $dr = (in_array(strtolower($row->drcr_type), ['dr','debit'])) ? $row->amount : 0;
            $cr = (in_array(strtolower($row->drcr_type), ['cr','credit'])) ? $row->amount : 0;

            $total_dr += $dr;
            $total_cr += $cr;
        }
    }

    $data['totals'] = [
        'debit' => $total_dr,
        'credit' => $total_cr,
        'net' => $total_dr - $total_cr
    ];

    $data['from_date'] = $from_date;
    $data['to_date']   = $to_date;

    $data['main_content'] = 'Reports/account/day_book_report';
    $this->load->view('includes/template', $data);
}

function add_expense_entry()
  { //in use
    $data['title'] = "Add Expense Entry";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] = $this->Accounts_model->get_general_ledger_accounts('Expense', '');
    $data['credit_records'] = $this->Accounts_model->get_general_ledger_accounts('Liabilities', '');
    $this->load->model('Company_model');
    $data['branch_list']    = $this->Company_model->get_all_branches();

    $this->load->model('Currency_model');
  $data['currency_list']      = $this->Currency_model->get_all_currency_list();
   $this->load->model('Users_model');

    $data['account_records']   = $this->Accounts_model->get_account_group();
    $data['customer_records'] = $this->Accounts_model->get_customer_record();
     $data['supplier_records']  = $this->Users_model->get_supplier_list();

    $data['main_content'] = 'Accounts/expense_entry.php';
    $this->load->view('includes/template', $data);
  }

  function add_expense_entry_details()
  { //in use
    $data['title'] = "Expense Entry";
    $this->load->model('Accounts_model');
    $res = $this->Accounts_model->add_expense_entry();
    if (is_array($res)) {
      $this->session->set_flashdata('error', $res['error']);
      redirect('accounts/add_expense_entry');
      return;
    }
    $this->session->set_flashdata('success', 'Expense entry ' . $res . ' saved.');
    redirect('accounts/view_expense_entry_list');
  }

  function view_expense_entry_list()
  { //in use
    $data['title'] = "Expense Entry List";
    if ($this->input->post('from')) {
      $data['from'] = $this->input->post('from');
      $data['to'] = $this->input->post('to');
    } else {
      $data['from'] = date('Y-m-d');
      $data['to'] = date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['records'] = $this->Accounts_model->get_expense_entry_records($data['from'], $data['to']);
    $data['main_content'] = 'Accounts/expense_entry_list.php';
    $this->load->view('includes/template', $data);
  }

 public function get_invoice_return_items()
{
    $invoice_id = $this->input->post('invoice_id');

    if (empty($invoice_id)) {
        echo '<tr>
                <td colspan="8" class="text-center text-danger">
                    Invalid invoice ID.
                </td>
              </tr>';
        return;
    }

    $this->load->model('Sales_model');
    $items = $this->Sales_model->get_invoice_return_items($invoice_id);

    if (empty($items)) {
        echo '<tr>
                <td colspan="8" class="text-center">
                    No invoice items found.
                </td>
              </tr>';
        return;
    }

    foreach ($items as $row) {
   // ... inside your foreach ($items as $row) loop ...

$invoice_qty      = (float) $row->order_quantity;
$already_returned = (float) $row->already_returned;
$already_credited = (float) $row->already_credited;
$available_qty    = (float) $row->available_qty; // Now represents: returned_qty - cn_qty
$price            = (float) $row->unit_price;

/*
 * Disable if no returned quantity is available to be credited
 */
$disabled = ($available_qty <= 0) ? 'disabled' : '';
?>

<tr data-product-id="<?php echo (int) $row->product_id; ?>"
    data-available="<?php echo number_format($available_qty, 2, '.', ''); ?>">

    <!-- SELECT -->
    <td class="text-center">
        <input 
            type="checkbox" 
            class="return-product" 
            name="return_product[]" 
            value="<?php echo (int) $row->product_id; ?>" 
            <?php echo $disabled; ?> 
            onchange="update_return_total();"
        >
        <input 
            type="hidden" 
            name="return_invoice_id" 
            value="<?php echo (int) $invoice_id; ?>"
        >
    </td>

    <!-- PRODUCT NAME -->
    <td>
        <?php echo htmlspecialchars($row->item_name ?? '', ENT_QUOTES, 'UTF-8'); ?>
    </td>

    <!-- INVOICE QTY -->
    <td class="text-right">
        <?php echo number_format($invoice_qty, 2); ?>
    </td>

    <!-- RETURNED QTY -->
    <td class="text-right text-info">
        <?php echo number_format($already_returned, 2); ?>
    </td>

    <!-- AVAILABLE FOR CREDIT -->
    <td class="text-right text-success">
        <strong><?php echo number_format($available_qty, 2); ?></strong>
        <input 
            type="hidden" 
            name="available_qty[<?php echo (int) $row->product_id; ?>]" 
            value="<?php echo number_format($available_qty, 2, '.', ''); ?>"
        >
    </td>

    <!-- PRICE -->
    <td class="text-right">
        <?php echo number_format($price, 2); ?>
        <input 
            type="hidden" 
            name="return_price[<?php echo (int) $row->product_id; ?>]" 
            value="<?php echo number_format($price, 2, '.', ''); ?>"
        >
    </td>

    <!-- RETURN QTY -->
    <td>
        <input 
            type="number" 
            class="form-control form-control-sm return-qty" 
            name="return_qty[<?php echo (int) $row->product_id; ?>]" 
            value="0" 
            min="0" 
            max="<?php echo number_format($available_qty, 2, '.', ''); ?>" 
            step="0.01" 
            data-product-id="<?php echo (int) $row->product_id; ?>" 
            <?php echo $disabled; ?> 
            oninput="validate_return_qty(this); update_return_total();"
        >
    </td>

    <!-- LINE TOTAL -->
    <td>
        <input 
            type="text" 
            class="form-control form-control-sm return-line-total" 
            id="return_total_<?php echo (int) $row->product_id; ?>" 
            value="0.00" 
            readonly
        >
    </td>
</tr>
        <?php
    }
}
public function print_credit_note($voucher_id)
{
    // Load models
    $this->load->model('Accounts_model');
    $this->load->model('Sales_order_model');
    $this->load->model('Company_model');

    // Credit Note Master
    $credit_note = $this->Accounts_model->get_credit_note_master($voucher_id);
    $data['ledger_details'] = $this->Accounts_model->get_payment_ledger_details($voucher_id);

    if(empty($credit_note))
    {
        show_404();
    }

    // Original Invoice
    // credit notes can exist without an invoice: fall back to the note's branch and customer ledger
    $invoice_master = !empty($credit_note->invoice_id) ? $this->Accounts_model->get_invoice_return_master($credit_note->invoice_id) : array();
    if (!is_array($invoice_master)) $invoice_master = (array) $invoice_master;
    $branch_id   = !empty($credit_note->branch_id) ? $credit_note->branch_id : ($invoice_master['branch_id'] ?? 1);
    $customer_id = $invoice_master['invoice_customer'] ?? null;
    if (empty($customer_id) && !empty($credit_note->party_account_id)) {
        $gl = $this->db->select('customer_id')->get_where('general_ledger', ['account_id' => (int) $credit_note->party_account_id])->row();
        $customer_id = $gl ? $gl->customer_id : null;
    }

    // Branch & Customer
    $branch_details   = $this->Company_model->get_branch_by_id($branch_id);
    $customer_details = $this->Company_model->get_customer_by_id($customer_id);

    // Employee Details
    $prepared_by_id = $invoice_master['prepared_by'] ?? null;
    $received_by_id = $invoice_master['received_by'] ?? null;

    $prepared_by_name = '';
    $received_by_name = '';
    $prepared_signature = '';
    $received_signature = '';

    if (!empty($prepared_by_id)) {
        $prepared_emp = $this->Company_model->get_employee_by_id($prepared_by_id);
        $prepared_by_name = $prepared_emp->employee_name ?? '';
        $prepared_signature = $prepared_emp->signature_file ?? '';
    }

    if (!empty($received_by_id)) {
        $received_emp = $this->Company_model->get_employee_by_id($received_by_id);
        $received_by_name = $received_emp->employee_name ?? '';
        $received_signature = $received_emp->signature_file ?? '';
    }

    // Branch
    $data['branch_id']       = $branch_details->branch_id;
    $data['branch_name']     = $branch_details->branch_name;
    $data['branch_header']   = $branch_details->branch_header;
    $data['branch_footer']   = $branch_details->branch_footer;
    $data['branch_contact']  = $branch_details->branch_contact;
    $data['branch_email']    = $branch_details->branch_email;
    $data['branch_location'] = $branch_details->branch_location;
    $data['branch_address']  = $branch_details->branch_address;
    $data['branch_website']  = $branch_details->branch_web;
    $data['branch_trn']      = $branch_details->branch_trn;
    $data['branch_stamp']    = $branch_details->branch_stamp ?? '';

    // Customer
    // Customer
$data['customer_name']    = $customer_details->customer_name ?? '';
$data['customer_address'] = $customer_details->customer_address ?? '';
$data['customer_email']   = $customer_details->customer_email ?? '';
$data['contact_number']   = $customer_details->contact_number ?? '';
$data['emirate']          = $customer_details->emirate ?? '';
$data['customer_trn']     = $customer_details->customer_TR_no ?? '';
    // Employee
    $data['prepared_by_name']   = $prepared_by_name;
    $data['received_by_name']   = $received_by_name;
    $data['prepared_signature'] = $prepared_signature;
    $data['received_signature'] = $received_signature;

    // PDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('chroot', realpath('C:/xampp/htdocs/aladel_erp/public/'));

    $dompdf = new Dompdf($options);

    $data['headerPath'] = base_url(ltrim($branch_details->branch_header, '/'));
    $data['footerPath'] = base_url(ltrim($branch_details->branch_footer, '/'));

    // Data
    $data['credit_note'] = $credit_note;
    $data['invoice_master'] = $invoice_master;

    // Returned Items
    $data['credit_note_items'] = $this->Accounts_model->get_credit_note_items($credit_note->id);
// echo $this->db->last_query();exit;
    // Bank
    $data['invoice_bank_data'] = $this->Company_model
        ->get_branch_bank_by_branch_id_new($branch_id);

    // View
    $html = $this->load->view('Accounts/print/print_credit_note.php', $data, true);

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->stream("credit_note_".$credit_note->voucher_code.".pdf", array(
        "Attachment" => 0
    ));
}


public function print_voucher()
{
    $voucher_code = $this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$this->uri->segment(5).'/'.$this->uri->segment(6);

    $this->load->model('Setup_model');
    $this->load->model('Accounts_model');
    $this->load->model('Company_model');

    // Company Logo
    $data['logo_details'] = $this->Setup_model->get_company_master_list();

    // Voucher Header & Details
    $data['header']  = $this->Accounts_model->get_voucher_records($voucher_code);
    $data['details'] = $this->Accounts_model->get_account_group_name_details($voucher_code);

    if(empty($data['header']))
    {
        show_error("Voucher not found!");
    }

    // Voucher Title
    switch($data['header']->voucher_type)
    {
        case 'R':
            $data['title'] = 'RECEIPT VOUCHER';
            break;

        case 'P':
            $data['title'] = 'PAYMENT VOUCHER';
            break;

        case 'J':
            $data['title'] = 'JOURNAL VOUCHER';
            break;

        case 'N':
            $data['title'] = 'CONTRA VOUCHER';
            break;

        case 'D':
            $data['title'] = 'DEBIT NOTE';
            break;

        case 'C':
            $data['title'] = 'CREDIT NOTE';
            break;

        case 'EX':
            $data['title'] = 'EXPENSE VOUCHER';
            break;

        default:
            $data['title'] = 'VOUCHER';
            break;
    }

    // Branch Details
    $branch_details = $this->Company_model->get_branch_by_id($data['header']->branch_id);

    $data['branch_header'] = $branch_details->branch_header ?? '';
    $data['branch_footer'] = $branch_details->branch_footer ?? '';
    $data['branch_stamp']  = $branch_details->branch_stamp ?? '';

    $data['headerPath'] = !empty($data['branch_header']) ? base_url(ltrim($data['branch_header'], '/')) : '';
    $data['footerPath'] = !empty($data['branch_footer']) ? base_url(ltrim($data['branch_footer'], '/')) : '';

    // Prepared / Approved By
    $data['prepared_by_name'] = $data['header']->prepared_by_name ?? '';
    $data['approved_by_name'] = $data['header']->approved_by_name ?? '';

    $data['prepared_signature'] = $data['header']->prepared_signature ?? '';
    $data['approved_signature'] = $data['header']->approved_signature ?? '';

    $this->load->view('Accounts/print/print_voucher', $data);
}


public function export_balance_sheet()
{
    $from      = $this->input->get('from');
    $to        = $this->input->get('to');
    $branch_id = $this->input->get('branch_id');

    $this->load->model('Accounts_model');

    $data['assets'] = $this->Accounts_model->get_balance_sheet_assets($from, $to, $branch_id);
    $data['liabilities'] = $this->Accounts_model->get_balance_sheet_liabilities($from, $to, $branch_id);

    $data['from'] = $from;
    $data['to'] = $to;

    $this->load->view('accounts/export_balance_sheet_excel', $data);
}

public function export_tax_report()
{
    $this->load->model('Accounts_model');
    $this->load->model('Sales_model');
    $this->load->model('Purchase_Model');

    $from_date   = $this->input->get('from_date');
    $to_date     = $this->input->get('to_date');
    $report_type = $this->input->get('report_type');

    $from_date_db = date('Y-m-d', strtotime($from_date));
    $to_date_db   = date('Y-m-d', strtotime($to_date));

    if ($report_type == 'fta' || empty($report_type)) {
        $data = $this->_vat201_data($from_date_db, $to_date_db, $this->input->get('branch_id'), $this->input->get('basis'));
        $data['export'] = true;
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=VAT201_" . $from_date_db . "_" . $to_date_db . ".xls");
        echo '<html><head><meta charset="UTF-8"></head><body>';
        $this->load->view('Reports/account/vat_return_fta', $data);
        echo '</body></html>';
        return;
    }

    if ($report_type == 'summary') {

        $data['sales_records'] =
            $this->Sales_model->get_tax_summary($from_date_db, $to_date_db);

        $data['purchase_summary'] =
            $this->Purchase_Model->get_purchase_vat_summary($from_date_db, $to_date_db);

        $data['voucher_summary'] =
            $this->Accounts_model->get_purchase_vat_summary($from_date_db, $to_date_db);

        $view_file = 'Reports/account/tax_report_summary';

    } else {

        $data['sales_records'] =
            $this->Sales_model->get_tax_detailed($from_date_db, $to_date_db);

        $data['purchase_records'] =
            $this->Purchase_Model->get_purchase_vat_details($from_date_db, $to_date_db);

        $data['voucher_records'] =
            $this->Accounts_model->get_voucher_vat_details($from_date_db, $to_date_db);

        $view_file = 'Reports/account/tax_report_detailed';
    }


    $data['from_date'] = $from_date;
    $data['to_date'] = $to_date;
    $data['report_type'] = $report_type;


    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=VAT_Report.xls");


    // Load same report view
    $this->load->view($view_file, $data);
}

public function export_daybook()
{
    $html = $this->input->post('html');

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=DayBook_" . date('Ymd_His') . ".xls");

    echo '
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            table{
                border-collapse:collapse;
                width:100%;
            }
            table,th,td{
                border:1px solid #000;
            }
            th,td{
                padding:5px;
            }
            .amount{
                text-align:right;
            }
            .daybook-header{
                text-align:center;
                font-weight:bold;
                margin-bottom:10px;
            }
        </style>
    </head>
    <body>';

    echo $html;

    echo '</body></html>';
}

public function export_cashflow_report()
{
    $this->load->model('Accounts_model');

    $from_date = $this->input->get('from_date') ?? date('d-m-Y', strtotime('first day of this month'));
    $to_date   = $this->input->get('to_date') ?? date('d-m-Y', strtotime('last day of this month'));

    $from_date_db = DateTime::createFromFormat('d-m-Y', $from_date)->format('Y-m-d');
    $to_date_db   = DateTime::createFromFormat('d-m-Y', $to_date)->format('Y-m-d');

    $branch_id = $this->input->get('branch_id');

    $cashflow_summary = $this->Accounts_model->get_cashflow_summary(
        $from_date_db,
        $to_date_db,
        $branch_id
    );

    // Excel download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Cashflow_Report.xls");

    echo '<table border="1">';

    echo '
    <tr>
        <th colspan="6">Cash Flow Report</th>
    </tr>
    <tr>
        <th>Date</th>
        <th>Account Group</th>
        <th>Account Name</th>
        <th>Cash Inflows (Cr)</th>
        <th>Cash Outflows (Dr)</th>
        <th>Net Cashflow</th>
    </tr>';

    $total_inflows = 0;
    $total_outflows = 0;
    $total_net = 0;

    foreach ($cashflow_summary as $row) {

        $total_inflows += $row->cash_inflows;
        $total_outflows += $row->cash_outflows;
        $total_net += $row->net_cashflow;

        echo '
        <tr>
            <td>'.date('d-m-Y', strtotime($row->trx_date)).'</td>
            <td>'.$row->account_group.'</td>
            <td>'.$row->account_name.'</td>
            <td>'.$row->cash_inflows.'</td>
            <td>'.$row->cash_outflows.'</td>
            <td>'.$row->net_cashflow.'</td>
        </tr>';
    }

    echo '
    <tr>
        <th colspan="3">Total</th>
        <th>'.$total_inflows.'</th>
        <th>'.$total_outflows.'</th>
        <th>'.$total_net.'</th>
    </tr>';

    echo '</table>';
}

  function view_aging_report()
    {
      $data['title'] = "Aging Report";
      $data['from_date']=date('01-01-Y');
      $data['to_date']=date('31-12-Y');
      $data['account_id'] ="";
        $data['disable_bootstrap_datepicker'] = true;

      $this->load->model('Accounts_model');
      $data['account_ledgers']=$this->Accounts_model->get_all_general_ledger_accounts();
      
      $data['ledger_transaction_records'] ="";
      
      $data['main_content'] = 'Reports/account/view_aging_report';
      $this->load->view('includes/template', $data);
    }

function search_aging_details()
{
    $data['title'] = "Aging Report";

    $data['from_date'] = $this->input->post('from_date');
    $data['to_date']   = $this->input->post('to_date');

    $data['disable_bootstrap_datepicker'] = true;

    $this->load->model('Accounts_model');

    $data['aging_records'] = $this->Accounts_model->get_aging_report(
        $data['from_date'],
        $data['to_date']
    );

    $data['main_content'] = 'Reports/account/view_aging_report';

    $this->load->view('includes/template', $data);
}

public function print_aging_details()
{
    $from_date = $this->input->post('from_date');
    $to_date   = $this->input->post('to_date');

    $data['from_date'] = $from_date;
    $data['to_date']   = $to_date;

    $this->load->model('Accounts_model');

    $data['aging_records'] =
        $this->Accounts_model->get_aging_report(
            $from_date,
            $to_date
        );

    // head office letterhead (lowest branch id) and company details for the print
    $data['company'] = $this->db->get('company_master', 1)->row();
    $ho = $this->db->order_by('branch_id', 'ASC')->limit(1)->get('branch_master')->row();
    $data['company_trn'] = !empty($data['company']->company_trn) ? $data['company']->company_trn : ($ho ? $ho->branch_trn : '');
    $data['headerPath']  = ($ho && !empty($ho->branch_header)) ? base_url(ltrim($ho->branch_header, './')) : '';
    $data['footerPath']  = ($ho && !empty($ho->branch_footer)) ? base_url(ltrim($ho->branch_footer, './')) : '';

    $this->load->view(
        'Reports/account/print_aging_report',
        $data
    );
}


public function export_aging_details()
{
    $from_date = $this->input->post('from_date');
    $to_date   = $this->input->post('to_date');

    $data['from_date'] = $from_date;
    $data['to_date']   = $to_date;

    $this->load->model('Accounts_model');

    $data['aging_records'] = $this->Accounts_model->get_aging_report(
        $from_date,
        $to_date
    );

    $this->load->view(
        'Reports/account/export_aging_report',
        $data
    );
}

public function ajax_drilldown()
{
    $account_id = $this->input->post('account_id');
    $from_raw   = $this->input->post('from');
    $to_raw     = $this->input->post('to');

    // Standardize dates to Y-m-d for database query
    $from = date('Y-m-d', strtotime($from_raw));
    $to   = date('Y-m-d', strtotime($to_raw));
    $branch_id = $this->input->post('branch_id');

    $this->load->model('Accounts_model');
    
    // Fetch ledger transactions (ensure you have this method in Accounts_model)
    $data['transactions'] = $this->Accounts_model->get_ledger_transactions($account_id, $from, $to, $branch_id);
// echo $this->db->last_query();exit;
    // Return partial view HTML
    $this->load->view('Reports/account/ajax_drilldown_view', $data);
}


public function print_profit_and_loss()
{
    $this->load->model('Accounts_model');

    $from = $this->input->post('from');
    $to = $this->input->post('to');
    $branch_id = $this->input->post('branch_id');

    // Safety
    if (empty($from)) {
        $from = date('Y-m-01');
    }

    if (empty($to)) {
        $to = date('Y-m-d');
    }

    /*
     * Get report data
     */
    $data['income'] = $this->Accounts_model->get_income(
        $from,
        $to,
        $branch_id
    );

    $data['expense'] = $this->Accounts_model->get_expense(
        $from,
        $to,
        $branch_id
    );

    /*
     * Totals
     */
    $data['total_income'] = array_sum(
        array_map(function ($row) {
            return (float)$row->total;
        }, $data['income'])
    );

    $data['total_expense'] = array_sum(
        array_map(function ($row) {
            return abs((float)$row->total);
        }, $data['expense'])
    );

    /*
     * Net Profit / Loss
     */
    $data['net_profit'] =
        $data['total_income'] - $data['total_expense'];

    /*
     * Dates
     */
    $data['from'] = $from;
    $data['to'] = $to;
    $data['branch_id'] = $branch_id;

    /*
     * Separate print view
     */
    $this->load->view(
        'Reports/account/print_profit_loss',
        $data
    );
}

public function export_profit_and_loss()
{
    $this->load->model('Accounts_model');

    $from = $this->input->post('from');
    $to = $this->input->post('to');
    $branch_id = $this->input->post('branch_id');

    if (empty($from)) {
        $from = date('Y-m-01');
    }

    if (empty($to)) {
        $to = date('Y-m-d');
    }

    // Get report data
    $data['income'] = $this->Accounts_model->get_income(
        $from,
        $to,
        $branch_id
    );

    $data['expense'] = $this->Accounts_model->get_expense(
        $from,
        $to,
        $branch_id
    );

    // Totals
    $data['total_income'] = array_sum(
        array_map(function ($row) {
            return (float)$row->total;
        }, $data['income'])
    );

    $data['total_expense'] = array_sum(
        array_map(function ($row) {
            return abs((float)$row->total);
        }, $data['expense'])
    );

    // Net Profit / Loss
    $data['net_profit'] =
        $data['total_income'] - $data['total_expense'];

    $data['from'] = $from;
    $data['to'] = $to;
    $data['branch_id'] = $branch_id;

    // Load separate Excel view
    $this->load->view(
        'Reports/account/export_profit_loss',
        $data
    );
}

public function add_ledger_account()
{
    $this->load->model('Accounts_model');

    $insert_id = $this->Accounts_model->add_general_leadger_account();

    if ($insert_id) {

        $account = $this->db
            ->where('account_id', $insert_id)
            ->get('general_ledger')
            ->row();

        if ($account) {

            echo json_encode([
                'status'       => 'success',
                'account_id'   => $insert_id,
                'account_name' => $account->account_name
            ]);

        } else {

            echo json_encode([
                'status'  => 'error',
                'message' => 'Account created but details could not be retrieved'
            ]);
        }

    } else {

        echo json_encode([
            'status'  => 'error',
            'message' => 'Account could not be created'
        ]);
    }

    exit;
} 
// List Financial Years
    public function financial_year_list()
    {
        $data['title']        = 'Financial Year List';
        $this->load->model('Accounts_model');
        $data['year_records'] = $this->Accounts_model->get_financial_year_list();
        $data['main_content'] = 'Accounts/financial_year_list.php';
        $this->load->view('includes/template', $data);
    }

    // View Add Form
    public function view_financial_year_form()
    {
        $data['title']       = 'Add Financial Year';
        $this->load->model('Company_model');
        $data['branch_list']  = $this->Company_model->get_all_branches();
        $data['main_content'] = 'Accounts/financial_year_add.php';
        $this->load->view('includes/template', $data);
    }

    // Save New Financial Year
    public function add_financial_year()
    {
        $branch_id  = $this->input->post('branch_id') ? (int)$this->input->post('branch_id') : 0;
        $start_date = date('Y-m-d', strtotime($this->input->post('start_date')));
        $end_date   = date('Y-m-d', strtotime($this->input->post('end_date')));
$this->load->model('Accounts_model');
        if (strtotime($start_date) >= strtotime($end_date)) {
            $this->session->set_flashdata('error', 'Start Date must be earlier than End Date.');
            redirect('Accounts/view_financial_year_form');
            return;
        }

        // Check date overlap against active database periods
        if ($this->Accounts_model->check_fy_overlap($branch_id, $start_date, $end_date)) {
            $this->session->set_flashdata('error', 'Financial year dates overlap with an existing period.');
            redirect('Accounts/view_financial_year_form');
            return;
        }

        $inserted = $this->Accounts_model->save_financial_year();
        if ($inserted) {
            $this->session->set_flashdata('success', 'Financial Year Created Successfully');
        } else {
            $this->session->set_flashdata('error', 'Unable to Create Financial Year');
        }
        redirect('Accounts/financial_year_list');
    }

    // AJAX Toggle Open / Closed Status
    public function toggle_financial_year_status()
    {
        $this->load->model('Accounts_model');
        $id     = (int) $this->input->post('fy_id');
        $status = $this->input->post('status') === 'closed' ? 'closed' : 'open';

        // re-opening also removes the year's closing entry
        $res = $this->Accounts_model->update_fy_status($id, $status);

        echo json_encode([
            'status'  => $res['ok'],
            'message' => $res['msg']
        ]);
    }

    // Financial Year Closing View & Processing
    public function close_financial_year()
    {
        $data['title'] = "Financial Year Closing";

        $this->load->model('Accounts_model');

        if ($this->input->post()) {
            // dates and branch come from the financial year itself; only the year and the
            // retained earnings ledger are taken from the form
            $res = $this->Accounts_model->process_year_end_close(
                (int) $this->input->post('year_id'),
                null,
                null,
                (int) $this->input->post('retained_earnings_acc_id')
            );

            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['msg']);
            redirect('Accounts/close_financial_year');
            return;
        }

        $this->load->model('Company_model');
        $branches = array();
        foreach ($this->Company_model->get_all_branches() as $b) $branches[(int) $b->branch_id] = $b->branch_name;
        $data['branch_names']    = $branches;
        $data['equity_accounts'] = $this->Accounts_model->get_equity_accounts();
        $data['financial_years'] = $this->db->order_by('start_date', 'ASC')->get_where('financial_years', ['status' => 'open'])->result();
        $data['main_content']   = 'Accounts/close_financial_year.php';
        $this->load->view('includes/template', $data);
    }

    // JSON preview for the closing form: what the year-end entry will transfer
    public function year_close_preview()
    {
        $this->load->model('Accounts_model');
        $fy = $this->db->get_where('financial_years', ['id' => (int) $this->input->get('year_id')])->row();
        if (!$fy) {
            echo json_encode(['ok' => false, 'msg' => 'Financial year not found.']);
            return;
        }

        $reason  = $this->Accounts_model->get_year_close_block_reason($fy);
        $preview = $this->Accounts_model->get_year_close_preview(
            date('Y-m-d', strtotime($fy->start_date)),
            date('Y-m-d', strtotime($fy->end_date)),
            (int) $fy->branch_id
        );

        $lines = [];
        foreach ($preview['ledgers'] as $l) {
            // the closing entry reverses each ledger's balance
            $lines[] = ['name' => $l->account_name, 'dr' => $l->net < 0 ? abs($l->net) : 0, 'cr' => $l->net > 0 ? $l->net : 0];
        }
        $unbalanced = [];
        foreach ($preview['unbalanced_list'] as $u) {
            $unbalanced[] = ['code' => $u->voucher_code, 'date' => date('d-m-Y', strtotime($u->voucher_date)), 'diff' => (float) $u->difference];
        }

        $scope = 'All branches';
        if ((int) $fy->branch_id > 0) {
            $b = $this->db->select('branch_name')->get_where('branch_master', ['branch_id' => (int) $fy->branch_id])->row();
            $scope = $b ? $b->branch_name : 'Branch ' . (int) $fy->branch_id;
        }

        echo json_encode([
            'ok'              => true,
            'blocked'         => $reason,
            'fy_name'         => $fy->fy_name,
            'scope'           => $scope,
            'from'            => date('d-m-Y', strtotime($fy->start_date)),
            'to'              => date('d-m-Y', strtotime($fy->end_date)),
            'voucher_code'    => 'YE/' . date('Y', strtotime($fy->end_date)) . '/' . (int) $fy->id,
            'income'          => $preview['income'],
            'expense'         => $preview['expense'],
            'net_profit'      => $preview['net_profit'],
            'lines'           => $lines,
            'unbalanced'      => $preview['unbalanced'],
            'unbalanced_list' => $unbalanced,
        ]);
    }

//////////////////////////////// Financial Year Ends ////////////////////////////////
public function create_multi_ledger()
{
    // Fetch group heads (e.g., Sundry Debtors, Bank Accounts, Direct Expenses)
    $data['title'] = "Create Multiple Ledgers";
    $data['groups'] = $this->db->get('account_group')->result(); 
    $this->load->model('Company_model');
     $data['branch_list']    = $this->Company_model->get_all_branches();
    $data['main_content']   = 'Accounts/add_multi_ledger.php';
    $this->load->view('includes/template', $data);
    
}

public function save_multi_ledger()
{
    $this->load->model('Accounts_model');
    $result = $this->Accounts_model->add_batch_general_ledger();

    if ($result === false) {
        $this->session->set_flashdata('error', 'Failed to save ledgers due to a database error.');
    } elseif ($result['inserted'] > 0) {
        $msg = $result['inserted'] . ' ledger(s) created successfully.';
        if ($result['skipped'] > 0) {
            $msg .= ' (' . $result['skipped'] . ' duplicate(s) were skipped)';
        }
        $this->session->set_flashdata('success', $msg);
    } else {
        $this->session->set_flashdata('error', 'No new ledgers were created. Please verify inputs or existing entries.');
    }

    redirect('Accounts/list_general_ledger_account_form');
}

public function cost_centers() {
    $data['title'] = "Cost Centers";
    $this->load->model('Accounts_model');
    $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();
    $data['main_content'] = 'Accounts/cost_center_list.php';
    $this->load->view('includes/template', $data);
}

public function cost_center_report() {
        $data['title'] = "Cost Center Report";
        $this->load->model('Accounts_model');
        $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();
        
        // Get filter inputs or set defaults
        $data['selected_cost_center'] = $this->input->get_post('cost_center_id');
        $data['from_date'] = $this->input->get_post('from_date') ? $this->input->get_post('from_date') : date('Y-m-01');
        $data['to_date'] = $this->input->get_post('to_date') ? $this->input->get_post('to_date') : date('Y-m-d');

        // Fetch report data only if a cost center is selected
        if (!empty($data['selected_cost_center'])) {
            $data['report_data'] = $this->Accounts_model->get_cost_center_report(
                $data['selected_cost_center'],
                $data['from_date'],
                $data['to_date']
            );
        } else {
            $data['report_data'] = [];
        }
    $data['main_content'] = 'Reports/account/cost_center_report';
    $this->load->view('includes/template', $data);
    }


    public function cost_center() {
       $data['title'] = "Cost Centers master";
      $this->load->model('Accounts_model');
        $data['cost_centers'] = $this->Accounts_model->get_all_active_cs();
        $data['main_content'] = 'Accounts/cost_center';
        $this->load->view('includes/template', $data);
    }

    public function cost_center_save() {
      $this->load->model('Accounts_model');
        $id = $this->input->post('cost_center_id');
        
        // Form Validation Rules
        $this->form_validation->set_rules('cost_center_code', 'Cost Center Code', 'trim|required|max_length[50]|callback_check_code[' . $id . ']');
        $this->form_validation->set_rules('cost_center_name', 'Cost Center Name', 'trim|required|max_length[150]|callback_check_name[' . $id . ']');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

        if ($this->form_validation->run() == FALSE) {
            $data['cost_centers'] = $this->Accounts_model->get_all_Active_cs();
            $this->load->view('Accounts/cost_center', $data);
        } else {
            $save_data = [
                'cost_center_code' => strtoupper($this->input->post('cost_center_code', TRUE)),
                'cost_center_name' => strtolower($this->input->post('cost_center_name', TRUE)),
                'status'           => $this->input->post('status', TRUE)
            ];

            if (empty($id)) {
                $this->Accounts_model->insert($save_data);
                $this->session->set_flashdata('success', 'Cost Center created successfully.');
            } else {
                $this->Accounts_model->update($id, $save_data);
                $this->session->set_flashdata('success', 'Cost Center updated successfully.');
            }
            redirect('Accounts/cost_center');
        }
    }

    public function edit_cs($id) {
      $this->load->model('Accounts_model');
        $data = $this->Accounts_model->get_cs_by_id($id);
        echo json_encode($data);
    }

    // Callback Validation: Code Uniqueness
    public function check_code($code, $id) {
      $this->load->model('Accounts_model');
        if (!$this->Accounts_model->check_unique_code($code, $id)) {
            $this->form_validation->set_message('check_code', 'The {field} already exists.');
            return FALSE;
        }
        return TRUE;
    }

    // Callback Validation: Name Uniqueness
    public function check_name($name, $id) {
      $this->load->model('Accounts_model');
        if (!$this->Accounts_model->check_unique_name($name, $id)) {
            $this->form_validation->set_message('check_name', 'The {field} already exists.');
            return FALSE;
        }
        return TRUE;
    }

   public function get_account_details()
{
    // Return early if not an AJAX POST request or missing account_id
    $account_id = $this->input->post('account_id');
    $today      = $this->input->post('today') ?: date('Y-m-d');

    if (empty($account_id)) {
        echo json_encode([
            'balance'                => '0.00',
            'cost_center_applicable' => 'NO'
        ]);
        return;
    }

    $this->load->model('Accounts_model');
    
    // Fetch ledger details using Active Record (Query Builder)
    $account = $this->db->get_where('general_ledger', array('account_id' => $account_id))->row();
    $balance = $this->Accounts_model->get_account_balance($account_id, $today);

    // Prepare JSON response
    $response = array(
        'balance'                => $balance ? $balance : '0.00',
        'cost_center_applicable' => (!empty($account->cost_center_applicable)) ? $account->cost_center_applicable : 'NO'
    );

    // Send headers & output clean JSON
    $this->output
         ->set_content_type('application/json')
         ->set_output(json_encode($response));
}

    /* ===================== Advances & bill allocation (ported from BSG ERP) ===================== */

    // Customer advance receipt ($type 'C') or supplier advance payment ('S')
    public function advance_entry($type = 'C')
    {
        $this->load->model('Accounts_model');
        $this->load->model('Company_model');
        $type = ($type === 'S') ? 'S' : 'C';

        $data['title']        = ($type === 'C') ? 'Advance Receipt' : 'Advance Payment';
        $data['type']         = $type;
        $data['parties']      = $this->Accounts_model->get_party_ledgers($type);
        $data['banks']        = $this->Accounts_model->get_cash_bank_ledgers();
        $data['branch_list']  = $this->Company_model->get_all_branches();
        $data['main_content'] = 'Accounts/advance_entry';
        $this->load->view('includes/template', $data);
    }

    public function save_advance()
    {
        $this->load->model('Accounts_model');
        $this->load->helper('account');
        $type = ($this->input->post('type') === 'S') ? 'S' : 'C';
        $back = 'Accounts/advance_entry/' . $type;

        $date      = $this->input->post('v_date');
        $branch_id = (int) $this->input->post('branch_id');
        if (empty($date)) {
            $this->session->set_flashdata('error', 'Enter the voucher date.');
            redirect($back);
            return;
        }
        if (($period_err = voucher_period_error($date, $branch_id)) !== '') {
            $this->session->set_flashdata('error', $period_err);
            redirect($back);
            return;
        }

        $res = $this->Accounts_model->add_advance(
            $type, $date,
            (int) $this->input->post('party_id'), (int) $this->input->post('bank_id'),
            $this->input->post('amount'), $this->input->post('transaction_type'),
            $this->input->post('transaction_no'), trim((string) $this->input->post('narration')),
            $branch_id
        );

        $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['msg']);
        redirect($res['ok'] ? 'Accounts/advance_register' : $back);
    }

    // All advances with applied and balance; ?type=C|S &account_id= &branch_id= &open=1
    public function advance_register()
    {
        $this->load->model('Accounts_model');
        $this->load->model('Company_model');
        $type   = $this->input->get('type');
        $type   = in_array($type, array('C', 'S'), true) ? $type : '';
        $acc    = (int) $this->input->get('account_id');
        $branch = (int) $this->input->get('branch_id');

        $data['title']       = 'Advances Register';
        $data['type']        = $type;
        $data['account_id']  = $acc;
        $data['branch_id']   = $branch;
        $data['open_only']   = $this->input->get('open') !== '0';
        $data['advances']    = $this->Accounts_model->get_advances($type, $acc, $data['open_only'], 0, $branch);
        $data['branch_list'] = $this->Company_model->get_all_branches();
        $data['parties']     = array_merge(
            ($type !== 'S') ? $this->Accounts_model->get_party_ledgers('C') : array(),
            ($type !== 'C') ? $this->Accounts_model->get_party_ledgers('S') : array()
        );
        $data['main_content'] = 'Accounts/advance_register';
        $this->load->view('includes/template', $data);
    }

    // Apply one advance to the party's open invoices / GRNs
    public function apply_advance($voucher_id = 0)
    {
        $this->load->model('Accounts_model');
        $adv = $this->Accounts_model->get_advance((int) $voucher_id);
        if (!$adv) {
            $this->session->set_flashdata('error', 'Advance not found.');
            redirect('Accounts/advance_register');
            return;
        }

        $data['title']        = 'Apply Advance';
        $data['adv']          = $adv;
        $data['bills']        = $this->Accounts_model->get_open_bills($adv->party_type, $adv->account_id);
        $data['allocations']  = $this->Accounts_model->get_allocations_for_advance($adv->voucher_id);
        $data['main_content'] = 'Accounts/advance_apply';
        $this->load->view('includes/template', $data);
    }

    public function save_advance_allocation()
    {
        $this->load->model('Accounts_model');
        $voucher_id = (int) $this->input->post('voucher_id');
        $date       = $this->input->post('alloc_date') ?: date('Y-m-d');

        $res = $this->Accounts_model->apply_advance(
            $voucher_id, (array) $this->input->post('amount'), $date, trim((string) $this->input->post('narration'))
        );
        $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['msg']);
        redirect('Accounts/apply_advance/' . $voucher_id);
    }

    public function reverse_advance_allocation()
    {
        $this->load->model('Accounts_model');
        $res = $this->Accounts_model->reverse_allocation((int) $this->input->post('allocation_id'));
        $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['msg']);
        redirect('Accounts/apply_advance/' . (int) $this->input->post('voucher_id'));
    }

    public function delete_advance()
    {
        $this->load->model('Accounts_model');
        $res = $this->Accounts_model->delete_advance((int) $this->input->post('voucher_id'));
        $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['msg']);
        redirect('Accounts/advance_register');
    }

/***********************************    End CI Controller*************************************/
}

