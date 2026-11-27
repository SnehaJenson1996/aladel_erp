<div class="x_panel">
  <div class="x_title">
    <h2>Contra Entry <small>Create / Update Contra Voucher</small></h2>
    <div class="clearfix"></div>
  </div>

  <div class="x_content">
    <form class="form-horizontal form-label-left"
          action="<?php echo base_url().'index.php/accounts/add_contra_entry_details'; ?>" 
          id="receipt" method="post" name="receipt">

      <!-- Header Information & Multi-Currency -->
      <div class="form-group row">
        <!-- Date -->
        <div class="col-md-3">
          <label class="form-label">Select Date <span class="text-danger">*</span></label>
          <input type="date" class="form-control form-control-sm datepicker1" 
                 id="v_date" name="v_date" 
                 value="<?php echo date('Y-m-d'); ?>" required tabindex="1">
        </div>

        <!-- Branch -->
        <div class="col-md-3">
          <label class="form-label">Branch <span class="text-danger">*</span></label>
          <select id="branch_id" name="branch_id" class="form-control form-control-sm select2" required>
            <option value="">Select Branch</option>
            <?php foreach($branch_list as $b) { ?>
              <option value="<?php echo $b->branch_id; ?>">
                <?php echo htmlspecialchars($b->branch_name); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <!-- Currency -->
        <div class="col-md-3">
          <label class="form-label">Currency <span class="text-danger">*</span></label>
          <select id="currency_id" name="currency_id" class="form-control form-control-sm select2" onchange="on_currency_change();" required>
            <option value="">Select Currency</option>
            <?php if (!empty($currency_list)) { ?>
              <?php foreach ($currency_list as $curr) { ?>
                <option value="<?php echo $curr->currency_id; ?>"
                        data-code="<?php echo htmlspecialchars($curr->currency_abbr); ?>"
                        data-rate="<?php echo isset($curr->conversion_rate) ? $curr->conversion_rate : 1; ?>"
                        <?php if (strtoupper($curr->currency_abbr) == 'AED' || (isset($curr->conversion_rate) && $curr->conversion_rate == 1)) { echo 'selected'; } ?>>
                  <?php echo htmlspecialchars($curr->currency_abbr) . ' - ' . htmlspecialchars($curr->currency_name); ?>
                </option>
              <?php } ?>
            <?php } ?>
          </select>
        </div>

        <!-- Exchange Rate -->
        <div class="col-md-3" id="ex_rate_container" style="display:none;">
          <label class="form-label">Ex. Rate</label>
          <input type="number" step="0.000001" min="0.0001" id="exchange_rate" name="exchange_rate" class="form-control form-control-sm" value="1.0000" onkeyup="recalculate_all_base_amounts();">
        </div>
      </div>

      <hr>

      <!-- Debit Accounts -->
      <div class="form-group row">
        <div class="col-md-12">
          <h4>Debit Accounts (Dr)</h4>
          <table class="table table-bordered table-hover" id="dr_table">
            <thead class="thead-light">
              <tr>
                <th>Debit Account</th>
                <th width="18%" class="fc_col" style="display:none;">FC Amount (<span class="curr_label">AED</span>)</th>
                <th width="18%">Amount (AED)</th>
                <th width="15%">Balance</th>
                <th width="20%">Cost Center</th>
                <th width="5%" class="text-center">
                  <a href="javascript:void(0);" id="dr_add_row" title="Add Debit Row">
                    <i class="fa fa-plus text-success" style="font-size:18px;"></i>
                  </a>
                </th>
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
                        <?php echo htmlspecialchars($row->account_name); ?>
                      </option>
                    <?php } ?>
                  </select>
                  <a href="javascript:void(0);" onclick="openCreateAccountModal(0, 'dr')" style="font-size:12px; color:#337ab7;">
                    Create New Account +
                  </a>
                </td>
                <td class="fc_col" style="display:none;">
                  <input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount0" class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(0, 'dr')" placeholder="0.00">
                </td>
                <td>
                  <input type="number" step="0.01" min="0" 
                         name="dr_amount[]" id="dr_amount0" 
                         class="form-control form-control-sm debit_sum" 
                         onkeyup="calculate_grand_total()" required placeholder="0.00">
                </td>
                <td><label id="set_balancedr0"></label></td>
                <td>
                  <select class="form-control form-control-sm select2" id="dr_cost_center0" name="dr_cost_center[]">
                    <option value="">Select Cost Center</option>
                    <?php if(!empty($cost_centers)): ?>
                      <?php foreach($cost_centers as $cc): ?>
                        <option value="<?= $cc->cost_center_id; ?>">
                          <?= htmlspecialchars($cc->cost_center_code . ' - ' . $cc->cost_center_name); ?>
                        </option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </td>
                <td class="text-center"></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Credit Accounts -->
      <div class="form-group row">
        <div class="col-md-12">
          <h4>Credit Accounts (Cr)</h4>
          <table class="table table-bordered table-hover" id="cr_table">
            <thead class="thead-light">
              <tr>
                <th>Credit Account</th>
                <th width="18%" class="fc_col" style="display:none;">FC Amount (<span class="curr_label">AED</span>)</th>
                <th width="18%">Amount (AED)</th>
                <th width="15%">Balance</th>
                <th width="20%">Cost Center</th>
                <th width="5%" class="text-center">
                  <a href="javascript:void(0);" id="cr_add_row" title="Add Credit Row">
                    <i class="fa fa-plus text-success" style="font-size:18px;"></i>
                  </a>
                </th>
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
                        <?php echo htmlspecialchars($row->account_name); ?>
                      </option>
                    <?php } ?>
                  </select>
                  <a href="javascript:void(0);" onclick="openCreateAccountModal(0, 'cr')" style="font-size:12px; color:#337ab7;">
                    Create New Account +
                  </a>
                </td>
                <td class="fc_col" style="display:none;">
                  <input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount0" class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(0, 'cr')" placeholder="0.00">
                </td>
                <td>
                  <input type="number" step="0.01" min="0" 
                         name="cr_amount[]" id="cr_amount0" 
                         class="form-control form-control-sm credit_sum" 
                         onkeyup="calculate_grand_total()" required placeholder="0.00">
                </td>
                <td><label id="set_balancecr0"></label></td>
                <td>
                  <select class="form-control form-control-sm select2" id="cr_cost_center0" name="cr_cost_center[]">
                    <option value="">Select Cost Center</option>
                    <?php if(!empty($cost_centers)): ?>
                      <?php foreach($cost_centers as $cc): ?>
                        <option value="<?= $cc->cost_center_id; ?>">
                          <?= htmlspecialchars($cc->cost_center_code . ' - ' . $cc->cost_center_name); ?>
                        </option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </td>
                <td class="text-center"></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Totals & Narration -->
      <div class="form-group row">
        <div class="col-md-3">
          <label class="form-label">Debit Total (AED)</label>
          <input class="form-control bg-light" id="debit_total" name="debit_total" type="text" readonly>
        </div>

        <div class="col-md-3">
          <label class="form-label">Credit Total (AED)</label>
          <input class="form-control bg-light" id="credit_total" name="credit_total" type="text" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Narration</label>
          <textarea class="form-control" id="narration" name="narration" rows="2"></textarea>
        </div>
      </div>

      <!-- Submit -->
      <div class="ln_solid"></div>
      <div class="form-group row">
        <div class="col-md-12 text-center">
          <input type="hidden" id="vtime" name="vtime" value="<?php echo date('H:i:s'); ?>" />
          <button type="submit" id="saveBtn" class="btn btn-success" onclick="return check_total();">
            <i class="fa fa-save"></i> Save
          </button>
          <button type="reset" class="btn btn-secondary">
            <i class="fa fa-refresh"></i> Reset
          </button>
        </div>
      </div>

    </form>
  </div>
