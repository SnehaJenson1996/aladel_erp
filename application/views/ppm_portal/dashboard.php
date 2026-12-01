<?php
// Technician dashboard: only what is assigned to the logged-in employee
$h = function ($v) { return htmlspecialchars((string)$v); };
$d = function ($v) { return (!empty($v) && $v !== '0000-00-00') ? date('d-m-Y', strtotime($v)) : '-'; };
$today = date('Y-m-d'); $soon = date('Y-m-d', strtotime('+7 days'));
$groups = array('overdue' => array(), 'due' => array(), 'upcoming' => array());
foreach ($visits as $v) {
    if ($v->ppm_status === 'Finished') continue;
    if ($v->ppm_sch_date < $today)      $groups['overdue'][] = $v;
    elseif ($v->ppm_sch_date <= $soon)  $groups['due'][] = $v;
    else                                $groups['upcoming'][] = $v;
}
$labels = array('overdue' => array('PPM Overdue', '#e57f7c', '#e57f7c', '#ffffff'), 'due' => array('PPM Due Soon (7 Days)', '#e9b456', '#e9b456', '#ffffff'), 'upcoming' => array('PPM Upcoming', '#5db7c8', '#5db7c8', '#ffffff'));
?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  /* dashboard content only; Segoe UI is used if the web font cannot load */
  .tech-dash, .tech-dash h2, .tech-dash .btn { font-family:'Poppins', 'Segoe UI', Arial, sans-serif; }
  .tech-count { display:block; border-radius:8px; padding:12px; border:1px solid; margin-bottom:12px; text-align:center; }
  .tech-count b { display:block; font-size:28px; line-height:1.2; }
  .tech-list { max-height:360px; overflow:auto; }
  .tech-item { display:block; padding:9px 4px; border-bottom:1px dashed #ddd; color:#222 !important; word-break:break-word; }
  .tech-item small { display:block; color:#555; }
  .tech-panel h2 { white-space:normal; }
</style>

<div class="right_col tech-dash" role="main">
  <?php if (!$linked) { ?>
    <div class="alert alert-warning">This login is not linked to an employee, so nothing can be assigned to it. Link the user to an employee record.</div>
  <?php } ?>

  <div class="row">
    <?php foreach ($labels as $k => $x) { ?>
      <div class="col-xs-6 col-6 col-md-3"><a class="tech-count" style="background:<?php echo $x[2]; ?>; color:<?php echo $x[3]; ?> !important; border-color:<?php echo $x[1]; ?>" href="<?php echo base_url('index.php/Ppm_portal/visits?tab=' . $k); ?>"><b><?php echo count($groups[$k]); ?></b><?php echo $x[0]; ?></a></div>
    <?php } ?>
    <div class="col-xs-6 col-6 col-md-3"><a class="tech-count" style="background:#8d85d6; color:#ffffff !important; border-color:#8d85d6" href="<?php echo base_url('index.php/CRM/list_site_survey'); ?>"><b><?php echo count($surveys); ?></b>Surveys Pending</a></div>
  </div>

  <div class="row">
    <?php foreach ($labels as $k => $x) { ?>
    <div class="col-md-4 col-sm-12 col-xs-12">
      <div class="x_panel tech-panel" style="border-left:5px solid <?php echo $x[1]; ?>;">
        <div class="x_title"><h2><?php echo $x[0]; ?></h2><div class="clearfix"></div></div>
        <div class="x_content tech-list">
          <?php foreach ($groups[$k] as $v) { ?>
            <a class="tech-item" href="<?php echo base_url('index.php/Ppm_portal/visit/' . $v->ppm_master_id . '/' . rawurlencode($v->ppm_num)); ?>">
              <b><?php echo $h($v->project_name ?: $v->ppm_code); ?></b>
              <small><?php echo $h($v->customer_name); ?></small>
              <small><?php echo $h($v->ppm_code . ' / ' . $v->ppm_num) . ' &middot; ' . $d($v->ppm_sch_date); ?></small>
            </a>
          <?php } if (!$groups[$k]) echo '<p class="text-muted">Nothing assigned.</p>'; ?>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>

  <div class="row">
    <div class="col-md-6 col-sm-12 col-xs-12">
      <div class="x_panel tech-panel">
        <div class="x_title"><h2>My AMC Contracts (<?php echo count($contracts); ?>)</h2><div class="clearfix"></div></div>
        <div class="x_content tech-list">
          <?php foreach ($contracts as $c) { $ended = $c->amc_end_date && $c->amc_end_date !== '0000-00-00' && $c->amc_end_date < $today; ?>
            <div class="tech-item">
              <b><?php echo $h($c->project_name ?: $c->ppm_code); ?></b>
              <small><?php echo $h($c->customer_name); ?></small>
              <small><?php echo $h($c->ppm_code); ?><?php if ($c->contract_code) echo ' &middot; ' . $h($c->contract_code); ?></small>
              <small>Period: <?php echo $d($c->amc_start_date) . ' to ' . $d($c->amc_end_date); ?><?php if ($ended) echo ' <span style="color:#d9534f;">(expired)</span>'; ?></small>
              <small>Next visit: <?php echo $d($c->next_visit); ?></small>
            </div>
          <?php } if (!$contracts) echo '<p class="text-muted">No AMC contracts assigned.</p>'; ?>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-sm-12 col-xs-12">
      <div class="x_panel tech-panel">
        <div class="x_title"><h2>My Surveys &ndash; Pending (<?php echo count($surveys); ?>)</h2><div class="clearfix"></div></div>
        <div class="x_content tech-list">
          <?php foreach ($surveys as $s) { $late = $s->scheduled_date && $s->scheduled_date !== '0000-00-00' && $s->scheduled_date < $today; ?>
            <a class="tech-item" href="<?php echo base_url('index.php/CRM/list_site_survey?enquiry=' . (int)$s->enquiry_id); ?>">
              <b><?php echo $h($s->project_name ?: $s->enquiry_code); ?></b>
              <small><?php echo $h($s->customer_name); ?></small>
              <small><?php echo $h($s->enquiry_code); ?><?php if ($s->project_location) echo ' &middot; ' . $h($s->project_location); ?></small>
              <small<?php if ($late) echo ' style="color:#d9534f;"'; ?>>Scheduled: <?php echo $d($s->scheduled_date); ?><?php if ($late) echo ' (overdue)'; ?></small>
            </a>
          <?php } if (!$surveys) echo '<p class="text-muted">No pending surveys.</p>'; ?>
        </div>
        <p style="clear:both; margin:12px 0 0;"><a class="btn btn-default btn-sm" href="<?php echo base_url('index.php/CRM/list_technicians_surveys'); ?>">Survey reports (<?php echo (int)$surveys_done; ?> completed)</a></p>
      </div>
    </div>
  </div>
</div>
