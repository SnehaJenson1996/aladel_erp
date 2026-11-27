<?php

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Scrap_Stock_Report.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>

<table border="1">

<tr>
    <th colspan="8">Scrap Stock Report</th>
</tr>

<tr>
    <th>Sl No</th>
    <th>Date</th>
    <th>Product Code</th>
    <th>Product Name</th>
    <th>Quantity</th>
    <th>Unit Price</th>
    <th>Total Value</th>
    <th>Reason</th>
</tr>

<?php
$i = 1;
$total_qty = 0;
$total_value = 0;

foreach($records as $row)
{
    $value = $row->quantity * $row->unit_price;

    $total_qty += $row->quantity;
    $total_value += $value;
?>

<tr>
    <td><?= $i++; ?></td>
    <td><?= date('d-m-Y', strtotime($row->date)); ?></td>
    <td><?= $row->item_code; ?></td>
    <td><?= $row->item_name; ?></td>
    <td><?= number_format($row->quantity,2); ?></td>
    <td><?= number_format($row->unit_price,2); ?></td>
    <td><?= number_format($value,2); ?></td>
    <td><?= $row->remark; ?></td>
</tr>

<?php
}
?>

<tr>
    <th colspan="4">Total</th>
    <th><?= number_format($total_qty,2); ?></th>
    <th></th>
    <th><?= number_format($total_value,2); ?></th>
    <th></th>
</tr>

</table>