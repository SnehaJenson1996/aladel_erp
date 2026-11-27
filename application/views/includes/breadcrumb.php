<?php
      $path=$_SERVER['PHP_SELF'];     
      $page_name=str_replace("/aladel_erp/index.php/","",$path);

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
<div class="right_col " role="main">
    <div class="col-md-12 col-sm-12 ">
        <div class="page-title">
			<div class="title_left">
				<?php
				$su = isset($main_content) && (strpos($main_content, "setup/") === 0 || strpos($main_content, "purchase/") === 0 || strpos($main_content, "company/") === 0 || strpos($main_content, "item/") === 0 || strpos($main_content, "sales/") === 0 || strpos($main_content, "crm/") === 0 || strpos($main_content, "project") === 0 || strpos($main_content, "material_request/") === 0 || strpos($main_content, "inventory/") === 0 || stripos($main_content, "stock/") === 0 || strpos($main_content, "warranty/") === 0 || strpos($main_content, "hr/") === 0 || strpos($main_content, "amc/") === 0);
				$su_icon = "fa-cog";
				if ($su) {
					foreach (["PPM"=>"fa-cogs","Complaint"=>"fa-exclamation-triangle","Reminder"=>"fa-bell","Attendance"=>"fa-calendar-check-o","Overtime"=>"fa-clock-o","Salary"=>"fa-money","Allowance"=>"fa-exchange","Gratuity"=>"fa-gift","Corporate"=>"fa-folder-open","Joining"=>"fa-user-plus","Leave"=>"fa-plane","Passport"=>"fa-book","Resignaion"=>"fa-sign-out","Resignation"=>"fa-sign-out","Vehicle"=>"fa-car","Approval"=>"fa-check-square-o","PR From"=>"fa-file-o","Request For"=>"fa-paper-plane","RFQ"=>"fa-paper-plane","Purchase Order"=>"fa-shopping-basket","GRN"=>"fa-inbox","Purchase Return"=>"fa-undo","Material Issue"=>"fa-share-square-o","Reservation"=>"fa-bookmark","Adjustment"=>"fa-sliders","Reorder"=>"fa-refresh","Allocation"=>"fa-random","Stock"=>"fa-archive","Project Progress"=>"fa-line-chart","Project"=>"fa-tasks","Material"=>"fa-clipboard","Import"=>"fa-upload","Enquir"=>"fa-question-circle","Estimation"=>"fa-calculator","Quotation"=>"fa-file-text-o","Invoice"=>"fa-file-text","Sales Order"=>"fa-shopping-cart","Delivery"=>"fa-truck","Return"=>"fa-undo","Warranty"=>"fa-shield","Budget"=>"fa-pie-chart","Survey"=>"fa-search","Technician"=>"fa-wrench","Brand"=>"fa-tag","Item"=>"fa-cubes","Report"=>"fa-bar-chart","AMC"=>"fa-certificate","Company"=>"fa-building","User Access"=>"fa-key","User"=>"fa-users","Customer"=>"fa-briefcase","Currency"=>"fa-money","Location"=>"fa-map-marker","Discount"=>"fa-percent","Unit"=>"fa-balance-scale","Supplier"=>"fa-truck","Employee"=>"fa-user","Designation"=>"fa-sitemap","Branch"=>"fa-code-fork"] as $k=>$v) {
						if (stripos($title, $k) !== false) { $su_icon = $v; break; }
					}
				}
			?>
				<h3><?php if ($su) { ?><i class="fa <?php echo $su_icon; ?> setup-title-icon"></i> <?php } echo $title; ?></h3>
			</div>
		
			<?php
				$r_add_page=get_add_menu_pageaccess($page_name,'add');
				$add_page='';$link_status='';
				foreach($r_add_page as $result_add_page)
				{
								$add_page=$result_add_page->page_url;
								$link_status=$result_add_page->link_status;
				}
							$list_page='';$link_status_list='';
							$r_list_page= get_add_menu_pageaccess($page_name,'list');
							foreach($r_list_page as $result_list_page)
									{
									$list_page=$result_list_page->page_url;
									$link_status_list=$result_list_page->link_status;
							}

			?>
					 	
		
			<div class="title_right">
				<div class="col-md-4 col-sm-4  form-group pull-right">
				<div class="btn-group">

    <!-- <?php if(!empty($r_add_page)){ ?>
        <?php if(has_access($user,$page_name,'A')){ ?> -->
            <a href="<?php echo base_url().'index.php/'.$add_page; ?>" class="btn btn-secondary" type="button">
                <?php if ($su) echo '<i class="fa fa-plus"></i> '; ?>Add New
            </a>&nbsp;
        <!-- <?php } ?>
    <?php } ?> -->

    <?php
    // Add/edit pages that have no "list" entry in the breadcrumb table
    $list_fallback = array(
        'item/add_item'         => 'Item/list_items',
        'item/edit_item'        => 'Item/list_items',
        'company/edit_supplier' => 'Company/list_supplier',
        'amc/ppm_checklist_add'  => 'AMC/ppm_checklist_list',
        'amc/ppm_checklist_edit' => 'AMC/ppm_checklist_list',
    );
    if ($list_page === '' && isset($list_fallback[strtolower($page_name)])) {
        $list_page = $list_fallback[strtolower($page_name)];
    }
    // Show "List" only when it leads to a different page than the current one
    $has_list = $list_page !== '' && strcasecmp(trim($list_page, '/ '), $page_name) !== 0;
    ?>

    <?php if($has_list && strtolower($page_name) != 'accounts/view_account_transaction_details'){ ?>
        <a href="<?php echo base_url().'index.php/'.$list_page; ?>" class="btn btn-secondary" type="button">
            <?php if ($su) echo '<i class="fa fa-list"></i> '; ?>List
        </a>
<?php } ?>

</div>
						
				</div>
			</div>
		</div>
					</div>
       
       