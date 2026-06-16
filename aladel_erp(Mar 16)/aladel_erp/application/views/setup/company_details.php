<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
            <div class="x_content">
                <br />

                <form action="<?php echo base_url().'index.php/'; ?>Setup/add_company_details_data" method="post" autocomplete='off'>
                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align" for="company_name">Company Name <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 ">
                            <input type="text" id="company_name" name="company_name" required="required" value='<?php echo $company_details['company_name']; ?>' class="form-control ">
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align" for="company_address">Address <span class="required">*</span></label>
                        <div class="col-md-4 col-sm-4 ">
                            <input type="text" id="company_address" name="company_address" required="required" value='<?php echo $company_details['company_address']; ?>' class="form-control ">
                        </div>

                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="company_city">City <span class="required">*</span></label>
                        <div class="col-md-4 col-sm-4 ">
                            <input type="text" id="company_city" name="company_city" required="required" value='<?php echo $company_details['company_city']; ?>' class="form-control ">
                        </div>
                    </div> 

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align" for="company_po">PO Box <span class="required">*</span></label>
                        <div class="col-md-4 col-sm-4 ">
                            <input type="text" id="company_po" name="company_po" required="required" value='<?php echo $company_details['company_po']; ?>' class="form-control ">
                        </div>

                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="company_country">Country <span class="required">*</span></label>
                        <div class="col-md-4 col-sm-4 ">
                            <input type="text" id="company_country" name="company_country" required="required" value='<?php echo $company_details['company_country']; ?>' class="form-control ">
                        </div>
                    </div> 

                    <div class="item form-group">
                        <label class="col-form-label col-md-2 col-sm-2 label-align" for="company_trn">TRN </label>
                        <div class="col-md-4 col-sm-4 ">
                            <input type="text" id="company_trn" name="company_trn" value='<?php echo $company_details['company_trn']; ?>' class="form-control ">
                        </div>

                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="company_website">Website</label>
                        <div class="col-md-4 col-sm-4 ">
                            <input type="text" id="company_website" name="company_website" value='<?php echo $company_details['company_website']; ?>' class="form-control ">
                        </div>
                    </div> 

                    <h5>Bank Details</h5>
                    <table class="table table-bordered table-hover" id="tab_logic">
				   <thead>
				    <tr>
				    	    <th title="Item">Bank Name</th>
				    	    <th title="Item">Bank Account</th>    
				    	    <th title="Item">Bank Branch</th>    
				    	    <th title="Item">Bank IBAN</th>    
				    	    <th title="Item">Bank SWIFT</th>    
				    	    <th width='30px'><a href='javascript:add_row()' title="Add" class="btn btn-xs bg-orange" ><span class="fa fa-plus"></span></a></th>
					</tr>
				    </thead>		 
				    <tbody id="mytbody">
	     			<?php $i=0;
                    foreach($bank_details as $bank){ ?>	
                    <tr id="<?php echo 'addr'.$i; ?>" style='font-size: 13px;'>
						<td><input type="text" tabindex="11" name="bname[]" id="bname<?= $i ?>" tabindex='2' class="form-control" value="<?= $bank['bank_name'] ?>"  ></td>
						<td><input type="text" tabindex="11" name="bacc[]" id="bacc<?= $i ?>" tabindex='3' class="form-control" value="<?= $bank['bank_account'] ?>"  ></td>
						<td><input type="text" tabindex="11" name="bbranch[]" id="bbranch<?= $i ?>" tabindex='3' class="form-control" value="<?= $bank['bank_branch'] ?>"  ></td>
						<td><input type="text" tabindex="11" name="biban[]" id="biban<?= $i ?>" tabindex='3' class="form-control" value="<?= $bank['bank_iban'] ?>"  ></td>
						<td><input type="text" tabindex="11" name="bswift[]" id="bswift<?= $i ?>" tabindex='3' class="form-control" value="<?= $bank['bank_swift'] ?>"  ><input type='hidden' name='bank_id[]' value="<?= $bank['bid'] ?>" /></td>
						<td width='30px'><a id='delete_row' title="Delete" onclick='remove_row(0)' class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a></td>
					</tr>
                    <?php $i++; } ?>
					<tr id='<?php echo 'addr'.$i; ?>'>

                    </tr>
					</tbody>
                    <input type='hidden' name='row_count' id='row_count' value='<?= $i ?>' />
                    <input type='hidden' name='next_id' id='next_id' value='<?= $i ?>' />
				</table>
                    
                    
                    
                    <div class="ln_solid"></div>
                    <div class="item form-group">
                        <div class="col-md-6 col-sm-6 offset-md-3">
                            
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>  
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function add_row(){
        var row_count = $('#row_count').val();
        var i = parseInt($('#next_id').val());
        var new_row = `<tr id='addr"+i+"'><td><input type='text' name='bname[]' id='bname${i}' tabindex='2' class='form-control' placeholder=''  required></td><td><input type='text' name='bacc[]' id='bacc${i}' tabindex='3' class='form-control' placeholder='' ></td><td><input type='text' name='bbranch[]' id='bbranch${i}' tabindex='3' class='form-control' placeholder='' ></td><td><input type='text' name='biban[]' id='biban${i}' tabindex='3' class='form-control' placeholder='' ></td><td><input type='text' name='bswift[]' id='bswift${i}' tabindex='3' class='form-control' placeholder='' ><input type='hidden' name='bank_id[]' value=0 /></td><td><a onclick='remove_row(${i});'  title='Delete' class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td></tr>`;
        $('#mytbody').append(new_row);
        row_count++;
        $('#row_count').val(row_count);
        i++;
        $('#next_id').val(i);
        
    }
</script>