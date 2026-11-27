<div class="x_panel">
<div class="x_content">

    <form class="form-horizontal form-label-left"
          action="<?php echo base_url('index.php/accounts/add_debit_note_details'); ?>"
          id="receipt"
          method="post"
          name="receipt">

        <!-- =====================================================
             DATE / BRANCH / CURRENCY / COST CENTER
        ====================================================== -->

        <div class="form-group row">

            <!-- Date -->
            <label class="col-md-1 col-form-label">
                Date <span class="text-danger">*</span>
            </label>

            <div class="col-md-2">
                <input type="text"
                       class="form-control form-control-sm datepicker1"
                       id="v_date"
                       name="v_date"
                       value="<?php echo date('d-m-Y'); ?>"
                       required>
            </div>


            <!-- Branch -->
            <label class="col-md-1 col-form-label">
                Branch <span class="text-danger">*</span>
            </label>

            <div class="col-md-2">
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
            <label class="col-md-1 col-form-label">
                Currency <span class="text-danger">*</span>
            </label>

            <div class="col-md-2">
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
            <label class="col-md-1 col-form-label">
                Cost Center
            </label>

            <div class="col-md-2">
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
            <label class="col-md-1 col-form-label">
                Rate (<span class="curr_label">FC</span> to AED)
            </label>
            <div class="col-md-2">
                <input type="number" step="0.000001" class="form-control form-control-sm" id="exchange_rate" name="exchange_rate" value="1.0000" onkeyup="recalculate_all_base_amounts();" onchange="recalculate_all_base_amounts();">
            </div>
        </div>


        <!-- =====================================================
             GRN
        ====================================================== -->

        <div class="form-group row">

            <label class="col-md-1 col-form-label">
                GRN <span class="text-danger">*</span>
            </label>

            <div class="col-md-5">

                <select id="grn_id"
                        name="grn_id"
                        class="form-control select2"
                        >

                    <option value="">Select GRN</option>

                    <?php foreach ($grn_list as $grn) { ?>

                       <option value="<?php echo $grn->return_id; ?>">
    <?php echo htmlspecialchars($grn->return_code . ' - ' . $grn->supplier_name); ?>
</option>

                    <?php } ?>

                </select>

            </div>

        </div>


        <!-- =====================================================
             GRN RETURN ITEMS
        ====================================================== -->

        <div class="form-group row d-none"
             id="return_items_wrapper">

            <div class="col-md-12">

                <h4>GRN Return Items</h4>

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>Select</th>
                            <th>Product</th>
                            <th>GRN Qty</th>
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


        <!-- =====================================================
             DEBIT ACCOUNTS
        ====================================================== -->

        <div class="form-group row">

            <div class="col-md-12">

                <h4>
                    Debit Accounts (Dr)
                </h4>

                <table class="table table-bordered table-hover"
                       id="dr_table">

                    <thead class="thead-light">

                        <tr>
                            <th>Debit Account</th>
                            <th width="18%" class="fc_col" style="display:none;">Amount (<span class="curr_label">FC</span>)</th>
                            <th width="18%">Amount (AED)</th>
                            <th width="10%">Balance</th>
                            <th width="70">Action</th>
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

                                    <option value="">Select</option>

                                    <?php foreach ($sundry_detors_records as $row) { ?>

                                        <option value="<?php echo $row->account_id; ?>">
                                            <?php echo htmlspecialchars($row->account_name); ?>
                                        </option>

                                    <?php } ?>

                                </select>

                                <a href="javascript:void(0);"
                                   onclick="openCreateAccountModal(0, 'dr')"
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

                                <!-- Add/remove button -->

                                <button type="button"
                                        class="btn btn-sm btn-warning text-white float-end"
                                        id="dr_add_row">

                                    <i class="fa fa-plus"></i>

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- =====================================================
             CREDIT ACCOUNTS
        ====================================================== -->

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
                            <th width="70">Action</th>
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

                                    <option value="">Select</option>

                                    <?php foreach ($credit_records as $row) { ?>

                                        <option value="<?php echo $row->account_id; ?>">
                                            <?php echo htmlspecialchars($row->account_name); ?>
                                        </option>

                                    <?php } ?>

                                </select>

                                <a href="javascript:void(0);"
                                   onclick="openCreateAccountModal(0, 'cr')"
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
                                        id="cr_add_row">

                                    <i class="fa fa-plus"></i>

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- =====================================================
             TOTALS
        ====================================================== -->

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


        <!-- =====================================================
             NARRATION
        ====================================================== -->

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


        <!-- =====================================================
             ACTIONS
        ====================================================== -->

        <div class="ln_solid"></div>

        <div class="form-group row">

            <div class="col-md-12 text-center">

                <input type="hidden"
                       id="vtime"
                       name="vtime"
                       value="<?php echo date('H:i:s'); ?>">

                <input type="hidden"
                       id="invoiceID"
                       name="invoiceID">

                <input type="hidden"
                       id="check_dr_id"
                       name="check_dr_id"
                       value="">

                <input type="hidden"
                       id="base_currency_rate"
                       name="base_currency_rate"
                       value="1">


                <button type="submit"
                        id="saveBtn"
                        class="btn btn-success">

                    <i class="fa fa-save"></i>
                    Save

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

