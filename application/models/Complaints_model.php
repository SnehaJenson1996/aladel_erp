<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Complaints_model extends CI_Model
{

    /*------------------------------------------
     Dashboard Summary
    ------------------------------------------*/
    public function get_dashboard_data()
    {
        return array(
            'total'        => $this->get_total_complaints(),
            'open'         => $this->get_open_complaints(),
            'closed'       => $this->get_closed_complaints(),
            'today'        => $this->get_today_complaints(),
            'recent'       => $this->get_recent_complaints()
        );
    }

    /*------------------------------------------
      Total Complaints
    ------------------------------------------*/
    public function get_total_complaints()
    {
        return $this->db->count_all('amc_complaint_master');
    }

    /*------------------------------------------
      Open Complaints
    ------------------------------------------*/
    public function get_open_complaints()
    {
        $this->db->where_not_in('cmp_status', array('Closed','Completed'));
        return $this->db->count_all_results('amc_complaint_master');
    }

    /*------------------------------------------
      Closed Complaints
    ------------------------------------------*/
    public function get_closed_complaints()
    {
        $this->db->where_in('cmp_status', array('Closed','Completed'));
        return $this->db->count_all_results('amc_complaint_master');
    }

    /*------------------------------------------
      Today's Complaints
    ------------------------------------------*/
    public function get_today_complaints()
    {
        $this->db->where('cmp_date', date('Y-m-d'));
        return $this->db->count_all_results('amc_complaint_master');
    }

    /*------------------------------------------
      Recent Complaints
    ------------------------------------------*/
    public function get_recent_complaints()
    {
        $this->db->order_by('cmp_date','DESC');
        $this->db->limit(10);

        return $this->db->get('amc_complaint_master')->result();
    }

    /*------------------------------------------
      Status Wise Summary
    ------------------------------------------*/
    public function get_status_summary()
    {
        $this->db->select("
            cmp_status,
            COUNT(*) total
        ");

        $this->db->from('amc_complaint_master');

        $this->db->group_by('cmp_status');

        return $this->db->get()->result();
    }

    /*------------------------------------------
      Technician Wise
    ------------------------------------------*/
    public function get_technician_summary()
    {
        $this->db->select("
            technician,
            COUNT(*) total
        ");

        $this->db->from('amc_complaint_master');

        $this->db->group_by('technician');

        $this->db->order_by('total','DESC');

        return $this->db->get()->result();
    }

    /*------------------------------------------
      Project Wise
    ------------------------------------------*/
    public function get_project_summary()
    {
        $this->db->select("
            project_name,
            COUNT(*) total
        ");

        $this->db->from('amc_complaint_master');

        $this->db->group_by('project_name');

        $this->db->order_by('total','DESC');

        return $this->db->get()->result();
    }

    /*------------------------------------------
      Monthly Complaint Chart
    ------------------------------------------*/
    public function get_complaint_chart()
    {
        $months=array();
        $values=array();

        for($i=1;$i<=12;$i++)
        {
            $months[]=date('M',mktime(0,0,0,$i,1));

            $this->db->where('MONTH(cmp_date)',$i);
            $this->db->where('YEAR(cmp_date)',date('Y'));

            $values[]=$this->db->count_all_results('amc_complaint_master');
        }

        return array(
            'labels'=>$months,
            'values'=>$values
        );
    }

    /*------------------------------------------
      Complaints Waiting for Visit
    ------------------------------------------*/
    public function get_pending_visit()
    {
        $this->db->where('visit_date IS NULL',NULL,FALSE);

        return $this->db->get('amc_complaint_master')->result();
    }

    /*------------------------------------------
      Complaints Waiting for Close
    ------------------------------------------*/
    public function get_pending_close()
    {
        $this->db->where_not_in('cmp_status',array('Closed','Completed'));

        $this->db->order_by('cmp_date');

        return $this->db->get('amc_complaint_master')->result();
    }
    public function get_dashboard_kpis()
    {
        $data = array();

        // Total Complaints
        $data['total'] = $this->db->count_all('amc_complaint_master');

        // Status Wise Count
        $statuses = array(
            'Open',
            'Assigned',
            'Visited',
            'Closed',
            'Pending'
        );

        foreach ($statuses as $status)
        {
            $this->db->where('cmp_status', $status);
            $data[strtolower($status)] =
                $this->db->count_all_results('amc_complaint_master');
        }

        return $data;
    }
    public function get_status_chart()
    {
        $this->db->select("
            cmp_status,
            COUNT(*) total
        ");

        $this->db->from('amc_complaint_master');

        $this->db->group_by('cmp_status');

        $query = $this->db->get()->result();

        $labels = array();
        $values = array();

        foreach($query as $row)
        {
            $labels[] = $row->cmp_status;
            $values[] = (int)$row->total;
        }

        return array(
            'labels'=>$labels,
            'values'=>$values
        );
    }
}