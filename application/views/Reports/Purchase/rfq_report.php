<?php 
	$user = $this->session->userdata('user_id');
?>
   <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Reports/get_rfq_report" autocomplete="off" enctype="multipart/form-data">
	
          <!-- page content -->
          <div class="form-group" role="main">
          <div class="">
            <div class="page-title"></div>
            <div class="clearfix"></div>

            <div class="x_content">



              <div class="well" style="overflow: auto">

    <!-- Row 1 -->
    <div class="col-md-12">

        <!-- Date From -->
        <label class="control-label col-md-1 col-sm-3 col-xs-3">
            Date From:
        </label>
        <div class="col-md-2">
            <input type="date"
                   name="from_date"
                   class="form-control"
                   value="<?php echo $from; ?>"/>
        </div>

        <!-- Date To -->
        <label class="control-label col-md-1 col-sm-3 col-xs-3">
            Date To:
        </label>
        <div class="col-md-2">
            <input type="date"
                   name="to_date"
                   class="form-control"
                   value="<?php echo $to; ?>"/>
        </div>

        <!-- Supplier -->
        <label class="control-label col-md-1 col-sm-3 col-xs-3">
            Supplier:
        </label>
        <div class="col-md-2">
            <select name="supplier_id"
                    id="supplier_id"
                    class="form-control select2"
                    tabindex="2">

                <option value="">-select-</option>

                <?php foreach($supplier_records as $g) { ?>
                    <option
                        value="<?php echo $g->supplier_id; ?>"
                        <?php if($supplier_id == $g->supplier_id) echo 'selected'; ?>>
                        <?php echo $g->supplier_code.' '.$g->supplier_name; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

    </div>


    <!-- Row 2 -->
    <div class="col-md-12" style="margin-top:10px;">

        <!-- Brand -->
        <label class="control-label col-md-1 col-sm-3 col-xs-3">
            Brand:
        </label>

        <div class="col-md-2">
            <select name="brand_id"
                    id="brand_id"
                    class="form-control select2">

                <option value="">-select-</option>

                <?php foreach($all_brands as $b) { ?>
                    <option
                        value="<?php echo $b->brand_id; ?>"
                        <?php if(isset($brand_id) && $brand_id == $b->brand_id) echo 'selected'; ?>>
                        <?php echo $b->brand_name; ?>
                    </option>
                <?php } ?>

            </select>
        </div>


        <!-- Product -->
        <label class="control-label col-md-1 col-sm-3 col-xs-3">
            Product:
        </label>

        <div class="col-md-2">
            <select name="product_id"
                    id="product_id"
                    class="form-control select2">

                <option value="">-select-</option>

                <?php foreach($item_details as $p) { ?>
                    <option
                        value="<?php echo $p->item_id; ?>"
                        <?php if(isset($product_id) && $product_id == $p->item_id) echo 'selected'; ?>>
                        <?php echo $p->item_code.' '.$p->item_name; ?>
                    </option>
                <?php } ?>

            </select>
        </div>


        <!-- Go Button -->
        <div class="col-md-2">
            <button type="submit" class="btn btn-success">
                Go
            </button>

            <a href="javascript:void(0);"
               class="btn btn-success"
               onclick="printRFQReport(event)">
                Print
            </a>

            <a href="javascript:void(0);"
   class="btn btn-success"
   onclick="exportRFQReport(event)">
    Export
</a>
        </div>

    </div>

</div>


            <div class="dt-responsive table-responsive">
              <table id="basic-btn" class="table table-striped table-bordered nowrap">
                <thead>
                  <tr>
										<th>Sr. No</th>
										<th>RFQ Code</th>
										<th>RFQ Date</th>
										<th>Supplier</th>
										<th>Created By</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $i=1; foreach($records as $row) :?>
                    <tr>
											<td><?php echo  $i; $i++;?></td>
											<td><a target='blank' title="RFQ Details" href="<?php echo base_url().'index.php/Purchase/edit_rfq/'.$row->rfq_id.'/'.$row->rev_version;?>"><?php echo $row->rfq_code; ?></a></td>
                      <td><?php echo date('d-M-Y',strtotime($row->rfq_date)); ?></td>
											<td><?php echo $row->supplier_name; ?></td>
											<td><?php echo $row->rfq_created_by; ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
									<th>Sr. No</th>
									<th>RFQ Code</th>
									<th>RFQ Date</th>
									
									<th>Supplier</th>
									
									<th>Created By</th>
                </tfoot>
              </table>
            </div>
           
            <!--  -->
              </div>
            </div>
            
          </div>
        </div>
       
      

        <!-- /page content -->
</form>
<script>
function printRFQReport(event) {

    if (event) {
        event.preventDefault();
    }

    var form = document.createElement('form');

    form.method = 'POST';
    form.action = "<?= base_url('index.php/Reports/print_rfq_report'); ?>";
    form.target = '_blank';

    var fields = [
        'from_date',
        'to_date',
        'supplier_id',
        'created_by',
        'brand_id',
        'product_id'
    ];

    fields.forEach(function(fieldName) {

        var input = document.createElement('input');

        input.type = 'hidden';
        input.name = fieldName;

        var field = document.querySelector('[name="' + fieldName + '"]');

        if (field) {
            input.value = field.value;
        }

        form.appendChild(input);
    });

    document.body.appendChild(form);

    form.submit();

    document.body.removeChild(form);

    return false;
}


function exportRFQReport(event)
{
    if (event) {
        event.preventDefault();
    }

    var form = $('<form>', {
        method: 'POST',
        action: '<?= base_url("index.php/Reports/export_rfq_report"); ?>'
    });

    var fields = [
        'from_date',
        'to_date',
        'supplier_id',
        'created_by',
        'brand_id',
        'product_id'
    ];

    $.each(fields, function(index, fieldName) {

        var field = $('[name="' + fieldName + '"]');

        if (field.length) {
            $('<input>', {
                type: 'hidden',
                name: fieldName,
                value: field.val()
            }).appendTo(form);
        }

    });

    $('body').append(form);

    form.submit();
}
$(document).ready(function () {
    $('.select2').select2({
        placeholder: '-select-',
        allowClear: true,
        width: '100%'
    });
});
</script>