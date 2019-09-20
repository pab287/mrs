<div class="modal-header">
<h4 class="modal-title">Advanced Search</h4>
</div>
<div class="modal-body">
<form class="form-horizontal" action="javascript:void(0)">
	<div class="box-body">
		<div class="form-group">
		  <label for="company" class="col-md-3 control-label">Company</label>
		  <div class="col-md-9">
			<select id="company">
				<option selected disabled>&nbsp;</option>
				<?php if(isset($company) && $company): ?>
				<?php foreach($company as $cc): ?>
					<option value="<?php echo $cc->code; ?>"><?php echo $cc->desc; ?></option>
				<?php endforeach; ?>
				<?php endif; ?>
			</select>
		  </div>
		</div>
		<div class="form-group">
		  <label for="rs_number" class="col-md-3 control-label">RS Number</label>
		  <div class="col-md-9">
			<input type="text" class="form-control" id="rs_number" placeholder="">
		  </div>
		</div>
	</div>
</form>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-primary btnSearchNow">Search</button><button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>