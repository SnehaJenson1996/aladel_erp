<style>
    .select2Width {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 240px !important;
        min-width: 240px !important;
    }

    .form-control-sm, .form-select {
        font-size: 13px !important;
    }

    label {
        font-weight: 500;
        font-size: 13px;
    }

    .x_panel {
        padding: 20px;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    .x_title {
        border-bottom: 1px solid #d9dee4;
        margin-bottom: 15px;
    }

    .x_title h2 {
        font-size: 16px;
        margin: 0;
        font-weight: 600;
        color: #34495e;
    }

    .input-group-addon {
        background: #f7f7f7;
        border: 1px solid #ced4da;
        border-left: 0;
        display: flex;
        align-items: center;
        padding: 0 10px;
    }

    textarea.form-control-sm {
        resize: vertical;
    }
</style>

<div class="x_panel">
    <div class="x_title">
        <h2>Edit Employee Overtime</h2>
        <div class="clearfix"></div>
    </div>

    <div class="x_content">
        <?php foreach ($record1 as $row) : ?>
            <form id="main" method="post" 
                  action="<?php echo base_url('index.php/Hr/update_emp_overtime'); ?>" 
                  autocomplete="off" enctype="multipart/form-data">

                <!-- Employee Name -->
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">Employee Name:</label>
                    <div class="col-md-5">
                        <?php foreach ($records as $s) {
                            if ($row->employee_id == $s->user_id) { ?>
                                <input type="text" 
                                       class="form-control form-control-sm" 
                                       value="<?php echo $s->user_name; ?>" readonly>
                                <input type="hidden" 
                                       name="employee_id_hidden" 
                                       value="<?php echo $s->user_id; ?>">
                        <?php }
                        } ?>
                    </div>
                </div>

                <!-- Date -->
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">Date:</label>
                    <div class="col-md-5">
                        <div class="input-group date datepicker1">
                            <input type="text" 
                                   class="form-control form-control-sm datepicker1" 
                                   id="overtime_date" name="overtime_date" 
                                   value="<?php echo date('d-m-Y', strtotime($row->date_ot) ?? ''); ?>" 
                                   tabindex="2">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overtime Hours -->
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">Overtime (Hours):</label>
                    <div class="col-md-5">
                        <input type="number" 
                               step="0.01" min="0"
                               class="form-control form-control-sm" 
                               id="overtime" name="overtime" 
                               value="<?php echo $row->overtime; ?>" 
                               tabindex="3">
                    </div>
                </div>

                <!-- Remark -->
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">Remark:</label>
                    <div class="col-md-5">
                        <textarea id="remark" name="remark" rows="2" 
                                  class="form-control form-control-sm" 
                                  placeholder="Enter remark" 
                                  tabindex="4"><?php echo $row->rem; ?></textarea>
                    </div>
                </div>

                <!-- Submit -->
                <div class="form-group row">
                    <label class="col-md-3 col-form-label"></label>
                    <div class="col-md-5">
                        <input type="hidden" name="id" value="<?php echo $row->emp_oid; ?>">
                        <button type="submit" id="add" tabindex="5" 
                                class="btn btn-primary btn-sm">
                            <i class="fa fa-save"></i> Update
                        </button>
                    </div>
                </div>

            </form>
        <?php endforeach; ?>
    </div>
</div>



<!-- <script>
    function get_stock_code() {
        //var order_code= document.getElementById("order_code0").value;
        //var size= document.getElementById("size").value;
        //var x= size+order_code;
        var x = document.getElementById("stock_code").value;

        $.ajax({
            url: "<?php echo site_url('Ajax/ajax_get_min_stock_qty'); ?>",
            type: 'POST',
            data: {
                stock_code: x
            },
            success: function(msg) {
                document.getElementById("min_stock_qty").value = msg;
            }
        });
    }
</script> -->