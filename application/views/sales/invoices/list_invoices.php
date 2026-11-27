<?php
$page_name = $this->uri->segment(1) . '/' . $this->uri->segment(2);
$user = $this->session->userdata('user_id');
?>
<style>
  body {
    font-family: "Franklin Gothic Book", "Franklin Gothic Medium", Arial, sans-serif;
    font-size: 13px;

    /* Sales Return Action Dropdown */
.sales-return-actions li a {
    padding: 8px 15px;
    font-size: 13px;
}

.sales-return-actions li a i {
    font-size: 14px;
    width: 20px;
    margin-right: 7px;
    vertical-align: middle;
}

/* Gap between menu items */
.sales-return-actions li + li {
    margin-top: 5px;
}
  }

  #datatable th,
  #datatable td,
  #datatable-direct th,
  #datatable-direct td,
  #datatable-responsive th,
  #datatable-responsive td {
      padding: 4px 6px !important;
      vertical-align: middle;
      line-height: 1.2 !important;
  }

  .action-dropdown {
      display: inline-block;
      margin: 0 !important;
  }

  .action-dropdown .dropdown-toggle {
      color: black !important;
      background-color: white !important;
      border: 1px solid #ccc !important;
      padding: 2px 5px !important;
      font-size: 11px !important;
      line-height: 1.2 !important;
  }

  .action-dropdown .dropdown-toggle .caret {
      border-top-color: black !important;
      margin-left: 2px !important;
  }

  .action-dropdown .dropdown-menu {
      min-width: 120px !important;
      padding: 3px 0 !important;
  }

  .action-dropdown .dropdown-menu li a {
      color: black !important;
      padding: 5px 10px !important;
      font-size: 12px !important;
      display: block;
      white-space: nowrap;
  }

  .action-dropdown .dropdown-menu li a i {
      color: black !important;
      width: 16px;
      margin-right: 3px;
      text-align: center;
  }

  .action-dropdown .dropdown-menu li a:hover {
      color: black !important;
      background-color: #f5f5f5 !important;
  }

  .action-column {
      text-align: center;
      white-space: nowrap;
  }
