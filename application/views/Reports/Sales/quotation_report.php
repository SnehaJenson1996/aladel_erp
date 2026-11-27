<?php
$user = $this->session->userdata('user_id');
?>
<form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Reports/quotation_report" autocomplete="off" enctype="multipart/form-data">

	<div class="form-group" role="main">
		<div class="">
			<div class="page-title"></div>
			<div class="clearfix"></div>

			<div class="x_content">
				<div class="well" style="overflow: auto">
					
					<div class="row item form-group" style="margin-bottom: 15px;">
						<div class="col-md-3 col-sm-6 col-xs-12">
							<label class="control-label">Date From:</label>
							<input type="date" name="from_date" class="form-control" value="<?php echo $from_date; ?>" />
						</div>
						
						<div class="col-md-3 col-sm-6 col-xs-12">
							<label class="control-label">Date To:</label>
							<input type="date" name="to_date" class="form-control" value="<?php echo $to_date; ?>" />
						</div>

						<div class="col-md-3 col-sm-6 col-xs-12">
							<label class="control-label">Status:</label>
							<select name="status" id="status" class="form-control select2" tabindex="2">
								<option value='123'>All</option>
								<option value='1' <?php if ($status == 1) echo 'selected'; ?>>Approved</option>
								<option value='0' <?php if ($status == 0) echo 'selected'; ?>>Not Approved</option>
							</select>
						</div>

						<div class="col-md-3 col-sm-6 col-xs-12">
							<label class="control-label">Salesperson:</label>
							<select name="sales_person" id="sales_person" class="form-control select2" tabindex="2">
							<option value="">-- Select Salesperson --</option>

							<?php foreach ($all_users as $user) { ?>
								<option value="<?= $user->user_id ?>" <?= ($user->user_id == $sales_person) ? 'selected' : '' ?>>
									<?= htmlspecialchars($user->user_name) ?>
								</option>
							<?php } ?>

						</select>
							
						</div>
					</div>

					<div class="row item form-group">
						<div class="col-md-3 col-sm-6 col-xs-12">
							<label for="item_brand" class="control-label">Brand:</label>
							<select name="item_brand" id="item_brand" class="form-control select2" tabindex="1">
								<option value="">Select Brand</option>
								<?php foreach ($all_brands as $brand) { ?>
									<option value="<?= $brand->brand_id ?>" <?php if ($brand->brand_id == $brand_id) echo 'selected'; ?>>
										<?= htmlspecialchars($brand->brand_name, ENT_QUOTES, 'UTF-8'); ?>
									</option>
								<?php } ?>
							</select>
						</div>

						<div class="col-md-3 col-sm-6 col-xs-12">
							<label for="item_model" class="control-label">Item Name:</label>
							<select name="item_model" id="item_model" class="form-control select2" tabindex="2">
								<option value="">-- Select Item --</option>
								<?php if (!empty($item_details)) { 
									foreach ($item_details as $item) { ?>
										<option value="<?= $item->item_id ?>" <?php if ($item->item_id == $model_id) echo 'selected'; ?>>
											<?= htmlspecialchars($item->item_name . ' - ' . $item->brand_name, ENT_QUOTES, 'UTF-8'); ?>
										</option>
									<?php }
								} ?>
							</select>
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
							<label class="control-label d-block" style="visibility: hidden; display: block;">Actions</label>
							<button type="submit" class="btn btn-success">Go</button>
							<button type="button" class="btn btn-success" onclick="printQuoteReport()">
    Print
</button>

<button type="button" class="btn btn-info" onclick="exportExcelReport()">
    Excel
</button>
						</div>
					</div>

				</div>
			</div>
