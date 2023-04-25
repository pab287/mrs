<div class="modal-header">
<h4 class="modal-title">Add Request User</h4>
</div>
<form id="form-add_request_user" method="post" action="<?php echo $form_url; ?>">
<?php if(isset($id) && $id): ?>
    <input type="hidden" name="boqm_id" value="<?php echo $id; ?>" />
    <?php endif; ?>
    <input type="hidden" name="user_name" id="user_name" />
<div class="modal-body">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label>User *</label>
                <select id="user" class="form-control select2" name="user" data-validation="required">
                    <option>&nbsp;</option>
                </select>
                <p id="if-exists" class="text-danger hidden" style="margin-top: 10px !important; margin-bottom: 0 !important">Requested User already Exists!</p>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" id="continue" class="btn btn-info btn-submit btnSaveAndContinueRequestUser">Save and Continue</button>
    <button type="submit" id="save" class="btn btn-primary btn-submit btnSaveRequestUser">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
</div>
</form>