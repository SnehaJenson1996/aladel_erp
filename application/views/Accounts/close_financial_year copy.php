<div class="x_panel">
  
  <div class="x_content">
    <br />
    
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade in" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
        <?php echo $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade in" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
        <?php echo $this->session->flashdata('error'); ?>
      </div>
    <?php endif; ?>

    <form id="close_fy_form" method="post" 
          action="<?php echo base_url().'index.php/Accounts/close_financial_year'; ?>" 
          class="form-horizontal form-label-left">

      <!-- Branch Selection (If Multi-Branch) -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Branch <span class="required">*</span></label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select name="branch_id" class="form-control select2" required>
            <option value="">Select Branch</option>
            <?php if (!empty($branch_list)): ?>
              <?php foreach ($branch_list as $branch): ?>
                <option value="<?php echo $branch->branch_id; ?>"><?php echo $branch->branch_name; ?></option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
      </div>

      <!-- Financial Year Selection -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Financial Year <span class="required">*</span></label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select name="year_id" id="year_id" class="form-control" required>
            <option value="">Select Year to Close</option>
            <?php if (!empty($financial_years)): ?>
              <?php foreach ($financial_years as $fy): ?>
                <?php if ($fy->status == 'open'): ?>
                  <option value="<?php echo $fy->id; ?>" data-from="<?php echo $fy->start_date; ?>" data-to="<?php echo $fy->end_date; ?>">
                    <?php echo $fy->fy_name . ' (' . $fy->start_date . ' to ' . $fy->end_date . ')'; ?>
                  </option>
                <?php endif; ?>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
      </div>

      <!-- Hidden Dates (Populated by JS) -->
      <input type="hidden" name="from_date" id="from_date">
      <input type="hidden" name="to_date" id="to_date">

      <!-- Retained Earnings Account Selection -->
      <div class="form-group row">
        <label class="control-label col-md-3 col-sm-3 col-xs-12">Retained Earnings Account <span class="required">*</span></label>
        <div class="col-md-6 col-sm-6 col-xs-12">
          <select name="retained_earnings_acc_id" class="form-control select2" required>
            <option value="">Select Equity Account</option>
            <?php if (!empty($equity_accounts)): ?>
              <?php foreach ($equity_accounts as $acc): ?>
                <option value="<?php echo $acc->id; ?>"><?php echo $acc->account_name; ?></option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
      </div>

      <div class="ln_solid"></div>
      
      <!-- Action Buttons -->
      <div class="form-group row">
        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
          <button type="reset" class="btn btn-primary">Reset</button>
          <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to close this financial year? This action cannot be easily reversed.');">
            Close Financial Year
          </button>
        </div>
      </div>

    </form>
  </div>
</div>

<!-- Auto-fill hidden date inputs on year selection -->
<script type="text/javascript">
  document.getElementById('year_id').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    document.getElementById('from_date').value = selectedOption.getAttribute('data-from') || '';
    document.getElementById('to_date').value = selectedOption.getAttribute('data-to') || '';
  });
</script>