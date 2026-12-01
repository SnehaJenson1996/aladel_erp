<?php
class Hr_model extends CI_Model
{


	/////////////////  allowance & deductions start  ///////////////////
	function add_allowances_data()
	{
		$data = array(
			'allowance_type' => $this->input->post('allowance_type'),
			'allowance_name' => $this->input->post('allowance_name'),
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),
		);
		$this->db->insert('allowance_master', $data);
		$insert_id = $this->db->insert_id();
		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'allowance_master', 'sno', $insert_id);
		}
		return $insert_id;
	}

	function update_allowances($id)
	{
		$data = array(
			'allowance_type' => $this->input->post('allowance_type'),
			'allowance_name' => $this->input->post('allowance_name'),
		);
		$this->db->where('sno', $id);
		$this->db->update('allowance_master', $data);
		if ($id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'allowance_master', 'sno', $id);
		}
		return $id;
	}
	function get_allowances_by_id($id)
	{
		$query = $this->db->query("select * from allowance_master where sno='$id'");
		return $query->result();
	}

	function get_allowances_list()
	{
		$query = $this->db->query("SELECT * FROM allowance_master ORDER BY allowance_type, allowance_name");
		return $query->result();
	}


	// Used by a salary structure or a generated monthly salary
	function is_allowance_used($id)
	{
		return $this->db->where('allowance_id', (int) $id)->count_all_results('salary_structure_details') > 0
			|| $this->db->where('allowance_id', (int) $id)->count_all_results('employee_monthly_salary_details') > 0;
	}

	function delete_allowance($id)
	{
		$this->db->where('sno', $id);
		$this->db->delete('allowance_master');
	}
	/////////////////  employee_leave start  ///////////////////

	// Rules shared by add and edit leave; returns error messages
	function leave_errors($input)
	{
		$text = function ($key) use ($input) {
			return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
		};
		$errors = array();
		$from = $text('start_date');
		$to = $text('end_date');
		// the add and edit forms name this field differently
		$joined = $text('last_date') !== '' ? $text('last_date') : $text('joindate_fromlastLeave');

		if ($from === '' || $to === '') {
			$errors[] = 'Leave From and Leave To are required.';
		} elseif (strtotime($to) < strtotime($from)) {
			$errors[] = 'Leave To cannot be before Leave From.';
		}
		if ($to !== '' && $joined !== '' && strtotime($joined) < strtotime($to)) {
			$errors[] = 'Joining Date From Last Leave cannot be before Leave To.';
		}
		if ($text('replcement') !== '' && $text('replcement') === $text('employee_id')) {
			$errors[] = 'Charge Handed To cannot be the same Employee.';
		}
		return $errors;
	}

	// The most recent approval entry decides the status
	function is_leave_approved($leave_id)
	{
		$row = $this->db->query("SELECT leave_status FROM leave_approval WHERE approval_leave_id = ? ORDER BY app_id DESC LIMIT 1", array((int) $leave_id))->row();
		return $row && (int) $row->leave_status === 1;
	}

	// Approved leaves with no rejoining recorded; $jid keeps that record's own leave in the list
	function get_open_leaves($employee_id = null, $jid = 0)
	{
		$sql = "SELECT l.leave_id, l.employee_id, l.leave_code, l.start_date, l.end_date
			FROM employee_leave l
			JOIN leave_approval a ON a.app_id = (SELECT MAX(app_id) FROM leave_approval WHERE approval_leave_id = l.leave_id)
			WHERE a.leave_status = 1 AND l.employee_id IS NOT NULL
			AND NOT EXISTS (SELECT 1 FROM employee_joining j WHERE j.leave_id = l.leave_id AND j.jid <> ?)";
		$params = array((int) $jid);
		if ($employee_id) {
			$sql .= " AND l.employee_id = ?";
			$params[] = (int) $employee_id;
		}
		return $this->db->query($sql . " ORDER BY l.start_date DESC", $params)->result();
	}

	// Employees whose approved leave covers today and who have not rejoined
	function get_on_leave_employee_ids()
	{
		$today = date('Y-m-d');
		$ids = array();
		foreach ($this->get_open_leaves() as $leave) {
			if ($leave->start_date <= $today && $leave->end_date >= $today) {
				$ids[] = (int) $leave->employee_id;
			}
		}
		return $ids;
	}

	// Rules for add ($jid = 0) and edit joining
	function joining_errors($input, $jid = 0)
	{
		$employee_id = (int) (isset($input['employee_id']) ? $input['employee_id'] : 0);
		$type = isset($input['joining_type']) ? $input['joining_type'] : '';
		$date = isset($input['joining_date']) ? $input['joining_date'] : '';
		$leave_id = (int) (isset($input['leave_id']) ? $input['leave_id'] : 0);

		if (!$employee_id || $type === '' || $date === '') {
			return array('Employee, Joining Date and Joining Type are required.');
		}

		$current = $jid ? $this->db->get_where('employee_joining', array('jid' => (int) $jid))->row() : null;

		if ($type !== 'Resuming After Leave') {
			// only a return from leave may be a second joining record
			if (!$jid && $this->db->where('employee_id', $employee_id)->count_all_results('employee_joining') > 0) {
				return array('This employee already has a joining record. Use Resuming After Leave.');
			}
			return array();
		}

		if (!$leave_id) {
			// records saved before leaves were linked stay editable
			if ($current && $current->joining_type === $type && !$current->leave_id) {
				return array();
			}
			return array('Select the approved leave this employee is resuming from.');
		}
		foreach ($this->get_open_leaves($employee_id, $jid) as $leave) {
			if ((int) $leave->leave_id === $leave_id) {
				return strtotime($date) < strtotime($leave->start_date)
					? array('Joining Date cannot be before the leave starts.')
					: array();
			}
		}
		return array('The selected leave is not an approved, open leave of this employee.');
	}
	function add_employee_leave_data()
	{

		$prifix = 'LV';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix, 'leave_code', 'employee_leave', 3) + 1;
		$digit = sprintf("%1$04d", $num);
		$LA_code = $prifix . $digit;

		$data = array(
			'employee_id' => $this->input->post('employee_id'),
			'leave_code' => $LA_code,
			'leave_type' => $this->input->post('ltype_id'),
			'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
			'end_date' => date('Y-m-d', strtotime($this->input->post('end_date'))),
			'reason' => $this->input->post('reason'),
			'replcement' => $this->input->post('replcement'),
			'application_date' => date('Y-m-d', strtotime($this->input->post('application_date'))),
			'outside_contact' => $this->input->post('outside_contact'),
			'joindate_fromlastLeave' => date('Y-m-d', strtotime($this->input->post('last_date'))),
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),
		);

		// Check if the record already exists
		$this->db->where('employee_id', $data['employee_id']);
		$this->db->where('start_date', $data['start_date']);
		$this->db->where('end_date', $data['end_date']);
		$query = $this->db->get('employee_leave');

		if ($query->num_rows() > 0) {
			// Record already exists, display flash message
			$this->session->set_flashdata('error', 'Leave record already exists for the selected employee and dates.');
		} else {
			// Record does not exist, insert into the database
			$this->db->insert('employee_leave', $data);
			$insert_id = $this->db->insert_id();
		}


		/////////////////// file upload ////////////////////
		if ($insert_id && !empty($_FILES["documents"]["name"][0])) {

    $allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");

    for ($i = 0; $i < count($_FILES['documents']["name"]); $i++) {

        if (!empty($_FILES['documents']["name"][$i])) {

            $temp = explode(".", $_FILES["documents"]["name"][$i]);
            $extension = strtolower(end($temp));

            if ($_FILES["documents"]["size"][$i] < 15728640 && in_array($extension, $allowedExts)) {

                if ($_FILES["documents"]["error"][$i] == 0) {

                    $file_tmp = $_FILES["documents"]["tmp_name"][$i];

                    $file_name = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['documents']['name'][$i]);

                    $upload_path = FCPATH . 'public/uploaded_documents/';

                    if (!is_dir($upload_path)) {
                        mkdir($upload_path, 0777, true);
                    }

                    move_uploaded_file($file_tmp, $upload_path . $file_name);

                    $data1 = array(
                        'leave_id' => $insert_id,
                        'employee_id' => $this->session->userdata('user_id'),
                        'document_path' => $file_name,
                    );

                    $this->db->insert('employee_leave_documents', $data1);
                }
            }
        }
    }
}
		$user_se_id = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'employee_leave', 'leave_id', $insert_id);

		return $insert_id;
	}

	function update_employee_leave($id)
	{
		$data_leave = array(
			'employee_id' => $this->input->post('employee_id'),
			'leave_type' => $this->input->post('leave_type'),
			'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
			'end_date' => date('Y-m-d', strtotime($this->input->post('end_date'))),
			'reason' => $this->input->post('reason'),
			'replcement' => $this->input->post('replcement'),
			// 'application_date' => date('Y-m-d', strtotime($this->input->post('application_date'))),
			'joindate_fromlastLeave' => date('Y-m-d', strtotime($this->input->post('joindate_fromlastLeave'))),
			'outside_contact' => $this->input->post('outside_contact'),
		);

		$this->db->where('leave_id', $id);
		$this->db->update('employee_leave', $data_leave);

		

		/////////////////// file upload ////////////////////
		if ($id) {
			if ($_FILES["documents"]) {
				$allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
				for ($i = 0; $i < count($_FILES['documents']["name"]); $i++) {
					if ($_FILES['documents']["name"][$i] != '') {
						$data['file_name'] = $_FILES["documents"]["name"][$i];

						$fname = $_FILES["documents"]["name"][$i];
						$temp = explode(".", $_FILES["documents"]["name"][$i]);
						$extension = end($temp);
						$other_file = '';
						if (($_FILES["documents"]["size"][$i] < 15728640) && in_array($extension, $allowedExts)) {
							if ($_FILES["documents"]["error"][$i] > 0) {
								$this->session->set_flashdata('error', 'Failed to upload - Please check file size and file format');
							} else {
								$timestamp1 = time();
								$file_tmp = $_FILES["documents"]["tmp_name"][$i];
								$other_file = $timestamp1 . "_" . $_FILES['documents']['name'][$i];
move_uploaded_file($file_tmp, FCPATH . 'public/uploaded_documents/' . $other_file);
								$data1 = array(
									'leave_id' => $id,
									'employee_id' => $this->input->post('employee_id'),
									'document_path' => $other_file,
								);
								$this->db->insert('employee_leave_documents', $data1);
							}
						}
					}
				}
			}
		}
		// Log entry
		if ($id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_leave', 'leave_id', $id);
		}

		return $id;
	}

	// function get_employee_leave_by_id($id)
	// {
	// 	$query = $this->db->query("select  j.*, u.*,u.user_name as name from employee_leave j, users u where j.employee_id=u.user_id AND leave_id='$id'  order by application_date desc ");
	// 	return $query->result();
	// }

