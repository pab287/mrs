
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <!-- Main content -->
  <section class="content">
    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">
        </h3>
        <div class="box-tools pull-right">
        </div>
      </div>
      <div class="box-body">

         <div class="form-group">
          <div class="row text-center">   
           <form action="#" id="pr_head_form" class="form-horizontal">

            
          <label class="control-label col-md-1 form-inline"><small>Supplier :</small></label>
                                            <div class="col-md-3 employee">
                                               <input type="text" class="form-control" name="supplier_name" id="supplier_name">
                                                <input type="text" class="form-control" name="supplier_id" id="supplier_id"> 
                                                <input type="hidden" class="form-control" name="supplier_id" id="supplier_id"> 
                                              <!--   <select name="supplier_name" onchange="supplier_filter()" class="form-control" id="supplier_name">
                                                     <option selected disabled>Select Supplier</option>
                                                     <?php 

                                                    
foreach($suppliers as $row) {
 echo '<option value="'.$row->id.'">'.$row->supplier_name.' '.'[ '.$row->category.']</option>'; 
}

?> 

                                                </select> -->
                                            </div>

                                           <label class="control-label col-md-1"><small><abbr title="Material Request Control Number">Company:</abbr></small></label>
                                             <div class="col-md-3 delivery">
                                                <select name="company" class="form-control" id="company"  style="width:100%;">
                                                    <option selected disabled>Select Project </option>
                                                    <?php foreach($project as $row) { echo '<option value="'.$row->code.'">'.$row->desc.'</option>'; } ?>
                                                    <option value="other">Other Project</option>
                                                </select>
                                            </div>  

                                            <label class="control-label col-md-1"><small><abbr title="Material Request Control Number">Terms:</abbr></small></label>
                                             <div class="col-md-2 mrs_controlno">
                                              <select class="form-control" name="term" id="term">
                                                <option value="COD">COD</option>
                                                <option value="60 days">60 days</option>
                                                <option value="30 days">30 days</option>
                                                <option value="15 days">15 days</option>
                                              </select>
                                            </div> 
                                                  <input type="hidden" name="id" id="id">                                            
          </div>
      </div>
     <div class="form-group">
          <div class="row text-center">                                          
                                            <label class="control-label col-md-1"><small><abbr title="Material Request Control Number">Address</abbr></small></label>
                                             <div class="col-md-3 mrs_no">
                                              <textarea class="form-control" name="address" id="address" row="3"></textarea>
                                            </div> 

                                            <label class="control-label col-md-1"><small><abbr title="Material Request Control Number">Contact Person:</abbr></small></label>
                                             <div class="col-md-2 contactperson">
                                                <input type="text" class="form-control" name="contactperson" placeholder="" id="contactperson" maxlength="150" />
                                            </div> 

                                           <div class="form-group" id="date_needed1">
                                                    <label class="control-label col-sm-2"><small>Date Required:</small> </label>
                                                    <div class="input-group date col-md-2 dt_ndd">
                                                        <input type="text" class="form-control" name="date_required" id="date_required" />
                                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                    </div>
                                                </div>

          </div>
      </div>

    </form>
<button type="button" class="btn btn-success" onclick="save()" id="btnsave">Save</button>
<button id="btnComment" onclick="openComment()" type="button" class="btn btn-warning "><span class="glyphicon glyphicon-th-large"></span> Remarks</button>

<?php
          for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "approve_po") {
                      echo '<button id="btnComment" onclick="btnapprovedpo()" type="button" class="btn btn-primary " ><i class="fa fa-user-secret" aria-hidden="true"></i> Approve</button>';
                }
              }
          ?>

          <?php
          /*for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "deny_po") {
                      echo '<button id="btnComment" onclick="btnholdpo()" type="button" class="btn btn-info " ><span class="glyphicon glyphicon-th-large"></span> Hold</button>';
                }
              }*/
          ?>

          <?php
          /*for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "hold_po") {
                      echo '<button id="btnComment" onclick="btndeny()" type="button" class="btn btn-danger " ><span class="glyphicon glyphicon-th-large"></span> Deny</button>';
                }
              }*/
          ?>

     <hr>

        <div class="row"  id="tblforpr">
          
          <div class="col-md-6">
  <h4><span class="label label-default">Pending PR</span></h4>
            <div class="table-responsive">
          <div class="table-responsive">

            <div id="toolbar">
            <div class="form-inline" role="form">
               <!--  <div class="form-group">
                    <span>Offset: </span>
                    <input name="offset" class="form-control w70" type="number" value="0">
                </div>
                <div class="form-group">
                    <span>Limit: </span>
                    <input name="limit" class="form-control w70" type="number" value="5">
                </div>
                <div class="form-group">
                    <input name="search" class="form-control" type="text" placeholder="Search">
                </div> -->
                

      <!-- <button id="addmultipleitem"  disabled type="button" class="btn btn-default"  onclick="addmultiple()">ADD</button> -->
                <!-- Single button -->
