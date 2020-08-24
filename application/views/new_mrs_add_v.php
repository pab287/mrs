<?php $get = $this->input->get(); ?>
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<div class="clearfix"></div>
<!--START CONTENT HERE -JC -->
<section class="content-header">
  <h3>Request Item</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Request Item</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="tab-pane" id="tab_6">
	<div class="row">
	<div class="col-md-6">
	<div class="portlet box blue ">
	<div class="portlet-title">
	<div class="caption">
		<i class="fa fa-gift"></i>Request Form </div>
	<div class="tools"></div>
	</div>
	<div class="portlet-body form">
	<!-- BEGIN FORM-->
	<form action="#" id="form_items" class="form-horizontal form-bordered form-row-stripped">
	   <input type="hidden" name="mrsheadid"  id="mrsheadid">
		<input type="hidden" name="id">
		<div class="form-body">
			<div class="form-group">
				<label class="control-label col-md-3">MRS No </label>
				<div class="col-md-6">
				  <input type="text" class="form-control" name="mrs_no" placeholder="" readonly="" id="mrs_no" maxlength="150" />
				</div> 
			</div>
			<div class="form-group">
				<label class="control-label col-md-3">RS Date </label>
				<div class="col-md-6 ">
					<div class="input-group date dt_ndd_rsd">
						<input type="text" class="form-control" name="date_needed" id="date_needed" />
						<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
					</div>
				<input type="hidden" class="form-control" placeholder="" name="dep_code" id="dep_code" maxlength="150">
				<input type="hidden" class="form-control" placeholder="" name="domain_code" id="domain_code" maxlength="150">
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-md-3">Requested By <font color="red">*</font></label>
				<div class="col-md-6">
					<select name="employee" class="form-control select2" id="employee" data-placeholder="Select Requestor">
						<option selected disabled>Select Employee</option>
						<?php foreach($employee as $row){
							($row->employee_status=="Active" ? print('<option value="'.$row->id.'">'.$row->employee_name.'</option>'):''); 
						} ?>
						<option value="other">Others</option>
					</select>
				<input type="hidden" id="emp_val" name="emp_val">
				<input type="text" id="other_employee" class="form-control hidden" name="other_employee">
				  <div id="requested_by_v"></div>
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-md-3">RS No <font color="red">*</font></label>
				<div class="col-md-6">
				  <input type="text" class="form-control" name="mrs_controlno" placeholder="" id="mrs_controlno" maxlength="150" />
				  <div id="department_from_v"></div>
				</div>
			</div>
			<div class="form-group">
				  <label class="control-label col-md-3">Company <font color="red">*</font></label>
				  <div class="col-md-6">
					<select name="project" class="form-control select2" id="project" onchange="section_data()" data-placeholder="Select Company">
											  <option selected disabled>&nbsp;</option>
											  <?php foreach($project as $row) { echo '<option value="'.$row->code.'">'.$row->desc.'</option>'; } ?>
											  <option value="other">Others</option>
										  </select>
										  <input type="text" name="other_project" id="other_project" class="hidden form-control">
					<div id="requested_by_v"></div>
				  </div>
			</div>
			<div class="form-group">
				<label class="control-label col-md-3">Project <font color="red">*</font></label>
				<div class="col-md-6">
					<input type="hidden" id="sec_id">
<<<<<<< HEAD
				  	<select name="sectionx" class="form-control" id="section" onchange="section_change()" data-placeholder="Select Section"></select>
					<select name="sub_section" id="sub_section" class="hidden form-control"></select>
					<input type="text" name="other_section" id="other_section" class="hidden form-control" autocomplete="off" />
=======
				  	<select name="sectionx" class="form-control select2" id="section" onchange="section_change()" data-placeholder="Select Project"></select>
					<input type="text" name="other_section" id="other_section" class="hidden form-control">
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
				  <div id="requested_by_v"></div>
				</div>
			</div>
			<div class="form-group">
				<label class="control-label col-md-3">Delivery Location <font color="red">*</font></label>
				<div class="col-md-6">
<<<<<<< HEAD
					<select name="deliverylocation" class="form-control" id="deliverylocation">
						<option selected disabled>Select Delivery Location </option>
						<?php foreach($location as $row) { echo '<option value="'.$row->location.'">'.$row->location.'</option>'; } ?> 
						<option value="other">Other</option>
					</select>
					<div id="requested_by_v">
				  		<input type="text" name="del_input" id="del_input" class="form-control hidden" autocomplete="off" />
					</div>
