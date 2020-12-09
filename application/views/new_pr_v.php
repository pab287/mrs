<div class="page-content-wrapper">
	<div class="page-content">
	<div class="page-bar"></div><!--START CONTENT HERE -JC -->
	<div class="clearfix"></div>
	<section class="content-header">
	  <h3>Purchase Request - New</h3>
	  <ol class="breadcrumb">
		<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
		<li class="active">Purchase Request - New</li>
	  </ol>
	  <div class="content-notification"></div>
	</section>
	<section class="content">
		<div class="row" id="page-add-pr">
		<div class="col-md-12">
		<div class="portlet light bordered">
			<div class="portlet-body">
			<div class="row">
				<div class="col-md-3">
					<div class="portlet box blue">
						<div class="portlet-title">
							<div class="caption">Purchase Request Form</div>
							<div class="tools"></div>
						</div>
						<div class="portlet-body">
						<div class="form-body">
						<form id="frmSearch">
							<div class="form-group">
								<label>Supplier</label>
								<select name="supplier_name"  class="form-control" id="supplier" style="width:100%;">
								<option value="" selected disabled>Select a supplier</option>
								<?php if($suppliers): foreach($suppliers as $row) {
									if($row->supplier_name!=null){
										echo '<option value="'.$row->supplier_name.'">'.$row->supplier_name.'</option>'; 
									} 
								} endif; ?> 
								</select>
							</div>
							<div class="form-group">
								<label>Company</label>
								<select name="company"  class="form-control" id="company" style="width:100%;">
								<option value="" selected disabled>Select a company</option>
								<?php if($project): foreach($project as $row) {
									echo '<option value="'.$row->code.'">'.$row->desc.'</option>';
								} endif; ?>
								</select>
							</div>
						</form>
							<div class="form-group">
								<button type="button" class="btn green-jungle pull-left" onclick="search_item()"><i class="fa fa-search"></i> Search</button>
								<div class="clearfix"></div>
							</div>
						</div>
						</div>
					</div>
				</div>
				<div class="col-md-9">
					<div class="portlet box red">
						<div class="portlet-title">
							<div class="caption">
								<i class="fa fa-picture"></i>Items</div>
							<div class="tools"></div>
						</div>
						<div class="portlet-body">
						<div class="table-scrollable">
							  <table id="table1" class="table table-striped table-bordered table-hover" 
								data-toolbar="#tool-bar" 
								data-search="true" 
								data-mobile-responsive="true"
								data-check-on-init="true"
								data-row-style="rowStyle">
							  <thead>
								<tr>
								 <!--  <th data-field="code">Stock Code</th> -->
								 <th data-field="ck" class="hidden">itemsupplier id</th>
								 <th data-field="state" data-checkbox="true"></th>
								  <th data-field="sc" data-width="140px">Stock Code</th>
								  <th data-field="desc" data-width="420px">Description</th>
								  <th data-field="section">Project</th>
								  <th data-field="loc">Location</th>
								  <th data-field="qty">QTY</th>
								  <th data-field="uom">UOM</th>
								  <th data-field="pr" data-align="right" data-halign="right">Price</th>
								  <th data-field="tt" data-align="right" data-halign="right">Total</th>
								  <!-- <th data-field="action" style="width:100px;">Action</th> -->
								</tr>
							  </thead>
								<tbody></tbody>
								<tfoot>
									<tr>
										<td colspan="8">Row Count: [ <span id="total_records">0</span> ]</td>
									</tr>
								</tfoot>
							</table>
						</div>
						</div>
					</div>
				</div>
			</div>
			</div>
		</div>
		</div>
		</div>
	</section>
	<script type="text/javascript">
		var item = [];
        var pdf_id;
		var images = [];
		var clearBootstrapTable = function(){
			var ax = new Array();
			$('#table1').bootstrapTable({ data: ax });
			$('#table1').bootstrapTable('load',ax);
			$('#table1').bootstrapTable('hideColumn', 'ck');
			
			var btTable = $(".bootstrap-table");
			var btToolbar = btTable.find(".fixed-table-toolbar .bars.pull-left");
			btToolbar.empty();
			
			$("#supplier").val("").change();
			$("#company").val("").change();
		}
              $(document).ready(function() {   
				var ax = new Array();
				$('#table1').bootstrapTable({ data: ax });
				$('#table1').bootstrapTable('load',ax);
				$('#table1').bootstrapTable('hideColumn', 'ck');
                //$("#table1").bootstrapTable();
                $("#table2").bootstrapTable();
                supplier();
                $("#company").select2();
                $("#supplier").select2();
                $("#term").select2();
                //$('#pre-selected-options').multiSelect()
				uploads();
              });
            function search_item(){
				var _supplier = $("#supplier").val();
				var _company = $("#company").val();
				
				
				if((typeof _supplier !== "undefined" && typeof _company !== "undefined") && (_supplier && _company)){
					$.ajax({
						url: "<?php echo site_url("add_supplier/get_suppliers"); ?>",
						type: "post",
						dataType: "json",
						data: { supplier: _supplier, project: _company },
						beforeSend: function(){
							$("#btnSendEmail").attr("disabled", true);
						},
						success: function(json){
							if(json.response){
								var jsonData = json.data;
								
								$('#table1').bootstrapTable({ data: jsonData });
								$('#table1').bootstrapTable('load', jsonData);
								$('#table1').bootstrapTable('hideColumn', 'ck');
								$("#btnSendEmail").attr("disabled", false);
								
								var btTable = $(".bootstrap-table");
								var btToolbar = btTable.find(".fixed-table-toolbar .bars.pull-left");
								
								var footerRecords = btTable.find("table#table1 tfoot span#total_records");
								footerRecords.empty().text(jsonData.length);
								
								var _htmlButton = '<button type="button" id="btnCreateNewPR" class="btn btn-primary" onclick="triggerModalConfirmation()"><i class="fa fa-save"></i> CREATE PR</button>';
								btToolbar.empty().append(_htmlButton);
							}else{
								$('#table1').bootstrapTable({ data: json.data });
								$('#table1').bootstrapTable('load', json.data);
								$('#table1').bootstrapTable('hideColumn', 'ck');
								
								var btTable = $(".bootstrap-table");
								var btToolbar = btTable.find(".fixed-table-toolbar .bars.pull-left");
								btToolbar.empty();
								var footerRecords = btTable.find("table#table1 tfoot span#total_records");
								footerRecords.empty().text("0");
								
								toastr.warning('No Search Data Found!','Search');
							}
						}
					});
				}else{
					if(!_supplier && !_company){ toastr.error('Check all field(s) on your search parameter!','Error Search'); }
					else if(!_supplier){ toastr.error('Check `supplier` field on your search parameter!','Error Search - Supplier'); }
					else if(!_company){ toastr.error('Check `company` field on your search parameter!','Error Search - Company'); }
				}
			}
			
            function search_item__old(){
              if($("#supplier").val()!=""&&$("#company").val()!=null){
                  $.ajax({
                  url: "<?php echo site_url('Add_supplier/get_suppliers')?>",
                  type: "POST",
                  data:{ supplier: $("#supplier").val(), project: $("#company").val() },
                  dataType: "JSON",
                  success: function(data){
                    $("#btnSendEmail").attr("disabled", false);
                      var a = new Array();
                      for (x = 0; x < data.data.length; x++) {
                        a[x] = {
                          "sc": data.data[x][0],
                          "desc": data.data[x][1],
                          "section": data.data[x][2],
                          "loc": data.data[x][3],
                          "qty": data.data[x][4],
                          "uom": data.data[x][5],
                          "pr": data.data[x][6],
                          "tt": data.data[x][7],
                          "action": data.data[x][8],
                          "ck": data.data[x][9],
                          "mid": data.data[x][10],
                        };
                      }
                      
                        $('#table1').bootstrapTable({ data: a });
                        $('#table1').bootstrapTable('load',a);
                        $('#table1').bootstrapTable('hideColumn', 'ck');
                  }
                  ,
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                  }
                });
                  }else{
                  toastr.error('Check Empty Fields!','Message:');
                  }
                
             }

              function suppliersonly()
            {
                 
              //alert($("#pre-selected-options").val());
              if($("#supplier").val()!="")
              {
                  $.ajax({
                  url: "<?php echo site_url('Add_supplier/get_suppliers2')?>",
                  type: "POST",
                  data:{
                    supplier: $("#supplier").val(),
                    project: $("#company").val(),
                  },
                  dataType: "JSON",
                  success: function(data)
                  {
                    $("#btnSendEmail").attr("disabled",false);
                      var a = new Array();
                      for (x = 0; x < data.data.length; x++) {
                        a[x] = {
                          "sc": data.data[x][0],
                          "desc": data.data[x][1],
                          "section": data.data[x][2],
                          "loc": data.data[x][3],
                          "qty": data.data[x][4],
                          "uom": data.data[x][5],
                          "pr": data.data[x][6],
                          "tt": data.data[x][7],
                          "action": data.data[x][8],
                          "ck": data.data[x][9],
                          "mid": data.data[x][10],
                        };
                      }
                      
                        $('#table1').bootstrapTable({ data: a });
                        $('#table1').bootstrapTable('load',a);
                        $('#table1').bootstrapTable('hideColumn', 'ck');
                  }
                  ,
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                  }
                });
                  }else{
                  toastr.error('Check Empty Fields!','Message:');
                  }
                
             }

                function projectonly()
            {
                 
              //alert($("#pre-selected-options").val());
              if($("#company").val()!="")
              {
                  $.ajax({
                  url: "<?php echo site_url('Add_supplier/get_suppliers3')?>",
                  type: "POST",
                  data:{
                    supplier: $("#supplier").val(),
                    project: $("#company").val(),
                  },
                  dataType: "JSON",
                  success: function(data)
                  {
                    $("#btnSendEmail").attr("disabled",false);
                      var a = new Array();
                      for (x = 0; x < data.data.length; x++) {
                        a[x] = {
                          "sc": data.data[x][0],
                          "desc": data.data[x][1],
                          "section": data.data[x][2],
                          "loc": data.data[x][3],
                          "qty": data.data[x][4],
                          "uom": data.data[x][5],
                          "pr": data.data[x][6],
                          "tt": data.data[x][7],
                          "action": data.data[x][8],
                          "ck": data.data[x][9],
                          "mid": data.data[x][10],
                        };
                      }
                      
                        $('#table1').bootstrapTable({ data: a });
                        $('#table1').bootstrapTable('load',a);
                        $('#table1').bootstrapTable('hideColumn', 'ck');
                  }
                  ,
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                  }
                });
                  }else{
                  toastr.error('Check Empty Fields!','Message:');
                  }
                
             }

             function close_req() {
               location = "<?php echo site_url('Dashboard')?>";
             }

            function supplier()
            {
              $("#supplier").autocomplete({
                      source: function(request, response) {
                          $.ajax({
                              url: "<?php echo site_url('Suppliers/search_supplier2')?>",
                              data: {
                                  term: $("#supplier").val()
                              },
                              dataType: "json",
                              type: "POST",
                              success: function(data) {
                               /*   var terms;
                                  var address;
                                  var cp;
                                  var sn;*/
                                    var resp = $.map(data, function(obj) { 
                                           // console.log(obj);   
                                            address= obj.address;
                                            cp = obj.contactperson;
                                            sn = obj.supplier_name;
                                            return obj.supplier_name;
                                    });

                                  var resp2 = $.map(data, function(obj2) { 
                                          
                                         

                                          /*address= obj.address;
                                          cp = obj.contactperson;
                                          sn = obj.supplier_name;*/
                                          return [obj2.supplier_name, obj2.contactperson];
                                  });

                                  response(resp.slice(0, 5));
                                  $( "#supplier" ).focusout(function() {                                    
                                      //$("#terms").val(terms);
                                      $("#contactperson").val(resp2.sn);
                                      console.log(resp2);
                                  });
                              }
                          });
                      },
                      minLength: 2
                  });
            }

            function select_item (id,supplier){
				var b = new Array();
				item.push({a:id,b:supplier});

				var getitem = [];
				var getitem2 = [];
				var getitem3 = new Array(); 

				for (y= 0; y < item.length; y++){
					$.ajax({
                          url: "<?php echo site_url('Add_supplier/ajax_edit')?>/"+item[y]['a'],
                          type: "POST",
                          dataType: "JSON",
                          success: function(data)
                          {
                            getitem.push(data);
                              var a = new Array();
                              /*for (x = 0; x < item.length; x++) 
                              {*/
                                  if(supplier=='s1')
                                  {
                                    
                                    var total = parseFloat(data.s1amount) * parseFloat(data.s1qty);
                                /*getitem.push({ "sc": 'stockcodea',
                                        "desc": data.s1item,
                                        "loc": 'location',
                                        "qty": data.s1qty,
                                        "uom": data.s1uom,
                                        "pr": data.s1amount,
                                        "tt": total,
                                        "action": 'action',});*/

                                    a[x] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s1item,
                                        "loc": 'location',
                                        "qty": data.s1qty,
                                        "uom": data.s1uom,
                                        "pr": data.s1amount,
                                        "tt": total,
                                        "action": 'action',
                                      };

                                       getitem2[y] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s1item,
                                        "loc": 'location',
                                        "qty": data.s1qty,
                                        "uom": data.s1uom,
                                        "pr": data.s1amount,
                                        "tt": total,
                                        "action": 'action',
                                      };
                                     //item = [];
                                  }

                                  if(supplier=='s2')
                                  {
                                    var total = parseFloat(data.s2amount) * parseFloat(data.s2qty);
                                    a[x] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s2item,
                                        "loc": 'location',
                                        "qty": data.s2qty,
                                        "uom": data.s2uom,
                                        "pr": data.s2amount,
                                        "tt": total,
                                        "action": 'action',
                                      };

                     /*    getitem.push({ "sc": 'stockcodea',
                                        "desc": data.s2item,
                                        "loc": 'location',
                                        "qty": data.s2qty,
                                        "uom": data.s2uom,
                                        "pr": data.s2amount,
                                        "tt": total,
                                        "action": 'action',});*/

                                               getitem2[y] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s1item,
                                        "loc": 'location',
                                        "qty": data.s1qty,
                                        "uom": data.s1uom,
                                        "pr": data.s1amount,
                                        "tt": total,
                                        "action": 'action',
                                      };
                                      //item = [];
                                  }

                                  if(supplier=='s3')
                                  {
                                    alert(3);
                                    var total = parseFloat(data.s3amount) * parseFloat(data.s3qty);
                                    a[x] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s31item,
                                        "loc": 'location',
                                        "qty": data.s3qty,
                                        "uom": data.s3uom,
                                        "pr": data.s3amount,
                                        "tt": total,
                                        "action": 'action',
                                      };
                                  }

                                  if(supplier=='s4')
                                  {
                                    alert(4);
                                    var total = parseFloat(data.s4amount) * parseFloat(data.s1qty);
                                    a[x] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s1item,
                                        "loc": 'location',
                                        "qty": data.s4qty,
                                        "uom": data.s4uom,
                                        "pr": data.s4amount,
                                        "tt": total,
                                        "action": 'action',
                                      };
                                  }

                                  if(supplier=='s5')
                                  {
                                    alert(5);
                                    var total = parseFloat(data.s5amount) * parseFloat(data.s5qty);
                                    a[x] = {
                                        "sc": 'stockcodea',
                                        "desc": data.s5item,
                                        "loc": 'location',
                                        "qty": data.s5qty,
                                        "uom": data.s5uom,
                                        "pr": data.s5amount,
                                        "tt": total,
                                        "action": 'action',
                                      };
                                  }

                                //  getitem = [];
                              //}

                          //    console.log(getitem);
                              
                                   
                          }
                          ,
                          error: function(jqXHR, textStatus, errorThrown) {
                            alert('Error adding / update data');
                          }
                        });                        
                                          
                }
  //console.log(getitem2);
	$.each(getitem, function( index, value ) { alert(index); });
 // alert(getitem.length);
	for(x = 0; x <= getitem.length; x++) { console.log(getitem); }
                 for (z= 0; z <=getitem.length; z++){
                  //alert(1);
                 //console.log(getitem);
                  //alert(1);
                    b[z] = {
                       //   "sc": getitem,
                       /*   "desc": getitem[z]["desc"],
                          "loc": getitem[z]["loc"],
                          "qty": getitem[z]["qty"],
                          "uom": data.data[z]["uom"],
                          "pr": getitem[z]["pr"],
                          "tt": getitem[z]["tt"],
                          "action": getitem[z]["action"],*/
                        };
                }
                $('#table2').bootstrapTable({ data: b });
                $('#table2').bootstrapTable('load',b);                       

            }

            function check() {
              console.log(item);
            }

             function supplier_filter() {

    $.ajax({
              url: "<?php echo site_url('Suppliers/ajax_edit')?>/"+$("#supplier").val(),
              type: "POST",
              dataType: "JSON",
              success: function(data) {

                             
                         $("#supplier_id").val(data.id);
                         $("#contactperson").val(data.contactperson); 
                         $("#address").val(data.address);  
                         $("#contactno").val(data.telno);  
              },
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });

 }

