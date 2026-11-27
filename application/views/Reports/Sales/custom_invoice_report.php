<?php
$user = $this->session->userdata('user_id');
?>
<form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Reports/custom_invoice_report" autocomplete="off" enctype="multipart/form-data">

	<!-- page content -->
	<div class="form-group" role="main">
		<div class="">
			<div class="page-title"></div>
			<div class="clearfix"></div>

			<div class="x_content">



				<div class="well" style="overflow: auto;">

    <div class="row">

        <!-- Date From -->
        <div class="col-md-2">
            <label class="control-label">Date From:</label>
            <input type="date"
                   name="from_date"
                   class="form-control"
                   value="<?= $from_date; ?>">
        </div>

        <!-- Date To -->
        <div class="col-md-2">
            <label class="control-label">Date To:</label>
            <input type="date"
                   name="to_date"
                   class="form-control"
                   value="<?= $to_date; ?>">
        </div>

        <!-- Customer -->
        <div class="col-md-2">
            <label class="control-label">Customer:</label>

            <select name="customer"
                    id="customer"
                    class="form-control select2">

                <option value="">Select Customer</option>

                <?php foreach ($all_customers as $customer) { ?>

                    <option value="<?= $customer->customer_id ?>"
                        <?= ($customer->customer_id == $customer_id) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($customer->customer_name) ?>

                    </option>

                <?php } ?>

            </select>
        </div>

        <!-- Brand -->
        <div class="col-md-2">
            <label class="control-label">Brand:</label>

            <select name="item_brand"
                    id="item_brand"
                    class="form-control select2">

                <option value="">Select Brand</option>

                <?php foreach ($all_brands as $brand) { ?>

                    <option value="<?= $brand->brand_id ?>"
                        <?= ($brand->brand_id == ($brand_id ?? '')) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($brand->brand_name) ?>

                    </option>

                <?php } ?>

            </select>
        </div>

        <!-- Item -->
        <div class="col-md-2">
            <label class="control-label">Item:</label>

            <select name="item_model"
                    id="item_model"
                    class="form-control select2">

                <option value="">Select Item</option>

                <?php foreach ($item_details as $item) { ?>

                    <option value="<?= $item->item_id ?>"
                        <?= ($item->item_id == ($model_id ?? '')) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($item->item_name) ?>

                    </option>

                <?php } ?>

            </select>
        </div>

        <!-- Buttons -->
        <div class="col-md-2">

            <label class="control-label"
                   style="visibility:hidden;">
                Actions
            </label>

            <div>
                <button type="submit"
                        class="btn btn-success">
                    Go
                </button>

                <button type="button"
                        class="btn btn-primary"
                        onclick="printCustomInvoiceReport()">
                    <i class="fa fa-print"></i>
                    Print
                </button>

                <button type="button"
                        class="btn btn-success"
                        onclick="exportCustomInvoiceReportExcel()">
                    <i class="fa fa-file-excel-o"></i>
                    Excel
                </button>
            </div>

        </div>

    </div>

