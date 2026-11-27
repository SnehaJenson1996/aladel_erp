
<style>
.card-body{
    background:#f4f6f9;
}

.pnl-container{
    background:#fff;
    border:1px solid #dcdcdc;
    border-radius:6px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.pnl-header{
    background:#34495e;
    color:#fff;
    padding:12px;
    text-align:center;
}

.pnl-header h4{
    margin:0;
    font-weight:600;
}

.pnl-header small{
    color:#dcdcdc;
}

.pnl-title{
    background:#ecf0f1;
    font-weight:600;
    color:#2c3e50;
}

.pnl-filter {
    background:#fff;
    padding:15px;
    margin-bottom:20px;
    border-radius:5px;
    box-shadow:0 1px 5px rgba(0,0,0,.08);
}

.table td,
.table th{
    padding:6px 10px !important;
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#f8fbff;
}

.group-row{
    background:#f7f7f7;
    font-weight:600;
    color:#2c3e50;
}

.amount{
    text-align:right;
    white-space:nowrap;
}

.account-link{
    color:#007bff;
    text-decoration:none;
}

.account-link:hover{
    text-decoration:underline;
}

.total-row{
    background:#34495e;
    color:#fff;
    font-size:14px;
    font-weight:600;
}

.gross-profit{
    color:#28a745;
    font-weight:600;
}

.gross-loss{
    color:#dc3545;
    font-weight:600;
}

.net-profit{
    color:#28a745;
    font-weight:700;
    border-top:2px solid #28a745;
}

.net-loss{
    color:#dc3545;
    font-weight:700;
    border-top:2px solid #dc3545;
}

.border-right{
    border-right:2px solid #dee2e6 !important;
}

.report-section{
    padding:10px;
}

@media print{

    .btn,
    form{
        display:none !important;
    }

    body{
        background:#fff;
    }

    .card-body{
        padding:0;
        background:#fff;
    }

    .pnl-container{
        box-shadow:none;
        border:1px solid #000;
    }

    @page{
        size:A4 landscape;
        margin:10mm;
    }
}
</style>

<?php $this->load->helper('account_helper.php');?>
<div class="card-body" id="printArea">

    <form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Accounts/view_profit_and_loss" class="form-horizontal" autocomplete="off" name="question" enctype="multipart/form-data">
       <div class="form-group row pnl-filter">

    <!-- From -->
    <label class="col-lg-1 col-form-label">
        From <span style="color:red">*</span>
    </label>
    <div class="col-lg-3 col-md-3 col-sm-6">
        <input type="date" class="form-control form-control-sm" id="from" name="from" value="<?php echo $from; ?>">
    </div>

    <!-- To -->
    <label class="col-lg-1 col-form-label">
        To <span style="color:red">*</span>
    </label>
    <div class="col-lg-3 col-md-3 col-sm-6">
        <input type="date" class="form-control form-control-sm" id="to" name="to" value="<?php echo $to; ?>">
    </div>

    <!-- Branch -->
    <label class="col-lg-1 col-form-label">
        Branch
    </label>
    <div class="col-lg-2 col-md-3 col-sm-6">
        <select name="branch_id" id="branch_id" class="form-control form-control-sm">
            <option value="">All Branches</option>
            <?php foreach ($branch_list as $branch) { ?>
                <option value="<?php echo $branch->branch_id; ?>"
                    <?php echo ($branch_id == $branch->branch_id) ? 'selected' : ''; ?>>
                    <?php echo $branch->branch_name; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <!-- Button -->
   <div class="col-lg-3 col-md-4 col-sm-6">
    <input type="submit" id="view" name="go"
           value="Go"
           class="btn btn-sm btn-primary"
           style="margin-top:25px;">

   <button type="button"
        class="btn btn-success btn-sm"
        style="margin-top:25px;"
        onclick="printProfitLoss()">
    Print
</button>

  <button type="button"
        class="btn btn-info btn-sm"
        style="margin-top:25px;"
        onclick="exportProfitLoss()">
    Export Excel
</button>
</div>

</div>    
    </form>

    
<div class="form-group row">

		<!-- Income -->

		<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 dt-responsive table-responsive">

			<table class="table table-bordered table-condensed">

				<thead>

					<tr>
						<th>Income</th>
						<th width="150">Amount</th>
					</tr>

				</thead>

				<tbody>

					<tr>
						<td><b>Income</b></td>
						<td></td>
					</tr>

					<!-- Income Table (Replace the href in loop) -->
				<?php foreach ($income as $i) { ?>
					<tr>
						<td>
							<a href="javascript:void(0);" 
							class="open-drilldown" 
							data-id="<?php echo $i->account_id; ?>" 
							data-name="<?php echo htmlspecialchars($i->account_name); ?>">
								<?php echo $i->account_name; ?>
							</a>
						</td>
						<td align="right"><?php echo number_format($i->total, 2); ?></td>
					</tr>
				<?php } ?>
				</tbody>

				<tfoot>

					<tr>

						<td><b>Total Income</b></td>

						<td align="right">

							<b><?php echo number_format($total_income, 2); ?></b>

						</td>

					</tr>

				</tfoot>

			</table>

		</div>
		<!-- Expense -->

		<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 dt-responsive table-responsive">

			<table class="table table-bordered table-condensed">

				<thead>

					<tr>
						<th>Expense</th>
						<th width="150">Amount</th>
					</tr>

				</thead>

				<tbody>

					<tr>
						<td><b>Expense</b></td>
						<td></td>
					</tr>

					<!-- Expense Table (Replace the href in loop) -->
					<?php foreach ($expense as $e) { ?>
						<tr>
							<td>
								<a href="javascript:void(0);" 
								class="open-drilldown" 
								data-id="<?php echo $e->account_id; ?>" 
								data-name="<?php echo htmlspecialchars($e->account_name); ?>">
									<?php echo $e->account_name; ?>
								</a>
							</td>
							<td align="right"><?php echo number_format(abs($e->total), 2); ?></td>
						</tr>
					<?php } ?>

				</tbody>

				<tfoot>

					<tr>

						<td><b>Total Expense</b></td>

						<td align="right">

							<b><?php echo number_format($total_expense, 2); ?></b>

						</td>

					</tr>

				</tfoot>

			</table>

		</div>

	</div>

	<!-- Net Profit / Loss -->

	<div class="form-group row">

		<div class="col-md-12">

			<table class="table table-bordered table-condensed">

				<tr>

					<td align="right" style="font-size:16px;font-weight:bold;">

						<?php if ($net_profit >= 0) { ?>

							<span style="color:green;">

								Net Profit :
								<?php echo number_format($net_profit, 2); ?>

							</span>

						<?php } else { ?>

							<span style="color:red;">

								Net Loss :
								<?php echo number_format(abs($net_profit), 2); ?>

							</span>

						<?php } ?>

					</td>

				</tr>

			</table>

		</div>

	</div>

</div>
<!-- Dynamic Drilldown Modal -->
<div class="modal fade" id="drilldownModal" tabindex="-1" role="dialog" aria-labelledby="drilldownModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="drilldownModalLabel">Ledger Drilldown</h5>
                <button type="button" class="close close-modal" data-dismiss="modal" data-target="#drilldownModal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="modal-loading" class="text-center py-4" style="display:none;">
                    <i class="fa fa-spinner fa-spin fa-2x"></i> Loading transactions...
                </div>
                <div id="modal-content-area">
                    <!-- AJAX content loads here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm close-modal" data-dismiss="modal" data-target="#drilldownModal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>

    $(document).ready(function () {
    $('.open-drilldown').on('click', function (e) {
        e.preventDefault();
        
        var accountId = $(this).data('id');
        var accountName = $(this).data('name');
        var fromDate = $('#from').val();
        var toDate = $('#to').val();

        $('#drilldownModalLabel').text('Ledger Details: ' + accountName);
        $('#modal-content-area').html('');
        $('#modal-loading').show();
        
        // Show modal explicitly
        $('#drilldownModal').modal('show');

        $.ajax({
            url: "<?php echo base_url(); ?>index.php/Accounts/ajax_drilldown",
            type: "POST",
            data: {
                account_id: accountId,
                from: fromDate,
                to: toDate
            },
            success: function (response) {
                $('#modal-loading').hide();
                $('#modal-content-area').html(response);
            },
            error: function () {
                $('#modal-loading').hide();
                $('#modal-content-area').html('<div class="alert alert-danger">Failed to load transaction details.</div>');
            }
        });
    });

    // Explicitly handle close button clicks and backdrop cleanup
    $(document).on('click', '[data-dismiss="modal"], .close-modal', function (e) {
        e.preventDefault();
        $('#drilldownModal').modal('hide');
    });

    // Ensure state cleanup when the modal finishes closing
    $('#drilldownModal').on('hidden.bs.modal', function () {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });
});

function printProfitLoss()
{
    var from = $('#from').val();
    var to = $('#to').val();
    var branch_id = $('#branch_id').val();

    var url = "<?php echo base_url('index.php/Accounts/print_profit_and_loss'); ?>";

    var form = $('<form>', {
        method: 'POST',
        action: url,
        target: '_blank'
    });

    form.append($('<input>', {
        type: 'hidden',
        name: 'from',
        value: from
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'to',
        value: to
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'branch_id',
        value: branch_id
    }));

    $('body').append(form);

    form.submit();

    form.remove();
}
function exportProfitLoss()
{
    var from = $('#from').val();
    var to = $('#to').val();
    var branch_id = $('#branch_id').val();

    var url = "<?php echo base_url('index.php/Accounts/export_profit_and_loss'); ?>";

    var form = $('<form>', {
        method: 'POST',
        action: url,
        target: '_blank'
    });

    form.append($('<input>', {
        type: 'hidden',
        name: 'from',
        value: from
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'to',
        value: to
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'branch_id',
        value: branch_id
    }));

    $('body').append(form);

    form.submit();

    form.remove();
}
</script>