<?php

$company_overview = $company_overview ?? [];
$kpi              = $kpi ?? [];

?>

<style>

.management-dashboard {
    padding-bottom: 30px;
}

.dashboard-title {
    margin-bottom: 20px;
}

.dashboard-title h3 {
    margin: 0;
    font-weight: 600;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    margin: 25px 0 15px;
    color: #34495e;
}

.dashboard-card {
    background: #fff;
    border-radius: 8px;
    padding: 18px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
    min-height: 115px;
}

.dashboard-card .title {
    font-size: 13px;
    color: #777;
    margin-bottom: 10px;
}

.dashboard-card .value {
    font-size: 24px;
    font-weight: 600;
    color: #2c3e50;
}

.kpi-card {
    min-height: 100px;
}

.chart-box {
    background: #fff;
    border-radius: 8px;
    padding: 18px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
    height: 350px;
}

.chart-box h4 {
    margin-top: 0;
    font-size: 16px;
    font-weight: 600;
}

.list-box {
    background: #fff;
    border-radius: 8px;
    padding: 18px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
}

.dashboard-list {
    width: 100%;
}

.dashboard-list tr td {
    padding: 10px 5px;
    border-bottom: 1px solid #eee;
}

.dashboard-list tr:last-child td {
    border-bottom: none;
}

.text-right {
    text-align: right;
}

</style>


