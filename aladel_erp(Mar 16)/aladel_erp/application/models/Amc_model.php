<?php

    class amc_model extends CI_Model {
 
    function add_new_amc_enquiry()
{
    /* ================= START TRANSACTION ================= */
    $this->db->trans_start();

    $enquiry_code = $this->input->post('amc_enq_code');
    $cust_id      = $this->input->post('customer_id');
    $inv_no       = $this->input->post('inv_no') ?? '';

    /* ================= CUSTOMER HANDLING ================= */
    if ($cust_id == 'new') {
        $prifix1 = 'CM';
        $num1    = $this->Setup_model->get_next_code($prifix1, 'cust_code', 'customer_master', 3);
        $Code1   = $prifix1 . sprintf("%04d", $num1);

        $data1 = array(
            'cust_code'    => $Code1,
            'cust_name'    => $this->input->post('customer_name'),
            'contact_no'   => $this->input->post('cust_mobile'),
            'email_id'     => $this->input->post('cust_email'),
            'created_by'   => $this->session->userdata('user_id'),
            'created_date' => date('Y-m-d H:i:s')
        );

        $this->db->insert('customer_master', $data1);
        $customer_id = $this->db->insert_id();
    } else {
        $customer_id = $cust_id;
    }

    /* ================= FILE UPLOAD HANDLING ================= */
    $other_file = '';
    if (!empty($_FILES['other_file']['name'])) {
        $allowedExts = array("jpeg","jpg","png","pdf","doc","docx");
        $temp        = explode(".", $_FILES["other_file"]["name"]);
        $extension   = strtolower(end($temp));

        if (in_array($extension, $allowedExts) && $_FILES["other_file"]["size"] <= 15728640) { // 15MB max
            $timestamp   = time();
            $other_file  = $timestamp . "_" . $_FILES['other_file']['name'];
            $file_tmp    = $_FILES["other_file"]["tmp_name"];
if (!move_uploaded_file($file_tmp, FCPATH . "public/uploaded_documents/" . $other_file)) {
                $this->session->set_flashdata('error', 'Failed to upload document. Please check permissions.');
            }
        } else {
            $this->session->set_flashdata('error', 'Invalid file format or size exceeds 15MB.');
        }
    }

    /* ================= ENQUIRY MASTER ================= */
    $data = array(
        'amc_enq_code'  => $enquiry_code,
        'enq_date'      => date('Y-m-d', strtotime($this->input->post('enq_date'))),
        'revision_date' => date('Y-m-d', strtotime($this->input->post('enq_date'))),
        'cust_id'       => $customer_id,
        'enq_type'      => $this->input->post('enquiry_type'),
        'client_ref'    => $this->input->post('client_ref'),
        'remark'        => $this->input->post('remark'),
        'invoice_no'    => $inv_no,
        'project_name'  => $this->input->post('project_name'),
        'other_file'    => $other_file,  // <-- store uploaded file name
        'created_by'    => $this->session->userdata('user_id'),
        'created_date'  => date('Y-m-d H:i:s')
    );

    $this->db->insert('amc_enquiry_master', $data);
    $enquiry_id = $this->db->insert_id();

    /* ================= ENQUIRY ITEMS ================= */
    $prod_ids = $this->input->post('prod_id');
    $brands   = $this->input->post('brand');
    $models   = $this->input->post('model');
    $qtys     = $this->input->post('qty');

    for ($i = 0; $i < count($qtys); $i++) {
        if (empty($qtys[$i]) || $qtys[$i] <= 0) continue;

        $item_data = array(
            'enquiry_id' => $enquiry_id,
            'product_id' => $prod_ids[$i] ?? '',
            'brand'      => $brands[$i] ?? '',
            'model'      => $models[$i] ?? '',
            'quantity'   => $qtys[$i],
            'approved'   => 1
        );
        $this->db->insert('amc_enquiry_transaction', $item_data);
    }

    /* ================= LOG ================= */
    $this->load->helper('log');
    add_log_entry(
        $this->session->userdata('user_id'),
        1,
        uri_string(),
        'amc_enquiry_master',
        'amc_enq_id',
        $enquiry_id
    );

    /* ================= COMPLETE TRANSACTION ================= */
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return false;
    }

    return $enquiry_id;
}


    function update_enquiry_data() 
{
    $id = $this->input->post('amc_enq_id');  

    // Delete old transactions
    $this->db->where('enquiry_id', $id);
    $this->db->delete('amc_enquiry_transaction');

    // Update main enquiry
    $data = array(
        'amc_enq_code'  => $this->input->post('amc_enq_code'),
        'enq_date'      => date('Y-m-d', strtotime($this->input->post('enq_date'))),
        'revision_date' => date('Y-m-d', strtotime($this->input->post('enq_date'))),
        'cust_id'       => $this->input->post('cust_id'),
        'enq_type'      => $this->input->post('enquiry_type'),
        'client_ref'    => $this->input->post('client_ref'),
        'remark'        => $this->input->post('remark'),
        'created_by'    => $this->session->userdata('user_id'),
        'invoice_no'    => $this->input->post('inv_no'),
        'sales_person'  => $this->input->post('user_id'),
        'project_name'  => $this->input->post('project_name'),
        'created_date'  => date('Y-m-d H:i:s')
    );
    $this->db->where('amc_enq_id', $id);
    $res = $this->db->update('amc_enquiry_master', $data);

    // Handle file upload
    if (!empty($_FILES["other_file"]["name"])) {
        $allowedExts = array("jpeg","jpg","png","doc","pdf");
        $temp = explode(".", $_FILES["other_file"]["name"]);
        $extension = strtolower(end($temp));

        if (in_array($extension, $allowedExts) && $_FILES["other_file"]["size"] < 15728640) {
            if ($_FILES["other_file"]["error"] == 0) {
                $timestamp1 = time();
                $file_tmp = $_FILES["other_file"]["tmp_name"];
                $other_file = $timestamp1 . "_" . $_FILES['other_file']['name'];
move_uploaded_file($file_tmp, FCPATH."public/uploaded_documents/".$other_file);

                $this->db->where('amc_enq_id', $id);
                $this->db->update('amc_enquiry_master', ['other_file' => $other_file]);
            }
        } else {
            $this->session->set_flashdata('error','Invalid file or size exceeded');
        }
    }

    // Insert new transactions
    $prod_ids = $this->input->post('prod_id');
    $brands   = $this->input->post('brand');
    $models   = $this->input->post('model');
    $qtys     = $this->input->post('qty');

    if (!empty($prod_ids)) {
        for ($i = 0; $i < count($prod_ids); $i++) {
            if (!empty($prod_ids[$i]) && !empty($qtys[$i])) {
                $tdata = array(
                    'enquiry_id' => $id,
                    'product_id' => $prod_ids[$i],
                    'brand'      => $brands[$i],
                    'model'      => $models[$i],
                    'quantity'   => $qtys[$i],
                    'approved'   => 1
                );
                $this->db->insert('amc_enquiry_transaction', $tdata);
            }
        }
    }

    // Add log entry
    $user_se_id = $this->session->userdata('user_id');
    $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
    $this->load->helper('log');
    add_log_entry($user_se_id, 2, $page_name[1], 'amc_enquiry_master', 'amc_enq_id', $id);

    if ($res) return true;
}

	
    function get_enquiry_list()
	{
		$query=$this->db->query("select * from amc_enquiry_master  e, customer_master c where e.cust_id=c.customer_id order by enq_date desc, amc_enq_code desc");
		//echo $this->db->last_query();exit;
        return $query->result();
	}
 public function get_enquiry_record_by_id($id)
{
    $query = $this->db->select('e.*, c.customer_name as cust_name, c.customer_code as cust_code')
                      ->from('amc_enquiry_master e')
                      ->join('customer_master c', 'e.cust_id = c.customer_id', 'left')
                      ->where('e.amc_enq_id', $id)
                      ->get();

    return $query->result();
}


    function get_enquiry_trans_by_id($id)
	{
		$query=$this->db->query("select * from amc_enquiry_transaction where enquiry_id='$id'");
        return $query->result();
	}
    function get_amc_enquiry_list_for_qtn()
	{
		$query=$this->db->query("select * from amc_enquiry_master  e, customer_master c where e.cust_id=c.customer_id and feasibility in(1,2) and cancelled=0 and order_status=0 order by enq_date desc");
		return $query->result();
	}
    function get_enquiry_trans_for_quote($enq_id){
		$query=$this->db->query("select * from amc_enquiry_transaction  where enquiry_id='$enq_id'");
		return $query->result();
	}
    function get_amc_enquiry_record_by_id($id)
	{
		$query=$this->db->query("select e.*, c.cust_code, c.cust_name from amc_enquiry_master e, customer_master c where e.cust_id=c.customer_id and amc_enq_id='$id' ");
		return $query->result();
	}
    	//// Quotation start /////////////
	function add_quotation_data()
	{
		//echo '<pre>';print_r($_POST);exit;
		
		$enq_id = $this->input->post('enq_id');
		$enq_type = $this->input->post('enq_type');
		$code = $this->input->post('qcode');
		$cp_select=$this->input->post('cp_select');
		$data = array(
		'quotation_code' => $code,
		'quotation_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
		'revision_date'=> date('Y-m-d',strtotime($this->input->post('qdate'))),
		'enq_master_id' => $enq_id,
		'customer_id' => $this->input->post('customer_id'),
		'sub_total' => $this->input->post('sub_total'),
		'vat_amt' => $this->input->post('vat_amt'),
		'vat_percent' => $this->input->post('vat_percent'),
		'discount_percent' =>$this->input->post('discount'),
		'discount' => $this->input->post('discount_amt'),
		'amc_discount' => $this->input->post('amc_discount'),
		'currency_id' => $this->input->post('cid'),
		'currency_rate' => $this->input->post('crate'),		
		'grand_total' => $this->input->post('grand_total'),
		'payment_term' => $this->input->post('term1'),
		
		// 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_datea'))),
        // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_datea')))  ,
		'validity'       => $this->input->post('validity'),
		'scope_work'     =>$this->input->post('scope_work'),
		'project_name'   =>$this->input->post('project_name'),
		'billing_addr'   => $this->input->post('billing_addr1'),
		'billing_city'   => $this->input->post('billing_city'),
		'billing_state'  => $this->input->post('billing_state'),
		'billing_pincode'=> $this->input->post('billing_po'),
		'billing_country'=> $this->input->post('billing_country'),
		'service_scheme' => $this->input->post('service_scheme'),	
		'bank_id' 		 =>  $this->input->post('bank'),
		'comp_id'  		 => $this->input->post('cmp_id'),		
		'cp_name' => $this->input->post("cp_name$cp_select"),
		'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
		'cp_email' => $this->input->post("cp_email$cp_select"),
		'sales_person'=>$this->input->post('user_id'),	
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d H:i:s')
		);
		$this->db->insert('amc_quotation_master', $data);
		$insert_id = $this->db->insert_id();
		
		if($this->input->post("cp_new$cp_select")==1)
		{
			$data = array(
			'cust_id' =>$this->input->post('customer_id'),
			'cp_name' => $this->input->post("cp_name$cp_select"),
			'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
			'cp_email' => $this->input->post("cp_email$cp_select"),
		    );
	      	$this->db->insert('customer_contact_person', $data);
	    }
	        
		$query=$this->db->query("update amc_enquiry_master set order_status=1 where amc_enq_id=$enq_id");
		
		if($insert_id)
		{	
			
				for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {		
			      $data1 = array(
					'quote_master_id' => $insert_id,
					'product_id' => $_POST['product_id'][$i],
                   // 'desc'  	=> $_POST['desc'][$i],
					'brand' 	=> $_POST['brand'][$i],
					//'capacity' 	=> $_POST['capacity'][$i],
					'quantity'   => $_POST['qty'][$i],	
					//'balance_qty'=> $_POST['qty'][$i],	
					'price'      => $_POST['price'][$i],
					//'dis_per'    => $_POST['dis_per'][$i],
					//'dis_val'    => $_POST['dis_val'][$i],
					'total'  	 => $_POST['total'][$i],
			      );
				 
			     $this->db->insert('amc_quotation_transaction', $data1);	
				
				}

                
                
			$data3 = array(
			'enq_id' => $enq_id,
			'status' => "Quotation generated $code",
			'status_date' =>  date('Y-m-d H:i:s'),
			);
			$this->db->insert('sales_order_status', $data3);
			
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_quotation_master','quote_id',$insert_id);
			/* notification */ 
			foreach($data['user_records'] as $r)
   			{
				$notice=add_notification($insert_id,$r->user_id,"AMC Quotation generated $code","amc/edit_quotation/$insert_id/1/0");
			}
			 /* end notification */
		}
		return $insert_id;
	}


    function update_quotation_data()
	{
        $enq_id = $this->input->post('enq_id');
		$enq_type = $this->input->post('enq_type');
		$code = $this->input->post('qcode');
		$cp_select=$this->input->post('cp_select');
        $qid = $this->input->post('qid');
		//echo '<pre>';print_r($this->input->post());exit;
		$data = array(
		'quotation_code' => $code,
		'quotation_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
		'revision_date'=> date('Y-m-d',strtotime($this->input->post('qdate'))),
		'enq_master_id' => $enq_id,
		'customer_id' => $this->input->post('customer_id'),
		'sub_total' => $this->input->post('sub_total'),
		'vat_amt' => $this->input->post('vat_amt'),
		'vat_percent' => $this->input->post('vat_percent'),
		'discount_percent' =>$this->input->post('discount'),
		'discount' => $this->input->post('discount_amt'),
		'amc_discount' => $this->input->post('amc_discount'),
		'currency_id' => $this->input->post('cid'),
		'currency_rate' => $this->input->post('crate'),		
		'grand_total' => $this->input->post('grand_total'),
		'payment_term' => $this->input->post('term1'),
		'comp_id'  => $this->input->post('cmp_id)'),
		// 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_date'))),
        // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_date')))  ,
		'validity' => $this->input->post('validity'),
		'scope_work' =>$this->input->post('scope_work'),
		'billing_addr' => $this->input->post('billing_addr1'),
		'billing_city' => $this->input->post('billing_city'),
		'billing_state' => $this->input->post('billing_state'),
		'billing_pincode' => $this->input->post('billing_po'),
		'billing_country' => $this->input->post('billing_country'),
		'service_scheme' => $this->input->post('service_scheme'),	
		'bank_id' =>  $this->input->post('bank'),
		
		'cp_name' => $this->input->post("cp_name$cp_select"),
		'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
		'cp_email' => $this->input->post("cp_email$cp_select"),
		'sales_person'=>$this->input->post('user_id'),	
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d H:i:s')
		);
		

        $this->db->where('quote_id',$qid);
		$insert_id = $this->db->update('amc_quotation_master', $data);
		
        $this->db->query("delete from amc_quotation_transaction where quote_master_id=$qid"); 
        $this->db->query("delete from amc_workscope_quot where quote_master_id=$qid"); 
		
		
		if($insert_id)
		{	
			
				for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {		
			      $data1 = array(
					'quote_master_id' => $qid ,
					'product_id' => $_POST['product_id'][$i],                   
					'brand' => $_POST['brand'][$i],
					// 'capacity' => $_POST['capacity'][$i],
					'quantity'   => $_POST['qty'][$i],	
					'price'      => $_POST['price'][$i],
					'total'  	 => $_POST['total'][$i],
			      );
				 
			     $this->db->insert('amc_quotation_transaction', $data1);	
				
				}

                
                
			
		}
		return $insert_id;
	}
    function get_quotation_list()
	{
		$query=$this->db->query("select e.*, c.customer_code, c.customer_name,i.amc_enq_code, i.enq_date, i.client_ref, i.enq_type from amc_quotation_master  e, customer_master c,amc_enquiry_master i  where e.customer_id=c.customer_id and e.enq_master_id=i.amc_enq_id and approval=0 order by quotation_date desc, quotation_code desc");
        return $query->result();
	}
 function get_quotation_master_by_id($id)
{   
    $sql = "
        SELECT 
            one.*,
            three.user_name,
            three.contact_no,
            four.currency_abbr
        FROM (
            SELECT 
                e.*,
                c.customer_code,
                c.customer_name,
                c.customer_TR_no,
                i.amc_enq_code,
                i.enq_date,
                i.client_ref,
                i.enq_type
            FROM amc_quotation_master e
            JOIN customer_master c 
                ON e.customer_id = c.customer_id
            JOIN amc_enquiry_master i 
                ON e.enq_master_id = i.amc_enq_id
            WHERE e.quote_id = ?
        ) AS one
        LEFT JOIN users AS three 
            ON one.sales_person = three.user_id
        LEFT JOIN currency_master AS four 
            ON one.currency_id = four.currency_id
    ";
    
    $query = $this->db->query($sql, [$id]);

    return $query->result();
}


    function get_quotation_tr_by_id($id)
	{
		$query=$this->db->query("select * from amc_quotation_transaction where quote_master_id='$id'  ");
		//echo $this->db->last_query();exit;
        return $query->result();
	}
    function get_quotation_scope_by_id($id){
        $query=$this->db->query("select * from amc_workscope_quot where quote_master_id='$id'");
       
        return $query->result();

    }
    function get_amc_quotations_for_invoice()
	{
		$query=$this->db->query("SELECT e.*, c.customer_code, c.customer_name, u.user_name FROM amc_quotation_master e LEFT JOIN customer_master c ON e.customer_id = c.customer_id LEFT JOIN users u ON e.created_by = u.user_id WHERE e.invoice_id = 0 ORDER BY e.quotation_date DESC;");
		//echo $this->db->last_query();exit;
        return $query->result();
	}
    function get_amc_quotation_balance_tr_by_id($id,$rev)
	{
		$query = $this->db->query("SELECT * FROM amc_quotation_transaction qt left join brand_master bm on bm.brand_id = qt.brand  WHERE qt.quote_master_id = '$id' AND qt.trans_revision = '$rev'  ORDER BY CAST(qt.srn AS UNSIGNED), qt.srn ASC;");
		//echo $this->db->last_query();exit;
		return $query->result();
	}
    	
	public function add_invoice_data()
{
    $type   = $this->input->post('inv_type');
    $prifix = $type . date('y');

    $this->load->model('Setup_model');

    // Generate next invoice code
    $numm  = $this->Setup_model->get_next_code($prifix, 'invoice_code', 'amc_invoice_master', 7);
    $num   = intval($numm) + 1;
    $digit = sprintf("%04d", $num);
    $code  = $prifix . date('m') . $digit;

    /* ================= MASTER INSERT ================= */
    $data = array(
        'invoice_code'      => $this->input->post('invcode'),
        'invoice_date'      => date('Y-m-d', strtotime($this->input->post('invdate'))),
        'enq_id'            => $this->input->post('enq_id'),
        'quote_id'          => $this->input->post('qid'),
        'customer_id'       => $this->input->post('customer_id'),
        'delivery_to'       => $this->input->post('customer_id'),
        'sub_total'         => $this->input->post('sub_total'),
        'discount_percent'  => $this->input->post('discount'),
        'discount_amt'      => $this->input->post('discount_amt'),
        'vat_amt'           => $this->input->post('vat_amt'),
        'vat_percent'       => $this->input->post('vat_percent'),
        'grand_total'       => $this->input->post('grand_total'),
        'currency_id'       => $this->input->post('cid'),
        'currency_rate'     => $this->input->post('crate'),
        'paid_amt'          => $this->input->post('received_amt'),
        'received_percent'  => $this->input->post('received_percent'),
        'payment_mode'      => $this->input->post('payment_mode'),
        'payment_term'      => $this->input->post('term1'),
        'manufacture'       => $this->input->post('manufacture'),
        'origin'            => $this->input->post('origin'),
        'bank_id'           => $this->input->post('bank'),
        'sales_person'      => $this->input->post('user_id'),
        'created_by'        => $this->session->userdata('user_id'),
        'created_date'      => date('Y-m-d H:i:s'),
        'amc_start_date'    => $this->input->post('amc_start_date'),
        'amc_end_date'      => $this->input->post('amc_end_date'),
        'project_name'      => $this->input->post('project_name'),
        'conditions'        => $this->input->post('conditions'),
        'exclusions'        => $this->input->post('exclusions')
    );

    $this->db->insert('amc_invoice_master', $data);
    $insert_id = $this->db->insert_id();

    if (!$insert_id) {
        return false;
    }

    /* ================= TRANSACTION ITEMS ================= */
    $item_ids  = $this->input->post('product_id');
    $qtys      = $this->input->post('qty');
    $prices    = $this->input->post('price');
    $brands    = $this->input->post('brand');
    $trans_ids = $this->input->post('trans_id');
	$item_desc = $this->input->post('item_desc');

    if (!empty($item_ids) && is_array($item_ids)) {
        foreach ($item_ids as $i => $pid) {
            $item = array(
                'inv_master_id' => $insert_id,
				'trans_id'      => $trans_ids[$i] ?? null,
                'product_id'    => $pid,
                'brand'         => $brands[$i] ?? null,
                'quantity'      => $qtys[$i] ?? 0,
                'balance_qty'   => $qtys[$i] ?? 0,
                'price'         => $prices[$i] ?? 0,
                'total'         => ($prices[$i] ?? 0) * ($qtys[$i] ?? 0),
				'brand'         => $brands[$i] ?? '',
            );

            $this->db->insert('amc_invoice_transaction', $item);

            // Update quotation balance if trans_id exists
            if (!empty($trans_ids[$i])) {
                $this->db->where('trans_id', $trans_ids[$i])
                         ->update('amc_quotation_transaction', ['balance_qty' => 0]);
            }
        }
    }

    /* ================= PAYMENT TERMS ================= */
    $from_dates = $this->input->post('from');
    if (!empty($from_dates) && is_array($from_dates)) {
        foreach ($from_dates as $i => $from) {
            $data1 = array(
                'inv_master_id'      => $insert_id,
                'ins_name'           => $this->input->post('ins_name')[$i] ?? '',
                'from_date'          => $from,
                'to_date'            => $this->input->post('to')[$i],
                'pay_date'           => $this->input->post('payment_date')[$i],
                'installment_amount' => $this->input->post('installment_amount')[$i] ?? 0
            );
            $this->db->insert('amc_payment_terms', $data1);
        }
    }

    /* ================= UPDATE ENQUIRY ================= */
    $enqid = $this->input->post('enq_id');
    if (!empty($enqid)) {
        $this->db->where('amc_enq_id', $enqid)
                 ->update('amc_enquiry_master', ['order_status' => 2]);
    }

    /* ================= LOG + NOTIFICATION ================= */
    $this->load->model('Users_model');
    $users = $this->Users_model->get_active_user_list();

    $user_se_id = $this->session->userdata('user_id');
    $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);

    $ci = get_instance();
    $ci->load->helper('log');
    add_log_entry($user_se_id, 1, $page_name[1], 'amc_invoice_master', 'invoice_id', $insert_id);

    foreach ($users as $r) {
        add_notification(
            $insert_id,
            $r->user_id,
            "$type Invoice generated $code",
            "sales/edit_invoice/$insert_id/0"
        );
    }

    return $insert_id;
}

	function update_invoice_data($inv_id)
	{
		

		$data = array(
			'customer_id' 		=> $this->input->post('customer_id'),
			'delivery_to'		=>$this->input->post('customer_id'),
			'sub_total' 		=> $this->input->post('sub_total'),
			'discount_percent' 	=>$this->input->post('discount'),
			'discount_amt' 		=> $this->input->post('discount_amt'),
			'vat_amt' 			=> $this->input->post('vat_amt'),
			'vat_percent' 		=> $this->input->post('vat_percent'),	
			'grand_total' 		=> $this->input->post('grand_total'),			
			'currency_id' 		=>$this->input->post('cid'),
			'currency_rate' 	=> $this->input->post('crate'),
			'paid_amt' 			=> $this->input->post('received_amt'),
			'received_percent' 	=> $this->input->post('received_percent'),
			'payment_mode' 		=> $this->input->post('payment_mode'),
			'payment_term' 		=> $this->input->post('term1'),			
			
			'manufacture' 		=> $this->input->post('manufacture'),
			'origin' 			=> $this->input->post('origin'),
			'bank_id'			=> $this->input->post('bank'),	
			'sales_person'		=> $this->input->post('user_id'),	
			'scope_work'		=> $this->input->post('scope_work'),
			'service_scheme' 	=> $this->input->post('service_scheme'),		
			'created_by' 		=> $this->session->userdata('user_id'),
            'amc_start_date'	=> $this->input->post('amc_start_date'),
            'amc_end_date'  	=> $this->input->post('amc_end_date'),
			'project_name'      => $this->input->post('project_name'),
			'conditions'		=> $this->input->post('conditions'),
			'exclusions'		=> $this->input->post('exclusions')
		);
		
		
		$this->db->where('invoice_id',$inv_id);
		$this->db->update('amc_invoice_master', $data);

		$query=$this->db->query("delete from amc_invoice_transaction where inv_master_id='$inv_id' ");
			for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {	
			      $data = array(
					'inv_master_id' => $inv_id,
					'product_id' 	=> $_POST['product_id'][$i],
					//'item_desc'  	=> $_POST['desc'][$i],
					'brand' 		=> $_POST['brand'][$i],
					//'capacity' 		=> $_POST['capacity'][$i],
					'quantity'  	=> $_POST['qty'][$i],							
					'balance_qty'  	=> $_POST['qty'][$i],
					'price'  		=> $_POST['price'][$i],
					//'brand' 		=> $_POST['brand'][$i],
					'total'  		=> $_POST['total'][$i],
					//'capacity'  	=> $_POST['capacity'][$i],
			      );
			      $this->db->insert('amc_invoice_transaction', $data);	
			      $trans_id1 = $this->db->insert_id();	
			     
                $trans_id=$_POST['trans_id'][$i];
                $bal_qty=0;
                $query=$this->db->query("update amc_quotation_transaction set balance_qty='$bal_qty' where trans_id='$trans_id'");
			    $append_id=$_POST['append_id'][$i];
			      
		        }
				$query=$this->db->query("delete from amc_payment_terms where inv_master_id='$inv_id' ");
				$ins_count = count($_POST['from']);
				
				if ($ins_count>0){
                for ($i = 0; $i < $ins_count; $i++)
		        {	
					
			      $data1 = array(
                    'inv_master_id' 	 => $inv_id,
					'ins_name'			 => $_POST['ins_name'][$i],
                    'from_date'			 => $_POST['from'][$i],
					'to_date' 			 => $_POST['to'][$i],
					'pay_date' 			 => $_POST['payment_date'][$i],
                    'installment_amount' => $_POST['installment_amount'][$i], 
			      );
				 
			      $this->db->insert('amc_payment_terms', $data1);	
			     
		        }}
		        	 
			$enqid= $this->input->post('enq_id');
			$revision= $this->input->post('revision');
			$qid=$this->input->post('qid');
			$query=$this->db->query("update amc_enquiry_master set order_status=2 where amc_enq_id='$enqid'");
		
			
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_invoice_master','invoice_id',$inv_id);
			
		
		return $inv_id;
	}
	function get_reminder_list()
       { 
            $query=$this->db->query("SELECT i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date,c.customer_name, c.customer_email, i.grand_total, i.project_name FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.amc_end_date <= DATE_ADD(CURDATE(), INTERVAL 2 MONTH) ORDER BY i.amc_end_date DESC LIMIT 50;"); 
            //echo $this->db->last_query();exit;
			return $query->result();
        }
		function get_ppm_rem_list(){
			$query=$this->db->query("select * from amc_ppm_master pm, amc_ppm_summary ps where ps.ppm_master_id = pm.ppm_id and ps.ppm_finish_date='0000-00-00' order by ppm_sch_date desc limit 50;"); 
            return $query->result();
		}
        function get_amc_list()
       { 
            $query=$this->db->query("select i.invoice_id, i.invoice_code,i.invoice_date,i.customer_id,i.amc_start_date,i.amc_end_date,c.customer_code,c.customer_name,i.grand_total,i.project_name,i.quote_id from amc_invoice_master i, customer_master c where i.customer_id = c.customer_id order by invoice_id desc;"); 
            return $query->result();
        }
		function get_amc_count()
		{ 
			 $query=$this->db->query("select count(*) as amc_count from amc_invoice_master  where  amc_end_date >= CURDATE();"); 
			 return $query->row_array(); 
		 }
