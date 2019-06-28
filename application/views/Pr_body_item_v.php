<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <!-- Main content -->
  <section class="content">
    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">Purchase Request List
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
              <!--<?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                      if ($privileges[$i]->privilege_name == "Mrs_add") 
                      {                
                      echo '<div id="toolbar">
                      <a href="Pr_head"> <button class="btn btn-success" id="MrsBtn"><i class="glyphicon glyphicon-plus"></i> Add PR</button></a>
                      </div>';     
                      }
                  }
              ?> -->
              <div id="toolbar">
                 <button type="button" class="btn btn-success" onclick="updateitemstatus()"><i class="glyphicon glyphicon-thumbs-up"></i> Approved</button>
                 <button type="button" class="btn btn-danger" onclick="updateitemstatus()"><i class="glyphicon glyphicon-thumbs-down"></i> Disapproved</button>
                      </div>
        <div class="table-responsive">
          <div class="col-lg-12">
            <table id="table"   data-toolbar="#toolbar" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" 
                   data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"  data-show-toggle="true"
                   data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true"  data-sort-name="name" data-sort-order="desc">
              <thead>
                <tr>
                  <th data-field="cb" data-checkbox="true"></th>
                  <th data-field="pr" data-filter-control="input">PR No</th>
                  <th data-field="mrsno" data-filter-control="input">MRS No</th>
                  <th data-field="rsno" data-filter-control="select">RS No</th>
                  <th data-field="sc" data-filter-control="select">Stock Code</th>
                  <th data-field="item" data-filter-control="input">Item</th>
                  <th data-field="price" data-filter-control="input">Price</th>
                  <th data-field="uom" data-filter-control="input">UOM</th>
                  <th data-field="qty" data-filter-control="input">Qty</th>
                  <th data-field="ui" data-filter-control="input">ui</th>
                  <th data-field="supp" data-filter-control="input">Supplier</th>
                  <!-- <th data-field="action" style="width:125px;">Action</th> -->
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
        <script type="text/javascript">
          var save_method;
          //for save method string
          var getId;
          var table;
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
          $('#table').bootstrapTable('hideColumn', 'ui');
          tech = getUrlParameter('Status');
          pr_list();
      });
        
          function updateitemstatus()
          {

            var tbl = $('#table').bootstrapTable('getSelections');             
                  //   console.log(tbl);

              $.each( tbl, function( key, value ) {
         alert(value.ui);
                                /*$.ajax({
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
                             });*/
                });  

            /*BootstrapDialog.show({
                  title: 'Suspend User Account',
                  type: 'type-primary',
                  message: 'Do you want to update status?',
                  buttons: [{
                    label: '  Yes',
                    icon: 'glyphicon glyphicon-ok',
                    cssClass: 'btn-primary',
                    action: function(dialog) {
                      $.ajax({
                        url : "<?php echo site_url('Pr_head/ajax_update_item_status')?>/" + id+"/"+status,
                        type: "POST",
                        dataType: "JSON",
                        success: function(data)
                        {
                          //pr_list();
                         // dialog.close();
                          location = location;
                        },
                        error: function (jqXHR, textStatus, errorThrown)
                        {
                            alert('Error in adding or updating data!');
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
                });*/
          }

          

              

          function pr_list()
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
             var urls;
             if(getUrlParameter('Status')=="Disapproved")
             {
                  urls =  "<?php echo site_url('Pr_head/ajax_list_item_status/')?>/Disapproved";                  
             }

             else if(getUrlParameter('Status')=="Hold")
             {                
                  urls =  "<?php echo site_url('Pr_head/ajax_list_item_status/')?>/Hold";
             }           

             $.ajax({
                  url: urls,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {
                    var a = new Array();                    
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "mrsno": data.data[x][0],
                        "rsno": data.data[x][1],
                        "sc": data.data[x][2],
                        "item": data.data[x][3],
                        "price": data.data[x][4],
                        "uom": data.data[x][5],
                        "qty": data.data[x][6],
                        "supp": data.data[x][7],
                        "action": data.data[x][8],
                        "ui": data.data[x][9],
                        "pr": data.data[x][10],
                      };
                    }

                    $('#table').bootstrapTable({
                      data: a
                    });

                    $('#table').bootstrapTable('hideColumn', 'id');
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
               
          }

          
        </script>
        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;
                  </span>
                </button>
                <h3 class="modal-title">Mrs Form
                </h3>
              </div>
              <div class="modal-body form">
                <form action="#" id="form" class="form-horizontal">
                  <input type="hidden" value="" name="id"/> 
                  <div class="form-body">
                    <div class="form-group">
                      <label class="control-label row-md-1 col-md-1">MRS Control No
                      </label>
                      <div class="col-xs-3">
                        <input name="mrscontrolno" placeholder="MRS Control No" class="form-control" type="text">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-md-3">Reference No
                      </label>
                      <div class="col-xs-3">
                        <input name="mrsnumber" placeholder="Reference No" class="form-control" type="text">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-md-3">Requested By
                      </label>
                      <div class="col-xs-3">
                        <input name="prepared_by" placeholder="Requested By" class="form-control" type="text">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-md-3">Department
                      </label>
                      <div class="col-xs-3">
                        <textarea name="department_code" placeholder="Department"class="form-control">
                        </textarea>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-md-3">Company
                      </label>
                      <div class="col-xs-3">
                        <textarea name="domain_code" placeholder="Company"class="form-control">
                        </textarea>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-md-3">Purpose
                      </label>
                      <div class="col-xs-3">
                        <textarea name="purpose" placeholder="Purpose"class="form-control">
                        </textarea>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Save
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel
                </button>
              </div>
              <a class="btn btn-app"> 
                <i class="fa fa-check-square-o">
                </i> Checked 
              </a>
              <a class="btn btn-app"> 
                <i class="fa fa-thumbs-up">
                </i> Approve 
              </a>
              <a class="btn btn-app"> 
                <i class="fa fa-thumbs-down">
                </i> Cancel  
              </a>
              <a class="btn btn-app"> 
                <i class="fa fa-save (alias)" onclick="save_mrshead()">
                </i> Save  
              </a>
              <a class="btn btn-app"> 
                <i class="fa fa-barcode" onclick="new_item()">
                </i> Add Item  
              </a>
              <br>
              <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th>Qty</th>
                    <th>UOM </th>
                    <th>Item Code</th>
                    <th>Description</th>
                    <th>Specification</th>
                    <th style="width:125px;">Action</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
        <!--- End of custom details-->
        </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Modal -->
