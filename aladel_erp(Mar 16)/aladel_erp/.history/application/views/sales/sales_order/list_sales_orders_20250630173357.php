<?php 
	$page_name=$this->uri->segment(1).'/'.$this->uri->segment(2);
	$user = $this->session->userdata('user_id');
?>
<style>
  body {
        font-family: "Franklin Gothic Book", "Franklin Gothic Medium", Arial, sans-serif;
        font-size:13px;
    }
</style>
<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
      <div class="x_content">
        <ul class="nav nav-tabs bar_tabs" id="myTab" role="tablist">
          <li class="nav-item">
                        <a class="nav-link active" id="active-tab" data-toggle="tab" href="#active" role="tab" aria-controls="active" aria-selected="true">Active</a>
          </li>
          <li class="nav-item">
                        <a class="nav-link" id="cancel-tab" data-toggle="tab" href="#cancel" role="tab" aria-controls="cancel" aria-selected="false">Cancel</a>
          </li>
        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="active" role="tabpanel" aria-labelledby="active-tab">
            <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                    <th>#</th>
                    <th>Order Code</th>
                    <th>Status</th>
                    <th>Quotation Code</th>
                    <th>Customer</th>
                    <th>Grand Total</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1;foreach($active_sales_orders as $sales_order){ ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>
                        <td>
                          <?php echo $sales_order['pi_code']; ?><br><?php echo date('d-M-Y',strtotime($sales_order['pi_date'])); ?>
                        </td>
                        <td><?php echo $sales_order['status']>=0?'Active':'Cancelled'; ?></td>
                        <td><?php echo $sales_order['quotation_code'].'-Rev'.$sales_order['quotation_revision']; ?></td>
                        
                        <td><?php echo $sales_order['customer_name']; ?></td>
                        <?php $grand_total = $sales_order['total_before_vat']+($sales_order['total_before_vat']*($sales_order['vat_percent']/100)); ?>
                        <td><?php echo number_format($grand_total,2,'.',''); ?></td>
                      <td>
                          <?php  if(has_access($user,$page_name,'E') && $sales_order['status']==0){ ?>
                            <a target='_blank' href='<?php echo base_url().'index.php/Sales/edit_sales_order/'.$sales_order['pi_id']; ?>' title='Edit'><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                          <?php  if(has_view_access($user,$page_name)){ ?>
                            <a target='_blank' href='<?php echo base_url().'index.php/Sales/print_sales_order/'.$sales_order['pi_id']; ?>' title='Print'><span class="glyphicon glyphicon-print" aria-hidden="true"></span></a>
                          <?php } ?>
                        
                        </td>
                    </tr>
                  <?php $i++;} ?>
                </tbody>
            </table>
          </div>
          <div class="tab-pane fade" id="cancel" role="tabpanel" aria-labelledby="cancel-tab">
             <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                    <th>#</th>
                    <th>Order Code</th>
                    <th>Status</th>
                    <th>Quotation Code</th>
                    <th>Customer</th>
                    <th>Grand Total</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1;foreach($cancelled_sales_orders as $sales_order){ ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>
                        <td>
                          <?php echo $sales_order['pi_code']; ?><br><?php echo date('d-M-Y',strtotime($sales_order['pi_date'])); ?>
                        </td>
                        <td><?php echo $sales_order['status']>=0?'Active':'Cancelled'; ?></td>
                        <td><?php echo $sales_order['quotation_code'].'-Rev'.$sales_order['quotation_revision']; ?></td>
                        
                        <td><?php echo $sales_order['customer_name']; ?></td>
                        <?php $grand_total = $sales_order['total_before_vat']+($sales_order['total_before_vat']*($sales_order['vat_percent']/100)); ?>
                        <td><?php echo number_format($grand_total,2,'.',''); ?></td>
                      <td>
                          <?php  if(has_access($user,$page_name,'E') && $sales_order['status']==0){ ?>
                            <a target='_blank' href='<?php echo base_url().'index.php/Sales/edit_sales_order/'.$sales_order['pi_id']; ?>' title='Edit'><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                          <?php  if(has_view_access($user,$page_name)){ ?>
                            <a target='_blank' href='<?php echo base_url().'index.php/Sales/print_sales_order/'.$sales_order['pi_id']; ?>' title='Print'><span class="glyphicon glyphicon-print" aria-hidden="true"></span></a>
                          <?php } ?>
                        
                        </td>
                    </tr>
                  <?php $i++;} ?>
                </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function delete_estimation(estimation_id,enquiry_id){
    $.ajax({
                url: '<?= base_url("index.php/Sales/delete_estimation_by_id") ?>', 
                type: 'POST',
                data: { estimation_id: estimation_id,enquiry_id:enquiry_id },
                success: function(response) {
                  console.log(response);
                  
                    if(response){
                      alert("Record deleted!");
                      window.location.href=window.location.pathname;  	
                    }
                    else
                      alert("Something went wrong!");
                    
                }
          });
  }
</script>