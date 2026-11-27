<table border="1" width="100%" cellpadding="5" cellspacing="0" style="border-collapse: collapse; font-size: 11px;">

    <!-- TITLE -->
    <tr style="background:#d9d9d9; font-weight:bold;">
        <th colspan="29" style="font-size: 14px; padding: 8px;">INVOICE REPORT</th>
    </tr>

    <!-- DATE -->
    <tr style="background:#f9f9f9;">
        <th style="text-align:left;">From Date</th>
        <th style="text-align:left;"><?= htmlspecialchars($from_date ?? '') ?></th>
        <th style="text-align:left;">To Date</th>
        <th style="text-align:left;"><?= htmlspecialchars($to_date ?? '') ?></th>
        <th colspan="25"></th>
    </tr>

    <!-- HEADER -->
    <tr style="background:#f0f0f0; font-weight:bold; font-size: 10px;">
        <th>Sl.no</th>
        <th>Invoice Date</th>
        <th>Invoice Code</th>
        <th>Buyer</th>
        <th>Buyer Address</th>
        <th>Consignee</th>
        <th>Voucher Type</th>
        <th>Voucher No.</th>
        <th>Voucher Ref. No.</th>
        <th>TRN</th>
        <th>Narration</th>
        <th>Order No. & Date</th>
        <th>Terms of Payment</th>
        <th>Other References</th>
        <th>Terms of Delivery</th>
        <th>Delivery Note No. & Date</th>
        <th>Despatch Doc. No</th>
        <th>Despatch Through</th>
        <th>Destination</th>
        <th>Place of Receipt by Shipper</th>
        <th>Vessel/Flight No.</th>
        <th>Port of Loading</th>
        <th>Port of Discharge</th>
        <th>Gross Total</th>
        <th>SALES</th>
        <th>VAT</th>
        <th>DISCOUNT</th>
        <th>Advance Payment</th>
        <th>Retention A/c</th>
    </tr>

    <?php
    $i = 1;
    $grand_total_sum = 0;

    if (!empty($records)):

        foreach ($records as $row):

            $invoice_id = $row['invoice_id'] ?? '';
            $grand_total = (float)($row['grand_total'] ?? 0);
            $grand_total_sum += $grand_total;

            /* Order No & Date */
            $order_no_date = '';
            if (!empty($row['quotation_code'])) {
                $order_no_date = $row['quotation_code'];
                if (
                    !empty($row['quotation_date']) &&
                    strtotime($row['quotation_date']) !== false
                ) {
                    $order_no_date .= ' / ' . date('d-m-Y', strtotime($row['quotation_date']));
                }
            }

            /* Delivery Note No & Date */
            $delivery_no_date = '';
            $delivery_code = trim((string)($row['delivery_code'] ?? ''));
            $delivery_date = trim((string)($row['delivery_date'] ?? ''));

            if ($delivery_code !== '') {
                $delivery_no_date = $delivery_code;
                if (
                    $delivery_date !== '' &&
                    $delivery_date !== '0' &&
                    $delivery_date !== '0000-00-00' &&
                    $delivery_date !== '0000-00-00 00:00:00'
                ) {
                    $date = DateTime::createFromFormat('Y-m-d H:i:s', $delivery_date);
                    if ($date !== false) {
                        $delivery_no_date .= ' / ' . $date->format('d-m-Y');
                    }
                }
            }
    ?>

    <tr>
        <!-- Sl No -->
        <td align="center"><?= $i ?></td>

        <!-- Invoice Date -->
        <td align="center">
            <?= !empty($row['invoice_date']) ? date('d-M-Y', strtotime($row['invoice_date'])) : '' ?>
        </td>

        <!-- Invoice Code -->
        <td><?= htmlspecialchars($row['invoice_code'] ?? '') ?></td>

        <!-- Buyer -->
        <td><?= htmlspecialchars($row['customer_name'] ?? '') ?></td>

        <!-- Buyer Address -->
        <td><?= htmlspecialchars($row['customer_address'] ?? '') ?></td>

        <!-- Consignee -->
        <td><?= htmlspecialchars($row['consignee'] ?? '') ?></td>

        <!-- Voucher Type -->
        <td><?= htmlspecialchars($row['voucher_type'] ?? 'Sales Invoice') ?></td>

        <!-- Voucher No -->
        <td><?= htmlspecialchars($row['voucher_code'] ?? '') ?></td>

        <!-- Voucher Ref -->
        <td><?= htmlspecialchars($row['supplier_invoice_no'] ?? '') ?></td>

        <!-- TRN -->
        <td><?= htmlspecialchars($row['customer_TR_no'] ?? '') ?></td>

        <!-- Narration -->
        <td><?= htmlspecialchars($row['narration'] ?? '') ?></td>

        <!-- Order No & Date -->
        <td><?= htmlspecialchars($order_no_date) ?></td>

        <!-- Payment Terms -->
        <td><?= htmlspecialchars($row['payment_term'] ?? '') ?></td>

        <!-- Other References -->
        <td><?= htmlspecialchars($row['other_reference'] ?? '') ?></td>

        <!-- Delivery Terms -->
        <td><?= htmlspecialchars($row['delivery_term'] ?? '') ?></td>

        <!-- Delivery Note -->
        <td><?= htmlspecialchars($delivery_no_date) ?></td>

        <!-- Despatch Doc -->
        <td><?= htmlspecialchars($row['despatch_doc_no'] ?? '') ?></td>

        <!-- Despatch Through -->
        <td><?= htmlspecialchars($row['delivery_mode'] ?? '') ?></td>

        <!-- Destination -->
        <td><?= htmlspecialchars($row['shipping_address'] ?? '') ?></td>

        <!-- Place of Receipt -->
        <td><?= htmlspecialchars($row['shipping_city'] ?? '') ?></td>

        <!-- Vessel / Flight -->
        <td><?= htmlspecialchars($row['vessel_flight_no'] ?? '') ?></td>

        <!-- Port Loading -->
        <td><?= htmlspecialchars($row['port_of_loading'] ?? '') ?></td>

        <!-- Port Discharge -->
        <td><?= htmlspecialchars($row['port_of_discharge'] ?? '') ?></td>

        <!-- Gross Total -->
        <td align="right"><?= number_format((float)($row['grand_total'] ?? 0), 2) ?></td>

        <!-- SALES -->
        <td align="right"><?= number_format((float)($row['sub_total'] ?? 0), 2) ?></td>

        <!-- VAT -->
        <td align="right"><?= number_format((float)($row['vat_amount'] ?? 0), 2) ?></td>

        <!-- DISCOUNT -->
        <td align="right"><?= number_format((float)($row['discount_amount'] ?? 0), 2) ?></td>

        <!-- Advance Payment -->
        <td align="right"><?= number_format((float)($row['advance_amount'] ?? 0), 2) ?></td>

        <!-- Retention -->
        <td align="right"><?= number_format((float)($row['retention_amount'] ?? 0), 2) ?></td>
    </tr>

    <?php
    /* SHOW LINE ITEMS IF INVOICE IS EXPANDED OR AVAILABLE */
    if (
        !empty($opened_invoice_ids) &&
        in_array((int)$invoice_id, $opened_invoice_ids)
    ):
        $this->CI =& get_instance();
        $this->CI->load->model('Reports_model');
        $items = $this->CI->Reports_model->get_invoice_items($invoice_id);

        if (!empty($items)):
    ?>
        <tr>
            <td colspan="29" style="padding: 6px; background-color: #f7f9fa;">
                <table border="1" width="100%" cellpadding="4" cellspacing="0" style="border-collapse: collapse; background: #ffffff; font-size: 10px;">
                    <thead>
                        <tr style="background-color: #e9ecef; font-weight: bold;">
                            <th width="30">#</th>
                            <th align="left">Item Name / Code</th>
                            <th align="left">Description</th>
                            <th align="right" width="80">Quantity</th>
                            <th align="center" width="60">Unit</th>
                            <th align="right" width="90">Unit Price</th>
                            <th align="right" width="100">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $index => $item): ?>
                            <tr>
                                <td align="center"><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($item['item_name'] ?? $item['product_id'] ?? '') ?></td>
                                <td><?= htmlspecialchars($item['product_description'] ?? '') ?></td>
                                <td align="right"><?= htmlspecialchars($item['order_quantity'] ?? 0) ?></td>
                                <td align="center"><?= htmlspecialchars($item['unit_name'] ?? $item['unit_abbr'] ?? '') ?></td>
                                <td align="right"><?= number_format((float)($item['unit_price'] ?? 0), 2) ?></td>
                                <td align="right"><?= number_format((float)($item['total_amount'] ?? 0), 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </td>
        </tr>
    <?php
        endif;
    endif;

    $i++;
    endforeach;

    else:
    ?>

    <tr>
        <td colspan="29" align="center">
            No records found
        </td>
    </tr>

    <?php endif; ?>

    <!-- TOTAL ROW -->
    <?php if (!empty($records)): ?>
    <tr style="font-weight:bold; background:#e6e6e6;">
        <td colspan="23" align="right">
            Total:
        </td>
        <td align="right">
            <?= number_format($grand_total_sum, 2) ?>
        </td>
        <td colspan="5"></td>
    </tr>
    <?php endif; ?>

</table>