<div class="modal fade"
     id="createAccountModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="createAccountModalLabel"
     aria-hidden="true">

 
<div class="modal-dialog modal-lg"
     role="document">

    <div class="modal-content">


        <div class="modal-header">

            <button type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close">

                <span>&times;</span>

            </button>

            <h4 class="modal-title"
                id="createAccountModalLabel">

              

            </h4>

        </div>


        <form id="createAccountForm">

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

                        Branch
                        <span class="required">*</span>

                    </label>

                    <div class="col-md-7">

                        <select name="branch_id"
                                id="new_branch_id"
                                class="form-control select2-modal"
                                required>

                            <option value="">
                                Select Branch
                            </option>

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

                        Account Type
                        <span class="required">*</span>

                    </label>

                    <div class="col-md-7">

                        <select class="form-control select2-modal"
                                id="new_account_type"
                                name="account_type"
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

                        Account Name
                        <span class="required">*</span>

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

                        Select Customer
                        <span class="required">*</span>

                    </label>

                    <div class="col-md-7">

                        <select name="CUS"
                                id="new_customer"
                                class="form-control select2-modal">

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

                        Select Vendor / Supplier
                        <span class="required">*</span>

                    </label>

                    <div class="col-md-7">

                        <select name="SUPP"
                                id="new_supplier"
                                class="form-control select2-modal">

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
                                class="form-control select2-modal  select2">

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
                                class="form-control select2-modal">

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

<!-- =============================================================
     CORRECTED JAVASCRIPT
============================================================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Row Counters
var dr_count = 1;
var cr_count = 1;

