<?php
$month_start = date("Y-m-01");
$month_end   = date("Y-m-t");
$all_branches = $this->Company_model->get_all_branches();
/*
 * Shared filter bar + Excel / CSV / Print buttons for the survey report tables.
 * Expects (via $this->load->view data):
 *   $col        = ['date' => int, 'branch' => int, 'surveyor' => int, 'visit' => int, 'payment' => int]  (column indexes)
 *                 add 'customer' => int to also show a Customer filter
 *   $surveyor_label = optional name for the Surveyor filter
 *   $export_cols = array of column indexes to include in Excel / CSV / Print
 *   $report_title = string
 */
$visit_types = ['PPM', 'Sales Survey', 'Callout', 'Service Visit', 'Warranty Visit', 'AMC Visit', 'Project', 'Installation'];
$payments    = ['Collected', 'FOC', 'Pending'];
$surveyor_label = $surveyor_label ?? 'Surveyor';
?>
<div class="row" id="survey-filters" style="margin-bottom:10px;">
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;">From Date</label>
        <input type="date" id="f_from" class="form-control input-sm" value="<?= $month_start ?>">
    </div>
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;">To Date</label>
        <input type="date" id="f_to" class="form-control input-sm" value="<?= $month_end ?>">
    </div>
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;">Branch</label>
        <select id="f_branch" class="form-control input-sm">
            <option value="">All</option>
            <?php foreach ($all_branches as $b): ?>
                <option value="<?= htmlspecialchars($b->branch_name) ?>"><?= htmlspecialchars($b->branch_name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if (isset($col['customer'])) { ?>
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;">Customer</label>
        <select id="f_customer" class="form-control input-sm"><option value="">All</option></select>
    </div>
    <?php } ?>
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;"><?= $surveyor_label ?></label>
        <select id="f_surveyor" class="form-control input-sm"><option value="">All</option></select>
    </div>
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;">Visit Type</label>
        <select id="f_visit" class="form-control input-sm">
            <option value="">All</option>
            <?php foreach ($visit_types as $v): ?><option value="<?= $v ?>"><?= $v ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 col-sm-4 form-group">
        <label style="font-size:12px;">Payment</label>
        <select id="f_payment" class="form-control input-sm">
            <option value="">All</option>
            <?php foreach ($payments as $p): ?><option value="<?= $p ?>"><?= $p ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-12">
        <button type="button" id="f_reset" class="btn btn-sm btn-default">This Month</button>
        <button type="button" id="f_all" class="btn btn-sm btn-default">All Dates</button>
    </div>
</div>

<script>
$(window).on("load", function () {
    var col   = <?= json_encode($col) ?>;
    var title = <?= json_encode($report_title) ?>;
    var exportCols = <?= json_encode(array_values($export_cols)) ?>;

    if ($.fn.DataTable.isDataTable('#survey-report-table')) {
        $('#survey-report-table').DataTable().destroy();
    }

    function btn(extend, text) {
        return { extend: extend, text: text, title: title, exportOptions: { columns: exportCols } };
    }

    var table = $('#survey-report-table').DataTable({
        responsive: false,
        autoWidth: false,
        dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
            btn('excelHtml5', '<i class="fa fa-file-excel-o"></i> Excel'),
            {
                text: '<i class="fa fa-print"></i> Print',
                action: function () { printReport(); }
            }
        ]
    });

    // Clean print: builds a plain white page in a hidden frame (no pop-up, theme colours not used)
    function printReport() {
        function esc(s) { return $('<div>').text(s).html(); }
        var f = $('#f_from').val(), t = $('#f_to').val(), parts = [];
        if (f || t) { parts.push('Period: ' + (f || '...') + ' to ' + (t || '...')); }
        [['#f_branch', 'Branch'], ['#f_customer', 'Customer'], ['#f_surveyor', <?= json_encode($surveyor_label) ?>], ['#f_visit', 'Visit Type'], ['#f_payment', 'Payment']].forEach(function (x) {
            if ($(x[0]).val()) { parts.push(x[1] + ': ' + $(x[0]).val()); }
        });

        var html = '<table><thead><tr>';
        exportCols.forEach(function (c) { html += '<th>' + esc($(table.column(c).header()).text().trim()) + '</th>'; });
        html += '</tr></thead><tbody>';
        var no = 0;
        table.rows({ search: 'applied', order: 'applied' }).data().each(function (row) {
            no++;
            html += '<tr>';
            exportCols.forEach(function (c, i) {
                var v = (i === 0) ? String(no) : $('<div>').html(row[c]).text().trim();   // renumber the # column
                html += '<td>' + esc(v) + '</td>';
            });
            html += '</tr>';
        });
        html += '</tbody></table>';

        var doc = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + esc(title) + '</title><style>' +
            '@page { size: landscape; margin: 10mm; }' +
            'body { font-family: Arial, sans-serif; font-size: 11px; color: #000; background: #fff; margin: 0; }' +
            'h1 { font-size: 18px; text-align: center; margin: 0 0 4px; }' +
            '.sub { text-align: center; margin-bottom: 8px; }' +
            'table { width: 100%; border-collapse: collapse; }' +
            'th, td { border: 1px solid #000; padding: 4px 6px; text-align: left; vertical-align: top; }' +
            'th { background: #e9e9e9; }' +
            'thead { display: table-header-group; } tr { page-break-inside: avoid; }' +
            '</style></head><body><h1>' + esc(title) + '</h1><div class="sub">' + esc(parts.join('  |  ')) + '</div>' + html + '</body></html>';

        var frame = document.createElement('iframe');
        frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
        document.body.appendChild(frame);
        var d = frame.contentWindow.document;
        d.open(); d.write(doc); d.close();
        setTimeout(function () {
            frame.contentWindow.focus();
            frame.contentWindow.print();
            setTimeout(function () { document.body.removeChild(frame); }, 1500);
        }, 250);
    }

    // Fill the Customer and Surveyor dropdowns from the table data (Branch list comes from branch_master)
    function fillSelect(sel, idx) {
        var seen = {};
        table.column(idx).data().each(function (v) {
            v = $('<div>').html(v).text().trim();
            if (v && !seen[v]) { seen[v] = true; }
        });
        Object.keys(seen).sort().forEach(function (v) {
            $(sel).append($('<option>').val(v).text(v));
        });
    }
    fillSelect('#f_surveyor', col.surveyor);
    if (col.customer !== undefined) { fillSelect('#f_customer', col.customer); }

    // Custom row filter
    $.fn.dataTable.ext.search.push(function (settings, data) {
        if (settings.nTable.id !== 'survey-report-table') { return true; }
        var from = $('#f_from').val(), to = $('#f_to').val();
        var d = (data[col.date] || '').trim().substring(0, 10);
        if (from && (!d || d < from)) { return false; }
        if (to && (!d || d > to)) { return false; }
        var checks = [['#f_branch', col.branch], ['#f_surveyor', col.surveyor], ['#f_customer', col.customer],
                      ['#f_visit', col.visit], ['#f_payment', col.payment]];
        for (var i = 0; i < checks.length; i++) {
            var want = $(checks[i][0]).val();
            if (want && (data[checks[i][1]] || '').trim() !== want) { return false; }
        }
        return true;
    });

    $('#survey-filters input, #survey-filters select').on('change', function () { table.draw(); });
    // "This Month": reset every filter and show the current month
    $('#f_reset').on('click', function () {
        $('#survey-filters select').val('');
        $('#f_from').val(<?= json_encode($month_start) ?>);
        $('#f_to').val(<?= json_encode($month_end) ?>);
        table.draw();
    });
    // "All Dates": clear the date range only
    $('#f_all').on('click', function () {
        $('#f_from, #f_to').val('');
        table.draw();
    });

    // Apply the default (current month) filter on first load
    table.draw();
});
</script>
