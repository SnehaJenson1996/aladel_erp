<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Purchase/add_purchase_quotation_records" autocomplete="off" enctype="multipart/form-data">

  <div class="form-group" role="main">
    <div class="x_content">
      <div class="well">

        <!-- Row 1: Quotation Code + RFQ -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="quotation_code" class="form-label">Quotation Code</label>
            <input type="text" class="form-control" name="quotation_code" id="quotation_code" readonly value="<?php echo $Code; ?>">
          </div>
          <div class="col-md-6">
            <label for="rfq_id" class="form-label">Select RFQ/PR</label>
            <select class="form-control" id="rfq_id" name="rfq_id" required onchange="get_enquiry_info()">
    <option value="">Select</option>

    <!-- RFQs -->
    <?php foreach ($records as $s) { ?>
        <option value="RFQ-<?php echo $s->rfq_id; ?>"
            <?php echo (isset($selected_rfq_id) && $selected_rfq_id == $s->rfq_id) ? 'selected' : ''; ?>>
            <?php echo $s->rfq_code; ?> (RFQ)
        </option>
    <?php } ?>

    <!-- Purchase Requests -->
    <?php foreach ($purchase_requests as $pr) { ?>
        <option value="PR-<?php echo $pr->pr_id; ?>"
            <?php echo (isset($selected_pr_id) && $selected_pr_id == $pr->pr_id) ? 'selected' : ''; ?>>
            <?php echo $pr->pr_code; ?> (PR)
        </option>
    <?php } ?>
</select>


          </div>
        </div>

        <!-- Row 2: Date + Branch -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="quotation_date" class="form-label">Date</label>
            <input type="date" class="form-control" name="quotation_date" id="quotation_date" value="<?php echo date('Y-m-d'); ?>">
          </div>
          <div class="col-md-6">
            <label for="branch_name" class="form-label">Branch</label>
            <input type="text" readonly name="branch_name" id="branch_name" class="form-control">
            <input type="hidden" name="branch_id" id="branch_id">
          </div>
        </div>

        <!-- Row 3: Supplier + Reference -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="supplier_name" class="form-label">Supplier</label>
            <input type="text" readonly name="supplier_name" id="supplier_name" class="form-control">
            <input type="hidden" name="supplier_id" id="supplier_id">
          </div>
          <div class="col-md-6">
            <label for="ref_no" class="form-label">Reference</label>
            <input type="text" class="form-control" name="ref_no" id="ref_no">
          </div>
        </div>

        <!-- Row 4: Project Name + Upload Document -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="project" class="form-label">Project Name</label>
            <input type="text" class="form-control" name="project" id="project">
          </div>
          <div class="col-md-6">
            <label for="quote_doc" class="form-label">Upload Document</label>
            <input type="file" class="form-control" name="quote_doc" id="quote_doc">
          </div>
        </div>

        <!-- Row 5: RFQ Created By -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="rfq_by" class="form-label">RFQ/PR Created By</label>
            <input type="text" class="form-control" name="rfq_by" id="rfq_by">
          </div>
        </div>

        <!-- RFQ Items -->
        <div class="row mb-3">
          <div class="col-12" id="rfq_items_list" style="overflow-x: auto;"></div>
        </div>

        <!-- Tax, VAT, Grand Total -->
        <div class="row mb-3">
          <div class="col-md-2">
            <label for="sub_total" class="form-label">Taxable Amount</label>
            <input type="text" class="form-control" name="sub_total" id="sub_total" readonly>
          </div>
          <div class="col-md-2">
            <label for="vat_per" class="form-label">VAT (%)</label>
            <input type="text" class="form-control" name="vat_per" id="vat_per" value="5">
          </div>
          <div class="col-md-2">
            <label for="vat_amount" class="form-label">Tax Amount</label>
            <input type="text" class="form-control" name="vat_amount" id="vat_amount">
          </div>
          <div class="col-md-2">
            <label for="grand_total" class="form-label">Grand Total</label>
            <input type="text" class="form-control" name="grand_total" id="grand_total">
          </div>
        </div>

        <!-- Prepared By + Approved By -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="sales_person" class="form-label">Prepared By</label>
            <input type="text" class="form-control" name="sales_person" id="sales_person" value="<?php echo $this->session->userdata('user_name'); ?>">
          </div>
          <div class="col-md-6">
            <label for="approved_by" class="form-label">Approved By</label>
            <input type="text" class="form-control" name="approved_by" id="approved_by">
          </div>
        </div>

        <!-- Validity + Payment Terms -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="validity" class="form-label">Validity</label>
            <input type="text" class="form-control" name="validity" id="validity">
          </div>
          <div class="col-md-6">
            <label for="payment_terms" class="form-label">Payment Terms</label>
            <input type="text" class="form-control" name="payment_terms" id="payment_terms">
          </div>
        </div>

        <!-- Delivery Terms + General Terms -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="delivery_terms" class="form-label">Delivery Terms</label>
            <textarea class="form-control" name="delivery_terms" id="delivery_terms"></textarea>
          </div>
          <div class="col-md-6">
            <label for="general_terms" class="form-label">General Terms</label>
            <textarea class="form-control" name="general_terms" id="general_terms"></textarea>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="row">
          <div class="col-12">
            <button type="submit" name="submit_action" value="save" class="btn btn-success">Save</button>
            <button type="submit" name="submit_action" value="create_po" class="btn btn-primary">Save &amp; Create PO</button>
          </div>
        </div>

      </div>
    </div>
  </div>
