<div class="x_panel">
  <div class="x_content">
    <style>
      /* long titles wrap onto more lines instead of being cut off */
      table.ppm_cl_table td { white-space:normal !important; overflow:visible !important; text-overflow:clip !important; word-break:break-word; overflow-wrap:anywhere; }
      table.ppm_cl_table td:nth-child(2), table.ppm_cl_table td:nth-child(3) { min-width:220px; }
      table.ppm_cl_table td:last-child { white-space:nowrap !important; }
    </style>
    <?php if ($this->session->flashdata('success')) { ?>
      <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php } if ($this->session->flashdata('error')) { ?>
      <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php } ?>

    <div style="margin-bottom:10px;">
      <a href="<?php echo base_url('index.php/AMC/ppm_checklist_add'); ?>" class="btn btn-primary btn-sm">
        <i class="fa fa-plus"></i> Add Equipment Checklist
      </a>
    </div>

    <div class="table-responsive">
      <table id="datatable" class="ppm_cl_table table table-striped">
        <thead>
          <tr>
            <th>Sr.no</th>
            <th>Equipment Type</th>
            <th>Report Title</th>
            <th>Checklist Items</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($records as $r) { ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><a href="<?php echo base_url('index.php/AMC/ppm_checklist_edit/'.$r->id); ?>"><?php echo htmlspecialchars($r->equipment_name); ?></a></td>
            <td><?php echo htmlspecialchars($r->report_title); ?></td>
            <td><?php echo (int)$r->item_count; ?></td>
            <td><?php echo $r->status; ?></td>
            <td>
              <a href="<?php echo base_url('index.php/AMC/ppm_checklist_edit/'.$r->id); ?>" title="Edit"><i class="fa fa-edit" style="color:#007bff;"></i></a>
              <a href="javascript:delChecklist(<?php echo $r->id; ?>)" title="Delete" style="margin-left:10px;"><i class="fa fa-trash" style="color:red;"></i></a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function delChecklist(id) {
  if (!confirm("Are you sure you want to delete this equipment checklist?")) return;
  $.post("<?php echo base_url('index.php/AMC/ppm_checklist_delete'); ?>", {id: id}, function (msg) {
    if (msg == 1) { alert("Record deleted"); window.location.href = window.location.pathname; }
    else { alert("Can't delete. Equipment type is already in use."); }
  });
}
$('.ppm_cl_table').DataTable({
  responsive: false, autoWidth: false, pageLength: 10,
  columnDefs: [{targets: -1, orderable: false, searchable: false}]
});
</script>
