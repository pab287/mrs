<?php
$currencyData = array();
$currencyData["php"] = "&#8369; PHP";
$currencyData["usd"] = "&#36; USD";
$currencyData["eur"] = "&#8364; EUR";
?>
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<?php $get = $this->input->get();
	$prId = (isset($get["id"]) && $get["id"])? $get["id"]: 0;
	$prStatus = (isset($get["status"]) && $get["status"])? $get["status"]: "undefined";
	$isTicked = (isset($get["is_ticked"]) && $get["is_ticked"] == true)? true: false;
	
	$prApproveDisapprove = (isset($pr_approve_disapprove) && $pr_approve_disapprove == true)? true: false;
?>
<section class="content-header">
  <h3>Purchase Order - View</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li><a href="<?php echo site_url("pr_head/pr_list"); ?>">Purchase Order</a></li>
	<li class="active">Purchase Order - View</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
<div class="portlet light bordered">
	<div class="portlet-body">
		<div class="row">
			<div class="col-md-4">
				<div class="portlet box blue">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-gift"></i>Purchase Order</div>
						<!-- div class="tools">
							<a href="javascript:void(0);" class="collapse"></a>
						</div -->
					</div>
					<div class="portlet-body form">
						<div class="form-body">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">PO NO:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="prno"></div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">QNE PO NO:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="qne_prno"></div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">Status:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="status"></div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">Company:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="company"></div>
								</div>
							</div>
						</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="portlet box blue">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-gift"></i>Supplier - <small>Information</small></div>
							<div class="actions">
								<a href="javascript:void(0);" class="btn btn-default btn-sm" onclick="supplierLogModal()">
									<i class="fa fa-pencil"></i> Logs
								</a>
								<?php if($this->core_layout->getUserPrivilege("pr_change_supplier") == true): ?>
								<a href="javascript:void(0);" class="btn btn-default btn-sm" onclick="changeSupplierModal()">
									<i class="fa fa-pencil"></i> Change Supplier
								</a>
								<?php endif; ?>
							</div>
					</div>
					<div class="portlet-body form">
						<div class="form-body">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">Supplier Name:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="supplier"></div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">Address:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="address"></div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">PR Date:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="created_dt"></div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="control-label col-xs-12 col-sm-12 col-md-2">Terms:</label>
									<div class="col-xs-12 col-sm-12 col-md-10 temp-container" id="term"></div>
								</div>
							</div>
						</div>
						</div>
					</div>
				</div>
			</div>
			<div id="col-right_pane" class="col-md-4">
				<div class="portlet box blue">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-gift"></i>Activity Logs
						</div>
						<div class="tools">
							<a href="javascript:;" class="collapse"> </a>
						</div>
					</div>
					<div class="portlet-body">
						<template v-if="log_count > 0">
							<div id="tempLogs" class="temp-feed">
								<div class="scroller" style="min-height: 188px; max-height: 188px;" data-always-visible="1" data-rail-visible="0" data-start="bottom">
									<ul class="feeds">
										<li v-for="(item, index) in logs">
											<div class="col1">
												<div class="cont">
													<div class="cont-col1">
														<div class="label label-sm label-success">
															<i class="fa fa-bell-o"></i>
														</div>
													</div>
													<div class="cont-col2">
														<div class="desc">{{item.msg}}</div>
													</div>
												</div>
											</div>
											<div style="float:right; margin-right: 5px">
												<div class="date"><small style="color: #bd4848; font-weight: 600;">{{item.logged_time}}</small></div>
											</div>
										</li>
									</ul>
								</div>
							</div>
							</template>
						<template v-else>
							No Activity logs Found.
						</template>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="portlet box red">
		<div class="portlet-title">
		<div class="caption">
			<i class="fa fa-pencil-square-o"></i>Award Items - <small>List</small>
		</div>
		<div class="tools"><a href="javascript:void(0);" class="collapse"></a></div>
		</div>
		<div id="awarded-item_list" class="portlet-body">                               
		<div class="table-scrollable">
		<div id="pr-listing">
		<div id="toolbar">
			<div class="form-group">
				<?php if($this->core_layout->getUserPrivilege("pr_view_only") == false): ?>
					<?php if($_state['donePo'] == false && ($_state["recanvass"] == false && $_state["cancelled"] == false) || $_state["pending"] == true || $_state['approved'] == true || $_state['cancelled'] == true || $_state['received'] == false): ?>
						<?php if($_state["disapproved"] == false && $_state["approved"] == false && $_state['received'] == false || $_state['approved'] == true): ?>
							<?php //if($this->core_layout->getUserPrivilege("resend_email")): ?>
								<!-- <button id="btnresend" type="button" class="btn btn-sm btn-info" onclick="resend_pr('approve')">Resend</button> -->
							<?php //endif; ?>
							<?php if(($this->core_layout->getUserPrivilege("edit_pr_list"))): ?>
								<button type="button" class="btn btn-success btn-sm ml-1 btnEditList" data-id="<?php echo $prId; ?>"><i class="fa fa-edit"></i> Edit</button>
							<?php endif; ?>
						<?php endif; ?>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
		<table id="table_pr" class="table table-striped table-bordered table-hover" 
			data-toggle="table"
			data-url="<?php echo site_url("pr_head/ajax_table_pr/{$prId}"); ?>"
			data-row-attributes="rowAttributes"
			data-mobile-responsive="true">
			<thead>
				<tr>
				<th data-field="code" data-width="10%" data-class="code">Stock Code</th>
				<th data-field="item" data-width="30%" data-class="item">Item Name</th>
				<th data-field="delivery_location" data-width="15%" data-class="location">Delivery Location</th>
				<th data-field="qty" data-width="10%" data-halign="center" data-align="center" data-class="qty">Qty</th>
				<th data-field="uom" data-width="5%" data-halign="center" data-align="center">Uom</th>
				<th data-field="price" data-width="10%" data-halign="right" data-align="right" data-class="price">Price</th>
				<th data-field="total" data-width="10%" data-halign="right" data-align="right" data-class="total">Total</th>
				<th data-field="status" data-width="10%" data-halign="center" data-align="center" data-class="status">Status</th>
				<?php if($prApproveDisapprove == false && $this->core_layout->getUserPrivilege("pr_view_only") == false): ?>
				<th data-field="remarks" data-width="5%" data-halign="center" data-align="center">Action</th>
				<?php endif; ?>
				</tr>
			</thead>
			<tbody></tbody>
			<tfoot>
				<tr>
					<td colspan="9">Row Count: [ <span id="total_records">0</span> ]</td>
				</tr>
			</tfoot>
		</table>
		</div>
		<table id="table3" class="table table-striped table-bordered table-hover hidden" >
			<thead>
			<tr>
			<th data-field="sc">Stock Code</th>
			<!-- <th data-field="mrsno">MRS Noy</th> -->
			<th data-field="desc">Item Name</th>
			<th data-field="dl">Delivery Location</th>
			<th data-field="qty">Qty</th>
			<th data-field="uom">UOM</th>
			<th data-field="price">Price</th>
			<th data-field="total">Total</th>
			<th data-field="remarks">Remarks</th>
			<th data-field="status">Status</th>
			<!-- <th data-field="fname">fn</th> -->
			<th data-field="action">Action</th>
			</tr>
			</thead>
			<tbody id="tbody3">
			</tbody> 
		</table>
		</div>
		<?php if($this->core_layout->getUserPrivilege("manage_pr") && $prApproveDisapprove == false && $this->core_layout->getUserPrivilege("pr_view_only") == false): ?>
		<div class="form-actions">
			<div class="row">
				<div class="col-md-12">
				<?php if(($_state["recanvass"] == false && $_state["cancelled"] == false) || $_state["pending"] == true && $_state['donePo'] == false || $_state['cancelled'] == true || $_state['received'] == false): ?>
					<?php if($_state["disapproved"] == false && $_state["approved"] == false && $_state['donePo'] == false && $_state['received'] == false): ?>
						<?php if($this->core_layout->getUserPrivilege("approved_by_purchaser") || $this->core_layout->getUserPrivilege("manage_pr")): ?>
							<?php if($has_po_for_approval): ?>
								<button id="btnCancelled" type="button" class="btn btn-sm btn-warning ml-1 pull-right" onclick="save_status('cancel','cancelled')">Cancel</button> &nbsp;
							<?php else: ?>
								<button id="btnCancelled" type="button" class="btn btn-sm btn-warning ml-1 pull-right" disabled>Cancel</button> &nbsp;
							<?php endif; ?>
						<?php endif; ?>
					<?php endif; ?>
					<?php if($_state["approved"] == false): ?>
						<?php if($this->core_layout->getUserPrivilege("approved_by_purchaser") || $this->core_layout->getUserPrivilege("manage_pr")): ?>
							<!-- <button id="btnDisApproved" type="button" class="btn btn-sm btn-danger ml-1 pull-right" onclick="save_status('disapprove','disapproved')">Disapprove</button> &nbsp; -->
						<?php endif; ?>
					<?php endif; ?>
					<?php if($_state["disapproved"] == false && $_state["approved"] == false && $_state['donePo'] == false && $_state['received'] == false): ?>
						<?php if($this->core_layout->getUserPrivilege("approved_by_purchaser") || $this->core_layout->getUserPrivilege("manage_pr")): ?>
							<?php if($has_po_for_approval): ?>
								<button id="btnApproved" type="button" class="btn btn-sm btn-success ml-1 pull-right" onclick="save_status('approve','approved')">Approve</button> &nbsp;
							<?php else: ?>
								<button id="btnApproved" type="button" class="btn btn-sm btn-success ml-1 pull-right" disabled>Approve</button> &nbsp;
							<?php endif; ?>
						<?php endif; ?>
					<?php endif; ?>
				<?php endif; ?>
				<?php /*** var_dump($_state); ***/ ?>
				<?php /*** <button id="btnHold" type="button" class="btn btn-sm btn-warning pull-right" onclick="save_status('hold','hold')">Hold</button> ***/ ?>
				<?php if($_state['approved'] == true): ?>
					<button id="btnDonePo" type="button" class="btn btn-sm btn-success ml-1 pull-right" onclick="donePO(<?=$_GET['id'] ?>)">Done PO</button> &nbsp;
				<?php endif; ?>

				<?php if($_state['donePo'] == true): ?>
					<button id="btnUndoDonePO" type="button" class="btn btn-sm btn-success ml-1 pull-right" onclick="undoPO(<?=$_GET['id'] ?>)">Undo PO</button> &nbsp;
				<?php endif; ?>
				</div>
			</div>
		</div>
		<?php endif; ?>
		<?php /* } } */ ?> 
		</div>
	</div>
