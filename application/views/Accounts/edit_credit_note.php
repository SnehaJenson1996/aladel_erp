<div class="x_panel">
    <div class="x_content">

        <form class="form-horizontal form-label-left"
              action="<?php echo base_url('index.php/accounts/update_credit_note'); ?>"
              id="creditNoteForm"
              method="post"
              name="creditNoteForm">

            <!-- Primary Master Key -->
            <input type="hidden" name="credit_note_id" value="<?php echo $credit_note_edit['master']->id ?? $credit_note_edit['master']->credit_note_id ?? ''; ?>">
            <!-- =========================================================
                 BASIC DETAILS
            ========================================================== -->

            <div class="form-group row">

                <!-- Date -->
                <label class="col-md-1 col-sm-2 col-form-label">
                    Date <span class="text-danger">*</span>
                </label>

                <div class="col-md-2 col-sm-4">
                    <div class="input-group date datepicker1">
                        <input type="text"
                               class="form-control form-control-sm"
                               id="v_date"
                               name="v_date"
                               value="<?php echo !empty($credit_note_edit['master']->voucher_date) ? date('d-m-Y', strtotime($credit_note_edit['master']->voucher_date)) : date('d-m-Y'); ?>"
                               required>
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                    </div>
                </div>

                <!-- Branch -->
                <label class="col-md-1 col-sm-2 col-form-label">
                    Branch <span class="text-danger">*</span>
                </label>

                <div class="col-md-2 col-sm-4">
                    <select id="branch_id"
                            name="branch_id"
                            class="form-control form-control-sm select2"
                            required>
                        <option value="">Select Branch</option>
                        <?php foreach ($branch_list as $b) { ?>
                            <option value="<?php echo $b->branch_id; ?>"
                                <?php echo (isset($credit_note_edit['master']->branch_id) && $credit_note_edit['master']->branch_id == $b->branch_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($b->branch_name); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Currency -->
                <label class="col-md-1 col-sm-2 col-form-label">
                    Currency <span class="text-danger">*</span>
                </label>

                <div class="col-md-2 col-sm-4">
                    <select id="currency_id"
                            name="currency_id"
                            class="form-control form-control-sm select2"
                            onchange="on_currency_change();"
                            required>
                        <?php if (!empty($currency_list)) { ?>
                            <?php foreach ($currency_list as $curr) { ?>
                                <option value="<?php echo $curr->currency_id; ?>"
                                        data-code="<?php echo htmlspecialchars($curr->currency_abbr); ?>"
                                        data-rate="<?php echo isset($curr->conversion_rate) ? $curr->conversion_rate : 1; ?>"
                                    <?php echo (isset($credit_note_edit['master']->currency_id) && $credit_note_edit['master']->currency_id == $curr->currency_id) ? 'selected' : ''; ?>>
                                    <?php
                                    echo htmlspecialchars($curr->currency_abbr)
                                         . ' - '
                                         . htmlspecialchars($curr->currency_name);
                                    ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <!-- Cost Center -->
                <label class="col-md-1 col-sm-2 col-form-label">
                    Cost Center
                </label>

                <div class="col-md-2 col-sm-4">
                    <select id="cost_center_id"
                            name="cost_center_id"
                            class="form-control form-control-sm select2">
                        <option value="">Select Cost Center</option>
                        <?php foreach ($cost_centers as $cc) { ?>
                            <option value="<?php echo $cc->cost_center_id; ?>"
                                <?php echo (isset($credit_note_edit['master']->cost_center_id) && $credit_note_edit['master']->cost_center_id == $cc->cost_center_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cc->cost_center_name); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

            </div>

            <!-- Exchange Rate Container -->
            <div class="form-group row" id="ex_rate_container" style="display:none;">
                <label class="col-md-1 col-sm-2 col-form-label">
                    Rate (<span class="curr_label">FC</span> to AED)
                </label>
                <div class="col-md-2 col-sm-4">
                    <input type="number" step="0.000001" class="form-control form-control-sm" id="exchange_rate" name="exchange_rate" 
                           value="<?php echo !empty($credit_note_edit['master']->exchange_rate) ? $credit_note_edit['master']->exchange_rate : '1.0000'; ?>" 
                           onkeyup="recalculate_all_base_amounts();" onchange="recalculate_all_base_amounts();">
                </div>
            </div>

            <!-- =========================================================
                 INVOICE
            ========================================================== -->

            <div class="form-group row">
                <label class="col-md-1 col-sm-2 col-form-label">
                    Invoice
                </label>
                <div class="col-md-4 col-sm-6">
                    <select id="invoice_id"
                            name="invoice_id"
                            class="form-control select2"
                            required
                            onchange="get_invoice_details();">
                        <option value="">Select Invoice / Sales Return</option>
                        <?php foreach ($invoice_list as $row) { ?>
                            <option value="<?php echo $row->invoice_id; ?>"
                                <?php echo (isset($credit_note_edit['master']->invoice_id) && $credit_note_edit['master']->invoice_id == $row->invoice_id) ? 'selected' : ''; ?>>
                                Invoice: <?php echo htmlspecialchars($row->invoice_code); ?> 
                                <?php if (!empty($row->customer_name)) { ?>
                                    - <?php echo htmlspecialchars($row->customer_name); ?>
                                <?php } ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <!-- =========================================================
                 RETURN ITEMS
            ========================================================== -->

            <div class="form-group row d-none" id="return_items_wrapper">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <label style="font-weight:bold; margin-bottom:10px; display:block; color:#464a4c;">
                        Return Items
                    </label>
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="5%">Select</th>
                                <th>Product</th>
                                <th>Invoice Qty</th>
                                <th>Already Returned</th>
                                <th>Available</th>
                                <th>Price</th>
                                <th>Return Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="return_items"></tbody>
                    </table>
                </div>
            </div>

            <!-- =========================================================
                 DEBIT ACCOUNTS
            ========================================================== -->

            <div class="form-group row">
                <div class="col-md-12">
                    <h4>
                        Debit Accounts (Dr)
                        <small class="text-muted">Sales Return / VAT</small>
                    </h4>
                    <table class="table table-bordered table-hover" id="dr_table">
                        <thead class="thead-light">
                            <tr>
                                <th>Debit Account</th>
                                <th width="18%" class="fc_col" style="display:none;">Amount (<span class="curr_label">FC</span>)</th>
                                <th width="18%">Amount (AED)</th>
                                <th width="10%">Balance</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="dr_body">
                            <?php 
                            $dr_index = 0;
                            if (!empty($credit_note_edit['debit_lines'])) {
                                foreach ($credit_note_edit['debit_lines'] as $line) { 
                            ?>
                                <tr id="dr_addr<?php echo $dr_index; ?>">
                                    <td>
                                        <select class="form-control form-control-sm select2"
                                                id="debtor<?php echo $dr_index; ?>"
                                                name="debtor[]"
                                                onchange="get_account_balance(<?php echo $dr_index; ?>,'dr')"
                                                required>
                                            <option value="">Select</option>
                                            <?php foreach ($sundry_detors_records as $row) { ?>
                                                <option value="<?php echo $row->account_id; ?>" <?php echo ($line->account_id == $row->account_id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($row->account_name); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td class="fc_col" style="display:none;">
                                        <input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount<?php echo $dr_index; ?>" 
                                               value="<?php echo isset($line->fc_amount) ? $line->fc_amount : ''; ?>" 
                                               class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(<?php echo $dr_index; ?>,'dr')" placeholder="0.00">
                                    </td>
                                    <td>
                                        <!-- Debit Input Field -->
								<input type="number" step="0.01" min="0" name="dr_amount[]" id="dr_amount<?php echo $dr_index; ?>" 
									value="<?php echo number_format((float)($line->amount ?? $line->dr_amount ?? 0), 2, '.', ''); ?>" 
									class="form-control form-control-sm debit_sum" oninput="calculate_grand_total()" required>
											  
                                    </td>
                                    <td><label id="set_balancedr<?php echo $dr_index; ?>"></label></td>
                                    <td>
                                        <?php if ($dr_index === 0) { ?>
                                            <button type="button" class="btn btn-sm btn-warning text-white float-end" onclick="addDebitRow();">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-xs btn-danger" onclick="removeDebitRow(<?php echo $dr_index; ?>)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php 
                                    $dr_index++;
                                }
                            } else { 
                            ?>
                                <tr id="dr_addr0">
                                    <td>
                                        <select class="form-control form-control-sm select2" id="debtor0" name="debtor[]" onchange="get_account_balance(0,'dr')" required>
                                            <option value="">Select</option>
                                            <?php foreach ($sundry_detors_records as $row) { ?>
                                                <option value="<?php echo $row->account_id; ?>"><?php echo htmlspecialchars($row->account_name); ?></option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td class="fc_col" style="display:none;">
                                        <input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount0" class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(0,'dr')" placeholder="0.00">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" name="dr_amount[]" id="dr_amount0" class="form-control form-control-sm debit_sum" oninput="calculate_grand_total()" required>
                                    </td>
                                    <td><label id="set_balancedr0"></label></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning text-white float-end" onclick="addDebitRow();">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- =========================================================
                 VAT
            ========================================================== -->

            <div class="form-group row">
                <div class="col-md-1"></div>
                <label class="col-md-2 col-form-label">VAT (5%)</label>
                <div class="col-md-1">
                    <input type="checkbox" id="apply_vat" name="apply_vat" value="1" 
                           <?php echo (!empty($credit_note_edit['master']->apply_vat)) ? 'checked' : ''; ?> 
                           onchange="calculate_grand_total();">
                </div>
                <label class="col-md-2 col-form-label">VAT Amount</label>
                <div class="col-md-3">
                    <input type="text" id="vat_amount" name="vat_amount" class="form-control bg-light" 
                           value="<?php echo !empty($credit_note_edit['master']->vat_amount) ? number_format($credit_note_edit['master']->vat_amount, 2, '.', '') : '0.00'; ?>" readonly>
                </div>
            </div>

            <!-- =========================================================
                 CREDIT ACCOUNTS
            ========================================================== -->

            <div class="form-group row">
                <div class="col-md-12">
                    <h4>Credit Accounts (Cr)</h4>
                    <table class="table table-bordered table-hover" id="cr_table">
                        <thead class="thead-light">
                            <tr>
                                <th>Credit Account</th>
                                <th width="18%" class="fc_col" style="display:none;">Amount (<span class="curr_label">FC</span>)</th>
                                <th width="18%">Amount (AED)</th>
                                <th width="10%">Balance</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="cr_body">
                            <?php 
                            $cr_index = 0;
                            if (!empty($credit_note_edit['credit_lines'])) {
                                foreach ($credit_note_edit['credit_lines'] as $line) { 
                            ?>
                                <tr id="cr_addr<?php echo $cr_index; ?>">
                                    <td>
                                        <select class="form-control form-control-sm select2"
                                                id="creditor<?php echo $cr_index; ?>"
                                                name="creditor[]"
                                                onchange="get_account_balance(<?php echo $cr_index; ?>,'cr')"
                                                required>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($credit_records as $row) { ?>
                                                <option value="<?php echo $row->account_id; ?>" <?php echo ($line->account_id == $row->account_id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($row->account_name); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td class="fc_col" style="display:none;">
                                        <input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount<?php echo $cr_index; ?>" 
                                               value="<?php echo isset($line->fc_amount) ? $line->fc_amount : ''; ?>" 
                                               class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(<?php echo $cr_index; ?>,'cr')" placeholder="0.00">
                                    </td>
                                    <td>
                                       <!-- Credit Input Field -->
<input type="number" step="0.01" min="0" name="cr_amount[]" id="cr_amount<?php echo $cr_index; ?>" 
       value="<?php echo number_format((float)($line->amount ?? $line->cr_amount ?? 0), 2, '.', ''); ?>" 
       class="form-control form-control-sm credit_sum" oninput="calculate_grand_total()" required>
	   </td>
                                    <td><label id="set_balancecr<?php echo $cr_index; ?>"></label></td>
                                    <td>
                                        <?php if ($cr_index === 0) { ?>
                                            <button type="button" class="btn btn-sm btn-warning text-white float-end" onclick="addCreditRow();">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-xs btn-danger" onclick="removeCreditRow(<?php echo $cr_index; ?>)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php 
                                    $cr_index++;
                                }
                            } else { 
                            ?>
                                <tr id="cr_addr0">
                                    <td>
                                        <select class="form-control form-control-sm select2" id="creditor0" name="creditor[]" onchange="get_account_balance(0,'cr')" required>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($credit_records as $row) { ?>
                                                <option value="<?php echo $row->account_id; ?>"><?php echo htmlspecialchars($row->account_name); ?></option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td class="fc_col" style="display:none;">
                                        <input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount0" class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(0,'cr')" placeholder="0.00">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" name="cr_amount[]" id="cr_amount0" class="form-control form-control-sm credit_sum" oninput="calculate_grand_total()" required>
                                    </td>
                                    <td><label id="set_balancecr0"></label></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning text-white float-end" onclick="addCreditRow();">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- =========================================================
                 TOTALS
            ========================================================== -->

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Debit Total</label>
                <div class="col-md-3">
                    <input type="text" id="debit_total" name="debit_total" class="form-control bg-light" value="0.00" readonly>
                </div>

                <label class="col-md-2 col-form-label">Credit Total</label>
                <div class="col-md-3">
                    <input type="text" id="credit_total" name="credit_total" class="form-control bg-light" value="0.00" readonly>
                </div>
            </div>

            <!-- Difference -->
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Difference</label>
                <div class="col-md-3">
                    <input type="text" id="difference" class="form-control bg-light" value="0.00" readonly>
                </div>
            </div>

            <!-- =========================================================
                 NARRATION
            ========================================================== -->

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Narration</label>
                <div class="col-md-8">
                    <textarea class="form-control" id="narration" name="narration" rows="3"><?php echo !empty($credit_note_edit['master']->narration) ? htmlspecialchars($credit_note_edit['master']->narration) : ''; ?></textarea>
                </div>
            </div>

            <!-- HIDDEN FIELDS -->
            <input type="hidden" id="vtime" name="vtime" value="<?php echo date('H:i:s'); ?>">
            <input type="hidden" id="vat_rate" name="vat_rate" value="5">

            <!-- =========================================================
                 BUTTONS
            ========================================================== -->

            <div class="ln_solid"></div>

            <div class="form-group row">
                <div class="col-md-12 text-center">
                    <button type="submit" id="saveBtn" class="btn btn-success">
                        <i class="fa fa-save"></i> Update Credit Note
                    </button>
                    <a href="<?php echo base_url('index.php/accounts/view_credit_note_list'); ?>" class="btn btn-secondary">
                        <i class="fa fa-times"></i> Cancel
                    </a>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
var debitRowIndex = <?php echo max(1, isset($dr_index) ? $dr_index : 1); ?>;
var creditRowIndex = <?php echo max(1, isset($cr_index) ? $cr_index : 1); ?>;
$(document).ready(function () {
    $('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });

    // 1. Calculate totals based on PHP-rendered amounts FIRST
    calculate_grand_total();

    // 2. Initialize currency layout without forcing empty values
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || '';
    if (code !== '' && code !== 'AED') {
        $('#ex_rate_container').show();
        $('.fc_col').show();
        $('.curr_label').text(code);
    } else {
        $('#ex_rate_container').hide();
        $('.fc_col').hide();
    }

    // 3. Load invoice details only if invoice_id is selected
    if ($('#invoice_id').val() !== '') {
        get_invoice_details();
    }

    $('#creditNoteForm').on('submit', function (e) {
        if (!check_total()) {
            e.preventDefault();
            return false;
        }

        var btn = $('#saveBtn');
        if (btn.prop('disabled')) {
            e.preventDefault();
            return false;
        }

        btn.prop('disabled', true);
        btn.html('<i class="fa fa-spinner fa-spin"></i> Updating...');
        return true;
    });
});
function on_currency_change() {
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || '';
    var rate = parseFloat(selectedOpt.data('rate')) || 1.0000;

    if (code !== '' && code !== 'AED') {
        $('#ex_rate_container').show();
        $('.fc_col').show();
        $('.curr_label').text(code);
        $('#exchange_rate').val(rate);
    } else {
        $('#ex_rate_container').hide();
        $('.fc_col').hide();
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
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';

    if (code !== 'AED') {
        $('.dr_fc_sum').each(function() {
            var id = $(this).attr('id').replace('dr_fc_amount', '');
            convert_row_amount(id, 'dr');
        });
        $('.cr_fc_sum').each(function() {
            var id = $(this).attr('id').replace('cr_fc_amount', '');
            convert_row_amount(id, 'cr');
        });
    } else {
        calculate_grand_total();
    }
}

function calculate_grand_total() {
    var debit_sum = 0;
    var credit_sum = 0;

    $('.debit_sum').each(function() {
        var val = parseFloat($(this).val()) || 0;
        debit_sum += val;
    });

    var vat_amount = 0;
    if ($('#apply_vat').is(':checked')) {
        vat_amount = (debit_sum * 0.05);
    }

    $('#vat_amount').val(vat_amount.toFixed(2));
    var grand_debit = debit_sum + vat_amount;

    $('.credit_sum').each(function() {
        var val = parseFloat($(this).val()) || 0;
        credit_sum += val;
    });

    $('#debit_total').val(grand_debit.toFixed(2));
    $('#credit_total').val(credit_sum.toFixed(2));

    var diff = Math.abs(grand_debit - credit_sum);
    $('#difference').val(diff.toFixed(2));
}

function check_total() {
    var dr = parseFloat($('#debit_total').val()) || 0;
    var cr = parseFloat($('#credit_total').val()) || 0;

    if (Math.abs(dr - cr) > 0.01) {
        alert('Debit and Credit totals must match! Current Difference: ' + Math.abs(dr - cr).toFixed(2));
        return false;
    }
    return true;
}

function addDebitRow() {
    var i = debitRowIndex;
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';
    var fc_display = (code !== 'AED') ? '' : 'style="display:none;"';

    var html = '<tr id="dr_addr' + i + '">';
    html += '<td><select class="form-control form-control-sm select2" id="debtor' + i + '" name="debtor[]" onchange="get_account_balance(' + i + ',\'dr\')" required>';
    html += '<option value="">Select</option>';
    <?php foreach ($sundry_detors_records as $s) { ?>
        html += '<option value="<?php echo $s->account_id; ?>"><?php echo addslashes($s->account_name); ?></option>';
    <?php } ?>
    html += '</select></td>';
    html += '<td class="fc_col" ' + fc_display + '><input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount' + i + '" class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(' + i + ',\'dr\')" placeholder="0.00"></td>';
    html += '<td><input type="number" step="0.01" min="0" name="dr_amount[]" id="dr_amount' + i + '" class="form-control form-control-sm debit_sum" oninput="calculate_grand_total()" required></td>';
    html += '<td><label id="set_balancedr' + i + '"></label></td>';
    html += '<td><button type="button" class="btn btn-xs btn-danger" onclick="removeDebitRow(' + i + ')"><i class="fa fa-trash"></i></button></td>';
    html += '</tr>';

    $('#dr_body').append(html);
    $('#debtor' + i).select2({ width: '100%' });
    debitRowIndex++;
    calculate_grand_total();
}

function removeDebitRow(index) {
    if ($('#dr_body tr').length <= 1) {
        alert('At least one debit account is required.');
        return;
    }
    $('#dr_addr' + index).remove();
    calculate_grand_total();
}

function addCreditRow() {
    var i = creditRowIndex;
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';
    var fc_display = (code !== 'AED') ? '' : 'style="display:none;"';

    var html = '<tr id="cr_addr' + i + '">';
    html += '<td><select class="form-control form-control-sm select2" id="creditor' + i + '" name="creditor[]" onchange="get_account_balance(' + i + ',\'cr\')" required>';
    html += '<option value="">Select Customer</option>';
    <?php foreach ($credit_records as $s) { ?>
        html += '<option value="<?php echo $s->account_id; ?>"><?php echo addslashes($s->account_name); ?></option>';
    <?php } ?>
    html += '</select></td>';
    html += '<td class="fc_col" ' + fc_display + '><input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount' + i + '" class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(' + i + ',\'cr\')" placeholder="0.00"></td>';
    html += '<td><input type="number" step="0.01" min="0" name="cr_amount[]" id="cr_amount' + i + '" class="form-control form-control-sm credit_sum" oninput="calculate_grand_total()" required></td>';
    html += '<td><label id="set_balancecr' + i + '"></label></td>';
    html += '<td><button type="button" class="btn btn-xs btn-danger" onclick="removeCreditRow(' + i + ')"><i class="fa fa-trash"></i></button></td>';
    html += '</tr>';

    $('#cr_body').append(html);
    $('#creditor' + i).select2({ width: '100%' });
    creditRowIndex++;
    calculate_grand_total();
}

function removeCreditRow(index) {
    if ($('#cr_body tr').length <= 1) {
        alert('At least one credit account is required.');
        return;
    }
    $('#cr_addr' + index).remove();
    calculate_grand_total();
}


/* =========================================================
   INVOICE DETAILS
========================================================= */

function get_invoice_details()
{
    var invoice_id = $('#invoice_id').val();
    if (!invoice_id) {
        $('#return_items_wrapper').addClass('d-none');
        $('#return_items').html('');
        return;
    }
    $('#return_items_wrapper')
        .removeClass('d-none');

    $.ajax({

        url: "<?php echo base_url('index.php/Accounts/get_invoice_return_items'); ?>",

        type: "POST",

        data: {
            invoice_id: invoice_id
        },

        beforeSend: function () {

            $('#return_items').html(
                '<tr>' +
                '<td colspan="8" class="text-center">' +
                '<i class="fa fa-spinner fa-spin"></i> Loading...' +
                '</td>' +
                '</tr>'
            );

        },

        success: function (response) {

            $('#return_items').html(response);

        },

        error: function (xhr) {

            console.log(xhr.responseText);

            $('#return_items').html(
                '<tr>' +
                '<td colspan="8" class="text-danger">' +
                'Unable to load invoice items.' +
                '</td>' +
                '</tr>'
            );

        }

    });
}

/* =========================================================
   ACCOUNT BALANCE
========================================================= */

function get_account_balance(index, type)
{
    var field;

    if (type === 'dr') {

        field = '#debtor' + index;

    } else {

        field = '#creditor' + index;
    }

    var account_id = $(field).val();

    if (!account_id) {

        $('#set_balance' + type + index).html('');

        return;
    }

    $.ajax({

        url: "<?php echo site_url('Accounts/get_account_balance'); ?>",

        type: "POST",

        data: {
            account_id: account_id,
            today: "<?php echo date('Y-m-d'); ?>"
        },

        success: function (response) {

            $('#set_balance' + type + index)
                .html('Balance: ' + response);

        }

    });
}

function validate_return_qty(input)
{
    var qty = parseFloat($(input).val()) || 0;

    var max = parseFloat($(input).attr('max')) || 0;

    /*
     * Cannot be negative
     */
    if (qty < 0) {
        qty = 0;
    }

    /*
     * Cannot exceed available quantity
     */
    if (qty > max) {

        alert(
            'Return quantity cannot exceed available quantity.\n\n' +
            'Available: ' + max.toFixed(2)
        );

        qty = max;
    }

    $(input).val(qty.toFixed(2));

    /*
     * Automatically check product when quantity > 0
     */
    var productId =
        $(input).data('product-id');

    var checkbox =
        $('input[name="return_product[]"][value="' + productId + '"]');

    if (qty > 0) {

        checkbox.prop('checked', true);

    } else {

        checkbox.prop('checked', false);
    }

    update_return_total();
}

/* =========================================================
   RETURN TOTAL
========================================================= */

function update_return_total()
{
    var total = 0;
    var hasCheckedItem = false;

    $('#return_items tr').each(function () {
        var row = $(this);
        var checkbox = row.find('.return-product');

        if (!checkbox.is(':checked')) {
            row.find('.return-line-total').val('0.00');
            return;
        }

        hasCheckedItem = true;
        var productId = checkbox.val();
        var qty = parseFloat(row.find('.return-qty').val()) || 0;
        var available = parseFloat(row.find('.return-qty').attr('max')) || 0;
        var price = parseFloat(row.find('input[name="return_price[' + productId + ']"]').val()) || 0;

        if (qty > available) {
            qty = available;
            row.find('.return-qty').val(qty.toFixed(2));
        }

        var lineTotal = qty * price;
        row.find('.return-line-total').val(lineTotal.toFixed(2));
        total += lineTotal;
    });

    // Only update amounts if items were actually selected/checked in the items table
    if (hasCheckedItem) {
        var selectedOpt = $('#currency_id option:selected');
        var code = selectedOpt.data('code') || 'AED';

        if (code !== 'AED') {
            $('#dr_fc_amount0').val(total.toFixed(2));
            convert_row_amount(0, 'dr');
        } else {
            $('#dr_amount0').val(total.toFixed(2));
        }

        setCustomerCreditAmount();
    } else {
        calculate_grand_total();
    }
}

function setCustomerCreditAmount()
{
    var debitBase = 0;

    $('.debit_sum').each(function () {
        debitBase += parseFloat($(this).val()) || 0;
    });

    debitBase = Math.round(debitBase * 100) / 100;

    var vatAmount = 0;

    if ($('#apply_vat').is(':checked')) {
        vatAmount = Math.round(
            debitBase * 0.05 * 100
        ) / 100;
    }

    var total = Math.round(
        (debitBase + vatAmount) * 100
    ) / 100;

    var rate = parseFloat($('#exchange_rate').val()) || 1;
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';

    if (code !== 'AED') {
        var fcTotal = total / rate;
        $('#cr_fc_amount0').val(fcTotal.toFixed(2));
        convert_row_amount(0, 'cr');
    } else {
        $('#cr_amount0').val(total.toFixed(2));
    }

    calculate_grand_total();
}

</script>