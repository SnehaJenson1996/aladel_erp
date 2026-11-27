<?php
class Sales_model extends CI_Model
{

    public function __construct() {}

    public function insert_enquiry($data)
    {
        $this->db->insert('enquiry_master', $data);

        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id(); // returns the auto-increment ID
        } else {
            return false; // insert failed
        }
    }
    public function insert_site_survey($data)
    {
        $this->db->insert('site_survey_master', $data);

        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id(); // returns the auto-increment ID
        } else {
            return false; // insert failed
        }
    }
    public function get_survey_by_id($survey_id)
    {
        $this->db->select('*');
        $this->db->from('site_survey_master');
        $this->db->where('survey_id', $survey_id);
        $result = $this->db->get()->row_array();
        return $result;
    }
    public function get_survey_files_by_id($survey_id)
    {
        $this->db->select('sf.*');
        $this->db->from('survey_files sf');
        $this->db->where('sm.survey_id', $survey_id);
        $this->db->join('site_survey_master sm', 'sm.survey_id = sf.survey_id');
        $this->db->where('sm.active', 1);
        $result = $this->db->get()->result();
        return $result;
    }
    public function get_survey_old_data($enquiry_id)
    {
        $this->db->select('sm.*, sf.file_name');
        $this->db->from('site_survey_master sm');
        $this->db->join(
            '(SELECT survey_id, MAX(file_name) as file_name 
                  FROM survey_files 
                  GROUP BY survey_id) sf',
            'sm.survey_id = sf.survey_id',
            'left'
        );
        $this->db->where('sm.enquiry_id', $enquiry_id);
        $this->db->where('sm.active', 0);
        $this->db->where('sm.re_survey_status', 1);
        $this->db->order_by('sm.survey_id', 'DESC');
        return $this->db->get()->result();
    }

    //By assigned Person
    public function get_enquiry_for_survey($userid)
    {
        $this->db->select('SM.*, EM.*');
        $this->db->from('site_survey_master as SM');
        $this->db->join('enquiry_master as EM', 'EM.enquiry_id = SM.enquiry_id');
        $this->db->where('SM.assigned_person_id', $userid);
        $this->db->where('SM.survey_status', 1);
        $this->db->where('SM.active', 1);
        return $this->db->get()->result();
    }
    public function get_enquiry_for_survey_by_id($userid)
    {
        $this->db->select('SM.*, EM.*');
        $this->db->from('site_survey_master as SM');
        $this->db->join('enquiry_master as EM', 'EM.enquiry_id = SM.enquiry_id');
        $this->db->where('EM.enquiry_id', $userid);
        $this->db->where('SM.active', 1);
        return $this->db->get()->row_array();
    }
    public function update_survey($survey_id, $data)
    {
        $this->db->where('survey_id', $survey_id)
            ->update('site_survey_master', $data);
        return $this->db->affected_rows();
    }
    public function get_by_enquiry($enquiry_id)
    {
        return $this->db->where('enquiry_id', $enquiry_id)
            ->where('active', 1)  // active = 1 condition
            ->get('site_survey_master')
            ->row();
    }



    public function get_all_enquiry_list()
{
    $this->db->select('em.*, cm.customer_name');
    $this->db->from('enquiry_master em');
    $this->db->join('customer_master cm', 'em.enquiry_customer = cm.customer_id', 'left');

    // Exclude enquiries that already have approved quotations
    $this->db->where("em.enquiry_id NOT IN (SELECT enquiry_id FROM quotation_master WHERE aproval != 0)", NULL, FALSE);

    $this->db->order_by('em.enquiry_code', 'DESC');
    $result = $this->db->get()->result();
    return $result;
}

    

    // public function get_enquiry_by_id($enquiry_id)
    // {
    //     $this->db->select('em.*,em.enquiry_customer AS customer_id,cm.customer_name,cm.customer_TR_no,br.branch_name,br.branch_header,br.branch_footer,br.branch_contact,br.branch_email,br.branch_location,br.branch_address,br.branch_web,cm.customer_email,cm.contact_number,cm.emirate,cm.customer_address,u.user_name, br.branch_trn');
    //     $this->db->from('enquiry_master em');
    //     $this->db->join('customer_master cm', 'em.enquiry_customer=cm.customer_id');
    //     $this->db->join('branch_master br', 'em.branch_id=br.branch_id');
    //     $this->db->join('users u', 'u.user_id=em.created_by');
    //     $this->db->where('enquiry_id', $enquiry_id);
    //     $result = $this->db->get()->row_array();
    //     return $result;
    // }

    public function get_enquiry_by_id($enquiry_id)
{
    $this->db->select('
        em.*,
        em.enquiry_customer AS customer_id,
        cm.customer_name,
        cm.customer_TR_no,
        cm.customer_email,
        cm.contact_number,
        cm.emirate,
        cm.customer_address,
        br.branch_name,
        br.branch_header,
        br.branch_footer,
        br.branch_contact,
        br.branch_email,
        br.branch_location,
        br.branch_address,
        br.branch_web,
        br.branch_trn,
        u.user_name
    ');

    $this->db->from('enquiry_master em');

    // Customer details
    $this->db->join(
        'customer_master cm',
        'em.enquiry_customer = cm.customer_id',
        'left'
    );

    // Branch details
    $this->db->join(
        'branch_master br',
        'em.branch_id = br.branch_id',
        'left'
    );

    // Created user details
    $this->db->join(
        'users u',
        'u.user_id = em.created_by',
        'left'
    );

    $this->db->where('em.enquiry_id', $enquiry_id);

    $result = $this->db->get()->row_array();

    return $result;
}
    public function get_survey_by_enquiry_id($enquiry_id)
    {
        $this->db->select('sm.*,u.user_name');
        $this->db->from('site_survey_master sm');
        $this->db->join('users u', 'u.employee_id = sm.assigned_person_id');
        $this->db->where('sm.enquiry_id', $enquiry_id);
        $this->db->where('sm.active', 1);
        $result = $this->db->get()->row_array();
        return $result;
    }

    public function get_estimation_details($enquiry_id)
    {
        $this->db->select("
        em.estimation_id, em.enquiry_id, em.estimation_date,
        em.sub_total, em.margin_percentage, em.margin_amount,
        em.discount_percentage,em.discount_amount,em.freight_percentage, em.freight_amount,
        em.bank_charge, em.travel_expense, em.inspection_cost,
        em.grand_total,em.other_expense, em.approval,

        mh.main_heading_id, mh.main_heading, mh.main_details,

        sh.sub_heading_id, sh.sub_heading,

        pd.product_table_id, pd.product_description,pd.product_id, pm.item_name,
        pd.unit_id, um.unit_name,
        pd.quantity, pd.unit_price, pd.amount
    ");
        $this->db->from("estimation_master em");
        $this->db->join("estimation_main_heading mh", "em.estimation_id  = mh.estimation_master_id", "left");
        $this->db->join("estimation_sub_heading sh", "mh.main_heading_id = sh.main_heading_id", "left");
        $this->db->join("estimation_product_details pd", "sh.sub_heading_id = pd.sub_heading_id", "left");
        $this->db->join("item_master pm", "pd.product_id = pm.item_id", "left");
        $this->db->join("unit_master um", "pd.unit_id = um.unit_id", "left");

        $this->db->where("em.enquiry_id", $enquiry_id);
        $this->db->where("em.active", 1);

        $this->db->order_by("mh.main_heading_id, sh.sub_heading_id, pd.product_table_id");

        return $this->db->get()->result_array();
    }

    //Quotation 
    public function insert_quotation($data)
    {
        $this->db->insert('quotation_master', $data);
        return $this->db->insert_id();
    }

    public function insert_main_heading($data)
    {
        $this->db->insert('quotation_main_heading', $data);
        return $this->db->insert_id();
    }

    public function insert_subheading($data)
    {
        $this->db->insert('quotation_subheading', $data);
        return $this->db->insert_id();
    }

    public function insert_product($data)
    {
        $this->db->insert('quotation_products', $data);
        return $this->db->insert_id();
    }

    public function get_quotation_full_details($enquiry_id)
    {
        $this->db->select("
        qm.qtn_id, qm.quotation_code, qm.quotation_date, qm.enquiry_id, qm.estimation_id, qm.quotation_type,qm.quotation_customer,qm.quotation_branch_id,qm.project_name,
        qm.sub_total, qm.estimation_amount, qm.total_before_discount, qm.discount_percentage AS master_discount_percentage, qm.discount_amount AS master_discount_amount,
,        qm.margin_percent, qm.margin_amount, qm.freight_percent, qm.freight_amount, qm.bank_charge, qm.travel_expense, qm.inspection_cost,

        qm.vat_required, qm.total_before_vat, qm.vat_percentage, qm.vat_amount, qm.grand_total,
        qm.payment_term, qm.delivery_term, qm.terms_condition, qm.validity, qm.warranty, qm.warranty_description,qm.created_by, qm.active,qm.notes,
        qm.aproval,qm.internal_approval, qm.approved_by, qm.quotation_status, qm.quotation_revision, qm.created_on, qm.updated_on,qm.other_charge,qm.prepared_by,qm.approved_by,

        qmh.id as main_heading_id, qmh.main_heading, qmh.description,

        qsh.id as subheading_id, qsh.subheading,

        qp.id as quotation_product_id, qp.prd_id,qp.prd_description, qp.unit_id, qp.unit_price, qp.qty, qp.amount,qp.taxable_amount,qp.discount_percent,qp.discount_amount,

        im.item_name, im.item_code,
        um.unit_name,

        em.estimation_id as est_id, em.estimation_code,

        enq.enquiry_id as enq_id, enq.branch_id, enq.enquiry_code, enq.enquiry_category, enq.project_subject, enq.project_location,
        c.customer_name,b.branch_name
    ");

        $this->db->from("quotation_master qm");
        $this->db->join("quotation_main_heading qmh", "qm.qtn_id = qmh.qtn_id", "left");
        $this->db->join("quotation_subheading qsh", "qmh.id = qsh.main_heading_id", "left");
        $this->db->join("quotation_products qp", "qsh.id = qp.sub_heading_id", "left");
        $this->db->join("item_master im", "qp.prd_id = im.item_id", "left");
        $this->db->join("unit_master um", "qp.unit_id = um.unit_id", "left");
        $this->db->join("estimation_master em", "qm.estimation_id = em.estimation_id", "left");
        $this->db->join("enquiry_master enq", "qm.enquiry_id = enq.enquiry_id", "left");
        //$this->db->join("customer_master c", "c.customer_id  = enq.enquiry_customer", "left");
        $this->db->join("customer_master c", "c.customer_id  = enq.enquiry_customer", "left");
        $this->db->join("branch_master b", "b.branch_id  = enq.branch_id", "left");

        // filters
        $this->db->where("qm.qtn_id", $enquiry_id);
        $this->db->where("qm.active", 1);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function update_quotation($quotation_id, $data)
    {
        $this->db->where('qtn_id', $quotation_id);
        return $this->db->update('quotation_master', $data);
    }


   public function get_max_revision($root_id)
{
    $this->db->select_max('quotation_revision');
    $this->db->where('parent_id', $root_id);

    $query = $this->db->get('quotation_master');
    $row = $query->row();

    return $row ? (int)$row->quotation_revision : 0;
}
    public function get_all_qtn_revisions($qtn_master_id)
    {
        $this->db->where('qtn_id', $qtn_master_id);
        $this->db->where('active', 0);
        $this->db->where('quotation_revision !=', 0);
        $this->db->order_by('quotation_revision', 'ASC'); // or DESC for latest first
        $query = $this->db->get('quotation_master');
        return $query->result(); // returns all revision rows
    }


    public function delete_qtn_products($quotation_id)
    {
        $this->db->where('qtn_id', $quotation_id);
        $this->db->delete('quotation_products');
    }
    public function delete_qtn_sub_headings($quotation_id)
    {
        $this->db->where('qtn_id', $quotation_id);
        $this->db->delete('quotation_subheading');
    }
    public function delete_qtn_main_headings($quotation_id)
    {
        $this->db->where('qtn_id', $quotation_id);
        $this->db->delete('quotation_main_heading');
    }
    public function get_quotation_details_by_id($qtn_id)
    {
        $query = $this->db
            ->select('
            q.*, 
            c.customer_name, 
            c.customer_TR_no, 
            c.contact_number, 
            c.emirate, 
            c.customer_address, 
            c.customer_email, 
             q.payment_term,
        q.validity,
        q.delivery_term,
        q.terms_condition,

           
            COALESCE(q.project_name,enq.project_name) AS project_name,

            b.branch_name, 
            b.branch_contact,
            b.branch_address,
            b.branch_location,
            b.branch_header,
            b.branch_footer,
            em.employee_name AS prepared_by,
             u.user_name AS prepared_by
        ')
            ->from('quotation_master q')

            // Enquiry (optional)
            ->join('enquiry_master enq', 'enq.enquiry_id = q.enquiry_id', 'left')

            // 🔹 Customer
            ->join(
                'customer_master c',
                'c.customer_id = COALESCE(enq.enquiry_customer, q.quotation_customer)',
                'left'
            )

            // 🔹 Branch
            ->join(
                'branch_master b',
                'b.branch_id = COALESCE(enq.branch_id, q.quotation_branch_id)',
                'left'
            )

            ->join('users u', 'u.user_id = q.created_by', 'left')
            ->join('employee_master em', 'em.employee_id = u.employee_id', 'left')

            ->where('q.qtn_id', $qtn_id)
            ->get();

        return $query->row_array();
    }


    public function get_all_aproved_quotations()
    {
        $this->db->select("qm.*");
        $this->db->from("quotation_master qm");
        $this->db->where("qm.aproval", 1);
            $this->db->order_by("qm.qtn_id", "DESC");

        $query = $this->db->get();
        return $query->result_array();
    }
    public function get_quotation_products_by_id($qtn_id)
    {
        $this->db->select("qp.*,um.unit_name,im.item_name,im.item_image,im.item_code");
        $this->db->from("quotation_products qp");
        $this->db->join("item_master im", "im.item_id  = qp.prd_id", "left");
        $this->db->join("unit_master um", "um.unit_id  = qp.unit_id", "left");
        $this->db->where("qp.qtn_id", $qtn_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    //Calculate estimation revision
    public function get_max_revision_est($enq_master_id)
    {
        $this->db->select_max('estimation_revision');
        $this->db->where('enquiry_id', $enq_master_id);
        $query = $this->db->get('estimation_master');
        $row = $query->row();
        return $row ? (int) $row->estimation_revision : 0;
    }

    public function update_estimation($estimation_id, $data)
    {
        $this->db->where('estimation_id', $estimation_id);
        return $this->db->update('estimation_master', $data);
    }


    public function update_survey_master($enquiry_id, $data)
    {
        $this->db->where('enquiry_id', $enquiry_id);
        $this->db->where('active', 1); // only active survey
        return $this->db->update('site_survey_master', $data);
    }
    public function update_enquiry_master($quotation_id, $data)
    {
        $this->db->where('enquiry_id', $quotation_id);
        return $this->db->update('enquiry_master', $data);
    }

    public function get_estimation_ids($enquiry_id)
    {
        $this->db->select('estimation_id');
        $this->db->from('estimation_master'); // use your correct table name
        $this->db->where('active', 0);
        $this->db->where('enquiry_id', $enquiry_id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return array_column($query->result_array(), 'estimation_id');
        } else {
            return []; // return empty array if no records
        }
    }

    public function get_estimation_revisions_data($estimation_id, $estimationtype = "")
    {
        $this->db->select("
				em.estimation_id, em.enquiry_id, em.estimation_date,
				em.sub_total, em.margin_percentage, em.margin_amount,
				em.freight_percentage, em.freight_amount,
				em.bank_charge, em.travel_expense, em.inspection_cost,
				em.grand_total,em.other_expense, em.approval,

				mh.main_heading_id, mh.main_heading, mh.main_details,

				sh.sub_heading_id, sh.sub_heading,

				pd.product_table_id, pd.product_description,pd.product_id, pm.item_name,pm.item_code,
				pd.unit_id, um.unit_name,
				pd.quantity, pd.unit_price, pd.amount
			");
        $this->db->from("estimation_master em");
        $this->db->join("estimation_main_heading mh", "em.estimation_id  = mh.estimation_master_id", "left");
        $this->db->join("estimation_sub_heading sh", "mh.main_heading_id = sh.main_heading_id", "left");
        $this->db->join("estimation_product_details pd", "sh.sub_heading_id = pd.sub_heading_id", "left");
        $this->db->join("item_master pm", "pd.product_id = pm.item_id", "left");
        $this->db->join("unit_master um", "pd.unit_id = um.unit_id", "left");

        $this->db->where("em.estimation_id", $estimation_id);



        $this->db->order_by("mh.main_heading_id, sh.sub_heading_id, pd.product_table_id");

        return $this->db->get()->result_array();
    }


    public function update_enquiry_data($enquiry_id, $data)
    {
        $this->db->where('enquiry_id', $enquiry_id);
        return $this->db->update('enquiry_master', $data);
    }

    public function list_survey_reports($survey_id = null)
    {
        $this->db->select('
			em.enquiry_id,
			em.branch_id,
			em.enquiry_code,
			em.enquiry_category,
			em.enquiry_date,
			em.enquiry_source,
			em.enquiry_customer,
			em.project_name,
			em.project_subject,
			em.project_location,

			ssm.survey_id,
			ssm.scheduled_date,
			ssm.start_time,
			ssm.end_time,
			ssm.scheduled_hours,
			ssm.actual_date,
			ssm.actual_start_time,
			ssm.actual_end_time,
			ssm.actual_hours,
			ssm.survey_comments,
			ssm.material_details,
			ssm.visit_type,
			ssm.payment_status,
			ssm.updated_on,

			bm.branch_name,
			u.user_name as preparedby,
			emps.employee_name as surveyor,
			GROUP_CONCAT(sf.file_name) as file_names
		');
        $this->db->from('enquiry_master em');
        $this->db->join('site_survey_master ssm', 'ssm.enquiry_id = em.enquiry_id', 'inner');
        $this->db->join('survey_files sf', 'sf.survey_id = ssm.survey_id', 'left');
        $this->db->join('branch_master bm', 'bm.branch_id = em.branch_id', 'left');
        $this->db->join('users u', 'u.user_id  = em.created_by', 'left');
        $this->db->join('employee_master emps', 'emps.employee_id = ssm.assigned_person_id', 'left');
        // $this->db->where('em.enquiry_status !=', 1);
        // $this->db->where('em.site_survey', 1);

        if ($survey_id !== null) {
            $this->db->where('ssm.survey_id', $survey_id);
        }

        $this->db->group_by('ssm.survey_id');
        $this->db->order_by('ssm.updated_on', 'DESC');

        $query = $this->db->get();

        if ($survey_id !== null) {
            return $query->row_array();  // single record
        }
        return $query->result_array();   // multiple
    }
    public function get_all_estimation_details($estimation_id = null)
    {
        $this->db->select("
        em.estimation_id, 
        em.enquiry_id,
        em.estimation_date,
        em.sub_total,
        em.grand_total,
        em.approval,

        em.margin_percentage,
        em.margin_amount,

        em.freight_amount,
		em.freight_percentage,

        em.bank_charge,
        em.travel_expense,
        em.inspection_cost,
        em.other_expense,

        en.enquiry_code,
        en.enquiry_date,
        en.enquiry_category, 

        c.customer_name,
        b.branch_name,

        mh.main_heading_id,
        mh.main_heading,
        mh.main_details,

        sh.sub_heading_id,
        sh.sub_heading,

        pd.product_table_id,
        pd.product_description,        
        pd.unit_id,        
        pd.quantity,
        pd.unit_price,        
        pd.amount,

        pm.item_name,
        um.unit_name,
		u.user_name as preparedby
    ");
        $this->db->from("estimation_master em");
        $this->db->join("estimation_main_heading mh", "em.estimation_id  = mh.estimation_master_id", "left");
        $this->db->join("estimation_sub_heading sh", "mh.main_heading_id = sh.main_heading_id", "left");
        $this->db->join("estimation_product_details pd", "sh.sub_heading_id = pd.sub_heading_id", "left");
        $this->db->join("item_master pm", "pd.product_id = pm.item_id", "left");
        $this->db->join("unit_master um", "pd.unit_id = um.unit_id", "left");
        $this->db->join("enquiry_master en", "em.enquiry_id = en.enquiry_id", "left");
        $this->db->join("customer_master c", "en.enquiry_customer = c.customer_id", "left");
        $this->db->join("branch_master b", "en.branch_id = b.branch_id", "left");
        $this->db->join('users u', 'u.user_id  = em.created_by', 'left');


        if ($estimation_id !== null) {
            $this->db->where("em.estimation_id", $estimation_id);
        }

        $this->db->order_by("em.estimation_id, mh.main_heading_id, sh.sub_heading_id, pd.product_table_id");

        return $this->db->get()->result_array();
    }

    public function get_estimation_master()
    {
        $this->db->select("
        em.estimation_id, 
        em.enquiry_id,
        em.estimation_date,
        em.sub_total,
        em.grand_total,
        em.approval,
        em.discount_amount,
        em.margin_amount,
        em.freight_amount,
        em.bank_charge,
        em.travel_expense,
        em.inspection_cost,
        em.other_expense,

        en.enquiry_code,
        en.enquiry_date,
        en.enquiry_category, 

        c.customer_name,
        b.branch_name,
        u.user_name as preparedby
    ");
        $this->db->from("estimation_master em");
        $this->db->join("enquiry_master en", "em.enquiry_id = en.enquiry_id", "left");
        $this->db->join("customer_master c", "en.enquiry_customer = c.customer_id", "left");
        $this->db->join("branch_master b", "en.branch_id = b.branch_id", "left");
        $this->db->join('users u', 'u.user_id  = en.created_by', 'left');

        $this->db->order_by('em.estimation_id', 'DESC');  // latest first

        return $this->db->get()->result_array();
    }

    /* public function get_quotation_master()
    {
        $this->db->select("
        qm.qtn_id,
        qm.quotation_code,
        qm.quotation_date,
        qm.quotation_type,
        qm.enquiry_id,
        qm.estimation_id,
        qm.sub_total,
        qm.estimation_amount,
        qm.total_before_discount,
        qm.discount_percentage,
        qm.discount_amount,
        qm.vat_required,
        qm.total_before_vat,
        qm.vat_percentage,
        qm.vat_amount,
        qm.grand_total,
        qm.payment_term,
        qm.delivery_term,
        qm.terms_condition,
        qm.validity,
        qm.aproval,
        qm.quotation_revision,
		qm.created_on,

        en.enquiry_code,
        en.enquiry_date,
        c.customer_name,
        b.branch_name,
        u.user_name as preparedby
    ");
        $this->db->from("quotation_master qm");
        $this->db->join("enquiry_master en", "qm.enquiry_id = en.enquiry_id", "left");
        $this->db->join("customer_master c", "en.enquiry_customer = c.customer_id", "left");
        $this->db->join("branch_master b", "en.branch_id = b.branch_id", "left");
        $this->db->join("users u", "u.user_id = qm.created_by", "left");
        $this->db->where("qm.active", 1);
        $this->db->order_by("qm.qtn_id", "DESC");

        return $this->db->get()->result_array();
    }*/
    public function get_quotation_master()
    {
        // Step 1: Get list with quotation types (for join logic)
        $this->db->select("
        qm.qtn_id,
        qm.quotation_code,
        qm.quotation_date,
        qm.quotation_type,
        qm.enquiry_id,
        qm.estimation_id,
        qm.quotation_customer,
        qm.quotation_branch_id,
        qm.project_name,
        qm.sub_total,
        qm.estimation_amount,
        qm.total_before_discount,
        qm.discount_percentage,
        qm.discount_amount,
        qm.vat_required,
        qm.total_before_vat,
        qm.vat_percentage,
        qm.vat_amount,
        qm.grand_total,
        qm.payment_term,
        qm.delivery_term,
        qm.terms_condition,
        qm.validity,
        qm.aproval,
        qm.quotation_revision,
        qm.created_on,

        -- Enquiry Details (normal quotation only)
        en.enquiry_code,
        en.enquiry_date,

        c.customer_name,
        b.branch_name,
        u.user_name AS preparedby
        ");

        $this->db->from("quotation_master qm");

        // 🔹 We will join enquiry & estimation *conditionally* using OR logic
        // But left join will not break direct quotation, so it's safe to keep.
        $this->db->join("enquiry_master en", "qm.enquiry_id = en.enquiry_id AND qm.quotation_type != 'direct'", "left");

        // Customer join (dynamic)
        $this->db->join(
            "customer_master c",
            "(
            (qm.quotation_customer = c.customer_id)
        )",
            "left"
        );

        /*--------------------------------------
        //Commented on 14/07/2026
        // Branch join (dynamic)
        // $this->db->join(
        //     "branch_master b",
        //     "(
        //     (qm.quotation_type != 'direct' AND en.branch_id = b.branch_id) OR
        //     (qm.quotation_type = 'direct' AND qm.quotation_branch_id = b.branch_id)
        // )",
        //     "left"
        // );
        //-----------------------------------------
        */
        // Branch join
        $this->db->join(
            "branch_master b",
            "qm.quotation_branch_id = b.branch_id",
            "left"
        );

        // User join
        $this->db->join("users u", "u.user_id = qm.created_by", "left");

        $this->db->where("qm.active", 1);
        $this->db->order_by("qm.qtn_id", "DESC");

        return $this->db->get()->result_array();
    }
    // public function get_quotation_master_by_id($qtn_id)
    // {
    //     $this->db->select("*");
    //     $this->db->from("quotation_master qm");

    //     // Left join dynamic customer & branch info based on quotation type
    //     $this->db->join(
    //         "customer_master c",
    //         "(qm.quotation_type != 'direct' AND qm.enquiry_id = c.customer_id) OR
    //      (qm.quotation_type = 'direct' AND qm.quotation_customer = c.customer_id)",
    //         "left"
    //     );
    //     $this->db->join(
    //         "branch_master b",
    //         "(qm.quotation_type != 'direct' AND qm.enquiry_id = b.branch_id) OR
    //      (qm.quotation_type = 'direct' AND qm.quotation_branch_id = b.branch_id)",
    //         "left"
    //     );
    //     $this->db->join("users u", "u.user_id = qm.created_by", "left");

    //     $this->db->where("qm.qtn_id", $qtn_id);
    //     return $this->db->get()->result_array();
    // }

  public function get_quotation_master_by_id($qtn_id)
    {
        $this->db->select("
            qm.*,

            c.customer_name,
            c.customer_address,
            c.customer_email,
            c.customer_TR_no,
            c.contact_number,

            cd.contact_name,

            b.branch_name,
            b.branch_header,
            b.branch_footer,
            b.branch_contact,
            b.branch_email,
            b.branch_location,
            b.branch_address,
            b.branch_web,
            b.branch_stamp,
            b.branch_trn,

            u.user_name,

            e.employee_name AS prepared_by_name
        ");

        $this->db->from("quotation_master qm");

        $this->db->join(
            "customer_master c",
            "c.customer_id = qm.quotation_customer",
            "left"
        );

        $this->db->join(
            "branch_master b",
            "b.branch_id = qm.quotation_branch_id",
            "left"
        );

        // User who created the quotation
        $this->db->join(
            "users u",
            "u.user_id = qm.created_by",
            "left"
        );

        // Employee who prepared the quotation
        $this->db->join(
            "employee_master e",
            "e.employee_id = qm.prepared_by",
            "left"
        );

        $this->db->join(
            "customer_contact_details cd",
            "cd.customer_id = c.customer_id",
            "left"
        );

        $this->db->where("qm.qtn_id", $qtn_id);

        return $this->db->get()->result_array();
    }



    /* public function get_all_quotation_details($qtn_id)
    {
        $this->db->select("
        qm.qtn_id,
        qm.quotation_code,
        qm.quotation_date,
        qm.enquiry_id,
        qm.estimation_id,
        qm.sub_total,
        qm.estimation_amount,
        qm.total_before_discount,
        qm.discount_percentage,
        qm.discount_amount,
        qm.vat_required,
        qm.total_before_vat,
        qm.vat_percentage,
        qm.vat_amount,
        qm.grand_total,
        qm.payment_term,
        qm.delivery_term,
        qm.terms_condition,
        qm.validity,
        qm.quotation_status,
        qm.quotation_revision,

        en.enquiry_code,
        en.enquiry_date,
        en.enquiry_customer,
        es.estimation_code,
        c.customer_name,
        b.branch_name,
        u.user_name as preparedby,

        mh.id as main_heading_id,
        mh.main_heading,
        mh.description,

        sh.id as sub_heading_id,
        sh.subheading as sub_heading,

        pd.id,
        pd.prd_description as product_description,
        pd.unit_id,
        pd.qty as quantity,
        pd.unit_price,
        pd.amount,

        pm.item_name,
        um.unit_name
    ");
        $this->db->from("quotation_master qm");
        $this->db->join("quotation_main_heading mh", "qm.qtn_id = mh.qtn_id", "left");
        $this->db->join("quotation_subheading sh", "mh.id = sh.main_heading_id", "left");
        $this->db->join("quotation_products pd", "sh.id = pd.sub_heading_id", "left");
        $this->db->join("item_master pm", "pd.prd_id = pm.item_id", "left");
        $this->db->join("unit_master um", "pd.unit_id = um.unit_id", "left");
        $this->db->join("enquiry_master en", "qm.enquiry_id = en.enquiry_id", "left");
        $this->db->join("estimation_master es", "qm.estimation_id = es.estimation_id", "left");
        $this->db->join("customer_master c", "en.enquiry_customer = c.customer_id", "left");
        $this->db->join("branch_master b", "en.branch_id = b.branch_id", "left");
        $this->db->join("users u", "u.user_id = qm.created_by", "left");

        $this->db->where("qm.qtn_id", $qtn_id);
        $this->db->where("qm.active", 1);
        $this->db->order_by("qm.qtn_id, mh.id, sh.id, pd.id");

        return $this->db->get()->result_array();
    }*/
    public function get_all_quotation_details($qtn_id)
    {
        // Get quotation type first
        $qtn = $this->db->select("quotation_type")
            ->from("quotation_master")
            ->where("qtn_id", $qtn_id)
            ->get()->row();

        if (!$qtn) {
            return [];
        }

        $is_direct = ($qtn->quotation_type == "direct");

        // -------------------------------
        // Build SELECT dynamically
        // -------------------------------

        $select = "
        qm.qtn_id,
        qm.quotation_code,
        qm.quotation_date,
        qm.quotation_type,
        qm.enquiry_id,
        qm.estimation_id,
        qm.quotation_customer,
        qm.quotation_branch_id,
        qm.project_name,

        qm.sub_total,
        qm.estimation_amount,
        qm.total_before_discount,
        qm.discount_percentage AS master_discount_percentage,
       qm.discount_amount AS master_discount_amount,
        qm.vat_required,
        qm.total_before_vat,
        qm.vat_percentage,
        qm.vat_amount,
        qm.other_charge,
        qm.grand_total,
        qm.payment_term,
        qm.delivery_term,
        qm.terms_condition,
        qm.validity,
        qm.quotation_status,
        qm.quotation_revision,
        qm.project_name,

        c.customer_name,
        b.branch_name,
        u.user_name as preparedby,

        mh.id as main_heading_id,
        mh.main_heading,
        mh.description,

        sh.id as sub_heading_id,
        sh.subheading as sub_heading,

        pd.id,
        pd.prd_description as product_description,
        pd.unit_id,
        pd.qty as quantity,
        pd.unit_price,
        pd.amount,
        pd.discount_amount,
        pd.taxable_amount,

        pm.item_name,
        um.unit_name
    ";

        // Add enquiry & estimation fields ONLY if not direct
        if (!$is_direct) {
            $select .= ",
            en.enquiry_code,
            en.enquiry_date,
            en.enquiry_customer,
            es.estimation_code
        ";
        }

        $this->db->select($select);
        $this->db->from("quotation_master qm");

        // Main joins
        $this->db->join("quotation_main_heading mh", "qm.qtn_id = mh.qtn_id", "left");
        $this->db->join("quotation_subheading sh", "mh.id = sh.main_heading_id", "left");
        $this->db->join("quotation_products pd", "sh.id = pd.sub_heading_id", "left");

        // Item & Unit
        $this->db->join("item_master pm", "pd.prd_id = pm.item_id", "left");
        $this->db->join("unit_master um", "pd.unit_id = um.unit_id", "left");

        // -------------------------------
        // NORMAL QUOTATION
        // -------------------------------
        if (!$is_direct) {
            $this->db->join("enquiry_master en", "qm.enquiry_id = en.enquiry_id", "left");
            $this->db->join("estimation_master es", "qm.estimation_id = es.estimation_id", "left");

            // Customer / Branch from enquiry
            $this->db->join("customer_master c", "qm.quotation_customer = c.customer_id", "left");
            $this->db->join("branch_master b", "en.branch_id = b.branch_id", "left");
        } else {
            // -------------------------------
            // DIRECT QUOTATION
            // -------------------------------
            $this->db->join("customer_master c", "qm.quotation_customer = c.customer_id", "left");
            $this->db->join("branch_master b", "qm.quotation_branch_id = b.branch_id", "left");
        }

        // Created by
        $this->db->join("users u", "u.user_id = qm.created_by", "left");

        $this->db->where("qm.qtn_id", $qtn_id);
        $this->db->where("qm.active", 1);
        $this->db->order_by("qm.qtn_id, mh.id, sh.id, pd.id");

        return $this->db->get()->result_array();
    }



//  public function get_quotation($qtn_id)
// {
//     $this->db->select('
//         qm.*,

//         c.customer_name,
//         c.customer_code,
//         c.customer_TR_no,
//         c.customer_address,
//         c.customer_email,
//         c.contact_number,

//         b.branch_name,
//         b.branch_code,

//         e.enquiry_code,
//         e.enquiry_date
//     ');

//     $this->db->from('quotation_master qm');

//     // enquiry (optional)
//     $this->db->join('enquiry_master e', 'e.enquiry_id = qm.enquiry_id', 'left');

//     // customer (CORRECT source)
//     $this->db->join('customer_master c', 'c.customer_id = qm.quotation_customer', 'left');

//     // 🔥 FIX: branch should fallback properly
//     $this->db->join(
//         'branch_master b',
//         'b.branch_id = IFNULL(e.branch_id, qm.quotation_branch_id)',
//         'left'
//     );

//     $this->db->where('qm.qtn_id', $qtn_id);

//     return $this->db->get()->row_array();
// }

public function get_quotation($qtn_id)
{
    $this->db->select('
        qm.*,
        c.customer_id,
        c.customer_name,
        c.customer_code,
        c.customer_TR_no,
        c.customer_address,
        c.customer_email,
        c.contact_number,

        b.branch_name,
        b.branch_code,

        e.enquiry_code,
        e.enquiry_date
    ');

    $this->db->from('quotation_master qm');

    // enquiry (optional)
    $this->db->join('enquiry_master e', 'e.enquiry_id = qm.enquiry_id', 'left');

    // customer (CORRECT source)
    $this->db->join('customer_master c', 'c.customer_id = qm.quotation_customer', 'left');

    // 🔥 FIX: branch should fallback properly
    $this->db->join(
        'branch_master b',
        'b.branch_id = IFNULL(e.branch_id, qm.quotation_branch_id)',
        'left'
    );

    $this->db->where('qm.qtn_id', $qtn_id);

    return $this->db->get()->row_array();
}
    /**
     * Get all Main Headings for a Quotation
     */
    public function get_main_headings($qtn_id)
    {
        return $this->db->where('qtn_id', $qtn_id)
            ->order_by('id', 'asc')
            ->get('quotation_main_heading')
            ->result_array();
    }

    /**
     * Get Sub Headings under a Main Heading
     */
    public function get_sub_headings($qtn_id, $main_id)
    {
        return $this->db->where('qtn_id', $qtn_id)
            ->where('main_heading_id', $main_id)
            ->order_by('id', 'asc')
            ->get('quotation_subheading')
            ->result_array();
    }

    /**
     * Get Products under a Sub Heading
     */
    public function get_products($qtn_id, $sub_id)
    {
        $this->db->select('qp.*, p.item_name as product_name, u.unit_name');
        $this->db->from('quotation_products qp');
        $this->db->join('item_master p', 'p.item_id  = qp.prd_id', 'left');
        $this->db->join('unit_master u', 'u.unit_id = qp.unit_id', 'left');
        $this->db->where('qp.qtn_id', $qtn_id);
        $this->db->where('qp.sub_heading_id', $sub_id);
        $this->db->order_by('qp.id', 'asc');
        return $this->db->get()->result_array();
    }

    /**
     * Get all products (flat list, without grouping)
     */
    public function get_all_products($qtn_id)
    {
        $this->db->select('qp.*, p.item_name, u.unit_name');
        $this->db->from('quotation_products qp');
        $this->db->join('item_master p', 'p.item_id  = qp.prd_id', 'left');
        $this->db->join('unit_master u', 'u.unit_id = qp.unit_id', 'left');
        $this->db->where('qp.qtn_id', $qtn_id);
        return $this->db->get()->result_array();
    }

    public function generate_so_code()
    {
        // get the latest SO code
        $this->db->select('so_code');
        $this->db->from('sales_order_master');
        $this->db->order_by('so_id', 'DESC'); // assuming 'id' is your PK
        $this->db->limit(1);
        $query = $this->db->get();

        $year = date('Y'); // current year
        $prefix = "SO{$year}-"; // prefix format

        if ($query->num_rows() > 0) {
            $last_code = $query->row()->so_code;
            // Extract the number part
            $last_number = (int)substr($last_code, -4);
            $new_number = str_pad($last_number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $new_number = "0001";
        }

        return $prefix . $new_number;
    }
    public function update_invoice_status($data, $invoice_id)
    {
        $this->db->where('invoice_id', $invoice_id);
        $this->db->update('invoice_master', $data);

        return $this->db->affected_rows() > 0;
    }
    public function get_invoice_details($invoice_id)
    {
        return $this->db->where('invoice_id', $invoice_id)
            ->get('invoice_master')
            ->row_array();
    }

    public function get_invoice_products($invoice_id)
    {
        $this->db->select('ip.*, im.item_name, im.item_code'); // Select columns from both tables
        $this->db->from('invoice_product ip');               // Main table
        $this->db->join('item_master im', 'ip.product_id = im.item_id', 'left'); // Join item_master
        $this->db->where('ip.invoice_id', $invoice_id);     // Filter by invoice
        return $this->db->get()->result_array();            // Return as array
    }

    public function insert_stock_entry($data)
    {
        return $this->db->insert('stock_details', $data);
    }
 public function get_invoice_complete_details($invoice_id)
{
    $select = '
        i.*,

        d.del_id,
        d.delivery_code,
        d.delivery_date,
        d.deliverd_by,
        d.delivery_mode,

        so.so_id,
        so.so_code,
        so.so_date,
        so.so_revision,

        q.qtn_id,
        q.quotation_code,
        q.quotation_date,

        c.customer_id,
        c.customer_name,
        c.customer_TR_no,

        b.branch_name
    ';

    $this->db->select($select);
    $this->db->from('invoice_master i');

    $this->db->join('delivery_master d', 'd.del_id = i.delivery_id', 'left');

    $this->db->join('sales_order_master so', 'so.so_id = i.so_id', 'left');

    $this->db->join('quotation_master q', 'q.qtn_id = i.quotation_id', 'left');

    // IMPORTANT FIX
    $this->db->join('customer_master c', 'c.customer_id = i.invoice_customer', 'left');

    // IMPORTANT FIX
    $this->db->join('branch_master b', 'b.branch_id = i.branch_id', 'left');

    $this->db->where('i.invoice_id', $invoice_id);

    return $this->db->get()->row_array();
}
    public function get_invoice_address_details($invoice_id)
    {
        $select = '
        so.billing_customer_address, 
        so.billing_emirates, 
        so.shipping_address, 
        so.shipping_emirate
    ';

        $this->db->select($select);
        $this->db->from('invoice_master i');
        $this->db->join('sales_order_addres so', 'so.so_id = i.so_id', 'left');
        $this->db->where('i.invoice_id', $invoice_id);

        return $this->db->get()->row_array();
    }
 public function saveSalesReturn($invoice_id, $data)
{
    $this->db->trans_start();

    // Get Draft / Posted status from form
    $status = strtolower(trim($data['return_status'] ?? 'draft'));

    // 1. Insert master
    $master = [
        'invoice_id'            => $invoice_id,
        'sales_return_date'     => date('Y-m-d'),
        'sub_total'             => $data['sub_total'],
        'discount_percentage'   => $data['discount_per'],
        'discount_amount'       => $data['discount_amt'],
        'vat_percentage'        => $data['vat_per'],
        'vat_amount'            => $data['vat_amount'],
        'grand_total'           => $data['grand_total'],
        'created_on'            => date('Y-m-d H:i:s'),
        'created_by'            => $this->session->userdata('user_id')
    ];

    $this->db->insert('sales_return_master', $master);

    $sales_return_id = $this->db->insert_id();


    // 2. Loop through products
    foreach ($data['return_quantity'] as $product_id => $qty) {

        // Skip zero quantity rows
        if ((float)$qty <= 0) {
            continue;
        }

        $unit_price   = $data['unit_price'][$product_id] ?? 0;
        $total_amount = $unit_price * $qty;

        $condition = $data['product_condition'][$product_id] ?? '';
        $reason    = $data['return_reason'][$product_id] ?? '';
        $remark    = $data['remark'][$product_id] ?? '';


        // 2a. Insert sales return product
        $productData = [
            'sales_return_id'   => $sales_return_id,
            'product_id'        => $product_id,
            'unit_price'        => $unit_price,
            'return_quantity'   => $qty,
            'total_amount'      => $total_amount,
            'reason'            => $reason,
            'product_condition' => $condition,
            'remark'            => $remark
        ];

        $this->db->insert('sales_return_products', $productData);


        // ==================================================
        // STOCK / SCRAP ENTRY ONLY WHEN RETURN IS POSTED
        // ==================================================
        if ($status === 'posted') {

            // GOOD PRODUCT -> STOCK IN
            if ($condition != 'Damaged') {

                $stock = [
                    'stock_type'   => 'IN',
                    'trans_id'     => $sales_return_id,
                    'stock_date'   => date('Y-m-d'),
                    'year'         => date('Y'),
                    'product_id'   => $product_id,
                    'item_desc'    => $remark,
                    'quantity'     => $qty,
                    'price'        => $unit_price,
                    'stock_value'  => $qty * $unit_price,
                    'remark'       => 'Sales return',
                    'item_remark'  => $remark,
                    'created_by'   => $this->session->userdata('user_id'),
                    'created_date' => date('Y-m-d H:i:s'),
                    'invoice_id'   => $invoice_id
                ];

                $this->db->insert('stock_details', $stock);

            } else {

                // DAMAGED PRODUCT -> SCRAP STOCK

                // Extra safety against duplicate scrap entry
                $existingScrap = $this->db
                    ->where('transaction_id', $sales_return_id)
                    ->where('product_id', $product_id)
                    ->get('scrap_stock_details')
                    ->row();

                if (!$existingScrap) {

                    $scrap = [
                        'product_id'     => $product_id,
                        'quantity'       => $qty,
                        'unit_price'     => $unit_price,
                        'date'           => date('Y-m-d'),
                        'remark'         => $reason,
                        'transaction_id' => $sales_return_id
                    ];

                    $this->db->insert('scrap_stock_details', $scrap);
                }
            }
        }
    }


    // ==================================================
    // MARK INVOICE AS SALES RETURN ONLY WHEN POSTED
    // ==================================================
    if ($status === 'posted') {

        $this->db
            ->where('invoice_id', $invoice_id)
            ->update('invoice_master', [
                'sales_return' => 1,
                'updated_on'   => date('Y-m-d H:i:s'),
                'updated_by'   => $this->session->userdata('user_id')
            ]);
    }


    $this->db->trans_complete();

    return $this->db->trans_status();
}
    function get_tax_invoice_list()
    {
        $query = $this->db->query("select * from invoice_master  e, customer_master c, enquiry_master i where i.enquiry_customer=c.customer_id and e.enquiry_id=i.enquiry_id and invoice_type in('sales','direct') and fully_delivered=0 order by invoice_date desc");
        return $query->result();
    }
    /*function get_debt_invoice_list($id, $account_id)
	{
		$query = $this->db->query("select one.*, two.paid_amt from (select * from invoice_master where invoice_customer=$id and cancelled=0 order by invoice_date desc , invoice_code desc)as one left join(select trans_id, sum(amount)as paid_amt from voucher_transaction where cancel=0 and voucher_type='R' and drcr_type='Cr' and account_id=$account_id group by trans_id )as two on(one.invoice_id=two.trans_id) group by invoice_code ");
		return $query->result();

	}*/
    function get_debt_invoice_list($id, $account_id)
{
    $sql = "
        SELECT one.*, two.paid_amt
        FROM (
            SELECT * 
            FROM invoice_master 
            WHERE invoice_customer = ? 
              AND cancelled = 0
              AND invoice_status IN ('Active', 'Posted')
        ) AS one
        LEFT JOIN (
            SELECT trans_id, SUM(amount) AS paid_amt
            FROM voucher_transaction
            WHERE cancel = 0 
              AND voucher_type = 'R' 
              AND drcr_type = 'Cr' 
              AND account_id = ?
            GROUP BY trans_id
        ) AS two
        ON one.invoice_id = two.trans_id
        GROUP BY one.invoice_code
        ORDER BY one.invoice_date DESC, one.invoice_code DESC
    ";

    $query = $this->db->query($sql, array($id, $account_id));

    return $query->result();
}
    function get_grn_master_data($id, $account_id)
    {
        $query = $this->db->query("select one.*, two.paid_amt from (select * from purchase_grn_master where supplier_id=$id order by grn_date desc , grn_code desc)as one left join(select trans_id, sum(amount)as paid_amt from voucher_transaction where cancel=0 and voucher_type='P' and drcr_type='Dr' and account_id=$account_id group by trans_id)as two on(one.grn_id=two.trans_id) group by grn_code ");

        return $query->result();
    }

    public function get_tax_detailed($from_date = null, $to_date = null)
    {
        $this->db->select('
        i.invoice_id,
        i.invoice_code,
        i.invoice_date,
        i.total_beforevat AS taxable,
        i.vat_amount AS vat,
        c.customer_id,
        c.customer_name AS customer_name,
        c.emirate AS emirate
    ');
        $this->db->from('invoice_master i');
        $this->db->join('customer_master c', 'i.invoice_customer = c.customer_id', 'left');
        // $this->db->where_in('i.invoice_type', ['TI', 'DI']);
        $this->db->where('i.cancelled', 0);

        if (!empty($from_date) && !empty($to_date)) {
            $this->db->where('i.invoice_date >=', $from_date);
            $this->db->where('i.invoice_date <=', $to_date);
        }

        $this->db->order_by('c.emirate', 'ASC');
        $this->db->order_by('c.customer_name', 'ASC');
        $this->db->order_by('i.invoice_date', 'ASC');

        $query = $this->db->get();
        return $query->result();
    }
    public function get_tax_summary($from_date = null, $to_date = null)
    {
        $this->db->select('
				SUM(total_beforevat) AS taxable, 
				SUM(vat_amount) AS vat
			');
        $this->db->from('invoice_master');
        //$this->db->where_in('inv_type', ['TI', 'DI']);
        $this->db->where('cancelled', 0);

        if (!empty($from_date) && !empty($to_date)) {
            $this->db->where('invoice_date >=', $from_date);
            $this->db->where('invoice_date <=', $to_date);
        }

        $query = $this->db->get();
        return $query->row(); // single summary row
    }
    public function insert_stock_details($stock_data)
    {
        return $this->db->insert_batch('stock_details', $stock_data);
    }

    // --------------------------PROJECT MANAGEMENT START---------------------


    public function get_all_sales_orders()
    {
        $this->db->select('
        so.so_id,
        so.so_code,
        so.qtn_id,
        qm.project_name,
        cm.customer_name,
        bm.branch_name
    ');
        $this->db->from('sales_order_master so');
        $this->db->join('quotation_master qm', 'qm.qtn_id = so.qtn_id', 'left');
        $this->db->join('customer_master cm', 'cm.customer_id = qm.quotation_customer', 'left');
        $this->db->join('branch_master bm', 'bm.branch_id = qm.quotation_branch_id', 'left');
        // Exclude SOs already used in project_master
        $this->db->where("so.so_id NOT IN (SELECT so_id FROM project_master)", NULL, FALSE);
        $this->db->order_by('so.so_date', 'DESC');

        return $this->db->get()->result_array();
    }


    public function get_sales_order_by_id($so_id)
    {
        $this->db->select('
        so.so_id,
        so.so_code,
        so.qtn_id,
        qm.project_name,
        cm.customer_name,
        bm.branch_name
    ');
        $this->db->from('sales_order_master so');
        $this->db->join('quotation_master qm', 'qm.qtn_id = so.qtn_id', 'left');
        $this->db->join('customer_master cm', 'cm.customer_id = qm.quotation_customer', 'left');
        $this->db->join('branch_master bm', 'bm.branch_id = qm.quotation_branch_id', 'left');
        $this->db->where('so.so_id', $so_id);

        return $this->db->get()->row_array();
    }


    public function get_all_products_by_so($so_id)
    {
        $this->db->select('sop.*, im.item_name, u.unit_name');
        $this->db->from('sales_order_products sop');
        $this->db->join('item_master im', 'im.item_id = sop.product_id', 'left');
        $this->db->join('unit_master u', 'u.unit_id = sop.unit_id', 'left');
        $this->db->where('sop.so_id', $so_id);
        return $this->db->get()->result_array();
    }
    public function approve_quotation($quotation_id, $user_id, $remarks = '')
    {
        return $this->db
            ->where('qtn_id', $quotation_id)
            ->update('quotation_master', [
                'aproval'          => 1,
                'approved_by'      => $user_id,
                'approved_on'      => date('Y-m-d H:i:s'),
                'approval_remarks' => $remarks
            ]);
    }
    public function reset_quotation_approval_by_enquiry($enquiry_id)
    {
        return $this->db
            ->where('enquiry_id', $enquiry_id)
            ->update('quotation_master', [
                'aproval'     => 0,
                'approved_by' => null,
                'approved_on' => null
            ]);
    }
    /* ================= APPROVE QUOTATION WITH LPO ================= */
    public function approve_quotation_with_lpo($quotation_id, $data)
    {
        return $this->db
            ->where('qtn_id', $quotation_id)
            ->update('quotation_master', $data);
    }
public function generate_quotation_code()
{
    // Only consider VALID NEW FORMAT records
    $this->db->select("MAX(CAST(SUBSTRING_INDEX(quotation_code, '-', -1) AS UNSIGNED)) as max_no");
    $this->db->from('quotation_master');
    $this->db->where("quotation_code REGEXP", 'QTN-[0-9]{6}-[0-9]+$');

    $row = $this->db->get()->row();

    // FORCE RESET IF DATA IS CORRUPTED
    $next = (!empty($row->max_no) && is_numeric($row->max_no)) ? $row->max_no + 1 : 1;

    return 'QTN-' . date('dmy') . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
}
    public function get_reference_data($enquiry_id = null, $quotation_id = null)
    {
        /* ===========================
       CASE 1 : ENQUIRY BASED
       =========================== */
        if (!empty($enquiry_id)) {

            $this->db->select('
            em.enquiry_code        AS reference_code,
            em.enquiry_date        AS reference_date,
            em.enquiry_category    AS reference_type,
            em.project_name,
            em.project_location,
            em.branch_id,

            cm.customer_name,
            cm.customer_TR_no,
            cm.customer_email,
            cm.contact_number,
            cm.customer_address,
            cm.emirate,

            br.branch_name,
            br.branch_header,
            br.branch_footer,
            br.branch_contact,
            br.branch_email,
            br.branch_location,
            br.branch_address,
            br.branch_web,

            u.user_name
        ');
            $this->db->from('enquiry_master em');
            $this->db->join('customer_master cm', 'em.enquiry_customer = cm.customer_id');
            $this->db->join('branch_master br', 'em.branch_id = br.branch_id');
            $this->db->join('users u', 'u.user_id = em.created_by');
            $this->db->where('em.enquiry_id', $enquiry_id);

            return $this->db->get()->row_array();
        }

        /* ===========================
       CASE 2 : DIRECT QUOTATION
       =========================== */
        if (!empty($quotation_id)) {

            $this->db->select('
            qm.quotation_code      AS reference_code,
            qm.quotation_date      AS reference_date,
            "Direct Quotation"     AS reference_type,
            qm.project_name,
            ""                     AS project_location,
            qm.quotation_branch_id AS branch_id,

            cm.customer_name,
            cm.customer_TR_no,
            cm.customer_email,
            cm.contact_number,
            cm.customer_address,
            cm.emirate,

            br.branch_name,
            br.branch_header,
            br.branch_footer,
            br.branch_contact,
            br.branch_email,
            br.branch_location,
            br.branch_address,
            br.branch_web,

            u.user_name
        ');
            $this->db->from('quotation_master qm');
            $this->db->join('customer_master cm', 'qm.quotation_customer = cm.customer_id');
            $this->db->join('branch_master br', 'qm.quotation_branch_id = br.branch_id');
            $this->db->join('users u', 'u.user_id = qm.created_by');
            $this->db->where('qm.qtn_id', $quotation_id);

            return $this->db->get()->row_array();
        }

        return [];
    }

    public function generate_invoice_code($prefix = 'INV')
    {
        $this->db->select('invoice_code');
        $this->db->from('invoice_master');
        $this->db->like('invoice_code', $prefix . '-', 'after');
        $this->db->order_by('invoice_id', 'DESC');
        $this->db->limit(1);

        $row = $this->db->get()->row_array();

        if (!empty($row)) {
            // Extract numeric part (INV-0005 → 5)
            $last_number = (int) preg_replace('/[^0-9]/', '', $row['invoice_code']);
            $next_number = $last_number + 1;
        } else {
            $next_number = 1;
        }

        return $prefix . '-' . str_pad($next_number, 4, '0', STR_PAD_LEFT);
    }
    /* ================= INVOICE MASTER ================= */
    // public function get_invoice_by_id($invoice_id)
    // {
    //     $this->db->select('
    //     im.*,
    //     bm.branch_name,
    //     bm.branch_header,
    //     bm.branch_footer,
    //     cm.customer_name,
    //     cm.customer_TR_no
    // ');
    //     $this->db->from('invoice_master im');
    //     $this->db->join('branch_master bm', 'bm.branch_id = im.branch_id', 'left');
    //     $this->db->join('customer_master cm', 'cm.customer_id = im.invoice_customer', 'left');
    //     $this->db->where('im.invoice_id', $invoice_id);
    //     return $this->db->get()->row_array();
    // }

    public function get_invoice_by_id($invoice_id)
    {
        $this->db->select('
            im.*,
            bm.branch_name,
            bm.branch_header,
            bm.branch_footer,

            som.qtn_id,

            qm.quotation_customer,
            cm.customer_name,
            cm.customer_TR_no
        ');

        $this->db->from('invoice_master im');

        $this->db->join('branch_master bm', 'bm.branch_id = im.branch_id', 'left');

        $this->db->join('sales_order_master som', 'som.so_id = im.so_id', 'left');

        $this->db->join('quotation_master qm', 'qm.qtn_id = som.qtn_id', 'left');

        $this->db->join('customer_master cm', 'cm.customer_id = im.invoice_customer', 'left');

        $this->db->where('im.invoice_id', $invoice_id);

        return $this->db->get()->row_array();
    }

    /* ================= INVOICE PRODUCTS ================= */
    public function get_invoice_products_1($invoice_id)
    {
        $this->db->select('
        ip.*,
        pm.product_name,
        um.unit_name
    ');
        $this->db->from('invoice_product ip');
        $this->db->join('product_master pm', 'pm.product_id = ip.product_id', 'left');
        $this->db->join('unit_master um', 'um.unit_id = ip.unit_id', 'left');
        $this->db->where('ip.invoice_id', $invoice_id);
        return $this->db->get()->result_array();
    }

    // public function update_invoice($invoice_id, $data)
    // {
    //     if (empty($invoice_id) || empty($data)) {
    //         return false;
    //     }

    //     // 🔒 Extra safety: prevent financial field updates from model level
    //     $blocked_fields = [
    //         'sub_total',
    //         'discount_percentage',
    //         'discount_amount',
    //         'vat_percentage',
    //         'vat_amount',
    //         'total_beforevat',
    //         'grand_total',
    //         'invoice_customer',
    //         'branch_id',
    //         'delivery_id',
    //         'so_id',
    //         'quotation_id',
    //         'enquiry_id'
    //     ];

    //     foreach ($blocked_fields as $field) {
    //         if (isset($data[$field])) {
    //             unset($data[$field]);
    //         }
    //     }

    //     $this->db->where('invoice_id', $invoice_id);
    //     $this->db->update('invoice_master', $data);

    //     return ($this->db->affected_rows() >= 0);
    // }

     public function update_invoice($invoice_id, $data)
{
    if (empty($invoice_id) || empty($data)) {
        return false;
    }

    $this->db->where('invoice_id', $invoice_id);
    $this->db->update('invoice_master', $data);

    return ($this->db->affected_rows() >= 0);
}

    public function get_invoice_list()
{
    $this->db->select('invoice_id, invoice_code');
    $this->db->from('invoice_master');
    // $this->db->where('approved', 1); // if applicable
    $this->db->order_by('invoice_id', 'DESC');

    return $this->db->get()->result();
}
public function get_invoice_list_new()
{
    $this->db->select('
        im.invoice_id,
        im.invoice_code,
        cm.customer_name
    ');
    $this->db->from('invoice_master im');
    $this->db->join('customer_master cm', 'cm.customer_id = im.invoice_customer', 'left');
    $this->db->where('im.cancelled', 0);
    $this->db->order_by('im.invoice_id', 'DESC');

    return $this->db->get()->result();
}
public function get_invoice_warranty_details($invoice_id)
{
    $this->db->select('
        im.invoice_date,
        im.invoice_customer,
        cm.customer_name,
        cm.customer_address as site_location
    ');

    $this->db->from('invoice_master im');
    $this->db->join('customer_master cm', 'cm.customer_id = im.invoice_customer', 'left');

    $this->db->where('im.invoice_id', $invoice_id);

    $row = $this->db->get()->row();

    if ($row) {
        return array(
            'customer_name' => $row->customer_name,
            'invoice_date'  => date('d-m-Y', strtotime($row->invoice_date)),
            'site_location' => $row->site_location
        );
    }

    return false;
}

public function get_warranty_list()
{
    $this->db->select('w.*, im.invoice_code');
    $this->db->from('warranty_master w');
    $this->db->join('invoice_master im', 'im.invoice_id = w.invoice_id', 'left');
    $this->db->order_by('w.warranty_id', 'DESC');

    return $this->db->get()->result();
}

public function get_warranty_by_id($warranty_id)
{
    $this->db->select('
        w.*,
        im.invoice_code,
        cm.customer_name
    ');

    $this->db->from('warranty_master w');

    $this->db->join('invoice_master im', 'im.invoice_id = w.invoice_id', 'left');

    $this->db->join('customer_master cm', 'cm.customer_id = im.invoice_customer', 'left');

    $this->db->where('w.warranty_id', $warranty_id);

    return $this->db->get()->row();
}
public function get_quotation_main_heading($qtn_id)
{
    return $this->db
        ->select('main_heading')
        ->from('quotation_main_heading')
        ->where('qtn_id', $qtn_id)
        ->get()
        ->row()
        ->main_heading ?? '';
}
public function get_quotation_by_id($id)
{
    return $this->db->get_where('quotation_master', ['qtn_id' => $id])->row_array();
}

public function get_quotation_items($id)
{
    return $this->db->get_where('quotation_products', ['qtn_id' => $id])->result_array();
}
public function get_invoice_return_items()
{
    $invoice_id = $this->input->post('invoice_id');
    $this->db->select("
        invoice_product.product_id,
        invoice_product.order_quantity,
        invoice_product.unit_price,
        item_master.item_name,
        COALESCE(s_ret.returned_qty, 0) AS already_returned,
        COALESCE(cn_ret.cn_qty, 0) AS already_credited,
        (
            COALESCE(s_ret.returned_qty, 0) 
            - COALESCE(cn_ret.cn_qty, 0)
        ) AS available_qty
    ", FALSE);

    $this->db->from('invoice_product');

    $this->db->join(
        'item_master',
        'item_master.item_id = invoice_product.product_id',
        'left'
    );

    /* 1. Subquery for Sales Return Quantities */
    $this->db->join(
        '(
            SELECT
                srm.invoice_id,
                srp.product_id,
                SUM(srp.return_quantity) AS returned_qty
            FROM sales_return_master srm
            INNER JOIN sales_return_products srp ON srp.sales_return_id = srm.sales_return_id
            WHERE srm.invoice_id = ' . (int)$invoice_id . '
            GROUP BY srm.invoice_id, srp.product_id
        ) AS s_ret',
        's_ret.invoice_id = invoice_product.invoice_id AND s_ret.product_id = invoice_product.product_id',
        'left',
        FALSE
    );

    /* 2. Subquery for Already Issued Credit Notes */
    $this->db->join(
        '(
            SELECT
                cni.invoice_id,
                cni.product_id,
                SUM(cni.qty) AS cn_qty
            FROM credit_note_details cni
            WHERE cni.invoice_id = ' . (int)$invoice_id . '
            GROUP BY cni.invoice_id, cni.product_id
        ) AS cn_ret',
        'cn_ret.invoice_id = invoice_product.invoice_id AND cn_ret.product_id = invoice_product.product_id',
        'left',
        FALSE
    );

    $this->db->where('invoice_product.invoice_id', (int)$invoice_id);

    return $this->db->get()->result();
}

public function get_customer_budget_by_id($budget_id)
{
    return $this->db
        ->where('budget_id', $budget_id)
        ->get('customer_budget_master')
        ->row();
}

public function get_customer_budget_list()
{
    return $this->db
        ->select('cb.*, cm.customer_name')
        ->from('customer_budget_master cb')
        ->join('customer_master cm', 'cm.customer_id = cb.customer_id')
        ->order_by('cb.budget_id', 'DESC')
        ->get()
        ->result();
}

  //==============Proforma Invoice==============
    public function generate_pi_code()
    {
        $year = date('Y');
        $this->db->like('pi_code', 'PI'.$year, 'after');
        $this->db->order_by('pi_id','DESC');
        $row = $this->db->get('proforma_invoice_master')->row();
        if($row){
            $last = intval(substr($row->pi_code,-4));
            $next = $last+1;
        }else{
            $next=1;
        }
        return 'PI'.$year.'-'.str_pad($next,4,'0',STR_PAD_LEFT);
    }
    public function insert_proforma_invoice($data)
    {
        $this->db->insert('proforma_invoice_master',$data);
        return $this->db->insert_id();
    }
    public function insert_pi_payment_terms($data)
    {
        return $this->db->insert('proforma_invoice_payment_terms', $data);
    }
    public function get_proforma_invoice($pi_id)
{
    return $this->db
        ->select("
            p.*,
            p.project_location as pi_project_location,
            q.*,
            p.prepared_by as pi_prepared_by,
            p.bank_id as pi_bank_id,
            c.customer_name,
            c.customer_address,
            c.customer_email,
            c.contact_number,
            b.branch_name,
            b.branch_header,
            b.branch_footer,
            b.branch_contact,
            b.branch_email,
            b.branch_location,
            b.branch_address,
            b.branch_web
        ")
        ->from('proforma_invoice_master p')
        ->join('quotation_master q','q.qtn_id=p.quotation_id')
        ->join('customer_master c','c.customer_id=q.quotation_customer', 'left')
        ->join('branch_master b','b.branch_id=q.quotation_branch_id', 'left')
        ->where('p.pi_id',$pi_id)
        ->get()
        ->row_array();
}
   public function get_approved_quotation_list()
{
    $this->db->select('
        qtn_id,
        quotation_code,
        quotation_revision,
        project_name
    ');

    $this->db->from('quotation_master');
    $this->db->where('aproval', 1);
    $this->db->order_by('qtn_id', 'DESC');

    return $this->db->get()->result();
}
   public function get_all_proforma_invoice()
{
    $this->db->select('
        p.*,
        q.quotation_code,
        c.customer_name
    ');

    $this->db->from('proforma_invoice_master p');

    $this->db->join(
        'quotation_master q',
        'q.qtn_id = p.quotation_id',
        'left'
    );

    $this->db->join(
        'customer_master c',
        'c.customer_id = q.quotation_customer',
        'left'
    );

    $this->db->order_by('p.pi_id', 'DESC');

    return $this->db->get()->result_array();
}
    public function get_pi_payment_terms($pi_id)
    {
        return $this->db
            ->where('pi_id', $pi_id)
            ->order_by('id', 'ASC')
            ->get('proforma_invoice_payment_terms')
            ->result_array();
    }
    public function get_pi_by_quotation($quotation_id)
    {
        return $this->db
            ->where('quotation_id',$quotation_id)
            ->get('proforma_invoice_master')
            ->row_array();
    }

   public function get_all_aproved_quotations_for_so()
{
    $this->db->select('qm.*');
    $this->db->from('quotation_master qm');

    $this->db->where('qm.aproval', 1);

    // exclude fully converted quotations
    $this->db->where("EXISTS (
        SELECT 1 
        FROM quotation_products qp
        WHERE qp.qtn_id = qm.qtn_id
        AND qp.qty > (
            SELECT IFNULL(SUM(sop.quantity),0)
            FROM sales_order_products sop
            JOIN sales_order_master som 
            ON som.so_id = sop.so_id
            WHERE som.qtn_id = qm.qtn_id
            AND sop.product_id = qp.prd_id
        )
    )", NULL, FALSE);

    $this->db->order_by('qm.qtn_id','DESC');

    return $this->db->get()->result_array();
}

public function get_enquiry_list_with_approved_estimation()
    {
        $this->db->select('em.*, cm.customer_name');
        $this->db->from('enquiry_master em');
        $this->db->join('customer_master cm', 'em.enquiry_customer = cm.customer_id', 'left');
        $this->db->join('estimation_master est', 'est.enquiry_id = em.enquiry_id AND est.approval = 1 AND est.active = 1', 'inner');

        // Exclude enquiries that already have approved quotations
        $this->db->where("em.enquiry_id NOT IN (SELECT enquiry_id FROM quotation_master WHERE aproval != 0)", NULL, FALSE);

        $this->db->group_by('em.enquiry_id');
        $this->db->order_by('em.enquiry_code', 'DESC');
        return $this->db->get()->result();
    }

     public function get_available_stock($product_id, $warehouse_id)
{
    $query = $this->db->select("
        SUM(
            CASE 
                WHEN stock_type='IN' THEN quantity
                WHEN stock_type='OUT' THEN -quantity
                ELSE 0
            END
        ) AS balance
    ")
    ->from('stock_details')
    ->where('product_id', $product_id)
    ->where('warehouse_id', $warehouse_id)
    ->get()
    ->row();

    return !empty($query->balance) ? $query->balance : 0;
}

 public function get_dashboard_kpis($from_date, $to_date)
    {
        $enquiries = (int) $this->db->select('COUNT(*) as total')
            ->from('enquiry_master')
            ->where("DATE(created_at) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->get()
            ->row()
            ->total;

        $quotations = (int) $this->db->select('COUNT(*) as total')
            ->from('quotation_master')
            ->where("DATE(created_on) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->get()
            ->row()
            ->total;

        $invoices = (int) $this->db->select('COUNT(*) as total')
            ->from('invoice_master')
            ->where("DATE(created_at) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->get()
            ->row()
            ->total;

        $invoice_value = (float) $this->db->select('COALESCE(SUM(grand_total), 0) as total')
            ->from('invoice_master')
            ->where("DATE(created_at) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->get()
            ->row()
            ->total;

        return [
            'enquiries' => $enquiries,
            'quotations' => $quotations,
            'invoices' => $invoices,
            'invoice_value' => $invoice_value,
        ];
    }
    public function get_dashboard_monthly_stats($months = 6)
    {
        $labels = [];
        $enquiries = [];
        $quotations = [];
        $invoices = [];

        $start = new DateTime('first day of this month');
        for ($i = $months - 1; $i >= 0; $i--) {
            $month = (clone $start)->modify("-$i months");
            $labels[] = $month->format('M');
        }

        $month_start = (clone $start)->modify('-' . ($months - 1) . ' months')->format('Y-m-01');

        $enquiry_rows = $this->db->select("DATE_FORMAT(created_at, '%Y-%m') as month_key, COUNT(*) as total")
            ->from('enquiry_master')
            ->where('created_at >=', $month_start)
            ->group_by('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->result_array();

        $quotation_rows = $this->db->select("DATE_FORMAT(created_on, '%Y-%m') as month_key, COUNT(*) as total")
            ->from('quotation_master')
            ->where('created_on >=', $month_start)
            ->group_by('YEAR(created_on), MONTH(created_on)')
            ->get()
            ->result_array();

        $invoice_rows = $this->db->select("DATE_FORMAT(created_at, '%Y-%m') as month_key, COUNT(*) as total")
            ->from('invoice_master')
            ->where('created_at >=', $month_start)
            ->group_by('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->result_array();

        $enquiry_map = [];
        foreach ($enquiry_rows as $row) {
            $enquiry_map[$row['month_key']] = (int) $row['total'];
        }

        $quotation_map = [];
        foreach ($quotation_rows as $row) {
            $quotation_map[$row['month_key']] = (int) $row['total'];
        }

        $invoice_map = [];
        foreach ($invoice_rows as $row) {
            $invoice_map[$row['month_key']] = (int) $row['total'];
        }

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = (clone $start)->modify("-$i months");
            $month_key = $month->format('Y-m');
            $enquiries[] = isset($enquiry_map[$month_key]) ? $enquiry_map[$month_key] : 0;
            $quotations[] = isset($quotation_map[$month_key]) ? $quotation_map[$month_key] : 0;
            $invoices[] = isset($invoice_map[$month_key]) ? $invoice_map[$month_key] : 0;
        }

        return [
            'labels' => $labels,
            'enquiries' => $enquiries,
            'quotations' => $quotations,
            'invoices' => $invoices,
        ];
    }
    public function get_recent_sales($limit = 10)
    {
        return $this->db
            ->select('i.invoice_code, c.customer_name, i.invoice_date, i.grand_total')
            ->from('invoice_master i')
            ->join('customer_master c', 'c.customer_id = i.invoice_customer', 'left')
            ->order_by('i.invoice_date', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }


    public function get_survey_files($survey_id)
{
    return $this->db
        ->where('survey_id', $survey_id)
        ->get('survey_files')
        ->result();
}

 public function update_proforma_invoice_master($pi_id, $data)
    {
        return $this->db
                    ->where('pi_id', $pi_id)
                    ->update('proforma_invoice_master', $data);
    }

    public function delete_pi_payment_terms($pi_id)
    {
        return $this->db
                    ->where('pi_id', $pi_id)
                    ->delete('proforma_invoice_payment_terms');
    }

    public function insert_pi_payment_term($data)
    {
        return $this->db
                    ->insert(
                        'proforma_invoice_payment_terms',
                        $data
                    );
    }  
    
        public function delete_invoice_products($invoice_id)
{
    return $this->db
        ->where('invoice_id', $invoice_id)
        ->delete('invoice_product');
}

public function get_sales_return_by_id($sales_return_id)
{
    return $this->db
        ->where('sales_return_id', $sales_return_id)
        ->get('sales_return_master')
        ->row_array();
}

public function get_sales_return_products_for_edit(
    $sales_return_id,
    $invoice_id
) {
    $this->db->select('
        srp.product_table_id,
        srp.product_id,
        srp.unit_price,
        srp.return_quantity,
        srp.total_amount,
        srp.reason,
        srp.product_condition,
        srp.remark,

        im.item_name,
        im.item_code,
        um.unit_name
    ');

    $this->db->from('sales_return_products srp');

    $this->db->join(
        'item_master im',
        'im.item_id = srp.product_id',
        'left'
    );

    $this->db->join(
        'unit_master um',
        'um.unit_id = im.item_unit',
        'left'
    );

    $this->db->where(
        'srp.sales_return_id',
        $sales_return_id
    );

    return $this->db->get()->result_array();
}

public function get_sales_return_products($sales_return_id)
{
    return $this->db
        ->where('sales_return_id', $sales_return_id)
        ->get('sales_return_products')
        ->result_array();
}

public function updateSalesReturn($sales_return_id, $data)
{
    $this->db->trans_start();

    // ==========================================
    // GET EXISTING SALES RETURN
    // ==========================================

    $existing = $this->db
        ->where('sales_return_id', $sales_return_id)
        ->get('sales_return_master')
        ->row_array();


    if (!$existing) {
        return false;
    }


    // Already Posted = no edit allowed
    if ($existing['return_status'] == 'Posted') {
        return false;
    }


    $invoice_id = $existing['invoice_id'];

    $status = isset($data['return_status'])
        && $data['return_status'] === 'Posted'
        ? 'Posted'
        : 'Draft';


    // ==========================================
    // UPDATE MASTER
    // ==========================================

    $master = [

        'sales_return_date' => !empty($data['sales_return_date'])
            ? $data['sales_return_date']
            : $existing['sales_return_date'],

        'sub_total' => $data['sub_total'] ?? 0,

        'discount_percentage' =>
            $data['discount_per'] ?? 0,

        'discount_amount' =>
            $data['discount_amt'] ?? 0,

        'vat_percentage' =>
            $data['vat_per'] ?? 0,

        'vat_amount' =>
            $data['vat_amount'] ?? 0,

        'grand_total' =>
            $data['grand_total'] ?? 0,
             'validity' =>
        $data['validity'] ?? null,

    'payment_term' =>
        $data['payment_term'] ?? null,

    'delivery_term' =>
        $data['delivery_term'] ?? null,

    'terms_and_condition' =>
        $data['terms_and_condition'] ?? null,

    'remark' =>
        $data['sales_return_remark'] ?? null,

        'return_status' => $status
    ];


    $this->db
        ->where('sales_return_id', $sales_return_id)
        ->update(
            'sales_return_master',
            $master
        );


    // ==========================================
    // DELETE OLD DRAFT PRODUCTS
    // ==========================================

    $this->db
        ->where('sales_return_id', $sales_return_id)
        ->delete('sales_return_products');


    // ==========================================
    // INSERT UPDATED PRODUCTS
    // ==========================================

    if (!empty($data['return_quantity'])) {

        foreach (
            $data['return_quantity']
            as $product_id => $qty
        ) {

            $qty = (float)$qty;

            // Skip non-return items
            if ($qty <= 0) {
                continue;
            }


            $unit_price =
                isset($data['unit_price'][$product_id])
                ? (float)$data['unit_price'][$product_id]
                : 0;


            $condition =
                $data['product_condition'][$product_id]
                ?? '';


            $reason =
                $data['return_reason'][$product_id]
                ?? '';


            $remark =
                $data['remark'][$product_id]
                ?? '';


            $total_amount =
                $unit_price * $qty;


            // ==================================
            // SAVE SALES RETURN PRODUCT
            // ==================================

            $productData = [

                'sales_return_id' =>
                    $sales_return_id,

                'product_id' =>
                    $product_id,

                'unit_price' =>
                    $unit_price,

                'return_quantity' =>
                    $qty,

                'total_amount' =>
                    $total_amount,

                'reason' =>
                    $reason,

                'product_condition' =>
                    $condition,

                'remark' =>
                    $remark
            ];


            $this->db->insert(
                'sales_return_products',
                $productData
            );


            // ==================================
            // STOCK ONLY WHEN POSTING
            // ==================================

            if ($status === 'Posted') {


                // GOOD ITEM
                if ($condition !== 'Damaged') {

                    $stock = [

                        'stock_type' =>
                            'IN',

                        'trans_id' =>
                            $sales_return_id,

                        'stock_date' =>
                            date('Y-m-d'),

                        'year' =>
                            date('Y'),

                        'product_id' =>
                            $product_id,

                        'item_desc' =>
                            $remark,

                        'quantity' =>
                            $qty,

                        'price' =>
                            $unit_price,

                        'stock_value' =>
                            $qty * $unit_price,

                        'remark' =>
                            'Sales Return',

                        'item_remark' =>
                            $remark,

                        'created_by' =>
                            $this->session
                                 ->userdata('user_id'),

                        'created_date' =>
                            date('Y-m-d H:i:s'),

                        'invoice_id' =>
                            $invoice_id
                    ];


                    $this->db->insert(
                        'stock_details',
                        $stock
                    );


                } else {


                    // ==================================
                    // DAMAGED ITEM → SCRAP
                    // ==================================

                    $scrap = [

                        'product_id' =>
                            $product_id,

                        'quantity' =>
                            $qty,

                        'unit_price' =>
                            $unit_price,

                        'date' =>
                            date('Y-m-d'),

                        'remark' =>
                            $reason,

                        'transaction_id' =>
                            $sales_return_id
                    ];


                    $this->db->insert(
                        'scrap_stock_details',
                        $scrap
                    );
                }
            }
        }
    }


    // ==========================================
    // WHEN POSTED
    // ==========================================

    if ($status === 'Posted') {

        // Mark invoice as returned
        $this->db
            ->where(
                'invoice_id',
                $invoice_id
            )
            ->update(
                'invoice_master',
                [
                    'sales_return' => 1,

                    'updated_on' =>
                        date('Y-m-d H:i:s'),

                    'updated_by' =>
                        $this->session
                             ->userdata('user_id')
                ]
            );
    }


    $this->db->trans_complete();


    if ($this->db->trans_status() === false) {
        return false;
    }

    return true;
}

public function get_sales_return_products_print($sales_return_id)
{
    $this->db->select('
        srp.*,
        im.item_name,
        im.item_code,
        um.unit_name,
        COALESCE(NULLIF((SELECT ip.product_description FROM invoice_product ip JOIN sales_return_master srm ON srm.invoice_id = ip.invoice_id WHERE srm.sales_return_id = srp.sales_return_id AND ip.product_id = srp.product_id LIMIT 1), ""), im.item_description) AS product_description
    ', false);

    $this->db->from('sales_return_products srp');

    $this->db->join(
        'item_master im',
        'im.item_id = srp.product_id',
        'left'
    );

    $this->db->join(
        'unit_master um',
        'um.unit_id = im.item_unit',
        'left'
    );

    $this->db->where(
        'srp.sales_return_id',
        $sales_return_id
    );

    return $this->db->get()->result_array();
}

public function get_sales_return_print_reference($invoice_id)
{
    $this->db->select('
        im.invoice_id,
        im.invoice_code,
        im.invoice_date,
        im.delivery_id,
        im.so_id,
        im.quotation_id,
        im.enquiry_id,
        im.invoice_customer,

        dm.delivery_code,

        so.so_code,

        qm.quotation_code,

        em.enquiry_code,

        cm.customer_name,
        cm.customer_TR_no
    ');

    $this->db->from('invoice_master im');

    $this->db->join(
        'delivery_master dm',
        'dm.del_id = im.delivery_id',
        'left'
    );

    $this->db->join(
        'sales_order_master so',
        'so.so_id = im.so_id',
        'left'
    );

    $this->db->join(
        'quotation_master qm',
        'qm.qtn_id = im.quotation_id',
        'left'
    );

    $this->db->join(
        'enquiry_master em',
        'em.enquiry_id = im.enquiry_id',
        'left'
    );

    $this->db->join(
        'customer_master cm',
        'cm.customer_id = im.invoice_customer',
        'left'
    );

    $this->db->where('im.invoice_id', $invoice_id);

    return $this->db->get()->row_array();
}
public function update_quotation_master($quotation_id, $data)
{
    return $this->db
        ->where('qtn_id', $quotation_id)
        ->update('quotation_master', $data);
}

}
