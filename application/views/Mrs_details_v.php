<style type="text/css">
   .glyphicon-refresh-animate {
   -animation: spin .7s infinite linear;
   -webkit-animation: spin2 .7s infinite linear;
   }
   @-webkit-keyframes spin2 {
   from { -webkit-transform: rotate(0deg);}
   to { -webkit-transform: rotate(360deg);}
   }
   @keyframes spin {
   from { transform: scale(1) rotate(0deg);}
   to { transform: scale(1) rotate(360deg);}
   }


  .disabled_href {
       pointer-events: none;
       cursor: default;
    } 

.ui-autocomplete {
  position: absolute;
  top: 0;
  left: 0;
  z-index: 1510 !important;
  float: left;
  display: none;
  min-width: 160px;
  width: 160px;
  padding: 4px 0;
  margin: 2px 0 0 0;
  list-style: none;
  background-color: #ffffff;
  border-color: #ccc;
  border-color: rgba(0, 0, 0, 0.2);
  border-style: solid;
  border-width: 1px;
  -webkit-border-radius: 2px;
  -moz-border-radius: 2px;
  border-radius: 2px;
  -webkit-box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
  -moz-box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
  -webkit-background-clip: padding-box;
  -moz-background-clip: padding;
  background-clip: padding-box;
  *border-right-width: 2px;
  *border-bottom-width: 2px;
}
 .error {
    border: 1px solid #f00000;
  }


</style>
<div class="content-wrapper">

    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <div class="box-tools pull-right">
                   
                </div>
                <div class="box-body">
                    <div class="modal-body form">
                        <form action="" id="form_items" class="form-horizontal">
                            <div class="form-horizontal">
                                <fieldset>
                                    <div class="form-group">
                                        <div class="row text-center">
                                            <!-- <div class="col-md-3">
                                                <label class="control-label col-md-5"><small>Date Receieve:</small>
                                                </label>
                                                <div class="form-group" id="date_received1">
                                                    <div class="input-group date col-sm-6 dt_rcv">
                                                        <input type="text" class="form-control" name="date_received" id="date_received" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <label class="control-label col-md-1"><small>Control No:</small>
                                            </label>
                                             <div class="col-md-2 mrs_no">
                                                <input type="text" class="form-control" name="mrs_no" placeholder="" id="mrs_no" maxlength="150" />
                                            </div> 

                                            <label class="control-label col-md-2"><small>Request Slip #:</small>
                                            </label>
                                             <div class="col-md-2 mrs_controlno">
                                                <input type="text" class="form-control" name="mrs_controlno" placeholder="" id="mrs_controlno" maxlength="150" />
                                            </div> 

                                            <label class="control-label col-md-1 form-inline"><small>Requested By: <font color="red">*</font></small>
                                            </label>
                                            <div class="col-md-3 employee">
                                                <select name="employee" class="form-control" id="employee">
                                                    <option selected disabled>Select Employee</option>
                                                    <?php foreach($employee as $row)
                                                    {   ($row->employee_status=="Active" ? print('<option value="'.$row->id.'">'.$row->employee_name.'</option>'):''); 
                                                        
                                                    } ?>
                                                    <option value="other">Other</option>
                                                </select>
                                                <input type="hidden" id="emp_val" name="emp_val">
                                                <input type="text" id="other_employee" class="form-control hidden" name="other_employee">
                                            </div>


                                           <!--  <div class="col-md-3">
                                                <div class="form-group" id="date_requested1">
                                                    <label class="control-label col-md-5"><small>Date Requested:</small>
                                                    </label>
                                                    <div class="input-group date col-sm-6 dt_rqt">
                                                        <input type="text" class="form-control" name="date_requested" id="date_requested" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                                </div>
                                            </div> 

                                            <div class="col-md-3">
                                                <div class="form-group" id="date_needed1">
                                                    <label class="control-label col-md-3"><small>Date Needed:</small>
                                                    </label>
                                                    <div class="input-group date col-sm-6 dt_ndd">
                                                        <input type="text" class="form-control" name="date_needed2" id="date_needed2" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                                </div>
                                            </div>  -->
                                        </div>
                                    </div>


                                    <div class="form-group hidden" id="date_encoded">
                                        <label class="control-label">Date Encoded:</label>
                                        <div class="input-group  col-sm-6">
                                            <input type="text" class="form-control" name="date_encoded"/>
                                            <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                        </div>
                                    </div>
                                    <input type="hidden" class="form-control" placeholder="" name="dep_code" id="dep_code" maxlength="150">
                                    <input type="hidden" class="form-control" placeholder="" name="domain_code" id="domain_code" maxlength="150">

                                    <!-- <legend></legend> -->


                                    <legend><small><span class="label label-info">Material Request Information</span></small>
                                    </legend>
                                    <div class="form-group">
                                        <div class="row text-center">
                                            <!-- <label class="control-label col-md-1 form-inline"><small>Requested By:</small>
                                            </label>
                                            <div class="col-md-3 employee">
                                                <select name="employee" class="form-control" id="employee">
                                                    <option selected disabled>Select Employee</option>
                                                    <?php foreach($employee as $row)
                                                    {   ($row->employee_status=="Active" ? print('<option value="'.$row->id.'">'.$row->employee_name.'</option>'):''); 
                                                        
                                                    } ?>
                                                </select>
                                                <input type="hidden" id="emp_val" name="emp_val">
                                            </div>
 -->
                                            <!-- <label class="control-label col-md-1 form-inline"><small>Urgent:</small>
                                            </label>
                                            <div class="col-md-3 urgent">
                                                <select name="urgent" class="form-control" id="urgent">
                                                    <option selected value="Not Urgent" >Not Urgent</option>
                                                    <option value="Safety" >Safety</option>
                                                    <option value="Stop Operation" >Stop Operation</option>
                                                    <option value="Last Item" >Last Item</option>
                                                </select>
                                            </div> 

                                            <label class="control-label col-md-1 form-inline"><small>Budgeted:</small>
                                            </label>
                                            <div class="col-md-3 budgeted">
                                                <input type="checkbox" name="isBudgeted" id="isBudgeted">
                                            </div> -->

                                        </div>

                                    </div>

                                    <legend></legend>

                                    <div class="form-group">
                                         

                                            <label class="control-label col-md-1 form-inline"><small>Budgeted:</small>
                                            </label>
                                            <div class="col-md-3 budgeted">
                                                <input type="checkbox" name="isBudgeted" id="isBudgeted">
                                            </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-1"><small>Project: <font color="red">*</font></small></label>
                                        <div class="col-md-3 projectmsg">
                                            <select name="project" class="form-control" id="project" onchange="section_data()">
                                                    <option selected disabled>Select Project </option>
                                                    <?php foreach($project as $row) { echo '<option value="'.$row->code.'">'.$row->desc.'</option>'; } ?>
                                                    <option value="other">Other Project</option>
                                                </select>
                                                <input type="text" name="other_project" id="other_project" class="hidden form-control">
                                        </div>
                                        <label class="control-label col-md-1"><small>Section:<font color="red">*</font></small>
                                        </label>
                                        <div class="row-md-1 col-md-3">
                                        <input type="hidden" id="sec_id">
                                            <select name="sectionx" class="form-control" id="section" onchange="section_change()" data-placeholder="Select Section">
                                            </select>
                                                <input type="text" name="other_section" id="other_section" class="hidden form-control">
                                        </div>
                                        <label class="control-label col-md-1"><small>Delivery Location: <font color="red">*</font></small></label>
                                        <div class="row-md-1 col-md-3">
                                           <select name="deliverylocation" class="form-control" id="deliverylocation">
                                                    <option selected disabled>Select Delivery Location <font color="red">*</font></option>
                                                    <?php foreach($location as $row) { echo '<option value="'.$row->location.'">'.$row->location.'</option>'; } ?>
                                                    <option value="other">Other</option>
                                                </select>
                                        </div>
                                        <div class="row-md-1 col-md-1">
                                                <input type="text" name="del_input" id="del_input" class="form-group hidden">
                                        </div>  
                                    </div>

                                    <div class="form-group text-center">
                                        <div class="row">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                       <!--  <label for="memberInfo_Remarks" class="col-sm-1 control-label"><small>Purpose:</small>
                                        </label>
                                        <div class="col-sm-3 projectmsg" id="purposemsg">
                                            <div class="input-group col-sm-12 col-xs-12">
                                                <select name="purpose" class="form-control" id="purpose">
                                                    <option selected disabled>Select Project</option>
                                                    <?php foreach($purpose as $row) { echo '<option value="'.$row->purpose.'">'.$row->purpose.'</option>'; } ?>
                                                </select>
                                            </div>
                                        </div> -->
                                        <label for="memberInfo_Remarks" class="col-sm-1 control-label"><small>Remarks:</small>
                                        </label>
                                        <div class="col-sm-3">
                                            <div class="input-group col-sm-12 col-xs-12">
                                                <textarea class="form-control" name="remarks" placeholder="" id="remarks" maxlength="500"></textarea>
                                            </div>
                                        </div>
                                        <!--  <label for="memberInfo_Remarks" class="col-sm-1 control-label"><small>PO #:</small>
                                        </label>
                                        <div class="col-sm-3">
                                            <div class="input-group col-sm-12 col-xs-12">
                                                <input type="text" name="ponum" id="ponum" class="form-control" readonly>
                                            </div>
                                        </div> -->
                                        <!-- <div class="form-group" id="date_needed1">
                                                    <label class="control-label col-sm-1"><small>Date Needed:</small>
                                                    </label>
                                                    <div class="input-group date col-sm-3 dt_ndd">
                                                        <input type="text" class="form-control" name="date_needed" id="date_needed" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                                </div> -->
                                    </div>
                                    <!-- <div class="form-group" id="remarksmsg">
                                        <label for="memberInfo_Remarks" class="col-sm-2 control-label"><small>Remarks:</small>
                                        </label>
                                        <div class="col-sm-10">
                                            <div class="input-group col-sm-12 col-xs-12">
                                                <textarea class="form-control" name="remarks" placeholder="" id="remarks" maxlength="500"></textarea>
                                            </div>
                                        </div>
                                    </div> -->


                                    <!-- <div class="form-group" id="dlmsg">
                                        <label class="col-sm-2 control-label"><small>Delivery Location:</small>
                                        </label>
                                        <div class="col-sm-10">
                                            <div class="input-group col-sm-12 col-xs-12">
                                                <textarea class="form-control" name="deliverylocation" placeholder="" id="deliverylocation" maxlength="500"></textarea>                                                 
                                            </div>
                                        </div>
                                    </div> -->

                                    <input type="hidden" name="mrsheadid"  id="mrsheadid">
                            </div>
                            </fieldset>
                    </div>
                    </form>
                </div>
            </div>


            <div class="box-body">
                <a class="btn btn-app bg-green" id="isSaveMrs"> <i class="fa fa-save (alias)" onclick="save_mrshead()"></i> Save </a>
                <a class="btn btn-app bg-light-blue hidden" id="isAddDetails"> <i class="fa fa-barcode" onclick="new_item()"></i> Add Item </a>
                <a class="btn btn-app bg-red hidden" id="isCancel"> <i class="fa fa-barcode" onclick="cancel_request()"></i> Cancel Request</a>
                <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "email_cmd") 
                    {                
                ?>
                  <!--   <button id="compose" onclick="composeEmail();" type="button" class="btn bg-orange btn-app hidden"><span class="glyphicon glyphicon-envelope"></span> Email CMD</button> -->
                <?php
                    }
                  }
                ?>

                <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "show_comment") 
                    {                
                ?>
                   <!--  <button id="btnComment" onclick="openComment()" type="button" class="btn bg-yellow btn-app hidden"><span class="glyphicon glyphicon-th-large"></span> Remarks</button> -->
                <?php
                    }
                  }
                ?>

                
                    <!-- <button id="btnApprovedByFinance" onclick="ApprovedByFinance()" type="button" class="btn bg-maroon btn-app" disabled><span class="glyphicon glyphicon-list-alt"></span> Approved by Finance</button>
              

               
                    <button id="btnApprovedByPurchaser" onclick="ApprovedbyPurchaser()" type="button" class="btn bg-purple btn-app" disabled><span class="glyphicon glyphicon-shopping-cart"></span> Approved by Purchaser</button>
            

                
                    <button id="btnApprovedByHead" onclick="ApprovedbyHead()" type="button" class="btn bg-red btn-app" disabled><span class="glyphicon glyphicon-shopping-cart"></span> Approved by Head</button>
                 -->

                <br>
            </div>

            <div class="table-responsive">
                <table id="table" data-toolbar="#toolbar" class="table table-striped table-bordered" cellspacing="0" width="100%" data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" data-pagination="true" data-id-field="mrsnumber" data-unique-id="id" data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true">
                    <thead>
                        <tr>
                            <th data-field="qty">Qty </th>
                            <th data-field="uom">UOM</th>
                            <!-- <th data-field="item_code">Brand </th> -->
                            <th data-field="desc">Description </th>
                            <th data-field="spec">Specification </th>
                            <th data-field="status">Status </th>
                            <th data-field="action" style="width:125px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
