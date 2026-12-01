<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resignaion Application</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 17px;
        }

        table {
            border: 1px solid black;
            border-collapse: collapse;
            font-size: 11px;
        }

        th,
        td {
            padding: 2px;
        }
    </style>


</head>

<body onload="window.print();">

    <body>
      <?php
$row = $resignation; // single object
?>
                <div class="border-all">
                    <table border="0px" style="font-size: 18px;" width="100%">
                        <!-- <tr>
                            <td></td>
                            <td>
                                <table style="margin-top: 0%;" width="100%">
                                    <tr>
                                        <td colspan="2" align="Left">
                                            <img style="width: 50%; height: 100px;" src="<?php echo base_url() ?>public/logo/header1.png" />
                                        </td>
                                      
                                    </tr>
                                </table>
                            </td>
                        </tr> -->
                        <tr>
                            <td colspan="2">
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" class="text_font" style=" background-color: #ff0080;">
                                        <tr>
                                            <td align="center" style="font-size:25px;">Resignation Application</td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" class="text_font">
                                        <tr>
                                            <th>General Information</th>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <!-- Proper nesting of the last table within the structure -->
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" height="80px" class="table-bordered" style="border: 1px solid black;">
                                        <tbody>

                                            <tr>
                                                <th>Resignation Code:</th>
                                                <td><?php echo html_escape($row->resign_code); ?></td>
                                                <th></th>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th>Employee Name:</th>
                                                <td><?php echo $row->employee_name; ?></td>
                                                <th>Joining Date:</th>
<td>
   <?php
if (!empty($row->jdate) && $row->jdate != '0000-00-00' && strtotime($row->jdate) !== false) {
    echo date('d-M-Y', strtotime($row->jdate));
} else {
    echo '';
}
?>
</td>

                                            </tr>
                                            <tr>
                                                <th>Employee Number:</th>
                                                <td><?php echo $row->user_code; ?></td>
                                                <th>Joining Date From Last Leave:</th>
                                                <td> <?php echo !empty($rejoined_on) ? date('d-M-Y', strtotime($rejoined_on)) : '-'; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Designation:</th>
                                                <td><?php echo $row->designation_name; ?></td>
                                                
                                            </tr>
                                            <tr>
                                                <th>Mobile No:</th>
                                                <td><?php echo $row->mobile; ?></td>
                                                <!-- <th>Passport No:</th>
                                                <td> <?php foreach ($record1 as $d) : ?>
                                                        <?php echo $d->document_number; ?>
                                                    <?php endforeach ?></td> -->

                                                      <th>Resignation Date:</th>
                                                <td><?php echo date('d-M-Y', strtotime($row->resignation_date)); ?></td>
                                            </tr>
                                            <!-- <tr>
                                              
                                                <th>Accommodation:</th>
                                                <td><?php echo $row->Accomodation_provided; ?></td>

                                            </tr> -->

                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td> </td>
                            <td> </td>
                            <td> </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <!-- Proper nesting of the last table within the structure -->
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" height="80px" class="table-bordered" style="border: 1px solid black;">
                                        <tbody>
                                            <tr>
                                                <th>Resignation Reasons</th>
                                                <th>
                                                    Resignation Doc Checklist
                                                </th>
                                            </tr>
                                            <tr>
                                                <td><?php echo $row->reason; ?></td>
                                                <td>
                                                    <?php if (empty($documents)) { ?>
                                                        No documents attached
                                                    <?php } else { foreach ($documents as $i => $doc) { ?>
                                                        &#10003; <?php echo html_escape($doc->document_name ?: 'Document ' . ($i + 1) . ' (type not selected)'); ?><br>
                                                    <?php } } ?>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>


                        <!-- <tr>
                            <td colspan="2">
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" class="text_font">
                                        <tr>
                                            <th>Notice Period Details </th>


                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr> -->

                        <!-- <tr>
                            <td colspan="2">
                                                --> <!-- Proper nesting of the last table within the structure --> <!--
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" height="80px" class="table-bordered" style="border: 1px solid black;">
                                        <tbody>

                                            <tr>
                                                <th>Resuming After Leave</th>
                                                <td style="text-align: center; font-size: 15px; vertical-align: middle;" <?php if ($row->joining_type == 'Resuming After Leave') echo 'selected'; ?>>
                                                    <?php echo ($row->joining_type == 'Resuming After Leave') ? '&#10003;' : ''; ?>
                                                </td>
                                                <th>Observation Period </th>
                                                <td style="text-align: center; font-size: 15px; vertical-align: middle;" <?php if ($row->joining_type == 'Observation Period') echo 'selected'; ?>>
                                                    <?php echo ($row->joining_type == 'Observation Period') ? '&#10003;' : ''; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Newly Join </th>
                                                <td style="text-align: center; font-size: 15px; vertical-align: middle;" <?php if ($row->joining_type == 'Newly Join') echo 'selected'; ?>>
                                                    <?php echo ($row->joining_type == 'Newly Join') ? '&#10003;' : ''; ?>
                                                </td>
                                                <th>Other</th>
                                                <td style="text-align: center; font-size: 15px; vertical-align: middle;" <?php if ($row->joining_type == 'Other') echo 'selected'; ?>>
                                                    <?php echo ($row->joining_type == 'Other') ? '&#10003;' : ''; ?>
                                                </td>

                                            </tr>




                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr> -->
                        <tr>
                            <td>

                            <th style="font-size: 13px;"><b>Notice Period Details</b></th>


                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <!-- Proper nesting of the last table within the structure -->
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" height="80px" class="table-bordered" style="border: 1px solid black;">
                                        <tbody>

                                            <tr>
                                                <th>Employee Signature:</th>
                                                <td></td>
                                                <th>PM Signature: </th>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th>HR Signature: </th>
                                                <td></td>
                                                <th>MD Signature: </th>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" class="text_font">
                                        <tr>
                                            <th>Effective Start Date:</th>
                                            <td> <?php echo date('d-M-Y', strtotime($row->resignation_date)); ?></td>

                                            <th>Effective Last Working Date:</th>
                                            <td> <?php echo date('d-M-Y', strtotime($row->last_working_date)); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Total Notice Period Days:</th>
                                            <td> <?php echo $this->Hr_model->notice_days($row->resignation_date, $row->last_working_date); ?></td>

                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <!-- Proper nesting of the last table within the structure -->
                                <div class="border-all">
                                    <table cellspacing="0px" cellpadding="0px" width="100%" height="80px" class="table-bordered" style="border: 1px solid black;">
                                        <tbody>

                                            <tr>
                                                <th>Employee Signature:</th>
                                                <td></td>
                                                <th>PM Signature: </th>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th>HR Signature: </th>
                                                <td></td>
                                                <th>MD Signature: </th>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>


                    </table>
                   
                </div>
       
    </body>

</html>