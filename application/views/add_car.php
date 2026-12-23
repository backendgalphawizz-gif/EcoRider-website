<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>

<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor"> Add Car</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">Cars</li>
         <li class="breadcrumb-item active">Add Car</li>
      </ol>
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
                                    <!-- /.box-header -->
		<?php
			if(($this->session->flashdata('item'))) {
			  $message = $this->session->flashdata('item');
			  ?>
		<div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
		<?php
			}else{
			}
			 
			?>                         
	</div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
           
					<form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/add_car');?>" enctype="multipart/form-data">
						    <div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Car Type</label>
								<input name="car_type" type="text" class="form-control " required>
							</div>
						</div>
<div class="col-md-6">
							<div class="form-group">
									<label>Image</label>
									<input class="regcom form-control"  type="file"  name="car_image" accept="image/*" class="" size="20" required>
							</div>
							</div>
							<div class="col-md-6">
							<div class="form-group">
								<input type="submit" class="btn btn-primary" value="Save">
							</div>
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
<script>
$("#SignupForm").validate({
	rules: {
		car_type: "required",
		car_image: "required",
	}
});
</script>
<?php  include"includes/admin-footer.php";  ?>