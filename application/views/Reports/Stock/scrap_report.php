<div class="row" style="margin-bottom:15px;">

    <form method="get" action="<?php echo base_url('index.php/Reports/scrap_stock_report'); ?>">

        <div class="col-md-3">
            <label class="control-label">Date From:</label>
            <input type="date" name="from_date" id="from_date"
                   class="form-control"
                   value="<?php echo $from_date; ?>">
        </div>

        <div class="col-md-3">
            <label class="control-label">Date To:</label>
            <input type="date" name="to_date" id="to_date"
                   class="form-control"
                   value="<?php echo $to_date; ?>">
        </div>

        <div class="col-md-6" style="padding-top:25px; white-space:nowrap;">

            <button type="submit" class="btn btn-primary">
                <i class="fa fa-search"></i> Generate
            </button>

            <button type="submit"
                    formaction="<?php echo base_url('index.php/Reports/print_scrap_stock_report'); ?>"
                    formtarget="_blank"
                    class="btn btn-success">
                <i class="fa fa-print"></i> Print
            </button>

            <button type="submit"
                    formaction="<?php echo base_url('index.php/Reports/export_scrap_stock_report'); ?>"
                    class="btn btn-warning">
                <i class="fa fa-file-excel-o"></i> Excel
            </button>

        </div>

    </form>

</div>
<div class="x_panel">
    <div class="x_title">
        <h2>Scrap Stock Report</h2>
        <div class="clearfix"></div>
    </div>

    <div class="x_content">

        <div class="table-responsive">
            <table id="datatable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Date</th>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th class="text-right">Quantity</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total Value</th>
                        <th>Reason / Remark</th>
                        <!-- <th>Transaction ID</th> -->
                    </tr>
                </thead>

                <tbody>

                <?php
                $i = 1;
                $total_qty   = 0;
                $total_value = 0;

                if(!empty($records))
                {
                    foreach($records as $row)
                    {
                        $value = $row->quantity * $row->unit_price;

                        $total_qty   += $row->quantity;
                        $total_value += $value;
                ?>

                    <tr>
                        <td><?= $i++; ?></td>

                        <td><?= date('d-m-Y', strtotime($row->date)); ?></td>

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

                        <td><?= $row->remark; ?></td>

                        <!-- <td><?= $row->transaction_id; ?></td> -->
                    </tr>

                <?php
                    }
                }
                ?>

                </tbody>

                <tfoot>
                    <tr style="font-weight:bold;background:#f5f5f5;">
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

                        <td colspan="2"></td>
                    </tr>
                </tfoot>

            </table>
        </div>

    </div>
</div>

<script>
$(document).ready(function () {

    if ($.fn.DataTable.isDataTable('#datatable')) {
        $('#datatable').DataTable().destroy();
    }

    $('#datatable').DataTable({
        pageLength: 25,
        order: [[1, "desc"]],
        destroy: true
    });

});
</script>