</div>

				</div>
			</div>


			<?php if (isset($records)) { ?>

<div class="dt-responsive table-responsive table-scroll" style="width:100%;">
   					<button type="button"
        class="btn btn-warning"
        id="expandInvoiceAll">
    Expand All
</button>

<button type="button"
        class="btn btn-default"
        id="collapseInvoiceAll">
    Collapse All
</button>

<table id="custom_invoice_table"
       class="table table-bordered table-hover"
       style="white-space: nowrap; width:100%;">

        <thead>
            <tr style="background:#f2f2f2; font-weight:bold; text-align:center;">
 <th>Items</th>
                <th>Date</th>
                <th>Code</th>
                <th>Buyer</th>
                <th>Buyer Address</th>
                <th>Consignee</th>
                <th>Voucher Type</th>
                <th>Voucher No.</th>
                <th>Voucher Ref. No.</th>
                <th>TRN</th>
                <th>Narration</th>
                <th>Order No. & Date</th>
                <th>Terms of Payment</th>
                <th>Other References</th>
                <th>Terms of Delivery</th>
                <th>Delivery Note No. & Date</th>
                <th>Despatch Doc. No</th>
                <th>Despatch Through</th>
                <th>Destination</th>
                <th>Place of Receipt by Shipper</th>
                <th>Vessel/Flight No.</th>
                <th>Port of Loading</th>
                <th>Port of Discharge</th>
                <!-- <th>Country To</th> -->
                <!-- <th>Quantity</th>
                <th>Value</th> -->
                <th>Gross Total</th>
                <th>SALES</th>
                <th>VAT</th>
                <th>DISCOUNT</th>
                <th>Advance Payment</th>
                <th>Retention A/c</th>
               
                <!-- <th>ROUND OFF</th>
                <th>FREIGHT CHARGES</th> -->

            </tr>
        </thead>

        <tbody>

        <?php foreach ($records as $row) { ?>

            <tr>
                 <td>
        <a href="javascript:void(0)"
           class="btn btn-sm btn-info view_invoice_items"
           data-id="<?= $row['invoice_id']; ?>"
           title="View Items">
            <i class="fa fa-eye"></i>
        </a>
    </td>

               <td>
    <?= !empty($row['invoice_date'])
        ? date('d-m-Y', strtotime($row['invoice_date']))
        : ''; ?>
</td>

<td>
    <?php if($row['invoice_type'] == 'direct') { ?>

        <a target="_blank" href="<?= base_url('index.php/Document_controller/print_direct_invoice/'.$row['invoice_id']) ?>">
            <?= $row['invoice_code'] ?>
        </a>

    <?php } else { ?>

        <a target="_blank" href="<?= base_url('index.php/Document_controller/print_invoice/'.$row['invoice_id'].'/'.$row['enquiry_id']) ?>">
            <?= $row['invoice_code'] ?>
        </a>

    <?php } ?>
</td>

              <td><?= htmlspecialchars($row['customer_name'] ?? ''); ?></td>


               <td><?= htmlspecialchars($row['customer_address'] ?? ''); ?></td>

               

                <td><?= htmlspecialchars($row['consignee'] ?? ''); ?></td>

               
                <td>
                    <?= htmlspecialchars($row->voucher_type ?? 'Sales Invoice'); ?>
                </td>

                <td><?= htmlspecialchars($row['voucher_code'] ?? ''); ?></td>

                <td><?= htmlspecialchars($row['supplier_invoice_no'] ?? ''); ?></td>

                <td><?= htmlspecialchars($row['customer_TR_no'] ?? ''); ?></td>

                <td><?= htmlspecialchars($row['narration'] ?? ''); ?></td>

<td>
    <?php
    $quotation_code = $row['quotation_code'] ?? '';
    $quotation_date = $row['quotation_date'] ?? '';

    if ($quotation_code !== '') {
        echo htmlspecialchars($quotation_code);

        if ($quotation_date !== '' && strtotime($quotation_date) !== false) {
            echo ' / ' . date('d-m-Y', strtotime($quotation_date));
        }
    }
    ?>
</td>
           <td><?= htmlspecialchars($row['payment_term'] ?? ''); ?></td>


               <td><?= htmlspecialchars($row['other_reference'] ?? ''); ?></td>

               <td><?= htmlspecialchars($row['delivery_term'] ?? ''); ?></td>


            <td>
    <?php
    $delivery_code = trim((string)($row['delivery_code'] ?? ''));
    $delivery_date = trim((string)($row['delivery_date'] ?? ''));

    if ($delivery_code !== '') {

        echo htmlspecialchars($delivery_code);

        if (
            $delivery_date !== '' &&
            $delivery_date !== '0' &&
            $delivery_date !== '0000-00-00' &&
            $delivery_date !== '0000-00-00 00:00:00'
        ) {

            $date = DateTime::createFromFormat(
                'Y-m-d H:i:s',
                $delivery_date
            );

            if ($date !== false) {
                echo ' / ' . $date->format('d-m-Y');
            }
        }
    }
    ?>
</td>

                <td><?= htmlspecialchars($row['despatch_doc_no'] ?? ''); ?></td>


                <td><?= htmlspecialchars($row['delivery_mode'] ?? ''); ?></td>

                <td><?= htmlspecialchars($row['shipping_address'] ?? ''); ?></td>

                
                <td><?= htmlspecialchars($row['shipping_city'] ?? ''); ?></td>


                 <td><?= htmlspecialchars($row['vessel_flight_no'] ?? ''); ?></td>

                <td><?= htmlspecialchars($row['port_of_loading'] ?? ''); ?></td>


                <td><?= htmlspecialchars($row['port_of_discharge'] ?? ''); ?></td>


              

                <!-- <td class="text-right">
                    <?= htmlspecialchars($row->quantity ?? ''); ?>
                </td>

                <td class="text-right">
                    <?= number_format((float)($row->value ?? 0), 2); ?>
                </td> -->

                <td><?= htmlspecialchars($row['grand_total'] ?? ''); ?></td>

               <td><?= htmlspecialchars($row['sub_total'] ?? ''); ?></td>

               <td><?= htmlspecialchars($row['vat_amount'] ?? ''); ?></td>


                <td><?= htmlspecialchars($row['discount_amount'] ?? ''); ?></td>

                 <td><?= htmlspecialchars($row['advance_amount'] ?? ''); ?></td>

                 <td><?= htmlspecialchars($row['retention_amount'] ?? ''); ?></td>


                <!-- <td class="text-right">
                    <?= number_format((float)($row->round_off ?? 0), 2); ?>
                </td>

                <td class="text-right">
                    <?= number_format((float)($row->freight_charges ?? 0), 2); ?>
                </td> -->

               
            </tr>

            <!-- ITEM ROW MUST BE OUTSIDE THE MAIN TR -->
<tr class="invoice_item_row"
    id="invoice_items_<?= $row['invoice_id']; ?>"
    style="display:none;">

    <td colspan="30" style="padding:0;">

        <div class="invoice_item_content">
            Loading...
        </div>

    </td>

</tr>

        <?php } ?>

        </tbody>

    </table>

    <input type="hidden" id="opened_items" name="opened_items">
    
</div>

<?php } ?>
			<!--  -->
		</div>
	</div>

	</div>
	</div>



	<!-- /page content -->
