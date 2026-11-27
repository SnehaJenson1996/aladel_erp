<?php
$page_name = $this->uri->segment(1) . '/' . $this->uri->segment(2);
$user = $this->session->userdata('user_id');
?>

<style>
  body {
    font-family: "Franklin Gothic Book", "Franklin Gothic Medium", Arial, sans-serif;
    font-size: 13px;
  }

  #datatable {
    width: 100% !important;
    table-layout: fixed;
  }

  #datatable th,
  #datatable td {
    padding: 5px 8px !important;
    vertical-align: middle !important;
    white-space: normal !important;
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  /* Column 1: Row Number (#) */
  #datatable th:nth-child(1),
  #datatable td:nth-child(1) {
    width: 4%;
    text-align: center;
  }

  /* Column 2: Order Code */
  #datatable th:nth-child(2),
  #datatable td:nth-child(2) {
    width: 15% !important;
    min-width: 110px !important;
  }

  /* Column 3: Quotation Code */
  #datatable th:nth-child(3),
  #datatable td:nth-child(3) {
    width: 15% !important;
  }

  /* Column 4: Enquiry Code */
  #datatable th:nth-child(4),
  #datatable td:nth-child(4) {
    width: 15% !important;
  }

  /* Column 5: Customer */
  #datatable th:nth-child(5),
  #datatable td:nth-child(5) {
    width: 25% !important;
  }

  /* Column 6: Grand Total */
  #datatable th:nth-child(6),
  #datatable td:nth-child(6) {
    width: 12% !important;
    text-align: right !important;
  }

  /* Column 7: Status */
  #datatable th:nth-child(7),
  #datatable td:nth-child(7) {
    width: 6% !important;
    text-align: center !important;
  }

  /* Column 8: Action */
  #datatable th:nth-child(8),
  #datatable td:nth-child(8) {
    width: 8% !important;
    min-width: 80px !important;
    text-align: center !important;
    white-space: nowrap !important;
  }

  .action-dropdown {
    display: inline-block;
    margin: 0 !important;
  }

  .action-dropdown .dropdown-toggle {
    color: black !important;
    background-color: white !important;
    border: 1px solid #ccc !important;
    padding: 2px 6px !important;
    font-size: 11px !important;
    line-height: 1.2 !important;
  }

  .action-dropdown .dropdown-toggle .caret {
    border-top-color: black !important;
    margin-left: 3px !important;
  }

  .action-dropdown .dropdown-menu {
    min-width: 160px !important;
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
    margin-right: 4px;
    text-align: center;
  }

  .action-dropdown .dropdown-menu li a:hover {
    color: black !important;
    background-color: #f5f5f5 !important;
  }
</style>

<div class="x_panel">
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong><i class="fa fa-check-circle"></i></strong>
      <?= $this->session->flashdata('success'); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong><i class="fa fa-exclamation-circle"></i></strong>
      <?= $this->session->flashdata('error'); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <div class="x_content">
    <div class="row">
      <div class="col-sm-12">
        <div class="card-box table-responsive">
          <table id="datatable" class="table table-striped table-bordered" style="width:100%">
            <thead>
              <tr style="background-color:#2A3F54; color:#ffffff;">
                <th>#</th>
                <th>Order Code</th>
                <th>Quotation Code</th>
                <th>Enquiry Code</th>
                <th>Customer</th>
                <th class="text-right">Grand Total</th>
                <th class="text-center">Status</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($active_sales_orders as $sales_order) { ?>
                <tr>
                  <td><?= $i; ?></td>
                  <td>
                    <a href="<?= base_url('index.php/Sales/view_sales_order/' . $sales_order['so_id']); ?>" title="view">
                      <?= $sales_order['so_code'] ?><br>
                      <small class="text-muted"><?= date('d-M-Y', strtotime($sales_order['so_date'])) ?></small>
                    </a>
                  </td>
                  <td>
                    <a href="<?= base_url('index.php/Sales/view_quotation/' . $sales_order['qtn_id']); ?>" title="view">
                      <?= $sales_order['quotation_code'] ?>
                    </a>
                  </td>
                  <td>
                    <a href="<?= base_url('index.php/CRM/view_enquiry/' . $sales_order['enquiry_id']); ?>" title="view">
                      <?= $sales_order['enquiry_code'] ?>
                    </a>
                  </td>
                  <td><?= $sales_order['customer_name'] ?></td>
                  <td class="text-right">
                    <?= number_format((float)$sales_order['grand_total'], 2) ?>
                  </td>
                  <td class="text-center">
                    <?= $sales_order['active'] >= 0 ? 'Active' : 'Cancelled'; ?>
                  </td>
                  <td class="action-column text-center">
                    <div class="dropdown action-dropdown">
                      <button class="btn btn-default btn-xs dropdown-toggle" type="button" data-toggle="dropdown">
                        Actions <span class="caret"></span>
                      </button>

                      <ul class="dropdown-menu dropdown-menu-right">
                        <?php if (has_access($user, $page_name, 'E')) { ?>
                          <li>
                            <a href="<?= base_url('index.php/Sales/edit_sales_order/' . $sales_order['so_id']); ?>">
                              <i class="fa fa-pencil"></i> Edit
                            </a>
                          </li>
                        <?php } ?>

                        <?php if (has_view_access($user, $page_name)) { ?>
                          <li>
                            <a target="_blank" href="<?= base_url('index.php/Document_controller/print_sales_order/' . $sales_order['so_id'] . '/' . $sales_order['enquiry_id']); ?>">
                              <i class="fa fa-print"></i> Sales Order
                            </a>
                          </li>

                          <li>
                            <a target="_blank" href="<?= base_url('index.php/Document_controller/print_proforma_invoice/' . $sales_order['so_id'] . '/' . $sales_order['enquiry_id']); ?>">
                              <i class="fa fa-file-text-o"></i> Proforma Invoice
                            </a>
                          </li>
                        <?php } ?>
                      </ul>
                    </div>
                  </td>
                </tr>
              <?php $i++;
              } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function delete_estimation(estimation_id, enquiry_id) {
    $.ajax({
      url: '<?= base_url("index.php/Sales/delete_estimation_by_id") ?>',
      type: 'POST',
      data: {
        estimation_id: estimation_id,
        enquiry_id: enquiry_id
      },
      success: function(response) {
        if (response) {
          alert("Record deleted!");
          window.location.href = window.location.pathname;
        } else {
          alert("Something went wrong!");
        }
      }
    });
  }
</script>