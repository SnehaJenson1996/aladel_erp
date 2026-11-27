<div class="x_panel">
  <div class="x_content">
    <br />
    <form id="receipt" name="receipt" method="post" 
          action="<?php echo site_url('accounts/add_receipt_details'); ?>" 
          class="form-horizontal form-label-left">

      <!-- Row 1: Primary Header Info -->
      <div class="form-group row">
        <div class="col-md-2 col-sm-6 col-xs-12">
          <label>Voucher Date <span class="text-danger">*</span></label>
          
            <input type="date" id="v_date" name="v_date" value="<?php echo date('d-m-Y'); ?>" class="form-control" required>
           
        </div>
        
        <div class="col-md-2 col-sm-6 col-xs-12">
          <label>Branch <span class="text-danger">*</span></label>
          <select id="branch_id" name="branch_id" class="form-control select2" required>
            <option value="">Select Branch</option>
            <?php foreach($branch_list as $b) { ?>
              <option value="<?php echo $b->branch_id; ?>"><?php echo $b->branch_name; ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6 col-sm-12 col-xs-12">
          <label>Received From (Customer / Debtor Account) <span class="text-danger">*</span></label>
          <select id="debtor" name="debtor" class="form-control select2" onchange="get_invoice_list()" required>
            <option value="">Select Customer Account</option>
            <?php foreach($receipt_Creditors as $s) { ?>
              <option value="<?php echo $s->account_id; ?>" data-customer-id="<?php echo $s->customer_id; ?>">
                <?php echo $s->account_name; ?>
              </option>
            <?php } ?>
          </select>
          <input type="hidden" name="customer_id" id="customer_id">
        </div>
      </div>

      <!-- Row 2: Mode & Payment Details -->
      <div class="form-group row bg-light p-2 rounded" style="background-color: #f7f9fa; border: 1px solid #e9ecef; margin: 0 0 15px 0;">
        <div class="col-md-4 col-sm-6 col-xs-12">
          <label>Payment Mode <span class="text-danger">*</span></label>
          <select id="transaction_type" name="transaction_type" class="form-control select2" onchange="toggleTransactionFields()" required>
            <option value="">Select Mode</option>
            <option value="cash">Cash</option>
            <option value="cheque">Cheque</option>
            <option value="etransfer">E-Transfer / UPI / NEFT</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div class="col-md-4 col-sm-6 col-xs-12" id="transaction_fields" style="display: none;">
          <label id="transaction_label">Reference / Instrument No</label>
          <input type="text" id="transaction_no" name="transaction_no" class="form-control" placeholder="Ref / Cheque / UTR No">
        </div>

        <div class="col-md-4 col-sm-6 col-xs-12">
          <label>Instrument Date</label>
          <div class="input-group date datepicker1">
            <input type="text" id="instrument_bank_date" name="instrument_bank_date" value="<?php echo date('d-m-Y'); ?>" class="form-control">
            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
          </div>
        </div>
      </div>
<!-- Row 1.5: Multi-Currency Selection -->
<!-- Row 1.5: Dynamic Multi-Currency Selection -->
<div class="form-group row bg-white p-2 border rounded mb-3">
  <div class="col-md-3 col-sm-6 col-xs-12">
    <label>Voucher Currency <span class="text-danger">*</span></label>
    <select id="currency_id" name="currency_id" class="form-control select2" onchange="updateExchangeRate()" required>
      <option value="">Select Currency</option>
      <?php if (!empty($currency_list)): ?>
        <?php foreach ($currency_list as $curr): ?>
          <option value="<?= $curr->currency_id; ?>" 
                  data-code="<?= htmlspecialchars($curr->currency_abbr); ?>" 
                  data-rate="<?= $curr->conversion_rate; ?>"
                  <?= (strtoupper(trim($curr->currency_abbr)) == 'AED') ? 'selected' : ''; ?>>
            <?= htmlspecialchars($curr->currency_abbr) . ' - ' . htmlspecialchars($curr->currency_name); ?>
          </option>
        <?php endforeach; ?>
      <?php endif; ?>
    </select>
  </div>

  <div class="col-md-3 col-sm-6 col-xs-12">
    <label>Exchange Rate (1 Foreign = X Base) <span class="text-danger">*</span></label>
    <input type="number" step="0.000001" id="exchange_rate" name="exchange_rate" class="form-control text-right" value="1.0000" oninput="calculate_grand_total()" required>
  </div>

  <div class="col-md-6 col-sm-12 col-xs-12 d-flex align-items-center">
    <small class="text-muted mt-4">
      <i class="fa fa-info-circle text-info"></i> Debit and Credit ledger entries will be converted to Base Currency using this exchange rate.
    </small>
  </div>
</div>
      <!-- Outstanding Invoices Grid Dynamic Insertion -->
      <div class="row my-3">
        <div class="col-md-12 col-sm-12 col-xs-12" id="debt_list"></div>
      </div>

      <!-- Debit Entry Section (Paid Into Accounts) -->
      <div class="row">
        <div class="col-md-12">
          <h5 class="font-weight-bold"><i class="fa fa-university"></i> Deposited To (Debit Account - Cash/Bank)</h5>
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="cr_table">
              <thead class="thead-dark" style="background-color: #343a40; color: #fff;">
  <tr>
    <th width="40%">Deposit Account (Dr)</th>
    <th width="25%">Cost Center</th>
    <th width="25%">Amount</th>
    <th width="10%" class="text-center">
      <button type="button" id="cr_add_row" class="btn btn-sm btn-warning text-white float-end" title="Add Row">
        <i class="fa fa-plus"></i> 
      </button>
    </th>
  </tr>
</thead>
<tbody id="cr_body">
  <tr id="cr_addr0">
    <td>
      <div class="input-group">
        <select class="form-control select2" id="creditor0" name="creditor[]" onchange="get_account_balance(0,'cr')" required>
          <option value="">Select Account</option>
          <?php foreach($receipt_Creditors as $row) { ?>
            <option value="<?php echo $row->account_id; ?>"><?php echo $row->account_name; ?></option>
          <?php } ?>
        </select>
        <span class="input-group-btn">
          <button type="button" class="btn btn-default btn-flat" onclick="openCreateAccountModal(0)" title="Create New Ledger">
            <i class="fa fa-plus-circle text-primary"></i> New
          </button>
        </span>
      </div>
      <small class="text-muted" id="set_balancecr0">Current Balance: 0.00</small>
    </td>
    <td>
      <select class="form-control select2 line-cost-center" id="cr_cost_center0" name="cr_cost_center[]" disabled>
        <option value="">N/A</option>
        <?php foreach($cost_centers as $cc) { ?>
          <option value="<?php echo $cc->cost_center_id; ?>">
            <?php echo $cc->cost_center_code . ' - ' . $cc->cost_center_name; ?>
          </option>
        <?php } ?>
      </select>
    </td>
    <td>
      <input type="number" step="0.01" min="0" id="cr_amount0" name="cr_amount[]" class="form-control debit_sum text-right" placeholder="0.00" onkeyup="calculate_grand_total()" required>
    </td>
    <td class="text-center">
      <button type="button" onclick="remove_row_cr(0)" class="btn btn-sm btn-danger text-white remove1 mt-1" title="Remove">
        <i class="fa fa-trash"></i>
      </button>
    </td>
  </tr>
</tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Total Summary Bar -->
      <div class="form-group row align-items-center py-2" style="background-color: #e9ecef; border-radius: 4px; margin: 10px 0;">
        <label class="col-md-2 col-form-label font-weight-bold text-right">Debit Total (Cash/Bank):</label>
        <div class="col-md-4">
          <input type="text" id="debit_total" name="debit_total" class="form-control font-weight-bold text-success text-right" style="font-size: 16px;" readonly value="0.00">
        </div>

        <label class="col-md-2 col-form-label font-weight-bold text-right">Credit Total (Invoices):</label>
        <div class="col-md-4">
          <input type="text" id="credit_total" name="credit_total" class="form-control font-weight-bold text-info text-right" style="font-size: 16px;" readonly value="0.00">
        </div>
      </div>

      <!-- Narration & Approvals -->
      <div class="form-group row">
        <div class="col-md-12">
          <label>Narration / Remarks</label>
          <textarea id="narration" name="narration" class="form-control" rows="2" placeholder="Enter voucher narration details..."></textarea>
        </div>
      </div>

      <div class="form-group row">
        <div class="col-md-6 col-sm-6 col-xs-12">
          <label>Prepared By</label>
          <select class="form-control select2" id="employee_prepared" name="employee_prepared">
            <option value="">Select Employee</option>
            <?php foreach ($employees as $s) { ?>
              <option value="<?php echo $s->employee_id; ?>"><?php echo $s->user_code . ' - ' . $s->employee_name; ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6 col-sm-6 col-xs-12">
          <label>Approved By</label>
          <select class="form-control select2" id="employee_approved" name="employee_approved">
            <option value="">Select Approver</option>
            <?php foreach ($employees as $s) { ?>
              <option value="<?php echo $s->employee_id; ?>"><?php echo $s->user_code . ' - ' . $s->employee_name; ?></option>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="ln_solid"></div>

      <!-- Action Buttons -->

<!-- Inside form #receipt -->
<input type="hidden" id="draft_id" name="draft_id" value="<?php echo isset($draft) ? $draft->draft_id : ''; ?>">
<input type="hidden" id="vtime" name="vtime" value="<?php echo date('H:i:s'); ?>" />
<input type="hidden" id="selected_invoice_ids" name="selected_invoice_ids" />
<input type="hidden" id="filtered_invoice_codes" name="filtered_invoice_codes" />
<div class="form-group row">
  <div class="col-md-12 text-right">
    <button type="button" class="btn btn-secondary" onclick="customReset()">
      <i class="fa fa-refresh"></i> Reset Form
    </button>

    <!-- Save Draft Button (Bypasses full debit=credit total validation) -->
    <!-- <button type="button" class="btn btn-warning btn-lg px-4" onclick="saveDraft()">
      <i class="fa fa-save"></i> Save Draft
    </button> -->

    <!-- Final Post Button -->
    <button type="submit" class="btn btn-success btn-lg px-4" onclick="return check_total();">
      <i class="fa fa-check-circle"></i>  Post
    </button>
  </div>
</div>


    </form>
  </div>
</div>

<!-- Create New Account Modal -->
<div class="modal fade" id="createAccountModal" tabindex="-1" role="dialog" aria-labelledby="createAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="createAccountModalLabel"></h4>
      </div>

      <form id="createAccountForm">
        <div class="modal-body">
          <input type="hidden" id="create_account_row" name="create_account_row">

          <div class="form-group row">
            <label class="control-label col-md-3">Branch <span class="required">*</span></label>
            <div class="col-md-7">
              <select name="branch_id" id="new_branch_id" class="form-control select2" required>
                <option value="">Select Branch</option>
                <?php foreach ($branch_list as $br) { ?>
                  <option value="<?php echo $br->branch_id; ?>"><?php echo $br->branch_name; ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="control-label col-md-3">Account Type <span class="required">*</span></label>
            <div class="col-md-7">
              <select class="form-control select2" id="new_account_type" name="account_type" onchange="show_new_account_list(this.value)" required>
                <option value="">Please select account type</option>
                <option value="CUS">Customer / Sundry Debtors</option>
                <option value="SUPP">Vendor / Supplier / Sundry Creditors</option>
                <option value="OTHER">Others</option>
              </select>
            </div>
          </div>

          <div class="form-group row" id="new_show_other" style="display:none;">
            <label class="control-label col-md-3">Account Name <span class="required">*</span></label>
            <div class="col-md-7">
              <input type="text" id="new_ac_name" name="ac_name" placeholder="Account Name" class="form-control">
            </div>
          </div>

          <div class="form-group row" id="new_show_customer" style="display:none;">
            <label class="control-label col-md-3">Select Customer <span class="required">*</span></label>
            <div class="col-md-7">
              <select name="CUS" id="new_customer" class="form-control select2">
                <option value="">Select</option>
                <?php foreach($customer_records as $row) { ?>
                  <option value="<?php echo $row->occu_name.','.$row->occupier_id; ?>"><?php echo $row->occu_name; ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <div class="form-group row" id="new_show_supplier" style="display:none;">
            <label class="control-label col-md-3">Select Vendor / Supplier <span class="required">*</span></label>
            <div class="col-md-7">
              <select name="SUPP" id="new_supplier" class="form-control select2">
                <option value="">Select</option>
                <?php foreach ($supplier_records as $row) { ?>
                  <option value="<?php echo $row->supplier_id; ?>"><?php echo htmlspecialchars($row->supplier_name); ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="control-label col-md-3">Account Group</label>
            <div class="col-md-7">
              <select name="ac_group" id="new_ac_group" class="form-control select2">
                <option value="">Select</option>
                <?php foreach($account_records as $row) { ?>
                  <option value="<?php echo $row->group_no; ?>"><?php echo $row->group_name; ?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="control-label col-md-3">Opening Balance</label>
            <div class="col-md-7">
              <input type="text" id="new_opening_bal" name="opening_bal" placeholder="Opening Balance" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="control-label col-md-3">Opening Balance Type</label>
            <div class="col-md-7">
              <select id="new_dr_cr_type" name="dr_cr_type" class="form-control select2">
                <option value="">Select Dr/Cr Type</option>
                <option value="Cr">Cr</option>
                <option value="Dr">Dr</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Create Account</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- External Dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script>
  function saveDraft() {
  var formData = $('#receipt').serialize();

  $.ajax({
    url: "<?php echo site_url('accounts/save_receipt_draft'); ?>",
    type: "POST",
    data: formData,
    dataType: "json",
    success: function(response) {
      if (response.status === 'success') {
        $('#draft_id').val(response.draft_id);
        alert('Draft saved successfully. Draft ID: ' + response.draft_id);
      } else {
        alert('Error saving draft: ' + response.message);
      }
    },
    error: function(xhr) {
      alert('An error occurred while saving the draft.');
    }
  });
}
$(document).ready(function() {
  $('.select2').select2({ width: '100%' });

  $('.datepicker1').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true
  });

  $('#createAccountModal .select2').select2({
    dropdownParent: $('#createAccountModal'),
    width: '100%'
  });
});

// Dynamic Row Counter
var k = 1;
// 1. Updated Row Dynamic Addition
$('#cr_add_row').click(function() {
  var $firstRow = $('#cr_addr0').clone();
  
  $firstRow.attr('id', 'cr_addr' + k);
  $firstRow.find('.select2-container').remove();
  
  // Reset Ledger Select
  $firstRow.find('#creditor0')
    .attr('id', 'creditor' + k)
    .attr('onchange', 'get_account_balance(' + k + ',"cr")')
    .val('')
    .removeClass('select2-hidden-accessible');
    
  // Reset Cost Center Select
  $firstRow.find('#cr_cost_center0')
    .attr('id', 'cr_cost_center' + k)
    .val('')
    .prop('disabled', true)
    .removeClass('select2-hidden-accessible');

  // Reset Amount
  $firstRow.find('input')
    .attr('id', 'cr_amount' + k)
    .val('');
    
  // Reset Balance Text
  $firstRow.find('small')
    .attr('id', 'set_balancecr' + k)
    .html('Current Balance: 0.00');
    
  $firstRow.find('button[onclick^="openCreateAccountModal"]').attr('onclick', 'openCreateAccountModal(' + k + ')');
  $firstRow.find('button[onclick^="remove_row_cr"]').attr('onclick', 'remove_row_cr(' + k + ')');

  $('#cr_body').append($firstRow);
  
  // Re-initialize Select2 for both dropdowns
  $('#creditor' + k).select2({ width: '100%' });
  $('#cr_cost_center' + k).select2({ width: '100%' });
  
  k++;
  calculate_grand_total();
});

// 2. Modified Account Balance & Cost Center Applicability Fetcher
function get_account_balance(append_id, type) {
  var account_id = document.getElementById('creditor' + append_id).value;
  var today = "<?php echo date('Y-m-d'); ?>";

  if (account_id) {
    $.ajax({
      url: "<?php echo site_url('Accounts/get_account_details'); ?>",
      type: 'POST',
      data: { account_id: account_id, today: today },
      dataType: 'json',
      success: function(response) {
        if (response) {
          // Set Balance
          document.getElementById('set_balancecr' + append_id).innerHTML = 'Current Balance: ' + response.balance;
          
          // Toggle Cost Center Field
          var $ccSelect = $('#cr_cost_center' + append_id);
          if (response.cost_center_applicable === 'YES') {
            $ccSelect.prop('disabled', false).prop('required', true);
            
            // Fallback to Header Cost Center if none selected yet
            var headerCC = $('#cost_center_id').val();
            if (headerCC && !$ccSelect.val()) {
              $ccSelect.val(headerCC).trigger('change');
            }
          } else {
            $ccSelect.val('').prop('disabled', true).prop('required', false).trigger('change');
          }
        }
      }
    });
  } else {
    $('#cr_cost_center' + append_id).val('').prop('disabled', true).trigger('change');
    $('#set_balancecr' + append_id).html('Current Balance: 0.00');
  }
}
function remove_row_cr(id) {
  if ($('#cr_body tr').length > 1) {
    $('#cr_addr' + id).remove();
    calculate_grand_total();
  } else {
    alert("At least one payment account row is required.");
  }
}

function toggleTransactionFields() {
  const type = document.getElementById("transaction_type").value;
  const transactionFields = document.getElementById("transaction_fields");
  const label = document.getElementById("transaction_label");

  $('#transaction_type').select2('close');

  if (type === 'cheque') {
    transactionFields.style.display = 'block';
    label.innerHTML = 'Cheque Number <span class="text-danger">*</span>';
  } else if (type === 'etransfer') {
    transactionFields.style.display = 'block';
    label.innerHTML = 'Transaction ID / UTR <span class="text-danger">*</span>';
  } else if (type === 'other') {
    transactionFields.style.display = 'block';
    label.innerHTML = 'Remarks <span class="text-danger">*</span>';
  } else {
    transactionFields.style.display = 'none';
    document.getElementById("transaction_no").value = '';
  }
}
$(document).ready(function() {
  $('.select2').select2({ width: '100%' });

  // Sync initial exchange rate on page load based on selected option
  updateExchangeRate();
});

function updateExchangeRate() {
  var selectedOption = $('#currency_id').find(':selected');
  var rate = parseFloat(selectedOption.data('rate')) || 1.0;
  
  $('#exchange_rate').val(rate.toFixed(6));
  calculate_grand_total();
}
// Unified calculation handling foreign currency conversions for both Dr & Cr
function calculate_grand_total() {
  let debitTotalLC = 0;
  let creditTotalLC = 0;
  
  // Get master exchange rate from parent header
  const masterRate = parseFloat($('#exchange_rate').val()) || 1.0;

  // 1. Calculate Debit Total (Deposited Cash/Bank)
  document.querySelectorAll('.debit_sum').forEach(function(input) {
    if (!input.disabled && input.value) {
      let amountFC = parseFloat(input.value) || 0;
      debitTotalLC += (amountFC * masterRate);
    }
  });

  // 2. Calculate Credit Total (Selected Invoices)
  document.querySelectorAll('.credit_sum').forEach(function(input) {
    if (!input.disabled && input.value) {
      let invoiceId = input.id.replace('dr_amount_', '');
      let currSelect = document.getElementById('currency_code_' + invoiceId);
      let rowRate = masterRate;

      // Check if line item has a specific selected rate override
      if (currSelect && currSelect.selectedIndex !== -1) {
        rowRate = parseFloat(currSelect.options[currSelect.selectedIndex].getAttribute('data-rate')) || masterRate;
      }

      let amountFC = parseFloat(input.value) || 0;
      creditTotalLC += (amountFC * rowRate);
    }
  });

  // Update totals in local currency
  if (document.getElementById('debit_total')) {
    document.getElementById('debit_total').value = debitTotalLC.toFixed(2);
  }
  if (document.getElementById('credit_total')) {
    document.getElementById('credit_total').value = creditTotalLC.toFixed(2);
  }
}

// Updated AJAX fetcher binding listeners for currency selectors
function get_invoice_list() {
  var account_id = $('#debtor').val();
  // Fetch data-customer-id safely from the currently selected option
  var customer_id = $('#debtor').find(':selected').data('customer-id');
  
  // Set the hidden field value
  $('#customer_id').val(customer_id || '');

  if (account_id) {
    $.ajax({
      url: "<?php echo site_url('Ajax/get_invoice_list'); ?>",
      type: 'POST',
      data: { account_id: account_id },
      success: function(msg) {
        document.getElementById('debt_list').innerHTML = msg;

        $('#debt_list').off('keyup change input', 'input[name^="dr_amount"], .currency-select')
                       .on('keyup change input', 'input[name^="dr_amount"], .currency-select', function() {
          var $row = $(this).closest('tr');
          var $checkbox = $row.find('.case');
          var $amountInput = $row.find('.credit_sum');
          
          if (parseFloat($amountInput.val()) > 0) {
            $checkbox.prop('checked', true);
            $amountInput.prop('disabled', false);
          }
          p_check();
        });

        calculate_grand_total();
      }
    });
  } else {
    document.getElementById('debt_list').innerHTML = '';
    calculate_grand_total();
  }
}


function check_total() {
  var dr_total = parseFloat($('#debit_total').val()) || 0;
  var cr_total = parseFloat($('#credit_total').val()) || 0;
  
  if (dr_total === 0 && cr_total === 0) {
    alert("Please enter payment and select invoice amounts.");
    return false;
  }
  
  if (dr_total !== cr_total) {
    alert("Debit Total (" + dr_total.toFixed(2) + ") and Credit Total (" + cr_total.toFixed(2) + ") must match exactly.");
    return false;
  }
  return true;
}


function p_check() {
  let selectedIds = [];
  let selectedCodes = [];

  $('.case').each(function () {
    let invoiceId = $(this).val();
    let drInput = $('input[name="dr_amount[' + invoiceId + ']"]');
    let invoiceCode = $(this).data('invoice-code');

    if ($(this).is(':checked')) {
      drInput.prop('disabled', false);
      selectedIds.push(invoiceId);
      if (invoiceCode) selectedCodes.push(invoiceCode);
    } else {
      drInput.prop('disabled', true).val('');
    }
  });

  $('#selected_invoice_ids').val(selectedIds.join(','));
  $('#filtered_invoice_codes').val(selectedCodes.join(','));
  calculate_grand_total();
}

// function get_account_balance(append_id, type) {
//   var account_id = document.getElementById('creditor' + append_id).value;
//   var today = "<?php echo date('Y-m-d'); ?>";

//   if (account_id) {
//     $.ajax({
//       url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
//       type: 'POST',
//       data: { account_id: account_id, today: today },
//       success: function(msg) {
//         if (msg) {
//           document.getElementById('set_balancecr' + append_id).innerHTML = 'Current Balance: ' + msg;
//         }
//       }
//     });
//   }
// }

function customReset() {
  document.getElementById("receipt").reset();
  $('.select2').val('').trigger('change');
  // back to the base currency (AED) instead of a blank currency
  var $aed = $('#currency_id option').filter(function () { return ($(this).data('code') || '').toString().toUpperCase() === 'AED'; });
  if ($aed.length) { $('#currency_id').val($aed.val()).trigger('change'); }
  $('#transaction_fields').hide();
  $('#debt_list').html('');
  $('#customer_id').val('');
  $('#selected_invoice_ids').val('');
  $('#filtered_invoice_codes').val('');
  $('#cost_center_id').val('').trigger('change');
  
  $('#cr_body tr:gt(0)').remove();
  $('#cr_amount0').val('');
  $('#set_balancecr0').html('Current Balance: 0.00');
  
  calculate_grand_total();
}

function openCreateAccountModal(row) {
  $('#create_account_row').val(row);
  $('#createAccountForm')[0].reset();
  $('#createAccountModal .select2').val('').trigger('change');
  $('#createAccountModal').modal('show');
}

function show_new_account_list(value) {
  $('#new_show_customer').hide();
  $('#new_show_supplier').hide();
  $('#new_show_other').hide();

  if (value === 'CUS') {
    $('#new_show_customer').show();
  } else if (value === 'SUPP') {
    $('#new_show_supplier').show();
  } else if (value === 'OTHER') {
    $('#new_show_other').show();
  }
}

$('#createAccountForm').on('submit', function(e) {
  e.preventDefault();
  var formData = $(this).serialize();

  $.ajax({
    url: "<?php echo site_url('Accounts/add_ledger_account'); ?>",
    type: "POST",
    data: formData,
    dataType: "json",
    success: function(response) {
      if (response.status === 'success') {
        alert('Account created successfully');
        $('#createAccountModal').modal('hide');

        var row = $('#create_account_row').val();
        var newOption = new Option(response.account_name, response.account_id, true, true);
        $('#creditor' + row).append(newOption).trigger('change');
      } else {
        alert(response.message || 'Unable to create account');
      }
    },
    error: function(xhr) {
      console.log(xhr.responseText);
      alert('Error while creating account');
    }
  });
});

function validateFinancialYear() {
  var vDate = $('#v_date').val();
  var branchId = $('#branch_id').val();

  if (!vDate) return;

  $.ajax({
    url: "<?php echo site_url('accounts/check_year_status'); ?>",
    type: "POST",
    data: { 
      voucher_date: vDate,
      branch_id: branchId 
    },
    dataType: "json",
    success: function(response) {
      if (response.closed) {
        alert("Warning: The selected date falls within a closed financial year. Entries are locked.");
        $('#v_date').val(''); // Clear invalid date selection
      }
    },
    error: function(xhr) {
      console.error("Failed to verify financial year status.", xhr.responseText);
    }
  });
}

// Bind event listeners to both Voucher Date and Branch dropdown
$(document).ready(function() {
  $('#v_date, #branch_id').on('change', function() {
    validateFinancialYear();
  });
});
</script>
