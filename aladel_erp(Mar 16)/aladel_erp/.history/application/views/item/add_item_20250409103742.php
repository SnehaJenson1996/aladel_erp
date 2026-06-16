<div class="clearfix"></div>
<div class="row">
	<div class="col-md-12 col-sm-12 ">
		<div class="x_panel">
			<div class="x_content">
			<br />

				<form action="<?php echo base_url().'index.php/'; ?>Item/add_item_data" method="post" autocomplete='off'>
					<div class="item form-group">
						<label class="col-form-label col-md-3 col-sm-3 label-align" for="item-brand">Brand <span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 ">
							<select id="item_brand" name="item_brand" required class="form-control ">
                                <option value=''>Select</option>
                                <?php foreach($active_brands as $brand){ ?>
                                    <option value='<?php echo $brand->brand_id; ?>'><?php echo $brand->brand_name; ?></option>
                                <?php } ?>
                            </select>
						</div>
					</div>
					<div class="item form-group">
						<label class="col-form-label col-md-3 col-sm-3 label-align" for="item-code">Item Code<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 ">
							<input type="text" id="item_code" name="item_code" required="required" class="form-control">
                            <span id="item_code_error" style="color:red;"></span>
						</div>
					</div>
					<div class="item form-group">
						<label for="middle-name" class="col-form-label col-md-3 col-sm-3 label-align">Model<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 ">
							<input type="text" id="item_model" class="form-control" name="item_model" required="required">
						</div>
					</div>
                    <div class="item form-group">
						<label for="item-description" class="col-form-label col-md-3 col-sm-3 label-align">Item Description</label>
						<div class="col-md-6 col-sm-6 ">
							<textarea type="text" id="item_description" class="form-control" name="item_description"></textarea>
						</div>
					</div>
                    <div class="item form-group">
						<label class="col-form-label col-md-3 col-sm-3 label-align" for="item_unit">UOM <span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 ">
							<select id="item_unit" name="item_unit" required class="form-control ">
                                <option value=''>Select</option>
                                <?php foreach($active_units as $unit){ ?>
                                    <option value='<?php echo $unit->unit_id; ?>'><?php echo $unit->unit_name; ?></option>
                                <?php } ?>
                            </select>
						</div>
					</div>
                    <div class="item form-group">
						<label for="mrp_qar" class="col-form-label col-md-3 col-sm-3 label-align">MRP QAR</label>
						<div class="col-md-6 col-sm-6 ">
							<input type="number" id="mrp_qar" class="form-control" name="mrp_qar">
						</div>
					</div>
                    <div class="item form-group">
						<label for="mrp_aed" class="col-form-label col-md-3 col-sm-3 label-align">MRP AED</label>
						<div class="col-md-6 col-sm-6 ">
							<input type="number" id="mrp_aed" class="form-control" name="mrp_aed">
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
		</div>
	</div>
</div>

<script>
    $(document).ready(function() {
    $('#item_code').on('blur', function() {
        var item_code = $(this).val();

        if (item_code !== '') {
            $.ajax({
                url: '<?= base_url("Item/check_item_code_duplicate") ?>', // update with your controller path
                type: 'POST',
                data: { item_code: item_code },
                success: function(response) {
                    if (response === 'exists') {
                        $('#item_code_error').text('This Item Code already exists.');
                    } else {
                        $('#item_code_error').text('');
                    }
                }
            });
        }
    });
});

</script>