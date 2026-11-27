<?php $user = $this->session->userdata('user_id'); ?>

<!-- Filter Panel -->
<div class="x_panel">
  <div class="x_content">
    <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Reports/get_grn_report" autocomplete="off" enctype="multipart/form-data">
      
      <!-- Row 1 Filters -->
      <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12 form-group">
          <label for="from_date">Date From</label>
          <input type="date" id="from_date" name="from_date" class="form-control" value="<?php echo $from; ?>"/>
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12 form-group">
          <label for="to_date">Date To</label>
          <input type="date" id="to_date" name="to_date" class="form-control" value="<?php echo $to; ?>"/>
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12 form-group">
          <label for="supplier_id">Supplier</label>
          <select name="supplier_id" id="supplier_id" class="form-control select2">
            <option value="">- Select -</option>
            <?php foreach($supplier_records as $g) { ?>
              <option value="<?php echo $g->supplier_id; ?>" <?php if(isset($supplier_id) && $supplier_id == $g->supplier_id) echo 'selected'; ?>>
                <?php echo $g->supplier_code.' - '.$g->supplier_name; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12 form-group">
          <label for="brand_id">Brand</label>
          <select name="brand_id" id="brand_id" class="form-control select2">
            <option value="">- Select -</option>
            <?php if(!empty($all_brands)) { foreach($all_brands as $b) { ?>
              <option value="<?php echo $b->brand_id ?? $b->brand_name; ?>" <?php if(isset($brand_id) && $brand_id == ($b->brand_id ?? $b->brand_name)) echo 'selected'; ?>>
                <?php echo $b->brand_name; ?>
              </option>
            <?php } } ?>
          </select>
        </div>
      </div>

      <!-- Row 2 Filters -->
      <div class="row" style="margin-top: 5px;">
        <div class="col-md-3 col-sm-6 col-xs-12 form-group">
          <label for="item_id">Item</label>
          <select name="item_id" id="item_id" class="form-control select2">
            <option value="">- Select -</option>
            <?php foreach ($items as $item) { ?>
              <option value="<?php echo $item->item_id; ?>"
                <?php if (!empty($item_id) && $item_id == $item->item_id) echo 'selected'; ?>>
                <?php echo $item->item_code . ' - ' . $item->item_description; ?>
              </option>
            <?php } ?>
          </select>
        </div>

      

        <div class="col-md-6 col-sm-12 col-xs-12 form-group" style="margin-top: 24px;">
          <button type="submit" class="btn btn-primary">
            <i class="fa fa-search"></i> GO
          </button>
          <button type="button" class="btn btn-default" onclick="printGRNReport()">
            <i class="fa fa-print"></i> Print
          </button>
          <button type="button" class="btn btn-success" onclick="exportExcelGRNReport()">
            <i class="fa fa-file-excel-o"></i> Excel
          </button>
          <a href="<?php echo base_url().'index.php/Reports/get_grn_report'; ?>" class="btn btn-link" style="text-decoration: none;">Reset Filters</a>
        </div>
      </div>

    </form>
  </div>
</div>

<!-- Data Table Panel -->
<div class="x_panel">
  <div class="x_content">
    <div class="table-responsive">
      <table id="basic-btn" class="table table-striped table-bordered nowrap" style="width:100%">
        <thead>
          <tr>
            <th style="width:30px;"></th>
            <th class="text-center" style="width: 50px;">Sr. No</th>
            <th>GRN Code</th>
            <th>GRN Date</th>
           <th>Supplier</th>
<th class="text-center">CCY</th>
<th class="text-right">Grand Total</th>
<th class="text-right">Rate</th>
<th class="text-right">Amount (AED)</th>
<th>Created By</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($records)): ?>
            <?php $i=1; foreach($records as $row) :?>
              <!-- Main Row -->
              <tr>
                <td class="text-center">
                  <button type="button" class="btn btn-xs btn-default toggle-items" data-target="#items-row-<?php echo $row->grn_id; ?>">
                    <i class="fa fa-plus"></i>
                  </button>
                </td>
                <td class="text-center"><?php echo $i++; ?></td>
                <td>
                  <a target="_blank" href="<?php echo base_url().'index.php/Purchase/print_grn/'.$row->grn_id.'/1';?>">
                    <b><?php echo $row->grn_code; ?></b>
                  </a>
                </td>
                <td><?php echo date('d-M-Y', strtotime($row->grn_date)); ?></td>
               <td><?php echo $row->supplier_name; ?></td>

<!-- Original Currency -->
<td class="text-center">
    <?php
    echo !empty($row->currency)
        ? strtoupper($row->currency)
        : 'AED';
    ?>
</td>

