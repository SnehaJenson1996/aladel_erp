<?php
$this->load->helper('menu_helper.php');
$this->load->helper('myopeningbalance_helper.php'); 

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
$voucher_type     = $header->voucher_type ?? '';
$cust_code        = $header->customer_id ?? '';
$customer_name    = $header->customer_name ?? '';
$transaction_type = $header->transaction_type ?? '';
$transaction_no   = $header->transaction_no ?? '';
$bank_name        = $header->bank_name ?? '';
$credit_account   = $header->credit_account_name ?? '';
$remark           = $header->narration ?? '';

// Currency Information
$currency_code = $header->currency_abbr ?? $header->currency_code ?? 'AED';
$exchange_rate = floatval($header->exchange_rate ?? $header->conversion_rate ?? 1.0);
$is_fc         = (strtoupper($currency_code) !== 'AED' && $exchange_rate != 1.0 && $exchange_rate > 0);

// =========================================================================
// DATA SEPARATION: Split Cr (Invoices) & Dr (Cash/Bank) directly from $details
// =========================================================================
$credit_entries = [];
$debit_entries  = [];

if (!empty($details) && is_array($details)) {
    foreach ($details as $row) {
        if ($row->drcr_type === 'Cr') {
            $credit_entries[] = $row;
        } elseif ($row->drcr_type === 'Dr') {
            $debit_entries[] = $row;
        }
    }
}

// Calculate Totals directly from Credit Entries
$total_amount_base = 0;
$total_amount_fc   = 0;


foreach ($credit_entries as $cr) {
    $base_val           = floatval($cr->amount ?? 0);
    $fc_val             = floatval($cr->fc_amount ?? ($is_fc ? ($base_val / $exchange_rate) : $base_val));
    $total_amount_base += $base_val;
    $total_amount_fc   += $fc_val;
}

// Fallback to Header Amount if Credit Entries calculation is 0
if ($total_amount_base == 0 && !empty($header->amount)) {
    $total_amount_base = floatval($header->amount);
    $total_amount_fc   = $is_fc ? ($total_amount_base / $exchange_rate) : $total_amount_base;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Receipt Voucher - <?= htmlspecialchars($receipt_no); ?></title>
<style>
  @page {
    size: A4;
    margin: 10mm 15mm 20mm 15mm;
  }

  html, body {
    margin: 0;
    padding: 0;
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    font-size: 11px;
    color: #2b2b2b;
    background: #fff;
  }

  /* Printable Header & Footer */
  .header-container {
    width: 100%;
    margin-bottom: 10px;
    border-bottom: 2px solid #2c3e50;
    padding-bottom: 8px;
  }

  .footer-container {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    width: 100%;
    text-align: center;
  }
  .footer-container img {
    max-width: 100%;
    height: auto;
  }

  main {
    margin-bottom: 100px;
  }

  /* Metadata Panel */
  .meta-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
  }
  .meta-table td {
    padding: 8px 12px;
    border: none;
    font-size: 11px;
  }

  /* Ledger Table */
  .ledger-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
  }
  .ledger-table th {
    background-color: #2c3e50;
    color: #ffffff;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 10px;
    letter-spacing: 0.5px;
    padding: 7px 10px;
    border: 1px solid #2c3e50;
  }
  .ledger-table td {
    padding: 7px 10px;
    border: 1px solid #dee2e6;
    vertical-align: middle;
  }
  .section-row {
    background-color: #f1f3f5;
    font-weight: 700;
    color: #495057;
    font-size: 11px;
    text-transform: uppercase;
  }
  .total-row td {
    font-weight: 700;
    background-color: #f8f9fa;
    border-top: 2px solid #2c3e50;
    font-size: 12px;
  }

  /* Info Card */
  .info-box {
    border: 1px solid #e9ecef;
    background-color: #f8f9fa;
    padding: 10px 12px;
    margin-bottom: 20px;
    border-left: 3px solid #2c3e50;
  }
  .info-line {
    margin: 4px 0;
    line-height: 1.4;
  }

  /* Signatures */
  .signature-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
    page-break-inside: avoid;
  }
  .signature-table td {
    border: none;
    vertical-align: bottom;
  }
  .sig-box {
    border-top: 1px solid #adb5bd;
    padding-top: 5px;
    display: inline-block;
    width: 80%;
    font-weight: 600;
    color: #495057;
  }

  /* Helper Utility Classes */
  .text-right { text-align: right; }
  .text-center { text-align: center; }
  .text-bold { font-weight: bold; }

  @media print {
    body { -webkit-print-color-adjust: exact; }
  }
</style>
</head>
<body>

