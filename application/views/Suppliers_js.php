var save_method; //for save method string
var lctable_Suppliers;
var $lctable_Suppliers = $('#table_Suppliers');
$(document).ready(function() {
	$('#toolbar').find('select').change(function () {
		$lctable_Suppliers.bootstrapTable('refreshOptions', {
			exportDataType: $(this).val()
		});
	});

/*** Suppliers_create_query_builder(); ***/
	Supplierslist();
});

function Supplierslist(){
	$.ajax({
		url : "<?php echo site_url('Suppliers/ajax_list')?>",
		type: "POST",
		dataType: "JSON",
		success: function(data){    
			var a = new Array();  
			for (x = 0; x < data.data.length; x++) {
				a[x] = {
					"category": data.data[x][0],
					"class": data.data[x][1],
					"supplier_name": data.data[x][2],
					"contactperson": data.data[x][3],
					"telno": data.data[x][4],
					"fax": data.data[x][5],
					"mobileno": data.data[x][6],
					"city": data.data[x][7],
					"address": data.data[x][8],
					"email": data.data[x][9],
					"action": data.data[x][10], 
				};
			}
			$('#table_Suppliers').bootstrapTable({ data: a });
			$('#table_Suppliers').bootstrapTable('load',a);
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error get data from ajax');
		}
	});
}

function Suppliers_load_table_querybuilder(){                  
	var query = $('#sql-parsed').val();
	
	$.ajax({
		url : "<?php echo site_url('Suppliers/ajax_list_querybuilder')?>",
		type: "POST",
		dataType: "JSON",
		data: {query: query},
		success: function(data){    
			var a = new Array(); 
			for (x = 0; x < data.data.length; x++) {
				a[x] = {
					"category": data.data[x][0],
					"class": data.data[x][1],
					"supplier_name": data.data[x][2],
					"contactperson": data.data[x][3],
					"telno": data.data[x][4],
					"fax": data.data[x][5],
					"mobileno": data.data[x][6],
					"city": data.data[x][7],
					"address": data.data[x][8],
					"email": data.data[x][9],
					"action": data.data[x][10], 
				};
			}
			$('#table_Suppliers').bootstrapTable('load', a);
			var $lctable_Suppliers = $('#table_Suppliers');

			$('#toolbar').find('select').change(function () {
				$lctable_Suppliers.bootstrapTable('refreshOptions', {
					exportDataType: $(this).val()
				});
			});
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error get data from ajax');
		}
	});
}

function Suppliers_reset_table_querybuilder(){
	$.ajax({
		url : "<?php echo site_url('Suppliers/ajax_list')?>",
		type: "POST",
		dataType: "JSON",
		success: function(data){    
			var a = new Array();  
			for (x = 0; x < data.data.length; x++) {
				a[x] = {
					"category": data.data[x][0],
					"class": data.data[x][1],
					"supplier_name": data.data[x][2],
					"contactperson": data.data[x][3],
					"telno": data.data[x][4],
					"fax": data.data[x][5],
					"mobileno": data.data[x][6],
					"city": data.data[x][7],
					"address": data.data[x][8],
					"email": data.data[x][9],
					"action": data.data[x][10], 
				};
			}
			$('#table_Suppliers').bootstrapTable('load', a);
			var $lctable_Suppliers = $('#table_Suppliers');

			$('#toolbar').find('select').change(function () {
				$lctable_Suppliers.bootstrapTable('refreshOptions', {
					exportDataType: $(this).val()
				});
			});
		},
		error: function (jqXHR, textStatus, errorThrown){
			alert('Error get data from ajax');
		}
	});
}

function add_Suppliers(){
	save_method = 'add';
	$('#form_Suppliers')[0].reset(); // reset form on modals
	$('#modal_form_Suppliers').modal('show'); // show bootstrap modal
	$('.modal-title').text('Add Suppliers'); // Set Title to Bootstrap modal title
}

function edit_Suppliers(id){
	save_method = 'update';
	$('#form_Suppliers')[0].reset()
	$.ajax({
		url : "<?php echo site_url('Suppliers/ajax_edit/')?>/" + id,
		type: "GET",
		dataType: "JSON",
		success: function(data){         
			$('[name="id"]').val(data.id);
			$('[name="category"]').val(data.category);
			$('[name="class"]').val(data.class);
			$('[name="supplier_name"]').val(data.supplier_name);
			$('[name="contactperson"]').val(data.contactperson);
			$('[name="telno"]').val(data.telno);
			$('[name="fax"]').val(data.fax);
			$('[name="mobileno"]').val(data.mobileno);
			$('[name="city"]').val(data.city);
			$('[name="address"]').val(data.address);
			$('[name="email"]').val(data.email);
			$('#modal_form_Suppliers').modal('show'); // show bootstrap modal when complete loaded
			$('.modal-title').text('Edit Suppliers'); // Set title to Bootstrap modal title
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error get data from ajax');
		}
	});
}

