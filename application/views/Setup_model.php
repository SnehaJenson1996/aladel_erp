<?php
	class Setup_model extends CI_Model {
	
	function get_next_code($prifix,$column,$table,$sublen)
  	{
	    $query=$this->db->query("select max(substr($column,$sublen))as count from $table where $column like '%$prifix%'");
	    return $query->row('count');
  	}
	//////////////// users start ///////////////
	function get_company_master_list() {
	    $query = $this->db->query("select * from company_master cm inner join company_bank_details cb on cm.company_id=cb.company_id ");
	    return $query->result();
        }
        function get_company_bank_list() {
	    $query = $this->db->query("select * from company_bank_details ");
	    return $query->result();
        }
        function get_company_stamp_list() {
	    $query = $this->db->query("select * from company_stamp_image ");
	    return $query->result();
        }

	public function ensure_digital_signatures_table() {
		$sql = "CREATE TABLE IF NOT EXISTS `company_digital_signatures` (
			`sig_id` INT AUTO_INCREMENT PRIMARY KEY,
			`company_id` INT DEFAULT 1,
			`person_name` VARCHAR(255) NOT NULL,
			`designation` VARCHAR(255) NOT NULL,
			`signature_image` LONGTEXT NOT NULL,
			`show_in_warranty` TINYINT(1) DEFAULT 0,
			`show_in_quotation` TINYINT(1) DEFAULT 0,
			`show_in_invoice` TINYINT(1) DEFAULT 0,
			`created_date` DATETIME DEFAULT CURRENT_TIMESTAMP
		) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
		$this->db->query($sql);
	}

	function get_company_digital_signatures() {
		$this->ensure_digital_signatures_table();
		$query = $this->db->query("select * from company_digital_signatures order by sig_id asc");
		return $query->result();
	}

	function get_company_digital_signatures_by_type($doc_type) {
		$this->ensure_digital_signatures_table();
		$column = 'show_in_warranty';
		if ($doc_type === 'quotation') {
			$column = 'show_in_quotation';
		} else if ($doc_type === 'invoice') {
			$column = 'show_in_invoice';
		}

		$this->db->from('company_digital_signatures');
		$this->db->order_by('sig_id', 'asc');

		$has_column = $this->db->query("SHOW COLUMNS FROM company_digital_signatures LIKE '$column'")->num_rows() > 0;
		if ($has_column) {
			$this->db->where($column, 1);
		}

		$query = $this->db->get();
		$result = $query->result();

		if (empty($result)) {
			$this->db->from('company_digital_signatures');
			$this->db->order_by('sig_id', 'asc');
			$result = $this->db->get()->result();
		}

		return $result;
	}
        
  	function update_company_record_by_id()
  	{
  		$id=1;
		$data = array(
		'company_name' => $this->input->post('company_name'),
		'company_address' => $this->input->post('company_address'),
		'company_city' => $this->input->post('company_city'),
		'company_state' => 'Maharashtra',
		'company_pincode' => $this->input->post('company_pincode'),
		'company_country' => $this->input->post('company_country'),
		'company_email_id' => $this->input->post('company_email_id'),
		'company_telephone' => $this->input->post('company_telephone'),
		'company_TRN' => $this->input->post('company_trn'),		
		'company_website' => $this->input->post('website'),	
		);
		$this->db->where('company_id',$id);
		$this->db->update('company_master', $data);
		
		if(isset($_POST['bname']))
		{
			for ($i = 0; $i < count($_POST['bname']); $i++)
			{
			     if($_POST['bname'][$i]!='')
			     {
			      $data = array(
				'company_id' =>1,
				'bank_name' => $_POST['bname'][$i],
				'bank_account' => $_POST['bacc'][$i],
				'bank_branch' => $_POST['bbranch'][$i],
				'bank_iban' => $_POST['biban'][$i],
				'bank_swift' => $_POST['bswift'][$i],
			      );
			      $this->db->insert('company_bank_details', $data);
			      }
			}
	        }
	        
	        if(isset($_POST['bname_old']))
		{
	        for ($i = 0; $i < count($_POST['bname_old']); $i++)
	        {
		      $trans_id= $_POST['trans_id'][$i];
		      $data = array(
			'company_id' =>1,
			'bank_name' => $_POST['bname_old'][$i],
			'bank_account' => $_POST['bacc_old'][$i],
			'bank_branch' => $_POST['bbranch_old'][$i],
			'bank_iban' => $_POST['biban_old'][$i],
			'bank_swift' => $_POST['bswift_old'][$i],
		      );
			$this->db->where('bid',$trans_id);
			$res = $this->db->update('company_bank_details', $data);
	        }
	        }
		
		if(isset($_POST['image_name']))
		{
			for ($i = 0; $i < count($_POST['image_name']); $i++)
			{
			     if($_POST['image_name'][$i]!='')
			     {
			     	$stamp_image = base64_encode(file_get_contents($_FILES['stamp_image']['tmp_name'][$i]));
			      $data = array(
				'company_id' =>1,
				'stamp_name' => $_POST['image_name'][$i],
				'stamp_image' => $stamp_image,
			      );
			      $this->db->insert('company_stamp_image', $data);
			      }
			}
	        }
	        
		$this->ensure_digital_signatures_table();

		// Handle Existing Digital Signatures Update
		if(isset($_POST['sig_id']))
		{
			for ($i = 0; $i < count($_POST['sig_id']); $i++)
			{
				$sig_id = $_POST['sig_id'][$i];
				$data = array(
					'person_name' => $_POST['sig_person_name_old'][$i],
					'designation' => $_POST['sig_designation_old'][$i],
					'show_in_warranty' => isset($_POST['sig_show_warranty_old'][$sig_id]) ? 1 : 0,
					'show_in_quotation' => isset($_POST['sig_show_quotation_old'][$sig_id]) ? 1 : 0,
					'show_in_invoice' => isset($_POST['sig_show_invoice_old'][$sig_id]) ? 1 : 0,
				);

				if(isset($_FILES['sig_image_old']['tmp_name'][$i]) && $_FILES['sig_image_old']['tmp_name'][$i] != '')
				{
					$sig_img = base64_encode(file_get_contents($_FILES['sig_image_old']['tmp_name'][$i]));
					$data['signature_image'] = $sig_img;
				}

				$this->db->where('sig_id', $sig_id);
				$this->db->update('company_digital_signatures', $data);
			}
		}

		// Handle New Digital Signatures Insert
		if(isset($_POST['sig_person_name']))
		{
			for ($i = 0; $i < count($_POST['sig_person_name']); $i++)
			{
				if($_POST['sig_person_name'][$i] != '')
				{
					$sig_img = '';
					if(isset($_FILES['sig_image']['tmp_name'][$i]) && $_FILES['sig_image']['tmp_name'][$i] != '')
					{
						$sig_img = base64_encode(file_get_contents($_FILES['sig_image']['tmp_name'][$i]));
					}

					$data = array(
						'company_id' => 1,
						'person_name' => $_POST['sig_person_name'][$i],
						'designation' => $_POST['sig_designation'][$i],
						'signature_image' => $sig_img,
						'show_in_warranty' => isset($_POST['sig_show_warranty'][$i]) ? 1 : 0,
						'show_in_quotation' => isset($_POST['sig_show_quotation'][$i]) ? 1 : 0,
						'show_in_invoice' => isset($_POST['sig_show_invoice'][$i]) ? 1 : 0,
						'created_date' => date('Y-m-d H:i:s')
					);
					$this->db->insert('company_digital_signatures', $data);
				}
			}
		}
	                
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'company_master','company_id',$id);
		return $id;
	}
	/////////////////  Tax/ Vat start  ///////////////////
	function add_tax_data()
	{
		$data = array(
		'vat_percent'  => $this->input->post('vat_percent'),
		'applicable_date'  => date('Y-m-d',strtotime($this->input->post('applicable_date'))),
		'created_by'  =>$this->session->userdata('user_id'),
		);
		$this->db->insert('vat_master', $data);
		$insert_id = $this->db->insert_id();
		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'vat_master','vat_id',$insert_id);

		}
		return $insert_id;
	}

	function update_tax_data($id)
	{
		$data = array(
		'vat_percent'  => $this->input->post('vat_percent'),
		'applicable_date' => date('Y-m-d',strtotime($this->input->post('applicable_date'))),
		);
		$this->db->where('vat_id',$id);
		$this->db->update('vat_master', $data);
		if($id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,21,$page_name[1],'vat_master','vat_id',$id);
		}
		return $id;
	}

	function get_tax_by_id($id)
	{
		$query=$this->db->query("select * from vat_master where vat_id='$id'");
		return $query->result();
	}

	function get_tax_list()
	{
		$query=$this->db->query("select * from vat_master order by applicable_date desc ");
		return $query->result();
	}

	function get_vat_for_calculation()
	{
		$query=$this->db->query("select vat_percent from vat_master order by applicable_date desc limit 1");
		return $query->row('vat_percent');
	}
	/////////////////  packing_type start  ///////////////////
	function add_packing_type()
	{
		$data = array(
		'ptype'  => $this->input->post('ptype'),
		//'quantity'  => $this->input->post('qty'),
		'created_by'  =>$this->session->userdata('user_id'),
		);
		$this->db->insert('packing_type', $data);
		$insert_id = $this->db->insert_id();
		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'packing_type','sno',$insert_id);

		}
		return $insert_id;
	}

	function update_packing_type_data($id)
	{
		$data = array(
		'ptype'  => $this->input->post('ptype'),
		//'quantity'  => $this->input->post('qty'),
		);
		$this->db->where('sno',$id);
		$this->db->update('packing_type', $data);
		if($id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,21,$page_name[1],'packing_type','sno',$id);
		}
		return $id;
	}

	function get_packing_type_by_id($id)
	{
		$query=$this->db->query("select * from packing_type where sno='$id'");
		return $query->result();
	}

	function get_packing_type_list()
	{
		$query=$this->db->query("select * from packing_type order by ptype ");
		return $query->result();
	}
	/////////////// currency_list /////////////////
	function add_currency_data() {
		$data = array(
		'currency' => $this->input->post('currency'),
		'currabrev' => $this->input->post('currabrev'),
		'country' => $this->input->post('country'),
		'rate' => $this->input->post('rate'),
		'remark' => $this->input->post('remark'),
		'created_by' => $this->session->userdata('user_id'),
		);
		$this->db->insert('currency_master', $data);
		$insert_id = $this->db->insert_id();

		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'currency_master','id',$insert_id);
		}
		return $insert_id;
	}

	function update_currency_data() 
	{
		$id = $this->input->post('id');

		if($this->input->post('status') == 1)
		{
		$inactive_date = date('Y-m-d', strtotime($this->input->post('inactive_date')));
		}
		else {
		$inactive_date ="";
		}

		$data = array(
		'currency' => $this->input->post('currency'),
		'currabrev' => $this->input->post('currabrev'),
		'country' => $this->input->post('country'),
		'rate' => $this->input->post('rate'),
		'remark' => $this->input->post('remark'),
		'status' => $this->input->post('status'),
		'inactive_date' => $inactive_date
		);
		$this->db->where('id',$id);
		$this->db->update('currency_master', $data);
		if($id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,2,$page_name[1],'currency_master','id',$id);
		return true;
		}
		else
		{
		return false;
		}
	}
	function get_currency_list() {
		$query = $this->db->query("select * from currency_master order by country");
		return $query->result();
	}

	function get_currency_by_id($id) {
		$query = $this->db->query("select * from currency_master where id = '$id'");
		return $query->result();
	}
	//////////////////////// department /////////////
	function add_department_data() 
	{
		$data = array(
		'dept_name' => $this->input->post('dept_name'),
		'remark' => $this->input->post('remark'),
		'created_by' => $this->session->userdata('user_id')
		);
		$this->db->insert('department_master', $data);
		$insert_id = $this->db->insert_id();

		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'department_master','dept_id',$insert_id);
		}
		return $insert_id;
	}
	function update_department_data($dept_id) 
	{
		$data = array(
		'dept_name' => $this->input->post('dept_name'),
		'remark' => $this->input->post('remark'),
		'status' => $this->input->post('status'),
		);
		$this->db->where('dept_id',$dept_id);
		$res = $this->db->update('department_master', $data);

		if($res)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,2,$page_name[1],'department_master','dept_id',$dept_id);
		return true;
		}
		else
		{
		return false;
		}
	}
	function get_department_list()
	{
		$query=$this->db->query("select * from department_master order by dept_name");
		return $query->result();
	}

	function get_active_department_list()
	{
		$query=$this->db->query("select * from department_master where status=0 order by dept_name");
		return $query->result();
	}

	function get_department_record_by_id($dept_id)
	{
		$query=$this->db->query("select * from department_master where dept_id='$dept_id' ");
		return $query->result();
	}
	
	//////////////// users start ///////////////

	function get_active_employee_list()
	{
		$query=$this->db->query("select * from users where active=0 order by user_name");
		return $query->result();
	}
	//////////////// Employee start ///////////////
	function add_employee_data()
	{   
		$data = array(      
		'user_name'  => $this->input->post('first_name'),
		'email_id'  => $this->input->post('company_email'),
		'password'  => $this->input->post('password'),
		'mobile_no' => $this->input->post('mobile1'),
		'group_id' => $this->input->post('department'),
		'area_id' => implode(',',$this->input->post('area_id')),
		'created_date' => date('Y-m-d'),           
		);
		$this->db->insert('users', $data);
		$insert_id = $this->db->insert_id();

		if($this->input->post('department')==2)
		{      
			$x= array(
			'address'  => $this->input->post('address'),
			'aadhar_no'  => $this->input->post('aadhar_no'),
			'pan_no'  => $this->input->post('pan_no'),
			'activation_date'  => date('Y-m-d',strtotime($this->input->post('rdate'))),
			'expiry_date'  => date('Y-m-d',strtotime($this->input->post('exdate')))
			);
			$this->db->where('user_id',$insert_id);
			$this->db->update('users', $x);
			
			$grp_no=7; 
			    $data1 = array(
				'account_name' => $this->input->post('first_name').' - '.$insert_id,
				'group_no' => $grp_no,
				'customer_id' => $insert_id,
				'opening_bal_type' => 'Dr',
			    );
			    $this->db->insert('general_ledger', $data1);
			    $ledger_id=$this->db->insert_id();
		}

		$allowedExts = array("jpeg","jpg","png","doc","pdf");
		$data['file_name']=$_FILES["file_upload"]["name"];
		$temp = explode(".", $_FILES["file_upload"]["name"]);
		$extension = end($temp);
		if (($_FILES["file_upload"]["size"] < 15728640) && in_array($extension, $allowedExts))
		{
		      if ($_FILES["file_upload"]["error"] > 0)
		      {
			$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
		      		//$ext = pathinfo($_FILES["file_upload"], PATHINFO_EXTENSION);
				$timestamp1=time();
				$image_name = $timestamp1."_".$_FILES['file_upload']['name'];			
				//move_uploaded_file($file_tmp,"/home/webadmin/gen/rise_shine/public/user_documents/".$image_name);
				move_uploaded_file($file_tmp,"https://app.risenshine.in/public/user_documents/".$image_name);
				
				$data = array(
					'user_id'  => $insert_id,
					'file_name'  => $image_name,
					'file_type'  => $extension,
					'uploaded_date'  => date('Y-m-d'),
				);
				$this->db->insert('user_document_upload', $data);
		      }
		}  



		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'users','user_id',$insert_id);
		}
		return $insert_id;
		}

		function update_employee_data($id)
		{

		$data = array(
		//'first_name'  => $this->input->post('first_name'),
		'mobile_no'  => $this->input->post('mobile1'),
		'area_id' => implode(',',$this->input->post('area_id')),
		);
		$this->db->where('user_id',$id);
		$this->db->update('users', $data);

		if($this->input->post('department_id')==2)
		{      
		      $x= array(
		      'address'  => $this->input->post('address'),
		      'aadhar_no'  => $this->input->post('aadhar_no'),
		      'pan_no'  => $this->input->post('pan_no'),
		      'activation_date'  => date('Y-m-d',strtotime($this->input->post('rdate'))),
		      'expiry_date'  => date('Y-m-d',strtotime($this->input->post('exdate')))
		      );
			$this->db->where('user_id',$id);
			$this->db->update('users', $x);
	}

	if(isset($_FILES["file_upload"]))
	{
		    $allowedExts = array("jpeg","jpg","png","doc","pdf");
		    $data['file_name']=$_FILES["file_upload"]["name"];
		    $temp = explode(".", $_FILES["file_upload"]["name"]);
		    $extension = end($temp);
		    if (($_FILES["file_upload"]["size"] < 15728640) && in_array($extension, $allowedExts))
		    {
			      if ($_FILES["file_upload"]["error"] > 0)
			      {
				$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
			      }
			      else
			      {
					$timestamp1=time();
			      		//$ext = pathinfo($_FILES["file_upload"], PATHINFO_EXTENSION);
					$image_name = $timestamp1."_".$_FILES['file_upload']['name'];			
					move_uploaded_file($file_tmp,"https://app.risenshine.in/public/user_documents/".$image_name);
								
					$data = array(
					      'user_id'  => $id,
					      'file_name'  => $image_name,
					      'file_type'  => $extension,
					      'uploaded_date'  => date('Y-m-d'),
					);
					$this->db->insert('user_document_upload', $data);
			      }
		    }  
	}
	if($id)
	{
	$user_se_id=$this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($user_se_id,2,$page_name[1],'users','user_id',$id);

	}
	return $id;
	}

	function get_employee_list()
	{
	// $query=$this->db->query("select * from employee_master");
	$query=$this->db->query("select one.*, two.group_name from (select * from users where user_id>0) as one left join ( select group_id ,group_name from group_master) as two on (one.group_id=two.group_id) order by one.user_name");
	return $query->result();
	}

	function get_employee_documents_by_id($id)
	{
	$query=$this->db->query("select * from user_document_upload where user_id=$id order by uploaded_date desc");
	return $query->result();
	}


	function get_employee_details_by_id($id)
	{
	$query=$this->db->query("select * from users where user_id='$id'");
	return $query->result();
	}
	////////////////// Access control ///////////////
	function get_menu_list()
	{
	$query= $this->db->query("select * from menu_access where menu_sid=0 and active=0");
	return $query->result();
	}
	function get_all_menu_list()
	{
	$query= $this->db->query("select * from menu_access where active=0");
	return $query->result();
	}
	function add_access_control()
	{
	$uid=$this->input->post('user_id');
	$query= $this->db->query("delete from user_access where user_id='$uid' and resource_type='M'");
	$query= $this->db->query("delete from page_access where user_id='$uid'");

	if(isset($_POST['check']))
	{
	    for ($i = 0; $i < count($_POST['check']); $i++)
	    {
	      $access_id=$_POST['check'][$i];

	      $data = array(
		'user_id' => $uid,
		'access_id'   => $access_id,
		'resource_type'   => 'M',

	      );
	      $this->db->insert('user_access', $data);
	    }
	    $insert_id = $this->db->insert_id() ;
	}
	if(isset($_POST['check_add']))
	{
	    for ($i = 0; $i < count($_POST['check_add']); $i++)
	    {
	      $access_id=$_POST['check_add'][$i];
	      $page_id= $this->get_page_id($access_id,'add');

	      $data = array(
		'user_id' => $uid,
		'menu_id'   => $access_id,
		'page_id'   => $page_id,
		'attribute'   => 'A',

	      );
	      $this->db->insert('page_access', $data);
	    }
	}
	if(isset($_POST['check_edit']))
	{
	    for ($i = 0; $i < count($_POST['check_edit']); $i++)
	    {
	      $access_id=$_POST['check_edit'][$i];
	      $page_id= $this->get_page_id($access_id,'edit');

	      $data = array(
		'user_id' => $uid,
		'menu_id'   => $access_id,
		'page_id'   => $page_id,
		'attribute'   => 'E',

	      );
	      $this->db->insert('page_access', $data);
	    }
	}
	if(isset($_POST['check_delete']))
	{
	    for ($i = 0; $i < count($_POST['check_delete']); $i++)
	    {
	      $access_id=$_POST['check_delete'][$i];
	      $page_id= $this->get_page_id($access_id,'list');

	      $data = array(
		'user_id' => $uid,
		'menu_id'   => $access_id,
		'page_id'   => $page_id,
		'attribute'   => 'D',

	      );
	      $this->db->insert('page_access', $data);
	    }
	}
	/*for ($i = 0; $i < count($_POST['check_print']); $i++)
	{
	$access_id=$_POST['check_print'][$i];
	$page_id= $this->get_page_id($access_id,'list');

	$data = array(
	'user_id' => $uid,
	'menu_id'   => $access_id,
	'page_id'   => $page_id,
	'attribute'   => 'P',

	);
	$this->db->insert('page_access', $data);
	}*/
	if($insert_id)
	{
	$user_se_id=$this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($user_se_id,1,$page_name[1],'user_access','access_id',$insert_id);
	}
	return $uid;
	}
	function get_page_id($menu_id,$page_type)
	{
	$query= $this->db->query("select menu_url from menu_access where menu_id='$menu_id'");
	$menu_url=$query->row('menu_url');
	$query= $this->db->query("select page_name from breadcrumb where page_url='$menu_url'");
	$page_name=$query->row('page_name');
	if($page_name!=''){
	$query= $this->db->query("select page_id from breadcrumb where page_name='$page_name' and page_type='$page_type' ");
	$page_id=$query->row('page_id');
	return $page_id;
	}
	return 0;
	}

       ////////////// terms and condition /////////////////
       
	
	function get_terms_details()
	{
		$query=$this->db->query("select * from terms_details group by term_name");
		return $query->result();
	}
	function get_terms_details_by_id($id)
	{
		$query=$this->db->query("select * from terms_details where term_name='$id'");
		return $query->result();
	}
	function get_terms_all_details()
	{
		$query=$this->db->query("select * from terms_details");
		return $query->result();
	}
	
	function add_terms_details()
	{
		
		$term = $this->input->post('term');
		$details = $this->input->post('details1');

		$exists = $this->db->get_where('terms_details', ['term_name'=>$term])->row();

		if($exists)
		{
			$this->db->where('term_name',$term);
			$this->db->update('terms_details',[
				'notes'=>$details
			]);
			$tid= $exists->tid;
		}
		else
		{
			$this->db->insert('terms_details',[
				'term_name'=>$term,
				'notes'=>$details
			]);
		}
		// $this->db->insert('terms_details', $data);
		// $insert_id = $this->db->insert_id();
			$tid = $this->db->insert_id();
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'terms_details','tid',$tid);
	}
	function update_terms_details($tid,$tname)
	{
		$query=$this->db->query("delete from terms_details where term_name='$tname'");
		
		for ($i = 0; $i < count($_POST['details']); $i++)
		{
		    	$data = array(
			'term_name'  => $tname,
			'notes'  => $_POST['details'][$i],
			);
			$this->db->insert('terms_details', $data);
			$insert_id = $this->db->insert_id();
		}
	  
			
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,2,$page_name[1],'terms_details','tid',$tid);
	}
	
	//////////////  unit start  ///////////////////

	  function add_units()
	  {
	    $data = array(
	      'unit_name'  => $this->input->post('uname'),
	      'unit_abbr'  => $this->input->post('uabbr'),
	      'unit_type'  => $this->input->post('utype'),
	      'conversion'  => $this->input->post('cf'),
	      //'base_unit'  => $this->input->post('bunit')
	    );
	    $this->db->insert('unit_master', $data);
	    if($insert_id)
	    {
	      $user_se_id=$this->session->userdata('user_id');
	      $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	      $ci = get_instance();
	      $ci->load->helper('log');
	      $log_msg=add_log_entry($user_se_id,1,$page_name[1],'unit_master','unit_id',$insert_id);

	    }
	    return $insert_id = $this->db->insert_id();
	  }

	  function update_units()
	  {
	    $unit_id=$this->input->post('uid');
	    $data = array(
	      //'unit_name'  => $this->input->post('uname'),
	      //'unit_abbr'  => $this->input->post('uabbr'),
	      'unit_type'  => $this->input->post('utype'),
	      'conversion'  => $this->input->post('cf'),
	      //'base_unit'  => $this->input->post('bunit')
	    );
	    $this->db->where('unit_id',$unit_id);
	    $this->db->update('unit_master', $data);
	    if($id)
	    {
	      $user_se_id=$this->session->userdata('user_id');
	      $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	      $ci = get_instance();
	      $ci->load->helper('log');
	      $log_msg=add_log_entry($user_se_id,2,$page_name[1],'unit_master','unit_id',$id);

	    }
	    return $unit_id;
	  }

	  function get_unit_list()
	  {
	    $query=$this->db->query("select * from unit_master order by unit_name");
	    return $query->result();
	  }

	  function get_active_unit_list()
	  {
	    $query=$this->db->query("select * from unit_master where status=0 order by unit_name");
	    return $query->result();
	  }
	  function get_units_by_id($id)
	  {
	    $query=$this->db->query("select * from unit_master where unit_id='$id' order by unit_name");
	    return $query->result();
	  }
  
  	//////////////  Warehouse start  ///////////////////

  function add_warehouse_master_data()
  {
    $data = array(
      'warehouse_name'  => $this->input->post('warehouse_name'),
      'person_incharge'  => $this->input->post('person_incharge'),
      'contact_no'  => $this->input->post('contact_no'),
      'address'  => $this->input->post('address'),
      'city'  => $this->input->post('city'),
      'pincode'  => $this->input->post('pincode'),
      //'created_by' => $this->session->userdata('user_id'),
      //'created_date' =>  date('Y-m-d H:i:s'),
    );

    $this->db->insert('warehouse_master', $data);
    $insert_id = $this->db->insert_id();
    if($insert_id)
    {
      $user_se_id=$this->session->userdata('user_id');
      $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg=add_log_entry($user_se_id,1,$page_name[1],'warehouse_master','warehouse_id',$insert_id);

    }
    return $insert_id;
  }


  function update_warehouse_data($id)
  {
    $data = array(
      
      'warehouse_name'  => $this->input->post('warehouse_name'),
      'person_incharge'  => $this->input->post('person_incharge'),
      'contact_no'  => $this->input->post('contact_no'),
      'address'  => $this->input->post('address'),
      'city'  => $this->input->post('city'),
      'pincode'  => $this->input->post('pincode'),
    );
    $this->db->where('warehouse_id',$id);
    $this->db->update('warehouse_master', $data);
    if($id)
    {
      $user_se_id=$this->session->userdata('user_id');
      $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg=add_log_entry($user_se_id,2,$page_name[1],'warehouse_master','warehouse_id',$id);

    }
    return $id;

  }
  function get_warehouse_list()
  {
    //$query=$this->db->query("select * from warehouse_master order by warehouse_id");
    $query=$this->db->query("select one.*, two.* from ( select * from warehouse_master ) as one left join (select user_id, user_name from users) as two on (one.person_incharge=two.user_id);");
    return $query->result();
  }

  function get_warehouse_by_id($id)
  {
    $query=$this->db->query("select * from warehouse_master where warehouse_id='$id' order by warehouse_id");
    //$query=$this->db->query("select w.*, e.employee_id, employee_code, first_name, last_name from warehouse_master w, employee_master e where e.employee_id=w.person_incharge and warehouse_id='$id' order by warehouse_id ");
    return $query->result();
  }
  function add_agreement_data(){
	 $terms_and_conditions = ["Routine checkup, preventive maintenance and monitoring the normal function of the chiller units",
	 "Checking the MCB, contactor, Amperes Volts and clean the contactor as and when required for the normal working condition of the chiller.",
	 "Checking the refrigeration system/ pressure of LP, HP and oil Pressure and its normal level.",
	 "Checking the compressor for its normal working conditions and check any Vibration/ abnormal noise will be rectified.",
	 "Check for any refrigerant and oil leaks on compressor and on refrigerant pipe.",
	 "Checking the condenser fan motor bearings and its normal condition, if found any abnormal noise/ vibration will be rectified.",
	 "Replacement of Drier core for removal of moisture and acid from the refrigeration system.",
	 "Lubrication /greasing for the moveable parts/ bearings for smooth operation of the equipments.",
	 "Cleaning of condenser coils and monitoring of water temperature.",
	 "To carry out periodical checkups of all the operating valves in order to keep in normal operation.",
	 "Checking all the automatic temperature control and ensure it normal function.",
	 "Check electrical connections for condition and security. (Tighten if it is loose)",
	 "Clean all accessories.",
	 "Reporting and logging of all contract activities, especially major repairs…etc.",
	 "Four servicing will be carried out in a year. (Two major and two minor).",
	 "Maintain the chiller units and its associated equipments in order to keep in normal working condition.",
	 "24 Hrs. Mobile service will be available for emergency.",
	 "Replacement of the required minor spare parts and consumables.  We assure you that we have a fully comprehensive stock of universal A/C equipment’s spare parts, which enables us to deal with each and every requirement."
	 
	 ];
	
	//$category = $this->input->post('agr_name');
	// $terms_and_conditions = $this->input->post('agr_details');
	//echo $terms_and_conditions;exit;
	// Insert each term and condition into the database
	foreach ($terms_and_conditions as $term) {
		$this->db->insert('amc_work_scope_master', ['category'=>"CHILLER - SERVICE SCHEME PLAN",'scope_of_work' => $term]);
	}
	
	echo "Terms and conditions inserted successfully!";
	
  }
  function edit_agreement_data()
	{
		$data['title']='Agreement Master';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_currency_by_id($id);

		$data['main_content']='setup/currency_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_agreement_data()
	{
		$data['title']='Currency';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_currency_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_currency_list');
	}

	/////////////// enquiry start /////////////////
	function add_enquirytype_data() {
		$data = array(
		'enquiry_name' => $this->input->post('enquiry_name'),
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d')
		);
		$this->db->insert('enquiry_type', $data);
		$insert_id = $this->db->insert_id();

		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'enquiry_type','id',$insert_id);
		}
		return $insert_id;
	}

	function update_enquirytype_data() 
	{
		$id = $this->input->post('id');

		$data = array(
		'enquiry_name' => $this->input->post('enquiry_type'),
		'status' => $this->input->post('status'),
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d')
		);
		$this->db->where('id',$id);
		$this->db->update('enquiry_type', $data);
		if($id)
		{
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,2,$page_name[1],'enquiry_type','id',$id);
			return true;
		}
		else
		{
		return false;
		}
	}
	function get_enquirytype_list() {
		$query = $this->db->query("select * from enquiry_type order by enquiry_name");
		return $query->result();
	}

	function get_enquirytype_by_id($id) {
		$query = $this->db->query("select * from enquiry_type where id = '$id'");
		return $query->result();
	}

	function get_active_enquirytype_list() {
		$query = $this->db->query("select * from enquiry_type where status = '0' order by enquiry_name");
		return $query->result();
	}
	//////////////////////// enquiry end /////////////
		/////////////// payment terms start /////////////////
	function add_payment_terms_data() {
		$data = array(
		'payment_term' => $this->input->post('payment_term'),
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d')
		);
		$this->db->insert('payment_terms', $data);
		$insert_id = $this->db->insert_id();

		if($insert_id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'payment_terms	','id',$insert_id);
		}
		return $insert_id;
	}

	function update_payment_terms_data() 
	{
		$id = $this->input->post('id');

		$data = array(
		'payment_term' => $this->input->post('payment_term'),
		'status' => $this->input->post('status'),
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d')
		);
		$this->db->where('id',$id);
		$this->db->update('payment_terms', $data);
		if($id)
		{
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,2,$page_name[1],'payment_terms','id',$id);
			return true;
		}
		else
		{
		return false;
		}
	}
	function get_payment_terms_list() {
		$query = $this->db->query("select * from payment_terms order by payment_term");
		return $query->result();
	}

	function get_payment_terms_by_id($id) {
		$query = $this->db->query("select * from payment_terms where id = '$id'");
		return $query->result();
	}

	function get_active_payment_terms_list() {
		$query = $this->db->query("select * from payment_terms where status = '0' order by payment_term");
		return $query->result();
	}
	//////////////////////// payment terms end /////////////
			/////////////// subcategory start /////////////////
	// function add_subcategory_data() {
	// 	$data = array(
	// 	'subcategory_name' => $this->input->post('subcategory_name'),
	// 	'created_by' => $this->session->userdata('user_id'),
	// 	'created_date' => date('Y-m-d')
	// 	);
	// 	$this->db->insert('subcategory', $data);
	// 	$insert_id = $this->db->insert_id();

	// 	if($insert_id)
	// 	{
	// 	$user_se_id=$this->session->userdata('user_id');
	// 	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	// 	$ci = get_instance();
	// 	$ci->load->helper('log');
	// 	$log_msg=add_log_entry($user_se_id,1,$page_name[1],'payment_terms	','id',$insert_id);
	// 	}
	// 	return $insert_id;
	// }

	// function update_subcategory_data() 
	// {
	// 	$id = $this->input->post('id');

	// 	$data = array(
	// 	'subcategory_name' => $this->input->post('subcategory_name'),
	// 	'status' => $this->input->post('status'),
	// 	'created_by' => $this->session->userdata('user_id'),
	// 	'created_date' => date('Y-m-d')
	// 	);
	// 	$this->db->where('id',$id);
	// 	$this->db->update('subcategory', $data);
	// 	if($id)
	// 	{
	// 		$user_se_id=$this->session->userdata('user_id');
	// 		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	// 		$ci = get_instance();
	// 		$ci->load->helper('log');
	// 		$log_msg=add_log_entry($user_se_id,2,$page_name[1],'subcategory','id',$id);
	// 		return true;
	// 	}
	// 	else
	// 	{
	// 	return false;
	// 	}
	// }
	// function get_subcategory_list() {
	// 	$query = $this->db->query("select * from subcategory order by subcategory_name");
	// 	return $query->result();
	// }

	// function get_subcategory_by_id($id) {
	// 	$query = $this->db->query("select * from subcategory where id = '$id'");
	// 	return $query->result();
	// }

	function get_active_subcategory_list() {
		$query = $this->db->query("select * from subcategory where status = '0' order by subcategory_name");
		return $query->result();
	}

