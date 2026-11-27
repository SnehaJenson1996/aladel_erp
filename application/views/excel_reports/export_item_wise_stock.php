<?php

header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=Item_Wise_Stock_Details.xls");
header("Pragma: no-cache");
header("Expires: 0");

$company_name = '';
$company_address = '';
$company_city = '';
$company_pincode = '';
$company_country = '';
$company_email_id = '';
$company_telephone = '';
$company_website = '';
$company_TRN = '';

foreach ($comapny_records as $company) {

    $company_name      = $company->company_name;
    $company_address   = $company->company_address;
    $company_city      = $company->company_city;
    $company_pincode   = $company->company_pincode;
    $company_country   = $company->company_country;
    $company_email_id  = $company->company_email_id;
    $company_telephone = $company->company_telephone;
    $company_website   = $company->company_website;
    $company_TRN       = $company->company_TRN;
}

?>

<html>

<head>

    <meta charset="UTF-8">

</head>

<body>

    <!-- Header -->

    <table width="100%" border="0" cellspacing="0" cellpadding="5">

        <tr>

            <td align="left">

                <strong style="font-size:16px;">
                    Item Wise Stock Details
                </strong>

            </td>

            <td align="right">

                <strong>
                    <?php echo htmlspecialchars($company_name); ?>
                </strong>

            </td>

        </tr>

    </table>


    <br>


    <!-- Date -->

    <table width="100%" border="1" cellspacing="0" cellpadding="5">

        <tr>

            <td>
                <strong>Date:</strong>
                <?php echo date('d-M-Y'); ?>
            </td>

        </tr>

    </table>


    <br>


    <!-- Stock Report -->

    <table width="100%" border="1" cellspacing="0" cellpadding="5">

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

                <td align="center">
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

                <td align="center">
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

                        <?php echo htmlspecialchars($row->supplier_code ?? ''); ?>
                        <br>
                        <?php echo htmlspecialchars($row->supplier_name ?? ''); ?>

                    <?php } else { ?>

                        <?php echo htmlspecialchars($row->cust_code ?? ''); ?>
                        <br>
                        <?php echo htmlspecialchars($row->cust_name ?? ''); ?>

                    <?php } ?>

                </td>

                <td align="right">
                    <?php echo number_format((float)$row->quantity, 2); ?>
                </td>

                <td align="right">
                    <?php echo number_format((float)$row->price, 2); ?>
                </td>

                <td align="right">
                    <?php echo number_format((float)$row->stock_value, 2); ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</body>

</html>

