<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div>
<?php endif; ?>
<div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 ">
            <div class="x_panel">
                <div class="x_content">
                    <br />
                    <form action="<?php echo base_url().'index.php/'; ?>Setup/edit_user_data" method="post" autocomplete='off'>
                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Name <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                                    <input type="text" id="user_name" name="user_name" required="required" value='<?php echo $user['user_name']; ?>' class="form-control ">
                            </div>
                        </div>
                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align" for="last-name">Login ID(Company Email) <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                                <input type="text" id="user_login" name="user_login" required="required" value='<?php echo $user['user_login']; ?>' class="form-control">
                            </div>
                        </div>                            
                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Gender <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                                <div id="gender">
								<label class="radio-inline"><input type="radio" name="gender" value="M" required <?php if($user['gender'] == 'M') echo 'checked'; ?>> Male</label>
								<label class="radio-inline"><input type="radio" name="gender" value="F" required <?php if($user['gender'] == 'F') echo 'checked'; ?>> Female</label>
							</div>
                            </div>
                        </div>
                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Date Of Birth <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                            <input id="dob" name="dob" type="text" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?= ($user['dob'] && $user['dob'] !== '0000-00-00') ? date('d-m-Y', strtotime($user['dob'])) : '' ?>">
                        </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="item form-group">
                            <input type="hidden" id="user_id" name="user_id" value='<?php echo $user['user_id']; ?>'>
                            <div class="col-md-6 col-sm-6 offset-md-3">
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>  
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('includes/user_form_js'); ?>