</form>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
  ['delivery_terms', 'general_terms'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el && el.tagName.toLowerCase() === 'textarea') {
        CKEDITOR.replace(id);
    }
});
$(document).ready(function(){
  var selected = '<?php echo isset($selected_rfq_id) ? $selected_rfq_id : ''; ?>';
  if (selected) {
    // set select value (in case select2 or not)
    $('#rfq_id').val(selected);

    // if you're using select2, update it (optional)
    if ($('#rfq_id').hasClass('select2-hidden-accessible')) {
      $('#rfq_id').trigger('change.select2');
    } else {
      $('#rfq_id').trigger('change');
    }

    // call the existing function to fetch rfq info & items
    // small timeout ensures DOM/select2 finished updating
    setTimeout(function(){
      get_enquiry_info();
    }, 150);
  }
});
function get_enquiry_info() {
    var selected = $('#rfq_id').val();
    if (!selected) return;

    var type = selected.split('-')[0]; // "RFQ" or "PR"
    var id   = selected.split('-')[1]; // actual id

    if (type === "RFQ") {
        // Existing RFQ AJAX
        $.ajax({
            async: false,
            type: "POST",
            url: "<?php echo base_url() ?>index.php/Ajax/ajax_get_rfq_info",
            data: { rfq_id: id },
            dataType: "json",
            success: function (msg) {
                $('#branch_id').val(msg.branch_id);
                $('#branch_name').val(msg.branch_name);
                $('#supplier_name').val(msg.supplier_name);
                $('#supplier_id').val(msg.supplier_id);
                $('#rfq_by').val(msg.sales_person_name);
                $('#project').val(msg.project);
                $('#ref_no').val(msg.ref);
                get_rfq_items_list(id); // load RFQ items
            }
        });
    } else if (type === "PR") {
        // Purchase Request AJAX
        $.ajax({
            async: false,
            type: "POST",
            url: "<?php echo base_url() ?>index.php/Ajax/ajax_get_pr_info",
            data: { pr_id: id },
            dataType: "json",
            success: function (msg) {
                $('#branch_id').val(msg.branch_id);
                $('#branch_name').val(msg.branch_name);
                $('#supplier_name').val(msg.supplier_name);
                $('#supplier_id').val(msg.supplier_id);
                $('#rfq_by').val(msg.created_by_name); // optional
                $('#project').val(msg.project);
                $('#ref_no').val(msg.pr_code);
                get_pr_items_list(id); // load PR items
            }
        });
    }
}

  function get_rfq_items_list(rfq_id)
  {
    
    $.ajax({
          type: "POST",
          url:"<?php echo base_url()?>index.php/Ajax/get_rfq_items_for_quote",
          data: {rfq_id:rfq_id} ,
          success: function(msg){	       	
              document.getElementById('rfq_items_list').innerHTML=msg;
        }
    });
    
  }

  function get_pr_items_list(pr_id) {
    $.ajax({
        type: "POST",
        url: "<?php echo base_url()?>index.php/Ajax/get_pr_items_for_quote",
        data: { pr_id: pr_id },
        success: function(msg){	       	
            document.getElementById('rfq_items_list').innerHTML = msg;
        }
    });
}



  $(document).ready(function () {
    // Event listener for input changes
    $(document).on('input change', '.qty, .unit_price, .dis_per, .dis_amt, .dis_per2, .dis_amt2', function () {
        var $row = $(this).closest('tr');
        calculateRow($row);
        calculateAll();
    });

    // Function to calculate row total and final unit price
    function calculateRow($row) {
        var qty = parseFloat($row.find('.qty').val()) || 0;
        var price = parseFloat($row.find('.unit_price').val()) || 0;

        var disPer1 = parseFloat($row.find('.dis_per').val()) || 0;
        var disAmt1 = parseFloat($row.find('.dis_amt').val()) || 0;

        var disPer2 = parseFloat($row.find('.dis_per2').val()) || 0;
        var disAmt2 = parseFloat($row.find('.dis_amt2').val()) || 0;

        var rowTotal = qty * price;

        // --- First Discount Calculation ---
        if ($row.find('.dis_per').is(':focus')) {
            disAmt1 = (rowTotal * disPer1) / 100;
            $row.find('.dis_amt').val(disAmt1.toFixed(2));
        } else if ($row.find('.dis_amt').is(':focus')) {
            disPer1 = rowTotal === 0 ? 0 : (disAmt1 / rowTotal) * 100;
            $row.find('.dis_per').val(disPer1.toFixed(2));
        } else {
            disAmt1 = (rowTotal * disPer1) / 100;
            $row.find('.dis_amt').val(disAmt1.toFixed(2));
        }

        var subtotalAfterFirst = rowTotal - disAmt1;

        // --- Second Discount Calculation ---
        if ($row.find('.dis_per2').is(':focus')) {
            disAmt2 = (subtotalAfterFirst * disPer2) / 100;
            $row.find('.dis_amt2').val(disAmt2.toFixed(2));
        } else if ($row.find('.dis_amt2').is(':focus')) {
            disPer2 = subtotalAfterFirst === 0 ? 0 : (disAmt2 / subtotalAfterFirst) * 100;
            $row.find('.dis_per2').val(disPer2.toFixed(2));
        } else {
            disAmt2 = (subtotalAfterFirst * disPer2) / 100;
            $row.find('.dis_amt2').val(disAmt2.toFixed(2));
        }

        var finalRowTotal = subtotalAfterFirst - disAmt2;

        // --- Final Unit Price Calculation ---
        var finalUnitPrice = (qty > 0) ? finalRowTotal / qty : 0;
        $row.find('.final_unit_price').val(finalUnitPrice.toFixed(2));

        // --- Set Total Price ---
        $row.find('.total_price').val(finalRowTotal.toFixed(2));
    }

    // Function to calculate total of all rows and apply VAT
    function calculateAll() {
        var total = 0;
        $('tbody tr').each(function () {
            var rowTotal = parseFloat($(this).find('.total_price').val()) || 0;
            total += rowTotal;
        });

        $('#sub_total').val(total.toFixed(2));

        // VAT
        var vatPer = parseFloat($('#vat_per').val()) || 0;
        var vatAmount = (total * vatPer) / 100;
        $('#vat_amount').val(vatAmount.toFixed(2));

        var grandTotal = total + vatAmount;
        $('#grand_total').val(grandTotal.toFixed(2));
    }

    // Recalculate when VAT changes
    $('#vat_per').on('input change', function () {
        calculateAll();
    });
});
$('#main').on('submit', function(e) {
    let valid = true;
    let errorMsg = '';

    // --- Validate general fields first (Quotation Code, RFQ, etc.) ---
    if ($('#quotation_code').val().trim() === '') {
        valid = false;
        errorMsg += 'Quotation Code is required.\n';
    }
    if ($('#rfq_id').val() === '') {
        valid = false;
        errorMsg += 'Please select an RFQ.\n';
    }
    if ($('#quotation_date').val() === '') {
        valid = false;
        errorMsg += 'Quotation Date is required.\n';
    }
    if ($('#branch_id').val() === '') {
        valid = false;
        errorMsg += 'Branch is required.\n';
    }
    if ($('#supplier_id').val() === '') {
        valid = false;
        errorMsg += 'Supplier is required.\n';
    }
    if ($('#ref_no').val().trim() === '') {
        valid = false;
        errorMsg += 'Reference is required.\n';
    }
    if ($('#project').val().trim() === '') {
        valid = false;
        errorMsg += 'Project Name is required.\n';
    }
    if (CKEDITOR.instances['delivery_terms'].getData().trim() === '') {
        valid = false;
        errorMsg += 'Delivery Terms are required.\n';
    }
    if (CKEDITOR.instances['general_terms'].getData().trim() === '') {
        valid = false;
        errorMsg += 'General Terms are required.\n';
    }

    // --- RFQ Items Validation ---
    const $rows = $('#rfq_items_list table tbody tr');
    if ($rows.length === 0) {
        valid = false;
        errorMsg += 'Please add at least one RFQ item.\n';
    } else {
        $rows.each(function(index, row) {
            const $row = $(row);
            const item = $row.find('select.item_select').val();
            const qty = parseFloat($row.find('input.qty').val()) || 0;
            const unitPrice = parseFloat($row.find('input.unit_price').val()) || 0;

            
            if (unitPrice <= 0) {
                valid = false;
                errorMsg += `Row ${index + 1}: Price must be greater than 0.\n`;
            }
        });
    }

    if (!valid) {
        e.preventDefault(); // stop form submission
        alert(errorMsg);
        return false;
    }
});



</script>