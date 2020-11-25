<div class="modal-header">
	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
	<h4 class="modal-title">Remarks</h4>
</div>
<div class="modal-body">
<?php
$editPrList = $this->core_layout->getUserPrivilege("edit_pr_list");
$managePr = $this->core_layout->getUserPrivilege("manage_pr");
?>
	<div class="row">
	<div class="col-md-12">
		<div class="form-group">
			<label>Stock Code</label>
			<p class="form-control custom-modal-p" id="modal-code"><?php echo (isset($row["code"]) && $row["code"])? $row["code"]: "No stock code"; ?></p>
		</div>
		<div class="form-group">
			<label>Item Name</label>
			<p class="form-control custom-modal-p" id="modal-item"><?php echo (isset($row["item"]) && $row["item"])? $row["item"]: "No item name"; ?></p>
		</div>
		<div class="form-group">
			<?php if($editPrList || $managePr): ?>
			<input type="hidden" id="modal-id" value="<?php echo (isset($row["id"]) && $row["id"])? $row["id"]: "0"; ?>" />
			<textarea id="modal-remarks" class="form-control" rows="8" placeholder="Enter Remarks"><?php echo (isset($row["remarks"]) && $row["remarks"])? $row["remarks"]: ""; ?></textarea>
			<?php else: ?>
			<p class="form-control custom-modal-p custom-p_textarea" id="modal-item"><?php echo (isset($row["remarks"]) && $row["remarks"])? $row["remarks"]: "No Remarks"; ?></p>
			<?php endif; ?>
		</div>
	</div>
	</div>
</div>
<div class="modal-footer">
<?php if($editPrList || $managePr): ?>
<button type="button" class="btn btn-primary btnSaveRemarks">Save</button>
<?php endif; ?>
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
</div>