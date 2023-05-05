<div class="table-scrollable">
	<div id="pr-listing">
		<div id="toolbar">
		<div class="form-group">
			<?php /*** if($this->core_layout->getUserPrivilege("manage_prlist_update")): ?>
			<div class="btn-group">
				<button type="button" class="btn btn-danger btn-sm">Action</button>
				<button type="button" class="btn btn-danger dropdown-toggle btn-sm" data-toggle="dropdown">
					<span class="caret"></span>
					<span class="sr-only">Toggle Dropdown</span>
				</button>
				<ul class="dropdown-menu" role="menu">
					<li><a href="javascript:void(0);" class="btnRecanvassItems" data-pr_id="<?php echo $prId; ?>">Recanvass Items</a></li>
					<li><a href="javascript:void(0);" class="btnCancelItems" data-pr_id="<?php echo $prId; ?>">Cancel Items</a></li>
				</ul>
			</div>
			<?php endif; ***/ ?>
		</div>
		</div>
		<form id="frmPrItems" method="post" action="<?php echo site_url("pr_head/update_prlist_items"); ?>">
			<table id="table_pr" class="table table-striped table-bordered table-hover" 
				data-toggle="table"
				data-url="<?php echo site_url("pr_head/ajax_table_pr/{$prId}/true"); ?>"
				data-mobile-responsive="true">
			<thead>
			<tr>
			  <th data-field="code" data-width="10%" data-class="code">Stock Code</th>
			  <th data-field="item" data-width="25%" data-class="item">Item Name</th>
			  <th data-field="delivery_location" data-width="15%" data-class="location">Delivery Location</th>
			  <th data-field="qty" data-width="10%" data-halign="center" data-class="qty">Qty</th>
			  <th data-field="uom" data-width="5%" data-halign="center" data-align="center">Uom</th>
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
	<button type="button" class="btn btn-danger btn-sm btnReloadPage" onclick="location.reload()">Back to PO</button>
	<button type="button" class="btn btn-success btn-sm btnSaveChanges" data-id="<?php echo $prId; ?>"><i class="fa fa-edit"></i> Save Changes</button>
</div>