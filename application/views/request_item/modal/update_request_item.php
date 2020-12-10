<div class="modal-header">
<h4 class="modal-title">Update Request Item</h4>
</div>
<form id="form-update_request_item" method="post" action="<?php echo site_url("mrsdetails/modal_update_request_item"); ?>">
    <input type="hidden" name="id" v-model="items.id" />
    <input type="hidden" name="urgent" v-model="items.urgent" />
    <input type="hidden" name="urgent_type" v-model="items.urgent_type" />
    <input type="hidden" name="date_needed" v-model="items.date_needed" />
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
                <!-- input type="text" name="description" id="description" class="form-control ui-autocomplete-input" autocomplete="off" data-validation="required" v-model="items.description" />
                <div id="tempSearchList"></div -->
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="requested_qty">Quantity *</label>
                <input id="requested_qty" type="text" class="form-control m-input__decimal" name="requested_qty" data-validation="number" data-validation-allowing="range[0.01;1000000000],double" autocomplete="off" v-model="items.requested_qty" />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="uom">Unit *</label>
                <input id="uom" type="text" class="form-control" name="uom" data-validation="required" v-model="items.uom" autocomplete="off" />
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
    <!--- div id="item-urgency" class="row">
        <div class="col-3 col-md-4">
            <div class="form-group">
                <label for="urgent">Urgency *</label>
                <select id="urgent" class="form-control select2" name="urgent" v-model="items.urgent" data-validation="required">
                    <option>&nbsp;</option>
                    <option value="Regular">Regular</option>
					<option value="Urgent" >Urgent</option>
                </select>
            </div>
        </div>
        <div class="col-3 col-md-4">
            <div class="form-group">
                <label for="urgent_type">&nbsp;</label>
                <select id="urgent_type" class="form-control select2" name="urgent_type" v-model="items.urgent_type" :disabled="items.urgent !== 'Urgent'? true: false" data-validation="required">
                    <option>&nbsp;</option>
                    <option value="Safety" >Safety Related</option>
					<option value="Stop Operation" >Stop Operation</option>
					<option value="Last Item" >Last Item</option>
                </select>
            </div>
        </div>
        <div class="col-3 col-md-4">
            <div class="form-group">
                <label for="date_needed">Date Needed *</label>
                <div class="input-group date dt_ndd">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    <input id="date_needed" type="text" class="form-control" name="date_needed" data-validation="required" v-model="items.date_needed" autocomplete="off" />
                </div>
            </div>
        </div>
    </div -->
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label for="specs">Specification</label>
                <textarea name="specs" id="specs" class="form-control" rows="10" style="resize: vertical;" v-model="items.specs"></textarea>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary btn-submit btnUpdateRequestItem">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>
</form>