=======
				 <select name="deliverylocation" class="form-control select2" id="deliverylocation" data-placeholder="Select Delivery Location">
											<option selected disabled>&nbsp;</option>
										 <?php foreach($location as $row) { echo '<option value="'.$row->location.'">'.$row->location.'</option>'; } ?> 
										   <option value="other">Others</option>
										</select>
				  <div id="requested_by_v"><input type="text" name="del_input" id="del_input" class="form-group hidden"></div>
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
				</div>
			</div>
			<div class="form-group">
			   <label class="control-label col-md-3">Purpose <font color="red">*</font></label>
				<div class="col-md-6">
					<select name="purpose_item" class="form-control select2" id="purpose_item" data-placeholder="Select Purpose">
						<!-- <select name="purpose_item" class="form-control" id="purpose_item" onchange="purpose()"> -->
						<option selected disabled>&nbsp;</option>
						<?php foreach($purpose as $row) { echo '<option value="'.$row->purpose.'">'.$row->purpose.'</option>'; } ?>
					</select>
				  <div id="requested_by_v"></div>
					<textarea name="other_purpose" id="other_purpose" class="form-control" rows="10" style="resize: none;"></textarea>
				</div>
			</div>
		</div>
		<div class="form-actions text-right">
			<?php if(isset($get["id"]) && $get["id"] !== "0"): ?>
			 <button type="button" class="btn btn-lg btn-info pull-left" onclick="new_request()" style="" id="newRequest"> <i class="fa fa-plus"></i> New Request</button>
			<?php endif; ?>
			 <button type="button" class="btn btn-lg btn-success" onclick="save_mrshead()" style="" id="SaveBtn"> <i class="fa fa-save"></i> Save</button>
			 <button type="button" class="btn btn-lg btn-danger" id="isCancel" onclick="close_req()" style=""><i class="fa fa-close"></i> Close</button>&nbsp;
			<div class="row">
				<div class=" col-md-9t">                                                                      
				</div>
			</div>
		</div>
	</form>
	<!-- END FORM-->
	</div>
	</div>
	  </div>
	  <div class="col-md-6">
		<div class="row">
		<div class="col-md-12">
			<!-- BEGIN CONDENSED TABLE PORTLET-->
			<div class="portlet box red">
				<div class="portlet-title">
					<div class="caption">
						<i class="fa fa-picture"></i> Request Item
					</div>
					<ul class="nav nav-tabs">
						<li class="active">
							<a href="#tab_items" data-toggle="tab" aria-expanded="true"> Items </a>
						</li>
						<li id="comment_counter">
							<a href="#tab_comments" data-toggle="tab">
								Comments
								<span v-if="counter > 0" class="badge badge-warning" v-text="counter">0</span>
							</a>
						</li>
					</ul>					
				</div>
				<div class="portlet-body">
					<div class="tab-content">
						<div class="tab-pane active" id="tab_items">
						<div id="toolbar-pr_new">
							<button type="button" class="btn btn-sm btn-info hidden" id="isAddDetails" onclick="new_item()" style=""><i class="fa fa-plus"></i> Add Item</button>
						</div>
						<table id="table" class="table table-striped table-bordered table-hover" 
							data-toolbar="#toolbar-pr_new" 
							data-search="true" 
							data-pagination="true"
							data-mobile-responsive="true"
							data-check-on-init="true"
							data-page-list="[10, 25, 50, 100, ALL]"
							data-row-style="rowStyle">
						<thead>
						<tr>
						<!--  <th data-field="code">Stock Code</th> -->
							<th data-field="qty">Quantity</th>
							<th data-field="srv">Served</th>
							<th data-field="desc">Description</th>
							<th data-field="st">status</th>
							<th data-field="action" style="width:100px;">Action</th>
						</tr>
						</thead>
						<tbody>
						</tbody>
						</table>
						<div class="form-actions" style="padding: 0px 10px;">
							<div class="row">
								<div class="col-md-offset-3 col-md-9">
							<button type="button" id="CancelBtn" class="btn btn-lg btn-warning hidden pull-right" onclick="cancel_modal()"> <i class="glyphicon glyphicon-ban-circle"></i> Cancel</button>
							<button type="button" id="DeleteBtn" class="btn btn-lg btn-danger hidden pull-right" onclick="delete_modal()"> <i class="glyphicon glyphicon-trash"></i> Delete</button>
								</div>
							</div>
						</div>
						</div>
						<div class="tab-pane" id="tab_comments">
							<div class="scroller" style="height: 310px; max-height: 310px;" data-always-visible="1" data-rail-visible1="1">
								<div id="comment-section" class="mt-comments">
									<template v-if="count > 0">
										<div class="mt-comment" v-for="(row, index) in rows">
											<div class="mt-comment-img">
												<img src="<?php echo base_url("assets/images/defaultAvatar.png"); ?>" width="50" height="50">
											</div>
											<div class="mt-comment-body">
												<div class="mt-comment-info">
													<span class="mt-comment-author">{{row.created_name}}</span>
													<span class="mt-comment-date">{{row.created_at}}</span>
												</div>
												<template v-if="row.status == 1">
													<div class="mt-comment-text">{{row.message}}</div>
													<div class="mt-comment-details">
														<span class="mt-comment-status">&nbsp;</span>
														<ul class="mt-comment-actions mt-comment-actions_float" v-if="row.has_action === true">
															<li><button type="button" class="btn btn-sm btn-circle btn-icon-only btn-outline red" v-bind:data-id="row.id" v-on:click="remove_comment(row.id)"><i class="fa fa-trash"></i></button></li>
														</ul>
													</div>
												</template>
												<template v-else>
													<div class="mt-comment-text">
														<div class="alert alert-danger">
														This comment has been <strong>Removed!</strong></div>
														</div>
												</template>
											</div>
										</div>
									</template>
									<template v-else>
										<div class="mt-comment">
											<div class="mt-comment-body">
												<div class="mt-comment-text">No comment(s) found!</div>
											</div>
										</div>
									</template>
								</div>
							</div>
							<div class="chat-form">
								<div class="input-cont">
									<input id="item-comment" class="form-control" type="text" placeholder="Type a message here" maxlength="90" />
								</div>
								<div class="btn-cont">
									<span class="arrow"></span>
									<a href="javascript:void(0);" class="btn blue icn-only setCurrentItemComment">
										<i class="fa fa-check icon-white"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- END CONDENSED TABLE PORTLET-->
		</div>
		</div>
		<div class="row attachments hidden">
			<div class="col-md-12">
				<div class="portlet box blue ">
					<div class="portlet-title">
						<div class="caption"><i class="fa fa-gift"></i>Attachments</div>
						<div class="tools"><a href="javascript:void(0);" class="collapse"></a></div>
					</div>
				<div class="portlet-body">
					<!-- BEGIN FORM-->
					<div id="toolbar-add_file">
						<span class="btn btn-info fileinput-button">
							<i class="glyphicon glyphicon-plus"></i>
							<span> Add File</span>
							<input id="fileupload" type="file" name="files[]" multiple>
						</span>
					</div>
					<table id="table2" class="table table-striped table-bordered table-hover" 
						data-pagination="true"
						data-toolbar="#toolbar-add_file" 
						data-mobile-responsive="true"
						data-check-on-init="true"
						data-page-list="[10, 25, 50, 100, ALL]"
						data-row-style="rowStyle">
						<thead>
							<tr>
								<th data-field="file">Uploaded File</th>
								<th data-field="action" data-width="75px" data-align="center">Action</th>
							</tr>
						</thead>
					</table>
					<!-- END FORM-->
				</div>
				</div>
			</div>
		</div>
	  </div>
	</div>
	 </div>
