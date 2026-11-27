<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">

            <!-- <div class="x_title">
                <h2>Add Customer Budget</h2>
                <div class="clearfix"></div>
            </div> -->

            <div class="x_content">

                <form action="<?php echo base_url().'index.php/Sales/save_customer_budget'; ?>" 
                      method="post" autocomplete="off">

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Customer <span class="required">*</span>
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <select class="form-control select2" 
                                    name="customer_id" 
                                    id="customer_id" 
                                    required>

                                <option value="">Select Customer</option>

                                <?php foreach($customer_list as $customer){ ?>

                                    <option value="<?php echo $customer->customer_id; ?>">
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
                                   class="form-control">
                        </div>
                    </div>


                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Budget Date <span class="required">*</span>
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="date" 
                                   name="budget_date" 
                                   value="<?php echo date('Y-m-d'); ?>"
                                   class="form-control"
                                   required>
                        </div>
                    </div>


                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Total Budget Amount <span class="required">*</span>
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <input type="number" 
                                   step="any"
                                   name="total_budget" 
                                   id="total_budget"
                                   class="form-control"
                                   required>
                        </div>
                    </div>


                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align">
                            Remarks
                        </label>

                        <div class="col-md-6 col-sm-6">
                            <textarea name="remarks" 
                                      class="form-control"></textarea>
                        </div>
                    </div>


                    <div class="ln_solid"></div>


                    <div class="item form-group">
                        <div class="col-md-6 col-sm-6 offset-md-3">

                            <button type="submit" class="btn btn-success">
                                Save
                            </button>

                            <button type="reset" class="btn btn-secondary">
                                Cancel
                            </button>

                        </div>
                    </div>


                </form>

            </div>

        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    $('#customer_id').select2({
        placeholder: "Select Customer",
        allowClear: true,
        width: '100%'
    });

});
</script>