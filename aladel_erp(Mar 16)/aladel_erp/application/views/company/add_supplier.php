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
            <div class="x_title">
                <h2>Supplier Registration</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <form id="supplier_form" action="<?= base_url('index.php/Company/save_supplier') ?>" method="post" autocomplete='off' enctype="multipart/form-data">
                    
					<div class="form-group row ">
						<label class="col-md-2 col-form-label">Branch <span class="text-danger">*</span></label>
						<div class="col-md-4">
							<?= form_error('branch', '<small class="text-danger">', '</small>') ?>
							<select name="branch" class="form-control">
								<option value=''>Select</option>
								<?php foreach($branch_list as $branch): ?>
									<option value="<?= $branch->branch_id ?>"><?= $branch->branch_name ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<label class="col-md-2 col-form-label">Supplier Code<span class="text-danger">*</label></label>
                        <div class="col-md-3">
                            <input type="text" name="supplier_code" value="<?=$supplier_code?>" class="form-control" readonly >
                        </div>
					</div>
                    <!-- Supplier Details -->
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Supplier/Company Name  <span class="text-danger">*</label></label>
                        <div class="col-md-3">
                            <input type="text" name="supplier_name" class="form-control" >
                        </div>

                        <label class="col-md-2 col-form-label">Supplier Type <span class="text-danger">*</label></label>
                        <div class="col-md-3">
                            <select name="supplier_type" class="form-control">
                                <option value="Local">Local</option>
                                <option value="Overseas">Overseas</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Company Website</label>
                        <div class="col-md-3">
                            <input type="url" name="company_website" class="form-control">
                        </div>

                        <label class="col-md-2 col-form-label">Email ID  <span class="text-danger">*</label></label>
                        <div class="col-md-3">
                            <input type="email" name="supplier_email" class="form-control" >
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Contact Number <span class="text-danger">*</label></label>
                        <div class="col-md-3">
                            <input type="text" name="supplier_contact" class="form-control">
                        </div>

                        <label class="col-md-2 col-form-label">TRN No <span class="text-danger">*</label></label>
                        <div class="col-md-3">
                            <input type="text" name="trn_no" class="form-control">
                        </div>
                    </div>
					<hr>
					<h4>Trade License Details <span class="text-danger">*</span></h4>

					<div class="form-group row">
						<label class="col-md-2 col-form-label">Trade License No <span class="text-danger">*</span></label>
						<div class="col-md-4">
							<input type="text" name="trade_license_no" class="form-control" >
						</div>

						<label class="col-md-2 col-form-label">Issued Date <span class="text-danger">*</span></label>
						<div class="col-md-4">
							<input type="date" name="issued_date" class="form-control" >
						</div>
					</div>

					<div class="form-group row">
						<label class="col-md-2 col-form-label">Expiry Date <span class="text-danger">*</span></label>
						<div class="col-md-4">
							<input type="date" name="expiry_date" class="form-control" >
						</div>

						<label class="col-md-2 col-form-label">Attachment <span class="text-danger">*</span></label>
						<div class="col-md-4">
							<input type="file" name="trade_license_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" >
							<small class="text-muted">Allowed: PDF, JPG, PNG</small>
						</div>
					</div>


                    <hr>
					<h4>Billing & Shipping Address <span class="text-danger">*</label></h4>

					<!-- Checkbox to copy billing to shipping -->
					<div class="form-group row">
						<div class="col-md-6 offset-md-6 text-mid">
							<label>
								<input type="checkbox" id="same_as_billing" onclick="copyBillingAddress()"> 
								Shipping same as billing
							</label>
						</div>
					</div>

					<!-- Billing Address Fields -->
					<div class="form-group row">
						<label class="col-md-3 col-form-label">Billing Address</label>
						<div class="col-md-3">
							<textarea name="billing_address" id="billing_address" class="form-control"></textarea>
						</div>

						<label class="col-md-2 col-form-label">Shipping Address</label>
						<div class="col-md-3">
							<textarea name="shipping_address" id="shipping_address" class="form-control"></textarea>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-md-3 col-form-label">Billing City</label>
						<div class="col-md-3">
							<input type="text" name="billing_city" id="billing_city" class="form-control">
						</div>

						<label class="col-md-2 col-form-label">Shipping City</label>
						<div class="col-md-3">
							<input type="text" name="shipping_city" id="shipping_city" class="form-control">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-md-3 col-form-label">Billing P.O. Box</label>
						<div class="col-md-3">
							<input type="text" name="billing_pobox" id="billing_pobox" class="form-control">
						</div>

						<label class="col-md-2 col-form-label">Shipping P.O. Box</label>
						<div class="col-md-3">
							<input type="text" name="shipping_pobox" id="shipping_pobox" class="form-control">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-md-3 col-form-label">Billing Country</label>
						<div class="col-md-3">
							<input type="text" name="billing_country" id="billing_country" class="form-control">
						</div>

						<label class="col-md-2 col-form-label">Shipping Country</label>
						<div class="col-md-3">
							<input type="text" name="shipping_country" id="shipping_country" class="form-control">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-md-3 col-form-label">Billing State</label>
						<div class="col-md-3">
							<input type="text" name="billing_state" id="billing_state" class="form-control">
						</div>

						<label class="col-md-2 col-form-label">Shipping State</label>
						<div class="col-md-3">
							<input type="text" name="shipping_state" id="shipping_state" class="form-control">
						</div>
					</div>

					<hr>
						<h4>Bank Details <span class="text-danger">*</label></h4>

						<div class="form-group row">
							<div class="col-md-4">
								<label>Bank Name:</label>
								<input type="text" name="bank_name" class="form-control">
							</div>
							<div class="col-md-4">
								<label>Account No:</label>
								<input type="text" name="account_no" class="form-control">
							</div>
							<div class="col-md-4">
								<label>Bank IBAN No:</label>
								<input type="text" name="iban" class="form-control">
							</div>
						</div>

						<div class="form-group row">
							<div class="col-md-4">
								<label>Bank Branch:</label>
								<input type="text" name="branch_name" class="form-control">
							</div>
							<div class="col-md-4">
								<label>Bank SWIFT:</label>
								<input type="text" name="swift" class="form-control">
							</div>
						</div>

						<hr>
						<h4>Intermediate Bank Details <span class="text-danger">*</label></h4>

						<div class="form-group row">
							<div class="col-md-4">
								<label>Bank Name:</label>
								<input type="text" name="inter_bank_name" class="form-control">
							</div>
							<div class="col-md-4">
								<label>Account No:</label>
								<input type="text" name="inter_account_no" class="form-control">
							</div>
							<div class="col-md-4">
								<label>Bank IBAN No:</label>
								<input type="text" name="inter_iban" class="form-control">
							</div>
						</div>

						<div class="form-group row">
							<div class="col-md-4">
								<label>Bank Branch:</label>
								<input type="text" name="inter_branch" class="form-control">
							</div>
							<div class="col-md-4">
								<label>Bank SWIFT:</label>
								<input type="text" name="inter_swift" class="form-control">
							</div>
						</div>



                    <!-- Dynamic Contact Person -->
                    <hr>
                    <h4>Contact Person(s) <span class="text-danger">*</label></h4>
                    <div class="form-group row">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Contact Person</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th><a href="javascript:add_contact_row();" class="btn btn-sm btn-success"><span class="glyphicon glyphicon-plus"></span></a></th>
                                    </tr>
                                </thead>
                                <tbody id="contact_table">
                                    <tr id="contact_row0">
                                        <td><input type="text" name="contact_person[]" class="form-control"></td>
                                        <td><input type="text" name="contact_mobile[]" class="form-control"></td>
                                        <td><input type="email" name="contact_email[]" class="form-control"></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                            <input type="hidden" id="contact_count" value="0">
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group row">
                        <div class="col-md-6 offset-md-3">
                            <!-- <button class="btn btn-primary" type="reset">Reset</button> -->
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JS: Add/Remove Contact Row -->
<script>
function copyBillingAddress() {
    if ($("#same_as_billing").is(":checked")) {
        $("#shipping_address").val($("#billing_address").val());
        $("#shipping_city").val($("#billing_city").val());
        $("#shipping_pobox").val($("#billing_pobox").val());
        $("#shipping_country").val($("#billing_country").val());
        $("#shipping_state").val($("#billing_state").val());
    } else {
        $("#shipping_address, #shipping_city, #shipping_pobox, #shipping_country, #shipping_state").val('');
    }
}

