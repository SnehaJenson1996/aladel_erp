<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setup extends CI_Controller {

	
	public function __construct() {
		parent::__construct();

		if (!$this->session->userdata('is_logged_in')) {
			redirect('Login/login');
		}
		$this->load->model('Setup_model');
		$this->load->helper('menu_helper');
		// Prevent browser caching
		$this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		$this->output->set_header("Cache-Control: post-check=0, pre-check=0", false);
		$this->output->set_header("Pragma: no-cache");

	}

	//company_details
	function company_details(){
		$user = $this->session->userdata('user_id');
		if (!has_view_access($user,'Setup/company_details')) {
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
			
		}
		else{
		$data['title']='Company Details';
		$data['company_details'] = $this->Setup_model->get_company_details();
		$data['bank_details'] = $this->Setup_model->get_company_bank_details();
		$data['main_content']='setup/company_details.php';
		}
		$this->load->view('includes/template',$data);
	}

	function add_company_details_data(){
		 $result = $this->Setup_model->add_company_details_data();
		
		if($result){
			echo 'Added';
		}
		else{
			echo 'Not Added';
		}
		redirect('Setup/company_details');
	}
	//users
	public function add_user(){		
        $user = $this->session->userdata('user_id');
		if (!has_access($user,'Setup/list_users','A')) {
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
			
		}
		else{
			$data['title']='Add User';
			$data['main_content']='setup/user/add_user.php';
		}
		$this->load->view('includes/template',$data);
	}

	public function add_user_data(){
		
        $result = $this->Setup_model->add_user_data();
		
		if($result){
			echo 'Added';
		}
		else{
			echo 'Not Added';
		}
		redirect('Setup/list_users');
	}

	public function list_users(){
		$user = $this->session->userdata('user_id');
		if (!has_view_access($user,'Setup/list_users')) {
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
			
		}
		else{
			$data['title']='Users List';
			$data['all_users'] = $this->Setup_model->get_all_user_list();
			$data['main_content']='setup/user/list_users.php';
		}
		
		$this->load->view('includes/template',$data);
	}

	public function edit_user(){
		$user = $this->session->userdata('user_id');
		if(!has_access($user,'Setup/list_users','E')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='Edit User';
			$user_id = $this->uri->segment('3');
			$data['user'] = $this->Setup_model->get_user_by_id($user_id);

			$data['main_content']='setup/user/edit_user.php';
		}
		$this->load->view('includes/template',$data);
	}

	public function edit_user_data(){
        $result = $this->Setup_model->edit_user_data();

		if($result){
			echo 'Updated';
		}
		else{
			echo 'Not Updated';
		}
		redirect('Setup/list_users');
	}

	public function check_user_login_duplicate(){
		$result = $this->Setup_model->check_user_login_duplicate();
		echo json_encode($result);
	}

	//User access

	public function add_user_access()
	{
		$user = $this->session->userdata('user_id');
		if(!has_view_access($user,'Setup/add_user_access')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='User Access Control';
			$data['users'] = $this->Setup_model->get_active_user_list();
			$data['user_id'] = $this->session->userdata('user_id');
			if(isset($_POST['user_id'])){
				$data['menu'] = $this->Setup_model->get_active_menu_list();
				$data['user_id'] = $_POST['user_id'];
			}
			else if($data['user_id'] != 1){
				$data['menu'] = $this->Setup_model->get_active_menu_list();
			}

			$data['main_content']='setup/user/add_user_access.php';
		}
		$this->load->view('includes/template',$data);
	}

	function add_user_access_data()
    {
		$insert_id = $this->Setup_model->user_access_data();

		if($insert_id!='')
		{
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Setup/add_user_access');
		}

    }

	//customer master
	public function list_customers(){
		$user = $this->session->userdata('user_id');
		if(!has_view_access($user,'Setup/list_customers')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='Customers List';
        
			$data['all_customers'] = $this->Setup_model->get_all_customer_list();

			$data['main_content']='setup/customer/list_customers.php';
		}
		
		$this->load->view('includes/template',$data);
	}

	public function add_customer(){
		$user = $this->session->userdata('user_id');
		if(!has_access($user,'Setup/list_customers','A')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='Add Customer';
        
        	$data['main_content']='setup/customer/add_customer.php';
		}
		
		$this->load->view('includes/template',$data);
	}

	public function add_customer_data(){
        $result = $this->Setup_model->add_customer_data();

		if($result){
			echo 'Added';
		}
		else{
			echo 'Not Added';
		}
		redirect('Setup/list_customers');
	}

	//discount limit
	public function discount_limit(){
		$user = $this->session->userdata('user_id');
		if(!has_view_access($user,'Setup/discount_limit')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='Discount Limit';
			$data['discount_limit'] = $this->Setup_model->get_discount_limit();
        	$data['main_content']='setup/discount_limit.php';
		}
		
		$this->load->view('includes/template',$data);
	}

	public function set_discount_limit(){
		$result = $this->Setup_model->set_discount_limit();

		if($result){
			echo 'Added';
		}
		else{
			echo 'Not Added';
		}
		redirect('Setup/discount_limit');
	}

	public function add_extra_access()
	{
		$user = $this->session->userdata('user_id');
		if(!has_view_access($user,'Setup/add_user_access')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='User Access Control';
			$data['users'] = $this->Setup_model->get_active_user_list();
			$data['user_id'] = $this->session->userdata('user_id');			
			$data['menu'] = $this->Setup_model->get_extra_access_list();
			
			$data['main_content']='setup/user/add_extra_access.php';
		}
		$this->load->view('includes/template',$data);
	}
	
public function add_user_extra_access()
	{
		$user = $this->session->userdata('user_id');
		if(!has_view_access($user,'Setup/add_user_access')){
			$data['title'] = 'Access Denied';
			$data['main_content']='errors/access_control.php';
		}
		else{
			$data['title']='User Access Control';
			$data['users'] = $this->Setup_model->get_active_user_list();
			$data['user_id'] = $this->input->post('user_id') ?? $this->session->userdata('user_id');
			$data['menu'] = $this->Setup_model->get_extra_access_list();
			$data['main_content']='setup/user/add_extra_access.php';
		}
		$this->load->view('includes/template',$data);
	}
function add_user_extra_access_data(){
	$result = $this->Setup_model->add_user_extra_access_data();
	redirect('Setup/add_extra_access');
}	

	

	

	


}