</section>
<!--END CONTENT-->
</div>
</div>
<script type="text/javascript">
var section_id;
$(document).ready(function() {
	$("#employee").select2({ width: "100%" });
	$("#project").select2({ width: "100%" });
	$("#section").select2({ width: "100%" });

	$("#deliverylocation").select2({ width: "100%" })
	.on("select2:select", function(e){
		var currentValue = e.target.value;
		if(currentValue == "other"){
			$("#del_input").removeClass("hidden").val("");
		}else{
			$("#del_input").addClass("hidden").val("");
		}
	});

	$("#purpose_item").select2({ width: "100%" });
	$("#category_f").select2({ width: "100%" });
	$("#urgency_f").select2({ width: "100%" });
	$("#urgency_type_f").select2({ width: "100%" });
	uploads();

	var new_date3 = moment(moment(), "MMM DD, YYYY").add('days', 7);
	$("#date_needed2").val( new_date3.format("MMM DD, YYYY"));

	search_item();
	configCalendarControl();

	$('#employee').select2().val(<?php echo $emp_id; ?>).trigger("change");
	$('#employee').prop('disabled',true);   
	$("#emp_val").val(<?php echo $emp_id; ?>);

	 <?php
	  for ($i=0; $i<sizeof($privileges); $i++) { 
		if ($privileges[$i]->privilege_name == "is_admin") 
		{                
	?>
		$('#employee').prop('disabled',false);    
	<?php
		}               
	?>
	<?php
	}
	?>

	 $("#employee").change(function(){
	$("#emp_val").val($('#employee').val());

	if($("#employee").val()=="other")
	{
	$("#other_employee").removeClass("hidden");
	}else{
	$("#other_employee").addClass("hidden");
	}
	});

	 $("#employee").change(function() {
	$.ajax({
		url: "<?php echo site_url('Mrsdetails/getEmployeeDetail')?>/" + $("#employee").val(),
		type: "GET",
		dataType: "JSON",
		success: function(data) {
		 console.log(data);
		 if(typeof data !== "undefined" && data){
			 $("#dep_code").val(data.department_code);
			 $("#domain_code").val(data.domain_code);			 
		 }
		},
		error: function(jqXHR, textStatus, errorThrown) {
			if(errorThrown){ toastr.error(errorThrown); }
		}
	});
	});
	var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };

<<<<<<< HEAD
detail(getUrlParameter('id')); 
documents(getUrlParameter('id'));
$('#quantity_f').mask('#,##0.00', {reverse: true});
=======
	detail(getUrlParameter('id')); 
	documents(getUrlParameter('id'));
	setTimeout(function(){
		$(".form-control.select2").select2({ width: "100%", placeholder : "Choose an option" });
		getCurrentSelect2Data();
	}, 50);
	getCurrentComments();
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
});

  function detail(id) {
	if (id != 0)
	{
	  $(".attachments").removeClass('hidden');
	  $("#last_id").val(id);
		$("#mrsheadid").val(id);
		 $('#isAddDetails').removeClass('hidden');
		 $('#send_email').removeClass('hidden');
		 $('#isCancel').removeClass('hidden');
		 $('#CancelBtn').removeClass('hidden');
		 $('#compose').removeClass('hidden');
		 $('#btnComment').removeClass('hidden');
		 $('#btnApprovedByFinance').removeClass('hidden');
		 $("#SaveBtn").addClass('hidden');
	   

		 $.ajax({
			 url: "<?php echo site_url('Mrsdetails/ajax_list')?>"+"/"+id,
			 type: "POST",
			 dataType: "JSON",
			 success: function(data) {
				 var a = new Array();
				 for (x = 0; x < data.data.length; x++) {
					 a[x] = {
						 "qty": data.data[x][0],
						 "uom": data.data[x][1],
						 "item_code": data.data[x][2],
						 "desc": data.data[x][3],
						 "spec": data.data[x][4],
						 "st": data.data[x][5],
						 "action": data.data[x][6],
						 "srv": data.data[x][8],
					 };
				 }
				 $('#table').bootstrapTable({
					 data: a
				 });
				 $('#table').bootstrapTable('hideColumn', 'id');
				 $('#table').bootstrapTable('hideColumn', 'st');
			 },
			 error: function(jqXHR, textStatus, errorThrown) {
				 if(errorThrown){ toastr.error(errorThrown); }
			 }
		 });

		 $.ajax({
		   url: "<?php echo site_url('Mrsdetails/ajax_editMRS')?>"+"/"+id,
		   type: "GET",
		   dataType: "JSON",
		   success: function(data) {
			   if (data != null) {
				   $('#mrs_no').val(data.mrsnumber);
				   $("#date_needed").val(data.date_needed);
				   $("#mrs_no").attr("disabled", true);
				   $('#mrs_controlno').val(data.mrscontrolno);
				   $('#deliverylocation').val(data.delivery_location);
				   $('[name="dep_code"]').val(data.department_code).trigger("chosen:updated");
				   $('[name="domain_code"]').val(data.domain_code).trigger("chosen:updated");                
				   $('#recommendedby').val(data.recommend_by);               
					if($("#employee option[value='"+data.prepared_by+"']").length > 0)
					{ 
					   $('#employee').select2().val(data.prepared_by).trigger("change");
					}else{
					   $('#employee').select2().val("other").trigger("change");
						  $("#other_employee").val(data.prepared_by);
						  $("#other_employee").removeClass('hidden');
					}
				   if($("#project option[value='"+data.project+"']").length > 0)
						{
						   $('#project').select2().val(data.project).trigger("change");
						}else{
						  $('#project').select2().val("other").trigger("change");
						  $("#other_project").val(data.project);
						  $("#other_project").removeClass('hidden');
					}
				   $('#purpose').select2().val(data.purpose).trigger("change");
				   if($("#deliverylocation option[value='"+data.delivery_location+"']").length > 0)
					{
					   $('#deliverylocation').select2().val(data.delivery_location).trigger("change");
					}else{
					   $("#del_input").removeClass('hidden');
					   $("#del_input").val(data.delivery_location);
					}
					$("#other_section").val(data.section);                
				   $('#urgent').select2().val(data.urgent_type).trigger("change");
					$("#sec_id").val(data.section);
					section_id = data.section;
					section_data();
<<<<<<< HEAD
					if(typeof data.other_location !=="undefined" && data.delivery_location == "other"){
						$("#del_input").removeClass("hidden").val(data.other_location);
					}
						  $("#other_purpose").val(data.purpose_reason);
				   $('[name="purpose_item"]').select2({width:'100%'}).val(data.purpose).trigger("change");
=======

					$("#other_purpose").val(data.purpose_reason);
				   	$('[name="purpose_item"]').select2({width:'100%'}).val(data.purpose).trigger("change");
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
				   if (data.checked_by != null) {
					   $("#isChecked").addClass("hidden");
					   $("#isSaveMrs").addClass("hidden");
					   $("#isAddDetails").addClass("hidden");
					   $("#mrs_controlno").attr("disabled", true);
					   $("#date_requested").data("DateTimePicker").disable();
					   $("#date_needed").data("DateTimePicker").disable();
				   } else {
					   $("#isApproved").addClass("hidden");
					   $("#isCancelled").addClass("hidden");
				   }

				   if(data.status=="CANCELLED"){
						$("#isCancel").addClass('hidden');
						$("#isAddDetails").addClass('hidden');
				   }


				  <?php for ($i=0; $i<sizeof($privileges); $i++) { 
					  if ($privileges[$i]->privilege_name == "approved_by_purchaser"){ ?>
					 if(data.status=="Approved by Head"){
					   $('#btnApprovedByPurchaser').prop('disabled', false);
				   }
				  <?php } } ?>


				   
				   if (data.isUrgent == 1) {
					   $('#isUrgent').bootstrapSwitch('state', true);
				   } else {
					   $('#isUrgent').bootstrapSwitch('state', false);
				   }
				   if (data.isBudgeted == 1) {
					   $('#isBudgeted').bootstrapSwitch('state', true);
				   } else {
					   $('#isBudgeted').bootstrapSwitch('state', false);
				   }
				   $('#status').val(data.status);
				   $('#purpose').val(data.purpose);
				   $('#remarks').val(data.Remarks);
				<?php
					for ($i=0; $i<sizeof($privileges); $i++) { 
					  if ($privileges[$i]->privilege_name == "Mrs_edit") 
					  {                
				?>
				 $("#SaveBtn").removeClass('hidden');
	   <?php }  }?>
					var tempId = parseInt(data.other_section);
					if(typeof data.other_section !== "undefined" && typeof data.parent_section !== "undefined" &&
					$.isNumeric(tempId) && data.parent_section !== ""){
						$("#sub_section").select2({
							width: "100%",
							placeholder: "Select an option",
							ajax: {
								url: "<?php echo site_url("section/get_parent_section_data"); ?>",
								global: false,
								dataType: "json",
								delay: "250",
								data: function (params) {
									params.parent_id = data.section;
									return params;
								}
							}
						});
						var tempSection = new Option(data.parent_section, data.other_section, false, true);
						$("#sub_section").empty().append(tempSection).trigger("change");
					}else{
						$("#sub_section")
						.empty()
						.select2()
						.select2("destroy");
					}
			   } else {
				   $("#mrs_no").attr("disabled", true);
			   }
		   },
		   error: function(jqXHR, textStatus, errorThrown) {
			   if(errorThrown){ toastr.error(errorThrown); }
		   }
	   });
	}else{
		$("#table").bootstrapTable();
	}                
  }

  function documents (id) {
	$.ajax({
		 url: "<?php echo site_url('Mrsdetails/ajax_list_docu')?>"+"/"+id,
		 type: "GET",
		 dataType: "JSON",
		 global: false,
		 success: function(data) {
			var a = new Array();
			for (x = 0; x < data.data.length; x++) {
				a[x] = {
					"file": data.data[x][0],
					"action": data.data[x][1], 
				};
			}
			$('#table2').bootstrapTable({ data: a });
			$('#table2').bootstrapTable('load',a);
		 },
		 error: function(jqXHR, textStatus, errorThrown) {
			 if(errorThrown){ toastr.error(errorThrown); }
		 }
	 });
  }


  function configCalendarControl() {
	var d = new Date();
	var y = d.getFullYear();
	var m = d.getMonth()+1;
	var t = d.getDate();
	$(".dt_ndd").datetimepicker({
		   format: "MMM DD, YYYY",
		   locale: "en",
		   minDate : moment(),
		   allowInputToggle: true,
		   disabledDates: [
			  new Date(y, m - 1, t),
			  new Date(y, m - 1, t+1),
			  new Date(y, m - 1, t+2),
			  new Date(y, m - 1, t+3),
			  new Date(y, m - 1, t+4),
			  new Date(y, m - 1, t+5),
			  new Date(y, m - 1, t+6),
		  ]
	});
	$(".dt_ndd_rsd").datetimepicker({
		   format: "MMM DD, YYYY",
		   locale: "en",
		   allowInputToggle: true,
	});
	var new_date1 = moment(moment(), "MMM DD, YYYY").add('days', 7);
	var new_date2 = moment(moment(), "MMM DD, YYYY");

	 $("#date_needed").val( new_date2.format("MMM DD, YYYY"));
 }

