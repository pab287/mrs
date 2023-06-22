<?php $stateLabel = "For Canvassing"; ?>
<div class="page-content-wrapper">
	<div class="page-content">
		<div class="page-bar"></div>
		<div class="clearfix"></div>
		<section class="content-header">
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
					<div class="portlet light bordered">
						<div id="vue_datatable" class="portlet-body">
							<table id="tbl_canvassed" class="display cell-border table-stripped" width="100%"></table>
							<div class="row">
								<div class="col-8 col-md-8">
									<strong class="legends">Legends</strong>&nbsp;<i class='fa fa-trophy'></i> - <small>Awarded</small>&nbsp;|&nbsp;<i class='fa fa-comments-o'></i> - <small>Comments</small>&nbsp;|&nbsp;<i class='fa fa-comments-o text-danger'></i> - <small>PR Remarks</small>
								</div>
								<div class="col-4 col-md-4 text-right" style="font-weight: 700;">
									<small>
										<label>Record Total: </label>
										<span id="records_total" style="margin-left: 10px;">0</span>
									</small>
								</div>
							</div>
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
	<div class="modal fade in" id="modal-canvass-search">
	  <div class="modal-dialog modal-m">
		<div class="modal-content"></div>
	  </div>
	</div>
	<div class="modal fade in" id="modal-canvass-images">
	  <div class="modal-dialog modal-m">
	  	<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
				<h4 class="modal-title">Request Item Images</h4>
			</div>
			<div class="modal-body" id="canvassImages">
				<div class="row">
					<div class="col-md-2" v-for="(item, index) in images">
						<a :href="item.image" :data-lightbox="'image-'+index" :data-title="item.description">
							<img :src="item.thumbnail" width="60" height="50" />
						</a>
					</div>
				</div>
			</div>
			<!-- div class="modal-footer">
				<button type="button" class="btn dark btn-outline" data-dismiss="modal">Close</button>
				<button type="button" class="btn green">Save changes</button>
			</div -->
		</div>
	  </div>
	</div>
</div>
<script>
var _globalSearchForm;
var _xdata = {};
var _state = "pending";
var _tempCompany = "";
var _tempSection = "";
var _company = "";
var _section = "";
var _sort;

var _globalSearchParameter = {};

<?php if(isset($project) && $project): ?>
	_tempCompany = "<?php echo $project; ?>";
	_company = _tempCompany;
	_globalSearchParameter = Object.assign({}, _globalSearchParameter, { project: _tempCompany });
<?php endif; ?>
<?php if(isset($section) && $section): ?>
	_tempSection = "<?php echo $section; ?>";
	_section = _tempSection;
	_globalSearchParameter = Object.assign({}, _globalSearchParameter, { section: _tempSection });
<?php endif; ?>

var _dtCanvassed;
var _tableCanvassed = $("#tbl_canvassed");
var _modalCanvassAdvancedSearch = $("#modal-canvass-search");
var _tempVmImage = [];

