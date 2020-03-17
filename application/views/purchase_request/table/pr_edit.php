<div class="table-scrollable">
	<div id="pr-listing">
		<form id="frmPrItems" method="post" action="<?php echo site_url("pr_head/update_prlist_items"); ?>" data-id="<?php echo $prId; ?>" class="table-no_border">
			<table id="table_pr" class="table table-striped table-bordered table-hover" 
				data-toggle="table"
				data-url="<?php echo site_url("pr_head/ajax_table_pr/{$prId}/true"); ?>"
				data-mobile-responsive="true">
			<thead>
			<tr>
			  <th data-field="code" data-width="10%" data-class="code">Stock Code</th>
			  <th data-field="item" data-width="25%" data-class="item">Item Name</th>
			  <th data-field="delivery_location" data-width="10%" data-class="location">Delivery Location</th>
			  <th data-field="qty" data-width="10%" data-halign="center" data-class="qty">Qty</th>
			  <th data-field="uom" data-width="0%" data-halign="center" data-align="center">Uom</th>
			  <th data-field="price" data-width="10%" data-halign="center" data-align="right" data-class="price">Price</th>
			  <th data-field="total" data-width="10%" data-halign="center" data-align="right" data-class="total">Total</th>
			  <th data-field="status" data-width="12%" data-halign="center" data-align="center" data-class="status">Status</th>
			  <th data-field="remarks" data-width="5%" data-halign="center" data-align="center">Action</th>
			</tr>
			</thead>
			<tbody></tbody>
			<tfoot>
			<tr>
				<td colspan="9">Row Count: [ <span id="total_records">0</span> ]</td>
			</tr>
		</tfoot>
			</table>
		</form>
	</div>
</div>
<div class="form-action text-right">
	<button type="button" class="btn btn-danger btn-sm btnReloadPage" onclick="location.reload()">Back to PR</button>
	<button type="button" class="btn btn-success btn-sm btnSaveChanges"><i class="fa fa-edit"></i> Save Changes</button>
</div>