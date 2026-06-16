<?php
      $path=$_SERVER['PHP_SELF'];     
      $page_name=str_replace("/avengers_erp/index.php/","",$path);

	if($this->uri->segment(6))
	{
	  	 $last=$this->uri->segment(6);
		 $page_name=str_replace("/$last","",$page_name);
	}
	if($this->uri->segment(5))
	{
	  	 $last=$this->uri->segment(5);
		 $page_name=str_replace("/$last","",$page_name);
	}
	if($this->uri->segment(4))
	{
	  	 $last=$this->uri->segment(4);
		 $page_name=str_replace("/$last","",$page_name);
	}
	if($this->uri->segment(3))
	{
	  	 $last=$this->uri->segment(3);
		 $page_name=str_replace("/$last","",$page_name);
	}

	$page_name=$this->uri->segment(1).'/'.$this->uri->segment(2);
	$user = $this->session->userdata('user_id');
?>
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
        <div class="title_left">
            <h3><?php echo $title; ?></h3>
        </div>
		<div class="col-md-6"></div>
                    <div class="col-md-6">
                      <div class="btn-group">
                        <button class="btn btn-secondary" type="button">Left</button>
                        <button class="btn btn-secondary" type="button">Middle</button>
                        <button class="btn btn-secondary" type="button">Right</button>
                      </div>
                    </div>
		
		<div class="title_right">
			<div class="col-md-5 col-sm-5  form-group pull-right top_search">
			<div class="btn-group">
                        <button class="btn btn-secondary" type="button">Left</button>
                        <button class="btn btn-secondary" type="button">Middle</button>
                        <button class="btn btn-secondary" type="button">Right</button>
                      </div>
			</div>
		</div>
       
       