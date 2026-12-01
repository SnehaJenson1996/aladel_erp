<div class="x_panel">
    <!-- <div class="x_title">
        <h2><i class="fa fa-money"></i> Monthly Salary Generation</h2>
        <div class="clearfix"></div>
    </div> -->

    <div class="x_content">

        <!-- FILTER FORM (ONLY MONTH) -->
        <form method="post" action="<?php echo base_url('index.php/Hr/add_monthly_salary'); ?>">

            <div class="form-group row">

                <label class="col-md-2">Select Month <span class="text-danger">*</span></label>

                <div class="col-md-3">
                    <input type="month"
                           class="form-control form-control-sm"
                           name="effective_date"
                           value="<?php echo isset($effective_date) ? date('Y-m', strtotime($effective_date)) : date('Y-m'); ?>">
                </div>
<!-- <input type="hidden" name="effective_date" value="<?= $effective_date ?>"> -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa fa-search"></i> Go
                    </button>
                </div>

            </div>

        </form>

        <hr>

        <!-- SALARY TABLE -->
        <?php if (!empty($employee_salary_data)) { ?>

        <form method="post" action="<?php echo base_url('index.php/Hr/add_monthly_salary_data'); ?>">

        <input type="hidden"
       name="effective_date"
       value="<?= isset($effective_date) ? date('Y-m', strtotime($effective_date)) : date('Y-m') ?>">
       
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead style="background:#2e6da4; color:#fff;">
                        <tr>
                            <th>
                                <input type="checkbox" onclick="$('.emp').prop('checked', this.checked)">
                            </th>
                            <th>Employee</th>
                           <th>Working Days</th>
<th>Present</th>
<th>Half Day</th>
<th>Absent</th>
<th>Payable Days</th>
                            <th>Basic Salary</th>
                            <th>Allowances</th>
                            <th>Deductions</th>
                           <th>Overtime Hrs</th>
<th>Overtime Amount</th>
                            <th>Gross</th>
                            <th>Net Pay</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($employee_salary_data as $row) { ?>

                        <tr>
                            <td>
                                <input type="checkbox"
                                       class="emp"
                                       name="employee_ids[]"
                                       value="<?= $row->employee_id ?>">
                            </td>

                            <td><?= $row->employee_name ?></td>
                           <td><?= $row->working_days ?></td>
<td>
    <?= $row->present_days ?>
</td>

<td>
    <input type="number"
           min="0"
           step="1"
           class="form-control form-control-sm attendance_calc"
           name="half_days[<?= $row->employee_id ?>]"
           value="<?= $row->half_days ?>" readonly>
</td>

<td>
    <input type="number"
           min="0"
           step="1"
           class="form-control form-control-sm attendance_calc"
           name="absent_days[<?= $row->employee_id ?>]"
           value="<?= $row->absent_days ?>" readonly>
</td>

<td>
    <input type="text"
           readonly
           class="form-control form-control-sm payable_days"
           name="payable_days[<?= $row->employee_id ?>]"
           value="<?= $row->payable_days ?>">
</td>

                          <td>
    <input type="number"
           step="0.01"
           class="form-control form-control-sm calc"
           name="basic_salary[<?= $row->employee_id ?>]"
           value="<?= $row->basic_salary ?>">
</td>

<input type="hidden"
       name="earned_basic[<?= $row->employee_id ?>]"
       value="<?= $row->earned_basic ?>">

<td>
    <input type="number"
           step="0.01"
           class="form-control form-control-sm calc"
           name="allowances[<?= $row->employee_id ?>]"
           value="<?= $row->allowances ?>">
</td>

<td>
    <input type="number"
           step="0.01"
           class="form-control form-control-sm calc"
           name="deductions[<?= $row->employee_id ?>]"
           value="<?= $row->deductions ?>">
</td>

<td>
    <input type="number"
           step="0.01"
           class="form-control form-control-sm"
           name="overtime[<?= $row->employee_id ?>]"
           value="<?= number_format((float)$row->overtime, 2, '.', '') ?>"
           readonly>
</td>

<td>
    <input type="number"
           step="0.01"
           class="form-control form-control-sm"
           name="overtime_amt[<?= $row->employee_id ?>]"
           value="<?= number_format((float)$row->overtime_amt, 2, '.', '') ?>"
           readonly>
</td>

<td>
    <input type="text"
           class="form-control form-control-sm gross"
           name="gross_salary[<?= $row->employee_id ?>]"
           value="<?= number_format($row->gross_salary,2,'.','') ?>"
           readonly>
</td>

<td>
    <input type="text"
           class="form-control form-control-sm net"
           name="net_pay[<?= $row->employee_id ?>]"
           value="<?= number_format($row->net_pay,2,'.','') ?>"
           readonly>
</td>
                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fa fa-check-circle"></i> Generate Salary
                </button>
            </div>

        </form>

        <?php } else { ?>
            <div class="alert alert-info">
                Select a month and click Go to load employee salary list.
            </div>
        <?php } ?>

    </div>
</div>

<script>
$(document).ready(function(){

    function value(row, field){
        return parseFloat(row.find('input[name^="' + field + '["]').val()) || 0;
    }

    function calculateRow(row, basicChanged){

        // A changed basic salary re-derives the pro-rated basic and the overtime amount
        if (basicChanged) {
            var workingDays = parseFloat(row.find('td:eq(2)').text()) || 0;
            var basic = value(row, 'basic_salary');
            var perDay = workingDays > 0 ? basic / workingDays : 0;

            row.find('input[name^="earned_basic["]').val(perDay * value(row, 'payable_days'));
            // same rule as Hr::add_monthly_salary: hourly rate x 1.25
            row.find('input[name^="overtime_amt["]').val((value(row, 'overtime') * perDay / 8 * 1.25).toFixed(2));
        }

        var gross = value(row, 'earned_basic') + value(row, 'allowances') + value(row, 'overtime_amt');
        var net = gross - value(row, 'deductions');

        // no payable days means no salary
        if (value(row, 'payable_days') <= 0) {
            gross = net = 0;
        }

        row.find('.gross').val(gross.toFixed(2));
        row.find('.net').val(net.toFixed(2));
    }

    $('.calc').on('input change', function(){
        calculateRow($(this).closest('tr'), this.name.indexOf('basic_salary[') === 0);
    });

});
</script>
