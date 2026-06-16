<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
    <div class="x_content">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Brand Name</th>
                          
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $i=1;foreach($all_brands as $brand){ ?>
                        <tr>
                          <th scope="row"><?php echo $i; ?></th>
                          <td><?php echo $brand->brand_name; ?></td>
                          
                          <td><a href='<?php echo base_url().'index.php/Product/edit_brand/'.$brand->brand_id; ?>' title='Edit'><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a></td>
                        </tr>
                       <?php $i++;} ?>
                      </tbody>
                    </table>

                  </div>
    </div>
  </div>
</div>