</div>
</div>
</div>
<!--modal-->
<div class="modal fade" id="loadingItems" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-titles"></h4>
            </div>
            <div class="modal-body">
                Loading...
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>

<!-- ###############MODAL FORM LOADING############### -->
<div class="modal fade" id="modal_form_loading" role="dialog">
    <div class="modal-dialog" style="margin-top:15%;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Please wait. Do not refresh or close this page.<br>Sending Email in progress...</h3>
            </div>
            <div class="modal-body form">
                <div class="progress active">
                    <div class="progress-bar progress-bar-primary progress-bar-striped" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/select2/select2.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/switch/css/bootstrap-switch.min.css">
<script src="<?php echo base_url();?>assets/bootstrap/switch/js/bootstrap-switch.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/select2/select2.min.js"></script>

<script type="text/javascript">
 var save_method;
 //for save method string
 var table;
 var tech;
 var update_supplier_canvassed = false;
 var getGlobalItemCode;
 var loadingState = true;
 var awardoncee = false;
 var getMrsDetailId;
 var images = [];
 var other_project = "";
 var section_id;
 $(document).ready(function() {
          $('.colors').attr('disabled','disabled');
                <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "approved_by_finance") 
                    {                
                ?>
                    $("#btnApprovedByFinance").prop("disabled",false);
                <?php
                    }
                  }
                ?>

                <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "request_approved_by_head") 
                    {                
                ?>
                    $("#btnApprovedByHead").prop("disabled",false);
                <?php
                    }
                  }
                ?>


     requiredFields();
     requiredFieldsSupplier();
     $("#isUrgent,#isBudgeted,#isInventory").bootstrapSwitch({
         onText: "Yes",
         offText: "No"
     });
     $('#summernote').summernote(
     {
  height: 150,   //set editable area's height
  codemirror: { // codemirror options
    theme: 'monokai'
  }}
  );
     addNewItem();
     add_supplier();
     expand_item();
     assetFilter();
     $("#item_result").bootstrapTable();
     $("#btnSaveItems").html('Save');
     $('#price').on("keydown", function(event) {
         if (event.shiftKey)
             return false;
         var keyCode = event.which;
         if (!((keyCode > 47 && keyCode < 58) || (keyCode > 95 && keyCode < 106) || keyCode == 08 || keyCode == 110 || keyCode == 190 || keyCode == 46 || keyCode == 37 || keyCode == 38 || keyCode == 39 || keyCode == 40 || (event.keyCode == 65 && (event.ctrlKey === true || event.metaKey === true)))) {
             event.preventDefault();
         }
     });
     uploads();
     uploadImage();
     $("#item1").select2({
         width: "100%"
     });
     $("#item_cat").select2({width:'100%'});
     $("#method_canvas").select2({
         width: "100%"
     });
     $("#itemCategory").select2({
         width: "100%"
     });
     $("#item2").select2({
         width: "55%"
     })
     $("#project").select2({
         width: "100%"
     });
     $("#uom").select2({
         width: "48%"
     });
     $("#purpose_item").select2({
         width: "100%"
     });
     $("#itemSubCategory").select2({
         width: "100%"
     });
     $("#employee").select2({
         width: "100%"
     });
     $("#suppliers").select2({
         width: "100%"
     });
     $("#unit_measure").select2({
         width: "100%"
     });
    $("#section").select2({
         width: "100%"
     });
    $("#deliverylocation").select2({
         width: "100%"
     });
     $("#purpose").select2({
         width: "100%"
     });
     $("#urgent").select2({
         width: "100%"
     });
     $('[name="uomitem"]').select2({ width: "100%"});


                    $('#employee').select2().val(<?php echo $emp_id; ?>).trigger("change");
                    $('#employee').prop('disabled',true);   
                    $("#emp_val").val(<?php echo $emp_id; ?>); 



                <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "is_admin") 
                    {                
                ?>
                   
                    $('#employee').prop('disabled',false);    
                 
                <?php
                    }                 
                ?>
                    

               <?php
                  
                }
                ?>




                $("#deliverylocation").change(function(){
                    
                      $("#del_input").val('');
                    if($("#deliverylocation").val()=="other")
                    {
                      $("#del_input").removeClass('hidden');
                    }else
                    {
                      $("#del_input").addClass('hidden');
                    }
                });

        $("#employee").change(function(){
            $("#emp_val").val($('#employee').val());

              if($("#employee").val()=="other")
              {
                $("#other_employee").removeClass("hidden");
              }else{
                $("#other_employee").addClass("hidden");
              }
        });

        

     /*$("#item1").change(function() {
         var grpCode = $("#item1").val();
         $("#btnSaveItems").html('Loading Items');
         $.ajax({
             url: "<?php echo site_url('Inventoryitems/get_data_by_grp')?>/" + grpCode,
             type: "GET",
             dataType: "JSON",
             success: function(data) {
                 $("#btnSaveItems").html('Save Request');
                 $("#loadingIcon").removeClass("glyphicon-refresh-animate");
                 $("#item2").empty();
                 $('#item2').append($("<option selected disabled>Select Item</option>"));
                 $.each(data, function(key, value) {
                     console.log(value);
                     var data = [{
                             id: value.id,
                             text: value.stockCode + "|" + value.description
                         }
                     ];
                     $("#item2").select2({
                         data: data
                     });
                 });
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
     });*/



        

     $("#employee").change(function() {
         $.ajax({
             url: "<?php echo site_url('Mrsdetails/getEmployeeDetail')?>/" + $("#employee").val(),
             type: "GET",
             dataType: "JSON",
             success: function(data) {
                 console.log(data);
                 $("#dep_code").val(data.department_code);
                 $("#domain_code").val(data.domain_code);
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
     });

     var getUrlParameter = function getUrlParameter(sParam) {
         var sPageURL = decodeURIComponent(window.location.search.substring(1)),
             sURLVariables = sPageURL.split('&'),
             sParameterName,
             i;
         for (i = 0; i < sURLVariables.length; i++) {
             sParameterName = sURLVariables[i].split('=');
             if (sParameterName[0] === sParam) {
                 return sParameterName[1] === undefined ? true : sParameterName[1];
             }
         }
     };

     tech = getUrlParameter('id');
     var CurrentUser = "<?php echo $id; ?>";

     configCalendarControl1();
     displayComment(tech);

     $('#commentField').keypress(function(e) {
         var key = e.which;
         if (key == 13) // the enter key code
         {
             saveComment();
             $("#commentField").val('');
             return false;
         }
     });

     if(tech!=0)
     {
      $("#ponum").prop('readonly',false);
     }

     $("#commentField").val('');
     $('#mrsdetails_id').val(tech);
     $("#last_id").val(tech);
     //NEW TABLE DESIGN    
     if (tech != 0) {
         $('#isAddDetails').removeClass('hidden');
         $('#send_email').removeClass('hidden');
         $('#isCancel').removeClass('hidden');
         $('#compose').removeClass('hidden');
         $('#btnComment').removeClass('hidden');
         $('#btnApprovedByFinance').removeClass('hidden');
         //$('#btnApprovedByPurchaser').removeClass('hidden');
         $.ajax({
             url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
                 var a = new Array();
                 for (x = 0; x < data.data.length; x++) {
                     a[x] = {
                         "qty": data.data[x][0],
                         //"id": data.data[x][1],
                         "uom": data.data[x][1],
                         "item_code": data.data[x][2],
                         "desc": data.data[x][3],
                         "spec": data.data[x][4],
                         "status": data.data[x][5],
                         "action": data.data[x][6],
                     };
                 }
                 $('#table').bootstrapTable({
                     data: a
                 });
                 $('#table').bootstrapTable('hideColumn', 'id');
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
     }

     $("#urgent").change(function(){

          
          if($("#urgent").val()=='Safety'||$("#urgent").val()=='Stop Operation'||$("#urgent").val()=='Last Item')
          {             
            $("#date_needed").prop('readonly',true);
            //$("#date_needed").val('');
          }else
          {
            $("#date_needed").prop('readonly',false);
          }

        });

     //INSERT NEW ROW IN ITEM
     $("#mrsdetailsid").val(tech);
     $("#mrsheadid").val(tech);
     $("#mrsheadidSupp").val(tech);
     ////////////////////////edit mrs head//////////////////////////
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + tech,
         type: "GET",
         dataType: "JSON",
         success: function(data) {
             if (data != null) {

                 $('#mrs_no').val(data.mrsnumber);
                 $("#mrs_no").attr("disabled", true);
                 $('#mrs_controlno').val(data.mrscontrolno);

                 $('#deliverylocation').val(data.delivery_location);
        
                 $('[name="dep_code"]').val(data.department_code).trigger("chosen:updated");
                 $('[name="domain_code"]').val(data.domain_code).trigger("chosen:updated");
                
                 $('#recommendedby').val(data.recommend_by);

                 

               
                  if($("#employee option[value='"+data.prepared_by+"']").length > 0)
                  { 
                     $('#employee').select2().val(data.prepared_by).trigger("change");
                  }else{
                     $('#employee').select2().val("other").trigger("change");
                        $("#other_employee").val(data.prepared_by);
                        $("#other_employee").removeClass('hidden');
                  }

                 if($("#project option[value='"+data.project+"']").length > 0)
                      {
                         $('#project').select2().val(data.project).trigger("change");
                      }else{
                        $('#project').select2().val("other").trigger("change");
                        $("#other_project").val(data.project);
                        $("#other_project").removeClass('hidden');
                      }



                 $('#purpose').select2().val(data.purpose).trigger("change");

                 if($("#deliverylocation option[value='"+data.delivery_location+"']").length > 0)
                  {
                     $('#deliverylocation').select2().val(data.delivery_location).trigger("change");
                  }else{
                     $("#del_input").removeClass('hidden');
                     $("#del_input").val(data.delivery_location);
                  }


                        $("#other_section").val(data.section);
                
                 $('#urgent').select2().val(data.urgent_type).trigger("change");
                  $("#sec_id").val(data.section);
                  
                    section_id = data.section;
                  section_data();

                 if (data.checked_by != null) {
                     $("#isChecked").addClass("hidden");
                     $("#isSaveMrs").addClass("hidden");
                     $("#isAddDetails").addClass("hidden");
                     $("#mrs_controlno").attr("disabled", true);
                     $("#date_requested").data("DateTimePicker").disable();
                     $("#date_needed").data("DateTimePicker").disable();
                 } else {
                     $("#isApproved").addClass("hidden");
                     $("#isCancelled").addClass("hidden");
                 }

                 if(data.status=="CANCELLED"){
                      $("#isCancel").addClass('hidden');
                      $("#isAddDetails").addClass('hidden');
                 }


                <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "approved_by_purchaser") 
                    {                
                ?>
                   if(data.status=="Approved by Head"){
                     $('#btnApprovedByPurchaser').prop('disabled', false);
                 }
                <?php
                    }
                  }
                ?>


                 
                 if (data.isUrgent == 1) {
                     $('#isUrgent').bootstrapSwitch('state', true);
                 } else {
                     $('#isUrgent').bootstrapSwitch('state', false);
                 }
                 if (data.isBudgeted == 1) {
                     $('#isBudgeted').bootstrapSwitch('state', true);
                 } else {
                     $('#isBudgeted').bootstrapSwitch('state', false);
                 }
                 $('#status').val(data.status);
                 $('#purpose').val(data.purpose);
                 $('#remarks').val(data.Remarks);
             } else {
                 $("#mrs_no").attr("disabled", true);
             }
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error get data from ajax');
         }
     });

 });

