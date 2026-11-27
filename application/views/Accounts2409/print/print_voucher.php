<?php
$this->load->helper('menu_helper.php');

$this->load->helper('myopeningbalance_helper.php'); // for convert_number_to_words()

// Company info from logo_details
$company         = $logo_details[0] ?? null;
$company_name    = $company->company_name ?? '';
$company_add1    = $company->company_address ?? '';
$company_city    = $company->company_city ?? '';
$company_pin     = $company->company_pincode ?? '';
$company_state   = $company->company_state ?? '';
$company_website = $company->company_website ?? '';
$company_email   = $company->company_email_id ?? '';

// Receipt header info
$receipt_no       = $header->voucher_code ?? '';
$receipt_date     = $header->voucher_date ?? '';
// $voucher_type     = $header->voucher_type ?? '';
$cust_code        = $header->customer_id ?? '';
$customer_name    = $header->customer_name ?? '';
$total_amount     = $header->amount ?? 0;
$transaction_type = $header->transaction_type ?? '';
$transaction_no   = $header->transaction_no ?? '';
$bank_name        = $header->bank_name ?? '';
$credit_account   = $header->credit_account_name ?? '';
$remark           = $header->narration ?? '';
?>

<style>
  /* body {
    font-family: Arial, sans-serif;
    font-size: 14px;
  } */

  html,
  body {
    margin: 0;
    padding: 0;
  }

  body {
    font-family: "Franklin Gothic Book", Arial, sans-serif;
    font-size: 12px;
    color: #333;
  }
  .header-wrapper {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
  }

  /* header,
  footer {
    position: fixed;
    width: 100%;
  } */

  .logo {
    width: 120px;
  }

  .logo img {
    width: 100%;
    height: auto;
  }

  .company-info {
    flex-grow: 1;
    text-align: center;
    font-size: 12px;
    line-height: 1.2;
    font-weight: 600;
  }

  .logo-container {
    text-align: center;
    margin-bottom: 10px;
  }

  .logo-container img {
    max-width: 150px;
    height: auto;
    display: inline-block;
  }

  table {
    border-collapse: collapse;
    width: 100%;
  }

  table,
  th,
  td {
    border: 1px solid #ddd;
  }

  .header-table,
  .header-table td {
    border: none;
  }

  .header-table {
    margin-bottom: 0;
  }

  header {
    background: white;
  }

  th {
    background-color: #f0f0f0;
    text-align: center;
    padding: 8px;
  }

  td {
    padding: 8px;
  }

  .right-align {
    text-align: right;
  }

  .center-align {
    text-align: center;
  }

  .title {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    margin-top: 10px;
  }

  .footer {
      text-align: center;
      font-size: 12px;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      width: 100%;
      margin: 0;
      padding: 0;
  }
  .footer img {
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0;
  }

  .signature-block {
      margin-top: 20px;
  }

  /* .footer {
    margin-top: 60px;
  }

  .footer-wrapper {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
  } */

  .center-align {
    text-align: center;
  }

  .right-align {
    text-align: right;
  }

  @media print {
    html,
    body {
      margin: 0;
      padding: 0;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      width: 100%;
      z-index: 1000;
    }

    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      width: 100%;
    }

    main {
      margin-top: 130px;
      margin-bottom: 0;
      page-break-inside: avoid;
    }
  }
  .header-img {
    margin-top: 0;
  }
</style>
<!-- <header style="margin-bottom: 20px;width:100%"> -->

  <!-- <div class="header-wrapper" style="width:100%"> -->

    <!-- <img src="<?= base_url('public/header/2.png'); ?> " width="100%"/> -->

  <!-- </div> -->

<!-- </header> -->

<!-- Header -->
<header>
  <table class="header-table" style="width:100%; border:none; border-collapse:collapse; margin-bottom:5px;">
  <tr>
    <td style="width:60%; padding:0 5px 5px 0;">
      <img src="<?= $headerPath ?>" class="header-img" style="max-height:120px;">
    </td>
   
  </tr>
