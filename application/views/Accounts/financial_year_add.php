<div class="left-col" role="main" style="min-height: 100vh; background-color: #f7f9fb; padding: 20px;">
    
    
    <!-- Main Form Card -->
    <div class="card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        
        <!-- Card Header -->
       

        <div class="card-body" style="padding: 24px;">
            
            <!-- Alert Flash Messages -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible" style="background-color: #fff5f5; border-color: #feb2b2; color: #c53030; padding: 12px 20px; border-radius: 6px; margin-bottom: 20px;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="float: right; border: none; background: transparent; font-size: 18px; color: #c53030; cursor: pointer;">&times;</button>
                    <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i>
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php echo form_open('Accounts/add_financial_year', array('id' => 'fyForm')); ?>
                <div class="row" style="display: flex; flex-wrap: wrap; margin-right: -12px; margin-left: -12px;">
                    
                    <!-- Branch Field -->
                    <div class="col-md-4" style="flex: 0 0 33.333333%; max-width: 33.333333%; padding: 0 12px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label for="branch_id" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                                Branch <span style="color: #e53e3e;">*</span>
                            </label>
                            <select name="branch_id" id="branch_id" class="form-control" required style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e0; border-radius: 6px; color: #2d3748; background-color: #ffffff; font-size: 14px;">
                                <option value="0">All Branches</option>
                                <?php if (!empty($branch_list)): ?>
                                    <?php foreach ($branch_list as $branch): ?>
                                        <option value="<?php echo $branch->branch_id; ?>"><?php echo $branch->branch_name; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Start Date Field -->
                    <div class="col-md-4" style="flex: 0 0 33.333333%; max-width: 33.333333%; padding: 0 12px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label for="start_date" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                                Start Date <span style="color: #e53e3e;">*</span>
                            </label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e0; border-radius: 6px; color: #2d3748; background-color: #ffffff; font-size: 14px;">
                        </div>
                    </div>

                    <!-- End Date Field -->
                    <div class="col-md-4" style="flex: 0 0 33.333333%; max-width: 33.333333%; padding: 0 12px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label for="end_date" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                                End Date <span style="color: #e53e3e;">*</span>
                            </label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e0; border-radius: 6px; color: #2d3748; background-color: #ffffff; font-size: 14px;">
                        </div>
                    </div>

                </div>

                <!-- Form Action Buttons -->
                <div class="form-footer" style="margin-top: 15px; padding-top: 20px; border-top: 1px solid #edf2f7; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="background-color: #3182ce; color: #ffffff; border: none; padding: 10px 24px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        <i class="fa fa-save" style="margin-right: 6px;"></i> Save Financial Year
                    </button>
                    <a href="<?php echo site_url('Accounts/financial_year_list'); ?>" class="btn btn-default" style="background-color: #edf2f7; color: #4a5568; border: 1px solid #cbd5e0; padding: 10px 20px; border-radius: 6px; font-weight: 600; text-decoration: none; font-size: 14px;">
                        Cancel
                    </a>
                </div>
            <?php echo form_close(); ?>

        </div>
    </div>
</div>