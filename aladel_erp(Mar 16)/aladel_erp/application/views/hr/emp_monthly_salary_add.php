<div class="x_panel">
    <div class="x_title">
        <h2><i class="fa fa-money"></i> Monthly Salary Generation</h2>
        <div class="clearfix"></div>
    </div>

    <div class="x_content">
        <!-- Employee & Month Selection -->
        <form id="main" method="post" action="<?php echo base_url('index.php/Hr/add_monthly_salary'); ?>" autocomplete="off">
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Select Employee <span class="text-danger">*</span></label>
                <div class="col-md-3">
                    <select tabindex="1" class="form-control form-control-sm select2" id="user_id" name="user_id" required>
                        <option value="">Select</option>
                        <?php if(!empty($records)) {
                            foreach ($records as $s) { ?>
                              <option value="<?php echo isset($s->employee_id) ? $s->employee_id : ''; ?>" 
    <?php echo (isset($s->employee_id) && $s->employee_id == $user_id) ? 'selected' : ''; ?>>
    <?php echo isset($s->employee_name) ? $s->employee_name . ' (' . $s->user_code . ')' : 'Unknown'; ?>
</option>

                        <?php } } ?>
                    </select>
                </div>

                <label class="col-md-2 col-form-label">Select Month <span class="text-danger">*</span></label>
                <div class="col-md-2">
                    <input type="text" class="form-control form-control-sm datepicker1" 
                           id="effective_date" name="effective_date" 
                           value="<?php echo isset($effective_date) ? $effective_date : date('M-Y'); ?>" required>
                </div>

                <div class="col-md-2">
                    <button type="submit" id="view" name="go" class="btn btn-warning btn-sm">
                        <i class="fa fa-search"></i> Go
                    </button>
                </div>
            </div>
        </form>

        <?php if(!empty($user_id)) { ?>
        <div class="ln_solid"></div>

        <!-- Salary Calculation Section -->
        <form id="secondary" method="post" action="<?php echo base_url('index.php/Hr/add_emp_monthly_salary'); ?>" autocomplete="off">

            <!-- Attendance Info -->
            <div class="x_title">
                <h2><i class="fa fa-calendar"></i> Attendance Summary</h2>
                <div class="clearfix"></div>
            </div>

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Working Days</label>
                <div class="col-md-3">
                    <input type="text" name="working_days" class="form-control form-control-sm" 
                           value="<?php echo isset($days_in_month) ? $days_in_month : 0; ?>" readonly>
                </div>

                <label class="col-md-2 col-form-label">Total Leave</label>
                <div class="col-md-3">
                    <input type="text" name="leave_days" class="form-control form-control-sm" 
                           value="<?php echo isset($absent) ? $absent : 0; ?>" readonly>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Present Days</label>
                <div class="col-md-3">
                    <input type="text" name="present_days" class="form-control form-control-sm" 
                           value="<?php echo (isset($days_in_month) && isset($absent)) ? $days_in_month - $absent : 0; ?>" readonly>
                </div>

                <label class="col-md-2 col-form-label">Paid Leave</label>
                <div class="col-md-3">
                    <input type="text" name="paid_leave" id="paid_leave" onblur="calculate_amount()" 
                           class="form-control form-control-sm" value="0">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Payment Days</label>
                <div class="col-md-3">
                    <input type="text" name="payment_days" id="payment_days" class="form-control form-control-sm" 
                           value="<?php echo (isset($days_in_month) && isset($absent)) ? $days_in_month - $absent : 0; ?>">
                </div>

                <label class="col-md-2 col-form-label">Overtime (Hours)</label>
                <div class="col-md-3">
                    <input type="text" name="t_overtime" id="t_overtime" class="form-control form-control-sm" 
                           value="<?php echo isset($overtime) ? $overtime : 0; ?>">
                </div>
            </div>

            <!-- Salary Details -->
            <div class="x_title">
                <h2><i class="fa fa-credit-card"></i> Salary Details</h2>
                <div class="clearfix"></div>
            </div>

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Overtime Amount</label>
                <div class="col-md-3">
                    <input type="text" name="amt_overtime" id="amt_overtime" onblur="calculate_amount()" 
                           class="form-control form-control-sm" value="0">
                </div>

                <label class="col-md-2 col-form-label">Basic Salary</label>
                <div class="col-md-3">
                    <input type="text" name="basic_salary" id="basic_salary" 
                           class="form-control form-control-sm" 
                           value="<?php echo isset($record1[0]->basic_salary) ? $record1[0]->basic_salary : 0; ?>" readonly>
                    <input type="hidden" name="daily_basic" id="daily_basic" value="0">
                </div>
            </div>

            <!-- Allowances & Deductions -->
            <div class="row">
                <div class="col-md-6">
                    <div class="x_panel">
                        <div class="x_title"><h2>Allowances</h2><div class="clearfix"></div></div>
                        <div class="x_content">
                            <table class="table table-sm table-bordered table-striped">
                                <thead class="bg-success text-white"><tr><th>Allowance Type</th><th>Amount</th></tr></thead>
                                <tbody>
                                    <?php if(!empty($record2)) {
                                        foreach($record2 as $row){ 
                                            if($row->allowance_type == 'A'){ ?>
                                                <tr>
                                                    <td><?php echo $row->allowance_name; ?></td>
                                                    <td>
                                                        <input type="text" name="allowance_amt[]" class="form-control form-control-sm bg-soft-gray" 
                                                               value="<?php echo $row->amount; ?>" readonly>
                                                        <input type="hidden" name="allowance_id[]" value="<?php echo $row->allowance_id; ?>">
                                                    </td>
                                                </tr>
                                    <?php }}} ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="x_panel">
                        <div class="x_title"><h2>Deductions</h2><div class="clearfix"></div></div>
                        <div class="x_content">
                            <table class="table table-sm table-bordered table-striped">
                                <thead class="bg-danger text-white"><tr><th>Deduction Type</th><th>Amount</th></tr></thead>
                                <tbody>
                                    <?php if(!empty($record2)) {
                                        foreach($record2 as $row){ 
                                            if($row->allowance_type == 'D'){ ?>
                                                <tr>
                                                    <td><?php echo $row->allowance_name; ?></td>
                                                    <td>
                                                        <input type="text" name="allowance_amt[]" class="form-control form-control-sm bg-soft-gray" 
                                                               value="<?php echo $row->amount; ?>" readonly>
                                                        <input type="hidden" name="allowance_id[]" value="<?php echo $row->allowance_id; ?>">
                                                    </td>
                                                </tr>
                                    <?php }}} ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Totals -->
            <div class="x_title"><h2><i class="fa fa-calculator"></i> Totals</h2><div class="clearfix"></div></div>

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Total Allowances</label>
                <div class="col-md-3">
                    <input type="text" name="total_allowances" id="total_allowances" class="form-control form-control-sm" 
                           value="<?php echo isset($total_allowances) ? $total_allowances : 0; ?>" readonly>
                </div>

                <label class="col-md-2 col-form-label">Total Deductions</label>
                <div class="col-md-3">
                    <input type="text" name="total_deduction" id="total_deduction" class="form-control form-control-sm" 
                           value="<?php echo isset($total_deductions) ? $total_deductions : 0; ?>" readonly>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2 col-form-label">Gross Salary</label>
                <div class="col-md-3">
                    <input type="text" name="gross_salary" id="gross_salary" class="form-control form-control-sm" value="0" readonly>
                </div>

                <label class="col-md-2 col-form-label">Net Pay</label>
                <div class="col-md-3">
                    <input type="text" name="net_pay" id="net_pay" class="form-control form-control-sm" value="0" readonly>
                </div>
            </div>

            <!-- Remarks -->
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Remarks</label>
                <div class="col-md-6">
                    <textarea name="remark" id="remark" rows="1" class="form-control form-control-sm" placeholder="Enter remarks if any..."></textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="ln_solid"></div>
            <div class="form-group row">
                <div class="col-md-2"></div>
                <div class="col-md-6">
                    <input type="hidden" name="empid" value="<?php echo $user_id; ?>">
                    <input type="hidden" name="effective_date" value="<?php echo $effective_date; ?>">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa fa-check-circle"></i> Generate Monthly Salary
                    </button>
                </div>
            </div>
        </form>
        <?php } ?>
    </div>
</div>

<script>
function calculate_amount() {
    var working_days     = parseInt(document.getElementsByName("working_days")[0].value) || 0;
    var paid_leave       = parseInt(document.getElementById("paid_leave").value) || 0;
    var present_days     = parseInt(document.getElementsByName("present_days")[0].value) || 0;
    var basic_salary     = parseFloat(document.getElementById("basic_salary").value) || 0;
    var amt_overtime     = parseFloat(document.getElementById("amt_overtime").value) || 0;
    var total_allowances = parseFloat(document.getElementById("total_allowances").value) || 0;
    var total_deduction  = parseFloat(document.getElementById("total_deduction").value) || 0;

    var payment_days = present_days + paid_leave;
    document.getElementById("payment_days").value = payment_days;

    var perday_salary = (working_days > 0) ? basic_salary / working_days : 0;
    var monthlybasic  = perday_salary * payment_days;

    var gross = parseFloat(monthlybasic + amt_overtime + total_allowances).toFixed(2);
    var netpay = parseFloat(gross - total_deduction).toFixed(2);

    document.getElementById("daily_basic").value = perday_salary.toFixed(2);
    document.getElementById("gross_salary").value = gross;
    document.getElementById("net_pay").value = netpay;
}
</script>