function section_data(){
	var grpCode = $("#project").val();
	var sec_id = $("#sec_id").val();
	$("#sub_section")
		.empty()
		.select2()
		.select2("destroy");

	if(grpCode=="other"){
		$("#other_project").removeClass('hidden');
		$("#other_section").removeClass('hidden');
		$("#other_section").val('');
	}else{
		$("#other_project").addClass('hidden');
		$("#other_section").addClass('hidden');
		$("#other_project").val('');
	}

<<<<<<< HEAD
	$.ajax({
		url: "<?php echo site_url('Mrsdetails/get_section_by_project')?>"+"/"+grpCode+"/true",
		type: "GET",
		dataType: "JSON",
		success: function(data) {
			$("#section").empty();
			$('#section').append($("<option selected disabled>Select Section</option>"));
			var tempData = [];
			$.each(data, function(key, value) {
				var tempRow = { id: value.id, text: value.desc };
				tempData.push(tempRow);
			});

			$("#section").select2({ data: tempData })
			.on("select2:select", function(e){
				var tempSectionId = e.target.value;
				$.ajax({
					url: "<?php echo site_url("section/get_parent_section_by_id"); ?>"+"/"+tempSectionId,
					dataType: "json",
					success: function(json){
						if(json.response){
							$("#sub_section").select2({
								width: "100%",
								placeholder: "Select an option",
								ajax: {
									url: "<?php echo site_url("section/get_parent_section_data"); ?>",
									global: false,
									dataType: "json",
									delay: "250",
									data: function (params) {
										params.parent_id = tempSectionId;
										return params;
									}
								}
							});
							$("#sub_section").val("").trigger("change");
						}else{
							$("#sub_section")
							.empty()
							.select2()
							.select2("destroy");
						}
					}
				});
			});

			$('#section').append($("<option value='other section'>Other Section</option>"));
			if($("#section option[value='"+sec_id+"']").length > 0){
				$('#section').select2().val(sec_id).trigger("change");
				$("#other_section").val(sec_id);
			}

			if($("#section option[value='"+sec_id+"']").length == 0){
				$('#section').select2().val('other section').trigger("change");
				$("#other_section").val(sec_id);
			}
		},
		error: function(jqXHR, textStatus, errorThrown) {
			if(errorThrown){ toastr.error(errorThrown); }
		}
	});
=======
		 $.ajax({
			 url: "<?php echo site_url('Mrsdetails/get_section_by_project')?>"+"/"+grpCode,
			 type: "GET",
			 dataType: "JSON",
			 success: function(data) {
				 $("#section").empty();
				 $('#section').append($("<option selected disabled>&nbsp;</option>"));
				 $.each(data, function(key, value) {
					 var data = [{ id: value.id, text: value.desc }];
					 $("#section").select2({ data: data });
				 });

				$('#section').append($("<option value='other'>Others</option>"));
				if($("#section option[value='"+sec_id+"']").length > 0){
					$('#section').select2().val(sec_id).trigger("change");
					$("#other_section").val(sec_id);
				}

				if($("#section option[value='"+sec_id+"']").length == 0){
					$('#section').select2().val('other').trigger("change");
					$("#other_section").val(sec_id);
				}
			 },
			 error: function(jqXHR, textStatus, errorThrown) {
				 if(errorThrown){ toastr.error(errorThrown); }
			 }
		 });
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
}

	function section_change(){        
		$("#other_section").val($("#section").val());     
		if($("#section").val()=="other"){
			$("#other_section").removeClass('hidden');
			$("#other_section").val('');
		}else{
			$("#other_section").addClass('hidden');
		}
	}

   function save_mrshead()
   {

	  var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };

	 var url;
	 if (getUrlParameter('id') != 0) {
		 url = "<?php echo site_url('Mrsdetails/ajax_updateMRS')?>";
	 } else {
		 url = "<?php echo site_url('Mrsdetails/ajax_addMRS')?>";
	 }
	 if (validateFields() != "empty") {
		$("#date_requested").removeClass("has-error");
		$("#date_needed").removeClass("has-error");
		$("#mrs_controlno").removeClass("has-error");
		$("#prepby").removeClass("has-error");

		$("#purposemsg").removeClass("has-error");
		$("#remarksmsg").removeClass("has-error");

		$.ajax({
			url: url,
			type: "POST",
			data: $('#form_items').serialize(),
			dataType: "JSON",
			success: function(data) {
			if(data.rs_stat!=null){
				toastr.error("RS number already in use, please edit and save again!");
			}
			else{
				$("#last_id").val(data.lastInsertedId);
				$("#mrs_number_get").val(data.mrs_number);
				toastr.success('Request item has been saved','Request Item');
				window.location.replace("<?php echo site_url('Mrsdetails?id=')?>" + data.lastInsertedId);

			}
			
			},
			error: function(jqXHR, textStatus, errorThrown) {
				if(errorThrown){ toastr.error(errorThrown); }
			}
		});
	 } else {
		toastr.error('Please fill in or fill out empty fields!','Request Item');
	 }
 }

 function validateFields() {
   var dateNeeded = $('[name="date_needed"]').val();
   var prepared_by = $("#employee").val();
   var rsno = $("#mrs_controlno").val();
   var purpose = $("#purpose_item").val();
   var other_purpose = $("#other_purpose").val();
   var project = $("#project").val();
   var delivery_location = $("#deliverylocation").val();
   var section = $("#section").val();
   var urgent = $("#urgent").val();

   var del_input = $("#del_input").val();
   var delLoc = deliverylocation;
   if(del_input!=null){
	  delLoc = del_input;
   }
	if (prepared_by == null || rsno == null || section == null ||  purpose == null || project == null || delivery_location == null) {
		if(urgent=="Not Urgent"&&dateNeeded==""){ $(".dt_ndd").addClass("has-error"); }
		if(urgent!="Not Urgent"){ $(".dt_ndd").removeClass("has-error"); }
		$("#mrs_controlno").addClass('has-error');
		$("#dlmsg").addClass('has-error');
		$($('#employee').data('select2').$container).addClass('error');
		$("#purposemsg").addClass("has-error");
		$($('#project').data('select2').$container).addClass('error');
		$($('#deliverylocation').data('select2').$container).addClass('error');
		return "empty";
	}	
}

