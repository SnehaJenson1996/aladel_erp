<div class="card-body">

<?php foreach($records1 as $row) { ?>  
<form id="main" method="post" action="<?php echo base_url().'index.php/AMC/update_invoice_data' ?>" autocomplete="off" enctype="multipart/form-data">

    <!-- AMC Code and Date -->
    <div class="form-group row">
        <label class="col-form-label col-lg-2">AMC Agreement Code <span style="color:red;">*</span></label>
        <div class="col-lg-3">
            <input type="text" name="invcode" id="invcode" class="form-control form-control-sm" tabindex="1" value="<?php echo $row->invoice_code; ?>">
            <input type="hidden" name="invoice_id" value="<?php echo $row->invoice_id; ?>">
        </div>

        <label class="col-form-label col-lg-2">AMC Agreement Date <span style="color:red;">*</span></label>
        <div class="col-lg-2">
            <input type="text" name="invdate" id="invdate" class="form-control form-control-sm" value="<?php echo $row->invoice_date; ?>" readonly>
        </div>
    </div>

    <!-- AMC Start & End Dates -->
    <div class="form-group row">
        <label class="col-form-label col-lg-2">AMC Start Date <span style="color:red;">*</span></label>
        <div class="col-lg-2">
            <input type="date" name="amc_start_date" id="amc_start_date" class="form-control form-control-sm" value="<?php echo $row->amc_start_date; ?>" tabindex="3">
        </div>

        <label class="col-form-label col-lg-2">AMC End Date <span style="color:red;">*</span></label>
        <div class="col-lg-2">
            <input type="date" name="amc_end_date" id="amc_end_date" class="form-control form-control-sm" value="<?php echo $row->amc_end_date; ?>" tabindex="4">
        </div>
    </div>

    <!-- Customer / Project Info -->
    <div id="item_list_id" class="form-group row">
        <div class="col-md-12">
            <table class="table table-bordered">
                <tr>
                    <th>Customer:</th>
                    <td><?php echo $row->customer_name; ?></td>
                </tr>
                <tr>
                    <th>Project:</th>
                    <td>
                        <input type="text" name="project_name" class="form-control" value="<?php echo $row->project_name; ?>" readonly>
                        <input type="hidden" name="customer_id" value="<?php echo $row->customer_id; ?>">
                        <!-- <input type="hidden" name="enq_id" value="<?php echo $row->enq_master_id; ?>"> -->
                        <!-- <input type="hidden" name="enquiry_code" value="<?php echo $row->amc_enq_code; ?>"> -->
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Items Table -->
    <div class="form-group row">
        <div class="col-md-12">
            <table class="table table-bordered bg-soft-green">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Brand</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="items_body">
                    <?php $i=5000; foreach($records2 as $r) { ?>
                    <tr id="addr<?php echo $i; ?>">
                        <td><input type="text" name="product_id[]" class="form-control" value="<?php echo $r->product_id; ?>"></td>
                        <td><input type="text" name="brand[]" class="form-control" value="<?php echo $r->brand; ?>" onchange="calculate_total('<?php echo $i; ?>')"></td>
                        <td><input type="text" name="qty[]" class="form-control" value="<?php echo $r->quantity; ?>" onchange="calculate_total('<?php echo $i; ?>')"></td>
                        <td><input type="text" name="price[]" class="form-control" value="<?php echo $r->price; ?>" onkeyup="calculate_total('<?php echo $i; ?>')"></td>
                        <td>
                            <input type="text" name="total[]" class="form-control subItemAmt" value="<?php echo $r->total; ?>" readonly>
                            <input type="hidden" name="mainqty[]" value="<?php echo $r->quantity; ?>">
                            <input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
                            <input type="hidden" name="append_id[]" value="<?php echo $i; ?>">
                        </td>
                        <td><a class="btn btn-xs btn-danger" onclick="remove_row('<?php echo $i; ?>')"><i class="fa fa-trash"></i></a></td>
                    </tr>
                    <?php $i++; } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Totals -->
    <div class="form-group row">
        <label class="col-form-label col-lg-1">SubTotal</label>
        <div class="col-lg-2">
            <input type="text" id="sub_total" name="sub_total" class="form-control" readonly value="<?php echo $row->sub_total; ?>">
        </div>
        <label class="col-form-label col-lg-1">Dis.%</label>
        <div class="col-lg-2">
            <input type="number" id="discount" name="discount" class="form-control" value="<?php echo $row->discount_percent; ?>" onkeyup="calculate_grand_total()">
        </div>
        <div class="col-lg-2">
            <input type="number" step="0.01" id="discount_amt" name="discount_amt" class="form-control" value="<?php echo $row->discount_amt; ?>" onkeyup="calculate_grand_total()">
        </div>
        <label class="col-form-label col-lg-2">Total before VAT</label>
        <div class="col-lg-2">
            <input type="text" id="total_before_vat" name="total_before_vat" class="form-control" readonly value="<?php echo $row->sub_total - $row->discount_amt; ?>">
        </div>
    </div>

    <!-- VAT & Grand Total -->
    <div class="form-group row">
        <label class="col-form-label col-lg-2">VAT (<?php echo $row->vat_percent ?>%)</label>
        <div class="col-lg-2">
            <input type="text" id="vat_amt" name="vat_amt" class="form-control" readonly value="<?php echo $row->vat_amt; ?>">
            <input type="hidden" id="vat_percent" name="vat_percent" value="<?php echo $row->vat_percent; ?>">
        </div>

        <!-- <label class="col-form-label col-lg-2">Currency Rate <span style="color:red;">*</span></label>
        <div class="col-lg-2">
            <select id="currency_id" name="currency_id" class="form-control" onchange="get_currency_conversion()">
                <?php foreach($currency_list as $s) { ?>
                    <option value="<?php echo $s->id.'@'.$s->rate.'@'.$s->currabrev; ?>" <?php if($s->id==$row->currency_id) echo 'selected'; ?>>
                        <?php echo $s->country.' '.$s->currabrev; ?>
                    </option>
                <?php } ?>
            </select>
            <input type="hidden" id="crate" value="<?php echo $row->currency_rate; ?>">
        </div> -->

        <label class="col-form-label col-lg-2">Grand Total </span></label>
        <div class="col-lg-2">
            <input type="text" id="grand_total" name="grand_total" class="form-control" value="<?php echo $row->grand_total; ?>" required>
        </div>
    </div>

    <!-- Conditions / Exclusions -->
    <div class="form-group row">
        <label class="col-form-label col-lg-2" style="color:blue;">Conditions of AMC:</label>
        <div class="col-lg-8">
            <textarea name="conditions" class="form-control" rows="5"><?php echo $row->conditions; ?></textarea>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-form-label col-lg-2" style="color:blue;">Exclusions from AMC:</label>
        <div class="col-lg-8">
            <textarea name="exclusions" class="form-control" rows="5"><?php echo $row->exclusions; ?></textarea>
        </div>
    </div>

    <div class="form-group row">
        <div class="col-lg-10 offset-lg-2">
            <button type="submit" class="btn btn-primary">SAVE</button>
        </div>
    </div>

</form>
<?php } ?>
</div>



