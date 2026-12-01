<style>
    table th,
    table td {
        color: black;
        font-size: 13px;
        vertical-align: middle !important;
    }

    h4 {
        color: black;
        font-weight: bold;
    }
</style>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_title">

            </div>
            <?php $this->load->view('crm/include/survey_report_filters', ['surveyor_label' => 'Technician', 'col' => ['date' => 9, 'branch' => 1, 'customer' => 3, 'surveyor' => 6, 'visit' => 13, 'payment' => 17], 'export_cols' => [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,21,22], 'report_title' => 'Survey Report']); ?>
            <div class="table-responsive">
                <table id="survey-report-table"
                    class="table table-striped table-bordered dt-responsive"
                    cellspacing="0" width="100%">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Branch</th>
                            <th>Enquiry Code</th>
                            <th>Customer</th>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Surveyor</th>
                            <th>Scheduled Date</th>
                            <th>Scheduled Hours</th>
                            <th>Actual Date</th>
                            <th>Actual Hours</th>
                            <th>Product Comments</th>
                            <th>Material Details</th>
                            <th>Visit Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Payment Remark</th>
                            <th>Comments</th>
                            <th>Files</th>
                            <th>Created By</th>
                            <th>Updated On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($survey_list)): ?>
                            <?php $i = 1;
                            foreach ($survey_list as $survey): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $survey['branch_name'] ?></td>
                                    <td><?= $survey['enquiry_code'] ?></td>
                                    <td><?= htmlspecialchars((string)($survey['customer_name'] ?? '')) ?></td>
                                    <td><?= $survey['project_name'] ?></td>
                                    <td><?= $survey['enquiry_category'] ?></td>
                                    <td><?= $survey['surveyor'] ?></td>
                                    <td><?= $survey['scheduled_date'] ?></td>
                                    <td><?= $survey['scheduled_hours'] ?></td>
                                    <td><?= $survey['actual_date'] ?></td>
                                    <td><?= $survey['actual_hours'] ?></td>
                                    <td><?= nl2br(htmlspecialchars((string)($survey['survey_comments'] ?? ''))) ?></td>
                                    <td><?= nl2br(htmlspecialchars((string)($survey['material_details'] ?? ''))) ?></td>
                                    <td><?= htmlspecialchars((string)($survey['visit_type'] ?? '')) ?></td>
                                    <td><?= $survey['visit_start_date'] ?></td>
                                    <td><?= $survey['visit_end_date'] ?></td>
                                    <td><?= htmlspecialchars((string)($survey['technician_status'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string)($survey['payment_status'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string)($survey['payment_remark'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string)($survey['technician_comments'] ?? '')) ?></td>
                                    <td>
                                        <?php if (!empty($survey['file_names'])): ?>
                                            <?php foreach (explode(',', $survey['file_names']) as $file): ?>
                                                <a href="<?= base_url('public/survey_files/' . trim($file)) ?>" target="_blank" class="badge badge-info">
                                                    <?= $file ?>
                                                </a><br>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted">No Files</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $survey['preparedby'] ?></td>
                                    <td><?= $survey['updated_on'] ?></td>
                                    <td>
                                        <?php if ($survey['survey_active'] == 1 && !$survey['has_estimation']): ?>
                                            <a href="<?= base_url('index.php/CRM/list_site_survey?enquiry=' . (int) $survey['enquiry_id']) ?>"
                                                class="btn btn-sm btn-warning" title="Edit"><i class="fa fa-pencil"></i> Edit</a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('index.php/Document_controller/print_survey/' . $survey['survey_id'] . '/' . $survey['enquiry_id']) ?>"
                                            class="btn btn-sm btn-primary">print</a>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>