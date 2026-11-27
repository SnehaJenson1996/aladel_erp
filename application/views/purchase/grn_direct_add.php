<style>
    .form-control{ font-size:13px !important; }
</style>

<form id="main" onsubmit="return prepareGrnSubmit();" method="post" action="<?php echo base_url().'index.php/'; ?>Purchase/add_direct_grn_records" autocomplete="off" enctype="multipart/form-data">
  <div class="form-group" role="main">
    <div class="page-title"></div>
    <div class="clearfix"></div>

    <div class="x_content">
      <div class="well" style="overflow: auto">
        <div class="row mb-3">
          <div class="col-md-3">
            <label class="control-label">GRN Code</label>
            <input type="text" class="form-control" name="grn_code" id="grn_code" readonly value="<?php echo $Code; ?>">
          </div>
          <div class="col-md-3">
            <label class="control-label">GRN Date</label>
            <input type="date" class="form-control" name="grn_date" id="grn_date" value="<?php echo date('Y-m-d'); ?>">
          </div>
          <div class="col-md-3">
            <label class="control-label">Branch</label>
            <select class="form-control select2" name="branch_id" id="branch_id" required>
              <option value="">Select</option>
              <?php foreach ($branch_records as $b) { ?>
                <option value="<?php echo $b->branch_id ?>"><?php echo $b->branch_name ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="control-label">Supplier</label>
            <select class="form-control select2" name="supplier_id" id="supplier_id" onchange="get_supplier_info()" required>
              <option value="">Select</option>
              <?php foreach ($supplier_records as $s) { ?>
                <option value="<?php echo $s->supplier_id ?>"><?php echo $s->supplier_name . ' (' . $s->supplier_code . ')'; ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-3">
            <label class="control-label">Warehouse</label>
            <select class="form-control select2" name="warehouse_id" id="warehouse_id" required>
              <option value="">Select warehouse</option>
              <?php foreach($warehouse_list as $g) { ?>
                <option value="<?php echo $g->warehouse_id; ?>"><?php echo $g->warehouse_name; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="control-label">Supplier Reference</label>
            <input type="text" class="form-control" name="ref_no" id="ref_no">
          </div>
         
        </div>
      </div>
    </div>

    <div class="x_content">
      <div class="row mb-4">
        <div class="col-md-12" style="overflow: auto;">
          <table class="table table-bordered table-hover table-sm" id="grn_items_table">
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
              <tr>
                <td>
                  <select class="form-control select2" name="item_id[]" id="item0">
    <option value="">Select</option>
    <option value="new">+ Add New Product</option>

    <?php foreach ($active_items as $item) { ?>
        <option value="<?php echo $item->item_id; ?>">
            <?php echo $item->item_name; ?>
        </option>
    <?php } ?>
</select>
                  <input type="text" class="form-control mt-1" name="item_description[]" id="item_description0" placeholder="Description">
                </td>
                <td>
                  <select class="form-control select2" name="item_unit[]" id="item_unit0">
                    <option value="">Select</option>
                    <?php foreach ($active_units as $unit) { ?>
                      <option value="<?php echo $unit->unit_id ?>"><?php echo $unit->unit_name; ?></option>
                    <?php } ?>
                  </select>
                </td>
                <td>
                  <input type="number" class="form-control item_quantity" name="item_quantity[]" id="item_quantity0" min="0" step="any" oninput="syncQty(this)" required>
                  <input type="hidden" class="form-control rec_quantity" name="rec_quantity[]" id="rec_quantity0">
                </td>
                <td>
                  <input type="number" class="form-control landing_price" name="landing_price[]" id="landing_price0" min="0" step="any" oninput="calculateRow(this)">
                </td>
                <td>
                  <input type="number" class="form-control unit_price" name="unit_price[]" id="unit_price0" min="0" step="any" oninput="calculateRow(this)" required>
                </td>
                <td>
                  <input type="number" class="form-control total_price" name="total_price[]" id="total_price0" readonly>
                </td>
                <td>
                  <a href="#" class="addRow" title="Add"><i class="fa fa-plus-circle text-success"></i></a>
                  <a href="#" class="deleteRow" title="Delete"><i class="fa fa-trash text-danger"></i></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="x_content">
    <div class="well" style="overflow: auto;">

        <!-- ROW 1 -->
        <div class="row mb-3 align-items-center">

            <div class="col-md-2">
                <label class="control-label">Sub Total</label>
            </div>

            <div class="col-md-2">
                <input type="text"
                       class="form-control"
                       name="sub_total"
                       id="sub_total"
                       readonly
                       value="0">
            </div>

            <div class="col-md-2">
                <label class="control-label">Currency</label>
            </div>

            <div class="col-md-2">
                <input type="text"
                       class="form-control"
                       name="currency"
                       id="currency"
                       readonly>
            </div>

            <div class="col-md-2">
                <label class="control-label">Conversion Rate</label>
            </div>

            <div class="col-md-2">
               <input type="number"
       class="form-control"
       name="currancy_value"
       id="currency_rate"
       step="any"
       placeholder="Enter rate">
            </div>

        </div>


        <!-- ROW 2 -->
        <div class="row mb-3 align-items-center">

            <div class="col-md-2">
                <label class="control-label">Discount (%)</label>
            </div>

            <div class="col-md-2">
                <input type="number"
                       class="form-control"
                       name="discount_per"
                       id="discount_per"
                       step="any"
                       value="0">
            </div>

            <div class="col-md-2">
                <label class="control-label">Discount Amount</label>
            </div>

            <div class="col-md-2">
                <input type="text"
                       class="form-control"
                       name="discount_amt"
                       id="discount_amt"
                       readonly
                       value="0">
            </div>

            <div class="col-md-4"></div>

        </div>


        <!-- ROW 3 -->
<div class="row mb-3 align-items-center">

    <div class="col-md-2">
        <label class="control-label">Other Expenses</label>
    </div>

    <div class="col-md-2">
        <input type="number"
               class="form-control"
               name="other_expence"
               id="other_expence"
               step="any"
               value="0">
    </div>

    <div class="col-md-2">
        <label class="control-label">Customs Charge</label>
    </div>

    <div class="col-md-2">
        <input type="number"
               class="form-control"
               name="customs_charge"
               id="customs_charge"
               step="any"
               value="0">
    </div>

    <div class="col-md-2">
        <label class="control-label">Bank Charge</label>
    </div>

    <div class="col-md-2">
        <input type="number"
               class="form-control"
               name="bank_charge"
               id="bank_charge"
               step="any"
               value="0">
    </div>

</div>


       <!-- ROW 4 -->
<div class="row mb-3 align-items-center">

    <div class="col-md-2">
        <label class="control-label">VAT (%)</label>
    </div>

    <div class="col-md-2">
        <input type="number"
               class="form-control"
               name="vat_per"
               id="vat_per"
               step="any"
               value="0">
    </div>

    <div class="col-md-2">
        <label class="control-label">VAT Amount</label>
    </div>

    <div class="col-md-2">
        <input type="text"
               class="form-control"
               name="vat_amount"
               id="vat_amount"
               readonly
               value="0">
    </div>

</div>

<!-- ROW 5 -->
<div class="row mb-3 align-items-center">

    <div class="col-md-2">
        <label class="control-label">Total Before VAT</label>
    </div>

    <div class="col-md-2">
        <input type="text"
               class="form-control"
               name="total_beforevat"
               id="total_beforevat"
               readonly
               value="0">
    </div>

    <div class="col-md-2">
        <label class="control-label">Grand Total</label>
    </div>

    <div class="col-md-2">
        <input type="text"
               class="form-control"
               name="grand_total"
               id="grand_total"
               readonly
               value="0">
    </div>

    <div class="col-md-2">
        <label class="control-label">Converted Total (AED)</label>
    </div>

    <div class="col-md-2">
        <input type="text"
               class="form-control"
               id="converted_total_display"
               readonly
               value="0">
    </div>

</div>
    </div>
</div>

<input type="hidden"
       name="converted_total"
       id="converted_total"
       value="0">

    <div class="row mb-3">
      <div class="col-md-2"><label class="control-label">Remarks</label></div>
      <div class="col-md-6"><textarea class="form-control" name="remarks" id="remarks"></textarea></div>
      <div class="col-md-2"><label class="control-label">Prepared By</label></div>
      <div class="col-md-2"><input type="text" class="form-control" name="sales_person" id="sales_person" value="<?php echo $this->session->userdata('user_name');?>" readonly></div>
    </div>


    <div class="x_panel">
      <div class="x_title"><h5><strong>Purchase Invoice Account Entry</strong></h5><div class="clearfix"></div></div>
      <div class="x_content well" style="overflow:auto;">
        <div class="row">
          <div class="col-md-6 col-sm-12 mb-3">
           <div class="x_panel tile">
              <div class="x_title"><h6><strong>Debit Purchase (Dr)</strong></h6><div class="clearfix"></div></div>
              <div class="x_content">
                <table class="table table-bordered table-hover table-sm" id="inv_dr_table">
                  <thead class="bg-light"><tr><th width="70%">Account</th><th>Amount (AED)</th></tr></thead>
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

</tbody>                </table>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-sm-12 mb-3">
           <div class="x_panel tile">
              <div class="x_title"><h6><strong>Credit Supplier (Cr)</strong></h6><div class="clearfix"></div></div>
              <div class="x_content">
                <table class="table table-bordered table-hover table-sm" id="inv_cr_table">
                  <thead class="bg-light"><tr><th width="70%">Account</th><th>Amount (AED)</th></tr></thead>
                  <tbody id="inv_cr_body">
                    <tr>
                      <td><select class="form-control form-control-sm select2" id="inv_creditor0" name="inv_creditor[]"><option value="">Select</option><?php foreach ($sundry_accounts2 as $row) { ?><option <?php if ($row->account_id == 228) echo 'selected'; ?> value="<?php echo $row->account_id; ?>"><?php echo $row->account_name; ?></option><?php } ?></select></td>
                      <td><input type="number" step='0.001' name="inv_cr_amount[]" id="inv_cr_amount0" class="form-control form-control-sm credit_sum" onkeyup="check_total()" required min="0"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-3"><div class="col-md-12 text-center"><button type="submit" class="btn btn-success">Submit</button></div></div>
  </div>
</form>

<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>

               <button type="button"
        class="close"
        data-dismiss="modal"
        aria-label="Close">
    <span aria-hidden="true">&times;</span>
</button>
            </div>

            <div class="modal-body" id="addItemModalContent">
                Loading...
            </div>

        </div>
    </div>
</div>

<script>
  let rowIndex = 1;

  function get_item_by_id(row_no) {
    let itemId = document.querySelectorAll('select[name="item_id[]"]')[row_no].value;
    if (!itemId || itemId === 'new') {
      document.getElementById('item_description' + row_no).value = '';
      document.getElementById('item_unit' + row_no).value = '';
      return;
    }

    $.ajax({
      url: '<?php echo base_url("index.php/Item/get_item_by_id") ?>',
      type: 'POST',
      data: { item_id: itemId },
      dataType: 'json',
      success: function(response) {
        document.getElementById('item_description' + row_no).value = response.item_description || '';
        document.getElementById('item_unit' + row_no).value = response.item_unit || '';
      }
    });
  }

  function syncQty(input) {
    const row = input.closest('tr');
    const qtyValue = parseFloat(input.value) || 0;
    row.querySelector('.rec_quantity').value = qtyValue;
    calculateRow(row);
  }

  function calculateRow(element) {
    const row = element.closest('tr');
    const qty = parseFloat(row.querySelector('.item_quantity').value) || 0;
    const price = parseFloat(row.querySelector('.unit_price').value) || 0;
    const total = qty * price;
    row.querySelector('.total_price').value = total.toFixed(2);
    calculateAll();
  }

  function calculateAll() {

    let subtotal = 0;

    document.querySelectorAll('#grn_items_table tbody tr')
        .forEach(function(row) {

            subtotal +=
                parseFloat(
                    row.querySelector('.total_price').value
                ) || 0;
        });

    document.getElementById('sub_total').value =
        subtotal.toFixed(2);


    const discountPer =
        parseFloat(
            document.getElementById('discount_per').value
        ) || 0;

    const discountAmt =
        (subtotal * discountPer) / 100;

    document.getElementById('discount_amt').value =
        discountAmt.toFixed(2);


   const other =
    parseFloat(
        document.getElementById('other_expence').value
    ) || 0;

const customs =
    parseFloat(
        document.getElementById('customs_charge').value
    ) || 0;

const bank =
    parseFloat(
        document.getElementById('bank_charge').value
    ) || 0;

const beforeVat =
    subtotal - discountAmt + other + customs + bank;

    document.getElementById('total_beforevat').value =
        beforeVat.toFixed(2);


    const vatPer =
        parseFloat(
            document.getElementById('vat_per').value
        ) || 0;

    const vatAmt =
        (beforeVat * vatPer) / 100;

    document.getElementById('vat_amount').value =
        vatAmt.toFixed(2);


    const grandTotal =
        beforeVat + vatAmt;

    document.getElementById('grand_total').value =
        grandTotal.toFixed(2);


    // Currency conversion
    const rate =
        parseFloat(
            document.getElementById('currency_rate').value
        ) || 1;

    const convertedTotal =
        grandTotal * rate;


    // Hidden value for POST
    document.getElementById('converted_total').value =
        convertedTotal.toFixed(2);


    // Visible AED value
    const convertedDisplay =
        document.getElementById('converted_total_display');

    if (convertedDisplay) {
        convertedDisplay.value =
            convertedTotal.toFixed(2);
    }


    updateDrCr();
}

function updateDrCr() {

      const subtotal    = parseFloat($("#sub_total").val()) || 0;
      const discountAmt = parseFloat($("#discount_amt").val()) || 0;
      const vatAmt      = parseFloat($("#vat_amount").val()) || 0;
      const grandTotal  = parseFloat($("#grand_total").val()) || 0;
      const rate        = parseFloat($("#currency_rate").val()) || 1;
      const otherExpense = parseFloat($("#other_expence").val()) || 0;
      const customs = parseFloat($("#customs_charge").val()) || 0;
      const bankCharge = parseFloat($("#bank_charge").val()) || 0;

      $("#inv_dr_amount0").val((subtotal * rate).toFixed(2));
      $("#inv_dr_amount1").val((discountAmt * rate).toFixed(2));
      $("#inv_dr_amount2").val((vatAmt * rate).toFixed(2));
      $("#inv_dr_amount3").val((otherExpense * rate).toFixed(2));
      $("#inv_dr_amount4").val((customs * rate).toFixed(2));
$("#inv_dr_amount5").val((bankCharge * rate).toFixed(2));

      $("#inv_cr_amount0").val((grandTotal * rate).toFixed(2));
  }
 
  
  function addRow(event) {
    event.preventDefault();

    const tbody = document.querySelector('#grn_items_table tbody');
    const newRow = document.createElement('tr');

    newRow.innerHTML = `
        <td>
            <select class="form-control select2"
                    name="item_id[]"
                    onchange="get_item_by_id(${rowIndex})">
                <option value="">Select</option>
                <option value="new">+ Add New Product</option>
                <?php foreach ($active_items as $item) { ?>
                    <option value="<?php echo $item->item_id; ?>">
                        <?php echo $item->item_name; ?>
                    </option>
                <?php } ?>
            </select>

            <input type="text"
                   class="form-control mt-1"
                   name="item_description[]"
                   id="item_description${rowIndex}"
                   placeholder="Description">
        </td>

        <td>
            <select class="form-control select2"
                    name="item_unit[]"
                    id="item_unit${rowIndex}">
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
                   id="item_quantity${rowIndex}"
                   min="0"
                   step="any"
                   oninput="syncQty(this)">

            <input type="hidden"
                   class="form-control rec_quantity"
                   name="rec_quantity[]"
                   id="rec_quantity${rowIndex}">
        </td>

        <td>
            <input type="number"
                   class="form-control landing_price"
                   name="landing_price[]"
                   id="landing_price${rowIndex}"
                   min="0"
                   step="any"
                   oninput="calculateRow(this)">
        </td>

        <td>
            <input type="number"
                   class="form-control unit_price"
                   name="unit_price[]"
                   id="unit_price${rowIndex}"
                   min="0"
                   step="any"
                   oninput="calculateRow(this)">
        </td>

        <td>
            <input type="number"
                   class="form-control total_price"
                   name="total_price[]"
                   id="total_price${rowIndex}"
                   readonly>
        </td>

        <td>
            <a href="#" class="addRow" title="Add">
                <i class="fa fa-plus-circle text-success"></i>
            </a>

            <a href="#" class="deleteRow" title="Delete">
                <i class="fa fa-trash text-danger"></i>
            </a>
        </td>
    `;

    // Add row to table
    tbody.appendChild(newRow);

    // Initialize Select2 on the newly added row
    $(newRow).find('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });

    // Increment row index AFTER using it
    rowIndex++;
}

  function deleteRow(event) {
    event.preventDefault();
    const rows = document.querySelectorAll('#grn_items_table tbody tr');
    if (rows.length <= 1) return;
    event.target.closest('tr').remove();
    calculateAll();
  }

function get_supplier_info() {

    var supplier_id = $('#supplier_id').val();

    if (supplier_id === '') {
        $('#currency').val('');
        $('#inv_creditor0').val('').trigger('change');
        return;
    }

    // Get supplier information / currency
    $.ajax({
        type: "POST",
        url: "<?php echo base_url('index.php/Ajax/ajax_get_supplier_info'); ?>",
        data: {
            supplier_id: supplier_id
        },
        dataType: "json",

       success: function(result) {

    console.log("Supplier response:", result);

    const currency = (result.currency_abbr || 'AED')
                        .trim()
                        .toUpperCase();

    // Set supplier currency
    $('#currency').val(currency);

    // Set conversion rate
    if (currency === 'AED') {

        // Local currency - no conversion
        $('#currency_rate')
            .val('1')
            .prop('readonly', true);

    } else {

        // Foreign currency - user must enter rate
        $('#currency_rate')
            .val('')
            .prop('readonly', false);
    }

    // Recalculate totals/account entry
    calculateAll();
},

        error: function(xhr) {
            console.log("Supplier info error:", xhr.responseText);
        }
    });


    // Get supplier ledger account
    $.ajax({
        type: "POST",
        url: "<?php echo base_url('index.php/Ajax/ajax_get_supplier_account_id'); ?>",
        data: {
            supplier_id: supplier_id
        },
        dataType: "json",

        success: function(result) {

            console.log("Supplier account response:", result);

            if (result.account_id) {

                $('#inv_creditor0')
                    .val(result.account_id)
                    .trigger('change');

            } else {

                $('#inv_creditor0')
                    .val('')
                    .trigger('change');

                console.log("No supplier account found.");
            }
        },

        error: function(xhr) {
            console.log("Supplier account AJAX error:", xhr.responseText);
        }
    });
}
  function prepareGrnSubmit() {
    document.querySelectorAll('.item_quantity').forEach(function(input, index) {
      const value = parseFloat(input.value) || 0;
      document.querySelectorAll('.rec_quantity')[index].value = value;
    });
    calculateAll();
    return true;
  }

  document.addEventListener('click', function(event) {
    if (event.target.closest('.addRow')) addRow(event);
    if (event.target.closest('.deleteRow')) deleteRow(event);
  });

  document.addEventListener('input', function(event) {
    if (event.target.matches(
    '#discount_per, #other_expence, #customs_charge, #bank_charge, #vat_per, #currency_rate'
)) {
    calculateAll();
}
  });

  document.addEventListener('DOMContentLoaded', function() {
    calculateAll();
  });

function check_total() {

    let debit_total = 0;
    $('.debit_sum').each(function () {
        debit_total += parseFloat($(this).val()) || 0;
    });

    let credit_total = 0;
    $('.credit_sum').each(function () {
        credit_total += parseFloat($(this).val()) || 0;
    });

    // round properly
    debit_total = Number(debit_total.toFixed(2));
    credit_total = Number(credit_total.toFixed(2));

    // compare
    if (debit_total !== credit_total) {
        alert(
            "Both debit total and credit total must match.\n" +
            "Debit: " + debit_total.toFixed(2) + "\n" +
            "Credit: " + credit_total.toFixed(2)
        );
        return false;
    }

    return true;
}



$(document).ready(function () {

$(document).on('change', 'select[name="item_id[]"]', function () {

    const currentSelect = $(this);
    const selectedValue = currentSelect.val();

    const selectId = currentSelect.attr('id');

    // Example: item0 -> 0
    const rowNo = selectId
        ? selectId.replace('item', '')
        : '';

    // ==============================
    // ADD NEW PRODUCT
    // ==============================
    if (selectedValue === 'new') {

        // Remember which GRN row opened the popup
        $('#addItemModal').data('currentSelect', currentSelect);

        $.ajax({
            url: '<?= base_url("index.php/Item/add_item_form") ?>',
            type: 'GET',

            success: function (html) {

                $('#addItemModalContent').html(html);

                $('#addItemModal').modal('show');

                // Handle Add Product form
                $('#addItemModalContent')
                    .find('#addItemForm')
                    .off('submit')
                    .on('submit', function (e) {

                        e.preventDefault();

                        const selectedProductDropdown =
                            $('#addItemModal').data('currentSelect');

                        const formData = new FormData(this);

                        $.ajax({
                            url: $(this).attr('action'),
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',

                            success: function (response) {

                                if (response.status === 'success') {

                                    // Close popup
                                    $('#addItemModal').modal('hide');

                                    if (selectedProductDropdown &&
                                        selectedProductDropdown.length) {

                                        // Add newly created product
                                        selectedProductDropdown.append(
                                            $('<option>', {
                                                value: response.item_id,
                                                text: response.item_name
                                            })
                                        );

                                        // Select newly created product
                                        selectedProductDropdown
                                            .val(response.item_id)
                                            .trigger('change');
                                    }

                                } else {

                                    alert(
                                        response.message ||
                                        'Unable to save item.'
                                    );
                                }
                            },

                            error: function (xhr, status, error) {

                                console.error(
                                    'Item save failed:',
                                    xhr.responseText
                                );

                                alert(
                                    'Item save failed: ' + error
                                );
                            }
                        });
                    });
            },

            error: function (xhr, status, error) {

                console.error(
                    'Failed to load item form:',
                    xhr.responseText
                );

                alert(
                    'Failed to load item form. Error: ' + error
                );
            }
        });

        // Clear "new" from dropdown while modal is open
        currentSelect.val('').trigger('change.select2');

        return;
    }

    // ==============================
    // EXISTING PRODUCT
    // ==============================
    if (selectedValue !== '' && rowNo !== '') {
        get_item_by_id(rowNo);
    }

});

    $('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });

});
</script>
