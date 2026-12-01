<?php
class Hr extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->is_logged_in();
	}

	function is_logged_in()
	{
		$is_logged_in = $this->session->userdata('is_logged_in');
		if (!isset($is_logged_in) || $is_logged_in != true) {
			redirect('Login');

			die();
			//$this->load->view('login/login_form');
		}
	}

	///////////////////////////////////////Allowances////////////////////////////////////////////// 

	function add_allowances()
	{
		$data['title'] = "Allowances & Deductions Master";
		$data['main_content'] = 'hr/allowances_deductions_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_allowances_list()
	{
		$data['title'] = "Allowances & Deductions Master List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_allowances_list();
		$data['main_content'] = 'hr/allowances_deductions_list.php';
		$this->load->view('includes/template', $data);
	}

	public function add_allowances_data()
{
    $data['title'] = "Allowances & Deductions Master";
    $this->load->model('Hr_model');

    // Get posted values
    $atype = $this->input->post('allowance_type');
    $aname = $this->input->post('allowance_name');

    // Check for duplicates
    $this->db->where('allowance_type', $atype);
    $this->db->where('allowance_name', $aname);
    $exists = $this->db->get('allowance_master')->num_rows();

    if ($exists > 0) {
        // Duplicate exists
        $this->session->set_flashdata('warning', 'Allowance Name Already Exists');
        redirect('Hr/add_allowances'); // reload form
        exit;
    }

    // No duplicate, proceed to save
    $flag = $this->Hr_model->add_allowances_data();
    if ($flag) {
        $this->session->set_flashdata('success', 'Record Successfully Saved');
        redirect('Hr/view_allowances_list');
    } else {
        $this->session->set_flashdata('warning', 'Error Saving Record');
        redirect('Hr/add_allowances');
    }
}
	function edit_allowances()
	{
		$data['title'] = "Edit Allowances & Deductions Master";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_allowances_by_id($id);
		$data['main_content'] = 'hr/allowances_deductions_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_allowances()
	{
		$data['title'] = "Allowances & Deductions Master";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$res = $this->Hr_model->update_allowances($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_allowances_list');
		}
	}
	function delete_Allowances()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		if ($this->Hr_model->is_allowance_used($id)) {
			$this->session->set_flashdata('message', 'Master already used in Salary Structure, cannot delete.');
			$this->session->set_flashdata('message_type', 'danger');
		} else {
			$this->Hr_model->delete_allowance($id);
			$this->session->set_flashdata('message', 'Record Delete Successfully');
			$this->session->set_flashdata('message_type', 'success');
		}
		redirect('Hr/view_allowances_list');
	}
	///////////////////////////////////////Leave application ////////////////////////////////////////////// 

	function add_leave_application()
	{
		$data['title'] = "Leave application";
		// $this->load->model('Users_model');
		// $data['user_records'] = $this->Users_model->get_user_list();
		$this->load->model('Hr_model');

		$data['records'] = $this->Hr_model->get_employee_list();
		
		$data['main_content'] = 'hr/leave_allocation_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_leave_application_list()
	{
		$data['title'] = "Leave application";


		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_leave_list();
		$data['record1'] = $this->Hr_model->leave_approval_list();
		$data['record2'] = $this->Hr_model->get_user_list();
		// print_r($data['records']);
		// exit;
		$data['main_content'] = 'hr/leave_allocation_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_leave_application_data()
	{
		$data['title'] = "Leave application";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->leave_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_leave_application');
		}
		$flag = $this->Hr_model->add_employee_leave_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_leave_application_list');
		} else {
			$this->session->set_flashdata('warning', 'Supplier Company Name Already Exist');
			redirect('Hr/view_leave_application_list');
		}
	}

	function edit_leave_application()
{
    $data['title'] = "Edit Leave application";
    $id = $this->uri->segment('3');

    $this->load->model('Hr_model');

    // Employee list
    $data['records'] = $this->Hr_model->get_employee_list();

    // Leave record
    $data['leave'] = $this->Hr_model->get_employee_leave_by_id($id);

    // Files
    $data['file_records'] = $this->Hr_model->get_employee_leave_doc_id($id);

    // HR list
    $data['admin_hr'] = $this->Hr_model->leave_hr_admin_list();

    // 🔥 ADD THIS (IMPORTANT FIX)
    $data['leave_status'] = $this->Hr_model->get_leave_latest_status($id);

    $data['main_content'] = 'hr/leave_allocation_edit';
    $this->load->view('includes/template', $data);
}

	function update_leave_application()
	{
		$data['title'] = "Edit Leave application";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->leave_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_leave_application/' . $id);
		}
		$res = $this->Hr_model->update_employee_leave($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_leave_application_list');
		}
	}

	function print_leave_application()
{
    $id = $this->uri->segment('3');

    $this->load->model('Hr_model');
    $this->load->model('Setup_model');
$data['records'] = $this->Hr_model->get_employee_list();

    // Single leave record
    $data['leave'] = $this->Hr_model->get_employee_leave_by_id($id);

    // Documents
    $data['file_records'] = $this->Hr_model->get_employee_leave_doc_id($id);

    // Dropdown helpers (optional)
    $data['dept_list'] = $this->Setup_model->get_active_department_list();
    $data['desig_list'] = $this->Setup_model->get_designation_list();

    $this->load->view('hr/print/print_leave_application.php', $data);
}

	function delete_leave_application()
	{


		$this->load->model('Hr_model');
		$id = (int) $this->uri->segment(3);
		if ($this->Hr_model->is_leave_approved($id)) {
			$this->session->set_flashdata('message', 'Approved Leave cannot be deleted.');
			$this->session->set_flashdata('message_type', 'danger');
		} else {
			$this->Hr_model->delete_leave_application($id);
			$this->session->set_flashdata('message', 'Record Delete Successfully');
			$this->session->set_flashdata('message_type', 'success');
		}
		redirect('Hr/view_leave_application_list');
	}

	//approvalcontroler//////////////////leave_id
	function add_leave_approval()
	{

		$this->load->model('Hr_model');
		$flag = $this->Hr_model->add_approval_leave();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_leave_application_list');
		}
	}
	///////////////////////////////////////Joining Application////////////////////////////////////////////// 

	function add_joining_application()
	{
		$this->load->model('Hr_model');


		$data['user_records'] = $this->Hr_model->get_joining_new_list();
		$data['open_leaves'] = $this->Hr_model->get_open_leaves();


		$data['title'] = "Joining Application";
		$data['main_content'] = 'hr/joining_allocation_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_joining_application_list()
	{
		$data['title'] = "Joining Application List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_joining_list();
		$data['main_content'] = 'hr/joining_allocation_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_joining_application_data()
	{
		$data['title'] = "Joining Application";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->joining_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_joining_application');
		}
		$flag = $this->Hr_model->add_joining_application_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_joining_application_list');
		} else {
			$this->session->set_flashdata('warning', 'Supplier Company Name Already Exist');
			redirect('Hr/view_joining_application_list');
		}
	}

	function edit_joining_application()
	{
		$data['title'] = "Joining Application Edit";
		$id = $this->uri->segment('3');

		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();
		$this->load->model('Hr_model');
		// $data['records'] = $this->Hr_model->get_employee_joining_by_id($id);
		$data['record'] = $this->Hr_model->get_employee_joining_by_id($id);
		$data['open_leaves'] = $this->Hr_model->get_open_leaves($data['record']->employee_id, $id);

		$data['main_content'] = 'hr/joining_allocation_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_joining_application()
	{
		$data['title'] = "Joining Application";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$input = $this->input->post();
		$input['employee_id'] = $this->input->post('employee_id_hidden');
		if ($errors = $this->Hr_model->joining_errors($input, $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_joining_application/' . $id);
		}
		$res = $this->Hr_model->update_joining_application($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_joining_application_list');
		}
	}

	function print_joining_application()
{
    $id = $this->uri->segment(3);

    $this->load->model('Hr_model');
    $data['records'] = $this->Hr_model->get_employee_joining_by_id($id);

    // ❌ REMOVE THIS (not needed)
    // $this->load->model('Users_model');
    // $data['record1'] = $this->Users_model->get_user_record_by_id_pass($id);

    $this->load->model('Setup_model');
    $data['dept_list'] = $this->Setup_model->get_active_department_list();

    $this->load->view('hr/print/print_joining_application.php', $data);
}

	function delete_joining_application()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_joining_application($id);

		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_joining_application_list');
	}
	///////////////////////////////////////salary_structure////////////////////////////////////////////// 

	function add_emp_salary_structure()
	{
		$data['title'] = "Employee Salary Structure";

		$this->load->model('Hr_model');
		$data['record1'] = $this->Hr_model->get_allowances_list();
				$data['records'] = $this->Hr_model->get_employee_list();

		// $data['user_records'] = $this->Hr_model->get_active_basic_salary();

		$data['main_content'] = 'hr/basic_salary_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_salary_structure_list()
	{
		$data['title'] = "Employee Salary List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_salary_structure_list();

		$data['main_content'] = 'hr/basic_salary_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_salary_structure_data()
	{
		$data['title'] = "Add Salary Structure";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->salary_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_emp_salary_structure');
		}
		$flag = $this->Hr_model->add_salary_structure();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_salary_structure_list');
		} else {
			$this->session->set_flashdata('warning', 'data Already Exist');
			redirect('Hr/add_allowances');
		}
	}

	function edit_salary_structure()
	{
		$data['title'] = "Edit Salary Structure";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		// $data['user_records'] = $this->Users_model->get_user_list();
		$data['user_records'] = $this->Hr_model->get_employee_list();


		$this->load->model('Hr_model');
$data['records'] = $this->Hr_model->get_salary_structure_by_id($id);
		$data['record1'] = $this->Hr_model->get_allowances_list();
		$data['details'] = $this->Hr_model->get_salary_allowance_details($id);

		// print_r($data['details']);
		// die;
		$data['main_content'] = 'hr/basic_salary_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_salary_structure()
	{
		$data['title'] = "Update Salary Structure";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();
		if ($errors = $this->Hr_model->salary_errors($this->input->post(), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_salary_structure/' . $id);
		}
		$res = $this->Hr_model->update_salary_structure($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_salary_structure_list');
		}
	}

	function delete_basic_salary()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		if ($this->Hr_model->is_salary_used($id)) {
			$this->session->set_flashdata('message', 'Salary already used in Payroll, cannot delete.');
			$this->session->set_flashdata('message_type', 'danger');
		} else {
			$this->Hr_model->delete_salary_structure($id);
			$this->session->set_flashdata('message', 'Delete Record Successfully');
			$this->session->set_flashdata('message_type', 'success');
		}
		redirect('Hr/view_salary_structure_list');
	}
	///////////////////////////////////////emp_attendance////////////////////////////////////////////// 

	function add_emp_attendance()
	{
		$data['title'] = "Employee Attendance";

		// $this->load->model('Users_model');
		// $data['records'] = $this->Users_model->get_user_list();
		$this->load->model('Hr_model');

		$data['records'] = $this->Hr_model->get_employee_list();
		$data['main_content'] = 'hr/employee_attendance_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_emp_attendance_list()
	{
		$data['title'] = "Employee Attendance List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_emp_attendance_list();
		$data['main_content'] = 'hr/employee_attendance_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_emp_attendance_data()
	{
		$data['title'] = "Add Employee Attendance";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->attendance_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_emp_attendance');
		}
		$flag = $this->Hr_model->add_emp_attendance_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_emp_attendance_list');
		} else {
			$this->session->set_flashdata('warning', 'Employee Name Already Exist');
			redirect('Hr/add_emp_attendance');
		}
	}

	function edit_emp_attendance()
	{
		$data['title'] = "Edit Employee Attendance";
		$id = $this->uri->segment('3');

		// $this->load->model('Users_model');
		// $data['records'] = $this->Users_model->get_user_list(); // Employee list for dropdown
    $this->load->model('Hr_model');
    $data['records'] = $this->Hr_model->get_employee_list();

		$this->load->model('Hr_model');
		$data['record1'] = $this->Hr_model->get_emp_attendance_by_id($id);

		  // Employee master details for pre-filling passport info
    if (!empty($data['record1']->employee_id)) {
        $data['record'] = $this->Hr_model->get_employee_by_id($data['record1']->employee_id);
    }


		$data['main_content'] = 'hr/employee_attendance_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_emp_attendance()
	{
		$data['title'] = "Attendance Data";
		$id = $this->input->post('emp_aId');
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->attendance_errors($this->input->post(), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_emp_attendance/' . $id);
		}
		$res = $this->Hr_model->update_emp_attendance($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_emp_attendance_list');
		}
	}
	function delete_attendance_emp()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_attendance_emp($id);

		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_emp_attendance_list');
	}
	///////////////////////////////////////add_emp_overtime////////////////////////////////////////////// 

	function add_emp_overtime()
	{
		$data['title'] = "Employee Overtime";

		// $this->load->model('Users_model');
		// $data['records'] = $this->Users_model->get_user_list();

		$this->load->model('Hr_model');

		$data['records'] = $this->Hr_model->get_employee_list();

		$data['main_content'] = 'hr/employee_overtime_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_emp_overtime_list()
	{
		$data['title'] = "Employee Overtime List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_emp_overtime_list();
		$data['main_content'] = 'hr/emp_overtime_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_emp_overtime_data()
	{
		$data['title'] = "Add Overtime Data";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->overtime_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_emp_overtime');
		}
		$flag = $this->Hr_model->add_emp_overtime_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_emp_overtime_list');
		} else {
			$this->session->set_flashdata('warning', ' Record Already Exist');
			redirect('Hr/add_emp_overtime');
		}
	}

	public function edit_emp_overtime()
{
    $data['title'] = "Edit Employee Overtime";
    $id = $this->uri->segment(3);

    $this->load->model('Hr_model');

    // Get the single row of overtime to edit
    $data['row'] = $this->Hr_model->get_emp_overtime_by_id($id);

    // Get list of all employees for dropdown
    $data['records'] = $this->Hr_model->get_employee_list();

    $data['main_content'] = 'hr/emp_overtime_edit.php';
    $this->load->view('includes/template', $data);
}

	function update_emp_overtime()
	{
		$data['title'] = "Supplier Details";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->overtime_errors($this->input->post(), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_emp_overtime/' . $id);
		}
		$res = $this->Hr_model->update_emp_overtime($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_emp_overtime_list');
		}
	}
	function delete_overtime_emp()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_emp_overtime($id);

		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_emp_overtime_list');
	}
	///////////////////////////////////////add_resignation////////////////////////////////////////////// 

	function add_resignation()
	{
		$data['title'] = "Add Resignation";

		$this->load->model('Hr_model');

		$data['records'] = $this->Hr_model->get_employee_list();

		// $this->load->model('Users_model');
		// 		$data['user_records'] = $this->Users_model->get_user_list();

		// $data['user_records'] = $this->Hr_model->get_resignation_active_list();

		$data['main_content'] = 'hr/resignation_emp_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_emp_resignation_list()
	{
		$data['title'] = "Resignation List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_resignation_list();
		$data['main_content'] = 'hr/resignation_emp_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_emp_resignation_data()
{
    $this->load->model('Hr_model');

		if ($errors = $this->Hr_model->resignation_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_resignation');
		}

    // Save data
    $flag = $this->Hr_model->add_resignation();

    if ($flag) {
        $this->session->set_flashdata('success', 'Record Successfully Saved');
        redirect('Hr/view_emp_resignation_list');
    } else {
        $this->session->set_flashdata('warning', 'Record Already Exists or Error Occurred');
        redirect('Hr/add_resignation');
    }
}

	function edit_emp_resignation()
{
    $data['title'] = "Edit Resignation";
    $id = $this->uri->segment(3);

    $this->load->model('Users_model');
    // $data['user_records'] = $this->Users_model->get_user_list();

    $this->load->model('Hr_model');
	  // Employee list (dropdown)
$data['user_records'] = $this->Hr_model->get_employee_list();

    $data['record'] = $this->Hr_model->get_employee_resigning_by_id($id); // single row
    $data['file_records'] = $this->Hr_model->get_employee_document_doc_id($id);

    $data['main_content'] = 'hr/resignation_emp_edit';
    $this->load->view('includes/template', $data);
}
	function update_emp_resignation()
	{
		$data['title'] = "Update Resignation";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->resignation_errors($this->input->post(), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_emp_resignation/' . $id);
		}
		$res = $this->Hr_model->update_resigning_application($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_emp_resignation_list');
		}
	}


	function print_resignation_application()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_list();

		$data['resignation'] = $this->Hr_model->get_employee_resigning_by_id($id);
		$data['documents'] = $this->Hr_model->get_employee_document_doc_id($id);
		$data['rejoined_on'] = $data['resignation'] ? $this->Hr_model->get_last_rejoining_date($data['resignation']->employee_id) : null;

		$this->load->model('Users_model');
		$data['record1'] = $this->Users_model->get_user_record_by_id_pass($id);

		$this->load->model('Setup_model');
		$data['dept_list'] = $this->Setup_model->get_active_department_list();

		$this->load->view('hr/print/print_resigning_application.php', $data);
	}

	function delete_resignation_application()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_resignation_application($id);

		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_emp_resignation_list');
	}
	///////////////////////////////////////add_passport_release////////////////////////////////////////////// 

	function add_passport_release()
	{
		$data['title'] = "Passport Release";

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_passport_employees();


		$data['main_content'] = 'hr/passport_relese_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_passport_release_list()
	{
		$data['title'] = "Passport Release List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_passport_release_list();

		$data['main_content'] = 'hr/passport_relese_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_emp_passport_release()
	{
		$data['title'] = "Passport Relese Add";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->passport_release_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_passport_release');
		}
		$flag = $this->Hr_model->add_passport_release();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_passport_release_list');
		} else {
			$this->session->set_flashdata('warning', 'Name Already Exist');
			redirect('Hr/view_passport_release_list');
		}
	}
function edit_passport_release()
{
    $data['title'] = "Edit Release Passport";
    $id = $this->uri->segment(3);

    // Employee list for dropdown
    $this->load->model('Hr_model');
    $data['records'] = $this->Hr_model->get_employee_list();

    // Passport release record
    $this->load->model('Hr_model');
    $data['record1'] = $this->Hr_model->get_passport_release_list_by_id($id);

    // Employee master details for pre-filling passport info
    if (!empty($data['record1']->employee_id)) {
        $data['record'] = $this->Hr_model->get_employee_by_id($data['record1']->employee_id);
    }

    $data['main_content'] = 'hr/passport_release_edit.php';
    $this->load->view('includes/template', $data);
}

	function update_passport_release()
	{
		$data['title'] = "Update_Release Passport";
		$id = $this->input->post('id');

		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->passport_release_errors($this->input->post(), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_passport_release/' . $id);
		}
		$res = $this->Hr_model->update_passport_re($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_passport_release_list');
		}
	}

	function print_passport_release()
	{
		$id = $this->uri->segment('3');
		$this->load->model('Hr_model');
		$data['record1'] = $this->Hr_model->get_passport_release_list_by_id($id);
		$data['records'] = $this->Hr_model->get_user_record_by_id($id);

		$this->load->model('Setup_model');
		$data['dept_list'] = $this->Setup_model->get_active_department_list();

		$this->load->view('hr/print/print_passport_release.php', $data);
	}

	function delete_passport_release()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_passport_release($id);
		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_passport_release_list');
	}
	///////////////////////////////////////add_corporate_file////////////////////////////////////////////// 

	function add_corporate_file()
	{
		$data['title'] = "Corporate File";
		$data['main_content'] = 'hr/corporate_file_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_corporate_file_list()
	{
		$data['title'] = "Corporate File List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_corporate_file_list();
		$data['main_content'] = 'hr/corporate_file_list.php';
		$this->load->view('includes/template', $data);
	}

	// Same limits the model applies when storing: jpeg, jpg, png, doc, pdf under 15 MB
	private function corporate_upload_errors()
	{
		// PHP empties the whole request when it is larger than post_max_size
		if (empty($_POST)) {
			return array('The upload is too large. Each file must be under 15 MB.');
		}
		$errors = array();
		$names = isset($_FILES['documents']['name']) ? (array) $_FILES['documents']['name'] : array();
		foreach ($names as $i => $name) {
			if ($name === '') {
				continue;
			}
			$error = $_FILES['documents']['error'][$i];
			if (!in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), array('jpeg', 'jpg', 'png', 'doc', 'pdf'), true)) {
				$errors[] = html_escape($name) . ': only jpeg, jpg, png, doc and pdf files are allowed.';
			} elseif ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE || $_FILES['documents']['size'][$i] >= 15728640) {
				$errors[] = html_escape($name) . ': file must be under 15 MB.';
			} elseif ($error !== UPLOAD_ERR_OK) {
				$errors[] = html_escape($name) . ': upload failed, please try again.';
			}
		}
		return $errors;
	}

	function add_corporate_file_data()
	{
		if ($errors = $this->corporate_upload_errors()) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_corporate_file');
		}
		$data['title'] = "Corporate File ";
		$this->load->model('Hr_model');
		$this->load->model('Company_model');
		if ($errors = $this->Company_model->duplicate_errors('corporate_file', $this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_corporate_file');
		}
		$flag = $this->Hr_model->add_corporate_file_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_corporate_file_list');
		} else {
			$this->session->set_flashdata('warning', 'Name Already Exist');
			redirect('Hr/add_corporate_file');
		}
	}

	function edit_corporate_file()
	{
		$data['title'] = "Corporate File Edit";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_corporate_file_id($id);
		$data['file_records'] = $this->Hr_model->get_employee_corporate_doc_id($id);
		$data['main_content'] = 'hr/corporate_file_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_corporate_file()
	{
		$data['title'] = "Update Corporate File";
		$id = $this->input->post('id');
		if ($errors = $this->corporate_upload_errors()) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect($id ? 'Hr/edit_corporate_file/' . $id : 'Hr/view_corporate_file_list');
		}
		$this->load->model('Hr_model');
		$this->load->model('Company_model');
		if ($errors = $this->Company_model->duplicate_errors('corporate_file', $this->input->post(), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_corporate_file/' . $id);
		}
		$res = $this->Hr_model->update_corporate_file_data($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_corporate_file_list');
		}
	}

	function delete_corporate_file()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_corporate_file_data($id);
		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_corporate_file_list');
	}
	///////////////////////////////////////add_vehicles////////////////////////////////////////////// 

	function add_vehicles()
	{
		$data['title'] = "Vehicle Details";
		$data['main_content'] = 'hr/vehicle_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_vehicles_list()
	{
		$data['title'] = "Vehicle Details List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_vehicle_list();
		$data['main_content'] = 'hr/vehicle_details_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_vehicles_details()
	{
		$data['title'] = " Add Vehicle Details";
		$this->load->model('Hr_model');
		$flag = $this->Hr_model->add_vehicle_details();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_vehicles_list');
		} else {
			$this->session->set_flashdata('warning', 'Vehicle Details Name Already Exist');
			redirect('Hr/add_vehicles');
		}
	}

	function edit_vehicles()
	{
		$data['title'] = " Edit Vehicle Details";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_vehicle_details_by_id($id);
		$data['main_content'] = 'hr/vehicle_details_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_vehicles()
	{
		$data['title'] = "Update Vehicle Details";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$res = $this->Hr_model->update_vehicle_details($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_vehicles_list');
		}
	}
	function delete_vehicle_details()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_vehicle_data($id);
		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_vehicles_list');
	}
	///////////////////////////////////////add_monthly_salary////////////////////////////////////////////// 

	// function add_monthly_salary()
	// {
	// 	$data['title'] = "Monthly Salary";
	// 	$data['effective_date'] = date('M-Y');
	// 	$data['user_id'] = $this->input->post('user_id');
	// 	$this->load->model('Users_model');
	// 	$data['records'] = $this->Users_model->get_user_list();
	// 	if ($data['user_id'] == '')
	// 		$data['record1'] = array();
	// 	else {
	// 		$data['effective_date'] = $this->input->post('effective_date');
	// 		$data['user_id'] = $this->input->post('user_id');

	// 		$effective_date = $this->input->post('effective_date');
	// 		$selected_month_year = date('Y-m', strtotime($effective_date));
	// 		$start_date = date('Y-m-01', strtotime($selected_month_year));
	// 		$end_date = date('Y-m-t', strtotime($selected_month_year));
	// 		$data['days_in_month'] = date('t', strtotime($selected_month_year));


	// 		$this->load->model('Users_model');
	// 		$data['records'] = $this->Users_model->get_user_list();

	// 		$this->load->model('Hr_model');
	// 		$data['record1'] = $this->Hr_model->get_salary_structure_data();
	// 		foreach ($data['record1'] as $r) {
	// 			$data['record2'] = $this->Hr_model->get_salary_structure_details($r->sid);
	// 		}
	// 		$data['absent'] = $this->Hr_model->get_attendance_details();
	// 	}
	// 	$data['main_content'] = 'hr/emp_monthly_salary_add.php';
	// 	$this->load->view('includes/template', $data);
	// }
public function add_monthly_salary()
{
    $data['title'] = "Monthly Salary Report";

    $this->load->model('Hr_model');

    // ======================
    // MONTH SELECTION
    // ======================
    $effective_date = $this->input->post('effective_date');

    if (empty($effective_date)) {
        $effective_date = date('Y-m');
    }

    $data['effective_date'] = $effective_date;

    $selected_month = date('Y-m', strtotime($effective_date));
    $start_date     = date('Y-m-01', strtotime($selected_month));
    $end_date       = date('Y-m-t', strtotime($selected_month));
    $days_in_month  = date('t', strtotime($selected_month));

    // ======================
    // EMPLOYEE LIST
    // ======================
    $employees = $this->Hr_model->get_employee_list();

    $result = [];

    // ======================
    // LOOP EMPLOYEES
    // ======================
    foreach ($employees as $emp) {

        $emp_id = $emp->employee_id;

        // ======================
        // SKIP IF ALREADY GENERATED
        // ======================
        $exists = $this->Hr_model->check_salary_exist($emp_id, $start_date);

        if ($exists > 0) {
            continue;
        }

        // ======================
        // ATTENDANCE
        // ======================
       // ======================
// ATTENDANCE (Absent / Half Day Only)
// ======================
$attendance = $this->Hr_model->get_attendance_details($emp_id, $start_date, $end_date);

$absent_count = isset($attendance->absent_count) ? (float)$attendance->absent_count : 0;
$half_count   = isset($attendance->half_count) ? (float)$attendance->half_count : 0;


// Present calculation
$present_days = $days_in_month - $absent_count - $half_count;


// Payable days calculation
$payable_days = $present_days + ($half_count * 0.5);


// Leave/Absent days
$leave_days = $absent_count;
        // ======================
        // SALARY STRUCTURE
        // ======================
        $emp_structure = $this->Hr_model->get_salary_structure_data_new($emp_id);

        $basic_salary     = 0;
        $total_allowances = 0;
        $total_deductions = 0;

        if (!empty($emp_structure)) {

            $basic_salary = (float)$emp_structure->basic_salary;

            $details = $this->Hr_model->get_salary_structure_details($emp_structure->sid);

            foreach ($details as $row) {
                if ($row->allowance_type == 'A') {
                    $total_allowances += $row->amount;
                } else {
                    $total_deductions += $row->amount;
                }
            }
        }

		// ======================

// OVERTIME
// ======================
// ======================
// OVERTIME HOURS
// ======================
$overtime_hours = 0;

$overtime_data = $this->Hr_model->get_employee_overtime(
    $emp_id,
    $start_date,
    $end_date
);

if (!empty($overtime_data)) {
    $overtime_hours = (float)$overtime_data->overtime_hours;
}


// ======================
// OVERTIME AMOUNT
// ======================

// Example calculation
$hourly_rate = ($basic_salary > 0)
    ? ($basic_salary / $days_in_month / 8)
    : 0;

// Change 1.25 according to your company OT rule
$overtime_amount = $overtime_hours * $hourly_rate * 1.25;

        // ======================
        // SALARY CALCULATION (FIXED)
        // ======================
        $per_day = ($days_in_month > 0 && $basic_salary > 0)
            ? ($basic_salary / $days_in_month)
            : 0;

        if ($payable_days  <= 0) {

            // ❌ No attendance → no salary
            $monthly_basic = 0;
            $gross = 0;
            $net   = 0;

        } else {

           $monthly_basic = $per_day * $payable_days;

           $gross = $monthly_basic + $total_allowances + $overtime_amount;

            $net   = $gross - $total_deductions;
        }

		

        // ======================
        // RESULT
        // ======================
        $result[] = (object)[
            'employee_id'   => $emp_id,
            'employee_name' => $emp->employee_name,
            'working_days'  => $days_in_month,
           'present_days'  => $present_days,
'leave_days'    => $leave_days,
'payable_days'  => $payable_days,
'absent_days'   => $absent_count,
 'half_days'     => $half_count,
            'basic_salary'  => $basic_salary,
			'earned_basic'  => $monthly_basic,
            'allowances'    => $total_allowances,
            'deductions'    => $total_deductions,
           'overtime'     => $overtime_hours,
'overtime_amt' => $overtime_amount,
            'gross_salary'  => $gross,
            'net_pay'       => $net
        ];
    }

    // ======================
    // PASS TO VIEW
    // ======================
    $data['employee_salary_data'] = $result;

    $data['main_content'] = 'hr/emp_monthly_salary_add';
    $this->load->view('includes/template', $data);
}
	/*function add_monthly_salary_data()
	   {
		   $data['title'] = "Monthly Salary";

		   $data['effective_date'] =$this->input->post('effective_date');
		   $data['user_id'] = $this->input->post('user_id');
		   
		   $effective_date = $this->input->post('effective_date');
		   $selected_month_year = date('Y-m', strtotime($effective_date));
		   $start_date = date('Y-m-01', strtotime($selected_month_year));
		   $end_date = date('Y-m-t', strtotime($selected_month_year));
		   $data['days_in_month'] = date('t', strtotime($selected_month_year));
		   

		   $this->load->model('Users_model');
		   $data['records'] = $this->Users_model->get_user_list();

		   $this->load->model('Hr_model');
		   $data['record1'] = $this->Hr_model->get_salary_structure_data();
		   foreach($data['record1'] as $r)
		   {
			   $data['record2'] = $this->Hr_model->get_salary_structure_details($r->sid);
		   }
		   $data['absent'] = $this->Hr_model->get_attendance_details();

		   $data['main_content'] = 'hr/emp_monthly_salary_add.php';
		   $this->load->view('includes/template', $data);
	   }*/


	function view_emp_monthly_salary_list()
	{
		$data['title'] = "Monthly Salary List";
		// $data['from'] = date('M-Y');
		$data['from'] = date('Y-m');
		// $data['to'] = ('Y-m-t');


		if ($this->input->post('from') != '') {
			$data['from'] = $this->input->post('from');
		}

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_emp_monthly_salary_list($data['from']);
		$data['main_content'] = 'hr/emp_monthly_salary_list.php';
		$this->load->view('includes/template', $data);
	}

	




	function add_emp_monthly_salary()
	{
		$data['title'] = "Add Monthly Salary";
		$this->load->model('Hr_model');
		$flag = $this->Hr_model->add_emp_monthly_salary();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_emp_monthly_salary_list');
		} else {
			$this->session->set_flashdata('warning', 'Name Already Exist');
			redirect('Hr/add_monthly_salary');
		}
	}

	function edit_emp_monthly_salary()
	{
		$data['title'] = "Edit Monthly Salary";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_emp_monthly_salary_by_id($id);
		$data['main_content'] = 'hr/emp_montly_salary_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_emp_monthly_salary()
	{
		$data['title'] = "Supplier Details";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$res = $this->Hr_model->update_emp_monthly_salary($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_emp_monthly_salary_list');
		}
	}
	function print_monthly_payslip()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_monthlypayslip_by_id($id);
		$data['record2'] = $this->Hr_model->get_monthly_salary_details($id);
		$this->load->view('hr/print/print_payslip.php', $data);
	}

	function print_monthly_record()
	{
		$data['from'] = date('Y-m');
		$data['to'] = ('Y-m-t');


		if ($this->input->post('from') != '') {
			$data['from'] = $this->input->post('from');
		}

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_emp_monthly_salary_list($data['from']);
		$this->load->view('hr/print/print_payslip_record.php', $data);

	}


	function export_monthly_record()
	{

		$data['from'] = date('Y-m');
		$data['to'] = ('Y-m-t');


		if ($this->input->post('from') != '') {
			$data['from'] = $this->input->post('from');
		}

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_emp_monthly_salary_list($data['from']);

		$this->load->view('hr/print/export_payslip_record.php', $data);
	}


	////////////////////////////////////////gratuaty-start/////////////////////////////////////////////
	function add_gratuity()
	{
		$data['title'] = "Gratuity Details";

		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();
		$this->load->model('Hr_model');
		$data['record1'] = $this->Hr_model->get_allowances_list();

		$data['main_content'] = 'hr/add_gratuity_details.php';
		$this->load->view('includes/template', $data);
	}
	function view_gratuity_list()
	{
		$data['title'] = "Gratuity Details List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_vehicle_list();
		$data['main_content'] = 'hr/gratuity_detail_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_gratuity_details()
	{
		$data['title'] = " Add Gratuity Details";
		$this->load->model('Hr_model');
		$flag = $this->Hr_model->add_vehicle_details();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_gratuity_list');
		} else {
			$this->session->set_flashdata('warning', 'Gratuity Details Name Already Exist');
			redirect('Hr/add_gratuity');
		}
	}

	function edit_gratuity_details()
	{
		$data['title'] = " Edit Gratuity Details";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_vehicle_details_by_id($id);
		$data['main_content'] = 'hr/edit_gratuity_details.php';
		$this->load->view('includes/template', $data);
	}

	function update_gratuity()
	{
		$data['title'] = "Update Gratuity Details";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$res = $this->Hr_model->update_vehicle_details($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_gratuity_list');
		}
	}
	function delete_gratuity_details()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_vehicle_data($id);
		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_gratuity_list');
	}



	///employee_corner
	//////////////////////////////employee corner //////////////////
	/////////////////////////////////leavev///////////////////////////
	function add_leave_corner_application()
	{
		$data['title'] = "Leave application";
		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();
		$data['main_content'] = 'hr/leave_corner_allocation_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_leave_corner_application_list()
	{
		$data['title'] = "Leave application";
		$id = $this->uri->segment('3');
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_leave_corner_list();
		// $data['records'] = $this->Hr_model->get_employee_leave_by_id($id);
		$data['record1'] = $this->Hr_model->leave_approval_list();
		$data['main_content'] = 'hr/leave_corner_allocation_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_leave_corner_application_data()
	{
		$data['title'] = "Leave application";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->leave_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_leave_corner_application');
		}
		$flag = $this->Hr_model->add_employee_leave_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_leave_corner_application_list');
		} else {
			$this->session->set_flashdata('warning', 'employee Company Name Already Exist');
			redirect('Hr/view_leave_corner_application_list');
		}
	}

	function edit_leave_corner_application()
	{
		$data['title'] = "Edit Leave application";
		$id = $this->uri->segment('3');

		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_leave_by_id($id);
		$data['file_records'] = $this->Hr_model->get_employee_leave_doc_id($id);
		$data['main_content'] = 'hr/leave_corner_allocation_edit.php';
		$this->load->view('includes/template', $data);
	}

	function update_leave_corner_application()
	{
		$data['title'] = "Edit Leave application";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->leave_errors(array_merge($this->input->post(), array('employee_id' => $this->input->post('employee_id_hidden'))))) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_leave_corner_application/' . $id);
		}
		$res = $this->Hr_model->update_employee_leave($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_leave_corner_application_list');
		}
	}
	function delete_leave_corner_application()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		if ($this->Hr_model->is_leave_approved($id)) {
			$this->session->set_flashdata('message', 'Approved Leave cannot be deleted.');
			$this->session->set_flashdata('message_type', 'danger');
		} else {
			$this->Hr_model->delete_leave_application($id);
			$this->session->set_flashdata('message', 'Record Delete Successfully');
			$this->session->set_flashdata('message_type', 'success');
		}
		redirect('Hr/view_leave_corner_application_list');
	}
	////////////////////////////////emd employee leave employee corner//////////////////////
	/// start resigignation///////////


	///////////////////////////////////////add_resignation////////////////////////////////////////////// 

	function add_regignation_corner()
	{
		$data['title'] = "Add Resignaion";

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->get_resignation_active_list();

		$data['main_content'] = 'hr/resignation_corner_emp_add.php';
		$this->load->view('includes/template', $data);
	}
	function view_emp_regignation_corner_list()
	{
		$data['title'] = "Resignation List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_regignation_corner_list();
		$data['main_content'] = 'hr/resignation_corner_emp_list.php';
		$this->load->view('includes/template', $data);
	}

	function add_emp_regignation_corner_data()
	{
		$data['title'] = "Add resignation";
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->resignation_errors($this->input->post())) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/add_regignation_corner');
		}
		$flag = $this->Hr_model->add_resignation();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_emp_regignation_corner_list');
		} else {
			$this->session->set_flashdata('warning', 'employee  Name Already Exist');
			redirect('Hr/add_regignation_corner');
		}
	}

	function edit_emp_regignation_corner()
	{
		$data['title'] = "Edit Resignation";
		$id = $this->uri->segment('3');

		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();

		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_employee_resigning_by_id($id);
		$data['file_records'] = $this->Hr_model->get_employee_document_doc_id($id);

		$data['main_content'] = 'hr/resignation_corner_emp_edit.php';
		$this->load->view('includes/template', $data);
	}
	function update_emp_regignation_corner()
	{
		$data['title'] = "Update Resignation";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		if ($errors = $this->Hr_model->resignation_errors(array_merge($this->input->post(), array('employee_id' => $this->input->post('employee_id_hidden'))), $id)) {
			$this->session->set_flashdata('message', implode(' ', $errors));
			$this->session->set_flashdata('message_type', 'danger');
			redirect('Hr/edit_emp_regignation_corner/' . $id);
		}
		$res = $this->Hr_model->update_resigning_application($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_emp_regignation_corner_list');
		}
	}
	/////////////////////////////// start approval setp///////////////////////////////////
	function approval_setup()
	{
		$data['title'] = "Approval Setup";

		$this->load->model('Users_model');
		$data['user_records'] = $this->Users_model->get_user_list();
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_approval_setup_list();

		$data['main_content'] = 'hr/approval_setup.php';
		$this->load->view('includes/template', $data);
	}
	function add_approve_data()
	{
		$data['title'] = "Approval Setup";
		$this->load->model('Hr_model');
		$flag = $this->Hr_model->add_approve_data();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/approval_setup');
		} else {
			$this->session->set_flashdata('warning', ' data Already Exist');
			redirect('Hr/approval_setup');
		}
	}

	///////////////////////////////////////start Advance Salary//////////////////////////////////////////

	function add_advance_salary()
	{
		$data['title'] = "Advance Salary";

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->get_user_list();

		$data['main_content'] = 'hr/add_advance_salary.php';
		$this->load->view('includes/template', $data);
	}
	function view_advance_salary_list()
	{
		$data['title'] = "Advance Salary List";
		$this->load->model('Hr_model');
		$data['records'] = $this->Hr_model->get_advance_salary_list();
		$data['main_content'] = 'hr/list_advance_salary.php';
		$this->load->view('includes/template', $data);
	}

	function add_advance_salary_details()
	{
		$data['title'] = " Add Advance Salary";
		$this->load->model('Hr_model');
		$flag = $this->Hr_model->add_advance_salary();
		if ($flag) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Hr/view_advance_salary_list');
		} else {
			$this->session->set_flashdata('warning', 'Record Already Exist');
			redirect('Hr/add_advance_salary');
		}
	}

	function edit_advance_salary()
	{
		$data['title'] = " Edit Advance Salary ";
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->get_user_list();
		$data['records'] = $this->Hr_model->get_advance_salary_list_by_id($id);
		$data['main_content'] = 'hr/edit_advance_salary.php';
		$this->load->view('includes/template', $data);
	}

	function update_advance_salary()
	{
		$data['title'] = "Update Advance Salary";
		$id = $this->input->post('id');
		$this->load->model('Hr_model');
		$res = $this->Hr_model->update_advance_salary($id);
		if ($res) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('Hr/view_advance_salary_list');
		}
	}
	function delete_advance_salary()
	{
		$id = $this->uri->segment('3');

		$this->load->model('Hr_model');
		$data['user_records'] = $this->Hr_model->delete_advance_salary($id);
		$this->session->set_flashdata('success', 'Delete Record Successfully');
		redirect('Hr/view_advance_salary_list');
	}


	public function delete_resignation_document()
{
    $doc_id = $this->input->post('doc_id');

    $file = $this->db->get_where('employee_resignation_documents', [
        'doc_id' => $doc_id
    ])->row();

    if ($file) {

        $path = FCPATH . 'public/uploaded_documents/' . $file->document_path;

        if (file_exists($path)) {
            unlink($path);
        }

        $this->db->where('doc_id', $doc_id);
        $this->db->delete('employee_resignation_documents');
    }

    echo 1;
}

