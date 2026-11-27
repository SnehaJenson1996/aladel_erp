<style>
/* Base print layout tweaks */
@media print {
    /* Hide everything in the body by default */
    body * {
        visibility: hidden;
    }

    /* Show only the report section and its children */
    #printable-report, #printable-report * {
        visibility: visible;
    }

    /* Position the report section at the top left of the page */
    #printable-report {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    /* Force background colors and borders to print properly */
    body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Remove card borders/shadows for a cleaner document look */
    .card {
        border: none !important;
        box-shadow: none !important;
    }

    /* Table styling optimizations for paper */
    .table-responsive {
        overflow: visible !important;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    th, td {
        border: 1px solid #333 !important;
        padding: 6px 8px !important;
        font-size: 12px !important;
    }

    thead th {
        background-color: #f2f2f2 !important;
        color: #000 !important;
    }

    tfoot td {
        background-color: #fafafa !important;
    }

    /* Hide specific non-printable elements */
    .d-print-none {
        display: none !important;
    }
}
</style>

<div class="container-fluid mt-4">
    <!-- Filter Form Card (Hidden during printing via d-print-none) -->
    <div class="card shadow-sm mb-4 d-print-none">
        <div class="card-body">
            <form method="GET" action="<?= site_url('Accounts/cost_center_report'); ?>">
                <div class="form-row align-items-end">
                    <div class="col-md-4">
                        <label for="cost_center_id">Cost Center <span class="text-danger">*</span></label>
                        <select class="form-control" name="cost_center_id" id="cost_center_id" required>
                            <option value="">-- Select Cost Center --</option>
                            <?php foreach($cost_centers as $cc): ?>
                                <option value="<?= $cc->cost_center_id; ?>" <?= ($selected_cost_center == $cc->cost_center_id) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($cc->cost_center_code . ' - ' . $cc->cost_center_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="from_date">From Date</label>
                        <input type="date" class="form-control" name="from_date" id="from_date" value="<?= $from_date; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label for="to_date">To Date</label>
                        <input type="date" class="form-control" name="to_date" id="to_date" value="<?= $to_date; ?>" required>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Generate</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Data Section (Targeted for Print) -->
    <?php if(!empty($selected_cost_center)): ?>
        <div class="card shadow-sm" id="printable-report">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 text-dark">
                        Statement for: 
                        <strong>
                            <?= !empty($report_data) ? htmlspecialchars($report_data[0]->cost_center_name) : 'Selected Cost Center'; ?>
                        </strong>
                    </h5>
                    <small class="text-muted">
                        Period: <?= date('d-m-Y', strtotime($from_date)); ?> to <?= date('d-m-Y', strtotime($to_date)); ?>
                    </small>
                </div>
                <button onclick="window.print()" class="btn btn-sm btn-secondary d-print-none">
                    <i class="fa fa-print"></i> Print
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th width="5%">#</th>
                                <th width="12%">Date</th>
                                <th width="15%">Voucher No</th>
                                <th>Account Name</th>
                                <th>Narration / Remarks</th>
                                <th width="12%" class="text-right">Debit (AED)</th>
                                <th width="12%" class="text-right">Credit (AED)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_debit = 0;
                            $total_credit = 0;
                            if(!empty($report_data)): 
                                foreach($report_data as $index => $row): 
                                    $dr_amount = isset($row->debit_amount) ? $row->debit_amount : 0;
                                    $cr_amount = isset($row->credit_amount) ? $row->credit_amount : 0;
                                    $total_debit += $dr_amount;
                                    $total_credit += $cr_amount;
                            ?>
                                <tr>
                                    <td><?= $index + 1; ?></td>
                                    <td><?= date('d-m-Y', strtotime($row->voucher_date)); ?></td>
                                    <td><?= htmlspecialchars($row->voucher_code); ?></td>
                                    <td><?= htmlspecialchars($row->account_name); ?></td>
                                    <td><?= htmlspecialchars($row->narration); ?></td>
                                    <td class="text-right"><?= number_format($dr_amount, 2); ?></td>
                                    <td class="text-right"><?= number_format($cr_amount, 2); ?></td>
                                </tr>
                            <?php 
                                endforeach; 
                            else: 
                            ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No transactions found for the selected date range.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <?php if(!empty($report_data)): ?>
                        <tfoot class="thead-light font-weight-bold">
                            <tr>
                                <td colspan="5" class="text-right">Total:</td>
                                <td class="text-right"><?= number_format($total_debit, 2); ?></td>
                                <td class="text-right"><?= number_format($total_credit, 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-right">Net Balance:</td>
                                <td colspan="2" class="text-center">
                                    <?= number_format(abs($total_debit - $total_credit), 2); ?> 
                                    <?= ($total_debit >= $total_credit) ? 'Dr' : 'Cr'; ?>
                                </td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>