function new_item(){
  $("#item_tbl").addClass('hidden');
  $("#searchItemBtn").prop('disabled',true);
  $(".item_result").removeClass('hidden');
  $("#requested_qty").val(""); 
  $(".footer-supp").removeClass("hidden");
  $("#description").val("");
  $("#uomitem").val("");
  $("#brand").val("");
  $("#specs").val("");
  save_method = 'add';
  
  $("#detailDiv :input[type='text']").attr("disabled", false);
  $("#detailDiv :input").attr("disabled", false);
  $('#modal_form_item').modal('show');
  $("#supplierDiv").addClass("hidden");
  
  /*** $("#purpose_item").val(""); ***/
  
  $("#ponum").val("");
  $("#ponum").attr("readonly",true);
  $("#purpose2").val("");
  $('[name="uomitem"]').select2({width:'100%'}).val("").trigger("change");
  $('[name="item_cat"]').select2({width:'100%'}).val("").trigger("change");
  $('[name="urgent"]').select2({width:'100%'}).val("").trigger("change");
  
  /*** $('[name="purpose_item"]').select2({width:'100%'}).val("").trigger("change"); ***/
  
  $('[name="urgency_f"]').select2({width:'100%'}).val("Regular").trigger("change");
  $('[name="urgency_type_f"]').select2({width:'100%'}).val("").trigger("change");
  $('[name="category_f"]').select2({width:'100%'}).val("").trigger("change");
  $('#form_detils')[0].reset();
  
  if(save_method == 'add'){
	$("#modal_form_item").find(".modal-title").text("Add Item");
	$("#modal_form_item").find("select#item_request").empty();
	
	  var _modalFooter = $("#modal_form_item").find(".modal-footer");
	  if(typeof _modalFooter !== "undefined"){
		  var _btnSaveContinue = _modalFooter.find(".btnSaveContinue");
		  if(_btnSaveContinue.length == 0){
			  var _buttonSaveContinue = "<button type='button' class='btn btn-warning btnSaveContinue'>Save and Continue</button>";
			  _modalFooter.prepend(_buttonSaveContinue);
		  }  
	  }
  }
}

$(document).on("click", ".btnSaveContinue", function(){
	if(save_method == "add"){
		var getUrlParameter = function getUrlParameter(sParam) {
			var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			sURLVariables = sPageURL.split('&'), sParameterName, i;
			
			for (i = 0; i < sURLVariables.length; i++) {
				sParameterName = sURLVariables[i].split('=');
				if (sParameterName[0] === sParam) {
					return sParameterName[1] === undefined ? true : sParameterName[1];
				}
			}
		};

		var form = $("form#form_detils");
		var url = "<?php echo site_url('Mrsdetails/ajax_addMRSDetails')?>";
		
		if (requiredFields() !== "empty") {
		 $.ajax({
			 url: url,
			 type: "POST",
			 data: form.serialize(),
			 dataType: "JSON",
			 success: function(data) {
				 $.ajax({
					 url: "<?php echo site_url('Mrsdetails/ajax_list')?>"+"/"+getUrlParameter('id'),
					 type: "POST",
					 dataType: "JSON",
					 success: function(data) {
					   var a = new Array();
						for (x = 0; x < data.data.length; x++) {
							a[x] = {
								"qty": data.data[x][0],
								"uom": data.data[x][1],
								"item_code": data.data[x][2],
								"desc": data.data[x][3],
								"spec": data.data[x][4],
								"status": data.data[x][5],
								"action": data.data[x][6],
							};
						}

						$('#table').bootstrapTable("load", a);
						$('#table').bootstrapTable('hideColumn', 'id');
						$('#table').bootstrapTable('hideColumn', 'st');
						$('#table').bootstrapTable({ data: a });
						$('#table').bootstrapTable('load', a);
					 
						toastr.success('Request item has been added', 'Request Item');
						form.get(0).reset();
						
						var _category = $("#category_f");
						var _urgency = $("#urgency_f");
						
						if(typeof _category !== "undefined"){
							var select2 = _category.select2();
							select2.val("").trigger("change");
						}
						if(typeof _urgency !== "undefined"){
							var select2 = _urgency.select2();
							select2.val("").trigger("change");
						}
						
					}, error: function(jqXHR, textStatus, errorThrown) {
						if(errorThrown){ toastr.error(errorThrown); }
					}
					});
				}, error: function(jqXHR, textStatus, errorThrown) {
					if(errorThrown){
						toastr.error(errorThrown);
					}
				}
			});
		}else{ toastr.error("Please fill in or fill outs empty fields"); }
	}
});

function rowStyle(row, index) {
	var classes = ['active', 'success', 'info', 'warning', 'danger','default'];                
	if ( row.st=="CANCELLED") {
		return { classes: classes[0] };
	}
	return {};
}


function search_item(){
	$("#item_f").autocomplete({
	 source: function(request, response) {
		 $.ajax({
			 url: "<?php echo site_url('Inventoryitems/searchitem')?>",
			 data: {
				 term: $("#item_f").val(),
			 },
			 dataType: "json",
			 type: "POST",
			 global: false,
			 success: function(data) {
				 var id;
				 var uom;
				 var resp = $.map(data, function(obj) {
					 uom = obj.uom;
					 return obj.item_description;
				 });
				 response(resp.slice(0, 100));
				 console.log(uom);
				 $("#item_f").focusout(function() {
					$("#uom_f").val(uom);
				 });
			 }
		 });
	 },
	 minLength: 2,
	 scroll:true
	});
}

function close_req(){
   /*** location = "<?php echo site_url('request'); ?>"; ***/
   window.close();
}

