<?php  
    // Unpack record data safely
    $account_id             = 0;
    $ac_no                  = '';
    $ac_grp                 = ''; 
    $opening_balance        = 0.00;
    $opening_bal_type       = '';
    $branch_id              = '';
    $cost_center_applicable = 'NO';

    if (!empty($gen_ledger_records)) {
        foreach ($gen_ledger_records as $row) {
            $account_id             = $row->account_id;
            $ac_no                  = $row->account_name;
            $ac_grp                 = $row->group_no;      
            $opening_balance        = $row->opening_balance;
            $opening_bal_type       = isset($row->opening_bal_type) ? $row->opening_bal_type : '';
            $branch_id              = isset($row->branch_id) ? $row->branch_id : '';
            $cost_center_applicable = isset($row->cost_center_applicable) ? strtoupper($row->cost_center_applicable) : 'NO';
        }
    }
?>   

<div class="x_panel">
    <div class="x_content">
        <br />
        <form id="gen_ledger" method="post" 
              action="<?php echo base_url() . 'index.php/Accounts/update_general_ledger_records'; ?>" 
              class="form-horizontal form-label-left" autocomplete="off">

            <input type="hidden" id="account_id" name="account_id" value="<?php echo $account_id; ?>">
            <!-- Hidden inputs to submit values for disabled fields -->
            <input type="hidden" name="branch_id" value="<?php echo $branch_id; ?>">
            <input type="hidden" name="ac_group" value="<?php echo $ac_grp; ?>">

            <!-- Branch & Account Name -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Branch</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <select id="branch_id_select" class="form-control select2" name="branch_id_new">
                                <option value="">Select Branch</option>
                                <?php if (!empty($branch_list)) { 
                                    foreach ($branch_list as $br) { ?>
                                        <option value="<?php echo $br->branch_id; ?>" <?php echo ($branch_id == $br->branch_id) ? 'selected' : ''; ?>>
                                            <?php echo $br->branch_name; ?>
                                        </option>
                                <?php } } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Account Name</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input type="text" id="ac_name" name="ac_name" class="form-control" value="<?php echo htmlspecialchars($ac_no); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Group & Cost Center -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Account Group</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <select id="ac_group_select" class="form-control select2" name="ac_group">
                                <option value="">Select Group</option>
                                <?php foreach ($account_records as $row) { ?>
                                    <option <?php if ($row->group_no == $ac_grp) echo 'selected'; ?> value="<?php echo $row->group_no; ?>">
                                        <?php echo $row->group_name; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Cost Center Toggle -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Cost Centers Applicable?</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <div class="btn-group">
                                <label class="btn <?php echo ($cost_center_applicable === 'NO') ? 'btn-primary active' : 'btn-default'; ?>" id="cc_no_lbl">
                                    <input type="radio" name="cost_center_applicable" id="cc_no" value="NO" <?php echo ($cost_center_applicable === 'NO') ? 'checked' : ''; ?> style="display:none;"> No
                                </label>
                                <label class="btn <?php echo ($cost_center_applicable === 'YES') ? 'btn-primary active' : 'btn-default'; ?>" id="cc_yes_lbl">
                                    <input type="radio" name="cost_center_applicable" id="cc_yes" value="YES" <?php echo ($cost_center_applicable === 'YES') ? 'checked' : ''; ?> style="display:none;"> Yes
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opening Balance & Type -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Opening Balance</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input type="number" step="0.01" id="opening_bal" name="opening_bal" class="form-control" value="<?php echo $opening_balance; ?>">
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Opening Balance Type</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <select id="dr_cr_type" name="dr_cr_type" class="form-control select2">
                                <option value="">Select Dr/Cr Type</option>
                                <option value="Dr" <?php if ($opening_bal_type == 'Dr') echo 'selected'; ?>>DR</option>
                                <option value="Cr" <?php if ($opening_bal_type == 'Cr') echo 'selected'; ?>>CR</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="ln_solid"></div>
            <div class="form-group text-center">
                <button type="submit" class="btn btn-success">Update</button>
                <a href="<?php echo base_url().'index.php/Accounts/list_general_ledger_account_form'; ?>" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Initialize Select2
    $('.select2').select2({
        width: '100%'
    });

    // 2. Click Handler for Toggle Buttons
    $('#cc_no_lbl, #cc_yes_lbl').on('click', function(e) {
        e.preventDefault();
        
        var $input = $(this).find('input[type="radio"]');
        $input.prop('checked', true);

        if ($input.val() === 'YES') {
            $('#cc_yes_lbl').removeClass('btn-default').addClass('btn-primary active');
            $('#cc_no_lbl').removeClass('btn-primary active').addClass('btn-default');
        } else {
            $('#cc_no_lbl').removeClass('btn-default').addClass('btn-primary active');
            $('#cc_yes_lbl').removeClass('btn-primary active').addClass('btn-default');
        }
    });

    // 3. Form Validation
    $('#gen_ledger').validate({
        rules: {
            opening_bal: {
                number: true
            },
            dr_cr_type: {
                required: function() {
                    return parseFloat($('#opening_bal').val()) > 0;
                }
            }
        },
        messages: {
            opening_bal: {
                number: "Please enter a valid amount"
            },
            dr_cr_type: {
                required: "Please select DR/CR Type for opening balance"
            }
        },
        highlight: function(element) {
            $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
        },
        unhighlight: function(element) {
            $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
        },
        errorElement: 'span',
        errorClass: 'help-block',
        errorPlacement: function(error, element) {
            if (element.hasClass('select2-hidden-accessible')) {
                error.insertAfter(element.next('.select2-container'));
            } else {
                error.insertAfter(element);
            }
        }
    });
});
</script>