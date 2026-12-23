<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">Driver Import/Export</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">I/E</li>
         <li class="breadcrumb-item active">Driver Import/Export</li>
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
          <div class="adminuser1">
			<?php if(($this->session->flashdata('item'))) {?>
					<div id="mess" class="success" style="color:green;">File Uploaded Successfully</div>
			<?php } ?> 
		  </div>
      </div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
					<div class="row">
					 <form role="form" method="post" action="<?php echo base_url('export/importdata');?>" class="validate" enctype="multipart/form-data">
					  <div class="col-lg-8">
						 <div class="form-group">
							<div class="row">
							   <div class="col-lg-12" style="padding: 15px;border: 1px solid #ddd;">
								  <div class="col-sm-12">
									 <label>Select File</label>
									 <input class="regcom"  type="file"  name="import_file"  class="" size="20" required>
								  </div>
							   </div>
							</div>
						 </div>
						 <div class="form-group">
							<input type="submit" class="btn btn-primary" value="Upload">
							<a href="<?php echo base_url('export');?>" class="btn btn-success">Export File</a>
						 </div>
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