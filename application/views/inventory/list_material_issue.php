<style>
    th {
        background: #f5f5f5;
        font-weight: bold;
    }
    td, th {
        vertical-align: middle !important;
    }

    #datatable-responsive th:nth-child(2),
    #datatable-responsive td:nth-child(2) {
        width: 8% !important;
        min-width: 80px !important;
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


<div class="container">
    <!-- <h3>Material Issues</h3> -->

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

<table id="datatable-responsive" class="table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>MI Code</th>
                <th>Project</th>
                <th>Customer</th>
                <th>Branch</th>
                <th>Issue Date</th>
                <!-- <th>Issued By</th> -->
                <th>Status</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>
            <?php if (!empty($material_issues)): ?>
                <?php foreach($material_issues as $i => $mi): ?>
                    <tr>
                        <td><?= $i + 1; ?></td>
                        <td><?= $mi['mi_code']; ?></td>
                        <td><?= $mi['project_name']; ?></td>
                        <td><?= $mi['customer_name']; ?></td>
                        <td><?= $mi['branch_name']; ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($mi['issue_date'])); ?></td>
                        <!-- <td>
                            <?php
                                // If you have issued_by_name from users table
                                echo isset($mi['issued_by_name']) ? $mi['issued_by_name'] : '-';
                            ?>
                        </td> -->
                        <td><?= $mi['status']; ?></td>

                         <td class="all action-column">
        <div class="dropdown action-dropdown">
            <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                    data-toggle="dropdown">
                Actions <span class="caret"></span>
            </button>

            <ul class="dropdown-menu dropdown-menu-right">

               <li>
    <a href="<?= base_url('index.php/Inventory/view_material_issue/'.$mi['mi_id']); ?>">
        <i class="fa fa-eye"></i> View
    </a>
</li>

                <li>
 <a href="<?= base_url('index.php/Inventory/delete_material_issue/'.$mi['mi_id']); ?>"
                     onclick="return confirm('Are you sure you want to delete this Material Request?');">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </li>

            </ul>
        </div>
    </td>


                        
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">No Material Issues found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<script>
$(document).ready(function () {
    if (!$.fn.DataTable.isDataTable('#datatable-responsive')) {
        $('#datatable-responsive').DataTable({
            responsive: true
        });
    }
});
</script>
