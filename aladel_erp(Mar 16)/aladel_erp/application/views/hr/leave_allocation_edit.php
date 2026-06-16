<div class="card">
  <div class="card-body">

    <?php foreach ($records as $row) : ?>
    
    <!-- ====================== LEAVE APPLICATION FORM ====================== -->
    <form onsubmit="return check_duplicate_exist();" id="leave_application_form"
          method="post"
          action="<?= base_url('index.php/Hr/update_leave_application'); ?>"
          autocomplete="off" enctype="multipart/form-data">
      
      <!-- Employee Info -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Employee Name:</label>
        <div class="col-md-5">
          <?php foreach ($user_records as $s): ?>
            <?php if ($row->employee_id == $s->user_id): ?>
              <input type="text" class="form-control form-control-sm bg-soft-gray" 
                     value="<?= $s->user_name; ?>" readonly>
              <input type="hidden" name="employee_id_hidden" value="<?= $s->user_id; ?>">
              <input type="hidden" name="leave_id_hidden" value="<?= $row->leave_id; ?>">
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Leave Code -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Leave Code:</label>
        <div class="col-md-5">
          <input type="text" name="lv_code" id="lv_code" 
                 class="form-control form-horizontal form-label-left"
                 value="<?= $row->leave_code; ?>" readonly>
        </div>
      </div>

      <!-- Application Date -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Application Date:</label>
        <div class="col-md-5">
          <input type="text" class="form-control form-horizontal form-label-left"
                 value="<?= !empty($row->application_date) ? date('d-m-Y', strtotime($row->application_date)) : ''; ?>"
                 name="application_date" readonly>
        </div>
      </div>

      <!-- Leave Type -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Leave Type:</label>
        <div class="col-md-5">
          <select class="select2_group form-control" name="ltype_id" id="ltype_id" required>
            <option value="" disabled selected>Please select leave type</option>
            <?php 
            $leave_types = [
              'Personal Leave', 'Annual Leave', 'Sick Leave',
              'Maternity Leave', 'Compensatory Leave',
              'Sick/Casual Leave', 'Emergency Leave', 'Other'
            ];
            foreach ($leave_types as $lt): ?>
              <option value="<?= $lt ?>" <?= ($row->leave_type == $lt) ? 'selected' : ''; ?>>
                <?= $lt ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Leave From / To -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Leave From - To:</label>
        <div class="col-md-2">
          <input type="text" class="form-control form-horizontal form-label-left"
                 value="<?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : ''; ?>"
                 id="start_date" name="start_date" readonly>
        </div>
        <div class="col-md-2">
          <input type="text" class="form-control form-horizontal form-label-left"
                 value="<?= !empty($row->end_date) ? date('d-m-Y', strtotime($row->end_date)) : ''; ?>"
                 id="end_date" name="end_date" readonly>
        </div>
      </div>

      <!-- Total Days -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Total Days:</label>
        <div class="col-md-2">
          <?php
            $total_days = 0;
            if (!empty($row->start_date) && !empty($row->end_date)) {
              $diff = (new DateTime($row->start_date))->diff(new DateTime($row->end_date));
              $total_days = $diff->days + 1;
            }
          ?>
          <input type="text" class="form-control form-horizontal form-label-left" 
                 value="<?= $total_days; ?>" id="total_date" readonly>
        </div>
      </div>

      <!-- Address / Contact -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Contact & Address in Leave:</label>
        <div class="col-md-5">
          <textarea class="form-control form-control" name="outside_contact" rows="2"><?= $row->outside_contact; ?></textarea>
        </div>
      </div>

      <!-- Reason -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Reason:</label>
        <div class="col-md-5">
          <textarea class="form-control form-control-sm" name="reason" rows="2"><?= $row->reason; ?></textarea>
        </div>
      </div>

      <!-- Joining Date -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Joining Date from Last Leave:</label>
        <div class="col-md-5">
          <input type="text" class="form-control form-control-sm"
                 value="<?= !empty($row->joindate_fromlastLeave) ? date('d-m-Y', strtotime($row->joindate_fromlastLeave)) : ''; ?>"
                 name="last_date">
        </div>
      </div>

      <!-- Charge Handed To -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Charge Handed To:</label>
        <div class="col-md-5">
          <select class="select2_group form-control" name="replcement" id="replcement">
            <option value="">Select</option>
            <?php foreach ($user_records as $u): ?>
              <option value="<?= $u->user_id; ?>" <?= ($row->replcement == $u->user_id) ? 'selected' : ''; ?>>
                <?= $u->user_name; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Upload Documents -->
      <div class="form-group row">
        <label class="col-md-3 col-form-label">Upload (jpeg, jpg, png, doc, pdf):</label>
        <div class="col-md-6">
          <table class="table table-bordered table-sm" id="tab_logic">
            <tbody>
              <tr>
                <td>1</td>
                <td><input type="file" name="documents[]" class="form-control form-control-sm"></td>
                <td>
                  <button type="button" id="add_row" class="btn btn-sm btn-success">+</button>
                  <button type="button" id="delete_row" class="btn btn-sm btn-danger">−</button>
                </td>
              </tr>
              <?php if (!empty($file_records)): $i=1; foreach ($file_records as $f): ?>
              <tr>
                <td><?= ++$i; ?></td>
                <td><a href="<?= base_url('public/uploded_documents/'.$f->document_path); ?>" download>File <?= $i; ?></a></td>
                <td></td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="form-group row">
        <div class="col-md-10 text-end">
          <input type="hidden" name="id" value="<?= $row->leave_id; ?>">
          <button type="submit" class="btn btn-primary btn-sm">Submit</button>
        </div>
      </div>
    </form>

    <hr>

    <!-- ====================== LEAVE APPROVAL FORM ====================== -->
    <form id="leave_approval_form" method="post"
          action="<?= base_url('index.php/Hr/add_leave_approval'); ?>"
          autocomplete="off">

      <h6><strong>Details of Leave Approval</strong></h6>

      <div class="form-group row">
        <label class="col-md-3 col-form-label">Approve Date:</label>
        <div class="col-md-5">
          <input type="date" class="form-control form-horizontal form-label-left"
                 value="<?= date('d-m-Y'); ?>" name="approve_date" required>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-md-3 col-form-label">Approve Leave From - To:</label>
        <div class="col-md-2">
          <input type="date" class="form-control form-horizontal form-label-left"
                 value="<?= !empty($row->start_date) ? date('d-m-Y', strtotime($row->start_date)) : ''; ?>"
                 name="approve_start_date">
        </div>
        <div class="col-md-2">
          <input type="date" class="form-control form-horizontal form-label-left"
                 value="<?= !empty($row->end_date) ? date('d-m-Y', strtotime($row->end_date)) : ''; ?>"
                 name="approve_end_date">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-md-3 col-form-label">Leave Status:</label>
        <div class="col-md-5">
          <select class="select2_group form-control" name="leave_status" required>
            <option value="" disabled selected>Please select leave status</option>
            <option value="1">Approved</option>
            <option value="2">Rejected</option>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-md-3 col-form-label">Approved Admin / MD:</label>
        <div class="col-md-5">
          <select class="select2_group form-control" name="approve_admin">
            <option value="">Select</option>
            <?php foreach ($admin_hr as $a): ?>
              <option value="<?= $a->admin_md_user_id; ?>"
                <?= ($this->session->userdata('user_id') == $a->admin_md_user_id) ? 'selected' : ''; ?>>
                <?= $a->admin_md_user_name; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-md-3 col-form-label">Approved HR:</label>
        <div class="col-md-5">
          <select class="select2_group form-control" name="approve_hr">
            <option value="">Select</option>
            <?php foreach ($admin_hr as $h): ?>
              <option value="<?= $h->hr_user_id; ?>"
                <?= ($this->session->userdata('user_id') == $h->hr_user_id) ? 'selected' : ''; ?>>
                <?= $h->hr_user_name; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-md-3 col-form-label">Remark:</label>
        <div class="col-md-5">
          <textarea class="form-control form-control-sm" name="approve_remark" rows="2"></textarea>
        </div>
      </div>

      <div class="form-group row">
        <div class="col-md-10 text-end">
          <input type="hidden" name="hide_leave_id" value="<?= $row->leave_id; ?>">
          <button type="submit" class="btn btn-success btn-sm">Approval / Rejection</button>
        </div>
      </div>
    </form>

    <?php endforeach; ?>

  </div>
