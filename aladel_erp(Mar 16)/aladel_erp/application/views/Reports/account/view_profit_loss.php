<?php
$this->load->helper('account_helper.php');
$opening_amt = sprintf("%0.2f", get_pnl_opening_stock_amt($from));
$closing_amt = sprintf("%0.2f", get_pnl_closing_stock_amt($from, $to));
$mid_income_total = 0;
$last_income_total = 0;
$result = get_group_details(1, 3);

foreach ($result as $kk) {
	if ($kk->group_no == 14) {
		$gno = "";
		$gno1 = get_group_nos($kk->group_no);
		if ($gno1 != '') {
			$gno = $kk->group_no;
			$gno2 = get_group_nos($gno1);

			if ($gno2 != '')
				$gno = $kk->group_no . ',' . $gno1 . ',' . $gno2;
			else
				$gno = $kk->group_no . ',' . $gno1;

			$gtot2 = get_group_total1($gno, $from, $to);
			$mid_income_total = $gtot2 + $mid_income_total;
		} else {
			$gtot2 = get_group_total1($kk->group_no, $from, $to);
			$mid_income_total = $gtot2 + $mid_income_total;
		}
	}

	$income_calculation = $mid_income_total + $closing_amt;

	if ($kk->group_no == 12 || $kk->group_no == 10) {
		$gno = "";
		$gno1 = get_group_nos($kk->group_no);
		if ($gno1 != '') {
			$gno = $kk->group_no;
			$gno2 = get_group_nos($gno1);

			if ($gno2 != '')
				$gno = $kk->group_no . ',' . $gno1 . ',' . $gno2;
			else
				$gno = $kk->group_no . ',' . $gno1;

			$gtot2 = get_group_total1($gno, $from, $to);
			$last_income_total = $gtot2 + $last_income_total;
		} else {
			$gtot2 = get_group_total1($kk->group_no, $from, $to);
			$last_income_total = $gtot2 + $last_income_total;
		}
	}
}

$total = 0.00;
$gross_loss = 0.00;
$gross_profit = 0.00;
?>

