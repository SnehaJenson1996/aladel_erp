<style>
	  .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: black !important;
        background-color: white !important;
        border: 1px solid #ccc !important;
        padding: 2px 5px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        min-height: auto !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 3px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 100px !important;
        padding: 3px 0 !important;
    }

    .action-dropdown .dropdown-menu li a {
        color: black !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        display: block;
        white-space: nowrap;
    }

    .action-dropdown .dropdown-menu li a i {
        color: black !important;
        width: 16px !important;
        margin-right: 3px !important;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }

	#datatable {
		width: 100% !important;
		table-layout: fixed;
	}

	#datatable th,
	#datatable td {
		padding: 5px 6px !important;
		vertical-align: middle !important;
		font-size: 13px;
	}

	#datatable th:nth-child(1),
	#datatable td:nth-child(1) {
		width: 6%;
	}

	#datatable th:nth-child(2),
	#datatable td:nth-child(2) {
		width: 11%;
	}

	#datatable th:nth-child(3),
	#datatable td:nth-child(3) {
		width: 18%;
	}

	#datatable th:nth-child(4),
	#datatable td:nth-child(4) {
		width: 12%;
	}

	#datatable th:nth-child(5),
	#datatable td:nth-child(5) {
		width: 15%;
	}

	#datatable th:nth-child(6),
	#datatable td:nth-child(6) {
		width: 12%;
	}

	#datatable th:nth-child(7),
	#datatable td:nth-child(7) {
		width: 10%;
	}

	#datatable th:nth-child(8),
	#datatable td:nth-child(8) {
		width: 16%;
		white-space: nowrap;
	}

</style>
<div class="x_panel">
	<div class="x_content">

	<!-- <div class="ddt-responsive table-responsive"> -->
		<table id="datatable" class="table table-striped table-bordered" data-toggle="data-table">
			<thead>
				<tr>
					<th>Sr No</th>
					<th>Leave Code</th>
					<th>Employee Name</th>
					<th>Leave Type</th>
					<th>Leave From / To</th>
					<th>Applied On</th>
					<th>Leave Status</th>
					<!-- <th>Approved Admin/MD</th>
					<th>Approved Hr</th> -->
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php $i = 1; ?>
				<?php foreach ($records as $row) { ?>
					<tr>
						<td><?php echo $i++; ?></td>
						<td><?php echo $row->leave_code; ?></td>
						<td><?php echo $row->employee_name; ?></td>
						<td><?php echo $row->leave_type; ?></td>
						<td><?php 
							// Check if start_date and end_date are not null before applying strtotime()
							$start_date = isset($row->start_date) ? strtotime($row->start_date) : false;
							$end_date = isset($row->end_date) ? strtotime($row->end_date) : false;

							// If the dates are valid, format them; otherwise, display empty or a default message
							echo ($start_date !== false ? date('d-M-Y', $start_date) : '') . ' <br> ' . ($end_date !== false ? date('d-M-Y', $end_date) : '');
						?>
						</td>
						<td><?php echo date('d-M-Y', strtotime($row->application_date)); ?></td>
						<td>
							<?php
							$latest_status = 'Pending'; // Default value
							foreach ($record1 as $app) {
								if ($row->leave_id == $app->approval_leave_id) {
									if ($app->leave_status == 0) {
										$latest_status = 'Pending';
									} else if ($app->leave_status == 1) {
										$latest_status = 'Approved';
									} else if ($app->leave_status == 2) {
										$latest_status = 'Rejected';
									}
								}
							}
							// $status_color = ($latest_status == 'Pending') ? 'yellow' : (($latest_status == 'Approved') ? 'green' : 'red');
							// echo '<span style="color:' . $status_color . ';">' . $latest_status . '</span>';

							$status_color = ($latest_status == 'Pending') ? 'bg-warning' : (($latest_status == 'Approved') ? 'bg-success' : 'bg-danger');
							echo '<span class="badge ' . $status_color . '" style="color:#fff;">' . $latest_status . '</span>';
							?>
						</td>
						<!-- <?php
						$admin_md_name = '';
						$hr_name = '';

						foreach ($record2 as $a) {
							if ($row->admin_md == $a->user_id) {
								$admin_md_name = $a->user_name;
							}
							if ($row->hr == $a->user_id) {
								$hr_name = $a->user_name;
							}
						}
						?>
						<td><?php echo $admin_md_name; ?></td>
						<td><?php echo $hr_name; ?></td> -->

						   <td class="action-column">
								<div class="dropdown action-dropdown">
									<button class="btn btn-default btn-xs dropdown-toggle" type="button"
											data-toggle="dropdown">
										Actions <span class="caret"></span>
									</button>

									<ul class="dropdown-menu dropdown-menu-right">

											<li>
												<a href="<?php echo base_url() . 'index.php/Hr/edit_leave_application/' . $row->leave_id; ?>" title="Edit">
													<i class="fa fa-pencil"></i> Edit
												</a>
											</li>

											<li>
												<a href="<?php echo base_url() . 'index.php/Hr/delete_leave_application/' . $row->leave_id; ?>" 
												title="Delete" 
												onclick="return confirmcancel(<?php echo $row->leave_id; ?>);">
													<i class="fa fa-trash"></i> Delete
												</a>
											</li>

											<li>
												<a href="<?php echo base_url() . 'index.php/Hr/print_leave_application/' . $row->leave_id; ?>" title="Print" target="_blank">
													<i class="fa fa-print"></i> Print
												</a>
											</li>

									</ul>
								</div>
							</td>

							<?php /*
						<td>
							<a href="<?php echo base_url() . 'index.php/Hr/edit_leave_application/' . $row->leave_id; ?>" title="Edit">Edit</a> &nbsp;&nbsp;
								<a href="<?php echo base_url() . 'index.php/Hr/delete_leave_application/' . $row->leave_id; ?>" 
								title="Delete" 
								onclick="return confirmcancel(<?php echo $row->leave_id; ?>);">
								<i class="fa fa-trash text-danger"></i>
								</a>		&nbsp;&nbsp;					<a href="<?php echo base_url() . 'index.php/Hr/print_leave_application/' . $row->leave_id; ?>" title="Print" target="_blank"><i class="fa fa-print" style="font-size:18px"></i></a>
						</td> */ ?>

					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>
</div>
</div>



<!-- Static Table End -->

<script>
	function confirmcancel(tid) {
		var r = confirm("Are you sure you want to Delete Record?");
		if (r == true) {
			$.ajax({
				url: "<?php echo base_url() ?>index.php/Ajax/delete_record",
				type: "POST",
				data: {
					table_name: 'employee_leave',
					where_key: 'leave_id',
					where_val: tid
				},
				success: function(msg) {
					if (msg == 1) {
						window.location.href = "<?php echo $_SERVER['PHP_SELF'] ?>";
					} else {
						alert("Can't Delete record. Data already exist!!!");
					}
				},
			});
			return true;
		} else
			return false;
	}
</script>