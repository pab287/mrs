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
$isAwarded = (isset($row["s{$index}isawarded"]) && $row["s{$index}isawarded"] == 1)? true: false;
$remarks = (isset($row["s{$index}remarks"]) && $row["s{$index}remarks"])? $row["s{$index}remarks"]: "";
$prno = (isset($row["item_pr"]) && $row["item_pr"])? true: false;
$project = (isset($row["project"]) && $row["project"])? $row["project"]: "";
$inventorycode = (isset($row["inventorycode"]) && $row["inventorycode"])? $row["inventorycode"]: "No Code";
$description = (isset($row["description"]) && $row["description"])? $row["description"]: "";
$specs = (isset($row["specs"]) && $row["specs"])? $row["specs"]: "";
$qty = (isset($row["requested_qty"]) && $row["requested_qty"])? $row["requested_qty"]: 0;
$uom = (isset($row["uom"]) && $row["uom"])? $row["uom"]: "";

$backToPr = (isset($row["back_topr"]) && $row["back_topr"])? $row["back_topr"]: false;
$backToPrCanvassed = (isset($row["status"]) && $row["status"] == "CANVASSED")? true: false;

$prbody_id = (isset($row["prbody_id"]) && $row["prbody_id"])? $row["prbody_id"]: 0;

$metaBrand = (isset($meta["s{$index}brand"]) && $meta["s{$index}brand"])? $meta["s{$index}brand"]: array();
$metaCurrency = (isset($meta["s{$index}currency"]) && $meta["s{$index}currency"])? $meta["s{$index}currency"]: array();
$metaPrice = (isset($meta["s{$index}amount"]) && $meta["s{$index}amount"])? $meta["s{$index}amount"]: array();
$metaSelected = (isset($meta["s{$index}selected_brand"]) && $meta["s{$index}selected_brand"])? $meta["s{$index}selected_brand"]: array();

$currencyData = array();
$currencyData["php"] = "&#8369; PHP";
$currencyData["usd"] = "&#36; USD";
$currencyData["eur"] = "&#8364; EUR";

$isBackToPr = false;
$actionCounter = 0;

$multipleSupplier = (isset($this->session->logged_in['multipleSupplier'][$mrsdetails_id]["s{$index}"]['altered_data']['qty'])) ? $this->session->logged_in['multipleSupplier'][$mrsdetails_id]["s{$index}"]['altered_data']['qty'] : 0;
$supplierCount = (isset($post_data["supplier_count"])) ? $post_data['supplier_count'] : 0;
?>
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
  <span aria-hidden="true">×</span></button>
<h4 class="modal-title">Material Request</h4>
</div>
<div class="modal-body">
<form id="frmCanvass">
<table class="table-stripped table-bordered table-modal" width="100%">
<col width="60%">
<col width="20%">
<col width="20%">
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
		<td class="text-center">
			<?php if($isPage == "canvassed" && $canAlterCanvass): ?>
				<input type="text" id="qty" name="qty" class="form-control input-sm text-center format-currency" placeholder="0" autocomplete="off" value="<?php echo $qty; ?>" maxlength="22" />
			<?php else: ?>
			<span><?php echo $qty; ?></span>
			<input type="hidden" id="qty" name="qty" value="<?php echo $qty; ?>" />
			<?php endif; ?>
		</td>
		<td class="text-center">
			<?php if($isPage == "canvassed" && $canAlterCanvass): ?>
				<input type="text" id="uom" name="uom" class="form-control text-center input-sm" value="<?php echo $uom; ?>" />
			<?php else: ?>
				<span><?php echo $uom; ?></span>
				<input type="hidden" id="uom" name="uom" value="<?php echo $uom; ?>" />
			<?php endif; ?>
		</td>
	</tr>
	<?php if($specs): ?>
	<tr><th class="custom-header" colspan="3">Specification</th></tr>
	<tr><td colspan="3"><p style="margin: 5px 0px;"><small><?php echo $specs; ?></small></p></td></tr>
	<?php endif; ?>
