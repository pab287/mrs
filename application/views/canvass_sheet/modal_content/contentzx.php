<?php
$awardAction = $this->core_layout->getUserPrivilege("AWARD_BUTTON");
$canAlterCanvass = $this->core_layout->getUserPrivilege("update_brand_price");

$mrsdetails_id = (isset($post_data["body_id"]) && $post_data["body_id"])? intval($post_data["body_id"]): 0;
$mrshead_id = (isset($post_data["id"]) && $post_data["id"])? intval($post_data["id"]): 0;
$itemsupplier_id = (isset($post_data["item_id"]) && $post_data["item_id"])? intval($post_data["item_id"]): 0;

$index = (isset($post_data["supplier_index"]) && $post_data["supplier_index"])? intval($post_data["supplier_index"]): 0;
$isPage = (isset($post_data["is_page"]) && $post_data["is_page"])? $post_data["is_page"]: "pending";

$name = (isset($row["s{$index}name"]) && $row["s{$index}name"])? $row["s{$index}name"]: "";
$amount = (isset($row["s{$index}amount"]) && $row["s{$index}amount"])? $row["s{$index}amount"]: 0;
$amount = filter_var($amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$comment = (isset($row["s{$index}comment"]) && $row["s{$index}comment"])? $row["s{$index}comment"]: "";
$remarks = (isset($row["s{$index}remarks"]) && $row["s{$index}remarks"])? $row["s{$index}remarks"]: "";
$prno = (isset($row["item_pr"]) && $row["item_pr"])? true: false;
$project = (isset($row["project"]) && $row["project"])? $row["project"]: "";
$inventorycode = (isset($row["inventorycode"]) && $row["inventorycode"])? $row["inventorycode"]: "No Code";
$description = (isset($row["description"]) && $row["description"])? $row["description"]: "";
$specs = (isset($row["specs"]) && $row["specs"])? $row["specs"]: "";
$qty = (isset($row["requested_qty"]) && $row["requested_qty"])? $row["requested_qty"]: 0;
$uom = (isset($row["uom"]) && $row["uom"])? $row["uom"]: "";

$backToPr = (isset($row["back_topr"]) && $row["back_topr"])? $row["back_topr"]: false;
$prbody_id = (isset($row["prbody_id"]) && $row["prbody_id"])? $row["prbody_id"]: 0;

$metaBrand = (isset($meta["s{$index}brand"]) && $meta["s{$index}brand"])? $meta["s{$index}brand"]: array();
$metaPrice = (isset($meta["s{$index}amount"]) && $meta["s{$index}amount"])? $meta["s{$index}amount"]: array();
$metaSelected = (isset($meta["s{$index}selected_brand"]) && $meta["s{$index}selected_brand"])? $meta["s{$index}selected_brand"]: array();
?>
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
  <span aria-hidden="true">×</span></button>
<h4 class="modal-title">Material Request</h4>
</div>
<div class="modal-body">
<table class="table-stripped table-bordered table-modal" width="100%">
<col width="70%"><col width="20%"><col width="10%">
<thead>
	<tr>
		<th class="custom-header">Description</th>
		<th class="custom-header text-center">Qty</th>
		<th class="custom-header text-center">Unit</th>
	</tr>
</thead>
<tbody>
	<tr>
		<td>
			<div class="custom-content request-description">
			<p><?php echo $project; ?></p>
			<p><?php echo $inventorycode; ?></p>
			<p><?php echo $description; ?></p>
			</div>
		</td>
		<td class="text-center"><?php echo $qty; ?></td>
		<td class="text-center"><?php echo $uom; ?></td>
	</tr>
	<?php if($specs): ?>
	<tr><th class="custom-header" colspan="3">Specification</th></tr>
	<tr>
		<td colspan="3">
			<p style="margin: 5px 0px; padding: 5px 10px; text-align: justify;"><small><?php echo $specs; ?></small></p>
		</td>
	</tr>
	<?php endif; ?>
</tbody>
</table>
<form id="frmCanvass">
<input type="hidden" id="mrsdetails_id" name="mrsdetails_id" value="<?php echo $mrsdetails_id; ?>" />
<input type="hidden" id="mrshead_id" name="mrshead_id" value="<?php echo $mrshead_id; ?>" />
<input type="hidden" id="itemsupplier_id" name="itemsupplier_id" value="<?php echo $itemsupplier_id; ?>" />
<input type="hidden" id="supplier_index" name="supplier_index" value="<?php echo $index; ?>" />
<input type="hidden" id="description" name="description" value="<?php echo $description; ?>" />
<input type="hidden" id="qty" name="qty" value="<?php echo $qty; ?>" />
<input type="hidden" id="uom" name="uom" value="<?php echo $uom; ?>" />
<?php if($backToPr && $prbody_id): ?>
<input type="hidden" id="prbody_id" name="prbody_id" value="<?php echo $prbody_id; ?>" />
<?php endif; ?>
<div class="form-group">
  <label for="supplier">Supplier</label>
  <?php if($isPage == "pending"): ?>
  <input type="text" class="form-control" id="supplier" placeholder="Supplier" name="supplier" value="<?php echo $name; ?>" />
  <?php else: ?>
  <p class="form-control"><?php echo $name; ?></p>
  <?php endif; ?>
</div>
<?php /* div class="form-group">
  <label for="price">Price</label>
  <?php if($isPage == "pending"): ?>
  <input type="text" class="form-control format-currency" id="price" placeholder="Price" name="price" value="<?php echo ($amount) ? $amount: ""; ?>" autocomplete="off">
  <?php else: ?>
  <p class="form-control format-currency"><?php echo $amount; ?></p>
  <?php endif; ?>
</div */ ?>
<div class="form-group">
<?php if($isPage == "pending"): ?>
	<div class="row">
		<div class="col-md-12">
		<button type="button" class="btn btn-sm btn-info btnAddBrand pull-right"><i class="fa fa-plus"></i> Add Brand</button>
		</div>
	</div>
<?php endif; ?>
	<table id="tblBrands" class="table-stripped table-bordered table-modal" width="100%">
	<col width="60%"><col width="25%"><col width="5%">
	<thead>
		<tr>
			<th class="custom-header" style="padding: 0px 10px;">Brand</th>
			<th class="custom-header text-right" style="padding: 0px 10px;">Price</th>
			<th class="custom-header">&nbsp;</th>
		</tr>
	</thead>
	<tbody>
	<?php if($isPage == "pending"): ?>
		<?php if($metaBrand): ?>
		<?php foreach($metaBrand as $key => $value): ?>
		<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
		<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
		<tr>
			<td><input type="text" name="brand[]" class="form-control input-sm" placeholder="Enter Brand" autocomplete="off" value="<?php echo ($value)? $value: ""; ?>" /></td>
			<td><input type="text" name="price[]" class="form-control input-sm text-right format-currency" placeholder="0.00" autocomplete="off" value="<?php echo $_amount; ?>" /></td>
			<td class="text-center"><button type="button" class="btn btn-sm btn-danger btnRemoveRow"><i class="fa fa-close"></i></button></td>
		</tr>
		<?php endforeach; ?>
		<?php else: ?>
		<tr>
			<td><input type="text" name="brand[]" class="form-control input-sm" placeholder="Enter Brand" autocomplete="off" /></td>
			<td><input type="text" name="price[]" class="form-control input-sm text-right format-currency" placeholder="0.00" autocomplete="off" /></td>
			<td class="text-center"><button type="button" class="btn btn-sm btn-danger btnRemoveRow"><i class="fa fa-close"></i></button></td>
		</tr>
		<?php endif; ?>
	<?php else: ?>
		<?php if($isPage == "canvassed"): /*** canvassed page ***/ ?>
			<?php if($canAlterCanvass): /***canAlterCanvass ***/ ?>
				<?php if($metaBrand): ?>
				<?php foreach($metaBrand as $key => $value): ?>
				<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
				<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
				<tr>
					<td style="padding: 0px 10px;"><input type="hidden" name="brand[]" class="ci_brand" value="<?php echo ($value)? $value: ""; ?>" /><?php echo ($value)? $value: ""; ?></td>
					<td colspan="2"><div class="input-group"><input type="text" name="price[]" class="form-control ci_price input-sm text-right format-currency" placeholder="0.00" autocomplete="off" value="<?php echo $_amount; ?>" />
						<span class="input-group-addon"><input type="radio" name="selected" class="ci_selected" /></span></div>
					</td>
					<?php /* <td class="text-right" style="padding: 0px 10px;"><?php echo number_format($_amount, 2, ".",","); ?></td> */ ?>
				</tr>
				<?php endforeach; ?>
				<?php else: ?>
				<tr>
					<td style="padding: 0px 10px;"></td>
					<td class="text-right" style="padding: 0px 10px;">0.00</td>
					<td class="text-center">&nbsp;</td>
				</tr>
				<?php endif; ?>		
			<?php else: /***canAlterCanvass ***/ ?>
				<?php if($metaBrand): ?>
				<?php foreach($metaBrand as $key => $value): ?>
				<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
				<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
				<tr>
					<td style="padding: 0px 10px;">
						<input type="hidden" name="brand[]" class="ci_brand" value="<?php echo ($value)? $value: ""; ?>" />
						<?php echo ($value)? $value: ""; ?>
					</td>
					<td colspan="2" style="padding: 0px 10px;" class="text-right">
					<div class="input-group">
						<input type="text" name="price[]" class="ci_price form-control" value="<?php echo number_format($_amount, 2, ".",","); ?>" readonly />
						<span class="input-group-addon"><input type="radio" name="selected" class="ci_selected" /></span>
					</div>
					</td>
				</tr>
				<?php endforeach; ?>
				<?php else: ?>
				<tr>
					<td style="padding: 0px 10px;"></td>
					<td class="text-right" style="padding: 0px 10px;">0.00</td>
					<td class="text-center">&nbsp;</td>
				</tr>
				<?php endif; ?>
			<?php endif; ?>
		<?php else: /*** awarded page ***/ ?>
			<?php if($metaSelected): ?>
			<?php foreach($metaSelected as $key => $value):?>
			<?php if($key == "awarded"): ?>
			<tr class="selected">
				<td style="padding: 0px 10px;"><?php echo ($value["brand"])? $value["brand"]: ""; ?></td>
				<td class="text-right" style="padding: 0px 10px;"><?php echo ($value["amount"])? $value["amount"]: "0.00"; ?></td>
				<td class="text-center">&nbsp;</td>
			</tr>
			<?php else: ?>
				<?php foreach($value["brand"] as $kk => $vv): ?>
					<tr>
						<td style="padding: 0px 10px;"><?php echo ($vv)? $vv: ""; ?></td>
						<td class="text-right" style="padding: 0px 10px;"><?php echo ($value["amount"][$kk])? $value["amount"][$kk]: "0.00"; ?></td>
						<td class="text-center">&nbsp;</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			<?php endforeach; ?>
			<?php else: ?>
				<?php if($metaBrand): ?>
				<?php foreach($metaBrand as $key => $value): ?>
				<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
				<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
				<tr>
					<td style="padding: 0px 10px;"><?php echo ($value)? $value: ""; ?></td>
					<td style="padding: 0px 10px;" colspan="2" class="text-right"><?php echo number_format($_amount, 2, ".", ","); ?></td>
				</tr>
				<?php endforeach; ?>
				<?php else: ?>
				<tr>
					<td style="padding: 0px 10px;"></td>
					<td class="text-right" style="padding: 0px 10px;">0.00</td>
					<td class="text-center">&nbsp;</td>
				</tr>
				<?php endif; ?>	
			<?php endif; ?>
		<?php endif; ?>
	<?php endif; ?>
	</tbody>
	</table>
</div>
<div class="form-group">
  <label for="supplier">Remarks</label>
  <?php if($isPage == "pending"): ?>
	<textarea class="form-control" id="remarks" placeholder="Remarks" name="remarks" rows="5"><?php echo $comment; ?></textarea>
  <?php else: ?>
  <?php if($canAlterCanvass && $isPage == "canvassed"): ?>
	<textarea class="form-control" id="remarks" placeholder="Remarks" name="remarks" rows="5"><?php echo $comment; ?></textarea>
  <?php else: ?>
	<p id="premarks" class="form-control custom-textrea" rows="5"><?php echo $comment; ?></p>
  <?php endif; ?>
  <?php endif; ?>
</div>
<?php if($remarks): ?>
<div class="form-group">
  <label for="supplier">Purchase Request - Remarks</label>
  <p id="premarks" class="form-control custom-textrea" rows="5"><?php echo $remarks; ?></p>
</div>
<?php endif; ?>
</form>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
<?php if($backToPr && $prbody_id): ?>
<button type="button" class="btn btn-warning btnPR">Back to PR</button>
<?php endif; ?>
<?php if($isPage == "pending"): ?>
<button type="button" class="btn btn-primary btnSave">Save</button>
<?php endif; ?>
<?php if($isPage == "canvassed" && $awardAction): ?>
<button type="button" class="btn btn-danger btnAwardSupplier">Award</button>
<?php endif; ?>
</div>
<script>
var _supplierAutoComplete = function(){
	var _supplierTag = [];
	_supplierTag = <?php echo json_encode($supplier); ?>;
	_supplierTag = Object.values(_supplierTag);
	
	$("#supplier").autocomplete({
		source: _supplierTag,
		appendTo: "form#frmCanvass",
		change: function(event, ui){
			/*** console.log(event.target.value); ***/
		}
	});
	$('.format-currency').mask('000,000,000,000,000.00', {reverse: true});
}
jQuery(document).ready(function(){
	_supplierAutoComplete();
});
</script>
<style>
	table.table-stripped.table-bordered.table-modal { margin: 10px 0px 20px; }
	.ui-autocomplete { max-height: 100px; overflow-y: auto; overflow-x: hidden; }
	* html .ui-autocomplete { height: 100px; }
	textarea#remarks { resize: none; }
	p.form-control { margin: 0; }
	p.form-control.custom-textrea { min-height: 150px; word-wrap: break-word; }
	table#tblBrands tr.selected {
		background-color: #de6565;
		font-weight: 600;
	}
	table#tblBrands tr.selected td{
		padding: 5px;
		border: 1px solid #dd6565;
	}
</style>