<?php
$privNames = array();
if($privileges){
	foreach($privileges as $priv){ $privNames[] = $priv->privilege_name; }
}
$status = (isset($_GET['status']) && $_GET['status']) ? $_GET['status'] : null;
?>
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"> </div>
<section class="content-header">
  <h3>Request - Items</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Request - Items</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="row">
		<div class="col-md-12">
		<!-- BEGIN EXAMPLE TABLE PORTLET-->
		<div class="portlet light bordered">
			<div id="toolbar-rs_item">
				<?php if(in_array("Mrs_add", $privNames)): ?>
				<button class="btn btn-info btn-sm" id="MrsBtn" onclick="redirectNewRequest()"><i class="glyphicon glyphicon-plus"></i> ADD REQUEST</button>
				<?php endif; ?>
				<button type="button" class="btn btn-sm btn-primary btnAdvanceSearch" onclick="advanceSearchRequestItem()"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
				<button type="button" class="btn btn-danger btn-sm btnResetFilter" onclick="resetFilterRequestItem()"><i class="fa fa-refresh"></i>  RESET FILTER</button>
			</div>
			<div class="portlet-body">
				<table id="table_request" class="table"
					data-toggle="table"
					data-search="true"
					data-search-on-enter-key="true"
					data-show-search-clear-button="true"
					data-toolbar="#toolbar-rs_item"
					data-page-size="10"
					data-ajax-options="ajaxOptions"
					data-url="<?php echo site_url("request/get_item_request") . "/{$status}"; ?>"
					data-side-pagination="server"
					data-pagination="true"
					data-id-field="mrsnumber"
					data-unique-id="id"
					data-detail-view="true"
					data-show-export="true"
					data-export-types="['pdf', 'excel', 'xlsx']"
					data-detail-formatter="detailFormatter"
					data-page-list="[10, 20, 30, 50, 100, 500, ALL]"
					data-sort-order="desc"
					data-query-params="postQueryParams">
				<thead>
					<tr>
						<th data-field="mrsnumber" data-width="95" data-align="center" data-halign="center" data-class="text-uppercase" data-formatter="rsActionFormatter" data-sortable="true">MRS NO</th>
						<th data-field="mrscontrolno" data-width="125" data-align="center" data-halign="center" data-class="text-uppercase" data-sortable="true">RS NO</th>
						<th data-field="description" data-class="text-uppercase" data-formatter="descActionFormatter" data-sortable="true">ITEM NAME</th>
						<!-- th data-field="rr" data-align="center" data-halign="center">REFERENCE NO</th>
						<th data-field="served_qty" data-align="center" data-halign="center">Served QTY</th --->
						<th data-field="requested_qty" data-width="95" data-align="center" data-halign="center">QTY</th>
						<th data-field="uom" data-width="95" data-align="center" data-class="text-uppercase" data-halign="center" data-sortable="true">UNIT</th>
						<th data-field="project_desc" data-width="195" data-align="center" data-class="text-uppercase" data-halign="center" data-sortable="true">COMPANY</th>
						<th data-field="category" data-align="center" data-halign="center" data-class="text-uppercase" data-width="155" data-sortable="true">CATEGORY</th>
						<th data-field="requested_date" data-align="center" data-halign="center" data-class="text-uppercase" data-width="155">RS DATE</th>
						<th data-field="status" data-align="center" data-halign="center" data-class="text-uppercase" data-formatter="statusFormatter" data-width="155">STATUS</th>
					</tr>
				</thead>
				</table>
			</div>
		</div>
			<!-- END EXAMPLE TABLE PORTLET-->
		</div>
	</div>
</section>
<!--END CONTENT-->
</div>
</div>
<div class="modal fade in" id="modal-request_item-search">
  <div id="searchFilterItems" class="modal-dialog modal-m">
	<div class="modal-content"></div>
  </div>
</div>
<script type="text/javascript">
var globalParams = {};
var offsetParams = {};

var _modalRequestItemSearch = $("#modal-request_item-search");

var redirectNewRequest = function(){
	/*** tempWindow = window.open("<?php echo site_url('mrsdetails?id=0'); ?>", "_blank"); ***/
	tempWindow = window.open("<?php echo site_url('mrsdetails/new_request_item'); ?>", "_blank");
}

var redirectRequest = function(id){
	/*** if(id){ tempWindow = window.open("<?php echo site_url('mrsdetails?id='); ?>"+id, "_blank"); } ***/
	if(id){ tempWindow = window.open("<?php echo site_url('mrsdetails/request_item'); ?>"+"/"+id, "_blank"); }
}

