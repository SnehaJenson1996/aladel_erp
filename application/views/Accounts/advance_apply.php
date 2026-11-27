<?php
$h  = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$n2 = function ($v) { return number_format((float) $v, 2); };
$is_c = ($adv->party_type === 'C');
$can_apply = ($adv->balance > 0.009 && !empty($bills));
?>
<div class="x_panel adv">
  <div class="x_content">
    <?php $this->load->view('Accounts/_advance_style'); ?>

    <h2>Apply Advance <?php echo $h($adv->voucher_code); ?></h2>
    <p class="adv-sub">Match this <?php echo $is_c ? 'customer receipt to invoices' : 'supplier payment to GRNs'; ?>. The ledger is not changed; the bills' pending amounts and the Outstanding reports are updated.
      <a href="<?php echo site_url('Accounts/advance_register'); ?>">Back to register</a></p>

    <dl class="adv-sum">
      <div><dt><?php echo $is_c ? 'Customer' : 'Supplier'; ?></dt><dd><?php echo $h(trim($adv->account_name)); ?></dd></div>
      <div><dt>Date</dt><dd><?php echo date('d-m-Y', strtotime($adv->voucher_date)); ?></dd></div>
      <div><dt>Advance amount</dt><dd><?php echo $n2($adv->amount); ?></dd></div>
      <div><dt>Already applied</dt><dd><?php echo $n2($adv->applied); ?></dd></div>
      <div><dt>Unapplied balance</dt><dd class="big" id="adv_balance" data-balance="<?php echo $h(number_format($adv->balance, 2, '.', '')); ?>"><?php echo $n2($adv->balance); ?></dd></div>
      <div style="grid-column: span 5;"><dt>Narration</dt><dd><?php echo $h(trim((string) $adv->narration) !== '' ? $adv->narration : '-'); ?></dd></div>
    </dl>

    <div class="adv-sec">Open <?php echo $is_c ? 'invoices' : 'GRNs'; ?></div>
    <?php if ($adv->balance <= 0.009) { ?>
      <p class="text-muted">This advance is fully applied.</p>
    <?php } elseif (empty($bills)) { ?>
      <p class="text-muted">There are no open <?php echo $is_c ? 'invoices' : 'GRNs'; ?> for this <?php echo $is_c ? 'customer' : 'supplier'; ?> yet. Apply the advance once a bill is raised.</p>
    <?php } ?>

    <?php if ($can_apply) { ?>
      <form method="post" action="<?php echo site_url('Accounts/save_advance_allocation'); ?>" id="alloc_form" autocomplete="off">
        <input type="hidden" name="voucher_id" value="<?php echo (int) $adv->voucher_id; ?>">
        <div style="overflow-x:auto;">
          <table class="adv-table">
            <thead><tr><th style="width:44px;">#</th><th><?php echo $is_c ? 'Invoice' : 'GRN'; ?></th><th style="width:110px;"><?php echo $is_c ? 'PO no.' : 'Supplier inv.'; ?></th><th style="width:100px;">Date</th>
                <th style="width:115px;">Bill amount</th><th style="width:115px;">Settled</th><th style="width:115px;">Pending</th><th style="width:150px;">Apply</th><th style="width:70px;"></th></tr></thead>
            <tbody>
              <?php $i = 1; foreach ($bills as $b) { ?>
                <tr>
                  <td class="ctr"><?php echo $i++; ?></td>
                  <td><?php echo $h($b->bill_code); ?></td>
                  <td><?php echo $h($b->ref_no); ?></td>
                  <td class="ctr"><?php echo $b->bill_date ? date('d-m-Y', strtotime($b->bill_date)) : '-'; ?></td>
                  <td class="num"><?php echo $n2($b->bill_amount); ?></td>
                  <td class="num"><?php echo $n2($b->paid); ?></td>
                  <td class="num"><?php echo $n2($b->pending); ?></td>
                  <td><input type="number" step="0.01" min="0" max="<?php echo $h(number_format($b->pending, 2, '.', '')); ?>" class="form-control form-control-sm amt" name="amount[<?php echo (int) $b->bill_id; ?>]" data-pending="<?php echo $h(number_format($b->pending, 2, '.', '')); ?>" placeholder="0.00"></td>
                  <td class="ctr"><button type="button" class="btn btn-outline-secondary btn-sm adv-act js-fill">Fill</button></td>
                </tr>
              <?php } ?>
            </tbody>
            <tfoot><tr><td colspan="7" style="text-align:right;">Total to apply</td><td class="num" id="alloc_total">0.00</td><td></td></tr></tfoot>
          </table>
        </div>
        <div id="alloc_left" class="adv-left"></div>

        <div class="row" style="margin-top:14px;">
          <div class="col-md-3 mb-3">
            <label for="alloc_date">Allocation date</label>
            <input type="date" class="form-control" id="alloc_date" name="alloc_date" value="<?php echo date('Y-m-d'); ?>">
          </div>
          <div class="col-md-9 mb-3">
            <label for="narration">Note</label>
            <input type="text" class="form-control" id="narration" name="narration" maxlength="255">
          </div>
        </div>
        <button type="submit" class="btn btn-primary" id="alloc_btn" disabled>Apply Advance</button>
      </form>
    <?php } ?>

    <?php if (!empty($allocations)) { ?>
      <div class="adv-sec" style="margin-top:22px;">Allocations made from this advance</div>
      <div style="overflow-x:auto;">
        <table class="adv-table" style="min-width:620px;">
          <thead><tr><th style="width:44px;">#</th><th><?php echo $is_c ? 'Invoice' : 'GRN'; ?></th><th style="width:110px;">Date</th><th style="width:120px;">Amount</th><th>Note</th><th style="width:110px;"></th></tr></thead>
          <tbody>
            <?php $i = 1; foreach ($allocations as $al) { ?>
              <tr class="<?php echo $al->cancelled ? 'rev' : ''; ?>">
                <td class="ctr"><?php echo $i++; ?></td>
                <td><?php echo $h($al->bill_code); ?><?php echo $al->cancelled ? ' (reversed)' : ''; ?></td>
                <td class="ctr"><?php echo date('d-m-Y', strtotime($al->alloc_date)); ?></td>
                <td class="num"><?php echo $n2($al->amount); ?></td>
                <td><?php echo $h($al->narration); ?></td>
                <td class="ctr">
                  <?php if (!$al->cancelled) { ?>
                    <form class="inline" method="post" action="<?php echo site_url('Accounts/reverse_advance_allocation'); ?>" onsubmit="return confirm('Reverse this allocation? The bill becomes open again.');">
                      <input type="hidden" name="allocation_id" value="<?php echo (int) $al->id; ?>">
                      <input type="hidden" name="voucher_id" value="<?php echo (int) $adv->voucher_id; ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm adv-act">Reverse</button>
                    </form>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php } ?>
  </div>
</div>

<script>
$(function () {
  var balance = parseFloat($('#adv_balance').data('balance')) || 0;
  function fmt(n) { return Number(n).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

  function recalc() {
    var total = 0, over = false;
    $('#alloc_form input.amt').each(function () {
      var v = parseFloat($(this).val()) || 0, p = parseFloat($(this).data('pending')) || 0;
      if (v > p + 0.004) over = true;
      total += v;
    });
    total = Math.round(total * 100) / 100;
    var left = Math.round((balance - total) * 100) / 100;
    $('#alloc_total').text(fmt(total));
    var $l = $('#alloc_left').removeClass('bad');
    if (over)               { $l.addClass('bad').text('An amount is more than the bill\'s pending amount.'); }
    else if (left < -0.004) { $l.addClass('bad').text('Total is more than the unapplied advance by ' + fmt(-left) + '.'); }
    else                    { $l.text('Unapplied balance after this: ' + fmt(left)); }
    $('#alloc_btn').prop('disabled', over || left < -0.004 || total <= 0);
  }

  $('#alloc_form').on('input', 'input.amt', recalc);
  $('.js-fill').on('click', function () {
    var $in = $(this).closest('tr').find('input.amt'), others = 0;
    $('#alloc_form input.amt').not($in).each(function () { others += parseFloat($(this).val()) || 0; });
    var room = Math.max(0, Math.round((balance - others) * 100) / 100);
    var fill = Math.min(parseFloat($in.data('pending')) || 0, room);
    $in.val(fill > 0 ? fill.toFixed(2) : '');
    recalc();
  });
  $('#alloc_form').on('submit', function () { return confirm('Apply ' + $('#alloc_total').text() + ' from this advance?'); });
  recalc();
});
</script>
