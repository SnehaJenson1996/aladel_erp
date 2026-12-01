<style>
    /* phone and tablet: each survey is a card, so Edit is never off screen */
    @media screen and (max-width:1024px) {
        #my-surveys, #my-surveys tbody, #my-surveys tr, #my-surveys td { display:block; width:100% !important; box-sizing:border-box; }
        #my-surveys thead { display:none; }
        #my-surveys tr { border:1px solid #bbb; margin-bottom:10px; }
        #my-surveys td { border:0; padding:4px 10px; word-break:break-word; }
        #my-surveys td[data-label]:before { content:attr(data-label) ': '; font-weight:bold; }
        #my-surveys td .btn { display:block; width:100%; margin:4px 0; padding:10px; }
    }
    label,
    h4 {
        color: black;
        font-weight: bold;
    }
</style>

<?php
// the menu opens the entry form; the "List" button at the top opens the surveys with Edit
$list_view = $this->input->get('view') === 'list';
?>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_content">

                <div id="survey-form-view"<?= $list_view ? ' style="display:none;"' : '' ?>>
                <!-- Enquiry Selection -->
                <div class="form-group row">
                    <div class="col-md-6">
                        <label>Enquiry <span class="text-danger">*</span></label>
                        <?= form_error('enquirySelect', '<small class="text-danger">', '</small>') ?>
                        <select name="enquirySelect" class="form-control" id="enquirySelect">
                            <option value="">Select</option>
                            <?php foreach ($enquiry_list as $enquiry): ?>
                                <option value="<?= $enquiry->enquiry_id ?>">
                                    <?= $enquiry->enquiry_code ?> => <?= $enquiry->project_name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Enquiry & Survey Details -->
                <div id="detailsBlock" style="display: none;margin-top:20px;">
                    <hr>
                    <h4>Enquiry Details</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <p>Project Name: <strong><span id="project_name"></span></strong></p>
                        </div>
                        <div class="col-md-6">
                            <p>Project Subject:<strong><span id="project_code">--</span></strong> </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p>Project Location: <strong><span id="project_location"></span></strong></p>
                        </div>
                        <div class="col-md-6">
                            <p>Enquiry Category: <strong><span id="enquiry_category">--</span></strong></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p>Enquiry Code: <strong><span id="enquiry_code">--</span></strong></p>
                        </div>
                        <div class="col-md-6">
                            <p>Enquiry Date: <strong><span id="enquiry_date">--</span></strong></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p>Enquiry Source: <strong><span id="enquiry_source">--</span></strong></p>
                        </div>
                        <div class="col-md-6">
                            <p>Client Ref No: <strong><span id="client_ref">--</span></strong></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <p>Remarks/Comments: <strong><span id="remarks">--</span></strong></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p>Location Link: <strong><span id="location_link">--</span></strong></p>
                        </div>
                        <div class="col-md-6">
                            <p>Files: <strong><span id="enquiry_attachments">--</span></strong></p>
                        </div>
                    </div>

                    <hr>
                    <h4>Survey Details</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <p>Scheduled Date: <strong><span id="scheduled_date">--</span></strong></p>
                        </div>
                        <div class="col-md-3">
                            <p>Start Date & Time: <strong><span id="start_time">--</span></strong></p>
                        </div>
                        <div class="col-md-3">
                            <p>End Date & Time: <strong><span id="end_time">--</span></strong></p>
                        </div>
                        <div class="col-md-2">
                            <p>Total Hours: <strong><span id="total_hours">--</span></strong></p>
                        </div>
                    </div>

                    <!-- Actual Data -->
                    <hr>
                    <h4>Enter Actual Survey Data</h4>
                    <div id="survey_locked" class="alert alert-info" style="display:none;">The estimation is already created, so the site survey can no longer be changed.</div>
                    <form method="post" action="<?= base_url() ?>index.php/CRM/save_survey_details" enctype="multipart/form-data">
                        <input type="hidden" name="enquiry_id" id="enquiry_id" value="">

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="visit_type">Type of Visit</label>
                                <select name="visit_type" id="visit_type" class="form-control">
                                    <option value="">-- Select Visit Type --</option>
                                    <?php foreach (['PPM', 'Sales Survey', 'Callout', 'Service Visit', 'Warranty Visit', 'AMC Visit', 'Project', 'Installation'] as $vt): ?>
                                        <option value="<?= $vt ?>"><?= $vt ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="technician_status">Status</label>
                                <select name="technician_status" id="technician_status" class="form-control">
                                    <option value="">-- Select Status --</option>
                                    <?php foreach (['Pending', 'Quote to be Done', 'Reschedule', 'Cancel', 'Completed', 'Completed Not Paid'] as $st): ?>
                                        <option value="<?= $st ?>"><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="payment_status">Payment Status</label>
                                <select name="payment_status" id="payment_status" class="form-control">
                                    <option value="">-- Select Payment Status --</option>
                                    <option value="Collected">Collected</option>
                                    <option value="FOC">FOC</option>
                                    <option value="Pending">Pending</option>
                                </select>
                            </div>
                        </div>

                        <div class="row" id="visit_dates_box" style="display:none;">
                            <div class="col-md-4 form-group">
                                <label for="visit_start_date">Start Date</label>
                                <input type="date" name="visit_start_date" id="visit_start_date" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="visit_end_date">End Date</label>
                                <input type="date" name="visit_end_date" id="visit_end_date" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 form-group" id="payment_remark_box" style="display:none;">
                                <label for="payment_remark">Payment Remark</label>
                                <input type="text" name="payment_remark" id="payment_remark" class="form-control" maxlength="500">
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="technician_comments">Comments</label>
                                <textarea name="technician_comments" id="technician_comments" class="form-control" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <label>Actual Date</label>
                                <input type="date" name="actual_date" id="actual_date" class="form-control">
                            </div>

                            <div class="col-md-3">
                                <label>Actual Start</label>
                                <div class="input-group">
                                    <button type="button" id="btnStart" class="btn btn-success btn-sm">Start Survey</button>
                                </div>
                                <input type="hidden" name="actual_start" id="actual_start">
                                <div id="start_shown" style="margin-top:6px; font-weight:bold; color:#1e7e34;"></div>
                            </div>

                            <div class="col-md-3">
                                <label>Actual End</label>
                                <div class="input-group">
                                    <button type="button" id="btnEnd" class="btn btn-danger btn-sm">End Survey</button>
                                </div>
                                <input type="hidden" name="actual_end" id="actual_end">
                                <div id="end_shown" style="margin-top:6px; font-weight:bold; color:#b02a37;"></div>
                            </div>

                            <div class="col-md-3">
                                <label>Actual Hours</label>
                                <input type="number" name="actual_hours" id="actual_hours" class="form-control" step="0.01" readonly>
                            </div>
                        </div>


                        <!-- Attachments -->
                        <hr>
                        <h4>Attachments</h4>
                       <div class="row mb-2" id="attachments-wrapper">
    <small class="text-muted">Supported formats: PDF, PNG, JPG, JPEG, GIF, WEBP. Max size: 5MB.</small>