</style>
<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade in">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <?= $this->session->flashdata('success'); ?>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade in">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <?= $this->session->flashdata('error'); ?>
        </div>
      <?php endif; ?>
      <div class="x_content">



        <ul class="nav nav-tabs bar_tabs" id="myTab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="active-tab" data-toggle="tab" href="#active" role="tab" aria-controls="active" aria-selected="true">Active</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="direct-tab" data-toggle="tab" href="#direct" role="tab" aria-controls="direct" aria-selected="false">Direct Invoices</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="cancel-tab" data-toggle="tab" href="#cancel" role="tab" aria-controls="cancel" aria-selected="false">Cancel</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="sales-return-tab" data-toggle="tab" href="#sales-return" role="tab" aria-controls="sales-return" aria-selected="false">Sales Return</a>
          </li>

        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="active" role="tabpanel" aria-labelledby="active-tab">
            <table id="datatable" class="table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Invoice Code</th>
                  <th>Customer</th>
                  <th>Delivery Challan Code</th>
                  <th>Sales Order Code</th>
                  <th>Enquiry code</th>
                  <th>Grand Total</th>
                  <!-- <th>Status</th> -->
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1;
                foreach ($active_invoice_list as $invoice) { ?>
                  <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td>
                      <a href="<?php echo base_url() . 'index.php/Sales/edit_invoice/' . $invoice['invoice_id'] ?>">
                        <?php echo $invoice['invoice_code']; ?><br>
                        <?php echo date('d-M-Y', strtotime($invoice['invoice_date'])); ?>
                      </a>
                    </td>
                    <td>
    <?= !empty($invoice['customer_name'])
        ? $invoice['customer_name']
        : '--'; ?>
</td>


                    <td><?php echo $invoice['delivery_code']; ?></td>
                    <td><?php echo $invoice['so_code']; ?></td>
                    <td><?php echo $invoice['enquiry_code']; ?></td>
                    <td><?php echo number_format($invoice['grand_total'], 2, '.', ''); ?></td>
                    <!-- <td><?php echo $invoice['invoice_status']; ?></td> -->

                    <td class="action-column">
                      <div class="dropdown action-dropdown">

                          <button class="btn btn-default btn-xs dropdown-toggle"
                                  type="button"
                                  data-toggle="dropdown"
                                  aria-haspopup="true"
                                  aria-expanded="false">
                              Actions <span class="caret"></span>
                          </button>

                          <ul class="dropdown-menu dropdown-menu-right">

                              <?php if (has_view_access($user, $page_name)) { ?>

                              <li>
    <a href="<?= base_url('index.php/Sales/edit_invoice/' . $invoice['invoice_id']); ?>">
        <i class="fa fa-edit"></i> Edit
    </a>
</li>

                                  <li>
                                      <a target="_blank"
                                        href="<?php echo base_url() . 'index.php/Document_controller/print_invoice/' . $invoice['invoice_id'] . '/' . $invoice['enquiry_id'] ?>">
                                          <i class="fa fa-print"></i> Print
                                      </a>
                                  </li>

                              <?php } ?>

                              <li>
                                  <a href="#"
                                    class="dropdown-item"
                                    data-action="sales_return"
                                    data-invoice-id="<?= $invoice['invoice_id']; ?>">
                                      <i class="fa fa-undo"></i> Sales Return
                                  </a>
                              </li>

                              <li>
                                  <a href="#"
                                    class="dropdown-item"
                                    data-action="cancel"
                                    data-invoice-id="<?= $invoice['invoice_id']; ?>">
                                      <i class="fa fa-times"></i> Cancel Invoice
                                  </a>
                              </li>

                          </ul>
                      </div>
                    </td>
                  </tr>
                <?php $i++;
                } ?>
              </tbody>
            </table>
          </div>
          <div class="tab-pane fade" id="direct" role="tabpanel" aria-labelledby="direct-tab">
            <table id="datatable-direct" class="table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Invoice Code</th>
                  <th>Customer</th>
                  <th>Grand Total</th>
                  <!-- <th>Status</th> -->
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1;
                foreach ($direct_invoices as $invoice): ?>
                  <tr>
                    <th scope="row"><?= $i++; ?></th>
                    <td>
                      <a href="<?php echo base_url() . 'index.php/Sales/edit_invoice/' . $invoice['invoice_id'] ?>">
                        <?= $invoice['invoice_code']; ?><br>
                        <?= date('d-M-Y', strtotime($invoice['invoice_date'])); ?>
                      </a>
                    </td>
                    <td><?= $invoice['customer_name']; ?> </td>
                    <td><?= number_format($invoice['grand_total'], 2, '.', ''); ?></td>
                    <!-- <td><?= $invoice['invoice_status']; ?> </td> -->

                    <td class="action-column">
                      <div class="dropdown action-dropdown">

                          <button class="btn btn-default btn-xs dropdown-toggle"
                                  type="button"
                                  data-toggle="dropdown"
                                  aria-haspopup="true"
                                  aria-expanded="false">
                              Actions <span class="caret"></span>
                          </button>

                          <ul class="dropdown-menu dropdown-menu-right">

                            <?php if (has_view_access($user, $page_name)) { ?>

                            <li>
    <a href="<?= base_url('index.php/Sales/edit_invoice/' . $invoice['invoice_id']); ?>">
        <i class="fa fa-edit"></i> Edit
    </a>
</li>
                              <li>
                                  <a target="_blank"
                                    href="<?= base_url("index.php/Document_controller/print_direct_invoice/" . $invoice['invoice_id']) ?>">
                                      <i class="fa fa-print"></i> Print
                                  </a>
                              </li>
                              <?php } ?>
                              <li>
                                  <a class="dropdown-item" href="#"
                                    data-action="sales_return"
                                    data-invoice-id="<?= $invoice['invoice_id'] ?>">
                                      <i class="fa fa-undo"></i> Sales Return
                                  </a>
                              </li>

                         
                              <li>
                                  <a class="dropdown-item" href="#"
                                    data-action="cancel"
                                    data-invoice-id="<?= $invoice['invoice_id'] ?>">
                                      <i class="fa fa-times"></i> Cancel Invoice
                                  </a>
                              </li>

                          </ul>
                      </div>
                  </td>

                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="tab-pane fade" id="cancel" role="tabpanel" aria-labelledby="cancel-tab">
            <table id="datatable-responsive" class="table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Invoice Code</th>
                  <th>Delivery Challan Code</th>
                  <th>Sales Order Code</th>
                  <th>Enquiry code</th>
                   <th>Customer</th>
                  <th>Grand Total</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1;
                foreach ($cancelled_invoices as $invoice): ?>
                  <tr>
                    <th scope="row"><?= $i++; ?></th>
                    <td><?= $invoice['invoice_code']; ?><br><?= date('d-M-Y', strtotime($invoice['invoice_date'])); ?></td>
                    <td><?= $invoice['delivery_code']; ?></td>
                    <td><?= $invoice['so_code']; ?></td>
                    <td><?= $invoice['enquiry_code']; ?></td>
 <td>
    <?= !empty($invoice['customer_name'])
        ? $invoice['customer_name']
        : '--'; ?>
