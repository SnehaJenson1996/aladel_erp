<style>
  /* status dropdowns were too narrow to show their text */
  #dataTable1 select, #dataTable2 select { min-width:135px; height:38px; padding:4px 8px; }
  #dataTable2 { min-width:1400px; }
</style>
<div class="x_panel">
  <div class="x_content">

	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>AMC/update_ppm_data" autocomplete="off" enctype="multipart/form-data">
	<?php  foreach($records as $row) :?>
			<div class="form-group row">
	  		<label class="col-xs-12 col-sm-2 col-md-3 col-lg-2 col-form-label">Select Project<span style="color: red;"> * </span></label>
	  		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4" role='group'>
				
<input type="hidden" name="quote_id" value="<?php echo $row->quote_id; ?>">

<input type="text" class="form-control"
       value="<?php echo $row->project_name.' | '.$row->customer_name; ?>"
       readonly>			<input type="hidden" name="ppm_id" value="<?php echo $row->ppm_id; ?>"/>
    	    </div>

            <label class="col-xs-12 col-sm-3 col-md-3 col-lg-1 col-form-label"> Form ID</label>
		    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
				    <input type="text" class="form-control form-control-sm " id="ppm_code" name="ppm_code" value="<?php echo $row->ppm_code;?>" tabindex='3' readonly>
			</div>
            <label class="col-xs-12 col-sm-3 col-md-3 col-lg-1 col-form-label"> Date <span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
						                  
		    			<input type="text" class="form-control form-control-sm " id="ppm_date" name="ppm_date" value="<?php echo $row->ppm_date;?>" required tabindex='3' readonly>
				
    	    </div>
		</div>

		<input type="hidden" name="source" value="<?php echo $source; ?>">
		
		<div class="form-group row">
		
			<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Number of PPM</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-6 col-lg-3">
			      <input type="text" name="no_of_sch" id="no_of_sch" class="form-control" value="<?php echo $row->no_of_sch; ?>" readonly/> 
		     </div>	
			
		
			<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Remarks</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-6 col-lg-4">
			      <textarea name="remarks" id="remarks" class="form-control"><?php echo $row->remarks; ?></textarea>
		     </div>	
			 
        </div>
		<div class="form-group row">
			<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Location Link</label>
			<div class="col-xs-12 col-sm-11 col-md-10 col-lg-9">
				<input type="url" name="location_link" class="form-control" maxlength="1000" pattern="https?://.+"
				       placeholder="Paste the Google Maps link" title="A link starting with http:// or https://"
				       value="<?php echo htmlspecialchars((string)$row->location_link); ?>">
			</div>
		</div>
		<div class="form-group row">	
		<h6>PPM Schedule Summary</h6>	
		<div style="overflow:auto; width:100%;">	          	
        <table class="table table-striped" id="dataTable1" width="150%">
			<thead>
				<tr>
					
					<th width="20%">PPM </th>
					<th width="10%">Schedule Date</th>
					<th width="10%">Finished Date</th>
					<th width="10%">Total Amount</th>
					<th width="15%">Technician</th>
					<th width="20%">Remarks</th>
					<th width="20%">Status</th>
					<th width="10%">Report</th>
					
				</tr>
			</thead>
			<tbody id="ppmTableBody">
			<?php if (!empty($summary_records)){
					$i=5001;
				foreach ($summary_records as $r){?> 
				
			<tr id="row0">
				
				<td><input type="text" class="form-control" id="ppm_num0" name="ppm_num[]" value="<?php echo $r->ppm_num; ?>"></td>
				<td><input type="date" class="form-control" id="ppm_sch_date0" name="ppm_sch_date[]" value="<?php echo $r->ppm_sch_date; ?>"></td>
				<td><input type="date" class="form-control" id="ppm_finish_date0" name="ppm_finish_date[]" value="<?php echo $r->ppm_finish_date; ?>"></td>
				<td><input type="text" class="form-control" id="ppm_amt0" name="ppm_amt[]" value="<?php echo $r->ppm_amt; ?>"></td>
				<td>
					<select class="form-control ppm-tech" name="ppm_technician_id[]">
						<option value="">-- Select Technician --</option>
						<?php foreach($employees as $e){ ?>
						<option value="<?php echo $e->employee_id; ?>" <?php echo (isset($r->technician_id) && $r->technician_id==$e->employee_id)?'selected':''; ?>><?php echo htmlspecialchars($e->employee_name); ?></option>
						<?php } ?>
					</select>
				</td>
				<td><input type="text" class="form-control" id="ppm_remarks0" name="ppm_remarks[]" value="<?php echo $r->ppm_remarks; ?>"></td>
				<td>
					<select class="form-control" id="ppm_status0" name="ppm_status[]">
						<option <?php if($r->ppm_status=="Scheduled") echo 'selected'; ?> value="Scheduled">Scheduled</option>
						<option <?php if($r->ppm_status=="In Progress") echo 'selected'; ?> value="In Progress">In Progress</option>
						<option <?php if($r->ppm_status=="Finished") echo 'selected'; ?> value="Finished">Finished</option>

					</select>
				</td>
				<td style="white-space:nowrap;">
					<?php $list = $visit_reports[$r->ppm_num] ?? array(); ?>
					<?php foreach ($list as $rp) {
						$url = base_url('index.php/Ppm_portal/visit/' . $r->ppm_master_id . '/' . rawurlencode($r->ppm_num) . '?report=' . (int)$rp->id . '&print=1');
						$tip = htmlspecialchars($rp->report_no . ' - ' . $rp->equipment_name); ?>
						<a class="btn btn-default btn-xs ppm-print" href="<?php echo $url; ?>" title="<?php echo $tip; ?>"><i class="fa fa-print"></i> <?php echo htmlspecialchars($rp->report_no); ?></a><br>
					<?php } if (!$list) echo '<small class="text-muted">Not submitted</small>'; ?>
				</td>
				<td><a  onclick="deleteRow(this)"><span class="fa fa-trash"></span></a></td>
				</tr>
				<?php } $i++;}?>
			</tbody>
    	</table>
		</div>
    	
		     	
		</div>
		
		<div class="form-group row">	
		<h6>PPM Schedule Details</h6>	    
		<div style="overflow:auto;width:100%;">	     	
        <table id="dataTable2" style="margin-top:3%; width:150%" >
			<thead>
				<tr>
					<th width="5%">Sr.No</th>
					<th width="10%">PPM</th>
					<th width="10%">Building</th>
					<th width="10%">Flat</th>
					<th width="10%">Visit Date</th>
					<th width="5%">No:of Equipments</th>
					<th width="8%">Rate</th>
					<th width="8%">Total</th>
					<th width="10%">Technician</th>
					<th width="15%">Remarks</th>
					<th width="10%">Status</th>
					<th width="5%"><a onclick="addRow2()"><span class="fa fa-plus"></span></a></th>
				</tr>
			</thead>
			<tbody>
			<?php if (!empty($detail_records)){
				$i=5001;
				foreach ($detail_records as $d){?> 
			<tr id="row0">
				<td><input type="text" class="form-control" id="sr_no0" name="sr_no[]" value="<?php echo $d->sr_no; ?>"></td>
				<td><input type="text" class="form-control" id="ppmnum0" name="ppmnum[]" value="<?php echo $d->ppmnum; ?>"></td>
				<td><input type="text" class="form-control" id="ppm_building0" name="ppm_building[]" value="<?php echo $d->ppm_building; ?>"></td>
				<td><input type="text" class="form-control" id="ppm_flat0" name="ppm_flat[]" value="<?php echo $d->ppm_flat; ?>"></td>
				<td><input type="date" class="form-control" id="ppm_visit_date0" name="ppm_visit_date[]" value="<?php echo $d->ppm_visit_date; ?>"></td>
				
				<td><input type="text" class="form-control" id="ppm_acnum0" name="ppm_acnum[]" value="<?php echo $d->ppm_acnum; ?>" onkeyup="calculate_cost(0);"></td>
				<td><input type="text" class="form-control" id="ppm_rate0" name="ppm_rate[]" value="<?php echo $d->ppm_rate; ?>" onkeyup="calculate_cost(0);"></td>
				<td><input type="text" class="form-control" id="ppm_cost0" name="ppm_cost[]" value="<?php echo $d->ppm_cost; ?>"></td>

				<td>
					<?php $legacy = ($d->ppm_tech !== '' && $d->ppm_tech !== null); $found = false; ?>
					<select class="form-control ppm-tech" id="ppm_tech0" name="ppm_tech[]">
						<option value="">-- Select Technician --</option>
						<?php foreach($employees as $e){ $isSel = ($d->ppm_tech == $e->employee_id); if($isSel) $found = true; ?>
						<option value="<?php echo $e->employee_id; ?>" <?php echo $isSel?'selected':''; ?>><?php echo htmlspecialchars($e->employee_name); ?></option>
						<?php } ?>
						<?php if($legacy && !$found){ /* old typed name: keep it so nothing is lost */ ?>
						<option value="<?php echo htmlspecialchars($d->ppm_tech); ?>" selected><?php echo htmlspecialchars($d->ppm_tech); ?> (old entry)</option>
						<?php } ?>
					</select>
				</td>
				<td><input type="text" class="form-control" id="ppm_notes0" name="ppm_notes[]" value="<?php echo $d->ppm_notes; ?>"></td>
				
				<td>
					<select class="form-control" id="ppmstatus0" name="ppmstatus[]">
						<option <?php if($d->ppmstatus=="Scheduled") echo 'selected'; ?> value="Scheduled">Scheduled</option>
						<option <?php if($d->ppmstatus=="Pending") echo 'selected'; ?> value="Pending">Pending</option>
						<option <?php if($d->ppmstatus=="Finished") echo 'selected'; ?> value="Finished">Finished</option>
					</select>
				</td>
				<td><a href="" onclick="deleteRow(this)"><span class="fa fa-trash"></span></a></td>
				</tr>
				<?php } $i++;}?>
			</tbody>
    	</table>
				</div>
		     	
		</div>
		  
		<div class="form-group row">
			<label class="col-sm-2"></label>
			<div class="col-sm-10">
			<button type="submit"  tabindex="6"  id="add" class="btn btn-primary m-b-0">Update</button>
			</div>
		</div>
		<?php endforeach; ?>
	    </form>

        </div>
    </div>