</div>
</section>
</div>
</div>

<div class="modal fade" id="modal-change_supplier" role="dialog">
	<div class="modal-dialog modal-xl"> 
		<div class="modal-content">
			<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h3 class="modal-title">Change Supplier - Purchase Order</h3>
			</div>
			<div class="modal-body form" id="form-supplier_content">
			<form id="frmUpdatePrSupplier" class="horizontal-form" action="<?php echo site_url("pr_head/update_pr_supplier"); ?>">
			<input type="hidden" name="id" v-model="row.id" />
			<div class="form-body">
				<div class="row no-margin">
					<div class="col-md-6">
						<div class="form-group">
							<label class="control-label">New Supplier *</label>
							<input type="hidden" name="supplier_name" id="supplier_name" />
							<select id="supplier_id" class="form-control select2" name="supplier_id" v-bind:data-supplier_id="row.supplier_id" data-validation="required"></select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label class="control-label">Current Supplier</label>
							<h5>{{row.supplier}}</h5>
						</div>
					</div>
				</div>
				<div class="row no-margin">
					<div class="col-md-12">
						<div class="form-group">
							<label class="control-label">Remarks (Optional)</label>
							<textarea id="remarks" class="form-control" name="remarks" rows="5" style="resize: none;"></textarea>
						</div>
					</div>
				</div>
				<div class="row no-margin">
					<div class="col-md-12">
						<table id="tbl-update_items" class="table table-striped table-bordered" width="100%">
						</table>
					</div>
				</div>
			</div>
			</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" onclick="submitPrSupplierUpdate()">Save</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" id="modal-log_supplier" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h3 class="modal-title">Supplier Logs - Purchase Order</h3>
			</div>
			<div class="modal-body" id="form-supplier_log_content">
				<div class="portlet-body">
					<template v-if="count > 0">
						<div class="general-item-list">
							<div class="item" v-for="(item, index) in rows">
								<div class="item-head">
									<div class="item-details">
										<img class="item-pic rounded" src="<?php echo base_url("assets/images/defaultAvatar.png"); ?>">
										<a href="javascript:void(0);" class="item-name primary-link" style="text-decoration: none;">{{item.display_name}}</a>
										<span class="item-label">{{item.display_date}}</span>
									</div>
									<!-- span class="item-status">
										<span class="badge badge-empty badge-success"></span>
										Open
									</span -->
								</div>
								<div class="item-body">
									<template v-if="item.remarks">
										Supplier has been changed from <strong>`{{item.previous_supplier}}`</strong> to <strong>`{{item.current_supplier}}`</strong> with remarks `{{item.remarks}}`.
									</template>
									<template v-else>
										Supplier has been changed from <strong>`{{item.previous_supplier}}`</strong> to <strong>`{{item.current_supplier}}`</strong>.
									</template>
								</div>
								<div>
								<template v-if="item.item_count > 0">
									<table class="table table-hover table-light">
										<thead>
											<tr class="uppercase">
												<th> ITEM NAME </th>
												<th> FROM QTY </th>
												<th> TO QTY </th>
												<th> FROM PRICE </th>
												<th> TO PRICE </th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="(citem, cindex) in item.current_items">
												<td>{{citem.item}}</td>
												<td>{{citem.qty}}</td>
												<td><strong>{{citem.current_qty}}</strong></td>
												<td>{{citem.price}}</td>
												<td><strong>{{citem.current_price}}</strong></td>
											</tr>
										</tbody>
									</table>
								</template>
								</div>
							</div>
						</div>
					</template>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<style>
	#table_pr tbody tr.row-disabled td.status{
		color: #e7505a;
	}
</style>
<script type="text/javascript">
var prno;
var _awardedItemList = $("#awarded-item_list");
var _isTicked = <?php echo ($isTicked)? "true": "false"; ?>;

if(_isTicked == true){
	var _id = <?php echo ($prId)? $prId: 0; ?>;
	if(_id){
		$.ajax({
			url: "<?php echo site_url("pr_head/get_pr_status"); ?>",
			type: "post",
			dataType: "json",
			data: { id: _id },
			success: function(json){
				if(json.response){
					toastr.success(json.toastr_msg, null, { timeOut: 7000 });
				}
			}
		});		
	}
}

var dtUpdateSupplierItems;
var tempCurrencyData = [];
tempCurrencyData = <?php echo json_encode($currencyData); ?>;

var submitPrSupplierUpdate = function(){
	$("#frmUpdatePrSupplier").submit();
}

