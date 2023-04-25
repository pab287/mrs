<div class="modal-header">
<h4 class="modal-title">Remove User</h4>
</div>
<div class="modal-body">
<form id="formRemoveRequestUser" class="form-horizontal" action="<?php echo $form_url; ?>">
<input type="hidden" value="<?php echo $data_id; ?>" name="id" />
	<div class="box-body">
        <p>Are you sure you want to remove this user?</p>
	</div>
</form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-primary btnRemoveRequestUser" onClick="removeRequestUser()">Yes</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
</div>