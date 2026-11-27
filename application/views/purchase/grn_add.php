<style>
.form-control {
    font-size: 13px !important;
}
</style>

<form id="main"
      onsubmit="return check_total();"
      method="post"
      action="<?php echo base_url().'index.php/Purchase/add_grn_records'; ?>"
      autocomplete="off"
      enctype="multipart/form-data">

    <input type="hidden"
           name="grn_id"
           value="<?php echo isset($grn->grn_id) ? $grn->grn_id : ''; ?>">

    <div class="form-group" role="main">

        <div class="page-title"></div>
        <div class="clearfix"></div>

        <div class="x_content">

            <div class="well" style="overflow:auto">

                <!-- ================= ROW 1 ================= -->

                <div class="row mb-3">

                    <div class="col-md-1">
                        <label class="control-label">Select PO</label>
                    </div>

                    <div class="col-md-3">

                        <select class="form-control select2-po"
                                name="po_id"
                                id="po_id"
                                required>

                            <option value="">Select PO</option>

                            <?php foreach ($records as $s) { ?>

                                <option value="<?php echo $s->po_id; ?>"
                                    data-po-type="<?php echo $s->po_type; ?>"
                                    <?php
                                    if (
                                        isset($grn->po_id) &&
                                        $grn->po_id == $s->po_id
                                    ) {
                                        echo 'selected';
                                    }
                                    ?>>

                                    <?php
                                    echo $s->po_code . ' - ' . $s->supplier_name;
                                    ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>


                    <div class="col-md-1">
                        <label class="control-label">GRN Code</label>
                    </div>

                    <div class="col-md-3">

                        <input type="text"
                               class="form-control"
                               name="grn_code"
                               id="grn_code"
                               readonly
                               value="<?php echo isset($grn->grn_code) ? $grn->grn_code : (isset($Code) ? $Code : ''); ?>">

                    </div>


                    <div class="col-md-1">
                        <label class="control-label">GRN Date</label>
                    </div>

                    <div class="col-md-3">

                        <input type="date"
                               class="form-control"
                               name="grn_date"
                               id="grn_date"
                               value="<?php
                               echo isset($grn->grn_date)
                                   ? date('Y-m-d', strtotime($grn->grn_date))
                                   : date('Y-m-d');
                               ?>">

                    </div>

                </div>


                <!-- ================= ROW 2 ================= -->

                <div class="row mb-3">

                    <div class="col-md-1">
                        <label class="control-label">Branch</label>
                    </div>

                    <div class="col-md-3">

                        <input type="text"
                               class="form-control"
                               name="branch_name"
                               id="branch_name"
                               readonly
                               value="<?php
                               echo isset($grn->branch_name)
                                   ? htmlspecialchars($grn->branch_name)
                                   : '';
                               ?>">

                        <input type="hidden"
                               name="branch_id"
                               id="branch_id"
                               value="<?php
                               echo isset($grn->branch_id)
                                   ? $grn->branch_id
                                   : '';
                               ?>">

                    </div>


                    <div class="col-md-1">
                        <label class="control-label">Supplier</label>
                    </div>

                    <div class="col-md-3">

                        <input type="text"
                               class="form-control"
                               name="supplier_name"
                               id="supplier_name"
                               readonly
                               value="<?php
                               echo isset($grn->supplier_name)
                                   ? htmlspecialchars($grn->supplier_name)
                                   : '';
                               ?>">

                        <input type="hidden"
                               name="supplier_id"
                               id="supplier_id"
                               value="<?php
                               echo isset($grn->supplier_id)
                                   ? $grn->supplier_id
                                   : '';
                               ?>">

                    </div>


                    <div class="col-md-1">
                        <label class="control-label">Supplier Reference</label>
                    </div>

                    <div class="col-md-3">

                        <input type="text"
                               class="form-control"
                               name="ref_no"
                               id="ref_no"
                               value="<?php
                               echo isset($grn->ref_no)
                                   ? htmlspecialchars($grn->ref_no)
                                   : '';
                               ?>">

                    </div>

                </div>


                <!-- ================= ROW 3 ================= -->

                <div class="row mb-3">

                    <div class="col-md-1">
                        <label class="control-label">Select Warehouse</label>
                    </div>

                    <div class="col-md-3">

                        <select class="form-control"
                                name="warehouse_id"
                                id="warehouse_id"
                                required>

                            <option value="">Select warehouse</option>

                            <?php foreach ($warehouse_list as $g) { ?>

                                <option value="<?php echo $g->warehouse_id; ?>"
                                    <?php
                                    if (
                                        isset($grn->warehouse_id) &&
                                        $grn->warehouse_id == $g->warehouse_id
                                    ) {
                                        echo 'selected';
                                    }
                                    ?>>

                                    <?php echo $g->warehouse_name; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>


                    <div class="col-md-1">
                        <label class="control-label">Close PO</label>
                    </div>

                    <div class="col-md-3">

                        <select class="form-control"
                                name="po_status"
                                id="po_status">

                            <option value="1"
                                <?php
                                if (isset($grn->po_status) &&
                                    $grn->po_status == 1) {
                                    echo 'selected';
                                }
                                ?>>
                                Yes
                            </option>

                            <option value="0"
                                <?php
                                if (!isset($grn->po_status) ||
                                    $grn->po_status == 0) {
                                    echo 'selected';
                                }
                                ?>>
                                No
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- PO ITEMS -->
        <!-- ================================================= -->

        <div class="row mb-4">

            <div class="col-md-12"
                 id="po_items_list"
                 style="overflow:auto;">

                <?php
                /*
                 * Existing GRN items should be loaded here.
                 *
                 * If your controller already returns the PO item HTML,
                 * echo it here.
                 *
                 * Otherwise create the item rows using $grn_items.
                 */
                ?>

                <table class="table table-bordered table-hover table-sm"
                       id="grn_items_table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Unit</th>
                            <th>Ordered Qty</th>
                            <th>Previous Qty</th>
                            <th>Received Qty</th>
                            <th>Landing Price</th>
                            <th>Unit Price</th>
                            <th>Discount (%)</th>
                            <th>Discount Amount</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($grn_items)) { ?>

                        <?php foreach ($grn_items as $i => $item) { ?>

                            <tr>

                                <!-- PRODUCT -->

                                <td>

                                    <input type="hidden"
                                           name="item_id[]"
                                           value="<?php echo $item->item_id; ?>">

                                    <input type="text"
                                           class="form-control"
                                           value="<?php
                                           echo htmlspecialchars(
                                               $item->item_name
                                           );
                                           ?>"
                                           readonly>

                                    <input type="text"
                                           class="form-control mt-1"
                                           name="item_description[]"
                                           value="<?php
                                           echo isset($item->item_description)
                                               ? htmlspecialchars(
                                                   $item->item_description
                                               )
                                               : '';
                                           ?>"
                                           placeholder="Description">

                                </td>


                                <!-- UNIT -->

                                <td>

                                    <select class="form-control select2"
                                            name="item_unit[]">

                                        <option value="">Select</option>

                                        <?php foreach ($active_units as $unit) { ?>

                                            <option
                                                value="<?php echo $unit->unit_id; ?>"
                                                <?php
                                                if (
                                                    isset($item->unit_id) &&
                                                    $item->unit_id ==
                                                    $unit->unit_id
                                                ) {
                                                    echo 'selected';
                                                }
                                                ?>>

                                                <?php echo $unit->unit_name; ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                </td>


                                <!-- ORDERED QTY -->

                                <td>

                                    <input type="number"
                                           class="form-control qty"
                                           name="item_quantity[]"
                                           value="<?php
                                           echo isset($item->item_quantity)
                                               ? $item->item_quantity
                                               : 0;
                                           ?>"
                                           readonly>

                                </td>


                                <!-- PREVIOUS QTY -->

                                <td>

                                    <input type="number"
                                           class="form-control pre_quantity"
                                           name="pre_quantity[]"
                                           value="<?php
                                           echo isset($item->pre_quantity)
                                               ? $item->pre_quantity
                                               : 0;
                                           ?>"
                                           readonly>

                                </td>


                                <!-- RECEIVED QTY -->

                                <td>

                                    <input type="number"
                                           class="form-control rec_quantity"
                                           name="rec_quantity[]"
                                           id="rec_quantity<?php echo $i; ?>"
                                           value="<?php
                                           echo isset($item->rec_quantity)
                                               ? $item->rec_quantity
                                               : 0;
                                           ?>"
                                           min="0"
                                           step="any">

                                    <small class="text-danger"
                                           id="error_msg<?php echo $i; ?>"
                                           style="display:none;">
                                    </small>

                                </td>


                                <!-- LANDING PRICE -->

                                <td>

                                    <input type="number"
                                           class="form-control landing_price"
                                           name="landing_price[]"
                                           value="<?php
                                           echo isset($item->landing_price)
                                               ? $item->landing_price
                                               : 0;
                                           ?>"
                                           step="any">

                                </td>


                                <!-- UNIT PRICE -->

                                <td>

                                    <input type="number"
                                           class="form-control unit_price"
                                           name="unit_price[]"
                                           value="<?php
                                           echo isset($item->unit_price)
                                               ? $item->unit_price
                                               : 0;
                                           ?>"
                                           step="any">

                                </td>


                                <!-- DISCOUNT % -->

                                <td>

                                    <input type="number"
                                           class="form-control dis_per"
                                           name="dis_per[]"
                                           value="<?php
                                           echo isset($item->dis_per)
                                               ? $item->dis_per
                                               : 0;
                                           ?>"
                                           step="any">

                                </td>


                                <!-- DISCOUNT AMOUNT -->

                                <td>

                                    <input type="number"
                                           class="form-control dis_amt"
                                           name="dis_amt[]"
                                           value="<?php
                                           echo isset($item->dis_amt)
                                               ? $item->dis_amt
                                               : 0;
                                           ?>"
                                           step="any">

                                </td>


                                <!-- TOTAL -->

                                <td>

                                    <input type="number"
                                           class="form-control total_price"
                                           name="total_price[]"
                                           value="<?php
                                           echo isset($item->total_price)
                                               ? $item->total_price
                                               : 0;
                                           ?>"
                                           readonly>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- TOTALS -->
        <!-- ================================================= -->

        <div class="x_content">

            <!-- ROW 1 -->

            <div class="row mb-3 align-items-center">

                <div class="col-md-2">
                    <label>Currency</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="currency"
                           id="currency"
                           readonly
                           value="<?php
                           echo isset($grn->currency)
                               ? $grn->currency
                               : '';
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Conversion Rate</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="currancy_value"
                           id="currency_rate"
                           value="<?php
                           echo isset($grn->currancy_value)
                               ? $grn->currancy_value
                               : '';
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Sub Total</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="sub_total"
                           id="sub_total"
                           readonly
                           value="<?php
                           echo isset($grn->sub_total)
                               ? $grn->sub_total
                               : 0;
                           ?>">

                </div>

            </div>


            <!-- ROW 2 -->

            <div class="row mb-3 align-items-center">

                <div class="col-md-2">
                    <label>Discount (%)</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="discount_per"
                           id="discount_per"
                           value="<?php
                           echo isset($grn->discount_per)
                               ? $grn->discount_per
                               : 0;
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Discount Amount</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="discount_amt"
                           id="discount_amt"
                           readonly
                           value="<?php
                           echo isset($grn->discount_amt)
                               ? $grn->discount_amt
                               : 0;
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Other Expenses</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="other_expence"
                           id="other_expence"
                           readonly
                           value="<?php
                           echo isset($grn->other_expence)
                               ? $grn->other_expence
                               : 0;
                           ?>">

                </div>

            </div>


            <!-- ROW 3 -->

            <div class="row mb-3 align-items-center">

                <div class="col-md-2">
                    <label>Customs Charge</label>
                </div>

                <div class="col-md-2">

                    <input type="number"
                           class="form-control"
                           name="customs_charge"
                           id="customs_charge"
                           step="any"
                           value="<?php
                           echo isset($grn->customs_charge)
                               ? $grn->customs_charge
                               : 0;
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Bank Charge</label>
                </div>

                <div class="col-md-2">

                    <input type="number"
                           class="form-control"
                           name="bank_charge"
                           id="bank_charge"
                           step="any"
                           value="<?php
                           echo isset($grn->bank_charge)
                               ? $grn->bank_charge
                               : 0;
                           ?>">

                </div>

            </div>


            <!-- ROW 4 -->

            <div class="row mb-3 align-items-center">

                <div class="col-md-2">
                    <label>VAT (%)</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="vat_per"
                           id="vat_per"
                           readonly
                           value="<?php
                           echo isset($grn->vat_per)
                               ? $grn->vat_per
                               : 0;
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>VAT Amount</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="vat_amount"
                           id="vat_amount"
                           readonly
                           value="<?php
                           echo isset($grn->vat_amount)
                               ? $grn->vat_amount
                               : 0;
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Total Before VAT</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="total_beforevat"
                           id="total_beforevat"
                           readonly
                           value="<?php
                           echo isset($grn->total_beforevat)
                               ? $grn->total_beforevat
                               : 0;
                           ?>">

                </div>

            </div>


            <!-- ROW 5 -->

            <div class="row mb-3 align-items-center">

                <div class="col-md-2">
                    <label>Grand Total</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           name="grand_total"
                           id="grand_total"
                           readonly
                           value="<?php
                           echo isset($grn->grand_total)
                               ? $grn->grand_total
                               : 0;
                           ?>">

                </div>


                <div class="col-md-2">
                    <label>Converted Total (AED)</label>
                </div>

                <div class="col-md-2">

                    <input type="text"
                           class="form-control"
                           id="converted_total_display"
                           readonly
                           value="<?php
                           echo isset($grn->converted_total)
                               ? $grn->converted_total
                               : 0;
                           ?>">

                </div>

            </div>


            <input type="hidden"
                   name="converted_total"
                   id="converted_total"
                   value="<?php
                   echo isset($grn->converted_total)
                       ? $grn->converted_total
                       : 0;
                   ?>">

        </div>


        <!-- ================================================= -->
        <!-- REMARKS -->
        <!-- ================================================= -->

        <div class="row mb-3">

            <div class="col-md-2">
                <label>Remarks</label>
            </div>

            <div class="col-md-4">

                <textarea class="form-control"
                          name="remarks"
                          id="remarks"><?php
                    echo isset($grn->remarks)
                        ? htmlspecialchars($grn->remarks)
                        : '';
                ?></textarea>

            </div>


            <div class="col-md-1">
                <label>Prepared By</label>
            </div>

            <div class="col-md-3">

                <input type="text"
                       class="form-control"
                       name="sales_person"
                       id="sales_person"
                       readonly
                       value="<?php
                       echo isset($grn->sales_person)
                           ? htmlspecialchars($grn->sales_person)
                           : $this->session->userdata('user_name');
                       ?>">

            </div>

        </div>


        <!-- ================================================= -->
        <!-- ACCOUNT ENTRY -->
        <!-- ================================================= -->

        <div class="x_panel">

            <div class="x_title">
                <h5>
                    <strong>Purchase Invoice Account Entry</strong>
                </h5>
                <div class="clearfix"></div>
            </div>


            <div class="x_content well" style="overflow:auto;">

                <div class="row">

                    <!-- ================= DEBIT ================= -->

                    <div class="col-md-6 col-sm-12 mb-3">

                        <div class="x_panel tile">

                            <div class="x_title">
                                <h6>
                                    <strong>Debit Purchase (Dr)</strong>
                                </h6>
                                <div class="clearfix"></div>
                            </div>


                            <div class="x_content">

                                <table class="table table-bordered table-hover table-sm">

                                    <thead>
                                        <tr>
                                            <th width="70%">Account</th>
                                            <th>Amount (AED)</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                    <?php
                                    $debit_accounts = [
                                        1120,
                                        1122,
                                        226,
                                        1104,
                                        1623,
                                        892
                                    ];
                                    ?>

                                    <?php foreach ($debit_accounts as $i => $default_account) { ?>

                                        <tr>

                                            <td>

                                                <select class="form-control form-control-sm select2"
                                                        name="inv_debtor[]"
                                                        id="inv_debtor<?php echo $i; ?>">

                                                    <option value="">Select</option>

                                                    <?php foreach ($sundry_accounts3 as $row) { ?>

                                                        <option value="<?php echo $row->account_id; ?>"
                                                            <?php

                                                            $selected_account =
                                                                $default_account;

                                                            if (
                                                                !empty($grn_accounts) &&
                                                                isset(
                                                                    $grn_accounts[$i]
                                                                    ->account_id
                                                                )
                                                            ) {
                                                                $selected_account =
                                                                    $grn_accounts[$i]
                                                                    ->account_id;
                                                            }

                                                            if (
                                                                $row->account_id ==
                                                                $selected_account
                                                            ) {
                                                                echo 'selected';
                                                            }

                                                            ?>>

                                                            <?php
                                                            echo $row->account_name;
                                                            ?>

                                                        </option>

                                                    <?php } ?>

                                                </select>

                                            </td>


                                            <td>

                                                <input type="number"
                                                       step="0.001"
                                                       name="inv_dr_amount[]"
                                                       id="inv_dr_amount<?php echo $i; ?>"
                                                       class="form-control form-control-sm debit_sum"
                                                       value="<?php

                                                       if (
                                                           !empty($grn_accounts) &&
                                                           isset(
                                                               $grn_accounts[$i]
                                                               ->debit_amount
                                                           )
                                                       ) {
                                                           echo $grn_accounts[$i]
                                                               ->debit_amount;
                                                       } else {
                                                           echo 0;
                                                       }

                                                       ?>">

                                            </td>

                                        </tr>

                                    <?php } ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>


                    <!-- ================= CREDIT ================= -->

                    <div class="col-md-6 col-sm-12 mb-3">

                        <div class="x_panel tile">

                            <div class="x_title">

                                <h6>
                                    <strong>Credit Supplier (Cr)</strong>
                                </h6>

                                <div class="clearfix"></div>

                            </div>


                            <div class="x_content">

                                <table class="table table-bordered table-hover table-sm">

                                    <thead>

                                        <tr>
                                            <th width="70%">Account</th>
                                            <th>Amount (AED)</th>
                                        </tr>

                                    </thead>


                                    <tbody>

                                        <tr>

                                            <td>

                                                <select class="form-control form-control-sm select2"
                                                        id="inv_creditor0"
                                                        name="inv_creditor[]">

                                                    <option value="">Select</option>

                                                    <?php foreach ($sundry_accounts2 as $row) { ?>

                                                        <option value="<?php echo $row->account_id; ?>"
                                                            <?php

                                                            if (
                                                                !empty($grn_accounts) &&
                                                                isset(
                                                                    $grn_accounts[0]
                                                                    ->credit_account_id
                                                                ) &&
                                                                $grn_accounts[0]
                                                                    ->credit_account_id
                                                                == $row->account_id
                                                            ) {
                                                                echo 'selected';
                                                            }

                                                            ?>>

                                                            <?php
                                                            echo $row->account_name;
                                                            ?>

                                                        </option>

                                                    <?php } ?>

                                                </select>

                                            </td>


                                            <td>

                                                <input type="number"
                                                       step="0.001"
                                                       name="inv_cr_amount[]"
                                                       id="inv_cr_amount0"
                                                       class="form-control form-control-sm credit_sum"
                                                       value="<?php

                                                       if (
                                                           !empty($grn_accounts) &&
                                                           isset(
                                                               $grn_accounts[0]
                                                               ->credit_amount
                                                           )
                                                       ) {
                                                           echo $grn_accounts[0]
                                                               ->credit_amount;
                                                       } else {
                                                           echo 0;
                                                       }

                                                       ?>">

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================= SUBMIT ================= -->

        <div class="row mb-3">

            <div class="col-md-12 text-center">

                <button type="submit"
                        class="btn btn-success">

                    Save

                </button>

                <a href="<?php echo base_url('index.php/Purchase/grn_list'); ?>"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </div>

        </div>

    </div>

</form>


<script>

$(document).ready(function () {

    $('#po_id').select2({
        width: '100%',
        placeholder: 'Search PO / Supplier',
        allowClear: true
    });

    $('select.select2').select2({
        width: '100%'
    });


    /* ==========================================
       CALCULATE ITEM ROW
       ========================================== */

    function calculateRow($row) {

        const qty =
            parseFloat($row.find('.rec_quantity').val()) || 0;

        const price =
            parseFloat($row.find('.unit_price').val()) || 0;

        const disPer =
            parseFloat($row.find('.dis_per').val()) || 0;

        const rowTotal =
            qty * price;

        const disAmt =
            (rowTotal * disPer) / 100;

        $row.find('.dis_amt').val(
            disAmt.toFixed(2)
        );

        const finalTotal =
            rowTotal - disAmt;

        $row.find('.total_price').val(
            finalTotal.toFixed(2)
        );

        return finalTotal;
    }


    /* ==========================================
       CALCULATE ALL
       ========================================== */

    function calculateAll() {

        let subtotal = 0;

        $('#po_items_list tbody tr').each(function () {

            subtotal += calculateRow($(this));

        });


        $('#sub_total').val(
            subtotal.toFixed(2)
        );


        const discountPer =
            parseFloat($('#discount_per').val()) || 0;

        const discountAmt =
            (subtotal * discountPer) / 100;

        $('#discount_amt').val(
            discountAmt.toFixed(2)
        );


        const otherExpense =
            parseFloat($('#other_expence').val()) || 0;

        const customsCharge =
            parseFloat($('#customs_charge').val()) || 0;

        const bankCharge =
            parseFloat($('#bank_charge').val()) || 0;


        const totalBeforeVAT =
            subtotal
            - discountAmt
            + otherExpense
            + customsCharge
            + bankCharge;


        $('#total_beforevat').val(
            totalBeforeVAT.toFixed(2)
        );


        const vatPer =
            parseFloat($('#vat_per').val()) || 0;

        const vatAmount =
            (totalBeforeVAT * vatPer) / 100;


        $('#vat_amount').val(
            vatAmount.toFixed(2)
        );


        const grandTotal =
            totalBeforeVAT + vatAmount;


        $('#grand_total').val(
            grandTotal.toFixed(2)
        );


        let rate =
            parseFloat($('#currency_rate').val()) || 1;


        const convertedTotal =
            grandTotal * rate;


        $('#converted_total').val(
            convertedTotal.toFixed(2)
        );

        $('#converted_total_display').val(
            convertedTotal.toFixed(2)
        );


        updateDrCr(
            subtotal,
            discountAmt,
            otherExpense,
            customsCharge,
            bankCharge,
            vatAmount,
            rate,
            grandTotal
        );
    }


    /* ==========================================
       DR / CR
       ========================================== */

    function updateDrCr(
        subTotal,
        discountAmt,
        otherExpense,
        customsCharge,
        bankCharge,
        vatAmt,
        rate,
        grandTotal
    ) {

        rate = parseFloat(rate) || 1;

        $('#inv_dr_amount0').val(
            (subTotal * rate).toFixed(2)
        );

        $('#inv_dr_amount1').val(
            discountAmt > 0
                ? (-discountAmt * rate).toFixed(2)
                : 0
        );

        $('#inv_dr_amount2').val(
            vatAmt > 0
                ? (vatAmt * rate).toFixed(2)
                : 0
        );

        $('#inv_dr_amount3').val(
            otherExpense > 0
                ? (otherExpense * rate).toFixed(2)
                : 0
        );

        $('#inv_dr_amount4').val(
            customsCharge > 0
                ? (customsCharge * rate).toFixed(2)
                : 0
        );

        $('#inv_dr_amount5').val(
            bankCharge > 0
                ? (bankCharge * rate).toFixed(2)
                : 0
        );

        $('#inv_cr_amount0').val(
            (grandTotal * rate).toFixed(2)
        );
    }


    /* ==========================================
       EDIT CALCULATION
       ========================================== */

    $(document).on(
        'keyup change input',
        '.rec_quantity, .unit_price, .dis_per, .dis_amt, #discount_per, #customs_charge, #bank_charge',
        function () {

            calculateAll();

        }
    );


    /* ==========================================
       QUANTITY VALIDATION
       ========================================== */

    $(document).on(
        'input',
        '.rec_quantity',
        function () {

            const $row =
                $(this).closest('tr');

            const orderedQty =
                parseFloat(
                    $row.find('.qty').val()
                ) || 0;

            const previousQty =
                parseFloat(
                    $row.find('.pre_quantity').val()
                ) || 0;

            const receivedQty =
                parseFloat(
                    $(this).val()
                ) || 0;

            const remaining =
                orderedQty - previousQty;

            const $error =
                $row.find('.text-danger');


            if (receivedQty > remaining) {

                $error
                    .text('❌ Max allowed: ' + remaining)
                    .show();

                $(this).addClass('is-invalid');

            } else {

                $error
                    .text('')
                    .hide();

                $(this).removeClass('is-invalid');

            }

        }
    );


    /* ==========================================
       LOAD PO DETAILS
       ========================================== */

    function refreshDrCrFromFields() {

        updateDrCr(
            parseFloat($('#sub_total').val()) || 0,
            parseFloat($('#discount_amt').val()) || 0,
            parseFloat($('#other_expence').val()) || 0,
            parseFloat($('#customs_charge').val()) || 0,
            parseFloat($('#bank_charge').val()) || 0,
            parseFloat($('#vat_amount').val()) || 0,
            parseFloat($('#currency_rate').val()) || 1,
            parseFloat($('#grand_total').val()) || 0
        );
    }


    function loadPoItems(po_id) {

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url('index.php/Ajax/get_po_items_for_grn'); ?>",
            data: { po_id: po_id },
            success: function (html) {

                $('#po_items_list').html(html);

            }
        });
    }


    function loadPoInfo() {

        const po_id = ($('#po_id').val() || '').trim();

        const po_type =
            $('#po_id option:selected').data('po-type');

        if (po_id === '') {

            $('#po_items_list').html('');
            $('#branch_id, #branch_name, #supplier_id, #supplier_name').val('');

            return;
        }

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url('index.php/Ajax/ajax_get_po_info'); ?>",
            data: {
                po_id: po_id,
                po_type: po_type
            },
            dataType: 'json',
            success: function (msg) {

                if (!msg || !msg.supplier_id) {
                    console.error('No PO info returned.');
                    return;
                }

                const rate =
                    parseFloat(msg.conversion_rate) || 1;

                const grandTotal =
                    parseFloat(msg.grand_total) || 0;

                $('#branch_id').val(msg.branch_id);
                $('#branch_name').val(msg.branch_name);
                $('#supplier_id').val(msg.supplier_id);
                $('#supplier_name').val(
                    msg.supplier_name +
                    (msg.supplier_contact ? ' => ' + msg.supplier_contact : '')
                );

                $('#currency').val(msg.currency || '');
                $('#currency_rate').val(rate);

                $('#sub_total').val(msg.subtotal);
                $('#discount_per').val(msg.discount_percent || 0);
                $('#discount_amt').val(msg.discount || 0);
                $('#other_expence').val(msg.other_charge || 0);
                $('#total_beforevat').val(msg.total_beforevat);
                $('#vat_per').val(msg.vat_percent || 0);
                $('#vat_amount').val(msg.vat_amt || 0);
                $('#grand_total').val(msg.grand_total);

                $('#converted_total, #converted_total_display').val(
                    (grandTotal * rate).toFixed(2)
                );

                loadPoItems(po_id);

                refreshDrCrFromFields();

                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url('index.php/Ajax/ajax_get_supplier_accountId_from_po'); ?>",
                    data: { po_id: po_id },
                    success: function (accid) {

                        $('#inv_creditor0')
                            .val($.trim(accid))
                            .trigger('change');

                    },
                    error: function () {
                        console.error('Error fetching supplier account ID.');
                    }
                });
            },
            error: function () {
                console.error('Error fetching PO info.');
            }
        });
    }


    $('#po_id').on('change', loadPoInfo);


    /* ==========================================
       INITIAL CALCULATION
       ========================================== */

    calculateAll();


    // Preselect PO when redirected from PO creation
    const selected_po_id = <?php echo json_encode(isset($selected_po_id) ? (string) $selected_po_id : ''); ?>;

    if (selected_po_id) {
        $('#po_id').val(selected_po_id).trigger('change');
    }

});


