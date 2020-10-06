<div class="page-content-wrapper">
	<div class="page-content">
		<div class="page-bar"></div>
		<div class="clearfix"></div>
		<section class="content-header">
		<?php $stateLabel = "Canvassing Items"; ?>
		<?php if($state == "canvassed"): $stateLabel = "Awarding Items"; endif; ?>
		<?php if($state == "awarded"): $stateLabel = "Awarded Items"; endif; ?>
		<?php if($state == "cancelled"): $stateLabel = "Cancelled Items"; endif; ?>
		  <h3>Canvass - <?php echo $stateLabel; ?></h3>
		  <ol class="breadcrumb">
			<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li><a href="javascript:void(0);">Canvass</a></li>
			<li class="active"><?php echo $stateLabel; ?></li>
		  </ol>
		  <div class="content-notification"></div>
		</section>
		<section class="content">
			<div class="row">
				<div class="col-md-12">
				<div class="box-header">
				  <strong class="legends">Legends</strong>&nbsp;<i class='fa fa-trophy'></i> - <small>Awarded</small>&nbsp;|&nbsp;<i class='fa fa-comments-o'></i> - <small>Comments</small>&nbsp;|&nbsp;<i class='fa fa-comments-o text-danger'></i> - <small>PR Remarks</small>
				</div>
				<div class="portlet light bordered">
					<div class="portlet-body">
						<table id="tbl_canvassed" class="display cell-border table-stripped compact" width="100%"></table>
					</div>
				</div>
				</div>
			</div>
		</section>
	</div>
	<div class="modal fade in" id="modal-canvass">
	  <div class="modal-dialog modal-m">
		<div class="modal-content"></div>
	  </div>
	</div>
</div>
<script>
var _state = "pending";
_state = "<?php echo (isset($state) && $state)? $state: "pending"; ?>";

