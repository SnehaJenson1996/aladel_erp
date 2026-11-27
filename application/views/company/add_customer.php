<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger"><?= html_escape(strip_tags($this->session->flashdata('error'))) ?></div>
<?php endif; ?>
<style>
label,h4 {
  color: black;
   font-weight: bold;
}
</style>
<div class="clearfix"></div>
<div class="row">
	<div class="col-md-12 col-sm-12 ">
		<div class="x_panel">
			<div class="x_content">
			<br />
			
				<form id="customerForm" action="<?php echo base_url().'index.php/'; ?>Company/save_customer" method="post" autocomplete='off' enctype="multipart/form-data">
			
				<!-- Row 1: Customer Code + Branch -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Customer Code <span class="text-danger">*</span></label>
							<?= form_error('customer_code', '<small class="text-danger">', '</small>') ?>
							<input type="text" name="customer_code" value="<?= $customer_code ?>" class="form-control" readonly>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Branch <span class="text-danger">*</span></label>
							<?= form_error('branch', '<small class="text-danger">', '</small>') ?>
							<select name="branch" class="form-control">
							<option value="">Select</option>
							<?php foreach($branch_list as $branch): ?>
							<option value="<?= $branch->branch_id ?>"
							<?= (isset($customer) && $customer->branch_id==$branch->branch_id)?'selected':''; ?>>
							<?= $branch->branch_name ?>
							</option>
							<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<!-- Row 2: Customer Name + Email -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Customer Name <span class="text-danger">*</span></label>
							<?= form_error('customer_name', '<small class="text-danger">', '</small>') ?>
							<input type="text" name="customer_name"	class="form-control" value="<?= isset($customer) ? $customer->customer_name : set_value('customer_name') ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Email </label>
							<input type="email" name="customer_email" class="form-control" value="<?= isset($customer) ? $customer->customer_email : set_value('customer_email') ?>">
						</div>
					</div>
				</div>

				<!-- Row 3: Contact Number + Address -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Contact Number</label>
							<?= form_error('customer_number', '<small class="text-danger">', '</small>') ?>
							<input type="text" name="customer_number" class="form-control" value="<?= isset($customer) ? $customer->contact_number : set_value('customer_number') ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>TRN No</label>
							<?= form_error('trn_no', '<small class="text-danger">', '</small>') ?>
							<input type="text" name="trn_no" class="form-control" value="<?= isset($customer) ? $customer->customer_TR_no : set_value('trn_no') ?>">
						</div>
					</div>
				</div>
					

				<!-- Row 4: Trade License No + Issue Date -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Trade License No</label>
							<?= form_error('trade_license_no', '<small class="text-danger">', '</small>') ?>
							<input type="text" name="trade_license_no" class="form-control" value="<?= isset($customer) ? $customer->customer_TL_no : set_value('trade_license_no') ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>License Issue Date</label>
							<?= form_error('license_issue_date', '<small class="text-danger">', '</small>') ?>
							<input type="date" name="license_issue_date" class="form-control" value="<?= isset($customer) ? $customer->licence_issue_date : set_value('license_issue_date') ?>">
						</div>
					</div>
				</div>

				<!-- Row 5: Expiry Date + Upload -->
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>License Expiry Date</label>
							<?= form_error('license_expiry_date', '<small class="text-danger">', '</small>') ?>
							<input type="date" name="license_expiry_date" class="form-control" value="<?= isset($customer) ? $customer->licence_exp_date : set_value('license_expiry_date') ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Upload License</label>
							<?= form_error('trade_license_file', '<small class="text-danger">', '</small>') ?>
							<input type="file" name="trade_license_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            <?php if (isset($customer) && !empty($customer->licence_file)): ?>
                                <small>Current File: <a href="<?= base_url('public/customer/' . $customer->licence_file) ?>" target="_blank"><?= $customer->licence_file ?></a></small>
                            <?php endif; ?>							
						</div>
					</div>
					<input type="hidden" name="existing_file_type" value="<?= isset($customer) ? $customer->file_type : '' ?>">
					<input type="hidden" name="existing_licence_file" value="<?= isset($customer) ? $customer->licence_file : '' ?>">					
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Location</label>
								<?= form_error('location_id', '<small class="text-danger">', '</small>') ?>
								<?php
								$selected_location = set_value('location_id',isset($customer) ? $customer->location_id : '');
								?>
								<select name="location_id" class="form-control">
									<option value="">Select</option>
									<?php foreach ($location_list as $location): ?>
										<option value="<?= $location->location_id ?>"<?= ($selected_location == $location->location_id) ? 'selected' : ''; ?>><?= $location->location_name ?></option>
									<?php endforeach; ?>
								</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Address</label>
							<?= form_error('customer_address', '<small class="text-danger">', '</small>') ?>
							<textarea name="customer_address" class="form-control"><?= isset($customer) ? $customer->customer_address : set_value('customer_address') ?></textarea>
						</div>
					</div>
					
				
				</div>
				<!-- Row 7: Contact Person Table -->
				<div class="form-group">
					<label class="col-form-label">Contacts Person</label>
					<div class="col-md-12">
						<table class="table">
							<?php if(isset($contacts) && count($contacts)>0){ ?>
							<?php foreach($contacts as $i=>$contact){ ?>
							<tr id="addr<?= $i ?>">
								<td>
									<input type="text" name="contact_name[]" class="form-control" value="<?= $contact->contact_name ?>">
								</td>
								<td>
									<input type="text" name="contact_phone[]" class="form-control" value="<?= $contact->contact_phone ?>">
								</td>
								<td>
									<input type="email" name="contact_email[]" class="form-control" value="<?= $contact->contact_email ?>">
								</td>
								<td>
									<?php if($i==0){ ?>
									<a href="javascript:add_row()" class="btn btn-primary btn-sm"><span class="glyphicon glyphicon-plus"></span></a>
									<?php }else{ ?>
									<a onclick="delete_row(<?= $i ?>)"class="btn btn-danger btn-sm"><span class="glyphicon glyphicon-trash"></span></a>
									<?php } ?>
								</td>
							</tr>
							<?php } ?>
							<input type="hidden" id="num_rows" value="<?= count($contacts)-1 ?>">
							<?php }
							else{ ?>

							<tr id="addr0">
								<td><input type="text" name="contact_name[]" placeholder="Enter Name" class="form-control"></td>
								<td><input type="text" name="contact_phone[]" placeholder="Enter Phone" class="form-control"></td>
								<td><input type="email" name="contact_email[]" placeholder="Enter Email" class="form-control"></td>
								<td><a href="javascript:add_row()" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-plus"></span></a></td>
							</tr>
							<?php } ?>							

						</table>
						<input type="hidden" id="num_rows" name="num_rows" value="0">
					</div>
				</div>

				<!-- Submit Buttons -->
				<div class="ln_solid"></div>
				<div class="form-group text-center">
					<button type="reset" class="btn btn-primary">Reset</button>
					<button type="submit" class="btn btn-success">Submit</button>
				</div>

			</form>

			</div>
		</div>
	</div>