<!-- Header Banner -->
<header class="header-container">
  <table style="width:100%; border:none;">
    <tr>
      <td style="width:60%; border:none; padding:0;">
        <img src="<?= $headerPath ?>" style="max-height:90px; width:auto;">
      </td>
      <td style="width:40%; border:none; text-align:right; padding:0; vertical-align:middle;">
        <span style="font-size: 20px; font-weight: bold; color: #2c3e50;">
          <?= ($voucher_type == 'D') ? 'DEBIT NOTE' : (($voucher_type == 'C') ? 'CREDIT NOTE' : 'RECEIPT VOUCHER'); ?>
        </span>
      </td>
    </tr>
  </table>
</header>

<main>

  <!-- Voucher Meta Info -->
  <table class="meta-table">
    <tr>
      <td style="width: 33%;">
        <strong>Voucher No:</strong> <span style="color:#2c3e50; font-weight:bold;"><?= htmlspecialchars($receipt_no); ?></span>
      </td>
      <td style="width: 33%;" class="text-center">
        <strong>Currency:</strong> <span style="color:#2c3e50; font-weight:bold;"><?= htmlspecialchars($currency_code); ?></span>
        <?php if ($is_fc): ?>
          <small style="color:#6c757d;">(Ex. Rate: <?= number_format($exchange_rate, 4); ?>)</small>
        <?php endif; ?>
      </td>
      <td style="width: 33%;" class="text-right">
        <strong>Date:</strong> <?= !empty($receipt_date) ? date('d-M-Y', strtotime($receipt_date)) : ''; ?>
      </td>
    </tr>
  </table>

  <!-- Particulars Table -->
  <?php if (!empty($credit_entries)): ?>
  <table class="ledger-table">
    <thead>
      <tr>
        <th style="width: 8%;" class="text-center">Sl No</th>
        <th>Particulars</th>
        <?php if ($is_fc): ?>
          <th style="width: 18%;" class="text-right">Amount (<?= htmlspecialchars($currency_code); ?>)</th>
        <?php endif; ?>
        <th style="width: 20%;" class="text-right">Amount (Base)</th>
      </tr>
    </thead>
    <tbody>

      <!-- Account / Credit Entries -->
      <tr class="section-row">
        <td colspan="<?= $is_fc ? 4 : 3 ?>">Account Details</td>
      </tr>

      <?php 
      $sl_no = 1;
      foreach ($credit_entries as $row): 
        $base_amt = floatval($row->amount ?? 0);
        $fc_amt   = floatval($row->fc_amount ?? ($is_fc ? ($base_amt / $exchange_rate) : $base_amt));
        $cust_display_name = !empty($row->customer_name) ? $row->customer_name : (!empty($customer_name) ? $customer_name : $row->account_name);
      ?>
      <tr>
        <td class="text-center"><?= $sl_no++ ?></td>
        <td>
          <div class="text-bold">
            <?= htmlspecialchars($cust_display_name); ?>
          </div>
          <div style="color: #495057; margin-top: 2px;">
            Invoice: <strong><?= !empty($row->invoice_code) ? htmlspecialchars($row->invoice_code) : 'On Account / General Receipt'; ?></strong>
            <?php if (!empty($row->invoice_date)): ?>
              <span style="color: #868e96; margin-left: 8px;">(<?= date('d-M-Y', strtotime($row->invoice_date)); ?>)</span>
            <?php endif; ?>
          </div>
        </td>

        <?php if ($is_fc): ?>
          <td class="text-right text-bold">
            <?= number_format($fc_amt, 2) ?> Cr
          </td>
        <?php endif; ?>

        <td class="text-right text-bold">
          <?= number_format($base_amt, 2) ?> Cr
        </td>
      </tr>
      <?php endforeach; ?>

      <!-- Debit / Through Entries -->
      <?php if (!empty($debit_entries)): ?>
      <tr class="section-row">
        <td colspan="<?= $is_fc ? 4 : 3 ?>">Payment Through</td>
      </tr>

      <?php
      $received_total_fc   = 0;
      $received_total_base = 0;
      foreach ($debit_entries as $row):
        $base_row_amt = floatval($row->amount ?? 0);
        $fc_row_amt   = floatval($row->fc_amount ?? ($is_fc ? ($base_row_amt / $exchange_rate) : $base_row_amt));
        
        $received_total_fc   += $fc_row_amt;
        $received_total_base += $base_row_amt;
      ?>
      <tr>
        <td></td>
        <td><?= htmlspecialchars($row->account_name ?? 'Cash/Bank Account') ?></td>
        <?php if ($is_fc): ?>
          <td class="text-right"><?= number_format($fc_row_amt, 2) ?> Dr</td>
        <?php endif; ?>
        <td class="text-right"><?= number_format($base_row_amt, 2) ?> Dr</td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>

      <!-- Grand Total -->
   <tr class="total-row">
    <td colspan="2" class="text-right">TOTAL</td>

    <?php if ($is_fc): ?>
        <!-- Foreign Currency Total -->
        <td class="text-right" style="color:#2c3e50;">
            <?= htmlspecialchars($currency_code); ?>
            <?= number_format($total_amount_fc, 2) ?>
        </td>
    <?php endif; ?>

    <!-- AED Base Currency Total -->
    <td class="text-right" style="color:#2c3e50;">
        <img src="<?= base_url('assets/images/currency/uae-dirham-black.svg') ?>"
             style="width:10px; height:10px; filter: brightness(0); vertical-align:middle;">
        <?= number_format($total_amount_base, 2) ?>
    </td>