/* ==========================================
   SERIAL NUMBER INPUTS (PO item rows)
   ========================================== */

function test(event) {

    const input = event.target;
    const index = input.dataset.index;
    const quantity = parseInt(input.value) || 0;
    const container =
        document.getElementById('serial_container' + index);

    if (!container) {
        return;
    }

    container.innerHTML = '';

    for (let i = 0; i < quantity; i++) {

        const inputEl = document.createElement('input');

        inputEl.type = 'text';
        inputEl.name = 'serial[' + index + '][]';
        inputEl.className = 'form-control serial-input mt-1';
        inputEl.placeholder = 'Serial ' + (i + 1);
        inputEl.autocomplete = 'off';

        container.appendChild(inputEl);
    }
}


/* ==========================================
   CHECK DEBIT / CREDIT
   ========================================== */

function check_total() {

    let debit_total = 0;

    $('.debit_sum').each(function () {

        debit_total +=
            parseFloat($(this).val()) || 0;

    });


    let credit_total = 0;

    $('.credit_sum').each(function () {

        credit_total +=
            parseFloat($(this).val()) || 0;

    });


    debit_total =
        Number(debit_total.toFixed(2));

    credit_total =
        Number(credit_total.toFixed(2));


    if (debit_total !== credit_total) {

        alert(
            "Both debit total and credit total must match.\n" +
            "Debit: " +
            debit_total.toFixed(2) +
            "\nCredit: " +
            credit_total.toFixed(2)
        );

        return false;
    }

    return true;
}