function detailFormatter(index, row) {
	var html = []
	var _supplier = "---";
	var _price = "0.00";
	
	for(var i=1; i<=5; i++){
		var awarded = row["s"+i+"isawarded"];
		if(awarded == 1){
			_supplier = row["s"+i+"name"];
			_price = row["s"+i+"amount"];
		}
	}
	
	var rowPR = (typeof row.prno !== "undefined" && row.prno)? row.prno: "---";
	var rowPO = (typeof row.pono !== "undefined" && row.pono)? row.pono: "---";
	
	html.push("<table class='table table-bordered'>");
	html.push("<thead>");
	html.push("<tr>");
	html.push("<td>Requested By</td>");
	html.push("<td>Encoded By</td>");
	html.push("<td>Date Needed</td>");
	html.push("<td>PR No</td>");
	html.push("<td>PO No</td>");
	html.push("<td>Project</td>");
	html.push("</tr>");
	html.push("</thead>");
	html.push("<tbody>");
	html.push("<tr>");
	html.push("<td>"+row.prepared_by+"</td>");
	html.push("<td>"+row.created_by+"</td>");
	html.push("<td>"+moment(row.date_needed).format('MMM DD, YYYY')+"</td>");
	html.push("<td>"+rowPR+"</td>");
	html.push("<td>"+rowPO+"</td>");
	html.push("<td>"+row.section+"</td>");
	html.push("</tr>");
	html.push("</tbody>");
	html.push("</table>");

	html.push("<table class='table table-bordered' style='margin-top: 20px;'>");
	html.push("<thead>");
	html.push("<tr>");
	html.push("<td>Supplier</td>");
	html.push("<td>Price</td>");
	html.push("<td>Price A</td>");
	html.push("<td>Price B</td>");
	html.push("<td>Price C</td>");
	html.push("<td>Price D</td>");
	html.push("<td>Price E</td>");
	html.push("</tr>");
	html.push("</thead>");
	html.push("<tbody>");
	html.push("<tr>");
	html.push("<td>"+_supplier+"</td>");
	html.push("<td>"+_price+"</td>");
	for(var i=1; i<=5; i++){
		var tempVar = "s"+i+"amount";
		var tempPrice = (typeof row[tempVar] !== "undefined" && row[tempVar])? row[tempVar]: "0.00";
		html.push("<td>"+tempPrice+"</td>");
	}
	html.push("</tr>");
	html.push("</tbody>");
	html.push("</table>");

	return html.join('')
}

function rsActionFormatter(value, row, index){
	var _htmlObject = "";
	_htmlObject += "<button type='button' class='btn btn-success btn-custom_container' onclick='redirectRequest("+row.id+")'>";
	_htmlObject += ""+value+"";
	_htmlObject += "</button>";
	return _htmlObject;
}

function descActionFormatter(value, row, index){
	var _htmlObject = "";
	_htmlObject += "<a href='javascript:void(0);' class='bold' onclick='redirectRequest("+row.id+")'>";
	_htmlObject += ""+value+"";
	_htmlObject += "</a>";
	return _htmlObject;
}

function statusFormatter(value, row, index){
	var _htmlObject = "";
	console.log(value);
	switch(value.toUpperCase()){
		case "FOR VERIFICATION": _htmlObject = "<span class='label label-sm label-custom_status bg-orange bg-font-orange'>"+value+"</span>"; break;
		case "PENDING": _htmlObject = "<span class='label label-sm label-custom_status bg-orange bg-font-orange'>"+value+"</span>"; break;
		case "NO STOCK": _htmlObject = "<span class='label label-sm label-custom_status label-danger'>"+value+"</span>"; break;
		case "ONHAND": _htmlObject = "<span class='label label-sm label-custom_status label-success'>"+value+"</span>"; break;
		case "FOR CANVASSING": _htmlObject = "<span class='label label-sm label-custom_status label-warning'>"+value+"</span>"; break;
		case "CANVASSED": _htmlObject = "<span class='label label-sm label-custom_status label-success'>"+value+"</span>"; break;
		case "AWARDED": _htmlObject = "<span class='label label-sm label-custom_status label-success'>"+value+"</span>"; break;
		case "CANCELLED": _htmlObject = "<span class='label label-sm label-custom_status label-danger'>"+value+"</span>"; break;
		case "CANCELLED PR": _htmlObject = "<span class='label label-sm label-custom_status label-danger'>"+value+"</span>"; break;
		case "COMPLETED": _htmlObject = "<span class='label label-sm label-custom_status label-primary'>"+value+"</span>"; break;
		case "COMPLETE": _htmlObject = "<span class='label label-sm label-custom_status label-primary'>"+value+"</span>"; break;
		case "PARTIAL": _htmlObject = "<span class='label label-sm label-custom_status bg-orange bg-font-orange'>"+value+"</span>"; break;
		// case "Done PO": _htmlObject = "<span class='label label-sm label-custom_status label-primary'>"+value+"</span>"; break;
		case "DONE PO": _htmlObject = "<span class='label label-sm label-custom_status label-primary'>"+value+"</span>"; break;
		case "PO FOR APPROVAL": _htmlObject = "<span class='label label-sm label-custom_status bg-green-jungle'>"+value+"</span>"; break;
		case "PR FOR APPROVAL": _htmlObject = "<span class='label label-sm label-custom_status bg-green-jungle'>"+value+"</span>"; break;
		case "APPROVED PO": _htmlObject = "<span class='label label-sm label-custom_status label-info'>"+value+"</span>"; break;
		case "APPROVED PR": _htmlObject = "<span class='label label-sm label-custom_status label-info'>"+value+"</span>"; break;
		case "DISAPPROVED PO": _htmlObject = "<span class='label label-sm label-custom_status label-danger'>"+value+"</span>"; break;
		case "DISAPPROVED PR": _htmlObject = "<span class='label label-sm label-custom_status label-danger'>"+value+"</span>"; break;
		case "RECANVASS": _htmlObject = "<span class='label label-sm label-custom_status label-warning'>"+value+"</span>"; break;
		case "CANCELLED PO": _htmlObject = "<span class='label label-sm label-custom_status bg-dark'>"+value+"</span>"; break;
		case "RECEIVED": _htmlObject = "<span class='label label-sm label-custom_status label-primary'>"+value+"</span>"; break;
		case "IN PROGRESS": _htmlObject = "<span class='label label-sm label-custom_status bg-purple bg-font-purple'>"+value+"</span>"; break;
	}
	return _htmlObject;
}

