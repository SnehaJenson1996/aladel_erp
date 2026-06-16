<?php $this->load->helper('stock_helper.php'); ?>
<style type="text/css">

.select2Width {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  max-width: 320px !important;
  min-width: 320px !important;
}

</style>

<div class="card-body">
	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>AMC/add_quot_direct" autocomplete="off" enctype="multipart/form-data">
			
<div class="form-group row">                        
    <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Select Branch<span style="color: red;"> * </span>:</label><br/>
       <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">

		<select name="branch" id="branch" class="form-control">
            <option value=''>Select</option> <?php foreach ($branch_list as $branch): ?> <option value="<?= $branch->branch_id ?>"><?= $branch->branch_name ?></option> <?php endforeach; ?>
         </select> 
		</div>
     </div>
	
	<div class="form-group row">

	


		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Select Customer<span style="color: red;"> * </span>:</label><br/>
		
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			<select name="customer_id" id="customer_id" class="form-control select2"> </select>
		</div>
		<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Project Name<span style="color: red;"> * </span>:</label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			<input type="text" name="project_name" id="project_name" required class="form-control form-control-sm bg-soft-gray"  tabindex='3'>
		</div>	  
		<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Quotation date</label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" role='group'>
			<div class="input-group date datepicker1">			                  
				<input type="text" class="form-control form-control-sm datepicker1" id="qdate" name="qdate" value="<?php echo date('d-m-Y')?>" required tabindex='2'>
			<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
		</div>
	</div>
				</div>
	<div id='cust_div' style="display:none;">
		<div class="form-group row" >	
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Customer Name<span style="color: red;"> * </span>:</label>
		    <div class="col-xs-12 col-sm-10 col-md-3 col-lg-2">
			     <input type='text' tabindex="3" class="form-control form-control-sm" id="customer_name" name="customer_name" placeholder="" />
		    </div> 	
		    <label class="col-xs-12 col-sm-3 col-md-1 col-lg-2 col-form-label"> Email</label>
		    <div class="col-xs-12 col-sm-10 col-md-2 col-lg-2">
			     <input type='text' tabindex="6" class="form-control form-control-sm" id="cust_email" name="cust_email"  placeholder="" />
		    </div> 	
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label"> Mobile No:</label>
		    <div class="col-xs-12 col-sm-10 col-md-2 col-lg-2">
			     <input type='text' tabindex="7" class="form-control form-control-sm" id="cust_mobile" name="cust_mobile"  placeholder="" />
		    </div> 	
		</div>	
	</div>
	<div class="form-group row">
		<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Quotation Code<span style="color: red;"> * </span>:</label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			<input type="text" name="qcode" id="qcode" class="form-control form-control-sm bg-soft-gray"  tabindex='3' value="<?php echo $Code; ?>">
		</div>
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Client Ref No  </label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >			                  
				<input type="text" class="form-control form-control-sm" id="client_ref" name="client_ref" tabindex="6" >
		</div>
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Quotation Print<span style="color: red;"> * </span></label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			<select tabindex="4" class="form-select form-control-sm select2 " id="quot_print_type" name="quot_print_type" tabindex="9" required>
				<option value="1">Non-comprehensive</option>
				<option value="2">Comprehensive</option>
				</select>
		</div>
	</div>
	<div class="form-group row">
		<!-- <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Upload Document <br/>(PDF/PNG/JPEG)</label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
				<input type='file' class="form-control form-control-sm" id="qo_file" name="qo_file" tabindex="7" placeholder="" />	
		</div> -->
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-1 col-form-label">AMC Type <span style="color: red;"> * </span></label>
		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
			<select tabindex="4" class="form-select form-control-sm select2 " id="enquiry_type" name="enquiry_type" tabindex="8" required>
				<option value="2">New products </option>
				<option value="1">Company Products </option>
				<option value="3">Partial Company/Partial New</option>
				</select>
		</div>
		
	</div>
	<h4>Details</h4>
	<div class="form-group row" >
	   <table class="table table-bordered table-hover" id="tab_logic">
			<thead>
				<tr>
					<th>Description</th> 
					<th>Brand</th> 
					<!-- <th>Model Name</th>      -->
					<th>Quantity</th>  
					<th>Price</th>  
					<th>Total</th>  
					<th></th>
				</tr>
			</thead>
			<tbody id="mytbbody">
				<tr id='addr0'>
					<td>
						<input type='text' name='prod_id[]' id = "product_id0" class='form-control form-control-sm' tabindex="7">
						<!-- <textarea name='desc[0]' class='form-control form-control-sm'></textarea> -->
					</td>
					<!-- <td>
						<select style="width:100%;" tabindex="3" class="form-select form-control-sm select2" id="brand" name="brand[]" tabindex=1>
							<option value="">Select</option>
							<?php foreach($brand_list as $brand) {?>
							<option value="<?php echo $brand->brand_id ?>"><?php echo $brand->brand_name;?></option>
							<?php } ?>
						</select>
					</td> -->
					<td><input type='text' name='brand[]' id = "brand0" class='form-control form-control-sm'></td>
					<!-- <td><input type='text' name='model[]' id = "model0" class='form-control form-control-sm'></td> -->
					<td><input type='number' name='qty[]' id="qty0" class='form-control form-control-sm'></td>
					<td width='20%'><input type="number" step='0.01' name="price[]" id="price0" class="form-control"  onkeyup="calculate_total('0')"  tabindex='9' required></td>
					<td width='20%'><input type="number" name="total[]" id="total0"  class="form-control subItemAmt" readonly required></td>
					<td><a title='Delete' class='btn btn-sm bg-orange remove_row'><span class='fa fa-trash'></span></a></td>
				</tr>
			</tbody>
		</table>
	</div>

		
		
	<div class="form-group row">
		    <label class="col-xs-12 col-sm-3 col-md-1 col-lg-1 col-form-label">SubTot</label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		     	 <input type="text" id='sub_total' name='sub_total' readonly class="form-control form-control-sm" value="0" tabindex=12>
		    </div>
				<label class="col-xs-12 col-sm-1 col-md-1 col-lg-1 col-form-label">AMC Dis:</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-1">
			      <input type="number" name="amc_discount" id="amc_discount" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value=0 tabindex=7>
		      </div>
			<label class="col-xs-12 col-sm-1 col-md-1 col-lg-1 col-form-label">Dis.%:</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-1">
			      <input type="number" name="discount" id="discount" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value=0 tabindex=7>
		      </div>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-1">
			      <input type="number" step="0.01" name="discount_amt" id="discount_amt" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value='0' tabindex=8>
		     </div>
	     	   
		    <label class="col-xs-12 col-sm-2 col-md-2  col-lg-2 col-form-label">Total before VAT</label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		       <input type="text" id='total_before_vat' name='total_before_vat' readonly class="form-control form-control-sm" value="0" >
		      </div>
		</div>
		<hr class='bg-primary'></hr>
		<div class="form-group row">
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">VAT (<?php echo $vat_percent?>%) 
		    <input type='checkbox' id='vatbox' value='1' checked onclick='check_vat_option()' /></label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		      <input type="text" id='vat_amt' name='vat_amt' class="form-control form-control-sm" readonly="TRUE" value="0" readonly>
		      <input type="hidden" id='vat_percent' name='vat_percent' class="form-control" value="<?php echo $vat_percent;?>" >
	        </div>
			<!-- <label class="col-xs-12 col-sm-2 col-md-2 col-lg-1 col-form-label">Select Currency<span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
				<select tabindex="14" class="form-select form-control-sm select2" id="currency_id" name="currency_id" required onchange="get_currency_conversion()" style='width:160px'>
				<option value="">Select currency</option>
				<?php foreach($currency_list as $s) {?>
					<option value="<?php echo $s->id.'@'.$s->rate.'@'.$s->currabrev; ?>"><?php echo $s->country.' '.$s->currabrev;?></option>
				<?php } ?>
				</select>
				<input type="hidden" id='cid' name='cid' >
				<input type="hidden" id='crate' name='crate' value='0'>
		    </div> -->
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Grand Total <span id='currabrev'></span><span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		      <input type="text" id='grand_total' name='grand_total' readonly class="form-control form-control-sm"  value="0" required>
		    </div>
		</div>
		
		<div class="form-group row">
			<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Terms and Exclusion:</label> 
			<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
			<textarea class="form-control" id="exclusion_terms" name="exclusion_terms" rows="4" placeholder="">
