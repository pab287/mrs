
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Dashboard
            <small>Control panel</small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <section class="content">
          <!-- Small boxes (Stat box) -->
          <?php                               
                for ($i=0; $i<sizeof($privileges); $i++) {           
               if ($privileges[$i]->privilege_name == "view_shortcut_awardlink_d")
                 {                                  
          ?>   
        <div class="row">
          <div class="col-md-3 col-sm-4 col-xs-12">
              <div class="info-box">
                <!-- <span class="info-box-icon bg-purple"><i class="ion ion-ios-gear-outline"></i></span> -->
                <span class="info-box-icon bg-purple"><i class="fa fa-paperclip"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('MRS?Status=pending')?>"> Pending Request</a></span>
                 <span class="info-box-number" id="pending_request"></span>
                </div>
              </div>
            </div> 

            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-light-blue"><i class="fa fa-laptop"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('MRS?Status=canvassed')?>"> Canvassed</a></span>   
                 <span class="info-box-number" id="canvassed_request"></span>
                </div>
              </div>
            </div>

             <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fa fa-trophy"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('Mrs?Status=awarded')?>"> Awarded</a></span>
                  <span class="info-box-number" id="awarded_request"></span>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fa fa-pause"></i></span>
                <div class="info-box-content">
                  <!-- <span class="info-box-text"><a href="<?php echo site_url('Mrs?Status=pending pr')?>">Pending PR</a></span> -->
                  <span class="info-box-text"><a href="<?php echo site_url('Pr_head/pr_list?status=pending')?>"> Pending PO</a></span>
                  <span class="info-box-number" id="pending_pr_request"></span>
                </div>
              </div>
            </div>
             

            
        </div>

        
     

        <div class="row">           
           <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
               <span class="info-box-icon bg-maroon"><i class="fa fa-thumbs-o-up"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('Pr_head/pr_list?status=approved')?>"> Approved PO</a></span>
                  <span class="info-box-number" id="awards"></span>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-orange"><i class="fa fa-hand-stop-o"></i></span>
                <div class="info-box-content">
                  <!-- <span class="info-box-text"><a href="<?php echo site_url('MRS?Status=pr_hold')?>"> Hold PR</a></span> -->
                  <span class="info-box-text"><a href="<?php echo site_url('Pr_head/pr_list?status=hold')?>"> Hold PO</a></span>
                  <span class="info-box-number" id="hold_pr"></span>
                </div>
              </div>
            </div>

        <?php     
            }  }  
        ?>

         <?php                               
                for ($i=0; $i<sizeof($privileges); $i++) {           
               if ($privileges[$i]->privilege_name == "view_shortcut_receiving")
                 {                                  
          ?>

            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
               <span class="info-box-icon bg-teal"><i class="fa fa-list-alt"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('MRS?Status=receiving')?>"> Request with po</a></span>
                  <span class="info-box-number" id="receive"></span>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
               <span class="info-box-icon bg-navy"><i class="fa fa-truck"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('MRS?Status=received')?>"> Received items</a></span>
                  <span class="info-box-number" id="items_received"></span>                   
                </div>
              </div>
            </div>
        </div> 
 <?php     
            }  }  
        ?>
           <!-- <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
               <span class="info-box-icon bg-orange"><i class="fa fa-truck"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('Pr_head/pr_body?Status=Hold')?>"> On-Hold Items</a></span>
                  <span class="info-box-number" id="items_hold"></span>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-red"><i class="fa fa-truck"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text"><a href="<?php echo site_url('Pr_head/pr_body?Status=Disapproved')?>"> Disapproved Items</a></span>
                  <span class="info-box-number" id="items_disapproved"></span>
                </div>
              </div>
            </div>
            <div class="clearfix visible-sm-block"></div>          
          </div>  -->

          <div class="row">
            <!-- <div class="col-md-4 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="ion ion-ios-pricetag"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Items Owned</span>
                  <span class="info-box-number" id="items"></span>
                </div>
              </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-red"><i class="ion ion-android-car"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Suppliers</span>
                  <span class="info-box-number">41,410</span>
                </div>
              </div>
            </div> -->

            <!-- fix for small devices only -->
            <div class="clearfix visible-sm-block"></div>

            <!-- <div class="col-md-4 col-sm-6 col-xs-12">
              <div class="info-box">
                <span class="info-box-icon bg-green"><i class="ion ion-person-stalker"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Requitioners</span>
                  <span class="info-box-number" id="emp"></span>
                </div>
              </div>
            </div> -->
           
          </div>
          
          <!-- Main row -->

          <!-- <?php
              for ($i=0; $i<sizeof($privileges); $i++) { 
                if ($privileges[$i]->privilege_id == "7") 
                {
                  echo '<input type="submit" value="test" class="btn btn-primary">';
                }
              }
          ?> -->

            <!-- Left col -->
            <section class="col-lg-7 connectedSortable">
            </section><!-- right col -->
          </div><!-- /.row (main row) -->

        </section>
          <!-- Main row -->

          <!-- <?php
              for ($i=0; $i<sizeof($privileges); $i++) { 
                if ($privileges[$i]->privilege_id == "7") 
                {
                  echo '<input type="submit" value="test" class="btn btn-primary">';
                }
              }
          ?> -->

            <!-- Left col -->
            <section class="col-lg-7 connectedSortable">
            </section><!-- right col -->
          </div><!-- /.row (main row) -->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      <!-- <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 2.3.0
        </div>
        <strong>Copyright &copy; 2014-2015.</strong> All rights reserved.
      </footer> -->

     
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->

