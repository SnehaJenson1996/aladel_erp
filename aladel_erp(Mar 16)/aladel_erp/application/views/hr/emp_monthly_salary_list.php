<div class="card-body">
    <div class="dt-responsive table-responsive">

        <form id="main" method="post" action="<?= base_url('index.php/Hr/view_emp_monthly_salary_list') ?>"
            class="form-horizontal" autocomplete="off" enctype="multipart/form-data">

            <div class="form-group row align-items-center">
                <label class="col-sm-2 col-form-label">Month Date</label>
                <div class="col-sm-3">
                  <div class="input-group date datepicker1">
                        <input type="text" class="form-control form-control-sm datepicker1" id="from" name="from"
                            value="<?php echo $from; ?>">
                        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                    </div>

                </div>

                <div class="col-sm-7 text-right">
                    <button type="submit" id="view" name="go" onclick="return validate();" class="btn btn-sm btn-primary">
                        Go
                    </button>
                </div>
            </div>
        </form>

        <div class="d-flex gap-2 mb-3">
            <form target="_blank" action="<?= base_url('index.php/Hr/print_monthly_record/') ?>" method="post" class="m-0">
                <input type="hidden" name="from" value="<?= $from; ?>">
                <button type="submit" class="btn btn-warning btn-sm">Print</button>
            </form>

            <form action="<?= base_url('index.php/Hr/export_monthly_record/') ?>" method="post" class="m-0">
                <input type="hidden" name="from" value="<?= $from; ?>">
                <button type="submit" class="btn btn-warning btn-sm">Export to Excel</button>
            </form>
        </div>

        <table id="datatable" class="table table-striped" data-toggle="data-table">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Employee Name</th>
                    <th>Salary Month</th>
                    <th>Working Days</th>
                    <th>Total Leave</th>
                    <th>Present Days</th>
                    <th>Paid Leave</th>
                    <th>Payment Days</th>
                    <th>Total Overtime(hour)</th>
                    <th>Overtime Amt</th>
                    <th>Basic Salary</th>
                    <th>Total Allowances</th>
                    <th>Total Deduction</th>
                    <th>Gross pay</th>
                    <th>Net pay</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($records as $row) { ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $row->employee_name; ?></td>
                        <td><?= !empty($row->salary_month) ? date('M-Y', strtotime($row->salary_month)) : ''; ?></td>
                        <td><?= $row->working_days; ?></td>
                        <td><?= $row->leave_days; ?></td>
                        <td><?= $row->present_days; ?></td>
                        <td><?= $row->paid_leave; ?></td>
                        <td><?= $row->payment_days; ?></td>
                        <td><?= $row->overtime; ?></td>
                        <td><?= $row->overtime_amt; ?></td>
                        <td><?= $row->basic_salary; ?></td>
                        <td><?= $row->total_allowance; ?></td>
                        <td><?= $row->total_deduction; ?></td>
                        <td><?= $row->gross_salary; ?></td>
                        <td><?= $row->net_salary; ?></td>
                        <td><?= $row->remark; ?></td>
                        <td>
                            <a href="<?= base_url('index.php/Hr/edit_emp_monthly_salary/' . $row->sid); ?>" title="Edit">
                                <?= $this->session->userdata('edit_icon'); ?>
                            </a>
                            &nbsp;
                            <a href="<?= base_url('index.php/Hr/print_monthly_payslip/' . $row->sid); ?>" title="Print Payslip">
                                Print Payslip
                            </a>
                            <!-- Uncomment below if needed
                            <a title="Delete" onclick="return confirmcancel(<?= $row->sid; ?>);">
                                <?= $this->session->userdata('delete_icon'); ?>
                            </a>
                            -->
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>
</div>

<script>
    function confirmcancel(tid) {
        if (!confirm("Are you sure you want to Delete Record?")) {
            return false;
        }
        $.ajax({
            url: "<?= base_url('index.php/Ajax/delete_record') ?>",
            type: "POST",
            data: {
                table_name: 'corporate_file',
                where_key: 'cop_id',
                where_val: tid
            },
            success: function(msg) {
                if (msg == 1) {
                    location.reload();
                } else {
                    alert("Can't Delete record. Data already exist!!!");
                }
            }
        });
        return false;
    }

    // Datepicker initialization (remove if using input type="month" instead)
    $('.datepicker1').datepicker({
        format: "dd-mm-yyyy",
        autoclose: true,
        todayBtn: "linked"
    });

    function validate() {
        var fromdate = document.getElementById('from').value;
        if (!fromdate) {
            alert("Please Enter Date");
            return false;
        }

        var fparts = fromdate.split('-');
        if (fparts.length !== 3 || fparts[2].length < 4) {
            alert("Please Enter Date in DD-MM-YYYY");
            return false;
        }
        return true;
    }
</script>