$(document).ready(function () {

    // ---------------------------------------------------------
    // 1. INITIALIZE SELECT2 ON PAGE LOAD
    // ---------------------------------------------------------
    initSelect2($('.select2'));


  $('#grn_id').on('select2:select change', function () {
    var grn_id = $(this).val();
    
    if (!grn_id) {
        $('#return_items_wrapper').addClass('d-none');
        $('#return_items').html('');
        return;
    }

    $.ajax({
        url: "<?php echo site_url('accounts/get_grn_return_items'); ?>",
        type: "POST",
        data: { grn_id: grn_id },
        dataType: "html", // <-- CHANGED FROM 'json' TO 'html'
        success: function (data) {
            if (data && data.trim() !== '') {
                $('#return_items').html(data);
                $('#return_items_wrapper').removeClass('d-none');
            } else {
                $('#return_items').html('<tr><td colspan="8" class="text-center">No items found for this GRN.</td></tr>');
                $('#return_items_wrapper').removeClass('d-none');
            }
        },
        error: function () {
            alert('Failed to fetch GRN details.');
        }
    });
});


    // ---------------------------------------------------------
    // 3. ADD DEBIT ROW
    // ---------------------------------------------------------
    $('#dr_add_row').on('click', function (e) {
        e.preventDefault();

        var isFcVisible = $('#currency_id option:selected').data('code') !== 'AED';
        var fcStyle = isFcVisible ? '' : 'style="display:none;"';

        var row_html = 
            '<tr id="dr_addr' + dr_count + '">' +
                '<td>' +
                    '<select class="form-control form-control-sm select2" id="debtor' + dr_count + '" name="debtor[]" onchange="get_account_balance(' + dr_count + ', \'dr\')" required>' +
                        '<option value="">Select</option>' +
                        '<?php foreach ($sundry_detors_records as $row) { ?>' +
                            '<option value="<?php echo $row->account_id; ?>"><?php echo htmlspecialchars($row->account_name, ENT_QUOTES); ?></option>' +
                        '<?php } ?>' +
                    '</select>' +
                    '<a href="javascript:void(0);" onclick="openCreateAccountModal(' + dr_count + ', \'dr\')" style="font-size:12px;color:#337ab7;">Create New Account +</a>' +
                '</td>' +
                '<td class="fc_col" ' + fcStyle + '>' +
                    '<input type="number" step="0.01" min="0" name="dr_fc_amount[]" id="dr_fc_amount' + dr_count + '" class="form-control form-control-sm dr_fc_sum" onkeyup="convert_row_amount(' + dr_count + ', \'dr\')" placeholder="0.00">' +
                '</td>' +
                '<td>' +
                    '<input type="number" step="0.01" min="0" name="dr_amount[]" id="dr_amount' + dr_count + '" class="form-control form-control-sm debit_sum" oninput="calculate_grand_total()" required>' +
                '</td>' +
                '<td><label id="set_balancedr' + dr_count + '"></label></td>' +
                '<td>' +
                    '<button type="button" class="btn btn-sm btn-danger float-end" onclick="remove_dr_row(' + dr_count + ')">' +
                        '<i class="fa fa-trash"></i>' +
                    '</button>' +
                '</td>' +
            '</tr>';

        $('#dr_body').append(row_html);
        initSelect2($('#dr_addr' + dr_count).find('.select2'));
        dr_count++;
    });


    // ---------------------------------------------------------
    // 4. ADD CREDIT ROW
    // ---------------------------------------------------------
    $('#cr_add_row').on('click', function (e) {
        e.preventDefault();

        var isFcVisible = $('#currency_id option:selected').data('code') !== 'AED';
        var fcStyle = isFcVisible ? '' : 'style="display:none;"';

        var row_html = 
            '<tr id="cr_addr' + cr_count + '">' +
                '<td>' +
                    '<select class="form-control form-control-sm select2" id="creditor' + cr_count + '" name="creditor[]" onchange="get_account_balance(' + cr_count + ', \'cr\')" required>' +
                        '<option value="">Select</option>' +
                        '<?php foreach ($credit_records as $row) { ?>' +
                            '<option value="<?php echo $row->account_id; ?>"><?php echo htmlspecialchars($row->account_name, ENT_QUOTES); ?></option>' +
                        '<?php } ?>' +
                    '</select>' +
                    '<a href="javascript:void(0);" onclick="openCreateAccountModal(' + cr_count + ', \'cr\')" style="font-size:12px;color:#337ab7;">Create New Account +</a>' +
                '</td>' +
                '<td class="fc_col" ' + fcStyle + '>' +
                    '<input type="number" step="0.01" min="0" name="cr_fc_amount[]" id="cr_fc_amount' + cr_count + '" class="form-control form-control-sm cr_fc_sum" onkeyup="convert_row_amount(' + cr_count + ', \'cr\')" placeholder="0.00">' +
                '</td>' +
                '<td>' +
                    '<input type="number" step="0.01" min="0" name="cr_amount[]" id="cr_amount' + cr_count + '" class="form-control form-control-sm credit_sum" oninput="calculate_grand_total()" required>' +
                '</td>' +
                '<td><label id="set_balancecr' + cr_count + '"></label></td>' +
                '<td>' +
                    '<button type="button" class="btn btn-sm btn-danger float-end" onclick="remove_cr_row(' + cr_count + ')">' +
                        '<i class="fa fa-trash"></i>' +
                    '</button>' +
                '</td>' +
            '</tr>';

        $('#cr_body').append(row_html);
        initSelect2($('#cr_addr' + cr_count).find('.select2'));
        cr_count++;
    });


    // ---------------------------------------------------------
    // 5. ACCOUNT TYPE TOGGLES IN MODAL
    // ---------------------------------------------------------
    $('#new_account_type').on('change', function () {
        var type = $(this).val();
        $('#new_show_other, #new_show_customer, #new_show_supplier').hide();

        if (type === 'CUS') {
            $('#new_show_customer').show();
        } else if (type === 'SUPP') {
            $('#new_show_supplier').show();
        } else if (type === 'OTHER') {
            $('#new_show_other').show();
        }
    });

    // Form submit prevention for standard validation check
    $('#receipt').on('submit', function (e) {
        if (!check_total()) {
            e.preventDefault();
        }
    });
});
// Function triggered whenever Return Qty changes or is typed into
function validate_return_qty(element) {
    var $input = $(element);
    var $row = $input.closest('tr');
    
    var qty = parseFloat($input.val()) || 0;
    var maxQty = parseFloat($input.attr('max')) || 0;
    var price = parseFloat($row.find('.return-price').val()) || 0;
    var $checkbox = $row.find('.return-product');

    // 1. Enforce Maximum Available Quantity Cap
    if (qty > maxQty) {
        alert('Return quantity cannot exceed available quantity (' + maxQty + ')');
        qty = maxQty;
        $input.val(maxQty);
    }

    // 2. Prevent Negative Values
    if (qty < 0) {
        qty = 0;
        $input.val(0);
    }

    // 3. Auto-check/uncheck corresponding Product Checkbox
    if (qty > 0) {
        $checkbox.prop('checked', true);
    } else {
        $checkbox.prop('checked', false);
    }

    // 4. Calculate & Render Row Total
    var lineTotal = (qty * price).toFixed(2);
    $row.find('.return-line-total').val(lineTotal);

    // 5. Update Grand Totals across the document
    update_return_total();
}

