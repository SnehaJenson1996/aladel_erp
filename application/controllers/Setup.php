<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setup extends CI_Controller {

	
	public function __construct() {
		parent::__construct();

		if (!$this->session->userdata('is_logged_in')) {
			redirect('Login');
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
		// Drop stray spaces, and stray commas around phone numbers, before checking
		foreach (array('company_email_id', 'company_website', 'company_trn') as $field) {
			$_POST[$field] = trim((string) $this->input->post($field));
		}
		foreach (array('company_telephone', 'company_telephone_alt') as $field) {
			$numbers = array_map('trim', explode(',', (string) $this->input->post($field)));
			$_POST[$field] = implode(', ', array_filter($numbers, 'strlen'));
		}

		// Report every missing or invalid field together
		$errors = array();
		foreach (array('company_name' => 'Company Name', 'company_address' => 'Address') as $field => $label) {
			if (trim((string) $this->input->post($field)) === '') {
				$errors[$field] = $label . ' is required.';
			}
		}
		$email = $_POST['company_email_id'];
		if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/\.[A-Za-z]{2,}$/', $email))) {
			$errors['company_email_id'] = 'Enter a valid Email.';
		}
		foreach (array('company_telephone' => 'Phone', 'company_telephone_alt' => 'Alt Phone') as $field => $label) {
			foreach (array_filter(explode(', ', $_POST[$field]), 'strlen') as $number) {
				$digits = strlen(preg_replace('/\D/', '', $number));
				if (!preg_match('/^\+?[0-9 ()\-]+$/', $number) || $digits < 7 || $digits > 15) {
					$errors[$field] = 'Enter a valid ' . $label . ' (7 to 15 digits).';
				}
			}
		}
		$website = $_POST['company_website'];
		// Domain with optional http(s):// ; "www." alone or "www.name" is not enough
		if ($website !== '' && !preg_match('~^(https?://)?(?!www\.[^./]*(/|$))([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}(/\S*)?$~i', $website)) {
			$errors['company_website'] = 'Enter a valid Website, e.g. www.example.com';
		}
		if ($_POST['company_trn'] !== '' && !preg_match('/^[0-9]{15}$/', $_POST['company_trn'])) {
			$errors['company_trn'] = 'TRN must be 15 digits.';
		}
		if ($errors) {
			$this->session->set_flashdata('company_errors', $errors);
			$this->session->set_flashdata('company_old', $this->input->post());
			redirect('Setup/company_details');
		}

		if ($this->Setup_model->add_company_details_data()) {
			$this->session->set_flashdata('company_success', 'Company details saved successfully.');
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
		$this->load->model('Company_model');
		if ($errors = $this->Company_model->user_errors($this->input->post(), $this->input->post('user_password'))) {
		    $this->session->set_flashdata('error', implode(' ', $errors) . ' User was not created.');
		    redirect('Setup/add_user');
		}
		$_POST['user_login'] = trim($this->input->post('user_login'));
		$_POST['dob'] = $this->Company_model->to_db_date($this->input->post('dob'));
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
		$this->load->model('Company_model');
		$user_id = $this->input->post('user_id');
		if ($errors = $this->Company_model->user_errors($this->input->post(), '', $user_id)) {
		    $this->session->set_flashdata('error', implode(' ', $errors) . ' User was not updated.');
		    redirect('Setup/edit_user/' . $user_id);
		}
		$_POST['user_login'] = trim($this->input->post('user_login'));
		$_POST['dob'] = $this->Company_model->to_db_date($this->input->post('dob'));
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
		$this->Setup_model->user_access_data();

		// Also when every box was cleared, which inserts no View rows
		$this->session->set_flashdata('success', 'Permissions saved successfully.');
		redirect('Setup/add_user_access');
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

	
// Permission on a master reached by more than one URL. $type: 'V', 'A', 'E' or 'D'
	private function master_access($pages, $type)
	{
		$user = $this->session->userdata('user_id');
		if ((int) $user === 1) {
			return true; // system Admin
		}
		// Without a menu entry no one can be granted rights, so don't block
		if (!array_filter(array_map('get_menu_id_for_page', $pages))) {
			return true;
		}
		foreach ($pages as $page) {
			if ($type == 'V' ? has_view_access($user, $page) : has_access($user, $page, $type)) {
				return true;
			}
		}
		return false;
	}

	private function access_denied()
	{
		$data['title'] = 'Access Denied';
		$data['main_content'] = 'errors/access_control.php';
		$this->load->view('includes/template', $data);
	}

	private $currency_pages = array('Setup/add_currency', 'Setup/view_currency_list');
	private $location_pages = array('Setup/add_location', 'Setup/view_location_list');

function add_currency()
	{
		// The menu opens this page; view-only users get the list instead
		if (!$this->master_access($this->currency_pages, 'A')) {
			if ($this->master_access($this->currency_pages, 'V')) {
				redirect('Setup/view_currency_list');
			}
			return $this->access_denied();
		}
		$data['title'] = 'Currency Details';
		$data['main_content'] = 'setup/currency_add.php';
		$this->load->view('includes/template.php', $data);
	}
	function view_currency_list()
	{
		$data['title'] = 'Currency List';
		$data['can_edit'] = $this->master_access($this->currency_pages, 'E');
		$data['can_delete'] = $this->master_access($this->currency_pages, 'D');
		$this->load->model('Setup_model');
		$data['records'] = $this->Setup_model->get_currency_list();

		$data['main_content'] = 'setup/currency_list.php';
		$this->load->view('includes/template.php', $data);
	}
	function edit_currency()
	{
		if (!$this->master_access($this->currency_pages, 'E')) {
			return $this->access_denied();
		}
		$data['title'] = 'Edit Currency';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records'] = $this->Setup_model->get_currency_by_id($id);

		$data['main_content'] = 'setup/currency_edit.php';
		$this->load->view('includes/template.php', $data);
	}
	function add_currency_data()
	{
		if (!$this->master_access($this->currency_pages, 'A')) {
			return $this->access_denied();
		}
		$data['title'] = 'Currency Details';
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_currency_data();

		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('setup/view_currency_list');
		}
	}
	function update_currency_details()
	{
		if (!$this->master_access($this->currency_pages, 'E')) {
			return $this->access_denied();
		}
		$data['title'] = 'Currency';
		$gid = $this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_currency_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('setup/view_currency_list');
	}		

	
//====================================
	// Location Master
	//====================================
	function add_location()
	{
		if (!$this->master_access($this->location_pages, 'A')) {
			if ($this->master_access($this->location_pages, 'V')) {
				redirect('Setup/view_location_list');
			}
			return $this->access_denied();
		}
		$user = $this->session->userdata('user_id');
		$data['title']='Add Location';
		$data['main_content']='setup/location_add.php';
		$this->load->view('includes/template.php',$data);
	}

	function view_location_list()
	{
		$user = $this->session->userdata('user_id');
		$data['title']='Location List';
		$data['can_edit']=$this->master_access($this->location_pages, 'E');
		$data['can_delete']=$this->master_access($this->location_pages, 'D');
		$data['records']=$this->Setup_model->get_location_list();
		$data['main_content']='setup/location_list.php';
		$this->load->view('includes/template.php',$data);
	}

	function edit_location()
	{
		if (!$this->master_access($this->location_pages, 'E')) {
			return $this->access_denied();
		}
		$user = $this->session->userdata('user_id');
		$id=$this->uri->segment(3);
		$data['title']='Edit Location';
		$data['records']=$this->Setup_model->get_location_by_id($id);
		$data['main_content']='setup/location_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function add_location_data()
	{
		if (!$this->master_access($this->location_pages, 'A')) {
			return $this->access_denied();
		}
		$insert_id=$this->Setup_model->add_location_data();

		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Data Saved Successfully..');
		}

		redirect('Setup/view_location_list');
	}

	function update_location_details()
	{
		if (!$this->master_access($this->location_pages, 'E')) {
			return $this->access_denied();
		}
		$this->Setup_model->update_location_data();

		$this->session->set_flashdata('success','Data Updated Successfully..');

		redirect('Setup/view_location_list');
	}

	function delete_location($id)
	{
		if (!$this->master_access($this->location_pages, 'D')) {
			return $this->access_denied();
		}
		$this->Setup_model->delete_location($id);

		$this->session->set_flashdata('success','Data Deleted Successfully..');

		redirect('Setup/view_location_list');
	}

	


}
