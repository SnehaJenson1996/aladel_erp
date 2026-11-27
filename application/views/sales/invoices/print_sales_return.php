<!DOCTYPE html>
<html>
<head>
    <title>Sales Return</title>

    <style>
        body {
            font-family: "Franklin Gothic Book", Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .title {
            text-align: center;
            margin: 15px 0 10px 0;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            color: #2C2C2C;
        }

        .party-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 11px;
        }

        .party-table td {
            border: 1px solid #aaa;
            padding: 5px;
            vertical-align: top;
            font-size: 11px;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 15px;
        }

        table.products th {
            background-color: #2C2C2C;
            color: #C49A00;
            font-weight: bold;
            padding: 8px;
            border: 1px solid #555;
            text-align: center;
        }

        table.products td {
            border: 1px solid #aaa;
            padding: 6px;
            text-align: center;
            font-size: 12px;
            vertical-align: middle;
        }

        table.products tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        table.totals {
            width: 40%;
            float: right;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
        }

        table.totals td {
            border: 1px solid #aaa;
            padding: 6px;
            text-align: right;
        }

        table.totals td.label {
            font-weight: bold;
            background-color: #f2f2f2;
            text-align: left;
        }

        table.totals td.total {
            background-color: #2C2C2C;
            color: #C49A00;
            font-weight: bold;
            font-size: 13px;
        }

        .footer {
            position: fixed;
            bottom: -50px;
            left: 0;
            right: 0;
            width: 100%;
        }

        .footer img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        @page {
            size: A4;
            margin: 1mm 12mm 12mm 12mm;
        }

        .header-img {
            margin-top: -2mm;
            max-height: 120px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
    <tr>
        <td style="width:60%; padding:5px 5px 5px 0; border:none;">
            <?php if (!empty($headerPath)): ?>
                <img src="<?= $headerPath ?>" class="header-img">
            <?php endif; ?>
        </td>
        <td style="width:40%; text-align:right; padding:5px; border:none;">
            <div style="font-size:24px; font-weight:bold; color:#2C2C2C;">
                Sales Return
            </div>
            <div style="font-size:14px;">
                SR-<?= str_pad($sales_return['sales_return_id'] ?? 0, 5, '0', STR_PAD_LEFT) ?>
            </div>
            <div style="font-size:14px;">
                <?= !empty($sales_return['sales_return_date']) ? date('d-m-Y', strtotime($sales_return['sales_return_date'])) : '--' ?>
            </div>
        </td>
    </tr>
</table>

<div class="title">Sales Return</div>

<!-- MAIN INFO TABLE -->
<table cellpadding="2" cellspacing="0" border="1" width="100%" class="party-table">
  <tbody>
    <!-- TOP -->
    <tr>
      <td rowspan="3" width="50%" style="line-height:14px;">
        <strong>Company:</strong><br>
        <?= htmlspecialchars($branch_name ?? '') ?><br>
        Location: <?= htmlspecialchars($branch_location ?? '') ?><br>
        TRN: <?= htmlspecialchars($branch_trn ?? '') ?><br> 
        E-Mail: <?= htmlspecialchars($branch_email ?? '') ?>
      </td>
      <td width="25%">
        <strong>Return No:</strong><br>
        SR-<?= str_pad($sales_return['sales_return_id'] ?? 0, 5, '0', STR_PAD_LEFT) ?>
      </td>
      <td width="25%">
        <strong>Dated:</strong><br>
        <?= !empty($sales_return['sales_return_date']) ? date('d-m-Y', strtotime($sales_return['sales_return_date'])) : '--' ?>
      </td>
    </tr>

    <!-- PAYMENT -->
    <tr>
      <td colspan="2">
        <strong>Payment Terms:</strong><br>
        <ol style="margin:0; padding-left:12px; line-height:13px;">
          <?php 
          if (!empty($sales_return['payment_term'])) {
              foreach (explode("\n", $sales_return['payment_term']) as $term) {
                $term = trim($term);
                if (!empty($term)) {
                    echo '<li>' . htmlspecialchars($term) . '</li>';
                }
              }
          }
          ?>
        </ol>
      </td>
    </tr>

  <tr>
      <td>
        <strong>Supplier Ref:</strong><br>
        <?= htmlspecialchars($supplier_ref ?? $invoice_master['supplier_ref'] ?? $sales_return['supplier_ref'] ?? '') ?>
      </td>
      <td>
        <strong>Other Ref:</strong><br>
        <?= htmlspecialchars($other_reference ?? $invoice_master['other_reference'] ?? $sales_return['other_reference'] ?? '') ?>
      </td>
    </tr>

    <!-- BUYER + ORDER -->
    <tr>
      <td rowspan="2" width="50%" style="line-height:14px;">
        <strong>Buyer:</strong><br>
        <?= htmlspecialchars($customer_name ?? $invoice_master['customer_name'] ?? '--') ?><br>
        <?= htmlspecialchars($customer_address ?? $invoice_master['customer_address'] ?? $invoice_master['address'] ?? '') ?><br>
        <?= htmlspecialchars($emirate ?? $invoice_master['emirate'] ?? '') ?><br>
        TRN: <?= htmlspecialchars($customer_trn ?? $invoice_master['customer_trn'] ?? $invoice_master['customer_TR_no'] ?? '') ?><br>
        E-Mail: <?= htmlspecialchars($customer_email ?? $invoice_master['customer_email'] ?? '') ?>
      </td>
     <td>
        <strong>Buyer's Order No:</strong><br>
        <?= htmlspecialchars($buyers_order_no ?? $invoice_master['buyers_order_no'] ?? $sales_return['buyers_order_no'] ?? '') ?>
      </td>
      <td>
        <strong>Dated:</strong><br>
        <?php 
          $order_date = $buyers_order_date ?? ($invoice_master['buyers_order_date'] ?? ($sales_return['buyers_order_date'] ?? ''));
          echo !empty($order_date) ? date('d-m-Y', strtotime($order_date)) : '';
        ?>
      </td>
    </tr>

    <!-- DELIVERY -->
    <tr>
      <td colspan="2">
        <strong>Delivery Terms:</strong><br>
        <ol style="margin:0; padding-left:12px; line-height:13px;">
          <?php 
          if (!empty($sales_return['delivery_term'])) {
              foreach (explode("\n", $sales_return['delivery_term']) as $term) {
                $term = trim($term);
                if (!empty($term)) {
                    echo '<li>' . htmlspecialchars($term) . '</li>';
                }
              }
          }
          ?>
        </ol>
      </td>
    </tr>
  </tbody>
</table>

<!-- PRODUCTS -->
<table class="products">
    <thead>
        <tr>
            <th width="4%">#</th>
            <th width="16%">Product</th>
            <th width="20%">Description</th>
            <th width="6%">Unit</th>
            <th width="7%">Return Qty</th>
            <th width="8%">Unit Price</th>
            <th width="8%">Amount</th>
            <th width="10%">Reason</th>
            <th width="10%">Condition</th>
            <!-- <th width="21%">Remark</th> -->
        </tr>
    </thead>
    <tbody>
    <?php
    $i = 1;
    if (!empty($products)):
        foreach ($products as $prd):
    ?>
        <tr>
            <td><?= $i++ ?></td>
            <td style="text-align:left; font-weight:bold;">
                <?= htmlspecialchars($prd['item_name'] ?? '') ?>
                <?php if (!empty($prd['item_code'])): ?>
                    <br><small style="font-weight:normal; color:#555;"><?= htmlspecialchars($prd['item_code']) ?></small>
                <?php endif; ?>
            </td>
            <td style="text-align:left;"><?php $pd = (string)($prd['product_description'] ?? ''); echo ($pd === strip_tags($pd)) ? nl2br(htmlspecialchars($pd)) : $pd; ?></td>
            <td><?= htmlspecialchars($prd['unit_name'] ?? '--') ?></td>
            <td><?= number_format((float)($prd['return_quantity'] ?? 0), 2) ?></td>
            <td><?= number_format((float)($prd['unit_price'] ?? 0), 2) ?></td>
            <td><?= number_format((float)($prd['total_amount'] ?? 0), 2) ?></td>
            <td><?= htmlspecialchars($prd['reason'] ?? '--') ?></td>
            <td><?= htmlspecialchars($prd['product_condition'] ?? '--') ?></td>
            <!-- <td style="text-align:left;">
                <?= !empty($prd['remark']) ? nl2br(htmlspecialchars($prd['remark'])) : '--' ?>
            </td> -->
        </tr>
    <?php 
        endforeach;
    else: 
    ?>
        <tr>
            <td colspan="10" style="text-align:center; padding: 15px;">No returned products found.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<!-- TOTALS -->
<table class="totals">
    <tr>
        <td class="label">Subtotal:</td>
        <td><?= number_format((float)($sales_return['sub_total'] ?? 0), 2) ?></td>
    </tr>
    <?php if (!empty($sales_return['discount_amount']) && (float)$sales_return['discount_amount'] > 0): ?>
    <tr>
        <td class="label">
            Discount (<?= number_format((float)($sales_return['discount_percentage'] ?? 0), 2) ?>%):
        </td>
        <td><?= number_format((float)$sales_return['discount_amount'], 2) ?></td>
    </tr>
    <?php endif; ?>
    <?php if (!empty($sales_return['vat_amount']) && (float)$sales_return['vat_amount'] > 0): ?>
    <tr>
        <td class="label">
            VAT (<?= number_format((float)($sales_return['vat_percentage'] ?? 5), 2) ?>%):
        </td>
        <td><?= number_format((float)$sales_return['vat_amount'], 2) ?></td>
    </tr>
    <?php endif; ?>
    <tr>
        <td class="label total">Grand Total:</td>
        <td class="total"><?= number_format((float)($sales_return['grand_total'] ?? 0), 2) ?></td>
    </tr>
</table>

<div style="clear:both;"></div>

<!-- FOOTER -->
<div class="footer">
    <?php if (!empty($footerPath)): ?>
        <img src="<?= htmlspecialchars($footerPath) ?>" alt="Footer">
    <?php endif; ?>
</div>

</body>
</html>