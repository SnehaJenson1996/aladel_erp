<div class="x_panel">
    <div class="x_content">

        <form class="form-horizontal form-label-left"
              action="<?php echo base_url('index.php/accounts/add_credit_note'); ?>"
              id="creditNoteForm"
              method="post"
              name="creditNoteForm">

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
                               value="<?php echo date('d-m-Y'); ?>"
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

                            <option value="<?php echo $b->branch_id; ?>">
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
                                    <?php
                                    if (
                                        strtoupper($curr->currency_abbr) == 'AED'
                                        ||
                                        $curr->conversion_rate == 1
                                    ) {
                                        echo 'selected';
                                    }
                                    ?>>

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

                            <option value="<?php echo $cc->cost_center_id; ?>">
                                <?php echo htmlspecialchars($cc->cost_center_name); ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>

            </div>

            <!-- Exchange Rate Field (Hidden by default for Base Currency/AED) -->
            <div class="form-group row" id="ex_rate_container" style="display:none;">
                <label class="col-md-1 col-sm-2 col-form-label">
                    Rate (<span class="curr_label">FC</span> to AED)
                </label>
                <div class="col-md-2 col-sm-4">
                    <input type="number" step="0.000001" class="form-control form-control-sm" id="exchange_rate" name="exchange_rate" value="1.0000" onkeyup="recalculate_all_base_amounts();" onchange="recalculate_all_base_amounts();">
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

                    <option value="<?php echo $row->invoice_id; ?>">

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

            <div class="form-group row d-none"
                 id="return_items_wrapper">

                <div class="col-md-1"></div>

                <div class="col-md-10">

                    <label style="
                        font-weight:bold;
                        margin-bottom:10px;
                        display:block;
                        color:#464a4c;
                    ">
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
                        <small class="text-muted">
                            Sales Return / VAT
                        </small>
                    </h4>

                    <table class="table table-bordered table-hover"
                           id="dr_table">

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

                            <tr id="dr_addr0">

                                <td>

                                    <select class="form-control form-control-sm select2"
                                            id="debtor0"
                                            name="debtor[]"
                                            onchange="get_account_balance(0,'dr')"
                                            required>

                                        <option value="">
                                            Select
                                        </option>

                                        <?php foreach ($sundry_detors_records as $row) { ?>

                                            <option value="<?php echo $row->account_id; ?>">

                                                <?php echo htmlspecialchars($row->account_name); ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                    <a href="javascript:void(0);"
                                       onclick="openCreateAccountModal(0,'dr')"
                                       style="font-size:12px;color:#337ab7;">

                                        Create New Account +

                                    </a>

                                </td>

                                <td class="fc_col" style="display:none;">
                                    <input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount0" class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(0,'dr')" placeholder="0.00">
                                </td>

                                <td>

                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="dr_amount[]"
                                           id="dr_amount0"
                                           class="form-control form-control-sm debit_sum"
                                           oninput="calculate_grand_total()"
                                           required>

                                </td>

                                <td>

                                    <label id="set_balancedr0"></label>

                                </td>

                                <td>

                                    <button type="button"
                                            class="btn btn-sm btn-warning text-white float-end"
                                            onclick="addDebitRow();">

                                        <i class="fa fa-plus"></i>

                                    </button>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- =========================================================
                 VAT
            ========================================================== -->

            <div class="form-group row">

                <div class="col-md-1"></div>

                <label class="col-md-2 col-form-label">

                    VAT (5%)

                </label>

                <div class="col-md-1">

                    <input type="checkbox"
                           id="apply_vat"
                           name="apply_vat"
                           value="1"
                           onchange="calculate_grand_total();">

                </div>

                <label class="col-md-2 col-form-label">

                    VAT Amount

                </label>

                <div class="col-md-3">

                    <input type="text"
                           id="vat_amount"
                           name="vat_amount"
                           class="form-control bg-light"
                           value="0.00"
                           readonly>

                </div>

            </div>


            <!-- =========================================================
                 CREDIT ACCOUNTS
            ========================================================== -->

            <div class="form-group row">

                <div class="col-md-12">

                    <h4>
                        Credit Accounts (Cr)
                    </h4>

                    <table class="table table-bordered table-hover"
                           id="cr_table">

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

                            <tr id="cr_addr0">

                                <td>

                                    <select class="form-control form-control-sm select2"
                                            id="creditor0"
                                            name="creditor[]"
                                            onchange="get_account_balance(0,'cr')"
                                            required>

                                        <option value="">
                                            Select Customer
                                        </option>

                                        <?php foreach ($credit_records as $row) { ?>

                                            <option value="<?php echo $row->account_id; ?>">

                                                <?php echo htmlspecialchars($row->account_name); ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                    <a href="javascript:void(0);"
                                       onclick="openCreateAccountModal(0,'cr')"
                                       style="font-size:12px;color:#337ab7;">

                                        Create New Account +

                                    </a>

                                </td>

                                <td class="fc_col" style="display:none;">
                                    <input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount0" class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(0,'cr')" placeholder="0.00">
                                </td>

                                <td>

                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="cr_amount[]"
                                           id="cr_amount0"
                                           class="form-control form-control-sm credit_sum"
                                           oninput="calculate_grand_total()"
                                           required>

                                </td>

                                <td>

                                    <label id="set_balancecr0"></label>

                                </td>

                                <td>

                                    <button type="button"
                                            class="btn btn-sm btn-warning text-white float-end"
                                            onclick="addCreditRow();">

                                        <i class="fa fa-plus"></i>

                                    </button>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- =========================================================
                 TOTALS
            ========================================================== -->

            <div class="form-group row">

                <label class="col-md-2 col-form-label">
                    Debit Total
                </label>

                <div class="col-md-3">

                    <input type="text"
                           id="debit_total"
                           name="debit_total"
                           class="form-control bg-light"
                           value="0.00"
                           readonly>

                </div>


                <label class="col-md-2 col-form-label">
                    Credit Total
                </label>

                <div class="col-md-3">

                    <input type="text"
                           id="credit_total"
                           name="credit_total"
                           class="form-control bg-light"
                           value="0.00"
                           readonly>

                </div>

            </div>


            <!-- Difference -->
            <div class="form-group row">

                <label class="col-md-2 col-form-label">
                    Difference
                </label>

                <div class="col-md-3">

                    <input type="text"
                           id="difference"
                           class="form-control bg-light"
                           value="0.00"
                           readonly>

                </div>

            </div>


            <!-- =========================================================
                 NARRATION
            ========================================================== -->

            <div class="form-group row">

                <label class="col-md-2 col-form-label">
                    Narration
                </label>

                <div class="col-md-8">

                    <textarea class="form-control"
                              id="narration"
                              name="narration"
                              rows="3"></textarea>

                </div>

            </div>


            <!-- =========================================================
                 HIDDEN
            ========================================================== -->

            <input type="hidden"
                   id="vtime"
                   name="vtime"
                   value="<?php echo date('H:i:s'); ?>">

            <input type="hidden"
                   id="vat_rate"
                   name="vat_rate"
                   value="5">

            <input type="hidden"
                   id="base_currency_rate"
                   name="base_currency_rate"
                   value="1">


            <!-- =========================================================
                 BUTTONS
            ========================================================== -->

            <div class="ln_solid"></div>

            <div class="form-group row">

                <div class="col-md-12 text-center">

                    <button type="submit"
                            id="saveBtn"
                            class="btn btn-success">

                        <i class="fa fa-save"></i>
                        Save Credit Note

                    </button>

                    <button type="reset"
                            class="btn btn-secondary">

                        <i class="fa fa-refresh"></i>
                        Reset

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- =============================================================
     CREATE ACCOUNT MODAL
============================================================= -->
<div class="modal fade" id="createAccountModal" tabindex="-1" role="dialog" aria-labelledby="createAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="createAccountModalLabel">Create New Account</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            
            <form id="createAccountForm">
                <input type="hidden" id="create_account_row" name="create_account_row">
                <input type="hidden" id="create_account_type" name="create_account_type">

                <div class="modal-body">
                    <!-- Branch -->
                    <div class="form-group row">
                        <label class="control-label col-md-3">Branch <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <select name="branch_id" id="new_branch_id" class="form-control select2-modal" required>
                                <option value="">Select Branch</option>
                                <?php foreach ($branch_list as $br) { ?>
                                    <option value="<?php echo $br->branch_id; ?>"><?php echo htmlspecialchars($br->branch_name); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <!-- Account Type -->
                    <div class="form-group row">
                        <label class="control-label col-md-3">Account Type <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <select class="form-control select2-modal" id="new_account_type" name="account_type" onchange="show_new_account_list(this.value);" required>
                                <option value="">Please select account type</option>
                                <option value="CUS">Customer / Sundry Debtors</option>
                                <option value="SUPP">Vendor / Supplier / Sundry Creditors</option>
                                <option value="OTHER">Others</option>
                            </select>
                        </div>
                    </div>

                    <!-- Other Account -->
                    <div class="form-group row" id="new_show_other" style="display:none;">
                        <label class="control-label col-md-3">Account Name <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <input type="text" id="new_ac_name" name="ac_name" class="form-control" placeholder="Account Name">
                        </div>
                    </div>

                    <!-- Customer Selection -->
                    <div class="form-group row" id="new_show_customer" style="display:none;">
                        <label class="control-label col-md-3">Select Customer <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <select name="CUS" id="new_customer" class="form-control select2-modal">
                                <option value="">Select Customer</option>
                                <?php if(!empty($customer_records)): foreach ($customer_records as $row) { ?>
                                    <option value="<?php echo htmlspecialchars($row->occu_name . ',' . $row->occupier_id); ?>">
                                        <?php echo htmlspecialchars($row->occu_name); ?>
                                    </option>
                                <?php } endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Supplier Selection -->
                    <div class="form-group row" id="new_show_supplier" style="display:none;">
                        <label class="control-label col-md-3">Select Vendor / Supplier <span class="text-danger">*</span></label>
                        <div class="col-md-7">
                            <select name="SUPP" id="new_supplier" class="form-control select2-modal">
                                <option value="">Select Supplier</option>
                                <?php if(!empty($supplier_records)): foreach ($supplier_records as $row) { ?>
                                    <option value="<?php echo $row->supplier_id; ?>">
                                        <?php echo htmlspecialchars($row->supplier_name); ?>
                                    </option>
                                <?php } endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Account Group -->
                    <div class="form-group row">
                        <label class="control-label col-md-3">Account Group</label>
                        <div class="col-md-7">
                            <select name="ac_group" id="new_ac_group" class="form-control  select2 select2-modal">
                                <option value="">Select Account Group</option>
                                <?php if(!empty($account_records)): foreach ($account_records as $row) { ?>
                                    <option value="<?php echo $row->group_no; ?>">
                                        <?php echo htmlspecialchars($row->group_name); ?>
                                    </option>
                                <?php } endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Opening Balance -->
                    <div class="form-group row">
                        <label class="control-label col-md-3">Opening Balance</label>
                        <div class="col-md-7">
                            <input type="number" step="0.01" min="0" id="new_opening_bal" name="opening_bal" class="form-control" value="0">
                        </div>
                    </div>

                    <!-- Opening Balance Type -->
                    <div class="form-group row">
                        <label class="control-label col-md-3">Opening Balance Type</label>
                        <div class="col-md-7">
                            <select id="new_dr_cr_type" name="dr_cr_type" class="form-control select2-modal">
                                <option value="">Select Dr/Cr Type</option>
                                <option value="Dr">Dr</option>
                                <option value="Cr">Cr</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" id="createAccountBtn" class="btn btn-success">
                        <i class="fa fa-save"></i> Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

var debitRowIndex = 1;
var creditRowIndex = 1;

/* =========================================================
   DOCUMENT READY
========================================================= */

$(document).ready(function () {

    $('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });

    // Initialize currency fields on load
    on_currency_change();

    /*
     * Submit validation
     */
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

        btn.html(
            '<i class="fa fa-spinner fa-spin"></i> Processing...'
        );

        return true;
    });

    $('#createAccountForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: "<?php echo site_url('Accounts/add_ledger_account'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (res) {
                if (res.status === 'success') {
                    var rowIndex = $('#create_account_row').val();
                    var accountType = $('#create_account_type').val();
                    var selectId = (accountType === 'dr') ? '#debtor' + rowIndex : '#creditor' + rowIndex;

                    var newOption = new Option(res.account_name, res.account_id, true, true);
                    $(selectId).append(newOption).trigger('change');

                    $('#createAccountModal').modal('hide');
                } else {
                    alert(res.message || 'Failed to create account.');
                }
            },
            error: function () {
                alert('Server error while saving account.');
            }
        });
    });

});

