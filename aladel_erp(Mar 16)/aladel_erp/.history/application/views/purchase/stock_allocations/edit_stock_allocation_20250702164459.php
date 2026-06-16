<form action='<?php echo base_url().'index.php/'; ?>Stock/update_stock_allocation_data' method='post' >
        
            <div class="x_content">
                <ul class="stats-overview">
                    <li>
                        <span class="name"> Allocation Code </span>
                        <span class="value text-success"> <?php echo $stock_allocation['allocation_code']; ?> </span>
                    </li>
                    <li>
                        <span class="name"> Allocation date </span>
                        <span class="value text-success"> <?php echo date('d-m-Y',strtotime($stock_allocation['allocation_date'])); ?>   </span>
                    </li>
                    <li>
                        <span class="name"> Sales Order </span>
                        <span class="value text-success"> <?php echo $stock_allocation['pi_code']; ?>  </span>
                    </li>
                </ul>
                <input type='hidden' name='allocation_id' value='<?php echo $stock_allocation['allocation_id']; ?>' />
            </div>

            <div class="clearfix"></div>
            
            <div class="x_content">
                    <table class="table-striped table-bordered" style="width:100%;font-size:10px">
                                <thead>
                                    <tr style='height:50px'>
                                        <td style='width:5%'>Sl No</td>
                                        <td style='width:15%'>Brand</td>
                                        <td style='width:15%'>Model</td>
                                        <td style='width:30%'>Description</td>
                                        <td style='width:15%'>Qty</td>
                                        <td style='width:15%'></td>
                                    </tr>
                                </thead>
                                <tbody id='mytbody'>
                                <?php $i=0;
                                foreach($allocation_details as $detail){ ?>
                                    <?php $max_allocation=$detail->allocated_quantity+$detail->current_stock;if($detail->pi_quantity<$max_allocation) $max_allocation = $detail->pi_quantity; ?>
                                    <tr id='<?php echo 'addr'.$i; ?>'>
                                        <td class='serial-number' style='text-align:center'><?php echo $i+1; ?><input type='hidden' name='allocation_detail_id[]' id='<?php echo 'allocation_detail_id'.$i; ?>' value='<?php echo $detail->allocation_detail_id ; ?>' /></td>
                                        <td class='serial-number' style='text-align:center'><?php echo $detail->brand_name; ?> </td>
                                        <td class='serial-number' style='text-align:center'><?php echo $detail->item_model; ?> </td>
                                        <td class='serial-number' style='text-align:center'><?php echo $detail->item_description; ?> </td>
                                        <td><input type='number' max='<?php echo $max_allocation; ?>' class='form-control quantity' name='quantity[]' id='<?php echo 'quantity'.$i; ?>' value='<?php echo $detail->allocated_quantity; ?>' oninput='calculate_row_values(<?php echo $i; ?>)'  /></td>
                                        <td><a href='javascript:delete_row(<?php echo $i; ?>)' title='delete row' class='btn'><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a></td>
                                    </tr>
                                <?php $i++; }?>     
                                               
                                </tbody>
                    </table>     
                    <input type='hidden' name='row_count' id='row_count' value=<?php echo $i; ?> />
                    <input type='hidden' name='deleted_detail_ids' id='deleted_detail_ids' value='' />
                    <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                <div class="clearfix"></div>
                        <div class="item form-group">  
                            <div class="col-md-6"> 
                            
                            </div>         
                            <div class="col-md-6">
                            <button type="submit" class="btn btn-success btn-primary">Save Changes</button>
                            </div>
                        </div>
            </div>

            <div class="clearfix"></div>
            </div>
        </form>

<script>
    
    function delete_row(row){
        var dlt = confirm("Are you sure to delete this record?");
		if(dlt){
			var pi_detail_id = $('#pi_detail_id_'+row).val();
			var deleted = $('#deleted_detail_ids').val();
			if(deleted == ''){
				deleted = pi_detail_id;
			}
			else{
				deleted = deleted +','+pi_detail_id;
			}
			$('#deleted_detail_ids').val(deleted);
			
            var row_count = $('#row_count').val();
            row_count--;
            $('#row_count').val(row_count);
			$('#addr'+row).remove();
            calculate_total_quantity();
            updateSerialNumbers();
		}
        
    }

    function updateSerialNumbers() {
        const rows = document.querySelectorAll("#mytbody tr");
        rows.forEach((row, index) => {
            
            if(row.querySelector(".serial-number")){
                row.querySelector(".serial-number").textContent = index + 1;
            }
        });
    }

    
</script>