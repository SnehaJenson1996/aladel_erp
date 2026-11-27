
<!DOCTYPE html>
<html>
<head>
    <title>Purchase Return</title>

    <style>
        body {
            font-family: "Franklin Gothic Book", Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            color: #333;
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

        .party-table.reference-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .party-table.reference-table td {
            border: 1px solid #aaa;
            padding: 8px 10px;
            font-size: 12px;
            vertical-align: middle;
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
            text-align: center;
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

        .remarks-box {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 35px;
            font-size: 12px;
        }

        .signature-table {
            width: 100%;
            margin-top: 50px;
            font-size: 12px;
        }

        .signature-table td {
            text-align: center;
            width: 33.33%;
            padding: 10px;
        }

        .footer {
            position: fixed;
            bottom: -50px;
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

        .header-img {
            margin-top: -2mm;
        }

        @page {
            margin: 1mm 12mm 12mm 12mm;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

<!-- ================= HEADER ================= -->

<table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
    <tr>

        <!-- Logo -->
        <td style="width:60%; padding:5px 5px 5px 0;">

            <?php if (!empty($headerPath)): ?>
                <img src="<?= $headerPath ?>"
                     class="header-img"
                     style="max-height:120px;">
            <?php endif; ?>


        </td>


        <!-- Purchase Return Info -->
        <td style="width:40%; text-align:right; padding:5px;">

            <div style="font-size:24px; font-weight:bold; color:#2C2C2C;">
                Purchase Return
            </div>

            <div style="font-size:14px;">
                <?= htmlspecialchars($master->return_code ?? '') ?>
            </div>

            <div style="font-size:14px;">
                <?= !empty($master->return_date)
                    ? date('d-m-Y', strtotime($master->return_date))
                    : '--' ?>
            </div>

        </td>

    </tr>
</table>


<!-- ================= REFERENCE DETAILS ================= -->

<table class="party-table reference-table">

    <tr>

        <td width="50%">
            Supplier :
            <strong>
                <?= htmlspecialchars($master->supplier_name ?? '--') ?>
            </strong>
        </td>

        <td width="50%">
            GRN No :
            <strong>
                <?= htmlspecialchars($master->grn_code ?? '--') ?>
            </strong>
        </td>

    </tr>


    <tr>

        <td width="50%">
            Contact :
            <strong>
                <?= htmlspecialchars($master->contact_number ?? '--') ?>
            </strong>
        </td>

        <td width="50%">
            Return Date :
            <strong>
                <?= !empty($master->return_date)
                    ? date('d-m-Y', strtotime($master->return_date))
                    : '--' ?>
            </strong>
        </td>

    </tr>


    <tr>

        <td width="50%">
            Address :
            <strong>
                <?= !empty($master->billing_address)
                    ? nl2br(htmlspecialchars($master->billing_address))
                    : '--' ?>
            </strong>
        </td>

        <td width="50%">
            Return No :
            <strong>
                <?= htmlspecialchars($master->return_code ?? '--') ?>
            </strong>
        </td>

    </tr>

</table>


<!-- ================= ITEMS ================= -->

<table class="products">

    <thead>

        <tr>

            <th>#</th>
            <th>Item Description</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Amount</th>
            <th>Reason</th>

        </tr>

    </thead>


    <tbody>

    <?php
    $i = 1;
    $grand_total = 0;
    ?>

    <?php if (!empty($items)): ?>

        <?php foreach ($items as $row): ?>

            <?php
            $row_total = (float)($row->total ?? 0);
            $grand_total += $row_total;
            ?>

            <tr>

                <td>
                    <?= $i++ ?>
                </td>


                <td style="text-align:left; font-weight:bold;">
                    <?= htmlspecialchars($row->item_name ?? '') ?>
                </td>


                <td>
                    <?= number_format(
                        (float)($row->qty ?? 0),
                        2
                    ) ?>
                </td>


                <td>
                    <?= number_format(
                        (float)($row->price ?? 0),
                        2
                    ) ?>
                </td>


                <td>
                    <?= number_format(
                        $row_total,
                        2
                    ) ?>
                </td>


                <td style="text-align:left;">
                    <?= !empty($row->reason)
                        ? htmlspecialchars($row->reason)
                        : '--' ?>
                </td>

            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="6">
                No returned items found.
            </td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>


<!-- ================= TOTAL ================= -->

<table class="totals">

    <tr>

        <td class="label total">
            Grand Total:
        </td>

        <td class="total">
            <?= number_format($grand_total, 2) ?>
        </td>

    </tr>

</table>


<div style="clear:both;"></div>


<!-- ================= REMARKS ================= -->

<div class="remarks-box">

    <strong>Remarks :</strong>

    <br><br>

    <?= !empty($master->remarks)
        ? nl2br(htmlspecialchars($master->remarks))
        : '--' ?>

</div>


<!-- ================= FOOTER ================= -->

<?php if (!empty($footerPath)): ?>

    <div class="footer">
        <img src="<?= $footerPath ?>" alt="Footer">
    </div>

<?php endif; ?>


<script>
    window.print();
</script>

</body>
</html>

