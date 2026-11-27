<?php
$this->load->helper('menu_helper');
$this->load->helper('myopeningbalance_helper');

$receipt_no       = $header->voucher_code ?? '';
$receipt_date     = $header->voucher_date ?? '';
$total_amount     = $header->amount ?? 0;
$transaction_type = $header->transaction_type ?? '';
$transaction_no   = $header->transaction_no ?? '';
$bank_name        = $header->bank_name ?? '';
$credit_account   = $header->credit_account_name ?? '';
$remark           = $header->narration ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Payment Print') ?></title>
    <style>
        @page {
            size: A4;
            margin: 15mm 10mm 20mm 10mm;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
            background: #fff;
        }

        .voucher-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0;
            letter-spacing: 1px;
            text-decoration: underline;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .meta-table td {
            border: 1px solid #ccc;
            padding: 6px 10px;
            background-color: #fafafa;
        }

        .data-table th, .data-table td {
            border: 1px solid #bbb;
            padding: 7px 9px;
        }

        .data-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .section-header {
            background-color: #e9ecef !important;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }

        .summary-box {
            margin-top: 10px;
            padding: 8px 10px;
            border: 1px solid #ddd;
            background: #fdfdfd;
            line-height: 1.6;
        }

        .signature-table {
            margin-top: 30px;
            border: none;
        }

        .signature-table td {
            border: none;
            vertical-align: top;
        }

        .sig-img {
            max-height: 50px;
            margin-top: 5px;
            display: block;
        }

        .stamp-img {
            max-width: 140px;
            max-height: 100px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
        }

        .footer img {
            max-width: 100%;
            height: auto;
        }

        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<!-- Header Banner -->
<?php if (!empty($headerPath)): ?>
    <div style="text-align: center; margin-bottom: 5px;">
        <img src="<?= $headerPath ?>" style="max-height: 110px; max-width: 100%;">
    </div>
<?php endif; ?>

<div class="voucher-title">Payment Voucher</div>

<!-- Voucher Info Header -->
<table class="meta-table">
    <tr>
        <td style="width: 50%;"><strong>Voucher No:</strong> <?= htmlspecialchars($receipt_no); ?></td>
        <td style="width: 50%;" class="text-right"><strong>Date:</strong> <?= !empty($receipt_date) ? date('d-M-Y', strtotime($receipt_date)) : ''; ?></td>
    </tr>
</table>

<!-- Voucher Line Details -->
<?php if (!empty($payment_details) || !empty($credit_details)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 8%;">SL.No</th>
            <th>Particulars / Account Name</th>
            <th style="width: 25%;" class="text-right">Amount (AED)</th>
        </tr>
    </thead>
    <tbody>

    <!-- DEBIT / EXPENSE SECTION -->
    <?php if (!empty($payment_details)): ?>
        <tr>
            <td colspan="3" class="section-header">Credit Details</td>
        </tr>
        <?php 
        $dr_total = 0;
        foreach ($payment_details as $i => $detail): 
            // Fallback: If invoice_amount is 0 or empty, use standard line amount
            $line_amount = ($detail->invoice_amount > 0) ? $detail->invoice_amount : $detail->amount;
            $dr_total += $line_amount;
        ?>
        <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td>
                <strong><?= htmlspecialchars($detail->party_name ?? $detail->account_name ?? '') ?></strong>
                <?php if (!empty($detail->invoice_code)): ?>
                    <div style="font-size: 10px; color: #555; margin-top: 2px;">
                        Invoice: <?= htmlspecialchars($detail->invoice_code) ?> 
                        <?= !empty($detail->invoice_date) ? ' | Date: ' . date('d-M-Y', strtotime($detail->invoice_date)) : '' ?>
                    </div>
                <?php endif; ?>
            </td>
            <td class="text-right"><?= number_format($line_amount, 2) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- CREDIT / BANK / CASH SECTION -->
    <?php if (!empty($credit_details)): ?>
        <tr>
            <td colspan="3" class="section-header">Debit Details </td>
        </tr>
        <?php 
        $cr_total = 0;
        foreach ($credit_details as $j => $row):
            $cr_total += $row->amount;
        ?>
        <tr>
            <td class="text-center"><?= $j + 1 ?></td>
            <td><strong><?= htmlspecialchars($row->account_name ?? '') ?></strong></td>
            <td class="text-right"><?= number_format($row->amount, 2) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- TOTAL -->
     <tr class="font-bold" style="background-color: #f8f9fa;">
    <td colspan="2" class="text-right">Total Amount:</td>

    <td class="text-right">
        <img src="<?= base_url('assets/images/currency/uae-dirham-black.svg') ?>"
             style="width:10px; height:10px; filter: brightness(0); vertical-align:middle;">
        <?= number_format(isset($dr_total) && $dr_total > 0 ? $dr_total : $total_amount, 2) ?>
    </td>
</tr>

    </tbody>
</table>
<?php else: ?>
    <p class="text-center">No transactions found for this voucher.</p>
<?php endif; ?>

<!-- Payment Metadata & Narration -->
<div class="summary-box">
    <?php if (!empty($transaction_type)): ?>
        <div><strong>Payment Method:</strong> <?= ucwords(htmlspecialchars($transaction_type)); ?>
            <?= !empty($transaction_no) ? ' - Ref/Cheque No: ' . htmlspecialchars($transaction_no) : ''; ?>
            <?= !empty($bank_name) ? ' (' . htmlspecialchars($bank_name) . ')' : ''; ?>
            <?= !empty($credit_account) ? ' via ' . htmlspecialchars($credit_account) : ''; ?>
        </div>
    <?php endif; ?>

    <div>
        <strong>Amount in Words:</strong> 
        <?= function_exists('numberToWordsAED') ? numberToWordsAED($total_amount) : number_format($total_amount, 2) . ' AED'; ?>
    </div>

    <?php if (!empty($remark)): ?>
        <div style="margin-top: 3px;">
            <strong>Narration:</strong> <?= htmlspecialchars($remark); ?>
        </div>
    <?php endif; ?>
</div>

<!-- Signatures & Stamp Block -->
<table class="signature-table">
    <tr>
        <!-- Prepared By -->
        <td style="width: 33%; text-align: left;">
            <strong>Prepared By:</strong><br>
            <?php if (!empty($prepared_signature)): ?>
                <img src="<?= base_url('public/employee/' . $prepared_signature) ?>" class="sig-img"><br>
            <?php else: ?>
                <div style="height: 45px;"></div>
            <?php endif; ?>
            <span><?= htmlspecialchars($prepared_by_name ?? '') ?></span>
        </td>

        <!-- Stamp -->
        <td style="width: 34%; text-align: center;">
            <?php if (!empty($branch_stamp)): ?>
                <?php
                $stamp_path = FCPATH . ltrim($branch_stamp, './');
                if (file_exists($stamp_path)):
                    $type = pathinfo($stamp_path, PATHINFO_EXTENSION);
                    $data = file_get_contents($stamp_path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                ?>
                    <img src="<?= $base64 ?>" class="stamp-img">
                <?php endif; ?>
            <?php endif; ?>
        </td>

        <!-- Approved By -->
        <td style="width: 33%; text-align: right;">
            <strong>Approved By:</strong><br>
            <?php if (!empty($approved_signature)): ?>
                <img src="<?= base_url('public/employee/' . $approved_signature) ?>" class="sig-img" style="margin-left: auto;"><br>
            <?php else: ?>
                <div style="height: 45px;"></div>
            <?php endif; ?>
            <span><?= htmlspecialchars($approved_by_name ?? '') ?></span>
        </td>
    </tr>
</table>

<!-- Footer Image -->
<?php if (!empty($footerPath)): ?>
    <div class="footer">
        <img src="<?= $footerPath ?>">
    </div>
<?php endif; ?>

<script>
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>