var _dtCanvassed;
var _tableCanvassed = $("#tbl_canvassed");
var _executeCanvassTable = function(){
	_dtCanvassed = $("#tbl_canvassed").DataTable({
		/*** dom: "<'#tbl_canvassed_toolbar.dataTables_toolbar'>lfrti", ***/
		dom: "<'#tbl_canvassed_toolbar.dataTables_toolbar'>lrti",
		processing: true,
        serverSide: true,
		ajax: {
			url: "<?php echo base_url("mrs/ajax_canvass_list"); ?>",
			type: "post",
			dataType: "json",
			data: { status: _state },
		},
		language: {
			search: "",
			searchPlaceholder: "Search Material",
		},
		ordering: false,
		deferRender: true,
        scrollY: "60vh",
        scrollCollapse: true,
        paging: false,
		columns: [
			{ data: null, title: "Description", width: "15%" },
			{ data: "requested_qty", title: "Qty", width: "5%", className: "custom-header text-center" },
			{ data: "uom", title: "UOM", width: "5%", className: "custom-header text-center" },
			{ data: null, title: "Purpose", width: "10%" },
			{ data: null, title: "Price A", width: "12%", className: "custom-clickable" },
			{ data: null, title: "Price B", width: "12%", className: "custom-clickable" },
			{ data: null, title: "Price C", width: "12%", className: "custom-clickable" },
			{ data: null, title: "Price D", width: "12%", className: "custom-clickable" },
			{ data: null, title: "Price E", width: "12%", className: "custom-clickable" },
			{ data: null, title: "Action", width: "5%", className: "custom-header text-center" },
		],
		columnDefs: [
			{ targets: 0,
				data: null,
				render: function( data, type, row, meta ){
					var _invCode = (row.inventorycode)? row.inventorycode: "No Inventory Code";
					var _html = "<div class='custom-content request-description'>";
					_html += "<p>"+row.project+"</p>";
					/*** _html += "<p>"+row.inventorycode+"</p>"; ***/
					_html += "<p>"+_invCode+"</p>";
					_html += "<p>"+row.description+"</p>";
					_html += "<p>RS NO: "+row.mrscontrolno+"</p>";
					_html += "</div>";
					return _html;
				},
			},{ targets: 3,
				data: null,
				render: function( data, type, row, meta ){
					var _html = "<div class='custom-content request-purpose'>";
					_html += "<p>"+row.purpose+"</p>";
					if(typeof row.purpose_reason !== "undefined" && row.purpose_reason !== ""){
						_html += "<p><small>"+row.purpose_reason+"</small></p>";						
					}
					_html += "</div>";
					return _html;
				},
			},
			{ targets: 4,
				data: null,
				render: function( data, type, row, meta ){
					var sAwarded = (row.s1isawarded == 1)? true: false;
					var sComment = (row.s1comment)? true: false;
					var sName = (row.s1name)? row.s1name: "";
					
					var scBrand = (row.sc1brand)? JSON.parse(row.sc1brand): [];
					var scAmount = (row.sc1amount)? JSON.parse(row.sc1amount): [];
					var sAwarded = (row.s1isawarded == 1)? true: false;
					
					var sAmount = (row.s1amount)? row.s1amount: "0.00";
					var _html = "<div class='custom-content canvass-detail'>";
					_html += "<p>"+sName+"</p>";
					/*** _html += "<p>"+sAmount+"</p>"; ***/
					if(sAwarded && typeof _state !== "undefined" && _state == "awarded"){
						var sBrand = row.s1brand;
						if(typeof sBrand !== "undefined" && sBrand){
							_html += "<p class='brand-list'><small>"+sBrand+" - <strong>"+sAmount+"</strong></small></p>";							
						}else{
							_html += "<p class='brand-list'><small><strong>"+sAmount+"</strong></small></p>";
						}
					}else{
						if(scBrand && scAmount){
							$.each(scBrand, function(i, value){
								if(value){
									_html += "<p class='brand-list'><small>"+value+" - <strong>"+scAmount[i]+"</strong></small></p>";									
								}else{
									_html += "<p class='brand-list'><small><strong>"+scAmount[i]+"</strong></small></p>";									
								}
							});						
						}						
					}
					
					_html += (sComment)? "<span class='custom-comments pull-right'><i class='fa fa-comments-o'></i></span>":"";
					_html += (sAwarded)? "<span class='custom-awarded pull-right'><i class='fa fa-trophy'></i></span>":"";
					
					var sRemarks = (row.s1remarks)? true: false;
					_html += (sRemarks)? "<span class='custom-remarks pull-right text-danger'><i class='fa fa-comments-o'></i></span>":"";
					
					_html += "</div>";
					return _html;
				},
				createdCell: function (td, cellData, rowData, row, col) {
					var _self = $(td);
					var _isAwarded = cellData.s1isawarded;
					
					var _bodyId = cellData.body_id;
					var _itemId = cellData.itemid;
					var _dataId = cellData.id;
					
					_self.data("id", _dataId);
					_self.data("body_id", _bodyId);
					_self.data("item_id", _itemId);
					_self.data("supp_index", 1);
					
					var _sName = cellData.s1name;
					var _sAmount = cellData.s1amount;
					if((!_sName && _sAmount == "0.00") && (typeof _state !== "undefined" && (_state == "canvassed" || _state == "awarded"))){
						if(_self.hasClass("custom-clickable")){ _self.removeClass("custom-clickable"); }
					}
					
					if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_self.addClass("custom-awarded"); }
				},
			},{ targets: 5,
				data: null,
				render: function( data, type, row, meta ){
					var sAwarded = (row.s2isawarded == 1)? true: false;
					var sComment = (row.s2comment)? true: false;
					var sName = (row.s2name)? row.s2name: "";
					
					var scBrand = (row.sc2brand)? JSON.parse(row.sc2brand): [];
					var scAmount = (row.sc2amount)? JSON.parse(row.sc2amount): [];
					var sAwarded = (row.s2isawarded == 1)? true: false;
					
					var sAmount = (row.s2amount)? row.s2amount: "0.00";
					var _html = "<div class='custom-content canvass-detail'>";
					_html += "<p>"+sName+"</p>";
					/*** _html += "<p>"+sAmount+"</p>"; ***/
					if(sAwarded && typeof _state !== "undefined" && _state == "awarded"){
						var sBrand = row.s2brand;
						if(typeof sBrand !== "undefined" && sBrand){
							_html += "<p class='brand-list'><small>"+sBrand+" - <strong>"+sAmount+"</strong></small></p>";							
						}else{
							_html += "<p class='brand-list'><small><strong>"+sAmount+"</strong></small></p>";
						}
					}else{
						if(scBrand && scAmount){
							$.each(scBrand, function(i, value){
								if(value){
									_html += "<p class='brand-list'><small>"+value+" - <strong>"+scAmount[i]+"</strong></small></p>";									
								}else{
									_html += "<p class='brand-list'><small><strong>"+scAmount[i]+"</strong></small></p>";									
								}
							});						
						}						
					}
					
					_html += (sComment)? "<span class='custom-comments pull-right'><i class='fa fa-comments-o'></i></span>":"";
					_html += (sAwarded)? "<span class='custom-awarded pull-right'><i class='fa fa-trophy'></i></span>":"";
					
					var sRemarks = (row.s2remarks)? true: false;
					_html += (sRemarks)? "<span class='custom-remarks pull-right text-danger'><i class='fa fa-comments-o'></i></span>":"";
					_html += "</div>";
					return _html;
				},
				createdCell: function (td, cellData, rowData, row, col) {
					var _self = $(td);
					var _isAwarded = cellData.s2isawarded;
					
					var _bodyId = cellData.body_id;
					var _itemId = cellData.itemid;
					var _dataId = cellData.id;
					
					_self.data("id", _dataId);
					_self.data("body_id", _bodyId);
					_self.data("item_id", _itemId);
					_self.data("supp_index", 2);
					
					var _sName = cellData.s2name;
					var _sAmount = cellData.s2amount;
					if((!_sName && _sAmount == "0.00") && (typeof _state !== "undefined" && (_state == "canvassed" || _state == "awarded"))){
						if(_self.hasClass("custom-clickable")){ _self.removeClass("custom-clickable"); }
					}
					
					if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_self.addClass("custom-awarded"); }
				},
			},{ targets: 6,
				data: null,
				render: function( data, type, row, meta ){
					var sAwarded = (row.s3isawarded == 1)? true: false;
					var sComment = (row.s3comment)? true: false;
					var sName = (row.s3name)? row.s3name: "";
					
					var scBrand = (row.sc3brand)? JSON.parse(row.sc3brand): [];
					var scAmount = (row.sc3amount)? JSON.parse(row.sc3amount): [];
					var sAwarded = (row.s3isawarded == 1)? true: false;
					
					var sAmount = (row.s3amount)? row.s3amount: "0.00";
					var _html = "<div class='custom-content canvass-detail'>";
					_html += "<p>"+sName+"</p>";
					/*** _html += "<p>"+sAmount+"</p>"; ***/
					if(sAwarded && typeof _state !== "undefined" && _state == "awarded"){
						var sBrand = row.s3brand;
						if(typeof sBrand !== "undefined" && sBrand){
							_html += "<p class='brand-list'><small>"+sBrand+" - <strong>"+sAmount+"</strong></small></p>";							
						}else{
							_html += "<p class='brand-list'><small><strong>"+sAmount+"</strong></small></p>";
						}
					}else{
						if(scBrand && scAmount){
							$.each(scBrand, function(i, value){
								if(value){
									_html += "<p class='brand-list'><small>"+value+" - <strong>"+scAmount[i]+"</strong></small></p>";									
								}else{
									_html += "<p class='brand-list'><small><strong>"+scAmount[i]+"</strong></small></p>";									
								}
							});						
						}						
					}
					
					_html += (sComment)? "<span class='custom-comments pull-right'><i class='fa fa-comments-o'></i></span>":"";
					_html += (sAwarded)? "<span class='custom-awarded pull-right'><i class='fa fa-trophy'></i></span>":"";
					
					var sRemarks = (row.s3remarks)? true: false;
					_html += (sRemarks)? "<span class='custom-remarks pull-right text-danger'><i class='fa fa-comments-o'></i></span>":"";
					_html += "</div>";
					return _html;
				},
				createdCell: function (td, cellData, rowData, row, col) {
					var _self = $(td);
					var _isAwarded = cellData.s3isawarded;
					
					var _bodyId = cellData.body_id;
					var _itemId = cellData.itemid;
					var _dataId = cellData.id;
					
					_self.data("id", _dataId);
					_self.data("body_id", _bodyId);
					_self.data("item_id", _itemId);
					_self.data("supp_index", 3);
					
					var _sName = cellData.s3name;
					var _sAmount = cellData.s3amount;
					if((!_sName && _sAmount == "0.00") && (typeof _state !== "undefined" && (_state == "canvassed" || _state == "awarded"))){
						if(_self.hasClass("custom-clickable")){ _self.removeClass("custom-clickable"); }
					}
					
					if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_self.addClass("custom-awarded"); }
				},
			},{ targets: 7,
				data: null,
				render: function( data, type, row, meta ){
					var sAwarded = (row.s4isawarded == 1)? true: false;
					var sComment = (row.s4comment)? true: false;
					var sName = (row.s4name)? row.s4name: "";
					
					var scBrand = (row.sc4brand)? JSON.parse(row.sc4brand): [];
					var scAmount = (row.sc4amount)? JSON.parse(row.sc4amount): [];
					var sAwarded = (row.s4isawarded == 1)? true: false;
					
					var sAmount = (row.s4amount)? row.s4amount: "0.00";
					var _html = "<div class='custom-content canvass-detail'>";
					_html += "<p>"+sName+"</p>";
					/*** _html += "<p>"+sAmount+"</p>"; ***/
					if(sAwarded && typeof _state !== "undefined" && _state == "awarded"){
						var sBrand = row.s4brand;
						if(typeof sBrand !== "undefined" && sBrand){
							_html += "<p class='brand-list'><small>"+sBrand+" - <strong>"+sAmount+"</strong></small></p>";							
						}else{
							_html += "<p class='brand-list'><small><strong>"+sAmount+"</strong></small></p>";
						}
					}else{
						if(scBrand && scAmount){
							$.each(scBrand, function(i, value){
								if(value){
									_html += "<p class='brand-list'><small>"+value+" - <strong>"+scAmount[i]+"</strong></small></p>";									
								}else{
									_html += "<p class='brand-list'><small><strong>"+scAmount[i]+"</strong></small></p>";									
								}
							});						
						}						
					}
					
					_html += (sComment)? "<span class='custom-comments pull-right'><i class='fa fa-comments-o'></i></span>":"";
					_html += (sAwarded)? "<span class='custom-awarded pull-right'><i class='fa fa-trophy'></i></span>":"";
					
					var sRemarks = (row.s4remarks)? true: false;
					_html += (sRemarks)? "<span class='custom-remarks pull-right text-danger'><i class='fa fa-trophy'></i></span>":"";
					_html += "</div>";
					return _html;
				},
				createdCell: function (td, cellData, rowData, row, col) {
					var _self = $(td);
					var _isAwarded = cellData.s4isawarded;
					
					var _bodyId = cellData.body_id;
					var _itemId = cellData.itemid;
					var _dataId = cellData.id;
					
					_self.data("id", _dataId);
					_self.data("body_id", _bodyId);
					_self.data("item_id", _itemId);
					_self.data("supp_index", 4);
					
					var _sName = cellData.s4name;
					var _sAmount = cellData.s4amount;
					if((!_sName && _sAmount == "0.00") && (typeof _state !== "undefined" && (_state == "canvassed" || _state == "awarded"))){
						if(_self.hasClass("custom-clickable")){ _self.removeClass("custom-clickable"); }
					}
					
					if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_self.addClass("custom-awarded"); }
				},
			},{ targets: 8,
				data: null,
				render: function( data, type, row, meta ){
					var sAwarded = (row.s5isawarded == 1)? true: false;
					var sComment = (row.s5comment)? true: false;
					var sName = (row.s5name)? row.s5name: "";
					
					var scBrand = (row.sc5brand)? JSON.parse(row.sc5brand): [];
					var scAmount = (row.sc5amount)? JSON.parse(row.sc5amount): [];
					var sAwarded = (row.s5isawarded == 1)? true: false;
					
					var sAmount = (row.s5amount)? row.s5amount: "0.00";
					var _html = "<div class='custom-content canvass-detail'>";
					_html += "<p>"+sName+"</p>";
					/*** _html += "<p>"+sAmount+"</p>"; ***/
					if(sAwarded && typeof _state !== "undefined" && _state == "awarded"){
						var sBrand = row.s5brand;
						if(typeof sBrand !== "undefined" && sBrand){
							_html += "<p class='brand-list'><small>"+sBrand+" - <strong>"+sAmount+"</strong></small></p>";							
						}else{
							_html += "<p class='brand-list'><small><strong>"+sAmount+"</strong></small></p>";
						}
					}else{
						if(scBrand && scAmount){
							$.each(scBrand, function(i, value){
								if(value){
									_html += "<p class='brand-list'><small>"+value+" - <strong>"+scAmount[i]+"</strong></small></p>";									
								}else{
									_html += "<p class='brand-list'><small><strong>"+scAmount[i]+"</strong></small></p>";									
								}
							});						
						}						
					}
					
					_html += (sAwarded)? "<span class='custom-awarded pull-right'><i class='fa fa-trophy'></i></span>":"";
					_html += (sComment)? "<span class='custom-comments pull-right'><i class='fa fa-comments-o'></i></span>":"";
					
					var sRemarks = (row.s5remarks)? true: false;
					_html += (sRemarks)? "<span class='custom-remarks pull-right text-danger'><i class='fa fa-comments-o'></i></span>":"";
					_html += "</div>";
					return _html;
				},
				createdCell: function (td, cellData, rowData, row, col) {
					var _self = $(td);
					var _isAwarded = cellData.s5isawarded;
					
					var _bodyId = cellData.body_id;
					var _itemId = cellData.itemid;
					var _dataId = cellData.id;
					
					_self.data("id", _dataId);
					_self.data("body_id", _bodyId);
					_self.data("item_id", _itemId);
					_self.data("supp_index", 5);
					
					var _sName = cellData.s5name;
					var _sAmount = cellData.s5amount;
					if((!_sName && _sAmount == "0.00") && (typeof _state !== "undefined" && (_state == "canvassed" || _state == "awarded"))){
						if(_self.hasClass("custom-clickable")){ _self.removeClass("custom-clickable"); }
					}
					
					if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_self.addClass("custom-awarded"); }
				},
			},{ targets: -1,
				data: null,
				render: function( data, type, row, meta ){
					var _html = "";
					switch(_state){
						case "pending":
							if(row.body_id){
								var _showAction = false;
								if((row.s1name && row.s1amount) || (row.s2name && row.s2amount) || (row.s3name && row.s3amount) || (row.s4name && row.s4amount) || (row.s5name && row.s5amount)){ _showAction = true; }
								if(_showAction == true){ _html = "<button type='button' data-id='"+row.body_id+"' class='btn btn-warning btnApproveCanvass'><i class='fa fa-check'></i></button>"; }
							}
							break;
						case "canvassed":
							if(row.body_id){ _html = "<button type='button' data-id='"+row.body_id+"' class='btn btn-error btnBackToPending'><i class='fa fa-undo'></i></button>"; }
							break;
						case "awarded":
							if(row.body_id){ _html = "<button type='button' data-id='"+row.body_id+"' class='btn btn-danger btnBackToCanvassed'><i class='fa fa-undo'></i></button>"; }
							break;
						default: 
							_html = "";
							break;
					}
					
					return _html;
				},
			},
		],
		initComplete: function(settings, json){
			var _dtTable = $(this);
			if(typeof _state !== "undefined" && _state == "awarded"){
				var _html = "<div class='btn-group'><button type='button' class='btn btn-info btnAddPr'><i class='fa fa-plus'></i> NEW PR</button></div>";
				$(".dataTables_toolbar").empty().append(_html);
				/*** _dtCanvassed.columns( [ -1 ] ).visible( false, false ); _dtCanvassed.columns.adjust().draw( false ); ***/				
			}
			if(typeof doneTypingSearchDt == "function"){ doneTypingSearchDt(_dtTable, _dtCanvassed); }
		}
	});
}

