<table class="table table-striped table-bordered table-sm">
    <thead>
        <tr>
            <th>Date</th>
            <th>Voucher No</th>
            <th>Particulars</th>
            <th class="text-right">Debit</th>
            <th class="text-right">Credit</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($transactions)): ?>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?php echo date('d-m-Y', strtotime($t->date)); ?></td>
                    <td><?php echo $t->vcode; ?></td>
                    <td><?php echo $t->narration ?? $t->ledger_name; ?></td>
                    <td align="right"><?php echo ($t->drcr_type == 'Dr') ? number_format($t->amount, 2) : '-'; ?></td>
                    <td align="right"><?php echo ($t->drcr_type == 'Cr') ? number_format($t->amount, 2) : '-'; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">No transactions found for this period.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>