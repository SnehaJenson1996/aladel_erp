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
        
        <form action='<?php echo base_url().'index.php/'; ?>Sales/add_sample_request' method='post' >
        <div class="x_content">
            <div class="item form-group">
                <label class="col-form-label col-md-2 col-sm-1 label-align" >Enquiry <span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                    <select class="form-control" name="enquiry" id="enquiry" onchange='this.form.submit()'>
                        <option value="">Select Enquiry</option>
                        <?php foreach($all_enquiries as $enq) { ?>
                            <option value="<?php echo $enq['enquiry_id'];?>" <?php if(isset($enquiry) && $enq['enquiry_id'] == $enquiry['enquiry_id']) echo 'selected'; ?>><?php echo $enq['enquiry_code'];?></option>
                        <?php } ?>
                    </select>
                </div>
                
            </div>
        </div>
        </form>
        <div class="clearfix"></div>
        <?php if(isset($enquiry)){ ?>
        <form action='<?php echo base_url().'index.php/'; ?>Sales/add_sample_request_data' method='post' >
            <div class="x_content">
                <input type='hidden' name='enquiry_id' value='<?php echo $enquiry['enquiry_id']; ?>' />
                <ul class="stats-overview">
                    <li>
                        <span class="name"> Request code </span>
                        <span class="value text-success"> <?php echo $return_code; ?>  </span>
                    </li>
                    <li>
                        <span class="name"> Request date </span>
                        <span class="value text-success"> <?php echo date('d-M-Y'); ?>   </span>
                    </li>
                    <li>
                        <span class="name"> Customer </span>
                        <span class="value text-success"> <?php echo $enquiry['customer_name']; ?>  </span>
                    </li>
                    
                </ul>
            </div>

            <div class="clearfix"></div>
            <div class='table-responsive-custom'>
                <div class="x_content">

                    <table id="datatable" class="table-striped table-bordered" style="width:100%;font-size:10px">
                                <thead>
                                    <tr>
                                        <td style='width:2%' style='text-align:center'>Sl No</td>
                                        <td style='width:10%'>Description</td>
                                        <td style='width:3%;text-align:center'>Quantity</td>
                                        <td class='right-align' style='width:5%'>Rate(VAT Incl)</td>
                                        <td class='right-align' style='width:5%'>Rate</td>
                                        <td style='width:5%;text-align:center'>Unit</td>
                                        <td class='right-align' style='width:5%'>Amount</td>
                                        <td class='right-align' style='width:5%'>VAT</td>
                                        <td class='right-align' style='width:5%'>Taxable Value</td>
                                        <td class='right-align' style='width:5%'>VAT </td>
                                        <td class='right-align' style='width:5%'>Total (AED)</td>
                                        <td style='width:5%;text-align:center'>Availability</td>
                                        <td style='width:2%'></td>
                                    </tr>
                                </thead>
                                <tbody id='mytbody'>
                                    <tr id='addr0'>
                                    <td style='text-align:center'><span class='serial-number'>1</span><a href='javascript:remove_row(0)' title='Remove row' class='btn'><span class='glyphicon glyphicon-trash' aria-hidden='true'></span></a></td>
                                    <td>
                                        <select class="form-control item-select2" name="item[]" id='item0' onchange='get_item_by_id(0)'>
                                        <option value=''>Select</option>
                                        
                                        </select>
                                    </td>
                                    <td id='brand0'><span id='brand_name0'></span></td>
                                    <td id='description0'></td>
                                    <td><input type='text' class='form-control' name='quantity[]' id='quantity0' /></td>
                                    <td>
                                        <select class="form-control" name="unit[]" id='unit0'>
                                        <option value=''>Select</option>
                                        <?php foreach($active_units as $unit){ ?>
                                            <option value='<?php echo $unit->unit_id ?>'><?php echo $unit->unit_name; ?></option>
                                        <?php } ?>
                                        </select>
                                    </td>
                                   
                                </tr>
                                  
                                                
                                </tbody>
                    </table>     
                    
                    <input type='hidden' name='row_count' id='row_count' value=<?php echo $i; ?> />
                    <div class="clearfix"></div>
                    <br>
                    
                </div>
            </div>
            <div class="x_content">
                        
                        <div class="item form-group">  
                            <div class="col-md-4"> 
                            </div>         
                            <div class="col-md-8">
                            <button type="submit" class="btn btn-success btn-primary">Add Sample Request</button>
                            </div>
                        </div>
                
            </div>

            <div class="clearfix"></div>
            </div>
        </form>
        <?php } ?>
                                     
    

    

