<?php
$kpi_data = isset($kpi) && is_array($kpi) ? $kpi : [];
$status_labels = isset($status_chart['labels']) ? $status_chart['labels'] : [];
$status_values = isset($status_chart['values']) ? $status_chart['values'] : [];
$amc_alerts = isset($amc_alerts) ? $amc_alerts : [];
$ppm_alerts = isset($ppm_alerts) ? $ppm_alerts : ['overdue' => [], 'due_soon' => [], 'upcoming' => []];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .tile_count {
        display:flex;
        flex-wrap:nowrap;
        gap:12px;
        margin-bottom:18px;
    }
    .tile_stats_count {
        background:#f7f9fb;
        border-radius:8px;
        padding:14px 16px;
        box-shadow:0 6px 18px rgba(33,45,62,0.06);
        flex:1 1 0;
        min-width:0;
    }
    .tile_stats_count .count_top { display:block; font-size:13px; color:#6b7280; font-weight:600; }
    .tile_stats_count .count { font-size:24px; font-weight:700; margin-top:6px; }
    .tile_stats_count .count.red { color:#dc3545; }
    .tile_stats_count .count.blue { color:#2563eb; }
    .tile_stats_count .count.orange { color:#f59e0b; }
    .tile_stats_count .count.green { color:#16a34a; }
    .x_panel { background:#fff; border-radius:8px; box-shadow:0 3px 12px rgba(0,0,0,0.05); margin-bottom:20px; }
    .x_title {
        padding:10px 14px;
        border-bottom:1px solid #e5e7eb;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }
    .x_title h2 {
        margin:0;
        font-size:16px;
        font-weight:600;
        color:#374151;
    }
    .x_content { padding:12px 14px; }
    .alert-list { max-height:260px; overflow:auto; }
    .alert-item { padding:8px 0; border-bottom:1px dashed #ddd; }
    .alert-item:last-child { border-bottom:none; }
    .alert-item b { display:block; }
    .alert-item small { display:block; }
    .status-badge {
        display:inline-block;
        padding:4px 8px;
        border-radius:999px;
        font-size:11px;
        font-weight:600;
        color:#fff;
        background:#ef4444;
    }
    @media (max-width: 768px) {
        .tile_count {
            flex-wrap:wrap;
        }
        .tile_stats_count {
            flex:1 1 45%;
        }
    }
</style>

<div class="right_col" role="main">
    <div class="row tile_count">
        <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top">Total</span>
            <div class="count"><a href="<?= base_url('index.php/AMC/complaint_report') ?>" target="_blank"><?= number_format((int)($kpi_data['total'] ?? 0)) ?></a></div>
        </div>

        <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top">Open</span>
            <div class="count red"><a href="<?= base_url('index.php/AMC/complaint_report') ?>" target="_blank"><?= number_format((int)($kpi_data['open'] ?? 0)) //?status=open?></a></div>
        </div>

        <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top">Assigned</span>
            <div class="count blue"><a href="<?= base_url('index.php/AMC/complaint_report') ?>" target="_blank"><?= number_format((int)($kpi_data['assigned'] ?? 0)) //?status=assigned?></a></div>
        </div>

        <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top">Visited</span>
            <div class="count orange"><a href="<?= base_url('index.php/AMC/complaint_report') ?>" target="_blank"><?= number_format((int)($kpi_data['visited'] ?? 0)) //?status=visited?></a></div>
        </div>

        <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top">Pending</span>
            <div class="count"><a href="<?= base_url('index.php/AMC/complaint_report') ?>" target="_blank"><?= number_format((int)($kpi_data['pending'] ?? 0)) //?status=pending?></a></div>
        </div>

        <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
            <span class="count_top">Closed</span>
            <div class="count green"><a href="<?= base_url('index.php/AMC/complaint_report') ?>" target="_blank"><?= number_format((int)($kpi_data['closed'] ?? 0)) //?status=closed?></a></div>
        </div>
    </div>

    <div class="row" style="margin-top:8px;">
        <div class="col-md-7">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Complaint Status</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <canvas id="statusChart" height="220"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Recent Complaints</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content alert-list">
                    <?php if (!empty($recent)) { ?>
                        <?php foreach ($recent as $row) { ?>
                            <div class="alert-item">
                                <strong><?= isset($row->cmp_code) ? $row->cmp_code : '' ?></strong><br>
                                <small><?= isset($row->customer_name) ? $row->customer_name : '' ?></small><br>
                                <small><?= isset($row->cmp_date) ? date('d-M-Y', strtotime($row->cmp_date)) : '' ?></small>
                                <span class="status-badge pull-right">
                                    <?= isset($row->cmp_status) ? $row->cmp_status : '' ?>
                                </span>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No complaints found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="x_panel" style="border-left:5px solid #ffc107;">
                <div class="x_title" style="border-bottom:2px solid #ffc107;">
                    <h2 style="color:#b8860b;"><i class="fa fa-bell"></i> AMC Expiring</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content alert-list">
                    <?php if (!empty($amc_alerts)) { ?>
                        <?php foreach ($amc_alerts as $a) { ?>
                            <div class="alert-item">
                                <b><?= isset($a->invoice_code) ? $a->invoice_code : '' ?></b>
                                <small><?= isset($a->customer_name) ? $a->customer_name : '' ?></small>
                                <small style="color:#dc3545;">
                                    <?= !empty($a->amc_end_date) ? date('d-M-Y', strtotime($a->amc_end_date)) : '' ?>
                                </small>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No AMC expiring</p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="x_panel" style="border-left:5px solid #dc3545;">
                <div class="x_title" style="border-bottom:2px solid #dc3545;">
                    <h2 style="color:#dc3545;"><a href="<?= base_url('index.php/Ppm_portal/visits?tab=overdue&days=7') ?>" style="color:inherit;"><i class="fa fa-exclamation-triangle"></i> PPM Overdue (<?= count($ppm_alerts['overdue'] ?? array()) ?>) <i class="fa fa-external-link"></i></a></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content alert-list">
                    <?php if (!empty($ppm_alerts['overdue'])) { ?>
                        <?php foreach ($ppm_alerts['overdue'] as $p) { ?>
                            <div class="alert-item">
                                <b><?= isset($p->ppm_code) ? $p->ppm_code : '' ?></b>
                                <b><?= isset($p->project_name) ? $p->project_name : '' ?></b>
                                <small style="color:#dc3545;">
                                    <?= !empty($p->ppm_sch_date) ? date('d-M-Y', strtotime($p->ppm_sch_date)) : '' ?>
                                </small>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No overdue PPM</p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="x_panel" style="border-left:5px solid #17a2b8;">
                <div class="x_title" style="border-bottom:2px solid #17a2b8;">
                    <h2 style="color:#17a2b8;"><a href="<?= base_url('index.php/Ppm_portal/visits?tab=due&days=7') ?>" style="color:inherit;"><i class="fa fa-clock-o"></i> PPM Due Soon (7 Days) (<?= count($ppm_alerts['due_soon'] ?? array()) ?>) <i class="fa fa-external-link"></i></a></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content alert-list">
                    <?php if (!empty($ppm_alerts['due_soon'])) { ?>
                        <?php foreach ($ppm_alerts['due_soon'] as $p) { ?>
                            <div class="alert-item">
                                <b><?= isset($p->ppm_code) ? $p->ppm_code : '' ?></b>
                                <b><?= isset($p->project_name) ? $p->project_name : '' ?></b>
                                <small style="color:#17a2b8;">
                                    <?= !empty($p->ppm_sch_date) ? date('d-M-Y', strtotime($p->ppm_sch_date)) : '' ?>
                                </small>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No upcoming PPM in 7 days</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById("statusChart"), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($status_labels) ?>,
        datasets: [{
            data: <?= json_encode($status_values) ?>,
            backgroundColor: ['#26B99A', '#3498DB', '#F39C12', '#E74C3C', '#9B59B6']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
