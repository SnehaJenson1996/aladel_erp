<!DOCTYPE html>
<html>
<head>

<title>Stock Details</title>

<style>

body{
    font-family: Arial;
    font-size:12px;
}

h3{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

table, th, td{
    border:1px solid #000;
}

th{
    background:#eee;
}

th,td{
    padding:6px;
    text-align:center;
}

.text-right{
    text-align:right;
}

@media print{
    .no-print{
        display:none;
    }
}

</style>

</head>

<body onload="window.print()">

<h3>Stock Details</h3>

<div>
Month : <?php echo $month.'/'.$year; ?>
</div>

<br>

<table>

<tr>
    <th>Date</th>
    <th>Item</th>
    <th>Type</th>
    <th>Reference</th>
    <th>IN Qty</th>
    <th>IN Value</th>
    <th>OUT Qty</th>
    <th>OUT Value</th>
    <th>Reserve Qty</th>
</tr>

<?php foreach($records as $r){ ?>

<tr>

    <td><?php echo $r->stock_date; ?></td>

    <td>
        <?php echo $r->item_code.' - '.$r->item_name; ?>
    </td>

    <td>
        <?php echo $r->stock_type; ?>
    </td>

    <td>

    <?php

    if($r->stock_type == 'IN')
    {
        echo $r->grn_code;
    }
    elseif($r->stock_type == 'OUT')
    {
        echo $r->invoice_code;
    }
    elseif($r->stock_type == 'RESERVE')
    {
        echo 'Reservation';
        // or echo $r->allocation; if you include allocation in the query
    }
    else
    {
        echo '-';
    }

    ?>

    </td>

    <td><?php echo $r->in_qty; ?></td>

    <td><?php echo number_format($r->in_value,2); ?></td>

    <td><?php echo $r->out_qty; ?></td>

    <td><?php echo number_format($r->out_value ?? 0,2); ?></td>

    <td><?php echo number_format($r->reserve_qty ?? 0,2); ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>