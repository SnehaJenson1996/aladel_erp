<table border="1">


<tr>
    <th colspan="8" style="background-color:#D9EAF7; font-size:14px;">
        Quotation Report
    </th>
</tr>

<tr>
    <th colspan="8">
        From <?= htmlspecialchars($from_date) ?>
        To <?= htmlspecialchars($to_date) ?>
    </th>
</tr>

<tr>
    <th>Sl. No</th>
    <th>Quotation Code</th>
    <th>Date</th>
    <th>Customer</th>
    <th>Project</th>
    <th>Status</th>
    <th>Grand Total</th>
    <th>Created By</th>
</tr>

<?php if (!empty($records)) { ?>

    <?php $i = 1; ?>

    <?php foreach ($records as $row) { ?>

        <!-- ================= QUOTATION ================= -->
        <tr>
            <td><?= $i++ ?></td>

            <td>
                <?= htmlspecialchars(
                    $row->quotation_code . '/Rev-' . $row->quotation_revision
                ) ?>
            </td>

            <td>
                <?= htmlspecialchars($row->quotation_date) ?>
            </td>

            <td>
                <?= htmlspecialchars($row->customer_name ?: '-') ?>
            </td>

            <td>
                <?= htmlspecialchars($row->project_name ?: '-') ?>
            </td>

            <td>
                <?= $row->aproval == 1
                    ? 'Approved'
                    : 'Not Approved' ?>
            </td>

            <td>
                <?= htmlspecialchars($row->grand_total ?: '-') ?>
            </td>

            <td>
                <?= htmlspecialchars($row->created ?: '-') ?>
            </td>
        </tr>


        <!-- ================= QUOTATION ITEMS ================= -->
        <?php if (!empty($row->items)) { ?>

            <!-- Section heading -->
            <tr>
                <td colspan="8"
                    style="background-color:#E8E8E8; font-weight:bold; font-size:13px;">
                    Quotation Items -
                    <?= htmlspecialchars(
                        $row->quotation_code . '/Rev-' . $row->quotation_revision
                    ) ?>
                </td>
            </tr>

            <!-- Item headers -->
            <tr>
                <th>Brand</th>
                <th>Item Name</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Amount</th>
                <th>Discount</th>
                <th>Taxable Amount</th>
            </tr>

            <!-- Item rows -->
            <?php foreach ($row->items as $item) { ?>

                <tr>
                    <td>
                        <?= htmlspecialchars(
                            $item->brand_name ?: '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->item_name ?: '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->item_description ?: '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->qty ?? '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->unit_price ?? '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->amount ?? '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->discount_amount ?? '-'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item->taxable_amount ?? '-'
                        ) ?>
                    </td>
                </tr>

            <?php } ?>

        <?php } ?>

        <!-- Space between quotations -->
        <tr>
            <td colspan="8"></td>
        </tr>

    <?php } ?>

<?php } else { ?>

    <tr>
        <td colspan="8">
            No records found
        </td>
    </tr>

<?php } ?>


</table>