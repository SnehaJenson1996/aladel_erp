<style>
    #datatable {
        width: 100% !important;
        table-layout: fixed;
    }

    #datatable th,
    #datatable td {
        padding: 4px 6px !important;
        vertical-align: middle !important;
        font-size: 12px !important;
    }

    #datatable th:nth-child(1),
    #datatable td:nth-child(1) {
        width: 8% !important;
        text-align: center;
    }

    #datatable th:nth-child(2),
    #datatable td:nth-child(2) {
        width: 32% !important;
    }

    #datatable th:nth-child(3),
    #datatable td:nth-child(3) {
        width: 20% !important;
    }

    #datatable th:nth-child(4),
    #datatable td:nth-child(4) {
        width: 20% !important;
    }

    #datatable th:nth-child(5),
    #datatable td:nth-child(5) {
        width: 20% !important;
        white-space: nowrap;
        text-align: center;
    }

    .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: black !important;
        background-color: white !important;
        border: 1px solid #ccc !important;
        padding: 2px 5px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        min-height: auto !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 3px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 100px !important;
        padding: 3px 0 !important;
    }

    .action-dropdown .dropdown-menu li a {
        color: black !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        display: block;
        white-space: nowrap;
    }

    .action-dropdown .dropdown-menu li a i {
        color: black !important;
        width: 16px !important;
        margin-right: 3px !important;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }
</style>
<div class="x_panel">
  <div class="x_content">

    <!-- <div class="dt-responsive table-responsive"> -->
        <table id="datatable" class="table table-striped" data-toggle="data-table">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Employee Name</th>
                    <th>Attendance</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($records as $row) { ?>
                    <tr>
                        <td><?php echo $i;
                            $i++; ?></td>
                        <td><?php echo $row->name; ?></td>
                        <td><?php echo $row->attendence; ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->Attendance_date)); ?></td>

                        <td class="action-column">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                        data-toggle="dropdown">
                                    Actions <span class="caret"></span>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-right">

                                        <li>
                                            <a href="<?php echo base_url() . 'index.php/Hr/edit_emp_attendance/' . $row->emp_aId; ?>" title="Edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a href="<?php echo base_url() . 'index.php/Hr/delete_attendance_emp/' . $row->emp_aId; ?>" title="Delete" onclick="return confirmcancel(<?php echo $row->emp_aId; ?>);">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        </li>

                                </ul>
                            </div>
                        </td>

                        <?php /*
                        <td>
                            <a href="<?php echo base_url() . 'index.php/Hr/edit_emp_attendance/' . $row->emp_aId; ?>" title="Edit">Edit<?php echo $this->session->userdata('edit_icon'); ?></a>
                            <a href="<?php echo base_url() . 'index.php/Hr/delete_attendance_emp/' . $row->emp_aId; ?>" title="Delete" onclick="return confirmcancel(<?php echo $row->emp_aId; ?>);">Delete<?php echo $this->session->userdata('delete_icon'); ?></a>
							<!-- <a href="<?php echo base_url() . 'index.php/Hr/delete_leave_application/' . $row->leave_id; ?>" title="Delete" onclick="return confirmcancel(<?php echo $row->leave_id; ?>);"><?php echo $this->session->userdata('delete_icon'); ?></a> -->

                        </td> */ ?>

                    </tr>
                <?php  } ?>
            </tbody>
        </table>
    </div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Static Table End -->



<script>
    function confirmcancel(tid) {
        var r = confirm("Are you sure you want to Delete Record?");
        if (r == true) {
            $.ajax({
                url: "<?php echo base_url() ?>index.php/Ajax/delete_record",
                type: "POST",
                data: {
                    table_name: 'employee_attendance',
                    where_key: 'emp_aId',
                    where_val: tid
                },
                success: function(msg) {
                    if (msg == 1) {
                        // alert("Record deleted");
                        window.location.href = "<?php echo $_SERVER['PHP_SELF'] ?>";
                    } else {
                        alert("Can't Delete record. Data already exist!!!");
                    }
                },
            });
            return true;
        } else
            return false;

    }
</script>