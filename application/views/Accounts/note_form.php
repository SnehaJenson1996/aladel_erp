<?php
/*
 * Credit note (kind C) / debit note (kind D) - add and edit.
 * Posts to Accounts/add_credit_note | update_credit_note | add_debit_note_details | update_debit_note.
 */
$h    = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$is_d = ($kind === 'D');
$n    = $note;
$ret_col = $is_d ? 'purchase_return_id' : 'sales_return_id';
$doc_col = $is_d ? 'grn_id' : 'invoice_id';
$action  = $is_d ? ($n ? 'update_debit_note' : 'add_debit_note_details') : ($n ? 'update_credit_note' : 'add_credit_note');
$party_word = $is_d ? 'Supplier' : 'Customer';
$ret_word   = $is_d ? 'Purchase Return' : 'Sales Return';
$doc_word   = $is_d ? 'GRN' : 'Invoice';
$against_word = $is_d ? 'Credit accounts (purchase return / expense / discount received)' : 'Debit accounts (sales return / discount / rebate)';

$sel_cur  = $n ? (int) $n->currency_id : (int) $base_currency_id;
$sel_rate = $n ? (float) $n->exchange_rate : 1;
$lines    = $n ? $n->against : array();
if (empty($lines)) $lines = array((object) array('account_id' => 0, 'fc_amount' => ''));
$item_qty = array();
if ($n) foreach ($n->items as $it) $item_qty[(int) $it->product_id] = array((float) $it->qty, (float) $it->price);
?>
<style>
  .nf { font-size: 13px; }
  .nf h2 { font-size: 18px; font-weight: 700; margin: 0 0 2px; }
  .nf .sub { color: #6c757d; margin: 0 0 14px; }
  .nf .sec { margin: 16px 0 8px; font-weight: 700; color: #1f4e79; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; }
  .nf label { font-weight: 600; margin-bottom: 3px; }
  .nf .req { color: #dc3545; }
  .nf table.nt { width: 100%; border-collapse: collapse; }
  .nf .nt th, .nf .nt td { border: 1px solid #dee2e6; padding: 5px 8px; vertical-align: middle; }
  .nf .nt thead th { background: #f1f3f5; text-align: center; white-space: nowrap; }
  .nf .nt td.num, .nf .nt input.num { text-align: right; font-variant-numeric: tabular-nums; }
  .nf .nt tfoot td { font-weight: 700; background: #f8f9fa; }
  .nf .tot { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px 18px; margin-top: 10px; }
  @media (max-width: 767px) { .nf .tot { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  .nf .tot dt { font-size: 12px; font-weight: 400; color: #6c757d; }
  .nf .tot dd { margin: 2px 0 0; font-size: 15px; font-weight: 700; font-variant-numeric: tabular-nums; }
  .nf .msg { display: none; margin-top: 8px; padding: 8px 12px; border-radius: 4px; background: #fff3cd; color: #664d03; border: 1px solid #ffe69c; }
  .nf .hint { color: #6c757d; font-size: 12px; }
</style>

<div class="x_panel nf">
  <div class="x_content">
    <h2><?php echo $n ? 'Edit ' : ''; ?><?php echo $is_d ? 'Debit Note' : 'Credit Note'; ?><?php echo $n ? ' ' . $h($n->voucher_code) : ''; ?></h2>
    <p class="sub">
      <?php if ($is_d) { ?>Reduces what you owe a supplier. Raise it against a purchase return, against a GRN without a return (price difference, discount, short supply), or on its own.
      <?php } else { ?>Reduces what a customer owes you. Raise it against a sales return, against an invoice without a return (price difference, discount, rebate), or on its own.<?php } ?>
    </p>

    <?php if ($this->session->flashdata('success')) { ?><div class="alert alert-success"><?php echo $h($this->session->flashdata('success')); ?></div><?php } ?>
    <?php if ($this->session->flashdata('error')) { ?><div class="alert alert-danger"><?php echo $h($this->session->flashdata('error')); ?></div><?php } ?>

    <form method="post" action="<?php echo site_url('Accounts/' . $action); ?>" id="note_form" autocomplete="off">
      <input type="hidden" name="note_id" value="<?php echo $n ? (int) $n->id : 0; ?>">
      <input type="hidden" name="vtime" value="<?php echo date('H:i:s'); ?>">

      <div class="sec">1. Voucher</div>
      <div class="row">
        <div class="col-md-2 mb-2">
          <label for="v_date">Date <span class="req">*</span></label>
          <input type="date" class="form-control form-control-sm" id="v_date" name="v_date" value="<?php echo $h($n ? $n->date : date('Y-m-d')); ?>" required>
        </div>
        <div class="col-md-3 mb-2">
          <label for="branch_id">Branch <span class="req">*</span></label>
          <select class="form-control form-control-sm" id="branch_id" name="branch_id" required>
            <option value="">Select branch</option>
            <?php $my = $n ? (int) $n->branch_id : (int) $this->session->userdata('branch_id');
                  foreach ($branch_list as $b) { ?>
              <option value="<?php echo (int) $b->branch_id; ?>" <?php echo (int) $b->branch_id === $my ? 'selected' : ''; ?>><?php echo $h($b->branch_name); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-2 mb-2">
          <label for="currency_id">Currency <span class="req">*</span></label>
          <select class="form-control form-control-sm" id="currency_id" name="currency_id" required>
            <?php foreach ($currency_list as $cu) { ?>
              <option value="<?php echo (int) $cu->currency_id; ?>" data-code="<?php echo $h($cu->currency_abbr); ?>" data-rate="<?php echo (float) $cu->conversion_rate ?: 1; ?>"
                <?php echo (int) $cu->currency_id === $sel_cur ? 'selected' : ''; ?>><?php echo $h($cu->currency_abbr); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-2 mb-2" id="rate_box">
          <label for="exchange_rate">1 <span class="cur_code">FC</span> = ? AED <span class="req">*</span></label>
          <input type="number" step="0.000001" min="0" class="form-control form-control-sm num" id="exchange_rate" name="exchange_rate" value="<?php echo $h($sel_rate); ?>">
        </div>
        <div class="col-md-3 mb-2">
          <label for="cost_center_id">Cost centre</label>
          <select class="form-control form-control-sm" id="cost_center_id" name="cost_center_id">
            <option value="">None</option>
            <?php foreach ((array) $cost_centers as $cc) { $ccid = isset($cc->id) ? $cc->id : (isset($cc->cost_center_id) ? $cc->cost_center_id : 0); ?>
              <option value="<?php echo (int) $ccid; ?>" <?php echo ($n && (int) $n->cost_center_id === (int) $ccid) ? 'selected' : ''; ?>>
                <?php echo $h(isset($cc->cost_center_name) ? $cc->cost_center_name : (isset($cc->name) ? $cc->name : $ccid)); ?></option>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="sec">2. What the note is against <span class="hint">(both optional)</span></div>
      <div class="row">
        <div class="col-md-6 mb-2">
          <label for="return_id"><?php echo $ret_word; ?></label>
          <select class="form-control form-control-sm nf-s2" id="return_id" name="return_id">
            <option value="">No <?php echo strtolower($ret_word); ?></option>
            <?php foreach ($returns as $r) { ?>
              <option value="<?php echo (int) $r->id; ?>" data-doc="<?php echo (int) $r->doc_id; ?>" <?php echo ($n && (int) $n->$ret_col === (int) $r->id) ? 'selected' : ''; ?>>
                <?php echo $h($r->code . ' - ' . ($r->date ? date('d-m-Y', strtotime($r->date)) : '') . ' - ' . $r->doc_code . ' - ' . $r->party); ?></option>
            <?php } ?>
          </select>
          <span class="hint">Items come from the return and must be entered.</span>
        </div>
        <div class="col-md-6 mb-2">
          <label for="doc_id"><?php echo $doc_word; ?></label>
          <select class="form-control form-control-sm nf-s2" id="doc_id" name="doc_id">
            <option value="">No <?php echo strtolower($doc_word); ?></option>
            <?php foreach ($documents as $d) { ?>
              <option value="<?php echo (int) $d->id; ?>" <?php echo ($n && (int) $n->$doc_col === (int) $d->id) ? 'selected' : ''; ?>>
                <?php echo $h($d->code . ' - ' . ($d->date ? date('d-m-Y', strtotime($d->date)) : '') . ' - ' . $d->party . ' - ' . trim($d->currency . ' ' . number_format((float) $d->total, 2))); ?></option>
            <?php } ?>
          </select>
          <span class="hint">Without a return, items are optional (leave them empty for a value-only note).</span>
        </div>
      </div>

      <div id="items_box" style="display:none;">
        <div class="sec">Items</div>
        <table class="nt">
          <thead><tr><th>Item</th><th style="width:110px;">Source qty</th><th style="width:110px;">Already noted</th><th style="width:110px;">Available</th>
              <th style="width:140px;">Price (<span class="cur_code">FC</span>)</th><th style="width:120px;">Qty</th><th style="width:140px;">Total</th></tr></thead>
          <tbody id="items_body"></tbody>
          <tfoot><tr><td colspan="6" style="text-align:right;">Items total</td><td class="num" id="items_total">0.00</td></tr></tfoot>
        </table>
      </div>

      <div class="sec">3. Accounts</div>
      <div class="row">
        <div class="col-md-6 mb-2">
          <label for="party_id"><?php echo $party_word; ?> <span class="req">*</span> <span class="hint">(<?php echo $is_d ? 'debited' : 'credited'; ?> with the total)</span></label>
          <select class="form-control form-control-sm nf-s2" id="party_id" name="party_id" required>
            <option value="">Select <?php echo strtolower($party_word); ?></option>
            <?php foreach ($parties as $p) { ?>
              <option value="<?php echo (int) $p->account_id; ?>" <?php echo ($n && (int) $n->party_account_id === (int) $p->account_id) ? 'selected' : ''; ?>><?php echo $h(trim($p->account_name)); ?></option>
            <?php } ?>
          </select>
        </div>
      </div>

      <label><?php echo $against_word; ?> <span class="req">*</span></label>
      <table class="nt" id="lines_tbl">
        <thead><tr><th>Account</th><th style="width:180px;">Amount (<span class="cur_code">FC</span>)</th><th style="width:150px;">AED</th><th style="width:50px;"></th></tr></thead>
        <tbody id="lines_body">
          <?php foreach ($lines as $l) { ?>
            <tr>
              <td><select class="form-control form-control-sm nf-s2 line-acc" name="line_account[]">
                <option value="">Select account</option>
                <?php foreach ($accounts as $a) { ?><option value="<?php echo (int) $a->account_id; ?>" <?php echo (int) $a->account_id === (int) $l->account_id ? 'selected' : ''; ?>><?php echo $h($a->account_name); ?></option><?php } ?>
              </select></td>
              <td><input type="number" step="0.01" min="0" class="form-control form-control-sm num line-amt" name="line_amount[]" value="<?php echo $l->fc_amount !== '' ? $h(number_format((float) $l->fc_amount, 2, '.', '')) : ''; ?>"></td>
              <td class="num line-aed">0.00</td>
              <td style="text-align:center;"><button type="button" class="btn btn-xs btn-outline-danger del-line" title="Remove">&times;</button></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="add_line">+ Add line</button>
      <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="use_items" style="display:none;">Use items total</button>

      <div class="row mt-3">
        <div class="col-md-4">
          <label style="font-weight:400;"><input type="checkbox" id="apply_vat" name="apply_vat" value="1" <?php echo ($n && (int) $n->apply_vat === 1) ? 'checked' : ''; ?>>
            Add VAT <?php echo rtrim(rtrim(number_format($vat_rate, 2), '0'), '.'); ?>% (<?php echo $is_d ? 'Cr Input VAT' : 'Dr Output VAT'; ?>)</label>
        </div>
      </div>

      <dl class="tot">
        <div><dt>Amount before VAT (<span class="cur_code">FC</span>)</dt><dd id="t_net">0.00</dd></div>
        <div><dt>VAT (<span class="cur_code">FC</span>)</dt><dd id="t_vat">0.00</dd></div>
        <div><dt>Note total (<span class="cur_code">FC</span>)</dt><dd id="t_gross">0.00</dd></div>
        <div><dt>Note total in AED</dt><dd id="t_aed">0.00</dd></div>
      </dl>
      <div class="msg" id="check_msg"></div>

      <div class="mt-3">
        <label for="narration">Narration</label>
        <textarea class="form-control" id="narration" name="narration" rows="2"><?php echo $n ? $h($n->narration) : ''; ?></textarea>
      </div>

      <div class="ln_solid"></div>
      <button type="submit" class="btn btn-primary" id="save_btn"><?php echo $n ? 'Update' : 'Save'; ?> <?php echo $is_d ? 'Debit Note' : 'Credit Note'; ?></button>
      <a class="btn btn-secondary" href="<?php echo site_url($is_d ? 'Accounts/view_debit_note_list' : 'Accounts/view_credit_note_list'); ?>">Cancel</a>
    </form>
  </div>
</div>

<script>
(function () {
  var KIND = '<?php echo $is_d ? 'D' : 'C'; ?>';
  var NOTE_ID = <?php echo $n ? (int) $n->id : 0; ?>;
  var VAT_RATE = <?php echo (float) $vat_rate; ?>;
  var EDIT_QTY = <?php echo json_encode((object) $item_qty); ?>;
  var lineTpl = $('#lines_body tr:first').clone();

  if ($.fn.select2) { $('.nf-s2').select2({ width: '100%' }); }

  function num(v) { var x = parseFloat(v); return isNaN(x) ? 0 : x; }
  function r2(x) { return Math.round((x + 1e-9) * 100) / 100; }
  function fmt(x) { return r2(x).toFixed(2); }
  function code() { return (($('#currency_id option:selected').data('code') || 'AED') + '').toUpperCase(); }
  function rate() { return code() === 'AED' ? 1 : num($('#exchange_rate').val()); }

  function onCurrency(setRate) {
    var c = code();
    $('.cur_code').text(c);
    if (c === 'AED') { $('#rate_box').hide(); $('#exchange_rate').val(1); }
    else { $('#rate_box').show(); if (setRate) $('#exchange_rate').val(num($('#currency_id option:selected').data('rate')) || 1); }
    recalc();
  }

  function itemsTotal() {
    var t = 0;
    $('#items_body tr').each(function () {
      var q = num($(this).find('.it-qty').val()), p = num($(this).find('.it-price').val());
      var lt = r2(q * p);
      $(this).find('.it-total').text(fmt(lt));
      t += lt;
    });
    $('#items_total').text(fmt(t));
    return r2(t);
  }

  function recalc() {
    var rt = rate(), net = 0;
    $('#lines_body tr').each(function () {
      var a = num($(this).find('.line-amt').val());
      net += a;
      $(this).find('.line-aed').text(fmt(a * rt));
    });
    net = r2(net);
    var vat = $('#apply_vat').is(':checked') ? r2(net * VAT_RATE / 100) : 0;
    var gross = r2(net + vat);
    $('#t_net').text(fmt(net)); $('#t_vat').text(fmt(vat)); $('#t_gross').text(fmt(gross)); $('#t_aed').text(fmt(gross * rt));

    var it = $('#items_body tr').length ? itemsTotal() : 0, msg = '';
    var hasQty = $('#items_body .it-qty').filter(function () { return num($(this).val()) > 0; }).length > 0;
    if ($('#return_id').val() && !hasQty) msg = 'Enter the quantity for at least one returned item.';
    else if (hasQty && Math.abs(it - net) >= 0.01) msg = 'Items total ' + fmt(it) + ' must equal the amount before VAT ' + fmt(net) + '. Use "Use items total" to copy it.';
    else if (code() !== 'AED' && rt <= 0) msg = 'Enter the exchange rate.';
    $('#check_msg').text(msg).toggle(msg !== '');
  }

  function loadSource() {
    var ret = $('#return_id').val(), doc = $('#doc_id').val();
    if (!ret && !doc) { $('#items_body').empty(); $('#items_box, #use_items').hide(); recalc(); return; }
    $.getJSON('<?php echo site_url('Accounts/note_source'); ?>', { kind: KIND, return_id: ret || 0, doc_id: ret ? 0 : (doc || 0), note_id: NOTE_ID })
      .done(function (d) {
        if (!d.ok || !d.source) { alert('The selected document was not found.'); return; }
        var s = d.source;
        if (s.doc_id && String($('#doc_id').val()) !== String(s.doc_id)) { $('#doc_id').val(s.doc_id).trigger('change.select2'); }
        if (s.party_account_id) { $('#party_id').val(s.party_account_id).trigger('change'); }
        if (!NOTE_ID && s.currency_id) {
          $('#currency_id').val(s.currency_id); onCurrency(false);
          if (code() !== 'AED') $('#exchange_rate').val(s.rate);
        }
        var html = '';
        (d.items || []).forEach(function (it) {
          var pre = EDIT_QTY[it.product_id] || null;
          html += '<tr><td>' + $('<div>').text(it.item_name || ('Item ' + it.product_id)).html() + '</td>' +
            '<td class="num">' + num(it.src_qty).toFixed(2) + '</td><td class="num">' + num(it.noted_qty).toFixed(2) + '</td>' +
            '<td class="num">' + num(it.available).toFixed(2) + '</td>' +
            '<td><input type="number" step="0.01" min="0" class="form-control form-control-sm num it-price" name="item_price[' + it.product_id + ']" value="' + (pre ? pre[1] : it.price).toFixed(2) + '"></td>' +
            '<td><input type="number" step="0.001" min="0" max="' + it.available + '" class="form-control form-control-sm num it-qty" name="item_qty[' + it.product_id + ']" value="' + (pre ? pre[0] : '') + '"' + (it.available <= 0 && !pre ? ' disabled' : '') + '></td>' +
            '<td class="num it-total">0.00</td></tr>';
        });
        $('#items_body').html(html || '<tr><td colspan="7" style="text-align:center;color:#6c757d;">No items on this document.</td></tr>');
        $('#items_box').show(); $('#use_items').toggle(!!html);
        recalc();
      })
      .fail(function () { alert('Could not load the items.'); });
  }

  $('#currency_id').on('change', function () { onCurrency(true); });
  $('#exchange_rate, #apply_vat').on('input change', recalc);
  $('#lines_body').on('input', '.line-amt', recalc);
  $('#items_body').on('input', '.it-qty, .it-price', function () {
    var mx = num($(this).attr('max'));
    if ($(this).hasClass('it-qty') && $(this).attr('max') !== undefined && num($(this).val()) > mx) $(this).val(mx);
    recalc();
  });
  $('#return_id').on('change', function () {
    if ($(this).val()) { var doc = $(this).find('option:selected').data('doc'); if (doc) $('#doc_id').val(doc).trigger('change.select2'); }
    loadSource();
  });
  $('#doc_id').on('change', function () { if (!$('#return_id').val()) loadSource(); });

  $('#add_line').on('click', function () {
    var $r = lineTpl.clone();
    $r.find('select').val('').removeClass('select2-hidden-accessible').next('.select2').remove();
    $r.find('.line-amt').val('');
    $('#lines_body').append($r);
    if ($.fn.select2) $r.find('.nf-s2').select2({ width: '100%' });
    recalc();
  });
  $('#lines_body').on('click', '.del-line', function () {
    if ($('#lines_body tr').length > 1) { $(this).closest('tr').remove(); recalc(); }
  });
  $('#use_items').on('click', function () {
    var t = itemsTotal(), $rows = $('#lines_body tr');
    $rows.find('.line-amt').val('');
    $rows.first().find('.line-amt').val(fmt(t));
    recalc();
  });

  $('#note_form').on('submit', function () {
    recalc();
    if ($('#check_msg').is(':visible')) { alert($('#check_msg').text()); return false; }
    return confirm('Post this ' + (KIND === 'D' ? 'debit' : 'credit') + ' note for ' + $('#t_gross').text() + ' ' + code() + ' (' + $('#t_aed').text() + ' AED)?');
  });

  onCurrency(false);
  if ($('#return_id').val() || $('#doc_id').val()) loadSource();
})();
</script>
