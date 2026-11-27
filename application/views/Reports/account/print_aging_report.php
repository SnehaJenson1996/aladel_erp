<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">

    <title>Aging Report</title>

    <style>

        @page {
            size: landscape;
            margin: 10mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .report-container {
            width: 100%;
        }

        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .date-table {
            width: 100%;
            margin-bottom: 10px;
        }

        .date-table td {
            padding: 3px;
            font-size: 12px;
        }

        .date-label {
            font-weight: bold;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.report-table th,
        table.report-table td {
            border: 1px solid #000;
            padding: 5px 4px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        table.report-table th {
            background: #d9d9d9;
            font-weight: bold;
        }

        table.report-table td.customer {
            text-align: left;
        }

        table.report-table td.amount {
            text-align: right;
        }

        table.report-table tfoot td {
            font-weight: bold;
            background: #eeeeee;
        }

        .no-print {
            margin-bottom: 10px;
        }

        .print-button {
            padding: 6px 15px;
            background: #f0ad4e;
            border: 1px solid #d58512;
            color: #fff;
            cursor: pointer;
            border-radius: 3px;
        }

        @media print {

            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }

            table.report-table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

        }

    </style>

</head>

<body>

<div class="report-container">

    <!-- PRINT BUTTON -->
    <div class="no-print">
        <button
            type="button"
            class="print-button"
            onclick="window.print();">
            Print
        </button>
    </div>


    <!-- TITLE -->

    <div class="report-title">
        AGING REPORT
    </div>


    <!-- DATE DETAILS -->

    <table class="date-table">

        <tr>

            <td width="10%" class="date-label">
                From Date:
            </td>

            <td width="20%">
                <?php
                if (!empty($from_date)) {
                    echo htmlspecialchars($from_date);
                }
                ?>
            </td>

            <td width="10%" class="date-label">
                To Date:
            </td>

            <td width="20%">
                <?php
                if (!empty($to_date)) {
                    echo htmlspecialchars($to_date);
                }
                ?>
            </td>

            <td width="40%"></td>

        </tr>

    </table>


    <!-- AGING REPORT -->

    <table class="report-table">

        <thead>

            <tr>

                <th width="4%">
                    Sr.No
                </th>

                <th width="12%">
                    Customer
                </th>

                <th width="7%">
                    Txn Date
                </th>

                <th width="8%">
                    Voucher Code
                </th>

                <th width="8%">
                    Pending
                </th>

                <th width="7%">
                    &lt; 30 days
                </th>

                <th width="7%">
                    30 to 60 days
                </th>

                <th width="7%">
                    60 to 90 days
                </th>

                <th width="7%">
                    90 to 120 days
                </th>

                <th width="7%">
                    120 to 180 days
                </th>

                <th width="7%">
                    180 to 360 days
                </th>

                <th width="7%">
                    &gt; 360 days
                </th>

                <th width="7%">
                    Due On
                </th>

            </tr>

        </thead>


        <tbody>

        <?php

        $i = 1;

        $total_pending = 0;
        $total_first   = 0;
        $total_second  = 0;
        $total_third   = 0;
        $total_fourth  = 0;
        $total_fifth   = 0;
        $total_sixth   = 0;
        $total_seventh = 0;

        ?>


        <?php if (!empty($aging_records)) : ?>


            <?php foreach ($aging_records as $row) : ?>


                <?php

                $pending = isset($row->Pending)
                    ? (float)$row->Pending
                    : 0;

                $first = isset($row->first)
                    ? (float)$row->first
                    : 0;

                $second = isset($row->second)
                    ? (float)$row->second
                    : 0;

                $third = isset($row->third)
                    ? (float)$row->third
                    : 0;

                $fourth = isset($row->fourth)
                    ? (float)$row->fourth
                    : 0;

                $fifth = isset($row->fifth)
                    ? (float)$row->fifth
                    : 0;

                $sixth = isset($row->sixth)
                    ? (float)$row->sixth
                    : 0;

                $seventh = isset($row->seventh)
                    ? (float)$row->seventh
                    : 0;


                $total_pending += $pending;
                $total_first   += $first;
                $total_second  += $second;
                $total_third   += $third;
                $total_fourth  += $fourth;
                $total_fifth   += $fifth;
                $total_sixth   += $sixth;
                $total_seventh += $seventh;

                ?>


                <tr>

                    <!-- SR NO -->

                    <td>
                        <?php echo $i++; ?>
                    </td>


                    <!-- CUSTOMER -->

                    <td class="customer">

                        <?php
                        echo isset($row->cust_name)
                            ? htmlspecialchars($row->cust_name)
                            : '';
                        ?>

                    </td>


                    <!-- TRANSACTION DATE -->

                    <td>

                        <?php

                        $invoice_date = isset($row->invoice_date)
                            ? trim((string)$row->invoice_date)
                            : '';

                        if (
                            $invoice_date != '' &&
                            $invoice_date != '0000-00-00' &&
                            $invoice_date != '1970-01-01'
                        ) {

                            $date_parts = explode('-', $invoice_date);

                            if (count($date_parts) == 3) {

                                echo htmlspecialchars(
                                    $date_parts[2] . '-' .
                                    $date_parts[1] . '-' .
                                    $date_parts[0]
                                );

                            }

                        }

                        ?>

                    </td>


                    <!-- VOUCHER -->

                    <td>

                        <?php
                        echo isset($row->inv_code)
                            ? htmlspecialchars($row->inv_code)
                            : '';
                        ?>

                    </td>


                    <!-- PENDING -->

                    <td class="amount">

                        <?php
                        echo number_format($pending, 2);
                        ?>

                    </td>


                    <!-- LESS THAN 30 -->

                    <td class="amount">

                        <?php
                        echo number_format($first, 2);
                        ?>

                    </td>


                    <!-- 30 - 60 -->

                    <td class="amount">

                        <?php
                        echo number_format($second, 2);
                        ?>

                    </td>


                    <!-- 60 - 90 -->

                    <td class="amount">

                        <?php
                        echo number_format($third, 2);
                        ?>

                    </td>


                    <!-- 90 - 120 -->

                    <td class="amount">

                        <?php
                        echo number_format($fourth, 2);
                        ?>

                    </td>


                    <!-- 120 - 180 -->

                    <td class="amount">

                        <?php
                        echo number_format($fifth, 2);
                        ?>

                    </td>


                    <!-- 180 - 360 -->

                    <td class="amount">

                        <?php
                        echo number_format($sixth, 2);
                        ?>

                    </td>


                    <!-- MORE THAN 360 -->

                    <td class="amount">

                        <?php
                        echo number_format($seventh, 2);
                        ?>

                    </td>


                    <!-- DUE ON -->

                    <td>

                        <?php

                        $due_on = isset($row->due_on)
                            ? trim((string)$row->due_on)
                            : '';

                        /*
                         * Don't use strtotime().
                         *
                         * If due_on is invalid/empty/1970,
                         * display blank.
                         */

                        if (
                            $due_on != '' &&
                            $due_on != '0' &&
                            $due_on != '0000-00-00' &&
                            $due_on != '1970-01-01' &&
                            $due_on != '01-01-1970'
                        ) {

                            /*
                             * If database value is YYYY-MM-DD
                             */

                            if (
                                preg_match(
                                    '/^\d{4}-\d{2}-\d{2}$/',
                                    $due_on
                                )
                            ) {

                                $parts = explode('-', $due_on);

                                if (
                                    (int)$parts[0] > 1970 &&
                                    (int)$parts[1] >= 1 &&
                                    (int)$parts[1] <= 12 &&
                                    (int)$parts[2] >= 1 &&
                                    (int)$parts[2] <= 31
                                ) {

                                    echo htmlspecialchars(
                                        $parts[2] . '-' .
                                        $parts[1] . '-' .
                                        $parts[0]
                                    );

                                }

                            }

                        }

                        ?>

                    </td>

                </tr>


            <?php endforeach; ?>


        <?php else : ?>


            <tr>

                <td colspan="13">
                    No records found
                </td>

            </tr>


        <?php endif; ?>


        </tbody>


        <!-- TOTAL -->

        <tfoot>

            <tr>

                <td colspan="4">
                    Total
                </td>

                <td class="amount">
                    <?php echo number_format($total_pending, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_first, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_second, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_third, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_fourth, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_fifth, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_sixth, 2); ?>
                </td>

                <td class="amount">
                    <?php echo number_format($total_seventh, 2); ?>
                </td>

                <td></td>

            </tr>

        </tfoot>

    </table>

</div>


<script>

window.onload = function () {

    setTimeout(function () {
        window.print();
    }, 500);

};

</script>

</body>
</html>