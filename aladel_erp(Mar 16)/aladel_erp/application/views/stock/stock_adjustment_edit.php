   <!-- page content -->
   <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Stock/update_stock_adjustment_records" autocomplete="off" enctype="multipart/form-data">
	
          <!-- page content -->
          <div class="form-group" role="main">
          <div class="">
            <div class="page-title"></div>
            <div class="clearfix"></div>
            <div class="x_content">
              <div class="well" style="overflow: auto">
                <div class="col-md-12">
                <label class="control-label col-md-2 col-sm-3 col-xs-3">Select Warehouse</label>
                  <div class="col-md-2 col-sm-9 col-xs-9">
                   <select class="form-control" name="warehouse_id" id="warehouse_id">
                       <option value="">Select warehouse</option>
                        <?php foreach($warehouse_list as $g) { ?>
                          <option selected value="<?php echo $g->warehouse_id;?>"><?php echo $g->warehouse_name; ?></option>
                        <?php } ?>
                    </select>    
                  </div>
                  <label class="control-label col-md-1 col-sm-3 col-xs-3">Stock Type</label>
                  <input type="hidden" name="stock_code" value="<?php echo $records1[0]->stock_code; ?>"/>
                  <input type="hidden" name="sno" value="<?php echo $records1[0]->sno; ?>"/>
                  <div class="col-md-2 col-sm-9 col-xs-9">
                  <select class="form-select form-control-sm" id="inward_type" name="inward_type" required>
                  <option value="<?php echo $records1[0]->stock_type ?>"><?php echo $records1[0]->stock_type ?></option>
                  <option value="Opening">Opening Stock</option>
                  <option value="IN">Stock Inward</option>
                  <option value="OUT">Stock Outward</option>
                </select>

                  </div>

                  <label class="control-label col-md-1 col-sm-3 col-xs-3">Stock Date</label>
                  <div class="col-md-2 col-sm-9 col-xs-9">
                    <input type="date" class="form-control" data-inputmask="'mask' : '99/99/9999'" name="stock_date" id="stock_date" value="<?php echo $records1[0]->stock_date; ?>">
                 
                  </div>
                <div class="col-md-12">
                 

                <label class="control-label col-md-2 col-sm-3 col-xs-3">Select Item</label>
                <div class="col-md-2 col-sm-9 col-xs-9">
                  <select class="form-control item-select2" name="item" id='item' onchange='get_item_by_id()'>
                  <option value=''>Select</option>
                  <?php foreach($active_items as $item){ ?>
                      <option <?php if($records1[0]->product_id == $item->item_id) echo 'selected';?> value='<?php echo $item->item_id ?>'><?php echo $item->item_model; ?></option>
                  <?php } ?>
                  </select>  
                  </div>
                  <label class="control-label col-md-1 col-sm-3 col-xs-3">Brand</label>
                  <div class="col-md-2 col-sm-9 col-xs-9">
                    <input type="text" name="brand" id="brand" readonly class="form-control " />
                  </div>
                  
                  <div class="col-md-3 col-sm-9 col-xs-9">
                  <textarea rows='2' cols='26' name="description" id="description" style="font-size:11px; font-weight:bold;" class="form-control" placeholder="Description">
                    <?php echo $records1[0]->item_desc;?>
                  </textarea>
                  
                  </div>

                  </div><br/><br/>
                  <div class="col-md-12">
                  <label class="control-label col-md-1 col-sm-3 col-xs-3">Remarks</label>
                  <div class="col-md-5 col-sm-9 col-xs-9">
                    <textarea class="form-control" name="remarks" id="remarks"> <?php echo $records1[0]->remark;?></textarea> 
                  </div>
                  
                </div>
               
              </div>
            </div>
            <div class="x_content">
                  
            <div class="form-group row">
              <div class="col-md-12">
                <div class="dt-responsive table-responsive">
                <table class="table table-bordered table-hover" id="tab_logic">
                    <thead>
                    <tr>
                          <th title="Item">Sr </th> 
                          <th title="Item">Bill of entry</th>      
                          <th title="Item">Order ref no</th>       
                          <th title="Item">Quantity/ Price</th>   
                          <th title="Item">Remark /Location 
                          <a id="add_row" title="Add" class="btn btn-sm bg-orange" ><span class="fa fa-plus"></span></a>
                          <a id='delete_row' title="Delete" onclick='remove_row("<?php echo $i;?>")' class="btn btn-sm bg-orange"><span class="fa fa-trash"></span></a>
                          </th>   
                    </tr>
                      </thead>		
                        
                      <tbody id="mytbbody">
                     <?php $i=5000;$j=1;foreach($records2 as $r) { ?>
                    <tr id='addr0'>
                            <td><?php echo $j; ?></td>
                            <td><input type="text" name="bill_entry[]" id="bill_entry0" tabindex='12' class="form-control form-control-sm select2Width" value="<?php echo $r->bill_no;?>"></td>
                            <td><input type="text" name="ref_no[]" id="ref_no0" tabindex='15' class="form-control form-control-sm" placeholder="Order ref no" value="<?php echo $r->order_ref_no;?>"></td>
                            <td>Quantity<br><input type="number" name="qty[]" id="qty0" tabindex='14' class="form-control form-control-sm" placeholder=""  required value="<?php echo $r->quantity;?>"><br>
                            Price <input type="number" step='0.01' name="price[]" id="price0" tabindex='14' class="form-control form-control-sm" placeholder="" value="<?php echo $r->price;?>"> </td>
                            <td><textarea name="item_remark[]" id="item_remark0" tabindex='16' class="form-control form-control-sm" placeholder="remark" ><?php echo $r->remark;?></textarea>
                            <br>Storage Location<textarea rows='5' cols='30'  name="storage_location[]" id="valve_serial_no" style="font-size:11px; font-weight:bold;" class="form-control form-control-sm" placeholder="Enter Rack shell bin details"><?php echo $r->storage_location;?></textarea></td>
                                </tr>
                                <?php  $i++; } ?> 
                    <tr id='addr1'></tr>
                      </tbody>
                </table>	
              </div>    	
              </div>    
	       </div>
                </div>  
            <br/></br/><br/>
              <div class="row col-md-12 col-sm-12">
              
              <label class="control-label col-md-1 col-sm-3 col-xs-3">Prepared By</label>
              <div class="col-md-3 col-sm-9 col-xs-9">
                <input type="text" class="form-control" name="sales_person" id="sales_person" value="<?php echo $this->session->userdata('user_name');?>" readonly>  
              </div>
            
                <div class="col-md-12">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>            
            </div>
            </div>
              </div>
            </div>
          </div>
        </div>

        <!-- /page content -->