<div class="btn-group">
  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Action <span class="caret"></span>
  </button>
  <ul class="dropdown-menu">
    <li><button type="button" class="btn btn-xs btn-primary" onclick="addmultiple()">ADD</button></li>
    <li><a href="#" onclick="removemultiple()">Remove</a></li>
  </ul>
</div> 

  




                <div class="form-group">
                    <input name="searchmrsno"  id="searchmrsno" class="form-control" type="text" placeholder="Search">
                </div>
                <button id="searchmrsbtn" disabled  type="submit" class="btn btn-danger" onclick="searchmrsno()">Search MRS #</button>
            </div>
        </div>
            <table id="table"  data-toolbar="#toolbar" data-toggle="table" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-unique-id="ui"
                   data-pagination="true" data-filter-control="true" data-page-size="5"
                   data-page-list="[5, 10, 20, 30, ALL]"  >
              <thead>
                <tr>
                  <!-- <th data-field="sc" data-filter-control="select">Stock Code</th> -->
                  <!-- <th data-field="ck"><input type="checkbox" id="chk" onchange="checkAll(this)" name="chk[]" /></th> -->
                  <th data-field="ck">bmrsbody id</th>
                  <th data-field="state" data-checkbox="true"></th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <!-- <th data-field="rsno" data-filter-control="input">RS No</th> -->
                  <th data-field="status" data-filter-control="input">Status</th>
                  <th data-field="supp" data-filter-control="input">Suppliers</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="ui" data-filter-control="input">Unique id</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
          </div>


          <div class="col-md-6">
            <div class="table-responsive">
          <div class="table-responsive">

            <div id="toolbar2">
            <div class="form-inline" role="form">
           
                <button id="sendemailbtn" type="button" class="btn btn-default" onclick="send_email()">SEND PR</button> 
            </div>
        </div>
            <table id="tblprbody"  data-toolbar="#toolbar2" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" 
                   data-pagination="true" data-filter-control="true" data-page-size="5"
                   data-page-list="[5, 10, 20, 30, ALL]"  >
              <thead>
                <tr>
                  <!-- <th data-field="ck"><input type="checkbox" onchange="checkAll(this)" name="chk2[]" /></th> -->
                  <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
          </div>
          <hr>
        </div>


 <div class="row hidden" id="cmdtbl">
          <div class="col-md-6">
            <div class="table-responsive">
          <div class="table-responsive">

            <div id="toolbar3">
            <div class="form-inline" role="form">
              <div class="btn-group">
  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Action <span class="caret"></span>
  </button>
  <ul class="dropdown-menu">
    <li><!-- <a href="#" onclick="addmultiple_pr()">ADD</a> --><button type="button" class="btn btn-xs btn-success" onclick="addmultiple_pr()">ADD</button></li>
    <li><!-- <a href="#" onclick="addmultiple_pr()">ADD</a> --><button type="button" class="btn btn-xs btn-warning" onclick="holdmultiple_pr()">HOLD</button></li>
    <li><!-- <a href="#" onclick="addmultiple_pr()">ADD</a> --><button type="button" class="btn btn-xs btn-danger" onclick="denymultiple_pr()">DENY</button></li>
    <li><a href="#" onclick="removemultiple_pr()">Remove</a></li>
  </ul>
