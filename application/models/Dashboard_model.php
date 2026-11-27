<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_complaints_dashboard_kpis()
    {
        $data = array();

        $data['total'] = $this->db->count_all('amc_complaint_master');

        $statuses = array(
            'Open',
            'Assigned',
            'Visited',
            'Closed',
            'Pending'
        );

        foreach ($statuses as $status) {
            $this->db->where('cmp_status', $status);
            $data[strtolower($status)] = $this->db->count_all_results('amc_complaint_master');
        }

        return $data;
    }

    public function get_complaints_status_chart()
    {
        $this->db->select("cmp_status, COUNT(*) total");
        $this->db->from('amc_complaint_master');
        $this->db->group_by('cmp_status');

        $query = $this->db->get()->result();

        $labels = array();
        $values = array();

        foreach ($query as $row) {
            $labels[] = $row->cmp_status;
            $values[] = (int)$row->total;
        }

        return array(
            'labels' => $labels,
            'values' => $values
        );
    }

    public function get_recent_complaints()
    {
        $this->db->order_by('cmp_date', 'DESC');
        $this->db->limit(10);

        return $this->db->get('amc_complaint_master')->result();
    }

    public function get_hr_dashboard_kpis()
    {
        $today = date('Y-m-d');
        $current_month = date('Y-m');

        $kpis = [];

        $kpis['employees'] = (int) $this->db->count_all('employee_master');

        $attendance = $this->db
            ->select('COALESCE(SUM(CASE WHEN attendence = "present" THEN 1 ELSE 0 END), 0) AS present_count')
            ->select('COALESCE(SUM(CASE WHEN attendence = "absent" THEN 1 ELSE 0 END), 0) AS absent_count')
            ->select('COALESCE(SUM(CASE WHEN attendence = "vacation" THEN 1 ELSE 0 END), 0) AS vacation_count')
            ->from('employee_attendance')
            ->where('Attendance_date', $today)
            ->get()
            ->row();

        $kpis['attendance_present'] = (int) ($attendance->present_count ?? 0);
        $kpis['attendance_absent'] = (int) ($attendance->absent_count ?? 0);
        $kpis['attendance_vacation'] = (int) ($attendance->vacation_count ?? 0);

        $kpis['leave_requests'] = (int) $this->db
            ->where('YEAR(start_date)', date('Y'))
            ->where('MONTH(start_date)', date('n'))
            ->count_all_results('employee_leave');

        $payroll_cost = $this->db
            ->select('COALESCE(SUM(net_salary), 0) AS total')
            ->from('employee_monthly_salary')
            ->where("DATE_FORMAT(salary_month, '%Y-%m') = ", $current_month, false)
            ->get()
            ->row();

        $kpis['payroll_cost'] = (float) ($payroll_cost->total ?? 0);

        $kpis['new_hires'] = (int) $this->db
            ->where('YEAR(joining_date)', date('Y'))
            ->where('MONTH(joining_date)', date('n'))
            ->count_all_results('employee_master');

        $kpis['resignations'] = (int) $this->db
            ->where('YEAR(resignation_date)', date('Y'))
            ->where('MONTH(resignation_date)', date('n'))
            ->count_all_results('employee_resignation');

        $pending_leave = $this->db
            ->select('COUNT(l.leave_id) AS total')
            ->from('employee_leave l')
            ->join('leave_approval la', 'la.approval_leave_id = l.leave_id', 'left')
            ->where('l.start_date <=', $today)
            ->where('l.end_date >=', $today)
            ->where('(la.app_id IS NULL)', null, false)
            ->get()
            ->row();

        $kpis['pending_leave_requests'] = (int) ($pending_leave->total ?? 0);

        $payroll_pending = $this->db
            ->query("SELECT COUNT(*) AS total FROM employee_master em
                LEFT JOIN employee_monthly_salary s
                    ON s.emp_id = em.employee_id
                    AND DATE_FORMAT(s.salary_month, '%Y-%m') = ?
                WHERE s.sid IS NULL", [$current_month])
            ->row();

        $kpis['payroll_pending'] = (int) ($payroll_pending->total ?? 0);

        $birthdays_today = $this->db
            ->query("SELECT COUNT(*) AS total FROM employee_master WHERE birth_date IS NOT NULL AND birth_date != '0000-00-00' AND DATE_FORMAT(birth_date, '%m-%d') = DATE_FORMAT(CURDATE(), '%m-%d')")
            ->row();

        $kpis['birthdays_today'] = (int) ($birthdays_today->total ?? 0);

        $probation_due = $this->db
            ->query("SELECT COUNT(*) AS total FROM employee_master WHERE joining_date IS NOT NULL AND joining_date != '0000-00-00' AND TIMESTAMPDIFF(DAY, joining_date, CURDATE()) BETWEEN 75 AND 120")
            ->row();

        $kpis['probation_due'] = (int) ($probation_due->total ?? 0);

        return $kpis;
    }

    public function get_hr_attendance_today()
    {
        $today = date('Y-m-d');

        return $this->db
            ->select('employee_id, Attendance_date, attendence, remark, in_time, out_time')
            ->from('employee_attendance')
            ->where('Attendance_date', $today)
            ->order_by('employee_id', 'ASC')
            ->get()
            ->result();
    }

    public function get_hr_pending_leave_requests()
    {
        $today = date('Y-m-d');

        return $this->db
            ->select('l.leave_id, l.employee_id, l.leave_type, l.start_date, l.end_date, l.reason, e.employee_name')
            ->from('employee_leave l')
            ->join('employee_master e', 'e.employee_id = l.employee_id', 'left')
            ->join('leave_approval la', 'la.approval_leave_id = l.leave_id', 'left')
            ->where('l.start_date <=', $today)
            ->where('l.end_date >=', $today)
            ->where('(la.app_id IS NULL)', null, false)
            ->order_by('l.start_date', 'ASC')
            ->limit(10)
            ->get()
            ->result();
    }

    public function get_hr_birthdays_today()
    {
        return $this->db
            ->select('employee_id, employee_name, department_id, designation_id, birth_date')
            ->from('employee_master')
            ->where('birth_date IS NOT NULL', null, false)
            ->where('birth_date !=', '0000-00-00')
            ->where("DATE_FORMAT(birth_date, '%m-%d') = DATE_FORMAT(CURDATE(), '%m-%d')", null, false)
            ->order_by('employee_name', 'ASC')
            ->get()
            ->result();
    }

    public function get_hr_probation_due()
    {
        return $this->db
            ->select('employee_id, employee_name, joining_date, TIMESTAMPDIFF(DAY, joining_date, CURDATE()) AS days_since_joining')
            ->from('employee_master')
            ->where('joining_date IS NOT NULL', null, false)
            ->where('joining_date !=', '0000-00-00')
            ->where('TIMESTAMPDIFF(DAY, joining_date, CURDATE()) BETWEEN 75 AND 120', null, false)
            ->order_by('joining_date', 'ASC')
            ->get()
            ->result();
    }

    public function get_dashboard_kpis($from_date, $to_date)
    {
        $enquiries = (int) $this->db->select('COUNT(*) as total')
            ->from('enquiry_master')
            ->where("DATE(created_at) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->get()
            ->row()
            ->total;

        // $quotations = (int) $this->db->select('COUNT(*) as total')
        //     ->from('quotation_master')
        //     ->where("DATE(created_on) BETWEEN '$from_date' AND '$to_date'", null, false)
        //     ->get()
        //     ->row()
        //     ->total;
        // Total quotations for current month based on quotation_date
        $quotations = (int) $this->db
            ->from('quotation_master')
            ->where('active', 1)
            ->where('quotation_date >=', $from_date)
            ->where('quotation_date <=', $to_date)
            ->count_all_results();
        $pending_quotations = (int) $this->db
            ->from('quotation_master')
            ->where('active', 1)
            ->where('quotation_date >=', $from_date)
            ->where('quotation_date <=', $to_date)
            ->where('aproval', 0)
            ->count_all_results();
        $approved_quotations = (int) $this->db
            ->from('quotation_master')
            ->where('active', 1)
            ->where('quotation_date >=', $from_date)
            ->where('quotation_date <=', $to_date)
            ->where('aproval', 1)
            ->count_all_results();

        // $invoices = (int) $this->db->select('COUNT(*) as total')
        //     ->from('invoice_master')
        //     ->where("DATE(created_at) BETWEEN '$from_date' AND '$to_date'", null, false)
        //     ->get()
        //     ->row()
        //     ->total;

        // $invoice_value = (float) $this->db->select('COALESCE(SUM(grand_total), 0) as total')
        //     ->from('invoice_master')
        //     ->where("DATE(created_at) BETWEEN '$from_date' AND '$to_date'", null, false)
        //     ->get()
        //     ->row()
        //     ->total;

        $invoices = (int) $this->db->select('COUNT(*) as total')
            ->from('invoice_master')
            ->where("DATE(invoice_date) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->where("(cancelled = 0 OR cancelled IS NULL)", null, false)
            ->get()
            ->row()
            ->total;

        $invoice_value = (float) $this->db->select('COALESCE(SUM(grand_total), 0) as total')
            ->from('invoice_master')
            ->where("DATE(invoice_date) BETWEEN '$from_date' AND '$to_date'", null, false)
            ->where("(cancelled = 0 OR cancelled IS NULL)", null, false)
            ->get()
            ->row()
            ->total;

        // $quotation_value = (float) $this->db->select('COALESCE(SUM(grand_total), 0) as total')
        //     ->from('quotation_master')
        //     ->where("DATE(created_on) BETWEEN '$from_date' AND '$to_date'", null, false)
        //     ->get()
        //     ->row()
        //     ->total;
        $quotation_value = (float) $this->db
            ->select('COALESCE(SUM(grand_total), 0) as total')
            ->from('quotation_master')
            ->where('active', 1)
            ->where('quotation_date >=', $from_date)
            ->where('quotation_date <=', $to_date)
            ->get()
            ->row()
            ->total;

        return [
            'enquiries' => $enquiries,
            'quotations' => $quotations,
            'pending_quotations' => $pending_quotations,
            'approved_quotations' => $approved_quotations,
            'invoices' => $invoices,
            'invoice_value' => $invoice_value,
            'quotation_value' => $quotation_value,
        ];
    }
    /* =========================================================
       KPI : SALES TODAY
       Based on invoice date
    ========================================================= */

    public function get_sales_today()
    {
        $today = date('Y-m-d');

        return $this->db
            ->select('COALESCE(SUM(grand_total),0) AS total')
            ->from('invoice_master')
            ->where('invoice_date', $today)
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->get()
            ->row()
            ->total;
    }


    /* =========================================================
       KPI : MONTHLY SALES
    ========================================================= */

    public function get_monthly_sales()
    {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');

        return $this->db
            ->select('COALESCE(SUM(grand_total),0) AS total')
            ->from('invoice_master')
            ->where('invoice_date >=', $start_date)
            ->where('invoice_date <=', $end_date)
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->get()
            ->row()
            ->total;
    }


    /* =========================================================
       KPI : AVERAGE ORDER VALUE
       Based on Sales Orders
    ========================================================= */

    public function get_average_order_value()
    {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');

        $result = $this->db
            ->select('COALESCE(AVG(grand_total),0) AS average_order')
            ->from('sales_order_master')
            ->where('so_date >=', $start_date)
            ->where('so_date <=', $end_date)
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->get()
            ->row();

        return $result ? $result->average_order : 0;
    }


    /* =========================================================
       KPI : CONVERSION RATE

       Formula:

       Converted Enquiries / Total Enquiries * 100

       An enquiry is considered converted when
       a Sales Order exists for the enquiry.
    ========================================================= */

    public function get_conversion_rate()
    {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');

        $total_enquiries = $this->db
            ->select('COUNT(enquiry_id) AS total')
            ->from('enquiry_master')
            ->where('created_at >=', $start_date)
            ->where('created_at <=', $end_date . ' 23:59:59')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->get()
            ->row()
            ->total;

        if ($total_enquiries <= 0) {
            return 0;
        }

        $converted = $this->db
            ->select('COUNT(DISTINCT enquiry_id) AS total')
            ->from('sales_order_master')
            ->where('created_on >=', $start_date)
            ->where('created_on <=', $end_date . ' 23:59:59')
            ->where('enquiry_id IS NOT NULL', NULL, FALSE)
            ->where('enquiry_id !=', 0)
            ->get()
            ->row()
            ->total;

        return ($converted / $total_enquiries) * 100;
    }


    /* =========================================================
       KPI : QUOTATIONS PENDING

       Adjust quotation_status values according to
       your actual database values if required.
    ========================================================= */

    public function get_quotations_pending()
    {
        return $this->db
            ->from('quotation_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->where('(aproval IS NULL OR aproval != 1)', NULL, FALSE)
            ->count_all_results();
    }


    /* =========================================================
       KPI : SALES ORDERS PENDING
    ========================================================= */

    public function get_sales_orders_pending()
    {
        return $this->db
            ->from('sales_order_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->where('(delivery_status IS NULL OR delivery_status != 1)', NULL, FALSE)
            ->count_all_results();
    }


    /* =========================================================
       KPI : DELIVERIES PENDING

       No separate delivery table was provided.

       Therefore this is calculated from:
       sales_order_master.delivery_status
    ========================================================= */

    public function get_deliveries_pending()
    {
        return $this->db
            ->from('sales_order_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->group_start()
                ->where('delivery_status IS NULL', NULL, FALSE)
                ->or_where('delivery_status', '')
                ->or_where_in(
                    'delivery_status',
                    array(
                        'Pending',
                        'Not Delivered',
                        'Partial'
                    )
                )
            ->group_end()
            ->count_all_results();
    }


    /* =========================================================
       KPI : INVOICES PENDING

       Pending invoices are considered invoices that
       are not cancelled and not fully delivered.
    ========================================================= */

    public function get_invoices_pending()
    {
        return $this->db
            ->from('invoice_master')
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->group_start()
                ->where('invoice_status IS NULL', NULL, FALSE)
                ->or_where('invoice_status', '')
                ->or_where_in(
                    'invoice_status',
                    array(
                        'Pending',
                        'Draft',
                        'Open'
                    )
                )
            ->group_end()
            ->count_all_results();
    }

    /* =========================================================
    SALES PROCESS OVERVIEW
    Enquiry -> Estimation -> Quotation -> Sales Order -> Invoice
    ========================================================= */

    public function get_sales_process_overview()
    {
        $first_day = date('Y-m-01');
        $last_day = date('Y-m-t');

        // Total Enquiries - Current Month
        $enquiries = $this->db
            ->from('enquiry_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->where('enquiry_date >=', $first_day)
            ->where('enquiry_date <=', $last_day)
            ->count_all_results();


        // Total Estimations - Current Month
        $estimations = $this->db
            ->from('estimation_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->where('estimation_date >=', $first_day)
            ->where('estimation_date <=', $last_day)
            ->count_all_results();


        // Total Quotations - Current Month
        $quotations = $this->db
            ->from('quotation_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->where('quotation_date >=', $first_day)
            ->where('quotation_date <=', $last_day)
            ->count_all_results();


        // Total Sales Orders - Current Month
        $sales_orders = $this->db
            ->from('sales_order_master')
            ->where('(active IS NULL OR active = 1)', NULL, FALSE)
            ->where('so_date >=', $first_day)
            ->where('so_date <=', $last_day)
            ->count_all_results();


        // Total Invoices - Current Month
        $invoices = $this->db
            ->from('invoice_master')
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->where('invoice_date >=', $first_day)
            ->where('invoice_date <=', $last_day)
            ->count_all_results();


        return [
            'enquiries'    => (int)$enquiries,
            'estimations'  => (int)$estimations,
            'quotations'   => (int)$quotations,
            'sales_orders' => (int)$sales_orders,
            'invoices'     => (int)$invoices
        ];
    }
    /* =========================================================
       DAILY SALES
       Last 7 days
    ========================================================= */

    public function get_daily_sales()
    {
        // $start_date = date('Y-m-d', strtotime('-6 days'));
        $start_date = date('Y-m-d', strtotime('-15 days'));
        $end_date = date('Y-m-d');

        $query = $this->db
            ->select("
                invoice_date,
                COALESCE(SUM(grand_total),0) AS total_sales
            ")
            ->from('invoice_master')
            ->where('invoice_date >=', $start_date)
            ->where('invoice_date <=', $end_date)
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->group_by('invoice_date')
            ->order_by('invoice_date', 'ASC')
            ->get();

        // echo $this->db->last_query();
        // exit;

        return $query->result_array();
    }


    /* =========================================================
       MONTHLY SALES
       Last 12 months
    ========================================================= */

    public function get_monthly_sales_chart()
    {
        $start_date = date(
            'Y-m-01',
            strtotime('-11 months')
        );

        return $this->db
            ->select("
                DATE_FORMAT(invoice_date,'%b %Y') AS month_name,
                DATE_FORMAT(invoice_date,'%Y-%m') AS month_sort,
                COALESCE(SUM(grand_total),0) AS total_sales
            ")
            ->from('invoice_master')
            ->where('invoice_date >=', $start_date)
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->group_by('month_sort')
            ->order_by('month_sort', 'ASC')
            ->get()
            ->result_array();
    }


    /* =========================================================
       PRODUCT-WISE SALES

       invoice_product
       -> item_master
    ========================================================= */

    public function get_product_wise_sales()
    {
        return $this->db
            ->select("
                im.item_name,
                COALESCE(SUM(ip.total_amount),0) AS total_sales
            ")
            ->from('invoice_product ip')
            ->join(
                'item_master im',
                'im.item_id = ip.product_id',
                'left'
            )
            ->join(
                'invoice_master inv',
                'inv.invoice_id = ip.invoice_id',
                'left'
            )
            ->where('(inv.cancelled IS NULL OR inv.cancelled = 0)', NULL, FALSE)
            ->group_by('ip.product_id')
            ->order_by('total_sales', 'DESC')
            ->limit(10)
            ->get()
            ->result_array();
    }


    /* =========================================================
       BRAND-WISE SALES

       Uses item_master.item_brand linked to brand_master.brand_id.
    ========================================================= */

    public function get_brand_wise_sales()
    {
        return $this->db
            ->select("
                COALESCE(
                    NULLIF(bm.brand_name,''),
                    'Others'
                ) AS brand_name,

                COALESCE(
                    SUM(ip.total_amount),
                    0
                ) AS total_sales
            ")
            ->from('invoice_product ip')
            ->join(
                'item_master im',
                'im.item_id = ip.product_id',
                'left'
            )
            ->join(
                'brand_master bm',
                'bm.brand_id = im.item_brand',
                'left'
            )
            ->join(
                'invoice_master inv',
                'inv.invoice_id = ip.invoice_id',
                'left'
            )
            ->where('(inv.cancelled IS NULL OR inv.cancelled = 0)', NULL, FALSE)
            ->group_by('im.item_brand, bm.brand_name')
            ->order_by('total_sales', 'DESC')
            ->get()
            ->result_array();
    }


    /* =========================================================
       BRANCH-WISE SALES

       Uses branch_master.branch_name for sales by branch.
    ========================================================= */

    public function get_branch_wise_sales()
    {
        return $this->db
            ->select("
                COALESCE(
                    NULLIF(b.branch_name,''),
                    'Others'
                ) AS branch_name,

                COALESCE(
                    SUM(inv.grand_total),
                    0
                ) AS total_sales
            ")
            ->from('invoice_master inv')
            ->join(
                'branch_master b',
                'b.branch_id = inv.branch_id',
                'left'
            )
            ->where('(inv.cancelled IS NULL OR inv.cancelled = 0)', NULL, FALSE)
            ->group_by('inv.branch_id, b.branch_name')
            ->order_by('total_sales', 'DESC')
            ->get()
            ->result_array();
    }


    /* =========================================================
       CUSTOMER-WISE SALES

       Assumes customer_master table exists.
       It was not included in the latest structure,
       but your previous queries show that your ERP
       uses customer_master.
    ========================================================= */

    public function get_customer_wise_sales()
    {
        return $this->db
            ->select("
                COALESCE(
                    c.customer_name,
                    'Unknown Customer'
                ) AS customer_name,

                COALESCE(
                    SUM(inv.grand_total),
                    0
                ) AS total_sales
            ")
            ->from('invoice_master inv')
            ->join(
                'customer_master c',
                'c.customer_id = inv.invoice_customer',
                'left'
            )
            ->where('(inv.cancelled IS NULL OR inv.cancelled = 0)', NULL, FALSE)
            ->group_by('inv.invoice_customer')
            ->order_by('total_sales', 'DESC')
            ->limit(10)
            ->get()
            ->result_array();
    }


    /* =========================================================
       SALESPERSON PERFORMANCE

       invoice
       -> sales order
       -> enquiry
       -> users

       enquiry_master.sales_person is assumed to
       contain users.user_id.
    ========================================================= */

    public function get_salesperson_performance()
    {
        return $this->db
            ->select("
                COALESCE(
                    u.user_name,
                    'Unassigned'
                ) AS salesperson_name,

                COUNT(DISTINCT inv.invoice_id) AS invoice_count,

                COALESCE(
                    SUM(inv.grand_total),
                    0
                ) AS total_sales
            ")
            ->from('invoice_master inv')
            ->join(
                'enquiry_master e',
                'e.enquiry_id = inv.enquiry_id',
                'left'
            )
            ->join(
                'users u',
                'u.user_id = e.sales_person',
                'left'
            )
            ->where('(inv.cancelled IS NULL OR inv.cancelled = 0)', NULL, FALSE)
            ->group_by('e.sales_person')
            ->order_by('total_sales', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_recent_sales_invoices($limit = 10)
    {
        return $this->db
            ->select("
                im.invoice_id,
                im.invoice_code,
                im.invoice_type,
                im.invoice_date,
                im.grand_total,
                im.quotation_id,
                im.delivery_id,
                im.enquiry_id,
                cm.customer_name,
                qm.quotation_code,
                dm.delivery_code
            ")
            
            ->from('invoice_master im')

            ->join(
                'customer_master cm',
                'cm.customer_id = im.invoice_customer',
                'left'
            )

            ->join(
                'quotation_master qm',
                'qm.qtn_id = im.quotation_id',
                'left'
            )

            ->join(
                'delivery_master dm',
                'dm.del_id = im.delivery_id',
                'left'
            )

            ->where('(im.cancelled = 0 OR im.cancelled IS NULL)', NULL, FALSE)

            ->order_by('im.invoice_date', 'DESC')
            ->order_by('im.invoice_id', 'DESC')

            ->limit($limit)

            ->get()
            ->result_array();
    }

/*
    |--------------------------------------------------------------------------
    | PURCHASE KPIs
    |--------------------------------------------------------------------------
    */

    public function get_purchase_kpis()
    {
        $today = date('Y-m-d');

        $month_start = date('Y-m-01');

        $month_end = date('Y-m-t');

		$res_quote = $this->db
			->select('COUNT(*) as total_count, SUM(grand_total) as total_value')
			->where('created_date >=', $month_start)
			->where('created_date <=', $month_end)
			->get('purchase_quotation_master')
			->row();

		$res_po = $this->db
			->select('COUNT(*) as total_count, SUM(grand_total) as total_value')
			->where('created_date >=', $month_start)
			->where('created_date <=', $month_end)
			->get('purchase_order_master')
			->row();
        
		$res_grn = $this->db
			->select('COUNT(*) as total_count, SUM(grand_total) as total_value')
			->where('timestamp >=', $month_start)
			->where('timestamp <=', $month_end)
			->get('purchase_grn_master')
			->row();
      
        /*
        |--------------------------------------------------------------------------
        | Purchase Today
        |--------------------------------------------------------------------------
        */

        $purchase_today = $this->db
            ->select('COALESCE(SUM(grand_total),0) AS total')
            ->from('purchase_grn_master')
            ->where('grn_date', $today)
            ->get()
            ->row()
            ->total;


        /*
        |--------------------------------------------------------------------------
        | Monthly Purchase
        |--------------------------------------------------------------------------
        */

        $monthly_purchase = $this->db
            ->select('COALESCE(SUM(grand_total),0) AS total')
            ->from('purchase_grn_master')
            ->where('grn_date >=', $month_start)
            ->where('grn_date <=', $month_end)
            ->get()
            ->row()
            ->total;


        /*
        |--------------------------------------------------------------------------
        | Pending Purchase Orders
        |--------------------------------------------------------------------------
        */

        $pending_po = $this->db
            ->from('purchase_order_master')
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->where('(grn_status IS NULL OR grn_status != 1)', NULL, FALSE)
            ->count_all_results();


        /*
        |--------------------------------------------------------------------------
        | Average Purchase Cost
        |--------------------------------------------------------------------------
        */

        $average_purchase_cost = $this->db
            ->select('COALESCE(AVG(price),0) AS average_cost')
            ->from('purchase_grn_transaction')
            ->get()
            ->row()
            ->average_cost;


        /*
        |--------------------------------------------------------------------------
        | Total Stock Value
        |--------------------------------------------------------------------------
        */

        $total_stock_value = $this->db
            ->select('COALESCE(SUM(stock_value),0) AS total')
            ->from('stock_details')
            ->where('(status IS NULL OR status = 1)', NULL, FALSE)
            ->get()
            ->row()
            ->total;


        /*
        |--------------------------------------------------------------------------
        | Minimum Stock Count
        |--------------------------------------------------------------------------
        */

        $minimum_stock = $this->get_low_stock_count();


        /*
        |--------------------------------------------------------------------------
        | Out Of Stock Count
        |--------------------------------------------------------------------------
        */

        $out_of_stock = $this->get_out_of_stock_count();


        return [
			'quote_count' => $res_quote->total_count ?? 0,
			'quote_total' => $res_quote->total_value ?? 0,
            'po_count' => $res_po->total_count ?? 0,            
            'po_total' => $res_po->total_value ?? 0,
            'grn_count' => $res_grn->total_count ?? 0,
            'grn_total' => $res_grn->total_value ?? 0,
            'purchase_today'        => (float)$purchase_today,
            'monthly_purchase'      => (float)$monthly_purchase,
            'pending_po'            => (int)$pending_po,
            'average_purchase_cost' => (float)$average_purchase_cost,
            'total_stock_value'     => (float)$total_stock_value,
            'minimum_stock'         => (int)$minimum_stock,
            'out_of_stock'          => (int)$out_of_stock
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | PURCHASE PROCESS OVERVIEW - CURRENT MONTH
    |--------------------------------------------------------------------------
    */

    public function get_purchase_process_overview()
    {
        $start_date = date('Y-m-01');

        $end_date = date('Y-m-t');


        /*
        |--------------------------------------------------------------------------
        | Purchase Requests
        |--------------------------------------------------------------------------
        */

        $purchase_requests = $this->db
            ->from('purchase_requests')
            ->where('pr_date >=', $start_date)
            ->where('pr_date <=', $end_date)
            ->count_all_results();


        /*
        |--------------------------------------------------------------------------
        | RFQs
        |--------------------------------------------------------------------------
        */

        $rfqs = $this->db
            ->from('purchase_rfq')
            ->where('rfq_date >=', $start_date)
            ->where('rfq_date <=', $end_date)
            ->count_all_results();


        /*
        |--------------------------------------------------------------------------
        | Supplier Quotations
        |--------------------------------------------------------------------------
        */

        $supplier_quotes = $this->db
            ->from('purchase_quotation_master')
            ->where('quotation_date >=', $start_date)
            ->where('quotation_date <=', $end_date)
            ->count_all_results();


        /*
        |--------------------------------------------------------------------------
        | Purchase Orders
        |--------------------------------------------------------------------------
        */

        $purchase_orders = $this->db
            ->from('purchase_order_master')
            ->where('po_date >=', $start_date)
            ->where('po_date <=', $end_date)
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->count_all_results();


        /*
        |--------------------------------------------------------------------------
        | GRNs
        |--------------------------------------------------------------------------
        */

        $grns = $this->db
            ->from('purchase_grn_master')
            ->where('grn_date >=', $start_date)
            ->where('grn_date <=', $end_date)
            ->count_all_results();


        return [
            'purchase_requests' => (int)$purchase_requests,
            'rfqs'              => (int)$rfqs,
            'supplier_quotes'   => (int)$supplier_quotes,
            'purchase_orders'   => (int)$purchase_orders,
            'grns'              => (int)$grns
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | DAILY PURCHASE - LAST 7 DAYS
    |--------------------------------------------------------------------------
    */

    public function get_daily_purchase()
    {
        $start_date = date('Y-m-d', strtotime('-6 days'));

        $end_date = date('Y-m-d');


        return $this->db
            ->select('
                grn_date,
                COALESCE(SUM(grand_total),0) AS total_purchase
            ')
            ->from('purchase_grn_master')
            ->where('grn_date >=', $start_date)
            ->where('grn_date <=', $end_date)
            ->group_by('grn_date')
            ->order_by('grn_date', 'ASC')
            ->get()
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | MONTHLY PURCHASE - CURRENT YEAR
    |--------------------------------------------------------------------------
    */

    public function get_monthly_purchase()
    {
        return $this->db
            ->select("
                MONTH(grn_date) AS month_no,
                DATE_FORMAT(grn_date,'%b') AS month,
                COALESCE(SUM(grand_total),0) AS total_purchase
            ")
            ->from('purchase_grn_master')
            ->where('YEAR(grn_date)', date('Y'))
            ->group_by('MONTH(grn_date)')
            ->order_by('MONTH(grn_date)', 'ASC')
            ->get()
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | SUPPLIER-WISE PURCHASE
    |--------------------------------------------------------------------------
    */

    public function get_supplier_wise_purchase()
    {
        return $this->db
            ->select("
                s.supplier_name,
                COALESCE(SUM(g.grand_total),0) AS total_purchase
            ")
            ->from('purchase_grn_master g')
            ->join(
                'supplier_master s',
                's.supplier_id = g.supplier_id',
                'left'
            )
            ->group_by('g.supplier_id')
            ->order_by('total_purchase', 'DESC')
            ->limit(10)
            ->get()
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCT-WISE PURCHASE
    |--------------------------------------------------------------------------
    */

    public function get_product_wise_purchase()
    {
        return $this->db
            ->select("
                i.item_name,
                COALESCE(SUM(t.total),0) AS total_purchase
            ")
            ->from('purchase_grn_transaction t')
            ->join(
                'item_master i',
                'i.item_id = t.product_id',
                'left'
            )
            ->group_by('t.product_id')
            ->order_by('total_purchase', 'DESC')
            ->limit(10)
            ->get()
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | STOCK BY WAREHOUSE
    |--------------------------------------------------------------------------
    */

    public function get_warehouse_stock()
    {
        return $this->db
            ->select("
                warehouse_id,
                COALESCE(SUM(quantity),0) AS total_qty,
                COALESCE(SUM(stock_value),0) AS stock_value
            ")
            ->from('stock_details')
            ->where('(status IS NULL OR status = 1)', NULL, FALSE)
            ->group_by('warehouse_id')
            ->order_by('stock_value', 'DESC')
            ->get()
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | LOW STOCK COUNT
    |--------------------------------------------------------------------------
    */

    public function get_low_stock_count()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM min_stock_qty m
            LEFT JOIN
            (
                SELECT
                    product_id,
                    SUM(quantity) AS available_qty
                FROM stock_details
                WHERE status IS NULL OR status = 1
                GROUP BY product_id
            ) s ON s.product_id = m.item_id
            WHERE COALESCE(s.available_qty,0) > 0
            AND COALESCE(s.available_qty,0) <= m.min_stock_qty
        ";

        return (int)$this->db
            ->query($sql)
            ->row()
            ->total;
    }


    /*
    |--------------------------------------------------------------------------
    | LOW STOCK ITEMS
    |--------------------------------------------------------------------------
    */

    public function get_low_stock_items($limit = 10)
    {
        $sql = "
            SELECT
                i.item_id,
                i.item_code,
                i.item_name,
                m.min_stock_qty,
                COALESCE(s.available_qty,0) AS available_qty

            FROM min_stock_qty m

            LEFT JOIN item_master i
                ON i.item_id = m.item_id

            LEFT JOIN
            (
                SELECT
                    product_id,
                    SUM(quantity) AS available_qty
                FROM stock_details
                WHERE status IS NULL OR status = 1
                GROUP BY product_id
            ) s ON s.product_id = m.item_id

            WHERE COALESCE(s.available_qty,0) > 0
            AND COALESCE(s.available_qty,0) <= m.min_stock_qty

            ORDER BY available_qty ASC

            LIMIT " . (int)$limit;

        return $this->db
            ->query($sql)
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | OUT OF STOCK COUNT
    |--------------------------------------------------------------------------
    */

    public function get_out_of_stock_count()
    {
        $sql = "
            SELECT COUNT(*) AS total

            FROM min_stock_qty m

            LEFT JOIN
            (
                SELECT
                    product_id,
                    SUM(quantity) AS available_qty

                FROM stock_details

                WHERE status IS NULL
                OR status = 1

                GROUP BY product_id
            ) s ON s.product_id = m.item_id

            WHERE COALESCE(s.available_qty,0) <= 0
        ";

        return (int)$this->db
            ->query($sql)
            ->row()
            ->total;
    }


    /*
    |--------------------------------------------------------------------------
    | OUT OF STOCK ITEMS
    |--------------------------------------------------------------------------
    */

    public function get_out_of_stock_items()
    {
        $sql = "
            SELECT
                i.item_id,
                i.item_code,
                i.item_name,
                m.min_stock_qty,
                COALESCE(s.available_qty,0) AS available_qty

            FROM min_stock_qty m

            LEFT JOIN item_master i
                ON i.item_id = m.item_id

            LEFT JOIN
            (
                SELECT
                    product_id,
                    SUM(quantity) AS available_qty

                FROM stock_details

                WHERE status IS NULL
                OR status = 1

                GROUP BY product_id
            ) s ON s.product_id = m.item_id

            WHERE COALESCE(s.available_qty,0) <= 0

            ORDER BY i.item_name ASC

            LIMIT 10
        ";

        return $this->db
            ->query($sql)
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | RECENT GRNs
    |--------------------------------------------------------------------------
    */

    public function get_recent_grns()
    {
        return $this->db
            ->select("
                g.grn_id,
                g.grn_code,
                g.grn_date,
                g.grand_total,
                s.supplier_name
            ")
            ->from('purchase_grn_master g')
            ->join(
                'supplier_master s',
                's.supplier_id = g.supplier_id',
                'left'
            )
            ->order_by('g.grn_date', 'DESC')
            ->order_by('g.grn_id', 'DESC')
            ->limit(10)
            ->get()
            ->result_array();
    }


    /*
    |--------------------------------------------------------------------------
    | PENDING PURCHASE ORDERS
    |--------------------------------------------------------------------------
    */

    public function get_pending_purchase_orders()
    {
        return $this->db
            ->select("
                p.po_id,
                p.po_code,
                p.po_date,
                p.grand_total,
                s.supplier_name,
                p.grn_status
            ")
            ->from('purchase_order_master p')
            ->join(
                'supplier_master s',
                's.supplier_id = p.supplier_id',
                'left'
            )
            ->where('(p.cancelled IS NULL OR p.cancelled = 0)', NULL, FALSE)
            ->where('(p.grn_status IS NULL OR p.grn_status != 1)', NULL, FALSE)
            ->order_by('p.po_date', 'DESC')
            ->limit(10)
            ->get()
            ->result_array();
    }

 /* =====================================================
       FINANCE / ACCOUNTS DASHBOARD
    ===================================================== */

    public function get_finance_kpis()
    {
        return [
            'cash_balance' => $this->get_cash_balance(),
            'bank_balance' => $this->get_bank_balance(),
            'receivables'  => $this->get_total_receivables(),
            'payables'     => $this->get_total_payables(),
            'profit'       => $this->get_profit(),
            'expenses'     => $this->get_total_expenses()
        ];
    }


    /* =====================================================
       CASH BALANCE
    ===================================================== */

    // public function get_cash_balance()
    // {
    //     $result = $this->db
    //         ->select("
    //             COALESCE(SUM(
    //                 CASE
    //                     WHEN UPPER(vt.drcr_type) = 'DR' THEN vt.amount
    //                     WHEN UPPER(vt.drcr_type) = 'CR' THEN -vt.amount
    //                     ELSE 0
    //                 END
    //             ), 0) AS balance
    //         ")
    //         ->from('voucher_transaction vt')
    //         ->join('general_ledger gl', 'gl.account_id = vt.account_id')
    //         ->where('gl.group_no', 21)  //Cash-in-hand
    //         ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
    //         ->get()
    //         ->row();

    //     return (float)($result->balance ?? 0);
    // }
        public function get_cash_balance()
        {
            return $this->get_group_balance(21);
        }

    /* =====================================================
       BANK BALANCE
    ===================================================== */

    // public function get_bank_balance()
    // {
    //     $result = $this->db
    //         ->select("
    //             COALESCE(SUM(
    //                 CASE
    //                     WHEN UPPER(vt.drcr_type) = 'DR' THEN vt.amount
    //                     WHEN UPPER(vt.drcr_type) = 'CR' THEN -vt.amount
    //                     ELSE 0
    //                 END
    //             ), 0) AS balance
    //         ")
    //         ->from('voucher_transaction vt')
    //         ->join('general_ledger gl', 'gl.account_id = vt.account_id')
    //         ->where('gl.group_no', 19) //Bank Accounts
    //         ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
    //         ->get()
    //         ->row();

    //     return (float)($result->balance ?? 0);
    // }
    public function get_bank_balance()
    {
        return $this->get_group_balance(19);
    }

    /* =====================================================
       TOTAL RECEIVABLES
       Customer invoice balance
    ===================================================== */

    public function get_total_receivables()
    {
        $query = $this->db
            ->select('
                COALESCE(
                    SUM(
                        COALESCE(balance_amount,
                        grand_total - COALESCE(paid_amt,0))
                    ),0
                ) AS total
            ')
            ->from('invoice_master')
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->get()
            ->row();

        return isset($query->total)
            ? (float)$query->total
            : 0;
    }


    /* =====================================================
       TOTAL PAYABLES
       Purchase GRN Amount - Paid Amount
    ===================================================== */

    public function get_total_payables()
    {
        $query = $this->db
            ->select('
                COALESCE(
                    SUM(
                        COALESCE(grand_total, 0)
                        -
                        COALESCE(paid_amt, 0)
                    ), 0
                ) AS total
            ')
            ->from('purchase_grn_master')
            ->where('(status IS NULL OR status != "Cancelled")', NULL, FALSE)
            ->get()
            ->row();

        return isset($query->total)
            ? (float)$query->total
            : 0;
    }


    /* =====================================================
       PROFIT
       Current Month
       Sales - Purchase - Expenses
    ===================================================== */

    // public function get_profit()
    // {
    //     $start_date = date('Y-m-01');
    //     $end_date   = date('Y-m-t');

    //     $sales = $this->db
    //         ->select('COALESCE(SUM(grand_total),0) AS total')
    //         ->from('invoice_master')
    //         ->where('invoice_date >=', $start_date)
    //         ->where('invoice_date <=', $end_date)
    //         ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
    //         ->get()
    //         ->row()
    //         ->total;

    //     $purchase = $this->db
    //         ->select('COALESCE(SUM(grand_total),0) AS total')
    //         ->from('purchase_grn_master')
    //         ->where('grn_date >=', $start_date)
    //         ->where('grn_date <=', $end_date)
    //         ->get()
    //         ->row()
    //         ->total;

    //     $expenses = $this->get_total_expenses();

    //     return (float)$sales
    //         - (float)$purchase
    //         - (float)$expenses;
    // }


    /* =====================================================
       TOTAL EXPENSES
       Current Month
    ===================================================== */

    public function get_total_expenses()
    {
        $start_date = date('Y-m-01');
        $end_date   = date('Y-m-t');

        $expense_groups = $this->get_expense_group_ids();

        $result = $this->db
            ->select("
                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'DR'
                        THEN vt.amount

                        WHEN UPPER(vt.drcr_type) = 'CR'
                        THEN -vt.amount

                        ELSE 0
                    END
                ), 0) AS total
            ", FALSE)
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where_in('gl.group_no', $expense_groups)
            ->where('DATE(vt.voucher_date) >=', $start_date)
            ->where('DATE(vt.voucher_date) <=', $end_date)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->get()
            ->row();

        return (float)($result->total ?? 0);
    }

    public function get_total_income()
    {
        $start_date = date('Y-m-01');
        $end_date   = date('Y-m-t');

        $income_groups = $this->get_income_group_ids();

        $result = $this->db
            ->select("
                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'CR'
                        THEN vt.amount

                        WHEN UPPER(vt.drcr_type) = 'DR'
                        THEN -vt.amount

                        ELSE 0
                    END
                ), 0) AS total
            ", FALSE)
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where_in('gl.group_no', $income_groups)
            ->where('DATE(vt.voucher_date) >=', $start_date)
            ->where('DATE(vt.voucher_date) <=', $end_date)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->get()
            ->row();

        return (float)($result->total ?? 0);
    }

    public function get_profit()
    {
        $income  = $this->get_total_income();
        $expense = $this->get_total_expenses();

        return $income - $expense;
    }    
    /* =====================================================
       MONTHLY CASH FLOW
       Last 6 Months
    ===================================================== */

    public function get_monthly_cash_flow()
    {
        $start_date = date(
            'Y-m-01',
            strtotime('-5 months')
        );

        return $this->db
            ->select("
                DATE_FORMAT(vt.voucher_date, '%b %Y') AS month,
                DATE_FORMAT(vt.voucher_date, '%Y-%m') AS month_sort,

                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'DR'
                        THEN vt.amount
                        ELSE 0
                    END
                ), 0) AS cash_in,

                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'CR'
                        THEN vt.amount
                        ELSE 0
                    END
                ), 0) AS cash_out
            ", FALSE)
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where_in('gl.group_no', [19, 20, 21]) 
            //19 = Bank Accounts
            //20 = Bank OD A/c
            //21 = Cash-in-hand
            ->where('DATE(vt.voucher_date) >=', $start_date)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->group_by("DATE_FORMAT(vt.voucher_date, '%Y-%m')")
            ->order_by('month_sort', 'ASC')
            ->get()
            ->result_array();
    }


    /* =====================================================
       MONTHLY INCOME VS EXPENSE
       Last 6 Months
    ===================================================== */

    public function get_income_expense_chart()
    {
        $start_date = date(
            'Y-m-01',
            strtotime('-5 months')
        );

        $income_groups  = $this->get_income_group_ids();
        $expense_groups = $this->get_expense_group_ids();

        return $this->db
            ->select("
                DATE_FORMAT(vt.voucher_date, '%b %Y') AS month,
                DATE_FORMAT(vt.voucher_date, '%Y-%m') AS month_sort,

                COALESCE(SUM(
                    CASE
                        WHEN gl.group_no IN (" . implode(',', $income_groups) . ")
                        THEN
                            CASE
                                WHEN UPPER(vt.drcr_type) = 'CR'
                                THEN vt.amount

                                WHEN UPPER(vt.drcr_type) = 'DR'
                                THEN -vt.amount

                                ELSE 0
                            END

                        ELSE 0
                    END
                ), 0) AS income,

                COALESCE(SUM(
                    CASE
                        WHEN gl.group_no IN (" . implode(',', $expense_groups) . ")
                        THEN
                            CASE
                                WHEN UPPER(vt.drcr_type) = 'DR'
                                THEN vt.amount

                                WHEN UPPER(vt.drcr_type) = 'CR'
                                THEN -vt.amount

                                ELSE 0
                            END

                        ELSE 0
                    END
                ), 0) AS expense
            ", FALSE)
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where('DATE(vt.voucher_date) >=', $start_date)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->group_by("DATE_FORMAT(vt.voucher_date, '%Y-%m')")
            ->order_by('month_sort', 'ASC')
            ->get()
            ->result_array();
    }


    /* =====================================================
       TOP CUSTOMER OUTSTANDING
    ===================================================== */

    public function get_top_customer_outstanding()
    {
        return $this->db
            ->select("
                c.customer_name,

                COALESCE(
                    SUM(
                        i.grand_total
                        - COALESCE(i.paid_amt,0)
                    ),0
                ) AS outstanding
            ")
            ->from('invoice_master i')
            ->join(
                'customer_master c',
                'c.customer_id = i.invoice_customer',
                'left'
            )
            ->where('(i.cancelled IS NULL OR i.cancelled = 0)', NULL, FALSE)
            ->group_by('i.invoice_customer')
            ->having('outstanding >', 0)
            ->order_by('outstanding', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();
    }


    /* =====================================================
       TOP SUPPLIER PAYABLES
    ===================================================== */

    public function get_top_supplier_payables()
    {
        return $this->db
            ->select("
                s.supplier_name,

                COALESCE(
                    SUM(
                        g.grand_total
                        - COALESCE(g.paid_amt,0)
                    ),0
                ) AS payable
            ")
            ->from('purchase_grn_master g')
            ->join(
                'supplier_master s',
                's.supplier_id = g.supplier_id',
                'left'
            )
            ->group_by('g.supplier_id')
            ->having('payable >', 0)
            ->order_by('payable', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();
    }


    /* =====================================================
       RECENT CUSTOMER RECEIPTS
    ===================================================== */

    public function get_recent_receipts()
    {
        return $this->db
            ->select("
                vt.voucher_date,
                vt.voucher_code,
                vt.narration,
                vt.amount
            ")
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where_in('gl.group_no', [19, 21])
            ->where("UPPER(vt.drcr_type) = 'DR'", NULL, FALSE)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->order_by('vt.voucher_date', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();
    }


    /* =====================================================
       RECENT SUPPLIER PAYMENTS
    ===================================================== */

    public function get_recent_payments()
    {
        return $this->db
            ->select("
                vt.voucher_date,
                vt.voucher_code,
                vt.narration,
                vt.amount
            ")
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where_in('gl.group_no', [19, 21])
            ->where("UPPER(vt.drcr_type) = 'CR'", NULL, FALSE)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->order_by('vt.voucher_date', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();
    }


    /* =====================================================
       RECENT EXPENSES
    ===================================================== */

    public function get_recent_expenses()
    {
        $expense_groups = $this->get_expense_group_ids();

        return $this->db
            ->select("
                vt.voucher_date,
                vt.voucher_code,
                vt.narration,
                vt.amount,
                vt.drcr_type,
                gl.account_name
            ")
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id',
                'left'
            )
            ->where_in('gl.group_no', $expense_groups)
            ->where('UPPER(vt.drcr_type)', 'DR')
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->order_by('vt.voucher_date', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();
    }

    public function get_receivables()
    {
        $result = $this->db
            ->select("
                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'DR' THEN vt.amount
                        WHEN UPPER(vt.drcr_type) = 'CR' THEN -vt.amount
                        ELSE 0
                    END
                ), 0) AS balance
            ")
            ->from('voucher_transaction vt')
            ->join('general_ledger gl', 'gl.account_id = vt.account_id')
            ->where('gl.group_no', 30)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->get()
            ->row();

        return (float)($result->balance ?? 0);
    }

    public function get_payables()
    {
        $result = $this->db
            ->select("
                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'CR' THEN vt.amount
                        WHEN UPPER(vt.drcr_type) = 'DR' THEN -vt.amount
                        ELSE 0
                    END
                ), 0) AS balance
            ")
            ->from('voucher_transaction vt')
            ->join('general_ledger gl', 'gl.account_id = vt.account_id')
            ->where('gl.group_no', 29)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->get()
            ->row();

        return (float)($result->balance ?? 0);
    }

    private function get_income_group_ids()
    {
        $groups = $this->db
            ->select('group_no')
            ->from('account_group')
            ->where('parent_group', 3)//group_name = Income
            ->get()
            ->result_array();

        $group_ids = array_column($groups, 'group_no');

        // Include main group as well
        $group_ids[] = 3;

        return $group_ids;
        //Income
        //Direct Income
        //Indirect Income
        //Sales Accounts
    }
    private function get_expense_group_ids()
    {
        $groups = $this->db
            ->select('group_no')
            ->from('account_group')
            ->where('parent_group', 4)
            ->get()
            ->result_array();

        $group_ids = array_column($groups, 'group_no');

        // Include main group as well
        $group_ids[] = 4;

        return $group_ids;
        //Expense
        //Direct Expenses
        //Indirect Expenses
        //Purchase Accounts
    }
    private function get_group_balance($group_no)
    {
        $result = $this->db
            ->select("
                COALESCE(SUM(
                    CASE
                        WHEN UPPER(gl.opening_bal_type) = 'DR'
                        THEN COALESCE(gl.opening_balance, 0)

                        WHEN UPPER(gl.opening_bal_type) = 'CR'
                        THEN -COALESCE(gl.opening_balance, 0)

                        ELSE COALESCE(gl.opening_balance, 0)
                    END
                ), 0) AS opening_balance
            ")
            ->from('general_ledger gl')
            ->where('gl.group_no', $group_no)
            ->get()
            ->row();

        $opening_balance = (float)($result->opening_balance ?? 0);


        $transactions = $this->db
            ->select("
                COALESCE(SUM(
                    CASE
                        WHEN UPPER(vt.drcr_type) = 'DR'
                        THEN vt.amount

                        WHEN UPPER(vt.drcr_type) = 'CR'
                        THEN -vt.amount

                        ELSE 0
                    END
                ), 0) AS transaction_balance
            ")
            ->from('voucher_transaction vt')
            ->join(
                'general_ledger gl',
                'gl.account_id = vt.account_id'
            )
            ->where('gl.group_no', $group_no)
            ->where('(vt.cancel IS NULL OR vt.cancel = 0)', NULL, FALSE)
            ->get()
            ->row();

        $transaction_balance =
            (float)($transactions->transaction_balance ?? 0);

        return $opening_balance + $transaction_balance;
    }
    public function get_total_revenue()
    {
        $result = $this->db
            ->select('COALESCE(SUM(grand_total),0) AS total')
            ->from('invoice_master')
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->get()
            ->row();

        return (float)($result->total ?? 0);
    }

    public function get_management_sales_trend()
    {
        $start_date = date(
            'Y-m-01',
            strtotime('-5 months')
        );

        return $this->db
            ->select("
                DATE_FORMAT(invoice_date,'%b') AS month,
                DATE_FORMAT(invoice_date,'%Y-%m') AS month_sort,
                COALESCE(SUM(grand_total),0) AS total_sales
            ")
            ->from('invoice_master')
            ->where('invoice_date >=', $start_date)
            ->where('(cancelled IS NULL OR cancelled = 0)', NULL, FALSE)
            ->group_by('month_sort')
            ->order_by('month_sort', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_top_customers($limit = 5)
    {
        return $this->db
            ->select("
                c.customer_name,
                COALESCE(SUM(i.grand_total),0) AS total_sales
            ")
            ->from('invoice_master i')
            ->join(
                'customer_master c',
                'c.customer_id = i.invoice_customer',
                'left'
            )
            ->where('(i.cancelled IS NULL OR i.cancelled = 0)', NULL, FALSE)
            ->group_by('i.invoice_customer')
            ->order_by('total_sales', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    public function purchases_this_month()
    {
        $start_date = date('Y-m-01');
        $end_date   = date('Y-m-t');

        $result = $this->db
            ->select('COALESCE(SUM(grand_total),0) AS total')
            ->from('purchase_grn_master')
            ->where('grn_date >=', $start_date)
            ->where('grn_date <=', $end_date)
            ->where('(status IS NULL OR status != "Cancelled")', NULL, FALSE)
            ->get()
            ->row();

        return (float)($result->total ?? 0);
    }    
}