// 	function add_category_data() {
//     $data = array(
//         'category_name' => $this->input->post('category_name'),
//         'created_by'    => $this->session->userdata('user_id'),
//         'created_date'  => date('Y-m-d')
//     );
//     $this->db->insert('category', $data);
//     $insert_id = $this->db->insert_id();

//     if($insert_id)
//     {
//         $user_se_id = $this->session->userdata('user_id');
//         $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
//         $ci = get_instance();
//         $ci->load->helper('log');
//         $log_msg = add_log_entry($user_se_id,1,$page_name[1],'category','id',$insert_id);
//     }
//     return $insert_id;
// }

// function get_category_list() {
//     $this->db->order_by('category_name', 'ASC');
//     $query = $this->db->get('category');
//     return $query->result();
// }

// function add_subcategory_data() {
//     $data = array(
//         'subcategory_name' => $this->input->post('subcategory_name'),
//         'category_id'      => $this->input->post('category_id'),
//         'created_by'       => $this->session->userdata('user_id'),
//         'created_date'     => date('Y-m-d')
//     );
//     $this->db->insert('subcategory', $data);
//     $insert_id = $this->db->insert_id();

//     if($insert_id)
//     {
//         $user_se_id = $this->session->userdata('user_id');
//         $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
//         $ci = get_instance();
//         $ci->load->helper('log');
//         $log_msg = add_log_entry($user_se_id,1,$page_name[1],'subcategory','id',$insert_id);
//     }
//     return $insert_id;
// }