$(document).ready(function() {
	$('#btnClose').prop('disabled', false);
	pr_details();
	var getUrlStatus = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)), sURLVariables = sPageURL.split('&'), sParameterName, i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	};
	$('#btnClose').prop('disabled', false);
	
	$("#table_pr").bootstrapTable({
		onLoadSuccess: function (result) {
			var _data = result.data;
			_modalRemarks();
			returnNumeric();
			doneTypingQty("pr_qty");

			$("#table_pr tfoot span#total_records").empty().text(_data.length);
			
			setTimeout(function(){
				_disableCancelledItems(_data);
			}, 1000);
			
			if(result.data.length == 0){
				$("#btnApproved").prop('disabled', true);
			}
		},
	});

	dtUpdateSupplierItems = $("#tbl-update_items").DataTable({
		dom: "tr",
		ordering: false,
		ajax: {
			url: "<?php echo site_url("pr_head/get_temp_item_datatable_request"); ?>",
			type: "post",
			dataType: "json",
			data: function(d){
				d.id = getTempUrlParameter("id");
				return d;
			},
		},
		columns: [
			{ data: "item", title: "Item Name", orderable: false },
			{ data: "currency", title: "Currency", orderable: false, className: "dt-col_currency",
				render: function(data, type, row, meta){
					var tempHtml = "<select class='form-control' id='currency_"+row.id+"' name='currency["+row.id+"]' data-id='"+row.id+"' data-field='currency'>";
						tempHtml += "<option selected disabled> --- </option>";
					if(typeof tempCurrencyData == "object"){
						$.each(tempCurrencyData, function(i, v){
							tempHtml += "<option value='"+i+"'>"+v+"</option>";
						});
					}
					tempHtml += "</select>";
					return tempHtml; 
				}
			},
			{ data: "qty", title: "Qty", orderable: false, className: "text-right dt-col_qty text-right",
				render: function(data, type, row, meta){
					var tempHtml = "<div class='form-group'><input type='text' class='form-control text-right' name='qty["+row.id+"]' value='"+data+"' data-id='"+row.id+"' data-field='qty' /></div>";
					return tempHtml; 
				}
			},
			{ data: "price", title: "Price", orderable: false, className: "text-right dt-col_price text-right",
				render: function(data, type, row, meta){
					var tempHtml = "<div class='form-group'><input type='text' class='form-control text-right' name='price["+row.id+"]' value='"+data+"' data-id='"+row.id+"' data-field='price' /></div>";
					return tempHtml; 
				}
			},
			{ data: null, title: "Total", orderable: false, className: "text-right", 
				render: function(data, type, row, meta){
					var _tempNumber = parseFloat(row.qty) * parseFloat(row.price);
					_tempNumber = numberFormat(_tempNumber);
					return _tempNumber;
				}  
			},
		], drawCallback: function(settings){
			_self = $(this);
			setTimeout(function(){
				var json = settings.json;
				if(typeof json !== "undefined"){
					var jsonData = json.data;
					$.each(jsonData, function(i, v){
						var tempId = v.id;
						var tempCurrency = v.currency;
						_self.find("#currency_"+tempId).val(tempCurrency);
					});
				}
			}, 500);

			_self.find("select").on("change", function(e){ tempCallback(e); });

			var timer = undefined, timeout = 200;

			_self.find("input").keyup(function(e) {
				if(typeof timer == "undefined") {
				timer = setTimeout(function() {
					tempCallback(e);
				}, timeout);
				}
			}).keydown(function(e) {
				if(typeof timer !== "undefined") {
				clearTimeout(timer);
				timer = undefined;
				}
			});
		}
	});

	var tempCallback = function(e){
		var cValue = e.target.value;
		var cId = $(e.target).data("id");
		var cField = $(e.target).data("field");
		var currentTarget = $(e.target);
		updateTempField(cId, cField, cValue, currentTarget);
	}

	function updateTempField(id=0, field=null, value=null, currentTarget=null){
		if((typeof id !== "undefined" && typeof field !== "undefined" && typeof value !== "undefined") && (id !== 0 && field !== null && value !== null)){
			$.ajax({
				url: "<?php echo site_url("pr_head/update_temp_field"); ?>",
				type: "post",
				dataType: "json",
				global: false,
				data: { id: id, field: field, value: value },
				success: function(json){
					if(json.response){
						var currentInput = currentTarget.closest("tr").find("input");
						if(typeof currentInput !== "undefined"){
							var tempQty = 0;
							var tempPrice = 0;
							currentInput.each(function(i, e){
								if($(e).data("field") == "qty"){
									tempQty = $(e).val();
								}else if($(e).data("field") == "price"){
									tempPrice = $(e).val();
								}
							});

							var tempTotal = tempQty * tempPrice;
							tempTotal = numberFormat(tempTotal);
							var tdLastChild = currentInput.closest("tr").find("td:last-child");
							if(typeof tdLastChild !== "undefined"){
								tdLastChild.text(tempTotal);
							}
						}
					}
				} 
			});
		}
	}

	setTimeout(function(){
		$("#modal-change_supplier select#supplier_id").select2({
			width: "100%",
			placeholder: "Select an option",
			dropdownParent: $("#modal-change_supplier"),
			ajax: {
				url: "<?php echo site_url("pr_head/get_supplier_select2_data"); ?>",
				dataType: "json",
				delay: 250,
				data: function (params) {
					params.supplier_id = $(this).data("supplier_id");
					return params;
				},
				processResults: function (data) {
					return data;
				}
			}
		}).on("select2:select", function (e) {
			var target = $(e.target);
			var currentValue = e.target.value;
			var currentText = target.text();
			$("#modal-change_supplier input#supplier_name").val(currentText);
		});
	}, 200);

	activityLogs();
});

jQuery(document).on("click", ".btnSaveChanges", function(){
	var prId = $(this).data("id");
	var _form = $("#frmPrItems");
	var _editedContent = $(".edited-content").length;
	
	if(typeof _form !== "undefined"){
		var _prQty = $(".pr_qty");
		if(typeof _prQty !== "undefined" && _prQty.length > 0){
			var _action = _form.attr("action");
			if(typeof _action !== "undefined"){
				var _formData = _form.serialize();
				
				if(_editedContent > 0){	_formData += "&id="+prId+"&edited_content=true"; }
				else{ _formData += "&id="+prId+"&edited_content=false"; }
				
				$.ajax({
					url: _action,
					type: "post",
					dataType: "json",
					data: _formData,
					success: function(json){
						if(json.response){
							location.reload();
						}else{
							/*** toastr.error("Purchase Request - View", "Error saving changes!"); ***/
							toastr.error("Purchase Request - View", json.toastr_msg);
						}
					}
				});
			}			
		}else{
			location.reload();
		}
	}
});

