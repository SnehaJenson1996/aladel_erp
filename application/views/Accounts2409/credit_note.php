<div class="x_panel">
  <div class="x_title">
    <h2>Credit Note Entry <small>Add / Manage Credit Notes</small></h2>
    <div class="clearfix"></div>
  </div>

  <div class="x_content">
    <form class="form-horizontal form-label-left" 
          action="<?php echo base_url().'index.php/accounts/add_credit_note'; ?>" 
          id="receipt" method="post" name="receipt">
      
      <!-- Row: Date -->
      <div class="form-group row">
        <label class="col-md-2 col-sm-3 col-form-label">Select Date <span class="text-danger">*</span></label>
        <div class="col-md-3 col-sm-6">
          <div class="input-group date datepicker1">
            <input type="text" class="form-control form-control-sm datepicker1" 
                   id="v_date" name="v_date" 
                   value="<?php echo date('d-m-Y'); ?>" required tabindex="1">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
          </div>
        </div>
 <label class="control-label col-md-2 col-sm-3 col-xs-12">
      Branch <span class="required">*</span>
    </label>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <select id="branch_id" name="branch_id" class="form-control form-control-sm select2" required>
        <option value="">Select Branch</option>
        <?php foreach($branch_list as $b) { ?>
          <option value="<?php echo $b->branch_id; ?>">
            <?php echo $b->branch_name; ?>
          </option>
        <?php } ?>
      </select>
    </div>
  </div>
  <div class="form-group row">
    <label class="col-md-2 col-sm-3 col-form-label">
        Invoice 
    </label>
    <div class="col-md-4 col-sm-6">
      <select id="invoice_id"
        name="invoice_id"
        class="form-control select2"
        onchange="get_invoice_details()">

    <option value="">Select Invoice</option>

    <?php foreach($invoice_list as $row){ ?>
        <option value="<?= $row->invoice_id; ?>">
            <?= $row->invoice_code; ?> - <?= $row->customer_name; ?>
        </option>
    <?php } ?>

