<?php
class Company_model extends CI_Model {
     public function __construct()
    {
        
    }
    public function generate_branch_code() {
        $this->db->select_max('branch_id'); // assuming branch_id is auto-increment primary key
        $query = $this->db->get('branch_master')->row();

        $next_id = $query->branch_id + 1;
        return str_pad($next_id, 2, '0', STR_PAD_LEFT); // e.g., 1 → 01, 2 → 02
    }
    public function insert_branch_bank_details($data) {
        if (!empty($data)) {
            return $this->db->insert_batch('branch_bank_details', $data);
        }
        return false;
    }
    public function get_all_branches($filter_type="",$filter_value=""){
		$this->db->select('*');
        $this->db->from('branch_master');
        if(!empty($filter_type)&&!empty($filter_value)){
            $this->db->like($filter_type, $filter_value);
        }
        $query = $this->db->get()->result();
        return $query; 
	}
    public function insert_branch_data($data){    
        $this->db->insert('branch_master',$data);
        return $this->db->insert_id();;
    }
    public function get_branch_by_id($id){
        return $this->db->get_where('branch_master', ['branch_id' => $id])->row();  
    }
    public function get_branch_bank_by_id($id){
     return $this->db->get_where('branch_bank_details', ['branch_id' => $id])->result();  
    }
    public function  check_branch_name_unique($branch_name,$id){
        $this->db->where('branch_name', $branch_name);
        $this->db->where('branch_id !=', $id); // Exclude current record
        $query = $this->db->get('branch_master');

        if ($query->num_rows() > 0) {
        $this->form_validation->set_message('check_branch_name_unique', 'This Branch Name already exists.');
            return TRUE;
        }
        return FALSE;
    }
    public function update_branch($id, $data) {
        $this->db->where('branch_id', $id);
        $this->db->update('branch_master', $data);
    }
    public function delete_branch_bank($branch_id) {
        $this->db->where('branch_id', $branch_id);
        $this->db->delete('branch_bank_details');
    }
    public function delete_branch_record($id){
        $this->db->where('branch_id', $id);
        return $this->db->delete('branch_master');
    }
    
