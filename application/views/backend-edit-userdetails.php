<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor"> Edit User Details</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">BU</li>
         <li class="breadcrumb-item active">Edit</li>
      </ol>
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
      <div class="box-header with-border">
         <h3 class="box-title"></h3>
          <div class="adminuser1"></div>
      </div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
			   <?php   $id = $_GET['id2'];
                           $query = $this->db->query("SELECT * FROM  adminlogin WHERE  id ='$id'");
                           $row = $query->row('adminlogin'); ?>
               <form role="form" method="post" id="signupForm" name="signupForm">
                  <div class="row">
                     <div class="col-md-6">
						  <div class="form-group">
						      <input  name="id"   value="<?php echo $row->id; ?>" type="hidden">
                             
							 <label>Username</label>
							 <input class="form-control regcom sample" placeholder="Username" name="username" id="signup-username" value="<?php echo $row->username; ?>" >
						  </div>
						</div>
						<div class="col-md-6">
						  <div class="form-group">
							 <label>Password</label>
							 <input class="form-control regcom " type="password" placeholder="Username" name="password" id="signup-password" value="<?php echo $row->password; ?>" >
						  </div>
						</div>
						<div class="col-md-6">
						  <div class="form-group">
							 <label>Role</label>
							 <input class="form-control regcom sample" placeholder="Role" name="role" id="signup-role"   value="<?php echo $row->role; ?>" required >
						  </div>
						</div>
						<div class="col-md-6">
						  <div class="form-group">
							 <label>Email</label>
							 <input type="email" class="form-control regcom" placeholder="E-mail" name="email"  id="signup-email" value="<?php echo $row->email; ?>">
						  </div>
						</div>
						<div class="col-md-12">
						  <div class="form-group">
							 <label>Mobile</label>
							 <div class="input-group">
								<div class="input-group-append">
									<span class="input-group-text"><i class="icon-phone"></i></span>
								</div>
								<input type="number" min=0" maxlength="10" class="form-control regcom" placeholder="Mobile" name="mobile" id="signup-mobile" value="<?php echo $row->mobile; ?>">
							 </div>
							 <label id="signup-mobile-error" class="error" for="signup-mobile"></label>
							 <!-- /.input group -->
						  </div>
						  </div>
						  <div class="col-md-6">
						 <div class="form-group">
							<input type="submit" class="btn btn-primary" value="Save"  name="Save" id="taxiadd">
						 </div>
						</div>
                     </div>
                  </div>
               </form>
               <!-- -->
            </div>
         </div>
      </div>
   </div>
</div>
<script src="<?php echo base_url();?>assets/js/validation.js"></script>
<script type="text/javascript">
$("#signupForm").validate({
	rules: {
		username: {
			required: true,
			minlength: 2
		},
		password: {
			required: true,
			minlength: 5
		},
		email: {
			required: true,
			email: true
		},
		mobile: {
			required: true,
			minlength: 10
		}
	},submitHandler: function (form) {
		var mobile = $('#signup-mobile').val();
		var pattern = /^\d{10}$/;
		if (!pattern.test(mobile)) {
			$("#signup-mobile").addClass('error-admin');
			$("#signup-mobile").focus();
			return false;
		}
		var value = $("#signupForm").serialize();

		$.ajax({
			url: '<?php echo base_url();?>admin/update_backend_user',
			type: 'post',
			data: value,
			success: function (contact) {
				$(".edituser").show();
				console.log(contact);
				if (contact == 1) {
					$(".edituser").html('<p class="success">User details updated successfully</p>');
					setTimeout(function () {
						$(".adminuser1").hide();
					}, 1500);
					window.location.href = "<?php echo base_url();?>index.php/admin/backened_user";

				} else {
					$(".edituser").html('<p class="error">Sorry Error Occured!!!</p>');
					setTimeout(function () {
						$(".adminuser1").hide();
					}, 1500);
				}
			}
		});
		return false;
	}
});
$(document).ready(function () {
	$(".regcom").on("keydown", function (e) {
		return e.which !== 32;
	});
	$('.sample').keyup(function () {
		var yourInput = $(this).val();
		re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if (isSplChar) {
			var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
	});
	$('.regcom').on('change', function () {
		var a = $(this).val();
		if (a != '') {
			$(this).removeClass('error-admin');
		} else {
			$(this).addClass('error-admin');
		}
	});
});   
</script>
<?php  include"includes/admin-footer.php";  ?>