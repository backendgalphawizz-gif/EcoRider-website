<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>

<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">Change Password</h3>
   </div>
   
   <div class="">
      <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
   </div>
</div>
<!-- ============================================================== -->
<!-- End Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- Container fluid  -->
<!-- ============================================================== -->
<div class="container-fluid">
   <!-- ============================================================== -->
   <!-- Start Page Content -->
   <!-- ============================================================== -->
   <div class="row">
     <div class="panel-heading">
       
	   <div class="c-pass" class=""></div>
	           
	</div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
               <div class="row">
						<form role="form"  method="post" id="pass_reg">

						<div class="box-body">  
						<div class="form-group">
						<label>Current Password</label>
						 <input class="form-control regcom paste-copy" name="password" id="password" type="password">
						</div>
						<div class="form-group">
						<label>Change password</label>
						<input class="form-control regcom paste-copy"  name="change" id="change" type="password">
						</div>
						<div class="form-group">
						<label>Confirm password</label>
						<input class="form-control regcom paste-copy"  name="confirma" id="confirma" type="password">
						</div>


						<button type="reset" class="btn btn-primary">Reset </button>
						<input type="button" class="btn btn-primary" value="Submit "  name="Save" id="change-pass">

						</div>
						</form>
				</div>
               <!-- -->
            </div>
         </div>
      </div>
   </div>
</div>

<script src="<?php echo base_url();?>assets/js/validation.js"></script>
<script type="text/javascript">
$(document).ready(function(){
       $('.paste-copy').bind('cut copy paste', function(event) {
           event.preventDefault();
        });
	
	 $('.regcom').on('change', function (){
		   var a = $(this).val();
		   if(a != '') {
			   $(this).removeClass('error-admin');
		   } else {
				$(this).addClass('error-admin');
		   }
       });
	    $("#change-pass").click(function(){
 
			var password =$("#password").val() ;
			var change =$("#change").val() ;
			var confirma =$("#confirma").val() ;
			if(!password){

				$( "#password" ).addClass('error-admin');
				$("#password").focus();
			    return false;
			}
			if(!change){

				$( "#change" ).addClass('error-admin');
				$("#change").focus();
				return false;
			
			}
			if(!confirma){

				$( "#confirma" ).addClass('error-admin');
				$("#confirma").focus();
				return false;
			}



			$.ajax({
				url:'<?php echo base_url();?>admin/check_password',
				type:'post',
				data:{'password':password,'change':change,'confirma':confirma},
				success:function(password){
					$(".c-pass").show();
					console.log(password);
					if(password == 1){

						$(".c-pass").html('<p class="success">Password change successfully</p>');
						setTimeout(function(){location.reload(); }, 3000);

					}else if(password == 2){
						$(".c-pass").html('<p class="error">Newpassword and confirm password are not correct</p>');
						setTimeout(function(){$(".c-pass").hide(); }, 3000);
					}
					else if(password == 3){
						$(".c-pass").html('<p class="error">Current Password not correct</p>');
						setTimeout(function(){$(".c-pass").hide(); }, 3000);
					}else{
						$(".c-pass").html('<p class="error">Fail to update</p>');
						setTimeout(function(){$(".c-pass").hide(); }, 3000);
					}
				}
			});
		});
   });


</script>
<?php  include"includes/admin-footer.php";  ?>