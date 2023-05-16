<div class="page-header navbar navbar-fixed-top">
<?php
$loggedIn = $this->core_layout->getUserLoggedIn();
if($loggedIn){
	$username = (isset($username) && $username)? $username: "---";
	$username = (isset($loggedIn["display_name"]) && $loggedIn["display_name"])? $loggedIn["display_name"]: $username;
	$_privileges = $this->core_layout->getPrivilege();
}
?>
	<!-- BEGIN HEADER INNER -->
	<div class="page-header-inner ">
		<!-- BEGIN LOGO -->
		<div class="page-logo">
			<a href="<?php echo site_url(); ?>Dashboard"><span>GC&amp;C MRS v1.0</span></a>
		</div>
		<div class="menu-toggler sidebar-toggler" style="float: left;"><span></span></div>
		<!-- END LOGO -->
		<!-- BEGIN RESPONSIVE MENU TOGGLER -->
		<a href="javascript:;" class="menu-toggler responsive-toggler" data-toggle="collapse" data-target=".navbar-collapse">
			<span></span>
		</a>
		<!-- END RESPONSIVE MENU TOGGLER -->
		<!-- BEGIN TOP NAVIGATION MENU -->
		<div class="top-menu">
			<ul class="nav navbar-nav pull-right">
				<li class="dropdown dropdown-user">
					<a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
						<!-- <img alt="" class="img-circle" src="<?php echo base_url();?>assets/layouts/layout/img/avatar3_small.jpg" /> -->
						<span class="username username-hide-on-mobile" id="display_name"> <?php echo $username; ?> </span>
						<i class="fa fa-angle-down"></i>
					</a>
					<ul class="dropdown-menu dropdown-menu-default">
						<li><a href="<?php echo site_url(); ?>Dashboard/logout"><i class="icon-key"></i>Log Out</a></li>
					</ul>
				</li>
				
				<!-- END USER LOGIN DROPDOWN -->
				<!-- BEGIN QUICK SIDEBAR TOGGLER -->
				<!-- DOC: Apply "dropdown-dark" class after below "dropdown-extended" to change the dropdown styte -->

				<!-- <li class="dropdown dropdown-quick-sidebar-toggler">
					<a href="javascript:;" class="dropdown-toggle">
						<i class="icon-logout"></i>
					</a>
				</li> -->
				
				<!-- END QUICK SIDEBAR TOGGLER -->
			</ul>
		</div>
		<!-- END TOP NAVIGATION MENU -->
	</div>
	<!-- END HEADER INNER -->
