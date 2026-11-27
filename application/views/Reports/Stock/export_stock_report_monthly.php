<table border="1" width="100%" cellpadding="5" cellspacing="0">

    <tr style="background:#d9d9d9;font-weight:bold;">
        <th colspan="9">STOCK MONTHLY REPORT</th>
    </tr>

    <tr>
        <th>Warehouse</th>
        <th colspan="8"><?= $warehouse_id ?></th>
    </tr>

    <tr>
        <th>From Date</th>
        <th><?= $from_date ?></th>
        <th>To Date</th>
        <th><?= $to_date ?></th>
        <th colspan="5"></th>
    </tr>

    <tr style="background:#f0f0f0;font-weight:bold;">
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

    <?php
    $in_qty = 0;
    $out_qty = 0;
    $in_val = 0;
    $out_val = 0;
    $total_reserve_qty = 0;
$total_available_qty = 0;

    foreach ($records as $row) {
        $in_qty  += $row->in_qty;
        $out_qty += $row->out_qty;
        $in_val  += $row->in_value;
        $out_val += $row->out_value;
        $total_reserve_qty += $row->reserve_qty;
$total_available_qty += $row->available_qty;
    ?>

    <tr>
        <td><?= $row->month_name ?></td>
        <td><?= number_format($row->opening_qty,2) ?></td>
        <td><?= number_format($row->opening_value,2) ?></td>
        <td><?= number_format($row->in_qty,2) ?></td>
        <td><?= number_format($row->in_value,2) ?></td>
        <td><?= number_format($row->out_qty,2) ?></td>
        <td><?= number_format($row->out_value,2) ?></td>
        <td><?php echo $row->closing_qty; ?></td>

<td><?php echo number_format($row->reserve_qty,2); ?></td>

<td><?php echo number_format($row->available_qty,2); ?></td>

<td class="text-right">
    <?php echo number_format($row->closing_value,2); ?>
</td>
    </tr>

    <?php } ?>

    <tr style="font-weight:bold;background:#e6e6e6;">
        <td>Grand Total</td>
        <td></td>
        <td></td>
        <td><?= number_format($in_qty,2) ?></td>
        <td><?= number_format($in_val,2) ?></td>
        <td><?= number_format($out_qty,2) ?></td>
        <td><?= number_format($out_val,2) ?></td>
       <td></td>

<td><?php echo number_format($total_reserve_qty,2); ?></td>

<td><?php echo number_format($total_available_qty,2); ?></td>

<td></td>
    </tr>

</table>