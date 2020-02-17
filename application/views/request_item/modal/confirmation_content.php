<div class="modal-header">
<h4 class="modal-title">Remove Request Item</h4>
</div>
<div class="modal-body">
<form id="formRemoveRequestItem" class="form-horizontal" action="<?php echo site_url("mrsdetails/remove_request_item/{$tempId}"); ?>">
	<div class="box-body">
        <p>Are you sure you want to remove this item?</p>
	</div>
</form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-primary btnRemoveRequestItem">Yes</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
</div>