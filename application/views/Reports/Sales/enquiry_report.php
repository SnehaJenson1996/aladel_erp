<?php
// Store logged-in user id securely under a distinct name to prevent loop overwrite
$user_id_session = $this->session->userdata('user_id');
?>

<!-- Custom CSS to unify input and Select2 heights and styles perfectly -->
<style>
    /* Equalize heights and typography for all form elements */
    .unified-filter-form .form-control,
    .unified-filter-form .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #ccc !important;
        border-radius: 4px !important;
    }
    /* Fix Select2 text positioning to match native inputs */
    .unified-filter-form .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 12px !important;
        color: #555 !important;
    }
    .unified-filter-form .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
    /* Label normalization */
    .unified-filter-form .control-label {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 13px;
        color: #333;
    }
    /* Action button container pairing alignment */
    .unified-filter-form .btn-action-container {
        display: flex;
        gap: 8px;
    }
    .unified-filter-form .btn-action-container .btn {
        height: 38px;
        padding: 6px 16px;
    }
</style>

<form id="main" class="unified-filter-form" method="post" action="<?php echo base_url() . 'index.php/'; ?>Reports/enquiry_report" autocomplete="off" enctype="multipart/form-data">

    <!-- page content -->
    <div class="form-group" role="main">
        <div class="container-fluid">
            <div class="page-title"></div>
            <div class="clearfix"></div>

            <div class="x_content">
                <div class="well" style="overflow: auto; padding: 15px; background-color: #f5f5f5; border: 1px solid #e3e3e3; border-radius: 4px;">
                    
                    <!-- ROW 1: Date Filters & Main Parameters -->
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label class="control-label">Date From:</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo $from_date; ?>" />
                        </div>
                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label class="control-label">Date To:</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo $to_date; ?>" />
                        </div>
                        
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <label for="customer" class="control-label">Customer:</label>
                            <select name="customer" id="customer" class="form-control select2" tabindex="2">
                                <option value="">Select Customer</option>
                                <?php foreach ($all_customers as $customer) { ?>
                                    <option value='<?= $customer->customer_id ?>' <?php if ($customer->customer_id == $customer_id) echo 'selected'; ?>><?= $customer->customer_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <label for="project" class="control-label">Project:</label>
                            <select name="project" id="project" class="form-control select2" tabindex="2">
                                <option value="">Select Project</option>
                                <?php foreach ($all_projects as $projects) { ?>
                                    <option value='<?= $projects->project_name ?>' <?php if ($projects->project_name == $project_name) echo 'selected'; ?>><?= $projects->project_name ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <label for="sales_person" class="control-label">Sales Person:</label>
                            <input type='hidden' name='print_option' id='print_option' value="0" />
                           <select name="sales_person" id="sales_person" class="form-control select2">
                            <option value="">Select Sales Person</option>
                            <?php foreach ($all_users as $u) { ?>
                                <option value="<?= $u->user_id ?>"
                                    <?= ($u->user_id == $sales_person) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($u->user_name) ?>
                                </option>
                            <?php } ?>
                        </select>
                        </div>

                        

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <label class="control-label" style="display:block;">&nbsp;</label>
                            <div class="btn-action-container">
                                <button type="submit" class="btn btn-success">Go</button>
<button type="button" class="btn btn-primary" onclick="printReport();">Print</button>
								<button type="button" class="btn btn-info" onclick="exportReport();">Export</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Report Records Table View -->
            <?php if (isset($records)) { ?>
                <div class="dt-responsive table-responsive" style="margin-top: 20px;">
                    <table id="basic-btn" class="table table-striped table-bordered nowrap">
                        <thead>
                            <tr>
                                <th>Sl.no</th>
                                <th>Enquiry Code</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Project</th>
                                <th>Sales person</th>
                                <th>Created by</th>
                                <th>Last updated by</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            foreach ($records as $row) : ?>
                                <tr>
                                    <td><?php echo $i; $i++; ?></td>
                                    <td><?php echo $row->enquiry_code; ?></td>
                                    <td><?php echo $row->enquiry_date; ?></td>
                                    <td><?php echo $row->customer_name; ?></td>
                                    <td><?php echo $row->project_name; ?></td>
                                    <td><?php echo $row->sales_person; ?></td>
                                    <td><?php echo $row->created; ?></td>
                                    <td><?php echo $row->last_updated; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</form>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
function printReport() {

    const form = document.createElement('form');

    form.method = 'POST';
    form.action = "<?php echo base_url('index.php/Reports/print_enquiry_report'); ?>";
    form.target = '_blank';

    function addField(name, value) {
        const input = document.createElement('input');

        input.type = 'hidden';
        input.name = name;
        input.value = value || '';

        form.appendChild(input);
    }

    addField('from_date', $('input[name="from_date"]').val());
    addField('to_date', $('input[name="to_date"]').val());
    addField('sales_person', $('#sales_person').val());
    addField('customer', $('#customer').val());
    addField('project', $('#project').val());
    addField('print_option', '1');

    document.body.appendChild(form);

    form.submit();

    document.body.removeChild(form);
}

function exportReport() {

    const form = $('<form>', {
        method: 'POST',
        action: "<?= base_url('index.php/Reports/export_enquiry_report') ?>",
        target: '_blank'
    });

    form.append($('<input>', {
        type: 'hidden',
        name: 'from_date',
        value: $('input[name="from_date"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'to_date',
        value: $('input[name="to_date"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'sales_person',
        value: $('#sales_person').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'customer',
        value: $('#customer').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'project',
        value: $('#project').val()
    }));

    $('body').append(form);

    form.submit();

    // Remove temporary form
    setTimeout(function () {
        form.remove();
    }, 1000);
}

    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "-select-",
            allowClear: true,
            width: '100%'
        });
    });
</script>