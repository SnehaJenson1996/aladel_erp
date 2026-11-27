<?php

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Aging_Report_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

?>

<table border="1" cellpadding="5" cellspacing="0" width="100%">

    <!-- TITLE -->
    <tr>
        <th colspan="13"
            style="font-size:18px; font-weight:bold; text-align:center;">
            AGING REPORT
        </th>
    </tr>


    <!-- FILTER DATES -->
    <tr>

        <td colspan="2">
            <strong>From Date</strong>
        </td>

        <td colspan="3">
            <?php echo !empty($from_date) ? htmlspecialchars($from_date) : ''; ?>
        </td>

        <td colspan="2">
            <strong>To Date</strong>
        </td>

        <td colspan="3">
            <?php echo !empty($to_date) ? htmlspecialchars($to_date) : ''; ?>
        </td>

        <td colspan="3"></td>

    </tr>


    <!-- HEADER -->
    <tr style="background:#d9d9d9; font-weight:bold;">

        <th>Sr.No</th>

        <th>Customer</th>

        <th>Txn Date</th>

        <th>Voucher Code</th>

        <th>Pending Amount</th>

        <th>&lt; 30 days</th>

        <th>30 to 60 days</th>

        <th>60 to 90 days</th>

        <th>90 to 120 days</th>

        <th>120 to 180 days</th>

        <th>180 to 360 days</th>

        <th>&gt; 360 days</th>

        <th>Due On</th>

    </tr>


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

        /*
         * Amount values
         */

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


        /*
         * Totals
         */

        $total_pending += $pending;

        $total_first += $first;

        $total_second += $second;

        $total_third += $third;

        $total_fourth += $fourth;

        $total_fifth += $fifth;

        $total_sixth += $sixth;

        $total_seventh += $seventh;


        /*
         * Customer
         */

        $customer = isset($row->cust_name)
            ? $row->cust_name
            : '';


        /*
         * Invoice date
         */

        $invoice_date = isset($row->invoice_date)
            ? trim((string)$row->invoice_date)
            : '';

        $display_invoice_date = '';

        if (
            $invoice_date != '' &&
            $invoice_date != '0000-00-00' &&
            $invoice_date != '1970-01-01'
        ) {

            /*
             * YYYY-MM-DD
             */

            if (
                preg_match(
                    '/^\d{4}-\d{2}-\d{2}$/',
                    $invoice_date
                )
            ) {

                $parts = explode('-', $invoice_date);

                $display_invoice_date =
                    $parts[2] . '-' .
                    $parts[1] . '-' .
                    $parts[0];

            } else {

                $display_invoice_date = $invoice_date;

            }

        }


        /*
         * Voucher code
         */

        $inv_code = isset($row->inv_code)
            ? $row->inv_code
            : '';


        /*
         * Due On
         *
         * IMPORTANT:
         * No strtotime() here.
         */

        $due_on = isset($row->due_on)
            ? trim((string)$row->due_on)
            : '';

        $display_due_on = '';

        if (
            $due_on != '' &&
            $due_on != '0' &&
            $due_on != '0000-00-00' &&
            $due_on != '1970-01-01' &&
            $due_on != '01-01-1970'
        ) {

            if (
                preg_match(
                    '/^\d{4}-\d{2}-\d{2}$/',
                    $due_on
                )
            ) {

                $parts = explode('-', $due_on);

                /*
                 * Don't display invalid year.
                 */

                if ((int)$parts[0] > 1970) {

                    $display_due_on =
                        $parts[2] . '-' .
                        $parts[1] . '-' .
                        $parts[0];

                }

            } else {

                $display_due_on = $due_on;

            }

        }

        ?>


        <!-- DATA ROW -->

        <tr>

            <!-- SR NO -->

            <td>
                <?php echo $i++; ?>
            </td>


            <!-- CUSTOMER -->

            <td>
                <?php echo htmlspecialchars($customer); ?>
            </td>


            <!-- TRANSACTION DATE -->

            <td>
                <?php echo htmlspecialchars($display_invoice_date); ?>
            </td>


            <!-- VOUCHER CODE -->

            <td>
                <?php echo htmlspecialchars($inv_code); ?>
            </td>


            <!-- PENDING -->

            <td style="text-align:right;">
                <?php echo number_format($pending, 2); ?>
            </td>


            <!-- < 30 -->

            <td style="text-align:right;">
                <?php echo number_format($first, 2); ?>
            </td>


            <!-- 30 - 60 -->

            <td style="text-align:right;">
                <?php echo number_format($second, 2); ?>
            </td>


            <!-- 60 - 90 -->

            <td style="text-align:right;">
                <?php echo number_format($third, 2); ?>
            </td>


            <!-- 90 - 120 -->

            <td style="text-align:right;">
                <?php echo number_format($fourth, 2); ?>
            </td>


            <!-- 120 - 180 -->

            <td style="text-align:right;">
                <?php echo number_format($fifth, 2); ?>
            </td>


            <!-- 180 - 360 -->

            <td style="text-align:right;">
                <?php echo number_format($sixth, 2); ?>
            </td>


            <!-- > 360 -->

            <td style="text-align:right;">
                <?php echo number_format($seventh, 2); ?>
            </td>


            <!-- DUE ON -->

            <td>
                <?php echo htmlspecialchars($display_due_on); ?>
            </td>

        </tr>


    <?php endforeach; ?>


    <!-- TOTAL ROW -->

    <tr style="font-weight:bold; background:#eeeeee;">

        <td colspan="4">
            Total
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_pending, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_first, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_second, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_third, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_fourth, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_fifth, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_sixth, 2); ?>
        </td>

        <td style="text-align:right;">
            <?php echo number_format($total_seventh, 2); ?>
        </td>

        <td></td>

    </tr>


<?php else : ?>


    <!-- NO RECORDS -->

    <tr>

        <td colspan="13"
            style="text-align:center;">

            No records found

        </td>

    </tr>


<?php endif; ?>


</table>