function save_item(){
	 var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };
	 var url;
	 if (save_method == 'add') {
		 url = "<?php echo site_url('Mrsdetails/ajax_addMRSDetails')?>";
	 } else {
		 url = "<?php echo site_url('Mrsdetails/ajax_update')?>";
	 }

	 if (requiredFields() != "empty") {
		 $.ajax({
			 url: url,
			 type: "POST",
			 data: $('#form_detils').serialize(),
			 dataType: "JSON",
			 success: function(data) {
				 $('#modal_form_item').modal('hide');
				 $.ajax({
					 url: "<?php echo site_url('Mrsdetails/ajax_list')?>"+"/"+getUrlParameter('id'),
					 type: "POST",
					 dataType: "JSON",
					 success: function(data) {
						var a = new Array();
						for (x = 0; x < data.data.length; x++) {
						 a[x] = {
							 "qty": data.data[x][0],
							 "uom": data.data[x][1],
							 "item_code": data.data[x][2],
							 "desc": data.data[x][3],
							 "spec": data.data[x][4],
							 "status": data.data[x][5],
							 "action": data.data[x][6],
						 };
						}
						$('#table').bootstrapTable("load", a);
						$('#table').bootstrapTable('hideColumn', 'id');
						$('#table').bootstrapTable('hideColumn', 'st');
						$('#table').bootstrapTable({ data: a });
						$('#table').bootstrapTable('load', a);
						toastr.success('Request item has been saved','Request Item');
					 },
					 error: function(jqXHR, textStatus, errorThrown) {
						 if(errorThrown){ toastr.error(errorThrown); }
					 }
				 });
			 },
			 error: function(jqXHR, textStatus, errorThrown) {
				 if(errorThrown){ toastr.error(errorThrown); }
			 }
		 });
	 } else {
		 toastr.error("Please fill in or fill outs empty fields");
	 }
}

function requiredFields(){
	 var requested_qty = $("#quantity_f").val();
	 var desc = $("#description").val();
	 var specs = $("#specs").val();
	 var category = $("#category_f").val();
	 var brand = $("#brand").val();
	 var purpose_item = $("#purpose_item").val();
	 var date = $("#date_needed2").val();
	 var description = $("#item_name").val();
	 var urgent = $("#urgency_f").val();
	 var uom = $("#uom_f").val();
	 
	 if((requested_qty == "" || requested_qty == null || requested_qty == "0") ||  
	 (category == null || category == "")  || (uom == null || uom == "")  || 
	 date == "" || description == "" || (urgent == null || urgent == "")){
		return "empty";                  
	}else{
		return true;
	}
}

function edit_mrs(id){
	save_method = 'update';
	if(save_method == 'update'){
		$("#modal_form_item").find(".btnSaveContinue").remove();	  
	}
	$('#modal_form_item').find(".modal-title").text("Update Item");
	$('#modal_form_item').modal('show');
	$.ajax({
		 url: "<?php echo site_url('Mrsdetails/ajax_edit')?>"+"/"+id,
		 type: "GET",
		 dataType: "JSON",
		 success: function(json) {
			var tempData = json.data;
			var tempItemCode = (tempData.itemcode)? tempData.itemcode: "No item code";
			tempData.description = $.trim(tempData.description);

			var tempItemData = tempItemCode+" | "+tempData.description;
			var itemOption = new Option(tempItemData, tempData.item_id, true, true);

			var modalForm = $("#form_detils");
			if(typeof modalForm !== "undefined"){
				modalForm.find("#item_request").empty().html(itemOption).trigger("change");
				modalForm.find("#inventory_code").val(tempData.itemcode);
			}

			$("#item_name").val(tempData.description);
			$("#quantity_f").val(tempData.requested_qty);
			$("#category_f").select2({width:'100%'}).val(tempData.category).trigger("change");
			if(tempData.urgent=="Regular"){
			  $("#urgency_f").select2({width:'100%'}).val("Regular").trigger("change");
			  $("#urgency_type_f").select2({width:'100%'}).val('').trigger("change");
			}else{                 
			  $("#urgency_f").select2({width:'100%'}).val("Urgent").trigger("change");
			  $("#urgency_type_f").select2({width:'100%'}).val(tempData.urgent).trigger("change");
			}
			$("#date_needed2").val(moment(tempData.date_needed).format('MMM DD, YYYY'));
			$("#uom_f").val(tempData.uom);
			$("#specs").val(tempData.specs);
			$("#id_item").val(tempData.id);
		 },
		 error: function(jqXHR, textStatus, errorThrown) {
			 if(errorThrown){ toastr.error(errorThrown); }
		 }
	});
}

function urgent(){
	if($("#urgency_f").val()=="Urgent"){
		$("#urgency_type_f").prop('disabled',false);
		$("#date_needed2").prop('readonly',true);
	}else{
		$("#urgency_type_f").prop('disabled',true);
		$("#date_needed2").val('');
		$("#urgency_type_f").select2({width:'100%'}).val('').trigger("change");
		$("#date_needed2").prop('readonly',false);
	}

	var new_date4 = moment(moment(), "MMM DD, YYYY").add('days', 7);
	if($("#urgency_f").val()=="Not Urgent"){
		$("#date_needed2").val( new_date4.format("MMM DD, YYYY"));
	}   
}

function purpose(){
	 if($("#purpose_item").val()=="Others"){
		$("#other_purpose").removeClass('hidden');
	 }else{
		$("#other_purpose").addClass('hidden');
		$("#other_purpose").val('');
	 }
}

function cancel_request(){
	var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };
	  
	$.ajax({
		url: "<?php echo site_url('mrs/ajax_cancel_request')?>"+"/"+getUrlParameter('id'),
		type: "GET",
		data:{ reason: $("#reason").val() },
		dataType: "JSON",
		success: function(data) {
			location = "<?php echo site_url('mrs')?>";
		}, error: function(jqXHR, textStatus, errorThrown) {
			if(errorThrown){ toastr.error(errorThrown); }
		}
	});
}

function cancel_modal(){ $("#modal_form_cancel").modal('show'); }

function SetDate(){  
	var new_date1 = moment(moment(), "MMM DD, YYYY").add('days', 1);
	var new_date2 = moment(moment(), "MMM DD, YYYY").add('days', 2);
	if($("#urgency_type_f").val()=="Safety"||$("#urgency_type_f").val()=="Stop Operation"){
	  $("#date_needed2").val( new_date1.format("MMM DD, YYYY"));
	}
	if($("#urgency_type_f").val()=="Last Item"){
	  $("#date_needed2").val( new_date2.format("MMM DD, YYYY"));
	}
}