</div>
                            <!-- <div class="col-md-4">
                                <label>Attachment 1</label>
                                <input type="file" name="attachment1" class="form-control">
                            </div> -->
                            <!-- <div class="col-md-4">
                                <label>Attachment 2</label>
                                <input type="file" name="attachment2" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label>Attachment 3</label>
                                <input type="file" name="attachment3" class="form-control">
                            </div> -->

                        <!-- </div> -->
                        <button type="button" id="add-attachment" class="btn btn-sm btn-primary mt-2">+ Add Attachment</button>
                        <!-- Products -->
                        <hr>
                        <h4>Products</h4>

                        <div id="mainMenuContainer">
                            <div class="row">
                                <!-- Comments / Remarks -->
                                <div class="col-md-12 col-sm-12 form-group">
                                    <label for="survey_comments">Comments / Remarks</label>
                                    <textarea name="survey_comments" id="survey_comments" class="form-control" rows="4"
                                        placeholder="Enter comments or remarks here"><?= isset($survey_data['survey_comments']) ? $survey_data['survey_comments'] : '' ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <!-- Material Details -->
                                <div class="col-md-12 col-sm-12 form-group">
                                    <label for="material_details">Material Details</label>
                                    <textarea name="material_details" id="material_details" class="form-control" rows="4"
                                        placeholder="Enter material details here"><?= isset($survey_data['material_details']) ? $survey_data['material_details'] : '' ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="form-group row">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" id="add" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div><!-- /detailsBlock -->
                </div><!-- /survey-form-view -->

                <!-- Completed surveys that can still be edited (no estimation yet) -->
                <?php if ($list_view): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="my-surveys" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Enquiry Code</th><th>Customer</th><th>Project</th><th>Scheduled</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($survey_rows as $row): ?>
                                <tr>
                                    <td data-label="Enquiry Code"><?= htmlspecialchars((string) $row->enquiry_code) ?></td>
                                    <td data-label="Customer"><?= htmlspecialchars((string) $row->customer_name) ?></td>
                                    <td data-label="Project"><?= htmlspecialchars((string) $row->project_name) ?></td>
                                    <td data-label="Scheduled"><?= (int) $row->scheduled_date ? date('d-m-Y', strtotime($row->scheduled_date)) : '-' ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-warning"
                                            href="<?= base_url('index.php/CRM/list_site_survey?enquiry=' . (int) $row->enquiry_id) ?>">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

            </div><!-- /x_content -->
        </div><!-- /x_panel -->
    </div>
