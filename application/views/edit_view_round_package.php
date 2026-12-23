<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor"> Edit Package</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">PM</li>
         <li class="breadcrumb-item active">Edit New</li>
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
      
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
		 <div class="box-header with-border">
         <?php  if(($this->session->flashdata('item'))) {    $message = $this->session->flashdata('item');  ?>
                  <div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
         <?php } ?>      
      </div>
            <div class="card-body">
               <!-- -->
               <form role="form" method="post" id="promocode_reg" method="post" action="<?php echo base_url('admin/round_package_edit/'.$edit_package->id);?>" >
                  <div class="col-md-6">
                     <div class="form-group">
						 <label>Package</label>
						 <input class="form-control regcom" placeholder="Package" name="package" value="<?php echo $edit_package->package;?>" required >
					  </div>
					  
					   <div class="form-group">
						 <label>Pick Point</label>
						 <input class="form-control regcom" placeholder="Pick Point(Eg:-a2-a2,b1-b2)" name="pick_point" value="<?php echo $edit_package->pick_point;?>" required>
					  </div>
					  <div class="form-group">
						 <input type="submit" class="btn btn-primary ">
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
$("#promocode_reg").validate({
});
</script>
<?php  include"includes/admin-footer.php";  ?>