jQuery(document).on("change", "#item_status", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _value = _self.val();
	var _title = "";
	var _htmlx = "";
	
	if(_value == "Recanvassed PO"){
		_title = "Purchase Order - Recanvass Item";
	}
	if(_value == "Cancelled PO"){
		_title = "Purchase Order - Cancelled Item";	
	}

	if(_value == "PO For Approval"){
		_title = "Purchase Order - PO For Approval";	
	}
	
	if(typeof _value !== "undefined" && _value !== "Pending Item"){
		if(_value == 'Recanvassed PO'){
			_htmlx += "<div class='row'>";
			_htmlx += "<div class='col-md-8' style='text-align:left'>";
			_htmlx += '<div class="row" style="display: flex;"><div class="col-md-1" style="margin-right: 10px;"><input type="checkbox" id="isOther" aria-label="Checkbox for following text input" value="1"></div><div class="col-md-10" style="padding: 0">Recanvass to other Supplier</div></div>';
			_htmlx += "</div>";
			_htmlx += "<div id='recanvassQty' class='col-md-4 hidden' style='text-align:left'>";
			_htmlx += "Quantity: ";
			_htmlx += "<input type='number' id='recanvass_qty' class='form-control form-control-sm'>";
			_htmlx += "</div>";
			_htmlx += "</div>";
		}
		_htmlx += "<p>Leave your remarks?</p>";
		_htmlx += "<textarea id='txtRemarks' class='form-control' rows='5' placeholder='Enter Remarks (Optional)'></textarea>";
		swal({
			title: _title,
			text: _htmlx,
			html: true,
			showCancelButton: true,
			confirmButtonClass: "btn-danger",
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			closeOnConfirm: false,
		}, function(d){
			var _remarks = document.getElementById("txtRemarks").value;
			var rowRemarks = $("#pr_remarks-"+_dataId);
			rowRemarks.addClass("edited-content");
			rowRemarks.val(_remarks);
			
			if(_value == 'Recanvassed PO'){
				var _recanvass_qty = document.getElementById("recanvass_qty").value;
				var rowRecanvass_qty = $("#pr_recanvassQty-"+_dataId);
				rowRecanvass_qty.addClass("edited-content");
				rowRecanvass_qty.val(_recanvass_qty);
	
				var _isOther = typeof $("#isOther:checked").val() !== 'undefined' ? $("#isOther:checked").val() : 0;
				var rowIsOther = $("#pr_isOther-"+_dataId);
				rowIsOther.addClass("edited-content");
				rowIsOther.val(_isOther);

				if(!$("#recanvassQty").hasClass('hidden')){
					if(typeof _recanvass_qty !== 'undefined' && _recanvass_qty){
						swal.close();
					}else{
						toastr.error("Purchase Order - Recanvass Item", "Recanvass Quantity field is empty!");
					}
				}else{
					swal.close();
				}
			}else{
				swal.close();
			}
		});		
	}
});

jQuery(document).on('click', '#isOther', function(){
	if($(this).is(":checked")){
		$("#recanvassQty").removeClass('hidden');
	}else{
		$("#recanvassQty").addClass('hidden');
	}
});

jQuery(document).on("click", ".btnEditList", function(){
	var prId = $(this).data("id");
	$.ajax({
		url: "<?php echo site_url("pr_head/get_ajax_edit_prlist"); ?>",
		type: "post",
		dataType: "json",
		data: { id: prId },
		success: function(json){
			if(json.response){
				_awardedItemList.empty().append(json.html);
				$("#table_pr").bootstrapTable({
					onLoadSuccess: function (result) {
						var _data = result.data;
						_disableCancelledItems(_data);
						
						_modalRemarks();
						returnNumeric();
						doneTypingQty("pr_qty");
						_editableContent();
						$("#table_pr tfoot span#total_records").empty().text(_data.length);
					},
				});
			}else{
				toastr.error("Purchase Order - View", "Edit Action has no data to fetch!");
			}
		}
	});
});
var _disableCancelledItems = function(_data){
	var tbody = $("#table_pr").find("tbody");
	if(typeof tbody !== "undefined"){
		_data.forEach(function(row, i){
			if(row.state == false){
				var _rows = tbody.find("tr");
				if(typeof _rows !== "undefined" && _rows.length > 0){
					var cRow = $(_rows[i]);
					if(typeof cRow !== "undefined"){
						cRow.addClass("row-disabled");
						cRow.find("td.bs-checkbox").empty();
						cRow.find("td.status").addClass("status-disabled");
					}
				}
			}
		});							
	}
}

var _modalRemarks = function(){
	$("#table_pr").on("click", ".btnRemarks", function(){
		var _prId = $(this).data("pr_id");
		$.ajax({
			url: "<?php echo site_url("pr_head/get_ajax_pr_remarks"); ?>",
			type: "post",
			dataType: "json",
			data: { id: _prId },
			success: function(json){
				if(json.response){
					var _mdlRemarks = $("#modal-remarks");
					if(typeof _mdlRemarks !== "undefined"){
						_mdlRemarks.find(".modal-content").empty().append(json.html);
						_mdlRemarks.modal("show");
					}
				}else{
					toastr.error("Purchase Request", "Row data does not exist!");
				}
			}
		});
	});
	$('[data-toggle="tooltip"]').tooltip();
}

jQuery(document).on("click", ".btnRecanvassItems", function(){
	var _prId = $(this).data("pr_id");
	_prId = (_prId)? _prId: 0;
	
	var _selected = $("#table_pr").bootstrapTable("getSelections");
	if(typeof _selected !== "undefined" && _selected.length > 0){
		_arrIds = [];
		_selected.forEach(function(row){
			_arrIds.push(parseInt(row.id));
		});
		
		var _htmlx = "<p>Are you sure you want recanvass this items from purchase request?</p>";
		_htmlx += "<textarea id='txtRemarks' class='' rows='5' placeholder='Enter Remarks'></textarea>";
		swal({
			title: "Purchase Request - Recanvass Item(s)",
			text: _htmlx,
			html: true,
			showCancelButton: true,
			confirmButtonClass: "btn-danger",
			confirmButtonText: "Yes",
			cancelButtonText: "Cancel",
			closeOnConfirm: true,
		}, function(){
			var _remarks = document.getElementById("txtRemarks").value;
			
			$.ajax({
				url: "<?php echo site_url("pr_head/recanvass_pritems"); ?>",
				type: "post",
				dataType: "json",
				data: { id: _arrIds, pr_id: _prId, remarks: _remarks },
				beforeSend: function(){
					$("#modal_form_loading").modal('show');
				},
				success: function(json){
					var _modalClose = false;
					if(json.response){
						$("#table_pr").bootstrapTable("refresh");
						$("#table_pr").bootstrapTable({
							onLoadSuccess: function (data) {
								var _data = result.data;
								_disableCancelledItems(_data);
							
								_modalRemarks();
								returnNumeric();
								doneTypingQty("pr_qty");
							},
						});
						toastr.success("PR Items", "PR Items has been set to recanvass.");
						_modalClose = true;
					}else{
						toastr.error("PR Items", "Error on executing the PR Re-canvass Item");
						_modalClose = true;
					}
					if(_modalClose){ $("#modal_form_loading").modal('hide'); }
					if(json.email_sent){ toastr.success("PR Re-canvass Items", "Email has been sent.");
					}else{ toastr.error("PR Re-canvass Items", "Error sending email!"); }
				}
			});
		});
	}
});

jQuery(document).on("click", ".btnCancelItems", function(){
	var _prId = $(this).data("pr_id");
	_prId = (_prId)? _prId: 0;
	
	var _selected = $("#table_pr").bootstrapTable("getSelections");
	alert();
	// if(typeof _selected !== "undefined" && _selected.length > 0){
	// 	_arrIds = [];
	// 	_selected.forEach(function(row){
	// 		_arrIds.push(parseInt(row.id));
	// 	});
		
	// 	var _htmlx = "<p>Are you sure you want cancel this items from purchase request?</p>";
	// 	_htmlx += "<textarea id='txtRemarks' class='' rows='5' placeholder='Enter Remarks'></textarea>";
	// 	swal({
	// 		title: "Purchase Request - Cancel Items(s)",
	// 		text: _htmlx,
	// 		html: true,
	// 		showCancelButton: true,
	// 		confirmButtonClass: "btn-danger",
	// 		confirmButtonText: "Yes",
	// 		cancelButtonText: "Cancel",
	// 		closeOnConfirm: true,
	// 	}, function(){
	// 		var _remarks = document.getElementById("txtRemarks").value;
			
	// 		$.ajax({
	// 			url: "<?php echo site_url("pr_head/cancel_pritems"); ?>",
	// 			type: "post",
	// 			dataType: "json",
	// 			data: { id: _arrIds, pr_id: _prId, remarks: _remarks },
	// 			beforeSend: function(){
	// 				$("#modal_form_loading").modal('show');
	// 			},
	// 			success: function(json){
	// 				var _modalClose = false;
	// 				if(json.response){
	// 					$("#table_pr").bootstrapTable("refresh");
	// 					$("#table_pr").bootstrapTable({
	// 						onLoadSuccess: function (data) {
	// 							var _data = result.data;
	// 							_disableCancelledItems(_data);
							
	// 							_modalRemarks();
	// 							returnNumeric();
	// 							doneTypingQty("pr_qty");
	// 						},
	// 					});
	// 					toastr.success("PR Items", "PR Items has been cancelled.");
	// 					_modalClose = true;
	// 				}else{
	// 					toastr.error("PR Items", "Error on executing the PR Cancel Item");
	// 					_modalClose = true;
	// 				}
	// 				if(_modalClose){ $("#modal_form_loading").modal('hide'); }
	// 				if(json.email_sent){ toastr.success("PR Cancelled Items", "Email has been sent.");
	// 				}else{ toastr.error("PR Cancelled Items", "Error sending email!"); }
	// 			}
	// 		});
	// 	});
	// }
});


