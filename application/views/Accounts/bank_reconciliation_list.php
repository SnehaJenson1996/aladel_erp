<div class="card-body">
		<div class="dt-responsive table-responsive">
		<table id="datatable" class="table table-striped" data-toggle="data-table">
    <thead>
        <tr>
            <th>Sr.no</th>
            <th>From Account</th>
            <th>To Account</th>
            <th>Instrument Date</th>
            <th>Amount</th>
            <th>Bank Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <?php $i = 1; ?>

        <?php foreach ($records as $row) : ?>

            <tr>

                <!-- SR NO -->
                <td>
                    <?php echo $i++; ?>
                </td>

                <!-- FROM ACCOUNT -->
                <td>
                    <?php echo !empty($row->from_account)
                        ? $row->from_account
                        : '-'; ?>
                </td>

                <!-- TO ACCOUNT -->
                <td>
                    <?php echo !empty($row->to_account)
                        ? $row->to_account
                        : '-'; ?>
                </td>

                <!-- INSTRUMENT DATE -->
                <td>
                    <?php
                    echo !empty($row->instrument_date)
                        ? date('d-M-Y', strtotime($row->instrument_date))
                        : '-';
                    ?>
                </td>

                <!-- AMOUNT -->
                <td>
                    <?php echo number_format($row->amount_no ?? 0, 2); ?>
                </td>

                <!-- BANK DATE -->
                <td>
                    <?php
                    echo !empty($row->bank_date)
                        ? date('d-M-Y', strtotime($row->bank_date))
                        : '-';
                    ?>
                </td>

                <!-- ACTION -->
                <td>
                    <a href="javascript:confirmcancel(<?php echo $row->reconciliation_id; ?>)"
                       title="Delete"
                       class="delete">
                        Delete
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>

    </tbody>
</table>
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
                    table_name: 'bank_reconciliation',
                    where_key: 'reconciliation_id',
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