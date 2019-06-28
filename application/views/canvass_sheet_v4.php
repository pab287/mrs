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
					<div id="vue_datatable" class="portlet-body">
						<table id="tbl_canvassed" class="display cell-border table-stripped" width="100%"></table>
						<div class="text-right" style="font-weight: 700;">
							<small>
								<label>Records Total: </label>
								<span id="records_total" style="margin-left: 10px;">0</span>
							</small>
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
</div>
<script>
var _xdata = {};

<?php /*** if(isset($all_canvassed) && $all_canvassed): ?>
_xdata = <?php echo json_encode($all_canvassed); ?>;
<?php endif; ***/ ?>

var _state = "pending";
_state = "<?php echo (isset($state) && $state)? $state: "pending"; ?>";

var _dtCanvassed;
var _tableCanvassed = $("#tbl_canvassed");
var _executeCanvassTable = function(){
	_dtCanvassed = $("#tbl_canvassed").DataTable({
		dom: "<'#tbl_canvassed_toolbar.dataTables_toolbar'>t",
		ordering: false,
		deferRender: true,
        scrollY: "60vh",
        scrollCollapse: true,
        paging: false,
		processing: true,
		ajax: {
			url: "<?php echo base_url("example/test_canvassing_data"); ?>",
			type: "post",
			global: false,
			beforeSend: function(){
				ko.cleanNode(document.getElementById('vue_datatable'));
			},
			data: function(d){
				d.status = _state;
			},
		},
		columns: [
            { data: null, className: "details-control", defaultContent: "", width: "2%" },
			{ data: "mrscontrolno", className: "text-center", title: "RS #", width: "6%" },
			{ data: "description", title: "Description", width: "15%", },
			{ data: "s1name", title: "Price A", className: "custom-clickable" },
			{ data: "s2name", title: "Price B", className: "custom-clickable" },
			{ data: "s3name", title: "Price C", className: "custom-clickable" },
			{ data: "s4name", title: "Price D", className: "custom-clickable" },
			{ data: "s5name", title: "Price E", className: "custom-clickable" },
			{ data: null, className: "dtCanvassed_action", defaultContent: "" },
		],
		columnDefs: [{
			targets: [ 1, 2 ],
			render: function( data, type, row, meta ){
				var _html = "<div class='custom-content'>";
				_html += "<p>"+data+"</p>";
				_html += "</div>";
				return _html;
			}
		},{
			targets: [ 3, 4, 5, 6, 7 ],
			render: function( data, type, row, meta ){
				var _column = 1;
				switch(meta.col){
					case 3: _column = 1; break;
					case 4: _column = 2; break;
					case 5: _column = 3; break;
					case 6: _column = 4; break;
					case 7: _column = 5; break;
				}
				
				var sAwarded = (row["s"+_column+"isawarded"] == 1)? true: false;
				var sComment = (row["s"+_column+"comment"])? true: false;
				var sRemarks = (row["s"+_column+"remarks"])? true: false;
					
				var sName = (data)? data: "";
				var _html = "<div class='custom-content canvass-detail'>";
				_html += "<p>"+sName+"</p>";
				_html += "<div data-bind='html: data().canvass"+row.itemid+_column+"'></div>";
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
					case 3: _column = 1; break;
					case 4: _column = 2; break;
					case 5: _column = 3; break;
					case 6: _column = 4; break;
					case 7: _column = 5; break;
				}
				
				var _doCellItem = ""+_dataId+","+_bodyId+","+_itemId+","+_column+"";
				_currentCell.attr("onclick", "doCellModal("+_doCellItem+");");
			}
		},{
			targets: -1,
			render: function( data, type, row, meta ){
				var _showAction = false;
				
				for(var xx=1; xx<=5; xx++){
					var _supplierColumn = row["s"+xx+"name"];
					
					if(typeof _supplierColumn !== "undefined" && _supplierColumn !== null && _supplierColumn !== ""){ _showAction = true; }
				}
				
				if(_showAction == true){
					return "<button type='button' class='btn btn-warning btnApproveCanvass' data-id='"+row.body_id+"'><i class='fa fa-check'></i></button>";
				}
			}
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
		},
	});
}

var _clearBindings = function(milliseconds){
	ko.cleanNode(document.getElementById('vue_datatable'));
	$.ajax({
		url: "<?php echo site_url("example/get_all_canvassed_item/true"); ?>",
		dataType: "json",
		global: false,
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

$(document).on('click', '#tbl_canvassed td.details-control', function () {
	var tr = $(this).closest('tr');
	var row = _dtCanvassed.row( tr );
	
	if ( row.child.isShown() ) {
		row.child.hide();
		tr.removeClass('shown');
	}else {
		/*** closeDtCanvassedRow(); ***/
		row.child( format(row.data()) ).show();
		row.child().find("> td").addClass("add-border_bottom");
		tr.addClass('shown');
	}
} );

jQuery(document).on("click","#modal-canvass .btnSave", function(){
	_saveSupplierCanvass();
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
			}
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
	var _stockCode = (d.inventorycode)? d.inventorycode: "---";
	return '<div class="extra_container"><table class="bordered table-stripped" cellpadding="5" cellspacing="0" border="0" width="100%">'+
		'<col width="10%">'+
		'<col width="15%">'+
		'<col width="10%">'+
		'<col width="10%">'+
		'<thead>'+
        '<tr>'+
            '<th>Stock Code</th>'+
            '<th>Project</th>'+
            '<th>Quantity</th>'+
            '<th>Unit</th>'+
            '<th>Purpose</th>'+
        '</tr>'+
		'</thead>'+
		'<tbody>'+
        '<tr>'+
            '<td>'+_stockCode+'</td>'+
            '<td>'+d.project+'</td>'+
            '<td>'+d.requested_qty+'</td>'+
            '<td>'+d.uom+'</td>'+
            '<td><div class="custom-content">'+
			'<p>'+d.purpose+'</p><p>'+d.purpose_reason+'</p>'+
			'</div></td>'+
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
table tbody td span.custom-comments.pull-right { margin: 5px 0px; }
table tbody td span.custom-awarded.pull-right { margin: 5px 5px 5px 0px; }
table tbody td span.custom-remarks.pull-right { margin: 5px 5px 5px 0px; }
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
</style>