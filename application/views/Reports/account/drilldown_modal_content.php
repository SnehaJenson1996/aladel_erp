<div class="table-responsive">
    <table class="table table-sm table-bordered table-striped">
        <thead>
            <tr class="bg-light">
                <th>Date</th>
                <th>Voucher No</th>
                <th>Type</th>
                
                <th class="text-right">Debit (Dr)</th>
                <th class="text-right">Credit (Cr)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transactions)): ?>
                <?php foreach ($transactions as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row->date)) ?></td>
                        <td><?= htmlspecialchars($row->vcode ?? '-') ?></td>
                        <td><?= ucfirst(htmlspecialchars($row->vtype ?? '-')) ?></td>
                        
                        <td class="text-right text-danger">
                            <?= strtolower($row->drcr_type) == 'dr' ? number_format($row->amount, 2) : '0.00' ?>
                        </td>
                        <td class="text-right text-success">
                            <?= strtolower($row->drcr_type) == 'cr' ? number_format($row->amount, 2) : '0.00' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No details found for this account.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>