<div class="card-body">

    <!-- FILTER SECTION -->
    <div class="form-group row" style="display:flex; align-items:center;">

        <!-- FROM -->
        <label class="col-lg-1 col-md-2 col-sm-2 col-form-label">
            From
        </label>

        <div class="col-lg-2 col-md-3 col-sm-3">
            <div class="input-group">

                <input type="text"
                       class="form-control form-control-sm"
                       id="from_date"
                       value="<?php echo !empty($from_date) ? date('d-m-Y', strtotime($from_date)) : ''; ?>"
                       required>

                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>

            </div>
        </div>


        <!-- TO -->
        <label class="col-lg-1 col-md-2 col-sm-2 col-form-label">
            To
        </label>

        <div class="col-lg-2 col-md-3 col-sm-3">
            <div class="input-group">

                <input type="text"
                       class="form-control form-control-sm"
                       id="to_date"
                       value="<?php echo !empty($to_date) ? date('d-m-Y', strtotime($to_date)) : ''; ?>"
                       required>

                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>

            </div>
        </div>


        <!-- GO -->
        <div class="col-lg-1 col-md-2 col-sm-2">

            <button type="button"
                    id="view"
                    class="btn btn-sm btn-primary"
                    onclick="searchAgingReport();">
                Go
            </button>

        </div>


        <!-- PRINT -->
        <div class="col-lg-1 col-md-2 col-sm-2">

            <button type="button"
                    id="print"
                    class="btn btn-sm btn-warning"
                    onclick="printAgingReport();">
                Print
            </button>

        </div>

        <div class="col-lg-1 col-md-2 col-sm-2">

    <button type="button"
            id="export"
            class="btn btn-sm btn-success"
            onclick="exportAgingReport();">
        Excel
    </button>

</div>

    </div>


    <!-- AGING TABLE -->
    <div class="form-group row">

        <div class="col-md-12"
             style="width:100%; overflow-x:auto;">

            <table id="example1"
                   class="table table-bordered table-striped"
                   width="100%"
                   style="font-size:14px;">

               <thead>
    <tr>
        <th>Sr.No</th>
        <th>Customer</th>
        <th>Txn Date</th>
        <th>Voucher Code</th>
        <th>Pending</th>
        <th>(&lt; 30 days)</th>
        <th>30 to 60 days</th>
        <th>60 to 90 days</th>
        <th>90 to 120 days</th>
        <th>120 to 180 days</th>
        <th>180 to 360 days</th>
        <th>(&gt; 360 days)</th>
        <th>Due on</th>
    </tr>
</thead>

                <tbody>

<?php if (!empty($aging_records)) : ?>

    <?php $i = 1; ?>

    <?php foreach ($aging_records as $row) : ?>

        <tr>

            <td>
                <?php echo $i++; ?>
            </td>

           <td>
    <?php echo !empty($row->cust_name) ? htmlspecialchars($row->cust_name) : '-'; ?>
</td>

            <td>
                <?php echo date('d-m-Y', strtotime($row->invoice_date)); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row->inv_code); ?>
            </td>

            <td>
                <?php echo number_format($row->Pending, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->first, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->second, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->third, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->fourth, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->fifth, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->sixth, 2); ?>
            </td>

            <td>
                <?php echo number_format($row->seventh, 2); ?>
            </td>

 <td>
    <?php
    $due_on = isset($row->due_on) ? trim((string)$row->due_on) : '';

    if (
        $due_on === '' ||
        $due_on === '0' ||
        $due_on === '0000-00-00' ||
        $due_on === '1970-01-01' ||
        $due_on === '01-01-1970'
    ) {
        echo '';
    } else {
        // If database value is already YYYY-MM-DD
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_on)) {
            $parts = explode('-', $due_on);

            if (
                (int)$parts[0] > 1970 &&
                (int)$parts[1] >= 1 &&
                (int)$parts[1] <= 12 &&
                (int)$parts[2] >= 1 &&
                (int)$parts[2] <= 31
            ) {
                echo htmlspecialchars(
                    $parts[2] . '-' . $parts[1] . '-' . $parts[0]
                );
            }
        } else {
            echo '';
        }
    }
    ?>
</td>

        </tr>

    <?php endforeach; ?>

<?php else : ?>

    <tr>
        <td colspan="13" class="text-center">
            No records found
        </td>
    </tr>

<?php endif; ?>

</tbody>

            </table>

        </div>

    </div>

</div>


<link rel="stylesheet"
      href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>


<script>

var jq = jQuery.noConflict();


jq(document).ready(function () {

    jq("#from_date").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true
    });

    jq("#to_date").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true
    });

});


/*
 * GO BUTTON
 */
function searchAgingReport()
{
    var from_date = jq("#from_date").val();
    var to_date   = jq("#to_date").val();

    if (from_date == '')
    {
        alert("Please select From Date");
        return;
    }

    if (to_date == '')
    {
        alert("Please select To Date");
        return;
    }


    /*
     * Create temporary POST form
     */
    var form = jq("<form>", {
        method: "POST",
        action: "<?php echo base_url('index.php/accounts/search_aging_details'); ?>"
    });


    form.append(
        jq("<input>", {
            type: "hidden",
            name: "from_date",
            value: from_date
        })
    );


    form.append(
        jq("<input>", {
            type: "hidden",
            name: "to_date",
            value: to_date
        })
    );


    jq("body").append(form);

    form.submit();
}


/*
 * PRINT BUTTON
 */
function printAgingReport()
{
    var from_date = jq("#from_date").val();
    var to_date   = jq("#to_date").val();

    if (from_date == '')
    {
        alert("Please select From Date");
        return;
    }

    if (to_date == '')
    {
        alert("Please select To Date");
        return;
    }


    /*
     * Create print form
     */
    var form = jq("<form>", {
        method: "POST",
        action: "<?php echo base_url('index.php/Accounts/print_aging_details'); ?>",
        target: "_blank"
    });


    form.append(
        jq("<input>", {
            type: "hidden",
            name: "from_date",
            value: from_date
        })
    );


    form.append(
        jq("<input>", {
            type: "hidden",
            name: "to_date",
            value: to_date
        })
    );


    jq("body").append(form);

    form.submit();
}


function exportAgingReport()
{
    var fromDate = $('#from_date').val();
    var toDate   = $('#to_date').val();

    var url = "<?php echo base_url('index.php/Accounts/export_aging_details'); ?>";

    var form = $('<form>', {
        method: 'POST',
        action: url,
        target: '_blank'
    });

    form.append($('<input>', {
        type: 'hidden',
        name: 'from_date',
        value: fromDate
    }));

    form.append($('<input>', {
        type: 'hidden',
        name: 'to_date',
        value: toDate
    }));

    $('body').append(form);

    form.submit();

    form.remove();
}
    

</script>