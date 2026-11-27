<?php 
$this->load->helper('menu_helper.php');

?>

<html>
<head>
  <title>Credit Note</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 13px;
  margin: 5px 5px 5px 5px;
      color: #333;
    }

    .title {
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      margin: 5px 0;
      color: #2e6da4;
    }

     .party-table {
            width: 100%;
            margin-bottom: 20px;
            border-spacing: 0;
        }
        .party-table td {
            vertical-align: top;
            padding: 10px;
        }
        .party-table .section-title {
            background-color: #2C2C2C;
            color: #C49A00;
            padding: 6px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 13px;
        }
        .party-table .info {
            font-size: 12px;
            line-height: 1.5;
            text-transform: uppercase;
        }


    .items-table,
    .summary-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 5px !important;
    }

    .items-table th,
    .items-table td,
    .summary-table td {
      border: 1px solid #ccc;
      padding: 6px;
      font-size: 12px;
    }

    .items-table th {
      background: #2e6da4;
      color: #fff;
      text-align: center;
    }

    .items-table td {
      vertical-align: top;
    }

    .summary-table td {
      text-align: right;
    }

    .summary-table tr td:first-child {
      background: #f9f9f9;
    }

    /* @page {
      margin: 5mm 10mm 10mm 10mm;
    }

    .header-img {
      margin-top: 0mm;
    } */

  .footer {
    position: fixed;
    bottom: -50px;
    left: 0;
    right: 0;
}


    .footer img {
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0 auto;
    }

    table {
      margin-top: 5px !important;
    }
     @page {
    margin: 1mm 12mm 12mm 12mm; /* top right bottom left */
}
     .header-img {
    margin-top: -2mm;
}
  </style>
</head>

<body>

<!-- HEADER -->
<table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
  <tr>

    <td style="width:60%; padding:5px 5px 5px 0;">
      <img src="<?= $headerPath ?>" class="header-img" style="max-height:120px;">
    </td>

    <td style="width:40%; text-align:right; padding:5px 5px 5px 5px;">
    <div style="text-align:right; color:#2e6da4;">
    <b>Voucher Code:</b> <?= $credit_note->voucher_code ?><br>
    <b>Date:</b> <?= date('d-m-Y', strtotime($credit_note->created_date)) ?><br>
</div>
    </td>

  </tr>
</table>
<div class="title">Credit Note</div>

<table class="party-table">
        <tr>
            <td width="50%">
           <div class="section-title">Company</div>
                <div class="info">
            <?= htmlspecialchars($branch_name) ?><br>
            Location: <?= htmlspecialchars($branch_location) ?><br>
            TRN: <?= htmlspecialchars($branch_trn ?? '') ?><br>
            E-Mail: <?= htmlspecialchars($branch_email) ?>
        </div>
        </td>

        <td width="50%">
                <div class="section-title">Buyer</div>
                <div class="info">
            <?= htmlspecialchars($customer_name) ?><br>
            <?= htmlspecialchars($customer_address) ?><br>
            <?= htmlspecialchars($emirate) ?><br>
            TRN: <?= htmlspecialchars($customer_trn) ?><br>
            E-Mail: <?= htmlspecialchars($customer_email) ?>
        </div>
        </td>
    </tr>
</table><!-- ITEMS -->


<table style="width:100%; border-collapse:collapse; margin-top:20px;">
    <thead>
        <tr>
            <th style="border:1px solid #000; padding:8px; width:8%;">Sl No</th>
            <th style="border:1px solid #000; padding:8px; width:42%;">Particulars</th>
            <th style="border:1px solid #000; padding:8px; width:15%;">Quantity</th>
            <th style="border:1px solid #000; padding:8px; width:15%;">Unit Price</th>
            <th style="border:1px solid #000; padding:8px; width:20%;">Total</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $sl_no = 1;
        $grand_total = 0;

        foreach($credit_note_items as $item)
        {
            $total = $item->qty * $item->price;
            $grand_total += $total;
        ?>
        <tr>
            <td style="border:1px solid #000; padding:8px; text-align:center;">
                <?= $sl_no++; ?>
            </td>

            <td style="border:1px solid #000; padding:8px;">
                <?= htmlspecialchars($item->item_name); ?>
            </td>

            <td style="border:1px solid #000; padding:8px; text-align:center;">
                <?= $item->qty; ?>
            </td>

            <td style="border:1px solid #000; padding:8px; text-align:right;">
                <?= number_format($item->price, 2); ?>
            </td>

            <td style="border:1px solid #000; padding:8px; text-align:right;">
                <?= number_format($total, 2); ?>
            </td>
        </tr>
        <?php } ?>

    </tbody>
