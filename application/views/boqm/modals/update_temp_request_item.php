<div class="modal-header">
<h4 class="modal-title">Update Request Item</h4>
</div>
<form id="form-update_request_item" method="post" action="<?php echo site_url("boqm/modal_temp_update_request_item"); ?>">
    <input type="hidden" name="id" v-model="items.id" />
    <input type="hidden" name="itemcode" id="itemcode" v-model="items.itemcode" />
    <input type="hidden" name="item_id" id="item_id" v-model="items.item_id" />
<div class="modal-body">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label>Item *</label>
                <select id="item_name" class="form-control select2" name="item_name" data-validation="required">
                    <option>&nbsp;</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="requested_qty">Max Quantity *</label>
                <input id="requested_qty" type="text" class="form-control m-input__decimal text-right" name="qty" data-validation="required" autocomplete="off" v-model="items.qty" />
            </div>
        </div>
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="unit">Unit *</label>
                <input id="unit" type="text" class="form-control" name="unit" data-validation="required" v-model="items.unit" autocomplete="off" />
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary btn-submit btnUpdateRequestItem">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
</div>
</form>