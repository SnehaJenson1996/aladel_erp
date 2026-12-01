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
        width: 24% !important;
    }

    #datatable th:nth-child(3),
    #datatable td:nth-child(3) {
        width: 18% !important;
    }

    #datatable th:nth-child(4),
    #datatable td:nth-child(4) {
        width: 14% !important;
    }

    #datatable th:nth-child(5),
    #datatable td:nth-child(5) {
        width: 22% !important;
    }

    #datatable th:nth-child(6),
    #datatable td:nth-child(6) {
        width: 14% !important;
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
<?php
// Days until expiry; negative means already expired
$days_left = function ($date) {
    return (int) round((strtotime($date) - strtotime(date('Y-m-d'))) / 86400);
};
$expired = $due = 0;
foreach ($records as $row) {
    $d = $days_left($row->expiry_date);
    if ($d < 0) {
        $expired++;
    } elseif ($d <= 30) {
        $due++;
    }
}
?>
<div class="x_panel">
  <div class="x_content">

    <?php if ($expired || $due) { ?>
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i>
            <?= $expired ?> document(s) expired, <?= $due ?> expiring within 30 days.
        </div>
    <?php } ?>

    <!-- <div class="dt-responsive table-responsive"> -->
        <table id="datatable" class="table table-striped" data-toggle="data-table">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Document Name</th>
                    <th>Document No</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($records as $row) { ?>
                    <tr>
                        <td><?php echo $i;
                            $i++; ?></td>
                        <td><?php echo $row->document_name; ?></td>
                        <td><?php echo $row->card_no; ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->expiry_date)); ?></td>
                        <td>
                            <?php $d = $days_left($row->expiry_date);
                            if ($d < 0) { ?>
                                <span class="label label-danger">Expired</span>
                            <?php } elseif ($d <= 30) { ?>
                                <span class="label label-warning"><?= $d === 0 ? 'Expires today' : 'Expires in ' . $d . ' day(s)' ?></span>
                            <?php } else { ?>
                                <span class="label label-success">Valid</span>
                            <?php } ?>
                        </td>

                        <td class="action-column">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                        data-toggle="dropdown">
                                    Actions <span class="caret"></span>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-right">

                                        <li>
                                            <a href="<?php echo base_url() . 'index.php/Hr/edit_corporate_file/' . $row->cop_id; ?>" title="Edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a href="<?php echo base_url() . 'index.php/Hr/delete_corporate_file/' . $row->cop_id; ?>" title="Delete" onclick="return confirmcancel(<?php echo $row->cop_id; ?>);">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        </li>

                                </ul>
                            </div>
                        </td>

                        <?php /*
                        <td>
                            <a href="<?php echo base_url() . 'index.php/Hr/edit_corporate_file/' . $row->cop_id; ?>" title="Edit">Edit<?php echo $this->session->userdata('edit_icon'); ?></a>
                            <a href="<?php echo base_url() . 'index.php/Hr/delete_corporate_file/' . $row->cop_id; ?>" title="Delete" onclick="return confirmcancel(<?php echo $row->cop_id; ?>);">Delete<?php echo $this->session->userdata('delete_icon'); ?></a>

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
                    table_name: 'corporate_file',
                    where_key: 'cop_id',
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