function delete_mrs(id){
	 var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };

	  swal({
		  title: "Are you sure you want to delete?",
		  type: "error",
		  showCancelButton: true,
		  confirmButtonClass: "btn-danger",
		  confirmButtonText: "Delete",
		  closeOnConfirm: false
		},
		function(){
		 $.ajax({
		 url: "<?php echo site_url('Mrsdetails/ajax_delete')?>"+"/"+id,
		 type: "POST",
		 dataType: "JSON",
		 global: false,
		 success: function(data) {
			$.ajax({
				url: "<?php echo site_url('Mrsdetails/ajax_list')?>"+"/"+getUrlParameter('id'),
				type: "POST",
				dataType: "JSON",
				global: false,
				success: function(data) {
					var a = new Array();
					for (x = 0; x < data.data.length; x++) {
						a[x] = {
							"qty": data.data[x][0],
							"uom": data.data[x][1],
							"item_code": data.data[x][2],
							"desc": data.data[x][3],
							"spec": data.data[x][4],
							"status": data.data[x][5],
							"action": data.data[x][6],
						};
					}
					$('#table').bootstrapTable("load", a);
					$('#table').bootstrapTable('hideColumn', 'id');
					$('#table').bootstrapTable('hideColumn', 'st');
					$('#table').bootstrapTable({ data: a });
					$('#table').bootstrapTable('load', a);
					swal("Deleted!", "User account has been deleted.", "success");
				}, error: function(jqXHR, textStatus, errorThrown) {
					if(errorThrown){ toastr.error(errorThrown); }
				}
			});
		 },
		 error: function(jqXHR, textStatus, errorThrown) {
			 if(errorThrown){ toastr.error(errorThrown); }
		 }
	 });
	});
}

function cancel_mrs(id){
	var getUrlParameter = function getUrlParameter(sParam) {
		var sPageURL = decodeURIComponent(window.location.search.substring(1)), sURLVariables = sPageURL.split('&'), sParameterName, i;
		for (i = 0; i < sURLVariables.length; i++) {
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam) { return sParameterName[1] === undefined ? true : sParameterName[1]; }
		}
	};
	  swal({
		  title: "Are you sure you want to cancel?",
		  text: "Enter Reasons:",
		  type: "input",
		  showCancelButton: true,
		  confirmButtonClass: "btn-warning",
		  confirmButtonText: "OK",
		  closeOnConfirm: true
		},
		function(reason){
		  if (reason === false) return false;
		  if (reason === "") {
			swal.showInputError("You need to write something!");
			return false
		  }
		 $.ajax({
			 url: "<?php echo site_url('Mrsdetails/cancel_mrs')?>"+"/"+id+"/"+reason,
			 type: "POST",
			 dataType: "JSON",
			 global: false,
			 success: function(data){
				location = location;
				swal("Cancelled!", "Item has been cancelled.", "success");
			}, error: function(jqXHR, textStatus, errorThrown) {
				if(errorThrown){ toastr.error(errorThrown); }
			}
		 });
		});
}

function uploads(){
var str = "<?php echo base_url();?>";
var url = str + 'server/php/';
upload_docus = [];
var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };
$('#fileupload').fileupload({
 url: url,
 dataType: 'json',
 done: function(e, data) {
	 $.each(data.result.files, function(key, value) {
		 upload_docus.push(value.name);
	 });
	 $.ajax({
		url : "<?php echo site_url('Mrsdetails/ajax_upload_image')?>/",
		type: "POST",
		data:{
		  docus: upload_docus,
		  mrsdetailid: getUrlParameter('id'),
		},
		dataType: "JSON",
		success: function(data){           
			upload_docus = [];
			documents(getUrlParameter('id'));
		}, error: function (jqXHR, textStatus, errorThrown){
			if(errorThrown){ toastr.error(errorThrown); }
		}
	  });
	 upload_docus = [];
 },
 progressall: function(e, data) {}
}).prop('disabled', !$.support.fileInput)
.parent().addClass($.support.fileInput ? undefined : 'disabled');
}

function delete_docu(id){
	 var getUrlParameter = function getUrlParameter(sParam) {
		 var sPageURL = decodeURIComponent(window.location.search.substring(1)),
			 sURLVariables = sPageURL.split('&'),
			 sParameterName,
			 i;
		 for (i = 0; i < sURLVariables.length; i++) {
			 sParameterName = sURLVariables[i].split('=');
			 if (sParameterName[0] === sParam) {
				 return sParameterName[1] === undefined ? true : sParameterName[1];
			 }
		 }
	  };

	  swal({
		  title: "Are you sure you want to delete?",
		  type: "error",
		  showCancelButton: true,
		  confirmButtonClass: "btn-danger",
		  confirmButtonText: "Delete",
		  closeOnConfirm: false
		},
		function(){
		 $.ajax({
			 url: "<?php echo site_url('Mrsdetails/ajax_delete_docu')?>"+"/"+id,
			 type: "POST",
			 dataType: "JSON",
			 global:false,
			 success: function(data) {
				documents(getUrlParameter('id'));
			 },error: function(jqXHR, textStatus, errorThrown) {
				if(errorThrown){ toastr.error(errorThrown); }
			}
		 });
		});
}

jQuery(document).submit("#form_remove_comment", function(e){
	e.preventDefault();
	var form = $("#form_remove_comment");
	var _url = form.attr("action");
	var _type = form.attr("method");
	$.ajax({
		url: _url,
		type: _type,
		data: form.serialize(),
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
				var tempForm = $("#modal_remove_comment");
				if(typeof tempForm !== "undefined"){ $("#modal_remove_comment").modal("hide"); }
			}
		}
	});
});

jQuery(document).on("click", ".setCurrentItemComment", function(){
	setItemComment();
});

var setItemComment = function(){
	var _tempComment = $("#item-comment");
	var _tempCommentValue = $("#item-comment").val();
	$.ajax({
		url: "<?php echo site_url("request/set_request_item_comment/{$get['id']}"); ?>",
		type: "post",
		dataType: "json",
		global: false,
		data: { comment: _tempCommentValue },
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
				_tempComment.val("");
			}
		}
	});
}

$('#item-comment').donetyping(function(callback){
	console.log(callback);
	$.ajax({
		url: "<?php echo site_url("request/update_request_item_comment_seen/{$get['id']}"); ?>",
		dataType: "json",
		global: false,
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
			}
		}
	});
});

$('#item-comment').on("keydown", function( event ) {
  if ( event.which == 13 ) {
   event.preventDefault();
   setItemComment();
  };
});

function getCurrentComments(){
	$.ajax({
		url: "<?php echo site_url("request/get_request_item_comments/{$get['id']}"); ?>",
		dataType: "json",
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
			}
		}
	});
}

function getCurrentSelect2Data(){
	var tempSelect = $("#item_request").select2({ 
		width: "100%", 
		placeholder: "Select an option",
		ajax: {
			url: "<?php echo site_url("inventoryitems/get_item_select2_data"); ?>",
			dataType: "json",
			delay: 250,
			global: false,
			processResults: function (data) {
				return data;
			}
		}
	});

	tempSelect.on("select2:select", function (e) {
		var currentSelect2 = $(e.target);
		var dataIndex = currentSelect2.data("index");
		var currentSelectedValue = currentSelect2.val();

		$.ajax({
			url: "<?php echo site_url("inventoryitems/get_current_select2"); ?>"+"/"+currentSelectedValue,
			dataType: "json",
			success: function(json){
				if(json.response){
					var tempSelect2Data = json.data;
					var modalForm = $("#form_detils");
					if(typeof modalForm !== "undefined"){
						modalForm.find("#inventory_code").val(tempSelect2Data.inventorycode);
						modalForm.find("#item_name").val(tempSelect2Data.item_description);
						modalForm.find("#uom_f").val(tempSelect2Data.uom);
					}
				}else{
					toastr.error("Selected item not found!", "PR Item", 5000);
				}
			}
		});
	});
}
var vmComments = new Vue({
	el: "#comment-section",
	data: { rows: {}, count: 0, comment_count: 0 },
	methods: {
		remove_comment: function(id){
			var tempForm = $("#modal_remove_comment");
			if(typeof tempForm !== "undefined"){
				tempForm.find("input#comment_id").val(id);
				tempForm.modal("show");
			}
		}
	}
});

