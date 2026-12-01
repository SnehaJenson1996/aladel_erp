<?php
$today = date('Y-m-d');
$days  = $days ?? 7;
$soon  = date('Y-m-d', strtotime("+$days days"));
$groups = array('overdue' => array(), 'due' => array(), 'upcoming' => array(), 'done' => array());
foreach ($visits as $v) {
    if ($v->ppm_status === 'Finished')       $groups['done'][] = $v;
    elseif ($v->ppm_sch_date < $today)       $groups['overdue'][] = $v;
    elseif ($v->ppm_sch_date <= $soon)       $groups['due'][] = $v;
    else                                     $groups['upcoming'][] = $v;
}
$labels = array('overdue' => 'Overdue', 'due' => "Due Soon ($days days)", 'upcoming' => 'Upcoming', 'done' => 'Completed');
$colors = array('overdue' => '#d9534f', 'due' => '#f0ad4e', 'upcoming' => '#5bc0de', 'done' => '#5cb85c');
$first  = !empty($groups['overdue']) ? 'overdue' : (!empty($groups['due']) ? 'due' : 'upcoming');
if (!empty($tab) && isset($groups[$tab])) $first = $tab;
?>
<style>
  .ppm-tab { display:inline-block; margin:0 6px 8px 0; padding:8px 14px; border-radius:4px; color:#fff; cursor:pointer; font-weight:bold; }
  .ppm-tab.off { opacity:.7; }
  .ppm-grp table th, .ppm-grp table td { color:#000; font-size:13px; vertical-align:middle !important; }
  /* phone and tablet: each visit is a card, so Open is never off screen */
  @media screen and (max-width:1024px) {
    table.ppm-list, table.ppm-list tbody, table.ppm-list tr, table.ppm-list td { display:block; width:100% !important; box-sizing:border-box; }
    table.ppm-list thead { display:none; }
    table.ppm-list tr { border:1px solid #bbb; margin-bottom:10px; }
    .ppm-grp table.ppm-list td { border:0; padding:4px 10px; word-break:break-word; }
    table.ppm-list td[data-label]:before { content:attr(data-label) ': '; font-weight:bold; }
    table.ppm-list td .btn { display:block; width:100%; margin:4px 0; padding:10px; font-size:14px; }
    .ppm-grp.table-responsive { border:0; }
  }
</style>

<div class="x_panel">
  <div class="x_content">
    <?php $this->load->view('ppm_portal/notify.php'); ?>

    <?php if (!empty($groups['overdue'])) { ?>
      <div class="alert alert-danger"><b><?php echo count($groups['overdue']); ?></b> PPM visit(s) are overdue. Please take action.</div>
    <?php } elseif (!empty($groups['due'])) { ?>
      <div class="alert alert-warning"><b><?php echo count($groups['due']); ?></b> PPM visit(s) are due within <?php echo $days; ?> days.</div>
    <?php } ?>

    <div>
      <?php foreach ($labels as $k => $label) { ?>
        <span class="ppm-tab <?php echo $k === $first ? '' : 'off'; ?>" data-grp="<?php echo $k; ?>" style="background:<?php echo $colors[$k]; ?>">
          <?php echo $label; ?> (<?php echo count($groups[$k]); ?>)
        </span>
      <?php } ?>
    </div>

    <?php foreach ($labels as $k => $label) { ?>
    <div class="ppm-grp table-responsive" id="grp_<?php echo $k; ?>" style="<?php echo $k === $first ? '' : 'display:none;'; ?>">
      <table class="table table-striped table-bordered ppm-list" style="width:100%;">
        <thead>
          <tr>
            <th>#</th><th>Scheduled</th><th>PPM</th><th>Customer</th><th>Project</th><th>Location</th>
            <?php if (!$is_technician) echo '<th>Technician</th>'; ?>
            <th>Reports</th><th>Status</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($groups[$k] as $v) {
              $days = (int)floor((strtotime($today) - strtotime($v->ppm_sch_date)) / 86400);
              $url  = base_url('index.php/Ppm_portal/visit/' . $v->ppm_master_id . '/' . rawurlencode($v->ppm_num));
          ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td data-label="Scheduled"><?php echo date('d-m-Y', strtotime($v->ppm_sch_date)); ?>
              <?php if ($k === 'overdue') echo '<br><small style="color:#d9534f;">' . $days . ' day(s) late</small>'; ?></td>
            <td data-label="PPM"><?php echo htmlspecialchars($v->ppm_code . ' / ' . $v->ppm_num); ?></td>
            <td data-label="Customer"><?php echo htmlspecialchars((string)$v->customer_name); ?></td>
            <td data-label="Project"><?php echo htmlspecialchars((string)$v->project_name); ?></td>
            <td data-label="Location">
              <?php if ($v->location_link) { ?>
                <a href="<?php echo htmlspecialchars($v->location_link); ?>" target="_blank" rel="noopener noreferrer" style="color:#007bff; text-decoration:underline;"><i class="fa fa-map-marker"></i> Open Map</a>
              <?php } else echo '-'; ?>
            </td>
            <?php if (!$is_technician) echo '<td data-label="Technician">' . htmlspecialchars($v->technician_name ?: '-') . '</td>'; ?>
            <td data-label="Reports"><?php echo (int)$v->submitted_count . ' submitted'; ?>
              <?php if ($v->draft_count) echo '<br><small>' . (int)$v->draft_count . ' draft</small>'; ?></td>
            <td data-label="Status"><span style="color:<?php echo $colors[$k]; ?>;font-weight:bold;"><?php echo $labels[$k]; ?></span></td>
            <td style="white-space:nowrap;">
              <?php if (!$v->reports) { // nothing saved yet: Edit opens the visit to fill in the first report ?>
                <a class="btn btn-primary btn-xs" href="<?php echo $url; ?>"><i class="fa <?php echo $k === 'done' ? 'fa-eye' : 'fa-pencil'; ?>"></i> <?php echo $k === 'done' ? 'View' : 'Edit'; ?></a>
              <?php } foreach ($v->reports as $r) { // Edit + Print for each saved report
                  $link = $url . '?report=' . (int)$r->id;
                  $tip  = htmlspecialchars($r->report_no . ' - ' . $r->equipment_name . ' (' . $r->status . ')');
                  $no   = count($v->reports) > 1 ? ' ' . htmlspecialchars($r->report_no) : ''; ?>
                <div style="margin-bottom:3px;">
                  <a class="btn btn-primary btn-xs" href="<?php echo $link; ?>" title="<?php echo $tip; ?>"><i class="fa <?php echo $k === 'done' ? 'fa-eye' : 'fa-pencil'; ?>"></i> <?php echo $k === 'done' ? 'View' : 'Edit'; ?><?php echo $no; ?></a>
                  <a class="btn btn-default btn-xs ppm-print" href="<?php echo $link . '&print=1'; ?>" title="<?php echo $tip; ?>"><i class="fa fa-print"></i> Print</a>
                </div>
              <?php } ?>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <?php } ?>
  </div>
</div>

<script>
// DataTables loads after this view, so wait for the page to be ready
$(function () {
  $('table.ppm-list').DataTable({ pageLength: 10, order: [], autoWidth: false, language: { emptyTable: 'No visits.' } });
});
$('.ppm-tab').on('click', function () {
  $('.ppm-tab').addClass('off'); $(this).removeClass('off');
  $('.ppm-grp').hide(); $('#grp_' + $(this).data('grp')).show();
});

// Print without leaving the list: the report loads in an off-screen frame, which prints itself.
// (The frame needs a real size, not display:none, so the report lays out correctly.)
$(document).on('click', '.ppm-print', function (e) {
  e.preventDefault();
  var btn = $(this).addClass('disabled');
  $('#ppm_print_frame').remove();
  $('<iframe id="ppm_print_frame" title="Print report" style="position:fixed; left:-10000px; top:0; width:1100px; height:900px; border:0;"></iframe>')
    .on('load', function () { setTimeout(function () { btn.removeClass('disabled'); }, 1500); })
    .attr('src', btn.attr('href'))
    .appendTo('body');
});
</script>