</select>
</div>
</div>

 <!-- Return Items Table (Hidden by default using d-none & aligned perfectly with Dr/Cr tables) -->
        <div class="form-group row d-none" id="return_items_wrapper">
            <div class="col-md-1"></div>
            <div class="col-md-10">
                <label class="control-label" style="font-weight: bold; margin-bottom: 10px; display: block; color: #464a4c;">Return Items</label>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Product</th>
                            <th>Invoice Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Return Qty</th>
                        </tr>
                    </thead>
                    <tbody id="return_items">
                    </tbody>
                </table>
            </div>
        </div>


      <!-- Debit Table -->
      <div class="form-group row">
        <div class="col-md-12">
          <h4>Debit Accounts (Dr)</h4>
          <table class="table table-bordered table-hover" id="dr_table">
            <thead class="thead-light">
              <tr>
                <th>Debit Account</th>
                <th>Amount</th>
                <th>Balance</th>
              </tr>
            </thead>
            <tbody id="dr_body">
              <tr id="dr_addr0">
                <td>
                  <select class="form-control form-control-sm select2" 
                          id="debtor0" name="debtor[]" 
                          onchange="get_account_balance(0,'dr')" required>
                    <option value="">Select</option>
                    <?php foreach($sundry_detors_records as $row) { ?>
                      <option value="<?php echo $row->account_id; ?>">
                        <?php echo $row->account_name; ?>
                      </option>
                    <?php } ?>
                  </select>
                   <a href="javascript:void(0);"
       onclick="openCreateAccountModal(0, 'dr')"
       style="font-size:12px; color:#337ab7;">
        Create New Account +
    </a>
                </td>
                <td>
                  <input type="number" step="0.01" min="0" 
                         name="dr_amount[]" id="dr_amount0" 
                         class="form-control form-control-sm debit_sum" 
                         onkeyup="calculate_grand_total()" required>
                </td>
                <td><label id="set_balancedr0"></label></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Credit Table -->
      <div class="form-group row">
        <div class="col-md-12">
          <h4>Credit Accounts (Cr)</h4>
          <table class="table table-bordered table-hover" id="cr_table">
            <thead class="thead-light">
              <tr>
                <th>Credit Account</th>
                <th>Amount</th>
                <th>Balance</th>
              </tr>
            </thead>
            <tbody id="cr_body">
              <tr id="cr_addr0">
                <td>
                  <select class="form-control form-control-sm select2" 
                          id="creditor0" name="creditor[]" 
                          onchange="get_account_balance(0,'cr')" required>
                    <option value="">Select</option>
                    <?php foreach($credit_records as $row) { ?>
                      <option value="<?php echo $row->account_id; ?>">
                        <?php echo $row->account_name; ?>
                      </option>
                    <?php } ?>
                  </select>
                   <a href="javascript:void(0);"
       onclick="openCreateAccountModal(0, 'cr')"
       style="font-size:12px; color:#337ab7;">
        Create New Account +
    </a>
                </td>
                <td>
                  <input type="number" step="0.01" min="0" 
                         name="cr_amount[]" id="cr_amount0" 
                         class="form-control form-control-sm credit_sum" 
                         onkeyup="calculate_grand_total()" required>
                </td>
                <td><label id="set_balancecr0"></label></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
       <!-- VAT Settings Row -->
        <div class="form-group row">
            <div class="col-md-1"></div>
            <label class="col-sm-2 control-label">VAT (5%)</label>
            <div class="col-sm-2">
                <input type="checkbox" id="apply_vat" name="apply_vat" value="1" onchange="calculate_grand_total()">
            </div>
            <label class="col-sm-2 control-label">VAT Amount</label>
            <div class="col-sm-3">
                <input type="text" id="vat_amount" name="vat_amount" class="form-control bg-soft-gray" value="0.00" readonly>
            </div>
        </div>

      <!-- Totals -->
      <div class="form-group row">
        <label class="col-md-2 col-form-label">Debit Total</label>
        <div class="col-md-3">
          <input type="text" id="debit_total" name="debit_total" 
                 class="form-control bg-light" readonly>
        </div>

        <label class="col-md-2 col-form-label">Credit Total</label>
        <div class="col-md-3">
          <input type="text" id="credit_total" name="credit_total" 
                 class="form-control bg-light" readonly>
        </div>
      </div>

      <!-- Narration -->
      <div class="form-group row">
        <label class="col-md-2 col-form-label">Narration</label>
        <div class="col-md-8">
          <textarea class="form-control" id="narration" name="narration" rows="3"></textarea>
        </div>
      </div>

      <!-- Hidden Fields & Actions -->
      <div class="ln_solid"></div>
      <div class="form-group row">
        <div class="col-md-12 text-center">
          <input type="hidden" id="vtime" name="vtime" value="<?php echo date('h:i:s'); ?>" />
          <input type="hidden" id="invoiceID" name="invoiceID" />
          <input type="hidden" id="check_dr_id" name="check_dr_id" value="" />

          <button type="submit" id="saveBtn" class="btn btn-success" onclick="return check_total();">
            <i class="fa fa-save"></i> Save
          </button>
          <button type="reset" class="btn btn-secondary">
            <i class="fa fa-refresh"></i> Reset
          </button>
        </div>
      </div>

       <div class="modal fade" id="invoiceItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Select Invoice Items</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Rate</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody id="invoiceItemBody">
                    </tbody>

                </table>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-primary"
                        onclick="addSelectedItems()">
                    Add Selected Items
                </button>

                <button type="button"
                        class="btn btn-default"
                        data-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>


    </form>
  </div>
</div>

