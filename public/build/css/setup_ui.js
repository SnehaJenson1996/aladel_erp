/* Adds icons to section headings on Setup/Company forms (Font Awesome 4.6.3 safe icons). */
(function () {
  if (!document.body.classList.contains('setup-ui')) return;
  var map = [
    ['intermediate bank', 'fa-exchange'], ['bank', 'fa-university'],
    ['trade license', 'fa-certificate'], ['license', 'fa-certificate'],
    ['billing', 'fa-map-marker'], ['shipping', 'fa-truck'], ['address', 'fa-map-marker'],
    ['contact', 'fa-phone'], ['passport', 'fa-book'], ['emirates', 'fa-credit-card'],
    ['labor', 'fa-tag'], ['labour', 'fa-tag'], ['salary', 'fa-money'],
    ['access', 'fa-key'], ['supplier', 'fa-truck'], ['employee', 'fa-user'],
    ['customer', 'fa-briefcase'], ['designation', 'fa-sitemap'], ['branch', 'fa-code-fork'],
    ['user', 'fa-users'], ['company', 'fa-building'], ['currency', 'fa-money'],
    ['location', 'fa-map-marker'], ['discount', 'fa-percent'], ['document', 'fa-file-text-o'],
    ['enquir', 'fa-question-circle'], ['estimation', 'fa-calculator'], ['quotation', 'fa-file-text-o'], ['invoice', 'fa-file-text'], ['sales order', 'fa-shopping-cart'], ['delivery', 'fa-truck'], ['return', 'fa-undo'], ['warranty', 'fa-shield'], ['budget', 'fa-pie-chart'], ['survey', 'fa-search'], ['terms', 'fa-list-alt'], ['payment', 'fa-money'], ['product', 'fa-cubes'], ['summary', 'fa-calculator'], ['progress', 'fa-line-chart'], ['project', 'fa-tasks'], ['material', 'fa-clipboard'], ['timeline', 'fa-calendar'], ['team', 'fa-users'], ['issue', 'fa-share-square-o'], ['reservation', 'fa-bookmark'], ['adjustment', 'fa-sliders'], ['reorder', 'fa-refresh'], ['allocation', 'fa-random'], ['stock', 'fa-archive'], ['claim', 'fa-shield'], ['rfq', 'fa-paper-plane'], ['request for', 'fa-paper-plane'], ['purchase order', 'fa-shopping-basket'], ['grn', 'fa-inbox'], ['goods', 'fa-inbox'], ['purchase return', 'fa-undo'], ['attendance', 'fa-calendar-check-o'], ['overtime', 'fa-clock-o'], ['allowance', 'fa-exchange'], ['deduction', 'fa-exchange'], ['gratuity', 'fa-gift'], ['corporate', 'fa-folder-open'], ['joining', 'fa-user-plus'], ['leave', 'fa-plane'], ['resign', 'fa-sign-out'], ['vehicle', 'fa-car'], ['approval', 'fa-check-square-o'], ['ppm', 'fa-cogs'], ['complaint', 'fa-exclamation-triangle'], ['reminder', 'fa-bell'], ['report', 'fa-bar-chart'], ['amc', 'fa-certificate'], ['brand', 'fa-tag'], ['item', 'fa-cubes'], ['unit', 'fa-balance-scale'], ['import', 'fa-upload'], ['personal', 'fa-user'], ['general', 'fa-info-circle'], ['tax', 'fa-percent'], ['vat', 'fa-percent']
  ];
  function iconFor(t) {
    t = t.toLowerCase();
    for (var i = 0; i < map.length; i++) if (t.indexOf(map[i][0]) !== -1) return map[i][1];
    return 'fa-folder-open-o';
  }
  var nodes = document.querySelectorAll('.x_content form h4, .x_content form h3, .x_content form h5, .x_content form h6, .card-body form h4, .card-body form h5, .card-body form h6, .x_title h2');
  nodes.forEach(function (h) {
    if (h.querySelector('.sec-icon')) return;
    var txt = (h.textContent || '').trim();
    if (!txt) return;
    var i = document.createElement('i');
    i.className = 'fa ' + iconFor(txt) + ' sec-icon';
    h.insertBefore(i, h.firstChild);
    h.classList.add('sec-heading');
  });
})();

