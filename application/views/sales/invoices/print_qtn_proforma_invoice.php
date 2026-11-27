<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
@page {
    margin: 30mm 10mm 28mm 10mm;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    color: #222;
}

/* REPEATING HEADER (Every Page) */
.header-container {
    position: fixed;
    top: -24mm;
    left: 0;
    right: 0;
    height: 20mm;
}

/* REPEATING FOOTER (Every Page) */
.footer {
    position: fixed;
    bottom: -22mm;
    left: 0;
    right: 0;
    height: 18mm;
    text-align: center;
}

.footer img {
    width: 100%;
    max-height: 65px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

td, th {
    border: 1px solid #d6d6d6;
    padding: 5px;
}

.header td {
    border: none;
}

.logo {
    max-width: 320px;
    max-height: 90px;
    display: block;
    margin-top: -6px; /* Shifts the logo image upwards independently */
}

.invoice_title {
    text-align: right;
}

.invoice_title h1 {
    margin: 0;
    font-size: 22px;
    color: #222;
    line-height: 1.1;
}

.invoice_title p {
    margin: 2px 0 0 0;
    font-size: 12px;
}

.section {
    margin-top: 12px;
}

.black {
    background: #000;
    color: #d4af37;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
}

.small {
    font-size: 10px;
}

.right {
    text-align: right;
}

.center {
    text-align: center;
}

.bold {
    font-weight: bold;
}

.amount-summary {
    width: 100%;
    border-collapse: collapse;
    margin-top: -1px; /* Seamless border join with product table */
    page-break-inside: avoid;
}

.amount-summary td {
    border: 1px solid #d6d6d6;
    padding: 6px 8px;
}

.amount-words {
    width: 62%; /* Matches # (5%) + Item Code (15%) + Description (42%) */
    vertical-align: top;
    padding-top: 12px !important;
}

.amount-label {
    width: 20%; /* Matches Price (12%) + Qty (8%) */
    text-align: right;
    font-weight: bold;
    background: #f5f5f5;
    white-space: nowrap;
}

.amount-value {
    width: 18%; /* Matches Total (18%) */
    text-align: right;
    white-space: nowrap;
}

.grand-total td:not(.amount-words) {
    background: #000;
    color: #d4af37;
    font-weight: bold;
}

.payment-term-row td:not(.amount-words) {
    background: #2C2C2C;
    color: #d4af37;
    font-weight: bold;
}

.signatures {
    margin-top: 15px;
    page-break-inside: avoid;
}
</style>
</head>
<body>

<!-- FIXED REPEATING FOOTER -->
<div class="footer">
    <img src="<?= $footerPath ?>" alt="Logo">
</div>

<!-- FIXED REPEATING HEADER -->
<div class="header-container">
    <table class="header">
        <tr>
            <td width="60%" style="vertical-align: top; padding-top: 0;">
                <img src="<?= $headerPath ?>" class="logo">
            </td>
            <td width="40%" class="invoice_title" style="vertical-align: top;">
                <h1>PROFORMA INVOICE</h1>
                <p><b>PI No :</b> <?= $pi['pi_code'] ?></p>
                <p><b>Date :</b> <?= date('M d, Y', strtotime($pi['pi_date'])) ?></p>
            </td>
        </tr>
    </table>
</div>

<!-- BUYER / SELLER -->
<table class="section">
<tr>
    <th class="black" width="50%">BUYER</th>
    <th class="black" width="50%">SELLER</th>
</tr>
<tr>
    <td>
        Company : <?= strtoupper($customer_name) ?><br>
        Contact : <?= $contact_number ?><br>
        Email : <?= $customer_email ?><br>
        Address : <?= nl2br($customer_address) ?><br>
        TRN : <?= $customer_TR_no ?>
    </td>
    <td>
        <?= strtoupper($branch_name) ?><br>
        <?= $branch_contact ?><br>
        <?= $branch_email ?><br>
        <?= nl2br($branch_address) ?><br>
        <?= $branch_location ?><br>
        TRN : <?= $branch_trn ?>
    </td>
</tr>
</table>

<!-- PROFORMA DETAILS -->
<table class="section">
    <tr>
        <th colspan="2" class="black">PROFORMA INVOICE DETAILS</th>
    </tr>
    <tr>
        <td width="35%" class="bold">Proforma Invoice No.</td>
        <td><?= $pi['pi_code'] ?></td>
    </tr>
    <tr>
        <td class="bold">Quotation No.</td>
        <td><?= $quotation['quotation_code'] ?? '' ?></td>
    </tr>
    <tr>
        <td class="bold">Customer Ref / PO No.</td>
        <td>
            <?= ($quotation['approval_remarks'] ?? '') === 'without LPO'
                ? 'N/A'
                : ($quotation['lpo_number'] ?? '') ?>
        </td>
    </tr>
    <tr>
        <td class="bold">LPO Date</td>
        <td>
            <?php
            $lpo_date = $quotation['lpo_date'] ?? '';

            if (
                !empty($lpo_date) &&
                $lpo_date != '0000-00-00' &&
                $lpo_date != '0000-00-00 00:00:00' &&
                strtotime($lpo_date) !== false
            ) {
                echo date('d/m/Y', strtotime($lpo_date));
            }
            ?>
        </td>
    </tr>
    <tr>
        <td class="bold">Payment Terms</td>
        <td>
            <?php
            if (!empty($payment_terms)) {
                $terms = [];
                foreach ($payment_terms as $term) {
                    $terms[] = rtrim(rtrim(number_format($term['payment_percent'], 2), '0'), '.') . '% ' . strtoupper($term['payment_term']);
                }
                echo implode(' , ', $terms);
            }
            ?>
        </td>
    </tr>
    <tr>
        <td class="bold">Site Location</td>
        <td><?= $project_location ?? '' ?></td>
    </tr>
</table>

<!-- PRODUCT TABLE -->
<table class="section products">
        <tr class="black">
        <th width="5%">#</th>
        <th width="15%">Item Code</th>
        <th width="42%">Description</th>
        <th width="12%">Price(<img src="<?= base_url('assets/images/currency/uae-dirham-gold.svg') ?>"
         style="width:10px; height:10px; filter: brightness(0) invert(1);">)</th>
        <th width="8%">Qty</th>
        <th width="18%">Total(<img src="<?= base_url('assets/images/currency/uae-dirham-gold.svg') ?>"
         style="width:10px; height:10px; filter: brightness(0) invert(1);">)</th>
    </tr>

    <?php
    $i=1;
    foreach($products as $prd){
    ?>
    <tr>
        <td class="center" width="5%"><?= $i++ ?></td>
        <td width="15%"><?= $prd['item_code'] ?></td>
        <td width="42%">
            <b><?= strtoupper($prd['item_name']) ?></b>
            <?php if(!empty($prd['prd_description'])){ ?>
            <br>
            <span class="small"><?= nl2br($prd['prd_description']) ?></span>
            <?php } ?>
        </td>
        <td class="right" width="12%"><?= number_format($prd['unit_price'],2) ?></td>
        <td class="center" width="8%"><?= number_format($prd['qty'],0) ?></td>
        <td class="right" width="18%"><?= number_format($prd['amount'],2) ?></td>
    </tr>
    <?php } ?>
</table>

<?php
$valid_payment_terms = [];

if (!empty($payment_terms)) {
    foreach ($payment_terms as $term) {

        $payment_percent = !empty($term['payment_percent'])
            ? (float)$term['payment_percent']
            : 0;

        $required_amount = !empty($term['required_amount'])
            ? (float)$term['required_amount']
            : 0;

        if ($required_amount > 0) {
            $amount = $required_amount;
        } elseif ($payment_percent > 0) {
            $amount = (($quotation['grand_total'] ?? 0) * $payment_percent) / 100;
        } else {
            continue;
        }

        $valid_payment_terms[] = [
            'payment_percent' => $payment_percent,
            'payment_term'    => $term['payment_term'] ?? '',
            'amount'          => $amount
        ];
    }
}
?>

<!-- AMOUNT SUMMARY TABLE -->
<table class="amount-summary">
    <tr>
        <!-- LEFT SIDE: AMOUNT IN WORDS -->
        <td class="amount-words" rowspan="<?= 5 + count($valid_payment_terms) ?>">
            <strong>Amount in Words:</strong>
            <br><br>
            <?= numberToWordsCurrency(
                $quotation['grand_total'] ?? 0,
                'AED'
            ); ?>
        </td>

        <!-- RIGHT SIDE: SUMMARY BREAKDOWN -->
        <td class="amount-label">Gross</td>
        <td class="amount-value">
            <?= number_format($quotation['sub_total'] ?? 0, 2) ?>
        </td>
    </tr>

    <tr>
        <td class="amount-label">Discount</td>
        <td class="amount-value">
            <?= number_format($quotation['discount_amount'] ?? 0, 2) ?>
        </td>
    </tr>

    <tr>
        <td class="amount-label">Net</td>
        <td class="amount-value">
            <?= number_format(
                ($quotation['sub_total'] ?? 0) - ($quotation['discount_amount'] ?? 0),
                2
            ) ?>
        </td>
    </tr>

    <tr>
        <td class="amount-label">VAT (5%)</td>
        <td class="amount-value">
            <?= number_format($quotation['vat_amount'] ?? 0, 2) ?>
        </td>
    </tr>

    <!-- <tr class="grand-total">
        <td class="amount-label">Grand Total</td>
        <td class="amount-value">
            <?= number_format($quotation['grand_total'] ?? 0, 2) ?>
        </td>
    </tr> -->

  <tr class="grand-total">
    <td class="amount-label">Grand Total</td>

    <td class="amount-value" style="width:90px; white-space:nowrap;">
        <img src="<?= base_url('assets/images/currency/uae-dirham-black.svg') ?>"
             style="width:10px; height:10px; vertical-align:middle;">
        <?= number_format($quotation['grand_total'] ?? 0, 2) ?>
    </td>
</tr>

   <?php foreach ($valid_payment_terms as $term) { ?>
    <tr class="payment-term-row black">
        <td class="amount-label" style="background:#2C2C2C; color:#d4af37;">
            Amount to be Paid
            <?php if ($term['payment_percent'] > 0) { ?>
                <?= rtrim(rtrim(number_format($term['payment_percent'], 2), '0'), '.') ?>%
            <?php } ?>
            <?= strtoupper($term['payment_term']) ?>
        </td>

        <td class="amount-value" style="white-space: nowrap;">
            <img src="<?= base_url('assets/images/currency/uae-dirham-gold.svg') ?>"
                 style="width:10px; height:10px; vertical-align:middle; display:inline-block;">
            <?= number_format($term['amount'], 2) ?>
        </td>
    </tr>
<?php } ?>
</table>

<!-- PAYMENT DETAILS -->
<table style="width:100%; border-collapse:collapse; margin-top:15px; font-size:12px; page-break-inside: avoid;">
    <tr>
        <td colspan="2" style="background:#2C2C2C;color:#C49A00;padding:6px;font-weight:bold;">
            PAYMENT DETAILS
        </td>
    </tr>
    <tr>
        <td width="35%" style="border:1px solid #ccc;padding:6px;font-weight:bold;">Beneficiary</td>
        <td style="border:1px solid #ccc;padding:6px;"><?= $branch_name ?></td>
    </tr>
    <tr>
        <td style="border:1px solid #ccc;padding:6px;font-weight:bold;">Bank Name</td>
        <td style="border:1px solid #ccc;padding:6px;">
            <?= !empty($pi_bank_data) && isset($pi_bank_data->bank_name) ? $pi_bank_data->bank_name : '' ?>
        </td>
    </tr>
    <tr>
        <td style="border:1px solid #ccc;padding:6px;font-weight:bold;">Account Name</td>
        <td style="border:1px solid #ccc;padding:6px;">
            <?= !empty($pi_bank_data) && isset($pi_bank_data->bank_account_name) ? $pi_bank_data->bank_account_name : '' ?>
        </td>
    </tr>
    <tr>
        <td style="border:1px solid #ccc;padding:6px;font-weight:bold;">Account Number</td>
        <td style="border:1px solid #ccc;padding:6px;">
            <?= !empty($pi_bank_data) && isset($pi_bank_data->bank_account) ? $pi_bank_data->bank_account : '' ?>
        </td>
    </tr>
    <tr>
        <td style="border:1px solid #ccc;padding:6px;font-weight:bold;">IBAN</td>
        <td style="border:1px solid #ccc;padding:6px;">
            <?= !empty($pi_bank_data) && isset($pi_bank_data->bank_iban) ? $pi_bank_data->bank_iban : '' ?>
        </td>
    </tr>
    <tr>
        <td style="border:1px solid #ccc;padding:6px;font-weight:bold;">SWIFT Code</td>
        <td style="border:1px solid #ccc;padding:6px;">
            <?= !empty($pi_bank_data) && isset($pi_bank_data->bank_swift) ? $pi_bank_data->bank_swift : '' ?>
        </td>
    </tr>
</table>

<div style="margin-top:15px;background:#2C2C2C;color:#C49A00;padding:6px;font-weight:bold; page-break-inside: avoid;">
TERMS & CONDITIONS
</div>

<div style="border:1px solid #ccc;padding:10px;font-size:12px;line-height:20px; page-break-inside: avoid;">
    <ol style="margin:0;padding-left:20px;">
        <li>This Proforma Invoice is issued for payment purposes and is subject to the agreed quotation terms and conditions.</li>
        <li>Prices are in UAE Dirhams (AED).</li>
        <li>Any additional works or materials not mentioned in the quotation will be charged separately.</li>
        <li>Payment should be made to the company bank account mentioned above.</li>
        <li>Delivery / installation will be scheduled upon receipt of the agreed payment.</li>
        <?php if (trim($pi['remarks'] ?? '') !== ''): ?>
            <li>Remarks: <?= nl2br(htmlspecialchars($pi['remarks'])) ?></li>
        <?php endif; ?>
    </ol>
</div>

<!-- Signatures Section -->
<table width="100%" class="signatures" style="border-collapse:collapse; table-layout:fixed;">
    <tr>
        <td style="text-align:left; vertical-align:top; width:33%; padding-top:10px; padding-left:5px; padding-right:5px; border:none;">
            <strong>Prepared By:</strong><br>
            <?php if (!empty($prepared_signature)) { ?>
                <img src="<?= base_url('public/employee/' . $prepared_signature) ?>" style="height:70px; margin-top:5px;"><br>
            <?php } ?>
            <span><?= htmlspecialchars($prepared_by_name ?? '') ?></span><br>
            <?php if (!empty($prepared_by_contact)) { ?>
                <span><?= htmlspecialchars($prepared_by_contact) ?></span>
            <?php } ?>
        </td>

        <td colspan="3" style="text-align:center; padding-top:10px; border:none;">
            <?php if (!empty($branch_stamp)) { 
                $path = FCPATH . ltrim($branch_stamp, './');
                if (file_exists($path)) {
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                ?>
                    <img src="<?= $base64 ?>" style="max-width:200px; max-height:140px;">
                <?php } ?>
            <?php } ?>
        </td>
    </tr>
</table>

</body>
</html>