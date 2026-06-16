<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_content">
                <br />

                <form action="<?= base_url('index.php/Setup/add_company_details_data') ?>"
                      method="post"
                      autocomplete="off">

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
                                   value="<?= $company_details['company_name'] ?? '' ?>">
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
                                      rows="3"><?= $company_details['company_address'] ?? '' ?></textarea>
                        </div>
                    </div>

                    <!-- CITY + STATE -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">City</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_city"
                                   class="form-control"
                                   value="<?= $company_details['company_city'] ?? '' ?>">
                        </div>

                        <label class="col-md-1 col-form-label">State</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_state"
                                   class="form-control"
                                   value="<?= $company_details['company_state'] ?? '' ?>">
                        </div>
                    </div>

                    <!-- PO BOX + COUNTRY -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">PO Box</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_po"
                                   class="form-control"
                                   value="<?= $company_details['company_po'] ?? '' ?>">
                        </div>

                        <label class="col-md-1 col-form-label">Country</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_country"
                                   class="form-control"
                                   value="<?= $company_details['company_country'] ?? '' ?>">
                        </div>
                    </div>

                    <!-- EMAIL + PHONE -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">Email</label>

                        <div class="col-md-3">
                            <input type="email"
                                   name="company_email_id"
                                   class="form-control"
                                   value="<?= $company_details['company_email_id'] ?? '' ?>">
                        </div>

                       
                    </div>

                    <div class="form-group row">
    <label class="col-md-2 col-form-label">Phone</label>

    <div class="col-md-3">
        <input type="text"
               name="company_telephone"
               class="form-control"
               value="<?= $company_details['company_telephone'] ?? '' ?>">
    </div>

    <label class="col-md-1 col-form-label">Alt Phone</label>

    <div class="col-md-3">
        <input type="text"
               name="company_telephone_alt"
               class="form-control"
               value="<?= $company_details['company_telephone_alt'] ?? '' ?>">
    </div>
</div>

                    <!-- WEBSITE + TRN -->
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">Website</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_website"
                                   class="form-control"
                                   value="<?= $company_details['company_website'] ?? '' ?>">
                        </div>

                        <label class="col-md-1 col-form-label">TRN</label>

                        <div class="col-md-3">
                            <input type="text"
                                   name="company_trn"
                                   class="form-control"
                                   value="<?= $company_details['company_trn'] ?? '' ?>">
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