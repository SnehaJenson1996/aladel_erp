<?php
if (empty($quotation_master)) {
    echo "<div class='alert alert-warning'>Quotation details not found.</div>";
    return;
}

$quotation = is_array($quotation_master) ? $quotation_master[0] : $quotation_master;
?>

<input type="hidden" id="quotation_total" value="<?= number_format($quotation['grand_total'],2,'.','');?>">

<div class="row">
    <div class="col-md-4">
        <label>Quotation No</label>
        <input type="text" class="form-control" readonly value="<?= $quotation['quotation_code']; ?>">
    </div>

    <div class="col-md-4">
        <label>Quotation Date</label>
        <input type="text" class="form-control" readonly value="<?= date('d-m-Y',strtotime($quotation['quotation_date'])); ?>">
    </div>

    <div class="col-md-4">
        <label>Customer</label>
        <input type="text" class="form-control" readonly value="<?= $quotation['customer_name']; ?>">
    </div>
</div>
<br>

<div class="row">
    <div class="col-md-4">
        <label>Project</label>
        <input type="text"
               name="project_name"
               id="project_name"
               class="form-control"
               value="<?= htmlspecialchars($quotation['project_name'] ?? ''); ?>">
    </div>

   <div class="col-md-4">
    <label>Location</label>
    <input type="text"
           name="location"
           id="location"
           class="form-control"
           value="<?= htmlspecialchars($project_location ?? ''); ?>">
</div>

    <div class="col-md-4">
        <label>Prepared By</label>
        <input type="text"
               class="form-control"
               readonly
               value="<?= htmlspecialchars($quotation['prepared_by_name'] ?? ''); ?>">
    </div>
</div>

<br>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Item Code</th>
            <th>Item</th>
            <th>Description</th>
            <th width="80">Qty</th>
            <th width="80">Unit</th>
            <th width="120">Rate</th>
            <th width="120">Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i=1;
        foreach($quotation_products as $row){
        ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $row['item_code']; ?></td>
            <td><?= $row['item_name']; ?></td>
            <td><?= $row['prd_description']; ?></td>
            <td class="text-right"><?= $row['qty']; ?></td>
            <td><?= $row['unit_name']; ?></td>
            <td class="text-right">
                <?= number_format($row['unit_price'],2); ?>
            </td>
            <td class="text-right">
                <?= number_format($row['amount'],2); ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<!-- Totals Section -->

<div class="row mb-3">

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Sub Total</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['sub_total'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Margin</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['margin_amount'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Freight</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['freight_amount'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Bank Charge</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['bank_charge'], 2); ?>"
               readonly>
    </div>

</div>


<div class="row mb-3">

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Travel Expense</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['travel_expense'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Inspection Cost</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['inspection_cost'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Other Charge</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['other_charge'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Discount</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['discount_amount'], 2); ?>"
               readonly>
    </div>

</div>


<div class="row mb-3">

    <div class="col-md-3 col-sm-6 mb-2">
        <label>Total Before VAT</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['total_before_vat'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>VAT %</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['vat_percentage'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label>VAT Amount</label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['vat_amount'], 2); ?>"
               readonly>
    </div>

    <div class="col-md-3 col-sm-6 mb-2">
        <label><strong>Grand Total</strong></label>
        <input type="text"
               class="form-control"
               value="<?= number_format($quotation['grand_total'], 2); ?>"
               readonly
               style="font-weight:bold;">
    </div>

</div>
<!--Bank account details--->
<div class="x_content well mt-4 inv_bank_details">
    <?php echo $bank_table; ?>
</div>