// function get_subcategory_list() {
//     $this->db->select('subcategory.*, category.category_name');
//     $this->db->from('subcategory');
//     $this->db->join('category', 'category.id = subcategory.category_id', 'left');
//     $this->db->order_by('subcategory.id', 'DESC');
//     $query = $this->db->get();
//     return $query->result();
// }

// function get_category_list() {
//     $this->db->order_by('category_name', 'ASC');
//     $query = $this->db->get('category');
//     return $query->result();
// }

// function get_category_by_id($id) {
//     $this->db->where('id', $id);
//     $query = $this->db->get('category');
//     return $query->result();
// }

// function update_category_data() {
//     $id = $this->input->post('id');
//     $data = array(
//         'category_name' => $this->input->post('category_name')
//     );
//     $this->db->where('id', $id);
//     return $this->db->update('category', $data);
// }

// function get_subcategory_by_id($id) {
//     $this->db->select('subcategory.*, category.category_name');
//     $this->db->from('subcategory');
//     $this->db->join('category', 'category.id = subcategory.category_id', 'left');
//     $this->db->where('subcategory.id', $id);
//     $query = $this->db->get();
//     return $query->result();
// }

// function update_subcategory_data() {
//     $id = $this->input->post('id');
//     $data = array(
//         'subcategory_name' => $this->input->post('subcategory_name'),
//         'category_id'      => $this->input->post('category_id')
//     );
//     $this->db->where('id', $id);
//     return $this->db->update('subcategory', $data);
// }