</td>
                    <td><?= number_format($invoice['grand_total'], 2, '.', ''); ?></td>
                    <td><span class="badge badge-danger">Cancelled</span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="tab-pane fade" id="sales-return" role="tabpanel" aria-labelledby="sales-return-tab">

    <table id="salesReturnTable"
           class="table table-striped table-bordered"
           style="width:100%">

        <thead>
            <tr>
                <th>#</th>
                <th>Invoice Code</th>
                <th>Customer</th>
                <th>Delivery Challan Code</th>
                <th>Sales Order Code</th>
                <th>Enquiry Code</th>
                <th>Item</th>
<th>Return Qty</th>
<th>Reason</th>
                <th>Return Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php
            $i = 1;

            foreach ($sales_return_invoices as $invoice):
            ?>

                <tr>

                    <td><?= $i++; ?></td>

                    <td>
                        <?= $invoice['invoice_code']; ?>
                        <br>
                        <small>
                            <?= date('d-M-Y', strtotime($invoice['invoice_date'])); ?>
                        </small>
                    </td>

                    <td>
    <?= !empty($invoice['customer_name'])
        ? $invoice['customer_name']
        : '--'; ?>
</td>

                    <td>
                        <?= !empty($invoice['delivery_code'])
                            ? $invoice['delivery_code']
                            : '--'; ?>
                    </td>

                    <td>
                        <?= !empty($invoice['so_code'])
                            ? $invoice['so_code']
                            : '--'; ?>
                    </td>

                    <td>
                        <?= !empty($invoice['enquiry_code'])
                            ? $invoice['enquiry_code']
                            : '--'; ?>
                    </td>

                    <td><?= !empty($invoice['item_name']) ? $invoice['item_name'] : '--'; ?></td>

<td>
    <?= number_format((float)$invoice['return_quantity'], 2); ?>
</td>

<td>
    <?= !empty($invoice['reason']) ? $invoice['reason'] : '--'; ?>
</td>

                    <td>
                       <?= number_format((float)($invoice['return_grand_total'] ?? 0), 2, '.', ''); ?>
                    </td>

                    <td>
    <?php if ($invoice['return_status'] == 'Posted'): ?>
        <span class="badge badge-success">Posted</span>
    <?php else: ?>
        <span class="badge badge-warning">Draft</span>
    <?php endif; ?>
