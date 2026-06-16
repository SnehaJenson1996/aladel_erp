<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL); 
$this->load->helper('form');
?>

<div class="card-body">
  <!-- Main form for View -->
  <form class="form-horizontal" action="<?php echo base_url('index.php/accounts/balance_sheet_bsg'); ?>" id="balance_sheet_form" method="post">

    <div class="form-group row">
      <label class="col-sm-2 col-form-label">From</label>
      <div class="col-sm-3">
        <div class="input-group date">
          	<input type="text" class="form-control form-control-sm " id="from_date" name="from_date" value="<?php echo date('d-M-Y',strtotime($from_date));?>" required tabindex='3'>
          <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
        </div>
      </div>

      <label class="col-sm-2 col-form-label">To</label>
      <div class="col-sm-3">
        <div class="input-group date">
        		    			<input type="text" class="form-control form-control-sm " id="to_date" name="to_date" value="<?php echo date('d-M-Y',strtotime($to_date));?>" required tabindex='3'>

          <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
        </div>
      </div>
    </div>

    <div class="form-group row mt-2">
      <label class="col-sm-2 col-form-label">Group</label>
      <div class="col-sm-3">
        <select name="group_no" id="group_no" class="form-select form-control-sm select2" required>
          <option value="">Select Group</option>
          <?php if (!empty($groups)): ?>
            <?php foreach ($groups as $group): ?>
              <option value="<?= $group->group_no ?>" <?= (isset($group_no) && $group_no == $group->group_no) ? 'selected' : '' ?>>
                <?= htmlspecialchars($group->group_name) ?>
              </option>
            <?php endforeach; ?>
          <?php else: ?>
            <option value="">No group found</option>
          <?php endif; ?>
        </select>
      </div>

      <!-- <div class="col-sm-3 d-flex align-items-center"> -->
        <!-- <button type="submit" name="action" value="view" class="btn btn-sm btn-primary me-2">View</button> -->
      <!-- </div> -->
    </div>
  </form>

  <!-- Print and Export buttons -->
 <div class="d-flex align-items-center mt-3 gap-2">
  <!-- View Button Form -->
  <form method="post" action="<?php echo base_url('index.php/accounts/balance_sheet_bsg'); ?>" class="me-2">
    <input type="hidden" name="from_date" value="<?php echo isset($from_date) ? $from_date : ''; ?>">
    <input type="hidden" name="to_date" value="<?php echo isset($to_date) ? $to_date : ''; ?>">
    <input type="hidden" name="group_no" value="<?php echo isset($group_no) ? $group_no : ''; ?>">
    <button type="submit" name="action" value="view" class="btn btn-sm btn-primary">View</button>
  </form>
  <!-- Export Form -->
  <form method="post" action="<?php echo base_url('index.php/accounts/balance_sheet_export'); ?>">
    <input type="hidden" name="from_date" value="<?php echo isset($from_date) ? $from_date : ''; ?>">
    <input type="hidden" name="to_date" value="<?php echo isset($to_date) ? $to_date : ''; ?>">
    <input type="hidden" name="group_no" value="<?php echo isset($group_no) ? $group_no : ''; ?>">
    <button type="submit" class="btn btn-warning btn-sm">Export to Excel</button>
  </form>
  <!-- Print Button Form -->
  <form method="post" action="<?php echo base_url('index.php/accounts/balance_sheet_print'); ?>" target="_blank">
    <input type="hidden" name="from_date" value="<?php echo isset($from_date) ? $from_date : ''; ?>">
    <input type="hidden" name="to_date" value="<?php echo isset($to_date) ? $to_date : ''; ?>">
    <input type="hidden" name="group_no" value="<?php echo isset($group_no) ? $group_no : ''; ?>">
    <button type="submit" class="btn btn-warning btn-sm">Print</button>
  </form>
</div>

  <!-- Balance Sheet Table -->
  <div class="form-group row mt-4">
    <div class="col-md-12">
      <table class="table table-bordered" width="100%" style="font-size:12px;">
        <thead>
          <tr>
            <th>Group</th>
            <th>Ledger</th>
            <th class="text-end">Opening Balance</th>
            <th class="text-end">Debit</th>
            <th class="text-end">Credit</th>
            <th class="text-end">Closing Balance</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($balances)) : 
            $prev_group = '';
            foreach ($balances as $row):
              if ($prev_group !== $row->group_name):
                echo "<tr class='table-primary'><td colspan='6'><strong>" . htmlspecialchars($row->group_name) . "</strong></td></tr>";
                $prev_group = $row->group_name;
              endif;
          ?>
            <tr>
              <td></td>
              <td><?php echo htmlspecialchars($row->account_name); ?></td>
              <td class="text-end"><?php echo number_format($row->opening_balance, 2); ?></td>
              <td class="text-end"><?php echo number_format($row->debit, 2); ?></td>
              <td class="text-end"><?php echo number_format($row->credit, 2); ?></td>
              <td class="text-end"><?php echo number_format($row->closing_balance, 2); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center">No data available for selected criteria.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Scripts -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script>
$(document).ready(function() {
  $("#from_date, #to_date").datepicker({
    dateFormat: 'yy-mm-dd',
    changeMonth: true,
    changeYear: true
  });

  $('.select2').select2({ width: "100%" });
});
</script>