function resetFilterRequestItem(){
	globalParams = Object.assign({});
	offsetParams = Object.assign({ limit: 10, offset: 0 });
	$('#table_request').bootstrapTable('refresh');
	offsetParams = Object.assign({});
	$('#table_request').bootstrapTable('refreshOptions', { pageNumber: 1, pageSize: 10 });
}

function advanceSearchRequestItem(){
	$.ajax({
		url: "<?php echo site_url('request/get_modal_search_item_request'); ?>",
		global: false,
		dataType: "json",
		beforeSend: function(){
			globalParams = Object.assign({});
		},
		success: function(json){
			var tempProjectCode, tempSection, tempSub;

			_modalRequestItemSearch.find(".modal-content").empty().html(json.html);
			_modalRequestItemSearch.modal("show");

			_modalRequestItemSearch.find("#project").select2({
				width: "100%",
				placeholder: "Select an option",
				allowClear: true,
			}).on("select2:select", function(e){
				tempProjectCode = e.target.value;
				_modalRequestItemSearch.find("#section").val("").trigger("change");
				_modalRequestItemSearch.find("#other_section").val("").trigger("change");
			}).on("select2:unselecting", function(){
				tempProjectCode = "";
			});

			_modalRequestItemSearch.find("#section").select2({
				width: "100%",
				placeholder: "Select an option",
				allowClear: true,
				ajax: {
					url: "<?php echo site_url("mrsdetails/get_parent_section"); ?>",
					global: false,
					dataType: "json",
					delay: "250",
					data: function (params) {
						params.company = tempProjectCode;
						return params;
					}
				}
			}).on("select2:select", function(e){
				tempSection = e.target.value;
			}).on("select2:unselecting", function(){
				tempSection = "";
			});

			_modalRequestItemSearch.find("#other_section").select2({
				width: "100%",
				placeholder: "Select an option",
				allowClear: true,
				ajax: {
					url: "<?php echo site_url("mrsdetails/get_parent_sub_section_data"); ?>",
					global: false,
					dataType: "json",
					delay: "250",
					data: function (params) {
						params.parent_id = tempSection;
						return params;
					}
				}
			});
			_modalRequestItemSearch.find("#itemStatus").select2({
				width: "100%",
				placeholder: "Select an option",
				allowClear: true,
			});

			_modalRequestItemSearch.find("#category").select2({
				width: "100%",
				placeholder: "Select an option",
				allowClear: true,
			})
		}
	});
}

function postQueryParams(d){
	if(typeof offsetParams.offset !== "undefined" && typeof offsetParams.limit !== "undefined"){
		d.offset = offsetParams.offset;
		d.limit = offsetParams.limit;
	}
	d.advanced_filter = globalParams;
	return d;
}

jQuery(document).on("click", ".btnSearchNow", function(){
	var form = _modalRequestItemSearch.find("form");
	var formData = form.serializeArray();

	var _params = {};
	jQuery.each(formData, function(k, v){
		_params[v.name] = v.value;
	});

	globalParams = Object.assign({}, _params);
	$('#table_request').bootstrapTable('refresh');
});

window.ajaxOptions = {
	global: false
}

jQuery(document).ready(function(){
	$('#table_request').bootstrapTable({
		exportOptions: {
			fileName: "RequestItems",
			jspdf: { orientation: 'l' },
			ignoreColumn: [0]
		}
	});
});
</script>
<style type="text/css">
.table td, .table th { font-size: 12px !important; }
.btn-custom_container{
	display: block;
	padding: 5px !important;
	width: 100%;
	font-size: 12px;
}
.label-custom_status{
	display: block;
	padding: 10px 5px !important;
	width: 100%;
}
tr.detail-view { background: #f3f4f6!important; }
.bootstrap-table .bars.pull-left{ width: auto !important; }

.detail-icon:hover:after{
	/* display: none; */
	content: "More Details";
	position: absolute;
	padding: 8px;
	display: block;
	z-index: 100;
	background-color: #fff;
	color: #000;
	max-width: 200px;
	text-decoration: none;
	text-align:center;
	font-size: 9px;
}
</style>