</tbody>
</table>
<input type="hidden" id="mrsdetails_id" name="mrsdetails_id" value="<?php echo $mrsdetails_id; ?>" />
<input type="hidden" id="mrshead_id" name="mrshead_id" value="<?php echo $mrshead_id; ?>" />
<input type="hidden" id="itemsupplier_id" name="itemsupplier_id" value="<?php echo $itemsupplier_id; ?>" />
<input type="hidden" id="supplier_index" name="supplier_index" value="<?php echo $index; ?>" />
<input type="hidden" id="description" name="description" value="<?php echo $description; ?>" />
<?php if($backToPr && $prbody_id): ?>
<input type="hidden" id="prbody_id" name="prbody_id" value="<?php echo $prbody_id; ?>" />
<?php endif; ?>
<div class="form-group">
  <label for="supplier">Supplier</label>
  <?php if($isPage == "pending"): ?>
	<?php if($isAwarded): ?>
  		<p class="form-control"><?php echo $name; ?></p>
		<input type="hidden" name="supplier" value="<?php echo $name; ?>" />
	<?php else: ?>
		<input type="text" class="form-control" id="supplier" placeholder="Supplier" name="supplier" value="<?php echo $name; ?>" required="required" />
  	<?php endif; ?>
  <?php else: ?>
  <p class="form-control"><?php echo $name; ?></p>
  <?php endif; ?>
</div>
<div class="form-group">
<?php if($isPage == "pending"): ?>
	<div class="row">
		<div class="col-md-12">
		<button type="button" class="btn btn-sm btn-info btnAddBrand pull-right"><i class="fa fa-plus"></i> Add Brand</button>
		</div>
	</div>