</div>

<!-- Modal Account Creation -->
<div class="modal fade" id="createAccountModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Create New Account</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="createAccountForm">
                <input type="hidden" id="create_account_row" name="create_account_row">
                <input type="hidden" id="create_account_type" name="create_account_type">

                <div class="modal-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3">Branch <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <select name="branch_id" id="new_branch_id" class="form-control select2" required>
                                <option value="">Select Branch</option>
                                <?php foreach ($branch_list as $br) { ?>
                                    <option value="<?php echo $br->branch_id; ?>"><?php echo htmlspecialchars($br->branch_name); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Account Type <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <select class="form-control select2" id="new_account_type" name="account_type" required>
                                <option value="">Please select account type</option>
                                <option value="CUS">Customer / Sundry Debtors</option>
                                <option value="SUPP">Vendor / Supplier / Sundry Creditors</option>
                                <option value="OTHER">Others</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row" id="new_show_other" style="display:none;">
                        <label class="control-label col-md-3">Account Name <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <input type="text" id="new_ac_name" name="ac_name" class="form-control" placeholder="Account Name">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" id="createAccountBtn" class="btn btn-success"><i class="fa fa-save"></i> Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var dr_index = 1;
var cr_index = 1;

$(document).ready(function() {
    $('.select2').select2({ width: '100%', placeholder: "Select", allowClear: true });

    $('#currency_id').on('change select2:select', function () {
        on_currency_change();
    });
    on_currency_change();

    // Dynamic Row Addition - Debit
    $("#dr_add_row").click(function () {
        var selectedOpt = $('#currency_id option:selected');
        var code = selectedOpt.data('code') || 'AED';
        var fc_display = (code !== '' && code.toUpperCase() !== 'AED') ? '' : 'style="display:none;"';

        var row = '<tr id="dr_row'+dr_index+'">'+
            '<td>'+
                '<select class="form-control form-control-sm select2" id="debtor'+dr_index+'" name="debtor[]" onchange="get_account_balance('+dr_index+',\'dr\')" required>'+
                    '<option value="">Select</option>'+
                    '<?php foreach($sundry_detors_records as $row){ ?>'+
                        '<option value="<?php echo $row->account_id;?>"><?php echo htmlspecialchars($row->account_name, ENT_QUOTES); ?></option>'+
                    '<?php } ?>'+
                '</select>'+
                '<a href="javascript:void(0);" onclick="openCreateAccountModal('+dr_index+', \'dr\')" style="font-size:12px; color:#337ab7;">Create New Account +</a>'+
            '</td>'+
            '<td class="fc_col" '+fc_display+'>'+
                '<input type="number" class="form-control form-control-sm dr_fc_sum" name="dr_fc_amount[]" id="dr_fc_amount'+dr_index+'" step="0.01" min="0" onkeyup="convert_row_amount('+dr_index+',\'dr\')" placeholder="0.00">'+
            '</td>'+
            '<td>'+
                '<input type="number" class="form-control form-control-sm debit_sum" name="dr_amount[]" id="dr_amount'+dr_index+'" step="0.01" min="0" onkeyup="calculate_grand_total()" required placeholder="0.00">'+
            '</td>'+
            '<td><label id="set_balancedr'+dr_index+'"></label></td>'+
            '<td>'+
                '<select class="form-control form-control-sm select2" id="dr_cost_center'+dr_index+'" name="dr_cost_center[]">'+
                    '<option value="">Select Cost Center</option>'+
                    '<?php if(!empty($cost_centers)){ foreach($cost_centers as $cc){ ?>'+
                        '<option value="<?php echo $cc->cost_center_id; ?>"><?php echo htmlspecialchars($cc->cost_center_code . " - " . $cc->cost_center_name, ENT_QUOTES); ?></option>'+
                    '<?php }} ?>'+
                '</select>'+
            '</td>'+
            '<td class="text-center">'+
                '<a href="javascript:void(0);" onclick="removeDrRow('+dr_index+')"><i class="fa fa-trash text-danger"></i></a>'+
            '</td>'+
        '</tr>';

        $("#dr_body").append(row);
        $("#debtor"+dr_index+", #dr_cost_center"+dr_index).select2({ width:'100%' });
        dr_index++;
    });

    // Dynamic Row Addition - Credit
    $("#cr_add_row").click(function () {
        var selectedOpt = $('#currency_id option:selected');
        var code = selectedOpt.data('code') || 'AED';
        var fc_display = (code !== '' && code.toUpperCase() !== 'AED') ? '' : 'style="display:none;"';

        var row = '<tr id="cr_row'+cr_index+'">'+
            '<td>'+
                '<select class="form-control form-control-sm select2" id="creditor'+cr_index+'" name="creditor[]" onchange="get_account_balance('+cr_index+',\'cr\')" required>'+
                    '<option value="">Select</option>'+
                    '<?php foreach($credit_records as $row){ ?>'+
                        '<option value="<?php echo $row->account_id;?>"><?php echo htmlspecialchars($row->account_name, ENT_QUOTES); ?></option>'+
                    '<?php } ?>'+
                '</select>'+
                '<a href="javascript:void(0);" onclick="openCreateAccountModal('+cr_index+', \'cr\')" style="font-size:12px; color:#337ab7;">Create New Account +</a>'+
            '</td>'+
            '<td class="fc_col" '+fc_display+'>'+
                '<input type="number" class="form-control form-control-sm cr_fc_sum" name="cr_fc_amount[]" id="cr_fc_amount'+cr_index+'" step="0.01" min="0" onkeyup="convert_row_amount('+cr_index+',\'cr\')" placeholder="0.00">'+
            '</td>'+
            '<td>'+
                '<input type="number" class="form-control form-control-sm credit_sum" name="cr_amount[]" id="cr_amount'+cr_index+'" step="0.01" min="0" onkeyup="calculate_grand_total()" required placeholder="0.00">'+
            '</td>'+
            '<td><label id="set_balancecr'+cr_index+'"></label></td>'+
            '<td>'+
                '<select class="form-control form-control-sm select2" id="cr_cost_center'+cr_index+'" name="cr_cost_center[]">'+
                    '<option value="">Select Cost Center</option>'+
                    '<?php if(!empty($cost_centers)){ foreach($cost_centers as $cc){ ?>'+
                        '<option value="<?php echo $cc->cost_center_id; ?>"><?php echo htmlspecialchars($cc->cost_center_code . " - " . $cc->cost_center_name, ENT_QUOTES); ?></option>'+
                    '<?php }} ?>'+
                '</select>'+
            '</td>'+
            '<td class="text-center">'+
                '<a href="javascript:void(0);" onclick="removeCrRow('+cr_index+')"><i class="fa fa-trash text-danger"></i></a>'+
            '</td>'+
        '</tr>';

        $("#cr_body").append(row);
        $("#creditor"+cr_index+", #cr_cost_center"+cr_index).select2({ width:'100%' });
        cr_index++;
    });
});

// Helper calculation functions
function on_currency_change() {
  var selected = $('#currency_id option:selected');
  var code = selected.data('code') || 'AED';
  var rate = parseFloat(selected.data('rate')) || 1.0000;

  if (code !== '' && code.toUpperCase() !== 'AED') {
    $('#ex_rate_container').show();
    $('.fc_col').show();
    $('.curr_label').text(code.toUpperCase());
    $('#exchange_rate').val(rate.toFixed(6));
  } else {
    $('#ex_rate_container').hide();
    $('.fc_col').hide();
    $('.curr_label').text('AED');
    $('#exchange_rate').val('1.0000');
  }
  recalculate_all_base_amounts();
}

function convert_row_amount(index, type) {
  var rate = parseFloat($('#exchange_rate').val()) || 1;
  var fc_amt = parseFloat($('#' + type + '_fc_amount' + index).val()) || 0;
  var base_amt = fc_amt * rate;
  
  $('#' + type + '_amount' + index).val(base_amt > 0 ? base_amt.toFixed(2) : '');
  calculate_grand_total();
}

function recalculate_all_base_amounts() {
  $('.dr_fc_sum').each(function() {
    var id = $(this).attr('id').replace('dr_fc_amount', '');
    convert_row_amount(id, 'dr');
  });
  $('.cr_fc_sum').each(function() {
    var id = $(this).attr('id').replace('cr_fc_amount', '');
    convert_row_amount(id, 'cr');
  });
}

function removeDrRow(id) {
    $("#dr_row"+id).remove();
    calculate_grand_total();
}

function removeCrRow(id) {
    $("#cr_row"+id).remove();
    calculate_grand_total();
}

function calculate_grand_total() {
    var i_total = 0;
    $('.debit_sum').each(function() {
        var val = $(this).val();
        if(val !== '') i_total += parseFloat(val);
    });
    
    var k_total = 0;
    $('.credit_sum').each(function() {
        var val = $(this).val();
        if(val !== '') k_total += parseFloat(val);
    });

    $("#debit_total").val(i_total.toFixed(2));
    $("#credit_total").val(k_total.toFixed(2));
}

function check_total() {
    var dr_total = parseFloat($('#debit_total').val()) || 0;
    var cr_total = parseFloat($('#credit_total').val()) || 0;

    if(dr_total !== cr_total || dr_total === 0) {
         alert("Debit total and Credit total must match and be greater than 0.");
         return false;
    }
}

function get_account_balance(append_id, type) {
    var tmp = (type == 'dr') ? 'debtor' : 'creditor';
    var account_id = document.getElementById(tmp + append_id).value;
    var today = "<?php echo date('Y-m-d')?>";
    
    if(!account_id) return;

    $.ajax({
        url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
        type: 'POST',
        data: { account_id: account_id, today: today },
        success: function(msg) {
            if(msg) {
                document.getElementById('set_balance' + type + append_id).innerHTML = 'Balance: ' + msg;
            }
        }
    });
}

function openCreateAccountModal(rowIndex, type) {
    $('#create_account_row').val(rowIndex);
    $('#create_account_type').val(type);
    $('#createAccountModal').modal('show');
}
</script>