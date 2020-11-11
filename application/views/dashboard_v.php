<div class="page-content-wrapper">
	<div class="page-content">
	<div class="page-bar"></div>
	<!--START CONTENT HERE -JC -->
	<div class="clearfix"></div>
	<section class="content-header">
	  <h3>Dashboard</h3>
	  <ol class="breadcrumb">
		<li class="active"><i class="fa fa-dashboard"></i> Dashboard</li>
	  </ol>
	  <div class="content-notification"></div>
	</section>
	<section class="content">
		<?php
		for ($i=0; $i<sizeof($privileges); $i++) {
		if ($privileges[$i]->privilege_name == "view_request_status") { 

		?>
		<div class="row">
			<div class="col-lg-3   col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 purple" href="<?php echo site_url("canvassing/company_list/pending"); ?>">
				<div class="visual">
				<i class="fa fa-bar-chart-o"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="12,5"><?php print_r($this->Mrs_detail_m->get_pending_items()); ?></span> </div>
				<div class="desc"> Pending </div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<?php $redirectCanvass = "javascript:void(0);";
					if($this->core_layout->getUserPrivilege("mrs_view_cnvass_sheet")){
						$redirectCanvass = site_url("canvassing/company_list/canvassed");
					}
				?>
				<a class="dashboard-stat dashboard-stat-v2 yellow-crusta" href="<?php echo $redirectCanvass; ?>">
				<div class="visual">
				<i class="fa fa-comments"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="1349"><?php print_r($this->Mrs_detail_m->get_canvassed_items()); ?></span>
				</div>
				<div class="desc"> Canvassed</div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 blue" href="<?php echo site_url("canvassing/company_list/awarded"); ?>">
				<div class="visual">
				<i class="fa fa-shopping-cart"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="549"><?php print_r($this->Mrs_detail_m->get_awarded_items()); ?></span>
				</div>
				<div class="desc"> Awarded </div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 default" href="<?php echo base_url("mrs?status=CANCELLED"); ?>">
				<div class="visual">
				<i class="fa fa-shopping-cart"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="549"><?php print_r($this->Mrs_detail_m->get_cancelled_items()); ?></span>
				</div>
				<div class="desc"> Cancelled </div>
				</div>
				</a>
			</div>
		</div>
		<?php }
		} ?>
		<?php
		for ($i=0; $i<sizeof($privileges); $i++) {
		if ($privileges[$i]->privilege_name == "cmd_approval") { 

		?>
		<div class="row">
			<div class="col-lg-3   col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 red" href="<?php echo base_url("pr_head/pr_list/?status=pending"); ?>">
				<div class="visual">
				<i class="fa fa-bar-chart-o"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="12,5"><?php print_r($this->Mrs_detail_m->get_pending_pr2()); ?></span> </div>
				<div class="desc"> PR For Approval</div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 blue" href="<?php echo base_url("pr_head/pr_list/?status=approved"); ?>">
				<div class="visual">
				<i class="fa fa-comments"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="1349"><?php print_r($this->Mrs_detail_m->get_approved_pr2()); ?></span>
				</div>
				<div class="desc"> Approved PR</div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 blue" href="<?php echo base_url("pr_head/pr_list/?status=donepo"); ?>">
				<div class="visual">
				<i class="fa fa-comments"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="1349"><?php print_r($this->Mrs_detail_m->get_done_po()); ?></span>
				</div>
				<div class="desc"> DONE PO</div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 yellow" href="<?php echo base_url("mrs?status=OVERDUE"); ?>">
				<div class="visual">
				<i class="fa fa-comments"></i>
				</div>
				<div class="details">
				<div class="number">
					<span data-counter="counterup" data-value="1349"><?php print_r($this->Mrs_detail_m->get_overdue_items()); ?></span>
				</div>
				<div class="desc"> Overdue Item</div>
				</div>
				</a>
			</div>
		</div>

		<?php }
		} ?>
	</section>
	<!--END CONTENT-->
	</div>
</div>