</div>
<!-- END HEADER -->
<!-- BEGIN HEADER & CONTENT DIVIDER -->
<div class="clearfix"> </div>
<!-- END HEADER & CONTENT DIVIDER -->
<div class="page-container">
	<!-- BEGIN SIDEBAR -->
	<div class="page-sidebar-wrapper">
		<!-- BEGIN SIDEBAR -->
		<!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
		<!-- DOC: Change data-auto-speed="200" to adjust the sub menu slide up/down speed -->
		<div class="page-sidebar navbar-collapse collapse">
			<!-- BEGIN SIDEBAR MENU -->
			<!-- DOC: Apply "page-sidebar-menu-light" class right after "page-sidebar-menu" to enable light sidebar menu style(without borders) -->
			<!-- DOC: Apply "page-sidebar-menu-hover-submenu" class right after "page-sidebar-menu" to enable hoverable(hover vs accordion) sub menu mode -->
			<!-- DOC: Apply "page-sidebar-menu-closed" class right after "page-sidebar-menu" to collapse("page-sidebar-closed" class must be applied to the body element) the sidebar sub menu mode -->
			<!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
			<!-- DOC: Set data-keep-expand="true" to keep the submenues expanded -->
			<!-- DOC: Set data-auto-speed="200" to adjust the sub menu slide up/down speed -->
			<ul class="page-sidebar-menu  page-header-fixed page-sidebar-menu-closed " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200">
				<!-- DOC: To remove the sidebar toggler from the sidebar you just need to completely remove the below "sidebar-toggler-wrapper" LI element -->
				<!-- BEGIN SIDEBAR TOGGLER BUTTON -->
				<li class="nav-item dashboard">
					<a href="<?php echo site_url("dashboard"); ?>" class="nav-link nav-toggle">
						<i class="fa fa-dashboard"></i><span class="title">DASHBOARD</span><span class="selected"></span>
					</a>
				</li>

				<li class="nav-item request_item">
					<a href="<?php echo site_url("request"); ?>" class="request_item nav-link nav-toggle">
						<i class="fa fa-file-text"></i><span class="title">Request (Item)</span><span class="selected"></span>
					</a>
				</li>
				<li class="nav-item request_rs">
					<a href="<?php echo site_url("mrs/viewmrs"); ?>" class="nav-link nav-toggle">
						<i class="fa fa-pencil-square-o"></i>
						<span class="title">Request (RS)</span>
						<span class="selected"></span>
					</a>
				</li>
				<?php if($this->core_layout->getUserPrivilege("mrs_view_cnvass_sheet")): ?>
				<li class="nav-item">
					<a href="javascript:void(0);" class="nav-link nav-toggle">
						<i class="fa fa-suitcase"></i>
						<span class="title">Canvass</span>
						<span class="selected"></span>
						<span class="arrow"></span>
					</a>
					<ul class="sub-menu">
						<li class="nav-item pending_items">
							<a href="<?php echo site_url('canvassing/company_list/pending'); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">For Canvassing</span>
								<span class="selected"></span>
							</a>
						</li>
						<?php if($this->core_layout->getUserPrivilege("view_awarding_items")): ?>
						<li class="nav-item canvassed_items">
							<a href="<?php echo site_url('canvassing/company_list/canvassed'); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">For Awarding</span>
								<span class="selected"></span>
							</a>
						</li>
						<?php endif; ?>
						<li class="nav-item awarded_items">
							<a href="<?php echo site_url('canvassing/company_list/awarded'); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Awarded Items</span>
								<span class="selected"></span>
							</a>
						</li>
					</ul>
					<?php /*** ?>
					<ul class="sub-menu">
						<li class="nav-item pending_items">
							<a href="<?php echo site_url('mrs/view_canvassed/pending'); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Canvassing Items</span>
								<span class="selected"></span>
							</a>
						</li>
						<?php if($this->core_layout->getUserPrivilege("view_awarding_items")): ?>
						<li class="nav-item canvassed_items">
							<a href="<?php echo site_url('mrs/view_canvassed/canvassed'); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Awarding Items</span>
								<span class="selected"></span>
							</a>
						</li>
						<?php endif; ?>
						<li class="nav-item awarded_items">
							<a href="<?php echo site_url('mrs/view_canvassed/awarded'); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Awarded Item List</span>
								<span class="selected"></span>
							</a>
						</li>
					</ul>
					<?php ***/ ?>
				</li>
				<?php endif; ?>
				<li class="nav-item pr_list">
					<a href="<?php echo site_url("pr_head/pr_list"); ?>" class="nav-link nav-toggle">
						<i class="fa fa-credit-card"></i>
						<span class="title">Purchase Order</span>
						<span class="selected"></span>
					</a>                                
				</li>
				<li class="nav-item">
					<a href="javascript:void(0);" class="nav-link nav-toggle">
						<i class="fa fa-files-o"></i>
						<span class="title">Master Files</span>
						<span class="selected"></span>
						<span class="arrow"></span>
					</a>
					<ul class="sub-menu">
					  <li class="nav-item mf_items">
							<a href="<?php echo site_url('inventoryitems'); ?>" class="nav-link ">
							   <i class="fa fa-file-text"></i>
								<span class="title">Items</span>
								<span class="selected"></span>
							</a>
						</li>
						<li class="nav-item mf_category">
							<a href="<?php echo site_url("itemcategory"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Category</span>
								<span class="selected"></span>
							</a>
						</li>
						<li class="nav-item mf_uom">
							<a href="<?php echo site_url("uom"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">UOM</span>
								<span class="selected"></span>
							</a>
						</li>
						<li class="nav-item mf_suppliers">
							<a href="<?php echo site_url("suppliers"); ?>" class="nav-link ">
							   <i class="fa fa-file-text"></i>
								<span class="title">Suppliers</span>
								<span class="selected"></span>
							</a>
						</li>
						<li class="nav-item mf_section">
							<a href="<?php echo site_url("section"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Project</span>
								<span class="selected"></span>
							</a>
						</li>
						<?php if($this->core_layout->getUserPrivilege("boqm_view")): ?>
							<li class="nav-item mf_boq">
								<a href="<?php echo site_url("boqm"); ?>" class="nav-link ">
									<i class="fa fa-file-text"></i>
									<span class="title">BOQ / BOM</span>
									<span class="selected"></span>
								</a>
							</li>
						<?php endif; ?>
						<?php if($this->core_layout->getUserPrivilege("logs_view")): ?>
							<li class="nav-item mf_logs">
								<a href="<?php echo site_url("logs"); ?>" class="nav-link ">
									<i class="fa fa-file-text"></i>
									<span class="title">Logs</span>
									<span class="selected"></span>
								</a>
							</li>
						<?php endif; ?>
						<?php if($this->core_layout->getUserPrivilege("archive_view")): ?>
							<li class="nav-item mf_archive">
								<a href="<?php echo site_url("archives"); ?>" class="nav-link ">
									<i class="fa fa-file-text"></i>
									<span class="title">Archives</span>
									<span class="selected"></span>
								</a>
							</li>
						<?php endif; ?>
					</ul>
				</li>
				<!-- li class="nav-item">
					<a href='<?php echo "http://".$_SERVER["HTTP_HOST"]."/portal"; ?>' class="nav-link nav-toggle">
						<i class="fa fa-globe"></i>
						<span class="title">GC&C Webportal</span>
					</a>
				</li -->                            
				<!-- end of List -->		
				<?php if ($group_id == "1" || $group_id == "2") { ?>
				<li class="heading">
					<h3 class="uppercase">Admin Menu</h3>
				</li>
				<li class="nav-item">
					<a href="javascript:;" class="nav-link nav-toggle">
						<i class="icon-settings"></i>
						<span class="title">Settings</span>
						<span class="arrow"></span>
					</a>                                
					<ul class="sub-menu">
					<?php if($this->core_layout->getUserPrivilege("Tblemployees_view")): ?>
						<li class="nav-item employees">
							<a href="<?php echo base_url("tblemployees"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Employees</span>
							</a>
						</li>
					<?php endif; ?>
					<?php if($this->core_layout->getUserPrivilege("View Users")): ?>
						<li class="nav-item users">
							<a href="<?php echo base_url("users"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Users</span>
							</a>
						</li>
					<?php endif; ?>
					<?php if($this->core_layout->getUserPrivilege("View Groups")): ?>
						<li class="nav-item groups">
							<a href="<?php echo site_url("user_groups"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Groups</span>
							</a>
						</li>
					<?php endif; ?>
					<?php if ($group_id == "1"): ?>
						<li class="nav-item privileges">
							<a href="<?php echo site_url("user_privileges"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Privileges</span>
							</a>
						</li>
					<?php endif; ?>
					<?php if($this->core_layout->getUserPrivilege("set_email")): ?>
						<!-- li class="nav-item email_template">
							<a href="<?php echo site_url("email_template"); ?>" class="nav-link ">
								<i class="fa fa-file-text"></i>
								<span class="title">Email Template</span>
							</a>
						</li -->
					<?php endif; ?>
					<?php if ($group_id == "1"): ?>
						<li class="nav-item telegram">
							<a href="<?php echo site_url("telegram_config"); ?>" class="nav-link ">
								<i class="fa fa-phone"></i>
								<span class="title">Telegram</span>
							</a>
						</li>
					<?php endif; ?>
					</ul>
				</li>
				<?php  }  ?>
			</ul>
			<!-- END SIDEBAR MENU -->
			<!-- END SIDEBAR MENU -->
		</div>
		<!-- END SIDEBAR -->
	</div>

	
	<!-- END SIDEBAR -->
	<!-- BEGIN CONTENT -->
