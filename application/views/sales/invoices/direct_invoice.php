<!-- direct_invoice_form.php -->
<div id="stock_error"></div>

<div class="clearfix"></div>

<div class="x_panel">
  <div class="x_content">

    <form class="form-horizontal" id="direct_invoice_form" method="post" action="<?= base_url('index.php/Sales/save_direct_invoice') ?>">

      <!-- Invoice Details -->
      <div class="container p-3 border rounded" style="background:#f9f9f9;">
        <div class="row mb-3">
          <div class="col-md-6">
            <label>Invoice Code</label>
            <input type="text" class="form-control" name="invoice_code" value="<?= $invoice_code ?? '' ?>" readonly>
          </div>
          <div class="col-md-6">
            <label>Invoice Date</label>
            <input type="date" class="form-control" name="invoice_date" value="<?= date('Y-m-d') ?>">
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label>Branch</label>
            <select name="branch_id" id="branch_id" class="form-control select2" required>
              <option value="">--Select Branch--</option>
              <?php foreach ($branch_list as $branch): ?>
                <option value="<?= $branch->branch_id ?>"><?= $branch->branch_name ?></option>
              <?php endforeach; ?>
            </select>
          </div>
       <div class="col-md-6">
            <label>Select warehouse</label>
<select class="form-control" name="warehouse_id" id="warehouse_id" required>
                <option value="">Select warehouse</option>
                <?php foreach($warehouse_list as $g) { ?>
                  <option value="<?php echo $g->warehouse_id; ?>"><?php echo $g->warehouse_name; ?></option>
                <?php } ?>
              </select>           </div>
          
        </div>


        <div class="row mb-3">
          <div class="col-md-6">
            <label>Customer</label>
          <div id="customer_dropdown_wrapper">
            <?= form_error('customer_id', '<small class="text-danger">', '</small>') ?>
            <select name="customer_id" id="customer_id" class="form-control select2" >
            </select>
          </div>
          <small><a href="" target="_blank" class='view-employees' data-bs-toggle='modal' data-bs-target='#myModal' data-id="1">+ Add New Customer</a></small>
          </div>
          <div class="col-md-6">
            <label>Customer TRN</label>
            <input type="text" class="form-control" id="customer_trn" name="customer_trn">
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label>Delivery Mode</label>
            <select class="form-control" id="delivery_mode" name="delivery_mode">
              <option value="">--Select--</option>
              <option value="Road">Road</option>
              <option value="Air">Air</option>
              <option value="Sea">Sea</option>
              <option value="Courier">Courier</option>
              <option value="Rail">Rail</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="col-md-6">
            <label>Delivered By</label>
            <input type="text" class="form-control" name="deliverd_by" id="deliverd_by">
          </div>
        </div>

      </div>

      <div class="row mb-3">
  
  <!-- Supplier Ref -->
  <div class="col-md-3">
    <label>Supplier's Ref</label>
    <input type="text" class="form-control" name="supplier_ref">
  </div>

  <!-- Other Reference -->
  <div class="col-md-3">
    <label>Other Reference</label>
    <input type="text" class="form-control" name="other_reference">
  </div>

  <!-- Buyer's Order No -->
  <div class="col-md-3">
    <label>Buyer's Order No</label>
    <input type="text" class="form-control" name="buyers_order_no">
  </div>

  <!-- Dated -->
  <div class="col-md-3">
    <label>Dated</label>
    <input type="date" class="form-control" name="buyers_order_date" value="<?= date('Y-m-d') ?>">
  </div>

</div>

      <!-- Product Table -->
      <div class="row mb-3">
        <div class="table-responsive">
          <table class="table table-striped table-bordered" id="direct_invoice_table">
            <thead>
             <tr>
    <th style="width: 20%;">Product</th>
    <th style="width: 20%;">Description</th>
    <th style="width: 10%;">Unit</th>
    <th style="width: 10%;">Quantity</th>
    <th style="width: 10%;">Unit Price</th>
    <th style="width: 10%;">Discount</th>
    <th style="width: 15%;">Total</th>
    <th style="width: 5%;">Action</th>    
</tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <select name="product_id[]" class="form-control product_select select2" required>
                    <option value="">--Select Product--</option>
                    <option value="new">+ Add New Product</option>
                    <?php foreach ($products as $prod): ?>
                      <option
                        value="<?= $prod->item_id ?>"
                        data-unit="<?= $prod->unit_name ?>"
                        data-price="<?= $prod->unit_price ?>"
                        data-item_description="<?= $prod->item_description ?>">
                        <?= $prod->item_name ?> (<?= $prod->item_code ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td><textarea class="form-control product_desc" name="product_desc[]" rows="3" style="min-width:260px;resize:vertical;"></textarea></td>
                <td>
                  <select name="unit[]" class="form-control unit_select" readonly>
                    <option value="">--Select Unit--</option>
                  </select>
                </td>
                <td><input type="number" class="form-control qty" name="quantity[]" value="1" min="1"></td>
                <td><input type="text" class="form-control unit_price" name="unit_price[]" ></td>
                <td><input type="text" class="form-control discount" name="discount[]"></td>
                <td><input type="text" class="form-control total" name="total[]" readonly></td>
                <td>
                    <button type="button" class="btn-danger removeProductRow">🗑</button>
                </td>
                    </tr>
            </tbody>
          </table>
          <button type="button" class="btn btn-secondary" id="add_row">Add Product</button>
        </div>
      </div>

      <!-- Totals Section -->

<!-- Row 1 -->
<div class="row mb-3">

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Sub Total</label>
        <input type="text"
               class="form-control"
               name="sub_total"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Discount %</label>
        <input type="text"
               class="form-control add_discount"
               name="add_discount_per"
               value="0">
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Discount Amount</label>
        <input type="text"
               class="form-control add_discount_amount"
               name="add_discount_amt">
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Total Before VAT</label>
        <input type="text"
               class="form-control total_before_vat"
               name="total_before_vat"
               readonly>
    </div>

</div>


<!-- Row 2 -->
<div class="row mb-3">

    <div class="col-md-3 col-sm-6 mb-2">
        <label>VAT %</label>
        <input type="text"
               class="form-control"
               name="vat_per"
               value="5">
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>VAT Amount</label>
        <input type="text"
               class="form-control"
               name="vat_amount"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Payment / Advance Received</label>
        <input type="text"
               class="form-control"
               name="inv_advance_amt"
               id="inv_advance_amt"
               placeholder="0.00">
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Retention</label>
        <input type="text"
               class="form-control"
               name="inv_retention_amt"
               id="inv_retention_amt"
               placeholder="0.00">
    </div>

</div>


<!-- Row 3 -->
<div class="row mb-3">

    <div class="col-md-4 col-sm-6 mb-2">
        <label>Advance Description</label>
        <textarea class="form-control"
                  name="inv_advance_desc"
                  id="inv_advance_desc"
                  rows="2"></textarea>
    </div>

    <div class="col-md-4 col-sm-6 mb-2">
        <label>Retention Description</label>
        <textarea class="form-control"
                  name="inv_retention_desc"
                  id="inv_retention_desc"
                  rows="2"></textarea>
    </div>

    <div class="col-md-4 col-sm-6 mb-2">
        <label><strong>Grand Total</strong></label>
        <input type="text"
               class="form-control"
               name="grand_total"
               readonly>
    </div>

</div>
      <!-- Remarks -->
      <div class="row mb-3">
        <div class="col-md-12">
          <label>Remarks</label>
          <textarea class="form-control" name="remarks"></textarea>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-12">
          <label>Declaration</label>
          <textarea class="form-control" name="declaration" rows="3">We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.</textarea>
        </div>
      </div>
      <!--Bank account details--->
      <div class="x_content well mt-4 branch_bank_details" id="branch_bank_details">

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
                <!-- <tr id="inv_cr_addr3">
                  <td>
                    <select class="form-control select2" id="inv_creditor3" name="inv_creditor[]">
                      <option value="">Select</option>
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
                      class="form-control credit_sum" min="0" value="0">
                  </td>
                  <td>
                    <a title="Delete" onclick="remove_row_inv_cr(3)" class="btn btn-xs bg-orange">
                      <span class="fa fa-trash"></span>
                    </a>
                  </td>
                </tr> -->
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

      <div class="x_content well mt-4">
        <div class="row mt-3">
          <div class="col-md-6">
            <!-- Employee Name -->
            <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">Prepared By:</label>
                <div class="col-md-6 col-sm-6 ">
                  <select class="form-control select2" 
                    id="employee_prepared" name="employee_prepared">
                    <option value="">Select</option>
                    <?php foreach ($employees as $s) { ?>
                    <option value="<?php echo $s->employee_id  ?>"><?php echo $s->user_code . ' ' . $s->employee_name; ?></option>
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
                    id="employee_received" name="employee_received">
                    <option value="">Select</option>
                    <?php foreach ($employees as $s) { ?>
                    <option value="<?php echo $s->employee_id  ?>"><?php echo $s->user_code . ' ' . $s->employee_name; ?></option>
                    <?php } ?>
                  </select>
                </div>
            </div>
          </div>       -->
        </div>      
          <!-- Submit -->
         <div class="row mt-4">
    <div class="col-md-12 text-end">
        <button type="reset" class="btn btn-primary">Cancel</button>

      <button type="submit" class="btn btn-success">
    Save Invoice
</button>
    </div>
</div>

<input type="hidden" name="invoice_status" id="invoice_status" value=""> 
      </div>
    </form>
  </div>
</div>
<!-- Modal -->
<div id="addProductModal" class="modal fade" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>        
      </div>
      <div class="modal-body" id="addProductModalContent">
        Loading...
      </div>
    </div>
  </div>
</div>

<div id="myModal"  class="modal fade mymodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- modal-xl for extra width -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Customer Details</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
	  <!-- Success message placeholder -->
  <div id="customer-success-alert" class="alert alert-success m-3" style="display: none;">
    Customer saved successfully!
  </div>

      <div class="modal-body" id="modal-body-content">
        <!-- Dynamic content will be injected here -->
        Loading...
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
    Close
</button>
      </div>
    </div>
  </div>
</div>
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

  $(document).ready(function() {
  $('.view-employees').on('click', function (e) {
    e.preventDefault();

    $('#modal-body-content').html("Loading...");
    $('#myModal').modal('show');

    $.ajax({
        url: "<?= base_url('index.php/Ajax/add_new_customer') ?>",
        type: "POST",
        success: function(response) {
            console.log("AJAX Success");
            $('#modal-body-content').html(response);
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error:");
            console.log(xhr.responseText);
            alert("AJAX error: " + error);
        }
    });
});
     
});
 

function openModal() {
  document.getElementById('myModal').style.display = 'flex';
}
function closeModal() {
  document.getElementById('myModal').style.display = 'none';
}

$('#myModal').on('hidden.bs.modal', function () {
    $('.select2').select2({
        width: '100%'
    });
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

  

  // Add new row
  $('#add_row').click(function() {
    let newRow = $('#direct_invoice_table tbody tr:first').clone();
    newRow.find('.cke').remove();
    newRow.find('textarea.product_desc').removeAttr('id').css('display', '').val('');
    newRow.find('input').val('');
    newRow.find('select').val('');
    newRow.find('.total').val('0.00');
      // Remove old select2 wrapper
    newRow.find('.select2-container').remove();

    $('#direct_invoice_table tbody').append(newRow);
    descInit(newRow.find('textarea.product_desc')[0]);
    // Reinitialize select2
    newRow.find('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });
  });

  // 🔹 Recalculate totals when additional discount %, advance, retention or VAT changes
  $(document).on('input blur', 'input[name="add_discount_per"], input[name="vat_per"], input[name="inv_advance_amt"], input[name="inv_retention_amt"]', function() {
    calculateInvoiceTotals();
  });
  $(document).ready(function(){

    $('.select2').select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });


    $('#branch_id').on('change', function() {

        var branch_id = $(this).val();

        console.log("Selected Branch:", branch_id);

        if (branch_id) {

            $.ajax({
                url: '<?= base_url("index.php/Sales/get_branch_related_data") ?>',
                type: 'POST',
                data: {
                    branch_id: branch_id
                },
                dataType: 'json',
                success: function(response) {

                    console.log(response);

                    $('#customer_id')
                        .empty()
                        .append('<option value="">-- Select Customer --</option>');

                    $.each(response.customers, function(index, customer) {

                        $('#customer_id').append(
                            '<option value="' + customer.customer_id + '" data-tr="' + customer.customer_TR_no + '">' +
                            customer.customer_name + ' (' + customer.customer_code + ') => ' +
                            customer.contact_number +
                            '</option>'
                        );

                    });

                    $('#customer_id').trigger('change');

                    $('#branch_bank_details').html(response.bank_html);

                }
            });

        }

    });

   $('#customer_id').change(function() {
    var trn = $(this).find(':selected').data('tr'); // Get TRN number
    var customer_id = $(this).val();

    if (trn) {
      $('#customer_trn').val(trn); // Fill TRN field
    }

    if (customer_id) {
      $.ajax({
        type: "POST",
        url: "<?= base_url('index.php/Ajax/ajax_get_cust_accountId_from_cust_id') ?>",
        data: {
          customer_id: customer_id
        },
        success: function(accid) {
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

function checkProductStock(row) {

    let productSelect = row.find('.product_select');
    let productId = productSelect.val();
    let productName = productSelect.find('option:selected').text();
    let qty = parseFloat(row.find('.qty').val()) || 1;
    let warehouseId = $('#warehouse_id').val();

    if (!productId || productId === 'new') {
        return;
    }

    if (!warehouseId) {
        alert('Please select warehouse first.');
        productSelect.val('').trigger('change.select2');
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

                productSelect.val('').trigger('change.select2');

                descSet(row, '');
                row.find('.unit_select').empty()
                    .append('<option value="">--Select Unit--</option>');
                row.find('.unit_price').val('');
                row.find('.total').val('0.00');

                calculateInvoiceTotals();

            } else {
                $('#stock_error').html('');
            }
        }
    });
}

// Update product selection (description, unit, price)
 $(document).on('select2:select change', '.product_select', function() {
    let row = $(this).closest('tr');
    let selected = $(this).find(':selected');

    if ($(this).val() === 'new') {
      let currentSelect = $(this);
      $('#addProductModalContent').html('Loading...');
      $('#addProductModal').modal('show');

      $.ajax({
        url: '<?= base_url("index.php/Item/add_item_form") ?>',
        type: 'GET',
        success: function(html) {
          $('#addProductModalContent').html(html);

          $('#addProductModalContent').off('submit', '#addItemForm').on('submit', '#addItemForm', function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
              url: $(this).attr('action'),
              type: 'POST',
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              success: function(response) {
                if (response.status === 'success') {
                  $('#addProductModal').modal('hide');
                  const newOption = $('<option>', {
                    value: response.item_id,
                    text: (response.item_name || 'New Product') + (response.item_code ? ' (' + response.item_code + ')' : ''),
                    'data-unit': response.unit_name || '',
                    'data-price': response.unit_price || 0,
                    'data-item_description': response.item_description || ''
                  });
                  currentSelect.append(newOption);
                  currentSelect.val(response.item_id);

                  const row = currentSelect.closest('tr');
                  descSet(row, response.item_description || '');

                  const unitVal = response.unit_name || '';
                  const unitSelect = row.find('.unit_select');
                  unitSelect.empty().append(`<option value="${unitVal}" selected>${unitVal}</option>`);

                  const price = parseFloat(response.unit_price || 0);
                  row.find('.unit_price').val(price.toFixed(2));
                  calculateRowTotal(row);
                  checkProductStock(row);
                } else {
                  alert(response.message || 'Unable to save product.');
                }
              },
              error: function(xhr) {
                alert('Unable to save product.');
                console.error(xhr.responseText);
              }
            });
          });
        }
      });

      $(this).val('').trigger('change');
      return;
    }

    let item_description = selected.data('item_description');

    // Update description
    descSet(row, item_description);

    // Update unit
    let unitVal = selected.data('unit');
    let unitSelect = row.find('.unit_select');
    unitSelect.empty().append(`<option value="${unitVal}" selected>${unitVal}</option>`);

    // Update unit price
    let price = parseFloat(selected.data('price')) || 0;
    row.find('.unit_price').val(price.toFixed(2));

    // Clear invoice-level fields
    $('input[name="add_discount_per"]').val(0);
    $('input[name="inv_advance_amt"]').val('');
    $('input[name="inv_retention_amt"]').val('');

    // Recalculate row total
    calculateRowTotal(row);
                      checkProductStock(row);

  });

});


// Check stock when quantity is changed
$(document).on('change blur', '.qty', function() {

    let row = $(this).closest('tr');

    if (row.find('.product_select').val()) {
        checkProductStock(row);
    }

});
// Remove product row
$(document).on("click", ".removeProductRow", function () {
    let rowCount = $('#direct_invoice_table tbody tr').length;
    if (rowCount <= 1) {
        alert('At least one product row must remain.');
        return;
    }
    $(this).closest("tr").remove();
    // Recalculate invoice totals
    calculateInvoiceTotals();    
});  


function saveInvoice(status) {

    $('#invoice_status').val(status);

    var product_id = [];
    var qty = [];
    var product_name = [];

    $('#direct_invoice_table tbody tr').each(function(){

        product_id.push($(this).find('.product_select').val());
        qty.push($(this).find('.qty').val());

        product_name.push(
            $(this).find('.product_select option:selected').text()
        );
    });

    $.ajax({
        url: "<?= base_url('index.php/Sales/check_invoice_stock'); ?>",
        type: "POST",
        data: {
            product_id: product_id,
            qty: qty,
            product_name: product_name,
            warehouse_id: $('#warehouse_id').val()
        },
        dataType: "json",

        success: function(res) {

            if (res.status) {

                descSync();

                $('#direct_invoice_form')[0].submit();

            } else {

                $('#stock_error').html(
                    '<div class="alert alert-danger">' +
                    res.message +
                    '</div>'
                );

                $('html,body').animate({
                    scrollTop: 0
                }, 300);
            }
        }
    });
}


// ===============================
// CREDIT ACCOUNT - ADD NEW ROW
// ===============================
let inv_cr_index = 5; // already rows 0,1,2,3,4 exist

$('#inv_cr_add_row').on('click', function (e) {

    e.preventDefault();

    let row = `
        <tr id="inv_cr_addr${inv_cr_index}">
            <td>
                <select class="form-control select2"
                        id="inv_creditor${inv_cr_index}"
                        name="inv_creditor[]">

                    <option value="">Select Account</option>

                    <?php foreach ($sundry_accounts3 as $row) { ?>
                        <option value="<?= $row->account_id ?>">
                            <?= htmlspecialchars($row->account_name) ?>
                        </option>
                    <?php } ?>

                </select>
            </td>

            <td>
                <input type="number"
                       step="0.001"
                       name="inv_cr_amount[]"
                       id="inv_cr_amount${inv_cr_index}"
                       class="form-control credit_sum"
                       min="0">
            </td>

            <td>
                <a href="javascript:void(0)"
                   title="Delete"
                   class="btn btn-xs bg-orange removeInvCreditRow">
                    <span class="fa fa-trash"></span>
                </a>
            </td>
        </tr>
    `;

    $('#inv_cr_body').append(row);

    // initialize select2 only for new row
    $('#inv_creditor' + inv_cr_index).select2({
        width: '100%',
        placeholder: 'Select',
        allowClear: true
    });

    inv_cr_index++;
});


// ===============================
// CREDIT ACCOUNT - DELETE ROW
// ===============================
$(document).on('click', '.removeInvCreditRow', function (e) {

    e.preventDefault();

    $(this).closest('tr').remove();
});

</script>