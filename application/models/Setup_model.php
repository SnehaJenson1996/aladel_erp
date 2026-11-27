<?php
class Setup_model extends CI_Model {

    public function __construct()
    {
        
    }
	//function to get next serial number
	function get_next_code($prifix,$column,$table,$sublen)
  	{
		
	    $query=$this->db->query("select max(substr($column,$sublen,5))as count from $table where $column like '%$prifix%'");
	    return $query->row('count');
  	}
	//company details

	public function get_company_details(){
		$res = $this->db->select('*')->where('company_id',1)->get('company_master')->row_array();
		return $res;
	}

	public function get_company_bank_details(){
		$res = $this->db->select('*')->where('company_id',1)->get('company_bank_details')->result_array();
		return $res;
	}
	public function add_company_details_data()
{
    $data = array(
        'company_name'          => $this->input->post('company_name'),
        'company_address'       => $this->input->post('company_address'),
        'company_city'          => $this->input->post('company_city'),
        'company_state'         => $this->input->post('company_state'),
        'company_po'            => $this->input->post('company_po'),
        'company_country'       => $this->input->post('company_country'),
        'company_email_id'      => $this->input->post('company_email_id'),
        'company_telephone'     => $this->input->post('company_telephone'),
        'company_telephone_alt' => $this->input->post('company_telephone_alt'),
        'company_trn'           => $this->input->post('company_trn'),
        'company_website'       => $this->input->post('company_website'),
        'contact_person'        => $this->input->post('contact_person')
    );

    $this->db->where('company_id', 1);
    $this->db->update('company_master', $data);


    return true;
}
	//users
    public function add_user_data(){
        $data=array(
            'user_name'=>$_POST['user_name'],
            'user_login'=>$_POST['user_login'],
            'user_password'=>password_hash($_POST['user_password'], PASSWORD_DEFAULT),
            'gender'=>$_POST['gender'],
            'dob'=>$_POST['dob']
        );
        $res = $this->db->insert('users',$data);
        return $res;
    }

    function get_active_user_list()
    {
        $this->db->select('*');
        $this->db->from('users');
        $this->db->where('active',1);
        $query = $this->db->get()->result();
        return $query;      
    }

	public function get_all_user_list(){
		$this->db->select('*');
        $this->db->from('users');
        $query = $this->db->get()->result();
        return $query; 
	}

	public function get_user_by_id($user_id){
		$this->db->select('*');
        $this->db->from('users');
		$this->db->where('user_id',$user_id);
        $query = $this->db->get()->row_array();
        return $query;
	}

	public function edit_user_data(){
		$data=array(
			'user_name'=>$_POST['user_name'],
			'user_login'=>$_POST['user_login'],
			'gender'=>$_POST['gender'],
			'dob'=>$_POST['dob'],
		);
		$this->db->where('user_id',$_POST['user_id']);
		$res = $this->db->update('users',$data);
		return $res;
	}

	public  function check_user_login_duplicate(){
        $user_login = $this->input->post('user_login');
        $this->db->where('user_login', $user_login);
        $query = $this->db->get('users');

        if ($query->num_rows() > 0) {
            return 1;
        } else {
            return 0;
        }
}
	//menu
    function get_active_menu_list()
    {
        $this->db->select('*');
        $this->db->from('menu_access');
        $this->db->where('menu_sid',0);
        $this->db->where('active',1);
        $query = $this->db->get()->result();
        return $query;      
    }

    function user_access_data()
	{
		$insert_id = 0;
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
		// $query= $this->db->query("select menu_url from menu_access where menu_id='$menu_id'");
		// $menu_url=$query->row('menu_url');
		// $query= $this->db->query("select page_name from breadcrumb where page_url='$menu_url'");
		// $page_name=$query->row('page_name');
		// if($page_name!=''){
		// 	$query= $this->db->query("select page_id from breadcrumb where page_name='$page_name' and page_type='$page_type' ");
		// 	$page_id=$query->row('page_id');
		// 	return $page_id;
		// }
		return 0;
	}

	//customer

	public function get_all_customer_list(){
		$this->db->select('*');
        $this->db->from('customer_master');
        $query = $this->db->get()->result();
        return $query; 
	}

