<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
  <div class="clearfix"></div>
<section class="content-header">
  <h3>Email Template - Listing</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Email Template - Listing</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
<!--- Content Starts Here -->
<div class="row">
	<div class="col-md-4">
		<div class="portlet box blue ">
			<div class="portlet-title">
			<div class="caption">
				<i class="fa fa-envelope"></i>Email</div>
			<div class="tools"></div>
			</div>
			<div class="portlet-body form">
			<!-- BEGIN FORM-->
			<form action="#" id="form_items" class="form-horizontal form-bordered form-row-stripped">
				<div class="box-body">
					<div class="form-group" style="margin-top: 15px;">
					  <label for="email_to">To Email</label>
					  <input type="email" class="form-control" id="email_to" placeholder="Enter Email">
					</div>
					<div class="form-group" style="margin-top: 15px;">
					  <label for="email_cc">Cc Email</label>
					  <input type="text" class="form-control" id="email_cc" placeholder="Enter Email">
					</div>
					<div class="form-group" style="margin-top: 15px;">
					  <label for="email_bcc">Bcc Email</label>
					  <input type="text" class="form-control" id="email_bcc" placeholder="Enter Email">
					</div>
				</div>
				<div class="box-footer text-right">
					 <button type="button" class="btn btn-success" id="SaveEmailAction"> <i class="fa fa-save"></i> Save</button>
				</div>
			</form>
			<!-- END FORM-->
			</div>
		</div>
	</div>
</div>
<!--- Content Ends Here -->
</section>
</div>
</div>
<style>
.box-body {
    border-top-left-radius: 0;
    border-top-right-radius: 0;
    border-bottom-right-radius: 3px;
    border-bottom-left-radius: 3px;
    padding: 15px;
}
.box-footer {
    border-top-left-radius: 0;
    border-top-right-radius: 0;
    border-bottom-right-radius: 3px;
    border-bottom-left-radius: 3px;
    border-top: 1px solid #f4f4f4;
    padding: 15px;
    background-color: #fff;
}
</style>