jQuery(document).on("click", ".btnSaveRemarks", function(){
	var _mdlRemarks = $("#modal-remarks");
	if(typeof _mdlRemarks !== "undefined"){
		var inptId = _mdlRemarks.find(".form-group input#modal-id");
		var inptRemarks = _mdlRemarks.find(".form-group textarea#modal-remarks");
		
		if(typeof inptId !== "undefined" && typeof inptRemarks !== "undefined"){
			var _remarksId = inptId.val();
			var nRemarks = inptRemarks.val();
			
			$.ajax({
				url: "<?php echo site_url("pr_head/ajax_update_pr_remarks"); ?>",
				type: "post",
				dataType: "json",
				data: { id: _remarksId, remarks: nRemarks },
				success: function(json){
					if(json.response){
						var btnRemarks = $("#"+json.remarks_id);
						if(typeof btnRemarks !== "undefined"){
							if(json.state){
								if(!btnRemarks.hasClass("btn-info")){ btnRemarks.addClass("btn-info"); }
							}else{
								if(btnRemarks.hasClass("btn-info")){ btnRemarks.removeClass("btn-info"); }
							}
						}
						toastr.success("Purchase Request - Remarks", "Remarks has been saved.");
					}else{
						toastr.error("Purchase Request - Remarks", "Row data does not exist!");
					}
				}
			});
			/* var hiddenRemarks = $("#"+_remarksId);
			
			if(typeof hiddenRemarks !== "undefined"){ hiddenRemarks.val(nRemarks); } */
		}
		_mdlRemarks.modal("hide");
	}
});

var prTableRefresh = function(){ $("#table_pr").bootstrapTable("refresh"); }
var returnNumeric = function(){
	$('.numeric-qty').bind('keypress', function(e){
		var keyCode = (e.which)?e.which:event.keyCode;
		return !(keyCode>31 && (keyCode<48 || keyCode>57)); 
	});
}

var _editableContent = function(){
	jQuery("#frmPrItems").on("change keyup", "input, select", function(){
		var _self = jQuery(this);
		if(!_self.hasClass("edited-content")){
			_self.addClass("edited-content");			
		}
	});
}

var doneTypingQty = function(docId, callback){
	var typingTimer;
	var doneTypingInterval = 500;
	var $input = $('.'+docId);

	$input.on('keyup change', function () {
		var _self = $(this);
		clearTimeout(typingTimer);
		typingTimer = setTimeout(function(){
			doneTyping(_self);
		}, doneTypingInterval);
	}).maskMoney();

	$input.on('keydown', function () {
	  clearTimeout(typingTimer);
	});
	
	function doneTyping(_input) {
		var _row = _input.closest("tr");
		var _index = _input.data("index");
		var _qty = _input.val();
		
		if(typeof _row !== "undefined"){
			var _price = _row.find("td.price");
			var _total = _row.find("td.total");
			
			var strPrice = _price.text();
			var strTotal = _total.text();
			
			strQty = _qty.replace(/\,/g, "");
			strPrice = strPrice.replace(/\,/g, "");
			strTotal = strTotal.replace(/\,/g, "");
			
			var _zTotal = parseFloat(strQty) * parseFloat(strPrice);
			_zTotal = (_zTotal)? _zTotal.toLocaleString(undefined, {minimumFractionDigits: 2}): "0.00";
			
			/*** console.log(_qty);
			console.log(strPrice);
			console.log(_zTotal); ***/
			
			_total.text(_zTotal);
			
		}
	}
}

