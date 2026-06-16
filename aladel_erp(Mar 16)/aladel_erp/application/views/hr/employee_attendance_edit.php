<style>
    /* --- Gentellela Form Consistency --- */
    .x_panel {
        border-radius: 8px;
        background: #fff;
        border: 1px solid #e5e5e5;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 25px;
        margin-bottom: 20px;
    }

    .x_title h2 {
        font-size: 16px;
        font-weight: 600;
        color: #007bff;
        margin-bottom: 10px;
    }

    label.col-form-label {
        font-weight: 600;
        color: #333;
        font-size: 13px;
    }

    .form-control-sm,
    .form-select {
        font-size: 13px !important;
        border-radius: 6px !important;
        height: 32px !important;
    }

    textarea.form-control-sm {
        height: auto !important;
        min-height: 60px;
        resize: vertical;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        padding: 6px 18px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .text-danger {
        color: red !important;
    }

    .select2Width {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 240px !important;
        min-width: 240px !important;
    }
</style>

<div class="x_panel">
    <div class="x_title">
        <h2>Edit Employee Attendance</h2>
        <div class="clearfix"></div>
    </div>

    <div class="x_content">
        <?php foreach ($record1 as $row): ?>
        <form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Hr/update_emp_attendance" autocomplete="off" enctype="multipart/form-data">

            <!-- Employee Name -->
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Employee Name:</label>
                <div class="col-sm-5">
                    <?php foreach ($records as $s) {
                        if ($row->employee_id == $s->user_id) { ?>
                            <input type="text" class="form-control form-control-sm bg-light" id="employee_id" name="employee_id"
                                   value="<?php echo $s->user_name; ?>" readonly>
                            <input type="hidden" name="employee_id_hidden" value="<?php echo $s->user_id; ?>">
                    <?php } } ?>
                </div>
            </div>

            <!-- Date -->
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Date:</label>
                <div class="col-sm-5">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm datepicker1" id="Attendance_date" name="Attendance_date"
                               value="<?php echo date('d-m-Y', strtotime($row->Attendance_date) ?? ''); ?>" tabindex="2">
                        <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>
            </div>

            <!-- Attendance -->
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Attendance <span class="text-danger">*</span></label>
                <div class="col-sm-5">
                    <select tabindex="3" class="form-control" id="attendance" name="attendance" required onchange="showFields()">
                        <option value="">Select</option>
                        <option <?php if ($row->attendence == 'present') echo 'selected'; ?> value="present">Present</option>
                        <option <?php if ($row->attendence == 'absent') echo 'selected'; ?> value="absent">Absent</option>
                    </select>
                </div>
            </div>

            <!-- In/Out Time -->
            <div id="inOutTimeFields" style="display: none;">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">In Time:</label>
                    <div class="col-sm-3">
                        <input type="time" id="in_time" name="in_time" tabindex="4" class="form-control form-control-sm"
                               value="<?php echo date('H:i', strtotime($row->in_time)); ?>" onblur="calculateTotalDuration(0)">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Out Time:</label>
                    <div class="col-sm-3">
                        <input type="time" id="out_time" name="out_time" tabindex="5" class="form-control form-control-sm"
                               value="<?php echo date('H:i', strtotime($row->out_time)); ?>" onblur="calculateTotalDuration(0)">
                    </div>
                </div>
            </div>

            <!-- Remark -->
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Remark:</label>
                <div class="col-sm-5">
                    <textarea id="remark" name="remark" rows="2" class="form-control form-control-sm"
                              placeholder="Enter remark" tabindex="6"><?php echo $row->rem; ?></textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="form-group row">
                <label class="col-sm-3"></label>
                <div class="col-sm-5">
                    <input type="hidden" name="id" value="<?php echo $row->emp_aId; ?>">
                    <button type="submit" id="add" tabindex="7" class="btn btn-primary">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>
            </div>

        </form>
        <?php endforeach; ?>
    </div>
</div>

<script>
    //use because without select present that time avilable present automatically load function
    window.onload = function() {
        showFields();
    };

    function showFields() {
        var attendance = document.getElementById("attendance").value;
        var inOutTimeFields = document.getElementById("inOutTimeFields");
        if (attendance === "present") {
            inOutTimeFields.style.display = "block";
        } else {
            inOutTimeFields.style.display = "none";
        }
    }


    // function calculateTotalDuration(index) {
    //     var inTime = document.getElementById('in_time' + index).valueAsDate;
    //     var outTime = document.getElementById('out_time' + index).valueAsDate;

    //     if (inTime && outTime) {
    //         var totalTime = new Date(outTime - inTime);
    //         var hours = totalTime.getUTCHours();
    //         var minutes = totalTime.getUTCMinutes();

    //         // Format the total time
    //         var formattedTotalTime = (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') + minutes;

    //         // Set the value to the Total Time field
    //         document.getElementById('total_time' + index).value = formattedTotalTime;
    //     }
    // }
</script>