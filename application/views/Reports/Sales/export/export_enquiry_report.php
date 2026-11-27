<h2 style="text-align:center; font-weight:bold;">ENQUIRY REPORT</h2>

<table border="1">
    <thead>
        <tr>
            <th>Sl.no</th>
            <th>Enquiry Code</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Project</th>
            <th>Sales Person</th>
            <th>Created By</th>
            <th>Last Updated By</th>
        </tr>
    </thead>

    <tbody>
        <?php $i = 1; ?>

        <?php foreach ($records as $row) { ?>

            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($row->enquiry_code); ?></td>
                <td><?= htmlspecialchars($row->enquiry_date); ?></td>
                <td><?= htmlspecialchars($row->customer_name); ?></td>
                <td><?= htmlspecialchars($row->project_name); ?></td>
                <td><?= htmlspecialchars($row->sales_person); ?></td>
                <td><?= htmlspecialchars($row->created); ?></td>
                <td><?= htmlspecialchars($row->last_updated); ?></td>
            </tr>

        <?php } ?>
    </tbody>
</table>