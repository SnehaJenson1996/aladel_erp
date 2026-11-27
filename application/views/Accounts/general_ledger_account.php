<div class="x_panel">
 

  <div class="x_content">
    <br />
    <form id="gen_ledger" method="post" 
          action="<?php echo base_url().'index.php/Accounts/add_general_ledger_records'; ?>" 
          class="form-horizontal form-label-left">

      <!-- Branch -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Branch <span class="required">*</span></label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select name="branch_id" id="branch_id" class="form-control select2" required>
            <option value="">Select Branch</option>
            <?php foreach ($branch_list as $br) { ?>
              <option value="<?php echo $br->branch_id; ?>"
                <?php echo (!empty($branch_id) && $branch_id == $br->branch_id) ? 'selected' : ''; ?>>
                <?php echo $br->branch_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </div>

      <!-- Account Type -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="account_type">
          Account Type <span class="required">*</span>
        </label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select class="form-control select2" id="account_type" name="account_type">
            <option value="">Please select account type</option>
            <option value="CUS">Customer / Sundry Debtors</option>
            <option value="SUPP">Vendor / Supplier / Sundry Creditors</option>
            <option value="OTHER">Others</option>
          </select>
        </div>
      </div>

      <!-- Account Name (Others) -->
      <div class="form-group row" id="show_other">
        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ac_name">
          Account Name <span class="required">*</span>
        </label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <input type="text" id="ac_name" name="ac_name" placeholder="Account Name" class="form-control col-md-7 col-xs-12">
        </div>
      </div>

      <!-- Select Customer -->
      <div class="form-group row" id="show_visitor" style="display: none;">
        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="inward_from_cus">
          Select Customer <span class="required">*</span>
        </label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select name="CUS" id="inward_from_cus" class="form-control select2">
            <option value="">Select Customer</option>
            <?php foreach($customer_records as $row) { ?>
              <option value="<?php echo $row->occu_name.','.$row->occupier_id; ?>">
                <?php echo $row->occu_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </div>

      <!-- Select Vendor / Supplier -->
      <div class="form-group row" id="show_vendor" style="display: none;">
        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="inward_from_supp">
          Select Vendor / Supplier <span class="required">*</span>
        </label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select name="SUPP" id="inward_from_supp" class="form-control select2">
            <option value="">Select Vendor</option>
            <?php foreach($supplier_records as $row) { ?>
              <option value="<?php echo $row->supp_name.','.$row->supp_id; ?>">
                <?php echo $row->supp_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </div>

    
   <!-- Account Group -->
    <div class="form-group row">
      <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ac_group">
        Account Group <span class="required">*</span>
      </label>
      <div class="col-md-6 col-sm-6 col-xs-12">
        <select name="ac_group" id="ac_group" class="form-control select2">
          <option value="">Select Group</option>
          <?php foreach($account_records as $row) { ?>
            <option value="<?php echo $row->group_no; ?>" 
                    data-parent="<?php echo $row->parent_group; ?>" 
                    data-sno="<?php echo $row->sno; ?>">
              <?php echo $row->group_name; ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>

    <!-- Cost Center Applicable Toggle -->
    <div class="form-group row">
      <label class="control-label col-md-3 col-sm-3 col-xs-12">
        Cost Centers Applicable? <span class="required">*</span>
      </label>
      <div class="col-md-6 col-sm-6 col-xs-12">
        <div class="btn-group" data-toggle="buttons">
          <label class="btn btn-default active" id="cc_no_lbl">
            <input type="radio" name="cost_center_applicable" id="cc_no" value="NO" checked required> No
          </label>
          <label class="btn btn-default" id="cc_yes_lbl">
            <input type="radio" name="cost_center_applicable" id="cc_yes" value="YES" required> Yes
          </label>
        </div>
      </div>
    </div>

      <!-- Opening Balance -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="opening_bal">
          Opening Balance
        </label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <input type="number" step="0.01" id="opening_bal" name="opening_bal" placeholder="0.00" class="form-control col-md-7 col-xs-12">
        </div>
      </div>

      <!-- Dr/Cr Type -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="dr_cr_type">
          Opening Balance Type
        </label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select id="dr_cr_type" name="dr_cr_type" class="form-control select2">
            <option value="">Select Dr/Cr Type</option>
            <option value="Cr">Cr</option>
            <option value="Dr">Dr</option>
          </select>
        </div>
      </div>

      

      <div class="ln_solid"></div>

      <!-- Buttons -->
      <div class="form-group row">
        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
          <button type="submit" name="add" class="btn btn-success">Submit</button>
          <a target="_blank" href="<?php echo base_url().'index.php/Accounts/view_account_group_form'; ?>" class="btn btn-primary">
            Create Group
          </a>
          <button type="reset" class="btn btn-danger">Reset</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Flag to prevent AJAX check loops during programmatically triggered resets
var isResetting = false;

$(document).ready(function () {
// Auto-toggle Cost Center based on Account Group selection
  $('#ac_group').on('change', function () {
    var selectedOption = $(this).find('option:selected');
    var groupNo = parseInt($(this).val());
    var parentGroup = parseInt(selectedOption.attr('data-parent'));
    var sno = parseInt(selectedOption.attr('data-sno'));

    // Base Group Nos for Income & Expenses from database
    // 3: Income, 4: Expense, 9: Direct Exp, 10: Direct Inc, 11: Indirect Exp, 12: Indirect Inc, 13: Purchase, 14: Sales
    var costCenterParentIDs = [3, 4, 9, 10, 11, 12, 13, 14, 37, 39, 40, 41, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68];

    // Check if group belongs to Income (sno=3) or Expense (sno=4) branch
    if (sno === 3 || sno === 4 || costCenterParentIDs.includes(groupNo) || costCenterParentIDs.includes(parentGroup)) {
      setCostCenterToggle('YES');
    } else {
      setCostCenterToggle('NO');
    }
  });

  function setCostCenterToggle(state) {
    if (state === 'YES') {
      $('#cc_yes').prop('checked', true);
      $('#cc_yes_lbl').addClass('active btn-primary').removeClass('btn-default');
      $('#cc_no_lbl').removeClass('active btn-primary').addClass('btn-default');
    } else {
      $('#cc_no').prop('checked', true);
      $('#cc_no_lbl').addClass('active btn-primary').removeClass('btn-default');
      $('#cc_yes_lbl').removeClass('active btn-primary').addClass('btn-default');
    }
  }
    // 1. Initialize Select2
    $('.select2').select2({
        width: '100%',
        placeholder: "Select",
        allowClear: true
    });

    // 2. Initialize Form Validation
    $('#gen_ledger').validate({
        ignore: [], 
        rules: {
            branch_id: { required: true },
            account_type: { required: true },
            ac_group: { required: true },
            opening_bal: { number: true }
        },
        messages: {
            branch_id: "Please Select Branch",
            account_type: "Please Select Account type",
            ac_group: "Please Select Account Group"
        },
        highlight: function(element) {
            $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
        },
        unhighlight: function(element) {
            $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
        },
        errorElement: 'span',
        errorClass: 'help-block',
        errorPlacement: function(error, element) {
            if (element.hasClass('select2-hidden-accessible')) {
                error.insertAfter(element.next('.select2-container'));
            } else {
                error.insertAfter(element);
            }
        }
    });

    // 3. Bind Account Type Selection
    $('#account_type').on('change', function () {
        var acc_type = $(this).val();
        show_list_div(acc_type);
    });

    // 4. Bind Dropdown Checks
    $('#inward_from_cus, #inward_from_supp').on('change', function () {
        if (isResetting) return; // Prevent AJAX call during dynamic UI reset
        check_account_name_exist(this);
    });

    // 5. Bind Manual Text Input Check
    $('#ac_name').on('blur change', function () {
        if (isResetting) return;
        check_account_name_exist(this);
    });
});

// Dynamic Toggle Function
function show_list_div(acc_type) {
    // Enable resetting flag
    isResetting = true;

    // Hide all dynamic container rows
    $("#show_visitor, #show_vendor, #show_other").hide();

    // Safely reset values
    $('#inward_from_cus').val('').trigger('change.select2');
    $('#inward_from_supp').val('').trigger('change.select2');
    $('#ac_name').val('');

    // Safely update validation rules
    if ($("#ac_name").length) {
        try { $("#ac_name").rules("remove", "required"); } catch(e){}
    }
    if ($("#inward_from_cus").length) {
        try { $("#inward_from_cus").rules("remove", "required"); } catch(e){}
    }
    if ($("#inward_from_supp").length) {
        try { $("#inward_from_supp").rules("remove", "required"); } catch(e){}
    }

    // Toggle target container row & add required rule
    if (acc_type === 'CUS') {
        $("#show_visitor").show();
        $("#inward_from_cus").rules("add", { 
            required: true, 
            messages: { required: "Please select a customer" } 
        });
    } else if (acc_type === 'SUPP') {
        $("#show_vendor").show();
        $("#inward_from_supp").rules("add", { 
            required: true, 
            messages: { required: "Please select a vendor" } 
        });
    } else if (acc_type === 'OTHER') {
        $("#show_other").show();
        $("#ac_name").rules("add", { 
            required: true, 
            messages: { required: "Please enter account name" } 
        });
    }

    // Disable resetting flag
    isResetting = false;
}

// AJAX Existence Check
function check_account_name_exist(element) {
    var rawValue = $(element).val();
    if (!rawValue) return;

    var accountName = rawValue.includes(',') ? rawValue.split(',')[0].trim() : rawValue.trim();
    if (accountName === "") return;

    $.ajax({
        url: "<?php echo site_url('Accounts/check_account_name_exist'); ?>",
        type: 'POST',
        dataType: "json",
        data: { ac_name: accountName },
        success: function(msg) {
            if (msg != 0) {
                alert("Account Name '" + accountName + "' already exists.");
                
                isResetting = true;
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).val('').trigger('change.select2');
                } else {
                    $(element).val('');
                }
                isResetting = false;
            }
        }
    });
}
</script>