<script>



function remove_row_inv_dr(append_id)
{    	 
$('#inv_dr_addr'+append_id).attr("id","inv_dr_addr"+append_id+"x");
$('#inv_dr_addr'+append_id+"x").remove();
}
function remove_row_inv_cr(append_id)
{    	 
$('#inv_cr_addr'+append_id).attr("id","inv_cr_addr"+append_id+"x");
$('#inv_cr_addr'+append_id+"x").remove();
}


function remove_row(append_id)
   {    	 
        $('#addr'+append_id).attr("id","addr"+append_id+"x");
        $('#addr'+append_id+"x").remove();
        calculate_grand_total();
   }
function get_quotation_info()
{
	var qid = document.getElementById("qid").value;	
   	if(qid!='')
   	{
	   	$.ajax({
	   	async:"false",
		type: "POST",
		url:"<?php echo base_url()?>index.php/Ajax/ajax_get_amc_quotation_info",
		data: {qid:qid} ,
		success: function(msg){
			
			document.getElementById('item_list_id').innerHTML=msg;
			get_inv_code();
			
				$.ajax({
			   	async:"false",
				type: "POST",
				url:"<?php echo base_url()?>index.php/Ajax/ajax_get_cust_accountId_from_quote",
				data: {qid:qid} ,
				success: function(accid){
					
					var grand_total= document.getElementById("grand_total").value;
					var sub_total= document.getElementById("sub_total").value;
					var discount_amt= document.getElementById("discount_amt").value;
					var vat_amt= document.getElementById("vat_amt").value;
					var crate = document.getElementById('crate').value;
					var x= (grand_total*crate).toFixed(2);	
					
				     }
				});
		     }
		});
	}
}

