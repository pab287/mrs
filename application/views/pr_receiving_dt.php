<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<section class="content-header">
  <h3>Receiving</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Receiving - List</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="portlet light bordered">
		<div class="portlet-body">
			<table class="table table-bordered" 
				data-toggle="table"
				data-pagination="true"
				data-search="true"
				data-show-toggle="true"
				data-url="<?php echo site_url("pr_head/get_receiving_items"); ?>">
				<thead>
					<tr>
						<th data-field="prno" data-width="135px">PR NO</th>
						<th data-field="company" data-width="135px">Company</th>
						<th data-field="supplier">Supplier</th>
						<th data-field="qne_status" data-width="135px">QNE CODE</th>
						<th data-field="term" data-width="235px">Terms</th>
						<th data-field="action" data-width="75px" data-halign="center" data-align="center">Action</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</section>
</div>
<script>
jQuery(document).ready(function(){
	
});

jQuery(document).on("click", ".btnEditReceiving", function(){
	var id = $(this).data("id");
	window.open("<?php echo site_url("pr_head/pr_receiving_items"); ?>"+"/"+id, "_blank");
});
</script>
</div>