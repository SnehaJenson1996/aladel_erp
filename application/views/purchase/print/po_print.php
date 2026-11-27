<!DOCTYPE html>
<html>
<head>
    <title>Sales Order</title>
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
    top: -30mm; /* Moves the header up into the 45mm blank margin space */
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
            text-align: center;
            font-size: 12px;
        }
        table.products tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        table.totals {
            width: 40%;
            float: right;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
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

        .approval-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 4px;
            font-size: 12px;
            page-break-inside: avoid;
        }
        .approval-table td {
            width: 33.3333%;
            vertical-align: top;
            padding: 5px;
        }
        .approval-title {
            font-weight: bold;
            margin-bottom: 3px;
            display: block;
        }

         @page {
            margin-top: 100px;
            margin-right: 20px;
            margin-bottom: 12mm; /* Allocate space at the bottom for footer */
            margin-left: 20px;
        }

        /* @media print {
            .page-header {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                margin-top: 0;
            }
            .page-footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
            }
            .page-content {
                margin-top: 80px;
                margin-bottom: 10px;
            }
        } */
             @media print {
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
            .main-content {
                margin-top: 0;
            }
        } 

        .no-break {
    page-break-inside: avoid;
    break-inside: avoid;
}
.unbreakable-totals-container {
    page-break-inside: avoid !important;
    break-inside: avoid !important;
    margin-top: -1px; /* Glues seamlessly to the items table above it */
    margin-bottom: 25px;
    width: 100%;
}
 /* Container that forces Terms, Conditions, and Signatures to stick together */