    public function add_customer_data(){
        $data=array(
            'customer_name'=>$_POST['customer_name'],
            'customer_code'=>$_POST['customer_code'],
            'customer_email'=>$_POST['customer_email'],
            'contact_number'=>$_POST['contact_number'],
            'customer_address'=>$_POST['customer_address']
        );
		
        $res = $this->db->insert('customer_master',$data);
		$customer_id = $this->db->insert_id();
		if($res){
			$num_of_contacts = $_POST['num_rows'];
			for($i = 0 ; $i <= $num_of_contacts ; $i++){
				$data = array(
					'customer_id' => $customer_id,
					'contact_name' => $_POST['contact_name'][$i],
					'contact_phone' => $_POST['contact_phone'][$i],
					'contact_email' => $_POST['contact_email'][$i],
				);
				$this->db->insert('customer_contact_details', $data);
			}
		}
        return $res;
    }

    function get_active_customer_list()
    {
        $this->db->select('*');
        $this->db->from('customer_master');
        $this->db->where('active',1);
        $query = $this->db->get()->result();
        return $query;      
    }


	function get_active_customer_contacts($customer_id)
    {
        $this->db->select('*');
        $this->db->from('customer_contact_details');
        $this->db->where('customer_id',$customer_id);
        $query = $this->db->get()->result();
        return $query;      
    }

	// public function edit_user_data(){
	// 	$data=array(
	// 		'user_name'=>$_POST['user_name'],
	// 		'user_login'=>$_POST['user_login'],
	// 		'gender'=>$_POST['gender'],
	// 		'dob'=>$_POST['dob'],
	// 	);
	// 	$this->db->where('user_id',$_POST['user_id']);
	// 	$res = $this->db->update('users',$data);
	// 	return $res;
	// }

	public function set_discount_limit(){
		$res = $this->db->set('setting_value',$_POST['discount_limit'])
		->where('setting_name','discount_limit')
		->update('other_settings');

		return $res;
	}

	public function get_discount_limit(){
		$res = $this->db->where('setting_name','discount_limit')->get('other_settings')->row_array();
		return $res;
	}
	//currency
	function get_active_currency_list()
    {
        $this->db->select('*');
        $this->db->from('currency_master');
        $this->db->where('active',1);
        $query = $this->db->get()->result();
        return $query;      
    }

	//supplier
	function get_active_supplier_list()
    {
        $this->db->select('*');
        $this->db->from('supplier_master');
        $query = $this->db->get()->result();
        return $query;
	}

	public function get_all_supplier_list(){
		$this->db->select('*');
        $this->db->from('supplier_master');
        $query = $this->db->get()->result();
        return $query; 
	}

    public function add_supplier_data(){
        $data=array(
            'supplier_name'=>$_POST['supplier_name'],
            'supplier_code'=>$_POST['supplier_code'],
            'supplier_email'=>$_POST['supplier_email'],
            'contact_number'=>$_POST['contact_number'],
            'billing_address'=>$_POST['supplier_address']
        );
		
        $res = $this->db->insert('supplier_master',$data);
		$supplier_id = $this->db->insert_id();
		if($res){
			$num_of_contacts = $_POST['num_rows'];
			for($i = 0 ; $i <= $num_of_contacts ; $i++){
				$data = array(
					'supplier_id' => $supplier_id,
					'contact_name' => $_POST['contact_name'][$i],
					'contact_phone' => $_POST['contact_phone'][$i],
					'contact_email' => $_POST['contact_email'][$i],
				);
				$this->db->insert('supplier_contact_details', $data);
			}
		}
        return $res;
    }
	function delete_supplier($id){
		$this->db->query("delete from supplier_master where supplier_id='$id'");
		$this->db->query("delete from supplier_contact_details where supplier_id='$id'");
	}
	function get_warehouse_list(){
		$this->db->select('*');
        $this->db->from('warehouse_master');
        $query = $this->db->get()->result();
        return $query;
	}
function get_active_department_list()
	{
		$query=$this->db->query("select * from department_master where status=0 order by dept_name");
		return $query->result();
	}
function get_designation_list()
	{
		$query=$this->db->query("select * from designation_master order by designation_name");
		return $query->result();
	}

	function get_company_master_list() {
	    $query = $this->db->query("select * from company_master ");
	    return $query->result();
        }

