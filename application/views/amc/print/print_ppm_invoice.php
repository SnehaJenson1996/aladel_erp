<html>
<head>
<title>PPM Invoice</title>

<style>
body {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    padding-bottom: 130px; /* keeps content clear of the fixed footer */
    font-family: Arial;
    font-size: 13px;
    margin: 5px;
    color: #333;
}

.title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin: 15px 0;
    color: #2e6da4;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.items-table th,
.items-table td {
    border: 1px solid #ccc;
    padding: 6px;
    font-size: 12px;
}

.items-table th {
    font-weight: bold;
    background: #2e6da4;
    color: #fff;
    text-align: center;
}

.summary-table {
    width: 100%;
    margin-top: 15px;
    border-collapse: collapse;
}

.summary-table td {
    padding: 6px;
    border: 1px solid #ccc;
}

.summary-table tr td:first-child {
    background: #f9f9f9;
}

.footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    text-align: center;
}

.footer img {
    width: 100%;
}

@page {
    margin: 10mm;
}
</style>
</head>

<body>

<!-- HEADER -->
<table style="width:100%;">
<tr>
<td style="width:60%;">
    <img src="<?= $headerPath ?>" style="max-height:100px;">
</td>

<td style="width:40%; text-align:right;">
    <b>Invoice No:</b> <?= $invoice->invoice_no ?><br>
    <b>Date:</b> <?= date('d-M-Y', strtotime($invoice->invoice_date)) ?><br>
    <b>Type:</b> PPM Invoice
</td>
</tr>
</table>

<div class="title">PPM INVOICE</div>

<?php
$h   = function ($v) { return htmlspecialchars((string)$v); };
$d   = function ($v) { return (!empty($v) && $v !== '0000-00-00') ? date('d-M-Y', strtotime($v)) : '-'; };
$qty = 0;
foreach (($sites ?? array()) as $x) $qty += (int)$x->ppm_acnum;
$qty = $qty ?: 1;   // no equipment count recorded: bill it as one visit
?>
<!-- CUSTOMER AND INVOICE DETAILS -->
<table class="items-table">
<tr>
    <td style="width:55%; vertical-align:top;">
        <b>Customer:</b> <?= $h($invoice->customer_name) ?> <?= $invoice->customer_code ? '('.$h($invoice->customer_code).')' : '' ?><br>
        <b>Address:</b> <?= nl2br($h($invoice->customer_address)) ?><br>
        <b>Phone:</b> <?= $h($invoice->contact_number) ?><br>
        <b>Email:</b> <?= $h($invoice->customer_email) ?><br>
        <b>TRN:</b> <?= $h($invoice->customer_TR_no) ?>
    </td>
    <td style="vertical-align:top;">
        <b>Project:</b> <?= $h($invoice->project_name) ?><br>
        <b>Location:</b> <?= $h($invoice->project_location) ?><br>
        <b>Quotation Ref:</b> <?= $h($invoice->quotation_code) ?><br>
        <b>PPM Code:</b> <?= $h($ppm_details->ppm_code ?? '') ?><br>
        <b>PPM No:</b> <?= $h($ppm_details->ppm_num ?? '') ?><br>
        <b>Scheduled Date:</b> <?= $d($ppm_details->ppm_sch_date ?? '') ?><br>
        <b>Completed Date:</b> <?= $d($ppm_details->completed_date ?? '') ?>
    </td>
</tr>
</table>

<!-- INVOICE LINE -->
<table class="items-table">
<thead>
<tr>
    <th>#</th>
    <th>Description</th>
    <th>Quantity</th>
    <th>Amount</th>
</tr>
</thead>
<tbody>
<tr>
    <td>1</td>
    <td>
        Planned preventive maintenance, <?= $h($ppm_details->ppm_num ?? '') ?> &ndash; <?= $h($invoice->project_name) ?>
        <?php if (!empty($ppm_details->ppm_remarks)) echo '<br><small>'.nl2br($h($ppm_details->ppm_remarks)).'</small>'; ?>
    </td>
    <td style="text-align:center;"><?= $qty ?></td>
    <td style="text-align:right;"><?= number_format($invoice->amount, 2) ?></td>
</tr>
</tbody>
</table>

<?php if (!empty($sites)) { ?>
<!-- SITES COVERED -->
<table class="items-table">
<thead>
<tr>
    <th>Building</th>
    <th>Flat</th>
    <th>Visit Date</th>
    <th>No. of Equipments</th>
</tr>
</thead>
<tbody>
<?php foreach ($sites as $x) { ?>
<tr>
    <td><?= $h($x->ppm_building) ?></td>
    <td><?= $h($x->ppm_flat) ?></td>
    <td><?= $d($x->ppm_visit_date) ?></td>
    <td style="text-align:center;"><?= (int)$x->ppm_acnum ?></td>
</tr>
<?php } ?>
</tbody>
</table>
<?php } ?>

<!-- TOTAL -->
<table class="summary-table">
<tr>
    <td width="80%"><b>Total Amount (<?= $qty ?> item<?= $qty == 1 ? '' : 's' ?>)</b></td>
    <td width="20%" style="text-align:right;">
        <b><?= number_format($invoice->amount, 2) ?></b>
    </td>
</tr>
</table>

<!-- BANK (optional reuse from your system) -->
<?php if (!empty($invoice_bank_data)) { ?>
<div style="margin-top:15px; text-align:right;">
    <b>Bank Details</b><br>
    <?= $invoice_bank_data->bank_name ?><br>
    <?= $invoice_bank_data->bank_account ?><br>
    IBAN: <?= $invoice_bank_data->bank_iban ?>
</div>
<?php } ?>

<!-- FOOTER -->
<div class="footer">
    <img src="<?= $footerPath ?>">
</div>

<script>
window.onload = function(){
    window.print();
}
</script>

</body>
</html>