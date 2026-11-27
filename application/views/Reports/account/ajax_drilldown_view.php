<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover table-sm mb-0">
        <thead class="thead-dark">
            <tr>
                <th width="15%">Date</th>
                <th width="18%">Voucher Code</th>
                <th width="10%">Type</th>
                <th width="27%">Ledger Name</th>
                <th width="15%" class="text-right">Debit</th>
                <th width="15%" class="text-right">Credit</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_debit  = 0;
            $total_credit = 0;

            if (!empty($transactions)): 
                foreach ($transactions as $row): 
                    // Process amounts based on drcr_type or signed amount
                    $is_debit = (strtolower($row->drcr_type) === 'dr' || $row->amount > 0);
                    $debit_val  = $is_debit ? abs($row->amount) : 0;
                    $credit_val = !$is_debit ? abs($row->amount) : 0;

                    $total_debit  += $debit_val;
                    $total_credit += $credit_val;
            ?>
                <tr>
                    <td><?= date('d-M-Y H:i', strtotime($row->date)); ?></td>
                    <td><strong><?= $row->vcode; ?></strong></td>
                    <td><span class="badge badge-info"><?= $row->vtype; ?></span></td>
                    <td><?= $row->ledger_name; ?></td>
                    <td class="text-right">
                        <?= ($debit_val > 0) ? number_format($debit_val, 2) : '-'; ?>
                    </td>
                    <td class="text-right">
                        <?= ($credit_val > 0) ? number_format($credit_val, 2) : '-'; ?>
                    </td>
                </tr>
            <?php 
                endforeach; 
            else: 
            ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">
                        <em>No ledger transactions found for the selected period.</em>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($transactions)): ?>
        <tfoot class="bg-light font-weight-bold">
            <tr>
                <td colspan="4" class="text-right">Total Period Movements:</td>
                <td class="text-right text-success"><?= number_format($total_debit, 2); ?></td>
                <td class="text-right text-danger"><?= number_format($total_credit, 2); ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right">Net Balance:</td>
                <td colspan="2" class="text-right">
                    <?php 
                    $net_balance = $total_debit - $total_credit;
                    echo number_format(abs($net_balance), 2) . ' ' . ($net_balance >= 0 ? 'Dr' : 'Cr');
                    ?>
                </td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</div>