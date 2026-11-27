<?php date_default_timezone_set('Asia/Kolkata');

class Accounts_model extends CI_Model
{

public function get_account_balance($account_id, $from_date)
{
    $sql = "SELECT 
                COALESCE(two1.opening_sum, 0) + COALESCE(two.opening, 0) AS opening_bal 
            FROM (
                SELECT 
                    r.account_id, 
                    CASE 
                        WHEN opening_bal_type = 'Dr' THEN opening_balance 
                        ELSE -opening_balance 
                    END AS opening 
                FROM general_ledger r 
                WHERE r.account_id = ?
            ) AS two 
            LEFT JOIN (
                SELECT 
                    v.account_id, 
                    SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE -v.amount END) AS opening_sum 
                FROM voucher_transaction v 
                WHERE v.cancel = 0 
                  AND DATE(v.voucher_date) < ? 
                  AND v.account_id = ? 
                GROUP BY v.account_id
            ) AS two1 ON (two.account_id = two1.account_id)";

    $query = $this->db->query($sql, array($account_id, $from_date, $account_id));
    $row   = $query->row();

    return $row ? number_format((float)$row->opening_bal, 2, '.', '') : '0.00';
}

	function get_gen_ledger_detors_records()
	{ // General ledger Accounts Name (Customers)

		$query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag where gl.group_no=ag.group_no and group_name='Sundry Debtors' order by account_name; ");

		return $query->result();
	}

	function get_gen_ledger_creditors_records()
	{ // General ledger Accounts Name 

		$query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag where gl.group_no=ag.group_no and group_name='Sundry Creditors' order by account_name;");

		return $query->result();
	}

	function get_general_ledger_by_group($gname)
	{
		$query = $this->db->query("select account_id, account_name from general_ledger gl,account_group ag where gl.group_no=ag.group_no and group_name='$gname'");
		return $query->result();
	}
	function get_general_ledger_accounts($cond1, $cond2)
{
    $query = $this->db->query("
        SELECT account_id, account_name, gl.customer_id
        FROM general_ledger gl, account_group ag
        WHERE gl.group_no = ag.group_no
        AND (sno LIKE '%$cond1%' OR sno LIKE '%$cond2%' OR sno LIKE '%1%')
        ORDER BY account_name ASC
    ");

    return $query->result();
}
	function get_all_general_ledger_accounts()
	{
		$query = $this->db->query("select * from general_ledger order by account_name");
		return $query->result();
	}

	function get_cust_account_Id($cid)
	{
		$query = $this->db->query("select account_id from general_ledger where group_no=30 and customer_id='$cid'");
		return $query->row('account_id');
	}

	function get_supplier_account_Id($sid)
	{
		$query = $this->db->query("select account_id from general_ledger where group_no=29 and supplier_id='$sid'");
		return $query->row('account_id');
	}
	function view_account_transaction_details($voucher_id)
	{
		$query = $this->db->query("select voucher_code from voucher_transaction where voucher_id=$voucher_id");
		$vcode = $query->row('voucher_code');

		//$query = $this->db->query("select one.*, two.account_name from(select * from  voucher_transaction where voucher_code='$vcode')as one left join(select account_id, account_name from general_ledger)as two on(one.account_id=two.account_id);");
		$query = $this->db->query("SELECT one.*, two.account_name, i.invoice_code FROM (SELECT * FROM voucher_transaction WHERE voucher_code = '$vcode') AS one LEFT JOIN (SELECT account_id, account_name FROM general_ledger) AS two ON one.account_id = two.account_id LEFT JOIN invoice_master i ON one.trans_id = i.invoice_id;");
		return $query->result();
	}
	////////////////////////////////// Accounts Group Start ///////////////////////////////////
	function get_account_group_list()
	{
		//	$query = $this->db->query("select one.*, two.group_name as parent from (select * from account_group where parent_group!=0 order by group_code)as one left join (select * from account_group)as two on(one.parent_group=two.group_no) ");
		$query = $this->db->query("select  one.*, two.group_name as parent from (select * from account_group  order by group_code)as one left join (select * from account_group)as two on(one.parent_group=two.group_no) order by group_code;");
		return $query->result();
	}

	function get_account_group_list_by_id()
	{
		$g_no = $this->uri->segment('3');
		$query = $this->db->query("select  * from account_group where group_no='$g_no'");
		return $query->result();
	}

	function get_pandl_value($sno)
	{
		$query = $this->db->query("select pandl from account_group where group_no='$sno'");
		return $query->row('pandl');
	}

	function add_account_group_addition()
	{
		$parent_group = $this->input->post('p_group');
		$sno = $this->input->post('sec_in_account');
		$PandL = $this->get_pandl_value($sno);
		$account_grp = $this->input->post('ac_group');

		$flag = 0;
		$query = $this->db->query("select * from account_group where group_name = '$account_grp'");

		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}

		if ($parent_group == 0) {
			$parent_group = $this->input->post('sec_in_account');
		} else {
			$parent_group = $this->input->post('p_group');
		}
		$data = array(
			'group_name' 	=> $this->input->post('ac_group'),
			'pandl' 		=> $PandL,
			'sno' 			=> $sno,
			'parent_group'  => $parent_group,
			'isdeleteable'  => 'Y'
		);
		$this->db->insert('account_group', $data);
		$insert_id = $this->db->insert_id();
		if ($insert_id) {
			$num 			= $insert_id % 100000;
			$digit 			= sprintf("%1$08d", $num);
			$group_code 	= '' . $digit;
			$this->db->query("update account_group set group_code = '$group_code' where group_no = $insert_id");

			$user_se_id 	= $this->session->userdata('session_id');
			$uid 			= $this->session->userdata('user_id');
			$page_name 		= explode('index.php/', $_SERVER['PHP_SELF']);
			$ci 			= get_instance();
			$ci->load->helper('log');
			$log_msg 		= add_log_entry($uid, 1, $page_name[1], 'account_group', 'group_no', $insert_id);
			return $flag;
		}
	}

	function update_account_group()
	{
		$parent_group = $this->input->post('p_group');
		$sno = $this->input->post('sec_in_account');
		$PandL = $this->get_pandl_value($sno);
		if ($parent_group == 0) {
			$parent_group = $this->input->post('sec_in_account');
		} else {
			$parent_group = $this->input->post('p_group');
		}
		$g_id = $this->input->post('ag_id');

		$data = array(
			'group_name' 	=> $this->input->post('ac_group'),
			'pandl' 	 	=> $PandL,
			'sno' 		  	=> $sno,
			'parent_group'  => $parent_group,
		);
		$this->db->where('group_no', $g_id);
		$this->db->update('account_group', $data);
		$insert_id = $g_id;
		if ($insert_id) {
			$user_se_id 	= $this->session->userdata('session_id');
			$uid 			= $this->session->userdata('user_id');
			$page_name 		= explode('index.php/', $_SERVER['PHP_SELF']);
			$ci 			= get_instance();
			$ci->load->helper('log');
			$log_msg 		= add_log_entry($uid, 2, $page_name[1], 'account_group', 'group_no', $insert_id);
			return $insert_id;
		}
	}

	function get_account_group_parent()
	{
		$query = $this->db->query("select * from account_group where parent_group!=0 ");
		return $query->result();
	}

	function get_account_section()
	{
		$query = $this->db->query("select * from account_group where parent_group=0 ");
		return $query->result();
	}

	function get_acc_group_record($id)
	{
		$query = $this->db->query("select group_name from account_group where group_no='$id'");
		return $query->row('group_name');
	}


	function delete_group_record($id)
	{
		$group = "group_no :" . $this->get_acc_group_record($id);
		$this->db->where('group_no', $id);
		$res = $this->db->delete('account_group');
		if ($res) {
			$user_se_id 	= $this->session->userdata('session_id');
			$uid 			= $this->session->userdata('user_id');
			$page_name 		= explode('index.php/', $_SERVER['PHP_SELF']);
			$ci 			= get_instance();
			$ci->load->helper('log');
			$log_msg 		= add_log_entry($uid, 3, $page_name[1], 'account_group', 'group_no', $id);

			return true;
		} else {
			return false;
		}

	}

	///////////////////////////////// Accounts Group End //////////////////////////////////

	/*------------------------------ General ledger Starts -----------------------------*/
	function get_account_group()
	{
		//	$query = $this->db->query("select * from account_group where parent_group!=0");
		$query = $this->db->query(" select * from account_group where parent_group!=0 order by group_name asc;");
		return $query->result();
	}

	function get_general_ledger_list()
	{ //general ledger list
		$query = $this->db->query("select a.*,g.group_name from general_ledger a,account_group g where a.group_no = g.group_no order by account_id ");
		return $query->result();
	}
	function get_ledger_list()
	{
		//$to_date=$this->input->post('to_date');
		//$from_date=$this->input->post('from_date');
		$query = $this->db->query("select * from ledger_master l,transactions_type t where t.trans_id=l.ledger_type ");
		return $query->result();
	}

	function get_general_ledger_list_by_id()
	{ //general ledger for edit
		$gn_led = $this->uri->segment('3');
		$query = $this->db->query("select  * from general_ledger where account_id='$gn_led'");
		return $query->result();
	}

	function get_opening_balance_by_id()
	{
		$gn_led = $this->uri->segment('3');
		$query = $this->db->query("select * from  voucher_transaction t where t.account_id='$gn_led'");
		return $query->result();
	}

	function get_gl_code_count($group_no)
	{
		$query = $this->db->query("select count(*)+1 as tcount from general_ledger where group_no='$group_no' ");
		return $query->row('tcount');
	}

	function get_customer_record()
	{ //in use
		$query = $this->db->query("select customer_id as occupier_id, customer_name as occu_name from customer_master");
		return $query->result();
	}

	function get_supplier_record()
	{ // in use
		// $query = $this->db->query("select supp_id,supp_name from supplier_data_entity");
		// return $query->result();
		return true;
	}

	function get_bank_records()
	{ // in use
		$query = $this->db->query("select account_id,account_name from general_ledger where group_no=5 ");
		return $query->result();
	}

	function get_cash_records()
	{ // in use
		$query = $this->db->query("select account_id,account_name from general_ledger where group_no=6 ");
		return $query->result();
	}

	function add_general_leadger()
	{ //in use
		$account_type = $this->input->post('account_type');
		$ac_group = $this->input->post('ac_group');
		$gl_code = $this->get_gl_code_count($ac_group);

		if ($account_type == 'CUS') {

			$ac_name 	= $this->input->post('CUS');
			$acc 		= explode(',', $ac_name);
			$name 		= $acc[0];
			$id 		= $acc[1];
			$s_id 		= "";
		} else if ($account_type == 'SUPP') {
			$sp_name 	= $this->input->post('SUPP');
			$acc_sp 	= explode(',', $sp_name);
			$name 		= $acc_sp[0];
			$s_id 		= $acc_sp[1];
			$id 		= "";
		}
		if ($account_type == 'OTHER') {
			$name = $this->input->post('ac_name');
            $id 		= "";
			$s_id 		= "";
		}

		$flag = 0;
		$query = $this->db->query("select * from general_ledger where account_name = '$name'");

		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}

		$data = array(
			'gl_code' => $gl_code,
			//	'acc_type_id' => $user_id,
			'customer_id' 		=> $id,
			'supplier_id' 		=> $s_id,
			'account_name'  	=> $name,
			'group_no' 			=> $ac_group,
			'opening_balance'   => $this->input->post('opening_bal'),
			'opening_bal_type'  => $this->input->post('dr_cr_type'),
			'isdeleteable' 		=> 'Y',
            'branch_id'   => $this->input->post('branch_id'),
            'cost_center_applicable' => $this->input->post('cost_center_applicable') ?: 'NO'


		);
		$this->db->insert('general_ledger', $data);
		$insert_id = $this->db->insert_id();
		if ($insert_id) {

			$num 		 = $insert_id % 100000;
			$yr 		 = date('Y/m');
			$digit 		 = sprintf("%1$06d", $num);
			$ledger_code = $yr . '/' . $digit;
			$this->db->query("update general_ledger set gl_code = '$ledger_code' where account_id = $insert_id");

			$user_se_id  	= $this->session->userdata('session_id');
			$uid 			= $this->session->userdata('user_id');
			$page_name 		= explode('index.php/', $_SERVER['PHP_SELF']);
			$ci 			= get_instance();
			$ci->load->helper('log');
			$log_msg 		= add_log_entry($uid, 1, $page_name[1], 'general_ledger', 'account_id', $insert_id);
			return $flag;
		}
	}

	// Load Edit Form View
public function edit_general_ledger_account_form()
{
    $this->load->model('Accounts_model');
    
    $data['title']              = 'Edit General Ledger Account';
    $data['account_records']    = $this->Accounts_model->get_account_group();
    $data['gen_ledger_records'] = $this->Accounts_model->get_general_ledger_list_by_id();
    
    // Load branch list if available
    if (method_exists($this->Accounts_model, 'get_branch_list')) {
        $data['branch_list']    = $this->Accounts_model->get_branch_list();
    } else {
        $data['branch_list']    = $this->db->get('branch')->result(); 
    }

    $data['main_content']       = 'Accounts/general_ledger_account_edit.php';
    $this->load->view('includes/template', $data);
}

// Handle Form Submission / Database Update
public function update_general_ledger()
{
    $this->load->model('Accounts_model');

    $account_id = $this->input->post('account_id');

    if (!empty($account_id)) {
        $data = array(
            'opening_balance'        => $this->input->post('opening_bal') ?: 0.00,
            'opening_bal_type'       => $this->input->post('dr_cr_type'),
            'cost_center_applicable' => $this->input->post('cost_center_applicable') ?: 'NO',
            'branch_id'              => $this->input->post('branch_id_new'),
            'account_name'  	     => $this->input->post('ac_name'),
            'group_no'               =>$this->input->post('ac_group'),
            'cost_center_applicable' => $this->input->post('cost_center_applicable') ?: 'NO'
        );

        $this->db->where('account_id', $account_id);
        $this->db->update('general_ledger', $data);

        // Add System Audit Log
        $uid        = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci         = get_instance();
        $ci->load->helper('log');
        add_log_entry($uid, 2, isset($page_name[1]) ? $page_name[1] : '', 'general_ledger', 'account_id', $account_id);

        $this->session->set_flashdata('success', 'General Ledger updated successfully!');
    } else {
        $this->session->set_flashdata('error', 'Invalid Account ID!');
    }

    redirect('Accounts/list_general_ledger_account_form');
}
	function delete_ledger($id)
	{
		$this->db->where('account_id', $id);
		$this->db->delete('general_ledger');

		$user_se_id = $this->session->userdata('session_id');
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 3, $page_name[1], 'general_ledger', 'account_id', $id);
		return true;
	}
	function get_customer_account_id($customer_id)
	{
		$query = $this->db->query("select account_id from general_ledger where customer_id = '$customer_id'");
		return $query->row('account_id');
	}
	function get_account_id_using_name($name)
	{ // from general ledger Accounts Name (TDS, security deposite)
		$query = $this->db->query("select account_id from general_ledger where account_name like '%$name%' and customer_id is null ");
		return $query->row('account_id');
	}
	function get_account_code_count($code, $voucher_type)
	{
		$l1 = strlen($code);
		$query = $this->db->query("select coalesce(MAX(SUBSTR(voucher_code,$l1+1,5)),0)as count from voucher_transaction where voucher_code like '$code%' and voucher_type='$voucher_type' ");
		return $query->row('count');
	}
	/*--------------------------- General leadger Ends ---------------------------------*/

/**
 * Saves contra entry voucher details and line items into database.
 * 
 * @param array $data Input data structured from the controller
 * @return string|bool Voucher code on success, false on failure
 */
public function save_contra_entry($data)
{
    // Generate Voucher Code
    $code_prefix = "ADL/N/" . date('y') . "/";
    $num         = ($this->get_account_code_count($code_prefix, 'N')) + 1;
    $AccountCode = $code_prefix . sprintf("%05d", $num);

    $formatted_dt  = date('Y-m-d H:i:s', strtotime("{$data['vdate']} {$data['vtime']}"));

    $this->db->trans_start();

    // Debit Entries
    if (!empty($data['debtors'])) {
        foreach ($data['debtors'] as $i => $debtor) {
            $dr_amount = floatval($data['dr_amounts'][$i] ?? 0);
            if (empty($debtor) || $dr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $AccountCode,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'N',
                'account_id'      => $debtor,
                'amount'          => $dr_amount,
                'fc_amount'       => floatval($data['dr_fc_amounts'][$i] ?? 0),
                'currency_id'     => $data['currency_id'],
                'exchange_rate'   => $data['exchange_rate'],
                'drcr_type'       => 'Dr',
                'narration'       => $data['narration'],
                'trans_type'      => 'N',
                'recordCreatedBy' => $data['user_id'],
                'branch_id'       => $data['branch_id'],
                'cost_center_id'  => !empty($data['dr_cost_centers'][$i]) ? (int)$data['dr_cost_centers'][$i] : null
            ]);
        }
    }

    // Credit Entries
    if (!empty($data['creditors'])) {
        foreach ($data['creditors'] as $i => $creditor) {
            $cr_amount = floatval($data['cr_amounts'][$i] ?? 0);
            if (empty($creditor) || $cr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $AccountCode,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'N',
                'account_id'      => $creditor,
                'amount'          => $cr_amount,
                'fc_amount'       => floatval($data['cr_fc_amounts'][$i] ?? 0),
                'currency_id'     => $data['currency_id'],
                'exchange_rate'   => $data['exchange_rate'],
                'drcr_type'       => 'Cr',
                'narration'       => $data['narration'],
                'trans_type'      => 'N',
                'recordCreatedBy' => $data['user_id'],
                'branch_id'       => $data['branch_id'],
                'cost_center_id'  => !empty($data['cr_cost_centers'][$i]) ? (int)$data['cr_cost_centers'][$i] : null
            ]);
        }
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return false;
    }

    return $AccountCode;
}
/**
 * Fetch top-level voucher details.
 */
public function get_voucher_master($voucher_code)
{
    $this->db->select('*');
    $this->db->from('voucher_transaction');
    $this->db->where('voucher_code', $voucher_code);
    $this->db->limit(1);
    return $this->db->get()->row();
}

/**
 * Fetch line items for a voucher filtered by Dr/Cr type.
 */
public function get_voucher_items($voucher_code, $drcr_type)
{
    $this->db->select('*');
    $this->db->from('voucher_transaction');
    $this->db->where('voucher_code', $voucher_code);
    $this->db->where('drcr_type', $drcr_type);
    return $this->db->get()->result();
}

/**
 * Updates contra entry by replacing existing line items within a transaction block.
 */
public function update_contra_entry($data)
{
    $voucher_code = $data['voucher_code'];
    $formatted_dt = date('Y-m-d H:i:s', strtotime("{$data['vdate']} {$data['vtime']}"));

    $this->db->trans_start();

    // Remove previous entries for this voucher
    $this->db->where('voucher_code', $voucher_code);
    $this->db->delete('voucher_transaction');

    // Insert Updated Debit Entries
    if (!empty($data['debtors'])) {
        foreach ($data['debtors'] as $i => $debtor) {
            $dr_amount = floatval($data['dr_amounts'][$i] ?? 0);
            if (empty($debtor) || $dr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $voucher_code,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'N',
                'account_id'      => $debtor,
                'amount'          => $dr_amount,
                'fc_amount'       => floatval($data['dr_fc_amounts'][$i] ?? 0),
                'currency_id'     => $data['currency_id'],
                'exchange_rate'   => $data['exchange_rate'],
                'drcr_type'       => 'Dr',
                'narration'       => $data['narration'],
                'trans_type'      => 'N',
                'recordCreatedBy' => $data['user_id'],
                'branch_id'       => $data['branch_id'],
                'cost_center_id'  => !empty($data['dr_cost_centers'][$i]) ? (int)$data['dr_cost_centers'][$i] : null
            ]);
        }
    }

    // Insert Updated Credit Entries
    if (!empty($data['creditors'])) {
        foreach ($data['creditors'] as $i => $creditor) {
            $cr_amount = floatval($data['cr_amounts'][$i] ?? 0);
            if (empty($creditor) || $cr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $voucher_code,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'N',
                'account_id'      => $creditor,
                'amount'          => $cr_amount,
                'fc_amount'       => floatval($data['cr_fc_amounts'][$i] ?? 0),
                'currency_id'     => $data['currency_id'],
                'exchange_rate'   => $data['exchange_rate'],
                'drcr_type'       => 'Cr',
                'narration'       => $data['narration'],
                'trans_type'      => 'N',
                'recordCreatedBy' => $data['user_id'],
                'branch_id'       => $data['branch_id'],
                'cost_center_id'  => !empty($data['cr_cost_centers'][$i]) ? (int)$data['cr_cost_centers'][$i] : null
            ]);
        }
    }

    $this->db->trans_complete();

    return $this->db->trans_status();
}
	function get_contra_entry_records($from, $to)
	{ //in use
		$from_date 		= date('Y-01-01', strtotime($from));
		$to_date 		= date('Y-12-31', strtotime($to));

		$query 			= $this->db->query("select * from  voucher_transaction where voucher_type='N' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
		return $query->result();
	}
	////////////////////////////////////// Contra Entry End//////////////////////////////////

public function add_journal()
{
    $this->load->model('Accounts_model');
    $this->load->helper('account');

    $vdate     = $this->input->post('v_date');
    $branch_id = $this->input->post('branch_id');

    // 1. Guardrail: Check Financial Year Lock
    if (is_year_closed(date('Y-m-d', strtotime($vdate)), $branch_id)) {
        $this->session->set_flashdata('error', 'Selected financial period is closed.');
        redirect('accounts/add_journal_details');
        return;
    }

    // 2. Guardrail: Enforce Debit == Credit Server-Side
    $dr_amounts = $this->input->post('dr_amount') ?: [];
    $cr_amounts = $this->input->post('cr_amount') ?: [];
    
    $total_dr = array_sum(array_map('floatval', $dr_amounts));
    $total_cr = array_sum(array_map('floatval', $cr_amounts));

    if (abs($total_dr - $total_cr) > 0.001 || $total_dr <= 0) {
        $this->session->set_flashdata('error', 'Total Debit and Credit amounts must match and be greater than zero.');
        redirect('accounts/add_journal_details');
        return;
    }

    // 3. Generate Voucher Code
    $code_prefix = "ADL/J/" . date('y') . "/";       
    $num         = ($this->Accounts_model->get_account_code_count($code_prefix, 'J')) + 1;
    $AccountCode = $code_prefix . sprintf("%05d", $num);

    $vtime         = $this->input->post('vtime') ?: date('H:i:s');
    $formatted_dt  = date('Y-m-d H:i:s', strtotime("$vdate $vtime"));
    $currency_id   = $this->input->post('currency_id');
    $exchange_rate = $this->input->post('exchange_rate') ?: 1;
    $narration     = $this->input->post('narration');
    $user_id       = $this->session->userdata('user_id');
    
    // 4. Database Transaction Rollback Safety
    $this->db->trans_start();

    // Insert Debit Entries
    if (!empty($_POST['debtor'])) {
        foreach ($_POST['debtor'] as $i => $debtor) {
            $dr_amount = floatval($_POST['dr_amount'][$i] ?? 0);
            if (empty($debtor) || $dr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $AccountCode,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'J',
                'account_id'      => $debtor,
                'amount'          => $dr_amount,
                'fc_amount'       => floatval($_POST['dr_fc_amount'][$i] ?? 0),
                'currency_id'     => $currency_id,
                'exchange_rate'   => $exchange_rate,
                'drcr_type'       => 'Dr',
                'narration'       => $narration,
                'trans_type'      => 'J',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'cost_center_id' => !empty($_POST['dr_cost_center'][$i])
                    ? (int) $_POST['dr_cost_center'][$i]
                    : null
            ]);
        }
    }

    // Insert Credit Entries
    if (!empty($_POST['creditor'])) {
        foreach ($_POST['creditor'] as $i => $creditor) {
            $cr_amount = floatval($_POST['cr_amount'][$i] ?? 0);
            if (empty($creditor) || $cr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $AccountCode,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'J',
                'account_id'      => $creditor,
                'amount'          => $cr_amount,
                'fc_amount'       => floatval($_POST['cr_fc_amount'][$i] ?? 0),
                'currency_id'     => $currency_id,
                'exchange_rate'   => $exchange_rate,
                'drcr_type'       => 'Cr',
                'narration'       => $narration,
                'trans_type'      => 'J',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'cost_center_id' => !empty($_POST['dr_cost_center'][$i])
                ? (int) $_POST['dr_cost_center'][$i]
                : null
            ]);
        }
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return false;
    }

    return $AccountCode;
}
	function get_journal_records($from, $to)
	{ //in use
		$from_date = date('Y-01-01', strtotime($from));
		$to_date = date('Y-12-31', strtotime($to));

$query = $this->db->query("
    SELECT 
        voucher_code,
        voucher_id,
        cancel,
        DATE(voucher_date) as voucher_date,
        narration,

        SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE 0 END) as total_debit,
        SUM(CASE WHEN drcr_type = 'Cr' THEN amount ELSE 0 END) as total_credit

    FROM voucher_transaction
    WHERE voucher_type = 'J'
      AND DATE(voucher_date) BETWEEN '$from_date' AND '$to_date'

    GROUP BY voucher_code, DATE(voucher_date)
    ORDER BY voucher_date DESC, voucher_code DESC
");		return $query->result();
	}

    // Model: Accounts_model.php

public function get_voucher_by_code($voucher_code)
{
    $this->db->select('*');
    $this->db->from('voucher_transaction');
    $this->db->where('voucher_code', $voucher_code);
    $this->db->where('voucher_type', 'J');
    $query = $this->db->get();
    return $query->result();
}

public function update_journal_voucher($voucher_code)
{
    $vdate         = $this->input->post('v_date');
    $vtime         = $this->input->post('vtime') ?: date('H:i:s');
    $formatted_dt  = date('Y-m-d H:i:s', strtotime("$vdate $vtime"));
    $branch_id     = $this->input->post('branch_id');
    $currency_id   = $this->input->post('currency_id');
    $exchange_rate = $this->input->post('exchange_rate') ?: 1;
    $narration     = $this->input->post('narration');
    $user_id       = $this->session->userdata('user_id');

    // DB Transaction
    $this->db->trans_start();

    // Remove existing ledger entries for this voucher
    $this->db->where('voucher_code', $voucher_code);
    $this->db->where('voucher_type', 'J');
    $this->db->delete('voucher_transaction');

    // Insert Updated Debit Entries
    if (!empty($_POST['debtor'])) {
        foreach ($_POST['debtor'] as $i => $debtor) {
            $dr_amount = floatval($_POST['dr_amount'][$i] ?? 0);
            if (empty($debtor) || $dr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $voucher_code,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'J',
                'account_id'      => $debtor,
                'amount'          => $dr_amount,
                'fc_amount'       => floatval($_POST['dr_fc_amount'][$i] ?? 0),
                'currency_id'     => $currency_id,
                'exchange_rate'   => $exchange_rate,
                'drcr_type'       => 'Dr',
                'narration'       => $narration,
                'trans_type'      => 'J',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'cost_center_id'  => $_POST['dr_cost_center'][$i] ?? 0
            ]);
        }
    }

    // Insert Updated Credit Entries
    if (!empty($_POST['creditor'])) {
        foreach ($_POST['creditor'] as $i => $creditor) {
            $cr_amount = floatval($_POST['cr_amount'][$i] ?? 0);
            if (empty($creditor) || $cr_amount <= 0) continue;

            $this->db->insert('voucher_transaction', [
                'voucher_code'    => $voucher_code,
                'voucher_date'    => $formatted_dt,
                'voucher_type'    => 'J',
                'account_id'      => $creditor,
                'amount'          => $cr_amount,
                'fc_amount'       => floatval($_POST['cr_fc_amount'][$i] ?? 0),
                'currency_id'     => $currency_id,
                'exchange_rate'   => $exchange_rate,
                'drcr_type'       => 'Cr',
                'narration'       => $narration,
                'trans_type'      => 'J',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'cost_center_id'  => $_POST['cr_cost_center'][$i] ?? 0
            ]);
        }
    }

    $this->db->trans_complete();

    return $this->db->trans_status();
}
	//////////////////////////////////////journal End//////////////////////////////////

	//////////////////////////////////////Debit Note Start/////////////////////////////