</form>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select an option",
        allowClear: true,
        width: '100%' // make it full width like form-control
    });

    $('#custom_invoice_table').DataTable({
        pageLength: 25,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
        ],
        ordering: true,
        searching: true,
        paging: true,
        info: true,
        scrollX: true,
        autoWidth: false
    });
});



function printCustomInvoiceReport() {

    const form = document.createElement('form');

    form.method = 'POST';
    form.action = "<?= base_url('index.php/Reports/print_custom_invoice_report') ?>";
    form.target = '_blank';

    function addField(name, value) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value || '';
        form.appendChild(input);
    }

    // =========================
    // FILTERS
    // =========================

    addField(
        'from_date',
        $('input[name="from_date"]').val()
    );

    addField(
        'to_date',
        $('input[name="to_date"]').val()
    );

    addField(
        'customer',
        $('select[name="customer"]').val()
    );

    addField(
        'item_brand',
        $('select[name="item_brand"]').val()
    );

    addField(
        'item_model',
        $('select[name="item_model"]').val()
    );

    // =========================
    // OPENED INVOICE ITEMS
    // =========================

    addField(
        'opened_items',
        $('#opened_items').val() || ''
    );

    // =========================
    // DEBUG
    // =========================

    console.log('From Date:', $('input[name="from_date"]').val());
    console.log('To Date:', $('input[name="to_date"]').val());
    console.log('Customer:', $('select[name="customer"]').val());
    console.log('Brand:', $('select[name="item_brand"]').val());
    console.log('Item:', $('select[name="item_model"]').val());
    console.log('Opened Items:', $('#opened_items').val());

    document.body.appendChild(form);

    form.submit();

    document.body.removeChild(form);
}