$.validate({
	form : '#form_Suppliers',
    onSuccess : function($form) {
		var url;
		if(save_method == 'add'){
			url = "<?php echo site_url('Suppliers/ajax_add')?>";
		}else{
			url = "<?php echo site_url('Suppliers/ajax_update')?>";
		}
		
		$.ajax({
		url : url,
		type: "POST",
		data: $form.serialize(),
		dataType: "JSON",
		success: function(data){
			$('#modal_form_Suppliers').modal('hide');
			Supplierslist();

			if (save_method == 'add') {
				toastr.success('Successfully saved new Supplier');
			} else {
				toastr.success('Successfully updated Supplier');
			}
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error adding / update data');
		}
	});
		
      return false;
    },
});

function save_Suppliers(){
	var url;
	if(save_method == 'add'){
		url = "<?php echo site_url('Suppliers/ajax_add')?>";
	}else{
		url = "<?php echo site_url('Suppliers/ajax_update')?>";
	}
	$.ajax({
		url : url,
		type: "POST",
		data: $('#form_Suppliers').serialize(),
		dataType: "JSON",
		success: function(data){
			//if success close modal and reload ajax table
			$('#modal_form_Suppliers').modal('hide');
			Supplierslist();
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error adding / update data');
		}
	});
}

function delete_Suppliers(id){
	if(confirm('Are you sure delete this data?')){
		// ajax delete data to database
		$.ajax({
			url : "<?php echo site_url('Suppliers/ajax_delete')?>/"+id,
			type: "POST",
			dataType: "JSON",
			success: function(data){
				//if success reload ajax table
				$('#modal_form_Suppliers').modal('hide');
				Supplierslist();
				toastr.success('Successfully deleted Supplier');
			}, error: function (jqXHR, textStatus, errorThrown){
				alert('Error adding / update data');
			}
		});
	}
}

function view_Suppliers(id){
	save_method = 'update';
	/*** Ajax Load data from ajax ***/
	$.ajax({
		url : "<?php echo site_url('Suppliers/ajax_edit/')?>/" + id,
		type: "GET",
		dataType: "JSON",
		success: function(data){         
			window.location.replace("<?php echo site_url('Suppliersdt?id=')?>"+data.id);
		}, error: function (jqXHR, textStatus, errorThrown){
			alert('Error get data from ajax');
		}
	});
}   

function printlist_Suppliers(){
	var query = $('#sql-parsed').val();
	if (query == "") {
		window.open("<?php echo site_url('printlist_controller?id=')?>" + "all");
	}else{
		window.open("<?php echo site_url('printlist_controller?')?>" + encodeURIComponent(query));
	}
}

function Suppliers_create_query_builder(){
	var rules_basic = {
		condition: 'AND',
		rules: [{
			"id": "supplier_name"
		}]
	};

	$('#builder').queryBuilder({
		plugins: ['bt-tooltip-errors'],
		filters: [
			{id: 'category',label: 'Category',type: 'string'},
			{id: 'class',label: 'Class',type: 'string'},
			{id: 'supplier_name',label: 'Supplier Name',type: 'string'},
			{id: 'contactperson',label: 'Contactperson',type: 'string'},
			{id: 'telno',label: 'Telno',type: 'string'},
			{id: 'fax',label: 'Fax',type: 'string'},
			{id: 'mobileno',label: 'Mobileno',type: 'string'},
			{id: 'city',label: 'City',type: 'string'},
			{id: 'address',label: 'Address',type: 'string'},
			{id: 'email',label: 'Email',type: 'string'},
		], rules: rules_basic
		});

		/*** reset builder ***/
		$('.reset').on('click', function () {
			$('#builder').queryBuilder('reset');
			$(".json-parsed").empty();
			$(".sql-parsed").empty();
			Suppliers_reset_table_querybuilder();
		});

		/*** get rules & SQL ***/
		$('.parse-sql').on('click', function () {
			/*** SQL ***/
			var resSql = $('#builder').queryBuilder('getSQL', false);
			$(".sql-parsed").html(resSql.sql);
			Suppliers_load_table_querybuilder();
		});
}