public function save_debit_note()
{
    /*
     * =========================================================
     * START TRANSACTION
     * =========================================================
     */

    $this->db->trans_begin();

    try {

        /*
         * =====================================================
         * 1. BASIC INPUT
         * =====================================================
         */

        $grn_id = (int)$this->input->post('grn_id');

        $branch_id = (int)$this->input->post('branch_id');

        $currency_id = (int)$this->input->post('currency_id');

        $cost_center_id = !empty($data['cost_center_id']) ? $data['cost_center_id'] : NULL;

        $v_date = trim($this->input->post('v_date'));

        $vtime = trim($this->input->post('vtime'));

        $narration = trim($this->input->post('narration'));

        $exchange_rate = (float)$this->input->post('exchange_rate');
        if ($exchange_rate <= 0) {
            $exchange_rate = 1;
        }


        /*
         * =====================================================
         * 2. VALIDATION
         * =====================================================
         */

        if ($grn_id <= 0) {

            throw new Exception(
                'GRN is required.'
            );
        }


        if ($branch_id <= 0) {

            throw new Exception(
                'Branch is required.'
            );
        }


        if ($currency_id <= 0) {

            throw new Exception(
                'Currency is required.'
            );
        }


        /*
         * =====================================================
         * 3. DATE
         * =====================================================
         */

        $date_obj = DateTime::createFromFormat(
            'd-m-Y',
            $v_date
        );

        if (!$date_obj) {

            throw new Exception(
                'Invalid voucher date.'
            );
        }


        $time = $vtime
            ? $vtime
            : date('H:i:s');


        $voucher_date = $date_obj->format('Y-m-d')
            . ' '
            . $time;


        /*
         * =====================================================
         * 4. GENERATE DEBIT NOTE NUMBER
         * =====================================================
         */

        $code_prefix = 'ADL/D/' . date('y') . '/';


        $num = $this->get_account_code_count(
            $code_prefix,
            'D'
        ) + 1;


        $account_code = $code_prefix
            . sprintf('%05d', $num);


        /*
         * =====================================================
         * 5. GET DEBIT ACCOUNTS
         * =====================================================
         */

        $debit_accounts  = $this->input->post('debtor');
        $debit_amounts   = $this->input->post('dr_amount');
        $debit_fc_amounts = $this->input->post('dr_fc_amount');

        if (!is_array($debit_accounts) || !is_array($debit_amounts)) {

            throw new Exception(
                'Debit accounts are required.'
            );
        }


        $debit_lines = [];

        $debit_total = 0;


        foreach ($debit_accounts as $i => $account_id) {

            $account_id = (int)$account_id;


            $amount = isset($debit_amounts[$i])
                ? (float)$debit_amounts[$i]
                : 0;

            $fc_amount = isset($debit_fc_amounts[$i])
                ? (float)$debit_fc_amounts[$i]
                : 0;


            /*
             * Ignore empty rows
             */

            if ($account_id <= 0) {
                continue;
            }


            if ($amount <= 0) {
                continue;
            }


            $amount = round($amount, 2);
            $fc_amount = round($fc_amount, 2);


            $debit_total += $amount;


            $debit_lines[] = [

                'account_id' => $account_id,

                'amount' => $amount,

                'fc_amount' => $fc_amount

            ];
        }


        $debit_total = round($debit_total, 2);


        if ($debit_total <= 0) {

            throw new Exception(
                'Debit amount must be greater than zero.'
            );
        }


        /*
         * =====================================================
         * 6. GET CREDIT ACCOUNTS
         * =====================================================
         */

        $credit_accounts  = $this->input->post('creditor');

        $credit_amounts   = $this->input->post('cr_amount');

        $credit_fc_amounts = $this->input->post('cr_fc_amount');


        if (
            !is_array($credit_accounts)
            ||
            !is_array($credit_amounts)
        ) {

            throw new Exception(
                'Credit accounts are required.'
            );
        }


        $credit_lines = [];

        $credit_total = 0;


        foreach ($credit_accounts as $i => $account_id) {

            $account_id = (int)$account_id;


            $amount = isset($credit_amounts[$i])
                ? (float)$credit_amounts[$i]
                : 0;

            $fc_amount = isset($credit_fc_amounts[$i])
                ? (float)$credit_fc_amounts[$i]
                : 0;


            if ($account_id <= 0) {
                continue;
            }


            if ($amount <= 0) {
                continue;
            }


            $amount = round($amount, 2);
            $fc_amount = round($fc_amount, 2);


            $credit_total += $amount;


            $credit_lines[] = [

                'account_id' => $account_id,

                'amount' => $amount,

                'fc_amount' => $fc_amount

            ];
        }


        $credit_total = round($credit_total, 2);


        /*
         * =====================================================
         * 7. CHECK DOUBLE ENTRY
         * =====================================================
         */

        if (
            abs(
                $debit_total
                -
                $credit_total
            ) > 0.01
        ) {

            throw new Exception(
                'Debit and credit totals do not match.'
            );
        }


        /*
         * =====================================================
         * 8. CHECK GRN
         * =====================================================
         *
         * Change table name if your GRN master table is different.
         */

        $grn = $this->db
            ->where(
                'return_id',
                $grn_id
            )
            ->get('purchase_return_master')
            ->row();


        if (!$grn) {

            throw new Exception(
                'GRN not found.'
            );
        }


        /*
         * =====================================================
         * 9. RETURN PRODUCTS
         * =====================================================
         */

        $return_products =  $this->input->post('return_product');

        $return_qty_arr =  $this->input->post('return_qty');

        $return_price_arr =  $this->input->post('return_price');


        /*
         * At least one returned item
         */

        if (
            empty($return_products)
            ||
            !is_array($return_products)
        ) {

            throw new Exception(
                'Please select at least one GRN item to return.'
            );
        }


        /*
         * =====================================================
         * 10. PROCESS RETURN ITEMS
         * =====================================================
         */

        $return_total = 0;

        $return_lines = [];


        foreach (
            $return_products
            as $key => $product_id
        ) {

            $product_id = (int)$product_id;


            if ($product_id <= 0) {
                continue;
            }


            /*
             * Quantity
             */

            if (
                isset($return_qty_arr[$product_id])
            ) {

                $return_qty = (float)$return_qty_arr[$product_id];

            } elseif (
                isset($return_qty_arr[$key])
            ) {

                $return_qty = (float)$return_qty_arr[$key];

            } else {

                $return_qty = 0;
            }


            /*
             * Price
             */

            if (
                isset($return_price_arr[$product_id])
            ) {

                $return_price = (float)$return_price_arr[$product_id];

            } elseif (
                isset($return_price_arr[$key])
            ) {

                $return_price = (float)$return_price_arr[$key];

            } else {

                $return_price = 0;
            }


            /*
             * Ignore zero quantity
             */

            if ($return_qty <= 0) {
                continue;
            }


            if ($return_price < 0) {

                throw new Exception(
                    'Invalid return price for product ID '
                    . $product_id
                );
            }


            /*
             * =================================================
             * FIND ORIGINAL GRN ITEM
             * =================================================
             *
             * Change grn_details if your table name differs.
             */

            $grn_item = $this->db
                ->where(
                    'trans_id',
                    $grn_id
                )
                ->where(
                    'product_id',
                    $product_id
                )
                ->get('purchase_return_transaction')
                ->row();


            if (!$grn_item) {

                throw new Exception(
                    'Product ID '
                    . $product_id
                    . ' does not belong to selected GRN.'
                );
            }


            /*
             * =================================================
             * ORIGINAL GRN QTY
             * =================================================
             */

            $grn_qty = (float)$grn_item->qty;


            /*
             * =================================================
             * PREVIOUSLY RETURNED QTY
             * =================================================
             *
             * credit_note_details is for sales credit notes.
             *
             * For purchase debit notes we use debit_note_details.
             */

            $previous_return = $this->db
                ->select(
                    'COALESCE(SUM(qty),0) AS total_returned',
                    false
                )
                ->where(
                    'grn_id',
                    $grn_id
                )
                ->where(
                    'product_id',
                    $product_id
                )
                ->get('debit_note_details')
                ->row();


            $previous_qty = $previous_return
                ? (float)$previous_return->total_returned
                : 0;


            /*
             * =================================================
             * AVAILABLE QTY
             * =================================================
             */

            $available_qty = $grn_qty
                -
                $previous_qty;


            if ($available_qty < 0) {
                $available_qty = 0;
            }


            /*
             * =================================================
             * QUANTITY VALIDATION
             * =================================================
             */

            if (
                $return_qty
                >
                ($available_qty + 0.0001)
            ) {

                throw new Exception(
                    'Return quantity exceeds available GRN quantity '
                    . 'for product ID '
                    . $product_id
                    . '. Available: '
                    . number_format(
                        $available_qty,
                        2
                    )
                );
            }


            /*
             * =================================================
             * LINE TOTAL
             * =================================================
             */

            $line_total = round(
                $return_qty
                *
                $return_price,
                2
            );


            $return_total += $line_total;


            /*
             * Store temporarily
             */

            $return_lines[] = [

                'product_id' => $product_id,

                'qty' => $return_qty,

                'price' => $return_price,

                'total' => $line_total

            ];
        }


        $return_total = round(
            $return_total,
            2
        );


        /*
         * =====================================================
         * 11. VALIDATE RETURN TOTAL
         * =====================================================
         */

        if ($return_total <= 0) {

            throw new Exception(
                'Return amount must be greater than zero.'
            );
        }


        /*
         * =====================================================
         * 12. IMPORTANT ACCOUNTING VALIDATION
         * =====================================================
         *
         * Debit note total should normally correspond to
         * the returned item value.
         *
         * If you intentionally allow accounting adjustments
         * different from item total, remove this check.
         */

        if (
            abs(
                $return_total
                -
                $debit_total
            ) > 0.01
        ) {

            throw new Exception(
                'Return item total and debit total do not match.'
            );
        }


        /*
         * =====================================================
         * 13. INSERT DEBIT NOTE MASTER
         * =====================================================
         *
         * Change table/columns if your existing structure
         * is different.
         */

        $master_data = [

            'voucher_code' => $account_code,

            'grn_id' => $grn_id,

            'branch_id' => $branch_id,

            'currency_id' => $currency_id,

            'cost_center_id' => $cost_center_id,

            'base_amount' => $debit_total,

            'grand_total' => $debit_total,

            'narration' => $narration,

            'created_date' => date('Y-m-d H:i:s'),

            'created_by' => $this->session->userdata(
                'user_id'
            )
        ];


        $this->db->insert(
            'debit_note_master',
            $master_data
        );


        if (!$this->db->affected_rows()) {

            throw new Exception(
                'Unable to create debit note.'
            );
        }


        $debit_note_id = $this->db->insert_id();


        if (!$debit_note_id) {

            throw new Exception(
                'Unable to create debit note.'
            );
        }


        /*
         * =====================================================
         * 14. INSERT DEBIT TRANSACTIONS
         * =====================================================
         */

        foreach (
            $debit_lines
            as $line
        ) {

            $transaction_data = [

                'voucher_code' => $account_code,

                'voucher_date' => $voucher_date,

                'voucher_type' => 'D',

                'account_id' => $line['account_id'],

                'amount' => $line['amount'],

                'fc_amount' => $line['fc_amount'],

                'exchange_rate' => $exchange_rate,

                'drcr_type' => 'Dr',

                'narration' => $narration,

                'trans_type' => 'D',

                'recordCreatedBy' => $this->session->userdata(
                    'user_id'
                ),

                'branch_id' => $branch_id,

                'currency_id' => $currency_id,

                'cost_center_id' => $cost_center_id
            ];


            $this->db->insert(
                'voucher_transaction',
                $transaction_data
            );


            if (!$this->db->insert_id()) {

                throw new Exception(
                    'Failed to insert debit transaction.'
                );
            }
        }


        /*
         * =====================================================
         * 15. INSERT CREDIT TRANSACTIONS
         * =====================================================
         */

        foreach (
            $credit_lines
            as $line
        ) {

            $transaction_data = [

                'voucher_code' => $account_code,

                'voucher_date' => $voucher_date,

                'voucher_type' => 'D',

                'account_id' => $line['account_id'],

                'amount' => $line['amount'],

                'fc_amount' => $line['fc_amount'],

                'exchange_rate' => $exchange_rate,

                'drcr_type' => 'Cr',

                'narration' => $narration,

                'trans_type' => 'D',

                'recordCreatedBy' => $this->session->userdata(
                    'user_id'
                ),

                'branch_id' => $branch_id,

                'currency_id' => $currency_id,

                'cost_center_id' => $cost_center_id
            ];


            $this->db->insert(
                'voucher_transaction',
                $transaction_data
            );


            if (!$this->db->insert_id()) {

                throw new Exception(
                    'Failed to insert credit transaction.'
                );
            }
        }


        /*
         * =====================================================
         * 16. INSERT RETURN DETAILS
         * =====================================================
         */

        foreach (
            $return_lines
            as $line
        ) {

            $detail_data = [

                'debit_note_id' => $debit_note_id,

                'grn_id' => $grn_id,

                'product_id' => $line['product_id'],

                'qty' => $line['qty'],

                'price' => $line['price'],

                'total' => $line['total']
            ];


            $this->db->insert(
                'debit_note_details',
                $detail_data
            );


            if (!$this->db->insert_id()) {

                throw new Exception(
                    'Failed to save returned GRN product.'
                );
            }
        }


        /*
         * =====================================================
         * 17. CHECK TRANSACTION
         * =====================================================
         */

        if (
            $this->db->trans_status() === false
        ) {

            throw new Exception(
                'Database transaction failed.'
            );
        }


        /*
         * =====================================================
         * 18. COMMIT
         * =====================================================
         */

        $this->db->trans_commit();


        /*
         * =====================================================
         * 19. LOG
         * =====================================================
         */

        $user_id = $this->session->userdata(
            'user_id'
        );


        $page_name = explode(
            'index.php/',
            $_SERVER['PHP_SELF']
        );


        $ci = get_instance();


        $ci->load->helper('log');


        add_log_entry(
            $user_id,
            1,
            isset($page_name[1])
                ? $page_name[1]
                : 'accounts/add_debit_note_details',
            'voucher_transaction',
            'voucher_code',
            $account_code
        );


        /*
         * =====================================================
         * 20. RETURN ID TO CONTROLLER
         * =====================================================
         */

        return $debit_note_id;


    } catch (Exception $e) {

        /*
         * =====================================================
         * ROLLBACK
         * =====================================================
         */

        $this->db->trans_rollback();


        log_message(
            'error',
            'Debit Note Error: '
            . $e->getMessage()
        );


        /*
         * Store error for controller
         */

        $this->session->set_flashdata(
            'error',
            $e->getMessage()
        );


        return false;
    }
}
public function get_grn_list_for_debit_note()
{
    return $this->db
        ->select('
            gm.return_id,
            gm.return_code,
            gm.supplier_id,
            sm.supplier_name
        ')
        ->from('purchase_return_master gm')
        ->join('supplier_master sm', 'sm.supplier_id = gm.supplier_id', 'left')
        ->order_by('gm.return_id', 'DESC')
        ->get()
        ->result();
}
public function get_grn_return_items($grn_id)
{
    $items = $this->db
            ->select('
                gd.*,
                p.item_name as product_name
            ')
            ->from('purchase_return_transaction gd')
            ->join(
                'item_master p',
                'p.item_id = gd.product_id',
                'left'
            )
            ->where(
                'gd.return_id',
                $grn_id
            )
            ->get()
            ->result();


    foreach ($items as &$item) {

        /*
         * Already returned
         */

        $returned =
            $this->db
                ->select(
                    'COALESCE(SUM(qty),0) AS returned_qty',
                    false
                )
                ->where(
                    'grn_id',
                    $grn_id
                )
                ->where(
                    'product_id',
                    $item->product_id
                )
                ->get(
                    'debit_note_details'
                )
                ->row();


        $already_returned =
            $returned
            ? (float)$returned->returned_qty
            : 0;


        $grn_qty =
            (float)$item->qty;


        $available =
            $grn_qty
            -
            $already_returned;


        if ($available < 0) {
            $available = 0;
        }


        $item->already_returned =
            $already_returned;

        $item->available_qty =
            $available;
    }


    return $items;
}
	function get_debit_note_records($from, $to)
	{ //in use
		$from_date = date('Y-01-01', strtotime($from));
		$to_date = date('Y-12-31', strtotime($to));

		$query = $this->db->query(
			"SELECT vt.*, MAX(dn.id) AS debit_note_id
			 FROM voucher_transaction vt
			 LEFT JOIN debit_note_master dn ON dn.voucher_code = vt.voucher_code COLLATE utf8mb4_unicode_ci
			 WHERE vt.voucher_type = 'D' AND DATE(vt.voucher_date) BETWEEN ? AND ?
			 GROUP BY vt.voucher_code
			 ORDER BY DATE(vt.voucher_date) DESC, vt.voucher_code DESC", array($from_date, $to_date));
		return $query->result();
	}
	//////////////////////////////////////Debit Note End//////////////////////////////////
public function add_credit_note()
{
    $this->db->trans_begin();
    try {

       
        $invoice_id = (int)$this->input->post('invoice_id');
        $branch_id = (int)$this->input->post('branch_id');
        $currency_id = (int)$this->input->post('currency_id');
        $cost_center_id = $this->input->post('cost_center_id');
        if ($cost_center_id === '') {
            $cost_center_id = null;
        }
        $v_date = trim($this->input->post('v_date'));
        $vtime = trim($this->input->post('vtime'));
        $narration = trim(
            $this->input->post('narration')
        );

        $apply_vat = $this->input->post('apply_vat')
            ? 1
            : 0;

        $user_id = (int)$this->session->userdata(
            'user_id'
        );

       if ($invoice_id <= 0) {

            throw new Exception(
                'Invoice is required.'
            );
        }
        if ($branch_id <= 0) {
            throw new Exception(
                'Branch is required.'
            );
        }

        if ($currency_id <= 0) {

            throw new Exception(
                'Currency is required.'
            );
        }

        $date_obj = DateTime::createFromFormat(
            'd-m-Y',
            $v_date
        );

        if (
            !$date_obj ||
            $date_obj->format('d-m-Y') !== $v_date
        ) {

            throw new Exception(
                'Invalid voucher date.'
            );
        }

        $voucher_date =
            $date_obj->format('Y-m-d')
            . ' '
            . (
                $vtime
                ? $vtime
                : date('H:i:s')
            );


        /*
         * =====================================================
         * 4. CHECK INVOICE
         * =====================================================
         */

        $invoice = $this->db
            ->where(
                'invoice_id',
                $invoice_id
            )
            ->get('invoice_master')
            ->row();

        if (!$invoice) {

            throw new Exception(
                'Invoice not found.'
            );
        }

        /*
         * =====================================================
         * 5. GET DEBIT ACCOUNTS
         * =====================================================
         */

        $debit_accounts =   $this->input->post('debtor');
        $debit_amounts =   $this->input->post('dr_amount');
        if (
            !is_array($debit_accounts) ||
            !is_array($debit_amounts)
        ) {

            throw new Exception(
                'Debit accounts are required.'
            );
        }


        $debit_lines = array();

        $debit_base_total = 0;


        foreach (
            $debit_accounts as $i => $account_id
        ) {

            $account_id = (int)$account_id;

            $amount = isset(
                $debit_amounts[$i]
            )
                ? (float)$debit_amounts[$i]
                : 0;


            if ($account_id <= 0) {
                continue;
            }

            if ($amount <= 0) {
                continue;
            }


            $amount = round(
                $amount,
                2
            );


            $debit_base_total += $amount;


            $debit_lines[] = array(

                'account_id' =>
                    $account_id,

                'amount' =>
                    $amount
            );
        }


        $debit_base_total =
            round(
                $debit_base_total,
                2
            );


        if ($debit_base_total <= 0) {

            throw new Exception(
                'Debit amount must be greater than zero.'
            );
        }


        /*
         * =====================================================
         * 6. VAT
         * =====================================================
         */

        $vat_rate = 5.00;

        $vat_amount = 0;


        if ($apply_vat) {

            $vat_amount =
                round(
                    (
                        $debit_base_total *
                        $vat_rate
                    ) / 100,
                    2
                );
        }


        /*
         * =====================================================
         * 7. GRAND TOTAL
         * =====================================================
         */

        $grand_total =
            round(
                $debit_base_total +
                $vat_amount,
                2
            );


        /*
         * =====================================================
         * 8. CREDIT ACCOUNTS
         * =====================================================
         */

        $credit_accounts =
            $this->input->post('creditor');

        $credit_amounts =
            $this->input->post('cr_amount');


        if (
            !is_array($credit_accounts) ||
            !is_array($credit_amounts)
        ) {

            throw new Exception(
                'Credit account is required.'
            );
        }


        $credit_lines = array();

        $credit_total = 0;


        foreach (
            $credit_accounts as $i => $account_id
        ) {

            $account_id =
                (int)$account_id;

            $amount =
                isset($credit_amounts[$i])
                ? (float)$credit_amounts[$i]
                : 0;


            if ($account_id <= 0) {
                continue;
            }

            if ($amount <= 0) {
                continue;
            }


            $amount =
                round(
                    $amount,
                    2
                );


            $credit_total +=
                $amount;


            $credit_lines[] = array(

                'account_id' =>
                    $account_id,

                'amount' =>
                    $amount
            );
        }


        $credit_total =
            round(
                $credit_total,
                2
            );


        /*
         * =====================================================
         * 9. BALANCE CHECK
         * =====================================================
         */

        if (
            abs(
                $grand_total -
                $credit_total
            ) > 0.01
        ) {

            throw new Exception(
                'Debit and credit totals do not match. ' .
                'Debit: ' .
                number_format(
                    $grand_total,
                    2
                ) .
                ' Credit: ' .
                number_format(
                    $credit_total,
                    2
                )
            );
        }


        /*
         * =====================================================
         * 10. GENERATE CREDIT NOTE NUMBER
         * =====================================================
         */

        $code_prefix =     'ADL/C/'.date('y').'/';


        $num =
            $this->get_account_code_count(
                $code_prefix,
                'C'
            ) + 1;


        $account_code =
            $code_prefix .
            sprintf(
                '%05d',
                $num
            );


        /*
         * =====================================================
         * 11. INSERT CREDIT NOTE MASTER
         * =====================================================
         */

        $master_data = array(

            'voucher_code' =>
                $account_code,

            'invoice_id' =>
                $invoice_id,

            'branch_id' =>
                $branch_id,

            'currency_id' =>
                $currency_id,

            'apply_vat' =>
                $apply_vat,

            'vat_amount' =>
                $vat_amount,

            'base_amount' =>
                $debit_base_total,

            'grand_total' =>
                $grand_total,

            'narration' =>
                $narration,

            'created_date' =>
                date('Y-m-d H:i:s'),

            'created_by' =>
                $user_id
        );


        if (
            !$this->db->insert(
                'credit_note_master',
                $master_data
            )
        ) {

            $error =
                $this->db->error();

            throw new Exception(
                'Failed to create credit note: ' .
                $error['message']
            );
        }

        $credit_note_id = $this->db->insert_id();


        if (!$credit_note_id) {

            throw new Exception(
                'Unable to get Credit Note ID.'
            );
        }


        /*
         * =====================================================
         * 12. INSERT DEBIT TRANSACTIONS
         * =====================================================
         */

        foreach (
            $debit_lines as $line
        ) {

            $transaction_data = array(

                'voucher_code' =>
                    $account_code,

                'voucher_date' =>
                    $voucher_date,

                'voucher_type' =>
                    'C',

                'account_id' =>
                    $line['account_id'],

                'amount' =>
                    $line['amount'],

                'drcr_type' =>
                    'Dr',

                'narration' =>
                    $narration,

                'trans_type' =>
                    'C',

                'recordCreatedBy' =>
                    $user_id,

                'branch_id' =>
                    $branch_id,

                'currency_id' =>
                    $currency_id,

                'cost_center_id' =>
                    $cost_center_id
            );


            if (
                !$this->db->insert(
                    'voucher_transaction',
                    $transaction_data
                )
            ) {

                $error =
                    $this->db->error();

                throw new Exception(
                    'Failed to insert debit transaction: ' .
                    $error['message']
                );
            }
        }


        /*
         * =====================================================
         * 13. VAT TRANSACTION
         * =====================================================
         */

        if ($vat_amount > 0) {

            $vat_account_id =
                $this->get_output_vat_account_id();


            if (!$vat_account_id) {

                throw new Exception(
                    'Output VAT account is not configured.'
                );
            }


            $vat_transaction = array(

                'voucher_code' =>
                    $account_code,

                'voucher_date' =>
                    $voucher_date,

                'voucher_type' =>
                    'C',

                'account_id' =>
                    $vat_account_id,

                'amount' =>
                    $vat_amount,

                /*
                 * Credit note reduces
                 * Output VAT.
                 *
                 * Therefore:
                 * VAT = DEBIT
                 */

                'drcr_type' =>
                    'Dr',

                'narration' =>
                    $narration,

                'trans_type' =>
                    'C',

                'recordCreatedBy' =>
                    $user_id,

                'branch_id' =>
                    $branch_id,

                'currency_id' =>
                    $currency_id,

                'cost_center_id' =>
                    $cost_center_id
            );


            if (
                !$this->db->insert(
                    'voucher_transaction',
                    $vat_transaction
                )
            ) {

                $error =
                    $this->db->error();

                throw new Exception(
                    'Failed to insert VAT transaction: ' .
                    $error['message']
                );
            }
        }


        /*
         * =====================================================
         * 14. INSERT CREDIT TRANSACTIONS
         * =====================================================
         */

        foreach (
            $credit_lines as $line
        ) {

            $transaction_data = array(

                'voucher_code' =>
                    $account_code,

                'voucher_date' =>
                    $voucher_date,

                'voucher_type' =>
                    'C',

                'account_id' =>
                    $line['account_id'],

                'amount' =>
                    $line['amount'],

                'drcr_type' =>
                    'Cr',

                'narration' =>
                    $narration,

                'trans_type' =>
                    'C',

                'recordCreatedBy' =>
                    $user_id,

                'branch_id' =>
                    $branch_id,

                'currency_id' =>
                    $currency_id,

                'cost_center_id' =>
                    $cost_center_id
            );


            if (
                !$this->db->insert(
                    'voucher_transaction',
                    $transaction_data
                )
            ) {

                $error =
                    $this->db->error();

                throw new Exception(
                    'Failed to insert credit transaction: ' .
                    $error['message']
                );
            }
        }


        /*
         * =====================================================
         * 15. RETURN PRODUCTS
         * =====================================================
         */

        $return_products =  $this->input->post('return_product');
        $return_qty_arr = $this->input->post('return_qty');
        $return_price_arr =$this->input->post('return_price');
        if (
            !empty($return_products) &&
            is_array($return_products)
        ) {

            if (!is_array($return_qty_arr)) {
                $return_qty_arr = array();
            }

            if (!is_array($return_price_arr)) {
                $return_price_arr = array();
            }


            foreach (
                $return_products as $key => $product_id
            ) {

                $product_id =
                    (int)$product_id;


                if ($product_id <= 0) {
                    continue;
                }


                /*
                 * Get quantity.
                 */

                if (
                    isset(
                        $return_qty_arr[$product_id]
                    )
                ) {

                    $return_qty =
                        (float)$return_qty_arr[
                            $product_id
                        ];

                } elseif (
                    isset(
                        $return_qty_arr[$key]
                    )
                ) {

                    $return_qty =
                        (float)$return_qty_arr[
                            $key
                        ];

                } else {

                    $return_qty = 0;
                }


                /*
                 * Get price.
                 */

                if (
                    isset(
                        $return_price_arr[$product_id]
                    )
                ) {

                    $return_price =
                        (float)$return_price_arr[
                            $product_id
                        ];

                } elseif (
                    isset(
                        $return_price_arr[$key]
                    )
                ) {

                    $return_price =
                        (float)$return_price_arr[
                            $key
                        ];

                } else {

                    $return_price = 0;
                }


                /*
                 * Ignore zero quantity.
                 */

                if ($return_qty <= 0) {
                    continue;
                }


                if ($return_price < 0) {

                    throw new Exception(
                        'Invalid return price for product ID ' .
                        $product_id
                    );
                }


                /*
                 * =================================================
                 * GET ORIGINAL INVOICE PRODUCT
                 * =================================================
                 */

                $invoice_item =
                    $this->db
                        ->where(
                            'invoice_id',
                            $invoice_id
                        )
                        ->where(
                            'product_id',
                            $product_id
                        )
                        ->get(
                            'invoice_product'
                        )
                        ->row();


                if (!$invoice_item) {

                    throw new Exception(
                        'Product ID ' .
                        $product_id .
                        ' does not belong to selected invoice.'
                    );
                }


                $invoice_qty =
                    (float)$invoice_item->deliver_quantity;


                /*
                 * =================================================
                 * PREVIOUSLY RETURNED
                 * =================================================
                 */

                $already_returned =
                    $this->db
                        ->select(
                            'COALESCE(SUM(qty),0) AS total_returned',
                            false
                        )
                        ->where(
                            'invoice_id',
                            $invoice_id
                        )
                        ->where(
                            'product_id',
                            $product_id
                        )
                        ->get(
                            'credit_note_details'
                        )
                        ->row();


                $previous_qty =
                    $already_returned
                    ? (float)$already_returned->total_returned
                    : 0;


                $available_qty =
                    $invoice_qty -
                    $previous_qty;


                /*
                 * =================================================
                 * QUANTITY VALIDATION
                 * =================================================
                 */

                if (
                    $return_qty >
                    ($available_qty + 0.0001)
                ) {

                    throw new Exception(
                        'Return quantity exceeds available quantity ' .
                        'for product ID ' .
                        $product_id .
                        '. Available: ' .
                        number_format(
                            $available_qty,
                            2
                        )
                    );
                }


                /*
                 * =================================================
                 * LINE TOTAL
                 * =================================================
                 */

                $line_total =
                    round(
                        $return_qty *
                        $return_price,
                        2
                    );


                /*
                 * =================================================
                 * INSERT RETURN DETAIL
                 * =================================================
                 */

                $detail_data = array(

                    'credit_note_id' =>
                        $credit_note_id,

                    'invoice_id' =>
                        $invoice_id,

                    'product_id' =>
                        $product_id,

                    'qty' =>
                        $return_qty,

                    'price' =>
                        $return_price,

                    'total' =>
                        $line_total
                );


                if (
                    !$this->db->insert(
                        'credit_note_details',
                        $detail_data
                    )
                ) {

                    $error =
                        $this->db->error();

                    throw new Exception(
                        'Failed to save returned product: ' .
                        $error['message']
                    );
                }
            }
        }


        /*
         * =====================================================
         * 16. CHECK TRANSACTION STATUS
         * =====================================================
         */

        if (!$this->db->trans_status()) {

            throw new Exception(
                'Database transaction failed.'
            );
        }


        /*
         * =====================================================
         * 17. COMMIT
         * =====================================================
         */

        $this->db->trans_commit();


        /*
         * =====================================================
         * 18. RETURN RESULT TO CONTROLLER
         * =====================================================
         */

        return array(

            'status' =>
                true,

            'credit_note_id' =>
                $credit_note_id,

            'voucher_code' =>
                $account_code,

            'base_amount' =>
                $debit_base_total,

            'vat_amount' =>
                $vat_amount,

            'grand_total' =>
                $grand_total
        );


    } catch (Exception $e) {

        /*
         * =====================================================
         * ROLLBACK
         * =====================================================
         */

        $this->db->trans_rollback();


        log_message(
            'error',
            'Credit Note Error: ' .
            $e->getMessage()
        );


        return array(

            'status' =>
                false,

            'message' =>
                $e->getMessage()
        );
    }
}

/**
 * Fetch Credit Note record details for editing
 * 
 * @param int $credit_note_id
 * @return array
 */
/**
 * Fetch Credit Note record details for editing
 * 
 * @param int|string $credit_note_id
 * @return array
 */
public function get_credit_note_records_by_id($credit_note_id)
{
    $credit_note_id = (int) $credit_note_id;
    if ($credit_note_id <= 0) {
        return array();
    }

    $data = array();

    // 1. Fetch Master Header Data
    $this->db->select('*');
    $this->db->from('credit_note_master'); 
    $this->db->where('id', $credit_note_id);
    $query = $this->db->get();
    
    if ($query->num_rows() === 0) {
        return array();
    }
    
    $master = $query->row();
    $data['master'] = $master;

    // 2. Fetch Financial Voucher Transactions
    $this->db->select('*');
    $this->db->from('voucher_transaction'); 
    $this->db->where('voucher_code', $master->voucher_code);
    $transactions = $this->db->get()->result();

    // 3. Separate Debit and Credit Lines
    $data['debit_lines']  = array();
    $data['credit_lines'] = array();

    $vat_account_id = $this->get_output_vat_account_id();

    foreach ($transactions as $row) {
        // Exclude VAT account from Debit line listing if managed via checkbox
        if ($vat_account_id && $row->account_id == $vat_account_id && $row->drcr_type === 'Dr') {
            continue;
        }

        // Handle database column naming variations safely
        $line_amount = isset($row->amount) ? $row->amount : (isset($row->debit) ? $row->debit : (isset($row->dr_amount) ? $row->dr_amount : 0));

        if ($row->drcr_type === 'Dr') {
            $data['debit_lines'][] = (object) array(
                'account_id' => $row->account_id,
                'amount'     => $line_amount,
                'dr_amount'  => $line_amount, // Alias for legacy view inputs
                'debit'      => $line_amount
            );
        } else if ($row->drcr_type === 'Cr') {
            $data['credit_lines'][] = (object) array(
                'account_id' => $row->account_id,
                'amount'     => $line_amount,
                'cr_amount'  => $line_amount, // Alias for legacy view inputs
                'credit'     => $line_amount
            );
        }
    }

    // 4. Fetch Saved Return Line Items
    $this->db->select('*');
    $this->db->from('credit_note_details'); 
    $this->db->where('credit_note_id', $credit_note_id);
    $data['return_items'] = $this->db->get()->result();

    return $data;
}
	public function get_output_vat_account_id()
{
   
    $row = $this->db
        ->where('account_name', 'OUTPUT VAT')
        ->get('general_ledger')
        ->row();

    if ($row) {

        return $row->account_id;
    }

    return false;
}

   public function get_credit_note_records($from, $to)
{
    $from_date = date('Y-01-01', strtotime($from));
    $to_date   = date('Y-12-31', strtotime($to));

    $this->db->select('vt.*, cn.id AS credit_note_id');
    $this->db->from('voucher_transaction vt');
    
    // Explicitly align collations and disable query builder auto-escaping using FALSE
    $this->db->join(
        'credit_note_master cn', 
        'cn.voucher_code COLLATE utf8mb4_general_ci = vt.voucher_code COLLATE utf8mb4_general_ci', 
        'left', 
        FALSE
    );

    $this->db->where('vt.voucher_type', 'C');
    $this->db->where('DATE(vt.voucher_date) >=', $from_date);
    $this->db->where('DATE(vt.voucher_date) <=', $to_date);
    
    $this->db->group_by('vt.voucher_code');
    $this->db->order_by('DATE(vt.voucher_date)', 'DESC');
    $this->db->order_by('vt.voucher_code', 'DESC');

    return $this->db->get()->result();
}
	///////////////////////////////////////Credit note End////////////////////////////////////////
public function add_new_receipt()
{
    $this->load->model('Accounts_model');
    
    // Wrap operations inside a Database Transaction
    $this->db->trans_start();

    $code_prefix  = "ADL/R/" . date('y') . "/";    
    $num          = $this->Accounts_model->get_account_code_count($code_prefix, 'R') + 1;
    $voucher_code = $code_prefix . sprintf("%05d", $num);
    
    // Read raw input
    $raw_v_date = $this->input->post('v_date');

    // Convert safely to YYYY-MM-DD
    if (!empty($raw_v_date)) {
        $date = DateTime::createFromFormat('d/m/Y', $raw_v_date);
        $voucher_date = $date ? $date->format('Y-m-d') : date('Y-m-d', strtotime($raw_v_date));
    } else {
        $voucher_date = date('Y-m-d');
    }

    // Header inputs
    $vdate                 = $voucher_date;
    $vtime                 = $this->input->post('vtime');
    $cust_id               = $this->input->post('customer_id');
    $debtor_account_id     = $this->input->post('debtor'); 
    $narration             = $this->input->post('narration');
    $transaction_type      = $this->input->post('transaction_type');
    $transaction_no        = $this->input->post('transaction_no');
    $bank_name             = $this->input->post('bank_name');
    $instrument_bank_date  = $this->input->post('instrument_bank_date');
    $user_id               = $this->session->userdata('user_id');

    // Handle single string customer_id safely
    if (is_array($cust_id)) {
        $cust_id = reset($cust_id);
    }

    // Fallback: Query customer_id via debtor_account_id if post came empty
    if (empty($cust_id) && !empty($debtor_account_id)) {
        $account_info = $this->db->select('customer_id')
                                 ->get_where('general_ledger', ['account_id' => $debtor_account_id])
                                 ->row();
        if ($account_info) {
            $cust_id = $account_info->customer_id;
        }
    }

    $cust_id = !empty($cust_id) ? $cust_id : NULL;

    // Currency Posted Data
    $currency_id   = $this->input->post('currency_id');
    $exchange_rate = (float)$this->input->post('exchange_rate');
    if ($exchange_rate <= 0) {
        $exchange_rate = 1.0000;
    }

    // =========================================================================
    // FIX 1: Read 'creditor' & 'cr_cost_center' matching HTML field name attributes
    // =========================================================================
    $debit_account_ids  = $this->input->post('creditor');         // Dynamic Cash/Bank Accounts Array
    $debit_cost_centers = $this->input->post('cr_cost_center');   // Dynamic Cost Center Array
    $cr_amounts         = $this->input->post('cr_amount');        // Amounts Array

    // CREDIT ACCOUNTS (Settled Invoices)
    $invoiceIDs        = $this->input->post('invoiceID');          
    $dr_amounts        = $this->input->post('dr_amount');          
    $invoice_codes     = $this->input->post('invoice_code');  
    
    $prepared_by       = $this->input->post('employee_prepared');
    $approved_by       = $this->input->post('employee_approved');  
    $branch_id         = $this->input->post('branch_id');  

    $formatted_date   = DateTime::createFromFormat('d-m-Y', $vdate) ?: DateTime::createFromFormat('Y-m-d', $vdate);
    $clean_vdate      = $formatted_date ? $formatted_date->format('Y-m-d') : date('Y-m-d');
    $voucher_datetime = $clean_vdate . ' ' . date('H:i:s', strtotime($vtime ?: date('H:i:s')));

    $total_receipt_fc   = 0;
    $total_receipt_base = 0;

    // ==========================================
    // 1. Credit Entries (Settled Invoices / Debtors)
    // ==========================================
    if (!empty($invoiceIDs) && is_array($invoiceIDs)) {
        foreach ($invoiceIDs as $inv_id) {
            $fc_amount    = isset($dr_amounts[$inv_id]) ? (float)$dr_amounts[$inv_id] : 0;
            $invoice_code = isset($invoice_codes[$inv_id]) ? $invoice_codes[$inv_id] : '';

            if ($fc_amount > 0) {
                $base_amount = round($fc_amount * $exchange_rate, 2);   // AED to the fil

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

    // ==========================================
    // 2. Debit Entries (Multiple Bank/Cash Accounts)
    // ==========================================
    if (!empty($debit_account_ids) && is_array($debit_account_ids)) {
        foreach ($debit_account_ids as $key => $deb_acc_id) {
            $debit_fc = isset($cr_amounts[$key]) ? (float)$cr_amounts[$key] : 0;
            
            // Retrieve line-item cost center safely
            $row_cost_center = isset($debit_cost_centers[$key]) && !empty($debit_cost_centers[$key]) 
                               ? $debit_cost_centers[$key] 
                               : NULL;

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

    // ==========================================
    // 3. Insert Receipt Header Master Record
    // ==========================================
    $primary_debit_account = is_array($debit_account_ids) ? reset($debit_account_ids) : $debit_account_ids;

    $header_data = [
        'voucher_code'         => $voucher_code,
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
        'instrument_bank_date' => !empty($instrument_bank_date) ? date('Y-m-d', strtotime($instrument_bank_date)) : NULL,
        'narration'            => $narration,
        'employee_prepared'    => $prepared_by,
        'employee_approved'    => $approved_by,
        'branch_id'            => $branch_id,
        'created_by'           => $user_id,
        'created_at'           => date('Y-m-d H:i:s')
    ];

    $this->db->insert('receipt_master', $header_data);
    $last_id = $this->db->insert_id();

    // ==========================================
    // 4. Finalize Transaction & Audit Logging
    // ==========================================
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return false;
    }

    // Log Activity
    $uid       = $this->session->userdata('user_id');
    $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
    $this->load->helper('log');
    add_log_entry($uid, 1, $page_name[1] ?? 'accounts', 'receipt_master', 'id', $last_id);

    return $voucher_code;
}
  public function get_receipt_list($from, $to)
{
    // Format input dates into standard SQL format (YYYY-MM-DD)
    $from_date = date('Y-m-d', strtotime($from));
    $to_date   = date('Y-m-d', strtotime($to));

    $sql = "
        SELECT 
            NULL                                              AS draft_id,
            v.voucher_id                                      AS voucher_id,
            v.voucher_code                                    AS voucher_code,
            v.customer_id                                     AS customer_id,
            COALESCE(c.customer_name, gl.account_name, 'N/A') AS customer_name,
            v.voucher_date                                    AS voucher_date,
            v.amount                                          AS amount,
            v.narration                                       AS narration,
            v.cancel                                          AS cancel,
            'POSTED'                                          AS status
        FROM voucher_transaction v
        LEFT JOIN customer_master c 
            ON c.customer_id = v.customer_id
        LEFT JOIN general_ledger gl 
            ON gl.customer_id = v.customer_id
        WHERE v.voucher_type = 'R'
          AND DATE(v.voucher_date) BETWEEN ? AND ?
        ORDER BY DATE(v.voucher_date) DESC, v.voucher_id DESC
    ";

    // Pass exactly 2 parameters matching the 2 '?' placeholders
    $query = $this->db->query($sql, [$from_date, $to_date]);
    return $query->result();
}
	

	public function add_new_payment_data()
{
    $code_prifix = "BES/P/" . date('y') . "/";
    $this->load->model('Accounts_model');
    
    $num = ($this->Accounts_model->get_account_code_count($code_prifix, 'P')) + 1;
    $digit = sprintf("%05d", $num);
    $AccountCode = $code_prifix . $digit;

    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');
    $supplier_id = $this->input->post('debtor');  // Your select supplier input name is "debtor"
    $transaction_type = $this->input->post('transaction_type');
    $transaction_no = $this->input->post('transaction_no');
    $narration = $this->input->post('narration');

    $invoiceIDs = $this->input->post('invoiceID');       // Array of selected invoice IDs
    $dr_amounts = $this->input->post('dr_amount');       // Associative array: invoiceID => amount
    $grn_codes = $this->input->post('grn_code');         // Associative array: invoiceID => invoice code

    // Compose voucher datetime
    $voucher_datetime = date('Y-m-d H:i:s', strtotime("$vdate $vtime"));

	$prepared_by         	= $this->input->post('employee_prepared');
	$approved_by         	= $this->input->post('employee_approved');
    $branch_id         	= $this->input->post('branch_id');
    $currency_id         	= $this->input->post('currency_id');


    // Insert debit entries (payment details for invoices)
    if (!empty($invoiceIDs) && is_array($invoiceIDs)) {
        foreach ($invoiceIDs as $inv_id) {
            $dr_amount = isset($dr_amounts[$inv_id]) ? $dr_amounts[$inv_id] : 0;
            $invoice_code = isset($grn_codes[$inv_id]) ? $grn_codes[$inv_id] : '';

            if ($dr_amount <= 0) {
                // Skip zero or negative amounts
                continue;
            }

            $data = [
                'voucher_code'      => $AccountCode,
                'voucher_date'      => $voucher_datetime,
                'voucher_type'      => 'P',
                'customer_id'       => $supplier_id,
                'account_id'        => $supplier_id,    // Assuming debtor is the account here; adjust if needed
                'amount'            => $dr_amount,
                'drcr_type'         => 'Dr',
                'narration'         => $narration,
                'trans_id'          => $inv_id,
                'invoice_code'      => $invoice_code,
                'invoice_amount'    => $dr_amount,
                'trans_type'        => 'P',
                'transaction_type'  => $transaction_type,
                'transaction_no'    => $transaction_no,
                'recordCreatedBy'   => $this->session->userdata('user_id'),
				'prepared_by'       => $prepared_by,
				'approved_by'       => $approved_by,
                'branch_id'			=> $branch_id,
                'currency_id'       => $currency_id
            ];

            $this->db->insert('voucher_transaction', $data);

            // Update paid amount in purchase_grn_master by adding current payment
            $this->db->set('paid_amt', 'paid_amt + ' . (float)$dr_amount, FALSE)
                     ->where('grn_id', $inv_id)
                     ->update('purchase_grn_master');
        }
    }

    // Insert credit entries (creditors/payment source)
    $creditors = $this->input->post('creditor');
    $cr_amounts = $this->input->post('cr_amount');

    if (!empty($creditors) && is_array($creditors)) {
        foreach ($creditors as $key => $creditor_id) {
            $cr_amount = isset($cr_amounts[$key]) ? $cr_amounts[$key] : 0;

            if ($cr_amount <= 0) {
                continue;
            }

            $data = [
                'voucher_code'      => $AccountCode,
                'voucher_date'      => $voucher_datetime,
                'voucher_type'      => 'P',
                'customer_id'       => $supplier_id,
                'account_id'        => $creditor_id,
                'amount'            => $cr_amount,
                'drcr_type'         => 'Cr',
                'narration'         => $narration,
                'trans_id'          => 0,
                'invoice_code'      => '',
                'invoice_amount'    => 0,
                'trans_type'        => 'P',
                'transaction_type'  => $transaction_type,
                'transaction_no'    => $transaction_no,
                'recordCreatedBy'   => $this->session->userdata('user_id'),
				'prepared_by'       => $prepared_by,
				'approved_by'       => $approved_by,
                'branch_id'			=> $branch_id,
                'currency_id'       => $currency_id		
            ];

            $this->db->insert('voucher_transaction', $data);
        }
    }

    $insert_id = $this->db->insert_id();

    if ($insert_id) {
        $user_id = $this->session->userdata('user_id');
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_id, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);

        return $insert_id;
    }

    return false;
}
public function add_new_expense_data()
{
    $this->load->model('Accounts_model');

    // ============================================================
    // Generate Voucher Number
    // ============================================================
    $code_prefix = "ADL/P/" . date('y') . "/";
    $num = $this->Accounts_model->get_account_code_count($code_prefix, 'P') + 1;
    $digit = sprintf("%05d", $num);
    $AccountCode = $code_prefix . $digit;

    // ============================================================
    // Header Data
    // ============================================================
    $vdate       = $this->input->post('v_date');
    $vtime       = $this->input->post('vtime');
    $narration   = trim($this->input->post('narration'));
    $branch_id   = $this->input->post('branch_id');
    $currency_id = $this->input->post('currency_id');

    $exchange_rate = (float)$this->input->post('exchange_rate');
    if ($exchange_rate <= 0) {
        $exchange_rate = 1.0;
    }

    $user_id = $this->session->userdata('user_id');

    // Parse 'd-m-Y' date format safely into 'Y-m-d H:i:s'
    $raw_datetime = trim($vdate . ' ' . $vtime);
    $date_obj     = DateTime::createFromFormat('d-m-Y h:i:s', $raw_datetime);
    if (!$date_obj) {
        $date_obj = DateTime::createFromFormat('d-m-Y H:i:s', $raw_datetime);
    }
    $voucher_datetime = $date_obj ? $date_obj->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');

    // ============================================================
    // FIRST LINE = BANK / CASH
    // ============================================================
    $first_account     = $this->input->post('ledger_first_party');
    $first_amount      = (float)$this->input->post('first_amount');
    $first_type        = $this->input->post('first_type');
    $cost_center_first = $this->input->post('cost_center_first');
    $employee_prepared = $this->input->post('employee_prepared');
    $employee_approved = $this->input->post('employee_approved'); 

    if (empty($first_account) || $first_amount <= 0 || !in_array($first_type, array('Dr', 'Cr'))) {
        return false;
    }

    if ($cost_center_first === 'NULL' || empty($cost_center_first)) {
        $cost_center_first = null;
    }

    // ============================================================
    // SECOND LINES
    // ============================================================
    $second_accounts = $this->input->post('ledger_second_party');
    $second_amounts  = $this->input->post('second_amount');
    $second_types    = $this->input->post('second_type');
    $invoices        = $this->input->post('inv');
    $cost_centers    = $this->input->post('cost_center_second');

    if (empty($second_accounts) || !is_array($second_accounts)) {
        return false;
    }

    // ============================================================
    // Validate Debit / Credit Balance
    // ============================================================
    $total_dr_fc = 0;
    $total_cr_fc = 0;

    foreach ($second_accounts as $key => $account_id) {
        $amount = isset($second_amounts[$key]) ? (float)$second_amounts[$key] : 0;
        $type   = isset($second_types[$key]) ? $second_types[$key] : '';

        if (empty($account_id) || $amount <= 0) {
            continue;
        }

        if ($type === 'Dr') {
            $total_dr_fc += $amount;
        } elseif ($type === 'Cr') {
            $total_cr_fc += $amount;
        }
    }

    if ($first_type === 'Dr') {
        $total_dr_fc += $first_amount;
    } else {
        $total_cr_fc += $first_amount;
    }

    if (round($total_dr_fc, 2) != round($total_cr_fc, 2)) {
        log_message('error', 'Voucher submission failed: Dr/Cr mismatched.');
        return false;
    }

    // ============================================================
    // DATABASE TRANSACTION
    // ============================================================
    $this->db->trans_begin();

    // ------------------------------------------------------------
    // Extract Primary Supplier / Customer Account ID
    // ------------------------------------------------------------
    $supplier_customer_id = 0;
    if (!empty($second_accounts) && is_array($second_accounts)) {
        foreach ($second_accounts as $sec_acc) {
            if (!empty($sec_acc)) {
                $supplier_customer_id = (int)$sec_acc;
                break; 
            }
        }
    }

    // ------------------------------------------------------------
    // Insert Primary Line (Bank/Cash)
    // ------------------------------------------------------------
    $first_base_amount = round($first_amount * $exchange_rate, 2);   // AED to the fil

    $primary_data = array(
        'voucher_code'    => $AccountCode,
        'voucher_date'    => $voucher_datetime,
        'voucher_type'    => 'P',
        'customer_id'     => $supplier_customer_id,
        'account_id'      => $first_account,
        'amount'          => $first_base_amount,
        'fc_amount'       => $first_amount,
        'drcr_type'       => $first_type,
        'narration'       => $narration,
        'trans_id'        => 0,
        'invoice_code'    => '',
        'invoice_amount'  => 0,
        'trans_type'      => 'P',
        'recordCreatedBy' => $user_id,
        'branch_id'       => $branch_id,
        'currency_id'     => $currency_id,
        'exchange_rate'   => $exchange_rate,
        'cost_center_id'  => $cost_center_first,
        'prepared_by'     => !empty($employee_prepared) ? $employee_prepared : null,
        'approved_by'     => !empty($employee_approved) ? $employee_approved : null,
    );

    $this->db->insert('voucher_transaction', $primary_data);

    if ($this->db->affected_rows() <= 0) {
        log_message('error', 'Failed primary insert: ' . print_r($this->db->error(), true));
        $this->db->trans_rollback();
        return false;
    }

    $voucher_insert_id = $this->db->insert_id();

    // ------------------------------------------------------------
    // Insert Allocation Lines
    // ------------------------------------------------------------
    foreach ($second_accounts as $key => $account_id) {
        $amount      = isset($second_amounts[$key]) ? (float)$second_amounts[$key] : 0;
        $type        = isset($second_types[$key]) ? $second_types[$key] : '';
        $invoice     = isset($invoices[$key]) ? $invoices[$key] : '';
        $cost_center = isset($cost_centers[$key]) ? $cost_centers[$key] : null;

        if (empty($account_id) || $amount <= 0 || !in_array($type, array('Dr', 'Cr'))) {
            continue;
        }

        if ($cost_center === 'NULL' || empty($cost_center)) {
            $cost_center = null;
        }

        $fc_amount   = $amount;
        $base_amount = round($fc_amount * $exchange_rate, 2);   // AED to the fil

        $invoice_id   = 0;
        $invoice_code = '';

        if (!empty($invoice)) {
            $invoice_parts = explode('#', $invoice);
            $invoice_id   = isset($invoice_parts[0]) ? (int)$invoice_parts[0] : 0;
            $invoice_code = isset($invoice_parts[2]) ? $invoice_parts[2] : '';
        }

        $line_data = array(
            'voucher_code'    => $AccountCode,
            'voucher_date'    => $voucher_datetime,
            'voucher_type'    => 'P',
            'customer_id'     => $account_id,
            'account_id'      => $account_id,
            'amount'          => $base_amount,
            'fc_amount'       => $fc_amount,
            'drcr_type'       => $type,
            'narration'       => $narration,
            'trans_id'        => $invoice_id,
            'invoice_code'    => $invoice_code,
            'invoice_amount'  => (!empty($invoice_id)) ? $fc_amount : 0,
            'trans_type'      => 'P',
            'recordCreatedBy' => $user_id,
            'branch_id'       => $branch_id,
            'currency_id'     => $currency_id,
            'exchange_rate'   => $exchange_rate,
            'cost_center_id'  => $cost_center,
            'prepared_by'     => !empty($employee_prepared) ? $employee_prepared : null,
            'approved_by'     => !empty($employee_approved) ? $employee_approved : null,
        );

        $this->db->insert('voucher_transaction', $line_data);

        if ($this->db->affected_rows() <= 0) {
            log_message('error', 'Failed line insert: ' . print_r($this->db->error(), true));
            $this->db->trans_rollback();
            return false;
        }

        // Update GRN paid amount if attached to an invoice
        if ($invoice_id > 0 && $type === 'Dr') {
            $updated = $this->db
                ->set('paid_amt', 'COALESCE(paid_amt, 0) + ' . (float)$base_amount, FALSE)
                ->where('grn_id', $invoice_id)
                ->update('purchase_grn_master');

            if ($updated === FALSE) {
                log_message('error', 'Failed GRN update: ' . print_r($this->db->error(), true));
                $this->db->trans_rollback();
                return false;
            }
        }
    }

    // ------------------------------------------------------------
    // Check Complete Status
    // ------------------------------------------------------------
    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return false;
    }

    $this->db->trans_commit();

    // Log Activity
    if ($voucher_insert_id) {
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $page      = isset($page_name[1]) ? $page_name[1] : 'accounts/add_expense_details';

        $this->load->helper('log');

        add_log_entry(
            $user_id,
            1,
            $page,
            'voucher_transaction',
            'voucher_id',
            $voucher_insert_id
        );

        return $voucher_insert_id;
    }

    return false;
}
// Get primary Bank/Cash record (First line inserted with trans_id = 0 or cost center / primary account)
public function get_primary_voucher_line($voucher_code)
{
    // Fetches the first inserted line for this voucher
    $this->db->where('voucher_code', $voucher_code);
    $this->db->order_by('voucher_id', 'ASC');
    $this->db->limit(1);
    return $this->db->get('voucher_transaction')->row();
}

// Get secondary allocation lines
public function get_allocation_voucher_lines($voucher_code)
{
    $this->db->where('voucher_code', $voucher_code);
    $this->db->order_by('voucher_id', 'ASC');
    $query = $this->db->get('voucher_transaction')->result();
    
    // Shift out the first row (primary line) and return allocation lines
    array_shift($query);
    return $query;
}

// Atomic update method
public function update_expense_data($voucher_code)
{
    $user_id = $this->session->userdata('user_id');

    // Header inputs
    $vdate             = $this->input->post('v_date');
    $vtime             = $this->input->post('vtime');
    $narration         = trim($this->input->post('narration'));
    $branch_id         = $this->input->post('branch_id');
    $currency_id       = $this->input->post('currency_id');
    $employee_prepared = $this->input->post('employee_prepared');
    $employee_approved = $this->input->post('employee_approved');

    $exchange_rate = (float)$this->input->post('exchange_rate');
    if ($exchange_rate <= 0) {
        $exchange_rate = 1.0;
    }

    // Format Datetime
    $raw_datetime = trim($vdate . ' ' . $vtime);
    $date_obj     = DateTime::createFromFormat('d-m-Y h:i:s', $raw_datetime);
    if (!$date_obj) {
        $date_obj = DateTime::createFromFormat('d-m-Y H:i:s', $raw_datetime);
    }
    $voucher_datetime = $date_obj ? $date_obj->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');

    // Primary Line Inputs
    $first_account     = $this->input->post('ledger_first_party');
    $first_amount      = (float)$this->input->post('first_amount');
    $first_type        = $this->input->post('first_type');
    $cost_center_first = $this->input->post('cost_center_first');

    if (empty($first_account) || $first_amount <= 0 || !in_array($first_type, array('Dr', 'Cr'))) {
        return false;
    }

    if ($cost_center_first === 'NULL' || empty($cost_center_first)) {
        $cost_center_first = null;
    }

    // Allocation Lines Inputs
    $second_accounts = $this->input->post('ledger_second_party');
    $second_amounts  = $this->input->post('second_amount');
    $second_types    = $this->input->post('second_type');
    $invoices        = $this->input->post('inv');
    $cost_centers    = $this->input->post('cost_center_second');

    if (empty($second_accounts) || !is_array($second_accounts)) {
        return false;
    }

    // Debit / Credit Balance Validation
    $total_dr_fc = 0;
    $total_cr_fc = 0;

    foreach ($second_accounts as $key => $account_id) {
        $amount = isset($second_amounts[$key]) ? (float)$second_amounts[$key] : 0;
        $type   = isset($second_types[$key]) ? $second_types[$key] : '';

        if (empty($account_id) || $amount <= 0) {
            continue;
        }

        if ($type === 'Dr') {
            $total_dr_fc += $amount;
        } elseif ($type === 'Cr') {
            $total_cr_fc += $amount;
        }
    }

    if ($first_type === 'Dr') {
        $total_dr_fc += $first_amount;
    } else {
        $total_cr_fc += $first_amount;
    }

    if (round($total_dr_fc, 2) != round($total_cr_fc, 2)) {
        log_message('error', 'Update Voucher failed: Dr/Cr mismatched.');
        return false;
    }

    // START TRANSACTION
    $this->db->trans_begin();

    // 1. REVERSE existing GRN payments made by this voucher
    $old_lines = $this->db->get_where('voucher_transaction', array('voucher_code' => $voucher_code))->result();
    foreach ($old_lines as $old) {
        if ($old->trans_id > 0 && $old->drcr_type === 'Dr') {
            $this->db->set('paid_amt', 'GREATEST(0, COALESCE(paid_amt, 0) - ' . (float)$old->amount . ')', FALSE)
                     ->where('grn_id', $old->trans_id)
                     ->update('purchase_grn_master');
        }
    }

    // 2. DELETE old voucher entries
    $this->db->where('voucher_code', $voucher_code)->delete('voucher_transaction');

    // 3. Extract Primary Supplier / Customer Account ID
    $supplier_customer_id = 0;
    if (!empty($second_accounts) && is_array($second_accounts)) {
        foreach ($second_accounts as $sec_acc) {
            if (!empty($sec_acc)) {
                $supplier_customer_id = (int)$sec_acc;
                break;
            }
        }
    }

    // 4. RE-INSERT Primary Line
    $first_base_amount = round($first_amount * $exchange_rate, 2);   // AED to the fil

    $primary_data = array(
        'voucher_code'    => $voucher_code,
        'voucher_date'    => $voucher_datetime,
        'voucher_type'    => 'P',
        'customer_id'     => $supplier_customer_id,
        'account_id'      => $first_account,
        'amount'          => $first_base_amount,
        'fc_amount'       => $first_amount,
        'drcr_type'       => $first_type,
        'narration'       => $narration,
        'trans_id'        => 0,
        'invoice_code'    => '',
        'invoice_amount'  => 0,
        'trans_type'      => 'P',
        'recordCreatedBy' => $user_id,
        'prepared_by'     => !empty($employee_prepared) ? $employee_prepared : null,
        'approved_by'     => !empty($employee_approved) ? $employee_approved : null,
        'branch_id'       => $branch_id,
        'currency_id'     => $currency_id,
        'exchange_rate'   => $exchange_rate,
        'cost_center_id'  => $cost_center_first
    );

    $this->db->insert('voucher_transaction', $primary_data);

    // 5. RE-INSERT Allocation Lines
    foreach ($second_accounts as $key => $account_id) {
        $amount      = isset($second_amounts[$key]) ? (float)$second_amounts[$key] : 0;
        $type        = isset($second_types[$key]) ? $second_types[$key] : '';
        $invoice     = isset($invoices[$key]) ? $invoices[$key] : '';
        $cost_center = isset($cost_centers[$key]) ? $cost_centers[$key] : null;

        if (empty($account_id) || $amount <= 0 || !in_array($type, array('Dr', 'Cr'))) {
            continue;
        }

        if ($cost_center === 'NULL' || empty($cost_center)) {
            $cost_center = null;
        }

        $fc_amount   = $amount;
        $base_amount = round($fc_amount * $exchange_rate, 2);   // AED to the fil

        $invoice_id   = 0;
        $invoice_code = '';

        if (!empty($invoice)) {
            $invoice_parts = explode('#', $invoice);
            $invoice_id   = isset($invoice_parts[0]) ? (int)$invoice_parts[0] : 0;
            $invoice_code = isset($invoice_parts[2]) ? $invoice_parts[2] : '';
        }

        $line_data = array(
            'voucher_code'    => $voucher_code,
            'voucher_date'    => $voucher_datetime,
            'voucher_type'    => 'P',
            'customer_id'     => $account_id,
            'account_id'      => $account_id,
            'amount'          => $base_amount,
            'fc_amount'       => $fc_amount,
            'drcr_type'       => $type,
            'narration'       => $narration,
            'trans_id'        => $invoice_id,
            'invoice_code'    => $invoice_code,
            'invoice_amount'  => (!empty($invoice_id)) ? $fc_amount : 0,
            'trans_type'      => 'P',
            'recordCreatedBy' => $user_id,
            'prepared_by'     => !empty($employee_prepared) ? $employee_prepared : null,
            'approved_by'     => !empty($employee_approved) ? $employee_approved : null,
            'branch_id'       => $branch_id,
            'currency_id'     => $currency_id,
            'exchange_rate'   => $exchange_rate,
            'cost_center_id'  => $cost_center
        );

        $this->db->insert('voucher_transaction', $line_data);

        // Update GRN paid amount for updated lines
        if ($invoice_id > 0 && $type === 'Dr') {
            $this->db->set('paid_amt', 'COALESCE(paid_amt, 0) + ' . (float)$base_amount, FALSE)
                     ->where('grn_id', $invoice_id)
                     ->update('purchase_grn_master');
        }
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return false;
    }

    $this->db->trans_commit();
    return true;
}
	function add_new_payment_data1() //in use
	{

		$code_prifix = "BES/P/" . date('y') . "/";
		$this->load->model('Accounts_model');
		$num = ($this->Accounts_model->get_account_code_count($code_prifix, 'P')) + 1;
		$digit = sprintf("%1$05d", $num);
		$AccountCode = $code_prifix . $digit;


		$vdate = $this->input->post('v_date');
		$vtime = $this->input->post('vtime');
		$supplier_id = $this->input->post('supplier_id');
		$transaction_type = $this->input->post('transaction_type');
        $transaction_no   = $this->input->post('transaction_no');
		/// debit entry 
		for ($i = 0; $i < count($_POST['inv_id']); $i++) 
		{

			$inv_id = $_POST['inv_id'][$i];
			$dr_amount =  $this->input->post("dr_amount$inv_id");
			$data = array(
				'voucher_code' => $AccountCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
				'voucher_type' => 'P',
				/// R stands for Receipt
				'customer_id' => $supplier_id,
				'account_id' => $this->input->post('debtor'),
				'amount' => $dr_amount,
				'drcr_type' => 'Dr',
				'narration' => $this->input->post('narration'),
				'trans_id' => $inv_id,
				'trans_type' => 'P',
				'transaction_type' => $transaction_type,
                                'transaction_no'   => $transaction_no,
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
		
			$this->db->insert('voucher_transaction', $data);
			$insert_id = $this->db->insert_id();
			$this->db->query("update purchase_grn_master set paid_amt=$dr_amount where grn_id=$inv_id");

		}

		// debit entry
		for ($i = 0; $i < count($_POST['creditor']); $i++) {
			$creditor = $_POST['creditor'][$i];
			$cr_amount = $_POST['cr_amount'][$i];

			$data = array(
				'voucher_code' => $AccountCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
				'voucher_type' => 'P',
				/// R stands for Receipt
				'customer_id' => $supplier_id,
				'account_id' => $creditor,
				'amount' => $cr_amount,
				'drcr_type' => 'Cr',
				'narration' => $this->input->post('narration'),
				'trans_id' => $inv_id,
				'trans_type' => 'P',
				'transaction_type' => $transaction_type,
				'transaction_no'   => $transaction_no,

				'recordCreatedBy' => $this->session->userdata('user_id')
			);
								//echo "Callin her2"; exit;

			$this->db->insert('voucher_transaction', $data);
			$insert_id = $this->db->insert_id();
		}

		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
			return $insert_id;
		}


	}



	// function get_payment_list($from, $to)
	// {
	// 	$from_date = date('Y-01-01', strtotime($from));
	// 	$to_date = date('Y-12-31', strtotime($to));

	// 	$query = $this->db->query("select * from  voucher_transaction where voucher_type='P' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	// 	return $query->result();
	// }

    	function get_payment_list($from, $to)
{
    $from_date = date('Y-01-01', strtotime($from));
    $to_date = date('Y-12-31', strtotime($to));

   $query = $this->db->query("
    SELECT
        v.*,
        COALESCE(s.supplier_name, gl.account_name) AS supplier_name
    FROM voucher_transaction v
    LEFT JOIN supplier_master s
        ON s.supplier_id = v.customer_id
    LEFT JOIN general_ledger gl
        ON gl.account_id = v.customer_id
    WHERE v.voucher_type = 'P'
    AND DATE(v.voucher_date) BETWEEN '$from_date' AND '$to_date'
    GROUP BY v.voucher_code
    ORDER BY DATE(v.voucher_date) DESC, v.voucher_code DESC
");

    return $query->result();
}


	/**
	 * Cancels a voucher (all its lines). Returns TRUE, or a message saying why it was refused.
	 * Payments that settled GRNs give the amount back to the GRN (paid_amt), so the GRN is open again.
	 */
	function delete_trans_entry($voucher_code)
	{
		$voucher_code = trim((string) $voucher_code);
		if ($voucher_code === '') return 'No voucher selected.';

		$lines = $this->db->get_where('voucher_transaction', array('voucher_code' => $voucher_code, 'cancel' => 0))->result();
		if (empty($lines)) return 'Voucher ' . $voucher_code . ' was not found or is already cancelled.';

		$this->load->helper('account');
		$err = voucher_period_error('', null, $voucher_code);
		if ($err !== '') return $err;

		foreach ($lines as $l) {
			if ($l->voucher_type === 'YE') return 'A year-end closing entry can only be removed by re-opening the financial year.';
		}
		if ($this->is_advance_voucher($voucher_code) && $this->voucher_has_allocations($voucher_code)) {
			return 'This advance has been applied to bills. Reverse the allocations from the Advances Register first.';
		}

		$this->db->trans_start();
		foreach ($lines as $l) {
			// payment lines that settled a GRN (see add_new_payment_data / add_new_expense_data)
			if ($l->voucher_type === 'P' && $l->drcr_type === 'Dr' && (int) $l->trans_id > 0 && $l->trans_type !== 'ADV') {
				$this->db->set('paid_amt', 'GREATEST(0, COALESCE(paid_amt, 0) - ' . (float) $l->amount . ')', FALSE)
				         ->where('grn_id', (int) $l->trans_id)->update('purchase_grn_master');
			}
		}
		$this->db->where('voucher_code', $voucher_code)->where('cancel', 0)->update('voucher_transaction', array('cancel' => 1));
		$this->db->trans_complete();

		return $this->db->trans_status() === FALSE ? 'The voucher could not be cancelled. Nothing was changed.' : true;
	}

	//////////////////////////////////////////////////////////

	function get_customer_id_using_accountid($account_id)
	{
		$query = $this->db->query("select if(customer_id ,customer_id, supplier_id) as customer_id from general_ledger where account_id = '$account_id'");
		return $query->row('customer_id');
	}

	/**
	 * Edits line amounts / date / narration of one voucher from the transaction details screen.
	 * Returns TRUE, or a message when refused (closed year, or the voucher would no longer balance).
	 */
	function update_transaction_details()
	{
		$this->load->helper('account');
		$amounts = (array) $this->input->post('amount');
		$ids     = (array) $this->input->post('voucher_id');
		if (empty($ids)) return 'Nothing to update.';

		$date = acc_parse_date($this->input->post('v_date'));
		if ($date === '') return 'Enter a valid voucher date.';

		$first = $this->db->get_where('voucher_transaction', array('voucher_id' => (int) $ids[0]))->row();
		if (!$first) return 'Voucher not found.';

		$err = voucher_period_error($date, $first->branch_id, $first->voucher_code, $first->voucher_type);
		if ($err !== '') return $err;

		$this->db->trans_start();
		foreach ($ids as $i => $voucher_id) {
			// only lines of the same voucher can be edited from this screen
			$this->db->where('voucher_id', (int) $voucher_id)
			         ->where('voucher_code', $first->voucher_code)->where('voucher_type', $first->voucher_type)
			         ->update('voucher_transaction', array(
			             'voucher_date' => $date . ' ' . date('H:i:s', strtotime($first->voucher_date)),
			             'amount'       => round((float) (isset($amounts[$i]) ? $amounts[$i] : 0), 2),
			             'narration'    => $this->input->post('narration'),
			         ));
		}
		$diff = $this->db->query(
			"SELECT ROUND(SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE -amount END), 2) AS d
			 FROM voucher_transaction WHERE voucher_code = ? AND voucher_type = ? AND cancel = 0",
			array($first->voucher_code, $first->voucher_type))->row()->d;
		if (abs((float) $diff) >= 0.01) {
			$this->db->trans_rollback();
			return 'Debit and credit would differ by ' . number_format(abs((float) $diff), 2) . '. Nothing was changed.';
		}
		$this->db->trans_complete();
		return $this->db->trans_status() === FALSE ? 'The voucher could not be updated.' : true;
	}
	function get_acc_details()
	{
		$type = $this->input->post('type');

		$query = $this->db->query("select one.id, concat(coalesce(two.cust_code,''),' ',one.value)as value from (select gl.account_id as id, gl.gl_code, gl.account_name as value, gl.group_no, gl.customer_id, gl.supplier_id, gl.isdeleteable, gl.opening_balance, gl.opening_bal_type, gl.date, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and ag.group_no='$type') as one left join (select * from customer_master) as two on(one.customer_id=two.customer_id)");
		return $query->result();
	}

	/**
     * Fetch Ledger Report / Account Statement for a given Account ID and Date Range
     */
    public function get_ledger_report($account_id, $from_date, $to_date)
    {
        $from = date('Y-m-d', strtotime($from_date));
        $to   = date('Y-m-d', strtotime($to_date));

        $sql = "SELECT 
                    vt.voucher_id,
                    vt.voucher_code,
                    vt.voucher_date,
                    vt.voucher_type,
                    vt.amount,
                    vt.drcr_type,
                    vt.narration,
                    vt.trans_id,
                    vt.invoice_code,
                    gl.account_name,
                    /* GRN (G): supplier invoice no/date + PO code. Sales (S): invoice code/date + client PO */
                    CASE WHEN vt.voucher_type = 'G' THEN grn.grn_code  ELSE inv.invoice_code END AS ref_no,
                    CASE WHEN vt.voucher_type = 'G' THEN grn.grn_date  ELSE inv.invoice_date END AS invoice_date,
                    CASE WHEN vt.voucher_type = 'G' THEN grn.ref_no    ELSE inv.po_number    END AS po_code
                FROM voucher_transaction vt
                JOIN general_ledger gl ON gl.account_id = vt.account_id
                LEFT JOIN purchase_grn_master grn ON vt.voucher_type = 'G' AND grn.grn_id = vt.trans_id
                LEFT JOIN invoice_master inv ON vt.voucher_type = 'S' AND inv.invoice_id = vt.trans_id
                WHERE vt.account_id = ?
                  AND DATE(vt.voucher_date) BETWEEN ? AND ?
                  AND vt.cancel = 0
                ORDER BY DATE(vt.voucher_date) ASC, vt.voucher_id ASC";

        return $this->db->query($sql, array($account_id, $from, $to))->result();
    }

    /**
     * Fetch Trial Balance Report (Calculates Opening, Period Debits/Credits, and Closing Balances)
     */
    public function get_trial_balance_report($from_date, $to_date)
    {
        $from = date('Y-m-d', strtotime($from_date));
        $to   = date('Y-m-d', strtotime($to_date));

        $sql = "SELECT 
                    gl.account_id,
                    gl.account_name,
                    gl.gl_code,
                    ag.group_name,
                    ag.sno AS section_no,
                    
                    /* Initial Ledger Opening Balance */
                    COALESCE(CASE WHEN gl.opening_bal_type = 'Dr' THEN gl.opening_balance ELSE -gl.opening_balance END, 0) AS initial_opening,
                    
                    /* Transactions Prior to From Date */
                    COALESCE(SUM(CASE WHEN DATE(vt.voucher_date) < ? AND vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END), 0) AS pre_dr,
                    COALESCE(SUM(CASE WHEN DATE(vt.voucher_date) < ? AND vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END), 0) AS pre_cr,

                    /* Transactions Within Selected Date Range */
                    COALESCE(SUM(CASE WHEN DATE(vt.voucher_date) BETWEEN ? AND ? AND vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END), 0) AS period_dr,
                    COALESCE(SUM(CASE WHEN DATE(vt.voucher_date) BETWEEN ? AND ? AND vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END), 0) AS period_cr

                FROM general_ledger gl
                INNER JOIN account_group ag ON ag.group_no = gl.group_no
                LEFT JOIN voucher_transaction vt ON vt.account_id = gl.account_id AND vt.cancel = 0
                GROUP BY gl.account_id, gl.account_name, gl.gl_code, ag.group_name, ag.sno, gl.opening_bal_type, gl.opening_balance
                ORDER BY ag.group_name ASC, gl.account_name ASC";

        return $this->db->query($sql, array($from, $from, $from, $to, $from, $to))->result();
    }

    /**
     * Fetch Profit & Loss Report Data (Grouped by Revenue and Expense Account Groups)
     */
    public function get_profit_and_loss_report($from_date, $to_date)
    {
        $from = date('Y-m-d', strtotime($from_date));
        $to   = date('Y-m-d', strtotime($to_date));

        $sql = "SELECT 
                    ag.group_no,
                    ag.group_name,
                    ag.pandl,
                    gl.account_id,
                    gl.account_name,
                    SUM(CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END) AS total_debit,
                    SUM(CASE WHEN vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END) AS total_credit
                FROM general_ledger gl
                INNER JOIN account_group ag ON ag.group_no = gl.group_no
                LEFT JOIN voucher_transaction vt ON vt.account_id = gl.account_id 
                    AND vt.cancel = 0 
                    AND DATE(vt.voucher_date) BETWEEN ? AND ?
                WHERE ag.pandl IN ('Income', 'Expense', 'Revenue', 'P&L')
                   OR ag.sno IN (3, 4) /* Assuming section 3=Expenses, 4=Revenue/Income */
                GROUP BY ag.group_no, ag.group_name, ag.pandl, gl.account_id, gl.account_name
                HAVING (total_debit > 0 OR total_credit > 0)
                ORDER BY ag.pandl DESC, ag.group_name ASC";

        return $this->db->query($sql, array($from, $to))->result();
    }
public function get_balance_sheet_report($from_date, $to_date, $branch_id = null)
{
    $to = date('Y-m-d', strtotime($to_date));

    // Optional branch filtering
    $branch_where = "";
    $params = array($to);
    if (!empty($branch_id) && $branch_id !== 'all') {
        $branch_where = " AND vt.branch_id = ? ";
        $params[] = $branch_id;
    }

    // SQL query without parent_group_no
    $sql = "SELECT 
                ag.group_no,
                ag.group_name,
                ag.sno AS section_no,
                gl.account_id,
                gl.account_name,
                gl.opening_balance,
                gl.opening_bal_type,
                COALESCE(SUM(CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END), 0) AS total_dr,
                COALESCE(SUM(CASE WHEN vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END), 0) AS total_cr
            FROM account_group ag
            LEFT JOIN general_ledger gl ON gl.group_no = ag.group_no
            LEFT JOIN voucher_transaction vt ON vt.account_id = gl.account_id 
                AND vt.cancel = 0 
                AND DATE(vt.voucher_date) <= ?
                {$branch_where}
            GROUP BY ag.group_no, ag.group_name, ag.sno, gl.account_id, gl.account_name, gl.opening_balance, gl.opening_bal_type
            ORDER BY ag.group_no ASC, gl.account_name ASC";

    $records = $this->db->query($sql, $params)->result();

    $groups = [];

    // Group ledger accounts under their respective account groups
    foreach ($records as $row) {
        $g_id = $row->group_no;

        if (!isset($groups[$g_id])) {
            $groups[$g_id] = (object) [
                'group_no'   => $row->group_no,
                'group_name' => $row->group_name,
                'section_no' => $row->section_no,
                'balance'    => 0.00,
                'ledgers'    => [],
                'children'   => [] // Kept empty for view compatibility
            ];
        }

        if (!empty($row->account_id)) {
            $op_bal = (float) $row->opening_balance;
            
            // Calculate signed running balance
            $balance = ($row->opening_bal_type === 'Dr') 
                ? ($op_bal + $row->total_dr - $row->total_cr) 
                : ($op_bal + $row->total_cr - $row->total_dr);

            $groups[$g_id]->ledgers[] = (object) [
                'account_id' => $row->account_id,
                'name'       => $row->account_name,
                'balance'    => $balance
            ];

            // Accumulate total group balance
            $groups[$g_id]->balance += $balance;
        }
    }

    $assets = [];
    $liabilities = [];

    // Categorize into Assets vs Liabilities/Equity
    foreach ($groups as $group) {
        $group_name_lower = strtolower($group->group_name);
        
        if ($group->section_no == 1 || strpos($group_name_lower, 'asset') !== false) {
            $assets[] = $group;
        } else {
            $liabilities[] = $group;
        }
    }

    return [
        'assets'      => $assets,
        'liabilities' => $liabilities
    ];
}
	function get_cust_id_from_account_id($acc_id)
	{
		$query = $this->db->query("select customer_id from general_ledger where account_id=$acc_id and group_no=30");
		return $query->row('customer_id');
	}
	function get_supp_id_from_account_id($acc_id)
	{
		if (empty($acc_id)) {
			return false; // or null, or throw an error
		}

		$query = $this->db->query("select supplier_id from general_ledger where account_id = ? and group_no = 29", array($acc_id));
		return $query->row('supplier_id');
	}



	// function get_invoice_list()
	// {

	// 	$query = $this->db->query("SELECT * FROM invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id JOIN sales_quotation_master sm ON i.customer_id = sm.customer_id;");
	// 	return $query->result();
	// }

	function get_Purchase_invoice_list()
	{

		$query = $this->db->query("select grn_code, grn_id, c.supplier_id, supplier_name , grand_total  from purchase_grn_master  e, supplier_master c where e.supplier_id=c.supplier_id  order by invoice_date desc");
		return $query->result();
	}

	function get_Purchase_invoice_list_by_id($id)
	{
		//$query = $this->db->query("SELECT grn_code,grn_id,e.supplier_id,supplier_name,grand_total,COALESCE(two.amount, 0) AS amount FROM grn_master e JOIN supplier_master c ON e.supplier_id = c.supplier_id LEFT JOIN (SELECT grn_master_id,COALESCE(SUM(total), 0) AS amount FROM GRN_transaction WHERE grn_master_id = $id) AS two ON e.grn_id = two.grn_master_id WHERE grn_id = $id ORDER BY invoice_date DESC");
		$query = $this->db->query("select * from (select grand_total from purchase_grn_master where grn_id='$id')as one left join(select coalesce(sum(amount),0)as amount from voucher_transaction  where voucher_type='P' and trans_id=$id and drcr_type='Cr')as two on(1=1) ");
		return $query->result();
	}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function get_all_outstanding_report_accounts()
	{
		$query = $this->db->query("select * from voucher_transaction ");
		return $query->result();
	}


function get_outstanding_report($from_date, $to_date, $ledger_id = null, $branch_id = null)
{
    $params = [$from_date, $to_date];
    $ledger_condition = "";
    $branch_condition = "";

    if (!empty($ledger_id)) {
        $ledger_condition = " AND v.account_id = ? ";
        $params[] = $ledger_id;
    }

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = ? ";
        $params[] = $branch_id;
    }

    $sql = "
        SELECT
            v.account_id,
            g.account_name AS party_name,
            v.trans_id,
            v.voucher_code,
            COALESCE(v.invoice_code, v.voucher_code) AS inv_no,
            COALESCE('') AS lpo_no,
            v.voucher_date,
            ROUND(SUM(v.amount), 2) AS sum_amt,
            ROUND(COALESCE(SUM(r.received_amt), 0) + COALESCE(MAX(a.alloc_amt), 0), 2) AS sum_paid_amt,
            ROUND(SUM(v.amount) - COALESCE(SUM(r.received_amt), 0) - COALESCE(MAX(a.alloc_amt), 0), 2) AS sum_due_amt
        FROM voucher_transaction v
        JOIN general_ledger g ON v.account_id = g.account_id
        LEFT JOIN (
            SELECT trans_id, account_id, SUM(amount) AS received_amt
            FROM voucher_transaction
            WHERE voucher_type = 'R' AND cancel = 0
            GROUP BY trans_id, account_id
        ) r ON v.trans_id = r.trans_id AND v.account_id = r.account_id
        LEFT JOIN (
            -- advances applied to the invoice (Advances > Apply)
            SELECT bill_id, account_id, SUM(amount) AS alloc_amt
            FROM bill_allocation
            WHERE bill_type = 'INV' AND cancelled = 0
            GROUP BY bill_id, account_id
        ) a ON v.trans_id = a.bill_id AND v.account_id = a.account_id
        WHERE
            g.group_no = 30
            AND v.voucher_type = 'S'
            AND v.cancel = 0
            AND DATE(v.voucher_date) BETWEEN ? AND ?
            $ledger_condition
            $branch_condition
        GROUP BY
            v.account_id, v.trans_id, v.voucher_code, v.voucher_date, g.account_name
        HAVING sum_due_amt > 0
        ORDER BY g.account_name ASC, v.voucher_date ASC
    ";

    return $this->db->query($sql, $params)->result();
}

function get_sundry_creditors_outstanding($from_date, $to_date, $ledger_id = null, $branch_id = null)
{
    $params = [$from_date, $to_date];
    $ledger_condition = "";
    $branch_condition = "";

    if (!empty($ledger_id)) {
        $ledger_condition = " AND v.account_id = ? ";
        $params[] = $ledger_id;
    }

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = ? ";
        $params[] = $branch_id;
    }

    $sql = "
        SELECT 
            v.account_id, 
            g.account_name AS party_name, 
            v.trans_id, 
            v.voucher_code, 
            COALESCE(v.invoice_code, v.voucher_code) AS inv_no,
            COALESCE('') AS lpo_no,
            v.voucher_date, 
            ROUND(SUM(v.amount), 2) AS sum_amt, 
            ROUND(COALESCE(SUM(paid.paid_amt), 0) + COALESCE(MAX(a.alloc_amt), 0), 2) AS sum_paid_amt,
            ROUND(SUM(v.amount) - COALESCE(SUM(paid.paid_amt), 0) - COALESCE(MAX(a.alloc_amt), 0), 2) AS sum_due_amt
        FROM voucher_transaction v
        JOIN general_ledger g ON v.account_id = g.account_id
        LEFT JOIN (
            SELECT trans_id, account_id, SUM(amount) AS paid_amt
            FROM voucher_transaction
            WHERE voucher_type = 'P' AND cancel = 0
            GROUP BY trans_id, account_id
        ) AS paid ON v.trans_id = paid.trans_id AND v.account_id = paid.account_id
        LEFT JOIN (
            -- advances applied to the GRN (Advances > Apply)
            SELECT bill_id, account_id, SUM(amount) AS alloc_amt
            FROM bill_allocation
            WHERE bill_type = 'GRN' AND cancelled = 0
            GROUP BY bill_id, account_id
        ) a ON v.trans_id = a.bill_id AND v.account_id = a.account_id
        WHERE 
            g.group_no = 29
            AND v.voucher_type = 'G'
            AND v.cancel = 0
            AND DATE(v.voucher_date) BETWEEN ? AND ?
            $ledger_condition
            $branch_condition
        GROUP BY 
            v.account_id, v.trans_id, v.voucher_code, v.voucher_date, g.account_name
        HAVING sum_due_amt > 0
        ORDER BY g.account_name ASC, v.voucher_date ASC
    ";

    return $this->db->query($sql, $params)->result();
}

function get_ledgers_by_group($group_no) {
    if ($group_no == 29) {
        $sql = "SELECT supplier_id AS account_id,account_name FROM general_ledger WHERE group_no = 29 ";
    } elseif ($group_no == 30) {
        $sql = " SELECT customer_id AS account_id, account_name FROM general_ledger WHERE group_no = 30 ";
    } else {
        return [];
    }

    $query = $this->db->query($sql);
    return $query->result();
}


public function get_outstanding_report111($voucher_date, $request_type)
{
    $voucher_date = date('Y-m-d', strtotime($voucher_date));

    if ($request_type === 'Sundry Debtors') {
        $group_no = 30;
        $main_voucher_type = 'S';
        $adjust_voucher_type = 'R';
    } elseif ($request_type === 'Sundry Creditors') {
        $group_no = 29;
        $main_voucher_type = 'P';
        $adjust_voucher_type = 'P';
    } else {
        return [];
    }

    $sql = "
        SELECT 
            v.account_id,
            g.account_name,
            v.trans_id,
            v.voucher_code,
            v.voucher_date,
            SUM(v.amount) AS sum_amt,
            SUM(v.amount - COALESCE(paid.received_amt, 0)) AS sum_due_amt
        FROM 
            voucher_transaction v
        JOIN 
            general_ledger g ON v.account_id = g.account_id
        LEFT JOIN 
            (
                SELECT 
                    trans_id, 
                    account_id, 
                    SUM(amount) AS received_amt
                FROM 
                    voucher_transaction
                WHERE 
                    voucher_type = ?
                GROUP BY 
                    trans_id, account_id
            ) AS paid 
            ON v.trans_id = paid.trans_id AND v.account_id = paid.account_id
        WHERE 
            g.group_no = ?
            AND v.voucher_type = ?
            AND v.cancel = 0
            AND DATE(v.voucher_date) < ?
        GROUP BY 
            v.account_id, v.trans_id
        HAVING 
            sum_due_amt > 0
        ORDER BY 
            v.voucher_date
    ";

    $query = $this->db->query($sql, [$adjust_voucher_type, $group_no, $main_voucher_type, $voucher_date]);
    return $query->result();
}


// function get_outstanding_individual_ledger($id,$from_date,$to_date)
// {
//  $sql = "
//         SELECT * FROM (
//             SELECT 
//                 one.*, 
//                 (one.amount - COALESCE(two.received_amt, 0)) AS due_amount 
//             FROM (
//                 SELECT 
//                     v.account_id, 
//                     v.trans_id, 
//                     v.voucher_code, 
//                     v.voucher_date, 
//                     v.amount, 
//                     c.cust_name 
//                 FROM 
//                     voucher_transaction v
//                 JOIN 
//                     customer_master c ON v.customer_id = c.customer_id
//                 JOIN 
//                     general_ledger g ON v.account_id = g.account_id
//                 WHERE 
//                     g.group_no = 30
//                     AND v.voucher_type = 'S'
//                     AND v.cancel = 0
//                     AND DATE(v.voucher_date) BETWEEN ? AND ?
//             ) AS one
//             LEFT JOIN (
//                 SELECT 
//                     trans_id, 
//                     account_id, 
//                     COALESCE(SUM(amount), 0) AS received_amt 
//                 FROM 
//                     voucher_transaction 
//                 WHERE 
//                     voucher_type = 'R' 
//                 GROUP BY 
//                     trans_id, account_id
//             ) AS two 
//             ON (one.trans_id = two.trans_id AND one.account_id = two.account_id)
//         ) AS three 
//         WHERE 
//             due_amount > 0 
//             AND account_id = ?
//     ";

//     $query = $this->db->query($sql, array($from_date, $to_date, $id));
//     return $query->result();
	
// }
	public function get_outstanding_individual_ledger($id, $from_date, $to_date)
{
    $sql = "
        SELECT * FROM (
            SELECT 
                one.*,
                (one.amount - COALESCE(two.received_amt, 0)) AS due_amount
            FROM (
                SELECT 
                    v.account_id,
                    v.trans_id,
                    v.voucher_code,
                    v.voucher_date,
                    v.amount,
                    g.group_no,
                    CASE 
                        WHEN g.group_no = 30 THEN c.cust_name 
                        WHEN g.group_no = 29 THEN s.supplier_name 
                        ELSE 'Unknown' 
                    END AS party_name
                FROM 
                    voucher_transaction v
                JOIN 
                    general_ledger g ON v.account_id = g.account_id
                LEFT JOIN 
                    customer_master c ON v.customer_id = c.customer_id
                LEFT JOIN 
                    supplier_master s ON v.account_id = s.supplier_id
                WHERE 
                    v.account_id = ?
                    AND v.cancel = 0
                    AND DATE(v.voucher_date) BETWEEN ? AND ?
                    AND v.voucher_type IN ('S', 'P') -- Sales for Debtors, Purchase for Creditors
            ) AS one
            LEFT JOIN (
                SELECT 
                    trans_id, account_id, SUM(amount) AS received_amt
                FROM 
                    voucher_transaction
                WHERE 
                    voucher_type = 'R' -- Receipt (you can adjust if needed)
                GROUP BY 
                    trans_id, account_id
            ) AS two
            ON (one.trans_id = two.trans_id AND one.account_id = two.account_id)
        ) AS three
        WHERE due_amount > 0
    ";

    $query = $this->db->query($sql, [$id, $from_date, $to_date]);
    return $query->result();
}


// public function get_receipt_header($voucher_code) {
//         $this->db->select('vt.*, cm.cust_name as customer_name, gl.account_name as credit_account_name');
//         $this->db->from('voucher_transaction vt');
//         $this->db->join('customer_master cm', 'cm.customer_id = vt.customer_id', 'left');
//         $this->db->join('general_ledger gl', 'gl.account_id = vt.account_id', 'left'); // Assuming account_id references credit account
//         $this->db->where('vt.voucher_code', $voucher_code);
//         $query = $this->db->get();

//         return $query->row(); 
// }
// public function get_receipt_header($voucher_code)
// {
//     $this->db->select('
//         vt.voucher_code,
//         vt.voucher_date,
//         vt.voucher_type,
//         SUM(vt.fc_amount) as amount,
//         vt.customer_id,
//         cm.customer_name as customer_name,
//         vt.transaction_type,
//         vt.transaction_no,
// 		vt.prepared_by,
// 		vt.approved_by,
//         gl.account_name as credit_account_name,
//         vt.narration,
//         GROUP_CONCAT(cr.invoice_code SEPARATOR ", ") AS invoice_codes,
//         GROUP_CONCAT(cr.invoice_amount SEPARATOR ", ") AS invoice_amounts,cu.currency_abbr,cu.conversion_rate,rm.employee_prepared as prepared_by,rm.employee_approved as approved_by
//     ');
//     $this->db->from('voucher_transaction vt');
//     $this->db->join('customer_master cm', 'cm.customer_id = vt.customer_id', 'left');
//     $this->db->join('general_ledger gl', 'gl.account_id = vt.account_id', 'left');
//     $this->db->join('currency_master cu', 'cu.currency_id = vt.currency_id', 'left');
//     $this->db->join('receipt_master rm','rm.voucher_code=')
//     // Join subquery to get Cr rows for same voucher_code
//     $this->db->join("(SELECT 
//                         voucher_code, 
//                         invoice_code, 
//                         invoice_amount 
//                     FROM voucher_transaction 
//                     WHERE drcr_type = 'Cr') cr", 'cr.voucher_code = vt.voucher_code', 'left');

//     $this->db->where('vt.voucher_code', $voucher_code);
//     $this->db->where('vt.voucher_type', 'R');
//     $this->db->where('vt.drcr_type', 'Dr'); // Only fetch main Debit row for header

//     $this->db->group_by('vt.voucher_code, vt.voucher_date, vt.voucher_type, vt.customer_id, cm.customer_name, vt.transaction_type, vt.transaction_no, gl.account_name, vt.narration');
//  //   echo $this->db->last_query(); exit;
//     return $this->db->get()->row();
// }

public function get_receipt_header($voucher_code)
{
    $this->db->select('
        vt.voucher_code,
        vt.voucher_date,
        vt.voucher_type,
        SUM(vt.fc_amount) as amount,
        vt.customer_id,
        cm.customer_name as customer_name,
        vt.transaction_type,
        vt.transaction_no,
        gl.account_name as credit_account_name,
        vt.narration,
        GROUP_CONCAT(cr.invoice_code SEPARATOR ", ") AS invoice_codes,
        GROUP_CONCAT(cr.invoice_amount SEPARATOR ", ") AS invoice_amounts,
        cu.currency_abbr,
        cu.conversion_rate,
        rm.employee_prepared as prepared_by,
        rm.employee_approved as approved_by
    ');
    $this->db->from('voucher_transaction vt');
    $this->db->join('customer_master cm', 'cm.customer_id = vt.customer_id', 'left');
    $this->db->join('general_ledger gl', 'gl.account_id = vt.account_id', 'left');
    $this->db->join('currency_master cu', 'cu.currency_id = vt.currency_id', 'left');
    
    // Pass FALSE as the 4th parameter to disable automatic backtick escaping for COLLATE
    $this->db->join(
        'receipt_master rm', 
        'rm.voucher_code COLLATE utf8mb4_general_ci = vt.voucher_code COLLATE utf8mb4_general_ci', 
        'left', 
        FALSE
    );

    // Join subquery to get Cr rows for same voucher_code
    $this->db->join("(SELECT 
                        voucher_code, 
                        invoice_code, 
                        invoice_amount 
                    FROM voucher_transaction 
                    WHERE drcr_type = 'Cr') cr", 'cr.voucher_code = vt.voucher_code', 'left');

    $this->db->where('vt.voucher_code', $voucher_code);
    $this->db->where('vt.voucher_type', 'R');
    $this->db->where('vt.drcr_type', 'Dr'); // Only fetch main Debit row for header

    $this->db->group_by('
        vt.voucher_code, 
        vt.voucher_date, 
        vt.voucher_type, 
        vt.customer_id, 
        cm.customer_name, 
        vt.transaction_type, 
        vt.transaction_no, 
        gl.account_name, 
        vt.narration,
        cu.currency_abbr,
        cu.conversion_rate,
        rm.employee_prepared,
        rm.employee_approved
    ');

    return $this->db->get()->row();
}
public function get_receipt_invoices($voucher_code)
{
   $this->db->select('vt.amount, vt.voucher_code, vt.trans_id, vt.customer_id, cm.cust_name as customer_name');
    $this->db->from('voucher_transaction vt');
    $this->db->join('customer_master cm', 'cm.customer_id = vt.customer_id', 'left'); // ensure LEFT JOIN
    $this->db->where('vt.voucher_code', $voucher_code);
    $this->db->where('vt.voucher_type', 'R');
    $this->db->where('vt.drcr_type', 'Dr');
    $query = $this->db->get();
    
    return $query->result();
}



public function get_receipt_details($voucher_code)
{
    $this->db->select('
        vt.voucher_code,
        vt.amount,
        vt.fc_amount,
        vt.exchange_rate,
        vt.currency_id,
        vt.drcr_type,
        vt.account_id,
        g.account_name,
        cm.customer_name,
        im.invoice_code,
        im.invoice_date
    ');

    $this->db->from('voucher_transaction vt');
    $this->db->join('customer_master cm', 'cm.customer_id = vt.customer_id', 'left');
    $this->db->join('invoice_master im', 'im.invoice_id = vt.trans_id', 'left');
    $this->db->join('general_ledger g', 'g.account_id = vt.account_id', 'left');

    $this->db->where('vt.voucher_code', $voucher_code);
    $this->db->where('vt.voucher_type', 'R');
    $this->db->where('vt.cancel', 0);

    // Keep Credit (Invoices) first, then Debit (Bank/Cash)
    $this->db->order_by("CASE WHEN vt.drcr_type='Cr' THEN 0 ELSE 1 END", "", false);

    return $this->db->get()->result();
}

function get_general_ledger_by_group_id($gid)
	{
		$query = $this->db->query("select account_id, account_name from general_ledger where group_no='$gid'");
		return $query->result();
	}

function get_receipt_records($id){
	$query = $this->db->query("SELECT a.*, c.*, i.invoice_code FROM voucher_transaction a LEFT JOIN customer_master c ON a.customer_id = c.customer_id LEFT JOIN invoice_master i ON a.trans_id = i.invoice_id WHERE a.voucher_code = '$id'; ");
	return $query->result();
}

public function get_payment_record($voucher_code) {

    $sql = "
        SELECT 
            vt.voucher_id,
            vt.voucher_code,
            vt.voucher_type,
            vt.voucher_date,
            vt.customer_id,
            sm.supplier_name AS supplier_name,
            vt.amount,
            vt.transaction_type,
            vt.transaction_no,
            vt.drcr_type,
            vt.trans_id,
            vt.invoice_code,
            vt.invoice_amount,
            gm.invoice_no,
            vt.prepared_by,
            vt.approved_by,

            gl.account_name

        FROM voucher_transaction vt
        LEFT JOIN supplier_master sm 
            ON sm.supplier_id = vt.customer_id

        LEFT JOIN general_ledger gl 
            ON vt.account_id = gl.account_id
            

        LEFT JOIN purchase_grn_master gm 
            ON vt.invoice_code = gm.grn_code

        WHERE vt.voucher_code = ? 
          AND vt.voucher_type = 'P'

        ORDER BY vt.voucher_id
    ";

    return $this->db->query($sql, [$voucher_code])->result();
}


public function add_bank_reconciliation_details()
{
    $inv_ids          = $this->input->post('inv_id') ?: [];
    $remark           = $this->input->post('remark');
    $account_id       = $this->input->post('account_id');
    $instrument_dates = $this->input->post('instrument_date') ?: [];
    $bank_dates       = $this->input->post('bank_date') ?: [];

    if (empty($inv_ids)) {
        return false;
    }

    // STEP 1: CALCULATE TOTAL AMOUNT
    $this->db->select_sum('amount');
    $this->db->where_in('voucher_id', $inv_ids);
    $query = $this->db->get('voucher_transaction');

    $row = $query->row();
    $total_amount = $row->amount ?? 0;


    // STEP 2: GET INSTRUMENT DATE & BANK DATE
    $instrument_date = null;
    $bank_date = null;

    foreach ($inv_ids as $id) {

        // Instrument Date
        if ($instrument_date === null && !empty($instrument_dates[$id])) {
            $instrument_date = $instrument_dates[$id];
        }

        // Bank Date
        if ($bank_date === null && !empty($bank_dates[$id])) {
            $bank_date = $bank_dates[$id];
        }
    }


    // STEP 3: INSERT BANK RECONCILIATION
    $reco_data = [
        'instrument_no'   => implode(',', $inv_ids),
        'instrument_date' => $instrument_date,
        'bank_date'       => $bank_date,
        'amount_no'       => $total_amount,
        'instrument_type' => 'BANK_RECO',
        'remark'          => $remark,
        'created_by'      => $this->session->userdata('user_id'),
        'created_date'    => date('Y-m-d H:i:s'),
        'bank_account_id' => $account_id
    ];

    $this->db->insert('bank_reconciliation', $reco_data);


    // STEP 4: UPDATE SELECTED VOUCHERS
    foreach ($inv_ids as $id) {

        $voucher_bank_date = !empty($bank_dates[$id])
            ? $bank_dates[$id]
            : null;

        $this->db->where('voucher_id', $id);

        $this->db->update('voucher_transaction', [
            'reco'      => 1,
            'bank_date' => $voucher_bank_date
        ]);
    }

    return true;
}
function update_bank_reconciliation_data($id)
{
	$data = array(
		'instrument_no' => $this->input->post('instrument_no'),
		'instrument_date' => date('Y-m-d', strtotime($this->input->post('date'))),
		'amount_no' => $this->input->post('amount_no'),
		'instrument_type' => $this->input->post('instrument_type'),
		'remark' => $this->input->post('remark'),
		'created_by'  => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d', strtotime($this->input->post('date'))),
		
	);

	$this->db->where('reconciliation_id', $id);
	$res = $this->db->update('bank_reconciliation', $data);


	if ($res) {
		$user_se_id = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'bank_reconciliation', 'reconciliation_id', $id);

		return true;
	} else {
		return false;
	}
}





function get_bank_reconciliation_list()
{
    // Get reconciliation records
    $this->db->select('*');
    $this->db->from('bank_reconciliation');
    $this->db->order_by('reconciliation_id', 'DESC');

    $records = $this->db->get()->result();

    foreach ($records as $r) {

        $r->from_account = '';
        $r->to_account   = '';

        // bank_date is now directly saved in bank_reconciliation
        // so no need to reset it

        // instrument_no contains voucher_id(s)
        $voucher_ids = array_filter(explode(',', $r->instrument_no));

        if (empty($voucher_ids)) {
            continue;
        }

        // Find selected voucher rows
        $this->db->select('
            voucher_code,
            voucher_date,
            voucher_type
        ');
        $this->db->from('voucher_transaction');
        $this->db->where_in('voucher_id', $voucher_ids);

        $selected_rows = $this->db->get()->result();

        if (empty($selected_rows)) {
            continue;
        }

        $voucher_codes = [];
        $voucher_type  = '';

        foreach ($selected_rows as $row) {

            $voucher_codes[] = $row->voucher_code;

            if (empty($voucher_type)) {
                $voucher_type = strtoupper(trim($row->voucher_type));
            }
        }

        $voucher_codes = array_unique($voucher_codes);

        // Get both Debit and Credit sides
        $this->db->select('
            vt.drcr_type,
            vt.account_id,
            vt.voucher_type,
            gl.account_name
        ');

        $this->db->from('voucher_transaction vt');

        $this->db->join(
            'general_ledger gl',
            'gl.account_id = vt.account_id',
            'left'
        );

        $this->db->where_in('vt.voucher_code', $voucher_codes);

        $transactions = $this->db->get()->result();

        $dr_account = '';
        $cr_account = '';

        foreach ($transactions as $trans) {

            $drcr = strtoupper(trim($trans->drcr_type));

            if ($drcr == 'DR') {
                $dr_account = $trans->account_name;
            }

            if ($drcr == 'CR') {
                $cr_account = $trans->account_name;
            }
        }

        /*
         * RECEIPT
         * Customer -> Cash/Bank
         *
         * Customer = Credit
         * Cash/Bank = Debit
         */
        if ($voucher_type == 'R') {

            $r->from_account = $cr_account;
            $r->to_account   = $dr_account;
        }

        /*
         * PAYMENT
         * Supplier -> Cash/Bank
         *
         * Supplier = Debit
         * Cash/Bank = Credit
         */
        elseif ($voucher_type == 'P') {

            $r->from_account = $dr_account;
            $r->to_account   = $cr_account;
        }

        // Fallback for other voucher types
        else {

            $r->from_account = $cr_account;
            $r->to_account   = $dr_account;
        }
    }

    return $records;
}


function get_bank_reconciliation_by_id($id)
{
	$query = $this->db->query("SELECT * FROM bank_reconciliation WHERE reconciliation_id = '$id'");		
	return $query->result();
}

/////////////Balance sheet data

public function get_balance_sheet_data($from_date, $to_date, $group_no) {
        // Query to get balances grouped by account group and ledger
        // Adjust table/field names as per your DB schema
$this->db->select("
        gl.group_no,
        ag.group_name,
        gl.account_id,
        gl.account_name,
        IFNULL(SUM(CASE WHEN vt.voucher_date < '{$from_date}' THEN 
            CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE -vt.amount END
        ELSE 0 END), 0) AS opening_balance,
        IFNULL(SUM(CASE WHEN vt.voucher_date BETWEEN '{$from_date}' AND '{$to_date}' AND vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END), 0) AS debit,
        IFNULL(SUM(CASE WHEN vt.voucher_date BETWEEN '{$from_date}' AND '{$to_date}' AND vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END), 0) AS credit,
        (
            IFNULL(SUM(CASE WHEN vt.voucher_date < '{$from_date}' THEN 
                CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE -vt.amount END
            ELSE 0 END), 0)
            +
            IFNULL(SUM(CASE WHEN vt.voucher_date BETWEEN '{$from_date}' AND '{$to_date}' AND vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END), 0)
            -
            IFNULL(SUM(CASE WHEN vt.voucher_date BETWEEN '{$from_date}' AND '{$to_date}' AND vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END), 0)
        ) AS closing_balance
    ");
    $this->db->from('general_ledger gl');
    $this->db->join('voucher_transaction vt', 'gl.account_id = vt.account_id', 'left');
    $this->db->join('account_group ag', 'gl.group_no = ag.group_no', 'left');
    $this->db->where('gl.group_no', $group_no);
    $this->db->group_by('gl.account_id');
    $this->db->order_by('ag.group_name, gl.account_name');

    $query = $this->db->get();
	 //   print_r('debug', 'Last Query: ' . $this->db->last_query());

    return $query->result();
    }
	public function get_account_name_by_id($account_id) {
    $this->db->select('account_name');
    $this->db->from('general_ledger');  // correct table name
    $this->db->where('account_id', $account_id);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row()->account_name;
    }
    return null;
}

// function get_reco_list() {
//     $account_id = $this->input->post('account_id');
//     $from = $this->input->post('from_date');
//     $to = $this->input->post('to_date');

//     $this->db->select('vt.*, gl.account_name');
//     $this->db->from('voucher_transaction vt');
//     $this->db->join('general_ledger gl', 'vt.customer_id = gl.account_id', 'left');
    
//     $this->db->where_in('vt.voucher_type', ['P', 'R']);
//     $this->db->where('vt.account_id', $account_id);

//     // Fix: Group the reco condition properly
//     $this->db->group_start();
//     $this->db->where('vt.reco <>', '1');
//     $this->db->or_where('vt.reco IS NULL', null, false);
//     $this->db->group_end();

//     if (!empty($from) && !empty($to)) {
//         $this->db->where('vt.voucher_date >=', $from);
//         $this->db->where('vt.voucher_date <=', $to);
//     }

//     $this->db->order_by('vt.voucher_date', 'DESC');

//     $query = $this->db->get();
//     return $query->result();
// }
public function get_tally_trial_balance($from_date, $to_date, $branch_id = null)
{
    // Append full time bounds to safely match DATETIME columns
    $from_datetime = $from_date . ' 00:00:00';
    $to_datetime   = $to_date   . ' 23:59:59';

    $branch_condition = "";
    $query_params = [];

    // Param sequence for Subquery / Conditional SUMs
    $query_params[] = $from_datetime; // Opening Balance limit
    $query_params[] = $from_datetime; // Period Debit start
    $query_params[] = $to_datetime;   // Period Debit end
    $query_params[] = $from_datetime; // Period Credit start
    $query_params[] = $to_datetime;   // Period Credit end

    if (!empty($branch_id)) {
        $branch_condition = " AND vt.branch_id = ? ";
        $query_params[] = $branch_id;
    }

    $sql = "
        SELECT 
            COALESCE(ag.group_name, 'Unassigned') AS group_name,
            gl.account_id,
            gl.account_name,
            
            -- Opening Balance (prior to $from_datetime)
            SUM(CASE 
                WHEN vt.voucher_date < ? THEN 
                    (CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE -vt.amount END)
                ELSE 0 
            END) AS opening_balance,

            -- Period Debit
            SUM(CASE 
                WHEN vt.voucher_date BETWEEN ? AND ? AND vt.drcr_type = 'Dr' THEN vt.amount 
                ELSE 0 
            END) AS period_debit,

            -- Period Credit
            SUM(CASE 
                WHEN vt.voucher_date BETWEEN ? AND ? AND vt.drcr_type = 'Cr' THEN vt.amount 
                ELSE 0 
            END) AS period_credit

        FROM general_ledger gl
        INNER JOIN voucher_transaction vt ON gl.account_id = vt.account_id
        LEFT JOIN account_group ag ON ag.group_no = gl.group_no
        WHERE vt.cancel = 0 
          $branch_condition
        GROUP BY gl.account_id, ag.group_name, gl.account_name
        HAVING opening_balance <> 0 OR period_debit <> 0 OR period_credit <> 0
        ORDER BY ag.group_name, gl.account_name
    ";

    return $this->db->query($sql, $query_params)->result_array();
}
	 public function get_group_totals($from_date, $to_date, $branch_id = null)
{
    $params = [$from_date, $to_date];

    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND vt.branch_id = ? ";
        $params[] = $branch_id;
    }

    $sql = "
        SELECT
            ag.group_name,
            SUM(CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END) AS debit,
            SUM(CASE WHEN vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END) AS credit
        FROM voucher_transaction vt
        JOIN general_ledger gl ON gl.account_id = vt.account_id
        LEFT JOIN account_group ag ON ag.group_no = gl.group_no
        WHERE vt.cancel = 0
            AND vt.voucher_date BETWEEN ? AND ?
            $branch_condition
        GROUP BY ag.group_name
        ORDER BY ag.group_name
    ";

    $query = $this->db->query($sql, $params);

    $result = $query->result_array();

    $group_totals = [];
    foreach ($result as $row) {
        $group_totals[$row['group_name']] = $row;
    }

    return $group_totals;
}

	public function get_purchase_vat_summary($from_date = null, $to_date = null)
		{
			$this->db->select("
				drcr_type,
				SUM(amount) AS total_amount
			");
			$this->db->from('voucher_transaction');
    $this->db->where_in('voucher_type', ['N', 'J', 'D', 'C', 'EX']);
			$this->db->where('cancel', 0);

		 if (!empty($from_date) && !empty($to_date)) {
        $this->db->where('voucher_date >=', $from_date . " 00:00:00");
        $this->db->where('voucher_date <=', $to_date . " 23:59:59");
    }


			$this->db->group_by('drcr_type');
			$query = $this->db->get();
			$rows = $query->result();

			// Prepare summary
			$summary = [
				'input' => ['taxable' => 0, 'vat' => 0, 'total' => 0],
				'output' => ['taxable' => 0, 'vat' => 0, 'total' => 0]
			];

			foreach ($rows as $row) {
				$total = $row->total_amount;
				$taxable = $total / 1.05; // Assuming 5% VAT rate
				$vat = $total - $taxable;

				if (strtoupper($row->drcr_type) === 'DR') {
					$summary['input'] = [
						'taxable' => $taxable,
						'vat' => $vat,
						'total' => $total
					];
				} elseif (strtoupper($row->drcr_type) === 'CR') {
					$summary['output'] = [
						'taxable' => $taxable,
						'vat' => $vat,
						'total' => $total
					];
				}
			}

			return (object) $summary;
		}

public function get_voucher_vat_details($from_date = null, $to_date = null)
{
    $this->db->select("
        voucher_id,
        voucher_code,
        voucher_date,
        voucher_type,
        drcr_type,
        amount
    ");
    $this->db->from('voucher_transaction');
    $this->db->where_in('voucher_type', ['N', 'J', 'D', 'C', 'EX']);
    $this->db->where('cancel', 0);

   
		 if (!empty($from_date) && !empty($to_date)) {
        $this->db->where('voucher_date >=', $from_date . " 00:00:00");
        $this->db->where('voucher_date <=', $to_date . " 23:59:59");
    }

    $this->db->order_by('voucher_date', 'ASC');
    $query = $this->db->get();
    $rows = $query->result();

    $data = [
        'input' => [],
        'output' => [],
        'totals' => [
            'input_taxable' => 0,
            'input_vat' => 0,
            'output_taxable' => 0,
            'output_vat' => 0,
        ]
    ];

    foreach ($rows as $row) {
        $total = $row->amount;
        $taxable = $total / 1.05; // Assuming 5% VAT
        $vat = $total - $taxable;

        $entry = (object)[
            'voucher_code'   => $row->voucher_code,
            'voucher_date'   => $row->voucher_date,
            'voucher_type'   => $row->voucher_type,
            'taxable_amount' => round($taxable, 2),
            'vat_amount'     => round($vat, 2),
            'total'          => round($total, 2)
        ];

        if (strtoupper($row->drcr_type) === 'DR') {
            $data['input'][] = $entry;
            $data['totals']['input_taxable'] += $taxable;
            $data['totals']['input_vat'] += $vat;
        } elseif (strtoupper($row->drcr_type) === 'CR') {
            $data['output'][] = $entry;
            $data['totals']['output_taxable'] += $taxable;
            $data['totals']['output_vat'] += $vat;
        }
    }

    return (object)$data;
}

public function get_cashflow_summary($from_date, $to_date, $branch_id = null)
{
    $branch_sql = "";

    if (!empty($branch_id)) {
        $branch_sql = " AND vt.branch_id = " . $this->db->escape($branch_id);
    }

    $sql = "
        SELECT
            DATE(vt.voucher_date) AS trx_date,
            COALESCE(ag.group_name, 'Ungrouped') AS account_group,
            gl.account_id,
            gl.account_name,

            SUM(CASE WHEN LOWER(vt.drcr_type) = 'cr' THEN vt.amount ELSE 0 END) AS cash_inflows,
            SUM(CASE WHEN LOWER(vt.drcr_type) = 'dr' THEN vt.amount ELSE 0 END) AS cash_outflows,

            SUM(CASE WHEN LOWER(vt.drcr_type) = 'cr' THEN vt.amount ELSE 0 END) -
            SUM(CASE WHEN LOWER(vt.drcr_type) = 'dr' THEN vt.amount ELSE 0 END) AS net_cashflow

        FROM voucher_transaction vt
        LEFT JOIN general_ledger gl ON vt.account_id = gl.account_id
        LEFT JOIN account_group ag ON gl.group_no = ag.group_no

        WHERE vt.voucher_date BETWEEN ? AND ?
        $branch_sql

        GROUP BY
            trx_date,
            account_group,
            gl.account_id,
            gl.account_name

        ORDER BY
            trx_date,
            account_group,
            gl.account_name
    ";

    return $this->db->query($sql, [$from_date, $to_date])->result();
}

public function delete_account_group($id)
{
    $this->db->where('group_no', $id);
    $this->db->delete('account_group');
}
function get_reco_list($account_id, $from = null, $to = null)
{
    $this->db->select('
        opposite.*,
        gl.account_name
    ');

    // First find the voucher row belonging to selected account
    $this->db->from('voucher_transaction selected');

    // Find opposite row of same voucher
    $this->db->join(
        'voucher_transaction opposite',
        'opposite.voucher_code = selected.voucher_code
         AND opposite.voucher_id != selected.voucher_id',
        'inner'
    );

    // Get opposite account name
    $this->db->join(
        'general_ledger gl',
        'gl.account_id = opposite.account_id',
        'left'
    );

    // Selected account
    $this->db->where('selected.account_id', $account_id);

    // Receipt / Payment only
    $this->db->where_in('selected.voucher_type', ['R', 'P']);

    // Same voucher type
    $this->db->where('opposite.voucher_type = selected.voucher_type', null, false);

    // Only unreconciled selected transaction
    $this->db->group_start();
        $this->db->where('selected.reco', '0');
        $this->db->or_where('selected.reco IS NULL', null, false);
    $this->db->group_end();

    if (!empty($from)) {
        $this->db->where('DATE(selected.voucher_date) >=', $from);
    }

    if (!empty($to)) {
        $this->db->where('DATE(selected.voucher_date) <=', $to);
    }

    $this->db->order_by('selected.voucher_date', 'DESC');

    return $this->db->get()->result();
}

public function prepare_balance_sheet($to_date, $branch_id = null)
	{
		$rows = $this->get_balance_sheet_raw($to_date, $branch_id);

		$groups = [];

		foreach ($rows as $row) {

			if (!isset($groups[$row->group_no])) {
				$groups[$row->group_no] = (object)[
					'group_no' => $row->group_no,
					'group_name' => $row->group_name,
					'parent_group' => $row->parent_group,
					'root_type' => $row->root_type, // ✅ FIXE
					'balance' => 0,
					'children' => [],
					'ledgers' => []
				];
			}

			if ($row->account_id) {

				$balance = $row->closing_balance; // ✅ USE SQL VALUE

				$groups[$row->group_no]->ledgers[] = (object)[
					'name' => $row->account_name,
					'balance' => $balance,
					'account_id' => $row->account_id
				];

				$groups[$row->group_no]->balance += $balance;
			}
		}

		$tree = $this->build_tree($groups);

		$this->calculate_totals($tree);
		// echo '<pre>';
		// print_r($tree);
		// exit;
		return $tree;
	}

	public function get_balance_sheet_raw($to_date, $branch_id = null)
{
    
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    $sql = "SELECT 
        ag.group_no,
        ag.group_name,
        root.group_name AS root_type,
        ag.parent_group,
       
        gl.account_id,
        gl.account_name,
        gl.opening_bal_type,

        COALESCE(vt.trans_balance, 0) AS trans_balance,

        (
            CASE 
                WHEN gl.opening_bal_type = 'Dr' THEN gl.opening_balance
                ELSE -gl.opening_balance
            END
            + COALESCE(vt.trans_balance, 0)
        ) AS closing_balance

    FROM account_group ag

    LEFT JOIN general_ledger gl 
        ON gl.group_no = ag.group_no

    LEFT JOIN account_group root 
        ON root.group_no = (
            CASE 
                WHEN ag.parent_group = 0 THEN ag.group_no
                ELSE ag.parent_group
            END
        )

   LEFT JOIN (
    SELECT 
        vt.account_id,
        SUM(
            CASE 
                WHEN vt.drcr_type = 'Dr' THEN vt.amount
                WHEN vt.drcr_type = 'Cr' THEN -vt.amount
            END
        ) AS trans_balance
    FROM voucher_transaction vt
    INNER JOIN general_ledger gl
        ON gl.account_id = vt.account_id
    WHERE vt.cancel = 0
      AND DATE(vt.voucher_date) <= " . $this->db->escape($to_date) . "
      " . (!empty($branch_id) ? " AND gl.branch_id = " . $this->db->escape($branch_id) : "") . "
    GROUP BY vt.account_id
) vt 
ON vt.account_id = gl.account_id

    WHERE (ag.pandl = 0 OR ag.pandl IS NULL)
    ";

    return $this->db->query($sql)->result();
}

private function build_tree($groups)
	{
		$tree = [];
		foreach ($groups as $group) {
			if ($group->parent_group == 0) {
				$tree[$group->group_no] = $group;
			} else {
				if ($group->parent_group != 0 && isset($groups[$group->parent_group])) {
					$groups[$group->parent_group]->children[] = $group;
				}
			}
		}
		return array_values($tree);
	}

	private function calculate_totals(&$groups)
	{
		foreach ($groups as &$group) {
			if (!empty($group->children)) {
				$this->calculate_totals($group->children);
				foreach ($group->children as $child) {
					$group->balance += $child->balance;
				}
			}
		}
	}
function get_profit_loss($from_date, $to_date)
	{
		$sql = "
    SELECT 
        SUM(
            CASE 
                WHEN vt.drcr_type = 'Dr' THEN vt.amount 
                ELSE -vt.amount 
            END
        ) AS profit_loss
    FROM voucher_transaction vt
    JOIN general_ledger gl ON gl.account_id = vt.account_id
    JOIN account_group ag ON ag.group_no = gl.group_no
    WHERE ag.pandl = 1
    AND vt.cancel = 0 AND COALESCE(vt.voucher_type, '') <> 'YE'
    AND vt.voucher_date BETWEEN '$from_date' AND '$to_date'
    ";

		return $this->db->query($sql)->row()->profit_loss ?? 0;
	}

public function get_ledger_transactions($account_id, $from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT 
            v.voucher_date AS date,
            v.voucher_code as vcode, v.voucher_type as vtype,

             g.account_name AS ledger_name,v.drcr_type,

            CASE 
                WHEN v.drcr_type = 'Dr' THEN v.amount
                ELSE -v.amount
            END AS amount,v.narration
        FROM voucher_transaction v
        JOIN general_ledger g ON g.account_id = v.account_id
        WHERE v.account_id = '$account_id'
        AND v.cancel = 0
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        ORDER BY v.voucher_date ASC
    ")->result();
}


public function get_income($from, $to, $branch_id = '')
{
    $branch_condition = '';

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT 
            g.account_id, 
            g.account_name,

            COALESCE(
                SUM(
                    CASE 
                        WHEN v.drcr_type = 'Cr' 
                        THEN v.amount 
                        ELSE 0 
                    END
                )
                -
                SUM(
                    CASE 
                        WHEN v.drcr_type = 'Dr' 
                        THEN v.amount 
                        ELSE 0 
                    END
                ),
                0
            ) AS total

        FROM general_ledger g

        LEFT JOIN voucher_transaction v 
            ON v.account_id = g.account_id
            AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
            AND v.voucher_date >= '$from 00:00:00'
            AND v.voucher_date <= '$to 23:59:59'
            $branch_condition

        WHERE g.group_no IN (
            SELECT group_no 
            FROM account_group 
            WHERE parent_group = 3 
               OR group_no = 3
        )

        GROUP BY 
            g.account_id,
            g.account_name

            HAVING total <> 0
    ")->result();
}

public function get_expense($from, $to, $branch_id = '')
{
    $branch_condition = '';

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT 
            g.account_id, 
            g.account_name,

            COALESCE(
                ABS(
                    SUM(
                        CASE 
                            WHEN v.drcr_type = 'Dr' 
                            THEN v.amount 
                            ELSE 0 
                        END
                    )
                    -
                    SUM(
                        CASE 
                            WHEN v.drcr_type = 'Cr' 
                            THEN v.amount 
                            ELSE 0 
                        END
                    )
                ),
                0
            ) AS total

        FROM general_ledger g

        LEFT JOIN voucher_transaction v 
            ON v.account_id = g.account_id
            AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
            AND v.voucher_date >= '$from 00:00:00'
            AND v.voucher_date <= '$to 23:59:59'
            $branch_condition

        WHERE g.group_no IN (
            SELECT group_no 
            FROM account_group 
            WHERE parent_group = 4 
               OR group_no = 4
        )

        GROUP BY 
            g.account_id,
            g.account_name

            HAVING total <> 0
    ")->result();
}
public function get_account_trial_balance_new($from_date, $to_date)
{
    $sql = "
        SELECT 
            ag.group_name,
            gl.account_name,
            SUM(CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END) AS debit,
            SUM(CASE WHEN vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END) AS credit
        FROM voucher_transaction vt
        JOIN general_ledger gl ON gl.account_id = vt.account_id
        LEFT JOIN account_group ag ON ag.group_no = gl.group_no
        WHERE vt.cancel = 0
            AND DATE(vt.voucher_date) BETWEEN ? AND ?
        GROUP BY vt.account_id, ag.group_name, gl.account_name
        HAVING debit <> 0 OR credit <> 0
        ORDER BY ag.group_name, gl.account_name
    ";

    $query = $this->db->query($sql, [$from_date, $to_date]);
    return $query->result_array();
}

public function get_account_totals($from, $to, $branch_id, $group_type) {
    $this->db->select('a.account_id, a.account_name, SUM(vt.amount) as total');
    $this->db->from('voucher_transaction vt');
    $this->db->join('general_ledger a', 'a.account_id = vt.account_id', 'inner');
    
    // Map account group types according to your system's group column/name
    $this->db->where('a.group_no', $group_type);
    
    // Filter out canceled transactions
    $this->db->where('vt.cancel', 0);
    
    // Date range filter
    $this->db->where('DATE(vt.voucher_date) >=', $from);
    $this->db->where('DATE(vt.voucher_date) <=', $to);
    
    // Optional branch filter
    if (!empty($branch_id)) {
        $this->db->where('vt.branch_id', $branch_id);
    }
    
    $this->db->group_by('vt.account_id');
    $query = $this->db->get();
    
    return $query->result();
}
public function get_account_details_by_group($group_name, $from_date, $to_date, $branch_id = null)
{
    $params = [$group_name, $from_date, $to_date];
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND vt.branch_id = ? ";
        $params[] = $branch_id;
    }

    // Determine normal balance sign: Expenses/Purchases = Debit (Dr - Cr), Sales/Incomes = Credit (Cr - Dr)
    $is_debit_group = in_array($group_name, ['Purchase Accounts', 'Direct Expenses', 'Indirect Expenses']);
    $balance_calc = $is_debit_group 
        ? "SUM(CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE -vt.amount END)" 
        : "SUM(CASE WHEN vt.drcr_type = 'Cr' THEN vt.amount ELSE -vt.amount END)";

    $sql = "
        SELECT 
            gl.account_id,
            gl.account_name,
            {$balance_calc} AS total
        FROM voucher_transaction vt
        JOIN general_ledger gl ON gl.account_id = vt.account_id
        JOIN account_group ag ON ag.group_no = gl.group_no
        WHERE ag.group_name = ?
            AND vt.cancel = 0
            AND vt.voucher_date BETWEEN ? AND ?
            {$branch_condition}
        GROUP BY gl.account_id, gl.account_name
        HAVING total != 0
        ORDER BY gl.account_name
    ";

    return $this->db->query($sql, $params)->result();
}
public function get_sales_accounts($from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT 
            g.account_id, 
            g.account_name,
            SUM(CASE WHEN v.drcr_type = 'Cr' THEN v.amount ELSE 0 END) -
            SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE 0 END) AS total
        FROM general_ledger g
        JOIN voucher_transaction v 
            ON v.account_id = g.account_id
        WHERE g.group_no = 14
        AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        GROUP BY g.account_id
    ")->result();
}
    public function get_purchase_accounts($from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT 
            g.account_id, 
            g.account_name,
            SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE 0 END) -
            SUM(CASE WHEN v.drcr_type = 'Cr' THEN v.amount ELSE 0 END) AS total
        FROM general_ledger g
        JOIN voucher_transaction v 
            ON v.account_id = g.account_id
        WHERE g.group_no = 13
        AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        GROUP BY g.account_id
    ")->result();
}

   public function get_direct_income($from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT g.account_id, g.account_name,
        SUM(CASE WHEN v.drcr_type = 'Cr' THEN v.amount ELSE 0 END) -
        SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE 0 END) AS total
        FROM general_ledger g
        JOIN voucher_transaction v ON v.account_id = g.account_id
        WHERE g.group_no = 10
        AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        GROUP BY g.account_id
    ")->result();
}
   public function get_direct_expense($from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT g.account_id, g.account_name,
        SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE 0 END) -
        SUM(CASE WHEN v.drcr_type = 'Cr' THEN v.amount ELSE 0 END) AS total
        FROM general_ledger g
        JOIN voucher_transaction v ON v.account_id = g.account_id
        WHERE g.group_no = 9
        AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        GROUP BY g.account_id
    ")->result();
}

    // --- PROFIT & LOSS QUERIES (BOTTOM HALF) ---

  public function get_indirect_income($from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT g.account_id, g.account_name,
        SUM(CASE WHEN v.drcr_type = 'Cr' THEN v.amount ELSE 0 END) -
        SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE 0 END) AS total
        FROM general_ledger g
        JOIN voucher_transaction v ON v.account_id = g.account_id
        WHERE g.group_no = 12
        AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        GROUP BY g.account_id
    ")->result();
}
   public function get_indirect_expense($from, $to, $branch_id = null)
{
    $branch_condition = "";

    if (!empty($branch_id)) {
        $branch_condition = " AND v.branch_id = " . $this->db->escape($branch_id);
    }

    return $this->db->query("
        SELECT g.account_id, g.account_name,
        SUM(CASE WHEN v.drcr_type = 'Dr' THEN v.amount ELSE 0 END) -
        SUM(CASE WHEN v.drcr_type = 'Cr' THEN v.amount ELSE 0 END) AS total
        FROM general_ledger g
        JOIN voucher_transaction v ON v.account_id = g.account_id
        WHERE g.group_no = 11
        AND v.cancel = 0 AND COALESCE(v.voucher_type, '') <> 'YE'
        AND DATE(v.voucher_date) BETWEEN '$from' AND '$to'
        $branch_condition
        GROUP BY g.account_id
    ")->result();
}
public function get_daybook($from_date, $to_date)
{
    $this->db->select("
        DATE(v.voucher_date) AS trx_date,
        v.voucher_code,
        v.voucher_type,
        gl.account_name,
        v.amount,
        v.drcr_type,
        v.narration
    ");

    $this->db->from('voucher_transaction v');
    $this->db->join('general_ledger gl', 'v.account_id = gl.account_id');

    $this->db->where('DATE(v.voucher_date) >=', $from_date);
    $this->db->where('DATE(v.voucher_date) <=', $to_date);
    $this->db->where("COALESCE(v.voucher_type,'') <> 'YE'", NULL, FALSE);   // year-end closing is not a day's transaction

    $this->db->order_by('v.voucher_date', 'ASC');
    $this->db->order_by('v.voucher_code', 'ASC');

    return $this->db->get()->result();
}

/**
 * Expense entry (voucher type EX).
 * Amounts on the form are in the selected currency; AED = amount x exchange_rate (see Voucher_post_model).
 * Returns the voucher code, or array('error' => message).
 */
function add_expense_entry()
{
    $this->load->model('Voucher_post_model');
    $this->load->helper('account');
    $vp = $this->Voucher_post_model;

    $date = acc_parse_date($this->input->post('v_date'));
    if ($date === '') return array('error' => 'Enter a valid voucher date.');
    $branch_id = (int) $this->input->post('branch_id');
    if ($branch_id <= 0) return array('error' => 'Select the branch.');

    $err = voucher_period_error($date, $branch_id);
    if ($err !== '') return array('error' => $err);

    $cur = $vp->currency($this->input->post('currency_id'), $this->input->post('exchange_rate'));
    if (is_string($cur)) return array('error' => $cur);
    list($currency_id, $rate, $is_base) = $cur;

    // this form has one amount column, in the voucher currency
    $dr = $vp->read_lines($this->input->post('debtor'), array(), $this->input->post('dr_amount'), $rate, $is_base);
    if (is_string($dr)) return array('error' => $dr);
    $cr = $vp->read_lines($this->input->post('creditor'), array(), $this->input->post('cr_amount'), $rate, $is_base);
    if (is_string($cr)) return array('error' => $cr);
    if (($e = $vp->balance($dr, $cr)) !== '') return array('error' => $e);

    $vtime   = $this->input->post('vtime');
    $vtime   = preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', (string) $vtime) ? $vtime : date('H:i:s');
    $user_id = (int) $this->session->userdata('user_id');

    $this->db->trans_start();
    $code = $vp->next_code('ADL/EX/' . date('y', strtotime($date)) . '/', 'EX');
    $common = array(
        'voucher_code'        => $code,
        'voucher_date'        => $date . ' ' . date('H:i:s', strtotime($vtime)),
        'voucher_type'        => 'EX',
        'trans_type'          => 'EX',
        'narration'           => $this->input->post('narration'),
        'recordCreatedBy'     => $user_id,
        'branch_id'           => $branch_id,
        'currency_id'         => $currency_id,
        'exchange_rate'       => $rate,
        'cancel'              => 0,
        'supplier_invoice_no' => $this->input->post('supplier_invoice_no'),
    );
    $vp->insert_lines($dr, 'Dr', $common);
    $vp->insert_lines($cr, 'Cr', $common);
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) return array('error' => 'The expense could not be saved. Nothing was changed.');

    $page_name = explode('index.php/', isset($_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] : '');
    $this->load->helper('log');
    add_log_entry($user_id, 1, isset($page_name[1]) ? $page_name[1] : 'accounts/add_expense_entry_details', 'voucher_transaction', 'voucher_code', $code);
    return $code;
}

function get_expense_entry_records($from, $to)
{
    $from_date = date('Y-01-01', strtotime($from));
    $to_date   = date('Y-12-31', strtotime($to));

    $query = $this->db->query("
        SELECT
            MIN(voucher_id) AS voucher_id,
            voucher_code,
            voucher_date,
            narration,
            cancel,

            SUM(CASE
                    WHEN drcr_type='Dr' AND account_id <> 226
                    THEN amount
                    ELSE 0
                END) AS expense,

            SUM(CASE
                    WHEN drcr_type='Dr' AND account_id = 226
                    THEN amount
                    ELSE 0
                END) AS vat,

            SUM(CASE
                    WHEN drcr_type='Cr'
                    THEN amount
                    ELSE 0
                END) AS total

        FROM voucher_transaction

        WHERE voucher_type='EX'
        AND DATE(voucher_date) BETWEEN '$from_date' AND '$to_date'

        GROUP BY voucher_code

        ORDER BY DATE(voucher_date) DESC, voucher_code DESC
    ");

    return $query->result();
}

public function get_invoice_items($invoice_id)
{
    return $this->db
            ->where('invoice_id',$invoice_id)
            ->get('invoice_product')
            ->result();
}

public function get_credit_note_master($credit_note_id)
{
    return $this->db
        ->where('id', $credit_note_id)
        ->get('credit_note_master')
        ->row();
}

public function get_credit_note_items($credit_note_id)
{
    $this->db->select('cd.*, im.item_name');
    $this->db->from('credit_note_details cd');
    $this->db->join('item_master im', 'im.item_id = cd.product_id', 'left');
    $this->db->where('cd.credit_note_id', $credit_note_id);

    return $this->db->get()->result();
}
public function update_credit_note()
{
    $this->db->trans_begin();
    try {
        $credit_note_id = (int)$this->input->post('credit_note_id');
        if ($credit_note_id <= 0) {
            throw new Exception('Invalid Credit Note ID passed from form.');
        }

        $master = $this->db->get_where('credit_note_master', array('id' => $credit_note_id))->row();
        if (!$master) {
            throw new Exception('Credit Note record not found for ID: ' . $credit_note_id);
        }

        $invoice_id     = (int)$this->input->post('invoice_id');
        $branch_id       = (int)$this->input->post('branch_id');
        $currency_id     = (int)$this->input->post('currency_id');
        $cost_center_id  = $this->input->post('cost_center_id') ?: null;
        $v_date          = trim($this->input->post('v_date'));
        $vtime           = trim($this->input->post('vtime'));
        $narration       = trim($this->input->post('narration'));
        $apply_vat       = $this->input->post('apply_vat') ? 1 : 0;
        $user_id         = (int)$this->session->userdata('user_id');

        $date_obj = DateTime::createFromFormat('d-m-Y', $v_date);
        if (!$date_obj) {
            throw new Exception('Invalid date format provided.');
        }
        $voucher_date = $date_obj->format('Y-m-d') . ' ' . ($vtime ?: date('H:i:s'));

        // Process Debits
        $debit_accounts = $this->input->post('debtor') ?: array();
        $debit_amounts  = $this->input->post('dr_amount') ?: array();
        $debit_lines    = array();
        $debit_base_total = 0;

        foreach ($debit_accounts as $i => $acc_id) {
            $acc_id = (int)$acc_id;
            $amt    = isset($debit_amounts[$i]) ? round((float)$debit_amounts[$i], 2) : 0;
            if ($acc_id > 0 && $amt > 0) {
                $debit_base_total += $amt;
                $debit_lines[] = array('account_id' => $acc_id, 'amount' => $amt);
            }
        }

        $vat_amount  = $apply_vat ? round(($debit_base_total * 5) / 100, 2) : 0;
        $grand_total = round($debit_base_total + $vat_amount, 2);

        // Process Credits
        $credit_accounts = $this->input->post('creditor') ?: array();
        $credit_amounts  = $this->input->post('cr_amount') ?: array();
        $credit_lines    = array();
        $credit_total    = 0;

        foreach ($credit_accounts as $i => $acc_id) {
            $acc_id = (int)$acc_id;
            $amt    = isset($credit_amounts[$i]) ? round((float)$credit_amounts[$i], 2) : 0;
            if ($acc_id > 0 && $amt > 0) {
                $credit_total += $amt;
                $credit_lines[] = array('account_id' => $acc_id, 'amount' => $amt);
            }
        }

        if (abs($grand_total - $credit_total) > 0.01) {
            throw new Exception('Debit and Credit totals must match. Debit: ' . $grand_total . ', Credit: ' . $credit_total);
        }

        // Update Master Table
        $update_master = array(
            'invoice_id'  => $invoice_id,
            'branch_id'   => $branch_id,
            'currency_id' => $currency_id,
            'apply_vat'   => $apply_vat,
            'vat_amount'  => $vat_amount,
            'base_amount' => $debit_base_total,
            'grand_total' => $grand_total,
            'narration'   => $narration
        );
        $this->db->where('id', $credit_note_id)->update('credit_note_master', $update_master);

        // Clear existing transactions and items for clean update
        $this->db->delete('voucher_transaction', array('voucher_code' => $master->voucher_code));
        $this->db->delete('credit_note_details', array('credit_note_id' => $credit_note_id));

        // Re-insert Debit Entries
        foreach ($debit_lines as $line) {
            $this->db->insert('voucher_transaction', array(
                'voucher_code'    => $master->voucher_code,
                'voucher_date'    => $voucher_date,
                'voucher_type'    => 'C',
                'account_id'      => $line['account_id'],
                'amount'          => $line['amount'],
                'drcr_type'       => 'Dr',
                'narration'       => $narration,
                'trans_type'      => 'C',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'currency_id'     => $currency_id,
                'cost_center_id'  => $cost_center_id
            ));
        }

        // Re-insert VAT Transaction
        if ($vat_amount > 0) {
            $vat_account_id = $this->get_output_vat_account_id();
            $this->db->insert('voucher_transaction', array(
                'voucher_code'    => $master->voucher_code,
                'voucher_date'    => $voucher_date,
                'voucher_type'    => 'C',
                'account_id'      => $vat_account_id,
                'amount'          => $vat_amount,
                'drcr_type'       => 'Dr',
                'narration'       => $narration,
                'trans_type'      => 'C',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'currency_id'     => $currency_id,
                'cost_center_id'  => $cost_center_id
            ));
        }

        // Re-insert Credit Entries
        foreach ($credit_lines as $line) {
            $this->db->insert('voucher_transaction', array(
                'voucher_code'    => $master->voucher_code,
                'voucher_date'    => $voucher_date,
                'voucher_type'    => 'C',
                'account_id'      => $line['account_id'],
                'amount'          => $line['amount'],
                'drcr_type'       => 'Cr',
                'narration'       => $narration,
                'trans_type'      => 'C',
                'recordCreatedBy' => $user_id,
                'branch_id'       => $branch_id,
                'currency_id'     => $currency_id,
                'cost_center_id'  => $cost_center_id
            ));
        }

        // Re-insert Product Details
        $return_products  = $this->input->post('return_product') ?: array();
        $return_qty_arr   = $this->input->post('return_qty') ?: array();
        $return_price_arr = $this->input->post('return_price') ?: array();

        foreach ($return_products as $key => $product_id) {
            $product_id = (int)$product_id;
            $qty   = isset($return_qty_arr[$product_id]) ? (float)$return_qty_arr[$product_id] : (isset($return_qty_arr[$key]) ? (float)$return_qty_arr[$key] : 0);
            $price = isset($return_price_arr[$product_id]) ? (float)$return_price_arr[$product_id] : (isset($return_price_arr[$key]) ? (float)$return_price_arr[$key] : 0);

            if ($product_id > 0 && $qty > 0) {
                $this->db->insert('credit_note_details', array(
                    'credit_note_id' => $credit_note_id,
                    'invoice_id'     => $invoice_id,
                    'product_id'     => $product_id,
                    'qty'            => $qty,
                    'price'          => $price,
                    'total'          => round($qty * $price, 2)
                ));
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Database operation failed.');
        }

        $this->db->trans_commit();
        return array('status' => true);

    } catch (Exception $e) {
        $this->db->trans_rollback();
        return array('status' => false, 'message' => $e->getMessage());
    }
}
function get_payment_ledger_details($vcode)
{
    return $this->db->query("
        SELECT
            vt.drcr_type,
            vt.amount,
            gl.account_name
        FROM voucher_transaction vt
        LEFT JOIN general_ledger gl
            ON gl.account_id = vt.account_id
        WHERE vt.voucher_code = '$vcode'
        ORDER BY vt.drcr_type DESC
    ")->result();
}

function get_voucher_records($id)
{
    $this->db->select('voucher_transaction.*, currency_master.currency_abbr');
    $this->db->from('voucher_transaction');
    $this->db->join('currency_master', 'currency_master.currency_id = voucher_transaction.currency_id', 'left');
    $this->db->where('voucher_transaction.voucher_code', $id);
    $this->db->limit(1);

    $query = $this->db->get();
    return $query->row();
}

  function get_account_group_name_details($vcode)
{
    $query = $this->db->query("
        SELECT 
            one.*,
            two.account_name 
        FROM 
            voucher_transaction one
        LEFT JOIN 
            general_ledger two 
        ON 
            one.account_id = two.account_id
        WHERE 
            one.voucher_code='$vcode'
    ");

    return $query->result();
}

    public function get_invoice_master($invoice_id)
    {
        return $this->db->where('invoice_id', $invoice_id)
            ->get('invoice_master')
            ->row_array();
    }

    
  public function get_invoice_return_master($invoice_id)
{
    return $this->db
        ->select('sales_return_master.*, invoice_master.invoice_code, invoice_master.invoice_customer, invoice_master.branch_id')
        ->from('sales_return_master')
        ->join('invoice_master', 'invoice_master.invoice_id = sales_return_master.invoice_id', 'left')
        ->where('sales_return_master.invoice_id', $invoice_id)
        ->order_by('sales_return_master.sales_return_id', 'DESC')
        ->get()
        ->row_array(); // Returns a single associative array
}

public function get_invoice_return_list()
{
    return $this->db
        ->select('sales_return_master.*, invoice_master.invoice_code, invoice_master.invoice_customer, invoice_master.branch_id')
        ->from('sales_return_master')
        ->join('invoice_master', 'invoice_master.invoice_id = sales_return_master.invoice_id', 'left')
        ->order_by('sales_return_master.sales_return_id', 'DESC')
        ->get()
        ->result(); // Changed from row() to result()
}


    public function get_dashboard_kpis($branch_id = 0, $from_date = '', $to_date = '')
{
    $whereInvoice = " cancelled=0 ";
    $whereGRN = " status<>2 ";
    $whereReceipt = " voucher_type='R' AND cancel=0 AND drcr_type='Dr' ";
    $wherePayment = " voucher_type='P' AND cancel=0 AND drcr_type='Cr' ";

    if($branch_id > 0)
    {
        $whereInvoice .= " AND branch_id=".$branch_id;
        $whereGRN .= " AND branch_id=".$branch_id;
        $whereReceipt .= " AND branch_id=".$branch_id;
        $wherePayment .= " AND branch_id=".$branch_id;
    }

    if($from_date!='' && $to_date!='')
    {
        $whereInvoice .= " AND invoice_date BETWEEN '$from_date' AND '$to_date'";
        $whereGRN .= " AND grn_date BETWEEN '$from_date' AND '$to_date'";
        $whereReceipt .= " AND DATE(voucher_date) BETWEEN '$from_date' AND '$to_date'";
        $wherePayment .= " AND DATE(voucher_date) BETWEEN '$from_date' AND '$to_date'";
    }

    $data=array();

    //---------------- Sales ----------------

    $q=$this->db->query("
        SELECT
        COUNT(invoice_id) invoice_count,
        COALESCE(SUM(grand_total),0) total_sales,
        COALESCE(SUM(grand_total-paid_amt),0) customer_outstanding
        FROM invoice_master
        WHERE $whereInvoice
    ")->row();

    $data['invoice_count']=$q->invoice_count;
    $data['total_sales']=$q->total_sales;
    $data['customer_outstanding']=$q->customer_outstanding;

    //---------------- Purchase ----------------

    $q=$this->db->query("
        SELECT
        COUNT(grn_id) grn_count,
        COALESCE(SUM(grand_total),0) total_purchase,
        COALESCE(SUM(grand_total-paid_amt),0) supplier_outstanding
        FROM purchase_grn_master
        WHERE $whereGRN
    ")->row();

    $data['grn_count']=$q->grn_count;
    $data['total_purchase']=$q->total_purchase;
    $data['supplier_outstanding']=$q->supplier_outstanding;

    //---------------- Receipt ----------------

    $data['collection']=$this->db->query("
        SELECT
        COALESCE(SUM(amount),0) total
        FROM voucher_transaction
        WHERE $whereReceipt
    ")->row()->total;

    //---------------- Payment ----------------

    $data['payment']=$this->db->query("
        SELECT
        COALESCE(SUM(amount),0) total
        FROM voucher_transaction
        WHERE $wherePayment
    ")->row()->total;

    return $data;
}
public function get_today_summary()
{
    $today=date('Y-m-d');

    $data=array();

    $data['today_sales']=$this->db->query("
        SELECT COALESCE(SUM(grand_total),0) total
        FROM invoice_master
        WHERE invoice_date='$today'
        AND cancelled=0
    ")->row()->total;

    $data['today_purchase']=$this->db->query("
        SELECT COALESCE(SUM(grand_total),0) total
        FROM purchase_grn_master
        WHERE grn_date='$today'
    ")->row()->total;

    $data['today_collection']=$this->db->query("
        SELECT COALESCE(SUM(amount),0) total
        FROM voucher_transaction
        WHERE voucher_type='R'
        AND drcr_type='Dr'
        AND cancel=0
        AND DATE(voucher_date)='$today'
    ")->row()->total;

    $data['today_payment']=$this->db->query("
        SELECT COALESCE(SUM(amount),0) total
        FROM voucher_transaction
        WHERE voucher_type='P'
        AND drcr_type='Cr'
        AND cancel=0
        AND DATE(voucher_date)='$today'
    ")->row()->total;

    return $data;
}
public function get_recent_receipts($limit=10)
{
    $sql="SELECT

    vt.voucher_code,
    vt.voucher_date,
    cm.customer_name,
    vt.amount,
    vt.payment_type

    FROM voucher_transaction vt

    LEFT JOIN customer_master cm
    ON cm.customer_id=vt.customer_id

    WHERE vt.voucher_type='R'
    AND vt.drcr_type='Dr'
    AND vt.cancel=0

    ORDER BY vt.voucher_date DESC

    LIMIT ".$limit;

    return $this->db->query($sql)->result();
}
public function get_recent_payments($limit=10)
{
    $sql="SELECT

    vt.voucher_code,
    vt.voucher_date,
    sm.supplier_name,
    vt.amount,
    vt.payment_type

    FROM voucher_transaction vt

    LEFT JOIN supplier_master sm
    ON sm.supplier_id=vt.customer_id

    WHERE vt.voucher_type='P'
    AND vt.drcr_type='Cr'
    AND vt.cancel=0

    ORDER BY vt.voucher_date DESC

    LIMIT ".$limit;

    return $this->db->query($sql)->result();
}
public function get_sales_purchase_chart($branch_id = 0)
{
    $year = date('Y');

    // Initialize months
    $labels = array();
    $sales = array_fill(1, 12, 0);
    $purchase = array_fill(1, 12, 0);

    for ($i = 1; $i <= 12; $i++) {
        $labels[] = date('M', mktime(0, 0, 0, $i, 1));
    }

    // ---------------- Sales ----------------
    $this->db->select("MONTH(invoice_date) AS month,
                       SUM(grand_total) AS total");
    $this->db->from('invoice_master');
    $this->db->where('cancelled', 0);
    $this->db->where('YEAR(invoice_date)', $year);

    if ($branch_id > 0) {
        $this->db->where('branch_id', $branch_id);
    }

    $this->db->group_by('MONTH(invoice_date)');

    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $sales[(int)$row->month] = (float)$row->total;
    }

    // ---------------- Purchase ----------------
    $this->db->select("MONTH(grn_date) AS month,
                       SUM(grand_total) AS total");
    $this->db->from('purchase_grn_master');
    $this->db->where('YEAR(grn_date)', $year);

    if ($branch_id > 0) {
        $this->db->where('branch_id', $branch_id);
    }

    $this->db->group_by('MONTH(grn_date)');

    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $purchase[(int)$row->month] = (float)$row->total;
    }

    return array(
        'labels'    => $labels,
        'sales'     => array_values($sales),
        'purchase'  => array_values($purchase)
    );
}
public function get_collection_payment_chart($branch_id = 0)
{
    $year = date('Y');

    $labels = array();
    $collection = array_fill(1, 12, 0);
    $payment = array_fill(1, 12, 0);

    for ($i = 1; $i <= 12; $i++) {
        $labels[] = date('M', mktime(0, 0, 0, $i, 1));
    }

    // ---------------- Collections (Receipts) ----------------
    $this->db->select("MONTH(voucher_date) AS month,
                       SUM(amount) AS total");
    $this->db->from('voucher_transaction');
    $this->db->where('voucher_type', 'R');
    $this->db->where('drcr_type', 'Cr');   // Money received from customer
    $this->db->where('cancel', 0);
    $this->db->where('YEAR(voucher_date)', $year);

    if ($branch_id > 0) {
        $this->db->where('branch_id', $branch_id);
    }

    $this->db->group_by('MONTH(voucher_date)');
    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $collection[(int)$row->month] = (float)$row->total;
    }

    // ---------------- Payments ----------------
    $this->db->select("MONTH(voucher_date) AS month,
                       SUM(amount) AS total");
    $this->db->from('voucher_transaction');
    $this->db->where('voucher_type', 'P');
    $this->db->where('drcr_type', 'Dr');   // Money paid to supplier
    $this->db->where('cancel', 0);
    $this->db->where('YEAR(voucher_date)', $year);

    if ($branch_id > 0) {
        $this->db->where('branch_id', $branch_id);
    }

    $this->db->group_by('MONTH(voucher_date)');
    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $payment[(int)$row->month] = (float)$row->total;
    }

    return array(
        'labels'      => $labels,
        'collection'  => array_values($collection),
        'payment'     => array_values($payment)
    );
}
public function get_customer_outstanding($limit = 10)
{
    $this->db->select("
        invoice_customer AS customer_id,
        customer_master.customer_name,
        SUM(balance_amount) AS outstanding
    ");

    $this->db->from('invoice_master');
    $this->db->join(
        'customer_master',
        'customer_master.customer_id = invoice_master.invoice_customer',
        'left'
    );

    $this->db->where('cancelled', 0);
    $this->db->group_by('invoice_customer');
    $this->db->having('SUM(balance_amount) >', 0);
    $this->db->order_by('outstanding', 'DESC');
    $this->db->limit($limit);

    return $this->db->get()->result();
}
public function get_supplier_outstanding($limit = 10)
{
    $this->db->select("
        purchase_grn_master.supplier_id,
        supplier_master.supplier_name,
        SUM(purchase_grn_master.grand_total - IFNULL(purchase_grn_master.paid_amt,0)) AS outstanding
    ");

    $this->db->from('purchase_grn_master');

    $this->db->join(
        'supplier_master',
        'supplier_master.supplier_id = purchase_grn_master.supplier_id',
        'left'
    );

    $this->db->group_by('purchase_grn_master.supplier_id');

    $this->db->having('outstanding >', 0);

    $this->db->order_by('outstanding', 'DESC');

    $this->db->limit($limit);

    return $this->db->get()->result();
}    

function get_aging_report($from_date, $to_date)
{
    $from_date = date('Y-m-d', strtotime($from_date));
    $to_date   = date('Y-m-d', strtotime($to_date));

    $this->db->select("
        im.invoice_date,
        im.invoice_code AS inv_code,
        im.invoice_customer AS customer,
        cm.customer_name AS cust_name,

        /* Pending Amount */
        (
            im.grand_total - COALESCE(im.paid_amt, 0)
        ) AS Pending,

        /* Less than 30 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) < 30
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS first,

        /* 30 to 60 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) BETWEEN 30 AND 60
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS second,

        /* 60 to 90 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) BETWEEN 61 AND 90
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS third,

        /* 90 to 120 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) BETWEEN 91 AND 120
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS fourth,

        /* 120 to 180 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) BETWEEN 121 AND 180
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS fifth,

        /* 180 to 360 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) BETWEEN 181 AND 360
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS sixth,

        /* More than 360 days */
        CASE
            WHEN DATEDIFF('$to_date', im.invoice_date) > 360
            THEN (im.grand_total - COALESCE(im.paid_amt, 0))
            ELSE 0
        END AS seventh,

        /* Due Date */
        DATE_ADD(
            im.invoice_date,
            INTERVAL (im.grand_total - COALESCE(im.paid_amt, 0)) DAY
        ) AS due_on

    ", false);

    $this->db->from('invoice_master im');

    $this->db->join(
        'customer_master cm',
        'im.invoice_customer = cm.customer_id',
        'left'
    );

    // Date filter
    $this->db->where('im.invoice_date >=', $from_date);
    $this->db->where('im.invoice_date <=', $to_date);

    // Pending invoices
    $this->db->where(
        '(COALESCE(im.paid_amt, 0) < im.grand_total)',
        NULL,
        FALSE
    );

    $this->db->order_by('im.invoice_date', 'ASC');

    $query = $this->db->get();

    return $query->result();
}


function add_general_leadger_account()
{
    $account_type = $this->input->post('account_type');
    $ac_group     = $this->input->post('ac_group');
    $gl_code      = $this->get_gl_code_count($ac_group);

    $name = '';
    $id = '';
    $s_id = '';

    if ($account_type == 'CUS') {

        $ac_name = $this->input->post('CUS');

        // CUS is currently sending: customer name,customer id
        $acc = explode(',', $ac_name, 2);

        $name = isset($acc[0]) ? trim($acc[0]) : '';
        $id   = isset($acc[1]) ? trim($acc[1]) : '';

    } elseif ($account_type == 'SUPP') {

        // SUPP is now sending only supplier ID
        $s_id = $this->input->post('SUPP');

        // Get supplier name using supplier ID
        $supplier = $this->db
            ->where('supp_id', $s_id)
            ->get('supplier')
            ->row();

        if ($supplier) {
            $name = $supplier->supp_name;
        } else {
            return false;
        }

    } elseif ($account_type == 'OTHER') {

        $name = trim($this->input->post('ac_name'));
    }

    if (empty($name)) {
        return false;
    }

    // Check duplicate account
    $query = $this->db
        ->where('account_name', $name)
        ->get('general_ledger');

    if ($query->num_rows() >= 1) {
        return false;
    }

    $data = array(
        'gl_code'          => $gl_code,
        'customer_id'      => $id,
        'supplier_id'      => $s_id,
        'account_name'     => $name,
        'group_no'         => $ac_group,
        'opening_balance'  => $this->input->post('opening_bal'),
        'opening_bal_type' => $this->input->post('dr_cr_type'),
        'isdeleteable'     => 'Y',
        'branch_id'        => $this->input->post('branch_id')
    );

    $this->db->insert('general_ledger', $data);

    $insert_id = $this->db->insert_id();

    if ($insert_id) {

        $num         = $insert_id % 100000;
        $yr          = date('Y/m');
        $digit       = sprintf("%06d", $num);
        $ledger_code = $yr . '/' . $digit;

        $this->db
            ->where('account_id', $insert_id)
            ->update('general_ledger', array(
                'gl_code' => $ledger_code
            ));

        // Log
        $uid       = $this->session->userdata('user_id');
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);

        $ci = get_instance();
        $ci->load->helper('log');

        add_log_entry(
            $uid,
            1,
            $page_name[1],
            'general_ledger',
            'account_id',
            $insert_id
        );

        // IMPORTANT: return account ID
        return $insert_id;
    }

    return false;
}
/* =====================================================================
	 * Financial year closing (ported from BSG ERP, made branch-aware)
	 *
	 * The closing entry is one balanced YE voucher: every Income / Expense ledger
	 * (all sub-groups) is reversed to nil and the difference goes to the retained
	 * earnings ledger. Lines are posted per branch so branch-wise Balance Sheets
	 * still tally. A year with branch_id > 0 closes that branch only; branch_id 0
	 * closes all branches. P&L reports leave out voucher_type 'YE', so a closed
	 * year's P&L still shows its real figures.
	 * ===================================================================== */

	// root group + all descendant groups
	private function _pl_group_tree($root_no)
	{
		$groups   = array((int) $root_no);
		$frontier = array((int) $root_no);
		while (!empty($frontier)) {
			$rows = $this->db->select('group_no')->where_in('parent_group', $frontier)->get('account_group')->result();
			$frontier = array();
			foreach ($rows as $r) {
				$g = (int) $r->group_no;
				if (!in_array($g, $groups, true)) {
					$groups[]   = $g;
					$frontier[] = $g;
				}
			}
		}
		return $groups;
	}

	private function _group_is_under($group_no, $root_no)
	{
		$seen = array();
		$group_no = (int) $group_no;
		while ($group_no > 0 && !isset($seen[$group_no])) {
			if ($group_no === (int) $root_no) return true;
			$seen[$group_no] = true;
			$row = $this->db->select('parent_group')->where('group_no', $group_no)->get('account_group')->row();
			$group_no = $row ? (int) $row->parent_group : 0;
		}
		return false;
	}

	private function _pl_root_by_name($names, $fallback_no)
	{
		$row = $this->db->select('group_no')->where('parent_group', 0)->where_in('group_name', $names)->get('account_group')->row();
		return $row ? (int) $row->group_no : (int) $fallback_no;
	}

	// every group under Income and Expense, at all levels
	private function _pl_ledger_groups()
	{
		$inc = $this->_pl_group_tree($this->_pl_root_by_name(array('Income', 'Incomes'), 3));
		$exp = $this->_pl_group_tree($this->_pl_root_by_name(array('Expense', 'Expenses'), 4));
		return array_values(array_unique(array_merge($inc, $exp)));
	}

	// vouchers up to $to_date whose debits and credits differ
	public function get_unbalanced_vouchers($to_date, $branch_id = 0)
	{
		$sql = "SELECT voucher_code, MIN(DATE(voucher_date)) AS voucher_date,
		               ROUND(SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE -amount END), 2) AS difference
		        FROM voucher_transaction
		        WHERE cancel = 0 AND voucher_date < DATE_ADD(?, INTERVAL 1 DAY)";
		$params = array($to_date);
		if ((int) $branch_id > 0) { $sql .= " AND branch_id = ?"; $params[] = (int) $branch_id; }
		$sql .= " GROUP BY voucher_code, voucher_type
		          HAVING ABS(difference) >= 0.01
		          ORDER BY voucher_date, voucher_code";
		return $this->db->query($sql, $params)->result();
	}

	/**
	 * What a close of $from..$to would post: net movement (Dr - Cr) of every Income / Expense ledger,
	 * per branch. A positive net is an expense (Dr) balance, a negative net is an income (Cr) balance.
	 * 'ledgers' is summed over branches for display; 'postings' keeps the branch split for posting.
	 */
	public function get_year_close_preview($from, $to, $branch_id = 0)
	{
		$groups = $this->_pl_ledger_groups();
		$rows   = array();
		if (!empty($groups)) {
			$in  = implode(',', array_map('intval', $groups));
			$sql = "SELECT gl.account_id, gl.account_name, COALESCE(vt.branch_id, 0) AS branch_id,
			               ROUND(SUM(CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE -vt.amount END), 2) AS net
			        FROM voucher_transaction vt
			        JOIN general_ledger gl ON gl.account_id = vt.account_id
			        WHERE gl.group_no IN ($in)
			          AND vt.cancel = 0
			          AND COALESCE(vt.voucher_type, '') <> 'YE'
			          AND DATE(vt.voucher_date) BETWEEN ? AND ?";
			$params = array($from, $to);
			if ((int) $branch_id > 0) { $sql .= " AND vt.branch_id = ?"; $params[] = (int) $branch_id; }
			$sql .= " GROUP BY gl.account_id, gl.account_name, COALESCE(vt.branch_id, 0)
			          HAVING ABS(net) >= 0.01
			          ORDER BY gl.account_name, branch_id";
			$rows = $this->db->query($sql, $params)->result();
		}

		$ledgers = array();
		$income = 0.0;
		$expense = 0.0;
		$net_total = 0.0;
		foreach ($rows as $r) {
			$id = (int) $r->account_id;
			if (!isset($ledgers[$id])) {
				$ledgers[$id] = (object) array('account_id' => $id, 'account_name' => $r->account_name, 'net' => 0.0);
			}
			$ledgers[$id]->net += (float) $r->net;
			$net_total += (float) $r->net;
		}
		foreach ($ledgers as $id => $l) {
			$l->net = round($l->net, 2);
			if (abs($l->net) < 0.01) { unset($ledgers[$id]); continue; }
			if ($l->net > 0) $expense += $l->net; else $income += -$l->net;
		}
		$unbalanced = $this->get_unbalanced_vouchers($to, $branch_id);

		return array(
			'ledgers'         => array_values($ledgers),
			'postings'        => $rows,
			'income'          => round($income, 2),
			'expense'         => round($expense, 2),
			'net_profit'      => round(-$net_total, 2),   // positive = profit, negative = loss
			'unbalanced'      => count($unbalanced),
			'unbalanced_list' => array_slice($unbalanced, 0, 10),
		);
	}

	// Why the year can not be closed right now ('' when it can)
	public function get_year_close_block_reason($fy)
	{
		if (!$fy) return 'Financial year not found.';
		if (strtolower($fy->status) === 'closed') return 'This financial year is already closed.';

		// an earlier open year for the same branch (or for all branches) must be closed first
		$this->db->where('end_date <', $fy->start_date)->where('status', 'open');
		if ((int) $fy->branch_id > 0) {
			$this->db->group_start()->where('branch_id', (int) $fy->branch_id)->or_where('branch_id', 0)->group_end();
		}
		if ($this->db->count_all_results('financial_years') > 0) {
			return 'An earlier financial year is still open. Close the years in order, oldest first.';
		}

		$done = $this->db->where('voucher_type', 'YE')->where('trans_id', (int) $fy->id)->where('cancel', 0)->count_all_results('voucher_transaction');
		if ($done > 0) return 'A closing entry already exists for this financial year.';

		return '';
	}

	/**
	 * Closes a financial year. Dates and branch come from the financial_years row, not from the form
	 * ($from_date / $to_date / $branch_id are kept for the old call signature and ignored).
	 * Returns array('ok' => bool, 'msg' => string).
	 */
	public function process_year_end_close($year_id, $from_date, $to_date, $retained_earnings_acc_id, $branch_id = NULL)
	{
		$fy     = $this->db->get_where('financial_years', array('id' => (int) $year_id))->row();
		$reason = $this->get_year_close_block_reason($fy);
		if ($reason !== '') return array('ok' => false, 'msg' => $reason);

		$from      = date('Y-m-d', strtotime($fy->start_date));
		$to        = date('Y-m-d', strtotime($fy->end_date));
		$fy_branch = (int) $fy->branch_id;

		$re = $this->db->get_where('general_ledger', array('account_id' => (int) $retained_earnings_acc_id))->row();
		if (!$re) return array('ok' => false, 'msg' => 'Select the Retained Earnings account.');
		if (in_array((int) $re->group_no, $this->_pl_ledger_groups(), true)) {
			return array('ok' => false, 'msg' => 'The Retained Earnings account must be a Reserves / Equity ledger, not an Income or Expense ledger.');
		}

		$preview = $this->get_year_close_preview($from, $to, $fy_branch);
		$uid     = $this->session->userdata('user_id');
		$code    = 'YE/' . date('Y', strtotime($to)) . '/' . (int) $fy->id;
		$date    = $to . ' 00:00:00';   // midnight, so "<= year end" comparisons in every report include it
		$narr    = 'Year-end closing ' . $fy->fy_name . ' - transfer of net ' . ($preview['net_profit'] >= 0 ? 'profit' : 'loss') . ' to retained earnings';

		$this->db->trans_start();

		$line = function ($account_id, $amount, $type, $branch) use ($code, $date, $narr, $fy, $uid) {
			$this->db->insert('voucher_transaction', array(
				'voucher_code'    => $code,
				'voucher_date'    => $date,
				'voucher_type'    => 'YE',
				'trans_type'      => 'YE',
				'trans_id'        => (int) $fy->id,
				'account_id'      => (int) $account_id,
				'amount'          => $amount,
				'fc_amount'       => $amount,
				'exchange_rate'   => 1,
				'drcr_type'       => $type,
				'narration'       => $narr,
				'cancel'          => 0,
				'branch_id'       => (int) $branch ?: null,
				'recordCreatedBy' => $uid,
			));
		};

		// reverse each ledger's balance per branch; each branch's difference goes to retained earnings
		$diff_by_branch = array();
		foreach ($preview['postings'] as $p) {
			$net = round((float) $p->net, 2);
			$b   = (int) $p->branch_id;
			$type = ($net > 0) ? 'Cr' : 'Dr';
			$line($p->account_id, abs($net), $type, $b);
			if (!isset($diff_by_branch[$b])) $diff_by_branch[$b] = 0.0;
			$diff_by_branch[$b] += ($type === 'Dr') ? abs($net) : -abs($net);
		}
		foreach ($diff_by_branch as $b => $diff) {
			$diff = round($diff, 2);              // Dr > Cr = profit: retained earnings is credited
			if ($diff != 0) $line($re->account_id, abs($diff), $diff > 0 ? 'Cr' : 'Dr', $b);
		}

		$this->db->where('id', (int) $fy->id)->update('financial_years', array(
			'status'     => 'closed',
			'updated_at' => date('Y-m-d H:i:s'),
		));

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return array('ok' => false, 'msg' => 'The closing entry could not be saved. Nothing was changed.');
		}

		$msg = empty($preview['ledgers'])
			? 'Financial year closed. There were no income or expense postings to transfer.'
			: 'Financial year closed. Net ' . ($preview['net_profit'] >= 0 ? 'profit ' : 'loss ') . number_format(abs($preview['net_profit']), 2)
			  . ' was transferred to ' . $re->account_name . ' (voucher ' . $code . ').';
		return array('ok' => true, 'msg' => $msg);
	}

public function get_equity_accounts()
{
    $this->db->select('a.account_id as id, a.account_name, a.group_no, g.group_name');
    $this->db->from('general_ledger a'); // Replace 'accounts' with your ledger table name if different
    $this->db->join('account_group g', 'g.group_no = a.group_no', 'inner');
    
    // Group 26 corresponds to 'Reserves & Surplus' in your account_group table
    $this->db->where_in('a.group_no', array(26)); 
    
    $query = $this->db->get();
    return $query->result();
}

public function add_batch_general_ledger()
{
    $this->db->trans_start();

    $user_id   = $this->session->userdata('user_id');
    $branch_id = $this->input->post('branch_id') ?: ($this->session->userdata('branch_id') ?: 1);

    // Array inputs matching the HTML Form
    $ledger_names     = $this->input->post('ledger_name');
    $group_ids        = $this->input->post('group_id');
    $opening_balances = $this->input->post('opening_balance');
    $drcr_types       = $this->input->post('drcr_type');

    $inserted_count = 0;
    $skipped_count  = 0;

    if (!empty($ledger_names) && is_array($ledger_names)) {
        foreach ($ledger_names as $index => $raw_name) {
            $name = trim($raw_name);

            // Skip incomplete rows
            if (empty($name) || empty($group_ids[$index])) {
                continue;
            }

            // Prevent Duplicates
            $query = $this->db->get_where('general_ledger', ['account_name' => $name]);
            if ($query->num_rows() > 0) {
                $skipped_count++;
                continue;
            }

            $group_no = $group_ids[$index];
            $gl_code  = $this->get_gl_code_count($group_no);

            $data = [
                'gl_code'          => $gl_code,
                'customer_id'      => null,
                'supplier_id'      => null,
                'account_name'     => $name,
                'group_no'         => $group_no,
                'opening_balance'  => isset($opening_balances[$index]) ? (float)$opening_balances[$index] : 0.00,
                'opening_bal_type' => $drcr_types[$index] ?? 'Dr',
                'isdeleteable'     => 'Y',
                'branch_id'        => $branch_id
            ];

            $this->db->insert('general_ledger', $data);
            $insert_id = $this->db->insert_id();

            if ($insert_id) {
                // Generate and update system ledger code
                $num         = $insert_id % 100000;
                $ledger_code = date('Y/m') . '/' . sprintf("%06d", $num);
                
                $this->db->where('account_id', $insert_id);
                $this->db->update('general_ledger', ['gl_code' => $ledger_code]);

                // Activity Logger
                $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
                $this->load->helper('log');
                add_log_entry($user_id, 1, $page_name[1] ?? 'accounts', 'general_ledger', 'account_id', $insert_id);

                $inserted_count++;
            }
        }
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return false;
    }

    return [
        'status'   => true,
        'inserted' => $inserted_count,
        'skipped'  => $skipped_count
    ];
}

public function get_all_active_cs() {
        return $this->db->where('status', 'active')->get('cost_center')->result();
    }

    public function add_cost_center($data) {
        return $this->db->insert('cost_center', $data);
    }

    public function get_cost_center_report($cost_center_id, $from_date, $to_date) {
    $this->db->select("
        vt.*, 
        gl.account_name, 
        cc.cost_center_name, 
        cc.cost_center_code,
        CASE WHEN vt.drcr_type = 'Dr' THEN vt.amount ELSE 0 END AS debit_amount,
        CASE WHEN vt.drcr_type = 'Cr' THEN vt.amount ELSE 0 END AS credit_amount
    ", FALSE); // Set second parameter to FALSE so CodeIgniter doesn't protect/escape the CASE statement
    
    $this->db->from('voucher_transaction vt');
    $this->db->join('general_ledger gl', 'gl.account_id = vt.account_id', 'left');
    $this->db->join('cost_center cc', 'cc.cost_center_id = vt.cost_center_id', 'left');
    $this->db->where('vt.cost_center_id', $cost_center_id);
    $this->db->where('DATE(vt.voucher_date) >=', $from_date);
    $this->db->where('DATE(vt.voucher_date) <=', $to_date);
    $this->db->order_by('vt.voucher_date', 'ASC');
    
    return $this->db->get()->result();
}



    public function get_cs_by_id($id) {
        return $this->db->get_where('cost_center', ['cost_center_id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('cost_center', $data);
    }

    public function update($id, $data) {
        $this->db->where('cost_center_id', $id);
        return $this->db->update('cost_center', $data);
    }

    public function check_unique_code($code, $id = null) {
        $this->db->where('cost_center_code', $code);
        if ($id) {
            $this->db->where('cost_center_id !=', $id);
        }
        return $this->db->get('cost_center')->num_rows() === 0;
    }

    public function check_unique_name($name, $id = null) {
        $this->db->where('cost_center_name', $name);
        if ($id) {
            $this->db->where('cost_center_id !=', $id);
        }
        return $this->db->get('cost_center')->num_rows() === 0;
    }

  public function ajax_get_invoice_list($acc_id)
{
    $acc_id = (int)$acc_id;

    // Get customer/supplier information for this ledger account
    $ledger = $this->db
        ->select('customer_id, supplier_id, group_no')
        ->from('general_ledger')
        ->where('account_id', $acc_id)
        ->limit(1)
        ->get()
        ->row();

    if (!$ledger) {
        return [];
    }

    /*
     * SUPPLIER / SUNDRY CREDITORS
     */
    if ((int)$ledger->group_no == 29) {

        $supplier_id = (int)$ledger->supplier_id;

        if (!$supplier_id) {
            return [];
        }

        return $this->db
            ->select("
                g.grn_id AS inv_id,
                g.grn_code AS invoice_code,
                g.supplier_id AS uid,
                g.grand_total,
                g.invoice_no AS ref_no,
                g.grn_date as invoice_date,
                o.po_code AS po_code,
                'supplier' AS utype
            ", false)
            ->from('purchase_grn_master g')
            ->join('purchase_order_master o', 'g.po_id = o.po_id', 'left')
            ->where('g.supplier_id', $supplier_id)
            ->where('g.fully_payment', 0)
            ->where('g.status', 0)
            ->order_by('g.grn_date', 'DESC')
            ->get()
            ->result();
    }

    /*
     * CUSTOMER / SUNDRY DEBTORS
     */
    if ((int)$ledger->group_no == 30) {

        $customer_id = (int)$ledger->customer_id;

        if (!$customer_id) {
            return [];
        }

        return $this->db
            ->select("
                invoice_id AS inv_id,
                invoice_code,
                invoice_customer AS uid,
                grand_total,
                invoice_date,
                po_number AS po_code,
                'customer' AS utype
            ", false)
            ->from('invoice_master')
            ->where('invoice_customer', $customer_id)
            ->order_by('invoice_date', 'DESC')
            ->get()
            ->result();
    }

    return [];
}
    // Calculate total amount for specific account types/groups
    public function get_account_group_total($group_type, $from = NULL, $to = NULL, $branch_id = NULL) {
        $this->db->select('SUM(vt.amount) as total');
        $this->db->from('voucher_transaction vt');
        $this->db->join('general_ledger a', 'a.account_id = vt.account_id', 'inner');
        
        // Map to account group column (adjust 'account_group' to your exact column name)
        $this->db->where('a.group_no', $group_type);
        $this->db->where('vt.cancel', 0);

        if (!empty($from)) {
            $this->db->where('DATE(vt.voucher_date) >=', $from);
        }
        if (!empty($to)) {
            $this->db->where('DATE(vt.voucher_date) <=', $to);
        }
        if (!empty($branch_id)) {
            $this->db->where('vt.branch_id', $branch_id);
        }

        $query = $this->db->get();
        $result = $query->row();
        return $result ? (float)$result->total : 0.00;
    }

    // Fetch recent active vouchers for the activity table
    public function get_recent_vouchers($limit = 5, $branch_id = NULL) {
        $this->db->select('vt.voucher_id, vt.voucher_code, vt.voucher_date, vt.voucher_type, vt.amount, vt.account_id, a.account_name');
        $this->db->from('voucher_transaction vt');
        $this->db->join('general_ledger a', 'a.account_id = vt.account_id', 'left');
        $this->db->where('vt.cancel', 0);
        $this->db->where("COALESCE(vt.voucher_type,'') <> 'YE'", NULL, FALSE);

        if (!empty($branch_id)) {
            $this->db->where('vt.branch_id', $branch_id);
        }

        $this->db->order_by('vt.timestamp', 'DESC');
        $this->db->limit($limit);

        return $this->db->get()->result();
    }

    // Fetch active branches list for filter dropdown
    public function get_branches() {
        return $this->db->get('branch_master')->result(); // Adjust 'branch' table name if different
    }

 public function check_fy_overlap($branch_id, $start_date, $end_date, $exclude_id = null)
    {
        $this->db->select('id');
        $this->db->from('financial_years');
        
        $this->db->group_start();
            $this->db->where('branch_id', $branch_id);
            $this->db->or_where('branch_id', 0);
        $this->db->group_end();

        // Date overlap check formula: (StartA <= EndB) AND (EndA >= StartB)
        $this->db->where('start_date <=', $end_date);
        $this->db->where('end_date >=', $start_date);

        if (!empty($exclude_id)) {
            $this->db->where('id !=', $exclude_id);
        }

        return $this->db->get()->num_rows() > 0;
    }

    public function save_financial_year()
    {
        $start_date = date('Y-m-d', strtotime($this->input->post('start_date')));
        $end_date   = date('Y-m-d', strtotime($this->input->post('end_date')));
        
        // Auto generate name e.g., "FY 2024-2025"
        $fy_name    = 'FY ' . date('Y', strtotime($start_date)) . '-' . date('Y', strtotime($end_date));

        $data = array(
            'branch_id'  => $this->input->post('branch_id') ? (int)$this->input->post('branch_id') : 0,
            'fy_name'    => $fy_name,
            'start_date' => $start_date,
            'end_date'   => $end_date,
            'status'     => 'open',
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->db->insert('financial_years', $data);
    }

    public function get_financial_year_list()
    {
        $this->db->select('fy.*, b.branch_name');
        $this->db->from('financial_years fy');
        $this->db->join('branch_master b', 'b.branch_id = fy.branch_id', 'left');
        $this->db->order_by('fy.start_date', 'DESC');
        return $this->db->get()->result();
    }

	/* =====================================================================
	 * Advances and bill allocation (ported from BSG ERP)
	 *
	 * An advance is a normal Receipt (R, customer) or Payment (P, supplier) voucher whose party
	 * line has trans_id = 0 and trans_type = 'ADV'. Applying it to a bill posts nothing to the
	 * ledgers (the advance already credited / debited the party and the bill already debited /
	 * credited it), so applying is pure matching: a row in bill_allocation, plus paid_amt on the
	 * invoice / GRN so the receipt / payment pickers, aging report and dashboard see it.
	 * The bill-wise Outstanding reports add bill_allocation to what was received / paid.
	 * ===================================================================== */

	// 'C' customer ledger (under Sundry Debtors), 'S' supplier ledger (under Sundry Creditors), '' other
	public function get_party_type($account_id)
	{
		$gl = $this->db->select('group_no')->get_where('general_ledger', array('account_id' => (int) $account_id))->row();
		if (!$gl) return '';
		if ($this->_group_is_under((int) $gl->group_no, 30)) return 'C';
		if ($this->_group_is_under((int) $gl->group_no, 29)) return 'S';
		return '';
	}

	// customer ('C') or supplier ('S') ledgers for a dropdown
	public function get_party_ledgers($type)
	{
		$groups = $this->_pl_group_tree($type === 'S' ? 29 : 30);
		return $this->db->select('account_id, account_name, customer_id, supplier_id')
			->where_in('group_no', array_map('intval', $groups))
			->order_by('account_name')->get('general_ledger')->result();
	}

	// bank and cash ledgers
	public function get_cash_bank_ledgers()
	{
		$roots = $this->db->select('group_no')->group_start()
			->where_in('group_name', array('Bank Accounts', 'Bank OD A/c', 'Cash-in-hand'))
			->or_like('group_name', 'petty cash', 'after')
			->group_end()->get('account_group')->result();
		$groups = array();
		foreach ($roots as $r) $groups = array_merge($groups, $this->_pl_group_tree((int) $r->group_no));
		if (empty($groups)) return array();
		return $this->db->select('account_id, account_name')->where_in('group_no', array_map('intval', array_unique($groups)))
			->order_by('account_name')->get('general_ledger')->result();
	}

	/**
	 * Posts an advance: customer receipt ($type 'C') or supplier payment ($type 'S').
	 * Returns array('ok' => bool, 'msg' => string, 'voucher_code' => string).
	 */
	public function add_advance($type, $date, $party_id, $bank_id, $amount, $txn_type, $txn_no, $narration, $branch_id)
	{
		$type   = ($type === 'S') ? 'S' : 'C';
		$vtype  = ($type === 'C') ? 'R' : 'P';
		$amount = round((float) $amount, 2);

		if ($amount <= 0) return array('ok' => false, 'msg' => 'Enter an amount greater than zero.');
		if ((int) $branch_id <= 0) return array('ok' => false, 'msg' => 'Select the branch.');
		if ($this->get_party_type($party_id) !== $type) {
			return array('ok' => false, 'msg' => 'Select a ' . ($type === 'C' ? 'customer' : 'supplier') . ' ledger.');
		}
		$bank_ok = false;
		foreach ($this->get_cash_bank_ledgers() as $b) { if ((int) $b->account_id === (int) $bank_id) { $bank_ok = true; break; } }
		if (!$bank_ok) return array('ok' => false, 'msg' => 'Select a bank or cash ledger.');

		$party  = $this->db->get_where('general_ledger', array('account_id' => (int) $party_id))->row();
		$uid    = (int) $this->session->userdata('user_id');
		$vdate  = date('Y-m-d', strtotime($date)) . ' ' . date('H:i:s');

		// receipts keep the customer master id (as add_new_receipt does); payments keep the ledger id (as add_new_payment_data does)
		$cust = ($type === 'C') ? ($party->customer_id ? (int) $party->customer_id : null) : (int) $party_id;

		$this->db->trans_start();

		// number inside the transaction so two users do not get the same code
		$prefix = 'ADL/' . $vtype . '/' . date('y', strtotime($date)) . '/';
		$code   = $prefix . sprintf('%05d', ((int) $this->get_account_code_count($prefix, $vtype)) + 1);

		$common = array(
			'voucher_code'     => $code,
			'voucher_date'     => $vdate,
			'voucher_type'     => $vtype,
			'customer_id'      => $cust,
			'amount'           => $amount,
			'fc_amount'        => $amount,
			'currency_id'      => 1,
			'exchange_rate'    => 1,
			'narration'        => $narration,
			'trans_id'         => 0,
			'trans_type'       => 'ADV',
			'transaction_type' => $txn_type,
			'transaction_no'   => $txn_no,
			'cancel'           => 0,
			'branch_id'        => (int) $branch_id,
			'recordCreatedBy'  => $uid,
		);

		// party line first (receipt: Cr customer, payment: Dr supplier), then the bank / cash line
		$this->db->insert('voucher_transaction', $common + array('account_id' => (int) $party_id, 'drcr_type' => ($type === 'C') ? 'Cr' : 'Dr'));
		$this->db->insert('voucher_transaction', $common + array('account_id' => (int) $bank_id,  'drcr_type' => ($type === 'C') ? 'Dr' : 'Cr'));

		if ($type === 'C') {
			$this->db->insert('receipt_master', array(
				'voucher_code' => $code, 'voucher_date' => $vdate, 'customer_id' => $cust,
				'amount' => $amount, 'fc_amount' => $amount, 'currency_id' => 1, 'exchange_rate' => 1,
				'credit_account_id' => (int) $bank_id, 'transaction_type' => $txn_type, 'transaction_no' => $txn_no,
				'narration' => $narration, 'branch_id' => (int) $branch_id,
				'created_by' => $uid, 'created_at' => date('Y-m-d H:i:s'),
			));
		}
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return array('ok' => false, 'msg' => 'The advance could not be saved. Nothing was changed.');
		}
		return array('ok' => true, 'voucher_code' => $code,
			'msg' => ($type === 'C' ? 'Advance receipt ' : 'Advance payment ') . $code . ' posted for ' . trim($party->account_name) . '.');
	}

	// is this voucher an advance (managed from the Advances screens)?
	public function is_advance_voucher($voucher_code)
	{
		return $this->db->where('voucher_code', $voucher_code)->where('trans_type', 'ADV')->count_all_results('voucher_transaction') > 0;
	}

	// has any part of this voucher's advance been applied to a bill?
	public function voucher_has_allocations($voucher_code)
	{
		return $this->db->query(
			"SELECT COUNT(*) AS n FROM bill_allocation WHERE cancelled = 0 AND advance_voucher_code = ?",
			array($voucher_code)
		)->row()->n > 0;
	}

	/**
	 * Advances with how much has been applied. $type 'C' / 'S' / '' (both), $account_id 0 = all.
	 * Each row has applied and balance.
	 */
	public function get_advances($type = '', $account_id = 0, $open_only = false, $voucher_id = 0, $branch_id = 0)
	{
		$sql = "SELECT vt.voucher_id, vt.voucher_code, vt.voucher_date, vt.voucher_type, vt.account_id, gl.account_name,
		               vt.amount, vt.narration, vt.transaction_type, vt.transaction_no, vt.branch_id, bm.branch_name,
		               IF(vt.voucher_type = 'R', 'C', 'S') AS party_type,
		               COALESCE((SELECT SUM(ba.amount) FROM bill_allocation ba
		                          WHERE ba.advance_voucher_id = vt.voucher_id AND ba.cancelled = 0), 0) AS applied
		        FROM voucher_transaction vt
		        JOIN general_ledger gl ON gl.account_id = vt.account_id
		        LEFT JOIN branch_master bm ON bm.branch_id = vt.branch_id
		        WHERE vt.trans_type = 'ADV' AND vt.cancel = 0
		          AND ((vt.voucher_type = 'R' AND vt.drcr_type = 'Cr') OR (vt.voucher_type = 'P' AND vt.drcr_type = 'Dr'))";
		$params = array();
		if ($type === 'C' || $type === 'S') { $sql .= " AND vt.voucher_type = ?"; $params[] = ($type === 'C') ? 'R' : 'P'; }
		if ((int) $account_id > 0)          { $sql .= " AND vt.account_id = ?";   $params[] = (int) $account_id; }
		if ((int) $voucher_id > 0)          { $sql .= " AND vt.voucher_id = ?";   $params[] = (int) $voucher_id; }
		if ((int) $branch_id > 0)           { $sql .= " AND vt.branch_id = ?";    $params[] = (int) $branch_id; }
		$sql .= " ORDER BY vt.voucher_date DESC, vt.voucher_id DESC";

		$out = array();
		foreach ($this->db->query($sql, $params)->result() as $r) {
			$r->applied = round((float) $r->applied, 2);
			$r->balance = round((float) $r->amount - $r->applied, 2);
			if ($open_only && $r->balance <= 0.009) continue;
			$out[] = $r;
		}
		return $out;
	}

	public function get_advance($voucher_id)
	{
		$rows = $this->get_advances('', 0, false, (int) $voucher_id);
		return $rows ? $rows[0] : null;
	}

	/**
	 * Bills of a customer / supplier ledger that still have an amount to settle, on the same basis as the
	 * receipt / payment screens and the aging report: grand_total - paid_amt (paid_amt already includes
	 * receipts, payments and applied advances).
	 */
	public function get_open_bills($type, $account_id)
	{
		$gl = $this->db->select('customer_id, supplier_id')->get_where('general_ledger', array('account_id' => (int) $account_id))->row();
		if (!$gl) return array();

		if ($type === 'S') {
			if ((int) $gl->supplier_id <= 0) return array();
			$sql = "SELECT g.grn_id AS bill_id, g.grn_code AS bill_code, g.grn_date AS bill_date, 'GRN' AS bill_type,
			               g.invoice_no AS ref_no, g.branch_id,
			               ROUND(g.grand_total, 2) AS bill_amount,   -- same basis as the aging report
			               ROUND(COALESCE(g.paid_amt, 0), 2) AS paid,
			               COALESCE((SELECT SUM(ba.amount) FROM bill_allocation ba
			                          WHERE ba.bill_type = 'GRN' AND ba.bill_id = g.grn_id AND ba.cancelled = 0), 0) AS allocated
			        FROM purchase_grn_master g
			        WHERE g.supplier_id = ?
			        HAVING bill_amount - paid > 0.009
			        ORDER BY g.grn_date, g.grn_id";
			$id = (int) $gl->supplier_id;
		} else {
			if ((int) $gl->customer_id <= 0) return array();
			$sql = "SELECT i.invoice_id AS bill_id, i.invoice_code AS bill_code, i.invoice_date AS bill_date, 'INV' AS bill_type,
			               i.po_number AS ref_no, i.branch_id,
			               ROUND(i.grand_total, 2) AS bill_amount,
			               -- receipts do not update invoice_master.paid_amt; they carry the invoice in trans_id
			               ROUND(COALESCE((SELECT SUM(r.amount) FROM voucher_transaction r
			                                WHERE r.voucher_type = 'R' AND r.drcr_type = 'Cr' AND r.cancel = 0
			                                  AND r.trans_id = i.invoice_id AND COALESCE(r.trans_type, '') <> 'ADV'), 0)
			                   + COALESCE((SELECT SUM(ba.amount) FROM bill_allocation ba
			                                WHERE ba.bill_type = 'INV' AND ba.bill_id = i.invoice_id AND ba.cancelled = 0), 0), 2) AS paid,
			               COALESCE((SELECT SUM(ba.amount) FROM bill_allocation ba
			                          WHERE ba.bill_type = 'INV' AND ba.bill_id = i.invoice_id AND ba.cancelled = 0), 0) AS allocated
			        FROM invoice_master i
			        WHERE i.invoice_customer = ?
			          AND COALESCE(i.cancelled, 0) = 0
			          AND COALESCE(i.invoice_status, '') <> 'Cancel'
			        HAVING bill_amount - paid > 0.009
			        ORDER BY i.invoice_date, i.invoice_id";
			$id = (int) $gl->customer_id;
		}
		$out = array();
		foreach ($this->db->query($sql, array($id))->result() as $b) {
			$b->pending = round((float) $b->bill_amount - (float) $b->paid, 2);
			$out[] = $b;
		}
		return $out;
	}

	public function get_allocations_for_advance($voucher_id)
	{
		return $this->db->query(
			"SELECT * FROM bill_allocation WHERE advance_voucher_id = ? ORDER BY cancelled, id",
			array((int) $voucher_id)
		)->result();
	}

	/**
	 * Applies part of an advance to open bills. $amounts is bill_id => amount.
	 * Returns array('ok' => bool, 'msg' => string).
	 */
	public function apply_advance($voucher_id, $amounts, $alloc_date, $narration = '')
	{
		$adv = $this->get_advance($voucher_id);
		if (!$adv) return array('ok' => false, 'msg' => 'Advance not found.');

		$this->load->helper('account');
		if (is_year_closed($alloc_date, $adv->branch_id)) return array('ok' => false, 'msg' => 'The allocation date falls in a closed financial year.');

		$bills = array();
		foreach ($this->get_open_bills($adv->party_type, $adv->account_id) as $b) $bills[(int) $b->bill_id] = $b;

		$total = 0.0;
		$rows  = array();
		foreach ((array) $amounts as $bill_id => $amt) {
			$amt = round((float) $amt, 2);
			if ($amt <= 0) continue;
			$bill_id = (int) $bill_id;
			if (!isset($bills[$bill_id])) return array('ok' => false, 'msg' => 'One of the selected bills is no longer open.');
			if ($amt > $bills[$bill_id]->pending + 0.004) {
				return array('ok' => false, 'msg' => 'The amount for ' . $bills[$bill_id]->bill_code . ' is more than its pending ' . number_format($bills[$bill_id]->pending, 2) . '.');
			}
			$total += $amt;
			$rows[] = array($bills[$bill_id], $amt);
		}
		if (empty($rows)) return array('ok' => false, 'msg' => 'Enter an amount against at least one bill.');
		if ($total > $adv->balance + 0.004) {
			return array('ok' => false, 'msg' => 'The total ' . number_format($total, 2) . ' is more than the unapplied advance ' . number_format($adv->balance, 2) . '.');
		}

		$uid = $this->session->userdata('user_id');
		$this->db->trans_start();
		foreach ($rows as $r) {
			list($b, $amt) = $r;
			$this->db->insert('bill_allocation', array(
				'party_type' => $adv->party_type, 'account_id' => (int) $adv->account_id,
				'advance_voucher_id' => (int) $adv->voucher_id, 'advance_voucher_code' => $adv->voucher_code,
				'bill_type' => $b->bill_type, 'bill_id' => (int) $b->bill_id, 'bill_code' => $b->bill_code,
				'amount' => $amt, 'alloc_date' => date('Y-m-d', strtotime($alloc_date)), 'narration' => $narration,
				'branch_id' => (int) $adv->branch_id,
				'created_by' => $uid, 'created_at' => date('Y-m-d H:i:s'),
			));
			// pickers, aging report and dashboard read paid_amt
			if ($b->bill_type === 'INV') {
				$this->db->set('paid_amt', 'COALESCE(paid_amt, 0) + ' . (float) $amt, FALSE)->where('invoice_id', (int) $b->bill_id)->update('invoice_master');
			} else {
				$this->db->set('paid_amt', 'COALESCE(paid_amt, 0) + ' . (float) $amt, FALSE)->where('grn_id', (int) $b->bill_id)->update('purchase_grn_master');
			}
		}
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) return array('ok' => false, 'msg' => 'The allocation could not be saved. Nothing was changed.');
		return array('ok' => true, 'msg' => number_format($total, 2) . ' of advance ' . $adv->voucher_code . ' applied to ' . count($rows) . ' bill(s).');
	}

	// undoes one allocation
	public function reverse_allocation($allocation_id)
	{
		$al = $this->db->get_where('bill_allocation', array('id' => (int) $allocation_id))->row();
		if (!$al)                 return array('ok' => false, 'msg' => 'Allocation not found.');
		if ((int) $al->cancelled) return array('ok' => false, 'msg' => 'This allocation is already reversed.');

		$this->load->helper('account');
		if (is_year_closed($al->alloc_date, $al->branch_id)) return array('ok' => false, 'msg' => 'The allocation is dated in a closed financial year.');

		$uid = $this->session->userdata('user_id');
		$this->db->trans_start();
		$this->db->where('id', (int) $al->id)->update('bill_allocation', array('cancelled' => 1, 'cancelled_by' => $uid, 'cancelled_at' => date('Y-m-d H:i:s')));
		if ($al->bill_type === 'INV') {
			$this->db->set('paid_amt', 'GREATEST(0, COALESCE(paid_amt, 0) - ' . (float) $al->amount . ')', FALSE)->where('invoice_id', (int) $al->bill_id)->update('invoice_master');
		} else {
			$this->db->set('paid_amt', 'GREATEST(0, COALESCE(paid_amt, 0) - ' . (float) $al->amount . ')', FALSE)->where('grn_id', (int) $al->bill_id)->update('purchase_grn_master');
		}
		$this->db->trans_complete();

		return $this->db->trans_status() === FALSE
			? array('ok' => false, 'msg' => 'Could not reverse the allocation. Nothing was changed.')
			: array('ok' => true, 'msg' => number_format((float) $al->amount, 2) . ' removed from ' . $al->bill_code . '; it is open again.');
	}

	// cancels an advance that has not been applied
	public function delete_advance($voucher_id)
	{
		$adv = $this->get_advance($voucher_id);
		if (!$adv) return array('ok' => false, 'msg' => 'Advance not found.');
		if ($adv->applied > 0.009) return array('ok' => false, 'msg' => 'This advance has been applied to bills. Reverse the allocations first.');

		$this->load->helper('account');
		if (is_year_closed($adv->voucher_date, $adv->branch_id)) return array('ok' => false, 'msg' => 'The advance is dated in a closed financial year.');

		$this->db->trans_start();
		$this->db->where('voucher_code', $adv->voucher_code)->where('voucher_type', $adv->voucher_type)->update('voucher_transaction', array('cancel' => 1));
		if ($adv->voucher_type === 'R') {
			$this->db->where('voucher_code', $adv->voucher_code)->delete('receipt_master');
		}
		$this->db->trans_complete();

		return $this->db->trans_status() === FALSE
			? array('ok' => false, 'msg' => 'Could not cancel the advance. Nothing was changed.')
			: array('ok' => true, 'msg' => 'Advance ' . $adv->voucher_code . ' cancelled.');
	}

    /**
     * Open / close (lock) a financial year from the year list.
     * Re-opening removes the year's closing entry (YE voucher, and the old one-sided
     * 'YE-CLOSE-<year>' line the previous version posted) and is only allowed for the
     * latest closed year of that branch scope.
     * Returns array('ok' => bool, 'msg' => string).
     */
    public function update_fy_status($fy_id, $status)
    {
        $fy = $this->db->get_where('financial_years', array('id' => (int) $fy_id))->row();
        if (!$fy) return array('ok' => false, 'msg' => 'Financial year not found.');

        if ($status === 'closed') {
            $this->db->where('id', (int) $fy_id)->update('financial_years', array('status' => 'closed', 'updated_at' => date('Y-m-d H:i:s')));
            return array('ok' => true, 'msg' => 'Period locked. Use Financial Year Closing to post the year-end transfer.');
        }

        $this->db->where('start_date >', $fy->start_date)->where('status', 'closed');
        if ((int) $fy->branch_id > 0) {
            $this->db->group_start()->where('branch_id', (int) $fy->branch_id)->or_where('branch_id', 0)->group_end();
        }
        if ($this->db->count_all_results('financial_years') > 0) {
            return array('ok' => false, 'msg' => 'A later financial year is closed. Re-open the latest closed year first.');
        }

        $this->db->trans_start();
        // open the year first: the closed-year trigger would refuse to delete lines dated in a closed year
        $this->db->where('id', (int) $fy_id)->update('financial_years', array('status' => 'open', 'updated_at' => date('Y-m-d H:i:s')));
        $this->db->where('voucher_type', 'YE')->where('trans_id', (int) $fy->id)->delete('voucher_transaction');
        $this->db->where('voucher_code', 'YE-CLOSE-' . date('Y', strtotime($fy->end_date)))->delete('voucher_transaction');
        $this->db->trans_complete();

        return $this->db->trans_status() === FALSE
            ? array('ok' => false, 'msg' => 'Could not re-open the year. Nothing was changed.')
            : array('ok' => true, 'msg' => 'Financial year re-opened and its closing entry removed.');
    }

/*********************************  End CI Model **************************************************/
}
?>