/* ==========================================
   FORM VALIDATION
   ========================================== */

$(document).ready(function () {

    $('#main').on('submit', function (e) {

        let isValid = true;
        let errorMsg = "";


        if ($('#po_id').val() === '') {

            errorMsg +=
                "• Please select a Purchase Order.\n";

            isValid = false;

        }


        if ($('#branch_id').val() === '') {

            errorMsg +=
                "• Branch information is missing.\n";

            isValid = false;

        }


        if ($('#supplier_id').val() === '') {

            errorMsg +=
                "• Supplier information is missing.\n";

            isValid = false;

        }


        if ($('#warehouse_id').val() === '') {

            errorMsg +=
                "• Please select a Warehouse.\n";

            isValid = false;

        }


        if ($('#grn_date').val() === '') {

            errorMsg +=
                "• Please enter GRN Date.\n";

            isValid = false;

        }


        $('#po_items_list tbody tr').each(function (index) {

            const $row = $(this);

            const receivedQty =
                parseFloat(
                    $row.find('.rec_quantity').val()
                ) || 0;

            const orderedQty =
                parseFloat(
                    $row.find('.qty').val()
                ) || 0;

            const previousQty =
                parseFloat(
                    $row.find('.pre_quantity').val()
                ) || 0;

            const unitPrice =
                parseFloat(
                    $row.find('.unit_price').val()
                ) || 0;


            const remainingQty =
                orderedQty - previousQty;


            if (receivedQty > remainingQty) {

                errorMsg +=
                    "• Row " +
                    (index + 1) +
                    ": Received quantity cannot exceed " +
                    remainingQty +
                    ".\n";

                isValid = false;

            }


            if (receivedQty > 0 && unitPrice <= 0) {

                errorMsg +=
                    "• Row " +
                    (index + 1) +
                    ": Enter valid unit price.\n";

                isValid = false;

            }

        });


        const grandTotal =
            parseFloat(
                $('#grand_total').val()
            ) || 0;


        if (grandTotal <= 0) {

            errorMsg +=
                "• Grand Total must be greater than 0.\n";

            isValid = false;

        }


        if (!isValid) {

            e.preventDefault();

            alert(
                "Please correct the following errors:\n\n" +
                errorMsg
            );

            return false;
        }


        return true;

    });

});
</script>