<script type="text/javascript">


   $(document).ready(function() {

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_approved_pr')?>",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                 $("#awards").append(data+"<br>(For PO)");
                
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_receiving_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {

                $("#receive").append(data+"<br>(For receiving)");
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_pending_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $("#pending_request").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_canvassed_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {

                console.log(data);

                $("#canvassed_request").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_awarded_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {

                console.log(data);

                $("#awarded_request").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_pending_pr_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $("#pending_pr_request").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_hold_pr/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {

                $("#hold_pr").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

      $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_received_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $("#items_received").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
        
        $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_hold_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $("#items_hold").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
        
        $.ajax({
            url: "<?php echo site_url('Mrsdetails/get_disapproved_items/')?>/",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $("#items_disapproved").append(data);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });

function ReplaceNumberWithCommas(yourNumber) {
    //Seperates the components of the number
    var n= yourNumber.toString().split(".");
    //Comma-fies the first part
    n[0] = n[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    //Combines the two sections
    return n.join(".");
}
  
</script>
<script type="text/javascript">
            $(document).ready(function() {
              check_pin();
            });

            function check_pin() {
              $.ajax({
                  url : "<?php echo site_url('dashboard/ajax_check_pin')?>/" + "<?php echo $id; ?>",
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                    if (data.status == "true") {
                      $('#modal_pin').modal({backdrop:'static',keyboard:true});
                    }
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error in getting data!');
                  }
                });
            }

            function create_new_pin() {
              $.ajax({
                url : "<?php echo site_url('dashboard/ajax_create_new_pin')?>",
                type: "POST",
                data: $('#form').serialize(),
                dataType: "JSON",
                success: function(data)
                {
                  //if success close modal and reload ajax table
                  $('#modal_pin').modal('hide');
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                  alert('Error in adding or updating data!');
                }
              });
            }
          </script>
          <!-- MODAL FORM -->
          <div class="modal fade" id="modal_pin" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                <h3 class="modal-title">Create Reset Password PIN</h3>
              </div>
              <div class="modal-body form">
                <form action="#" id="form" class="form-horizontal">
                  <input type="hidden" value="<?php echo $id; ?>" name="id"/> 
                  <div class="form-body">
                    <div class="form-group">
                      <label class="control-label col-md-4">Reset Password PIN</label>
                      <div class="col-md-8">
                        <input name="pin_no" placeholder="6 digits only" class="form-control" type="text" maxlength="6" onkeypress="return event.charCode >= 48 && event.charCode <= 57" onkeyup="checkPin(); return false;">
                      </div>
                    </div>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" id="btnSave" onclick="create_new_pin()" class="btn btn-primary">Save</button>
              </div>
            </div><!-- /.modal-content -->
          </div><!-- /.modal-dialog -->
        </section><!-- /.content -->
      </div>