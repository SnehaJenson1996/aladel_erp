<style>

    #survey-report-table {
        width: 100% !important;
    }

    #survey-report-table th,
    #survey-report-table td {
        color: black;
        font-size: 13px;
        padding: 4px 6px !important;
        vertical-align: middle !important;
        line-height: 1.2 !important;
    }

    #survey-report-table thead th {
        position: sticky;
        top: 0;
        background-color: #343a40;
        color: white;
        z-index: 10;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.2);
    }

    #survey-report-table tbody tr:not(.child) > td:first-child,
    #survey-report-table thead th:first-child {
        text-align: center !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
    }

    #survey-report-table th:nth-child(2),
    #survey-report-table td:nth-child(2) {
        min-width: 170px !important;
        width: 17% !important;
    }

    #survey-report-table th:nth-child(3),
    #survey-report-table td:nth-child(3) {
        min-width: 120px !important;
        width: 12% !important;
    }

    #survey-report-table th:nth-child(4),
    #survey-report-table td:nth-child(4) {
        min-width: 170px !important;
        width: 17% !important;
    }

/*    
    #survey-report-table th:last-child,
    #survey-report-table td:last-child {
        width: 2% !important;
        min-width: 20px !important;
        text-align: center !important;
        white-space: nowrap !important;
    }

    #survey-report-table td .btn {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: black !important;
        padding: 2px 5px !important;
        margin: 0 !important;
        min-height: auto !important;
        line-height: 1 !important;
    }

    #survey-report-table td .btn:hover,
    #survey-report-table td .btn:focus {
        background: transparent !important;
        color: black !important;
    }

    #survey-report-table td .fa-print {
        font-size: 14px !important;
        color: black !important;
    }

    h4 {
        color: black;
        font-weight: bold;
    }

    #survey-report-table th:nth-child(4),
    #survey-report-table td:nth-child(4) {
        min-width: 200px !important;
    }

    #survey-report-table th:nth-child(11),
    #survey-report-table td:nth-child(11) {
        min-width: 250px !important;
    }

    #survey-report-table th:nth-child(2),
    #survey-report-table td:nth-child(2) {
        min-width: 200px !important;
        width: 20% !important;
    }

    #survey-report-table th:nth-child(3),
    #survey-report-table td:nth-child(3) {
        min-width: 120px !important;
        width: 12% !important;
    } */

</style>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <!-- <div class="x_title">
               
            </div> -->
<?php $this->load->view('crm/include/survey_report_filters', ['col' => ['date' => 6, 'branch' => 1, 'surveyor' => 5, 'visit' => 8, 'payment' => 9], 'export_cols' => [0,1,2,3,4,5,6,7,8,9,10,11,13], 'report_title' => 'Survey Report']); ?>
<div class="table-responsive" style="max-height: 800px; overflow-y: auto;">
    <!-- <table id="survey-report-table"
            class="table table-striped table-bordered dt-responsive"
            cellspacing="0" width="100%">                     -->
                <table id="survey-report-table"
            class="table table-striped table-bordered"
            cellspacing="0" width="100%">  
            <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Branch</th>
                            <th>Enquiry Code</th>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Surveyor</th>
                            <th>Scheduled Date</th>
                            <th>Scheduled Hours</th>
                            <th>Visit Type</th>
                            <th>Payment</th>
                            <th>Product Comments</th>
                            <th>Material Details</th>
                            <!-- <th>Actual Date</th>
                            <th>Actual Hours</th>
                            <th>Survey Comments</th> -->
                            <th>Files</th>
                            <th>Created By</th>
                            <!-- <th>Updated On</th> -->
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($survey_list)): ?>
                            <?php $i = 1; foreach ($survey_list as $survey): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $survey['branch_name'] ?></td>
                                    <td><?= $survey['enquiry_code'] ?></td>
                                    <td><?= $survey['project_name'] ?></td>
                                    <td><?= $survey['enquiry_category'] ?></td>
                                    <td><?= $survey['surveyor'] ?></td>
                                    <td><?= $survey['scheduled_date'] ?></td>
                                    <td><?= $survey['scheduled_hours'] ?></td>
                                    <td><?= htmlspecialchars((string)($survey['visit_type'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string)($survey['payment_status'] ?? '')) ?></td>
                                    <td><?= nl2br(htmlspecialchars((string)($survey['survey_comments'] ?? ''))) ?></td>
                                    <td><?= nl2br(htmlspecialchars((string)($survey['material_details'] ?? ''))) ?></td>
                                    <!-- <td><?= $survey['actual_date'] ?></td>
                                    <td><?= $survey['actual_hours'] ?></td>
                                    <td><?= $survey['survey_comments'] ?></td> -->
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
                                    <!-- <td><?= $survey['updated_on'] ?></td> -->
                                    <!-- <td>
                                        <a href="<?= base_url('index.php/Document_controller/print_survey/'.$survey['survey_id'].'/'.$survey['enquiry_id']) ?>" 
                                           class="btn btn-sm btn-primary">Print</a>
                                        
                                    </td> -->

                                    <td>
                                        <?php if ($survey['survey_active'] == 1 && !$survey['has_estimation']): ?>
                                            <a href="<?= base_url('index.php/CRM/list_site_survey?enquiry=' . (int) $survey['enquiry_id']) ?>"
                                                class="btn btn-sm btn-warning" title="Edit"><i class="fa fa-pencil"></i> Edit</a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('index.php/Document_controller/print_survey/'.$survey['survey_id'].'/'.$survey['enquiry_id']) ?>"
                                        class="btn btn-sm"
                                        target="_blank"
                                        title="Print">
                                            <i class="fa fa-print"></i>
                                        </a>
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
<script>
// $(document).ready(function() {
//     if ($.fn.DataTable.isDataTable('#survey-report-table')) {
//         $('#survey-report-table').DataTable().destroy();
//     }

//     $('#survey-report-table').DataTable({
//         responsive: {
//             details: {
//                 type: 'column'
//             }
//         },
//         columnDefs: [
//             { responsivePriority: 1, targets: 0 },   // SL No
//             { responsivePriority: 2, targets: 1 },   // Branch
//             { responsivePriority: 3, targets: 2 },   // Enquiry Code
//             { responsivePriority: 4, targets: 3 },   // Project
//             { responsivePriority: 5, targets: -1 }   // Action column (print)
//         ]
//     });
// });


$(document).ready(function() {

    if ($.fn.DataTable.isDataTable('#survey-report-table')) {
        $('#survey-report-table').DataTable().destroy();
    }

    $('#survey-report-table').DataTable({
        responsive: false,
        autoWidth: false
    });

});
</script>