function pr_details(){
	var getUrlParameter = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	};

	if(getUrlParameter('status')=="Approved"){ 
		toastr.success("This Purchase Request has been approved.", null, { timeOut: 7000 });
		$("#btnapp").addClass('hidden');
		$("#btnhld").addClass('hidden');
		$("#btndap").addClass('hidden');
		$(':button').prop('disabled', true);
		$('#btnClose').prop('disabled', false);
	}

	if(getUrlParameter('status')=="Hold"){
		$("#btnapp").removeClass('hidden');
		$("#btnhld").addClass('hidden');
		$("#btndap").removeClass('hidden');
		$('#btnClose').prop('disabled', false);
	}

	if(getUrlParameter('status')=="Disapproved"){
		toastr.error("This Purchase Request has been disapproved.", null, { timeOut: 7000 });
		$("#btnapp").removeClass('hidden');
		$("#btnhld").removeClass('hidden');
		$("#btndap").addClass('hidden');
		$(':button').prop('disabled', true);
		$('#btnClose').prop('disabled', false);
	}

	if(getUrlParameter('status')=="ForApproved"){
		toastr.info("This Purchase Request is for approval", null, { timeOut: 10000 });
		$('#btnClose').prop('disabled', false);
	}
	
	if(getUrlParameter('status')=="prDonePO"){
		toastr.info("The status of this purchase request is `Done PO`.", null, { timeOut: 7000 });
	}
	
	if(getUrlParameter('status')=="prApproved"){
		toastr.success("The status of this purchase request is `Approved`.", null, { timeOut: 7000 });
	}
	
	if(getUrlParameter('status')=="prDisapproved"){
		toastr.error("The status of this purchase request is `Disapproved`.", null, { timeOut: 7000 });
	}
	
	if(getUrlParameter('status')=="prCancelled"){
		toastr.error("The status of this purchase request is `Cancelled`.", null, { timeOut: 7000 });
	}
	
	if(getUrlParameter('status')=="prRecanvassed"){
		toastr.warning("The status of this purchase request is `Re-canvassed`.", null, { timeOut: 7000 });
	}
	
	$('#btnClose').prop('disabled', false);
	$.ajax({
		url : "<?php echo site_url('Pr_head/ajax_edit'); ?>"+"/"+getUrlParameter('id'),
		type: "GET",
		dataType: "JSON",
		success: function(data){
			$(".temp-container").empty();
			var _createdAt = moment(data.data.created_dt).format('MMMM DD, YYYY');
			var _prAddress = (data.data.address)? data.data.address: "No Assigned Address";
			$('#prno').append('<p style="padding: 0;"><b>'+data.data.prno+'</b></p>');
			// if(typeof data.data.qne_prno !== "undefined" && data.data.qne_prno !== ""){
			// 	$('#qne_prno').append('<p style="padding: 0;"><b>'+data.data.qne_prno+'</b></p>');
			// }else{
			// 	$('#qne_prno').append('<p style="padding: 0;"><b>---</b></p>');
			// }
			if(typeof data.data.qne_status !== "undefined" && data.data.qne_status !== "" && data.data.qne_status != 'Pending'){
				$('#qne_prno').append('<p style="padding: 0;"><b>'+data.data.qne_status+'</b></p>');
			}else{
				$('#qne_prno').append('<p style="padding: 0;"><b>---</b></p>');
			}
			prno = data.data.prno;
			$('#supplier').append('<p style="padding: 0;"><b>'+data.data.supplier_name+'</b></p>');
			$('#address').append('<p style="padding: 0;"><b>'+_prAddress+'</b></p>');
			$('#cp').append('<p style="padding: 0;"><b>'+data.data.contact_person+'</b></p>');
			$('#status').append('<p style="padding: 0;"><b><span class="label label-success">'+(data.data.pr_status=="Pending PR"?"PENDING PR":data.data.pr_status)+'</span></b></p>');
			$('#approved_by').append('<p style="padding: 0;"><b>'+data.data.approved_by+'</b></p>');
			$('#approved_dt').append('<p style="padding: 0;"><b>'+data.data.approved_dt+'</b></p>');
			$('#company').append('<p style="padding: 0;"><b>'+data.data.project_desc+'</b></p>');
			$('#created_dt').append('<p style="padding: 0;"><b>'+_createdAt+'</b></p>');
			if(typeof data.data.term !== "undefined" && data.data.term !== ""){
				$('#term').append('<p style="padding: 0;"><b>'+data.data.term+'</b></p>');
			}else{
				$('#term').append('<p style="padding: 0;"><b>---</b></p>');
			}
			
			/* view_items(getUrlParameter('id')); */
			if(data.data.pr_status=='Approved PR'){
				$("#btnApproved").attr('disabled',true);
				$("#btnHold").attr('disabled',true);
				$("#btnDisApproved").attr('disabled',true);
				$("#btnresend").attr('disabled',true);
			}
		},
		error: function (jqXHR, textStatus, errorThrown){
			if(errorThrown){ toastr.error(errorThrown); }
		}
	});
}
function view_items(id){    
	var getUrlParameter = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	};  
	var url = "<?php echo site_url('Pr_head/ajax_get_pr_body')?>/" + id;
	if(getUrlParameter('status')=="Approved"){
		url = "<?php echo site_url('Pr_head/ajax_get_pr_body3')?>/" + id;
	}
	$.ajax({
		url : url,
		type: "POST",
		dataType: "JSON",
		success: function(data){
			if(getUrlParameter('status')=="Approved"){
				$('#table3').on('post-body.bs.table', function() {
					$(':button').prop('disabled', true); 
				});
				$("#table3").removeClass('hidden');          
				var a = new Array();
				for (x = 0; x < data.data.length; x++) {
					a[x] = {
						//"mrsno": data.data[x][0],
						"desc": data.data[x][2],
						"price": data.data[x][9],
						"qty": data.data[x][10],
						"total": data.data[x][11], 
						"remarks": data.data[x][14], 
						"action": data.data[x][13], 
						"status": data.data[x][15], 
						"fname": data.data[x][16], 
						"action": data.data[x][17], 
						"dl": data.data[x][18], 
						"sc": data.data[x][1], 
						"uom": data.data[x][19], 
						"info": data.data[x][20], 
					};
				}
				
				$('#table3').bootstrapTable({
					data: a,
					detailView: true,
					onExpandRow: function (index, row, $detail){
						var supplier;
						var price;
						if(row.info[0].s1isawarded==1){
							supplier = 's1name';
							price = numberWithCommas('s1amount');
						}
						if(row.info[0].s2isawarded==1){
							supplier = 's2name';
							price = numberWithCommas('s2amount');
						}
						if(row.info[0].s3isawarded==1){
							supplier = 's3name';
							price = numberWithCommas('s3amount');
						}
						if(row.info[0].s4isawarded==1){
							supplier = 's4name';
							price = numberWithCommas('s4amount');
						}
						if(row.info[0].s5isawarded==1){
							supplier = 's5name';
							price = numberWithCommas('s5amount');
						}
						price2 = price;
						$detail.html('<table></table>').find('table').bootstrapTable({
						columns: [{	field: 's1amount', title: row.info[0].s1name },
							{ field: 's2amount', title: row.info[0].s2name },
							{ field: 's3amount',	title: row.info[0].s3name },
							{ field: 's4amount',title: row.info[0].s4name },
							{ field: 's5amount',title: row.info[0].s5name },
							{ field: supplier,title: 'Supplier'	},
							{field: price2,	title: 'Price' },
							{field: 'itempr',title: 'PR NO' },
							{field: 'prdt',title: 'PR Date' },
							{field: 'itempo',title: 'PO NO'},
							{field: 'update_po_dt',title: 'PO Date' },
							{field: '',title: 'Remarks' },
						],
						data: row.info,
						filter: true                     
						});
					}

				});
			}else{
				$("#table2").removeClass('hidden');
				$("#table2").find("tbody").empty();
				for (x = 0; x < data.data.length; x++) {	
					var _html = '';
					_html += '<tr class="trclass">';
					_html += '<td class="bs-checkbox"><input data-id="'+data.data[x][0]+'" name="btSelectItem" type="checkbox"></td>';
					_html += '<td>' + data.data[x][1] + '</td><td>' + data.data[x][2]+ '</td><td>' + data.data[x][15]+ '</td>';
					_html += '<td>' + data.data[x][10]+ '</td><td>' + data.data[x][16]+ '</td><td>' + data.data[x][9]+ '</td>';
					_html += '<td>' + data.data[x][11]+ '</td><td>' + data.data[x][13]+ '</td><td>' + data.data[x][14] + '</td>';
					_html += '</tr>';
					
					$('#tbody2').append(_html);                  
				}
			}
			$(".item_status").select2();
		},
		error: function (jqXHR, textStatus, errorThrown){
			alert('Error: "ajax_view_destinations"');
		}
	});
}

function numberWithCommas(x)
{
	return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function formatThousandsWithRounding(n, dp){
	var w = n.toFixed(dp), k = w|0, b = n < 0 ? 1 : 0,
	u = Math.abs(w-k), d = (''+u.toFixed(dp)).substr(2, dp),
	s = ''+k, i = s.length, r = '';
	while ( (i-=3) > b ) { r = ',' + s.substr(i, 3) + r; }
	return s.substr(0, i + 3) + r + (d ? '.'+d: '');
};


function actionbtn(status)
{
	$('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
	var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
	$.ajax({
		url : "<?php echo site_url('Mrsdetails_Email/mrs_request_status_offline')?>/" +status+"/"+ getUrlParameter('id'),
		type: "POST",
		dataType: "JSON",
		success: function(data)
		{  
			$('#modal_form_loading').modal('hide');
			//closex();
		},
		error: function (jqXHR, textStatus, errorThrown)
		{
			alert('Error: "ajax_view_destinations"');
		}
	});
}
function updateitemstatus(id,item,select)
{
	var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};

	BootstrapDialog.show({
		title: 'Suspend User Account',
		type: 'type-primary',
		message: 'Do you want to update <b>'+item+'</b> item to <b>'+$("#"+select).val()+'</b> status?',
		buttons: [{
		label: '  Yes',
		icon: 'glyphicon glyphicon-ok',
		cssClass: 'btn-primary',
		action: function(dialog) {
			$.ajax({
				url : "<?php echo site_url('Pr_head/ajax_update_item_status')?>/" + id+"/"+$("#"+select).val(),
				type: "POST",
				dataType: "JSON",
				success: function(data)
				{
					dialog.close();
					$('#tbody2').empty();
					view_items(getUrlParameter('id'));
				},
				error: function (jqXHR, textStatus, errorThrown)
				{
					alert('Error in adding or updating data!');
				}
			});
		}
		}, {
			label: '  No',
			icon: 'glyphicon glyphicon-remove',
			cssClass: 'btn-danger',
			action: function(dialog) {
			dialog.close(); 
		}
		}]
	});
}

function closex()
{                
	var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
	window.location.replace("<?php echo site_url('Pr_head/pr_list?status='); ?>");
}

function update_po(id,item) {
	$("#mrsdetailid").val(id);
	$("#modal_form_po").modal("show");
	$("#desc").empty('');
	$("#desc").append('<p style="padding: 7px 0px 0px 0px;"><b>'+item+'</b></p>');
}

function update_pono()
{
	$.ajax({
		url : "<?php echo site_url('Mrsdetails/ajax_item_pono')?>/" + $("#mrsdetailid").val(),
		type: "POST",
		data: $('#form_po').serialize(), 
		dataType: "JSON",
		success: function(data)
		{  
			$("#modal_form_po").modal("hide");                    
		},
		error: function (jqXHR, textStatus, errorThrown)
		{
			alert('Error: "ajax_view_destinations"');
		}
	});

	$.ajax({
		url : "<?php echo site_url('Pr_head/ajax_item_pono')?>/" + $("#mrsdetailid").val(),
		type: "POST",
		data: $('#form_po').serialize(), 
		dataType: "JSON",
		success: function(data)
		{  
			$("#modal_form_po").modal("hide");                    
		},
		error: function (jqXHR, textStatus, errorThrown)
		{
			alert('Error: "ajax_view_destinations"');
		}
	});
}

function done_po(){
	var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
		$.ajax({
			url : "<?php echo site_url('Pr_head/ajax_done_po')?>/" + getUrlParameter('id'),
			data:{
				pono: $("#pono").val(),
			},
		type: "POST",
		dataType: "JSON",
		success: function(data){  
			alert("UPDATED!");                 
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error: "ajax_view_destinations"');
		}
	});
}

function finance_approved() {
	$("#modal_form_finance").modal("show");
	$("#finance_remarks").val('');
}

function finance_approved_btn() {
	var getUrlParameter = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	};
	$.ajax({
		url : "<?php echo site_url('Pr_head/ajax_finance_approved')?>/" + getUrlParameter('id'),
		type: "POST",
		data: $('#form_finance').serialize(), 
		dataType: "JSON",
		success: function(data){
			window.location.replace("<?php echo site_url('Pr_head/pr_list?status='); ?>"+getUrlParameter('status'));                
		},
		error: function (jqXHR, textStatus, errorThrown){
			alert('Error: "ajax_view_destinations"');
		}
	});
}

