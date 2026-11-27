<?php
$eq   = $equipment;
$sel  = function ($a, $b) { return $a == $b ? 'selected' : ''; };
?>
<div class="x_panel">
  <div class="x_content">
    <?php if ($this->session->flashdata('error')) { ?>
      <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php } ?>

    <form method="post" action="<?php echo base_url('index.php/AMC/ppm_checklist_save'); ?>" autocomplete="off">
      <input type="hidden" name="id" value="<?php echo $eq ? $eq->id : 0; ?>">

      <div class="form-group row">
        <label class="col-sm-2 col-form-label">Equipment Type <span style="color:red;">*</span></label>
        <div class="col-sm-4">
          <textarea class="form-control title-box" rows="1" style="resize:vertical; overflow:hidden;" required name="equipment_name" maxlength="500" placeholder="e.g. Sliding Door"><?php echo $eq ? htmlspecialchars($eq->equipment_name) : ''; ?></textarea>
        </div>
        <label class="col-sm-2 col-form-label">Status</label>
        <div class="col-sm-2">
          <select class="form-control" name="status">
            <option value="Active"   <?php echo $sel($eq->status ?? 'Active', 'Active'); ?>>Active</option>
            <option value="Inactive" <?php echo $sel($eq->status ?? '', 'Inactive'); ?>>Inactive</option>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-2 col-form-label">Report Title <span style="color:red;">*</span></label>
        <div class="col-sm-8">
          <textarea class="form-control title-box" rows="1" style="resize:vertical; overflow:hidden;" required name="report_title" placeholder="e.g. Sliding Doors - PPM Check List"><?php echo $eq ? htmlspecialchars($eq->report_title) : ''; ?></textarea>
        </div>
      </div>

      <h5>Checklist Activities</h5>
      <div class="table-responsive">
        <table class="table table-bordered" id="cl_table">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th>Activity</th>
              <th style="width:160px;">Frequency</th>
              <th style="width:110px;">Status</th>
              <th style="width:130px;">Action</th>
            </tr>
          </thead>
          <tbody id="cl_body">
            <?php foreach ($items as $it) { ?>
            <tr>
              <td class="sr"></td>
              <td>
                <input type="hidden" name="item_id[]" value="<?php echo $it->id; ?>">
                <input type="text" class="form-control" name="activity[]" value="<?php echo htmlspecialchars($it->activity); ?>">
              </td>
              <td>
                <select class="form-control" name="frequency[]">
                  <option <?php echo $sel($it->frequency, 'Every Visit'); ?>>Every Visit</option>
                  <option <?php echo $sel($it->frequency, 'Annual'); ?>>Annual</option>
                  <option <?php echo $sel($it->frequency, 'Half Yearly'); ?>>Half Yearly</option>
                  <option <?php echo $sel($it->frequency, 'Quarterly'); ?>>Quarterly</option>
                </select>
              </td>
              <td>
                <select class="form-control" name="item_status[]">
                  <option <?php echo $sel($it->status, 'Active'); ?>>Active</option>
                  <option <?php echo $sel($it->status, 'Inactive'); ?>>Inactive</option>
                </select>
              </td>
              <td>
                <button type="button" class="btn btn-danger btn-xs" onclick="delRow(this)"><i class="fa fa-trash"></i></button>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <button type="button" class="btn btn-info btn-sm" onclick="addRow()"><i class="fa fa-plus"></i> Add Row</button>
      <hr>
      <button type="submit" class="btn btn-success"><?php echo $eq ? 'Update' : 'Save'; ?></button>
      <a href="<?php echo base_url('index.php/AMC/ppm_checklist_list'); ?>" class="btn btn-default">Cancel</a>
    </form>
  </div>
</div>

<script>
// title boxes wrap and grow so the whole text stays visible; a title is a single line of text
function growTitle(t) { t.style.height = 'auto'; t.style.height = (t.scrollHeight + 2) + 'px'; }
$(document).on('keydown', '.title-box', function (e) { if (e.key === 'Enter') e.preventDefault(); });
$(document).on('input', '.title-box', function () {
  if (/[
]/.test(this.value)) this.value = this.value.replace(/[
]+/g, ' ');
  growTitle(this);
});
$(window).on('load resize', function () { $('.title-box').each(function () { growTitle(this); }); });

function renumber() {
  $('#cl_body tr').each(function (i) { $(this).find('.sr').text(i + 1); });
}
function addRow() {
  $('#cl_body').append(
    '<tr><td class="sr"></td>' +
    '<td><input type="hidden" name="item_id[]" value="0">' +
    '<input type="text" class="form-control" name="activity[]"></td>' +
    '<td><select class="form-control" name="frequency[]"><option>Every Visit</option><option>Annual</option><option>Half Yearly</option><option>Quarterly</option></select></td>' +
    '<td><select class="form-control" name="item_status[]"><option>Active</option><option>Inactive</option></select></td>' +
    '<td><button type="button" class="btn btn-default btn-xs" onclick="moveRow(this,-1)"><i class="fa fa-arrow-up"></i></button> ' +
    '<button type="button" class="btn btn-default btn-xs" onclick="moveRow(this,1)"><i class="fa fa-arrow-down"></i></button> ' +
    '<button type="button" class="btn btn-danger btn-xs" onclick="delRow(this)"><i class="fa fa-trash"></i></button></td></tr>'
  );
  renumber();
}
function delRow(btn) { $(btn).closest('tr').remove(); renumber(); }
function moveRow(btn, dir) {
  var tr = $(btn).closest('tr');
  if (dir < 0) tr.prev().before(tr); else tr.next().after(tr);
  renumber();
}
$(function () { if ($('#cl_body tr').length === 0) addRow(); else renumber(); });
</script>
