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
			<div id="dashboard-comment_block" class="portlet box blue">
				<div class="portlet-title">
					<div class="caption">
						<i class="glyphicon glyphicon-comment"></i> <small>Comments</small>
					</div>
				</div>
				<div class="portlet-body">
					<div class="scroller" style="height: 150px;" data-initialized="1">
						<div id="dashboard-comment_data" class="mt-comments">
						<template v-if="comment_count > 0">
						<div class="mt-comment" v-for="(comment, index) in comments">
							<div class="mt-comment-img">
								<img src="<?php echo base_url("assets/images/defaultAvatar.png"); ?>" width="50" height="50" />
							</div>
							<div class="mt-comment-body">
								<div class="mt-comment-info">
									<span class="mt-comment-author">{{comment.created_name}}</span>
									<span class="badge badge-danger" style="margin-left: 10px !important;" v-if="comment.message_count > 1">{{comment.message_count}} messages</span>
									<span class="mt-comment-date">{{comment.created_at}}</span>
								</div>
								<div class="mt-comment-text"><small>{{comment.current_message}}</small></div>
							</div>
						</div>
						</template>
						<template v-else>
						<div class="mt-comment">
							<div class="mt-comment-body">
								<div class="mt-comment-text"><strong>No available comment!</strong></div>
							</div>
						</div>
						</template>
					</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-6 col-md-6">
			<div class="portlet box blue">
				<div class="portlet-title">
					<div class="caption">
						<i class="glyphicon glyphicon-edit"></i><small>Activity Logs</small>
					</div>
				</div>
				<div class="portlet-body">
				<div class="scroller" style="height: 150px;" data-always-visible="1" data-rail-visible="0" data-initialized="1">
					<ul class="feeds">
						<li>
							<div class="col1">
								<div class="cont">
									<div class="cont-col1">
										<div class="label label-sm label-info">
											<i class="fa fa-check"></i>
										</div>
									</div>
									<div class="cont-col2">
										<div class="desc"> Activity logs under construction! </div>
									</div>
								</div>
							</div>
							<div class="col2">
								<div class="date"> Just now </div>
							</div>
						</li>
					</ul>
				</div>
				</div>
			</div>
		</div>
		</div>
	</section>
	<!--END CONTENT-->
	<script src="<?php echo base_url('node_modules/socket.io-client/dist/socket.io.js'); ?>"></script>
	<script>
	var tempSocket = false;
	if(tempSocket){
		var socket = io.connect('http://'+window.location.hostname+':6996');
		socket.on( 'update_dashboard' , function( data ) {
			if(data.reload == true){
				console.log(data);
				updateCurrentComments();
			}
		});
	}

	var _tempRecordCount = {};
	var _tempComments = {};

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
				tempCommentData.comments = Object.assign({}, json.data);
				tempCommentData.comment_count = json.count;
				App.unblockUI("#dashboard-comment_block");
			}
		});
	}
	var updateCurrentComments = function(){
		$.ajax({
			url: "<?php echo site_url("request/dashboard_unseen_comments_summary"); ?>",
			dataType: "json",
			global: false,
			beforeSend: function(){
				App.blockUI({
					target: "#dashboard-comment_block",
					boxed: !0,
					message: "Loading data, please wait..."
				});
			},
			success: function(json){
				tempCommentData.comments = Object.assign({}, json.data);
				tempCommentData.comment_count = json.count;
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
		data: { comments: _tempComments, comment_count: 0 },
		mounted: function(){

		}
	});

	jQuery(document).ready(function(){
		getCurrentRecordCount();
		getCurrentComments();
		$('.scroller').slimScroll({
			height: "180px"
		});
	});
	</script>
	</div>
</div>