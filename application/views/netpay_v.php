<div class="page-content-wrapper">
   <div class="page-content">
      <div class="page-bar">
         <ul class="page-breadcrumb">
            <li>
               <a href="index.html">Home</a>
               <i class="fa fa-circle"></i>
            </li>
            <li>
               <span>Netpays</span>
            </li>
         </ul>
         <div class="page-toolbar">
            <div id="dashboard-report-range" class="pull-right tooltips btn btn-sm" data-container="body" data-placement="bottom" data-original-title="Change dashboard date range">
               <i class="icon-calendar"></i>&nbsp;
               <span class="thin uppercase hidden-xs"></span>&nbsp;
               <i class="fa fa-angle-down"></i>
            </div>
         </div>
      </div>
      <div class="clearfix"> </div>
      <br>
      <div class="row">
         <div class="col-md-12">
            <div class="portlet light bordered">
               <form method="post" action="<?php echo base_url() ?>Netpays/importnetpays" enctype="multipart/form-data">
                  <input type="file" name="userfile" ><br><br>
                  <input type="submit" name="submit" value="UPLOAD" class="btn btn-primary">
                  <!--   <table class="table table-striped table-bordered table-hover dt-responsive" width="100%" id="sample_1">
                     <thead id="thead1">
                         <tr>
                             <th class="all">Creditor</th>
                             <th class="all">Amount</th>
                          <th class="all">Month</th>
                             <th class="all">Year</th>
                             <th class="all">Remarks</th>
                             <th class="all">Action</th>
                         </tr>
                     </thead>
                     <tbody id="body1">
                         
                     </tbody>
                     </table>    -->
               </form>
               <br>
            </div>
            <div class="portlet-title">
               <div class="tools"> </div>
            </div>
            <div class="portlet-body">
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-md-12">
            <!-- BEGIN PROFILE SIDEBAR -->
            <div class="profile-sidebar">
               <!-- PORTLET MAIN -->
               <div class="portlet light profile-sidebar-portlet ">
                  <!-- SIDEBAR USERPIC -->
                  <div class="profile-userpic">
                     <img src="../assets/pages/media/profile/profile_user.jpg" class="img-responsive" alt=""> 
                  </div>
                  <!-- END SIDEBAR USERPIC -->
                  <!-- SIDEBAR USER TITLE -->
                  <div class="profile-usertitle">
                     <div class="profile-usertitle-name"> Marcus Doe </div>
                     <div class="profile-usertitle-job"> Developer </div>
                  </div>
                  <!-- END SIDEBAR USER TITLE -->
                  <!-- SIDEBAR BUTTONS -->
                  <div class="profile-userbuttons">
                     <button type="button" class="btn btn-circle green btn-sm">Follow</button>
                     <button type="button" class="btn btn-circle red btn-sm">Message</button>
                  </div>
                  <!-- END SIDEBAR BUTTONS -->
                  <!-- SIDEBAR MENU -->
                  <div class="profile-usermenu">
                     <!-- <ul class="nav">
                        <li>
                            <a href="page_user_profile_1.html">
                                <i class="icon-home"></i> Overview </a>
                        </li>
                        <li class="active">
                            <a href="page_user_profile_1_account.html">
                                <i class="icon-settings"></i> Account Settings </a>
                        </li>
                        <li>
                            <a href="page_user_profile_1_help.html">
                                <i class="icon-info"></i> Help </a>
                        </li>
                        </ul> -->
                  </div>
                  <!-- END MENU -->
               </div>
               <!-- END PORTLET MAIN -->
               <!-- PORTLET MAIN -->
               <!-- END PORTLET MAIN -->
            </div>
            <div class="profile-content">
               <div class="row">
                  <div class="col-md-12">
                     <div class="portlet light ">
                        <div class="portlet-title tabbable-line">
                           <div class="caption caption-md">
                              <i class="icon-globe theme-font hide"></i>
                              <span class="caption-subject font-blue-madison bold uppercase">Profile Account</span>
                           </div>
                           <ul class="nav nav-tabs">
                           <li class="active">
                              <a href="#tab_1_1" data-toggle="tab">Personal Info</a>
                           </li>
                           <li>
                              <a href="#tab_1_2" data-toggle="tab">Other Information</a>
                           </li>
                        </div>
                        <div class="portlet-body">
                           <div class="tab-content">
                              <!-- PERSONAL INFO TAB -->
                              <div class="tab-pane active" id="tab_1_1">
                                 <form role="form" action="#" id="form">
                                    <div class="row">
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">First Name</label>
                                             <input type="text" id="fname" name="fname" class="form-control">
                                          </div>
                                       </div>
                                       <!--/span-->
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">Middle Name</label>
                                             <input type="text" id="mname" name="mname" class="form-control">
                                          </div>
                                       </div>
                                       <!--/span-->
                                    </div>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">Last Name</label>
                                             <input type="text" id="lname" name="lname" class="form-control">
                                          </div>
                                       </div>
                                       <!--/span-->
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">Suffix</label>
                                             <input type="text" id="suffix" name="suffix" class="form-control">
                                          </div>
                                       </div>
                                       <!--/span-->
                                    </div>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">Gender</label>
                                             <select class="form-control" id="gender" name="gender">
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                             </select>
                                          </div>
                                       </div>
                                       <!--/span-->
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">Date of Birth</label>
                                             <input type="text" class="form-control" id="dob" name="dob" placeholder="dd/mm/yyyy"> 
                                          </div>
                                       </div>
                                       <!--/span-->
                                    </div>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label class="control-label">Civil Status</label>
                                             <select class="form-control" id="civil" name="civil" data-placeholder="Choose a Category" tabindex="1">
                                                <option value="Category 1">Category 1</option>
                                                <option value="Category 2">Category 2</option>
                                                <option value="Category 3">Category 5</option>
                                                <option value="Category 4">Category 4</option>
                                             </select>
                                          </div>
                                       </div>
                                       <!--/span-->
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <div class="radio-list">
                                                <label class="control-label">Age</label>
                                                <input type="number" id="age" name="age" class="form-control">
                                             </div>
                                          </div>
                                       </div>
                                       <!--/span-->
                                    </div>
                                    <h3 class="form-section">Complete Address</h3>
                                    <div class="row">
                                       <div class="col-md-12 ">
                                          <div class="form-group">
                                             <textarea class="form-control" id="address" name="address"></textarea>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label>Mobile</label>
                                             <input type="text" id="age" name="mobo" class="form-control"> 
                                          </div>
                                       </div>
                                       <!--/span-->
                                       <div class="col-md-6">
                                          <div class="form-group">
                                             <label>Telephone</label>
                                             <input type="text" id="telno" name="telno" class="form-control"> 
                                          </div>
                                       </div>
                                       <!--/span-->
                                    </div>
                                    <!--/row-->
                                    <div class="row">
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label>No. Dependants</label>
                                             <input type="text" id="no_dep" name="no_dep" class="form-control"> 
                                          </div>
                                       </div>
                                       <!--/span-->
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label>No. Studying</label>
                                             <input type="text" id="no_stud" name="no_stud" class="form-control"> 
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label>Home Type</label>
                                             <input type="text" class="form-control" id="hometype" name="hometype"> 
                                          </div>
                                       </div>
                                       <!--/span-->
                                    </div>
                              </div>
                              <!-- END PERSONAL INFO TAB -->
                              <!-- CHANGE AVATAR TAB -->
                              <div class="tab-pane" id="tab_1_2">
                              <h3 class="form-section">Employer</h3>
                              <div class="row">
                              <div class="col-md-4">
                              <div class="form-group">
                              <label class="control-label">Employer</label>
                              <input type="text" id="employer" name="employer" class="form-control">
                              </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-4">
                              <div class="form-group">
                              <label class="control-label">Position</label>
                              <input type="text" id="emp_position" name="emp_position" class="form-control">
                              </div>
                              </div>
                              <div class="col-md-4">
                              <div class="form-group">
                              <label class="control-label">Contact No</label>
                              <input type="text" id="emp_contactno" name="emp_contactno" Addressclass="form-control">
                              </div>
                              </div>
                              <!--/span-->
                              </div>
                              <div class="row">
                              <div class="col-md-12 ">
                              <div class="form-group">
                              <label>Street</label>
                              <textarea class="form-control" id="emp_address" name="emp_address"></textarea>
                              </div>
                              </div>
                              </div>
                              <h3 class="form-section">Employee</h3>
                              <div class="row">
                              <div class="col-md-6">
                              <div class="form-group">
                              <label class="control-label">Employee Code</label>
                              <input type="text" id="emp_code" name="emp_code" class="form-control">
                              </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                              <div class="form-group">
                              <label class="control-label">Length of Service</label>
                              <input type="text" id="los" name="los" class="form-control">
                              </div>
                              </div>
                              <!--/span-->
                              </div>
                              <div class="row">
                              <div class="col-md-6">
                              <div class="form-group">
                              <label class="control-label">Classification</label>
                              <select class="form-control" id="class" name="class">
                              </select>
                              </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                              <div class="form-group">
                              <label class="control-label">Employed Date</label>
                              <input type="text" class="form-control" placeholder="dd/mm/yyyy" id="employeddate" name="employeddate"> </div>
                              </div>
                              <!--/span-->
                              </div>
                              <div class="row">
                              <div class="col-md-4">
                              <div class="form-group">
                              <label class="control-label">Salary Level</label>
                              <input type="text" id="sal_level" name="sal_level" class="form-control">
                              </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-4">
                              <div class="form-group">
                              <div class="radio-list">
                              <label class="control-label">Salary Daily</label>
                              <input type="number" id="sal_daily" name="sal_daily" class="form-control">
                              </div>
                              </div>
                              </div>
                              <div class="col-md-4">
                              <div class="form-group">
                              <div class="radio-list">
                              <label class="control-label">Salary Monthly</label>
                              <input type="number" id="sal_monthly" name="sal_monthly" class="form-control">
                              </div>
                              </div>
                              </div>
                              <!--/span-->
                              </div>
                              <div class="row">
                              <div class="col-md-4">
                              <div class="form-group">
                              <label>Supervisor Name</label>
                              <input type="text" id="super_name" name="super_name" class="form-control"> </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-4">
                              <div class="form-group">
                              <label>Contact No</label>
                              <input type="text" id="super_contactno" name="super_contactno" class="form-control"> </div>
                              </div>
                              <div class="col-md-4">
                              <label>Active</label>
                              <div class="form-group">
                              <input type="checkbox" class="make-switch"> </div>
                              </div>
                              <!--/span-->
                              </div>
                              <!--/row-->
                              <div class="row">
                              <div class="col-md-12">
                              <div class="form-group">
                              <label>Remarks</label>
                              <textarea class="form-control" id="remarks" name="remarks"></textarea> </div>
                              </div>
                              </div>
                              <div class="form-actions right">
                              <button type="button" class="btn blue" onclick="save()">
                              <i class="fa fa-check"></i> Save</button>
                              </div>
                              </div>
                              </form>
                              <!-- END PRIVACY SETTINGS TAB -->
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- END BEGIN PROFILE SIDEBAR -->
            <!-- BEGIN PROFILE CONTENT -->
            <!-- END PROFILE CONTENT -->
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
var table;
  $(document).ready(function() {
       list();
       $('.fileinput').fileinput();
  });

  function list()
  {
     table = $('#sample_1').DataTable( {
        
        "ajax": "<?php echo site_url('Creditors/ajax_list_classification')?>", 
        "columns": [
            { "data": "class" },
            { "data": "class" },
            { "data": "class" },
            { "data": "class" },
            { "data": "class" },
            { "data": "action" }
        ]
       
    } );
  }

  function edit_class(id)
  {
    save_method = 'update';
    $('#form')[0].reset(); // reset form on modals
    //Ajax Load data from ajax
    $.ajax({
      url : "<?php echo site_url('Creditors/ajax_edit_classification/')?>/" + id,
      type: "GET",
      dataType: "JSON",
      success: function(data)
      {           
        $('[name="id"]').val(data.id);
        $('[name="class"]').val(data.class_name);
        $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
        $('.modal-title').text('Edit Bracket'); // Set title to Bootstrap modal title
      },
      error: function (jqXHR, textStatus, errorThrown)
      {
        alert('Error in getting data!');
      }
    });
  }