<div class="right_col" role="main">
	<div class="">
		<div class="page-title">
			<div class="title_left">
				<h3>Profit & Loss Statement</h3>
			</div>
		</div>
		<div class="clearfix"></div>

		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
						<h2>Profit & Loss Report</h2>
						<div class="clearfix"></div>
					</div>

					<div class="x_content">
						<form id="main" method="post" action="<?php echo base_url('index.php/Accounts/get_profit_and_loss'); ?>" class="form-horizontal" autocomplete="off" enctype="multipart/form-data">
							<div class="form-group row">
								<label class="control-label col-md-1 col-sm-1 col-xs-12">From <span class="required">*</span></label>
								<div class="col-md-3 col-sm-3 col-xs-12">
									<div class="input-group">
										<input type="date" class="form-control" id="from" name="from"
											value="<?php echo !empty($from) ? date('Y-m-d', strtotime($from)) : ''; ?>">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
									</div>
								</div>

								<label class="control-label col-md-1 col-sm-1 col-xs-12">To <span class="required">*</span></label>
								<div class="col-md-3 col-sm-3 col-xs-12">
									<div class="input-group">
										<input type="date" class="form-control" id="to" name="to"
											value="<?php echo !empty($to) ? date('Y-m-d', strtotime($to)) : ''; ?>">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
									</div>
								</div>

								<div class="col-md-2 col-sm-2 col-xs-12">
									<input type="submit" id="view" name="go" value="Go" class="btn btn-primary">
								</div>
							</div>
						</form>

						<div class="row">
							<!-- LEFT SIDE TABLE -->
							<div class="col-md-6 col-sm-6 col-xs-12">
								<table class="table table-bordered table-condensed table-striped">
									<thead>
										<tr>
											<th>Particulars</th>
											<th>Amount</th>
											<th>Group Total</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td><b>Opening Stock</b></td>
											<td></td>
											<td align="right"><?php echo $opening_amt; ?></td>
										</tr>

										<?php
										$mid_total = 0;
										$result = get_group_details(1, 4);
										foreach ($result as $k) {
											if ($k->group_no == 11) {
												echo "
												<tr class='bg-info'><td colspan='3'>&nbsp;</td></tr>
												<tr class='bg-info'><td>Gross Profit c/o</td><td></td><td align='right'>$gross_profit</td></tr>
												<tr class='bg-warning'><td>Total</td><td></td><td align='right'>$total</td></tr>
												<tr class='bg-info'><td>Gross Loss c/o</td><td></td><td align='right'>$gross_loss</td></tr>";
											}
										?>
											<tr>
												<td><b><?php echo $k->group_name; ?></b></td>
												<td></td>
												<td align="right">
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

														echo $gtot1 = get_group_total1($gno, $from, $to);
														$mid_total = $gtot1 + $mid_total;
													} else {
														echo $gtot1 = get_group_total1($k->group_no, $from, $to);
														$mid_total = $gtot1 + $mid_total;
													}

													$expence_calculation = $opening_amt + $mid_total;
													if ($expence_calculation > $income_calculation) {
														$total = $expence_calculation;
														$gross_profit = 0.00;
														$gross_loss = $expence_calculation - $income_calculation;
													} else {
														$total = $income_calculation;
														$gross_loss = 0.00;
														$gross_profit = $income_calculation - $expence_calculation;
													}

													$income_sum = $last_income_total + $gross_profit;
													$expance_sum = $mid_total + $gross_loss;
													if ($expance_sum > $income_sum) {
														$last_total = $expance_sum;
														$nett_profit = $expance_sum - $income_sum;
														$nett_loss = 0.00;
													} else {
														$last_total = $income_sum;
														$nett_loss = $income_sum - $expance_sum;
														$nett_profit = 0.00;
													}
													?>
												</td>
											</tr>

											<?php
											if ($k->group_no != '') {
												$gno2 = get_group_nos($k->group_no);
												if ($gno2 == '') $gno2 = $k->group_no;
												$sub_result = get_subgroup_details($gno2);
												foreach ($sub_result as $sk) { ?>
													<tr>
														<td style="padding-left:50px; font-size:9px; color:gray;">
															<b>
																<a href="<?php echo base_url('index.php/accounts/search_individual_ledger_details/' . $sk->account_id . "/" . $from . '/' . $to); ?>" target="_blank">
																	<?php echo $sk->account_name; ?>
																</a>
															</b>
														</td>
														<td align="right" style="font-size:9px; color:gray;">
															<?php echo get_ledger_total1($sk->account_id, $from, $to); ?>
														</td>
														<td></td>
													</tr>
											<?php }
											}
										}
											?>

										<tr class='bg-info'>
											<td>Nett Profit</td>
											<td align='right'><?php echo sprintf("%0.2f", $nett_profit); ?></td>
											<td></td>
										</tr>
										<tr class='bg-info'>
											<td>Total</td>
											<td></td>
											<td align='right'><?php echo sprintf("%0.2f", $last_total); ?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<!-- RIGHT SIDE TABLE -->
							<div class="col-md-6 col-sm-6 col-xs-12">
								<table class="table table-bordered table-condensed table-striped">
									<thead>
										<tr>
											<th>Particulars</th>
											<th>Ledger Amount</th>
											<th>Group Total</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$result = get_group_details(1, 3);
										foreach ($result as $kk) {
											if ($kk->group_no == 12) {
												echo "
												<tr><td colspan='3'>&nbsp;</td></tr>
												<tr class='bg-info'><td>Closing Stock</td><td></td><td align='right'>$closing_amt</td></tr>
												<tr class='bg-info'><td>Gross Loss c/o</td><td></td><td align='right'>$gross_loss</td></tr>
												<tr class='bg-warning'><td>Total</td><td></td><td align='right'>$total</td></tr>
												<tr class='bg-info'><td>Gross Profit c/o</td><td></td><td align='right'>$gross_profit</td></tr>";
											}
										?>
											<tr>
												<td><b><?php echo $kk->group_name; ?></b></td>
												<td></td>
												<td align="right">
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
													} else
														echo get_group_total1($kk->group_no, $from, $to);
													?>
												</td>
											</tr>

											<?php
											if ($kk->group_no != '') {
												$gno2 = get_group_nos($kk->group_no);
												if ($gno2 == '') $gno2 = $kk->group_no;
												$sub_result = get_subgroup_details($gno2);
												foreach ($sub_result as $sk) { ?>
													<tr>
														<td style="padding-left:50px; font-size:9px; color:gray;">
															<b>
																<a href="<?php echo base_url('index.php/accounts/search_individual_ledger_details/' . $sk->account_id . "/" . $from . '/' . $to); ?>" target="_blank">
																	<?php echo $sk->account_name; ?>
																</a>
															</b>
														</td>
														<td align="right" style="font-size:9px; color:gray;">
															<?php echo get_ledger_total1($sk->account_id, $from, $to); ?>
														</td>
														<td></td>
													</tr>
											<?php }
											}
										}
											?>
										<tr class='bg-info'>
											<td>Nett Loss</td>
											<td></td>
											<td align='right'><?php echo sprintf("%0.2f", $nett_loss); ?></td>
										</tr>
										<tr class='bg-info'>
											<td>Total</td>
											<td></td>
											<td align='right'><?php echo sprintf("%0.2f", $last_total); ?></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div> <!-- /row -->
					</div> <!-- /x_content -->
				</div> <!-- /x_panel -->
			</div>
		</div>
	</div>
</div>
