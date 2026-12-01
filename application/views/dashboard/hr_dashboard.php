<?php
$kpi = isset($kpi) && is_array($kpi) ? $kpi : [];
$attendance_today = isset($attendance_today) ? $attendance_today : [];
$pending_leave_requests = isset($pending_leave_requests) ? $pending_leave_requests : [];
$birthdays_today = isset($birthdays_today) ? $birthdays_today : [];
$probation_due = isset($probation_due) ? $probation_due : [];
$expiring_documents = isset($expiring_documents) ? $expiring_documents : [];
?>

<style>
    .dashboard-kpi-grid {
        margin-bottom: 20px;
    }

    .dashboard-kpi-card {
        background: #f7f9fb;
        border-radius: 10px;
        padding: 16px 18px;
        box-shadow: 0 6px 18px rgba(33, 45, 62, 0.06);
        min-height: 118px;
        margin-bottom: 15px;
        width: 100%;
    }

    .dashboard-kpi-card .label {
        display: block;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 8px;
        letter-spacing: .4px;
    }

    .dashboard-kpi-card .value {
        font-size: 28px;
        line-height: 1.2;
        font-weight: 700;
        color: #1f2937;
    }

    .dashboard-kpi-card .value.small {
        font-size: 20px;
    }

    .dashboard-kpi-card .value.green { color: #198754; }
    .dashboard-kpi-card .value.red { color: #dc3545; }
    .dashboard-kpi-card .value.blue { color: #0d6efd; }
    .dashboard-kpi-card .value.orange { color: #fd7e14; }
    .dashboard-panel .panel-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 12px 16px;
        font-size: 16px;
        font-weight: 700;
        color: #374151;
    }
    .dashboard-panel .panel-body {
        padding: 14px 16px;
    }
    .mini-stat {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed #e5e7eb;
    }
    .mini-stat:last-child { border-bottom: none; }
    .list-inline-label {
        color: #6b7280;
        font-weight: 600;
    }
    .metric-box {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 999px;
        background: #eef2ff;
        color: #3730a3;
        font-weight: 700;
        font-size: 12px;
    }
    @media (max-width: 768px) {
        .dashboard-kpi-card {
            flex: 1 1 45%;
        }
    }
</style>

<div class="right_col" role="main">
    <div class="row dashboard-kpi-grid">

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Employees</span>
                <div class="value blue">
                    <a href="<?= base_url('index.php/Company/list_employee') ?>" target="_blank">
                        <?= number_format((int)($kpi['employees'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Present Today</span>
                <div class="value green">
                    <a href="<?= base_url('index.php/Hr/view_emp_attendance_list') ?>" target="_blank">
                        <?= number_format((int)($kpi['attendance_present'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Absent Today</span>
                <div class="value red">
                    <a href="<?= base_url('index.php/Hr/view_emp_attendance_list') ?>" target="_blank">
                        <?= number_format((int)($kpi['attendance_absent'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Vacation Today</span>
                <div class="value orange">
                    <?= number_format((int)($kpi['attendance_vacation'] ?? 0)) ?>
                </div>
            </div>
        </div> -->

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Leave Requests</span>
                <div class="value small">
                    <a href="<?= base_url('index.php/Hr/view_leave_application_list') ?>" target="_blank">
                        <?= number_format((int)($kpi['leave_requests'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Payroll Cost</span>
                <div class="value small">
                    <a href="<?= base_url('index.php/Hr/view_emp_monthly_salary_list') ?>" target="_blank">
                        <?= number_format((float)($kpi['payroll_cost'] ?? 0), 2) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">New Hires</span>
                <div class="value green">
                    <a href="<?= base_url('index.php/Hr/view_joining_application_list') ?>" target="_blank">
                        <?= number_format((int)($kpi['new_hires'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Resignations</span>
                <div class="value red">
                    <a href="<?= base_url('index.php/Hr/view_emp_resignation_list') ?>" target="_blank">
                        <?= number_format((int)($kpi['resignations'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Pending Leave</span>
                <div class="value orange">
                    <a href="<?= base_url('index.php/Hr/view_leave_application_list') ?>" target="_blank">
                        <?= number_format((int)($kpi['pending_leave_requests'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Payroll Pending</span>
                <div class="value red">
                    <a href="<?= base_url('index.php/Hr/add_monthly_salary') ?>" target="_blank">
                        <?= number_format((int)($kpi['payroll_pending'] ?? 0)) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Birthdays Today</span>
                <div class="value blue">
                    <?= number_format((int)($kpi['birthdays_today'] ?? 0)) ?>
                </div>
            </div>
        </div>

        <!-- <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="dashboard-kpi-card">
                <span class="label">Probation Due</span>
                <div class="value orange">
                    <?= number_format((int)($kpi['probation_due'] ?? 0)) ?>
                </div>
            </div>
        </div> -->

    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="dashboard-panel">
                <div class="panel-header">
                    Document Expiry Alerts (expired or due within 30 days)
                    <span class="metric-box"><?= count($expiring_documents) ?></span>
                </div>
                <div class="panel-body" style="max-height: 320px; overflow-y: auto;">
                    <?php if (!empty($expiring_documents)) { ?>
                        <table class="table table-condensed">
                            <thead>
                                <tr><th>Type</th><th>Document / Employee</th><th>Number</th><th>Expiry Date</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expiring_documents as $doc) { ?>
                                    <?php $link = $doc->doc_type === 'Corporate File' ? 'Hr/edit_corporate_file/' : 'Company/edit_employee/'; ?>
                                    <tr>
                                        <td><?= htmlspecialchars($doc->doc_type) ?></td>
                                        <td><a href="<?= base_url('index.php/' . $link . $doc->record_id) ?>"><?= htmlspecialchars((string) $doc->holder) ?></a></td>
                                        <td><?= htmlspecialchars((string) $doc->doc_no) ?></td>
                                        <td><?= date('d-M-Y', strtotime($doc->expiry_date)) ?></td>
                                        <td>
                                            <?php if ($doc->days_left < 0) { ?>
                                                <span class="label label-danger" style="color:#fff;">Expired <?= abs($doc->days_left) ?> day(s) ago</span>
                                            <?php } else { ?>
                                                <span class="label label-warning" style="color:#fff;"><?= $doc->days_left === 0 ? 'Expires today' : 'Expires in ' . $doc->days_left . ' day(s)' ?></span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } else { ?>
                        <p class="text-muted">No documents are expired or expiring in the next 30 days.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="dashboard-panel">
                <div class="panel-header">Attendance Today</div>
                <div class="panel-body">
                    <?php if (!empty($attendance_today)) { ?>
                        <?php foreach ($attendance_today as $row) { ?>
                            <?php $status = isset($row->attendence) ? strtolower($row->attendence) : ''; ?>
                            <div class="mini-stat">
                                <span>
                                    <strong><?= isset($row->employee_id) ? htmlspecialchars($row->employee_id) : '' ?></strong>
                                </span>
                                <span class="metric-box"><?= ucfirst($status ?: 'Unknown') ?></span>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No attendance recorded today.</p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="dashboard-panel">
                <div class="panel-header">Pending Leave Requests</div>
                <div class="panel-body">
                    <?php if (!empty($pending_leave_requests)) { ?>
                        <?php foreach ($pending_leave_requests as $row) { ?>
                            <div class="mini-stat">
                                <span>
                                    <span class="list-inline-label">Employee</span><br>
                                    <strong><?= isset($row->employee_name) ? htmlspecialchars($row->employee_name) : 'Unknown' ?></strong>
                                </span>
                                <span>
                                    <span class="list-inline-label">Days</span><br>
                                    <?= isset($row->start_date, $row->end_date) ? htmlspecialchars(date('d-M', strtotime($row->start_date)) . ' to ' . date('d-M', strtotime($row->end_date))) : '' ?>
                                </span>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No pending leave requests.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="dashboard-panel">
                <div class="panel-header">Birthdays Today</div>
                <div class="panel-body">
                    <?php if (!empty($birthdays_today)) { ?>
                        <?php foreach ($birthdays_today as $row) { ?>
                            <div class="mini-stat">
                                <span>
                                    <strong><?= isset($row->employee_name) ? htmlspecialchars($row->employee_name) : 'Unknown' ?></strong>
                                </span>
                                <span class="metric-box">Today</span>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No birthdays today.</p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- <div class="col-md-6">
            <div class="dashboard-panel">
                <div class="panel-header">Probation Due</div>
                <div class="panel-body">
                    <?php if (!empty($probation_due)) { ?>
                        <?php foreach ($probation_due as $row) { ?>
                            <div class="mini-stat">
                                <span>
                                    <strong><?= isset($row->employee_name) ? htmlspecialchars($row->employee_name) : 'Unknown' ?></strong>
                                </span>
                                <span>
                                    <?= isset($row->days_since_joining) ? number_format((int)$row->days_since_joining) . ' days' : '' ?>
                                </span>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">No probation due.</p>
                    <?php } ?>
                </div>
            </div>
        </div> -->
        
    </div>
</div>