function save_status(type, type2){
	var getUrlParameter = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	};
	
	/*** var t = [];
	var tbl = $('#table3').bootstrapTable('getSelections');     

	$.each( tbl, function( key, value ) {
		console.log(value);
		t.push(value.fname);
	}); 
	var data = $('#form_items').serializeArray();
	data.push({ name: 'fields', value:t }); ***/
	
	var _htmlx = "<p>Are you sure you want "+type+" this items from purchase order?</p>";
		_htmlx += "<textarea id='txtRemarks' class='' rows='5' placeholder='Enter Remarks'></textarea>";
		swal({
			title: "Purchase Order - "+type+" item(s)",
			text: _htmlx,
			html: true,
			showCancelButton: true,
			confirmButtonClass: "btn-danger",
			confirmButtonText: "Yes",
			cancelButtonText: "Cancel",
			closeOnConfirm: true,
		}, function(){
			var _remarks = document.getElementById("txtRemarks").value;
			/*** fields: t, ***/
			$.ajax({
				url: "<?php echo site_url("pr_head_link_update"); ?>" ,
				type: "POST",
				dataType: "JSON",
				data:{
					id: getUrlParameter('id'),
					type: type,
					remarks: _remarks
				},
				beforeSend: function(){
					$("#modal_form_loading").modal('show');
				},
				success: function(json) {
					if(json.response){
						toastr.success("PO "+type+" item(s)", "PR No. "+prno+" has been "+type2);						
						setTimeout(function(){
							window.location.href = json.redirect;
						}, 3000);
					}else{
						toastr.error("PO "+type+" item(s)", "Failed to "+type+" PR No. "+prno);
					}
					$("#modal_form_loading").modal('hide');
					if(json.email_sent){ toastr.success("PO "+type2+" item(s)", "Email has been sent."); }
				},
				error: function(jqXHR, textStatus, errorThrown){
					toastr.error("PO "+type2+" item(s)", "Failed to "+type+" PR No. "+prno);
				}
			});         
		});
			
}

function remove_item(id) {
	var getUrlParameter = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if(sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	};
	$.ajax({
		url :  "<?php echo site_url('Pr_head/remove_item')?>/"+id,
		type: "POST",
		dataType: "JSON",
		success: function(data){
			location = location;
		},
		error: function (jqXHR, textStatus, errorThrown){
			alert('Error adding / update data');
		}
	});
}

function edit_remarks(id) {
	$.ajax({
		url :  "<?php echo site_url('Pr_head/edit_remarks')?>/",
		type: "POST",
		data:{
			id: id,
			field: $("#ip_id_"+id).val(),
		},
		dataType: "JSON",
		success: function(data)
		{
			toastr.success('Remarks has been Saved!','Message:');
		},

		error: function (jqXHR, textStatus, errorThrown)
		{
			alert('Error adding / update data');
		}
});



}

function readd_item(id) {
	var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
	$.ajax({
		url :  "<?php echo site_url('Pr_head/readd_item')?>/"+id,
		type: "POST",
		dataType: "JSON",
		success: function(data)
		{
		//view_items(getUrlParameter('id'));
		location = location;
	},

		error: function (jqXHR, textStatus, errorThrown)
	{
	alert('Error adding / update data');
}
});

}

/*** function resend_pr(){
var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
if (confirm('Are you sure you want to resend this pr?')) {
$("#modal_form_loading").modal('show');
$.ajax({
url: "<?php echo site_url('Add_supplier/resend_email')?>"+"/"+getUrlParameter('id') ,
type: "POST",
dataType: "JSON",
success: function(data) {
$("#modal_form_loading").modal('hide');
},
error: function(jqXHR, textStatus, errorThrown) {
alert('Error get data from ajax');
}
});
}
} ***/

function resend_pr(){
	var getUrlParameter = function getUrlParameter(sParam){
		var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;
		for (i = 0; i < sURLVariables.length; i++){
			sParameterName = sURLVariables[i].split('=');
			if (sParameterName[0] === sParam){
				return sParameterName[1] === undefined ? true : sParameterName[1];
			}
		}
	}
	
	var parameterId = getUrlParameter('id');
	$("#modal-resend_pr").find(".btnResendPr").attr("data-id", parameterId)
	$("#modal-resend_pr").modal("show");
}

$(document).on("click", ".btnResendPr", function(){
	var _dataId = $(this).data("id");
	$.ajax({
	url: "<?php echo site_url('Add_supplier/resend_email')?>"+"/"+_dataId ,
	type: "POST",
	dataType: "JSON",
	beforeSend: function(){
		$("#modal-resend_pr").modal("hide");
		$("#modal_form_loading").modal('show');
	},
	success: function(json) {
		if(json.response){
			toastr.success("Resend purchase request email successful", "View Purchase Request");
		}else{
			toastr.error("Failed to re-send purchase request email", "View Purchase Request");
		}
		$("#modal_form_loading").modal('hide');
	},
	error: function(jqXHR, textStatus, errorThrown) {
		if(errorThrown){
			toastr.error(errorThrown, "View Purchase Request");
		}
	}
	});
});

function cancelpr () {
	var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
	$.ajax({
		url: "<?php echo site_url('Mrsdetails/cancelpr')?>/"+getUrlParameter('id') ,
		type: "POST",
		dataType: "JSON",
		success: function(data) {
		// location = "<?php echo site_url('Pr_head/pr_list')?>"; 
		location = location;
	},
		error: function(jqXHR, textStatus, errorThrown) {
		alert('Error get data from ajax');
	}
});
}

var vmChangeSupplier = new Vue({
	el: "#form-supplier_content",
	data: { row: {} },
});

var vmLogSupplier = new Vue({
	el: "#form-supplier_log_content",
	data: { rows: {}, count: 0 }
});

