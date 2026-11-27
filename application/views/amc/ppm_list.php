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
<div class="x_panel">
  	<div class="x_content">

		<div class="dt-responsive table-responsive">
			<!-- <table id="datatable" class="table table-striped" data-toggle="data-table"> -->
			<table id="datatable" class="ppm_datatable table table-striped" data-toggle="data-table">
				<thead>
					<tr>
						<th>Sr.no</th>
						<th>PPM Code</th>
						<th>Project</th>
						<th>Date</th>
						<th>Remarks</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php $i=1; foreach($records as $row) :?>
					<tr>
						<td><?php echo $i;$i++;?></td>
						<td>
							<a href="<?php echo base_url().'index.php/AMC/edit_ppm/'.$row->ppm_id.'/ppm_list'; ?>">
								<?php echo $row->ppm_code; ?>
							</a>
						</td>
						<td>
							<?php echo $row->project_name?>
						</td>
						<td>
							<?php echo $row->ppm_date;?>
						</td>
						<td>
							<?php echo $row->remarks;?>	
						</td>
						<td class="action-column">
							<div class="dropdown action-dropdown">
								<button class="btn btn-default btn-xs dropdown-toggle" type="button"
										data-toggle="dropdown">
									Actions <span class="caret"></span>
								</button>

								<ul class="dropdown-menu dropdown-menu-right">

									<li>
										<a href="<?php echo base_url().'index.php/AMC/edit_ppm/'.$row->ppm_id.'/ppm_list'; ?>" title="Edit">
											<i class="fa fa-pencil"></i> Edit
										</a>
									</li>

									<li>
										<a href="javascript:confirmcancel(<?php echo $row->ppm_id;?>)" title="Delete">
											<i class="fa fa-trash"></i> Delete
										</a>
									</li>

								</ul>
							</div>
						</td>

							<?php /*
							<td>
								<!-- Edit Icon -->
								<a href="<?php echo base_url().'index.php/AMC/edit_ppm/'.$row->ppm_id.'/ppm_list'; ?>" title="Edit">
									<i class="fa fa-edit" style="color: #007bff;"></i>
								</a>

								<!-- Delete Icon -->
								<a href="javascript:confirmcancel(<?php echo $row->ppm_id;?>)" title="Delete" style="margin-left: 10px;">
									<i class="fa fa-trash" style="color: red;"></i>
								</a>
							</td> */ ?>

							
						</tr>
					<?php endforeach; ?>
					</tbody>

				</table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
					</div>
        <!-- Static Table End -->

		        
<script>

function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/AMC/delete_ppm",
     		type: "POST",
     		data: {id:id} ,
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

$('.ppm_datatable').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[0, 'asc']],
        columnDefs: [
            {
                targets: -1,
                orderable: false,
                searchable: false
            }
        ]
    });
</script>
        
