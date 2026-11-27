
<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>Delivery Note Report</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            max-width: 100%;
            max-height: 100px;
        }

        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
            font-weight: bold;
        }

        .status-active {
            color: green;
            font-weight: bold;
        }

        .status-pending {
            color: red;
            font-weight: bold;
        }

        @media print {

            body {
                margin: 10px;
            }

            .no-print {
                display: none;
            }

        }

    </style>

</head>

<body>

    <!-- COMPANY HEADER -->

    <?php if (!empty($headerPath)) { ?>

        <div class="header">

            <img src="<?= $headerPath; ?>">

        </div>

    <?php } ?>


    <!-- REPORT TITLE -->

    <div class="report-title">
        Delivery Note Report
    </div>


    <!-- REPORT TABLE -->

    <table>

        <thead>

            <tr>
                <th>Sl.No</th>
                <th>Delivery Note Code</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Created By</th>
            </tr>

        </thead>


        <tbody>

        <?php if (!empty($records)) { ?>

            <?php
            $i = 1;

            foreach ($records as $row) {
            ?>

                <tr>

                    <!-- SL NO -->

                    <td>
                        <?= $i++; ?>
                    </td>


                    <!-- DELIVERY NOTE CODE -->

                    <td>
                        <?= htmlspecialchars(
                            $row->delivery_code ?? ''
                        ); ?>
                    </td>


                    <!-- DATE -->

                    <td>

                        <?php
                        if (!empty($row->delivery_date)) {

                            echo date(
                                'd-m-Y',
                                strtotime($row->delivery_date)
                            );

                        }
                        ?>

                    </td>


                    <!-- CUSTOMER -->

                    <td>
                        <?= htmlspecialchars(
                            $row->customer_name ?? ''
                        ); ?>
                    </td>


                    <!-- STATUS -->

                    <td>

                        <?php
                        if (($row->invoice_status ?? 0) == 1) {
                        ?>

                            <span class="status-active">
                                Active
                            </span>

                        <?php
                        } else {
                        ?>

                            <span class="status-pending">
                                Pending
                            </span>

                        <?php
                        }
                        ?>

                    </td>


                    <!-- CREATED BY -->

                    <td>
                        <?= htmlspecialchars(
                            $row->created_by ?? ''
                        ); ?>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>

                <td colspan="6" style="text-align:center;">
                    No records found
                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>


    <script>

        window.onload = function () {
            window.print();
        };

    </script>

</body>
</html>

