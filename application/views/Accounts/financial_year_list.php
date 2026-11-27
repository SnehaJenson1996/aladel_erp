<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="m-0 text-primary"><i class="fa fa-calendar me-2"></i>Financial Year Periods</h4>
            <small class="text-muted">Manage company accounting periods and period locking (Tally Style)</small>
        </div>
        <a href="<?php echo site_url('Accounts/view_financial_year_form'); ?>" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i>New Financial Year
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 20%;">Branch</th>
                            <th style="width: 20%;">FY Name</th>
                            <th style="width: 25%;">Period Range</th>
                            <th style="width: 15%;" class="text-center">Status</th>
                            <th style="width: 10%;" class="text-center">Lock (Tally)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($year_records)): ?>
                            <?php foreach ($year_records as $fy): ?>
                                <tr>
                                    <td>#<?php echo $fy->id; ?></td>
                                    <td><strong><?php echo !empty($fy->branch_name) ? htmlspecialchars($fy->branch_name) : 'All Branches / Default'; ?></strong></td>
                                    <td><span class="badge bg-secondary fs-6"><?php echo htmlspecialchars($fy->fy_name); ?></span></td>
                                    <td>
                                        <i class="fa fa-calendar-alt text-muted me-1"></i>
                                        <?php echo date('d M Y', strtotime($fy->start_date)); ?> 
                                        &nbsp;→&nbsp; 
                                        <?php echo date('d M Y', strtotime($fy->end_date)); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($fy->status === 'closed'): ?>
                                            <span class="badge bg-danger"><i class="fa fa-lock me-1"></i>Closed</span>
                                        <?php else: ?>
                                            <span class="badge bg-success"><i class="fa fa-lock-open me-1"></i>Open</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="fy_switch_<?php echo $fy->id; ?>" 
                                                   <?php echo ($fy->status === 'closed') ? 'checked' : ''; ?>
                                                   onchange="toggleFYLock(<?php echo $fy->id; ?>, this.checked)">
                                            <label class="form-check-label small" for="fy_switch_<?php echo $fy->id; ?>">
                                                <?php echo ($fy->status === 'closed') ? 'Unlock' : 'Lock'; ?>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No financial years configured yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFYLock(id, is_checked) {
    var statusVal = is_checked ? 'closed' : 'open';
    var actionText = is_checked ? 'lock this period? Users will not be able to create or edit entries in this period.' : 'unlock this period?';
    
    if (!confirm('Are you sure you want to ' + actionText)) {
        $('#fy_switch_' + id).prop('checked', !is_checked);
        return;
    }

    $.ajax({
        url: "<?php echo site_url('Accounts/toggle_financial_year_status'); ?>",
        type: "POST",
        data: { fy_id: id, status: statusVal },
        dataType: "json",
        success: function(res) {
            if (res.status) {
                if (res.message) alert(res.message);
                location.reload();
            } else {
                alert(res.message || 'Error updating period lock status.');
                $('#fy_switch_' + id).prop('checked', !is_checked);
            }
        }
    });
}
</script>