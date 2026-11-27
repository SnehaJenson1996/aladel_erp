<div class="card-body">
    <form class="form-horizontal" action="<?php echo base_url('index.php/Accounts/search_outstanding_report'); ?>" method="post" id="receipt" name="receipt">
        <div class="form-group row align-items-center">
            <label class="col-form-label col-lg-1">From</label>
            <div class="col-lg-3">
                <div class="input-group">
                    <input type="text" class="form-control form-control-sm datepicker1" name="from" id="from"
                           value="<?php echo isset($from) ? $from : date('d-M-Y'); ?>" required>
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                </div>
            </div>

            <label class="col-form-label col-lg-1">To</label>
            <div class="col-lg-3">
                <div class="input-group">
                    <input type="text" class="form-control form-control-sm datepicker1" name="to" id="to"
                           value="<?php echo isset($to) ? $to : date('d-M-Y'); ?>" required>
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
 <!-- Type Dropdown -->
    <label class="col-form-label col-lg-1">Type</label>
    <div class="col-lg-3">
        <select class="form-select form-control-sm select2" name="request_type" id="request_type" onchange="handleRequestTypeChange()">
            <option value="">Please select type</option>
            <option value="Sundry Creditors" <?= ($request_type == 'Sundry Creditors') ? 'selected' : '' ?>>Sundry Creditors</option>
            <option value="Sundry Debtors" <?= ($request_type == 'Sundry Debtors') ? 'selected' : '' ?>>Sundry Debtors</option>
        </select>
    </div>

   




        <!-- Ledger Dropdown -->
    <div class="col-lg-4" id="ledgerDropdownContainer" <?= empty($ledgers) ? 'style="display:none;"' : '' ?>>
        <label class="col-form-label col-lg-3">Select Ledger  </label>
        <?php if (!empty($ledgers)) : ?>
            <select class="form-select form-control-sm select2" name="ledger_id" id="ledger_id" onchange="submitForm()">
                <option value="">Select Ledger</option>
                <?php foreach ($ledgers as $ledger): ?>
                   <option value="<?= $ledger->account_id ?>"
                    <?= (!empty($ledger_id) && (string)$ledger_id === (string)$ledger->account_id) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($ledger->account_name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </div>

            <div class="col-lg-12 mt-2">
                <button type="submit" class="btn btn-sm btn-primary">Go</button>
                <button type="button" class="btn btn-sm btn-warning" onclick="submitPrint()">Print</button>
                <button type="button" class="btn btn-sm btn-warning" onclick="submitExport()">Export to Excel</button>
            </div>
        </div>
    </form>
</div>


<div class="dt-responsive table-responsive">
    <table class="table table-bordered nowrap">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Date</th>
                <th>
                    <?php echo ($request_type == 'Sundry Creditors') ? 'Supplier Name' : 'Customer Name'; ?>
                </th>
                <th>Ref. No</th>
                <th>Total Amount</th>
                <th>Amount Paid</th>
                <th>Outstanding</th>
                <th>Due On</th>
                <th>Overdue Days</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $i = 1;

        if (!empty($records)) {
           
            foreach ($records as $row) {  ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo date('d-M-Y', strtotime($row->voucher_date)); ?></td>
                      <td>  <?php 
        echo ($request_type == 'Sundry Creditors') 
            ? (!empty($row->account_name) ? $row->account_name : 'N/A') 
            : (!empty($row->cust_name) ? $row->cust_name : 'N/A');
        ?>
    <!-- </a> -->


</td>
                   
                    <td>
    <?php echo $row->voucher_code; ?>

    <?php if (!empty($row->po_number)) { ?>
        <br>
        <small>
            LPO No: <?php echo htmlspecialchars($row->po_number); ?>
        </small>
    <?php } ?>
</td>
                    <td><?php echo number_format($row->sum_amt, 2); ?></td>
                    <td><?php echo number_format($row->sum_paid_amt ?? $row->sum_received_amt ?? 0, 2); ?></td>
                    <td><?php echo number_format($row->sum_due_amt, 2); ?></td>
                  

<?php
// Parse days from payment_term
$term = isset($row->payment_term) ? $row->payment_term : '';
$days = 30; // default fallback

if (strpos($term, '90') !== false) {
    $days = 90;
} elseif (strpos($term, '60') !== false) {
    $days = 60;
} elseif (strpos($term, '45') !== false) {
    $days = 45;
} elseif (strpos($term, '30') !== false) {
    $days = 30;
} elseif (strpos($term, '100') !== false || strpos($term, '50') !== false) {
    $days = 0; // immediate / advance
}

$voucher_date_clean = date('Y-m-d', strtotime($row->voucher_date));
$due_date_ts        = strtotime($voucher_date_clean . ' +' . $days . ' days');
$today_ts           = strtotime(date('Y-m-d'));
$overdue_days       = floor(($today_ts - $due_date_ts) / (60 * 60 * 24));
?>
<?php
$term = strtolower(trim($row->payment_term ?? ''));

/*
|--------------------------------------------------------------------------
| Determine Credit Days
|--------------------------------------------------------------------------
*/

if (strpos($term, '90') !== false) {
    $days = 90;
}
elseif (strpos($term, '60') !== false) {
    $days = 60;
}
elseif (strpos($term, '45') !== false) {
    $days = 45;
}
elseif (strpos($term, '30') !== false) {
    $days = 30;
}
else {
    // 100% Upon Invoice Submission,
    // 50% Advance & 50% Balance,
    // or any term without credit period
    $days = 0;
}

$voucher_date_clean = date('Y-m-d', strtotime($row->voucher_date));

$due_date_ts = strtotime($voucher_date_clean . ' +' . $days . ' days');

$today_ts = strtotime(date('Y-m-d'));

$overdue_days = floor(($today_ts - $due_date_ts) / 86400);

$due_label = date('d-M-Y', $due_date_ts);
?>
<td><?php echo $due_label; ?></td>
<td><?php echo ($overdue_days > 0) ? $overdue_days : '-'; ?>
</td>
                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="8">No records found.</td>
            </tr>
        <?php } ?>
        <?php
$total_amt = 0;
$total_paid = 0;
$total_due = 0;

if(!empty($records))
{
    foreach($records as $r)
    {
        $total_amt += $r->sum_amt;
        $total_paid += ($r->sum_paid_amt ?? $r->sum_received_amt ?? 0);
        $total_due += $r->sum_due_amt;
    }
}
?>
<tfoot>
<tr style="font-weight:bold; background:#f5f5f5;">
    <td colspan="4" align="right">TOTAL</td>

    <td><?php echo number_format($total_amt,2); ?></td>

    <td><?php echo number_format($total_paid,2); ?></td>

    <td><?php echo number_format($total_due,2); ?></td>

    <td colspan="2"></td>
</tr>
</tfoot>
        </tbody>
    </table>
</div>

<script>
  
//    function handleRequestTypeChange() {
//     var requestType = document.getElementById('request_type').value;
//     var ledgerDropdown = document.getElementById('ledgerDropdownContainer');

//     if (requestType === 'Sundry Creditors' || requestType === 'Sundry Debtors') {
//         ledgerDropdown.style.display = 'block';
//     } else {
//         ledgerDropdown.style.display = 'none';
//         document.getElementById('ledger_id').value = '';
//     }

//     // Submit form when type changes
//     submitForm();
// }
function handleRequestTypeChange() {

    var requestType = document.getElementById('request_type').value;

    var ledgerDropdown = document.getElementById('ledgerDropdownContainer');

    var parentCustomer = document.getElementById('parentCustomerContainer');

    if (requestType === 'Sundry Creditors' || requestType === 'Sundry Debtors') {

        ledgerDropdown.style.display = 'block';

        parentCustomer.style.display = 'block';

    } else {

        ledgerDropdown.style.display = 'none';

        parentCustomer.style.display = 'none';

        document.getElementById('ledger_id').value = '';

        document.getElementById('parent_customer_id').value = '';
    }

    submitForm();
}
function submitForm() {
    document.getElementById('receipt').submit();
}




function submitPrint() {

    const form = document.createElement('form');

    form.method = 'post';

    form.action = "<?php echo base_url('index.php/Accounts/print_outstanding_report'); ?>";

    form.target = '_blank';

    form.innerHTML = `

        <input type="hidden" name="from" value="<?php echo isset($from) ? $from : ''; ?>">

        <input type="hidden" name="to"  value="<?php echo isset($to) ? $to : ''; ?>">

        <input type="hidden" name="ledger_id"  value="<?php echo isset($ledger_id) ? $ledger_id : ''; ?>">

        <input type="hidden" name="parent_customer_id"  value="<?php echo isset($parent_customer_id) ? $parent_customer_id : ''; ?>">

        <input type="hidden" name="request_type"  value="<?php echo isset($request_type) ? $request_type : ''; ?>">

    `;

    document.body.appendChild(form);

    form.submit();
}


function submitExport() {

    const form = document.createElement('form');

    form.method = 'post';

    form.action = "<?php echo base_url('index.php/Accounts/export_outstanding_report_details'); ?>";

    form.innerHTML = `

        <input type="hidden" name="from" value="<?php echo isset($from) ? $from : ''; ?>">

        <input type="hidden" name="to"  value="<?php echo isset($to) ? $to : ''; ?>">

        <input type="hidden" name="ledger_id"  value="<?php echo isset($ledger_id) ? $ledger_id : ''; ?>">

        <input type="hidden" name="parent_customer_id"  value="<?php echo isset($parent_customer_id) ? $parent_customer_id : ''; ?>">

        <input type="hidden" name="request_type"  value="<?php echo isset($request_type) ? $request_type : ''; ?>">

    `;

    document.body.appendChild(form);

    form.submit();
}
</script>