</tr>

    </tbody>
  </table>
  <?php else: ?>
    <p class="text-center" style="padding: 20px; color: #868e96;">No linked invoices found.</p>
  <?php endif; ?>

  <!-- Payment Meta & Words Details -->
  <div class="info-box">
    <div class="info-line">
      <strong>Payment Method:</strong> 
      <?= !empty($transaction_type) ? ucwords(htmlspecialchars($transaction_type)) : 'Direct'; ?>
      <?= !empty($transaction_no) ? ' &bull; <strong>Ref/Chk No:</strong> ' . htmlspecialchars($transaction_no) : ''; ?>
      <?= !empty($bank_name) ? ' (' . htmlspecialchars($bank_name) . ')' : ''; ?>
      <?php 
        if (!empty($debit_entries)) {
            $bank_acc_names = array_column($debit_entries, 'account_name');
            echo ' via ' . htmlspecialchars(implode(', ', $bank_acc_names));
        } elseif (!empty($credit_account)) {
            echo ' via ' . htmlspecialchars($credit_account);
        }
      ?>
    </div>

    <div class="info-line">
      <strong>Amount in Words:</strong> 
      <?php if ($is_fc): ?>
        <em><?= htmlspecialchars($currency_code); ?> <?= number_format($total_amount_fc, 2); ?></em>
        <span style="color: #6c757d; margin-left: 8px;">
          (Equivalent to Base Currency <?= number_format($total_amount_base, 2); ?> at Rate <?= number_format($exchange_rate, 4); ?>)
        </span>
      <?php else: ?>
        <em><?= function_exists('numberToWordsAED') ? numberToWordsAED($total_amount_base) : 'AED ' . number_format($total_amount_base, 2); ?></em>
      <?php endif; ?>
    </div>

    <?php if (!empty($remark)): ?>
    <div class="info-line" style="margin-top: 6px; border-top: 1px dashed #dee2e6; padding-top: 4px;">
      <strong>Narration:</strong> <?= htmlspecialchars($remark); ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Signatures Block -->
  <table class="signature-table">
    <tr>
      <td style="width: 33%;" class="text-left">
        <?php if (!empty($prepared_signature)): ?>
          <img src="<?= base_url('public/employee/' . $prepared_signature) ?>" style="height:50px; display:block; margin-bottom:5px;">
        <?php else: ?>
          <div style="height: 50px;"></div>
        <?php endif; ?>
        <div class="sig-box">
          Prepared By<br>
          <small style="font-weight:normal; color:#6c757d;"><?= htmlspecialchars($prepared_by_name ?? '') ?></small>
        </div>
      </td>

      <td style="width: 34%;" class="text-center">
        <?php if (!empty($branch_stamp)): ?>
          <?php
            $path = FCPATH . ltrim($branch_stamp, './');
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                echo '<img src="' . $base64 . '" style="max-width:140px; max-height:80px;">';
            }
          ?>
        <?php endif; ?>
      </td>

      <td style="width: 33%;" class="text-right">
        <?php if (!empty($approved_signature)): ?>
          <img src="<?= base_url('public/employee/' . $approved_signature) ?>" style="height:50px; display:block; margin-left:auto; margin-bottom:5px;">
        <?php else: ?>
          <div style="height: 50px;"></div>
        <?php endif; ?>
        <div class="sig-box">
          Approved By<br>
          <small style="font-weight:normal; color:#6c757d;"><?= htmlspecialchars($approved_by_name ?? '') ?></small>
        </div>
      </td>
    </tr>
  </table>

</main>

<!-- Footer Banner -->
<div class="footer-container">
  <img src="<?= $footerPath ?>">
</div>

<script>
  window.onload = function() {
    window.print();
  };
</script>
</body>
</html>