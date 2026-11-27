<?php 
$this->load->helper('menu_helper');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Credit Note Print') ?></title>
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

        .page-container {
            padding: 0 10mm;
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

        /* Party / Company-Buyer Table */
        .party-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .party-table td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            vertical-align: top;
            background-color: #fafafa;
            width: 50%;
        }

        .party-table .section-title {
            background-color: #e9ecef;
            color: #333;
            padding: 6px 8px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            border: 1px solid #ccc;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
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

<div class="page-container">

    <!-- Header Banner (Top Left Corner) -->
    <?php if (!empty($headerPath)): ?>
        <div style="text-align: left; margin-bottom: 5px;">
            <img src="<?= $headerPath ?>" style="max-height: 110px; max-width: 100%;">
        </div>
    <?php endif; ?>

    <div class="voucher-title">Credit Note</div>

    <!-- Voucher Info Header -->
    <table class="meta-table">
        <tr>
            <td style="width: 50%;"><strong>Voucher Code:</strong> <?= htmlspecialchars($credit_note->voucher_code ?? ''); ?></td>
            <td style="width: 50%;" class="text-right"><strong>Date:</strong> <?= !empty($credit_note->created_date) ? date('d-M-Y', strtotime($credit_note->created_date)) : ''; ?></td>
        </tr>
    </table>

    <!-- Party Details Section with Background & Separation -->
    <?php if (!empty($branch_name) || !empty($customer_name)): ?>
    <table class="party-table">
        <tr>
            <td>
                <div class="section-title">Company</div>
                <div style="line-height: 1.5;">
                    <span class="font-bold"><?= htmlspecialchars($branch_name ?? '') ?></span><br>
                    Location: <?= htmlspecialchars($branch_location ?? '') ?><br>
                    TRN: <?= htmlspecialchars($branch_trn ?? 'N/A') ?><br>
                    E-Mail: <?= htmlspecialchars($branch_email ?? '') ?>
                </div>
            </td>
            <td>
                <div class="section-title">Buyer</div>
                <div style="line-height: 1.5;">
                    <span class="font-bold"><?= htmlspecialchars($customer_name ?? '') ?></span><br>
                    <?= htmlspecialchars($customer_address ?? '') ?><br>
                    <?= htmlspecialchars($emirate ?? '') ?><br>
                    TRN: <?= htmlspecialchars($customer_trn ?? 'N/A') ?><br>
                    E-Mail: <?= htmlspecialchars($customer_email ?? '') ?>
                </div>
            </td>
        </tr>
    </table>
    <?php endif; ?>

    <!-- Items Table -->
    <?php if (!empty($credit_note_items)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;">SL.No</th>
                <th>Particulars / Item Name</th>
                <th style="width: 12%;" class="text-center">Quantity</th>
                <th style="width: 20%;" class="text-right">Unit Price (AED)</th>
                <th style="width: 22%;" class="text-right">Total (AED)</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $grand_total = 0;
        foreach ($credit_note_items as $i => $item): 
            $line_total = $item->qty * $item->price;
            $grand_total += $line_total;
        ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td><strong><?= htmlspecialchars($item->item_name ?? '') ?></strong></td>
                <td class="text-center"><?= $item->qty ?></td>
                <td class="text-right"><?= number_format($item->price, 2) ?></td>
                <td class="text-right"><?= number_format($line_total, 2) ?></td>
            </tr>
        <?php endforeach; ?>

        <!-- Sub Total -->
        <tr>
            <td colspan="4" class="text-right font-bold">Sub Total:</td>
            <td class="text-right font-bold"><?= number_format($grand_total, 2) ?></td>
        </tr>

        <!-- VAT Amount -->
        <?php $vat_amount = $credit_note->vat_amount ?? 0; ?>
        <tr>
            <td colspan="4" class="text-right font-bold">VAT Amount:</td>
            <td class="text-right font-bold"><?= number_format($vat_amount, 2) ?></td>
        </tr>

        <!-- Final Total -->
        <?php $final_total = $grand_total + $vat_amount; ?>
        <tr class="font-bold" style="background-color: #f8f9fa;">
            <td colspan="4" class="text-right">Total Amount:</td>
            <td class="text-right">
                <img src="<?= base_url('assets/images/currency/uae-dirham-black.svg') ?>"
                     style="width:10px; height:10px; filter: brightness(0); vertical-align:middle;">
                <?= number_format($final_total, 2) ?>
            </td>
        </tr>
        </tbody>
    </table>
    <?php else: ?>
        <p class="text-center">No items found for this credit note.</p>
    <?php endif; ?>

    <!-- Summary Box (Amount in Words & Bank Details) -->
    <div class="summary-box">
        <div>
            <strong>Amount in Words:</strong> 
            <?= function_exists('numberToWordsAED') ? numberToWordsAED($final_total) : number_format($final_total, 2) . ' AED'; ?>
        </div>

        <?php if (!empty($invoice_bank_data) && !empty($invoice_bank_data->bank_name)) : ?>
            <div style="margin-top: 6px; border-top: 1px dashed #ddd; padding-top: 5px;">
                <strong style="color: #2e6da4;">Company's Bank Details:</strong>
                <span>Bank: <?= htmlspecialchars($invoice_bank_data->bank_name) ?> | 
                      Acc No: <?= htmlspecialchars($invoice_bank_data->bank_account) ?> | 
                      IBAN: <?= htmlspecialchars($invoice_bank_data->bank_iban) ?> | 
                      Swift: <?= htmlspecialchars($invoice_bank_data->bank_swift) ?></span>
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
                    <?php 
                        $prep_sig_path = FCPATH . 'public/employee/' . $prepared_signature;
                        $sig_url = (file_exists($prep_sig_path)) ? base_url('public/employee/' . $prepared_signature) : '';
                    ?>
                    <?php if (!empty($sig_url)): ?>
                        <img src="<?= $sig_url ?>" class="sig-img"><br>
                    <?php else: ?>
                        <div style="height: 45px;"></div>
                    <?php endif; ?>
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

            <!-- Received / Approved By -->
            <td style="width: 33%; text-align: right;">
                <strong>Received By:</strong><br>
                <div style="height: 45px;"></div>
                <span><?= htmlspecialchars($received_by_name ?? '') ?></span>
            </td>
        </tr>
    </table>

</div>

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