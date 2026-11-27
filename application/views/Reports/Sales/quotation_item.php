<table class="table table-bordered table-sm">
<thead>
<tr>
    <th>Brand</th>
    <th>Item</th>
    <th>Description</th>
    <th>Qty</th>
    <th>Rate</th>
    <th>Amount</th>
    <th>Discount Amount</th>
    <th>Taxable</th>
</tr>
</thead>
<tbody>
<?php foreach($items as $item){ ?>
<tr>
<td><?= $item->brand_name ?></td>
<td><?= $item->item_name ?></td>
<td><?= $item->item_description ?></td>
<td><?= $item->qty ?></td>
<td><?= $item->unit_price ?></td>
<td><?= $item->amount ?></td>

<td><?= $item->discount_amount ?></td>

<td><?= $item->taxable_amount ?></td>
</tr>
<?php } ?>
</tbody>
</table>