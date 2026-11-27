<?php
  // Extract values with fallback to 0
  $v_in_vat   = isset($voucher_summary->input['vat']) ? $voucher_summary->input['vat'] : 0;
  $v_out_vat  = isset($voucher_summary->output['vat']) ? $voucher_summary->output['vat'] : 0;
  $s_vat      = isset($sales_records->vat) ? $sales_records->vat : 0;
  $p_vat      = isset($purchase_summary->vat) ? $purchase_summary->vat : 0;

  // Calculate Net VAT (Output VAT - Input VAT)
  $total_output_vat = $s_vat + $v_out_vat;
  $total_input_vat  = $p_vat + $v_in_vat;
  $net_vat_payable  = $total_output_vat - $total_input_vat;
?>

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5>
        Tax Summary 
        (<?php echo isset($from_date) ? date('d-M-Y', strtotime($from_date)) : ''; ?> 
         to 
         <?php echo isset($to_date) ? date('d-M-Y', strtotime($to_date)) : ''; ?>)
      </h5>
      
      <!-- Drill Down to Detailed Report -->
      <button type="button" class="btn btn-outline-primary btn-sm" onclick="drillDownDetailed()">
        <i class="fa fa-list-alt"></i> Drill Down to Detailed View
      </button>
    </div>

    <!-- NET VAT PAYABLE SUMMARY BOX -->
    <div class="card bg-light border-primary mb-4">
      <div class="card-body">
        <h5 class="text-primary border-bottom pb-2">VAT Payable Summary</h5>
        <div class="row text-center mt-3">
          <div class="col-md-4">
            <h6>Total Output VAT (Sales + Vouchers)</h6>
            <h4 class="text-success"><?php echo number_format($total_output_vat, 2); ?></h4>
          </div>
          <div class="col-md-4">
            <h6>Total Input VAT (Purchases + Vouchers)</h6>
            <h4 class="text-danger"><?php echo number_format($total_input_vat, 2); ?></h4>
          </div>
          <div class="col-md-4">
            <h6>Net VAT Payable / (Refundable)</h6>
            <h4 class="<?php echo $net_vat_payable >= 0 ? 'text-primary' : 'text-warning'; ?>">
              <?php echo number_format($net_vat_payable, 2); ?>
            </h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Voucher VAT Summary -->
    <h6 class="mt-4">Voucher VAT Summary</h6>
    <div class="dt-responsive table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Type</th>
            <th class="text-end">Taxable Amount</th>
            <th class="text-end">VAT</th>
            <th class="text-end">Total (Taxable + VAT)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (isset($voucher_summary) && !empty($voucher_summary)) { ?>
          <tr>
            <td>Input VAT (Dr)</td>
            <td class="text-end"><?php echo number_format(isset($voucher_summary->input['taxable']) ? $voucher_summary->input['taxable'] : 0, 2); ?></td>
            <td class="text-end"><?php echo number_format($v_in_vat, 2); ?></td>
            <td class="text-end"><?php echo number_format(isset($voucher_summary->input['total']) ? $voucher_summary->input['total'] : 0, 2); ?></td>
          </tr>
          <tr>
            <td>Output VAT (Cr)</td>
            <td class="text-end"><?php echo number_format(isset($voucher_summary->output['taxable']) ? $voucher_summary->output['taxable'] : 0, 2); ?></td>
            <td class="text-end"><?php echo number_format($v_out_vat, 2); ?></td>
            <td class="text-end"><?php echo number_format(isset($voucher_summary->output['total']) ? $voucher_summary->output['total'] : 0, 2); ?></td>
          </tr>
          <?php } else { ?>
          <tr>
            <td colspan="4" class="text-center text-muted">No voucher VAT data found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Output VAT (Sales) -->
    <h6 class="mt-4">Output VAT (Sales)</h6>
    <div class="dt-responsive table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Sr.No</th>
            <th class="text-end">Taxable Amount</th>
            <th class="text-end">VAT</th>
          </tr>
        </thead>
        <tbody>
          <?php if (isset($sales_records) && !empty($sales_records)) { ?>
          <tr>
            <td>1</td>
            <td class="text-end"><?php echo number_format(isset($sales_records->taxable) ? $sales_records->taxable : 0, 2); ?></td>
            <td class="text-end"><?php echo number_format($s_vat, 2); ?></td>
          </tr>
          <?php } else { ?>
          <tr>
            <td colspan="3" class="text-center text-muted">No sales records found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Input VAT (Purchases / GRN) -->
    <h6 class="mt-4">Input VAT (Purchases)</h6>
    <div class="dt-responsive table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Sr.No</th>
            <th class="text-end">Taxable Amount</th>
            <th class="text-end">VAT</th>
            <th class="text-end">Total (Taxable + VAT)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (isset($purchase_summary) && !empty($purchase_summary)) { 
            $p_tax = isset($purchase_summary->taxable) ? $purchase_summary->taxable : 0;
            $p_tot = isset($purchase_summary->total) ? $purchase_summary->total : ($p_tax + $p_vat);
          ?>
          <tr>
            <td>1</td>
            <td class="text-end"><?php echo number_format($p_tax, 2); ?></td>
            <td class="text-end"><?php echo number_format($p_vat, 2); ?></td>
            <td class="text-end"><?php echo number_format($p_tot, 2); ?></td>
          </tr>
          <?php } else { ?>
          <tr>
            <td colspan="4" class="text-center text-muted">No purchase records found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<script>
function drillDownDetailed() {
    // 1. Set the dropdown to 'detailed'
    $('#report_type').val('detailed');

    // 2. Trigger the auto-trigger change event to fire the AJAX call
    $('#report_type').trigger('change');

    // 3. Smooth scroll back up to the report section or filters
    $('html, body').animate({
        scrollTop: $("#ledger_report_form").offset().top - 20
    }, 'fast');
}
</script>