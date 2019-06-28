<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<section class="content-header">
  <h3>Receiving</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li><a href="<?php echo site_url("pr_head/pr_receiving"); ?>">Receiving - List</a></li>
	<li class="active">Receiving - Items</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="row">
		<div class="col-md-4">
          <div class="portlet box blue">
			<div class="portlet-title">
				<div class="caption"><i class="fa fa-gift"></i> PR Information</div>
			</div>
			<div class="portlet-body">
				<div class="row">
					<div class="col-md-12" id="pr_information">
						<div class="form-group">
						  <label class="col-sm-4 control-label">PR NO:</label>
						  <div class="col-sm-8">
							<p>
								<strong v-text="prno" v-if="prno"></strong>
								<strong v-else>&nbsp;</strong>
							</p>
						  </div>
						</div>
						<div class="form-group">
						  <label class="col-sm-4 control-label">PO NO:</label>
						  <div class="col-sm-8">
							<p>
								<strong v-text="pono" v-if="pono"></strong>
								<strong v-else>&nbsp;</strong>
							</p>
						  </div>
						</div>
						<div class="form-group">
						  <label class="col-sm-4 control-label">Supplier:</label>
						  <div class="col-sm-8">
							<p>
								<strong v-text="supplier" v-if="supplier"></strong>
								<strong v-else>&nbsp;</strong>
							</p>
						  </div>
						</div>
						<div class="form-group">
						  <label class="col-sm-4 control-label">Terms:</label>
						  <div class="col-sm-8">
							<p>
								<strong v-text="terms" v-if="terms"></strong>
								<strong v-else>&nbsp;</strong>
							</p>
						  </div>
						</div>
						<div class="form-group">
						  <label class="col-sm-4 control-label">Address:</label>
						  <div class="col-sm-8">
							<p>
								<strong v-text="address" v-if="address"></strong>
								<strong v-else>&nbsp;</strong>
							</p>
						  </div>
						</div>
						<div class="form-group">
						  <label class="col-sm-4 control-label">Contact Person:</label>
						  <div class="col-sm-8">
							<p>
								<strong v-text="contact_person" v-if="contact_person"></strong>
								<strong v-else>&nbsp;</strong>
							</p>
						  </div>
						</div>
					</div>
				</div>
			</div>
			<div class="portlet-body custom-portlet-footer text-right">
				<button class="btn btn-info btnReceivingItem"><i class="fa fa-inbox"></i> RECEIVE ITEM</button>
			</div>
		</div>
        </div>
		<div class="col-md-8">
			<div class="portlet box red">
			<div class="portlet-title">
				<div class="caption">
					<i class="fa fa-gift"></i> PR Items
				</div>
			</div>
			<div class="portlet-body">
				<div class="table-responsive">
				<div id="item-grid">
				  <item-grid :heroes="gridData" :columns="gridColumns"></item-grid>
				</div>
              </div>
			</div>
		</div>
		<div class="portlet box green">
			<div class="portlet-title">
				<div class="caption"><i class="fa fa-gift"></i> PR Items - Receiving Logs</div>
			</div>
			<div class="portlet-body">
				<div class="table-responsive">
				<div id="logs-grid">
				  <logs-grid :rows="gridData" :columns="gridColumns"></logs-grid>
				</div>
              </div>
			</div>
		</div>
        </div>
	</div>
	<div class="modal" id="modal-receive_items">
	  <div class="modal-dialog modal-lg">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">×</span></button>
			<h4 class="modal-title">Receive Item(s)</h4>
		  </div>
		  <div class="modal-body">
			<form id="frmReceiveItems">
			<input type="hidden" name="pr_id" value="<?php echo ($id)? $id: 0; ?>" />
			<div class="row">
				<div class="col-md-12">
					<div id="item-modal_grid">
					  <item-modal_grid :rows="gridData" :columns="gridColumns"></item-modal_grid>
					</div>
				</div>
			</div>
			</form>
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-primary btnAddReceiving">Save changes</button>
			<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
		  </div>
		</div>
		<!-- /.modal-content -->
	  </div>
	  <!-- /.modal-dialog -->
	</div>
</section>
</div>

<script type="text/x-template" id="grid-template">
  <table id="table-pr_items" class="table table-striped no-margin">
    <thead>
      <tr>
        <th v-for="key in columns">{{ key.label | capitalize }}</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="entry in filteredHeroes">
        <td v-for="key in columns">
			<template v-if="key.key==='served_status' && entry[key.key] ==='Partial'"><span class="label label-warning">{{entry[key.key]}}</span></template>
			<template v-else-if="key.key==='served_status' && entry[key.key] ==='Complete'"><span class="label label-success">{{entry[key.key]}}</span></template>
			<template v-else><span>{{entry[key.key]}}</span></template>
        </td>
      </tr>
    </tbody>
  </table>
</script>
<script type="text/x-template" id="grid_logs-template">
  <table id="table-pr_items-log" class="table table-striped no-margin">
    <thead>
      <tr>
        <th v-for="key in columns">{{ key.label | capitalize }}</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="entry in filteredRows">
        <td v-for="key in columns">
			<template v-if="key.key==='served_status' && entry[key.key] ==='Partial'"><span class="label label-warning">{{entry[key.key]}}</span></template>
			<template v-else-if="key.key==='served_status' && entry[key.key] ==='Complete'"><span class="label label-success">{{entry[key.key]}}</span></template>
			<template v-else-if="key.key==='item'">
				<div class="custom-content">
				<p>{{entry[key.key]}}</p>
				<p><small>Remarks:</small><br>- <small v-text="entry['remarks']">&nbsp;</small></p>
				</div>
			</template>
			<template v-else><span>{{entry[key.key]}}</span></template>
        </td>
      </tr>
    </tbody>
  </table>