		function get_vat_for_calculation()
	{
		$query=$this->db->query("select vat_percent from vat_master order by applicable_date desc limit 1");
		return $query->row('vat_percent');
	}
	function get_currency_list() {
		$query = $this->db->query("select * from currency_master");
		// $query = $this->db->query("select * from currency_master where status=0 order by country");
		return $query->result();
	}
public function get_company_bank_list($branch_id)
{
    return $this->db
        ->where('branch_id', $branch_id)
        ->get('branch_bank_details')
        ->result();
}

public function get_supplier_by_id($supplier_id){
		$this->db->select('supplier_master.*, currency_master.currency_abbr');
        $this->db->from('supplier_master');
		$this->db->join('currency_master', 'supplier_master.currency_id = currency_master.currency_id', 'left');
		$this->db->where('supplier_master.supplier_id',$supplier_id);
        $query = $this->db->get()->row_array();
        return $query;
	}	

	function get_currency_by_id($id) {
		$query = $this->db->query("select * from currency_master where currency_id = '$id'");
		return $query->result();
	}
	function add_currency_data() {
		$data = array(
		'currency_name' => $this->input->post('currency'),
		'currency_abbr' => $this->input->post('currabrev'),
		'country' => $this->input->post('country'),
		'conversion_rate' => $this->input->post('rate'),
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
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'currency_master','currency_id',$insert_id);
		}
		return $insert_id;
	}
	function update_currency_data() 
	{
		$id = $this->input->post('id');

		// if($this->input->post('active') == 1)
		// {
		// $inactive_date = date('Y-m-d', strtotime($this->input->post('inactive_date')));
		// }
		// else {
		// $inactive_date ="";
		// }

		$data = array(
		'currency_name' => $this->input->post('currency'),
		'currency_abbr' => $this->input->post('currabrev'),
		'country' => $this->input->post('country'),
		'conversion_rate' => $this->input->post('rate'),
		'remark' => $this->input->post('remark'),
		'active' => $this->input->post('status'),
		// 'inactive_date' => $inactive_date
		);
		$this->db->where('currency_id',$id);
		$this->db->update('currency_master', $data);
		if($id)
		{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,2,$page_name[1],'currency_master','currency_id',$id);
		return true;
		}
		else
		{
		return false;
		}
	}

	//========================================================
	// Location Master
	//========================================================
	function get_location_list()
	{
		$query = $this->db->query("SELECT * FROM location_master ORDER BY location_name");
		return $query->result();
	}

	function get_active_location_list()
	{
		$query = $this->db->query("SELECT * FROM location_master WHERE active=1 ORDER BY location_name");
		return $query->result();
	}

	function get_location_by_id($id)
	{
		$query = $this->db->query("SELECT * FROM location_master WHERE location_id='$id'");
		return $query->result();
	}

	function add_location_data()
	{
		$data = array(
			'location_code' => $this->input->post('location_code'),
			'location_name' => $this->input->post('location_name'),
			'remark'        => $this->input->post('remark'),
			'created_by'    => $this->session->userdata('user_id')
		);

		$this->db->insert('location_master', $data);

		$insert_id = $this->db->insert_id();

		if($insert_id)
		{
			$user_se_id = $this->session->userdata('user_id');

			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);

			$ci = get_instance();
			$ci->load->helper('log');

			add_log_entry(
				$user_se_id,
				1,
				$page_name[1],
				'location_master',
				'location_id',
				$insert_id
			);
		}

		return $insert_id;
	}

	function update_location_data()
	{
		$id = $this->input->post('id');

		$data = array(
			'location_code' => $this->input->post('location_code'),
			'location_name' => $this->input->post('location_name'),
			'remark'        => $this->input->post('remark'),
			'active'        => $this->input->post('status')
		);

		$this->db->where('location_id',$id);
		$this->db->update('location_master',$data);

		if($id)
		{
			$user_se_id = $this->session->userdata('user_id');

			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);

			$ci = get_instance();
			$ci->load->helper('log');

			add_log_entry(
				$user_se_id,
				2,
				$page_name[1],
				'location_master',
				'location_id',
				$id
			);

			return TRUE;
		}

		return FALSE;
	}

	function delete_location($id)
	{
    	return $this->db->delete('location_master', ['location_id' => $id]);
	}	
}