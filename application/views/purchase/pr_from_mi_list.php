<style>

    #datatable-responsive {
        width: 100% !important;
        table-layout: auto;
    }

    #datatable-responsive th,
    #datatable-responsive td {
        padding: 6px 8px !important;
        white-space: nowrap;
        vertical-align: middle !important;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child,
    table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child {
        padding-left: 28px !important;
        position: relative;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child:before {
        background-color: black !important;
        border: 1px solid black !important;
        color: white !important;
        top: 50% !important;
        left: 7px !important;
        transform: translateY(-50%) !important;
        line-height: 14px !important;
        text-align: center !important;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > td:first-child:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > th:first-child:before {
        background-color: black !important;
        border-color: black !important;
        color: white !important;
    }

    #datatable-responsive th:nth-child(1),
    #datatable-responsive td:nth-child(1) {
        width: 45px !important;
    }

    #datatable-responsive th:nth-child(2),
    #datatable-responsive td:nth-child(2) {
        width: 100px !important;
    }

    #datatable-responsive th:nth-child(3),
    #datatable-responsive td:nth-child(3) {
        width: 90px !important;
    }

    #datatable-responsive th:nth-child(4),
    #datatable-responsive td:nth-child(4) {
        width: 110px !important;
    }

    #datatable-responsive th:nth-child(5),
    #datatable-responsive td:nth-child(5) {
        width: 100px !important;
    }

    #datatable-responsive th:nth-child(6),
    #datatable-responsive td:nth-child(6) {
        width: 85px !important;
    }

    #datatable-responsive th:nth-child(7),
    #datatable-responsive td:nth-child(7) {
        width: 120px !important;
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
        <?php if ($message = $this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= html_escape($message) ?></div>
        <?php endif; ?>
        <?php if ($message = $this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= html_escape($message) ?></div>
        <?php endif; ?>
        <table id="datatable-responsive"
               class="table table-striped table-bordered dt-responsive nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>PR Code</th>
                    <th>PR Date</th>
                    <th>Material Issue</th>
                    <th>Branch</th>
                    <th>Supplier</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($pr_list)) { 
                    $i = 1;
                    foreach ($pr_list as $pr) { ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $pr->pr_code ?></td>
                        <td><?= date('d-m-Y', strtotime($pr->pr_date)) ?></td>
                        <td><?= $pr->mi_code ?></td>
                        <td><?= $pr->branch_name ?></td>
                        <td><?= $pr->supplier_name ?></td>
                        <td class="action-column">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                        data-toggle="dropdown">
                                    Actions <span class="caret"></span>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-right">

                               
                                        <li>
                                            <a href="<?= base_url('index.php/Purchase/edit_pr_from_mi/'.$pr->pr_id) ?>" title="Edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>
                                   
                                        <li>
                                            <a href="<?= base_url('index.php/Purchase/delete_pr/'.$pr->pr_id) ?>"
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this PR?');">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        </li>
                                    

                                </ul>
                            </div>
                        </td>

                        <?php /*
                        <td>
                            <!-- View Button -->
                            <!-- <a href="<?= base_url('index.php/Purchase/view_pr/'.$pr->pr_id) ?>"
                               class="btn btn-info btn-xs" title="View">
                                <i class="fa fa-eye"></i>
                            </a> -->

                            <!-- Edit Button -->
                            <a href="<?= base_url('index.php/Purchase/edit_pr_from_mi/'.$pr->pr_id) ?>"
                               class="btn btn-warning btn-xs" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>

                            <!-- Delete Button -->
                            <a href="<?= base_url('index.php/Purchase/delete_pr/'.$pr->pr_id) ?>"
                               class="btn btn-danger btn-xs"
                               title="Delete"
                               onclick="return confirm('Are you sure you want to delete this PR?');">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td> */ ?>

                        
                    </tr>
                <?php } } ?>
            </tbody>
        </table>
    </div>
</div>
