    <style>
        .form-control{
            padding:0 px;
        }
        .select2{
            font-size:0.8 rem;
        }
        .table-bordered{
            font-size:0.7 rem;
        }
        .table-responsive-custom {
        width: 100%;
        
    }

    .table-responsive-custom table {
      
    }
    .right-align{
        text-align:right;
    }
    body {
        font-family: "Franklin Gothic Book", "Franklin Gothic Medium", Arial, sans-serif;
        font-size:13px;
    }

    </style>
    <div class="clearfix"></div>
        
        <form action='<?php echo base_url().'index.php/'; ?>SampleRequest/issue_request' method='post' >
        <div class="x_content">
            <div class="item form-group">
                <label class="col-form-label col-md-2 col-sm-1 label-align" >Sample Request <span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                    <select class="form-control" name="request_id" id="request_id" onchange='this.form.submit()'>
                        <option value="">Select Approved Request</option>
                        <?php foreach($approved_requests as $req) { ?>
                            <option value="<?php echo $req->request_id;?>" <?php if(isset($request) && $req->request_id == $request['request_id']) echo 'selected'; ?>><?php echo $req->request_code;?></option>
                        <?php } ?>
                    </select>
                </div>
                
            </div>
        </div>
        </form>
        <div class="clearfix"></div>
        <?php if(isset($request)){ ?>
        <form action='<?php echo base_url().'index.php/'; ?>SampleRequest/issue_request_data' method='post' >
            <div class="x_content">
                <input type='hidden' name='enquiry_id' value='<?php echo $request['request_id']; ?>' />
                <ul class="stats-overview">
                    <li>
                        <span class="name"> Request code </span>
                        <span class="value text-success"> <?php echo $request['request_code']; ?>  </span>
                    </li>
                    <li>
                        <span class="name"> Request date </span>
                        <span class="value text-success"> <?php echo date('d-M-Y'); ?>   </span>
                    </li>
                    <li>
                        <span class="name"> Customer </span>
                        <span class="value text-success"> <?php echo $request['customer_name']; ?>  </span>
                    </li>
                    
                </ul>
            </div>

            <div class="clearfix"></div>
            <div class='table-responsive-custom'>
                <div class="x_content">

                    <table class="table-striped table-bordered" style="width:100%;font-size:10px">
                                <thead>
                                    <tr>
                                        <td style='width:5%' style='text-align:center'>Sl No</td>
                                        <td style='width:20%'>Item</td>
                                        <td style='width:40%'>Description</td>
                                        <td style='width:10%;text-align:center'>Quantity</td>
                                        <td style='width:10%;text-align:center'>Stock</td>
                                        <td style='width:10%;text-align:center'>Unit</td>
                                    </tr>
                                </thead>
                                <tbody id='mytbody'>
                                    <?php $i=0;
                                foreach($request_details as $detail){ ?>
                                    
                                    <tr id='<?php echo 'addr'.$i; ?>'>
                                        <td class='serial-number' style='text-align:center'><?php echo $i+1; ?><input type='hidden' name='request_detail_id[]' value='<?php echo $detail->request_detail_id; ?>' /></td>
                                        <td class='serial-number' style='text-align:center'>
                                            <select class="form-control item-select2" name="item[]" id='<?php echo 'item'.$i; ?>' onchange='get_item_by_id(<?php echo $i; ?>)' disabled>
                                        <option value=''>Select</option>
                                        <option value='<?php echo $detail->item_id ?>'  selected><?php echo $detail->item_model; ?></option>
                                        </select>
                                        </td>
                                        <td><?php echo $detail->item_description ?><input type='hidden' name='item_id[]' value='<?php echo $detail->request_detail_id; ?>' /></td>
                                        <td><input type='text' max='<?php echo $detail->stock; ?>' class='form-control' name='quantity[]' id='<?php echo 'quantity'.$i; ?>' value='<?php echo $detail->quantity; ?>' /></td>
                                        <td style='text-align:center' ><input type='text' class='form-control' name='stock_quantity[]' id='<?php echo 'stock_quantity'.$i; ?>' value='<?php echo $detail->stock; ?>' /></td>
                                        <td style='text-align:center' ><?php echo $detail->unit_name; ?></td>
                                    </tr>
                                <?php $i++; }?> 
                                </tbody>
                    </table>     
                    
                    <input type='hidden' name='row_count' id='row_count' value=1 />
                    <div class="clearfix"></div>
                    <br>
                    
                </div>
            </div>
            <div class="x_content">
                        
                        <div class="item form-group">  
                            <div class="col-md-4"> 
                            </div>         
                            <div class="col-md-8">
                            <button type="submit" class="btn btn-success btn-primary">Issue Stock</button>
                            </div>
                        </div>
                
            </div>

            <div class="clearfix"></div>
            </div>
        </form>
        <?php } ?>
                                     
    

    

<script>
    var unitOptions = `<option value="">Select</option>`;
  <?php foreach ($active_units as $unit): ?>
    unitOptions += `<option value="<?= $unit->unit_id ?>"><?= $unit->unit_name ?></option>`;
  <?php endforeach; ?>
  
     function add_row(){

    var row_count = $('#row_count').val();
    var i = parseInt($('#next_id').val());
    // Build the row HTML
    let rowContent = `
        <tr id='addr${i}'>
            <td style='text-align:center'><span class='serial-number'></span></td>
            <td>
                <select class='form-control item-select2' name='item[]' id='item${i}' onchange='get_item_by_id(${i})'>
                </select>
            </td>
            <td id='description${i}'></td>
            <td><input type='text' class='form-control' name='quantity[]' id='quantity${i}' oninput='calculate_row_values(${i})' /></td>
            <td>
                <select class='form-control' name='unit[]' id='unit${i}'>
                    ${unitOptions}
                </select>
            </td>
            <td><a href='javascript:remove_row(${i})' title='Remove row' class='btn'><span class='glyphicon glyphicon-trash' aria-hidden='true'></span></a></td>
           
        </tr>
    `;

    $('#mytbody').append(rowContent);
    
    const $newSelect = $('#item' + i);

    setTimeout(() => {
    if ($newSelect.length && !$newSelect.hasClass('select2-hidden-accessible')) {
        initializeSelect2($newSelect);
    }
    }, 0);
     row_count++;
    $('#row_count').val(row_count);
    i++;
    $('#next_id').val(i);
    updateSerialNumbers();
  }

   function updateSerialNumbers() {
    const rows = document.querySelectorAll("#mytbody tr");
    rows.forEach((row, index) => {
		
        if(row.querySelector(".serial-number")){
			row.querySelector(".serial-number").textContent = index + 1;
		}
    });
    
    }

  function get_item_by_id(row_no){
        var item_id = $('#item'+row_no).val();
        
        if(item_id != ''){
            $.ajax({
                url: '<?= base_url("index.php/Item/get_item_by_id") ?>', 
                type: 'POST',
                data: { item_id: item_id },
                dataType:"json",
                success: function(response) {
                   
                    //$('#brand_name'+row_no).text(response.brand_name);
                    $('#description'+row_no).text(response.item_description);
                    $('#unit'+row_no).val(response.item_unit).change();
                    $('#quantity'+row_no).prop('required',true);
                    var nextRow = document.getElementById('addr'+row_no).nextElementSibling;
                    if(!nextRow ) 
                        add_row();
                    
                }
            });
        }
        else{
            $('#brand_name'+row_no).text('');
            $('#description'+row_no).text('');
            $('#unit'+row_no).val('').change();
            $('#unit'+row_no).prop('required',false);
            $('#quantity'+row_no).prop('required',false);
        }
    }  
</script>   
      
            