var _executeCanvassTable = function(){
	_dtCanvassed = $("#tbl_canvassed").DataTable({
		dom: "<'#tbl_canvassed_toolbar.dataTables_toolbar'>t",
		ordering: false,
		deferRender: true,
        scrollY: "65vh",
        scrollCollapse: true,
        paging: false,
		ajax: {
			url: "<?php echo base_url("canvassing/get_canvassing_data"); ?>",
			type: "post",
			beforeSend: function(){
				ko.cleanNode(document.getElementById('vue_datatable'));
			},
			data: function(d){
				d.status = _state;
				d.adv_company = _company;
				d.adv_section = _section;
				d.adv_sort = _sort;
				d.filter = _globalSearchForm;
			},
		},
		columns: [
            { data: null, className: "details-control", defaultContent: "", width: "2%" },
			{ data: null, title: "Project", width: "15%", className: "vertical-top" },
			{ data: "mrscontrolno", className: "text-center", title: "RS #", width: "6%" },
			{ data: "description", title: "Description", width: "20%", },
			{ data: "s1name", title: "Price A", className: "custom-clickable" },
			{ data: "s2name", title: "Price B", className: "custom-clickable" },
			{ data: "s3name", title: "Price C", className: "custom-clickable" },
			{ data: "s4name", title: "Price D", className: "custom-clickable" },
			{ data: "s5name", title: "Price E", className: "custom-clickable" },
			{ data: null, className: "dtCanvassed_action text-center", defaultContent: "", width: "3%" },
		],
		columnDefs: [{
			targets: [ 1 ],
			render: function( data, type, row, meta ){
				var _tempProject = (row.project_description)? row.project_description: row.project;
				var _tempSection = (row.section_description)? row.section_description: row.section;
				var _html = "<div class='custom-content'>";
				_html += "<p>"+_tempProject+"</p>";
				_html += "<p style='margin-top: 10px; font-size: 16px; color: #364150;'><strong>"+_tempSection+"</strong></p>";
				_html += "</div>";
				return _html;
			}
		},{
			targets: [ 2 ],
			render: function( data, type, row, meta ){
				var _html = "<div class='custom-content'>";
				_html += "<p>"+data+"</p>";
				_html += "</div>";
				return _html;
			}
		},{
			targets: [ 3 ],
			orderable: true,
			render: function( data, type, row, meta ){
				var _tempStockCode = (row.inventorycode)? row.inventorycode: "No stock code";
				var _tempRequestedQty = (row.requested_qty)? row.requested_qty: "0";
				var remainderQty = _tempRequestedQty%1;
				if(remainderQty == 0){
					_tempRequestedQty = parseInt(_tempRequestedQty);
				}else{
					_tempRequestedQty = _tempRequestedQty.toLocaleString(undefined, {minimumFractionDigits: 2});
				}
				var tempCount = parseInt(row.image_count);
				var tempImage = (tempCount > 0)? "<a href='javascript:void(0);' @click='renderCanvassImages("+row.body_id+")'><span class='badge badge-danger pull-right' style='position: relative;top: -10px;left: -5px;'>"+tempCount+"</span><i class='fa-3x fa fa-image pull-right'></i></a>":"";
				var _tempUom = (row.uom)? row.uom: "No Unit";
				var _html = "<div id='tempImages_"+row.body_id+"' class='custom-content'>";
				_html += "<p>"+data+"</p>";
				_html += "<p style='margin-top: 10px;'><strong>Qty : "+_tempRequestedQty+" / "+_tempUom+"</strong>"+tempImage+"</p>";
				_html += "<p style='margin-top: 10px;'><strong>Stock Code : "+_tempStockCode+"</strong></p>";
				_html += "<p><strong>Category : "+row.category+"</strong></p>";
				_html += "<vm-temp_"+row.body_id+" :images='images' />";
				_html += "</div>";
				return _html;
			}
		},{
			targets: [ 4, 5, 6, 7, 8 ],
			render: function( data, type, row, meta ){
				var _column = 1;
				switch(meta.col){
					case 4: _column = 1; break;
					case 5: _column = 2; break;
					case 6: _column = 3; break;
					case 7: _column = 4; break;
					case 8: _column = 5; break;
				}
				
				var sAwarded = (row["s"+_column+"isawarded"] == 1)? true: false;
				var sComment = (row["s"+_column+"comment"])? true: false;
				var sRemarks = (row["s"+_column+"remarks"])? true: false;
					
				var sName = (data)? data: "";
				var _html = "<div class='custom-content canvass-detail'>";
				_html += "<p>"+sName+"</p>";
				if(sName){ _html += "<div data-bind='html: data().canvass"+row.itemid+_column+"'></div>"; }
				_html += (sAwarded)? "<span class='custom-awarded pull-right'><i class='fa fa-trophy'></i></span>":"";
				_html += (sComment)? "<span class='custom-comments pull-right'><i class='fa fa-comments-o'></i></span>":"";
				_html += (sRemarks)? "<span class='custom-remarks pull-right text-danger'><i class='fa fa-comments-o'></i></span>":"";
				_html += "</div>";
				return _html;
			},
			createdCell: function (td, cellData, rowData, row, col) {
				var _currentCell = $(td);
				
				var _bodyId = rowData.body_id;
				var _itemId = rowData.itemid;
				var _dataId = rowData.id;
				var _column = 1;
				
				switch(col){
					case 4: _column = 1; break;
					case 5: _column = 2; break;
					case 6: _column = 3; break;
					case 7: _column = 4; break;
					case 8: _column = 5; break;
				}
				
				
				var _doCellItem = ""+_dataId+","+_bodyId+","+_itemId+","+_column+"";

				if(rowData.isAdmin == 1){
					_currentCell.attr("onclick", "doCellModal("+_doCellItem+");");
					
					var _isAwarded = rowData["s"+_column+"isawarded"];
					if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_currentCell.addClass("custom-awarded"); }
				}
			}
		},{
			targets: -1,
			render: function( data, type, row, meta ){
				var _showAction = false;
				
				for(var xx=1; xx<=5; xx++){
					var _supplierColumn = row["s"+xx+"name"];
					
					if(typeof _supplierColumn !== "undefined" && _supplierColumn !== null && _supplierColumn !== ""){ _showAction = true; }
				}
				if(_showAction == true && row.isAdmin == 1){
					return "<button type='button' class='btn btn-warning btnApproveCanvass' title='Move to For Awarding' data-id='"+row.body_id+"'><i class='fa fa-check'></i></button>";
				}
			},
		}],
		language: {
			loadingRecords: "Loading Data, Please Wait <div class='dt_lds-ellipsis'><div></div><div></div><div></div><div></div></div>",
		},
		deferLoading: 57,
		drawCallback: function(settings){
			var _xhr = settings.jqXHR;
			if(_xhr && _xhr.status == 200){
				var _responseJSON = _xhr.responseJSON;
				var _totalRecords = _responseJSON.resultsTotal;
				$("#records_total").text(_totalRecords);

				$.each(_responseJSON.data, function(i, v){
					if(parseInt(v.image_count) > 0){
						Vue.component('vm-temp_'+v.body_id, {
							props: { images: {} },
							template: `<div class="row">
								<div class="col-md-2 text-center" v-for="(item, index) in images" style='padding: 0'>
									<a :href="item.image" :data-lightbox="'image-'+item.set_id" :data-title="item.description">
										<img :src="item.thumbnail" style="width: 50px; height: 50px; object-fit: cover;" />
									</a>
								</div>
							</div>`
						});
						_tempVmImage["vm_"+v.body_id] = new Vue({
							el: "#tempImages_"+v.body_id,
							data: { images: {}, toggle: false },
							methods: {
								renderCanvassImages: function(id){
									var _this = this;
									_this.toggle = _this.toggle == true? false: true;
									if(_this.toggle == true){
										_renderCanvassImages(id);
									}else{
										_this.images = Object.assign({});
									}
								}
							}
						});
					}
				});
				_clearBindings();
			}

			$(".details-control").attr({'title' : 'More Details'});
		},
		initComplete: function(){
			var _html = "";
			_html += "<button type='button' class='btn btn-primary btn-sm btnAdvancedSearch'><i class='fa fa-search'></i> ADVANCE SEARCH</button>";
			_html += " <button type='button' class='btn btn-danger btn-sm btnResetFilter'><i class='fa fa-refresh'></i>  RESET FILTER</button>";
			_html += " <button type='button' class='btn btn-success btn-sm btnSortFilter'><i class='fa fa-refresh'></i>  SORT </button>";
			$("#tbl_canvassed_toolbar").empty().append(_html);
			bindOneClickEvent();
		},
		createdRow: function(tr, row, data, dataIndex){
			var _currentRow = $(tr);
			var _isCloned = row.is_cloned;

			if(typeof _isCloned !== 'undefined' && _isCloned == 1){
				_currentRow.addClass("custom-cloned");
				_currentRow.attr('title', 'From Recanvassed PO Item');
			}
		}
	});

	$("#modal-canvass-search").find("select.select2").select2({ width: "100%", placeholder: "Select an option", allowClear: true });
}