function addmultiple(send_email=false){
  var pr_note = "", qne_pr = "";
  var modalConfirm = $("#modalConfimation");
  if(typeof modalConfirm !== "undefined"){
    var _tempText = modalConfirm.find("textarea#pr_note");
    var _tempQnePr = modalConfirm.find("#qne_prno");
    if(typeof _tempText !== "undefined"){
      if(typeof _tempQnePr !== "undefined"){ qne_pr = _tempQnePr.val(); }
      pr_note = _tempText.val();
      modalConfirm.modal("hide");
    }
  }

	if(returnthisitems()==true){
		var tableSelected = $('#table1').bootstrapTable('getSelections');
		var _formData = $("#frmSearch").serializeArray();
		
		var _ndata = {};
		for(var $i=0; $i<_formData.length; $i++){
			_ndata[_formData[$i].name] = _formData[$i].value;
		}
    if(pr_note){ _ndata.remarks = pr_note; }
    if(qne_pr){ _ndata.qne_prno = qne_pr; }

		$.ajax({
			url: "<?php echo site_url('add_supplier/ajax_add'); ?>",
			type: "post",
			dataType: "json",
			data: { selected_items: tableSelected, form_content: _ndata },
			success: function(json){
				if(json.response){
					if(send_email && json.pr_id && json.pr_no){
						sendmail(json.pr_id, json.pr_no); 
					}else{
            clearBootstrapTable();
            toastr.success('Purchase Request has been saved.','Add Purchase Request');
          }
				}
				
				/*** var _toastError = json.message.error;
				var _toastSuccess = json.message.success;
				
				if(typeof _toastSuccess !== "undefined" && _toastSuccess.length > 0){
					for(var i=0; i<_toastSuccess.length; i++){
						toastr.success("Add PR", _toastSuccess[i]);
					}
				}
				
				if(typeof _toastError !== "undefined" && _toastError.length > 0){
					for(var i=0; i<_toastError.length; i++){
						toastr.error("Add PR", _toastError[i]);
					}
				} ***/
			}
		});
	}else{
		toastr.error('No selected item(s)!','Add PR');
	}
}
		   
