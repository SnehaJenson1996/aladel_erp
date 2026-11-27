<?php 
// Separate Dr and Cr records from voucher payload
$dr_items = [];
$cr_items = [];
$first_row = !empty($voucher_details) ? $voucher_details[0] : null;

foreach ($voucher_details as $item) {
    if ($item->drcr_type === 'Dr') {
        $dr_items[] = $item;
    } else {
        $cr_items[] = $item;
    }
}
?>

<div class="x_panel">
  <div class="x_content">
    <form class="form-horizontal form-label-left" action="<?php echo site_url('accounts/update_journal'); ?>" id="journal_edit_form" method="post">
      <input type="hidden" name="voucher_code" value="<?php echo htmlspecialchars($voucher_code); ?>">

      <!-- Header Information -->
      <div class="form-group row">
        <!-- Voucher Code Display -->
        <div class="col-md-3">
          <label class="form-label">Voucher Code</label>
          <input type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($voucher_code); ?>" readonly>
        </div>

        <!-- Date -->
        <div class="col-md-3">
          <label class="form-label">Date <span class="text-danger">*</span></label>
          <input type="date" class="form-control form-control-sm datepicker1" id="v_date" name="v_date" value="<?php echo date('Y-m-d', strtotime($first_row->voucher_date)); ?>" required>
        </div>

        <!-- Branch -->
        <div class="col-md-3">
          <label class="form-label">Branch <span class="text-danger">*</span></label>
          <select id="branch_id" name="branch_id" class="form-control form-control-sm select2" required>
            <option value="">Select Branch</option>
            <?php foreach($branch_list as $b) { ?>
              <option value="<?php echo $b->branch_id; ?>" <?php echo ($first_row && $first_row->branch_id == $b->branch_id) ? 'selected' : ''; ?>>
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
                        <?php echo ($first_row && $first_row->currency_id == $curr->currency_id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($curr->currency_abbr) . ' - ' . htmlspecialchars($curr->currency_name); ?>
                </option>
              <?php } ?>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <!-- Exchange Rate Container -->
        <div class="col-md-3" id="ex_rate_container" style="display:none;">
          <label class="form-label">Ex. Rate</label>
          <input type="number" step="0.000001" min="0.0001" id="exchange_rate" name="exchange_rate" class="form-control form-control-sm" value="<?php echo $first_row ? $first_row->exchange_rate : '1.0000'; ?>" onkeyup="recalculate_all_base_amounts();">
        </div>
      </div>

      <hr>

      <!-- Debit Entries Table -->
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
              <?php foreach ($dr_items as $idx => $dr): ?>
              <tr id="dr_row<?php echo $idx; ?>">
                <td>
                  <select class="form-control form-control-sm select2" id="debtor<?php echo $idx; ?>" name="debtor[]" onchange="get_account_balance(<?php echo $idx; ?>,'dr')" required>
                    <option value="">Select</option>
                    <?php foreach($sundry_detors_records as $row) { ?>
                      <option value="<?php echo $row->account_id; ?>" <?php echo ($dr->account_id == $row->account_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row->account_name); ?>
                      </option>
                    <?php } ?>
                  </select>
                </td>
                <td class="fc_col" style="display:none;">
                  <input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount<?php echo $idx; ?>" class="form-control form-control-sm dr_fc_sum" value="<?php echo $dr->fc_amount; ?>" onkeyup="convert_row_amount(<?php echo $idx; ?>, 'dr')" placeholder="0.00">
                </td>
                <td>
                  <input type="number" step="0.01" min="0" name="dr_amount[]" id="dr_amount<?php echo $idx; ?>" class="form-control form-control-sm debit_sum" value="<?php echo $dr->amount; ?>" onkeyup="calculate_grand_total()" required placeholder="0.00">
                </td>
                <td><label id="set_balancedr<?php echo $idx; ?>"></label></td>
                <td>
                  <select class="form-control form-control-sm select2" id="dr_cost_center<?php echo $idx; ?>" name="dr_cost_center[]">
                    <option value="">Select Cost Center</option>
                    <?php if(!empty($cost_centers)): foreach($cost_centers as $cc): ?>
                      <option value="<?= $cc->cost_center_id; ?>" <?php echo ($dr->cost_center_id == $cc->cost_center_id) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cc->cost_center_code . ' - ' . $cc->cost_center_name); ?>
                      </option>
                    <?php endforeach; endif; ?>
                  </select>
                </td>
                <td class="text-center">
                  <?php if ($idx > 0): ?>
                    <a href="javascript:void(0);" onclick="removeDrRow(<?php echo $idx; ?>)"><i class="fa fa-trash text-danger"></i></a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Credit Entries Table -->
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
              <?php foreach ($cr_items as $idx => $cr): ?>
              <tr id="cr_row<?php echo $idx; ?>">
                <td>
                  <select class="form-control form-control-sm select2" id="creditor<?php echo $idx; ?>" name="creditor[]" onchange="get_account_balance(<?php echo $idx; ?>,'cr')" required>
                    <option value="">Select</option>
                    <?php foreach($credit_records as $row) { ?>
                      <option value="<?php echo $row->account_id; ?>" <?php echo ($cr->account_id == $row->account_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row->account_name); ?>
                      </option>
                    <?php } ?>
                  </select>
                </td>
                <td class="fc_col" style="display:none;">
                  <input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount<?php echo $idx; ?>" class="form-control form-control-sm cr_fc_sum" value="<?php echo $cr->fc_amount; ?>" onkeyup="convert_row_amount(<?php echo $idx; ?>, 'cr')" placeholder="0.00">
                </td>
                <td>
                  <input type="number" step="0.01" min="0" name="cr_amount[]" id="cr_amount<?php echo $idx; ?>" class="form-control form-control-sm credit_sum" value="<?php echo $cr->amount; ?>" onkeyup="calculate_grand_total()" required placeholder="0.00">
                </td>
                <td><label id="set_balancecr<?php echo $idx; ?>"></label></td>
                <td>
                  <select class="form-control form-control-sm select2" id="cr_cost_center<?php echo $idx; ?>" name="cr_cost_center[]">
                    <option value="">Select Cost Center</option>
                    <?php if(!empty($cost_centers)): foreach($cost_centers as $cc): ?>
                      <option value="<?= $cc->cost_center_id; ?>" <?php echo ($cr->cost_center_id == $cc->cost_center_id) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cc->cost_center_code . ' - ' . $cc->cost_center_name); ?>
                      </option>
                    <?php endforeach; endif; ?>
                  </select>
                </td>
                <td class="text-center">
                  <?php if ($idx > 0): ?>
                    <a href="javascript:void(0);" onclick="removeCrRow(<?php echo $idx; ?>)"><i class="fa fa-trash text-danger"></i></a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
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
          <textarea class="form-control" id="narration" name="narration" rows="2"><?php echo htmlspecialchars($first_row->narration ?? ''); ?></textarea>
        </div>
      </div>

      <!-- Submit Buttons -->
      <div class="ln_solid"></div>
      <div class="form-group row">
        <div class="col-md-12 text-center">
          <input type="hidden" id="vtime" name="vtime" value="<?php echo date('H:i:s', strtotime($first_row->voucher_date ?? 'now')); ?>" />
          <button type="submit" id="saveBtn" class="btn btn-success" onclick="return check_total();">
            <i class="fa fa-save"></i> Update Voucher
          </button>
          <a href="<?php echo site_url('accounts/view_journal_list'); ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Cancel
          </a>
        </div>
      </div>

    </form>
  </div>
