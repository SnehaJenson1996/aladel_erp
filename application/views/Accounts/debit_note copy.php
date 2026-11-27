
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
                            <?php echo htmlspecialchars($grn->return_code); ?>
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
                            <th>Amount</th>
                            <th>Balance</th>
                            <th width="70">Action</th>
                        </tr>

                    </thead>

                    <tbody id="dr_body">

                        <tr id="dr_addr0">

                            <td>

                                <select class="form-control form-control-sm select2"
                                        id="debtor0"
                                        name="debtor[]"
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


                            <td>

                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="dr_amount[]"
                                       id="dr_amount0"
                                       class="form-control form-control-sm debit_sum"
                                       required>

                            </td>


                            <td>

                                <label id="set_balancedr0"></label>

                            </td>


                            <td>

                                <!-- Add/remove button -->

                                <button type="button"
                                        class="btn btn-xs btn-success"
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
                            <th>Amount</th>
                            <th>Balance</th>
                            <th width="70">Action</th>
                        </tr>

                    </thead>

                    <tbody id="cr_body">

                        <tr id="cr_addr0">

                            <td>

                                <select class="form-control form-control-sm select2"
                                        id="creditor0"
                                        name="creditor[]"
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


                            <td>

                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="cr_amount[]"
                                       id="cr_amount0"
                                       class="form-control form-control-sm credit_sum"
                                       required>

                            </td>


                            <td>

                                <label id="set_balancecr0"></label>

                            </td>


                            <td>

                                <button type="button"
                                        class="btn btn-xs btn-success"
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
<!-- =====================================================
     TOTALS / CURRENCY SUMMARY
====================================================== -->

<div class="form-group row">

 
<!-- Debit Total - Foreign Currency -->
<label class="col-md-2 col-form-label">
    Debit Total (FC)
</label>

<div class="col-md-3">
    <input class="form-control bg-light"
           id="debit_total"
           name="debit_total"
           type="text"
           value="0.00"
           readonly>
</div>


<!-- Credit Total - Foreign Currency -->
<label class="col-md-2 col-form-label">
    Credit Total (FC)
</label>

<div class="col-md-3">
    <input class="form-control bg-light"
           id="credit_total"
           name="credit_total"
           type="text"
           value="0.00"
           readonly>
</div>


</div>

<!-- =====================================================
     EXCHANGE RATE
====================================================== -->

<div class="form-group row">


<label class="col-md-2 col-form-label">
    Exchange Rate
</label>

<div class="col-md-3">
    <input type="number"
           step="0.000001"
           min="0"
           class="form-control"
           id="exchange_rate"
           name="exchange_rate"
           value="1"
           placeholder="Enter exchange rate">
</div>


</div>

<!-- =====================================================
     LOCAL CURRENCY TOTALS
====================================================== -->

<div class="form-group row">
<!-- Debit Local Currency -->
<label class="col-md-2 col-form-label">
    Debit Total (LC)
</label>

<div class="col-md-3">
    <input class="form-control bg-success text-white"
           id="debit_total_local"
           name="debit_total_local"
           type="text"
           value="0.00"
           readonly>
</div>


<!-- Credit Local Currency -->
<label class="col-md-2 col-form-label">
    Credit Total (LC)
</label>

<div class="col-md-3">
    <input class="form-control bg-success text-white"
           id="credit_total_local"
           name="credit_total_local"
           type="text"
           value="0.00"
           readonly>
</div>


</div>

<!-- =====================================================
     CURRENCY DIFFERENCE
====================================================== -->

<div class="form-group row">


<label class="col-md-2 col-form-label">
    Currency
</label>

<div class="col-md-3">
    <input class="form-control bg-light"
           id="selected_currency"
           type="text"
           value=""
           readonly>
</div>


<label class="col-md-2 col-form-label">
    Local Currency
</label>

<div class="col-md-3">
    <input class="form-control bg-light"
           id="local_currency_name"
           type="text"
           value=""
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

                Create New Account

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
                                class="form-control select2-modal">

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
     JAVASCRIPT
============================================================= -->

<script>

