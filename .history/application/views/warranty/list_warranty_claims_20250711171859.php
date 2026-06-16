<?php 
	$page_name=$this->uri->segment(1).'/'.$this->uri->segment(2);
	$user = $this->session->userdata('user_id');
?>
<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
      <div class="x_content">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Enq Code</th>
              <th>Project</th>
              <th>Customer</th>
              <th>Action</th>
            </tr>
          </thead>
          <!-- <tbody>
            <?php $i=1;foreach($all_enquiries as $enquiry){ ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td><?php echo $enquiry->enquiry_code; ?><br><?php echo $enquiry->enquiry_date; ?></td>
                    <td><?php echo $enquiry->project_name; ?></td>
                    <td><?php echo $enquiry->customer_name; ?></td>
                    <td>
                      <?php if(has_access($user,$page_name,'E')){ ?>
                        <a href='<?php echo base_url().'index.php/Sales/edit_enquiry/'.$enquiry->enquiry_id; ?>' title='Edit'><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                      <?php } ?>
                      &nbsp;&nbsp;&nbsp;&nbsp;
                      <?php if(has_access($user,$page_name,'D')){ ?>
                        <a href='<?php echo base_url().'index.php/Sales/delete_enquiry/'.$enquiry->enquiry_id; ?>' title='Delete'><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
                      <?php } ?>
                    </td>
                </tr>
              <?php $i++;} ?>
          </tbody> -->
        </table>
      </div>
    </div>
  </div>
</div>