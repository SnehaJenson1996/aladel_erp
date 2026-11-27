<!DOCTYPE html>
<html>
<head>
    <title>Stock Monthly Summary</title>

    <style>
        body {
            font-family: Arial;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: center;
        }

        th {
            background: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        @media print {
            .no-print {
                display: none;
            }
            
        }
         .page-header {
            width: 100%;
            background: #fff;
            z-index: 999;
        }
        .header-img {
    margin-top: 0;
}
        
  @page {
            margin: 0mm 12mm 20mm 12mm; /* top right bottom left */
        }
    </style>
</head>

<body onload="window.print()">
   <header class="page-header">
    <div style="width:100%; display:flex; justify-content:flex-start; align-items:center;">
        <img src="<?= $headerPath ?>" style="max-height:100px;">
    </div>
</header>

<div class="header">
    <h3>Stock Monthly Summary Report</h3>
    <p>
        From: <?php echo $from_date; ?> |
        To: <?php echo $to_date; ?>
    </p>
</div>

<table>
    <thead>
        <tr>
            <th>Month</th>
            <th>Opening Qty</th>
            <th>Opening Value</th>
            <th>In Qty</th>
            <th>In Value</th>
            <th>Out Qty</th>
            <th>Out Value</th>
           <th>Closing Qty</th>
<th>Reserved Qty</th>
<th>Available Qty</th>
<th>Closing Value</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $total_in_qty = 0;
        $total_in_val = 0;
        $total_out_qty = 0;
        $total_out_val = 0;
        $total_reserve_qty = 0;
$total_available_qty = 0;
        ?>

        <?php foreach($records as $r) { ?>

        <tr>
            <td><?php echo $r->month_name; ?></td>

            <td><?php echo $r->opening_qty; ?></td>
            <td class="text-right"><?php echo number_format($r->opening_value,2); ?></td>

            <td><?php echo $r->in_qty; ?></td>
            <td class="text-right"><?php echo number_format($r->in_value,2); ?></td>

            <td><?php echo $r->out_qty; ?></td>
            <td class="text-right"><?php echo number_format($r->out_value,2); ?></td>

           <td><?php echo $r->closing_qty; ?></td>

<td><?php echo number_format($r->reserve_qty,2); ?></td>

<td><?php echo number_format($r->available_qty,2); ?></td>

<td class="text-right">
    <?php echo number_format($r->closing_value,2); ?>
</td>
        </tr>

        <?php
            $total_in_qty += $r->in_qty;
            $total_in_val += $r->in_value;
            $total_out_qty += $r->out_qty;
            $total_out_val += $r->out_value;
            $total_reserve_qty += $r->reserve_qty;
$total_available_qty += $r->available_qty;
        ?>

        <?php } ?>

        <tr style="font-weight:bold;">
            <td>Grand Total</td>
            <td></td>
            <td></td>

            <td><?php echo $total_in_qty; ?></td>
            <td class="text-right"><?php echo number_format($total_in_val,2); ?></td>

            <td><?php echo $total_out_qty; ?></td>
            <td class="text-right"><?php echo number_format($total_out_val,2); ?></td>

           <td></td>

<td><?php echo number_format($total_reserve_qty,2); ?></td>

<td><?php echo number_format($total_available_qty,2); ?></td>

<td></td>
        </tr>

    </tbody>
</table>

</body>
</html>