<style>
    #datatable-responsive {
        width: 100% !important;
        table-layout: fixed;
    }

    #datatable-responsive th,
    #datatable-responsive td {
        white-space: normal !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
        vertical-align: middle !important;
        padding: 6px 8px !important;
        line-height: 1.3 !important;
    }

    /* Column 1: Row Number (#) */
    #datatable-responsive th:nth-child(1),
    #datatable-responsive td:nth-child(1) {
        width: 4%;
        text-align: center;
    }

    /* Column 2: Enquiry Code */
    #datatable-responsive th:nth-child(2),
    #datatable-responsive td:nth-child(2) {
        width: 14% !important;
        min-width: 110px !important;
    }

    /* Column 3: Project */
    #datatable-responsive th:nth-child(3),
    #datatable-responsive td:nth-child(3) {
        width: 18% !important;
    }

    /* Column 4: Project Subject */
    #datatable-responsive th:nth-child(4),
    #datatable-responsive td:nth-child(4) {
        width: 22% !important;
    }

    /* Column 5: Customer */
    #datatable-responsive th:nth-child(5),
    #datatable-responsive td:nth-child(5) {
        width: 20% !important;
    }

    /* Column 6: Enquiry Status */
    #datatable-responsive th:nth-child(6),
    #datatable-responsive td:nth-child(6) {
        width: 14% !important;
    }

    /* Column 7: Action Dropdown */
    #datatable-responsive th:nth-child(7),
    #datatable-responsive td:nth-child(7) {
        width: 8% !important;
        min-width: 80px !important;
        text-align: center !important;
        white-space: nowrap !important;
    }

    /* Dropdown UI Styling */
    .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: #333 !important;
        background-color: #fff !important;
        border: 1px solid #ccc !important;
        padding: 3px 8px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: #333 !important;
        margin-left: 3px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 100px !important;
        padding: 4px 0 !important;
    }

    .action-dropdown .dropdown-menu li a {
        color: #333 !important;
        padding: 5px 12px !important;
        font-size: 12px !important;
        display: block;
        white-space: nowrap;
    }

    .action-dropdown .dropdown-menu li a i {
        color: #555 !important;
        width: 16px !important;
        margin-right: 5px !important;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: #111 !important;
        background-color: #f5f5f5 !important;
    }
</style>

<?php
$page_name = $this->uri->segment(1) . '/' . $this->uri->segment(2);
$user = $this->session->userdata('user_id');
?>

<div class="x_panel">
  <div class="x_content">
    <div class="row">
      <div class="col-sm-12">
        <div class="table-responsive">
          <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
            <thead>
              <tr style="background-color:#2A3F54; color:#ffffff;">
                <th>Sl NO</th>
                <th>Enq Code</th>
                <th>Project</th>
                <th>Project Subject</th>
                <th>Customer</th>
                <th>Enquiry Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($all_enquiries)) {
                $i = 1;
                foreach ($all_enquiries as $enquiry) { ?>
                  <tr>
                    <td><?= $i++; ?></td>
                    <td>
                      <a href="<?= base_url('index.php/CRM/view_enquiry/' . $enquiry->enquiry_id . '/view'); ?>">
                        <?= $enquiry->enquiry_code; ?><br><small class="text-muted"><?= $enquiry->enquiry_date; ?></small>
                      </a>
                    </td>
                    <td><?= $enquiry->project_name; ?></td>
                    <td><?= $enquiry->project_subject; ?></td>
                    <td><?= $enquiry->customer_name; ?></td>
                    <td>
                      <?php
                      if ($enquiry->enquiry_status == 2) {
                        if ($enquiry->survey_status == 2) {
                          echo "Site Survey Completed";
                        } elseif ($enquiry->survey_status == 1) {
                          echo ($enquiry->re_survey_status == 1) ? "Site Survey Rescheduled" : "Site Survey Scheduled";
                        } else {
                          echo "Under Site Survey";
                        }
                      } elseif ($enquiry->enquiry_status == 3 || $enquiry->enquiry_status == 4) {
                        echo "Estimation";
                      } elseif ($enquiry->enquiry_status == 5 || $enquiry->enquiry_status == 6) {
                        echo "Quotation";
                      } elseif ($enquiry->enquiry_status == 7 || $enquiry->enquiry_status == 8) {
                        echo "Sales Order";
                      } elseif ($enquiry->enquiry_status == 9) {
                        echo "Invoice";
                      } else {
                        echo "Under Site Survey";
                      }
                      ?>
                    </td>
                    <td class="action-column">
                      <div class="dropdown action-dropdown">
                        <button class="btn btn-default btn-xs dropdown-toggle" type="button" data-toggle="dropdown">
                          Actions <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-right">
                          <?php if (has_view_access($user, $page_name)) { ?>
                            <li>
                              <a target="_blank" href="<?= base_url('index.php/CRM/view_enquiry/' . $enquiry->enquiry_id. '/view'); ?>">
                                <i class="fa fa-eye"></i> View
                              </a>
                            </li>
                          <?php } ?>
                          
                          <?php if (has_access($user, $page_name, 'E')) { ?>
                            <li>
                              <a href="<?= base_url('index.php/CRM/view_enquiry/' . $enquiry->enquiry_id . '/edit'); ?>">
                                <i class="fa fa-pencil"></i> Edit
                              </a>
                            </li>
                          <?php } ?>
                        </ul>
                      </div>
                    </td>
                  </tr>
                <?php }
              } else { ?>
                <tr>
                  <td colspan="7" class="text-center text-muted">No enquiries found</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div><!-- /.table-responsive -->
      </div>
    </div>
  </div>
</div>