function get_inv_code()
{
	//var type = document.getElementById("inv_type").value;
	var ref_no = '';	
	$('.select3').select2({ width: "220px" });
	$.ajax({
		type: "POST",
		url:"<?php echo base_url()?>index.php/AMC/get_invoice_code",
		data: {ref_no:ref_no} ,
		success: function(msg){	  
			document.getElementById("invcode").value=msg;
		     }
	});
}



 function calculate_percent()
 {
    var grand_total = parseFloat(document.getElementById("grand_total").value);
	var advance_percent = document.getElementById("received_percent").value;	
	var adv_per= parseFloat(advance_percent/100);
	var x= parseFloat(grand_total*adv_per).toFixed(2);
	//alert(x);
	document.getElementById("received_amt").value=x;
	calculate_advance();
 }
 
 
 function calculate_advance()
 {
    	var grand_total = parseFloat(document.getElementById("grand_total").value);
	var received_amt = document.getElementById("received_amt").value;	
	var bal_amt= parseFloat(grand_total-received_amt);
	document.getElementById("balance").value=bal_amt;
 }
 function calculate_total(append_id)
{
	var price = parseFloat(document.getElementById("price"+append_id).value);
	var quantity = parseFloat(document.getElementById("qty"+append_id).value);
	var total = price*quantity;
	document.getElementById("total"+append_id).value=parseFloat(total).toFixed(2);

	calculate_grand_total();
}
function calculate_grand_total()
{
	var i_value=0;i_total=0;
	$('.subItemAmt').each(function()
	{
		i_value=$(this).val();
		if(i_value=='')
			 i_value = 0;
		else
			i_total+=parseFloat(i_value);
	});
	if(isNaN(i_total)) var s_total = 0;

	document.getElementById("sub_total").value= parseFloat(i_total).toFixed(2);

	if(document.getElementById("discount").value==0)
		var discount=0;
	else
	{
		var discount_per = parseFloat(document.getElementById("discount").value/100);
		var discount= i_total*discount_per
	}
	var total_before_vat = i_total-discount;
	
	document.getElementById("discount_amt").value= parseFloat(discount).toFixed(2);
	document.getElementById("total_before_vat").value= parseFloat(total_before_vat).toFixed(2);

	var vat_percent= document.getElementById("vat_percent").value;
	var vat_per= parseFloat(vat_percent/100);
   	var calVatAmt = parseFloat(total_before_vat*vat_per);
	document.getElementById("vat_amt").value= parseFloat(calVatAmt).toFixed(2);
	document.getElementById("inv_cr_amount0").value= parseFloat(i_total).toFixed(2);
	document.getElementById("inv_cr_amount1").value= parseFloat(calVatAmt).toFixed(2);
	document.getElementById("inv_cr_amount2").value= parseFloat(discount).toFixed(2);
   	
	var miscellaneous_amt1= parseFloat(document.getElementById("miscellaneous_amt1").value);
	var miscellaneous_amt2= parseFloat(document.getElementById("miscellaneous_amt2").value);
   	var grand_total = parseFloat(calVatAmt+total_before_vat+miscellaneous_amt1+miscellaneous_amt2);
	
	//var crate= document.getElementById('crate').value;
	var crate=1;
	var grand_total = parseFloat(grand_total*crate);
	document.getElementById("grand_total").value= parseFloat(grand_total).toFixed(2);
	document.getElementById("inv_dr_amount0").value= parseFloat(grand_total*document.getElementById('crate').value).toFixed(2);
}

