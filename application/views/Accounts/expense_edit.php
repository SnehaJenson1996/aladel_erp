<form class="form-horizontal" action="<?php echo base_url().'index.php/accounts/update_expense_details'; ?>" id="receipt_edit" method="post" name="receipt_edit">
    <input type="hidden" name="voucher_code" value="<?php echo htmlspecialchars($voucher_code); ?>" />
    
    <!-- Form Header Controls Row -->
    <div class="row mb-3 align-items-center g-2">

        <!-- Branch Selection -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Branch <span class="text-danger">*</span></label>
            <select id="branch_id" name="branch_id" class="form-select form-select-sm select2" required>
                <option value="">Select Branch</option>
                <?php foreach($branch_list as $b) { ?>
                    <option value="<?php echo $b->branch_id; ?>" <?php echo ($b->branch_id == $primary_line->branch_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($b->branch_name); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Payment Date -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Payment Date <span class="text-danger">*</span></label>
            <div class="input-group input-group-sm date datepicker1">                            
                <input type="text" class="form-control form-control-sm datepicker1" id="v_date" name="v_date" value="<?php echo date('d-m-Y', strtotime($primary_line->voucher_date)); ?>" required>
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
            </div>
        </div>

        <!-- Currency Selection -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Currency <span class="text-danger">*</span></label>
            <select class="form-select form-select-sm select2" id="currency_id" name="currency_id" required onchange="update_currency_rate()">
                <?php if (!empty($currency_list)): ?>
                    <?php foreach ($currency_list as $curr): ?>
                        <option value="<?= $curr->currency_id; ?>" 
                                data-code="<?= htmlspecialchars($curr->currency_abbr); ?>" 
                                data-rate="<?= $curr->conversion_rate ?? 1.0; ?>"
                                <?= ($curr->currency_id == $primary_line->currency_id) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($curr->currency_abbr) . ' - ' . htmlspecialchars($curr->currency_name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Exchange Rate -->
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Ex. Rate <span class="text-danger">*</span></label>
            <input type="number" step="0.000001" min="0.0001" class="form-control form-control-sm" id="exchange_rate" name="exchange_rate" value="<?php echo htmlspecialchars($primary_line->exchange_rate); ?>" required onkeyup="calculate_grand_total()">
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
                                    <?php foreach($account_records as $row) { ?>
                                        <option value="<?php echo $row->group_no; ?>" <?php echo ($row->group_no == $primary_line->group_no) ? 'selected' : ''; ?>>
                                            <?php echo $row->group_name; ?>
                                        </option>
                                    <?php } ?>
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
                                        <option value="<?php echo $cc->cost_center_id; ?>" <?php echo ($cc->cost_center_id == $primary_line->cost_center_id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cc->cost_center_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm select2 line_type_first" id="first_type" name="first_type" required onchange="calculate_grand_total()">
                                    <option value="Cr" <?php echo ($primary_line->drcr_type == 'Cr' || empty($primary_line->drcr_type)) ? 'selected' : ''; ?>>Credit(Cr)</option>
                                    <option value="Dr" <?php echo ($primary_line->drcr_type == 'Dr') ? 'selected' : ''; ?>>Debit(Dr)</option>
                                </select>
                            </td> 
                            <td>
                                <input type="number" step='0.01' name="first_amount" id="first_amount" class="form-control form-control-sm" value="<?php echo htmlspecialchars($primary_line->fc_amount); ?>" required min="0" onkeyup="calculate_grand_total()" onblur="calculate_grand_total()">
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
                        <?php 
                        $k = 0; 
                        foreach($allocation_lines as $line): 
                        ?>
                        <tr id='cr_addr<?php echo $k; ?>' class="allocation_row">
                            <td>
                                <select class="form-select form-select-sm select2" id="group_second_party<?php echo $k; ?>" name="group_second_party[]" required onchange="get_ledger_from_group(this.value,'second',<?php echo $k; ?>)">
                                    <option value="">Select Group</option>
                                    <?php foreach($account_records as $row) { ?>
                                        <option value="<?php echo $row->group_no; ?>" <?php echo ($row->group_no == $line->group_no) ? 'selected' : ''; ?>>
                                            <?php echo $row->group_name; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td> 
                            <td>
                                <select class="form-select form-select-sm select2" id="ledger_second_party<?php echo $k; ?>" name="ledger_second_party[]" onchange="get_second_account_balance(<?php echo $k; ?>); get_invoice_list(<?php echo $k; ?>)" required>
                                </select>
                                <div id='set_balancecr<?php echo $k; ?>' class="text-muted small mt-1">Balance: -</div>
                                <select class="form-select form-select-sm select2 mt-1" id='inv<?php echo $k; ?>' name='inv[]' onchange="get_invoice_amount(<?php echo $k; ?>); calculate_grand_total();">
                                </select>
                            </td>    
                            <td>
                                <select class="form-select form-select-sm select2" id="cost_center_second<?php echo $k; ?>" name="cost_center_second[]">
                                    <option value="NULL">None / Default</option>
                                    <?php foreach($cost_centers as $cc): ?>
                                        <option value="<?php echo $cc->cost_center_id; ?>" <?php echo ($cc->cost_center_id == $line->cost_center_id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cc->cost_center_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm select2 line_type" id="second_type<?php echo $k; ?>" name="second_type[]" required onchange="calculate_grand_total()">
                                    <option value="Dr" <?php echo ($line->drcr_type == 'Dr' || empty($line->drcr_type)) ? 'selected' : ''; ?>>Debit(Dr)</option>
                                    <option value="Cr" <?php echo ($line->drcr_type == 'Cr') ? 'selected' : ''; ?>>Credit(Cr)</option>
                                </select>
                            </td> 
                            <td>
                                <input type="number" step='0.01' name="second_amount[]" id="second_amount<?php echo $k; ?>" class="form-control form-control-sm line_amount" value="<?php echo htmlspecialchars($line->fc_amount); ?>" required min="0" onkeyup="calculate_grand_total()" onblur="calculate_grand_total()">
                            </td>
                            <?php if ($k > 0): ?>
                            <td>
                                <a onclick="remove_row_cr(<?php echo $k; ?>);" class="btn btn-sm btn-danger text-white mt-1"><span class="fa fa-trash"></span></a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php 
                        $k++; 
                        endforeach; 
                        ?>
                        <tr id='cr_addr<?php echo $k; ?>'></tr>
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

    <div class="row mb-3 justify-content-end" id="base_currency_summary_row" style="display:none;">
        <label class="col-sm-3 col-form-label text-end text-muted">Equivalent Total (AED):</label>
        <div class="col-sm-2">
            <input class="form-control form-control-sm text-end bg-light" id="base_total" name="base_total" type="text" value="0.00" readonly>
        </div>
    </div>
              
    <!-- Narration & Approvals -->
    <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Narration:</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="narration" name="narration" rows="2"><?php echo htmlspecialchars($primary_line->narration); ?></textarea>
        </div>
    </div>

    <div class="form-group row mb-3">
        <div class="col-md-6">
            <label class="form-label">Prepared By</label>
            <select class="form-control select2" id="employee_prepared" name="employee_prepared">
                <option value="">Select Employee</option>
                <?php foreach ($employees as $s) { ?>
                    <option value="<?php echo $s->employee_id; ?>" <?php echo ($s->employee_id == $primary_line->prepared_by) ? 'selected' : ''; ?>>
                        <?php echo $s->user_code . ' - ' . $s->employee_name; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Approved By</label>
            <select class="form-control select2" id="employee_approved" name="employee_approved">
                <option value="">Select Approver</option>
                <?php foreach ($employees as $s) { ?>
                    <option value="<?php echo $s->employee_id; ?>" <?php echo ($s->employee_id == $primary_line->approved_by) ? 'selected' : ''; ?>>
                        <?php echo $s->user_code . ' - ' . $s->employee_name; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-10 offset-sm-2">
            <input type="hidden" id="vtime" name="vtime" value="<?php echo date('H:i:s', strtotime($primary_line->voucher_date)); ?>" />
            <button type="submit" class="btn btn-success" onclick="return check_total();">Update Payment</button>&nbsp;&nbsp;
            <a href="<?php echo base_url().'index.php/accounts/view_payment_list'; ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>

<div id="cc_options_template" style="display:none;">
    <option value="NULL">None / Default</option>
    <?php foreach($cost_centers as $cc): ?>
        <option value="<?php echo $cc->cost_center_id; ?>"><?php echo htmlspecialchars($cc->cost_center_name); ?></option>
    <?php endforeach; ?>
</div>

<script>
var k = <?php echo count($allocation_lines); ?>;
var BASE_CURRENCY = 'AED'; // Define base currency code

$(document).ready(function() {
    // Initialize Select2 controls
    $('.select2').select2({ width: '100%' });

    // Directly bind primary line ledger
    if ('<?php echo $primary_line->group_no; ?>' !== '') {
        get_ledger_from_group('<?php echo $primary_line->group_no; ?>', 'first', '', '<?php echo $primary_line->account_id; ?>');
    }

    // Directly bind allocation line ledgers
    <?php foreach($allocation_lines as $idx => $line): ?>
        if ('<?php echo $line->group_no; ?>' !== '') {
            get_ledger_from_group(
                '<?php echo $line->group_no; ?>', 
                'second', 
                <?php echo $idx; ?>, 
                '<?php echo $line->account_id; ?>', 
                '<?php echo !empty($line->trans_id) ? ($line->trans_id . "#" . $line->invoice_amount . "#" . $line->invoice_code) : ""; ?>'
            );
        }
    <?php endforeach; ?>

    // Bind Select2 change event for currency selection explicitly
    $('#currency_id').on('change.select2', function() {
        update_currency_rate();
    });

    // Recalculate live when exchange rate is changed manually
    $('#exchange_rate').on('input keyup change', function() {
        calculate_grand_total();
    });

    // Dynamic row addition
    $("#cr_add_row").click(function() {
        var cc_options_html = $('#cc_options_template').html();
        var row_html = 
            "<tr id='cr_addr"+k+"' class='allocation_row'>" +
            "<td><select class='form-select form-select-sm select2' id='group_second_party"+k+"' name='group_second_party[]' required onchange=\"get_ledger_from_group(this.value,'second',"+k+")\"><option value=''>Select Group</option><?php foreach($account_records as $row) { ?><option value='<?php echo $row->group_no; ?>'><?php echo $row->group_name; ?></option><?php } ?></select></td>" +
            "<td><select class='form-select form-select-sm select2' id='ledger_second_party"+k+"' name='ledger_second_party[]' onchange='get_second_account_balance("+k+"); get_invoice_list("+k+")' required></select><div id='set_balancecr"+k+"' class='text-muted small mt-1'>Balance: -</div><select class='form-select form-select-sm select2 mt-1' id='inv"+k+"' name='inv[]' onchange='get_invoice_amount("+k+"); calculate_grand_total();'></select></td>" +
            "<td><select class='form-select form-select-sm select2' id='cost_center_second"+k+"' name='cost_center_second[]'>" + cc_options_html + "</select></td>" +
            "<td><select class='form-select form-select-sm select2 line_type' id='second_type"+k+"' name='second_type[]' required onchange='calculate_grand_total()'><option value='Dr' selected>Debit(Dr)</option><option value='Cr'>Credit(Cr)</option></select></td>" +
            "<td><input type='number' step='0.01' name='second_amount[]' id='second_amount"+k+"' class='form-control form-control-sm line_amount' required min=0 onkeyup='calculate_grand_total()' onblur='calculate_grand_total()'></td>" +
            "<td><a onclick='remove_row_cr("+k+");' id='delete_row"+k+"' title='Delete Row' class='btn btn-sm btn-danger text-white remove1 mt-1'><span class='fa fa-trash'></span></a></td>" +
            "</tr>";

        $('#cr_body').append(row_html);
        $('#cr_addr' + k + ' .select2').select2({ width: '100%' });
        k++;          
    });

    // Run initial rate UI and total calculation on page load
    refresh_currency_ui();
});

// Update exchange rate input based on selected currency option
function update_currency_rate() {
    var $opt = $('#currency_id option:selected');
    var code = $opt.data('code') || '';
    var rate = parseFloat($opt.data('rate'));

    if (code === BASE_CURRENCY || !rate || rate <= 0) {
        rate = 1.0;
    }

    $('#exchange_rate').val(rate.toFixed(6));
    refresh_currency_ui();
}

function refresh_currency_ui() {
    var $opt = $('#currency_id option:selected');
    var code = $opt.data('code') || '';

    if (code === BASE_CURRENCY) {
        $('#base_currency_summary_row').hide();
    } else {
        $('#base_currency_summary_row').show();
    }
    
    calculate_grand_total();
}

function calculate_grand_total() {
    var total_debit = 0;
    var total_credit = 0;

    // 1. Primary Line Calculation
    var first_amt = parseFloat($('#first_amount').val()) || 0;
    var first_type = $('#first_type').val();
    
    if (first_type === 'Dr') {
        total_debit += first_amt;
    } else if (first_type === 'Cr') {
        total_credit += first_amt;
    }

    // 2. Allocation Rows Calculation
    $('.line_amount').each(function() {
        var $row = $(this).closest('tr');
        var line_amt = parseFloat($(this).val()) || 0;
        var line_type = $row.find('.line_type').val();

        if (line_type === 'Dr') {
            total_debit += line_amt;
        } else if (line_type === 'Cr') {
            total_credit += line_amt;
        }
    });

    // Update Totals
    $('#debit_total').val(total_debit.toFixed(2));
    $('#credit_total').val(total_credit.toFixed(2));

    var diff = Math.abs(total_debit - total_credit);
    $('#difference_total').val(diff.toFixed(2));

    var rate = parseFloat($('#exchange_rate').val()) || 1.0;
    $('#base_total').val((total_debit * rate).toFixed(2));
}

function remove_row_cr(append_id) {        
    $('#cr_addr' + append_id).remove();
    calculate_grand_total();
}

function get_ledger_from_group(group_no, type, append_id, selected_acc_id, invoice_val) {
    if (!group_no) return;
    
    var ledgerSelectId = (type === 'first') ? '#ledger_first_party' : '#ledger_second_party' + append_id;

    $.ajax({
        url: "<?php echo site_url('Accounts/ajax_get_ledger_group'); ?>",
        type: 'POST',
        data: { account_id: group_no, type: type },
        success: function(msg) {
            $(ledgerSelectId).html(msg);
            
            if (selected_acc_id) {
                $(ledgerSelectId).val(selected_acc_id);
            }
            $(ledgerSelectId).trigger('change.select2');

            if (type === 'first') {
                get_account_balance(1);
            } else {
                get_second_account_balance(append_id);
                if (invoice_val) {
                    setTimeout(function() {
                        $('#inv' + append_id).val(invoice_val).trigger('change.select2');
                    }, 300);
                }
            }
            calculate_grand_total();
        }
    });
}

function check_total() {
    calculate_grand_total();
    var dr_total = parseFloat($('#debit_total').val()) || 0;
    var cr_total = parseFloat($('#credit_total').val()) || 0;
    var diff = Math.abs(dr_total - cr_total);
    if (Math.abs(diff) > 0.01) {
        alert("Debit total and Credit total must match before saving.");
        return false;
    }
    return true;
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

function get_invoice_list(append_id) {
    var group_second_party = $('#group_second_party' + append_id).val();
    var ledger_second_party = $('#ledger_second_party' + append_id).val();
    var $invoiceSelect = $('#inv' + append_id);

    $invoiceSelect.empty();

    if (!ledger_second_party) return;

    if (group_second_party == '29' || group_second_party == '30') {
        $.ajax({
            url: "<?php echo site_url('Accounts/ajax_get_invoice_list'); ?>",
            type: 'POST',
            data: { account_id: ledger_second_party },
            beforeSend: function() {
                $invoiceSelect.html('<option value="">Loading...</option>').trigger('change');
            },
            success: function(msg) {
                if ($.trim(msg) !== '') {
                    $invoiceSelect.html('<option value="">Select Invoice / GRN</option>' + msg);
                } else {
                    $invoiceSelect.html('<option value="">No outstanding invoices / GRNs</option>');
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
                $invoiceSelect.html('<option value="">Unable to load documents</option>');
            }
        });
    }
}

function get_invoice_amount(append_id) {
    var value = $('#inv' + append_id).val();
    if (!value) return;

    var parts = value.split('#');
    var invoiceAmount = parseFloat(parts[1]) || 0;

    $('#second_amount' + append_id).val(invoiceAmount.toFixed(2));
    calculate_grand_total();
}
</script>