var _clearBindings = function(milliseconds){
	ko.cleanNode(document.getElementById('vue_datatable'));
	$.ajax({
		url: "<?php echo site_url("canvassing/get_all_canvassed_item/true"); ?>",
		dataType: "json",
		success: function(json){
			_xdata = json;
			_setBindings(milliseconds);
		}
	});
}

var _setBindings = function(milliseconds=100){
	setTimeout(function(){
		viewMdl.data(_xdata);
		ko.applyBindings(viewMdl, document.getElementById('vue_datatable'));
	}, milliseconds);
}

var _renderCanvassImages = function(id){
	if(id){
		$.ajax({
			url: "<?php echo site_url("mrsdetails/get_rs_canvass_image"); ?>"+"/"+id,
			dataType: "json",
			global: false,
			success: function(json){
				if(json.response){
					_tempVmImage["vm_"+id].images = Object.assign({}, json.images);
					//$("#modal-canvass-images").modal("show");
				}else{
					_tempVmImage["vm_"+id].images = Object.assign({});
				}
			}
		});
	}
}

var vmImages = new Vue({
	el: "#canvassImages",
	data: { images: {}}
});

lightbox.option({
    resizeDuration: 200,
    wrapAround: true,
    showImageNumberLabel: true,
});

jQuery(document).on("click","#tbl_canvassed .btnApproveCanvass", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _redirect = "<?php echo site_url("mrsdetails/update_to_canvassed"); ?>";
	
	swal({
		title: "Move for Awarding Page",
		text: "Are you sure you want move this item to the for awarding page?",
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

$(document).on('click', '#tbl_canvassed td.details-control', function () {
	var tr = $(this).closest('tr');
	var row = _dtCanvassed.row( tr );
	
	if ( row.child.isShown() ) {
		row.child.hide();
		tr.removeClass('shown');
	}else {
		row.child( format(row.data()) ).show();
		row.child().find("> td").addClass("add-border_bottom");
		tr.addClass('shown');
	}
} );

var bindOneClickEvent = function(){
	jQuery(document).one('click', "#modal-canvass .btnSave", function(){
		_saveSupplierCanvass();
	});
}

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
			if(row_count > 1){ cRow.remove(); }
			else{ cRow.find("input").val(""); }
		}
	}
});

