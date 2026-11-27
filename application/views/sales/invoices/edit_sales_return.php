<!-- edit_sales_return.php -->

<?php
$isPosted = (
    strtolower(trim($sales_return['return_status'] ?? 'Draft')) === 'posted'
);
?>

<div class="clearfix"></div>

<div class="x_panel">
    <div class="x_content">

        <form class="form-horizontal"
              id="invoice_form"
              method="post"
              action="<?= base_url('index.php/Sales/update_sales_return/' . $sales_return_id) ?>"
              onsubmit="return validateReturnForm();">

           <input type="hidden"
       name="return_status"
       id="return_status"
       value="<?= $sales_return['return_status'] ?? 'Draft' ?>">

            <div class="container p-3 border rounded" style="background:#f9f9f9;">

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label>Select Delivery Challan</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['delivery_code'] ?? '' ?>"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Sales Order</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['so_code'] ?? '' ?>"
                               readonly>
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-md-6">
                        <label>Invoice Code</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['invoice_code'] ?? '' ?>"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Invoice Date</label>

                        <input type="date"
                               class="form-control"
                               value="<?= $invoice['invoice_date'] ?? '' ?>"
                               readonly>
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-md-6">
                        <label>Quotation Code</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['quotation_code'] ?? '' ?>"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Quotation Date</label>

                        <input type="date"
                               class="form-control"
                               value="<?= $invoice['quotation_date'] ?? '' ?>"
                               readonly>
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-md-6">
                        <label>Customer Name</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['customer_name'] ?? '' ?>"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Customer TRN</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['customer_TR_no'] ?? '' ?>"
                               readonly>
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-md-6">
                        <label>Delivery Mode</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['delivery_mode'] ?? '' ?>"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Delivered By</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['deliverd_by'] ?? '' ?>"
                               readonly>
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-md-6">
                        <label>Branch</label>

                        <input type="text"
                               class="form-control"
                               value="<?= $invoice['branch_name'] ?? '' ?>"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Sales Return Date</label>

                        <input type="date"
                               class="form-control"
                               name="sales_return_date"
                               value="<?= $sales_return['sales_return_date'] ?? date('Y-m-d') ?>">
                    </div>

                </div>

            </div>


            <!-- PRODUCTS -->

            <div class="row mb-3 mt-3">

                <div class="table-responsive">

                    <table class="table table-striped table-bordered"
                           id="sales_return_table">

                        <thead>

                            <tr>
                                <th>Product Code</th>
                                <th>Description</th>
                                <th>Delivered Quantity</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Return Quantity</th>
                                <th>Reason</th>
                                <th>Product Condition</th>
                                <th>Remark</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php if (!empty($products)): ?>

                            <?php foreach ($products as $prod): ?>

                                <tr>

                                    <td>
                                        <?= $prod['item_name'] ?? '' ?>

                                        <?php if (!empty($prod['item_code'])): ?>
                                            (<?= $prod['item_code'] ?>)
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $prod['product_description'] ?? '' ?>
                                    </td>

                                    <td>
                                        <?= $prod['deliver_quantity'] ?? 0 ?>
                                    </td>

                                    <td>
                                        <?= $prod['unit_name'] ?? ($prod['unit_id'] ?? '') ?>
                                    </td>

                                    <td>

                                        <?= number_format(
                                            (float)($prod['unit_price'] ?? 0),
                                            2
                                        ) ?>

                                        <input type="hidden"
                                               name="unit_price[<?= $prod['product_id'] ?>]"
                                               value="<?= $prod['unit_price'] ?? 0 ?>">

                                    </td>


                                    <td class="total_amount"
                                        data-unit-price="<?= $prod['unit_price'] ?? 0 ?>"
                                        data-delivered-qty="<?= $prod['deliver_quantity'] ?? 0 ?>">

                                        <?= number_format(
                                            (float)($prod['return_quantity'] ?? 0)
                                            *
                                            (float)($prod['unit_price'] ?? 0),
                                            2
                                        ) ?>

                                    </td>


                                    <!-- RETURN QTY -->

                                    <td>

                                        <input type="number"
                                               name="return_quantity[<?= $prod['product_id'] ?>]"
                                               class="form-control"
                                               min="0"
                                               max="<?= $prod['deliver_quantity'] ?? 0 ?>"
                                               value="<?= $prod['return_quantity'] ?? 0 ?>">

                                    </td>


                                    <!-- REASON -->

                                    <td>

                                        <?php
                                        $selected_reason =
                                            $prod['return_reason'] ?? '';
                                        ?>

                                        <select class="form-control"
                                                name="return_reason[<?= $prod['product_id'] ?>]">

                                            <option value="">
                                                --Select Reason--
                                            </option>

                                            <option value="Damaged"
                                                <?= $selected_reason == 'Damaged'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Damaged
                                            </option>

                                            <option value="Defective"
                                                <?= $selected_reason == 'Defective'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Defective
                                            </option>

                                            <option value="Wrong Product"
                                                <?= $selected_reason == 'Wrong Product'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Wrong Product
                                            </option>

                                            <option value="Changed Mind"
                                                <?= $selected_reason == 'Changed Mind'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Changed Mind
                                            </option>

                                            <option value="Late Delivery"
                                                <?= $selected_reason == 'Late Delivery'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Late Delivery
                                            </option>

                                            <option value="Other"
                                                <?= $selected_reason == 'Other'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Other
                                            </option>

                                        </select>

                                    </td>


                                    <!-- CONDITION -->

                                    <td>

                                        <?php
                                        $selected_condition =
                                            $prod['product_condition'] ?? '';
                                        ?>

                                        <select class="form-control"
                                                name="product_condition[<?= $prod['product_id'] ?>]">

                                            <option value="">
                                                --Select Condition--
                                            </option>

                                            <option value="Damaged"
                                                <?= $selected_condition == 'Damaged'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Damaged
                                            </option>

                                            <option value="Good"
                                                <?= $selected_condition == 'Good'
                                                    ? 'selected'
                                                    : '' ?>>
                                                Good
                                            </option>

                                        </select>

                                    </td>


                                    <!-- REMARK -->

                                    <td>

                                        <textarea class="form-control mt-1"
                                                  name="remark[<?= $prod['product_id'] ?>]"
                                                  rows="2"
                                                  placeholder="Remark"><?= htmlspecialchars(
                                                      $prod['return_remark'] ?? ''
                                                  ) ?></textarea>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="10"
                                    class="text-center">
                                    No products found
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- RETURN TOTALS -->

            <div class="row mb-3">

                <div class="col-md-3">
                    <label>Sub Total</label>

                    <input type="text"
                           class="form-control"
                           name="sub_total"
                           value="<?= $sales_return['sub_total'] ?? '0.00' ?>"
                           readonly>
                </div>


                <div class="col-md-1">
                    <label>Discount %</label>

                    <input type="text"
                           class="form-control"
                           name="discount_per"
                           value="<?= $sales_return['discount_percentage'] ?? 0 ?>"
                           readonly>
                </div>


                <div class="col-md-2">
                    <label>Discount Amt</label>

                    <input type="text"
                           class="form-control"
                           name="discount_amt"
                           value="<?= $sales_return['discount_amount'] ?? '0.00' ?>"
                           readonly>
                </div>


                <div class="col-md-1">
                    <label>VAT %</label>

                    <input type="text"
                           class="form-control"
                           name="vat_per"
                           value="<?= $sales_return['vat_percentage'] ?? 0 ?>"
                           readonly>
                </div>


                <div class="col-md-2">
                    <label>VAT Amt</label>

                    <input type="text"
                           class="form-control"
                           name="vat_amount"
                           value="<?= $sales_return['vat_amount'] ?? '0.00' ?>"
                           readonly>
                </div>


                <div class="col-md-3">
                    <label>Grand Total</label>

                    <input type="text"
                           class="form-control"
                           name="grand_total"
                           value="<?= $sales_return['grand_total'] ?? '0.00' ?>"
                           readonly>
                </div>

            </div>


          <!-- TERMS -->

