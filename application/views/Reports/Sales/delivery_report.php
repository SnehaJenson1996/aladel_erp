
<form id="main"
      method="post"
      action="<?= base_url('index.php/Reports/delivery_report'); ?>"
      autocomplete="off">

    <div class="well" style="overflow: auto;">

        <!-- ROW 1 -->
        <div class="row item form-group" style="margin-bottom: 15px;">

            <!-- Date From -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <label class="control-label">Date From:</label>

                <input type="date"
                       name="from_date"
                       class="form-control"
                       value="<?= htmlspecialchars($from_date ?? ''); ?>">
            </div>


            <!-- Date To -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <label class="control-label">Date To:</label>

                <input type="date"
                       name="to_date"
                       class="form-control"
                       value="<?= htmlspecialchars($to_date ?? ''); ?>">
            </div>


            <!-- Status -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <label class="control-label">Status:</label>

                <select name="status" id="status" class="form-control select2">

    <option value="">All</option>

    <option value="pending"
        <?= (($status ?? '') == 'pending') ? 'selected' : ''; ?>>
        Pending
    </option>

    <option value="1"
        <?= (($status ?? '') == '1') ? 'selected' : ''; ?>>
        Invoiced
    </option>

</select>
            </div>


            <!-- Customer -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <label class="control-label">Customer:</label>

                <select name="customer"
                        id="customer"
                        class="form-control select2">

                    <option value="">Select Customer</option>

                    <?php foreach ($all_customers as $customer_row) { ?>

                        <option value="<?= $customer_row->customer_id ?>"
                            <?= ($customer_row->customer_id == ($customer ?? ''))
                                ? 'selected'
                                : ''; ?>>

                            <?= htmlspecialchars(
                                $customer_row->customer_name
                            ); ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

        </div>


        <!-- ROW 2 -->
        <div class="row item form-group" style="margin-bottom: 15px;">

            <!-- Quotation -->
           


            <!-- Actions -->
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
                        onclick="printDeliveryReport()">
                    Print
                </button>

                <button type="button"
                        class="btn btn-primary"
                        onclick="exportDeliveryReport()">
                    Export
                </button>

            </div>

        </div>

    </div>


    <!-- REPORT TABLE -->
    <?php if (isset($records)) { ?>

        <div class="dt-responsive"
             style="margin-top: 20px; width: 100%;">

            <table id="basic-btn"
                   class="table table-striped table-bordered"
                   style="width: 100%;">

                <thead>
                    <tr>
                        <th>Sl. No</th>
                        <th>Delivery Note Code</th>
                        <th>Date</th>
                        <th>Customer</th>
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

                            <!-- Sl No -->
                            <td>
                                <?= $i++; ?>
                            </td>


                            <!-- Delivery Note Code -->
                            <td>
                                <?= htmlspecialchars(
                                    $row->delivery_code ?? ''
                                ); ?>
                            </td>


                            <!-- Date -->
                            <td>
                                <?= !empty($row->delivery_date)
                                    ? date(
                                        'd-m-Y',
                                        strtotime($row->delivery_date)
                                    )
                                    : ''; ?>
                            </td>


                            <!-- Customer -->
                            <td>
                                <?= htmlspecialchars(
                                    $row->customer_name ?? ''
                                ); ?>
                            </td>


                            <!-- Status -->
                           <td>
    <?php if ($row->invoice_status == 1) { ?>

        <span class="label label-success">
            Invoiced
        </span>

    <?php } else { ?>

        <span class="label label-warning">
            Pending
        </span>

    <?php } ?>
</td>

                            <!-- Created By -->
                            <td>
                                <?= htmlspecialchars(
                                    $row->created ?? ''
                                ); ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } else if (!empty($from_date)) { ?>

        <div class="alert alert-warning">
            No delivery records found for the selected filters.
        </div>

    <?php } ?>

</form>


<!-- SELECT2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
      rel="stylesheet">


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js">
</script>


<script>

$(document).ready(function () {

    $('.select2').select2({
        placeholder: "-select-",
        allowClear: true,
        width: '100%'
    });

});


/* =========================
   PRINT
========================= */

function printDeliveryReport() {

    const form = $('<form>', {
        method: 'POST',
        action: "<?= base_url('index.php/Reports/print_delivery_report'); ?>",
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
        name: 'customer',
        value: $('select[name="customer"]').val()
    }));



    $('body').append(form);

    form.submit();

    form.remove();
}


/* =========================
   EXPORT
========================= */

function exportDeliveryReport() {

    const form = $('<form>', {
        method: 'POST',
        action: "<?= base_url('index.php/Reports/export_delivery_report'); ?>",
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
        name: 'customer',
        value: $('select[name="customer"]').val()
    }));


 


    $('body').append(form);

    form.submit();

    form.remove();
}

</script>

