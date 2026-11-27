<form id="main"
      method="post"
      action="<?= base_url('index.php/Reports/pi_report'); ?>"
      autocomplete="off">

<div class="well" style="overflow: auto">

    <!-- ROW 1 -->
    <div class="row item form-group" style="margin-bottom: 15px;">

        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Date From:</label>
            <input type="date"
                   name="from_date"
                   class="form-control"
                   value="<?= $from_date; ?>" />
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Date To:</label>
            <input type="date"
                   name="to_date"
                   class="form-control"
                   value="<?= $to_date; ?>" />
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Status:</label>

            <select name="status"
                    id="status"
                    class="form-control select2">

                <option value="">All</option>

                <option value="1"
                    <?= ($status == '1') ? 'selected' : ''; ?>>
                    Active
                </option>

                <option value="0"
                    <?= ($status == '0') ? 'selected' : ''; ?>>
                    Cancelled
                </option>

            </select>
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Salesperson:</label>

            <select name="sales_person"
                    id="sales_person"
                    class="form-control select2">

                <option value="">Select Salesperson</option>

                <?php foreach ($all_users as $user) { ?>

                    <option value="<?= $user->user_id ?>"
                        <?= ($user->user_id == $sales_person) ? 'selected' : ''; ?>>

                        <?= htmlspecialchars($user->user_name); ?>

                    </option>

                <?php } ?>

            </select>
        </div>

    </div>


    <!-- ROW 2 -->
    <div class="row item form-group" style="margin-bottom: 15px;">

        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Customer:</label>

           
<select name="customer"
        id="customer"
        class="form-control select2">

    <option value="">Select Customer</option>

    <?php foreach ($all_customers as $customer_row) { ?>

        <option value="<?= $customer_row->customer_id ?>"
            <?= ($customer_row->customer_id == $customer) ? 'selected' : ''; ?>>

            <?= htmlspecialchars($customer_row->customer_name); ?>

        </option>

    <?php } ?>

</select>


        </div>


        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Quotation:</label>

           <select name="quotation"
        id="quotation"
        class="form-control select2">

    <option value="">Select Quotation</option>

    <?php foreach ($approved_quotations as $qtn) { ?>

        <option value="<?= $qtn->qtn_id ?>"
            <?= ($qtn->qtn_id == $quotation) ? 'selected' : ''; ?>>

            <?= htmlspecialchars(
                $qtn->quotation_code . '/Rev-' . $qtn->quotation_revision
            ); ?>

        </option>

    <?php } ?>

</select>
        </div>


        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Project:</label>

            <select name="project"
                    id="project"
                    class="form-control select2">

                <option value="">Select Project</option>

                <?php foreach ($all_projects as $project_row) { ?>

                    <option value="<?= htmlspecialchars($project_row->project_name); ?>"
                        <?= ($project_row->project_name == $project_name) ? 'selected' : ''; ?>>

                        <?= htmlspecialchars($project_row->project_name); ?>

                    </option>

                <?php } ?>

            </select>
        </div>


    </div>


    <!-- ROW 3 -->
    <div class="row item form-group" style="margin-bottom: 15px;">

        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Brand:</label>

            <select name="item_brand"
                    id="item_brand"
                    class="form-control select2">

                <option value="">Select Brand</option>

                <?php foreach ($all_brands as $brand) { ?>

                    <option value="<?= $brand->brand_id ?>"
                        <?= ($brand->brand_id == $brand_id) ? 'selected' : ''; ?>>

                        <?= htmlspecialchars($brand->brand_name); ?>

                    </option>

                <?php } ?>

            </select>
        </div>


        <div class="col-md-3 col-sm-6 col-xs-12">
            <label class="control-label">Item:</label>

            <select name="item_model"
                    id="item_model"
                    class="form-control select2">

                <option value="">Select Item</option>

                <?php if (!empty($item_details)) {

                    foreach ($item_details as $item) { ?>

                        <option value="<?= $item->item_id ?>"
                            <?= ($item->item_id == $model_id) ? 'selected' : ''; ?>>

                            <?= htmlspecialchars(
                                $item->item_name .
                                ' - ' .
                                $item->brand_name
                            ); ?>

                        </option>

                <?php }
                } ?>

            </select>
        </div>


        

        <div class="col-md-3 col-sm-6 col-xs-12">

            <label class="control-label d-block"
                   style="visibility:hidden;">
                Actions
            </label>

            <button type="submit"
                    class="btn btn-success">
                Go
            </button>

            <button type="button"
                    class="btn btn-success"
                    onclick="printpiReport()">
                Print
            </button>

            <button type="button"
                    class="btn btn-primary"
                    onclick="exportpiReport()">
                Export
            </button>

        </div>

    </div>

</div>

 <?php if (isset($records)) { ?>

    <div class="dt-responsive" style="margin-top: 20px; width: 100%;">

        <table id="basic-btn"
               class="table table-striped table-bordered"
               style="width: 100%;">

            <thead>
                <tr>
                    <th>#</th>
					<th>SO Code</th>
                    <th>SO Date</th>
                    <th>Quotation</th>
                    <th>Customer</th>
					<th>Project</th>
                    <th>Item</th>
                    <th>Brand</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Created By</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $i = 1;

                foreach ($records as $row) {
                ?>

                    <tr>

                        <td><?= $i++; ?></td>
  <td>
                            <?= htmlspecialchars($row->so_code ?? ''); ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row->so_date ?? ''); ?>
                        </td>


                        <td>
                            <?= htmlspecialchars(
                                ($row->quotation_code ?? '') .
                                '/Rev-' .
                                ($row->quotation_revision ?? '')
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->customer_name ?? ''); ?>
                        </td>

						  <td>
                            <?= htmlspecialchars($row->project_name ?? ''); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->item_name ?? ''); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->brand_name ?? ''); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->quantity ?? ''); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->unit_price ?? ''); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->amount ?? ''); ?>
                        </td>

                        <td>
                            <?php if ($row->active == 1) { ?>

                                <span class="label label-success">
                                    Active
                                </span>

                            <?php } else { ?>

                                <span class="label label-danger">
                                    Cancelled
                                </span>

                            <?php } ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row->created ?? ''); ?>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

<?php } ?>
</form>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>

	function printpiReport() {

    const form = $('<form>', {
        method: 'POST',
        action: "<?= base_url('index.php/Reports/print_pi_report'); ?>",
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
        name: 'status',
        value: $('select[name="status"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'sales_person',
        value: $('select[name="sales_person"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'customer',
        value: $('select[name="customer"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'quotation',
        value: $('select[name="quotation"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'project',
        value: $('select[name="project"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'item_brand',
        value: $('select[name="item_brand"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'item_model',
        value: $('select[name="item_model"]').val()
    }));

    $('body').append(form);

    form.submit();

    form.remove();
}

function exportpiReport() {

    const form = $('<form>', {
        method: 'POST',
        action: "<?= base_url('index.php/Reports/export_pi_report'); ?>",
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
        name: 'status',
        value: $('select[name="status"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'sales_person',
        value: $('select[name="sales_person"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'customer',
        value: $('select[name="customer"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'quotation',
        value: $('select[name="quotation"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'project',
        value: $('select[name="project"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'item_brand',
        value: $('select[name="item_brand"]').val()
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'item_model',
        value: $('select[name="item_model"]').val()
    }));

    $('body').append(form);

    form.submit();

    form.remove();
}
  $(document).ready(function() {
        $('.select2').select2({
            placeholder: "-select-",
            allowClear: true,
            width: '100%'
        });
    });

</script>