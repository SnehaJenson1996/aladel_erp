
<?php
$warehouse_id = isset($warehouse_id) ? $warehouse_id : '';
$item_id      = isset($item_id) ? $item_id : '';
?>

<style>
    .stock-filter-card .form-label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .stock-filter-card .select2-container {
        width: 100% !important;
    }

    .stock-filter-card .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #ced4da !important;
        border-radius: 4px !important;
        padding: 5px 10px !important;
    }

    .stock-filter-card .select2-container--default
    .select2-selection--single
    .select2-selection__rendered {
        line-height: 26px !important;
        padding-left: 0 !important;
    }

    .stock-filter-card .select2-container--default
    .select2-selection--single
    .select2-selection__arrow {
        height: 36px !important;
    }

    .stock-filter-card .filter-btn {
        height: 38px;
    }

    .stock-table th,
    .stock-table td {
        vertical-align: middle !important;
    }

    .stock-table th {
        white-space: nowrap;
    }
</style>


<div class="card shadow-sm mb-4 stock-filter-card">

    <div class="card-body">

        <!-- ================= FILTER ================= -->

        <form id="stock_filter_form"
              method="post"
              action="<?php echo base_url('index.php/Reports/get_item_wise_stock'); ?>"
              autocomplete="off">

            <div class="row g-3 align-items-end">

                <!-- Warehouse -->
                <div class="col-12 col-md-5 col-lg-4">

                    <label for="warehouse_id" class="form-label">
                        Warehouse <span class="text-danger">*</span>
                    </label>

                    <select name="warehouse_id"
                            id="warehouse_id"
                            class="form-control select2"
                            required
                            style="width:100%;">

                        <option value="">Select Warehouse</option>

                        <?php foreach ($store_records as $g) { ?>

                            <option value="<?php echo $g->warehouse_id; ?>"
                                <?php echo ($warehouse_id == $g->warehouse_id) ? 'selected' : ''; ?>>

                                <?php echo htmlspecialchars($g->warehouse_name); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Product -->
                <div class="col-12 col-md-5 col-lg-5">

                    <label for="product_id" class="form-label">
                        Product
                    </label>

                    <select name="product_id"
                            id="product_id"
                            class="form-control select2"
                            style="width:100%;">

                        <option value="">All Products</option>

                        <?php foreach ($products as $s) { ?>

                            <option value="<?php echo $s->item_id; ?>"
                                <?php echo ($item_id == $s->item_id) ? 'selected' : ''; ?>>

                                <?php echo htmlspecialchars($s->item_name); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Go Button -->
                <div class="col-12 col-md-2 col-lg-3">

                    <button type="submit"
                            id="view"
                            name="go"
                            class="btn btn-warning w-100 filter-btn">

                        <i class="fa fa-filter"></i>
                        Go

                    </button>

                </div>

            </div>

        </form>


        <hr class="my-4">


        <!-- ================= PRINT / EXPORT ================= -->

        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">

            <!-- Print -->
            <form target="_blank"
                  action="<?php echo base_url('index.php/Reports/print_item_wise_stock'); ?>"
                  method="post"
                  name="ques1_print"
                  class="m-0">

                <input type="hidden"
                       name="warehouse_id"
                       value="<?php echo htmlspecialchars($warehouse_id); ?>">

                <input type="hidden"
                       name="product_id"
                       value="<?php echo htmlspecialchars($item_id); ?>">


                <span class="d-inline-block"
                    <?php if (empty($records)) { ?>
                        data-toggle="tooltip"
                        title="No records found to print"
                    <?php } ?>>

                    <button type="submit"
                            class="btn btn-outline-dark btn-sm"
                        <?php if (empty($records)) { ?>
                            disabled
                            style="pointer-events:none;"
                        <?php } ?>>

                        <i class="fa fa-print"></i>
                        Print

                    </button>

                </span>

            </form>


            <!-- Export -->
            <form action="<?php echo base_url('index.php/Reports/export_item_wise_stock'); ?>"
                  method="post"
                  name="ques1_export"
                  class="m-0">

                <input type="hidden"
                       name="warehouse_id"
                       value="<?php echo htmlspecialchars($warehouse_id); ?>">

                <input type="hidden"
                       name="product_id"
                       value="<?php echo htmlspecialchars($item_id); ?>">


                <span class="d-inline-block"
                    <?php if (empty($records)) { ?>
                        data-toggle="tooltip"
                        title="No records found to export"
                    <?php } ?>>

                    <button type="submit"
                            class="btn btn-success btn-sm"
                        <?php if (empty($records)) { ?>
                            disabled
                            style="pointer-events:none;"
                        <?php } ?>>

                        <i class="fa fa-file-excel-o"></i>
                        Export to Excel

                    </button>

                </span>

            </form>

        </div>


        <!-- ================= STOCK TABLE ================= -->

        <div class="table-responsive border rounded">

            <table id="datatable"
                   class="table table-striped table-hover align-middle mb-0 stock-table"
                   data-toggle="data-table">

                <thead class="table-light">

                    <tr>

                        <th width="5%">Sr. No</th>

                        <th width="12%">Stock Date</th>

                        <th width="25%">Item Code & Name</th>

                        <th width="8%">Type</th>

                        <th width="10%">Qty</th>

                        <th width="10%">Unit Price</th>

                        <th width="12%">Total Value</th>

                        <th width="18%">Customer/Supplier</th>

                        <th width="18%">Storage Location</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (!empty($records)) { ?>

                        <?php

                        $i  = 1;
                        $st = 0;

                        foreach ($records as $row) {

                            /* ================= RUNNING STOCK ================= */

                            if ($row->stock_type == "IN") {

                                $st += $row->quantity;

                            } else {

                                $st -= $row->quantity;

                            }

                            ?>

                            <tr>

                                <!-- Sr No -->
                                <td>
                                    <?php echo $i++; ?>
                                </td>


                                <!-- Stock Date -->
                                <td>
                                    <?php
                                    echo !empty($row->stock_date)
                                        ? date('d-M-Y', strtotime($row->stock_date))
                                        : '-';
                                    ?>
                                </td>


                                <!-- Item -->
                                <td>

                                    <strong>
                                        <?php echo htmlspecialchars($row->product_code); ?>
                                    </strong>

                                    <br>

                                    <span class="text-muted small">
                                        <?php echo htmlspecialchars($row->product_name); ?>
                                    </span>

                                </td>


                                <!-- Type -->
     <td style="text-align:center;">
    <?php if ($row->stock_type == 'IN') { ?>

        <span style="
            display:inline-block;
            min-width:45px;
            padding:3px 7px;
            background:#28a745;
            color:#fff;
            border-radius:3px;
            font-size:11px;
            font-weight:bold;">
            IN
        </span>

    <?php } else { ?>

        <span style="
            display:inline-block;
            min-width:45px;
            padding:3px 7px;
            background:#dc3545;
            color:#fff;
            border-radius:3px;
            font-size:11px;
            font-weight:bold;">
            OUT
        </span>

    <?php } ?>
</td>

                                <!-- Quantity -->
                                <td>
                                    <strong>
                                        <?php echo number_format((float)$row->quantity, 2); ?>
                                    </strong>
                                </td>


                                <!-- Unit Price -->
                                <td>
                                    <?php echo number_format((float)$row->price, 2); ?>
                                </td>


                                <!-- Total Value -->
                                <td>
                                    <?php
                                    echo number_format(
                                        (float)$row->quantity * (float)$row->price,
                                        2
                                    );
                                    ?>
                                </td>


                                <!-- Customer -->
     <td>
    <?php if ($row->stock_type == 'IN') { ?>

        <?php if (!empty($row->supplier_name)) { ?>
            <strong>
                <?php echo htmlspecialchars($row->supplier_code); ?>
            </strong>
            <br>
            <span class="text-muted small">
                <?php echo htmlspecialchars($row->supplier_name); ?>
            </span>
        <?php } else { ?>
            <span class="text-muted">-</span>
        <?php } ?>

    <?php } else { ?>

        <?php if (!empty($row->cust_name)) { ?>
            <strong>
                <?php echo htmlspecialchars($row->cust_code); ?>
            </strong>
            <br>
            <span class="text-muted small">
                <?php echo htmlspecialchars($row->cust_name); ?>
            </span>
        <?php } else { ?>
            <span class="text-muted">-</span>
        <?php } ?>

    <?php } ?>
</td>

                                <!-- Storage Location -->
                                <td>

                                    <?php if (!empty($row->storage_location)) { ?>

                                        <?php echo htmlspecialchars($row->storage_location); ?>

                                    <?php } else { ?>

                                        <span class="text-muted fst-italic">
                                            Not assigned
                                        </span>

                                    <?php } ?>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } ?>

                </tbody>


                <!-- ================= TOTAL ================= -->

                <?php if (!empty($records)) { ?>

        <tfoot>
    <tr style="font-weight:bold; border-top:2px solid #ddd;">

        <td colspan="9" style="text-align:right; padding:10px;">
            Total Stock Available:
            <span style="color:#337ab7; margin-left:10px;">
                <?php echo number_format((float)$st, 2); ?>
            </span>
        </td>

    </tr>
</tfoot>
                <?php } ?>

            </table>

        </div>

    </div>

</div>


<!-- ================= SELECT2 ================= -->

<script>
$(document).ready(function () {

    $('#warehouse_id').select2({
        placeholder: 'Search Warehouse',
        allowClear: true,
        width: '100%'
    });

    $('#product_id').select2({
        placeholder: 'Search Product',
        allowClear: true,
        width: '100%'
    });


    /* ================= TOOLTIPS ================= */

    if ($.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip();
    }

});
</script>