function get_invoice_master_by_id($id)
{
    $query = $this->db->query("
        SELECT 
            one.*, 
            two.*, 
            three.user_name, 
            three.contact_no, 
            four.currency_abbr, 
            five.trans_id,
            five.inv_master_id,
            five.srn,
            five.product_id,
            five.order_code,
            five.item_desc,
            five.ordered_qty,
            five.quantity,
            five.balance_qty,
            five.price,
            five.total,
            five.size,
            five.item_remark,
            five.fully_delivered,
            five.status,
            five.unit,
            five.dis_per,
            five.brand,
            five.capacity
        FROM 
            (
                SELECT e.*, project_location, amc_enq_code, enq_date, 
                       c.customer_name, c.customer_TR_no, c.contact_number,c.customer_email,
                       m.quotation_code, m.quotation_date, m.revision, m.comp_id 
                FROM amc_invoice_master e
                JOIN customer_master c ON e.delivery_to = c.customer_id
                JOIN amc_quotation_master m ON e.quote_id = m.quote_id
                JOIN amc_enquiry_master em ON e.enq_id = em.amc_enq_id
                WHERE e.invoice_id = '$id'
            ) AS one
        LEFT JOIN branch_bank_details AS two ON one.bank_id = two.bid
        LEFT JOIN users AS three ON one.sales_person = three.user_id
        LEFT JOIN currency_master AS four ON one.currency_id = four.currency_id
        LEFT JOIN amc_invoice_transaction AS five ON one.invoice_id = five.inv_master_id
       
    ");

    return $query->result();
}

        function get_invoice_tr_by_id($id)
        {
            $query=$this->db->query("select * from amc_invoice_transaction  ir left join brand_master bm on bm.brand_id = ir.brand where ir.inv_master_id='$id' order by cast(srn as UNSIGNED) asc ");
            //echo $this->db->last_query();exit;
			return $query->result();
        }
        function get_payment_terms_by_id($id){
            $query=$this->db->query("select * from amc_payment_terms  where inv_master_id='$id'");
            return $query->result();
        }
        function get_amc_rem(){
            $query = $this->db->query("SELECT cm.cust_name,DATE_FORMAT(am.amc_start_date, '%Y-%m-%d') as amc_start_date,DATE_FORMAT(am.amc_end_date, '%Y-%m-%d') as amc_end_date,am.grand_total,am.project_name FROM amc_invoice_master am, customer_master cm WHERE am.customer_id = cm.customer_id and am.amc_end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 100 DAY) limit 5;");
          //echo $this->db->last_query();exit;
            return $query->result();
        }
        function delete_enquiry($enquiry_id)
	{
		$query=$this->db->query("select count(*)as tcnt from amc_quotation_master where enq_master_id='$enquiry_id'");
		$tcnt = $query->row('tcnt');
		if($tcnt==0)
		{
			$query=$this->db->query("delete from amc_enquiry_transaction where enquiry_id='$enquiry_id'");
			$query=$this->db->query("delete from amc_enquiry_master where amc_enq_id='$enquiry_id'");
			
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,3,$page_name[1],'amc_enquiry_master','amc_enq_id',$enquiry_id);
			return 1;
		}
		else 
			return 0;
	}
	function get_amc_customer_list(){
		$query=$this->db->query("select a.customer_id,b.customer_code,b.customer_name from amc_quotation_master a,customer_master b where a.customer_id=b.customer_id group by a.customer_id;");
		//echo $this->db->last_query();exit;
		 return $query->result();
	}
	function get_amc_project_list(){
		$query=$this->db->query("select distinct project_name from amc_quotation_master order by project_name desc;");
		// echo $this->db->last_query();exit;
		 return $query->result();
		
	}
	function get_amc_quotation_list(){
		$query=$this->db->query("select quotation_code,quote_id,quotation_date from amc_quotation_master order by quote_id desc;");
		// echo $this->db->last_query();exit;
		 return $query->result();
		
	}
	function get_amc_quotation_report() {
    $start_date   = $this->input->post('from');
    $end_date     = $this->input->post('to');
    $cust_id      = $this->input->post('customer_id');
    $status       = $this->input->post('status');
    $project_name = $this->input->post('project_name');
    $date_type    = $this->input->post('date_type'); // if you want to use it later

    $where = [];

    if (!empty($cust_id)) {
        $where[] = "aqm.customer_id = " . $this->db->escape($cust_id);
    }

    if (!empty($start_date)) {
        $where[] = "aqm.quotation_date >= " . $this->db->escape($start_date);
    }

    if (!empty($end_date)) {
        $where[] = "aqm.quotation_date <= " . $this->db->escape($end_date);
    }

    if ($status !== '' && $status !== null) {
    if ($status == '0') {
        $where[] = "aqm.amc_discount > 0";
    } elseif ($status == '1') {
        $where[] = "(aqm.amc_discount = 0 OR aqm.amc_discount IS NULL)";
    }
		// No condition needed for status == '2' (All)
	}

    if (!empty($project_name)) {
        $where[] = "aqm.project_name LIKE " . $this->db->escape('%' . $project_name . '%');
    }

    $whereSQL = '';
    if (!empty($where)) {
        $whereSQL = 'WHERE ' . implode(' AND ', $where);
    }

    $query = $this->db->query("
        SELECT 
            aqm.quotation_code, aqm.quote_id, aqm.quotation_date,
            aqm.grand_total, aqm.amc_discount, aqm.revision,
            c.customer_id, c.cust_name
        FROM amc_quotation_master aqm
        LEFT JOIN customer_master c ON aqm.customer_id = c.customer_id
        $whereSQL
        ORDER BY aqm.quote_id DESC
    ");

    return $query->result();
}


	// function get_amc_report()
	// { 
	// 	$date_type = $this->input->post('date_type');
	// 	$start_date = $this->input->post('from');
	// 	$end_date = $this->input->post('to');
	// 	$cust_id = $this->input->post('customer_id');
	// 	$project_name = $this->input->post('project_name');
	// 	$rpt_type =$this->input->post('rpt_type');
	// 	if ($rpt_type =="Summary"){
	// 		$sql = "SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id";
	// 	}
	// 	else if ($rpt_type =="Monthly Summary"){
	// 		$sql = "SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i  JOIN customer_master c ON i.customer_id = c.customer_id";
	// 	}
		
	// 	else if (($rpt_type =="Detailed") && ($date_type == 'pay_date')){
	// 		$sql = "SELECT i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name,p.*
	// 		FROM amc_invoice_master i join amc_payment_terms p on i.invoice_id = p.inv_master_id JOIN customer_master c ON i.customer_id = c.customer_id";
	// 	}else{
			
	// 			$sql = "SELECT '' as ins_name,'' as pay_date,'' as installment_amount,i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name
	// 			FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id";
			
	// 	}
		

	// 	$whereClause = [];

	// 	if (!empty($start_date) && !empty($end_date)) {
	// 		if ($date_type == 'amc_end_date') {
	// 			$whereClause[] = "i.amc_end_date BETWEEN '$start_date' AND '$end_date'";
	// 		} elseif ($date_type == 'invoice_date') {
	// 			$whereClause[] = "i.invoice_date BETWEEN '$start_date' AND '$end_date'";
	// 		}
	// 		elseif ($date_type == 'amc_start_date') {
	// 			$whereClause[] = "i.amc_start_date BETWEEN '$start_date' AND '$end_date'";
	// 		}
	// 		elseif ($date_type == 'pay_date') {
	// 			$whereClause[] = "p.pay_date BETWEEN '$start_date' AND '$end_date'";
	// 		}
	// 	}
		
	// 	if (!empty($cust_id)) {
	// 		$whereClause[] = "i.customer_id = '$cust_id'";
	// 	}

	// 	if (!empty($project_name)) {
	// 		$whereClause[] = "i.project_name = '$project_name'";
	// 	}

	// 	if (!empty($whereClause)) {
	// 		$sql .= " WHERE " . implode(" AND ", $whereClause);
	// 	}
	// 	if ($rpt_type=='Monthly Summary'){
	// 		$sql .= " GROUP BY DATE_FORMAT(p.pay_date, '%Y-%m')";
	// 	}
		
	// 	$sql .= " ORDER BY i.invoice_date DESC";
		

	// 	$query = $this->db->query($sql);
	// 	//echo $this->db->last_query();exit;
	// 	return $query->result();

	//  }

	function get_amc_report()
{ 
    $date_type    = $this->input->post('date_type');
    $start_date   = $this->input->post('from');
    $end_date     = $this->input->post('to');
    $cust_id      = $this->input->post('customer_id');
    $project_name = $this->input->post('project_name');
    $rpt_type     = $this->input->post('rpt_type');

    $sql = "SELECT 
                i.invoice_id,
                i.invoice_code,
                i.invoice_date,
                i.project_name,
                i.amc_start_date,
                i.amc_end_date,
                i.grand_total,
                c.customer_name
            FROM amc_invoice_master i
            JOIN customer_master c ON i.customer_id = c.customer_id ";

    $where = [];

    if (!empty($start_date) && !empty($end_date)) {
        if ($date_type == 'invoice_date') {
            $where[] = "i.invoice_date BETWEEN '$start_date' AND '$end_date'";
        } elseif ($date_type == 'amc_start_date') {
            $where[] = "i.amc_start_date BETWEEN '$start_date' AND '$end_date'";
        } elseif ($date_type == 'amc_end_date') {
            $where[] = "i.amc_end_date BETWEEN '$start_date' AND '$end_date'";
        }
    }

    if (!empty($cust_id)) {
        $where[] = "i.customer_id = '$cust_id'";
    }

    if (!empty($project_name)) {
        $where[] = "i.project_name = '$project_name'";
    }

    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    if ($rpt_type == 'Summary') {
        $sql .= " GROUP BY i.project_name";
    } else {
        $sql .= " ORDER BY i.invoice_date DESC";
    }

    return $this->db->query($sql)->result();
}

	 function get_scope_of_work(){
		$query=$this->db->query("select distinct category from amc_work_scope_master ;");
		
		 return $query->result();
	 }
	 function get_service_schemes(){
		$query=$this->db->query("select distinct scheme_name from service_schemes ;");
		 return $query->result();
	 }
	 function get_work_scope_by_id($id){
		$query=$this->db->query("select * from amc_work_scope_master where category ='$id' ;");
		//echo $this->db->last_query();exit;
	    return $query->result();
	 }
	 function get_ser_sch($id){
		$query=$this->db->query("select * from service_schemes where scheme_name ='$id' ;");
		//echo $this->db->last_query();exit;
	    return $query->result();
	 }
	
	 function delete_invoice($quote_id,$invoice_id)
	 {

			 $query=$this->db->query("delete from amc_invoice_transaction where inv_master_id='$invoice_id'");
			 $query=$this->db->query("delete from amc_invoice_details where invoice_id='$invoice_id'");
			 $query=$this->db->query("delete from amc_invoice_master where invoice_id='$invoice_id'");
			 
			 $query=$this->db->query("update amc_quotation_master set invoice_id=0 where quote_id=$quote_id");
			 $query=$this->db->query("update amc_quotation_transaction set balance_qty=quantity where quote_master_id=$quote_id");
			 
			//  $user_se_id=$this->session->userdata('user_id');
			//  $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			//  $ci = get_instance();
			//  $ci->load->helper('log');
			//  $log_msg=add_log_entry($user_se_id,3,$page_name[1],'amc_invoice_master','invoice_id',$invoice_id);
			 return 1;
		
	 }

	 function add_complaint_data()
	 {
		$pname = $this->input->post('project_name');
		if ($pname == 'new'){
			$project_name = $this->input->post('newproject_name');
		}else{
			$project_name = $this->input->post('project_name');
		}
		 
		$allowedExts = array("jpeg","jpg","png");
		$data['file_name']=$_FILES["cmp_file"]["name"];
		$temp = explode(".", $_FILES["cmp_file"]["name"]);
		$extension = end($temp);

		$allowedExts2 = array("doc","pdf");
		$data['file_name2']=$_FILES["doc_file"]["name"];
		$temp2 = explode(".", $_FILES["doc_file"]["name"]);
		$extension2 = end($temp);
		if ( (($_FILES["doc_file"]["size"] < 15728640) && in_array($extension2, $allowedExts2)))
		{
			
		      if ( ($_FILES["doc_file"]["error"] > 0))
		      {
				
				echo $_FILES["doc_file"]["error"];
				$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
				$timestamp1=time();
				$file_tmp2 = $_FILES["doc_file"]["tmp_name"];
				$doc_file  = $timestamp1."_".$_FILES['doc_file']['name'];	
				move_uploaded_file($file_tmp,"public/uploaded_documents/".$doc_file);
				
		      }
		} 
		if (($_FILES["cmp_file"]["size"] < 15728640) && in_array($extension, $allowedExts))
		{	
		      if (($_FILES["cmp_file"]["error"] > 0))
		      {
				
				echo $_FILES["cmp_file"]["error"];
				$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
				echo "test";
				$timestamp1=time();				
				$file_tmp2 = $_FILES["cmp_file"]["tmp_name"];				
				$pic_file  = $timestamp1."_".$_FILES['cmp_file']['name'];	
				move_uploaded_file($file_tmp2,"public/uploaded_documents/".$pic_file);
				
		      }
		} 
		
			 $data = array(
			 'cmp_code'			=> $this->input->post('cmp_code'),
			 'project_name' 	=> $this->input->post('project_name'),
			 'cmp_date' 		=> date('Y-m-d',strtotime($this->input->post('cmp_date'))),
			 'flat_no'			=> $this->input->post('flat_no'),
			 'cmp_status'		=> $this->input->post('cmp_status'),
			 'receive_date'		=> $this->input->post('receive_date'),
			 //'visit_date'		=> $this->input->post('visit_date'),
			 'close_date'		=> $this->input->post('close_date'),
			 'cmp_file'			=> !empty($pic_file) ? $pic_file : '',
			 'doc_file'			=> !empty($doc_file)? $doc_file: '',
			 
			 'remarks' 			=> $this->input->post('cmp_remarks'),
			 'description' 		=> $this->input->post('description'),
			 'location' 		=> $this->input->post('location'),
			 'cmp_type' 		=> $this->input->post('cmp_type'),
			 'cmp_eqp_type' 	=> $this->input->post('cmp_eqp_type'),
			 'mat_cost'			=> $this->input->post('mat_cost'),
			 'lab_cost'			=> $this->input->post('labor_cost')
			 
			 
		 );
		 $this->db->insert('amc_complaint_master', $data);
		 $insert_id = $this->db->insert_id();

		 if($insert_id)
		 {
			if (count($_POST['visit_date']) > 0){

			 for ($i = 0; $i < count($_POST['visit_date']); $i++)
				 {	
				   $data = array(
					'cmp_id' => $insert_id,
					'visit_date' => $_POST['visit_date'][$i],
					'technician'  => $_POST['technician'][$i],
					'expense'  	=> $_POST['expense'][$i],
					'remarks'  	=> $_POST['remarks'][$i],
					'hours'		=> $_POST['hours'][$i],	
				   );
				   $this->db->insert('cmp_visit_details', $data);	
				    
				 }
				}
				if(count($_POST['material']) > 0){
				 for ($i = 0; $i < count($_POST['material']); $i++)
				 {	
				   $data = array(
					'cmp_id' => $insert_id,
					'material' => $_POST['material'][$i],
					'qty'  	   => $_POST['qty'][$i],
					'cost'     => $_POST['cost'][$i],
					'total'    => $_POST['total'][$i],
				   );
				   $this->db->insert('cmp_mat_details', $data);	
				   
				 }
				 }
		 }
		 return $insert_id;
	 }
	 function get_complaint_list(){
			$query=$this->db->query("select * from amc_complaint_master order by cmp_id desc;"); 
            return $query->result();
	 }

	 function get_all_cmp_count(){
		$query=$this->db->query("select count(*) as cmp_count from amc_complaint_master ;"); 
		return $query->row_array();
	}
	function get_close_cmp_count(){
		$query=$this->db->query("select count(*) as cmp_close_count from amc_complaint_master where cmp_status='Closed' ;"); 
		return $query->row_array();
	}
	 function get_complaint_list_with_id($id){
			$query=$this->db->query("select * from amc_complaint_master where cmp_id=$id;"); 
			return $query->result();
	 }
	 function get_cmp_details1($id){
		$query=$this->db->query("select * from cmp_visit_details where cmp_id=$id;"); 
		return $query->result();
	}
	function get_cmp_details2($id){
		$query=$this->db->query("select * from cmp_mat_details where cmp_id=$id;"); 
		return $query->result();
	}
	function update_complaint_data($id)
	{

		$pic_file  = $doc_file ='';
		// 	 echo '<pre>';print_r($_POST);exit;	
		$allowedExts = array("jpeg","jpg","png");
		$data1['file_name']=$_FILES["cmp_file"]["name"];
		$temp = explode(".", $_FILES["cmp_file"]["name"]);
		$extension = end($temp);

		$allowedExts2 = array("doc","pdf");
		$data1['file_name2']=$_FILES["doc_file"]["name"];
		$temp2 = explode(".", $_FILES["doc_file"]["name"]);
		$extension2 = end($temp2);
		$data = array();
		if ((($_FILES["cmp_file"]["size"] < 15728640) && in_array($extension, $allowedExts)) || 
			(($_FILES["doc_file"]["size"] < 15728640) && in_array($extension2, $allowedExts2))) 
		{
			if (($_FILES["cmp_file"]["error"] > 0)) 
			{
				$this->session->set_flashdata('error', 'Failed to upload - Please check file size and file format');
			} 
			else 
			{
				$timestamp1 = time();
				if (!empty($data1['file_name'])) 
				{
					$file_tmp = $_FILES["cmp_file"]["tmp_name"];
					$pic_file = $timestamp1 . "_" . $_FILES['cmp_file']['name'];
					move_uploaded_file($file_tmp, "public/uploaded_documents/" . $pic_file);
					$data['cmp_file'] = $pic_file;
				}
			}
			if ($_FILES["doc_file"]["error"] > 0)
			{
				$this->session->set_flashdata('error', 'Failed to upload - Please check file size and file format');
			} 
			else 
			{	
				$timestamp1 = time();
				if (!empty($data1['file_name2'])) 
				{
					
					$file_tmp2 = $_FILES["doc_file"]["tmp_name"];
					$doc_file = $timestamp1 . "_" . $_FILES['doc_file']['name'];
					move_uploaded_file($file_tmp2, "public/uploaded_documents/" . $doc_file);
					$data['doc_file'] = $doc_file;
				}
				
			}
		}
			
				$data['cmp_code']		= $this->input->post('cmp_code');
				$data['project_name'] 	= $this->input->post('project_name');
				$data['cmp_date'] 		= date('Y-m-d',strtotime($this->input->post('cmp_date')));
				$data['flat_no']		= $this->input->post('flat_no');
				$data['cmp_status']		= $this->input->post('cmp_status');
				$data['receive_date']	= $this->input->post('receive_date');
				$data['close_date']		= $this->input->post('close_date');
				$data['remarks'] 		= $this->input->post('cmp_remarks');
				$data['description'] 	= $this->input->post('description');
				$data['location'] 		= $this->input->post('location');
				$data['cmp_type'] 		= $this->input->post('cmp_type');
				$data['cmp_eqp_type'] 	= $this->input->post('cmp_eqp_type');
				$data['mat_cost']		= $this->input->post('mat_cost');
				$data['lab_cost']		= $this->input->post('labor_cost');

		$this->db->where('cmp_id',$id);
		$res = $this->db->update('amc_complaint_master', $data);
		$this->db->query("delete from cmp_visit_details where cmp_id=$id"); 
		$this->db->query("delete from cmp_mat_details where cmp_id=$id"); 
		
		if($res)
		{
			if (isset($_POST['visit_date']) && is_array($_POST['visit_date']) && count($_POST['visit_date']) > 0) {
			for ($i = 0; $i < count($_POST['visit_date']); $i++)
			{	
			  $data = array(
			   'cmp_id'     => $id,
			   'visit_date' => $_POST['visit_date'][$i],
			   'technician' => $_POST['technician'][$i],
			   'expense' 	=> $_POST['expense'][$i],
			   'remarks'    => $_POST['remarks'][$i],
			   'hours'		=> $_POST['hours'][$i],	
			  );
			  $this->db->insert('cmp_visit_details', $data);	
			 // $trans_id1 = $this->db->insert_id();	 
			}}
			if (isset($_POST['material']) && is_array($_POST['material']) && count($_POST['material']) > 0) {
			for ($i = 0; $i < count($_POST['material']); $i++)
			{	
			  $data = array(
			   'cmp_id' => $id,
			   'material' => $_POST['material'][$i],
			   'qty'  	  => $_POST['qty'][$i],
			   'cost'     => $_POST['cost'][$i],
			   'total'    => $_POST['total'][$i],
			  );
			  $this->db->insert('cmp_mat_details', $data);	
			  //$trans_id2 = $this->db->insert_id();	 
			}}
		}
			
		
		return $id;
	}
	function get_complaint_records_project(){
		$query=$this->db->query("select project_name from amc_complaint_master ");
		return $query->result();
	}
	function get_complaint_records()
{
    // Safely handle 'from' and 'to' dates
    $from_post = $this->input->post('from');
    $to_post   = $this->input->post('to');

    $from = !empty($from_post) ? date('Y-m-d', strtotime($from_post)) : null;
    $to   = !empty($to_post) ? date('Y-m-d', strtotime($to_post)) : null;

    $product_code = $this->input->post('product_code'); 
    $prd_condition = "";
    $project      = $this->input->post('project_name'); 
    $pro_condition = "";
    $status       = $this->input->post('status'); 
    $status_condition = "";
    $technician   = $this->input->post('technician'); 
    $tech_condition = "";
    $rpt_type     = $this->input->post('rpt_type');

    if ($status != "")
        $status_condition = " AND a.cmp_status='$status' ";

    if ($product_code != "")
        $prd_condition = " AND b.material='$product_code' ";

    if ($project != "")
        $pro_condition = " AND a.project_name='$project' ";

    if ($technician != "")
        $tech_condition = " AND c.technician='$technician' ";

    // If dates are null, avoid breaking the SQL query
    $date_condition = "";
    if ($from && $to) {
        $date_condition = " AND a.cmp_date BETWEEN '$from' AND '$to' ";
    }

    if ($rpt_type == "Summary") {
        $sql = "SELECT * 
                FROM amc_complaint_master a, cmp_mat_details b, cmp_visit_details c 
                WHERE a.cmp_id = b.cmp_id 
                  AND a.cmp_id = c.cmp_id
                  $date_condition
                  $status_condition
                  $pro_condition
                  $prd_condition
                  $tech_condition 
                GROUP BY a.cmp_code 
                ORDER BY a.cmp_date DESC";
    } else {
        $sql = "SELECT a.*, b.*, c.*, u.user_name, p.product_code 
                FROM amc_complaint_master a
                JOIN cmp_mat_details b ON a.cmp_id = b.cmp_id
                JOIN cmp_visit_details c ON a.cmp_id = c.cmp_id
                LEFT JOIN users u ON c.technician = u.user_id
                LEFT JOIN product_master p ON p.product_id = b.material
                WHERE 1=1 
                  $date_condition
                  $status_condition
                  $pro_condition
                  $prd_condition
                  $tech_condition
                ORDER BY a.cmp_date DESC";
    }

    $query = $this->db->query($sql);

    return $query->result();
}

	function add_ppm_data()
	 {
		$pname = $this->input->post('project_name');

			 $data = array(
			 'ppm_code'			=> $this->input->post('ppm_code'),
			 'project_name' 	=> $this->input->post('project_name'),
			 'ppm_date' 		=> date('Y-m-d',strtotime($this->input->post('ppm_date'))),
			 'remarks' 			=> $this->input->post('remarks'),
			 'no_of_sch' 		=> $this->input->post('no_of_sch'));
		 $this->db->insert('amc_ppm_master', $data);
		 $insert_id = $this->db->insert_id();

		 if($insert_id)
		 {
			if (!empty($_POST['ppm_num']) && is_array($_POST['ppm_num'])) {
    for ($i = 0; $i < count($_POST['ppm_num']); $i++) {
        $data = [
            'ppm_master_id'  => $insert_id,
            'ppm_num'        => $_POST['ppm_num'][$i] ?? null,
            'ppm_sch_date'   => $_POST['ppm_sch_date'][$i] ?? null,
            'ppm_finish_date'=> $_POST['ppm_finish_date'][$i] ?? null,
            'ppm_amt'        => $_POST['ppm_amt'][$i] ?? 0,
            'ppm_remarks'    => $_POST['ppm_remarks'][$i] ?? '',
            'ppm_status'     => $_POST['ppm_status'][$i] ?? 'Scheduled',
        ];
        $this->db->insert('amc_ppm_summary', $data);
    }
}

				 for ($i = 0; $i < count($_POST['ppmnum']); $i++)
				 {	
					$data = array(
						'ppm_master_id' => $insert_id,
						'sr_no' 		=> $_POST['sr_no'][$i],
						'ppmnum'		=> $_POST['ppmnum'][$i],
						'ppm_building'	=> $_POST['ppm_building'][$i],
						'ppm_flat'		=> $_POST['ppm_flat'][$i],
						'ppm_visit_date'=> $_POST['ppm_visit_date'][$i],
						'ppm_cost'		=> $_POST['ppm_cost'][$i],
						'ppm_acnum'		=> $_POST['ppm_acnum'][$i],
						'ppm_rate'		=> $_POST['ppm_rate'][$i],
						'ppm_tech'		=> $_POST['ppm_tech'][$i],
						'ppm_notes'		=> $_POST['ppm_notes'][$i],
						'ppmstatus'		=> $_POST['ppmstatus'][$i]
					);
				   $this->db->insert('amc_ppm_details', $data);	
				   $trans_id1 = $this->db->insert_id();	
  
				 }
			
			
		 }
		 return $insert_id;
	 }
function get_ppm_list(){
		$query=$this->db->query("select * from amc_ppm_master order by ppm_id desc;"); 
		return $query->result();
 }
 function get_ppm_with_id($id){
	$query=$this->db->query("select * from amc_ppm_master where ppm_id=$id;"); 
	return $query->result();
}
 function get_ppm_summ_with_id($id){
		$query=$this->db->query("select * from 	amc_ppm_summary where ppm_master_id=$id;"); 
		return $query->result();
 }
 function get_ppm_details_with_id($id){
		$query=$this->db->query("select * from amc_ppm_details where ppm_master_id=$id;"); 
		return $query->result();
 }
 function update_ppm_data()
	 {
		$id = $this->input->post('ppm_id');
		//echo '<pre>';print_r($_POST);exit;
		$data = array(
		'project_name' 		=> $this->input->post('project_name'),
		'ppm_date' 			=> date('Y-m-d',strtotime($this->input->post('ppm_date'))),
		'remarks' 			=> $this->input->post('remarks'),
		'no_of_sch' 		=> $this->input->post('no_of_sch'));

		$this->db->where('ppm_id',$id);
		$res = $this->db->update('amc_ppm_master', $data);
		$this->db->query("delete from amc_ppm_summary where ppm_master_id=$id"); 
		$this->db->query("delete from amc_ppm_details where ppm_master_id=$id"); 

		 if($res)
		 {
			for ($i = 0; $i < count($_POST['ppm_num']); $i++)
			{	
			   $data = array(
				   'ppm_master_id' => $id,
				   'ppm_num'  		=> $_POST['ppm_num'][$i],
				   'ppm_sch_date' 	=> $_POST['ppm_sch_date'][$i],
				   'ppm_finish_date'=> $_POST['ppm_finish_date'][$i],
				   'ppm_amt'  		=> $_POST['ppm_amt'][$i],
				   'ppm_remarks'  	=> $_POST['ppm_remarks'][$i],
				   'ppm_status'  	=> $_POST['ppm_status'][$i]
			   );
			  $this->db->insert('amc_ppm_summary', $data);	

			}
			for ($i = 0; $i < count($_POST['ppmnum']); $i++)
			{	
			   $data = array(
				   'ppm_master_id'  => $id,
				   'sr_no' 			=> $_POST['sr_no'][$i],
				   'ppmnum'			=> $_POST['ppmnum'][$i],
				   'ppm_building'	=> $_POST['ppm_building'][$i],
				   'ppm_flat'		=> $_POST['ppm_flat'][$i],
				   'ppm_visit_date' => $_POST['ppm_visit_date'][$i],
				   'ppm_cost'		=> $_POST['ppm_cost'][$i],
				   'ppm_acnum'		=> $_POST['ppm_acnum'][$i],
				   'ppm_rate'		=> $_POST['ppm_rate'][$i],
				   'ppm_tech'		=> $_POST['ppm_tech'][$i],
				   'ppm_notes'		=> $_POST['ppm_notes'][$i],
				   'ppmstatus'		=> $_POST['ppmstatus'][$i]
			   );
			  $this->db->insert('amc_ppm_details', $data);		

			}
		 }
		 return $id;
	 }

	 function delete_ppm($id)
	 {
		$query1=$this->db->query("delete from amc_ppm_summary where ppm_master_id='$id'");
		$query2=$this->db->query("delete from amc_ppm_details where ppm_master_id='$id'");
		$query=$this->db->query("delete from amc_ppm_master where ppm_id='$id'");
		return 1;
	 }
	 function delete_cmp($id)
	 {
		$query=$this->db->query("delete from cmp_mat_details where cmp_id='$id'");
		$query1=$this->db->query("delete from cmp_visit_details where cmp_id='$id'");
		$query2=$this->db->query("delete from amc_complaint_master where cmp_id='$id'");
		return 1;
	 }
	 function get_amc_company($id) {
		$query = $this->db->query("select * from amc_company where company_id=$id");
		return $query->result();
	}
	function get_amc_payment($id){
		$query = $this->db->query("select * from amc_payment_terms where inv_master_id=$id");
		return $query->result();
	}

	/////////////////////// Direct Qout Start////////////////////////////////
	function add_quot_direct()
	{ 
		
		$post_data = $this->input->post();
		$result = $this->add_direct_enquiry_from_quot($post_data);
		$enq_id = $result['enquiry_id'];
		if($result['enquiry_id']){

			$enq_type = $this->input->post('enq_type');
			$code = $this->input->post('qcode');
			$cp_select=$this->input->post('cp_select');
			$data = array(
			'quotation_code' => $code,
			'quotation_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
			'revision_date'=> date('Y-m-d',strtotime($this->input->post('qdate'))),
			'enq_master_id' => $enq_id,
			'customer_id' => $result['customer_id'],
			'sub_total' => $this->input->post('sub_total'),
			'vat_amt' => $this->input->post('vat_amt'),
			'vat_percent' => $this->input->post('vat_percent'),
			'discount_percent' =>$this->input->post('discount'),
			'discount' => $this->input->post('discount_amt'),
			'currency_id' => $this->input->post('cid'),
			'currency_rate' => $this->input->post('crate'),		
			'grand_total' => $this->input->post('grand_total'),
			'payment_term' => $this->input->post('term1'),
			'quot_print_type' => $this->input->post('quot_print_type'),
			// 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_datea'))),
			// 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_datea')))  ,
			'validity'       => $this->input->post('validity'),
			'scope_work'     =>$this->input->post('scope_work'),
			'exclusion_terms' => $this->input->post('exclusion_terms'),
			'ppm_details' => $this->input->post('ppm_details'),
			'project_name'   =>$this->input->post('project_name'),
			'billing_addr'   => $this->input->post('billing_addr1'),
			'billing_city'   => $this->input->post('billing_city'),
			'billing_state'  => $this->input->post('billing_state'),
			'billing_pincode'=> $this->input->post('billing_po'),
			'billing_country'=> $this->input->post('billing_country'),
			'service_scheme' => $this->input->post('service_scheme'),	
			'bank_id' 		 =>  $this->input->post('bank'),
			// 'comp_id'  		 => $this->input->post('cmp_id'),		
			'cp_name' => $this->input->post("cp_name"),
			'cp_mobile' => $this->input->post("cp_mobile"),
			'cp_email' => $this->input->post("cp_email"),
			'sales_person'=>$this->input->post('user_id'),	
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d H:i:s')
			);
			$this->db->insert('amc_quotation_master', $data);
			$insert_id = $this->db->insert_id();
			
		// 	if(!empty($_FILES["qo_file"]["name"])){

		// 	$allowedExts = array("jpeg","jpg","png","doc","pdf");
		// 	$data1['file_name']=$_FILES["qo_file"]["name"];
		// 	$temp = explode(".", $_FILES["qo_file"]["name"]);
		// 	$extension = end($temp);
		// 	$other_file = '';
		// 	if (($_FILES["qo_file"]["size"] < 15728640) && in_array($extension, $allowedExts))
		// 	{
		// 		if ($_FILES["qo_file"]["error"] > 0)
		// 		{
		// 		$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		// 		}
		// 		else
		// 		{
		// 			$timestamp1=time();
		// 			$file_tmp = $_FILES["qo_file"]["tmp_name"];
		// 			//$other_file = $timestamp1."_".$_FILES['po_file']['name'];	
		// 			$other_file = $timestamp1."_QOfile.".$extension;			
		// 			move_uploaded_file($file_tmp,'public/uploded_documents/'.$other_file);
		// 			 $data = array(
		// 			'doc_master_id' => $insert_id,
		// 			'doc_type' => "Quote File",
		// 			'doc_path' =>  $other_file,
		// 	  );
		// 	  $this->db->insert('amc_documents', $data);
		// 		}
				
		// 	}
		// }
				
			$query=$this->db->query("update amc_enquiry_master set order_status=1 where amc_enq_id=$enq_id");
			
			if($insert_id)
			{	
				
					for ($i = 0; $i < count($_POST['prod_id']); $i++)
					{		
					$data1 = array(
						'quote_master_id' => $insert_id,
						'product_id' => $_POST['prod_id'][$i],
					// 'desc'  	=> $_POST['desc'][$i],
						'brand' 	=> $_POST['brand'][$i],
						// 'model' 	=> $_POST['model'][$i],
						//'capacity' 	=> $_POST['capacity'][$i],
						'quantity'   => $_POST['qty'][$i],	
						//'balance_qty'=> $_POST['qty'][$i],	
						'price'      => $_POST['price'][$i],
						//'dis_per'    => $_POST['dis_per'][$i],
						//'dis_val'    => $_POST['dis_val'][$i],
						'total'  	 => $_POST['total'][$i],
					);
					
					$this->db->insert('amc_quotation_transaction', $data1);	
					
					}

					
					
				$data3 = array(
				'enq_id' => $enq_id,
				'status' => "Quotation generated $code",
				'status_date' =>  date('Y-m-d H:i:s'),
				);
				$this->db->insert('sales_order_status', $data3);
				
				$this->load->model('Users_model');
				$data['user_records']=$this->Users_model->get_active_user_list();
		
				$user_se_id=$this->session->userdata('user_id');
				$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
				$ci = get_instance();
				$ci->load->helper('log');
				$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_quotation_master','quote_id',$insert_id);
				/* notification */ 
				foreach($data['user_records'] as $r)
				{
					$notice=add_notification($insert_id,$r->user_id,"AMC Quotation generated $code","amc/edit_quotation/$insert_id/1/0");
				}
				/* end notification */
			}
		
		}
		
		return $insert_id;
	}

	function add_direct_enquiry_from_quot($data){
		
		$data['title']='Add New Enquiry(AMC)';
		$prifix='ADL/ENQ/';
		$num = $this->Setup_model->get_next_code($prifix,'amc_enq_code','amc_enquiry_master',9)+1;
		$digit=sprintf("%1$04d",$num);
		$enquiry_code =$prifix.$digit;

        $cust_id = $this->input->post('customer_id');
        if (!empty($this->input->post('inv_no')) ) 
        {
            $inv_no = $this->input->post('inv_no');
        }  
        else{
            $inv_no = '';
        }
		if($cust_id=='new')
		{
			$prifix1='CM';
			$num1 = $this->Setup_model->get_next_code($prifix1,'cust_code','customer_master',3)+1;
			$digit1=sprintf("%1$04d",$num1);
			$Code1 =$prifix1.$digit1;

			$data1 = array(
			'cust_code' => $Code1,
			'cust_name' =>$this->input->post('customer_name'),
			'contact_no'  => $this->input->post('cust_mobile'),
			'email_id' => $this->input->post('cust_email'),
			'created_by'  => $this->session->userdata('user_id'),
			'created_date' =>  date('Y-m-d H:i:s'),
			);
			$this->db->insert('customer_master', $data1);
			//echo $this->db->last_query();exit;
			$customer_id = $this->db->insert_id();
		}
		else
		{
			$customer_id = $cust_id;
		}
		$result['customer_id'] = $customer_id;
		$data = array(
            'amc_enq_code'  => $enquiry_code,
            'enq_date'      => date('Y-m-d',strtotime($this->input->post('qdate'))),
            'revision_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
            'cust_id'       => $customer_id,
            'enq_type'      => $this->input->post('enquiry_type'),
            //'client_ref'    => $this->input->post('client_ref'),
            //'remark'        => $this->input->post('remark'),
            // 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_date'))),
            // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_date')))  ,
            'created_by'    => $this->session->userdata('user_id'),
            'invoice_no'    => $inv_no,
            'sales_person'  => $this->session->userdata('user_id'),
            'created_date'  => date('Y-m-d H:i:s'),
			'project_name'  => $this->input->post('project_name')
		);
        
		$this->db->insert('amc_enquiry_master', $data);
		$insert_id = $this->db->insert_id();
        $result['enquiry_id'] = $insert_id;

		$approved=0;
		if($insert_id)
		{     
            $approved=1;
            for ($i = 0; $i < count($_POST['prod_id']); $i++)
            {	    
                try{
                
                $data = array(
                'enquiry_id' => $insert_id,
                'product_id' => $_POST['prod_id'][$i],
                // 'desc' => $_POST['desc'][$i],
				'brand' => $_POST['brand'][$i],
				// 'model' => $_POST['model'][$i],
				//'capacity' => $_POST['capacity'][$i],
                'quantity'  => $_POST['qty'][$i],
                'approved'  => $approved,
                );
                $this->db->insert('amc_enquiry_transaction', $data);
               
                }
                catch(Exception $e){
                    return 'duplicate';
                }
            }
           
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_enquiry_master','amc_enq_id',$insert_id);
			// /* notification */ 
			// foreach($data['user_records'] as $r)
   			// {
			// 	$notice=add_notification($insert_id,$r->user_id,"New $etype Enquiry Received $enquiry_code","sales/edit_order/$insert_id/0");
			// }
			 /* end notification */
			return $result;
		 }
		}

		public function update_direct_quotation_data(){

			$enq_id = $this->input->post('enq_id');
			$enq_type = $this->input->post('enq_type');
			$code = $this->input->post('qcode');
			$cp_select=$this->input->post('cp_select');
			$qid = $this->input->post('qid');
			//echo '<pre>';print_r($this->input->post());exit;
			$data = array(
			'quotation_code' => $code,
			'quotation_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
			'revision_date'=> date('Y-m-d',strtotime($this->input->post('qdate'))),
			'enq_master_id' => $enq_id,
			'customer_id' => $this->input->post('customer_id'),
			'sub_total' => $this->input->post('sub_total'),
			'vat_amt' => $this->input->post('vat_amt'),
			'vat_percent' => $this->input->post('vat_percent'),
			'discount_percent' =>$this->input->post('discount'),
			'discount' => $this->input->post('discount_amt'),
			'currency_id' => $this->input->post('cid'),
			'currency_rate' => $this->input->post('crate'),		
			'grand_total' => $this->input->post('grand_total'),
			'payment_term' => $this->input->post('term1'),
			'exclusion_terms' => $this->input->post('exclusion_terms'),
			'scope_work' => $this->input->post('scope_work'),
			'ppm_details' => $this->input->post('ppm_details'),
			'comp_id'  => $this->input->post('cmp_id)'),
			'quot_print_type' => $this->input->post('quot_print_type'),
			// 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_date'))),
			// 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_date')))  ,
			'validity' => $this->input->post('validity'),
			'scope_work' =>$this->input->post('scope_work'),
			'billing_addr' => $this->input->post('billing_addr1'),
			'billing_city' => $this->input->post('billing_city'),
			'billing_state' => $this->input->post('billing_state'),
			'billing_pincode' => $this->input->post('billing_po'),
			'billing_country' => $this->input->post('billing_country'),
			'service_scheme' => $this->input->post('service_scheme'),	
			'bank_id' =>  $this->input->post('bank'),
			
			'cp_name' => $this->input->post("cp_name$cp_select"),
			'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
			'cp_email' => $this->input->post("cp_email$cp_select"),
			'sales_person'=>$this->input->post('user_id'),	
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d H:i:s')
			);
			

			$this->db->where('quote_id',$qid);
			$insert_id = $this->db->update('amc_quotation_master', $data);
			
			$this->db->query("delete from amc_quotation_transaction where quote_master_id=$qid"); 
			$this->db->query("delete from amc_workscope_quot where quote_master_id=$qid"); 
			
			
			if($insert_id)
			{	
				
					for ($i = 0; $i < count($_POST['product_id']); $i++)
					{		
					$data1 = array(
						'quote_master_id' => $qid ,
						'product_id' => $_POST['product_id'][$i],                   
						'brand' => $_POST['brand'][$i],
						'model' => $_POST['model'][$i],
						'quantity'   => $_POST['qty'][$i],	
						'price'      => $_POST['price'][$i],
						'total'  	 => $_POST['total'][$i],
					);
					
					$this->db->insert('amc_quotation_transaction', $data1);	
					
					}

					
					
				
			}
			return $insert_id;
		}
		function get_quote_doc($id){
			$query = $this->db->query("select doc_path from amc_documents where doc_master_id=$id");
			return $query->result();
		}
}
?>