<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
  <div class="clearfix"></div>
<section class="content-header">
  <h3>Purchase Request - Listing</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Purchase Request - Listing</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="portlet light bordered">
	<div id="toolbar-pr">
		<div class="btn-group">
		<?php if($this->core_layout->getUserPrivilege("Mrs_add")): ?>
			<a href="<?php echo site_url("pr_head"); ?>" id="MrsBtn" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> NEW PURCHASE REQUEST</a>
		<?php endif; ?>
		</div>
	</div>
	<div class="portlet-body">
<table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" 
<<<<<<< HEAD
  data-mobile-responsive="true" 
  data-search="true" 
  data-toolbar="#toolbar-pr" 
  data-pagination="true" 
  data-filter-control="true" 
  data-id-field="mrsnumber" 
  data-unique-id="id"
  data-page-list="[10, 25, 50, 100, ALL]" 
  data-sort-name="name" 
  data-sort-order="desc">
	<col width="7%">
	<col width="17%">
=======
data-mobile-responsive="true" 
data-search="true" 
data-toolbar="#toolbar-pr" 
data-pagination="true" 
data-filter-control="true" 
data-id-field="mrsnumber" 
data-unique-id="id" 
data-show-toggle="true" 
data-page-list="[10, 25, 50, 100, ALL]" 
data-sort-name="name" 
data-sort-order="desc">
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
	<col width="8%">
	<col width="8%">
	<col width="8%">
	<col width="10%">
	<col width="10%">
	<col width="10%">
	<col width="11%">
	<col width="10%">
	<thead>
	<tr>
	<th data-field="company" data-filter-control="input">Company</th>
	<th data-field="supp" data-filter-control="input">Supplier</th>
	<th data-field="prno" data-filter-control="input">PR No</th>
	<th data-field="qne_prno" data-filter-control="input">QNE PR #</th>
	<th data-field="prdate" data-filter-control="select">PR Date</th>
	<th data-field="qne" data-filter-control="input">PO No</th>
	<th data-field="ad" data-filter-control="select">Approved Date</th>
	<th data-field="status" data-filter-control="select">Status</th>
	<th data-field="term">Terms</th>
	<th data-field="action" style="width:125px;">Action</th>
	</tr>
	</thead>
	<tbody>
	</tbody>
	</table>
	</div>
	</div>
</section>
<!--END CONTENT-->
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

tech = getUrlParameter('status');

pr_list();

if(tech=="approved")
{
$("#MrsBtn").addClass('hidden');
}
}//END OF READY
);

