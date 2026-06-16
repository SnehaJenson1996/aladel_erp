<!DOCTYPE html>
<html>

<head>
    <title>Quotation</title>
   <style>
        /* ================= PAGE SETUP ================= */
        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            font-family: "Franklin Gothic Book", Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0 0 110px 0; /* footer space */
            color: #333;
        }

        /* ================= COVER PAGE ================= */
        .cover-page {
            page-break-after: always;
            margin: -12mm; /* override page margin ONLY for cover */
        }

        .cover-page img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ================= COMMON ================= */
        table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            box-sizing: border-box;
        }

        /* ================= PARTY TABLE ================= */
        .party-table {
            margin-bottom: 15px;
        }

        .party-table td {
            vertical-align: top;
            padding: 10px;
        }

        .section-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 13px;
        }

        .info {
            font-size: 12px;
            line-height: 1.5;
            text-transform: uppercase;
        }

        /* ================= PRODUCTS TABLE ================= */
        table.products {
            font-size: 12px;
            margin-bottom: 20px;
            table-layout: fixed;
        }

        table.products th {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 8px;
            border: 1px solid #555;
            text-align: center;
        }

        table.products td {
            border: 1px solid #aaa;
            padding: 7px;
            text-align: center;
            word-wrap: break-word;
        }

        table.products td:nth-child(3) {
            text-align: left;
            font-weight: bold;
        }

        table.products tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .product-description {
            font-size: 11px;
            font-weight: normal;
            color: #555;
            margin-top: 4px;
            display: block;
            line-height: 1.4;
        }

        /* ================= MAIN CONTENT ================= */
        .main-content {
            padding: 10px;
            border: 1.5px solid #2C2C2C;
            border-radius: 5px;
            box-sizing: border-box;
        }

        /* ================= TOTALS ================= */
        table.totals {
            width: 40%;
            float: right;
            font-size: 12px;
        }

        table.totals td {
            border: 1px solid #aaa;
            padding: 6px;
            text-align: right;
        }

        table.totals td.label {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        table.totals td.total {
            background-color: #2C2C2C;
            color: #C49A00;
            font-weight: bold;
            font-size: 13px;
        }

        /* ================= TERMS ================= */
        .terms-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 15px;
            text-transform: uppercase;
        }

        /* .terms-table td {
            padding: 6px;
            border: 1px solid #ddd;
        } */

        .terms-table td {
        font-size: 11px;
        line-height: 1.3;
        border: 1px solid #ddd;
         padding: 6px;
    }
        .terms-table td:first-child {
            width: 25%;
            font-weight: bold;
            background-color: #f9f9f9;
        }

        /* ================= FOOTER ================= */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
        }

        .footer img {
            max-width: 100%;
            display: block;
            margin: 0 auto;
        }

        .products th, 
.products td {
    border: 1px solid #000;
    padding: 6px;
    font-size: 12px;
    vertical-align: top;
}

.products th {
    text-align: center;
    background-color: #f2f2f2;
}

.products td:nth-child(1),
.products td:nth-child(4),
.products td:nth-child(5),
.products td:nth-child(6),
.products td:nth-child(7),
.products td:nth-child(8),
.products td:nth-child(9) {
    text-align: center;
}

.product-description {
    font-size: 11px;
    color: #555;
}
    </style>
</head>

<body>
    <!-- COVER PAGE -->
    <div class="cover-page">
       <img src="http://134.195.196.235/c3pprojects/aladel_erp/public/quotation_cover/Quotation_cover_page1.jpg">
    </div>

    <!-- Header Logo -->
    <!-- <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:100%; vertical-align:middle;">
                <img src="<?= $headerPath ?>" alt="Company Logo" style="width:100%; ">
            </td>
        </tr>
    </table> -->

    <!-- Quotation Title & Details -->
    <table style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td style="width:100%; text-align:right; vertical-align:middle; padding:10px;">
                <div style="font-size:20px; font-weight:bold; color:#2C2C2C;">Sales Quotation</div>
                <div style="font-size:12px;"><?= $quotation_details['quotation_code'] ?></div>
                <div style="font-size:12px;"><?= date('d-m-Y', strtotime($quotation_details['quotation_date'])) ?></div>
            </td>
        </tr>
    </table>

    <!-- Supplier / Buyer -->
    <!-- <table class="party-table" style="width:100%; border-collapse:collapse;">
        <tr> -->
            <!-- COMPANY DETAILS-->
        <!-- <td width="33%" style="border:1px solid #000; padding:10px;">
            <div class="section-title">Company</div>
            <div class="info">
                <strong>AL ADEL AUTOMATIC DOORS TR LLC</strong><br>
                Al Aref Building, Office No. 14,<br>
                Industrial Area 18,<br>
                Sharjah, United Arab Emirates<br>
                +97165442460, +971502789725
            </div>
        </td>
            <td width="50%" style="border:1px solid #000; padding:10px;">
                <div class="section-title">Supplier</div>
                <div class="info">
                    <?= $branch_name ?><br>
                    <?= $branch_contact ?><br>
                    <?= $branch_address ?><br>
                    <?= $branch_location ?>
                </div>
            </td>

            <td width="50%" style="border:1px solid #000; padding:10px;">
                <div class="section-title">Buyer</div>
                <div class="info">
                    <?= $customer_name ?><br>
                    <?= $contact_number ?><br>
                    <?= $customer_email ?><br>
                    <?= $customer_address ?>
                </div>
            </td>
        </tr>
    </table> -->