// Function to calculate sum of all checked items and update form values
function update_return_total() {
    var grandTotal = 0;

    // Loop through each table row
    $('#return_items tr').each(function () {
        var $row = $(this);
        var $checkbox = $row.find('.return-product');

        // Recalculate line total if price was manually adjusted
        var qty = parseFloat($row.find('.return-qty').val()) || 0;
        var price = parseFloat($row.find('.return-price').val()) || 0;
        var lineTotal = qty * price;

        $row.find('.return-line-total').val(lineTotal.toFixed(2));

        // Add to grand total only if checkbox is selected
        if ($checkbox.is(':checked')) {
            grandTotal += lineTotal;
        }
    });

    // Automatically update Debit/Credit row values if applicable
    if ($('#dr_amount0').length) {
        $('#dr_amount0').val(grandTotal.toFixed(2)).trigger('input');
    }
}

// =============================================================
// HELPER FUNCTIONS
// =============================================================

function initSelect2($elements) {
    if (!$elements || !$elements.length) return;

    $elements.each(function () {
        var $this = $(this);
        if ($this.hasClass('select2-hidden-accessible')) {
            $this.select2('destroy');
        }
        $this.select2({
            width: '100%',
            placeholder: 'Select'
        });
    });
}

function remove_dr_row(id) {
    $('#dr_addr' + id).remove();
    calculate_grand_total();
}

function remove_cr_row(id) {
    $('#cr_addr' + id).remove();
    calculate_grand_total();
}

function on_currency_change() {
    var selected = $('#currency_id option:selected');
    var rate = parseFloat(selected.data('rate')) || 1;
    var code = selected.data('code') || 'AED';

    $('#exchange_rate').val(rate.toFixed(6));
    $('#base_currency_rate').val(rate);

    if (code.toUpperCase() !== 'AED') {
        $('#ex_rate_container').show();
        $('.fc_col').show();
        $('.curr_label').text(code);
    } else {
        $('#ex_rate_container').hide();
        $('.fc_col').hide();
        $('.curr_label').text('FC');
    }

    recalculate_all_base_amounts();
}

