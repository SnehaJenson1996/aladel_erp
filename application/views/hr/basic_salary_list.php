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
        width: 7% !important;
        text-align: center;
    }

    #datatable th:nth-child(2),
    #datatable td:nth-child(2) {
        width: 27% !important;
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
        width: 12% !important;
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
<div class="x_panel">
  <div class="x_content">

    <!-- <div class="dt-responsive table-responsive"> -->
        
        <table id="datatable" class="table table-striped" data-toggle="data-table">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Employee Name</th>
                    <th>Gross Salary</th>
                    <th>Effective Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                $has_active = array(); // records come newest first
                foreach ($records as $row) {
                    if ($row->effective_date > date('Y-m-d')) {
                        $status = array('Upcoming', 'label-info');
                    } elseif (empty($has_active[$row->emp_id])) {
                        $has_active[$row->emp_id] = true;
                        $status = array('Active', 'label-success');
                    } else {
                        $status = array('Previous', 'label-default');
                    } ?>
                
                    <tr>
                        <td><?php echo $i;
                            $i++; ?></td>
                        <td><?php echo $row->name; ?></td>
                        <td><?php echo $row->gross_salary; ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->effective_date)); ?></td>
                        <td><span class="label <?= $status[1] ?>"><?= $status[0] ?></span></td>

                        <td class="action-column">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                        data-toggle="dropdown">
                                    Actions <span class="caret"></span>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-right">

                                        <li>
                                            <a href="<?php echo base_url() . 'index.php/Hr/edit_salary_structure/' . $row->sid; ?>" title="Edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a href="<?php echo base_url() . 'index.php/Hr/delete_basic_salary/' . $row->sid; ?>"
                                            title="Delete"
                                            onclick="return confirmcancel(<?php echo $row->sid; ?>);">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        </li>

                                </ul>
                            </div>
                        </td>

                        <?php /*
                        <td>
                            <a href="<?php echo base_url() . 'index.php/Hr/edit_salary_structure/' . $row->sid; ?>" title="Edit">Edit<?php echo $this->session->userdata('edit_icon'); ?></a> &nbsp;&nbsp;
                            <a href="<?php echo base_url() . 'index.php/Hr/delete_basic_salary/' . $row->sid; ?>" 
                            title="Delete" 
                            onclick="return confirmcancel(<?php echo $row->sid; ?>);">
                                <?php 
                                    $icon = $this->session->userdata('delete_icon');
                                    echo !empty($icon) ? $icon : '<i class="fa fa-trash text-danger"></i> Delete';
                                ?>
                            </a>                        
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
    function confirmcancel() {
        return confirm("Are you sure you want to Delete Record?"); // the link does the delete
    }
</script>