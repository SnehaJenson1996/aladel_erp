<style>

    #datatable th,
    #datatable td {
        vertical-align: middle;
        padding: 5px 8px !important;
        line-height: 1.2;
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
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 3px;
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
        width: 16px;
        margin-right: 3px;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }

    .action-column {
        text-align: center;
        white-space: nowrap;
    }
</style>
<?php
$page_name = $this->uri->segment(1).'/'.$this->uri->segment(2);
$user=$this->session->userdata('user_id');
?>

<div class="x_panel">

<!-- <div class="x_title">

<h2>Proforma Invoice List</h2>

<div class="clearfix"></div>
    <div class="x_title">
        <div class="clearfix"></div> -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
    <!-- </div>
</div> -->

<div class="x_content">

<table id="datatable"

class="table table-striped table-bordered">

<thead>

<tr>

<th>#</th>

<th>PI No</th>

<th>Date</th>

<th>Quotation</th>

<th>Customer</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$i=1;

foreach($pi_list as $row){

?>

<tr>

<td><?=$i++?></td>

<td><?=$row['pi_code']?></td>

<td><?=date('d-m-Y',strtotime($row['pi_date']))?></td>

<td><?=$row['quotation_code']?></td>

<td><?=$row['customer_name']?></td>

<td class="action-column">
    <div class="dropdown action-dropdown">

        <button class="btn btn-default btn-xs dropdown-toggle"
                type="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false">
            Actions <span class="caret"></span>
        </button>

        <ul class="dropdown-menu dropdown-menu-right">

            <li>
                <a target="_blank"
                    href="<?php echo base_url().'index.php/Sales/edit_qtn_proforma_invoice/'.$row['pi_id'];?>">
                    <i class="fa fa-pencil"></i> Edit
                </a>
            </li>

            <li>
                <a target="_blank"
                    href="<?=base_url()?>index.php/Document_controller/print_qtn_proforma_invoice/<?=$row['pi_id']?>">
                    <i class="fa fa-print"></i> Print
                </a>
            </li>

        </ul>
    </div>
</td>

<!-- <td>
    <a href="<?php echo base_url().'index.php/Sales/edit_qtn_proforma_invoice/'.$row['pi_id'];?>" target="_blank" title="Edit" style="margin-right:10px;">
        <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
    </a>

    <a href="<?=base_url()?>index.php/Document_controller/print_qtn_proforma_invoice/<?=$row['pi_id']?>" target="_blank" title="Print" style="margin-right:10px;">
        <i class="fa fa-print"></i> 
    </a>

</td> -->

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>