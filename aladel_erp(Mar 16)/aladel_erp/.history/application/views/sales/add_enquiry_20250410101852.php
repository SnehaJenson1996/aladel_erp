<div class="clearfix"></div>

<div class="x_content">
<br />

    <form action="<?php echo base_url().'index.php/'; ?>Item/add_brand_data" method="post" autocomplete='off'>

        <div class="col-md-6 col-sm-6  form-group has-feedback">
											<input type="text" class="form-control has-feedback-left" id="inputSuccess2" placeholder="First Name">
											<span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
										</div>

										<div class="col-md-6 col-sm-6  form-group has-feedback">
											<input type="text" class="form-control" id="inputSuccess3" placeholder="Last Name">
											<span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
										</div>

										<div class="col-md-6 col-sm-6  form-group has-feedback">
											<input type="email" class="form-control has-feedback-left" id="inputSuccess4" placeholder="Email">
											<span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
										</div>

										<div class="col-md-6 col-sm-6  form-group has-feedback">
											<input type="tel" class="form-control" id="inputSuccess5" placeholder="Phone">
											<span class="fa fa-phone form-control-feedback right" aria-hidden="true"></span>
										</div>
                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align" for="enquiry_code">Enquiry Code <span class="required">*</span></label>
                        <div class="col-md-2 col-sm-2 ">
                        <input type="text" class="form-control" name="enquiry_code" id="enquiry_code" readonly>
                        </div>

                        <label class="col-form-label col-md-2 col-sm-2 label-align" for="enquiry_date">Enquiry Date <span class="required">*</span></label>
                        <div class="col-md-2 col-sm-2 ">
                        <input type="text" class="form-control" name="enquiry_date" id="enquiry_date" readonly>
                        </div>
                    </div>                       
                    
                    <div class="ln_solid"></div>
                    <div class="item form-group">
                        <div class="col-md-6 col-sm-6 offset-md-3">
                            <button class="btn btn-primary" type="reset">Reset</button>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>  
    </form>


</div>