var getRowModal = function(id, bodyId, itemId, index, pageView="pending"){
	$.ajax({
		url: "<?php echo site_url("mrs/get_canvassed_modal"); ?>",
		type: "post",
		dataType: "json",
		data: { id: id, body_id: bodyId, item_id: itemId, supplier_index: index, is_page: pageView},
		success: function(json){
			$("#modal-canvass").find(".modal-content").empty().append(json.html);
			$("#modal-canvass").modal("show");
		}
	});
}

var _saveSupplierCanvass = function(){
	var _form = $("form#frmCanvass");
	$.ajax({
		url: "<?php echo site_url("mrs/save_canvassed_modal"); ?>",
		type: "post",
		dataType: "json",
		data: _form.serialize(),
		success: function(json){
			if(json.response){
				_dtCanvassed.ajax.reload();
				$("#modal-canvass").modal("hide");
			}
		}
	});
}

var _backToPrSupplierCanvass = function(){
	var _form = $("form#frmCanvass");
	$.ajax({
		url: "<?php echo site_url("mrs/back_topr_canvass"); ?>",
		type: "post",
		dataType: "json",
		data: _form.serialize(),
		success: function(json){
			if(json.response){
				_dtCanvassed.ajax.reload();
				$("#modal-canvass").modal("hide");
			}
		}
	});
}
var _awardSupplierCanvass = function(){
	var _form = $("form#frmCanvass");
	var _supplierIndex = _form.find("input#supplier_index").val();
	var _mrsId = _form.find("input#mrsdetails_id").val();
	var _cremarks = "";
	var _remarks = _form.find("textarea#remarks");
	if(typeof _remarks !== "undefined" && _remarks.length > 0){
		_cremarks = _remarks.val();
	}else{
		var _premarks = _form.find("p#premarks");
		if(typeof _premarks !== "undefined" && _premarks.length > 0){
			_cremarks = _premarks.text();
		}
	}
	
	var sIndex = (_supplierIndex)? _supplierIndex: 0;
	var sId = (_mrsId)? _mrsId: 0;
	
	var selected = _form.find("input.ci_selected:checked");
	var _index = selected.closest("tr").index();
	var _price = _form.find("input.ci_price").get(_index);
	var _brand = _form.find("input.ci_brand").get(_index);
	
	var _nprice = $(_price).val();
	var _nbrand = $(_brand).val();
	
	$.ajax({
		url: "<?php echo site_url("add_supplier/awardsupplier"); ?>",
		type: "post",
		dataType: "json",
		data: { 
			id: sId, supplierno: "s"+sIndex, 
			amount: _nprice, brand: _nbrand, 
			selected_index: _index, remarks: _cremarks
		},
		success: function(json){
			if(json.status){
				_dtCanvassed.ajax.reload();
				$("#modal-canvass").modal("hide");
			}
		}
	});
}