public function add_monthly_salary_data()
{
    $this->load->model('Hr_model');

    // =======================
    // POST DATA
    // =======================
    $employee_ids   = $this->input->post('employee_ids');
    $effective_date = $this->input->post('effective_date');

    $basic_salary = $this->input->post('basic_salary');
    $allowances   = $this->input->post('allowances');
    $deductions   = $this->input->post('deductions');
    $overtime     = $this->input->post('overtime');
	$overtime_amt = $this->input->post('overtime_amt');
    $gross_salary = $this->input->post('gross_salary');
    $net_pay      = $this->input->post('net_pay');


    if (empty($employee_ids)) {
        $this->session->set_flashdata('error', 'No employees selected');
        redirect('Hr/add_monthly_salary');
    }


    // =======================
    // MONTH DETAILS
    // =======================
    if (empty($effective_date)) {
        $effective_date = date('Y-m');
    }

    $month = date('Y-m', strtotime($effective_date . '-01'));

    $start_date    = $month . '-01';
    $end_date      = date('Y-m-t', strtotime($start_date));
    $days_in_month = date('t', strtotime($start_date));


    foreach ($employee_ids as $emp_id)
    {

        // =======================
        // EMPLOYEE CHECK
        // =======================
        $emp = $this->Hr_model->get_employee_by_id($emp_id);

        if (!$emp) {
            continue;
        }


        // =======================
        // ATTENDANCE
        // Only Absent / Half Day entered
        // Other days considered Present
        // =======================
        $attendance = $this->Hr_model->get_attendance_details(
            $emp_id,
            $start_date,
            $end_date
        );


        $absent_days = isset($attendance->absent_count)
            ? (float)$attendance->absent_count
            : 0;

        $half_days = isset($attendance->half_count)
            ? (float)$attendance->half_count
            : 0;


        // Present calculation
        $present_days = $days_in_month - $absent_days - $half_days;


        // Payable days
        $payment_days = $present_days + ($half_days * 0.5);


        // Leave = Absent
        $leave_days = $absent_days;



        // =======================
        // SALARY VALUES FROM SCREEN
        // =======================
        $monthly_basic = isset($basic_salary[$emp_id])
            ? (float)$basic_salary[$emp_id]
            : 0;


        $total_allowance = isset($allowances[$emp_id])
            ? (float)$allowances[$emp_id]
            : 0;


        $total_deduction = isset($deductions[$emp_id])
            ? (float)$deductions[$emp_id]
            : 0;


      $overtime_hours = isset($overtime[$emp_id])
    ? (float)$overtime[$emp_id]
    : 0;

$overtime_amount = isset($overtime_amt[$emp_id])
    ? (float)$overtime_amt[$emp_id]
    : 0;



        $gross = isset($gross_salary[$emp_id])
            ? (float)$gross_salary[$emp_id]
            : ($monthly_basic + $total_allowance + $overtime_amt);



        $net = isset($net_pay[$emp_id])
            ? (float)$net_pay[$emp_id]
            : ($gross - $total_deduction);



        // =======================
        // INSERT SALARY
        // =======================
        $data = array(

            'emp_id'          => $emp_id,
            'salary_month'    => $start_date,

            'working_days'    => $days_in_month,

            // Attendance
            'present_days'    => $present_days,
            'half_days'       => $half_days,
            'absent_days'     => $absent_days,
            'payment_days'    => $payment_days,
            'leave_days'      => $leave_days,


            // Salary
            'basic_salary'    => $monthly_basic,
            'total_allowance' => $total_allowance,
            'total_deduction' => $total_deduction,

           'overtime'     => $overtime_hours,
'overtime_amt' => $overtime_amount,
            'gross_salary'    => $gross,
            'net_salary'      => $net,


            'created_data'    => date('Y-m-d H:i:s')
        );


        log_message('debug',
            'SALARY INSERT : '.print_r($data,true)
        );


        $this->db->insert(
            'employee_monthly_salary',
            $data
        );

    }


    $this->session->set_flashdata(
        'success',
        'Salary generated successfully'
    );

    redirect('Hr/view_emp_monthly_salary_list');
}
	///////////////////////////////////////////End advance salary//////////////////////////////////////////


}
