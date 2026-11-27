<div class="x_panel">
  <div class="x_content">
    <br />
    <form id="receipt" name="receipt" method="post" 
          action="<?php echo site_url('accounts/update_receipt'); ?>" 
          class="form-horizontal form-label-left">

      <input type="hidden" name="voucher_code" value="<?php echo htmlspecialchars($master->voucher_code); ?>" />
      <input type="hidden" id="vtime" name="vtime" value="<?php echo date('H:i:s', strtotime($master->voucher_date)); ?>" />

      <!-- Row 1: Primary Header Info -->
      <div class="form-group row">
        <div class="col-md-2 col-sm-6 col-xs-12">
          <label>Voucher Date <span class="text-danger">*</span></label>
          <input type="date" id="v_date" name="v_date" 
                 value="<?php echo date('Y-m-d', strtotime($master->voucher_date)); ?>" 
                 class="form-control" required>
        </div>

        <div class="col-md-2 col-sm-6 col-xs-12">
          <label>Branch <span class="text-danger">*</span></label>
          <select id="branch_id" name="branch_id" class="form-control select2" required>
            <option value="">Select Branch</option>
            <?php foreach($branch_list as $b) { ?>
              <option value="<?php echo $b->branch_id; ?>" 
                <?php echo ($master->branch_id == $b->branch_id) ? 'selected' : ''; ?>>
                <?php echo $b->branch_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-8 col-sm-12 col-xs-12">
          <label>Received From (Customer / Debtor Account) <span class="text-danger">*</span></label>
          <select id="debtor" name="debtor" class="form-control select2" onchange="get_invoice_list()" required>
            <option value="">Select Customer Account</option>
            <?php foreach($receipt_Creditors as $s) { ?>
              <option value="<?php echo $s->account_id; ?>" 
                      data-customer-id="<?php echo $s->customer_id; ?>"
                      <?php echo (isset($credit_entries[0]) && $credit_entries[0]->account_id == $s->account_id) ? 'selected' : ''; ?>>
                <?php echo $s->account_name; ?>
              </option>
            <?php } ?>
          </select>
          <input type="hidden" name="customer_id" id="customer_id" value="<?php echo $master->customer_id; ?>">
        </div>
      </div>

      <!-- Row 2: Payment Details -->
      <div class="form-group row bg-light p-2 rounded" style="background-color: #f7f9fa; border: 1px solid #e9ecef; margin: 0 0 15px 0;">
        <div class="col-md-4 col-sm-6 col-xs-12">
          <label>Payment Mode <span class="text-danger">*</span></label>
          <select id="transaction_type" name="transaction_type" class="form-control select2" onchange="toggleTransactionFields()" required>
            <option value="">Select Mode</option>
            <option value="cash" <?php echo ($master->transaction_type == 'cash') ? 'selected' : ''; ?>>Cash</option>
            <option value="cheque" <?php echo ($master->transaction_type == 'cheque') ? 'selected' : ''; ?>>Cheque</option>
            <option value="etransfer" <?php echo ($master->transaction_type == 'etransfer') ? 'selected' : ''; ?>>E-Transfer / UPI / NEFT</option>
            <option value="other" <?php echo ($master->transaction_type == 'other') ? 'selected' : ''; ?>>Other</option>
          </select>
        </div>

        <div class="col-md-4 col-sm-6 col-xs-12" id="transaction_fields" style="display: none;">
          <label id="transaction_label">Reference / Instrument No</label>
          <input type="text" id="transaction_no" name="transaction_no" 
                 value="<?php echo htmlspecialchars($master->transaction_no); ?>" 
                 class="form-control" placeholder="Ref / Cheque / UTR No">
        </div>

        <div class="col-md-4 col-sm-6 col-xs-12">
          <label>Instrument Date</label>
          <div class="input-group date datepicker1">
            <input type="text" id="instrument_bank_date" name="instrument_bank_date" 
                   value="<?php echo !empty($master->instrument_bank_date) ? date('d-m-Y', strtotime($master->instrument_bank_date)) : date('d-m-Y'); ?>" 
                   class="form-control">
            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
          </div>
        </div>
      </div>

      <!-- Row 3: Currency Selection -->
      <div class="form-group row bg-white p-2 border rounded mb-3">
        <div class="col-md-3 col-sm-6 col-xs-12">
          <label>Voucher Currency <span class="text-danger">*</span></label>
          <select id="currency_id" name="currency_id" class="form-control select2" onchange="updateExchangeRate()" required>
            <option value="">Select Currency</option>
            <?php foreach ($currency_list as $curr): ?>
              <option value="<?= $curr->currency_id; ?>" 
                      data-rate="<?= $curr->conversion_rate; ?>"
                      <?= ($master->currency_id == $curr->currency_id) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($curr->currency_abbr) . ' - ' . htmlspecialchars($curr->currency_name); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
          <label>Exchange Rate <span class="text-danger">*</span></label>
          <input type="number" step="0.000001" id="exchange_rate" name="exchange_rate" 
                 class="form-control text-right" 
                 value="<?php echo number_format($master->exchange_rate, 4, '.', ''); ?>" 
                 oninput="calculate_grand_total()" required>
        </div>
      </div>

      <!-- Invoices Section -->
      <div class="row my-3">
        <div class="col-md-12 col-sm-12 col-xs-12" id="debt_list"></div>
      </div>

      <!-- Debit Entries (Deposit Accounts) -->
      <div class="row">
        <div class="col-md-12">
          <h5 class="font-weight-bold"><i class="fa fa-university"></i> Deposited To (Debit Account - Cash/Bank)</h5>
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="cr_table">
              <thead style="background-color: #343a40; color: #fff;">
                <tr>
                  <th width="40%">Deposit Account (Dr)</th>
                  <th width="25%">Cost Center</th>
                  <th width="25%">Amount</th>
                  <th width="10%" class="text-center">
                    <button type="button" id="cr_add_row" class="btn btn-sm btn-warning text-white"><i class="fa fa-plus"></i></button>
                  </th>
                </tr>
              </thead>
              <tbody id="cr_body">
                <?php foreach($debit_entries as $idx => $dr_entry): ?>
                <tr id="cr_addr<?php echo $idx; ?>">
                  <td>
                    <select class="form-control select2" id="creditor<?php echo $idx; ?>" name="creditor[]" onchange="get_account_balance(<?php echo $idx; ?>,'cr')" required>
                      <option value="">Select Account</option>
                      <?php foreach($receipt_Creditors as $row) { ?>
                        <option value="<?php echo $row->account_id; ?>" <?php echo ($dr_entry->account_id == $row->account_id) ? 'selected' : ''; ?>>
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                    <small class="text-muted" id="set_balancecr<?php echo $idx; ?>">Current Balance: 0.00</small>
                  </td>
                  <td>
                    <select class="form-control select2 line-cost-center" id="cr_cost_center<?php echo $idx; ?>" name="cr_cost_center[]">
                      <option value="">N/A</option>
                      <?php if (!empty($cost_centers)) { foreach($cost_centers as $cc) { ?>
                        <option value="<?php echo $cc->cost_center_id; ?>" <?php echo ($dr_entry->cost_center_id == $cc->cost_center_id) ? 'selected' : ''; ?>>
                          <?php echo $cc->cost_center_code . ' - ' . $cc->cost_center_name; ?>
                        </option>
                      <?php }} ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.01" min="0" id="cr_amount<?php echo $idx; ?>" name="cr_amount[]" 
                           class="form-control debit_sum text-right" 
                           value="<?php echo number_format($dr_entry->fc_amount, 2, '.', ''); ?>" 
                           onkeyup="calculate_grand_total()" required>
                  </td>
                  <td class="text-center">
                    <button type="button" onclick="remove_row_cr(<?php echo $idx; ?>)" class="btn btn-sm btn-danger mt-1"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Totals -->
      <div class="form-group row align-items-center py-2" style="background-color: #e9ecef; margin: 10px 0;">
        <label class="col-md-2 font-weight-bold text-right">Debit Total:</label>
        <div class="col-md-4">
          <input type="text" id="debit_total" class="form-control font-weight-bold text-success text-right" readonly value="0.00">
        </div>
        <label class="col-md-2 font-weight-bold text-right">Credit Total:</label>
        <div class="col-md-4">
          <input type="text" id="credit_total" class="form-control font-weight-bold text-info text-right" readonly value="0.00">
        </div>
      </div>

      <!-- Remarks & Approval -->
      <div class="form-group row">
        <div class="col-md-12">
          <label>Narration / Remarks</label>
          <textarea id="narration" name="narration" class="form-control" rows="2"><?php echo htmlspecialchars($master->narration); ?></textarea>
        </div>
      </div>

      <div class="form-group row">
        <div class="col-md-6">
          <label>Prepared By</label>
          <select class="form-control select2" id="employee_prepared" name="employee_prepared">
            <option value="">Select Employee</option>
            <?php foreach ($employees as $s) { ?>
              <option value="<?php echo $s->employee_id; ?>" <?php echo ($master->employee_prepared == $s->employee_id) ? 'selected' : ''; ?>>
                <?php echo $s->user_code . ' - ' . $s->employee_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-6">
          <label>Approved By</label>
          <select class="form-control select2" id="employee_approved" name="employee_approved">
            <option value="">Select Approver</option>
            <?php foreach ($employees as $s) { ?>
              <option value="<?php echo $s->employee_id; ?>" <?php echo ($master->employee_approved == $s->employee_id) ? 'selected' : ''; ?>>
                <?php echo $s->user_code . ' - ' . $s->employee_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="ln_solid"></div>

      <!-- Submit Buttons -->
      <div class="form-group row">
        <div class="col-md-12 text-right">
          <a href="<?php echo site_url('accounts/get_receipt_list'); ?>" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-success btn-lg px-4" onclick="return check_total();">
            <i class="fa fa-check-circle"></i> Update Voucher
          </button>
        </div>
      </div>

    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var k = <?php echo count($debit_entries); ?>;
var activeCreditEntries = <?php echo json_encode($credit_entries); ?>;

$(document).ready(function() {
  $('.select2').select2({ width: '100%' });
  toggleTransactionFields();
  
  // Hydrate Invoices and pre-fill existing settlement amounts
  get_invoice_list(true);
});

function toggleTransactionFields() {
  const type = $("#transaction_type").val();
  if (type === 'cash' || !type) {
    $("#transaction_fields").hide();
  } else {
    $("#transaction_fields").show();
  }
}

function get_invoice_list(isInitialLoad = false) {
  var account_id = $('#debtor').val();
  var customer_id = $('#debtor').find(':selected').data('customer-id');
  $('#customer_id').val(customer_id || '');

  if (account_id) {
    $.ajax({
      url: "<?php echo site_url('Ajax/get_invoice_list'); ?>",
      type: 'POST',
      data: { account_id: account_id },
      success: function(msg) {
        $('#debt_list').html(msg);

        // Populate existing invoice entries on page load
        if (isInitialLoad && activeCreditEntries.length > 0) {
          activeCreditEntries.forEach(function(entry) {
            if (entry.trans_id) {
              var $chk = $('input[name="invoiceID[]"][value="' + entry.trans_id + '"]');
              var $amt = $('input[name="dr_amount[' + entry.trans_id + ']"]');
              if ($chk.length) {
                $chk.prop('checked', true);
                $amt.prop('disabled', false).val(entry.fc_amount);
              }
            }
          });
        }

        $('#debt_list').off('keyup change input', 'input[name^="dr_amount"]')
                       .on('keyup change input', 'input[name^="dr_amount"]', function() {
          calculate_grand_total();
        });

        calculate_grand_total();
      }
    });
  } else {
    $('#debt_list').html('');
    calculate_grand_total();
  }
}

function calculate_grand_total() {
  let debitTotal = 0;
  let creditTotal = 0;
  const masterRate = parseFloat($('#exchange_rate').val()) || 1.0;

  $('.debit_sum').each(function() {
    let val = parseFloat($(this).val()) || 0;
    debitTotal += (val * masterRate);
  });

  $('.credit_sum').each(function() {
    if (!$(this).prop('disabled')) {
      let val = parseFloat($(this).val()) || 0;
      creditTotal += (val * masterRate);
    }
  });

  $('#debit_total').val(debitTotal.toFixed(2));
  $('#credit_total').val(creditTotal.toFixed(2));
}

function check_total() {
  var dr_total = parseFloat($('#debit_total').val()) || 0;
  var cr_total = parseFloat($('#credit_total').val()) || 0;

  if (dr_total === 0 && cr_total === 0) {
    alert("Please enter payment and invoice amounts.");
    return false;
  }
  if (dr_total !== cr_total) {
    alert("Debit Total (" + dr_total.toFixed(2) + ") and Credit Total (" + cr_total.toFixed(2) + ") must match exactly.");
    return false;
  }
  return true;
}

function remove_row_cr(id) {
  if ($('#cr_body tr').length > 1) {
    $('#cr_addr' + id).remove();
    calculate_grand_total();
  } else {
    alert("At least one payment account row is required.");
  }
}
</script>