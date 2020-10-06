<!-- =============================================== -->
<script type="text/javascript">
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <!-- Main content -->
  <section class="content">
    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">Awarding of Suppliers
        </h3>
        <div class="box-tools pull-right">
          <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
            <i class="fa fa-minus">
            </i>
          </button>
          <button class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
            <i class="fa fa-times">
            </i>
          </button>
        </div>
      </div>
      <div class="box-body">
        <!--- Start of custom details-->
        <br />
        <br />
        <div class="table-responsive">
          <div class="table-responsive">
            <table id="table"  data-toolbar="#toolbar" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" 
                   data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"
                   data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true" >
              <thead>
                <tr>
                  <th data-field="mrsnumber" data-filter-control="select">
                    <abbr title="Material Request Number">
                    </abbr>MRS No.
                  </th>
                  <th data-field="name" data-filter-control="input">Prepared By
                      </th>
                  <th data-field="company" data-filter-control="select">Company
                  </th>
                  <th data-field="item" data-filter-control="input">Item 
                  </th>
                  <th data-field="price">Price
                  </th>
                  <th data-field="suppliers" data-filter-control="input">Supplier
                  </th>
                  <th data-field="status" data-filter-control="select">Status
                  </th>
                  <th data-field="action" style="width:125px;">Action
                  </th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal fade" id="modal_form" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
                <h4 class="modal-title">Item Detail
                </h4>
              </div>
              <div class="modal-body">
                <form action="#" id="canvas_supplier" class="form-horizontal">
                  <input type="hidden" name="crhead_id_supplier" id="crhead_id_supplier" />
                  <input type="hidden" name="mrshead_number" id="mrshead_number" />
                  <input class="hidden" type="text" name="mrsdetailsid" id="mrsdetailsid" />
                  <input class="hidden" type="text" name="itemcode" id="itemcode" />
                  <input class="hidden" type="text" name="crbody" id="crbody" />
                  <div class="form-body">
                    <div class="form-group">
                      <label class="control-label col-md-2">Quantity:
                      </label>
                      <div class="col-md-2">
                        <input type="text" disabled  id="qty" class="form-control"/>
                      </div>
                      <label class="control-label col-md-4">Unity of Measure:
                      </label>
                      <div class="col-md-2">
                        <input type="text" disabled  id="uom" class="form-control"/>
                      </div>  
                    </div>                           
                    <div class="form-group">
                      <label class="control-label col-md-2">Item Code:
                      </label>
                      <div class="col-md-4">
                        <input type="text" disabled  id="item_code" class="form-control"/>
                      </div>  
                      <label class="control-label col-md-2">Description:
                      </label>
                      <div class="col-md-4">
                        <input type="text" disabled  id="desc" class="form-control"/>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-md-2">Specification:
                      </label>
                      <div class="col-md-9">
                        <input type="text" disabled  id="specs" class="form-control"/>
                      </div>
                    </div>
                    <!-- <div class="form-group">
                      <label class="control-label col-md-2">Purpose:
                      </label>
                      <div class="col-md-9">
                        <input type="text" disabled  id="purpose" class="form-control"/>
                      </div>
                    </div> -->
                    <input Type="hidden" name="mrsdetailsid" id="mrssupplierdetailsid"/>
                    <input Type="hidden" name="mrsdetailsid_item_code" id="mrsdetailsid_item_code"/>
                  </div>
                </form>
                <div class="form-group table-responsive">
                  <label class="control-label col-md-12">&nbsp;
                  </label>
                  <div class="col-lg-12">
                    <div id="Itemtoolbar">
                                  <?php
                                          for ($i=0; $i<sizeof($privileges); $i++) { 
                                            if ($privileges[$i]->privilege_name == "Award_award") 
                                            {      
                                              echo  '<div class="dropdown">
                                              <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                              Item Status
                                              <span class="caret"></span>
                                              </button>
                                              <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
                                              <li><a href="#" id="approved"  type="approved">Approved</a></li>
                                              <li><a href="#" id="hold"   type="hold">Hold</a></li>
                                              <li><a href="#" id="cancel" type="cancel">Cancel</a></li>
                                              </ul>
                                              <button type="button" class="btn btn-primary" id="openComment" onclick="openComment()">Open Comment</button>
                                              </div>';
                                            }
                                          }
                                   ?> 
                    </div>
                    <table id="Itemtable" data-toolbar="#Itemtoolbar"  class="table table-striped table-bordered" cellspacing="0" width="100%" 
                           data-mobile-responsive="true" data-pagination="true"  data-id-field="terms" data-unique-id="id" data-row-style="rowStyle"
                           data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true" >
                      <thead>
                        <tr>
                          <th data-field="suppliers" >Supplier 
                          </th>
                          <th data-field="terms" >Terms
                          </th>
                          <th data-field="delivery" >Delivery
                          </th>
                          <th data-field="desc" >Description
                          </th>
                          <th data-field="spec" >Specification
                          </th>
                          <th data-field="price">Price
                          </th>
                          <th data-field="isawareded">Awarded
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <div class="jumbotron" id="commentArea">
                <form action="#" id="comment_form" class="form-horizontal">
                  <textarea class="form-control" row="1" id="commentField" name="message">
                  </textarea>
                  <input type="hidden" name="userid" id="userid" value="<?php echo $userid; ?>"/>
                  <input type="hidden" name="mrsid" id="mrsid"/>
                </form>
                <!-- <button type="submit" onclick="save()" class="btn btn-default" id="saveComment">Comment</button> -->
                <table id="conversationTable"  data-search="true" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                       data-mobile-responsive="true" data-pagination="true"  data-id-field="terms" data-unique-id="id" data-row-style="rowStyle"
                       data-page-list="[1, 2, 3, 10, ALL]" data-show-columns="true" >
                  <thead>
                    <tr>
                      <th data-field="sender" >Sender 
                      </th>
                      <th data-field="comment" >Comment
                      </th>
                      <th data-field="date" >Date
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close
                 
                </button>
              </div>
            </div>
          </div>
        </div>
        <script type="text/javascript">
          var save_method;
          //for save method string
          var table;
          var getMrsDetailId;
          var getMrsId;
          $(document).ready(function() {
             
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

    var getStatus = getUrlParameter('Status');


   
    if(getStatus=="All"){
   
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/view_all_canvased_item/')?>/",
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                console.log(data.data);

                var a = new Array();
                console.log(data);
                for (x = 0; x < data.data.length; x++) {
                  a[x] = 
                    {
                    "mrsnumber": data.data[x][0],
                    "id": data.data[x][1],
                    "item": data.data[x][2],
                    "price": data.data[x][3],
                    "suppliers": data.data[x][4],
                    "status": data.data[x][5],
                    "name": data.data[x][7],
                    "company": data.data[x][8],
                    "action": data.data[x][9],
                  };
                }
                console.log(a);
                $('#table').bootstrapTable({
                  data: a }
                                          );
                $('#table').bootstrapTable('hideColumn', 'id');
              },
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });
    }


  if(getStatus=="approved"||getStatus=="cancelled"||getStatus=="hold"||getStatus=="pending"){
    
      $.ajax({
              url: "<?php echo site_url('Mrsdetails/view_all_canvased_items_param/')?>/"+getStatus,
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                console.log(data.data);
                var a = new Array();
                console.log(data);
                for (x = 0; x < data.data.length; x++) {
                  a[x] = 
                    {
                    "mrsnumber": data.data[x][0],
                    "id": data.data[x][1],
                    "item": data.data[x][2],
                    "price": data.data[x][3],
                    "suppliers": data.data[x][4],
                    "status": data.data[x][5],
                    "name": data.data[x][7],
                    "company": data.data[x][8],
                    "action": data.data[x][9],
                  };
                }
                console.log(a);
                $('#table').bootstrapTable({
                  data: a }
                                          );
                $('#table').bootstrapTable('hideColumn', 'id');
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });
   }

            $("#commentArea").hide();
            $('#commentField').keypress(function (e) {
              var key = e.which;
              if(key == 13)  // the enter key code
              {
                save();
                return false;
              }
            });

            

            itemStatus();
            setInterval(function() {
              updateComment(getMrsId);
            }
                        , 5000);
          });

          function rowStyle(row, index) {
            console.log("row");
            var classes = ['active', 'success', 'info', 'warning', 'danger'];
            $.each(row, function( index, value ) {
              console.log( index  );
              if(value=="approved"){
                if (index % 2 === 0 && index / 2 < classes.length) {
                  return {
                    classes: classes[index / 2]
                  };
                }
              }
            }
                  );
            return {
            };
            console.log(row);
          }

          function view_canvased_items(id)
          {
            //window.location.replace("<?php echo site_url('AwardsDetails?id=')?>"+id) 
            $('#modal_form').modal('show');
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/supplier_list/')?>/" + id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {

                console.log(data);
                $("#item_code").val(data.itemName);
                $("#uom").val(data.uom);
                $("#qty").val(data.detail.requested_qty);
                $("#desc").val(data.detail.description);
                $("#specs").val(data.detail.specs);
                $("#mrshead_number").val(data.mrsheadid);
              
                $("#purpose").val(data.purpose);
                getMrsId = data.mrsdetailid;
                getMrsDetailId=data.mrsdetailid;
                $("#mrsid").val(data.mrsdetailid);
                displayComment(data.mrsdetailid);
                if(data.supplierId!=0){
                  var a = new Array();
                  var b = new Array();
                  var getResult;
                  for (x = 0; x < data.data.length; x++) {
                    b[x] = {
                      getResult : data.data[x][7]};
                    a[x] = 
                      {
                      "suppliers": data.data[x][0],
                      "id": data.data[x][1],
                      "terms": data.data[x][2],
                      "delivery": data.data[x][3],
                      "desc": data.data[x][4],
                      "spec": data.data[x][5],
                      "price": data.data[x][6],
                      "isawareded": data.data[x][7]
                    };
                  }
                  var added=false;
                  $.map(b, function(elementOfArray, indexInArray) {
                    if (elementOfArray.getResult == "AWARDED") {
                      console.log(true);
                      added=true;
                    }
                  }
                       );

          $('#Itemtable').bootstrapTable({ data: a });
                  $('#Itemtable').bootstrapTable('load', {data: a});
                  $('#Itemtable').bootstrapTable('hideColumn', 'id');
                }
                else{
                  console.log("no dstaa");
                  $("#add_supplier").removeClass("hidden");
                  console.log("no dstaa");
                  $('#Itemtable').bootstrapTable('removeAll');
                }
              }
            }
                  );
          }

          function  cancel_award_supplier(id)
          {
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/approvedSupplier/')?>/"+id,
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                alert(data.mrsdetailid);
                //$('#Itemtable').bootstrapTable('resetView');
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });
          }

          function itemStatus()
          {
            var thisId="";
            
            $("#approved").click(function(){
              thisId="APPROVED";
            }
                                );
            $("#hold").click(function(){
              thisId="HOLD";
            }
                            );
            $("#cancel").click(function(){
              thisId="CANCELLED";
            }
                              );
            $("#approved, #hold, #cancel").click(function(){

              if (confirm('Are you sure checked this request?')) {
                //$("#fakeModal").modal('show');
                $('#fakeModal').modal({backdrop: 'static', keyboard: false});
                $.ajax({
                  url: "<?php echo site_url('Mrsdetails/approveItemStatus/')?>/"+thisId+"/"+getMrsDetailId+"/"+$("#mrshead_number").val(),
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    //if success close modal and reload ajax table
                    //  alert(thisId);
                    //$('#Itemtable').bootstrapTable('resetView');
                    $("#fakeModal").modal('hide');
                  }
                  ,complete: function(){
                  }
                  ,error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
              }
            });
          }

          function save() {
            //MRS DETIALS
            var url;
            //if (save_method == 'add') {
            url = "<?php echo site_url('Comments/ajax_add_comment')?>";
            // } else {
            // url = "<?php echo site_url('Mrsdetails/ajax_update')?>";
            // }
            // ajax adding data to database
            console.log($("#commentField").val()+" "+$("#userid").val()+" "+$("#mrsid").val());
            $.ajax({
              url: url,
              type: "POST",
              data: $('#comment_form').serialize(),//$('#form_detils').serialize(),
              dataType: "JSON",
              success: function(data) {
                alert(data.mrsid);
                displayComment(data.mrsid);
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            }
                  );
          }
          function displayComment(id){
            $.ajax({
              url: "<?php echo site_url('Comments/ajax_view_comment/')?>/"+id,
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                console.log(data.data);
                var a = new Array();
                console.log(data);
                for (x = 0; x < data.data.length; x++) {
                  a[x] = 
                    {
                    "sender": data.data[x][0],
                    "comment": data.data[x][1],
                    "date": data.data[x][2]
                  };
                }
                console.log(a);
                $('#conversationTable').bootstrapTable({
                  data: a }
                                                      );
                $('#conversationTable').bootstrapTable('load',a);
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            }
                  );
          }
          function openComment(){
            $("#commentArea").show();
          }
          function updateComment(id){
            $.ajax({
              url: "<?php echo site_url('Comments/ajax_view_comment/')?>/"+id,
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                console.log(data.data);
                var a = new Array();
                console.log(data);
                for (x = 0; x < data.data.length; x++) {
                  a[x] = 
                    {
                    "sender": data.data[x][0],
                    "comment": data.data[x][1],
                    "date": data.data[x][2]
                  };
                }
                console.log(a);
                $('#conversationTable').bootstrapTable({
                  data: a }
                                                      );
                $('#conversationTable').bootstrapTable('load',a);
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            }
                  );
          }
        </script>
        </section>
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
    </div>
    <!-- /.content-wrapper -->
