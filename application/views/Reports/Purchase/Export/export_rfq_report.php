<table border="1" width="100%" cellpadding="5" cellspacing="0">

    <tr>
        <th colspan="5">
            RFQ REPORT
        </th>
    </tr>

    <tr>
        <th>From Date</th>
        <td><?= htmlspecialchars($from); ?></td>

        <th>To Date</th>
        <td><?= htmlspecialchars($to); ?></td>
    </tr>

    <tr>
        <th>Sr. No</th>
        <th>RFQ Code</th>
        <th>RFQ Date</th>
        <th>Supplier</th>
        <th>Created By</th>
    </tr>

    <?php $i = 1; ?>

    <?php foreach ($records as $row) { ?>

        <tr>
            <td><?= $i++; ?></td>

            <td><?= htmlspecialchars($row->rfq_code); ?></td>

            <td>
                <?= date('d-M-Y', strtotime($row->rfq_date)); ?>
            </td>

            <td>
                <?= htmlspecialchars($row->supplier_name); ?>
            </td>

            <td>
                <?= htmlspecialchars($row->rfq_created_by); ?>
            </td>
        </tr>

    <?php } ?>

</table>