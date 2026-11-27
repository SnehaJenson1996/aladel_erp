<!DOCTYPE html>
<html>
<head>
    <title>Scrap Stock Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }

        .date {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total {
            font-weight: bold;
        }

        @media print {
            .no-print {
                display:none;
            }
        }
    </style>

</head>

<body onload="window.print()">

    <h3>Scrap Stock Report</h3>

    <div class="date">
        From : <?= date('d-m-Y',strtotime($from_date)); ?>
        &nbsp;&nbsp;
        To : <?= date('d-m-Y',strtotime($to_date)); ?>
    </div>


    <table>

        <thead>
            <tr>
                <th width="5%">#</th>
                <th>Date</th>
                <th>Product Code</th>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total Value</th>
                <th>Reason</th>
            </tr>
        </thead>


        <tbody>

        <?php
        $i=1;
        $total_qty=0;
        $total_value=0;

        foreach($records as $row)
        {
            $value = $row->quantity * $row->unit_price;

            $total_qty += $row->quantity;
            $total_value += $value;
        ?>

            <tr>
                <td><?= $i++; ?></td>

                <td>
                    <?= date('d-m-Y',strtotime($row->date)); ?>
                </td>

                <td><?= $row->item_code; ?></td>

                <td><?= $row->item_name; ?></td>

                <td class="text-right">
                    <?= number_format($row->quantity,2); ?>
                </td>

                <td class="text-right">
                    <?= number_format($row->unit_price,2); ?>
                </td>

                <td class="text-right">
                    <?= number_format($value,2); ?>
                </td>

                <td>
                    <?= $row->remark; ?>
                </td>

            </tr>

        <?php } ?>

        </tbody>


        <tfoot>
            <tr class="total">
                <td colspan="4" class="text-right">
                    Total
                </td>

                <td class="text-right">
                    <?= number_format($total_qty,2); ?>
                </td>

                <td></td>

                <td class="text-right">
                    <?= number_format($total_value,2); ?>
                </td>

                <td></td>

            </tr>
        </tfoot>

    </table>


</body>
</html>