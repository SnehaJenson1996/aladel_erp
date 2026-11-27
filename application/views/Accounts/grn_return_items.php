<?php if (!empty($items)) { ?>

    <?php foreach ($items as $item) { ?>

        <?php
        $product_id =
            (int)$item->product_id;

        $available =
            (float)$item->available_qty;

        $price =
            isset($item->price)
            ? (float)$item->price
            : 0;
        ?>

        <tr>

            <td>
                <input
                    type="checkbox"
                    class="return-product"
                    name="return_product[]"
                    value="<?php echo $product_id; ?>"
                    onchange="update_return_total();"
                    <?php echo ($available <= 0) ? 'disabled' : ''; ?>
                >
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $item->product_name
                );
                ?>
            </td>

            <td>
                <?php
                echo number_format(
                    (float)$item->qty,
                    2
                );
                ?>
            </td>

            <td>
                <?php
                echo number_format(
                    (float)$item->already_returned,
                    2
                );
                ?>
            </td>

            <td>
                <strong>
                    <?php
                    echo number_format(
                        $available,
                        2
                    );
                    ?>
                </strong>
            </td>

            <td>

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control form-control-sm return-price"
                    name="return_price[<?php echo $product_id; ?>]"
                    value="<?php echo number_format($price, 2, '.', ''); ?>"
                    oninput="update_return_total();"
                    <?php echo ($available <= 0) ? 'disabled' : ''; ?>
                >

            </td>

            <td>

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    max="<?php echo $available; ?>"
                    class="form-control form-control-sm return-qty"
                    name="return_qty[<?php echo $product_id; ?>]"
                    value="0"
                    data-product-id="<?php echo $product_id; ?>"
                    onchange="validate_return_qty(this);"
                    oninput="validate_return_qty(this);"
                    <?php echo ($available <= 0) ? 'disabled' : ''; ?>
                >

            </td>

            <td>

                <input
                    type="text"
                    class="form-control form-control-sm return-line-total"
                    value="0.00"
                    readonly
                >

            </td>

        </tr>

    <?php } ?>

<?php } else { ?>

    <tr>

        <td
            colspan="8"
            class="text-center text-danger"
        >
            No items found for this GRN.
        </td>

    </tr>

<?php } ?>