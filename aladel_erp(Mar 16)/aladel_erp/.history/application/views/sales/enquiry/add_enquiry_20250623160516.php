<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
            <div class="x_content">
                <br />

                <form action="<?php echo base_url().'index.php/'; ?>Sales/add_enquiry_data" method="post" autocomplete='off' enctype="multipart/form-data">
                    <div class="item form-group">
                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="enquiry_code">Enq Code <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 ">
                            <input type="text" id="enquiry_code" name="enquiry_code" readonly value='<?php echo $enquiry_code; ?>' class="form-control ">
                        </div>

                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="enquiry_date">Date <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 ">
                            <input type="text" id="enquiry_date" name="enquiry_date" required="required" value=<?php echo date('d-m-Y'); ?> class="form-control ">
                        </div>
                    </div> 
                    <div class="item form-group">
                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="enquiry_customer">Customer <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 ">
                            <select id="enquiry_customer" name="enquiry_customer" required="required"  class="form-control ">
                                <option value=''>Select</option>
                                <?php foreach($active_customers as $customer){ ?>
                                    <option value='<?php echo $customer->customer_id ?>'><?php echo $customer->customer_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                       
                    </div> 
                    <div class="item form-group">
                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="project_name">Project name</label>
                        <div class="col-md-6 col-sm-6 ">
                            <input  id="project_name" name="project_name" required="required"  class="form-control " />
                        </div>
                       
                    </div>  
                    <div class="item form-group">
                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="enquiry_scope">Scope</label>
                        <div class="col-md-6 col-sm-6 ">
                            <textarea  id="enquiry_scope" name="enquiry_scope" required="required"  class="form-control "></textarea>
                        </div>
                       
                    </div>  
                    <div class="item form-group">
                        <label class="col-form-label col-md-1 col-sm-1 label-align" >Attachments</label>
                        <div class="col-md-11 col-sm-11 ">
                            <table id='file_table'>  
                                <tbody>
                                <tr id='addr0'>
                                    <td><input type="text" id="file_title0" name="file_title[]"  placeholder='Enter file title'  class="form-control "></td>
                                    <td><input type="file" id="enquiry_file0" name="enquiry_file[]" class="form-control "></td>
                                    <td><a href='javascript:add_row()' title='Add more'  class='btn btn-sm bg-blue'><span class="glyphicon glyphicon-plus" aria-hidden="true"></span></a></td>
                                </tr>
                                </tbody>
                            </table>
                            <input type='hidden' id='num_rows' name='num_rows' value=0 />
                            <input type='hidden' id='next_id' name='next_id' value=1 />
                        </div>
                       
                    </div>   
                    
                    <div class="item form-group">
                        <label class="col-form-label col-md-1 col-sm-1 label-align" for="sales_person">Sales Person</label>
                        <div class="col-md-6 col-sm-6 ">
                            <select  id="sales_person" name="sales_person" required="required"  class="form-control">
                                <option value=''>Select</option>
                                <?php foreach($active_users as $user){ ?>
                                    <option value='<?php echo $user->user_id; ?>' <?php if($user->user_id == $this->session->userdata('user_id')) echo 'selected'; ?>><?php echo $user->user_name; ?></option>
                                <?php } ?>
                            </select>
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
    function add_row(){
        var num_rows = $('#num_rows').val();
        var i = parseInt($('#next_id').val());
        var new_row = "<tr id='addr"+i+"'><td><input class='form-control' id='file_title"+i+"' name='file_title[]' type='text'></td><td><input class='form-control' id='enquiry_file"+i+"' name='enquiry_file[]' type='file'></td><td> <a onclick='delete_row("+i+")' title='Delete' class='btn btn-sm bg-blue'><span class='glyphicon glyphicon-trash'></span></a></td></tr>";
        //$("#addr" + num_rows).after(new_row);
        $('#file_table tbody').append(new_row);
        num_rows++;
        $('#num_rows').val(num_rows);
        i++;
         $('#next_id').val(i);
    }

    function delete_row(row){
        var num_rows = $('#num_rows').val();
        $('#addr'+row).remove();
        num_rows--;
        $('#num_rows').val(num_rows);
    }
</script>