<?php foreach($items as $row){ ?>

<tr>

    <td>
        <input type="checkbox"
               class="itemChk"
               data-itemid="<?= $row->product_id;?>"
               data-item="<?= $row->product_description;?>"
               data-qty="<?= $row->order_quantity;?>"
               data-rate="<?= $row->unit_price;?>"
               data-amount="<?= $row->total_amount;?>">
    </td>

    <td><?= $row->product_description;?></td>
    <td><?= $row->order_quantity;?></td>
    <td><?= number_format($row->unit_price,2);?></td>
    <td><?= number_format($row->total_amount,2);?></td>

</tr>

<?php } ?>