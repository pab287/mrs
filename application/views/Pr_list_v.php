<?php
$tempStatus = (isset($_GET["status"]) && $_GET["status"])? $_GET["status"]: "";
$tempUrl = site_url("pr_head/get_pr_listing");
if($tempStatus){ $tempUrl .= "/{$tempStatus}"; }
$tempPrApprovalUrl = $tempUrl."/pending";
?>
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
  <div class="clearfix"></div>
<section class="content-header">
  <h3>Purchase Order - Listing</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Purchase Order - Listing</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="portlet light bordered">
    <div class="portlet-body">
      <div class="row">
        <div class="col-md-3 col-lg-3">
          <div class="mt-checkbox-list">
            <label class="mt-checkbox mt-checkbox-outline" style="margin-bottom: 0;">Mass Action - PO for Approval
            <input type="checkbox" id="toggle-mass_action" />
            <span></span>
            </label>
          </div>
        </div>
      </div>
      <div id="temp-pr">
        <div id="toolbar-pr">
          <div class="btn-group">
          <?php if($this->core_layout->getUserPrivilege("Mrs_add")): ?>
            <a href="<?php echo site_url("pr_head"); ?>" id="MrsBtn" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> NEW PURCHASE Order</a>
          <?php endif; ?>
          </div>
        </div>
        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" 
          data-mobile-responsive="true" 
          data-search="true" 
          data-toolbar="#toolbar-pr" 
          data-pagination="true" 
          data-filter-control="true" 
          data-id-field="mrsnumber" 
          data-unique-id="id"
          data-page-list="[10, 25, 50, 100, ALL]" 
          data-sort-name="name" 
          data-check-on-init="true"
          data-sort-order="desc">
          <thead>
          <tr>
          <th data-field="company" data-width="7%" data-filter-control="input">Company</th>
          <th data-field="supp" data-width="*" data-filter-control="input">Supplier</th>
          <th data-field="prno" data-width="8%" data-filter-control="input">PR No</th>
          <!-- <th data-field="qne_prno" data-width="8%" data-filter-control="input">QNE PR #</th> -->
          <th data-field="prdate" data-width="8%" data-filter-control="input">PO Date</th>
          <th data-field="qne" data-width="10%" data-filter-control="input">QNE PO No</th>
          <th data-field="ad" data-width="10%" data-filter-control="input">Approved Date</th>
          <th data-field="status" data-width="10%" data-filter-control="select">Status</th>
          <th data-field="term" data-width="11%">Terms</th>
          <th data-field="action" data-width="12%" class="text-center">Action</th>
          </tr>
          </thead>
          <tbody>
            <tr>
              <!-- <td colspan="10" class="text-center">Loading, please wait...</td>   -->
            </tr>
          </tbody>
          </table>
      </div>
      <div id="temp-pr_approval" class="hidden">
        <div id="toolbar-pr_approval">
          <div class="btn-group">
          <?php if($this->core_layout->getUserPrivilege("Mrs_add")): ?>
            <a href="<?php echo site_url("pr_head"); ?>" id="MrsBtn" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> NEW PURCHASE REQUEST</a>
          <?php endif; ?>
          </div>
          <?php if($this->core_layout->getUserPrivilege("approved_by_purchaser") || $this->core_layout->getUserPrivilege("manage_pr")): ?>
          <div class="btn-group">
            <button type="button" class="btn btn-sm yellow dropdown-toggle" data-toggle="dropdown"> ACTIONS
                <i class="fa fa-angle-down"></i>
            </button>
            <ul class="dropdown-menu" role="menu">
                <li><a href="javascript:void(0);" id="MrsBtnApprove" onclick="selectMassApproval('approve', 'Approved PO')"><i class="fa fa-thumbs-o-up"></i> Mass - PR Approve</a></li>
                <li><a href="javascript:void(0);" id="MrsBtnDisapprove" onclick="selectMassApproval('disapprove', 'Disapproved PO')"><i class="fa fa-thumbs-o-down"></i> Mass - PR Disapprove</a></li>
                <li class="divider"></li>
                <li><a href="javascript:void(0);" id="MrsBtnCancel" onclick="selectMassApproval('cancel','Cancelled PO')"><i class="fa fa-ban"></i> Mass - PR Cancel</a></li>
            </ul>
          </div>
          <?php endif; ?>
        </div>
        <table id="table-pr_approval" class="table table-striped table-bordered" cellspacing="0" width="100%"
          data-mobile-responsive="true"
          data-search="true"
          data-toolbar="#toolbar-pr_approval"
          data-height="640"
          data-url="<?php echo $tempPrApprovalUrl; ?>"
          data-filter-control="true"
          data-id-field="mrsnumber"
          data-unique-id="id"
          data-sort-name="name"
          data-sort-order="desc">
          <thead>
          <tr>
          <th data-checkbox="true" data-width="2%" data-formatter="checkboxFormatter"></th>
          <th data-field="company" data-width="10%" data-filter-control="input">Company</th>
          <th data-field="supplier" data-width="*" data-filter-control="input" data-formatter="supplierContent">Supplier</th>
          <th data-field="prno" data-width="8%" data-filter-control="input">PR No</th>
          <!-- <th data-field="qne_prno" data-width="8%" data-filter-control="input">QNE PR #</th> -->
          <th data-field="created_dt" data-width="8%" data-filter-control="input">PO Date</th>
          <th data-field="term" data-width="11%" >Terms</th>
          <th data-width="12%" data-field="actions" class="text-center">Action</th>
          </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
	</div>
