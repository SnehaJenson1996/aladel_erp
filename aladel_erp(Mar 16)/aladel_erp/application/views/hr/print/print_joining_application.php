<?php
// foreach ($comapny_records as $row) {
//     $company_name = $row->company_name;
//     $company_address = $row->company_address;
//     $company_city = $row->company_city;
//     $company_pincode = $row->company_pincode;
//     $company_country = $row->company_country;
//     $company_email_id = $row->company_email_id;
//     $company_telephone = $row->company_telephone;
//     $company_website = $row->company_website;
//     $company_TRN = $row->company_TRN;
// }

// Logged in user (printed by)
$printed_by = $this->session->userdata('user_name') ?? $this->session->userdata('email');
?>
<html>
<head>
    <title>Joining Application</title>
    <style>
        body { font-family: Arial; margin:0; padding:0; }
        main { padding: 10px 20px; }
        table { border-collapse: collapse; width: 100%; font-size: 14px; }
        th, td { padding: 8px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #f0f0f0; }
        .section-header { background-color: #8AB645; color: #fff; font-size: 20px; font-weight: bold; text-align: center; padding: 6px; margin-top: 10px; }
        .sub-header { background-color: #f2f2f2; font-weight: bold; padding: 5px; margin-top: 15px; }
        .table-bordered th { width: 25%; font-weight: normal; background-color: #f9f9f9; }
        .table-bordered td { width: 25%; }

        @media print {
            @page { margin: 20mm 15mm 35mm 15mm; }
            footer { position: fixed; bottom: 0; left: 0; right: 0; width: 100%; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
    </style>
</head>
<body onload="window.print();">
<main>
    <?php if (!empty($records)) :
        foreach ($records as $row) : ?>
    <div class="border-all">
        <!-- Header -->
       

        <!-- Title -->
        <div class="section-header">Joining Application</div>

        <!-- General Information -->
        <div class="sub-header">General Information</div>
        <table class="table-bordered">
            <tr>
                <th>Employee Name</th>
                <td><?php echo $row->user_name; ?></td>
                <th>Direct Manager</th>
                <td></td>
            </tr>
            <tr>
                <th>Employee Number</th>
                <td><?php echo $row->user_code; ?></td>
                <th>Department/Project</th>
                <td><?php foreach ($dept_list as $s) { if ($s->dept_id == $row->dept_id) echo $s->dept_name; } ?></td>
            </tr>
            <tr>
                <th>Designation</th>
                <td></td>
                <th>Passport No</th>
                <td><?php foreach ($record1 as $d) echo $d->document_number; ?></td>
            </tr>
            <tr>
                <th>Mobile No</th>
                <td><?php echo $row->contact_no; ?></td>
                <th>Accommodation</th>
                <td><?php echo $row->Accomodation_provided; ?></td>
            </tr>
            <tr>
                <th>Application Date</th>
                <td><?php echo date('d-M-Y', strtotime($row->joind)); ?></td>
                <th>Receive Offer Letter?</th>
                <td><?php echo ($row->offer_letter == '1') ? 'Yes' : 'No'; ?></td>
            </tr>
        </table>

        <!-- Joining Type -->
        <div class="sub-header">Joining Type</div>
        <table class="table-bordered">
            <tr>
                <th>Resuming After Leave</th>
                <td align="center"><?php echo ($row->joining_type == 'Resuming After Leave') ? '&#10003;' : ''; ?></td>
                <th>Observation Period</th>
                <td align="center"><?php echo ($row->joining_type == 'Observation Period') ? '&#10003;' : ''; ?></td>
            </tr>
            <tr>
                <th>Newly Join</th>
                <td align="center"><?php echo ($row->joining_type == 'Newly Join') ? '&#10003;' : ''; ?></td>
                <th>Other</th>
                <td align="center"><?php echo ($row->joining_type == 'Other') ? '&#10003;' : ''; ?></td>
            </tr>
        </table>

        <p><b>If Other, Please Specify:</b></p>

        <!-- Actual First Joining Date -->
        <div class="sub-header">Actual First Joining Date</div>
        <table class="table-bordered">
            <tr>
                <th>Joining Date</th>
                <td><?php echo date('d-M-Y', strtotime($row->joind)); ?></td>
            </tr>
        </table>

        <!-- Signatures -->
        <div class="sub-header">Signatures</div>
        <table class="table-bordered">
            <tr>
                <th>Employee Signature</th>
                <td></td>
                <th>PM Signature</th>
                <td></td>
            </tr>
            <tr>
                <th>HR Signature</th>
                <td></td>
                <th>MD Signature</th>
                <td></td>
            </tr>
        </table>
    </div>
    <?php endforeach; endif; ?>
</main>


</body>
</html>
