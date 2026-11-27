<style>
	  .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: black !important;
        background-color: white !important;
        border: 1px solid #ccc !important;
        padding: 2px 5px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        min-height: auto !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 3px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 100px !important;
        padding: 3px 0 !important;
    }

    .action-dropdown .dropdown-menu li a {
        color: black !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        display: block;
        white-space: nowrap;
    }

    .action-dropdown .dropdown-menu li a i {
        color: black !important;
        width: 16px !important;
        margin-right: 3px !important;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }
</style>
<div class="x_panel amc-quotation-list">

    <div class="x_content">

		<div class="dt-responsive table-responsive">
			<table id="datatable" class="table table-striped" data-toggle="data-table">
                <thead>
                    <tr>
						<th>Sr.no</th>
						<th>Quotation Code</th>
						
						<th>Customer & Customer Ref</th>
						
						<th>Grand total</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php $i=1; foreach($records as $row) :?>
						<tr>
							<td><?php echo $i;$i++;?></td>
							<td><?php echo $row->quotation_code;?>
							<br>
							<?php echo date('d-M-Y',strtotime($row->quotation_date));?>
							</td>
							
							<td>
								<a title="View customer details" target='blank' href="<?php echo base_url().'index.php/Company/edit_customer/'.$row->customer_id;?>" >
								<?php echo $row->customer_name;?>
								</a>
								<br>
								<?php echo $row->client_ref;?>
							</td>
							
							<td>
								<?php echo $row->grand_total;?>
							</td>

							<td class="action-column">
								<div class="dropdown action-dropdown">
									<button class="btn btn-default btn-xs dropdown-toggle" type="button"
											data-toggle="dropdown">
										Actions <span class="caret"></span>
									</button>

									<ul class="dropdown-menu dropdown-menu-right">

										<li>
											<a href="<?php echo base_url().'index.php/AMC/edit_direct_quotation/'.$row->quote_id.'/'.$row->revision.'/1';?>"
												title="Edit Quotation">
												<i class="fa fa-pencil"></i> Edit
											</a>
										</li>
										<li>
											<a href="<?php echo base_url().'index.php/AMC/add_direct_quotation/'.$row->quote_id;?>"
											title="Duplicate Quotation">
												<i class="fa fa-copy"></i> Duplicate
											</a>
										</li>

										<li>
											<a href="javascript:void(0);"
											onclick="confirmcancel(<?= $row->quote_id ?>, <?= $row->enq_master_id ?>)"
											title="Delete Quotation">
												<i class="fa fa-trash"></i> Delete
											</a>
										</li>

										<li>
											<a target="_blank"
											href="<?php echo base_url().'index.php/AMC/print_quotation/'.$row->quote_id.'/'.$row->revision.'/'.$row->enq_type.'/1/1';?>"
											title="Print Quotation">
												<i class="fa fa-print"></i> Print
											</a>
										</li>

									</ul>
								</div>
							</td>

							<?php /*
							<td class="text-nowrap">

								<!-- EDIT -->
								<a href="<?php echo base_url().'index.php/AMC/edit_direct_quotation/'.$row->quote_id.'/'.$row->revision.'/1';?>"
								title="Edit Quotation"
								class="btn btn-sm btn-primary">
									<i class="fa fa-edit"></i>
								</a>

									<!-- DELETE -->
								<a href="javascript:void(0);"
									onclick="confirmcancel(<?= $row->quote_id ?>, <?= $row->enq_master_id ?>)"
									title="Delete Quotation"
									class="btn btn-sm btn-danger">
										<i class="fa fa-trash"></i>
								</a>

								<!-- PRINT -->
								<a target="_blank"
								href="<?php echo base_url().'index.php/AMC/print_quotation/'.$row->quote_id.'/'.$row->revision.'/'.$row->enq_type.'/1/1';?>"
								title="Print Quotation"
								class="btn btn-sm btn-info">
									<i class="fa fa-print"></i>
								</a>

							</td> */ ?>

						</tr>
					<?php endforeach; ?>
				</tbody>

			</table>
        </div>
    </div>
</div>
        
        
        
<script>

function confirmcancel(id,enq_master_id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/Ajax/delete_amc_quotation",
     		type: "POST",
     		data: { quoteID:id, enq_master_id:enq_master_id} ,
     		success: function(msg) {
     			if(msg==1) 
     			{     	
			         alert("Record deleted"); 				
					 window.location.href=window.location.pathname;     		                    		  
			}
		        else {
			      	alert("Can't Delete record. Data already exist!!!");
		       }
		    },
		});
      		return true;
      	}
        else
        	return false;
	    	
}
</script>