<input type="hidden" id="opened_items" name="opened_items">
			<?php if (isset($records)) { ?>
				<div class="dt-responsive table-responsive">
					<button type="button" class="btn btn-warning" id="expandAll">
    Expand All
</button>

<button type="button" class="btn btn-default" id="collapseAll">
    Collapse All
</button>
					<table id="basic-btn" class="table table-striped table-bordered nowrap">
						<thead>
							<tr>
								<th>Sl.no</th>
								<th>Quotation Code</th>
								<th>Date</th>
								<th>Customer</th>
								<th>Project Name</th>
								<th>Status</th>
								<th>Grand Total</th>
								<th>Created by</th>
								<!-- <th>Sales Person</th>
								<th>Last updated by</th> -->
								<th>Items</th>
							</tr>
						</thead>
						<tbody>

<?php 
$i=1;
foreach($records as $row)
{
?>

<tr>
    <td><?= $i++; ?></td>

    <td>
        <?= $row->quotation_code.'/Rev-'.$row->quotation_revision ?>
    </td>

    <td><?= $row->quotation_date ?></td>
    <td><?= $row->customer_name ?></td>
    <td><?= $row->project_name ?></td>
    <td>
        <?= $row->aproval==1?'Approved':'Not Approved' ?>
    </td>
    <td><?= $row->grand_total ?></td>
    <td><?= $row->created ?></td>
	<!-- <td><?= $row->created_by ?></td>
    <td><?= $row->last_updated ?></td> -->
	<td>
			<a href="javascript:void(0)"  class="btn btn-sm btn-info view_items" data-id="<?= $row->qtn_id ?>"title="View Items">
				<i class="fa fa-list"></i>
			</a>
		</td>
</tr>


<!-- ITEM SUB TABLE -->
<tr class="item_row" id="items_<?= $row->qtn_id ?>" style="display:none;">
    <td colspan="10">
        <div class="item_content">
            Loading...
        </div>
    </td>
</tr>
<?php } ?>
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


function printQuoteReport() {

    const form = document.createElement('form');

    form.method = 'POST';
    form.action = "<?= base_url('index.php/Reports/print_quotation_report') ?>";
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

    addField('from_date', $('input[name="from_date"]').val());
    addField('to_date', $('input[name="to_date"]').val());
    addField('status', $('select[name="status"]').val());
    addField('sales_person', $('select[name="sales_person"]').val());
    addField('item_brand', $('select[name="item_brand"]').val());
    addField('item_model', $('select[name="item_model"]').val());
    addField('customer', $('select[name="customer"]').val());
    addField('project', $('select[name="project"]').val());

    // =========================
    // INDIVIDUALLY OPENED ITEMS
    // =========================

    addField(
        'opened_items',
        $('#opened_items').val() || ''
    );

    // =========================
    // EXPAND ALL
    // =========================

    addField(
        'expand_all',
        $('#expandAll').data('expanded') === true ? '1' : '0'
    );

    console.log(
        'opened_items:',
        $('#opened_items').val()
    );

    console.log(
        'expand_all:',
        $('#expandAll').data('expanded') === true ? '1' : '0'
    );

    document.body.appendChild(form);

    form.submit();

    document.body.removeChild(form);
}


	function exportExcelReport() {
		const fromDate = document.querySelector('input[name="from_date"]').value;
		const toDate = document.querySelector('input[name="to_date"]').value;
		const status = document.querySelector('select[name="status"]').value;
		const sales_person = document.querySelector('select[name="sales_person"]').value;
		const customer = document.querySelector('select[name="customer"]').value;
		const opened_items = document.getElementById('opened_items').value;
		const brand = document.querySelector('select[name="item_brand"]').value;
		const model = document.querySelector('select[name="item_model"]').value;

		const baseUrl = "<?php echo base_url() . 'index.php/Reports/export_quotation_report'; ?>";
		const params = new URLSearchParams({
			from_date: fromDate,
			to_date: toDate,
			sales_person: sales_person,
			customer: customer,
			status: status,
			item_brand: brand,
			item_model: model,
			opened_items: opened_items
		});

		window.open(`${baseUrl}?${params.toString()}`, '_blank');
	}


	$(document).ready(function() {
		$('.select2').select2({
			placeholder: "-select-",
			allowClear: true,
			width: '100%'
		});
	});

	let openedItems = [];


function addOpenedItem(id) {

    let input = $('#opened_items');

    let opened = input.val()
        ? input.val().split(',')
        : [];

    id = String(id);

    if (!opened.includes(id)) {
        opened.push(id);
    }

    input.val(opened.join(','));

    console.log('Opened Items:', input.val());
}


function removeOpenedItem(id) {

    let input = $('#opened_items');

    let opened = input.val()
        ? input.val().split(',')
        : [];

    id = String(id);

    opened = opened.filter(function (item) {
        return item !== id;
    });

    input.val(opened.join(','));

    console.log('Opened Items:', input.val());
}

$(document).on('click', '.view_items', function () {

    let quotation_id = $(this).data('id');

    let brand = $('select[name="item_brand"]').val();
    let model = $('select[name="item_model"]').val();

    let row = $('#items_' + quotation_id);

    // If already visible, collapse
    if (row.is(':visible')) {

        row.hide();

        if (typeof removeOpenedItem === 'function') {
            removeOpenedItem(quotation_id);
        }

        return;
    }

    // Open row
    row.show();

    if (typeof addOpenedItem === 'function') {
        addOpenedItem(quotation_id);
    }

    // Load items
    $.ajax({

        url: "<?= base_url('index.php/Reports/get_quotation_items') ?>",

        type: "POST",

        data: {
            quotation_id: quotation_id,
            item_brand: brand,
            item_model: model
        },

        beforeSend: function () {
            row.find('.item_content').html(
                '<div style="text-align:center;">Loading...</div>'
            );
        },

        success: function (response) {
            row.find('.item_content').html(response);
        },

        error: function (xhr) {
            console.log(xhr.responseText);

            row.find('.item_content').html(
                '<div class="alert alert-danger">Error loading items</div>'
            );
        }

    });

});
// Expand All
$(document).on('click', '#expandAll', function (e) {

    e.preventDefault();

    // Mark Expand All as active
    $(this).data('expanded', true);

    $('.view_items').each(function () {

        let quotation_id = $(this).data('id');
        let row = $('#items_' + quotation_id);

        // Add quotation ID to opened_items
        addOpenedItem(quotation_id);

        // Show item row
        row.show();

        let brand = $('select[name="item_brand"]').val();
        let model = $('select[name="item_model"]').val();

        $.ajax({

            url: "<?= base_url('index.php/Reports/get_quotation_items') ?>",

            type: "POST",

            data: {
                quotation_id: quotation_id,
                item_brand: brand,
                item_model: model
            },

            beforeSend: function () {
                row.find('.item_content').html(
                    '<div style="text-align:center;">Loading...</div>'
                );
            },

            success: function (response) {
                row.find('.item_content').html(response);
            },

            error: function (xhr) {
                console.log(xhr.responseText);

                row.find('.item_content').html(
                    '<div class="alert alert-danger">Error loading items</div>'
                );
            }

        });

    });

});
$(document).on('click', '#collapseAll', function () {

    $('.view_items').each(function () {

        let quotation_id = $(this).data('id');
        let row = $("#items_" + quotation_id);

        if (row.is(':visible')) {
            row.hide();
            removeOpenedItem(quotation_id);
        }

    });

    $('#expandAll').data('expanded', false);
});
</script>