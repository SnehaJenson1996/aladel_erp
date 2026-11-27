<div class="card">
    <div class="card-header">
        Stock Details
    </div>

    <div class="card-body">

        <h4>
            Month :
            <?php echo $month.'/'.$year; ?>
        </h4>

        <div class="mb-3 text-right">

    <a target="_blank"
   href="<?php echo base_url(
'index.php/Reports/print_stock_monthly_details/'
.$warehouse_id.'/'
.$product_id.'/'
.$month.'/'
.$year
.'?branch_id='.$branch_id
); ?>"
    class="btn btn-warning">
        <i class="fa fa-print"></i> Print
    </a>


    <a target="_blank"
   href="<?php echo base_url(
'index.php/Reports/export_stock_monthly_details/'
.$warehouse_id.'/'
.$product_id.'/'
.$month.'/'
.$year
.'?branch_id='.$branch_id
); ?>"
    class="btn btn-success">
        <i class="fa fa-file-excel"></i> Excel
    </a>

</div>

        <table class="table table-bordered">

            <tr>
                <th>Date</th>
                <th>Item</th>
                <th>Stock Type</th>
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
<?php 
echo $r->item_code.' - '.$r->item_name;
?>
</td>

                <td>
<?php

    echo $r->stock_type;


?>
</td>

           <td>

<?php

if($r->stock_type == 'IN' && !empty($r->grn_id))
{
?>

<a href="<?php echo base_url(
'index.php/Purchase/print_grn/'.$r->grn_id
); ?>" target="_blank">

<?= $r->grn_code ?>

</a>

<?php

}
elseif($r->stock_type == 'OUT' && !empty($r->invoice_id))
{

if($r->invoice_type == 'direct')
{
    $url = 'Document_controller/print_direct_invoice/'.$r->invoice_id;
}
else
{
    $url = 'Document_controller/print_invoice/'.$r->invoice_id.'/0';
}

?>

<a href="<?php echo base_url('index.php/'.$url); ?>" target="_blank">

<?= $r->invoice_code ?>

</a>

<?php

}
elseif($r->stock_type == 'RESERVE')
{
    echo 'Reservation';
}
else
{
    echo '-';
}

?>

<td>
<?= $r->in_qty ?>
</td>

<td>
<?= number_format($r->in_value,2) ?>
</td>

<td>
<?= $r->out_qty ?>
</td>

<td>
<?= number_format($r->out_value ?? 0, 2) ?>
</td>

<td>
<?= number_format($r->reserve_qty ?? 0, 2) ?>
</td>
            </tr>

            <?php } ?>

        </table>

    </div>
</div>

<a href="<?php echo base_url(
'index.php/Reports/get_stock_inventory_report?branch_id='
.$branch_id.
'&warehouse_id='
.$warehouse_id.
'&product_id='
.$product_id.
'&from_date='
.$from_date.
'&to_date='
.$to_date
); ?>"
class="btn btn-secondary">

← Back

</a>