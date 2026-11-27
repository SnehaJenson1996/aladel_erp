<?php
$page_name = $this->uri->segment(1) . '/' . $this->uri->segment(2);
?>

<div class="row">
  <div class="col-md-12 col-sm-12">
    <div class="x_panel">

      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <?= $this->session->flashdata('success'); ?>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <?= $this->session->flashdata('error'); ?>
        </div>
      <?php endif; ?>

      <div class="x_content">
        <table id="locationTable" class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Location Code</th>
              <th>Location Name</th>
              <th>Remark</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; foreach ($records as $row): ?>
              <tr>
                <th scope="row"><?= $i; ?></th>
                <td><?= $row->location_code; ?></td>
                <td><?= $row->location_name; ?></td>
                <td><?= $row->remark; ?></td>
                <td>
                  <?php if ($row->active == 1): ?>
                    <span class="label label-success">Active</span>
                  <?php else: ?>
                    <span class="label label-danger">Inactive</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if (!empty($can_edit)): ?><a href="<?= base_url(); ?>index.php/Setup/edit_location/<?= $row->location_id; ?>" title="Edit">
                    <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
                  </a><?php endif; ?>
                  &nbsp;&nbsp;&nbsp;&nbsp;
                  <?php if (!empty($can_delete)): ?><a href="javascript:void(0)"
                     onclick="confirmDeleteLocation(<?= $row->location_id ?>)"
                     title="Delete">
                    <span class="glyphicon glyphicon-trash"></span>
                  </a><?php endif; ?>
                </td>
              </tr>
            <?php $i++; endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
function confirmDeleteLocation(tid) {
    if (confirm("Are you sure you want to delete this location?")) {
        window.location.href = "<?= base_url('index.php/Setup/delete_location/' . ''); ?>" + tid;
    }
}

$(document).ready(function() {
    $('#locationTable').DataTable({
        "pageLength": 10
    });
});
</script>