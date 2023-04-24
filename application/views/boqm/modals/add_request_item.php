<div class="modal-header">
<h4 class="modal-title">Add Request Item</h4>
</div>
<form id="form-add_request_item" method="post" action="<?php echo $form_url; ?>">
<?php if(isset($id) && $id): ?>
    <input type="hidden" name="boqm_id" value="<?php echo $id; ?>" />
    <?php endif; ?>
    <input type="hidden" name="itemcode" id="itemcode" />
    <input type="hidden" name="item_id" id="item_id" />
<div class="modal-body">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label>Item *</label>
                <select id="item_name" class="form-control select2" name="item_name" data-validation="required">
                    <option>&nbsp;</option>
                </select>
                <p id="if-item-exists" class="text-danger hidden" style="margin-top: 10px !important; margin-bottom: 0 !important">Requested Item already Exists!</p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="qty">Quantity *</label>
                <input id="qty" type="text" class="form-control m-input__decimal text-right" name="qty" data-validation="required" autocomplete="off" />
            </div>
        </div>
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="unit">Unit *</label>
                <input id="unit" type="text" class="form-control" name="unit" data-validation="required" autocomplete="off" />
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" id="continue" class="btn btn-info btn-submit btnSaveAndContinueRequestItem">Save and Continue</button>
    <button type="submit" id="save" class="btn btn-primary btn-submit btnSaveRequestItem" >Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
</div>
</form>