// function get_subcategory_by_category($category_id) {
//     $this->db->where('category_id', $category_id);
//     $this->db->order_by('subcategory_name', 'ASC');
//     $query = $this->db->get('subcategory');
//     return $query->result();
// }


// ===================== GET LISTS =====================

function get_enquiry_type_list() {
    $this->db->where('status', 0);           // only active types
    $this->db->order_by('enquiry_name', 'ASC');
    $query = $this->db->get('enquiry_type');
    return $query->result();
}

function get_category_list() {
    $this->db->select('category.*, enquiry_type.enquiry_name');
    $this->db->from('category');
    $this->db->join('enquiry_type', 'enquiry_type.id = category.enquiry_type_id', 'left');
    $this->db->order_by('category.category_name', 'ASC');
    $query = $this->db->get();
    return $query->result();
}

function get_subcategory_list() {
    $this->db->select('subcategory.*, category.category_name, category.enquiry_type_id, enquiry_type.enquiry_name');
    $this->db->from('subcategory');
    $this->db->join('category', 'category.id = subcategory.category_id', 'left');
    $this->db->join('enquiry_type', 'enquiry_type.id = category.enquiry_type_id', 'left');
    $this->db->order_by('subcategory.id', 'DESC');
    $query = $this->db->get();
    return $query->result();
}