jQuery(document).on("click",".btnAdvancedSearch", function(){
	$.ajax({
		url: "<?php echo site_url("mrsdetails/get_modal_search_content"); ?>",
		type: "post",
		data: _globalSearchParameter,
		dataType: "json",
		success: function(json){
			_modalCanvassAdvancedSearch.find(".modal-content").empty().html(json.html);
			$("#modal-canvass-search").find("select.select2").select2({ width: "100%", placeholder: "Select an option", allowClear: true });
			_modalCanvassAdvancedSearch.modal("show");
		}
	});
});

jQuery(document).on("click",".btnSortFilter", function(){
	_sort = (_sort == "ASC")? "DESC": "ASC";
	_dtCanvassed.ajax.reload();
});

jQuery(document).on("click",".btnResetFilter", function(){
	var _form = _modalCanvassAdvancedSearch.find("form");
	if(_form.length > 0){
		_form.get(0).reset();		
		_modalCanvassAdvancedSearch.find("select#company").val('').trigger("change");
	}
	_company = (_tempCompany)? _tempCompany: "";
	_globalSearchForm = Object.assign({});
	_dtCanvassed.ajax.reload();
});

jQuery(document).on("click",".btnSearchNow", function(){
	var tempForm = _modalCanvassAdvancedSearch.find("form");
	if(typeof tempForm !== "undefined"){
		tempForm = tempForm.serializeArray();
		var _searchFields = {};
		jQuery.each(tempForm, function(i, v){
			_searchFields = Object.assign({}, _searchFields, { [v.name]: v.value });
		});
		_globalSearchForm = Object.assign({}, _searchFields);
		_dtCanvassed.ajax.reload();
		setTimeout(function(){
			_modalCanvassAdvancedSearch.modal("hide");
		}, 500);
	}
});

var _saveSupplierCanvass = function(){
	var _form = $("form#frmCanvass");
	$.ajax({
		url: "<?php echo site_url("mrs/save_canvassed_modal"); ?>",
		type: "post",
		dataType: "json",
		data: _form.serialize(),
		success: function(json){
			if(json.response){
				$("#modal-canvass").modal("hide");
				_dtCanvassed.ajax.reload();
				toastr.success(json.toastr_msg);
			}else{
				toastr.error(json.toastr_msg);
			}
			bindOneClickEvent();
		}
	});
}

var closeDtCanvassedRow = function(){
	_dtCanvassed.rows().eq(0).each( function ( idx ) {
		var xrow = _dtCanvassed.row( idx );

		if ( xrow.child.isShown() ) {
			xrow.child.hide();
		}
	});
}

var doCellModal = function(dataId, bodyId, itemId, columnId){
	$.ajax({
		url: "<?php echo site_url("mrs/get_canvassed_modal"); ?>",
		type: "post",
		dataType: "json",
		data: { id: dataId, body_id: bodyId, item_id: itemId, supplier_index: columnId },
		success: function(json){
			$("#modal-canvass").find(".modal-content").empty().append(json.html);
			$("#modal-canvass").modal("show");
		}
	});
}

function format ( d ) {
	return '<div class="extra_container"><table class="bordered table-stripped" cellpadding="5" cellspacing="0" border="0" width="100%">'+
		'<col width="15%">'+
		'<thead>'+
        '<tr>'+
			'<th>Purpose</th>'+
			'<th>Purpose Reason</th>'+
        '</tr>'+
		'</thead>'+
		'<tbody>'+
        '<tr>'+
            '<td>'+d.purpose+'</td>'+
            '<td>'+d.purpose_reason+'</td>'+
        '</tr>'+
		'</tbody>'+
    '</table></div>';
}

jQuery(document).ready(function(){
	_executeCanvassTable();
});

var koModel = function() { this.data = ko.observable({}); }
var viewMdl = new koModel();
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
table tbody td span.custom-comments.pull-right { margin: 5px; }
table tbody td span.custom-awarded.pull-right { margin: 5px; }
table tbody td span.custom-remarks.pull-right { margin: 5px; }
div.dataTables_processing { z-index: 1; }
.dataTables_toolbar { display: inline-block; }
p.brand-list { color: #000000; }
td.custom-clickable{ vertical-align: top !important; }

td.details-control {
    background: url('../assets/images/datatables/resources/details_open.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('../assets/images/datatables/resources/details_close.png') no-repeat center center;
}
td.add-border_bottom {
    border-bottom: 1.5px solid #2b3643;
	background-color: #eef1f5;
}
.extra_container {
    margin: 5px 15px;
}
.custom-cloned {
    background: #fbdcdc !important;
}
</style>