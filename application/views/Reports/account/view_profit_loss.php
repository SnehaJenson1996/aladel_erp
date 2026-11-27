<style>
:root {
    --primary: #2c3e50;
    --border-color: #dee2e6;
    --group-bg: #f8f9fa;
    --success-bg: rgba(39, 174, 96, 0.1);
    --success-color: #27ae60;
    --danger-bg: rgba(231, 76, 60, 0.1);
    --danger-color: #e74c3c;
}

.pnl-wrapper {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    max-width: 1100px;
    margin: 0 auto;
    overflow: hidden;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
}

/* Header */
.pnl-header {
    background: var(--primary);
    color: #ffffff;
    padding: 16px 20px;
    text-align: center;
}

.pnl-header h4 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.pnl-header small {
    display: block;
    margin-top: 4px;
    color: #cbd5e1;
    font-size: 0.85rem;
}

/* Side-by-side Accounting Grid */
.pnl-grid {
    display: flex;
    flex-wrap: wrap;
}

.pnl-col {
    flex: 1 1 50%;
    min-width: 320px;
    box-sizing: border-box;
}

.pnl-col-left {
    border-right: 1px solid var(--border-color);
}

/* Tables */
.pnl-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}

.pnl-table th {
    background: #edf2f7;
    color: var(--primary);
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    padding: 10px 16px;
    border-bottom: 2px solid var(--border-color);
}

.pnl-table td {
    padding: 8px 16px;
    font-size: 0.875rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
}

/* Grouping and Indentation */
tr.group-main td {
    background: #f1f5f9;
    font-weight: 700;
    color: var(--primary);
}

tr.group-sub td {
    background: var(--group-bg);
    font-weight: 600;
}

.indent-1 { padding-left: 28px !important; }
.indent-2 { padding-left: 42px !important; }

/* Drilldown Links */
.account-link {
    color: #334155;
    text-decoration: none;
}

.account-link:hover {
    color: #3b82f6;
    text-decoration: underline;
}

/* Net Rows */
.row-success td {
    background: var(--success-bg) !important;
    color: var(--success-color);
    font-weight: 700;
}

.row-danger td {
    background: var(--danger-bg) !important;
    color: var(--danger-color);
    font-weight: 700;
}

/* Summary Totals */
.pnl-summary {
    display: flex;
    background: #e2e8f0;
    font-weight: 700;
    font-size: 0.9rem;
    color: var(--primary);
    border-top: 2px solid var(--border-color);
    border-bottom: 2px solid var(--border-color);
}

.pnl-summary-col {
    flex: 1 1 50%;
    padding: 10px 16px;
    display: flex;
    justify-content: space-between;
}

.pnl-summary-left {
    border-right: 1px solid var(--border-color);
}