/* ---------- List page enhancements ---------- */
(function () {
  if (!document.body.classList.contains('setup-ui') || typeof jQuery === 'undefined') return;
  var $ = jQuery;
  var statusMap = {
    active: 'ok', approved: 'ok', completed: 'ok', paid: 'ok', open: 'ok', yes: 'ok', received: 'ok', delivered: 'ok', won: 'ok', accepted: 'ok',
    inactive: 'bad', rejected: 'bad', cancelled: 'bad', canceled: 'bad', closed: 'bad', no: 'bad', lost: 'bad', overdue: 'bad', deleted: 'bad',
    pending: 'warn', draft: 'warn', 'in progress': 'warn', partial: 'warn', 'partially paid': 'warn', new: 'warn', submitted: 'warn', hold: 'warn', 'on hold': 'warn'
  };
  function enhance() {
    $('.setup-ui table.table').each(function () {
      var $t = $(this);
      if ($t.closest('.su-table-wrap').length === 0 && $t.find('thead').length && !$t.closest('.dataTables_wrapper').length) {
        // wrap non-DataTables tables as well
        $t.wrap('<div class="su-table-wrap"></div>');
      }
      $t.find('tbody td').each(function () {
        var $td = $(this);
        if ($td.children().length || $td.data('su')) return;
        var key = $.trim($td.text()).toLowerCase();
        if (statusMap[key]) {
          $td.data('su', 1).html('<span class="su-pill su-' + statusMap[key] + '">' + $.trim($td.text()) + '</span>');
        }
      });
    });
    $('.dataTables_filter input').attr('placeholder', 'Search...').addClass('su-search');
    $('.dataTables_wrapper').each(function () {
      var $w = $(this);
      var $p = $w.parent();
      if ($p.hasClass("su-dt-card")) return;
      if ($p.hasClass("su-table-wrap")) $p.removeClass("su-table-wrap").addClass("su-dt-card");
      else $w.wrap('<div class="su-dt-card"></div>');
    });
  }
  $(function () {
    enhance();
    setTimeout(enhance, 400);
    setTimeout(enhance, 1200);
    $(document).on('init.dt draw.dt', enhance);
  });
})();

/* ---------- Uniform button roles: primary / secondary / add / delete ---------- */
(function () {
  if (!document.body.classList.contains('setup-ui')) return;
  var SKIP = '.close, .btn-close, .dropdown-toggle, .dt-button, .join-btn, .su-btn-skip, .navbar *, .nav-tabs *, .pagination *, .page-title *, .btn-group[data-toggle="buttons"] *, .select2-container *, .daterangepicker *';
  var rePrimary = /^(submit|save|update|create|approve|filter|apply|schedule|re ?schedule|re ?survey|confirm|generate|import|upload|send|post|search|add to|calculate)\b/i;
  var reSecondary = /^(cancel|reset|close|back|clear|discard|no)\b/i;
  var reAdd = /^(\+|add)\b/i;
  var reDel = /^(delete|remove)\b/i;

  function role(el) {
    var txt = (el.value && el.tagName === 'INPUT' ? el.value : el.textContent || '').replace(/\s+/g, ' ').trim();
    var cls = (el.className || '') + '';
    var html = el.innerHTML || '';
    var type = (el.getAttribute('type') || '').toLowerCase();
    if (type === 'reset' || reSecondary.test(txt)) return 'secondary';
    if (/fa-trash|glyphicon-trash|fa-times|glyphicon-remove|fa-minus|glyphicon-minus/.test(html) || /remove|delete|btn-danger/i.test(cls) || reDel.test(txt)) return 'del';
    if (/fa-plus|glyphicon-plus/.test(html) || /(^|[\s_-])add/i.test(cls) || reAdd.test(txt)) return 'add';
    if (type === 'submit' || rePrimary.test(txt)) return 'primary';
    return '';
  }
  function classify(root) {
    var list = (root || document).querySelectorAll('.x_content .btn, .card-body .btn, .modal-body .btn, .modal-footer .btn, form button, form input[type="submit"], form input[type="reset"], form input[type="button"].btn');
    for (var i = 0; i < list.length; i++) {
      var el = list[i];
      if (el.__su || (el.matches && el.matches(SKIP))) continue;
      var r = role(el);
      if (!r) continue;
      el.__su = 1;
      el.classList.add('su-btn', 'su-btn-' + r);
      var iconOnly = !((el.textContent || el.value || '').replace(/\s+/g, '').length);
      if (iconOnly) el.classList.add('su-btn-icon');
      if (el.tagName === 'BUTTON' || el.tagName === 'A') {
        if (r === 'add' && !el.querySelector('.fa, .glyphicon')) el.insertAdjacentHTML('afterbegin', '<i class="fa fa-plus"></i> ');
        if (r === 'del' && !el.querySelector('.fa, .glyphicon') && !iconOnly) el.insertAdjacentHTML('afterbegin', '<i class="fa fa-trash"></i> ');
        if (r === 'primary' && !el.querySelector('.fa, .glyphicon') && /^(submit|save|update|create)/i.test((el.textContent || '').trim())) el.insertAdjacentHTML('afterbegin', '<i class="fa fa-check"></i> ');
        if (r === 'secondary' && !el.querySelector('.fa, .glyphicon') && /^cancel|^close|^back/i.test((el.textContent || '').trim())) el.insertAdjacentHTML('afterbegin', '<i class="fa fa-times"></i> ');
        if (r === 'secondary' && !el.querySelector('.fa, .glyphicon') && /^reset|^clear/i.test((el.textContent || '').trim())) el.insertAdjacentHTML('afterbegin', '<i class="fa fa-undo"></i> ');
      }
    }
  }
  function run() { classify(document); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
  setTimeout(run, 500);
  if (window.MutationObserver) {
    var t;
    new MutationObserver(function () { clearTimeout(t); t = setTimeout(run, 60); })
      .observe(document.body, { childList: true, subtree: true });
  }
})();
