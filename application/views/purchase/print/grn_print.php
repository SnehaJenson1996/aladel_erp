<!DOCTYPE html>
<html>
<head>
    <title>Goods Received Note</title>

    <style>

        body {
            font-family: "Franklin Gothic Book", Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .title {
            text-align: center;
            margin: 20px 0 15px 0;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            color: #2C2C2C;
        }

        .page-header {
            width: 100%;
            background: #fff;
            z-index: 999;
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

        .footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -5mm;
        }

        .footer img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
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

            .main-content {
                margin-top: 0;
            }
        }

        .header-img {
            margin-top: -2mm;
        }

        .no-break {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .final-documentation-block {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            margin-top: 20px;
            padding-bottom: 70px;
            position: relative;
        }

        .header {
            position: fixed;
            top: -30mm;
            left: 0;
            right: 0;
            height: 25mm;
        }

    </style>

</head>

<body>


<!-- ================= HEADER ================= -->

<header class="header">

    <table style="width:100%; border-collapse:collapse;">

        <tr>

            <td width="50%" style="vertical-align:top;">

                <img
                    src="<?= $headerPath ?>"
                    style="
                        max-height:100px;
                        margin-top:15px;
                        display:block;
                    "
                >

            </td>


            <td
                style="
                    width:50%;
                    text-align:right;
                    vertical-align:top;
                    padding:30px 0 0 0;
                "
            >

                <div
                    style="
                        font-size:20px;
                        font-weight:bold;
                        color:#2C2C2C;
                        line-height:1.1;
                        margin-bottom:4px;
                    "
                >
                    Goods Received Note
                </div>


                <div
                    style="
                        font-size:12px;
                        font-weight:bold;
                        line-height:1.3;
                    "
                >
                    Doc No:
                    <?= $grn[0]->grn_code ?>
                </div>

                <div
    style="
        font-size:12px;
        font-weight:bold;
        line-height:1.3;
    "
>
    Supplier Reference:
    <?= !empty($grn[0]->ref_no) ? $grn[0]->ref_no : '-' ?>
</div>

                <div
                    style="
                        font-size:12px;
                        font-weight:bold;
                        line-height:1.3;
                    "
                >
                    Date:
                    <?= date(
                        'M d, Y',
                        strtotime($grn[0]->grn_date)
                    ) ?>
                </div>

            </td>

        </tr>

    </table>

</header>



<div class="page-content">


    <!-- ================= SUPPLIER / BUYER ================= -->

    <table
        class="party-table"
        style="
            width:100%;
            border-collapse:collapse;
            margin-bottom:15px;
        "
    >

        <tr>

            <!-- Supplier -->

            <td
                width="50%"
                style="
                    padding:0;
                    border:1px solid #d9d9d9;
                "
            >

                <div class="section-title">
                    Supplier
                </div>


                <div
                    class="info"
                    style="padding:8px;"
                >

                    Company:
                    <?= $grn[0]->supplier_name ?>
                    <br>

                    Contact:
                    <?= $grn[0]->contact_number ?>
                    <br>

                    Email:
                    <?= $grn[0]->supplier_email ?>
                    <br>

                    Address:
                    <?= $grn[0]->billing_address ?>
                    <br>


                    <?php if (!empty($grn[0]->trn_no)): ?>

                        TRN:
                        <?= $grn[0]->trn_no ?>
                        <br>

                    <?php endif; ?>

                </div>

            </td>



            <!-- Buyer -->

            <td
                width="50%"
                style="
                    padding:0;
                    border:1px solid #d9d9d9;
                "
            >

                <div class="section-title">
                    BUYER
                </div>


                <div
                    class="info"
                    style="padding:8px;"
                >

                    <?= $branch_name ?? 'Company Name' ?>
                    <br>

                    <?= $branch_contact ?? '' ?>
                    <br>

                    <?= $branch_email ?? '' ?>
                    <br>

                    <?= $branch_address ?? '' ?>
                    <br>

                    <?= $branch_location ?? '' ?>
                    <br>


                    <?php if (!empty($branch_trn)): ?>

                        TRN:
                        <?= $branch_trn ?>
                        <br>

                    <?php endif; ?>

                </div>

            </td>

        </tr>

    </table>



    <!-- ================= PRODUCTS ================= -->

    <table class="products">

        <thead>

            <tr>

                <th style="width:5%;">
                    #
                </th>

                <th style="width:15%;">
                    Item Name
                </th>

                <th style="width:35%;">
                    Description
                </th>

                <th style="width:8%;">
                    Qty
                </th>

                <th style="width:8%;">
                    Unit
                </th>

                <th style="width:12%;">
                    Price
                </th>

                <th style="width:17%;">
                    Total
                </th>

            </tr>

        </thead>


        <tbody>

            <?php

            $sl_no = 1;

            $total_before_vat = 0;


            foreach ($grn_tr as $detail):


                $line_total =
                    $detail->total
                    ??
                    (
                        $detail->price *
                        $detail->rec_quantity
                    );


                $total_before_vat +=
                    (
                        $detail->price *
                        $detail->rec_quantity
                    );

            ?>

                <tr>

                    <td>
                        <?= $sl_no++; ?>
                    </td>


                    <td>
                        <?= $detail->item_name; ?>
                    </td>


                    <td style="text-align:left;">
                        <?php $d = (isset($detail->po_description) && $detail->po_description !== "") ? $detail->po_description : $detail->item_description; echo nl2br(htmlspecialchars(trim(strip_tags(html_entity_decode((string)$d, ENT_QUOTES, "UTF-8"))))); ?>
                    </td>


                    <td>
                        <?= $detail->rec_quantity; ?>
                    </td>


                    <td>
                        <?= $detail->unit_name; ?>
                    </td>


                    <td style="text-align:right;">

                        <?= number_format(
                            (float)$detail->price,
                            2
                        ); ?>

                    </td>


                    <td style="text-align:right;">

                        <?= number_format(
                            (float)$line_total,
                            2
                        ); ?>

                    </td>

                </tr>


            <?php endforeach; ?>

        </tbody>

    </table>



    <!-- ================= TOTAL VARIABLES ================= -->

    <?php


    $vat_amount =
        $grn[0]->vat_amt ?? 0;


    $discount =
        $grn[0]->discount ?? 0;

        $other_expense  = $grn[0]->other_expence ?? 0;

        $customs_charge =
    $grn[0]->customs_charge ?? 0;

$bank_charge =
    $grn[0]->bank_charge ?? 0;


    $grand_total =
        $grn[0]->grand_total ?? 0;


   $net_amount =
    $total_before_vat -
    $discount +
    $other_expense +
    $customs_charge +
    $bank_charge;



    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | First try GRN currency.
    | If your query returns currency_abbr,
    | this fallback will also work.
    |
    */

    $currency =
        !empty($grn[0]->currency)
        ?
        strtoupper($grn[0]->currency)
        :
        (
            !empty($grn[0]->currency_abbr)
            ?
            strtoupper($grn[0]->currency_abbr)
            :
            'AED'
        );



    /*
    |--------------------------------------------------------------------------
    | Conversion Rate
    |--------------------------------------------------------------------------
    */

  $conversion_rate =
    !empty($grn[0]->currency_rate)
    ? (float)$grn[0]->currency_rate
    : 1;



    /*
    |--------------------------------------------------------------------------
    | Converted Total AED
    |--------------------------------------------------------------------------
    */

    if (
        isset($grn[0]->converted_total) &&
        $grn[0]->converted_total !== ''
    ) {

        $converted_total =
            (float)$grn[0]->converted_total;

    } else {

        $converted_total =
            (float)$grand_total *
            $conversion_rate;
    }


    ?>



    <!-- ================= TOTALS ================= -->

    <div
        class="unbreakable-totals-container"
        style="
            border:1px solid #000;
            padding:0;
            margin:0;
        "
    >


        <table
            style="
                width:100%;
                border-collapse:collapse;
                table-layout:fixed;
            "
        >

            <tr>


                <!-- ================= AMOUNT IN WORDS ================= -->

                <td
                    style="
                        width:54%;
                        vertical-align:middle;
                        padding:12px;
                        text-align:left;
                    "
                >

                    <strong>
                        Amount in Words:
                    </strong>

                    <br><br>


                    <span
                        style="
                            font-size:12px;
                            line-height:1.4;
                        "
                    >

                        <?php

                        if (
                            function_exists(
                                'numberToWordsCurrency'
                            )
                        ) {

                            echo numberToWordsCurrency(
                                (float)$grand_total,
                                $currency
                            );
                        }

                        ?>

                    </span>

                </td>



                <!-- ================= TOTAL TABLE ================= -->

                <td
                    style="
                        width:46%;
                        padding:0;
                        vertical-align:top;
                    "
                >


                    <table
                        style="
                            width:100%;
                            border-collapse:collapse;
                            margin:0;
                        "
                    >


                        <!-- Total Before VAT -->

                        <tr>

                            <td
                                style="
                                    font-weight:bold;
                                    text-align:right;
                                    background-color:#f2f2f2;
                                    padding:7px;
                                    border-bottom:1px solid #aaa;
                                    width:60%;
                                "
                            >
                                Total Before VAT
                            </td>


                            <td
                                style="
                                    text-align:right;
                                    padding:7px;
                                    background-color:#f2f2f2;
                                    border-bottom:1px solid #aaa;
                                    font-weight:bold;
                                "
                            >

                                <?= number_format(
                                    (float)$total_before_vat,
                                    2
                                ) ?>

                            </td>

                        </tr>



                        <!-- Discount -->

                        <tr>

                            <td
                                style="
                                    font-weight:bold;
                                    text-align:right;
                                    background-color:#f2f2f2;
                                    padding:7px;
                                    border-bottom:1px solid #aaa;
                                "
                            >
                                Discount Amount
                            </td>


                            <td
                                style="
                                    text-align:right;
                                    padding:7px;
                                    border-bottom:1px solid #aaa;
                                    background-color:#f2f2f2;
                                "
                            >

                                <?= number_format(
                                    (float)$discount,
                                    2
                                ) ?>

                            </td>

                        </tr>

                        <?php if ((float)$other_expense > 0): ?>
<tr>
    <td
        style="
            font-weight:bold;
            text-align:right;
            background-color:#f2f2f2;
            padding:7px;
            border-bottom:1px solid #aaa;
        "
    >
        Other Expense
    </td>

    <td
        style="
            text-align:right;
            padding:7px;
            border-bottom:1px solid #aaa;
            background-color:#f2f2f2;
        "
    >
        <?= number_format((float)$other_expense, 2) ?>
    </td>
</tr>
<?php endif; ?>

                        <?php if ((float)$customs_charge > 0): ?>

<tr>

    <td
        style="
            font-weight:bold;
            text-align:right;
            background-color:#f2f2f2;
            padding:7px;
            border-bottom:1px solid #aaa;
        "
    >
        Customs Charge
    </td>

    <td
        style="
            text-align:right;
            padding:7px;
            border-bottom:1px solid #aaa;
            background-color:#f2f2f2;
        "
    >

        <?= number_format(
            (float)$customs_charge,
            2
        ) ?>

    </td>

</tr>

<?php endif; ?>

<?php if ((float)$bank_charge > 0): ?>

<tr>

    <td
        style="
            font-weight:bold;
            text-align:right;
            background-color:#f2f2f2;
            padding:7px;
            border-bottom:1px solid #aaa;
        "
    >
        Bank Charge
    </td>

    <td
        style="
            text-align:right;
            padding:7px;
            border-bottom:1px solid #aaa;
            background-color:#f2f2f2;
        "
    >

        <?= number_format(
            (float)$bank_charge,
            2
        ) ?>

    </td>

</tr>

<?php endif; ?>



                        <!-- Net -->

                        <tr>

                            <td
                                style="
                                    font-weight:bold;
                                    text-align:right;
                                    background-color:#e6e6e6;
                                    padding:7px;
                                    border-bottom:1px solid #aaa;
                                "
                            >
                                NET
                            </td>


                            <td
                                style="
                                    text-align:right;
                                    font-weight:bold;
                                    padding:7px;
                                    background-color:#e6e6e6;
                                    border-bottom:1px solid #aaa;
                                "
                            >

                                <?= number_format(
                                    (float)$net_amount,
                                    2
                                ) ?>

                            </td>

                        </tr>



                        <!-- VAT -->

                        <tr>

                            <td
                                style="
                                    font-weight:bold;
                                    text-align:right;
                                    background-color:#f2f2f2;
                                    padding:7px;
                                    border-bottom:1px solid #aaa;
                                "
                            >
                                VAT Amount
                            </td>


                            <td
                                style="
                                    text-align:right;
                                    padding:7px;
                                    border-bottom:1px solid #aaa;
                                    background-color:#f2f2f2;
                                "
                            >

                                <?= number_format(
                                    (float)$vat_amount,
                                    2
                                ) ?>

                            </td>

                        </tr>



                        <!-- Grand Total -->

                        <tr>

                            <td
                                style="
                                    font-weight:bold;
                                    background:#2C2C2C;
                                    color:#C49A00;
                                    text-align:right;
                                    padding:8px;
                                "
                            >
                                Total Amount
                            </td>


                            <td
                                style="
                                    text-align:right;
                                    font-weight:bold;
                                    background:#2C2C2C;
                                    color:#C49A00;
                                    padding:8px;
                                "
                            >

                                <?= $currency ?>
                                <?= number_format(
                                    (float)$grand_total,
                                    2
                                ) ?>

                            </td>

                        </tr>



                        <!-- ================= CURRENCY CONVERSION ================= -->

                        <?php if ($currency !== 'AED'): ?>


                            <!-- Currency -->

                            <tr>

                                <td
                                    style="
                                        font-weight:bold;
                                        text-align:right;
                                        background-color:#f2f2f2;
                                        padding:7px;
                                        border-bottom:1px solid #aaa;
                                    "
                                >
                                    Currency
                                </td>


                                <td
                                    style="
                                        text-align:right;
                                        padding:7px;
                                        background-color:#f2f2f2;
                                        border-bottom:1px solid #aaa;
                                    "
                                >

                                    <?= htmlspecialchars(
                                        $currency
                                    ) ?>

                                </td>

                            </tr>



                            <!-- Conversion Rate -->

                            <tr>

                                <td
                                    style="
                                        font-weight:bold;
                                        text-align:right;
                                        background-color:#f2f2f2;
                                        padding:7px;
                                        border-bottom:1px solid #aaa;
                                    "
                                >
                                    Conversion Rate
                                </td>


                                <td
                                    style="
                                        text-align:right;
                                        padding:7px;
                                        background-color:#f2f2f2;
                                        border-bottom:1px solid #aaa;
                                    "
                                >

                                    1
                                    <?= htmlspecialchars(
                                        $currency
                                    ) ?>

                                    =

                                    <?= number_format(
                                        $conversion_rate,
                                        4
                                    ) ?>

                                    AED

                                </td>

                            </tr>



                            <!-- Converted AED Total -->

                            <tr>

                                <td
                                    style="
                                        font-weight:bold;
                                        background:#2C2C2C;
                                        color:#C49A00;
                                        text-align:right;
                                        padding:8px;
                                    "
                                >

                                    Converted Total (AED)

                                </td>


                                <td
                                    style="
                                        text-align:right;
                                        font-weight:bold;
                                        background:#2C2C2C;
                                        color:#C49A00;
                                        padding:8px;
                                    "
                                >

                                    AED

                                    <?= number_format(
                                        $converted_total,
                                        2
                                    ) ?>

                                </td>

                            </tr>


                        <?php endif; ?>


                    </table>

                </td>

            </tr>

        </table>

    </div>



    <!-- ================= SIGNATURE / STAMP ================= -->

    <div class="final-documentation-block">


        <table
            width="100%"
            style="
                border-collapse:collapse;
                table-layout:fixed;
                margin-top:30px;
            "
        >

            <tr>


                <!-- Stamp -->

                <td
                    style="
                        text-align:center;
                        vertical-align:top;
                        width:25%;
                    "
                >


                    <?php

                    if (!empty($branch_stamp)) {


                        $path =
                            FCPATH .
                            ltrim(
                                $branch_stamp,
                                './'
                            );


                        if (file_exists($path)) {


                            $type =
                                pathinfo(
                                    $path,
                                    PATHINFO_EXTENSION
                                );


                            $data =
                                file_get_contents(
                                    $path
                                );


                            $base64 =
                                'data:image/' .
                                $type .
                                ';base64,' .
                                base64_encode(
                                    $data
                                );

                    ?>


                            <img
                                src="<?= $base64 ?>"
                                style="
                                    max-width:140px;
                                    max-height:100px;
                                    margin-top:-10px;
                                "
                            >


                    <?php

                        }

                    }

                    ?>


                </td>

            </tr>

        </table>

    </div>


</div>



<!-- ================= FOOTER ================= -->

<div class="footer">

    <img
        src="<?= $footerPath ?>"
        alt="Footer"
    >

</div>


</body>
</html>