var vmCommentCounter = new Vue({
	el: "#comment_counter",
	data: { counter: 0 }
});

var new_request = function(){ location.href = "<?php echo site_url("Mrsdetails?id=0"); ?>"; }
</script>
<div class="modal fade bs-modal-lg" id="modal_form_item" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
<div class="modal-dialog modal-lg">
	<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
			<h4 class="modal-title">Add Item</h4>
		</div>
		<div class="modal-body"> 
			<form action="#" id="form_detils" class="form-horizontal">
			<input name="id_item" id="id_item" type="hidden">
			<div class="form-body">
				<div class="form-group">
					<label class="control-label col-md-2">Item*</label>
					<div class="col-md-10" id="prefetch">          
						<select id="item_request" class="form-control select2" name="inventory_id"></select>
						<input type="hidden" name="item_name" id="item_name" />
						<input type="hidden" name="inventory_code" id="inventory_code" />
					<div id="items_v"></div>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-2 col-xs-12 col-sm-12">Quantity*</label>
					<div class="col-md-2 col-xs-6 col-sm-6">
						<input name="quantity_f" id="quantity_f" placeholder="" class="form-control" type="text" autocomplete="off">
						<div id="quantity_v"></div>
					</div>
					<label class="control-label col-md-1 col-sm-1">UOM*</label>
					<div class="col-md-2 col-xs-6 col-sm-6">
						<input name="uom_f" id="uom_f" placeholder="" class="form-control" type="text" autocomplete="off">
						<div id="uom_v"></div>
					</div>
					<input type="hidden" class="form-control" placeholder="" name="last_id" id="last_id" />
					<label class="control-label col-md-2 col-sm-1">Category*</label>
					<div class="col-md-3 col-xs-6 col-sm-6">
						<select class="form-control" name="category_f" id="category_f" style="width: 100% !important;">
							<option selected disabled>Select</option>
							<option value="Hardware">Hardware</option>
							<option value="Auto Supply">Auto Supply</option>
							<option value="Lubricant">Lubricant</option>
							<option value="Gas">Gas</option>
							<option value="Aggregate">Aggregate</option>
							<option value="Office Supplies">Office Supplies</option>
							<option value="Others">Others</option>
							<option value="Electrical">Electrical</option>
							<option value="Con. SVC">Con. SVC</option>
							<option value="Fertilizer">Fertilizer</option>
							<option value="Fuel">Fuel</option>
							<option value="Glass">Glass</option>
							<option value="Recapped">Recapped</option>
							<option value="Shirt">Shirt</option>
							<option value="Feeds">Feeds</option>
							<option value="Diesel">Diesel</option>
							<option value="Safety">Safety</option>
							<option value="Industrial">Industrial</option>
						</select>
						<div id="uom2_v"></div>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-2">Urgency*</label>
					<div class="col-md-3 col-xs-6 col-sm-6">
					<select class="form-control" name="urgency_f" id="urgency_f" onchange="urgent()" style="width: 90% !important;">
					<option value="Regular">Regular</option>
					<option value="Urgent" >Urgent</option>
					</select>
					<div id="quantity_v"></div>
					</div>
					<div class="col-md-3 urgent_type">
					<!-- <div class="col-md-3 col-xs-6 col-sm-6 urgent_type"> -->
					<select class="form-control" name="urgency_type_f" id="urgency_type_f" onchange="SetDate()" disabled style="width: 90% !important;">
					<option selected disabled>Select</option>
					<option value="Safety" >Safety Related</option>
					<option value="Stop Operation" >Stop Operation</option>
					<option value="Last Item" >Last Item</option>
					</select>
					</div>
					<label class="control-label col-md-1">Date*</label>
					<div class="col-md-3">
						<div class="input-group date dt_ndd" id="datef">
						<input type="text" class="form-control" name="date_needed2" id="date_needed2" autocomplete="off" />
						<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
						</div>
						<div id="uom_v"></div>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-2">Specification</label>
					<div class="col-md-10">
					<textarea name="specs" id="specs" placeholder="" class="form-control" rows="5" style="resize: none;"></textarea>
					<div id="description_v"></div>
					</div>
				</div>
			</div>
			</form>
		</div>
	<div class="modal-footer">
		<button id="btnSaveContentTempItems" type="button" onclick="save_item()" class="btn btn-primary">Save</button>
		<button id="btnCloseModalItems" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
	</div>
	</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>


<!-- ###############MODAL FORM EDIT############### -->
<div class="modal fade" id="modal_form_cancel" role="dialog" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog">
	<div class="modal-content">
	  <div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		<h3 class="modal-title">Cancel Request</h3>
	  </div>
	  <div class="modal-body form">
		<form action="#" id="form_edit" class="form-horizontal">
		  <div class="form-body">
			<div class="form-group">
			  <label class="col-md-12">Please indicate the  reason for cancelling this Request.</label>
			</div>
			<div class="form-group">
			  <div class="col-md-12"> 
				<textarea name="reason" id="reason" placeholder="" class="form-control" rows="6"></textarea>
				<div name="last_edited_remarks_v"></div>
			  </div>
			</div>
		  </div>
		</form>
	  </div>
	  <div class="modal-footer">
		<button id="btnEditSA" type="button" onclick="cancel_request()" class="btn btn-primary">Save</button>
		<button id="btnCloseEditSA" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
	  </div>
	</div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" id="modal_remove_comment" role="dialog" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog">
	<div class="modal-content">
	  <div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		<h3 class="modal-title">Remove Current Comment</h3>
	  </div>
	<form action="<?php echo site_url("request/remove_current_request_item_comment"); ?>" method="post" id="form_remove_comment">
	<input id="comment_id" name="id" type="hidden" value="0" />
	  <div class="modal-body">
		  <div class="form-body">
			<div class="form-group">
			  <p>Are you sure you want to remove this comment?</p>
			</div>
		  </div>
	  </div>
	  <div class="modal-footer">
		<button id="btnRemoveComment" type="submit" class="btn btn-primary">Yes</button>
		<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
	  </div>
	</form>
	</div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<style type="text/css">
.ui-autocomplete {
  z-index: 999999 !important;
  max-height: 300px;
  overflow-y: auto;
  overflow-x: hidden;
  padding-right: 20px;
}
html .ui-autocomplete{ height: 200px; }

.fileinput-button {
  position: relative;
  overflow: hidden;
  display: inline-block;
  text-transform: none;
  font-size: 12px;
}
.fileinput-button input {
  position: absolute;
  top: 0;
  right: 0;
  margin: 0;
  opacity: 0;
  -ms-filter: 'alpha(opacity=0)';
  direction: ltr;
  cursor: pointer;
}
.form-control.has-error {
    border-color: red;
}
</style>