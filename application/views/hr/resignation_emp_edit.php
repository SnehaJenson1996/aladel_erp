<div class="x_panel">
  <!-- <div class="x_title">
    <h2>Employee Resignation</h2>
    <div class="clearfix"></div>
  </div> -->

  <div class="x_content">
   <?php $row = $record; ?>

    <form id="main" method="post" 
          action="<?php echo base_url('index.php/Hr/update_emp_resignation'); ?>" 
          enctype="multipart/form-data" 
          autocomplete="off" 
          onsubmit="return check_duplicate_exist();">

      <div class="form-horizontal form-label-left">

        <!-- Employee Name -->
        <div class="form-group row">
          <label class="control-label col-md-3 col-sm-3 col-xs-12">Employee Name:</label>
          <div class="col-md-6 col-sm-6 col-xs-12">
            <select name="employee_id" id="employee_id" class="form-control select2" required>
      <option value="">Select Employee</option>

      <?php foreach($user_records as $emp): ?>
       <option value="<?= $emp->employee_id ?>"
                                <?= ($emp->employee_id == $row->employee_id) ? 'selected' : '' ?>>
                                <?= $emp->user_code . ' - ' . $emp->employee_name ?>
                            </option>
      <?php endforeach; ?>

    </select>
          </div>
        </div>

        <!-- Resignation Code -->
        <div class="form-group row">
          <label class="control-label col-md-3 col-sm-3 col-xs-12">Resignation Code:</label>
          <div class="col-md-6 col-sm-6 col-xs-12">
            <input type="text" name="ra_code" class="form-control" value="<?php echo $row->resign_code; ?>" readonly>
          </div>
        </div>

       <!-- Resignation Date -->
<div class="form-group row">
    <label class="control-label col-md-3 col-sm-3 col-xs-12">Resignation Date: <span class="text-danger">*</span></label>

    <div class="col-md-6 col-sm-6 col-xs-12">

            <input type="date"
                   class="form-control"
                   name="resignation_date"
                   value="<?= $row->resignation_date ?? ''; ?>">


        </div>
    </div>


<!-- Last Working Date -->
<div class="form-group row">
    <label class="control-label col-md-3 col-sm-3 col-xs-12">Effective Last Working Date: <span class="text-danger">*</span></label>

    <div class="col-md-6 col-sm-6 col-xs-12">
        

            <input type="date"
                   class="form-control"
                   name="last_working_date"
                   value="<?= $row->last_working_date ?? ''; ?>">

    </div>
</div>

        <!-- Notice Period -->
        <div class="form-group row">
          <label class="control-label col-md-3 col-sm-3 col-xs-12">Notice Period (Days):</label>
          <div class="col-md-6 col-sm-6 col-xs-12">
            <input type="text" class="form-control" name="notice_days" value="<?php echo $row->notice_days; ?>">
          </div>
        </div>

        <!-- Reason -->
        <div class="form-group row">
          <label class="control-label col-md-3 col-sm-3 col-xs-12">Resignation Reason:</label>
          <div class="col-md-6 col-sm-6 col-xs-12">
            <textarea class="form-control" name="reason" rows="3"><?php echo $row->reason; ?></textarea>
          </div>
        </div>

        <!-- Documents Upload -->
       <div class="form-group row">
    <label class="control-label col-md-3 col-sm-3 col-xs-12">
        Upload Documents <small>(jpeg, jpg, png, doc, pdf)</small>:
    </label>

    <div class="col-md-8 col-sm-8 col-xs-12">

        <table class="table table-bordered table-hover" id="tab_logic">
            <thead>
                <tr>
                    <th>#</th>
                    <th>File</th>
                    <th>Document Type</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <!-- Existing files -->
                <?php if (!empty($file_records)) {
                    $i = 0;
                    foreach ($file_records as $k) {
                        $i++; ?>
                        <tr>
                            <td><?php echo $i; ?></td>

                            <td>
                                <a href="<?php echo base_url('public/uploaded_documents/' . $k->document_path); ?>" download>
                                    View File
                                </a>
                            </td>

                            <td><?php echo $k->document_name; ?></td>

                            <td>
    <a href="javascript:void(0);" 
       onclick="delete_doc(<?php echo $k->doc_id; ?>)" 
       class="btn btn-danger btn-sm">
        <i class="fa fa-trash"></i>
    </a>
</td>
                           
                        </tr>
                <?php }
                } ?>

                <!-- New file row -->
                <tr id="addr0" class="doc-row">
                    <td>1</td>

                    <td>
                        <input class="form-control" type="file" name="documents_res[]" accept=".jpeg,.jpg,.png,.doc,.pdf">
                    </td>

                    <td>
                        <select class="form-control" name="document_types[]">
                            <option value="">Select Type</option>
                            <option>Resignation Letter</option>
                            <option>Resignation Form</option>
                            <option>MOHRE Cancellation Paper</option>
                            <option>Clearance Paper</option>
                            <option>Final Settlement Letter</option>
                            <option>Labor Cancellation</option>
                            <option>Visa Cancellation</option>
                            <option>Other</option>
                        </select>
                    </td>

                    <td>
                        <button type="button" title="Add" class="btn btn-sm btn-success add-doc-row"><i class="fa fa-plus"></i></button>
                                    <button type="button" title="Delete" class="btn btn-sm btn-danger delete-doc-row"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>

            </tbody>
        </table>

    </div>
</div>
        <!-- Submit -->
        <div class="ln_solid"></div>
        <div class="form-group">
          <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
            <input type="hidden" name="id" value="<?php echo $row->resig_id; ?>">
            <button type="submit" class="btn btn-success">Update Resignation</button>
            <a href="<?php echo base_url('index.php/Hr/view_emp_resignation_list'); ?>" class="btn btn-secondary">Cancel</a>
          </div>
        </div>

      </div>
    </form>
    
  </div>
</div>

<script>
    $(document).ready(function() {
        // every row carries its own add and delete buttons
    $('#tab_logic').on('click', '.add-doc-row', function() {
        var $row = $(this).closest('tr').clone();
        $row.removeAttr('id').find('input, select').removeAttr('id').val('');
        $('#tab_logic tbody').append($row);
        renumber();
    }).on('click', '.delete-doc-row', function() {
        var $row = $(this).closest('tr');
        if ($('#tab_logic tr.doc-row').length > 1) {
            $row.remove();
        } else {
            $row.find('input, select').val(''); // keep one row, just empty it
        }
        renumber();
    });
    renumber();
    function renumber() {
        $('#tab_logic tbody tr').each(function(i) {
            $(this).children('td:first').text(i + 1);
        });
    }
    });

function delete_doc(doc_id) {

    if (confirm("Are you sure you want to delete this file?")) {

        $.ajax({
            url: "<?php echo base_url('index.php/Hr/delete_resignation_document'); ?>",
            type: "POST",
            data: { doc_id: doc_id },
            success: function (res) {
                location.reload();
            }
        });

    }
}
</script>
<?php $this->load->view('includes/resignation_form_rules'); ?>
<?php $this->load->view('includes/duplicate_check', array('dup_form' => '#main', 'dup_type' => 'resignation', 'dup_id' => $record->resig_id)); ?>
