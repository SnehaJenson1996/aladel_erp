<?php
defined('BASEPATH') OR exit('No direct script access allowed');
Class Stock_Model extends CI_Model
{
 function stock_adjustment_details()
   {
        $d1= date('Y');
	$prifix='Adj/'.$d1.'/';
	$this->load->model('Setup_model');
	$num= $this->Setup_model->get_next_code($prifix,'stock_code','stock_adjustment',10)+1;
	$digit=sprintf("%1$04d",$num);
	$data['Code'] =$prifix.$digit;
	//echo '<pre>';print_r($_POST);exit;
	$data = array(
	    'stock_code' => $data['Code'],
	    'stock_date'  => date('Y-m-d',strtotime($this->input->post('date'))),
         'branch_id'     => $this->input->post("branch_id"), // Add this

	    'warehouse_id'  => $this->input->post("warehouse_id"),
	    'stock_type' => $this->input->post("inward_type"),
	    'product_id'  => $this->input->post("product_id"),
	    //'order_code'  => $this->input->post("order_code"),
   	    'item_desc'  => $this->input->post("desc"),
   	    //'brand'  => $this->input->post("brand"),
   	   // 'model_code'  => $this->input->post("stock_code"),
	    'remark'  => $this->input->post("remark"),
	    'created_by'    => $this->session->userdata('user_id'),
	    'created_date' =>  date('Y-m-d H:i:s'),
	);
	$this->db->insert('stock_adjustment', $data);
	$insert_id = $this->db->insert_id();
	
	if($this->input->post("min_stock_qty")>0)
	{
		$this->add_min_stock_qty();
	}
	
	if($this->input->post("inward_type")=='Opening' ||  $this->input->post("inward_type")=='IN')
		$intype='IN';
	else
		 $intype='OUT';
  	//for ($i = 0; $i < count($_POST["bill_entry"]); $i++)
	//{
		//for($k = 0; $k < $_POST['qty'][$i]; $k++)
		//{
		$data2 = array(
		    'trans_id' => $insert_id,
		    'stock_date' => date('Y-m-d',strtotime($this->input->post('date'))),
		    'stock_type' => $intype,
            'branch_id'     => $this->input->post("branch_id"), // Add this

	    	'warehouse_id' => $this->input->post("warehouse_id"),
		    'product_id'  => $this->input->post("product_id"),
		    //'year'  => $_POST['year'][$i],
    		//'order_code'  => $this->input->post("order_code"),
    		'item_desc'  => $this->input->post("desc"),
   	    	//'brand'  => $this->input->post("brand"),
   	        //'model_code'  => $this->input->post("stock_code"),
                'bill_no'           => $this->input->post('bill_entry'),

	   	    // 'bill_no'  => $_POST['bill_entry'],// $_POST['bill_entry'][$i],
	   	    'order_ref_no'  => $_POST['ref_no'],//$_POST['ref_no'][$i],
	   	    //'box_no'  => $_POST['box_no'][$i],
	   	    'quantity'  => $_POST['qty'],//1,
	   	    'price'  => $_POST['price'],//$_POST['price'][$i],
	   	    'storage_location' => $_POST['storage_location'],//$_POST['storage_location'][$i],
	   	    'item_remark' =>  $_POST['item_remark'],//$_POST['item_remark'][$i],
		    'remark' => 'stock adjustment-'.$this->input->post("inward_type"),
	    	'created_by'    => $this->session->userdata('user_id'),
		    'created_date' =>  date('Y-m-d H:i:s'),
		);
		$this->db->insert('stock_details', $data2);
		//}
	//}//end for
	if($insert_id)
        {
            $user_se_id=$this->session->userdata('user_id');
            $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
            $ci = get_instance();
            $ci->load->helper('log');
            $log_msg=add_log_entry($user_se_id,1,$page_name[1],'stock_adjustment','sno',$insert_id);

        }
	return $insert_id;
   }
     //end for
        // if($insert_id)
        //     {
        //         $user_se_id=$this->session->userdata('user_id');
        //         $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
        //         $ci = get_instance();
        //         $ci->load->helper('log');
        //         $log_msg=add_log_entry($user_se_id,1,$page_name[1],'stock_adjustment','sno',$insert_id);

        //     }
       
    function get_stock_adjustment_list(){
        $query=$this->db->query("SELECT a.*,i.item_code,i.item_name,i.item_model FROM stock_adjustment a left join item_master i on a.product_id=i.item_id order by a.stock_date desc");
	    return $query->result();
    }
    // function get_stock_adjustment_by_id($doc_id){
    //     $query = $this->db->query("select * from stock_adjustment where sno =$doc_id");
    //     return $query->result();
    // }

    function get_stock_adjustment_by_id($doc_id)
{
    $query = $this->db->query("
        SELECT sa.*, 
               im.item_name,
               im.item_model,
               im.item_description,
               um.unit_name,
               bm.brand_name
        FROM stock_adjustment sa
        LEFT JOIN item_master im ON sa.product_id = im.item_id
        LEFT JOIN unit_master um ON im.item_unit = um.unit_id
        LEFT JOIN brand_master bm ON im.item_brand = bm.brand_id
        WHERE sa.sno = '$doc_id'
    ");

    return $query->result();
}
    function get_stock_adjustment_tr($id){
       $query=$this->db->query("select *, coalesce(sum(quantity),0)as total_qty from stock_details where trans_id =$id and remark like 'stock adjustment%' group by bill_no,order_ref_no");
        return $query->result();
    }
    function update_stock_adjustment_records(){
        $stock_code = $this->input->post("stock_code");
        $sno = $this->input->post("sno");
        $data = array(
            
            'stock_date'  => date('Y-m-d',strtotime($this->input->post('stock_date'))),
            'warehouse_id'  => $this->input->post("warehouse_id"),
            'stock_type' => $this->input->post("inward_type"),
        'product_id'  => $this->input->post("product_id"),
            'item_desc'  => $this->input->post("description"),
            'remark'  => $this->input->post("remark"),
        );

        $this->db->where('sno',$sno);
		$res = $this->db->update('stock_adjustment',$data);
        $query=$this->db->query("delete from stock_details where trans_id=$sno and status=0;");	
        // if($this->input->post("min_stock_qty")>0)
        // {
        //     $this->add_min_stock_qty();
        // }
        
        if($this->input->post("inward_type")=='Opening' ||  $this->input->post("inward_type")=='IN')
            $intype='IN';
        else
            $intype='OUT';
       for ($k = 0; $k < $this->input->post('qty'); $k++)
{
    $data2 = array(
        'trans_id'         => $sno,
        'stock_date'       => date('Y-m-d', strtotime($this->input->post('stock_date'))),
        'stock_type'       => $intype,
        'warehouse_id'     => $this->input->post("warehouse_id"),
        'product_id'  => $this->input->post("product_id"),
        'item_desc'        => $this->input->post("description"),
        'bill_no'          => $this->input->post("bill_entry"),
            'year'             => $this->input->post("year"),   // add this

        'order_ref_no'     => $this->input->post("ref_no"),
        'quantity'         => 1,
        'price'            => $this->input->post("price"),
        'storage_location' => $this->input->post("storage_location"),
        'item_remark'      => $this->input->post("item_remark"),
        'remark'           => 'stock adjustment-'.$this->input->post("inward_type"),
        'created_by'       => $this->session->userdata('user_id'),
        'created_date'     => date('Y-m-d H:i:s'),
    );

    $this->db->insert('stock_details', $data2);
}
        }
    function min_stock_add_records()
    {
       
	    	$data = array(
			'item_id' => $this->input->post("item"),
	   	    'min_stock_qty' => $this->input->post("min_stock_qty"),
		    'created_by'    => $this->session->userdata('user_id'),
		    'created_on' =>  date('Y-m-d H:i:s'),
		);
		$this->db->insert('min_stock_qty', $data);
		$insert_id = $this->db->insert_id();
		// if($insert_id)
		// {
		//     $user_se_id=$this->session->userdata('user_id');
		//     $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		//     $ci = get_instance();
		//     $ci->load->helper('log');
		//     $log_msg=add_log_entry($user_se_id,1,$page_name[1],'min_stock_qty','sno',$insert_id);

		// }
		return $insert_id;
	}
    function get_min_stock_list(){
        $query = $this->db->query("SELECT * FROM min_stock_qty a left join item_master b on a.item_id=b.item_id;");
        return $query->result();
    }
	function get_reorder_stock_list()
   {
    	$warehouse_id= $this->input->post("warehouse_id");
   		$query=$this->db->query("SELECT * FROM (SELECT two.item_desc,ONE.item_id, ONE.min_stock_qty,COALESCE(two.inv_stock, 0) AS invstock, COALESCE(three.po_stock, 0) AS postock, COALESCE(COALESCE(two.inv_stock, 0) + COALESCE(three.po_stock, 0), 0) AS total_stock FROM min_stock_qty AS ONE LEFT JOIN( SELECT SUM(quantity) AS inv_stock, product_id,item_desc FROM stock_details WHERE stock_type = 'IN' AND STATUS = '0' GROUP BY product_id, item_desc ) AS two ON ONE.item_id = two.product_id LEFT JOIN(SELECT COALESCE(SUM(quantity), 0) AS po_stock, product_id FROM purchase_order_master p JOIN purchase_order_transaction tr ON p.po_id = tr.po_master_id WHERE p.grn_status = 0 AND p.cancelled = 0 GROUP BY product_id) AS three ON ONE.item_id = three.product_id) AS tmp LEFT JOIN item_master pm ON tmp.item_id = pm.item_id WHERE tmp.total_stock <= tmp.min_stock_qty;");
   	    return $query->result();
   }
   function get_reorder_stock_for_PO()
    {
    	$model_code = $this->input->post("selected_tr"); 
    	$tmp ='';
    	$x= explode(',',$model_code);
    	for($k=0; $k<count($x);$k++)
    	{
    		$tmp = $tmp."'".$x[$k]."',";
    	}
        $model_code= $tmp."' '";
        
    	$query=$this->db->query("select r.order_code, p.item_description from reorder_stock_qty r, item_master p where r.product_id=p.item_id and r.product_id in($model_code)");
        return $query->result();
    }
    function delete_min_stock($id){
        $this->db->query("delete from min_stock_qty where item_id='$id'");
    }
//     function get_stock_inventory_report($wh_id,$item_id)
//     {
    	
//         $warehouse_id = !empty($wh_id) ? $wh_id : $this->input->post("warehouse_id");
//         $model_code   = !empty($item_id) ? $item_id : $this->input->post("product_id");
    	
//     	$itemcondition='';
//     	if($model_code!=''){
// 			$itemcondition="and s.product_id='$model_code'";
// 		}else{
// 			$itemcondition="and s.product_id is not null";
// 		}
    	 
// 	$query = $this->db->query("SELECT zero.*,(COALESCE(one.in_qty, 0) - COALESCE(two.out_qty, 0)) AS stock,four.allocation,five.price AS costprice,six.price as saleprice FROM (SELECT s.*, i.item_code, i.item_model FROM stock_details s JOIN item_master i ON s.product_id = i.item_id WHERE s.warehouse_id = '' $itemcondition GROUP BY s.product_id) AS zero LEFT JOIN (SELECT COALESCE(SUM(quantity), 0) AS in_qty, product_id FROM stock_details WHERE stock_type = 'IN' GROUP BY product_id) AS one ON zero.product_id = one.product_id LEFT JOIN (SELECT COALESCE(SUM(quantity), 0) AS out_qty, product_id FROM stock_details WHERE stock_type = 'OUT' GROUP BY product_id) AS two ON zero.product_id = two.product_id LEFT JOIN (SELECT COALESCE(SUM(allocation), 0) AS allocation, s.product_id FROM stock_details s JOIN item_master i ON s.product_id = i.item_id WHERE s.stock_type = 'IN' AND s.status = '0' GROUP BY s.product_id) AS four ON zero.product_id = four.product_id LEFT JOIN (SELECT product_id, price FROM stock_details WHERE stock_type = 'IN' ORDER BY stock_date DESC LIMIT 1) AS five ON zero.product_id = five.product_id LEFT JOIN (SELECT product_id, price FROM stock_details WHERE stock_type = 'OUT' ORDER BY stock_date DESC LIMIT 1) AS six ON zero.product_id = six.product_id;");
// //    echo $this->db->last_query();
// //    exit;
// 	return $query->result();
//     }

 function get_stock_inventory_report()
    {
    	
		$warehouse_id = $this->input->post("warehouse_id");
		$model_code = $this->input->post("product_id");
		$size = $this->input->post("size");

		$itemcondition = '';
		if ($model_code != '')
			$itemcondition = "and i.item_id='$model_code'";

		$query = $this->db->query("select zero.*, (coalesce(one.in_qty,0)-coalesce(two.out_qty,0)) as stock, four.allocation from (select s.*, i.item_code,i.item_name from stock_details s, item_master i where s.product_id=i.item_id and warehouse_id='$warehouse_id' $itemcondition group by product_id)as zero left join (select coalesce(sum(quantity),0)as in_qty,model_code,product_id from stock_details where stock_type='IN' group by product_id)as one on(zero.product_id=one.product_id) left join(select coalesce(sum(quantity),0)as out_qty, item_desc,sd.product_id from stock_details sd where stock_type='OUT' group by sd.product_id)as two on(zero.product_id=two.product_id) left join(select coalesce(sum(allocation),0)as allocation,s.product_id, model_code, item_code, item_name from stock_details s, item_master i where s.product_id=i.item_id and stock_type='IN' and status='0' group by i.item_id)as four on(zero.product_id=four.product_id)");
		//echo $this->db->last_query();exit;
		return $query->result();
    }


     //Stock Allocation
    function get_all_stock_allocations(){
        $this->db->select();
        $this->db->from('stock_allocation_master sam');
        $this->db->join('pi_master pi','sam.pi_master_id=pi.pi_id','left');
        $this->db->order_by('allocation_code','DESC');
        $res = $this->db->get()->result();

        return $res;
    }

    function get_stock_allocation_by_id($allocation_id){
        $this->db->select();
        $this->db->from('stock_allocation_master sam');
        $this->db->join('pi_master pi','sam.pi_master_id=pi.pi_id','left');
        $this->db->where('allocation_id',$allocation_id);
        $res = $this->db->get()->row_array();

        return $res;
    }

    function get_stock_allocation_details_by_id($allocation_id){
        
        $this->db->select();
		$this->db->from('stock_allocation_details sad');
        $this->db->join('stock_allocation_master sam','sad.allocation_master_id=sam.allocation_id');
        $this->db->join('pi_details pd','sad.pi_detail_id=pd.pi_detail_id','left');
		$this->db->join('estimation_details ed','pd.quotation_detail_id=ed.detail_id','left');
		$this->db->join('item_master im','ed.item_id=im.item_id','left');
        $this->db->join('brand_master bm','im.item_brand=bm.brand_id','left');
		$this->db->join('unit_master um','ed.unit_id=um.unit_id','left');
		$this->db->where('pd.detail_status >=',0);
		$this->db->where('sad.allocation_master_id',$allocation_id);
		$res = $this->db->get()->result();

		return $res;
    }

    function update_stock_allocation_data(){
        for($i=0 ; $i <= $_POST['row_count'] ; $i++){
            $allocation_detail_id = $_POST['allocation_detail_id'][$i];
            $new_allocation_quantity = $_POST['quantity'][$i];

            $this->db->select(); 
            $this->db->from('stock_details');
            $this->db->where('allocation_id', $allocation_detail_id);
            $query = $this->db->get();
            $rows = $query->result_array();
            $previous_allocation_quantity = count($rows);
            if($previous_allocation_quantity >  $new_allocation_quantity){
                $keep_ids = array_column(array_slice($rows, 0, $new_allocation_quantity), 'stock_id'); // IDs to keep as is
                $update_ids = array_column(array_slice($rows, $new_allocation_quantity), 'stock_id');  // IDs to update to alloc_id = 0     

                if (!empty($update_ids)) {
                    $this->db->where_in('stock_id', $update_ids);
                    $res = $this->db->update('stock_details', ['status'=>0,'allocation_id' => 0]);
                }
            }
            else if($previous_allocation_quantity <  $new_allocation_quantity){
                $added_quantity = $new_allocation_quantity - $previous_allocation_quantity;
                $this->db->select('*');
				$this->db->from('stock_details sd');
				$this->db->where('sd.product_id',$_POST['item_id'][$i]);
				$this->db->where('sd.status',0);
				$this->db->order_by('stock_date');
				$this->db->limit($added_quantity);
				$res = $this->db->get()->result_array();
                if(empty($res)){
                    	$allocated_quantity = 0;
				}
				else{
					$allocated_quantity = count($res);
                    foreach($res as $row){
							$data=array(
								'status' => 1,
								'allocation_id' => $allocation_detail_id,
							);
							$this->db->where('stock_id',$row['stock_id']);
							$this->db->update('stock_details',$data);
							
						}
				}
                $new_allocation_quantity = $previous_allocation_quantity + $allocated_quantity;
            }

            //update stock allocation detail table

            $this->db->where('allocation_detail_id', $allocation_detail_id);
            $res = $this->db->update('stock_allocation_details', ['allocated_quantity' => $new_allocation_quantity]);
        }
        return $res;
    }

    public function get_allocated_stock_details_by_id($allocation_detail_id){
        $this->db->select('serial_number,project');
        $this->db->from('stock_details');
        $this->db->where('status',1);
        $this->db->where('allocation_id',$allocation_detail_id);
        $res = $this->db->get()->result_array();

        return $res;
    }

    public function update_allocation_details_data(){
        $allocation_id   = $this->input->post('allocation_detail_id');
        $scanned_serials = $this->input->post('scanned_serial');   
        $allocated_qty = 0;
        $this->db->set('status',0);
        $this->db->set('allocation_id',0);
        $this->db->where('status',1);
        $this->db->where('allocation_id',$allocation_id);
        $res = $this->db->update('stock_details');

        foreach ($scanned_serials as $scan) {       
            if($scan != ''){
                $this->db->set('status',1);
                $this->db->set('allocation_id',$allocation_id);
                $this->db->where('serial_number',$scan);
                $res = $this->db->update('stock_details');
                $allocated_qty++;
            }
            
        }

        
        $res = $this->db->set('allocated_quantity',$allocated_qty)->where('allocation_detail_id',$allocation_id)->update('stock_allocation_details');

        return $res;
   
    }

    public function get_stock_item_status_by_serial_number($serial_no){
       
        $this->db->select('status');
        //$this->db->where('serial_no',$serial_no);
        $this->db->where('stock_id',$serial_no);
        $res = $this->db->get('stock_details')->row_array();
        
        return $res['status'];
    }

    public function get_item_detail_by_serial_number($serial_no){
       
        $this->db->select('item.item_model,item.item_description,item.item_id,im.invoice_id,im.invoice_code,sd.status,sd.inv_type');
        $this->db->from('stock_details sd');
        $this->db->join('item_master item','sd.product_id = item.item_id','left');
        $this->db->join('dn_details dd','sd.dc_id = dd.dn_detail_id','left');
        $this->db->join('invoice_details id','dd.invoice_detail_id = id.invoice_detail_id','left');
        $this->db->join('invoice_master im','id.invoice_master_id = im.invoice_id','left');
        $this->db->where('stock_id',$serial_no);
        $res = $this->db->get()->row_array();
        
        return $res;
    }

    function get_stock_code_list()
{
    $query = $this->db->query("
        SELECT 
            s.product_id,
            SUM(s.quantity) AS qty,
            i.item_id,
            i.item_code,
            i.item_name
        FROM stock_details s
        JOIN item_master i ON s.product_id = i.item_id
        GROUP BY s.product_id, i.item_code, i.item_name
    ");

    return $query->result();
}
   public function get_stock_monthly_summary($warehouse_id, $product_id, $from_date, $to_date, $branch_id = '')
{

    $whereProduct = "";

    if (!empty($product_id)) {
        $whereProduct = " AND sd.product_id = '$product_id' ";
    }


    $whereBranch = "";

    if (!empty($branch_id)) {

        $whereBranch = "
        AND (
            sd.branch_id = '$branch_id'
            OR pg.branch_id = '$branch_id'
            OR im.branch_id = '$branch_id'
        )";

    }



    /* ================= OPENING STOCK ================= */

    $opening = $this->db->query("

        SELECT

        COALESCE(SUM(
            CASE 
                WHEN sd.stock_type='IN' THEN sd.quantity
                WHEN sd.stock_type='OUT' THEN -sd.quantity
                ELSE 0
            END
        ),0) AS opening_qty,


        COALESCE(SUM(
            CASE 
                WHEN sd.stock_type='IN' THEN sd.quantity * COALESCE(sd.price,0)
                WHEN sd.stock_type='OUT' THEN -(sd.quantity * COALESCE(sd.price,0))
                ELSE 0
            END
        ),0) AS opening_value


        FROM stock_details sd


        LEFT JOIN purchase_grn_master pg
        ON pg.grn_id = sd.grn_id


        LEFT JOIN invoice_master im
        ON im.invoice_id = sd.invoice_id


        WHERE sd.warehouse_id = '$warehouse_id'

        $whereProduct

        $whereBranch

        AND sd.stock_date < '$from_date'


    ")->row();



    /* ================= MONTHLY STOCK ================= */


    $query = $this->db->query("

        SELECT


        DATE_FORMAT(sd.stock_date,'%Y-%m') AS month_key,

        MONTH(sd.stock_date) AS month,

        YEAR(sd.stock_date) AS year,

        MONTHNAME(sd.stock_date) AS month_name,


        SUM(
            CASE 
                WHEN sd.stock_type='IN' 
                THEN sd.quantity 
                ELSE 0 
            END
        ) AS in_qty,


        SUM(
            CASE 
                WHEN sd.stock_type='IN'
                THEN sd.quantity * COALESCE(sd.price,0)
                ELSE 0
            END
        ) AS in_value,


        SUM(
            CASE 
                WHEN sd.stock_type='OUT'
                THEN sd.quantity
                ELSE 0
            END
        ) AS out_qty,


        SUM(
            CASE 
                WHEN sd.stock_type='OUT'
                THEN sd.stock_value
                ELSE 0
            END
        ) AS out_value,

        SUM(
    CASE 
        WHEN sd.stock_type='RESERVE'
        AND sd.status = 1
        THEN sd.reserved_quantity
        ELSE 0
    END
) AS reserve_qty



        FROM stock_details sd


        LEFT JOIN purchase_grn_master pg
        ON pg.grn_id = sd.grn_id


        LEFT JOIN invoice_master im
        ON im.invoice_id = sd.invoice_id



        WHERE sd.warehouse_id = '$warehouse_id'


        $whereProduct


        $whereBranch


        AND sd.stock_date BETWEEN '$from_date' AND '$to_date'


        GROUP BY DATE_FORMAT(sd.stock_date,'%Y-%m')


        ORDER BY month_key


    ");



    $records = [];


    $opening_qty   = $opening->opening_qty;
    $opening_value = $opening->opening_value;



    foreach($query->result() as $row)
    {


        $row->opening_qty = $opening_qty;

        $row->opening_value = $opening_value;



        $row->closing_qty =
            $opening_qty 
            + $row->in_qty 
            - $row->out_qty;



        $row->closing_value =
            $opening_value
            + $row->in_value
            - $row->out_value;


            $row->available_qty = 
    $row->closing_qty - $row->reserve_qty;


        $opening_qty = $row->closing_qty;

        $opening_value = $row->closing_value;



        $records[] = $row;

    }


    return $records;

}

public function get_stock_monthly_details($warehouse_id, $product_id, $month, $year, $branch_id = '')
{

    $this->db->select('

        sd.stock_date,
        sd.stock_type,

        sd.grn_id,
        sd.invoice_id,

        pg.grn_code,

        im.invoice_code,
        im.invoice_type,

        i.item_code,
        i.item_name,


        SUM(
            CASE 
                WHEN sd.stock_type="IN"
                THEN sd.quantity
                ELSE 0
            END
        ) AS in_qty,


        SUM(
            CASE 
                WHEN sd.stock_type="IN"
                THEN (sd.quantity * COALESCE(sd.price,0))
                ELSE 0
            END
        ) AS in_value,


        SUM(
            CASE 
                WHEN sd.stock_type="OUT"
                THEN sd.quantity
                ELSE 0
            END
        ) AS out_qty,


        SUM(
            CASE 
                WHEN sd.stock_type="OUT"
                THEN sd.stock_value
                ELSE 0
            END
        ) AS out_value,


        SUM(
            CASE 
                WHEN sd.stock_type="RESERVE"
                AND sd.status = 1
                THEN sd.reserved_quantity
                ELSE 0
            END
        ) AS reserve_qty


    ', FALSE);



    $this->db->from('stock_details sd');


    // GRN Details
    $this->db->join(
        'purchase_grn_master pg',
        'pg.grn_id = sd.grn_id',
        'left'
    );


    // Invoice Details
    $this->db->join(
        'invoice_master im',
        'im.invoice_id = sd.invoice_id',
        'left'
    );


    // Item Details
    $this->db->join(
        'item_master i',
        'i.item_id = sd.product_id',
        'left'
    );


    // Warehouse Filter
    $this->db->where(
        'sd.warehouse_id',
        $warehouse_id
    );


    // Month Filter
    $this->db->where(
        'MONTH(sd.stock_date)',
        $month
    );


    // Year Filter
    $this->db->where(
        'YEAR(sd.stock_date)',
        $year
    );


    // Product Filter
    if($product_id != 0)
    {
        $this->db->where(
            'sd.product_id',
            $product_id
        );
    }


    // Branch Filter
    if(!empty($branch_id))
{
    $this->db->where(
        "(sd.branch_id = ".$this->db->escape($branch_id)." 
        OR im.branch_id = ".$this->db->escape($branch_id)."
        OR pg.branch_id = ".$this->db->escape($branch_id).")",
        NULL,
        FALSE
    );
}



    $this->db->group_by([
        'sd.stock_date',
        'sd.stock_type',
        'sd.grn_id',
        'sd.invoice_id',
        'sd.product_id',
        'sd.status'
    ]);


    $this->db->order_by(
        'sd.stock_date',
        'ASC'
    );


    return $this->db->get()->result();

}
public function get_latest_stock($limit = 10)
	{
		$this->db->select('s.stock_id, i.item_code, i.item_description, w.warehouse_name, s.quantity, s.price, s.stock_value, s.expirydate');
		$this->db->from('stock_details s');
		$this->db->join('item_master i', 'i.item_id = s.product_id', 'left');
		$this->db->join('warehouse_master w', 'w.warehouse_id = s.warehouse_id', 'left');
		$this->db->order_by('s.stock_date', 'DESC');
		$this->db->limit($limit);
		$query = $this->db->get();
		return $query->result_array();
	}
    public function get_min_stock_with_available()
    {
        $sql = "
        SELECT 
            m.item_id,
            m.item_code,
            m.item_description,
            m.item_model,  
            min_stock.min_stock_qty,
            IFNULL(SUM(s.quantity),0) AS total_stock,
            IFNULL(SUM(s.quantity),0) - IFNULL(SUM(sa.allocated_quantity),0) AS available_qty
        FROM min_stock_qty min_stock
        LEFT JOIN item_master m ON min_stock.item_id = m.item_id
        LEFT JOIN stock_details s ON s.product_id = m.item_id AND s.status=1
        LEFT JOIN stock_allocation_details sa 
            ON sa.request_detail_id = s.stock_id AND sa.allocation_detail_status=1
        GROUP BY m.item_id
        HAVING available_qty <= min_stock_qty
        ORDER BY available_qty ASC";
        return $this->db->query($sql)->result();
    } 

       public function get_item_stock_report_list($warehouse_id, $product_id)
{
    $warehousecondition = '';
    $itemcondition = '';

    if ($warehouse_id != '') {
        $warehousecondition = " AND s.warehouse_id = " . $this->db->escape($warehouse_id);
    }

    if ($product_id != '') {
        $itemcondition = " AND s.product_id = " . $this->db->escape($product_id);
    }

    $query = $this->db->query("
        SELECT 
            s.stock_id,
            s.warehouse_id,
            s.stock_type,
            s.grn_id,
            s.trans_id,
            s.stock_date,
            s.product_id,
            s.item_desc,
            s.unit_id,
            SUM(s.quantity) AS quantity,
            s.packing,
            s.price,
            SUM(s.stock_value) AS stock_value,
            s.storage_location,
            s.invoice_id,
            s.dc_id,
            s.request_id,
            s.bill_no,
            s.order_ref_no,
            s.model_code,
            s.barcode,
            s.inv_type,
            s.serial_number,
            s.project,
            s.branch_id,

            /* Item */
            MAX(i.item_code) AS product_code,
            MAX(i.item_name) AS product_name,

            /* Invoice */
            MAX(im.invoice_code) AS invoice_code,
            MAX(im.invoice_date) AS invoice_date,

            /* Customer */
            MAX(c.customer_id) AS customer_id,
            MAX(c.customer_code) AS cust_code,
            MAX(c.customer_name) AS cust_name,

            /* GRN */
            MAX(g.grn_code) AS grn_code,
            MAX(g.grn_date) AS grn_date,
            MAX(g.supplier_id) AS supplier_id,

            /* Supplier */
            MAX(sm.supplier_code) AS supplier_code,
            MAX(sm.supplier_name) AS supplier_name

        FROM stock_details s

        /* Item */
        LEFT JOIN item_master i
            ON s.product_id = i.item_id

        /* Invoice */
        LEFT JOIN invoice_master im
            ON s.invoice_id = im.invoice_id

        /* Customer */
        LEFT JOIN customer_master c
            ON im.invoice_customer = c.customer_id

        /* GRN */
        LEFT JOIN purchase_grn_master g
            ON s.grn_id = g.grn_id

        /* Supplier */
        LEFT JOIN supplier_master sm
            ON g.supplier_id = sm.supplier_id

        WHERE 1=1

            $warehousecondition
            $itemcondition

            /* Only actual stock movements */
            AND s.stock_type IN ('IN', 'OUT')

            /* Include both existing statuses */
            AND s.status IN ('0', '1')

        GROUP BY
            s.stock_date,
            s.stock_type,
            s.product_id,
            s.grn_id,
            s.invoice_id,
            s.dc_id,
            s.trans_id,
            s.bill_no,
            s.order_ref_no,
            s.storage_location,
            s.price

        ORDER BY
            s.stock_date DESC,
            MIN(s.stock_id) DESC
    ");

    return $query->result();
}

}