function get_currency_conversion()
{
	var str=$('#currency_id').val();
	var myarray = str.split("@");
	var cid=myarray[0];
	var crate=myarray[1];
	var currabrev=myarray[2];
	document.getElementById('cid').value=cid;
	document.getElementById('crate').value=crate;
	document.getElementById('currabrev').innerHTML=currabrev;
	
	var grand_total= document.getElementById("grand_total").value;
	var crate = document.getElementById('crate').value;
	var x= (grand_total*crate).toFixed(2);	
	document.getElementById("inv_dr_amount0").value=x; 
			
	//calculate_grand_total();
}
function check_vat_option()
{
	var checkBox = document.getElementById("vatbox");	
	var vat_percent=document.getElementById("vat_percent1").value;
	
	// If the checkbox is checked, display the output text
	if (checkBox.checked == true){
		$("#vat_percent").val(vat_percent);	
		calculate_grand_total();
		//var total_before_vat = document.getElementById("total_before_vat").value;
		//var subtot=parseFloat(total_before_vat*(vat_percent/100)).toFixed(2);
		//var x= parseFloat(total_before_vat)+parseFloat(subtot);
	 	//document.getElementById("vat_amt").value=subtot;
	 	//document.getElementById("grand_total").value=parseFloat(x).toFixed(2);
	 	
	} else {
	 
		$("#vat_percent").val(0);
	 	document.getElementById("vat_amt").value=0.00;	
		calculate_grand_total();
		//var total_before_vat = document.getElementById("total_before_vat").value;
	 	//document.getElementById("grand_total").value=total_before_vat;
	}
}

function get_account_balance(append_id,type,crdr_type)
{
	if(type=='inv_dr' || type=='inv_cr')
		var x= 'inv_';
	else
		var x= 'receipt_';
		
	var account_id=document.getElementById(x+crdr_type+append_id).value;
	var today="<?php echo date('Y-m-d')?>";
	$.ajax
	({
		url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
		type: 'POST',
		data: {account_id: account_id, today:today },
		success: function(msg) {
			if(msg)
			{
				//alert(msg);
				document.getElementById('set_balance'+type+append_id).innerHTML='Balance: '+msg;
				
			}
		}
	});
}
// function check_total()
// {
// 	var type = document.getElementById("inv_type").value;
// 	if(type=='TI')
// 	{
		
// 		document.getElementById("inv_debtor0").required = true;
// 		document.getElementById("inv_dr_amount0").required = true;
		
// 		var a1 = parseFloat(document.getElementById("inv_cr_amount0").value);
// 		var a2 = parseFloat(document.getElementById("inv_cr_amount1").value);
// 		var a3 = parseFloat(document.getElementById("inv_cr_amount2").value);
// 		var a4 =parseFloat(document.getElementById("inv_cr_amount3").value);
// 		var k_total= parseFloat(a1+a2+a4-a3).toFixed(2);
		
// 	 	var dr_total=$('#inv_dr_amount0').val();

// 		 if(parseFloat(k_total) != parseFloat(dr_total))
// 		{
// 		     alert("Both debit total and credit total must match");
// 		     return false;
// 		}
// 	}
// 	else
// 	{
		