</div> 
                <button id="Approvedbtn"   type="button" class="btn btn-warning"  onclick="openComment()">Remarks</button>
            </div>
        </div>
            <table id="tblprlistitems"  data-toolbar="#toolbar3" data-toggle="table" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-unique-id="ui"
                   data-pagination="true" data-filter-control="true" data-page-size="5"
                   data-page-list="[5, 10, 20, 30, ALL]"  >
              <thead>
                <tr>
                  <!-- <th data-field="cb"><input type="checkbox" id="cb_pr" onchange="checkAllpr()" /></th> -->
                  <th data-field="state" data-checkbox="true"></th>
                  <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="ui" data-filter-control="input">UI</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="status" data-filter-control="input">Status</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
          </div>


          <div class="col-md-6">
            <div class="table-responsive">
          <div class="table-responsive">

            <div id="toolbar4">
            <div class="form-inline" role="form">
           
            </div>
        </div>
            <table id="tblselectedpritem"  data-toolbar="#toolbar4" data-toggle="table" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" 
                   data-pagination="true" data-filter-control="true" data-page-size="5"
                   data-page-list="[5, 10, 20, 30, ALL]"  >
              <thead>
                <tr>
                  <!-- <th data-field="ck"><input type="checkbox" onchange="checkAll(this)" name="chk2[]" /></th> -->
                  <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="status" data-filter-control="input">Status</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
          </div>
              <hr>
        </div>

        <!--xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx-->
    
 <div class="row hidden" id="tblforpoapproved">
  <hr>
          <div class="col-md-6">
  <h4><span class="label label-success">Approved <progress value="" max=""></progress></span></h4>
            <div class="table-responsive">
          <div class="table-responsive">

           
            <div id="toolbar5">
            <div class="form-inline" role="form">
                 <button id="Approvedbtnpo"   type="button" class="btn btn-primary btn-sm"  onclick="addmultipleforpo()">ADD</button>
            <!--   <div class="btn-group">
  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Action <span class="caret"></span>
  </button>
  <ul class="dropdown-menu">
    <li><button type="button" class="btn btn-xs btn-success" onclick="addmultiple_pr()">ADD</button></li>
    <li><button type="button" class="btn btn-xs btn-warning" onclick="holdmultiple_pr()">HOLD</button></li>
    <li><button type="button" class="btn btn-xs btn-danger" onclick="denymultiple_pr()">DENY</button></li>
    <li><a href="#" onclick="removemultiple_pr()">Remove</a></li>
  </ul>
</div> -->
             
            </div>
        </div>
           <table id="tblforpo"   data-toolbar="#toolbar5" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" 
                   data-pagination="true" data-filter-control="true"  data-unique-id="ui"  data-show-toggle="true"
                   data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true"  data-sort-name="name" data-sort-order="desc">
              <thead>
                <tr>
                  <th data-field="state" data-checkbox="true"></th>
                   <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="status" data-filter-control="input">Status</th>
                  <th data-field="ui" data-filter-control="input">Status</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>  
       
        </div>
          </div>
        </div>


          <div class="col-md-6">
            <div class="table-responsive">
          <div class="table-responsive">

            <div id="toolbar6">
                 <button id="sendbtnpo" disabled type="button" class="btn btn-success btn-sm"  onclick="send_email_po()">SEND PO</button>
            <div class="form-inline" role="form">
           
            </div>
        </div>
            <table id="tblselectedpoitem"  data-toolbar="#toolbar6" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" 
                   data-pagination="true" data-filter-control="true" data-page-size="5"
                   data-page-list="[5, 10, 20, 30, ALL]"  >
              <thead>
                <tr>
                  <!-- <th data-field="state" data-checkbox="true"></th> -->
                  <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <!-- <th data-field="status" data-filter-control="input">Status</th> -->
                  <th data-field="ui" data-filter-control="input">Status</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
          </div>
           <hr>
        </div>

         
        <!--xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx-->

    <div class="table-responsive hidden" id="tblfinance">
          <div class="col-lg-12">
            <div id="toolbar8">
        </div>
            <table id="tblforfinance"   data-toolbar="#toolbar8" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" 
                   data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"  data-show-toggle="true"
                   data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true"  data-sort-name="name" data-sort-order="desc">
              <thead>
                <tr>
                   <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="status" data-filter-control="input">Status</th>
                  <!-- <th data-field="action" data-filter-control="input">Action</th> -->
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div> 

         <div class="table-responsive hidden">
          <div class="col-lg-12">
            <div id="toolbar7">
     <h4><span class="label label-info">Items for Purchase</span></h4>
        </div>
            <table id="tblapprovedpo"   data-toolbar="#toolbar7" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" 
                   data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"  data-show-toggle="true"
                   data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true"  data-sort-name="name" data-sort-order="desc">
              <thead>
                <tr>
                   <th data-field="mrsno" data-filter-control="input">MRS No.</th>
                  <th data-field="sc" data-filter-control="input">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="brand" data-filter-control="input">Brand</th>
                  <th data-field="status" data-filter-control="input">Status</th>
                  <th data-field="action" >Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div> 
</section>
</div>
        <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/select2/select2.min.css">
