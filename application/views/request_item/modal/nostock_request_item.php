<div class="modal-header">
<h4 class="modal-title">No Stock - <small>Request Item</small></h4>
</div>
<div class="modal-body">
<form id="formNoStockRequestItem" class="form-horizontal" action="<?php echo $form_url; ?>">
<input type="hidden" value="<?php echo $id; ?>" name="id" />
	<div class="box-body">
        <div class="row">
            <div class="col-12 col-md-12">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-center">Unit</th>
                            <th class="text-center">Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $data->description; ?></td>
                            <td class="text-center"><?php echo $data->uom; ?></td>
                            <td class="text-center"><?php echo $data->requested_qty; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-12">
                <label>Remarks (Optional)</label>
                <textarea class="form-control" name="remarks"></textarea>
            </div>
        </div>
        <h5 class="bold">Please confirm if this item is out of stock?</h5>
	</div>
</form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-primary btnoNoStockRequestItem" onClick="noStockRequestItem()">Yes</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
</div>