function get_location_list() {
    $this->db->select('location.*, subcategory.subcategory_name, category.category_name, category.enquiry_type_id, enquiry_type.enquiry_name');
    $this->db->from('location');
    $this->db->join('subcategory', 'subcategory.id = location.subcategory_id', 'left');
    $this->db->join('category', 'category.id = subcategory.category_id', 'left');
    $this->db->join('enquiry_type', 'enquiry_type.id = category.enquiry_type_id', 'left');
    $this->db->order_by('location.id', 'DESC');
    $query = $this->db->get();
    return $query->result();
}


function get_location_by_subcategory($subcategory_id) {
    $this->db->where('subcategory_id', $subcategory_id);
    $this->db->order_by('location_name', 'ASC');
    $query = $this->db->get('location');
    return $query->result();
}
// ===================== CASCADING DROPDOWNS (AJAX) =====================

function get_category_by_enquiry_type($enquiry_type_id) {
    $this->db->where('enquiry_type_id', $enquiry_type_id);
    $this->db->order_by('category_name', 'ASC');
    $query = $this->db->get('category');
    return $query->result();
}

function get_subcategory_by_category($category_id) {
    $this->db->where('category_id', $category_id);
    $this->db->order_by('subcategory_name', 'ASC');
    $query = $this->db->get('subcategory');
    return $query->result();
}

