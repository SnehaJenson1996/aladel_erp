<?php
// Logged in user
$printed_by = $this->session->userdata('user_name') ?? $this->session->userdata('email');

function safe_date($dateString, $format = 'd-M-Y') {
    if (!empty($dateString)) {
        $timestamp = strtotime($dateString);
        if ($timestamp !== false) {
            return date($format, $timestamp);
        }
    }
    return '';
}

// Debug: check if $records exist
if (empty($records)) {
    echo "<h2>No leave records found!</h2>";
    exit;
}
?>
<html>
<head>
    <title>Leave Application Report</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 10px; }
        table { border-collapse: collapse; width: 100%; font-size: 14px; margin-bottom: 20px; }
        th, td { padding: 8px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #f0f0f0; }
        .section-title { background-color: #8AB645; color: white; font-weight: bold; text-align: center; }
        .employee-photo { height: 80px; width: auto; border: 1px solid #ccc; }
    </style>
</head>
<body>
<?php foreach ($records as $leave) : ?>
    <table>
        <tr>
            <th colspan="4" class="section-title">Leave Application</th>
        </tr>

        <tr>
            <th>Employee Name:</th>
            <td><?php echo $leave->user_name ?? 'N/A'; ?></td>
            <th>Joining Date:</th>
            <td><?php echo safe_date($leave->joining_date); ?></td>
        </tr>

        <tr>
            <th>Employee Number:</th>
            <td><?php echo $leave->user_code ?? 'N/A'; ?></td>
            <th>Joining From Last Leave:</th>
            <td><?php echo safe_date($leave->joindate_fromlastLeave); ?></td>
        </tr>

        <tr>
            <th>Designation:</th>
            <td>
                <?php
                $designation_name = '';
                if (!empty($desig_list)) {
                    foreach ($desig_list as $ds) {
                        if ($ds->id == ($leave->desig_id ?? 0)) { $designation_name = $ds->designation_name; break; }
                    }
                }
                echo $designation_name ?: 'N/A';
                ?>
            </td>
            <th>Department/Project:</th>
            <td>
                <?php
                $dept_name = '';
                if (!empty($dept_list)) {
                    foreach ($dept_list as $d) {
                        if ($d->dept_id == ($leave->dept_id ?? 0)) { $dept_name = $d->dept_name; break; }
                    }
                }
                echo $dept_name ?: 'N/A';
                ?>
            </td>
        </tr>

        <tr>
            <th>Mobile No:</th>
            <td><?php echo $leave->contact_no ?? 'N/A'; ?></td>
            <th>Employee Photo:</th>
            <td>
                <?php if (!empty($leave->employee_photo)) : ?>
                    <img src="<?php echo base_url($leave->employee_photo); ?>" class="employee-photo">
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <th>Application Date:</th>
            <td><?php echo safe_date($leave->application_date); ?></td>
            <th>Accommodation:</th>
            <td><?php echo $leave->Accomodation_provided ?? 'N/A'; ?></td>
        </tr>

        <tr>
            <th colspan="4" class="section-title">Leave Purpose</th>
        </tr>
        <tr>
            <th>Leave Type:</th>
            <td colspan="3"><?php echo $leave->leave_type ?? 'N/A'; ?></td>
        </tr>

        <tr>
            <th colspan="4" class="section-title">Leave Details</th>
        </tr>
        <tr>
            <th>From Date:</th>
            <td><?php echo safe_date($leave->start_date); ?></td>
            <th>To Date:</th>
            <td><?php echo safe_date($leave->end_date); ?></td>
        </tr>

        <tr>
            <th>Mobile During Leave:</th>
            <td><?php echo $leave->contact_no ?? 'N/A'; ?></td>
            <th>Replacement:</th>
            <td><?php echo $leave->replcement ?? 'N/A'; ?></td>
        </tr>

        <tr>
            <?php
            if (!empty($leave->start_date) && !empty($leave->end_date)) {
                $start_date = new DateTime($leave->start_date);
                $end_date = new DateTime($leave->end_date);
                $total_days = $start_date->diff($end_date)->days + 1;
            } else { $total_days = 'N/A'; }
            ?>
            <th>Total Leave Days:</th>
            <td colspan="3"><?php echo $total_days; ?></td>
        </tr>

        <tr>
            <th>Attached Documents:</th>
            <td colspan="3">
                <?php if (!empty($leave->documents)) : ?>
                    <ul>
                        <?php foreach ($leave->documents as $doc) : ?>
                            <li><?php echo basename($doc); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <th>Employee Signature:</th>
            <td></td>
            <th>PM Signature:</th>
            <td></td>
        </tr>
        <tr>
            <th>HR Signature:</th>
            <td></td>
            <th>MD Signature:</th>
            <td></td>
        </tr>

    </table>
<?php endforeach; ?>
</body>
</html>