function save()
{
   /*var url;
    if (save_method == 'add') {
        url = "<?php echo site_url('Creditors/ajax_add_creditors')?>";
    } else {
        url = "<?php echo site_url('Creditors/ajax_update_classification')?>";
    }*/
    $.ajax({
        url: "<?php echo site_url('Creditors/ajax_add_creditors')?>",
        type: "POST",
        data: $('#form').serialize(),
        dataType: "JSON",
        success: function(data) {
            alert('ok');
        },
        error: function(jqXHR, textStatus, errorThrown) {
            alert('Error adding / update data');
        }
    });
}

function add_classification()
{
  save_method = 'add';
  //$('#form')[0].reset(); // reset form on modals
  $('#modal_form').modal('show'); // show bootstrap modal
  $('.modal-title').text('Add Bracket'); // Set Title to Bootstrap modal title
}

function delete_class(id)
{
    swal({
      title: "Are you sure you want to delete?",
      //text: "Your will not be able to recover this imaginary file!",
      type: "error",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Delete",
      closeOnConfirm: false
    },
    function(){
      $.ajax({
                    url: "<?php echo site_url('Creditors/ajax_delete_classification')?>/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(data)
                    {
                        //if success reload ajax table                     
                         table.ajax.reload( null, false );
                    },
                    error: function(jqXHR, textStatus, errorThrown)
                    {
                        alert('Error in deleting data!');
                    }
                });

          swal("Deleted!", "Bracket has been deleted.", "success");
    });
}

</script>