</table>



<!-- TOTALS -->
<table style="width:100%; border-collapse:collapse; margin-top:10px;">
    <tr>
        <td style="border:1px solid #000; padding:8px; width:80%; text-align:right;">
            Sub Total:
        </td>
        <td style="border:1px solid #000; padding:8px; width:20%; text-align:right;">
            <?= number_format($grand_total, 2) ?>
        </td>
    </tr>

  <tr>
        <td style="border:1px solid #000; padding:8px; text-align:right;">
            VAT (5%):
        </td>
        <td style="border:1px solid #000; padding:8px; text-align:right;">
            <?= number_format($credit_note->vat_amount, 2) ?>
        </td>
    </tr>


    <tr>
        <td style="border:1px solid #000; padding:8px; text-align:right;">
            <strong>Total:</strong>
        </td>
        <td style="border:1px solid #000; padding:8px; text-align:right;">
            <strong>
                <?= number_format($grand_total + $credit_note->vat_amount, 2) ?>
            </strong>
        </td>
    </tr>
</table>
<!-- AMOUNT IN WORDS -->
<div style="margin-top:10px;">
    <strong>Amount in Words:</strong>
    <?= numberToWordsAED($grand_total + ($grand_total * 5 / 100)); ?>
</div>

<!-- BANK -->
<!-- BANK -->
<?php if (!empty($invoice_bank_data) && !empty($invoice_bank_data->bank_name)) : ?>

  <div style="margin-top:10px; width:100%; text-align:right;">

    <div style="font-weight:bold; margin-bottom:6px; color:#2e6da4;">
      Company's Bank Details
    </div>

    <div style="display:inline-block; text-align:left; line-height:18px;">

      <div><strong style="display:inline-block; width:110px;">Bank Name</strong>: <?= $invoice_bank_data->bank_name ?></div>

      <div><strong style="display:inline-block; width:110px;">Account No</strong>: <?= $invoice_bank_data->bank_account ?></div>

      <div><strong style="display:inline-block; width:110px;">IBAN</strong>: <?= $invoice_bank_data->bank_iban ?></div>

      <div><strong style="display:inline-block; width:110px;">Swift Code</strong>: <?= $invoice_bank_data->bank_swift ?></div>

    </div>

  </div>

<?php endif; ?>

<div style="width:100%; margin-top:40px;">

    <div style="text-align:right;">
        for AL ADEL AUTOMATIC DOORS TR LLC
    </div>

    <br><br>

    <table width="100%" style="border-collapse:collapse; table-layout:fixed;">
        <tr>

            <!-- LEFT -->
            <td style="text-align:left; vertical-align:top; width:33%;">
                <strong>Prepared By:</strong><br>

                <?php if (!empty($prepared_signature)) { ?>
                    <img src="<?= base_url('public/employee/' . $prepared_signature) ?>"
                         style="height:60px; margin-top:5px;"><br>
                <?php } ?>

                <span><?= htmlspecialchars($prepared_by_name ?? '') ?></span>
            </td>

            <!-- CENTER -->
            <td style="text-align:center; vertical-align:top; width:33%;">

                <?php if (!empty($branch_stamp)) { ?>
                  <?php
$path = FCPATH . ltrim($branch_stamp, './');

$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
?>

<img src="<?= $base64 ?>" style="max-width:200px; max-height:140px;">
                <?php } ?>
            </td>

            <!-- RIGHT -->
            <td style="text-align:right; vertical-align:top; width:33%;">
                <strong>Received By:</strong><br>

                <!-- <?php if (!empty($received_signature)) { ?>
                    <img src="<?= base_url('public/employee/' . $received_signature) ?>"
                         style="height:60px; margin-top:5px;"><br>
                <?php } ?>

                <span><?= htmlspecialchars($received_by_name ?? '') ?></span> -->
            </td>

        </tr>
    </table>

</div>
              
<!-- FOOTER -->
<div class="footer">
  <img src="<?= $footerPath ?>">
</div>

<script>
window.onload = function () {
  window.print();
}
</script>

</body>
</html>