<link rel="stylesheet" href="<?php echo base_url() ?>public/expand_row/jquery.treegrid.css">
<script type="text/javascript" src="<?php echo base_url() ?>public/expand_row/jquery.treegrid.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>public/expand_row/jquery.treegrid.bootstrap3.js"></script>

<?php $this->load->helper('Account_helper.php'); ?>

<div class="x_panel">
	<div class="x_title">
		<h2>Balance Sheet</h2>
		<ul class="nav navbar-right panel_toolbox">
			<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
			<li><a class="close-link"><i class="fa fa-close"></i></a></li>
		</ul>
		<div class="clearfix"></div>
	</div>

	<div class="x_content">
		<form id="main" method="post" action="<?php echo base_url() . 'index.php/Accounts/get_balance_sheet'; ?>"
			class="form-horizontal form-label-left" autocomplete="off" enctype="multipart/form-data">

			<div class="form-group row">
				<label class="control-label col-md-1 col-sm-2 col-xs-12">From <span class="required">*</span></label>
				<?php
				$from_date = !empty($from) ? date('Y-m-d', strtotime($from)) : date('Y-m-d');
				$to_date   = !empty($to) ? date('Y-m-d', strtotime($to)) : date('Y-m-d');
				?>

				<div class="col-md-3 col-sm-3 col-xs-12">
					<div class="input-group">
						<input type="date" class="form-control" id="from" name="from" value="<?= $from_date ?>">
					</div>
				</div>

				<label class="control-label col-md-1 col-sm-2 col-xs-12">To <span class="required">*</span></label>
				<div class="col-md-3 col-sm-3 col-xs-12">
					<div class="input-group">
						<input type="date" class="form-control" id="to" name="to" value="<?= $to_date ?>">
					</div>
				</div>
				<div class="col-md-2 col-sm-2 col-xs-12">
					<button type="submit" id="view" class="btn btn-primary">Go</button>
				</div>
			</div>
		</form>

		<div class="row">
			<!-- Liabilities Section -->
			<div class="col-md-6 col-sm-12 col-xs-12">
				<div class="x_panel tile">
					<div class="x_title">
						<h3>Liabilities</h3>
						<div class="clearfix"></div>
					</div>
					<div class="x_content table-responsive">
						<table class="table table-bordered table-striped tree-2">
							<thead>
								<tr>
									<th>Account Title</th>
									<th class="text-right">Amount</th>
								</tr>
							</thead>
							<tbody>
								<tr class="treegrid-0">
									<td><strong>Liabilities</strong></td>
									<td></td>
								</tr>

								<?php
								$result = get_group_details(0, 2);
								foreach ($result as $k) { ?>
									<tr class="treegrid-0">
										<td>
											<?php echo anchor(
												"Accounts/drill_balance_sheetw/{$k->group_no}/{$from}/{$to}",
												"<b>" . html_escape($k->group_name) . "</b>"
											); ?>
										</td>
										<td class="text-right">
											<?php
											$gno = "";
											$gno1 = get_group_nos($k->group_no);
											if ($gno1 != '') {
												$gno = $k->group_no;
												$gno2 = get_group_nos($gno1);

												if ($gno2 != '')
													$gno = $k->group_no . ',' . $gno1 . ',' . $gno2;
												else
													$gno = $k->group_no . ',' . $gno1;

												echo get_group_total1($gno, $from, $to);
											} else {
												echo get_group_total1($k->group_no, $from, $to);
											}
											?>
										</td>
									</tr>
								<?php } ?>
							</tbody>
							<tfoot>
								<tr>
									<td><b>Opening Balance</b></td>
									<td class="text-right"><?php echo sprintf("%0.2f", get_total_for_balance_sheet_with_date(2, $from)); ?></td>
								</tr>
								<tr>
									<td><b>Grand Total</b></td>
									<td class="text-right">
										<?php
										$debit_total = get_total_for_balance_sheet(2);
										echo sprintf("%0.2f", $debit_total);
										?>
									</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>

			<!-- Assets Section -->
			<div class="col-md-6 col-sm-12 col-xs-12">
				<div class="x_panel tile">
					<div class="x_title">
						<h3>Assets</h3>
						<div class="clearfix"></div>
					</div>
					<div class="x_content table-responsive">
						<table class="table table-bordered table-striped tree-2">
							<thead>
								<tr>
									<th>Account Title</th>
									<th class="text-right">Amount</th>
								</tr>
							</thead>
							<tbody>
								<tr class="treegrid-0">
									<td><strong>Assets</strong></td>
									<td></td>
								</tr>

								<?php
								$result = get_group_details(0, 1);
								foreach ($result as $kk) { ?>
									<tr class="treegrid-0">
										<td>
											<?php echo anchor(
												"Accounts/drill_balance_sheetw/{$kk->group_no}/{$from}/{$to}",
												"<b>" . html_escape($kk->group_name) . "</b>"
											); ?>
										</td>
										<td class="text-right">
											<?php
											$gno = "";
											$gno1 = get_group_nos($kk->group_no);
											if ($gno1 != '') {
												$gno = $kk->group_no;
												$gno2 = get_group_nos($gno1);

												if ($gno2 != '')
													$gno = $kk->group_no . ',' . $gno1 . ',' . $gno2;
												else
													$gno = $kk->group_no . ',' . $gno1;

												echo get_group_total1($gno, $from, $to);
											} else {
												echo get_group_total1($kk->group_no, $from, $to);
											}
											?>
										</td>
									</tr>
								<?php } ?>
							</tbody>
							<tfoot>
								<tr>
									<td><b>Opening Balance</b></td>
									<td class="text-right"><?php echo sprintf("%0.2f", get_total_for_balance_sheet_with_date(1, $from)); ?></td>
								</tr>
								<tr>
									<td><b>Grand Total</b></td>
									<td class="text-right">
										<?php
										$debit_total1 = get_total_for_balance_sheet(1);
										echo sprintf("%0.2f", $debit_total1);
										?>
									</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div> <!-- row end -->
	</div> <!-- x_content end -->
</div> <!-- x_panel end -->



<script type="text/javascript">
	$(document).ready(function() {
		$('.tree').treegrid();
		$('.tree-2').treegrid({
			expanderExpandedClass: 'glyphicon glyphicon-minus',
			expanderCollapsedClass: 'glyphicon glyphicon-plus'
		});

	});
	$(document).ready(function() {
		$('.datepicker1').datepicker({
			format: 'yyyy-mm-dd', // or 'dd-mm-yyyy' as per your format
			autoclose: true,
			todayHighlight: true
		});
	});
</script>