    public function is_branch_used_in_supplier($branch_id){
        $this->db->select('*');
        $this->db->from('supplier_master');
        $this->db->where('branch_id',$branch_id);
        $query = $this->db->get()->result();
        return $query; 
    }
    public function is_branch_used_in_customer($branch_id){
        $this->db->select('*');
        $this->db->from('customer_master');
        $this->db->where('branch_id',$branch_id);
        $query = $this->db->get()->result();
        return $query; 
    }
     public function get_branch_bank_by_bank_id($id){
     return $this->db->get_where('branch_bank_details', ['bid' => $id])->result();  
    }
    //Customer
    // public function get_all_customer_list() {
    //     $this->db->select('customer_master.*, branch_master.branch_name');
    //     $this->db->from('customer_master');
    //     $this->db->join('branch_master', 'customer_master.branch_id = branch_master.branch_id');
    //     $query = $this->db->get()->result();
    //     return $query;
    // }
   public function get_all_customer_list()
{
    $this->db->select('cm.*, bm.branch_name');
    $this->db->from('customer_master cm');
    $this->db->join(
        'branch_master bm',
        'cm.branch_id = bm.branch_id',
        'left'
    );

    $this->db->order_by('LOWER(TRIM(cm.customer_name))', 'ASC', false);

    return $this->db->get()->result();
}
    public function generate_customer_code() {
        $this->db->select_max('customer_id'); // assuming customer_id is auto-increment primary key
        $query = $this->db->get('customer_master')->row();

        $next_id = $query->customer_id + 1;
       return 'CUST' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
    }
    // Next free code, above every existing employee id and EMP number
    public function next_employee_code() {
        $row = $this->db->query("SELECT MAX(employee_id) AS id,
            MAX(CASE WHEN user_code REGEXP '^EMP[0-9]+$' THEN CAST(SUBSTRING(user_code, 4) AS UNSIGNED) END) AS code
            FROM employee_master")->row();
        return 'EMP' . str_pad(max((int) $row->id, (int) $row->code) + 1, 4, '0', STR_PAD_LEFT);
    }

    // The employee's own code; one is assigned if the record has none
    public function employee_code_for($employee) {
        if (!$employee) {
            return '';
        }
        if (trim((string) $employee->user_code) !== '') {
            return $employee->user_code;
        }
        $code = 'EMP' . str_pad($employee->employee_id, 4, '0', STR_PAD_LEFT);
        $taken = $this->db->where('user_code', $code)->count_all_results('employee_master');
        return $taken ? $this->next_employee_code() : $code;
    }

    /**
     * Add/Edit Employee rules. $files says which mandatory uploads are present
     * (null skips that check, for the pre-submit call where files are not sent).
     * Returns array('errors' => [...], 'warnings' => [...]).
     */
    public function employee_errors($input, $id = null, $files = null) {
        $text = function ($key) use ($input) {
            return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
        };
        $current = $id ? $this->db->get_where('employee_master', array('employee_id' => (int) $id))->row_array() : null;
        $changed = function ($key) use ($text, $current) {
            return !$current || trim((string) $current[$key]) !== $text($key);
        };
        $errors = $warnings = array();

        $required = array(
            'employee_name' => 'Employee Name', 'branch_id' => 'Branch', 'mobile' => 'Mobile Number',
            'gender' => 'Gender', 'birth_date' => 'Birth Date', 'nationality' => 'Nationality',
            'joining_date' => 'Date of Joining', 'designation_id' => 'Designation', 'uid_number' => 'UID',
            'passport_name' => 'Name (as in Passport)', 'passport_number' => 'Passport Number',
            'passport_issue_date' => 'Passport Issue Date', 'passport_expiry_date' => 'Passport Expiry Date',
            'passport_issue_place' => 'Passport Issue Place', 'work_permit_no' => 'Work Permit No',
            'personal_id_no' => 'Personal ID No', 'labor_issue_date' => 'Labor Card Issue Date',
            'labor_expiry_date' => 'Labor Card Expiry Date', 'eid_number' => 'Emirates ID Number',
            'eid_issue_date' => 'EID Issue Date', 'eid_expiry_date' => 'EID Expiry Date',
            'salary_mode' => 'Salary Withdrawing Via',
        );
        if ($text('salary_mode') === 'Card') {
            $required['card_number'] = 'Card Number';
        }
        foreach ($required as $key => $label) {
            if ($text($key) === '') {
                $errors[] = $label . ' is required.';
            }
        }
        if ($files !== null) {
            foreach (array('labor_card_image' => 'Labor Card', 'eid_image' => 'Emirates ID') as $key => $label) {
                if (empty($files[$key])) {
                    $errors[] = 'Upload ' . $label . ' is required.';
                }
            }
        }

        // Formats are checked only on new or edited values
        $compact = function ($key) use ($text) {
            return str_replace(array(' ', '-'), '', $text($key));
        };
        $mobile_ok = true;
        if ($text('mobile') !== '' && $changed('mobile') && !preg_match('/^(05|(\+|00)?9715)\d{8}$/', $compact('mobile'))) {
            $errors[] = 'Enter a valid Mobile Number (05XXXXXXXX or +9715XXXXXXXX).';
            $mobile_ok = false;
        }
        if ($text('eid_number') !== '' && $changed('eid_number') && !preg_match('/^784\d{12}$/', $compact('eid_number'))) {
            $errors[] = 'Enter a valid Emirates ID Number (784-YYYY-NNNNNNN-N).';
        }
        if ($text('passport_number') !== '' && $changed('passport_number') && !preg_match('/^[A-Za-z0-9]{6,15}$/', $text('passport_number'))) {
            $errors[] = 'Passport Number must be 6 to 15 letters and digits.';
        }

        // 05X, +971 5X and 009715X are the same number
        $phone = function ($v) {
            return preg_replace('/^(00971|971|0)/', '', preg_replace('/\D/', '', (string) $v));
        };
        if ($mobile_ok && $phone($text('mobile')) !== '' && (!$current || $phone($current['mobile']) !== $phone($text('mobile')))) {
            $this->db->select('employee_id, employee_name, mobile')->where("mobile <> ''", null, false);
            foreach ($this->db->get('employee_master')->result() as $other) {
                if ($other->employee_id != $id && $phone($other->mobile) === $phone($text('mobile'))) {
                    $errors[] = 'Mobile Number already exists (used by ' . $other->employee_name . ').';
                    break;
                }
            }
        }

        // Y-m-d strings compare correctly as text
        $today = date('Y-m-d');
        $birth = $text('birth_date');
        $joining = $text('joining_date');
        if ($birth !== '' && $birth > $today) {
            $errors[] = 'Birth Date cannot be in the future.';
        }
        if ($joining !== '' && $joining > $today) {
            $errors[] = 'Date of Joining cannot be in the future.';
        }
        if ($birth !== '' && $joining !== '' && $joining < $birth) {
            $errors[] = 'Date of Joining cannot be before Birth Date.';
        }
        foreach (array('passport' => 'Passport', 'labor' => 'Labor Card', 'eid' => 'EID') as $prefix => $label) {
            $issue = $text($prefix . '_issue_date');
            $expiry = $text($prefix . '_expiry_date');
            if ($issue !== '' && $expiry !== '' && $expiry <= $issue) {
                $errors[] = $label . ' Expiry Date must be after the Issue Date.';
            } elseif ($expiry !== '' && $expiry < $today) {
                $warnings[] = $label . ' has already expired.';
            }
        }

        return array(
            'errors'   => array_merge($errors, $this->duplicate_errors('employee', $input, $id)),
            'warnings' => $warnings,
        );
    }

    // Modules that hold records for this employee
    public function employee_usage($id) {
        $uses = array(
            'Salary Structure' => array('salary_structure', 'emp_id'),
            'Monthly Salary'   => array('employee_monthly_salary', 'emp_id'),
            'Leave'            => array('employee_leave', 'employee_id'),
            'Joining'          => array('employee_joining', 'employee_id'),
            'Attendance'       => array('employee_attendance', 'employee_id'),
            'Overtime'         => array('employee_overtime', 'employee_id'),
            'Resignation'      => array('employee_resignation', 'employee_id'),
            'Employee Documents' => array('employee_document_details', 'emp_id'),
            'Projects'         => array('project_technicians', 'technician_id'),
        );
        $found = array();
        foreach ($uses as $label => $use) {
            if ($this->db->where($use[1], (int) $id)->count_all_results($use[0]) > 0) {
                $found[] = $label;
            }
        }
        return $found;
    }

    /**
     * Values that must be unique, per record type.
     * 'fields' is column => array(label, posted field name, is_name).
     */
    private function unique_rules($type) {
        $rules = array(
            'employee' => array('table' => 'employee_master', 'key' => 'employee_id', 'owner' => 'employee_name', 'fields' => array(
                'employee_name'   => array('Employee Name', 'employee_name', true),
                'user_code'       => array('Employee Code', 'employee_code', false),
                'uid_number'      => array('UID Number', 'uid_number', false),
                'passport_number' => array('Passport Number', 'passport_number', false),
                'work_permit_no'  => array('Work Permit Number', 'work_permit_no', false),
                'personal_id_no'  => array('Personal ID Number', 'personal_id_no', false),
                'eid_number'      => array('Emirates ID Number', 'eid_number', false),
                'card_number'     => array('Salary Card Number', 'card_number', false),
            )),
            'customer' => array('table' => 'customer_master', 'key' => 'customer_id', 'owner' => 'customer_name', 'fields' => array(
                'customer_TR_no' => array('TRN Number', 'trn_no', false),
                'customer_TL_no' => array('Trade License Number', 'trade_license_no', false),
            )),
            'supplier' => array('table' => 'supplier_master', 'key' => 'supplier_id', 'owner' => 'supplier_name', 'fields' => array(
                'trn_no'           => array('TRN Number', 'trn_no', false),
                'trade_licence_no' => array('Trade License Number', 'trade_license_no', false),
            )),
            'corporate_file' => array('table' => 'corporate_file', 'key' => 'cop_id', 'owner' => 'document_name', 'fields' => array(
                'card_no' => array('Licence/Card Number', 'card_no', false),
            )),
        );
        return isset($rules[$type]) ? $rules[$type] : null;
    }

    /**
     * Error messages for posted values already used by another record.
     * Numbers ignore case, spaces and hyphens; names ignore case and outer spaces.
     * A value left unchanged on edit is accepted, so old duplicates stay editable.
     */
    public function duplicate_errors($type, $input, $id = null) {
        $rule = $this->unique_rules($type);
        if (!$rule) {
            return array();
        }

        $current = $id ? $this->db->get_where($rule['table'], array($rule['key'] => (int) $id))->row_array() : null;
        $errors = array();

        foreach ($rule['fields'] as $column => $field) {
            list($label, $posted, $is_name) = $field;
            $value = isset($input[$posted]) && is_string($input[$posted]) ? trim($input[$posted]) : '';
            $normalise = function ($v) use ($is_name) {
                $v = trim((string) $v);
                return strtoupper($is_name ? $v : str_replace(array(' ', '-'), '', $v));
            };
            $key = $normalise($value);

            // blanks and placeholders are not real numbers
            if (in_array($key, array('', 'NA', 'N/A', 'NIL'), true)) {
                continue;
            }
            if ($current && $normalise($current[$column]) === $key) {
                continue;
            }

            $expr = $is_name ? "UPPER(TRIM($column))" : "UPPER(REPLACE(REPLACE(TRIM($column), ' ', ''), '-', ''))";
            $this->db->select($rule['owner'].' AS owner')->where($expr.' = '.$this->db->escape($key), null, false);
            if ($id) {
                $this->db->where($rule['key'].' !=', (int) $id);
            }
            $match = $this->db->limit(1)->get($rule['table'])->row();
            if ($match) {
                $errors[] = $label.' "'.$value.'" already exists'.($is_name ? '.' : ' (used by '.$match->owner.').');
            }
        }

        return $errors;
    }

    /**
     * Rules shared by Add, Edit and the New Customer popup.
     * $input is the posted form; returns a list of error messages (empty = valid).
     */
    public function customer_errors($input, $customer_id = null){
        $text = function ($key) use ($input) {
            return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
        };
        $bad_email = function ($v) {
            return !filter_var($v, FILTER_VALIDATE_EMAIL) || !preg_match('/\.[A-Za-z]{2,}$/', $v);
        };
        // digits with optional leading +, spaces, hyphens or brackets; 7 to 15 digits
        $bad_phone = function ($v) {
            $digits = strlen(preg_replace('/\D/', '', $v));
            return !preg_match('/^\+?[0-9 ()\-]+$/', $v) || $digits < 7 || $digits > 15;
        };

        $errors = array();
        $name   = $text('customer_name');
        $email  = $text('customer_email');
        $phone  = $text('customer_number');

        if ($email !== '' && $bad_email($email)) {
            $errors[] = 'Enter a valid email address, e.g. name@company.com.';
        }
        if ($phone !== '' && $bad_phone($phone)) {
            $errors[] = 'Enter a valid contact number (7 to 15 digits).';
        }

        foreach (array('contact_phone' => array($bad_phone, 'phone number'), 'contact_email' => array($bad_email, 'email address')) as $key => $rule) {
            $values = isset($input[$key]) && is_array($input[$key]) ? array_values($input[$key]) : array();
            foreach ($values as $i => $value) {
                if (trim($value) !== '' && $rule[0](trim($value))) {
                    $errors[] = 'Contact person '.($i + 1).': invalid '.$rule[1].'.';
                }
            }
        }

        $issue  = $text('license_issue_date');
        $expiry = $text('license_expiry_date');
        if ($issue !== '' && $expiry !== '' && strtotime($expiry) < strtotime($issue)) {
            $errors[] = 'License Expiry Date must be on or after the Issue Date.';
        }

        if ($name !== '' && $phone !== '' && $this->is_duplicate_customer($name, $phone, $customer_id)) {
            $errors[] = 'A customer with the same name and contact number already exists.';
        }

        $errors = array_merge($errors, $this->duplicate_errors('customer', $input, $customer_id));

        return $errors;
    }

    private function is_duplicate_customer($name, $phone, $customer_id = null){
        $digits = preg_replace('/\D/', '', $phone);
        $key = function ($n, $p) {
            return strtolower(trim($n)).'|'.preg_replace('/\D/', '', $p);
        };

        // Saving a customer without changing name or number is always allowed
        if ($customer_id) {
            $current = $this->db->get_where('customer_master', array('customer_id' => (int) $customer_id))->row();
            if ($current && $key($current->customer_name, $current->contact_number) === $key($name, $phone)) {
                return false;
            }
        }

        $this->db->select('customer_id, contact_number')->where('TRIM(customer_name) =', $name);
        if ($customer_id) {
            $this->db->where('customer_id !=', (int) $customer_id);
        }
        foreach ($this->db->get('customer_master')->result() as $row) {
            if (preg_replace('/\D/', '', $row->contact_number) === $digits) {
                return true;
            }
        }
        return false;
    }

    public function insert_customer($data){
		$this->db->insert('customer_master', $data);        
        return $this->db->insert_id();
	}
    public function insert_customer_contacts($contacts) {
        $this->db->insert_batch('customer_contact_details', $contacts); 
        return $this->db->insert_id();   
    }
    public function get_customer_by_id($id) {
        $this->db->select('customer_master.*');
        $this->db->from('customer_master');
        $this->db->where('customer_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
     public function get_customer_contact_by_cust_id($id) {
        $this->db->select('*');
        $this->db->from('customer_contact_details');
        $this->db->where('customer_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function update_customer($id, $data) {
        $this->db->where('customer_id', $id);
        return $this->db->update('customer_master', $data);
    }
    public function delete_customer_contacts($customer_id) {
        $this->db->where('customer_id', $customer_id);
        return $this->db->delete('customer_contact_details');
    }
    public function delete_customer($customer_id) {
        $this->db->where('customer_id', $customer_id);
        return $this->db->delete('customer_master');
    }
   public function get_customers_by_branch($branch_id)
{
    return $this->db
        ->select('customer_id, customer_name, customer_code, contact_number, customer_TR_no')
        ->from('customer_master')
        ->where('branch_id', $branch_id)
        ->order_by('LOWER(TRIM(customer_name))', 'ASC', false)
        ->get()
        ->result();
}
    public function get_supplier_by_branch($branch_id)
    {
        return $this->db->select('supplier_id, supplier_name, supplier_code, contact_number,trn_no')
                    ->from('supplier_master')
                    ->where('branch_id', $branch_id)
                    ->get()
                    ->result();
    }
    ///User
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
    /**
     * Returns "Name" or "Login" if another user already has that value, else null.
     * When editing, an unchanged value is not checked.
     */
    // Login ID must be an email address
    public function is_login_email($login){
        return filter_var($login, FILTER_VALIDATE_EMAIL) && preg_match('/\.[A-Za-z]{2,}$/', $login);
    }

    public function is_strong_password($password){
        $password = (string) $password;
        return strlen($password) >= 8 && preg_match('/[A-Za-z]/', $password) && preg_match('/[0-9]/', $password);
    }

    // Date typed as dd-mm-yyyy (or yyyy-mm-dd) => yyyy-mm-dd, null if not a real date
    public function to_db_date($value){
        $value = trim((string) $value);
        foreach (array('d-m-Y', 'Y-m-d') as $format) {
            $date = DateTime::createFromFormat('!'.$format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }
        return null;
    }

    /**
     * Problems with an Add/Edit User submission; empty array when it can be saved.
     * $password is the new password, or '' to keep the current one when editing.
     */
    public function user_errors($input, $password, $user_id = null){
        $errors = array();
        $name  = trim((string) ($input['user_name'] ?? ''));
        $login = trim((string) ($input['user_login'] ?? ''));
        $current = $user_id ? $this->get_user_by_id($user_id) : null;

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if ($login === '') {
            $errors[] = 'Login ID is required.';
        } elseif (!($current && strcasecmp(trim($current['user_login']), $login) === 0) && !$this->is_login_email($login)) {
            $errors[] = 'Enter a valid Email for Login ID.';
        }
        if ((string) $password === '') {
            if (!$user_id) {
                $errors[] = 'Password is required.';
            }
        } elseif (!$this->is_strong_password($password)) {
            $errors[] = 'Password must be at least 8 characters, with a letter and a number.';
        }
        if (!in_array($input['gender'] ?? '', array('M', 'F'), true)) {
            $errors[] = 'Gender is required.';
        }
        $dob = $this->to_db_date($input['dob'] ?? '');
        if ($dob === null) {
            $errors[] = 'Enter Date Of Birth as dd-mm-yyyy.';
        } elseif ($dob >= date('Y-m-d')) {
            $errors[] = 'Date Of Birth cannot be today or a future date.';
        }
        if ($field = $this->duplicate_user_field($name, $login, $user_id)) {
            $errors[] = $field . ' already exists.';
        }
        return $errors;
    }

    public function duplicate_user_field($user_name, $user_login, $user_id = null){
        $current = $user_id ? $this->get_user_by_id($user_id) : null;
        $fields = array('user_name' => array('Name', $user_name), 'user_login' => array('Login', $user_login));
        foreach ($fields as $column => $field) {
            list($label, $value) = $field;
            $value = trim((string) $value);
            if ($value === '' || ($current && strcasecmp(trim($current[$column]), $value) === 0)) {
                continue;
            }
            $this->db->where('TRIM('.$column.') =', $value);
            if ($user_id) {
                $this->db->where('user_id !=', $user_id);
            }
            if ($this->db->count_all_results('users') > 0) {
                return $label;
            }
        }
        return null;
    }
    public function insert_user($data){        
        $res = $this->db->insert('users',$data);
        return $res;
    }
    public function update_user($id, $data) {
        $this->db->where('user_id ', $id);
        return $this->db->update('users', $data);
    }
    // public function delete_user($id) {
    //     return $this->db->delete('users', ['id' => $id]);
    // }

    // Whether any business record names this user (so deleting would blank "Created By")
    public function user_has_transactions($user_id)
    {
        $columns = $this->db->query(
            "SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND DATA_TYPE LIKE '%int%'
               AND COLUMN_NAME IN ('created_by','updated_by','last_updated_by','approved_by',
                                   'recordCreatedBy','issued_by','item_issued_by','sales_person')"
        )->result();

        foreach ($columns as $col) {
            if ($this->db->where($col->c, (int) $user_id)->count_all_results($col->t) > 0) {
                return true;
            }
        }
        return false;
    }
    public function delete_user($user_id)
{
    return $this->db->delete('users', ['user_id' => $user_id]);
}
    //Supplier
    public function generate_supplier_code() {
        $this->db->select_max('supplier_id'); // assuming customer_id is auto-increment primary key
        $query = $this->db->get('supplier_master')->row();

        $next_id = $query->supplier_id + 1;
       return 'SUPP' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
    }
    public function insert_supplier($data){
        $this->db->insert('supplier_master', $data);
        return $this->db->insert_id();
    }
    public function insert_supplier_contacts($contacts) {
        $this->db->insert_batch('supplier_contact_details', $contacts); 
        return $this->db->insert_id();   
    }
    public function get_all_supplier_list(){
		$this->db->select('*');
        $this->db->from('supplier_master');
        $query = $this->db->get()->result();
        return $query; 
	}
    public function get_supplier_by_id($id){
		$this->db->select('*');
        $this->db->from('supplier_master');
        $this->db->where('supplier_id',$id);
        $query = $this->db->get()->result();
        return $query; 
	}
    public function get_supplier_contact_by_sup_id($id){
		$this->db->select('*');
        $this->db->from('supplier_contact_details');
        $this->db->where('supplier_id',$id);
        $query = $this->db->get()->result();
        return $query; 
	}
    public function update_supplier($id, $data) {
        $this->db->where('supplier_id', $id);
        $this->db->update('supplier_master', $data);
    }
    public function delete_supplier_contact($id){
        $this->db->where('supplier_id', $id);
        return $this->db->delete('supplier_contact_details');
    }
    public function delete_supplier($id){
        $this->db->where('supplier_id', $id);
        return $this->db->delete('supplier_master');
    }
    //Employee
    public function insert_employee($data) {
        $this->db->insert('employee_master', $data);
        return $this->db->insert_id(); // returns the inserted employee_id
    }
    public function get_all_employees($filter_type="", $filter_value="") {
        //$this->db->select('e.*, b.branch_name, d.designation_name');
        $this->db->select('e.*, b.branch_name');
        $this->db->from('employee_master e');
        $this->db->join('branch_master b', 'b.branch_id = e.branch_id', 'left');
       // $this->db->join('designation_master d', 'd.id = e.designation_id', 'left');
       if(!empty($filter_type)&&!empty($filter_value)){
        $this->db->like($filter_type, $filter_value);
       }
        $this->db->order_by('e.employee_name', 'ASC');
        return $this->db->get()->result();
    }
    // $field: 'name', 'code', 'designation', or '' to search all of them and the UID
    public function search_employees($field, $term) {
        $columns = array(
            'name'        => array('e.employee_name'),
            'code'        => array('e.user_code'),
            'designation' => array('d.designation_name'),
        );
        $search = isset($columns[$field])
            ? $columns[$field]
            : array('e.employee_name', 'e.user_code', 'd.designation_name', 'e.uid_number', 'e.mobile', 'b.branch_name');

        $this->db->select('e.*, b.branch_name');
        $this->db->from('employee_master e');
        $this->db->join('branch_master b', 'b.branch_id = e.branch_id', 'left');
        $this->db->join('designation_master d', 'd.id = e.designation_id', 'left');
        if ($term !== '') {
            $this->db->group_start();
            foreach ($search as $column) {
                $this->db->or_like($column, $term);
            }
            $this->db->group_end();
        }
        $this->db->order_by('e.employee_name', 'ASC');
        return $this->db->get()->result();
    }
    public function get_employee_by_id($id) {
        return $this->db->get_where('employee_master', ['employee_id' => $id])->row();
    }
    public function get_all_employees_designation_id($id,$des_id) {
        return $this->db
                ->get_where('employee_master', ['designation_id' => $id,'branch_id' => $des_id])
                ->result(); // list of employee objects
    }
    
   public function update_employee($id, $data){
        $this->db->where('employee_id', $id);
        return $this->db->update('employee_master', $data); // returns true/false
    } 

    public function delete_employee($id) {
        return $this->db->delete('employee_master', ['employee_id' => $id]);
    }
    public function get_last_employee_id(){
    $this->db->select('employee_id');
    $this->db->order_by('employee_id', 'DESC');
    $this->db->limit(1);
    $query = $this->db->get('employee_master');
    if($query->num_rows() > 0){
        return $query->row()->employee_id;
    } else {
        return 0;
    }
}


    //Designation
    public function get_all_designations($column = "", $filter_value = "") {
        if (!empty($column) && !empty($filter_value)) {
            $this->db->where($column, $filter_value);
        }
        return $this->db->get('designation_master')->result();
    }
    public function generate_designation_code() {
        $this->db->select_max('id'); 
        $query = $this->db->get('designation_master')->row();

        $next_id = $query->id + 1;
        return 'DESG' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
    }
    public function insert_designation($data) {
        $this->db->insert('designation_master', $data);
    }
    public function get_designation_by_id($id) {
        return $this->db->get_where('designation_master', ['id' => $id])->row();
    }
    public function update_designation($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('designation_master', $data);
    }
    public function delete_designation($id) {
        return $this->db->delete('designation_master', ['id' => $id]);
    }
    public function get_currency_list($only_active = true)
    {
        $this->db->select('currency_id, currency_abbr, currency_name, active');
        $this->db->from('currency_master');

        // Optionally fetch only active currencies
        if ($only_active) {
            $this->db->where('active', 1);
        }

        $this->db->order_by('currency_abbr', 'ASC');
        $query = $this->db->get();

        return $query->result();
    }

      public function get_branch_bank_by_branch_id_new($branch_id)
{
    return $this->db
        ->get_where('branch_bank_details', ['branch_id' => $branch_id])
        ->row();
}

}