</div>
</div>
</div>
</div>
</div>

<script>
var techOptions = <?php
  $o = '<option value="">-- Select Technician --</option>';
  foreach ($employees as $e) { $o .= '<option value="'.$e->employee_id.'">'.htmlspecialchars($e->employee_name).'</option>'; }
  echo json_encode($o); ?>;




function remove_row(append_id)
   {    	 
        $('#addr'+append_id).attr("id","addr"+append_id+"x");
        $('#addr'+append_id+"x").remove();
        calculate_grand_total();
   }
function get_quotation_info()
{
	var qid = document.getElementById("qid").value;	
   	if(qid!='')
   	{
	   	$.ajax({
	   	async:"false",
		type: "POST",
		url:"<?php echo base_url()?>index.php/Ajax/ajax_get_amc_quotation_info",
		data: {qid:qid} ,
		success: function(msg){
			
			document.getElementById('item_list_id').innerHTML=msg;
			get_inv_code();
			
				$.ajax({
			   	async:"false",
				type: "POST",
				url:"<?php echo base_url()?>index.php/Ajax/ajax_get_cust_accountId_from_quote",
				data: {qid:qid} ,
				success: function(accid){
					// document.getElementById('inv_debtor0').value=accid;
					
					var grand_total= document.getElementById("grand_total").value;
					var sub_total= document.getElementById("sub_total").value;
					var discount_amt= document.getElementById("discount_amt").value;
					var vat_amt= document.getElementById("vat_amt").value;
					var crate = document.getElementById('crate').value;
					var x= (grand_total*crate).toFixed(2);	
					// document.getElementById("inv_dr_amount0").value=x; 
					// document.getElementById("inv_cr_amount0").value=(sub_total*crate).toFixed(2); 
					// document.getElementById("inv_cr_amount2").value=(discount_amt*crate).toFixed(2); 
					// document.getElementById("inv_cr_amount1").value=(vat_amt*crate).toFixed(2); 
				     }
				});
		     }
		});
	}
}