</div>

<script>
    // Calculate Actual Hours (existing code)
    // get current datetime in ISO for hidden fields
    // Format datetime as "YYYY-MM-DD HH:mm:ss"
    function getCurrentDateTimeForDB() {
        let now = new Date();
        let yyyy = now.getFullYear();
        let mm = String(now.getMonth() + 1).padStart(2, '0');
        let dd = String(now.getDate()).padStart(2, '0');
        let hh = String(now.getHours()).padStart(2, '0');
        let min = String(now.getMinutes()).padStart(2, '0');
        let ss = String(now.getSeconds()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd} ${hh}:${min}:${ss}`;
    }

    // Format readable time like "2:29 PM"
    function getReadableTime() {
        return new Date().toLocaleTimeString([], {
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    // "2026-11-28 14:29:05" shown as "28-11-2026 2:29 PM"
    function showTime(id, label, value) {
        let p = value.split(/[- :]/), h = Number(p[3]);
        document.getElementById(id).textContent = label + ': ' + p[2] + '-' + p[1] + '-' + p[0] + ' ' + (h % 12 || 12) + ':' + p[4] + (h < 12 ? ' AM' : ' PM');
    }

    // Payment Remark is only for a pending payment
    function togglePaymentRemark() {
        let pending = document.getElementById("payment_status").value === "Pending";
        document.getElementById("payment_remark_box").style.display = pending ? "" : "none";
    }
    document.getElementById("payment_status").addEventListener("change", togglePaymentRemark);

    // Start / End Date are only for Callout and Installation visits
    function toggleVisitDates() {
        let wanted = ["Callout", "Installation"].indexOf(document.getElementById("visit_type").value) !== -1;
        document.getElementById("visit_dates_box").style.display = wanted ? "" : "none";
    }
    document.getElementById("visit_type").addEventListener("change", toggleVisitDates);

    // the end date cannot be before the start date
    document.getElementById("visit_start_date").addEventListener("change", function() {
        document.getElementById("visit_end_date").min = this.value;
    });

    // Start button
    document.getElementById("btnStart").addEventListener("click", function() {
        let startVal = getCurrentDateTimeForDB();
        document.getElementById("actual_start").value = startVal;
        showTime('start_shown', 'Started', startVal);
        calculateHours();

        // also auto-fill actual_date if empty
        if (!document.getElementById("actual_date").value) {
            document.getElementById("actual_date").value = startVal.split(" ")[0];
        }

        alert("Survey started at: " + getReadableTime());
    });

    // End button
    document.getElementById("btnEnd").addEventListener("click", function() {
        let endVal = getCurrentDateTimeForDB();
        document.getElementById("actual_end").value = endVal;
        showTime('end_shown', 'Ended', endVal);

        calculateHours();
        alert("Survey ended at: " + getReadableTime());
    });

    // Calculate total hours
  function calculateHours() {
    let start = document.getElementById("actual_start").value;
    let end = document.getElementById("actual_end").value;

    if (start && end) {
        let startDate = new Date(start.replace(' ', 'T'));
        let endDate = new Date(end.replace(' ', 'T'));
        let diffHours = (endDate - startDate) / (1000 * 60 * 60); // ms → hours
        document.getElementById("actual_hours").value = diffHours.toFixed(4); // show 4 decimals
    }
}

    // Select2 and the final jQuery copy load after this view, so wait for the page
    // and bind "change" on the same jQuery instance that Select2 triggers it on.
    document.addEventListener("DOMContentLoaded", function() {
        $("#enquirySelect").select2({
            placeholder: "Search by enquiry code or project name",
            allowClear: true,
            width: "100%"
        }).on("change", loadEnquiryData);

        if ($.fn.DataTable) $("#my-surveys").DataTable({ pageLength: 10, order: [], autoWidth: false, language: { emptyTable: "No completed surveys." } });

        // opened from a survey on the technician dashboard: select that enquiry straight away
        let wanted = new URLSearchParams(window.location.search).get("enquiry");
        if (wanted && /^\d+$/.test(wanted) && $('#enquirySelect option[value="' + wanted + '"]').length) {
            $("#enquirySelect").val(wanted).trigger("change");
        }
    });

    // Ajax load enquiry data
    function loadEnquiryData() {
        let enquiryId = $(this).val();

        // Hide the previous enquiry so its form can't be submitted for another one
        $("#detailsBlock").hide();
        $("#enquiry_id").val("");
        $("#actual_start, #actual_end, #actual_hours, #actual_date").val("");
        $("#start_shown, #end_shown").text("");

        if (enquiryId) {
            $.ajax({
                url: "<?= base_url('index.php/Ajax/get_enquirydata_for_survey') ?>",
                type: "POST",
                data: {
                    enquiry_id: enquiryId
                },
                dataType: "json",
                success: function(response) {
                    // Ignore a late reply for an enquiry no longer selected
                    if ($("#enquirySelect").val() !== enquiryId) return;

                    if (response.success) {
                        $("#project_name").text(response.data.project_name || "--");
                        $("#project_code").text(response.data.project_subject || "--");
                        $("#project_location").text(response.data.project_location || "--");
                        $("#enquiry_category").text(response.data.enquiry_category || "--");
                        $("#enquiry_code").text(response.data.enquiry_code || "--");
                        $("#enquiry_date").text(response.data.enquiry_date || "--");
                        $("#enquiry_source").text(response.data.enquiry_source || "--");
                        $("#client_ref").text(response.data.client_ref_no || "--");
                        $("#remarks").text(response.data.remarks || response.data.comments || "--");

                        let link = response.data.location_link;
                        $("#location_link").empty().append(link
                            ? $("<a target='_blank' rel='noopener noreferrer'>Open Map</a>").attr("href", link)
                            : "--");
                        let files = response.data.attachments || [];
                        $("#enquiry_attachments").empty().append(files.length ? files.map(function(f) {
                            return $("<a target='_blank' class='d-block'></a>")
                                .attr("href", "<?= base_url('public/enquiry_files/') ?>" + f.file_path)
                                .text(f.file_title);
                        }) : "--");

                        $("#scheduled_date").text(response.data.scheduled_date || "--");
                        $("#start_time").text(response.data.start_time || "--");
                        $("#end_time").text(response.data.end_time || "--");
                        $("#total_hours").text(response.data.scheduled_hours || response.data.total_hours || "--");
                        // the saved status of this survey, blank when none yet
                        $("#visit_type").val(response.data.visit_type || "");
                        $("#technician_status").val(response.data.technician_status || "");
                        // prefilled so that submitting again does not blank what was saved
                        $("#payment_status").val(response.data.payment_status || "");
                        $("#payment_remark").val(response.data.payment_remark || "");
                        $("#technician_comments").val(response.data.technician_comments || "");
                        togglePaymentRemark();
                        $("#visit_start_date").val(response.data.visit_start_date || "");
                        $("#visit_end_date").val(response.data.visit_end_date || "").attr("min", response.data.visit_start_date || "");
                        toggleVisitDates();

                        // saved survey details, so they can be edited; blank dates are stored as 0000-00-00
                        let d = response.data;
                        let saved = v => (v && v.indexOf("0000") !== 0) ? v : "";
                        $("#actual_date").val(saved(d.actual_date));
                        $("#actual_start").val(saved(d.actual_start_time));
                        $("#actual_end").val(saved(d.actual_end_time));
                        $("#actual_hours").val(d.actual_hours || "");
                        if (saved(d.actual_start_time)) showTime('start_shown', 'Started', d.actual_start_time);
                        if (saved(d.actual_end_time)) showTime('end_shown', 'Ended', d.actual_end_time);
                        $("#survey_comments").val(d.survey_comments || "");
                        $("#material_details").val(d.material_details || "");

                        // read only once the estimation is created
                        $("#detailsBlock form").find(":input").prop("disabled", !!d.estimation_created);
                        $("#survey_locked").toggle(!!d.estimation_created);
                        $("#enquiry_id").val(enquiryId);
                        $("#detailsBlock").show();
                    } else {
                        alert("No data found for this enquiry.");
                    }
                },
                error: function() {
                    alert("Error retrieving enquiry data.");
                }
            });
        }
    }
    $(document).ready(function() {

        $('#add-attachment').click(function() {

            let attachmentHtml = `
            <div class="col-md-4 mb-2 attachment-box">
                <label class="attach-label"></label>
                <input type="file" name="attachment[]" class="form-control">
                <img class="attach-preview" alt="" style="display:none; max-width:100%; max-height:120px; margin-top:6px; border:1px solid #ddd;">
                <button type="button" class="btn btn-danger btn-sm remove-attachment" style="margin-top:6px;"><i class="fa fa-trash"></i> Remove</button>
            </div>
        `;

            $('#attachments-wrapper').append(attachmentHtml);
            numberAttachments();
        });
    });

    /* ================= IMAGE FILE VALIDATION ================= */

    
    const allowedFileTypes = [
    'image/jpeg',
    'image/jpg',
    'image/png',
    'image/gif',
    'image/webp',
    'application/pdf'
];

const maxFileSize = 5 * 1024 * 1024; // 5 MB

// always 1, 2, 3 for the boxes on screen, also after one is removed
function numberAttachments() {
    $('.attachment-box .attach-label').each(function (i) { $(this).text('Attachment ' + (i + 1)); });
}

// thumbnail of the chosen picture, and removing an attachment before submitting
$(document).on('change', '.attachment-box input[type="file"]', function () {
    let file = this.files[0], img = $(this).siblings('.attach-preview');
    if (file && /^image\//.test(file.type) && this.value) img.attr('src', URL.createObjectURL(file)).show();
    else img.hide().removeAttr('src');
});
$(document).on('click', '.remove-attachment', function () {
    $(this).closest('.attachment-box').remove();
    numberAttachments();
});

// Validate file input (dynamic or static)
$(document).on('change', 'input[type="file"]', function () {
    let file = this.files[0];

    if (!file) return;

    if (!allowedFileTypes.includes(file.type)) {
        alert('File type not supported. Allowed: PDF, JPG, JPEG, PNG, GIF, WEBP');
        $(this).val(''); // reset invalid file
        return false;
    }

    if (file.size > maxFileSize) {
        alert('File size exceeds 5MB limit');
        $(this).val('');
        return false;
    }
});
</script>
