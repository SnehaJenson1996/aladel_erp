<div class="right_col" role="main">
<div class="container-fluid">

    <!-- <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="page-title">
                Finance & Accounts Dashboard
            </h3>
        </div>
    </div> -->


    <!-- =========================
         KPI CARDS
    ========================== -->

    <div class="row">

        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="kpi-title">Cash Balance</div>
                    <div class="kpi-value">
                        <?= number_format($finance_kpis['cash_balance'], 2) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="kpi-title">Bank Balance</div>
                    <div class="kpi-value">
                        <?= number_format($finance_kpis['bank_balance'], 2) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="kpi-title">Receivables</div>
                    <div class="kpi-value">
                        <?= number_format($finance_kpis['receivables'], 2) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="kpi-title">Payables</div>
                    <div class="kpi-value">
                        <?= number_format($finance_kpis['payables'], 2) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="kpi-title">Profit</div>
                    <div class="kpi-value">
                        <?= number_format($finance_kpis['profit'], 2) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="kpi-title">Expenses</div>
                    <div class="kpi-value">
                        <?= number_format($finance_kpis['expenses'], 2) ?>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- =========================
         CHARTS
    ========================== -->

    <div class="row mt-3">

        <div class="col-lg-6 mb-4">

            <div class="card">
                <div class="card-header">
                    <strong>Monthly Cash Flow</strong>
                </div>

                <div class="card-body" style="height:300px;">
                    <canvas id="cashFlowChart"></canvas>
                </div>
            </div>

        </div>


        <div class="col-lg-6 mb-4">

            <div class="card">
                <div class="card-header">
                    <strong>Income vs Expenses</strong>
                </div>

                <div class="card-body" style="height:300px;">
                    <canvas id="incomeExpenseChart"></canvas>
                </div>
            </div>

        </div>

    </div>


    <!-- =========================
         OUTSTANDING TABLES
    ========================== -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card">

                <div class="card-header">
                    <strong>Top Customer Receivables</strong>
                </div>

                <div class="card-body p-0">

                    <table class="table table-bordered mb-0">

                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th class="text-right">Outstanding</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($top_customers)){ ?>

                            <?php foreach($top_customers as $customer){ ?>

                                <tr>
                                    <td>
                                        <?= $customer['customer_name'] ?>
                                    </td>

                                    <td class="text-right">
                                        <?= number_format(
                                            $customer['outstanding'],
                                            2
                                        ) ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php }else{ ?>

                            <tr>
                                <td colspan="2" class="text-center">
                                    No outstanding receivables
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
                    <strong>Top Supplier Payables</strong>
                </div>

                <div class="card-body p-0">

                    <table class="table table-bordered mb-0">

                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th class="text-right">Payable</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($top_suppliers)){ ?>

                            <?php foreach($top_suppliers as $supplier){ ?>

                                <tr>

                                    <td>
                                        <?= $supplier['supplier_name'] ?>
                                    </td>

                                    <td class="text-right">
                                        <?= number_format(
                                            $supplier['payable'],
                                            2
                                        ) ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php }else{ ?>

                            <tr>
                                <td colspan="2" class="text-center">
                                    No outstanding payables
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         RECENT TRANSACTIONS
    ========================== -->

    <div class="row">

        <div class="col-lg-4 mb-4">

            <div class="card">

                <div class="card-header">
                    <strong>Recent Receipts</strong>
                </div>

                <div class="card-body p-0">

                    <table class="table table-sm table-bordered mb-0">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Voucher</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($recent_receipts)){ ?>

                            <?php foreach($recent_receipts as $receipt){ ?>

                                <tr>

                                    <td>
                                        <?= date(
                                            'd-M-Y',
                                            strtotime(
                                                $receipt['voucher_date']
                                            )
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= $receipt['voucher_code'] ?>
                                    </td>

                                    <td class="text-right">
                                        <?= number_format(
                                            $receipt['amount'],
                                            2
                                        ) ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php }else{ ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    No recent receipts
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <div class="col-lg-4 mb-4">

            <div class="card">

                <div class="card-header">
                    <strong>Recent Payments</strong>
                </div>

                <div class="card-body p-0">

                    <table class="table table-sm table-bordered mb-0">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Voucher</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($recent_payments)){ ?>

                            <?php foreach($recent_payments as $payment){ ?>

                                <tr>

                                    <td>
                                        <?= date(
                                            'd-M-Y',
                                            strtotime(
                                                $payment['voucher_date']
                                            )
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= $payment['voucher_code'] ?>
                                    </td>

                                    <td class="text-right">
                                        <?= number_format(
                                            $payment['amount'],
                                            2
                                        ) ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php }else{ ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    No recent payments
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <div class="col-lg-4 mb-4">

            <div class="card">

                <div class="card-header">
                    <strong>Recent Expenses</strong>
                </div>

                <div class="card-body p-0">

                    <table class="table table-sm table-bordered mb-0">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Voucher</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($recent_expenses)){ ?>

                            <?php foreach($recent_expenses as $expense){ ?>

                                <tr>

                                    <td>
                                        <?= date(
                                            'd-M-Y',
                                            strtotime(
                                                $expense['voucher_date']
                                            )
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= $expense['voucher_code'] ?>
                                    </td>

                                    <td class="text-right">
                                        <?= number_format(
                                            $expense['amount'],
                                            2
                                        ) ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php }else{ ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    No recent expenses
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
$(document).ready(function () {

    /* ==========================================
       MONTHLY CASH FLOW
    ========================================== */

    var cashFlowData = <?= json_encode($cash_flow ?? []); ?>;

    console.log('Cash Flow Data:', cashFlowData);

    var cashFlowLabels = [];
    var cashInData = [];
    var cashOutData = [];

    cashFlowData.forEach(function (row) {

        cashFlowLabels.push(row.month);

        cashInData.push(
            parseFloat(row.cash_in) || 0
        );

        cashOutData.push(
            parseFloat(row.cash_out) || 0
        );
    });


    var cashFlowCanvas =
        document.getElementById('cashFlowChart');

    if (cashFlowCanvas) {

        new Chart(cashFlowCanvas, {

            type: 'bar',

            data: {

                labels: cashFlowLabels,

                datasets: [

                    {
                        label: 'Cash In',
                        data: cashInData
                    },

                    {
                        label: 'Cash Out',
                        data: cashOutData
                    }

                ]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true
                    }
                },

                scales: {

                    y: {
                        beginAtZero: true
                    }

                }

            }

        });

    }


    /* ==========================================
       INCOME VS EXPENSES
    ========================================== */

    var incomeExpenseData =
        <?= json_encode($income_expenses ?? []); ?>;

    console.log(
        'Income Expense Data:',
        incomeExpenseData
    );

    var incomeLabels = [];
    var incomeData = [];
    var expenseData = [];

    incomeExpenseData.forEach(function (row) {

        incomeLabels.push(row.month);

        incomeData.push(
            parseFloat(row.income) || 0
        );

        expenseData.push(
            parseFloat(row.expense) || 0
        );

    });


    var incomeExpenseCanvas =
        document.getElementById(
            'incomeExpenseChart'
        );

    if (incomeExpenseCanvas) {

        new Chart(incomeExpenseCanvas, {

            type: 'bar',

            data: {

                labels: incomeLabels,

                datasets: [

                    {
                        label: 'Income',
                        data: incomeData
                    },

                    {
                        label: 'Expenses',
                        data: expenseData
                    }

                ]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: true
                    }

                },

                scales: {

                    y: {
                        beginAtZero: true
                    }

                }

            }

        });

    }

});
</script>