jQuery(document).ready(function(){
	_executeCanvassTable();
});
jQuery(document).on("click", ".btnAddBrand", function(){
	var _self = $(this);
	var parentForm = _self.closest("form");
	if(typeof parentForm !== "undefined" && parentForm.length > 0){
		var tableBrands = parentForm.find("table#tblBrands");
		if(typeof tableBrands !== "undefined" && tableBrands.length > 0){
			var tBody = tableBrands.find("tbody");
			var firstRow = tBody.children("tr:first-child");
			var _clonedRow = firstRow.clone();
			
			_clonedRow.find("input").val("");
			_clonedRow.prependTo(tBody);
		}
	}
});
jQuery(document).on("click", ".btnRemoveRow", function(){
	var _self = $(this);
	var cRow = _self.closest("tr");
	if(typeof cRow !== "undefined" && cRow.length > 0){
		var row_index = cRow.index();
		var tbody = cRow.closest("tbody");
		if(typeof tbody !== "undefined" && tbody.length > 0){
			var row = tbody.find("tr");
			var row_count = tbody.find("tr").length;
			console.log(row_index);
			console.log(row_count);
			if(row_count > 1){ cRow.remove(); }
			else{ cRow.find("input").val(""); }
		}
		
	}
});

jQuery(document).on("click", "#tbl_canvassed td.custom-clickable", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _dataBodyId = _self.data("body_id");
	var _dataItemId = _self.data("item_id");
	var _dataSuppIndex = _self.data("supp_index");
	var _isPage = (typeof _state !=="undefined")? _state: "pending";
	if(typeof getRowModal == "function"){ getRowModal(_dataId, _dataBodyId, _dataItemId, _dataSuppIndex, _isPage); }
})
jQuery(document).on("click","#modal-canvass .btnPR", function(){
	_backToPrSupplierCanvass();
});
jQuery(document).on("click","#modal-canvass .btnSave", function(){
	_saveSupplierCanvass();
});
jQuery(document).on("click", "#modal-canvass .btnAwardSupplier", function(){
	var checked = $("input.ci_selected:checked");
	if(typeof checked !== "undefined" && checked.length == 1){
		_awardSupplierCanvass();		
	}else{
		toastr.error("Please select the price on the price list!","Canvassed Item");
	}
});

