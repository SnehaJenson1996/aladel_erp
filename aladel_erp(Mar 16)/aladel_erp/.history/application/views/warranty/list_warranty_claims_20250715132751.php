<?php 
	$page_name=$this->uri->segment(1).'/'.$this->uri->segment(2);
	$user = $this->session->userdata('user_id');
?>
<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
      <div class="x_content">
        <table id='datatable' class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Warranty Code</th>
              <th>Warranty Date</th>
              <th></th>
              <th></th>
             
            </tr>
          </thead>
          <tbody>
            <?php $i=1;foreach($warraty_claims as $warranty){ ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td><?php echo $warranty->warranty_code; ?></td>
                    <td><?php echo date('d-M-Y',strtotime($warranty->warranty_date)); ?></td>
                   
                </tr>
              <?php $i++;} ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>