<!-- Create New Account Modal -->
<div class="modal fade" id="createAccountModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="createAccountModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">
                    <span>&times;</span>
                </button>

                <h4 class="modal-title" id="createAccountModalLabel">
                    Create New Account
                </h4>

            </div>

            <form id="createAccountForm">

                <!-- IMPORTANT: Store which row and which side -->
                <input type="hidden"
                       id="create_account_row"
                       name="create_account_row">

                <input type="hidden"
                       id="create_account_type"
                       name="create_account_type">

                       

                <div class="modal-body">

                    <!-- Branch -->
                    <div class="form-group row">

                        <label class="control-label col-md-3">
                            Branch <span class="required">*</span>
                        </label>

                        <div class="col-md-7">

                            <select name="branch_id"
                                    id="new_branch_id"
                                    class="form-control select2"
                                    required>

                                <option value="">Select Branch</option>

                                <?php foreach ($branch_list as $br) { ?>

                                    <option value="<?php echo $br->branch_id; ?>">
                                        <?php echo htmlspecialchars($br->branch_name); ?>
                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                    </div>


                    <!-- Account Type -->
                    <div class="form-group row">

                        <label class="control-label col-md-3">
                            Account Type <span class="required">*</span>
                        </label>

                        <div class="col-md-7">

                            <select class="form-control select2"
                                    id="new_account_type"
                                    name="account_type"
                                    onchange="show_new_account_list(this.value)"
                                    required>

                                <option value="">
                                    Please select account type
                                </option>

                                <option value="CUS">
                                    Customer / Sundry Debtors
                                </option>

                                <option value="SUPP">
                                    Vendor / Supplier / Sundry Creditors
                                </option>

                                <option value="OTHER">
                                    Others
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- Other Account -->
                    <div class="form-group row"
                         id="new_show_other"
                         style="display:none;">

                        <label class="control-label col-md-3">
                            Account Name <span class="required">*</span>
                        </label>

                        <div class="col-md-7">

                            <input type="text"
                                   id="new_ac_name"
                                   name="ac_name"
                                   class="form-control"
                                   placeholder="Account Name">

                        </div>

                    </div>


                    <!-- Customer -->
                    <div class="form-group row"
                         id="new_show_customer"
                         style="display:none;">

                        <label class="control-label col-md-3">
                            Select Customer <span class="required">*</span>
                        </label>

                        <div class="col-md-7">

                            <select name="CUS"
                                    id="new_customer"
                                    class="form-control select2">

                                <option value="">
                                    Select Customer
                                </option>

                                <?php foreach ($customer_records as $row) { ?>

                                    <option value="<?php echo htmlspecialchars($row->occu_name . ',' . $row->occupier_id); ?>">
                                        <?php echo htmlspecialchars($row->occu_name); ?>
                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                    </div>


                    <!-- Supplier -->
                    <div class="form-group row"
                         id="new_show_supplier"
                         style="display:none;">

                        <label class="control-label col-md-3">
                            Select Vendor / Supplier <span class="required">*</span>
                        </label>

                        <div class="col-md-7">

                            <select name="SUPP"
                                    id="new_supplier"
                                    class="form-control select2">

                                <option value="">
                                    Select Supplier
                                </option>

                                <?php foreach ($supplier_records as $row) { ?>

                                    <option value="<?php echo $row->supplier_id; ?>">
                                        <?php echo htmlspecialchars($row->supplier_name); ?>
                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                    </div>


                    <!-- Account Group -->
                    <div class="form-group row">

                        <label class="control-label col-md-3">
                            Account Group
                        </label>

                        <div class="col-md-7">

                            <select name="ac_group"
                                    id="new_ac_group"
                                    class="form-control select2">

                                <option value="">
                                    Select Account Group
                                </option>

                                <?php foreach ($account_records as $row) { ?>

                                    <option value="<?php echo $row->group_no; ?>">
                                        <?php echo htmlspecialchars($row->group_name); ?>
                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                    </div>


                    <!-- Opening Balance -->
                    <div class="form-group row">

                        <label class="control-label col-md-3">
                            Opening Balance
                        </label>

                        <div class="col-md-7">

                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   id="new_opening_bal"
                                   name="opening_bal"
                                   class="form-control"
                                   value="0">

                        </div>

                    </div>


                    <!-- Opening Balance Type -->
                    <div class="form-group row">

                        <label class="control-label col-md-3">
                            Opening Balance Type
                        </label>

                        <div class="col-md-7">

                            <select id="new_dr_cr_type"
                                    name="dr_cr_type"
                                    class="form-control select2">

                                <option value="">
                                    Select Dr/Cr Type
                                </option>

                                <option value="Dr">
                                    Dr
                                </option>

                                <option value="Cr">
                                    Cr
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- Footer -->
                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                            id="createAccountBtn"
                            class="btn btn-success">

                        <i class="fa fa-save"></i>
                        Create Account

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
<script>
$(document).ready(function(){
	var i=1;
	$("#dr_add_row").click(function()
	{
	     $('#dr_addr'+i).html("<td><select class='form-select form-control-sm select2 select2Width' id='debtor"+i+"' name='debtor[]' onchange='get_account_balance("+i+",'dr')' requird><option value=''>Select Code</option><?php foreach($sundry_detors_records as $s) {?>  <option value='<?php echo $s->account_id; ?>'><?php echo $s->account_name;?></option><?php } ?></select><br><label id='set_balancedr"+i+"'>Balance</label></td><td><input type='number' step='0.01' name='dr_amount[]' id='dr_amount"+i+"' class='form-control form-control-sm debit_sum' min='0' required onkeyup='calculate_grand_total()'></td><td><a onclick='remove_row_dr("+i+");' id='delete_row1' title='Delete' class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td>");
	    $('#dr_body tr:last').after('<tr id="dr_addr'+(i+1)+'"></tr>');
	      i++; 	     	
	     $('.select2').select2({ width: "220px" });
	});
	$("#delete_row1").click(function(){
		 if(i>1){
			 $("#dr_addr"+(i-1)).html('');
			 i--;
		 }
	 });
	 
	 var k=1;
	$("#cr_add_row").click(function()
	{
	     $('#cr_addr'+k).html("<td><select class='form-select form-control-sm select2 select2Width' id='debtor"+k+"' name='debtor[]' onchange='get_account_balance("+k+",'dr')' requird><option value=''>Select Code</option><?php foreach($sundry_detors_records as $s) {?>  <option value='<?php echo $s->account_id; ?>'><?php echo $s->account_name;?></option><?php } ?></select><br><label id='set_balancedr"+k+"'>Balance</label></td><td><input type='number' step='0.01' name='dr_amount[]' id='dr_amount"+k+"' class='form-control form-control-sm credit_sum' min='0' required onkeyup='calculate_grand_total()'></td><td><a onclick='remove_row_cr("+k+");' id='delete_row2' title='Delete' class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td>");
	    $('#cr_body tr:last').after('<tr id="cr_addr'+(k+1)+'"></tr>');
	      k++; 	     	
	     $('.select2').select2({ width: "220px" });
	});
	$("#delete_row2").click(function(){
		 if(k>1){
			 $("#cr_addr"+(k-1)).html('');
			 i--;
		 }
	 });
});  


function remove_row_cr(append_id)
{    	 
$('#cr_addr'+append_id).attr("id","cr_addr"+append_id+"x");
$('#cr_addr'+append_id+"x").remove();
}

function get_account_balance(append_id,type)
{
	if(type=='dr')
		tmp='debtor';
	else
		tmp='creditor';

	var account_id=document.getElementById(tmp+append_id).value;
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
function calculate_grand_total()
{
    var debit_amount = 0;
    $('.debit_sum').each(function () {
        debit_amount += parseFloat($(this).val()) || 0;
    });

    var vat_amount = 0;
    if ($('#apply_vat').is(':checked')) {
        vat_amount = debit_amount * 0.05;
    }

    var total_credit = debit_amount + vat_amount;

    $('#vat_amount').val(vat_amount.toFixed(2));
    $('#cr_amount0').val(total_credit.toFixed(2));
    $('#debit_total').val(total_credit.toFixed(2));
    $('#credit_total').val(total_credit.toFixed(2));
}

function check_total()
{
 	var dr_total=$('#debit_total').val();
	var cr_total=$('#credit_total').val();

	 if(parseFloat(cr_total) != parseFloat(dr_total))
	{
	     alert("Both debit total and credit total must match");
	     return false;
	}
}

document.getElementById("receipt").addEventListener("submit", function (e) {

    var btn = document.getElementById("saveBtn");

    // Prevent multiple submissions
    if (btn.disabled) {
        e.preventDefault();
        return false;
    }

    // Disable immediately
    btn.disabled = true;
    btn.innerHTML = "Processing...";

});

$(document).ready(function () {
    $('.select2').select2({
        width: '100%',
        placeholder: "Select",
        allowClear: true
    });
});
    
    function get_invoice_details()
{
    var invoice_id = $('#invoice_id').val();

    if(invoice_id != '')
    {
        // Smoothly reveal table container when selected
        $('#return_items_wrapper').removeClass('d-none');

        $.ajax({
            url: "<?php echo base_url('index.php/Accounts/get_invoice_return_items');?>",
            type: "POST",
            data: {
                invoice_id: invoice_id
            },
            success: function(response)
            {
                $("#return_items").html(response);
            },
            error: function(xhr, status, error)
            {
                console.log("Error:", error);
                console.log(xhr.responseText);
            }
        });
    }
    else
    {
        // Re-hide table container if empty selection made
        $('#return_items_wrapper').addClass('d-none');
        $("#return_items").html('');
    }
}

function update_return_total()
{
    var total = 0;

    $('#return_items input[name="return_product[]"]:checked').each(function(){
        var pid = $(this).val();
        var qty = parseFloat($('input[name="return_qty['+pid+']"]').val()) || 0;
        var price = parseFloat($('input[name="return_price['+pid+']"]').val()) || 0;
        total += qty * price;
    });

    $('#dr_amount0').val(total.toFixed(2));
    calculate_grand_total();
}

function openCreateAccountModal(row, type)
{
    $('#create_account_row').val(row);
    $('#create_account_type').val(type);

    $('#new_account_type').val('').trigger('change');
    $('#new_branch_id').val('').trigger('change');
    $('#new_customer').val('').trigger('change');
    $('#new_supplier').val('').trigger('change');
    $('#new_ac_group').val('').trigger('change');
    $('#new_dr_cr_type').val('').trigger('change');

    $('#new_ac_name').val('');
    $('#new_opening_bal').val('0');

    $('#createAccountModal').modal('show');
}

$(document).ready(function()
{
    // Select2 inside modal
    $('#createAccountModal .select2').select2({
        dropdownParent: $('#createAccountModal'),
        width: '100%'
    });


    $('#createAccountForm').on('submit', function(e)
    {
        e.preventDefault();

        var form = this;

        if (!form.checkValidity()) {
            form.reportValidity();
            return false;
        }

        var $btn = $('#createAccountBtn');

        if ($btn.prop('disabled')) {
            return false;
        }

        $btn.prop('disabled', true)
            .html('<i class="fa fa-spinner fa-spin"></i> Saving...');


        $.ajax({
            url: "<?php echo site_url('Accounts/add_ledger_account'); ?>",
            type: "POST",
            data: $(form).serialize(),
            dataType: "json",

            success: function(response)
            {
                if (response.status === 'success')
                {
                    var row  = $('#create_account_row').val();
                    var type = $('#create_account_type').val();

                    /*
                     * Decide which dropdown to update
                     */
                    var selectId;

                    if (type === 'dr') {
                        selectId = '#debtor' + row;
                    } else {
                        selectId = '#creditor' + row;
                    }


                    /*
                     * Add newly created account
                     */
                    var newOption = new Option(
                        response.account_name,
                        response.account_id,
                        true,
                        true
                    );

                    $(selectId)
                        .append(newOption)
                        .val(response.account_id)
                        .trigger('change');


                    /*
                     * Close modal
                     */
                    $('#createAccountModal').modal('hide');

                    alert('Account created successfully');


                    /*
                     * Reset form
                     */
                    form.reset();

                    $('#new_account_type').val('').trigger('change');
                    $('#new_branch_id').val('').trigger('change');
                    $('#new_customer').val('').trigger('change');
                    $('#new_supplier').val('').trigger('change');
                    $('#new_ac_group').val('').trigger('change');
                    $('#new_dr_cr_type').val('').trigger('change');

                }
                else
                {
                    alert(response.message || 'Account could not be created');
                }
            },

            error: function(xhr)
            {
                console.log(xhr.responseText);
                alert('Error while creating account.');
            },

            complete: function()
            {
                $btn.prop('disabled', false)
                    .html('<i class="fa fa-save"></i> Create Account');
            }
        });

        return false;
    });
});

function show_new_account_list(value)
{
    // Hide all first
    $('#new_show_customer').hide();
    $('#new_show_supplier').hide();
    $('#new_show_other').hide();

    // Remove required attributes
    $('#new_customer').prop('required', false);
    $('#new_supplier').prop('required', false);
    $('#new_ac_name').prop('required', false);

    if (value === 'CUS')
    {
        $('#new_show_customer').show();
        $('#new_customer').prop('required', true);
    }
    else if (value === 'SUPP')
    {
        $('#new_show_supplier').show();
        $('#new_supplier').prop('required', true);
    }
    else if (value === 'OTHER')
    {
        $('#new_show_other').show();
        $('#new_ac_name').prop('required', true);
    }
}

</script>
