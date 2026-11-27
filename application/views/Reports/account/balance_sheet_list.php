<style>
@media print {
    body { margin: 0; background: #fff; }
    .btn, form, .bs-status { display: none !important; }
    .bs-container { display: flex; gap: 10px; width: 100%; align-items: flex-start; }
    .bs-column { flex: 1; width: 49.5%; }
    .bs-column table { width: 100% !important; }
    .card-body { width: 100%; padding: 10px; }
    .row { margin-left: 0; margin-right: 0; }
}

body.modal-open { overflow: hidden; padding-right: 0 !important; }
html { overflow-y: scroll; }
thead { display: table-header-group; }
tfoot { display: table-footer-group; }
tfoot td { height: 0; padding: 0; }

.card-body { background: #f4f6f9; padding: 20px; }
.bs-report-header { text-align: center; margin-bottom: 20px; }
.bs-report-header h2 { margin: 0; font-size: 24px; font-weight: 700; color: #2c3e50; }
.bs-report-header p { margin: 5px 0 0; color: #777; font-size: 13px; }
.bs-container { display: flex; gap: 20px; align-items: flex-start; }
.bs-column { width: 50%; }
.bs-column table { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.08); border-radius: 6px; overflow: hidden; }
.bs-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.bs-table th { background: #34495e; color: #fff; font-weight: 600; padding: 10px; border: 1px solid #34495e; text-transform: uppercase; }
.bs-table td { border: 1px solid #e4e7ea; padding: 7px 10px; }
.bs-table tbody tr:nth-child(even) { background: #fafafa; }
.bs-table tbody tr:hover { background: #f5f9ff; }
.text-right { text-align: right; }
.tree tr td:first-child { font-weight: 500; }
.drilldown-link { color: #007bff; text-decoration: none; }
.drilldown-link:hover { color: #0056b3; text-decoration: underline; }
.divider { border-bottom: 2px solid #000 !important; height: 5px; padding: 0 !important; }
.bs-table tfoot th { background: #f1f3f5; color: #000; font-size: 14px; font-weight: 700; }
.bs-status { margin-top: 20px; text-align: center; font-size: 15px; font-weight: bold; }
.bs-status .ok { display: inline-block; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px 20px; border-radius: 4px; }
.bs-status .error { display: inline-block; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px 20px; border-radius: 4px; }
.form-group { background: #fff; padding: 15px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 1px 5px rgba(0,0,0,.08); }
.btn-primary, .btn-success { padding: 6px 20px; }
.modal-content { border-radius: 8px; }
.modal-header { background: #34495e; color: #fff; }
.modal-title { color: #fff; }
</style>

<?php $this->load->helper('Account_helper.php'); ?>

<div class="card-body">
    <form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Accounts/view_balance_sheet" class="form-horizontal" autocomplete="off" name="question">
        <div class="form-group row">
            <input type="hidden" id="from" name="from" value="<?php echo $from; ?>">
            
            <label class="col-sm-1 col-form-label">Till Date <span style="color: red;">*</span></label>
            <div class="col-sm-2">
                <input tabindex="2" type="date" class="form-control" id="to" name="to" value="<?php echo $to; ?>" required>
            </div>
        
            <label class="col-sm-1 col-form-label">Branch</label>
            <div class="col-sm-2">
                <select class="form-control" name="branch_id" id="branch_id">
                    <option value="">All Branches</option>
                    <?php foreach($branch_list as $b){ ?>
                        <option value="<?= $b->branch_id ?>" <?= ($branch_id == $b->branch_id) ? 'selected' : '' ?>>
                            <?= $b->branch_name ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
                <input type="submit" id="view" name="go" value="Go" class="btn btn-sm btn-primary" />
                <button type="button" onclick="printBalanceSheet()" class="btn btn-success btn-sm">Print</button>
                <button type="button" class="btn btn-info btn-sm" onclick="exportBalanceSheet()">Export Excel</button>
            </div>          
        </div>
    </form>

    <?php
    $asset_total = array_sum(array_map(fn($g) => (float)$g->balance, $assets ?? []));
    $liab_total  = array_sum(array_map(fn($g) => (float)$g->balance, $liabilities ?? []));
    ?>

    <div id="printArea">
        <div class="bs-report-header">
            <h2>BALANCE SHEET</h2>
            <p>Period : <?php echo date('d-M-Y', strtotime($from)); ?> To <?php echo date('d-M-Y', strtotime($to)); ?></p>
        </div>

        <div class="bs-container">
            <!-- LIABILITIES -->
            <div class="bs-column" id="col-liabilities">
                <table class="bs-table tree">
                    <thead>
                        <tr>
                            <th>Liabilities</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $row_id = 1000;
                        if(empty($liabilities)): ?>
                        
                            <tr><td colspan="2">No Data</td></tr>
                        <?php else:
                            render_tree_rows($liabilities, $row_id); 
                        endif; ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="2" class="divider"></td></tr>
                        <tr>
                            <th>Total</th>
                            <th class="text-right"><?php echo number_format($liab_total, 2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- ASSETS -->
            <div class="bs-column" id="col-assets">
                <table class="bs-table tree">
                    <thead>
                        <tr>
                            <th>Assets</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $row_id = 1;
                        if(empty($assets)): ?>
                            <tr><td colspan="2">No Data</td></tr>
                        <?php else:
                            render_tree_rows($assets, $row_id); 
                        endif; ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="2" class="divider"></td></tr>
                        <tr>
                            <th>Total</th>
                            <th class="text-right"><?php echo number_format($asset_total, 2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="bs-status">
            <?php if (round($asset_total, 2) == round($liab_total, 2)): ?>
                <span class="ok">✔ Balance Sheet Tallies</span>
            <?php else: ?>
                <span class="error">✖ Not Tally (Difference: <?php echo number_format(abs($asset_total - $liab_total), 2); ?>)</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DRILLDOWN MODAL -->
<div id="drillModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ledger Drilldown</h4>
            </div>
            <div class="modal-body">
                <div id="drillContent">Loading...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php 

function render_tree_rows($groups, &$row_id = 1, $parent_id = 0, $level = 0) {
    global $from, $to, $branch_id;
    foreach ($groups as $group) {  
        if (round((float)$group->balance, 2) == 0) {
            continue;
        }
        $current_id = $row_id++;
        $parent_class = $parent_id ? "treegrid-parent-$parent_id" : "";

        echo "<tr class='treegrid-$current_id $parent_class'>";
        echo "<td style='padding-left:" . ($level * 20) . "px; font-weight:bold;'>" . htmlspecialchars($group->group_name) . "</td>";
        echo "<td style='text-align:right; font-weight:bold;'>" . number_format(abs((float)$group->balance), 2) . "</td>";
        echo "</tr>";

        if (!empty($group->ledgers)) {
           
            foreach ($group->ledgers as $ledger) {
                if (round((float)$ledger->balance, 2) == 0) {
                    continue;
                }
                $ledger_id = $row_id++;
                echo "<tr class='treegrid-$ledger_id treegrid-parent-$current_id'>";
                echo "<td style='padding-left:" . (($level + 1) * 20) . "px'>";
                echo "<a href='javascript:void(0);' class='drilldown-link' data-id='" . $ledger->account_id . "' data-from='" . $from . "' data-to='" . $to . "' data-branch='" . $branch_id . "'>" . htmlspecialchars($ledger->name) . "</a>";
                echo "</td>";
                echo "<td style='text-align:right'>";
                echo ((float)$ledger->balance < 0 ? '(' : '') . number_format(abs((float)$ledger->balance), 2) . ((float)$ledger->balance < 0 ? ')' : '');
                echo "</td>";
                echo "</tr>";
            }
        }

        if (!empty($group->children)) {
            render_tree_rows($group->children, $row_id, $current_id, $level + 1);
        }
    }
}

?>

<script type="text/javascript">
function formatSingleTable() {
    let assetRows = [];
    let liabRows = [];

    document.querySelectorAll('#col-assets table tr').forEach(tr => { assetRows.push(tr.innerHTML); });
    document.querySelectorAll('#col-liabilities table tr').forEach(tr => { liabRows.push(tr.innerHTML); });

    let max = Math.max(assetRows.length, liabRows.length);
    let html = '';

    for (let i = 0; i < max; i++) {
        html += '<tr>';
        html += assetRows[i] ? assetRows[i] : '<td></td><td></td>';
        html += liabRows[i] ? liabRows[i] : '<td></td><td></td>';
        html += '</tr>';
    }
    return html;
}

function printBalanceSheet() {
    if ($.fn.treegrid) { $('.tree').treegrid('expandAll'); }
    var myWindow = window.open('', '', 'width=1000,height=700');
    myWindow.document.write(`
        <html>
        <head>
            <title>Balance Sheet</title>
            <style>
                body { font-family: Arial; font-size: 13px; margin: 20px; color: #000; }
                h2 { text-align: center; margin-bottom: 5px; }
                table { width: 100%; border-collapse: collapse; }
                th { background: #e9ecef; font-weight: bold; text-align: left; padding: 8px; border: 1px solid #000; }
                td { padding: 6px 8px; border: 1px solid #000; }
                .text-right { text-align: right; }
            </style>
        </head>
        <body>
            <h2>Balance Sheet</h2>
            <table>
                <thead>
                    <tr>
                        <th>Assets</th>
                        <th class="text-right">Amount</th>
                        <th>Liabilities & Equity</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>${formatSingleTable()}</tbody>
            </table>
        </body>
        </html>
    `);
    myWindow.document.close();
    myWindow.onload = function () {
        myWindow.focus();
        myWindow.print();
        myWindow.close();
    };
}

function exportBalanceSheet() {
    if ($.fn.treegrid) { $('.tree').treegrid('expandAll'); }
    var content = `
    <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
    <head>
        <meta charset="UTF-8">
        <style>
            body{ font-family:Arial; font-size:12px; }
            table{ border-collapse:collapse; width:100%; }
            th,td{ border:1px solid #000; padding:5px; }
            th{ background:#e9ecef; font-weight:bold; }
            .text-right{ text-align:right; }
        </style>
    </head>
    <body>
        <h2 style="text-align:center;">Balance Sheet</h2>
        <table>
            <thead>
                <tr>
                    <th>Assets</th>
                    <th>Amount</th>
                    <th>Liabilities & Equity</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>${formatSingleTable()}</tbody>
        </table>
    </body>
    </html>`;

    var blob = new Blob([content], { type: "application/vnd.ms-excel" });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = "Balance_Sheet.xls";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

$(document).ready(function() {
    $('.tree').treegrid({
        initialState: 'collapsed',
        expanderExpandedClass: 'glyphicon glyphicon-minus',
        expanderCollapsedClass: 'glyphicon glyphicon-plus'
    });

    if(!$('#from').val()){
        let today = new Date();
        let year = today.getFullYear();
        $('#from').val(year + '-01-01');
        $('#to').val(today.toISOString().split('T')[0]);
    }
});

$(document).on('click', '.drilldown-link', function () {
    let account_id = $(this).data('id');
    let from       = $(this).data('from');
    let to         = $(this).data('to');
    let branch_id  = $(this).data('branch') || $('#branch_id').val();

    $('#drillModal').modal('show');
    $('#drillContent').html('Loading...');

    $.ajax({
        url: "<?php echo base_url('index.php/Accounts/drilldown_balance_sheet'); ?>",
        type: "GET",
        data: { account_id: account_id, from: from, to: to, branch_id: branch_id },
        success: function (response) { $('#drillContent').html(response); },
        error: function () { $('#drillContent').html('<p style="color:red;">Error loading data</p>'); }
    });
});

$(document).on('click', '.modal .close, .modal .btn-default', function () {
    $('#drillModal').modal('hide');
});
</script>