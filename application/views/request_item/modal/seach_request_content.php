<div class="modal-header">
	<h4 class="modal-title">Advanced Search</h4>
</div>
<div class="modal-body">
	<form id="formSearchFilter" class="form-horizontal" action="javascript:void(0)">
		<div class="box-body">
			<div class="form-group">
				<label for="mrsnumber" class="col-md-3 control-label">MRS NO</label>
				<div class="col-md-9">
					<input type="text" class="form-control" id="mrsnumber" placeholder="" name="mrsnumber">
				</div>
			</div>
			<div class="form-group">
				<label for="mrscontrolno" class="col-md-3 control-label">RS Number</label>
				<div class="col-md-9">
					<input type="text" class="form-control" id="mrscontrolno" placeholder="" name="mrscontrolno">
				</div>
			</div>
			<div class="form-group">
				<label for="rr" class="col-md-3 control-label">Item Description</label>
				<div class="col-md-9">
					<input type="text" class="form-control" id="description" placeholder="" name="description">
				</div>
			</div>
			<div class="form-group">
				<label for="rr" class="col-md-3 control-label">Reference No</label>
				<div class="col-md-9">
					<input type="text" class="form-control" id="rr" placeholder="" name="rr">
				</div>
			</div>
			<div class="form-group">
				<label for="prno" class="col-md-3 control-label">PR No</label>
				<div class="col-md-9">
					<input type="text" class="form-control" id="prno" placeholder="" name="prno">
				</div>
			</div>
			<div class="form-group">
				<label for="pono" class="col-md-3 control-label">PO No</label>
				<div class="col-md-9">
					<input type="text" class="form-control" id="pono" placeholder="" name="pono">
				</div>
			</div>
			<div class="form-group">
				<label for="project" class="col-md-3 control-label">Company</label>
				<div class="col-md-9">
					<select class="form-control" id="project" name="project">
						<option value="" disabled selected>CHOOSE AN OPTION</option>
						<?php if(isset($project) && $project): ?>
						<?php foreach($project as $key => $value): ?>
							<option value="<?php echo $key; ?>"><?php echo strtoupper($value); ?></option>
						<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>
			</div>
			<div class="form-group">
				<label for="category" class="col-md-3 control-label">Category</label>
				<div class="col-md-9">
					<select class="form-control" id="category" name="category">
					<option value="" disabled selected>CHOOSE AN OPTION</option>
						<?php if(isset($category) && $category): ?>
						<?php foreach($category as $key => $value): ?>
							<option value="<?php echo $key; ?>"><?php echo strtoupper($value); ?></option>
						<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>
			</div>
			<div class="form-group">
				<label for="section" class="col-md-3 control-label">Project</label>
				<div class="col-md-9">
					<select class="form-control" id="section" name="section"></select>
				</div>
			</div>
			<div class="form-group">
				<label for="other_section" class="col-md-3 control-label">Section</label>
				<div class="col-md-9">
					<select class="form-control" id="other_section" name="other_section"></select>
				</div>
			</div>
			<div class="form-group">
				<label for="itemStatus" class="col-md-3 control-label">Item Status</label>
				<div class="col-md-9">
					<select class="form-control" id="itemStatus" name="itemStatus">
						<option value="" disabled selected>CHOOSE AN OPTION</option>
						<?php if(isset($item_status) && $item_status): ?>
						<?php foreach($item_status as $key => $value): ?>
							<option value="<?php echo $value; ?>"><?php echo strtoupper($value); ?></option>
						<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>
			</div>
		</div>
	</form>
</div>
<div class="modal-footer">
	<button type="button" class="btn btn-primary btnSearchNow">Search</button><button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>