</textarea>   
				</div>       
		</div>
		<div class="form-group row">
			<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Scope of Work:</label>
			<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
				<textarea class="form-control" id="scope_work" name="scope_work" rows="4" placeholder=""></textarea>          
			</div>
		</div>
        <div class="form-group row">   
		<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Payment Term:</label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
				<textarea class="form-control" id="term1" name="term1" rows="4" placeholder=""> </textarea> 
				
		    </div>
		</div>
		<div class="form-group row">   
		<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Regarding the PPM & Reactive Calls:</label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
			<textarea class="form-control" id="ppm_details" name="ppm_details" rows="4" placeholder=""></textarea>
		    </div>
		</div>
		<hr>
		<div class="form-group row">
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Validity:</label>
			<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
				<input type="text" class="form-control form-control-sm" list="validity"  name="validity" value="15 days from quotation date"/>
			
			</div>
		
		</div>
		<!-- <div class="form-group row">
			<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Select Company</label>
			<div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
				<select class="form-select form-control-sm select2" id="cmp_id" name="cmp_id">
					<option value="">Select</option>
					<option selected value="1">Dexion</option>
				</select>
			</div>
		</div> -->
		<h6>Contact Person Details</h6>
		<br/>
		<div class="form-group row">
    <label class="col-md-1 control-label">Name</label>
    <div class="col-md-3">
        <input id="cp_name" name="cp_name"
               type="text"
               class="form-control form-control-sm">
    </div>

    <label class="col-md-1 control-label">Mobile</label>
    <div class="col-md-3">
        <input id="cp_mobile" name="cp_mobile"
               type="text"
               class="form-control form-control-sm">
    </div>

    <label class="col-md-1 control-label">Email</label>
    <div class="col-md-3">
        <input id="cp_email" name="cp_email"
               type="email"
               class="form-control form-control-sm">
    </div>
