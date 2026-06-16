<?php
$this->load->helper('menu_helper.php');

$mis_cnt = 0;
foreach($records1 as $row) {    
    $enquiry_code       = $row->amc_enq_code;
    $enquiry_date       = date('d-M-Y', strtotime($row->enq_date));
    $revision           = $row->revision;
    $invoice_date       = date('d-M-Y', strtotime($row->invoice_date));  // Invoice date
    $project_name       = $row->project_name;
    $scope_work         = $row->scope_work;
    $service_scheme     = $row->service_scheme;
    $quotation_code     = $row->invoice_code; // invoice code
    $customer_id        = $row->customer_id;
    $customer_name      = $row->customer_name;
    // $cp_name            = $row->cp_name;
    $cp_mobile          = $row->contact_number;
    $cp_email           = $row->customer_email;
    $sub_total          = $row->sub_total;
    $discount_amt       = $row->discount_amt;
    $vat_percent        = $row->vat_percent;
    $vat_amt            = $row->vat_amt;
    $discount_percent   = $row->discount_percent;
    $amc_start_date     = date('d-m-Y', strtotime($row->amc_start_date));
    $amc_end_date       = date('d-m-Y', strtotime($row->amc_end_date));
    // $company_id         = $row->company_id;
    $conditions         = nl2br($row->conditions);
    $exclusions         = nl2br($row->exclusions);
    $grand_total        = $row->grand_total;
    // $billing_addr       = $row->billing_addr;
    // $billing_city       = $row->billing_city;
    // $billing_state      = $row->billing_state;
    // $billing_pincode    = $row->billing_pincode;
    // $billing_country    = $row->billing_country;    
    // $shipping_addr      = $row->shipping_addr;
    // $shipping_city      = $row->shipping_city;
    // $shipping_pincode   = $row->shipping_pincode;
    // $shipping_country   = $row->shipping_country;    
    $remark             = $row->remark;

    $company_bank_name  = $row->bank_name;
    $company_bank_account = $row->bank_account;
    $company_bank_branch  = $row->bank_branch;
    $cust_trn           = $row->customer_TR_no;
    $bank_iban          = $row->bank_iban;
    $bank_swift         = $row->bank_swift;    
    $sales_person       = $row->user_name;
    $sales_person_mob   = $row->contact_no;
    $currabrev          = $row->currency_abbr;
    // $currency_rate      = $row->currency_rate;
}

$revtext = ($revision > 0) ? 'Rev -'.$revision : '';
$tot_dis = 0;
?>

