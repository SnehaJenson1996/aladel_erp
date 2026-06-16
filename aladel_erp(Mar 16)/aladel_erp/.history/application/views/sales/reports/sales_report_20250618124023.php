<?php 
	$user = $this->session->userdata('user_id');
?>
   <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Sales/sales_report" autocomplete="off" enctype="multipart/form-data">
	
          <!-- page content -->
          <div class="form-group" role="main">
          <div class="">
            <div class="page-title"></div>
            <div class="clearfix"></div>

            <div class="x_content">



              <div class="well" style="overflow: auto">
                <div class="col-md-12">
                  <label class="control-label col-md-1 col-sm-3 col-xs-3">Date From:</label>
                  <div class="col-md-2">
                    <input type="date" name ="from_date" class="form-control" value="<?php echo $from_date; ?>"/>
                  </div>
                  <label class="control-label col-md-1 col-sm-3 col-xs-3">Date To:</label>
                  <div class="col-md-2">
                    <input type="date" name ="to_date" class="form-control" value="<?php echo $to_date; ?>"/>
                  </div>
                  <!-- <label class="control-label col-md-1 col-sm-3 col-xs-3">Supplier:</label>
                  <div class="col-md-2">
                  <select name="supplier_id" id="supplier_id" class="form-control select2" tabindex="2">
                  <option value="">-select-</option>
                 
                    <?php foreach($supplier_records as $g) { ?>
                        <option <?php if($supplier_id==$g->supplier_id) echo 'selected'; ?> value="<?php echo $g->supplier_id;?>" ><?php echo $g->supplier_code.' '.$g->supplier_name; ?> </option>
                        <?php } ?>
                    </select>  
                  </div> -->
                  
               
              
                <div class="col-md-2">
                  
                  <button type="submit" class="btn btn-success">Go</button>
                  <a href="" class="btn btn-success" onclick="printRFQReport()">Print</a>
                 
                </div>
                </div>
              </div>
            </div>

            <?php if(isset($records)){ ?>            
            <div class="dt-responsive table-responsive">
              <table id="basic-btn" class="table table-striped table-bordered nowrap">
                <thead>
                  <tr>
										<th>Sl.no</th>
                    <th>Invoice Code</th>
										<th>Item model</th>
										<th>Brand</th>
										<th>Quantity</th>
										<th>Created By</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $i=1; foreach($records as $row) :?>
                    <tr>
											<td><?php echo  $i; $i++;?></td>
											<td><a target='blank' title="RFQ Details" href="<?php echo base_url().'index.php/Purchase/edit_rfq/'.$row->rfq_id.'/'.$row->rev_version;?>"><?php echo $row->rfq_code; ?></a></td>
                      <td><?php echo date('d-M-Y',strtotime($row->rfq_date)); ?></td>
											<td><?php echo $row->supplier_name; ?></td>
											<td><?php echo $row->rfq_created_by; ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
									<th>Sr. No</th>
									<th>RFQ Code</th>
									<th>RFQ Date</th>
									
									<th>Supplier</th>
									
									<th>Created By</th>
                </tfoot>
              </table>
            </div>
           <?php } ?>
            <!--  -->
              </div>
            </div>
            
          </div>
        </div>
       
      

        <!-- /page content -->
</form>
<script>
  function printRFQReport() {
    const fromDate = document.querySelector('input[name="from_date"]').value;
    const toDate = document.querySelector('input[name="to_date"]').value;
    const supplierId = document.querySelector('select[name="supplier_id"]').value;

    const baseUrl = "<?php echo base_url().'index.php/Reports/print_rfq_report'; ?>";
    const params = new URLSearchParams({
      from_date: fromDate,
      to_date: toDate,
      supplier_id: supplierId
    });

    const printUrl = `${baseUrl}?${params.toString()}`;
    window.open(printUrl, '_blank');
  }
</script>