// 		document.getElementById("inv_debtor0").required = false;
// 		document.getElementById("inv_dr_amount0").required = false;
// 		return true;
// 	}
// }
function calculate_discount(event,append_id){
	var total=0;
	var new_tot=0;
	if(event.target.id == "dis_per"+append_id){
		var dis_per = event.target.value;
		if( !isNaN(dis_per) && dis_per > 0 ){
		document.getElementById("dis_val"+append_id).value = 0;
		var price = parseFloat(document.getElementById("price"+append_id).value);
		var quantity = parseFloat(document.getElementById("qty"+append_id).value);
		var total = price*quantity;
		 new_tot = total - ((dis_per/100)*total);
		 document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
		

	}
	else{
		calculate_total(append_id);
	}
	}
	else if(event.target.id == "dis_val"+append_id){
		var dis_val = event.target.value;
		if(!isNaN(dis_val) && dis_val != 0){
		document.getElementById("dis_per"+append_id).value = '';
		var price = parseFloat(document.getElementById("price"+append_id).value);
		var quantity = parseFloat(document.getElementById("qty"+append_id).value);
		var total = price*quantity;
		 new_tot = total - dis_val;
		 document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
		
	}
	else{
		calculate_total(append_id);
	}
	}
	
	calculate_grand_total();
	
}
function generateTable() {
    var numInstallments = parseInt(document.getElementById("num_installments").value, 10);
    var start_date = document.getElementById("amc_start_date").value;
    var end_date = document.getElementById("amc_end_date").value;
    var grand_total = parseFloat(document.getElementById("grand_total").value);

    var tableHTML = "<table class='table'><tr><th>Installment Name</th><th>Period</th><th>Payment Date</th><th>Amount</th></tr>";

    // Convert start_date and end_date to Date objects
    var startDateObj = new Date(start_date);
    var endDateObj = new Date(end_date);

    // Calculate total duration in milliseconds
    var totalDuration = endDateObj.getTime() - startDateObj.getTime();
    
    // Calculate payment amount
    var pay_amt = grand_total / numInstallments;

    // Initialize toDate for the first installment
    var toDate = new Date(startDateObj);

    for (var i = 0; i < numInstallments; i++) {
        // Calculate fromDate for the first installment
        var fromDate = new Date(toDate);

        // For the first installment, set toDate to the end of the period
        if (i === 0) {
            toDate.setTime(startDateObj.getTime() + (totalDuration / numInstallments));
        } else {
            // For subsequent installments, set fromDate to the next day after the previous toDate
            fromDate.setDate(toDate.getDate() + 1);
            // Calculate the toDate based on the same interval as before
            toDate = new Date(fromDate);
            toDate.setTime(fromDate.getTime() + (totalDuration / numInstallments));
        }

        // Format dates as YYYY-MM-DD for HTML input[type='date']
        var fromDateString = fromDate.toISOString().split('T')[0];
        var toDateString = toDate.toISOString().split('T')[0];

        // Determine installment name (e.g., "1st Installment")
        var suffix = (i === 0) ? "st" : (i === 1) ? "nd" : (i === 2) ? "rd" : "th";
        var installmentName = (i + 1) + suffix;
        var ins_name = installmentName + ' Installment';

        // Add row to the table with the installment name
        tableHTML += "<tr><td><input type='text' name='ins_name[" + i + "]' value='" + ins_name + "' readonly/></td><td>From<input type='date' name='from[" + i + "]' value='" + fromDateString + "'/> To<input type='date' name='to[" + i + "]' value='" + toDateString + "'/></td><td><input type='date' name='payment_date[" + i + "]' value='" + fromDateString + "'></td><td><input type='number' name='installment_amount[" + i + "]' value='" + pay_amt.toFixed(2) + "'></td></tr>";
    }

    tableHTML += "</table>";

    // Insert the generated table HTML into the DOM
    document.getElementById("installments_table").innerHTML = tableHTML;
}

$(document).ready(function() {
    var selected_qid = $('#qid').val();
    if(selected_qid) {
        get_quotation_info(); // load rows for the selected quotation
    }
});

</script>