function exportCustomInvoiceReportExcel() {

    const form = document.createElement('form');

    form.method = 'POST';
    form.action = "<?= base_url('index.php/Reports/export_custom_invoice_report') ?>";
    form.target = '_blank';

    function addField(name, value) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value || '';
        form.appendChild(input);
    }

    // =========================
    // FILTERS
    // =========================

    addField(
        'from_date',
        $('input[name="from_date"]').val()
    );

    addField(
        'to_date',
        $('input[name="to_date"]').val()
    );

    addField(
        'customer',
        $('select[name="customer"]').val()
    );

    addField(
        'item_brand',
        $('select[name="item_brand"]').val()
    );

    addField(
        'item_model',
        $('select[name="item_model"]').val()
    );

    // =========================
    // OPENED INVOICE ITEMS
    // =========================

    addField(
        'opened_items',
        $('#opened_items').val() || ''
    );

    // Debug
    console.log('From Date:', $('input[name="from_date"]').val());
    console.log('To Date:', $('input[name="to_date"]').val());
    console.log('Customer:', $('select[name="customer"]').val());
    console.log('Brand:', $('select[name="item_brand"]').val());
    console.log('Item:', $('select[name="item_model"]').val());
    console.log('Opened Items:', $('#opened_items').val());

    document.body.appendChild(form);

    form.submit();

    document.body.removeChild(form);
}
let openedInvoiceItems = [];


function addOpenedInvoiceItem(id) {

    let input = $('#opened_items');

    let opened = input.val()
        ? input.val().split(',')
        : [];

    id = String(id);

    if (!opened.includes(id)) {
        opened.push(id);
    }

    input.val(opened.join(','));

    console.log('Opened Invoice Items:', input.val());
}


function removeOpenedInvoiceItem(id) {

    let input = $('#opened_items');

    let opened = input.val()
        ? input.val().split(',')
        : [];

    id = String(id);

    opened = opened.filter(function(item) {
        return item !== id;
    });

    input.val(opened.join(','));

    console.log('Opened Invoice Items:', input.val());
}