jQuery(document).on("click","#tbl_canvassed .btnApproveCanvass", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _redirect = "<?php echo site_url("mrsdetails/update_to_canvassed"); ?>";
	
	swal({
		title: "Move to Canvassed Page",
		text: "Are you sure you want move this item to the canvassed page?",
		type: "warning",
		showCancelButton: true,
		confirmButtonClass: "btn-danger",
		confirmButtonText: "Yes",
		cancelButtonText: "Cancel",
		closeOnConfirm: false,
	}, function(){
		$.ajax({
			url: _redirect,
			type: "post",
			dataType: "json",
			data: { id: _dataId },
			success: function(json){
				if(json.status){
					_dtCanvassed.ajax.reload();
					swal.close();
				}
			}
		});
	});
});

jQuery(document).on("click","#tbl_canvassed .btnBackToCanvassed", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _redirect = "<?php echo site_url("mrsdetails/update_to_canvassed"); ?>";
	swal({
		title: "Awarded to Canvass Status",
		text: "Are you sure you want to put this item into the canvassed page?",
		type: "warning",
		showCancelButton: true,
		confirmButtonClass: "btn-danger",
		confirmButtonText: "Yes",
		cancelButtonText: "Cancel",
		closeOnConfirm: false,
	}, function(){
		$.ajax({
			url: _redirect,
			type: "post",
			dataType: "json",
			data: { id: _dataId },
			success: function(json){
				if(json.status){
					_dtCanvassed.ajax.reload();
					swal.close();
				}
			}
		});
	});
});