</td>

   <td class="action-column">
                      <div class="dropdown action-dropdown">

                          <button class="btn btn-default btn-xs dropdown-toggle"
                                  type="button"
                                  data-toggle="dropdown"
                                  aria-haspopup="true"
                                  aria-expanded="false">
                              Actions <span class="caret"></span>
                          </button>
        <ul class="dropdown-menu dropdown-menu-right sales-return-actions">

            <?php if (has_view_access($user, $page_name)) { ?>

                <li>
                    <a href="<?= base_url(
                        'index.php/Sales/edit_sales_return/' .
                        $invoice['sales_return_id']
                    ); ?>">

                        <?php if (($invoice['return_status'] ?? '') == 'Posted') { ?>

                            <i class="fa fa-eye"></i>
                            View

                        <?php } else { ?>

                            <i class="fa fa-edit"></i>
                                Edit

                        <?php } ?>

                    </a>
                </li>

                <li>
                    <a target="_blank"
                       href="<?= base_url(
                           'index.php/Sales/print_sales_return/' .
                           $invoice['sales_return_id']
                       ); ?>">

                        <i class="fa fa-print"></i>
                             Print

                    </a>
                </li>

            <?php } ?>

        </ul>

    </div>
</td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
  $('.dropdown-menu .dropdown-item').on('click', function(e) {
    e.preventDefault();

    let selected = $(this).data('action');
    let invoice_id = $(this).data('invoice-id');

    if (selected === "sales_return") {
      window.location.href = "<?php echo base_url('index.php/Sales/sales_return/'); ?>" + invoice_id;
    } else if (selected === "cancel") {
      if (confirm("Are you sure you want to cancel this invoice?")) {
        $.ajax({
          url: "<?php echo base_url('index.php/Sales/cancel_invoice'); ?>",
          type: "POST",
          data: {
            invoice_id: invoice_id
          }, // pass invoice id dynamically
          success: function(response) {
            alert("Invoice cancelled successfully!");
            // You can refresh table or redirect if needed
            location.reload();
          },
          error: function() {
            alert("Something went wrong while cancelling.");
          }
        });
      }
    }
  });

$(document).ready(function () {

    if (!$.fn.DataTable.isDataTable('#salesReturnTable')) {

        $('#salesReturnTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            searching: true,
            ordering: true,
            autoWidth: false,

            dom: 'Bfrtip',

            buttons: [

                // EXCEL
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i> Excel',
                    title: 'Sales Return Report',

                    exportOptions: {

                        // Exclude Action column
                        columns: ':not(:last-child)',

                        // Export records from ALL pages
                        modifier: {
                            page: 'all',
                            search: 'applied',
                            order: 'applied'
                        }
                    }
                },

                // PRINT
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> Print',
                    title: 'Sales Return Report',

                    exportOptions: {

                        // Exclude Action column
                        columns: ':not(:last-child)',

                        // Print records from ALL pages
                        modifier: {
                            page: 'all',
                            search: 'applied',
                            order: 'applied'
                        }
                    },

                    customize: function (win) {

                        $(win.document.body)
                            .css({
                                'background-color': '#fff',
                                'color': '#000'
                            });

                        $(win.document.body)
                            .find('table')
                            .css({
                                'width': '100%',
                                'background-color': '#fff',
                                'color': '#000',
                                'border-collapse': 'collapse'
                            });

                        $(win.document.body)
                            .find('table th, table td')
                            .css({
                                'background-color': '#fff',
                                'color': '#000',
                                'border': '1px solid #000',
                                'padding': '5px'
                            });

                        $(win.document.body)
                            .find('table tr')
                            .css({
                                'background-color': '#fff'
                            });
                    }
                }
            ],

            columnDefs: [
                {
                    targets: -1,
                    orderable: false,
                    searchable: false
                }
            ]
        });
    }

});
$(document).ready(function () {

    if (!$.fn.DataTable.isDataTable('#datatable-direct')) {

        $('#datatable-direct').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            searching: true,
            ordering: true,
            autoWidth: false,

            columnDefs: [
                {
                    targets: 4, // Action column
                    orderable: false,
                    searchable: false
                }
            ]
        });
    }

});
</script>