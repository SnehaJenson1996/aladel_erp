<div class="card-body">
	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>AMC/add_invoice_data" autocomplete="off" enctype="multipart/form-data">
		<div class="form-group row">
	  		<label class="col-xs-12 col-sm-2 col-md-3 col-lg-2 col-form-label">Select AMC Quotation <span style="color: red;"> * </span></label>
	  		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4" role='group'>
				<select tabindex="1" class="form-select form-control-sm select2" id="qid" name="qid" required onchange="get_quotation_info()" >
				<option value="">Select</option>
				<?php foreach($records as $s) {?>
				  <option value="<?php echo $s->quote_id ?>"><?php echo $s->quotation_code.' '.$s->customer_name;?></option>
				<?php } ?>
			      </select>
    	     		 </div>
					  <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<input type="text" name="invcode" id="invcode" class="form-control form-control-sm"  tabindex='1' value="<?php echo $code; ?>">
					</div>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >		                  
		    	<input type="text" class="form-control form-control-sm " id="invdate" name="invdate" value="<?php echo date('d-m-Y')?>" required tabindex='2' readonly>	
    	    </div>
	  		
		</div>
		

		<div class="form-group row">
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">AMC Start Date<span style="color: red;"> * </span></label>
			<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >
						                  
		    			<input type="date" class="form-control form-control-sm " id="amc_start_date" name="amc_start_date"  required tabindex='3'>
					
    	    </div>
			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">AMC End Date<span style="color: red;"> * </span></label>
			<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >
						                  
		    			<input type="date" class="form-control form-control-sm " id="amc_end_date" name="amc_end_date"  required tabindex='4'>
					
    	    </div>
		</div>
		
		<input type="hidden" id="project_name" name="project_name" value="">

		
		<div id="item_list_id"> 
		<input type='hidden' name="ref_no" id="ref_no"  />	
		</div>
		<hr>
		<div class="form-group row">
    <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label text-primary">
        Conditions of AMC:
    </label>
    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
        <textarea class="form-control form-control-sm" rows="6" tabindex="18" name="conditions"></textarea>
    </div>
</div>
<hr>
<div class="form-group row">
    <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label text-primary">
        Exclusions from AMC:
    </label>
    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
        <textarea class="form-control form-control-sm" rows="6" tabindex="19" name="exclusions"></textarea>
    </div>
</div>

<hr>
		
		<hr>
		<h6>Company Bank Details</h6>
		<div class="form-group row">
		  	<table class="table table-bordered table-hover" id="tab_logic">
				   <thead>
				    <tr>
				    	     <th title="Item">Select</th>
				    	     <th title="Item">Bank Name</th>
				    	    <th title="Item">Bank Account</th>    
				    	    <th title="Item">Bank Branch</th>    
				    	    <th title="Item">Bank IBAN</th>    
				    	    <th title="Item">Bank SWIFT</th>   
					</tr>
				    </thead>		 
				    <tbody id="mytbbody">
					<?php foreach($bank_details as $r){?>
				    	<tr style='font-size: 13px;'>
						<td width='30px'>
						<input type='radio' name='bank' value='<?php echo $r->bid;?>' checked />
						<input type="hidden"  name="trans_id[]" value="<?php echo $r->bid;?>" >
						</td>
						<td><input type="text" name="bname_old[]" id="bname" tabindex='2' class="form-control" placeholder="" value="<?php echo $r->bank_name;?>" readonly></td>
						<td><input type="text" name="bacc_old[]" id="bacc" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_account;?>"readonly ></td>
						<td><input type="text" name="bbranch_old[]" id="bbranch" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_branch;?>" readonly></td>
						<td><input type="text" name="biban_old[]" id="biban" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_iban;?>" readonly></td>
						<td><input type="text" name="bswift_old[]" id="bswift" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_swift;?>" readonly></td>
					</tr>
	     				<?php } ?>
				</tbody>
			</table>
		</div>
		
		<div class="form-group row">
		     	<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Sales Person:</label>
		    	<div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
			      <select tabindex="1" class="form-select form-control-sm select2" id="user_id" name="user_id" required style='width:170px'>
				<option value="">Select</option>
				<?php foreach($user_records as $s) {?>
				  <option <?php if($this->session->userdata('user_id')==$s->user_id) echo 'selected'; ?> value="<?php echo $s->user_id ?>"><?php echo $s->user_name;?></option>
				<?php } ?>
			      </select>
		       </div>
		     	
		</div>
		  
		<div class="form-group row">
			<label class="col-sm-2"></label>
			<div class="col-sm-10">
			<button type="submit"  tabindex="6"  id="add" class="btn btn-primary m-b-0">SAVE</button>
			</div>
		</div>
	    </form>

        </div>
    </div>
</div>
</div>
</div>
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
    var qid = $('#qid').val();
    if(qid === '') return;

    console.log('Selected Quotation ID:', qid);
    console.log('Sending AJAX request...');

    $.ajax({
        type: "POST",
        url: "<?php echo base_url('index.php/Ajax/ajax_get_amc_quotation_info'); ?>",
        data: { qid: qid },
        success: function(response) {
            console.log('AJAX RESPONSE RECEIVED');
            console.log(response); // 👈 MUST show FULL HTML

            // IMPORTANT: inject HTML
            $('#item_list_id').html(response);
			 var projectName = $(response).find('#project_name_ajax').val(); // or however your AJAX sends it
    $('#project_name').val(projectName);
        },
        error: function(xhr, status, error) {
            console.error('AJAX ERROR:', status, error);
            console.log(xhr.responseText);
        }
    });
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
	// document.getElementById("inv_cr_amount0").value= parseFloat(i_total).toFixed(2);
	// document.getElementById("inv_cr_amount1").value= parseFloat(calVatAmt).toFixed(2);
	// document.getElementById("inv_cr_amount2").value= parseFloat(discount).toFixed(2);
   	
	// var miscellaneous_amt1= parseFloat(document.getElementById("miscellaneous_amt1").value);
	// var miscellaneous_amt2= parseFloat(document.getElementById("miscellaneous_amt2").value);
   	var grand_total = parseFloat(calVatAmt+total_before_vat);//+miscellaneous_amt1+miscellaneous_amt2
	   
	//var crate= document.getElementById('crate').value;
	var crate=1;
	var grand_total = parseFloat(grand_total*crate);
	document.getElementById("grand_total").value= parseFloat(grand_total).toFixed(2);
	//document.getElementById("inv_dr_amount0").value= parseFloat(grand_total*document.getElementById('crate').value).toFixed(2);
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
    var start_date = document.getElementById("amc_start_date").value || 0;
    var end_date = document.getElementById("amc_end_date").value || 0;
	if(start_date == 0 || end_date == 0)
		alert("please make sure you have entered start and end dates.")
	else{
		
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
    
}


</script>