function get_employee_leave_by_id($id)
{
    $this->db->select('
        j.*,
        u.employee_name as employee_name,
        r.employee_name as replacement_name
    ');

    $this->db->from('employee_leave j');

    // Main employee
    $this->db->join('employee_master u', 'u.employee_id = j.employee_id', 'left');

    // Replacement employee
    $this->db->join('employee_master r', 'r.employee_id = j.replcement', 'left');

    $this->db->where('j.leave_id', $id);

    return $this->db->get()->row();
}


	function get_employee_leave_doc_id($id)
	{
		$query = $this->db->query("select  * from employee_leave_documents  where leave_id='$id' ");
		return $query->result();
	}

	// function get_employee_leave_list()
	// {
	// 	$query = $this->db->query("select  la.*,j.*, u.user_name as name,u.user_id from employee_leave j, leave_approval la, users u where j.employee_id=u.user_id  and la.leave_id=j.leave_id order by application_date desc ");
	// 	return $query->result();
	// }
	function get_employee_leave_list()
	{
		$query = $this->db->query("
        SELECT * 
        FROM employee_leave AS e 
        JOIN employee_master AS u ON e.employee_id = u.employee_id 
        LEFT JOIN leave_approval AS la ON e.leave_id = la.approval_leave_id 
        ORDER BY e.application_date DESC
    ");
		return $query->result();
	}

	function get_leave_approval_list()
	{
		$query = $this->db->query("select * from leave_approval ");
		return $query->result();
	}

	function delete_leave_application($id)
	{
		$this->db->where('approval_leave_id', $id);
		$this->db->delete('leave_approval');
		$this->db->where('leave_id', $id);
		$this->db->delete('employee_leave');
	}

	/////////////////////////approval////////////////////////////////////////////////////

	public function add_approval_leave()
{
    $data = array(
        'approval_leave_id' => $this->input->post('hide_leave_id'),
        'approved_date' => date('Y-m-d', strtotime($this->input->post('approve_date'))),
        'leave_status' => $this->input->post('leave_status'),
        'approve_start_date' => date('Y-m-d', strtotime($this->input->post('approve_start_date'))),
        'approve_end_date' => date('Y-m-d', strtotime($this->input->post('approve_end_date'))),
        'remark' => $this->input->post('approve_remark'),
        'admin_md' => $this->input->post('approve_admin'),
        'hr' => $this->input->post('approve_hr'),
    );

    // 1. INSERT approval history (log)
    $this->db->insert('leave_approval', $data);
    $insert_id = $this->db->insert_id();

    // 2. UPDATE main leave record (IMPORTANT FIX)
    $leave_id = $this->input->post('hide_leave_id');

    // $update = array(
    //     'leave_status' => $this->input->post('leave_status')
    // );

    // $this->db->where('leave_id', $leave_id);
    // $this->db->update('employee_leave', $update);

    // log
    if ($insert_id) {
        $user_se_id = $this->session->userdata('user_id');
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        add_log_entry($user_se_id, 2, $page_name[1], 'leave_approval', 'app_id', $insert_id);
    }

    return $insert_id;
}
	public function leave_approval_list()
	{
		$query = $this->db->query("SELECT * FROM leave_approval ORDER BY approved_date DESC ");
		return $query->result();
	}

	public function leave_hr_admin_list()
	{
		$query = $this->db->query("
        SELECT 
            a.*,
            u1.user_name AS hr_user_name, 
            u1.user_id AS hr_user_id, 
            u2.user_name AS admin_md_user_name, 
            u2.user_id AS admin_md_user_id
        FROM approval_setup a
        JOIN users u1 ON a.approve_hr = u1.user_id
        JOIN users u2 ON a.approve_admin_md = u2.user_id and approve_type='Leave'
    ");
		return $query->result();
	}


	/////////////////  Joining start  ///////////////////
	function add_joining_application_data()
	{
		$prifix = 'JA';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix, 'joining_code	', 'employee_joining', 3) + 1;
		$digit = sprintf("%1$04d", $num);
		$JA_code = $prifix . $digit;


		$data = array(
			'employee_id' => $this->input->post('employee_id'),
			'joining_code' => $JA_code,
			'leave_id' => $this->input->post('joining_type') === 'Resuming After Leave' ? ((int) $this->input->post('leave_id') ?: null) : null,
			'joining_type' => $this->input->post('joining_type'),
			'joining_date' => date('Y-m-d', strtotime($this->input->post('joining_date'))),
			'offer_letter' => $this->input->post('offer_letter'),
			'remark' => $this->input->post('remark'),
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),
		);
		$this->db->insert('employee_joining', $data);
		$insert_id = $this->db->insert_id();
		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_joining', 'jid', $insert_id);
		}
		return $insert_id;
	}

	function update_joining_application($id)
	{
		$data = array(
			'employee_id' => $this->input->post('employee_id_hidden'),
			'joining_type' => $this->input->post('joining_type'),
			'leave_id' => $this->input->post('joining_type') === 'Resuming After Leave' ? ((int) $this->input->post('leave_id') ?: null) : null,
			'joining_date' => date('Y-m-d', strtotime($this->input->post('joining_date'))),
			'offer_letter' => $this->input->post('offer_letter'),
			//'created_by'  => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),

		);
		$this->db->where('jid', $id);
		$this->db->update('employee_joining', $data);
		if ($id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_joining', 'jid', $id);
		}
		return $id;
	}
