<div class="card-body">

<form method="get" action="<?php echo base_url('index.php/Reports/get_stock_inventory_report'); ?>">
<div class="form-group row">

    <!-- Branch -->
    <label class="col-sm-1 col-form-label">Branch</label>
    <div class="col-sm-3">

        <select name="branch_id" class="form-control select2">
            <option value="">All Branch</option>

            <?php foreach($branch_list as $b){ ?>

            <option value="<?php echo $b->branch_id; ?>"
            <?php if($branch_id==$b->branch_id) echo 'selected'; ?>>

                <?php echo $b->branch_name; ?>

            </option>

            <?php } ?>

        </select>

    </div>


    <!-- Warehouse -->
    <label class="col-sm-1 col-form-label">Warehouse</label>
    <div class="col-sm-3">

        <select name="warehouse_id" class="form-control select2" required>

            <option value="">Select</option>

            <?php foreach($store_records as $w){ ?>

            <option value="<?php echo $w->warehouse_id; ?>"
            <?php if($warehouse_id==$w->warehouse_id) echo 'selected'; ?>>

                <?php echo $w->warehouse_name; ?>

            </option>

            <?php } ?>

        </select>

    </div>


    <!-- Item -->
    <label class="col-sm-1 col-form-label">Item</label>
    <div class="col-sm-3">

        <select name="product_id" class="form-control select2">

            <option value=""></option>

            <?php foreach($products as $p){ ?>

            <option value="<?php echo $p->item_id; ?>"
            <?php if($product_id==$p->item_id) echo 'selected'; ?>>

                <?php echo $p->item_code.' - '.$p->item_name; ?>

            </option>

            <?php } ?>

        </select>

    </div>

</div>
<div class="form-group row">

    <label class="col-sm-2 col-form-label">From Date</label>
    <div class="col-sm-2">
        <input type="date" name="from_date" class="form-control" required
        value="<?php echo $from_date; ?>">
    </div>

    <label class="col-sm-2 col-form-label">To Date</label>
    <div class="col-sm-2">
        <input type="date" name="to_date" class="form-control" required
        value="<?php echo $to_date; ?>">
    </div>

    <div class="col-sm-3">
        <button type="submit" class="btn btn-primary">Go</button>

        <button formaction="<?php echo base_url('index.php/Reports/print_stock_monthly_summary'); ?>"
                formtarget="_blank"
                class="btn btn-warning">
            Print
        </button>

        <button formaction="<?php echo base_url('index.php/Reports/export_stock_report_monthly'); ?>"
                class="btn btn-success">
            Excel
        </button>
    </div>

</div>

</form>

<hr>

<?php if(!empty($records)) { ?>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead style="background:#f2f2f2;">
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
?>

<?php foreach($records as $r) { ?>

<tr>
 <td>
<a href="<?php echo base_url(
'index.php/Reports/get_stock_monthly_details/'
.$warehouse_id.'/'
.(!empty($product_id) ? $product_id : 0).'/'
.$r->month.'/'
.$r->year
.'?from_date='.$from_date
.'&to_date='.$to_date
.'&branch_id='.$branch_id
); ?>">

<?php echo $r->month_name.' '.$r->year; ?>

</a>
</td>
    <td><?php echo $r->opening_qty; ?></td>
    <td><?php echo number_format($r->opening_value,2); ?></td>

    <td><?php echo $r->in_qty; ?></td>
    <td><?php echo number_format($r->in_value,2); ?></td>

    <td><?php echo $r->out_qty; ?></td>
    <td><?php echo number_format($r->out_value,2); ?></td>

   <td><?php echo number_format($r->closing_qty,2); ?></td>

<td><?php echo number_format($r->reserve_qty,2); ?></td>

<td><?php echo number_format($r->available_qty,2); ?></td>

<td><?php echo number_format($r->closing_value,2); ?></td>
</tr>

<?php
$total_in_qty += $r->in_qty;
$total_in_val += $r->in_value;
$total_out_qty += $r->out_qty;
$total_out_val += $r->out_value;
$total_reserve_qty += $r->reserve_qty;
?>

<?php } ?>

<tr style="font-weight:bold;background:#e9ecef;">
    <td>Grand Total</td>
    <td></td>
    <td></td>

    <td><?php echo $total_in_qty; ?></td>
    <td><?php echo number_format($total_in_val,2); ?></td>

    <td><?php echo $total_out_qty; ?></td>
    <td><?php echo number_format($total_out_val,2); ?></td>

    <td></td>

    <td><?php echo number_format($total_reserve_qty,2); ?></td>

    <td></td>
    <td></td>
</tr>

</tbody>
</table>

</div>

<?php } else { ?>

    <div class="alert alert-info">
        No data found for selected filters
    </div>

<?php } ?>

</div>

<script>
$(document).ready(function(){

    $('.select2').select2({
        width: '100%',
        placeholder: 'All',
        allowClear: true
    });

});
</script>