// ===================== ADD: CATEGORY =====================

// function add_category_data() {
//     $data = array(
//         'enquiry_type_id' => $this->input->post('enquiry_type_id'),
//         'category_name'   => $this->input->post('category_name'),
//         'created_by'      => $this->session->userdata('user_id'),
//         'created_date'    => date('Y-m-d')
//     );
//     $this->db->insert('category', $data);
//     $insert_id = $this->db->insert_id();

//     if ($insert_id) {
//         $user_se_id = $this->session->userdata('user_id');
//         $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
//         $ci = get_instance();
//         $ci->load->helper('log');
//         add_log_entry($user_se_id, 1, $page_name[1], 'category', 'id', $insert_id);
//     }
//     return $insert_id;
// }

// // ===================== ADD: SUBCATEGORY (unchanged) =====================

// function add_subcategory_data() {
//     $data = array(
//         'subcategory_name' => $this->input->post('subcategory_name'),
//         'category_id'      => $this->input->post('category_id'),
//         'created_by'       => $this->session->userdata('user_id'),
//         'created_date'     => date('Y-m-d')
//     );
//     $this->db->insert('subcategory', $data);
//     $insert_id = $this->db->insert_id();

//     if ($insert_id) {
//         $user_se_id = $this->session->userdata('user_id');
//         $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
//         $ci = get_instance();
//         $ci->load->helper('log');
//         add_log_entry($user_se_id, 1, $page_name[1], 'subcategory', 'id', $insert_id);
//     }
//     return $insert_id;
// }

