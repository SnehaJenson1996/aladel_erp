<?php
foreach ($comapny_records as $row) {
	$company_name = $row->company_name;
	$company_address = $row->company_address;
	$company_city = $row->company_city;
	$company_country = $row->company_country;
	$company_email_id = $row->company_email_id;
	$company_telephone = $row->company_telephone;
	$company_website = $row->company_website;
}
?>

<html>
<head>
	<title>PPM Report</title>

	<style>

		/* PAGE SETUP */
		  @page {
    size: A4 landscape;
    margin: 1mm 12mm 0px 12mm; /* top right bottom left */
}

		body {
			font-family: "Franklin Gothic Book", Arial, sans-serif;
			font-size: 13px;
			 margin: 5px 5px 5px 5px;
			padding: 0;
			color: #333;
		}

		/* HEADER */
		/* .header {
			position: fixed;
			top: -25mm;
			left: 0;
			right: 0;
			height: 25mm;
		} */

	 .header-img {
    margin-top: -2mm;
}

		/* FOOTER */
		 .footer {
      text-align: center;
      font-size: 12px;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      width: 100%;
    }

    .footer img {
      max-width: 100%;
      height: auto;
      display: block;
      margin: 0 auto;
    }

		/* TABLE */
		table {
			width: 100%;
			border-collapse: collapse;
			font-size: 12px;
		}

		th, td {
			border: 1px solid #ccc;
			padding: 6px;
			vertical-align: top;
		}

		th {
			background: #f0f0f0;
		}

		.title {
			text-align: center;
			font-weight: bold;
			font-size: 16px;
			margin-bottom: 10px;
		}

	</style>
</head>

<body>

<!-- HEADER -->
<div style="width:60%; padding:5px 5px 5px 0;">
      <img src="<?= $headerPath ?>" class="header-img" style="max-height:120px;">
</div>



<!-- CONTENT -->
<main>

	<div class="title">PPM REPORT</div>

	<!-- DATE INFO -->
	<table>
		<tr>
			<th>Todays Date : <?php echo date('d-M-Y'); ?></th>
			<th>From Date : <?php echo date('d-M-Y', strtotime($from)); ?></th>
			<th>To Date : <?php echo date('d-M-Y', strtotime($to)); ?></th>
		</tr>
	</table>

	<br>

	<!-- DATA TABLE -->
	<?php
	$h = function ($x) { return htmlspecialchars((string)$x); };
	$d = function ($x) { return (!empty($x) && $x !== '0000-00-00') ? date('d-M-Y', strtotime($x)) : '-'; };
	$chosen = array();
	foreach ($customers as $c) if ($c->customer_id == $customer_id) $chosen[] = 'Customer: ' . $c->customer_name;
	foreach ($surveyors as $s) if ($s->employee_id == $surveyor_id) $chosen[] = 'Surveyor: ' . $s->employee_name;
	if ($chosen) echo '<p><b>' . $h(implode('  |  ', $chosen)) . '</b></p>';
	$total = 0;
	?>
	<table style="font-size:10px;">
		<thead>
			<tr>
				<th>Sr</th><th>PPM Code</th><th>Visit</th><th>Customer</th><th>Project</th><th>Location</th>
				<th>Scheduled</th><th>Completed</th><th>Surveyor</th><th>Status</th><th>Amount</th>
				<th>Report No.</th><th>Invoice No.</th><th>Remarks</th>
			</tr>
		</thead>
		<tbody>
		<?php $i = 1; foreach ($records as $r) { $total += (float)$r->ppm_amt; ?>
			<tr>
				<td><?= $i++ ?></td><td><?= $h($r->ppm_code) ?></td><td><?= $h($r->ppm_num) ?></td>
				<td><?= $h($r->customer_name) ?></td><td><?= $h($r->project_name) ?></td><td><?= $h($r->project_location) ?></td>
				<td><?= $d($r->ppm_sch_date) ?></td><td><?= $d($r->done_date) ?></td><td><?= $h($r->surveyor ?: '-') ?></td>
				<td><?= $h($r->ppm_status) ?></td><td style="text-align:right;"><?= number_format((float)$r->ppm_amt, 2) ?></td>
				<td><?= $h($r->report_nos ?: '-') ?></td><td><?= $h($r->invoice_no ?: '-') ?></td><td><?= $h($r->ppm_remarks) ?></td>
			</tr>
		<?php } if (!$records) echo '<tr><td colspan="14" style="text-align:center;">No PPM visits for these filters.</td></tr>'; ?>
			<tr>
				<td colspan="10" style="text-align:right;"><b>Total</b></td>
				<td style="text-align:right;"><b><?= number_format($total, 2) ?></b></td><td colspan="3"></td>
			</tr>
		</tbody>
	</table>

</main>
 <div class="footer">
    <img src="<?= $footerPath ?>" alt="Footer Logo">
    
  </div>

<script>
window.onload = function () {
	setTimeout(function () {
		window.print();
	}, 800);
};
</script>

</body>
</html>