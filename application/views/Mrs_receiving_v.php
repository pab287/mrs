<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <!-- Main content -->
  <section class="content">
    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">Material Request Transaction Listings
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
              <?php
                  for ($i=0; $i<sizeof($privileges); $i++) { 
                      if ($privileges[$i]->privilege_name == "Mrs_add") 
                      {                
                      echo '<div id="toolbar">
                      <a href="Mrsdetails?id=0"> <button class="btn btn-success" id="MrsBtn"><i class="glyphicon glyphicon-plus"></i> Add Request</button></a>
                      </div>';     
                      }
                  }
              ?> 
        <br />
        <br />
        <div class="table-responsive">
          <div class="col-lg-12">
            <table id="table"   data-toolbar="#toolbar" class="table table-striped table-bordered" cellspacing="0" width="100%" 
                   data-mobile-responsive="true" data-search="true" data-click-to-select="true" data-row-style="rowStyle" data-show-export="true" 
                   data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"  data-show-toggle="true"
                   data-page-list="[1, 2, 3, 100, ALL]" data-show-columns="true"  data-sort-name="name" data-sort-order="desc">
              <thead>
                <tr>
                  <th data-field="action" style="width:125px;">Action</th>
                  <th data-field="po">PR No</th>
                  <th data-field="pr">PO NO</th>
                 <!--  <th data-field="company" data-filter-control="select">Company</th>
                  <th data-field="project" data-filter-control="select">Project</th>
                  <th data-field="section" data-filter-control="input">Section</th> -->
                  <th data-field="rfn" data-filter-control="input" style="width:20%">Request Form No</th>
                  <th data-field="docuno" data-filter-control="input" style="width:10%">MRS No</th>
                  <!-- <th data-field="cat" data-filter-control="input">Category</th> -->
                  <th data-field="item" data-filter-control="input" style="width:100%">Item</th>
                  <th data-field="date_req" data-sortable="true" data-filter-control="datepicker" data-filter-datepicker-options='{"autoclose":true, "clearBtn": true, "todayHighlight": true, "orientation": "top"}'>Date Requested 
                  </th>
                  <!-- <th data-field="purpose">Purpose  -->
                  </th>
                  <th data-field="prep_by" data-filter-control="input">Prepared By</th>
                  <th data-field="stat"  data-filter-control="input">Status</th> 
                  <!-- <th data-field="vc">Content</th> -->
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
            role();
            //join_mrs_detail_canvas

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

          tech = getUrlParameter('Status');

          mrs_list(tech);
      }//END OF READY
                           );
          function add_Mrs() {
            // save_method = 'add';
            // $('#form')[0].reset(); // reset form on modals
            //  $('#modal_form').modal('show'); // show bootstrap modal
            //  $('.modal-title').text('New Material Request'); // Set Title to Bootstrap modal title
          }

          function canvas_report(id) {
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {
                console.log(data);
                // var aa= 5;
                window.location.replace("<?php echo site_url('Mrsdetails?id=')?>" + data.id);
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
              }
            }
                  );
          }

          function edit_Mrs(id) {
            save_method = 'update';
            $('#form')[0].reset();
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {
                window.location.replace("<?php echo site_url('Mrsdetails?id=')?>" + data.id);             
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
              }
            }
                  );
          }

          function save() {
            var url;
            if (save_method == 'add') {
              url = "<?php echo site_url('Mrs/ajax_add')?>";
            }
            else {
              url = "<?php echo site_url('Mrs/ajax_update')?>";
            }
            // ajax adding data to database
            $.ajax({
              url: url,
              type: "POST",
              data: $('#form').serialize(),
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                $('#modal_form').modal('hide');
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
              }
            }
                  );
          }

          function delete_Mrs(id) {
            if (confirm('Are you sure delete this data?')) {
              // ajax delete data to database
              $.ajax({
                url: "<?php echo site_url('Mrs/ajax_delete')?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                  //if success reload ajax table
                  //$('#modal_form').modal('hide');
                  window.location.replace("<?php echo site_url('Mrs')?>");
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
            }
          }

          function print_Mrs(id) {
            var win = window.open("<?php echo site_url('Mrsdetails/print_a_document')?>/"+id, '_blank');
            win.focus();
          }

          function role() {
            var role = "<?= $this->session->userdata('role_id') ?>";
          
            if (role == 1 || role == 2) {
              $("#MrsBtn").addClass("hidden");
            }
          }


          function mrs_list (tech)
          {
          if(tech=="receving"){
            $.ajax({
              url: "<?php echo site_url('Mrs/ajax_list_receiving')?>/",
              type: "POST",
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                console.log(data.data);
                var a = new Array();
                console.log(data);
                for (x = 0; x < data.data.length; x++) {
                  a[x] = {
                   "company": data.data[x][0],
                    "id": data.data[x][1],
                    "project": data.data[x][8],
                    "section": data.data[x][9],
                    "docuno": data.data[x][3],
                    "date_req": data.data[x][4],
                    //"purpose": data.data[x][6],
                    "prep_by": data.data[x][5],
                    "stat": data.data[x][11],
                    "action": data.data[x][7],
                    "pr": data.data[x][14],
                    "po": data.data[x][13],
                    //"vc": data.data[x][12],
                    "item": data.data[x][12],
                    "cat": data.data[x][15],
                    "rfn": data.data[x][16],
                  };
                }
                console.log(a);
                $('#table').bootstrapTable({
                  data: a
                });
                $('#table').bootstrapTable('hideColumn', 'id');
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });

          }

          }

          function viewContent (id) {

            $("#modalViewContent").modal('show');
            //$('#viewContenttbl').bootstrapTable('resetView');

          


            $.ajax({
             url: "<?php echo site_url('Mrs/get_items')?>/" + id,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
              //$('#viewContenttbl').bootstrapTable('removeAll');
             $('#viewContenttbl').bootstrapTable('destroy');
                 var a = new Array();
                 for (x = 0; x < data.data.length; x++) {
                     a[x] = {
                         "qty": data.data[x][0],
                         "uom": data.data[x][1],
                         "item_code": data.data[x][2],
                         "desc": data.data[x][3],
                         "spec": data.data[x][4],
                         "status": data.data[x][5],
                         "id": data.data[x][8],
                     };
                 }
                 console.log(a);
                 $('#viewContenttbl').bootstrapTable({
                     data: a,
                    detailView: true,
                    onExpandRow: function (index, row, $detail)
                    {               
                       $detail.html('<table></table>').find('table').bootstrapTable({
                        columns: [{
                          field: 'supplier_name',
                          title: 'Supplier',
                          filter: {
                              type: "input"
                          }
                        }, {
                          field: 'brand',
                          title: 'Brand',
                          filter: {
                              type: "input"
                          }
                        }, {
                          field: 'price',
                          title: 'Price',
                          filter: {
                              type: "input"
                          }
                        }],
                        data: row.id,
                        filter: true                     
                      });
                    }
                 });
                 $('#viewContenttbl').bootstrapTable('hideColumn', 'id');
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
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
                               "awarded": data.data[x][3],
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

           function receive_items(id,body_id) {
             location = "<?php echo site_url('Mrs/receiving_dt')?>?id="+id+"&mrshead="+body_id;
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
                            <th data-field="awarded">Status </th>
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