<script src="<?php echo base_url();?>assets/plugins/select2/select2.min.js"></script>
        <script type="text/javascript">
          var save_method;
          var table;
          var getMrsDetailId;
          var getMrsId;
          var f = 1;
          var pr_id;
          $(document).ready(function() {
            
            configCalendarControl();
            suppliersFilter();
            //$("#supplier_name").select2();
            $("#term").select2();
            $("#company").select2();
            $('#table').bootstrapTable();
            $('#tblselectedpritem').bootstrapTable();

             $('#table').bootstrapTable('hideColumn', 'ui');
             $('#tblprlistitems').bootstrapTable('hideColumn', 'ui'); 
             $('#table').bootstrapTable('hideColumn', 'ck');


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

            if("<?php echo $id; ?>"==249)
            {
              $("#tblforpr").addClass('hidden');
              $("#btnsave").prop('disabled',true);
              $("#btnComment").prop('disabled',true);              
            }

            if("<?php echo $id; ?>"==249)
            {
              $("#tblforpoapproved").addClass('hidden');
            }

            

          <?php

          for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_pr_for_approval") {
          ?> 
              //$("#cmdtbl").removeClass('hidden');
              $("#tblofapprovedpo").removeClass('hidden');
          <?php
                }
            }
          ?>

          param_id = getUrlParameter('id');
          <?php

          for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "finance_view_tbl") {
          ?>
              tbl_for_finance(param_id);
              $("#tblfinance").removeClass('hidden');
              $("#tblforpr").addClass('hidden');
              $("#tblforpoapproved").addClass('hidden');
          <?php
                }
            }
          ?>

         


            $("#id").val(param_id);
            if(param_id!=null){
              pr_id = param_id;
            }
          loads(param_id);
          body_for_po_list(param_id);
          approved_po(param_id);

          $('#commentField').keypress(function(e) {
         var key = e.which;
         if (key == 13) // the enter key code
         {
             saveComment();
             $("#commentField").val('');
             return false;
         }
     });