<div class="row mb-3">

    <div class="col-md-6">

        <label>Validity</label>

        <textarea class="form-control"
                  name="validity"
                  rows="2"
                  <?= $isPosted ? 'readonly' : '' ?>><?= htmlspecialchars(
                      $sales_return['validity']
                      ?? $invoice['validity']
                      ?? ''
                  ) ?></textarea>

    </div>

    <div class="col-md-6">

        <label>Payment Terms</label>

        <textarea class="form-control"
                  name="payment_term"
                  rows="2"
                  <?= $isPosted ? 'readonly' : '' ?>><?= htmlspecialchars(
                      $sales_return['payment_term']
                      ?? $invoice['payment_term']
                      ?? ''
                  ) ?></textarea>

    </div>

</div>


<div class="row mb-3">

    <div class="col-md-6">

        <label>Delivery Terms</label>

        <textarea class="form-control"
                  name="delivery_term"
                  rows="2"
                  <?= $isPosted ? 'readonly' : '' ?>><?= htmlspecialchars(
                      $sales_return['delivery_term']
                      ?? $invoice['delivery_term']
                      ?? ''
                  ) ?></textarea>

    </div>

    <div class="col-md-6">

        <label>Terms & Conditions</label>

        <textarea class="form-control"
                  name="terms_and_condition"
                  rows="2"
                  <?= $isPosted ? 'readonly' : '' ?>><?= htmlspecialchars(
                      $sales_return['terms_and_condition']
                      ?? $invoice['terms_and_condition']
                      ?? ''
                  ) ?></textarea>

    </div>