public function get_employee_joining_by_id($id)
{
    $this->db->select('j.*, e.*, d.designation_name, COALESCE(e.employee_name, j.employee_id) as user_name');
    $this->db->from('employee_joining j');
    $this->db->join('employee_master e', 'j.employee_id = e.employee_id', 'left');
    $this->db->join('designation_master d', 'e.designation_id = d.id', 'left');
    $this->db->where('j.jid', $id);

    return $this->db->get()->row();
}

	// function get_employee_joining_list()
	// {
	// 	$query = $this->db->query("select j.*, u.user_name as name from employee_joining j, users u where j.employee_id=u.user_id order by joining_date desc ");
	// 	return $query->result();
	// }

	public function get_employee_joining_list()
{
    $this->db->select('j.*, e.employee_name as name, l.leave_code');
    $this->db->from('employee_joining j');
    $this->db->join('employee_master e', 'j.employee_id = e.employee_id', 'left');
    $this->db->join('employee_leave l', 'j.leave_id = l.leave_id', 'left');
    $this->db->order_by('j.joining_date', 'desc');
    return $this->db->get()->result();
}
	function get_joining_new_list()
{
    $query = $this->db->query("
        SELECT employee_id, employee_name, user_code
        FROM employee_master
        WHERE employee_id NOT IN (
            SELECT employee_id
            FROM employee_joining
            WHERE employee_id IS NOT NULL
        )
        OR employee_id IN (
            SELECT l.employee_id
            FROM employee_leave l
            JOIN leave_approval a ON a.app_id = (SELECT MAX(app_id) FROM leave_approval WHERE approval_leave_id = l.leave_id)
            WHERE a.leave_status = 1 AND l.employee_id IS NOT NULL
            AND NOT EXISTS (SELECT 1 FROM employee_joining j WHERE j.leave_id = l.leave_id)
        )
        ORDER BY employee_name ASC
    ");
    return $query->result();
}



	function delete_joining_application($id)
	{
		$this->db->where('jid', $id);
		$this->db->delete('employee_joining');
	}

	//////////////////////////////////////////function start resignation application//////////////////

	// Notice period is always Last Working Date minus Resignation Date
	function notice_days($from, $to)
	{
		return (int) round((strtotime(date('Y-m-d', strtotime($to))) - strtotime(date('Y-m-d', strtotime($from)))) / 86400);
	}

	// Rules shared by add ($id = 0) and edit resignation
	function resignation_errors($input, $id = 0)
	{
		$text = function ($key) use ($input) {
			return isset($input[$key]) && is_scalar($input[$key]) ? trim((string) $input[$key]) : '';
		};
		$employee_id = (int) $text('employee_id');
		$from = $text('resignation_date');
		$to = $text('last_working_date');
		$errors = array();

		if (!$employee_id) {
			$errors[] = 'Employee Name is required.';
		}
		if ($from === '') {
			$errors[] = 'Resignation Date is required.';
		}
		if ($to === '') {
			$errors[] = 'Effective Last Working Date is required.';
		}
		if ($from !== '' && $to !== '' && $this->notice_days($from, $to) < 0) {
			$errors[] = 'Effective Last Working Date cannot be earlier than the Resignation Date.';
		}

		// older duplicates stay editable while the employee is unchanged
		$current = $id ? $this->db->get_where('employee_resignation', array('resig_id' => (int) $id))->row() : null;
		if ($employee_id && (!$current || (int) $current->employee_id !== $employee_id)) {
			$this->db->where('employee_id', $employee_id)->where('resig_id !=', (int) $id);
			if ($this->db->count_all_results('employee_resignation') > 0) {
				$errors[] = 'Resignation already exists for this Employee.';
			}
		}
		return $errors;
	}

	// Documents for the print checklist and the date the employee last returned from leave
	function get_last_rejoining_date($employee_id)
	{
		$row = $this->db->select('joining_date')->where('employee_id', (int) $employee_id)
			->where('joining_type', 'Resuming After Leave')->order_by('joining_date', 'desc')->limit(1)
			->get('employee_joining')->row();
		return $row ? $row->joining_date : null;
	}

	public function add_resignation()
	{

		$prifix = 'RA';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix, 'resign_code	', 'employee_resignation', 3) + 1;
		$digit = sprintf("%1$04d", $num);
		$RA_code = $prifix . $digit;



		$data = array(
			'employee_id' => $this->input->post('employee_id'),
			'resign_code' => $RA_code,
			'resignation_date' => date('Y-m-d', strtotime($this->input->post('resignation_date'))),
			'last_working_date' => date('Y-m-d', strtotime($this->input->post('last_working_date'))),
			'notice_days' => $this->notice_days($this->input->post('resignation_date'), $this->input->post('last_working_date')),
			'reason' => $this->input->post('reason'),
		);

		$this->db->insert('employee_resignation', $data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			if (!empty($_FILES["documents_res"]["name"][0])) {

    $allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
    $upload_path = FCPATH . 'public/uploaded_documents/';

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    foreach ($_FILES['documents_res']["name"] as $key => $filename) {

        if (!empty($filename)) {

            $temp = explode(".", $filename);
            $extension = strtolower(end($temp));

            if (in_array($extension, $allowedExts)) {

                $file_tmp = $_FILES["documents_res"]["tmp_name"][$key];

                $other_file = time() . "_" . rand(1000,9999) . "_" . $filename;

                move_uploaded_file($file_tmp, $upload_path . $other_file);

                $data1 = array(
                    'resig_id' => $insert_id,
                    'employee_id' => $this->input->post('employee_id'),
                    'document_name' => $this->input->post('document_types')[$key],
                    'document_path' => $other_file,
                );

                $this->db->insert('employee_resignation_documents', $data1);
            }
        }
    }
}
		}

		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'employee_resignation', 'resig_id', $insert_id);
		}
		return $insert_id;
	}

	function update_resigning_application($id)
	{
		$data = array(
			'employee_id' => $this->input->post('employee_id'),
			'resignation_date' => date('Y-m-d', strtotime($this->input->post('resignation_date'))),
			'last_working_date' => date('Y-m-d', strtotime($this->input->post('last_working_date'))),
			'notice_days' => $this->notice_days($this->input->post('resignation_date'), $this->input->post('last_working_date')),
			'reason' => $this->input->post('reason'),
		);

		$this->db->where('resig_id', $id);
		$res = $this->db->update('employee_resignation', $data);

		if ($id) {
			if (!empty($_FILES["documents_res"]["name"][0])) {

    $allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
    $upload_path = FCPATH . 'public/uploaded_documents/';

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    foreach ($_FILES['documents_res']["name"] as $key => $filename) {

        if (!empty($filename)) {

            $temp = explode(".", $filename);
            $extension = strtolower(end($temp));

            if (in_array($extension, $allowedExts)) {

                $file_tmp = $_FILES["documents_res"]["tmp_name"][$key];

                $other_file = time() . "_" . rand(1000,9999) . "_" . $filename;

                move_uploaded_file($file_tmp, $upload_path . $other_file);

                $data1 = array(
                    'resig_id' => $id,
                    'employee_id' => $this->input->post('employee_id'),
                    'document_name' => $this->input->post('document_types')[$key],
                    'document_path' => $other_file,
                );

                $this->db->insert('employee_resignation_documents', $data1);
            }
        }
    }
}
		}

		if ($res) {
			// Log the update operation
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_resignation', 'resig_id', $id);

			return true;
		} else {
			// Handle the case where the update operation fails
			return false;
		}
	}


	function get_employee_resignation_list()
{
    $this->db->select('r.*, u.employee_name as name');
    $this->db->from('employee_resignation r');
    $this->db->join('employee_master u', 'r.employee_id = u.employee_id', 'inner');
    $this->db->order_by('r.resignation_date', 'desc');
    $query = $this->db->get();
    return $query->result();
}



	function get_employee_document_doc_id($id)
	{
		$query = $this->db->query("select  * from employee_resignation_documents  where resig_id='$id' ");
		return $query->result();
	}


	function get_resignation_active_list()
	{
		$query = $this->db->query("
        SELECT *, employee_id
        FROM employee_master
        WHERE employee_id NOT IN (
            SELECT employee_id
            FROM employee_resignation
        )
        ORDER BY employee_name
    ");
		return $query->result();
	}


	// function get_employee_resigning_by_id($id)
	// {
	// 	$query = $this->db->query("SELECT r.*, u.*, u.joining_date as jdate
	// 							   FROM employee_resignation AS r
	// 							   INNER JOIN users AS u 
	// 							   WHERE resig_id = '$id'
	// 							   ORDER BY r.resignation_date DESC");

	// 	return $query->result();
	// }

function get_employee_resigning_by_id($id)
{
    $this->db->select('r.*, u.*, u.joining_date as jdate, d.designation_name');
    $this->db->from('employee_resignation r');

    $this->db->join('employee_master u', 'r.employee_id = u.employee_id', 'inner');

    $this->db->join('designation_master d', 'u.designation_id = d.id', 'left');

    $this->db->where('r.resig_id', $id);

    $query = $this->db->get();

    return $query->row();
}
	function delete_resignation_application($id)
	{
		$this->db->where('resig_id', $id);
		$this->db->delete('employee_resignation');
	}

	///this is new inseration passport relese data/////////////////////////////////////////////////////

	// Only employees with a passport on file can have it released
	function get_passport_employees()
	{
		return $this->db->query("SELECT * FROM employee_master WHERE TRIM(COALESCE(passport_number, '')) <> '' ORDER BY employee_name")->result();
	}

	// Rules shared by add ($id = 0) and edit passport release
	function passport_release_errors($input, $id = 0)
	{
		$employee_id = (int) (!empty($input['user_id']) ? $input['user_id'] : (isset($input['employee_id_hidden']) ? $input['employee_id_hidden'] : 0));
		$out = isset($input['outdate']) ? $input['outdate'] : '';
		$in = isset($input['indate']) ? $input['indate'] : '';
		$today = date('Y-m-d');

		$employee = $employee_id ? $this->get_employee_by_id($employee_id) : null;
		if (!$employee) {
			return array('Select an Employee.');
		}

		$errors = array();
		if (!$id && trim((string) $employee->passport_number) === '') {
			$errors[] = 'This employee has no passport on file.';
		}
		if ($out === '' || $in === '') {
			$errors[] = 'Passport Release Date and Return Date are required.';
		} elseif (strtotime($in) < strtotime($out)) {
			$errors[] = 'Return Date cannot be before Passport Release Date.';
		}

		// editing a finished release must stay possible while a newer one is open
		if (!$id || ($in !== '' && date('Y-m-d', strtotime($in)) >= $today)) {
			$this->db->where('emp_id', $employee_id)->where('status', 'passport release')
				->where('indate >=', $today)->where('emp_docId !=', (int) $id);
			if ($this->db->count_all_results('employee_document_details') > 0) {
				$errors[] = 'Passport already released, not yet returned.';
			}
		}
		return $errors;
	}

	function add_passport_release()
	{
		// passport details always come from the employee record
		$employee = $this->get_employee_by_id($this->input->post('user_id'));
		$date = function ($value) {
			return !empty($value) && $value !== '0000-00-00' ? $value : null;
		};
		$data = array(
			'emp_id' => $this->input->post('user_id'),
			'document_name' => 'passport',
			'status' => 'passport release',
			'document_number' => $employee->passport_number,
			'issue_date' => $date($employee->passport_issue_date),
			'expiry_date' => $date($employee->passport_expiry_date),
			'outdate' => date('Y-m-d', strtotime($this->input->post('outdate'))),
			'indate' => date('Y-m-d', strtotime($this->input->post('indate'))),
			'posession' => $this->input->post('location'),
			'reason' => $this->input->post('reason'),
			'remark ' => $this->input->post('remark'),
		);
		$this->db->insert('employee_document_details', $data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'employee_document_details', 'emp_docId', $insert_id);
		}
		return $insert_id;
	}

	function update_passport_re($id)
	{
		$data = array(
			'emp_id' => $this->input->post('employee_id_hidden'),
			'document_name' => 'passport',
			'status' => 'passport release',
			'outdate' => date('Y-m-d', strtotime($this->input->post('outdate'))),
			'indate' => date('Y-m-d', strtotime($this->input->post('indate'))),
			'posession' => $this->input->post('location'),
			'reason' => $this->input->post('reason'),
			'remark' => $this->input->post('remark'),
		);

		$this->db->where('emp_docId', $id);
		$res = $this->db->update('employee_document_details', $data);

		if ($res) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_document_details', 'emp_docId', $id);
			return true;
		} else {
			return false;
		}
	}


	function get_passport_release_list()
	{
		$query = $this->db->query("SELECT e.*, u.* FROM employee_document_details AS e JOIN employee_master AS u ON e.emp_id = u.employee_id WHERE e.status = 'passport release' ORDER BY e.emp_docId DESC ");
		return $query->result();
	}
	function get_passport_release_list_by_id($id)
{
    $query = $this->db->query("
        SELECT e.*, u.*, e.remark as rem 
        FROM employee_document_details AS e 
        JOIN employee_master AS u ON e.emp_id = u.employee_id 
        WHERE e.status = 'passport release' 
          AND e.emp_docId = '$id'
        ORDER BY e.emp_docId DESC 
        LIMIT 1
    ");
    
    return $query->row(); // <-- return single object
}




	function get_user_record_by_id($id)
	{
		$query = $this->db->query("SELECT u.*, e.* FROM users u JOIN employee_document_details e ON u.user_id = e.emp_id WHERE e.emp_docId = '$id' AND document_name ='passport' ORDER BY emp_docId DESC LIMIT 1");
		return $query->result();
	}



	function delete_passport_release($id)
	{
		$this->db->where('emp_docId', $id);
		$this->db->delete('employee_document_details');
	}
	///////////////////////////////////////////start overtime form model /////////////////////////////////

	// Rules shared by add ($id = 0) and edit overtime
	function overtime_errors($input, $id = 0)
	{
		$text = function ($key) use ($input) {
			return isset($input[$key]) && is_scalar($input[$key]) ? trim((string) $input[$key]) : '';
		};
		$employee_id = (int) $text('employee_id');
		$date = $text('date_ot') !== '' ? date('Y-m-d', strtotime($text('date_ot'))) : '';
		// the add form posts 'ot', the edit form 'overtime'
		$hours = $text('ot') !== '' ? $text('ot') : $text('overtime');
		$errors = array();

		if (!$employee_id) {
			$errors[] = 'Employee Name is required.';
		}
		if ($date === '') {
			$errors[] = 'Date is required.';
		} elseif ($date > date('Y-m-d')) {
			$errors[] = 'Overtime Date cannot be in future.';
		}
		if ($hours === '') {
			$errors[] = 'Overtime (Hours) is required.';
		} elseif (!is_numeric($hours) || (float) $hours <= 0) {
			$errors[] = 'Overtime Hours must be a number greater than zero.';
		} elseif ((float) $hours > 24) {
			$errors[] = 'Overtime Hours cannot be more than 24.';
		}

		if (!$employee_id || $date === '') {
			return $errors;
		}

		$this->db->where('employee_id', $employee_id)->where('date_ot', $date)->where('emp_oid !=', (int) $id);
		if ($this->db->count_all_results('employee_overtime') > 0) {
			$errors[] = 'Overtime already added for this Employee on this Date.';
		}

		// attendance decides; with none recorded, fall back to approved leave
		$attendance = $this->db->select('attendence')->where('employee_id', $employee_id)->where('Attendance_date', $date)
			->get('employee_attendance')->row();
		if ($attendance) {
			if ($attendance->attendence === 'absent') {
				$errors[] = 'Employee was Absent on this Date, Overtime not allowed.';
			}
		} elseif ($this->is_on_approved_leave($employee_id, $date)) {
			$errors[] = 'Employee was on Leave on this Date, Overtime not allowed.';
		}
		return $errors;
	}

	// Approved leave covering the date, unless the employee had already rejoined by then
	function is_on_approved_leave($employee_id, $date)
	{
		return (bool) $this->db->query("SELECT l.leave_id FROM employee_leave l
			JOIN leave_approval a ON a.app_id = (SELECT MAX(app_id) FROM leave_approval WHERE approval_leave_id = l.leave_id)
			WHERE a.leave_status = 1 AND l.employee_id = ? AND ? BETWEEN l.start_date AND l.end_date
			AND NOT EXISTS (SELECT 1 FROM employee_joining j WHERE j.leave_id = l.leave_id AND j.joining_date <= ?)",
			array((int) $employee_id, $date, $date))->row();
	}

	function add_emp_overtime_data()
	{
		 $data = array(
			'employee_id' => $this->input->post('employee_id'),
			'date_ot' => date('Y-m-d', strtotime($this->input->post('date_ot'))),
			'overtime' => $this->input->post('ot'),
			// 'ot_type' => $this->input->post('ot_type'),     
			'remark' => $this->input->post('remark'),
		);


		// Check if a record with the same employee ID and overtime date already exists
		$this->db->where('employee_id', $data['employee_id']);
		$this->db->where('date_ot', $data['date_ot']);
		$query = $this->db->get('employee_overtime');

		if ($query->num_rows() > 0) {
			// Record already exists, display flash message
			$this->session->set_flashdata('error', 'Employee overtime record already exists.');
			return false;
		} else {
			// Record does not exist, insert into the database
			$this->db->insert('employee_overtime', $data);
			$insert_id = $this->db->insert_id();

			if ($insert_id) {
				$user_se_id = $this->session->userdata('user_id');
				$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
				$ci = get_instance();
				$ci->load->helper('log');
				$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'employee_overtime', 'emp_oid', $insert_id);
			}
			return $insert_id;
		}
	}



	function update_emp_overtime($id)
	{
		$data = array(
'employee_id' => $this->input->post('employee_id'),		
	'date_ot' => date('Y-m-d', strtotime($this->input->post('date_ot'))),
			'overtime' => $this->input->post('overtime'),
			// 'ot_type' => $this->input->post('ot_type'),     
			'remark' => $this->input->post('remark'),
		);



		$this->db->where('emp_oid', $id);
		$res = $this->db->update('employee_overtime', $data);

		if ($res) {
			// Log the update operation
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_overtime', 'emp_oid', $id);

			return true;
		} else {
			// Handle the case where the update operation fails
			return false;
		}
	}


	function get_emp_overtime_list()
	{
		$query = $this->db->query("select r.*, u.employee_name as name from employee_overtime r, employee_master u where r.employee_id=u.employee_id order by date_ot desc ");
		return $query->result();
	}

	function get_emp_overtime_by_id($id)
	{
		$query = $this->db->query("SELECT o.*, u.*,o.remark as rem
								   FROM employee_overtime AS o
								    JOIN employee_master AS u ON o.employee_id = u.employee_id
								   WHERE emp_oid = '$id'
								   ORDER BY o.date_ot DESC");

		 return $query->row();
	}

	

	function delete_emp_overtime($id)
	{
		$this->db->where('emp_oid', $id);
		$this->db->delete('employee_overtime');
	}
	//////////////////////////////////////start attendance/////////////////////////////////////////////
	// First joining date: the Joining Application if there is one, otherwise the employee record
	function get_employee_joining_date($employee_id)
	{
		$row = $this->db->select_min('joining_date')->where('employee_id', (int) $employee_id)
			->where('joining_type !=', 'Resuming After Leave')->where('joining_date >', '1970-01-01')
			->get('employee_joining')->row();
		if ($row && $row->joining_date) {
			return $row->joining_date;
		}
		$employee = $this->get_employee_by_id($employee_id);
		return $employee && $employee->joining_date > '1970-01-01' ? $employee->joining_date : null;
	}

	// Rules shared by add ($id = 0) and edit attendance
	function attendance_errors($input, $id = 0)
	{
		$text = function ($key) use ($input) {
			return isset($input[$key]) && is_scalar($input[$key]) ? trim((string) $input[$key]) : '';
		};
		// the edit form saves the hidden employee id and names the date in lower case
		$employee_id = (int) ($text('employee_id_hidden') !== '' ? $text('employee_id_hidden') : $text('employee_id'));
		$date = $text('Attendance_date') !== '' ? $text('Attendance_date') : $text('attendance_date');

		if (!$employee_id || $date === '' || $text('attendance') === '') {
			return array('Employee Name, Date and Attendance are required.');
		}
		$date = date('Y-m-d', strtotime($date));

		$errors = array();
		if ($date > date('Y-m-d')) {
			$errors[] = 'Future dates are not allowed.';
		}
		$joined = $this->get_employee_joining_date($employee_id);
		if ($joined && $date < $joined) {
			$errors[] = 'Attendance Date cannot be before Joining Date (' . date('d-M-Y', strtotime($joined)) . ').';
		}
		$this->db->where('employee_id', $employee_id)->where('Attendance_date', $date)->where('emp_aId !=', (int) $id);
		if ($this->db->count_all_results('employee_attendance') > 0) {
			$errors[] = 'Attendance already marked for this Employee on this Date.';
		}
		return $errors;
	}

	function add_emp_attendance_data()
{
    $attendance = $this->input->post('attendance');

    // Default attendance will be Present
    if (empty($attendance)) {
       return false;

    }

    $data = array(
        'employee_id' => $this->input->post('employee_id'),
        'Attendance_date' => date('Y-m-d', strtotime($this->input->post('Attendance_date'))),
        'attendence' => $attendance,
        'remark' => $this->input->post('remark')
    );

    // Add in/out time for Present and Half Day
    if ($attendance == 'present' || $attendance == 'half_day') {
        $data['in_time'] = $this->input->post('in_time');
        $data['out_time'] = $this->input->post('out_time');
    }

    // Check duplicate attendance
    $this->db->where('employee_id', $data['employee_id']);
    $this->db->where('Attendance_date', $data['Attendance_date']);
    $query = $this->db->get('employee_attendance');

    if ($query->num_rows() > 0) {

        $this->session->set_flashdata('error', 'Employee Attendance record already exists.');
        return false;

    } else {

        $this->db->insert('employee_attendance', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {

            $user_se_id = $this->session->userdata('user_id');
            $page_name = explode('index.php/', $_SERVER['PHP_SELF']);

            $ci = get_instance();
            $ci->load->helper('log');

            $log_msg = add_log_entry(
                $user_se_id,
                1,
                $page_name[1],
                'employee_attendance',
                'emp_aId',
                $insert_id
            );
        }

        return $insert_id;
    }
}

	function update_emp_attendance($id)
	{
		$attendance = $this->input->post('attendance');


		$data = array(
			'employee_id' => $this->input->post('employee_id_hidden'),
			'Attendance_date' =>$this->input->post('attendance_date'),
			'attendence' => $attendance,
			'remark' => $this->input->post('remark')
		);

		// Check if attendance is present, then add in_time and out_time
		if ($attendance === 'present') {
			$data['in_time'] = $this->input->post('in_time');
			$data['out_time'] = $this->input->post('out_time');
		}

		$this->db->where('emp_aId', $id);
		$res = $this->db->update('employee_attendance', $data);
		


		if ($res) {
			// Log the update operation
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'employee_attendance', 'emp_aId', $id);

			return true;
		} else {
			// Handle the case where the update operation fails
			return false;
		}
	}


	function get_emp_attendance_list()
	{
		$query = $this->db->query("select r.*, u.employee_name as name from employee_attendance r, employee_master u where r.employee_id=u.employee_id order by Attendance_date desc ");
		return $query->result();
	}

	// function get_emp_attendance_by_id($id)
	// {
	// 	$query = $this->db->query("SELECT a.*, u.*,a.remark as rem
	// 							   FROM employee_attendance AS a
	// 							   INNER JOIN users AS u ON a.employee_id = u.user_id
	// 							   WHERE emp_aId = '$id'
	// 							   ORDER BY a.Attendance_date DESC");

	// 	return $query->result();
	// }

	function get_emp_attendance_by_id($id)
	{
		$query = $this->db->query("SELECT a.*, u.*,a.remark as rem
								   FROM employee_attendance AS a
								    JOIN employee_master AS u ON a.employee_id = u.employee_id 

								   WHERE emp_aId = '$id'
								   ORDER BY a.Attendance_date DESC");

		  return $query->row(); // <-- return single object

	}


	function delete_attendance_emp($id)
	{
		$this->db->where('emp_aId', $id);
		$this->db->delete('employee_attendance');
	}


	////////////////////////////start vehicle details/////////////////////////////////////////////////


	function add_vehicle_details()
	{

		if ($_FILES["file_doc"]) {
			$allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
			$fname = $_FILES["file_doc"]["name"];
			$temp = explode(".", $fname);
			$extension = end($temp);
			$other_file = '';

			if (($_FILES["file_doc"]["size"] < 15728640) && in_array($extension, $allowedExts)) {
				if ($_FILES["file_doc"]["error"] > 0) {
					$this->session->set_flashdata('error', 'Failed to upload - Please check file size and file format');
				} else {
					$timestamp1 = time();
					$file_tmp = $_FILES["file_doc"]["tmp_name"];
					$other_file = $timestamp1 . "_" . $fname;
					move_uploaded_file($file_tmp, "/home/webadmin/gen/empire_oasis/public/uploded_documents/" . $other_file);



					$data = array(
						'vehicle_name' => $this->input->post('vehicle_name'),
						'traffic_no' => $this->input->post('vehicle_no'),
						'license_expdate' => date('Y-m-d', strtotime($this->input->post('vl_exp'))),
						'exp_reminder' => $this->input->post('exp_reminder'),
						'insurance_no' => $this->input->post('insurance_no'),
						'insurance_date' => date('Y-m-d', strtotime($this->input->post('insurance_date'))),
						'insurance_expdate' => date('Y-m-d', strtotime($this->input->post('insurance_expdate'))),

						'remark' => $this->input->post('remark'),
						'document' => $other_file,
						'created_by' => $this->session->userdata('user_id'),
					);


					$this->db->insert('vehicle_details', $data);
					$insert_id = $this->db->insert_id();

					if ($insert_id) {
						$user_se_id = $this->session->userdata('user_id');
						$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
						$ci = get_instance();
						$ci->load->helper('log');
						$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'vehicle_details', 'v_id', $insert_id);
					}
					return $insert_id;
				}
			}
		}
	}


	function update_vehicle_details($id)
	{
		// Check if file is uploaded
		if (!empty($_FILES["file_doc"]["name"])) {
			$allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
			$fname = $_FILES["file_doc"]["name"];
			$temp = explode(".", $fname);
			$extension = end($temp);
			$other_file = '';

			// Validate file size and extension
			if ($_FILES["file_doc"]["size"] < 15728640 && in_array(strtolower($extension), $allowedExts)) {
				if ($_FILES["file_doc"]["error"] > 0) {
					$this->session->set_flashdata('error', 'Failed to upload - Please check file size and file format');
					return false; // Exit function on upload error
				} else {
					$timestamp1 = time();
					$file_tmp = $_FILES["file_doc"]["tmp_name"];
					$other_file = $timestamp1 . "_" . $fname;
					$upload_path = "/home/webadmin/gen/empire_oasis/public/uploded_documents/" . $other_file;

					// Move uploaded file to destination directory
					if (!move_uploaded_file($file_tmp, $upload_path)) {
						$this->session->set_flashdata('error', 'Failed to move uploaded file');
						return false;
					}
				}
			} else {
				$this->session->set_flashdata('error', 'Invalid file format or exceeds file size limit');
				return false;
			}
		}

		// Prepare data for database update
		$data = array(
			'vehicle_name' => $this->input->post('vehicle_name'),
			'traffic_no' => $this->input->post('vehicle_no'),
			'license_expdate' => date('Y-m-d', strtotime($this->input->post('vl_exp'))),
			'exp_reminder' => $this->input->post('exp_reminder'),
			'remark' => $this->input->post('remark'),
			'insurance_no' => $this->input->post('insurance_no'),
			'insurance_date' => date('Y-m-d', strtotime($this->input->post('insurance_date'))),
			'insurance_expdate' => date('Y-m-d', strtotime($this->input->post('insurance_expdate'))),
		);

		// Add document field to data if uploaded
		if (!empty($other_file)) {
			$data['document'] = $other_file;
		}

		// Perform database update
		$this->db->where('v_id', $id);
		$res = $this->db->update('vehicle_details', $data);

		if ($res) {
			// Log the update operation
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'vehicle_details', 'v_id', $id);

			return true;
		} else {
			// Handle the case where the update operation fails
			$this->session->set_flashdata('error', 'Failed to update vehicle details');
			return false;
		}
	}


	function get_vehicle_list()
	{
		$query = $this->db->query("SELECT * FROM vehicle_details ORDER BY license_expdate DESC");
		return $query->result();
	}


	function get_vehicle_details_by_id($id)
	{
		$query = $this->db->query("select * from vehicle_details where v_id = '$id'  order by license_expdate desc ");
		return $query->result();
	}

	function delete_vehicle_data($id)
	{
		$this->db->where('v_id', $id);
		$this->db->delete('vehicle_details');
	}

	////////////////////start corporate file models///////////////////////////////////////////////////

	function add_corporate_file_data()
	{
		$data = array(
			'document_name' => $this->input->post('doc_name'),
			'card_no' => $this->input->post('card_no'),
			'expiry_date' => date('Y-m-d', strtotime($this->input->post('exp_date'))),
			'remark' => $this->input->post('remark'),
			'created_by' => $this->session->userdata('user_id'),
		);
		$this->db->insert('corporate_file', $data);
		$insert_id = $this->db->insert_id();

		/////////////////// file upload ////////////////////
		if ($insert_id) {
			if (!empty($_FILES["documents"]["name"][0])) {

    $allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
    $upload_path = FCPATH . 'public/uploaded_documents/';

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    for ($i = 0; $i < count($_FILES['documents']["name"]); $i++) {

        if ($_FILES['documents']["name"][$i] != '') {

            $temp = explode(".", $_FILES["documents"]["name"][$i]);
            $extension = strtolower(end($temp));

            if (
                $_FILES["documents"]["size"][$i] < 15728640 &&
                in_array($extension, $allowedExts)
            ) {

                if ($_FILES["documents"]["error"][$i] > 0) {

                    $this->session->set_flashdata(
                        'error',
                        'Failed to upload - Please check file size and file format'
                    );

                } else {

                    $file_tmp = $_FILES["documents"]["tmp_name"][$i];

                    $other_file = time() . "_" . rand(1000,9999) . "_" . $_FILES['documents']['name'][$i];

                    move_uploaded_file($file_tmp, $upload_path . $other_file);

                    $data1 = array(
                        'cop_id' => $insert_id,
                        'employee_id' => $this->session->userdata('user_id'),
                        'document_path' => $other_file,
                    );

                    $this->db->insert('employee_corporate_documents', $data1);
                }
            }
        }
    }
}
		}

		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'corporate_file', 'cop_id', $insert_id);
		}
		return $insert_id;
	}

	function update_corporate_file_data($id)
	{
		$data = array(
			'document_name' => $this->input->post('doc_name'),
			'card_no' => $this->input->post('card_no'),
			'expiry_date' => date('Y-m-d', strtotime($this->input->post('exp_date'))),
			'remark' => $this->input->post('remark'),
		);
		$this->db->where('cop_id', $id);
		$res = $this->db->update('corporate_file', $data);

		/////////////////// file upload ////////////////////
		if ($id) {
			if (!empty($_FILES["documents"]["name"][0])) {

    $allowedExts = array("jpeg", "jpg", "png", "doc", "pdf");
    $upload_path = FCPATH . 'public/uploaded_documents/';

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    for ($i = 0; $i < count($_FILES['documents']["name"]); $i++) {

        if ($_FILES['documents']["name"][$i] != '') {

            $temp = explode(".", $_FILES["documents"]["name"][$i]);
            $extension = strtolower(end($temp));

            if (
                $_FILES["documents"]["size"][$i] < 15728640 &&
                in_array($extension, $allowedExts)
            ) {

                if ($_FILES["documents"]["error"][$i] > 0) {

                    $this->session->set_flashdata(
                        'error',
                        'Failed to upload - Please check file size and file format'
                    );

                } else {

                    $file_tmp = $_FILES["documents"]["tmp_name"][$i];

                    $other_file = time() . "_" . rand(1000,9999) . "_" . $_FILES['documents']['name'][$i];

                    move_uploaded_file($file_tmp, $upload_path . $other_file);

                    $data1 = array(
                        'cop_id' => $id, // EDIT case ID
                        'employee_id' => $this->session->userdata('user_id'),
                        'document_path' => $other_file,
                    );

                    $this->db->insert('employee_corporate_documents', $data1);
                }
            }
        }
    }
}
		}



		if ($res) {
			// Log the update operation
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'corporate_file', 'cop_id', $id);

			return true;
		} else {
			// Handle the case where the update operation fails
			return false;
		}
	}
	// Expired documents plus those expiring within $days, most urgent first
	function get_expiring_documents($days = 30)
	{
		$today = date('Y-m-d');
		$limit = date('Y-m-d', strtotime("+$days days"));

		$sources = array(
			"SELECT 'Corporate File' AS doc_type, document_name AS holder, card_no AS doc_no, expiry_date, cop_id AS record_id FROM corporate_file",
		);
		$employee_docs = array(
			'Passport'    => array('passport_number', 'passport_expiry_date'),
			'Labour Card' => array('work_permit_no', 'labor_expiry_date'),
			'Emirates ID' => array('eid_number', 'eid_expiry_date'),
		);
		foreach ($employee_docs as $type => $col) {
			$sources[] = "SELECT '$type', employee_name, {$col[0]}, {$col[1]}, employee_id FROM employee_master";
		}

		$sql = "SELECT * FROM (" . implode(' UNION ALL ', $sources) . ") AS d
			WHERE expiry_date > '1970-01-01' AND expiry_date <= ?
			ORDER BY expiry_date ASC";
		$rows = $this->db->query($sql, array($limit))->result();

		foreach ($rows as $row) {
			$row->days_left = (int) round((strtotime($row->expiry_date) - strtotime($today)) / 86400);
		}
		return $rows;
	}

	function get_corporate_file_list()
	{
		$query = $this->db->query("select * from corporate_file order by expiry_date asc");
		return $query->result();
	}

	function get_corporate_file_id($id)
	{
		$query = $this->db->query("select * from corporate_file where cop_id ='$id' order by expiry_date");
		return $query->result();
	}


	function get_employee_corporate_doc_id($id)
	{
		$query = $this->db->query("select  * from employee_corporate_documents  where cop_id='$id' ");
		return $query->result();
	}

	function delete_corporate_file_data($id)
	{
		$this->db->where('cop_id', $id);
		$this->db->delete('corporate_file');
	}

	//////////////////////salary structure start///////////////////////////////////////////////////////
	// Rules shared by add ($sid = 0) and edit salary structure
	function salary_errors($input, $sid = 0)
	{
		$text = function ($value) {
			return is_scalar($value) ? trim((string) $value) : '';
		};
		$positive = function ($value) {
			return is_numeric($value) && (float) $value > 0;
		};
		$errors = array();

		$employee_id = (int) (isset($input['employee_id']) ? $input['employee_id'] : 0);
		$date = $text(isset($input['effctive_date']) ? $input['effctive_date'] : '');
		if (!$employee_id) {
			$errors[] = 'Employee is required.';
		}
		if ($date === '' || !strtotime($date)) {
			$errors[] = 'Effective Date is required.';
		} elseif ($employee_id) {
			// history is kept, so each revision needs its own date
			$current = $sid ? $this->db->get_where('salary_structure', array('sid' => (int) $sid))->row() : null;
			$date = date('Y-m-d', strtotime($date));
			if (!$current || $current->effective_date !== $date) {
				$this->db->where('emp_id', $employee_id)->where('effective_date', $date)->where('sid !=', (int) $sid);
				if ($this->db->count_all_results('salary_structure') > 0) {
					$errors[] = 'This employee already has a Salary Structure with that Effective Date.';
				}
			}
		}

		$basic = $text(isset($input['bsalary']) ? $input['bsalary'] : '');
		if (!$positive($basic)) {
			$errors[] = 'Basic Salary must be a number greater than zero.';
		}

		$totals = array();
		foreach (array('Allowance' => array('allowance_type', 'a_amount'), 'Deduction' => array('deduction_type', 'd_amount')) as $label => $names) {
			$totals[$label] = 0;
			$seen = array();
			foreach ($this->salary_rows($input, $names[0], $names[1]) as $row) {
				list($type, $amount) = $row;
				if ($type === '') {
					$errors[] = 'Select the ' . $label . ' Type for every amount entered.';
					continue;
				}
				if (!$positive($amount)) {
					$errors[] = $label . ' Amount must be a number greater than zero.';
				} else {
					$totals[$label] += (float) $amount;
				}
				if (isset($seen[$type])) {
					$errors[] = $label . ' Type already added.';
				}
				$seen[$type] = true;
			}
		}

		if ($positive($basic) && (float) $basic + $totals['Allowance'] - $totals['Deduction'] <= 0) {
			$errors[] = 'Deductions cannot equal or exceed Basic Salary plus Allowances.';
		}
		return array_values(array_unique($errors));
	}

	// Posted allowance/deduction rows as array(type, amount), ignoring untouched blank rows
	function salary_rows($input, $type_field, $amount_field)
	{
		$types = isset($input[$type_field]) && is_array($input[$type_field]) ? array_values($input[$type_field]) : array();
		$amounts = isset($input[$amount_field]) && is_array($input[$amount_field]) ? array_values($input[$amount_field]) : array();
		$rows = array();
		for ($i = 0; $i < max(count($types), count($amounts)); $i++) {
			$type = isset($types[$i]) ? trim((string) $types[$i]) : '';
			$amount = isset($amounts[$i]) ? trim((string) $amounts[$i]) : '';
			if ($type !== '' || $amount !== '') {
				$rows[] = array($type, $amount);
			}
		}
		return $rows;
	}

	// Totals worked out on the server rather than taken from the form
	function salary_totals($input)
	{
		$sum = function ($rows) {
			return array_sum(array_map(function ($row) {
				return (float) $row[1];
			}, $rows));
		};
		$allowances = $sum($this->salary_rows($input, 'allowance_type', 'a_amount'));
		$deductions = $sum($this->salary_rows($input, 'deduction_type', 'd_amount'));
		return array(
			'total_allowances' => $allowances,
			'total_deductions' => $deductions,
			'gross_salary' => (float) $input['bsalary'] + $allowances - $deductions,
		);
	}

	// True if a generated monthly salary falls in a month where this structure applied
	function is_salary_used($sid)
	{
		$structure = $this->db->get_where('salary_structure', array('sid' => (int) $sid))->row();
		if (!$structure) {
			return false;
		}
		$months = $this->db->select('salary_month')->where('emp_id', $structure->emp_id)->get('employee_monthly_salary')->result();
		foreach ($months as $month) {
			// same choice payroll makes: latest structure effective by month end
			$applied = $this->db->query("SELECT sid FROM salary_structure WHERE emp_id = ? AND effective_date <= ?
				ORDER BY effective_date DESC, sid DESC LIMIT 1",
				array($structure->emp_id, date('Y-m-t', strtotime($month->salary_month))))->row();
			if ($applied && (int) $applied->sid === (int) $sid) {
				return true;
			}
		}
		return false;
	}

	function add_salary_structure()
	{

		$salary_structure_data = array(
			'emp_id' => $this->input->post('employee_id'),
			'effective_date' => date('Y-m-d', strtotime($this->input->post('effctive_date'))),
			'basic_salary' => $this->input->post('bsalary'),
			'remark' => $this->input->post('remark'),
		);

		$salary_structure_data += $this->salary_totals($this->input->post());
		$this->db->insert('salary_structure', $salary_structure_data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			// Allowance and deduction rows
			foreach (array('allowance_type' => 'a_amount', 'deduction_type' => 'd_amount') as $type_field => $amount_field) {
				foreach ($this->salary_rows($this->input->post(), $type_field, $amount_field) as $row) {
					$this->db->insert('salary_structure_details', array('sid' => $insert_id, 'allowance_id' => $row[0], 'amount' => $row[1]));
				}
			}

			// Logging
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'salary_structure', 'sid', $insert_id);

			return $insert_id;
		}

		return false; // Return false if insertion fails 
	}
	/////update data
	public function update_salary_structure($id)
{
    $data = array(
        'emp_id' => $this->input->post('employee_id'),
        'effective_date' => date('Y-m-d', strtotime($this->input->post('effctive_date'))),
        'basic_salary' => $this->input->post('bsalary'),
        'remark' => $this->input->post('remark'),
    );

    $data += $this->salary_totals($this->input->post());

    // Update salary structure master
    $this->db->where('sid', $id);
    $res = $this->db->update('salary_structure', $data);

    if ($res) {

        // Remove old allowance/deduction details
        $this->db->where('sid', $id);
        $this->db->delete('salary_structure_details');


        // Insert allowance details
        if ($this->input->post('allowance_type')) {

            foreach ($this->input->post('allowance_type') as $index => $allowance_type) {

                if (!empty($allowance_type) && 
                    isset($_POST['a_amount'][$index]) &&
                    $_POST['a_amount'][$index] != '') {

                    $allowance_data = array(
                        'sid' => $id,
                        'allowance_id' => $allowance_type,
                        'amount' => $_POST['a_amount'][$index],
                    );

                    $this->db->insert('salary_structure_details', $allowance_data);
                }
            }
        }


        // Insert deduction details
        if ($this->input->post('deduction_type')) {

            foreach ($this->input->post('deduction_type') as $index => $deduction_type) {

                if (!empty($deduction_type) && 
                    isset($_POST['d_amount'][$index]) &&
                    $_POST['d_amount'][$index] != '') {

                    $deduction_data = array(
                        'sid' => $id,
                        'allowance_id' => $deduction_type,
                        'amount' => $_POST['d_amount'][$index],
                    );

                    $this->db->insert('salary_structure_details', $deduction_data);
                }
            }
        }


        // Log update
        $user_se_id = $this->session->userdata('user_id');
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);

        $ci = get_instance();
        $ci->load->helper('log');

        add_log_entry(
            $user_se_id,
            2,
            $page_name[1],
            'salary_structure',
            'sid',
            $id
        );

        return true;

    } else {

        return false;
    }
}

	function get_salary_structure_list()
	{
		$query = $this->db->query("select  j.*, u.employee_name as name from salary_structure j, employee_master u where j.emp_id=u.employee_id  order by effective_date desc ");
		return $query->result();
	}

	function get_salary_allowance_details($id)
{
    $query = $this->db->query(
        "SELECT d.*, a.*
         FROM salary_structure_details d
         JOIN allowance_master a ON d.allowance_id = a.sno
         WHERE d.sid = ?",
        array($id)
    );

    return $query->result(); // multiple allowances
}



	function get_active_basic_salary()
{
    $query = $this->db->query("
        SELECT *
        FROM employee_master
        WHERE employee_id NOT IN (
            SELECT emp_id
            FROM salary_structure
        )
        ORDER BY employee_name
    ");

    return $query->result();
}
	function get_salary_structure_by_id($id)
{
    return $this->db->query("
        SELECT j.*, u.employee_name AS name, j.remark AS rem
        FROM salary_structure j
        JOIN employee_master u ON j.emp_id = u.employee_id
        WHERE j.sid = $id
        ORDER BY j.effective_date DESC
    ")->row();   // ✅ row(), not result()
}



	function delete_salary_structure($id)
	{
		// Delete record from the 'salary_structur_details' table
		$this->db->where('sid', $id);
		$this->db->delete('salary_structure_details');

		// Delete record from the 'salary_structure' table
		$this->db->where('sid', $id);
		$this->db->delete('salary_structure');
	}

	////////////////////////////monthly salary////////employee_overtime
	// function get_salary_monthly_by_id($id)

	// {

	// 	$query = $this->db->query("SELECT overtime, date_ot FROM employee_overtime WHERE employee_id = '$id'");
	// 	$result1 = $query->result();
	// 	$totalhour = 0; // Initialize the count

	// 	foreach ($result1 as $row) {

	// 		$totalhour = $totalhour + $row->overtime;
	// 	}
	// 	$query = $this->db->query("SELECT attendence, Attendance_date FROM employee_attendance WHERE employee_id = '$id'");
	// 	$result = $query->result();

	// 	$count = 0; // Initialize the count

	// 	foreach ($result as $row) {
	// 		if ($row->attendence == "present") {
	// 			$count++;
	// 		}
	// 	}
	// 	$query = $this->db->query("SELECT j.*, u.user_name AS name, j.remark AS rem,o.overtime,a.attendence
	//                             FROM salary_structure j
	//                             JOIN users u ON j.emp_id = u.user_id
	//                             LEFT JOIN employee_overtime o ON u.user_id = o.employee_id
	//                             LEFT JOIN employee_attendance a ON u.user_id = a.employee_id
	//                             WHERE j.emp_id = $id 
	//                             ORDER BY j.effective_date DESC 
	//                             ");
	// 	return $query->result();
	// }

	// 	$data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
	// 	$data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
	// 	$cid = $this->input->post('customer_id');
	// 	if ($cid == '')
	// 		  $condition = "";
	// 	else
	// 		  $condition = "and cust_id=$cid";

	// 	$query = $this->db->query("SELECT enquiry_id,enquiry_code,enq_type,enq_date,customer_id,cust_name,client_ref,enq_source FROM enquiry_master e JOIN
	// customer_master c ON e.cust_id = c.customer_id WHERE enq_date BETWEEN '{$data['from']}' AND '{$data['to']}'  $condition ORDER BY enq_date");
	// 	return $query->result();


	function get_salary_structure_data()
{
    $effective_date = $this->input->post('effective_date');
    $selected_month_year = date('Y-m', strtotime($effective_date));
    $emp_id = $this->input->post('user_id');

    $end_date = date('Y-m-t', strtotime($selected_month_year));

    $query = $this->db->query("
        SELECT * 
        FROM salary_structure 
        WHERE emp_id = '$emp_id'
        AND effective_date <= '$end_date'
        ORDER BY effective_date DESC
        LIMIT 1
    ");

    return $query->result();
}

public function get_salary_structure_data_new($emp_id)
{
    $effective_date = $this->input->post('effective_date', true);

    // ✅ SAFE fallback (IMPORTANT)
    if (empty($effective_date)) {
        $effective_date = date('Y-m');
    }

    $selected_month = date('Y-m', strtotime($effective_date));
    $end_date = date('Y-m-t', strtotime($selected_month));

    $query = $this->db->query("
        SELECT * 
        FROM salary_structure 
        WHERE emp_id = '$emp_id'
        AND effective_date <= '$end_date'
        ORDER BY effective_date DESC
        LIMIT 1
    ");

    return $query->row();
}
	function get_salary_structure_details($id)
	{
		$query = $this->db->query("select * from salary_structure_details s, allowance_master am where s.allowance_id=am.sno and  s.sid='$id' ");
		return $query->result();
	}

	function get_attendance_details($employee_id, $start_date, $end_date)
{
    $query = $this->db->query("
        SELECT 
            COALESCE(SUM(CASE WHEN attendence = 'half_day' THEN 1 ELSE 0 END),0) AS half_count,
            COALESCE(SUM(CASE WHEN attendence = 'absent' THEN 1 ELSE 0 END),0) AS absent_count
        FROM employee_attendance
        WHERE employee_id = ?
        AND Attendance_date BETWEEN ? AND ?
    ", [$employee_id, $start_date, $end_date]);

    return $query->row();
}
	function add_basic_enquiry()
	{
		$basic_enq_data = array(
			'enquiry_id' => '1',
			'budget' => $this->input->post('budget'),
			'privious_spend' => $this->input->post('privious_spend'),
			'buildup_days' => $this->input->post('build_days'),
			'height_restriction' => $this->input->post('height_restriction'),
			'standno' => $this->input->post('stand_no'),
			'hallno' => $this->input->post('hall_no'),
			'plaform_size' => $this->input->post('plaform_size'),
			'side_open' => $this->input->post('side_open'),
			'mezzanine_size' => $this->input->post('mezzanine_size'),
			'Dimensions' => $this->input->post('dimensions'),
			'decker' => $this->input->post('decker'),
			'floorplan' => $this->input->post('floorplan_attached'),
			'other_considerations' => $this->input->post('consideration'),
			'brand_guidelines' => $this->input->post('guidline_attached'),
			'organizer' => $this->input->post('organizer'),
			'other_information' => $this->input->post('info_attached'),
		);

		$this->db->insert('basic_info_enq', $basic_enq_data); // Insert into basic_info_enq table
		$insert_id = $this->db->insert_id();

		if ($insert_id) {

			if (isset($_POST['bid'])) {
				for ($i = 0; $i < count($_POST['bid']); $i++) {
					$basic_info = array(
						'bid' => $_POST['bid'][$i],
						'details' => $_POST['details'][$i],
						'remark' => $_POST['remark'][$i],
					);
					$this->db->insert('basic_enquiry_master', $basic_info); // Insert into basic_enquiry_master table
				}
			}
			// Logging
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'basic_enquiry_master', 'bid', $insert_id);

			return $insert_id;
		}

		return false; // Return false if insertion fails 


	}

	///////////////////////////////employee corner modelleave///////////////

	function get_employee_leave_corner_list()
	{
		$current_user_id = $this->session->userdata('user_id');
		$query = $this->db->query("select  j.*, u.user_name as name from employee_leave j, users u where j.employee_id=u.user_id AND j.employee_id='$current_user_id' order by application_date desc ");
		return $query->result();
	}


	function get_employee_regignation_corner_list()
	{
		$current_user_id = $this->session->userdata('user_id');
		$query = $this->db->query("select r.*, u.user_name as name from employee_resignation r, users u where r.employee_id=u.user_id AND r.employee_id='$current_user_id' order by resignation_date desc ");
		return $query->result();
	}

	function add_emp_monthly_salary()
	{

	$overtime_hours = $this->input->post('t_overtime');

// convert hours → HH:MM:SS
$hours = floor($overtime_hours);
$minutes = ($overtime_hours - $hours) * 60;

$overtime_time = sprintf('%02d:%02d:00', $hours, $minutes);

		$data = array(
			'emp_id' => $this->input->post('empid'),
			'salary_month' => date('Y-m-01', strtotime($this->input->post('effective_date'))),
			'working_days' => $this->input->post('working_days'),
			'leave_days' => $this->input->post('leave_days'),
			'present_days' => $this->input->post('present_days'),
			'paid_leave' => $this->input->post('paid_leave'),
			'payment_days' => $this->input->post('payment_days'),
'overtime' => $overtime_time,
			'overtime_amt' => $this->input->post('amt_overtime'),
			'basic_salary' => $this->input->post('basic_salary'),
			'daily_basic' => $this->input->post('daily_basic'),
			'total_allowance' => $this->input->post('total_allowances'),
			'total_deduction' => $this->input->post('total_deduction'),
			'gross_salary' => $this->input->post('gross_salary'),
			'net_salary' => $this->input->post('net_pay'),
			'remark' => $this->input->post('remark'),
			'created_by' => $this->session->userdata('user_id'),
			'created_data' => date('Y-m-d'),
		);
		$this->db->insert('employee_monthly_salary', $data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			if (isset($_POST['allowance_amt'])) {
				for ($i = 0; $i < count($_POST['allowance_amt']); $i++) {
					$allowance_data = array(
						'sid' => $insert_id,
						'allowance_id' => $_POST['allowance_id'][$i],
						'amount' => $_POST['allowance_amt'][$i],
					);
					$this->db->insert('employee_monthly_salary_details', $allowance_data);
				}
			}

			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'employee_monthly_salary', 'sid', $insert_id);
		}
		return $insert_id;
	}

	// function get_emp_monthly_salary_list()
	// {
	// 	$query = $this->db->query("select * from employee_monthly_salary s, users u where s.emp_id=u.user_id order by salary_month  desc");
	// 	return $query->result();
	// }
function get_emp_monthly_salary_list($from)
{
    if (empty($from)) {
        return [];
    }

    // Convert input to Y-m-01 format (first day of month)
    $month_start = date('Y-m-01', strtotime($from));
    $month_end   = date('Y-m-t', strtotime($from)); // last day of month

    $sql = "
        SELECT s.*, u.employee_name, u.user_code, d.designation_name, dep.dept_name
        FROM employee_monthly_salary s
        JOIN employee_master u ON s.emp_id = u.employee_id
        LEFT JOIN designation_master d ON u.designation_id = d.id
        LEFT JOIN department_master dep ON u.department_id = dep.dept_id
        WHERE s.salary_month BETWEEN ? AND ?
        ORDER BY s.salary_month DESC
    ";

    $query = $this->db->query($sql, [$month_start, $month_end]);
    return $query->result();
}


	// function get_emp_monthly_salary_list($from)
	// {
	// 	$from_date = date('Y-m-01', strtotime($from));
	// 	$to_date = date('Y-m-t', strtotime($from_date));

	// 	$data['from'] = $from_date;
	// 	$data['to'] = $to_date;

	// 	$query = $this->db->query("
    //     SELECT * 
    //     FROM employee_monthly_salary s, users u 
    //     WHERE s.emp_id = u.user_id 
    //     AND s.salary_month BETWEEN '{$data['from']}' AND '{$data['to']}' 
    //     ORDER BY s.salary_month DESC");

	// 	return $query->result();
	// }






	function get_approval_setup_list()
	{
		$query = $this->db->query("select * from approval_setup ");
		return $query->result();
	}

	function add_approve_data()
	{
		$data = array(
			'approve_type' => $this->input->post('approve_type'),
			'approve_hr' => $this->input->post('approve_hr'),
			'approve_admin_md' => $this->input->post('approve_admin_md'),
			'created_by' => $this->session->userdata('user_id'),

		);

		$this->db->insert('approval_setup', $data);
		$insert_id = $this->db->insert_id();
		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'approval_setup', 'approve_id', $insert_id);
		}
		return $insert_id;
	}

	function get_employee_monthlypayslip_by_id($sid)
	{
		$query = $this->db->query("select one.*,  two.dept_name, three.designation_name from (select e.*, joining_date,employee_name, department_id,designation_id, user_code from employee_monthly_salary e, employee_master u where e.emp_id=u.employee_id and sid=$sid )as one left join(select * from department_master)as two on(one.department_id=two.dept_id) left join(select * from designation_master)as three on(one.designation_id=three.id)");
		return $query->result();
	}
	function get_monthly_salary_details($sid)
	{
		$query = $this->db->query("select * from employee_monthly_salary_details s, allowance_master am where s.allowance_id=am.sno and sid=$sid");
		return $query->result();
	}

	//////////////////////////////////////start advance salay////////////////////////////////////////
	function add_advance_salary()
	{

		$prifix = 'AS';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix, 'as_code', 'advance_salary', 3) + 1;
		$digit = sprintf("%1$04d", $num);
		$AS_code = $prifix . $digit;

		$data = array(
			'emp_id' => $this->input->post('employee_id'),
			'as_code' => $AS_code,
			'form_date' => date('Y-m-d', strtotime($this->input->post('from_date'))),
			'to_date' => date('Y-m-d', strtotime($this->input->post('to_date'))),
			'deduction_amount' => $this->input->post('deduction_amount'),
			'remark' => $this->input->post('remark'),
		);
		$this->db->insert('advance_salary', $data);
		$insert_id = $this->db->insert_id();

		$user_se_id = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($user_se_id, 1, $page_name[1], 'advance_salary', 'as_id', $insert_id);

		return $insert_id;
	}

	function update_advance_salary($id)
	{

		$data = array(
			'emp_id' => $this->input->post('employee_id_hidden'),
			'form_date' => date('Y-m-d', strtotime($this->input->post('from_date'))),
			'to_date' => date('Y-m-d', strtotime($this->input->post('to_date'))),
			'deduction_amount' => $this->input->post('deduction_amount'),
			'remark' => $this->input->post('remark'),
		);

		$this->db->where('as_id', $id);
		$res = $this->db->update('advance_salary', $data);

		if ($res) {
			// Log the update operation
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'advance_salary', 'as_id', $id);

			return true;
		} else {
			// Handle the case where the update operation fails
			return false;
		}
	}



	function get_user_list()
	{
		$query = $this->db->query("select * from users  order by user_name");

		return $query->result();
	}

	function get_advance_salary_list()
	{
		$query = $this->db->query("select * from users u, advance_salary a where a.emp_id=u.user_id order by to_date");
		return $query->result();
	}

	function get_advance_salary_list_by_id($id)
	{
		$query = $this->db->query("select * from advance_salary where  as_id = $id ");
		return $query->result();
	}

	function delete_advance_salary($id)
	{
		$this->db->where('as_id', $id);
		$this->db->delete('advance_salary');
	}
	public function get_upcoming_leaves()
    {
        $query = $this->db->query("
            SELECT 
                l.leave_id,
                u.user_name AS employee_name,
                l.leave_type,
                l.start_date,
                l.end_date,
                l.reason,
                l.created_date,
                CASE 
                    WHEN l.start_date > CURDATE() THEN 'Upcoming'
                    WHEN CURDATE() BETWEEN l.start_date AND l.end_date THEN 'On Leave'
                    ELSE 'Completed'
                END AS status
            FROM employee_leave l
            LEFT JOIN users u ON u.user_id = l.employee_id
            WHERE l.start_date >= CURDATE()
            ORDER BY l.start_date ASC
            LIMIT 10
        ");

        return $query->result();
    }
	public function check_salary_exist($user_id, $effective_date)
	{
		return $this->db
			->where('emp_id', $user_id)
			->where('salary_month', $effective_date)
			->get('employee_monthly_salary')
			->num_rows();
	}
	 function get_overtime_by_id($user_id,$ot_date)
{
    $query = $this->db
                  ->select('overtime')
                  ->from('employee_overtime')
                  ->where('employee_id', $user_id)
				  ->where('DATE_FORMAT(date_ot, "%Y-%m") =', $ot_date)
                  ->get();

    return $query->row()->overtime ?? 0;
}

//overtime type
// function get_overtime_type_by_id($user_id,$ot_date)
// {
//     $query = $this->db
//                   ->select('ot_type')
//                   ->from('employee_overtime')
//                   ->where('employee_id', $user_id)
// 				  ->where('DATE_FORMAT(date_ot, "%Y-%m") =', $ot_date)
//                   ->get();

//     return $query->row()->ot_type ?? 'NORMAL';
// }
// basic salary view by user id
function get_salary_structure_datas($user_id, $end_date)
{
    $query = $this->db->query("
        SELECT * 
        FROM salary_structure 
        WHERE emp_id = ? 
        AND effective_date <= ?
        ORDER BY effective_date DESC 
        LIMIT 1
    ", [$user_id, $end_date]);

    return $query->result();
}
function get_employee_list()
	{
		$query = $this->db->query("select e.*  from employee_master e  order by employee_id");
		return $query->result();
	}

	public function get_employee_passport_info($employee_id)
{
    return $this->db
        ->select('
            employee_id,
            user_code,
            passport_number,
            passport_issue_date,
            passport_expiry_date
        ')
        ->from('employee_master')
        ->where('employee_id', $employee_id)
        ->get()
        ->row();
}

// Hr_model.php
public function get_employee_by_id($employee_id)
{
    return $this->db->where('employee_id', $employee_id)
                    ->get('employee_master')
                    ->row(); // returns object
}
public function get_leave_latest_status($leave_id)
{
    $this->db->select('leave_status');
    $this->db->from('leave_approval');
    $this->db->where('approval_leave_id', $leave_id);
    $this->db->order_by('app_id', 'DESC');
    $this->db->limit(1);

    return $this->db->get()->row();
}

public function get_salary_structure_by_employee($employee_id)
{
    $this->db->select('*');
    $this->db->from('salary_structure');
    $this->db->where('emp_id', $employee_id);
    return $this->db->get()->row();
}

public function get_employee_overtime($employee_id, $start_date, $end_date)
{
    $this->db->select('SUM(overtime) AS overtime_hours');
    $this->db->from('employee_overtime');

    $this->db->where('employee_id', $employee_id);
    $this->db->where('date_ot >=', $start_date);
    $this->db->where('date_ot <=', $end_date);

    $query = $this->db->get();

    return $query->row();
}

}