displayComment();


          });


           function checkAll(ele) {
     var checkboxes = document.getElementsByTagName('input');
       
     if (ele.checked) {
         for (var i = 0; i < checkboxes.length; i++) {
             if (checkboxes[i].type == 'checkbox') {
                 checkboxes[i].checked = true;
             }
         }
     } else {
         for (var i = 0; i < checkboxes.length; i++) {
             console.log(i)
             if (checkboxes[i].type == 'checkbox') {
                 checkboxes[i].checked = false;
             }
         }
     }
 
    //uncheck "select all", if one of the listed checkbox item is unchecked
    /*if($("#chk").prop('checked')){ //if this item is unchecked
        $(".items_for_pr").prop('checked', true); //change "select all" checked status to false
    }

    if(!$("#chk").prop('checked')){ //if this item is unchecked
        $(".items_for_pr").prop('checked', false); //change "select all" checked status to false
    }*/
 }

    function checkAllpr(ele) {
       if($("#cb_pr").prop('checked')){ //if this item is unchecked
        $(".pr_items").prop('checked', true); //change "select all" checked status to false
    }

    if(!$("#cb_pr").prop('checked')){ //if this item is unchecked
        $(".pr_items").prop('checked', false); //change "select all" checked status to false
    }
 }

          function loads (id) {

            $.ajax({
              url: "<?php echo site_url('Pr_head/ajax_edit')?>/"+id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {

              
               //  $('#supplier_name').select2().val(data.data.supplier).trigger("change");
               // $("#supplier_name").val(data.data.supplier_name);
                $("#delivery").val(data.data.delivery);
                $("#terms").val(data.data.term);
                $("#address").val(data.data.address);
                $('#company').select2().val(data.data.company).trigger("change");
                $("#contactperson").val(data.data.contact_person);
                $("#date_required").data("DateTimePicker").date(new Date(data.data.req_date));
                $("#searchmrsbtn").prop('disabled',false);
                $("#addmultipleitem").prop('disabled',false)

                if(data.data.pr_status=="Finance Approved")
                {
                  $("#sendbtnpo").prop("disabled",false);
                }
                

                body_pr_list(id);
                body_pr_list2(id);
                selected_pr_items(id);
                for_po_items(id);
              },
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });
          }

          function body_pr_list (id) {
            $.ajax({
                  url: "<?php echo site_url('Pr_head/ajax_get_pr_body')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                      };
                    }
                    $('#tblprbody').bootstrapTable({
                      data: a
                    });

                    $('#tblprbody').bootstrapTable('load', a);

                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function body_pr_list2 (id) {
            $.ajax({
                  url: "<?php echo site_url('Pr_head/ajax_get_pr_body2')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                        "cb": data.data[x][6],
                        "ui": data.data[x][7],
                        "status":  data.data[x][8],
                      };
                    }
                    $('#tblprlistitems').bootstrapTable({
                      data: a
                    });

                    $('#tblprlistitems').bootstrapTable('load', a);

                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function selected_pr_items (id) {
            $.ajax({
                  url: "<?php echo site_url('Pr_head/get_approved_pr')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                        "status": data.data[x][7],
                      };
                    }
                    $('#tblselectedpritem').bootstrapTable({
                      data: a
                    });

                    $('#tblselectedpritem').bootstrapTable('load', a);

                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function tbl_for_finance (id) {
            $.ajax({
                  url: "<?php echo site_url('Pr_head/finance_filter')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                        "status": data.data[x][7],
                        "action": data.data[x][8],
                      };
                    }
                    $('#tblforfinance').bootstrapTable({
                      data: a
                    });

                    $('#tblforfinance').bootstrapTable('load', a);

                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function for_po_items (id) {
            $.ajax({
                  url: "<?php echo site_url('Pr_head/get_approved_pr2')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                        "status": data.data[x][7],
                        "ui": data.data[x][8],
                      };
                    }
                    $('#tblforpo').bootstrapTable({
                      data: a
                    });

                    $('#tblforpo').bootstrapTable('load', a);



          $('#tblforpo').bootstrapTable('hideColumn', 'ui'); 


                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function viewSuppliers  (id) {
              $("#modalViewSupplier").modal('show');     
                  $.ajax({
                   url: "<?php echo site_url('Mrs/get_suppliers')?>/" + id,
                   type: "POST",
                   dataType: "JSON",
                   success: function(data) {
                   $('#viewSuppliertbl').bootstrapTable('destroy');
                       var a = new Array();
                       for (x = 0; x < data.data.length; x++) {
                           a[x] = {
                               "sup": data.data[x][0],
                               "br": data.data[x][1],
                               "price": data.data[x][2],
                           };
                       }
                       $('#viewSuppliertbl').bootstrapTable({
                           data: a
                       });
                       $('#viewSuppliertbl').bootstrapTable('hideColumn', 'id');
                   },
                   error: function(jqXHR, textStatus, errorThrown) {
                       alert('Error get data from ajax');
                   }
               });
           }

           function addmultiple()
           {

            
              var tbl = $('#table').bootstrapTable('getSelections');             
                  //   console.log(tbl);

              $.each( tbl, function( key, value ) {
         
                                $.ajax({
                                 url: "<?php echo site_url('Pr_head/ajax_add_item_pr')?>/" + value.ck+"/"+pr_id+"/"+value.ui,
                                 type: "POST",
                                 dataType: "JSON",
                                 success: function(data) {

               $('#table').bootstrapTable('removeByUniqueId', value.ui);
                                 body_pr_list(pr_id);

                                 
                                 },
                                 error: function(jqXHR, textStatus, errorThrown) {
                                     alert('Error get data from ajax');
                                 }
                             });
                });  
          
           }

           function removemultiple ()
           {
              var tbl = $('#table').bootstrapTable('getSelections'); 
   

              
                    //   console.log(tbl);

              $.each( tbl, function( key, value ) {
                alert(value.ck);
                                $.ajax({
                                 url: "<?php echo site_url('Pr_head/remove_multiple_tbl_only')?>/" + value.ck+"/"+pr_id,
                                 type: "POST",
                                 dataType: "JSON",
                                 success: function(data) {

                     $('#table').bootstrapTable('removeByUniqueId', value.ui);
                                       body_pr_list(pr_id);

                                       
                                       },
                                       error: function(jqXHR, textStatus, errorThrown) {
                                           alert('Error get data from ajax');
                                       }
                                   });

                                    });


                   }

                    function configCalendarControl() {
                      var d = new Date();
                      var y = d.getFullYear();
                      var m = d.getMonth()+1;
                      var t = d.getDate();
                       $("#date_required").datetimepicker({
                           format: "MMM DD, YYYY",
                           locale: "en",
                           allowInputToggle: true,
                           /*disabledDates: [
                              new Date(y, m - 1, t),
                              new Date(y, m - 1, t+1),
                              new Date(y, m - 1, t+2),
                              new Date(y, m - 1, t+3),
                              new Date(y, m - 1, t+4),
                              new Date(y, m - 1, t+5),
                              new Date(y, m - 1, t+6),
                              new Date(y, m - 1, t+7),
                          ]*/
                       });
            }

            function addmultiple_pr()
           {

            
              var tbl = $('#tblprlistitems').bootstrapTable('getSelections');             
                  //   console.log(tbl);

              $.each( tbl, function( key, value ) {
                $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_set_pr_approve')?>/" + value.ui,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                        selected_pr_items(pr_id);
                body_pr_list2(param_id);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
                     
                });  
          
           }

           function holdmultiple_pr()
           {

            
              var tbl = $('#tblprlistitems').bootstrapTable('getSelections');             
                  //   console.log(tbl);

              $.each( tbl, function( key, value ) {
                $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_set_pr_Hold')?>/" + value.ui,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                        selected_pr_items(pr_id);
                body_pr_list2(param_id);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
                     
                });  
          
           }

            function denymultiple_pr()
           {

            
              var tbl = $('#tblprlistitems').bootstrapTable('getSelections');             
                  //   console.log(tbl);

              $.each( tbl, function( key, value ) {
                $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_set_pr_deny')?>/" + value.ui,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                        selected_pr_items(pr_id);
                body_pr_list2(param_id);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
                     
                });  
          
           }

     function suppliersFilter() {


$("#supplier_name").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "<?php echo site_url('Suppliers/search_supplier2')?>",
                data: {
                    term: $("#supplier_name").val()
                },
                dataType: "json",
                type: "POST",
                success: function(data) {
                     var cp;
                     var add;
                     var id;
                    var resp = $.map(data, function(obj) {
                            cp = obj.supplier_name
                            add = obj.address
                            id = obj.id


                        return obj.supplier_name;
                    });
                    response(resp.slice(0, 5));

                    $("#supplier_name").focusout(function() {
                         $("#address").val(add);
                         $("#supplier_id").val(id);
                         $("#contactperson").val(cp);

                     });
                }
            });
        },
        minLength: 2
    });
 }


  function save() {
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

          param_id = getUrlParameter('id');
     var url;
     if (param_id == null) {
         url = "<?php echo site_url('Pr_head/ajax_add')?>";
     } else {
         url = "<?php echo site_url('Pr_head/ajax_update')?>";
     }
        if(requiredfields()!="empty")
        {
            $.ajax({
             url: url,
             type: "POST",
             data: $('#pr_head_form').serialize(),
             dataType: "JSON",
             success: function(data) {
                pr_id=data.pr_head_id;
                $("#searchmrsbtn").prop('disabled',false);
                $("#addmultipleitem").prop('disabled',false);               

                if(param_id == null){
                    location = "<?php echo site_url('Pr_head')?>?id="+data.pr_head_id;
                }

                var notify = $.notify('<strong>Success:</strong> Saved!', {
                     type: 'success',
                     allow_dismiss: true
                 });

             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error adding Items / update data');
             }
         });
        } else{
          alert("Check Fields!");
        }
         
 }

 function searchmrsno () {
   
    $.ajax({
              url: "<?php echo site_url('Pr_head/ajax_list')?>/"+$("#searchmrsno").val(),
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table

                var a = new Array();
                console.log(data);
                for (x = 0; x < data.data.length; x++) {
                  a[x] = {
                    //"sc": data.data[x][0],
                    "item": data.data[x][0],
                    "mrsno": data.data[x][1],
                    //"rsno": data.data[x][3],
                    "status": data.data[x][4],
                    "supp": data.data[x][2],
                    "action": data.data[x][5],
                    "ck": data.data[x][6], //data.data[x][6],
                    "brand": data.data[x][7],
                    "price": data.data[x][8],
                    "ui":data.data[x][9]
                  };
                }


                if(f==1){
                    $('#table').bootstrapTable({
                        data: a
                     });

                    $('#table').bootstrapTable('load', a);
                //$('#table').bootstrapTable('hideColumn', 'ui');
                 
                }
 
                
                if(f==2){


                    $('#table').bootstrapTable('append', a);

                   // $('#table').bootstrapTable('load', a);
                //$('#table').bootstrapTable('hideColumn', 'ui');
                }

          
                    f=2;

                },
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });

     // f=2;
 }

 function additem (id,unique_id,supp_id) {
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

          param_id = getUrlParameter('id');
   $.ajax({
             url: "<?php echo site_url('Pr_head/ajax_add_item_pr')?>/"+id+"/"+pr_id+"/"+supp_id,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
                  //alert('added');
                  $('#table').bootstrapTable('removeByUniqueId', unique_id);
                    body_pr_list(param_id);
                  
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error adding Items / update data');
             }
         });
 }


 function del_pr_body (id) {
  if (confirm('Are you sure delete this data?')) {
              // ajax delete data to database
              $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_delete_pr_body')?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    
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

          param_id = getUrlParameter('id');
          body_pr_list(param_id);
          selected_pr_items(param_id);
           for_po_items (param_id);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
            }
 }



 function send_email () {
  $('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
   $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_send_email')?>/" + pr_id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('#modal_form_loading').modal('hide');
                        
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
 }

 function sel_pr_body (id) {
   $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_set_pr_approve')?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    
                        selected_pr_items(pr_id);
                body_pr_list2(param_id);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
 }

 function edit_pr_body  (id) {
   $("#modal_form_edit_approved_po").modal('show');

      $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_edit_get_po_body')?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $("#pr_price").val(data.data.price);
                    $("#pr_body_id").val(data.data.id);
                    $("#pr_qty").val(data.data.qty);
                    $("#pr_brand").val(data.data.brand);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
 }


 function update_pr_body  () {

      $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_update_po_body')?>",
                type: "POST",
                data: $('#form_pr_item_detail').serialize(),
                dataType: "JSON",
                success: function(data) {
   $("#modal_form_edit_approved_po").modal('hide');
   for_po_items(pr_id);
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
 }

 function openremarks () {
   $("#modal_remarks").modal('show');
 }

 function save_remarks () {
  
   $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_remarks')?>/"+pr_id,
                type: "POST",
                data: $('#form_remarks').serialize(),
                dataType: "JSON",
                success: function(data) {
   $("#modal_remarks").modal('hide');

                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
 }

 function openComment() {
     $("#modal_comment").modal('show');
 }

   function send_email_po () {
    $('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
   $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_send_email_po')?>/" + pr_id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('#modal_form_loading').modal('hide');
                        
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
 }

  function displayComment() {
     $.ajax({
         url: "<?php echo site_url('Comments/ajax_view_comment/')?>/" + pr_id,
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
         //data: $('#comment_form').serialize(), //$('#form_detils').serialize(),
         data:{
          message:$('#commentField').val(),
          mrsdetails_id:pr_id,
         },
         dataType: "JSON",
         success: function(data) {
             displayComment(data.mrsid);
         },
         error: function(jqXHR, textStatus, errorThrown) {
             alert('Error adding Items / update data');
         }
     });
 }

  function addmultipleforpo()
           {            
              var tbl = $('#tblforpo').bootstrapTable('getSelections');             
                  //   console.log(tbl);
              $.each( tbl, function( key, value ) {
                $.ajax({
                url: "<?php echo site_url('Pr_head/ajax_update_po_for_approval')?>/" + value.ui+"/"+pr_id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                        $('#tblforpo').bootstrapTable('removeByUniqueId', value.ui);
                        body_for_po_list(pr_id);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });                     
                });            
           }


           function body_for_po_list (id) {
           $.ajax({
                  url: "<?php echo site_url('Pr_head/get_approved_po')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                        //"status": data.data[x][7],
                        "ui": data.data[x][8],
                      };
                    }
                    $('#tblselectedpoitem').bootstrapTable({
                      data: a
                    });

                    $('#tblselectedpoitem').bootstrapTable('load', a);
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function approved_po (id) {
           $.ajax({
                  url: "<?php echo site_url('Pr_head/display_approved_po')?>/"+id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    var a = new Array();
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "item": data.data[x][2],
                        "mrsno": data.data[x][0],
                        "sc": data.data[x][1],
                        "action": data.data[x][5],
                        "brand": data.data[x][4],
                        "price": data.data[x][3],
                        //"status": data.data[x][7],
                        "ui": data.data[x][8],
                      };
                    }
                    $('#tblapprovedpo').bootstrapTable({
                      data: a
                    });

                    $('#tblapprovedpo').bootstrapTable('load', a);
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

          function btnapprovedpo()
          {
            $.ajax({
                  url: "<?php echo site_url('Pr_head/ajax_finance_approved')?>/"+pr_id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {
                       var notify = $.notify('<strong>Success:</strong> Approved!', {
                     type: 'success',
                     allow_dismiss: true
                 });

                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
          }

  function requiredfields() {
     var suppliers = $("#supplier_name").val();
     var delivery = $("#delivery").val();
     var address = $("#address").val();
     var date_required = $("#date_required").val();
     var contactperson = $("#contactperson").val();
     var company = $("#company").val();

     if (suppliers == "" || address == ""  || contactperson == "" || company == null ) {
         return "empty";
     } else {
         return true;
     }
 }

 function supplier_filter() {

    $.ajax({
              url: "<?php echo site_url('Suppliers/ajax_edit')?>/"+$("#supplier_name").val(),
              type: "POST",
              dataType: "JSON",
              success: function(data) {

                             
                         $("#supplier_id").val(data.id);
                         $("#contactperson").val(data.contactperson); 
                         $("#address").val(data.address);  
              },
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });

 }

        </script>
      <!-- /.content -->
      <div class="modal fade" id="fakeModal" role="dialog">
        <div class="modal-dialog modal-sm">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;
              </button>
              <h4 class="modal-title">Sending Email
              </h4>
            </div>
            <div class="modal-body">
              <p>Sending Please Wait.
              </p>
            </div>
            <div class="modal-footer">
            </div>
          </div>
        </div>
      </div>
    <!-- /.content-wrapper -->

        <!-- Modal Suppliers -->
<div id="modalViewSupplier" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Suppliers</h4>
      </div>
      <div class="modal-body">
       <div class="table-responsive">
                <table id="viewSuppliertbl" class="table table-striped table-bordered table-condensed" 
                cellspacing="0" width="100%" data-mobile-responsive="true" data-search="true" 
                data-page-size="3"
                 data-pagination="true" 
                 data-unique-id="id" data-page-list="[1, 2, 3, 10, ALL]" >
                    <thead>
                        <tr>
                            <th data-field="sup">Supplier </th>
                            <th data-field="br">Brand</th>
                            <th data-field="price">Price </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap modal for item -->
<div class="modal fade" id="modal_form_edit_approved_po" role="dialog">
    <div class="modal-dialog modal-lg modal-full-dialog">
        <div class="modal-content modal-full-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;
          </span>
                </button>
                <h3 class="modal-title">Edit
        </h3>
            </div>
            <div class="modal-body form">

                <div class="panel panel-warning">

                    <div class="panel-heading clearfix">
                        <h4 class="panel-title pull-left padding-top-7-5">Item Detail's</h4>
                        <div class="btn-group pull-right">
                        </div>
                    </div>
                    <div class="panel-body" id="form_item_detail">
                        <form action="#" id="form_pr_item_detail" class="form-horizontal">
                            <div class="form-body" id="detailDiv"> 
                                <div class="form-group">
                                  <input type="hidden" name="pr_body_id" id="pr_body_id">
                                    <label class="control-label col-md-1"><small>Price:</small></label>
                                    <div class="col-md-3">
                                        <input name="pr_price" id="pr_price" placeholder="Price" class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-1"><small>Brand:</small></label>
                                    <div class="col-md-3">
                                        <input name="pr_brand" id="pr_brand" placeholder="Brand" class="form-control" type="text">
                                    </div>
                                </div>

                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>         
            <div class="modal-footer footer-supp">
                <button type="button" id="btnSaveItems" onclick="update_pr_body()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

            <!-- /.content -->
        </div>
    </div>
</div>


<!-- Bootstrap modal for item -->
<div class="modal fade" id="modal_remarks" role="dialog">
    <div class="modal-dialog modal-lg modal-full-dialog">
        <div class="modal-content modal-full-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;
          </span>
                </button>
                <h3 class="modal-title">Remarks
        </h3>
            </div>
            <div class="modal-body form">

                <div class="panel panel-warning">

                    <div class="panel-heading clearfix">
                        <h4 class="panel-title pull-left padding-top-7-5">Remarks</h4>
                        <div class="btn-group pull-right">
                        </div>
                    </div>
                    <div class="panel-body" id="form_item_detail">
                        <form action="#" id="form_remarks" class="form-horizontal">
                            <div class="form-body" id="detailDiv"> 
                                <div class="form-group">
                                    <div class="col-md-12">
                                       <textarea class="form-control" name="pr_head_remarks" id="pr_head_remarks"></textarea>                                     
                                    </div>
                                </div>                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>         
            <div class="modal-footer footer-supp">
                <button type="button" id="btnSaveItems" onclick="save_remarks()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

            <!-- /.content -->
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

 <!-- ###############MODAL FORM LOADING############### -->
            <div class="modal fade" id="modal_form_loading" role="dialog">
              <div class="modal-dialog" style="margin-top:15%;"> 
                <div class="modal-content">
                  <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                    <h3 class="modal-title">Please wait. Do not refresh or close this page.<br>Saving and email sending in progress...</h3>
                  </div>
                  <div class="modal-body form">
                    <div class="progress active">
                      <div class="progress-bar progress-bar-primary progress-bar-striped" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                        <!-- <span class="sr-only">20% Complete</span> -->
                      </div>
                    </div>
                  </div>
                  <!-- <div class="modal-footer">
                    <button id="btnSaveDestination" type="button" onclick="save_destination()" class="btn btn-primary">Save</button>
                    <button id="btnCloseDestination" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div> -->
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal-->

                    </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper 