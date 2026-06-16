
<?php
$this->load->helper('menu_helper.php');


// Company details
$company = $comapny_records; 
?>

<!DOCTYPE html>
<html>

<head>
    <title>Quotation</title>
   <style>
        /* ================= PAGE SETUP ================= */
     @page {
    margin: 35mm 12mm 12mm 12mm;
}


       body {
    font-family: "Franklin Gothic Book", Arial, sans-serif;
    font-size: 13px;
    margin: 0;
    padding-bottom: 10px; /* leave space for footer */
    color: #333;
}


        /* ================= COVER PAGE ================= */
        .cover-page {
            page-break-after: always;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box;
        }

        .cover-img {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }
         .cover-img img {
            width: 100%;
            height: 100%;
            object-fit: fill;
            display: block;
        }
        
        .cover-details {
            position: absolute;
            top: 200px;
            left: 45px;
            right: 45px;
            z-index: 2;
            color: #000;
            line-height: 1.8;
        }
        
        @page {
            margin-top: 100px;
            margin-right: 20px;
            margin-bottom: 10px;
            margin-left: 20px;
        }

        /* Zero out margins and HIDE the fixed header on the very first page */
        @page :first {
            margin: 0 !important;
            .header {
                display: none !important;
                opacity: 0 !important;
                top: -1000px !important; 
            }
        }

        @media print {
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
            .main-content {
                margin-top: 0;
            }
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

       
.party-table td{
    vertical-align:top;
    padding:0;
}

.section-title{
    background:#000;
    color:#C49A00;
    font-weight:bold;
    text-align:center;
    padding:6px;
    text-transform:uppercase;
    font-size:13px;
}

.info{
    font-size:12px;
    line-height:18px;
    padding:8px;
    /* text-transform:uppercase; */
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
           border: none;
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
        /* .terms-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 15px;
            text-transform: uppercase;
        } */
           .terms-wrapper {
    page-break-inside: auto;
}

.terms-section {
    break-inside: auto;
    page-break-inside: auto;
    margin-top: 15px;
}
.terms-title {
    page-break-after: avoid;
    break-after: avoid;
     background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 15px;
            text-transform: uppercase;
}

.terms-table {
    page-break-inside: avoid;
    break-inside: avoid;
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
        /* .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
        } */
    .footer {
            text-align: center;
            font-size: 12px;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
        }
        .footer img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        /* .footer img {
            max-width: 100%;
            display: block;
            margin: 0 auto;
        } */

            /* .footer img {
    max-width: 100%;
    height: 60px;   /* 👈 control height */
    /* object-fit: contain;
    display: block;
    margin: 0 auto;
} */ */

 .products {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    break-inside: auto;
    page-break-inside: auto;
}

.products thead {
    display: table-header-group;
}

.products tbody {
    display: table-row-group;
}

.products tr {
    page-break-inside: avoid !important;
    break-inside: avoid;
}

.products th,
.products td {
    border: 1px solid #000;
    padding: 6px;
    font-size: 12px;
    vertical-align: top;
    word-wrap: break-word;
}
.header {
    position: fixed;
    top: -25mm;
    left: 0;
    right: 0;
    height: 25mm;
}
.page-block {
    page-break-inside: avoid;
    break-inside: avoid;
    margin-top: 10px;
}

.signatures {
    margin-top: 20px;
    page-break-inside: avoid;
}

@media print {
    .footer {
        page-break-after: always;
    }
}
    </style>
</head>

<body>
   <div class="cover-page">
        <div class="cover-img">
            <img src="<?= base_url('public/quotation_cover/Quotation_cover_page.jpeg') ?>">
        </div>
     

        <div class="cover-details">
            <h3><?= $company['company_name'] ?></h3>
            <?= nl2br($company['company_address']) ?>
            <?= $company['company_state'] ?>, <?= $company['company_country'] ?><br>
            <?= $company['company_telephone'] ?>

            <?php if(!empty($company['company_telephone_alt'])) { ?>
                 <?= $company['company_telephone_alt'] ?>
            <?php } ?>
            <br>
            <a href="mailto:<?= $company['company_email_id'] ?>" style="color: #0066cc; text-decoration: underline; font-weight: normal;"><?= $company['company_email_id'] ?></a><br>
            <a href="https://<?= str_replace(['http://', 'https://'], '', $company['company_website']) ?>" target="_blank" style="color: #0066cc; text-decoration: underline; font-weight: normal;"><?= $company['company_website'] ?></a>
        </div>
    </div>
    <div class="header">
    <table style="width:100%;">
        <tr>
            <td width="50%">
                <img src="<?= $headerPath ?>" style="max-height:100px;">
            </td>
            <td width="50%" align="right">
                <h2 style="margin:0;">Sales Quotation</h2>
                <strong>Quotation No:</strong> <?= $quotation_details['quotation_code'] ?><br>
                <strong>Date:</strong> <?= date('d-m-Y', strtotime($quotation_details['quotation_date'])) ?>
            </td>
        </tr>
    </table>
</div>

<div style="height:20px;"></div>
    <!-- Quotation Title & Details
    <table style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td style="width:100%; text-align:right; vertical-align:middle; padding:10px;">
                <div style="font-size:20px; font-weight:bold; color:#2C2C2C;">Sales Quotation</div>
                <div style="font-size:12px;"><?= $quotation_details['quotation_code'] ?></div>
                <div style="font-size:12px;"><?= date('d-m-Y', strtotime($quotation_details['quotation_date'])) ?></div>
            </td>
        </tr>
    </table> -->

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

<table class="party-table" style="width:100%; border-collapse:collapse; margin-bottom:15px;">

    <tr>
        <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
            <div class="section-title">BUYER</div>
            <div class="info" style="padding:8px;">
                <strong>Client:<?= $customer_name ?></strong><br>

                Contact:<?= $contact_number ?><br>

                Email:<?= $customer_email ?><br>

               Address:<?= $customer_address ?><br>
               Attn To:<?= $contact_name ?><br>
               TRN No:<?= $customer_TR_no ?>
            </div>
        </td>

        <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
            <div class="section-title">SELLER</div>
            <div class="info" style="padding:8px;">

                <strong>AL ADEL AUTOMATIC DOORS TR LLC</strong><br>

                +97165442460<br>
                info@adelautodoors.com<br>


               AL AREF BUILDING OFFICE NO.14 INDUSTRIAL 18,<br>

                SHARJAH, UNITED ARAB EMIRATES<br>

                TRN: 100353567900003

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
       
<table class="products" style="width:100%; border-collapse:collapse;">

    <thead>
        <tr>
            <th style="width:4%;">#</th>
            <th style="width:10%;">Reference</th>
            <th style="width:40%;">Item Description</th>
            <th style="width:10%;">Unit Price</th>
            <th style="width:8%;">Qty</th>
            <th style="width:12%;">Amount</th>
        </tr>
    </thead>

    <tbody>

    <?php
    $i = 1;
    foreach ($quotation_products as $products) {
    ?>

        <tr>
            <td><?= $i++ ?></td>

            <td><?= $products['item_code'] ?></td>

            <td style="text-align:left;font-weight:bold;">
                <?= $products['item_name'] ?><br>

                <span class="product-description">
                    <?= preg_replace(
    '/\n{2,}/',
    "\n",
    trim(
        strip_tags(
            preg_replace('/<p>(&nbsp;|\s)*<\/p>/', '', $products['prd_description'])
        )
    )
) ?>
                </span>
            </td>

            <td align="right"><?= number_format($products['unit_price'],2) ?></td>

            <td align="center"><?= number_format($products['qty'],2) ?></td>

            <td align="right">
                <?= number_format($products['qty'] * $products['unit_price'],2) ?>
            </td>

        </tr>

    <?php } ?>

    <!-- Amount in Words -->

    <tr>
        <td colspan="3" rowspan="5"
    style="vertical-align:middle; padding:10px; text-align:left;">

    <strong>Amount in Words:</strong><br><br>

    <?= numberToWordsAED((float)($quotation_details['grand_total'] ?? 0)); ?>

</td>

        <td colspan="2" style="font-weight:bold;text-align:right;background-color:#f2f2f2;">
            Gross
        </td>

        <td style="text-align:center !important; padding-right:8px;"> <?= number_format($quotation_details['sub_total'],2) ?> </td>
    </tr>

    <tr>
        <td colspan="2" style="font-weight:bold;text-align:right;background-color:#f2f2f2;">
            Other Charges
        </td>

        <td align="right">
            <?= number_format($quotation_details['other_charge'],2) ?>
        </td>
    </tr>

    <tr>
        <td colspan="2" style="font-weight:bold;text-align:right;background-color:#f2f2f2;">
            Discount (<?= $quotation_details['discount_percentage'] ?>%)
        </td>

        <td align="right">
            <?= number_format($quotation_details['discount_amount'],2) ?>
        </td>
    </tr>

    <tr>
        <td colspan="2" style="font-weight:bold;text-align:right;background-color:#f2f2f2;">
            VAT (<?= $quotation_details['vat_percentage'] ?>%)
        </td>

        <td align="right">
            <?= number_format($quotation_details['vat_amount'],2) ?>
        </td>
    </tr>

    <tr>
        <td colspan="2"
            style="font-weight:bold;background:#2C2C2C;color:#C49A00;text-align:right;">
            Total Amount
        </td>

        <td style="text-align:center !important; padding-right:8px; font-weight:bold; background:#2C2C2C; color:#C49A00;"> <?= number_format($quotation_details['grand_total'],2) ?> </td>
    </tr>

    </tbody>

</table>
<div class="terms-wrapper">


<!-- NOTES -->
<div class="terms-section" style="margin-top:15px;">

    <div class="terms-title">NOTES</div>

    <table class="terms-table" style="width:100%;">
        <tr>
            <td><?= $quotation_details['notes'] ?></td>
        </tr>
    </table>

</div>

    <!-- Terms -->
    <!-- Terms -->
<div class="terms-section">

    <div class="terms-title">Terms and Conditions</div>

    <table class="terms-table">
        <tr>
            <td>Validity</td>
            <td><?= $quotation_details['validity'] ?></td>
        </tr>

        <tr>
            <td>Warranty</td>
            <td><?= $quotation_details['warranty'] ?></td>
        </tr>

        <tr>
            <td>Payment terms</td>
            <td><?= $quotation_details['payment_term'] ?></td>
        </tr>

        <tr>
            <td>Delivery terms</td>
            <td><?= $quotation_details['delivery_term'] ?></td>
        </tr>

        <!-- <tr>
            <td></td>
            <td><?= $quotation_details['terms_condition'] ?></td>
        </tr> -->
    </table>

</div>
<div class="page-block">
    <?= $quotation_details['terms_condition'] ?>
</div>
<div style="height:40px;"></div>

 <table width="100%" style="border-collapse:collapse; table-layout:fixed; margin-top:40px;">
    <tr>

        <!-- Prepared By (LEFT) -->
<td style="text-align:left; vertical-align:top; width:33%; padding-top:10px; padding-left:5px; padding-right:5px;">            <strong>Prepared By:</strong><br>

            <?php if (!empty($prepared_signature)) { ?>
                <img src="<?= base_url('public/employee/' . $prepared_signature) ?>"
                     style="height:70px; margin-top:5px;"><br>
            <?php } ?>

            <span><?= htmlspecialchars($prepared_by_name ?? '') ?></span><br>
              <?php if (!empty($prepared_by_contact)) { ?>
        <span><?= htmlspecialchars($prepared_by_contact) ?></span>
    <?php } ?>
        </td>

       <td colspan="3" style="text-align:center; padding-top:20px;">

        <?php if (!empty($branch_stamp)) { ?>

            <?php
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

        <!-- Approved By (RIGHT) -->
        <td style="text-align:right; vertical-align:top; width:33%; padding:0 5px;">
            <strong>Approved By:</strong><br>

            <?php if (!empty($approved_signature)) { ?>
                <img src="<?= base_url('public/employee/' . $approved_signature) ?>"
                     style="height:70px; margin-top:5px;"><br>
            <?php } ?>

            <span><?= htmlspecialchars($approved_by_name ?? '') ?></span>
        </td>

    </tr>
    
</table>

</div>

   <!-- Footer -->
<!-- <div class="footer">
    <img src="<?= $footerPath ?>">
  
</div> -->


    
</body>

</html>