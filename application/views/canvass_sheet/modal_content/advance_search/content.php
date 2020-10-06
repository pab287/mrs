<div class="modal-header">
<h4 class="modal-title">Advanced Search</h4>
</div>
<div class="modal-body">
<form class="form-horizontal" action="javascript:void(0)">
	<div class="box-body">
	<?php if(isset($post["project"]) && $post["project"]): ?>
		<input type="hidden" id="company" name="company" value="<?php echo $post["project"]; ?>" />
		<?php if(isset($post["section"]) && $post["section"]): ?>
		<input type="hidden" id="section" name="section" value="<?php echo $post["section"]; ?>" />
		<?php else: ?>
		<?php if(isset($section) && $section): ?>
		<div class="form-group">
		<label for="section" class="col-md-3 control-label">Project</label>
		<div class="col-md-9">
			<select id="section" name="section" class="form-control select2">
				<option selected disabled>&nbsp;</option>
				<?php foreach($section as $cc): ?>
					<option value="<?php echo $cc->id; ?>"><?php echo $cc->desc; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		</div>
		<?php endif; ?>
		<?php endif; ?>
	<?php else: ?>
		<div class="form-group">
		<label for="company" class="col-md-3 control-label">Company</label>
		<div class="col-md-9">
			<select id="company" name="company" class="form-control select2">
				<option selected disabled>&nbsp;</option>
				<?php if(isset($company) && $company): ?>
				<?php foreach($company as $cc): ?>
					<option value="<?php echo $cc->code; ?>"><?php echo $cc->desc; ?></option>
				<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		</div>
	<?php endif; ?>
		<div class="form-group">
		  <label for="rs_number" class="col-md-3 control-label">Supplier Name</label>
		  <div class="col-md-9">
				<select class="form-control select2" name="supplier" id="supplier">
					<option selected disabled>&nbsp;</option>
					<?php if(isset($suppliers) && $suppliers): ?>
					<?php foreach($suppliers as $cc): ?>
						<option value="<?php echo $cc->supplier_name; ?>"><?php echo $cc->supplier_name; ?></option>
					<?php endforeach; ?>
					<?php endif; ?>
				</select>
		  </div>
		</div>
		<div class="form-group">
		  <label for="rs_number" class="col-md-3 control-label">RS Number</label>
		  <div class="col-md-9">
			<input type="text" class="form-control" id="rs_number" name="rs_number" autocomplete="off" />
		  </div>
		</div>
		<div class="form-group">
		  <label for="stock_code" class="col-md-3 control-label">Stock Code</label>
		  <div class="col-md-9">
			<input type="text" class="form-control" id="stock_code" name="stock_code" autocomplete="off" />
		  </div>
		</div>
		<div class="form-group">
		  <label for="description" class="col-md-3 control-label">Description</label>
		  <div class="col-md-9">
			<input type="text" class="form-control" id="description" name="description" autocomplete="off" />
		  </div>
		</div>
		<div class="form-group">
		  <label for="rs_number" class="col-md-3 control-label">Category</label>
		  <div class="col-md-9">
				<select class="form-control select2" name="category" id="category">
					<option selected disabled>&nbsp;</option>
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
		  </div>
		</div>
		<div class="form-group">
		  <label for="purpose_reason" class="col-md-3 control-label">Purose Reason</label>
		  <div class="col-md-9">
			<input type="text" class="form-control" id="purpose_reason" name="purpose_reason" autocomplete="off" />
		  </div>
		</div>
	</div>
</form>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-primary btnSearchNow">Search</button><button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>