</table>
</header>

<main>
<div style="text-align:center; margin-top:10px;">
    <h1 style="font-size:25px; font-weight:bold; margin:0;">
        <?= $title; ?>
    </h1>
</div>


  <table style="margin-top: 10px;">
    <tr>
      <td><strong>Voucher Code:</strong> <?= htmlspecialchars($receipt_no); ?></td>
      <td class="right-align"><strong>Dated:</strong> <?= date('d-M-Y', strtotime($receipt_date)); ?></td>
    </tr>
   
  </table>

<table>

<thead>
<tr>
    <th width="10%">Sl No</th>
    <th width="35%">Debit Account (Dr)</th>
    <th width="35%">Credit Account (Cr)</th>
    <th width="20%">Amount</th>
</tr>
</thead>

<tbody>

<?php

$i = 1;
$dr_total = 0;
$cr_total = 0;

foreach($details as $row)
{

    if($row->drcr_type == 'Dr')
    {
        $dr_total += $row->amount;
    }

    if($row->drcr_type == 'Cr')
    {
        $cr_total += $row->amount;
    }

?>

<tr>

<td class="center-align">
    <?= $i++; ?>
</td>


<td>
<?php
if($row->drcr_type == 'Dr')
{
    echo nl2br(htmlspecialchars($row->account_name));
}
?>
</td>


<td>
<?php
if($row->drcr_type == 'Cr')
{
    echo nl2br(htmlspecialchars($row->account_name));
}
?>
</td>


<td class="right-align">
    <?= number_format($row->amount,2); ?>
</td>


</tr>


<?php
}

// Since Dr and Cr are equal, show only one total
$total_amount = $dr_total;
?>


<tr>

<td colspan="3" class="right-align">
    <b>Total</b>
</td>

<td class="right-align">
    <b><?= number_format($total_amount,2); ?></b>
</td>

</tr>


</tbody>

</table>
<br>



  <p>
    <strong>Amount in words:</strong>
    <?= function_exists('numberToWordsAED') ? numberToWordsAED($total_amount) : 'Function missing'; ?>
  </p>

  <?php if (!empty($remark)) { ?>
    <div style="margin-top:4px;">
        <strong>Narration:</strong> 
        <?= htmlspecialchars($remark); ?>
    </div>
<?php } ?>
<br>

 <table width="100%" style="border-collapse:collapse; table-layout:fixed; border:none;">
        <tr>

            <!-- LEFT -->
            <td style="text-align:left; vertical-align:top; width:33%; border:none;">
                <strong>Prepared By:</strong><br>

                <?php if (!empty($prepared_signature)) { ?>
                    <img src="<?= base_url('public/employee/' . $prepared_signature) ?>"
                         style="height:60px; margin-top:5px;"><br>
                <?php } ?>

                <span><?= htmlspecialchars($prepared_by_name ?? '') ?></span>
            </td>

            <!-- CENTER -->
            <td style="text-align:center; vertical-align:top; width:33%; border:none;">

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
            <td style="text-align:right; vertical-align:top; width:33%; border:none;">
                <strong>Approved By:</strong><br>

                <?php if (!empty($approved_signature)) { ?>
                    <img src="<?= base_url('public/employee/' . $approved_signature) ?>"
                         style="height:60px; margin-top:5px;"><br>
                <?php } ?>

                <span><?= htmlspecialchars($approved_by_name ?? '') ?></span>
            </td>

        </tr>
    </table>
  
</main>
<!-- Footer -->
<div class="footer">
    <img src="<?= $footerPath ?>">
</div>
<!-- <footer style="margin-top:30px; text-align:center; width:100%;">
  <img src="<?= base_url('public/footer/2.png'); ?> " />
</footer> -->

<script>
  window.onload = function() {
    window.print();
  };
</script>