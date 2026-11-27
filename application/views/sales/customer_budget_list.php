<style>
    #datatable th,
    #datatable td {
        vertical-align: middle;
    }

    #datatable th:last-child,
    #datatable td:last-child {
        text-align: center;
        white-space: nowrap !important;
    }

    .action-icon-btn {
        padding: 2px 5px !important;
    }

    .action-icon-btn i {
        color: black !important;
    }
</style>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12">

        <div class="x_panel">

            <!-- <div class="x_title">
                <h2>Customer Budget List</h2>

                <div class="clearfix"></div>
            </div> -->

            <div class="x_content">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped" id="datatable">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Budget Ref No</th>
                                <th>Budget Date</th>
                                <th>Customer</th>
                                <th class="text-right">Total Budget</th>
                                <th class="text-right">Used Amount</th>
                                <th class="text-right">Balance Amount</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php 
                        $i = 1;
                        foreach($budget_list as $row)
                        {
                        ?>

                            <tr>
                                <td><?php echo $i++; ?></td>

                                <td>
                                    <?php echo $row->budget_reference; ?>
                                </td>

                                <td>
                                    <?php echo date('d-m-Y', strtotime($row->budget_date)); ?>
                                </td>

                                <td>
                                    <?php echo $row->customer_name; ?>
                                </td>

                                <td class="text-right">
                                    <?php echo number_format($row->total_budget,2); ?>
                                </td>

                                <td class="text-right">
                                    <?php echo number_format($row->used_amount,2); ?>
                                </td>

                                <td class="text-right">
                                    <?php echo number_format($row->balance_amount,2); ?>
                                </td>

                                <td>
                                    <?php echo $row->remarks; ?>
                                </td>

                                <td>
                                    <a href="<?php echo base_url('index.php/Sales/edit_customer_budget/'.$row->budget_id); ?>"
                                       class="btn action-icon-btn btn-xs">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</div>