<?php ini_set('display_errors', 1); error_reporting(E_ALL); ?>
<?php $this->load->helper('form'); ?>

<div class="x_panel">
    <div class="x_content">
        <!-- Filter Form -->
        <form class="form-horizontal" action="<?= base_url('index.php/accounts/trial_balance') ?>" method="post">
            <div class="form-group row align-items-center mb-3">
                <label class="col-md-1 col-form-label">From</label>
                <div class="col-md-3">
                    <input type="date" class="form-control" name="from_date" id="from_date" value="<?= htmlspecialchars($from_date ?? '') ?>" required>
                </div>

                <label class="col-md-1 col-form-label">To</label>
                <div class="col-md-3">
                    <input type="date" class="form-control" name="to_date" id="to_date" value="<?= htmlspecialchars($to_date ?? '') ?>" required>
                </div>

                <label class="col-md-1 col-form-label">Branch</label>
                <div class="col-md-2">
                    <select name="branch_id" id="branch_id" class="form-control">
                        <option value="">All Branches</option>
                        <?php if (!empty($branch_list)): ?>
                            <?php foreach ($branch_list as $branch): ?>
                                <option value="<?= $branch->branch_id ?>" <?= (isset($branch_id) && $branch_id == $branch->branch_id) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($branch->branch_name) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm">View</button>
                </div>
            </div>
        </form>

        <!-- Print & Export -->
        <div class="d-flex mb-3 gap-2">
            <form method="post" action="<?= base_url('index.php/accounts/trial_balance_export') ?>">
                <input type="hidden" name="from_date" value="<?= htmlspecialchars($from_date ?? '') ?>" />
                <input type="hidden" name="to_date" value="<?= htmlspecialchars($to_date ?? '') ?>" />
                <input type="hidden" name="branch_id" value="<?= htmlspecialchars($branch_id ?? '') ?>" />
                <button type="submit" class="btn btn-success btn-sm">Export to Excel</button>
            </form>
        </div>

        <!-- Trial Balance Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm" style="font-size:12px;">
                <thead class="table-dark text-center">
                    <tr>
                        <th rowspan="2" class="align-middle">Particulars</th>
                        <th colspan="2">Opening Balance</th>
                        <th colspan="2">Transactions</th>
                        <th colspan="2">Closing Balance</th>
                    </tr>
                    <tr>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Debit</th>
                        <th>Credit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (!empty($trial_data)): 
                        $grouped = [];
                        foreach ($trial_data as $row) {
                            $group_name = !empty($row['group_name']) ? $row['group_name'] : 'General Accounts';
                            $grouped[$group_name][] = $row;
                        }

                        $grand_op_dr = 0; $grand_op_cr = 0;
                        $grand_tr_dr = 0; $grand_tr_cr = 0;
                        $grand_cl_dr = 0; $grand_cl_cr = 0;

                        foreach ($grouped as $group_name => $rows):
                            $grp_op_dr = 0; $grp_op_cr = 0;
                            $grp_tr_dr = 0; $grp_tr_cr = 0;
                            $grp_cl_dr = 0; $grp_cl_cr = 0;
                            ?>

                            <!-- Group Header -->
                            <tr class="table-secondary font-weight-bold">
                                <td colspan="7"><strong><?= htmlspecialchars($group_name) ?></strong></td>
                            </tr>

                            <?php foreach ($rows as $row): 
                                $op = (float)($row['opening_balance'] ?? 0);
                                $op_dr = ($op > 0) ? $op : 0;
                                $op_cr = ($op < 0) ? abs($op) : 0;

                                $tr_dr = (float)($row['period_debit'] ?? 0);
                                $tr_cr = (float)($row['period_credit'] ?? 0);

                                $net_closing = $op + $tr_dr - $tr_cr;
                                $cl_dr = ($net_closing > 0) ? $net_closing : 0;
                                $cl_cr = ($net_closing < 0) ? abs($net_closing) : 0;

                                $grp_op_dr += $op_dr; $grp_op_cr += $op_cr;
                                $grp_tr_dr += $tr_dr; $grp_tr_cr += $tr_cr;
                                $grp_cl_dr += $cl_dr; $grp_cl_cr += $cl_cr;
                                ?>
                                <tr>
                                    <td style="padding-left: 25px;">
                                        <!-- Clickable Drilldown Link -->
                                        <a href="javascript:void(0);" 
                                           class="view-drilldown text-primary font-weight-bold" 
                                           data-account-id="<?= $row['account_id'] ?? ''; ?>" 
                                           data-account-name="<?= htmlspecialchars($row['account_name'] ?? '', ENT_QUOTES); ?>">
                                            <?= htmlspecialchars($row['account_name'] ?? '') ?>
                                        </a>
                                    </td>
                                    <td class="text-right"><?= $op_dr ? number_format($op_dr, 2) : '-' ?></td>
                                    <td class="text-right"><?= $op_cr ? number_format($op_cr, 2) : '-' ?></td>
                                    <td class="text-right"><?= $tr_dr ? number_format($tr_dr, 2) : '-' ?></td>
                                    <td class="text-right"><?= $tr_cr ? number_format($tr_cr, 2) : '-' ?></td>
                                    <td class="text-right"><?= $cl_dr ? number_format($cl_dr, 2) : '-' ?></td>
                                    <td class="text-right"><?= $cl_cr ? number_format($cl_cr, 2) : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Group Total -->
                            <tr class="font-weight-bold bg-light">
                                <td><em>Total for <?= htmlspecialchars($group_name) ?></em></td>
                                <td class="text-right"><?= number_format($grp_op_dr, 2) ?></td>
                                <td class="text-right"><?= number_format($grp_op_cr, 2) ?></td>
                                <td class="text-right"><?= number_format($grp_tr_dr, 2) ?></td>
                                <td class="text-right"><?= number_format($grp_tr_cr, 2) ?></td>
                                <td class="text-right"><?= number_format($grp_cl_dr, 2) ?></td>
                                <td class="text-right"><?= number_format($grp_cl_cr, 2) ?></td>
                            </tr>

                            <?php 
                            $grand_op_dr += $grp_op_dr; $grand_op_cr += $grp_op_cr;
                            $grand_tr_dr += $grp_tr_dr; $grand_tr_cr += $grp_tr_cr;
                            $grand_cl_dr += $grp_cl_dr; $grand_cl_cr += $grp_cl_cr;
                        endforeach; 
                        ?>

                        <!-- Grand Total -->
                        <tr class="table-dark font-weight-bold text-white">
                            <td>Grand Total</td>
                            <td class="text-right"><?= number_format($grand_op_dr, 2) ?></td>
                            <td class="text-right"><?= number_format($grand_op_cr, 2) ?></td>
                            <td class="text-right"><?= number_format($grand_tr_dr, 2) ?></td>
                            <td class="text-right"><?= number_format($grand_tr_cr, 2) ?></td>
                            <td class="text-right"><?= number_format($grand_cl_dr, 2) ?></td>
                            <td class="text-right"><?= number_format($grand_cl_cr, 2) ?></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No transaction data available for the selected period.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Drilldown Modal Container -->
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
                <div id="drilldownLoading" class="text-center my-4" style="display:none;">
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

<!-- JavaScript AJAX Drilldown Handler -->
<script>
$(document).ready(function() {
    $('.view-drilldown').on('click', function(e) {
        e.preventDefault();

        var accountId   = $(this).data('account-id');
        var accountName = $(this).data('account-name');
        var fromDate    = $('#from_date').val();
        var toDate      = $('#to_date').val();
        var branchId    = $('#branch_id').val();

        $('#modalAccountName').text(accountName);
        $('#drilldownContent').html('');
        $('#drilldownLoading').show();
        $('#drilldownModal').modal('show');

        $.ajax({
            url: '<?= base_url("index.php/accounts/ajax_drilldown"); ?>',
            type: 'POST',
            data: {
                account_id: accountId,
                from: fromDate,
                to: toDate,
                branch_id: branchId,
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
            },
            success: function(response) {
                $('#drilldownLoading').hide();
                $('#drilldownContent').html(response);
            },
            error: function() {
                $('#drilldownLoading').hide();
                $('#drilldownContent').html('<div class="alert alert-danger">Failed to fetch drilldown transactions.</div>');
            }
        });
    });
});
</script>