</div>


<!-- MASTER REMARK -->

<div class="row mb-3">

    <div class="col-md-12">

        <label>Remarks</label>

        <textarea class="form-control"
                  name="sales_return_remark"
                  rows="3"
                  <?= $isPosted ? 'readonly' : '' ?>><?= htmlspecialchars(
                      $sales_return['remark']
                      ?? $invoice['remark']
                      ?? ''
                  ) ?></textarea>

    </div>

</div>
            <!-- BILLING / SHIPPING -->

            <div class="row mb-3">

                <div class="col-md-6">

                    <label>Billing Address</label>

                    <textarea class="form-control"
                              rows="2"
                              readonly><?= $invoice_address['billing_customer_address'] ?? '' ?></textarea>

                </div>

                <div class="col-md-6">

                    <label>Shipping Address</label>

                    <textarea class="form-control"
                              rows="2"
                              readonly><?= $invoice_address['shipping_address'] ?? '' ?></textarea>

                </div>

            </div>


            <div class="row mb-3">

                <div class="col-md-6">

                    <label>Billing City</label>

                    <input type="text"
                           class="form-control"
                           value="<?= $invoice_address['billing_emirates'] ?? '' ?>"
                           readonly>

                </div>

                <div class="col-md-6">

                    <label>Shipping City</label>

                    <input type="text"
                           class="form-control"
                           value="<?= $invoice_address['shipping_emirate'] ?? '' ?>"
                           readonly>

                </div>

            </div>


            <!-- BUTTONS -->

           <div class="row">

    <div class="col-md-12 text-end">

        <button type="button"
                class="btn btn-secondary"
                onclick="window.history.back();">

            <i class="fa fa-arrow-left"></i>
            Back

        </button>


        <?php if (!$isPosted): ?>

            <button type="submit"
                    class="btn btn-warning"
                    onclick="document.getElementById('return_status').value='Draft'">

                <i class="fa fa-save"></i>
                Update Draft

            </button>


            <button type="submit"
                    class="btn btn-success"
                    onclick="document.getElementById('return_status').value='Posted'">

                <i class="fa fa-check"></i>
                Post Return

            </button>

        <?php else: ?>

            <span class="badge badge-success"
                  style="padding:9px 15px; font-size:13px;">
                <i class="fa fa-check"></i>
                Posted
            </span>

        <?php endif; ?>

    </div>

</div>
            </div>

        </form>

    </div>
</div>


<script>

