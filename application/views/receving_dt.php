  <!-- =============================================== -->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <!-- <section class="content-header">
          <h1>Travel Order<small></small> </h1>
          <ol class="breadcrumb">
            <li><a href="Dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li><a href="#">Travel Order</a></li>
            <li><a href="#">Travel Order Detail</a></li>
          </ol>
        </section> -->
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">&nbsp;</h3>
            </div>
            <div class="box-body table-responsive">
              <!-- Start of custom details -->
              <form action="#" id="form" class="form-horizontal">
                <input type="hidden" name="id">
                <div class="form-body">
                  <div class="row">
                  <!-- ###########LEFT COLUMN########### -->
                    <div class="col-md-9">
                      <div class="form-group">
                        <label class="control-label col-md-3">PO No:</label>
                        <div class="col-md-9" id="pono"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3">PR NO:</label>
                        <div class="col-md-9" id="prno"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3">Description:</label>
                        <div class="col-md-9" id="desc"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3">UOM:</label>
                        <div class="col-md-9" id="uom"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3">Status:</label>
                        <div class="col-md-9" id="status"></div>
                      </div>
                      <div id="div_cancelled" class="form-group">
                        <label class="control-label col-md-3">Category:</label>
                        <div class="col-md-9" id="category"></div>
                      </div>
                      <div id="div_cancelled_r" class="form-group">
                        <label class="control-label col-md-3">Code:</label>
                        <div class="col-md-9" id="code"></div>
                      </div>
                      <div id="div_approved" class="form-group">
                        <label class="control-label col-md-3">Purpsoe 1:</label>
                        <div class="col-md-9" id="purpose1"></div>
                      </div>
                      <div id="div_disapproved" class="form-group">
                        <label class="control-label col-md-3">Purpose 2:</label>
                        <div class="col-md-9" id="purpose2"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3">Requested QTY:</label>
                        <div class="col-md-9" id="req_qty"></div>
                      </div>
                      <!-- <div class="form-group">
                        <label class="control-label col-md-3">Requested By:</label>
                        <div class="col-md-9" id="req_by"></div>
                      </div> -->
                      <div id="div_cancelled_r" class="form-group">
                        <label class="control-label col-md-3">Served Qty:</label>
                        <div class="col-md-2 mrs_controlno">
                          <input type="text" class="form-control" name="served_qty"  id="served_qty" />
                      </div> 
                      </div>
                      <div id="div_cancelled_r" class="form-group">
                        <label class="control-label col-md-3">Remarks:</label>
                        <div class="col-md-5 mrs_controlno">
                          <textarea class="form-control" name="remarks" id="remarks"></textarea>
                      </div> 
                      </div>
                    </div>
                  <!-- ###########LEFT COLUMN########### -->  
                  <!-- ###########RIGHT COLUMN########### -->

                    <div id="btn_hr_note" class="col-md-3" >
                      <table align="left">
                        <tr>
                          <td>
            <button id="btnreceive" type="button" class="btn bg-purple" onclick="receive()" style="">Receive</button>
                           </td>
                        </tr>
                        <tr>
            <td style="padding:4px 0px 0px 0px;"><button id="btnclose" type="button" class="btn btn-sm btn-danger" onclick="closex()">Close</button></td>
                        </tr>
                  
                       
                      </table>
                    </div>
  
                 
                  <!-- ###########RIGHT COLUMN########### -->
                  </div>
                </div>
              </form>
            </div>
            <script type="text/javascript">
              $(document).ready(function() {
                travel_order_details();
              });              

              function travel_order_details()
              {
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
                $.ajax({
                  url : "<?php echo site_url('Mrsdetails/ajax_edit')?>/" + getUrlParameter('mrshead'),
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {    

                    /*if ("<?php echo $username; ?>" == "Developer Account" || "<?php echo $to_edit; ?>" == 1) {
                      $('#btnEditTO').removeAttr('disabled');
                    } else if (data.data.created_by != "<?php echo $username; ?>") {
                      $('#btnEditTO').attr('disabled','disabled');
                    } else { 
                      $('#btnEditTO').removeAttr('disabled');
                    }*/

                    $('#pono').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.itempo+'</b></p>');
                    $('#prno').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.itempr+'</b></p>');
                    $('#desc').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.description+'</b></p>');
                    $('#uom').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.uom+'</b></p>');

                    $('#status').append('<p style="padding: 7px 0px 0px 0px;"><b><span class="label label-success">'+data.data.itemStatus+'</span></b></p>');
                    $('#category').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.category+'</b></p>');
                    $('#code').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.stock_code+'</b></p>');
                    $('#purpose1').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.purpose+'</b></p>');
                    $('#purpose2').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.itempurpose+'</b></p>');
                    $('#req_qty').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.requested_qty+'</b></p>');
                    /*$('#req_by').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.served_qty+'</b></p>');*/

                    $("#served_qty").val(data.data.served_qty);
                    $("#remarks").val(data.data.receive_remarks);

                    
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_travel_order_details"');
                  }
                });
              }
              function receive()
              {
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};

                $.ajax({
                        url : "<?php echo site_url('Mrsdetails/ajax_receive')?>/"+getUrlParameter('mrshead'),
                        type: "POST",
                        data:{
                          served_qty: $("#served_qty").val(),
                          remarks: $("#remarks").val(),
                        },
                        dataType: "JSON",
                        success: function(data)
                        {
                          window.location.replace("<?php echo site_url('MRS/receiving?Status=receving'); ?>");
                        },
                        error: function (jqXHR, textStatus, errorThrown)
                        {
                          alert('Error: "ajax_undo_cancel"');
                        }
                      });              
              }  
              function closex()
              {                
                window.location.replace("<?php echo site_url('MRS/receiving?Status=receving'); ?>");
              }
            </script>
            <!-- ###############MODAL FORM CANCEL############### -->
            <div class="modal fade" id="modal_form_cancel" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Cancel Travel Order</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_cancel" class="form-horizontal">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-3">Reason</label>
                          <div class="col-md-9">
                            <textarea name="cancel_remarks" placeholder="" class="form-control" rows="2"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnCancelTO" type="button" onclick="cancel()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
            <!-- ###############MODAL FORM APPROVE############### -->
            <div class="modal fade" id="modal_form_approve" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Approval Remarks</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_approve" class="form-horizontal">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-3">Remarks</label>
                          <div class="col-md-9">
                            <textarea name="approved_remarks" placeholder="" class="form-control" rows="2"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnApproveTO" type="button" onclick="approve()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
            <!-- ###############MODAL FORM DISAPPROVE############### -->
            <div class="modal fade" id="modal_form_disapprove" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Disapproval Remarks</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_disapprove" class="form-horizontal">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-3">Remarks</label>
                          <div class="col-md-9">
                            <textarea name="disapproved_remarks" placeholder="" class="form-control" rows="2"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnDisapproveTO" type="button" onclick="disapprove()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
            <!-- ###############MODAL FORM HR############### -->
            <div class="modal fade" id="modal_form_hr" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">HR Notes</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_hr" class="form-horizontal">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-3">Notes</label>
                          <div class="col-md-9">
                            <textarea name="hr_noted_remarks" placeholder="" class="form-control" rows="2"></textarea>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnHRNoteTO" type="button" onclick="hr_note()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
            <!-- ###############MODAL FORM ACCOMPLISHMENT############### -->
            <div class="modal fade" id="modal_form_accomplishment" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Accomplishment</h3>
                  </div>
                  <div class="modal-body form">
                    <form action="#" id="form_accomplishment" class="form-horizontal">
                      <div class="form-body">
                        <div class="form-group">
                          <label class="control-label col-md-3">Accomplishment</label>
                          <div class="col-md-9">
                            <textarea name="accomplishment_remarks" placeholder="" class="form-control" rows="2">Completed</textarea>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="control-label col-md-3">Return Date & Time</label>
                          <div class="col-md-5">
                            <input name="accomplishment_dt" placeholder="" class="form-control" type="text">
                          </div>
                          <script type="text/javascript">
                            $(function () {
                              $('[name="accomplishment_dt"]').datetimepicker({
                                format: 'YYYY-MM-DD HH:mm:ss',
                                sideBySide: true
                              });
                            });
                          </script>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button id="btnAccomplishmentTO" type="button" onclick="accomplishment()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->