.final-documentation-block {
    page-break-inside: avoid !important;
    break-inside: avoid !important;
    margin-top: 20px;
    padding-bottom: 70px; /* Creates physical space for the footer image below it */
    position: relative;
}
 .header {
    position: fixed;
    top: -30mm; /* Moves the header up into the 45mm blank margin space */
    left: 0;
    right: 0;
    height: 25mm;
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
            
            <!-- Right Side: Moved down slightly with padding-top -->
            <td style="width:40%; text-align:right; vertical-align:top; padding:20px 0 0 0;">
                <div style="font-size:20px; font-weight:bold; color:#2C2C2C; line-height:1.1; margin-bottom:4px;">Purchase Order</div>
                <div style="font-size:12px; font-weight:bold; line-height:1.3;">No: <?= $po->po_code ?? "" ?></div>
<div style="font-size:12px; font-weight:bold; line-height:1.3;">Date: <?= !empty($po->po_date) ? date("M d, Y", strtotime($po->po_date)) : "-" ?></div>                <?php $po_ref = !empty($po->supplier_ref) ? $po->supplier_ref : ($po->quotation_code ?? ''); if (!empty($po_ref)): ?>
                    <div style="font-size:12px; font-weight:bold; line-height:1.3;">Ref No: <?= htmlspecialchars($po_ref) ?></div>
                <?php endif; ?>
<div style="font-size:12px; font-weight:bold; line-height:1.3;">Source of Supply: <?= $po->supplier_type ?? "" ?></div>
            </td>
        </tr>
    </table>
</header>
<div class="page-content">
    <!-- Supplier / Branch Info -->
    <table class="party-table" style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
                <div class="section-title">Supplier</div>
               <div class="info" style="padding:8px;">
                    Company: <?= $po->supplier_name ?? "" ?><br>
                   Contact: <?= $po->contact_number ?? "" ?><br>
                    Email: <?= $po->supplier_email ?? "" ?><br>
                    Address: <?= $po->billing_address ?? "" ?><br>

                    <?= $po->billing_city ?? "" ?>, <?= $po->billing_state ?? "" ?>, <?= $po->billing_country ?? "" ?><br>
                    Attn to: <?= $po->contact_name ?? "" ?><br>
                    TRN: <?= $po->trn_no ?? "" ?><br>
                </div>
            </td>
            <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
                <div class="section-title">BUYER</div>
                <div class="info" style="padding:8px;">
                    <?= $branch_name ?><br>
                    <?= $branch_contact ?><br>
                    <?= $branch_email ?><br>
                    <?= $branch_address ?><br>
                    <?= $branch_location ?><br>
                    TRN: <?= $branch_trn ?><br>
                    Web: <?= $branch_web ?>
                </div>
            </td>
        </tr>
    </table>
    <?php if (!empty(trim((string)($po->project ?? '')))): ?>
    <div style="font-size:12px; margin:0 0 15px 0; padding:5px 8px; border:1px solid #999; background:#f5f5f5;">
        <strong>Project Name:</strong> <?= htmlspecialchars(trim($po->project)) ?>
    </div>
    <?php endif; ?>

    <!-- Billing Address / Shipping Address Info -->
    <table class="party-table" style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
                <div class="section-title">SHIPPING & BILLING ADDRESS </div>
                <div class="info" style="padding:8px;">
                      <?= $branch_address ?><br>
                    <?= $branch_location ?><br>
                    <!-- <?= $po->billing_address ?? "" ?><br>
                    <?= $po->billing_city ?? "" ?>, <?= $po->billing_state ?? "" ?>, <?= $po->billing_country ?? "" ?> -->
                </div>
            </td>
            <td width="50%" style="padding:0; border:1px solid #d9d9d9;">
                <div class="section-title">SHIPPING TERMS</div>
                <div class="info" style="padding:8px; text-transform: none;">
                    Currency: <?= $po->currency_abbr ?? "" ?><br> 
                    <?= $po->shipping_term ?? 'Delivery: Buyer\'s designated shipping address.<br>
                    Delivery Time: Within <span style="display:inline-block; width: 20px; border-bottom: 1px solid #000;"></span> working days from PO confirmation.<br>
                    Delivery Charges: Included in the quoted price.<br>
                    <span style="font-weight: bold; font-style: italic;">Any damaged or incorrect items shall be replaced by the Supplier at no additional cost.</span>' ?>
                </div>
            </td>
        </tr>
    </table>

    <!-- PO Info -->
    <!-- <table class="party-table">
        <tr>
            <td>Date: <strong><?= !empty($po->po_date) ? date("d-m-Y", strtotime($po->po_date)) : "-" ?></strong></td>
            <td>PO No: <strong><?= $po->po_code ?? "" ?></strong></td>
            <td>Prepared By: <strong><?= $po->created_by ?? "" ?></strong></td>
            <td>Approved By: <strong><?= $po->user_name ?? '-' ?></strong></td>
        </tr>
    </table> -->

    <!-- Products -->
    <table class="products">
        <thead>
            <tr>
                <th>#</th>
                <th>Item Code</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Price</th>
                <!-- <th>Currency</th> -->
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sl = 1; 
            $total_before_vat = 0;
            $total_discount = $po->discount;
            $grand_total = 0;

            foreach ($po_tr as $item): 
                $total_before_vat += $item->price * $item->quantity;
                // $total_discount += $item->dis_amt;
                $grand_total += $item->total;
            ?>
            <tr>
                <td><?= $sl++ ?></td>
                <td><?= $item->item_name ?? "" ?></td>
                <td><?= $item->desc ?? "" ?></td>
                <td><?= $item->quantity ?? 0 ?></td>
                <td><?= $item->unit_name ?? "" ?></td>
                <td><?= number_format((float)($item->price ?? 0), 2) ?></td>
                <!-- <td><?= $po->currency_abbr ?? "" ?></td> -->
                <!-- <td><?= number_format($item->dis_amt, 2) ?></td> -->
                <td><?= number_format((float)($item->total ?? 0), 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="unbreakable-totals-container" style="border:1px solid #000; padding:0; margin:0;">
    <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
        <tr>
            <td style="width:54%; vertical-align:middle; padding:12px; text-align:left;">
                <strong>Amount in Words:</strong><br><br>
                <span style="font-size:12px; line-height:1.4;">
                   <?= numberToWordsCurrency((float)($po->grand_total ?? 0), $po->currency_abbr ?? "AED"); ?>
                </span>
            </td>

            <td style="width:46%; padding:0; vertical-align:top;">
                <table style="width:100%; border-collapse:collapse; margin:0; ">
                    
                    <tr>
                        <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa; width:60%;">Gross</td>
                        <td style="text-align:right; padding:7px; background-color:#f2f2f2;border-bottom:1px solid #aaa; font-weight:bold;">
                            <?= number_format((float)($po->sub_total ?? 0), 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">Discount</td>
                        <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa;background-color:#f2f2f2;">
                            <?= number_format((float)($po->discount ?? 0), 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold; text-align:right; background-color:#e6e6e6; padding:7px; border-bottom:1px solid #aaa;">NET</td>
                        <td style="text-align:right; font-weight:bold; padding:7px; background-color:#e6e6e6;border-bottom:1px solid #aaa;">
                            <?= number_format((float)($po->sub_total ?? 0) - (float)($po->discount ?? 0), 2) ?>
                        </td>
                    </tr>

                    <?php foreach ([['Transportation Charge','trans_charge'],['Customs Charge','cust_charge'],['Other Charges','add_charge']] as $fc): if ((float)($po->{$fc[1]} ?? 0) > 0): ?>
                    <tr>
                        <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;"><?= $fc[0] ?><?= !empty($po->freight_mode) ? " (" . htmlspecialchars($po->freight_mode ?? "") . ")" : "" ?></td>
                        <td style="text-align:right; padding:7px; border-bottom:1px solid #aaa; background-color:#f2f2f2;"><?= number_format((float)($po->{$fc[1]} ?? 0), 2) ?></td>
                    </tr>
                    <?php endif; endforeach; ?>

                    <tr>
                        <td style="font-weight:bold; text-align:right; background-color:#f2f2f2; padding:7px; border-bottom:1px solid #aaa;">VAT (<?= $po->vat_percent ?? 0 ?>%)</td>
                        <td style="text-align:right; padding:7px;border-bottom:1px solid #aaa;background-color:#f2f2f2;">
                           <?= number_format((float)($po->vat_amt ?? 0), 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold; background:#2C2C2C; color:#C49A00; text-align:right; padding:8px;">Total Amount</td>
                        <td style="text-align:right; font-weight:bold; background:#2C2C2C; color:#C49A00; padding:8px;">
                            <?= number_format((float)($po->grand_total ?? 0), 2) ?>
                        </td>
                    </tr>  

                </table>
            </td>
        </tr>
    </table>
</div>


            <div class="final-documentation-block">

    <!-- Terms -->
    <div class="terms-title">Terms & Conditions</div>
    <table class="terms-table">
        <tr>
            <td>Validity</td>
            <td><?= $po->validity ?? '-' ?></td>
        </tr>
        <tr>
            <td>Freight Mode</td>
            <td><?= $po->freight_mode ?? '-' ?></td>
        </tr>
        <?php if (!empty($po->subject)): ?>
        <tr>
            <td>Freight Name</td>
            <td><?= htmlspecialchars($po->subject ?? "") ?></td>
        </tr>
        <?php endif; ?>

       
        <tr>
            <td>Payment Terms</td>
            <td><?= $po->payment_term ?? '-' ?></td>
        </tr>
        <!-- <tr>
            <td>Delivery Terms</td>
            <td><?= $po->delivery_term ?? '-' ?></td>
        </tr> -->
        <tr>
            <td>Special Instruction</td>
            <td><?= $po->terms_and_condition ?? '-' ?></td>
        </tr>
        <!-- <tr>
            <td>Remarks</td>
            <td><?= $po->remarks ?? '-' ?></td>
        </tr> -->
    </table>

<table width="100%" style="border-collapse:collapse; table-layout:fixed; margin-top:20px;">
    <tr>

        <!-- Prepared By -->
        <td style="text-align:left; vertical-align:top; width:25%; padding:0 5px;">
            <strong>Prepared By:</strong><br>

            <?php if (!empty($prepared_signature)) { ?>
                <img src="<?= base_url('public/employee/' . $prepared_signature) ?>"
                     style="height:60px; margin-top:5px;"><br>
            <?php } ?>

            <span><?= htmlspecialchars($prepared_by_name ?? '') ?></span>
        </td>

        <!-- Checked By -->
        <td style="text-align:center; vertical-align:top; width:25%; padding:0 5px;">
            <strong>Checked By:</strong><br>

            <?php if (!empty($checked_signature)) { ?>
                <img src="<?= base_url('public/employee/' . $checked_signature) ?>"
                     style="height:60px; margin-top:5px;"><br>
            <?php } ?>

            <span><?= htmlspecialchars($checked_by_name ?? '') ?></span>
        </td>

        <!-- Approved By -->
        <td style="text-align:center; vertical-align:top; width:25%; padding:0 5px;">
            <strong>Approved By:</strong><br>

            <?php if (!empty($approved_signature)) { ?>
                <img src="<?= base_url('public/employee/' . $approved_signature) ?>"
                     style="height:60px; margin-top:5px;"><br>
            <?php } ?>

            <span><?= htmlspecialchars($approved_by_name ?? '') ?></span>
        </td>

        <!-- Stamp -->
        <td style="text-align:right; vertical-align:top; width:25%;">

            <?php if (!empty($branch_stamp)) { ?>

                <?php
                $path = FCPATH . ltrim($branch_stamp, './');

                if (file_exists($path)) {
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                ?>
                   <img src="<?= $base64 ?>"
     style="max-width:140px; max-height:100px; margin-top:-10px;">
                <?php } ?>

            <?php } ?>

        </td>

    </tr>
</table>
</div>
</div>
<!-- Footer -->
    <div class="footer">
    <img src="<?= $footerPath ?>" alt="Logo">
</div>

</body>
</html>