<style>
@media print {
    body { margin:0; padding:0; font-family: Arial, sans-serif; }
    header { position: fixed; width: 100%; top: 0; height: 300px; z-index: 1000; }
    footer { position: fixed; bottom: 0; width: 100%; text-align: center; background-color: #f0f0f0; padding: 10px 0; z-index: 1000; }
    .main-content { margin-top: 150px; margin-bottom: 120px; page-break-after: avoid; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 20px; font-size: 12px; }
    h3, h4, h5 { page-break-after: avoid; }
    img { max-width: 100%; height: auto; }
    .page-break { page-break-before: always; }
    .clear { clear: both; }
    .spacer { height: 100px; }
}
</style>

<html>
<head>
    <title>Annual Maintenance Contract</title>
</head>

<body>
<!-- <header>
    <img src="<?php echo base_url() ?>public/logo/print_header.png" alt="Header Image" width="100%">
</header> -->

<div class="main-content">

    <!-- AMC Title -->
    <table border="1" width="95%" style="border-collapse: collapse;">
        <tr>
            <td bgcolor="#80A93F" align="center" colspan="4">
                <b><font color="black" style="font-size:30px;">ANNUAL MAINTENANCE CONTRACT</font></b>
            </td>
        </tr>
    </table>

    <!-- AMC Basic Info -->
    <table align="center" width="90%" cellpadding="4" style="font-size:13px;">
        <tr><td>Ref Number</td><td>:</td><td><?php echo $quotation_code;?></td></tr>
        <tr><td>Date</td><td>:</td><td><?php echo $invoice_date;?></td></tr>
        <tr><td colspan="3"><h4>This Agreement is made on <?php echo $invoice_date;?> between:</h4></td></tr>
        <!-- <tr><td><b>First Party</b></td><td>:</td><td><?php echo $company_name;?></td></tr>
        <tr><td></td><td></td><td><?php echo $company_address; ?>, <?php echo $company_telephone; ?>, <?php echo $company_email_id; ?></td></tr> -->
        <tr><td><b>Customer</b></td><td>:</td><td><?php echo $customer_name;?></td></tr>
        <tr><td></td><td></td><td> TRN: <?php echo $cust_trn;?></td></tr>
        <tr><td><b>Project</b></td><td>:</td><td><?php echo $project_name;?></td></tr>
        <tr><td><b>Scope of Work</b></td><td>:</td><td>MAINTENANCE OF HVAC SYSTEMS</td></tr>
        <tr><td><b>Contract</b></td><td>:</td><td>Starts on <?php echo $amc_start_date;?> and ends on <?php echo $amc_end_date;?>, extendable upon agreement of both parties.</td></tr>
    </table>

    <!-- Equipment List -->
    <h5>LIST OF EQUIPMENT COVERED UNDER THE CONTRACT</h5>
    <?php
    $maxItemsPerPage = 7;
    $currentItemCount = 0;
    echo '<table border="1" width="100%" cellpadding="10" style="font-size:12px;">';
    echo '<thead><tr><th>#</th><th>Description</th><th>Brand</th><th>Quantity</th></tr></thead><tbody>';
    foreach ($records2 as $tr) {
        if ($currentItemCount % $maxItemsPerPage == 0 && $currentItemCount > 0) {
            echo '</tbody></table><div class="page-break"></div>';
            echo '<table border="1" width="100%" cellpadding="10" style="font-size:12px;">';
            echo '<thead><tr><th>#</th><th>Description</th><th>Brand</th><th>Quantity</th></tr></thead><tbody>';
        }
        echo '<tr>';
        echo '<td>'.++$currentItemCount.'</td>';
        echo '<td>'.$tr->product_id.'</td>';
        echo '<td>'.$tr->brand.'</td>';
        // echo '<td>'.$tr->capacity.'</td>';
        echo '<td>'.round($tr->quantity).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    ?>

    <!-- Service Scheme -->
    <?php if(!empty($records5)): ?>
    <h3>SERVICE SCHEME PLAN:</h3>
    <table border="1" width="100%" style="font-size:12px;">
        <?php foreach($records5 as $tr): ?>
        <tr><td><?php echo $tr->service_details;?></td></tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

    <!-- Scope of Work -->
    <!-- <h3>SCOPE OF WORK:</h3>
    <table border="1" width="100%" style="font-size:12px;">
        <tr><th>S.No</th><th>Details</th></tr>
        <?php $i=1; foreach($records3 as $tr): ?>
        <tr><td><?php echo $i++;?></td><td><?php echo $tr->scope_of_work;?></td></tr>
        <?php endforeach; ?>
    </table> -->

    <!-- Price Table -->
    <h3>PRICE:</h3>
    <table border="1" width="100%" style="font-size:12px;">
        <tr><td>Total Price:</td><td align="right"><?php echo number_format($sub_total-$tot_dis,2);?></td></tr>
        <tr><td>Discount:</td><td align="right"><?php echo $discount_amt;?></td></tr>
        <tr><td>Taxable Amount:</td><td align="right"><?php echo sprintf("%.2f", $sub_total-$discount_amt);?></td></tr>
        <tr><td>VAT @ <?php echo $vat_percent;?>%:</td><td align="right"><?php echo $vat_amt;?></td></tr>
        <tr><td>Grand Total:</td><td align="right"><?php echo $grand_total;?></td></tr>
        <!-- <tr><th>Total in Words: <?php echo 'AED '.convert_number_to_words($grand_total); ?></th></tr> -->
    </table>

    <!-- Payment Terms -->
    <h3>TERMS OF PAYMENT:</h3>
    <table border="1" width="100%" style="font-size:12px;">
        <tr><th>Installment</th><th>Period</th><th>Payment Date</th><th>Amount</th></tr>
        <?php foreach($records4 as $pr): ?>
        <tr>
            <td><?php echo $pr->ins_name;?></td>
            <td><?php echo date('d-M-Y',strtotime($pr->from_date))." to ".date('d-M-Y',strtotime($pr->to_date));?></td>
            <td><?php echo date('d-M-Y',strtotime($pr->pay_date));?></td>
            <td><?php echo $pr->installment_amount;?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- Customer Support -->
    <h3>CUSTOMER SUPPORT CONTACT NUMBERS:</h3>
    <table border="1" width="100%" style="font-size:12px;">
        <tr><td>CUSTOMER SUPPORT EXECUTIVE</td><td>+971 52 875 2410<br>Email: info@dexionkitchen.com</td></tr>
        <tr><td>FACILITY ENGINEER</td><td>0000000</td></tr>
        <tr><td>MANAGER</td><td>000000</td></tr>
    </table>

    <!-- Conditions & Exclusions -->
    <h3>Conditions:</h3>
    <ol>
    <?php
    $conditions_array = explode("\n", $row->conditions);
    foreach ($conditions_array as $cond) {
        $cond = trim($cond);
        if(!empty($cond)) echo '<li>'.htmlspecialchars($cond).'</li>';
    }
    ?>
    </ol>

    <h3>Exclusions:</h3>
    <ol>
    <?php
    $exclusions_array = explode("\n", $row->exclusions);
    foreach ($exclusions_array as $exc) {
        $exc = trim($exc);
        if(!empty($exc)) echo '<li>'.htmlspecialchars($exc).'</li>';
    }
    ?>
    </ol>

    <!-- Signature -->
    <table width="97%">
        <tr height="50px"><td></td><td align="left">For <?php echo $customer_name;?></td></tr>
        <tr height="50px"><td align="left">Authorized Signatory</td><td></td><td align="left">Authorized Signatory</td></tr>
    </table>

</div>

<!-- <footer>
    <img src="<?php echo base_url() ?>public/logo/print_footer.png" alt="Footer Image" width="100%">
</footer> -->

</body>
</html>