function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }

 function configCalendarControl1() {
    var d = new Date();
    var y = d.getFullYear();
    var m = d.getMonth()+1;
    var t = d.getDate();
 $(".dt_ndd").datetimepicker({
         format: "MMM DD, YYYY",
         locale: "en",
         allowInputToggle: true,
         disabledDates: [
            new Date(y, m - 1, t),
            new Date(y, m - 1, t+1),
            new Date(y, m - 1, t+2),
            new Date(y, m - 1, t+3),
            new Date(y, m - 1, t+4),
            new Date(y, m - 1, t+5),
            new Date(y, m - 1, t+6),
            //new Date(y, m - 1, t+7),
        ]
     });
var new_date1 = moment(moment(), "MMM DD, YYYY").add('days', 7);
   $("#date_needed").val( new_date1.format("MMM DD, YYYY"));
 }

 function composeEmail() {
     $("#modal_email").modal('show');
 }

 function new_item() {  
    $("#item_tbl").addClass('hidden');
     $("#searchItemBtn").prop('disabled',true);
     $(".item_result").removeClass('hidden');
     $("#requested_qty").val(""); 
     $(".footer-supp").removeClass("hidden");
     $("#description").val("");
     $("#uomitem").val("");
     $("#brand").val("");
     $("#specs").val("");
     save_method = 'add';
     $("#detailDiv :input[type='text']").attr("disabled", false);
     $("#detailDiv :input").attr("disabled", false);
     //$('#detailDiv select').attr("disabled", true);
     $('#modal_form').modal('show');
       //$('.modal-title').text('Add Item');
     $("#supplierDiv").addClass("hidden");
       //$("#btnSaveItems").addClass("hidden");
     $("#purpose_item").val("");
     $("#ponum").val("");
     $("#ponum").attr("readonly",true);
     $("#purpose2").val("");
             $('[name="uomitem"]').select2({width:'100%'}).val("").trigger("change");
             $('[name="item_cat"]').select2({width:'100%'}).val("").trigger("change");
             $('[name="urgent"]').select2({width:'100%'}).val("").trigger("change");
             $('[name="purpose_item"]').select2({width:'100%'}).val("").trigger("change");
 }

 function award_supplier(id)
 {
     if (awardoncee == true) {
         alert("Cancel first the current canvased supplier!");
     } else {
         $.ajax({
             url: "<?php echo site_url('Mrsdetails/ajax_awardSupplier/')?>/" + id,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
                 $.ajax({
                     url: "<?php echo site_url('Mrsdetails/ajax_updateawardSupplier/')?>/" + data.data[0],
                     type: "POST",
                     dataType: "JSON",
                     success: function(data) {
                         alert("Canvased!");
                         console.log(data.data);
                         awardoncee = true;
                         refreshTblSupplier();
                     },
                     error: function(jqXHR, textStatus, errorThrown) {
                         alert('Error adding Items / update data');
                     }
                 });
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error adding Items / update data');
             }
         });
     }

 }

 function edit_supplier(id)
 {
      update_supplier_canvassed = true;
         $.ajax({
             url: "<?php echo site_url('Mrsdetails/ajax_editSupplier/')?>/" + id,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
                $("#suppliers").select2().val(data.supplierid).trigger("change");
                $("#method_canvas").select2().val(data.method).trigger("change");
                $("#supp_brand").val(data.brand);
                $("#price").val(data.Price);
                $("#model").val(data.model);
                $("#supp_rem").val(data.remarks); 
                $("#canvassed_id").val(data.id);
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error adding Items / update data');
             }
         });
     

 }

 function cancel_award_supplier(id) {
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/ajax_awardSupplier/')?>/" + id,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
             console.log(data.data);
             $.ajax({
                 url: "<?php echo site_url('Mrsdetails/ajax_cancelupdateawardSupplier/')?>/" + data.data[0],
                 type: "POST",
                 dataType: "JSON",
                 success: function(data) {
                     alert("Cancelled!");
                     awardoncee = false;
                     refreshTblSupplier();
                 },
                 error: function(jqXHR, textStatus, errorThrown) {
                     alert('Error adding Items / update data');
                 }
             });
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

 function edit_mrs(id) {
     $('#modal_form').modal('hide');
     $(".item_result").addClass('hidden');
     $("#detailDiv :input[type='text']").attr("disabled", false);
     $("#detailDiv :input").attr("disabled", false);
     $(".footer-supp").removeClass("hidden");
     save_method = 'update';
     $("#supplierDiv").addClass("hidden");

     //$(".item_result").removeClass("hidden");
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/ajax_edit/')?>/" + id,
         type: "GET",
         dataType: "JSON",
         success: function(data) {
            $("#searchItemBtn").prop("disabled",true)
            $("#btnSaveItems").prop("disabled",false)
             $("#mrsheadid").val(data.data.id);
             $("#ponum").val(data.data.itempo);
             $("#ponum").attr("readonly",false);
             $("#purpose_item").select2({width:'100%'}).val(data.data.purpose).trigger("change");
             $("#mrssupplierdetailsid").val(data.data.id);
             $("#itemCategory").select2().val(data.data.main_cat).trigger("change");
             $("#itemSubCategory").select2().val(data.data.sub_cat).trigger("change");
             $('[name="uomitem"]').select2({width:'100%'}).val(data.data.uom).trigger("change");
             $('[name="item_cat"]').select2({width:'100%'}).val(data.data.category).trigger("change");
             $("#brand").val(data.data.brand);

             $("#model").val(data.data.model);
             $("#purpose2").val(data.data.itempurpose);

             $('#urgent').select2().val(data.data.urgent).trigger("change");
             $("#mrsdetailsid_item_code").val(data.data.itemcode);
             $('[name="id"]').val(data.data.id);
             $('[name="requested_qty"]').val(data.data.requested_qty);
             //$('e').val(data.data.itemcode);
             $('#loadingItems').modal("hide");
             $('#modal_form').modal("show");

             setTimeout(
                 function() {
                     $("#item2").select2().val(data.item).trigger("change");
              }, 2000);

             $('[name="description"]').val(data.data.description);
             $('[name="specs"]').val(data.data.specs);
             //$('.modal-title').text('Edit Item');
             // Set title to Bootstrap modal title
             $('#Itemtable').bootstrapTable('resetView');
             $.ajax({
                 url: "<?php echo site_url('Mrsdetails/supplier_list/')?>/" + data.data.id,
                 type: "GET",
                 dataType: "JSON",
                 success: function(data) {
                     if (data.supplierId != 0) {
                         $("#add_supplier").addClass("hidden");

                         var a = new Array();
                         var b = new Array();
                         console.log(data.data);
                         var getResult;
                         for (x = 0; x < data.data.length; x++) {
                             b[x] = {
                                 getResult: data.data[x][7]
                             };
                             a[x] = {
                                 "suppliers": data.data[x][0],
                                 "id": data.data[x][1],
                                 "terms": data.data[x][2],
                                 "delivery": data.data[x][3],
                                 "spec": data.data[x][5],
                                 "price": numberWithCommas(data.data[x][6]),
                                 "isawareded": data.data[x][7],
                                 "action": data.data[x][8]
                             };
                         }
                         var added = false;
                         $.map(b, function(elementOfArray, indexInArray) {
                             if (elementOfArray.getResult == "AWARDED") {
                                 console.log(true);
                                 added = true;
                             }
                         });

                         $('#Itemtable').bootstrapTable({
                             data: a
                         });
                         $('#Itemtable').bootstrapTable('load', {
                             data: a
                         });
                         $('#Itemtable').bootstrapTable('hideColumn', 'id');
                     } else {
                         console.log("no dstaa");
                         $("#add_supplier").removeClass("hidden");
                         console.log("no dstaa");
                         $('#Itemtable').bootstrapTable('removeAll');
                     }
                 }
             });
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error get data from ajax');
         }
     });
 }
 //supplier listings
 function recommend_mrs(id) {
     getMrsDetailId = id;
     awardoncee = false;
     $("#showAddItem").addClass("hidden");
     $('#modal_form').modal("hide");
     $("#detailDiv :input").attr("disabled", true);
     $(".footer-supp").addClass("hidden");
     save_method = 'update';
     $("#supplierDiv").removeClass("hidden");
     $("#add_supplier").removeClass("hidden");
     $(".item_result").addClass("hidden");
     //Ajax Load data from ajax
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/ajax_edit/')?>/" + id,
         type: "GET",
         dataType: "JSON",
         success: function(data) {

             console.log(data.data);
             $("#mrsdetailsidCx").val(data.data.id);

             $("#mrsheadid").val(data.data.mrsdetails_id);
             $("#loadingItems").modal('hide');
             $("#mrssupplierdetailsid").val(data.data.mrsdetails_id);
             $("#mrsdetailsid_item_code").val(data.data.itemcode);
             $('[name="id"]').val(data.data.mrsdetails_id);
             $("#ponum").val(data.data.itempo);
             $('[name="requested_qty"]').val(data.data.requested_qty);
             $('[name="description"]').val(data.data.description);
             $('[name="specs"]').val(data.data.asset_specs);
            $('#urgent').select2().val(data.data.urgent).trigger("change");
             $('#itemCategory').select2().val(data.data.main_cat).trigger("change");
             $('#itemSubCategory').select2().val(data.data.sub_cat).trigger("change");
             $('#brand').val(data.data.brand);
             $('#specs').val(data.data.specs);
              $("#purpose2").val(data.data.itempurpose);
             $('[name="uomitem"]').select2().val(data.data.uom).trigger("change");
             $('[name="item_cat"]').select2({width:'100%'}).val(data.data.category).trigger("change");
              $("#purpose_item").select2({width:'100%'}).val(data.data.purpose).trigger("change");
             //$('[name="uomitem"]').val(data.data.uom);
             $('#modal_form').modal('show');
             // show bootstrap modal when complete loaded
             //$('.modal-title').text('Edit Item');
             // Set title to Bootstrap modal title
             $('#Itemtable').bootstrapTable('resetView');
             $("#item1").select2().val(data.itemcode).trigger("change");
             $('#assetItem').val(data.data.itemcode);

           

             setTimeout(
                 function() {
                     $("#item2").select2().val(data.item).trigger("change");
              }, 1000);
             $('#loadingItems').modal("hide");
             $('#modal_form').modal("show");
             $.ajax({
                 url: "<?php echo site_url('Mrsdetails/supplier_list/')?>/" + data.data.id,
                 type: "GET",
                 dataType: "JSON",
                 success: function(data) {
                     if (data.supplierId != 0) {
                         //console.log("yes data");
                         //console.log("ajax0----------------");
                         var a = new Array();
                         var b = new Array();
                         console.log(data.data);
                         var getResult;
                         for (x = 0; x < data.data.length; x++) {
                             b[x] = {
                                 getResult: data.data[x][7]
                          };

                          quotes = '';

                             $.each(data.data[x][9], function(key, value) {
                                 link = decodeURIComponent(value);
                                 if (value != "") {
                                     console.log(value);
                                     quotes += '<a target="_blank" href="<?php echo site_url("server/php/files/")?>/' + link + '">' + value + '</a>' + ",";
                                 }
                             });

                             a[x] = {
                                 "suppliers": data.data[x][0],
                                 "id": data.data[x][1],
                                // "terms": data.data[x][2],
                                // "delivery": data.data[x][3],
                                // "spec": data.data[x][5],
                                 "price": numberWithCommas(data.data[x][6]),
                                 "isawareded": data.data[x][7],
                                 "action": data.data[x][8],
                                 //"qt": data.data[x][10] //quotes//data.data[x][9]//'<a target="_blank" href="<?php echo base_url("server/php/files/")?>/'+data.data[x][9]+'">'+data.data[x][9]+"</a>",                
                                "brand":data.data[x][11],
                                "rem":data.data[x][12],
                                      "model":data.data[x][13],
                             };
                         }
                         var added = false;
                         $.map(b, function(elementOfArray, indexInArray) {
                             if (elementOfArray.getResult == "AWARDED") {
                                 console.log(true);
                                 added = true;
                                 awardoncee = true;
                             }
                         });
                         $('#Itemtable').bootstrapTable({
                             data: a
                         });
                         $('#Itemtable').bootstrapTable('load', {
                             data: a
                         });

                         $('#Itemtable').bootstrapTable('hideColumn', 'id');
                     } //end of if
                     else {
                         console.log("no dstaa");
                         $("#add_supplier").removeClass("hidden");
                         console.log("no dstaa");
                         $('#Itemtable').bootstrapTable('removeAll');
                     } //end of else
                 },
                 error: function(jqXHR, textStatus, errorThrown) {
                    alert("An error Occured!");
                 } //end of success
             });
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error get data from ajax');
         }
     });
 }

 function save() {
     //MRS DETIALS
     var url;
     if (save_method == 'add') {
         url = "<?php echo site_url('Mrsdetails/ajax_addMRSDetails')?>";
     } else {
         url = "<?php echo site_url('Mrsdetails/ajax_update')?>";
     }
     if (requiredFields() != "empty") {
         //ajax adding data to database
         $.ajax({
             url: url,
             type: "POST",
             data: $('#form_detils').serialize(),
             dataType: "JSON",
             success: function(data) {
                 $('#modal_form').modal('hide');
                 $.ajax({
                     url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
                     type: "POST",
                     dataType: "JSON",
                     success: function(data) {
                         var a = new Array();
                         for (x = 0; x < data.data.length; x++) {
                             a[x] = {
                                 "qty": data.data[x][0],
                                 "uom": data.data[x][1],
                                 "item_code": data.data[x][2],
                                 "desc": data.data[x][3],
                                 "spec": data.data[x][4],
                                 "status": data.data[x][5],
                                 "action": data.data[x][6],
                                 "cc": data.data[x][7],
                             };
                         }
                         $('#table').bootstrapTable("load", a);
                        $('#table').bootstrapTable('hideColumn', 'id');


                         $('#table').bootstrapTable({
                             data: a
                         });
                         $('#table').bootstrapTable('load', a);
                     },
                     error: function(jqXHR, textStatus, errorThrown) {
                         alert('Error get data from ajax');
                     }
                 });
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error adding Items / update data');
             }
         });
     } else {
         alert("empty fileds");
     }
 }





 function saveSupplier() {

  var url="";
  if(update_supplier_canvassed==false){
    url = "<?php echo site_url('Mrsdetails/addSupplier/')?>/";
  }else{
     url = "<?php echo site_url('Mrsdetails/updateSupplier/')?>/";
  }
     if (requiredFieldsSupplier() != "empty") {
         $.ajax({
             url: url,
             type: "POST",
             data: $('#canvas_supplier').serialize(),
             dataType: "JSON",
             success: function(data) {
              update_supplier_canvassed = false;
                 $.ajax({
                     url: "<?php echo site_url('Mrsdetails/supplier_list/')?>/" + data.mrsdetailid,
                     type: "GET",
                     dataType: "JSON",
                     success: function(data) {
                         if (data.supplierId != 0) {
                             console.log("yes data");
                             console.log("ajax0----------------");
                             var a = new Array();
                             var b = new Array();
                             console.log(data.data);
                             var getResult;
                             for (x = 0; x < data.data.length; x++) {
                                 b[x] = {
                                     getResult: data.data[x][7]
                                 };
                                 a[x] = {
                                     "suppliers": data.data[x][0],
                                     "id": data.data[x][1],
                                     "terms": data.data[x][2],
                                     "delivery": data.data[x][3],
                                     "desc": data.data[x][4],
                                     "spec": data.data[x][5],
                                     "price": data.data[x][6],
                                     "isawareded": data.data[x][7],
                                     "action": data.data[x][8],
                                     "qt": data.data[x][10],
                                     "brand":data.data[x][11],
                                      "rem":data.data[x][12],
                                      "model":data.data[x][13],
                                 };
                             }
                             /*var added = false;
                             $.map(b, function(elementOfArray, indexInArray) {
                               if (elementOfArray.getResult == "AWARDED") {
                                 console.log(true);
                                 added = true;
                               }
                             }
                                  );
                             if (added == true) {
                               $('#Itemtable').bootstrapTable('hideColumn', 'action');
                             }
                             else {
                               $('#Itemtable').bootstrapTable('showColumn', 'action');
                             }*/

                             $('#Itemtable').bootstrapTable({
                                 data: a
                             });
                             $('#Itemtable').bootstrapTable('load', {
                                 data: a
                             });
                             $('#Itemtable').bootstrapTable('hideColumn', 'id');

                             var notify = $.notify('<strong>Success:</strong> Saved!', {
                                 type: 'success',
                                 allow_dismiss: true
                             });
                             $('#canvas_supplier')[0].reset();

                             $("#method_canvas").val("").trigger("change");
                             $("#suppliers").val("").trigger("change");

                       /*      $.ajax({
             url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
                 var a = new Array();
                 for (x = 0; x < data.data.length; x++) {
                     a[x] = {
                         "qty": data.data[x][0],
                         //"id": data.data[x][1],
                         "uom": data.data[x][1],
                         "item_code": data.data[x][2],
                         "desc": data.data[x][3],
                         "spec": data.data[x][4],
                         "status": data.data[x][5],
                         "action": data.data[x][6],
                     };
                 }
                 console.log(a);
                 $('#table').bootstrapTable({
                     data: a
                 });
                 $('#table').bootstrapTable('hideColumn', 'id');
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
*/


                         } else {
                             console.log("no dstaa");
                             $("#add_supplier").removeClass("hidden");
                             console.log("no dstaa");
                             $('#Itemtable').bootstrapTable('removeAll');
                         }
                     }
                 });
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
     } else {
         alert("empty fileds");
     }
 }

 function delete_mrs(id) {
     BootstrapDialog.show({
         title: 'Delete Item',
         type: 'type-danger',
         message: 'Do you want to delete this item?',
         buttons: [{
             label: '  Yes',
             icon: 'glyphicon glyphicon-ok',
             cssClass: 'btn-primary',
             action: function(dialog) {
                 $.ajax({
                     url: "<?php echo site_url('Mrsdetails/ajax_delete')?>/" + id,
                     type: "POST",
                     dataType: "JSON",
                     success: function(data) {
                         dialog.close();
                         var notify = $.notify('<strong>Success:</strong> Deleted!', {
                             type: 'success',
                             allow_dismiss: true
                         });

                         // $.ajax({
                         //     url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
                         //     type: "POST",
                         //     dataType: "JSON",
                         //     success: function(data) {
                         //         var a = new Array();
                         //         console.log(data);
                         //         for (x = 0; x < data.data.length; x++) {
                         //             a[x] = {
                         //                 "qty": data.data[x][0],
                         //                 "id": "",
                         //                 "uom": data.data[x][1],
                         //                 "item_code": data.data[x][2],
                         //                 "desc": data.data[x][3],
                         //                 "spec": data.data[x][4],
                         //                 "status": "PENDING",
                         //                 "action": data.data[x][7],
                         //             };
                         //         }
                         //         console.log(a);
                         //         $('#table').bootstrapTable("load", a);
                         //         $('#table').bootstrapTable('hideColumn', 'id');
                         //     },
                         //     error: function(jqXHR, textStatus, errorThrown) {
                         //         alert('Error get data from ajax');
                         //     }
                         // });

$.ajax({
                     url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
                     type: "POST",
                     dataType: "JSON",
                     success: function(data) {
                         var a = new Array();
                         for (x = 0; x < data.data.length; x++) {
                             a[x] = {
                                 "qty": data.data[x][0],
                                 "uom": data.data[x][1],
                                 "item_code": data.data[x][2],
                                 "desc": data.data[x][3],
                                 "spec": data.data[x][4],
                                 "status": data.data[x][5],
                                 "action": data.data[x][6],
                                 "cc": data.data[x][7],
                             };
                         }
                         $('#table').bootstrapTable("load", a);
                        $('#table').bootstrapTable('hideColumn', 'id');


                         $('#table').bootstrapTable({
                             data: a
                         });
                         $('#table').bootstrapTable('load', a);
                     },
                     error: function(jqXHR, textStatus, errorThrown) {
                         alert('Error get data from ajax');
                     }
                 });
                     },
                     error: function(jqXHR, textStatus, errorThrown) {
                         alert('Error adding / update data');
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

 function save_mrshead() {
     var url;
     if (tech != 0) {
         url = "<?php echo site_url('Mrsdetails/ajax_updateMRS')?>";
     } else {
         url = "<?php echo site_url('Mrsdetails/ajax_addMRS')?>";
     }
     // ajax adding data to database
     if (validateFields() != "empty") {
         $("#date_requested").removeClass("has-success");
         $("#date_needed").removeClass("has-success");
         $("#prepby").removeClass("has-success");
         //$("#date_prepared").removeClass("has-success");
         $("#purposemsg").removeClass("has-success");
         $("#remarksmsg").removeClass("has-success");

        


         $.ajax({
             url: url,
             type: "POST",
             data: $('#form_items').serialize(),
             dataType: "JSON",
             success: function(data) {
                if(data.rs_stat!=null)
                {
                  alert("RS NUMBER ALREADY USED PLEASE EDIT & SAVE AGAIN!");
                }
                else{
                   var notify = $.notify('<strong>Success:</strong> Request Saved!', {
             type: 'success',
             allow_dismiss: true
         });
                   $("#last_id").val(data.lastInsertedId);
                  $("#mrs_number_get").val(data.mrs_number);
                   window.location.replace("<?php echo site_url('Mrsdetails?id=')?>" + data.lastInsertedId);
                }
                
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error adding Mrs Head/ update data');
                 // console.log(errorThrown);
             }
         });

     } else {

         var notify = $.notify('<strong>Error:</strong> Complete require fileds.!', {
             type: 'danger',
             allow_dismiss: true
         });
     }
 }

 function addNewItem() {
     var state = false;
     $("#openFormItem").click(function() {
         //$("#upload1").addClass("hidden");
         if (state == false) {
             $("#showAddItem").removeClass("hidden");
             state = true;
         } else {
             $("#showAddItem").addClass("hidden");
             state = false;
         }
     });
 }

 function add_supplier() {
     var state = false;
     $("#add_supplier").click(function() {
         //$("#upload1").addClass("hidden");
         if (state == false) {
             $("#form_supplier").removeClass("hidden");
             $("#canvas_supplier").fadeIn();
             //$("#add_supplier").html('Close Add Supplier');
             state = true;
         } else {
             $("#form_supplier").addClass("hidden");
             $("#canvas_supplier").fadeOut();
             //$("#add_supplier").html('Open Add Supplier');
             state = false;
         }
     });
 }

 function expand_item() {
     var state = false;
     $("#expand_item").click(function() {
         //$("#upload1").addClass("hidden");
         if (state == false) {
             $("#form_item_detail").removeClass("hidden");
             $("#form_detils").fadeIn();
             //$("#add_supplier").html('Close Add Supplier');
             state = true;
         } else {
             $("#form_item_detail").addClass("hidden");
             $("#form_detils").fadeOut();
             //$("#add_supplier").html('Open Add Supplier');
             state = false;
         }
     });
 }

 function savenewItem() {
     $.ajax({
         url: "<?php echo site_url('Inventoryitems/ajax_add')?>",
         type: "POST",
         data: $('#form_addItem').serialize(),
         dataType: "JSON",
         success: function(data) {
             $.each(data.itemData, function(key, value) {
                 console.log(value);
                 var data = [{
                     id: value[0],
                     text: value[0]
                 }];
                 //console.log(key);
                 console.log(value[0]);
                 console.log(value[1]);
                 $("#item1").select2({
                     data: data
                 });
             });
             $(".itemsaddnew").val("");
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

 function requiredFields() {
     //var uom = $("#uom").val();
     //var i1 = $("#item1").val();
     //var i2 = $("#item2").val();
     var requested_qty = $("#requested_qty").val();
     var desc = $("#description").val();
     var specs = $("#specs").val();
     var unit_measure = $("#unit_measure").val();
    var brand = $("#brand").val();
    var purpose_item = $("#purpose_item").val();
    var purpose2 = $("#purpose2").val();
     var description = $("#description").val();
var urgent = $("#urgent").val();
     if (requested_qty == "" ||  unit_measure == null  || purpose_item == null || purpose2 == "" || description == "" || urgent == null) {
         return "empty";
     } else {
         return true;
     }
 }

 function requiredFieldsSupplier() {
     var suppliers = $("#suppliers").val();
     // var terms = $("#terms").val();
     var price = $("#price").val();
     // var specs = $("#specssupp").val();
       var method_canvas = $("#method_canvas").val();

     if (suppliers == null|| price == "" || method_canvas == null ) {
         return "empty";
     } else {
         return true;
     }
 }

 function validateFields() {
     //var dateReq = $('[name="date_requested"]').val();
     var dateNeeded = $('[name="date_needed"]').val();
     //var dateRecieve = $('[name="date_received"]').val();
     var prepared_by = $("#employee").val();
     //var mrscontrolno = $("#mrscontrolno").val();
     var purpose = $("#purpose").val();
     var project = $("#project").val();
     var delivery_location = $("#deliverylocation").val();
     var section = $("#section").val();
     var urgent = $("#urgent").val();

     var del_input = $("#del_input").val();
     var delLoc = deliverylocation;
     if(del_input!=null){
        delLoc = del_input;
     }
     

     //if (dateReq == "" || /*dateNeeded == "" ||*/ prepared_by == "" || dateRecieve == "" || mrscontrolno == "" || purpose == "" || project == "") {
     if (prepared_by == null || /* purpose == null ||*/ project == null || /*urgent == null||*/ delLoc == null) {

        if(urgent=="Not Urgent"&&dateNeeded==""){
            $(".dt_ndd").addClass("has-error");
               // return "empty";
        }
        if(urgent!="Not Urgent"){
            $(".dt_ndd").removeClass("has-error");
               // return "empty";
        }
         //$(".dt_rqt").addClass("has-error");
         
         //$(".dt_rcv").addClass("has-error");
         $("#dlmsg").addClass('has-error');
         //$(".mrs_controlno").addClass("has-error");
         $($('#employee').data('select2').$container).addClass('error');
         //$("#date_prepared").addClass("has-error");
         $("#purposemsg").addClass("has-error");
         $($('#project').data('select2').$container).addClass('error');

         $($('#purpose').data('select2').$container).addClass('error');

         $($('#deliverylocation').data('select2').$container).addClass('error');

         //$($('#urgent').data('select2').$container).addClass('error');
         //$($('#section').data('select2').$container).addClass('error');
           // $(".dt_ndd").removeClass("has-error");
         return "empty";
     }
 }

 function assetFilter() {

     $("#uomitem").autocomplete({
         source: function(request, response) {
             $.ajax({
                 url: "<?php echo site_url('Mrsdetails/search_uom')?>",
                 data: {
                     term: $("#uomitem").val(),
                 },
                 dataType: "json",
                 type: "POST",
                 success: function(data) {
                     var uom;
                     var resp = $.map(data, function(obj) {
                         uom = obj.uom_code;
                         return obj.uom_code+'|'+obj.uom_desc;
                     });
                     response(resp.slice(0, 5));

                     $("#uomitem").focusout(function() {
                         $("#uomitem").val(uom);
                     });
                 }
             });
         },
         minLength: 2
     });
 }

 function uploadImage() {

     var str = "<?php echo base_url();?>";
     var url = str + 'server/php/';
     $('#fileupload').fileupload({
             url: url,
             dataType: 'json',
             done: function(e, data) {



                 var a = $("#quotes").val();
                 $.each(data.result.files, function(key, value) {
                     a += value.name + "*";
                    // a += value.size + "<" + value.name + "*";
                    // console.log(value);
                 });



                 $("#quotes").val(a);
                 // console.log(a);

                 //console.log(data.result.files);
                 /* $("#emp_picture").attr("src", data.result.files[0].url);
                  filename = data.result.files[0].name;
                  console.log(filename.replace(/\s/g, ''));
                  $("#imageholder").val(filename.replace(/\s/g, ''));*/
             },
             progressall: function(e, data) {}
         }).prop('disabled', !$.support.fileInput)
         .parent().addClass($.support.fileInput ? undefined : 'disabled');
 }

 function uploads() {

     var str = "<?php echo base_url();?>";
     var url = str + 'server/php/';
     $('#attachmentx').fileupload({
             url: url,
             dataType: 'json',
             done: function(e, data) {


                 $.each(data.result.files, function(key, value) {
                     images.push([value.name]);
                 });

             },
             progressall: function(e, data) {}
         }).prop('disabled', !$.support.fileInput)
         .parent().addClass($.support.fileInput ? undefined : 'disabled');
 }




 function sendEmail() {

      $("#modal_email").modal('hide');
      $('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
     //cleanText = $('#summernote').code()[0];// $("#summernote").code().replace(/<\/?[^>]+(>|$)/g, "");
     //cleanText = $('#summernote').code();
     cleanText = $('#summernote').summernote('code');

     $.ajax({
         url: "<?php echo site_url('Mrsdetails/send_email')?>/" + tech,
         type: "POST",
         data: {
             recepient: $("#recepient").val(),
             attachment: images,
             content: cleanText, //$('#summernote').val(),//.html($('#summernote').code()),
         },
         dataType: "JSON",
         success: function(data) {
             $('#modal_form_loading').modal('hide');
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });


 }

 function delete_supplier(id) {
     $.ajax({
         url: "<?php echo site_url('Awards/delete_by_supplier')?>/" + id,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
             refreshTblSupplier();
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding / update data');
         }
     });
 }

 function openComment() {
     /*hide = false;
       $("#btnComment").click(function(){
           if(hide==false){
               $("#comment_sec").removeClass('hidden');
               hide=true;
           }else{
               $("#comment_sec").addClass('hidden');
               hide=false;
           }
       });*/

     $("#modal_comment").modal('show');
 }


 function refreshTblSupplier()
 {

     $.ajax({
         url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
             var a = new Array();
             for (x = 0; x < data.data.length; x++) {
                 a[x] = {
                     "qty": data.data[x][0],
                     "uom": data.data[x][1],
                     "item_code": data.data[x][2],
                     "desc": data.data[x][3],
                     "spec": data.data[x][4],
                     "status": data.data[x][5],
                     "action": data.data[x][6],
                     "cc": data.data[x][7],
                 };
             }
             $('#table').bootstrapTable("load", a);
             $('#table').bootstrapTable('hideColumn', 'id');


             $('#table').bootstrapTable({
                 data: a
             });
             $('#table').bootstrapTable('load', a);
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error get data from ajax');
         }
     });

     $.ajax({
         url: "<?php echo site_url('Mrsdetails/supplier_list/')?>/" + $("#mrsdetailsidCx").val(),
         type: "GET",
         dataType: "JSON",
         success: function(data) {
             if (data.supplierId != 0) {
                 console.log("yes data");
                 console.log("ajax0----------------");
                 var a = new Array();
                 var b = new Array();
                 console.log(data.data);
                 var getResult;
                 for (x = 0; x < data.data.length; x++) {
                     b[x] = {
                         getResult: data.data[x][7]
                     };
                     a[x] = {
                         "suppliers": data.data[x][0],
                         "id": data.data[x][1],
                         "terms": data.data[x][2],
                         "delivery": data.data[x][3],
                         "desc": data.data[x][4],
                         "spec": data.data[x][5],
                         "price": data.data[x][6],
                         "isawareded": data.data[x][7],
                         "action": data.data[x][8],
                         "qt": data.data[x][10]
                     };
                 }

                 $('#Itemtable').bootstrapTable({
                     data: a
                 });
                 $('#Itemtable').bootstrapTable('load', {
                     data: a
                 });
                 $('#Itemtable').bootstrapTable('hideColumn', 'id');

                 var notify = $.notify('<strong>Success:</strong> Saved!', {
                     type: 'success',
                     allow_dismiss: true
                 });
             } else {
                 console.log("no dstaa");
                 $("#add_supplier").removeClass("hidden");
                 console.log("no dstaa");
                 $('#Itemtable').bootstrapTable('removeAll');
             }
         }
     });
 }

 function saveComment() {
     //MRS DETIALS
     var url;
     //if (save_method == 'add') {
     url = "<?php echo site_url('Comments/ajax_add_comment')?>";
     // } else {
     // url = "<?php echo site_url('Mrsdetails/ajax_update')?>";
     // }
     // ajax adding data to database
     $.ajax({
         url: url,
         type: "POST",
         data: $('#comment_form').serialize(), //$('#form_detils').serialize(),
         dataType: "JSON",
         success: function(data) {
             displayComment(data.mrsid);
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

 function displayComment(id) {
     $.ajax({
         url: "<?php echo site_url('Comments/ajax_view_comment/')?>/" + id,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
             //if success close modal and reload ajax table
             console.log(data.data);
             var a = new Array();
             console.log(data);
             for (x = 0; x < data.data.length; x++) {
                 a[x] = {
                     "sender": data.data[x][0],
                     "comment": data.data[x][1],
                     "date": data.data[x][2]
                 };
             }
             console.log(a);
             $('#conversationTable').bootstrapTable({
                 data: a
             });
             $('#conversationTable').bootstrapTable('load', a);
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }


 function ApprovedByFinance() {

     var getUrlParameter = function getUrlParameter(sParam) {
         var sPageURL = decodeURIComponent(window.location.search.substring(1)),
             sURLVariables = sPageURL.split('&'),
             sParameterName,
             i;
         for (i = 0; i < sURLVariables.length; i++) {
             sParameterName = sURLVariables[i].split('=');
             if (sParameterName[0] === sParam) {
                 return sParameterName[1] === undefined ? true : sParameterName[1];
             }
         }
     };

     tech = getUrlParameter('id');
     $('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/approved_by_finance/')?>/" + tech,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
            $('#modal_form_loading').modal('hide');
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

 function ApprovedbyPurchaser() {

     var getUrlParameter = function getUrlParameter(sParam) {
         var sPageURL = decodeURIComponent(window.location.search.substring(1)),
             sURLVariables = sPageURL.split('&'),
             sParameterName,
             i;
         for (i = 0; i < sURLVariables.length; i++) {
             sParameterName = sURLVariables[i].split('=');
             if (sParameterName[0] === sParam) {
                 return sParameterName[1] === undefined ? true : sParameterName[1];
             }
         }
     };

     tech = getUrlParameter('id');
     $('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/approved_by_purchaser/')?>/" + tech,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
            $('#modal_form_loading').modal('hide');
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }


  function ApprovedbyHead() {

     var getUrlParameter = function getUrlParameter(sParam) {
         var sPageURL = decodeURIComponent(window.location.search.substring(1)),
             sURLVariables = sPageURL.split('&'),
             sParameterName,
             i;
         for (i = 0; i < sURLVariables.length; i++) {
             sParameterName = sURLVariables[i].split('=');
             if (sParameterName[0] === sParam) {
                 return sParameterName[1] === undefined ? true : sParameterName[1];
             }
         }
     };

     tech = getUrlParameter('id');
     $.ajax({
         url: "<?php echo site_url('Mrsdetails/approved_by_head/')?>/" + tech,
         type: "POST",
         dataType: "JSON",
         success: function(data) {
            location = location;
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

  function search_item() {

     $.ajax({
         url: "<?php echo site_url('Inventoryitems/search_item/')?>/" + $("#description").val(),
         type: "POST",
         dataType: "JSON",
         success: function(data) {
             //if success close modal and reload ajax table
             console.log(data.data);
             var a = new Array();
             console.log(data);
             for (x = 0; x < data.data.length; x++) {
                 a[x] = {
                     "item": data.data[x][0],
                     "code": data.data[x][3],
                     "action": data.data[x][2]
                 };
             }
             console.log(a);
             $('#item_result').bootstrapTable({
                 data: a
             });
             $('#item_result').bootstrapTable('load', a);
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

 function get_item (id,code)
 {

   if (requiredFields() != "empty") {

    $('#item_result').bootstrapTable('remove', {
                field: 'code',
                values: code
            });

   // alert(code);

    $('#item_result').bootstrapTable('removeByUniqueId', code);

        var url;
     if (save_method == 'add') {
         url = "<?php echo site_url('Mrsdetails/add_item_to_tbl/')?>/" +id;
     } else {
         url = "<?php echo site_url('Mrsdetails/update_item_to_tbl')?>/" +id;
     }


      $.ajax({
        url: url,
        type: "POST",
        data: $('#form_detils').serialize(),
        dataType: "JSON",
         success: function(data) {
           // $("#id_"+id).attr("disabled",true);z
             $.ajax({
                     url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + tech,
                     type: "POST",
                     dataType: "JSON",
                     success: function(data) {
                         var a = new Array();
                         for (x = 0; x < data.data.length; x++) {
                             a[x] = {
                                 "qty": data.data[x][0],
                                 "uom": data.data[x][1],
                                 "item_code": data.data[x][2],
                                 "desc": data.data[x][3],
                                 "spec": data.data[x][4],
                                 "status": data.data[x][5],
                                 "action": data.data[x][6],
                                 "cc": data.data[x][7],
                             };
                         }
                         $('#table').bootstrapTable("load", a);
                         $('#table').bootstrapTable('hideColumn', 'id');
                         $('#table').bootstrapTable({
                             data: a
                         });
                         $('#table').bootstrapTable('load', a);
                         $('#detailDiv').find('input:text').val('');
                         $("#specs").val('');
                         $("#purpose_item").val("").trigger("change");
                         $("#urgent").val("").trigger("change");
                     },
                     error: function(jqXHR, textStatus, errorThrown) {
                         alert('Error get data from ajax');
                     }
                 });
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });

}else{
  alert("Check fields!");
}

 }

function searchexistingitem() {
  $("#item_tbl").removeClass('hidden');
$(".item_result").removeClass('hidden');
  $("#btnSaveItems").prop('disabled',true);
  $("#btnSaveItems").prop('disabled',true);
  $("#searchItemBtn").prop('disabled',false);
   $("#searchItemBtn2").prop('disabled',false);
  
}

function savenewitem() {
   $("#item_tbl").addClass('hidden');
  $("#btnSaveItems").prop('disabled',false);
  $("#searchItemBtn").prop('disabled',true);
   $("#searchItemBtn2").prop('disabled',true);
}

function section_data() {
         var grpCode = $("#project").val();
         var sec_id = $("#sec_id").val();

        if(grpCode=="other")
        {
         $("#other_project").removeClass('hidden');
                        $("#other_section").removeClass('hidden');
                        $("#other_section").val('');
         }else{
          $("#other_project").addClass('hidden');
          $("#other_section").addClass('hidden');
          //$("#other_section").val('');
          $("#other_project").val('');
        }
         
         $.ajax({
             url: "<?php echo site_url('Mrsdetails/get_section_by_project')?>/" + grpCode,
             type: "GET",
             dataType: "JSON",
             success: function(data) {
                 $("#section").empty();
                 $('#section').append($("<option selected disabled>Select Section</option>"));
                 $.each(data, function(key, value) {
                     var data = [{
                             id: value.id,
                             text: value.desc
                         }
                     ];
                     $("#section").select2({
                         data: data
                     });

                     //$('#section').select2().val(sec_id).trigger("change");
                   
                      //else{
                       //  $('#section').select2().val(sec_id).trigger("change");
                       // $("#other_section").val(sec_id);
                      //  alert("section  equal to data");
                      //}
                 });

                 $('#section').append($("<option value='other section'>Other Section</option>"));



                

                      if($("#section option[value='"+sec_id+"']").length > 0)
                      {
                        $('#section').select2().val(sec_id).trigger("change");
                        $("#other_section").val(sec_id);
                      }

                        if($("#section option[value='"+sec_id+"']").length == 0)
                      {
                        $('#section').select2().val('other section').trigger("change");
                        $("#other_section").val(sec_id);
                      }
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
}

function cancel_request()
{
  var getUrlParameter = function getUrlParameter(sParam) {
         var sPageURL = decodeURIComponent(window.location.search.substring(1)),
             sURLVariables = sPageURL.split('&'),
             sParameterName,
             i;
         for (i = 0; i < sURLVariables.length; i++) {
             sParameterName = sURLVariables[i].split('=');
             if (sParameterName[0] === sParam) {
                 return sParameterName[1] === undefined ? true : sParameterName[1];
             }
         }
     };

  $.ajax({
             url: "<?php echo site_url('Mrs/ajax_cancel_request')?>/" + getUrlParameter('id'),
             type: "POST",
             dataType: "JSON",
             success: function(data)
             {
                //location = "<?php echo site_url('Mrs')?>";
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
}

function section_change() {
 // alert(section_id);
  $("#other_section").val($("#section").val());
     //  if($("#section").val()!=section_id)
                   //   {
                   //     $("#other_section").val(section_id);
         // $("#other_section").val('');
                       // $("#other_section").addClass('hidden');
                     //  alert(0);
                     // }else{
                        //alert(" equal to "+section_id);
                        // $('#section').select2().val(section_id).trigger("change");
                       // $("#other_section").val($("#section").val());
                     // }

                     if($("#section").val()=="other section")
                     {
                          $("#other_section").removeClass('hidden');
                          $("#other_section").val('');
                     }else{
                        $("#other_section").addClass('hidden');
                     }
}

</script>

<!-- Bootstrap modal -->
<div class="modal fade" id="messages" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;
          </span>
                </button>
                <h3 class="modal-title" id="modal-title">Request Items
        </h3>
            </div>
            <div class="modal-body form">
                <p id="modal-body">
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap modal for item -->
<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog modal-lg modal-full-dialog">
        <div class="modal-content modal-full-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;
          </span>
                </button>
                <h3 class="modal-title">ADD SUPPLIER</h3>
            </div>
            <div class="modal-body form">

                <div class="panel panel-warning">

                    <div class="panel-heading clearfix">
                        <h4 class="panel-title pull-left padding-top-7-5">Item Detail's</h4>
                        <div class="btn-group pull-right">
                        </div>
                    </div>
                    <div class="panel-body" id="form_item_detail">
                        <form action="#" id="form_detils" class="form-horizontal">
                            <input type="hidden" value="" name="id" />
                            <div class="form-body" id="detailDiv">
                                <div class="form-group">
                                    <label class="control-label row-md-3 col-md-2"><small>Quantity:  <font color="red">*</font></small></label>
                                    <div class="row-md-3 col-md-2">
                                        <input name="requested_qty" id="requested_qty" placeholder="Quantity" class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-1"><small>UOM: <font color="red">*</font></small></label>
                                    <div class="col-md-3">
                                       <!--  <input name="uomitem" id="uomitem" placeholder="Unit of Measure" class="form-control" type="text"> -->
                                        <select class="form-control" name="uomitem" id="unit_measure" style="width: 100% !important;">
                                              <option selected disabled>Select UOM </option>
                                            <?php foreach($uom as $row) { echo '<option value="'.$row->uom_desc.'">'.$row->uom_code.'|'.$row->uom_desc.'</option>'; } ?>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                       <!--  <input name="uomitem" id="uomitem" placeholder="Unit of Measure" class="form-control" type="text"> -->
                                        <select class="form-control" name="item_cat" id="item_cat" style="width: 50% !important;">
                                          <option value="Hardware">Hardware</option>
                                          <option value="Auto SUpply">Auto SUpply</option>
                                          <option value="Lubricant">Lubricant</option>
                                          <option value="Gas">Gas</option>
                                          <option value="Aggregate">Aggregate</option>
                                          <option value="Office Supplies">Office Supplies</option>
                                          <option value="Others">Others</option>
                                          <option value="Electrical">Electrical</option>
                                          <option value="Con. SVC">Con. SVC</option>
                                          <option value="Fertilizer">Fertilizer</option>
                                          <option value="Fuel">Fuel</option>
                                          <option value="Glass">Glass</option>
                                          <option value="Recapped">Recapped</option>
                                          <option value="Shirt">Shirt</option>
                                        </select>
                                    </div>
                                    
                                </div>

                                <div class="form-group">

                                    <label class="control-label col-md-2"><small>Urgent: <font color="red">*</font></small>   </label>
                                            <div class="col-md-4 urgent">
                                                <!-- <input type="checkbox" name="isUrgent" id="isUrgent"> -->
                                                <select name="urgent" class="form-control" id="urgent" style="width: 100% !important;">
                                                <option selected disabled>Select Code</option>
                                                    <option value="Not Urgent" >Not Urgent</option>
                                                    <option value="Safety" >Safety</option>
                                                    <option value="Stop Operation" >Stop Operation</option>
                                                    <option value="Last Item" >Last Item</option>
                                                </select>
                                            </div> 
                                    
                                   
                                                    <label class="control-label col-sm-2"><small>Date Needed:</small> </label>
                                                    <div class="input-group date col-sm-3 dt_ndd">
                                                        <input type="text" class="form-control" name="date_needed" id="date_needed" readonly="readonly"/>
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                             
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-2"><small>Item Description: <font color="red">*</font></small></label>
                                    <div class="col-md-6">
                                        <!-- <div class="input-group">
                                          <input name="description" id="description" required placeholder="Description" class="form-control" type="text">
                                          <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button" id="searchItemBtn" onclick="search_item()"><span class="glyphicon glyphicon-search"></span></button>
                                          </span>
                                        </div> -->



      
    <div class="input-group"> 
    <div class="input-group-btn"> 
      <button type="button" class="btn btn-default" id="btnSaveItems"  onclick="save()" >Save</button> 
      <button class="btn btn-primary" type="button" id="searchItemBtn2"  disabled onclick="search_item()">Search</button>
      <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
      <span class="caret"></span> <span class="sr-only">Toggle Dropdown</span> 
      </button>
       <ul class="dropdown-menu dropdown-menu-right"> 
          <li><a href="javascript:void(0)" disabled onclick="savenewitem()" id="savenewitem">New Item</a></li>
          <li><a href="javascript:void(0)" onclick="searchexistingitem()" id="searchexistingitem">Search Item</a></li>
       </ul> 
       </div> 

  <div class="input-group">
                                          <input name="description" id="description" required placeholder="Description" class="form-control" type="text">
                                          <span class="input-group-btn">
                                          <!--   <button class="btn btn-primary" type="button" id="searchItemBtn2"   onclick="search_item()">Search</button> -->
                                          </span>
                                        </div> 
       </div>


                                    </div>
                                    <!-- <label class="control-label col-md-2"><small>Brand:</small></label>
                                    <div class="col-md-4">
                                        <input name="brand" id="brand" placeholder="Asset" class="form-control" type="text">
                                    </div> -->
                                </div>

                                <input type="hidden" class="form-control" placeholder="" name="last_id" id="last_id" maxlength="150" />
                                <div class="form-group">
                                    <label class="control-label col-md-2"><small>Specification:</small>
                                    </label>
                                    <div class="col-md-4">
                                        <textarea name="specs" width="100%" id="specs" required placeholder="Specification" class="form-control">
                                        </textarea>
                                    </div>
                                    <label class="control-label col-md-2"><small>Purpose 1: <font color="red">*</font></small>
                                    </label>
                                    <div class="col-md-4">                                    
                                        <select name="purpose_item" class="form-control" id="purpose_item">
                                                    <option selected disabled>Select Purpose</option>
                                                    <?php foreach($purpose as $row) { echo '<option value="'.$row->purpose.'">'.$row->purpose.'</option>'; } ?>
                                                </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <!-- <label class="control-label col-md-2"><small>MOdel:</small>
                                    </label>
                                    <div class="col-md-4">
                                      <input type="text" name="model" id="model" class="form-control">
                                    </div> -->
                                    <label class="control-label col-md-2"><small>Purpose 2: <font color="red">*</font></small>
                                    </label>
                                    <div class="col-md-4">                    
                                        <textarea name="purpose2" width="100%" id="purpose2" required placeholder="Purpose" class="form-control">
                                        </textarea>
                                    </div>

                                    <label class="control-label col-md-2"><small>PO #: <font color="red">*</font></small>
                                    </label>
                                    <div class="col-md-4">                    
                                        <input type="text" name="ponum" id="ponum" class="form-control" readonly>
                                    </div>
                                </div>

                                <div class="form-group item_result ">
                                    <div class="col-md-10 col-sm-offset-2 hidden" id="item_tbl">
                                        <table id="item_result" data-toolbar="#toolbar" data-page-size="5" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                                        data-mobile-responsive="true" data-search="true" 
                                        data-click-to-select="true" 
                                        data-pagination="true" 
                                        data-id-field="mrsnumber"
                                         data-unique-id="code"
                                          data-page-list="[1, 2, 3, 100, ALL]">
                                        <thead>
                                            <tr>
                                                <th data-field="code">Code</th>
                                                <th data-field="item">Description</th>
                                                <th data-field="action" style="width:125px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                    </div>
                                    
                                </div>

                                
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <div class="form-group table-responsive" id="supplierDiv">
                <div class="modal-body form active">
                    <div class="panel panel-success">

                        <div class="panel-heading clearfix">
                            <h4 class="panel-title pull-left padding-top-7-5">Supplier</h4>
                            <div class="btn-group pull-right">
                                <!-- <button type="button" onclick="SaveMeterReading();" class="btn btn-success btn-xs"><i class="fa fa-credit-card" aria-hidden="true"></i> SAVE PREVIOUS</button>  -->
                                <button type="button" class="btn btn-success btn-xs" id="add_supplier"><span class="glyphicon glyphicon-resize-full"></span> Expand Supplier</button>
                            </div>
                        </div>
                        <div class="panel-body hidden" id="form_supplier">
                            <form action="#" id="canvas_supplier" class="form-horizontal">
                                <!--   <input type="text" name="crhead_id_supplier" id="crhead_id_supplier" />
            <input  type="text" name="mrshead_number" id="mrshead_number" /> -->
                                <input type="hidden" name="mrsheadidSupp" id="mrsheadidSupp" />
                                <input type="hidden" name="mrsdetailsidCx" id="mrsdetailsidCx" />
                                <input type="hidden" name="canvassed_id" id="canvassed_id" />
                                <input type="hidden" id="quotes" name="quotes">
                                <!--   <input  type="text" name="itemcode" id="itemcode" /> -->
                                <!--  <input  type="text" name="crbody" id="crbody" /> -->
                                <div class="form-body">
                                    <div class="form-group">
                                        <label class="control-label col-md-1"><small>Suppliers</small></label>
                                        <div class="col-md-3">
                                            <select name="suppliers" class="form-control" id="suppliers" style="width: 100%">
                                                <option selected disabled>Select Suppliers
                                                </option>
                                                <?php foreach($suppliers as $row) { echo '<option value="'.$row->id.'">'.$row->category." | ".$row->supplier_name.'</option>'; } ?>
                                            </select>
                                        </div>
                                        <!-- <label class="control-label col-md-1"><small>Terms</small></label>
                                        <div class="col-md-3">
                                            <input name="terms" placeholder="Terms" id="terms" class="form-control" type="text">
                                        </div> -->

                                        <!-- <label class="control-label col-md-1"><small>Item Status</small></label>
                                        <div class="col-md-3">
                                            <input id="item_status" type="text" name="item_status" class="form-control">
                                        </div> -->

                                        <label class="control-label col-md-1"><small>Brand</small></label>
                                        <div class="col-md-3">
                                            <input id="supp_brand" type="text" name="supp_brand" class="form-control">
                                        </div>


                                        <label class="control-label col-md-1"><small>Price</small></label>
                                        <div class="col-md-3">
                                            <input name="price" placeholder="price" id="price" class="form-control" type="text">
                                        </div>
                                    </div>
                                    <div class="form-group">

                                        <!-- <label class="control-label col-md-1"><small>Specification</small></label>
                                        <div class="col-md-3">
                                            <input name="specification" placeholder="Please specify" id="specssupp" class="form-control" type="text">
                                        </div>

                                        <label class="control-label col-md-1"><small>Delivery</small></label>
                                        <div class="col-md-3">
                                            <input name="delivery" placeholder="Method of Delivery" id="delivery" class="form-control" type="text">
                                        </div> -->

                                        <!-- <label class="control-label col-md-1"><small>Upload Quations</small></label>
                                        <div class="col-md-3">
                                            <input id="fileupload" type="file" name="files[]" multiple>
                                        </div> -->
                                        <label class="control-label col-md-1"><small>Method</small></label>
                                        <div class="col-md-3">
                                            <select name="method_canvas" class="form-control" id="method_canvas" style="width: 100%">
                                                <option selected disabled>Select Canvas Method</option>
                                                <option value="Phone">Phone</option>
                                                <option value="Email">Email</option>
                                                <option value="Fax">Fax</option>
                                                <option value="Walk In">Walk In</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>

                                        <label class="control-label col-md-1"><small>Remarks</small></label>
                                        <div class="col-md-3">
                                            <textarea class="form-control" name="supp_rem" id="supp_rem"></textarea>
                                        </div>  
                                        <label class="control-label col-md-1"><small>Model</small></label>
                                        <div class="col-md-3">
                                           <input type="text" name="model" id="model" class="form-control">
                                        </div>  
                                    </div>
                                    <!-- <div class="form-group">
                                        <label class="control-label col-md-2"><small>Method of Canvas</small></label>
                                        <div class="col-md-3">
                                            <select name="method_canvas" class="form-control" id="method_canvas" style="width: 100%">
                                                <option selected disabled>Select Method</option>
                                                <option value="Phone">Phone</option>
                                                <option value="Email">Email</option>
                                                <option value="Fax">Fax</option>
                                                <option value="Walk In">Walk In</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>                                        
                                    </div> -->

                                    <input Type="hidden" name="mrsdetailsid" id="mrssupplierdetailsid" />
                                    <input Type="hidden" name="mrsdetailsid_item_code" id="mrsdetailsid_item_code" />
                                    <input Type="hidden" name="mrs_number" id="mrs_number_get" />
                                </div>
                            </form>
                            <button type="button" id="btnSave" onclick="saveSupplier()" class="btn btn-primary btn-xs pull-right">Add Suppliers</button>
                        </div>
                    </div>
                </div>
                <div id="Itemtoolbar">
                    <!--button id="Itembutton" type="button" class="btn btn-default">insertRow</button-->
                    <!-- <button type="button" class="btn btn-success" id="add_supplier">Add Supplier</button> -->
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">&nbsp;</label>
                    <div class="col-md-12">
                        <div id="canvastoolbar">
                            <div class="form-inline" role="form">
                                <!--   <button id="send_email" onclick="sendEmail();" type="button" class="btn btn-default"><span class="glyphicon glyphicon-envelope"></span> Email CMD</button> -->
                            </div>
                        </div>
                        <table id="Itemtable" data-toolbar="#canvastoolbar" data-search="true" class="table table-striped table-bordered" cellspacing="0" 
                        width="100%" data-mobile-responsive="true" data-pagination="true" data-id-field="id" data-unique-id="id" data-page-size="3" data-page-list="[3, 5, 10, 30,ALL]" data-show-columns="true">
                            <thead>
                                <tr>
                                    <th data-field="suppliers">Supplier</th>
                                    <th data-field="brand">Brand </th>
                                    <th data-field="model">Model </th> 
                                    <!-- <th data-field="terms">Terms </th>
                                    <th data-field="delivery">Delivery </th>
                                    <th data-field="spec">Specification</th> -->
                                    <th data-field="price">Price</th>
                                    <th data-field="rem">Remarks</th>
                                    <th data-field="isawareded">Status</th>
                                    <th data-field="action">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer footer-supp">
               <!--  <button type="button" id="btnSaveItems" onclick="save()" class="btn btn-primary"></button> -->
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

            </section>
            <!-- /.content -->
        </div>
    </div>
</div>

<!-- supplier modal -->
<!-- Bootstrap modal -->

<!-- Modal Email-->
<div id="modal_email" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Send Email</h4>
            </div>
            <div class="modal-body">
                <section class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Compose New Message</h3>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="form-group">
                                        <input class="form-control" id="recepient" placeholder="To:">
                                    </div>
                                    <div class="mail-text h-200">
                                        <!-- <div id="summernote"></div> -->
                                        <textarea class="summernote input-block-level" id="summernote" name="content" rows="18"></textarea>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-3">
                                            <input id="attachmentx" type="file" name="files[]" multiple>
                                        </div>

                                    </div>
                                </div>
                                <!-- /.box-body -->
                                <div class="box-footer">
                                    <div class="pull-right">
                                        <button class="btn btn-default"><i class="fa fa-pencil"></i> Draft</button>
                                        <button type="button" onclick="sendEmail();" class="btn btn-primary"><i class="fa fa-envelope-o"></i> Send This</button>
                                    </div>
                                    <button class="btn btn-default"><i class="fa fa-times"></i> Discard</button>
                                </div>
                                <!-- /.box-footer -->
                            </div>
                            <!-- /. box -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </section>
                <!-- /.content -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

<!-- Modal -->
<div id="modal_comment" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Comments</h4>
            </div>
            <div class="modal-body">
                <form action="#" id="comment_form" class="form-horizontal">
                    <textarea class="form-control" row="1" id="commentField" name="message">
                    </textarea>
                    <input type="hidden" name="mrsdetails_id" id="mrsdetails_id" />
                </form>
                <table id="conversationTable" data-search="true" class="table table-striped table-bordered" cellspacing="0" width="100%" data-mobile-responsive="true" data-pagination="true" data-page-size="5" data-id-field="terms" data-unique-id="id" data-row-style="rowStyle" data-page-list="[1, 2, 3, 5,10, ALL]" data-show-columns="true">
                    <thead>
                        <tr>
                            <th data-field="sender">Sender
                            </th>
                            <th data-field="comment">Comment
                            </th>
                            <th data-field="date">Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