<!-- ================= COMPANY / BUYER ================= -->
<table class="party-table">
    <tr>
        <td width="50%">
            <div class="section-title">Company</div>
            <div class="info">
                <strong>AL ADEL AUTOMATIC DOORS TR LLC</strong><br>
                Al Aref Building, Office No. 14,<br>
                Industrial Area 18,<br>
                Sharjah, United Arab Emirates<br>
                +97165442460, +971502789725
            </div>
        </td>
        <td width="50%">
            <div class="section-title">Buyer</div>
            <div class="info">
                <?= $customer_name ?><br>
                <?= $contact_number ?><br>
                <?= $customer_email ?><br>
                <?= $customer_address ?>
            </div>
        </td>
    </tr>
</table>
    <!-- Project Info -->
    <table class="party-table" style="width:100%; border-collapse:collapse; margin-top:10px;">
        <tr>
            <td width="50%" style="border:1px solid #000; padding:8px;">
                Project name : <strong><?= $project_name ?></strong>
            </td>

            <td width="50%" style="border:1px solid #000; padding:8px;">
                Location : <strong><?= $project_location ?></strong>
            </td>
        </tr>
    </table>

    <div class="main-content">
        <!-- Products -->
        <table class="products" style="width:100%; border-collapse:collapse; table-layout:fixed;">
    <thead>
       <tr>
    <th style="width:4%;">#</th>
    <th style="width:8%;">Reference</th>
    <th style="width:25%;">Product</th>

    <th style="width:6%;">Unit</th>
    <th style="width:6%;">Qty</th>

    <th style="width:10%;">Unit Price</th>
    <th style="width:10%;">Amount</th>
    <th style="width:8%;">Discount</th>
    <th style="width:10%;">Taxable</th>

    <!-- ✅ NEW WARRANTY COLUMN -->
    <th style="width:10%;">Warranty</th>
</tr>
    </thead>
    <tbody>
                <?php
                $i = 1;
                foreach ($quotation_products as $products) { ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td>
                            <?php if (!empty($products['item_image'])) { ?>
                                <img src="<?= base_url() ?>public/items/<?= $products['item_image'] ?>" width="50" height="50">
                            <?php } ?>
                        </td>
                        <td style="font-weight:bold;">
                            <?= $products['item_name'] ?><br>
                            <span class="product-description"><?= $products['prd_description'] ?></span>
                        </td>
                        <td><?= $products['unit_name'] ?></td>
                        <td><?= number_format($products['qty'], 2) ?></td>
                        <td><?= number_format($products['unit_price'], 2) ?></td>
                        <td><?= number_format($products['qty'] * $products['unit_price'], 2) ?></td>
                        <td><?= number_format($products['discount_amount'], 2) ?></td>
                        <td><?= number_format($products['taxable_amount'], 2) ?></td>
                            <td><?= $products['warranty'] ?></td>

                    </tr>
                <?php $i++;
                } ?>
            </tbody>
        </table>

        <!-- Totals -->
        <table class="totals">
            <tr>
                <td class="label">Subtotal:</td>
                <td><?= number_format($quotation_details['sub_total'], 2) ?></td>
            </tr>
            <tr>
                <td class="label">Discount:</td>
                <td><?= number_format($quotation_details['discount_amount'], 2) ?></td>
            </tr>
            <tr>
                <td class="label">VAT:</td>
                <td><?= number_format($quotation_details['vat_amount'], 2) ?></td>
            </tr>
            <tr>
                <td class="label total">Grand Total:</td>
                <td class="total"><?= number_format($quotation_details['grand_total'], 2) ?></td>
            </tr>
        </table>

        <div style="clear: both;"></div>
    </div>
    <!-- Terms -->
    <div class="terms-title">Terms and Conditions</div>
    <table class="terms-table">
        <tr>
            <td>Validity</td>
            <td><?= $quotation_details['validity'] ?></td>
        </tr>
        <tr>
            <td>Payment terms</td>
            <td><?= $quotation_details['payment_term'] ?></td>
        </tr>
        <tr>
            <td>Delivery terms</td>
            <td><?= $quotation_details['delivery_term'] ?></td>
        </tr>
        <tr>
            <td>Other Conditions</td>
            <td><?= $quotation_details['terms_condition'] ?></td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        <img src="<?= $footerPath ?>" alt="Logo">
        Thank you for giving us the opportunity to quote you.<br>
        <?= $branch_website ?>
    </div>

</body>

</html>