</div>


		<div class="col-sm-10">
		<button type="submit"  tabindex="22"  id="add" class="btn btn-primary m-b-0">Create Quotation</button>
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
$(document).ready(function() {


 $('#customer_id').select2({
            placeholder: "-- Select Customer --",
            allowClear: true,
            width: '100%'
        });


 /* ==========================================================
           2. AJAX: LOAD NEW CUSTOMER MODAL
        ========================================================== */
        $('.view-employees').on('click', function(e) {
            e.preventDefault();
            $('#modal-body-content').html("Loading...");
            $('#myModal').modal('show');
            $.ajax({
                url: "<?= base_url('index.php/Ajax/add_new_customer') ?>",
                type: "POST",
                success: function(response) {
                    $('#modal-body-content').html(response);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", xhr.responseText);
                    alert("AJAX error: " + error);
                }
            });
        });

 /* ==========================================================
           3. BRANCH → CUSTOMER FILTER
        ========================================================== */
        $('#branch').on('change', function() {
            const branch_id = $(this).val();
            const $customer = $('#customer_id');
            $customer.empty().append('<option value="">-- Select Customer --</option>');
            if (branch_id) {
                $.ajax({
                    url: '<?= base_url("index.php/Company/get_customers_by_branch") ?>',
                    type: 'POST',
                    data: {
                        branch_id
                    },
                    dataType: 'json',
                    success: function(data) {
                        $.each(data, function(_, customer) {
                            $customer.append(`<option value="${customer.customer_id}">
                            ${customer.customer_name} (${customer.customer_code}) → ${customer.contact_number}
                        </option>`);
                        });
                        $customer.trigger('change');
                    }
                });
            }
        });

    var i = 1; 

	$(document).keypress(function(event) {
		if (event.which == 13) {
		    if ($(event.target).is('input, select')) {
		        event.preventDefault();
		    }
		}
	    });

	$(document).on('keyup', 'input[name^="price"]', function(event) {
    if (event.which === 13) { // Enter key
        event.preventDefault(); // Prevent form submission

        var currentRow = $(this).closest('tr'); // Get the closest table row
        addNewRow(); // Add new row

        // Optionally, you can focus the first input in the new row
        $('#addr' + i + ' input:first').focus();
    }
});
function addNewRow(row) {

    var brandOptions = `<?php echo $brandOptions; ?>`;

    // Construct the HTML content for the new row
    var newRowHtml = `
                <tr id="addr${i}">
                    <td><input type="text" id="prod_id${i}" name="prod_id[]" class="form-control form-control-sm"></td>
                    <td><input type="text" id="brand${i}" class="form-control form-control-sm" name="brand[]"></td>
                    <td><input type="number" id="qty${i}" class="form-control form-control-sm" name="qty[]"></td>
					<td width='20%'><input type="number" step='0.01' name="price[]" id="price${i}" class="form-control"  onkeyup="calculate_total('${i}')"  tabindex='9' required></td>
					<td width='20%'><input type="number" name="total[]" id="total${i}"  class="form-control subItemAmt" readonly required></td>
                    <td><a title="Delete" class="btn btn-sm bg-orange remove_row"><span class="fa fa-trash"></span></a></td>
                </tr>`;

    // Append the new row to the table body
    $('#mytbbody').append('<tr id="addr' + i + '">' + newRowHtml + '</tr>');
	$('.select2').select2();
    i++;

}


    $(document).on("click", ".remove_row", function() {
        var rowId = $(this).closest("tr").attr("id");
        $("#" + rowId).remove();
    });
});

   function get_customer_info() 
 {
   	var customer_id = document.getElementById("customer_id").value;
	if(customer_id=='new')
	{		
		document.getElementById("cust_div").style.display = "block";
		document.getElementById("customer_name").required = true;
	}
	else
	{
		document.getElementById("customer_name").required = false;
		document.getElementById("cust_div").style.display = "none";
		get_invoice_list();
    }
	
 }   

  function get_div_active()
{
	var enq_type=$("#enquiry_type").val();
	var cust_id = $("#customer_id").val();
	if (enq_type != 2){
		$.ajax({
			type: "POST",
			url:"<?php echo base_url()?>index.php/Ajax/get_invoices_of_customer",
			data: {cust_id:cust_id} ,
			success: function(msg){	       	
			document.getElementById('enq_form').innerHTML=msg;
			$('.select2').select2();
			}
		});
	}
}

