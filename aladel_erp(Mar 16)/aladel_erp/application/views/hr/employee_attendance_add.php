<div class="x_panel">
  <div class="x_title">
    <h2>Employee Attendance Entry</h2>
    <ul class="nav navbar-right panel_toolbox">
      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
    </ul>
    <div class="clearfix"></div>
  </div>

  <div class="x_content">
    <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Hr/add_emp_attendance_data" autocomplete="off" enctype="multipart/form-data" class="form-horizontal form-label-left">

      <!-- Employee -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Employee Name <span style="color:red">*</span></label>
        <div class="col-md-5 col-sm-6 col-xs-12">
          <select tabindex="1" class="form-control select2" id="employee_id" name="employee_id" required>
            <option value="">Select</option>
            <?php foreach ($records as $s) { ?>
              <option <?php if ($this->session->userdata('user_id') == $s->user_id) echo 'selected'; ?> value="<?php echo $s->user_id ?>"><?php echo $s->user_name; ?></option>
            <?php } ?>
          </select>
        </div>
      </div>

      <!-- Date -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Date</label>
        <div class="col-md-5 col-sm-6 col-xs-12">
          <div class="input-group">
            <input type="text" class="form-control datepicker1" tabindex="2" id="Attendance_date" name="Attendance_date" value="<?php echo date('d-m-Y') ?>">
            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
          </div>
        </div>
      </div>

      <!-- Attendance -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Attendance <span style="color:red">*</span></label>
        <div class="col-md-5 col-sm-6 col-xs-12">
          <select tabindex="3" class="form-control" id="attendance" name="attendance" required onchange="showFields()">
            <option value="">Select</option>
            <option value="present">Present</option>
            <option value="absent">Absent</option>
          </select>
        </div>
      </div>

      <!-- In/Out Time -->
      <div id="inOutTimeFields" style="display: none;">
        <div class="form-group row">
          <label class="control-label col-md-3 col-sm-3 col-xs-12">In Time</label>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <input type="time" id="in_time" name="in_time" tabindex="4" class="form-control" value="<?php echo date('H:i'); ?>" onblur="calculateTotalDuration(0)">
          </div>
        </div>

        <div class="form-group row">
          <label class="control-label col-md-3 col-sm-3 col-xs-12">Out Time</label>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <input type="time" id="out_time" name="out_time" tabindex="5" class="form-control" value="<?php echo date('H:i'); ?>" onblur="calculateTotalDuration(0)">
          </div>
        </div>
      </div>

      <!-- Remark -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Remark</label>
        <div class="col-md-5 col-sm-6 col-xs-12">
          <textarea id="remark" name="remark" rows="2" placeholder="Remark" tabindex="6" class="form-control"></textarea>
        </div>
      </div>

      <!-- Submit -->
      <div class="ln_solid"></div>
      <div class="form-group row">
        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
          <button type="submit" id="add" tabindex="7" class="btn btn-success">Submit</button>
        </div>
      </div>

    </form>
  </div>
</div>


<script>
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