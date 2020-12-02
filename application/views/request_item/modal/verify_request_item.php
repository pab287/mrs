<div class="modal-header">
<h4 class="modal-title">Update Request Item</h4>
</div>
<form id="form-verify_request_item" type="post" action="<?php echo site_url("mrsdetails/set_verified_request_item"); ?>">
<div class="modal-body">
<input type="hidden" name="id" v-model="items.id" />
<input type="hidden" name="current_qty" v-model="items.requested_qty" />
	<div class="box-body">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="form-group">
                    <label>Item Description</label>
                    <p class="form-control custom-p" v-text="items.description" disabled="disabled">&nbsp;</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-4 col-md-4">
                <div class="form-group">
                    <label>Quanitity</label>
                    <p class="form-control custom-p" v-text="items.requested_qty" disabled="disabled">&nbsp;</p>
                </div>
            </div>
            <div class="col-4 col-md-4">
                <div class="form-group">
                    <label>Unit</label>
                    <p class="form-control custom-p" v-text="items.uom" disabled="disabled">&nbsp;</p>
                </div>
            </div>
        </div>
	</div>
</div>
<div class="modal-footer">
	<div class="box-body">
        <div class="row text-left">
            <div class="col-4 col-md-4">
                <div class="form-group">
                    <label>Quantity *</label>
                    <input id="requested_qty" type="text" class="form-control m-input__decimal" name="requested_qty" data-validation="number" data-validation-allowing="range[0.01;100000],float" autocomplete="off" />
                </div>
            </div>
        </div>
        <div class="row text-left">
            <div class="col-12 col-md-12">
                <div class="form-group">
                    <label>Remarks *</label>
                    <textarea class="form-control" name="remarks" rows="5" style="resize: vertical; min-height: 120px;" data-validation="required" autocomplete="off"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
	<div class="box-body">
        <div class="row text-left">
            <div class="col-12 col-md-12">
                <h4>Remarks</h4>
                <div class="mt-comments">
                    <div class="mt-comment" v-if="conversation.count > 0" v-for="(item, index) in conversation.rows">
                        <div class="mt-comment-body">
                            <div class="mt-comment-info">
                                <span class="mt-comment-author">{{item.created_name}}</span>
                                <span class="mt-comment-date">{{item.created_at}}</span>
                            </div>
                            <div class="mt-comment-text">{{item.message}}</div>
                            <div class="mt-comment-details">
                                <template v-if="item.status == '3'">
                                    <span class="mt-comment-status mt-comment-status-nostock pull-right">
                                        <span class="badge badge-warning temp--badge">No Stock</span>
                                    </span>
                                </template>
                                <template v-else-if="item.status == '4'">
                                    <span class="mt-comment-status mt-comment-status-onhand">
                                    <span class="badge badge-warning temp--badge">On Hand</span>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary btnForCanvassingRequestItem">Yes</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
</div>
</form>