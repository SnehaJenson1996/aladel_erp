<style>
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

<table class="table table-bordered table-striped" id="datatable-responsive">
<thead>
<tr>
<th>#</th>
<th>Return No</th>
<th>Date</th>
<th>GRN</th>
<th>Supplier</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
foreach($records as $r)
{
?>
<tr>
<td><?=$i++;?></td>
<td><?=$r->return_code;?></td>
<td><?=date('d-m-Y',strtotime($r->return_date));?></td>
<td><?=$r->grn_code;?></td>
<td><?=$r->supplier_name;?></td>


<td class="action-column">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                        data-toggle="dropdown">
                                    Actions <span class="caret"></span>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-right">

                                        <li>
                                            <a target="_blank" href="<?php echo base_url() . 'index.php/Purchase/print_purchase_return/' . $r->return_id; ?>" >
                                                <i class="fa fa-print"></i> Print
                                            </a>

                                             
                                        </li>

                                        <li>
                                          <a href="<?php echo base_url() . 'index.php/Purchase/delete_purchase_return/' . $r->return_id; ?>"
   title="Delete"
   onclick="return confirm('Are you sure you want to delete this Purchase Return?');">
    <i class="fa fa-trash"></i> Delete
</a>
                                        </li>

                                </ul>
                            </div>
                        </td>
</tr>
<?php
}
?>
</tbody>
</table>