function add_category_subcategory_data() {
    $enquiry_type_id  = $this->input->post('enquiry_type_id');
    $category_input   = trim($this->input->post('category_id'));
    $subcategory_name = trim($this->input->post('subcategory_name'));
    $user_id           = $this->session->userdata('user_id');

    if ($enquiry_type_id == '' || $category_input == '' || $subcategory_name == '') {
        return false;
    }

    // Resolve category_id: existing selected ID is always numeric now
    // (the "+" modal already creates categories before this form is submitted)
    if (is_numeric($category_input)) {
        $category_id = $category_input;
    } else {
        return false;
    }

    if (!$category_id) {
        return false;
    }

    $sub_data = array(
        'subcategory_name' => $subcategory_name,
        'category_id'      => $category_id,
        'created_by'       => $user_id,
        'created_date'     => date('Y-m-d')
    );
    $this->db->insert('subcategory', $sub_data);
    $insert_id = $this->db->insert_id();

    if ($insert_id) {
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_id, 1, $page_name[1], 'subcategory', 'id', $insert_id);
    }

    return $insert_id;
}

function add_category_ajax() {
    $enquiry_type_id = $this->input->post('enquiry_type_id');
    $category_name   = trim($this->input->post('category_name'));
    $user_id         = $this->session->userdata('user_id');

    if ($enquiry_type_id == '' || $category_name == '') {
        return array('status' => 'error', 'message' => 'Enquiry type and category name are required.');
    }

    // Check for duplicate (case-insensitive) within the same enquiry type
    $this->db->where('enquiry_type_id', $enquiry_type_id);
    $this->db->where('LOWER(category_name)', strtolower($category_name));
    $existing = $this->db->get('category')->row();

    if ($existing) {
        return array('status' => 'exists', 'id' => $existing->id, 'category_name' => $existing->category_name);
    }

    $data = array(
        'enquiry_type_id' => $enquiry_type_id,
        'category_name'   => $category_name,
        'created_by'      => $user_id,
        'created_date'    => date('Y-m-d')
    );
    $this->db->insert('category', $data);
    $insert_id = $this->db->insert_id();

    if ($insert_id) {
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_id, 1, $page_name[1], 'category', 'id', $insert_id);

        return array('status' => 'success', 'id' => $insert_id, 'category_name' => $category_name);
    }

    return array('status' => 'error', 'message' => 'Failed to save category.');
}

