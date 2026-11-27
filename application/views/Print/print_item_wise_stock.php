<?php

$company_name = '';
$company_address = '';
$company_city = '';
$company_country = '';
$company_email_id = '';
$company_telephone = '';
$company_website = '';

foreach ($comapny_records as $company) {

    $company_name      = $company->company_name;
    $company_address   = $company->company_address;
    $company_city      = $company->company_city;
    $company_country   = $company->company_country;
    $company_email_id  = $company->company_email_id;
    $company_telephone = $company->company_telephone;
    $company_website   = $company->company_website;
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Inventory Stock Report</title>

    <style>

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f2f2f2;
            font-weight: bold;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: middle;
        }

        .header-table td {
            border: none;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .report-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
        }

        .date-table {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .stock-table {
            table-layout: fixed;
        }

        .stock-table th:nth-child(1) {
            width: 5%;
        }

        .stock-table th:nth-child(2) {
            width: 9%;
        }

        .stock-table th:nth-child(3) {
            width: 10%;
        }

        .stock-table th:nth-child(4) {
            width: 17%;
        }

        .stock-table th:nth-child(5) {
            width: 7%;
        }

        .stock-table th:nth-child(6) {
            width: 12%;
        }

        .stock-table th:nth-child(7) {
            width: 19%;
        }

        .stock-table th:nth-child(8) {
            width: 8%;
        }

        .stock-table th:nth-child(9) {
            width: 8%;
        }

        .stock-table th:nth-child(10) {
            width: 10%;
        }

        .stock-table td {
            word-wrap: break-word;
        }

    </style>

</head>

<body>

    <!-- Header -->

    <table class="header-table">

        <tr>

            <td width="50%" align="left">

                <p class="report-title">
                    Inventory Stock Report
                </p>

            </td>

            <td width="50%" align="right">

                <span class="company-name">
                    <?php echo htmlspecialchars($company_name); ?>
                </span>

            </td>

        </tr>

    </table>


    <!-- Date -->

    <table class="date-table">

        <tr>

            <td>

                <strong>Date:</strong>

                <?php echo date('d-M-Y'); ?>

            </td>

        </tr>

    </table>


    <!-- Stock Report -->

    <table class="stock-table">

        <thead>

            <tr>

                <th>Sr. No</th>

                <th>Stock Date</th>

                <th>Item Code</th>

                <th>Item Name</th>

                <th>Type</th>

                <th>Reference</th>

                <th>Supplier / Customer</th>

                <th>Quantity</th>

                <th>Unit Price</th>

                <th>Total Value</th>

            </tr>

        </thead>


        <tbody>

        <?php

        $i = 1;

        foreach ($records as $row):

        ?>

            <tr>

                <td class="text-center">
                    <?php echo $i++; ?>
                </td>

                <td>
                    <?php
                    echo !empty($row->stock_date)
                        ? date('d-m-Y', strtotime($row->stock_date))
                        : '';
                    ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row->product_code ?? ''); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row->product_name ?? ''); ?>
                </td>

                <td class="text-center">
                    <?php echo htmlspecialchars($row->stock_type ?? ''); ?>
                </td>

                <td>

                    <?php if ($row->stock_type == 'IN') { ?>

                        <?php echo htmlspecialchars($row->grn_code ?? ''); ?>

                    <?php } else { ?>

                        <?php echo htmlspecialchars($row->invoice_code ?? ''); ?>

                    <?php } ?>

                </td>

                <td>

                    <?php if ($row->stock_type == 'IN') { ?>

                        <strong>
                            <?php echo htmlspecialchars($row->supplier_code ?? ''); ?>
                        </strong>

                        <br>

                        <?php echo htmlspecialchars($row->supplier_name ?? ''); ?>

                    <?php } else { ?>

                        <strong>
                            <?php echo htmlspecialchars($row->cust_code ?? ''); ?>
                        </strong>

                        <br>

                        <?php echo htmlspecialchars($row->cust_name ?? ''); ?>

                    <?php } ?>

                </td>

                <td class="text-right">
                    <?php echo number_format((float)$row->quantity, 2); ?>
                </td>

                <td class="text-right">
                    <?php echo number_format((float)$row->price, 2); ?>
                </td>

                <td class="text-right">
                    <?php echo number_format((float)$row->stock_value, 2); ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</body>

</html>



<script>
    window.onload = function () {
        window.print();
    };
</script>


