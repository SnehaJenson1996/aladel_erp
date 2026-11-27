<?php
$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$is_c = ($type === 'C');
$my_branch = (int) $this->session->userdata('branch_id');
?>
<div class="x_panel adv">
  <div class="x_content">
    <?php $this->load->view('Accounts/_advance_style'); ?>

    <h2>Advance <?php echo $is_c ? 'Receipt' : 'Payment'; ?></h2>
    <p class="adv-sub">Record money <?php echo $is_c ? 'received from a customer' : 'paid to a supplier'; ?> before the <?php echo $is_c ? 'invoice' : 'GRN'; ?> exists. Apply it to bills later from the Advances Register.</p>

    <div class="adv-tabs">
      <a href="<?php echo site_url('Accounts/advance_entry/C'); ?>" class="<?php echo $is_c ? 'on' : ''; ?>">Customer advance receipt</a>
      <a href="<?php echo site_url('Accounts/advance_entry/S'); ?>" class="<?php echo !$is_c ? 'on' : ''; ?>">Supplier advance payment</a>
      <a href="<?php echo site_url('Accounts/advance_register'); ?>" style="margin-left:auto;">Advances register</a>
    </div>

    <form method="post" action="<?php echo site_url('Accounts/save_advance'); ?>" autocomplete="off" id="adv_form">
      <input type="hidden" name="type" value="<?php echo $h($type); ?>">

      <div class="adv-sec">Voucher details</div>
      <div class="row">
        <div class="col-md-3 mb-3">
          <label for="v_date">Date <span class="req">*</span></label>
          <input type="date" class="form-control" id="v_date" name="v_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="col-md-3 mb-3">
          <label for="branch_id">Branch <span class="req">*</span></label>
          <select class="form-control" id="branch_id" name="branch_id" required>
            <option value="">Select branch</option>
            <?php foreach ((array) $branch_list as $b) { ?>
              <option value="<?php echo (int) $b->branch_id; ?>" <?php echo ((int) $b->branch_id === $my_branch) ? 'selected' : ''; ?>><?php echo $h($b->branch_name); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label for="party_id"><?php echo $is_c ? 'Customer' : 'Supplier'; ?> <span class="req">*</span></label>
          <select class="form-control adv-select2" id="party_id" name="party_id" required>
            <option value="">Select <?php echo $is_c ? 'customer' : 'supplier'; ?></option>
            <?php foreach ($parties as $p) { ?>
              <option value="<?php echo (int) $p->account_id; ?>"><?php echo $h(trim($p->account_name)); ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-3 mb-3">
          <label for="amount">Amount (AED) <span class="req">*</span></label>
          <input type="number" step="0.01" min="0.01" class="form-control" id="amount" name="amount" placeholder="0.00" required>
        </div>
        <div class="col-md-5 mb-3">
          <label for="bank_id"><?php echo $is_c ? 'Deposited to' : 'Paid from'; ?> (bank / cash) <span class="req">*</span></label>
          <select class="form-control adv-select2" id="bank_id" name="bank_id" required>
            <option value="">Select bank or cash ledger</option>
            <?php foreach ($banks as $b) { ?>
              <option value="<?php echo (int) $b->account_id; ?>"><?php echo $h(trim($b->account_name)); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-2 mb-3">
          <label for="transaction_type">Payment mode</label>
          <select class="form-control" id="transaction_type" name="transaction_type">
            <option value="cash">Cash</option>
            <option value="cheque">Cheque</option>
            <option value="etransfer">Bank transfer</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="col-md-2 mb-3">
          <label for="transaction_no">Cheque / ref. no.</label>
          <input type="text" class="form-control" id="transaction_no" name="transaction_no" maxlength="50">
        </div>

        <div class="col-md-12 mb-3">
          <label for="narration">Narration</label>
          <textarea class="form-control" id="narration" name="narration" rows="2" placeholder="e.g. Advance against LPO / order no."></textarea>
        </div>
      </div>

      <div class="adv-box">
        Posts <b><?php echo $is_c ? 'Dr Bank / Cr Customer' : 'Dr Supplier / Cr Bank'; ?></b>. The amount stays unapplied on the party's ledger until you apply it to
        <?php echo $is_c ? 'invoices' : 'GRNs'; ?> from the Advances Register. Amounts are in AED. No VAT is posted: if the advance is a payment for a taxable supply,
        issue the tax invoice for it.
      </div>

      <button type="submit" class="btn btn-primary">Save Advance</button>
      <a href="<?php echo site_url('Accounts/advance_register'); ?>" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>

<script>
$(function () {
  if ($.fn.select2) { $('.adv-select2').select2({ width: '100%' }); }
  $('#adv_form').on('submit', function () {
    var amt = parseFloat($('#amount').val());
    if (!(amt > 0)) { alert('Enter an amount greater than zero.'); return false; }
    return confirm('Post this advance of ' + amt.toFixed(2) + ' AED?');
  });
});
</script>
