<div class="page-content-wrapper">
	<div class="page-content">
	<div class="page-bar"></div>
	<div class="clearfix"></div>
	<!--START CONTENT HERE -JC -->
	<section class="content-header">
	  <h3>Purchase Request - Form</h3>
	  <ol class="breadcrumb">
		<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
		<li class="active">Purchase Request - Form</li>
	  </ol>
	  <div class="content-notification"></div>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-8 col-lg-8">
				<div class="portlet box blue ">
				<div class="portlet-title">
					<div class="caption">
						<i class="fa fa-files-o"></i>Request Form </div>
					<div class="tools"></div>
				</div>
				<div class="portlet-body">
					<form role="form">
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
								  <label for="date_needed">RS Date *</label>
								  <div class="input-group">
								  <input type="text" class="form-control" name="date_needed" id="date_needed" placeholder="Rs Date" />
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
								  </div>
								</div>
								<div class="form-group">
								  <label for="mrscontrolno">RS No</label>
								  <input type="text" class="form-control" id="mrscontrolno" placeholder="Rs No" maxlength="150" />
								</div>
								<div class="form-group">
								  <label for="requested_by">Requested By *</label>
								  <select name="requested_by" class="form-control" id="requested_by">
										<option selected disabled>Select an option</option>
										<?php if(isset($employee) && $employee): ?>
											<?php foreach($employee as $row): ?>
												<?php if($row->employee_status == "Active"): ?>
													<option value="<?php echo $row->id; ?>"><?php echo $row->employee_name; ?></option>
												<?php endif; ?>
											<?php endforeach; ?>
										<?php endif; ?>
										<option value="others">Others</option>
									</select>
									<input type="text" id="other_employee" class="form-control hidden" name="other_employee" />
								</div>
								<div class="form-group">
								  <label for="project">Project *</label>
								  <select name="project" class="form-control" id="project">
										<option selected disabled>Select an option</option>
										<?php if(isset($project) && $project): ?>
										<?php foreach($project as $row): ?>
											<option value="<?php echo $row->code; ?>"><?php echo $row->desc; ?></option>
										<?php endforeach; ?>
										<?php endif; ?>
										<option value="others">Others</option>
									</select>
									<input type="text" id="other_project" class="form-control hidden" name="other_project" />
								</div>
								<div class="form-group">
								  <label for="section">Section *</label>
									<select name="section" class="form-control" id="section"></select>
									<input type="text" id="other_section" class="hidden form-control" name="other_section" />
								</div>
								<div class="form-group">
								  <label for="deliverylocation">Delivery Location *</label>
									<select name="deliverylocation" class="form-control" id="deliverylocation">
										<option selected disabled>Select an option</option>
									</select>
									<input type="text" id="other_delivery" class="form-control hidden" name="other_delivery" />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="control-label col-md-3">Purpose<font color="red">*</font></label>
									<select name="purpose_item" class="form-control" id="purpose_item">
										<option selected disabled>Select an option</option>
									</select>
									<div id="requested_by_v"></div>
									<textarea name="other_purpose" id="other_purpose" class="form-control fixed-textarea mt5" rows="10"></textarea>
								</div>
							</div>
						</div>
					</div>
					<div class="box-footer text-right">
						<button type="button" class="btn btn-lg btn-success" onclick="save_mrshead()" style="" id="SaveBtn"> <i class="fa fa-save"></i> Save</button>
						<button type="button" class="btn btn-lg btn-danger" id="isCancel" onclick="close_req()" style=""><i class="fa fa-close"></i> Close</button>
					</div>
					</form>
				</div>
				</div>
			</div>
		</div>
	</section>
	</div>
</div>
<script>
	var _objects = ["requested_by", "project", "section", "deliverylocation", "purpose_item"];
	jQuery(document).ready(function(){
		_objects.forEach(function(vv, ii){
			jQuery("#"+vv).select2();
		});		
	});
	
	var _other_emp = $("#other_employee");
	var _other_proj = $("#other_project");
	
	$(document).on("change", "#project", function(){
		var _self = $(this);
		var _cval = _self.val();
		
		if(typeof _cval !== "undefined" && _cval == "others"){
			if(typeof _other_proj !=="undefined" && _other_proj.hasClass("hidden")){
				_other_proj.removeClass("hidden");
			}
		}else{
			$.ajax({
				url: "<?php echo site_url("mrsdetails/get_section_by_project2"); ?>",
				dataType: "json",
				type: "post",
				data: { code: _cval },
				success: function(json){
					if(json.response){
						var _data = {};
						jQuery.each(json.data, function(key, value){
							_data = Object.assign(_data, {id: value.id, text: value.desc });
						});
						
						console.log(_data);
					}
				}
			});
			if(typeof _other_proj !=="undefined" && !_other_proj.hasClass("hidden")){
				_other_proj.addClass("hidden");
			}
		}
	});
	
	$(document).on("change", "#requested_by", function(){
		var _self = $(this);
		var _cval = _self.val();
		if(typeof _cval !== "undefined" && _cval == "others"){
			if(typeof _other_emp !== "undefined" && _other_emp.hasClass("hidden")){
				_other_emp.removeClass("hidden");
			}
		}else{
			if(typeof _other_emp !== "undefined" && !_other_emp.hasClass("hidden")){
				_other_emp.addClass("hidden");
			}
		}
	});
	
</script>