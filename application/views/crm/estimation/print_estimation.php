<!DOCTYPE html>
<html>
<head>
    <title>Estimation</title>
    <style>
        body {
            font-family: "Franklin Gothic Book", Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding-bottom: 20px;
            color: #333;
        }

        .header {
            position: fixed;
            top: -30mm;
            left: 0;
            right: 0;
            height: 25mm;
        }

        .footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
        }

        .footer img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .page-content {
            margin-top: 20px;
            margin-bottom: 80px;
        }

        .party-table {
            width: 100%;
            margin-bottom: 20px;
            border-spacing: 0;
        }

        .party-table td {
            vertical-align: top;
            padding: 10px;
        }

        .party-table .section-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 13px;
        }

        .party-table .info {
            font-size: 12px;
            line-height: 1.5;
            text-transform: uppercase;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
        }

        table.products th {
            background-color: #2C2C2C;
            color: #C49A00;
            font-weight: bold;
            padding: 8px;
            border: 1px solid #555;
        }

        table.products td {
            border: 1px solid #aaa;
            padding: 6px;
            vertical-align: top;
            font-size: 12px;
        }

        table.products tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .main-heading-cell {
            text-align: left;
            background-color: #e6e6e6 !important;
            color: #000;
            font-weight: bold;
            border: 1px solid #aaa;
            padding: 6px;
        }

        .sub-heading-cell {
            text-align: left;
            background-color: #f2f2f2 !important;
            font-style: italic;
            font-weight: bold;
            border: 1px solid #aaa;
            padding: 5px 8px;
        }

        .main-details {
            margin-top: 3px;
            font-size: 11px;
            font-weight: normal;
            color: #444;
            text-transform: none;
        }

        .product-description {
            margin-top: 3px;
            font-size: 11px;
            font-weight: normal;
            color: #555;
            text-transform: none;
        }

        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .text-left { text-align: left !important; }

        .unbreakable-totals-container {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            margin-top: -1px;
            margin-bottom: 25px;
            width: 100%;
        }

        .final-documentation-block {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            margin-top: 20px;
            padding-bottom: 70px;
            position: relative;
        }

        .terms-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 15px;
            text-transform: uppercase;
        }

        .terms-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 0;
        }

        .terms-table td {
            padding: 6px;
            border: 1px solid #ddd;
        }

        .terms-table td:first-child {
            font-weight: bold;
            width: 25%;
            background-color: #f9f9f9;
        }

        @page {
            margin-top: 100px;
            margin-right: 20px;
            margin-bottom: 12mm;
            margin-left: 20px;
        }

        @media print {
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
    <table style="width:100%; border-collapse: collapse;">
        <tr>
            <td width="50%" style="vertical-align: top;">
                <img src="<?= $headerPath ?>" style="max-height:100px; margin-top:15px; display:block;">
            </td>
            
            <td style="width:50%; text-align:right; vertical-align:top; padding:20px 0 0 0;">
                <div style="font-size:20px; font-weight:bold; color:#2C2C2C; line-height:1.1; margin-bottom:4px;">Estimation</div>
                <div style="font-size:12px; font-weight:bold; line-height:1.3;">Enquiry No: <?= $enquiry_data['enquiry_code'] ?? '-' ?></div>
                <div style="font-size:12px; font-weight:bold; line-height:1.3;">Enquiry Date: <?= !empty($enquiry_data['enquiry_date']) ? date('M d, Y', strtotime($enquiry_data['enquiry_date'])) : '-' ?></div>
                <?php if (!empty($enquiry_data['project_name'])): ?>
                    <div style="font-size:12px; font-weight:bold; line-height:1.3;">Project:<?= $enquiry_data['project_name'] ?></div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</header>

<div class="page-content">

    <!-- Customer & Branch Info Block -->
    <table class="party-table" style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
                <div class="section-title">CUSTOMER DETAILS</div>
                <div class="info" style="padding:8px;">
                    Client: <?= $enquiry_data['customer_name'] ?? '-' ?><br>
                    Contact: <?= $enquiry_data['customer_contact'] ?? '-' ?><br>
                    Email: <?= $enquiry_data['customer_email'] ?? '-' ?><br>
                    Address: <?= $enquiry_data['customer_address'] ?? '-' ?><br>
                    TRN: <?= $enquiry_data['customer_trn'] ?? '-' ?><br>
                </div>
            </td>
            <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
                <div class="section-title">COMPANY DETAILS</div>
                <div class="info" style="padding:8px;">
                    Branch: <?= $enquiry_data['branch_name'] ?? '-' ?><br>
                    Sales Person: <?= $enquiry_data['user_name'] ?? '-' ?><br>
                </div>
            </td>
        </tr>
    </table>

    <!-- Products Table -->
    <?php if (!empty($estimation)): ?>
    <table class="products">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 15%;">Product Code</th>
                <th style="width: 36%;">Product Description</th>
                <th style="width: 8%;">Unit</th>
                <th style="width: 7%;">Qty</th>
                <th style="width: 14%;">Unit Price</th>
                <th style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $slNo = 1; ?>
            <?php foreach ($estimation as $main): ?>
                
                <!-- Main Heading Row -->
                <tr>
                    <td colspan="7" class="main-heading-cell">
                        <strong><?= htmlspecialchars($main['main_heading'] ?? '') ?></strong>
                        <?php if (!empty($main['main_details'])): ?>
                            <div class="main-details"><?= nl2br(htmlspecialchars($main['main_details'])) ?></div>
                        <?php endif; ?>
                    </td>
                </tr>

                <?php if (!empty($main['sub_headings'])): ?>
                    <?php foreach ($main['sub_headings'] as $sub): ?>
                        
                        <!-- Sub Heading Row -->
                        <?php if (!empty($sub['sub_heading'])): ?>
                            <tr>
                                <td colspan="7" class="sub-heading-cell">
                                    <em><?= htmlspecialchars($sub['sub_heading']) ?></em>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <!-- Product Rows -->
                        <?php if (!empty($sub['products'])): ?>
                            <?php foreach ($sub['products'] as $prod): ?>
                                <tr>
                                    <td class="text-center"><?= $slNo++ ?></td>
                                    <td class="text-left"><?= htmlspecialchars($prod['item_code'] ?? '') ?></td>
                                    <td class="text-left">
                                        <strong><?= htmlspecialchars($prod['item_name'] ?? '') ?></strong>
                                        <?php if (!empty($prod['product_description'])): ?>
                                            <div class="product-description">
                                                <?= nl2br(htmlspecialchars($prod['product_description'])) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($prod['unit_name'] ?? '') ?></td>
                                    <td class="text-center"><?= htmlspecialchars($prod['quantity'] ?? '') ?></td>
                                    <td class="text-right"><?= number_format((float)($prod['unit_price'] ?? 0), 2) ?></td>
                                    <td class="text-right"><?= number_format((float)($prod['amount'] ?? 0), 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    <?php endforeach; ?>
                <?php endif; ?>

            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <!-- Summary & Amount in Words Block -->
    <div class="unbreakable-totals-container" style="border:1px solid #000; padding:0; margin:0;">
        <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
            <tr>
                <!-- Amount in Words Column -->
                <td style="width:54%; vertical-align:middle; padding:12px; text-align:left;">
                    <strong>Amount in Words:</strong><br><br>
                    <span style="font-size:12px; line-height:1.4;">
                        <?= function_exists('numberToWordsCurrency') ? numberToWordsCurrency((float)($master['grand_total'] ?? 0), $master['currency_abbr'] ?? 'AED') : '' ?>
                    </span>
                </td>

                <!-- Dynamic Totals Breakdown Column -->
                <td style="width:46%; padding:0; vertical-align:top;">
                    <table style="width:100%; border-collapse:collapse; margin:0;">
                        
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa; width:60%;">Sub Total</td>
                            <td style="text-align:right; padding:7px; background-color:#f2f2f2; border-bottom:1px solid #aaa; font-weight:bold;">
                                <?= number_format((float)($master['sub_total'] ?? 0), 2) ?>
                            </td>
                        </tr>

                        <?php if (!empty($master['margin_percentage'])): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Margin (<?= number_format((float)$master['margin_percentage'], 2) ?>%)</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)($master['margin_amount'] ?? 0), 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if (isset($master['freight_amount']) && (float)$master['freight_amount'] > 0): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Freight Charge</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)$master['freight_amount'], 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if (isset($master['bank_charge']) && (float)$master['bank_charge'] > 0): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Bank Charge</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)$master['bank_charge'], 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if (isset($master['travel_expense']) && (float)$master['travel_expense'] > 0): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Travel Expense</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)$master['travel_expense'], 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if (isset($master['inspection_cost']) && (float)$master['inspection_cost'] > 0): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Inspection Cost</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)$master['inspection_cost'], 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if (isset($master['other_expense']) && (float)$master['other_expense'] > 0): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Other Expense</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)$master['other_expense'], 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if (isset($master['vat_amt']) && (float)$master['vat_amt'] > 0): ?>
                        <tr>
                            <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">VAT (<?= $master['vat_percent'] ?? 5 ?>%)</td>
                            <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;">
                                <?= number_format((float)$master['vat_amt'], 2) ?>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <!-- Grand Total -->
                        <tr>
                            <td style="font-weight:bold; background:#2C2C2C; color:#C49A00; text-align:right; padding:8px;">Total Amount</td>
                            <td style="text-align:right; font-weight:bold; background:#2C2C2C; color:#C49A00; padding:8px;">
                                <?= number_format((float)($master['grand_total'] ?? 0), 2) ?>
                            </td>
                        </tr>  

                    </table>
                </td>
            </tr>
        </table>
    </div>

    

<!-- Footer -->
<div class="footer">
    <img src="<?= $footerPath ?>" alt="Footer Logo">
</div>

</body>
</html>