
<div class="card-body">
<div class="dt-responsive table-responsive">
	<h6><u>PPM Reminders</u></h6>
			<table id="datatable" class="table table-striped" data-toggle="data-table">
                    <thead>
                        <tr>
							<th>Sr.no</th>
                            <th>Project</th>
							<th>PP No</th>
							<th>PPM Schedule Date</th>
							<th>Status</th>
							
						</tr>
					</thead>

					<tbody>
					<?php $i=1; foreach($ppmrecords as $row) :?>
						<tr>
							<td><?php echo $i;$i++;?></td>
							<td><?php echo $row->project_name;?></td>
                            <td><?php echo $row->ppm_num; ?></td>							
                            <td><?php echo date('d-M-Y',strtotime($row->ppm_sch_date));?></td>
							<td><?php echo $row->ppm_status;?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>

				</table>
        </div>
		<div class="dt-responsive table-responsive">
		<h6><u>AMC Renewal Reminders</u></h6>
			<table id="datatable" class="table table-striped" data-toggle="data-table">
                    <thead>
                        <tr>
							<th>Sr.no</th>
                            <th>AMC Code</th>
							<th>Customer</th>
							<th>Project</th>
							<th>AMC Start Date</th>
							<th>AMC End Date</th>
							<th>Amount</th>
							<th>Action</th>
						</tr>
					</thead>

					<tbody>
					<?php $i=1; foreach($records as $row) :?>
						<tr>
							<td><?php echo $i;$i++;?></td>
							<td><?php echo $row->invoice_code;?></td>
							
                            <td><?php echo $row->customer_id."-".$row->customer_name;?></td>
							<td><?php echo $row->project_name;?></td>
                            <td><?php echo date('d-M-Y',strtotime($row->amc_start_date));?></td>
							<td style="color:red"><?php echo date('d-M-Y',strtotime($row->amc_end_date));?></td>
							<td><?php echo $row->grand_total;?></td>
							
							<td><a href="mailto:"<?php $row->customer_email; ?>>Send email</a>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>

				</table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
        
