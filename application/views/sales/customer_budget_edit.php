<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">

            <!-- <div class="x_title">
                <h2>Edit Customer Budget</h2>
                <div class="clearfix"></div>
            </div> -->

            <div class="x_content">

                <form action="<?php echo base_url('index.php/Sales/update_customer_budget'); ?>" method="post" autocomplete="off">

                    <input type="hidden" name="budget_id" value="<?php echo $budget->budget_id; ?>">

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Customer <span class="required">*</span>
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <select class="form-control select2" name="customer_id" id="customer_id" required>

                                <?php foreach($customer_list as $customer){ ?>

                                    <option value="<?php echo $customer->customer_id; ?>"
                                        <?php if($budget->customer_id == $customer->customer_id) echo 'selected'; ?>>
                                        <?php echo $customer->customer_name; ?>
                                    </option>

                                <?php } ?>

                            </select>
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Budget Reference No
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="text"
                                   name="budget_reference"
                                   class="form-control"
                                   value="<?php echo $budget->budget_reference; ?>">
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Budget Date
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="date"
                                   name="budget_date"
                                   class="form-control"
                                   value="<?php echo $budget->budget_date; ?>">
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Total Budget
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="number"
                                   step="any"
                                   name="total_budget"
                                   class="form-control"
                                   value="<?php echo $budget->total_budget; ?>"
                                   required>
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Used Amount
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="number"
                                   class="form-control"
                                   value="<?php echo $budget->used_amount; ?>"
                                   readonly>
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Available Balance
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="number"
                                   class="form-control"
                                   value="<?php echo $budget->balance_amount; ?>"
                                   readonly>
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Remarks
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <textarea name="remarks" class="form-control"><?php echo $budget->remarks; ?></textarea>
                        </div>
                    </div>

                    <div class="ln_solid"></div>

                    <div class="item form-group">
                        <div class="col-md-6 col-sm-6 offset-md-2">
                            <button type="submit" class="btn btn-success">Update</button>
                            <a href="<?php echo base_url('index.php/Sales/customer_budget_list'); ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#customer_id').select2({
        width: '100%'
    });
});
</script>