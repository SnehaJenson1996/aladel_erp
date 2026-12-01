<?php
$columns = array(
    'working_days' => 'Working Days', 'present_days' => 'Present Days', 'half_days' => 'Half Day',
    'absent_days' => 'Absent Days', 'payment_days' => 'Payable Days', 'overtime' => 'Overtime',
);
$amounts = array(
    'overtime_amt' => 'Overtime Amt', 'basic_salary' => 'Basic Salary', 'total_allowance' => 'Total Allowances',
    'total_deduction' => 'Total Deduction', 'gross_salary' => 'Gross Pay', 'net_salary' => 'Net Pay',
);
$totals = array_fill_keys(array_keys($amounts), 0);
?>
<table width="100%" border="0" cellspacing="0">
    <tr><th style="font-size:16px;">Monthly Salary Record - <?= date('M-Y', strtotime($from)) ?></th></tr>
    <tr><td>Printed on: <?= date('d-M-Y') ?></td></tr>
</table>
<br>
<table width="100%" border="1" cellspacing="0" cellpadding="3">
    <thead>
        <tr>
            <th>Sr No</th>
            <th>Employee Code</th>
            <th>Employee Name</th>
            <?php foreach (array_merge($columns, $amounts) as $label) { ?>
                <th><?= $label ?></th>
            <?php } ?>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1;
        foreach ($records as $row) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars((string) $row->user_code) ?></td>
                <td><?= htmlspecialchars((string) $row->employee_name) ?></td>
                <?php foreach ($columns as $key => $label) { ?>
                    <td><?= $row->$key ?></td>
                <?php } ?>
                <?php foreach ($amounts as $key => $label) {
                    $totals[$key] += (float) $row->$key; ?>
                    <td align="right"><?= number_format((float) $row->$key, 2) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars((string) $row->remark) ?></td>
            </tr>
        <?php } ?>
        <tr>
            <th colspan="<?= 3 + count($columns) ?>" align="right">Total</th>
            <?php foreach ($totals as $total) { ?>
                <th align="right"><?= number_format($total, 2) ?></th>
            <?php } ?>
            <th></th>
        </tr>
    </tbody>
</table>
