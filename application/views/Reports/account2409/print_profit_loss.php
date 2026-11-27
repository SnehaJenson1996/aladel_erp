<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>Profit & Loss</title>

    <style>

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #000;
        }

        .report-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .report-header h2 {
            margin: 0 0 8px 0;
            font-size: 20px;
        }

        .report-header p {
            margin: 3px 0;
        }

        .date-range {
            margin-bottom: 15px;
            text-align: center;
        }

        .report-container {
            width: 100%;
        }

        .report-row {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .report-column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #34495e;
            color: #fff;
            border: 1px solid #000;
            padding: 7px;
            text-align: left;
        }

        td {
            border: 1px solid #000;
            padding: 7px;
        }

        .amount {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            background: #eeeeee;
        }

        .net-result {
            margin-top: 20px;
            width: 100%;
        }

        .net-profit {
            color: green;
            font-weight: bold;
            font-size: 16px;
        }

        .net-loss {
            color: red;
            font-weight: bold;
            font-size: 16px;
        }

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        @media print {

            body {
                margin: 0;
            }

        }

    </style>

</head>

<body>

<div class="report-header">

    <h2>PROFIT & LOSS</h2>

    <p>
        <strong>From:</strong>
        <?php echo date('d-m-Y', strtotime($from)); ?>

        &nbsp;&nbsp;&nbsp;

        <strong>To:</strong>
        <?php echo date('d-m-Y', strtotime($to)); ?>
    </p>

</div>


<div class="report-container">

    <div class="report-row">


        <!-- INCOME -->

        <div class="report-column">

            <table>

                <thead>

                    <tr>
                        <th>Income</th>
                        <th width="150">Amount</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (!empty($income)) { ?>

                    <?php foreach ($income as $i) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($i->account_name); ?>
                            </td>

                            <td class="amount">
                                <?php
                                echo number_format(
                                    (float)$i->total,
                                    2
                                );
                                ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="2" style="text-align:center;">
                            No Income
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

                <tfoot>

                    <tr class="total-row">

                        <td>
                            Total Income
                        </td>

                        <td class="amount">
                            <?php
                            echo number_format(
                                $total_income,
                                2
                            );
                            ?>
                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>


        <!-- EXPENSE -->

        <div class="report-column">

            <table>

                <thead>

                    <tr>
                        <th>Expense</th>
                        <th width="150">Amount</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (!empty($expense)) { ?>

                    <?php foreach ($expense as $e) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($e->account_name); ?>
                            </td>

                            <td class="amount">
                                <?php
                                echo number_format(
                                    abs((float)$e->total),
                                    2
                                );
                                ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="2" style="text-align:center;">
                            No Expense
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

                <tfoot>

                    <tr class="total-row">

                        <td>
                            Total Expense
                        </td>

                        <td class="amount">
                            <?php
                            echo number_format(
                                $total_expense,
                                2
                            );
                            ?>
                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>


    <!-- NET PROFIT / LOSS -->

    <table class="net-result">

        <tr>

            <td style="text-align:right;">

                <?php if ($net_profit >= 0) { ?>

                    <span class="net-profit">

                        Net Profit :
                        <?php
                        echo number_format(
                            $net_profit,
                            2
                        );
                        ?>

                    </span>

                <?php } else { ?>

                    <span class="net-loss">

                        Net Loss :
                        <?php
                        echo number_format(
                            abs($net_profit),
                            2
                        );
                        ?>

                    </span>

                <?php } ?>

            </td>

        </tr>

    </table>

</div>


<script>

window.onload = function()
{
    window.print();
};

</script>

</body>
</html>