<div class="modal-header">
<h4 class="modal-title">Add Request Item</h4>
</div>
<form id="form-add_request_item" method="post" action="<?php echo $form_url; ?>">
<?php if(isset($id) && $id): ?>
    <input type="hidden" name="mrshead_id" value="<?php echo $id; ?>" />
<?php endif; ?>
    <input type="hidden" name="urgency" />
    <input type="hidden" name="urgency_type" />
    <input type="hidden" name="needed_date" />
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
                <!-- input type="text" name="item_name" id="item_name" class="form-control ui-autocomplete-input" autocomplete="off" data-validation="required" />
                <div id="tempSearchList"></div -->
            </div>
        </div>
    </div>
    <div class="row align-items-center justify-content-between" style="margin-bottom: 15px">
        <div class="col-3 col-md-6">
            <div class="form-group" style="margin-bottom: 0">
                <label for="qty">Quantity *</label>
                <input id="qty" type="text" class="form-control m-input__decimal text-right" name="qty" data-validation="required" autocomplete="off" />
            </div>
            <small id="qty-warning" class="text-danger hidden"><i class="glyphicon glyphicon-exclamation-sign"></i> Qty value must not exceed to BOQ / BOM item qty requested.</small>
        </div>
        <div id="for-balance" class="col-6 col-md-6 hidden">
            <label>Quantity </label>
            <div class="form-group" style="margin-bottom: 0">
            <span id="purchasedQty" style="font-weight: 800; color: #ad1111"></span> <b>/</b> <span id="currentQty" style="font-weight: 800; color: #ad1111">0</span> <b>/</b> <span id="maxQty" style="font-weight: 800; color: #ad1111"></span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3 col-md-6">
            <div class="form-group">
                <label for="unit">Unit *</label>
                <input id="unit" type="text" class="form-control" name="unit" data-validation="required" autocomplete="off" />
            </div>
        </div>
        <div class="col-6 col-md-6">
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" class="form-control select2" name="category" data-validation="required">
                    <option>&nbsp;</option>
                </select>
                <input type="hidden" name="category_id" id="category_id" />
            </div>
        </div>
    </div>
    <!-- div id="item-urgency" class="row">
        <div class="col-3 col-md-4">
            <div class="form-group">
                <label for="urgency">Urgency *</label>
                <select id="urgency" class="form-control select2" name="urgency" data-validation="required">
                    <option>&nbsp;</option>
                    <option value="Regular">Regular</option>
					<option value="Urgent" >Urgent</option>
                </select>
            </div>
        </div>
        <div class="col-3 col-md-4">
            <div class="form-group">
                <label for="urgency_type">&nbsp;</label>
                <select id="urgency_type" class="form-control select2" name="urgency_type" data-validation="required" disabled>
                    <option>&nbsp;</option>
                    <option value="Safety" >Safety Related</option>
					<option value="Stop Operation" >Stop Operation</option>
					<option value="Last Item" >Last Item</option>
                </select>
            </div>
        </div>
        <div class="col-3 col-md-4">
            <div class="form-group">
                <label for="needed_date">Date Needed *</label>
                <div class="input-group date dt_ndd">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    <input id="needed_date" type="text" class="form-control" name="needed_date" data-validation="required" autocomplete="off" />
                </div>
            </div>
        </div>
    </div -->
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label for="specification">Specification</label>
                <textarea name="specification" id="specification" class="form-control" rows="10" style="resize: vertical;"></textarea>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary btn-submit btnSaveRequestItem">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>
</form>