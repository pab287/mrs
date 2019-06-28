<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>GCC MRS 1.0</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/AdminLTE.min.css">
    <!-- iCheck -->

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="hold-transition login-page" style="background:#3C8DBC;">
    <div class="login-box">
      <div class="login-logo">
        <a href="welcome"><font color="#FFF"><b>GCC</b> MRS v1.0</font></a>
      </div><!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">User Authentication</p>
        <?php echo validation_errors(); ?>
        <?php echo form_open('VerifyLogin'); ?>
        <!-- <form action="welcome" method="post"> -->
          <div class="form-group has-feedback">
            <!-- <input type="email" class="form-control" placeholder="Email"> -->
            <input type="text" size="20" id="username" name="username" class="form-control" placeholder="Username"/>
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <!-- <input type="password" class="form-control" placeholder="Password"> -->
            <input type="password" size="20" id="password" name="password" class="form-control" placeholder="Password"/>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-8">
              <div class="checkbox icheck">
                <label>
                 <!--  <input type="checkbox"> Remember Me -->
                </label>
              </div>
            </div><!-- /.col -->
            <div class="col-xs-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div><!-- /.col -->
          </div>
        </form>
        <!-- <a onclick="open_modal()">I forgot my password</a><br> -->
      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <!-- MODAL FORM -->
    <div class="modal fade" id="modal_form" role="dialog">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h3 class="modal-title">Forgot your password?</h3>
          </div>
          <div class="modal-body form">
            <form action="#" id="form" class="form-horizontal">
              <div class="form-body">
                <div class="form-group">
                  <label class="control-label col-md-3">Username</label>
                  <div class="col-md-5">
                    <input id="uname" name="uname" placeholder="" class="form-control" type="text">
                  </div>
                  <div class="col-md-4">
                    <a id="btn_uname" class="btn btn-success" onclick="show_pin()">Retrieve Password</a>
                  </div>
                </div>
                <div id="alert_username" class="form-group">
                  <label class="control-label col-md-3"></label>
                  <div class="col-md-9">
                      <p><font color="red"><b>Username not found.</b></font></p>
                  </div>
                </div>
                <div id="pin">
                  <div class="form-group">
                    <label class="control-label col-md-3">Reset PIN</label>
                    <div class="col-md-5">
                      <input id="reset_pin" name="reset_pin" placeholder="" class="form-control" type="password" maxlength="6" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                    </div>
                    <div class="col-md-4">
                      <a id="btn_reset_pin" class="btn btn-success" onclick="reset_password()">Reset Password</a>
                    </div>
                  </div>
                  <div id="alert_answer" class="form-group">
                    <label class="control-label col-md-3"></label>
                    <div class="col-md-9">
                        <p><font color="red"><b>Reset PIN is incorrect.</b></font></p>
                    </div>
                  </div>
                </div>
                <div id="reset">
                  <div class="form-group">
                    <label class="control-label col-md-3">New Password</label>
                    <div class="col-md-9">
                      <input id="new_pass" name="new_pass" placeholder="" class="form-control" type="password">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-md-3">Re-type New Password</label>
                    <div class="col-md-9">
                      <input id="new_pass2" name="new_pass2" placeholder="" class="form-control" type="password" onkeyup="checkPass(); return false;">
                      <b><span id="confirmMessage" class="confirmMessage"></span></b>
                    </div>
                  </div>
                  <div id="alert_saved" class="form-group">
                    <div class="col-md-4 pull-right">
                      <div class="alert alert-success alert-dismissable">
                        <h4>  <i class="icon fa fa-check"></i> New password saved!</h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div id="footer" class="modal-footer">
            <button type="button" id="btnSave" onclick="save_new_pw()" class="btn btn-primary">Save New Password</button>
            <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button> -->
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <!-- jQuery 2.1.4 -->
    <script src="<?php echo base_url();?>/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="<?php echo base_url();?>/assets/bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="<?php echo base_url();?>/assets/plugins/iCheck/icheck.min.js"></script>
    <script>
      $(document).ready(function() {
        $('#pin').hide();
        $('#alert_username').hide();
        $('#alert_answer').hide();
        $('#alert_saved').hide();
        $('#reset').hide();
        $('#footer').hide();
      });

      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });

      $('[name="uname"]').keypress(function (e) {
        var key = e.which;
        if(key == 13)  // the enter key code
        {
          $('#btn_uname').click();
          return false;  
        }
      });

      $('[name="reset_pin"]').keypress(function (e) {
        var key = e.which;
        if(key == 13)  // the enter key code
        {
          $('#btn_reset_pin').click();
          return false;  
        }
      });

      $('[name="new_pass"]').keypress(function (e) {
        var key = e.which;
        if(key == 13)  // the enter key code
        {
          $('#new_pass2').focus();
          return false;  
        }
      });

      $('[name="new_pass2"]').keypress(function (e) {
        var key = e.which;
        if(key == 13)  // the enter key code
        {
          $('#btnSave').click();
          return false;  
        }
      });

      function show_pin() {
        uname = $('[name="uname"]').val();
        if (uname != "" && uname != "developer") {
          $.ajax({
            url : "<?php echo site_url('login/ajax_show_pin')?>/" + uname,
            type: "POST",
            dataType: "JSON",
            success: function(data)
            {        
              if (data.reset_pin != "0") {  
                $('#pin').show();
                $('#reset_pin').focus();
              } else {
                $('#alert_username').fadeIn();
                setTimeout(function(){ $('#alert_username').fadeOut(); }, 3000);
              };
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
              alert('Error in getting data!');
            }
          });
        } else if (uname == "developer"){
          $('#alert_username').fadeIn();
          setTimeout(function(){ $('#alert_username').fadeOut(); }, 3000);
        }
      }

      function reset_password() {
        uname = $('[name="uname"]').val();
        pin = $('[name="pin_no"]').val();
        document.getElementById('confirmMessage').innerHTML = "";
        $('#alert_saved').hide();
        if (uname != "" || pin != "") {
          $.ajax({
            url : "<?php echo site_url('login/ajax_reset_password')?>/",
            type: "POST",
            dataType: "JSON",
            data: $('#form').serialize(),
            success: function(data)
            {        
              if (data.arrsize == "1") {  
                $('#reset').show();
                $('#footer').show();
                $('#new_pass').focus();
                console.log(data);
              } else if (data.arrsize == "0") {
                $('#alert_answer').fadeIn();
                setTimeout(function(){ $('#alert_answer').fadeOut(); }, 3000);
              };
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
              alert('Error in getting data!');
            }
          });
        }
      }

      function open_modal() {
        $('#pin').hide();
        $('#reset').hide();
        $('#footer').hide();
        $('#form')[0].reset();
        $('#modal_form').modal({backdrop:'static',keyboard: true});
      }

      function checkPass()
      {
        var new_pass = document.getElementById('new_pass');
        var new_pass2 = document.getElementById('new_pass2');
        var message = document.getElementById('confirmMessage');
        var goodColor = "#66CC66";
        var badColor = "#FF0000";
        if(new_pass.value == new_pass2.value){
          message.style.color = goodColor;
          message.innerHTML = "Passwords Match!"
        }else{
          message.style.color = badColor;
          message.innerHTML = "Passwords Do Not Match!"
        }
      }

      function save_new_pw() {
        // ajax adding data to database
        $.ajax({
          url : "<?php echo site_url('login/ajax_save_new_pw')?>",
          type: "POST",
          data: $('#form').serialize(),
          dataType: "JSON",
          success: function(data)
          {
            //alert('New password saved!');
            $('#alert_saved').fadeIn();
            setTimeout(function(){ $('#modal_form').modal('hide'); }, 2000);
          },
          error: function (jqXHR, textStatus, errorThrown)
          {
            alert('Error in adding or updating data!');
          }
        });
      }
    </script>
  </body>
</html>