<div id="modalViewContent" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Items</h4>
      </div>
      <div class="modal-body">
       <div class="table-responsive">
                <table id="viewContenttbl" class="table table-striped table-bordered table-condensed" 
                cellspacing="0" width="100%" data-mobile-responsive="true" data-search="true" 
                data-page-size="3"
                 data-pagination="true" 
                 data-unique-id="id" data-page-list="[1, 2, 3, 10, ALL]" >
                    <thead>
                        <tr>
                            <th data-field="qty">Qty </th>
                            <th data-field="uom">UOM</th>
                            <th data-field="item_code">Brand </th>
                            <th data-field="desc">Description </th>
                            <th data-field="spec">Specification </th>
                            <th data-field="status">Status </th>
                            <th data-field="id">Status </th>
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

<!-- ###############MODAL FORM APPROVE############### -->
            <div class="modal fade" id="modal_form_qne" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Update QNE</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_qne" class="form-horizontal">
                    <input type="hidden" name="qne_id" id="qne_id">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-3">PO No:</label>
                          <div class="col-md-9">
                            <input type="text" class="form" name="qne_stat" id="qne_stat">
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="control-label col-md-3">PO Remarks:</label>
                          <div class="col-md-9">
                            <textarea name="qne_remarks" id="qne_remarks"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnApproveTO" type="button" onclick="update_qne()" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