</div>

<script>

	// Prevent Enter key auto submit
$("#customerForm").on("keypress", function(e) {

    if (e.which === 13) {

        // Allow Enter in textarea (Address)
        if ($(e.target).is("textarea")) {
            return true;
        }

        e.preventDefault();
        return false;
    }

});

    function add_row() {
    var num_rows = parseInt($('#num_rows').val());
    var i = num_rows + 1;

    var new_row = `
        <tr id="addr${i}">
            <td><input class="form-control" id="contact_name${i}" name="contact_name[]" type="text" placeholder="Enter Name"></td>
            <td><input class="form-control" id="contact_number${i}" name="contact_phone[]" type="text" placeholder="Enter Contact Number"></td>
            <td><input class="form-control" id="contact_email${i}" name="contact_email[]" type="text" placeholder="Enter Email ID"></td>
            <td><a onclick="delete_row(${i})" title="Delete" class="btn btn-sm bg-blue"><span class="glyphicon glyphicon-trash"></span></a></td>
        </tr>
    `;

    $("#addr" + num_rows).after(new_row);
    $('#num_rows').val(i);
}

function delete_row(id) {
    // alert("hei"); // debug
    $('#addr' + id).remove();
}
document.getElementById('customerForm').addEventListener('submit', function (e) {
    e.preventDefault(); // 👈 Prevent form from submitting

    let valid = true;
    let errorMessages = [];

    // Reset all previous highlights
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    // Helper: Check if field is empty
    function isEmpty(field, label) {
        if (!field || field.value.trim() === '') {
            errorMessages.push(label + ' is required.');
            valid = false;
            field?.classList.add('is-invalid');
        }
    }

    const form = this;

    // Static fields validation
    isEmpty(form.customer_name, 'Customer Name');
    // Select boxes
    if (form.branch.value.trim() === '') {
        errorMessages.push('Branch is required.');
        valid = false;
        form.branch.classList.add('is-invalid');
    }
    // Show alert or submit
    if (!valid) {
        alert("Please fix the following errors:\n\n" + errorMessages.join('\n'));
    } else {
        $.post('<?= base_url('index.php/Company/check_customer') ?>', $(form).serialize(), null, 'json')
            .done(function (res) {
                if (res.errors.length) {
                    alert('Please fix the following errors:\n\n' + res.errors.join('\n'));
                } else {
                    form.submit();
                }
            })
            .fail(function () { alert('Could not validate the customer. Please try again.'); });
    }
});
</script>
