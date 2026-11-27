<?php
class Reports_model extends CI_Model {

    public function __construct()
    {
        
    }
public function get_rfq_report_records()
{
    $from = $this->input->post('from_date');
    $to = $this->input->post('to_date');

    if (empty($from) || empty($to)) {
        return [];
    }

    $from = date('Y-m-d', strtotime($from));
    $to   = date('Y-m-d', strtotime($to));

    $created_by = $this->input->post('created_by');
    $supplier_id = $this->input->post('supplier_id');
    $brand_id = $this->input->post('brand_id');
    $product_id = $this->input->post('product_id');

    $user_condition = '';
    $supplier_condition = '';
    $brand_condition = '';
    $product_condition = '';

    if (!empty($created_by)) {
        $user_condition = " AND r.created_by = "
            . $this->db->escape($created_by);
    }

    if (!empty($supplier_id)) {
        $supplier_condition = " AND r.supplier_id = "
            . $this->db->escape($supplier_id);
    }

    if (!empty($brand_id)) {
        $brand_condition = " AND bm.brand_id = "
            . $this->db->escape($brand_id);
    }

    if (!empty($product_id)) {
        $product_condition = " AND rt.product_id = "
            . $this->db->escape($product_id);
    }

    $query = $this->db->query("
        SELECT DISTINCT
            r.rfq_id,
            r.rfq_code,
            r.rfq_date,
            r.rev_version,
            r.supplier_id,
            em.user_name AS rfq_created_by,
            s.supplier_name

        FROM purchase_rfq r

        JOIN users em
            ON r.created_by = em.user_id

        JOIN supplier_master s
            ON r.supplier_id = s.supplier_id

        JOIN purchase_RFQ_transaction rt
            ON r.rfq_id = rt.rfq_master_id
            AND r.rev_version = rt.rfq_version

        JOIN item_master im
            ON rt.product_id = im.item_id

        JOIN brand_master bm
            ON im.item_brand = bm.brand_id

        WHERE
            r.rfq_date BETWEEN '$from' AND '$to'
            $user_condition
            $supplier_condition
            $brand_condition
            $product_condition

        ORDER BY
            r.rfq_date DESC
    ");

    return $query->result();
}
    public function get_po_report_records()
{
    $from = isset($_REQUEST['from_date']) ? date('Y-m-d', strtotime($_REQUEST['from_date'])) : '';
    $to   = isset($_REQUEST['to_date']) ? date('Y-m-d', strtotime($_REQUEST['to_date'])) : '';

    if (empty($from) || empty($to)) {
        return [];
    }

    $supplier_id = isset($_REQUEST['supplier_id']) ? $_REQUEST['supplier_id'] : '';
    $brand_id    = isset($_REQUEST['brand_id'])    ? $_REQUEST['brand_id']    : '';
    $item_id     = isset($_REQUEST['item_id'])     ? $_REQUEST['item_id']     : '';
    $po_status   = isset($_REQUEST['po_status'])   ? $_REQUEST['po_status']   : '';

    $this->db->select('
        r.po_id,
        r.po_code,
        r.po_date,
        r.po_type,
        em.user_name as rfq_created_by,
        s.supplier_name,
        r.grand_total,
        r.currency_id,
        r.grn_status,
      GROUP_CONCAT(
    CONCAT_WS(
        "||",
        IFNULL(i.item_code, "N/A"),
        IFNULL(t.desc, "N/A"),
        IFNULL(t.quantity, 0),
        IFNULL(t.price, 0),
        IFNULL(t.total, 0)
    )
    SEPARATOR ";;"
) AS item_details
    ');
    $this->db->from('purchase_order_master r');
    $this->db->join('users em', 'r.created_by = em.user_id', 'left');
    $this->db->join('supplier_master s', 'r.supplier_id = s.supplier_id', 'left');
    $this->db->join('purchase_order_transaction t', 't.po_master_id = r.po_id', 'inner');
    $this->db->join('item_master i', 'i.item_id = t.product_id', 'inner');
    $this->db->where('r.po_date >=', $from);
    $this->db->where('r.po_date <=', $to);

    if (!empty($supplier_id)) {
        $this->db->where('r.supplier_id', $supplier_id);
    }
    if (!empty($brand_id)) {
        $this->db->where('t.brand', $brand_id);
    }
    if (!empty($item_id)) {
        $this->db->where('t.product_id', $item_id);
    }

    // Status Filter logic
    if ($po_status === 'pending') {
        $this->db->where('(r.grn_status = 0 OR r.grn_status IS NULL)');
    } elseif ($po_status === 'closed') {
        $this->db->where('r.grn_status', 1);
    }

    $this->db->group_by('r.po_id');
    $this->db->order_by('r.po_date', 'desc');

    return $this->db->get()->result();
}

    public function get_grn_report_records()
{
    $from        = isset($_REQUEST['from_date']) && !empty($_REQUEST['from_date']) ? date('Y-m-d', strtotime($_REQUEST['from_date'])) : '';
    $to          = isset($_REQUEST['to_date']) && !empty($_REQUEST['to_date']) ? date('Y-m-d', strtotime($_REQUEST['to_date'])) : '';
    $created_by  = isset($_REQUEST['created_by']) ? $_REQUEST['created_by'] : '';
    $supplier_id = isset($_REQUEST['supplier_id']) ? $_REQUEST['supplier_id'] : '';
    $brand_id    = isset($_REQUEST['brand_id']) ? $_REQUEST['brand_id'] : '';
    $item_id     = isset($_REQUEST['item_id']) ? $_REQUEST['item_id'] : '';

    // Fail early if no date filters
    if (empty($from) || empty($to)) {
        return [];
    }

    $where_clauses = ["r.grn_date BETWEEN '$from' AND '$to'"];

    if (!empty($created_by)) {
        $where_clauses[] = "r.created_by = '$created_by'";
    }
    if (!empty($supplier_id)) {
        $where_clauses[] = "r.supplier_id = '$supplier_id'";
    }
    if (!empty($brand_id)) {
        $where_clauses[] = "im.item_brand = '$brand_id'";
    }
   if (!empty($item_id)) {
    $where_clauses[] = "t.product_id = '$item_id'";
}

    $where_sql = implode(' AND ', $where_clauses);

    // Group concat format per item:
    // item_code || item_description || ord_quantity || rec_quantity || unit_price || total || GROUPED_SERIALS
    $sql = "SELECT 
                r.grn_id,
                r.grn_code,
                r.grn_date,
                r.grand_total,
                concat(em.user_name) AS grn_created_by,
                s.supplier_name,
                GROUP_CONCAT(
                    DISTINCT CONCAT_WS('||',
                        IFNULL(im.item_code, ''),
                        IFNULL(im.item_description, ''),
                        IFNULL(t.ord_quantity, 0),
                        IFNULL(t.rec_quantity, 0),
                        IFNULL(t.price, 0),
                        IFNULL(t.total, 0),
                        IFNULL(
                            (SELECT GROUP_CONCAT(sd.serial_number SEPARATOR ', ')
                             FROM stock_details sd
                             WHERE sd.trans_id = r.grn_id 
                               AND sd.product_id = t.product_id
                               AND sd.serial_number IS NOT NULL 
                               AND sd.serial_number != ''),
                            'N/A'
                        )
                    ) SEPARATOR ';;'
                ) AS item_details
            FROM purchase_grn_master r
            JOIN users em ON r.created_by = em.user_id
            JOIN supplier_master s ON r.supplier_id = s.supplier_id
            JOIN purchase_grn_transaction t ON r.grn_id = t.grn_master_id
            LEFT JOIN item_master im ON t.product_id = im.item_id
            WHERE $where_sql
            GROUP BY r.grn_id
            ORDER BY r.grn_date DESC";

    $query = $this->db->query($sql);
    return $query->result();
}
    
    public function get_enquiry_report()
	{

		$from_date = $_POST['from_date'] ?? date('Y-m-d');
		$to_date = $_POST['to_date'] ?? date('Y-m-d');
		$customer = $_POST['customer'] ?? '';
		$sales_person = $_POST['sales_person'] ?? '';
        $project      = $this->input->post('project');


		$this->db->select('em.*,cm.customer_name,u.user_name as sales_person,u2.user_name as created,u3.user_name as last_updated');
		$this->db->from('enquiry_master em');
		$this->db->join('customer_master cm', 'em.enquiry_customer=cm.customer_id', 'left');
$this->db->join('users u', 'em.created_by=u.user_id', 'left');
		$this->db->join('users u2', 'em.created_by=u2.user_id', 'left');
		$this->db->join('users u3', 'em.updated_by=u3.user_id', 'left');

		if ($sales_person != '') {
			$this->db->where('em.created_by', $sales_person);
		}
		if ($customer != '') {
			$this->db->where('em.enquiry_customer', $customer);
		}
         if (!empty($project)) {
        $this->db->where('em.project_name', $project);
    }
		$this->db->where("em.enquiry_date BETWEEN '$from_date' AND '$to_date'", null, false);
		$res = $this->db->get()->result();

		return $res;
	}


   public function print_enquiry_report()
{
    $from_date1   = $this->input->post('from_date', true) ?: date('Y-m-d');
    $to_date1     = $this->input->post('to_date', true) ?: date('Y-m-d');
    $customer     = $this->input->post('customer', true) ?: '';
    $sales_person = $this->input->post('sales_person', true) ?: '';
    $project_name = $this->input->post('project', true) ?: '';

    $from_date = date('Y-m-d', strtotime($from_date1));
    $to_date   = date('Y-m-d', strtotime($to_date1));

    $this->db->select('
        em.*,
        cm.customer_name,
        u.user_name as sales_person,
        u2.user_name as created,
        u3.user_name as last_updated
    ');

    $this->db->from('enquiry_master em');

    $this->db->join(
        'customer_master cm',
        'em.enquiry_customer = cm.customer_id',
        'left'
    );

    $this->db->join(
        'users u',
        'em.sales_person = u.user_id',
        'left'
    );

    $this->db->join(
        'users u2',
        'em.created_by = u2.user_id',
        'left'
    );

    $this->db->join(
        'users u3',
        'em.updated_by = u3.user_id',
        'left'
    );

    // Sales Person filter
    if (!empty($sales_person)) {
        $this->db->where('em.created_by', $sales_person);
    }

    // Customer filter
    if (!empty($customer)) {
        $this->db->where('em.enquiry_customer', $customer);
    }

    // Project filter
    if (!empty($project_name)) {
        $this->db->where('em.project_name', $project_name);
    }

    // Date filter
    $this->db->where(
        "em.enquiry_date BETWEEN '$from_date' AND '$to_date'",
        null,
        false
    );

    $res = $this->db->get()->result();

    // echo $this->db->last_query();

    return $res;
}

   public function get_quotation_report()
{
    $from_date    = $_POST['from_date'] ?? date('Y-m-d');
    $to_date      = $_POST['to_date'] ?? date('Y-m-d');
    $customer     = $_POST['customer'] ?? '';
    $status       = $_POST['status'] ?? '123';
    $sales_person = $_POST['sales_person'] ?? '';
    $project_name = $_POST['project'] ?? '';
    $brand_id     = $_POST['item_brand'] ?? '';
    $model_id     = $_POST['item_model'] ?? '';

    $this->db->select('
        qm.*, 
        c.customer_name,
        COALESCE(u.user_name, "-") as created, 
        COALESCE(u2.user_name, "-") as last_updated
    ');

    $this->db->from('quotation_master qm');

    $this->db->join(
        'enquiry_master enq',
        'qm.enquiry_id = enq.enquiry_id AND qm.quotation_type != "direct"',
        'left'
    );

    $this->db->join(
        "customer_master c",
        "(
            (qm.quotation_type != 'direct' AND enq.enquiry_customer = c.customer_id) OR
            (qm.quotation_type = 'direct' AND qm.quotation_customer = c.customer_id)
        )",
        "left"
    );

    $this->db->join('users u', 'qm.created_by = u.user_id', 'left');
    $this->db->join('users u2', 'qm.updated_by = u2.user_id', 'left');


    // Status
    if ($status != '123') {
        $this->db->where('qm.aproval', $status);
    }


    // Customer
    if (!empty($customer)) {
        $this->db->group_start();
            $this->db->where('qm.quotation_customer', $customer);
            $this->db->or_where('enq.enquiry_customer', $customer);
        $this->db->group_end();
    }


    // Sales Person
    if (!empty($sales_person)) {
        $this->db->where('qm.created_by', $sales_person);
    }


    // Project
    if (!empty($project_name)) {
        $this->db->where('qm.project_name', $project_name);
    }


    // Brand / Item Model filter
    if (!empty($brand_id) || !empty($model_id)) {

        $this->db->where("
            EXISTS (
                SELECT 1
                FROM quotation_products qp
                INNER JOIN item_master im2
                    ON im2.item_id = qp.prd_id
                WHERE qp.qtn_id = qm.qtn_id
        ", null, false);

        if (!empty($brand_id)) {
            $this->db->where('im2.item_brand', $brand_id);
        }

        if (!empty($model_id)) {
            $this->db->where('qp.prd_id', $model_id);
        }

        $this->db->where("1 = 1)", null, false);
    }


    // Date
    $this->db->where("qm.quotation_date >=", $from_date);
    $this->db->where("qm.quotation_date <=", $to_date);


    // Latest revision
    $this->db->where("
        qm.quotation_revision = (
            SELECT MAX(q2.quotation_revision)
            FROM quotation_master q2
            WHERE q2.quotation_code = qm.quotation_code
        )
    ", null, false);


    $this->db->order_by('qm.qtn_id', 'DESC');

    return $this->db->get()->result();
}
public function get_print_quotation_report($filters = [])
{
    $from_date    = $filters['from_date'] ?? date('Y-m-d');
    $to_date      = $filters['to_date'] ?? date('Y-m-d');
    $customer     = $filters['customer'] ?? '';
    $status       = $filters['status'] ?? '123';
    $sales_person = $filters['sales_person'] ?? '';
    $project      = $filters['project'] ?? '';
    $brand_id     = $filters['item_brand'] ?? '';
    $model_id     = $filters['item_model'] ?? '';

    $this->db->select('
        qm.*,
        c.customer_name,
        COALESCE(u.user_name,"-") as created,
        COALESCE(u2.user_name,"-") as last_updated
    ');

    $this->db->from('quotation_master qm');

    // Common joins
    $this->db->join(
        'users u',
        'qm.created_by = u.user_id',
        'left'
    );

    $this->db->join(
        'users u2',
        'qm.updated_by = u2.user_id',
        'left'
    );

    $this->db->join(
        'estimation_master em',
        'qm.estimation_id = em.estimation_id',
        'left'
    );

    $this->db->join(
        'enquiry_master enq',
        'em.enquiry_id = enq.enquiry_id',
        'left'
    );

    // Customer join
    $this->db->join(
        'customer_master c',
        "
        (
            (qm.quotation_type = 'direct'
                AND qm.quotation_customer = c.customer_id)
            OR
            (qm.quotation_type != 'direct'
                AND enq.enquiry_customer = c.customer_id)
        )
        ",
        'left'
    );


    // =========================
    // STATUS FILTER
    // =========================

    if ($status != '123') {
        $this->db->where('qm.aproval', $status);
    }


    // =========================
    // DATE FILTER
    // =========================

    $this->db->where('qm.quotation_date >=', $from_date);
    $this->db->where('qm.quotation_date <=', $to_date);


    // =========================
    // CUSTOMER FILTER
    // =========================

    if (!empty($customer)) {

        $this->db->group_start();

        $this->db->where(
            'qm.quotation_customer',
            $customer
        );

        $this->db->or_where(
            'enq.enquiry_customer',
            $customer
        );

        $this->db->group_end();
    }


    // =========================
    // SALES PERSON FILTER
    // =========================

    if (!empty($sales_person)) {

        $this->db->group_start();

        $this->db->where(
            'qm.created_by',
            $sales_person
        );

        $this->db->or_where(
            'enq.sales_person',
            $sales_person
        );

        $this->db->group_end();
    }


    // =========================
    // PROJECT FILTER
    // =========================

    if (!empty($project)) {

        $this->db->where(
            'qm.project_name',
            $project
        );
    }


    // =========================
    // BRAND / ITEM MODEL FILTER
    // =========================

    if (!empty($brand_id) || !empty($model_id)) {

        $item_condition = '';

        if (!empty($brand_id)) {

            $item_condition .=
                ' AND im.item_brand = ' .
                $this->db->escape($brand_id);
        }

        if (!empty($model_id)) {

            $item_condition .=
                ' AND qp.prd_id = ' .
                $this->db->escape($model_id);
        }

        $this->db->where("
            EXISTS (
                SELECT 1
                FROM quotation_products qp
                INNER JOIN item_master im
                    ON im.item_id = qp.prd_id
                WHERE qp.qtn_id = qm.qtn_id
                $item_condition
            )
        ", null, false);
    }


    // =========================
    // LATEST REVISION ONLY
    // =========================

    $this->db->where("
        qm.quotation_revision = (
            SELECT MAX(q2.quotation_revision)
            FROM quotation_master q2
            WHERE q2.quotation_code = qm.quotation_code
        )
    ", null, false);


    // =========================
    // ORDER
    // =========================

    $this->db->order_by(
        'qm.qtn_id',
        'DESC'
    );


    return $this->db->get()->result();
}


public function pi_report($filters = [])
{
    $from_date    = $filters['from_date'] ?? '';
    $to_date      = $filters['to_date'] ?? '';
    $customer     = $filters['customer'] ?? '';
    $quotation    = $filters['quotation'] ?? '';
    $status       = $filters['status'] ?? '';
    $sales_person = $filters['sales_person'] ?? '';
    $project      = $filters['project'] ?? '';
    $item_brand   = $filters['item_brand'] ?? '';
    $item_model   = $filters['item_model'] ?? '';

    // =========================
    // SELECT
    // =========================

    $this->db->select('
        so.*,

        cm.customer_name,

        sqm.quotation_code,
        sqm.quotation_revision,
        sqm.project_name,

        u.user_name AS created,
        u2.user_name AS last_updated,

        sop.product_id,
        sop.quantity,
        sop.unit_price,
        sop.amount,

        im.item_name,
        im.item_brand,

        ib.brand_name
    ');

    // =========================
    // MAIN TABLE
    // =========================

    $this->db->from('sales_order_master so');

    // =========================
    // QUOTATION
    // =========================

    $this->db->join(
        'quotation_master sqm',
        'so.qtn_id = sqm.qtn_id',
        'left'
    );

    // =========================
    // ESTIMATION
    // =========================

    $this->db->join(
        'estimation_master em',
        'sqm.estimation_id = em.estimation_id',
        'left'
    );

    // =========================
    // ENQUIRY
    // =========================

    $this->db->join(
        'enquiry_master enq',
        'em.enquiry_id = enq.enquiry_id',
        'left'
    );

    // =========================
    // CUSTOMER
    // =========================

    $this->db->join(
    'customer_master cm',
    'sqm.quotation_customer = cm.customer_id',
    'left'
);

    // =========================
    // SALES ORDER PRODUCTS
    // =========================

    $this->db->join(
        'sales_order_products sop',
        'so.so_id = sop.so_id',
        'left'
    );

    // =========================
    // ITEM MASTER
    // =========================

    $this->db->join(
        'item_master im',
        'im.item_id = sop.product_id',
        'left'
    );

    // =========================
    // BRAND MASTER
    // =========================

    $this->db->join(
        'brand_master ib',
        'ib.brand_id = im.item_brand',
        'left'
    );

    // =========================
    // USERS
    // =========================

    $this->db->join(
        'users u',
        'so.created_by = u.user_id',
        'left'
    );

    $this->db->join(
        'users u2',
        'so.updated_by = u2.user_id',
        'left'
    );

    // =========================
    // STATUS
    // =========================

    if ($status !== '') {
        $this->db->where('so.active', $status);
    }

    // =========================
    // QUOTATION
    // =========================

    if ($quotation !== '') {
        $this->db->where('so.qtn_id', $quotation);
    }

    // =========================
    // CUSTOMER
    // =========================

    if ($customer !== '') {
        $this->db->where(
            'sqm.quotation_customer',
            $customer
        );
    }

    // =========================
    // SALES PERSON
    // =========================

    if ($sales_person !== '') {
        $this->db->where(
            'so.created_by',
            $sales_person
        );
    }

    // =========================
    // PROJECT
    // =========================

    if ($project !== '') {
        $this->db->where(
            'sqm.project_name',
            $project
        );
    }

    // =========================
    // BRAND
    // =========================

    if ($item_brand !== '') {
        $this->db->where(
            'im.item_brand',
            $item_brand
        );
    }

    // =========================
    // ITEM
    // =========================

    if ($item_model !== '') {
        $this->db->where(
            'sop.product_id',
            $item_model
        );
    }

    // =========================
    // DATE
    // =========================

    if ($from_date !== '') {
        $this->db->where(
            'so.so_date >=',
            $from_date
        );
    }

    if ($to_date !== '') {
        $this->db->where(
            'so.so_date <=',
            $to_date
        );
    }

    // =========================
    // ORDER
    // =========================

    $this->db->order_by(
        'so.so_date',
        'DESC'
    );

    // =========================
    // EXECUTE
    // =========================

    $query = $this->db->get();

    // =========================
    // DEBUG
    // =========================

    if (!$query) {

        echo '<pre>';

        print_r($this->db->error());

        echo "\n\nSQL:\n";

        echo $this->db->last_query();

        echo '</pre>';

        die();
    }

    return $query->result();
}

public function print_pi_report($filters = [])
{
    $from_date    = $filters['from_date'] ?? date('Y-m-d');
    $to_date      = $filters['to_date'] ?? date('Y-m-d');
    $customer     = $filters['customer'] ?? '';
    $quotation    = $filters['quotation'] ?? '';
    $status       = $filters['status'] ?? '';
    $sales_person = $filters['sales_person'] ?? '';
    $project      = $filters['project'] ?? '';
    $item_brand   = $filters['item_brand'] ?? '';
    $item_model   = $filters['item_model'] ?? '';


    // =========================
    // SELECT
    // =========================

    $this->db->select('
        so.*,

        cm.customer_name,

        sqm.quotation_code,
        sqm.quotation_revision,

        u.user_name AS created,
        u2.user_name AS last_updated,

        sop.product_id,
        sop.quantity,
        sop.unit_price,
        sop.amount,

        im.item_name,
        im.item_brand,

        ib.brand_name
    ');


    // =========================
    // MAIN TABLE
    // =========================

    $this->db->from('sales_order_master so');


    // =========================
    // QUOTATION
    // =========================

    $this->db->join(
        'quotation_master sqm',
        'so.qtn_id = sqm.qtn_id',
        'left'
    );


    // =========================
    // ESTIMATION
    // =========================

    $this->db->join(
        'estimation_master em',
        'sqm.estimation_id = em.estimation_id',
        'left'
    );


    // =========================
    // ENQUIRY
    // =========================

    $this->db->join(
        'enquiry_master enq',
        'em.enquiry_id = enq.enquiry_id',
        'left'
    );


    // =========================
    // CUSTOMER
    // =========================

    $this->db->join(
        'customer_master cm',
        'enq.enquiry_customer = cm.customer_id',
        'left'
    );


    // =========================
    // SALES ORDER PRODUCTS
    // =========================

    $this->db->join(
        'sales_order_products sop',
        'so.so_id = sop.so_id',
        'left'
    );


    // =========================
    // ITEM MASTER
    // =========================

    $this->db->join(
        'item_master im',
        'im.item_id = sop.product_id',
        'left'
    );


    // =========================
    // BRAND
    // =========================

    $this->db->join(
        'brand_master ib',
        'ib.brand_id = im.item_brand',
        'left'
    );


    // =========================
    // USERS
    // =========================

    $this->db->join(
        'users u',
        'so.created_by = u.user_id',
        'left'
    );

    $this->db->join(
        'users u2',
        'so.updated_by = u2.user_id',
        'left'
    );


    // =========================
    // STATUS
    // =========================

    if ($status !== '') {
        $this->db->where('so.active', $status);
    }


    // =========================
    // QUOTATION
    // =========================

    if ($quotation !== '') {
        $this->db->where('so.qtn_id', $quotation);
    }


    // =========================
    // CUSTOMER
    // =========================

    if ($customer !== '') {
        $this->db->where(
            'enq.enquiry_customer',
            $customer
        );
    }


    // =========================
    // SALES PERSON
    // =========================

    if ($sales_person !== '') {
        $this->db->where(
            'so.created_by',
            $sales_person
        );
    }


    // =========================
    // PROJECT
    // =========================

    if ($project !== '') {
        $this->db->where(
            'enq.project_name',
            $project
        );
    }


    // =========================
    // BRAND
    // =========================

    if ($item_brand !== '') {
        $this->db->where(
            'im.item_brand',
            $item_brand
        );
    }


    // =========================
    // ITEM
    // =========================

    if ($item_model !== '') {
        $this->db->where(
            'sop.product_id',
            $item_model
        );
    }


    // =========================
    // DATE
    // =========================

    if ($from_date !== '') {
        $this->db->where(
            'so.so_date >=',
            $from_date
        );
    }

    if ($to_date !== '') {
        $this->db->where(
            'so.so_date <=',
            $to_date
        );
    }


    // =========================
    // ORDER
    // =========================

    $this->db->order_by(
        'so.so_date',
        'DESC'
    );


    // =========================
    // EXECUTE
    // =========================

    $query = $this->db->get();


    // DEBUG IF SQL ERROR
    if (!$query) {

        echo '<pre>';

        print_r($this->db->error());

        echo "\n\nSQL:\n";

        echo $this->db->last_query();

        echo '</pre>';

        die();
    }


    return $query->result();
}
    public function get_scrap_stock_report($from_date,$to_date)
{
    $this->db->select('s.*,p.item_code,p.item_name');
    $this->db->from('scrap_stock_details s');
    $this->db->join('item_master p','p.item_id=s.product_id','left');

    $this->db->where('s.date >=',$from_date);
    $this->db->where('s.date <=',$to_date);

    $this->db->order_by('s.date','DESC');

    return $this->db->get()->result();
}
  
public function get_all_projects()
{
    $this->db->select('project_name');
    $this->db->from('enquiry_master');
    $this->db->where('project_name !=', '');
    $this->db->where('project_name IS NOT NULL');
    $this->db->group_by('project_name');
    $this->db->order_by('project_name', 'ASC');

    return $this->db->get()->result();
}

public function get_quotation_items($quotation_id,$brand_id,$model_id)
{

    $this->db->select('
        sqd.*, im.item_name,im.item_model, im.item_description, bm.brand_name');

    $this->db->from('quotation_products sqd');
    $this->db->join('item_master im','im.item_id = sqd.prd_id', 'left');
    $this->db->join('brand_master bm', 'bm.brand_id = im.item_brand','left');
    $this->db->where(
        'sqd.qtn_id',
        $quotation_id
    );
   

    // Item filter
    if(!empty($model_id))
    {
        $this->db->where(
            'sqd.prd_id',
            $model_id
        );
    }


    return $this->db->get()->result();
}

public function get_all_projects_quotation()
{
    $sql = "
        SELECT DISTINCT TRIM(project_name) AS project_name
        FROM quotation_master
        WHERE project_name IS NOT NULL
        AND TRIM(project_name) != ''
        ORDER BY TRIM(project_name) ASC
    ";

    return $this->db->query($sql)->result();
}


public function delivery_report($filters = [])
{
    $from_date = $filters['from_date'] ?? date('Y-m-d');
    $to_date   = $filters['to_date'] ?? date('Y-m-d');

    $customer  = $filters['customer'] ?? '';
    $status    = $filters['status'] ?? '';
    $quotation = $filters['quotation'] ?? '';


    // =========================
    // SELECT
    // =========================

    $this->db->select('
        dm.del_id,
        dm.delivery_code,
        dm.delivery_date,
        dm.so_id,
        dm.quotation_id,
        dm.invoice_status,
        dm.created_on,

        so.qtn_id,

        qm.quotation_code,
        qm.quotation_revision,
        qm.quotation_customer,

        cm.customer_name,

        u.user_name AS created
    ');


    // =========================
    // DELIVERY MASTER
    // =========================

    $this->db->from('delivery_master dm');


    // =========================
    // SALES ORDER
    // delivery_master.so_id
    // → sales_order_master.so_id
    // =========================

    $this->db->join(
        'sales_order_master so',
        'dm.so_id = so.so_id',
        'left'
    );


    // =========================
    // QUOTATION
    // sales_order_master.qtn_id
    // → quotation_master.qtn_id
    // =========================

    $this->db->join(
        'quotation_master qm',
        'so.qtn_id = qm.qtn_id',
        'left'
    );


    // =========================
    // CUSTOMER
    // quotation_master.quotation_customer
    // → customer_master.customer_id
    // =========================

    $this->db->join(
        'customer_master cm',
        'qm.quotation_customer = cm.customer_id',
        'left'
    );


    // =========================
    // CREATED USER
    // =========================

    $this->db->join(
        'users u',
        'dm.created_by = u.user_id',
        'left'
    );


    // =========================
    // STATUS
    // =========================

    if ($status === 'pending') {

        // NULL = Pending
        $this->db->where(
            'dm.invoice_status IS NULL',
            null,
            false
        );

    } elseif ($status !== '') {

        $this->db->where(
            'dm.invoice_status',
            $status
        );
    }


    // =========================
    // CUSTOMER FILTER
    // =========================

    if ($customer !== '') {

        $this->db->where(
            'qm.quotation_customer',
            $customer
        );
    }


    // =========================
    // QUOTATION FILTER
    // =========================

    if ($quotation !== '') {

        $this->db->where(
            'so.qtn_id',
            $quotation
        );
    }


    // =========================
    // DATE FILTER
    // =========================

    if ($from_date !== '') {

        $this->db->where(
            'dm.delivery_date >=',
            $from_date
        );
    }

    if ($to_date !== '') {

        $this->db->where(
            'dm.delivery_date <=',
            $to_date
        );
    }


    // =========================
    // ORDER
    // =========================

    $this->db->order_by(
        'dm.delivery_date',
        'DESC'
    );


    // =========================
    // EXECUTE
    // =========================

    $query = $this->db->get();


    if (!$query) {

        echo '<pre>';

        print_r($this->db->error());

        echo "\n\nSQL:\n";

        echo $this->db->last_query();

        echo '</pre>';

        die();
    }


    return $query->result();
}

public function get_invoice_items($invoice_id)
{
    $this->db->select('
        ip.*,
        im.item_name AS product_name,
        um.unit_name,
        um.unit_abbr
    ');

    $this->db->from('invoice_product ip');

    $this->db->join(
        'item_master im',
        'im.item_id = ip.product_id',
        'left'
    );

    $this->db->join(
        'unit_master um',
        'um.unit_id = ip.unit_id',
        'left'
    );

    $this->db->where('ip.invoice_id', $invoice_id);

    return $this->db->get()->result_array();
}


}?>