<?php endif; ?>
	<table id="tblBrands" class="table-stripped table-bordered table-modal" width="100%">
		<col width="45%">
		<col width="15%">
		<?php if($isPage == "awarded"): ?>
		<col width="30%">
		<?php else: ?>
		<col width="25%">
		<col width="5%">
		<?php endif; ?>
	<thead>
		<tr>
			<th class="custom-header" style="padding: 0px 10px;">Brand</th>
			<th class="custom-header" style="padding: 0px 10px;">Currency</th>
			<?php if($isPage == "awarded"): ?>
			<th class="custom-header text-right" colspan="2" style="padding: 0px 10px;">Price</th>
			<?php else: ?>
			<th class="custom-header text-right" style="padding: 0px 10px;">Price</th>
			<th class="custom-header">&nbsp;</th>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
	<?php if($isPage == "pending"): ?>
		<?php if($metaBrand): ?>
		<?php foreach($metaBrand as $key => $value): ?>
		<?php $_currency = (isset($metaCurrency[$key]) && $metaCurrency[$key])? $metaCurrency[$key]: "php"; ?>
		<?php $_amount = (isset($metaPrice[$key]) && $metaPrice[$key])? $metaPrice[$key]: ""; ?>
		<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
		<tr>
			<td><input type="text" name="brand[]" class="form-control input-sm" placeholder="Enter Brand" autocomplete="off" value="<?php echo ($value)? $value: ""; ?>" /></td>
			<td>
				<select type="text" name="currency[]" class="form-control input-sm" placeholder="Select Currency">
					<?php if($currencyData): 
							foreach($currencyData as $kk => $vv): ?>
							<?php if($_currency == $kk): ?>
								<option value="<?php echo $kk; ?>" selected><?php echo $vv; ?></option>
							<?php else: ?>
								<option value="<?php echo $kk; ?>"><?php echo $vv; ?></option>
							<?php endif; ?>
					<?php endforeach; endif; ?>
				</select>
			</td>
			<td><input type="text" name="price[]" class="form-control input-sm text-right format-currency a" placeholder="0.00" autocomplete="off" value="<?php echo $_amount; ?>" /></td>
			<td class="text-center"><button type="button" class="btn btn-sm btn-danger btnRemoveRow"><i class="fa fa-close"></i></button></td>
		</tr>
		<?php endforeach; ?>
		<?php else: ?>
		<tr>
			<td><input type="text" name="brand[]" class="form-control input-sm" placeholder="Enter Brand" autocomplete="off" /></td>
			<td>
				<select type="text" name="currency[]" class="form-control input-sm" placeholder="Select Currency">
					<?php if($currencyData): 
							foreach($currencyData as $kk => $vv): ?>
							<option value="<?php echo $kk; ?>"><?php echo $vv; ?></option>
					<?php endforeach; endif; ?>
				</select>
			</td>
			<td><input type="text" name="price[]" class="form-control input-sm text-right format-currency" placeholder="0.00" autocomplete="off" /></td>
			<td class="text-center"><button type="button" class="btn btn-sm btn-danger btnRemoveRow"><i class="fa fa-close"></i></button></td>
		</tr>
		<?php endif; ?>
	<?php else: ?>
		<?php if($isPage == "canvassed"): /*** canvassed page ***/ ?>
			<?php if($canAlterCanvass): /***canAlterCanvass ***/ ?>
				<?php if($metaBrand): ?>
				<?php foreach($metaBrand as $key => $value): ?>
				<?php $_currency = (isset($metaCurrency[$key]) && $metaCurrency[$key])? $metaCurrency[$key]: "php"; ?>
				<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
				<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
				<tr>
					<td style="padding: 0px 10px;"><input type="hidden" name="brand[]" class="ci_brand" value="<?php echo ($value)? $value: ""; ?>" /><?php echo ($value)? $value: ""; ?></td>
					<td>
						<select type="text" name="currency[]" class="ci_currency form-control input-sm" placeholder="Select Currency">
							<?php if($currencyData): 
									foreach($currencyData as $kk => $vv): ?>
									<?php if($_currency == $kk): ?>
										<option value="<?php echo $kk; ?>" selected><?php echo $vv; ?></option>
									<?php else: ?>
										<option value="<?php echo $kk; ?>"><?php echo $vv; ?></option>
									<?php endif; ?>
							<?php endforeach; endif; ?>
						</select>
					</td>
					<td colspan="2"><div class="input-group"><input type="text" name="price[]" class="form-control ci_price input-sm text-right format-currency" placeholder="0.00" autocomplete="off" value="<?php echo $_amount; ?>" />
						<span class="input-group-addon"><input type="radio" name="selected" class="ci_selected" /></span></div>
					</td>
					<?php /* <td class="text-right" style="padding: 0px 10px;"><?php echo number_format($_amount, 2, ".",","); ?></td> */ ?>
				</tr>
				<?php endforeach; ?>
				<?php else: ?>
				<tr>
					<td style="padding: 0px 10px;"></td>
					<td>&#8369; PHP</td>
					<td class="text-right" style="padding: 0px 10px;">0.00</td>
					<td class="text-center">&nbsp;</td>
				</tr>
				<?php endif; ?>		
			<?php else: /***canAlterCanvass ***/ ?>
				<?php if($metaBrand): ?>
				<?php foreach($metaBrand as $key => $value): ?>
				<?php $_currency = (isset($metaCurrency[$key]) && $metaCurrency[$key])? $metaCurrency[$key]: "php"; ?>
				<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
				<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
				<tr>
					<td style="padding: 0px 10px;">
						<input type="hidden" name="brand[]" class="ci_brand" value="<?php echo ($value)? $value: ""; ?>" />
						<?php echo ($value)? $value: ""; ?>
					</td>
					<td>
						<select type="text" name="currency[]" class="ci_currency form-control input-sm" placeholder="Select Currency">
							<?php if($currencyData): 
									foreach($currencyData as $kk => $vv): ?>
									<?php if($_currency == $kk): ?>
										<option value="<?php echo $kk; ?>" selected><?php echo $vv; ?></option>
									<?php else: ?>
										<option value="<?php echo $kk; ?>"><?php echo $vv; ?></option>
									<?php endif; ?>
							<?php endforeach; endif; ?>
						</select>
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
					<td>&#8369; PHP</td>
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
				<td><?php $xcurr = (isset($value["currency"]) && $value["currency"])? $value["currency"]: "php"; echo $currencyData[$xcurr]; ?></td>
				<td class="text-right" colspan="2" style="padding: 0px 10px;"><?php echo ($value["amount"])? $value["amount"]: "0.00"; ?></td>
			</tr>
			<?php else: ?>
				<?php foreach($value["brand"] as $kk => $vv): ?>
					<tr>
						<td style="padding: 0px 10px;"><?php echo ($vv)? $vv: ""; ?></td>
						<td><?php $xcurr = (isset($value["currency"][$key]) && $value["currency"][$key])? $value["currency"][$key]: "php"; echo $currencyData[$xcurr]; ?></td>
						<td class="text-right" colspan="2" style="padding: 0px 10px;"><?php echo ($value["amount"][$kk])? $value["amount"][$kk]: "0.00"; ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			<?php endforeach; ?>
			<?php else: ?>
				<?php if($metaBrand): ?>
				<?php foreach($metaBrand as $key => $value): ?>
				<?php $_currency = (isset($metaCurrency[$key]) && $metaCurrency[$key])? $metaCurrency[$key]: "php"; ?>
				<?php $_amount = ($metaPrice[$key])? $metaPrice[$key]: 0; ?>
				<?php $_amount = filter_var($_amount, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); ?>
				<tr>
					<td style="padding: 0px 10px;"><?php echo ($value)? $value: ""; ?></td>
					<td><?php echo $currencyData[$_currency]; ?></td>
					<td style="padding: 0px 10px;" colspan="2" class="text-right"><?php echo number_format($_amount, 2, ".", ","); ?></td>
				</tr>
				<?php endforeach; ?>
				<?php else: ?>
				<tr>
					<td style="padding: 0px 10px;"></td>
					<td>&#8369; PHP</td>
					<td class="text-right" colspan="2" style="padding: 0px 10px;">0.00</td>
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
<?php if(($backToPr && $backToPrCanvassed) && $prbody_id): $actionCounter++; $isBackToPr = true; endif; ?>
<?php if($isPage == "pending"): $actionCounter++; endif; ?>
<?php if($isPage == "canvassed" && $awardAction): $actionCounter++; endif; ?>
<?php if($actionCounter > 1): ?>
	<div class="btn-group dropup">
		<button id="btnGroupVerticalDrop4" type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"> Actions
			<i class="fa fa-angle-down"></i>
		</button>
		<ul class="dropdown-menu" role="menu" aria-labelledby="btnGroupVerticalDrop4">
			<?php if(($backToPr && $backToPrCanvassed) && $prbody_id): ?>
				<li><a href="javascript:void(0);" class="btnPR"><i class="fa fa-share-square-o"></i> Back to PO</a></li>
			<?php endif; ?>
			<?php if($isPage == "pending"): ?>
				<li><a href="javascript:void(0);" class="btnSave"><i class="fa fa-save"></i> Save</a></li>
			<?php endif; ?>
			<?php if($isPage == "canvassed" && $awardAction): ?>
				<li><a href="javascript:void(0);" class="btnAwardSupplier"><i class="fa fa-thumbs-up"></i> Award</a></li>
			<?php endif; ?>
		</ul>
	</div>
<?php else: ?>
	<?php if(($backToPr && $backToPrCanvassed) && $prbody_id): ?>
	<?php $isBackToPr = true; ?>
		<button type="button" class="btn btn-warning btnPR">Back to PO</button>
	<?php endif; ?>
	<?php if($isPage == "pending"): ?>
		<button type="button" class="btn btn-primary btnSave">Save</button>
	<?php endif; ?>
	<?php if($isPage == "canvassed" && $awardAction): ?>
		<?php if($qty > 1 && $supplierCount > 1): ?>
			<button type="button" class="btn btn-info btnAwardMultiple">Save for Multiple Award</button>
		<?php endif; ?>
		<button type="button" class="btn btn-danger btnAwardSupplier">Award</button>
	<?php endif; ?>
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
	// $('.format-currency').mask('000,000,000,000,000.00', {reverse: true});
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