(function ($) {

    "use strict";


    /* =========================================================
       CHECK JQUERY
    ========================================================= */

    if (typeof $ === 'undefined') {

        console.error('jQuery is not loaded.');

        return;

    }


    /* =========================================================
       CHECK SELECT2
    ========================================================= */

    if (typeof $.fn.select2 === 'undefined') {

        console.error(
            'Select2 is NOT loaded. Check select2.min.js.'
        );

        return;

    }


    console.log('jQuery version:', $.fn.jquery);
    console.log('Select2 version:', $.fn.select2.defaults ? 'Loaded' : 'Unknown');


    /* =========================================================
       SELECT2 INITIALIZATION
    ========================================================= */

    function initSelect2(selector, modalParent) {

        $(selector).each(function () {

            var $select = $(this);


            /*
             * Destroy existing Select2 instance.
             * This prevents duplicate initialization.
             */

            if ($select.hasClass('select2-hidden-accessible')) {

                $select.select2('destroy');

            }


            var options = {

                width: '100%',

                allowClear: true,

                placeholder: 'Select',

                minimumResultsForSearch: 0

            };


            /*
             * Important for Bootstrap modal.
             */

            if (modalParent) {

                options.dropdownParent = $(modalParent);

            }


            $select.select2(options);

        });

    }


    /* =========================================================
       INITIALIZE MAIN PAGE SELECT2
    ========================================================= */

    initSelect2('.select2');


    /* =========================================================
       INITIALIZE MODAL SELECT2
    ========================================================= */

    initSelect2(
        '#createAccountModal .select2-modal',
        '#createAccountModal'
    );


    /* =========================================================
       ACCOUNT TYPE CHANGE
    ========================================================= */

    $('#new_account_type').on('change', function () {

        var value = $(this).val();


        /*
         * Hide all account fields.
         */

        $('#new_show_customer').hide();
        $('#new_show_supplier').hide();
        $('#new_show_other').hide();


        /*
         * Show required field.
         */

        if (value === 'CUS') {

            $('#new_show_customer').show();

        }

        else if (value === 'SUPP') {

            $('#new_show_supplier').show();

        }

        else if (value === 'OTHER') {

            $('#new_show_other').show();

        }

    });


    /* =========================================================
       OPEN CREATE ACCOUNT MODAL
    ========================================================= */

    window.openCreateAccountModal = function (row, type) {

        $('#create_account_row').val(row);

        $('#create_account_type').val(type);


        /*
         * Reset form values.
         */

        $('#createAccountForm')[0].reset();


        /*
         * Restore hidden values after reset.
         */

        $('#create_account_row').val(row);

        $('#create_account_type').val(type);


        /*
         * Reset Select2 values.
         */

        $('#createAccountModal .select2-modal')
            .val('')
            .trigger('change');


        /*
         * Hide account-specific fields.
         */

        $('#new_show_customer').hide();

        $('#new_show_supplier').hide();

        $('#new_show_other').hide();


        /*
         * Opening balance.
         */

        $('#new_opening_bal').val('0');


        /*
         * Show modal.
         */

        $('#createAccountModal').modal('show');

    };


    /* =========================================================
       DEBIT DYNAMIC ROW
    ========================================================= */

    var debitIndex = 1;


    $('#dr_add_row').on('click', function () {

        var index = debitIndex;


        var newRow =

            '<tr id="dr_addr' + index + '">' +

                '<td>' +

                    '<select ' +
                        'class="form-control form-control-sm select2" ' +
                        'id="debtor' + index + '" ' +
                        'name="debtor[]" ' +
                        'required>' +

                        '<option value="">Select</option>' +

                        '<?php foreach ($sundry_detors_records as $s) { ?>' +

                            '<option value="<?php echo $s->account_id; ?>">' +

                                '<?php echo htmlspecialchars($s->account_name, ENT_QUOTES); ?>' +

                            '</option>' +

                        '<?php } ?>' +

                    '</select>' +

                    '<a href="javascript:void(0);" ' +
                       'onclick="openCreateAccountModal(' + index + ', \'dr\')" ' +
                       'style="font-size:12px;color:#337ab7;">' +

                        'Create New Account +' +

                    '</a>' +

                '</td>' +


                '<td>' +

                    '<input type="number" ' +
                           'step="0.01" ' +
                           'min="0" ' +
                           'name="dr_amount[]" ' +
                           'id="dr_amount' + index + '" ' +
                           'class="form-control form-control-sm debit_sum" ' +
                           'required>' +

                '</td>' +


                '<td>' +

                    '<label id="set_balancedr' + index + '"></label>' +

                '</td>' +


                '<td>' +

                    '<button type="button" ' +
                            'class="btn btn-xs btn-danger" ' +
                            'onclick="remove_row_dr(' + index + ')">' +

                        '<i class="fa fa-trash"></i>' +

                    '</button>' +

                '</td>' +

            '</tr>';


        $('#dr_body').append(newRow);


        /*
         * Initialize Select2 ONLY for new select.
         */

        initSelect2('#debtor' + index);


        debitIndex++;

    });


    /* =========================================================
       CREDIT DYNAMIC ROW
    ========================================================= */

    var creditIndex = 1;


    $('#cr_add_row').on('click', function () {

        var index = creditIndex;


        var newRow =

            '<tr id="cr_addr' + index + '">' +

                '<td>' +

                    '<select ' +
                        'class="form-control form-control-sm select2" ' +
                        'id="creditor' + index + '" ' +
                        'name="creditor[]" ' +
                        'required>' +

                        '<option value="">Select</option>' +

                        '<?php foreach ($credit_records as $s) { ?>' +

                            '<option value="<?php echo $s->account_id; ?>">' +

                                '<?php echo htmlspecialchars($s->account_name, ENT_QUOTES); ?>' +

                            '</option>' +

                        '<?php } ?>' +

                    '</select>' +

                    '<a href="javascript:void(0);" ' +
                       'onclick="openCreateAccountModal(' + index + ', \'cr\')" ' +
                       'style="font-size:12px;color:#337ab7;">' +

                        'Create New Account +' +

                    '</a>' +

                '</td>' +


                '<td>' +

                    '<input type="number" ' +
                           'step="0.01" ' +
                           'min="0" ' +
                           'name="cr_amount[]" ' +
                           'id="cr_amount' + index + '" ' +
                           'class="form-control form-control-sm credit_sum" ' +
                           'required>' +

                '</td>' +


                '<td>' +

                    '<label id="set_balancecr' + index + '"></label>' +

                '</td>' +


                '<td>' +

                    '<button type="button" ' +
                            'class="btn btn-xs btn-danger" ' +
                            'onclick="remove_row_cr(' + index + ')">' +

                        '<i class="fa fa-trash"></i>' +

                    '</button>' +

                '</td>' +

            '</tr>';


        $('#cr_body').append(newRow);


        /*
         * Initialize Select2 for newly-created element.
         */

        initSelect2('#creditor' + index);


        creditIndex++;

    });


    /* =========================================================
       REMOVE DEBIT ROW
    ========================================================= */

    window.remove_row_dr = function (index) {

        $('#dr_addr' + index).remove();

        calculate_grand_total();

    };


    /* =========================================================
       REMOVE CREDIT ROW
    ========================================================= */

    window.remove_row_cr = function (index) {

        $('#cr_addr' + index).remove();

        calculate_grand_total();

    };


    /* =========================================================
       ACCOUNT BALANCE
    ========================================================= */

    window.get_account_balance = function (index, type) {

        var field;


        if (type === 'dr') {

            field = '#debtor' + index;

        }

        else {

            field = '#creditor' + index;

        }


        var accountId = $(field).val();


        if (!accountId) {

            $('#set_balance' + type + index).html('');

            return;

        }


        $.ajax({

            url: "<?php echo site_url('Accounts/get_account_balance'); ?>",

            type: "POST",

            data: {

                account_id: accountId,

                today: "<?php echo date('Y-m-d'); ?>"

            },

            success: function (response) {

                $('#set_balance' + type + index)

                    .html('Balance: ' + response);

            },

            error: function (xhr) {

                console.error(
                    'Account balance error:',
                    xhr.responseText
                );

            }

        });

    };


    /* =========================================================
       GRN CHANGE
    ========================================================= */

    $('#grn_id').on('change', function () {

        get_grn_details();

    });


    /* =========================================================
       GRN DETAILS
    ========================================================= */

    window.get_grn_details = function () {

        var grnId = $('#grn_id').val();


        if (!grnId) {

            $('#return_items_wrapper')
                .addClass('d-none');

            $('#return_items').html('');

            return;

        }


        $('#return_items_wrapper')
            .removeClass('d-none');


        $.ajax({

            url: "<?php echo site_url('Accounts/get_grn_return_items'); ?>",

            type: "POST",

            data: {

                grn_id: grnId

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

                update_return_total();

            },

            error: function (xhr) {

                console.error(
                    'GRN AJAX error:',
                    xhr.responseText
                );


                $('#return_items').html(

                    '<tr>' +
                        '<td colspan="8" class="text-danger">' +
                            'Unable to load GRN items.' +
                        '</td>' +
                    '</tr>'

                );

            }

        });

    };


    /* =========================================================
       RETURN QUANTITY
    ========================================================= */

    window.validate_return_qty = function (input) {

        var qty =
            parseFloat($(input).val()) || 0;


        var max =
            parseFloat($(input).attr('max')) || 0;


        if (qty < 0) {

            qty = 0;

        }


        if (qty > max) {

            alert(
                'Return quantity cannot exceed available quantity.\n\n' +
                'Available: ' +
                max.toFixed(2)
            );

            qty = max;

        }


        $(input).val(qty.toFixed(2));


        var productId =
            $(input).data('product-id');


        var checkbox =
            $('input[name="return_product[]"][value="' +
                productId +
            '"]');


        checkbox.prop(
            'checked',
            qty > 0
        );


        update_return_total();

    };


    /* =========================================================
       RETURN TOTAL
    ========================================================= */

    window.update_return_total = function () {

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


            var price =
                parseFloat(
                    row.find(
                        'input[name="return_price[' +
                        productId +
                        ']"]'
                    ).val()
                ) || 0;


            var available =
                parseFloat(
                    row.find('.return-qty').attr('max')
                ) || 0;


            if (qty > available) {

                qty = available;

                row.find('.return-qty')
                    .val(qty.toFixed(2));

            }


            var lineTotal =
                Math.round(
                    qty * price * 100
                ) / 100;


            row.find('.return-line-total')
                .val(lineTotal.toFixed(2));


            total += lineTotal;

        });


        total =
            Math.round(total * 100) / 100;


        /*
         * Set both debit and credit amounts.
         */

        $('#dr_amount0')
            .val(total.toFixed(2));


        $('#cr_amount0')
            .val(total.toFixed(2));


        calculate_grand_total();

    };


    /* =========================================================
       CALCULATE GRAND TOTAL
    ========================================================= */

    window.calculate_grand_total = function () {

        var debitTotal = 0;

        var creditTotal = 0;


        $('.debit_sum').each(function () {

            debitTotal +=
                parseFloat($(this).val()) || 0;

        });


        $('.credit_sum').each(function () {

            creditTotal +=
                parseFloat($(this).val()) || 0;

        });


        $('#debit_total')
            .val(debitTotal.toFixed(2));


        $('#credit_total')
            .val(creditTotal.toFixed(2));

    };
