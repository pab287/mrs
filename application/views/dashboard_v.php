<div class="page-content-wrapper">
	<div class="page-content" id="dashboard-page_content">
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
		<div id="dashboard-record_count">
		<?php for ($i=0; $i<sizeof($privileges); $i++) {
		if ($privileges[$i]->privilege_name == "view_request_status") { ?>
		<div class="row">
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 purple" href="<?php echo site_url("canvassing/company_list/pending"); ?>">
				<div class="visual">
				<i class="fa fa-bar-chart-o"></i>
				</div>
				<div class="details">
				<div class="number">
					<span class="tempCounterUp" v-bind:data-value="[counter.for_canvassing? counter.for_canvassing:0]">0</span></div>
				<div class="desc"> For Canvassing </div>
				</div>
				</a>
			</div>
			<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 yellow-crusta" href="<?php echo site_url("canvassing/company_list/canvassed"); ?>">
				<div class="visual">
				<i class="fa fa-comments"></i>
				</div>
				<div class="details">
				<div class="number">
					<span class="tempCounterUp" v-bind:data-value="[counter.canvassed? counter.canvassed:0]">0</span>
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
					<span class="tempCounterUp" v-bind:data-value="[counter.awarded? counter.awarded:0]">0</span>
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
					<span class="tempCounterUp" v-bind:data-value="[counter.cancelled? counter.cancelled:0]">0</span>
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
		if ($privileges[$i]->privilege_name == "cmd_approval") { ?>
		<div class="row">
			<div class="col-lg-3   col-md-4 col-sm-6 col-xs-12">
				<a class="dashboard-stat dashboard-stat-v2 red" href="<?php echo base_url("pr_head/pr_list/?status=pending"); ?>">
				<div class="visual">
				<i class="fa fa-bar-chart-o"></i>
				</div>
				<div class="details">
				<div class="number">
					<span class="tempCounterUp" v-bind:data-value="[counter.for_approval? counter.for_approval:0]">0</span>
				</div>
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
					<span class="tempCounterUp" v-bind:data-value="[counter.approved_pr? counter.approved_pr:0]">0</span>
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
				<span class="tempCounterUp" v-bind:data-value="[counter.done_po? counter.done_po:0]">0</span>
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
					<span class="tempCounterUp" v-bind:data-value="[counter.overdue_item? counter.overdue_item:0]">0</span>
				</div>
				<div class="desc"> Overdue Item</div>
				</div>
				</a>
			</div>
		</div>
		<?php }
		} ?>
		</div>
		<div class="row">
		<div class="col-6 col-md-6">
		<div id="dashboard-comment_block" class="portlet light bordered">
			<div class="portlet-title tabbable-line">
				<div class="caption">
					<i class="icon-bubbles font-dark hide"></i>
					<span class="caption-subject font-dark bold uppercase">Comments</span>
				</div>
			</div>
			<div class="portlet-body">
				<!-- BEGIN: Comments -->
				<div id="dashboard-comment_data" class="mt-comments">
					<template v-if="comments">
					<div class="mt-comment" v-for="(comment, index) in comments">
						<div class="mt-comment-img">
							<img src="<?php echo base_url("assets/images/defaultAvatar.png"); ?>" width="50" height="50" />
						</div>
						<div class="mt-comment-body">
							<div class="mt-comment-info">
								<span class="mt-comment-author">{{comment.created_name}}</span>
								<span class="mt-comment-date">{{comment.created_at}}</span>
							</div>
							<div class="mt-comment-text">{{comment.current_message}}</div>
						</div>
					</div>
					</template>
					<template v-else>
					<div class="mt-comment">
						<div class="mt-comment-body">
							<div class="mt-comment-text">No available comment(s)!</div>
						</div>
					</div>
					</template>
				</div>
				<!-- END: Comments -->
			</div>
		</div>
		</div>
		</div>
	</section>
	<!--END CONTENT-->
	<script>
	var _tempRecordCount = {};
	var getCurrentRecordCount = function(){
		$.ajax({
			url: "<?php echo site_url("dashboard/get_current_record_count"); ?>",
			dataType: "json",
			beforeSend: function(){
				App.blockUI({
					target: "#dashboard-page_content",
					boxed: !0,
					message: "Loading data, please wait..."
				});
			},
			success: function(json){
				tempDataCount.counter = Object.assign({}, json);
				tempDataCount.$mount();
				App.unblockUI("#dashboard-page_content");
			}
		});
	}

	var getCurrentComments = function(){
		$.ajax({
			url: "<?php echo site_url("request/dashboard_unseen_comments_summary"); ?>",
			dataType: "json",
			beforeSend: function(){
				App.blockUI({
					target: "#dashboard-comment_block",
					boxed: !0,
					message: "Loading data, please wait..."
				});
			},
			success: function(json){
				tempCommentData.comments = Object.assign({}, json);
				App.unblockUI("#dashboard-comment_block");
			}
		});
	}

	var tempDataCount = new Vue({
		el: "#dashboard-record_count",
		data: { counter: _tempRecordCount },
		mounted: function(){
			$('.tempCounterUp').counterUp({
				delay: 10,
				time: 1000,
			});
			setTimeout(function(){
			}, 200);
		}
	});

	var tempCommentData = new Vue({
		el: "#dashboard-comment_data",
		data: { comments: {} }
	});

	jQuery(document).ready(function(){
		getCurrentRecordCount();
		getCurrentComments();
	});
	
	</script>
	</div>
</div>