function validateReturnForm()
{
    let valid = true;
    let errorMsg = "";
    let firstInvalid = null;

    document.querySelectorAll(
        "input[name^='return_quantity']"
    ).forEach((quantity, index) => {

        let row = quantity.closest("tr");

        let reason =
            row.querySelector(
                "select[name^='return_reason']"
            );

        let condition =
            row.querySelector(
                "select[name^='product_condition']"
            );

        let maxQty =
            parseFloat(quantity.getAttribute('max')) || 0;

        let qty =
            parseFloat(quantity.value) || 0;


        if (qty < 0) {

            valid = false;

            errorMsg +=
                `Row ${index + 1}: Please enter valid return quantity.\n`;

            quantity.classList.add("is-invalid");

            if (!firstInvalid) {
                firstInvalid = quantity;
            }

        } else if (qty > maxQty) {

            valid = false;

            errorMsg +=
                `Row ${index + 1}: Return quantity cannot exceed delivered quantity (${maxQty}).\n`;

            quantity.classList.add("is-invalid");

            if (!firstInvalid) {
                firstInvalid = quantity;
            }

        } else {

            quantity.classList.remove("is-invalid");
        }


        // Reason and condition required only for returned item
        if (qty > 0) {

            if (!reason || reason.value.trim() === "") {

                valid = false;

                errorMsg +=
                    `Row ${index + 1}: Please select return reason.\n`;

                reason.classList.add("is-invalid");

                if (!firstInvalid) {
                    firstInvalid = reason;
                }

            } else {

                reason.classList.remove("is-invalid");
            }


            if (!condition || condition.value.trim() === "") {

                valid = false;

                errorMsg +=
                    `Row ${index + 1}: Please select product condition.\n`;

                condition.classList.add("is-invalid");

                if (!firstInvalid) {
                    firstInvalid = condition;
                }

            } else {

                condition.classList.remove("is-invalid");
            }
        }

    });


    if (!valid) {

        alert(errorMsg);

        if (firstInvalid) {
            firstInvalid.focus();
        }

        return false;
    }

    return true;
}


function calculateTotals()
{
    let subTotal = 0;

    document.querySelectorAll(
        "#sales_return_table tbody tr"
    ).forEach(row => {

        let totalCell =
            row.querySelector('.total_amount');

        let returnQtyInput =
            row.querySelector(
                "input[name^='return_quantity']"
            );

        // Ignore "No products found" row
        if (!totalCell || !returnQtyInput) {
            return;
        }

        let deliveredQty =
            parseFloat(
                totalCell.dataset.deliveredQty
            ) || 0;

        let unitPrice =
            parseFloat(
                totalCell.dataset.unitPrice
            ) || 0;

        let returnQty =
            parseFloat(returnQtyInput.value) || 0;


        if (returnQty > deliveredQty) {

            returnQty = deliveredQty;

            returnQtyInput.value =
                deliveredQty;

            alert(
                "Return quantity cannot exceed delivered quantity!"
            );
        }


        let rowTotal =
            returnQty * unitPrice;

        totalCell.textContent =
            rowTotal.toFixed(2);

        subTotal += rowTotal;
    });


    let discountPer =
        parseFloat(
            document.querySelector(
                "input[name='discount_per']"
            ).value
        ) || 0;


    let vatPer =
        parseFloat(
            document.querySelector(
                "input[name='vat_per']"
            ).value
        ) || 0;


    let discountAmt =
        subTotal * discountPer / 100;

    let taxableAmount =
        subTotal - discountAmt;

    let vatAmt =
        taxableAmount * vatPer / 100;

    let grandTotal =
        taxableAmount + vatAmt;


    document.querySelector(
        "input[name='sub_total']"
    ).value = subTotal.toFixed(2);


    document.querySelector(
        "input[name='discount_amt']"
    ).value = discountAmt.toFixed(2);


    document.querySelector(
        "input[name='vat_amount']"
    ).value = vatAmt.toFixed(2);


    document.querySelector(
        "input[name='grand_total']"
    ).value = grandTotal.toFixed(2);
}


// Recalculate when return qty changes
document.querySelectorAll(
    "input[name^='return_quantity']"
).forEach(input => {

    input.addEventListener(
        'input',
        calculateTotals
    );

});


// Recalculate loaded draft values
calculateTotals();

</script>