</div>

<script>
    $(document).ready(function() {
        var i = <?php echo count($file_records) + 1; ?>; // Set initial value of i to the count of existing files plus 1

        $("#add_row").click(function() {
            $('#addr' + i).html("<td>" + (i + 1) + "</td><td><div class='col-sm-6'><input class='form-control' id='documents" + i + "' name='documents[]' type='file'></div></td><td></td>");
            $('#tab_logic').append('<tr id="addr' + (i + 1) + '"></tr>');
            i++;
        });

        $("#delete_row").click(function() {
            if (i > 1) {
                $("#addr" + (i - 1)).html('');
                i--;
            }
        });
    });


    function calculate_total_days() {
        var startDateStr = document.getElementById('start_date').value;
        var endDateStr = document.getElementById('end_date').value;

        // Parse start date and end date in d-m-Y format
        var startDateArr = startDateStr.split('-');
        var endDateArr = endDateStr.split('-');

        var startDate = new Date(startDateArr[2], startDateArr[1] - 1, startDateArr[0]);
        var endDate = new Date(endDateArr[2], endDateArr[1] - 1, endDateArr[0]);

        const time = Math.abs(endDate - startDate);

        const days = Math.ceil(time / (1000 * 60 * 60 * 24));

        document.getElementById("total_date").value = days;

    }

    // Call calculate_total_days() when there is a change in start_date or end_date fields
    document.getElementById('start_date').addEventListener('change', calculate_total_days);
    document.getElementById('end_date').addEventListener('change', calculate_total_days);


    //  //add a calender to hide privious date thi functionality
    //  var date = new Date();
    // var tdate = date.getDate();
    // var month = date.getMonth() + 1;

    // if (tdate < 10) {
    //     tdate = '0' + tdate;
    // }
    // if (month < 10) {
    //     month = '0' + month;
    // }

    // var year = date.getUTCFullYear();
    // var mindate = year + "-" + month + "-" + tdate;

    // document.getElementById("application_date").setAttribute('min', mindate);
    // document.getElementById("start_date").setAttribute('min', mindate);
    // document.getElementById("end_date").setAttribute('min', mindate);
    // document.getElementById("last_date").setAttribute('min', mindate);
    // console.log(mindate);
</script>