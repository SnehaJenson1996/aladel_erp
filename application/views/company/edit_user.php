<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_content">
                <br />

                <form action="<?php echo base_url().'index.php/Company/update_user'; ?>" 
                      method="post" autocomplete="off">

                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">

                    <!-- Name -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Name <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="text" name="user_name" class="form-control"
                                   required value="<?php echo $user['user_name']; ?>">
                        </div>
                    </div>

                    <!-- Login -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Login ID (Company Email) <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="text" name="user_login" class="form-control"
                                   required value="<?php echo $user['user_login']; ?>">
                        </div>
                    </div>

                    <!-- Gender -->
                    <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Gender <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                                <div id="gender">
								<label class="radio-inline"><input type="radio" name="gender" value="M" required <?php if($user['gender'] == 'M') echo 'checked'; ?>> Male</label>
								<label class="radio-inline"><input type="radio" name="gender" value="F" required <?php if($user['gender'] == 'F') echo 'checked'; ?>> Female</label>
							</div>
                            </div>
                        </div>
                    <!-- DOB -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Date Of Birth <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input id="dob" name="dob" type="text" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?= ($user['dob'] && $user['dob'] !== '0000-00-00') ? date('d-m-Y', strtotime($user['dob'])) : '' ?>">
                        </div>
                    </div>

                    <!-- Reset Password -->
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Reset Password (Optional)
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="password" name="new_password"
                                   class="form-control"
                                   placeholder="New Password">
                            <small class="text-muted">
                                Leave blank if you do not want to change the password
                            </small>
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align">
                            Confirm Password
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="password" name="confirm_password"
                                   class="form-control"
                                   placeholder="Confirm New Password">
                        </div>
                    </div>

                    <div class="ln_solid"></div>

                    <!-- Submit -->
                    <div class="item form-group">
                        <div class="col-md-6 col-sm-6 offset-md-3">
                            <button type="submit" class="btn btn-success">
                                Update User
                            </button>
                        </div>
                    </div>

                    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

                </form>

            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/user_form_js'); ?>
