<style>
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
}

table th,
table td {
    border: 1px solid #000;
    padding: 5px;
    vertical-align: top;
}

th {
    background: #d9d9d9;
    text-align: center;
}
</style>

<?php
$buyer_client = $customer_name ?? $quotation_details['customer_name'] ?? '';
$buyer_contact = $contact_number ?? $quotation_details['contact_number'] ?? '';
$buyer_email = $customer_email ?? $quotation_details['customer_email'] ?? '';
$buyer_address = $customer_address ?? $quotation_details['customer_address'] ?? '';
$buyer_attn = $contact_name ?? $quotation_details['contact_name'] ?? '';
$buyer_trn = $customer_TR_no ?? $quotation_details['customer_TR_no'] ?? '';

$seller_name = $branch_name ?? $quotation_details['branch_name'] ?? '';
$seller_contact = $branch_contact ?? $quotation_details['branch_contact'] ?? '';
$seller_email = $branch_email ?? $quotation_details['branch_email'] ?? '';
$seller_address = trim($branch_address ?? $quotation_details['branch_address'] ?? '');
$seller_location = trim($branch_location ?? $quotation_details['branch_location'] ?? '');
$seller_trn = $branch_trn ?? $quotation_details['branch_trn'] ?? '';
?>

<!-- ================= QUOTATION HEADER ================= -->
<table style="width:100%; border-collapse:collapse; table-layout:fixed;" border="1">
    <tr>
        <th colspan="6">QUOTATION</th>
    </tr>

    <tr>
        <td style="padding:6px; width:15%;"><b>Quotation No</b></td>
        <td style="padding:6px; width:20%;"><?= $quotation_details['quotation_code'] ?></td>

        <td style="padding:6px; width:10%;"><b>Date</b></td>
        <td style="padding:6px; width:20%;"><?= date('d-m-Y', strtotime($quotation_details['quotation_date'])) ?></td>

        <td style="padding:6px; width:17%;"></td>
        <td style="padding:6px; width:18%;"></td>
    </tr>
</table>

<!-- ================= SELLER / BUYER ================= -->
<table style="width:100%; border-collapse:collapse; table-layout:fixed;" border="1">
    <tr>
        <td colspan="3" style="padding:8px; vertical-align:top;">
            <b>BUYER</b><br><br>
            <strong>Client: <?= htmlspecialchars($buyer_client) ?></strong><br>
            Contact: <?= htmlspecialchars($buyer_contact) ?><br>
            Email: <?= htmlspecialchars($buyer_email) ?><br>
            Address: <?= htmlspecialchars($buyer_address) ?><br>
            Attn To: <?= htmlspecialchars($buyer_attn) ?><br>
            TRN No: <?= htmlspecialchars($buyer_trn) ?>
        </td>

        <td colspan="3" style="padding:8px; vertical-align:top;">
            <b>SELLER</b><br><br>
            <strong><?= htmlspecialchars(strtoupper($seller_name)) ?></strong><br>
            <?= !empty($seller_contact) ? htmlspecialchars($seller_contact) . '<br>' : '' ?>
            <?= !empty($seller_email) ? htmlspecialchars($seller_email) . '<br>' : '' ?>
            <?= !empty($seller_address) ? nl2br(htmlspecialchars($seller_address)) . '<br>' : '' ?>
            <?= !empty($seller_location) ? nl2br(htmlspecialchars($seller_location . ', UNITED ARAB EMIRATES')) . '<br>' : '' ?>
            <?= !empty($seller_trn) ? 'TRN: ' . htmlspecialchars($seller_trn) : '' ?>
        </td>
    </tr>
</table>

<!-- ================= PROJECT ================= -->
<table style="width:100%; border-collapse:collapse; table-layout:fixed;" border="1">
    <tr>
        <td colspan="3">
            Project Name : <b><?= $quotation_details['project_name'] ?></b>
        </td>

        <td colspan="3">
            Title : <b><?= $main_heading ?></b>
        </td>
    </tr>
</table>

<!-- ================= PRODUCTS ================= -->
<table>
    <tr>
        <th>#</th>
        <th>Reference</th>
        <th>Item Description</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Amount</th>
    </tr>

    <?php $i = 1; foreach ($quotation_products as $row) { ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= $row['item_code'] ?></td>
        <td>
            <b><?= $row['item_name'] ?></b><br>
            <?= $row['prd_description'] ?>
        </td>
        <td><?= number_format($row['qty'], 2) ?></td>
        <td><?= number_format($row['unit_price'], 2) ?></td>
        <td><?= number_format($row['qty'] * $row['unit_price'], 2) ?></td>
    </tr>
    <?php } ?>
</table>

<!-- ================= AMOUNT IN WORDS ================= -->
<table>
    <tr>
        <td colspan="5"><b>Amount in Words</b></td>
        <td>
            <?= numberToWordsAED((float)($quotation_details['grand_total'] ?? 0)); ?>
        </td>
    </tr>
</table>

<!-- ================= TOTALS ================= -->
<table>
    <tr>
        <td colspan="5" align="right"><b>Sub Total</b></td>
        <td><?= number_format($quotation_details['sub_total'] ?? 0, 2) ?></td>
    </tr>

    <tr>
        <td colspan="5" align="right"><b>Discount</b></td>
        <td><?= number_format($quotation_details['discount_amount'] ?? 0, 2) ?></td>
    </tr>

    <tr>
        <td colspan="5" align="right"><b>VAT (<?= $quotation_details['vat_percentage'] ?? 0 ?>%)</b></td>
        <td><?= number_format($quotation_details['vat_amount'] ?? 0, 2) ?></td>
    </tr>

    <tr>
        <td colspan="5" align="right"><b>Grand Total</b></td>
        <td><b><?= number_format($quotation_details['grand_total'] ?? 0, 2) ?></b></td>
    </tr>
</table>

<!-- ================= NOTES ================= -->
<table>
    <tr>
        <th colspan="6">Notes</th>
    </tr>
    <tr>
        <td colspan="6"><?= $quotation_details['notes'] ?? '' ?></td>
    </tr>
</table>

<!-- ================= TERMS ================= -->
<table>
    <tr>
        <th colspan="6">Terms & Conditions</th>
    </tr>

    <tr>
        <td colspan="2"><b>Validity</b></td>
        <td colspan="4"><?= $quotation_details['validity'] ?? '' ?></td>
    </tr>

    <tr>
        <td colspan="2"><b>Warranty</b></td>
        <td colspan="4"><?= $quotation_details['warranty'] ?? '' ?></td>
    </tr>

    <tr>
        <td colspan="2"><b>Payment Terms</b></td>
        <td colspan="4"><?= $quotation_details['payment_term'] ?? '' ?></td>
    </tr>

    <tr>
        <td colspan="2"><b>Delivery Terms</b></td>
        <td colspan="4"><?= $quotation_details['delivery_term'] ?? '' ?></td>
    </tr>

    <tr>
        <td colspan="2"><b>Other Conditions</b></td>
        <td colspan="4"><?= $quotation_details['terms_condition'] ?? '' ?></td>
    </tr>
</table>