var changeSupplierModal = function(){
	$.ajax({
		url: "<?php echo site_url('pr_head/get_current_pr_supplier'); ?>"+"/"+getTempUrlParameter("id"),
		dataType: "json",
		success: function(json){
			if(json.response){
				vmChangeSupplier.row = Object.assign({}, json.row);
				dtUpdateSupplierItems.ajax.reload();
				$("#modal-change_supplier").modal("show");
			}
		}
	});
}

var supplierLogModal = function(){
	$.ajax({
		url: "<?php echo site_url('pr_head/get_current_pr_supplier_logs'); ?>"+"/"+getTempUrlParameter("id"),
		dataType: "json",
		success: function(json){
			vmLogSupplier.rows = Object.assign({});
			vmLogSupplier.count = 0;
			if(json.response){
				vmLogSupplier.rows = Object.assign({}, json.data);
				vmLogSupplier.count = json.count;
			}
			$("#modal-log_supplier").modal("show");
		}
	});
}

var getTempUrlParameter = function getTempUrlParameter(sParam){
	var sPageURL = decodeURIComponent(window.location.search.substring(1)), sURLVariables = sPageURL.split('&'), sParameterName, i;
	for (i = 0; i < sURLVariables.length; i++){
		sParameterName = sURLVariables[i].split('=');
		if (sParameterName[0] === sParam){
			return sParameterName[1] === undefined ? true : sParameterName[1];
		}
	}
}

$.validate({
	form: "#frmUpdatePrSupplier",
	lang: "en",
	onSuccess: function(form){
		var currentForm = form[0];
		var formUrl = currentForm.action;
		var formData = $(currentForm).serialize();

		$.ajax({
			url: formUrl,
			type: "post",
			dataType: "json",
			data: formData,
			success: function(json){
				if(json.response){
					prTableRefresh();
					pr_details();
					$("#modal-change_supplier").modal("hide");
					setTimeout(function(){
						toastr.success("Updating supplier", "Supplier", { timeOut: 5000 });
					}, 1500);
				}
			}
		});
		return false;
	}
});

function donePO(id){
	$("#modal_form_qne").modal();
	$("#qne_id").val(id);

	$.ajax({
        url: "<?php echo site_url('Pr_head/ajax_edit')?>/" + id,
        type: "POST",
        data: $('#form_qne').serialize(),
        dataType: "JSON",
        success: function(data) {                
          	$("#qne_remarks").val(data.data.qne_remarks);
			if(data.data.qne_status == "Pending"){
				$("#qne_stat").val("");
			}else{
				$("#qne_stat").val(data.data.qne_status);						
			}  
          },
        error: function(jqXHR, textStatus, errorThrown) {
            alert('Error get data from ajax');
        }
    });
}

function update_qne(){
	$.ajax({
		url: "<?php echo site_url('Pr_head/update_qne')?>/" + $("#qne_id").val(),
		type: "POST",
		data: $('#form_qne').serialize(),
		dataType: "JSON",
		success: function(data) {                
			$("#modal_form_qne").modal("hide");
			location.reload();
		},
		error: function(jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

function undoPO(id){
	var _htmlx = "<p>Are you sure you want to undo PO this purchase order?</p>";
	_htmlx += "<textarea id='txtRemarks' class='' rows='5' placeholder='Enter Remarks'></textarea>";
	swal({
		title: "Purchase Order - Undo PO",
		text: _htmlx,
		html: true,
		showCancelButton: true,
		confirmButtonClass: "btn-danger",
		confirmButtonText: "Yes",
		cancelButtonText: "Cancel",
		closeOnConfirm: true,
	}, function(){
		var _remarks = document.getElementById("txtRemarks").value;
		/*** fields: t, ***/
		$.ajax({
			url: "<?php echo site_url("pr_head_link_update/undo_po"); ?>" ,
			type: "POST",
			dataType: "JSON",
			data:{
				id: id,
				remarks: _remarks
			},
			beforeSend: function(){
				$("#modal_form_loading").modal('show');
			},
			success: function(json) {
				if(json.state){
					toastr.success("Undo PO", "Sucessfully Undo PO.");
					setTimeout(function(){
						location.reload();
					}, 3000);
				}else{
					toastr.error("Undo PO", "Failed to undo PO");
				}
			},
			error: function(jqXHR, textStatus, errorThrown){
				toastr.error("Undo PO", "Failed to undo PO");
			}
		});         
	});
}

function rowAttributes(row, index){
	if(row.state == false){
		return {
			'class' : 'row-disabled'
		}
	}
}

function activityLogs(){
	var currentId = <?=isset($_GET['id']) && $_GET['id'] ? $_GET['id'] : 0 ?>;
    if(typeof currentId !== "undefined" && currentId){
      $.ajax({
        url: "<?php echo site_url("pr_head/get_activity_log"); ?>"+"/"+currentId+"/"+true,
        dataType: "json",
        success: function(json){
          if(json.response){
              vmRightPane.log_count = json.count;
              vmRightPane.logs = Object.assign({}, json.rows);
              setTimeout(function(){
                  App.initSlimScroll();
                  App.initComponents();
              }, 1500);
          }else{
              vmRightPane.log_count = 0;
              vmRightPane.logs = {};
          }
        }
      });
    }
}

var vmRightPane = new Vue({
	el: "#col-right_pane",
	data: { right_pane: 0, log_count: 0, logs: {} },
});
</script>
<div class="modal fade" id="modal-resend_pr" role="dialog">
	<div class="modal-dialog"> 
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h3 class="modal-title">Re-send Purchase Request</h3>
			</div>
			<div class="modal-body">
				<p class="text-center">Are you sure you want to resend this purchase request?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary btnResendPr">Yes</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">No</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" id="modal_form_loading" role="dialog">
	<div class="modal-dialog" style="margin-top:15%;"> 
		<div class="modal-content">
			<div class="modal-header">
				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
				<h3 class="modal-title">Please wait. Do not refresh or close this page.<br>Loading data is in progress...</h3>
			</div>
			<div class="modal-body form">
				<div class="progress active">
					<div class="progress-bar progress-bar-primary progress-bar-striped" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
						<!-- <span class="sr-only">20% Complete</span> -->
					</div>
				</div>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade in" id="modal-remarks">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">Remarks</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label>Stock Code</label>
							<p class="form-control custom-modal-p" id="modal-code"></p>
						</div>
						<div class="form-group">
							<label>Item Name</label>
							<p class="form-control custom-modal-p" id="modal-item"></p>
						</div>
						<div class="form-group">
							<input type="hidden" id="modal-id" value="0" />
							<textarea id="modal-remarks" class="form-control" rows="8" placeholder="Enter Remarks"></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary btnSaveRemarks">Save</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_form_qne" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h3 class="modal-title">Update QNE</h3>
        </div>
        <div class="modal-body form">
          <form action="#" id="form_qne" class="form-horizontal">
          <input type="hidden" name="qne_id" id="qne_id">
            <div class="form-body">
              <div class="form-group">
                <label class="control-label col-md-3">PO No:</label>
                <div class="col-md-9">
                  <input type="text" class="form-control" name="qne_stat" id="qne_stat" autocomplete="off" placeholder="Enter P.O. #" />
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3">PO Remarks:</label>
                <div class="col-md-9">
                  <textarea name="qne_remarks" id="qne_remarks" placeholder="Enter P.O. Remarks"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button id="btnApproveTO" type="button" onclick="update_qne()" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<style>
.custom-content { padding: 5px; }
.custom-content p:first-child { font-weight: bold; }
.custom-content p { margin: 0; font-size: 12px; line-height: 16px; }
input.form-control.custom-input_field {
    width: auto;
	position: relative;
    display: inline-block;
}
.dt-col_qty, .dt-col_price{ width: 150px; }
.dt-col_currency{ width: 90px; }
</style>