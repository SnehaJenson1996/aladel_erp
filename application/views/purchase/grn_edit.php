<style>
    .form-control {
        font-size: 13px !important;
    }
</style>

<form id="main" onsubmit="return prepareGrnSubmit();" method="post"
      action="<?php echo base_url().'index.php/Purchase/update_grn_records'; ?>"
      autocomplete="off"
      enctype="multipart/form-data">

    <input type="hidden" name="grn_id" value="<?php echo $grn->grn_id; ?>">

    <div class="form-group" role="main">

        <div class="page-title"></div>
        <div class="clearfix"></div>

        <!-- ================= HEADER ================= -->

        <div class="x_content">
            <div class="well" style="overflow:auto">

                <div class="row mb-3">

                    <div class="col-md-3">
                        <label class="control-label">GRN Code</label>
                        <input type="text"
                               class="form-control"
                               name="grn_code"
                               id="grn_code"
                               readonly
                               value="<?php echo $grn->grn_code; ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="control-label">GRN Date</label>
                        <input type="date"
                               class="form-control"
                               name="grn_date"
                               id="grn_date"
                               value="<?php echo !empty($grn->grn_date) ? date('Y-m-d', strtotime($grn->grn_date)) : ''; ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="control-label">Branch</label>

                        <select class="form-control select2"
                                name="branch_id"
                                id="branch_id"
                                required>

                            <option value="">Select</option>

                            <?php foreach ($branch_records as $b) { ?>

                                <option value="<?php echo $b->branch_id; ?>"
                                    <?php echo ($b->branch_id == $grn->branch_id) ? 'selected' : ''; ?>>

                                    <?php echo $b->branch_name; ?>

                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="control-label">Supplier</label>

                        <select class="form-control select2"
                                name="supplier_id"
                                id="supplier_id"
                                onchange="get_supplier_info()"
                                required>

                            <option value="">Select</option>

                            <?php foreach ($supplier_records as $s) { ?>

                                <option value="<?php echo $s->supplier_id; ?>"
                                    <?php echo ($s->supplier_id == $grn->supplier_id) ? 'selected' : ''; ?>>

                                    <?php echo $s->supplier_name . ' (' . $s->supplier_code . ')'; ?>

                                </option>

                            <?php } ?>

                        </select>
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-md-3">
                        <label class="control-label">Warehouse</label>

                        <select class="form-control select2"
                                name="warehouse_id"
                                id="warehouse_id"
                                required>

                            <option value="">Select warehouse</option>

                            <?php foreach ($warehouse_list as $g) { ?>

                                <option value="<?php echo $g->warehouse_id; ?>"
                                    <?php echo ($g->warehouse_id == $grn->warehouse_id) ? 'selected' : ''; ?>>

                                    <?php echo $g->warehouse_name; ?>

                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="control-label">Supplier Reference</label>

                        <input type="text"
                               class="form-control"
                               name="ref_no"
                               id="ref_no"
                               value="<?php echo htmlspecialchars($grn->ref_no ?? ''); ?>">
                    </div>

                </div>

            </div>
        </div>


        <!-- ================= ITEMS ================= -->

        <div class="x_content">

            <div class="row mb-4">

                <div class="col-md-12" style="overflow:auto;">

                    <table class="table table-bordered table-hover table-sm"
                           id="grn_items_table">

                        <thead class="bg-light">

                            <tr>
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Qty</th>
                                <th>Landing Price</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php
                        $rowIndex = 0;

                        if (!empty($grn_items)) {

                            foreach ($grn_items as $item) {
                        ?>

                            <tr>

                                <td>

                                    <select class="form-control select2"
                                            name="item_id[]"
                                            id="item<?php echo $rowIndex; ?>">

                                        <option value="">Select</option>

                                        <option value="new">
                                            + Add New Product
                                        </option>

                                        <?php foreach ($active_items as $active_item) { ?>

                                            <option value="<?php echo $active_item->item_id; ?>"
                                                <?php echo ($active_item->item_id == $item->item_id) ? 'selected' : ''; ?>>

                                                <?php echo $active_item->item_name; ?>

                                            </option>

                                        <?php } ?>

                                    </select>


                                    <input type="text"
                                           class="form-control mt-1"
                                           name="item_description[]"
                                           id="item_description<?php echo $rowIndex; ?>"
                                           placeholder="Description"
                                           value="<?php echo htmlspecialchars($item->item_description ?? ''); ?>">

                                </td>


                                <td>

                                    <select class="form-control select2"
                                            name="item_unit[]"
                                            id="item_unit<?php echo $rowIndex; ?>">

                                        <option value="">Select</option>

                                        <?php foreach ($active_units as $unit) { ?>

                                            <option value="<?php echo $unit->unit_id; ?>"
                                                <?php echo ($unit->unit_id == $item->item_unit) ? 'selected' : ''; ?>>

                                                <?php echo $unit->unit_name; ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                </td>


                                <td>

                                    <input type="number"
                                           class="form-control item_quantity"
                                           name="item_quantity[]"
                                           id="item_quantity<?php echo $rowIndex; ?>"
                                           min="0"
                                           step="any"
                                           value="<?php echo $item->rec_quantity; ?>"
                                           oninput="syncQty(this)"
                                           required>

                                    <input type="hidden"
                                           class="form-control rec_quantity"
                                           name="rec_quantity[]"
                                           id="rec_quantity<?php echo $rowIndex; ?>"
                                           value="<?php echo $item->rec_quantity; ?>">

                                </td>


                                <td>

                                    <input type="number"
                                           class="form-control landing_price"
                                           name="landing_price[]"
                                           id="landing_price<?php echo $rowIndex; ?>"
                                           min="0"
                                           step="any"
                                           value="<?php echo $item->landing_price; ?>"
                                           oninput="calculateRow(this)">

                                </td>


                                <td>

                                    <input type="number"
                                           class="form-control unit_price"
                                           name="unit_price[]"
                                           id="unit_price<?php echo $rowIndex; ?>"
                                           min="0"
                                           step="any"
                                           value="<?php echo $item->price; ?>"
                                           oninput="calculateRow(this)"
                                           required>

                                </td>


                                <td>

                                    <input type="number"
                                           class="form-control total_price"
                                           name="total_price[]"
                                           id="total_price<?php echo $rowIndex; ?>"
                                           value="<?php echo $item->total; ?>"
                                           readonly>

                                </td>


                                <td>

                                    <a href="#"
                                       class="addRow"
                                       title="Add">

                                        <i class="fa fa-plus-circle text-success"></i>

                                    </a>

                                    <a href="#"
                                       class="deleteRow"
                                       title="Delete">

                                        <i class="fa fa-trash text-danger"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php
                                $rowIndex++;
                            }

                        } else {
                        ?>

                            <tr>

                                <td>

                                    <select class="form-control select2"
                                            name="item_id[]"
                                            id="item0">

                                        <option value="">Select</option>

                                        <option value="new">
                                            + Add New Product
                                        </option>

                                        <?php foreach ($active_items as $item) { ?>

                                            <option value="<?php echo $item->item_id; ?>">
                                                <?php echo $item->item_name; ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                    <input type="text"
                                           class="form-control mt-1"
                                           name="item_description[]"
                                           id="item_description0"
                                           placeholder="Description">

                                </td>

                                <td>

                                    <select class="form-control select2"
                                            name="item_unit[]"
                                            id="item_unit0">

                                        <option value="">Select</option>

                                        <?php foreach ($active_units as $unit) { ?>

                                            <option value="<?php echo $unit->unit_id; ?>">
                                                <?php echo $unit->unit_name; ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </td>

                                <td>

                                    <input type="number"
                                           class="form-control item_quantity"
                                           name="item_quantity[]"
                                           id="item_quantity0"
                                           min="0"
                                           step="any"
                                           oninput="syncQty(this)"
                                           required>

                                    <input type="hidden"
                                           class="form-control rec_quantity"
                                           name="rec_quantity[]"
                                           id="rec_quantity0">

                                </td>

                                <td>
                                    <input type="number"
                                           class="form-control landing_price"
                                           name="landing_price[]"
                                           id="landing_price0"
                                           min="0"
                                           step="any"
                                           oninput="calculateRow(this)">
                                </td>

                                <td>
                                    <input type="number"
                                           class="form-control unit_price"
                                           name="unit_price[]"
                                           id="unit_price0"
                                           min="0"
                                           step="any"
                                           oninput="calculateRow(this)"
                                           required>
                                </td>

                                <td>
                                    <input type="number"
                                           class="form-control total_price"
                                           name="total_price[]"
                                           id="total_price0"
                                           readonly>
                                </td>

                                <td>
                                    <a href="#" class="addRow">
                                        <i class="fa fa-plus-circle text-success"></i>
                                    </a>

                                    <a href="#" class="deleteRow">
                                        <i class="fa fa-trash text-danger"></i>
                                    </a>
                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- ================= TOTALS ================= -->

        <div class="x_content">

            <div class="well" style="overflow:auto">

                <div class="row mb-3 align-items-center">

                    <div class="col-md-2">
                        <label>Sub Total</label>
                    </div>

                    <div class="col-md-2">
                        <input type="text"
                               class="form-control"
                               name="sub_total"
                               id="sub_total"
                               readonly
                               value="<?php echo $grn->sub_total ?? 0; ?>">
                    </div>

                    <div class="col-md-2">
                        <label>Currency</label>
                    </div>

                    <div class="col-md-2">
                        <input type="text"
                               class="form-control"
                               name="currency"
                               id="currency"
                               readonly
                               value="<?php echo $grn->currency ?? ''; ?>">
                    </div>

                    <div class="col-md-2">
                        <label>Conversion Rate</label>
                    </div>

                    <div class="col-md-2">

                        <input type="number"
                               class="form-control"
                               name="currancy_value"
                               id="currency_rate"
                               step="any"
                               value="<?php echo $grn->currency_rate ?? 1; ?>">

                    </div>

                </div>


                <div class="row mb-3 align-items-center">

                    <div class="col-md-2">
                        <label>Discount (%)</label>
                    </div>

                    <div class="col-md-2">

                        <input type="number"
                               class="form-control"
                               name="discount_percent"
                               id="discount_percent"
                               step="any"
                               value="<?php echo $grn->discount_percent ?? 0; ?>">

                    </div>

                    <div class="col-md-2">
                        <label>Discount Amount</label>
                    </div>

                    <div class="col-md-2">

                        <input type="text"
                               class="form-control"
                               name="discount"
                               id="discount"
                               readonly
                               value="<?php echo $grn->discount ?? 0; ?>">

                    </div>

                </div>


                <div class="row mb-3 align-items-center">

                    <div class="col-md-2">
                        <label>Other Expenses</label>
                    </div>

                    <div class="col-md-2">

                        <input type="number"
                               class="form-control"
                               name="other_expence"
                               id="other_expence"
                               step="any"
                               value="<?php echo $grn->other_expence ?? 0; ?>">

                    </div>

                    <div class="col-md-2">
                        <label>Customs Charge</label>
                    </div>

                    <div class="col-md-2">

                        <input type="number"
                               class="form-control"
                               name="customs_charge"
                               id="customs_charge"
                               step="any"
                               value="<?php echo $grn->customs_charge ?? 0; ?>">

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
                               value="<?php echo $grn->bank_charge ?? 0; ?>">

                    </div>

                </div>


                <div class="row mb-3 align-items-center">

                    <div class="col-md-2">
                        <label>VAT (%)</label>
                    </div>

                    <div class="col-md-2">

                        <input type="number"
                               class="form-control"
                               name="vat_per"
                               id="vat_per"
                               step="any"
                               value="<?php echo $grn->vat_percent ?? 0; ?>">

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
                               value="<?php echo $grn->vat_amt ?? 0; ?>">

                    </div>

                </div>


                <div class="row mb-3 align-items-center">

                    <div class="col-md-2">
                        <label>Total Before VAT</label>
                    </div>

                    <div class="col-md-2">

                        <input type="text"
                               class="form-control"
                               name="total_beforevat"
                               id="total_beforevat"
                               readonly
                               value="<?php echo $grn->total_beforevat ?? 0; ?>">

                    </div>

                    <div class="col-md-2">
                        <label>Grand Total</label>
                    </div>

                    <div class="col-md-2">

                        <input type="text"
                               class="form-control"
                               name="grand_total"
                               id="grand_total"
                               readonly
                               value="<?php echo $grn->grand_total ?? 0; ?>">

                    </div>

                    <div class="col-md-2">
                        <label>Converted Total (AED)</label>
                    </div>

                    <div class="col-md-2">

                        <input type="text"
                               class="form-control"
                               id="converted_total_display"
                               readonly
                               value="<?php echo $grn->converted_total ?? 0; ?>">

                    </div>

                </div>

            </div>

        </div>


        <input type="hidden"
               name="converted_total"
               id="converted_total"
               value="<?php echo $grn->converted_total ?? 0; ?>">


        <!-- ================= REMARKS ================= -->

        <div class="row mb-3">

            <div class="col-md-2">
                <label>Remarks</label>
            </div>

            <div class="col-md-6">

                <textarea class="form-control"
                          name="remark"
                          id="remark"><?php echo htmlspecialchars($grn->remark ?? ''); ?></textarea>

            </div>

            <div class="col-md-2">
                <label>Prepared By</label>
            </div>

            <div class="col-md-2">

                <input type="text"
                       class="form-control"
                       name="sales_person"
                       id="sales_person"
                       readonly
                       value="<?php echo $grn->sales_person ?? $this->session->userdata('user_name'); ?>">

            </div>

        </div>


        <!-- ================= ACCOUNT ENTRY ================= -->

        <div class="x_panel">

            <div class="x_title">
                <h5><strong>Purchase Invoice Account Entry</strong></h5>
                <div class="clearfix"></div>
            </div>

            <div class="x_content well" style="overflow:auto">

                <div class="row">

                    <!-- DEBIT -->

                    <div class="col-md-6 col-sm-12 mb-3">

    <div class="x_panel tile">

        <div class="x_title">
            <h6><strong>Debit Purchase (Dr)</strong></h6>
            <div class="clearfix"></div>
        </div>

        <div class="x_content">

            <table class="table table-bordered table-hover table-sm" id="inv_dr_table">

                <thead>
                    <tr>
                        <th width="70%">Account</th>
                        <th>Amount (AED)</th>
                    </tr>
                </thead>

                <tbody id="inv_dr_body">

                    <!-- Purchase -->
                    <tr>
                        <td>
                            <select class="form-control form-control-sm select2"
                                    id="inv_debtor0"
                                    name="inv_debtor[]">

                                <option value="">Select</option>

                                <?php foreach ($sundry_accounts1 as $row) { ?>
                                    <option value="<?php echo $row->account_id; ?>"
                                        <?php if ($row->account_id == 1120) echo 'selected'; ?>>
                                        <?php echo $row->account_name; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   name="inv_dr_amount[]"
                                   id="inv_dr_amount0"
                                   class="form-control form-control-sm debit_sum"
                                   onkeyup="check_total()"
                                   min="0">
                        </td>
                    </tr>


                    <!-- Discount -->
                    <tr>
                        <td>
                            <select class="form-control form-control-sm select2"
                                    id="inv_debtor1"
                                    name="inv_debtor[]">

                                <option value="">Select</option>

                                <?php foreach ($sundry_accounts3 as $row) { ?>
                                    <option value="<?php echo $row->account_id; ?>"
                                        <?php if ($row->account_id == 1122) echo 'selected'; ?>>
                                        <?php echo $row->account_name; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   name="inv_dr_amount[]"
                                   id="inv_dr_amount1"
                                   class="form-control form-control-sm debit_sum"
                                   onkeyup="check_total()">
                        </td>
                    </tr>


                    <!-- VAT -->
                    <tr>
                        <td>
                            <select class="form-control form-control-sm select2"
                                    id="inv_debtor2"
                                    name="inv_debtor[]">

                                <option value="">Select</option>

                                <?php foreach ($sundry_accounts3 as $row) { ?>
                                    <option value="<?php echo $row->account_id; ?>"
                                        <?php if ($row->account_id == 226) echo 'selected'; ?>>
                                        <?php echo $row->account_name; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   name="inv_dr_amount[]"
                                   id="inv_dr_amount2"
                                   class="form-control form-control-sm debit_sum"
                                   min="0"
                                   onkeyup="check_total()">
                        </td>
                    </tr>


                    <!-- Other Expenses -->
                    <tr>
                        <td>
                            <select class="form-control form-control-sm select2"
                                    id="inv_debtor3"
                                    name="inv_debtor[]">

                                <option value="">Select Account</option>

                                <?php foreach ($sundry_accounts3 as $row) { ?>
                                    <option value="<?php echo $row->account_id; ?>"
                                        <?php if ($row->account_id == 1104) echo 'selected'; ?>>
                                        <?php echo $row->account_name; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   name="inv_dr_amount[]"
                                   id="inv_dr_amount3"
                                   class="form-control form-control-sm debit_sum"
                                   value="0.00"
                                   readonly>
                        </td>
                    </tr>


                    <!-- Customs Charge -->
                    <tr>
                        <td>
                            <select class="form-control form-control-sm select2"
                                    id="inv_debtor4"
                                    name="inv_debtor[]">

                                <option value="">Select Account</option>

                                <?php foreach ($sundry_accounts3 as $row) { ?>
                                    <option value="<?php echo $row->account_id; ?>"
                                        <?php if ($row->account_id == 1740) echo 'selected'; ?>>
                                        <?php echo $row->account_name; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   name="inv_dr_amount[]"
                                   id="inv_dr_amount4"
                                   class="form-control form-control-sm debit_sum"
                                   value="0.00"
                                   readonly>
                        </td>
                    </tr>


                    <!-- Bank Charge -->
                    <tr>
                        <td>
                            <select class="form-control form-control-sm select2"
                                    id="inv_debtor5"
                                    name="inv_debtor[]">

                                <option value="">Select Account</option>

                                <?php foreach ($sundry_accounts3 as $row) { ?>
                                    <option value="<?php echo $row->account_id; ?>"
                                        <?php if ($row->account_id == 892) echo 'selected'; ?>>
                                        <?php echo $row->account_name; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   name="inv_dr_amount[]"
                                   id="inv_dr_amount5"
                                   class="form-control form-control-sm debit_sum"
                                   value="0.00"
                                   readonly>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>
    </div>

</div>

                    <!-- CREDIT -->

                    <div class="col-md-6 col-sm-12 mb-3">

                        <div class="x_panel tile">

                            <div class="x_title">
                                <h6><strong>Credit Supplier (Cr)</strong></h6>
                                <div class="clearfix"></div>
                            </div>

                            <div class="x_content">

                                <table class="table table-bordered table-hover table-sm">

                                    <thead class="bg-light">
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
                                                            <?php echo ($row->account_id == ($grn->supplier_account_id ?? 228)) ? 'selected' : ''; ?>>

                                                            <?php echo $row->account_name; ?>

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
                                                       value="<?php echo $grn->converted_total ?? 0; ?>"
                                                       onkeyup="check_total()"
                                                       required
                                                       min="0">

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


        <!-- ================= BUTTON ================= -->

        <div class="row mb-3">

            <div class="col-md-12 text-center">

                <button type="submit"
                        class="btn btn-success">

                    Update

                </button>

            </div>

        </div>

    </div>

</form>


<!-- ================= ADD PRODUCT MODAL ================= -->

<div class="modal fade"
     id="addItemModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Add New Product
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <div class="modal-body"
                 id="addItemModalContent">

                Loading...

            </div>

        </div>

    </div>

</div>


<script>

let rowIndex = <?php echo $rowIndex; ?>;


/* =========================================================
   ITEM INFORMATION
========================================================= */

function get_item_by_id(row_no)
{
    let itemSelects =
        document.querySelectorAll('select[name="item_id[]"]');

    if (!itemSelects[row_no]) {
        return;
    }

    let itemId = itemSelects[row_no].value;

    if (!itemId || itemId === 'new') {

        document.getElementById(
            'item_description' + row_no
        ).value = '';

        document.getElementById(
            'item_unit' + row_no
        ).value = '';

        return;
    }


    $.ajax({

        url: '<?php echo base_url("index.php/Item/get_item_by_id"); ?>',

        type: 'POST',

        data: {
            item_id: itemId
        },

        dataType: 'json',

        success: function(response) {

            $('#item_description' + row_no)
                .val(response.item_description || '');

            $('#item_unit' + row_no)
                .val(response.item_unit || '')
                .trigger('change');

        }

    });
}


/* =========================================================
   QUANTITY
========================================================= */

function syncQty(input)
{
    const row = input.closest('tr');

    const qtyValue =
        parseFloat(input.value) || 0;

    row.querySelector('.rec_quantity').value =
        qtyValue;

    calculateRow(row);
}


/* =========================================================
   ROW CALCULATION
========================================================= */

function calculateRow(element)
{
    const row = element.closest('tr');

    const qty =
        parseFloat(
            row.querySelector('.item_quantity').value
        ) || 0;

    const price =
        parseFloat(
            row.querySelector('.unit_price').value
        ) || 0;

    const total = qty * price;

    row.querySelector('.total_price').value =
        total.toFixed(2);

    calculateAll();
}


/* =========================================================
   ALL CALCULATIONS
========================================================= */

function calculateAll()
{

    let subtotal = 0;

    document
        .querySelectorAll('#grn_items_table tbody tr')
        .forEach(function(row) {

            subtotal +=
                parseFloat(
                    row.querySelector('.total_price').value
                ) || 0;

        });


    $('#sub_total').val(
        subtotal.toFixed(2)
    );


    const discountPer =
        parseFloat(
            $('#discount_percent').val()
        ) || 0;

    const discountAmt =
        (subtotal * discountPer) / 100;


    $('#discount').val(
        discountAmt.toFixed(2)
    );


    const other =
        parseFloat(
            $('#other_expence').val()
        ) || 0;

    const customs =
        parseFloat(
            $('#customs_charge').val()
        ) || 0;

    const bank =
        parseFloat(
            $('#bank_charge').val()
        ) || 0;


    const beforeVat =
        subtotal -
        discountAmt +
        other +
        customs +
        bank;


    $('#total_beforevat').val(
        beforeVat.toFixed(2)
    );


    const vatPer =
        parseFloat(
            $('#vat_per').val()
        ) || 0;

    const vatAmt =
        (beforeVat * vatPer) / 100;


    $('#vat_amount').val(
        vatAmt.toFixed(2)
    );


    const grandTotal =
        beforeVat + vatAmt;


    $('#grand_total').val(
        grandTotal.toFixed(2)
    );


    const rate =
        parseFloat(
            $('#currency_rate').val()
        ) || 1;


    const convertedTotal =
        grandTotal * rate;


    $('#converted_total').val(
        convertedTotal.toFixed(2)
    );


    $('#converted_total_display').val(
        convertedTotal.toFixed(2)
    );


    updateDrCr();
}


/* =========================================================
   DR / CR
========================================================= */

function updateDrCr()
{

    const subtotal =
        parseFloat($('#sub_total').val()) || 0;

    const discountAmt =
        parseFloat($('#discount').val()) || 0;

    const vatAmt =
        parseFloat($('#vat_amount').val()) || 0;

    const grandTotal =
        parseFloat($('#grand_total').val()) || 0;

    const rate =
        parseFloat($('#currency_rate').val()) || 1;

    const otherExpense =
        parseFloat($('#other_expence').val()) || 0;

    const customs =
        parseFloat($('#customs_charge').val()) || 0;

    const bankCharge =
        parseFloat($('#bank_charge').val()) || 0;


    $('#inv_dr_amount0')
        .val((subtotal * rate).toFixed(2));

    $('#inv_dr_amount1')
        .val((discountAmt * rate).toFixed(2));

    $('#inv_dr_amount2')
        .val((vatAmt * rate).toFixed(2));

    $('#inv_dr_amount3')
        .val((otherExpense * rate).toFixed(2));

    $('#inv_dr_amount4')
        .val((customs * rate).toFixed(2));

    $('#inv_dr_amount5')
        .val((bankCharge * rate).toFixed(2));

    $('#inv_cr_amount0')
        .val((grandTotal * rate).toFixed(2));
}


/* =========================================================
   ADD ROW
========================================================= */

function addRow(event)
{

    event.preventDefault();

    const tbody =
        document.querySelector(
            '#grn_items_table tbody'
        );

    const currentIndex =
        rowIndex;

    const newRow =
        document.createElement('tr');


    newRow.innerHTML = `

        <td>

            <select class="form-control select2"
                    name="item_id[]"
                    id="item${currentIndex}">

                <option value="">Select</option>

                <option value="new">
                    + Add New Product
                </option>

                <?php foreach ($active_items as $item) { ?>

                    <option value="<?php echo $item->item_id; ?>">
                        <?php echo $item->item_name; ?>
                    </option>

                <?php } ?>

            </select>

            <input type="text"
                   class="form-control mt-1"
                   name="item_description[]"
                   id="item_description${currentIndex}"
                   placeholder="Description">

        </td>


        <td>

            <select class="form-control select2"
                    name="item_unit[]"
                    id="item_unit${currentIndex}">

                <option value="">Select</option>

                <?php foreach ($active_units as $unit) { ?>

                    <option value="<?php echo $unit->unit_id; ?>">
                        <?php echo $unit->unit_name; ?>
                    </option>

                <?php } ?>

            </select>

        </td>


        <td>

            <input type="number"
                   class="form-control item_quantity"
                   name="item_quantity[]"
                   id="item_quantity${currentIndex}"
                   min="0"
                   step="any"
                   oninput="syncQty(this)">

            <input type="hidden"
                   class="form-control rec_quantity"
                   name="rec_quantity[]"
                   id="rec_quantity${currentIndex}">

        </td>


        <td>

            <input type="number"
                   class="form-control landing_price"
                   name="landing_price[]"
                   id="landing_price${currentIndex}"
                   min="0"
                   step="any"
                   oninput="calculateRow(this)">

        </td>


        <td>

            <input type="number"
                   class="form-control unit_price"
                   name="unit_price[]"
                   id="unit_price${currentIndex}"
                   min="0"
                   step="any"
                   oninput="calculateRow(this)">

        </td>


        <td>

            <input type="number"
                   class="form-control total_price"
                   name="total_price[]"
                   id="total_price${currentIndex}"
                   readonly>

        </td>


        <td>

            <a href="#"
               class="addRow">

                <i class="fa fa-plus-circle text-success"></i>

            </a>

            <a href="#"
               class="deleteRow">

                <i class="fa fa-trash text-danger"></i>

            </a>

        </td>
    `;


    tbody.appendChild(newRow);


    $(newRow)
        .find('.select2')
        .select2({
            width: '100%',
            placeholder: 'Select',
            allowClear: true
        });


    rowIndex++;
}


/* =========================================================
   DELETE ROW
========================================================= */

function deleteRow(event)
{

    event.preventDefault();

    const rows =
        document.querySelectorAll(
            '#grn_items_table tbody tr'
        );


    if (rows.length <= 1) {
        return;
    }


    event.target
        .closest('tr')
        .remove();


    calculateAll();
}


/* =========================================================
   SUPPLIER INFORMATION
========================================================= */

function get_supplier_info()
{

    const supplier_id =
        $('#supplier_id').val();


    if (supplier_id === '') {

        $('#currency').val('');

        $('#inv_creditor0')
            .val('')
            .trigger('change');

        return;
    }


    $.ajax({

        type: "POST",

        url:
            "<?php echo base_url('index.php/Ajax/ajax_get_supplier_info'); ?>",

        data: {
            supplier_id: supplier_id
        },

        dataType: "json",

        success: function(result) {

            const currency =
                (result.currency_abbr || 'AED')
                    .trim()
                    .toUpperCase();


            $('#currency').val(currency);


            if (currency === 'AED') {

                $('#currency_rate')
                    .val('1')
                    .prop('readonly', true);

            } else {

                $('#currency_rate')
                    .prop('readonly', false);

            }


            calculateAll();
        }

    });


    $.ajax({

        type: "POST",

        url:
            "<?php echo base_url('index.php/Ajax/ajax_get_supplier_account_id'); ?>",

        data: {
            supplier_id: supplier_id
        },

        dataType: "json",

        success: function(result) {

            if (result.account_id) {

                $('#inv_creditor0')
                    .val(result.account_id)
                    .trigger('change');

            }

        }

    });

}


/* =========================================================
   SUBMIT
========================================================= */

function prepareGrnSubmit()
{

    document
        .querySelectorAll('.item_quantity')
        .forEach(function(input, index) {

            const value =
                parseFloat(input.value) || 0;

            document
                .querySelectorAll('.rec_quantity')[index]
                .value = value;

        });


    calculateAll();


    return check_total();
}


/* =========================================================
   CHECK DR / CR
========================================================= */

function check_total()
{

    let debit_total = 0;

    $('.debit_sum').each(function() {

       if ($(this).attr('id') === 'inv_dr_amount1') {
    debit_total -= parseFloat($(this).val()) || 0;
} else {
    debit_total += parseFloat($(this).val()) || 0;
}

    });


    let credit_total = 0;

    $('.credit_sum').each(function() {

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


/* =========================================================
   EVENTS
========================================================= */

document.addEventListener(
    'click',
    function(event) {

        if (event.target.closest('.addRow')) {
            addRow(event);
        }

        if (event.target.closest('.deleteRow')) {
            deleteRow(event);
        }

    }
);


document.addEventListener(
    'input',
    function(event) {

        if (
            event.target.matches(
                '#discount_percent, ' +
                '#other_expence, ' +
                '#customs_charge, ' +
                '#bank_charge, ' +
                '#vat_per, ' +
                '#currency_rate'
            )
        ) {

            calculateAll();

        }

    }
);


/* =========================================================
   SELECT2 + ITEM CHANGE
========================================================= */

$(document).ready(function() {


    $('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });


    $(document).on(
        'change',
        'select[name="item_id[]"]',
        function() {

            const currentSelect =
                $(this);

            const selectedValue =
                currentSelect.val();

            const selectId =
                currentSelect.attr('id');


            const rowNo =
                selectId
                    ? selectId.replace('item', '')
                    : '';


            /* ADD NEW PRODUCT */

            if (selectedValue === 'new') {

                $('#addItemModal')
                    .data(
                        'currentSelect',
                        currentSelect
                    );


                $.ajax({

                    url:
                        '<?= base_url("index.php/Item/add_item_form") ?>',

                    type: 'GET',

                    success: function(html) {

                        $('#addItemModalContent')
                            .html(html);


                        $('#addItemModal')
                            .modal('show');


                        $('#addItemModalContent')
                            .find('#addItemForm')
                            .off('submit')
                            .on(
                                'submit',
                                function(e) {

                                    e.preventDefault();


                                    const selectedProductDropdown =
                                        $('#addItemModal')
                                            .data(
                                                'currentSelect'
                                            );


                                    const formData =
                                        new FormData(this);


                                    $.ajax({

                                        url:
                                            $(this).attr('action'),

                                        type: 'POST',

                                        data: formData,

                                        processData: false,

                                        contentType: false,

                                        dataType: 'json',

                                        success:
                                            function(response) {

                                            if (
                                                response.status ===
                                                'success'
                                            ) {

                                                $('#addItemModal')
                                                    .modal('hide');


                                                if (
                                                    selectedProductDropdown &&
                                                    selectedProductDropdown.length
                                                ) {

                                                    selectedProductDropdown
                                                        .append(
                                                            $('<option>', {
                                                                value:
                                                                    response.item_id,
                                                                text:
                                                                    response.item_name
                                                            })
                                                        );


                                                    selectedProductDropdown
                                                        .val(
                                                            response.item_id
                                                        )
                                                        .trigger(
                                                            'change'
                                                        );

                                                }

                                            } else {

                                                alert(
                                                    response.message ||
                                                    'Unable to save item.'
                                                );

                                            }

                                        },

                                        error:
                                            function(xhr) {

                                            console.error(
                                                xhr.responseText
                                            );

                                            alert(
                                                'Item save failed.'
                                            );

                                        }

                                    });

                                }
                            );

                    }

                });


                currentSelect
                    .val('')
                    .trigger('change.select2');


                return;
            }


            /* EXISTING PRODUCT */

            if (
                selectedValue !== '' &&
                rowNo !== ''
            ) {

                get_item_by_id(rowNo);

            }

        }
    );


    /* Initial calculation */

    calculateAll();

});

$(document).ready(function () {

    // Load saved supplier information and supplier account
    get_supplier_info();

});

function prepareGrnSubmit()
{
    document.querySelectorAll('.item_quantity').forEach(function(input, index) {

        const value = parseFloat(input.value) || 0;

        document.querySelectorAll('.rec_quantity')[index].value = value;

    });

    calculateAll();

    if (!check_total()) {
        return false;
    }

    const grnId = $('input[name="grn_id"]').val();

    let proceed = false;

    $.ajax({
        url: "<?php echo base_url('index.php/Purchase/check_grn_payment'); ?>",
        type: "POST",
        data: {
            grn_id: grnId
        },
        dataType: "json",
        async: false,

        success: function(response) {

            if (response.exists) {

                proceed = confirm(
                    "Payment entry is already created against this GRN.\n\n" +
                    "Do you want to continue with the edit?"
                );

            } else {

                proceed = true;

            }
        }
    });

    return proceed;
}

</script>