</div>

<script>
var dr_index = <?php echo count($dr_items); ?>;
var cr_index = <?php echo count($cr_items); ?>;

$(document).ready(function() {
    $('.select2').select2({ width: '100%', placeholder: "Select", allowClear: true });

    $('#currency_id').on('change select2:select', function () {
        on_currency_change();
    });

    on_currency_change();
    calculate_grand_total();

    // Dynamically Add Debit Row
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
                '<a href="javascript:void(0);" onclick="removeDrRow('+dr_index+')">'+
                    '<i class="fa fa-trash text-danger"></i>'+
                '</a>'+
            '</td>'+
        '</tr>';

        $("#dr_body").append(row);
        $("#debtor"+dr_index+", #dr_cost_center"+dr_index).select2({ width:'100%' });
        dr_index++;
    });

    // Dynamically Add Credit Row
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
                '<a href="javascript:void(0);" onclick="removeCrRow('+cr_index+')">'+
                    '<i class="fa fa-trash text-danger"></i>'+
                '</a>'+
            '</td>'+
        '</tr>';

        $("#cr_body").append(row);
        $("#creditor"+cr_index+", #cr_cost_center"+cr_index).select2({ width:'100%' });
        cr_index++;
    });
});

function on_currency_change() {
  var selected = $('#currency_id option:selected');
  var code = selected.data('code') || 'AED';
  var rate = parseFloat(selected.data('rate')) || 1.0000;

  if (code !== '' && code.toUpperCase() !== 'AED') {
    $('#ex_rate_container').show();
    $('.fc_col').show();
    $('.curr_label').text(code.toUpperCase());
  } else {
    $('#ex_rate_container').hide();
    $('.fc_col').hide();
    $('.curr_label').text('AED');
    $('#exchange_rate').val('1.0000');
  }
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

    if(Math.abs(dr_total - cr_total) > 0.001 || dr_total === 0) {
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
</script>