function addmultiple_old()
           {

if(requiredFields()!="empty")
{

// alert(returnthisitems());

 if(returnthisitems()==true)
 {
 // alert('SAVE');  
    var t = [];
              var tbl = $('#table1').bootstrapTable('getSelections');             
                  //   console.log(tbl);

              $.each( tbl, function( key, value ) {
                console.log(value);
                t.push(value.ck);
        
                });  
                var data = $('#form_items').serializeArray();
                $('#form_Domain').serialize()
                  data.push({ name: 'arr', value:t });
                  data.push({ name: 'attachment', value:images });

              $.ajax({
                                 url: "<?php echo site_url('Add_supplier/ajax_add')?>/" ,
                                 type: "POST",
                                 data:data,
                                 dataType: "JSON",
                                 success: function(data) {
 
toastr.success('PR Saved!','Message:');
pdf_id = data.id; 
//dlPdf();
$("#btnSendEmail2").attr("disabled",false);
$("#btnPdf").attr("disabled",false);
                                 if(data.email == false)
                                 {
                                  $("#modal_form_loading").modal('hide');
                                    $("#btnPdf").attr("disabled",false);
                                 }

                                 },
                                 error: function(jqXHR, textStatus, errorThrown) {
                                     alert('Error get data from ajax');
                                 }
                             });
            }
            if (returnthisitems()==false){
  toastr.error('No items selected!','Message:');
            }
 }else{
   toastr.error('Check Fields!','Message:');
 }


            
          
           }


           function requiredFields()
              {
                 var supplier_id = $("#supplier_id").val();
                 var company = $("#company").val();
                 if (supplier_id == null ||  company == null )
                 {                 
                    return "empty";                  
                 } else {
                    return true;
                 }
              }

              function dlPdf() {
                
                location = "<?php echo site_url('Add_supplier/ajax_send_email_pdf')?>/"+pdf_id;

                /*$.ajax({
                  url: "<?php echo site_url('Add_supplier/ajax_send_email_pdf')?>/"+pdf_id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {

                                 
                            
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });*/
              }


              function uploads() {

     var str = "<?php echo base_url();?>";
     var url = str + 'server/php/';
     $('#attachmentx').fileupload({
             url: url,
             dataType: 'json',
             done: function(e, data) {


                 $.each(data.result.files, function(key, value) {
                 // string = value.name.replace(/[^a-zA-Z0-9]/g, '');

                //  alert(string);
                     images.push(value.name);
                 });

             },
             progressall: function(e, data) {}
         }).prop('disabled', !$.support.fileInput)
         .parent().addClass($.support.fileInput ? undefined : 'disabled');
 }

 function sendmail(prId, prNo) {
	$.ajax({
		url: "<?php echo site_url('add_supplier/ajax_send_email'); ?>",
		type: "POST",
		dataType: "JSON",
		data:{ id: prId, pr_no: prNo },
		beforeSend: function(){ startPbLoader(); },
		success: function(json) {
			clearBootstrapTable();
			endPbLoader();
			if(json.response){ toastr.success('Email has been sent successfully.','Add PR - Email'); }
			else{ toastr.error('Error sending email.','Add PR - Email'); }
		},
		error: function(jqXHR, textStatus, errorThrown) {
      if(errorThrown){
				toastr.error(errorThrown, 'Error adding Items / update data');				
			}
		}});
 }
 
 function sendmail_old() {
  $("#modal_form_loading").modal('show');
	$.ajax({
		url: "<?php echo site_url('Add_supplier/ajax_send_email')?>/"+pdf_id,
		type: "POST",
		dataType: "JSON",
		data:{ attachment: images },
		success: function(data) {
			$("#modal_form_loading").modal('hide');     
			toastr.success('Email has been sent successfully.','Add PR - Email');
		},
		error: function(jqXHR, textStatus, errorThrown) {
		alert('Error adding Items / update data');
		}
		});
 }

