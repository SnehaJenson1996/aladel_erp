<?php
$h  = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$n2 = function ($v) { return number_format((float) $v, 2); };
$tot_amt = 0; $tot_app = 0; $tot_bal = 0;
?>
<div class="x_panel adv">
  <div class="x_content">
    <?php $this->load->view('Accounts/_advance_style'); ?>

    <div class="adv-head">
      <div>
        <h2>Advances Register</h2>
        <p class="adv-sub">Money received from customers or paid to suppliers in advance, and how much of it is still unapplied.</p>
      </div>
      <div>
        <a class="btn btn-primary btn-sm" href="<?php echo site_url('Accounts/advance_entry/C'); ?>">New Advance Receipt</a>
        <a class="btn btn-outline-primary btn-sm" href="<?php echo site_url('Accounts/advance_entry/S'); ?>">New Advance Payment</a>
      </div>
    </div>

    <form method="get" action="<?php echo site_url('Accounts/advance_register'); ?>" autocomplete="off">
      <div class="row">
        <div class="col-md-2 mb-2">
          <label for="type">Type</label>
          <select class="form-control" id="type" name="type">
            <option value="">All</option>
            <option value="C" <?php echo $type === 'C' ? 'selected' : ''; ?>>Customer advances</option>
            <option value="S" <?php echo $type === 'S' ? 'selected' : ''; ?>>Supplier advances</option>
          </select>
        </div>
        <div class="col-md-2 mb-2">
          <label for="branch_id">Branch</label>
          <select class="form-control" id="branch_id" name="branch_id">
            <option value="0">All</option>
            <?php foreach ((array) $branch_list as $b) { ?>
              <option value="<?php echo (int) $b->branch_id; ?>" <?php echo ((int) $b->branch_id === (int) $branch_id) ? 'selected' : ''; ?>><?php echo $h($b->branch_name); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-4 mb-2">
          <label for="account_id">Customer / Supplier</label>
          <select class="form-control adv-select2" id="account_id" name="account_id">
            <option value="">All</option>
            <?php foreach ($parties as $p) { ?>
              <option value="<?php echo (int) $p->account_id; ?>" <?php echo ((int) $p->account_id === (int) $account_id) ? 'selected' : ''; ?>><?php echo $h(trim($p->account_name)); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-2 mb-2">
          <label for="open">Show</label>
          <select class="form-control" id="open" name="open">
            <option value="1" <?php echo $open_only ? 'selected' : ''; ?>>Unapplied only</option>
            <option value="0" <?php echo !$open_only ? 'selected' : ''; ?>>All advances</option>
          </select>
        </div>
        <div class="col-md-2 mb-2" style="display:flex;align-items:flex-end;gap:6px;">
          <button type="submit" class="btn btn-primary btn-sm">Go</button>
          <a class="btn btn-secondary btn-sm" href="<?php echo site_url('Accounts/advance_register'); ?>">Reset</a>
        </div>
      </div>
    </form>

    <div style="overflow-x:auto;margin-top:12px;">
      <table class="adv-table">
        <thead>
          <tr><th style="width:44px;">#</th><th>Voucher</th><th style="width:90px;">Date</th><th style="width:120px;">Type</th><th>Customer / Supplier</th>
              <th style="width:110px;">Branch</th><th style="width:105px;">Mode / Ref</th>
              <th style="width:95px;">Amount</th><th style="width:95px;">Applied</th><th style="width:95px;">Balance</th><th style="width:150px;">Action</th></tr>
        </thead>
        <tbody>
          <?php if (empty($advances)) { ?>
            <tr><td colspan="11" class="ctr" style="padding:18px;color:#6c757d;">No advances found.</td></tr>
          <?php } ?>
          <?php $i = 1; foreach ($advances as $a) {
              $tot_amt += $a->amount; $tot_app += $a->applied; $tot_bal += $a->balance;
              $mode = trim(trim((string) $a->transaction_type) . ' ' . trim((string) $a->transaction_no)); ?>
            <tr>
              <td class="ctr"><?php echo $i++; ?></td>
              <td><a target="_blank" href="<?php echo site_url('Accounts/view_account_transaction_details/' . (int) $a->voucher_id); ?>"><?php echo $h($a->voucher_code); ?></a>
                <?php if (trim((string) $a->narration) !== '') { ?><small><?php echo $h($a->narration); ?></small><?php } ?></td>
              <td class="ctr"><?php echo date('d-m-Y', strtotime($a->voucher_date)); ?></td>
              <td class="ctr"><span class="adv-pill"><?php echo $a->party_type === 'C' ? 'Customer receipt' : 'Supplier payment'; ?></span></td>
              <td><?php echo $h(trim($a->account_name)); ?></td>
              <td><?php echo $h($a->branch_name ?: '-'); ?></td>
              <td><?php echo $h($mode !== '' ? $mode : '-'); ?></td>
              <td class="num"><?php echo $n2($a->amount); ?></td>
              <td class="num"><?php echo $n2($a->applied); ?></td>
              <td class="num"><span class="adv-pill <?php echo $a->balance > 0.009 ? 'open' : 'done'; ?>"><?php echo $n2($a->balance); ?></span></td>
              <td class="ctr">
                <a class="btn btn-outline-primary btn-sm adv-act" href="<?php echo site_url('Accounts/apply_advance/' . (int) $a->voucher_id); ?>"><?php echo $a->balance > 0.009 ? 'Apply' : 'View'; ?></a>
                <?php if ($a->applied < 0.01) { ?>
                  <form class="inline" method="post" action="<?php echo site_url('Accounts/delete_advance'); ?>" onsubmit="return confirm('Cancel advance <?php echo $h($a->voucher_code); ?>? The voucher is reversed.');">
                    <input type="hidden" name="voucher_id" value="<?php echo (int) $a->voucher_id; ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm adv-act">Cancel</button>
                  </form>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
        <?php if (!empty($advances)) { ?>
          <tfoot><tr><td colspan="7" style="text-align:right;">Total (<?php echo count($advances); ?>)</td><td class="num"><?php echo $n2($tot_amt); ?></td><td class="num"><?php echo $n2($tot_app); ?></td><td class="num"><?php echo $n2($tot_bal); ?></td><td></td></tr></tfoot>
        <?php } ?>
      </table>
    </div>
  </div>
</div>

<script>
$(function () { if ($.fn.select2) { $('.adv-select2').select2({ width: '100%' }); } });
</script>
