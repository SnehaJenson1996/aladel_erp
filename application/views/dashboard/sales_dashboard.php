<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root{ --kpi-bg:#f7f9fb; --card-shadow: 0 6px 18px rgba(33,45,62,0.06); }

        .dashboard-title{ font-size:24px; font-weight:700; margin-bottom:18px; color:#2b3e50 }

        /* KPI grid */
        .tile_count { display:flex; flex-wrap:wrap; gap:12px; margin-bottom:14px }
        .tile_stats_count{ background:var(--kpi-bg); border-radius:8px; padding:14px; box-shadow:var(--card-shadow); }
        .tile_stats_count .count_top{ font-size:13px; color:#6b7280; font-weight:600 }
        .tile_stats_count .count{ font-size:22px; font-weight:700; margin-top:6px }
        .tile_stats_count .count.green{ color:#16a34a }
        .tile_stats_count a{ color:inherit; text-decoration:none }

        /* KPI cards (fallback sections) */
        .kpi-card{ border-radius:8px; padding:18px; color:#6b7280; min-height:110px; box-shadow:var(--card-shadow); }
        .kpi-card h6{ font-size:12px; text-transform:uppercase; margin-bottom:8px; opacity:0.95 }
        .kpi-card h2{ margin:0; font-size:24px }

        /* Chart cards */
        .chart-card{ background:#fff; border-radius:8px; padding:18px; box-shadow:var(--card-shadow); margin-bottom:18px }
        .chart-card h4{ font-size:16px; margin-bottom:12px }
        .chart-wrapper{ position:relative; height:320px }

        @media (max-width: 992px){ .chart-wrapper{ height:260px } }
        @media (max-width: 576px){ .chart-wrapper{ height:220px } .tile_stats_count{ flex:1 1 48% } }

        /* subtle hover */
        .chart-card:hover, .kpi-card:hover{ transform:translateY(-4px); transition:transform .18s ease }
    </style>

<div class="right_col" role="main">

    <!-- <div class="dashboard-title">
        Sales Dashboard
    </div> -->


    <!-- =========================================
         KPI CARDS
========================================== -->
    <!-- top tiles -->
    <div class="row">

            <div class="col-md-4 col-sm-4 tile_stats_count">
            <span class="count_top"><i class="fa fa-file-text"></i> Total Enquiries</span>
            <div class="count">
                <a href="<?= base_url('index.php/CRM/list_enquiries') ?>"
                    style="color:inherit;text-decoration:none;" target="_blank">
                    <?= isset($dashboard_kpis['enquiries']) ? number_format($dashboard_kpis['enquiries']) : 0 ?>
                </a>
            </div>
            </div>

            <div class="col-md-4 col-sm-4 tile_stats_count">
            <span class="count_top"><i class="fa fa-clipboard"></i> Total Quotations</span>
            <div class="count">
                <a href="<?= base_url('index.php/Sales/list_quotations') ?>"
                    style="color:inherit;text-decoration:none;" target="_blank">
                    <?= isset($dashboard_kpis['quotations']) ? number_format($dashboard_kpis['quotations']) : 0 ?>
                </a>
                <span style="font-size:14px; color:#666; display:block; margin-top:4px;">
                    AED <?= isset($dashboard_kpis['quotation_value']) ? number_format((float)$dashboard_kpis['quotation_value'], 2) : '0.00' ?>
                </span>
            </div>
            </div>
            <div class="col-md-4 col-sm-4 tile_stats_count">
            <span class="count_top"><i class="fa fa-file"></i> Total Invoices</span>
            <div class="count green">
                <a href="<?= base_url('index.php/Sales/list_invoices') ?>"
                    style="color:inherit;text-decoration:none;" target="_blank">
                    <?= isset($dashboard_kpis['invoices']) ? number_format($dashboard_kpis['invoices']) : 0 ?>
                </a>
                <span style="font-size:14px; color:#666; display:block; margin-top:4px;">
                    AED <?= isset($dashboard_kpis['invoice_value']) ? number_format($dashboard_kpis['invoice_value'], 2) : '0.00' ?>
                </span>
            </div>
            </div>
        </div>
    <!-- /top tiles -->

    <div class="row">

        <div class="col-md-3">
            <div class="kpi-card kpi-blue">
                <h6>Sales Today</h6>

                <h2>
                    <?= number_format((float)$sales_today, 2); ?>
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-green">
                <h6>Monthly Sales</h6>

                <h2>
                    <?= number_format((float)$monthly_sales, 2); ?>
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-purple">
                <h6>Average Order Value</h6>

                <h2>
                    <?= number_format((float)$average_order_value, 2); ?>
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-orange">
                <h6>Enquiry to Sales Conversion</h6>

                <h2>
                    <?= number_format((float)$conversion_rate, 2); ?>%
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-red">
                <h6>Quotations Pending</h6>

                <h2>
                    <?= number_format($quotations_pending); ?>
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-teal">
                <h6>Sales Orders Pending</h6>

                <h2>
                    <?= number_format($sales_orders_pending); ?>
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-dark">
                <h6>Deliveries Pending</h6>

                <h2>
                    <?= number_format($deliveries_pending); ?>
                </h2>
            </div>
        </div>


        <div class="col-md-3">
            <div class="kpi-card kpi-pink">
                <h6>Invoices Pending</h6>

                <h2>
                    <?= number_format($invoices_pending); ?>
                </h2>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h4>Sales Process Overview</h4>
                </div>

                <div class="chart-container">
                    <canvas id="salesProcessChart"></canvas>
                </div>
            </div>
        </div>        
    </div>
    <!-- =========================================
         DAILY AND MONTHLY SALES
    ========================================== -->

    <div class="row">

        <div class="col-md-6">

            <div class="chart-card">

                <h4>Daily Sales</h4>

                <div class="chart-wrapper">

                    <canvas id="dailySalesChart"></canvas>

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="chart-card">

                <h4>Monthly Sales</h4>

                <div class="chart-wrapper">

                    <canvas id="monthlySalesChart"></canvas>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================
         PRODUCT AND CATEGORY
    ========================================== -->

    <div class="row">

        <div class="col-md-6">

            <div class="chart-card">

                <h4>Product-wise Sales</h4>

                <div class="chart-wrapper">

                    <canvas id="productSalesChart"></canvas>

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="chart-card">

                <h4>Brand-wise Sales</h4>

                <div class="chart-wrapper">

                    <canvas id="categorySalesChart"></canvas>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================
         REGION AND CUSTOMER
    ========================================== -->

    <div class="row">

        <div class="col-md-6">

            <div class="chart-card">

                <h4>Branch-wise Sales</h4>

                <div class="chart-wrapper">

                    <canvas id="branchSalesChart"></canvas>

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="chart-card">

                <h4>Customer-wise Sales</h4>

                <div class="chart-wrapper">

                    <canvas id="customerSalesChart"></canvas>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================
         SALESPERSON PERFORMANCE
    ========================================== -->

    <!-- <div class="row">

        <div class="col-md-12">

            <div class="chart-card">

                <h4>Salesperson Performance</h4>

                <div class="chart-wrapper">

                    <canvas id="salespersonChart"></canvas>

                </div>

            </div>

        </div>

    </div> -->
    
    <div class="row">
        <div class="col-md-12">
            <div class="recent-sales-card">

                <div class="recent-sales-title">
                    RECENT SALES INVOICES
                </div>

                <div class="table-responsive">

                    <table class="table recent-sales-table">

                        <thead>
                            <tr>
                                <th style="width:5%;">Srn</th>
                                <th style="width:22%;">Invoice</th>
                                <th style="width:40%;">Customer</th>
                                <th style="width:13%;">DO No</th>
                                <th style="width:12%;">View Document</th>
                                <th style="width:8%;" class="text-right">
                                    Grand Total
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($recent_sales_invoices)) { ?>

                                <?php $i = 1; ?>

                                <?php foreach ($recent_sales_invoices as $invoice) { ?>

                                    <tr>

                                        <td>
                                            <?= $i++ ?>
                                        </td>

                                        <td>

                                            <div class="invoice-code">
                                                <?= !empty($invoice['invoice_code'])
                                                    ? $invoice['invoice_code']
                                                    : '-' ?>
                                            </div>

                                            <div class="invoice-date">
                                                <?= !empty($invoice['invoice_date'])
                                                    ? date(
                                                        'd-M-Y',
                                                        strtotime($invoice['invoice_date'])
                                                    )
                                                    : '' ?>
                                            </div>

                                            <?php if (!empty($invoice['quotation_code'])) { ?>

                                                <div class="quotation-code">
                                                    Quotation:
                                                    <?= $invoice['quotation_code'] ?>
                                                </div>

                                            <?php } ?>

                                        </td>

                                        <td class="customer-name">

                                            <?= !empty($invoice['customer_name'])
                                                ? strtoupper($invoice['customer_name'])
                                                : '-' ?>

                                        </td>

                                        <td>

                                            <?= !empty($invoice['delivery_code'])
                                                ? $invoice['delivery_code']
                                                : '-' ?>

                                        </td>

                                        <td>
                                            <?php 
                                                if ($invoice['invoice_type'] === 'sales') {
                                                    $print_invoice_url = base_url("index.php/Document_controller/print_invoice/"  . $invoice['invoice_id'] . '/' . $invoice['enquiry_id']);
                                                } elseif ($invoice['invoice_type'] === 'direct') {
                                                    $print_invoice_url = base_url("index.php/Document_controller/print_direct_invoice/" . $invoice['invoice_id']);
                                                } else {
                                                    $print_invoice_url = '#'; // Default URL if invoice type is unknown
                                                }
                                            ?>
                                            <a href="<?= $print_invoice_url ?>"
                                            target="_blank"
                                            class="btn-view-document">

                                                <i class="fa fa-eye"></i>
                                                View

                                            </a>

                                        </td>

                                        <td class="text-right grand-total">

                                            <?= number_format(
                                                (float)$invoice['grand_total'],
                                                2
                                            ) ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>

                                    <td colspan="6"
                                        class="text-center no-data">

                                        No recent sales invoices found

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


<script>
var salesProcessData = <?= json_encode($sales_process_overview); ?>;

var ctx = document.getElementById('salesProcessChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: [
            'Enquiry',
            'Estimation',
            'Quotation',
            'Sales Order',
            'Invoice'
        ],

        datasets: [{
            label: 'Count',

            data: [
                salesProcessData.enquiries,
                salesProcessData.estimations,
                salesProcessData.quotations,
                salesProcessData.sales_orders,
                salesProcessData.invoices
            ],

            backgroundColor: [
                '#4fc3f7',
                '#29b6f6',
                '#03a9f4',
                '#0288d1',
                '#01579b'
            ],

            borderWidth: 0,
            borderRadius: 6
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});


const dailySales = <?= json_encode($daily_sales); ?>;
const monthlySales = <?= json_encode($monthly_sales_chart); ?>;
const productSales = <?= json_encode($product_sales); ?>;
const brandSales = <?= json_encode($brand_sales); ?>;
const branchSales = <?= json_encode($branch_sales); ?>;
const customerSales = <?= json_encode($customer_sales); ?>;
const salespersonPerformance =
    <?= json_encode($salesperson_performance); ?>;


/* =========================================
   DAILY SALES
========================================= */

new Chart(
    document.getElementById('dailySalesChart'),
    {
        type: 'line',

        data: {
            labels: dailySales.map(
                item => item.invoice_date
            ),

            datasets: [{
                label: 'Sales',

                data: dailySales.map(
                    item => item.total_sales
                ),

                borderWidth: 3,

                tension: 0.4,

                fill: true
            }]
        },

        options: {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    }
);


/* =========================================
   MONTHLY SALES
========================================= */

new Chart(
    document.getElementById('monthlySalesChart'),
    {
        type: 'bar',

        data: {
            labels: monthlySales.map(
                item => item.month_name
            ),

            datasets: [{
                label: 'Sales',

                data: monthlySales.map(
                    item => item.total_sales
                ),

                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    }
);


/* =========================================
   PRODUCT-WISE SALES
========================================= */

new Chart(
    document.getElementById('productSalesChart'),
    {
        type: 'bar',

        data: {
            labels: productSales.map(
                item => item.item_name
            ),

            datasets: [{
                label: 'Sales',

                data: productSales.map(
                    item => item.total_sales
                ),

                borderWidth: 1
            }]
        },

        options: {
            indexAxis: 'y',

            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    }
);


/* =========================================
   BRAND-WISE SALES
========================================= */

new Chart(
    document.getElementById('categorySalesChart'),
    {
        type: 'doughnut',

        data: {
            labels: brandSales.map(
                item => item.brand_name
            ),

            datasets: [{
                data: brandSales.map(
                    item => item.total_sales
                )
            }]
        },

        options: {
            responsive: true,

            maintainAspectRatio: false
        }
    }
);


/* =========================================
   BRANCH-WISE SALES
========================================= */

new Chart(
    document.getElementById('branchSalesChart'),
    {
        type: 'bar',

        data: {
            labels: branchSales.map(
                item => item.branch_name
            ),

            datasets: [{
                label: 'Sales',

                data: branchSales.map(
                    item => item.total_sales
                )
            }]
        },

        options: {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    }
);


/* =========================================
   CUSTOMER-WISE SALES
========================================= */

new Chart(
    document.getElementById('customerSalesChart'),
    {
        type: 'bar',

        data: {
            labels: customerSales.map(
                item => item.customer_name
            ),

            datasets: [{
                label: 'Sales',

                data: customerSales.map(
                    item => item.total_sales
                )
            }]
        },

        options: {
            indexAxis: 'y',

            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    }
);


/* =========================================
   SALESPERSON PERFORMANCE
========================================= */

// new Chart(
//     document.getElementById('salespersonChart'),
//     {
//         type: 'bar',

//         data: {
//             labels: salespersonPerformance.map(
//                 item => item.salesperson_name
//             ),

//             datasets: [{
//                 label: 'Total Sales',

//                 data: salespersonPerformance.map(
//                     item => item.total_sales
//                 )
//             }]
//         },

//         options: {
//             responsive: true,

//             maintainAspectRatio: false,

//             scales: {
//                 y: {
//                     beginAtZero: true
//                 }
//             },

//             plugins: {
//                 legend: {
//                     display: false
//                 }
//             }
//         }
//     }
// );

</script>

</body>
</html>