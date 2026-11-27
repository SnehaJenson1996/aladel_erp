    <!-- jQuery -->
    <script src="<?php echo base_url()."vendors/jquery/dist/jquery.min.js";?>"></script>
    <!-- Bootstrap -->
    <script src="<?php echo base_url()."vendors/bootstrap/dist/js/bootstrap.bundle.min.js";?>"></script>
    <!-- FastClick -->
    <script src="<?php echo base_url()."vendors/fastclick/lib/fastclick.js";?>"></script>
    <!-- NProgress -->
    <script src="<?php echo base_url()."vendors/nprogress/nprogress.js";?>"></script>
    <!-- Chart.js -->
    <script src="<?php echo base_url()."vendors/Chart.js/dist/Chart.min.js";?>"></script>
    <!-- gauge.js -->
    <script src="<?php echo base_url()."vendors/gauge.js/dist/gauge.min.js";?>"></script>
    <!-- bootstrap-progressbar -->
    <script src="<?php echo base_url()."vendors/bootstrap-progressbar/bootstrap-progressbar.min.js";?>"></script>
    <!-- iCheck -->
    <script src="<?php echo base_url()."vendors/iCheck/icheck.min.js";?>"></script>
    <!-- Skycons -->
    <script src="<?php echo base_url()."vendors/skycons/skycons.js";?>"></script>
    <!-- Flot -->
    <script src="<?php echo base_url()."vendors/Flot/jquery.flot.js";?>"></script>
    <script src="<?php echo base_url()."vendors/Flot/jquery.flot.pie.js";?>"></script>
    <script src="<?php echo base_url()."vendors/Flot/jquery.flot.time.js";?>"></script>
    <script src="<?php echo base_url()."vendors/Flot/jquery.flot.stack.js";?>"></script>
    <script src="<?php echo base_url()."vendors/Flot/jquery.flot.resize.js";?>"></script>
    <!-- Flot plugins -->
    <script src="<?php echo base_url()."vendors/flot.orderbars/js/jquery.flot.orderBars.js";?>"></script>
    <script src="<?php echo base_url()."vendors/flot-spline/js/jquery.flot.spline.min.js";?>"></script>
    <script src="<?php echo base_url()."vendors/flot.curvedlines/curvedLines.js";?>"></script>
    <!-- DateJS -->
    <script src="<?php echo base_url()."vendors/DateJS/build/date.js";?>"></script>
    <!-- JQVMap -->
    <script src="<?php echo base_url()."vendors/jqvmap/dist/jquery.vmap.js";?>"></script>
    <script src="<?php echo base_url()."vendors/jqvmap/dist/maps/jquery.vmap.world.js";?>"></script>
    <script src="<?php echo base_url()."vendors/jqvmap/examples/js/jquery.vmap.sampledata.js";?>"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="<?php echo base_url()."vendors/moment/min/moment.min.js";?>"></script>
    <script src="<?php echo base_url()."vendors/bootstrap-daterangepicker/daterangepicker.js";?>"></script>

      <!-- Datatables -->
    <script src=<?php echo base_url()."/vendors/datatables.net/js/jquery.dataTables.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-buttons/js/buttons.flash.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-buttons/js/buttons.html5.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-buttons/js/buttons.print.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-responsive/js/dataTables.responsive.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/datatables.net-scroller/js/dataTables.scroller.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/jszip/dist/jszip.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/pdfmake/build/pdfmake.min.js"; ?>></script>
    <script src=<?php echo base_url()."/vendors/pdfmake/build/vfs_fonts.js"; ?>></script>

    <!-- Custom Theme Scripts -->
    <script src="<?php echo base_url()."public/build/js/custom.min.js";?>" ></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
// Global keyboard helpers for date fields (native type=date inputs)
$(document).on('keydown', 'input[type="date"]', function (e) {
  var el = this;
  // T = today, Delete/Backspace on a full-field selection is handled natively
  if ((e.key === 't' || e.key === 'T') && !e.ctrlKey && !e.altKey && !e.metaKey) {
    e.preventDefault();
    var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; };
    el.value = d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate());
    $(el).trigger('input').trigger('change');
    return;
  }
  // F4 opens the calendar picker
  if (e.key === 'F4' && el.showPicker) { e.preventDefault(); try { el.showPicker(); } catch (x) {} return; }
  // Enter moves to the next field instead of submitting
  if (e.key === 'Enter') {
    e.preventDefault();
    var f = $(el).closest('form');
    var fields = (f.length ? f : $(document)).find('input:visible:not([readonly]):not([disabled]), select:visible:not([disabled]), textarea:visible:not([disabled]), button[type="submit"]:visible');
    var idx = fields.index(el);
    if (idx > -1 && idx < fields.length - 1) fields.eq(idx + 1).focus();
  }
});

// Global: in every Select2 search, list items that START with the typed text first
if ($.fn.select2 && $.fn.select2.defaults) {
  $.fn.select2.defaults.set('sorter', function (results) {
    var term = ($('.select2-container--open .select2-search__field').last().val() || '').toLowerCase().trim();
    if (!term) return results;
    var starts = [], others = [];
    results.forEach(function (r) {
      ((r.text || '').toLowerCase().trim().indexOf(term) === 0 ? starts : others).push(r);
    });
    return starts.concat(others);
  });
}

function initializeSelect2(selectElement) {
  selectElement.select2({
    placeholder: "Select an item...",
    allowClear:true,
    ajax: {
      url: '<?= base_url("index.php/Item/search_item") ?>',
      dataType: 'json',
      delay: 250,
      data: function (params) {
        return { q: params.term };
      },
      processResults: function (data, params) {
        const items = $.map(data, function (item) {
          return {
            id: item.item_id,
            text: item.item_model
          };
        });

        // Always prepend "None" to the list
        items.unshift({ id: '', text: 'None' });

        return { results: items };
      },
      cache: true
    }
  });
}

  $(document).ready(function () {
    initializeSelect2($('.item-select2'));
  });
</script>
    <script src="<?php echo base_url()."public/build/css/setup_ui.js"; ?>"></script>
    <script>
    // Log out after a period with no mouse or keyboard activity in any tab
    (function () {
      var limit = <?= (int) $this->config->item('idle_timeout') ?> * 1000;
      if (limit <= 0) { return; } // idle logout not configured
      var key = 'erp_last_activity', pinged = Date.now();
      function touch() {
        var now = Date.now();
        if (now - Number(localStorage.getItem(key)) > limit) { return check(); }
        localStorage.setItem(key, now);
        if (now - pinged > 60000) {
          pinged = now;
          fetch('<?= base_url('index.php/Login/keepalive') ?>', { credentials: 'same-origin' });
        }
      }
      function check() {
        if (Date.now() - Number(localStorage.getItem(key)) > limit) {
          window.location.replace('<?= base_url('index.php/Login/logout') ?>');
        }
      }
      localStorage.setItem(key, Date.now());
      ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach(function (e) {
        document.addEventListener(e, touch, { passive: true, capture: true });
      });
      document.addEventListener('visibilitychange', check);
      setInterval(check, 15000);
      // Reload pages restored from the Back/Forward cache so the login check runs again
      window.addEventListener('pageshow', function (e) { if (e.persisted) { window.location.reload(); } });
    })();
    </script>
    
	
  </body>
</html>