function canvas_report(id) {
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

function edit_Mrs(id) {
  save_method = 'update';
  $('#form')[0].reset();
  $.ajax({
    url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + id,
    type: "GET",
    dataType: "JSON",
    success: function(data) {
      window.location.replace("<?php echo site_url('Mrsdetails?id=')?>" + data.id);             
    }, error: function(jqXHR, textStatus, errorThrown) {
      alert('Error get data from ajax');
    }
  });
}

function save() {
  var url;
  if (save_method == 'add') {
    url = "<?php echo site_url('Mrs/ajax_add')?>";
  }else {
    url = "<?php echo site_url('Mrs/ajax_update')?>";
  }

  $.ajax({
    url: url,
    type: "POST",
    data: $('#form').serialize(),
    dataType: "JSON",
    success: function(data) {
      $('#modal_form').modal('hide');
    }, error: function(jqXHR, textStatus, errorThrown) {
      alert('Error adding / update data');
    }
  });
}

function delete_Mrs(id) {
  if (confirm('Are you sure delete this data?')) {
    $.ajax({
    url: "<?php echo site_url('Mrs/ajax_delete')?>/" + id,
    type: "GET",
    dataType: "JSON",
    success: function(data) {
      window.location.replace("<?php echo site_url('Mrs')?>");
    }, error: function(jqXHR, textStatus, errorThrown) {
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

function edit_pr (id) {
  window.location.replace("<?php echo site_url('Pr_head?id=')?>" + id);  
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
}
var urls;
if(getUrlParameter('status')=="approved"){
  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/approved";                  
}else if(getUrlParameter('status')=="hold"){                
  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/hold";
}else if(getUrlParameter('status')=="donepo"){                
  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/donepo";
  $("#MrsBtn").addClass('hidden');
}else if(getUrlParameter('status')=="pending"){                
  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/pending";
}else{
  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/all";
}

$.ajax({
  url: urls,
  type: "POST",
  dataType: "JSON",
  success: function(data) {
    var a = new Array();
    for (x = 0; x < data.data.length; x++) {
      var $tempSupplier = "<p style='margin-bottom: 5px;'>"+data.data[x][2]+"</p>";
      $tempSupplier += "<p style='margin: 0px;'><small><strong>RS </strong></small>"+data.data[x][13]+"</p>";

      a[x] = {
        "status": data.data[x][0],
        "prno": data.data[x][1],
        "supp": $tempSupplier,
        "term": data.data[x][4],
        "cp": data.data[x][5],
        "action": data.data[x][6],
        "pono": data.data[x][7],
        "qne": data.data[x][8],
        "company": data.data[x][9],
        "ad": data.data[x][10],   
        "item": data.data[x][11],   
        "prdate": data.data[x][12],                    

      };
    }
    $('#table').bootstrapTable({ data: a });
    $('#table').bootstrapTable('hideColumn', 'id');
  }
  ,
  error: function(jqXHR, textStatus, errorThrown) {
    alert('Error adding Items / update data');
  }
});

}

function viewContent (id) {
  $("#modalViewContent").modal('show');
  $.ajax({
  url: "<?php echo site_url('Mrs/get_items')?>"+"/"+id,
  type: "POST",
  dataType: "JSON",
  success: function(data) {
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
<<<<<<< HEAD
          };

          tech = getUrlParameter('status');

          pr_list();

          if(tech=="approved")
          {
            $("#MrsBtn").addClass('hidden');
          }
      });
      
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
=======
          }, {
            field: 'brand',
            title: 'Brand',
            filter: {
                type: "input"
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
            }
          }, {
            field: 'price',
            title: 'Price',
            filter: {
                type: "input"
            }
<<<<<<< HEAD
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

          function edit_pr (id) {
              window.location.replace("<?php echo site_url('Pr_head?id=')?>" + id);  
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
             if(getUrlParameter('status')=="approved")
             {
                  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/approved";                  
             }

             else if(getUrlParameter('status')=="hold")
             {                
                  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/hold";
             }

             else if(getUrlParameter('status')=="donepo")
             {                
                  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/donepo";
                  $("#MrsBtn").addClass('hidden');

             }


            else if(getUrlParameter('status')=="pending")
             {                
                  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/pending";
             }

             else{
                  urls =  "<?php echo site_url('Pr_head/ajax_pr_list')?>/all";
             }

             $.ajax({
                  url: urls,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data) {
                    var a = new Array();
                    console.log(data);
                    for (x = 0; x < data.data.length; x++) {
                      a[x] = {
                        "status": data.data[x][0],
                        "prno": data.data[x][1],
                        "supp": data.data[x][2],
                        "term": data.data[x][4],
                        "cp": data.data[x][5],
                        "pono": data.data[x][7],
                        "qne": data.data[x][8],
                        "company": data.data[x][9],
                        "ad": data.data[x][10],   
                        "item": data.data[x][11],   
                        "prdate": data.data[x][12],                    
                        "qne_prno": data.data[x][13],                    
                        "action": data.data[x][6],
                      };
                    }
                    $('#table').bootstrapTable({ data: a });
                    $('#table').bootstrapTable('hideColumn', 'id');
                  }
                  ,
                  error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding Items / update data');
                  }
                });
               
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

           function openprdetail () {
              location = "<?php echo base_url('Pr_head')?>";
           }

           function print_pr(id) {
              var temp_location =  "<?php echo site_url('Pr_head/print_pr')?>/"+id;
              window.open(temp_location, "_blank");
           }

           function view_pr(id) {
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
=======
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
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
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

function openprdetail () {
location = "<?php echo base_url('Pr_head')?>";
}

function print_pr(id) {
var temp_location =  "<?php echo site_url('Pr_head/print_pr')?>/"+id;
window.open(temp_location, "_blank");
}

function view_pr(id) {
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

var temp_location = "<?php echo site_url('Pr_head/pr_dt')?>?id="+id+"&status="+getUrlParameter('status');
window.open(temp_location, "_blank");
}

function check_pr(id,st) {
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

var temp_location = "<?php echo site_url('Pr_head/pr_dt')?>?id="+id+"&status="+st;
window.open(temp_location, "_blank");
}

function qne_stat(id) {
$("#qne_id").val(id);
$("#modal_form_qne").modal("show");
$.ajax({
    url: "<?php echo site_url('Pr_head/ajax_edit')?>/" + id,
    type: "POST",
    data: $('#form_qne').serialize(),
    dataType: "JSON",
    success: function(data) {                
    $("#qne_remarks").val(data.data.qne_remarks);
if(data.data.qne_status == "Pending"){
$("#qne_stat").val("");
}else{
$("#qne_stat").val(data.data.qne_status);						
}
        
    },
    error: function(jqXHR, textStatus, errorThrown) {
        alert('Error get data from ajax');
    }
});
}

function update_qne() {
$.ajax({
    url: "<?php echo site_url('Pr_head/update_qne')?>/" + $("#qne_id").val(),
    type: "POST",
    data: $('#form_qne').serialize(),
    dataType: "JSON",
    success: function(data) {                
  //  location = location;
        $("#modal_form_qne").modal("hide");
        location = location;
    },
    error: function(jqXHR, textStatus, errorThrown) {
        alert('Error get data from ajax');
    }
});
}
</script>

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
            <input type="text" class="form-control" name="qne_stat" id="qne_stat" placeholder="Enter P.O. #" />
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-md-3">PO Remarks:</label>
          <div class="col-md-9">
            <textarea name="qne_remarks" id="qne_remarks" placeholder="Enter P.O. Remarks"></textarea>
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
<style>
span.custom-badge.badge:nth-child(odd) {
    margin: 0px 1.5px;
}
</style>