// Add Contact Person Row
let contactIndex = 0;
function add_contact_row() {
    contactIndex++;
    let newRow = `
        <tr id="contact_row${contactIndex}">
            <td><input type="text" name="contact_person[]" class="form-control"></td>
            <td><input type="text" name="contact_mobile[]" class="form-control"></td>
            <td><input type="email" name="contact_email[]" class="form-control"></td>
            <td><a href="javascript:void(0)" onclick="remove_contact_row(${contactIndex})" class="btn btn-sm btn-danger"><span class="glyphicon glyphicon-trash"></span></a></td>
        </tr>`;
    $("#contact_table").append(newRow);
}

// Remove Contact Person Row
function remove_contact_row(index) {
    $("#contact_row" + index).remove();
}

// Form validation before submission
$(document).ready(function () {
    $("#supplier_form").on("submit", function (e) {
        let isValid = true;
        $(".text-danger").remove(); // clear old errors

        // Required fields to validate
        const requiredFields = [
            { selector: "select[name='branch']", name: "Branch" },
            { selector: "input[name='supplier_name']", name: "Supplier Name" },
            { selector: "input[name='supplier_email']", name: "Supplier Email" },
            { selector: "input[name='supplier_contact']", name: "Contact Number" },
            { selector: "input[name='trn_no']", name: "TRN No" },
            { selector: "input[name='trade_license_no']", name: "Trade License No" },
            { selector: "input[name='issued_date']", name: "Issued Date" },
            { selector: "input[name='expiry_date']", name: "Expiry Date" },
            { selector: "input[name='trade_license_file']", name: "Trade License File" }
        ];

        requiredFields.forEach(field => {
            let val = $(field.selector).val();
            if (!val) {
                $(field.selector).after(`<small class="text-danger">${field.name} is required</small>`);
                isValid = false;
            }
        });

        // File validation
        const file = $("input[name='trade_license_file']")[0].files[0];
        if (file) {
            const allowed = ['application/pdf', 'image/jpeg', 'image/png'];
            if (!allowed.includes(file.type)) {
                $("input[name='trade_license_file']").after("<small class='text-danger'>Only PDF, JPG, or PNG files are allowed</small>");
                isValid = false;
            }
        }

        // Validate at least one full contact person
        let contactValid = false;
        $("input[name='contact_person[]']").each(function (index) {
            const name = $(this).val().trim();
            const mobile = $("input[name='contact_mobile[]']").eq(index).val().trim();
            const email = $("input[name='contact_email[]']").eq(index).val().trim();

            if (name && mobile && email) {
                contactValid = true;
            } else if (name || mobile || email) {
                isValid = false;
                const row = $(this).closest("tr");
                row.find("td:last").append("<br><small class='text-danger'>Please fill all fields</small>");
            }
        });

        if (!contactValid) {
            alert("At least one complete Contact Person is required.");
            isValid = false;
        }

        if (!isValid) e.preventDefault();
    });
});
</script>
