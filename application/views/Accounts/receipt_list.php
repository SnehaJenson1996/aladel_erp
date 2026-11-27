<div class="card-body">
    <div class="dt-responsive table-responsive">
        <table id="datatable" class="table table-striped" data-toggle="data-table">
            <thead>
                <tr>
                    <th>Sr.no</th>
                    <th>Trans Code</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Narration</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = 1; foreach($receipt as $row) : ?>
                <tr <?php if(isset($row->cancel) && $row->cancel == 1) { echo "class='bg-soft-danger'"; } ?>>
                    <td><?php echo $i; $i++; ?></td>
                    <td>
                        <a target='_blank' href="<?php echo base_url().'index.php/Accounts/view_account_transaction_details/'.$row->voucher_id;?>">
                            <?php echo $row->voucher_code; ?>
                        </a>
                    </td>
                    <td><?php echo $row->customer_name; ?></td>
                    <td><?php echo date('d-M-Y', strtotime($row->voucher_date)); ?></td>
                    <td><?php echo number_format($row->amount, 2); ?></td>
                    <td>
                        <?php 
                            if (isset($row->cancel) && $row->cancel == 1) {
                                echo '<span class="badge bg-danger">Cancelled</span>';
                            } else {
                                echo '<span class="badge bg-success">Posted</span>';
                            }
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($row->narration); ?></td>
                    <td>
                      <?php 
                        // Convert standard base64 to URL-Safe base64
                        $encoded_code = rtrim(strtr(base64_encode($row->voucher_code), '+/', '-_'), '='); 
                        ?>

                        <!-- Edit Direct Voucher -->
                        <a href="<?php echo base_url().'index.php/Accounts/edit_receipt/'.$encoded_code; ?>" title="Edit Receipt">
                            <i class="fa fa-edit" style="color: #007bff; cursor: pointer; margin-right: 10px;"></i>
                        </a>
                        <!-- Print Voucher -->
                        <a target="_blank" href="<?php echo base_url().'index.php/Accounts/print_receipt/'.$row->voucher_code; ?>" title="Print">
                            <i class="fa fa-print" style="color: green; cursor: pointer;"></i>
                        </a>

                        <?php if (isset($row->cancel) && $row->cancel == 0): ?>
                            <a href="javascript:confirmcancel('<?php echo $row->voucher_code; ?>')" title="Delete" class="delete" style="margin-left: 10px;">
                                <i class="fa fa-trash" style="color: red; cursor: pointer;"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>