</section>
<!--END CONTENT-->

<div class="modal fade" id="modal_form_mass_action" role="dialog">
<div class="modal-dialog">
<div class="modal-content" id="tempMassModal">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <h3 class="modal-title">PO For Approval</h3>
  </div>
  <form id="frmSubmitApproval" method="post" action="<?php echo site_url("pr_head/pr_mass_approval"); ?>">
  <div class="modal-body">
    <template v-if="has_selection === true">
      <input type="hidden" name="selected" v-model="selected" />
      <input type="hidden" name="pr_status" v-model="pr_status" />
      <p>Are you sure you want to <strong>{{status}}</strong> this purchase request?</p>
      <div class="form-group">
          <label>Remarks (optional)</label>
          <textarea name="remarks" class="form-control" rows="5"></textarea>
      </div>
    </template>
  </div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-primary">Yes</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
  </div>
  </form>
</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

</div>
</div>
  <script type="text/javascript">
var save_method;
//for save method string
var getId;
var table;
var getUrlParameter = function getUrlParameter(sParam) {
  var sPageURL = decodeURIComponent(window.location.search.substring(1)),
  sURLVariables = sPageURL.split('&'), sParameterName, i;
  for (i = 0; i < sURLVariables.length; i++) {
    sParameterName = sURLVariables[i].split('=');
    if (sParameterName[0] === sParam) {
      return sParameterName[1] === undefined ? true : sParameterName[1];
    }
  }
};

$(document).on("submit", "#frmSubmitApproval", function(e){
  e.preventDefault();
  $.ajax({
    url: e.target.action,
    type: e.target.method,
    dataType: "json",
    data: $(e.target).serialize(),
    success: function(json){
      if(json.response){
        toastr.success(json.toastr_msg, "Mass Approval", {timeOut: 5000});
        $("#modal_form_mass_action").modal("hide");
        $("#table-pr_approval").bootstrapTable("refresh");
      }else{
        toastr.success("Failed to update PR Status!", "Mass Approval", {timeOut: 5000});
      }
    }
  });
});

$(document).on("click", "#toggle-mass_action", function(){
  var _self = $(this);
  var isChecked = _self.is(":checked");
  if(isChecked){
    $("#temp-pr").addClass("hidden");
    $("#temp-pr_approval").removeClass("hidden");
    $("#table-pr_approval").bootstrapTable("refresh");
  }else{
    $("#table").bootstrapTable("destroy");
    pr_list();
    $("#temp-pr_approval").addClass("hidden");
    $("#temp-pr").removeClass("hidden");
  }
});

