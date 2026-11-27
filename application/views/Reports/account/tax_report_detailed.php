<?php
  // Calculate Totals for Detailed View
  $v_out_vat = 0;
  if (!empty($voucher_records->output)) {
      foreach ($voucher_records->output as $row) { $v_out_vat += $row->vat_amount; }
  }

  $v_in_vat = 0;
  if (!empty($voucher_records->input)) {
      foreach ($voucher_records->input as $row) { $v_in_vat += $row->vat_amount; }
  }

  $s_vat = 0;
  if (!empty($sales_records)) {
      foreach ($sales_records as $row) { $s_vat += isset($row->vat) ? $row->vat : 0; }
  }

  $p_vat = 0;
  if (!empty($purchase_records)) {
      foreach ($purchase_records as $row) { $p_vat += isset($row->vat) ? $row->vat : 0; }
  }

  $total_output_vat = $s_vat + $v_out_vat;
  $total_input_vat  = $p_vat + $v_in_vat;
  $net_vat_payable  = $total_output_vat - $total_input_vat;
?>

<h5 class="mb-3">
  Tax Details 
  (<?php echo isset($from_date) ? date('d-M-Y', strtotime($from_date)) : ''; ?> 
   to 
   <?php echo isset($to_date) ? date('d-M-Y', strtotime($to_date)) : ''; ?>)
</h5>

<!-- NET VAT PAYABLE SUMMARY BOX -->
<div class="card bg-light border-primary mb-4">
  <div class="card-body">
    <h5 class="text-primary border-bottom pb-2">VAT Payable Calculation</h5>
    <div class="row text-center mt-3">
      <div class="col-md-4">
        <h6>Total Output VAT</h6>
        <h4 class="text-success"><?php echo number_format($total_output_vat, 2); ?></h4>
      </div>
      <div class="col-md-4">
        <h6>Total Input VAT</h6>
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

<!-- Output VAT (CR) Vouchers -->
<h6 class="mt-4">Voucher / Journal Output VAT (CR)</h6>