function get_product_description(append_id)
{
	var pcode= $('#order_code'+append_id).val();
	var newStr = pcode.replaceAll(',','');
	$('#pcode'+append_id).val(newStr);
	$.ajax
	({
		url: "<?php echo site_url('Product/get_product_description'); ?>",
		type: 'POST',
		data: {post_id: pcode },
		success: function(msg) {
			if(msg!=0)
			{
				//alert(msg);
				$('#desc'+append_id).val(msg);
				
			}
			else
			{
				alert('Match not found');
			}
		}
	});
}

function get_enquiry_info()
{
	var enq_id=$("#enq_id").val();
	var rev_version=1;	
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_enquiry_items_for_enq",
        data: {enq_id:enq_id, rev_version:1} ,
        success: function(msg){	       	
		document.getElementById('mytbbody').innerHTML=msg;
	     }
	});
}

function get_invoice_list(){
	var cust_id= document.getElementById("customer_id").value;
	
	$.ajax
	({
		url: "<?php echo site_url('Ajax/ajax_get_inv_list'); ?>",
		type: 'POST',
		data: {cust_id: cust_id},
		success: function(msg) {
			var supp = document.getElementById("inv_no");
			supp.innerHTML = "<option value=''>Select</option>"; // Clearing inner HTML and adding default option

			var invoice = JSON.parse(msg);

			// Create new option element for the single invoice
			var optionElement = document.createElement("option");
			optionElement.value = invoice.invoice_id;
			optionElement.text = invoice.invoice_code;
			supp.appendChild(optionElement);
		}
	});

}