$(document).ready(function() {
  role();
  tech = getUrlParameter('status');
  pr_list();
  if(tech=="approved"){
    $("#MrsBtn").addClass('hidden');
  }
  $("#table-pr_approval").bootstrapTable();
});

function canvas_report(id) {
  $.ajax({
    url: "<?php echo site_url('mrsdetails/ajax_editMRS')?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data) {
      window.location.replace("<?php echo site_url('mrsdetails?id=')?>" + data.id);
    },
    error: function(jqXHR, textStatus, errorThrown) {
      alert('Error get data from ajax');
    }
  });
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

function selectMassApproval(status='approve', pr_status='Approved PO'){
  var tempSelected = [];
  var selected = $("#table-pr_approval").bootstrapTable("getSelections");
  if(typeof selected == "object" && selected.length > 0){
    if(typeof status !== "undefined" && typeof pr_status !== "undefined"){
      var tempSelected = [];
      $.each(selected, function(i, v){
        tempSelected.push(v.id);
      });

      vmTempSelected.selected = tempSelected;
      vmTempSelected.has_selection = true;
      vmTempSelected.status = status.toUpperCase();
      vmTempSelected.pr_status = pr_status;
      $("#modal_form_mass_action").modal("show");
    }else{
      vmTempSelected.selected = {};
      vmTempSelected.has_selection = false;
    }
  }else{
    vmTempSelected.selected = {};
    vmTempSelected.has_selection = false;
  }
}

var vmTempSelected = new Vue({
  el: "#tempMassModal",
  data: { selected: [], has_selection: false, status: "APPROVE", pr_status: "Approved PO" },
});

function canvas_report(id) {
  $.ajax({
    url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + id,
    type: "GET",
    dataType: "JSON",
    success: function(data) {
      // console.log(data);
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
      // console.log(data);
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
          for (x = 0; x < data.data.length; x++) {
            var $tempRs = data.data[x][13];
            var $tempSupplier = "<p style='margin-bottom: 5px;'>"+data.data[x][2]+"</p>";
            if(typeof $tempRs !== "undefined" && $tempRs !== ""){
              $tempSupplier += "<p style='margin: 0px;'><small><strong>RS </strong></small>"+$tempRs+"</p>";
            }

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
              "qne_prno": data.data[x][14],
              "has_checkbox": data.data[x][15],
              "pr_id": data.data[x][16],
            };
          }
          $('#table').bootstrapTable({ data: a });
          $('#table').bootstrapTable('load',a);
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
    url: "<?php echo site_url('Mrs/get_items')?>/" + id,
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
        // console.log(a);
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

function viewSuppliers(id) {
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
  function checkboxFormatter(value, row, index){
    if(row.has_checkbox == true){
      return { disabled: false };
    }else{
      return { disabled: true, class: "hidden" };
    }
  }

  function supplierContent(value, row, index){
    var tempRs = row.rsno;
    var _tempHtml = "";
    // console.log(tempRs);
    _tempHtml += "<div class='custom-details'><p>"+value+"</p>";
    if(typeof tempRs == "object" && tempRs.length > 0){
      _tempHtml += "<small><strong>RS </strong></small>";
      $.each(tempRs, function(i,v){
        _tempHtml += "<span class='custom-badge badge badge-info'>"+v+"</span>";
      });
    }
    _tempHtml +="</div>";
    return _tempHtml;
  }

  function toDone(){
    swal({
      title: "Approved P.O.",
      text: "Purchase Order must be in `Done` status to receive.",
      type: "warning",
      showCancelButton: false,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Close",
      closeOnConfirm: true,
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
.custom-details > p {
  margin: 0;
  font-weight: 600;
}
td a.btn-warning:nth-child(4), td a.btn-warning:nth-child(5) {
    display: none;
}
</style>