</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  var rowNum = 1; // Initialize row number counter

function addRow1() {
  var table = document.getElementById("dataTable1").getElementsByTagName('tbody')[0];
  var newRow = table.insertRow(table.rows.length);
  newRow.id = 'row' + rowNum; // Assign unique ID to the new row
  var cell1 = newRow.insertCell(0);
  var cell2 = newRow.insertCell(1);
  var cell3 = newRow.insertCell(2);
  var cell4 = newRow.insertCell(3);
  var cell5 = newRow.insertCell(4);
  var cell6 = newRow.insertCell(5);
  var cell7 = newRow.insertCell(6);
  var cell8 = newRow.insertCell(7);


  cell1.innerHTML = '<input type="text" class="form-control" id="srno' + rowNum + '" name="srno[]">';
  cell2.innerHTML = '<input type="text" class="form-control" id="ppm_num' + rowNum + '" name="ppm_num[]">';
  cell3.innerHTML = '<input type="date" class="form-control" id="ppm_sch_date' + rowNum + '" name="ppm_sch_date[]">';
  cell4.innerHTML = '<input type="date" class="form-control" id="ppm_finish_date' + rowNum + '" name="ppm_finish_date[]">';
  cell5.innerHTML = '<input type="text" class="form-control" id="ppm_amt' + rowNum + '" name="ppm_amt[]">';
  cell6.innerHTML = '<input type="text" class="form-control" id="ppm_remarks' + rowNum + '" name="ppm_remarks[]">';
  var optionsHTML = '<select class="form-control" id="ppm_status' + rowNum + '" name="ppm_status[]">' +
                  '<option value="Scheduled">Scheduled</option>' +
                  '<option value="In Progress">In Progress</option>' +
                  '<option value="Finished">Finished</option>' +
                  '</select>';

	cell7.innerHTML = optionsHTML;				
	cell8.innerHTML = '<a href="" onclick="deleteRow(this)"><span class="fa fa-trash"></span></a>';
  	rowNum++; // Increment row number counter for the next row
}

