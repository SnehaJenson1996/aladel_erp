<?php $h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }; ?>
<style>
  .fy-wrap { font-size: 13px; }
  .fy-wrap h2 { margin: 0 0 2px; font-size: 18px; font-weight: 700; }
  .fy-wrap .fy-sub { margin: 0 0 16px; color: #6c757d; }
  .fy-wrap .fy-sec { margin: 18px 0 8px; font-weight: 700; color: #1f4e79; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; }
  .fy-wrap .fy-sum { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px 18px; margin: 0; }
  @media (max-width: 767px) { .fy-wrap .fy-sum { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  .fy-wrap .fy-sum dt { font-size: 12px; font-weight: 400; color: #6c757d; }
  .fy-wrap .fy-sum dd { margin: 2px 0 0; font-size: 14px; font-variant-numeric: tabular-nums; }
  .fy-wrap .fy-sum dd.big { font-size: 16px; font-weight: 700; }
  .fy-wrap .profit { color: #1e6b34; } .fy-wrap .loss { color: #b02a37; }
  .fy-wrap table.fy-table { width: 100%; border-collapse: collapse; }
  .fy-wrap .fy-table th, .fy-wrap .fy-table td { border: 1px solid #dee2e6; padding: 6px 10px; }
  .fy-wrap .fy-table thead th { background: #f1f3f5; text-align: center; }
  .fy-wrap .fy-table td.num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; width: 150px; }
  .fy-wrap .fy-table td.ctr { text-align: center; width: 44px; }
  .fy-wrap .fy-table tfoot td { font-weight: 700; background: #f1f3f5; }
  .fy-wrap .fy-table tr.re td { background: #f6faf7; }
  .fy-wrap .fy-alert { display: none; margin: 10px 0; padding: 10px 14px; border-radius: 4px; border: 1px solid; }
  .fy-wrap .fy-alert.err { background: #f8d7da; border-color: #f1aeb5; color: #842029; }
  .fy-wrap .fy-alert.warn { background: #fff3cd; border-color: #ffe69c; color: #664d03; }
  .fy-wrap .fy-alert ul { margin: 6px 0 0 18px; padding: 0; }
  .fy-wrap .fy-steps { padding-left: 20px; line-height: 1.7; }
  .fy-wrap .fy-confirm { display: flex; gap: 8px; align-items: flex-start; margin: 14px 0 0; font-weight: 400; }
  .fy-wrap .fy-confirm input { margin-top: 3px; }
</style>

<div class="x_panel fy-wrap">
  <div class="x_content">
    <h2>Financial Year Closing</h2>
    <p class="fy-sub">Transfers the year's net profit or loss to the retained earnings account and locks the year against further postings.</p>

    <?php if ($this->session->flashdata('success')) { ?>
      <div class="alert alert-success"><?php echo $h($this->session->flashdata('success')); ?></div>
    <?php } ?>
    <?php if ($this->session->flashdata('error')) { ?>
      <div class="alert alert-danger"><?php echo $h($this->session->flashdata('error')); ?></div>
    <?php } ?>

    <form id="close_fy_form" method="post" action="<?php echo site_url('Accounts/close_financial_year'); ?>" autocomplete="off">

      <div class="fy-sec">1. Select the year and the retained earnings account</div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="year_id">Financial Year <span class="text-danger">*</span></label>
          <select name="year_id" id="year_id" class="form-control" required>
            <option value="">Select year to close</option>
            <?php foreach ((array) $financial_years as $fy) { if (strtolower($fy->status) !== 'open') continue;
                  $scope = ((int) $fy->branch_id > 0) ? (isset($branch_names[(int) $fy->branch_id]) ? $branch_names[(int) $fy->branch_id] : 'Branch ' . (int) $fy->branch_id) : 'All branches'; ?>
              <option value="<?php echo (int) $fy->id; ?>">
                <?php echo $h($fy->fy_name . '  (' . date('d-m-Y', strtotime($fy->start_date)) . ' to ' . date('d-m-Y', strtotime($fy->end_date)) . ')  - ' . $scope); ?>
              </option>
            <?php } ?>
          </select>
          <?php if (empty($financial_years)) { ?>
            <small class="text-muted">No open financial year. Add one under Financial Year first.</small>
          <?php } ?>
        </div>
        <div class="col-md-6 mb-3">
          <label for="retained_earnings_acc_id">Retained Earnings Account <span class="text-danger">*</span></label>
          <select name="retained_earnings_acc_id" id="retained_earnings_acc_id" class="form-control" required>
            <option value="">Select reserves / equity ledger</option>
            <?php foreach ((array) $equity_accounts as $acc) { ?>
              <option value="<?php echo (int) $acc->id; ?>"><?php echo $h($acc->account_name); ?></option>
            <?php } ?>
          </select>
          <small class="text-muted">The net profit or loss is posted to this ledger.</small>
        </div>
      </div>

      <div id="fy_loading" class="text-muted" style="display:none;">Checking the financial year...</div>
      <div id="fy_blocked" class="fy-alert err"></div>

      <div id="fy_result" style="display:none;">
        <div class="fy-sec">2. Year summary</div>
        <dl class="fy-sum">
          <div><dt>Financial year</dt><dd id="s_name"></dd></div>
          <div><dt>Period</dt><dd id="s_period"></dd></div>
          <div><dt>Branch scope</dt><dd id="s_scope"></dd></div>
          <div><dt>Closing voucher no.</dt><dd id="s_code"></dd></div>
          <div><dt>Total income</dt><dd id="s_income"></dd></div>
          <div><dt>Total expense</dt><dd id="s_expense"></dd></div>
          <div><dt>Net result</dt><dd id="s_net" class="big"></dd></div>
          <div><dt>Ledgers to clear</dt><dd id="s_count"></dd></div>
        </dl>

        <div id="fy_unbal" class="fy-alert warn"></div>

        <div class="fy-sec">3. Closing entry to be posted</div>
        <table class="fy-table">
          <thead><tr><th>#</th><th>Account</th><th>Debit</th><th>Credit</th></tr></thead>
          <tbody id="e_body"></tbody>
          <tfoot><tr><td colspan="2" style="text-align:right;">Total</td><td class="num" id="e_dr"></td><td class="num" id="e_cr"></td></tr></tfoot>
        </table>
        <small class="text-muted">Each income and expense ledger (including all sub-groups) is brought to nil; the difference goes to the retained earnings account. Lines are posted per branch.</small>

        <div class="fy-sec">4. What happens when you close</div>
        <ol class="fy-steps">
          <li>One balanced journal (voucher type YE) is posted on the last day of the year.</li>
          <li>The year is locked: no vouchers can be added or edited with a date inside it.</li>
          <li>The Profit &amp; Loss for this year keeps showing the year's real figures.</li>
          <li>Asset and liability balances carry into the next year; income and expense ledgers start the next year at nil.</li>
          <li>To undo, re-open the latest closed year from the Financial Year list. The closing entry is removed.</li>
        </ol>

        <label class="fy-confirm">
          <input type="checkbox" id="confirm_chk">
          <span>I have reviewed the figures above and want to close this financial year.</span>
        </label>
      </div>

      <div class="ln_solid"></div>
      <a href="<?php echo site_url('Accounts/close_financial_year'); ?>" class="btn btn-secondary">Reset</a>
      <button type="submit" id="close_btn" class="btn btn-danger" disabled>Close Financial Year</button>
    </form>
  </div>
</div>

<script>
(function () {
  var $year = $('#year_id'), $re = $('#retained_earnings_acc_id');
  var $btn = $('#close_btn'), $chk = $('#confirm_chk');
  var state = { ok: false };

  if ($.fn.select2) { $re.select2({ width: '100%' }); }

  function fmt(n) { return Number(n).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function esc(t) { return $('<div>').text(t == null ? '' : t).html(); }
  function refreshButton() { $btn.prop('disabled', !(state.ok && $re.val() && $chk.is(':checked'))); }

  function renderEntry() {
    var lines = state.lines || [], dr = 0, cr = 0, html = '', i = 1;
    lines.forEach(function (l) {
      dr += l.dr; cr += l.cr;
      html += '<tr><td class="ctr">' + (i++) + '</td><td>' + esc(l.name) + '</td><td class="num">' + (l.dr ? fmt(l.dr) : '') + '</td><td class="num">' + (l.cr ? fmt(l.cr) : '') + '</td></tr>';
    });
    var diff = Math.round((dr - cr) * 100) / 100;
    var reName = $re.val() ? $re.find('option:selected').text() : 'Retained earnings account (select above)';
    if (diff !== 0) {
      var rdr = diff < 0 ? Math.abs(diff) : 0, rcr = diff > 0 ? diff : 0;
      dr += rdr; cr += rcr;
      html += '<tr class="re"><td class="ctr">' + (i++) + '</td><td>' + esc(reName) + '</td><td class="num">' + (rdr ? fmt(rdr) : '') + '</td><td class="num">' + (rcr ? fmt(rcr) : '') + '</td></tr>';
    }
    if (!lines.length) {
      html = '<tr><td colspan="4" style="text-align:center;color:#6c757d;padding:14px;">No income or expense postings in this year. Only the year lock will be applied.</td></tr>';
    }
    $('#e_body').html(html);
    $('#e_dr').text(fmt(dr));
    $('#e_cr').text(fmt(cr));
  }

  function load() {
    $('#fy_result, #fy_blocked').hide();
    $chk.prop('checked', false);
    state = { ok: false };
    refreshButton();
    if (!$year.val()) return;

    $('#fy_loading').show();
    $.getJSON('<?php echo site_url('Accounts/year_close_preview'); ?>', { year_id: $year.val() })
      .done(function (d) {
        $('#fy_loading').hide();
        if (!d.ok) { $('#fy_blocked').text(d.msg).show(); return; }
        if (d.blocked) { $('#fy_blocked').text(d.blocked).show(); return; }

        $('#s_name').text(d.fy_name);
        $('#s_period').text(d.from + ' to ' + d.to);
        $('#s_scope').text(d.scope);
        $('#s_code').text(d.voucher_code);
        $('#s_income').text(fmt(d.income));
        $('#s_expense').text(fmt(d.expense));
        $('#s_net').text((d.net_profit >= 0 ? 'Net profit ' : 'Net loss ') + fmt(Math.abs(d.net_profit)))
                   .removeClass('profit loss').addClass(d.net_profit >= 0 ? 'profit' : 'loss');
        $('#s_count').text(d.lines.length);

        if (d.unbalanced > 0) {
          var li = d.unbalanced_list.map(function (u) { return '<li>' + esc(u.code) + ' (' + esc(u.date) + ') - difference ' + fmt(u.diff) + '</li>'; }).join('');
          $('#fy_unbal').html('<b>' + d.unbalanced + ' voucher(s) up to the year end do not balance (debit differs from credit).</b> ' +
            'The closing does not change them, but the Balance Sheet will not tally until they are corrected.<ul>' + li + '</ul>' +
            (d.unbalanced > 10 ? '<div>Showing the first 10.</div>' : '')).show();
        } else {
          $('#fy_unbal').hide();
        }

        state = { ok: true, lines: d.lines };
        renderEntry();
        $('#fy_result').show();
        refreshButton();
      })
      .fail(function () {
        $('#fy_loading').hide();
        $('#fy_blocked').text('Could not check the year. Reload the page and try again.').show();
      });
  }

  $year.on('change', load);
  $re.on('change', function () { if (state.ok) renderEntry(); refreshButton(); });
  $chk.on('change', refreshButton);

  $('#close_fy_form').on('submit', function () {
    return confirm('Post the year-end closing entry and lock the financial year?');
  });
})();
</script>
