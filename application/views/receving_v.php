<style type="text/css">
.dt_ndd_rsd{
   position: absolute !important;
    z-index: 999 !important;
	width: 200px;
}
</style>
<div class="page-content-wrapper">
                    <div class="page-content">
                        <div class="page-bar">
                           
                        </div>
                        <!--START CONTENT HERE -JC -->

                          <div class="clearfix"> </div>
                        <br>
                        <div class="portlet box blue">
                                                <div class="portlet-title">
                                                    <div class="caption">
                                                        <i class="fa fa-gift"></i>receiving</div>
                                                    <div class="tools">
                                                        <a href="javascript:;" class="collapse"> </a>
                                                    </div>
                                                </div>
                                                <div class="portlet-body form">
                                                    <!-- BEGIN FORM-->
                                                    <form class="form-horizontal" role="form">
                                                        <div class="form-body">
                                                            <h3 class="form-section">Purchase Order Information</h3>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">PR NO:</label>
                                                                        <div class="col-md-9" id="prno">
                                                                           
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">PO NO:</label>
                                                                        <div class="col-md-9">
                                                                           <div class="col-md-9" id="pono"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                            </div>
                                                            <!--/row-->
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">Term:</label>
                                                                        <div class="col-md-9">
                                                                          <div class="col-md-9" id="term"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">SUPPLIER:</label>
                                                                        <div class="col-md-9">
                                                                           <div class="col-md-9" id="supplier"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                            </div>
                                                            <!--/row-->
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group" style="display: flex; align-items: end">
                                                                        <label class="control-label col-md-3">Contact Person:</label>
                                                                        <div class="col-md-9">
                                                                           <div class="col-md-9" id="cp"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group" style="display: flex; align-items: end">
                                                                        <label class="control-label col-md-3">Address:</label>
                                                                        <div class="col-md-9">
                                                                           <div class="col-md-9" id="address"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->

                                                            </div>
                                                           <!--    <div class="form-actions">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <button id="btnclose" type="button" class="btn btn-sm btn-danger pull-right" onclick="closex()">Close</button>
                                                                </div>
                                                            </div>
                                                        </div> -->
                                                            <!--/row-->
                                                        </div>
                                                    </form>
                                                    <!-- END FORM-->
                                                </div>
                                            </div>
                      <div class="portlet box red">
                                    <div class="portlet-title">
                                        <div class="caption">
                                            <i class="fa fa-picture"></i>Items </div>
                                        <div class="tools">
                                            <a href="javascript:;" class="collapse"> </a>
                                        </div>
                                    </div>
                                    <div class="portlet-body">                               
                                        <div class="table-scrollable">
                                            <table id="table2" class="table table-striped table-bordered table-hover hidden" >
												<col width="10%">
												<col width="20%">
												<col width="5%">
												<col width="10%">
												<col width="10%">
												<col width="15%">
												<col width="15%">
												<col width="5%">
                                              <thead>
                                                <tr>
                                                  <th>Stock Code</th>
                                                  <th>Item Name</th>
                                                  <th>Qty</th>
                                                  <th>Served</th>
                                                  <th>Status</th>
                                                  <th>Date</th>
                                                  <th>Reference #</th>
                                                  <th>Action</th>
                                                </tr>
                                              </thead>
                                              <tbody id="tbody2">
                                              </tbody>
                                            </table>

                                            <table id="table3" class="table table-striped table-bordered table-hover hidden" >
                                              <thead>
                                                <tr>
                                                  <th data-field="sc">Stock Code</th>
                                                  <!-- <th data-field="mrsno">MRS Noy</th> -->
                                                  <th data-field="desc">Item Name</th>
                                                  <th data-field="dl">Delivery Location</th>
                                                  <th data-field="qty">Qty</th>
                                                  <th data-field="uom">UOM</th>
                                                  <th data-field="price">Price</th>
                                                  <th data-field="total">Total</th>
                                                  <th data-field="remarks">Remarks</th>
                                                  <th data-field="status">Status</th>
                                                  <!-- <th data-field="fname">fn</th> -->
                                                  <th data-field="action">Action</th>
                                                </tr>
                                              </thead>
                                              <tbody id="tbody3">
                                              </tbody>
                                            </table>
                                        </div>  
                <!--                                                      <?php
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "resend_email") {
               
                                      
                                          

                                         
                                    ?>
 -->
                                     <!--  <div class="form-actions">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                            <button id="btnclose" type="button" class="btn btn-sm btn-info pull-left" onclick="resend_pr('approve')">Resend</button> 
                                                                </div>
                                                            </div>
                                                        </div>  -->
          <!--                           <?php    
                                         }}
                                        ?>



                                        <?php
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "manage_pr") {
               
                                        ?> -->
<!--  <div class="form-actions">
                                                            <div class="row">
                                                                <div class="col-md-12"><button id="btnclose" type="button" class="btn btn-sm btn-success pull-right" onclick="save_status('approve')">Approve</button> &#9;
                                                                     <button id="btnclose" type="button" class="btn btn-sm btn-danger pull-right" onclick="save_status('disapprove')">Disapprove</button> &#9;
                                                                      <button id="btnclose" type="button" class="btn btn-sm btn-warning pull-right" onclick="save_status('hold')">Hold</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                        <?php
                                          }}
                                        ?>
                                    </div>
                                </div> -->
                           

           
                    </div>
                </div>
 
       <script type="text/javascript">
              $(document).ready(function() {
                travel_order_details();
              });              

              function travel_order_details()
              {
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};

                 if(getUrlParameter('status')=="approved"){
                    $("#btnapp").addClass('hidden');
                    $("#btnhld").addClass('hidden');
                    $("#btndap").addClass('hidden');
                  }

                  if(getUrlParameter('status')=="hold"){
                    $("#btnapp").removeClass('hidden');
                    $("#btnhld").addClass('hidden');
                    $("#btndap").removeClass('hidden');
                  }


                  if(getUrlParameter('status')=="disapproved"){
                    $("#btnapp").removeClass('hidden');
                    $("#btnhld").removeClass('hidden');
                    $("#btndap").addClass('hidden');
                  }

                $.ajax({
                  url : "<?php echo site_url('Pr_head/ajax_edit')?>/" + getUrlParameter('id'),
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {    
                    $('#prno').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.prno+'</b></p>');
                    $('#supplier').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.supplier_name+'</b></p>');
                    $('#term').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.term+'</b></p>');
                    $('#address').append('<p style="padding: 7px 0px 0px 0px;"><b>'+(data.data.address == null && data.data.address == '') ? '---' : data.data.address +'</b></p>');
                    $('#cp').append('<p style="padding: 7px 0px 0px 0px;"><b>'+(data.data.contact_person == null && data.data.contact_person == '') ? '---' : data.data.contact_person +'</b></p>');
                    $('#pono').append('<p style="padding: 7px 0px 0px 0px;"><b>'+(data.data.qne_status)+'</b></p>');
                    $('#approved_by').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.approved_by+'</b></p>');
                    $('#approved_dt').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.approved_dt+'</b></p>');
                    $('#company').append('<p style="padding: 7px 0px 0px 0px;"><b>'+data.data.company+'</b></p>');
                    view_items(getUrlParameter('id'));
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_travel_order_details"');
                  }
                });
              }
              function view_items(id)
              {    

                  var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};  