// ===================== ADD: LOCATION =====================

function add_location_data() {
    $data = array(
        'subcategory_id' => $this->input->post('subcategory_id'),
        'location_name'  => $this->input->post('location_name'),
        'created_by'     => $this->session->userdata('user_id'),
        'created_date'   => date('Y-m-d')
    );
    $this->db->insert('location', $data);
    $insert_id = $this->db->insert_id();

    if ($insert_id) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 1, $page_name[1], 'location', 'id', $insert_id);
    }
    return $insert_id;
}

// ===================== GET SINGLE ROW (FOR EDIT) =====================

function get_category_by_id($id) {
    $this->db->where('id', $id);
    $query = $this->db->get('category');
    return $query->row();
}

function get_subcategory_by_id($id) {
    $this->db->where('id', $id);
    $query = $this->db->get('subcategory');
    return $query->row();
}

function get_location_by_id($id) {
    $this->db->where('id', $id);
    $query = $this->db->get('location');
    return $query->row();
}

// ===================== UPDATE =====================

function update_category_data($id) {
    $data = array(
        'enquiry_type_id' => $this->input->post('enquiry_type_id'),
        'category_name'   => $this->input->post('category_name'),
    );
    $this->db->where('id', $id);
    $updated = $this->db->update('category', $data);

    if ($updated) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 2, $page_name[1], 'category', 'id', $id);
    }
    return $updated;
}

function update_subcategory_data($id) {
    $data = array(
        'category_id'      => $this->input->post('category_id'),
        'subcategory_name' => $this->input->post('subcategory_name'),
    );
    $this->db->where('id', $id);
    $updated = $this->db->update('subcategory', $data);

    if ($updated) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 2, $page_name[1], 'subcategory', 'id', $id);
    }
    return $updated;
}

function update_location_data($id) {
    $data = array(
        'subcategory_id' => $this->input->post('subcategory_id'),
        'location_name'  => $this->input->post('location_name'),
    );
    $this->db->where('id', $id);
    $updated = $this->db->update('location', $data);

    if ($updated) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 2, $page_name[1], 'location', 'id', $id);
    }
    return $updated;
}

// ===================== DEPENDENCY CHECKS (BEFORE DELETE) =====================

function category_has_subcategories($category_id) {
    $this->db->where('category_id', $category_id);
    $query = $this->db->get('subcategory');
    return $query->num_rows() > 0;
}

function subcategory_has_locations($subcategory_id) {
    $this->db->where('subcategory_id', $subcategory_id);
    $query = $this->db->get('location');
    return $query->num_rows() > 0;
}

// ===================== DELETE =====================

function delete_category_data($id) {
    $this->db->where('id', $id);
    $deleted = $this->db->delete('category');

    if ($deleted) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 3, $page_name[1], 'category', 'id', $id);
    }
    return $deleted;
}

function delete_subcategory_data($id) {
    $this->db->where('id', $id);
    $deleted = $this->db->delete('subcategory');

    if ($deleted) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 3, $page_name[1], 'subcategory', 'id', $id);
    }
    return $deleted;
}

function delete_location_data($id) {
    $this->db->where('id', $id);
    $deleted = $this->db->delete('location');

    if ($deleted) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name  = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 3, $page_name[1], 'location', 'id', $id);
    }
    return $deleted;
}
	//////////////////////// payment terms end /////////////

}
?>