/* =========================================================
   MULTI-CURRENCY CORE LOGIC
========================================================= */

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

/* =========================================================
   ADD DEBIT ROW
========================================================= */

function addDebitRow()
{
    var i = debitRowIndex;
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';
    var fc_display = (code !== 'AED') ? '' : 'style="display:none;"';

    var html = '';

    html += '<tr id="dr_addr' + i + '">';

    html += '<td>';

    html += '<select class="form-control form-control-sm select2" ' +
            'id="debtor' + i + '" ' +
            'name="debtor[]" ' +
            'onchange="get_account_balance(' + i + ',\'dr\')" ' +
            'required>';

    html += '<option value="">Select</option>';

    <?php foreach ($sundry_detors_records as $s) { ?>

        html += '<option value="<?php echo $s->account_id; ?>">';

        html += '<?php echo addslashes($s->account_name); ?>';

        html += '</option>';

    <?php } ?>

    html += '</select>';

    html += '<a href="javascript:void(0);" ' +
            'onclick="openCreateAccountModal(' + i + ',\'dr\')" ' +
            'style="font-size:12px;color:#337ab7;">' +
            'Create New Account +' +
            '</a>';

    html += '</td>';

    /* FC Amount Column */
    html += '<td class="fc_col" ' + fc_display + '>';
    html += '<input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount' + i + '" class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(' + i + ',\'dr\')" placeholder="0.00">';
    html += '</td>';

    html += '<td>';

    html += '<input type="number" ' +
            'step="0.01" ' +
            'min="0" ' +
            'name="dr_amount[]" ' +
            'id="dr_amount' + i + '" ' +
            'class="form-control form-control-sm debit_sum" ' +
            'oninput="calculate_grand_total()" ' +
            'required>';

    html += '</td>';

    html += '<td>';

    html += '<label id="set_balancedr' + i + '"></label>';

    html += '</td>';

    html += '<td>';

    html += '<button type="button" ' +
            'class="btn btn-xs btn-danger" ' +
            'onclick="removeDebitRow(' + i + ')">' +
            '<i class="fa fa-trash"></i>' +
            '</button>';

    html += '</td>';

    html += '</tr>';

    $('#dr_body').append(html);

    $('#debtor' + i).select2({
        width: '100%'
    });

    debitRowIndex++;

    calculate_grand_total();
}