<!-- Original GRN Amount -->
<td class="text-right">
    <?php echo number_format((float)$row->grand_total, 2); ?>
</td>

<!-- Conversion Rate -->
<td class="text-right">
    <?php
    $rate = !empty($row->currency_rate)
        ? (float)$row->currency_rate
        : 1;

    echo number_format($rate, 4);
    ?>
</td>

<!-- AED Amount -->
<td class="text-right">
    <?php
    $aed_total = !empty($row->converted_total)
        ? (float)$row->converted_total
        : (float)$row->grand_total;

    echo number_format($aed_total, 2);
    ?>
</td>

<td><?php echo $row->grn_created_by; ?></td>
                <td class="text-center">
                  <button type="button" class="btn btn-xs btn-info toggle-items" data-target="#items-row-<?php echo $row->grn_id; ?>">
                    <i class="fa fa-list"></i> View Items
                  </button>
                </td>
              </tr>

              <!-- Expandable Detail Sub-Row with Serial Numbers -->
              <tr id="items-row-<?php echo $row->grn_id; ?>" class="item-detail-row" style="display: none; background-color: #f9f9f9;">
                <td></td>
                <td colspan="10">
                  <div style="padding: 10px;">
                    <table class="table table-sm table-bordered" style="background: #fff; margin-bottom:0;">
                      <thead>
                        <tr class="bg-primary" style="color:#fff;">
                          <th>Item Code</th>
                          <th>Description</th>
                          
                          <th class="text-center">Rec Qty</th>
                          <th class="text-right">Price</th>
                          <th class="text-right">Total</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                          if (!empty($row->item_details)) {
                              $itemsList = explode(';;', $row->item_details);
                              foreach ($itemsList as $itemStr) {
                                  $itemData = explode('||', $itemStr);
                                  $code    = $itemData[0] ?? '';
                                  $desc    = $itemData[1] ?? '';
                                  $ordQty  = (float)($itemData[2] ?? 0);
                                  $recQty  = (float)($itemData[3] ?? 0);
                                  $price   = (float)($itemData[4] ?? 0);
                                  $total   = (float)($itemData[5] ?? 0);
                        ?>
                          <tr>
                            <td><strong><?php echo $code; ?></strong></td>
                            <td><?php echo $desc; ?></td>
                            
                            <td class="text-center text-success"><strong><?php echo $recQty; ?></strong></td>
                            <td class="text-right"><?php echo number_format($price, 2); ?></td>
                            <td class="text-right"><?php echo number_format($total, 2); ?></td>
                            
                          </tr>
                        <?php 
                              }
                          } else { 
                        ?>
                          <tr><td colspan="10" class="text-center">No item details available.</td></tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  $(document).ready(function() {
    $('.select2').select2({
      placeholder: "- Select -",
      allowClear: true,
      width: '100%'
    });

    $('.toggle-items').on('click', function() {
      var targetId = $(this).data('target');
      var $targetRow = $(targetId);
      var $icon = $(this).find('i');

      $targetRow.toggle();

      if ($icon.hasClass('fa-plus')) {
        $icon.removeClass('fa-plus').addClass('fa-minus');
      } else if ($icon.hasClass('fa-minus')) {
        $icon.removeClass('fa-minus').addClass('fa-plus');
      }
    });
  });

  function printGRNReport() {
    const fromDate   = document.getElementById('from_date').value;
    const toDate     = document.getElementById('to_date').value;
    const supplierId = document.getElementById('supplier_id').value;
    const brandId    = document.getElementById('brand_id').value;
    const itemId    = document.getElementById('item_id').value;
   

    const baseUrl = "<?php echo base_url().'index.php/Reports/print_grn_report'; ?>";
    const params = new URLSearchParams({
      from_date:   fromDate,
      to_date:     toDate,
      supplier_id: supplierId,
      brand_id:    brandId,
      item_id:    itemId,
      
    });

    window.open(`${baseUrl}?${params.toString()}`, '_blank');
  }

  function exportExcelGRNReport() {
    const fromDate   = document.getElementById('from_date').value;
    const toDate     = document.getElementById('to_date').value;
    const supplierId = document.getElementById('supplier_id').value;
    const brandId    = document.getElementById('brand_id').value;
    const itemId    = document.getElementById('item_id').value;
    
    const baseUrl = "<?php echo base_url().'index.php/Reports/export_grn_report_excel'; ?>";
    const params = new URLSearchParams({
      from_date:   fromDate,
      to_date:     toDate,
      supplier_id: supplierId,
      brand_id:    brandId,
      item_id:    itemId,
     
    });

    window.location.href = `${baseUrl}?${params.toString()}`;
  }
</script>