</script>
<script type="text/x-template" id="grid_modal-template">
<?php echo $this->load->view("receiving/grid_modal-template", null, true); ?>
</script>

<script>
var prInfoData = { prno: "", pono: "", supplier: "", terms: "", address: "", contact_person: "" };
var prItems = {};
var prItemsModal = {};
var prItemLogs = {};

<?php if(isset($pr_information) && $pr_information): ?>var prInfo = <?php echo json_encode($pr_information); ?>; prInfoData = Object.assign({}, prInfo);<?php endif; ?>
<?php if(isset($pr_items) && $pr_items): ?>var prItemData = <?php echo json_encode($pr_items); ?>; prItems = Object.assign({}, prItemData);<?php endif; ?>
<?php if(isset($pr_items) && $pr_items): ?>var prItemData = <?php echo json_encode($pr_items); ?>; prItemsModal = Object.assign({}, prItemData);<?php endif; ?>
<?php if(isset($pr_logs) && $pr_logs): ?>var prDataLogs = <?php echo json_encode($pr_logs); ?>; prItemLogs = Object.assign({}, prDataLogs); <?php endif; ?>

Vue.component('logs-grid', {
	template: '#grid_logs-template',
	props: {
		rows: Array,
		columns: Array,
	}, computed: {
		filteredRows: function () {
			var rows = this.rows
			return rows
		}
	}
});

Vue.component('item-grid', {
	template: '#grid-template',
	props: {
		heroes: Array,
		columns: Array,
	}, computed: {
		filteredHeroes: function () {
			var heroes = this.heroes
			return heroes
		}
	}
});

Vue.component('item-modal_grid', {
	template: '#grid_modal-template',
	props: {
		rows: Array,
		columns: Array,
	}, computed: {
		filteredRows: function () {
			var rows = this.rows
			return rows
		}
	}
});

var itemLogsGrid = new Vue({
  el: '#logs-grid',
  data: {
    gridColumns: [
		{ key: 'code', label: 'stock code' }, 
		{ key: 'item', label: 'item name' },
		{ key: 'served', label: 'served' },
		{ key: 'date_received', label: 'date' }, 
		{ key: 'employee_name', label: 'received by' },
		{ key: 'served_status', label: 'status' },
		{ key: 'reference_no', label: 'reference no' },
	], gridData: prItemLogs,
  }
});

var itemModalGrid = new Vue({
  el: '#item-modal_grid',
  data: {
    gridColumns: [
		{ key: 'item', label: 'item' },
		{ key: 'remaining_qty', label: 'qty' }, 
		{ key: 'date_received', label: 'date received' },
		{ key: 'served', label: 'served' }, 
		{ key: 'served_status', label: 'status' }, 
		{ key: 'reference_no', label: 'reference no' },
	], gridData: prItemsModal,
  }
});

var itemGrid = new Vue({
  el: '#item-grid',
  data: {
    gridColumns: [
		{ key: 'code', label: 'stock code' },
		{ key: 'item', label: 'item name' },
		{ key: 'qty', label: 'qty' }, 
		{ key: 'served', label: 'served' }, 
		{ key: 'served_status', label: 'status' }, 
		{ key: 'reference_no', label: 'reference no' },
	], gridData: prItems,
  }
});

var vm_prinfo = new Vue({
	el: "#pr_information",
	data: prInfoData,
});

jQuery(document).on("click", ".btnAddReceiving", function(){
	var _self = $(this);
	var _form = $("form#frmReceiveItems");
	$.ajax({
		url: "<?php echo site_url("pr_head/pr_receiving_add"); ?>",
		type: "post",
		dataType: "json",
		data: _form.serialize(),
		success: function(json){
			if(json.response){ location.reload(); }
		}
	});
});

jQuery(document).on("click", ".getLogData", function(){
	var self = $(this);
	var id = self.data("id");
	console.log(id);
});

jQuery(document).on("click", ".btnReceivingItem", function(){
	$("#modal-receive_items").modal("show");
});


$(document).on("keypress", "input[name^=served]", function(e){
	var doPreventDefault = false;
	var _self = $(this);
	var _max = _self.attr("max");
	var _val = _self.val();
	var currentValue = String.fromCharCode(e.which);
	
    var finalValue = _val + currentValue;
	_max = parseInt(_max);
	finalValue = parseInt(finalValue);
	currentValue = parseInt(currentValue);
	
	if(finalValue == 0 || (currentValue == 0 || isNaN(currentValue) == true)){
		_self.val(0);
		doPreventDefault = true;
	}else if(finalValue <= _max){
		_self.val(finalValue);
		doPreventDefault = true;
	}else if(currentValue <= _max){
		_self.val(currentValue);
		doPreventDefault = true;
	}else if(finalValue > _max){
		_self.val(_max);
		doPreventDefault = true;
	}
	
	if(doPreventDefault){ e.preventDefault(); }
});

jQuery(document).ready(function(){
	$(".dt_ndd_rsd").datetimepicker({
		   format: "MMM DD, YYYY",
		   locale: "en",
		   allowInputToggle: true,
		   maxDate: moment(),
	});
});
</script>
<style>
.portlet-body.custom-portlet-footer {
    border-top: 1px solid #eef1f5;
}
.custom-content p:first-child {
	font-weight: bold;
}
.custom-content p {
    margin: 0;
    font-size: 12px;
}
textarea.form-control.custom-textarea_noresize {
    margin: 0 1% 1% 1%;
    width: 98%;
    resize: none;
}
</style>
</div>