function addRow2() {
  var table = document.getElementById("dataTable2").getElementsByTagName('tbody')[0];
  var newRow = table.insertRow(table.rows.length);
  newRow.id = 'row' + rowNum; // Assign unique ID to the new row
  var cell1 = newRow.insertCell(0);
  var cell2 = newRow.insertCell(1);
  var cell3 = newRow.insertCell(2);
  var cell4 = newRow.insertCell(3);
  var cell5 = newRow.insertCell(4);
  var cell6 = newRow.insertCell(5);
  var cell7 = newRow.insertCell(6);
  var cell8 = newRow.insertCell(7);
  var cell9 = newRow.insertCell(8);
  var cell10 = newRow.insertCell(9);
  var cell11 = newRow.insertCell(10);	
  var cell12 = newRow.insertCell(11);		

  cell1.innerHTML = '<input type="text" class="form-control" id="sr_no' + rowNum + '" name="sr_no[]">';
  cell2.innerHTML = '<input type="text" class="form-control" id="ppmnum' + rowNum + '" name="ppmnum[]">';
  cell3.innerHTML = '<input type="text" class="form-control" id="ppm_building' + rowNum + '" name="ppm_building[]">';
  cell4.innerHTML = '<input type="text" class="form-control" id="ppm_flat' + rowNum + '" name="ppm_flat[]">';
  cell5.innerHTML = '<input type="date" class="form-control" id="ppm_visit_date' + rowNum + '" name="ppm_visit_date[]">';
  cell6.innerHTML = '<input type="text" class="form-control" id="ppm_acnum' + rowNum + '" name="ppm_acnum[]" onkeyup="calculate_cost(' + rowNum + ');">';
  cell7.innerHTML = '<input type="text" class="form-control" id="ppm_rate' + rowNum + '" name="ppm_rate[]" onkeyup="calculate_cost(' + rowNum + ');" value="50">';
  cell8.innerHTML = '<input type="text" class="form-control" id="ppm_cost' + rowNum + '" name="ppm_cost[]">';
  cell9.innerHTML = '<select class="form-control ppm-tech" id="ppm_tech' + rowNum + '" name="ppm_tech[]">' + techOptions + '</select>';
  cell10.innerHTML = '<input type="text" class="form-control" id="ppm_notes' + rowNum + '" name="ppm_notes[]">';
  var optionsHTML = '<select class="form-control" id="ppmstatus' + rowNum + '" name="ppmstatus[]">' +
					'<option value="Scheduled">Scheduled</option>' +
					'<option value="Pending">Pending</option>' +
					'<option value="Finished">Finished</option>' +
					'</select>';

	cell11.innerHTML = optionsHTML;				
	cell12.innerHTML = '<a href="" onclick="deleteRow(this)"><span class="fa fa-trash"></span></a>';
  	rowNum++;
	initTechSelect();
}
function deleteRow(btn) {
  var row = btn.parentNode.parentNode;
  row.parentNode.removeChild(row);
}
function get_project_div() 
 {
   	var p_id = document.getElementById("project_name").value;
	if(p_id=='new')
	{		
		document.getElementById("project_div").style.display = "block";
		document.getElementById("newproject_name").required = true;
	}
	else
	{
		document.getElementById("newproject_name").required = false;
		document.getElementById("project_div").style.display = "none";
        }
	
 }   
 function createPPMTable() {
    var ppmCount = parseInt(document.getElementById('no_of_sch').value);

    var tableBody = document.getElementById('ppmTableBody');
    tableBody.innerHTML = ''; // Clear existing table rows

    for (var i = 0; i < ppmCount; i++) {
        var ppmNumber = "PPM" + (i + 1).toString().padStart(2, '0');

        var row = document.createElement('tr');
        row.id = 'row' + i;

        row.innerHTML = `
           
            <td><input type="text" class="form-control" id="ppm_num${i}" name="ppm_num[${i}]" value="${ppmNumber}" readonly></td>
            <td><input type="date" class="form-control" id="ppm_sch_date${i}" name="ppm_sch_date[${i}]"></td>
            <td><input type="date" class="form-control" id="ppm_finish_date${i}" name="ppm_finish_date[${i}]"></td>
            <td><input type="text" class="form-control" id="ppm_amt${i}" name="ppm_amt[${i}]"></td>
            <td><select class="form-control ppm-tech" id="ppm_technician${i}" name="ppm_technician_id[${i}]">${techOptions}</select></td>
            <td><input type="text" class="form-control" id="ppm_remarks${i}" name="ppm_remarks[${i}]"></td>
            <td>
                <select class="form-control" id="ppm_status${i}" name="ppm_status[${i}]">
                    <option value="Scheduled">Scheduled</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Finished">Finished</option>
                </select>
          </td>
        `;

        tableBody.appendChild(row);
    }
    initTechSelect();
}