<div class="right_col management-dashboard" role="main">

    <!-- <div class="dashboard-title">
        <h3>Management Dashboard</h3>
    </div> -->


    <!-- COMPANY OVERVIEW -->

    <div class="section-title">
        Company Overview
    </div>

    <div class="row">

        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Total Revenue</div>
                <div class="value">
                    <?= number_format($company_overview['total_revenue'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Total Expenses</div>
                <div class="value">
                    <?= number_format($company_overview['total_expenses'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Net Profit</div>
                <div class="value">
                    <?= number_format($company_overview['net_profit'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Cash Balance</div>
                <div class="value">
                    <?= number_format($company_overview['cash_balance'] ?? 0, 2) ?>
                </div>
            </div>
        </div>

    </div>


    <div class="row">

        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Accounts Receivable</div>
                <div class="value">
                    <?= number_format($company_overview['receivables'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Accounts Payable</div>
                <div class="value">
                    <?= number_format($company_overview['payables'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Sales This Month</div>
                <div class="value">
                    <?= number_format($company_overview['sales_this_month'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="title">Purchases This Month</div>
                <div class="value">
                    <?= number_format($company_overview['purchases_this_month'] ?? 0, 2) ?>
                </div>
            </div>
        </div>

    </div>



    <!-- KEY KPIs -->

    <div class="section-title">
        Key Performance Indicators
    </div>

    <div class="row">

        <div class="col-md-2">
            <div class="dashboard-card kpi-card">
                <div class="title">Today's Sales</div>
                <div class="value">
                    <?= number_format($kpi['today_sales'] ?? 0, 2) ?>
                </div>
            </div>
        </div>


        <!-- <div class="col-md-2">
            <div class="dashboard-card kpi-card">
                <div class="title">Outstanding Invoices</div>
                <div class="value">
                    <?= number_format($kpi['outstanding_invoices'] ?? 0) ?>
                </div>
            </div>
        </div> -->


        <div class="col-md-2">
            <div class="dashboard-card kpi-card">
                <div class="title">Low Stock Items</div>
                <div class="value">
                    <?= number_format($kpi['low_stock_items'] ?? 0) ?>
                </div>
            </div>
        </div>


        <div class="col-md-2">
            <div class="dashboard-card kpi-card">
                <div class="title">Pending Sales Orders</div>
                <div class="value">
                    <?= number_format($kpi['pending_sales_orders'] ?? 0) ?>
                </div>
            </div>
        </div>


        <div class="col-md-2">
            <div class="dashboard-card kpi-card">
                <div class="title">Pending Purchase Orders</div>
                <div class="value">
                    <?= number_format($kpi['pending_purchase_orders'] ?? 0) ?>
                </div>
            </div>
        </div>


        <div class="col-md-2">
            <div class="dashboard-card kpi-card">
                <div class="title">Employees</div>
                <div class="value">
                    <?= number_format($kpi['employee_count'] ?? 0) ?>
                </div>
            </div>
        </div>

    </div>



    <!-- CHARTS -->

    <div class="section-title">
        Business Performance
    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="chart-box">

                <h4>Sales Trend</h4>

                <canvas id="salesTrendChart"></canvas>

            </div>
        </div>


        <div class="col-md-6">
            <div class="chart-box">

                <h4>Income vs Expenses</h4>
                <canvas id="incomeExpenseChart"></canvas>

            </div>
        </div>

    </div>


    <div class="row">

        <div class="col-md-6">
            <div class="chart-box">

                <h4>Monthly Cash Flow</h4>

                <canvas id="cashFlowChart"></canvas>

            </div>
        </div>


        <div class="col-md-6">
            <div class="chart-box">

                <h4>Top Customers</h4>

                <canvas id="topCustomersChart"></canvas>

            </div>
        </div>

    </div>



    <!-- MANAGEMENT ATTENTION -->

    <div class="section-title">
        Management Attention
    </div>

    <div class="row">

        <!-- LOW STOCK -->

        <div class="col-md-6">

            <div class="list-box">

                <h4>Low Stock Items</h4>

                <table class="dashboard-list">

                    <?php if (!empty($low_stock)) { ?>
                        <?php foreach ($low_stock as $item) { ?>
                            <tr>
                                <td>
                                    <strong>
                                        <?= htmlspecialchars(
                                            $item['item_name'] ?? ''
                                        ) ?>
                                    </strong>
                                    <br>
                                    <small>
                                        <?= htmlspecialchars(
                                            $item['item_code'] ?? ''
                                        ) ?>
                                    </small>
                                </td>

                                <td class="text-right">
                                    Stock:
                                    <strong>
                                        <?= number_format(
                                            $item['available_qty'] ?? 0,
                                            2
                                        ) ?>
                                    </strong>
                                    <br>
                                    <small>
                                        Min:
                                        <?= number_format(
                                            $item['min_stock_qty'] ?? 0,
                                            2
                                        ) ?>
                                    </small>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>
                        <tr>
                            <td>No low stock items.</td>
                        </tr>
                    <?php } ?>

                </table>

            </div>

        </div>



        <!-- RECENT INVOICES -->

        <div class="col-md-6">

            <div class="list-box">

                <h4>Recent Sales Invoices</h4>

                <table class="dashboard-list">

                    <?php if (!empty($recent_invoices)) { ?>

                        <?php foreach ($recent_invoices as $invoice) { ?>

                            <tr>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $invoice['invoice_code'] ?? ''
                                        ) ?>
                                    </strong>

                                    <br>

                                    <small>
                                        <?= htmlspecialchars(
                                            $invoice['customer_name'] ?? ''
                                        ) ?>
                                    </small>

                                </td>


                                <td class="text-right">

                                    <?= number_format(
                                        $invoice['grand_total'] ?? 0,
                                        2
                                    ) ?>

                                    <br>

                                    <small>
                                        <?= !empty($invoice['invoice_date'])
                                            ? date(
                                                'd M Y',
                                                strtotime(
                                                    $invoice['invoice_date']
                                                )
                                            )
                                            : ''
                                        ?>
                                    </small>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td>No recent invoices.</td>
                        </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    /* ==============================
       SALES TREND
    ============================== */

    var salesTrendData = <?= json_encode($sales_trend ?? []) ?>;

    var salesLabels = salesTrendData.map(function(row) {
        return row.month;
    });

    var salesValues = salesTrendData.map(function(row) {
        return parseFloat(row.total_sales || 0);
    });

    var salesTrendCanvas = document.getElementById('salesTrendChart');

    if (salesTrendCanvas) {
        new Chart(salesTrendCanvas, {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Sales',
                    data: salesValues,
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }


    /* ==============================
       REVENUE VS EXPENSES
    ============================== */

    var revenueExpenseData = <?= json_encode($revenue_expense ?? []) ?>;

    var revenueLabels = revenueExpenseData.map(function(row) {
        return row.month;
    });

    var revenueValues = revenueExpenseData.map(function(row) {
        return parseFloat(row.income || 0);
    });

    var expenseValues = revenueExpenseData.map(function(row) {
        return parseFloat(row.expense || 0);
    });

    var revenueExpenseCanvas = document.getElementById('incomeExpenseChart');

    if (revenueExpenseCanvas) {
        new Chart(revenueExpenseCanvas, {
            type: 'bar',
            data: {
                labels: revenueLabels,
                datasets: [
                    {
                        label: 'Income',
                        data: revenueValues,
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: expenseValues,
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }


    /* ==============================
       MONTHLY CASH FLOW
    ============================== */

    var cashFlowData = <?= json_encode($cash_flow ?? []) ?>;

    var cashLabels = cashFlowData.map(function(row) {
        return row.month;
    });

    var cashInValues = cashFlowData.map(function(row) {
        return parseFloat(row.cash_in || 0);
    });

    var cashOutValues = cashFlowData.map(function(row) {
        return parseFloat(row.cash_out || 0);
    });

    var cashFlowCanvas = document.getElementById('cashFlowChart');

    if (cashFlowCanvas) {
        new Chart(cashFlowCanvas, {
            type: 'line',
            data: {
                labels: cashLabels,
                datasets: [
                    {
                        label: 'Cash In',
                        data: cashInValues,
                        borderWidth: 2,
                        fill: false,
                        tension: 0.3
                    },
                    {
                        label: 'Cash Out',
                        data: cashOutValues,
                        borderWidth: 2,
                        fill: false,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }


    /* ==============================
       TOP CUSTOMERS
    ============================== */

    var topCustomersData = <?= json_encode($top_customers ?? []) ?>;

    var customerLabels = topCustomersData.map(function(row) {
        return row.customer_name;
    });

    var customerValues = topCustomersData.map(function(row) {
        return parseFloat(row.total_sales || 0);
    });

    var topCustomersCanvas = document.getElementById('topCustomersChart');

    if (topCustomersCanvas) {
        new Chart(topCustomersCanvas, {
            type: 'bar',
            data: {
                labels: customerLabels,
                datasets: [{
                    label: 'Sales',
                    data: customerValues,
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

});
</script>