/* =========================================================
CURRENCY TOTAL CALCULATION
========================================================= */

function calculate_currency_totals() {


var debitForeign =
    parseFloat($('#debit_total').val()) || 0;

var creditForeign =
    parseFloat($('#credit_total').val()) || 0;

var exchangeRate =
    parseFloat($('#exchange_rate').val()) || 0;


/*
 * Local Currency = Foreign Currency × Exchange Rate
 */

var debitLocal =
    debitForeign * exchangeRate;

var creditLocal =
    creditForeign * exchangeRate;


/*
 * Display local currency totals
 */

$('#debit_total_local')
    .val(debitLocal.toFixed(2));

$('#credit_total_local')
    .val(creditLocal.toFixed(2));


/*
 * Keep hidden/form values updated
 */

$('#debit_total_local')
    .val(debitLocal.toFixed(2));

$('#credit_total_local')
    .val(creditLocal.toFixed(2));


}

/* =========================================================
UPDATE CURRENCY TOTALS WHEN AMOUNTS CHANGE
========================================================= */

$(document).on(
'input',
'.debit_sum, .credit_sum, #exchange_rate',
function () {

    calculate_grand_total();
    calculate_currency_totals();

}

);

/* =========================================================
UPDATE CURRENCY TOTALS AFTER GRAND TOTAL
========================================================= */

