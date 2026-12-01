<?php
$base   = base_url('index.php/Ppm_portal/visit/' . $visit->ppm_master_id . '/' . rawurlencode($visit->ppm_num));
$e = function ($s) { return htmlspecialchars((string)$s); };
$locked = $visit->ppm_status === 'Finished';   // completed visits are view and print only

// PPM01 -> "1st Visit", PPM02 -> "2nd Visit" ...
$visit_no = (int)preg_replace('/\D/', '', (string)$visit->ppm_num);
$suffix = ($visit_no % 100 >= 11 && $visit_no % 100 <= 13) ? 'th' : (array(1 => 'st', 2 => 'nd', 3 => 'rd')[$visit_no % 10] ?? 'th');
$default_label = $visit_no ? $visit_no . $suffix . ' Visit' : (string)$visit->ppm_num;

// header values: saved report first, otherwise defaults from the visit / unit
$h = array(
  'report_no'   => $report_no,
  'title'       => $report->report_title ?? ($equipment->report_title ?? ''),
  'customer'    => $report->header_customer ?? $visit->customer_name,
  'visit_label' => ($report->visit_label ?? '') ?: $default_label,   // filled in for the technician, still editable
  'location'    => $report->location_reference ?? '',
  'brand'       => $report->brand_model ?? '',
  'staff'       => $report->tech_name ?? $tech_name,
);
?>
<style>
  .ppm-card label, .ppm-card h4, .ppm-card h5 { color:#000; font-weight:bold; }
  .ppm-card td, .ppm-card th { color:#000; font-size:13px; vertical-align:top !important; }
  .ppm-card textarea.cell, .ppm-card input.cell { width:100%; border:1px solid #ccc; padding:4px 6px; font-size:13px; background:#fff; }
  .ppm-card textarea.cell { resize:vertical; overflow:hidden; min-height:34px; }
  .row-notok { background:#fdecea; }
  .ppm-card .btn-draft { border:1px solid #6c757d !important; background:#fff !important; color:#333 !important; }
  table.ppm-grid { table-layout:fixed; width:100%; border-collapse:collapse; }
  table.ppm-grid th, table.ppm-grid td { border:1px solid #000; padding:4px; word-wrap:break-word; }
  table.ppm-grid th { text-align:center; background:#f2f2f2; }

  /* tablet: room for the result list and the delete button */
  @media screen and (min-width:768px) and (max-width:1199px) {
    #cl_table col:nth-child(1) { width:5% !important; }
    #cl_table col:nth-child(2) { width:29% !important; }
    #cl_table col:nth-child(3) { width:19% !important; }
    #cl_table col:nth-child(4), #cl_table col:nth-child(5) { width:20% !important; }
    #cl_table col:nth-child(6) { width:48px !important; }
    #cl_table .btn-danger { padding:6px 9px; margin:0; }
    #cl_table select { padding-left:4px; padding-right:2px; }
  }
  /* phone: one field per line, each checklist item and saved report as its own card */
  @media screen and (max-width:767px) {
    table.ppm-grid, table.ppm-grid tbody, table.ppm-grid tr, table.ppm-grid td { display:block; width:100% !important; box-sizing:border-box; }
    table.ppm-grid colgroup, table.ppm-grid thead, table.ppm-grid th { display:none; }
    /* the column headings are hidden when stacked, so say whose name and signature each box is */
    .sign-table td:nth-child(1):before { content:'AL ADEL ENGINEER'; display:block; font-weight:bold; background:#f2f2f2; padding:2px 4px; }
    .sign-table td:nth-child(2):before { content:'CUSTOMER'; display:block; font-weight:bold; background:#f2f2f2; padding:2px 4px; }
    .ppm-card input.cell, .ppm-card textarea.cell, .ppm-card select { font-size:16px !important; min-height:40px; } /* 16px stops iPhone zooming in */
    #cl_table tr { border:2px solid #555; margin-bottom:10px; }
    #cl_table td { border:0; }
    #cl_table td.sr { background:#f2f2f2; font-weight:bold; text-align:left !important; }
    #cl_table td.sr:before { content:'Item '; }
    #cl_table td:nth-child(2):before { content:'Activity'; font-weight:bold; }
    #cl_table td:nth-child(3):before { content:'Checked'; font-weight:bold; }
    #cl_table td:nth-child(4):before { content:'Observations'; font-weight:bold; }
    #cl_table td:nth-child(5):before { content:'Remarks'; font-weight:bold; }
    #cl_table td:nth-child(6) { text-align:right; }
    #cl_table .btn-danger:after { content:' Remove row'; font-family:Arial, sans-serif; }
    .ppm-reports, .ppm-reports tbody, .ppm-reports tr, .ppm-reports td { display:block; width:100%; }
    .ppm-reports thead { display:none; }
    .ppm-reports tr { border:1px solid #bbb; margin-bottom:8px; }
    .ppm-reports td[data-label]:before { content:attr(data-label) ': '; font-weight:bold; }
    .ppm-card .btn-success, .ppm-card .btn-draft, .ppm-card .btn-warning, .ppm-reports .btn { display:block; width:100%; margin:0 0 8px; padding:11px; }
  }
  table.ppm-grid { table-layout:fixed; width:100%; border-collapse:collapse; }
  table.ppm-grid th, table.ppm-grid td { border:1px solid #000; padding:4px; word-wrap:break-word; }
  table.ppm-grid th { text-align:center; background:#f2f2f2; }

  .print-val, .ppm-card tr.sign-row, .ppm-card .letterhead { display:none; }
  .letterhead { position:relative; text-align:center; color:#000; padding:0 90px; margin-bottom:8px; font-size:11px; line-height:1.6; }
  .letterhead .co-name { font-size:22px; font-weight:bold; text-decoration:underline; }
  .letterhead .co-logo { position:absolute; top:0; right:0; width:80px; height:96px; overflow:hidden; } /* crops the blurred strip under the logo */
  .letterhead .co-logo img { width:80px; display:block; }
  .ppm-card .sign-table td { vertical-align:middle !important; }
  .ppm-card .sign-val, .ppm-card .sign-table input.cell, .ppm-card .sign-table .print-val { color:#e00000; }
  .ppm-card .sign-table input.cell { width:75%; display:inline-block; }
  .sign-img { max-height:90px; max-width:100%; }

  @media print {
    .ppm-card tr.sign-row { display:table-row !important; }
    .ppm-card .letterhead { display:block !important; min-height:96px; }
    .ppm-card .sign-table .print-val { display:inline; }
    @page { size:A4; margin:10mm; }
    /* keep only the report: the dashboard wrappers around it caused a blank first page */
    .print-path { display:block !important; position:static !important; float:none !important; flex:none !important; width:100% !important; max-width:100% !important; min-width:0 !important; height:auto !important; min-height:0 !important; margin:0 !important; padding:0 !important; border:0 !important; overflow:visible !important; background:#fff !important; }
    .print-path > *:not(.print-path):not(.ppm-card) { display:none !important; }
    .no-print, .alert { display:none !important; }
    .ppm-card { display:block !important; float:none !important; border:0 !important; box-shadow:none !important; padding:0 3px !important; margin:0 !important; width:100% !important; box-sizing:border-box !important; }
    .ppm-card .x_content { float:none !important; padding:0 !important; margin:0 !important; }
    .ppm-card, .ppm-card td, .ppm-card th, .ppm-card b, .ppm-card .print-val { line-height:1.3 !important; }
    .ppm-card, .ppm-card td, .ppm-card th { font-size:11px; }
    .ppm-card p, .ppm-card p b { margin:0 0 6px; color:#000 !important; }
    /* fields are printed as plain text so nothing is clipped */
    .ppm-card form textarea, .ppm-card form input, .ppm-card form select { display:none !important; }
    .print-val { display:block; white-space:pre-wrap; word-wrap:break-word; min-height:14px; font-weight:normal; }
    p .print-val { display:inline; }
    table.ppm-grid { width:100% !important; border:1px solid #000 !important; }
    table.ppm-grid th, table.ppm-grid td { padding:3px 5px; }
    table.ppm-grid th, .row-notok { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    table.ppm-grid tr, .sign-table { page-break-inside:avoid; }
    .sign-space { height:100px; }
  }
</style>

<div class="x_panel ppm-card">
  <div class="x_content">
    <?php $this->load->view('ppm_portal/notify.php'); ?>

    <div class="no-print">
      <a href="<?php echo base_url('index.php/Ppm_portal/visits'); ?>" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Back to visits</a>
      <?php if ($equipment) { ?><button type="button" class="btn btn-default btn-sm" onclick="window.print()"><i class="fa fa-print"></i> Print</button><?php } ?>
      <div style="margin-top:12px;"><b><?php echo $e($visit->customer_name); ?></b> &mdash; <?php echo $e($visit->project_name); ?>
        &nbsp;|&nbsp; PPM: <?php echo $e($visit->ppm_code . ' / ' . $visit->ppm_num); ?>
        &nbsp;|&nbsp; Scheduled: <?php echo date('d-m-Y', strtotime($visit->ppm_sch_date)); ?></div>
      <hr>
    </div>

    <?php $has_reports = !empty($reports); $is_new = $equipment && !$report; ?>

    <div class="no-print">
      <?php if ($has_reports) { ?>
      <h5>Reports for this visit</h5>
      <table class="table table-bordered table-condensed ppm-reports">
        <thead><tr><th>Report No.</th><th>Equipment</th><th>Location</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($reports as $r) { ?>
          <tr <?php echo ($report && $report->id == $r->id) ? 'style="background:#eef6ff;"' : ''; ?>>
            <td data-label="Report No."><?php echo $e($r->report_no); ?></td>
            <td data-label="Equipment"><?php echo $e($r->equipment_name); ?></td>
            <td data-label="Location"><?php echo $e($r->location_reference); ?></td>
            <td data-label="Status"><?php echo $e($r->status); ?><?php echo $r->action_required ? ' <span style="color:#d9534f;">(action required)</span>' : ''; ?></td>
            <td><a class="btn btn-primary btn-xs" href="<?php echo $base . '?report=' . $r->id; ?>">Open</a></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      <?php } ?>

      <?php if (!$locked) { ?>
      <div class="form-group row">
        <label class="col-md-2">New Report &mdash; Equipment <span style="color:red;">*</span></label>
        <div class="col-md-6">
          <select class="form-control" id="equip_select">
            <option value="">-- Select the equipment you are attending --</option>
            <?php foreach ($equipment_types as $t) { ?>
              <option value="<?php echo $t->id; ?>" <?php echo ($is_new && $equipment->id == $t->id) ? 'selected' : ''; ?>><?php echo $e($t->equipment_name); ?></option>
            <?php } ?>
          </select>
          <small>Choosing the equipment loads its checklist. Add one report for each unit you service.</small>
        </div>
      </div>
      <?php } ?>

      <?php if ($visit->ppm_status !== 'Finished' && $has_reports) { ?>
      <form method="post" action="<?php echo base_url('index.php/Ppm_portal/finish'); ?>" onsubmit="var f = this; ppmConfirm('Are you sure you want to mark this visit as finished? Make sure every unit has a submitted report.', 'Yes, finish', function () { f.submit(); }); return false;" style="margin-bottom:10px;">
        <input type="hidden" name="ppm_master_id" value="<?php echo $visit->ppm_master_id; ?>">
        <input type="hidden" name="ppm_num" value="<?php echo $e($visit->ppm_num); ?>">
        <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-check"></i> Mark Visit Finished</button>
      </form>
      <?php } elseif ($visit->ppm_status === 'Finished') { ?>
        <div class="alert alert-success">This visit is completed. Its reports can be viewed and printed, but not edited.</div>
      <?php } ?>
    </div>

    <?php if ($equipment) { ?>
    <form method="post" action="<?php echo base_url('index.php/Ppm_portal/save'); ?>" id="ppmForm" autocomplete="off">
      <input type="hidden" name="ppm_master_id" value="<?php echo $visit->ppm_master_id; ?>">
      <input type="hidden" name="ppm_num" value="<?php echo $e($visit->ppm_num); ?>">
      <input type="hidden" name="report_id" value="<?php echo $report ? (int)$report->id : 0; ?>"><input type="hidden" name="equipment_type_id" value="<?php echo (int)$equipment->id; ?>">
      <input type="hidden" name="action" id="form_action" value="draft">
      <input type="hidden" name="form_token" value="<?php echo bin2hex(random_bytes(16)); ?>">

      <div class="letterhead">
        <div class="co-name">AL ADEL AUTOMATIC DOORS TR. L.L.C</div>
        <div>Tel: +971 6 5442460, Fax: +971 6 5442460, P.O Box: 34647, Office No. 213</div>
        <div>Al Husn Tower 1, King Faisal St. Al Majaz 1, Sharjah - UAE</div>
        <div>E-mail: info@adelautodoors.com &nbsp;|&nbsp; Website: www.adelautodoors.com</div>
        <div class="co-logo"><img src="<?php echo base_url('public/assets/images/adellogo.png'); ?>" alt="Al Adel logo"></div>
      </div>

      <p><b>PPM REPORT NO.:</b>
        <input type="text" class="cell" style="width:200px;display:inline-block;font-weight:bold;" name="report_no" value="<?php echo $e($h['report_no']); ?>">
        <?php echo $report ? '<small class="no-print">(' . $e($report->status) . ')</small>' : '<small class="no-print">(auto-generated; you may change it)</small>'; ?></p>

      <table class="ppm-grid" style="margin-bottom:0;">
        <tr><td colspan="4" style="text-align:center;">
          <textarea class="cell auto" rows="1" name="report_title" style="text-align:center;font-weight:bold;font-size:15px;"><?php echo $e($h['title']); ?></textarea></td></tr>
        <tr>
          <td colspan="2" style="width:50%;"><b>CUSTOMER NAME:</b><textarea class="cell auto" rows="1" name="header_customer"><?php echo $e($h['customer']); ?></textarea></td>
          <td style="width:25%;"><b>PPM VISIT:</b><textarea class="cell auto" rows="1" name="visit_label"><?php echo $e($h['visit_label']); ?></textarea></td>
          <td style="width:25%;"><b>DATE:</b><input type="date" class="cell" name="visit_date" value="<?php echo $e($report->visit_date ?? date('Y-m-d')); ?>"></td>
        </tr>
        <tr>
          <td colspan="2"><b>LOCATION REFERENCE:</b> <span class="no-print" style="color:red;">*</span><textarea class="cell auto" rows="1" name="location_reference"><?php echo $e($h['location']); ?></textarea></td>
          <td colspan="2"><b>STAFF NAME:</b><textarea class="cell auto" rows="1" name="tech_name"><?php echo $e($h['staff']); ?></textarea></td>
        </tr>
        <tr>
          <td colspan="2"><b>BRAND / MODEL:</b><textarea class="cell auto" rows="1" name="brand_model"><?php echo $e($h['brand']); ?></textarea></td>
          <td><b>TIME IN:</b> <span class="no-print" style="color:red;">*</span><input type="time" class="cell" name="time_in" value="<?php echo $e($report->time_in ?? ''); ?>"></td>
          <td><b>TIME OUT:</b> <span class="no-print" style="color:red;">*</span><input type="time" class="cell" name="time_out" value="<?php echo $e($report->time_out ?? ''); ?>"><div id="time_error" class="no-print" style="display:none; color:#d9534f; font-weight:bold;">Time Out must be later than Time In.</div></td>
        </tr>
      </table>

      <table class="ppm-grid" id="cl_table" style="margin-top:-1px;">
        <colgroup><col style="width:5%"><col style="width:33%"><col style="width:12%"><col style="width:23%"><col style="width:23%"><col class="no-print" style="width:4%"></colgroup>
        <thead>
          <tr><th>#</th><th>Activity</th><th>Checked</th><th>Observations</th><th>Remarks</th><th class="no-print"></th></tr>
        </thead>
        <tbody id="cl_body">
          <?php foreach ($rows as $row) { $res = $row->result === 'Not OK' ? 'Unchecked' : $row->result; // older reports ?>
          <tr class="<?php echo $res === 'Unchecked' ? 'row-notok' : ''; ?>">
            <td class="sr" style="text-align:center;"></td>
            <td><input type="hidden" name="row_item_id[]" value="<?php echo (int)$row->checklist_item_id; ?>">
                <textarea class="cell auto" rows="1" name="activity[]"><?php echo $e($row->activity); ?></textarea></td>
            <td>
              <select class="form-control res-sel" name="result[]">
                <option value="">-- Select --</option>
                <?php foreach (array('Checked', 'Unchecked', 'N/A') as $opt) { ?>
                  <option <?php echo $res === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                <?php } ?>
              </select>
            </td>
            <td><textarea class="cell auto" rows="1" name="observation[]"><?php echo $e($row->observation); ?></textarea></td>
            <td><textarea class="cell auto" rows="1" name="remarks[]"><?php echo $e($row->remarks); ?></textarea></td>
            <td class="no-print"><button type="button" class="btn btn-danger btn-xs" onclick="delRow(this)"><i class="fa fa-trash"></i></button></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      <?php if (!$locked) { ?><div class="no-print" style="margin:6px 0;"><button type="button" class="btn btn-info btn-sm" onclick="addRow()"><i class="fa fa-plus"></i> Add Row</button></div><?php } ?>

      <table class="ppm-grid" style="margin-top:6px;">
        <tr><td><b>COMMENTS:</b><textarea class="cell auto" rows="3" name="comments"><?php echo $e($report->comments ?? ''); ?></textarea></td></tr>
      </table>

      <?php $sign_date = date('Y-m-d', strtotime($report->visit_date ?? 'today')); ?>
      <table class="ppm-grid sign-table" style="margin-top:-1px;">
        <tr><th style="width:50%;">AL ADEL ENGINEER</th><th>CUSTOMER</th></tr>
        <tr>
          <td>NAME: <input type="text" class="cell" id="eng_name" value="<?php echo $e($h['staff']); ?>"></td>
          <td>NAME: <input type="text" class="cell" name="customer_name" value="<?php echo $e($report->customer_name ?? ''); ?>"></td>
        </tr>
        <tr>
          <td>DATE: <input type="date" class="cell sign-date" value="<?php echo $sign_date; ?>"></td>
          <td>DATE: <input type="date" class="cell sign-date" value="<?php echo $sign_date; ?>"></td>
        </tr>
        <tr class="sign-row">
          <td><b>SIGNATURE:</b><div class="sign-space"></div></td>
          <td><b>SIGNATURE:</b><div class="sign-space"></div></td>
        </tr>
      </table>

      <div class="no-print" style="margin-top:15px;">
        <div id="required_error" class="alert alert-danger" style="display:none;"></div>
        <?php if (!$locked) { ?><p><span style="color:red;">*</span> Required to submit the report</p><?php } ?>
        <?php if ($locked) { /* no save buttons */ } elseif ($report && $report->status === 'Submitted') { ?>
          <div class="alert alert-success">Submitted on <?php echo $e($report->submitted_on); ?>. You can still edit and save changes.</div>
          <button type="button" class="btn btn-success" onclick="if (requiredOk() && timesOk()) submitForm('submit')">Save Changes</button>
        <?php } else { ?>
          <button type="button" class="btn btn-default btn-draft" onclick="if (timesOk()) submitForm('draft')">Save as Draft</button>
          <button type="button" class="btn btn-success" onclick="if (requiredOk() && timesOk()) ppmConfirm('Are you sure you want to submit this report?', 'Yes, submit', function () { submitForm('submit'); })">Submit Report</button>
        <?php } ?>
      </div>
    </form>
    <?php } ?>
  </div>
</div>

<script>
// Select2 loads after this view, so set up the searchable list when the page is ready
$(function () {
  var $eq = $('#equip_select');
  if ($.fn.select2) $eq.select2({ width: '100%', placeholder: '-- Select the equipment you are attending --' });
  $eq.on('change', function () {
    window.location.href = '<?php echo $base; ?>' + ($(this).val() ? '?equipment=' + $(this).val() : '');
  });
  <?php if ($locked) { ?>$('#ppmForm').find('input:not([type=hidden]), select, textarea').prop('disabled', true);<?php } ?>
});

// submitting needs every starred field: nothing is sent or saved until they are filled
var requiredFields = { location_reference: 'Location Reference', time_in: 'Time In', time_out: 'Time Out' };
function requiredOk() {
  var missing = [], first = null;
  $.each(requiredFields, function (name, label) {
    var el = $('#ppmForm [name=' + name + ']'), empty = !$.trim(el.val());
    el.css('border-color', empty ? '#d9534f' : '');
    if (empty) { missing.push(label); first = first || el[0]; }
  });
  $('#required_error').text('Report not saved. Please fill in: ' + missing.join(', ') + '.').toggle(missing.length > 0);
  if (first) { first.scrollIntoView({ block: 'center' }); first.focus(); }
  return !missing.length;
}

// checked as soon as either time is entered, and again before saving
function timesOk() {
  var tin = $('#ppmForm [name=time_in]').val(), tout = $('#ppmForm [name=time_out]').val();
  var bad = !!tin && !!tout && tout <= tin;
  $('#time_error').toggle(bad);
  if (bad) document.getElementById('time_error').scrollIntoView({ block: 'center' });
  return !bad;
}
$(document).on('input change', '#ppmForm [name=time_in], #ppmForm [name=time_out]', function () {
  var tin = $('#ppmForm [name=time_in]').val(), tout = $('#ppmForm [name=time_out]').val();
  $('#time_error').toggle(!!tin && !!tout && tout <= tin);
});

// textareas grow with their content: no visible limit, nothing hidden
function autoGrow(t) { t.style.height = 'auto'; t.style.height = (t.scrollHeight + 2) + 'px'; }
$(document).on('input', 'textarea.auto', function () { autoGrow(this); });
function growAll() { $('textarea.auto').each(function () { autoGrow(this); }); }
$(window).on('load beforeprint', growAll);

// mark the wrappers around the report so the print styles can flatten them
$(function () { $('.ppm-card').parents().addClass('print-path'); });

// print copies of the field values (textareas and date pickers do not print cleanly)
$(window).on('beforeprint', function () {
  $('.print-val').remove();
  $('#ppmForm').find('textarea, select, input:not([type=hidden])').each(function () {
    var v = $(this).val() || '';
    if (this.type === 'date' && v) {
      var p = v.split('-');
      v = $(this).hasClass('sign-date') ? p[1] + '/' + p[2] + '/' + p[0] : p.reverse().join('-');
    }
    $('<span class="print-val"></span>').text(v).attr('style', this.name === 'report_title' ? 'text-align:center;font-weight:bold;font-size:14px;' : '').insertAfter(this);
  });
}).on('afterprint', function () { $('.print-val').remove(); });

// STAFF NAME and the engineer name are the same value: editing either updates both
$('#ppmForm').on('input', '#eng_name, [name=tech_name]', function () {
  $('#eng_name, #ppmForm [name=tech_name]').not(this).val(this.value);
});
// the report has one date: the top field and both signature dates stay the same
$('#ppmForm').on('change', '[name=visit_date], .sign-date', function () {
  $('#ppmForm').find('[name=visit_date], .sign-date').val(this.value);
});

$(document).on('change', '.res-sel', function () { $(this).closest('tr').toggleClass('row-notok', $(this).val() === 'Unchecked'); });

function renumber() { $('#cl_body tr').each(function (i) { $(this).find('.sr').text(i + 1); }); }
function addRow() {
  $('#cl_body').append(
    '<tr><td class="sr" style="text-align:center;"></td>' +
    '<td><input type="hidden" name="row_item_id[]" value="0"><textarea class="cell auto" rows="1" name="activity[]"></textarea></td>' +
    '<td><select class="form-control res-sel" name="result[]"><option value="">-- Select --</option><option>Checked</option><option>Unchecked</option><option>N/A</option></select></td>' +
    '<td><textarea class="cell auto" rows="1" name="observation[]"></textarea></td>' +
    '<td><textarea class="cell auto" rows="1" name="remarks[]"></textarea></td>' +
    '<td class="no-print"><button type="button" class="btn btn-danger btn-xs" onclick="delRow(this)"><i class="fa fa-trash"></i></button></td></tr>'
  );
  renumber();
}
function delRow(btn) { $(btn).closest('tr').remove(); renumber(); }

$(window).on('pageshow', function (e) { if (e.originalEvent && e.originalEvent.persisted) window.location.reload(); });
var formSent = false;   // one send per page load, however often a button is tapped
function submitForm(action) {
  if (formSent) return;
  formSent = true;
  $('#ppmForm button').prop('disabled', true);
  document.getElementById('form_action').value = action;
  document.getElementById('ppmForm').submit();
}
$(function () { renumber(); growAll(); });
<?php if ($report && $this->input->get('print')) { ?>
// opened from Print on the visits list: wait until the page has fully settled, then print
// exactly as the Print button on this page does
$(window).on('load', function () {
  var fonts = document.fonts ? document.fonts.ready : Promise.resolve();
  fonts.then(function () { setTimeout(function () { window.print(); }, 1000); });
});
<?php } ?>
</script>
