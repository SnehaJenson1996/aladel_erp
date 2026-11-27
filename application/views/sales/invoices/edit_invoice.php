<form class="form-horizontal"
      id="direct_invoice_edit_form"
      method="post"
      action="<?= base_url('index.php/Sales/update_invoice') ?>"
       onsubmit="return prepareInvoiceSubmit();">

    <input type="hidden"
           name="invoice_id"
           value="<?= $invoice['invoice_id'] ?>">

    <input type="hidden"
           name="invoice_status"
           id="invoice_status"
           value="">
    <div class="x_panel">
        <div class="x_title">
        </div>

        <div class="x_content">

            <!-- ================= BASIC INFO ================= -->
            <div class="row">
                <div class="col-md-4">
                    <label>Invoice Code</label>
                   <input type="text"
       name="invoice_code"
       class="form-control"
       value="<?= htmlspecialchars($invoice['invoice_code']) ?>"
       readonly>
                </div>

                <div class="col-md-4">
                    <label>Invoice Date</label>
                    <input type="date" name="invoice_date"
                        value="<?= $invoice['invoice_date'] ?>"
                        class="form-control">
                </div>

               <div class="col-md-4">
    <label>Customer</label>

    <select name="customer_id"
            id="customer_id"
            class="form-control select2"
            required>
        <option value="">Select Customer</option>

        <?php foreach ($customers as $customer) { ?>
            <option value="<?= $customer->customer_id ?>"
                <?= ($invoice['invoice_customer'] == $customer->customer_id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($customer->customer_name) ?>
            </option>
        <?php } ?>
    </select>
</div>
            </div>

              <div class="row mb-3">
    <div class="col-md-6">
        <label>Branch</label>
        <select name="branch_id" id="branch_id" class="form-control select2" required>
            <option value="">--Select Branch--</option>

            <?php foreach ($branch_list as $branch) { ?>
                <option value="<?= $branch->branch_id ?>"
                    <?= ($invoice['branch_id'] == $branch->branch_id) ? 'selected' : '' ?>>
                    <?= $branch->branch_name ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-6">
        <label>Select warehouse</label>
        <select class="form-control" name="warehouse_id" id="warehouse_id" required>
            <option value="">Select warehouse</option>

            <?php foreach ($warehouse_list as $g) { ?>
                <option value="<?= $g->warehouse_id ?>"
                    <?= ($invoice['warehouse_id'] == $g->warehouse_id) ? 'selected' : '' ?>>
                    <?= $g->warehouse_name ?>
                </option>
            <?php } ?>
        </select>
    </div>
</div>

            <hr>
<div id="stock_error"></div>
            <!-- ================= PRODUCTS (VIEW ONLY) ================= -->
            <h5>Invoice Items</h5>
            <table class="table table-striped table-bordered"
       id="direct_invoice_table">

    <thead>
        <tr>
            <th style="width:20%">Product</th>
            <th style="width:20%">Description</th>
            <th style="width:10%">Unit</th>
            <th style="width:10%">Quantity</th>
            <th style="width:10%">Unit Price</th>
            <th style="width:10%">Discount</th>
            <th style="width:15%">Total</th>
            <th style="width:5%">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($invoice_products as $p) { ?>

        <tr>

            <td>

                <select name="product_id[]"
                        class="form-control product_select select2"
                        required>

                    <option value="">--Select Product--</option>

                    <?php foreach ($products as $prod) { ?>

                        <option value="<?= $prod->item_id ?>"
                            data-unit="<?= $prod->unit_name ?>"
                            data-price="<?= $prod->unit_price ?>"
                            data-item_description="<?= htmlspecialchars($prod->item_description) ?>"
                            <?= ($p['product_id'] == $prod->item_id) ? 'selected' : '' ?>>

                            <?= $prod->item_name ?>
                            (<?= $prod->item_code ?>)

                        </option>

                    <?php } ?>

                </select>

            </td>

            <td>
                <textarea name="product_desc[]" class="form-control product_desc" rows="3" style="min-width:260px;resize:vertical;"><?= htmlspecialchars($p['product_description']) ?></textarea>
            </td>

<td>
    <select name="unit[]" class="form-control unit_select select2">

        <option value="">Select Unit</option>

        <?php
        // Get the saved unit ID
        $saved_unit_id = isset($p['unit_id']) ? $p['unit_id'] : '';

        // If unit_id is not stored, use the product's unit
        if (empty($saved_unit_id)) {
            foreach ($products as $prod) {
                if ($p['product_id'] == $prod->item_id) {
                    $saved_unit_name = $prod->unit_name;
                    break;
                }
            }

            foreach ($active_units as $unit) {
                if ($unit->unit_name == $saved_unit_name) {
                    $saved_unit_id = $unit->unit_id;
                    break;
                }
            }
        }
        ?>

        <?php foreach ($active_units as $unit) { ?>

            <option value="<?= $unit->unit_id ?>"
                <?= ((string)$saved_unit_id === (string)$unit->unit_id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($unit->unit_name) ?>
            </option>

        <?php } ?>

    </select>
</td>

            <td>

                <input type="number"
                       name="quantity[]"
                       class="form-control qty"
                       value="<?= $p['deliver_quantity'] ?>"
                       min="1"
                       step="any">

            </td>

            <td>

                <input type="text"
                       name="unit_price[]"
                       class="form-control unit_price"
                       value="<?= $p['unit_price'] ?>">

            </td>

            <td>

                <input type="text"
                       name="discount[]"
                       class="form-control discount"
                       value="<?= $p['discount_amount'] ?>">

            </td>

            <td>

                <input type="text"
                       name="total[]"
                       class="form-control total"
                       value="<?= $p['total_amount'] ?>"
                       readonly>

            </td>

            <td>

                <button type="button"
                        class="btn-danger removeProductRow">
                    🗑
                </button>

            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>

<button type="button"
        class="btn btn-secondary"
        id="add_row">

    Add Product

</button>
           <!-- ================= TOTALS ================= -->

<div class="row mb-3">

    <!-- Sub Total -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Sub Total</label>
        <input type="text"
               class="form-control"
               name="sub_total"
               id="sub_total"
               value="<?= htmlspecialchars($invoice['sub_total'] ?? '') ?>"
               readonly>
    </div>

    <!-- Discount % -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Discount %</label>
        <input type="text"
               class="form-control add_discount"
               name="add_discount_per"
               value="<?= htmlspecialchars($invoice['discount_percentage'] ?? '0') ?>">
    </div>

    <!-- Discount Amount -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Discount Amt</label>
        <input type="text"
               class="form-control add_discount_amount"
               name="add_discount_amt"
               value="<?= htmlspecialchars($invoice['discount_amount'] ?? '0') ?>">
    </div>

    <!-- Payment / Advance -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Payment / Advance Received</label>
        <input type="text"
               class="form-control"
               name="inv_advance_amt"
               id="inv_advance_amt"
               value="<?= htmlspecialchars($invoice['advance_amount'] ?? '0') ?>"
               placeholder="0.00">
    </div>

</div>


<div class="row mb-3">

    <!-- Advance Description -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Advance Description</label>
        <textarea class="form-control"
                  name="inv_advance_desc"
                  id="inv_advance_desc"
                  rows="2"><?= htmlspecialchars($invoice['advance_desc'] ?? '') ?></textarea>
    </div>

    <!-- Retention -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Retention</label>
        <input type="text"
               class="form-control"
               name="inv_retention_amt"
               id="inv_retention_amt"
               value="<?= htmlspecialchars($invoice['retention_amount'] ?? '0') ?>"
               placeholder="0.00">
    </div>

    <!-- Retention Description -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Retention Description</label>
        <textarea class="form-control"
                  name="inv_retention_desc"
                  id="inv_retention_desc"
                  rows="2"><?= htmlspecialchars($invoice['retention_desc'] ?? '') ?></textarea>
    </div>

    <!-- Total Before VAT -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Total before VAT</label>
        <input type="text"
               class="form-control total_before_vat"
               name="total_before_vat"
               id="total_before_vat"
               value="<?= htmlspecialchars($invoice['total_beforevat'] ?? '') ?>"
               readonly>
    </div>

</div>


<div class="row mb-3">

    <!-- VAT % -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>VAT %</label>
        <input type="text"
               class="form-control"
               name="vat_per"
               id="vat_per"
               value="<?= htmlspecialchars($invoice['vat_percentage'] ?? '5') ?>">
    </div>

    <!-- VAT Amount -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>VAT Amt</label>
        <input type="text"
               class="form-control"
               name="vat_amount"
               id="vat_amount"
               value="<?= htmlspecialchars($invoice['vat_amount'] ?? '') ?>"
               readonly>
    </div>

    <!-- Grand Total -->
    <div class="col-md-3 col-sm-6 mb-2">
        <label>Grand Total</label>
        <input type="text"
               class="form-control"
               name="grand_total"
               id="grand_total"
               value="<?= htmlspecialchars($invoice['grand_total'] ?? '') ?>"
               readonly>
    </div>

</div>


<!-- Remarks -->

<div class="row mb-3">

    <div class="col-md-12">

        <label>Remarks</label>

        <textarea class="form-control"
                  name="remarks"
                  rows="3"><?= htmlspecialchars($invoice['remark'] ?? '') ?></textarea>

    </div>

</div>

<div class="row mb-3">
    <div class="col-md-12">
        <label>Declaration</label>
        <textarea class="form-control" name="declaration" rows="3"><?= htmlspecialchars(!empty($invoice['declaration']) ? $invoice['declaration'] : 'We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.') ?></textarea>
    </div>
</div>

 <div class="x_content well mt-4">
        <h5><strong>Sales Invoice Account Entry</strong></h5>

        <div class="row mt-3">
          <!-- Debit Table -->
          <div class="col-md-6 col-sm-12">
            <label class="control-label"><strong>Debit Customer (Dr)</strong></label>
            <table class="table table-bordered table-hover" id="inv_dr_table">
              <thead>
                <tr>
                  <th>Account</th>
                  <th>Amount (AED)</th>
                </tr>
              </thead>
              <tbody id="inv_dr_body">
                <tr id="inv_dr_addr0">
                  <td>
                    <select class="form-control select2" id="inv_debtor0" name="inv_debtor[]">
                      <option value="">Select</option>
                      <?php foreach ($sundry_accounts1 as $row) { ?>
                        <!-- <option <?php //if ($row->account_id == 1125) echo 'selected'; 
                                      ?>  -->
                        <option value="<?php echo $row->account_id; ?>">
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.001" name="inv_dr_amount[]" id="inv_dr_amount0"
                      class="form-control debit_sum" min="0">
                  </td>
                </tr>
                <tr id="inv_dr_addr1"></tr>
              </tbody>
            </table>
          </div>

          <!-- Credit Table -->
          <div class="col-md-6 col-sm-12">
            <label class="control-label"><strong>Credit Account (Cr)</strong></label>
            <table class="table table-bordered table-hover" id="inv_cr_table" style="table-layout: fixed; width: 100%;">
              <thead>
                <tr>
                  <th style="width: 60%;">Account</th>
                  <th style="width: 30%;">Amount (AED)</th>
                  <th style="width: 10%; white-space: nowrap;">
                    <a id="inv_cr_add_row" title="Add" class="btn btn-sm bg-orange">
                      <span class="fa fa-plus"></span>
                    </a>
                  </th>
                </tr>
              </thead>
              <tbody id="inv_cr_body">
                <tr id="inv_cr_addr0">
                  <td>
                    <select class="form-control select2" id="inv_creditor0" name="inv_creditor[]">
                      <option value="">Select</option>
                      <?php foreach ($sundry_accounts2 as $row) { ?>
                        <option <?php if ($row->account_id == 1125) echo 'selected'; ?>
                          value="<?php echo $row->account_id; ?>">
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.001" name="inv_cr_amount[]" id="inv_cr_amount0"
                      class="form-control credit_sum" min="0">
                  </td>
                  <td>
                    <a title="Delete" onclick="remove_row_inv_cr(0)" class="btn btn-xs bg-orange">
                      <span class="fa fa-trash"></span>
                    </a>
                  </td>
                </tr>

                <tr id="inv_cr_addr1">
                  <td>
                    <select class="form-control select2" id="inv_creditor1" name="inv_creditor[]">
                      <option value="">Select</option>
                      <?php foreach ($sundry_accounts3 as $row) { ?>
                        <option <?php if ($row->account_id == 228) echo 'selected'; ?>
                          value="<?php echo $row->account_id; ?>">
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.001" name="inv_cr_amount[]" id="inv_cr_amount1"
                      class="form-control credit_sum" min="0">
                  </td>
                  <td>
                    <a title="Delete" onclick="remove_row_inv_cr(1)" class="btn btn-xs bg-orange">
                      <span class="fa fa-trash"></span>
                    </a>
                  </td>
                </tr>

                <tr id="inv_cr_addr2">
                  <td>
                    <select class="form-control select2" id="inv_creditor2" name="inv_creditor[]">
                      <option value="">Select</option>
                      <?php foreach ($sundry_accounts3 as $row) { ?>
                        <option <?php if ($row->account_id == 1122) echo 'selected'; ?>
                          value="<?php echo $row->account_id; ?>">
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.001" name="inv_cr_amount[]" id="inv_cr_amount2"
                      class="form-control credit_sum" min="0">
                  </td>
                  <td>
                    <a title="Delete" onclick="remove_row_inv_cr(2)" class="btn btn-xs bg-orange">
                      <span class="fa fa-trash"></span>
                    </a>
                  </td>
                </tr>
                
                <tr id="inv_cr_addr3">
                  <td>
                    <select class="form-control select2" id="inv_creditor3" name="inv_creditor[]">
                      <option value="">Select Retention Receivable Account</option>
                      <?php foreach ($sundry_accounts3 as $row) { ?>
                        <option <?php if ($row->account_id == 694) echo 'selected'; ?>
                          value="<?php echo $row->account_id; ?>">
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.001" name="inv_cr_amount[]" id="inv_cr_amount3"
                      class="form-control credit_sum" min="0">
                  </td>
                  <td>
                    <a title="Delete" onclick="remove_row_inv_cr(3)" class="btn btn-xs bg-orange">
                      <span class="fa fa-trash"></span>
                    </a>
                  </td>
                </tr>            
                <tr id="inv_cr_addr4">
                  <td>
                    <select class="form-control select2" id="inv_creditor4" name="inv_creditor[]">
                      <option value="">Select Advance Received Account</option>
                      <?php foreach ($sundry_accounts3 as $row) { ?>
                        <option <?php if ($row->account_id == 694) echo 'selected'; ?>
                          value="<?php echo $row->account_id; ?>">
                          <?php echo $row->account_name; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" step="0.001" name="inv_cr_amount[]" id="inv_cr_amount4"
                      class="form-control credit_sum" min="0">
                  </td>
                  <td>
                    <a title="Delete" onclick="remove_row_inv_cr(4)" class="btn btn-xs bg-orange">
                      <span class="fa fa-trash"></span>
                    </a>
                  </td>
                </tr>          
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <input type="hidden" name="direct_invoice" value="1">

            <!-- ================= EDITABLE FIELDS ================= -->
            <div class="row">
                <div class="col-md-6">
                    <label>Payment Term</label>
                    <textarea name="payment_term" class="form-control"><?= $invoice['payment_term'] ?></textarea>
                </div>

                <div class="col-md-6">
                    <label>Delivery Term</label>
                    <textarea name="delivery_term" class="form-control"><?= $invoice['delivery_term'] ?></textarea>
                </div>
            </div>

            <div class="row" style="margin-top:10px;">
                <div class="col-md-6">
                    <label>Validity</label>
                    <input type="text" name="validity"
                        value="<?= $invoice['validity'] ?>"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Remarks</label>
                    <textarea name="remark" class="form-control"><?= $invoice['remark'] ?></textarea>
                </div>
            </div>

            <hr>
            <div class="row mt-3">
                <div class="col-md-6">
                    <!-- Employee Name -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">Prepared By:</label>
                        <div class="col-md-6 col-sm-6 ">
                        <select class="form-control select2" 
                            id="employee_prepared" name="employee_prepared" required>
                            <option value="">Select</option>
                            <?php foreach ($employees as $s) { ?>
                            <option value="<?php echo $s->employee_id  ?>" <?= ($invoice['prepared_by'] == $s->employee_id) ? 'selected' : '' ?>><?php echo $s->user_code . ' ' . $s->employee_name; ?></option>
                            <?php } ?>
                        </select>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-6">
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">Received By:</label>
                        <div class="col-md-6 col-sm-6 ">
                        <select class="form-control select2" 
                            id="employee_received" name="employee_received" required>
                            <option value="">Select</option>
                            <?php foreach ($employees as $s) { ?>
                            <option value="<?php echo $s->employee_id  ?>" <?= ($invoice['received_by'] == $s->employee_id) ? 'selected' : '' ?>><?php echo $s->user_code . ' ' . $s->employee_name; ?></option>
                            <?php } ?>
                        </select>
                        </div>
                    </div>
                </div>       -->
            </div>
            <hr>
            <!-- ================= ACTION BUTTONS ================= -->
         <!-- ================= ACTION BUTTONS ================= -->
<div class="text-right">

    <button type="submit"
            name="action"
            value="update"
            class="btn btn-success">
        Update
    </button>

    <a href="<?= base_url('index.php/Sales/list_invoices') ?>"
       class="btn btn-secondary">
        Cancel
    </a>

</div>
        </div>
    </div>

</form>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
// Rich-text editor for invoice item descriptions
function descInit(ta) {
    if (!ta || typeof CKEDITOR === 'undefined') return;
    if (!ta.id) ta.id = 'inv_desc_' + Math.random().toString(36).slice(2, 9);
    if (CKEDITOR.instances[ta.id]) return;
    CKEDITOR.replace(ta.id, {
        toolbar: [
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList'] }
        ],
        height: 110
    });
}
function descSet($row, val) {
    var ta = $row.find('textarea.product_desc')[0];
    if (!ta) return;
    var ed = (typeof CKEDITOR !== 'undefined' && ta.id) ? CKEDITOR.instances[ta.id] : null;
    if (ed) { ed.setData(val || ''); } else { $(ta).val(val || ''); }
}
function descSync() {
    if (typeof CKEDITOR === 'undefined') return;
    for (var k in CKEDITOR.instances) { try { CKEDITOR.instances[k].updateElement(); } catch (e) {} }
}
$(function () { $('textarea.product_desc').each(function () { descInit(this); }); });
</script>
<script>

  

$('#add_row').click(function () {

    var row = `
        <tr>
            <td>
               

        <select name="product_id[]"
        class="form-control product_select select2"
        required>

    <option value="">--Select Product--</option>


    <?php foreach ($products as $prod) { ?>
    <option value="<?= $prod->item_id ?>"
            data-unit="<?= htmlspecialchars($prod->unit_name ?? '', ENT_QUOTES) ?>"
            data-price="<?= $prod->unit_price ?? 0 ?>"
            data-item_description="<?= htmlspecialchars($prod->item_description ?? '', ENT_QUOTES) ?>">
        <?= htmlspecialchars($prod->item_name) ?>
        (<?= htmlspecialchars($prod->item_code) ?>)
    </option>
<?php } ?>

</select>            </td>

            <td>
                <textarea name="product_desc[]" class="form-control product_desc" rows="3" style="min-width:260px;resize:vertical;"></textarea>
            </td>

            <td>
                <select name="unit[]"
                        class="form-control unit_select select2">

                    <option value="">Select Unit</option>

                    <?php foreach ($active_units as $unit) { ?>
                        <option value="<?= $unit->unit_id ?>">
                            <?= htmlspecialchars($unit->unit_name) ?>
                        </option>
                    <?php } ?>

                </select>
            </td>

            <td>
                <input type="number"
                       name="quantity[]"
                       class="form-control qty"
                       value="1"
                       min="1"
                       step="any">
            </td>

            <td>
                <input type="text"
                       name="unit_price[]"
                       class="form-control unit_price"
                       value="0">
            </td>

            <td>
                <input type="text"
                       name="discount[]"
                       class="form-control discount"
                       value="0">
            </td>

            <td>
                <input type="text"
                       name="total[]"
                       class="form-control total"
                       value="0"
                       readonly>
            </td>

            <td>
                <button type="button"
                        class="btn btn-danger removeProductRow">
                    🗑
                </button>
            </td>
        </tr>
    `;

   $('#direct_invoice_table tbody').append(row);
   var $newRow = $('#direct_invoice_table tbody tr:last');
   descInit($newRow.find('textarea.product_desc')[0]);

$newRow.find('.product_select').select2({
    placeholder: '--Select Product--',
    allowClear: true,
    width: '100%'
});


$newRow.find('.product_select').on('select2:select', function (e) {


    var row = $(this).closest('tr');
    var selected = $(this).find('option:selected');

    var description = selected.attr('data-item_description') || '';
    var unitName = selected.attr('data-unit') || '';
    var price = parseFloat(selected.attr('data-price')) || 0;

    descSet(row, description);
    row.find('.qty').val(1);
    row.find('.unit_price').val(price.toFixed(2));
    row.find('.discount').val(0);

    var unitSelect = row.find('.unit_select');

    unitSelect.find('option').each(function () {
        if ($.trim($(this).text()) === $.trim(unitName)) {
            unitSelect.val($(this).val()).trigger('change');
            return false;
        }
    });

    calculateRowTotal(row);
    checkProductStock(row);
});

$newRow.find('.unit_select').select2({
    placeholder: 'Select Unit',
    allowClear: true,
    width: '100%'
});



calculateInvoiceTotals();
});
$(document).on('click', '.removeProductRow', function () {

    $(this).closest('tr').remove();
        calculateInvoiceTotals();


});



// Function to calculate row total
  function calculateRowTotal(row) {
    let qty = parseFloat(row.find('.qty').val()) || 0;
    let price = parseFloat(row.find('.unit_price').val()) || 0;
    let discount = parseFloat(row.find('.discount').val()) || 0;

    // Total for this row after discount
    let total = (qty * price) - discount;
    row.find('.total').val(total.toFixed(2));

    // Recalculate invoice totals
    calculateInvoiceTotals();
  }

  // Function to calculate invoice totals
  function calculateInvoiceTotals(sourceField) {
    let subTotal = 0;

    $('#direct_invoice_table tbody tr').each(function() {
      let rowTotal = parseFloat($(this).find('.total').val()) || 0;
      subTotal += rowTotal;
    });

    $('input[name="sub_total"]').val(subTotal.toFixed(2));

    let $discountPer = $('input[name="add_discount_per"]');
    let $discountAmt = $('input[name="add_discount_amt"]');
    let discount_per = parseFloat($discountPer.val()) || 0;
    let discount_amt = 0;

    if (sourceField && sourceField.attr('name') === 'add_discount_amt') {
      discount_amt = parseFloat($discountAmt.val()) || 0;
      discount_per = subTotal > 0 ? (discount_amt / subTotal) * 100 : 0;
      $discountPer.val(discount_per.toFixed(2));
    } else {
      discount_per = parseFloat($discountPer.val()) || 0;
      discount_amt = subTotal * discount_per / 100;
      $discountAmt.val(discount_amt.toFixed(2));
    }

    let advance_amt = parseFloat($('input[name="inv_advance_amt"]').val()) || 0;
    let retention_amt = parseFloat($('input[name="inv_retention_amt"]').val()) || 0;
    if (advance_amt < 0) advance_amt = 0;
    if (retention_amt < 0) retention_amt = 0;

    let total_before_vat = subTotal - discount_amt - advance_amt - retention_amt;
    if (total_before_vat < 0) total_before_vat = 0;
    $('input[name="total_before_vat"]').val(total_before_vat.toFixed(2));
    // VAT
    let vat_per = parseFloat($('input[name="vat_per"]').val()) || 0;
    let vat_amt = (total_before_vat) * vat_per / 100;
    $('input[name="vat_amount"]').val(vat_amt.toFixed(2));

    // Grand total
    let grand_total = total_before_vat + vat_amt;
    $('input[name="grand_total"]').val(grand_total.toFixed(2));

    ///Accounts data  qtn_customer
    $("#inv_dr_amount0").val(grand_total || '');
    $("#inv_cr_amount0").val(subTotal || '');
    $("#inv_cr_amount1").val(vat_amt || '');
    $("#inv_cr_amount2").val(discount_amt || '');
    $("#inv_cr_amount3").val(retention_amt || '');
    $("#inv_cr_amount4").val(advance_amt || '');    
  }

  // Recalculate row total when quantity or row discount changes
  $(document).on('input', '.qty, .discount, .unit_price', function() {
    let row = $(this).closest('tr');
    calculateRowTotal(row);
  });

  $(document).on('input', 'input[name="add_discount_amt"]', function() {
    calculateInvoiceTotals($(this));
  });

  $(document).on('input', 'input[name="add_discount_per"]', function() {
    calculateInvoiceTotals($(this));
  });

$(document).ready(function () {

    // ==============================
    // SELECT2 INITIALIZATION
    // ==============================
    $('.select2').select2({
        placeholder: 'Select',
        allowClear: true,
        width: '100%'
    });


    // ==============================
    // GET SAVED INVOICE VALUES
    // ==============================
    let subTotal = parseFloat('<?= $invoice['sub_total'] ?? 0 ?>') || 0;
    let discountAmt = parseFloat('<?= $invoice['discount_amount'] ?? 0 ?>') || 0;
    let advanceAmt = parseFloat('<?= $invoice['advance_amount'] ?? 0 ?>') || 0;
    let retentionAmt = parseFloat('<?= $invoice['retention_amount'] ?? 0 ?>') || 0;
    let vatAmt = parseFloat('<?= $invoice['vat_amount'] ?? 0 ?>') || 0;
    let grandTotal = parseFloat('<?= $invoice['grand_total'] ?? 0 ?>') || 0;


    // ==============================
    // ACCOUNT ENTRY DEFAULT VALUES
    // ==============================

    // Debit Customer
    $('#inv_dr_amount0').val(grandTotal.toFixed(2));

    // Credit Sales
    $('#inv_cr_amount0').val(subTotal.toFixed(2));

    // Credit VAT
    $('#inv_cr_amount1').val(vatAmt.toFixed(2));

    // Credit Discount
    $('#inv_cr_amount2').val(discountAmt.toFixed(2));

    // Credit Retention
    $('#inv_cr_amount3').val(retentionAmt.toFixed(2));

    // Credit Advance
    $('#inv_cr_amount4').val(advanceAmt.toFixed(2));


    // ==============================
    // CUSTOMER ACCOUNT ON EDIT
    // ==============================

    let customer_id = '<?= $invoice['invoice_customer'] ?? '' ?>';

    if (customer_id) {

        $.ajax({
            type: "POST",
            url: "<?= base_url('index.php/Ajax/ajax_get_cust_accountId_from_cust_id') ?>",
            data: {
                customer_id: customer_id
            },
            success: function(accid) {

                accid = $.trim(accid);

                $('#inv_debtor0')
                    .val(accid)
                    .trigger('change');

            }
        });

    }


    // ==============================
    // CUSTOMER CHANGE
    // ==============================

    $('#customer_id').on('change', function () {

        var trn = $(this).find(':selected').data('tr');
        var customer_id = $(this).val();

        if (trn) {
            $('#customer_trn').val(trn);
        }

        if (customer_id) {

            $.ajax({
                type: "POST",
                url: "<?= base_url('index.php/Ajax/ajax_get_cust_accountId_from_cust_id') ?>",
                data: {
                    customer_id: customer_id
                },
                success: function(accid) {

                    accid = $.trim(accid);

                    $('#inv_debtor0')
                        .val(accid)
                        .trigger('change');

                }
            });

        } else {

            $('#customer_trn').val('');
            $('#inv_debtor0').val('');

        }

    });

});

$(document).on('select2:select', '.product_select', function () {

    let row = $(this).closest('tr');

    checkProductStock(row);
});
$(document).on('change blur', '.qty', function () {

    let row = $(this).closest('tr');

    if (row.find('.product_select').val()) {
        checkProductStock(row);
    }

});
$('#warehouse_id').on('change', function () {

    $('#direct_invoice_table tbody tr').each(function () {

        let row = $(this);

        if (row.find('.product_select').val()) {
            checkProductStock(row);
        }

    });

});


function checkProductStock(row) {

    let productSelect = row.find('.product_select');
    let productId = productSelect.val();
    let productName = productSelect.find('option:selected').text();
    let qty = parseFloat(row.find('.qty').val()) || 0;
    let warehouseId = $('#warehouse_id').val();

    if (!productId) {
        return;
    }

    if (!warehouseId) {
        alert('Please select warehouse first.');
        productSelect.val('').trigger('change');
        return;
    }

    $.ajax({
        url: "<?= base_url('index.php/Sales/check_invoice_stock'); ?>",
        type: "POST",
        dataType: "json",
        data: {
            product_id: [productId],
            qty: [qty],
            product_name: [productName],
            warehouse_id: warehouseId
        },

        success: function(res) {

            if (!res.status) {

                $('#stock_error').html(
                    '<div class="alert alert-danger">' +
                    res.message +
                    '</div>'
                );

                $('html,body').animate({
                    scrollTop: 0
                }, 300);

            } else {

                $('#stock_error').html('');
            }
        },

        error: function(xhr) {
            console.log(xhr.responseText);

            $('#stock_error').html(
                '<div class="alert alert-danger">' +
                'Unable to check stock. Please try again.' +
                '</div>'
            );
        }
    });
}

function prepareInvoiceSubmit()
{
    descSync();
    calculateInvoiceTotals();

    const invoiceId = $('input[name="invoice_id"]').val();

    let proceed = false;

    $.ajax({
        url: "<?php echo base_url('index.php/Sales/check_invoice_payment'); ?>",
        type: "POST",
        data: {
            invoice_id: invoiceId
        },
        dataType: "json",
        async: false,

        success: function(response) {

            if (response.exists) {

                proceed = confirm(
                    "Receipt entry is already created against this invoice.\n\n" +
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