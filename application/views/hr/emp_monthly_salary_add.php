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

    function calculateRow(row){

        // var basic = parseFloat(row.find('input[name^="basic_salary"]').val()) || 0;
        var basic = parseFloat(row.find('input[name^="earned_basic"]').val()) || 0;
        var allowance = parseFloat(row.find('input[name^="allowances"]').val()) || 0;
        var deduction = parseFloat(row.find('input[name^="deductions"]').val()) || 0;
        var overtime = parseFloat(row.find('input[name^="overtime"]').val()) || 0;

        var gross = basic + allowance + overtime;
        var net = gross - deduction;

        row.find('.gross').val(gross.toFixed(2));
        row.find('.net').val(net.toFixed(2));
    }

    $('.calc').on('keyup change', function(){
        calculateRow($(this).closest('tr'));
    });

});


$(document).on('keyup change','.attendance_calc',function(){

    var row = $(this).closest('tr');

    var working_days = parseFloat(row.find('td:eq(2)').text()) || 0;

    var half_days = parseFloat(row.find('input[name^="half_days"]').val()) || 0;
    var absent_days = parseFloat(row.find('input[name^="absent_days"]').val()) || 0;

    var basic_salary = parseFloat(row.find('input[name^="basic_salary"]').val()) || 0;

    var present_days = working_days - absent_days - half_days;

    var payable_days = present_days + (half_days * 0.5);

    row.find('.payable_days').val(payable_days.toFixed(1));


    // Recalculate earned basic
    var earned_basic = (basic_salary / working_days) * payable_days;

    row.find('input[name^="earned_basic"]').val(earned_basic.toFixed(2));


    // Recalculate gross and net
    var allowance = parseFloat(row.find('input[name^="allowances"]').val()) || 0;
    var deduction = parseFloat(row.find('input[name^="deductions"]').val()) || 0;
    var overtime = parseFloat(row.find('input[name^="overtime"]').val()) || 0;

    var gross = earned_basic + allowance + overtime;
    var net = gross - deduction;

    row.find('.gross').val(gross.toFixed(2));
    row.find('.net').val(net.toFixed(2));

});

</script>