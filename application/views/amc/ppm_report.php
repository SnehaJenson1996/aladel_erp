<?php
$h = function ($v) { return htmlspecialchars((string)$v); };
$d = function ($v) { return (!empty($v) && $v !== '0000-00-00') ? date('d-M-Y', strtotime($v)) : '-'; };
$total = 0;
foreach ($records as $r) $total += (float)$r->ppm_amt;
?>
<style>
  #ppm-visit-report td, #ppm-visit-report th { font-size:12px; color:#000; vertical-align:middle !important; }
</style>

<div class="x_panel">
  <div class="x_content">

    <form id="ppm-filter" action="<?php echo base_url('index.php/AMC/get_ppm_report'); ?>" method="post">
      <div class="row">
        <div class="col-md-2 col-sm-6 form-group">
          <label>Scheduled From</label>
          <input type="date" class="form-control" name="from" value="<?php echo $h($from); ?>" required>
        </div>
        <div class="col-md-2 col-sm-6 form-group">
          <label>Scheduled To</label>
          <input type="date" class="form-control" name="to" value="<?php echo $h($to); ?>" required>
        </div>
        <div class="col-md-3 col-sm-6 form-group">
          <label>Customer</label>
          <select class="form-control ppm-search" name="customer_id">
            <option value="">All Customers</option>
            <?php foreach ($customers as $c) { ?>
              <option value="<?php echo $c->customer_id; ?>" <?php echo $customer_id == $c->customer_id ? 'selected' : ''; ?>><?php echo $h($c->customer_name); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-3 col-sm-6 form-group">
          <label>Surveyor</label>
          <select class="form-control ppm-search" name="surveyor_id">
            <option value="">All Surveyors</option>
            <?php foreach ($surveyors as $s) { ?>
              <option value="<?php echo $s->employee_id; ?>" <?php echo $surveyor_id == $s->employee_id ? 'selected' : ''; ?>><?php echo $h($s->employee_name); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-2 col-sm-12 form-group">
          <label style="display:block;">&nbsp;</label>
          <button type="submit" class="btn btn-primary btn-sm">Go</button>
          <!-- prints exactly what the filters above select -->
          <button type="submit" class="btn btn-warning btn-sm" formtarget="_blank" formaction="<?php echo base_url('index.php/AMC/print_ppm_report'); ?>">Print</button>
        </div>
      </div>
    </form>

    <p><b><?php echo count($records); ?></b> visit(s) &nbsp;|&nbsp; Total amount: <b><?php echo number_format($total, 2); ?></b></p>

    <div class="table-responsive">
      <table id="ppm-visit-report" class="table table-bordered table-striped" style="width:100%;">
        <thead>
          <tr>
            <th>Sr</th><th>PPM Code</th><th>Visit</th><th>Customer</th><th>Project</th><th>Location</th>
            <th>Scheduled</th><th>Completed</th><th>Surveyor</th><th>Status</th><th>Amount</th>
            <th>Report No.</th><th>Invoice No.</th><th>Remarks</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($records as $r) { ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><a href="<?php echo base_url('index.php/AMC/edit_ppm/' . $r->ppm_id); ?>"><?php echo $h($r->ppm_code); ?></a></td>
            <td><?php echo $h($r->ppm_num); ?></td>
            <td><?php echo $h($r->customer_name); ?></td>
            <td><?php echo $h($r->project_name); ?></td>
            <td><?php echo $h($r->project_location); ?></td>
            <td data-order="<?php echo $h($r->ppm_sch_date); ?>"><?php echo $d($r->ppm_sch_date); ?></td>
            <td data-order="<?php echo $h($r->done_date); ?>"><?php echo $d($r->done_date); ?></td>
            <td><?php echo $h($r->surveyor ?: '-'); ?></td>
            <td><?php echo $h($r->ppm_status); ?></td>
            <td style="text-align:right;"><?php echo number_format((float)$r->ppm_amt, 2); ?></td>
            <td><?php echo $h($r->report_nos ?: '-'); ?></td>
            <td><?php echo $h($r->invoice_no ?: '-'); ?></td>
            <td><?php echo $h($r->ppm_remarks); ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
// Select2 and DataTables load after this view
window.addEventListener('load', function () {
  $('select.ppm-search').select2({ width: '100%' });
  $('#ppm-visit-report').DataTable({ pageLength: 25, order: [], autoWidth: false, language: { emptyTable: 'No PPM visits for these filters.' } });
});
</script>
