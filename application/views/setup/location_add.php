<div class="card-body">
  <form id="main" method="post" action="<?php echo base_url().'index.php/Setup/add_location_data'; ?>" autocomplete="off">
    <div class="form-group row">
      <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Location Code <span style="color: red;"> *</span></label>
      <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
        <input tabindex="1" type="text" name="location_code" id="location_code" class="form-control form-control-sm" required>
      </div>
      <div class="col-sm-1 col-md-1"></div>
    </div>

    <div class="form-group row">
      <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Location Name <span style="color: red;"> *</span></label>
      <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
        <input tabindex="2" type="text" name="location_name" id="location_name" class="form-control form-control-sm" required>
      </div>
      <div class="col-sm-1 col-md-1"></div>
    </div>

    <div class="form-group row">
      <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Remark</label>
      <div class="col-xs-12 col-sm-10 col-md-10 col-lg-5">
        <textarea tabindex="3" name="remark" id="remark" class="form-control" rows="3" cols="2" placeholder="Enter remark"></textarea>
      </div>
    </div>

    <div class="form-group row">
      <label class="col-sm-2"></label>
      <div class="col-sm-10">
        <button type="submit" id="add" class="btn btn-primary m-b-0">Save</button>
        <a href="<?php echo base_url().'index.php/Setup/view_location_list'; ?>" class="btn btn-default">Cancel</a>
      </div>
    </div>
  </form>
</div>