function populateProductOptions() {
	var enq_type=$("#enquiry_type").val();
  	var productDropdown = document.getElementById("prd_type");
  var selectedOption = mainDropdown.value;

  // Clear existing options
  secondaryDropdown.innerHTML = "";
  $.ajax
	({
		url: "<?php echo site_url('Ajax/ajax_get_subcategory'); ?>",
		type: 'POST',
		data: {cat:selectedOption},
		success: function(msg) {
			var options = JSON.parse(msg);
			$("#prd_type").append('<option value="">Select</option>');
			for (var obj of options) {
				$("#prd_type").append('<option value="' + obj.category_id + '">' + obj.category_name + '</option>');
			}
		// 	msg.forEach(function(obj) {
    	// console.log("Name: " + obj.category_id );
		// 	});
				
		}
	});
  
  }

  function calculate_total(append_id)
{
	
	var price 	 = parseFloat(document.getElementById("price"+append_id).value);
	var quantity = parseFloat(document.getElementById("qty"+append_id).value);
	
	var total 	 = price*quantity;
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
	if (document.getElementById("amc_discount").value>0){
		var amc_discount = parseFloat(document.getElementById("amc_discount").value).toFixed(2)
	}
	else{
		var amc_discount =0;
	}
		
	if(document.getElementById("discount").value==0)
	 	var discount=0;
	 else
	 {
	 	var discount_per = parseFloat(document.getElementById("discount").value/100);
	 	var discount= i_total*discount_per;
	 	document.getElementById("discount_amt").value= parseFloat(discount).toFixed(2);
	 }
	 var discount= document.getElementById("discount_amt").value;
	 var total_before_vat = i_total-amc_discount-discount;
	
	document.getElementById("total_before_vat").value= parseFloat(total_before_vat).toFixed(2);


	var vat_percent= document.getElementById("vat_percent").value;
	var vat_per= parseFloat(vat_percent/100);
   	var calVatAmt = parseFloat(total_before_vat*vat_per);
	document.getElementById("vat_amt").value= parseFloat(calVatAmt).toFixed(2);
   	var grand_total = parseFloat(calVatAmt+total_before_vat);
	
	var crate=1;
	var grand_total = parseFloat(grand_total*crate);
	document.getElementById("grand_total").value= parseFloat(grand_total).toFixed(2);
}

function check_vat_option()
{
	var checkBox = document.getElementById("vatbox");
	var vat_percent="<?php echo $vat_percent?>";
	if (checkBox.checked == true){
		$("#vat_percent").val(vat_percent);		
		calculate_grand_total();
	 	
	} else {
	 
		$("#vat_percent").val(0);
	 	document.getElementById("vat_amt").value=0.00;
		calculate_grand_total();
	}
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
	calculate_grand_total();
}

 
function copy_billing_address()
{
	var checkBox = document.getElementById("copy_address");
	// If the checkbox is checked, display the output text
	if (checkBox.checked == true){
		var billing_addr1 = document.getElementById("billing_addr1").value;
		var billing_city = document.getElementById("billing_city").value;
		var billing_state = document.getElementById("billing_state").value;
		var billing_po = document.getElementById("billing_po").value;
		var billing_country = document.getElementById("billing_country").value;
		
	 	document.getElementById("shipping_addr1").value=billing_addr1;
	 	document.getElementById("shipping_city").value=billing_city;
	 	document.getElementById("shipping_state").value=billing_state;
	 	document.getElementById("shipping_po").value=billing_po;
	 	document.getElementById("shipping_country").value=billing_country;
	 	
	} else {
	 
	 	document.getElementById("shipping_addr1").value='';
	 	document.getElementById("shipping_city").value='';
	 	document.getElementById("shipping_state").value='';
	 	document.getElementById("shipping_po").value='';
	 	document.getElementById("shipping_country").value='';
	}
}

function get_trading_product_info(append_id)
{
	var product_id= document.getElementById("product_id"+append_id).value;
	if(product_id!='')
	{
	$.ajax
	({
		url: "<?php echo site_url('Product/ajax_get_product_details'); ?>",
		type: 'POST',
		data: {product_id: product_id },
		dataType: "json",
		success: function(msg) {
				document.getElementById("desc"+append_id).value=msg.item_desc;
		}
	});
	}
	else
	{
		document.getElementById("desc"+append_id).value='';
	}
}

  
</script>
