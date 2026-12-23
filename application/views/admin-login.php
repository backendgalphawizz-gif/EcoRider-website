<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title>Log in</title>
      <!-- Tell the browser to be responsive to screen width -->
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
      <!-- Bootstrap 3.3.5 -->
      <link rel="stylesheet" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
      <!-- Ionicons -->
      <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
      <!-- Theme style -->
      <link rel="stylesheet" href="<?php echo base_url();?>assets/adminlte/dist/css/AdminLTE.min.css">
      <!-- iCheck -->
      <link rel="stylesheet" href="<?php echo base_url();?>assets/adminlte/plugins/iCheck/square/blue.css">
   </head>
   <style>
      .loginblock {
      background: url('<?= base_url('upload/background-3.jpg') ?>');
      background-size: cover;
      background-position: top center;
      background-repeat: no-repeat;
      position: relative;
      height: calc(100vh - 0px);
      display: flex;
      align-items: center;
      }
      .loginblock:before {
      content: "";
      background: rgb(60 60 60 / 58%);
      position: absolute;
      width: 100%;
      height: 100%;
      }
      .login_page .alert {margin-top: 10px!important;text-align: center!important;padding: 5px!important;}
      .login-box-body {
      background: #2a2a2a;
      border-top: 0;
      color: #fffdfd;
      }
      .login-box-body .form-control-feedback {
      color: #fff;
      background: #f33f22;
      font-weight: bold;
      font-size: 16px;
      }
      .login-box-body{
      background: #2a2a2a;
      padding: 40px 25px;
      border-top: 0;
      color: #fffdfd;
      border-radius: 5px;
      }
      h4.login-box-msg {
      color: #fff;
      }
      .btn-primary {
      background-color: #f33f22;
      border-color: #f33f22;
      margin-top: 15px;
      font-weight: bold;
      line-height: 0;
      padding: 19px 0 21px;
      font-size: 16px;
      color: #fff;
      }
      .btn-primary:hover {
      background-color: #000 !important;
      border-color : #f33f22;
      }
      .form-control:focus {
          border-color: #f33f22;
          box-shadow: none;
      }
      .login-box {
      width: 360px;
      margin: 0 auto;
      position: relative;
      }
   </style>
   <body class="hold-transition login-page">
      <section class="loginblock">
         <div class="container">
            <div class="row">
               <div class="login-box">
                 
                  <!-- /.login-logo -->
                  <div class="login-box-body">
                  <div class="login-logo" >
                     <img class="circle" src="<?php echo base_url();?>upload/logo.png" style="     width: 140px;
                        border-radius: 10px;">
                  </div>
                     <h4 class="login-box-msg">Sign in to start your session</h4>
                     <!--<form action="../../index2.html" method="post">-->	
                     <form role="form" id="adminlog">
                        <div class="form-group has-feedback">
                           <div class="form-group">
                              <input class="form-control" placeholder="Username" name="email" type="text" autofocus maxlength="16" value="">
                           </div>
                           <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                        </div>
                        <div class="form-group has-feedback">
                           <div class="form-group">
                              <input class="form-control" placeholder="Password" name="password" type="password" maxlength="16" value="">
                           </div>
                           <span class="fa fa-unlock-alt form-control-feedback"></span>
                        </div>
                        <div class="row">
                           <!--  <div class="col-xs-8">
                              <div class="checkbox icheck">
                                                     <label>
                                                        <input  type="checkbox" value="Remember Me" name="rememberme"> Remember Me
                                                     </label>
                              </div>
                              </div> --><!-- /.col -->
                           <div class="col-xs-12">
                              <input type="button" class="btn btn-primary btn-block btn-flat" value="Sign In" id="sublog">
                              <div class="atest2 login_page"></div>
                           </div>
                           <!-- /.col -->
                        </div>
                     </form>
                  </div>
                  <!-- /.login-box-body -->
               </div>
               <!-- /.login-box -->
            </div>
            <!--   <div class="row">
               <marquee><img src="https://alphawizztest.tk/TAXI_APP/upload/taxibottom.png" height="80"></marquee>
               
               </div> -->
         </div>
      </section>
      <!-- jQuery 2.1.4 -->
      <script src="<?php echo base_url();?>assets/adminlte/plugins/jQuery/jQuery-2.1.4.min.js"></script>
      <!-- Bootstrap 3.3.5 -->
      <script src="<?php echo base_url();?>assets/adminlte/bootstrap/js/bootstrap.min.js"></script>
      <!-- iCheck -->
      <script src="<?php echo base_url();?>assets/adminlte/plugins/iCheck/icheck.min.js"></script>
      <script type="text/javascript">
         $(function () {
             $('input').iCheck({
               checkboxClass: 'icheckbox_square-blue',
               radioClass: 'iradio_square-blue',
               increaseArea: '20%' // optional
             });
         });
         
         
         $(document).ready(function () {
         $('#adminlog input').keypress(function(e) {
         if (e.keyCode == 13) {
         $('#sublog').click();
         //alert("dfdf");
         }
         });
         $("#sublog").click(function(){
         var value =$("#adminlog").serialize() ;
         $.ajax({
         url:'<?php echo base_url();?>admin/adminlogin',
         type:'post',
         data:value,
         success:function(result){
           
         	$(".atest2").show();
         	console.log(result);
         	if(result==1){
         		$(".atest2").html('<div class="alert alert-danger">Login Failed</div>');
         		setTimeout(function(){$(".atest2").hide(); }, 3000);
         
         	}
         	else{	
         		window.location.href="<?php echo base_url();?>admin/dashboard";
         
         	}
         }
         });
         
         });
         
         });
      </script>
   </body>
</html>