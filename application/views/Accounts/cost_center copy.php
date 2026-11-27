
<div class="container mt-4">
    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success'); ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Form Section -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0" id="formTitle"><i class="fa fa-plus-circle"></i> Add Cost Center</h5>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('Accounts/cost_center_save'); ?>" method="POST" id="costCenterForm">
                        <input type="hidden" name="cost_center_id" id="cost_center_id" value="<?= set_value('cost_center_id'); ?>">

                        <div class="form-group">
                            <label>Cost Center Code <span class="text-danger">*</span></label>
                            <input type="text" name="cost_center_code" id="cost_center_code" 
                                   class="form-control <?= form_error('cost_center_code') ? 'is-invalid' : ''; ?>" 
                                   value="<?= set_value('cost_center_code'); ?>" placeholder="e.g. CS003" required maxlength="50">
                            <div class="invalid-feedback"><?= strip_tags(form_error('cost_center_code')); ?></div>
                        </div>

                        <div class="form-group">
                            <label>Cost Center Name <span class="text-danger">*</span></label>
                            <input type="text" name="cost_center_name" id="cost_center_name" 
                                   class="form-control <?= form_error('cost_center_name') ? 'is-invalid' : ''; ?>" 
                                   value="<?= set_value('cost_center_name'); ?>" placeholder="e.g. Logistics" required maxlength="150">
                            <div class="invalid-feedback"><?= strip_tags(form_error('cost_center_name')); ?></div>
                        </div>

                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control">
                                <option value="active" <?= set_select('status', 'active', TRUE); ?>>Active</option>
                                <option value="inactive" <?= set_select('status', 'inactive'); ?>>Inactive</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success btn-block" id="saveBtn"><i class="fa fa-save"></i> Save</button>
                        <button type="button" class="btn btn-secondary btn-block mt-2" onclick="resetForm()"><i class="fa fa-undo"></i> Cancel / Reset</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-dark"><i class="fa fa-list"></i> Cost Center List</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="8%">#</th>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th width="15%">Status</th>
                                    <th width="15%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($cost_centers)): ?>
                                    <?php foreach($cost_centers as $index => $cc): ?>
                                        <tr>
                                            <td><?= $index + 1; ?></td>
                                            <td><strong><?= htmlspecialchars($cc->cost_center_code); ?></strong></td>
                                            <td><?= htmlspecialchars(ucwords($cc->cost_center_name)); ?></td>
                                            <td>
                                                <span class="badge badge-<?= $cc->status === 'active' ? 'success' : 'danger'; ?>">
                                                    <?= ucfirst($cc->status); ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-info" onclick="editCostCenter(<?= $cc->cost_center_id; ?>)">
                                                    <i class="fa fa-edit"></i> Edit
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No Cost Centers Found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editCostCenter(id) {
    $.ajax({
        url: '<?= site_url("Accounts/edit_cs/"); ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            $('#cost_center_id').val(data.cost_center_id);
            $('#cost_center_code').val(data.cost_center_code);
            $('#cost_center_name').val(data.cost_center_name);
            $('#status').val(data.status);

            $('#formTitle').html('<i class="fa fa-edit"></i> Edit Cost Center');
            $('#saveBtn').removeClass('btn-success').addClass('btn-primary').html('<i class="fa fa-sync"></i> Update');
            $('.form-control').removeClass('is-invalid');
        }
    });
}

function resetForm() {
    $('#cost_center_id').val('');
    $('#costCenterForm')[0].reset();
    $('#formTitle').html('<i class="fa fa-plus-circle"></i> Add Cost Center');
    $('#saveBtn').removeClass('btn-primary').addClass('btn-success').html('<i class="fa fa-save"></i> Save');
    $('.form-control').removeClass('is-invalid');
}
</script>