/* =========================================================
   REMOVE DEBIT ROW
========================================================= */

function removeDebitRow(index)
{
    if ($('#dr_body tr').length <= 1) {

        alert('At least one debit account is required.');

        return;
    }

    $('#dr_addr' + index).remove();

    calculate_grand_total();
}

/* =========================================================
   ADD CREDIT ROW
========================================================= */

function addCreditRow()
{
    var i = creditRowIndex;
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';
    var fc_display = (code !== 'AED') ? '' : 'style="display:none;"';

    var html = '';

    html += '<tr id="cr_addr' + i + '">';

    html += '<td>';

    html += '<select class="form-control form-control-sm select2" ' +
            'id="creditor' + i + '" ' +
            'name="creditor[]" ' +
            'onchange="get_account_balance(' + i + ',\'cr\')" ' +
            'required>';

    html += '<option value="">Select Customer</option>';

    <?php foreach ($credit_records as $s) { ?>

        html += '<option value="<?php echo $s->account_id; ?>">';

        html += '<?php echo addslashes($s->account_name); ?>';

        html += '</option>';

    <?php } ?>

    html += '</select>';

    html += '<a href="javascript:void(0);" ' +
            'onclick="openCreateAccountModal(' + i + ',\'cr\')" ' +
            'style="font-size:12px;color:#337ab7;">' +
            'Create New Account +' +
            '</a>';

    html += '</td>';

    /* FC Amount Column */
    html += '<td class="fc_col" ' + fc_display + '>';
    html += '<input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount' + i + '" class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(' + i + ',\'cr\')" placeholder="0.00">';
    html += '</td>';

    html += '<td>';

    html += '<input type="number" ' +
            'step="0.01" ' +
            'min="0" ' +
            'name="cr_amount[]" ' +
            'id="cr_amount' + i + '" ' +
            'class="form-control form-control-sm credit_sum" ' +
            'oninput="calculate_grand_total()" ' +
            'required>';

    html += '</td>';

    html += '<td>';

    html += '<label id="set_balancecr' + i + '"></label>';

    html += '</td>';

    html += '<td>';

    html += '<button type="button" ' +
            'class="btn btn-xs btn-danger" ' +
            'onclick="removeCreditRow(' + i + ')">' +
            '<i class="fa fa-trash"></i>' +
            '</button>';

    html += '</td>';

    html += '</tr>';

    $('#cr_body').append(html);

    $('#creditor' + i).select2({
        width: '100%'
    });

    creditRowIndex++;

    calculate_grand_total();
}

