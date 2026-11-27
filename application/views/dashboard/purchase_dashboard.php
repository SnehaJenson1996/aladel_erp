<div class="right_col" role="main">

<div class="container-fluid">

    <!-- <div class="row mb-4">
        <div class="col-md-12">
            <h3>Purchase & Inventory Dashboard</h3>
            <p class="text-muted">
                Purchase and inventory overview
            </p>
        </div>
    </div> -->

  <!-- top tiles -->
  <div class="row tile_count">
    <div class="col-md-4 col-sm-4 tile_stats_count">
      <span class="count_top"><i class="fa fa-file-text-o"></i> Total Supplier Quotes</span>
      <div class="count">
        <a href="<?= base_url('index.php/Purchase/purchase_quotation_list') ?>" target="_blank"><?= isset($kpis['quote_count']) ? number_format($kpis['quote_count']) : 0 ?></a>
      </div>
      <span class="count_bottom">AED <?= isset($kpis['quote_total']) ? number_format((float)$kpis['quote_total'],2) : '0.00' ?></span>
    </div>

    <div class="col-md-4 col-sm-4 tile_stats_count">
      <span class="count_top"><i class="fa fa-shopping-cart"></i> Total Purchase Orders</span>
      <div class="count">
        <a href="<?= base_url('index.php/Purchase/purchase_order_list') ?>" target="_blank"><?= isset($kpis['po_count']) ? number_format($kpis['po_count']) : 0 ?></a>
      </div>
      <span class="count_bottom">AED <?= isset($kpis['po_total']) ? number_format((float)$kpis['po_total'],2) : '0.00' ?></span>
    </div>

    <div class="col-md-4 col-sm-4 tile_stats_count">
      <span class="count_top"><i class="fa fa-truck"></i> Total GRN</span>
      <div class="count">
        <a href="<?= base_url('index.php/Purchase/purchase_grn_list') ?>" target="_blank"><?= isset($kpis['grn_count']) ? number_format($kpis['grn_count']) : 0 ?></a>
      </div>
      <span class="count_bottom">AED <?= isset($kpis['grn_total']) ? number_format((float)$kpis['grn_total'],2) : '0.00' ?></span>
    </div>
  </div>

    <!-- =========================================================
    KPIs
    ========================================================== -->

    <div class="row">

        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Purchase Today</small>
                    <h3>
                        <?= number_format($kpis['purchase_today'], 2) ?>
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Monthly Purchase</small>
                    <h3>
                        <?= number_format($kpis['monthly_purchase'], 2) ?>
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Pending Purchase Orders</small>
                    <h3>
                        <?= $kpis['pending_po'] ?>
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Average Purchase Cost</small>
                    <h3>
                        <?= number_format($kpis['average_purchase_cost'], 2) ?>
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Total Stock Value</small>
                    <h3>
                        <?= number_format($kpis['total_stock_value'], 2) ?>
                    </h3>
                </div>
            </div>
        </div>


        <!-- <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Minimum Stock</small>
                    <h3>
                        <?= $kpis['minimum_stock'] ?>
                    </h3>
                </div>
            </div>
        </div> -->


        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small>Out of Stock</small>
                    <h3>
                        <?= $kpis['out_of_stock'] ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>


    <!-- =========================================================
    PURCHASE PROCESS OVERVIEW
    ========================================================== -->

    <div class="card mt-3 mb-4">

        <div class="card-header">
            <strong>Purchase Process Overview - Current Month</strong>
        </div>

        <div class="card-body">

            <div class="row text-center align-items-center justify-content-center">

                <div class="col text-center">
                    <h3><?= $purchase_process['purchase_requests'] ?></h3>
                    <p>Purchase Requests</p>
                </div>

                <div class="col-auto px-2">
                    <h3 class="mb-0">→</h3>
                </div>

                <div class="col text-center">
                    <h3><?= $purchase_process['rfqs'] ?></h3>
                    <p>RFQs</p>
                </div>

                <div class="col-auto px-2">
                    <h3 class="mb-0">→</h3>
                </div>

                <div class="col text-center">
                    <h3><?= $purchase_process['supplier_quotes'] ?></h3>
                    <p>Supplier Quotes</p>
                </div>

                <div class="col-auto px-2">
                    <h3 class="mb-0">→</h3>
                </div>

                <div class="col text-center">
                    <h3><?= $purchase_process['purchase_orders'] ?></h3>
                    <p>Purchase Orders</p>
                </div>

                <div class="col-auto px-2">
                    <h3 class="mb-0">→</h3>
                </div>

                <div class="col text-center">
                    <h3><?= $purchase_process['grns'] ?></h3>
                    <p>Purchase GRNs</p>
                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
    CHARTS
    ========================================================== -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Daily Purchase
                </div>

                <div class="card-body">

                    <canvas id="dailyPurchaseChart"></canvas>

                </div>

            </div>

        </div>


        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Monthly Purchase
                </div>

                <div class="card-body">

                    <canvas id="monthlyPurchaseChart"></canvas>

                </div>

            </div>

        </div>


        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Supplier-wise Purchase
                </div>

                <div class="card-body">

                    <canvas id="supplierPurchaseChart"></canvas>

                </div>

            </div>

        </div>


        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Product-wise Purchase
                </div>

                <div class="card-body">

                    <canvas id="productPurchaseChart"></canvas>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
    INVENTORY ALERTS
    ========================================================== -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Minimum Stock Items
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-sm">

                        <thead>

                            <tr>
                                <th>Item Code</th>
                                <th>Product</th>
                                <th>Minimum Qty</th>
                                <th>Available Qty</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($low_stock as $item){ ?>

                            <tr>

                                <td>
                                    <?= $item['item_code'] ?>
                                </td>

                                <td>
                                    <?= $item['item_name'] ?>
                                </td>

                                <td>
                                    <?= number_format($item['min_stock_qty'],2) ?>
                                </td>

                                <td>
                                    <?= number_format($item['available_qty'],2) ?>
                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Out of Stock Items
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-sm">

                        <thead>

                            <tr>
                                <th>Item Code</th>
                                <th>Product</th>
                                <th>Minimum Qty</th>
                                <th>Available Qty</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($out_of_stock as $item){ ?>

                            <tr>

                                <td>
                                    <?= $item['item_code'] ?>
                                </td>

                                <td>
                                    <?= $item['item_name'] ?>
                                </td>

                                <td>
                                    <?= number_format($item['min_stock_qty'],2) ?>
                                </td>

                                <td>
                                    <?= number_format($item['available_qty'],2) ?>
                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
    RECENT GRNs
    ========================================================== -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Recent Purchase GRNs
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-sm">

                        <thead>

                            <tr>
                                <th>GRN No.</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($recent_grns as $grn){ ?>

                            <tr>

                                <td>
                                    <?= $grn['grn_code'] ?>
                                </td>

                                <td>
                                    <?= date('d-M-Y', strtotime($grn['grn_date'])) ?>
                                </td>

                                <td>
                                    <?= $grn['supplier_name'] ?>
                                </td>

                                <td>
                                    <?= number_format($grn['grand_total'],2) ?>
                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    Pending Purchase Orders
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-sm">

                        <thead>

                            <tr>
                                <th>PO No.</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($pending_purchase_orders as $po){ ?>

                            <tr>

                                <td>
                                    <?= $po['po_code'] ?>
                                </td>

                                <td>
                                    <?= date('d-M-Y', strtotime($po['po_date'])) ?>
                                </td>

                                <td>
                                    <?= $po['supplier_name'] ?>
                                </td>

                                <td>
                                    <?= number_format($po['grand_total'],2) ?>
                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

var dailyPurchase = <?= json_encode($daily_purchase) ?>;

var dailyLabels = dailyPurchase.map(function(item){
    return item.grn_date;
});

var dailyValues = dailyPurchase.map(function(item){
    return parseFloat(item.total_purchase);
});


new Chart(
    document.getElementById('dailyPurchaseChart'),
    {
        type: 'line',

        data: {

            labels: dailyLabels,

            datasets: [{
                label: 'Purchase',
                data: dailyValues,
                fill: false
            }]

        },

        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    }
);



var monthlyPurchase = <?= json_encode($monthly_purchase) ?>;

var monthlyLabels = monthlyPurchase.map(function(item){
    return item.month;
});

var monthlyValues = monthlyPurchase.map(function(item){
    return parseFloat(item.total_purchase);
});


new Chart(
    document.getElementById('monthlyPurchaseChart'),
    {
        type: 'bar',

        data: {

            labels: monthlyLabels,

            datasets: [{
                label: 'Purchase',
                data: monthlyValues
            }]

        },

        options: {
            responsive: true
        }
    }
);



var supplierPurchase = <?= json_encode($supplier_purchase) ?>;

var supplierLabels = supplierPurchase.map(function(item){
    return item.supplier_name;
});

var supplierValues = supplierPurchase.map(function(item){
    return parseFloat(item.total_purchase);
});


new Chart(
    document.getElementById('supplierPurchaseChart'),
    {
        type: 'bar',

        data: {

            labels: supplierLabels,

            datasets: [{
                label: 'Purchase',
                data: supplierValues
            }]

        },

        options: {
            indexAxis: 'y',
            responsive: true
        }
    }
);



var productPurchase = <?= json_encode($product_purchase) ?>;

var productLabels = productPurchase.map(function(item){
    return item.item_name;
});

var productValues = productPurchase.map(function(item){
    return parseFloat(item.total_purchase);
});


new Chart(
    document.getElementById('productPurchaseChart'),
    {
        type: 'bar',

        data: {

            labels: productLabels,

            datasets: [{
                label: 'Purchase',
                data: productValues
            }]

        },

        options: {
            indexAxis: 'y',
            responsive: true
        }
    }
);

</script>