<div class="card-body">
	<div class="dt-responsive table-responsive">
		<table id="datatable" class="table table-striped" data-toggle="data-table">
			<thead>
				<tr>
					<th>Sr.No</th>
					<th>Country Name</th>
					<th>Currency</th>
					<th>Rate</th>
					<th>Action</th>
				</tr>
			</thead>

			<tbody>
				<?php $i=1; foreach($records as $row) :?>
					<tr>
						<td><?php echo $i; $i++;?></td>
						<td><?php echo $row->country; ?></td>
						<td><?php echo $row->currency_name; ?></td>	
						<td><?php echo $row->conversion_rate; ?></td>										
						<td>
							<?php if (!empty($can_edit)): ?><a href="<?php echo base_url().'index.php/setup/edit_currency/'.$row->currency_id;?>" title="Edit"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a><?php endif; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<?php if (!empty($can_delete)): ?><a href="javascript:confirmcancel(<?php echo $row->currency_id;?>)" title="Delete" class='delete' id='delete'><span class="glyphicon glyphicon-trash"></span></a><?php endif; ?>
						</td>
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

     
<script>
function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/Ajax/delete_record",
     		type: "POST",
     		data: {table_name:'currency_master', where_key:'currency_id', where_val:id} ,
     		success: function(msg) {
     			if(msg==1) 
     			{     	
			         alert("Record deleted"); 				
        			 window.location.href="<?php echo $_SERVER['PHP_SELF']?>";   		                    		  
			}
		        else {
			      	alert("Can't Delete record. Data already exist!!!");
		       }
		    },
		    error: function (error) {
			   alert("Can't Delete record. Data already exist!!!");
			}
		});
      		return true;
      	}
        else
        	return false;
	    	
}
</script>