/* =========================================================
   REMOVE CREDIT ROW
========================================================= */

function removeCreditRow(index)
{
    if ($('#cr_body tr').length <= 1) {

        alert('At least one credit account is required.');

        return;
    }

    $('#cr_addr' + index).remove();

    calculate_grand_total();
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

/* =========================================================
   CALCULATE TOTALS
========================================================= */

function calculate_grand_total()
{
    var debitBase = 0;

    $('.debit_sum').each(function () {
        debitBase += parseFloat($(this).val()) || 0;
    });

    debitBase = Math.round(debitBase * 100) / 100;

    var vatAmount = 0;

    if ($('#apply_vat').is(':checked')) {
        vatAmount = Math.round(debitBase * 0.05 * 100) / 100;
    }

    var grandTotal = Math.round(
        (debitBase + vatAmount) * 100
    ) / 100;

    var creditTotal = 0;

    $('.credit_sum').each(function () {
        creditTotal += parseFloat($(this).val()) || 0;
    });

    creditTotal = Math.round(creditTotal * 100) / 100;

    $('#vat_amount').val(vatAmount.toFixed(2));
    $('#debit_total').val(grandTotal.toFixed(2));
    $('#credit_total').val(creditTotal.toFixed(2));

    $('#difference').val(
        (grandTotal - creditTotal).toFixed(2)
    );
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

/* =========================================================
   TOTAL VALIDATION
========================================================= */

function check_total()
{
    calculate_grand_total();
    var dr = parseFloat($('#debit_total').val()) || 0;
    var cr = parseFloat($('#credit_total').val()) || 0;
    var difference = Math.abs(dr - cr);
    if (dr <= 0) {
        alert('Debit amount must be greater than zero.');
        return false;
    }
    if (cr <= 0) {
        alert('Credit amount must be greater than zero.');
        return false;
    }
    if (difference > 0.01) {
        alert(
            'Debit and Credit totals do not match.\n\n' +
            'Debit: ' + dr.toFixed(2) + '\n' +
            'Credit: ' + cr.toFixed(2)
        );

        return false;
    }

    return true;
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

    $('#return_items tr').each(function () {

        var row = $(this);

        var checkbox =
            row.find('.return-product');

        if (!checkbox.is(':checked')) {

            row.find('.return-line-total')
               .val('0.00');

            return;
        }

        var productId =
            checkbox.val();

        var qty =
            parseFloat(
                row.find('.return-qty').val()
            ) || 0;

        var available =
            parseFloat(
                row.find('.return-qty').attr('max')
            ) || 0;

        var price =
            parseFloat(
                row.find('input[name="return_price[' + productId + ']"]')
            .val()
            ) || 0;

        /*
         * Final browser-side protection
         */
        if (qty > available) {

            qty = available;

            row.find('.return-qty')
               .val(qty.toFixed(2));
        }

        var lineTotal =
            qty * price;

        row.find('.return-line-total')
           .val(lineTotal.toFixed(2));

        total += lineTotal;

    });

    /*
     * Put return value into Sales Return account (FC or Local)
     */
    var selectedOpt = $('#currency_id option:selected');
    var code = selectedOpt.data('code') || 'AED';

    if (code !== 'AED') {
        $('#dr_fc_amount0').val(total.toFixed(2));
        convert_row_amount(0, 'dr');
    } else {
        $('#dr_amount0').val(total.toFixed(2));
    }

    /*
     * Customer credit = return amount + VAT
     */
    setCustomerCreditAmount();
}

/* =========================================================
   CREATE ACCOUNT MODAL LOGIC
========================================================= */

function openCreateAccountModal(row, type)
{
    $('#create_account_row').val(row);
    $('#create_account_type').val(type);

    if ($('#createAccountForm').length) {
        $('#createAccountForm')[0].reset();
    }

    $('#new_show_customer, #new_show_supplier, #new_show_other').hide();

    // Auto-select active branch from main form
    var currentBranch = $('#branch_id').val();
    if (currentBranch) {
        $('#new_branch_id').val(currentBranch).trigger('change');
    }

    $('#createAccountModal').modal('show');
}

/* =========================================================
   ACCOUNT TYPE
========================================================= */

function show_new_account_list(value)
{
    $('#new_show_customer').hide();

    $('#new_show_supplier').hide();

    $('#new_show_other').hide();

    $('#new_customer')
        .prop('required', false);

    $('#new_supplier')
        .prop('required', false);

    $('#new_ac_name')
        .prop('required', false);

    if (value === 'CUS') {

        $('#new_show_customer').show();

        $('#new_customer')
            .prop('required', true);

    } else if (value === 'SUPP') {

        $('#new_show_supplier').show();

        $('#new_supplier')
            .prop('required', true);

    } else if (value === 'OTHER') {

        $('#new_show_other').show();

        $('#new_ac_name')
            .prop('required', true);
    }
}
function openCreateAccountModal(row, type) {
    $('#create_account_row').val(row);
    $('#create_account_type').val(type);
    $('#createAccountModal').modal('show');
}
</script>