var originalCalculateGrandTotal =
window.calculate_grand_total;

window.calculate_grand_total = function () {


var debitTotal = 0;
var creditTotal = 0;


$('.debit_sum').each(function () {

    debitTotal +=
        parseFloat($(this).val()) || 0;

});


$('.credit_sum').each(function () {

    creditTotal +=
        parseFloat($(this).val()) || 0;

});


$('#debit_total')
    .val(debitTotal.toFixed(2));

$('#credit_total')
    .val(creditTotal.toFixed(2));


calculate_currency_totals();
 

};

/* =========================================================
CURRENCY SELECTION
========================================================= */

$('#currency_id').on('change', function () {

var currencyText =
    $('#currency_id option:selected').text().trim();

$('#selected_currency')
    .val(currencyText);


if (currencyText.toUpperCase() === 'INR') {

    $('#exchange_rate')
        .val('1');

}

calculate_currency_totals();


});

/* =========================================================
INITIAL CALCULATION
========================================================= */

calculate_currency_totals();


    /* =========================================================
       AUTOMATIC TOTAL CALCULATION
    ========================================================= */

    $(document).on(
        'input',
        '.debit_sum, .credit_sum',
        function () {

            calculate_grand_total();

        }
    );


    /* =========================================================
       CHECK TOTAL
    ========================================================= */

    window.check_total = function () {

        var drTotal =
            parseFloat($('#debit_total').val()) || 0;


        var crTotal =
            parseFloat($('#credit_total').val()) || 0;


        /*
         * Avoid floating-point comparison problems.
         */

        if (
            Math.abs(drTotal - crTotal) > 0.01
        ) {

            alert(
                'Both debit total and credit total must match.'
            );

            return false;

        }


        return true;

    };


    /* =========================================================
       MAIN FORM SUBMIT
    ========================================================= */

    $('#receipt').on('submit', function (e) {

        /*
         * Run total validation here instead of relying
         * only on onclick.
         */

        if (!check_total()) {

            e.preventDefault();

            return false;

        }


        var btn =
            $('#saveBtn');


        if (btn.prop('disabled')) {

            e.preventDefault();

            return false;

        }


        btn.prop(
            'disabled',
            true
        );


        btn.html(
            '<i class="fa fa-spinner fa-spin"></i> Processing...'
        );


        return true;

    });


    /* =========================================================
       CREATE ACCOUNT AJAX
    ========================================================= */

    $('#createAccountForm').on(
        'submit',
        function (e) {

            e.preventDefault();


            var form = this;


            if (!form.checkValidity()) {

                form.reportValidity();

                return false;

            }


            var $btn =
                $('#createAccountBtn');


            if ($btn.prop('disabled')) {

                return false;

            }


            $btn.prop(
                'disabled',
                true
            );


            $btn.html(
                '<i class="fa fa-spinner fa-spin"></i> Saving...'
            );


            $.ajax({

                url:
                    "<?php echo site_url('Accounts/add_ledger_account'); ?>",

                type:
                    "POST",

                data:
                    $(form).serialize(),

                dataType:
                    "json",


                success:
                    function (response) {

                        console.log(
                            'Create account response:',
                            response
                        );


                        if (
                            response &&
                            response.status === 'success'
                        ) {

                            var row =
                                $('#create_account_row')
                                    .val();


                            var type =
                                $('#create_account_type')
                                    .val();


                            var selectId;


                            if (type === 'dr') {

                                selectId =
                                    '#debtor' + row;

                            }

                            else {

                                selectId =
                                    '#creditor' + row;

                            }


                            /*
                             * Add newly-created account
                             * to Select2.
                             */

                            var newOption =
                                new Option(
                                    response.account_name,
                                    response.account_id,
                                    true,
                                    true
                                );


                            $(selectId)
                                .append(newOption)
                                .trigger('change');


                            /*
                             * Close modal.
                             */

                            $('#createAccountModal')
                                .modal('hide');


                            alert(
                                'Account created successfully.'
                            );


                            /*
                             * Reset modal form.
                             */

                            form.reset();


                            $('#createAccountModal')
                                .find('.select2-modal')
                                .val('')
                                .trigger('change');


                            $('#new_show_customer')
                                .hide();


                            $('#new_show_supplier')
                                .hide();


                            $('#new_show_other')
                                .hide();

                        }

                        else {

                            alert(
                                response.message ||
                                'Account could not be created.'
                            );

                        }

                    },


                error:
                    function (xhr) {

                        console.error(
                            'Create account error:',
                            xhr.responseText
                        );


                        alert(
                            'Error while creating account. Check the browser console and PHP response.'
                        );

                    },


                complete:
                    function () {

                        $btn.prop(
                            'disabled',
                            false
                        );


                        $btn.html(
                            '<i class="fa fa-save"></i> Create Account'
                        );

                    }

            });


            return false;

        }
    );


    /* =========================================================
       INITIAL CALCULATION
    ========================================================= */

    calculate_grand_total();


})(jQuery);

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