<script>
function calculate_row_values(row_no){
        
        var current_quantity = parseFloat($('#quantity'+row_no).val()||0) - parseFloat($('#return_quantity'+row_no).val()||0);
        var quote_price = $('#rate'+row_no).val() || 0; 
        var vat_percent = $('#vat_percent').val();
    
        //calculating taxable amount
        var taxable_amount = (quote_price * current_quantity).toFixed(2);
        $('#taxable_amount_'+row_no).text(taxable_amount);
        $('#amount_'+row_no).text(taxable_amount);
        var additional_disount_percent = parseFloat($('#discount2_percent_'+row_no).val());
        var item_total = parseFloat(taxable_amount-(taxable_amount * (additional_disount_percent/100)));
        $('#item_total_'+row_no).val(item_total.toFixed(2));

        //calculating vat
        var vat_amount = (taxable_amount*(vat_percent/100)).toFixed(2);
        $('#vat_amount_'+row_no).text(vat_amount);

        //calculate total
        var total = (parseFloat(taxable_amount) + parseFloat(vat_amount));
        $('#total_'+row_no).text(total.toFixed(2));

        calculate_total_quantity();
    }

    function calculate_total_quantity(){
        
        var row_count = $('#row_count').val();var i_total=0;
        for(var i=0;i<row_count;i++){
            var curr_qty = parseFloat($('#quantity'+i).val()||0) - parseFloat($('#return_quantity'+i).val()||0);
            if(curr_qty=='')
                curr_qty = 0;
            else{
                i_total+=parseFloat(curr_qty);
            }
            $('#total_quantity').text(i_total.toFixed(2));
        }
        
        calculate_subtotal();
    }

    function calculate_subtotal()
    {
        var i_value=0;i_total=0;
        
        $('.taxable_amount').each(function()
        {
            i_value=$(this).text();
            if(i_value=='')
                i_value = 0;
            else{
                i_total+=parseFloat(i_value);
            }
                
        });

        $('#total_amount').text(i_total.toFixed(2));
        $('#total_taxable').text(i_total.toFixed(2));
        $('#subtotal').val(i_total.toFixed(2));
        
        calculate_total_additional_discount();
    }

    function calculate_total_additional_discount()
    {
        var i_total=0;
        var row_count=$('#row_count').val();
        for(var i=0; i< row_count; i++){
            i_value=0;
            var taxable_amount = parseFloat($('#taxable_amount_'+i).text());
            var additional_disount_percent = parseFloat($('#discount2_percent_'+i).val());
            i_value = parseFloat(taxable_amount * (additional_disount_percent/100));
            i_total += i_value;
        }
        $('#total_discount2').val(i_total.toFixed(2));
        
        calculate_total_vat_amount();
    }

    function calculate_total_vat_amount(){
        var i_value=0;i_total=0;
        $('.vat_amount').each(function()
        {
            i_value=$(this).text();
            if(i_value=='')
                i_value = 0;
            else{
                i_total+=parseFloat(i_value);
            }
                
        });
        $('#total_vat').text(i_total.toFixed(2));
        
        calculate_grand_total();
    }

    function calculate_grand_total(){
        var subtotal = parseFloat($('#subtotal').val());
        var total_discount2 = parseFloat($('#total_discount2').val());
        var vat_percent = $('#vat_percent').val();
        var vat_amount = ((subtotal-total_discount2)*(vat_percent/100)).toFixed(2);
        $('#total_vat_amount').val(vat_amount);
        var grand_total = ((subtotal - total_discount2)+parseFloat(vat_amount)).toFixed(2);
        $('#grand_total').val(grand_total);
        var vat_amount2 = parseFloat($('#total_vat').text());
        $('#g_total').text(parseFloat(subtotal)+parseFloat(vat_amount2));
    }
    

    

    
</script>   
      
            