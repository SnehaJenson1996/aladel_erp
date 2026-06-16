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
        <form method='post' action='<?php echo base_url().'index.php/'; ?>Sales/list_invoices'> 
          <div class="item form-group">
              <label class="col-form-label col-lg-1 col-md-1 col-sm-1  label-align" >Filer by: </label>
              <div class="col-md-4">
                <select class='form-control' name='status_filter' onchange='this.form.submit()'><option value='0' <?php if($status==0) echo 'selected'; ?>>Active</option><option value=-1 <?php if($status==-1) echo 'selected'; ?>>Cancelled</option></select>
              </div>           
          </div>
        </form>
        <table id="myTable" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                <th>#</th>
                <th>Invoice Code</th>
                <th>Invoice Status</th>
                <th>Sales Order Code</th>
                <th>Customer</th>
                <th>Grand Total</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1;foreach($invoices as $invoice){ ?>
              <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td>
                      <?php echo $invoice['invoice_code']; ?><br><?php echo date('d-M-Y',strtotime($invoice['invoice_date'])); ?>
                    </td>
                    <td><?php echo $invoice['invoice_status']>=0?'Active':'Cancelled'; ?></td>
                    <td><?php echo $invoice['pi_code']; ?></td>
                    
                    <td><?php echo $invoice['customer_name']; ?></td>
                    <?php $grand_total = $invoice['total_before_vat']+($invoice['total_before_vat']*($invoice['vat_percent']/100)); ?>
                    <td><?php echo number_format($grand_total,2,'.',''); ?></td>
                   <td>
                      <?php  if(has_view_access($user,$page_name)){ ?>
                        <a target='_blank' href='<?php echo base_url().'index.php/Sales/print_invoice/'.$invoice['invoice_id']; ?>' title='Print'><span class="glyphicon glyphicon-print" aria-hidden="true"></span></a>
                        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                        <a href='<?php echo base_url().'index.php/Sales/view_invoice/'.$invoice['invoice_id']; ?>' title='View'>View</a>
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

<script>
$(document).ready(function() {
    var table = $('#myTable').DataTable({
        orderCellsTop: true,
        fixedHeader: true
    });

    // Apply the column search
    $('#myTable thead tr:eq(1) th').each(function(i) {
        $('input', this).on('keyup change', function() {
            if (table.column(i).search() !== this.value) {
                table
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });
});
</script>