<?php
  $errors = $this->session->flashdata('company_errors') ?: array();
  // After a rejected save, show what was typed rather than the stored values
  $old = $this->session->flashdata('company_old');
  if ($old) { $company_details = array_merge((array) $company_details, $old); }
?>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_content">
                <br />

                <?php if ($success = $this->session->flashdata('company_success')): ?>
                    <div class="alert alert-success"><?= html_escape($success) ?></div>
                <?php endif; ?>

                <form action="<?= base_url('index.php/Setup/add_company_details_data') ?>"
                      method="post"
                      id="companyForm"
                      autocomplete="off"
                      novalidate>

                    <!-- COMPANY NAME -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">
                            Company Name <span class="required">*</span>
                        </label>

                        <div class="col-md-8">
                            <input type="text"
                                   name="company_name"
                                   class="form-control"
                                   required
                                   value="<?= html_escape($company_details['company_name'] ?? '') ?>">
                            <small class="text-danger field-error" data-for="company_name"><?= html_escape($errors['company_name'] ?? '') ?></small>
                        </div>
                    </div>

                    <!-- ADDRESS -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">
                            Address <span class="required">*</span>
                        </label>

                        <div class="col-md-8">
                            <textarea name="company_address"
                                      class="form-control"
                                      required
                                      rows="3"><?= html_escape($company_details['company_address'] ?? '') ?></textarea>
                            <small class="text-danger field-error" data-for="company_address"><?= html_escape($errors['company_address'] ?? '') ?></small>
                        </div>
                    </div>

                    <!-- CITY + STATE -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">City</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_city"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_city'] ?? '') ?>">
                        </div>

                        <label class="col-md-1 col-form-label">State</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_state"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_state'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- PO BOX + COUNTRY -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">PO Box</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_po"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_po'] ?? '') ?>">
                        </div>

                        <label class="col-md-1 col-form-label">Country</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_country"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_country'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- EMAIL + PHONE -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">Email</label>

                        <div class="col-md-3">
                            <input type="email"
                                   name="company_email_id"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_email_id'] ?? '') ?>">
                                   <small class="text-danger field-error" data-for="company_email_id"><?= html_escape($errors['company_email_id'] ?? '') ?></small>
                        </div>

                       
                    </div>

                    <div class="form-group row">
    <label class="col-md-2 col-form-label">Phone</label>

    <div class="col-md-3">
        <input type="text"
               name="company_telephone"
               class="form-control"
               value="<?= html_escape($company_details['company_telephone'] ?? '') ?>">
               <small class="text-danger field-error" data-for="company_telephone"><?= html_escape($errors['company_telephone'] ?? '') ?></small>
    </div>

    <label class="col-md-1 col-form-label">Alt Phone</label>

    <div class="col-md-3">
        <input type="text"
               name="company_telephone_alt"
               class="form-control"
               value="<?= html_escape($company_details['company_telephone_alt'] ?? '') ?>">
               <small class="text-danger field-error" data-for="company_telephone_alt"><?= html_escape($errors['company_telephone_alt'] ?? '') ?></small>
    </div>
</div>

                    <!-- WEBSITE + TRN -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">Website</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_website"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_website'] ?? '') ?>">
                                   <small class="text-danger field-error" data-for="company_website"><?= html_escape($errors['company_website'] ?? '') ?></small>
                        </div>

                        <label class="col-md-1 col-form-label">TRN</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_trn"
                                   class="form-control"
                                   value="<?= html_escape($company_details['company_trn'] ?? '') ?>">
                            <small class="text-danger field-error" data-for="company_trn"><?= html_escape($errors['company_trn'] ?? '') ?></small>
                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <div class="ln_solid"></div>

                    <div class="form-group row">
                        <div class="col-md-6 offset-md-2">
                            <button type="submit" class="btn btn-success">
                                Submit
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
<script>
// Show every missing or invalid field at once
document.getElementById('companyForm').addEventListener('submit', function (e) {
    var form = this, first = null;
    function check(name, message) {
        var input = form.elements[name];
        form.querySelector('.field-error[data-for="' + name + '"]').textContent = message;
        input.classList.toggle('is-invalid', message !== '');
        if (message && !first) { first = input; }
    }
    check('company_name', form.elements.company_name.value.trim() ? '' : 'Company Name is required.');
    check('company_address', form.elements.company_address.value.trim() ? '' : 'Address is required.');

    function value(name) { return form.elements[name].value.trim(); }

    var email = value('company_email_id');
    check('company_email_id', !email || /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(email) ? '' : 'Enter a valid Email.');

    function checkPhone(name, label) {
        // Stray commas are removed; several numbers may be separated by commas
        var numbers = value(name).split(',').map(function (n) { return n.trim(); }).filter(Boolean);
        form.elements[name].value = numbers.join(', ');
        var ok = numbers.every(function (n) {
            var digits = n.replace(/\D/g, '').length;
            return /^\+?[0-9 ()\-]+$/.test(n) && digits >= 7 && digits <= 15;
        });
        check(name, ok ? '' : 'Enter a valid ' + label + ' (7 to 15 digits).');
    }
    checkPhone('company_telephone', 'Phone');
    checkPhone('company_telephone_alt', 'Alt Phone');

    var website = value('company_website');
    var site = /^(https?:\/\/)?(?!www\.[^.\/]*(\/|$))([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}(\/\S*)?$/i;
    check('company_website', !website || site.test(website) ? '' : 'Enter a valid Website, e.g. www.example.com');

    var trn = value('company_trn');
    check('company_trn', !trn || /^\d{15}$/.test(trn) ? '' : 'TRN must be 15 digits.');

    if (first) { e.preventDefault(); first.focus(); }
});
</script>
