<form class="form-horizontal" action="<?php echo base_url().'index.php/accounts/add_expense_details'; ?>" id="receipt" method="post" name="receipt">
    
    <!-- Form Header Controls Row (Fixed Grid Layout) -->
    <div class="row mb-3 align-items-center g-2">

        <!-- Branch Selection -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Branch <span class="text-danger">*</span></label>
            <select id="branch_id" name="branch_id" class="form-select form-select-sm select2" required>
                <option value="">Select Branch</option>
                <?php foreach($branch_list as $b) { ?>
                    <option value="<?php echo $b->branch_id; ?>"><?php echo htmlspecialchars($b->branch_name); ?></option>
                <?php } ?>
            </select>
        </div>

        <!-- Payment Date -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Payment Date <span class="text-danger">*</span></label>
            <div class="input-group input-group-sm date datepicker1">                            
                <input type="text" class="form-control form-control-sm datepicker1" id="v_date" name="v_date" value="<?php echo date('d-m-Y')?>" required tabindex="1">
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
            </div>
        </div>

        <!-- Currency Selection -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Currency <span class="text-danger">*</span></label>
            <select class="form-select form-select-sm select2" id="currency_id" name="currency_id" required onchange="handle_currency_change()">
                <?php if (!empty($currency_list)): ?>
                    <?php foreach ($currency_list as $curr): ?>
                        <option value="<?= $curr->currency_id; ?>" 
                                data-code="<?= htmlspecialchars($curr->currency_abbr); ?>" 
                                data-rate="<?= $curr->conversion_rate ?? 1.0; ?>"
                                <?= (strtoupper($curr->currency_abbr) == 'AED' || $curr->conversion_rate == 1) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($curr->currency_abbr) . ' - ' . htmlspecialchars($curr->currency_name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Exchange Rate -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Ex. Rate <span class="text-danger">*</span></label>
            <input type="number" step="0.000001" min="0.0001" class="form-control form-control-sm" id="exchange_rate" name="exchange_rate" value="1.0000" required onkeyup="calculate_grand_total()">
        </div>

    </div>
    
    <!-- Primary Bank / Cash Source Section -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" id="dr_table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 20%;">Select Bank / Source Group</th> 
                            <th style="width: 35%;">Select Ledger Account</th>  
                            <th style="width: 20%;">Cost Center</th>
                            <th style="width: 10%;">Type</th>  
                            <th style="width: 15%;">Amount</th>  
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select class="form-select form-select-sm select2" id="group_first_party" name="group_first_party" required onchange="get_ledger_from_group(this.value,'first','')">
                                    <option value="">Select Group</option>
                                    <?php foreach($account_records as $row) { 
                                        if($row->group_name=='Bank Accounts' || $row->group_name=='Cash-in-hand'){?>
                                            <option value="<?php echo $row->group_no; ?>"><?php echo $row->group_name; ?></option>
                                    <?php }} ?>
                                    <option disabled value="">-------Other----------</option>
                                    <?php foreach($account_records as $row) { 
                                        if($row->group_name!='Bank Accounts' && $row->group_name!='Cash-in-hand'){?>
                                            <option value="<?php echo $row->group_no; ?>"><?php echo $row->group_name; ?></option>
                                    <?php }} ?>
                                </select>
                            </td> 
                            <td>
                                <select class="form-select form-select-sm select2" id="ledger_first_party" name="ledger_first_party" required onchange="get_account_balance(1)">
                                </select>
                                <div id='balance_ledger1' class="text-muted small mt-1">Balance: -</div>
                            </td>   
                            <td>
                                <select class="form-select form-select-sm select2" id="cost_center_first" name="cost_center_first">
                                    <option value="NULL">None / Default</option>
                                    <?php foreach($cost_centers as $cc): ?>
                                        <option value="<?php echo $cc->cost_center_id; ?>"><?php echo htmlspecialchars($cc->cost_center_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm select2" id="first_type" name="first_type" required onchange="calculate_grand_total()">
                                    <option value="Cr">Credit(Cr)</option>
                                    <option value="Dr">Debit(Dr)</option>
                                </select>
                            </td> 
                            <td>
                                <input type="number" step='0.01' name="first_amount" id="first_amount" class="form-control form-control-sm" required min="0" onkeyup="calculate_grand_total()" onblur="calculate_grand_total()">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        
    <!-- Expense Allocation Lines Table -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 20%;">Select Group</th> 
                            <th style="width: 35%;">Select Ledger Account</th>  
                            <th style="width: 20%;">Cost Center</th>
                            <th style="width: 10%;">Type</th>  
                            <th style="width: 15%;">Amount 
                                <a id="cr_add_row" title="Add Row" class="btn btn-sm btn-warning text-white float-end"><span class="fa fa-plus"></span></a>
                            </th>  
                        </tr>
                    </thead>
                    <tbody id="cr_body">
                        <tr id='cr_addr0'>
                            <td>
                                <select class="form-select form-select-sm select2" id="group_second_party0" name="group_second_party[]" required onchange="get_ledger_from_group(this.value,'second',0)">
                                    <option value="">Select Group</option>
                                    <?php foreach($account_records as $row) { ?>
                                        <option value="<?php echo $row->group_no; ?>"><?php echo $row->group_name; ?></option>
                                    <?php } ?>
                                </select>
                            </td> 
                            <td>
                                <select class="form-select form-select-sm select2" id="ledger_second_party0" name="ledger_second_party[]" onchange="get_second_account_balance(0); get_invoice_list(0)" required>
                                </select>
                                <div id='set_balancecr0' class="text-muted small mt-1">Balance: -</div>
                                <select class="form-select form-select-sm select2 mt-1" id='inv0' name='inv[]' onchange="get_invoice_amount(0); calculate_grand_total();">
                                </select>
                            </td>    
                            <td>
                                <select class="form-select form-select-sm select2" id="cost_center_second0" name="cost_center_second[]">
                                    <option value="NULL">None / Default</option>
                                    <?php foreach($cost_centers as $cc): ?>
                                        <option value="<?php echo $cc->cost_center_id; ?>"><?php echo htmlspecialchars($cc->cost_center_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm select2 line_type" id="second_type0" name="second_type[]" required onchange="calculate_grand_total()">
                                    <option value="Dr">Debit(Dr)</option>
                                    <option value="Cr">Credit(Cr)</option>
                                </select>
                            </td> 
                            <td>
                                <input type="number" step='0.01' name="second_amount[]" id="second_amount0" class="form-control form-control-sm line_amount" required min="0" onkeyup="calculate_grand_total()" onblur="calculate_grand_total()">
                            </td>
                        </tr>
                        <tr id='cr_addr1'></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
              
    <!-- Totals & Summary -->
    <div class="row mb-2 justify-content-end">
        <label class="col-sm-3 col-form-label text-end fw-bold">Total Debit:</label>
        <div class="col-sm-2">
            <input class="form-control form-control-sm text-end fw-bold bg-light" id="debit_total" name="debit_total" type="text" value="0.00" readonly>
        </div>
    </div>

    <div class="row mb-2 justify-content-end">
        <label class="col-sm-3 col-form-label text-end fw-bold">Total Credit:</label>
        <div class="col-sm-2">
            <input class="form-control form-control-sm text-end fw-bold bg-light" id="credit_total" name="credit_total" type="text" value="0.00" readonly>
        </div>
    </div>

    <div class="row mb-2 justify-content-end">
        <label class="col-sm-3 col-form-label text-end fw-bold">Difference:</label>
        <div class="col-sm-2">
            <input class="form-control form-control-sm text-end fw-bold bg-light" id="difference_total" name="difference_total" type="text" value="0.00" readonly>
        </div>
    </div>

    <!-- Base Currency Conversion Row -->
    <div class="row mb-3 justify-content-end" id="base_currency_summary_row" style="display:none;">
        <label class="col-sm-3 col-form-label text-end text-muted">Equivalent Total (AED):</label>
        <div class="col-sm-2">
            <input class="form-control form-control-sm text-end bg-light" id="base_total" name="base_total" type="text" value="0.00" readonly>
        </div>
    </div>
              
    <!-- Narration & Actions -->
    <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Narration:</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="narration" name="narration" rows="2" placeholder="Enter transaction details or description..."></textarea>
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
    <div class="row">
        <div class="col-sm-10 offset-sm-2">
            <input type="hidden" id="vtime" name="vtime" value="<?php echo date('h:i:s');?>" />
            <input type="hidden" id="invoiceID" name="invoiceID" />
            <button type="submit" class="btn btn-primary" onclick="return check_total();">Save Payment</button>&nbsp;&nbsp;
            <button type="reset" class="btn btn-secondary">Reset</button>&nbsp;&nbsp;
            <a target='_blank' class="btn btn-info text-white" href="<?php echo base_url().'index.php/Accounts/journal'?>">Add Journal Voucher</a>
            <input id="check_dr_id" name="check_dr_id" type="hidden" value="">
        </div>
    </div>
</form>

<!-- Dynamic Template -->
<div id="cc_options_template" style="display:none;">
    <option value="NULL">None / Default</option>
    <?php foreach($cost_centers as $cc): ?>
        <option value="<?php echo $cc->cost_center_id; ?>"><?php echo htmlspecialchars($cc->cost_center_name); ?></option>
    <?php endforeach; ?>
</div>

<style>
/* Essential Fix: Forces Select2 containers to take full column width instead of collapsing to 0px */
.select2-container {
    width: 100% !important;
}
</style>

<script>
$(document).ready(function(){
    // Force explicit 100% width on initialization
    $('.select2').select2({ width: '100%' });

    var k = 1;
    var cc_options_html = $('#cc_options_template').html();

    $("#cr_add_row").click(function() {
        var row_html = "<td><select class='form-select form-select-sm select2' id='group_second_party"+k+"' name='group_second_party[]' required onchange=\"get_ledger_from_group(this.value,'second',"+k+")\"><option value=''>Select Group</option><?php foreach($account_records as $row) { ?><option value='<?php echo $row->group_no; ?>'><?php echo $row->group_name; ?></option><?php } ?></select></td>" +
            "<td><select class='form-select form-select-sm select2' id='ledger_second_party"+k+"' name='ledger_second_party[]' onchange='get_second_account_balance("+k+"); get_invoice_list("+k+")' required></select><div id='set_balancecr"+k+"' class='text-muted small mt-1'>Balance: -</div><select class='form-select form-select-sm select2 mt-1' id='inv"+k+"' name='inv[]' onchange='get_invoice_amount("+k+"); calculate_grand_total();'></select></td>" +
            "<td><select class='form-select form-select-sm select2' id='cost_center_second"+k+"' name='cost_center_second[]'>" + cc_options_html + "</select></td>" +
            "<td><select class='form-select form-select-sm select2 line_type' id='second_type"+k+"' name='second_type[]' required onchange='calculate_grand_total()'><option value='Dr'>Debit(Dr)</option><option value='Cr'>Credit(Cr)</option></select></td>" +
            "<td><input type='number' step='0.01' name='second_amount[]' id='second_amount"+k+"' class='form-control form-control-sm line_amount' required min=0 onkeyup='calculate_grand_total()' onblur='calculate_grand_total()'></td><td><a onclick='remove_row_cr("+k+");' id='delete_row"+k+"' title='Delete Row' class='btn btn-sm btn-danger text-white remove1 mt-1'><span class='fa fa-trash'></span></a></td>";

        $('#cr_addr'+k).html(row_html);
        $('#cr_body').append('<tr id="cr_addr'+(k+1)+'"></tr>');
        
        // Re-initialize Select2 for new elements with 100% width
        $('#cr_addr' + k + ' .select2').select2({ width: '100%' });
        k++;          
    });
});  

function handle_currency_change() {
    var selected_option = $('#currency_id option:selected');
    var rate = parseFloat(selected_option.data('rate')) || 1.0;
    var code = selected_option.data('code') || 'AED';

    $('#exchange_rate').val(rate.toFixed(6));
    
    if(code !== 'AED' && rate !== 1) {
        $('#base_currency_summary_row').show();
    } else {
        $('#base_currency_summary_row').hide();
    }
    calculate_grand_total();
}

function remove_row_cr(append_id) {        
    $('#cr_addr'+append_id).remove();
    calculate_grand_total();
}

function get_ledger_from_group(account_id, type, append_id) {
    var ledger_element_id = (type === 'first') ? 'ledger_first_party' : 'ledger_second_party' + append_id;
    var $ledgerSelect = $('#' + ledger_element_id);
    
    if (!account_id) {
        $ledgerSelect.html('<option value="">Select Ledger</option>').trigger('change');
        if (type === 'first') {
            $('#balance_ledger1').html('Balance: -');
        } else {
            $('#set_balancecr' + append_id).html('Balance: -');
        }
        return;
    }

    $.ajax({
        url: "<?php echo site_url('Accounts/ajax_get_ledger_group'); ?>",
        type: 'POST',
        data: { account_id: account_id, type: type },
        success: function(msg) {
            $ledgerSelect.html(msg);
            
            if ($ledgerSelect.hasClass("select2-hidden-accessible")) {
                $ledgerSelect.select2('destroy').select2({ width: '100%' });
            } else {
                $ledgerSelect.select2({ width: '100%' });
            }

            var selectedVal = $ledgerSelect.val();
            if (selectedVal) {
                if (type === 'first') {
                    get_account_balance(1);
                } else {
                    get_second_account_balance(append_id);
                }
            } else {
                if (type === 'first') {
                    $('#balance_ledger1').html('Balance: -');
                } else {
                    $('#set_balancecr' + append_id).html('Balance: -');
                }
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: ", error);
        }
    });
}

function get_account_balance(append_id) {
    var tmp = (append_id == '1') ? 'ledger_first_party' : 'ledger_second_party';
    var labelid = (append_id == '1') ? 'balance_ledger1' : 'balance_ledger2';

    var account_id = document.getElementById(tmp).value;
    var today = "<?php echo date('Y-m-d')?>";
    
    if(!account_id) return;

    $.ajax({
        url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
        type: 'POST',
        data: {account_id: account_id, today: today},
        success: function(msg) {
            if(msg) {
                var res = (msg >= 0) ? msg + ' Dr' : (msg * -1) + ' Cr';
                document.getElementById(labelid).innerHTML = 'Balance: ' + res;
            }
        }
    });
}

function get_second_account_balance(append_id) {
    var account_id = document.getElementById("ledger_second_party" + append_id).value;
    var today = "<?php echo date('Y-m-d')?>";
    
    if(!account_id) return;

    $.ajax({
        url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
        type: 'POST',
        data: {account_id: account_id, today: today},
        success: function(msg) {
            if(msg) {
                document.getElementById('set_balancecr' + append_id).innerHTML = 'Balance: ' + msg;
                get_invoice_list(append_id);
            }
        }
    });
}

function calculate_grand_total() {
    var total_debit = 0;
    var total_credit = 0;

    var first_amt = parseFloat($('#first_amount').val()) || 0;
    var first_type = $('#first_type').val();
    if (first_type === 'Dr') {
        total_debit += first_amt;
    } else {
        total_credit += first_amt;
    }

    $('#cr_body tr').each(function() {
        var line_amt = parseFloat($(this).find('.line_amount').val()) || 0;
        var line_type = $(this).find('.line_type').val();

        if (line_type === 'Dr') {
            total_debit += line_amt;
        } else if (line_type === 'Cr') {
            total_credit += line_amt;
        }
    });

    $('#debit_total').val(total_debit.toFixed(2));
    $('#credit_total').val(total_credit.toFixed(2));

    var diff = Math.abs(total_debit - total_credit);
    $('#difference_total').val(diff.toFixed(2));

    var rate = parseFloat($('#exchange_rate').val()) || 1.0;
    var base_total = total_debit * rate;
    $('#base_total').val(base_total.toFixed(2));
}

function check_total() {

    calculate_grand_total();
    var dr_total = parseFloat($('#debit_total').val()) || 0;
    var cr_total = parseFloat($('#credit_total').val()) || 0;
    var diff = Math.abs(dr_total - cr_total);
    if (Math.abs(diff) > 0.01) {
        alert(
            "Debit total and Credit total must match before saving."
        );
        return false;
    }
    return true;
}

function get_invoice_list(append_id) {

    var group_second_party =
        $('#group_second_party' + append_id).val();

    var ledger_second_party =
        $('#ledger_second_party' + append_id).val();

    var $invoiceSelect =
        $('#inv' + append_id);

    // Clear current list
    $invoiceSelect.empty();

    if (!ledger_second_party) {
        return;
    }

    // Only customers / suppliers
    if (group_second_party == '29' || group_second_party == '30') {

        $.ajax({
            url: "<?php echo site_url('Accounts/ajax_get_invoice_list'); ?>",
            type: 'POST',
            data: {
                account_id: ledger_second_party
            },

            beforeSend: function() {

                $invoiceSelect
                    .html('<option value="">Loading...</option>')
                    .trigger('change');
            },

            success: function(msg) {

                if ($.trim(msg) !== '') {

                    $invoiceSelect.html(
                        '<option value="">Select Invoice / GRN</option>' + msg
                    );

                } else {

                    $invoiceSelect.html(
                        '<option value="">No outstanding invoices / GRNs</option>'
                    );
                }

                if ($invoiceSelect.hasClass('select2-hidden-accessible')) {
                    $invoiceSelect.select2('destroy');
                }

                $invoiceSelect.select2({
                    width: '100%',
                    placeholder: 'Select Invoice / GRN',
                    allowClear: true
                });
            },

            error: function(xhr) {

                console.error(
                    'Invoice/GRN AJAX Error:',
                    xhr.responseText
                );

                $invoiceSelect.html(
                    '<option value="">Unable to load documents</option>'
                );
            }
        });
    }
}
function get_invoice_amount(append_id) {
    var value = $('#inv' + append_id).val();

    if (!value) {
        return;
    }

    var parts = value.split('#');

    var invoiceAmount = parseFloat(parts[1]) || 0;

    $('#second_amount' + append_id).val(
        invoiceAmount.toFixed(2)
    );

    calculate_grand_total();
}
</script>