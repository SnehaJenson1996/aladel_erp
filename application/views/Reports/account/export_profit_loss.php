<?php

$filename = 'Profit_Loss_' . date('d-m-Y') . '.xls';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <style>

        body {
            font-family: Arial;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #34495e;
            color: #ffffff;
            border: 1px solid #000000;
            padding: 7px;
        }

        td {
            border: 1px solid #000000;
            padding: 7px;
        }

        .amount {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #eeeeee;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .net-profit {
            font-weight: bold;
        }

    </style>

</head>

<body>

<table>

    <tr>
        <td colspan="4" class="title">
            PROFIT &amp; LOSS
        </td>
    </tr>

    <tr>
        <td colspan="4">
            <strong>From:</strong>
            <?php echo date('d-m-Y', strtotime($from)); ?>

            &nbsp;&nbsp;&nbsp;

            <strong>To:</strong>
            <?php echo date('d-m-Y', strtotime($to)); ?>
        </td>
    </tr>

    <tr>
        <td colspan="4">&nbsp;</td>
    </tr>

</table>


<table>

    <tr>

        <th>Income</th>
        <th>Amount</th>

        <th>Expense</th>
        <th>Amount</th>

    </tr>


    <?php

    $income_count = count($income);
    $expense_count = count($expense);

    $max_rows = max(
        $income_count,
        $expense_count
    );

    ?>


    <?php for ($i = 0; $i < $max_rows; $i++) { ?>

        <tr>

            <!-- Income -->

            <td>

                <?php

                if (isset($income[$i])) {
                    echo htmlspecialchars(
                        $income[$i]->account_name
                    );
                }

                ?>

            </td>

            <td class="amount">

                <?php

                if (isset($income[$i])) {

                    echo number_format(
                        (float)$income[$i]->total,
                        2
                    );

                }

                ?>

            </td>


            <!-- Expense -->

            <td>

                <?php

                if (isset($expense[$i])) {
                    echo htmlspecialchars(
                        $expense[$i]->account_name
                    );
                }

                ?>

            </td>

            <td class="amount">

                <?php

                if (isset($expense[$i])) {

                    echo number_format(
                        abs((float)$expense[$i]->total),
                        2
                    );

                }

                ?>

            </td>

        </tr>

    <?php } ?>


    <!-- TOTAL -->

    <tr class="total">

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


    <!-- NET -->

    <tr>

        <td colspan="3" style="text-align:right;">

            <?php if ($net_profit >= 0) { ?>

                <strong>
                    Net Profit
                </strong>

            <?php } else { ?>

                <strong>
                    Net Loss
                </strong>

            <?php } ?>

        </td>

        <td class="amount">

            <strong>

                <?php

                echo number_format(
                    abs($net_profit),
                    2
                );

                ?>

            </strong>

        </td>

    </tr>

</table>

</body>

</html>