@media print {
    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    /* Hide every element on the page by default */
    body * {
        visibility: hidden !important;
    }

    /* Show only the print area and its contents */
    #printArea, #printArea * {
        visibility: visible !important;
    }

    /* Absolute position target at top-left to avoid layout offsets */
    #printArea {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .pnl-wrapper {
        border: 1px solid #2c3e50 !important;
        border-radius: 4px !important;
        box-shadow: none !important;
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        position: relative !important;
        box-sizing: border-box !important;
    }

    .pnl-header {
        background: #2c3e50 !important;
        color: #ffffff !important;
        padding: 10px 16px !important;
        text-align: center !important;
        width: 100% !important;
        box-sizing: border-box !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .pnl-header h4 {
        font-size: 1.1rem !important;
        margin: 0 !important;
        color: #ffffff !important;
    }

    .pnl-header small {
        font-size: 0.75rem !important;
        color: #cbd5e1 !important;
    }

    .pnl-grid {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .pnl-col {
        flex: 0 0 50% !important;
        width: 50% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }

    .pnl-col-left {
        border-right: 1px solid #cbd5e1 !important;
    }

    .pnl-table th {
        padding: 5px 8px !important;
        font-size: 0.75rem !important;
        background: #edf2f7 !important;
        color: #000000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .pnl-table td {
        padding: 4px 8px !important;
        font-size: 0.75rem !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .indent-1 { padding-left: 14px !important; }
    .indent-2 { padding-left: 24px !important; }

    .account-link {
        color: #000000 !important;
        text-decoration: none !important;
    }

    .pnl-summary {
        background: #e2e8f0 !important;
        font-size: 0.8rem !important;
        border-top: 1.5px solid #2c3e50 !important;
        border-bottom: 1.5px solid #2c3e50 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .pnl-summary-col {
        padding: 4px 8px !important;
    }

    .pnl-summary-left {
        border-right: 1px solid #cbd5e1 !important;
    }

    .row-success td {
        background: rgba(39, 174, 96, 0.1) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .row-danger td {
        background: rgba(231, 76, 60, 0.1) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>

<div class="card-body">
    <!-- Filter Section (Go Button Removed) -->
    <form id="main" method="post" action="<?php echo base_url('index.php/Accounts/view_profit_and_loss'); ?>" class="pnl-filter mb-4" autocomplete="off">
        <div class="form-row align-items-end">
            <div class="col-lg-3 col-md-4">
                <label class="form-label font-weight-bold">From <span class="text-danger">*</span></label>
                <input type="date" class="form-control form-control-sm auto-trigger" id="from" name="from" value="<?php echo $from; ?>">
            </div>
            <div class="col-lg-3 col-md-4">
                <label class="form-label font-weight-bold">To <span class="text-danger">*</span></label>
                <input type="date" class="form-control form-control-sm auto-trigger" id="to" name="to" value="<?php echo $to; ?>">
            </div>
            <div class="col-lg-3 col-md-4">
                <label class="form-label font-weight-bold">Branch</label>
                <select name="branch_id" id="branch_id" class="form-control form-control-sm auto-trigger">
                    <option value="">All Branches</option>
                    <?php foreach ($branch_list as$branch) { ?>
                        <option value="<?php echo $branch->branch_id; ?>" <?php echo ($branch_id ==$branch->branch_id) ? 'selected' : ''; ?>>
                            <?php echo $branch->branch_name; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-12 mt-3 mt-lg-0 d-flex gap-2">
                <button type="button" class="btn btn-success btn-sm flex-fill mr-1" onclick="printProfitLoss()">Print</button>
                <button type="button" class="btn btn-info btn-sm flex-fill" onclick="exportProfitLoss()">Export</button>
            </div>
        </div>
    </form>

    <?php 
    $cost_of_sales   = $total_purchase +$total_direct_expense;
    $trading_credits = $total_sales +$total_direct_income;

    $gross_profit    = ($trading_credits >=$cost_of_sales) ? ($trading_credits -$cost_of_sales) : 0;
    $gross_loss      = ($trading_credits <$cost_of_sales)  ? ($cost_of_sales -$trading_credits) : 0;

    $trading_left_total  = $cost_of_sales +$gross_profit;
    $trading_right_total = $trading_credits +$gross_loss;

    $p_and_l_debits   = $gross_loss +$total_indirect_expense;
    $p_and_l_credits  = $gross_profit +$total_indirect_income;
    $net_profit       = ($p_and_l_credits >=$p_and_l_debits) ? ($p_and_l_credits -$p_and_l_debits) : 0;
    $net_loss         = ($p_and_l_credits <$p_and_l_debits)  ? ($p_and_l_debits -$p_and_l_credits) : 0;

    $income_left_total  = $p_and_l_debits +$net_profit;
    $income_right_total = $p_and_l_credits +$net_loss;
    ?>

    <div id="printArea">
        <div class="pnl-wrapper">
            <div class="pnl-header">
                <h4>PROFIT & LOSS ACCOUNT</h4>
                <small><?php echo date('d-M-Y', strtotime($from)); ?> to <?php echo date('d-M-Y', strtotime($to)); ?></small>
            </div>

            <!-- TRADING SECTION -->
            <div class="pnl-grid">
                <!-- Left: Cost of Sales -->
                <div class="pnl-col pnl-col-left">
                    <table class="pnl-table">
                        <thead>
                            <tr>
                                <th>Cost of Sales (Debit)</th>
                                <th class="text-right" style="text-align: right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="group-main">
                                <td>COST OF SALES TOTAL</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($cost_of_sales, 2) ?></td>
                            </tr>
                            <tr class="group-sub">
                                <td class="indent-1">Purchase Accounts</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($total_purchase, 2) ?></td>
                            </tr>
                            <?php foreach($purchase_accounts as$pa){ ?>
                            <tr>
                                <td class="indent-2">
                                   <a href="javascript:void(0);" 
                                        class="account-link view-drilldown" 
                                        data-account-id="<?= $pa->account_id; ?>" 
                                        data-account-name="<?= htmlspecialchars($pa->account_name, ENT_QUOTES); ?>">
                                        <?= $pa->account_name; ?>
                                   </a>
                                </td>
                                <td class="text-right" style="text-align: right;"><?= number_format(abs($pa->total), 2) ?></td>
                            </tr>
                            <?php } ?>

                            <tr class="group-sub">
                                <td class="indent-1">Direct Expenses</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($total_direct_expense, 2) ?></td>
                            </tr>
                            <?php foreach($direct_expense as$de){ ?>
                            <tr>
                                <td class="indent-2">
                                    <a href="javascript:void(0);" 
                                       class="account-link view-drilldown" 
                                       data-account-id="<?= $de->account_id; ?>" 
                                       data-account-name="<?= htmlspecialchars($de->account_name, ENT_QUOTES); ?>">
                                        <?= $de->account_name; ?>
                                    </a>
                                </td>
                                <td class="text-right" style="text-align: right;"><?= number_format(abs($de->total), 2) ?></td>
                            </tr>
                            <?php } ?>

                            <?php if($gross_profit > 0){ ?>
                            <tr class="row-success">
                                <td>Gross Profit c/o</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($gross_profit, 2) ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Right: Revenue -->
                <div class="pnl-col">
                    <table class="pnl-table">
                        <thead>
                            <tr>
                                <th>Revenue / Income (Credit)</th>
                                <th class="text-right" style="text-align: right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="group-sub">
                                <td>Sales Accounts</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($total_sales, 2) ?></td>
                            </tr>
                            <?php foreach($sales_accounts as$sa){ ?>
                            <tr>
                                <td class="indent-1">
                                    <a href="javascript:void(0);" 
                                       class="account-link view-drilldown" 
                                       data-account-id="<?= $sa->account_id; ?>" 
                                       data-account-name="<?= htmlspecialchars($sa->account_name, ENT_QUOTES); ?>">
                                        <?= $sa->account_name; ?>
                                    </a>
                                </td>
                                <td class="text-right" style="text-align: right;"><?= number_format($sa->total, 2) ?></td>
                            </tr>
                            <?php } ?>

                            <tr class="group-sub">
                                <td>Direct Income</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($total_direct_income, 2) ?></td>
                            </tr>
                            <?php foreach($direct_income as$di){ ?>
                            <tr>
                                <td class="indent-1">
                                    <a href="javascript:void(0);" 
                                       class="account-link view-drilldown" 
                                       data-account-id="<?= $di->account_id; ?>" 
                                       data-account-name="<?= htmlspecialchars($di->account_name, ENT_QUOTES); ?>">
                                        <?= $di->account_name; ?>
                                    </a>
                                </td>
                                <td class="text-right" style="text-align: right;"><?= number_format($di->total, 2) ?></td>
                            </tr>
                            <?php } ?>

                            <?php if($gross_loss > 0){ ?>
                            <tr class="row-danger">
                                <td>Gross Loss c/o</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($gross_loss, 2) ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TRADING SUMMARY -->
            <div class="pnl-summary">
                <div class="pnl-summary-col pnl-summary-left">
                    <span>Total</span>
                    <span><?= number_format($trading_left_total, 2) ?></span>
                </div>
                <div class="pnl-summary-col">
                    <span>Total</span>
                    <span><?= number_format($trading_right_total, 2) ?></span>
                </div>
            </div>

            <!-- INCOME STATEMENT SECTION -->
            <div class="pnl-grid">
                <!-- Left: Indirect Expenses & Net Profit -->
                <div class="pnl-col pnl-col-left">
                    <table class="pnl-table">
                        <tbody>
                            <?php if($gross_loss > 0){ ?>
                            <tr class="row-danger">
                                <td>Gross Loss b/f</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($gross_loss, 2) ?></td>
                            </tr>
                            <?php } ?>

                            <tr class="group-sub">
                                <td>Indirect Expenses</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($total_indirect_expense, 2) ?></td>
                            </tr>
                            <?php foreach($indirect_expense as$ie){ ?>
                            <tr>
                                <td class="indent-1">
                                    <a href="javascript:void(0);" 
                                       class="account-link view-drilldown" 
                                       data-account-id="<?= $ie->account_id; ?>" 
                                       data-account-name="<?= htmlspecialchars($ie->account_name, ENT_QUOTES); ?>">
                                        <?= $ie->account_name; ?>
                                    </a>
                                </td>
                                <td class="text-right" style="text-align: right;"><?= number_format(abs($ie->total), 2) ?></td>
                            </tr>
                            <?php } ?>

                            <?php if($net_profit > 0){ ?>
                            <tr class="row-success">
                                <td>Net Profit</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($net_profit, 2) ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Right: Indirect Income & Net Loss -->
                <div class="pnl-col">
                    <table class="pnl-table">
                        <tbody>
                            <?php if($gross_profit > 0){ ?>
                            <tr class="row-success">
                                <td>Gross Profit b/f</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($gross_profit, 2) ?></td>
                            </tr>
                            <?php } ?>

                            <tr class="group-sub">
                                <td>Indirect Income</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($total_indirect_income, 2) ?></td>
                            </tr>
                            <?php foreach($indirect_income as$ii){ ?>
                            <tr>
                                <td class="indent-1">
                                    <a href="javascript:void(0);" 
                                       class="account-link view-drilldown" 
                                       data-account-id="<?= $ii->account_id; ?>" 
                                       data-account-name="<?= htmlspecialchars($ii->account_name, ENT_QUOTES); ?>">
                                        <?= $ii->account_name; ?>
                                    </a>
                                </td>
                                <td class="text-right" style="text-align: right;"><?= number_format($ii->total, 2) ?></td>
                            </tr>
                            <?php } ?>

                            <?php if($net_loss > 0){ ?>
                            <tr class="row-danger">
                                <td>Net Loss</td>
                                <td class="text-right" style="text-align: right;"><?= number_format($net_loss, 2) ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- INCOME SUMMARY -->
            <div class="pnl-summary">
                <div class="pnl-summary-col pnl-summary-left">
                    <span>Total</span>
                    <span><?= number_format($income_left_total, 2) ?></span>
                </div>
                <div class="pnl-summary-col">
                    <span>Total</span>
                    <span><?= number_format($income_right_total, 2) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Markup -->
<div class="modal fade" id="drilldownModal" tabindex="-1" role="dialog" aria-labelledby="drilldownModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="drilldownModalLabel">
                    Account Drilldown: <span id="modalAccountName" class="font-weight-bold"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="drilldownLoading" class="text-center my-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div id="drilldownContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Automatically submit form when date or branch changes
    $('.auto-trigger').on('change', function() {
        var fromDate = $('#from').val();
        var toDate   = $('#to').val();

        // Only submit if both dates are selected
        if (fromDate && toDate) {
            $('#main').submit();
        }
    });

    $(document).on('click', '.view-drilldown', function(e) {
        e.preventDefault();
        
        var accountId   = $(this).data('account-id');
        var accountName = $(this).data('account-name');
        var fromDate    = $('#from').val();
        var toDate      = $('#to').val();
        var branchId    = $('#branch_id').val();

        $('#modalAccountName').text(accountName);
        $('#drilldownContent').html('');
        $('#drilldownLoading').show();
        $('#drilldownModal').modal('show');

        $.ajax({
            url: '<?= base_url("index.php/Accounts/ajax_drilldown"); ?>',
            type: 'POST',
            data: {
                account_id: accountId,
                from: fromDate,
                to: toDate,
                branch_id: branchId,
                '<?= $this->security->get_csrf_token_name(); ?>': '<?=$this->security->get_csrf_hash(); ?>'
            },
            success: function(response) {
                $('#drilldownLoading').hide();
                $('#drilldownContent').html(response);
            },
            error: function() {
                $('#drilldownLoading').hide();
                $('#drilldownContent').html('<div class="alert alert-danger">Failed to load account transactions.</div>');
            }
        });
    });
});

function printProfitLoss() {
    window.print();
}

function exportProfitLoss() {
    var excelTable = `
        <table border="1">
            <thead>
                <tr>
                    <th colspan="4" style="text-align:center; font-size:16px; font-weight:bold; background-color:#2c3e50; color:#ffffff;">
                        PROFIT & LOSS ACCOUNT
                    </th>
                </tr>
                <tr>
                    <th colspan="4" style="text-align:center; background-color:#2c3e50; color:#ffffff;">
                        ${'<?= date("d-M-Y", strtotime($from)); ?>'} to ${'<?= date("d-M-Y", strtotime($to)); ?>'}
                    </th>
                </tr>
                <tr style="background-color:#edf2f7; font-weight:bold;">
                    <th>Cost of Sales (Debit)</th>
                    <th style="text-align:right;">Amount</th>
                    <th>Revenue / Income (Credit)</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <!-- Trading Section -->
                <tr>
                    <td><b>COST OF SALES TOTAL</b></td>
                    <td style="text-align:right;"><b><?= number_format($cost_of_sales, 2) ?></b></td>
                    <td>Sales Accounts</td>
                    <td style="text-align:right;"><?= number_format($total_sales, 2) ?></td>
                </tr>
                <?php 
                $max_trading_rows = max(count($purchase_accounts), count($sales_accounts));
                for ($i = 0; $i < $max_trading_rows; $i++) { 
                    $pa_name = isset($purchase_accounts[$i]) ? $purchase_accounts[$i]->account_name : '';
                    $pa_amt  = isset($purchase_accounts[$i]) ? number_format(abs($purchase_accounts[$i]->total), 2) : '';
                    $sa_name = isset($sales_accounts[$i]) ? $sales_accounts[$i]->account_name : '';
                    $sa_amt  = isset($sales_accounts[$i]) ? number_format($sales_accounts[$i]->total, 2) : '';
                ?>
                <tr>
                    <td style="padding-left:20px;"><?= $pa_name ?></td>
                    <td style="text-align:right;"><?= $pa_amt ?></td>
                    <td style="padding-left:20px;"><?= $sa_name ?></td>
                    <td style="text-align:right;"><?= $sa_amt ?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td>Direct Expenses</td>
                    <td style="text-align:right;"><?= number_format($total_direct_expense, 2) ?></td>
                    <td>Direct Income</td>
                    <td style="text-align:right;"><?= number_format($total_direct_income, 2) ?></td>
                </tr>
                <?php if($gross_loss > 0){ ?>
                <tr>
                    <td></td><td></td>
                    <td style="color:red; font-weight:bold;">Gross Loss c/o</td>
                    <td style="text-align:right; color:red; font-weight:bold;"><?= number_format($gross_loss, 2) ?></td>
                </tr>
                <?php } ?>
                <tr style="background-color:#e2e8f0; font-weight:bold;">
                    <td>Total</td>
                    <td style="text-align:right;"><?= number_format($trading_left_total, 2) ?></td>
                    <td>Total</td>
                    <td style="text-align:right;"><?= number_format($trading_right_total, 2) ?></td>
                </tr>

                <!-- Income Statement Section -->
                <?php if($gross_loss > 0){ ?>
                <tr>
                    <td style="color:red; font-weight:bold;">Gross Loss b/f</td>
                    <td style="text-align:right; color:red; font-weight:bold;"><?= number_format($gross_loss, 2) ?></td>
                    <td></td><td></td>
                </tr>
                <?php } ?>
                <tr>
                    <td>Indirect Expenses</td>
                    <td style="text-align:right;"><?= number_format($total_indirect_expense, 2) ?></td>
                    <td>Indirect Income</td>
                    <td style="text-align:right;"><?= number_format($total_indirect_income, 2) ?></td>
                </tr>
                <?php if($net_loss > 0){ ?>
                <tr>
                    <td></td><td></td>
                    <td style="color:red; font-weight:bold;">Net Loss</td>
                    <td style="text-align:right; color:red; font-weight:bold;"><?= number_format($net_loss, 2) ?></td>
                </tr>
                <?php } ?>
                <tr style="background-color:#e2e8f0; font-weight:bold;">
                    <td>Total</td>
                    <td style="text-align:right;"><?= number_format($income_left_total, 2) ?></td>
                    <td>Total</td>
                    <td style="text-align:right;"><?= number_format($income_right_total, 2) ?></td>
                </tr>
            </tbody>
        </table>`;

    var blob = new Blob(['\ufeff' + excelTable], { type: 'application/vnd.ms-excel' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = 'Profit_Loss_Statement_<?= $from ?>_to_<?= $to ?>.xls';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}
</script>