function returnthisitems(){
	var tbl = $('#table1').bootstrapTable('getSelections');   
	var arr2 = [];
	var counter = 1;
	$('#table1 :input:checkbox').each(function(index, element) 
	{
		if(index!=0)
		{
		  var checkbox = this.checked;
		  if(this.checked==0)
		  {
			  counter = 1;
			  event.preventDefault();
		  }else{
			counter = 0;
			return false;
		  }
		}
	});
	if(counter==0){ return true; }
	else{ return  false; }
}

var triggerModalConfirmation = function(){
  if(returnthisitems()==true){
    var modalConfirm = $("#modalConfimation");

    if(typeof modalConfirm !== "undefined"){
      var _tempText = modalConfirm.find("textarea#pr_note");
      if(typeof _tempText !== "undefined"){
        _tempText.val('');
      }
      modalConfirm.modal("show");
    }
  }else{
    toastr.error("Please check the item(s) for creating new purchase request", "New Purchase Request", 5000);
  }
}

</script>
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

<div class="modal fade" id="modalConfimation" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog"> 
	<div class="modal-content">
	  <div class="modal-header">
		<h3 class="modal-title">New Purchase Request - <small>Confirmation</small></h3>
	  </div>
	  <div class="modal-body">
      <div class="row">
        <div class="col-12 col-md-12">
            <div class="form-group">
                <label>QNE PR #</label>
                <input type="text" id="qne_prno" class="form-control" maxlength="20" size="20" name="qne_prno" />
            </div>
            <div class="form-group">
                <label>Note :</label>
                <textarea id="pr_note" class="form-control" rows="5" style="resize: vertical; min-height: 110px;" placeholder="Optional"></textarea>
            </div>
        </div>
    </div>
	  </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-primary btn-submit btnSubmitNewPurchaseRequest" onclick="addmultiple(true)">Save and Send</button>
      <button type="button" class="btn green-jungle btn-submit btnNewPurchaseRequest" onclick="addmultiple(false)">Save</button>
      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
  </div>
	</div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<style>
div#page-add-pr { margin-top: 15px; }
button#btnSendEmail { margin-right: 2.5px; }
.bars.pull-left { width: auto; height: auto; }
.custom-content { padding: 5px; }
.custom-content p:first-child { font-weight: bold; }
.custom-content p { margin: 0; font-size: 12px; line-height: 16px; }
</style>