// Searchable technician dropdowns (also used for rows added later)
function initTechSelect() {
    $('select.ppm-tech').not('.select2-hidden-accessible').select2({
        placeholder: "Select Technician",
        allowClear: true,
        width: '100%'
    });
}
$(document).ready(initTechSelect);

function deleteRow(link) {
    var row = link.closest('tr');
    row.remove();
}
function calculate_cost(rowNum) {
    
    var acnumInput = document.getElementById('ppm_acnum' + rowNum);
	var rateValue = parseFloat(document.getElementById('ppm_rate' + rowNum).value);
    var acnumValue = parseFloat(acnumInput.value); 
    var costValue = acnumValue * rateValue;
    var costInput = document.getElementById('ppm_cost' + rowNum);
    costInput.value = costValue.toFixed(2); 
}

  </script>

<script>
// Print a visit report without leaving this page: it loads off screen and prints itself
// (bound on load because the page's final jQuery copy arrives after this view)
window.addEventListener('load', function () {
  $(document).on('click', '.ppm-print', function (e) {
    e.preventDefault();
    var btn = $(this).addClass('disabled');
    $('#ppm_print_frame').remove();
    $('<iframe id="ppm_print_frame" title="Print report" style="position:fixed; left:-10000px; top:0; width:1100px; height:900px; border:0;"></iframe>')
      .on('load', function () { setTimeout(function () { btn.removeClass('disabled'); }, 1500); })
      .attr('src', btn.attr('href'))
      .appendTo('body');
  });
});
</script>