</form>
             
<script>

$(document).ready(function () {
   
	var i=1;
	$("#add_row").click(function()
	{
	     $('#addr'+i).html("<td>"+(i+1)+"</td><td> <input type='text' name='bill_entry[]' id='bill_entry"+i+"' class='form-control form-control-sm select2Width' placeholder='Enter Bill of entry'></td><td><input type='text' name='ref_no[]' id='ref_no"+i+"' tabindex='15' class='form-control form-control-sm' placeholder='Order ref no' ></td><td>Quantity<br><input type='number' name='qty[]' id='qty"+i+"' tabindex='22' class='form-control form-control-sm' placeholder=''  required><br>Price<br><input type='number' name='price[]' id='price"+i+"' tabindex='22' class='form-control form-control-sm' step='0.01'></td>><td><textarea name='item_remark[]' id='item_remark"+i+"' placeholder='remark' tabindex='24' class='form-control form-control-sm' ></textarea><br>Storage Location<br><textarea rows='5' cols='30'  name='storage_location[]' id='storage_location"+i+"' style='font-size:11px; font-weight:bold;' class='form-control form-control-sm' placeholder='Enter Rack shell bin details'></textarea></td>");
	    $('#mytbbody tr:last').after('<tr id="addr'+(i+1)+'"></tr>');
	      i++; 	     	
	     $('.select2').select2({ width: "220px" });
	});
        $("#delete_row").click(function(){
    		 if(i>1){
			 $("#addr"+(i-1)).html('');
			 i--;
		 }
	 });

   function remove_row(append_id)
   {    	 
        $('#addr'+append_id).attr("id","addr"+append_id+"x");
        $('#addr'+append_id+"x").remove();
   }
});

</script>

