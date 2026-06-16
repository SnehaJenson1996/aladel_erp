<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
        <div class="title_left">
            <h3><?php echo $title; ?></h3>
        </div>
        <span class="">
						<?php if(!empty($r_add_page)){?>
							<?php if(has_access($user,$page_name,'A')){ ?>
							<a href="<?php echo base_url().'index.php/'.$add_page; ?>" class="btn btn-xs btn-soft-primary rounded-pill px-1 py-1  <?php if($link_status=='1') echo "disabled";?>" title="Add New Record" >Add New Record</a>
							<?php } ?>
							
						<?php } ?>

						<?php if(!empty($r_list_page)){?>
							<a href="<?php echo base_url().'index.php/'.$list_page; ?>" class="btn btn-xs btn-soft-primary rounded-pill px-1 py-1 <?php if($link_status_list=='1') echo "disabled";?>" title="List Records" >List Records</a>
						<?php } ?>
					 	</span> 