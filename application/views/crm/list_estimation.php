<style>

    #datatable-responsive tbody tr:not(.child) > td:first-child,
    #datatable-responsive thead th:first-child {
        text-align: center !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr:not(.child) > td:first-child:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr:not(.child) > th:first-child:before {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        display: inline-block !important;
        margin-right: 8px !important;
        vertical-align: middle !important;
        background-color: black !important;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > td:first-child:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > th:first-child:before {
        background-color: black !important;
    }

    #datatable-responsive tbody tr.child > td {
        text-align: left !important;
    }

    #datatable-responsive tbody tr.child ul.dtr-details,
    #datatable-responsive tbody tr.child ul.dtr-details > li,
    #datatable-responsive tbody tr.child .dtr-title,
    #datatable-responsive tbody tr.child .dtr-data {
        text-align: left !important;
    }

    #datatable-responsive th,
    #datatable-responsive td {
        padding: 4px 7px !important;
        vertical-align: middle !important;
    }

    #datatable-responsive th:nth-child(7),
    #datatable-responsive td:nth-child(7) {
        width: 8%;
        text-align: center;
        white-space: nowrap !important;
    }

    .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: black !important;
        background-color: white !important;
        border: 1px solid #ccc !important;
        padding: 2px 6px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        min-height: auto !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 2px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 110px !important;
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
        width: 16px;
        margin-right: 3px;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }

</style>
<div class="x_panel">
    <!-- <div class="x_title">
        <h2><i class="fa fa-list"></i> Estimation List</h2>
        <ul class="nav navbar-right panel_toolbox">
            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                    <i class="fa fa-wrench"></i>
                </a>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="#">Settings 1</a>
                    <a class="dropdown-item" href="#">Settings 2</a>
                </div>
            </li>
            <li><a class="close-link"><i class="fa fa-close"></i></a></li>
        </ul>
        <div class="clearfix"></div>
    </div> -->

    <div class="x_content">
        <!-- <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%"> -->
            <table id="datatable-responsive" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Branch</th>
                    <th>Enquiry Code</th>
                    <th>Enquiry Date</th>
                    <th>Estimation Date</th>
                    <th>Prepared By</th>
                    <th>Approval</th>
                    <th>Grand Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($estimations)): $i=1; ?>
                    <?php foreach($estimations as $est): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $est['customer_name'] ?? '' ?></td>
                            <td><?= $est['branch_name'] ?? '' ?></td>
                            <td><?= $est['enquiry_code'] ?? '' ?></td>
                            <td><?= date('d-m-Y', strtotime($est['enquiry_date'])) ?></td>
                            <td><?= date('d-m-Y', strtotime($est['estimation_date'])) ?></td>
                            <td><?= $est['preparedby'] ?? '' ?></td>
                            <td>
                                <?php if($est['approval']==1): ?>
                                    <span class="badge badge-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format($est['grand_total'], 2) ?></td>
                            <td>
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                            data-toggle="dropdown">
                                        Actions <span class="caret"></span>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-right">

                                        <li>
                                            <a target="_blank"
                                            href="<?= base_url('index.php/sales/view_estimation/'.$est['estimation_id']) ?>">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                        </li>
                                
                                        <li>
                                            <a href="<?= base_url('index.php/CRM/view_enquiry/' . $est['enquiry_id'] . '/edit/3') ?>">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>
                            
                                        <li>
                                            <a target="_blank" href="<?= base_url('index.php/sales/print_estimation/'.$est['estimation_id'].'/'.$est['enquiry_id']) ?>">
                                                <i class="fa fa-print"></i> Print
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>

                            <!-- <td>
                               <a href="<?= base_url('index.php/CRM/view_enquiry/' . $est['enquiry_id'] . '/edit/3') ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-edit"></i> Edit
                                </a>

                                <a href="<?= base_url('index.php/sales/view_estimation/'.$est['estimation_id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-eye"></i> View
                                </a>
                                <a href="<?= base_url('index.php/sales/print_estimation/'.$est['estimation_id'].'/'.$est['enquiry_id']) ?>" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fa fa-print"></i> Print
                                </a>
                            </td> -->
                            
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">No estimations found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Initialize DataTables (if not already initialized globally) -->
<script>
$('.datatable').DataTable({ responsive: true });

$(document).ready(function(){
    // menu_status = 1: Site Survey, 2: Quotation, 3: Estimation, etc.
    var activeTab = <?= $menu_status ?>;
    $('.nav-tabs li:nth-child(' + activeTab + ') a').tab('show');
});
</script>

