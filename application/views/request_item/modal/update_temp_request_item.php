<div class="modal-header">
<h4 class="modal-title">Update Request Item</h4>
</div>
<form id="form-update_request_item" method="post" action="<?php echo site_url("mrsdetails/modal_temp_update_request_item"); ?>">
    <input type="hidden" name="id" v-model="items.id" />
    <input type="hidden" name="itemcode" id="itemcode" v-model="items.itemcode" />
    <input type="hidden" name="item_id" id="item_id" v-model="items.item_id" />
    <input type="hidden" name="category_id" id="category_id" v-model="items.category_id" />
<div class="modal-body">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label>Item *</label>
                <select id="description" class="form-control select2" name="description" data-validation="required">
                    <option>&nbsp;</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="requested_qty">Quantity *</label>
                <input id="requested_qty" type="text" class="form-control m-input__decimal" name="qty" data-validation="number" data-validation-allowing="range[0.01;1000000000],double" autocomplete="off" v-model="items.qty" />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="unit">Unit *</label>
                <input id="unit" type="text" class="form-control" name="unit" data-validation="required" v-model="items.unit" autocomplete="off" />
            </div>
        </div>
        <div class="col-6 col-md-6">
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" class="form-control select2" name="category" data-validation="required">
                    <option>&nbsp;</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label for="specs">Specification</label>
                <textarea name="specs" id="specs" class="form-control" rows="10" style="resize: vertical;" v-model="items.specification"></textarea>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary btn-submit btnUpdateRequestItem">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>
</form>