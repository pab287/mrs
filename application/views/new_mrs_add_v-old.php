<style type="text/css">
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
</style>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->

        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Material Request Information</h3>
            </div>
            <div class="box-body table-responsive">
              <!-- Start of custom details -->
              <form action="#" id="form_items" class="form-horizontal">
              <input type="hidden" name="mrsheadid"  id="mrsheadid">
                <input type="hidden" name="id">
                <div class="form-body">
                  <div class="row">
                  <!-- ###########LEFT COLUMN########### -->
                    <div class="col-md-9">
                      <div class="form-group">
                        <label class="control-label col-md-3">Control No</label>
                        <div class="col-md-3">
                          <input type="text" class="form-control" name="mrs_no" placeholder="" readonly="" id="mrs_no" maxlength="150" />                       
                        </div> 
                        <label class="control-label col-md-1">RS Date:</label>
                        <div class="col-md-3 ">
                                        <div class="input-group date dt_ndd_rsd">
                                                        <input type="text" class="form-control" name="date_needed" id="date_needed" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                    <input type="hidden" class="form-control" placeholder="" name="dep_code" id="dep_code" maxlength="150">
                                    <input type="hidden" class="form-control" placeholder="" name="domain_code" id="domain_code" maxlength="150">
                        </div>
                      </div>
                      <div class="form-group">
                      <label class="control-label col-md-3">Requested By</label>
                        <div class="col-md-3">
                          <select name="employee" class="form-control" id="employee">
                                                    <option selected disabled>Select Employee</option>
                                                    <?php foreach($employee as $row)
                                                    {   ($row->employee_status=="Active" ? print('<option value="'.$row->id.'">'.$row->employee_name.'</option>'):''); 
                                                        
                                                    } ?>
                                                    <option value="other">Other</option>
                                                </select>
                                                <input type="hidden" id="emp_val" name="emp_val">
                                                <input type="text" id="other_employee" class="form-control hidden" name="other_employee">
                          <div id="requested_by_v"></div>
                        </div>
                        <label class="control-label col-md-1">RS No:</label>
                        <div class="col-md-3">
                          <input type="text" class="form-control" name="mrs_controlno" placeholder="" id="mrs_controlno" maxlength="150" />
                          <div id="department_from_v"></div>
                        </div>
                      </div>

                      <!-- <div class="form-group">
                        <label class="control-label col-md-3">Requesition Slip Date:</label>
                        <div class="col-md-5 ">
                                        <div class="input-group date dt_ndd_rsd">
                                                        <input type="text" class="form-control" name="date_needed" id="date_needed" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                    <input type="hidden" class="form-control" placeholder="" name="dep_code" id="dep_code" maxlength="150">
                                    <input type="hidden" class="form-control" placeholder="" name="domain_code" id="domain_code" maxlength="150">
                        </div>
                      </div>  -->

                     <!--  <div class="form-group">
                        <label class="control-label col-md-3">Requested By</label>
                        <div class="col-md-5">
                          <select name="employee" class="form-control" id="employee">
                                                    <option selected disabled>Select Employee</option>
                                                    <?php foreach($employee as $row)
                                                    {   ($row->employee_status=="Active" ? print('<option value="'.$row->id.'">'.$row->employee_name.'</option>'):''); 
                                                        
                                                    } ?>
                                                    <option value="other">Other</option>
                                                </select>
                                                <input type="hidden" id="emp_val" name="emp_val">
                                                <input type="text" id="other_employee" class="form-control hidden" name="other_employee">
                          <div id="requested_by_v"></div>
                        </div>
                      </div>  -->

                      <div class="form-group">
                        <label class="control-label col-md-3">Project</label>
                        <div class="col-md-3">
                          <select name="project" class="form-control" id="project" onchange="section_data()">
                                                    <option selected disabled>Select Project </option>
                                                    <?php foreach($project as $row) { echo '<option value="'.$row->code.'">'.$row->desc.'</option>'; } ?>
                                                    <option value="other">Other Project</option>
                                                </select>
                                                <input type="text" name="other_project" id="other_project" class="hidden form-control">
                          <div id="requested_by_v"></div>
                        </div>
                        <label class="control-label col-md-1">Section</label>
                        <div class="col-md-3">
                                        <input type="hidden" id="sec_id">
                          <select name="sectionx" class="form-control" id="section" onchange="section_change()" data-placeholder="Select Section">
                                            </select>
                                                <input type="text" name="other_section" id="other_section" class="hidden form-control">
                          <div id="requested_by_v"></div>
                        </div>
                      </div> 
                      <div class="form-group">
                        <label class="control-label col-md-3">Delivery Location</label>
                        <div class="col-md-3">
                         <select name="deliverylocation" class="form-control" id="deliverylocation">
                                                    <option selected disabled>Select Delivery Location <font color="red">*</font></option>
                                                    <?php foreach($location as $row) { echo '<option value="'.$row->location.'">'.$row->location.'</option>'; } ?>
                                                    <option value="other">Other</option>
                                                </select>
                          <div id="requested_by_v"><input type="text" name="del_input" id="del_input" class="form-group hidden"></div>
                        </div>
                         <label class="control-label col-md-1">Purpose</label>
                        <div class="col-md-3">
                         <select name="purpose_item" class="form-control" id="purpose_item" onchange="purpose()">
                                                    <option selected disabled>Select Purpose</option>
                                                    <?php foreach($purpose as $row) { echo '<option value="'.$row->purpose.'">'.$row->purpose.'</option>'; } ?>
                                                </select>
                          <div id="requested_by_v"><input type="text" name="other_purpose" id="other_purpose" class="form-group hidden"></div>
                        </div>
                      </div>   
                      <hr>

                      <div class="form-group">
                        <label class="control-label col-md-3">Contents</label>
                        <div class="col-md-9">
                          <div id="container">
                            <div id="toolbar">
                              <button type="button" class="btn btn-sm btn-info hidden" id="isAddDetails" onclick="new_item()" style="">Add Item</button>
                            </div>
                            <table id="table" class="table table-striped table-bordered table-hover" 
                                    data-toolbar="#toolbar"
                                    data-search="true" 
                                    data-pagination="true"
                                    data-mobile-responsive="true"
                                    data-check-on-init="true"
                                    data-page-list="[10, 25, 50, 100, ALL]"
                                    data-row-style="rowStyle">
                              <thead>
                                <tr>
                                 <!--  <th data-field="code">Stock Code</th> -->
                                  <th data-field="qty">Quantity</th>
                                  <th data-field="desc">Description</th>
                                  <th data-field="action" style="width:100px;">Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              </tbody>
                            </table>
                          </div>
                          <div id="table_v"></div>
                        </div>
                      </div>
                    </div>
                  <!-- ###########LEFT COLUMN########### -->  
                  <!-- ###########RIGHT COLUMN########### -->
                    <div class="col-md-3">
                      <table align="center">
                        <tr>
                          <td><!-- <button id="btnSaveSA" type="button" class="btn btn-lg btn-success" onclick="validate()" style="">Save</button>
                          <button id="btnCloseSA" type="button" class="btn btn-lg btn-danger" onclick="closeSA()">Close</button> -->
                          <button type="button" class="btn btn-lg btn-success" onclick="save_mrshead()" style="">Save</button>
                          <!-- <button type="button" class="btn btn-lg btn-primary hidden" id="isAddDetails" onclick="new_item()" style="">Add Item</button> -->
                          <button type="button" class="btn btn-lg btn-danger hidden" id="isCancel" onclick="close_req()" style="">Close</button>
                          <!-- <a class="btn btn-app bg-green" id="isSaveMrs" onclick="save_mrshead()"> Save </a>
                          <a class="btn btn-app bg-light-blue hidden" id="isAddDetails" onclick="new_item()">  Add Item </a>
                          <a class="btn btn-app bg-red hidden" id="isCancel" onclick="cancel_request()"> Cancel </a></td> -->
                        </tr>
                        <!-- <tr>
                          <td style="padding:4px 0px 0px 0px;"><button type="button" class="btn btn-sm btn-warning" onclick="delete_sa()">Cancel</button></td>
                        </tr> -->
                      </table>
                    </div>
                  <!-- ###########RIGHT COLUMN########### -->
                  </div>
                </div>
              </form>
            </div>



            <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/select2/select2.min.css">
            <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/switch/css/bootstrap-switch.min.css">
            <script src="<?php echo base_url();?>assets/bootstrap/switch/js/bootstrap-switch.min.js"></script>
            <script src="<?php echo base_url();?>assets/plugins/select2/select2.min.js"></script>

            <script type="text/javascript">
              var section_id;
              $(document).ready(function() {
                $("#employee").select2({
                     width: "100%"
                 });
                $("#project").select2({
                     width: "100%"
                 });
                $("#section").select2({
                     width: "100%"
                 });
                $("#deliverylocation").select2({
                     width: "100%"
                 });
                $("#purpose_item").select2({
                     width: "100%"
                 });
                $("#category_f").select2({
                     width: "100%"
                 });
                $("#urgency_f").select2({
                     width: "100%"
                 });
                $("#urgency_type_f").select2({
                     width: "100%"
                 });


                search_item();
                configCalendarControl();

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

                 $("#employee").change(function(){
            $("#emp_val").val($('#employee').val());

              if($("#employee").val()=="other")
              {
                $("#other_employee").removeClass("hidden");
              }else{
                $("#other_employee").addClass("hidden");
              }
        });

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

                if (getUrlParameter('id') != 0) {
                  $("#last_id").val(getUrlParameter('id'));
                    $("#mrsheadid").val(getUrlParameter('id'));
                     $('#isAddDetails').removeClass('hidden');
                     $('#send_email').removeClass('hidden');
                     $('#isCancel').removeClass('hidden');
                     $('#compose').removeClass('hidden');
                     $('#btnComment').removeClass('hidden');
                     $('#btnApprovedByFinance').removeClass('hidden');
                     $.ajax({
                         url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + getUrlParameter('id') ,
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

                     $.ajax({
                       url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" +  getUrlParameter('id'),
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
                               //$('#section').select2().val(data.section).trigger("change");
                                section_id = data.section;
                                section_data();

                               
                               if($("#purpose_item option[value='"+data.purpose+"']").length > 0)
                                    {
                                       $('[name="purpose_item"]').select2({width:'100%'}).val(data.purpose).trigger("change");
                                    }else{
                                      $('#purpose_item').select2().val("Others").trigger("change");
                                      $("#other_purpose").val(data.purpose);
                                      $("#other_purpose").removeClass('hidden');
                                }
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
                 }

                 
              });

              function configCalendarControl() {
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
                $(".dt_ndd_rsd").datetimepicker({
                       format: "MMM DD, YYYY",
                       locale: "en",
                       allowInputToggle: true,
                });
                var new_date1 = moment(moment(), "MMM DD, YYYY").add('days', 7);
                 $("#date_needed").val( new_date1.format("MMM DD, YYYY"));
             }

           function section_data()
           {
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


              function section_change()
              {                
                $("#other_section").val($("#section").val());     
                                   if($("#section").val()=="other section")
                                   {
                                        $("#other_section").removeClass('hidden');
                                        $("#other_section").val('');
                                   }else{
                                      $("#other_section").addClass('hidden');
                                   }
              }

               function save_mrshead()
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

                 var url;
                 if (getUrlParameter('id') != 0) {
                     url = "<?php echo site_url('Mrsdetails/ajax_updateMRS')?>";
                 } else {
                     url = "<?php echo site_url('Mrsdetails/ajax_addMRS')?>";
                 }
                 // ajax adding data to database
                 if (validateFields() != "empty") {
                     $("#date_requested").removeClass("has-success");
                     $("#date_needed").removeClass("has-success");
                     $("#prepby").removeClass("has-success");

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
                         }
                     });

                 } else {

                     var notify = $.notify('<strong>Error:</strong> Complete require fileds.!', {
                         type: 'danger',
                         allow_dismiss: true
                     });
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

           function new_item()
           {  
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
              $('#modal_form_item').modal('show');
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

            function search_item()
            {
                 $("#item_f").autocomplete({
                     source: function(request, response) {
                         $.ajax({
                             url: "<?php echo site_url('Inventoryitems/searchitem')?>",
                             data: {
                                 term: $("#item_f").val(),
                             },
                             dataType: "json",
                             type: "POST",
                             success: function(data) {
                                 var id;
                                 var uom;
                                 var resp = $.map(data, function(obj) {
                                     //id = obj.item_description;
                                     //alert(obj.item_description);
                                     uom = obj.uom;
                                     return obj.item_description;
                                 });
                                 response(resp.slice(0, 5));

                                 $("#item_f").focusout(function() {
                                    //$("#item_f").val(id);
                                    $("#uom_f").val(uom);
                                 });
                             }
                         });
                     },
                     minLength: 2
                 });
             }

             function close_req() {
               location = "<?php echo site_url('Dashboard')?>";
             }

             function save_item()
             {
                 //MRS DETIALS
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
                             $('#modal_form_item').modal('hide');
                             $.ajax({
                                 url: "<?php echo site_url('Mrsdetails/ajax_list')?>/" + getUrlParameter('id'),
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

              function requiredFields()
              {
                 //var uom = $("#uom").val();
                 //var i1 = $("#item1").val();
                 //var i2 = $("#item2").val();
                 var requested_qty = $("#quantity_f").val();
                 var desc = $("#description").val();
                 var specs = $("#specs").val();
                 var category = $("#category_f").val();
                 var brand = $("#brand").val();
                 var purpose_item = $("#purpose_item").val();
                 var date = $("#date_needed").val();
                 var description = $("#item_f").val();
                 var urgent = $("#urgency_f").val();
                 var uom = $("#uom_f").val();
                 if (requested_qty == "" ||  category == null  || uom == null || date == "" || description == "" || urgent == null) {
                 /* if(urgent=="Urgent" && $("#urgency_type_f").val()==null)
                  {
                      return "empty";                             
                  }else
                  {
                        return "empty";
                  }*/                   
                 } else {
                     return true;
                 }
              }

             function edit_mrs(id)
             {
                 $('#modal_form_item').modal('show');
                 save_method = 'update';
                  //$(".item_result").removeClass("hidden");
                  $.ajax({
                   url: "<?php echo site_url('Mrsdetails/ajax_edit/')?>/" + id,
                   type: "GET",
                   dataType: "JSON",
                   success: function(data) {
                      $("#item_f").val(data.data.description);
                      $("#quantity_f").val(data.data.requested_qty);
                      $("#category_f").select2({width:'100%'}).val(data.data.category).trigger("change");
                      if(data.data.urgent=="Urgent")
                      {
                        $("#urgency_f").select2({width:'100%'}).val("Urgent").trigger("change");
                        $("#urgency_type_f").select2({width:'100%'}).val(data.data.urgent).trigger("change");
                      }
                      else
                      {
                        $("#urgency_f").select2({width:'100%'}).val("Not Urgent").trigger("change");
                        //$(".urgent_type").addClass('hidden');
                      }
                      $("#uom_f").val(data.data.uom);
                      $("#specs").val(data.data.specs);
                      $("#date_needed").val(data.data.date_needed);
                      $("#id_item").val(data.data.id);
                      //var new_date1 = moment(data.data.date_needed, "MMM DD, YYYY");
                      //$("#date_needed").val( new_date1.format("MMM DD, YYYY"));
                   },
                   error: function(jqXHR, textStatus, errorThrown) {
                       alert('Error get data from ajax');
                   }
               });
             }

             function urgent() {
               if($("#urgency_f").val()=="Urgent")
               {
                  $("#urgency_type_f").prop('disabled',false);
               }else{
                  $("#urgency_type_f").prop('disabled',true);
                  //$("#date_needed").val('');
                  $("#date_needed").prop('disabled',true);
               }
             }


             function purpose()
             {
              if($("#purpose_item").val()=="Others")
               {
                  $("#other_purpose").removeClass('hidden');
               }else{
                  $("#other_purpose").addClass('hidden');
                  $("#other_purpose").val('');
               }
             }
            </script>
            <!-- ###############MODAL FORM ITEMS############### -->
            <div class="modal fade" id="modal_form_item" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Add Item</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_detils" class="form-horizontal">
                      <input name="id_item" id="id_item" type="hidden">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-2">Item</label>
                          <div class="col-md-9">
                            <input type="text" name="item_f" id="item_f" onchange="" class="form-control">
                            <div id="items_v"></div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="control-label col-md-2 col-xs-12 col-sm-12">Quantity</label>
                          <div class="col-md-2 col-xs-6 col-sm-6">
                            <input name="quantity_f" id="quantity_f" placeholder="" class="form-control" type="text">
                            <div id="quantity_v"></div>
                          </div>
                          <label class="control-label col-sm-1 col-xs-12 col-sm-12">UOM</label>
                          <div class="col-md-3 col-xs-6 col-sm-6">
                            <input name="uom_f" id="uom_f" placeholder="" class="form-control" type="text">
                            <div id="uom_v"></div>
                          </div>
                          <input type="hidden" class="form-control" placeholder="" name="last_id" id="last_id" />
                          <label class="control-label col-sm-1 col-xs-12 col-sm-12">CAT</label>
                          <div class="col-md-3 col-xs-6 col-sm-6">
                            <select class="form-control" name="category_f" id="category_f" style="width: 100% !important;">
                                          <option selected disabled>Select</option>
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
                            <div id="uom2_v"></div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="control-label col-md-2 col-xs-12 col-sm-12">Urgency</label>
                          <div class="col-md-3 col-xs-6 col-sm-6">
                            <select class="form-control" name="urgency_f" id="urgency_f" onchange="urgent()" style="width: 90% !important;">
                              <option selected disabled>Select</option>
                              <option value="Urgent" >Urgent</option>
                              <option value="Not Urgent" >Not Urgent</option>
                            </select>
                            <div id="quantity_v"></div>
                          </div>
                          <div class="col-md-3 col-xs-6 col-sm-6 urgent_type">
                          <!-- <div class="col-md-3 col-xs-6 col-sm-6 urgent_type"> -->
                            <select class="form-control" name="urgency_type_f" id="urgency_type_f" style="width: 90% !important;">
                                          <option selected disabled>Select</option>
                                                    <option value="Safety" >Safety</option>
                                                    <option value="Stop Operation" >Stop Operation</option>
                                                    <option value="Last Item" >Last Item</option>
                                        </select>
                          </div>
                          <div class="col-md-4 col-sm-6">
                            <div class="input-group date dt_ndd" id="datef">
                                                        <input type="text" class="form-control" name="date_needed" id="date_needed"  />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                            <div id="uom_v"></div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="control-label col-md-2">Specification</label>
                          <div class="col-md-9">
                            <textarea name="specs" id="specs" placeholder="" class="form-control" rows="2"></textarea>
                            <div id="description_v"></div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnSaveContentTempItems" type="button" onclick="save_item()" class="btn btn-primary">Save</button>
                    <button id="btnCloseModalItems" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->

            <!-- ###############MODAL FORM EDIT############### -->
            <div class="modal fade" id="modal_form_edit" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Edit Remarks</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_edit" class="form-horizontal">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="col-md-12">Please indicate the changes and reason for editing this Shipping Advice.</label>
                        </div>
                        <div class="form-group">
                          <div class="col-md-12"> 
                            <textarea name="last_edited_remarks" placeholder="" class="form-control" rows="6"></textarea>
                            <div name="last_edited_remarks_v"></div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnEditSA" type="button" onclick="edit_SA()" class="btn btn-primary">Save</button>
                    <button id="btnCloseEditSA" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->