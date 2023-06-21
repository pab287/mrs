<?php $stateLabel = "Awarded Items"; ?>
<?php $returnAwardedCanvass = $this->core_layout->getUserPrivilege("return_awarded_canvass");?>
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
</div>
<script>
var _globalSearchForm;
var _xdata = {};
var _state = "awarded";
var _tempCompany = "";
var _tempSection = "";
var _company = "";
var _section = "";
var _sort;

var _globalSearchParameter = {};
var allowReturnAwardedCanvass = false;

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
<?php if($returnAwardedCanvass == true): ?>
	allowReturnAwardedCanvass = true;
<?php endif; ?>
var _dtCanvassed;
var _tableCanvassed = $("#tbl_canvassed");
var _modalCanvassAdvancedSearch = $("#modal-canvass-search");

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

				var _tempUom = (row.uom)? row.uom: "No Unit";
				var _html = "<div class='custom-content'>";
				_html += "<p>"+data+"</p>";
				_html += "<p style='margin-top: 10px;'><strong>Qty : "+_tempRequestedQty+" / "+_tempUom+"</strong></p>";
				_html += "<p style='margin-top: 10px;'><strong>Stock Code : "+_tempStockCode+"</strong></p>";
				_html += "<p><strong>Category : "+row.category+"</strong></p>";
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
				var _isCloned = rowData.is_cloned;
				
				switch(col){
					case 4: _column = 1; break;
					case 5: _column = 2; break;
					case 6: _column = 3; break;
					case 7: _column = 4; break;
					case 8: _column = 5; break;
				}
				
				var _sName = cellData;
				var _isAwarded = rowData["s"+_column+"isawarded"];
				
				if((!_sName) && (typeof _state !== "undefined" && _state == "awarded")){
					if(_currentCell.hasClass("custom-clickable")){ _currentCell.removeClass("custom-clickable"); }
				}else{
					var _doCellItem = ""+_dataId+","+_bodyId+","+_itemId+","+_column+"";
					_currentCell.attr("onclick", "doCellModal("+_doCellItem+");");					
				}
				
				if(typeof _isAwarded !== "undefined" && _isAwarded == 1){	_currentCell.addClass("custom-awarded"); }
			}
		},{
			targets: -1,
			render: function( data, type, row, meta ){
				var _html = "";
				if(row.body_id && allowReturnAwardedCanvass == true){
					_html = "<button type='button' title='Move To For Awarding' data-id='"+row.body_id+"' class='btn btn-danger btnBackToCanvassed'><i class='fa fa-undo'></i></button>";
				}else{
					_html = "<i class='fa fa-lock fa-lg font-red'></i>";
				}
				return _html;
			},
		}],
		language: {
			loadingRecords: "Loading Data, Please Wait <div class='dt_lds-ellipsis'><div></div><div></div><div></div><div></div></div>",
		},
		drawCallback: function(settings){
			var _xhr = settings.jqXHR;
			if(_xhr && _xhr.status == 200){
				var _responseJSON = _xhr.responseJSON;
				var _totalRecords = _responseJSON.resultsTotal;
				$("#records_total").text(_totalRecords);
				_clearBindings();
			}

			$(".details-control").attr({'title' : 'More Details'});
		},
		initComplete: function(){
			var _html = "";
			_html += "<button type='button' class='btn btn-sm btn-info btnAddPr'><i class='fa fa-plus'></i> NEW PURCHASE REQUEST</button>";
			_html += " <button type='button' class='btn btn-primary btn-sm btnAdvancedSearch'><i class='fa fa-search'></i> ADVANCE SEARCH</button>";
			_html += " <button type='button' class='btn btn-danger btn-sm btnResetFilter'><i class='fa fa-refresh'></i> RESET FILTER</button>";
			_html += " <button type='button' class='btn btn-success btn-sm btnSortFilter'><i class='fa fa-refresh'></i>  SORT </button>";
			$("#tbl_canvassed_toolbar").empty().append(_html);
		},
		createdRow: function(tr, row, data, dataIndex){
			var _currentRow = $(tr);
			var _isCloned = row.is_cloned;

			if(typeof _isCloned !== 'undefined' && _isCloned == 1){
				_currentRow.addClass("custom-cloned");
				_currentRow.attr('title', 'Multiple Awarded');
			}
		}
	});

	$("#modal-canvass-search").find("select.select2").select2({ width: "100%", placeholder: "Select an option", allowClear: true });
}

jQuery(document).on("click","#tbl_canvassed_toolbar .btnAddPr", function(){
	window.location.href = "<?php echo site_url("pr_head"); ?>";
});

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

jQuery(document).on("click","#tbl_canvassed .btnBackToCanvassed", function(){
	var _self = $(this);
	var _dataId = _self.data("id");
	var _redirect = "<?php echo site_url("mrsdetails/update_to_canvassed"); ?>";
	swal({
		title: "Awarded to For Awarding Status",
		text: "Are you sure you want to put this item into the For Awarding page?",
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

var doCellModal = function(dataId, bodyId, itemId, columnId){
	$.ajax({
		url: "<?php echo site_url("mrs/get_canvassed_modal"); ?>",
		type: "post",
		dataType: "json",
		data: { id: dataId, body_id: bodyId, item_id: itemId, supplier_index: columnId, is_page: "awarded" },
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

jQuery(document).ready(function(){ _executeCanvassTable(); });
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