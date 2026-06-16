<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
      <div class="x_content">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Enq Code</th>
              <th>Revision</th>
              <th>Customer</th>
              <th>Grand Total</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1;foreach($all_estimations as $estimation){ ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td><?php echo $estimation->enquiry_code; ?></td>
                    <td><?php echo 'Revision-'.$estimation->estimation_revision; ?></td>
                    <td><?php echo $estimation->customer_name; ?></td>
                    <td><?php echo $estimation->grand_total; ?></td>
                    <td><a href='<?php echo base_url().'index.php/Sales/edit_estimation/'.$estimation->estimation_id; ?>' title='Edit'><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a></td>
                </tr>
              <?php $i++;} ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>