$(document).on('click', '.view_invoice_items', function() {

    let invoice_id = String($(this).data('id'));

    let row = $('#invoice_items_' + invoice_id);

    // =========================
    // COLLAPSE
    // =========================

    if (row.is(':visible')) {

        row.hide();

        removeOpenedInvoiceItem(invoice_id);

        return;
    }

    // =========================
    // EXPAND
    // =========================

    row.show();

    addOpenedInvoiceItem(invoice_id);

    // =========================
    // LOAD ITEMS
    // =========================

    $.ajax({

        url: "<?= base_url('index.php/Reports/get_invoice_items') ?>",

        type: "POST",

        data: {
            invoice_id: invoice_id
        },

        dataType: "json",

        beforeSend: function() {

            row.find('.invoice_item_content').html(
                '<div style="text-align:center; padding:15px;">Loading...</div>'
            );

        },

        success: function(res) {

            console.log('Invoice Items:', res);

            if (res.error) {

                row.find('.invoice_item_content').html(
                    '<div class="alert alert-danger" style="margin:10px;">' +
                    res.message +
                    '</div>'
                );

                return;
            }

            let html = '';

            if (res.items && res.items.length > 0) {

                html += `
                    <div class="invoice-items-scroll"
                         style="
                            width:100%;
                            overflow-x:auto;
                            overflow-y:hidden;
                            padding:10px;
                            box-sizing:border-box;
                         ">

                        <table class="table table-bordered table-striped table-sm"
                               style="
                                   min-width:900px;
                                   width:max-content;
                                   white-space:nowrap;
                                   margin-bottom:0;
                               ">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Unit</th>
                                    <th>Price</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                `;

                $.each(res.items, function(index, item) {

                    html += `
                        <tr>
                            <td>${index + 1}</td>

                            <td>
                                ${item.product_name || item.product_id || ''}
                            </td>

                            <td>
                                ${item.product_description || ''}
                            </td>

                            <td>
                                ${item.order_quantity || 0}
                            </td>

                            <td>
                                ${item.unit_abbr || ''}
                            </td>

                            <td>
                                ${item.unit_price || 0}
                            </td>

                            <td>
                                ${item.total_amount || 0}
                            </td>
                        </tr>
                    `;

                });

                html += `
                            </tbody>

                        </table>

                    </div>
                `;

            } else {

                html = `
                    <div class="alert alert-info" style="margin:10px;">
                        No items found for this invoice.
                    </div>
                `;
            }

            row.find('.invoice_item_content').html(html);

        },

        error: function(xhr) {

            console.log(xhr.responseText);

            row.find('.invoice_item_content').html(
                '<div class="alert alert-danger" style="margin:10px;">' +
                'Error loading invoice items' +
                '</div>'
            );

        }

    });

});
$(document).on('click', '#expandInvoiceAll', function(e) {

    e.preventDefault();

    $('.view_invoice_items').each(function() {

        let invoice_id = $(this).data('id');
        let row = $('#invoice_items_' + invoice_id);

        addOpenedInvoiceItem(invoice_id);

        row.show();

        $.ajax({

            url: "<?= base_url('index.php/Reports/get_invoice_items') ?>",

            type: "POST",

            data: {
                invoice_id: invoice_id
            },

            dataType: "json",

            beforeSend: function() {

                row.find('.invoice_item_content').html(
                    '<div style="text-align:center;">Loading...</div>'
                );

            },

            success: function(res) {

                if (res.error) {

                    row.find('.invoice_item_content').html(
                        '<div class="alert alert-danger">' +
                        res.message +
                        '</div>'
                    );

                    return;
                }

                let html = '';

                if (res.items && res.items.length > 0) {

                    html += `
                        <div class="invoice-items-scroll"
                             style="
                                width:100%;
                                overflow-x:auto;
                                overflow-y:hidden;
                                padding:10px;
                                box-sizing:border-box;
                             ">

                            <table class="table table-bordered table-striped table-sm"
                                   style="
                                       min-width:900px;
                                       width:max-content;
                                       white-space:nowrap;
                                       margin-bottom:0;
                                   ">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>Description</th>
                                        <th>Quantity</th>
                                        <th>Unit</th>
                                        <th>Price</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                    `;

                    $.each(res.items, function(index, item) {

                        html += `
                            <tr>
                                <td>${index + 1}</td>

                                <td>
                                    ${item.product_name || item.product_id || ''}
                                </td>

                                <td>
                                    ${item.product_description || ''}
                                </td>

                                <td>
                                    ${item.order_quantity || 0}
                                </td>

                                <td>
                                    ${item.unit_abbr || ''}
                                </td>

                                <td>
                                    ${item.unit_price || 0}
                                </td>

                                <td>
                                    ${item.total_amount || 0}
                                </td>
                            </tr>
                        `;

                    });

                    html += `
                                </tbody>
                            </table>

                        </div>
                    `;

                } else {

                    html = `
                        <div class="alert alert-info">
                            No items found for this invoice.
                        </div>
                    `;
                }

                row.find('.invoice_item_content').html(html);

            },

            error: function(xhr) {

                console.log(xhr.responseText);

                row.find('.invoice_item_content').html(
                    '<div class="alert alert-danger">' +
                    'Error loading invoice items' +
                    '</div>'
                );

            }

        });

    });

});
$(document).on('click', '#collapseInvoiceAll', function() {

    $('.view_invoice_items').each(function() {

        let invoice_id = $(this).data('id');

        let row = $('#invoice_items_' + invoice_id);

        row.hide();

        removeOpenedInvoiceItem(invoice_id);

    });

});

</script>



	