function convert_row_amount(index, type) {
    var rate = parseFloat($('#exchange_rate').val()) || 1;
    if (type === 'dr') {
        var fc = parseFloat($('#dr_fc_amount' + index).val()) || 0;
        $('#dr_amount' + index).val((fc * rate).toFixed(2));
    } else {
        var fc = parseFloat($('#cr_fc_amount' + index).val()) || 0;
        $('#cr_amount' + index).val((fc * rate).toFixed(2));
    }
    calculate_grand_total();
}

function recalculate_all_base_amounts() {
    $('.dr_fc_sum').each(function () {
        var id = $(this).attr('id').replace('dr_fc_amount', '');
        convert_row_amount(id, 'dr');
    });
    $('.cr_fc_sum').each(function () {
        var id = $(this).attr('id').replace('cr_fc_amount', '');
        convert_row_amount(id, 'cr');
    });
    calculate_grand_total();
}

function get_account_balance(index, type) {
    var account_id = (type === 'dr') ? $('#debtor' + index).val() : $('#creditor' + index).val();
    var targetLabel = (type === 'dr') ? '#set_balancedr' + index : '#set_balancecr' + index;

    if (!account_id) {
        $(targetLabel).html('');
        return;
    }

    $.ajax({
        url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
        type: "POST",
        data: { account_id: account_id, today: "<?php echo date('Y-m-d'); ?>" },
        success: function (msg) {
            var amount = parseFloat(msg) || 0;
            var text = amount >= 0 ? amount.toFixed(2) + ' Dr' : Math.abs(amount).toFixed(2) + ' Cr';
            $(targetLabel).html('Bal: ' + text);
        }
    });
}

function calculate_grn_returns() {
    $('#return_items tr').each(function () {
        var $row = $(this);
        var isChecked = $row.find('.grn-item-check').is(':checked');
        if (isChecked) {
            var price = parseFloat($row.find('.grn-price').val()) || 0;
            var qty = parseFloat($row.find('.grn-qty').val()) || 0;
            $row.find('.grn-total').val((price * qty).toFixed(2));
        } else {
            $row.find('.grn-total').val('0.00');
        }
    });
}

function calculate_grand_total() {
    var total_debit = 0;
    var total_credit = 0;

    $('.debit_sum').each(function () {
        total_debit += parseFloat($(this).val()) || 0;
    });

    $('.credit_sum').each(function () {
        total_credit += parseFloat($(this).val()) || 0;
    });

    $('#debit_total').val(total_debit.toFixed(2));
    $('#credit_total').val(total_credit.toFixed(2));
    $('#difference').val(Math.abs(total_debit - total_credit).toFixed(2));
}

function check_total() {
    calculate_grand_total();
    var dr = parseFloat($('#debit_total').val()) || 0;
    var cr = parseFloat($('#credit_total').val()) || 0;

    if (Math.abs(dr - cr) > 0.01) {
        alert('Debit total and Credit total must match before saving.');
        return false;
    }
    return true;
}

function openCreateAccountModal(row, type) {
    $('#create_account_row').val(row);
    $('#create_account_type').val(type);
    $('#createAccountModal').modal('show');
}
</script>
<!-- =============================================================
     SELECT2 MODAL CSS FIX
============================================================= -->

<style>

    /*
     * Make Select2 fit Bootstrap form controls.
     */

    .select2-container {
        width: 100% !important;
    }


    /*
     * Select2 inside Bootstrap modal.
     */

    .select2-container--open {
        z-index: 999999;
    }


    /*
     * Select2 selection height.
     */

    .select2-container
    .select2-selection--single {

        height: 34px !important;

        border: 1px solid #ccc !important;

        border-radius: 4px !important;

    }


    .select2-container
    .select2-selection--single
    .select2-selection__rendered {

        line-height: 32px !important;

    }


    .select2-container
    .select2-selection--single
    .select2-selection__arrow {

        height: 32px !important;

    }

</style>