var url = "<?php echo site_url('Pr_head/ajax_get_pr_body')?>/" + id;
if(getUrlParameter('status')=="approval")
{
  url = "<?php echo site_url('Pr_head/ajax_get_pr_body3')?>/" + id;
}
                $.ajax({
                  url : url,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {  
                    
                    if(getUrlParameter('status')=="approval")
                    {
                         $("#table3").removeClass('hidden');          
                        var a = new Array();
                        for (x = 0; x < data.data.length; x++) {
                          a[x] = 
                          {
                            //"mrsno": data.data[x][0],
                            "desc": data.data[x][2],
                            "price": data.data[x][9],
                            "qty": data.data[x][10],
                            "total": data.data[x][11], 
                            "remarks": data.data[x][14], 
                            "action": data.data[x][13], 
                            "status": data.data[x][15], 
                            "fname": data.data[x][16], 
                            "action": data.data[x][17], 
                            "dl": data.data[x][18], 
                            "sc": data.data[x][1], 
                            "uom": data.data[x][19], 
                            "info": data.data[x][20], 
                          };
                        }
                      /*  console.log(a);
                        $('#table3').bootstrapTable({ data: a });
                        $('#table3').bootstrapTable('load',a);
                        $('#table3').bootstrapTable('hideColumn', 'fname');*/

                            $('#table3').bootstrapTable({
                     data: a,
                    detailView: true,
                    onExpandRow: function (index, row, $detail)
                    {           
                    //console.log(row.info[0].s1isawarded); 
                    var supplier;
                    var price;
                    if(row.info[0].s1isawarded==1)
                    {
                      supplier = 's1name';
                      price = numberWithCommas('s1amount');
                    }
                    if(row.info[0].s2isawarded==1)
                    {
                      supplier = 's2name';
                      price = numberWithCommas('s2amount');
                    }
                    if(row.info[0].s3isawarded==1)
                    {
                      supplier = 's3name';
                      price = numberWithCommas('s3amount');
                    }
                    if(row.info[0].s4isawarded==1)
                    {
                      supplier = 's4name';
                      price = numberWithCommas('s4amount');
                    }
                    if(row.info[0].s5isawarded==1)
                    {
                      supplier = 's5name';
                      price = numberWithCommas('s5amount');
                    }
                    price2 = price;
                    //console.log(supplier);
                       $detail.html('<table></table>').find('table').bootstrapTable({
                        columns: [{
                          field: 's1amount',
                          title: 'Price A'
                        }, {
                          field: 's2amount',
                          title: 'Price B',
                        }, {
                          field: 's3amount',
                          title: 'Price C',
                        }, {
                          field: 's4amount',
                          title: 'Price D',
                        }, {
                          field: 's5amount',
                          title: 'Price E',
                        }
                        , {
                          field: supplier,
                          title: 'Suppplier',
                        }, {
                          field: price2,
                          title: 'Price',
                        }, {
                          field: 'itempr',
                          title: 'PR NO',
                        }, {
                          field: 'prdt',
                          title: 'PR Date',
                        }, {
                          field: 'itempo',
                          title: 'PO NO',
                        }, {
                          field: 'update_po_dt',
                          title: 'PO Date',
                        }, {
                          field: '',
                          title: 'Remarks',
                        }],
                        data: row.info,
                        filter: true                     
                      });
                    }

                 });     


                    }else{
                     

                             $("#table2").removeClass('hidden');
                      for (x = 0; x < data.data.length; x++) {
                        
                          $('#tbody2').append('<tr class="trclass "><td>' + data.data[x][1] + '</td><td>' + data.data[x][2]+ '</td>' +     '<td>' + data.data[x][22]+ '</td><td>'+data.data[x][18] +'</td><td>' + data.data[x][19]+ '</td><td>' + data.data[x][20] + '</td><td>'+ data.data[x][23] +'</td><td>'+data.data[x][21] +'</td></tr>');                  
                      
                             
                configCalendarControl();
              }
                    } 
                    

                   

                    $(".item_status").select2();
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_view_destinations"');
                  }
                });
              }

               function numberWithCommas(x)
        {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function formatThousandsWithRounding(n, dp){
  var w = n.toFixed(dp), k = w|0, b = n < 0 ? 1 : 0,
      u = Math.abs(w-k), d = (''+u.toFixed(dp)).substr(2, dp),
      s = ''+k, i = s.length, r = '';
  while ( (i-=3) > b ) { r = ',' + s.substr(i, 3) + r; }
  return s.substr(0, i + 3) + r + (d ? '.'+d: '');
};


              function actionbtn(status)
              {
                $('#modal_form_loading').modal({backdrop: 'static',keyboard: false});
                  var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
                $.ajax({
                  url : "<?php echo site_url('Mrsdetails_Email/mrs_request_status_offline')?>/" +status+"/"+ getUrlParameter('id'),
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {  
                    $('#modal_form_loading').modal('hide');
                    //closex();
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_view_destinations"');
                  }
                });
              }
              function updateitemstatus(id,item,select)
              {
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};

                BootstrapDialog.show({
                  title: 'Suspend User Account',
                  type: 'type-primary',
                  message: 'Do you want to update <b>'+item+'</b> item to <b>'+$("#"+select).val()+'</b> status?',
                  buttons: [{
                    label: '  Yes',
                    icon: 'glyphicon glyphicon-ok',
                    cssClass: 'btn-primary',
                    action: function(dialog) {
                      $.ajax({
                        url : "<?php echo site_url('Pr_head/ajax_update_item_status')?>/" + id+"/"+$("#"+select).val(),
                        type: "POST",
                        dataType: "JSON",
                        success: function(data)
                        {
                          dialog.close();
                          $('#tbody2').empty();
                          view_items(getUrlParameter('id'));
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
                });
              }

              function closex()
              {                
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
                window.location.replace("<?php echo site_url('Pr_head/pr_list?status='); ?>");
              }

              function update_po(id,item) {
                $("#mrsdetailid").val(id);
                $("#modal_form_po").modal("show");
                $("#desc").empty('');
                $("#desc").append('<p style="padding: 7px 0px 0px 0px;"><b>'+item+'</b></p>');
              }

              function update_pono()
              {
                $.ajax({
                  url : "<?php echo site_url('Mrsdetails/ajax_item_pono')?>/" + $("#mrsdetailid").val(),
                  type: "POST",
                  data: $('#form_po').serialize(), 
                  dataType: "JSON",
                  success: function(data)
                  {  
                    $("#modal_form_po").modal("hide");                    
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_view_destinations"');
                  }
                });

                $.ajax({
                  url : "<?php echo site_url('Pr_head/ajax_item_pono')?>/" + $("#mrsdetailid").val(),
                  type: "POST",
                  data: $('#form_po').serialize(), 
                  dataType: "JSON",
                  success: function(data)
                  {  
                    $("#modal_form_po").modal("hide");                    
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_view_destinations"');
                  }
                });
              }

              function done_po()
              {
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
                $.ajax({
                  url : "<?php echo site_url('Pr_head/ajax_done_po')?>/" + getUrlParameter('id'),
                  data:{
                    pono: $("#pono").val(),
                  },
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {  
                    alert("UPDATED!");                 
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_view_destinations"');
                  }
                });
              }

              function finance_approved() {
                $("#modal_form_finance").modal("show");
                $("#finance_remarks").val('');
              }

              function finance_approved_btn() {
                var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
                $.ajax({
                  url : "<?php echo site_url('Pr_head/ajax_finance_approved')?>/" + getUrlParameter('id'),
                  type: "POST",
                  data: $('#form_finance').serialize(), 
                  dataType: "JSON",
                  success: function(data)
                  {
                    window.location.replace("<?php echo site_url('Pr_head/pr_list?status='); ?>"+getUrlParameter('status'));                
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error: "ajax_view_destinations"');
                  }
                });
              }

           function save_status(type)
           {

            var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};


            var t = [];
              var tbl = $('#table3').bootstrapTable('getSelections');     

              $.each( tbl, function( key, value ) {
                console.log(value);
                t.push(value.fname);
      
                });  
                var data = $('#form_items').serializeArray();
                //$('#form_Domain').serialize()
                  data.push({ name: 'fields', value:t });

              $.ajax({
                                 url: "<?php echo site_url('Pr_head/update_pr')?>/" ,
                                 type: "POST",
                                 data:{
                                  id: getUrlParameter('id'),
                                  fields: t,
                                  type: type,
                                 },
                                 dataType: "JSON",
                                 success: function(data) {
                                    location = "<?php echo site_url('Pr_head/pr_list')?>"; 
                                 },
                                 error: function(jqXHR, textStatus, errorThrown) {
                                     alert('Error get data from ajax');
                                 }
                             });
          
           }

function remove_item(id) {
     var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
  if (confirm('Are you sure remove this item?')) {
                    $.ajax({
                      url :  "<?php echo site_url('Pr_head/remove_item')?>/"+id,
                      type: "POST",
                      dataType: "JSON",
                      success: function(data)
                      {
                        location = location;
                        //view_items(getUrlParameter('id'));
                      },

                      error: function (jqXHR, textStatus, errorThrown)
                      {
                          alert('Error adding / update data');
                      }
                  });
                  }
}

function receive(id) {
   $.ajax({
                      url :  "<?php echo site_url('Pr_head/receive')?>/",
                      type: "POST",
                      data:{
                        id: id,
                        qty: $("#served_qty"+id).val(),
                        status: $("#served_status"+id).val(),
                        date: $("#date_needed"+id).val(),
                        rr: $("#served_rr"+id).val(),
                      },
                      dataType: "JSON",
                      success: function(data)
                      {
                         toastr.success('Remarks has been Saved!','Message:');
                      },

                      error: function (jqXHR, textStatus, errorThrown)
                      {
                          alert('Error adding / update data');
                      }
                  });



}

function readd_item(id) {
var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
  if (confirm('Are you sure re-add this item?')) {
                    $.ajax({
                      url :  "<?php echo site_url('Pr_head/readd_item')?>/"+id,
                      type: "POST",
                      dataType: "JSON",
                      success: function(data)
                      {
                       view_items(getUrlParameter('id'));
                      },

                      error: function (jqXHR, textStatus, errorThrown)
                      {
                          alert('Error adding / update data');
                      }
                  });
                  }



}

function resend_pr()
           {
var getUrlParameter = function getUrlParameter(sParam){var sPageURL = decodeURIComponent(window.location.search.substring(1)),sURLVariables = sPageURL.split('&'),sParameterName,i;for (i = 0; i < sURLVariables.length; i++){sParameterName = sURLVariables[i].split('=');if (sParameterName[0] === sParam){return sParameterName[1] === undefined ? true : sParameterName[1];}}};
  if (confirm('Are you sure you want to resend this pr?')) {
    $("#modal_form_loading").modal('show');
                 $.ajax({
                                 url: "<?php echo site_url('Add_supplier/resend_email')?>/"+getUrlParameter('id') ,
                                 type: "POST",
                                 dataType: "JSON",
                                 success: function(data) {
                                    $("#modal_form_loading").modal('hide');
                                 },
                                 error: function(jqXHR, textStatus, errorThrown) {
                                     alert('Error get data from ajax');
                                 }
                             });
                  }

          
           }


            function configCalendarControl() {
                /*var d = new Date();
                var y = d.getFullYear();
                var m = d.getMonth()+1;
                var t = d.getDate();*/
              /*  $(".dt_ndd").datetimepicker({
                       format: "MMM DD, YYYY",
                       locale: "en",
                       minDate : moment(),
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
                });*/
                $(".dt_ndd_rsd").datetimepicker({
                       format: "MMM DD, YYYY",
                       locale: "en",
                       allowInputToggle: true,
                });
                /*var new_date1 = moment(moment(), "MMM DD, YYYY").add('days', 7);
                var new_date2 = moment(moment(), "MMM DD, YYYY");
                 $("#date_needed").val( new_date2.format("MMM DD, YYYY"));*/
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
                  <!-- <div class="modal-footer">
                    <button id="btnSaveDestination" type="button" onclick="save_destination()" class="btn btn-primary">Save</button>
                    <button id="btnCloseDestination" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div> -->
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->