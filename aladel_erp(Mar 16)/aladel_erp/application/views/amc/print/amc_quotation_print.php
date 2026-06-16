<?php
$this->load->helper('menu_helper.php');

// Company details
$company = $comapny_records[0] ?? null;

// Quotation details
$record = $records1[0] ?? null;
$amc_discount = $record->amc_discount ?? 0;
$quotation_date = !empty($record->revision_date) 
    ? date('d-M-Y', strtotime($record->revision_date)) 
    : date('d-M-Y', strtotime($record->quotation_date));
?>

<html>
<head>
    <title>AMC Quotation</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #BFC9CA; }
        .text-right { text-align: right; }
        .no-border { border: none; }
        @media print {
            body { margin: 0; }
            footer { position: fixed; bottom: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <?php if (!empty($company)): ?>
    <table class="no-border">
        <tr>
            <td>
                <b><?php echo $company->company_name; ?></b><br>
                <?php echo $company->company_address; ?>, <?php echo $company->company_city; ?>, <?php echo $company->company_country; ?> - <?php echo $company->company_pincode; ?><br>
                Tel: <?php echo $company->company_telephone; ?> | Email: <?php echo $company->company_email_id; ?>
            </td>
        </tr>
    </table>
    <hr>
    <?php endif; ?>

    <!-- Quotation Info -->
    <h2 align="center">ANNUAL MAINTENANCE PROPOSAL</h2>

    <table class="no-border">
        <tr><td>Date: <?php echo $quotation_date; ?></td></tr>
        <tr><td>Quote Ref: <?php echo $record->quotation_code ?? ''; ?></td></tr>
    </table>

    <!-- Customer Info -->
    <h3>To:</h3>
    <p>
        <b><?php echo $record->customer_name ?? ''; ?></b><br>
        <?php echo $record->billing_state ?? ''; ?><br>
        <?php echo $record->billing_country ?? ''; ?><br>
        Attention: <?php echo $record->cp_name ?? ''; ?><br>
        Mobile: <?php echo $record->cp_mobile ?? ''; ?>
    </p>

    <!-- Table of Items -->
    <h4>Offered Prices</h4>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>Particulars</th>
                <th>Quantity</th>
                <th>Price (AED)</th>
                <th>Total (AED)</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $grand_total_calc = 0;
        foreach ($records2 as $i => $item): 
            $total = ($item->total - ($item->dis_val ?? 0));
            $grand_total_calc += $total;
        ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo $item->product_id; ?></td>
                <td><?php echo $item->quantity; ?></td>
                <td><?php echo $item->price; ?></td>
                <td class="text-right"><?php echo number_format($total, 2); ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if($amc_discount > 0): ?>
            <tr>
                <td colspan="4" class="text-right"><b>AMC Discount</b></td>
                <td class="text-right"><?php echo number_format($amc_discount, 2); ?></td>
            </tr>
        <?php endif; ?>

            <tr>
                <td colspan="4" class="text-right"><b>Grand Total</b></td>
                <td class="text-right"><?php echo number_format($grand_total_calc - $amc_discount + ($record->vat_amt ?? 0), 2); ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Scope of Work -->
    <h4>Scope of Work</h4>
    <p><?php echo nl2br($record->scope_work ?? ''); ?></p>

    <!-- Terms -->
    <h4>Payment Terms</h4>
    <p><?php echo nl2br($record->payment_term ?? ''); ?></p>

    <h4>Exclusion Terms</h4>
    <p><?php echo nl2br($record->exclusion_terms ?? ''); ?></p>

    <h4>PPM & Reactive Calls</h4>
    <p><?php echo nl2br($record->ppm_details ?? ''); ?></p>

    <!-- Footer -->
    <!-- <footer>
        <hr>
        <p align="center"><?php echo $company->company_name ?? ''; ?> | Authorized Signatory</p>
    </footer> -->

</body>
</html>
