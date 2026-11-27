<?php

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Stock_Details.xls");

?>

<table border="1">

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

    <td><?= $r->stock_date ?></td>

    <td>
        <?= $r->item_code.' - '.$r->item_name ?>
    </td>

    <td>
        <?= $r->stock_type ?>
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
        // or echo $r->allocation;
    }
    else
    {
        echo '-';
    }

    ?>

    </td>

    <td><?= $r->in_qty ?></td>

    <td><?= number_format($r->in_value,2) ?></td>

    <td><?= $r->out_qty ?></td>

    <td><?= number_format($r->out_value ?? 0,2) ?></td>

    <td><?= number_format($r->reserve_qty ?? 0,2) ?></td>

</tr>

<?php } ?>

</table>