<div class="dt-responsive table-responsive mb-4">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Sr.No</th>
        <th>Date</th>
        <th>Voucher Code</th>
        <th>Voucher Type</th>
        
        <th class="text-end">Taxable Amount</th>
        <th class="text-end">VAT</th>
        <th class="text-end">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (!empty($voucher_records->output)) {
          $i = 1;
          $grand_tax = 0;
          $grand_vat = 0;

          foreach ($voucher_records->output as $row) {
              $taxable = $row->taxable_amount;
              $vat     = $row->vat_amount;
              $total   = $row->total;

              $grand_tax += $taxable;
              $grand_vat += $vat;
      ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo date('d-M-Y', strtotime($row->voucher_date)); ?></td>
        <td><?php echo $row->voucher_code; ?></td>
        <td>
          <?php 
            $voucher_types = [
              'C' => 'Credit Note',
              'J' => 'Journal Voucher',
              'P' => 'Payment Voucher',
              'R' => 'Receipt Voucher',
              'D' => 'Debit Note',
              'N' => 'Contra Entry'
            ];

            $type_code = strtoupper(trim($row->voucher_type));
            echo isset($voucher_types[$type_code]) ? $voucher_types[$type_code] : $row->voucher_type;
          ?>
        </td>
        
        <td class="text-end"><?php echo number_format($taxable, 2); ?></td>
        <td class="text-end"><?php echo number_format($vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($total, 2); ?></td>
      </tr>
      <?php
          }
      } else {
      ?>
      <tr>
        <td colspan="8" class="text-center text-muted">No Output (CR) vouchers found.</td>
      </tr>
      <?php } ?>
    </tbody>
    <?php if (!empty($voucher_records->output)) { ?>
    <tfoot>
      <tr class="fw-bold">
        <td colspan="4" class="text-end">Total</td>
        <td class="text-end"><?php echo number_format($grand_tax, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_tax + $grand_vat, 2); ?></td>
      </tr>
    </tfoot>
    <?php } ?>
  </table>
</div>

<!-- Input VAT (DR) -->
<h6 class="mt-4">Voucher / Journal Input VAT (DR)</h6>
<div class="dt-responsive table-responsive mb-4">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Sr.No</th>
        <th>Date</th>
        <th>Voucher Code</th>
        <th>Voucher Type</th>
       
        <th class="text-end">Taxable Amount</th>
        <th class="text-end">VAT</th>
        <th class="text-end">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (!empty($voucher_records->input)) {
          $i = 1;
          $grand_tax = 0;
          $grand_vat = 0;

          foreach ($voucher_records->input as $row) {
              $taxable = $row->taxable_amount;
              $vat     = $row->vat_amount;
              $total   = $row->total;

              $grand_tax += $taxable;
              $grand_vat += $vat;
      ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo date('d-M-Y', strtotime($row->voucher_date)); ?></td>
        <td><?php echo $row->voucher_code; ?></td>
        <td>
          <?php 
            $voucher_types = [
              'C' => 'Credit Note',
              'J' => 'Journal Voucher',
              'P' => 'Payment Voucher',
              'R' => 'Receipt Voucher',
              'D' => 'Debit Note',
              'N' => 'Contra Entry'
            ];

            $type_code = strtoupper(trim($row->voucher_type));
            echo isset($voucher_types[$type_code]) ? $voucher_types[$type_code] : $row->voucher_type;
          ?>
        </td>
        
        <td class="text-end"><?php echo number_format($taxable, 2); ?></td>
        <td class="text-end"><?php echo number_format($vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($total, 2); ?></td>
      </tr>
      <?php
          }
      } else {
      ?>
      <tr>
        <td colspan="7" class="text-center text-muted">No Input (DR) vouchers found.</td>
      </tr>
      <?php } ?>
    </tbody>
    <?php if (!empty($voucher_records->input)) { ?>
    <tfoot>
      <tr class="fw-bold">
        <td colspan="4" class="text-end">Total</td>
        <td class="text-end"><?php echo number_format($grand_tax, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_tax + $grand_vat, 2); ?></td>
      </tr>
    </tfoot>
    <?php } ?>
  </table>
</div>

<!-- Sales / Output VAT -->
<h6 class="mt-4">Sales / Output VAT</h6>
<div class="dt-responsive table-responsive mb-4">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Sr.No</th>
        <th>Date</th>
        <th>Invoice No</th>
        <th>Customer</th>
        <th class="text-end">Taxable Amount</th>
        <th class="text-end">VAT</th>
        <th class="text-end">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (isset($sales_records) && !empty($sales_records)) {
          $i = 1;
          $grand_tax = 0;
          $grand_vat = 0;

          foreach ($sales_records as $row) {
              $taxable = isset($row->taxable) ? $row->taxable : 0;
              $vat = isset($row->vat) ? $row->vat : 0;
              $total = $taxable + $vat;

              $grand_tax += $taxable;
              $grand_vat += $vat;
      ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo isset($row->invoice_date) ? date('d-M-Y', strtotime($row->invoice_date)) : ''; ?></td>
        <td><?php echo isset($row->invoice_code) ? $row->invoice_code : ''; ?></td>
        <td><?php echo isset($row->customer_name) ? $row->customer_name : ''; ?></td>
        <td class="text-end"><?php echo number_format($taxable, 2); ?></td>
        <td class="text-end"><?php echo number_format($vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($total, 2); ?></td>
      </tr>
      <?php
          }
      } else {
      ?>
      <tr>
        <td colspan="7" class="text-center text-muted">No sales records found for selected date range.</td>
      </tr>
      <?php } ?>
    </tbody>
    <?php if (isset($sales_records) && !empty($sales_records)) { ?>
    <tfoot>
      <tr class="fw-bold">
        <td colspan="4" class="text-end">Total</td>
        <td class="text-end"><?php echo number_format($grand_tax, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_tax + $grand_vat, 2); ?></td>
      </tr>
    </tfoot>
    <?php } ?>
  </table>
</div>

<!-- Purchase / Input VAT -->
<h6 class="mt-4">Purchase / Input VAT</h6>
<div class="dt-responsive table-responsive mb-4">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>Sr.No</th>
        <th>Date</th>
        <th>GRN / PO No</th>
        <th>Supplier</th>
        <th class="text-end">Taxable Amount</th>
        <th class="text-end">VAT</th>
        <th class="text-end">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (isset($purchase_records) && !empty($purchase_records)) {
          $i = 1;
          $grand_tax = 0;
          $grand_vat = 0;

          foreach ($purchase_records as $row) {
              $taxable = isset($row->taxable) ? $row->taxable : 0;
              $vat = isset($row->vat) ? $row->vat : 0;
              $total = $taxable + $vat;

              $grand_tax += $taxable;
              $grand_vat += $vat;
      ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo isset($row->grn_date) ? date('d-M-Y', strtotime($row->grn_date)) : ''; ?></td>
        <td><?php echo isset($row->grn_code) ? $row->grn_code : ''; ?></td>
        <td><?php echo isset($row->supplier_name) ? $row->supplier_name : ''; ?></td>
        <td class="text-end"><?php echo number_format($taxable, 2); ?></td>
        <td class="text-end"><?php echo number_format($vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($total, 2); ?></td>
      </tr>
      <?php
          }
      } else {
      ?>
      <tr>
        <td colspan="7" class="text-center text-muted">No purchase records found for selected date range.</td>
      </tr>
      <?php } ?>
    </tbody>
    <!-- FIX: Checked purchase_records instead of purchase_summary -->
    <?php if (isset($purchase_records) && !empty($purchase_records)) { ?>
    <tfoot>
      <tr class="fw-bold">
        <td colspan="4" class="text-end">Total</td>
        <td class="text-end"><?php echo number_format($grand_tax, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_vat, 2); ?></td>
        <td class="text-end"><?php echo number_format($grand_tax + $grand_vat, 2); ?></td>
      </tr>
    </tfoot>
    <?php } ?>
  </table>
</div>