jQuery(document).on("click","#tbl_canvassed_toolbar .btnAddPr", function(){
	window.location.href = "<?php echo site_url("pr_head"); ?>";
});

jQuery(document).on("click","#tbl_canvassed .btnBackToPending", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _redirect = "<?php echo site_url("mrsdetails/remove_all_suppliers"); ?>"+"/"+_dataId;
	swal({
		title: "Back to Pending",
		text: "Are you sure you want to put this item into a pending status?",
		type: "warning",
		showCancelButton: true,
		confirmButtonClass: "btn-danger",
		confirmButtonText: "Yes",
		cancelButtonText: "Cancel",
		closeOnConfirm: false,
	}, function(){
		$.ajax({
			url: _redirect,
			dataType: "json",
			success: function(json){
				if(json.status){
					_dtCanvassed.ajax.reload();
					swal.close();
				}
			}
		});
	});
});
</script>
<style>
.custom-content { padding: 5px; }
.custom-content p:first-child { font-weight: bold; }
.custom-content p { margin: 0; font-size: 12px; line-height: 16px; }
.custom-content.canvass-detail { text-align: right; }
.custom-content.request-description p:nth-child(3) { margin-top: 5px; color: #606c7d; font-weight: bold; }
.custom-content.request-description p:nth-child(4) { margin-top: 5px; color: #606c7d; font-weight: bold; }
table td.custom-actions { text-align: center; }
table td.custom-clickable { cursor: pointer; }
td.custom-clickable:hover { background-color: #00000040; }
table td.custom-awarded { background-color: #ff00005c; border: 0.5px solid #ff0000 !important; }
table th.custom-header.text-center { padding: 5px !important; }
table tbody td span.custom-comments.pull-right { margin: 5px 0px; }
table tbody td span.custom-awarded.pull-right { margin: 5px 5px 5px 0px; }
table tbody td span.custom-remarks.pull-right { margin: 5px 5px 5px 0px; }
div.dataTables_processing { z-index: 1; }
.dataTables_toolbar { display: inline-block; }
p.brand-list { color: #000000; }
td.custom-clickable{ vertical-align: top !important; }
</style>